(() => {
  const noiseModes = [
    { key: 'subtle', label: 'Noise: Subtle', opacity: '0.035' },
    { key: 'rich', label: 'Noise: Rich', opacity: '0.075' },
    { key: 'off', label: 'Noise: Off', opacity: '0' }
  ];
  const noiseButton = document.getElementById('noiseToggleBtn');

  if (noiseButton) {
    let noiseIndex = 0;
    noiseButton.addEventListener('click', () => {
      noiseIndex = (noiseIndex + 1) % noiseModes.length;
      const mode = noiseModes[noiseIndex];
      document.documentElement.style.setProperty('--noise-opacity', mode.opacity);
      noiseButton.dataset.mode = mode.key;
      document.getElementById('noiseLabel').textContent = mode.label;
    });
  }

  document.addEventListener('submit', event => {
    const form = event.target;
    if (form.matches('[data-confirm]') && !window.confirm(form.dataset.confirm)) {
      event.preventDefault();
    }
  });

  document.addEventListener('change', event => {
    if (event.target.matches('.task-checkbox')) {
      event.target.form.submit();
    }
  });

  const taskGrid = document.getElementById('taskGrid');
  if (!taskGrid) return;

  const cards = Array.from(taskGrid.querySelectorAll('.task-card'));
  const emptyState = document.getElementById('emptyState');
  const searchInput = document.getElementById('searchInput');
  const sortSelect = document.getElementById('sortSelect');
  let currentFilter = 'all';

  function updateTaskList() {
    const query = searchInput.value.trim().toLocaleLowerCase();
    const visibleCards = cards.filter(card => {
      const matchesFilter =
        currentFilter === 'all' ||
        (currentFilter === 'active' && card.dataset.completed === '0') ||
        (currentFilter === 'completed' && card.dataset.completed === '1') ||
        (currentFilter === 'high' && card.dataset.priority === 'high');
      return matchesFilter && card.dataset.search.toLocaleLowerCase().includes(query);
    });

    const priorityRank = { high: 3, medium: 2, low: 1 };
    visibleCards.sort((a, b) => {
      if (sortSelect.value === 'priority') {
        const priorityDifference = priorityRank[b.dataset.priority] - priorityRank[a.dataset.priority];
        if (priorityDifference !== 0) return priorityDifference;
      }
      if (sortSelect.value === 'due') {
        const dueDifference = a.dataset.due.localeCompare(b.dataset.due);
        if (dueDifference !== 0) return dueDifference;
      }
      return b.dataset.created.localeCompare(a.dataset.created);
    });

    cards.forEach(card => { card.hidden = !visibleCards.includes(card); });
    if (emptyState) emptyState.hidden = cards.length > 0 && visibleCards.length > 0;
    taskGrid.append(...cards, ...(emptyState ? [emptyState] : []));
  }

  document.querySelectorAll('.tab-btn').forEach(button => {
    button.addEventListener('click', () => {
      document.querySelectorAll('.tab-btn').forEach(tab => tab.classList.remove('active'));
      button.classList.add('active');
      currentFilter = button.dataset.filter;
      updateTaskList();
    });
  });

  searchInput.addEventListener('input', updateTaskList);
  sortSelect.addEventListener('change', updateTaskList);
  updateTaskList();
})();
