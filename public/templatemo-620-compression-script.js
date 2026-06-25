/*
   COMPRESSION — TM-620
   https://templatemo.com/tm-620-compression
   Design: TemplateMo
   
   Scroll reveal with IntersectionObserver
   + 3-second setTimeout fallback for iframe preview contexts
*/

(function () {
    'use strict';

    const PRODUCTS_PER_PAGE = 8;
    let productPageIndex = 0;
    let productPageCount = 1;

    const rupiahFormatter = new Intl.NumberFormat('id-ID', {
        style: 'currency',
        currency: 'IDR',
        maximumFractionDigits: 0
    });

    function formatRupiah(value) {
        return rupiahFormatter.format(Number(value || 0)).replace(/\s/g, ' ');
    }

    function formatStock(product) {
        return `${product.stok_barang} ${product.satuan || ''}`.trim();
    }

    function getProductImage(productName) {
        const name = String(productName || '').toLowerCase();

        if (name.includes('telur')) return 'images/Telur.jpg';
        if (name.includes('beras')) return 'images/Beras.jpg';
        if (name.includes('minyak')) return 'images/Minyak.jpg';
        if (name.includes('gula')) return 'images/Gula.jpg';
        if (name.includes('paket')) return 'images/Paket.jpg';
        if (name.includes('ayam')) return 'images/Toko7.jpeg';

        return 'images/Toko6.jpeg';
    }

    function renderProductGrid(products) {
        const track = document.querySelector('[data-product-track]');
        if (!track) return;

        if (!products.length) {
            track.innerHTML = '<div class="product-page"><p class="product-market__empty">Produk belum tersedia.</p></div>';
            updateProductNav(0, 1);
            return;
        }

        productPageIndex = 0;
        productPageCount = Math.ceil(products.length / PRODUCTS_PER_PAGE);
        track.innerHTML = '';

        for (let start = 0; start < products.length; start += PRODUCTS_PER_PAGE) {
            const page = document.createElement('div');
            const grid = document.createElement('div');
            page.className = 'product-page';
            grid.className = 'product-grid';

            products.slice(start, start + PRODUCTS_PER_PAGE).forEach(function (product) {
                grid.appendChild(createProductCard(product));
            });

            page.appendChild(grid);
            track.appendChild(page);
        }

        updateProductNav(productPageIndex, productPageCount);
    }

    function createProductCard(product) {
            const card = document.createElement('article');
            const imageWrap = document.createElement('a');
            const image = document.createElement('img');
            const body = document.createElement('div');
            const stock = document.createElement('p');
            const name = document.createElement('h3');
            const price = document.createElement('p');
            const action = document.createElement('a');

            const orderUrl = `/customer/pesanan/create?id_barang=${encodeURIComponent(product.id_barang)}`;

            card.className = 'product-card';
            imageWrap.className = 'product-card__image';
            imageWrap.href = orderUrl;
            imageWrap.setAttribute('aria-label', `Pesan ${product.nama_barang}`);
            image.src = product.gambar_barang || getProductImage(product.nama_barang);
            image.alt = product.nama_barang;
            image.loading = 'lazy';

            body.className = 'product-card__body';
            stock.className = 'product-card__stock';
            name.className = 'product-card__name';
            price.className = 'product-card__price';
            action.className = 'product-card__action';
            action.href = orderUrl;

            stock.textContent = `Stok ${formatStock(product)}`;
            name.textContent = product.nama_barang;
            price.textContent = `${formatRupiah(product.harga_satuan)} / ${product.satuan || 'item'}`;
            action.textContent = 'Pesan';

            imageWrap.appendChild(image);
            body.append(stock, name, price, action);
            card.append(imageWrap, body);
            return card;
    }

    function updateProductNav(index, total) {
        const track = document.querySelector('[data-product-track]');
        const prev = document.querySelector('[data-product-prev]');
        const next = document.querySelector('[data-product-next]');
        const pages = document.querySelector('[data-product-pages]');

        productPageIndex = Math.max(0, Math.min(index, total - 1));
        productPageCount = Math.max(1, total);

        if (track) {
            track.style.transform = `translateX(-${productPageIndex * 100}%)`;
        }

        if (pages) {
            pages.innerHTML = '';

            for (let pageIndex = 0; pageIndex < productPageCount; pageIndex += 1) {
                const pageButton = document.createElement('button');
                pageButton.className = 'product-market__page';
                pageButton.type = 'button';
                pageButton.textContent = String(pageIndex + 1);
                pageButton.dataset.productPageButton = String(pageIndex);

                if (pageIndex === productPageIndex) {
                    pageButton.classList.add('is-active');
                    pageButton.setAttribute('aria-current', 'page');
                }

                pageButton.addEventListener('click', function () {
                    updateProductNav(pageIndex, productPageCount);
                });

                pages.appendChild(pageButton);
            }
        }

        if (prev) {
            prev.disabled = productPageIndex === 0 || productPageCount <= 1;
        }

        if (next) {
            next.disabled = productPageIndex >= productPageCount - 1 || productPageCount <= 1;
        }
    }

    function initProductNav() {
        const prev = document.querySelector('[data-product-prev]');
        const next = document.querySelector('[data-product-next]');

        if (prev) {
            prev.addEventListener('click', function () {
                updateProductNav(productPageIndex - 1, productPageCount);
            });
        }

        if (next) {
            next.addEventListener('click', function () {
                updateProductNav(productPageIndex + 1, productPageCount);
            });
        }
    }

    function loadProducts() {
        const url = window.API_PRODUK_URL || '/api/produk';
        fetch(url, { 
            headers: { Accept: 'application/json' },
            cache: 'no-store'
        })
            .then(function (response) {
                if (!response.ok) throw new Error('Produk tidak dapat dimuat.');
                return response.json();
            })
            .then(function (payload) {
                const products = Array.isArray(payload.data) ? payload.data : [];
                renderProductGrid(products);
            })
            .catch(function () {
                // Biarkan konten statis tetap tampil jika database belum tersedia.
            });
    }

    function getInitials(name, username) {
        const source = String(name || username || 'Akun').trim();
        const words = source.split(/\s+/).filter(Boolean);

        if (words.length >= 2) {
            return `${words[0][0]}${words[1][0]}`.toUpperCase();
        }

        return source.slice(0, 2).toUpperCase();
    }

    function escapeHtml(value) {
        return String(value || '').replace(/[&<>"']/g, function (char) {
            return {
                '&': '&amp;',
                '<': '&lt;',
                '>': '&gt;',
                '"': '&quot;',
                "'": '&#039;'
            }[char];
        });
    }

    function renderAccountMenu(user) {
        const actions = document.querySelector('[data-auth-actions]');
        if (!actions || !user) return;

        const name = user.nama_lengkap || user.username || 'Akun';
        const role = user.role === 'admin' ? 'Admin' : 'Customer';
        const dashboardUrl = user.dashboard_url || 'customer-dashboard.php';
        const safeName = escapeHtml(name);
        const safeRole = escapeHtml(role);
        const safeDashboardUrl = escapeHtml(dashboardUrl);
        const safeInitials = escapeHtml(getInitials(name, user.username));

        actions.classList.add('is-authenticated');
        actions.innerHTML = `
            <a class="account-button" href="${safeDashboardUrl}" aria-label="Buka dashboard akun">
                <span class="account-button__avatar">${safeInitials}</span>
                <span class="account-button__text">
                    <span>${safeName}</span>
                    <small>${safeRole}</small>
                </span>
            </a>
            <a class="account-logout" href="/logout" aria-label="Keluar">Keluar</a>
        `;
    }

    function loadSession() {
        const url = window.API_SESSION_URL || '/api/session';
        fetch(url, { 
            headers: { Accept: 'application/json' },
            cache: 'no-store'
        })
            .then(function (response) {
                if (!response.ok) throw new Error('Session tidak dapat dimuat.');
                return response.json();
            })
            .then(function (payload) {
                if (payload.authenticated && payload.user) {
                    renderAccountMenu(payload.user);
                }
            })
            .catch(function () {
                // Header default Login/Daftar tetap tampil jika session tidak dapat dibaca.
            });
    }

    // Scroll reveal for tablet stacked layout
    const panels = document.querySelectorAll('article.panel');

    function revealPanel(el) {
        el.style.opacity = '1';
        el.style.transform = 'translateY(0)';
    }

    // Only apply scroll reveal in tablet stacked layout
    function initScrollReveal() {
        if (window.innerWidth > 900 || window.innerWidth <= 640) return;

        panels.forEach(function (panel) {
            panel.style.opacity = '0';
            panel.style.transform = 'translateY(20px)';
            panel.style.transition = 'opacity 0.6s cubic-bezier(0.77, 0, 0.175, 1), transform 0.6s cubic-bezier(0.77, 0, 0.175, 1)';
        });

        if ('IntersectionObserver' in window) {
            var observer = new IntersectionObserver(function (entries) {
                entries.forEach(function (entry) {
                    if (entry.isIntersecting) {
                        revealPanel(entry.target);
                        observer.unobserve(entry.target);
                    }
                });
            }, { threshold: 0.15 });

            panels.forEach(function (panel) {
                observer.observe(panel);
            });
        }

        // 3-second fallback for iframe preview contexts
        setTimeout(function () {
            panels.forEach(function (panel) {
                revealPanel(panel);
            });
        }, 3000);
    }

    function initMobileFeaturedSlider() {
        const track = document.querySelector('main.track');
        if (!track || !panels.length) return;
        const mobileSliderQuery = window.matchMedia('(max-width: 640px)');
        let touchStartX = 0;
        let touchStartY = 0;
        let activeIndex = 0;
        let autoSlideTimer = null;

        const dots = document.createElement('div');
        dots.className = 'mobile-slide-dots';
        dots.setAttribute('aria-label', 'Slide produk unggulan');

        panels.forEach(function (panel, index) {
            const dot = document.createElement('button');
            dot.className = 'mobile-slide-dot';
            dot.type = 'button';
            dot.setAttribute('aria-label', `Tampilkan slide ${index + 1}`);

            if (index === 0) {
                dot.classList.add('is-active');
                dot.setAttribute('aria-current', 'true');
            }

            dot.addEventListener('click', function () {
                goToSlide(index);
                restartAutoSlide();
            });

            dots.appendChild(dot);
        });

        track.insertAdjacentElement('afterend', dots);

        function setActiveDot(index) {
            activeIndex = Math.max(0, Math.min(index, panels.length - 1));

            dots.querySelectorAll('.mobile-slide-dot').forEach(function (dot, dotIndex) {
                const isActive = dotIndex === activeIndex;
                dot.classList.toggle('is-active', isActive);

                if (isActive) {
                    dot.setAttribute('aria-current', 'true');
                } else {
                    dot.removeAttribute('aria-current');
                }
            });
        }

        function updateActiveSlide() {
            const index = Math.round(track.scrollLeft / Math.max(1, track.clientWidth));
            setActiveDot(index);
        }

        function goToSlide(index, shouldWrap) {
            const safeIndex = shouldWrap
                ? (index + panels.length) % panels.length
                : Math.max(0, Math.min(index, panels.length - 1));

            track.scrollTo({
                left: safeIndex * track.clientWidth,
                behavior: 'smooth'
            });
            setActiveDot(safeIndex);
        }

        function stopAutoSlide() {
            if (autoSlideTimer) {
                window.clearInterval(autoSlideTimer);
                autoSlideTimer = null;
            }
        }

        function startAutoSlide() {
            stopAutoSlide();

            if (!mobileSliderQuery.matches || panels.length <= 1 || document.hidden) {
                return;
            }

            autoSlideTimer = window.setInterval(function () {
                goToSlide(activeIndex + 1, true);
            }, 10000);
        }

        function restartAutoSlide() {
            stopAutoSlide();
            startAutoSlide();
        }

        track.addEventListener('scroll', function () {
            window.requestAnimationFrame(updateActiveSlide);
        }, { passive: true });

        track.addEventListener('touchstart', function (event) {
            if (!event.touches || !event.touches.length) return;

            stopAutoSlide();
            touchStartX = event.touches[0].clientX;
            touchStartY = event.touches[0].clientY;
        }, { passive: true });

        track.addEventListener('touchend', function (event) {
            if (!event.changedTouches || !event.changedTouches.length) return;

            const deltaX = event.changedTouches[0].clientX - touchStartX;
            const deltaY = event.changedTouches[0].clientY - touchStartY;

            if (Math.abs(deltaX) < 42 || Math.abs(deltaX) < Math.abs(deltaY)) {
                updateActiveSlide();
                restartAutoSlide();
                return;
            }

            goToSlide(activeIndex + (deltaX < 0 ? 1 : -1));
            restartAutoSlide();
        }, { passive: true });

        document.addEventListener('visibilitychange', function () {
            if (document.hidden) {
                stopAutoSlide();
            } else {
                restartAutoSlide();
            }
        });

        if (typeof mobileSliderQuery.addEventListener === 'function') {
            mobileSliderQuery.addEventListener('change', restartAutoSlide);
        } else if (typeof mobileSliderQuery.addListener === 'function') {
            mobileSliderQuery.addListener(restartAutoSlide);
        }

        startAutoSlide();
    }

    function initMobileMenu() {
        const header = document.querySelector('.global-header');
        const toggle = document.querySelector('[data-mobile-menu-toggle]');
        const nav = document.querySelector('.nav');

        if (!header || !toggle || !nav) return;

        function closeMenu() {
            header.classList.remove('is-menu-open');
            toggle.setAttribute('aria-expanded', 'false');
        }

        toggle.addEventListener('click', function () {
            const isOpen = header.classList.toggle('is-menu-open');
            toggle.setAttribute('aria-expanded', String(isOpen));
        });

        nav.addEventListener('click', function (event) {
            if (event.target.closest('a')) {
                closeMenu();
            }
        });

        document.addEventListener('click', function (event) {
            if (!header.contains(event.target)) {
                closeMenu();
            }
        });
    }

    function initAuthMenu() {
        const menu = document.querySelector('.auth-menu');
        const toggle = document.querySelector('[data-auth-menu-toggle]');

        if (!menu || !toggle) return;

        function closeMenu() {
            menu.classList.remove('is-open');
            toggle.setAttribute('aria-expanded', 'false');
        }

        toggle.addEventListener('click', function (event) {
            event.stopPropagation();
            const isOpen = menu.classList.toggle('is-open');
            toggle.setAttribute('aria-expanded', String(isOpen));
        });

        menu.addEventListener('click', function (event) {
            if (event.target.closest('a')) {
                closeMenu();
            }
        });

        document.addEventListener('click', function (event) {
            if (!menu.contains(event.target)) {
                closeMenu();
            }
        });
    }

    // Close modal on Escape key
    document.addEventListener('keydown', function (e) {
        if (e.key === 'Escape' && window.location.hash) {
            window.location.hash = '';
        }
    });

    // Close modal when clicking overlay background
    document.querySelectorAll('.modal-overlay').forEach(function (overlay) {
        overlay.addEventListener('click', function (e) {
            if (e.target === overlay) {
                window.location.hash = '';
            }
        });
    });

    // Init
    document.addEventListener('DOMContentLoaded', function () {
        initScrollReveal();
        initMobileFeaturedSlider();
        initMobileMenu();
        initAuthMenu();
        initProductNav();
        loadSession();
        loadProducts();
    });
})();
