import './bootstrap';

const themeStorageKey = 'wong-maju-theme';

const applyTheme = (theme, persist = false) => {
    const selectedTheme = theme === 'dark' ? 'dark' : 'light';
    document.documentElement.dataset.theme = selectedTheme;

    if (persist) {
        window.localStorage.setItem(themeStorageKey, selectedTheme);
    }

    document.querySelectorAll('[data-theme-select]').forEach((select) => {
        if (select instanceof HTMLSelectElement) {
            select.value = selectedTheme;
        }
    });

    document.querySelectorAll('[data-theme-logo]').forEach((logo) => {
        if (logo instanceof HTMLImageElement) {
            logo.src = selectedTheme === 'dark' ? logo.dataset.darkSrc : logo.dataset.lightSrc;
        }
    });

    const themeColor = document.querySelector('meta[name="theme-color"]');
    if (themeColor instanceof HTMLMetaElement) {
        themeColor.content = selectedTheme === 'dark' ? '#101D38' : '#F4F7FC';
    }
};

applyTheme(window.localStorage.getItem(themeStorageKey));

document.addEventListener('change', (event) => {
    const target = event.target;
    if (target instanceof HTMLSelectElement && target.matches('[data-theme-select]')) {
        applyTheme(target.value, true);
    }
});

document.addEventListener('click', (event) => {
    const target = event.target;
    if (!(target instanceof Element)) {
        return;
    }

    const toggle = target.closest('[data-nav-toggle]');
    if (toggle instanceof HTMLElement) {
        const nav = document.getElementById(toggle.dataset.navToggle);
        if (nav) {
            const hidden = nav.classList.toggle('hidden');
            toggle.setAttribute('aria-expanded', hidden ? 'false' : 'true');
        }
        return;
    }

    const dismiss = target.closest('[data-dismiss]');
    if (dismiss) {
        dismiss.closest('[role="alert"], [role="status"]')?.remove();
    }
});

document.addEventListener('submit', (event) => {
    const form = event.target;
    if (form instanceof HTMLFormElement && form.dataset.confirm && !window.confirm(form.dataset.confirm)) {
        event.preventDefault();
    }
});

document.querySelectorAll('[data-register-role]').forEach((roleSelect) => {
    if (!(roleSelect instanceof HTMLSelectElement)) {
        return;
    }

    const form = roleSelect.closest('form');
    const companyContainer = form?.querySelector('[data-register-company]');
    const hrNotice = form?.querySelector('[data-register-hr-note]');
    const companyInput = form?.querySelector('input[name="company_name"]');

    if (
        !(form instanceof HTMLFormElement)
        || !(companyContainer instanceof HTMLElement)
        || !(hrNotice instanceof HTMLElement)
        || !(companyInput instanceof HTMLInputElement)
    ) {
        console.error('Elemen formulir pendaftaran berdasarkan peran tidak lengkap.');
        return;
    }

    const updateRoleFields = () => {
        const isHr = roleSelect.value === 'hr';
        companyContainer.hidden = !isHr;
        hrNotice.hidden = !isHr;
        companyInput.required = isHr;
    };

    updateRoleFields();
    roleSelect.addEventListener('change', updateRoleFields);
});
