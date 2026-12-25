document.addEventListener('DOMContentLoaded', () => {
    // 1. Single authoritative Light/Obsidian theme toggle controller
    const syncThemeButtons = () => {
        const isDark = document.documentElement.classList.contains('dark');
        document.querySelectorAll('[data-theme-toggle]').forEach((btn) => {
            btn.setAttribute('aria-pressed', isDark ? 'true' : 'false');
        });
    };

    document.querySelectorAll('[data-theme-toggle]').forEach((btn) => {
        btn.addEventListener('click', () => {
            const nextDark = !document.documentElement.classList.contains('dark');
            document.documentElement.classList.toggle('dark', nextDark);
            localStorage.setItem('color-theme', nextDark ? 'dark' : 'light');
            syncThemeButtons();
        });
    });
    syncThemeButtons();

    // 2. Accessible mobile drawer controller (app & guest shells)
    let activeDrawerOpener = null;

    const closeDrawer = (drawer) => {
        if (!drawer) return;
        drawer.classList.add('hidden');
        document.body.classList.remove('overflow-hidden');
        document.querySelectorAll(`[data-drawer-open="${drawer.id}"]`).forEach((b) => {
            b.setAttribute('aria-expanded', 'false');
        });
        if (activeDrawerOpener) {
            activeDrawerOpener.focus();
            activeDrawerOpener = null;
        }
    };

    const openDrawer = (drawer, opener) => {
        if (!drawer) return;
        activeDrawerOpener = opener || null;
        drawer.classList.remove('hidden');
        document.body.classList.add('overflow-hidden');
        document.querySelectorAll(`[data-drawer-open="${drawer.id}"]`).forEach((b) => {
            b.setAttribute('aria-expanded', 'true');
        });
        const focusTarget = drawer.querySelector('[data-drawer-close], a, button');
        if (focusTarget) focusTarget.focus();
    };

    document.querySelectorAll('[data-drawer-open]').forEach((btn) => {
        btn.addEventListener('click', () => {
            const drawer = document.getElementById(btn.getAttribute('data-drawer-open'));
            openDrawer(drawer, btn);
        });
    });

    document.querySelectorAll('[data-drawer-close]').forEach((btn) => {
        btn.addEventListener('click', () => {
            closeDrawer(btn.closest('[data-drawer]'));
        });
    });

    document.querySelectorAll('[data-drawer]').forEach((drawer) => {
        drawer.addEventListener('click', (e) => {
            if (e.target === drawer) closeDrawer(drawer);
        });
    });

    // 3. Accessible modal dialog controller (Escape, backdrop, focus return)
    let activeModalOpener = null;

    const closeModal = (modal) => {
        if (!modal) return;
        modal.classList.add('hidden');
        document.body.classList.remove('overflow-hidden');
        if (activeModalOpener) {
            activeModalOpener.focus();
            activeModalOpener = null;
        }
    };

    const openModal = (modal, opener) => {
        if (!modal) return;
        activeModalOpener = opener || null;
        modal.classList.remove('hidden');
        document.body.classList.add('overflow-hidden');
        const firstFocusable = modal.querySelector('input:not([type="hidden"]), select, textarea, button, a[href]');
        if (firstFocusable) firstFocusable.focus();
    };

    document.querySelectorAll('[data-modal-open]').forEach((btn) => {
        btn.addEventListener('click', () => {
            const targetId = btn.getAttribute('data-modal-open');
            const modal = document.getElementById(targetId);
            if (!modal) return;

            // Optional dynamic field prefill for activity completion or edit modals
            const prefillAction = btn.getAttribute('data-modal-action');
            if (prefillAction) {
                const form = modal.querySelector('form');
                if (form) form.setAttribute('action', prefillAction);
            }
            const prefillTitle = btn.getAttribute('data-modal-title');
            if (prefillTitle) {
                const titleEl = modal.querySelector('[data-modal-dynamic-title]');
                if (titleEl) titleEl.textContent = prefillTitle;
            }
            const prefillComp = btn.getAttribute('data-prefill-competency');
            if (prefillComp) {
                const compSelect = modal.querySelector('select[name="competency_id"]');
                if (compSelect) compSelect.value = prefillComp;
            }

            openModal(modal, btn);
        });
    });

    document.querySelectorAll('[data-modal-close]').forEach((btn) => {
        btn.addEventListener('click', () => {
            closeModal(btn.closest('[data-modal]'));
        });
    });

    document.querySelectorAll('[data-modal]').forEach((modal) => {
        modal.addEventListener('click', (e) => {
            if (e.target === modal) closeModal(modal);
        });
    });

    document.addEventListener('keydown', (e) => {
        if (e.key !== 'Escape') return;
        document.querySelectorAll('[data-modal]:not(.hidden)').forEach((modal) => closeModal(modal));
        document.querySelectorAll('[data-drawer]:not(.hidden)').forEach((drawer) => closeDrawer(drawer));
    });

    // 4. Desktop sidebar collapse toggle
    const sidebar = document.getElementById('app-sidebar');
    const sidebarToggle = document.querySelector('[data-sidebar-toggle]');
    if (sidebar && sidebarToggle) {
        const applySidebarState = (collapsed) => {
            sidebar.classList.toggle('is-collapsed', collapsed);
            sidebar.classList.toggle('w-64', !collapsed);
            sidebar.classList.toggle('w-20', collapsed);
            sidebar.querySelectorAll('[data-sidebar-label]').forEach((el) => {
                el.classList.toggle('hidden', collapsed);
            });
            sidebarToggle.setAttribute('aria-expanded', collapsed ? 'false' : 'true');
        };

        if (localStorage.getItem('icl-sidebar-collapsed') === 'true') {
            applySidebarState(true);
        }

        sidebarToggle.addEventListener('click', () => {
            const nextCollapsed = !sidebar.classList.contains('is-collapsed');
            applySidebarState(nextCollapsed);
            localStorage.setItem('icl-sidebar-collapsed', nextCollapsed ? 'true' : 'false');
        });
    }

    // 5. Dismissible flash alerts
    document.querySelectorAll('[data-dismiss="alert"]').forEach((btn) => {
        btn.addEventListener('click', () => {
            const alertBox = btn.closest('.flash-alert');
            if (alertBox) alertBox.remove();
        });
    });

    // 6. Password visibility toggle
    document.querySelectorAll('[data-password-toggle]').forEach((btn) => {
        btn.addEventListener('click', () => {
            const input = document.getElementById(btn.getAttribute('data-password-toggle'));
            if (!input) return;
            const show = input.type === 'password';
            input.type = show ? 'text' : 'password';
            btn.setAttribute('aria-pressed', show ? 'true' : 'false');
            btn.setAttribute('aria-label', show ? 'Sembunyikan kata sandi' : 'Tampilkan kata sandi');
        });
    });

    // 7. Live FAQ search filtering (/help)
    const faqSearch = document.getElementById('faq-search');
    if (faqSearch) {
        const items = Array.from(document.querySelectorAll('[data-faq-item]'));
        const countEl = document.getElementById('faq-match-count');
        const emptyEl = document.getElementById('faq-empty-state');

        const filterFaq = () => {
            const term = faqSearch.value.trim().toLowerCase();
            let visible = 0;

            items.forEach((item) => {
                const hay = (item.textContent || '').toLowerCase();
                const match = term === '' || hay.includes(term);
                item.classList.toggle('hidden', !match);
                if (match) {
                    visible++;
                    if (term !== '') item.setAttribute('open', '');
                }
            });

            if (countEl) {
                countEl.textContent = term === ''
                    ? `${visible} topik tersedia`
                    : `${visible} hasil untuk "${faqSearch.value.trim()}"`;
            }
            if (emptyEl) {
                emptyEl.classList.toggle('hidden', visible > 0);
            }
        };

        faqSearch.addEventListener('input', filterFaq);
    }

    // 8. Copy to clipboard buttons (public portfolio URL)
    document.querySelectorAll('[data-copy-target]').forEach((btn) => {
        btn.addEventListener('click', async () => {
            const input = document.getElementById(btn.getAttribute('data-copy-target'));
            if (!input) return;
            try {
                await navigator.clipboard.writeText(input.value);
                const original = btn.textContent;
                btn.textContent = 'Tersalin';
                setTimeout(() => {
                    btn.textContent = original;
                }, 1800);
            } catch {
                input.select();
            }
        });
    });

    // 9. Prevent duplicate submit on primary forms
    document.querySelectorAll('form[data-prevent-double-submit]').forEach((form) => {
        form.addEventListener('submit', () => {
            const submitBtn = form.querySelector('button[type="submit"]');
            if (submitBtn && !submitBtn.disabled) {
                submitBtn.disabled = true;
                submitBtn.dataset.originalText = submitBtn.innerHTML;
                submitBtn.textContent = 'Memproses...';
            }
        });
    });

    // 10. Assessment live completion progress tracker
    const assessmentForm = document.getElementById('assessment-form');
    if (assessmentForm) {
        const counterEl = document.getElementById('assessment-progress-count');
        const barEl = document.getElementById('assessment-progress-bar');
        const total = parseInt(assessmentForm.dataset.totalItems || '0', 10);

        const updateProgress = () => {
            const groups = new Set();
            assessmentForm.querySelectorAll('input[type="radio"]:checked').forEach((r) => groups.add(r.name));
            const answered = groups.size;
            if (counterEl) counterEl.textContent = `${answered} dari ${total} butir terjawab`;
            if (barEl && total > 0) barEl.style.width = `${Math.round((answered / total) * 100)}%`;
        };

        assessmentForm.addEventListener('change', updateProgress);
        updateProgress();
    }
});
