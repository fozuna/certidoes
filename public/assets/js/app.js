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
            setDeleteModalState(false);
        }
    });

    window.addEventListener('resize', closeSidebarOnDesktop);

    // #region debug-point delete-button-no-action
    const deleteModal = document.getElementById('delete-modal');
    const deleteForm = document.querySelector('[data-delete-form]');
    const deleteTriggers = document.querySelectorAll('.js-delete-trigger');
    const deleteIdTarget = document.querySelector('[data-delete-record-id]');
    const deleteLabelTarget = document.querySelector('[data-delete-record-label]');
    const deletePasswordInput = deleteForm ? deleteForm.querySelector('input[name="current_password"]') : null;
    const deletePasswordGroup = document.querySelector('[data-delete-password-group]');
    const deletePasswordHelp = document.querySelector('[data-delete-password-help]');
    const deleteBlockPanel = document.querySelector('[data-delete-block-panel]');
    const deleteBlockMessage = document.querySelector('[data-delete-block-message]');
    const deleteSubmitButton = document.querySelector('[data-delete-submit]');
    if (body) {
        body.dataset.deleteDebug = [
            deleteModal ? 'modal-present' : 'modal-missing',
            deleteForm ? 'form-present' : 'form-missing',
            'triggers-' + deleteTriggers.length,
        ].join('|');
    }

    document.addEventListener('click', (event) => {
        const deleteTrigger = event.target.closest('.js-delete-trigger');
        if (!deleteTrigger || !body) {
            return;
        }

        body.dataset.deleteLastTrigger = deleteTrigger.getAttribute('data-delete-id') || 'missing-id';
    });
    // #endregion

    const setDeleteModalState = (isOpen) => {
        if (!deleteModal) {
            return;
        }

        deleteModal.classList.toggle('hidden', !isOpen);
        deleteModal.setAttribute('aria-hidden', isOpen ? 'false' : 'true');
        body.classList.toggle('modal-open', isOpen);

        if (!isOpen && deleteForm) {
            deleteForm.removeAttribute('action');
            if (deletePasswordInput) {
                deletePasswordInput.value = '';
                deletePasswordInput.disabled = false;
                deletePasswordInput.required = true;
            }
            if (deleteIdTarget) {
                deleteIdTarget.textContent = '-';
            }
            if (deleteLabelTarget) {
                deleteLabelTarget.textContent = '-';
            }
            if (deletePasswordGroup) {
                deletePasswordGroup.classList.remove('hidden');
            }
            if (deletePasswordHelp) {
                deletePasswordHelp.textContent = 'Para registros criticos, a exclusao so prossegue com a sua senha atual. Se houver vinculos dependentes, a remocao sera bloqueada automaticamente.';
            }
            if (deleteBlockPanel) {
                deleteBlockPanel.classList.add('hidden');
            }
            if (deleteBlockMessage) {
                deleteBlockMessage.textContent = '';
            }
            if (deleteSubmitButton) {
                deleteSubmitButton.disabled = false;
                deleteSubmitButton.textContent = 'Confirmar Exclusao';
            }
        }
    };

    const openDeleteModal = (trigger) => {
        if (!deleteModal || !deleteForm || !trigger) {
            return;
        }

        const action = trigger.getAttribute('data-delete-action') || '';
        const recordId = trigger.getAttribute('data-delete-id') || '-';
        const recordLabel = trigger.getAttribute('data-delete-label') || 'Registro sem identificacao';
        const deleteBlocked = trigger.getAttribute('data-delete-blocked') === '1';
        const deleteBlockReason = trigger.getAttribute('data-delete-block-reason') || 'Existem vinculos que impedem a exclusao deste registro.';

        if (!action) {
            return;
        }

        deleteForm.setAttribute('action', action);
        if (deleteIdTarget) {
            deleteIdTarget.textContent = recordId;
        }
        if (deleteLabelTarget) {
            deleteLabelTarget.textContent = recordLabel;
        }

        if (deleteBlocked) {
            if (deletePasswordInput) {
                deletePasswordInput.value = '';
                deletePasswordInput.disabled = true;
                deletePasswordInput.required = false;
            }
            if (deletePasswordGroup) {
                deletePasswordGroup.classList.add('hidden');
            }
            if (deletePasswordHelp) {
                deletePasswordHelp.textContent = 'A exclusao esta bloqueada antes do envio porque este registro possui vinculos dependentes ou restricao de seguranca.';
            }
            if (deleteBlockPanel) {
                deleteBlockPanel.classList.remove('hidden');
            }
            if (deleteBlockMessage) {
                deleteBlockMessage.textContent = deleteBlockReason;
            }
            if (deleteSubmitButton) {
                deleteSubmitButton.disabled = true;
                deleteSubmitButton.textContent = 'Exclusao Bloqueada';
            }
        }

        setDeleteModalState(true);

        if (deletePasswordInput) {
            window.setTimeout(() => deletePasswordInput.focus(), 30);
        }
    };

    document.addEventListener('click', (event) => {
        const deleteTrigger = event.target.closest('.js-delete-trigger');
        if (deleteTrigger) {
            event.preventDefault();
            openDeleteModal(deleteTrigger);
            return;
        }

        const closeDeleteModal = event.target.closest('[data-close-delete-modal]');
        if (closeDeleteModal) {
            event.preventDefault();
            setDeleteModalState(false);
            return;
        }

        if (deleteModal && event.target === deleteModal) {
            setDeleteModalState(false);
        }
    });

    if (deleteForm) {
        deleteForm.addEventListener('submit', (event) => {
            const action = deleteForm.getAttribute('action') || '';
            if (!action || (deleteSubmitButton && deleteSubmitButton.disabled)) {
                event.preventDefault();
                return;
            }
        });
    }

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
            const currentBarWidth = Math.max(barWidth - 18, 16);
            if (typeof ctx.roundRect === 'function') {
                ctx.beginPath();
                ctx.roundRect(x, y, currentBarWidth, barHeight, 10);
                ctx.fill();
            } else {
                ctx.fillRect(x, y, currentBarWidth, barHeight);
            }
            ctx.fillStyle = cssVar('--text-soft', '#6d5848');
            ctx.fillText(labels[index] || '', x + (currentBarWidth / 2), height - 8);
            ctx.fillText(String(value), x + (currentBarWidth / 2), y - 8);
        });
    });
})();
