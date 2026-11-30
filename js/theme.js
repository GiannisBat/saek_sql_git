(function () {
    const KEY = 'cc-theme';

    function applyTheme(theme) {
        document.documentElement.setAttribute('data-theme', theme);
        const btn = document.getElementById('themeToggle');
        if (btn) {
            const isDark = theme === 'dark';
            btn.innerHTML = isDark
                ? '<span style="font-size:16px">☀️</span><span>Φωτεινό θέμα</span>'
                : '<span style="font-size:16px">🌙</span><span>Σκοτεινό θέμα</span>';
        }
    }

    // Apply immediately to avoid flash of wrong theme
    const saved = localStorage.getItem(KEY) || 'dark';
    document.documentElement.setAttribute('data-theme', saved);

    window.toggleTheme = function () {
        const current = document.documentElement.getAttribute('data-theme') || 'dark';
        const next = current === 'dark' ? 'light' : 'dark';
        localStorage.setItem(KEY, next);
        applyTheme(next);
    };

    // Update button label when DOM is ready
    document.addEventListener('DOMContentLoaded', function () {
        applyTheme(localStorage.getItem(KEY) || 'dark');
    });
})();
