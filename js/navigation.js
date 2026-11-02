/**
 * Script de navegação e componentes dinâmicos do canal de notícias
 * @package TerraDoRei
 */
document.addEventListener('DOMContentLoaded', function() {
    
    // =========================================================================
    // 1. Menu Mobile
    // =========================================================================
    const menuToggle = document.querySelector('.menu-toggle');
    const primaryMenu = document.querySelector('.primary-menu');
    
    if (menuToggle && primaryMenu) {
        menuToggle.addEventListener('click', function() {
            const expanded = menuToggle.getAttribute('aria-expanded') === 'true' || false;
            menuToggle.setAttribute('aria-expanded', !expanded);
            primaryMenu.classList.toggle('active');

            const icon = menuToggle.querySelector('i');
            if (icon) {
                icon.classList.toggle('fa-bars');
                icon.classList.toggle('fa-xmark');
            }
        });

        // Fecha o menu ao clicar em um link
        const links = primaryMenu.querySelectorAll('a');
        links.forEach(link => {
            link.addEventListener('click', () => {
                primaryMenu.classList.remove('active');
                menuToggle.setAttribute('aria-expanded', 'false');
                const icon = menuToggle.querySelector('i');
                if (icon) {
                    icon.classList.add('fa-bars');
                    icon.classList.remove('fa-xmark');
                }
            });
        });
    }

    // =========================================================================
    // 2. Barra de Busca Suspensa no Cabeçalho
    // =========================================================================
    const searchToggle = document.getElementById('headerSearchToggle');
    const searchBar = document.getElementById('headerSearchBar');
    const searchClose = document.getElementById('headerSearchClose');

    if (searchToggle && searchBar) {
        searchToggle.addEventListener('click', function(e) {
            e.preventDefault();
            searchBar.classList.toggle('active');
            if (searchBar.classList.contains('active')) {
                const input = searchBar.querySelector('.search-field');
                if (input) setTimeout(() => input.focus(), 150);
            }
        });

        if (searchClose) {
            searchClose.addEventListener('click', function() {
                searchBar.classList.remove('active');
            });
        }

        // Fecha com a tecla Esc
        document.addEventListener('keydown', function(e) {
            if (e.key === 'Escape' && searchBar.classList.contains('active')) {
                searchBar.classList.remove('active');
            }
        });
    }

    // =========================================================================
    // 3. Ticker de Notícias Urgentes (Breaking News)
    // =========================================================================
    const tickerItems = document.querySelectorAll('#tickerItems .ticker-item');
    const tickerPrev = document.getElementById('tickerPrev');
    const tickerNext = document.getElementById('tickerNext');
    const tickerSlider = document.querySelector('.ticker-slider');

    if (tickerItems.length > 1) {
        let currentIndex = 0;
        let tickerInterval = null;

        function showTickerItem(index) {
            tickerItems.forEach((item, i) => {
                item.classList.toggle('active', i === index);
            });
        }

        function nextTicker() {
            currentIndex = (currentIndex + 1) % tickerItems.length;
            showTickerItem(currentIndex);
        }

        function prevTicker() {
            currentIndex = (currentIndex - 1 + tickerItems.length) % tickerItems.length;
            showTickerItem(currentIndex);
        }

        function startAutoPlay() {
            if (!tickerInterval) {
                tickerInterval = setInterval(nextTicker, 4500);
            }
        }

        function stopAutoPlay() {
            if (tickerInterval) {
                clearInterval(tickerInterval);
                tickerInterval = null;
            }
        }

        if (tickerNext) {
            tickerNext.addEventListener('click', function() {
                stopAutoPlay();
                nextTicker();
                startAutoPlay();
            });
        }

        if (tickerPrev) {
            tickerPrev.addEventListener('click', function() {
                stopAutoPlay();
                prevTicker();
                startAutoPlay();
            });
        }

        // Pausa a rotação ao passar o mouse sobre a notícia
        if (tickerSlider) {
            tickerSlider.addEventListener('mouseenter', stopAutoPlay);
            tickerSlider.addEventListener('mouseleave', startAutoPlay);
        }

        startAutoPlay();
    }
});
