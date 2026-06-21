(function () {
    const filters = document.querySelectorAll('[data-filter]');

    filters.forEach((input) => {
        input.addEventListener('input', () => {
            const listName = input.getAttribute('data-filter');
            const list = document.querySelector('[data-list="' + listName + '"]');

            if (!list) {
                return;
            }

            const query = input.value.trim().toLowerCase();
            list.querySelectorAll('[data-item]').forEach((item) => {
                const text = item.getAttribute('data-item') || '';
                item.style.display = query !== '' && !text.includes(query) ? 'none' : '';
            });
        });
    });
}());
