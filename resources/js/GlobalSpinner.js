export default {
    start() {
        let overlay = document.getElementById('global-spinner-overlay');

        if (!overlay) {
            overlay = document.createElement('div');
            overlay.id = 'global-spinner-overlay';
            overlay.innerHTML = '<div class="global-spinner"></div>';
            document.body.appendChild(overlay);
        }

        // Use requestAnimationFrame to ensure the transition triggers
        requestAnimationFrame(() => {
            overlay.classList.add('visible');
        });
    },

    stop() {
        const overlay = document.getElementById('global-spinner-overlay');
        if (overlay) {
            overlay.classList.remove('visible');
            // Optional: Remove from DOM after transition if you prefer
            // setTimeout(() => overlay.remove(), 300);
        }
    }
};
