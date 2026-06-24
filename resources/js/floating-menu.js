document.addEventListener('DOMContentLoaded', () => {
    const btn     = document.getElementById('floating-main');
    const actions = document.getElementById('floating-actions');

    if (!btn || !actions) return;

    const closeMenu = () => {
        actions.classList.remove('open');
        btn.setAttribute('aria-expanded', 'false');
    };

    btn.addEventListener('click', (e) => {
        e.stopPropagation();
        const isOpen = actions.classList.toggle('open');
        btn.setAttribute('aria-expanded', isOpen ? 'true' : 'false');
    });

    document.addEventListener('click', closeMenu);

    // Capture: cierra aunque el botón hijo haga stopPropagation (p. ej. chatbot)
    actions.addEventListener('click', (e) => {
        if (e.target.closest('button, a')) {
            closeMenu();
        }
    }, true);

    actions.addEventListener('click', (e) => {
        e.stopPropagation();
    });
});
