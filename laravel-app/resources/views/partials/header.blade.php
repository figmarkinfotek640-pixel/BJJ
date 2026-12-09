<!-- Top Announcement Bar -->
<div class="bjj-topbar">
    <div class="bjj-container">
        <div class="bjj-topbar-inner">
            <div>
                <span class="bjj-topbar-badge">&#9733; Next National Championship</span>
                <span>National BJJ Open 2026 &bull; Dec 18&ndash;20 &bull; New Delhi Indoor Stadium</span>
            </div>
            <div>
                <span>Official IBJJF Lineage #IND-0428 &bull; Mat Desk: +91 98110 24560</span>
            </div>
        </div>
    </div>
</div>

<!-- Main Navigation Header -->
<header class="bjj-header">
    <div class="bjj-container">
        <nav class="bjj-navbar">
            <a href="{{ route('home') }}" class="bjj-brand">
                <img src="{{ asset('assets/images/bjj-logo.png') }}" alt="Brazilian Jiu-Jitsu India Association Logo"
                    class="bjj-brand-logo" decoding="async">
                <div class="bjj-brand-text">
                    <span class="bjj-brand-title">BJJ INDIA</span>
                    <span class="bjj-brand-subtitle">Associates &bull; National Academy</span>
                </div>
            </a>

            <button class="bjj-nav-toggle" aria-label="Toggle navigation" aria-expanded="false">&#9776;</button>

            <ul class="bjj-nav-links">
                <li class="bjj-nav-item"><a href="{{ route('home') }}" class="bjj-nav-link {{ request()->routeIs('home') ? 'active' : '' }}">Home</a></li>
                <li class="bjj-nav-item"><a href="{{ route('about') }}" class="bjj-nav-link {{ request()->routeIs('about') ? 'active' : '' }}">About Us</a></li>
                <li class="bjj-nav-item"><a href="{{ route('courses') }}" class="bjj-nav-link {{ request()->routeIs('courses') ? 'active' : '' }}">Courses</a></li>
                <li class="bjj-nav-item"><a href="{{ route('gyms') }}" class="bjj-nav-link {{ request()->routeIs('gyms') ? 'active' : '' }}">Our Gyms</a></li>
                <li class="bjj-nav-item"><a href="{{ route('competitions.index') }}" class="bjj-nav-link {{ request()->routeIs('competitions.*') ? 'active' : '' }}">Competitions</a></li>
                <li class="bjj-nav-item"><a href="{{ route('contact') }}" class="bjj-nav-link {{ request()->routeIs('contact') ? 'active' : '' }}">Contact</a></li>
            </ul>

            <div class="bjj-nav-cta">
                <a href="{{ route('contact') }}" class="bjj-btn-nav">Join Membership</a>
            </div>
        </nav>
    </div>
</header>
