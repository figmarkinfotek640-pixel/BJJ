@extends('layouts.app')

@section('title', 'Our Gyms & Affiliated Academies | BJJ India Associates')

@section('content')

        <!-- Page Banner Hero with Dojo Photography -->
        <section class="bjj-hero bjj-hero-bg-gyms">
            <div class="bjj-container">
                <div class="bjj-hero-content">
                    <div class="bjj-hero-badge">
                        <span class="bjj-badge bjj-badge-accent">National Dojo Network &bull; IBJJF Accredited</span>
                    </div>
                    <h1 class="bjj-hero-title">OUR AFFILIATED <span>GYMS &amp; ACADEMIES</span></h1>
                    <p class="bjj-hero-lead">
                        Train across India's premier Brazilian Jiu-Jitsu dojos—equipped with Olympic spring-loaded
                        tatami mats, certified black belt instructors, and unified national mat access.
                    </p>
                    <div class="bjj-hero-actions bjj-mt-md">
                        <a href="#directory" class="bjj-btn bjj-btn-accent">Explore All Gyms &darr;</a>
                        <a href="{{ route('courses') }}" class="bjj-btn bjj-btn-outline-light">View Training Courses</a>
                    </div>
                    <div class="bjj-page-hero-stats">
                        <div class="bjj-page-hero-stat">
                            <strong>7 Dojos</strong>
                            <span>Sanctioned Academies</span>
                        </div>
                        <div class="bjj-page-hero-stat">
                            <strong>28,000+ sq ft</strong>
                            <span>Olympic Tatami Mats</span>
                        </div>
                        <div class="bjj-page-hero-stat">
                            <strong>6 Cities</strong>
                            <span>Pan-India Presence</span>
                        </div>
                        <div class="bjj-page-hero-stat">
                            <strong>All-Access</strong>
                            <span>Cross-Club Open Mats</span>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- Section 1: Flagship Headquarters Spotlight (Light Primary Surface) -->
        <section class="bjj-section bjj-section-bg-primary">
            <div class="bjj-container">
                <div class="bjj-gym-spotlight bjj-reveal">
                    <div class="bjj-gym-spotlight-media">
                        <img src="{{ asset('assets/images/img4.jpg') }}"
                            alt="Spartans Combat Club New Delhi Flagship BJJ Training Mats"
                            class="bjj-gym-spotlight-img" decoding="async" loading="lazy">
                        <div class="bjj-gym-spotlight-badge">
                            <div class="bjj-gym-spotlight-crest">
                                <img src="{{ asset('assets/images/clubs/club-spartans.jpg') }}" alt="Spartans Combat Club Crest" decoding="async" loading="lazy">
                                <div>
                                    <strong>National Flagship HQ</strong><br>
                                    <span>New Delhi &bull; IBJJF #IND-0428</span>
                                </div>
                            </div>
                            <span>#1 Seeded Club</span>
                        </div>
                    </div>

                    <div>
                        <span class="bjj-section-tag"><span class="bjj-tag-dot"></span> Headquarters Academy</span>
                        <h2 class="bjj-section-title bjj-mt-xs">SPARTANS COMBAT CLUB <span>&mdash; NEW DELHI</span></h2>
                        <p class="bjj-lead">
                            Plot 42, Sector 18, Institutional Area, New Delhi &bull; Head Coach: Prof. Vikram Rao
                        </p>
                        <p class="bjj-text-secondary">
                            Serving as the national training headquarters for BJJ India Associates, Spartans Combat Club
                            combines tournament-grade sub-flooring, wall-padded sparring zones, and structured daily
                            classes for adults, youth, women, and national competition squads.
                        </p>

                        <div class="bjj-gym-specs-grid">
                            <div class="bjj-gym-spec-box">
                                <strong>8,000 sq ft Tatami</strong>
                                <span>Dual Regulation Gi &amp; No-Gi Zones</span>
                            </div>
                            <div class="bjj-gym-spec-box">
                                <strong>Strength &amp; Recovery</strong>
                                <span>Kettlebell Bay, Mobility &amp; Ice Baths</span>
                            </div>
                            <div class="bjj-gym-spec-box">
                                <strong>Parent Viewing Lounge</strong>
                                <span>Live Mat View &amp; Pro Shop Desk</span>
                            </div>
                            <div class="bjj-gym-spec-box">
                                <strong>Open 7 Days a Week</strong>
                                <span>06:00 AM &ndash; 09:30 PM &bull; Loaner Gis Ready</span>
                            </div>
                        </div>

                        <div class="bjj-flex bjj-flex-wrap bjj-gap-md">
                            <a href="{{ route('contact') }}" class="bjj-btn bjj-btn-primary">Book Free HQ Visit &rarr;</a>
                            <a href="{{ route('courses') }}" class="bjj-btn bjj-btn-outline-dark">View Weekly Schedule</a>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- Section 2: Interactive Affiliated Gyms Directory (Warm Sand Surface) -->
        <section id="directory" class="bjj-section bjj-section-bg-secondary">
            <div class="bjj-container">
                <div class="bjj-section-header bjj-text-center bjj-reveal">
                    <span class="bjj-section-tag"><span class="bjj-tag-dot"></span> Affiliated Dojos</span>
                    <h2 class="bjj-section-title">FIND A <span>GYM NEAR YOU</span></h2>
                    <p class="bjj-lead">
                        Filter our sanctioned academies by region to inspect mat amenities, lead black belt coaches, and
                        schedule your complimentary trial session.
                    </p>
                </div>

                <!-- Interactive Region Filter Buttons -->
                <div class="bjj-filter-nav bjj-mb-xl bjj-reveal" id="bjjGymFilters" role="tablist"
                    aria-label="Filter gyms by region">
                    <button type="button" class="bjj-filter-btn active" data-gym-filter="all">All Gyms (7)</button>
                    <button type="button" class="bjj-filter-btn" data-gym-filter="north">North India</button>
                    <button type="button" class="bjj-filter-btn" data-gym-filter="west">West India</button>
                    <button type="button" class="bjj-filter-btn" data-gym-filter="south">South India</button>
                </div>

                <div class="bjj-gyms-grid bjj-reveal" id="bjjGymsGrid">
                    <!-- Gym 1: Spartans Combat Club (Flagship Featured Bento Card) -->
                    <article class="bjj-gym-card bjj-gym-card-featured" data-gym-region="north">
                        <div class="bjj-gym-media">
                            <img src="{{ asset('assets/images/bjj12.jpg') }}" alt="Spartans Combat Club New Delhi training floor"
                                class="bjj-gym-img" loading="lazy" decoding="async">
                            <div class="bjj-gym-media-overlay"></div>
                            <span class="bjj-gym-index-watermark" aria-hidden="true">01</span>
                            <span class="bjj-gym-region-chip"><span class="bjj-gym-region-dot"></span> North India &bull; HQ</span>
                        </div>
                        <div class="bjj-gym-body">
                            <div class="bjj-gym-crest-wrap">
                                <div class="bjj-gym-crest-medallion">
                                    <img src="{{ asset('assets/images/clubs/club-spartans.jpg') }}" alt="Spartans Combat Club logo"
                                        class="bjj-gym-crest-img" loading="lazy" decoding="async">
                                </div>
                                <div>
                                    <h3 class="bjj-gym-name">Spartans Combat Club</h3>
                                    <div class="bjj-gym-city">New Delhi &bull; National Headquarters</div>
                                </div>
                            </div>
                            <div class="bjj-gym-address">
                                <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M20 10c0 6-8 12-8 12s-8-6-8-12a8 8 0 0 1 16 0Z"/><circle cx="12" cy="10" r="3"/></svg>
                                <span>Plot 42, Sector 18, Institutional Area, New Delhi</span>
                            </div>
                            <p class="bjj-gym-desc">
                                Flagship national training center hosting adult Gi fundamentals, youth academy,
                                women-only self-defense, strength &amp; recovery bays, and national championship camps.
                            </p>
                            <div class="bjj-gym-telemetry">
                                <div class="bjj-gym-telemetry-cell">
                                    <span class="bjj-gym-telemetry-lbl">Mat Floor</span>
                                    <span class="bjj-gym-telemetry-val">8,000 sq ft</span>
                                </div>
                                <div class="bjj-gym-telemetry-cell">
                                    <span class="bjj-gym-telemetry-lbl">Head Coach</span>
                                    <span class="bjj-gym-telemetry-val">Prof. Vikram Rao</span>
                                </div>
                                <div class="bjj-gym-telemetry-cell">
                                    <span class="bjj-gym-telemetry-lbl">Schedule</span>
                                    <span class="bjj-gym-telemetry-val">7 Days Open</span>
                                </div>
                            </div>
                            <div class="bjj-gym-footer">
                                <span class="bjj-gym-perks">S&amp;C Zone &bull; Ice Baths &bull; Loaner Gi</span>
                                <a href="{{ route('contact') }}" class="bjj-gym-visit-btn">Book HQ Visit &nearr;</a>
                            </div>
                        </div>
                    </article>

                    <!-- Gym 2: Alliance Jiu-Jitsu India (Delhi NCR) -->
                    <article class="bjj-gym-card" data-gym-region="north">
                        <div class="bjj-gym-media">
                            <img src="{{ asset('assets/images/bjj4.webp') }}" alt="Alliance Jiu-Jitsu India Gurugram mats"
                                class="bjj-gym-img" loading="lazy" decoding="async">
                            <div class="bjj-gym-media-overlay"></div>
                            <span class="bjj-gym-index-watermark" aria-hidden="true">02</span>
                            <span class="bjj-gym-region-chip"><span class="bjj-gym-region-dot"></span> North India</span>
                        </div>
                        <div class="bjj-gym-body">
                            <div class="bjj-gym-crest-wrap">
                                <div class="bjj-gym-crest-medallion">
                                    <img src="{{ asset('assets/images/clubs/club-alliance.jpg') }}" alt="Alliance Jiu-Jitsu India logo"
                                        class="bjj-gym-crest-img" loading="lazy" decoding="async">
                                </div>
                                <div>
                                    <h3 class="bjj-gym-name">Alliance Jiu-Jitsu India</h3>
                                    <div class="bjj-gym-city">Gurugram &bull; Delhi NCR</div>
                                </div>
                            </div>
                            <div class="bjj-gym-address">
                                <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M20 10c0 6-8 12-8 12s-8-6-8-12a8 8 0 0 1 16 0Z"/><circle cx="12" cy="10" r="3"/></svg>
                                <span>Golf Course Road, Sector 43, Gurugram</span>
                            </div>
                            <p class="bjj-gym-desc">
                                Premier NCR academy specializing in technical Gi guard systems, corporate executive
                                morning sessions, and beginner fundamentals.
                            </p>
                            <div class="bjj-gym-telemetry">
                                <div class="bjj-gym-telemetry-cell">
                                    <span class="bjj-gym-telemetry-lbl">Mat Floor</span>
                                    <span class="bjj-gym-telemetry-val">4,200 sq ft</span>
                                </div>
                                <div class="bjj-gym-telemetry-cell">
                                    <span class="bjj-gym-telemetry-lbl">Head Coach</span>
                                    <span class="bjj-gym-telemetry-val">Prof. Arjun</span>
                                </div>
                                <div class="bjj-gym-telemetry-cell">
                                    <span class="bjj-gym-telemetry-lbl">Focus</span>
                                    <span class="bjj-gym-telemetry-val">Gi &amp; Exec</span>
                                </div>
                            </div>
                            <div class="bjj-gym-footer">
                                <span class="bjj-gym-perks">Spring Mats &bull; 6:30 AM Batch</span>
                                <a href="{{ route('contact') }}" class="bjj-gym-visit-btn">Visit Dojo &nearr;</a>
                            </div>
                        </div>
                    </article>

                    <!-- Gym 3: Guerilla BJJ South Coast (Bangalore) -->
                    <article class="bjj-gym-card" data-gym-region="south">
                        <div class="bjj-gym-media">
                            <img src="{{ asset('assets/images/bjj8.jpg') }}" alt="Guerilla BJJ South Coast Bangalore dojo"
                                class="bjj-gym-img" loading="lazy" decoding="async">
                            <div class="bjj-gym-media-overlay"></div>
                            <span class="bjj-gym-index-watermark" aria-hidden="true">03</span>
                            <span class="bjj-gym-region-chip"><span class="bjj-gym-region-dot"></span> South India</span>
                        </div>
                        <div class="bjj-gym-body">
                            <div class="bjj-gym-crest-wrap">
                                <div class="bjj-gym-crest-medallion">
                                    <img src="{{ asset('assets/images/clubs/club-guerilla.jpg') }}" alt="Guerilla BJJ South Coast logo"
                                        class="bjj-gym-crest-img" loading="lazy" decoding="async">
                                </div>
                                <div>
                                    <h3 class="bjj-gym-name">Guerilla BJJ South Coast</h3>
                                    <div class="bjj-gym-city">Indiranagar &bull; Bangalore</div>
                                </div>
                            </div>
                            <div class="bjj-gym-address">
                                <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M20 10c0 6-8 12-8 12s-8-6-8-12a8 8 0 0 1 16 0Z"/><circle cx="12" cy="10" r="3"/></svg>
                                <span>100 Feet Road, Indiranagar, Bengaluru</span>
                            </div>
                            <p class="bjj-gym-desc">
                                High-energy southern hub featuring competitive Gi &amp; No-Gi sparring, positional flow
                                labs, and weekend cross-gym open mats.
                            </p>
                            <div class="bjj-gym-telemetry">
                                <div class="bjj-gym-telemetry-cell">
                                    <span class="bjj-gym-telemetry-lbl">Mat Floor</span>
                                    <span class="bjj-gym-telemetry-val">4,500 sq ft</span>
                                </div>
                                <div class="bjj-gym-telemetry-cell">
                                    <span class="bjj-gym-telemetry-lbl">Head Coach</span>
                                    <span class="bjj-gym-telemetry-val">Coach Siddharth</span>
                                </div>
                                <div class="bjj-gym-telemetry-cell">
                                    <span class="bjj-gym-telemetry-lbl">Focus</span>
                                    <span class="bjj-gym-telemetry-val">Comp Squad</span>
                                </div>
                            </div>
                            <div class="bjj-gym-footer">
                                <span class="bjj-gym-perks">Flow Labs &bull; Open Mat</span>
                                <a href="{{ route('contact') }}" class="bjj-gym-visit-btn">Visit Dojo &nearr;</a>
                            </div>
                        </div>
                    </article>

                    <!-- Gym 4: Mumbai Submissions & Combat (Mumbai) -->
                    <article class="bjj-gym-card" data-gym-region="west">
                        <div class="bjj-gym-media">
                            <img src="{{ asset('assets/images/bjj1.jpg') }}" alt="Mumbai Submissions and Combat No-Gi studio"
                                class="bjj-gym-img" loading="lazy" decoding="async">
                            <div class="bjj-gym-media-overlay"></div>
                            <span class="bjj-gym-index-watermark" aria-hidden="true">04</span>
                            <span class="bjj-gym-region-chip"><span class="bjj-gym-region-dot"></span> West India</span>
                        </div>
                        <div class="bjj-gym-body">
                            <div class="bjj-gym-crest-wrap">
                                <div class="bjj-gym-crest-medallion">
                                    <img src="{{ asset('assets/images/clubs/club-mumbai.jpg') }}" alt="Mumbai Submissions & Combat logo"
                                        class="bjj-gym-crest-img" loading="lazy" decoding="async">
                                </div>
                                <div>
                                    <h3 class="bjj-gym-name">Mumbai Submissions &amp; Combat</h3>
                                    <div class="bjj-gym-city">Andheri West &bull; Mumbai</div>
                                </div>
                            </div>
                            <div class="bjj-gym-address">
                                <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M20 10c0 6-8 12-8 12s-8-6-8-12a8 8 0 0 1 16 0Z"/><circle cx="12" cy="10" r="3"/></svg>
                                <span>Veera Desai Road, Andheri West, Mumbai</span>
                            </div>
                            <p class="bjj-gym-desc">
                                Western India's premier No-Gi submission wrestling and takedown facility with wall-cage
                                grappling panels and conditioning turf.
                            </p>
                            <div class="bjj-gym-telemetry">
                                <div class="bjj-gym-telemetry-cell">
                                    <span class="bjj-gym-telemetry-lbl">Mat Floor</span>
                                    <span class="bjj-gym-telemetry-val">3,800 sq ft</span>
                                </div>
                                <div class="bjj-gym-telemetry-cell">
                                    <span class="bjj-gym-telemetry-lbl">Head Coach</span>
                                    <span class="bjj-gym-telemetry-val">Coach Rahul</span>
                                </div>
                                <div class="bjj-gym-telemetry-cell">
                                    <span class="bjj-gym-telemetry-lbl">Focus</span>
                                    <span class="bjj-gym-telemetry-val">No-Gi / Sub</span>
                                </div>
                            </div>
                            <div class="bjj-gym-footer">
                                <span class="bjj-gym-perks">Wall Panels &bull; Late Batches</span>
                                <a href="{{ route('contact') }}" class="bjj-gym-visit-btn">Visit Dojo &nearr;</a>
                            </div>
                        </div>
                    </article>

                    <!-- Gym 5: Kerala Grappling Academy (Kochi) -->
                    <article class="bjj-gym-card" data-gym-region="south">
                        <div class="bjj-gym-media">
                            <img src="{{ asset('assets/images/course-youth.jpg') }}" alt="Kerala Grappling Academy Kochi youth and adult mats"
                                class="bjj-gym-img" loading="lazy" decoding="async">
                            <div class="bjj-gym-media-overlay"></div>
                            <span class="bjj-gym-index-watermark" aria-hidden="true">05</span>
                            <span class="bjj-gym-region-chip"><span class="bjj-gym-region-dot"></span> South India</span>
                        </div>
                        <div class="bjj-gym-body">
                            <div class="bjj-gym-crest-wrap">
                                <div class="bjj-gym-crest-medallion">
                                    <img src="{{ asset('assets/images/clubs/club-kerala.jpg') }}" alt="Kerala Grappling Academy logo"
                                        class="bjj-gym-crest-img" loading="lazy" decoding="async">
                                </div>
                                <div>
                                    <h3 class="bjj-gym-name">Kerala Grappling Academy</h3>
                                    <div class="bjj-gym-city">Panampilly Nagar &bull; Kochi</div>
                                </div>
                            </div>
                            <div class="bjj-gym-address">
                                <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M20 10c0 6-8 12-8 12s-8-6-8-12a8 8 0 0 1 16 0Z"/><circle cx="12" cy="10" r="3"/></svg>
                                <span>Panampilly Nagar Main Ave, Kochi</span>
                            </div>
                            <p class="bjj-gym-desc">
                                Bright, family-friendly coastal academy celebrated for structured youth development,
                                women-only Jiu-Jitsu batches, and athletic fundamentals.
                            </p>
                            <div class="bjj-gym-telemetry">
                                <div class="bjj-gym-telemetry-cell">
                                    <span class="bjj-gym-telemetry-lbl">Mat Floor</span>
                                    <span class="bjj-gym-telemetry-val">3,400 sq ft</span>
                                </div>
                                <div class="bjj-gym-telemetry-cell">
                                    <span class="bjj-gym-telemetry-lbl">Head Coach</span>
                                    <span class="bjj-gym-telemetry-val">Prof. Ananya</span>
                                </div>
                                <div class="bjj-gym-telemetry-cell">
                                    <span class="bjj-gym-telemetry-lbl">Focus</span>
                                    <span class="bjj-gym-telemetry-val">Youth &amp; Women</span>
                                </div>
                            </div>
                            <div class="bjj-gym-footer">
                                <span class="bjj-gym-perks">AC Dojo &bull; Parent Lounge</span>
                                <a href="{{ route('contact') }}" class="bjj-gym-visit-btn">Visit Dojo &nearr;</a>
                            </div>
                        </div>
                    </article>

                    <!-- Gym 6: Pune Combat Lab (Pune) -->
                    <article class="bjj-gym-card" data-gym-region="west">
                        <div class="bjj-gym-media">
                            <img src="{{ asset('assets/images/bjj7.jpg') }}" alt="Pune Combat Lab Balewadi mat room"
                                class="bjj-gym-img" loading="lazy" decoding="async">
                            <div class="bjj-gym-media-overlay"></div>
                            <span class="bjj-gym-index-watermark" aria-hidden="true">06</span>
                            <span class="bjj-gym-region-chip"><span class="bjj-gym-region-dot"></span> West India</span>
                        </div>
                        <div class="bjj-gym-body">
                            <div class="bjj-gym-crest-wrap">
                                <div class="bjj-gym-crest-medallion">
                                    <img src="{{ asset('assets/images/clubs/club-pune.jpg') }}" alt="Pune Combat Lab logo"
                                        class="bjj-gym-crest-img" loading="lazy" decoding="async">
                                </div>
                                <div>
                                    <h3 class="bjj-gym-name">Pune Combat Lab</h3>
                                    <div class="bjj-gym-city">Balewadi &bull; Pune</div>
                                </div>
                            </div>
                            <div class="bjj-gym-address">
                                <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M20 10c0 6-8 12-8 12s-8-6-8-12a8 8 0 0 1 16 0Z"/><circle cx="12" cy="10" r="3"/></svg>
                                <span>High Street, Balewadi Corridor, Pune</span>
                            </div>
                            <p class="bjj-gym-desc">
                                Modern technical dojo featuring video match-analysis screens, structured white-to-blue
                                syllabus cohorts, and university scholarships.
                            </p>
                            <div class="bjj-gym-telemetry">
                                <div class="bjj-gym-telemetry-cell">
                                    <span class="bjj-gym-telemetry-lbl">Mat Floor</span>
                                    <span class="bjj-gym-telemetry-val">3,600 sq ft</span>
                                </div>
                                <div class="bjj-gym-telemetry-cell">
                                    <span class="bjj-gym-telemetry-lbl">Head Coach</span>
                                    <span class="bjj-gym-telemetry-val">Coach Karan</span>
                                </div>
                                <div class="bjj-gym-telemetry-cell">
                                    <span class="bjj-gym-telemetry-lbl">Focus</span>
                                    <span class="bjj-gym-telemetry-val">Gi &amp; Video Lab</span>
                                </div>
                            </div>
                            <div class="bjj-gym-footer">
                                <span class="bjj-gym-perks">Match Review &bull; Uni Plans</span>
                                <a href="{{ route('contact') }}" class="bjj-gym-visit-btn">Visit Dojo &nearr;</a>
                            </div>
                        </div>
                    </article>

                    <!-- Gym 7: Gujarat Dojo Collective (Ahmedabad) -->
                    <article class="bjj-gym-card" data-gym-region="west">
                        <div class="bjj-gym-media">
                            <img src="{{ asset('assets/images/bjj6.jpg') }}" alt="Gujarat Dojo Collective Ahmedabad training seminar"
                                class="bjj-gym-img" loading="lazy" decoding="async">
                            <div class="bjj-gym-media-overlay"></div>
                            <span class="bjj-gym-index-watermark" aria-hidden="true">07</span>
                            <span class="bjj-gym-region-chip"><span class="bjj-gym-region-dot"></span> West India</span>
                        </div>
                        <div class="bjj-gym-body">
                            <div class="bjj-gym-crest-wrap">
                                <div class="bjj-gym-crest-medallion">
                                    <img src="{{ asset('assets/images/clubs/club-gujarat.jpg') }}" alt="Gujarat Dojo Collective logo"
                                        class="bjj-gym-crest-img" loading="lazy" decoding="async">
                                </div>
                                <div>
                                    <h3 class="bjj-gym-name">Gujarat Dojo Collective</h3>
                                    <div class="bjj-gym-city">SG Highway &bull; Ahmedabad</div>
                                </div>
                            </div>
                            <div class="bjj-gym-address">
                                <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M20 10c0 6-8 12-8 12s-8-6-8-12a8 8 0 0 1 16 0Z"/><circle cx="12" cy="10" r="3"/></svg>
                                <span>Sindhu Bhavan Road, SG Highway, Ahmedabad</span>
                            </div>
                            <p class="bjj-gym-desc">
                                Spacious western academy hosting regional belt-grading seminars, family beginner
                                foundations, and mobility conditioning.
                            </p>
                            <div class="bjj-gym-telemetry">
                                <div class="bjj-gym-telemetry-cell">
                                    <span class="bjj-gym-telemetry-lbl">Mat Floor</span>
                                    <span class="bjj-gym-telemetry-val">5,000 sq ft</span>
                                </div>
                                <div class="bjj-gym-telemetry-cell">
                                    <span class="bjj-gym-telemetry-lbl">Head Coach</span>
                                    <span class="bjj-gym-telemetry-val">Coach Devender</span>
                                </div>
                                <div class="bjj-gym-telemetry-cell">
                                    <span class="bjj-gym-telemetry-lbl">Focus</span>
                                    <span class="bjj-gym-telemetry-val">Seminars &amp; Gi</span>
                                </div>
                            </div>
                            <div class="bjj-gym-footer">
                                <span class="bjj-gym-perks">Mobility Lab &bull; Free Parking</span>
                                <a href="{{ route('contact') }}" class="bjj-gym-visit-btn">Visit Dojo &nearr;</a>
                            </div>
                        </div>
                    </article>
                </div>
            </div>
        </section>

        <!-- Section 3: Federation Facility & Mat Standards (Dark Grid Surface) -->
        <section class="bjj-section bjj-section-bg-dark-grid">
            <div class="bjj-container">
                <div class="bjj-section-header bjj-text-center bjj-reveal">
                    <span class="bjj-section-tag"><span class="bjj-tag-dot"></span> Dojo Standards</span>
                    <h2 class="bjj-section-title bjj-text-light">EVERY AFFILIATED GYM <span>GUARANTEES</span></h2>
                    <p class="bjj-lead bjj-text-accent">
                        Whether you train in New Delhi, Mumbai, Bangalore, or Kochi, every sanctioned BJJ India gym
                        upholds identical safety and facility benchmarks.
                    </p>
                </div>

                <div class="bjj-standards-grid bjj-reveal">
                    <div class="bjj-standard-card">
                        <div class="bjj-standard-num">01</div>
                        <h3 class="bjj-standard-title">Olympic Sub-Flooring</h3>
                        <p class="bjj-standard-desc">
                            High-density foam sub-floors beneath regulation Dollamur tatami mats absorb takedown impact
                            and protect joints.
                        </p>
                    </div>

                    <div class="bjj-standard-card">
                        <div class="bjj-standard-num">02</div>
                        <h3 class="bjj-standard-title">Hospital-Grade Hygiene</h3>
                        <p class="bjj-standard-desc">
                            Mats are disinfected between every batch with mat-safe antimicrobial solutions alongside
                            clean shower and locker rooms.
                        </p>
                    </div>

                    <div class="bjj-standard-card">
                        <div class="bjj-standard-num">03</div>
                        <h3 class="bjj-standard-title">Unified Mat Passport</h3>
                        <p class="bjj-standard-desc">
                            Traveling for work? Active members enjoy complimentary drop-in access at all 7 affiliated
                            academies across India.
                        </p>
                    </div>

                    <div class="bjj-standard-card">
                        <div class="bjj-standard-num">04</div>
                        <h3 class="bjj-standard-title">Verified Coaching Team</h3>
                        <p class="bjj-standard-desc">
                            Every center is led by an IBJJF-registered black or brown belt instructor certified in
                            sports first-aid and SafeSport.
                        </p>
                    </div>
                </div>
            </div>
        </section>

        <!-- Final CTA Banner Section -->
        <section class="bjj-cta-section bjj-section-bg-primary">
            <div class="bjj-container">
                <div class="bjj-cta-banner bjj-cta-banner-gyms bjj-reveal">
                    <div>
                        <span class="bjj-badge bjj-badge-accent">&#9733; VISIT YOUR NEAREST DOJO</span>
                        <h2 class="bjj-h2 bjj-mt-md bjj-text-light">STEP ONTO THE MATS AT ANY BJJ INDIA GYM</h2>
                        <p class="bjj-text-accent bjj-mt-sm">
                            Book a free guided tour and trial class at your nearest academy—or inquire about affiliating
                            your existing martial arts gym with BJJ India Associates.
                        </p>
                    </div>
                    <div class="bjj-flex bjj-flex-wrap bjj-gap-md">
                        <a href="{{ route('contact') }}" class="bjj-btn bjj-btn-accent bjj-btn-lg">Book Free Gym Visit &nearr;</a>
                        <a href="{{ route('courses') }}" class="bjj-btn bjj-btn-outline-light bjj-btn-lg">Explore All Courses</a>
                    </div>
                </div>
            </div>
        </section>
    
@endsection
