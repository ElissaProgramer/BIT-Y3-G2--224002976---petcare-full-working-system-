/* ============================================================
   PETCARE — V2 SHARED UTILITIES (app.js)
   Scope: DOM helpers, nav toggle, toasts, modals
   No fetch(), no PHP, no database. Pure client-side.
   ============================================================ */

(function () {
  'use strict';

  /* ---------- 1. DOM SHORTCUTS ---------- */
  const $  = (sel, root = document) => root.querySelector(sel);
  const $$ = (sel, root = document) => Array.from(root.querySelectorAll(sel));

  /* Expose for other scripts */
  window.PetCare = window.PetCare || {};
  window.PetCare.$  = $;
  window.PetCare.$$ = $$;

  /* ---------- 2. MOBILE NAV TOGGLE ---------- */
  function initNavToggle() {
    const toggle = $('.nav__toggle');
    const links  = $('.nav__links');
    if (!toggle || !links) return;

    toggle.addEventListener('click', () => {
      const open = links.classList.toggle('is-open');
      toggle.setAttribute('aria-expanded', String(open));
    });

    // Close when a nav link is clicked (mobile UX)
    $$('a', links).forEach(a => {
      a.addEventListener('click', () => {
        if (window.innerWidth < 768) {
          links.classList.remove('is-open');
          toggle.setAttribute('aria-expanded', 'false');
        }
      });
    });
  }

  /* ---------- 3. TOAST NOTIFICATIONS ---------- */
  function showToast(message, type = 'success', duration = 3500) {
    // Container
    let host = $('#toastHost');
    if (!host) {
      host = document.createElement('div');
      host.id = 'toastHost';
      host.className = 'toast-host';
      host.setAttribute('aria-live', 'polite');
      host.setAttribute('aria-atomic', 'true');
      document.body.appendChild(host);
    }

    const toast = document.createElement('div');
    toast.className = `toast toast--${type}`;
    toast.setAttribute('role', 'status');
    toast.textContent = message;

    host.appendChild(toast);

    // Animate in on next frame
    requestAnimationFrame(() => toast.classList.add('is-visible'));

    // Auto-dismiss
    setTimeout(() => {
      toast.classList.remove('is-visible');
      toast.addEventListener('transitionend', () => toast.remove(), { once: true });
    }, duration);
  }

  window.PetCare.toast = showToast;

  /* ---------- 4. MODAL CONFIRM ---------- */
  function openConfirm({ title = 'Are you sure?', message = '', confirmText = 'Confirm', cancelText = 'Cancel' } = {}) {
    return new Promise(resolve => {
      // Backdrop
      const backdrop = document.createElement('div');
      backdrop.className = 'modal-backdrop';
      backdrop.setAttribute('aria-hidden', 'false');

      // Dialog
      backdrop.innerHTML = `
        <div class="modal" role="dialog" aria-modal="true" aria-labelledby="modalTitle">
          <h2 id="modalTitle" class="modal__title">${title}</h2>
          <p class="modal__message">${message}</p>
          <div class="modal__actions">
            <button type="button" class="btn btn--ghost" data-modal-cancel>${cancelText}</button>
            <button type="button" class="btn btn--primary" data-modal-confirm>${confirmText}</button>
          </div>
        </div>
      `;

      document.body.appendChild(backdrop);
      requestAnimationFrame(() => backdrop.classList.add('is-visible'));

      const close = (result) => {
        backdrop.classList.remove('is-visible');
        backdrop.addEventListener('transitionend', () => backdrop.remove(), { once: true });
        document.removeEventListener('keydown', onKey);
        resolve(result);
      };

      const onKey = (e) => {
        if (e.key === 'Escape') close(false);
      };
      document.addEventListener('keydown', onKey);

      backdrop.addEventListener('click', (e) => {
        if (e.target === backdrop) close(false);
      });

      $('[data-modal-cancel]', backdrop).addEventListener('click', () => close(false));
      $('[data-modal-confirm]', backdrop).addEventListener('click', () => close(true));

      // Focus management
      setTimeout(() => $('[data-modal-confirm]', backdrop)?.focus(), 50);
    });
  }

  window.PetCare.confirm = openConfirm;

  /* ---------- 5. ROLE NAV ACCENT ---------- */
  // In V2, we detect role via a data-role attribute on <body> if set.
  // In V3+, PHP will set this attribute from the session.
  function applyRoleAccent() {
    const role = document.body.dataset.role;
    const nav = $('.nav');
    if (!nav || !role) return;
    nav.classList.add(`nav--${role}`);
  }

  /* ---------- 6. AUTO-INIT ON DOM READY ---------- */
  function init() {
    initNavToggle();
    applyRoleAccent();
  }

  if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', init);
  } else {
    init();
  }
})();
