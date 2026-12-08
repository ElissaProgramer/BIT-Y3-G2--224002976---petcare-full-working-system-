(() => {
  if (window.petCareModalInitialized) return;
  window.petCareModalInitialized = true;

  const dialogs = [...document.querySelectorAll('.auth-dialog')];

  document.querySelectorAll('[data-modal-open]').forEach((button) => {
    button.addEventListener('click', () => {
      const dialog = document.getElementById(button.dataset.modalOpen);
      if (dialog && !dialog.open) dialog.showModal();
    });
  });

  document.querySelectorAll('[data-modal-close]').forEach((button) => {
    button.addEventListener('click', () => button.closest('dialog')?.close());
  });

  dialogs.forEach((dialog) => {
    dialog.addEventListener('click', (event) => {
      if (event.target === dialog) dialog.close();
    });
  });

  const logoutDialog = document.getElementById('logout-dialog');
  if (logoutDialog) {
    document.querySelectorAll('[data-logout-open]').forEach((button) => {
      button.addEventListener('click', () => {
        if (!logoutDialog.open) logoutDialog.showModal();
      });
    });

    document.querySelectorAll('[data-logout-cancel]').forEach((button) => {
      button.addEventListener('click', () => logoutDialog.close());
    });

    logoutDialog.addEventListener('click', (event) => {
      if (event.target === logoutDialog) logoutDialog.close();
    });
  }

  document.querySelectorAll('.password-toggle').forEach((button) => {
    button.addEventListener('click', () => {
      const input = button.parentElement.querySelector('input');
      if (!input) return;
      input.type = input.type === 'password' ? 'text' : 'password';
      const visible = input.type === 'text';
      button.textContent = visible ? 'HIDE' : 'SHOW';
      button.setAttribute('aria-label', visible ? 'Hide password' : 'Show password');
    });
  });

  const activeForm = new URLSearchParams(window.location.search).get('form');
  const dialogId = {
    staff: 'staff-dialog',
    admin: 'admin-dialog',
    register: 'register-dialog',
    'create-owner': 'owner-create-dialog',
  }[activeForm];
  const activeDialog = dialogId && document.getElementById(dialogId);
  if (activeDialog) activeDialog.showModal();
})();
