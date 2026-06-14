document.addEventListener('DOMContentLoaded', () => {
    const confirms = document.querySelectorAll('[data-confirm]');
    confirms.forEach((el) => {
        el.addEventListener('click', function (e) {
            const message = this.getAttribute('data-confirm') || 'Confirmer cette action ?';
            if (!window.confirm(message)) {
                e.preventDefault();
            }
        });
    });
});