function applyFilters() {
    const q    = document.getElementById('search').value.toLowerCase();
    const sort = document.getElementById('sort').value;
    const list = document.getElementById('product-list');
    let items  = Array.from(list.querySelectorAll('li'));

    items.forEach(li => {
        li.style.display = li.dataset.name.includes(q) ? '' : 'none';
    });

    const visible = items.filter(li => li.style.display !== 'none');

    if (sort === 'asc')  visible.sort((a, b) => a.dataset.price - b.dataset.price);
    if (sort === 'desc') visible.sort((a, b) => b.dataset.price - a.dataset.price);
    if (sort === 'az')   visible.sort((a, b) => a.dataset.name.localeCompare(b.dataset.name, 'pt'));

    visible.forEach(li => list.appendChild(li));

    document.getElementById('empty').classList.toggle('hidden', visible.length > 0);
}