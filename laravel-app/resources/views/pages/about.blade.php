@extends('layouts.app')

@section('title', 'About Us | BJJ India Associates')

@section('content')

        <!-- Page Banner Hero with Background Image -->
        <section class="bjj-hero bjj-hero-bg-about">
            <div class="bjj-container">
                <div class="bjj-hero-content">
                    <div class="bjj-hero-badge">
                        <span class="bjj-badge bjj-badge-accent">Our Heritage &bull; Governance &bull; Mission</span>
                    </div>
                    <h1 class="bjj-hero-title">BUILDING THE FUTURE OF <span>INDIAN JIU-JITSU</span></h1>
                    <p class="bjj-hero-lead">
                        BJJ India Associates unites academies, coaches, and competitors under a single transparent
                        standard of athlete safety, coaching ethics, and verified sporting merit.
                    </p>
                </div>
            </div>
        </section>

        <!-- Section 1: Who We Are & Technical Mastery (Light Theme Contrast Right Below Hero) -->
        <section class="bjj-section bjj-section-bg-primary">
            <div class="bjj-container">
                <div class="bjj-about-triad-grid bjj-reveal">
                    <!-- Left Column: Who We Are & Feature Items -->
                    <div class="bjj-about-triad-col-left">
                        <div>
                            <span class="bjj-section-tag"><span class="bjj-tag-dot"></span> WHO WE ARE</span>
                            <h2 class="bjj-h2 bjj-text-primary bjj-mt-xs">The Most Trusted &amp; Elite Jiu-Jitsu Academy in India</h2>
                            <p class="bjj-text-muted bjj-mt-sm">
                                Dedicated to the preservation of authentic Gracie Jiu-Jitsu lineage, athlete safety, and internationally recognized competition circuits.
                            </p>
                        </div>

                        <!-- Feature Item 1 -->
                        <div class="bjj-about-feature-item">
                            <div class="bjj-feature-icon-box">
                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                    <circle cx="12" cy="8" r="6"/>
                                    <path d="M15.477 12.89 17 22l-5-3-5 3 1.523-9.11"/>
                                </svg>
                            </div>
                            <div>
                                <h4 class="bjj-feature-title">Official Martial Arts Academy</h4>
                                <p class="bjj-feature-desc">
                                    Affiliated with international IBJJF standards, verified belt progression databases, and unified national championship circuits.
                                </p>
                            </div>
                        </div>

                        <!-- Feature Item 2 -->
                        <div class="bjj-about-feature-item">
                            <div class="bjj-feature-icon-box">
                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                    <path d="M3 21h18"/>
                                    <path d="M3 10h18"/>
                                    <path d="M5 6l7-3 7 3"/>
                                    <path d="M4 10v11"/>
                                    <path d="M20 10v11"/>
                                    <path d="M8 14v4"/>
                                    <path d="M12 14v4"/>
                                    <path d="M16 14v4"/>
                                </svg>
                            </div>
                            <div>
                                <h4 class="bjj-feature-title">High-Performance Training Center</h4>
                                <p class="bjj-feature-desc">
                                    Over 8,000 sq ft of Olympic sub-floor tatami mats, specialized strength conditioning, and safe beginner onboarding.
                                </p>
                            </div>
                        </div>
                    </div>

                    <!-- Center Column: Coach Photo with Offset Border Frame -->
                    <div class="bjj-offset-frame-wrap">
                        <div class="bjj-offset-frame-border"></div>
                        <div class="bjj-offset-frame-img-box">
                            <img src="{{ asset('assets/images/coach3.jpg') }}" alt="Senior BJJ Black Belt Professor" class="bjj-offset-frame-img" loading="lazy" decoding="async">
                        </div>
                    </div>

                    <!-- Right Column: Philosophy Quote & Competency Progress Bars -->
                    <div class="bjj-about-triad-col-right">
                        <div>
                            <h3 class="bjj-triad-quote">"Fighting is not merely a physical battle, it is the <span>victory of technique over force</span>."</h3>
                            <p class="bjj-text-muted bjj-mt-sm">
                                Through calculated leverage, positional dominance, and mental fortitude, Jiu-Jitsu empowers practitioners of any size to neutralize adversaries with precision.
                            </p>
                        </div>

                        <!-- 4 Progress Bars (Reference 1) -->
                        <div class="bjj-progress-list">
                            <!-- Progress Item 1 -->
                            <div class="bjj-progress-item">
                                <div class="bjj-progress-label-row">
                                    <span>Experience &amp; Lineage Heritage</span>
                                    <span class="bjj-progress-pct-badge">97%</span>
                                </div>
                                <div class="bjj-progress-track">
                                    <div class="bjj-progress-fill bjj-progress-fill-97"></div>
                                </div>
                            </div>

                            <!-- Progress Item 2 -->
                            <div class="bjj-progress-item">
                                <div class="bjj-progress-label-row">
                                    <span>Black Belt Instructor Skill</span>
                                    <span class="bjj-progress-pct-badge">98%</span>
                                </div>
                                <div class="bjj-progress-track">
                                    <div class="bjj-progress-fill bjj-progress-fill-98"></div>
                                </div>
                            </div>

                            <!-- Progress Item 3 -->
                            <div class="bjj-progress-item">
                                <div class="bjj-progress-label-row">
                                    <span>IBJJF Standard Equipment &amp; Mats</span>
                                    <span class="bjj-progress-pct-badge">94%</span>
                                </div>
                                <div class="bjj-progress-track">
                                    <div class="bjj-progress-fill bjj-progress-fill-94"></div>
                                </div>
                            </div>

                            <!-- Progress Item 4 -->
                            <div class="bjj-progress-item">
                                <div class="bjj-progress-label-row">
                                    <span>Modern Conditioning Facility</span>
                                    <span class="bjj-progress-pct-badge">96%</span>
                                </div>
                                <div class="bjj-progress-track">
                                    <div class="bjj-progress-fill bjj-progress-fill-96"></div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- Section 2: Head Professor & Lineage Feature (Reference Image 4) -->
        <section class="bjj-section bjj-section-bg-secondary">
            <div class="bjj-container">
                <div class="bjj-about-mentor-grid bjj-reveal">
                    <!-- Left: Head Professor Photo with Script Signature Overlay -->
                    <div class="bjj-about-mentor-photo-wrap">
                        <img src="{{ asset('assets/images/coach2.jpg') }}" alt="Prof. Vikram Rao Head Coach" class="bjj-about-mentor-photo" loading="lazy" decoding="async">
                        <div class="bjj-signature-overlay">Prof. Vikram Rao</div>
                    </div>

                    <!-- Right: Lineage Bio & Featured Masterclass Video Box -->
                    <div class="bjj-about-mentor-content">
                        <span class="bjj-script-kicker">About Our Head Master</span>
                        <h2 class="bjj-h2 bjj-text-primary bjj-mt-xs">AUTHENTIC RIO DE JANEIRO LINEAGE &amp; NATIONAL TECHNICAL DIRECTOR</h2>
                        <p class="bjj-lead bjj-mt-sm">
                            Trained in Rio de Janeiro under verified Carlson Gracie black belt masters, Prof. Vikram Rao brings over two decades of international combat wisdom to Indian Jiu-Jitsu.
                        </p>
                        <p class="bjj-body bjj-mt-sm">
                            As technical director of BJJ India Associates and founder of Spartans Combat Club, he spearheads the national curriculum, referee clinics, and high-performance training camps for athletes representing India at the Asian Championships.
                        </p>

                        <!-- Embedded Video Card Preview (Reference 4) -->
                        <div class="bjj-about-video-card">
                            <div class="bjj-video-thumb-wrap">
                                <img src="{{ asset('assets/images/bjj12.jpg') }}" alt="Technical Video Masterclass" class="bjj-video-thumb-img" loading="lazy" decoding="async">
                                <div class="bjj-video-play-btn">&#9658;</div>
                            </div>
                            <div class="bjj-video-content">
                                <h5 class="bjj-video-title">Featured Technical Masterclass</h5>
                                <p class="bjj-video-sub">
                                    Watch Prof. Vikram Rao demonstrate high-percentage guard passing and submission chains from live national championship finals.
                                </p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- Section 3: Core Values, Vision & Mission (Reference Image 2) -->
        <section class="bjj-section bjj-section-bg-primary">
            <div class="bjj-container">
                <div class="bjj-about-values-grid bjj-reveal">
                    <!-- Left: Value Proposition & Vision/Mission Cards -->
                    <div class="bjj-about-values-content">
                        <span class="bjj-section-tag"><span class="bjj-tag-dot"></span> OUR CORE VALUE</span>
                        <h2 class="bjj-h2 bjj-text-primary bjj-mt-xs">Always be ready to learn something new on the mats</h2>
                        <p class="bjj-text-muted bjj-mt-sm">
                            The martial arts journey demands relentless curiosity, ego-free learning, and mutual respect. Every roll is an opportunity to sharpen character, refine technique, and uplift training partners.
                        </p>

                        <!-- 2 Feature Cards: Vision & Mission (Reference 2) -->
                        <div class="bjj-values-cards-wrap">
                            <!-- Card 1: Our Vision -->
                            <div class="bjj-value-card">
                                <div class="bjj-value-check-box">
                                    <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                        <path d="M2 12s3-7 10-7 10 7 10 7-3 7-10 7-10-7-10-7Z"/>
                                        <circle cx="12" cy="12" r="3"/>
                                    </svg>
                                </div>
                                <div class="bjj-value-card-body">
                                    <h4 class="bjj-value-title">Our Vision</h4>
                                    <p class="bjj-value-desc">
                                        Establishing India as an internationally respected powerhouse in Brazilian Jiu-Jitsu with Olympic-standard refereeing and world podium athletes.
                                    </p>
                                </div>
                            </div>

                            <!-- Card 2: Our Mission -->
                            <div class="bjj-value-card">
                                <div class="bjj-value-check-box">
                                    <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                        <circle cx="12" cy="12" r="10"/>
                                        <circle cx="12" cy="12" r="6"/>
                                        <circle cx="12" cy="12" r="2"/>
                                    </svg>
                                </div>
                                <div class="bjj-value-card-body">
                                    <h4 class="bjj-value-title">Our Mission</h4>
                                    <p class="bjj-value-desc">
                                        Providing accessible, safe, and world-class submission grappling education for every practitioner—from first-day beginners to elite international black belts.
                                    </p>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Right: Athlete Action Photo with Subtle Outline Watermark -->
                    <div class="bjj-about-values-photo-wrap">
                        <div class="bjj-values-watermark" aria-hidden="true">OUR VALUE</div>
                        <img src="{{ asset('assets/images/bjj13.jpg') }}" alt="BJJ India Core Value and Martial Spirit" class="bjj-values-athlete-img" loading="lazy" decoding="async">
                    </div>
                </div>
            </div>
        </section>

        <!-- Section 4: Awards, Achievements & Records (Reference Image 3) -->
        <section class="bjj-section bjj-section-bg-dark-grid bjj-about-awards-section">
            <div class="bjj-container">
                <div class="bjj-about-awards-grid bjj-reveal">
                    <!-- Left Column: Awards Headline with Script Backdrop & CTA -->
                    <div class="bjj-about-awards-left">
                        <div class="bjj-script-overlay-heading">
                            <span class="bjj-script-backdrop">Awards</span>
                            <h2 class="bjj-h2 bjj-text-light">AWARDS AND ACHIEVEMENTS</h2>
                        </div>
                        <p class="bjj-text-muted bjj-mb-md">
                            Through relentless discipline, technical precision, and strategic coaching, Spartans Combat Club and BJJ India athletes have triumphed across regional, national, and Asian combat circuits.
                        </p>
                        <a href="results.html" class="bjj-btn bjj-btn-accent bjj-btn-lg">View Championship Records &nearr;</a>
                    </div>

                    <!-- Center Column: Standing Athlete Pose -->
                    <div class="bjj-awards-athlete-wrap">
                        <img src="{{ asset('assets/images/coach4.jpg') }}" alt="National Champion Rahul Verma" class="bjj-awards-athlete-img" loading="lazy" decoding="async">
                    </div>

                    <!-- Right Column: 4 Key Metric Rows with Script Labels -->
                    <div class="bjj-awards-stats-column">
                        <!-- Stat Row 1 -->
                        <div class="bjj-award-stat-row">
                            <div class="bjj-award-num">24</div>
                            <div class="bjj-award-meta">
                                <span class="bjj-award-script">National Opens Won</span>
                                <span class="bjj-award-sub">Out of 28 sanctioned circuit tournaments</span>
                            </div>
                        </div>

                        <!-- Stat Row 2 -->
                        <div class="bjj-award-stat-row">
                            <div class="bjj-award-num">18</div>
                            <div class="bjj-award-meta">
                                <span class="bjj-award-script">Gold Submissions Finished</span>
                                <span class="bjj-award-sub">14 locked in the opening round via tapout</span>
                            </div>
                        </div>

                        <!-- Stat Row 3 -->
                        <div class="bjj-award-stat-row">
                            <div class="bjj-award-num">384</div>
                            <div class="bjj-award-meta">
                                <span class="bjj-award-script">Team Championship Points</span>
                                <span class="bjj-award-sub">Highest cumulative score in circuit history</span>
                            </div>
                        </div>

                        <!-- Stat Row 4 -->
                        <div class="bjj-award-stat-row">
                            <div class="bjj-award-num">7</div>
                            <div class="bjj-award-meta">
                                <span class="bjj-award-script">Official Continental Belts</span>
                                <span class="bjj-award-sub">IBJJF Asian &amp; International championship honors</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- High Impact Call To Action Banner -->
        <section class="bjj-cta-section bjj-section-bg-secondary">
            <div class="bjj-container">
                <div class="bjj-cta-banner bjj-cta-banner-about bjj-reveal">
                    <div class="bjj-cta-content">
                        <span class="bjj-badge bjj-badge-accent bjj-mb-sm">Affiliation &bull; Accreditation</span>
                        <h2 class="bjj-cta-title">ADVANCE YOUR MARTIAL ARTS <span>ACADEMY RECOGNITION</span></h2>
                        <p class="bjj-cta-desc">
                            Learn about our annual affiliation criteria, referee certification clinics, and athlete
                            licensing program.
                        </p>
                    </div>
                    <div class="bjj-flex bjj-flex-wrap bjj-gap-md">
                        <a href="{{ route('contact') }}" class="bjj-btn bjj-btn-accent bjj-btn-lg">Contact Secretariat</a>
                        <a href="{{ route('competitions.index') }}" class="bjj-btn bjj-btn-outline-light bjj-btn-lg">View Tournaments</a>
                    </div>
                </div>
            </div>
        </section>
    
@endsection
