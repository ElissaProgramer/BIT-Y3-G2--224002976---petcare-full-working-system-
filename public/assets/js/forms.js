/* ============================================================
   PETCARE — V2 FORM VALIDATION (forms.js)
   Scope: client-side validation, password strength, password toggle
   Server-side re-validation happens in V3 (PHP).
   ============================================================ */

(function () {
  'use strict';

  const $  = window.PetCare.$;
  const $$ = window.PetCare.$$;
  const toast = window.PetCare.toast;

  /* ---------- 1. VALIDATORS ---------- */
  const rules = {
    required: (v) => v.trim().length > 0,
    email:    (v) => /^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(v.trim()),
    min:      (v, n) => v.length >= Number(n),
    phone:    (v) => /^[+\d][\d\s\-()]{6,}$/.test(v.trim()),
  };

  /* ---------- 2. FIELD ERROR HELPERS ---------- */
  function showError(input, message) {
    const group = input.closest('.form__group');
    if (!group) return;
    let err = group.querySelector('.form__error');
    if (!err) {
      err = document.createElement('small');
      err.className = 'form__error';
      group.appendChild(err);
    }
    err.textContent = message;
    input.classList.add('is-invalid');
    input.setAttribute('aria-invalid', 'true');
  }

  function clearError(input) {
    const group = input.closest('.form__group');
    if (!group) return;
    const err = group.querySelector('.form__error');
    if (err) err.remove();
    input.classList.remove('is-invalid');
    input.removeAttribute('aria-invalid');
  }

  /* ---------- 3. VALIDATE ONE FIELD ---------- */
  function validateField(input) {
    const value = input.value;

    // Skip optional fields
    if (!input.required && value.trim() === '') {
      clearError(input);
      return true;
    }

    // Required check
    if (input.required && !rules.required(value)) {
      showError(input, 'This field is required.');
      return false;
    }

    // Email
    if (input.type === 'email' && !rules.email(value)) {
      showError(input, 'Please enter a valid email address.');
      return false;
    }

    // Min length
    if (input.minLength > 0 && !rules.min(value, input.minLength)) {
      showError(input, `Must be at least ${input.minLength} characters.`);
      return false;
    }

    // Phone
    if (input.type === 'tel' && !rules.phone(value)) {
      showError(input, 'Please enter a valid phone number.');
      return false;
    }

    // Confirm password
    if (input.dataset.match) {
      const other = document.getElementById(input.dataset.match);
      if (other && value !== other.value) {
        showError(input, 'Passwords do not match.');
        return false;
      }
    }

    clearError(input);
    return true;
  }

  /* ---------- 4. VALIDATE WHOLE FORM ---------- */
  function validateForm(form) {
    const inputs = $$('input, select, textarea', form).filter(
      el => el.type !== 'hidden' && el.type !== 'submit' && el.type !== 'button'
    );
    let valid = true;
    inputs.forEach(input => {
      if (!validateField(input)) valid = false;
    });
    return valid;
  }

  /* ---------- 5. ATTACH VALIDATION TO FORMS ---------- */
  function attachFormValidation() {
    $$('form.form').forEach(form => {
      // Clear errors as user types
      $$('input, select, textarea', form).forEach(input => {
        input.addEventListener('input', () => {
          if (input.classList.contains('is-invalid')) {
            validateField(input);
          }
        });
        input.addEventListener('blur', () => {
          if (input.value.trim() !== '') validateField(input);
        });
      });

      // On submit
      form.addEventListener('submit', (e) => {
        if (validateForm(form)) return;

        e.preventDefault();
        toast('Please fix the highlighted fields.', 'error');
        const firstInvalid = $('.is-invalid', form);
        if (firstInvalid) firstInvalid.focus();
      });
    });
  }

  /* ---------- 6. PASSWORD STRENGTH METER ---------- */
  function scorePassword(pwd) {
    let score = 0;
    if (pwd.length >= 8) score++;
    if (pwd.length >= 12) score++;
    if (/[a-z]/.test(pwd) && /[A-Z]/.test(pwd)) score++;
    if (/\d/.test(pwd)) score++;
    if (/[^a-zA-Z0-9]/.test(pwd)) score++;
    return Math.min(score, 4); // 0..4
  }

  function initStrengthMeters() {
    $$('[data-strength]').forEach(input => {
      const targetId = input.dataset.strength;
      const meter = document.getElementById(targetId);
      if (!meter) return;

      const bar = meter.querySelector('.strength__bar');
      const label = meter.querySelector('.strength__label');

      input.addEventListener('input', () => {
        const pwd = input.value;
        const score = pwd ? scorePassword(pwd) : 0;
        const levels = ['weak', 'weak', 'medium', 'strong', 'strong'];
        const labels = ['', 'Weak password', 'Fair password', 'Good password', 'Strong password'];

        bar.className = 'strength__bar strength__bar--' + (levels[score] || 'weak');
        bar.style.width = (score * 25) + '%';
        label.textContent = labels[score] || '';
        label.className = 'strength__label strength__label--' + (levels[score] || 'weak');
      });
    });
  }

  /* ---------- 7. SHOW/HIDE PASSWORD ---------- */
  function initPasswordToggles() {
    $$('[data-toggle-password]').forEach(btn => {
      btn.addEventListener('click', () => {
        const targetId = btn.dataset.togglePassword;
        const input = document.getElementById(targetId);
        if (!input) return;

        const isPassword = input.type === 'password';
        input.type = isPassword ? 'text' : 'password';
        btn.setAttribute('aria-label', isPassword ? 'Hide password' : 'Show password');
        btn.setAttribute('aria-pressed', String(isPassword));
        btn.classList.toggle('is-active', isPassword);
      });
    });
  }

  /* ---------- 8. INIT ---------- */
  function init() {
    attachFormValidation();
    initStrengthMeters();
    initPasswordToggles();
  }

  if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', init);
  } else {
    init();
  }
})();
