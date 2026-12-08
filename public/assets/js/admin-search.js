(function () {
  'use strict';
  const input = document.querySelector('[data-admin-search]');
  if (!input) return;
  const status = document.querySelector('[data-search-status]');
  const rows = Array.from(document.querySelectorAll('[data-search-id]'));
  let timer;
  let request;
  input.addEventListener('input', () => {
    clearTimeout(timer);
    if (request) request.abort();
    const query = input.value.trim();
    if (!query) {
      rows.forEach(row => { row.hidden = false; });
      status.textContent = '';
      return;
    }
    status.textContent = 'Searching…';
    timer = setTimeout(async () => {
      request = new AbortController();
      try {
        const params = new URLSearchParams({ q: query, type: input.dataset.searchType });
        const response = await fetch(`${window.PetCare.apiBase}/search.php?${params}`, { headers: { Accept: 'application/json' }, signal: request.signal });
        const data = await response.json();
        if (!response.ok || !data.ok) throw new Error(data.error || 'Search failed.');
        const ids = new Set(data.results.map(result => String(result.id)));
        rows.forEach(row => { row.hidden = !ids.has(row.dataset.searchId); });
        status.textContent = `${data.results.length} matching record${data.results.length === 1 ? '' : 's'} found.`;
      } catch (error) {
        if (error.name === 'AbortError') return;
        status.textContent = error instanceof SyntaxError ? 'The server returned an invalid response.' : (error.message || 'Network error. Please try again.');
      }
    }, 250);
  });
})();
