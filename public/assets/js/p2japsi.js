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

    function hasAlreadyPassedViewport(el) {
        if (!el) {
            return false;
        }
        return el.getBoundingClientRect().bottom <= 24;
    }

    function markEntering() {
        return [];
    }

    function clearEntering() {
    }

    function initGsapScrollProgress() {
        const bar = document.querySelector('[data-scroll-progress]');
        if (!bar) {
            return;
        }
        window.gsap.to(bar, {
            scaleX: 1,
            ease: 'none',
            force3D: true,
            scrollTrigger: {
                trigger: document.documentElement,
                start: 'top top',
                end: 'bottom bottom',
                scrub: 0.15,
                invalidateOnRefresh: true
            }
        });
    }

    function initGsapHeroExperience() {
        const hero = document.querySelector('.p2-hero, .p2-page-hero');
        if (!hero) {
            return;
        }

        const gsap = window.gsap;
        // If user reloaded mid-page past the hero, avoid blinking hidden elements off-screen
        if (window.scrollY < 160) {
            const heroTargets = hero.querySelectorAll('.p2-pill-tag, h1, .p2-lead, .p2-hero-meta-strip, .p2-hero-circle-cta, .btn-p2-warm, .btn-p2-primary');
            if (heroTargets.length) {
                const tracked = markEntering(heroTargets);
                gsap.fromTo(
                    heroTargets,
                    { y: 18, opacity: 0 },
                    {
                        y: 0,
                        opacity: 1,
                        duration: 0.65,
                        stagger: 0.055,
                        ease: 'power3.out',
                        force3D: true,
                        clearProps: 'transform,opacity',
                        onComplete: () => clearEntering(tracked)
                    }
                );
            }

            const swooshPath = hero.querySelector('.p2-hero-swoosh path');
            if (swooshPath && typeof swooshPath.getTotalLength === 'function') {
                const length = swooshPath.getTotalLength();
                gsap.set(swooshPath, { strokeDasharray: length, strokeDashoffset: length });
                gsap.to(swooshPath, {
                    strokeDashoffset: 0,
                    duration: 0.85,
                    delay: 0.25,
                    ease: 'power2.out'
                });
            }
        }

        const visualPanel = hero.querySelector('.p2-hero-visual-panel .p2-hero-visual-img');
        if (visualPanel) {
            gsap.fromTo(
                visualPanel,
                { yPercent: -3 },
                {
                    yPercent: 5,
                    ease: 'none',
                    force3D: true,
                    scrollTrigger: {
                        trigger: hero,
                        start: 'top top',
                        end: 'bottom top',
                        scrub: 0.35,
                        invalidateOnRefresh: true
                    }
                }
            );
        }

        const heroOrbit = hero.querySelector('.p2-hero-orbit');
        if (heroOrbit) {
            gsap.to(heroOrbit, {
                rotation: 5,
                y: 18,
                ease: 'none',
                force3D: true,
                scrollTrigger: {
                    trigger: hero,
                    start: 'top top',
                    end: 'bottom top',
                    scrub: 0.4,
                    invalidateOnRefresh: true
                }
            });
        }

        const glassDock = hero.querySelector('.p2-hero-bottom-dock');
        if (glassDock) {
            gsap.to(glassDock, {
                y: -14,
                ease: 'none',
                force3D: true,
                scrollTrigger: {
                    trigger: hero,
                    start: 'top top',
                    end: 'bottom top',
                    scrub: 0.35,
                    invalidateOnRefresh: true
                }
            });
        }

        const auraBlue = hero.querySelector('.p2-aura-orb--blue');
        const auraGreen = hero.querySelector('.p2-aura-orb--green');
        const auraTweens = [];
        if (auraBlue) {
            auraTweens.push(gsap.to(auraBlue, {
                x: 24,
                y: 18,
                scale: 1.06,
                duration: 7,
                repeat: -1,
                yoyo: true,
                ease: 'sine.inOut'
            }));
        }
        if (auraGreen) {
            auraTweens.push(gsap.to(auraGreen, {
                x: -22,
                y: -16,
                scale: 1.08,
                duration: 8.5,
                repeat: -1,
                yoyo: true,
                ease: 'sine.inOut'
            }));
        }
        if (auraTweens.length) {
            window.ScrollTrigger.create({
                trigger: hero,
                start: 'top bottom',
                end: 'bottom top',
                onEnter: () => auraTweens.forEach((t) => t.play()),
                onEnterBack: () => auraTweens.forEach((t) => t.play()),
                onLeave: () => auraTweens.forEach((t) => t.pause()),
                onLeaveBack: () => auraTweens.forEach((t) => t.pause())
            });
        }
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
                    duration: 1.45,
                    ease: 'power3.out',
                    onUpdate: () => {
                        el.textContent = Math.floor(state.val).toLocaleString('id-ID') + suffix;
                    },
                    onComplete: () => {
                        el.textContent = target.toLocaleString('id-ID') + suffix;
                    }
                });
            });

            if (statsBar) {
                const icons = statsBar.querySelectorAll('.p2-stat-icon');
                if (icons.length) {
                    const tracked = markEntering(icons);
                    gsap.fromTo(
                        icons,
                        { scale: 0.65, rotation: -8, opacity: 0 },
                        {
                            scale: 1,
                            rotation: 0,
                            opacity: 1,
                            duration: 0.65,
                            stagger: 0.1,
                            ease: 'back.out(1.7)',
                            force3D: true,
                            clearProps: 'transform,opacity',
                            onComplete: () => clearEntering(tracked)
                        }
                    );
                }
            }
        };

        if (statsBar && !hasAlreadyPassedViewport(statsBar)) {
            ScrollTrigger.create({
                trigger: statsBar,
                start: 'top 90%',
                once: true,
                onEnter: runCounters
            });
        } else {
            runCounters();
        }
    }

    function initGsapHeadlinesAndCtas() {
        const gsap = window.gsap;

        document.querySelectorAll('.p2-cta-banner').forEach((banner) => {
            if (hasAlreadyPassedViewport(banner)) {
                return;
            }
            gsap.fromTo(
                banner,
                { scale: 0.96, y: 22, opacity: 0 },
                {
                    scale: 1,
                    y: 0,
                    opacity: 1,
                    duration: 0.78,
                    ease: 'power3.out',
                    force3D: true,
                    clearProps: 'transform,opacity',
                    onStart: () => markEntering(banner),
                    onComplete: () => clearEntering([banner]),
                    scrollTrigger: {
                        trigger: banner,
                        start: 'top 90%',
                        once: true
                    }
                }
            );
        });
    }

    function initGsapFounderAndPortraits() {
        const gsap = window.gsap;

        const founder = document.querySelector('.p2-founder-spotlight');
        if (founder && !hasAlreadyPassedViewport(founder)) {
            const tl = gsap.timeline({
                scrollTrigger: {
                    trigger: founder,
                    start: 'top 88%',
                    once: true
                },
                onStart: () => markEntering(founder),
                onComplete: () => clearEntering([founder])
            });

            tl.fromTo(
                founder,
                { scale: 0.97, y: 20, opacity: 0 },
                {
                    scale: 1,
                    y: 0,
                    opacity: 1,
                    duration: 0.72,
                    ease: 'power3.out',
                    force3D: true,
                    clearProps: 'transform,opacity'
                }
            );

            const cutout = founder.querySelector('.p2-portrait-cutout');
            if (cutout) {
                tl.fromTo(
                    cutout,
                    { y: 26, opacity: 0 },
                    {
                        y: 0,
                        opacity: 1,
                        duration: 0.72,
                        ease: 'power3.out',
                        force3D: true,
                        clearProps: 'transform,opacity'
                    },
                    '-=0.5'
                );
            }

            const details = founder.querySelectorAll('.col-md-7 > *');
            if (details.length) {
                tl.fromTo(
                    details,
                    { y: 14, opacity: 0 },
                    {
                        y: 0,
                        opacity: 1,
                        duration: 0.52,
                        stagger: 0.055,
                        ease: 'power2.out',
                        force3D: true,
                        clearProps: 'transform,opacity'
                    },
                    '-=0.55'
                );
            }
        }

        // Pure GPU translate3d depth on transparent portrait cutouts (no scale resampling overhead)
        document.querySelectorAll('.p2-portrait-frame--photo').forEach((frame) => {
            const cutout = frame.querySelector('.p2-portrait-cutout');
            if (!cutout) {
                return;
            }
            gsap.fromTo(
                cutout,
                { y: 9 },
                {
                    y: -7,
                    ease: 'none',
                    force3D: true,
                    scrollTrigger: {
                        trigger: frame,
                        start: 'top bottom',
                        end: 'bottom top',
                        scrub: 0.35,
                        invalidateOnRefresh: true
                    }
                }
            );
        });

        const carousel = document.querySelector('[data-team-carousel]');
        if (carousel && !hasAlreadyPassedViewport(carousel)) {
            const slides = carousel.querySelectorAll('.p2-team-slide');
            if (slides.length) {
                gsap.fromTo(
                    slides,
                    { x: 26, opacity: 0 },
                    {
                        x: 0,
                        opacity: 1,
                        duration: 0.65,
                        stagger: 0.075,
                        ease: 'power3.out',
                        force3D: true,
                        clearProps: 'transform,opacity',
                        onStart: () => markEntering(slides),
                        onComplete: () => clearEntering(slides),
                        scrollTrigger: {
                            trigger: carousel,
                            start: 'top 88%',
                            once: true
                        }
                    }
                );
            }
        }
    }

    function initGsapTimelines() {
        const gsap = window.gsap;

        document.querySelectorAll('[data-timeline-stack]').forEach((stack) => {
            const line = stack.querySelector('[data-timeline-line]');
            const steps = stack.querySelectorAll('.p2-timeline-step');

            if (line) {
                gsap.to(line, {
                    scaleY: 1,
                    ease: 'none',
                    force3D: true,
                    scrollTrigger: {
                        trigger: stack,
                        start: 'top 80%',
                        end: 'bottom 68%',
                        scrub: 0.25,
                        invalidateOnRefresh: true
                    }
                });
            }

            if (steps.length && !hasAlreadyPassedViewport(stack)) {
                gsap.fromTo(
                    steps,
                    { x: -18, opacity: 0 },
                    {
                        x: 0,
                        opacity: 1,
                        duration: 0.64,
                        stagger: 0.11,
                        ease: 'power3.out',
                        force3D: true,
                        clearProps: 'transform,opacity',
                        onStart: () => markEntering(steps),
                        onComplete: () => clearEntering(steps),
                        scrollTrigger: {
                            trigger: stack,
                            start: 'top 88%',
                            once: true
                        }
                    }
                );

                const badges = stack.querySelectorAll('.p2-step-badge');
                if (badges.length) {
                    gsap.fromTo(
                        badges,
                        { scale: 0.55, rotation: -10 },
                        {
                            scale: 1,
                            rotation: 0,
                            duration: 0.6,
                            stagger: 0.11,
                            ease: 'back.out(1.75)',
                            force3D: true,
                            clearProps: 'transform',
                            onStart: () => markEntering(badges),
                            onComplete: () => clearEntering(badges),
                            scrollTrigger: {
                                trigger: stack,
                                start: 'top 88%',
                                once: true
                            }
                        }
                    );
                }
            }
        });
    }

    function initGsapCardWavesAndFallbackReveals() {
        const gsap = window.gsap;
        const ScrollTrigger = window.ScrollTrigger;

        const batchCards = Array.from(document.querySelectorAll('.p2-section .p2-card, .p2-section .p2-media-card')).filter(
            (card) =>
                !card.classList.contains('p2-founder-spotlight') &&
                !card.classList.contains('p2-timeline-step') &&
                !card.closest('.p2-team-slide') &&
                !card.closest('[data-article-card]') &&
                !card.closest('[data-psikolog-card]') &&
                !hasAlreadyPassedViewport(card)
        );

        if (batchCards.length) {
            gsap.set(batchCards, { opacity: 0, y: 22, scale: 0.98 });
            ScrollTrigger.batch(batchCards, {
                start: 'top 90%',
                once: true,
                onEnter: (elements) => {
                    gsap.to(elements, {
                        opacity: 1,
                        y: 0,
                        scale: 1,
                        duration: 0.56,
                        stagger: 0.055,
                        ease: 'power3.out',
                        force3D: true,
                        clearProps: 'transform,opacity'
                    });

                    elements.forEach((el, idx) => {
                        const icon = el.querySelector('.p2-icon-box, .p2-step-badge');
                        if (icon) {
                            const trackedIcon = markEntering(icon);
                            gsap.fromTo(
                                icon,
                                { scale: 0.72 },
                                {
                                    scale: 1,
                                    duration: 0.5,
                                    delay: idx * 0.06,
                                    ease: 'back.out(1.65)',
                                    force3D: true,
                                    clearProps: 'transform',
                                    onComplete: () => clearEntering(trackedIcon)
                                }
                            );
                        }
                    });
                }
            });
        }

        // Dynamic Filter/Pagination card grids (always remain safely visible when toggled)
        const dynamicGridCards = document.querySelectorAll('[data-article-card], [data-psikolog-card]');
        if (dynamicGridCards.length) {
            const visibleInitial = Array.from(dynamicGridCards).filter(
                (c) => !c.classList.contains('d-none') && !hasAlreadyPassedViewport(c)
            );
            if (visibleInitial.length) {
                gsap.fromTo(
                    visibleInitial,
                    { y: 18, opacity: 0 },
                    {
                        y: 0,
                        opacity: 1,
                        duration: 0.56,
                        stagger: 0.06,
                        ease: 'power3.out',
                        force3D: true,
                        clearProps: 'transform,opacity',
                        onStart: () => markEntering(visibleInitial),
                        onComplete: () => clearEntering(visibleInitial),
                        scrollTrigger: {
                            trigger: visibleInitial[0].parentElement,
                            start: 'top 88%',
                            once: true
                        }
                    }
                );
            }

            const animateFilteredVisible = () => {
                requestAnimationFrame(() => {
                    const shown = Array.from(document.querySelectorAll('[data-article-card], [data-psikolog-card]')).filter(
                        (c) => !c.classList.contains('d-none')
                    );
                    if (shown.length) {
                        const tracked = markEntering(shown);
                        gsap.fromTo(
                            shown,
                            { opacity: 0.35, y: 12 },
                            {
                                opacity: 1,
                                y: 0,
                                duration: 0.38,
                                stagger: 0.045,
                                ease: 'power2.out',
                                force3D: true,
                                clearProps: 'transform,opacity',
                                onComplete: () => clearEntering(tracked)
                            }
                        );
                    }
                    ScrollTrigger.refresh();
                });
            };

            document.querySelectorAll('[data-category-filter], #p2ArticleReset').forEach((btn) => {
                btn.addEventListener('click', animateFilteredVisible);
            });
            const pagination = document.getElementById('p2ArticlePagination');
            if (pagination) {
                pagination.addEventListener('click', animateFilteredVisible);
            }
        }

        // Catch-all for any remaining standalone .reveal-up / .reveal-fade not covered above
        const handledSet = new Set(batchCards);
        const remainingReveals = Array.from(document.querySelectorAll('.reveal-up, .reveal-fade')).filter(
            (el) =>
                !el.closest('.p2-hero, .p2-page-hero') &&
                !el.classList.contains('p2-founder-spotlight') &&
                !el.classList.contains('p2-team-slide') &&
                !el.closest('[data-article-card]') &&
                !el.closest('[data-psikolog-card]') &&
                !handledSet.has(el) &&
                !hasAlreadyPassedViewport(el)
        );

        remainingReveals.forEach((el) => {
            if (el.querySelector('.p2-card, .p2-media-card, .p2-cta-banner')) {
                return;
            }
            gsap.fromTo(
                el,
                { y: el.classList.contains('reveal-up') ? 18 : 0, opacity: 0 },
                {
                    y: 0,
                    opacity: 1,
                    duration: 0.62,
                    ease: 'power3.out',
                    force3D: true,
                    clearProps: 'transform,opacity',
                    onStart: () => markEntering(el),
                    onComplete: () => clearEntering([el]),
                    scrollTrigger: {
                        trigger: el,
                        start: 'top 90%',
                        once: true
                    }
                }
            );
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

                const useFlip = Boolean(window.gsap && window.Flip);
                const state = useFlip ? window.Flip.getState(cards) : null;

                let visible = 0;
                cards.forEach((card) => {
                    const match = selected === 'Semua' || card.getAttribute('data-category') === selected;
                    card.classList.toggle('d-none', !match);
                    if (match) {
                        visible += 1;
                    }
                });

                if (countEl) {
                    countEl.textContent = `Menampilkan ${visible} psikolog resmi P2JAPSI`;
                }

                if (useFlip && state) {
                    window.Flip.from(state, {
                        duration: 0.45,
                        stagger: 0.035,
                        ease: 'power3.out',
                        nested: true,
                        onEnter: (elements) => window.gsap.fromTo(
                            elements,
                            { opacity: 0, scale: 0.94, y: 12 },
                            {
                                opacity: 1,
                                scale: 1,
                                y: 0,
                                duration: 0.38,
                                ease: 'power2.out',
                                clearProps: 'transform,opacity'
                            }
                        ),
                        onComplete: () => {
                            if (window.ScrollTrigger) {
                                window.ScrollTrigger.refresh();
                            }
                        }
                    });
                } else if (window.ScrollTrigger) {
                    window.ScrollTrigger.refresh();
                }
            });
        });
    }

    function initGsapMarquee() {
        const gsap = window.gsap;
        const ScrollTrigger = window.ScrollTrigger;

        document.querySelectorAll('[data-marquee]').forEach((marquee) => {
            const track = marquee.querySelector('[data-marquee-track]');
            if (!track) {
                return;
            }

            const loop = gsap.to(track, {
                xPercent: -50,
                duration: 28,
                ease: 'none',
                repeat: -1
            });

            let isMarqueeVisible = true;
            ScrollTrigger.create({
                trigger: marquee,
                start: 'top bottom',
                end: 'bottom top',
                onEnter: () => {
                    isMarqueeVisible = true;
                    loop.play();
                },
                onEnterBack: () => {
                    isMarqueeVisible = true;
                    loop.play();
                },
                onLeave: () => {
                    isMarqueeVisible = false;
                    loop.pause();
                },
                onLeaveBack: () => {
                    isMarqueeVisible = false;
                    loop.pause();
                }
            });

            ScrollTrigger.create({
                trigger: document.documentElement,
                start: 'top top',
                end: 'bottom bottom',
                onUpdate: (self) => {
                    if (!isMarqueeVisible) {
                        return;
                    }
                    const velocity = self.getVelocity();
                    const boost = Math.min(2.6, Math.abs(velocity) / 480);
                    const targetScale = 1 + boost;
                    gsap.to(loop, {
                        timeScale: targetScale,
                        duration: 0.25,
                        overwrite: true,
                        onComplete: () => {
                            gsap.to(loop, {
                                timeScale: 1,
                                duration: 0.7,
                                ease: 'power2.out'
                            });
                        }
                    });
                }
            });

            marquee.addEventListener('mouseenter', () => {
                gsap.to(loop, { timeScale: 0.25, duration: 0.35, overwrite: true });
            });
            marquee.addEventListener('mouseleave', () => {
                gsap.to(loop, { timeScale: 1, duration: 0.45, overwrite: true });
            });
        });
    }

    function initGsapPinnedSplit() {
        const gsap = window.gsap;
        const ScrollTrigger = window.ScrollTrigger;
        const containers = document.querySelectorAll('[data-pin-container]');

        if (!containers.length) {
            return;
        }

        const mm = gsap.matchMedia();
        mm.add('(min-width: 992px)', () => {
            const triggers = [];
            containers.forEach((container) => {
                const content = container.querySelector('[data-pin-content]');
                if (!content || container.offsetHeight <= content.offsetHeight + 48) {
                    return;
                }

                const st = ScrollTrigger.create({
                    trigger: container,
                    start: 'top 108px',
                    end: () => '+=' + Math.max(0, container.offsetHeight - content.offsetHeight),
                    pin: content,
                    pinSpacing: false,
                    invalidateOnRefresh: true
                });
                triggers.push(st);
            });

            return () => {
                triggers.forEach((st) => st.kill());
            };
        });
    }

    function wrapWordsInElement(el) {
        const walker = document.createTreeWalker(el, NodeFilter.SHOW_TEXT, null);
        const textNodes = [];
        let node = walker.nextNode();
        while (node) {
            if (node.nodeValue && node.nodeValue.trim().length > 0) {
                textNodes.push(node);
            }
            node = walker.nextNode();
        }

        textNodes.forEach((textNode) => {
            const parts = textNode.nodeValue.split(/(\s+)/);
            const fragment = document.createDocumentFragment();
            parts.forEach((part) => {
                if (!part) {
                    return;
                }
                if (/^\s+$/.test(part)) {
                    fragment.appendChild(document.createTextNode(part));
                } else {
                    const span = document.createElement('span');
                    span.className = 'p2-word';
                    span.textContent = part;
                    fragment.appendChild(span);
                }
            });
            textNode.parentNode.replaceChild(fragment, textNode);
        });
    }

    function initGsapWordHighlights() {
        const gsap = window.gsap;
        document.querySelectorAll('[data-word-highlight]').forEach((el) => {
            if (!el.querySelector('.p2-word')) {
                wrapWordsInElement(el);
            }
            const words = el.querySelectorAll('.p2-word');
            if (!words.length || hasAlreadyPassedViewport(el)) {
                return;
            }

            gsap.to(words, {
                opacity: 1,
                stagger: 0.05,
                ease: 'none',
                scrollTrigger: {
                    trigger: el,
                    start: 'top 86%',
                    end: 'top 46%',
                    scrub: 0.25,
                    invalidateOnRefresh: true
                }
            });
        });
    }

    function initGsapWaveDividers() {
        const gsap = window.gsap;
        document.querySelectorAll('[data-wave-divider] svg').forEach((svg) => {
            gsap.fromTo(
                svg,
                { xPercent: -1.8 },
                {
                    xPercent: 1.8,
                    ease: 'none',
                    force3D: true,
                    scrollTrigger: {
                        trigger: svg.parentElement,
                        start: 'top bottom',
                        end: 'bottom top',
                        scrub: 0.4,
                        invalidateOnRefresh: true
                    }
                }
            );
        });
    }

    function initGsapMagneticButtons() {
        if (!window.matchMedia('(hover: hover) and (pointer: fine)').matches) {
            return;
        }
        const gsap = window.gsap;
        const targets = document.querySelectorAll('.btn-p2-primary, .btn-p2-warm, .p2-hero-circle-cta');

        targets.forEach((el) => {
            const strength = el.classList.contains('p2-hero-circle-cta') ? 0.28 : 0.18;
            const maxOffset = el.classList.contains('p2-hero-circle-cta') ? 11 : 6;
            const xTo = gsap.quickTo(el, 'x', { duration: 0.35, ease: 'power3.out' });
            const yTo = gsap.quickTo(el, 'y', { duration: 0.35, ease: 'power3.out' });

            el.addEventListener('mousemove', (event) => {
                const rect = el.getBoundingClientRect();
                const relX = event.clientX - rect.left - rect.width / 2;
                const relY = event.clientY - rect.top - rect.height / 2;
                const moveX = Math.max(-maxOffset, Math.min(maxOffset, relX * strength));
                const moveY = Math.max(-maxOffset, Math.min(maxOffset, relY * strength));
                xTo(moveX);
                yTo(moveY);
            });

            el.addEventListener('mouseleave', () => {
                gsap.to(el, {
                    x: 0,
                    y: 0,
                    duration: 0.65,
                    ease: 'elastic.out(1, 0.45)',
                    clearProps: 'transform'
                });
            });
        });
    }

    function initGsapCardTilt() {
        if (!window.matchMedia('(hover: hover) and (pointer: fine)').matches) {
            return;
        }
        const gsap = window.gsap;
        const cards = document.querySelectorAll('.p2-card--hover, .p2-media-card');

        cards.forEach((card) => {
            if (!card.querySelector('.p2-card-sheen')) {
                const sheen = document.createElement('span');
                sheen.className = 'p2-card-sheen';
                sheen.setAttribute('aria-hidden', 'true');
                if (getComputedStyle(card).position === 'static') {
                    card.style.position = 'relative';
                }
                card.appendChild(sheen);
            }

            gsap.set(card, { transformPerspective: 900, transformOrigin: 'center center' });
            const rxTo = gsap.quickTo(card, 'rotationX', { duration: 0.35, ease: 'power2.out' });
            const ryTo = gsap.quickTo(card, 'rotationY', { duration: 0.35, ease: 'power2.out' });

            card.addEventListener('mousemove', (event) => {
                const rect = card.getBoundingClientRect();
                const px = (event.clientX - rect.left) / rect.width;
                const py = (event.clientY - rect.top) / rect.height;
                const tiltX = (0.5 - py) * 5.2;
                const tiltY = (px - 0.5) * 5.2;

                card.classList.add('is-tilting');
                card.style.setProperty('--sheen-x', `${(px * 100).toFixed(1)}%`);
                card.style.setProperty('--sheen-y', `${(py * 100).toFixed(1)}%`);

                rxTo(tiltX);
                ryTo(tiltY);
            });

            card.addEventListener('mouseleave', () => {
                card.classList.remove('is-tilting');
                gsap.to(card, {
                    rotationX: 0,
                    rotationY: 0,
                    duration: 0.55,
                    ease: 'power3.out',
                    clearProps: 'transform'
                });
            });
        });
    }

    function initGsapSvgDrawings() {
        const gsap = window.gsap;
        const orbitPaths = document.querySelectorAll('.p2-hero-left-orbit circle, .p2-hero-orbit circle, .p2-hero-orbit path');

        orbitPaths.forEach((shape, index) => {
            if (typeof shape.getTotalLength !== 'function') {
                return;
            }
            const len = shape.getTotalLength();
            if (!len || !Number.isFinite(len)) {
                return;
            }
            gsap.set(shape, { strokeDasharray: len, strokeDashoffset: len });
            gsap.to(shape, {
                strokeDashoffset: 0,
                duration: 1.35 + index * 0.15,
                delay: 0.15 + index * 0.08,
                ease: 'power2.out'
            });
        });
    }

    function initGsapTeamParallax() {
        const gsap = window.gsap;
        const carousel = document.querySelector('[data-team-carousel]');
        if (!carousel) {
            return;
        }
        const cutouts = carousel.querySelectorAll('.p2-team-slide .p2-portrait-cutout');
        if (!cutouts.length) {
            return;
        }
        gsap.fromTo(
            cutouts,
            { x: -10 },
            {
                x: 10,
                ease: 'none',
                force3D: true,
                scrollTrigger: {
                    trigger: carousel,
                    start: 'top bottom',
                    end: 'bottom top',
                    scrub: 0.45,
                    invalidateOnRefresh: true
                }
            }
        );
    }

    function initGsapClipReveals() {
        const gsap = window.gsap;
        const ScrollTrigger = window.ScrollTrigger;
        const images = [];

        document.querySelectorAll('.p2-portrait-frame--photo, .p2-media-thumb, .p2-article-thumb').forEach((frame) => {
            if (hasAlreadyPassedViewport(frame)) {
                return;
            }
            const img = frame.querySelector('img');
            if (!img) {
                return;
            }
            frame.classList.add('p2-clip-reveal');
            images.push(img);
        });

        if (!images.length) {
            return;
        }

        gsap.set(images, { scale: 1.07, y: 12, opacity: 0.72 });
        ScrollTrigger.batch(images, {
            start: 'top 90%',
            once: true,
            onEnter: (elements) => {
                gsap.to(elements, {
                    scale: 1,
                    y: 0,
                    opacity: 1,
                    duration: 0.78,
                    stagger: 0.06,
                    ease: 'power3.out',
                    force3D: true,
                    clearProps: 'transform,opacity'
                });
            }
        });
    }

    function splitElementWordsMasked(el) {
        if (el.dataset.splitDone === '1') {
            return [];
        }
        const walker = document.createTreeWalker(el, NodeFilter.SHOW_TEXT, null);
        const textNodes = [];
        let node = walker.nextNode();
        while (node) {
            if (node.nodeValue && node.nodeValue.trim().length > 0) {
                textNodes.push(node);
            }
            node = walker.nextNode();
        }

        const words = [];
        textNodes.forEach((textNode) => {
            const parts = textNode.nodeValue.split(/(\s+)/);
            const fragment = document.createDocumentFragment();
            parts.forEach((part) => {
                if (!part) {
                    return;
                }
                if (/^\s+$/.test(part)) {
                    fragment.appendChild(document.createTextNode(part));
                } else {
                    const mask = document.createElement('span');
                    mask.className = 'p2-split-mask';
                    const word = document.createElement('span');
                    word.className = 'p2-split-word';
                    word.textContent = part;
                    mask.appendChild(word);
                    fragment.appendChild(mask);
                    words.push(word);
                }
            });
            textNode.parentNode.replaceChild(fragment, textNode);
        });

        el.dataset.splitDone = '1';
        return words;
    }

    function initGsapSplitHeadlines() {
        const gsap = window.gsap;
        const ScrollTrigger = window.ScrollTrigger;

        // Masked word reveal on Hero H1 only (avoids excessive DOM spans below the fold)
        if (window.scrollY < 160) {
            document.querySelectorAll('.p2-hero h1, .p2-page-hero h1').forEach((heading) => {
                const words = splitElementWordsMasked(heading);
                if (!words.length) {
                    return;
                }
                gsap.fromTo(
                    words,
                    { yPercent: 112, rotateZ: 1.2 },
                    {
                        yPercent: 0,
                        rotateZ: 0,
                        duration: 0.68,
                        stagger: 0.03,
                        ease: 'power3.out',
                        force3D: true,
                        clearProps: 'transform'
                    }
                );
            });
        }

        // Batched GPU transform + opacity reveal for section titles
        const sectionTitles = Array.from(document.querySelectorAll('.p2-section-title')).filter(
            (heading) => !heading.closest('.p2-hero, .p2-page-hero') && !hasAlreadyPassedViewport(heading)
        );
        if (sectionTitles.length) {
            gsap.set(sectionTitles, { y: 18, opacity: 0 });
            ScrollTrigger.batch(sectionTitles, {
                start: 'top 90%',
                once: true,
                onEnter: (elements) => {
                    gsap.to(elements, {
                        y: 0,
                        opacity: 1,
                        duration: 0.68,
                        stagger: 0.06,
                        ease: 'power3.out',
                        force3D: true,
                        clearProps: 'transform,opacity'
                    });
                }
            });
        }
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
                gsap.to(pill, { opacity: 0, duration: immediate ? 0 : 0.2 });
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
                    duration: 0.35,
                    ease: 'power3.out',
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
                gsap.to(pill, { opacity: 0, duration: 0.25, overwrite: true });
            }
        });

        window.addEventListener('resize', () => {
            if (activeLink) {
                movePillTo(activeLink, true);
            }
        });
    }

    function initGsapCardStackDepth() {
        const gsap = window.gsap;
        const ScrollTrigger = window.ScrollTrigger;

        document.querySelectorAll('[data-timeline-stack]').forEach((stack) => {
            const steps = Array.from(stack.querySelectorAll('.p2-timeline-step'));
            if (steps.length < 2) {
                return;
            }
            steps.forEach((step, idx) => {
                if (idx === steps.length - 1) {
                    return;
                }
                ScrollTrigger.create({
                    trigger: steps[idx + 1],
                    start: 'top 62%',
                    end: 'top 30%',
                    scrub: 0.3,
                    onUpdate: (self) => {
                        const progress = self.progress;
                        gsap.set(step, {
                            scale: 1 - progress * 0.025,
                            opacity: 1 - progress * 0.14
                        });
                    }
                });
            });
        });
    }

    function initGsapPageTransitions() {
        const gsap = window.gsap;
        let veil = document.querySelector('.p2-page-veil');
        if (!veil) {
            veil = document.createElement('div');
            veil.className = 'p2-page-veil';
            veil.setAttribute('aria-hidden', 'true');
            document.body.appendChild(veil);
        }

        const resetVeil = () => {
            gsap.set(veil, { opacity: 0, pointerEvents: 'none' });
        };

        window.addEventListener('pageshow', resetVeil);

        document.addEventListener('click', (event) => {
            if (
                event.defaultPrevented ||
                event.button !== 0 ||
                event.metaKey ||
                event.ctrlKey ||
                event.shiftKey ||
                event.altKey
            ) {
                return;
            }

            const link = event.target.closest('a[href]');
            if (!link) {
                return;
            }

            const href = link.getAttribute('href') || '';
            if (
                !href ||
                href.startsWith('#') ||
                href.startsWith('mailto:') ||
                href.startsWith('tel:') ||
                href.startsWith('javascript:') ||
                link.hasAttribute('download') ||
                (link.target && link.target !== '_self')
            ) {
                return;
            }

            let targetUrl;
            try {
                targetUrl = new URL(link.href, window.location.href);
            } catch (e) {
                return;
            }

            if (targetUrl.origin !== window.location.origin) {
                return;
            }
            if (
                targetUrl.pathname === window.location.pathname &&
                targetUrl.search === window.location.search &&
                targetUrl.hash
            ) {
                return;
            }

            event.preventDefault();
            veil.style.pointerEvents = 'auto';
            gsap.to(veil, {
                opacity: 1,
                duration: 0.24,
                ease: 'power2.inOut',
                onComplete: () => {
                    window.location.href = targetUrl.href;
                }
            });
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
        if (window.Flip) {
            gsap.registerPlugin(ScrollTrigger, window.Flip);
        } else {
            gsap.registerPlugin(ScrollTrigger);
        }
        gsap.config({ force3D: true });
        gsap.ticker.lagSmoothing(500, 33);
        ScrollTrigger.config({ ignoreMobileResize: true });

        initGsapScrollProgress();
        initGsapSlidingNavPill();
        initGsapHeroExperience();
        initGsapSvgDrawings();
        initGsapSplitHeadlines();
        initGsapMarquee();
        initGsapPinnedSplit();
        initGsapWordHighlights();
        initGsapWaveDividers();
        initGsapStatCounters();
        initGsapHeadlinesAndCtas();
        initGsapFounderAndPortraits();
        initGsapTeamParallax();
        initGsapClipReveals();
        initGsapTimelines();
        initGsapCardStackDepth();
        initGsapCardWavesAndFallbackReveals();
        initGsapMagneticButtons();
        initGsapCardTilt();
        initGsapPageTransitions();

        const refreshLayout = () => {
            ScrollTrigger.sort();
            ScrollTrigger.refresh();
        };

        if (document.fonts && document.fonts.ready) {
            document.fonts.ready.then(refreshLayout);
        }
        window.addEventListener('load', refreshLayout, { once: true });

        return true;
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
        initGsapExperience();
    });
})();
