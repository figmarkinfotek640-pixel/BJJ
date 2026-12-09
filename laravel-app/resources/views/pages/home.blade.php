@extends('layouts.app')

@section('title', 'BJJ India Associates | Official National Martial Arts Academy & Federation')
@section('meta_description', 'Official national association for Brazilian Jiu-Jitsu in India. Train the mind before training the body with certified IBJJF black belt lineage, classes, and national championships.')

@push('schema')
@php
    $orgSchema = [
        '@context' => 'https://schema.org',
        '@type' => 'SportsOrganization',
        'name' => 'BJJ India Associates',
        'url' => url('/'),
        'logo' => asset('assets/images/bjj-logo.png'),
        'sport' => 'Brazilian Jiu-Jitsu',
        'telephone' => '+91-98110-24560',
        'email' => 'info@bjjindia.org',
    ];
@endphp
<script type="application/ld+json">{!! json_encode($orgSchema, JSON_UNESCAPED_SLASHES | JSON_PRETTY_PRINT) !!}</script>
@endpush

@section('content')

        <!-- Reference Pattern 1: Hero Banner (Victoree Combat Athletic Design Pattern) -->
        <section class="bjj-hero-slider" aria-label="Featured Martial Arts Academy Banners">
            <!-- Slide 1: Main Flagship Reference Hero (Victoree Style) -->
            <div class="bjj-slide bjj-slide-1 active">
                <div class="bjj-slide-inner">
                    <div class="bjj-container">
                        <div class="bjj-hero-banner-content">
                            <div class="bjj-hero-tag-wrap">
                                <span class="bjj-hero-tag">WELCOME TO BJJ INDIA</span>
                            </div>
                            <h1 class="bjj-hero-banner-title">
                                Welcome to a place where you can <span>forge your own history.</span>
                            </h1>
                            <p class="bjj-hero-banner-lead">
                                Master authentic Brazilian Jiu-Jitsu ground mechanics, explosive takedowns, and mental
                                fortitude under verified IBJJF black belt mentorship.
                            </p>
                            <div class="bjj-hero-banner-actions">
                                <a href="#about" class="bjj-btn-hero-solid">Discover More</a>
                                <a href="#programs" class="bjj-btn-hero-outline">Explore Programs</a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Slide 2: Precision Ground Mechanics & Submission Flow -->
            <div class="bjj-slide bjj-slide-2">
                <div class="bjj-slide-inner">
                    <div class="bjj-container">
                        <div class="bjj-hero-banner-content">
                            <div class="bjj-hero-tag-wrap">
                                <span class="bjj-hero-tag">HIGH-INTENSITY COMBAT SPORTS</span>
                            </div>
                            <h2 class="bjj-hero-banner-title">
                                Train the mind before <span>training the body.</span>
                            </h2>
                            <p class="bjj-hero-banner-lead">
                                Precision ground control, positional dominance, and submission flow engineered for
                                active competitors and national champions.
                            </p>
                            <div class="bjj-hero-banner-actions">
                                <a href="#pricing" class="bjj-btn-hero-solid">Join Membership</a>
                                <a href="#curriculum" class="bjj-btn-hero-outline">View Curriculum</a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Slide 3: Disciplined Youth & Adult Fundamentals -->
            <div class="bjj-slide bjj-slide-3">
                <div class="bjj-slide-inner">
                    <div class="bjj-container">
                        <div class="bjj-hero-banner-content">
                            <div class="bjj-hero-tag-wrap">
                                <span class="bjj-hero-tag">EMPOWERING ALL SKILL LEVELS</span>
                            </div>
                            <h2 class="bjj-hero-banner-title">
                                Build unbreakable confidence <span>on and off the mats.</span>
                            </h2>
                            <p class="bjj-hero-banner-lead">
                                Structured youth pathways, self-defense fundamentals, and beginner onboarding in a safe,
                                ego-free, and inspiring academy.
                            </p>
                            <div class="bjj-hero-banner-actions">
                                <a href="#pricing" class="bjj-btn-hero-solid">Book Free Trial</a>
                                <a href="#coaches" class="bjj-btn-hero-outline">Meet Faculty</a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Slider Arrow Navigation -->
            <button class="bjj-slider-nav-btn bjj-slider-prev" aria-label="Previous Slide">&#10094;</button>
            <button class="bjj-slider-nav-btn bjj-slider-next" aria-label="Next Slide">&#10095;</button>

            <!-- Slider Indicator Dots -->
            <div class="bjj-slider-dots">
                <button class="bjj-slider-dot active" data-slide="0" aria-label="Go to slide 1"></button>
                <button class="bjj-slider-dot" data-slide="1" aria-label="Go to slide 2"></button>
                <button class="bjj-slider-dot" data-slide="2" aria-label="Go to slide 3"></button>
            </div>
        </section>

        <!-- Reference Pattern 2: About Us - Creating Strong Bodies and Even Stronger Minds (KickPro Pattern) -->
        <section id="about" class="bjj-section bjj-section-bg-primary">
            <div class="bjj-container">
                <div class="bjj-grid-2">
                    <!-- Left: Staggered Collage with Overlapping Thumbnail (KickPro Reference Image 1) -->
                    <div class="bjj-about-collage-wrap bjj-reveal-left">
                        <div class="bjj-about-main-frame">
                            <img src="{{ asset('assets/images/img6.jpg') }}" alt="Athletes training on mats in white Gi"
                                class="bjj-about-main-img" width="800" height="520" decoding="async" loading="lazy">
                        </div>
                        <div class="bjj-about-floating-card">
                            <img src="{{ asset('assets/images/img2.jpg') }}" alt="Mat session thumbnail" class="bjj-about-card-thumb"
                                width="64" height="64" decoding="async" loading="lazy">
                            <div>
                                <div class="bjj-about-card-stat-num">1,450+</div>
                                <div class="bjj-about-card-stat-lbl">Active Student Training</div>
                            </div>
                        </div>
                    </div>

                    <!-- Right: Content & 2-Column Mini Features (KickPro Reference Image 1) -->
                    <div class="bjj-reveal-right bjj-reveal-delay-1">
                        <span class="bjj-section-tag" data-aos="text-wipe"><span class="bjj-tag-dot"></span> About
                            Us</span>
                        <h2 class="bjj-section-title" data-aos="text-skew" data-aos-delay="100">CREATING STRONG BODIES
                            AND <span>EVEN STRONGER MINDS</span></h2>
                        <p class="bjj-lead" data-aos="fade-up" data-aos-delay="200">
                            At BJJ India Associates, martial arts training is more than physical combat—it is a vehicle
                            for lifelong discipline, humility, and mental clarity.
                        </p>
                        <p class="bjj-text-secondary">
                            Whether you are a novice stepping onto the mats for the first time or an experienced
                            competitor preparing for national championships, our certified black belt professors provide
                            systematic, ego-free guidance tailored to your development.
                        </p>

                        <!-- Dual CTA Action -->
                        <div class="bjj-hero-actions">
                            <a href="#programs" class="bjj-btn bjj-btn-primary">Learn More About <span
                                    class="bjj-arrow-icon">&nearr;</span></a>
                            <a href="tel:+919811024560" class="bjj-call-link">
                                <span class="bjj-call-icon-circle">&#9742;</span>
                                <span>Need Help? +91 98110 24560</span>
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- Reference Pattern 3: SERVICES Showcase Slider -->
        <section id="programs" class="bjj-services-section">
            <div class="bjj-services-container">
                <div class="bjj-services-header bjj-reveal">
                    <span class="bjj-service-script-tag" data-aos="text-wipe">Training</span>
                    <h2 class="bjj-service-heading" data-aos="text-tracking" data-aos-delay="100">CLASSES</h2>
                    <p class="bjj-service-sub" data-aos="fade-up" data-aos-delay="200">
                        Structured Gi, No-Gi, youth, and competition-focused Brazilian Jiu-Jitsu classes built for every
                        age and skill level.
                    </p>
                </div>

                <!-- Services Slider Wrap with Floating Navigation Controls -->
                <div class="bjj-services-slider-wrap bjj-reveal">
                    <!-- Nav Arrow Left -->
                    <button type="button" class="bjj-services-nav-btn bjj-services-prev" aria-label="Previous Classes">
                        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                            stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                            <path d="m15 18-6-6 6-6" />
                        </svg>
                    </button>

                    <!-- Nav Arrow Right -->
                    <button type="button" class="bjj-services-nav-btn bjj-services-next" aria-label="Next Classes">
                        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                            stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                            <path d="m9 18 6-6-6-6" />
                        </svg>
                    </button>

                    <!-- Slider Scroll Track -->
                    <div class="bjj-services-track" id="bjjServicesTrack" tabindex="0" role="region"
                        aria-label="Classes Carousel">
                        @foreach($courses as $course)
                            <a href="{{ route('courses', ['category' => $course->category]) }}" class="bjj-service-card" aria-label="{{ $course->title }}">
                                <img src="{{ asset($course->image_path ?? 'assets/images/bjj12.jpg') }}" alt="{{ $course->title }}"
                                    class="bjj-service-card-img" width="400" height="520" loading="lazy" decoding="async">
                                <div class="bjj-service-card-overlay"></div>
                                <h3 class="bjj-service-card-title">{{ strtoupper($course->title) }}</h3>
                            </a>
                        @endforeach
                    </div>

                    <!-- Pagination Indicator Dots -->
                    <div class="bjj-services-dots" id="bjjServicesDots" aria-label="Classes Slider Pagination">
                        @foreach($courses as $index => $course)
                            <button type="button" class="bjj-services-dot {{ $index === 0 ? 'active' : '' }}" data-index="{{ $index }}"
                                aria-label="Go to service slide {{ $index + 1 }}"></button>
                        @endforeach
                    </div>
                </div>

                <!-- Centered Solid "MORE CLASSES" Button (Exact Reference Match) -->
                <div class="bjj-services-action bjj-reveal">
                    <a href="{{ route('courses') }}" class="bjj-btn-more-classes">MORE CLASSES</a>
                </div>
            </div>
        </section>

        <!-- Reference Pattern: Champions Forged 50/50 Split Section -->
        <section class="bjj-champions-split-section" aria-label="Academy Heritage and Merit Milestones">
            <!-- Left Half: Dramatic Martial Arts Studio Photography -->
            <div class="bjj-champions-media bjj-reveal-left">
                <img src="{{ asset('assets/images/bjj7.jpg') }}" alt="Brazilian Jiu-Jitsu submission grappling drill in dark dojo"
                    class="bjj-champions-img" loading="lazy" decoding="async">
                <div class="bjj-champions-media-vignette" aria-hidden="true"></div>
            </div>

            <!-- Right Half: Headline, Narrative & 3-Stat Milestone Strip -->
            <div class="bjj-champions-content">
                <div class="bjj-champions-inner">
                    <h2 class="bjj-champions-title" data-aos="text-skew">Unleash Your Potential with BJJ India: Where
                        Champions Are Forged.</h2>
                    <p class="bjj-champions-desc" data-aos="fade-up" data-aos-delay="150">
                        Rooted in authentic Gracie Jiu-Jitsu lineage, our national federation unites structured mat
                        discipline, certified black belt instruction, and championship preparation for athletes across
                        every division.
                    </p>

                    <div class="bjj-champions-stats bjj-reveal">
                        <div class="bjj-champions-stat-item">
                            <div class="bjj-champions-stat-num">2K+</div>
                            <div class="bjj-champions-stat-lbl">Member Active</div>
                        </div>
                        <div class="bjj-champions-stat-item">
                            <div class="bjj-champions-stat-num">198+</div>
                            <div class="bjj-champions-stat-lbl">Award Winner</div>
                        </div>
                        <div class="bjj-champions-stat-item">
                            <div class="bjj-champions-stat-num">10+</div>
                            <div class="bjj-champions-stat-lbl">Years Experience</div>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- Reference Pattern 4: Why Students Grow Stronger (KickPro Reference Image 2 Top) -->
        <section class="bjj-section bjj-section-bg-primary">
            <div class="bjj-container">
                <div class="bjj-journey-grid">
                    <!-- Left: Testimonial Stories & Action -->
                    <div class="bjj-reveal">
                        <span class="bjj-section-tag" data-aos="text-wipe"><span class="bjj-tag-dot"></span> Why Choose
                            Us</span>
                        <h2 class="bjj-section-title" data-aos="text-skew" data-aos-delay="100">WHY STUDENTS GROW
                            STRONGER <span>WITH OUR GUIDANCE</span></h2>
                        <p class="bjj-lead" data-aos="fade-up" data-aos-delay="200">
                            With consistent training, focused instruction, and authentic mentorship, students unlock
                            their
                            true potential and become stronger every day on and off the mats.
                        </p>

                        <!-- Story 1 -->
                        <div class="bjj-story-card">
                            <img src="{{ asset('assets/images/coach4.jpg') }}" alt="Aarav Sharma" class="bjj-story-avatar" width="56"
                                height="56" decoding="async" loading="lazy">
                            <div>
                                <div class="bjj-story-name">Focus on Discipline and Confidence</div>
                                <div class="bjj-story-belt">Aarav Sharma &bull; Blue Belt Competitor</div>
                                <p class="bjj-story-quote">"The structured curriculum and patient coaches took me from
                                    zero martial experience to standing on a national championship podium."</p>
                            </div>
                        </div>

                        <!-- Story 2 -->
                        <div class="bjj-story-card">
                            <img src="{{ asset('assets/images/coach1.jpg') }}" alt="Meera Sen" class="bjj-story-avatar" width="56"
                                height="56" decoding="async" loading="lazy">
                            <div>
                                <div class="bjj-story-name">Structured Training Programs</div>
                                <div class="bjj-story-belt">Meera Sen &bull; Purple Belt Mentor</div>
                                <p class="bjj-story-quote">"Training here transformed my mental endurance and physical
                                    fitness. The mats are welcoming, safe, and profoundly empowering."</p>
                            </div>
                        </div>

                        <div class="bjj-hero-actions bjj-mt-lg">
                            <a href="#pricing" class="bjj-btn bjj-btn-primary">Book Free Trial <span
                                    class="bjj-arrow-icon">&nearr;</span></a>
                        </div>
                    </div>

                    <!-- Right: Offset Dual Images with Centered Floating Seal (KickPro Reference Image 2 Top) -->
                    <div class="bjj-journey-visuals bjj-reveal bjj-reveal-delay-2">
                        <div class="bjj-journey-frame-1">
                            <img src="{{ asset('assets/images/bjj10.jpg') }}" alt="Dynamic BJJ throw on mat" class="bjj-journey-img"
                                width="600" height="380" decoding="async" loading="lazy">
                        </div>
                        <div class="bjj-journey-frame-2">
                            <img src="{{ asset('assets/images/bjj9.jpg') }}" alt="BJJ grip fighting on mat" class="bjj-journey-img"
                                width="600" height="380" decoding="async" loading="lazy">
                        </div>
                        <div class="bjj-floating-seal">
                            <span class="bjj-floating-seal-icon">&#9733;</span>
                            <span class="bjj-floating-seal-text">EST. 2018<br>BJJ INDIA</span>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- Reference Pattern 5: Dark Section - Step-By-Step Training (KickPro Reference Image 2 Bottom) -->
        <section id="curriculum" class="bjj-section bjj-section-bg-dark-grid">
            <div class="bjj-container">
                <div class="bjj-curriculum-grid">
                    <!-- Left: Action Visuals with Floating Rating Widget (KickPro Reference Image 2 Bottom) -->
                    <div class="bjj-curriculum-visual-wrap bjj-reveal">
                        <div class="bjj-curriculum-img-wrap">
                            <img src="{{ asset('assets/images/bjj12.jpg') }}" alt="BJJ curriculum ground technique"
                                class="bjj-curriculum-img" width="800" height="520" decoding="async" loading="lazy">
                        </div>
                        <div class="bjj-curriculum-rating-card">
                            <div class="bjj-avatar-stack">
                                <img src="{{ asset('assets/images/coach1.jpg') }}" alt="Student" class="bjj-avatar-stack-item"
                                    decoding="async" loading="lazy">
                                <img src="{{ asset('assets/images/coach4.jpg') }}" alt="Student" class="bjj-avatar-stack-item"
                                    decoding="async" loading="lazy">
                                <img src="{{ asset('assets/images/coach5.jpg') }}" alt="Student" class="bjj-avatar-stack-item"
                                    decoding="async" loading="lazy">
                            </div>
                            <div class="bjj-rating-score-row">
                                <span>4.9</span> <span class="bjj-star">&#9733;</span>
                            </div>
                            <span class="bjj-rating-score-lbl">Students Review</span>
                        </div>
                    </div>

                    <!-- Right: 4 Sequential Step Rows (KickPro Reference Image 2 Bottom) -->
                    <div class="bjj-reveal bjj-reveal-delay-1">
                        <span class="bjj-section-tag" data-aos="text-wipe"><span class="bjj-tag-dot"></span> How It
                            Works</span>
                        <h2 class="bjj-section-title bjj-text-light" data-aos="text-skew" data-aos-delay="100">
                            STEP-BY-STEP TRAINING FOR <span>LASTING MARTIAL
                                STRENGTH</span></h2>
                        <p class="bjj-lead bjj-text-accent" data-aos="fade-up" data-aos-delay="200">
                            A clear, measurable martial curriculum engineered so you develop authentic confidence on the
                            mats.
                        </p>

                        <!-- Step 01 -->
                        <div class="bjj-step-card">
                            <div class="bjj-step-number">01</div>
                            <div>
                                <h3 class="bjj-step-title">Step 1: Free Trial Introduction</h3>
                                <p class="bjj-step-desc">Experience our teaching style, safe environment, and certified
                                    instructors firsthand in an onboarding session.</p>
                            </div>
                        </div>

                        <!-- Step 02 -->
                        <div class="bjj-step-card">
                            <div class="bjj-step-number">02</div>
                            <div>
                                <h3 class="bjj-step-title">Step 2: Choose Training Program</h3>
                                <p class="bjj-step-desc">Select from Gi Fundamentals, No-Gi Submission Wrestling, or
                                    youth pathways matched to your goals.</p>
                            </div>
                        </div>

                        <!-- Step 03 -->
                        <div class="bjj-step-card">
                            <div class="bjj-step-number">03</div>
                            <div>
                                <h3 class="bjj-step-title">Step 3: Begin Regular Practice</h3>
                                <p class="bjj-step-desc">Build routine mat hours, technical escapes, positional control,
                                    and drill under patient professor supervision.</p>
                            </div>
                        </div>

                        <!-- Step 04 -->
                        <div class="bjj-step-card">
                            <div class="bjj-step-number">04</div>
                            <div>
                                <h3 class="bjj-step-title">Step 4: Grow Strong &mdash; Mind &amp; Body</h3>
                                <p class="bjj-step-desc">Apply techniques in live rounds, test yourself in sanctioned
                                    opens, and progress systematically through rank.</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- Reference Pattern 6: Our Trainers (Elevated Editorial Roster) -->
        <section id="coaches" class="bjj-trainers-dark-section">
            <div class="bjj-container">
                <div class="bjj-trainers-header bjj-reveal">
                    <span class="bjj-trainers-script-tag">Black Belt Faculty</span>
                    <h2 class="bjj-trainers-title" data-aos="text-tracking" data-aos-delay="100">OUR
                        <span>TRAINERS</span></h2>
                    <p class="bjj-trainers-sub">
                        IBJJF-certified black belts and national champions dedicated to technical precision and
                        mentorship.
                    </p>
                </div>

                <div class="bjj-trainers-grid bjj-reveal">
                    @foreach($coaches as $coach)
                        <a href="{{ route('trainers', ['coach' => $coach->slug]) }}" class="bjj-trainer-card"
                            aria-label="{{ $coach->name }} - {{ $coach->title }}">
                            <img src="{{ asset($coach->image_path ?? 'assets/images/coach1.jpg') }}" alt="{{ $coach->name }}"
                                class="bjj-trainer-img" loading="lazy" decoding="async">
                            <div class="bjj-trainer-overlay"></div>
                            <span class="bjj-trainer-rank">
                                <span class="bjj-trainer-belt-bar" aria-hidden="true"></span>
                                {{ $coach->belt_rank }}
                            </span>
                            <div class="bjj-trainer-info">
                                <div class="bjj-trainer-role">{{ $coach->title }}</div>
                                <h3 class="bjj-trainer-name">{{ strtoupper($coach->name) }}</h3>
                                <div class="bjj-trainer-meta">
                                    <span>{{ $coach->gym ? $coach->gym->name . ' • ' . $coach->gym->city : $coach->lineage }}</span>
                                    <span class="bjj-trainer-cta">Profile <span class="bjj-arrow-icon">&nearr;</span></span>
                                </div>
                            </div>
                        </a>
                    @endforeach
                </div>

                <!-- Centered Athletic "VIEW ALL COACHES" Action Button -->
                <div class="bjj-trainers-action bjj-reveal">
                    <a href="{{ route('trainers') }}" class="bjj-btn-view-all">
                        VIEW ALL COACHES <span class="bjj-arrow-icon">&rarr;</span>
                    </a>
                </div>
            </div>
        </section>

        <!-- Reference Pattern 7: Core Feature Split Banner (KickPro Reference Image 3) -->
        <section class="bjj-section bjj-section-bg-primary">
            <div class="bjj-container">
                <div class="bjj-promo-banner-split bjj-reveal">
                    <!-- Left: Promo Info & Dual Feature Boxes (KickPro Reference Image 3) -->
                    <div>
                        <span class="bjj-section-tag" data-aos="text-wipe"><span class="bjj-tag-dot"></span> Core
                            Feature</span>
                        <h2 class="bjj-h2 bjj-text-light bjj-mt-md" data-aos="text-skew" data-aos-delay="100">CORE
                            FEATURES DRIVING <span>DISCIPLINE AND REAL
                                GROWTH</span></h2>
                        <p class="bjj-text-accent bjj-mt-sm">
                            Experience the life-changing physical and mental benefits of Brazilian Jiu-Jitsu. Train on
                            world-class spring-loaded mats with supportive teammates.
                        </p>

                        <div class="bjj-promo-box-grid">
                            <div class="bjj-promo-stat-box">
                                <div class="bjj-promo-stat-title">&#9670; Certified Instructors</div>
                                <div class="bjj-promo-stat-sub">Our instructors are verified black belt professionals
                                    with international pedigree.</div>
                                <ul class="bjj-promo-checklist">
                                    <li class="bjj-promo-check-item">&#10003; Focus on Mental Strength</li>
                                    <li class="bjj-promo-check-item">&#10003; Safe and Supportive Dojo</li>
                                </ul>
                            </div>
                            <div class="bjj-promo-stat-box">
                                <div class="bjj-promo-stat-title">&#9650; Age-Specific Training</div>
                                <div class="bjj-promo-stat-sub">Systematic programs tailored for children, adult
                                    beginners, and active competitors.</div>
                                <ul class="bjj-promo-checklist">
                                    <li class="bjj-promo-check-item">&#10003; Olympic-Grade Dollamur Mats</li>
                                    <li class="bjj-promo-check-item">&#10003; Verified IBJJF Lineage</li>
                                </ul>
                            </div>
                        </div>

                        <div class="bjj-hero-actions">
                            <a href="#pricing" class="bjj-btn bjj-btn-accent">Claim Free 3-Day Pass <span
                                    class="bjj-arrow-icon">&nearr;</span></a>
                            <a href="tel:+919811024560" class="bjj-call-link">
                                <span class="bjj-call-icon-circle">&#9742;</span>
                                <span class="bjj-text-light">Call Mat Desk: +91 98110 24560</span>
                            </a>
                        </div>
                    </div>

                    <!-- Right: Martial Artist Action Cutout Photo Frame (KickPro Reference Image 3) -->
                    <div class="bjj-promo-img-frame">
                        <img src="{{ asset('assets/images/img4.jpg') }}" alt="Martial arts training in dojo" class="bjj-promo-img"
                            width="900" height="400" decoding="async" loading="lazy">
                    </div>
                </div>
            </div>
        </section>

        <!-- Reference Pattern 8: Choose Your Plan (Exact Match to Reference Layout) -->
        <section id="pricing" class="bjj-pricing-dark-section">
            <div class="bjj-container">
                <div class="bjj-pricing-ref-header bjj-reveal">
                    <span class="bjj-pricing-ref-bar"></span>
                    <span class="bjj-pricing-ref-tag" data-aos="text-wipe">Start The Process</span>
                    <h2 class="bjj-pricing-ref-title" data-aos="text-tracking" data-aos-delay="100">CHOOSE YOUR PLAN
                    </h2>
                </div>

                <div class="bjj-plan-ref-grid bjj-reveal">
                    @foreach($plans as $plan)
                        <div class="bjj-plan-ref-card {{ $plan->is_popular ? 'featured' : '' }}">
                            @if($plan->is_popular)
                                <div class="bjj-plan-ref-popular-tag">{{ $plan->badge ?? 'Most Popular' }}</div>
                            @endif
                            <h3 class="bjj-plan-ref-name">{{ strtoupper($plan->name) }}</h3>
                            <div class="bjj-plan-ref-sub">{{ $plan->badge ?? 'Coach and Exercise' }}</div>
                            <div class="bjj-plan-ref-price">&#8377;{{ number_format($plan->price) }}</div>
                            <div class="bjj-plan-ref-cycle">per {{ $plan->billing_cycle }}</div>
                            <div class="bjj-plan-ref-includes">Training Session Includes</div>
                            <div class="bjj-plan-ref-divider"></div>
                            @if(!empty($plan->features))
                                <ul class="bjj-plan-ref-list">
                                    @foreach($plan->features as $feature)
                                        <li>{{ $feature }}</li>
                                    @endforeach
                                </ul>
                            @endif
                            <a href="{{ route('contact') }}" class="bjj-plan-ref-btn {{ $plan->is_popular ? 'bjj-plan-ref-btn-dark' : 'bjj-plan-ref-btn-accent' }}">CHOOSE</a>
                        </div>
                    @endforeach
                </div>

                <!-- Trust Guarantees Row -->
                <div class="bjj-pricing-ref-trust bjj-reveal">
                    <div><span>&#10003;</span> No Hidden Fees</div>
                    <div><span>&#10003;</span> Cancel Anytime with 14 Days Notice</div>
                    <div><span>&#10003;</span> Free Official Gi on Annual Memberships</div>
                    <div><span>&#10003;</span> 7-Day Money-Back Satisfaction Guarantee</div>
                </div>
            </div>
        </section>

        <!-- Reference Pattern 9: Light Theme Client Feedback Section (Athlete & Outlined Typography) -->
        <section class="bjj-feedback-section">
            <div class="bjj-container">
                <div class="bjj-feedback-grid">
                    <!-- Left Column: Bespoke Martial Arts Athlete Dossier & Lineage Composition -->
                    <div class="bjj-feedback-media-col bjj-reveal-left">
                        <!-- Editorial Vertical Lineage Spine Watermark -->
                        <div class="bjj-feedback-editorial-spine" aria-hidden="true">
                            <span class="bjj-spine-track">VERIFIED ATHLETE DOSSIER &bull; REAL VOICES &bull; EST.
                                2018</span>
                            <span class="bjj-spine-code">BJJ-IND // 042</span>
                        </div>

                        <!-- Architectural Image Showcase -->
                        <div class="bjj-feedback-dossier-wrap">
                            <!-- Architectural Accent Frame Backdrop -->
                            <div class="bjj-feedback-frame-accent" aria-hidden="true"></div>

                            <!-- Official Federation Lineage Seal (Circular Martial Stamp) -->
                            <div class="bjj-feedback-seal-stamp" title="Certified BJJ India Athlete Forum">
                                <svg class="bjj-seal-svg" viewBox="0 0 120 120" aria-hidden="true">
                                    <defs>
                                        <path id="sealCirclePath"
                                            d="M 60, 60 m -44, 0 a 44,44 0 1,1 88,0 a 44,44 0 1,1 -88,0" />
                                    </defs>
                                    <circle cx="60" cy="60" r="56" class="bjj-seal-outer-ring" />
                                    <circle cx="60" cy="60" r="50" class="bjj-seal-inner-ring" />
                                    <text class="bjj-seal-text">
                                        <textPath href="#sealCirclePath" startOffset="0%">
                                            BJJ INDIA &bull; VERIFIED ATHLETE REVIEWS &bull;
                                        </textPath>
                                    </text>
                                    <!-- Center Emblem: 4.9 Score & Laurel/Stars -->
                                    <circle cx="60" cy="60" r="30" class="bjj-seal-center-core" />
                                    <text x="60" y="56" text-anchor="middle" class="bjj-seal-score">4.9</text>
                                    <text x="60" y="69" text-anchor="middle"
                                        class="bjj-seal-stars">&#9733;&#9733;&#9733;&#9733;&#9733;</text>
                                    <text x="60" y="78" text-anchor="middle" class="bjj-seal-sub">EXCELLENCE</text>
                                </svg>
                            </div>

                            <!-- Main Martial Artist Standing Portrait -->
                            <div class="bjj-feedback-main-frame">
                                <img src="{{ asset('assets/images/coach4.jpg') }}" alt="Dedicated BJJ India Practitioner in Gi"
                                    class="bjj-feedback-portrait-img" width="370" height="490" loading="lazy"
                                    decoding="async">

                                <!-- Integrated BJJ Black Belt & Rank Bar Overlay (Authentic Martial Element) -->
                                <div class="bjj-feedback-belt-bar">
                                    <div class="bjj-belt-black-strap">
                                        <div class="bjj-belt-text-group">
                                            <span class="bjj-belt-label">ACADEMY MERIT DATABASE</span>
                                            <span class="bjj-belt-sub">1,450+ Verified Member Profiles</span>
                                        </div>
                                        <div class="bjj-belt-rank-sleeve" aria-label="4th Degree Black Belt Bar">
                                            <span class="bjj-belt-stripe"></span>
                                            <span class="bjj-belt-stripe"></span>
                                            <span class="bjj-belt-stripe"></span>
                                            <span class="bjj-belt-stripe"></span>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- Dojo Mat Action Pass (Editorial Photographic Strip) -->
                            <div class="bjj-feedback-action-pass">
                                <div class="bjj-action-pass-header">
                                    <span class="bjj-pass-dot"></span>
                                    <span class="bjj-pass-title">MAT-SIDE ARCHIVE</span>
                                    <span class="bjj-pass-id">#08</span>
                                </div>
                                <div class="bjj-action-pass-img-wrap">
                                    <img src="{{ asset('assets/images/bjj2.jpg') }}"
                                        alt="Live sparring drills on regulation tatami mats" class="bjj-action-pass-img"
                                        width="165" height="110" loading="lazy" decoding="async">
                                </div>
                                <div class="bjj-action-pass-footer">
                                    <span>LIVE DRILLS &bull; ALL BELTS</span>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Right Column: Elevated Feedback Card & Slider -->
                    <div class="bjj-feedback-content-col bjj-reveal-right">
                        <div class="bjj-feedback-header">
                            <span class="bjj-section-tag" data-aos="text-wipe"><span class="bjj-tag-dot"></span>
                                Testimonials</span>
                            <h2 class="bjj-section-title" data-aos="text-skew" data-aos-delay="100">WHAT OUR
                                <span>MEMBERS SAY</span></h2>
                            <p class="bjj-section-subtitle" data-aos="fade-up" data-aos-delay="200">
                                Genuine experiences from practitioners, competitors, and parents training across our
                                national network.
                            </p>
                        </div>

                        <!-- Elevated Review Card -->
                        <div class="bjj-feedback-card-wrap">
                            <!-- Card Top Meta & Navigation Arrows -->
                            <div class="bjj-feedback-card-top">
                                <span class="bjj-feedback-category-pill" id="bjjFeedbackCategory">✦ Adult
                                    Fundamentals</span>
                                <div class="bjj-feedback-stars-wrap">
                                    <span class="bjj-feedback-stars">&#9733;&#9733;&#9733;&#9733;&#9733;</span>
                                    <span class="bjj-feedback-score">5.0</span>
                                </div>
                                <div class="bjj-feedback-card-arrows">
                                    <button type="button" class="bjj-feedback-arrow-btn bjj-feedback-prev"
                                        aria-label="Previous Testimonial">
                                        <svg width="18" height="18" viewBox="0 0 24 24" fill="none"
                                            stroke="currentColor" stroke-width="2.5" stroke-linecap="round"
                                            stroke-linejoin="round">
                                            <path d="m15 18-6-6 6-6" />
                                        </svg>
                                    </button>
                                    <button type="button" class="bjj-feedback-arrow-btn bjj-feedback-next"
                                        aria-label="Next Testimonial">
                                        <svg width="18" height="18" viewBox="0 0 24 24" fill="none"
                                            stroke="currentColor" stroke-width="2.5" stroke-linecap="round"
                                            stroke-linejoin="round">
                                            <path d="m9 18 6-6-6-6" />
                                        </svg>
                                    </button>
                                </div>
                            </div>

                            <!-- Slider Container -->
                            <div class="bjj-feedback-slider">
                                @foreach($testimonials as $index => $testimonial)
                                    <div class="bjj-feedback-slide {{ $index === 0 ? 'active' : '' }}">
                                        <p class="bjj-feedback-quote">&ldquo;{{ $testimonial->quote }}&rdquo;</p>
                                        <div class="bjj-feedback-author-row">
                                            <img src="{{ asset($testimonial->image_path ?? 'assets/images/coach2.jpg') }}" alt="{{ $testimonial->author_name }}"
                                                class="bjj-feedback-author-img" width="60" height="60" loading="lazy"
                                                decoding="async">
                                            <div class="bjj-feedback-author-details">
                                                <div class="bjj-feedback-author-name">
                                                    {{ $testimonial->author_name }} <span class="bjj-feedback-check"
                                                        title="Verified Member">&#10004;</span>
                                                </div>
                                                <span class="bjj-feedback-author-role">{{ $testimonial->subtitle }}</span>
                                            </div>
                                        </div>
                                    </div>
                                @endforeach
                            </div>

                            <!-- Pagination Dots -->
                            <div class="bjj-feedback-dots">
                                @foreach($testimonials as $index => $testimonial)
                                    <button type="button" class="bjj-feedback-dot {{ $index === 0 ? 'active' : '' }}" aria-label="Slide {{ $index + 1 }}"></button>
                                @endforeach
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Feedback Bottom Trust Bar -->
                <div class="bjj-feedback-footer-trust bjj-reveal">
                    <div class="bjj-testimonial-link-lead">
                        Ready to step onto the mats? &mdash; <a href="{{ route('contact') }}#contact-form"
                            class="bjj-btn-link">Book a Free Trial Class <span class="bjj-arrow-icon">&nearr;</span></a>
                    </div>
                </div>
            </div>
        </section>

        <!-- Reference Pattern: Upcoming Competitions Section with Fighter Cutout -->
        <section id="competitions" class="bjj-home-news-section">
            <div class="bjj-container">
                <div class="bjj-home-news-grid">
                    <!-- Left Column: Sanctioned Tournaments Stack -->
                    <div class="bjj-home-news-left bjj-reveal-left">
                        <div class="bjj-home-news-header">
                            <span class="bjj-home-news-script">Tournaments</span>
                            <h2 class="bjj-home-news-title" data-aos="text-tracking" data-aos-delay="100">UPCOMING
                                COMPETITIONS</h2>
                        </div>

                        <div class="bjj-home-news-list">
                            @foreach($competitions as $comp)
                                <article class="bjj-home-news-item">
                                    <div class="bjj-home-news-thumb-wrap">
                                        <img src="{{ asset($comp->banner_image ?? 'assets/images/bjj8.jpg') }}"
                                            alt="{{ $comp->title }}" class="bjj-home-news-thumb"
                                            loading="lazy" decoding="async">
                                    </div>
                                    <div class="bjj-home-news-content">
                                        <span class="bjj-home-news-date">
                                            {{ $comp->start_date->format('M d') }}{{ $comp->end_date ? '–' . $comp->end_date->format('d, Y') : $comp->start_date->format(', Y') }} &bull; {{ $comp->city }}
                                        </span>
                                        <h3 class="bjj-home-news-heading">
                                            <a href="{{ route('competitions.show', $comp->slug) }}">
                                                {!! str_replace(['vs.', 'VS.'], '<span class="bjj-title-vs">VS.</span>', e(strtoupper($comp->title))) !!}
                                            </a>
                                        </h3>
                                        <p class="bjj-home-news-desc">{{ $comp->summary }}</p>
                                    </div>
                                </article>
                            @endforeach
                        </div>

                        <a href="{{ route('competitions.index') }}" class="bjj-home-news-view-all">View All Competitions &amp; Brackets <span
                                class="bjj-arrow-icon">&rarr;</span></a>
                    </div>

                    <!-- Right Column: Standing Cutout Martial Artist -->
                    <div class="bjj-home-news-fighter-wrap bjj-reveal-right">
                        <img src="{{ asset('assets/images/bjj-news-fighter.png') }}" alt="Indian BJJ Black Belt Athlete in White Gi"
                            class="bjj-home-news-fighter-img" loading="lazy" decoding="async">
                    </div>
                </div>
            </div>
        </section>

  

        <!-- Final CTA Banner Section -->
        <section class="bjj-cta-section bjj-section-bg-primary">
            <div class="bjj-container">
                <div class="bjj-cta-banner">
                    <div>
                        <span class="bjj-badge bjj-badge-accent">&#9733; JOIN THE NATIONAL ACADEMY</span>
                        <h2 class="bjj-h2 bjj-mt-md bjj-text-light" data-aos="text-skew" data-aos-delay="100">READY TO
                            STEP ONTO THE MATS?</h2>
                        <p class="bjj-text-accent bjj-mt-sm" data-aos="fade-up" data-aos-delay="200">
                            Book your complimentary introduction class today. Loaner Gi provided for first-time
                            visitors.
                        </p>
                    </div>
                    <div>
                        <a href="{{ route('contact') }}" class="bjj-btn bjj-btn-accent bjj-btn-lg">Start Free Trial Today <span
                                class="bjj-arrow-icon">&nearr;</span></a>
                    </div>
                </div>
            </div>
        </section>
    
@endsection
