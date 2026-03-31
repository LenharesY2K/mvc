document.addEventListener('DOMContentLoaded', () => {
  const searchInput = document.getElementById('search');
  const gameList    = document.getElementById('game-list');
  const emptyMsg    = document.getElementById('empty');

  if (!searchInput || !gameList) return;

  searchInput.addEventListener('input', () => {
    const q = searchInput.value.toLowerCase();
    const items = gameList.querySelectorAll('li');
    let found = 0;

    items.forEach(li => {
      const match = li.dataset.name.includes(q);
      li.style.display = match ? '' : 'none';
      if (match) found++;
    });

    emptyMsg?.classList.toggle('hidden', found > 0);
  });
});