document.addEventListener('DOMContentLoaded', function () {
    const searchToggle = document.getElementById('desktop-search-toggle');
    const searchContainer = document.getElementById('desktop-search-container');
    const searchInput = document.getElementById('search-input');
    const searchResults = document.getElementById('search-results');

    if (!searchToggle || !searchContainer || !searchInput) return;

    function openSearch() {
        searchContainer.classList.add('active');
        setTimeout(() => searchInput.focus(), 120);
    }

    function closeSearch() {
        searchContainer.classList.remove('active');
        if (searchResults) searchResults.style.display = 'none';
        searchInput.blur();
    }

    searchToggle.addEventListener('click', function (e) {
        e.stopPropagation();
        if (!searchContainer.classList.contains('active')) {
            openSearch();
        } else if (document.activeElement !== searchInput) {
            searchInput.focus();
        } else {
            closeSearch();
        }
    });

    document.addEventListener('keydown', function (e) {
        if (e.key === 'Escape' && searchResults) {
            searchResults.style.display = 'none';
        }
    });
});
