<?php

namespace App\Http\Controllers;

use App\Models\Competition;
use Illuminate\Http\Response;

class SitemapController extends Controller
{
    public function index(): Response
    {
        $staticUrls = [
            route('home'),
            route('about'),
            route('courses'),
            route('trainers'),
            route('gyms'),
            route('competitions.index'),
            route('contact'),
        ];

        $competitions = Competition::select('slug', 'updated_at')->get();

        return response()
            ->view('sitemap', compact('staticUrls', 'competitions'))
            ->header('Content-Type', 'application/xml');
    }
}
