// Newsletter block builder for the compose page ("Susun blok" mode).
// State is { blocks, style }; every change is written to the hidden blocks_json/style_json
// fields and announced with the window event `newsletter-blocks:change`. The server
// (NewsletterBlockRenderer) is the authority: the limits below only mirror it in the UI.
// All user data is written with textContent/value, never innerHTML.

export const BLOCK_TYPES = ['header', 'text', 'image', 'featured', 'grid', 'button', 'divider', 'footer', 'response'];
export const LIMITS = { blocks: 40, cards: 12, socials: 8, text: 2000, summary: 1000, short: 200, url: 2048 };
export const FONTS = ['Arial', 'Georgia', 'Times New Roman', 'Tahoma', 'Verdana'];
export const STYLE_DEFAULTS = {
    accent: '#123b70',
    title_color: '#123b70',
    body_color: '#334155',
    page_background: '#f1f5f9',
    content_background: '#ffffff',
    font: 'Arial',
};
const STYLE_COLORS = ['accent', 'title_color', 'body_color', 'page_background', 'content_background'];
const URL_FIELDS = new Set(['logo_url', 'url', 'image_url', 'link']);
const COLOR_PATTERN = /^#[0-9a-fA-F]{6}$/;

// For the few APIs that take HTML strings (Swal.showValidationMessage).
export function escapeHtml(value) {
    return String(value ?? '').replace(/[&<>"']/g, (ch) => ({
        '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#39;',
    })[ch]);
}

export function defaultCard() {
    return { image_url: '', title: '', summary: '', link: '', link_label: '' };
}

export function defaultSocial() {
    return { label: '', url: '' };
}

export function defaultBlock(type) {
    switch (type) {
        case 'header': return { type, logo_url: '', title: '', subtitle: '', edition: '', background: '#123b70' };
        case 'text': return { type, text: '' };
        case 'image': return { type, url: '', alt: '', link: '' };
        case 'featured': return { type, image_url: '', title: '', summary: '', link: '', button_label: '' };
        case 'grid': return { type, cards: [defaultCard(), defaultCard()] };
        case 'button': return { type, label: '', link: '', background: '#123b70' };
        case 'divider': return { type };
        case 'footer': return { type, text: '', socials: [], background: '#14345f' };
        case 'response': return { type };
        default: return null;
    }
}

export function fieldMax(key) {
    if (URL_FIELDS.has(key)) return LIMITS.url;
    if (key === 'text') return LIMITS.text;
    if (key === 'summary') return LIMITS.summary;
    return LIMITS.short;
}

const isObject = (value) => value !== null && typeof value === 'object' && !Array.isArray(value);
const toText = (value, max) => (typeof value === 'string' || typeof value === 'number' ? String(value).slice(0, max) : '');
const toColor = (value, fallback) => (typeof value === 'string' && COLOR_PATTERN.test(value.trim()) ? value.trim().toLowerCase() : fallback);

function fillStrings(target, source) {
    Object.keys(target).forEach((key) => { target[key] = toText(source[key], fieldMax(key)); });
    return target;
}

/**
 * Returns a fresh, well-formed copy of the given blocks (unknown types dropped, missing
 * fields filled, limits applied, only the first Respons block kept). Never mutates input.
 */
export function normalizeLocal(blocks) {
    if (!Array.isArray(blocks)) return [];

    const result = [];
    let hasResponse = false;
    for (const raw of blocks) {
        if (result.length >= LIMITS.blocks) break;
        if (!isObject(raw)) continue;
        const block = defaultBlock(raw.type);
        if (!block) continue;
        if (block.type === 'response') {
            if (hasResponse) continue;
            hasResponse = true;
        }

        Object.keys(block).forEach((key) => {
            if (key === 'type') return;
            if (key === 'cards') {
                block.cards = (Array.isArray(raw.cards) ? raw.cards : [])
                    .filter(isObject).slice(0, LIMITS.cards).map((card) => fillStrings(defaultCard(), card));
            } else if (key === 'socials') {
                block.socials = (Array.isArray(raw.socials) ? raw.socials : [])
                    .filter(isObject).slice(0, LIMITS.socials).map((social) => fillStrings(defaultSocial(), social));
            } else if (key === 'background') {
                block.background = toColor(raw.background, block.background);
            } else {
                block[key] = toText(raw[key], fieldMax(key));
            }
        });
        result.push(block);
    }

    return result;
}

export function normalizeStyleLocal(style) {
    const source = isObject(style) ? style : {};
    const result = {};
    STYLE_COLORS.forEach((key) => { result[key] = toColor(source[key], STYLE_DEFAULTS[key]); });
    result.font = FONTS.includes(source.font) ? source.font : STYLE_DEFAULTS.font;
    return result;
}

/** Moves list[index] by delta in place. Returns the new index, or -1 when the move is impossible. */
export function moveItem(list, index, delta) {
    const target = index + delta;
    if (index < 0 || index >= list.length || target < 0 || target >= list.length) return -1;
    const [item] = list.splice(index, 1);
    list.splice(target, 0, item);
    return target;
}

export function isHttpUrl(value) {
    const trimmed = String(value ?? '').trim();
    if (trimmed === '') return true;
    if (/\s/.test(trimmed)) return false;
    try {
        const url = new URL(trimmed);
        return url.protocol === 'http:' || url.protocol === 'https:';
    } catch (error) {
        return false;
    }
}

export function formatText(template, params = {}) {
    return Object.entries(params).reduce((text, [key, value]) => text.split(`:${key}`).join(String(value)), String(template ?? ''));
}

export function blockSummary(block) {
    const candidates = [block.title, block.text, block.label, block.alt, block.cards?.[0]?.title];
    const text = (candidates.find((value) => typeof value === 'string' && value.trim() !== '') || '').replace(/\s+/g, ' ').trim();
    return text.length > 60 ? `${text.slice(0, 57)}...` : text;
}

function parseJson(text, fallback = null) {
    try {
        return text ? JSON.parse(text) : fallback;
    } catch (error) {
        return fallback;
    }
}

function el(tag, className = '', text = null) {
    const node = document.createElement(tag);
    if (className) node.className = className;
    if (text !== null) node.textContent = text;
    return node;
}

function initBlockBuilder(root) {
    const T = parseJson(document.getElementById('newsletter-blocks-text')?.textContent, {}) || {};
    const t = (key, params) => formatText(key.split('.').reduce((value, part) => value?.[part], T) ?? key, params);
    const templateData = parseJson(document.getElementById('newsletter-templates-data')?.textContent, {}) || {};
    const templates = new Map((templateData.templates || []).map((template) => [String(template.id), template]));

    const layoutField = document.getElementById('layout-mode');
    const blocksField = document.getElementById('blocks-json');
    const styleField = document.getElementById('style-json');
    const templateIdField = document.getElementById('newsletter-template-id');
    const templateSelect = document.getElementById('block-template-select');
    const saveTemplateButton = document.getElementById('btn-save-block-template');
    const deleteTemplateButton = document.getElementById('btn-delete-block-template');
    const templateStatus = document.getElementById('block-template-status');
    const builderSection = document.getElementById('block-builder-section');
    const builderError = document.getElementById('block-builder-error');
    const richSection = document.getElementById('rich-editor-section');
    const bodyField = document.getElementById('email-body');
    const responseTypeField = document.getElementById('response-type');
    const modeButtons = Array.from(document.querySelectorAll('#layout-mode-rich, #layout-mode-blocks'));
    if (!layoutField || !blocksField || !styleField || !templateIdField || !templateSelect || !builderSection || !richSection || !bodyField) return;

    const csrfToken = document.querySelector('meta[name="csrf-token"]')?.content
        || document.querySelector('#email-form input[name="_token"]')?.value
        || '';
    const state = {
        blocks: normalizeLocal(parseJson(blocksField.value, [])),
        style: normalizeStyleLocal(parseJson(styleField.value, {})),
    };
    const expanded = new WeakMap();
    // True only while the builder holds an unedited copy of a template; anything else asks before being replaced.
    let pristineTemplateCopy = false;
    let idCounter = 0;
    const nextId = (prefix) => `bb-${prefix}-${++idCounter}`;

    // One hidden file input serves every "Unggah" button.
    const fileInput = el('input', 'hidden');
    fileInput.type = 'file';
    fileInput.accept = 'image/jpeg,image/png,image/gif,image/webp';
    fileInput.tabIndex = -1;
    fileInput.setAttribute('aria-hidden', 'true');
    builderSection.appendChild(fileInput);
    let pendingUpload = null;

    function syncHidden() {
        blocksField.value = JSON.stringify(state.blocks);
        styleField.value = JSON.stringify(state.style);
        window.dispatchEvent(new CustomEvent('newsletter-blocks:change', { detail: { blocks: state.blocks.length } }));
    }

    function changed() {
        pristineTemplateCopy = false;
        syncHidden();
    }

    function setStatus(message, isError = false) {
        if (!templateStatus) return;
        templateStatus.textContent = message || '';
        templateStatus.classList.toggle('text-red-600', isError);
    }

    // ── Block operations ────────────────────────────────────────
    function addBlock(type) {
        if (state.blocks.length >= LIMITS.blocks) return;
        if (type === 'response' && state.blocks.some((block) => block.type === 'response')) return;
        const block = defaultBlock(type);
        if (!block) return;
        expanded.set(block, true);
        state.blocks.push(block);
        changed();
        renderForm(`block-${state.blocks.length - 1}-toggle`);
    }

    function moveBlock(index, delta) {
        const target = moveItem(state.blocks, index, delta);
        if (target < 0) return;
        changed();
        const direction = delta < 0 ? 'up' : 'down';
        const atEdge = (delta < 0 && target === 0) || (delta > 0 && target === state.blocks.length - 1);
        renderForm(atEdge ? `block-${target}-toggle` : `block-${target}-${direction}`);
    }

    function removeBlock(index) {
        if (index < 0 || index >= state.blocks.length) return;
        state.blocks.splice(index, 1);
        changed();
        renderForm(state.blocks.length ? `block-${Math.min(index, state.blocks.length - 1)}-toggle` : 'add-block');
    }

    // ── Field builders ──────────────────────────────────────────
    function textField(container, target, key, label, options = {}) {
        const { multiline = false, hint = '', upload = false, onInput = null, focusKey = '', format = false } = options;
        const wrap = el('div');
        const id = nextId('field');
        const labelNode = el('label', 'ec-label', label);
        labelNode.htmlFor = id;
        const input = el(multiline ? 'textarea' : 'input', multiline ? 'ec-input resize-y' : 'ec-input');
        input.id = id;
        if (multiline) input.rows = key === 'text' ? 5 : 3;
        else {
            input.type = 'text';
            if (URL_FIELDS.has(key)) {
                input.inputMode = 'url';
                input.autocomplete = 'off';
                input.spellcheck = false;
                input.placeholder = 'https://';
            }
        }
        input.maxLength = fieldMax(key);
        input.value = target[key] ?? '';
        if (focusKey) input.dataset.focusKey = focusKey;

        const describedBy = [];
        let hintNode = null;
        if (hint) {
            hintNode = el('p', 'text-xs text-gray-500 mt-1', hint);
            hintNode.id = nextId('hint');
            describedBy.push(hintNode.id);
        }
        let warning = null;
        if (URL_FIELDS.has(key)) {
            warning = el('p', 'text-xs text-amber-700 mt-1', t('url_invalid'));
            warning.id = nextId('warn');
            warning.hidden = isHttpUrl(input.value);
            describedBy.push(warning.id);
        }
        let uploadStatus = null;
        if (upload) {
            uploadStatus = el('p', 'ec-editor-status');
            uploadStatus.id = nextId('upload');
            uploadStatus.setAttribute('role', 'status');
            uploadStatus.setAttribute('aria-live', 'polite');
            describedBy.push(uploadStatus.id);
        }
        if (describedBy.length) input.setAttribute('aria-describedby', describedBy.join(' '));

        input.addEventListener('input', () => {
            target[key] = input.value;
            if (warning) warning.hidden = isHttpUrl(input.value);
            onInput?.();
            changed();
        });

        wrap.appendChild(labelNode);
        if (format) {
            const bar = el('div', 'flex gap-1 mb-1');
            [['bold', '**', 'B', 'font-bold'], ['italic', '*', 'I', 'italic']].forEach(([name, mark, glyph, cls]) => {
                const button = el('button', 'ec-btn-secondary', glyph);
                button.type = 'button';
                button.classList.add(cls);
                button.setAttribute('aria-label', t('format_' + name));
                button.title = t('format_' + name);
                button.addEventListener('click', () => {
                    const start = input.selectionStart ?? input.value.length;
                    const end = input.selectionEnd ?? start;
                    const picked = input.value.slice(start, end);
                    const room = input.maxLength - input.value.length;
                    if (room < mark.length * 2) return;
                    input.value = input.value.slice(0, start) + mark + picked + mark + input.value.slice(end);
                    const caret = picked ? end + mark.length * 2 : start + mark.length;
                    input.focus();
                    input.setSelectionRange(picked ? start : caret, caret);
                    input.dispatchEvent(new Event('input', { bubbles: true }));
                });
                bar.appendChild(button);
            });
            wrap.appendChild(bar);
        }
        if (upload) {
            const row = el('div', 'flex gap-2');
            input.classList.add('min-w-0', 'flex-1');
            const button = el('button', 'ec-btn-secondary', t('upload'));
            button.type = 'button';
            button.setAttribute('aria-label', t('upload_label', { field: label }));
            button.addEventListener('click', () => {
                pendingUpload = { input, status: uploadStatus, button };
                fileInput.value = '';
                fileInput.click();
            });
            row.append(input, button);
            wrap.appendChild(row);
        } else {
            wrap.appendChild(input);
        }
        [hintNode, warning, uploadStatus].forEach((node) => { if (node) wrap.appendChild(node); });
        container.appendChild(wrap);
        return input;
    }

    function colorField(container, target, key, label, fallback) {
        const wrap = el('div', 'flex items-center gap-2');
        const id = nextId('color');
        const input = el('input', 'ec-color');
        input.type = 'color';
        input.id = id;
        input.value = toColor(target[key], fallback);
        const labelNode = el('label', 'text-xs font-semibold text-gray-600', label);
        labelNode.htmlFor = id;
        input.addEventListener('input', () => {
            target[key] = toColor(input.value, fallback);
            changed();
        });
        wrap.append(input, labelNode);
        container.appendChild(wrap);
        return input;
    }

    function smallButton(text, ariaLabel, focusKey, onClick, className = 'ec-btn-secondary') {
        const button = el('button', className, text);
        button.type = 'button';
        if (ariaLabel) button.setAttribute('aria-label', ariaLabel);
        if (focusKey) button.dataset.focusKey = focusKey;
        button.addEventListener('click', onClick);
        return button;
    }

    function limitNote(container, reached, message) {
        if (reached) container.appendChild(el('p', 'text-xs text-gray-500', message));
    }

    function renderCards(container, block, index, refreshSummary) {
        block.cards.forEach((card, cardIndex) => {
            const number = cardIndex + 1;
            const box = el('div', 'ec-subcard space-y-2');
            const head = el('div', 'flex items-center justify-between gap-2');
            head.appendChild(el('h4', 'text-xs font-bold text-gray-600', t('card_heading', { number })));
            head.appendChild(smallButton('✕', t('remove_card', { number }), '', () => {
                block.cards.splice(cardIndex, 1);
                changed();
                renderForm(`block-${index}-add-card`);
            }, 'ec-icon-btn ec-danger'));
            box.appendChild(head);
            textField(box, card, 'image_url', t('fields.image_url'), { upload: true, focusKey: `block-${index}-card-${cardIndex}` });
            textField(box, card, 'title', t('fields.title'), { onInput: refreshSummary });
            textField(box, card, 'summary', t('fields.summary'), { multiline: true });
            textField(box, card, 'link', t('fields.link'));
            textField(box, card, 'link_label', t('fields.link_label'));
            container.appendChild(box);
        });
        const full = block.cards.length >= LIMITS.cards;
        const add = smallButton(t('add_card'), '', `block-${index}-add-card`, () => {
            if (block.cards.length >= LIMITS.cards) return;
            block.cards.push(defaultCard());
            changed();
            renderForm(`block-${index}-card-${block.cards.length - 1}`);
        });
        add.disabled = full;
        container.appendChild(add);
        limitNote(container, full, t('max_cards', { max: LIMITS.cards }));
    }

    function renderSocials(container, block, index) {
        const group = el('div', 'space-y-2');
        group.appendChild(el('h4', 'ec-label', t('socials_heading')));
        block.socials.forEach((social, socialIndex) => {
            const number = socialIndex + 1;
            const box = el('div', 'ec-subcard space-y-2');
            const head = el('div', 'flex items-center justify-between gap-2');
            head.appendChild(el('h5', 'text-xs font-bold text-gray-600', t('social_heading', { number })));
            head.appendChild(smallButton('✕', t('remove_social', { number }), '', () => {
                block.socials.splice(socialIndex, 1);
                changed();
                renderForm(`block-${index}-add-social`);
            }, 'ec-icon-btn ec-danger'));
            box.appendChild(head);
            const fields = el('div', 'grid grid-cols-1 sm:grid-cols-2 gap-2');
            textField(fields, social, 'label', t('fields.social_label'), { focusKey: `block-${index}-social-${socialIndex}` });
            textField(fields, social, 'url', t('fields.social_url'));
            box.appendChild(fields);
            group.appendChild(box);
        });
        const full = block.socials.length >= LIMITS.socials;
        const add = smallButton(t('add_social'), '', `block-${index}-add-social`, () => {
            if (block.socials.length >= LIMITS.socials) return;
            block.socials.push(defaultSocial());
            changed();
            renderForm(`block-${index}-social-${block.socials.length - 1}`);
        });
        add.disabled = full;
        group.appendChild(add);
        limitNote(group, full, t('max_socials', { max: LIMITS.socials }));
        container.appendChild(group);
    }

    function renderFields(container, block, index, refreshSummary) {
        const opts = { onInput: refreshSummary };
        switch (block.type) {
            case 'header':
                textField(container, block, 'logo_url', t('fields.logo_url'), { upload: true });
                textField(container, block, 'title', t('fields.title'), opts);
                textField(container, block, 'subtitle', t('fields.subtitle'));
                textField(container, block, 'edition', t('fields.edition'));
                colorField(container, block, 'background', t('fields.background'), '#123b70');
                break;
            case 'text':
                textField(container, block, 'text', t('fields.text'), { ...opts, multiline: true, format: true, hint: t('text_hint') });
                break;
            case 'image':
                textField(container, block, 'url', t('fields.url'), { upload: true });
                textField(container, block, 'alt', t('fields.alt'), opts);
                textField(container, block, 'link', t('fields.link'));
                break;
            case 'featured':
                textField(container, block, 'image_url', t('fields.image_url'), { upload: true });
                textField(container, block, 'title', t('fields.title'), opts);
                textField(container, block, 'summary', t('fields.summary'), { multiline: true });
                textField(container, block, 'link', t('fields.link'));
                textField(container, block, 'button_label', t('fields.button_label'));
                break;
            case 'grid':
                renderCards(container, block, index, refreshSummary);
                break;
            case 'button':
                textField(container, block, 'label', t('fields.label'), opts);
                textField(container, block, 'link', t('fields.link'));
                colorField(container, block, 'background', t('fields.background'), '#123b70');
                break;
            case 'footer':
                textField(container, block, 'text', t('fields.text'), { ...opts, multiline: true });
                renderSocials(container, block, index);
                colorField(container, block, 'background', t('fields.background'), '#14345f');
                break;
            case 'divider':
                container.appendChild(el('p', 'text-xs text-gray-500', t('divider_note')));
                break;
            case 'response': {
                container.appendChild(el('p', 'text-xs text-gray-600', t('response_note')));
                const inactive = el('p', 'text-xs text-amber-800 bg-amber-50 border border-amber-200 rounded-lg px-3 py-2', t('response_inactive'));
                inactive.dataset.responseInactive = '1';
                inactive.hidden = responseTypeField?.value !== 'none';
                container.appendChild(inactive);
                break;
            }
            default:
                break;
        }
    }

    function renderBlock(block, index) {
        const position = index + 1;
        const typeLabel = t(`types.${block.type}`);
        const positionLabel = t('block_position', { position, type: typeLabel });
        const isOpen = expanded.get(block) === true;

        const item = el('li', 'ec-block-card');
        const head = el('div', 'ec-block-head');
        const bodyId = nextId('block');

        const toggle = el('button', 'ec-block-toggle');
        toggle.type = 'button';
        toggle.dataset.focusKey = `block-${index}-toggle`;
        toggle.setAttribute('aria-expanded', String(isOpen));
        toggle.setAttribute('aria-controls', bodyId);
        const chevron = el('span', 'ec-chevron', '›');
        chevron.setAttribute('aria-hidden', 'true');
        const title = el('span', 'whitespace-nowrap', `${position}. ${typeLabel}`);
        const summary = el('span', 'ec-block-summary', blockSummary(block));
        toggle.append(chevron, title, summary);

        const up = smallButton('↑', `${t('move_up')}: ${positionLabel}`, `block-${index}-up`, () => moveBlock(index, -1), 'ec-icon-btn');
        up.disabled = index === 0;
        const down = smallButton('↓', `${t('move_down')}: ${positionLabel}`, `block-${index}-down`, () => moveBlock(index, 1), 'ec-icon-btn');
        down.disabled = index === state.blocks.length - 1;
        const remove = smallButton('✕', `${t('remove')}: ${positionLabel}`, `block-${index}-remove`, () => removeBlock(index), 'ec-icon-btn ec-danger');
        head.append(toggle, up, down, remove);

        const body = el('div', 'ec-block-body space-y-3');
        body.id = bodyId;
        body.setAttribute('role', 'group');
        body.setAttribute('aria-label', positionLabel);
        body.hidden = !isOpen;
        renderFields(body, block, index, () => { summary.textContent = blockSummary(block); });

        toggle.addEventListener('click', () => {
            const open = toggle.getAttribute('aria-expanded') !== 'true';
            expanded.set(block, open);
            toggle.setAttribute('aria-expanded', String(open));
            body.hidden = !open;
        });

        item.append(head, body);
        return item;
    }

    function renderAddMenu(container) {
        const wrap = el('div');
        const full = state.blocks.length >= LIMITS.blocks;
        const menuId = nextId('menu');
        // The menu uses the `hidden` class (not the attribute): its `flex` class would override [hidden].
        const toggle = smallButton(t('add_block'), '', 'add-block', () => {
            const open = menu.classList.contains('hidden');
            menu.classList.toggle('hidden', !open);
            toggle.setAttribute('aria-expanded', String(open));
            if (open) menu.querySelector('button:not(:disabled)')?.focus();
        });
        toggle.disabled = full;
        toggle.setAttribute('aria-expanded', 'false');
        toggle.setAttribute('aria-controls', menuId);

        const menu = el('div', 'hidden mt-2 flex flex-wrap gap-2 rounded-lg border border-gray-200 bg-gray-50 p-2');
        menu.id = menuId;
        menu.setAttribute('role', 'group');
        menu.setAttribute('aria-label', t('add_block_menu'));
        const hasResponse = state.blocks.some((block) => block.type === 'response');
        BLOCK_TYPES.forEach((type) => {
            const option = smallButton(t(`types.${type}`), '', '', () => addBlock(type));
            option.disabled = type === 'response' && hasResponse;
            menu.appendChild(option);
        });
        menu.addEventListener('keydown', (event) => {
            if (event.key !== 'Escape') return;
            event.preventDefault();
            menu.classList.add('hidden');
            toggle.setAttribute('aria-expanded', 'false');
            toggle.focus();
        });

        wrap.append(toggle, menu);
        limitNote(wrap, full, t('max_blocks', { max: LIMITS.blocks }));
        container.appendChild(wrap);
    }

    function renderStyle(container) {
        const fieldset = el('fieldset', 'rounded-lg border border-gray-200 p-3');
        fieldset.appendChild(el('legend', 'ec-label px-1 mb-0', t('style_heading')));
        const grid = el('div', 'grid grid-cols-1 sm:grid-cols-2 gap-3 mt-1');
        STYLE_COLORS.forEach((key) => colorField(grid, state.style, key, t(`style.${key}`), STYLE_DEFAULTS[key]));

        const fontWrap = el('div', 'sm:col-span-2');
        const fontId = nextId('font');
        const fontLabel = el('label', 'ec-label', t('style.font'));
        fontLabel.htmlFor = fontId;
        const font = el('select', 'ec-input');
        font.id = fontId;
        font.dataset.select2 = 'false';
        FONTS.forEach((name) => font.appendChild(new Option(name, name, false, name === state.style.font)));
        font.addEventListener('change', () => {
            state.style.font = FONTS.includes(font.value) ? font.value : STYLE_DEFAULTS.font;
            changed();
        });
        fontWrap.append(fontLabel, font);
        grid.appendChild(fontWrap);
        fieldset.appendChild(grid);
        container.appendChild(fieldset);
    }

    function renderForm(focusKey = null) {
        idCounter = 0;
        root.replaceChildren();

        const heading = el('div', 'flex items-center justify-between gap-2 flex-wrap');
        heading.appendChild(el('h3', 'text-sm font-bold text-gray-700', t('blocks_heading')));
        heading.appendChild(el('span', 'text-xs text-gray-400', `${state.blocks.length}/${LIMITS.blocks}`));
        root.appendChild(heading);
        root.appendChild(el('p', 'text-xs text-gray-500 mt-1 mb-2', t('response_auto_hint')));

        if (state.blocks.length === 0) {
            root.appendChild(el('p', 'text-sm text-gray-400 border border-dashed border-gray-300 rounded-lg px-3 py-4 text-center mb-2', t('blocks_empty')));
        } else {
            const list = el('ol', 'space-y-2 mb-3');
            state.blocks.forEach((block, index) => list.appendChild(renderBlock(block, index)));
            root.appendChild(list);
        }

        renderAddMenu(root);
        const styleWrap = el('div', 'mt-4');
        renderStyle(styleWrap);
        root.appendChild(styleWrap);

        if (focusKey) root.querySelector(`[data-focus-key="${focusKey}"]`)?.focus();
    }

    function updateResponseNotes() {
        const inactive = responseTypeField?.value === 'none';
        root.querySelectorAll('[data-response-inactive]').forEach((node) => { node.hidden = !inactive; });
    }

    // ── Image upload (same endpoint and CSRF pattern as the Quill editor) ──
    fileInput.addEventListener('change', async () => {
        const file = fileInput.files?.[0];
        const target = pendingUpload;
        pendingUpload = null;
        if (!file || !target) return;
        const report = (message, isError) => {
            target.status.textContent = message;
            target.status.classList.toggle('text-red-600', isError);
        };
        if (!file.type.startsWith('image/') || file.size > 5 * 1024 * 1024) {
            report(t('upload_error'), true);
            return;
        }

        report(t('uploading'), false);
        target.button.disabled = true;
        const formData = new FormData();
        formData.append('image', file);
        try {
            const response = await fetch(root.dataset.uploadUrl, {
                method: 'POST',
                headers: { 'X-CSRF-TOKEN': csrfToken, 'Accept': 'application/json' },
                body: formData,
            });
            const data = await response.json();
            if (!response.ok || !data.url) throw new Error('Upload failed');
            target.input.value = data.url;
            target.input.dispatchEvent(new Event('input', { bubbles: true }));
            report(t('upload_done'), false);
        } catch (error) {
            report(t('upload_error'), true);
        } finally {
            target.button.disabled = false;
            fileInput.value = '';
        }
    });

    // ── Templates ───────────────────────────────────────────────
    function selectedTemplateOption() {
        return templateSelect.selectedOptions[0] || null;
    }

    function updateDeleteButton() {
        if (!deleteTemplateButton) return;
        const option = selectedTemplateOption();
        const isSystem = option?.dataset.system === '1';
        deleteTemplateButton.disabled = !option || !option.value || isSystem;
        deleteTemplateButton.title = isSystem ? t('delete_template_system') : '';
    }

    function applyTemplate(template) {
        state.blocks = normalizeLocal(template.blocks);
        state.style = normalizeStyleLocal(template.style);
        templateIdField.value = String(template.id);
        templateSelect.value = String(template.id);
        pristineTemplateCopy = true;
        updateDeleteButton();
        renderForm();
        syncHidden();
    }

    async function confirmDialog({ title, text, confirmText, color = '#F37021', icon = 'question' }) {
        if (!window.Swal) return window.confirm(`${title}\n\n${text}`);
        const result = await window.Swal.fire({
            title,
            text,
            icon,
            showCancelButton: true,
            confirmButtonColor: color,
            cancelButtonColor: '#6b7280',
            confirmButtonText: confirmText,
            cancelButtonText: t('cancel'),
            reverseButtons: true,
        });
        return result.isConfirmed;
    }

    templateSelect.addEventListener('change', async () => {
        const id = templateSelect.value;
        setStatus('');
        if (!id) {
            templateIdField.value = '';
            updateDeleteButton();
            syncHidden();
            return;
        }
        const template = templates.get(id);
        if (!template) return;
        if (!pristineTemplateCopy && state.blocks.length > 0) {
            const confirmed = await confirmDialog({
                title: t('replace_confirm_title'),
                text: t('replace_confirm_text', { name: template.name }),
                confirmText: t('replace_confirm_button'),
            });
            if (!confirmed) {
                templateSelect.value = templates.has(templateIdField.value) ? templateIdField.value : '';
                updateDeleteButton();
                return;
            }
        }
        applyTemplate(template);
    });

    async function storeTemplate(name) {
        const blocksJson = JSON.stringify(state.blocks);
        const styleJson = JSON.stringify(state.style);
        const response = await fetch(root.dataset.templateStoreUrl, {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'Accept': 'application/json',
                'X-CSRF-TOKEN': csrfToken,
                'X-Requested-With': 'XMLHttpRequest',
            },
            body: JSON.stringify({ name, blocks_json: blocksJson, style_json: styleJson }),
        });
        const data = await response.json().catch(() => ({}));
        if (!response.ok || !data.id) {
            throw new Error(data.errors?.name?.[0] || data.error || data.message || t('save_template_failed'));
        }
        // Keep the server-normalized copy (what will actually be stored and rendered).
        return {
            id: data.id,
            name: data.name,
            blocks: Array.isArray(data.blocks) ? data.blocks : JSON.parse(blocksJson),
            style: data.style && typeof data.style === 'object' ? data.style : JSON.parse(styleJson),
            is_system: false,
        };
    }

    function addSavedTemplate(template) {
        templates.set(String(template.id), template);
        const option = new Option(template.name, String(template.id));
        option.dataset.system = '0';
        templateSelect.appendChild(option);
        templateSelect.value = String(template.id);
        templateIdField.value = String(template.id);
        pristineTemplateCopy = true;
        updateDeleteButton();
        syncHidden();
        setStatus(t('save_template_success', { name: template.name }));
    }

    function showBlocksRequired() {
        builderError?.classList.remove('hidden');
        builderError?.scrollIntoView({ block: 'center', behavior: 'smooth' });
    }

    saveTemplateButton?.addEventListener('click', async () => {
        if (state.blocks.length === 0) {
            showBlocksRequired();
            return;
        }
        setStatus('');
        if (!window.Swal) {
            const name = (window.prompt(t('save_template_prompt'), '') || '').trim();
            if (!name) return;
            try {
                addSavedTemplate(await storeTemplate(name));
            } catch (error) {
                setStatus(error.message, true);
            }
            return;
        }
        const result = await window.Swal.fire({
            title: t('save_template_title'),
            input: 'text',
            inputLabel: t('save_template_prompt'),
            inputPlaceholder: t('save_template_placeholder'),
            inputAttributes: { maxlength: '100', autocomplete: 'off' },
            showCancelButton: true,
            confirmButtonColor: '#F37021',
            cancelButtonColor: '#6b7280',
            confirmButtonText: t('save_template_confirm'),
            cancelButtonText: t('cancel'),
            reverseButtons: true,
            showLoaderOnConfirm: true,
            inputValidator: (value) => (!value || !value.trim() ? t('save_template_name_required') : undefined),
            preConfirm: async (value) => {
                try {
                    return await storeTemplate(value.trim());
                } catch (error) {
                    // showValidationMessage renders HTML: escape the server message.
                    window.Swal.showValidationMessage(escapeHtml(error.message));
                    return false;
                }
            },
            allowOutsideClick: () => !window.Swal.isLoading(),
        });
        if (result.isConfirmed && result.value) addSavedTemplate(result.value);
    });

    deleteTemplateButton?.addEventListener('click', async () => {
        const option = selectedTemplateOption();
        const id = option?.value;
        const template = id ? templates.get(id) : null;
        if (!template || option.dataset.system === '1') return;
        const confirmed = await confirmDialog({
            title: t('delete_template_title'),
            text: t('delete_template_text', { name: template.name }),
            confirmText: t('delete_template_confirm'),
            color: '#dc2626',
            icon: 'warning',
        });
        if (!confirmed) return;

        try {
            const response = await fetch(root.dataset.templateDestroyUrl.replace('__ID__', encodeURIComponent(id)), {
                method: 'DELETE',
                headers: { 'Accept': 'application/json', 'X-CSRF-TOKEN': csrfToken, 'X-Requested-With': 'XMLHttpRequest' },
            });
            const data = await response.json().catch(() => ({}));
            if (!response.ok || !data.ok) throw new Error(data.error || t('delete_template_failed'));
            templates.delete(id);
            option.remove();
            templateSelect.value = '';
            if (templateIdField.value === id) templateIdField.value = '';
            updateDeleteButton();
            syncHidden();
            setStatus('');
        } catch (error) {
            setStatus(error.message || t('delete_template_failed'), true);
        }
    });

    // ── Mode switch ─────────────────────────────────────────────
    function setMode(mode, initial = false) {
        const blocks = mode === 'blocks';
        layoutField.value = blocks ? 'blocks' : 'rich';
        modeButtons.forEach((button) => button.setAttribute('aria-pressed', String(button.dataset.mode === layoutField.value)));
        builderSection.classList.toggle('hidden', !blocks);
        richSection.classList.toggle('hidden', blocks);
        // Rich mode must not submit builder data; blocks mode must not submit (or require) the body.
        [blocksField, styleField, templateIdField].forEach((field) => { field.disabled = !blocks; });
        bodyField.disabled = blocks;
        bodyField.required = !blocks && !bodyField.classList.contains('hidden');
        if (blocks && !initial && state.blocks.length === 0) {
            const first = Array.from(templateSelect.options).find((option) => templates.has(option.value));
            if (first) {
                applyTemplate(templates.get(first.value));
            }
        }
        syncHidden();
        if (!initial) window.dispatchEvent(new CustomEvent('newsletter-blocks:mode', { detail: { mode: layoutField.value } }));
    }

    modeButtons.forEach((button) => {
        button.addEventListener('click', () => {
            if (layoutField.value !== button.dataset.mode) setMode(button.dataset.mode);
        });
    });

    if (responseTypeField) {
        responseTypeField.addEventListener('change', updateResponseNotes);
        // The response select is enhanced by select2, whose change events only reach jQuery handlers.
        window.jQuery?.(responseTypeField).on('change.blockbuilder', updateResponseNotes);
        window.addEventListener('sipeer:ready', () => {
            window.jQuery?.(responseTypeField).off('change.blockbuilder').on('change.blockbuilder', updateResponseNotes);
        }, { once: true });
    }

    if (templates.has(templateIdField.value)) templateSelect.value = templateIdField.value;
    updateDeleteButton();
    renderForm();
    setMode(layoutField.value, true);
}

if (typeof document !== 'undefined') {
    const root = document.getElementById('block-builder');
    if (root) initBlockBuilder(root);
}
