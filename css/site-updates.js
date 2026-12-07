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

    // Power Cord page interactive tabs and "View Full Specifications" buttons
    const pcTabs = document.querySelectorAll('.pc-tab-btn');
    const pcLinks = document.querySelectorAll('.pc-card-link[data-spec]');
    const pcPanels = document.querySelectorAll('.pc-tab-panel');
    const pcDetails = document.getElementById('pc-details');

    function activateSpec(specId) {
        pcTabs.forEach(btn => btn.classList.toggle('active', btn.dataset.spec === specId));
        pcPanels.forEach(panel => panel.classList.toggle('active', panel.id === 'spec-' + specId));
    }

    if (pcTabs.length > 0) {
        pcTabs.forEach(btn => {
            btn.addEventListener('click', () => activateSpec(btn.dataset.spec));
        });

        pcLinks.forEach(link => {
            link.addEventListener('click', () => {
                activateSpec(link.dataset.spec);
                if (pcDetails) {
                    pcDetails.scrollIntoView({ behavior: 'smooth', block: 'start' });
                }
            });
        });
    }

    // Highlight only the active page's menu item in red
    const rawFile = window.location.pathname.split('/').pop().toLowerCase();
    const currentFile = rawFile || 'index.html';

    if (currentFile !== 'index.html' && currentFile !== 'index.php') {
        document.querySelectorAll('#desktop-main-nav a, #mobile-menu-list a').forEach(link => {
            const href = (link.getAttribute('href') || '').split('#')[0].split('?')[0].toLowerCase();
            if (!href || href === '#') return;
            if (href === currentFile) {
                link.classList.add('active-nav');
                const parentMenu = link.closest('li.has-children') || (link.closest('ul.sub-menu') ? link.closest('ul.sub-menu').closest('li') : null);
                if (parentMenu) {
                    const topLink = parentMenu.querySelector('a.nav-link');
                    if (topLink) topLink.classList.add('active-nav');
                }
            }
        });
    }

    // Hide red ticker bar when scrolling down so it does not stay fixed
    const siteHeader = document.querySelector('.site-header');
    if (siteHeader) {
        const toggleScrollHeader = () => {
            siteHeader.classList.toggle('is-scrolled', window.scrollY > 30);
        };
        toggleScrollHeader();
        window.addEventListener('scroll', toggleScrollHeader, { passive: true });
    }
});
