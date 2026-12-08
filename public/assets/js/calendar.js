/* ============================================================
   PETCARE — V2 CALENDAR INTERACTIVITY (calendar.js)
   Scope: click a day → render time slots (mock data)
   No fetch, no server. Real data comes in V8 (JSON API).
   ============================================================ */

(function () {
  'use strict';

  const $  = window.PetCare.$;
  const $$ = window.PetCare.$$;

  /* ---------- MOCK SLOT DATA ---------- */
  // key = day number in June 2026
  const SLOTS_BY_DAY = {
    1:  ['09:00','10:00','11:00','14:00','15:00','16:00'],
    2:  ['09:00','11:00','14:00','15:00','16:00'],
    3:  ['09:00','10:00','11:00','14:00','15:00','16:00'],
    4:  ['10:00','11:00','14:00','15:00','16:00'],
    5:  [], // full
    6:  ['09:00','10:00','14:00','15:00'],
    8:  ['09:00','10:00','11:00','14:00','15:00','16:00'],
    9:  ['09:00','10:00','11:00','14:00','15:00','16:00'],
    10: ['09:00','11:00','14:00','15:00','16:00'],
    11: ['09:00','10:00','11:00','14:00','15:00','16:00'],
    12: ['10:00','11:00','14:00','15:00','16:00'],
    13: [], // full
    15: ['09:00','11:00','14:00','15:00','16:00'],
    16: ['09:00','10:00','11:00','14:00','15:00','16:00'],
    17: ['10:00','11:00','14:00','15:00','16:00'],
    18: ['09:00','10:00','11:00','14:00','15:00','16:00'],
    19: [], // full
    20: ['09:00','10:00','11:00','14:00','15:00'],
    22: ['09:00','10:00','11:00','14:00','15:00','16:00'],
    23: ['09:00','10:00','11:00','14:00','15:00','16:00'],
    24: ['09:00','11:00','14:00','15:00','16:00'],
    25: ['09:00','10:00','11:00','14:00','15:00','16:00'],
    26: ['10:00','11:00','14:00','15:00','16:00'],
    27: ['09:00','10:00','11:00','14:00','15:00','16:00'],
    29: ['09:00','10:00','11:00','14:00','15:00','16:00'],
    30: ['09:00','10:00','11:00','14:00','15:00','16:00'],
  };

  // All possible slots for a day
  const ALL_SLOTS = ['09:00','10:00','11:00','14:00','15:00','16:00'];

  // Days that are closed (Sundays in June 2026 = 7, 14, 21, 28)
  const CLOSED_DAYS = new Set([7, 14, 21, 28]);

  /* ---------- RENDER SLOTS INTO SIDE PANEL ---------- */
  function renderSlots(day) {
    const side = $('#calendarSide');
    if (!side) return;

    const title = side.querySelector('.calendar-side__title');
    const list  = side.querySelector('.slots');

    // Date label
    const dateLabel = new Date(2026, 5, day).toLocaleDateString('en-US', {
      weekday: 'long', month: 'long', day: 'numeric', year: 'numeric'
    });
    if (title) title.textContent = dateLabel;

    // Closed day
    if (CLOSED_DAYS.has(day)) {
      list.innerHTML = `<li class="slots__empty">Closed on Sundays.</li>`;
      return;
    }

    // Full day
    const available = SLOTS_BY_DAY[day] || [];
    if (available.length === 0) {
      list.innerHTML = `<li class="slots__empty">No slots available on this day.</li>`;
      return;
    }

    // Build slot list (available + taken)
    list.innerHTML = ALL_SLOTS.map(time => {
      const isFree = available.includes(time);
      return `
        <li class="slot ${isFree ? 'slot--free' : 'slot--taken'}">
          <span>${time}</span>
          <span>${isFree ? 'Available' : 'Booked'}</span>
        </li>
      `;
    }).join('');
  }

  /* ---------- ATTACH CLICK HANDLERS ---------- */
  function initCalendar() {
    const grid = $('#publicCalendar');
    if (!grid) return;

    grid.addEventListener('click', (e) => {
      const cell = e.target.closest('.calendar__cell');
      if (!cell) return;
      if (cell.classList.contains('calendar__cell--empty')) return;
      if (cell.classList.contains('calendar__cell--closed')) return;

      // Remove previous selection
      $$('.calendar__cell.is-selected', grid).forEach(c => c.classList.remove('is-selected'));

      // Mark selected
      cell.classList.add('is-selected');

      const day = Number(cell.dataset.day);
      if (day) renderSlots(day);
    });

    // Keyboard support
    grid.addEventListener('keydown', (e) => {
      const cell = e.target.closest('.calendar__cell');
      if (!cell) return;
      if (e.key === 'Enter' || e.key === ' ') {
        e.preventDefault();
        cell.click();
      }
    });
  }

  /* ---------- INIT ---------- */
  if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', initCalendar);
  } else {
    initCalendar();
  }
})();