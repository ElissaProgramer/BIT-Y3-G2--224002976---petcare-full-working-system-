/* ============================================================
   PETCARE â€” V2 BOOKING WIZARD (booking.js)
   Scope: 3-step wizard, validation per step, final toast
   No server call. Real booking saves in V6.
   ============================================================ */

(function () {
  'use strict';

  const $   = window.PetCare.$;
  const $$  = window.PetCare.$$;
  const toast = window.PetCare.toast;

  function initWizard() {
    const form = $('#bookingForm');
    if (!form) return;

    const panels = $$('.wizard-panel', form);
    const stepEls = $$('.wizard-step');
    let current = 1;
    const dateInput = $('#appointment_date', form);
    const availabilityMessage = $('#availabilityMessage', form);
    const submitButton = $('#bookingSubmit', form);
    let availabilityRequest = null;
    let dateAvailable = null;

    if (dateInput && availabilityMessage && submitButton) {
      dateInput.min = new Date().toLocaleDateString('en-CA');
      dateInput.addEventListener('change', async () => {
        if (availabilityRequest) availabilityRequest.abort();
        dateAvailable = null;
        submitButton.disabled = true;
        if (!dateInput.value) {
          availabilityMessage.textContent = 'Choose a date to check availability.';
          return;
        }
        availabilityRequest = new AbortController();
        availabilityMessage.textContent = 'Checking availability…';
        try {
          const response = await fetch(`${window.PetCare.apiBase}/check_availability.php?date=${encodeURIComponent(dateInput.value)}`, { headers: { Accept: 'application/json' }, signal: availabilityRequest.signal });
          const data = await response.json();
          if (!response.ok || !data.ok) throw new Error(data.error || 'Availability could not be checked.');
          dateAvailable = data.available;
          availabilityMessage.textContent = data.message;
          submitButton.disabled = !data.available;
        } catch (error) {
          if (error.name === 'AbortError') return;
          availabilityMessage.textContent = error instanceof SyntaxError ? 'The server returned an invalid response. Please try again.' : (error.message || 'Network error. Please try again.');
          submitButton.disabled = true;
        }
      });
    }

    function showPanel(n) {
      current = n;
      panels.forEach(p => {
        const isActive = Number(p.dataset.panel) === n;
        p.classList.toggle('is-active', isActive);
        p.hidden = !isActive;
      });
      stepEls.forEach(s => {
        const stepNum = Number(s.dataset.step);
        s.classList.toggle('is-active', stepNum === n);
        s.classList.toggle('is-done', stepNum < n);
      });
      // Focus first interactive element in the panel
      const firstInput = panels[n - 1].querySelector('input, select, textarea');
      if (firstInput) firstInput.focus();
    }

    function validateStep(panel) {
      const required = $$('[required]', panel);
      let valid = true;

      // Clear previous errors
      $$('.form__error', panel).forEach(e => e.remove());
      $$('.is-invalid', panel).forEach(e => e.classList.remove('is-invalid'));

      required.forEach(el => {
        if (el.type === 'radio') {
          const group = $$(`input[name="${el.name}"]`, panel);
          if (!group.some(r => r.checked)) {
            valid = false;
            markError(el, 'Please select an option.');
          }
        } else if (!el.value.trim()) {
          valid = false;
          markError(el, 'This field is required.');
        }
      });

      return valid;
    }

    function markError(el, message) {
      const group = el.closest('.choice') || el.closest('.form__group');
      if (!group) return;
      const err = document.createElement('small');
      err.className = 'form__error';
      err.textContent = message;
      group.appendChild(err);
      if (el.type !== 'radio') el.classList.add('is-invalid');
    }

    // Next
    form.addEventListener('click', (e) => {
      const nextBtn = e.target.closest('[data-next]');
      const prevBtn = e.target.closest('[data-prev]');

      if (nextBtn) {
        e.preventDefault();
        const panel = panels[current - 1];
        if (!validateStep(panel)) {
          toast('Please complete this step.', 'error');
          return;
        }
        if (current < panels.length) showPanel(current + 1);
      }

      if (prevBtn) {
        e.preventDefault();
        if (current > 1) showPanel(current - 1);
      }
    });

    // Validate every step; valid submissions continue to the PHP handler.
    form.addEventListener('submit', (e) => {
      if (dateAvailable !== true) {
        e.preventDefault();
        if (availabilityMessage) availabilityMessage.textContent = 'Check that your selected date is available before booking.';
        return;
      }
      for (let i = 0; i < panels.length; i++) {
        if (!validateStep(panels[i])) {
          e.preventDefault();
          toast('Please complete all required appointment details.', 'error');
          showPanel(i + 1);
          return;
        }
      }
    });

    // Init
    showPanel(1);
  }

  if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', initWizard);
  } else {
    initWizard();
  }
})();
