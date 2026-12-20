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
            const wasOpen = dropdown.classList.contains('is-open');
            dropdown.classList.toggle('is-open', open);
            if (trigger) {
                trigger.setAttribute('aria-expanded', open ? 'true' : 'false');
            }
            if (open && !wasOpen && !prefersReducedMotion && typeof window.gsap !== 'undefined') {
                const items = dropdown.querySelectorAll('.p2-dropdown-item, .p2-dropdown-footer');
                if (items.length) {
                    window.gsap.killTweensOf(items);
                    window.gsap.fromTo(
                        items,
                        { opacity: 0, y: 8 },
                        { opacity: 1, y: 0, duration: 0.26, stagger: 0.03, ease: 'power2.out', clearProps: 'transform,opacity' }
                    );
                }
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
            const wasOpen = drawer.classList.contains('is-open');
            drawer.classList.toggle('is-open', open);
            toggleBtn.setAttribute('aria-expanded', open ? 'true' : 'false');
            const openIcon = toggleBtn.querySelector('[data-icon-open]');
            const closeIcon = toggleBtn.querySelector('[data-icon-close]');
            if (openIcon && closeIcon) {
                openIcon.classList.toggle('d-none', open);
                closeIcon.classList.toggle('d-none', !open);
            }
            if (open && !wasOpen && !prefersReducedMotion && typeof window.gsap !== 'undefined') {
                const links = drawer.querySelectorAll(':scope > .p2-mobile-link, :scope > .pt-2');
                if (links.length) {
                    window.gsap.killTweensOf(links);
                    window.gsap.fromTo(
                        links,
                        { opacity: 0, x: -10 },
                        { opacity: 1, x: 0, duration: 0.26, stagger: 0.028, ease: 'power2.out', clearProps: 'transform,opacity' }
                    );
                }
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
                if (!isOpen && !prefersReducedMotion && typeof window.gsap !== 'undefined') {
                    const subLinks = subMenu.querySelectorAll('.p2-mobile-sublink');
                    if (subLinks.length) {
                        window.gsap.killTweensOf(subLinks);
                        window.gsap.fromTo(
                            subLinks,
                            { opacity: 0, x: -6 },
                            { opacity: 1, x: 0, duration: 0.24, stagger: 0.024, ease: 'power2.out', clearProps: 'transform,opacity' }
                        );
                    }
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

    function shakeInvalidFields(fields) {
        const validFields = fields.filter(Boolean);
        if (!validFields.length) {
            return;
        }
        validFields.forEach((field) => {
            field.classList.add('is-invalid');
            const clearInvalid = () => field.classList.remove('is-invalid');
            field.addEventListener('input', clearInvalid, { once: true });
            field.addEventListener('change', clearInvalid, { once: true });
        });
        validFields[0].focus();
        if (!prefersReducedMotion && typeof window.gsap !== 'undefined') {
            window.gsap.fromTo(
                validFields,
                { x: 0 },
                {
                    keyframes: [
                        { x: -5, duration: 0.06 },
                        { x: 5, duration: 0.06 },
                        { x: -3, duration: 0.06 },
                        { x: 3, duration: 0.06 },
                        { x: 0, duration: 0.06 }
                    ],
                    ease: 'power2.inOut',
                    clearProps: 'transform'
                }
            );
        }
    }

    function initWhatsAppForms() {
        const registrationForm = document.getElementById('p2RegistrationForm');
        if (registrationForm) {
            registrationForm.addEventListener('submit', (event) => {
                event.preventDefault();
                clearFormAlert(registrationForm);

                const namaEl = registrationForm.querySelector('#regNama');
                const whatsappEl = registrationForm.querySelector('#regWhatsapp');
                const kategoriEl = registrationForm.querySelector('#regKategori');
                const jadwalEl = registrationForm.querySelector('#regJadwal');
                const pesanEl = registrationForm.querySelector('#regPesan');

                const nama = (namaEl?.value || '').trim();
                const whatsapp = (whatsappEl?.value || '').trim();
                const kategori = (kategoriEl?.value || '').trim();
                const jadwal = (jadwalEl?.value || '').trim();
                const pesan = (pesanEl?.value || '').trim();

                const missing = [];
                if (!nama) missing.push(namaEl);
                if (!whatsapp) missing.push(whatsappEl);
                if (!kategori) missing.push(kategoriEl);
                if (!jadwal) missing.push(jadwalEl);

                if (missing.length) {
                    shakeInvalidFields(missing);
                    showFormAlert(registrationForm, 'Mohon lengkapi nama lengkap, nomor WhatsApp, kategori layanan, dan preferensi jadwal terlebih dahulu.', 'warning');
                    return;
                }

                if (!isValidPhone(whatsapp)) {
                    shakeInvalidFields([whatsappEl]);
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

                const namaEl = contactForm.querySelector('#contactNama');
                const emailEl = contactForm.querySelector('#contactEmail');
                const teleponEl = contactForm.querySelector('#contactTelepon');
                const subjekEl = contactForm.querySelector('#contactSubjek');
                const pesanEl = contactForm.querySelector('#contactPesan');

                const nama = (namaEl?.value || '').trim();
                const email = (emailEl?.value || '').trim();
                const telepon = (teleponEl?.value || '').trim();
                const subjek = (subjekEl?.value || '').trim();
                const pesan = (pesanEl?.value || '').trim();

                const missing = [];
                if (!nama) missing.push(namaEl);
                if (!telepon) missing.push(teleponEl);
                if (!subjek) missing.push(subjekEl);
                if (!pesan) missing.push(pesanEl);

                if (missing.length) {
                    shakeInvalidFields(missing);
                    showFormAlert(contactForm, 'Mohon lengkapi nama, nomor telepon, subjek, dan isi pesan sebelum mengirim.', 'warning');
                    return;
                }

                if (!isValidPhone(telepon)) {
                    shakeInvalidFields([teleponEl]);
                    showFormAlert(contactForm, 'Nomor telepon belum valid. Pastikan berisi minimal 9 digit angka.', 'warning');
                    return;
                }

                if (email !== '' && !/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(email)) {
                    shakeInvalidFields([emailEl]);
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
        if (!prefersReducedMotion && typeof window.gsap !== 'undefined') {
            window.gsap.fromTo(
                alertBox,
                { opacity: 0, y: 8, scale: 0.98 },
                { opacity: 1, y: 0, scale: 1, duration: 0.32, ease: 'power2.out', clearProps: 'transform,opacity' }
            );
        }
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
        let hasRenderedOnce = false;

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
            const visibleCards = filtered.slice(startIdx, endIdx);

            const canAnimateFlip = hasRenderedOnce && !prefersReducedMotion && typeof window.gsap !== 'undefined' && typeof window.Flip !== 'undefined';
            const state = canAnimateFlip ? window.Flip.getState(cards) : null;

            cards.forEach((card) => card.classList.add('d-none'));
            visibleCards.forEach((card) => card.classList.remove('d-none'));

            if (canAnimateFlip && state) {
                window.Flip.from(state, {
                    duration: 0.38,
                    ease: 'power2.out',
                    stagger: 0.03,
                    absolute: false,
                    onEnter: (els) => window.gsap.fromTo(
                        els,
                        { opacity: 0, y: 14, scale: 0.97 },
                        { opacity: 1, y: 0, scale: 1, duration: 0.34, stagger: 0.035, ease: 'power2.out', clearProps: 'transform,opacity' }
                    )
                });
            } else if (hasRenderedOnce && !prefersReducedMotion && typeof window.gsap !== 'undefined' && visibleCards.length) {
                window.gsap.fromTo(
                    visibleCards,
                    { opacity: 0, y: 14, scale: 0.98 },
                    { opacity: 1, y: 0, scale: 1, duration: 0.34, stagger: 0.035, ease: 'power2.out', clearProps: 'transform,opacity' }
                );
            }

            if (emptyState) {
                emptyState.classList.toggle('d-none', total > 0);
                if (total === 0 && hasRenderedOnce && !prefersReducedMotion && typeof window.gsap !== 'undefined') {
                    window.gsap.fromTo(emptyState, { opacity: 0, y: 10 }, { opacity: 1, y: 0, duration: 0.28, ease: 'power2.out', clearProps: 'transform,opacity' });
                }
            }

            if (countLabel) {
                countLabel.textContent = 'Menampilkan ' + total + ' artikel edukasi';
            }

            renderPagination(total);
            hasRenderedOnce = true;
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

    function isAlreadyInOrAboveViewport(el) {
        if (!el) {
            return false;
        }
        const rect = el.getBoundingClientRect();
        return rect.top < window.innerHeight * 0.96;
    }

    function initGsapScrollProgress() {
        const bar = document.querySelector('[data-scroll-progress]');
        if (!bar) {
            return;
        }
        window.gsap.to(bar, {
            scaleX: 1,
            ease: 'none',
            scrollTrigger: {
                trigger: document.documentElement,
                start: 'top top',
                end: 'bottom bottom',
                scrub: true
            }
        });
    }

    function initGsapHeroExperience() {
        const hero = document.querySelector('.p2-hero, .p2-page-hero');
        if (!hero || window.scrollY > 80) {
            return;
        }

        const gsap = window.gsap;
        const heroTargets = hero.querySelectorAll('.p2-pill-tag, h1, .p2-lead, .p2-hero-meta-strip, .p2-hero-circle-cta, .btn-p2-warm, .btn-p2-primary');
        if (!heroTargets.length) {
            return;
        }

        gsap.fromTo(
            heroTargets,
            { y: 12, opacity: 0 },
            {
                y: 0,
                opacity: 1,
                duration: 0.45,
                stagger: 0.04,
                ease: 'power2.out',
                clearProps: 'transform,opacity'
            }
        );
    }

    function initGsapStatCounters() {
        const gsap = window.gsap;
        const ScrollTrigger = window.ScrollTrigger;
        const statsBar = document.querySelector('.p2-stats-bar');
        const counters = document.querySelectorAll('[data-counter]');

        if (!counters.length) {
            return;
        }

        const runCounters = () => {
            counters.forEach((el) => {
                const target = parseInt(el.getAttribute('data-counter') || '0', 10);
                const suffix = el.getAttribute('data-suffix') || '';
                const state = { val: 0 };

                gsap.to(state, {
                    val: target,
                    duration: 1.0,
                    ease: 'power2.out',
                    onUpdate: () => {
                        el.textContent = Math.floor(state.val).toLocaleString('id-ID') + suffix;
                    },
                    onComplete: () => {
                        el.textContent = target.toLocaleString('id-ID') + suffix;
                    }
                });
            });
        };

        if (statsBar && !isAlreadyInOrAboveViewport(statsBar)) {
            ScrollTrigger.create({
                trigger: statsBar,
                start: 'top 92%',
                once: true,
                onEnter: runCounters
            });
        } else {
            runCounters();
        }
    }

    function initGsapSimpleReveals() {
        const gsap = window.gsap;
        const ScrollTrigger = window.ScrollTrigger;

        const candidates = Array.from(
            document.querySelectorAll('.reveal-up, .reveal-fade, .p2-cta-banner, .p2-founder-spotlight')
        ).filter((el) => {
            if (el.closest('.p2-hero, .p2-page-hero')) {
                return false;
            }
            if (el.closest('[data-article-card], [data-psikolog-card]')) {
                return false;
            }
            return !isAlreadyInOrAboveViewport(el);
        });

        if (!candidates.length) {
            return;
        }

        gsap.set(candidates, { opacity: 0, y: 14 });
        ScrollTrigger.batch(candidates, {
            start: 'top 92%',
            once: true,
            onEnter: (elements) => {
                gsap.to(elements, {
                    opacity: 1,
                    y: 0,
                    duration: 0.45,
                    stagger: 0.04,
                    ease: 'power2.out',
                    clearProps: 'transform,opacity'
                });
            }
        });
    }

    function initPsikologFilter() {
        const buttons = document.querySelectorAll('[data-psikolog-filter]');
        const cards = Array.from(document.querySelectorAll('[data-psikolog-card]'));
        const countEl = document.getElementById('p2PsikologCount');

        if (!buttons.length || !cards.length) {
            return;
        }

        buttons.forEach((btn) => {
            btn.addEventListener('click', () => {
                const selected = btn.getAttribute('data-psikolog-filter');
                buttons.forEach((b) => b.classList.remove('is-active'));
                btn.classList.add('is-active');

                let visible = 0;
                const shown = [];
                cards.forEach((card) => {
                    const categoriesAttr = card.getAttribute('data-categories') || card.getAttribute('data-category') || '';
                    const cardCategories = categoriesAttr.split('|').map((item) => item.trim());
                    const match = selected === 'Semua' || cardCategories.includes(selected);
                    card.classList.toggle('d-none', !match);
                    if (match) {
                        visible += 1;
                        shown.push(card);
                    }
                });

                if (countEl) {
                    countEl.textContent = `Menampilkan ${visible} tim profesional P2JAPSI`;
                }

                if (window.gsap && !prefersReducedMotion && shown.length) {
                    window.gsap.fromTo(
                        shown,
                        { opacity: 0, y: 10 },
                        {
                            opacity: 1,
                            y: 0,
                            duration: 0.28,
                            stagger: 0.03,
                            ease: 'power2.out',
                            clearProps: 'transform,opacity'
                        }
                    );
                }
            });
        });
    }

    function initGsapMarquee() {
        const gsap = window.gsap;

        document.querySelectorAll('[data-marquee]').forEach((marquee) => {
            const track = marquee.querySelector('[data-marquee-track]');
            if (!track) {
                return;
            }

            const duration = parseFloat(marquee.getAttribute('data-marquee-duration') || '28') || 28;
            const loop = gsap.to(track, {
                xPercent: -50,
                duration,
                ease: 'none',
                repeat: -1
            });

            if ('IntersectionObserver' in window) {
                const observer = new IntersectionObserver(
                    (entries) => {
                        entries.forEach((entry) => {
                            if (entry.isIntersecting) {
                                loop.play();
                            } else {
                                loop.pause();
                            }
                        });
                    },
                    { rootMargin: '80px 0px' }
                );
                observer.observe(marquee);
            }

            marquee.addEventListener('mouseenter', () => {
                gsap.to(loop, { timeScale: 0.25, duration: 0.3, overwrite: true });
            });
            marquee.addEventListener('mouseleave', () => {
                gsap.to(loop, { timeScale: 1, duration: 0.35, overwrite: true });
            });
        });
    }

    function initGsapSlidingNavPill() {
        const gsap = window.gsap;
        const menu = document.querySelector('.p2-nav-menu');
        if (!menu) {
            return;
        }

        const links = Array.from(menu.querySelectorAll(':scope > li > .p2-nav-link'));
        if (!links.length) {
            return;
        }

        let pill = menu.querySelector('.p2-nav-pill');
        if (!pill) {
            pill = document.createElement('span');
            pill.className = 'p2-nav-pill';
            pill.setAttribute('aria-hidden', 'true');
            menu.prepend(pill);
        }

        const activeLink = links.find((link) => link.classList.contains('is-active')) || null;

        const movePillTo = (target, immediate = false) => {
            if (!target || window.innerWidth < 1200) {
                gsap.to(pill, { opacity: 0, duration: immediate ? 0 : 0.18 });
                return;
            }
            const menuRect = menu.getBoundingClientRect();
            const linkRect = target.getBoundingClientRect();
            const x = linkRect.left - menuRect.left;
            const width = linkRect.width;

            if (immediate) {
                gsap.set(pill, { x, width, opacity: 1 });
            } else {
                gsap.to(pill, {
                    x,
                    width,
                    opacity: 1,
                    duration: 0.28,
                    ease: 'power2.out',
                    overwrite: true
                });
            }
        };

        menu.classList.add('has-sliding-pill');
        if (activeLink) {
            movePillTo(activeLink, true);
        }

        links.forEach((link) => {
            link.addEventListener('mouseenter', () => movePillTo(link));
            link.addEventListener('focus', () => movePillTo(link));
        });

        menu.addEventListener('mouseleave', () => {
            if (activeLink) {
                movePillTo(activeLink);
            } else {
                gsap.to(pill, { opacity: 0, duration: 0.2, overwrite: true });
            }
        });

        window.addEventListener('resize', () => {
            if (activeLink) {
                movePillTo(activeLink, true);
            }
        });
    }

    function initGsapExperience() {
        if (typeof window.gsap === 'undefined' || typeof window.ScrollTrigger === 'undefined') {
            initRevealAnimations();
            initStatCounters();
            return false;
        }

        const gsap = window.gsap;
        const ScrollTrigger = window.ScrollTrigger;

        document.documentElement.classList.add('gsap-active');
        gsap.registerPlugin(ScrollTrigger);
        gsap.config({ force3D: true });
        gsap.ticker.lagSmoothing(500, 33);
        ScrollTrigger.config({ ignoreMobileResize: true });

        initGsapScrollProgress();
        initGsapSlidingNavPill();
        initGsapHeroExperience();
        initGsapMarquee();
        initGsapStatCounters();
        initGsapSimpleReveals();
        initGsapFaqAccordion();
        initGsapMagneticButtons();
        initGsapBackToTopRing();
        initGsapSoftImageReveals();

        return true;
    }

    function initGsapFaqAccordion() {
        if (prefersReducedMotion || typeof window.gsap === 'undefined') {
            return;
        }
        const collapses = document.querySelectorAll('.p2-accordion .accordion-collapse');
        if (!collapses.length) {
            return;
        }

        collapses.forEach((collapseEl) => {
            collapseEl.addEventListener('show.bs.collapse', () => {
                const body = collapseEl.querySelector('.accordion-body');
                if (!body) {
                    return;
                }
                window.gsap.killTweensOf(body);
                window.gsap.fromTo(
                    body,
                    { opacity: 0, y: 8 },
                    { opacity: 1, y: 0, duration: 0.34, delay: 0.05, ease: 'power2.out', clearProps: 'transform,opacity' }
                );
            });
        });
    }

    function initGsapMagneticButtons() {
        if (prefersReducedMotion || typeof window.gsap === 'undefined') {
            return;
        }
        if (!window.matchMedia('(hover: hover) and (pointer: fine)').matches) {
            return;
        }

        const buttons = document.querySelectorAll('.btn-p2-primary, .btn-p2-warm, .btn-p2-green, .btn-p2-wa, .p2-nav-cta');
        buttons.forEach((btn) => {
            const xTo = window.gsap.quickTo(btn, 'x', { duration: 0.28, ease: 'power2.out' });
            const yTo = window.gsap.quickTo(btn, 'y', { duration: 0.28, ease: 'power2.out' });

            btn.addEventListener('pointermove', (event) => {
                const rect = btn.getBoundingClientRect();
                const relX = (event.clientX - rect.left) / rect.width - 0.5;
                const relY = (event.clientY - rect.top) / rect.height - 0.5;
                xTo(relX * 6);
                yTo(relY * 5);
            });

            btn.addEventListener('pointerleave', () => {
                window.gsap.to(btn, {
                    x: 0,
                    y: 0,
                    duration: 0.45,
                    ease: 'elastic.out(1, 0.5)',
                    clearProps: 'transform'
                });
            });
        });
    }

    function initGsapBackToTopRing() {
        const backToTop = document.getElementById('p2BackToTop');
        const ringCircle = backToTop ? backToTop.querySelector('.p2-btt-ring-progress') : null;
        if (!backToTop || !ringCircle) {
            return;
        }

        const radius = parseFloat(ringCircle.getAttribute('r') || '20');
        const circumference = 2 * Math.PI * radius;
        ringCircle.style.strokeDasharray = `${circumference}`;
        ringCircle.style.strokeDashoffset = `${circumference}`;

        if (typeof window.gsap !== 'undefined' && typeof window.ScrollTrigger !== 'undefined') {
            window.gsap.to(ringCircle, {
                strokeDashoffset: 0,
                ease: 'none',
                scrollTrigger: {
                    trigger: document.documentElement,
                    start: 'top top',
                    end: 'bottom bottom',
                    scrub: prefersReducedMotion ? false : 0.15
                }
            });
        }
    }

    function initGsapSoftImageReveals() {
        if (prefersReducedMotion || typeof window.gsap === 'undefined' || typeof window.ScrollTrigger === 'undefined') {
            return;
        }

        const images = document.querySelectorAll('.p2-hero-photo-frame img, .p2-media-thumb img, .p2-team-photo img, .p2-article-thumb img');
        images.forEach((img) => {
            if (isAlreadyInOrAboveViewport(img)) {
                return;
            }
            window.gsap.fromTo(
                img,
                { scale: 1.05, opacity: 0.88 },
                {
                    scale: 1,
                    opacity: 1,
                    duration: 0.82,
                    ease: 'power2.out',
                    clearProps: 'transform,opacity',
                    scrollTrigger: {
                        trigger: img,
                        start: 'top 90%',
                        once: true
                    }
                }
            );
        });
    }

    function initCopyToClipboard() {
        const triggers = document.querySelectorAll('[data-copy-text]');
        if (!triggers.length) {
            return;
        }

        let toastEl = document.getElementById('p2CopyToast');
        if (!toastEl) {
            toastEl = document.createElement('div');
            toastEl.id = 'p2CopyToast';
            toastEl.className = 'p2-copy-toast';
            toastEl.setAttribute('role', 'status');
            toastEl.setAttribute('aria-live', 'polite');
            document.body.appendChild(toastEl);
        }

        let hideTimer = null;

        const showToast = (message) => {
            toastEl.textContent = message;
            toastEl.classList.add('is-visible');
            if (!prefersReducedMotion && typeof window.gsap !== 'undefined') {
                window.gsap.killTweensOf(toastEl);
                window.gsap.fromTo(
                    toastEl,
                    { opacity: 0, y: 14, scale: 0.94 },
                    { opacity: 1, y: 0, scale: 1, duration: 0.34, ease: 'back.out(1.6)' }
                );
            }
            clearTimeout(hideTimer);
            hideTimer = setTimeout(() => {
                if (!prefersReducedMotion && typeof window.gsap !== 'undefined') {
                    window.gsap.to(toastEl, {
                        opacity: 0,
                        y: 10,
                        scale: 0.96,
                        duration: 0.24,
                        ease: 'power2.in',
                        onComplete: () => toastEl.classList.remove('is-visible')
                    });
                } else {
                    toastEl.classList.remove('is-visible');
                }
            }, 2400);
        };

        const copyValue = async (text) => {
            if (navigator.clipboard && window.isSecureContext) {
                await navigator.clipboard.writeText(text);
                return true;
            }
            const helper = document.createElement('textarea');
            helper.value = text;
            helper.setAttribute('readonly', '');
            helper.style.position = 'fixed';
            helper.style.opacity = '0';
            document.body.appendChild(helper);
            helper.select();
            const ok = document.execCommand('copy');
            helper.remove();
            return ok;
        };

        triggers.forEach((btn) => {
            btn.addEventListener('click', async () => {
                const value = btn.getAttribute('data-copy-text') || '';
                const label = btn.getAttribute('data-copy-label') || 'Teks';
                if (!value) {
                    return;
                }
                try {
                    await copyValue(value);
                    btn.classList.add('is-copied');
                    if (!prefersReducedMotion && typeof window.gsap !== 'undefined') {
                        window.gsap.fromTo(
                            btn,
                            { scale: 0.92 },
                            { scale: 1, duration: 0.36, ease: 'back.out(2.2)', clearProps: 'transform' }
                        );
                    }
                    showToast(`${label} berhasil disalin`);
                    setTimeout(() => btn.classList.remove('is-copied'), 1600);
                } catch (_err) {
                    showToast(`Gagal menyalin ${label.toLowerCase()}`);
                }
            });
        });
    }

    function initFloatingWhatsApp() {
        const waBtn = document.getElementById('p2FloatingWa');
        if (!waBtn) {
            return;
        }

        const COLLAPSED_MS = 5000;
        const EXPANDED_MS = 3000;
        const BLOP_MS = 640;

        let cycleTimer = null;
        let blopTimer = null;
        let isHovered = false;
        let isExpanded = false;

        const triggerBlop = (cls) => {
            waBtn.classList.remove('is-blop-expand', 'is-blop-collapse');
            void waBtn.offsetWidth;
            waBtn.classList.add(cls);
            clearTimeout(blopTimer);
            blopTimer = setTimeout(() => {
                waBtn.classList.remove('is-blop-expand', 'is-blop-collapse');
            }, BLOP_MS);
        };

        const setExpanded = (expand) => {
            if (isExpanded === expand) {
                return;
            }
            isExpanded = expand;
            waBtn.classList.toggle('is-expanded', expand);
            triggerBlop(expand ? 'is-blop-expand' : 'is-blop-collapse');
        };

        const scheduleNext = (delay, nextExpand) => {
            clearTimeout(cycleTimer);
            cycleTimer = setTimeout(() => {
                if (isHovered && !nextExpand) {
                    scheduleNext(EXPANDED_MS, false);
                    return;
                }
                setExpanded(nextExpand);
                scheduleNext(nextExpand ? EXPANDED_MS : COLLAPSED_MS, !nextExpand);
            }, delay);
        };

        waBtn.addEventListener('mouseenter', () => {
            isHovered = true;
            clearTimeout(cycleTimer);
            setExpanded(true);
        });

        waBtn.addEventListener('mouseleave', () => {
            isHovered = false;
            setExpanded(false);
            scheduleNext(COLLAPSED_MS, true);
        });

        waBtn.addEventListener('focus', () => {
            isHovered = true;
            clearTimeout(cycleTimer);
            setExpanded(true);
        });

        waBtn.addEventListener('blur', () => {
            isHovered = false;
            setExpanded(false);
            scheduleNext(COLLAPSED_MS, true);
        });

        scheduleNext(COLLAPSED_MS, true);
    }

    function initIntroVideoPlayers() {
        const players = document.querySelectorAll('[data-intro-video-player]');
        if (!players.length) {
            return;
        }

        players.forEach((player) => {
            if (player.dataset.introVideoBound === '1') {
                return;
            }
            const video = player.querySelector('video');
            const trigger = player.querySelector('[data-intro-video-trigger]');
            if (!video || !trigger) {
                return;
            }

            player.dataset.introVideoBound = '1';

            trigger.addEventListener('click', () => {
                player.classList.add('is-playing');
                const playPromise = video.play();
                if (playPromise && typeof playPromise.catch === 'function') {
                    playPromise.catch(() => {
                        video.focus();
                    });
                }
            });

            video.addEventListener('play', () => {
                player.classList.add('is-playing');
            });

            video.addEventListener('ended', () => {
                player.classList.remove('is-playing');
                video.currentTime = 0;
            });
        });
    }

    function initButtonRipples() {
        const selector = '.btn-p2-primary, .btn-p2-warm, .btn-p2-outline, .btn-p2-green, .btn-p2-wa, .p2-nav-cta, .p2-filter-btn';
        document.addEventListener('pointerdown', (event) => {
            const target = event.target.closest(selector);
            if (!target) {
                return;
            }
            const rect = target.getBoundingClientRect();
            const size = Math.max(rect.width, rect.height);
            const ripple = document.createElement('span');
            ripple.className = 'p2-ripple';
            ripple.style.width = `${size}px`;
            ripple.style.height = `${size}px`;
            ripple.style.left = `${event.clientX - rect.left - size / 2}px`;
            ripple.style.top = `${event.clientY - rect.top - size / 2}px`;
            target.appendChild(ripple);
            setTimeout(() => ripple.remove(), 580);
        });
    }

    document.addEventListener('DOMContentLoaded', () => {
        initLucideIcons();
        initNavbarBehavior();
        initDesktopDropdown();
        initMobileDrawer();
        initWhatsAppForms();
        initArticleExplorer();
        initPsikologFilter();
        initTeamCarousel();
        initFloatingWhatsApp();
        initIntroVideoPlayers();
        initButtonRipples();
        initCopyToClipboard();
        initGsapExperience();
    });
})();
