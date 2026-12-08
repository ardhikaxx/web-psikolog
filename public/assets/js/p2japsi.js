/**
 * P2JAPSI – Layanan Jasa Psikologi
 * Vanilla JavaScript Interactions & UI Enhancements
 */
(function () {
    'use strict';

    const WA_NUMBER = '6281901122321';
    const prefersReducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;

    function initLucideIcons() {
        if (window.lucide && typeof window.lucide.createIcons === 'function') {
            window.lucide.createIcons();
        }
    }

    function initNavbarBehavior() {
        const navWrapper = document.getElementById('p2NavWrapper');
        const backToTop = document.getElementById('p2BackToTop');

        const updateScrollState = () => {
            const scrolled = window.scrollY > 24;
            if (navWrapper) {
                navWrapper.classList.toggle('is-scrolled', scrolled);
            }
            if (backToTop) {
                backToTop.classList.toggle('is-visible', window.scrollY > 380);
            }
        };

        updateScrollState();
        window.addEventListener('scroll', updateScrollState, { passive: true });

        if (backToTop) {
            backToTop.addEventListener('click', () => {
                window.scrollTo({
                    top: 0,
                    behavior: prefersReducedMotion ? 'auto' : 'smooth'
                });
            });
        }
    }

    function initDesktopDropdown() {
        const dropdown = document.getElementById('p2ServicesDropdown');
        if (!dropdown) {
            return;
        }

        const trigger = dropdown.querySelector('[data-dropdown-trigger]');
        let closeTimer = null;
        let openedByHoverAt = 0;

        const setOpen = (open) => {
            dropdown.classList.toggle('is-open', open);
            if (trigger) {
                trigger.setAttribute('aria-expanded', open ? 'true' : 'false');
            }
        };

        dropdown.addEventListener('mouseenter', () => {
            if (window.innerWidth < 1200) {
                return;
            }
            clearTimeout(closeTimer);
            if (!dropdown.classList.contains('is-open')) {
                openedByHoverAt = Date.now();
            }
            setOpen(true);
        });

        dropdown.addEventListener('mouseleave', () => {
            if (window.innerWidth < 1200) {
                return;
            }
            closeTimer = setTimeout(() => setOpen(false), 150);
        });

        if (trigger) {
            trigger.addEventListener('click', (event) => {
                event.preventDefault();
                const isOpen = dropdown.classList.contains('is-open');
                if (isOpen && Date.now() - openedByHoverAt < 450) {
                    setOpen(true);
                    openedByHoverAt = 0;
                    return;
                }
                setOpen(!isOpen);
            });
        }

        document.addEventListener('click', (event) => {
            if (!dropdown.contains(event.target)) {
                setOpen(false);
            }
        });

        document.addEventListener('keydown', (event) => {
            if (event.key === 'Escape') {
                setOpen(false);
            }
        });
    }

    function initMobileDrawer() {
        const toggleBtn = document.getElementById('p2MobileToggle');
        const drawer = document.getElementById('p2MobileDrawer');
        const subToggle = document.getElementById('p2MobileServicesToggle');
        const subMenu = document.getElementById('p2MobileServicesSubmenu');

        if (!toggleBtn || !drawer) {
            return;
        }

        const setDrawerOpen = (open) => {
            drawer.classList.toggle('is-open', open);
            toggleBtn.setAttribute('aria-expanded', open ? 'true' : 'false');
            const openIcon = toggleBtn.querySelector('[data-icon-open]');
            const closeIcon = toggleBtn.querySelector('[data-icon-close]');
            if (openIcon && closeIcon) {
                openIcon.classList.toggle('d-none', open);
                closeIcon.classList.toggle('d-none', !open);
            }
        };

        toggleBtn.addEventListener('click', () => {
            const isOpen = drawer.classList.contains('is-open');
            setDrawerOpen(!isOpen);
        });

        if (subToggle && subMenu) {
            subToggle.addEventListener('click', () => {
                const isOpen = subMenu.classList.contains('is-open');
                subMenu.classList.toggle('is-open', !isOpen);
                subToggle.setAttribute('aria-expanded', !isOpen ? 'true' : 'false');
                const chevron = subToggle.querySelector('.p2-nav-chevron');
                if (chevron) {
                    chevron.style.transform = !isOpen ? 'rotate(180deg)' : 'rotate(0deg)';
                }
            });
        }

        document.addEventListener('click', (event) => {
            const navWrapper = document.getElementById('p2NavWrapper');
            if (navWrapper && !navWrapper.contains(event.target)) {
                setDrawerOpen(false);
            }
        });

        document.addEventListener('keydown', (event) => {
            if (event.key === 'Escape') {
                setDrawerOpen(false);
            }
        });
    }

    function initRevealAnimations() {
        const revealEls = document.querySelectorAll('.reveal-up, .reveal-fade');
        if (!revealEls.length) {
            return;
        }

        if (prefersReducedMotion || !('IntersectionObserver' in window)) {
            revealEls.forEach((el) => {
                el.classList.add('is-visible', 'is-revealed');
            });
            return;
        }

        document.documentElement.classList.add('js-anim-ready');

        const observer = new IntersectionObserver(
            (entries, obs) => {
                entries.forEach((entry) => {
                    if (entry.isIntersecting) {
                        const target = entry.target;
                        target.classList.add('is-visible');
                        setTimeout(() => {
                            target.classList.add('is-revealed');
                        }, 650);
                        obs.unobserve(target);
                    }
                });
            },
            { threshold: 0.12, rootMargin: '0px 0px -30px 0px' }
        );

        revealEls.forEach((el) => observer.observe(el));
    }

    function animateCounter(el) {
        const target = parseInt(el.getAttribute('data-counter') || '0', 10);
        const suffix = el.getAttribute('data-suffix') || '';

        if (prefersReducedMotion || target <= 0) {
            el.textContent = target.toLocaleString('id-ID') + suffix;
            return;
        }

        const duration = 1400;
        const startTime = performance.now();

        function step(now) {
            const progress = Math.min((now - startTime) / duration, 1);
            const eased = 1 - Math.pow(1 - progress, 3);
            const current = Math.floor(eased * target);
            el.textContent = current.toLocaleString('id-ID') + suffix;

            if (progress < 1) {
                requestAnimationFrame(step);
            } else {
                el.textContent = target.toLocaleString('id-ID') + suffix;
            }
        }

        requestAnimationFrame(step);
    }

    function initStatCounters() {
        const counters = document.querySelectorAll('[data-counter]');
        if (!counters.length) {
            return;
        }

        if (prefersReducedMotion || !('IntersectionObserver' in window)) {
            counters.forEach((el) => animateCounter(el));
            return;
        }

        const observer = new IntersectionObserver(
            (entries, obs) => {
                entries.forEach((entry) => {
                    if (entry.isIntersecting) {
                        animateCounter(entry.target);
                        obs.unobserve(entry.target);
                    }
                });
            },
            { threshold: 0.35 }
        );

        counters.forEach((el) => observer.observe(el));
    }

    function initWhatsAppForms() {
        const registrationForm = document.getElementById('p2RegistrationForm');
        if (registrationForm) {
            registrationForm.addEventListener('submit', (event) => {
                event.preventDefault();
                clearFormAlert(registrationForm);

                const nama = (registrationForm.querySelector('#regNama')?.value || '').trim();
                const whatsapp = (registrationForm.querySelector('#regWhatsapp')?.value || '').trim();
                const kategori = (registrationForm.querySelector('#regKategori')?.value || '').trim();
                const jadwal = (registrationForm.querySelector('#regJadwal')?.value || '').trim();
                const pesan = (registrationForm.querySelector('#regPesan')?.value || '').trim();

                if (!nama || !whatsapp || !kategori || !jadwal) {
                    showFormAlert(registrationForm, 'Mohon lengkapi nama lengkap, nomor WhatsApp, kategori layanan, dan preferensi jadwal terlebih dahulu.', 'warning');
                    return;
                }

                if (!isValidPhone(whatsapp)) {
                    showFormAlert(registrationForm, 'Nomor WhatsApp belum sesuai. Gunakan angka yang valid (minimal 9 digit, contoh: 081234567890).', 'warning');
                    return;
                }

                const lines = [
                    'Halo Admin P2JAPSI, saya ingin mendaftar layanan konsultasi.',
                    '',
                    'Nama Lengkap: ' + nama,
                    'Nomor WhatsApp: ' + whatsapp,
                    'Kategori Layanan: ' + kategori,
                    'Preferensi Jadwal: ' + jadwal,
                    'Kebutuhan Singkat: ' + (pesan !== '' ? pesan : 'Mohon informasi jadwal yang tersedia.')
                ];

                openWhatsAppWithMessage(lines.join('\n'));
                showFormAlert(registrationForm, 'Pesan pendaftaran telah disusun dan diarahkan ke WhatsApp resmi P2JAPSI (081901122321).', 'success');
            });
        }

        const contactForm = document.getElementById('p2ContactForm');
        if (contactForm) {
            contactForm.addEventListener('submit', (event) => {
                event.preventDefault();
                clearFormAlert(contactForm);

                const nama = (contactForm.querySelector('#contactNama')?.value || '').trim();
                const email = (contactForm.querySelector('#contactEmail')?.value || '').trim();
                const telepon = (contactForm.querySelector('#contactTelepon')?.value || '').trim();
                const subjek = (contactForm.querySelector('#contactSubjek')?.value || '').trim();
                const pesan = (contactForm.querySelector('#contactPesan')?.value || '').trim();

                if (!nama || !telepon || !subjek || !pesan) {
                    showFormAlert(contactForm, 'Mohon lengkapi nama, nomor telepon, subjek, dan isi pesan sebelum mengirim.', 'warning');
                    return;
                }

                if (!isValidPhone(telepon)) {
                    showFormAlert(contactForm, 'Nomor telepon belum valid. Pastikan berisi minimal 9 digit angka.', 'warning');
                    return;
                }

                if (email !== '' && !/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(email)) {
                    showFormAlert(contactForm, 'Format alamat email belum valid.', 'warning');
                    return;
                }

                const lines = [
                    'Halo P2JAPSI, saya menghubungi melalui formulir Kontak Kami.',
                    '',
                    'Nama: ' + nama,
                    'Nomor Telepon/WA: ' + telepon,
                    'Email: ' + (email !== '' ? email : '-'),
                    'Subjek: ' + subjek,
                    'Pesan: ' + pesan
                ];

                openWhatsAppWithMessage(lines.join('\n'));
                showFormAlert(contactForm, 'Pesan Anda telah disiapkan dan diteruskan ke WhatsApp resmi P2JAPSI (081901122321).', 'success');
            });
        }
    }

    function isValidPhone(phone) {
        const digits = phone.replace(/\D/g, '');
        return digits.length >= 9 && digits.length <= 16;
    }

    function openWhatsAppWithMessage(message) {
        const url = 'https://wa.me/' + WA_NUMBER + '?text=' + encodeURIComponent(message);
        window.open(url, '_blank', 'noopener,noreferrer');
    }

    function clearFormAlert(form) {
        const alertBox = form.querySelector('[data-form-alert]');
        if (alertBox) {
            alertBox.className = 'd-none';
            alertBox.textContent = '';
        }
    }

    function showFormAlert(form, text, type) {
        const alertBox = form.querySelector('[data-form-alert]');
        if (!alertBox) {
            return;
        }
        const cls = type === 'success' ? 'alert alert-success mt-3 mb-0' : 'alert alert-warning mt-3 mb-0';
        alertBox.className = cls;
        alertBox.textContent = text;
    }

    function initArticleExplorer() {
        const explorer = document.getElementById('p2ArticleExplorer');
        if (!explorer) {
            return;
        }

        const searchInput = document.getElementById('p2ArticleSearch');
        const categoryBtns = explorer.querySelectorAll('[data-category-filter]');
        const cards = Array.from(explorer.querySelectorAll('[data-article-card]'));
        const emptyState = document.getElementById('p2ArticleEmpty');
        const countLabel = document.getElementById('p2ArticleCount');
        const paginationEl = document.getElementById('p2ArticlePagination');
        const resetBtn = document.getElementById('p2ArticleReset');

        const perPage = 6;
        let currentCategory = 'Semua';
        let currentQuery = '';
        let currentPage = 1;

        function getFilteredCards() {
            return cards.filter((card) => {
                const cat = card.getAttribute('data-category') || '';
                const title = (card.getAttribute('data-title') || '').toLowerCase();
                const summary = (card.getAttribute('data-summary') || '').toLowerCase();
                const matchCat = currentCategory === 'Semua' || cat === currentCategory;
                const matchQuery =
                    currentQuery === '' ||
                    title.includes(currentQuery) ||
                    summary.includes(currentQuery) ||
                    cat.toLowerCase().includes(currentQuery);

                return matchCat && matchQuery;
            });
        }

        function renderPagination(totalItems) {
            if (!paginationEl) {
                return;
            }
            const totalPages = Math.ceil(totalItems / perPage);
            paginationEl.innerHTML = '';

            if (totalPages <= 1) {
                return;
            }

            const createBtn = (label, page, disabled, active) => {
                const li = document.createElement('li');
                li.className = 'page-item' + (disabled ? ' disabled' : '') + (active ? ' active' : '');
                const btn = document.createElement('button');
                btn.type = 'button';
                btn.className = 'page-link';
                btn.textContent = label;
                if (!disabled) {
                    btn.addEventListener('click', () => {
                        currentPage = page;
                        render();
                        explorer.scrollIntoView({ behavior: prefersReducedMotion ? 'auto' : 'smooth', block: 'start' });
                    });
                }
                li.appendChild(btn);
                return li;
            };

            paginationEl.appendChild(createBtn('Sebelumnya', currentPage - 1, currentPage === 1, false));
            for (let i = 1; i <= totalPages; i++) {
                paginationEl.appendChild(createBtn(String(i), i, false, i === currentPage));
            }
            paginationEl.appendChild(createBtn('Berikutnya', currentPage + 1, currentPage === totalPages, false));
        }

        function render() {
            const filtered = getFilteredCards();
            const total = filtered.length;
            const totalPages = Math.max(1, Math.ceil(total / perPage));
            if (currentPage > totalPages) {
                currentPage = 1;
            }

            const startIdx = (currentPage - 1) * perPage;
            const endIdx = startIdx + perPage;

            cards.forEach((card) => card.classList.add('d-none'));
            filtered.slice(startIdx, endIdx).forEach((card) => card.classList.remove('d-none'));

            if (emptyState) {
                emptyState.classList.toggle('d-none', total > 0);
            }

            if (countLabel) {
                countLabel.textContent = 'Menampilkan ' + total + ' artikel edukasi';
            }

            renderPagination(total);
        }

        categoryBtns.forEach((btn) => {
            btn.addEventListener('click', () => {
                categoryBtns.forEach((b) => b.classList.remove('is-active'));
                btn.classList.add('is-active');
                currentCategory = btn.getAttribute('data-category-filter') || 'Semua';
                currentPage = 1;
                render();
            });
        });

        if (searchInput) {
            searchInput.addEventListener('input', () => {
                currentQuery = searchInput.value.trim().toLowerCase();
                currentPage = 1;
                render();
            });
        }

        if (resetBtn) {
            resetBtn.addEventListener('click', () => {
                currentCategory = 'Semua';
                currentQuery = '';
                currentPage = 1;
                if (searchInput) {
                    searchInput.value = '';
                }
                categoryBtns.forEach((b) => {
                    b.classList.toggle('is-active', b.getAttribute('data-category-filter') === 'Semua');
                });
                render();
            });
        }

        render();
    }

    function initTeamCarousel() {
        const track = document.querySelector('[data-team-carousel]');
        if (!track) {
            return;
        }

        const prevBtn = document.querySelector('[data-team-prev]');
        const nextBtn = document.querySelector('[data-team-next]');

        const updateButtons = () => {
            if (!prevBtn || !nextBtn) {
                return;
            }
            const maxScroll = Math.max(0, track.scrollWidth - track.clientWidth);
            prevBtn.disabled = track.scrollLeft <= 4;
            nextBtn.disabled = track.scrollLeft >= maxScroll - 4;
        };

        const getStepWidth = () => {
            const slide = track.querySelector('.p2-team-slide');
            if (!slide) {
                return 360;
            }
            const styles = window.getComputedStyle(track);
            const gap = parseFloat(styles.columnGap || styles.gap || '24') || 24;
            return slide.getBoundingClientRect().width + gap;
        };

        if (prevBtn) {
            prevBtn.addEventListener('click', () => {
                track.scrollBy({
                    left: -getStepWidth(),
                    behavior: prefersReducedMotion ? 'auto' : 'smooth'
                });
            });
        }

        if (nextBtn) {
            nextBtn.addEventListener('click', () => {
                track.scrollBy({
                    left: getStepWidth(),
                    behavior: prefersReducedMotion ? 'auto' : 'smooth'
                });
            });
        }

        let isDown = false;
        let startX = 0;
        let scrollStart = 0;
        let moved = false;

        track.addEventListener('mousedown', (event) => {
            if (event.button !== 0) {
                return;
            }
            isDown = true;
            moved = false;
            startX = event.pageX;
            scrollStart = track.scrollLeft;
            track.classList.add('is-dragging');
        });

        window.addEventListener('mousemove', (event) => {
            if (!isDown) {
                return;
            }
            const delta = event.pageX - startX;
            if (Math.abs(delta) > 5) {
                moved = true;
            }
            track.scrollLeft = scrollStart - delta;
        });

        const stopDragging = () => {
            if (!isDown) {
                return;
            }
            isDown = false;
            track.classList.remove('is-dragging');
        };

        window.addEventListener('mouseup', stopDragging);
        track.addEventListener('mouseleave', stopDragging);
        track.addEventListener('click', (event) => {
            if (moved) {
                event.preventDefault();
                moved = false;
            }
        });

        track.addEventListener('scroll', updateButtons, { passive: true });
        window.addEventListener('resize', updateButtons);
        updateButtons();
    }

    document.addEventListener('DOMContentLoaded', () => {
        initLucideIcons();
        initNavbarBehavior();
        initDesktopDropdown();
        initMobileDrawer();
        initRevealAnimations();
        initStatCounters();
        initWhatsAppForms();
        initArticleExplorer();
        initTeamCarousel();
    });
})();
