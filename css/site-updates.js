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
        if (searchContainer.classList.contains('active')) {
            closeSearch();
        } else {
            openSearch();
        }
    });

    document.addEventListener('click', function (e) {
        if (
            searchContainer.classList.contains('active') &&
            !searchContainer.contains(e.target) &&
            !searchToggle.contains(e.target)
        ) {
            closeSearch();
        }
    });

    document.addEventListener('keydown', function (e) {
        if (e.key === 'Escape' && searchContainer.classList.contains('active')) {
            closeSearch();
        }
    });
});
