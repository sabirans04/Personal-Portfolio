import { toast } from 'https://cdn.skypack.dev/wc-toast';

(function () {
    const form = document.querySelector('[data-form]');
    if (!form) return;

    const btn = form.querySelector('[data-form-btn]');
    const btnText = btn.querySelector('span');
    const icon = btn.querySelector('.icon-svg');
    const defaultIconHTML = icon ? icon.innerHTML : '';
    const spinnerHTML = '<path fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="32" d="M434.67 285.59v-29.8c0-98.73-80.24-178.79-179.2-178.79a179 179 0 00-140.14 67.36m-38.53 82v29.8C76.8 355 157 435 256 435a180.45 180.45 0 00140-66.92"/><path fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="32" d="M32 256l44-44 46 44m358 0l-44 44-46-44"/>';

    form.addEventListener('submit', async function (e) {
        e.preventDefault();
        btn.disabled = true;
        if (icon) {
            icon.innerHTML = spinnerHTML;
            icon.style.animation = 'spin 1s linear infinite';
        }
        btnText.textContent = 'Sending...';

        const formData = new FormData(form);
        let didSucceed = false;

        try {
            const response = await fetch('/include/mail.php', {
                method: 'POST',
                body: formData
            });

            const result = await response.json();

            if (result.status === 'success') {
                didSucceed = true;
                toast.success(result.message, { duration: 4000, theme: { type: 'custom', style: { background: '#363636', color: '#fff' } } });
                form.reset();
            } else {
                toast.error(result.message, { duration: 4000, theme: { type: 'custom', style: { background: '#363636', color: '#fff' } } });
            }

        } catch (err) {
            toast.error('Something went wrong!', { duration: 4000, theme: { type: 'custom', style: { background: '#363636', color: '#fff' } } });
        }

        btn.disabled = didSucceed ? true : !form.checkValidity();
        if (icon) {
            icon.innerHTML = defaultIconHTML;
            icon.style.animation = 'none';
        }
        btnText.textContent = 'Send Message';
    });

    const style = document.createElement('style');
    style.textContent = '@keyframes spin { 0% { transform: rotate(0deg); } 100% { transform: rotate(360deg); } }';
    document.head.appendChild(style);
})();
