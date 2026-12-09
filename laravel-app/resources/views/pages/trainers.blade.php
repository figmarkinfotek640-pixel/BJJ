@extends('layouts.app')

@section('title', 'Our Trainers & Coaching Faculty | BJJ India Associates')

@section('content')

        <!-- Trainers Detail Hero Banner -->
        <section class="bjj-hero bjj-hero-coaches">
            <div class="bjj-container">
                <div class="bjj-hero-content">
                    <a href="index.html#coaches" class="bjj-comp-back-link">&larr; Back to Home Faculty</a>
                    <div class="bjj-hero-badge">
                        <span class="bjj-badge bjj-badge-accent">&#9733; IBJJF Verified Coaching Faculty</span>
                    </div>
                    <h1 class="bjj-hero-title">OUR BLACK BELT <span>TRAINERS</span></h1>
                    <p class="bjj-hero-lead">
                        Explore detailed coaching biographies, IBJJF black belt lineages, technical specialties, and weekly mat schedules for every head instructor.
                    </p>
                </div>
            </div>
        </section>

        <!-- Quick Trainer Switcher Bar -->
        <div class="bjj-comp-switcher-bar">
            <div class="bjj-container">
                <div class="bjj-comp-switcher-inner">
                    <span class="bjj-comp-switcher-label">Select Trainer:</span>
                    <div class="bjj-comp-switcher-pills" id="bjjCoachSwitcher">
                        <button type="button" class="bjj-comp-switch-btn active" data-coach="vikram-rao">Prof. Vikram Rao</button>
                        <button type="button" class="bjj-comp-switch-btn" data-coach="arjun-kapoor">Prof. Arjun Kapoor</button>
                        <button type="button" class="bjj-comp-switch-btn" data-coach="rahul-verma">Coach Rahul Verma</button>
                        <button type="button" class="bjj-comp-switch-btn" data-coach="ananya-sen">Prof. Ananya Sen</button>
                    </div>
                </div>
            </div>
        </div>

        <!-- Section 1: Featured Trainer Detail Spotlight -->
        <section class="bjj-section bjj-section-bg-secondary" id="bjjCoachSpotlightSection">
            <div class="bjj-container">
                <div class="bjj-trainer-spotlight" id="bjjCoachSpotlight">
                    <!-- Left: Framed Portrait & Lineage Summary -->
                    <div class="bjj-trainer-spotlight-media">
                        <div class="bjj-trainer-spotlight-frame">
                            <img src="{{ asset('assets/images/coach4.jpg') }}" alt="Professor Vikram Rao" id="bjjCoachImg" class="bjj-trainer-spotlight-img" decoding="async">
                            <span class="bjj-trainer-rank" id="bjjCoachRankBadge">
                                <span class="bjj-trainer-belt-bar" aria-hidden="true"></span>
                                <span id="bjjCoachRankText">4th Deg. Black Belt</span>
                            </span>
                        </div>

                        <div class="bjj-trainer-lineage-box">
                            <div class="bjj-trainer-lineage-row">
                                <span class="bjj-trainer-lineage-lbl">Lineage</span>
                                <span class="bjj-trainer-lineage-val" id="bjjCoachLineage">Carlson Gracie Black Belt Lineage</span>
                            </div>
                            <div class="bjj-trainer-lineage-row">
                                <span class="bjj-trainer-lineage-lbl">Home Academy</span>
                                <span class="bjj-trainer-lineage-val" id="bjjCoachAcademy">Spartans Combat Club, New Delhi</span>
                            </div>
                            <div class="bjj-trainer-lineage-row">
                                <span class="bjj-trainer-lineage-lbl">Primary Focus</span>
                                <span class="bjj-trainer-lineage-val" id="bjjCoachDivision">Adult Gi &amp; Competition Squad</span>
                            </div>
                        </div>
                    </div>

                    <!-- Right: Full Profile, Metrics, Achievements & Schedule -->
                    <div class="bjj-trainer-spotlight-body">
                        <span class="bjj-section-tag" id="bjjCoachRoleTag"><span class="bjj-tag-dot"></span> Head Master</span>
                        <h2 class="bjj-trainer-spotlight-name" id="bjjCoachName">PROF. VIKRAM RAO</h2>
                        <p class="bjj-trainer-spotlight-bio" id="bjjCoachBio">
                            Trained for over a decade in Rio de Janeiro under verified Carlson Gracie black belts, Prof. Vikram Rao leads national curriculum architecture, competition squad tactics, and executive black-belt mentorship across India.
                        </p>

                        <!-- Career Metrics -->
                        <div class="bjj-trainer-metrics" id="bjjCoachMetrics"></div>

                        <!-- Technical Specialties -->
                        <div class="bjj-trainer-block">
                            <h3 class="bjj-trainer-block-title">Technical Specialties</h3>
                            <div class="bjj-trainer-tags" id="bjjCoachSpecialties"></div>
                        </div>

                        <!-- Credentials & Honors -->
                        <div class="bjj-trainer-block">
                            <h3 class="bjj-trainer-block-title">Credentials &amp; Achievements</h3>
                            <ul class="bjj-trainer-achievements" id="bjjCoachAchievements"></ul>
                        </div>

                        <!-- Weekly Teaching Schedule -->
                        <div class="bjj-trainer-block">
                            <h3 class="bjj-trainer-block-title">Weekly Mat Schedule</h3>
                            <div class="bjj-trainer-schedule" id="bjjCoachSchedule"></div>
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

        <!-- Section 2: Full Coaching Roster Directory -->
        <section class="bjj-trainers-dark-section" id="all-coaches">
            <div class="bjj-container">
                <div class="bjj-trainers-header bjj-reveal">
                    <span class="bjj-trainers-script-tag">Complete Roster</span>
                    <h2 class="bjj-trainers-title">ALL BLACK BELT <span>COACHES</span></h2>
                    <p class="bjj-trainers-sub">
                        Click any instructor card below to view their full biography, IBJJF credentials, and weekly teaching timetable above.
                    </p>
                </div>

                <div class="bjj-trainers-grid bjj-reveal" id="bjjTrainerDirectory">
                    <!-- Trainer 1 -->
                    <button type="button" class="bjj-trainer-card bjj-trainer-dir-btn active" data-coach="vikram-rao" aria-label="View Prof. Vikram Rao details">
                        <img src="{{ asset('assets/images/coach4.jpg') }}" alt="Professor Vikram Rao" class="bjj-trainer-img" loading="lazy" decoding="async">
                        <div class="bjj-trainer-overlay"></div>
                        <span class="bjj-trainer-rank">
                            <span class="bjj-trainer-belt-bar" aria-hidden="true"></span>
                            4th Deg. Black Belt
                        </span>
                        <div class="bjj-trainer-info">
                            <div class="bjj-trainer-role">Head Master</div>
                            <h3 class="bjj-trainer-name">PROF. VIKRAM RAO</h3>
                            <div class="bjj-trainer-meta">
                                <span>20+ Yrs Exp &bull; Carlson Gracie Lineage</span>
                                <span class="bjj-trainer-cta">View Bio <span class="bjj-arrow-icon">&uarr;</span></span>
                            </div>
                        </div>
                    </button>

                    <!-- Trainer 2 -->
                    <button type="button" class="bjj-trainer-card bjj-trainer-dir-btn" data-coach="arjun-kapoor" aria-label="View Prof. Arjun Kapoor details">
                        <img src="{{ asset('assets/images/coach3.jpg') }}" alt="Professor Arjun Kapoor" class="bjj-trainer-img" loading="lazy" decoding="async">
                        <div class="bjj-trainer-overlay"></div>
                        <span class="bjj-trainer-rank">
                            <span class="bjj-trainer-belt-bar" aria-hidden="true"></span>
                            3rd Deg. Black Belt
                        </span>
                        <div class="bjj-trainer-info">
                            <div class="bjj-trainer-role">Gi Specialist</div>
                            <h3 class="bjj-trainer-name">PROF. ARJUN KAPOOR</h3>
                            <div class="bjj-trainer-meta">
                                <span>IBJJF Open Gold &bull; Guard Mastery</span>
                                <span class="bjj-trainer-cta">View Bio <span class="bjj-arrow-icon">&uarr;</span></span>
                            </div>
                        </div>
                    </button>

                    <!-- Trainer 3 -->
                    <button type="button" class="bjj-trainer-card bjj-trainer-dir-btn" data-coach="rahul-verma" aria-label="View Coach Rahul Verma details">
                        <img src="{{ asset('assets/images/coach5.jpg') }}" alt="Coach Rahul Verma" class="bjj-trainer-img" loading="lazy" decoding="async">
                        <div class="bjj-trainer-overlay"></div>
                        <span class="bjj-trainer-rank">
                            <span class="bjj-trainer-belt-bar" aria-hidden="true"></span>
                            2nd Deg. Black Belt
                        </span>
                        <div class="bjj-trainer-info">
                            <div class="bjj-trainer-role">No-Gi Coach</div>
                            <h3 class="bjj-trainer-name">RAHUL VERMA</h3>
                            <div class="bjj-trainer-meta">
                                <span>ADCC Trials &bull; Submission Chains</span>
                                <span class="bjj-trainer-cta">View Bio <span class="bjj-arrow-icon">&uarr;</span></span>
                            </div>
                        </div>
                    </button>

                    <!-- Trainer 4 -->
                    <button type="button" class="bjj-trainer-card bjj-trainer-dir-btn" data-coach="ananya-sen" aria-label="View Prof. Ananya Sen details">
                        <img src="{{ asset('assets/images/coach-ananya-crop.jpg') }}" alt="Professor Ananya Sen" class="bjj-trainer-img bjj-trainer-img--ananya" loading="lazy" decoding="async">
                        <div class="bjj-trainer-overlay"></div>
                        <span class="bjj-trainer-rank">
                            <span class="bjj-trainer-belt-bar" aria-hidden="true"></span>
                            Black Belt &bull; IBJJF
                        </span>
                        <div class="bjj-trainer-info">
                            <div class="bjj-trainer-role">Youth &amp; Gi Director</div>
                            <h3 class="bjj-trainer-name">PROF. ANANYA SEN</h3>
                            <div class="bjj-trainer-meta">
                                <span>Women&rsquo;s &amp; Youth Pathway Lead</span>
                                <span class="bjj-trainer-cta">View Bio <span class="bjj-arrow-icon">&uarr;</span></span>
                            </div>
                        </div>
                    </button>
                </div>
            </div>
        </section>
    
@endsection
