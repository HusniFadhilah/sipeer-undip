import Quill from 'quill';
import 'quill/dist/quill.snow.css';

const Font = Quill.import('attributors/style/font');
Font.whitelist = ['Arial', 'Georgia', 'Times New Roman', 'Tahoma', 'Verdana'];
const Size = Quill.import('attributors/style/size');
Size.whitelist = ['10px', '12px', '14px', '16px', '18px', '20px', '24px', '28px', '32px'];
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

const container = document.getElementById('email-body-editor');
const toolbar = document.getElementById('email-editor-toolbar');
const bodyField = document.getElementById('email-body');
const imageInput = document.getElementById('email-editor-image-upload');
const imageStatus = document.getElementById('email-editor-image-status');

if (container && toolbar && bodyField && imageInput) {
    const uploadUrl = container.dataset.uploadUrl;
    const csrfToken = document.querySelector('meta[name="csrf-token"]')?.content
        || document.querySelector('#email-form input[name="_token"]')?.value
        || '';
    let pendingImageRange = null;

    const quill = new Quill(container, {
        theme: 'snow',
        placeholder: container.dataset.placeholder || '',
        formats: ['header', 'bold', 'italic', 'underline', 'strike', 'list', 'blockquote', 'link', 'image', 'font', 'size', 'color', 'background', 'align'],
        modules: {
            toolbar: {
                container: toolbar,
                handlers: {
                    image() {
                        pendingImageRange = this.quill.getSelection(true);
                        imageInput.click();
                    },
                },
            },
        },
    });

    const initialHtml = window.SIPEER_NEWSLETTER_INITIAL_BODY_HTML || '';
    if (initialHtml.trim()) {
        quill.clipboard.dangerouslyPasteHTML(initialHtml, 'silent');
    }

    function reportUploadError() {
        imageStatus.textContent = container.dataset.imageError || '';
        imageStatus.classList.add('text-red-600');
    }

    async function uploadImage(file, insertIndex = null) {
        if (!file || !file.type.startsWith('image/') || file.size > 5 * 1024 * 1024) {
            reportUploadError();
            return;
        }

        imageStatus.textContent = container.dataset.imageUploading || '';
        imageStatus.classList.remove('text-red-600');

        const formData = new FormData();
        formData.append('image', file);

        try {
            const response = await fetch(uploadUrl, {
                method: 'POST',
                headers: {
                    'X-CSRF-TOKEN': csrfToken,
                    'Accept': 'application/json',
                },
                body: formData,
            });
            const data = await response.json();
            if (!response.ok || !data.url) throw new Error('Upload failed');

            const range = quill.getSelection(true);
            const index = insertIndex ?? pendingImageRange?.index ?? range?.index ?? Math.max(0, quill.getLength() - 1);
            const alt = window.prompt(container.dataset.imageAltPrompt || '', '') || '';
            quill.insertEmbed(index, 'image', data.url, 'user');
            const image = Array.from(quill.root.querySelectorAll('img'))
                .find((node) => node.getAttribute('src') === data.url);
            if (image) image.alt = alt;
            quill.setSelection(Math.min(index + 1, quill.getLength() - 1), 0, 'silent');
            imageStatus.textContent = '';
            window.dispatchEvent(new CustomEvent('newsletter-editor:change'));
        } catch (error) {
            reportUploadError();
        } finally {
            pendingImageRange = null;
            imageInput.value = '';
        }
    }

    imageInput.addEventListener('change', () => uploadImage(imageInput.files?.[0]));

    // Upload pasted screenshots as normal image files instead of embedding base64 data in the email.
    quill.root.addEventListener('paste', (event) => {
        const items = Array.from(event.clipboardData?.items || []);
        const imageItem = items.find((item) => item.type.startsWith('image/'));
        if (!imageItem) return;

        const file = imageItem.getAsFile();
        if (!file) return;
        event.preventDefault();

        const range = quill.getSelection(true);
        const index = range?.index ?? Math.max(0, quill.getLength() - 1);
        const pastedText = event.clipboardData?.getData('text/plain') || '';
        if (pastedText) quill.insertText(index, pastedText, 'user');
        uploadImage(file, index + pastedText.length);
    }, true);

    quill.on('text-change', () => window.dispatchEvent(new CustomEvent('newsletter-editor:change')));
    window.dispatchEvent(new CustomEvent('newsletter-editor:ready', { detail: { quill } }));
}
