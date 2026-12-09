<?php

namespace App\Http\Controllers;

use App\Models\Coach;
use App\Models\Competition;
use App\Models\Course;
use App\Models\MembershipPlan;
use App\Models\Testimonial;
use Illuminate\View\View;

class HomeController extends Controller
{
    public function index(): View
    {
        $courses = Course::where('is_featured', true)->orderBy('sort_order')->get();
        $coaches = Coach::with('gym')->where('is_featured', true)->orderBy('sort_order')->get();
        $plans = MembershipPlan::orderBy('sort_order')->get();
        $testimonials = Testimonial::where('is_active', true)->orderBy('sort_order')->get();
        $competitions = Competition::where('status', 'upcoming')
            ->orderBy('start_date')
            ->take(3)
            ->get();

        return view('pages.home', compact('courses', 'coaches', 'plans', 'testimonials', 'competitions'));
    }
}
