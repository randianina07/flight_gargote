(() => {
    const sidebar = document.getElementById('gargoteSidebar');
    const toggle = document.getElementById('sidebarToggle');
    if (!sidebar || !toggle) return;
    toggle.addEventListener('click', () => {
        const opened = sidebar.classList.toggle('open');
        toggle.setAttribute('aria-expanded', opened ? 'true' : 'false');
        toggle.setAttribute('aria-label', opened ? 'Fermer le menu' : 'Ouvrir le menu');
    });
    document.addEventListener('click', (event) => {
        if (window.innerWidth <= 700 && sidebar.classList.contains('open') && !sidebar.contains(event.target) && !toggle.contains(event.target)) {
            sidebar.classList.remove('open');
            toggle.setAttribute('aria-expanded', 'false');
        }
    });
    document.addEventListener('click', (event) => {
        const closeButton = event.target.closest('[data-bs-dismiss="alert"]');
        if (closeButton) {
            const alert = closeButton.closest('.alert');
            if (alert) alert.remove();
        }
    });
    window.addEventListener('resize', () => {
        if (window.innerWidth > 700) {
            sidebar.classList.remove('open');
            toggle.setAttribute('aria-expanded', 'false');
        }
    });
})();
