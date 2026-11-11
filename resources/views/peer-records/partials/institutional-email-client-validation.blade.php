<script>
(() => {
    const publicDomains = new Set([
        'gmail.com', 'googlemail.com',
        'yahoo.com', 'ymail.com', 'rocketmail.com',
        'hotmail.com', 'outlook.com', 'live.com', 'msn.com',
        'icloud.com', 'me.com', 'mac.com',
        'aol.com',
        'proton.me', 'protonmail.com', 'pm.me',
        'zoho.com', 'mail.com',
        'gmx.com', 'gmx.net',
        'yandex.com', 'yandex.ru',
        'fastmail.com',
        'tutanota.com', 'tuta.com',
    ]);
    const institutionalMessage = @json(__('peer.institutional_email_required'));
    const institutionalRequired = {
        academic: @json(\App\Rules\InstitutionalEmail::isRequiredFor('academic')),
        employer: @json(\App\Rules\InstitutionalEmail::isRequiredFor('employer')),
    };
    const bannedKeywordsByType = {
        academic: @json(\App\Rules\BannedEmailKeyword::keywords('academic')),
        employer: @json(\App\Rules\BannedEmailKeyword::keywords('employer')),
    };
    const bannedKeywordTemplate = @json(__('peer.banned_email_keyword', ['word' => ':word']));
    const duplicateEmailTemplate = @json(__('peer.duplicate_email', ['type' => ':type', 'email' => ':email']));
    const duplicateRowTemplate = @json(__('peer.duplicate_email_row', ['email' => ':email']));
    const checkingMessage = @json(__('peer.checking_email'));
    const peerTypeLabels = {
        academic: @json(__('peer.academic_peer')),
        employer: @json(__('peer.employer_peer')),
    };
    const duplicateCheckUrl = @json(route('public.peer-email-check'));
    const defaultPeerType = @json($peerType ?? null);
    const ignoreId = @json(isset($peerRecord) ? $peerRecord->id : null);
    const selector = 'input[type="email"][name="email"], input[type="email"][name$="[email]"]';
    const debounceTimers = new WeakMap();
    const abortControllers = new WeakMap();

    const emailDomain = (value) => {
        const atPos = String(value || '').trim().toLowerCase().lastIndexOf('@');
        return atPos === -1 ? '' : String(value).trim().toLowerCase().slice(atPos + 1);
    };

    const isPublicDomain = (domain) => {
        if (!domain) return false;
        for (const publicDomain of publicDomains) {
            if (domain === publicDomain || domain.endsWith(`.${publicDomain}`)) {
                return true;
            }
        }
        return false;
    };

    const matchedBannedKeyword = (email, peerType) => {
        const value = String(email || '').trim().toLowerCase();
        if (!value) return null;
        return (bannedKeywordsByType[peerType] || []).find((keyword) => keyword && value.includes(keyword)) || null;
    };

    const errorClass = (input) => input.classList.contains('pub-input')
        ? 'js-peer-email-error pub-err'
        : 'js-peer-email-error text-red-500 text-xs mt-1';

    const ensureError = (input) => {
        let error = input.parentElement?.querySelector('.js-peer-email-error');
        if (!error) {
            error = document.createElement('p');
            error.className = errorClass(input);
            input.insertAdjacentElement('afterend', error);
        }
        return error;
    };

    const setInvalidClass = (input, invalid) => {
        input.classList.toggle('border-red-500', invalid);
        if (input.classList.contains('pub-input')) {
            input.style.borderColor = invalid ? '#dc2626' : '';
        }
    };

    const emailValue = (input) => String(input?.value || '').trim().toLowerCase();

    const peerTypeFor = (input) => input?.dataset?.peerType
        || input?.closest('form')?.querySelector('input[name="peer_type"]')?.value
        || defaultPeerType;

    const rowFieldName = (input, field) => {
        const match = input?.name?.match(/^rows\[(\d+)]\[email]$/);
        return match ? `rows[${match[1]}][${field}]` : null;
    };

    const rowInputValue = (input, field) => {
        const name = rowFieldName(input, field);
        return name ? input.closest('form')?.elements?.[name]?.value : null;
    };

    const ignoreIdFor = (input) => rowInputValue(input, 'id') || ignoreId;
    const yearFor = (input) => rowInputValue(input, 'year');

    const duplicateMessage = (template, replacements) => Object.entries(replacements).reduce(
        (message, [key, value]) => message.replaceAll(`:${key}`, value),
        template
    );

    const localDuplicateInput = (input) => {
        const value = emailValue(input);
        if (!value) return null;

        const peerType = peerTypeFor(input);
        return Array.from(document.querySelectorAll(selector)).find((other) => {
            if (other === input) return false;
            if (peerTypeFor(other) !== peerType) return false;
            return emailValue(other) === value;
        });
    };

    const setMessage = (input, message, invalid = Boolean(message)) => {
        const error = ensureError(input);
        error.textContent = message || '';
        error.style.display = message ? 'block' : 'none';
        input.setCustomValidity(invalid ? message : '');
        setInvalidClass(input, invalid);
    };

    const validateInstitutional = (input) => {
        if (!input?.matches?.(selector)) return true;

        const domain = emailDomain(input.value);
        const invalid = (institutionalRequired[peerTypeFor(input)] ?? true) && Boolean(input.value.trim()) && isPublicDomain(domain);
        if (invalid) {
            setMessage(input, institutionalMessage);
        }

        return !invalid;
    };

    const validateBannedKeyword = (input) => {
        if (!input?.matches?.(selector)) return true;

        const keyword = matchedBannedKeyword(input.value, peerTypeFor(input));
        if (keyword) {
            setMessage(input, duplicateMessage(bannedKeywordTemplate, { word: keyword }));
            return false;
        }

        return true;
    };

    const validateLocalDuplicate = (input) => {
        if (!input?.matches?.(selector)) return true;

        if (localDuplicateInput(input)) {
            setMessage(input, duplicateMessage(duplicateRowTemplate, { email: emailValue(input) }));
            return false;
        }

        return true;
    };

    const checkRemoteDuplicate = async (input) => {
        if (!input?.matches?.(selector)) return true;
        if (!input.value.trim() || !validateInstitutional(input) || !validateBannedKeyword(input) || !validateLocalDuplicate(input)) return false;

        const peerType = peerTypeFor(input);
        if (!peerType) return true;

        abortControllers.get(input)?.abort();
        const controller = new AbortController();
        abortControllers.set(input, controller);

        setMessage(input, checkingMessage, false);

        try {
            const url = new URL(duplicateCheckUrl, window.location.origin);
            url.searchParams.set('peer_type', peerType);
            url.searchParams.set('email', input.value.trim());
            const inputIgnoreId = ignoreIdFor(input);
            const inputYear = yearFor(input);
            if (inputIgnoreId) url.searchParams.set('ignore_id', inputIgnoreId);
            if (inputYear) url.searchParams.set('year', inputYear);

            const response = await fetch(url, {
                headers: { Accept: 'application/json' },
                signal: controller.signal,
            });
            if (!response.ok) return true;

            const data = await response.json();
            if (data.exists) {
                setMessage(input, duplicateMessage(duplicateEmailTemplate, {
                    type: peerTypeLabels[peerType] || peerType,
                    email: input.value.trim(),
                }));
                return false;
            }

            if (emailValue(input) && validateInstitutional(input) && validateBannedKeyword(input) && validateLocalDuplicate(input)) {
                setMessage(input, '');
            }
            return true;
        } catch (error) {
            if (error.name !== 'AbortError') {
                setMessage(input, '');
            }
            return true;
        }
    };

    const validate = (input) => {
        if (!input?.matches?.(selector)) return true;
        if (!input.value.trim()) {
            setMessage(input, '');
            return true;
        }
        if (!validateInstitutional(input)) return false;
        if (!validateBannedKeyword(input)) return false;
        if (!validateLocalDuplicate(input)) return false;
        setMessage(input, '');
        return true;
    };

    const scheduleRemoteCheck = (input) => {
        if (!input?.matches?.(selector)) return;
        window.clearTimeout(debounceTimers.get(input));
        debounceTimers.set(input, window.setTimeout(() => checkRemoteDuplicate(input), 450));
    };

    document.addEventListener('input', (event) => {
        validate(event.target);
        scheduleRemoteCheck(event.target);
    });
    document.addEventListener('change', (event) => {
        validate(event.target);
        scheduleRemoteCheck(event.target);
    });
    document.addEventListener('blur', (event) => {
        validate(event.target);
        checkRemoteDuplicate(event.target);
    }, true);

    document.addEventListener('submit', (event) => {
        const invalidInput = Array.from(event.target.querySelectorAll(selector)).find((input) => !validate(input));
        if (invalidInput) {
            event.preventDefault();
            invalidInput.focus();
            invalidInput.reportValidity?.();
        }
    }, true);

    document.addEventListener('DOMContentLoaded', () => {
        document.querySelectorAll(selector).forEach((input) => {
            validate(input);
            scheduleRemoteCheck(input);
        });
    });
})();
</script>
