<?php

namespace Database\Seeders;

use App\Models\ClassSchedule;
use App\Models\Coach;
use App\Models\Competition;
use App\Models\Course;
use App\Models\Gym;
use App\Models\MembershipPlan;
use App\Models\Testimonial;
use Illuminate\Database\Seeder;

class BjjContentSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Affiliated Gyms
        $gyms = [
            [
                'name' => 'Spartans Combat Club HQ',
                'slug' => 'spartans-combat-club-hq',
                'region' => 'north',
                'city' => 'New Delhi',
                'state' => 'Delhi',
                'address' => '24/B Hauz Khas Institutional Area, New Delhi',
                'head_coach_name' => 'Prof. Vikram Rao',
                'phone' => '+91 98110 24560',
                'email' => 'delhi@bjjindia.org',
                'image_path' => 'assets/images/clubs/club-spartans.jpg',
                'description' => 'National flagship academy featuring competition-grade tatami mats, strength zone, and IBJJF black belt instruction.',
                'sort_order' => 1,
            ],
            [
                'name' => 'Mumbai Submission Lab',
                'slug' => 'mumbai-submission-lab',
                'region' => 'west',
                'city' => 'Mumbai',
                'state' => 'Maharashtra',
                'address' => 'Andheri West Sports Complex, Mumbai',
                'head_coach_name' => 'Coach Arjun Deshmukh',
                'phone' => '+91 98201 33410',
                'email' => 'mumbai@bjjindia.org',
                'image_path' => 'assets/images/clubs/club-mumbai.jpg',
                'description' => 'Premier Western India No-Gi and Gi training hub specializing in submission wrestling and leg-lock systems.',
                'sort_order' => 2,
            ],
            [
                'name' => 'Pune Grappling Lab',
                'slug' => 'pune-grappling-lab',
                'region' => 'west',
                'city' => 'Pune',
                'state' => 'Maharashtra',
                'address' => 'Koregaon Park Lane 6, Pune',
                'head_coach_name' => 'Coach Ananya Nair',
                'phone' => '+91 98220 77812',
                'email' => 'pune@bjjindia.org',
                'image_path' => 'assets/images/clubs/club-pune.jpg',
                'description' => 'Structured fundamentals, women-only self-defense, and masters Gi classes in Pune.',
                'sort_order' => 3,
            ],
            [
                'name' => 'Guerilla BJJ Bangalore',
                'slug' => 'guerilla-bjj-bangalore',
                'region' => 'south',
                'city' => 'Bangalore',
                'state' => 'Karnataka',
                'address' => 'Indiranagar 100 Feet Road, Bangalore',
                'head_coach_name' => 'Prof. Karthik Menon',
                'phone' => '+91 99001 55210',
                'email' => 'bangalore@bjjindia.org',
                'image_path' => 'assets/images/clubs/club-guerilla.jpg',
                'description' => 'Southern regional competition powerhouse offering morning and evening Gi & No-Gi sessions.',
                'sort_order' => 4,
            ],
            [
                'name' => 'Kerala Jiu-Jitsu Academy',
                'slug' => 'kerala-jiu-jitsu-academy',
                'region' => 'south',
                'city' => 'Kochi',
                'state' => 'Kerala',
                'address' => 'Panampilly Nagar Main Avenue, Kochi',
                'head_coach_name' => 'Coach Siddharth Varma',
                'phone' => '+91 98470 11920',
                'email' => 'kochi@bjjindia.org',
                'image_path' => 'assets/images/clubs/club-kerala.jpg',
                'description' => 'Coastal affiliate academy focused on youth development, takedowns, and IBJJF competition prep.',
                'sort_order' => 5,
            ],
            [
                'name' => 'Gujarat Dojo Collective',
                'slug' => 'gujarat-dojo-collective',
                'region' => 'west',
                'city' => 'Ahmedabad',
                'state' => 'Gujarat',
                'address' => 'SG Highway, Bodakdev, Ahmedabad',
                'head_coach_name' => 'Coach Rohan Patel',
                'phone' => '+91 98250 44910',
                'email' => 'ahmedabad@bjjindia.org',
                'image_path' => 'assets/images/clubs/club-gujarat.jpg',
                'description' => 'High-energy Gi fundamentals and wrestling-for-BJJ classes for adults and teens.',
                'sort_order' => 6,
            ],
            [
                'name' => 'Alliance Jiu-Jitsu India',
                'slug' => 'alliance-jiu-jitsu-india',
                'region' => 'north',
                'city' => 'Gurgaon',
                'state' => 'Haryana',
                'address' => 'Golf Course Road, Sector 43, Gurgaon',
                'head_coach_name' => 'Prof. Kabir Singh',
                'phone' => '+91 98115 88210',
                'email' => 'gurgaon@bjjindia.org',
                'image_path' => 'assets/images/clubs/club-alliance.jpg',
                'description' => 'Official Alliance-affiliated mat space delivering structured belt progression and corporate executive classes.',
                'sort_order' => 7,
            ],
        ];

        $gymModels = [];
        foreach ($gyms as $gym) {
            $gymModels[$gym['slug']] = Gym::updateOrCreate(['slug' => $gym['slug']], $gym);
        }

        // 2. Coaches
        $coaches = [
            [
                'gym_id' => $gymModels['spartans-combat-club-hq']->id,
                'name' => 'Prof. Vikram Rao',
                'slug' => 'vikram-rao',
                'title' => 'Head Professor & Technical Director',
                'belt_rank' => '4th Degree Black Belt',
                'lineage' => 'IBJJF Certified Black Belt',
                'bio' => 'Over 16 years of mat leadership across India and Brazil, mentoring national champions and establishing standardized IBJJF belt curricula.',
                'achievements' => ['IBJJF Asian Open Medalist', 'National Federation Chief Referee', '16+ Years Coaching'],
                'image_path' => 'assets/images/coach1.jpg',
                'is_featured' => true,
                'sort_order' => 1,
            ],
            [
                'gym_id' => $gymModels['mumbai-submission-lab']->id,
                'name' => 'Coach Arjun Deshmukh',
                'slug' => 'arjun-deshmukh',
                'title' => 'No-Gi & Submission Wrestling Lead',
                'belt_rank' => '2nd Degree Black Belt',
                'lineage' => 'ADCC Trials Veteran',
                'bio' => 'Specializes in modern No-Gi passing, wrestling transitions, and leg-entanglement defense for active competitors.',
                'achievements' => ['ADCC Asia Trials Finalist', '3x All-India No-Gi Champion'],
                'image_path' => 'assets/images/coach2.jpg',
                'is_featured' => true,
                'sort_order' => 2,
            ],
            [
                'gym_id' => $gymModels['pune-grappling-lab']->id,
                'name' => 'Coach Ananya Nair',
                'slug' => 'ananya-nair',
                'title' => 'Women’s Program & Fundamentals Head',
                'belt_rank' => '1st Degree Black Belt',
                'lineage' => 'IBJJF Certified Instructor',
                'bio' => 'Leads women-only self-defense, guard retention clinics, and beginner onboarding pathways across Western India.',
                'achievements' => ['Asian Championship Gold Medalist', 'Women’s BJJ Advocacy Lead'],
                'image_path' => 'assets/images/coach-ananya-crop.jpg',
                'is_featured' => true,
                'sort_order' => 3,
            ],
            [
                'gym_id' => $gymModels['guerilla-bjj-bangalore']->id,
                'name' => 'Prof. Karthik Menon',
                'slug' => 'karthik-menon',
                'title' => 'Southern Regional Director',
                'belt_rank' => '3rd Degree Black Belt',
                'lineage' => 'IBJJF Certified Black Belt',
                'bio' => 'Built South India’s largest inter-club competition squad with a focus on pressure passing and high-percentage submissions.',
                'achievements' => ['Pan-Asian Masters Champion', 'Southern Open Founder'],
                'image_path' => 'assets/images/coach4.jpg',
                'is_featured' => true,
                'sort_order' => 4,
            ],
            [
                'gym_id' => $gymModels['kerala-jiu-jitsu-academy']->id,
                'name' => 'Coach Siddharth Varma',
                'slug' => 'siddharth-varma',
                'title' => 'Youth & Judo-BJJ Takedowns Coach',
                'belt_rank' => 'Black Belt',
                'lineage' => 'BJJ Black Belt & Judo 2nd Dan',
                'bio' => 'Combines standing grip-fighting and safe breakfalls with youth character development for ages 6–17.',
                'achievements' => ['National Judo & BJJ Medalist', 'Youth Athlete Mentor'],
                'image_path' => 'assets/images/coach5.jpg',
                'is_featured' => false,
                'sort_order' => 5,
            ],
        ];

        $coachModels = [];
        foreach ($coaches as $coach) {
            $coachModels[$coach['slug']] = Coach::updateOrCreate(['slug' => $coach['slug']], $coach);
        }

        // 3. Courses / Classes
        $courses = [
            [
                'title' => 'Introduction to BJJ (Gi Fundamentals)',
                'slug' => 'intro-bjj-gi-fundamentals',
                'category' => 'gi',
                'level' => 'Beginner',
                'age_group' => 'Adults (16+)',
                'duration_minutes' => 60,
                'description' => 'Core positional escapes, guard retention, sweeps, and foundational submissions in a structured, ego-free environment.',
                'highlights' => ['Safe breakfalls & hip movement', 'Mount, side-control & back escapes', 'Zero prior experience required'],
                'image_path' => 'assets/images/bjj12.jpg',
                'is_featured' => true,
                'sort_order' => 1,
            ],
            [
                'title' => 'Professional No-Gi Submission Grappling',
                'slug' => 'professional-nogi-grappling',
                'category' => 'nogi',
                'level' => 'Intermediate / Advanced',
                'age_group' => 'Adults (16+)',
                'duration_minutes' => 75,
                'description' => 'Fast-paced wrestling takedowns, body-lock passing, and modern submission chains under ADCC & EBI rulesets.',
                'highlights' => ['Wrestling & hand-fighting', 'Back-take systems', 'Live positional sparring'],
                'image_path' => 'assets/images/bjj1.jpg',
                'is_featured' => true,
                'sort_order' => 2,
            ],
            [
                'title' => 'Women’s Self-Defense & BJJ',
                'slug' => 'womens-bjj-self-defense',
                'category' => 'women',
                'level' => 'All Levels',
                'age_group' => 'Women (15+)',
                'duration_minutes' => 60,
                'description' => 'Supportive women-led sessions focused on leverage-based self-defense, distance management, and technical confidence.',
                'highlights' => ['Real-world leverage escapes', 'Supportive women-only mats', 'Fitness & confidence building'],
                'image_path' => 'assets/images/bjj10.jpg',
                'is_featured' => true,
                'sort_order' => 3,
            ],
            [
                'title' => 'Youth & Teens BJJ Pathway',
                'slug' => 'youth-teens-bjj',
                'category' => 'youth',
                'level' => 'Beginner / Youth',
                'age_group' => 'Ages 6–15',
                'duration_minutes' => 55,
                'description' => 'Anti-bullying awareness, coordination, discipline, and safe grappling fundamentals tailored for kids and teens.',
                'highlights' => ['Age-grouped mat pods', 'Discipline & focus', 'IBJJF youth stripe progression'],
                'image_path' => 'assets/images/course-youth.jpg',
                'is_featured' => true,
                'sort_order' => 4,
            ],
            [
                'title' => 'Executive & Masters (35+) Gi',
                'slug' => 'executive-masters-gi',
                'category' => 'gi',
                'level' => 'All Levels',
                'age_group' => 'Adults 35+',
                'duration_minutes' => 60,
                'description' => 'Longevity-focused Jiu-Jitsu emphasizing controlled pace, technical efficiency, and injury-smart sparring.',
                'highlights' => ['Morning & evening slots', 'Controlled pace sparring', 'Mobility & longevity focus'],
                'image_path' => 'assets/images/bjj11.jpg',
                'is_featured' => true,
                'sort_order' => 5,
            ],
            [
                'title' => 'Competition Team & Open Mat',
                'slug' => 'competition-team-open-mat',
                'category' => 'competition',
                'level' => 'Blue Belt+ / Invite',
                'age_group' => 'Competitors',
                'duration_minutes' => 90,
                'description' => 'High-intensity competition rounds, match strategy, and tournament ruleset preparation.',
                'highlights' => ['6-minute competition rounds', 'Point-scoring & advantage drills', 'Coach cornering prep'],
                'image_path' => 'assets/images/bjj6.jpg',
                'is_featured' => true,
                'sort_order' => 6,
            ],
        ];

        $courseModels = [];
        foreach ($courses as $course) {
            $courseModels[$course['slug']] = Course::updateOrCreate(['slug' => $course['slug']], $course);
        }

        // 4. Class Schedules
        $schedules = [
            ['course' => 'intro-bjj-gi-fundamentals', 'coach' => 'vikram-rao', 'gym' => 'spartans-combat-club-hq', 'day_of_week' => 'Monday', 'start_time' => '07:00 AM', 'end_time' => '08:00 AM', 'room_or_mat' => 'Main Tatami A'],
            ['course' => 'professional-nogi-grappling', 'coach' => 'arjun-deshmukh', 'gym' => 'mumbai-submission-lab', 'day_of_week' => 'Tuesday', 'start_time' => '07:30 PM', 'end_time' => '08:45 PM', 'room_or_mat' => 'Sub Lab Mat 1'],
            ['course' => 'womens-bjj-self-defense', 'coach' => 'ananya-nair', 'gym' => 'pune-grappling-lab', 'day_of_week' => 'Wednesday', 'start_time' => '06:30 PM', 'end_time' => '07:30 PM', 'room_or_mat' => 'Studio Mat B'],
            ['course' => 'youth-teens-bjj', 'coach' => 'siddharth-varma', 'gym' => 'kerala-jiu-jitsu-academy', 'day_of_week' => 'Thursday', 'start_time' => '04:30 PM', 'end_time' => '05:25 PM', 'room_or_mat' => 'Youth Mat'],
            ['course' => 'executive-masters-gi', 'coach' => 'karthik-menon', 'gym' => 'guerilla-bjj-bangalore', 'day_of_week' => 'Friday', 'start_time' => '07:00 AM', 'end_time' => '08:00 AM', 'room_or_mat' => 'Main Tatami'],
            ['course' => 'competition-team-open-mat', 'coach' => 'vikram-rao', 'gym' => 'spartans-combat-club-hq', 'day_of_week' => 'Saturday', 'start_time' => '10:00 AM', 'end_time' => '11:30 AM', 'room_or_mat' => 'Main Tatami A'],
        ];

        foreach ($schedules as $s) {
            ClassSchedule::updateOrCreate(
                [
                    'course_id' => $courseModels[$s['course']]->id,
                    'day_of_week' => $s['day_of_week'],
                    'start_time' => $s['start_time'],
                ],
                [
                    'coach_id' => $coachModels[$s['coach']]->id,
                    'gym_id' => $gymModels[$s['gym']]->id,
                    'end_time' => $s['end_time'],
                    'room_or_mat' => $s['room_or_mat'],
                    'is_active' => true,
                ]
            );
        }

        // 5. Membership Plans
        $plans = [
            [
                'name' => 'Fundamentals',
                'slug' => 'fundamentals',
                'badge' => 'Beginner Friendly',
                'price' => 3500,
                'billing_cycle' => 'month',
                'description' => 'Ideal for newcomers building foundational Gi movement and self-defense.',
                'features' => ['3x Weekly Gi Fundamentals', 'IBJJF Belt & Stripe Tracking', 'Free Onboarding Assessment', 'Locker & Shower Access'],
                'is_popular' => false,
                'sort_order' => 1,
            ],
            [
                'name' => 'All-Access Athlete',
                'slug' => 'all-access-athlete',
                'badge' => 'Most Popular',
                'price' => 5500,
                'billing_cycle' => 'month',
                'description' => 'Unlimited Gi, No-Gi, Open Mat, and Competition Prep across your home academy.',
                'features' => ['Unlimited Gi & No-Gi Classes', 'Saturday Competition Open Mat', 'National Affiliate Reciprocity', '1-on-1 Quarterly Belt Review'],
                'is_popular' => true,
                'sort_order' => 2,
            ],
            [
                'name' => 'Youth & Teens',
                'slug' => 'youth-teens',
                'badge' => 'Ages 6–15',
                'price' => 2800,
                'billing_cycle' => 'month',
                'description' => 'Structured discipline, coordination, and bully-proof confidence for young grapplers.',
                'features' => ['3x Weekly Youth Mat Sessions', 'Age-Matched Training Pods', 'Parent Progress Updates', 'Youth Tournament Eligibility'],
                'is_popular' => false,
                'sort_order' => 3,
            ],
        ];

        foreach ($plans as $plan) {
            MembershipPlan::updateOrCreate(['slug' => $plan['slug']], $plan);
        }

        // 6. Competitions
        $competitions = [
            [
                'title' => 'National BJJ Open: Spartans vs. Alliance',
                'slug' => 'national-bjj-open-2026',
                'status' => 'upcoming',
                'status_badge' => 'Main Event • Registration Open',
                'matchup_label' => 'Spartans Combat Club vs. Alliance Jiu-Jitsu India',
                'start_date' => '2026-12-18',
                'end_date' => '2026-12-20',
                'venue' => 'Indira Gandhi Indoor Stadium',
                'city' => 'New Delhi',
                'banner_image' => 'assets/images/banner (2).jpg',
                'summary' => 'Flagship 5-bout inter-club championship dual across Gi & No-Gi divisions with certified IBJJF referees, ringside medical staff, and digital live brackets.',
                'divisions' => ['Adult Gi (White–Black)', 'Adult No-Gi', 'Masters 1–3', 'Women’s Openweight'],
                'rules' => ['Official IBJJF 2026 Ruleset', 'Same-day Gi & Weight Check', 'Maximum 2 black-belt corner coaches'],
                'schedule' => [
                    ['time' => '08:00 AM', 'activity' => 'Athlete Check-in & Weigh-ins'],
                    ['time' => '09:30 AM', 'activity' => 'Juvenile & White Belt Brackets'],
                    ['time' => '01:00 PM', 'activity' => 'Colored Belt & Black Belt Superfights'],
                ],
                'gallery' => ['assets/images/bjj1.jpg', 'assets/images/bjj7.jpg', 'assets/images/bjj14.jpg'],
                'registration_url' => '#register',
                'is_featured' => true,
            ],
            [
                'title' => 'Guerilla BJJ vs. Kerala Academy',
                'slug' => 'south-india-open-2027',
                'status' => 'upcoming',
                'status_badge' => 'Early Bird',
                'matchup_label' => 'Southern Regional Dual',
                'start_date' => '2027-01-14',
                'end_date' => '2027-01-16',
                'venue' => 'Kanteerava Sports Center',
                'city' => 'Bangalore',
                'banner_image' => 'assets/images/bjj8.jpg',
                'summary' => 'Southern 4-bout head-to-head club showdown featuring ranked regional division captains.',
                'divisions' => ['Gi Regional Brackets', 'No-Gi Superfights', 'Youth Showcase'],
                'rules' => ['IBJJF Points Scoring', 'Certified Southern Mat Officials'],
                'schedule' => [
                    ['time' => '08:30 AM', 'activity' => 'Weigh-ins & Bracket Confirmation'],
                    ['time' => '10:00 AM', 'activity' => 'Opening Dual Bouts'],
                ],
                'gallery' => ['assets/images/bjj8.jpg', 'assets/images/bjj6.jpg'],
                'registration_url' => '#register',
                'is_featured' => true,
            ],
            [
                'title' => 'Mumbai Sub vs. Spartans',
                'slug' => 'all-india-nogi-cup-2027',
                'status' => 'upcoming',
                'status_badge' => 'Sub-Only Rules',
                'matchup_label' => 'All-India No-Gi Cup',
                'start_date' => '2027-02-27',
                'end_date' => '2027-03-01',
                'venue' => 'Andheri Sports Complex Arena',
                'city' => 'Mumbai',
                'banner_image' => 'assets/images/bjj9.jpg',
                'summary' => 'Submission-only 4-bout dual clash with EBI overtime and leg-lock legal rules.',
                'divisions' => ['No-Gi Intermediate', 'No-Gi Pro (Leg-Lock Legal)'],
                'rules' => ['10-Minute Regulation Sub-Only', 'EBI Overtime Rounds'],
                'schedule' => [
                    ['time' => '09:00 AM', 'activity' => 'No-Gi Weigh-ins'],
                    ['time' => '11:00 AM', 'activity' => 'Main Card & EBI Brackets'],
                ],
                'gallery' => ['assets/images/bjj9.jpg', 'assets/images/bjj12.jpg'],
                'registration_url' => '#register',
                'is_featured' => true,
            ],
            [
                'title' => 'Pune Lab vs. Gujarat Dojo',
                'slug' => 'western-india-gi-2027',
                'status' => 'upcoming',
                'status_badge' => 'Upcoming',
                'matchup_label' => 'Western India Gi',
                'start_date' => '2027-04-10',
                'end_date' => '2027-04-11',
                'venue' => 'Balewadi Boxing Hall',
                'city' => 'Pune',
                'banner_image' => 'assets/images/bjj13.jpg',
                'summary' => 'Masters, Women & Adult Gi captains competing under Western Zonal federation rules.',
                'divisions' => ['Masters Gi', 'Women’s Gi', 'Adult Colored Belts'],
                'rules' => ['Official IBJJF Gi Uniform Check', 'Standard IBJJF Scoring'],
                'schedule' => [
                    ['time' => '08:30 AM', 'activity' => 'Gi Check & Weigh-in'],
                    ['time' => '10:30 AM', 'activity' => 'Zonal Championship Matches'],
                ],
                'gallery' => ['assets/images/bjj13.jpg', 'assets/images/bjj10.jpg'],
                'registration_url' => '#register',
                'is_featured' => false,
            ],
            [
                'title' => 'Summer Grappling Open 2026',
                'slug' => 'summer-grappling-open-2026',
                'status' => 'ended',
                'status_badge' => 'Completed',
                'matchup_label' => 'All-India Gi & No-Gi',
                'start_date' => '2026-06-20',
                'end_date' => '2026-06-21',
                'venue' => 'Netaji Indoor Stadium',
                'city' => 'Kolkata',
                'banner_image' => 'assets/images/bjj6.jpg',
                'summary' => 'National summer championship featuring 280+ athletes across Gi and No-Gi divisions.',
                'results' => ['Team Champion: Spartans Combat Club HQ', 'Runner-Up: Alliance Jiu-Jitsu India'],
                'gallery' => ['assets/images/bjj6.jpg', 'assets/images/bjj7.jpg'],
                'is_featured' => false,
            ],
            [
                'title' => 'Monsoon Coastal Classic 2026',
                'slug' => 'monsoon-coastal-classic-2026',
                'status' => 'ended',
                'status_badge' => 'Completed',
                'matchup_label' => 'Western & Coastal Open',
                'start_date' => '2026-08-08',
                'end_date' => '2026-08-09',
                'venue' => 'Shree Shiv Chhatrapati Sports Complex',
                'city' => 'Pune',
                'banner_image' => 'assets/images/bjj10.jpg',
                'summary' => 'Coastal inter-academy Gi and No-Gi tournament hosted in Pune.',
                'results' => ['Team Champion: Mumbai Submission Lab', 'Runner-Up: Pune Grappling Lab'],
                'gallery' => ['assets/images/bjj10.jpg', 'assets/images/bjj13.jpg'],
                'is_featured' => false,
            ],
            [
                'title' => 'Spring National Trials 2026',
                'slug' => 'spring-national-trials-2026',
                'status' => 'ended',
                'status_badge' => 'Completed',
                'matchup_label' => 'National Selection Trials',
                'start_date' => '2026-03-14',
                'end_date' => '2026-03-15',
                'venue' => 'Indira Gandhi Indoor Stadium',
                'city' => 'New Delhi',
                'banner_image' => 'assets/images/bjj14.jpg',
                'summary' => 'Official national team selection trials for the 2026 Asian Championship squad.',
                'results' => ['Top Seed: Prof. Vikram Rao Squad', 'Fastest Sub: 0:38 Triangle Choke'],
                'gallery' => ['assets/images/bjj14.jpg', 'assets/images/bjj1.jpg'],
                'is_featured' => false,
            ],
            [
                'title' => 'National Monsoon Invitational 2026',
                'slug' => 'national-monsoon-invitational-2026',
                'status' => 'ended',
                'status_badge' => 'Completed',
                'matchup_label' => 'All-India Inter-Club',
                'start_date' => '2026-08-15',
                'end_date' => '2026-08-16',
                'venue' => 'Thyagaraj Sports Complex',
                'city' => 'New Delhi',
                'banner_image' => 'assets/images/bjj7.jpg',
                'summary' => 'Over 320 athletes from 18 affiliated academies competed across Gi and No-Gi divisions.',
                'results' => ['Team Champion: Spartans Combat Club HQ', 'Runner-Up: Guerilla BJJ Bangalore', 'Fastest Submission: 0:42 Armbar'],
                'gallery' => ['assets/images/bjj7.jpg', 'assets/images/bjj14.jpg'],
                'is_featured' => false,
            ],
        ];

        $payloadFile = database_path('seeders/data/competitions_payload.json');
        $payloads = file_exists($payloadFile) ? json_decode(file_get_contents($payloadFile), true) : [];

        foreach ($competitions as $comp) {
            if (isset($payloads[$comp['slug']])) {
                $comp['detail_payload'] = $payloads[$comp['slug']];
            }
            Competition::updateOrCreate(['slug' => $comp['slug']], $comp);
        }

        // 7. Testimonials
        $testimonials = [
            [
                'author_name' => 'Aarav Sharma',
                'subtitle' => 'Blue Belt • Adult Practitioner',
                'category' => 'Adult Fundamentals',
                'quote' => 'Joining the martial arts training at BJJ India has been a life-changing experience! The professors are incredibly knowledgeable and supportive, guiding us through each technique with patience and precision.',
                'rating' => 5.0,
                'image_path' => 'assets/images/coach2.jpg',
                'sort_order' => 1,
            ],
            [
                'author_name' => 'Pooja Kulkarni',
                'subtitle' => 'White Belt (4 Stripes) • Adult Learner',
                'category' => 'Women’s Program',
                'quote' => 'As a female practitioner, I was initially intimidated by combat sports. The atmosphere here is deeply respectful, empowering, and completely ego-free. I have gained both self-defense confidence and great friendships.',
                'rating' => 5.0,
                'image_path' => 'assets/images/coach3.jpg',
                'sort_order' => 2,
            ],
            [
                'author_name' => 'Vikram Malhotra',
                'subtitle' => 'Parent • Youth Member Sponsor',
                'category' => 'Youth Pathway',
                'quote' => 'My 9-year-old son joined the youth program. In six months, his discipline at school, physical posture, and self-esteem have risen tremendously. The coaches are phenomenal mentors.',
                'rating' => 5.0,
                'image_path' => 'assets/images/coach1.jpg',
                'sort_order' => 3,
            ],
            [
                'author_name' => 'Ananya Deshmukh',
                'subtitle' => 'Purple Belt • National Open Champion',
                'category' => 'Competition Team',
                'quote' => 'The competitive sparring camps and technical game-planning under Prof. Vikram Rao helped me secure Gold at the Asian Trials. Truly world-class coaching right here in India.',
                'rating' => 5.0,
                'image_path' => 'assets/images/coach5.jpg',
                'sort_order' => 4,
            ],
            [
                'author_name' => 'Rohan Mehra',
                'subtitle' => 'Master 2 • Executive Practitioner',
                'category' => 'Masters Division (40+)',
                'quote' => 'Starting Brazilian Jiu-Jitsu at 41 felt daunting, but the structured curriculum and safe training protocols made it the best fitness and mental resilience decision of my life.',
                'rating' => 5.0,
                'image_path' => 'assets/images/coach4.jpg',
                'sort_order' => 5,
            ],
        ];

        foreach ($testimonials as $t) {
            Testimonial::updateOrCreate(
                ['author_name' => $t['author_name']],
                $t
            );
        }
    }
}
