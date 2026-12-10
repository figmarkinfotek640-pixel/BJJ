/**
 * BJJ INDIA ASSOCIATES - MAIN JAVASCRIPT
 * External JS file for interactive components (e.g., mobile navigation toggle)
 * Strictly avoiding inline event handlers and scripts.
 */

document.addEventListener('DOMContentLoaded', function () {
    // Mobile navigation toggle handler
    const navToggle = document.querySelector('.bjj-nav-toggle');
    const navLinks = document.querySelector('.bjj-nav-links');
    const header = document.querySelector('.bjj-header');
    const allNavLinks = document.querySelectorAll('.bjj-nav-link');

    if (navToggle && navLinks) {
        navToggle.addEventListener('click', function () {
            const isOpen = navLinks.classList.toggle('bjj-nav-open');
            navToggle.setAttribute('aria-expanded', isOpen ? 'true' : 'false');
        });
    }

    // Smooth Anchor Navigation with Sticky Header Offset
    document.querySelectorAll('a[href*="#"]').forEach(function (link) {
        link.addEventListener('click', function (e) {
            const href = this.getAttribute('href');
            if (!href) return;
            const hashIndex = href.indexOf('#');
            if (hashIndex === -1) return;

            const path = href.substring(0, hashIndex);
            const targetId = href.substring(hashIndex);
            if (targetId === '#' || targetId.length <= 1) return;

            const currentPath = window.location.pathname.split('/').pop() || 'index.html';
            const isCurrentPage = path === '' || path === currentPath;

            if (isCurrentPage) {
                const targetElement = document.querySelector(targetId);
                if (targetElement) {
                    e.preventDefault();
                    if (navLinks) {
                        navLinks.classList.remove('bjj-nav-open');
                        if (navToggle) navToggle.setAttribute('aria-expanded', 'false');
                    }

                    const headerHeight = header ? header.offsetHeight : 70;
                    const targetTop = targetElement.getBoundingClientRect().top + window.pageYOffset - headerHeight - 12;

                    window.scrollTo({
                        top: targetTop,
                        behavior: 'smooth'
                    });

                    allNavLinks.forEach(function (nl) { nl.classList.remove('active'); });
                    if (link.classList.contains('bjj-nav-link')) {
                        link.classList.add('active');
                    }

                    if (history.pushState) {
                        history.pushState(null, null, targetId);
                    }
                }
            }
        });
    });

    // ScrollSpy: dynamically update active link based on scroll position (rAF-throttled)
    const trackedSections = document.querySelectorAll('section[id]');
    const backToTopBtn = document.querySelector('.bjj-back-to-top');
    const scrollProgressBar = document.createElement('div');
    scrollProgressBar.className = 'bjj-scroll-progress';
    scrollProgressBar.setAttribute('aria-hidden', 'true');
    document.body.prepend(scrollProgressBar);

    let cachedDocHeight = document.documentElement.scrollHeight - document.documentElement.clientHeight;
    function refreshDocHeight() {
        cachedDocHeight = document.documentElement.scrollHeight - document.documentElement.clientHeight;
    }
    window.addEventListener('resize', refreshDocHeight, { passive: true });
    window.addEventListener('load', refreshDocHeight, { passive: true });

    let scrollTicking = false;
    function handleWindowScroll() {
        const scrollTop = window.scrollY || document.documentElement.scrollTop;

        if (backToTopBtn) {
            backToTopBtn.classList.toggle('visible', scrollTop > 300);
        }

        const percent = cachedDocHeight > 0 ? Math.min(Math.max((scrollTop / cachedDocHeight) * 100, 0), 100) : 0;
        document.documentElement.style.setProperty('--bjj-scroll-percent', percent + '%');

        if (trackedSections.length > 0) {
            const scrollPos = scrollTop + 130;
            trackedSections.forEach(function (section) {
                const top = section.offsetTop;
                const height = section.offsetHeight;
                const id = section.getAttribute('id');
                if (scrollPos >= top && scrollPos < top + height) {
                    allNavLinks.forEach(function (link) {
                        const linkHref = link.getAttribute('href');
                        if (linkHref && linkHref.includes('#' + id)) {
                            link.classList.add('active');
                        } else if (linkHref && linkHref.includes('#')) {
                            link.classList.remove('active');
                        }
                    });
                }
            });
        }
        scrollTicking = false;
    }

    window.addEventListener('scroll', function () {
        if (!scrollTicking) {
            scrollTicking = true;
            requestAnimationFrame(handleWindowScroll);
        }
    }, { passive: true });
    handleWindowScroll();

    if (backToTopBtn) {
        backToTopBtn.addEventListener('click', function () {
            window.scrollTo({ top: 0, behavior: 'smooth' });
        });
    }

    // Schedule tab interactive switcher (Kickpro / Rumble style)
    const scheduleTabs = document.querySelectorAll('.bjj-schedule-tab');
    const scheduleRows = document.querySelectorAll('.bjj-schedule-row');
    scheduleTabs.forEach(function (tab) {
        tab.addEventListener('click', function () {
            scheduleTabs.forEach(function (t) { t.classList.remove('active'); });
            tab.classList.add('active');

            const filter = tab.getAttribute('data-day');
            if (!filter || filter === 'all') {
                scheduleRows.forEach(function (row) { row.classList.remove('bjj-d-none'); });
            } else {
                scheduleRows.forEach(function (row) {
                    const rowDay = row.getAttribute('data-day');
                    if (rowDay === filter) {
                        row.classList.remove('bjj-d-none');
                    } else {
                        row.classList.add('bjj-d-none');
                    }
                });
            }
        });
    });

    // Hero Banner Slider Controller (Class-driven, Zero Inline Styles)
    const slides = document.querySelectorAll('.bjj-slide');
    const dots = document.querySelectorAll('.bjj-slider-dot');
    const prevBtn = document.querySelector('.bjj-slider-prev');
    const nextBtn = document.querySelector('.bjj-slider-next');
    const sliderContainer = document.querySelector('.bjj-hero-slider');

    if (slides.length > 0) {
        let currentSlide = 0;
        let slideInterval = null;

        function goToSlide(n) {
            const nextIndex = (n + slides.length) % slides.length;
            if (nextIndex === currentSlide) return;

            const prevSlideEl = slides[currentSlide];
            const nextSlideEl = slides[nextIndex];

            if (prevSlideEl._exitTimer) {
                clearTimeout(prevSlideEl._exitTimer);
            }
            if (nextSlideEl._exitTimer) {
                clearTimeout(nextSlideEl._exitTimer);
            }

            prevSlideEl.classList.remove('active');
            prevSlideEl.classList.add('is-exiting');
            if (dots[currentSlide]) dots[currentSlide].classList.remove('active');

            prevSlideEl._exitTimer = setTimeout(function () {
                prevSlideEl.classList.remove('is-exiting');
                prevSlideEl._exitTimer = null;
            }, 900);

            currentSlide = nextIndex;

            nextSlideEl.classList.remove('is-exiting');
            nextSlideEl.classList.add('active');
            if (dots[currentSlide]) dots[currentSlide].classList.add('active');
        }

        function nextSlide() {
            goToSlide(currentSlide + 1);
        }

        function prevSlide() {
            goToSlide(currentSlide - 1);
        }

        if (nextBtn) nextBtn.addEventListener('click', nextSlide);
        if (prevBtn) prevBtn.addEventListener('click', prevSlide);

        dots.forEach(function (dot, idx) {
            dot.addEventListener('click', function () {
                const targetIdx = dot.getAttribute('data-slide') !== null ? parseInt(dot.getAttribute('data-slide'), 10) : idx;
                if (!isNaN(targetIdx)) {
                    goToSlide(targetIdx);
                }
            });
        });

        // Auto advance timer (comfortable viewing duration, pauses on hover)
        function startAutoSlide() {
            slideInterval = setInterval(nextSlide, 8500);
        }

        function stopAutoSlide() {
            if (slideInterval) clearInterval(slideInterval);
        }

        if (sliderContainer) {
            sliderContainer.addEventListener('mouseenter', stopAutoSlide);
            sliderContainer.addEventListener('mouseleave', startAutoSlide);
        }

        startAutoSlide();
    }

    // Client Feedback Slider Controller (Light Theme Section, Zero Inline Styles)
    const feedbackSlides = document.querySelectorAll('.bjj-feedback-slide');
    const feedbackDots = document.querySelectorAll('.bjj-feedback-dot');
    const feedbackPrev = document.querySelector('.bjj-feedback-prev');
    const feedbackNext = document.querySelector('.bjj-feedback-next');
    const feedbackCategory = document.getElementById('bjjFeedbackCategory');
    const feedbackCategories = [
        '✦ Adult Fundamentals',
        '✦ Women’s Self-Defense',
        '✦ Youth Program Parent',
        '✦ Competition Squad',
        '✦ Masters Division (40+)'
    ];

    if (feedbackSlides.length > 0) {
        let currentIdx = 0;
        let autoTimer = null;

        function showSlide(idx) {
            feedbackSlides.forEach(function (slide, i) {
                slide.classList.toggle('active', i === idx);
            });
            feedbackDots.forEach(function (dot, i) {
                dot.classList.toggle('active', i === idx);
            });
            if (feedbackCategory && feedbackCategories[idx]) {
                feedbackCategory.textContent = feedbackCategories[idx];
            }
            currentIdx = idx;
        }

        function nextSlide() {
            const nextIdx = (currentIdx + 1) % feedbackSlides.length;
            showSlide(nextIdx);
        }

        function prevSlide() {
            const prevIdx = (currentIdx - 1 + feedbackSlides.length) % feedbackSlides.length;
            showSlide(prevIdx);
        }

        if (feedbackNext) feedbackNext.addEventListener('click', nextSlide);
        if (feedbackPrev) feedbackPrev.addEventListener('click', prevSlide);

        feedbackDots.forEach(function (dot, idx) {
            dot.addEventListener('click', function () {
                showSlide(idx);
            });
        });

        // Auto Advance with Hover & Touch Pause
        function startFeedbackAuto() {
            autoTimer = setInterval(nextSlide, 6500);
        }

        function stopFeedbackAuto() {
            if (autoTimer) clearInterval(autoTimer);
        }

        const cardWrap = document.querySelector('.bjj-feedback-card-wrap');
        if (cardWrap) {
            cardWrap.addEventListener('mouseenter', stopFeedbackAuto);
            cardWrap.addEventListener('mouseleave', startFeedbackAuto);
            cardWrap.addEventListener('touchstart', stopFeedbackAuto, { passive: true });
            cardWrap.addEventListener('touchend', startFeedbackAuto, { passive: true });
        }

        startFeedbackAuto();
    }

    // Services Carousel Slider Controller (Responsive stops, smooth scrolling & synced dots)
    const servicesTrack = document.getElementById('bjjServicesTrack');
    const servicesPrev = document.querySelector('.bjj-services-prev');
    const servicesNext = document.querySelector('.bjj-services-next');
    const servicesDotsContainer = document.getElementById('bjjServicesDots');

    if (servicesTrack) {
        const serviceCards = Array.from(servicesTrack.querySelectorAll('.bjj-service-card'));
        let scrollStops = [];
        let serviceDotButtons = [];
        let autoPlayTimer = null;
        let isHoveredOrTouched = false;
        let programmaticTargetIdx = null;
        let programmaticTimer = null;

        function computeScrollStops() {
            if (serviceCards.length === 0) return [0];
            const firstOffset = serviceCards[0].offsetLeft;
            const maxScroll = Math.max(0, servicesTrack.scrollWidth - servicesTrack.clientWidth);
            const stops = [];

            serviceCards.forEach(function (card) {
                const pos = Math.min(Math.max(0, card.offsetLeft - firstOffset), maxScroll);
                if (stops.length === 0 || pos - stops[stops.length - 1] > 8) {
                    stops.push(pos);
                }
            });

            return stops.length > 0 ? stops : [0];
        }

        function getNearestStopIndex(scrollLeft) {
            if (scrollStops.length === 0) return 0;
            let bestIdx = 0;
            let bestDist = Infinity;

            for (let i = 0; i < scrollStops.length; i++) {
                const dist = Math.abs(scrollStops[i] - scrollLeft);
                if (dist < bestDist) {
                    bestDist = dist;
                    bestIdx = i;
                }
            }

            return bestIdx;
        }

        function setActiveDot(activeIdx) {
            serviceDotButtons.forEach(function (dot, i) {
                const isActive = i === activeIdx;
                dot.classList.toggle('active', isActive);
                if (isActive) {
                    dot.setAttribute('aria-current', 'true');
                } else {
                    dot.removeAttribute('aria-current');
                }
            });
        }

        function renderDots() {
            scrollStops = computeScrollStops();
            if (!servicesDotsContainer) return;

            if (serviceDotButtons.length !== scrollStops.length) {
                servicesDotsContainer.innerHTML = '';
                serviceDotButtons = scrollStops.map(function (_, idx) {
                    const btn = document.createElement('button');
                    btn.type = 'button';
                    btn.className = 'bjj-services-dot';
                    btn.setAttribute('data-index', String(idx));
                    btn.setAttribute('aria-label', 'Go to service slide ' + (idx + 1));
                    btn.addEventListener('click', function () {
                        goToStop(idx);
                        resetAutoPlay();
                    });
                    servicesDotsContainer.appendChild(btn);
                    return btn;
                });
            }

            const currentIdx = programmaticTargetIdx !== null
                ? Math.min(programmaticTargetIdx, scrollStops.length - 1)
                : getNearestStopIndex(servicesTrack.scrollLeft);
            setActiveDot(currentIdx);
        }

        function goToStop(idx) {
            if (scrollStops.length === 0) return;
            const targetIdx = ((idx % scrollStops.length) + scrollStops.length) % scrollStops.length;
            programmaticTargetIdx = targetIdx;

            if (programmaticTimer) {
                clearTimeout(programmaticTimer);
            }
            programmaticTimer = setTimeout(function () {
                programmaticTargetIdx = null;
                programmaticTimer = null;
            }, 650);

            setActiveDot(targetIdx);
            servicesTrack.scrollTo({ left: scrollStops[targetIdx], behavior: 'smooth' });
        }

        function scrollNext() {
            const currentIdx = programmaticTargetIdx !== null
                ? programmaticTargetIdx
                : getNearestStopIndex(servicesTrack.scrollLeft);
            goToStop(currentIdx + 1);
        }

        function scrollPrev() {
            const currentIdx = programmaticTargetIdx !== null
                ? programmaticTargetIdx
                : getNearestStopIndex(servicesTrack.scrollLeft);
            goToStop(currentIdx - 1);
        }

        if (servicesNext) {
            servicesNext.addEventListener('click', function () {
                scrollNext();
                resetAutoPlay();
            });
        }
        if (servicesPrev) {
            servicesPrev.addEventListener('click', function () {
                scrollPrev();
                resetAutoPlay();
            });
        }

        function updateActiveDotOnScroll() {
            if (programmaticTargetIdx !== null) {
                const targetPos = scrollStops[programmaticTargetIdx];
                if (targetPos !== undefined && Math.abs(servicesTrack.scrollLeft - targetPos) <= 2) {
                    programmaticTargetIdx = null;
                    if (programmaticTimer) {
                        clearTimeout(programmaticTimer);
                        programmaticTimer = null;
                    }
                } else {
                    return;
                }
            }
            setActiveDot(getNearestStopIndex(servicesTrack.scrollLeft));
        }

        let servicesScrollTicking = false;
        servicesTrack.addEventListener('scroll', function () {
            if (!servicesScrollTicking) {
                servicesScrollTicking = true;
                requestAnimationFrame(function () {
                    updateActiveDotOnScroll();
                    servicesScrollTicking = false;
                });
            }
        }, { passive: true });

        // Keep stops & indicator dot count synced on resize / load
        if ('ResizeObserver' in window) {
            const trackResizeObserver = new ResizeObserver(function () {
                renderDots();
            });
            trackResizeObserver.observe(servicesTrack);
        } else {
            window.addEventListener('resize', renderDots);
        }
        window.addEventListener('load', renderDots);

        // Auto Advance
        function startAutoPlay() {
            if (!autoPlayTimer && !isHoveredOrTouched) {
                autoPlayTimer = setInterval(scrollNext, 4500);
            }
        }

        function stopAutoPlay() {
            if (autoPlayTimer) {
                clearInterval(autoPlayTimer);
                autoPlayTimer = null;
            }
        }

        function resetAutoPlay() {
            stopAutoPlay();
            startAutoPlay();
        }

        const sliderWrap = document.querySelector('.bjj-services-slider-wrap');
        if (sliderWrap) {
            sliderWrap.addEventListener('mouseenter', function () {
                isHoveredOrTouched = true;
                stopAutoPlay();
            });
            sliderWrap.addEventListener('mouseleave', function () {
                isHoveredOrTouched = false;
                startAutoPlay();
            });
            sliderWrap.addEventListener('touchstart', function () {
                isHoveredOrTouched = true;
                stopAutoPlay();
            }, { passive: true });
            sliderWrap.addEventListener('touchend', function () {
                isHoveredOrTouched = false;
                startAutoPlay();
            }, { passive: true });
        }

        renderDots();
        startAutoPlay();
    }

    // Scroll Reveal Observer (KickPro Smooth Directional Entrance Animations)
    const revealElements = document.querySelectorAll('.bjj-reveal, .bjj-reveal-left, .bjj-reveal-right, .bjj-reveal-zoom');
    if (revealElements.length > 0) {
        if ('IntersectionObserver' in window) {
            const revealObserver = new IntersectionObserver(function (entries, observer) {
                entries.forEach(function (entry) {
                    if (entry.isIntersecting) {
                        entry.target.classList.add('bjj-revealed');
                        observer.unobserve(entry.target);
                    }
                });
            }, {
                threshold: 0.12,
                rootMargin: '0px 0px -40px 0px'
            });

            revealElements.forEach(function (el) {
                revealObserver.observe(el);
            });
        } else {
            // Fallback for older browsers
            revealElements.forEach(function (el) {
                el.classList.add('bjj-revealed');
            });
        }
    }

    // Top Scroll Depth Progress Indicator is updated in the rAF-throttled handleWindowScroll above

    // Dynamic Numeric Counter Animation (Athletic Merit Numbers)
    const counterElements = document.querySelectorAll('.bjj-about-card-stat-num, .bjj-stat-num, .bjj-champions-stat-num');
    if (counterElements.length > 0 && 'IntersectionObserver' in window) {
        const counterObserver = new IntersectionObserver(function (entries, observer) {
            entries.forEach(function (entry) {
                if (entry.isIntersecting) {
                    const el = entry.target;
                    const originalText = el.textContent.trim();
                    const match = originalText.match(/^([\d,]+)(\+?.*)$/);
                    if (match) {
                        const targetNum = parseInt(match[1].replace(/,/g, ''), 10);
                        const suffix = match[2] || '';
                        const duration = 1500;
                        const startTime = performance.now();

                        function updateCount(now) {
                            const elapsed = now - startTime;
                            const progress = Math.min(elapsed / duration, 1);
                            const easeOut = 1 - Math.pow(1 - progress, 3);
                            const current = Math.floor(easeOut * targetNum);
                            el.textContent = current.toLocaleString() + suffix;
                            if (progress < 1) {
                                requestAnimationFrame(updateCount);
                            } else {
                                el.textContent = originalText;
                            }
                        }
                        requestAnimationFrame(updateCount);
                    }
                    observer.unobserve(el);
                }
            });
        }, { threshold: 0.3 });

        counterElements.forEach(function (el) {
            counterObserver.observe(el);
        });
    }

    // Text AOS (Animate On Scroll) & Typography Choreography Engine
    function initTextAOS() {
        const autoRules = [
            { selector: '.bjj-section-tag, .bjj-service-script-tag, .bjj-home-news-script, .bjj-trainers-script-tag, .bjj-pricing-ref-tag, .bjj-cta-banner .bjj-badge', effect: 'text-wipe', delay: '0' },
            { selector: '.bjj-service-heading, .bjj-trainers-title, .bjj-pricing-ref-title, .bjj-home-news-title', effect: 'text-tracking', delay: '100' },
            { selector: '.bjj-section-title, .bjj-h2, .bjj-contact-form-title', effect: 'text-skew', delay: '100' },
            { selector: '.bjj-lead, .bjj-section-subtitle, .bjj-service-sub, .bjj-trainers-sub, .bjj-pricing-ref-sub, .bjj-cta-banner p', effect: 'fade-up', delay: '200' },
            { selector: '.bjj-home-news-heading', effect: 'text-rise', delay: '100' }
        ];

        autoRules.forEach(function (rule) {
            document.querySelectorAll(rule.selector).forEach(function (el) {
                // Skip elements inside hero/sliders/carousels/reveal-wrappers or already explicitly configured
                if (
                    el.closest('.bjj-hero') ||
                    el.closest('.bjj-slide') ||
                    el.closest('.bjj-feedback-slide') ||
                    el.closest('.bjj-services-track') ||
                    el.closest('.bjj-reveal, .bjj-reveal-left, .bjj-reveal-right, .bjj-reveal-zoom') ||
                    el.hasAttribute('data-aos') ||
                    el.classList.contains('bjj-reveal') ||
                    el.classList.contains('bjj-reveal-left') ||
                    el.classList.contains('bjj-reveal-right') ||
                    el.classList.contains('bjj-reveal-zoom')
                ) {
                    return;
                }
                el.setAttribute('data-aos', rule.effect);
                if (rule.delay && rule.delay !== '0' && !el.hasAttribute('data-aos-delay')) {
                    el.setAttribute('data-aos-delay', rule.delay);
                }
            });
        });

        const aosElements = document.querySelectorAll('[data-aos]');
        if (aosElements.length === 0) return;

        if ('IntersectionObserver' in window) {
            const aosObserver = new IntersectionObserver(function (entries, observer) {
                entries.forEach(function (entry) {
                    if (entry.isIntersecting) {
                        entry.target.classList.add('aos-animate');
                        observer.unobserve(entry.target);
                    }
                });
            }, {
                threshold: 0.06,
                rootMargin: '0px 0px -24px 0px'
            });

            aosElements.forEach(function (el) {
                const rect = el.getBoundingClientRect();
                if (rect.top < window.innerHeight * 0.96) {
                    // Double RAF ensures browser paints opacity: 0 before transitioning
                    requestAnimationFrame(function () {
                        requestAnimationFrame(function () {
                            el.classList.add('aos-animate');
                        });
                    });
                } else {
                    aosObserver.observe(el);
                }
            });
        } else {
            aosElements.forEach(function (el) {
                el.classList.add('aos-animate');
            });
        }
    }

    initTextAOS();

    // Results Page: Division Medal Archive Interactive Filter & Search
    const divisionGrid = document.getElementById('bjjDivisionGrid');
    const divisionFilterWrap = document.getElementById('bjjDivisionFilters');
    const divisionSearchInput = document.getElementById('bjjDivisionSearch');
    const divisionEmpty = document.getElementById('bjjDivisionEmpty');

    if (divisionGrid && divisionFilterWrap) {
        const filterBtns = divisionFilterWrap.querySelectorAll('.bjj-filter-btn');
        const divisionCards = divisionGrid.querySelectorAll('.bjj-division-card, .bjj-archive-row');
        let activeBeltFilter = 'all';

        function applyDivisionFilters() {
            const query = divisionSearchInput ? divisionSearchInput.value.trim().toLowerCase() : '';
            let visibleCount = 0;

            divisionCards.forEach(function (card) {
                const divType = card.getAttribute('data-division') || '';
                const textContent = card.textContent.toLowerCase();
                const matchesBelt = activeBeltFilter === 'all' || divType === activeBeltFilter;
                const matchesQuery = !query || textContent.includes(query);

                const show = matchesBelt && matchesQuery;
                card.classList.toggle('is-hidden', !show);
                if (show) {
                    card.classList.add('bjj-revealed');
                    visibleCount++;
                }
            });

            if (divisionEmpty) {
                divisionEmpty.classList.toggle('is-visible', visibleCount === 0);
            }
        }

        filterBtns.forEach(function (btn) {
            btn.addEventListener('click', function () {
                filterBtns.forEach(function (b) { b.classList.remove('active'); });
                btn.classList.add('active');
                activeBeltFilter = btn.getAttribute('data-filter') || 'all';
                applyDivisionFilters();
            });
        });

        if (divisionSearchInput) {
            divisionSearchInput.addEventListener('input', applyDivisionFilters);
        }
    }

    // Competitions Page: Filter Upcoming vs Ended Competitions
    const compFilterWrap = document.getElementById('bjjCompFilters');
    const compGroups = document.querySelectorAll('.bjj-comp-group');

    if (compFilterWrap && compGroups.length > 0) {
        const compBtns = compFilterWrap.querySelectorAll('.bjj-filter-btn');
        compBtns.forEach(function (btn) {
            btn.addEventListener('click', function () {
                compBtns.forEach(function (b) { b.classList.remove('active'); });
                btn.classList.add('active');
                const target = btn.getAttribute('data-comp-filter') || 'all';

                compGroups.forEach(function (group) {
                    const groupType = group.getAttribute('data-comp-group');
                    const show = target === 'all' || groupType === target;
                    group.classList.toggle('is-hidden', !show);
                    if (show) {
                        group.querySelectorAll('.bjj-reveal').forEach(function (el) {
                            el.classList.add('bjj-revealed');
                        });
                    }
                });
            });
        });
    }

    // Competition Detail Page: Dynamic Two-Club Head-to-Head Renderer (Upcoming & Ended)
    const compHero = document.getElementById('bjjCompHero');
    if (compHero) {
        const competitionsData = {
            'national-bjj-open-2026': {
                status: 'upcoming',
                badge: 'Upcoming Dual Meet • Registration Open',
                heroClass: 'bjj-comp-hero-national',
                titleMain: 'NATIONAL BJJ OPEN:',
                titleAccent: 'SPARTANS VS ALLIANCE',
                desc: 'Flagship 5-bout inter-club championship showdown pitting defending champions Spartans Combat Club against Alliance Jiu-Jitsu India across Gi and No-Gi divisions.',
                date: 'Dec 18 - 20, 2026',
                venue: 'Indira Gandhi Indoor Stadium, New Delhi',
                format: '5-Bout Club Dual Series (IBJJF Rules)',
                entries: 'Spartans Combat Club vs. Alliance Jiu-Jitsu',
                ctaTitle: 'BOOK VIP MATSIDE SEATS FOR SPARTANS VS ALLIANCE',
                centerHub: {
                    label: 'Upcoming Dual',
                    score: 'VS',
                    sub: '5 Head-to-Head Bouts • Best of 5 Series',
                    winnerTag: 'Winner TBD'
                },
                clubA: {
                    code: 'SCC',
                    logo: 'assets/images/clubs/club-spartans.jpg',
                    name: 'Spartans Combat Club',
                    city: 'New Delhi • Head Coach: Prof. Vikram Rao',
                    statusTag: 'Defending Champions',
                    isWinner: false,
                    stats: [
                        { val: '5', key: 'Fighters' },
                        { val: '18-4', key: 'Dual Record' },
                        { val: '#1', key: 'National Seed' }
                    ],
                    fighters: [
                        { avatar: 'assets/images/coach4.jpg', name: 'Rahul Verma', rankWeight: 'Black Belt (2nd Deg) • Absolute / -88kg', detail: 'Record: 24-3 • Armbar Specialist', outcomeTag: '24-3', won: null },
                        { avatar: 'assets/images/coach2.jpg', name: 'Prof. Vikram Rao', rankWeight: 'Black Belt (4th Deg) • Heavyweight -94kg', detail: 'Record: 31-2 • Cross Collar & Pressure', outcomeTag: '31-2', won: null },
                        { avatar: 'assets/images/coach1.jpg', name: 'Prof. Ananya Sen', rankWeight: 'Black Belt • Women Gi -64kg', detail: 'Record: 19-2 • Triangle & Guard Sweeps', outcomeTag: '19-2', won: null },
                        { avatar: 'assets/images/coach3.jpg', name: 'Karan Mehta', rankWeight: 'Brown Belt • Middleweight -82kg', detail: 'Record: 16-4 • Berimbolo & Back Takes', outcomeTag: '16-4', won: null },
                        { avatar: 'assets/images/coach4.jpg', name: 'Kabir Bedi', rankWeight: 'Purple Belt • Lightweight -76kg', detail: 'Record: 14-3 • Takedowns & Kimura', outcomeTag: '14-3', won: null }
                    ]
                },
                clubB: {
                    code: 'AJJ',
                    logo: 'assets/images/clubs/club-alliance.jpg',
                    name: 'Alliance Jiu-Jitsu India',
                    city: 'Delhi NCR • Head Coach: Prof. Arjun Kapoor',
                    statusTag: 'Top Challenger',
                    isWinner: false,
                    stats: [
                        { val: '5', key: 'Fighters' },
                        { val: '15-5', key: 'Dual Record' },
                        { val: '#2', key: 'National Seed' }
                    ],
                    fighters: [
                        { avatar: 'assets/images/coach5.jpg', name: 'Dhruv Saxena', rankWeight: 'Black Belt • Absolute / -88kg', detail: 'Record: 21-4 • Top Pressure & Half-Guard', outcomeTag: '21-4', won: null },
                        { avatar: 'assets/images/coach3.jpg', name: 'Devender Malhotra', rankWeight: 'Black Belt • Heavyweight -94kg', detail: 'Record: 18-5 • Judo Throws & Scarf Hold', outcomeTag: '18-5', won: null },
                        { avatar: 'assets/images/bjj13.jpg', name: 'Pooja Deshmukh', rankWeight: 'Black Belt • Women Gi -64kg', detail: 'Record: 17-3 • Spider Guard & Lasso', outcomeTag: '17-3', won: null },
                        { avatar: 'assets/images/coach2.jpg', name: 'Aman Sharma', rankWeight: 'Brown Belt • Middleweight -82kg', detail: 'Record: 15-4 • Leg Drags & Chokes', outcomeTag: '15-4', won: null },
                        { avatar: 'assets/images/coach5.jpg', name: 'Rohit Verma', rankWeight: 'Purple Belt • Lightweight -76kg', detail: 'Record: 13-2 • Guillotine Specialist', outcomeTag: '13-2', won: null }
                    ]
                },
                matchups: [
                    { div: 'Bout 1 • Black Belt Absolute Open', mat: 'Mat 1 • Dec 19, 18:30', f1: 'Rahul Verma', c1: 'Spartans Combat Club', img1: 'assets/images/coach4.jpg', specs1: 'Black Belt • -88kg • 24-3 (16 Subs)', f2: 'Dhruv Saxena', c2: 'Alliance Jiu-Jitsu India', img2: 'assets/images/coach5.jpg', specs2: 'Black Belt • -88kg • 21-4 (11 Subs)' },
                    { div: 'Bout 2 • Black Belt Heavyweight (-94kg)', mat: 'Mat 1 • Dec 19, 17:45', f1: 'Prof. Vikram Rao', c1: 'Spartans Combat Club', img1: 'assets/images/coach2.jpg', specs1: '4th Deg Black • -94kg • 31-2', f2: 'Devender Malhotra', c2: 'Alliance Jiu-Jitsu India', img2: 'assets/images/coach3.jpg', specs2: 'Black Belt • -94kg • 18-5' },
                    { div: "Bout 3 • Women's Gi (-64kg)", mat: 'Mat 1 • Dec 19, 17:00', f1: 'Prof. Ananya Sen', c1: 'Spartans Combat Club', img1: 'assets/images/coach1.jpg', specs1: 'Black Belt • -64kg • 19-2', f2: 'Pooja Deshmukh', c2: 'Alliance Jiu-Jitsu India', img2: 'assets/images/bjj13.jpg', specs2: 'Black Belt • -64kg • 17-3' },
                    { div: 'Bout 4 • Brown Belt Middleweight (-82kg)', mat: 'Mat 1 • Dec 19, 16:15', f1: 'Karan Mehta', c1: 'Spartans Combat Club', img1: 'assets/images/coach3.jpg', specs1: 'Brown Belt • -82kg • 16-4', f2: 'Aman Sharma', c2: 'Alliance Jiu-Jitsu India', img2: 'assets/images/coach2.jpg', specs2: 'Brown Belt • -82kg • 15-4' }
                ],
                logistics: [
                    { title: 'Dual Scoring Rules', sub: 'Each individual bout win awards 1 Dual Point (Submission adds +1 Bonus Point). Club with most points after 5 bouts wins the Trophy.' },
                    { title: 'Weigh-In Protocol', sub: 'Official team scale check at 08:00 IST with zero weight tolerance for both Spartans and Alliance rosters.' },
                    { title: 'Broadcast & Referees', sub: 'Officiated by 3 certified IBJJF black belt mat judges with live electronic point & advantage displays.' }
                ]
            },
            'south-india-open-2027': {
                status: 'upcoming',
                badge: 'Upcoming Dual Meet • Early Bird',
                heroClass: 'bjj-comp-hero-south',
                titleMain: 'SOUTH INDIA DUAL:',
                titleAccent: 'GUERILLA BJJ VS KERALA ACADEMY',
                desc: 'High-stakes southern inter-club clash between host club Guerilla BJJ South Coast and visiting Kerala Grappling Academy across 4 Gi & No-Gi championship bouts.',
                date: 'Jan 14 - 16, 2027',
                venue: 'Kanteerava Sports Center, Bangalore',
                format: '4-Bout Regional Club Dual (Double Pts)',
                entries: 'Guerilla BJJ vs. Kerala Grappling Academy',
                ctaTitle: 'RESERVE FAN ACCESS FOR GUERILLA VS KERALA',
                centerHub: {
                    label: 'Upcoming Dual',
                    score: 'VS',
                    sub: '4 Championship Bouts • Regional Cup',
                    winnerTag: 'Winner TBD'
                },
                clubA: {
                    code: 'GBJ',
                    logo: 'assets/images/clubs/club-guerilla.jpg',
                    name: 'Guerilla BJJ South Coast',
                    city: 'Bangalore • Head Coach: Siddharth Nair',
                    statusTag: 'Home Club',
                    isWinner: false,
                    stats: [
                        { val: '4', key: 'Fighters' },
                        { val: '14-3', key: 'Dual Record' },
                        { val: '#1', key: 'South Seed' }
                    ],
                    fighters: [
                        { avatar: 'assets/images/coach5.jpg', name: 'Siddharth Nair', rankWeight: 'Black Belt • Lightweight -76kg', detail: 'Record: 20-3 • Kimura & Back Control', outcomeTag: '20-3', won: null },
                        { avatar: 'assets/images/coach3.jpg', name: 'Farhan Qureshi', rankWeight: 'Brown Belt • Featherweight -70kg', detail: 'Record: 15-2 • De La Riva Sweeps', outcomeTag: '15-2', won: null },
                        { avatar: 'assets/images/coach1.jpg', name: 'Sneha Reddy', rankWeight: 'Purple Belt • Women Open', detail: 'Record: 12-3 • Closed Guard Armbar', outcomeTag: '12-3', won: null },
                        { avatar: 'assets/images/coach4.jpg', name: 'Vikram Menon', rankWeight: 'Purple Belt • Middleweight -82kg', detail: 'Record: 11-4 • Scramble & Wrestling', outcomeTag: '11-4', won: null }
                    ]
                },
                clubB: {
                    code: 'KGA',
                    logo: 'assets/images/clubs/club-kerala.jpg',
                    name: 'Kerala Grappling Academy',
                    city: 'Kochi • Head Coach: Rakesh Pillai',
                    statusTag: 'Challenger Club',
                    isWinner: false,
                    stats: [
                        { val: '4', key: 'Fighters' },
                        { val: '11-4', key: 'Dual Record' },
                        { val: '#2', key: 'South Seed' }
                    ],
                    fighters: [
                        { avatar: 'assets/images/coach2.jpg', name: 'Rakesh Pillai', rankWeight: 'Black Belt • Lightweight -76kg', detail: 'Record: 18-5 • Leg Weave Passing', outcomeTag: '18-5', won: null },
                        { avatar: 'assets/images/coach4.jpg', name: 'Nithin Varghese', rankWeight: 'Brown Belt • Featherweight -70kg', detail: 'Record: 14-4 • Darce Choke Specialist', outcomeTag: '14-4', won: null },
                        { avatar: 'assets/images/bjj13.jpg', name: 'Meera Nair', rankWeight: 'Purple Belt • Women Open', detail: 'Record: 10-2 • Triangle & Collar Drag', outcomeTag: '10-2', won: null },
                        { avatar: 'assets/images/coach5.jpg', name: 'Arun Kurian', rankWeight: 'Purple Belt • Middleweight -82kg', detail: 'Record: 12-5 • Half-Guard Sweep Game', outcomeTag: '12-5', won: null }
                    ]
                },
                matchups: [
                    { div: 'Main Event • Black Belt (-76kg)', mat: 'Mat 1 • Jan 15, 18:00', f1: 'Siddharth Nair', c1: 'Guerilla BJJ South Coast', img1: 'assets/images/coach5.jpg', specs1: 'Black Belt • -76kg • 20-3', f2: 'Rakesh Pillai', c2: 'Kerala Grappling Academy', img2: 'assets/images/coach2.jpg', specs2: 'Black Belt • -76kg • 18-5' },
                    { div: 'Co-Main • Brown Belt (-70kg)', mat: 'Mat 1 • Jan 15, 17:15', f1: 'Farhan Qureshi', c1: 'Guerilla BJJ South Coast', img1: 'assets/images/coach3.jpg', specs1: 'Brown Belt • -70kg • 15-2', f2: 'Nithin Varghese', c2: 'Kerala Grappling Academy', img2: 'assets/images/coach4.jpg', specs2: 'Brown Belt • -70kg • 14-4' },
                    { div: "Bout 3 • Women's Open Gi", mat: 'Mat 1 • Jan 15, 16:30', f1: 'Sneha Reddy', c1: 'Guerilla BJJ South Coast', img1: 'assets/images/coach1.jpg', specs1: 'Purple Belt • Open • 12-3', f2: 'Meera Nair', c2: 'Kerala Grappling Academy', img2: 'assets/images/bjj13.jpg', specs2: 'Purple Belt • Open • 10-2' },
                    { div: 'Bout 4 • Purple Belt (-82kg)', mat: 'Mat 1 • Jan 15, 15:45', f1: 'Vikram Menon', c1: 'Guerilla BJJ South Coast', img1: 'assets/images/coach4.jpg', specs1: 'Purple Belt • -82kg • 11-4', f2: 'Arun Kurian', c2: 'Kerala Grappling Academy', img2: 'assets/images/coach5.jpg', specs2: 'Purple Belt • -82kg • 12-5' }
                ],
                logistics: [
                    { title: 'Southern Tie-Breaker', sub: 'If the 4-bout card finishes 2-2, fastest cumulative submission time determines the winning Fight Club.' },
                    { title: 'Official Check-In', sub: 'Both club rosters clear medical screening and Gi check 60 minutes before Bout 4 kickoff.' },
                    { title: 'Live Mat Feed', sub: 'All 4 bouts streamed with ringside IBJJF scoring overlay for academy members.' }
                ]
            },
            'all-india-nogi-cup-2027': {
                status: 'upcoming',
                badge: 'Upcoming Dual • Sub-Only EBI',
                heroClass: 'bjj-comp-hero-nogi',
                titleMain: 'NO-GI SUB-ONLY CUP:',
                titleAccent: 'MUMBAI SUBMISSIONS VS SPARTANS',
                desc: 'No-points, submission-only dual clash in Mumbai featuring leg-lock legal EBI overtime bouts between Mumbai Submissions and Spartans Combat Club.',
                date: 'Feb 27 - Mar 01, 2027',
                venue: 'Andheri Sports Complex Arena, Mumbai',
                format: '4-Bout Submission-Only Dual (EBI OT)',
                entries: 'Mumbai Submissions vs. Spartans Combat Club',
                ctaTitle: 'FOLLOW MUMBAI SUBMISSIONS VS SPARTANS LIVE',
                centerHub: {
                    label: 'Sub-Only Dual',
                    score: 'VS',
                    sub: 'EBI Overtime Rules • Leg-Locks Legal',
                    winnerTag: 'Winner TBD'
                },
                clubA: {
                    code: 'MSC',
                    logo: 'assets/images/clubs/club-mumbai.jpg',
                    name: 'Mumbai Submissions & Combat',
                    city: 'Mumbai • Head Coach: Tariq Khan',
                    statusTag: 'Home Club',
                    isWinner: false,
                    stats: [
                        { val: '4', key: 'Fighters' },
                        { val: '13-4', key: 'No-Gi Duals' },
                        { val: '78%', key: 'Sub Rate' }
                    ],
                    fighters: [
                        { avatar: 'assets/images/coach3.jpg', name: 'Tariq Khan', rankWeight: 'Black Belt • Heavyweight -94kg', detail: 'Record: 19-4 • Inside Heel Hook & RNC', outcomeTag: '19-4', won: null },
                        { avatar: 'assets/images/bjj13.jpg', name: 'Pooja Deshmukh', rankWeight: 'Black Belt • Women -64kg No-Gi', detail: 'Record: 17-3 • Arm Triangle & Guillotine', outcomeTag: '17-3', won: null },
                        { avatar: 'assets/images/coach5.jpg', name: 'Nikhil Salvi', rankWeight: 'Brown Belt • Lightweight -76kg', detail: 'Record: 14-3 • Saddle & Ankle Locks', outcomeTag: '14-3', won: null },
                        { avatar: 'assets/images/coach2.jpg', name: 'Saurabh Sawant', rankWeight: 'Purple Belt • Featherweight -70kg', detail: 'Record: 11-2 • Snapdown Front Headlock', outcomeTag: '11-2', won: null }
                    ]
                },
                clubB: {
                    code: 'SCC',
                    logo: 'assets/images/clubs/club-spartans.jpg',
                    name: 'Spartans Combat Club',
                    city: 'New Delhi • Head Coach: Prof. Vikram Rao',
                    statusTag: 'Visiting Rivals',
                    isWinner: false,
                    stats: [
                        { val: '4', key: 'Fighters' },
                        { val: '18-4', key: 'Dual Record' },
                        { val: '82%', key: 'Sub Rate' }
                    ],
                    fighters: [
                        { avatar: 'assets/images/coach4.jpg', name: 'Rahul Verma', rankWeight: 'Black Belt • Heavy/Open No-Gi', detail: 'Record: 24-3 • Rear Naked Choke & Armbar', outcomeTag: '24-3', won: null },
                        { avatar: 'assets/images/coach1.jpg', name: 'Prof. Ananya Sen', rankWeight: 'Black Belt • Women -64kg No-Gi', detail: 'Record: 19-2 • Triangle & Kneebar', outcomeTag: '19-2', won: null },
                        { avatar: 'assets/images/coach3.jpg', name: 'Karan Mehta', rankWeight: 'Brown Belt • Lightweight -76kg', detail: 'Record: 16-4 • Back Control & Darce', outcomeTag: '16-4', won: null },
                        { avatar: 'assets/images/coach4.jpg', name: 'Aryan Dev', rankWeight: 'Purple Belt • Featherweight -70kg', detail: 'Record: 12-3 • 50/50 Straight Foot Lock', outcomeTag: '12-3', won: null }
                    ]
                },
                matchups: [
                    { div: 'Main Event • Pro Sub-Only Heavyweight', mat: 'Mat 1 • Feb 28, 19:00', f1: 'Tariq Khan', c1: 'Mumbai Submissions', img1: 'assets/images/coach3.jpg', specs1: 'Black Belt • -94kg • 19-4', f2: 'Rahul Verma', c2: 'Spartans Combat Club', img2: 'assets/images/coach4.jpg', specs2: 'Black Belt • -88kg • 24-3' },
                    { div: "Co-Main • Women's Sub-Only (-64kg)", mat: 'Mat 1 • Feb 28, 18:20', f1: 'Pooja Deshmukh', c1: 'Mumbai Submissions', img1: 'assets/images/bjj13.jpg', specs1: 'Black Belt • -64kg • 17-3', f2: 'Prof. Ananya Sen', c2: 'Spartans Combat Club', img2: 'assets/images/coach1.jpg', specs2: 'Black Belt • -64kg • 19-2' },
                    { div: 'Bout 3 • Brown Belt No-Gi (-76kg)', mat: 'Mat 1 • Feb 28, 17:40', f1: 'Nikhil Salvi', c1: 'Mumbai Submissions', img1: 'assets/images/coach5.jpg', specs1: 'Brown Belt • -76kg • 14-3', f2: 'Karan Mehta', c2: 'Spartans Combat Club', img2: 'assets/images/coach3.jpg', specs2: 'Brown Belt • -76kg • 16-4' },
                    { div: 'Bout 4 • Purple Belt No-Gi (-70kg)', mat: 'Mat 1 • Feb 28, 17:00', f1: 'Saurabh Sawant', c1: 'Mumbai Submissions', img1: 'assets/images/coach2.jpg', specs1: 'Purple Belt • -70kg • 11-2', f2: 'Aryan Dev', c2: 'Spartans Combat Club', img2: 'assets/images/coach4.jpg', specs2: 'Purple Belt • -70kg • 12-3' }
                ],
                logistics: [
                    { title: 'Submission-Only Ruleset', sub: '8-minute regulation bout with no points; tied matches go immediately to EBI back-control/armbar overtime.' },
                    { title: 'Leg-Lock Legality', sub: 'Inside/outside heel hooks, knee bars, and toe holds fully legal for all 4 advanced bouts.' },
                    { title: 'Rashguard Check', sub: 'Club-matched ranked rashguards inspected 30 minutes before walkouts.' }
                ]
            },
            'western-india-gi-2027': {
                status: 'upcoming',
                badge: 'Upcoming Dual • Masters & Gi',
                heroClass: 'bjj-comp-hero-western',
                titleMain: 'WESTERN INDIA GI:',
                titleAccent: 'PUNE COMBAT LAB VS GUJARAT DOJO',
                desc: 'Traditional IBJJF Gi team competition in Pune spotlighting Masters, Women, and Adult division captains from Pune Combat Lab and Gujarat Dojo Collective.',
                date: 'Apr 10 - 12, 2027',
                venue: 'Balewadi Boxing & Wrestling Hall, Pune',
                format: '4-Bout Gi Club Dual (Regional Cup)',
                entries: 'Pune Combat Lab vs. Gujarat Dojo Collective',
                ctaTitle: 'RESERVE RINGSIDE PASSES FOR PUNE VS GUJARAT',
                centerHub: {
                    label: 'Upcoming Dual',
                    score: 'VS',
                    sub: '4 IBJJF Gi Bouts • Western Cup',
                    winnerTag: 'Winner TBD'
                },
                clubA: {
                    code: 'PCL',
                    logo: 'assets/images/clubs/club-pune.jpg',
                    name: 'Pune Combat Lab',
                    city: 'Pune • Head Coach: Nihal Joshi',
                    statusTag: 'Host Club',
                    isWinner: false,
                    stats: [
                        { val: '4', key: 'Fighters' },
                        { val: '12-5', key: 'Dual Record' },
                        { val: '#1', key: 'West Seed' }
                    ],
                    fighters: [
                        { avatar: 'assets/images/coach2.jpg', name: 'Nihal Joshi', rankWeight: 'Black Belt • Masters Middleweight', detail: 'Record: 16-4 • Collar Sleeve Guard', outcomeTag: '16-4', won: null },
                        { avatar: 'assets/images/coach4.jpg', name: 'Pratik Deshpande', rankWeight: 'Brown Belt • Heavyweight -94kg', detail: 'Record: 13-3 • Knee Cut Passing', outcomeTag: '13-3', won: null },
                        { avatar: 'assets/images/coach3.jpg', name: 'Omkar Kulkarni', rankWeight: 'Purple Belt • Lightweight -76kg', detail: 'Record: 11-2 • Bow & Arrow Choke', outcomeTag: '11-2', won: null },
                        { avatar: 'assets/images/coach1.jpg', name: 'Aditi Gokhale', rankWeight: 'Blue Belt • Women Gi -60kg', detail: 'Record: 9-1 • Closed Guard Sweeps', outcomeTag: '9-1', won: null }
                    ]
                },
                clubB: {
                    code: 'GJD',
                    logo: 'assets/images/clubs/club-gujarat.jpg',
                    name: 'Gujarat Dojo Collective',
                    city: 'Ahmedabad • Head Coach: Akshay Patel',
                    statusTag: 'Challenger Club',
                    isWinner: false,
                    stats: [
                        { val: '4', key: 'Fighters' },
                        { val: '10-6', key: 'Dual Record' },
                        { val: '#2', key: 'West Seed' }
                    ],
                    fighters: [
                        { avatar: 'assets/images/coach5.jpg', name: 'Akshay Patel', rankWeight: 'Black Belt • Masters Middleweight', detail: 'Record: 15-5 • Loop Choke & X-Guard', outcomeTag: '15-5', won: null },
                        { avatar: 'assets/images/coach3.jpg', name: 'Harshvardhan Jadeja', rankWeight: 'Brown Belt • Heavyweight -94kg', detail: 'Record: 12-4 • Double Under Pass', outcomeTag: '12-4', won: null },
                        { avatar: 'assets/images/coach2.jpg', name: 'Kunal Trivedi', rankWeight: 'Purple Belt • Lightweight -76kg', detail: 'Record: 10-3 • Triangle Choke', outcomeTag: '10-3', won: null },
                        { avatar: 'assets/images/bjj13.jpg', name: 'Kavya Shah', rankWeight: 'Blue Belt • Women Gi -60kg', detail: 'Record: 8-2 • Ezekiel & Armbar', outcomeTag: '8-2', won: null }
                    ]
                },
                matchups: [
                    { div: 'Bout 1 • Masters Black Belt (-82kg)', mat: 'Mat 1 • Apr 11, 17:30', f1: 'Nihal Joshi', c1: 'Pune Combat Lab', img1: 'assets/images/coach2.jpg', specs1: 'Black Belt • -82kg • 16-4', f2: 'Akshay Patel', c2: 'Gujarat Dojo Collective', img2: 'assets/images/coach5.jpg', specs2: 'Black Belt • -82kg • 15-5' },
                    { div: 'Bout 2 • Brown Belt Heavyweight (-94kg)', mat: 'Mat 1 • Apr 11, 16:45', f1: 'Pratik Deshpande', c1: 'Pune Combat Lab', img1: 'assets/images/coach4.jpg', specs1: 'Brown Belt • -94kg • 13-3', f2: 'Harshvardhan Jadeja', c2: 'Gujarat Dojo Collective', img2: 'assets/images/coach3.jpg', specs2: 'Brown Belt • -94kg • 12-4' },
                    { div: 'Bout 3 • Purple Belt Lightweight (-76kg)', mat: 'Mat 1 • Apr 11, 16:00', f1: 'Omkar Kulkarni', c1: 'Pune Combat Lab', img1: 'assets/images/coach3.jpg', specs1: 'Purple Belt • -76kg • 11-2', f2: 'Kunal Trivedi', c2: 'Gujarat Dojo Collective', img2: 'assets/images/coach2.jpg', specs2: 'Purple Belt • -76kg • 10-3' },
                    { div: "Bout 4 • Women's Blue Belt (-60kg)", mat: 'Mat 1 • Apr 11, 15:15', f1: 'Aditi Gokhale', c1: 'Pune Combat Lab', img1: 'assets/images/coach1.jpg', specs1: 'Blue Belt • -60kg • 9-1', f2: 'Kavya Shah', c2: 'Gujarat Dojo Collective', img2: 'assets/images/bjj13.jpg', specs2: 'Blue Belt • -60kg • 8-2' }
                ],
                logistics: [
                    { title: 'Gi Uniform Standard', sub: 'Mandatory IBJJF Gi measurement test at bullpen for both Pune Combat Lab and Gujarat Dojo squads.' },
                    { title: 'Masters Duration', sub: '5-minute regulation bouts with standard IBJJF points (4-3-2) and advantage scoring.' },
                    { title: 'Corner Coaches', sub: 'Maximum 2 black-belt coaches permitted inside matside box per fight club.' }
                ]
            },
            'summer-grappling-open-2026': {
                status: 'ended',
                badge: 'Ended Dual Meet • Official Result Finalized',
                heroClass: 'bjj-comp-hero-summer',
                titleMain: 'SUMMER GRAPPLING OPEN:',
                titleAccent: 'SPARTANS VS ALLIANCE',
                desc: 'Concluded 6-bout national inter-club championship duel in New Delhi. Spartans Combat Club defeated Alliance Jiu-Jitsu India 4 - 2 to lift the Summer Trophy.',
                date: 'Aug 22 - 23, 2026',
                venue: 'Talkatora Indoor Stadium, New Delhi',
                format: '6-Bout Club Dual Meet (Completed)',
                entries: 'Spartans Combat Club (4) vs. Alliance Jiu-Jitsu (2)',
                ctaTitle: 'QUESTIONS ON THIS OFFICIAL DUAL MEET RESULT?',
                champTitle: 'WINNER: SPARTANS COMBAT CLUB (DEFEATED ALLIANCE 4 - 2)',
                champDesc: 'Spartans Combat Club captured 4 of 6 head-to-head bouts including 3 submission finishes to win the Summer Grappling Open Cup.',
                champStats: [
                    { num: '4 - 2', lbl: 'Final Bout Score' },
                    { num: '36 - 18', lbl: 'Club Dual Pts' },
                    { num: '3', lbl: 'Club Submissions' }
                ],
                centerHub: {
                    label: 'Final Dual Score',
                    score: '4 - 2',
                    sub: '36 Team Pts vs 18 Team Pts',
                    winnerTag: 'Spartans Win'
                },
                clubA: {
                    code: 'SCC',
                    logo: 'assets/images/clubs/club-spartans.jpg',
                    name: 'Spartans Combat Club',
                    city: 'New Delhi • Head Coach: Prof. Vikram Rao',
                    statusTag: 'Winner',
                    isWinner: true,
                    stats: [
                        { val: '4 - 2', key: 'Bouts Won' },
                        { val: '36', key: 'Team Pts' },
                        { val: '3', key: 'Submissions' }
                    ],
                    fighters: [
                        { avatar: 'assets/images/coach4.jpg', name: 'Rahul Verma', rankWeight: 'Black Belt • Absolute Open', detail: 'Beat Dhruv Saxena • Armbar (04:12)', outcomeTag: 'WON • 6-0', won: true },
                        { avatar: 'assets/images/coach2.jpg', name: 'Prof. Vikram Rao', rankWeight: 'Black Belt • Heavyweight -94kg', detail: 'Beat Devender Malhotra • Points', outcomeTag: 'WON • 9-2', won: true },
                        { avatar: 'assets/images/coach3.jpg', name: 'Karan Mehta', rankWeight: 'Brown Belt • Middleweight -82kg', detail: 'Beat Aman Sharma • Triangle Choke', outcomeTag: 'WON • SUB', won: true },
                        { avatar: 'assets/images/coach1.jpg', name: 'Prof. Ananya Sen', rankWeight: "Women's Gi • Open Weight", detail: 'Beat Pooja Deshmukh • Points', outcomeTag: 'WON • 6-0', won: true },
                        { avatar: 'assets/images/coach4.jpg', name: 'Kabir Bedi', rankWeight: 'Purple Belt • Lightweight -76kg', detail: 'Lost to Rohit Verma • Guillotine', outcomeTag: 'LOST • SUB', won: false },
                        { avatar: 'assets/images/coach2.jpg', name: 'Aryan Sen', rankWeight: 'Blue Belt • Featherweight -70kg', detail: 'Lost to Akshay Sharma • Points', outcomeTag: 'LOST • 2-7', won: false }
                    ]
                },
                clubB: {
                    code: 'AJJ',
                    logo: 'assets/images/clubs/club-alliance.jpg',
                    name: 'Alliance Jiu-Jitsu India',
                    city: 'Delhi NCR • Head Coach: Prof. Arjun Kapoor',
                    statusTag: 'Runner-Up',
                    isWinner: false,
                    stats: [
                        { val: '2 - 4', key: 'Bouts Won' },
                        { val: '18', key: 'Team Pts' },
                        { val: '1', key: 'Submissions' }
                    ],
                    fighters: [
                        { avatar: 'assets/images/coach5.jpg', name: 'Dhruv Saxena', rankWeight: 'Black Belt • Absolute Open', detail: 'Lost to Rahul Verma • Armbar', outcomeTag: 'LOST • SUB', won: false },
                        { avatar: 'assets/images/coach3.jpg', name: 'Devender Malhotra', rankWeight: 'Black Belt • Heavyweight -94kg', detail: 'Lost to Prof. Vikram Rao • Points', outcomeTag: 'LOST • 2-9', won: false },
                        { avatar: 'assets/images/coach2.jpg', name: 'Aman Sharma', rankWeight: 'Brown Belt • Middleweight -82kg', detail: 'Lost to Karan Mehta • Triangle', outcomeTag: 'LOST • SUB', won: false },
                        { avatar: 'assets/images/bjj13.jpg', name: 'Pooja Deshmukh', rankWeight: "Women's Gi • Open Weight", detail: 'Lost to Prof. Ananya Sen • Points', outcomeTag: 'LOST • 0-6', won: false },
                        { avatar: 'assets/images/coach5.jpg', name: 'Rohit Verma', rankWeight: 'Purple Belt • Lightweight -76kg', detail: 'Beat Kabir Bedi • Guillotine (02:34)', outcomeTag: 'WON • SUB', won: true },
                        { avatar: 'assets/images/coach3.jpg', name: 'Akshay Sharma', rankWeight: 'Blue Belt • Featherweight -70kg', detail: 'Beat Aryan Sen • Points', outcomeTag: 'WON • 7-2', won: true }
                    ]
                },
                bouts: [
                    { div: 'Bout 1 • Black Belt Pro Absolute Open', mat: 'Main Event • Mat 1', score: 'Armbar (04:12) • Pts 6-0', winnerSide: 'A', fA: { name: 'Rahul Verma', avatar: 'assets/images/coach4.jpg', rankWeight: 'Black Belt • 88kg', club: 'Spartans Combat Club' }, fB: { name: 'Dhruv Saxena', avatar: 'assets/images/coach5.jpg', rankWeight: 'Black Belt • 87kg', club: 'Alliance Jiu-Jitsu' } },
                    { div: 'Bout 2 • Black Belt Heavyweight (-94kg)', mat: 'Co-Main • Mat 1', score: 'Points 9 - 2', winnerSide: 'A', fA: { name: 'Prof. Vikram Rao', avatar: 'assets/images/coach2.jpg', rankWeight: '4th Deg Black • 93kg', club: 'Spartans Combat Club' }, fB: { name: 'Devender Malhotra', avatar: 'assets/images/coach3.jpg', rankWeight: 'Black Belt • 94kg', club: 'Alliance Jiu-Jitsu' } },
                    { div: 'Bout 3 • Brown Belt Middleweight (-82kg)', mat: 'Mat 1', score: 'Triangle Choke (03:45)', winnerSide: 'A', fA: { name: 'Karan Mehta', avatar: 'assets/images/coach3.jpg', rankWeight: 'Brown Belt • 81kg', club: 'Spartans Combat Club' }, fB: { name: 'Aman Sharma', avatar: 'assets/images/coach2.jpg', rankWeight: 'Brown Belt • 82kg', club: 'Alliance Jiu-Jitsu' } },
                    { div: "Bout 4 • Women's Gi Open Weight", mat: 'Mat 1', score: 'Points 6 - 0', winnerSide: 'A', fA: { name: 'Prof. Ananya Sen', avatar: 'assets/images/coach1.jpg', rankWeight: 'Black Belt • 63kg', club: 'Spartans Combat Club' }, fB: { name: 'Pooja Deshmukh', avatar: 'assets/images/bjj13.jpg', rankWeight: 'Black Belt • 64kg', club: 'Alliance Jiu-Jitsu' } },
                    { div: 'Bout 5 • Purple Belt Lightweight (-76kg)', mat: 'Mat 2', score: 'Guillotine Choke (02:34)', winnerSide: 'B', fA: { name: 'Kabir Bedi', avatar: 'assets/images/coach4.jpg', rankWeight: 'Purple Belt • 75kg', club: 'Spartans Combat Club' }, fB: { name: 'Rohit Verma', avatar: 'assets/images/coach5.jpg', rankWeight: 'Purple Belt • 76kg', club: 'Alliance Jiu-Jitsu' } },
                    { div: 'Bout 6 • Blue Belt Featherweight (-70kg)', mat: 'Mat 2', score: 'Points 7 - 2', winnerSide: 'B', fA: { name: 'Aryan Sen', avatar: 'assets/images/coach2.jpg', rankWeight: 'Blue Belt • 69kg', club: 'Spartans Combat Club' }, fB: { name: 'Akshay Sharma', avatar: 'assets/images/coach3.jpg', rankWeight: 'Blue Belt • 70kg', club: 'Alliance Jiu-Jitsu' } }
                ]
            },
            'monsoon-coastal-classic-2026': {
                status: 'ended',
                badge: 'Ended Dual Meet • Official Result Finalized',
                heroClass: 'bjj-comp-hero-monsoon',
                titleMain: 'MONSOON COASTAL CLASSIC:',
                titleAccent: 'ALLIANCE VS MUMBAI SUBMISSIONS',
                desc: 'Completed 4-bout coastal showdown in Goa. Alliance Jiu-Jitsu India won 3 - 1 against Mumbai Submissions & Combat to claim the Monsoon Cup.',
                date: 'Jul 18 - 19, 2026',
                venue: 'Peddem Indoor Stadium, Mapusa, Goa',
                format: '4-Bout Coastal Club Dual (Completed)',
                entries: 'Alliance Jiu-Jitsu (3) vs. Mumbai Submissions (1)',
                ctaTitle: 'VERIFY OFFICIAL MONSOON CLASSIC SCORES',
                champTitle: 'WINNER: ALLIANCE JIU-JITSU INDIA (DEFEATED MUMBAI 3 - 1)',
                champDesc: 'Alliance Jiu-Jitsu closed out the Goa dual meet with 3 decisive wins across Middleweight, Featherweight, and Lightweight brackets.',
                champStats: [
                    { num: '3 - 1', lbl: 'Final Bout Score' },
                    { num: '27 - 11', lbl: 'Club Dual Pts' },
                    { num: '2', lbl: 'Club Submissions' }
                ],
                centerHub: {
                    label: 'Final Dual Score',
                    score: '3 - 1',
                    sub: '27 Team Pts vs 11 Team Pts',
                    winnerTag: 'Alliance Wins'
                },
                clubA: {
                    code: 'AJJ',
                    logo: 'assets/images/clubs/club-alliance.jpg',
                    name: 'Alliance Jiu-Jitsu India',
                    city: 'Delhi NCR • Head Coach: Prof. Arjun Kapoor',
                    statusTag: 'Winner',
                    isWinner: true,
                    stats: [
                        { val: '3 - 1', key: 'Bouts Won' },
                        { val: '27', key: 'Team Pts' },
                        { val: '2', key: 'Submissions' }
                    ],
                    fighters: [
                        { avatar: 'assets/images/coach5.jpg', name: 'Dhruv Saxena', rankWeight: 'Black Belt • Middleweight -82kg', detail: 'Beat Nikhil Salvi • Points', outcomeTag: 'WON • 7-4', won: true },
                        { avatar: 'assets/images/coach2.jpg', name: 'Rohit Verma', rankWeight: 'Purple Belt • Featherweight -70kg', detail: 'Beat Saurabh Sawant • Cross Choke', outcomeTag: 'WON • SUB', won: true },
                        { avatar: 'assets/images/coach4.jpg', name: 'Aman Sharma', rankWeight: 'Brown Belt • Heavyweight -94kg', detail: 'Lost to Tariq Khan • RNC (03:58)', outcomeTag: 'LOST • SUB', won: false },
                        { avatar: 'assets/images/coach1.jpg', name: 'Riya Kapoor', rankWeight: "Women's Gi • Lightweight -64kg", detail: 'Beat Pooja Deshmukh • Armbar', outcomeTag: 'WON • SUB', won: true }
                    ]
                },
                clubB: {
                    code: 'MSC',
                    logo: 'assets/images/clubs/club-mumbai.jpg',
                    name: 'Mumbai Submissions & Combat',
                    city: 'Mumbai • Head Coach: Tariq Khan',
                    statusTag: 'Runner-Up',
                    isWinner: false,
                    stats: [
                        { val: '1 - 3', key: 'Bouts Won' },
                        { val: '11', key: 'Team Pts' },
                        { val: '1', key: 'Submissions' }
                    ],
                    fighters: [
                        { avatar: 'assets/images/coach4.jpg', name: 'Nikhil Salvi', rankWeight: 'Black Belt • Middleweight -82kg', detail: 'Lost to Dhruv Saxena • Points', outcomeTag: 'LOST • 4-7', won: false },
                        { avatar: 'assets/images/coach3.jpg', name: 'Saurabh Sawant', rankWeight: 'Purple Belt • Featherweight -70kg', detail: 'Lost to Rohit Verma • Choke', outcomeTag: 'LOST • SUB', won: false },
                        { avatar: 'assets/images/coach3.jpg', name: 'Tariq Khan', rankWeight: 'Brown Belt • Heavyweight -94kg', detail: 'Beat Aman Sharma • RNC (03:58)', outcomeTag: 'WON • SUB', won: true },
                        { avatar: 'assets/images/bjj13.jpg', name: 'Pooja Deshmukh', rankWeight: "Women's Gi • Lightweight -64kg", detail: 'Lost to Riya Kapoor • Armbar', outcomeTag: 'LOST • SUB', won: false }
                    ]
                },
                bouts: [
                    { div: 'Bout 1 • Black Belt Middleweight (-82kg)', mat: 'Main Event • Mat 1', score: 'Points 7 - 4', winnerSide: 'A', fA: { name: 'Dhruv Saxena', avatar: 'assets/images/coach5.jpg', rankWeight: 'Black Belt • 82kg', club: 'Alliance Jiu-Jitsu' }, fB: { name: 'Nikhil Salvi', avatar: 'assets/images/coach4.jpg', rankWeight: 'Black Belt • 81kg', club: 'Mumbai Submissions' } },
                    { div: 'Bout 2 • Heavyweight (-94kg)', mat: 'Co-Main • Mat 1', score: 'Rear Naked Choke (03:58)', winnerSide: 'B', fA: { name: 'Aman Sharma', avatar: 'assets/images/coach4.jpg', rankWeight: 'Brown Belt • 92kg', club: 'Alliance Jiu-Jitsu' }, fB: { name: 'Tariq Khan', avatar: 'assets/images/coach3.jpg', rankWeight: 'Brown Belt • 94kg', club: 'Mumbai Submissions' } },
                    { div: 'Bout 3 • Purple Belt Featherweight (-70kg)', mat: 'Mat 1', score: 'Cross Collar Choke (04:10)', winnerSide: 'A', fA: { name: 'Rohit Verma', avatar: 'assets/images/coach2.jpg', rankWeight: 'Purple Belt • 70kg', club: 'Alliance Jiu-Jitsu' }, fB: { name: 'Saurabh Sawant', avatar: 'assets/images/coach3.jpg', rankWeight: 'Purple Belt • 69kg', club: 'Mumbai Submissions' } },
                    { div: "Bout 4 • Women's Gi Lightweight (-64kg)", mat: 'Mat 1', score: 'Armbar (03:15)', winnerSide: 'A', fA: { name: 'Riya Kapoor', avatar: 'assets/images/coach1.jpg', rankWeight: 'Purple Belt • 63kg', club: 'Alliance Jiu-Jitsu' }, fB: { name: 'Pooja Deshmukh', avatar: 'assets/images/bjj13.jpg', rankWeight: 'Black Belt • 64kg', club: 'Mumbai Submissions' } }
                ]
            },
            'spring-national-trials-2026': {
                status: 'ended',
                badge: 'Ended Dual Meet • Official Result Finalized',
                heroClass: 'bjj-comp-hero-spring',
                titleMain: 'SPRING NATIONAL TRIALS:',
                titleAccent: 'GUERILLA BJJ VS SPARTANS',
                desc: 'Official 4-bout qualification showdown held in New Delhi. Guerilla BJJ South Coast edged Spartans Combat Club 3 - 1 on the night.',
                date: 'May 08 - 09, 2026',
                venue: 'Spartans Combat Club, New Delhi',
                format: '4-Bout IBJJF Gi Trials Dual (Completed)',
                entries: 'Guerilla BJJ (3) vs. Spartans Combat Club (1)',
                ctaTitle: 'BROWSE UPCOMING NATIONAL DUAL SHOWDOWNS',
                champTitle: 'WINNER: GUERILLA BJJ SOUTH COAST (DEFEATED SPARTANS 3 - 1)',
                champDesc: 'Guerilla BJJ swept the lightweight, featherweight, and women absolute trials bouts to win the Spring Dual Meet 3 - 1.',
                champStats: [
                    { num: '3 - 1', lbl: 'Final Bout Score' },
                    { num: '25 - 12', lbl: 'Club Dual Pts' },
                    { num: '2', lbl: 'Club Submissions' }
                ],
                centerHub: {
                    label: 'Final Dual Score',
                    score: '3 - 1',
                    sub: '25 Team Pts vs 12 Team Pts',
                    winnerTag: 'Guerilla Wins'
                },
                clubA: {
                    code: 'GBJ',
                    logo: 'assets/images/clubs/club-guerilla.jpg',
                    name: 'Guerilla BJJ South Coast',
                    city: 'Bangalore • Head Coach: Siddharth Nair',
                    statusTag: 'Winner',
                    isWinner: true,
                    stats: [
                        { val: '3 - 1', key: 'Bouts Won' },
                        { val: '25', key: 'Team Pts' },
                        { val: '2', key: 'Submissions' }
                    ],
                    fighters: [
                        { avatar: 'assets/images/coach5.jpg', name: 'Siddharth Nair', rankWeight: 'Black Belt • Lightweight -76kg', detail: 'Beat Rahul Verma • Points', outcomeTag: 'WON • 5-3', won: true },
                        { avatar: 'assets/images/coach3.jpg', name: 'Farhan Qureshi', rankWeight: 'Brown Belt • Featherweight -70kg', detail: 'Beat Karan Mehta • Points', outcomeTag: 'WON • 8-6', won: true },
                        { avatar: 'assets/images/coach1.jpg', name: 'Sneha Reddy', rankWeight: "Women's Gi • Open Weight", detail: 'Beat Riya Varma • Armbar (02:48)', outcomeTag: 'WON • SUB', won: true },
                        { avatar: 'assets/images/coach4.jpg', name: 'Devender Singh', rankWeight: 'Black Belt • Super Heavy +94kg', detail: 'Lost to Prof. Vikram Rao • Choke', outcomeTag: 'LOST • SUB', won: false }
                    ]
                },
                clubB: {
                    code: 'SCC',
                    logo: 'assets/images/clubs/club-spartans.jpg',
                    name: 'Spartans Combat Club',
                    city: 'New Delhi • Head Coach: Prof. Vikram Rao',
                    statusTag: 'Host Runner-Up',
                    isWinner: false,
                    stats: [
                        { val: '1 - 3', key: 'Bouts Won' },
                        { val: '12', key: 'Team Pts' },
                        { val: '1', key: 'Submissions' }
                    ],
                    fighters: [
                        { avatar: 'assets/images/coach4.jpg', name: 'Rahul Verma', rankWeight: 'Black Belt • Lightweight -76kg', detail: 'Lost to Siddharth Nair • Points', outcomeTag: 'LOST • 3-5', won: false },
                        { avatar: 'assets/images/coach3.jpg', name: 'Karan Mehta', rankWeight: 'Brown Belt • Featherweight -70kg', detail: 'Lost to Farhan Qureshi • Points', outcomeTag: 'LOST • 6-8', won: false },
                        { avatar: 'assets/images/bjj13.jpg', name: 'Riya Varma', rankWeight: "Women's Gi • Open Weight", detail: 'Lost to Sneha Reddy • Armbar', outcomeTag: 'LOST • SUB', won: false },
                        { avatar: 'assets/images/coach2.jpg', name: 'Prof. Vikram Rao', rankWeight: 'Black Belt • Super Heavy +94kg', detail: 'Beat Devender Singh • Collar Choke', outcomeTag: 'WON • SUB', won: true }
                    ]
                },
                bouts: [
                    { div: 'Bout 1 • Black Belt Lightweight (-76kg)', mat: 'Main Event • Mat 1', score: 'Points 5 - 3', winnerSide: 'A', fA: { name: 'Siddharth Nair', avatar: 'assets/images/coach5.jpg', rankWeight: 'Black Belt • 76kg', club: 'Guerilla BJJ' }, fB: { name: 'Rahul Verma', avatar: 'assets/images/coach4.jpg', rankWeight: 'Black Belt • 76kg', club: 'Spartans Combat Club' } },
                    { div: 'Bout 2 • Black Belt Super Heavy (+94kg)', mat: 'Co-Main • Mat 1', score: 'Cross Collar Choke (03:19)', winnerSide: 'B', fA: { name: 'Devender Singh', avatar: 'assets/images/coach4.jpg', rankWeight: 'Black Belt • 100kg', club: 'Guerilla BJJ' }, fB: { name: 'Prof. Vikram Rao', avatar: 'assets/images/coach2.jpg', rankWeight: '4th Deg Black • 96kg', club: 'Spartans Combat Club' } },
                    { div: 'Bout 3 • Brown Belt Featherweight (-70kg)', mat: 'Mat 1', score: 'Points 8 - 6', winnerSide: 'A', fA: { name: 'Farhan Qureshi', avatar: 'assets/images/coach3.jpg', rankWeight: 'Brown Belt • 70kg', club: 'Guerilla BJJ' }, fB: { name: 'Karan Mehta', avatar: 'assets/images/coach3.jpg', rankWeight: 'Brown Belt • 70kg', club: 'Spartans Combat Club' } },
                    { div: "Bout 4 • Women's Gi Open Weight", mat: 'Mat 1', score: 'Armbar (02:48)', winnerSide: 'A', fA: { name: 'Sneha Reddy', avatar: 'assets/images/coach1.jpg', rankWeight: 'Purple Belt • 62kg', club: 'Guerilla BJJ' }, fB: { name: 'Riya Varma', avatar: 'assets/images/bjj13.jpg', rankWeight: 'Purple Belt • 63kg', club: 'Spartans Combat Club' } }
                ]
            }
        };

        const compPhotosMap = {
            'national-bjj-open-2026': [
                { img: 'assets/images/banner (2).jpg', title: 'Main Arena Championship Mats', tag: 'New Delhi Stadium' },
                { img: 'assets/images/bjj7.jpg', title: 'Spartans Gi Guard Retention Camp', tag: 'Pre-Dual Prep' },
                { img: 'assets/images/bjj8.jpg', title: 'Alliance Passing & Scramble Drill', tag: 'Challenger Camp' },
                { img: 'assets/images/bjj13.jpg', title: "Women's Open Weight Training", tag: 'Co-Main Showcase' }
            ],
            'south-india-open-2027': [
                { img: 'assets/images/bjj8.jpg', title: 'Guerilla South Coast Squad Roll', tag: 'Host Academy' },
                { img: 'assets/images/bjj10.jpg', title: 'Kerala Grappling Submission Prep', tag: 'Kochi Team Camp' },
                { img: 'assets/images/img2.jpg', title: 'Kanteerava Arena Mat Setup', tag: 'Bangalore Venue' },
                { img: 'assets/images/bjj11.jpg', title: 'Gi Takedown & Grip Fighting', tag: 'Dual Clinic' }
            ],
            'all-india-nogi-cup-2027': [
                { img: 'assets/images/bjj9.jpg', title: 'Mumbai No-Gi Leg-Lock Intensive', tag: 'Sub-Only EBI' },
                { img: 'assets/images/bjj12.jpg', title: 'Spartans Hand-Fighting & Back Control', tag: 'No-Gi Squad' },
                { img: 'assets/images/img3.jpg', title: 'Sub-Only Championship Stage', tag: 'Andheri Complex' },
                { img: 'assets/images/bjj13.jpg', title: 'Women No-Gi Scramble Camp', tag: 'Co-Main Card' }
            ],
            'western-india-gi-2027': [
                { img: 'assets/images/bjj13.jpg', title: 'Pune Combat Lab Gi Training', tag: 'Host Squad' },
                { img: 'assets/images/img4.jpg', title: 'Gujarat Dojo Collective Drilling', tag: 'Visiting Team' },
                { img: 'assets/images/bjj1.jpg', title: 'Masters Black Belt Technical Flow', tag: 'IBJJF Ruleset' },
                { img: 'assets/images/bjj14.jpg', title: 'Balewadi Tatami Championship Zone', tag: 'Pune Arena' }
            ],
            'summer-grappling-open-2026': [
                { img: 'assets/images/banner3.jpg', title: 'Spartans Combat Club Podium Celebration', tag: 'Winner • 4 - 2' },
                { img: 'assets/images/banner (2).jpg', title: 'Rahul Verma Armbar Submission Finish', tag: 'Main Event • 04:12' },
                { img: 'assets/images/bjj12.jpg', title: 'Prof. Vikram Rao Heavyweight Win', tag: 'Co-Main • 9 - 2' },
                { img: 'assets/images/bjj13.jpg', title: "Prof. Ananya Sen Women's Open Bout", tag: 'Points Win • 6 - 0' }
            ],
            'monsoon-coastal-classic-2026': [
                { img: 'assets/images/bjj10.jpg', title: 'Alliance Jiu-Jitsu Goa Dual Victory', tag: 'Winner • 3 - 1' },
                { img: 'assets/images/bjj8.jpg', title: 'Tariq Khan Rear Naked Choke Win', tag: 'Mumbai • 03:58' },
                { img: 'assets/images/bjj9.jpg', title: 'Rohit Verma Cross Collar Choke', tag: 'Alliance • 04:10' },
                { img: 'assets/images/img5.jpg', title: 'Peddem Stadium Coastal Mat Finals', tag: 'Goa Dual Series' }
            ],
            'spring-national-trials-2026': [
                { img: 'assets/images/bjj12.jpg', title: 'Guerilla BJJ Spring Trials Triumph', tag: 'Winner • 3 - 1' },
                { img: 'assets/images/bjj7.jpg', title: 'Siddharth Nair Lightweight Main Event', tag: 'Points Win • 5 - 3' },
                { img: 'assets/images/bjj8.jpg', title: 'Farhan Qureshi Scramble Exchange', tag: 'Featherweight • 8 - 6' },
                { img: 'assets/images/bjj13.jpg', title: 'Sneha Reddy Armbar Finish', tag: 'Women Open • 02:48' }
            ]
        };

        const boutActionImgs = [
            'assets/images/banner (2).jpg',
            'assets/images/bjj12.jpg',
            'assets/images/bjj8.jpg',
            'assets/images/bjj13.jpg',
            'assets/images/bjj7.jpg',
            'assets/images/bjj10.jpg'
        ];

        function createEl(tag, className, text) {
            const el = document.createElement(tag);
            if (className) el.className = className;
            if (text !== undefined && text !== null) el.textContent = text;
            return el;
        }

        function resolveAssetUrl(path) {
            if (!path) return '';
            if (window.location.protocol === 'file:' || path.startsWith('http') || path.startsWith('/')) {
                return path;
            }
            return '/' + path;
        }

        function createClubLogoImg(club, className) {
            const img = document.createElement('img');
            img.src = resolveAssetUrl(club.logo || 'assets/images/clubs/club-spartans.jpg');
            img.alt = club.name + ' Logo';
            img.className = className;
            img.loading = 'lazy';
            return img;
        }

        function createLightningSvg(svgClass, isTall) {
            const ns = 'http://www.w3.org/2000/svg';
            const svg = document.createElementNS(ns, 'svg');
            svg.setAttribute('viewBox', isTall ? '0 0 68 96' : '0 0 36 44');
            svg.setAttribute('aria-hidden', 'true');
            svg.setAttribute('class', svgClass);

            const path = document.createElementNS(ns, 'path');
            path.setAttribute('d', isTall ? 'M46 0 L12 52 H32 L18 96 L56 42 H36 Z' : 'M24 1 L5 24 H16 L12 43 L31 20 H20 Z');
            path.setAttribute('fill', 'currentColor');
            svg.appendChild(path);
            return svg;
        }

        function createVsLightningBadge() {
            const wrap = createEl('div', 'bjj-vs-lightning-wrap');
            wrap.appendChild(createLightningSvg('bjj-vs-lightning-svg', false));
            wrap.appendChild(createEl('span', 'bjj-vs-lightning-label', 'VS'));
            return wrap;
        }

        function buildClashWing(club, compStatus, isRight) {
            const wing = createEl('div', isRight ? 'bjj-clash-wing bjj-clash-wing-right' : 'bjj-clash-wing');

            const clubRow = createEl('div', 'bjj-clash-club-row');
            const crest = createEl('div', club.isWinner ? 'bjj-clash-crest bjj-clash-crest-win' : 'bjj-clash-crest');
            crest.appendChild(createClubLogoImg(club, 'bjj-clash-logo-img'));
            clubRow.appendChild(crest);

            const textWrap = createEl('div');
            textWrap.appendChild(createEl('h3', 'bjj-clash-club-name', club.name));
            textWrap.appendChild(createEl('div', 'bjj-clash-club-sub', club.city));
            clubRow.appendChild(textWrap);
            wing.appendChild(clubRow);

            const badgesRow = createEl('div', 'bjj-clash-badges-row');
            let pillClass = 'bjj-dual-status-pill ';
            if (compStatus === 'ended') {
                pillClass += club.isWinner ? 'bjj-dual-status-win' : 'bjj-dual-status-runner';
            } else {
                pillClass += 'bjj-dual-status-upcoming';
            }
            badgesRow.appendChild(createEl('span', pillClass, club.isWinner ? '★ ' + club.statusTag : club.statusTag));

            club.stats.forEach(function (st) {
                badgesRow.appendChild(createEl('span', 'bjj-clash-stat-chip', st.val + ' ' + st.key));
            });
            wing.appendChild(badgesRow);

            return wing;
        }

        const clubBannerMap = {
            SCC: { img: 'assets/images/banner (2).jpg', caption: 'Spartans Combat Mat Squad' },
            AJJ: { img: 'assets/images/bjj8.jpg', caption: 'Alliance Jiu-Jitsu Mat Squad' },
            GBJ: { img: 'assets/images/bjj12.jpg', caption: 'Guerilla South Coast Squad' },
            MSC: { img: 'assets/images/bjj9.jpg', caption: 'Mumbai Submissions Mat Squad' },
            KGA: { img: 'assets/images/bjj10.jpg', caption: 'Kerala Grappling Mat Squad' },
            PCL: { img: 'assets/images/bjj13.jpg', caption: 'Pune Combat Lab Squad' },
            GJD: { img: 'assets/images/bjj7.jpg', caption: 'Gujarat Dojo Collective Squad' }
        };

        function buildClubPanel(club, compStatus) {
            const panelClass = club.isWinner ? 'bjj-dual-club-panel bjj-dual-club-winner' : 'bjj-dual-club-panel';
            const panel = createEl('article', panelClass);

            const top = createEl('div', 'bjj-dual-club-top');
            const head = createEl('div', 'bjj-club-card-head');
            const logoBox = createEl('div', 'bjj-club-monogram');
            logoBox.appendChild(createClubLogoImg(club, 'bjj-club-logo-img'));
            head.appendChild(logoBox);

            const info = createEl('div');
            info.appendChild(createEl('h3', 'bjj-club-name', club.name));
            info.appendChild(createEl('div', 'bjj-club-city', club.city));
            head.appendChild(info);
            top.appendChild(head);

            let pillClass = 'bjj-dual-status-pill ';
            if (compStatus === 'ended') {
                pillClass += club.isWinner ? 'bjj-dual-status-light-win' : 'bjj-dual-status-light-runner';
            } else {
                pillClass += 'bjj-dual-status-light-runner';
            }
            top.appendChild(createEl('span', pillClass, club.isWinner ? '★ ' + club.statusTag : club.statusTag));
            panel.appendChild(top);

            const clubBannerInfo = clubBannerMap[club.code] || clubBannerMap.SCC;
            const bannerBox = createEl('div', 'bjj-club-panel-banner');
            const bannerImg = document.createElement('img');
            bannerImg.src = resolveAssetUrl(clubBannerInfo.img);
            bannerImg.alt = clubBannerInfo.caption;
            bannerImg.className = 'bjj-club-panel-banner-img';
            bannerImg.loading = 'lazy';
            bannerBox.appendChild(bannerImg);

            const bannerOverlay = createEl('div', 'bjj-club-panel-banner-overlay');
            bannerOverlay.appendChild(createEl('span', 'bjj-club-panel-banner-caption', clubBannerInfo.caption));
            bannerOverlay.appendChild(createEl('span', 'bjj-club-panel-banner-sub', club.fighters.length + ' Active Fighters'));
            bannerBox.appendChild(bannerOverlay);
            panel.appendChild(bannerBox);

            panel.appendChild(createEl('div', 'bjj-dual-roster-heading', 'Fight Club Fighter Lineup (' + club.fighters.length + ' Fighters)'));

            const list = createEl('div', 'bjj-dual-fighters-list');
            club.fighters.forEach(function (ftr) {
                const cardClass = ftr.won === true ? 'bjj-fighter-mini-card bjj-fighter-mini-win' : 'bjj-fighter-mini-card';
                const card = createEl('div', cardClass);

                const left = createEl('div', 'bjj-fighter-mini-left');
                const img = createEl('img', 'bjj-fighter-mini-avatar');
                img.src = resolveAssetUrl(ftr.avatar);
                img.alt = ftr.name;
                img.loading = 'lazy';
                left.appendChild(img);

                const fInfo = createEl('div');
                fInfo.appendChild(createEl('div', 'bjj-fighter-mini-name', ftr.name));
                fInfo.appendChild(createEl('div', 'bjj-fighter-mini-meta', ftr.rankWeight));
                fInfo.appendChild(createEl('div', 'bjj-fighter-mini-meta', ftr.detail));
                left.appendChild(fInfo);
                card.appendChild(left);

                let tagClass = 'bjj-fighter-mini-tag ';
                if (ftr.won === true) tagClass += 'bjj-fighter-tag-won';
                else if (ftr.won === false) tagClass += 'bjj-fighter-tag-lost';
                else tagClass += 'bjj-fighter-tag-rec';

                card.appendChild(createEl('span', tagClass, ftr.outcomeTag));
                list.appendChild(card);
            });
            panel.appendChild(list);

            return panel;
        }

        function buildBoutFighterBox(fighter, isWinner, isRight) {
            let boxClass = 'bjj-bout-fighter-box';
            if (isWinner) boxClass += ' bjj-bout-fighter-win';
            if (isRight) boxClass += ' bjj-bout-fighter-right';

            const box = createEl('div', boxClass);
            const avatar = createEl('img', 'bjj-matchup-avatar');
            avatar.src = resolveAssetUrl(fighter.avatar);
            avatar.alt = fighter.name;
            avatar.loading = 'lazy';
            box.appendChild(avatar);

            const info = createEl('div');
            info.appendChild(createEl('span', isWinner ? 'bjj-bout-win-pill' : 'bjj-bout-loss-pill', isWinner ? '★ Bout Winner' : 'Opponent'));
            info.appendChild(createEl('div', 'bjj-matchup-name', fighter.name));
            info.appendChild(createEl('div', 'bjj-matchup-club', fighter.club));
            info.appendChild(createEl('div', 'bjj-matchup-fighter-specs', fighter.rankWeight));
            box.appendChild(info);

            return box;
        }

        function renderCompetition(compId) {
            const backendData = window.__BJJ_COMPETITIONS_DATA__ || {};
            const data = backendData[compId] || competitionsData[compId] || competitionsData['national-bjj-open-2026'];
            const resolvedId = (backendData[compId] || competitionsData[compId]) ? compId : 'national-bjj-open-2026';

            // Update Hero Banner & Classes
            compHero.className = 'bjj-hero ' + data.heroClass;
            document.getElementById('bjjCompStatusBadge').textContent = data.badge;
            const titleEl = document.getElementById('bjjCompTitle');
            titleEl.textContent = data.titleMain + ' ';
            const span = document.createElement('span');
            span.textContent = data.titleAccent;
            titleEl.appendChild(span);

            document.getElementById('bjjCompDesc').textContent = data.desc;
            document.getElementById('bjjCompDate').textContent = data.date;
            document.getElementById('bjjCompVenue').textContent = data.venue;
            document.getElementById('bjjCompFormat').textContent = data.format;
            document.getElementById('bjjCompEntries').textContent = data.entries;
            document.getElementById('bjjCompCtaTitle').textContent = data.ctaTitle;
            document.title = data.titleMain + ' ' + data.titleAccent + ' | BJJ India Associates';

            // Update Switcher Buttons Active State
            document.querySelectorAll('.bjj-comp-switch-btn').forEach(function (btn) {
                btn.classList.toggle('active', btn.getAttribute('data-comp') === resolvedId);
            });

            // Render Top Lightning Clash Arena + Side-by-Side Club Fighter Rosters
            const faceoffWrap = document.getElementById('bjjDualFaceoff');
            faceoffWrap.textContent = '';

            const arena = createEl('div', 'bjj-clash-arena');

            const bgLeftInfo = clubBannerMap[data.clubA.code] || clubBannerMap.SCC;
            const bgLeftWrap = createEl('div', 'bjj-clash-bg-half bjj-clash-bg-left');
            const bgLeftImg = document.createElement('img');
            bgLeftImg.src = resolveAssetUrl(bgLeftInfo.img);
            bgLeftImg.alt = '';
            bgLeftImg.className = 'bjj-clash-bg-img';
            bgLeftWrap.appendChild(bgLeftImg);
            arena.appendChild(bgLeftWrap);

            const bgRightInfo = clubBannerMap[data.clubB.code] || clubBannerMap.AJJ;
            const bgRightWrap = createEl('div', 'bjj-clash-bg-half bjj-clash-bg-right');
            const bgRightImg = document.createElement('img');
            bgRightImg.src = resolveAssetUrl(bgRightInfo.img);
            bgRightImg.alt = '';
            bgRightImg.className = 'bjj-clash-bg-img';
            bgRightWrap.appendChild(bgRightImg);
            arena.appendChild(bgRightWrap);

            arena.appendChild(buildClashWing(data.clubA, data.status, false));

            const vsCore = createEl('div', 'bjj-clash-vs-core');
            const boltEmblem = createEl('div', 'bjj-clash-bolt-emblem');
            boltEmblem.appendChild(createLightningSvg('bjj-clash-bolt-svg', true));
            const vsTextClass = data.status === 'ended' ? 'bjj-clash-vs-text bjj-clash-vs-text-score' : 'bjj-clash-vs-text';
            boltEmblem.appendChild(createEl('div', vsTextClass, data.centerHub.score));
            vsCore.appendChild(boltEmblem);
            vsCore.appendChild(createEl('div', 'bjj-clash-core-sub', data.centerHub.sub));
            vsCore.appendChild(createEl('div', 'bjj-clash-winner-ribbon', data.centerHub.winnerTag));
            arena.appendChild(vsCore);

            arena.appendChild(buildClashWing(data.clubB, data.status, true));
            faceoffWrap.appendChild(arena);

            const rostersGrid = createEl('div', 'bjj-clash-rosters-grid');
            rostersGrid.appendChild(buildClubPanel(data.clubA, data.status));
            rostersGrid.appendChild(buildClubPanel(data.clubB, data.status));
            faceoffWrap.appendChild(rostersGrid);

            // Toggle Ended vs Upcoming Sections
            const endedSection = document.getElementById('bjjEndedResultsSection');
            const upcomingSection = document.getElementById('bjjUpcomingScheduleSection');

            if (data.status === 'ended') {
                endedSection.classList.remove('bjj-is-hidden');
                upcomingSection.classList.add('bjj-is-hidden');

                document.getElementById('bjjEndedChampTitle').textContent = data.champTitle;
                document.getElementById('bjjEndedChampDesc').textContent = data.champDesc;

                const statsWrap = document.getElementById('bjjEndedChampStats');
                statsWrap.textContent = '';
                data.champStats.forEach(function (st) {
                    const box = createEl('div');
                    box.appendChild(createEl('div', 'bjj-ended-stat-num', st.num));
                    box.appendChild(createEl('div', 'bjj-ended-stat-lbl', st.lbl));
                    statsWrap.appendChild(box);
                });

                const boutsList = document.getElementById('bjjCompWinnersList');
                boutsList.textContent = '';

                data.bouts.forEach(function (b, idx) {
                    const card = createEl('article', 'bjj-bout-result-card');

                    const head = createEl('div', 'bjj-bout-result-head');
                    const leftHead = createEl('div', 'bjj-bout-head-left');
                    const actionImg = document.createElement('img');
                    actionImg.src = resolveAssetUrl(boutActionImgs[idx % boutActionImgs.length]);
                    actionImg.alt = b.div + ' Action';
                    actionImg.className = 'bjj-bout-action-thumb';
                    actionImg.loading = 'lazy';
                    leftHead.appendChild(actionImg);

                    const titleMeta = createEl('div');
                    titleMeta.appendChild(createEl('span', 'bjj-matchup-div', b.div));
                    titleMeta.appendChild(createEl('div', 'bjj-matchup-mat', b.mat));
                    leftHead.appendChild(titleMeta);

                    head.appendChild(leftHead);
                    head.appendChild(createEl('span', 'bjj-score-pill', b.score));
                    card.appendChild(head);

                    const grid = createEl('div', 'bjj-bout-result-grid');
                    grid.appendChild(buildBoutFighterBox(b.fA, b.winnerSide === 'A', false));
                    grid.appendChild(createVsLightningBadge());
                    grid.appendChild(buildBoutFighterBox(b.fB, b.winnerSide === 'B', true));
                    card.appendChild(grid);

                    boutsList.appendChild(card);
                });
            } else {
                endedSection.classList.add('bjj-is-hidden');
                upcomingSection.classList.remove('bjj-is-hidden');

                const matchupsGrid = document.getElementById('bjjCompMatchupsGrid');
                matchupsGrid.textContent = '';
                data.matchups.forEach(function (m, idx) {
                    const card = createEl('article', 'bjj-matchup-card');
                    const top = createEl('div', 'bjj-matchup-top');
                    const leftTop = createEl('div', 'bjj-bout-head-left');
                    const thumb = document.createElement('img');
                    thumb.src = resolveAssetUrl(boutActionImgs[idx % boutActionImgs.length]);
                    thumb.alt = m.div + ' Preview';
                    thumb.className = 'bjj-bout-action-thumb';
                    thumb.loading = 'lazy';
                    leftTop.appendChild(thumb);

                    const divText = createEl('div');
                    divText.appendChild(createEl('span', 'bjj-matchup-div', m.div));
                    divText.appendChild(createEl('div', 'bjj-matchup-mat', m.mat));
                    leftTop.appendChild(divText);
                    top.appendChild(leftTop);
                    card.appendChild(top);

                    const vsRow = createEl('div', 'bjj-matchup-vs-row');

                    const f1 = createEl('div', 'bjj-matchup-fighter');
                    const i1 = createEl('img', 'bjj-matchup-avatar');
                    i1.src = resolveAssetUrl(m.img1);
                    i1.alt = m.f1;
                    i1.loading = 'lazy';
                    f1.appendChild(i1);
                    const info1 = createEl('div');
                    info1.appendChild(createEl('div', 'bjj-matchup-name', m.f1));
                    info1.appendChild(createEl('div', 'bjj-matchup-club', m.c1));
                    info1.appendChild(createEl('div', 'bjj-matchup-fighter-specs', m.specs1));
                    f1.appendChild(info1);
                    vsRow.appendChild(f1);

                    vsRow.appendChild(createVsLightningBadge());

                    const f2 = createEl('div', 'bjj-matchup-fighter bjj-matchup-fighter-right');
                    const i2 = createEl('img', 'bjj-matchup-avatar');
                    i2.src = resolveAssetUrl(m.img2);
                    i2.alt = m.f2;
                    i2.loading = 'lazy';
                    f2.appendChild(i2);
                    const info2 = createEl('div');
                    info2.appendChild(createEl('div', 'bjj-matchup-name', m.f2));
                    info2.appendChild(createEl('div', 'bjj-matchup-club', m.c2));
                    info2.appendChild(createEl('div', 'bjj-matchup-fighter-specs', m.specs2));
                    f2.appendChild(info2);
                    vsRow.appendChild(f2);

                    card.appendChild(vsRow);
                    matchupsGrid.appendChild(card);
                });

                const logGrid = document.getElementById('bjjCompLogisticsGrid');
                logGrid.textContent = '';
                data.logistics.forEach(function (item) {
                    const card = createEl('div', 'bjj-feature-card');
                    card.appendChild(createEl('h3', 'bjj-h5', item.title));
                    card.appendChild(createEl('p', 'bjj-text-secondary bjj-mt-xs', item.sub));
                    logGrid.appendChild(card);
                });
            }

            // Render Competition Action Photo Gallery
            const photoGrid = document.getElementById('bjjCompPhotoGrid');
            if (photoGrid) {
                photoGrid.textContent = '';
                const photos = compPhotosMap[resolvedId] || compPhotosMap['national-bjj-open-2026'];
                photos.forEach(function (item) {
                    const fig = createEl('figure', 'bjj-comp-photo-card');
                    const img = createEl('img', 'bjj-comp-photo-img');
                    img.src = resolveAssetUrl(item.img);
                    img.alt = item.title;
                    img.loading = 'lazy';
                    fig.appendChild(img);

                    const cap = createEl('figcaption', 'bjj-comp-photo-caption');
                    cap.appendChild(createEl('div', 'bjj-comp-photo-title', item.title));
                    cap.appendChild(createEl('div', 'bjj-comp-photo-tag', item.tag));
                    fig.appendChild(cap);

                    photoGrid.appendChild(fig);
                });
            }
        }

        // Initialize from URL ?comp= parameter or data-comp-slug attribute
        const params = new URLSearchParams(window.location.search);
        const initialComp = params.get('comp') || compHero.getAttribute('data-comp-slug') || 'national-bjj-open-2026';
        renderCompetition(initialComp);

        // Bind switcher buttons
        document.querySelectorAll('.bjj-comp-switch-btn').forEach(function (btn) {
            btn.addEventListener('click', function () {
                const targetComp = btn.getAttribute('data-comp');
                if (targetComp) {
                    renderCompetition(targetComp);
                    if (window.history && window.history.replaceState) {
                        window.history.replaceState(null, '', '?comp=' + encodeURIComponent(targetComp));
                    }
                }
            });
        });
    }

    // Courses Page Filter Controller
    const courseFilterWrap = document.getElementById('bjjCourseFilters');
    const courseCards = document.querySelectorAll('.bjj-course-card[data-course-cat]');
    if (courseFilterWrap && courseCards.length > 0) {
        const courseBtns = courseFilterWrap.querySelectorAll('.bjj-filter-btn');
        courseBtns.forEach(function (btn) {
            btn.addEventListener('click', function () {
                courseBtns.forEach(function (b) { b.classList.remove('active'); });
                btn.classList.add('active');
                const target = btn.getAttribute('data-course-filter') || 'all';
                courseCards.forEach(function (card) {
                    const cat = card.getAttribute('data-course-cat') || '';
                    if (target === 'all' || cat.split(' ').indexOf(target) !== -1) {
                        card.classList.remove('bjj-d-none');
                    } else {
                        card.classList.add('bjj-d-none');
                    }
                });
            });
        });
    }

    // Our Gyms Page Regional Filter Controller
    const gymFilterWrap = document.getElementById('bjjGymFilters');
    const gymsGrid = document.getElementById('bjjGymsGrid');
    const gymCards = document.querySelectorAll('.bjj-gym-card[data-gym-region]');
    if (gymFilterWrap && gymCards.length > 0) {
        const gymBtns = gymFilterWrap.querySelectorAll('.bjj-filter-btn');
        gymBtns.forEach(function (btn) {
            btn.addEventListener('click', function () {
                gymBtns.forEach(function (b) { b.classList.remove('active'); });
                btn.classList.add('active');
                const target = btn.getAttribute('data-gym-filter') || 'all';
                if (gymsGrid) {
                    gymsGrid.classList.toggle('is-filtered', target !== 'all');
                }
                gymCards.forEach(function (card) {
                    const region = card.getAttribute('data-gym-region') || '';
                    if (target === 'all' || region.split(' ').indexOf(target) !== -1) {
                        card.classList.remove('bjj-d-none');
                    } else {
                        card.classList.add('bjj-d-none');
                    }
                });
            });
        });
    }

    // Trainers Detail Page Dynamic Controller (legacy fallback only when backend payload is absent)
    const coachSwitcher = document.getElementById('bjjCoachSwitcher');
    const coachSpotlight = document.getElementById('bjjCoachSpotlight');

    if (coachSwitcher && coachSpotlight && !window.__BJJ_COACHES_PAYLOAD__) {
        const coachesData = {
            'vikram-rao': {
                name: 'PROF. VIKRAM RAO',
                role: 'Head Master',
                rank: '4th Deg. Black Belt',
                img: 'assets/images/coach4.jpg',
                imgClass: '',
                lineage: 'Carlson Gracie Black Belt Lineage',
                academy: 'Spartans Combat Club, New Delhi',
                division: 'Adult Gi & Competition Squad',
                bio: 'Trained for over a decade in Rio de Janeiro under verified Carlson Gracie black belts, Prof. Vikram Rao leads national curriculum architecture, competition squad tactics, and executive black-belt mentorship across India.',
                metrics: [
                    { num: '20+', lbl: 'Years on the Mats' },
                    { num: '14', lbl: 'National Champions Coached' },
                    { num: '4th', lbl: 'Degree IBJJF Black Belt' }
                ],
                specialties: [
                    'Pressure Passing',
                    'Submission Chains',
                    'IBJJF Competition Strategy',
                    'Executive Masters Mentoring'
                ],
                achievements: [
                    'IBJJF Verified 4th Degree Black Belt (#IND-0428)',
                    '12+ years training in Rio de Janeiro under Carlson Gracie masters',
                    'Head Coach of defending National Open champions Spartans Combat Club',
                    'Technical Director for Executive Masters (40+) & 1-on-1 Mentorship'
                ],
                schedule: [
                    { days: 'Mon / Wed / Fri', time: '07:00 AM - 08:30 AM', cls: 'Executive Masters (40+) Gi' },
                    { days: 'Mon / Wed / Fri', time: '06:30 PM - 08:00 PM', cls: 'Adult Advanced Gi & Pressure Passing' },
                    { days: 'Tue / Thu / Sat', time: '07:30 PM - 09:00 PM', cls: 'National Competition Squad Sparring' }
                ]
            },
            'arjun-kapoor': {
                name: 'PROF. ARJUN KAPOOR',
                role: 'Gi Specialist',
                rank: '3rd Deg. Black Belt',
                img: 'assets/images/coach3.jpg',
                imgClass: '',
                lineage: 'Alliance International Black Belt Lineage',
                academy: 'Alliance Jiu-Jitsu India, New Delhi',
                division: 'Fundamentals & Guard Mastery',
                bio: 'A methodical technician and multi-time IBJJF Open medalist, Prof. Arjun Kapoor specializes in foundational mechanics, closed and open guard systems, and structured white-to-blue belt progression.',
                metrics: [
                    { num: '15+', lbl: 'Years on the Mats' },
                    { num: '8x', lbl: 'IBJJF Open Medalist' },
                    { num: '3rd', lbl: 'Degree IBJJF Black Belt' }
                ],
                specialties: [
                    'Closed & Open Guard',
                    'Sweep Mechanics',
                    'Beginner Onboarding',
                    'Positional Escapes'
                ],
                achievements: [
                    'IBJJF Open Gold Medalist in Feather & Light Gi Divisions',
                    'Lead Curriculum Architect for Introduction to BJJ Fundamentals',
                    'Guided 400+ beginners to blue belt with injury-prevention protocols',
                    'National Federation Rules & Referee Certification Panelist'
                ],
                schedule: [
                    { days: 'Mon / Wed / Fri', time: '06:00 PM - 07:15 PM', cls: 'Introduction to BJJ (Gi Fundamentals)' },
                    { days: 'Tue / Thu', time: '07:00 PM - 08:30 PM', cls: 'Open Guard & Sweep Mechanics' },
                    { days: 'Saturday', time: '10:00 AM - 11:30 AM', cls: 'Belt Promotion & Positional Drilling' }
                ]
            },
            'rahul-verma': {
                name: 'RAHUL VERMA',
                role: 'No-Gi Coach',
                rank: '2nd Deg. Black Belt',
                img: 'assets/images/coach5.jpg',
                imgClass: '',
                lineage: 'ADCC & IBJJF No-Gi Specialist',
                academy: 'Mumbai Submissions & Combat',
                division: 'No-Gi & Submission Grappling',
                bio: 'Known for relentless pace and high-percentage submission chains, Coach Rahul Verma directs BJJ India\'s No-Gi competition program, bridging freestyle wrestling takedowns with modern leg-lock and back-attack systems.',
                metrics: [
                    { num: '12+', lbl: 'Years on the Mats' },
                    { num: '22', lbl: 'Sub-Only Tournament Finishes' },
                    { num: '2nd', lbl: 'Degree Black Belt' }
                ],
                specialties: [
                    'Wrestling Takedowns',
                    'Front Headlock Chokes',
                    'Leg-Lock Defense & Entries',
                    'EBI Overtime Strategy'
                ],
                achievements: [
                    'ADCC Asia-Oceania Trials Quarterfinalist & National No-Gi Champion',
                    'Head No-Gi Strategist for Professional Submission Grappling Division',
                    '22 career tournament submission victories across Gi & No-Gi rulesets',
                    'Co-Lead Coach for Coed Competition & Takedown Clinics'
                ],
                schedule: [
                    { days: 'Mon / Wed / Fri', time: '07:30 PM - 09:00 PM', cls: 'Professional No-Gi Submission Grappling' },
                    { days: 'Tue / Thu', time: '06:00 PM - 07:30 PM', cls: 'Takedowns, Scrambles & Back Control' },
                    { days: 'Saturday', time: '05:00 PM - 06:30 PM', cls: 'Sub-Only & EBI Overtime Live Rounds' }
                ]
            },
            'ananya-sen': {
                name: 'PROF. ANANYA SEN',
                role: 'Youth & Gi Director',
                rank: 'Black Belt \u2022 IBJJF',
                img: 'assets/images/coach-ananya-crop.jpg',
                imgClass: 'bjj-trainer-img--ananya',
                lineage: 'IBJJF Certified Black Belt',
                academy: 'Spartans Combat Club & South Hub',
                division: 'Women\'s BJJ & Youth Pathways',
                bio: 'A pioneer for women\'s grappling and structured youth martial arts in India, Prof. Ananya Sen directs ego-free onboarding, situational self-defense, and discipline-first teen competition pathways.',
                metrics: [
                    { num: '11+', lbl: 'Years on the Mats' },
                    { num: '300+', lbl: 'Youth & Women Mentored' },
                    { num: '1st', lbl: 'Degree IBJJF Black Belt' }
                ],
                specialties: [
                    'Women\'s Self-Defense',
                    'Teen Discipline & Anti-Bullying',
                    'Leverage & Guard Retention',
                    'Competition Confidence'
                ],
                achievements: [
                    'Director of BJJ India\'s National Women\'s & Youth Academy',
                    'Asian Open Gi Podium Finisher & National Women\'s Champion',
                    'SafeSport & Youth Athletic Development Certified Instructor',
                    'Architect of age-tiered BJJ For Teens & Women\'s BJJ tracks'
                ],
                schedule: [
                    { days: 'Tue / Thu / Sat', time: '04:30 PM - 05:45 PM', cls: 'BJJ For Teens & Youth Development' },
                    { days: 'Mon / Wed / Fri', time: '05:30 PM - 06:45 PM', cls: 'Women\'s BJJ & Self-Defense' },
                    { days: 'Saturday', time: '11:30 AM - 01:00 PM', cls: 'All-Female Open Mat & Technical Q&A' }
                ]
            }
        };

        function createCoachEl(tag, className, text) {
            const el = document.createElement(tag);
            if (className) el.className = className;
            if (text !== undefined && text !== null) el.textContent = text;
            return el;
        }

        function renderCoach(coachId, scrollToView) {
            const resolvedId = coachesData[coachId] ? coachId : 'vikram-rao';
            const data = coachesData[resolvedId];

            document.querySelectorAll('.bjj-comp-switch-btn[data-coach], .bjj-trainer-dir-btn[data-coach]').forEach(function (btn) {
                btn.classList.toggle('active', btn.getAttribute('data-coach') === resolvedId);
            });

            const imgEl = document.getElementById('bjjCoachImg');
            if (imgEl) {
                imgEl.src = resolveAssetUrl(data.img);
                imgEl.alt = data.name;
                imgEl.className = 'bjj-trainer-spotlight-img' + (data.imgClass ? ' ' + data.imgClass : '');
            }

            const rankEl = document.getElementById('bjjCoachRankText');
            if (rankEl) rankEl.textContent = data.rank;

            const lineageEl = document.getElementById('bjjCoachLineage');
            if (lineageEl) lineageEl.textContent = data.lineage;

            const academyEl = document.getElementById('bjjCoachAcademy');
            if (academyEl) academyEl.textContent = data.academy;

            const divEl = document.getElementById('bjjCoachDivision');
            if (divEl) divEl.textContent = data.division;

            const roleTagEl = document.getElementById('bjjCoachRoleTag');
            if (roleTagEl) {
                roleTagEl.textContent = '';
                roleTagEl.appendChild(createCoachEl('span', 'bjj-tag-dot'));
                roleTagEl.appendChild(document.createTextNode(' ' + data.role));
            }

            const nameEl = document.getElementById('bjjCoachName');
            if (nameEl) nameEl.textContent = data.name;

            const bioEl = document.getElementById('bjjCoachBio');
            if (bioEl) bioEl.textContent = data.bio;

            const metricsEl = document.getElementById('bjjCoachMetrics');
            if (metricsEl) {
                metricsEl.textContent = '';
                data.metrics.forEach(function (m) {
                    const card = createCoachEl('div', 'bjj-trainer-metric-card');
                    card.appendChild(createCoachEl('div', 'bjj-trainer-metric-num', m.num));
                    card.appendChild(createCoachEl('div', 'bjj-trainer-metric-lbl', m.lbl));
                    metricsEl.appendChild(card);
                });
            }

            const specEl = document.getElementById('bjjCoachSpecialties');
            if (specEl) {
                specEl.textContent = '';
                data.specialties.forEach(function (s) {
                    specEl.appendChild(createCoachEl('span', 'bjj-trainer-tag', s));
                });
            }

            const achEl = document.getElementById('bjjCoachAchievements');
            if (achEl) {
                achEl.textContent = '';
                data.achievements.forEach(function (a) {
                    achEl.appendChild(createCoachEl('li', '', a));
                });
            }

            const schedEl = document.getElementById('bjjCoachSchedule');
            if (schedEl) {
                schedEl.textContent = '';
                data.schedule.forEach(function (row) {
                    const r = createCoachEl('div', 'bjj-trainer-sched-row');
                    r.appendChild(createCoachEl('span', 'bjj-trainer-sched-days', row.days));
                    r.appendChild(createCoachEl('span', 'bjj-trainer-sched-time', row.time));
                    r.appendChild(createCoachEl('span', 'bjj-trainer-sched-class', row.cls));
                    schedEl.appendChild(r);
                });
            }

            if (scrollToView) {
                const section = document.getElementById('bjjCoachSpotlightSection');
                if (section) {
                    const headerEl = document.querySelector('.bjj-header');
                    const offset = headerEl ? headerEl.offsetHeight + 12 : 80;
                    const top = section.getBoundingClientRect().top + window.pageYOffset - offset;
                    window.scrollTo({ top: top, behavior: 'smooth' });
                }
            }
        }

        const coachParams = new URLSearchParams(window.location.search);
        renderCoach(coachParams.get('coach') || 'vikram-rao', false);

        document.querySelectorAll('.bjj-comp-switch-btn[data-coach], .bjj-trainer-dir-btn[data-coach]').forEach(function (btn) {
            btn.addEventListener('click', function () {
                const targetCoach = btn.getAttribute('data-coach');
                if (targetCoach) {
                    const isDirectoryBtn = btn.classList.contains('bjj-trainer-dir-btn');
                    renderCoach(targetCoach, isDirectoryBtn);
                    if (window.history && window.history.replaceState) {
                        window.history.replaceState(null, '', '?coach=' + encodeURIComponent(targetCoach));
                    }
                }
            });
        });
    }

    // Register PWA Service Worker
    if ('serviceWorker' in navigator && (window.location.protocol === 'https:' || window.location.hostname === 'localhost' || window.location.hostname === '127.0.0.1')) {
        window.addEventListener('load', function () {
            navigator.serviceWorker.register('./sw.js').catch(function () {});
        });
    }
});
