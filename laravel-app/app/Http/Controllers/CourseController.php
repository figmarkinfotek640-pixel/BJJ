<?php

namespace App\Http\Controllers;

use App\Models\ClassSchedule;
use App\Models\Course;
use App\Models\MembershipPlan;
use Illuminate\Http\Request;
use Illuminate\View\View;

class CourseController extends Controller
{
    public function index(Request $request): View
    {
        $category = $request->query('category', 'all');

        $coursesQuery = Course::orderBy('sort_order');
        if ($category !== 'all') {
            $coursesQuery->where('category', $category);
        }

        $courses = $coursesQuery->get();
        $schedules = ClassSchedule::with(['course', 'coach', 'gym'])
            ->where('is_active', true)
            ->get();
        $plans = MembershipPlan::orderBy('sort_order')->get();

        return view('pages.courses', compact('courses', 'schedules', 'plans', 'category'));
    }
}
