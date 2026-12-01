document.querySelectorAll('.fq-menu, .fq-mobile-filter').forEach(button => {
  button.addEventListener('click', () => {
    button.setAttribute('aria-expanded', String(button.getAttribute('aria-expanded') !== 'true'));
  });
});

const search = document.querySelector('#fq-search');
if (search) {
  const rows = [...document.querySelectorAll('[data-player]')];
  const modes = document.querySelectorAll('[data-mode]');
  const normalize = value => value.normalize('NFD').replace(/[\u0300-\u036f]/g, '').toLowerCase();
  let mode = 'Popular';
  function filterPlayers() {
    const term = normalize(search.value.trim());
    rows.forEach(row => {
      const matches = normalize(row.querySelector('.fq-person').textContent + ' ' + row.querySelector('.fq-position').textContent).includes(term);
      row.hidden = !matches || mode !== 'Popular';
    });
    const empty = document.querySelector('#fq-empty');
    if (!empty) return;
    empty.textContent = mode === 'Popular' ? 'No players found.' : 'No ' + mode.toLowerCase() + ' cards in this collection yet.';
    empty.hidden = rows.some(row => !row.hidden);
  }
  search.addEventListener('input', filterPlayers);
  modes.forEach(button => button.addEventListener('click', () => {
    mode = button.dataset.mode;
    modes.forEach(item => item.setAttribute('aria-pressed', String(item === button)));
    filterPlayers();
  }));
}

document.querySelectorAll('[data-copy]').forEach(button => {
  button.addEventListener('click', async () => {
    const status = button.parentNode.querySelector('[role="status"]');
    try {
      await navigator.clipboard.writeText(button.dataset.copy);
      status.textContent = 'Copied!';
    } catch {
      const range = document.createRange();
      range.selectNodeContents(button);
      const selection = window.getSelection();
      selection.removeAllRanges();
      selection.addRange(range);
      status.textContent = 'Code selected. Use Copy.';
    }
  });
});

const initialCount = document.querySelector('#fq-result-count');
if (initialCount) initialCount.textContent = '(' + document.querySelectorAll('[data-list-position]').length + ')';

const rankingFilters = document.querySelector('.fq-tier-filters');
if (rankingFilters) {
  const cards = [...document.querySelectorAll('[data-item]')];
  const rarity = rankingFilters.elements.rarity;
  const suggestions = document.querySelector('#fq-rarities');
  const toggle = rankingFilters.querySelector('[aria-controls="fq-more-filters"]');
  const panel = document.querySelector('#fq-more-filters');

  const resultCount = document.querySelector('#fq-result-count');

  function updateRankings() {
    let visibleCount = 0;
    const criteria = [...new FormData(rankingFilters)].filter(([, value]) => value.trim());
    for (const card of cards) {
      const matches = criteria.every(([key, value]) => {
        const actual = card.dataset[key];
        if (key === 'budget') return Number(actual) <= Number(value);
        if (key === 'rarity') return actual.toLowerCase().includes(value.trim().toLowerCase());
        if (['formation', 'creator', 'rank'].includes(key)) return actual === value;
        if (key === 'position' || key === 'playstyle') return actual.split(', ').includes(value);
        return Number(actual) >= Number(value);
      });
      card.hidden = !matches;
      if (matches) {
        visibleCount++;
        const position = card.querySelector('[data-list-position]');
        if (position) position.textContent = visibleCount;
      }
    }
    if (resultCount) resultCount.textContent = '(' + visibleCount + ')';
    const empty = document.querySelector('#fq-empty');
    if (empty) empty.hidden = visibleCount > 0;
  }

  if (rarity) {
    function showRarities() {
      const options = [...suggestions.querySelectorAll('button')];
      for (const option of options) {
        option.hidden = !option.dataset.rarityOption.toLowerCase().includes(rarity.value.trim().toLowerCase());
      }
      suggestions.hidden = options.every(option => option.hidden);
    }

    rarity.addEventListener('focus', showRarities);
    rarity.addEventListener('click', showRarities);
    rarity.addEventListener('input', showRarities);
    rarity.parentElement.addEventListener('focusout', event => {
      if (!rarity.parentElement.contains(event.relatedTarget)) suggestions.hidden = true;
    });
    rarity.parentElement.addEventListener('keydown', event => {
      if (event.key === 'ArrowDown' && event.target === rarity) {
        event.preventDefault();
        showRarities();
        suggestions.querySelector('button:not([hidden])')?.focus();
      }
      if (event.key === 'Escape') {
        rarity.focus();
        suggestions.hidden = true;
      }
    });
    // Keep focus in the field until the suggestion's click is delivered.
    suggestions.addEventListener('pointerdown', event => {
      if (event.button === 0 && event.target.closest('[data-rarity-option]')) {
        event.preventDefault();
      }
    });
    suggestions.addEventListener('click', event => {
      const option = event.target.closest('[data-rarity-option]');
      if (!option) return;
      rarity.value = option.dataset.rarityOption;
      rarity.focus();
      suggestions.hidden = true;
      updateRankings();
    });
  }
  toggle.addEventListener('click', () => {
    panel.hidden = !panel.hidden;
    toggle.setAttribute('aria-expanded', String(!panel.hidden));
  });
  rankingFilters.addEventListener('input', updateRankings);
  rankingFilters.addEventListener('change', updateRankings);
  rankingFilters.addEventListener('submit', event => event.preventDefault());
  updateRankings();
}
