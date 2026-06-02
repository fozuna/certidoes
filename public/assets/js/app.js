(function () {
    const root = document.documentElement;
    const body = document.body;
    const prefersDark = window.matchMedia('(prefers-color-scheme: dark)').matches;
    const storedTheme = localStorage.getItem('app-theme');
    const theme = storedTheme || (prefersDark ? 'dark' : 'light');

    const cssVar = (name, fallback) => {
        const value = getComputedStyle(root).getPropertyValue(name).trim();
        return value || fallback;
    };

    const applyTheme = (value) => {
        root.dataset.theme = value;
        localStorage.setItem('app-theme', value);
    };

    const closeSidebarOnDesktop = () => {
        if (window.innerWidth > 980) {
            body.classList.remove('sidebar-open');
        }
    };

    applyTheme(theme);
    closeSidebarOnDesktop();

    document.addEventListener('click', (event) => {
        const themeToggle = event.target.closest('[data-toggle-theme]');
        if (themeToggle) {
            applyTheme(root.dataset.theme === 'dark' ? 'light' : 'dark');
        }

        const sidebarToggle = event.target.closest('[data-toggle-sidebar]');
        if (sidebarToggle) {
            body.classList.toggle('sidebar-open');
        }

        const sidebarLink = event.target.closest('.sidebar .menu-link');
        if (sidebarLink && window.innerWidth <= 980) {
            body.classList.remove('sidebar-open');
        }
    });

    document.addEventListener('keydown', (event) => {
        if (event.key === 'Escape') {
            body.classList.remove('sidebar-open');
        }
    });

    window.addEventListener('resize', closeSidebarOnDesktop);

    const charts = document.querySelectorAll('[data-chart]');
    charts.forEach((canvas) => {
        const payload = JSON.parse(canvas.getAttribute('data-chart') || '{}');
        const ctx = canvas.getContext('2d');
        if (!ctx) {
            return;
        }

        const width = canvas.width;
        const height = canvas.height;
        ctx.clearRect(0, 0, width, height);

        const values = payload.values || [];
        const colors = payload.colors || [];
        const labels = payload.labels || [];
        const max = Math.max(...values, 1);
        const barWidth = (width - 40) / Math.max(values.length, 1);

        ctx.font = '12px Arial';
        ctx.textAlign = 'center';

        values.forEach((value, index) => {
            const barHeight = ((height - 50) * value) / max;
            const x = 24 + index * barWidth;
            const y = height - barHeight - 24;
            ctx.fillStyle = colors[index] || cssVar('--primary', '#0d1321');
            ctx.beginPath();
            ctx.roundRect(x, y, Math.max(barWidth - 18, 16), barHeight, 10);
            ctx.fill();
            ctx.fillStyle = cssVar('--text-soft', '#6d5848');
            ctx.fillText(labels[index] || '', x + (Math.max(barWidth - 18, 16) / 2), height - 8);
            ctx.fillText(String(value), x + (Math.max(barWidth - 18, 16) / 2), y - 8);
        });
    });
})();
