@extends('layouts.app')

@section('title', 'Our Trainers & Coaching Faculty | BJJ India Associates')

@section('content')
    @php
        $activeCoach = $spotlight ?? $coaches->first();
        $activeData = $activeCoach ? ($coachesPayload[$activeCoach->slug] ?? null) : null;
        $activeIndex = $activeCoach ? $coaches->search(fn ($c) => $c->slug === $activeCoach->slug) : 0;
        $regions = $coaches->pluck('gym.region')->filter()->map(fn ($r) => strtolower($r))->unique()->values();
    @endphp

    <!-- Trainers Detail Hero Banner -->
    <section class="bjj-hero bjj-hero-coaches">
        <div class="bjj-container">
            <div class="bjj-hero-content">
                <a href="{{ route('home') }}#coaches" class="bjj-comp-back-link">&larr; Back to Home Faculty</a>
                <div class="bjj-hero-badge">
                    <span class="bjj-badge bjj-badge-accent">&#9733; IBJJF Verified Coaching Faculty</span>
                </div>
                <h1 class="bjj-hero-title">OUR BLACK BELT <span>TRAINERS</span></h1>
                <p class="bjj-hero-lead">
                    Explore verified IBJJF black belt lineages, coaching credentials, home academies, and weekly mat schedules for every head instructor across India.
                </p>
                <div class="bjj-hero-actions bjj-mt-md">
                    <a href="#all-coaches" class="bjj-btn bjj-btn-accent">Browse Full Roster &darr;</a>
                    <a href="{{ route('contact') }}" class="bjj-btn bjj-btn-outline-light">Book Free Trial Class</a>
                </div>
                <div class="bjj-page-hero-stats">
                    <div class="bjj-page-hero-stat">
                        <strong>{{ $stats['coaches_count'] }} Black Belts</strong>
                        <span>Verified Head Coaches</span>
                    </div>
                    <div class="bjj-page-hero-stat">
                        <strong>{{ $stats['gyms_count'] }} Dojos</strong>
                        <span>Affiliated Academies</span>
                    </div>
                    <div class="bjj-page-hero-stat">
                        <strong>{{ $stats['schedules_count'] }} Sessions</strong>
                        <span>Weekly Mat Timetable</span>
                    </div>
                    <div class="bjj-page-hero-stat">
                        <strong>IBJJF</strong>
                        <span>Certified Lineage</span>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Region Filter & Trainer Selector Bar -->
    @if($coaches->isNotEmpty())
        <div class="bjj-comp-switcher-bar" id="bjjCoachSwitcher">
            <div class="bjj-container">
                <div class="bjj-trainer-toolbar">
                    <div class="bjj-trainer-toolbar-left">
                        <span class="bjj-comp-switcher-label">Region:</span>
                        <div class="bjj-trainer-region-pills" role="tablist" aria-label="Filter trainers by region">
                            <button type="button" class="bjj-comp-switch-btn active" data-region-filter="all" aria-selected="true">All Regions</button>
                            @foreach($regions as $region)
                                <button type="button" class="bjj-comp-switch-btn" data-region-filter="{{ $region }}" aria-selected="false">{{ ucfirst($region) }}</button>
                            @endforeach
                        </div>
                    </div>

                    <div class="bjj-trainer-toolbar-right">
                        <span class="bjj-trainer-count-badge" id="bjjCoachCountBadge">Showing {{ $coaches->count() }} of {{ $coaches->count() }}</span>
                        <div class="bjj-trainer-combobox" id="bjjCoachCombobox">
                            <div class="bjj-trainer-combo-input-wrap">
                                <span class="bjj-trainer-combo-icon" aria-hidden="true">&#128269;</span>
                                <input
                                    type="text"
                                    id="bjjCoachSearchInput"
                                    class="bjj-trainer-combo-input"
                                    placeholder="Search trainer, city, or specialty..."
                                    autocomplete="off"
                                    role="combobox"
                                    aria-autocomplete="list"
                                    aria-expanded="false"
                                    aria-controls="bjjCoachSuggestions"
                                    aria-label="Search trainers with suggestions"
                                >
                                <button
                                    type="button"
                                    id="bjjCoachSearchClear"
                                    class="bjj-trainer-combo-clear"
                                    aria-label="Clear search"
                                    hidden
                                >&times;</button>
                            </div>
                            <div
                                id="bjjCoachSuggestions"
                                class="bjj-trainer-suggestions"
                                role="listbox"
                                aria-label="Trainer suggestions"
                                hidden
                            ></div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    @endif

    <!-- Section 1: Featured Trainer Detail Spotlight -->
    @if($activeData)
        <section class="bjj-section bjj-section-bg-secondary" id="bjjCoachSpotlightSection">
            <div class="bjj-container">
                <div class="bjj-trainer-spotlight" id="bjjCoachSpotlight">
                    <!-- Left: Framed Portrait & Lineage Summary -->
                    <div class="bjj-trainer-spotlight-media">
                        <div class="bjj-trainer-spotlight-frame">
                            <img
                                src="{{ $activeData['image_url'] }}"
                                alt="{{ $activeData['name'] }}"
                                id="bjjCoachImg"
                                class="bjj-trainer-spotlight-img {{ $activeData['image_class'] }}"
                                decoding="async"
                            >
                            <span class="bjj-trainer-rank" id="bjjCoachRankBadge">
                                <span class="bjj-trainer-belt-bar" aria-hidden="true"></span>
                                <span id="bjjCoachRankText">{{ $activeData['belt_rank'] }}</span>
                            </span>
                        </div>

                        <div class="bjj-trainer-lineage-box">
                            <div class="bjj-trainer-lineage-row">
                                <span class="bjj-trainer-lineage-lbl">Lineage</span>
                                <span class="bjj-trainer-lineage-val" id="bjjCoachLineage">{{ $activeData['lineage'] }}</span>
                            </div>
                            <div class="bjj-trainer-lineage-row">
                                <span class="bjj-trainer-lineage-lbl">Home Academy</span>
                                <span class="bjj-trainer-lineage-val" id="bjjCoachAcademy">{{ $activeData['gym_label'] }}</span>
                            </div>
                            <div class="bjj-trainer-lineage-row">
                                <span class="bjj-trainer-lineage-lbl">Primary Focus</span>
                                <span class="bjj-trainer-lineage-val" id="bjjCoachDivision">{{ $activeData['title'] }}</span>
                            </div>
                        </div>
                    </div>

                    <!-- Right: Full Profile, Metrics, Achievements & Schedule -->
                    <div class="bjj-trainer-spotlight-body">
                        <div class="bjj-trainer-spotlight-topbar">
                            <span class="bjj-section-tag" id="bjjCoachRoleTag">
                                <span class="bjj-tag-dot"></span> {{ $activeData['title'] }}
                            </span>
                            <div class="bjj-trainer-spotlight-pager">
                                <button type="button" class="bjj-trainer-nav-btn" id="bjjCoachPrevBtn" aria-label="Previous trainer">&lsaquo;</button>
                                <span class="bjj-trainer-pager-label" id="bjjCoachPagerLabel">{{ ($activeIndex !== false ? $activeIndex + 1 : 1) }} / {{ $coaches->count() }}</span>
                                <button type="button" class="bjj-trainer-nav-btn" id="bjjCoachNextBtn" aria-label="Next trainer">&rsaquo;</button>
                            </div>
                        </div>

                        <h2 class="bjj-trainer-spotlight-name" id="bjjCoachName">{{ strtoupper($activeData['name']) }}</h2>
                        <p class="bjj-trainer-spotlight-bio" id="bjjCoachBio">
                            {{ $activeData['bio'] }}
                        </p>

                        <!-- Career Metrics -->
                        <div class="bjj-trainer-metrics" id="bjjCoachMetrics">
                            @foreach($activeData['metrics'] as $metric)
                                <div class="bjj-trainer-metric-card">
                                    <div class="bjj-trainer-metric-num">{{ $metric['num'] }}</div>
                                    <div class="bjj-trainer-metric-lbl">{{ $metric['lbl'] }}</div>
                                </div>
                            @endforeach
                        </div>

                        <!-- Credentials & Honors -->
                        <div class="bjj-trainer-block">
                            <h3 class="bjj-trainer-block-title">Credentials &amp; Achievements</h3>
                            <ul class="bjj-trainer-achievements" id="bjjCoachAchievements">
                                @forelse($activeData['achievements'] as $achievement)
                                    <li>{{ $achievement }}</li>
                                @empty
                                    <li>IBJJF Verified Black Belt Instructor</li>
                                @endforelse
                            </ul>
                        </div>

                        <!-- Weekly Teaching Schedule -->
                        <div class="bjj-trainer-block">
                            <h3 class="bjj-trainer-block-title">Weekly Mat Schedule</h3>
                            <div class="bjj-trainer-schedule" id="bjjCoachSchedule">
                                @forelse($activeData['schedules'] as $sched)
                                    <div class="bjj-trainer-sched-row">
                                        <span class="bjj-trainer-sched-days">{{ $sched['day'] }}</span>
                                        <span class="bjj-trainer-sched-time">{{ $sched['time'] }}</span>
                                        <span class="bjj-trainer-sched-class">{{ $sched['course'] }} &bull; {{ $sched['room'] }}</span>
                                    </div>
                                @empty
                                    <div class="bjj-trainer-sched-row">
                                        <span class="bjj-trainer-sched-days">By Appointment</span>
                                        <span class="bjj-trainer-sched-time">Mon &ndash; Sat</span>
                                        <span class="bjj-trainer-sched-class">Private Mentorship &amp; Seminars at {{ $activeData['gym_name'] }}</span>
                                    </div>
                                @endforelse
                            </div>
                        </div>

                        <!-- Profile CTAs -->
                        <div class="bjj-trainer-spotlight-actions">
                            <a href="{{ route('contact') }}" class="bjj-btn bjj-btn-primary">Book Trial with Coach <span class="bjj-arrow-icon">&nearr;</span></a>
                            <a href="{{ route('courses') }}" class="bjj-btn bjj-btn-outline">View Training Programs &rarr;</a>
                        </div>
                    </div>
                </div>
            </div>
        </section>
    @endif

    <!-- Section 2: Full Coaching Roster Directory -->
    <section class="bjj-trainers-dark-section" id="all-coaches">
        <div class="bjj-container">
            <div class="bjj-trainers-header bjj-reveal">
                <span class="bjj-trainers-script-tag">Complete Roster</span>
                <h2 class="bjj-trainers-title">ALL BLACK BELT <span>COACHES</span></h2>
                <p class="bjj-trainers-sub">
                    Filter by region or search above, then click any instructor card to inspect their full biography, IBJJF credentials, and weekly timetable.
                </p>
            </div>

            <div class="bjj-trainers-grid bjj-trainers-grid--roster bjj-reveal" id="bjjTrainerDirectory">
                @foreach($coaches as $coach)
                    @php
                        $isActive = $activeCoach && $activeCoach->slug === $coach->slug;
                        $isAnanya = str_contains((string) $coach->image_path, 'ananya');
                        $coachRegion = strtolower((string) ($coach->gym?->region ?? 'all'));
                        $searchBlob = strtolower(trim($coach->name . ' ' . $coach->title . ' ' . $coach->belt_rank . ' ' . $coach->lineage . ' ' . ($coach->gym?->name ?? '') . ' ' . ($coach->gym?->city ?? '')));
                    @endphp
                    <button
                        type="button"
                        class="bjj-trainer-card bjj-trainer-dir-btn {{ $isActive ? 'active' : '' }}"
                        data-coach="{{ $coach->slug }}"
                        data-region="{{ $coachRegion }}"
                        data-search="{{ $searchBlob }}"
                        aria-label="View {{ $coach->name }} details"
                    >
                        <img
                            src="{{ asset($coach->image_path ?: 'assets/images/coach1.jpg') }}"
                            alt="{{ $coach->name }}"
                            class="bjj-trainer-img {{ $isAnanya ? 'bjj-trainer-img--ananya' : '' }}"
                            loading="lazy"
                            decoding="async"
                        >
                        <div class="bjj-trainer-overlay"></div>
                        <span class="bjj-trainer-rank">
                            <span class="bjj-trainer-belt-bar" aria-hidden="true"></span>
                            {{ $coach->belt_rank }}
                        </span>
                        <div class="bjj-trainer-info">
                            <div class="bjj-trainer-role">{{ $coach->title }}</div>
                            <h3 class="bjj-trainer-name">{{ strtoupper($coach->name) }}</h3>
                            <div class="bjj-trainer-meta">
                                <span>{{ $coach->gym?->city ?? 'India' }} &bull; {{ $coach->lineage }}</span>
                                <span class="bjj-trainer-cta">View Bio <span class="bjj-arrow-icon">&uarr;</span></span>
                            </div>
                        </div>
                    </button>
                @endforeach
            </div>

            <div class="bjj-trainer-empty" id="bjjTrainerEmptyState" hidden>
                <p>No trainers matched your current search or region filter.</p>
                <button type="button" class="bjj-btn bjj-btn-accent" id="bjjTrainerResetFilters">Reset Filters</button>
            </div>
        </div>
    </section>
@endsection

@push('scripts')
<script>
    window.__BJJ_COACHES_PAYLOAD__ = @json($coachesPayload);

    document.addEventListener('DOMContentLoaded', function () {
        const coachesMap = window.__BJJ_COACHES_PAYLOAD__ || {};
        const allSlugs = Object.keys(coachesMap);
        if (!allSlugs.length) return;

        let currentSlug = @json($activeCoach?->slug ?? $coaches->first()?->slug);
        let activeRegion = 'all';
        let filteredSlugs = allSlugs.slice();
        let highlightedIndex = -1;

        const comboboxEl = document.getElementById('bjjCoachCombobox');
        const searchInput = document.getElementById('bjjCoachSearchInput');
        const clearBtn = document.getElementById('bjjCoachSearchClear');
        const suggestionsEl = document.getElementById('bjjCoachSuggestions');
        const countBadge = document.getElementById('bjjCoachCountBadge');
        const emptyState = document.getElementById('bjjTrainerEmptyState');
        const resetBtn = document.getElementById('bjjTrainerResetFilters');
        const prevBtn = document.getElementById('bjjCoachPrevBtn');
        const nextBtn = document.getElementById('bjjCoachNextBtn');
        const pagerLabel = document.getElementById('bjjCoachPagerLabel');
        const dirCards = Array.from(document.querySelectorAll('.bjj-trainer-dir-btn[data-coach]'));

        function createEl(tag, className, text) {
            const el = document.createElement(tag);
            if (className) el.className = className;
            if (text !== undefined && text !== null) el.textContent = text;
            return el;
        }

        function wordsStartWith(text, query) {
            if (!text || !query) return false;
            const tokens = String(text).toLowerCase().split(/[\s,.\-–—•/|()]+/).filter(Boolean);
            return tokens.some(function (token) {
                return token.indexOf(query) === 0;
            });
        }

        function getMatchingSuggestions(query) {
            const q = (query || '').trim().toLowerCase();
            if (!q) return filteredSlugs.slice();

            const queryWords = q.split(/\s+/).filter(Boolean);
            const scored = [];

            filteredSlugs.forEach(function (slug) {
                const c = coachesMap[slug];
                if (!c) return;

                const nameStr = String(c.name || '');
                const cityGymStr = [c.gym_city, c.gym_name].filter(Boolean).join(' ');
                const roleStr = [c.title, c.belt_rank, c.lineage, (c.achievements || []).join(' ')].filter(Boolean).join(' ');
                const combined = [nameStr, cityGymStr, roleStr].join(' ');

                const allWordsMatch = queryWords.every(function (qw) {
                    return wordsStartWith(combined, qw);
                });
                if (!allWordsMatch) return;

                let score = 3;
                if (nameStr.toLowerCase().indexOf(q) === 0) {
                    score = 0;
                } else if (wordsStartWith(nameStr, queryWords[0])) {
                    score = 1;
                } else if (wordsStartWith(cityGymStr, queryWords[0])) {
                    score = 2;
                }

                scored.push({ slug: slug, score: score });
            });

            scored.sort(function (a, b) {
                return a.score - b.score;
            });

            return scored.map(function (item) { return item.slug; });
        }

        function closeSuggestions() {
            if (suggestionsEl) suggestionsEl.hidden = true;
            if (searchInput) searchInput.setAttribute('aria-expanded', 'false');
            highlightedIndex = -1;
        }

        function renderSuggestions() {
            if (!suggestionsEl || !searchInput) return;
            const query = searchInput.value;
            if (clearBtn) clearBtn.hidden = !query.length;

            const matches = getMatchingSuggestions(query);
            suggestionsEl.textContent = '';

            if (!matches.length) {
                suggestionsEl.appendChild(createEl('div', 'bjj-trainer-suggestion-empty', 'No trainers match "' + query.trim() + '"'));
                suggestionsEl.hidden = false;
                searchInput.setAttribute('aria-expanded', 'true');
                highlightedIndex = -1;
                return;
            }

            matches.forEach(function (slug, idx) {
                const c = coachesMap[slug];
                const btn = document.createElement('button');
                btn.type = 'button';
                btn.className = 'bjj-trainer-suggestion-item'
                    + (slug === currentSlug ? ' is-selected' : '')
                    + (idx === highlightedIndex ? ' is-highlighted' : '');
                btn.setAttribute('role', 'option');
                btn.setAttribute('data-suggest-slug', slug);

                const avatar = document.createElement('img');
                avatar.src = c.image_url;
                avatar.alt = c.name;
                avatar.className = 'bjj-trainer-suggestion-avatar';

                const meta = createEl('div', 'bjj-trainer-suggestion-meta');
                meta.appendChild(createEl('div', 'bjj-trainer-suggestion-name', c.name));
                meta.appendChild(createEl('div', 'bjj-trainer-suggestion-sub', (c.gym_city || 'India') + ' \u2022 ' + c.title));

                btn.appendChild(avatar);
                btn.appendChild(meta);

                btn.addEventListener('click', function () {
                    renderCoachProfile(slug, false);
                    searchInput.value = '';
                    if (clearBtn) clearBtn.hidden = true;
                    closeSuggestions();
                });

                suggestionsEl.appendChild(btn);
            });

            suggestionsEl.hidden = false;
            searchInput.setAttribute('aria-expanded', 'true');
        }

        function renderCoachProfile(slug, scrollToSpotlight) {
            const fallbackSlug = filteredSlugs[0] || allSlugs[0];
            const data = coachesMap[slug] || coachesMap[fallbackSlug];
            if (!data) return;
            currentSlug = data.slug;

            dirCards.forEach(function (btn) {
                btn.classList.toggle('active', btn.getAttribute('data-coach') === data.slug);
            });

            const activeList = filteredSlugs.length ? filteredSlugs : allSlugs;
            const idx = activeList.indexOf(data.slug);
            if (pagerLabel && idx !== -1) {
                pagerLabel.textContent = (idx + 1) + ' / ' + activeList.length;
            }

            const imgEl = document.getElementById('bjjCoachImg');
            if (imgEl) {
                imgEl.src = data.image_url;
                imgEl.alt = data.name;
                imgEl.className = 'bjj-trainer-spotlight-img' + (data.image_class ? ' ' + data.image_class : '');
            }

            const rankEl = document.getElementById('bjjCoachRankText');
            if (rankEl) rankEl.textContent = data.belt_rank;

            const lineageEl = document.getElementById('bjjCoachLineage');
            if (lineageEl) lineageEl.textContent = data.lineage;

            const academyEl = document.getElementById('bjjCoachAcademy');
            if (academyEl) academyEl.textContent = data.gym_label;

            const divEl = document.getElementById('bjjCoachDivision');
            if (divEl) divEl.textContent = data.title;

            const roleTagEl = document.getElementById('bjjCoachRoleTag');
            if (roleTagEl) {
                roleTagEl.textContent = '';
                roleTagEl.appendChild(createEl('span', 'bjj-tag-dot'));
                roleTagEl.appendChild(document.createTextNode(' ' + data.title));
            }

            const nameEl = document.getElementById('bjjCoachName');
            if (nameEl) nameEl.textContent = data.name.toUpperCase();

            const bioEl = document.getElementById('bjjCoachBio');
            if (bioEl) bioEl.textContent = data.bio;

            const metricsEl = document.getElementById('bjjCoachMetrics');
            if (metricsEl) {
                metricsEl.textContent = '';
                (data.metrics || []).forEach(function (m) {
                    const card = createEl('div', 'bjj-trainer-metric-card');
                    card.appendChild(createEl('div', 'bjj-trainer-metric-num', m.num));
                    card.appendChild(createEl('div', 'bjj-trainer-metric-lbl', m.lbl));
                    metricsEl.appendChild(card);
                });
            }

            const achEl = document.getElementById('bjjCoachAchievements');
            if (achEl) {
                achEl.textContent = '';
                const items = (data.achievements && data.achievements.length)
                    ? data.achievements
                    : ['IBJJF Verified Black Belt Instructor'];
                items.forEach(function (a) {
                    achEl.appendChild(createEl('li', '', a));
                });
            }

            const schedEl = document.getElementById('bjjCoachSchedule');
            if (schedEl) {
                schedEl.textContent = '';
                if (data.schedules && data.schedules.length) {
                    data.schedules.forEach(function (row) {
                        const r = createEl('div', 'bjj-trainer-sched-row');
                        r.appendChild(createEl('span', 'bjj-trainer-sched-days', row.day));
                        r.appendChild(createEl('span', 'bjj-trainer-sched-time', row.time));
                        r.appendChild(createEl('span', 'bjj-trainer-sched-class', row.course + ' \u2022 ' + row.room));
                        schedEl.appendChild(r);
                    });
                } else {
                    const r = createEl('div', 'bjj-trainer-sched-row');
                    r.appendChild(createEl('span', 'bjj-trainer-sched-days', 'By Appointment'));
                    r.appendChild(createEl('span', 'bjj-trainer-sched-time', 'Mon \u2013 Sat'));
                    r.appendChild(createEl('span', 'bjj-trainer-sched-class', 'Private Mentorship & Seminars at ' + data.gym_name));
                    schedEl.appendChild(r);
                }
            }

            if (window.history && window.history.replaceState) {
                window.history.replaceState(null, '', '?coach=' + encodeURIComponent(data.slug));
            }

            if (scrollToSpotlight) {
                const section = document.getElementById('bjjCoachSpotlightSection');
                if (section) {
                    const headerEl = document.querySelector('.bjj-header');
                    const offset = headerEl ? headerEl.offsetHeight + 12 : 80;
                    const top = section.getBoundingClientRect().top + window.pageYOffset - offset;
                    window.scrollTo({ top: top, behavior: 'smooth' });
                }
            }
        }

        function applyRegionFilter() {
            filteredSlugs = allSlugs.filter(function (slug) {
                const c = coachesMap[slug];
                return activeRegion === 'all' || (c && c.gym_region === activeRegion);
            });

            let visibleCount = 0;
            dirCards.forEach(function (card) {
                const region = card.getAttribute('data-region') || 'all';
                const show = activeRegion === 'all' || region === activeRegion;
                card.style.display = show ? '' : 'none';
                card.hidden = !show;
                if (show) visibleCount += 1;
            });

            if (countBadge) {
                countBadge.textContent = 'Showing ' + visibleCount + ' of ' + dirCards.length;
            }
            if (emptyState) {
                emptyState.hidden = visibleCount > 0;
            }

            if (suggestionsEl && !suggestionsEl.hidden) {
                renderSuggestions();
            }

            if (filteredSlugs.length && filteredSlugs.indexOf(currentSlug) === -1) {
                renderCoachProfile(filteredSlugs[0], false);
            } else {
                const activeList = filteredSlugs.length ? filteredSlugs : allSlugs;
                const idx = activeList.indexOf(currentSlug);
                if (pagerLabel && idx !== -1) {
                    pagerLabel.textContent = (idx + 1) + ' / ' + activeList.length;
                }
            }
        }

        // Region filter pills
        document.querySelectorAll('[data-region-filter]').forEach(function (pill) {
            pill.addEventListener('click', function () {
                activeRegion = pill.getAttribute('data-region-filter') || 'all';
                document.querySelectorAll('[data-region-filter]').forEach(function (p) {
                    const isMatch = p === pill;
                    p.classList.toggle('active', isMatch);
                    p.setAttribute('aria-selected', isMatch ? 'true' : 'false');
                });
                applyRegionFilter();
            });
        });

        // Reset filters
        if (resetBtn) {
            resetBtn.addEventListener('click', function () {
                activeRegion = 'all';
                document.querySelectorAll('[data-region-filter]').forEach(function (p) {
                    const isAll = p.getAttribute('data-region-filter') === 'all';
                    p.classList.toggle('active', isAll);
                    p.setAttribute('aria-selected', isAll ? 'true' : 'false');
                });
                applyRegionFilter();
            });
        }

        // Search with suggestions combobox
        if (searchInput) {
            searchInput.addEventListener('focus', function () {
                highlightedIndex = -1;
                renderSuggestions();
            });

            searchInput.addEventListener('input', function () {
                highlightedIndex = 0;
                renderSuggestions();
            });

            searchInput.addEventListener('keydown', function (e) {
                const items = suggestionsEl ? Array.from(suggestionsEl.querySelectorAll('.bjj-trainer-suggestion-item')) : [];
                if (e.key === 'ArrowDown') {
                    e.preventDefault();
                    if (suggestionsEl && suggestionsEl.hidden) {
                        renderSuggestions();
                        return;
                    }
                    if (items.length) {
                        highlightedIndex = (highlightedIndex + 1) % items.length;
                        renderSuggestions();
                    }
                } else if (e.key === 'ArrowUp') {
                    e.preventDefault();
                    if (items.length) {
                        highlightedIndex = (highlightedIndex - 1 + items.length) % items.length;
                        renderSuggestions();
                    }
                } else if (e.key === 'Enter') {
                    if (items.length) {
                        e.preventDefault();
                        const targetBtn = items[highlightedIndex >= 0 ? highlightedIndex : 0];
                        if (targetBtn) targetBtn.click();
                    }
                } else if (e.key === 'Escape') {
                    closeSuggestions();
                    searchInput.blur();
                }
            });
        }

        if (clearBtn && searchInput) {
            clearBtn.addEventListener('click', function () {
                searchInput.value = '';
                clearBtn.hidden = true;
                highlightedIndex = -1;
                renderSuggestions();
                searchInput.focus();
            });
        }

        document.addEventListener('click', function (e) {
            if (comboboxEl && !comboboxEl.contains(e.target)) {
                closeSuggestions();
            }
        });

        // Prev / Next spotlight navigation
        if (prevBtn) {
            prevBtn.addEventListener('click', function () {
                const activeList = filteredSlugs.length ? filteredSlugs : allSlugs;
                const idx = activeList.indexOf(currentSlug);
                const prevIdx = (idx - 1 + activeList.length) % activeList.length;
                renderCoachProfile(activeList[prevIdx], false);
            });
        }

        if (nextBtn) {
            nextBtn.addEventListener('click', function () {
                const activeList = filteredSlugs.length ? filteredSlugs : allSlugs;
                const idx = activeList.indexOf(currentSlug);
                const nextIdx = (idx + 1) % activeList.length;
                renderCoachProfile(activeList[nextIdx], false);
            });
        }

        // Directory card clicks
        dirCards.forEach(function (btn) {
            btn.addEventListener('click', function () {
                const targetSlug = btn.getAttribute('data-coach');
                if (targetSlug) {
                    renderCoachProfile(targetSlug, true);
                }
            });
        });
    });
</script>
@endpush
