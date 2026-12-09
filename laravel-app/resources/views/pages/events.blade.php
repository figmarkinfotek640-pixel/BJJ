@extends('layouts.app')

@section('title', 'Competitions | BJJ India Associates')

@section('content')

        <!-- Page Banner Hero with Background Image -->
        <section class="bjj-hero bjj-hero-bg-events">
            <div class="bjj-container">
                <div class="bjj-hero-content">
                    <div class="bjj-hero-badge">
                        <span class="bjj-badge bjj-badge-accent">National Circuit 2026&ndash;2027 &bull; IBJJF Sanctioned</span>
                    </div>
                    <h1 class="bjj-hero-title">SANCTIONED <span>COMPETITIONS</span></h1>
                    <p class="bjj-hero-lead">
                        Explore upcoming IBJJF-regulated competitions open for registration alongside completed championship editions, finalized brackets, and verified podium records.
                    </p>
                </div>
            </div>
        </section>

        <!-- Competition Filter Toolbar & Upcoming Competitions -->
        <section class="bjj-section bjj-section-bg-secondary">
            <div class="bjj-container">
                <!-- Interactive Status Filter Navigation -->
                <div class="bjj-filter-nav bjj-comp-filter-wrap bjj-reveal" id="bjjCompFilters" role="tablist" aria-label="Filter competitions by status">
                    <button type="button" class="bjj-filter-btn active" data-comp-filter="all">All Competitions</button>
                    <button type="button" class="bjj-filter-btn" data-comp-filter="upcoming">Upcoming Competitions</button>
                    <button type="button" class="bjj-filter-btn" data-comp-filter="ended">Ended Competitions</button>
                </div>

                <!-- UPCOMING COMPETITIONS GROUP -->
                <div class="bjj-comp-group" data-comp-group="upcoming">
                    <div class="bjj-section-header bjj-reveal">
                        <span class="bjj-section-tag"><span class="bjj-tag-dot"></span> Official Fight Calendar</span>
                        <h2 class="bjj-section-title">UPCOMING <span>COMPETITIONS</span></h2>
                        <p class="bjj-lead">
                            Sanctioned 2026&ndash;2027 national dual meets and championship brackets under official IBJJF &amp; ADCC rulesets.
                        </p>
                    </div>

                    <!-- Featured Main Event Headliner -->
                    <article class="bjj-fight-headliner bjj-reveal">
                        <div class="bjj-fight-headliner-body">
                            <div class="bjj-fight-headliner-top">
                                <span class="bjj-fight-live-pill">Main Event &bull; Registration Open</span>
                                <span class="bjj-fight-date-tag">Dec 18&ndash;20, 2026</span>
                            </div>

                            <div class="bjj-fight-versus">
                                <span>Spartans Combat Club</span>
                                <span class="bjj-vs-chip">VS</span>
                                <span>Alliance Jiu-Jitsu India</span>
                            </div>

                            <h3 class="bjj-fight-headliner-title">National BJJ Open: Spartans <span class="bjj-title-vs">vs.</span> Alliance</h3>
                            <p class="bjj-fight-headliner-desc">
                                Flagship 5-bout inter-club championship dual across Gi &amp; No-Gi divisions with certified IBJJF referees, ringside medical staff, and digital live brackets.
                            </p>

                            <div class="bjj-fight-headliner-footer">
                                <div class="bjj-fight-venue">
                                    <span>Venue</span>
                                    <strong>Indira Gandhi Indoor Stadium, New Delhi</strong>
                                </div>
                                <a href="{{ route('competitions.show', 'national-bjj-open-2026') }}" class="bjj-btn bjj-btn-accent">View Brackets &amp; Clubs &rarr;</a>
                            </div>
                        </div>
                        <div class="bjj-fight-headliner-media">
                            <img src="{{ asset('assets/images/banner (2).jpg') }}" alt="National BJJ Open 2026" class="bjj-fight-headliner-img" loading="lazy" decoding="async">
                        </div>
                    </article>

                    <!-- Upcoming Fight Ticket List -->
                    <div class="bjj-fight-tickets">
                        @foreach($upcoming->skip(1) as $comp)
                            <article class="bjj-fight-ticket bjj-reveal">
                                <div class="bjj-fight-ticket-date">
                                    <span class="bjj-ticket-day">{{ $comp->start_date->format('d') }}</span>
                                    <span class="bjj-ticket-month">{{ strtoupper($comp->start_date->format('M')) }}</span>
                                    <span class="bjj-ticket-year">{{ $comp->start_date->format('Y') }}</span>
                                </div>
                                <div class="bjj-fight-ticket-thumb">
                                    <img src="{{ asset($comp->banner_image ?? 'assets/images/bjj8.jpg') }}" alt="{{ $comp->title }}" loading="lazy" decoding="async">
                                </div>
                                <div class="bjj-fight-ticket-info">
                                    <div class="bjj-fight-ticket-meta">
                                        @if($comp->status_badge)
                                            <span class="bjj-ticket-status {{ str_contains(strtolower($comp->status_badge), 'sub') ? 'bjj-ticket-status-red' : '' }}">{{ $comp->status_badge }}</span>
                                        @endif
                                        @if($comp->matchup_label)
                                            <span class="bjj-ticket-matchup">{{ $comp->matchup_label }}</span>
                                        @endif
                                    </div>
                                    <h3 class="bjj-fight-ticket-title">
                                        {!! str_replace(['vs.', 'VS.'], '<span class="bjj-title-vs">vs.</span>', e($comp->title)) !!}
                                    </h3>
                                    <p class="bjj-fight-ticket-sub">
                                        {{ $comp->venue }}, {{ $comp->city }}
                                    </p>
                                </div>
                                <div class="bjj-fight-ticket-action">
                                    <a href="{{ route('competitions.show', $comp->slug) }}" class="bjj-btn bjj-btn-primary bjj-btn-sm">View Details &rarr;</a>
                                </div>
                            </article>
                        @endforeach
                    </div>
                </div>
            </div>
        </section>

        <!-- ENDED COMPETITIONS ARCHIVE GROUP -->
        <section class="bjj-section bjj-section-bg-dark-grid bjj-comp-group" data-comp-group="ended">
            <div class="bjj-container">
                <div class="bjj-section-header bjj-reveal">
                    <span class="bjj-section-tag"><span class="bjj-tag-dot"></span> Completed Archive</span>
                    <h2 class="bjj-section-title bjj-text-light">ENDED <span>COMPETITIONS</span></h2>
                    <p class="bjj-lead bjj-text-accent">
                        Official dual-meet scorecards, verified winning clubs, and archived championship match records.
                    </p>
                </div>

                <div class="bjj-scorecards-grid">
                    <!-- Ended 1 -->
                    <article class="bjj-scorecard bjj-reveal">
                        <div class="bjj-scorecard-media">
                            <img src="{{ asset('assets/images/banner3.jpg') }}" alt="All-India Summer Grappling Open 2026" class="bjj-scorecard-img-top" loading="lazy" decoding="async">
                            <span class="bjj-scorecard-stamp">Final &bull; Aug 22&ndash;23, 2026</span>
                        </div>
                        <div class="bjj-scorecard-body">
                            <h3 class="bjj-scorecard-title">Summer Grappling Open</h3>
                            <p class="bjj-scorecard-venue">Talkatora Indoor Stadium, New Delhi</p>

                            <div class="bjj-scoreboard-box">
                                <div class="bjj-scoreboard-team is-winner">
                                    <span class="bjj-scoreboard-tag">Winner</span>
                                    <strong>Spartans Combat</strong>
                                    <span class="bjj-scoreboard-pts">4</span>
                                </div>
                                <div class="bjj-scoreboard-sep">:</div>
                                <div class="bjj-scoreboard-team">
                                    <span class="bjj-scoreboard-tag">Finalist</span>
                                    <strong>Alliance India</strong>
                                    <span class="bjj-scoreboard-pts">2</span>
                                </div>
                            </div>

                            <p class="bjj-scorecard-summary">
                                Spartans Combat Club secured 3 submission finishes across the 6-bout national inter-club dual.
                            </p>
                            <a href="{{ route('competitions.show', 'summer-grappling-open-2026') }}" class="bjj-scorecard-link">View Full Bout Sheet &amp; Winners &rarr;</a>
                        </div>
                    </article>

                    <!-- Ended 2 -->
                    <article class="bjj-scorecard bjj-reveal">
                        <div class="bjj-scorecard-media">
                            <img src="{{ asset('assets/images/bjj10.jpg') }}" alt="Monsoon Coastal Grappling Classic 2026" class="bjj-scorecard-img-top" loading="lazy" decoding="async">
                            <span class="bjj-scorecard-stamp">Final &bull; Jul 18&ndash;19, 2026</span>
                        </div>
                        <div class="bjj-scorecard-body">
                            <h3 class="bjj-scorecard-title">Monsoon Coastal Classic</h3>
                            <p class="bjj-scorecard-venue">Peddem Indoor Stadium, Mapusa, Goa</p>

                            <div class="bjj-scoreboard-box">
                                <div class="bjj-scoreboard-team is-winner">
                                    <span class="bjj-scoreboard-tag">Winner</span>
                                    <strong>Alliance India</strong>
                                    <span class="bjj-scoreboard-pts">3</span>
                                </div>
                                <div class="bjj-scoreboard-sep">:</div>
                                <div class="bjj-scoreboard-team">
                                    <span class="bjj-scoreboard-tag">Finalist</span>
                                    <strong>Mumbai Sub</strong>
                                    <span class="bjj-scoreboard-pts">1</span>
                                </div>
                            </div>

                            <p class="bjj-scorecard-summary">
                                Alliance Jiu-Jitsu India took 3 of 4 coastal dual bouts across Gi weight brackets in Goa.
                            </p>
                            <a href="{{ route('competitions.show', 'monsoon-coastal-classic-2026') }}" class="bjj-scorecard-link">View Full Bout Sheet &amp; Winners &rarr;</a>
                        </div>
                    </article>

                    <!-- Ended 3 -->
                    <article class="bjj-scorecard bjj-reveal">
                        <div class="bjj-scorecard-media">
                            <img src="{{ asset('assets/images/bjj12.jpg') }}" alt="Spring National Trials and Gi Championship 2026" class="bjj-scorecard-img-top" loading="lazy" decoding="async">
                            <span class="bjj-scorecard-stamp">Final &bull; May 08&ndash;09, 2026</span>
                        </div>
                        <div class="bjj-scorecard-body">
                            <h3 class="bjj-scorecard-title">Spring National Trials Dual</h3>
                            <p class="bjj-scorecard-venue">Spartans Combat Club, New Delhi</p>

                            <div class="bjj-scoreboard-box">
                                <div class="bjj-scoreboard-team is-winner">
                                    <span class="bjj-scoreboard-tag">Winner</span>
                                    <strong>Guerilla BJJ</strong>
                                    <span class="bjj-scoreboard-pts">3</span>
                                </div>
                                <div class="bjj-scoreboard-sep">:</div>
                                <div class="bjj-scoreboard-team">
                                    <span class="bjj-scoreboard-tag">Finalist</span>
                                    <strong>Spartans Combat</strong>
                                    <span class="bjj-scoreboard-pts">1</span>
                                </div>
                            </div>

                            <p class="bjj-scorecard-summary">
                                Guerilla BJJ South Coast defeated host Spartans Combat Club 3&ndash;1 in the qualification dual.
                            </p>
                            <a href="{{ route('competitions.show', 'spring-national-trials-2026') }}" class="bjj-scorecard-link">View Full Bout Sheet &amp; Winners &rarr;</a>
                        </div>
                    </article>
                </div>
            </div>
        </section>

        <!-- Final Unified CTA Banner Section -->
        <section class="bjj-cta-section bjj-section-bg-secondary">
            <div class="bjj-container">
                <div class="bjj-cta-banner bjj-cta-banner-events bjj-reveal">
                    <div>
                        <span class="bjj-badge bjj-badge-accent">&#9733; Host A Competition &bull; Sanctioned Protocols</span>
                        <h2 class="bjj-h2 bjj-mt-md bjj-text-light">WANT TO HOST A SANCTIONED COMPETITION OR CHECK RESULTS?</h2>
                        <p class="bjj-text-accent bjj-mt-sm">
                            BJJ India Associates provides certified mat judges, electronic scoreboards, medical staffing, and verified bracket software. Strict IBJJF weigh-in protocols with zero weight tolerance apply to all competitions.
                        </p>
                    </div>
                    <div class="bjj-flex bjj-flex-wrap bjj-gap-sm">
                        <a href="{{ route('contact') }}" class="bjj-btn bjj-btn-accent bjj-btn-lg">Sanction a Competition &nearr;</a>
                        <a href="{{ route('competitions.show', 'summer-grappling-open-2026') }}" class="bjj-btn bjj-btn-outline-light bjj-btn-lg">View Past Competition Scores &nearr;</a>
                    </div>
                </div>
            </div>
        </section>
    
@endsection
