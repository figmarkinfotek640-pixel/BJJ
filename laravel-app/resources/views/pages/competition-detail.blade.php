@extends('layouts.app')

@section('title', $competition->title . ' | BJJ India Associates')
@section('meta_description', Str::limit(strip_tags($competition->summary), 155))

@section('content')

        <!-- Dynamic Competition Detail Hero Banner -->
        <section class="bjj-hero bjj-comp-hero-national" id="bjjCompHero" data-comp-slug="{{ $competition->slug }}">
            @if(!empty($competitionsPayload))
                <script>
                    window.__BJJ_COMPETITIONS_DATA__ = @json($competitionsPayload);
                </script>
            @endif
            <div class="bjj-container">
                <div class="bjj-hero-content">
                    <a href="{{ route('competitions.index') }}" class="bjj-comp-back-link">&larr; Back to All Competitions</a>
                    <div class="bjj-hero-badge">
                        <span class="bjj-badge bjj-badge-accent" id="bjjCompStatusBadge">Upcoming &bull; Registration Open</span>
                    </div>
                    <h1 class="bjj-hero-title" id="bjjCompTitle">NATIONAL BJJ OPEN <span>CHAMPIONSHIP 2026</span></h1>
                    <p class="bjj-hero-lead" id="bjjCompDesc">
                        India's premier annual flagship competition featuring Gi and No-Gi divisions across certified fight clubs nationwide.
                    </p>
                    <div class="bjj-comp-hero-meta" id="bjjCompHeroMeta">
                        <span><strong>Date:</strong> <span id="bjjCompDate">Dec 18 - 20, 2026</span></span>
                        <span><strong>Venue:</strong> <span id="bjjCompVenue">Indira Gandhi Indoor Stadium, New Delhi</span></span>
                        <span><strong>Format:</strong> <span id="bjjCompFormat">6-Bout Inter-Club Dual Meet (IBJJF Rules)</span></span>
                        <span><strong>Matchup:</strong> <span id="bjjCompEntries">Spartans Combat Club vs. Alliance Jiu-Jitsu</span></span>
                    </div>
                </div>
            </div>
        </section>

        <!-- Quick Competition Switcher Bar -->
        <div class="bjj-comp-switcher-bar">
            <div class="bjj-container">
                <div class="bjj-comp-switcher-inner">
                    <span class="bjj-comp-switcher-label">Switch Competition:</span>
                    <div class="bjj-comp-switcher-pills" id="bjjCompSwitcher">
                        <button type="button" class="bjj-comp-switch-btn active" data-comp="national-bjj-open-2026">National Open (Upcoming)</button>
                        <button type="button" class="bjj-comp-switch-btn" data-comp="south-india-open-2027">South India Open (Upcoming)</button>
                        <button type="button" class="bjj-comp-switch-btn" data-comp="all-india-nogi-cup-2027">No-Gi Sub-Only (Upcoming)</button>
                        <button type="button" class="bjj-comp-switch-btn" data-comp="western-india-gi-2027">Western India Gi (Upcoming)</button>
                        <button type="button" class="bjj-comp-switch-btn" data-comp="summer-grappling-open-2026">Summer Open (Ended)</button>
                        <button type="button" class="bjj-comp-switch-btn" data-comp="monsoon-coastal-classic-2026">Monsoon Classic (Ended)</button>
                        <button type="button" class="bjj-comp-switch-btn" data-comp="spring-national-trials-2026">Spring Trials (Ended)</button>
                    </div>
                </div>
            </div>
        </div>

        <!-- Section 1: Two Competing Fight Clubs Face-Off & Fighter Rosters -->
        <section class="bjj-section bjj-section-bg-secondary">
            <div class="bjj-container">
                <div class="bjj-section-header">
                    <span class="bjj-section-tag"><span class="bjj-tag-dot"></span> Two-Club Dual Showdown</span>
                    <h2 class="bjj-section-title" id="bjjClubsHeading">COMPETING <span>FIGHT CLUBS</span></h2>
                    <p class="bjj-lead" id="bjjClubsSub">
                        Official inter-club head-to-head competition between two sanctioned academies, including team scores, coaching staff, and fighter rosters.
                    </p>
                </div>

                <div class="bjj-dual-faceoff" id="bjjDualFaceoff"></div>
            </div>
        </section>

        <!-- Section 2A: ENDED COMPETITION VIEW - Winning Fight Club Banner, Bout Winners & Scores -->
        <section class="bjj-section bjj-section-bg-primary bjj-is-hidden" id="bjjEndedResultsSection">
            <div class="bjj-container">
                <!-- Winning Fight Club Spotlight -->
                <div class="bjj-ended-champion-banner">
                    <div>
                        <span class="bjj-badge bjj-badge-accent">&#127942; Official Dual Meet Winner</span>
                        <h2 class="bjj-h2 bjj-text-light bjj-mt-md" id="bjjEndedChampTitle">SPARTANS COMBAT CLUB WINS THE DUAL MEET</h2>
                        <p class="bjj-text-accent bjj-mt-sm" id="bjjEndedChampDesc">
                            Secured victory in the head-to-head club series with decisive submission finishes and superior mat control across the card.
                        </p>
                    </div>
                    <div class="bjj-ended-champion-stats" id="bjjEndedChampStats"></div>
                </div>

                <!-- Bout-by-Bout Fighter Results & Official Scores -->
                <div class="bjj-section-header">
                    <span class="bjj-section-tag"><span class="bjj-tag-dot"></span> Bout-by-Bout Scorecard</span>
                    <h2 class="bjj-section-title">FIGHTER RESULTS &amp; <span>OFFICIAL SCORES</span></h2>
                    <p class="bjj-lead">
                        Verified bout outcomes comparing each club's matched fighter, belt rank, finish method, and final scoreboard tally.
                    </p>
                </div>

                <div class="bjj-dual-bouts-list" id="bjjCompWinnersList"></div>
            </div>
        </section>

        <!-- Section 2B: UPCOMING COMPETITION VIEW - Scheduled Fighter Matchups & Logistics -->
        <section class="bjj-section bjj-section-bg-primary" id="bjjUpcomingScheduleSection">
            <div class="bjj-container">
                <div class="bjj-section-header">
                    <span class="bjj-section-tag"><span class="bjj-tag-dot"></span> Official Fight Card</span>
                    <h2 class="bjj-section-title">CONFIRMED <span>FIGHTER MATCHUPS</span></h2>
                    <p class="bjj-lead">
                        Head-to-head pairings between both competing fight clubs showing fighter ranks, weights, records, and specialties.
                    </p>
                </div>

                <div class="bjj-matchup-grid bjj-mb-xl" id="bjjCompMatchupsGrid"></div>

                <!-- Competition Schedule & Weigh-In Cards -->
                <div class="bjj-grid-3" id="bjjCompLogisticsGrid"></div>
            </div>
        </section>

        <!-- Section 3: Competition Arena Action Photos & Highlights -->
        <section class="bjj-section bjj-section-bg-secondary" id="bjjCompGallerySection">
            <div class="bjj-container">
                <div class="bjj-section-header">
                    <span class="bjj-section-tag"><span class="bjj-tag-dot"></span> Arena Visuals &amp; Camp Highlights</span>
                    <h2 class="bjj-section-title" id="bjjCompGalleryTitle">COMPETITION <span>ACTION HIGHLIGHTS</span></h2>
                    <p class="bjj-lead" id="bjjCompGallerySub">
                        Ringside photography, fight club preparation camps, and championship mat moments from this dual series.
                    </p>
                </div>

                <div class="bjj-comp-photo-grid" id="bjjCompPhotoGrid"></div>
            </div>
        </section>

        <!-- Final CTA Banner -->
        <section class="bjj-cta-section bjj-section-bg-primary">
            <div class="bjj-container">
                <div class="bjj-cta-banner bjj-cta-banner-comp">
                    <div>
                        <span class="bjj-badge bjj-badge-accent">&#9733; Athlete &amp; Academy Desk</span>
                        <h2 class="bjj-h2 bjj-mt-md bjj-text-light" id="bjjCompCtaTitle">REGISTER YOUR FIGHT CLUB OR ATHLETE FOR THIS COMPETITION</h2>
                        <p class="bjj-text-accent bjj-mt-sm">
                            Submit club rosters, verify IBJJF athlete licenses, or request official bracket sheets directly through the national secretariat.
                        </p>
                    </div>
                    <div class="bjj-flex bjj-flex-wrap bjj-gap-sm">
                        <a href="{{ route('contact') }}" class="bjj-btn bjj-btn-accent bjj-btn-lg">Register / Contact Desk &nearr;</a>
                        <a href="{{ route('competitions.index') }}" class="bjj-btn bjj-btn-outline-light bjj-btn-lg">Browse All Competitions &nearr;</a>
                    </div>
                </div>
            </div>
        </section>
    
@endsection
