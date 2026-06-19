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
    const message = @json(__('peer.institutional_email_required'));
    const selector = 'input[type="email"][name="email"], input[type="email"][name$="[email]"]';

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

    const errorClass = (input) => input.classList.contains('pub-input')
        ? 'js-institutional-email-error pub-err'
        : 'js-institutional-email-error text-red-500 text-xs mt-1';

    const ensureError = (input) => {
        let error = input.parentElement?.querySelector('.js-institutional-email-error');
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

    const validate = (input) => {
        if (!input?.matches?.(selector)) return true;

        const domain = emailDomain(input.value);
        const invalid = Boolean(input.value.trim()) && isPublicDomain(domain);
        const error = ensureError(input);

        error.textContent = invalid ? message : '';
        error.style.display = invalid ? 'block' : 'none';
        input.setCustomValidity(invalid ? message : '');
        setInvalidClass(input, invalid);

        return !invalid;
    };

    document.addEventListener('input', (event) => validate(event.target));
    document.addEventListener('change', (event) => validate(event.target));
    document.addEventListener('blur', (event) => validate(event.target), true);

    document.addEventListener('submit', (event) => {
        const invalidInput = Array.from(event.target.querySelectorAll(selector)).find((input) => !validate(input));
        if (invalidInput) {
            event.preventDefault();
            invalidInput.focus();
            invalidInput.reportValidity?.();
        }
    }, true);

    document.addEventListener('DOMContentLoaded', () => {
        document.querySelectorAll(selector).forEach(validate);
    });
})();
</script>
