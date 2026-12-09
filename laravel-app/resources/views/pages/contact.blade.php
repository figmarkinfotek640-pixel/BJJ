@extends('layouts.app')

@section('title', 'Contact & National Secretariat | BJJ India Associates')

@section('content')

        <!-- Page Banner Hero with Background Image -->
        <section class="bjj-hero bjj-hero-bg-contact">
            <div class="bjj-container">
                <div class="bjj-hero-content">
                    <div class="bjj-hero-badge">
                        <span class="bjj-badge bjj-badge-accent">National Secretariat &bull; Official Desks</span>
                    </div>
                    <h1 class="bjj-hero-title">GET IN TOUCH WITH <span>BJJ INDIA</span></h1>
                    <p class="bjj-hero-lead">
                        Have questions regarding national championships, athlete licensing, or training at our affiliated academies?
                        Reach out to our national secretariat or contact our affiliated dojo, Spartans Combat Club.
                    </p>
                    <div class="bjj-hero-actions">
                        <a href="#contact-form" class="bjj-btn bjj-btn-accent">Send a Message <span class="bjj-arrow-icon">&nearr;</span></a>
                        <a href="tel:+919811024560" class="bjj-btn bjj-btn-outline-light">Call Secretariat</a>
                    </div>
                </div>
            </div>
        </section>

        <!-- 3 Quick Contact Channel Cards Section -->
        <section class="bjj-section bjj-section-bg-secondary">
            <div class="bjj-container">
                <div class="bjj-contact-channels-grid bjj-reveal">
                    <!-- Channel 1: Headquarters & Secretariat -->
                    <div class="bjj-contact-channel-card bjj-channel-card-hq">
                        <div class="bjj-channel-card-head">
                            <div class="bjj-channel-card-top">
                                <div class="bjj-channel-icon-wrap" aria-hidden="true">
                                    <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                        <path d="M20 10c0 6-8 12-8 12s-8-6-8-12a8 8 0 0 1 16 0Z"></path>
                                        <circle cx="12" cy="10" r="3"></circle>
                                    </svg>
                                </div>
                                <span class="bjj-contact-channel-badge">&#9670; National HQ</span>
                            </div>
                            <h3 class="bjj-contact-channel-title">BJJ INDIA ASSOCIATES</h3>
                            <div class="bjj-contact-channel-sub">National Governing Body &bull; Central Secretariat</div>
                        </div>
                        <div class="bjj-channel-card-body">
                            <div class="bjj-contact-channel-detail">
                                <div class="bjj-channel-meta-row">
                                    <span class="bjj-channel-meta-lbl">Secretariat</span>
                                    <span class="bjj-channel-meta-val">JLN Stadium Sports Complex, Lodhi Road, New Delhi 110003</span>
                                </div>
                                <div class="bjj-channel-affiliated-tag">
                                    <strong>Affiliated Dojo:</strong> Spartans Combat Club, Plot 42, Sector 18, New Delhi
                                </div>
                            </div>
                            <a href="#location-map" class="bjj-contact-channel-btn"><span>View Map &amp; Dojo Location</span> <span class="bjj-arrow-icon">&rarr;</span></a>
                        </div>
                    </div>

                    <!-- Channel 2: Phone / WhatsApp -->
                    <div class="bjj-contact-channel-card bjj-channel-card-phone">
                        <div class="bjj-channel-card-head">
                            <div class="bjj-channel-card-top">
                                <div class="bjj-channel-icon-wrap" aria-hidden="true">
                                    <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                        <path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72 12.84 12.84 0 0 0 .7 2.81 2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45 12.84 12.84 0 0 0 2.81.7A2 2 0 0 1 22 16.92z"></path>
                                    </svg>
                                </div>
                                <span class="bjj-contact-channel-badge">&#9733; Direct Line</span>
                            </div>
                            <h3 class="bjj-contact-channel-title">+91 98110 24560</h3>
                            <div class="bjj-contact-channel-sub">Phone &amp; WhatsApp Support Desk</div>
                        </div>
                        <div class="bjj-channel-card-body">
                            <div class="bjj-contact-channel-detail">
                                <div class="bjj-channel-meta-row">
                                    <span class="bjj-channel-meta-lbl">Desk Hours</span>
                                    <span class="bjj-channel-meta-val">7 Days a Week (08:00 &ndash; 20:00 IST)</span>
                                </div>
                                <div class="bjj-channel-meta-row">
                                    <span class="bjj-channel-meta-lbl">Support</span>
                                    <span class="bjj-channel-meta-val">Athlete registrations, seminar passes &amp; academy coordination</span>
                                </div>
                            </div>
                            <a href="tel:+919811024560" class="bjj-contact-channel-btn"><span>Call Secretariat Now</span> <span class="bjj-arrow-icon">&rarr;</span></a>
                        </div>
                    </div>

                    <!-- Channel 3: Email Desks -->
                    <div class="bjj-contact-channel-card bjj-channel-card-email">
                        <div class="bjj-channel-card-head">
                            <div class="bjj-channel-card-top">
                                <div class="bjj-channel-icon-wrap" aria-hidden="true">
                                    <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                        <rect width="20" height="16" x="2" y="4" rx="2"></rect>
                                        <path d="m22 7-8.97 5.7a1.94 1.94 0 0 1-2.06 0L2 7"></path>
                                    </svg>
                                </div>
                                <span class="bjj-contact-channel-badge">&#9650; Electronic Desks</span>
                            </div>
                            <h3 class="bjj-contact-channel-title">info@bjjindia.org</h3>
                            <div class="bjj-contact-channel-sub">Federation &amp; General Inquiries</div>
                        </div>
                        <div class="bjj-channel-card-body">
                            <div class="bjj-contact-channel-detail">
                                <div class="bjj-channel-meta-row">
                                    <span class="bjj-channel-meta-lbl">Affiliation</span>
                                    <span class="bjj-channel-meta-val">lineage@bjjindia.org</span>
                                </div>
                                <div class="bjj-channel-meta-row">
                                    <span class="bjj-channel-meta-lbl">Events</span>
                                    <span class="bjj-channel-meta-val">events@bjjindia.org &bull; ~4 hr reply</span>
                                </div>
                            </div>
                            <a href="mailto:info@bjjindia.org" class="bjj-contact-channel-btn"><span>Email Admissions</span> <span class="bjj-arrow-icon">&rarr;</span></a>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- 2-Column Main Contact Interface (Direct Inquiry Form + Map & Schedule) -->
        <section id="contact-form" class="bjj-section">
            <div class="bjj-container">
                <div class="bjj-contact-main-grid bjj-reveal">
                    <!-- Left Column: Interactive Contact Form -->
                    <div class="bjj-contact-form-card">
                        <div class="bjj-contact-form-header">
                            <span class="bjj-section-tag">Direct Inquiry</span>
                            <h2 class="bjj-contact-form-title">TRANSMIT AN INQUIRY</h2>
                            <p class="bjj-contact-form-desc">
                                Fill in your details below and our secretariat will respond to assist with your questions or visiting schedule.
                            </p>
                        </div>

                        @if(session('success'))
                            <div class="alert alert-success mb-3" role="alert">
                                {{ session('success') }}
                            </div>
                        @endif

                        @if($errors->any())
                            <div class="alert alert-danger mb-3" role="alert">
                                <ul class="mb-0">
                                    @foreach($errors->all() as $error)
                                        <li>{{ $error }}</li>
                                    @endforeach
                                </ul>
                            </div>
                        @endif

                        <form action="{{ route('contact.store') }}" method="POST">
                            @csrf
                            <div class="bjj-form-row-2">
                                <div class="bjj-form-group">
                                    <label for="contact-name" class="bjj-label">Full Name *</label>
                                    <input type="text" id="contact-name" name="name" class="bjj-input" placeholder="e.g. Rahul Sharma" value="{{ old('name') }}" required>
                                </div>

                                <div class="bjj-form-group">
                                    <label for="contact-phone" class="bjj-label">Phone / WhatsApp *</label>
                                    <input type="tel" id="contact-phone" name="phone" class="bjj-input" placeholder="+91 98765 43210" value="{{ old('phone') }}" required>
                                </div>
                            </div>

                            <div class="bjj-form-group">
                                <label for="contact-email" class="bjj-label">Email Address *</label>
                                <input type="email" id="contact-email" name="email" class="bjj-input" placeholder="name@example.com" value="{{ old('email') }}" required>
                            </div>

                            <div class="bjj-form-row-2">
                                <div class="bjj-form-group">
                                    <label for="contact-program" class="bjj-label">Inquiry Focus</label>
                                    <select id="contact-program" name="subject" class="bjj-select">
                                        <option value="Training Programs & Classes">Training Programs &amp; Classes</option>
                                        <option value="Visiting Athlete Mat Pass">Visiting Athlete Mat Pass</option>
                                        <option value="Academy Affiliation & Lineage">Academy Affiliation &amp; Lineage</option>
                                        <option value="Championships & Tournaments">Championships &amp; Tournaments</option>
                                        <option value="General Federation Inquiries">General Federation Inquiries</option>
                                    </select>
                                </div>

                                <div class="bjj-form-group">
                                    <label for="contact-experience" class="bjj-label">Martial Background</label>
                                    <select id="contact-experience" name="experience" class="bjj-select">
                                        <option value="beginner">Beginner (No Prior Experience)</option>
                                        <option value="white">White Belt (Under 1 Year)</option>
                                        <option value="colored">Blue / Purple Belt</option>
                                        <option value="advanced">Brown / Black Belt</option>
                                        <option value="other">Other Combat Sport (Judo / Wrestling / MMA)</option>
                                    </select>
                                </div>
                            </div>

                            <div class="bjj-form-group">
                                <label for="contact-message" class="bjj-label">Your Message *</label>
                                <textarea id="contact-message" name="message" class="bjj-textarea" rows="4" placeholder="Let us know your questions, goals, or requirements..." required>{{ old('message') }}</textarea>
                            </div>

                            <button type="submit" class="bjj-btn bjj-btn-accent bjj-btn-block">Transmit Message &nearr;</button>
                            <p class="bjj-fs-caption bjj-text-muted bjj-mt-sm">
                                &#10004; We respect your privacy. No spam or unsolicited promotional marketing.
                            </p>
                        </form>
                    </div>

                    <!-- Right Column: Interactive Map & Weekly Mat Schedule -->
                    <div class="bjj-contact-info-panel" id="location-map">
                        <!-- Interactive Map Frame -->
                        <div class="bjj-map-frame">
                            <iframe
                                title="BJJ India Associates National Dojo Location"
                                src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d112061.09262729737!2d77.0688975!3d28.5355161!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x390d1bf435df1787%3A0xa6f0e4b8686d8847!2sSector%2018%2C%20Institutional%20Area%2C%20New%20Delhi%2C%20Delhi!5e0!3m2!1sen!2sin!4v1700000000000!5m2!1sen!2sin"
                                allowfullscreen=""
                                loading="lazy"
                                referrerpolicy="no-referrer-when-downgrade">
                            </iframe>
                        </div>

                        <!-- Mat Hours Summary Box -->
                        <div class="bjj-hours-box">
                            <h4 class="bjj-hours-title">&#9200; Weekly Mat Training Hours</h4>
                            <ul class="bjj-hours-list">
                                <li class="bjj-hours-item">
                                    <span class="bjj-hours-day">Monday &ndash; Friday (Morning)</span>
                                    <span class="bjj-hours-time">06:30 &ndash; 09:30 AM</span>
                                </li>
                                <li class="bjj-hours-item">
                                    <span class="bjj-hours-day">Monday &ndash; Friday (Evening)</span>
                                    <span class="bjj-hours-time">17:30 &ndash; 21:00 PM</span>
                                </li>
                                <li class="bjj-hours-item">
                                    <span class="bjj-hours-day">Saturday (Open Mat &amp; Sparring)</span>
                                    <span class="bjj-hours-time">10:00 AM &ndash; 01:00 PM</span>
                                </li>
                                <li class="bjj-hours-item">
                                    <span class="bjj-hours-day">Sunday (Competition Squad Drills)</span>
                                    <span class="bjj-hours-time">10:00 AM &ndash; 12:30 PM</span>
                                </li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
        </section>
    
@endsection
