@extends('layouts.app')

@section('title', 'Courses & Training Programs | BJJ India Associates')

@section('content')

        <!-- Page Banner Hero with Background Image -->
        <section class="bjj-hero bjj-hero-bg-courses">
            <div class="bjj-container">
                <div class="bjj-hero-content">
                    <div class="bjj-hero-badge">
                        <span class="bjj-badge bjj-badge-accent">Structured Curriculum &bull; All Belt Levels</span>
                    </div>
                    <h1 class="bjj-hero-title">BRAZILIAN JIU-JITSU <span>COURSES &amp; TRACKS</span></h1>
                    <p class="bjj-hero-lead">
                        Progressive, syllabus-driven Gi and No-Gi programs crafted for absolute beginners, youth
                        athletes, working professionals, and national podium competitors.
                    </p>
                    <div class="bjj-hero-actions bjj-mt-md">
                        <a href="#catalog" class="bjj-btn bjj-btn-accent">Explore All Courses &darr;</a>
                        <a href="{{ route('contact') }}" class="bjj-btn bjj-btn-outline-light">Book Free Trial Class</a>
                    </div>
                    <div class="bjj-page-hero-stats">
                        <div class="bjj-page-hero-stat">
                            <strong>6 Tracks</strong>
                            <span>Specialized Programs</span>
                        </div>
                        <div class="bjj-page-hero-stat">
                            <strong>60 Min</strong>
                            <span>Guided Mat Sessions</span>
                        </div>
                        <div class="bjj-page-hero-stat">
                            <strong>7 Days</strong>
                            <span>Weekly Training Access</span>
                        </div>
                        <div class="bjj-page-hero-stat">
                            <strong>Loaner Gi</strong>
                            <span>Provided For Free Trial</span>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- Section 1: Filterable Course Catalog (Warm Sand Surface) -->
        <section id="catalog" class="bjj-section bjj-section-bg-secondary">
            <div class="bjj-container">
                <div class="bjj-section-header bjj-text-center bjj-reveal">
                    <span class="bjj-section-tag"><span class="bjj-tag-dot"></span> Training Programs</span>
                    <h2 class="bjj-section-title">CHOOSE YOUR <span>MAT PATHWAY</span></h2>
                    <p class="bjj-lead">
                        Filter by discipline or age group to explore structured syllabi, session pace, and lead black belt faculty.
                    </p>
                </div>

                <!-- Interactive Filter Buttons -->
                <div class="bjj-filter-nav bjj-mb-xl bjj-reveal" id="bjjCourseFilters" role="tablist"
                    aria-label="Filter courses by category">
                    <button type="button" class="bjj-filter-btn active" data-course-filter="all">All Tracks (6)</button>
                    <button type="button" class="bjj-filter-btn" data-course-filter="gi">Gi &amp; Fundamentals</button>
                    <button type="button" class="bjj-filter-btn" data-course-filter="nogi">No-Gi Grappling</button>
                    <button type="button" class="bjj-filter-btn" data-course-filter="youth">Youth &amp; Women</button>
                    <button type="button" class="bjj-filter-btn" data-course-filter="elite">Competition &amp; Private</button>
                </div>

                <!-- Course Cards Grid -->
                <div class="bjj-courses-grid">
                    <!-- Course 1: Introduction to BJJ & Gi Fundamentals -->
                    <article class="bjj-course-card bjj-reveal" data-course-cat="gi">
                        <div class="bjj-course-media">
                            <img src="{{ asset('assets/images/bjj4.webp') }}" alt="Brazilian Jiu-Jitsu Gi Fundamentals class on mats"
                                class="bjj-course-img" loading="lazy" decoding="async">
                            <div class="bjj-course-media-overlay"></div>
                            <span class="bjj-course-level-badge">01 &bull; Beginner Friendly</span>
                            <span class="bjj-course-format-pill">Traditional Gi</span>
                        </div>
                        <div class="bjj-course-body">
                            <h3 class="bjj-course-title">Introduction to BJJ &amp; Gi Fundamentals</h3>
                            <p class="bjj-course-desc">
                                Build an unshakeable foundation in posture, hip escapes, guard retention, and positional control in the Gi.
                            </p>
                            <div class="bjj-course-specs">
                                <div class="bjj-course-spec"><span>Duration</span><strong>60 Mins</strong></div>
                                <div class="bjj-course-spec"><span>Frequency</span><strong>4x / Week</strong></div>
                                <div class="bjj-course-spec"><span>Progression</span><strong>White &rarr; Blue</strong></div>
                            </div>
                            <ul class="bjj-course-points">
                                <li><span>&#10003;</span> Safe breakfalls, escapes &amp; closed guard mechanics</li>
                                <li><span>&#10003;</span> Lapel &amp; sleeve grip control fundamentals</li>
                                <li><span>&#10003;</span> Zero prior martial arts experience required</li>
                            </ul>
                            <div class="bjj-course-footer">
                                <a href="{{ route('trainers', ['coach' => 'arjun-kapoor']) }}" class="bjj-course-coach">
                                    Lead Instructor
                                    <strong>Prof. Arjun Kapoor &nearr;</strong>
                                </a>
                                <a href="{{ route('contact') }}" class="bjj-btn bjj-btn-primary bjj-btn-sm">Book Trial &rarr;</a>
                            </div>
                        </div>
                    </article>

                    <!-- Course 2: No-Gi Submission Grappling -->
                    <article class="bjj-course-card bjj-reveal" data-course-cat="nogi">
                        <div class="bjj-course-media">
                            <img src="{{ asset('assets/images/bjj1.jpg') }}" alt="Athletes training No-Gi submission grappling"
                                class="bjj-course-img" loading="lazy" decoding="async">
                            <div class="bjj-course-media-overlay"></div>
                            <span class="bjj-course-level-badge">02 &bull; All Levels</span>
                            <span class="bjj-course-format-pill">No-Gi Grappling</span>
                        </div>
                        <div class="bjj-course-body">
                            <h3 class="bjj-course-title">No-Gi Submission Wrestling</h3>
                            <p class="bjj-course-desc">
                                Fast-paced submission grappling built around underhooks, bodylock takedowns, scrambles, and back-take chains.
                            </p>
                            <div class="bjj-course-specs">
                                <div class="bjj-course-spec"><span>Duration</span><strong>60 Mins</strong></div>
                                <div class="bjj-course-spec"><span>Frequency</span><strong>5x / Week</strong></div>
                                <div class="bjj-course-spec"><span>Intensity</span><strong>High Tempo</strong></div>
                            </div>
                            <ul class="bjj-course-points">
                                <li><span>&#10003;</span> Takedown entries, snapdowns &amp; mat returns</li>
                                <li><span>&#10003;</span> Darce, guillotine &amp; rear-naked choke sequences</li>
                                <li><span>&#10003;</span> Leg entanglement defense &amp; passing flow</li>
                            </ul>
                            <div class="bjj-course-footer">
                                <a href="{{ route('trainers', ['coach' => 'rahul-verma']) }}" class="bjj-course-coach">
                                    Lead Instructor
                                    <strong>Coach Rahul Verma &nearr;</strong>
                                </a>
                                <a href="{{ route('contact') }}" class="bjj-btn bjj-btn-primary bjj-btn-sm">Book Trial &rarr;</a>
                            </div>
                        </div>
                    </article>

                    <!-- Course 3: Youth & Kids BJJ Academy -->
                    <article class="bjj-course-card bjj-reveal" data-course-cat="youth gi">
                        <div class="bjj-course-media">
                            <img src="{{ asset('assets/images/course-youth.jpg') }}"
                                alt="Indian BJJ black belt instructor teaching young kids in Gis"
                                class="bjj-course-img" loading="lazy" decoding="async">
                            <div class="bjj-course-media-overlay"></div>
                            <span class="bjj-course-level-badge">03 &bull; Ages 6&ndash;15</span>
                            <span class="bjj-course-format-pill">Youth &amp; Teens</span>
                        </div>
                        <div class="bjj-course-body">
                            <h3 class="bjj-course-title">Youth &amp; Teens Martial Academy</h3>
                            <p class="bjj-course-desc">
                                Age-grouped classes building balance, bully-proof verbal &amp; physical confidence, and respectful discipline.
                            </p>
                            <div class="bjj-course-specs">
                                <div class="bjj-course-spec"><span>Duration</span><strong>50 Mins</strong></div>
                                <div class="bjj-course-spec"><span>Frequency</span><strong>3x / Week</strong></div>
                                <div class="bjj-course-spec"><span>Focus</span><strong>Anti-Bullying</strong></div>
                            </div>
                            <ul class="bjj-course-points">
                                <li><span>&#10003;</span> Non-striking control &amp; calm conflict resolution</li>
                                <li><span>&#10003;</span> IBJJF youth belt &amp; stripe milestones</li>
                                <li><span>&#10003;</span> Agility drills &amp; cooperative partner games</li>
                            </ul>
                            <div class="bjj-course-footer">
                                <a href="{{ route('trainers', ['coach' => 'ananya-sen']) }}" class="bjj-course-coach">
                                    Lead Instructor
                                    <strong>Prof. Ananya Sen &nearr;</strong>
                                </a>
                                <a href="{{ route('contact') }}" class="bjj-btn bjj-btn-primary bjj-btn-sm">Book Trial &rarr;</a>
                            </div>
                        </div>
                    </article>

                    <!-- Course 4: Women's BJJ & Practical Self-Defense -->
                    <article class="bjj-course-card bjj-reveal" data-course-cat="youth gi">
                        <div class="bjj-course-media">
                            <img src="{{ asset('assets/images/bjj13.jpg') }}" alt="Female BJJ practitioner demonstrating focused stance"
                                class="bjj-course-img bjj-course-img-top" loading="lazy" decoding="async">
                            <div class="bjj-course-media-overlay"></div>
                            <span class="bjj-course-level-badge">04 &bull; Women Only Option</span>
                            <span class="bjj-course-format-pill">Self-Defense</span>
                        </div>
                        <div class="bjj-course-body">
                            <h3 class="bjj-course-title">Women&rsquo;s BJJ &amp; Empowerment</h3>
                            <p class="bjj-course-desc">
                                Welcoming, ego-free sessions emphasizing leverage over strength, grip breaks, pin escapes, and confidence.
                            </p>
                            <div class="bjj-course-specs">
                                <div class="bjj-course-spec"><span>Duration</span><strong>60 Mins</strong></div>
                                <div class="bjj-course-spec"><span>Frequency</span><strong>3x / Week</strong></div>
                                <div class="bjj-course-spec"><span>Setting</span><strong>Ego-Free Mats</strong></div>
                            </div>
                            <ul class="bjj-course-points">
                                <li><span>&#10003;</span> Escaping mount, side control &amp; wrist grabs</li>
                                <li><span>&#10003;</span> Technical guard attacks for smaller frames</li>
                                <li><span>&#10003;</span> Supportive all-women sparring community</li>
                            </ul>
                            <div class="bjj-course-footer">
                                <a href="{{ route('trainers', ['coach' => 'ananya-sen']) }}" class="bjj-course-coach">
                                    Lead Instructor
                                    <strong>Prof. Ananya Sen &nearr;</strong>
                                </a>
                                <a href="{{ route('contact') }}" class="bjj-btn bjj-btn-primary bjj-btn-sm">Book Trial &rarr;</a>
                            </div>
                        </div>
                    </article>

                    <!-- Course 5: Competition Team & Positional Sparring -->
                    <article class="bjj-course-card bjj-reveal" data-course-cat="elite nogi gi">
                        <div class="bjj-course-media">
                            <img src="{{ asset('assets/images/bjj8.jpg') }}" alt="Competition BJJ guard sweep in tournament training"
                                class="bjj-course-img" loading="lazy" decoding="async">
                            <div class="bjj-course-media-overlay"></div>
                            <span class="bjj-course-level-badge">05 &bull; Blue Belt+ / Comp</span>
                            <span class="bjj-course-format-pill">IBJJF Prep</span>
                        </div>
                        <div class="bjj-course-body">
                            <h3 class="bjj-course-title">National Competition Squad</h3>
                            <p class="bjj-course-desc">
                                High-intensity situational sparring, IBJJF point-scoring tactics, and conditioning for active circuit athletes.
                            </p>
                            <div class="bjj-course-specs">
                                <div class="bjj-course-spec"><span>Duration</span><strong>75 Mins</strong></div>
                                <div class="bjj-course-spec"><span>Frequency</span><strong>5x / Week</strong></div>
                                <div class="bjj-course-spec"><span>Ruleset</span><strong>IBJJF &amp; ADCC</strong></div>
                            </div>
                            <ul class="bjj-course-points">
                                <li><span>&#10003;</span> Clock management, advantages &amp; sweeps</li>
                                <li><span>&#10003;</span> Timed 6-minute shark-tank positional rounds</li>
                                <li><span>&#10003;</span> Video match review with black belt coaches</li>
                            </ul>
                            <div class="bjj-course-footer">
                                <a href="{{ route('trainers', ['coach' => 'vikram-rao']) }}" class="bjj-course-coach">
                                    Head Master
                                    <strong>Prof. Vikram Rao &nearr;</strong>
                                </a>
                                <a href="{{ route('contact') }}" class="bjj-btn bjj-btn-primary bjj-btn-sm">Apply Now &rarr;</a>
                            </div>
                        </div>
                    </article>

                    <!-- Course 6: Executive Masters & Private 1-on-1 -->
                    <article class="bjj-course-card bjj-reveal" data-course-cat="elite gi">
                        <div class="bjj-course-media">
                            <img src="{{ asset('assets/images/bjj7.jpg') }}" alt="Executive Masters and Private 1-on-1 BJJ coaching"
                                class="bjj-course-img" loading="lazy" decoding="async">
                            <div class="bjj-course-media-overlay"></div>
                            <span class="bjj-course-level-badge">06 &bull; 35+ / 1-on-1</span>
                            <span class="bjj-course-format-pill">Private &amp; Masters</span>
                        </div>
                        <div class="bjj-course-body">
                            <h3 class="bjj-course-title">Executive Masters &amp; Private 1-on-1</h3>
                            <p class="bjj-course-desc">
                                Joint-friendly, precision-focused Jiu-Jitsu for professionals 35+, plus bespoke 1-on-1 technical coaching.
                            </p>
                            <div class="bjj-course-specs">
                                <div class="bjj-course-spec"><span>Duration</span><strong>60 Mins</strong></div>
                                <div class="bjj-course-spec"><span>Schedule</span><strong>Flexible Slots</strong></div>
                                <div class="bjj-course-spec"><span>Pacing</span><strong>Longevity Focus</strong></div>
                            </div>
                            <ul class="bjj-course-points">
                                <li><span>&#10003;</span> Controlled pressure passing &amp; low-impact rolls</li>
                                <li><span>&#10003;</span> Customized game-plan &amp; mobility warmups</li>
                                <li><span>&#10003;</span> Morning &amp; late-evening private mat availability</li>
                            </ul>
                            <div class="bjj-course-footer">
                                <a href="{{ route('trainers', ['coach' => 'vikram-rao']) }}" class="bjj-course-coach">
                                    Senior Faculty
                                    <strong>Prof. Vikram Rao &nearr;</strong>
                                </a>
                                <a href="{{ route('contact') }}" class="bjj-btn bjj-btn-primary bjj-btn-sm">Schedule 1-on-1 &rarr;</a>
                            </div>
                        </div>
                    </article>
                </div>
            </div>
        </section>

        <!-- Section 2: Interactive Weekly Mat Timetable (Light Primary Surface) -->
        <section id="schedule" class="bjj-section bjj-section-bg-primary">
            <div class="bjj-container">
                <div class="bjj-section-header bjj-text-center bjj-reveal">
                    <span class="bjj-section-tag"><span class="bjj-tag-dot"></span> Weekly Timetable</span>
                    <h2 class="bjj-section-title">ACADEMY <span>MAT SCHEDULE</span></h2>
                    <p class="bjj-lead">
                        Morning, evening, and weekend batches at our flagship New Delhi National Center so you never miss
                        a mat session.
                    </p>
                </div>

                <div class="bjj-schedule-container bjj-schedule-modern bjj-reveal">
                    <div class="bjj-schedule-top-bar">
                        <div class="bjj-schedule-tabs" role="tablist" aria-label="Filter schedule by training days">
                            <button type="button" class="bjj-schedule-tab active" data-day="all">All Batches</button>
                            <button type="button" class="bjj-schedule-tab" data-day="mwf">Mon / Wed / Fri</button>
                            <button type="button" class="bjj-schedule-tab" data-day="tts">Tue / Thu / Sat</button>
                            <button type="button" class="bjj-schedule-tab" data-day="weekend">Weekend Open Mat</button>
                        </div>
                        <span class="bjj-schedule-note">Flagship Center &bull; New Delhi</span>
                    </div>

                    <div class="bjj-schedule-list">
                        <div class="bjj-schedule-row" data-day="mwf">
                            <div class="bjj-schedule-time">06:30 AM <small>Mon / Wed / Fri</small></div>
                            <div class="bjj-schedule-session">
                                <span class="bjj-sched-pill bjj-sched-pill-gi">Gi</span>
                                <div>
                                    Executive Masters &amp; Gi Fundamentals
                                    <span>Morning Technical Drilling &bull; All Levels</span>
                                </div>
                            </div>
                            <div class="bjj-schedule-coach"><a href="{{ route('trainers', ['coach' => 'vikram-rao']) }}">Prof. Vikram Rao</a></div>
                            <div class="bjj-schedule-mat">Mat A (Main Tatami)</div>
                            <a href="{{ route('contact') }}" class="bjj-btn bjj-btn-primary bjj-btn-sm">Reserve</a>
                        </div>

                        <div class="bjj-schedule-row" data-day="tts">
                            <div class="bjj-schedule-time">07:00 AM <small>Tue / Thu / Sat</small></div>
                            <div class="bjj-schedule-session">
                                <span class="bjj-sched-pill bjj-sched-pill-nogi">No-Gi</span>
                                <div>
                                    No-Gi Submission Wrestling
                                    <span>Takedowns, Scrambles &amp; Back Attacks</span>
                                </div>
                            </div>
                            <div class="bjj-schedule-coach"><a href="{{ route('trainers', ['coach' => 'rahul-verma']) }}">Coach Rahul Verma</a></div>
                            <div class="bjj-schedule-mat">Mat B (No-Gi Zone)</div>
                            <a href="{{ route('contact') }}" class="bjj-btn bjj-btn-primary bjj-btn-sm">Reserve</a>
                        </div>

                        <div class="bjj-schedule-row" data-day="mwf">
                            <div class="bjj-schedule-time">04:45 PM <small>Mon / Wed / Fri</small></div>
                            <div class="bjj-schedule-session">
                                <span class="bjj-sched-pill bjj-sched-pill-youth">Youth</span>
                                <div>
                                    Youth &amp; Teens BJJ Academy (Ages 6&ndash;15)
                                    <span>Balance, Discipline &amp; Bully-Proof Confidence</span>
                                </div>
                            </div>
                            <div class="bjj-schedule-coach"><a href="{{ route('trainers', ['coach' => 'ananya-sen']) }}">Prof. Ananya Sen</a></div>
                            <div class="bjj-schedule-mat">Mat A (Main Tatami)</div>
                            <a href="{{ route('contact') }}" class="bjj-btn bjj-btn-primary bjj-btn-sm">Reserve</a>
                        </div>

                        <div class="bjj-schedule-row" data-day="tts">
                            <div class="bjj-schedule-time">06:00 PM <small>Tue / Thu / Sat</small></div>
                            <div class="bjj-schedule-session">
                                <span class="bjj-sched-pill bjj-sched-pill-women">Women</span>
                                <div>
                                    Women&rsquo;s BJJ &amp; Self-Defense
                                    <span>Leverage Mechanics &amp; Supportive Sparring</span>
                                </div>
                            </div>
                            <div class="bjj-schedule-coach"><a href="{{ route('trainers', ['coach' => 'ananya-sen']) }}">Prof. Ananya Sen</a></div>
                            <div class="bjj-schedule-mat">Mat B (Private Studio)</div>
                            <a href="{{ route('contact') }}" class="bjj-btn bjj-btn-primary bjj-btn-sm">Reserve</a>
                        </div>

                        <div class="bjj-schedule-row" data-day="mwf">
                            <div class="bjj-schedule-time">07:15 PM <small>Mon / Wed / Fri</small></div>
                            <div class="bjj-schedule-session">
                                <span class="bjj-sched-pill bjj-sched-pill-gi">Gi</span>
                                <div>
                                    Introduction to BJJ &amp; Gi Foundations
                                    <span>Adult Beginners &bull; Loaner Gi Provided</span>
                                </div>
                            </div>
                            <div class="bjj-schedule-coach"><a href="{{ route('trainers', ['coach' => 'arjun-kapoor']) }}">Prof. Arjun Kapoor</a></div>
                            <div class="bjj-schedule-mat">Mat A (Main Tatami)</div>
                            <a href="{{ route('contact') }}" class="bjj-btn bjj-btn-primary bjj-btn-sm">Reserve</a>
                        </div>

                        <div class="bjj-schedule-row" data-day="tts">
                            <div class="bjj-schedule-time">08:15 PM <small>Tue / Thu / Sat</small></div>
                            <div class="bjj-schedule-session">
                                <span class="bjj-sched-pill bjj-sched-pill-comp">Comp</span>
                                <div>
                                    National Competition Squad &amp; Positional Rounds
                                    <span>IBJJF Ruleset Strategy &amp; Timed Rolling</span>
                                </div>
                            </div>
                            <div class="bjj-schedule-coach"><a href="{{ route('trainers', ['coach' => 'vikram-rao']) }}">Prof. Vikram Rao</a></div>
                            <div class="bjj-schedule-mat">Mat A (Main Tatami)</div>
                            <a href="{{ route('contact') }}" class="bjj-btn bjj-btn-primary bjj-btn-sm">Reserve</a>
                        </div>

                        <div class="bjj-schedule-row" data-day="weekend">
                            <div class="bjj-schedule-time">09:30 AM <small>Sunday</small></div>
                            <div class="bjj-schedule-session">
                                <span class="bjj-sched-pill bjj-sched-pill-open">Open Mat</span>
                                <div>
                                    Sunday Federation Open Mat &amp; Q&amp;A Clinic
                                    <span>Cross-Club Friendly Sparring &bull; Gi &amp; No-Gi</span>
                                </div>
                            </div>
                            <div class="bjj-schedule-coach"><a href="{{ route('trainers') }}">All Senior Faculty</a></div>
                            <div class="bjj-schedule-mat">Full 8,000 sq ft Arena</div>
                            <a href="{{ route('contact') }}" class="bjj-btn bjj-btn-primary bjj-btn-sm">Join Mat</a>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- Section 3: IBJJF Belt Progression Pathway (Dark Grid Surface) -->
        <section class="bjj-section bjj-section-bg-dark-grid">
            <div class="bjj-container">
                <div class="bjj-section-header bjj-text-center bjj-reveal">
                    <span class="bjj-section-tag"><span class="bjj-tag-dot"></span> Rank Progression</span>
                    <h2 class="bjj-section-title bjj-text-light">THE IBJJF <span>BELT PATHWAY</span></h2>
                    <p class="bjj-lead bjj-text-accent">
                        Every stripe and belt promotion is earned through verified mat hours, technical mastery, and
                        character under certified black belt oversight.
                    </p>
                </div>

                <div class="bjj-belt-pathway-grid bjj-reveal">
                    <div class="bjj-belt-stage-card">
                        <div class="bjj-belt-swatch bjj-belt-swatch-white"></div>
                        <div class="bjj-belt-stage-time">Stage 01 &bull; Survival</div>
                        <h3 class="bjj-belt-stage-title">White Belt</h3>
                        <p class="bjj-belt-stage-desc">
                            Learn posture, breath control under pressure, fundamental escapes from bad positions, and
                            basic guard retention.
                        </p>
                    </div>

                    <div class="bjj-belt-stage-card">
                        <div class="bjj-belt-swatch bjj-belt-swatch-blue"></div>
                        <div class="bjj-belt-stage-time">Stage 02 &bull; Mechanics</div>
                        <h3 class="bjj-belt-stage-title">Blue Belt</h3>
                        <p class="bjj-belt-stage-desc">
                            Build a reliable offensive toolkit—combining guard sweeps, passing chains, and high-percentage
                            submissions.
                        </p>
                    </div>

                    <div class="bjj-belt-stage-card">
                        <div class="bjj-belt-swatch bjj-belt-swatch-purple"></div>
                        <div class="bjj-belt-stage-time">Stage 03 &bull; Flow</div>
                        <h3 class="bjj-belt-stage-title">Purple Belt</h3>
                        <p class="bjj-belt-stage-desc">
                            Connect techniques seamlessly across transitions, dictate pace in live sparring, and begin
                            mentoring junior students.
                        </p>
                    </div>

                    <div class="bjj-belt-stage-card">
                        <div class="bjj-belt-swatch bjj-belt-swatch-brown"></div>
                        <div class="bjj-belt-stage-time">Stage 04 &bull; Precision</div>
                        <h3 class="bjj-belt-stage-title">Brown Belt</h3>
                        <p class="bjj-belt-stage-desc">
                            Refine micro-adjustments, close defensive gaps, sharpen pressure passing, and prepare for
                            senior teaching standards.
                        </p>
                    </div>

                    <div class="bjj-belt-stage-card">
                        <div class="bjj-belt-swatch bjj-belt-swatch-black"></div>
                        <div class="bjj-belt-stage-time">Stage 05 &bull; Mastery</div>
                        <h3 class="bjj-belt-stage-title">Black Belt</h3>
                        <p class="bjj-belt-stage-desc">
                            Verified IBJJF lineage certification—representing lifelong dedication, coaching excellence,
                            and tactical mastery.
                        </p>
                    </div>
                </div>
            </div>
        </section>

        <!-- Final CTA Banner Section -->
        <section class="bjj-cta-section bjj-section-bg-primary">
            <div class="bjj-container">
                <div class="bjj-cta-banner bjj-cta-banner-courses bjj-reveal">
                    <div>
                        <span class="bjj-badge bjj-badge-accent">&#9733; COMPLIMENTARY INTRO CLASS</span>
                        <h2 class="bjj-h2 bjj-mt-md bjj-text-light">NOT SURE WHICH COURSE FITS YOU BEST?</h2>
                        <p class="bjj-text-accent bjj-mt-sm">
                            Step onto the mats with a free guided trial session. Our coaches will recommend the ideal
                            track for your goals—and we provide a clean loaner Gi.
                        </p>
                    </div>
                    <div class="bjj-flex bjj-flex-wrap bjj-gap-md">
                        <a href="{{ route('contact') }}" class="bjj-btn bjj-btn-accent bjj-btn-lg">Book Free Trial Today &nearr;</a>
                        <a href="{{ route('gyms') }}" class="bjj-btn bjj-btn-outline-light bjj-btn-lg">Explore Our Gyms</a>
                    </div>
                </div>
            </div>
        </section>
    
@endsection
