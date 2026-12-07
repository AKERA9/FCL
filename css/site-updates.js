document.addEventListener('DOMContentLoaded', function () {
    const searchToggle = document.getElementById('desktop-search-toggle');
    const searchContainer = document.getElementById('desktop-search-container');
    const searchInput = document.getElementById('search-input');
    const searchResults = document.getElementById('search-results');

    if (searchToggle && searchContainer && searchInput) {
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
    }

    // Power Cord page interactive tabs and configuration cards
    const pcTabs = document.querySelectorAll('.pc-tab-btn');
    const pcCards = document.querySelectorAll('.pc-card[data-spec]');
    const pcPanels = document.querySelectorAll('.pc-tab-panel');
    const pcDetails = document.getElementById('pc-details');

    function activateSpec(specId) {
        pcTabs.forEach(btn => btn.classList.toggle('active', btn.dataset.spec === specId));
        pcCards.forEach(card => card.classList.toggle('is-selected', card.dataset.spec === specId));
        pcPanels.forEach(panel => panel.classList.toggle('active', panel.id === 'spec-' + specId));
    }

    if (pcTabs.length > 0) {
        pcTabs.forEach(btn => {
            btn.addEventListener('click', () => activateSpec(btn.dataset.spec));
        });

        pcCards.forEach(card => {
            card.addEventListener('click', () => {
                activateSpec(card.dataset.spec);
                if (pcDetails) {
                    pcDetails.scrollIntoView({ behavior: 'smooth', block: 'start' });
                }
            });
        });
    }
});
