// Small client-side enhancements for the ShopEase demo.
document.addEventListener('DOMContentLoaded', () => {
    document.querySelectorAll('form').forEach(form => {
        form.addEventListener('submit', () => {
            const button = form.querySelector('button[type="submit"]');
            if (button && !button.classList.contains('remove-button')) {
                button.dataset.originalText = button.textContent;
                // Do not disable: forms should still submit normally.
            }
        });
    });
});
