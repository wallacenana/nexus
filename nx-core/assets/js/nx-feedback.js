(function () {
    const root = document.querySelector('[data-nx-feedback-root]');
    const toastViewport = root?.querySelector('[data-nx-toast-viewport]') || null;
    const confirmShell = root?.querySelector('[data-nx-confirm-shell]') || null;
    const confirmTitle = root?.querySelector('[data-nx-confirm-title]') || null;
    const confirmMessage = root?.querySelector('[data-nx-confirm-message]') || null;
    const confirmCloseButton = root?.querySelector('[data-nx-confirm-close]') || null;
    const confirmCancelButton = root?.querySelector('[data-nx-confirm-cancel]') || null;
    const confirmAcceptButton = root?.querySelector('[data-nx-confirm-confirm]') || null;
    const confirmOverlay = root?.querySelector('[data-nx-confirm-overlay]') || null;

    if (!root || !confirmShell || !confirmTitle || !confirmMessage || !confirmAcceptButton || !confirmCancelButton || !confirmCloseButton || !toastViewport) {
        return;
    }

    const kindLabels = {
        success: 'Sucesso',
        warning: 'Aviso',
        info: 'Informacao',
        alert: 'Atencao',
        neutral: 'Confirmacao'
    };

    let activeResolve = null;
    let activeForm = null;
    let activeSubmitter = null;
    function clearConfirmState() {
        confirmShell.className = 'nx-confirm-shell';
        confirmShell.hidden = true;
        confirmShell.setAttribute('aria-hidden', 'true');
        activeResolve = null;
        activeForm = null;
        activeSubmitter = null;
    }

    function closeConfirm(result) {
        if (activeResolve) {
            const resolve = activeResolve;
            clearConfirmState();
            resolve(result);
            return;
        }

        clearConfirmState();
    }

    function openConfirm(options) {
        const message = String(options?.message ?? '').trim();
        if (message === '') {
            return Promise.resolve(true);
        }

        const kind = ['success', 'warning', 'info', 'alert', 'neutral'].includes(options?.kind) ? options.kind : 'neutral';
        const title = String(options?.title ?? 'Confirmar acao').trim() || 'Confirmar acao';
        const confirmLabel = String(options?.confirmLabel ?? 'Confirmar').trim() || 'Confirmar';
        const cancelLabel = String(options?.cancelLabel ?? 'Cancelar').trim() || 'Cancelar';

        return new Promise((resolve) => {
            activeResolve = resolve;
            confirmShell.hidden = false;
            confirmShell.setAttribute('aria-hidden', 'false');
            confirmShell.className = 'nx-confirm-shell is-open is-' + kind;
            confirmTitle.textContent = title;
            confirmMessage.textContent = message;
            confirmAcceptButton.textContent = confirmLabel;
            confirmAcceptButton.dataset.nxConfirmKind = kind;
            confirmCancelButton.textContent = cancelLabel;

            window.requestAnimationFrame(() => {
                confirmAcceptButton.focus({ preventScroll: true });
            });
        });
    }

    function bindToast(node, timeout) {
        if (!(node instanceof HTMLElement)) {
            return;
        }

        const closeButton = node.querySelector('[data-nx-toast-close], .nx-toast__close');
        const removeToast = () => {
            if (!node.isConnected) {
                return;
            }

            node.style.opacity = '0';
            node.style.transform = 'translateY(8px)';
            window.setTimeout(() => node.remove(), 160);
        };

        closeButton?.addEventListener('click', removeToast, { once: true });

        if (timeout > 0) {
            window.setTimeout(removeToast, timeout);
        }
    }

    function toast(message, type, options) {
        const text = String(message ?? '').trim();
        if (text === '') {
            return null;
        }

        const toastType = ['success', 'warning', 'info', 'alert', 'neutral'].includes(type) ? type : 'neutral';
        const title = String(options?.title ?? '').trim();
        const timeout = Math.max(1500, Number(options?.timeout ?? 3500) || 3500);

        const node = document.createElement('div');
        node.className = 'nx-toast is-' + toastType;
        node.setAttribute('role', 'status');
        node.innerHTML = `
            <div class="nx-toast__content">
                ${title ? `<p class="nx-toast__title">${escapeHtml(title)}</p>` : ''}
                <p class="nx-toast__message">${escapeHtml(text)}</p>
            </div>
            <button class="nx-toast__close" type="button" data-nx-toast-close aria-label="Fechar aviso" title="Fechar aviso">&times;</button>
        `;
        toastViewport.appendChild(node);
        bindToast(node, timeout);

        return node;
    }

    function escapeHtml(value) {
        return String(value)
            .replaceAll('&', '&amp;')
            .replaceAll('<', '&lt;')
            .replaceAll('>', '&gt;')
            .replaceAll('"', '&quot;')
            .replaceAll("'", '&#039;');
    }

    confirmAcceptButton.addEventListener('click', () => {
        if (!activeResolve) {
            closeConfirm(false);
            return;
        }

        const form = activeForm;
        const submitter = activeSubmitter;
        closeConfirm(true);

        if (form && form instanceof HTMLFormElement) {
            if (submitter instanceof HTMLElement && typeof form.requestSubmit === 'function') {
                form.requestSubmit(submitter);
                return;
            }

            form.submit();
        }
    });

    confirmCloseButton.addEventListener('click', () => closeConfirm(false));
    confirmCancelButton.addEventListener('click', () => closeConfirm(false));

    confirmOverlay?.addEventListener('click', () => closeConfirm(false));

    toastViewport.querySelectorAll('[data-nx-toast], .nx-toast').forEach((node) => {
        bindToast(node, 3500);
    });

    document.addEventListener('click', (event) => {
        if (!(event.target instanceof Element)) {
            return;
        }

        const trigger = event.target.closest('[data-nx-confirm]');
        if (!(trigger instanceof HTMLElement)) {
            return;
        }

        const form = trigger instanceof HTMLButtonElement || trigger instanceof HTMLInputElement
            ? trigger.form
            : trigger.closest('form[data-nx-confirm]');
        if (!(form instanceof HTMLFormElement)) {
            return;
        }

        if (trigger.matches('button[type="submit"], input[type="submit"]')) {
            event.preventDefault();
        }

        activeForm = form;
        activeSubmitter = trigger.matches('button, input') ? trigger : null;
        const submitter = activeSubmitter;

        const message = String(trigger.dataset.nxConfirm ?? form.dataset.nxConfirm ?? '').trim();
        if (message === '') {
            return;
        }

        openConfirm({
            kind: trigger.dataset.nxConfirmKind || form.dataset.nxConfirmKind || 'alert',
            title: trigger.dataset.nxConfirmTitle || form.dataset.nxConfirmTitle || 'Confirmar acao',
            message,
            confirmLabel: trigger.dataset.nxConfirmConfirmLabel || form.dataset.nxConfirmConfirmLabel || 'Confirmar',
            cancelLabel: trigger.dataset.nxConfirmCancelLabel || form.dataset.nxConfirmCancelLabel || 'Cancelar'
        }).then((accepted) => {
            if (!accepted || !(form instanceof HTMLFormElement)) {
                return;
            }

            form.dataset.nxConfirmBypass = '1';
            if (submitter instanceof HTMLElement && typeof form.requestSubmit === 'function') {
                form.requestSubmit(submitter);
            } else {
                form.submit();
            }
            window.setTimeout(() => {
                delete form.dataset.nxConfirmBypass;
            }, 0);
        });
    }, true);

    document.addEventListener('keydown', (event) => {
        if (confirmShell.hidden) {
            return;
        }

        if (event.key === 'Escape') {
            event.preventDefault();
            closeConfirm(false);
        }
    });

    document.addEventListener('submit', (event) => {
        const form = event.target;
        if (!(form instanceof HTMLFormElement)) {
            return;
        }

        if (form.dataset.nxConfirmBypass === '1') {
            return;
        }

        const message = String(form.dataset.nxConfirm ?? '').trim();
        if (message === '') {
            return;
        }

        event.preventDefault();
        activeForm = form;

        openConfirm({
            kind: form.dataset.nxConfirmKind || 'alert',
            title: form.dataset.nxConfirmTitle || 'Confirmar acao',
            message,
            confirmLabel: form.dataset.nxConfirmConfirmLabel || 'Confirmar',
            cancelLabel: form.dataset.nxConfirmCancelLabel || 'Cancelar'
        }).then((accepted) => {
            if (!accepted || !(form instanceof HTMLFormElement)) {
                return;
            }

            form.dataset.nxConfirmBypass = '1';
            form.submit();
            window.setTimeout(() => {
                delete form.dataset.nxConfirmBypass;
            }, 0);
        });
    });

    window.nxConfirm = openConfirm;
    window.nxToast = toast;
})();
