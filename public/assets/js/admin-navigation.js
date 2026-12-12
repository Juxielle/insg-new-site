(() => {
    const sidebar = document.getElementById('adminSidebar');
    const toggle = document.querySelector('.admin-sidebar-toggle');
    const close = sidebar.querySelector('.admin-sidebar-close');
    const backdrop = document.querySelector('.admin-sidebar-backdrop');
    const main = document.querySelector('.admin-main-wrap');
    const compact = window.matchMedia('(max-width: 992px)');

    function setOpen(open, restoreFocus = true) {
        sidebar.classList.toggle('open', open);
        main.inert = open;
        toggle.setAttribute('aria-expanded', String(open));
        if (open) close.focus();
        else if (restoreFocus) toggle.focus();
    }

    toggle.addEventListener('click', () => setOpen(true));
    close.addEventListener('click', () => setOpen(false));
    backdrop.addEventListener('click', () => setOpen(false));
    document.addEventListener('keydown', event => {
        if (event.key === 'Escape' && sidebar.classList.contains('open')) setOpen(false);
    });
    compact.addEventListener('change', () => setOpen(false, false));
})();
