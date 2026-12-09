import './bootstrap';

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
