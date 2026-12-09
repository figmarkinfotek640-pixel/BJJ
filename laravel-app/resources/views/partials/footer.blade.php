<!-- Global Footer -->
<footer class="bjj-footer">
    <div class="bjj-container">
        <div class="bjj-footer-grid">
            <!-- Col 1: Brand & Social -->
            <div class="bjj-footer-col">
                <a href="{{ route('home') }}" class="bjj-brand">
                    <img src="{{ asset('assets/images/bjj-logo.png') }}" alt="Brazilian Jiu-Jitsu India Association Logo"
                        class="bjj-brand-logo" loading="lazy" decoding="async">
                    <div class="bjj-brand-text">
                        <span class="bjj-brand-title bjj-text-light">BJJ INDIA</span>
                        <span class="bjj-brand-subtitle">Associates &bull; National Academy</span>
                    </div>
                </a>
                <p class="bjj-footer-desc">
                    Official national governing academy for Brazilian Jiu-Jitsu in India. Dedicated to athlete
                    welfare and authentic IBJJF standards.
                </p>
                <div class="bjj-social-links">
                    <a href="https://instagram.com" class="bjj-social-link" aria-label="Instagram" target="_blank" rel="noopener">
                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <rect width="20" height="20" x="2" y="2" rx="5" ry="5" />
                            <path d="M16 11.37A4 4 0 1 1 12.63 8 4 4 0 0 1 16 11.37z" />
                            <line x1="17.5" x2="17.51" y1="6.5" y2="6.5" />
                        </svg>
                    </a>
                    <a href="https://youtube.com" class="bjj-social-link" aria-label="YouTube" target="_blank" rel="noopener">
                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <path d="M2.5 17a24.12 24.12 0 0 1 0-10 2 2 0 0 1 1.4-1.4 49.56 49.56 0 0 1 16.2 0A2 2 0 0 1 21.5 7a24.12 24.12 0 0 1 0 10 2 2 0 0 1-1.4 1.4 49.55 49.55 0 0 1-16.2 0A2 2 0 0 1 2.5 17" />
                            <path d="m10 15 5-3-5-3v6z" />
                        </svg>
                    </a>
                    <a href="https://facebook.com" class="bjj-social-link" aria-label="Facebook" target="_blank" rel="noopener">
                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <path d="M18 2h-3a5 5 0 0 0-5 5v3H7v4h3v8h4v-8h3l1-4h-4V7a1 1 0 0 1 1-1h3z" />
                        </svg>
                    </a>
                    <a href="https://twitter.com" class="bjj-social-link" aria-label="X (Twitter)" target="_blank" rel="noopener">
                        <svg width="15" height="15" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true">
                            <path d="M18.244 2.25h3.308l-7.227 8.26 8.502 11.24H16.17l-5.214-6.817L4.99 21.75H1.68l7.73-8.835L1.254 2.25H8.08l4.713 6.231zm-1.161 17.52h1.833L7.084 4.126H5.117z" />
                        </svg>
                    </a>
                </div>
            </div>

            <!-- Col 2: Quick Links -->
            <div class="bjj-footer-col">
                <h3 class="bjj-footer-heading">Quick Links</h3>
                <ul class="bjj-footer-links">
                    <li><a href="{{ route('home') }}">Home</a></li>
                    <li><a href="{{ route('about') }}">About Us</a></li>
                    <li><a href="{{ route('courses') }}">Courses</a></li>
                    <li><a href="{{ route('trainers') }}">Trainers</a></li>
                    <li><a href="{{ route('gyms') }}">Our Gyms</a></li>
                    <li><a href="{{ route('competitions.index') }}">Competitions</a></li>
                    <li><a href="{{ route('contact') }}">Contact</a></li>
                </ul>
            </div>

            <!-- Col 3: National Secretariat Contact -->
            <div class="bjj-footer-col">
                <h3 class="bjj-footer-heading">Contact</h3>
                <ul class="bjj-footer-contact-list">
                    <li>JLN Stadium Complex, Lodhi Road,<br>New Delhi 110003, India</li>
                    <li><a href="mailto:info@bjjindia.org">info@bjjindia.org</a></li>
                    <li><a href="tel:+919811024560">+91 98110 24560</a></li>
                </ul>
                <span class="bjj-footer-cert">IBJJF Certified #IND-0428</span>
            </div>
        </div>

        <div class="bjj-footer-bottom">
            <p class="bjj-footer-copyright">&copy; {{ date('Y') }} BJJ India Associates. All rights reserved.</p>
            <div class="bjj-footer-legal">
                <a href="{{ route('contact') }}">Privacy Policy</a>
                <a href="{{ route('contact') }}">Terms of Service</a>
                <a href="{{ route('contact') }}">Safety Guidelines</a>
            </div>
        </div>
    </div>
</footer>

<!-- Mobile App Bottom Navigation Bar -->
<nav class="bjj-bottom-nav" aria-label="Mobile Bottom Navigation">
    <a href="{{ route('home') }}" class="bjj-bottom-nav-item {{ request()->routeIs('home') ? 'active' : '' }}">
        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
            <path d="M15 21v-8a1 1 0 0 0-1-1h-4a1 1 0 0 0-1 1v8" />
            <path d="M3 10a2 2 0 0 1 .709-1.528l7-5.999a2 2 0 0 1 2.582 0l7 5.999A2 2 0 0 1 21 10v9a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z" />
        </svg>
        <span>Home</span>
    </a>
    <a href="{{ route('about') }}" class="bjj-bottom-nav-item {{ request()->routeIs('about') ? 'active' : '' }}">
        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
            <circle cx="12" cy="12" r="10" />
            <path d="M12 16v-4" />
            <path d="M12 8h.01" />
        </svg>
        <span>About</span>
    </a>
    <a href="{{ route('courses') }}" class="bjj-bottom-nav-item {{ request()->routeIs('courses') ? 'active' : '' }}">
        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
            <rect x="7" y="3" width="10" height="4" rx="1" />
            <rect x="5" y="7" width="14" height="4" rx="1" />
            <rect x="3" y="11" width="18" height="10" rx="2" />
        </svg>
        <span>Courses</span>
    </a>
    <a href="{{ route('gyms') }}" class="bjj-bottom-nav-item {{ request()->routeIs('gyms') ? 'active' : '' }}">
        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
            <path d="M20 10c0 6-8 12-8 12s-8-6-8-12a8 8 0 0 1 16 0Z" />
            <circle cx="12" cy="10" r="3" />
        </svg>
        <span>Gyms</span>
    </a>
    <a href="{{ route('competitions.index') }}" class="bjj-bottom-nav-item {{ request()->routeIs('competitions.*') ? 'active' : '' }}">
        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
            <path d="M4 14a1 1 0 0 1-.78-1.63l9.9-10.2a.5.5 0 0 1 .86.46l-1.92 6.02A1 1 0 0 0 13 10h7a1 1 0 0 1 .78 1.63l-9.9 10.2a.5.5 0 0 1-.86-.46l1.92-6.02A1 1 0 0 0 11 14z" />
        </svg>
        <span>Events</span>
    </a>
    <a href="{{ route('contact') }}" class="bjj-bottom-nav-item {{ request()->routeIs('contact') ? 'active' : '' }}">
        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
            <path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72 12.84 12.84 0 0 0 .7 2.81 2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45 12.84 12.84 0 0 0 2.81.7A2 2 0 0 1 22 16.92z" />
        </svg>
        <span>Contact</span>
    </a>
</nav>
