document.querySelectorAll('[data-sidebar-toggle]').forEach((toggle) => {
    const sidebar = toggle.closest('.sidebar');
    if (!sidebar) {
        return;
    }

    toggle.addEventListener('click', () => {
        const isOpen = sidebar.classList.toggle('is-open');
        toggle.setAttribute('aria-expanded', isOpen ? 'true' : 'false');

        if (!isOpen) {
            sidebar.classList.remove('is-qris-open');
            sidebar.querySelectorAll('[data-qris-toggle]').forEach((qrisToggle) => {
                qrisToggle.setAttribute('aria-expanded', 'false');
            });
        }
    });
});

document.querySelectorAll('[data-qris-toggle]').forEach((toggle) => {
    const sidebar = toggle.closest('.sidebar');
    if (!sidebar) {
        return;
    }

    toggle.addEventListener('click', () => {
        const isOpen = sidebar.classList.toggle('is-qris-open');
        toggle.setAttribute('aria-expanded', isOpen ? 'true' : 'false');
    });
});
