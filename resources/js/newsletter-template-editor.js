import Quill from 'quill';
import 'quill/dist/quill.snow.css';

const Font = Quill.import('attributors/style/font');
Font.whitelist = ['Arial', 'Georgia', 'Times New Roman', 'Tahoma', 'Verdana'];
const Size = Quill.import('attributors/style/size');
Size.whitelist = ['10px', '11px', '12px', '14px', '16px', '18px', '20px', '24px', '28px', '32px'];
const Align = Quill.import('attributors/style/align');
Align.whitelist = ['center', 'right', 'justify'];
const Color = Quill.import('attributors/style/color');
const Background = Quill.import('attributors/style/background');
Quill.register({
    'formats/font': Font,
    'formats/size': Size,
    'formats/align': Align,
    'formats/color': Color,
    'formats/background': Background,
}, true);

const fileInput = document.getElementById('newsletter-template-image-upload');
const imageStatus = document.getElementById('newsletter-template-image-status');
const form = document.getElementById('newsletter-template-form');
let activeEditor = null;

function syncEditor(editor) {
    editor.field.value = editor.quill.root.innerHTML;
    const preview = editor.root.dataset.preview
        ? document.querySelector(editor.root.dataset.preview)
        : null;
    if (preview) preview.innerHTML = editor.quill.root.innerHTML;
}

function reportUploadError(editor) {
    imageStatus.textContent = editor.root.dataset.imageError || '';
    imageStatus.classList.add('text-red-600');
}

async function uploadImage(editor, file, insertIndex = null) {
    if (!file || !file.type.startsWith('image/') || file.size > 5 * 1024 * 1024) {
        reportUploadError(editor);
        activeEditor = null;
        fileInput.value = '';
        return;
    }

    imageStatus.textContent = editor.root.dataset.imageUploading || '';
    imageStatus.classList.remove('text-red-600');
    const formData = new FormData();
    formData.append('image', file);

    try {
        const response = await fetch(editor.root.dataset.uploadUrl, {
            method: 'POST',
            headers: {
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.content || '',
                'Accept': 'application/json',
            },
            body: formData,
        });
        const data = await response.json();
        if (!response.ok || !data.url) throw new Error('Image upload failed');

        const range = editor.quill.getSelection(true);
        const index = insertIndex ?? range?.index ?? Math.max(0, editor.quill.getLength() - 1);
        const alt = window.prompt(editor.root.dataset.imageAlt || '', '') || '';
        editor.quill.insertEmbed(index, 'image', data.url, 'user');
        const image = Array.from(editor.quill.root.querySelectorAll('img'))
            .find((node) => node.getAttribute('src') === data.url);
        if (image) image.alt = alt;
        editor.quill.setSelection(Math.min(index + 1, editor.quill.getLength() - 1), 0, 'silent');
        syncEditor(editor);
        imageStatus.textContent = '';
    } catch (error) {
        reportUploadError(editor);
    } finally {
        activeEditor = null;
        fileInput.value = '';
    }
}

document.querySelectorAll('.nt-editor').forEach((root) => {
    const toolbar = document.querySelector(root.dataset.toolbar);
    const field = document.querySelector(root.dataset.field);
    if (!toolbar || !field) return;

    const quill = new Quill(root, {
        theme: 'snow',
        formats: ['bold', 'italic', 'underline', 'link', 'image', 'font', 'size', 'color', 'background', 'align', 'header'],
        modules: {
            toolbar: {
                container: toolbar,
                handlers: {
                    image() {
                        activeEditor = { root, field, quill };
                        fileInput.click();
                    },
                },
            },
        },
    });
    const editor = { root, field, quill };
    root.__newsletterQuill = quill;

    if (field.value.trim()) {
        quill.clipboard.dangerouslyPasteHTML(field.value, 'silent');
    }
    syncEditor(editor);
    quill.on('text-change', () => syncEditor(editor));

    quill.root.addEventListener('paste', (event) => {
        const imageItem = Array.from(event.clipboardData?.items || [])
            .find((item) => item.type.startsWith('image/'));
        const file = imageItem?.getAsFile();
        if (!file) return;

        event.preventDefault();
        const range = quill.getSelection(true);
        const index = range?.index ?? Math.max(0, quill.getLength() - 1);
        const pastedText = event.clipboardData?.getData('text/plain') || '';
        if (pastedText) quill.insertText(index, pastedText, 'user');
        uploadImage(editor, file, index + pastedText.length);
    }, true);
});

const headerPreview = document.getElementById('newsletter-header-preview');
document.getElementById('header-background')?.addEventListener('input', (event) => {
    if (headerPreview) headerPreview.style.backgroundColor = event.currentTarget.value;
});
document.getElementById('header-text-color')?.addEventListener('input', (event) => {
    if (headerPreview) headerPreview.style.color = event.currentTarget.value;
});

fileInput?.addEventListener('change', () => {
    if (activeEditor) uploadImage(activeEditor, fileInput.files?.[0]);
});

form?.addEventListener('submit', () => {
    document.querySelectorAll('.nt-editor').forEach((root) => {
        const field = document.querySelector(root.dataset.field);
        const quill = root.__newsletterQuill;
        if (field && quill) field.value = quill.root.innerHTML;
    });
});
