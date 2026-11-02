// ICL ITATS — Client-side UX & Accessibility Enhancements

document.addEventListener('DOMContentLoaded', () => {
    // Theme toggler (supports both app and guest layouts)
    const setupThemeToggle = (buttonId) => {
        const toggleBtn = document.getElementById(buttonId);
        if (!toggleBtn) return;

        toggleBtn.addEventListener('click', () => {
            const isDark = document.documentElement.classList.contains('dark');
            if (isDark) {
                document.documentElement.classList.remove('dark');
                localStorage.setItem('color-theme', 'light');
            } else {
                document.documentElement.classList.add('dark');
                localStorage.setItem('color-theme', 'dark');
            }
        });
    };

    setupThemeToggle('theme-toggle');
    setupThemeToggle('guest-theme-toggle');

    // Mobile navigation drawer
    const mobileMenuBtn = document.getElementById('mobile-menu-btn');
    const mobileDrawer = document.getElementById('mobile-drawer');
    const mobileDrawerClose = document.getElementById('mobile-drawer-close');

    if (mobileMenuBtn && mobileDrawer) {
        const openDrawer = () => mobileDrawer.classList.remove('hidden');
        const closeDrawer = () => mobileDrawer.classList.add('hidden');

        mobileMenuBtn.addEventListener('click', openDrawer);
        if (mobileDrawerClose) {
            mobileDrawerClose.addEventListener('click', closeDrawer);
        }
        mobileDrawer.addEventListener('click', (e) => {
            if (e.target === mobileDrawer) {
                closeDrawer();
            }
        });
        document.addEventListener('keydown', (e) => {
            if (e.key === 'Escape' && !mobileDrawer.classList.contains('hidden')) {
                closeDrawer();
            }
        });
    }

    // Auto-dismissible flash alerts
    document.querySelectorAll('[data-dismiss="alert"]').forEach((btn) => {
        btn.addEventListener('click', () => {
            const alertBox = btn.closest('.flash-alert');
            if (alertBox) {
                alertBox.classList.add('opacity-0', 'transition-opacity', 'duration-200');
                setTimeout(() => alertBox.remove(), 200);
            }
        });
    });
});
