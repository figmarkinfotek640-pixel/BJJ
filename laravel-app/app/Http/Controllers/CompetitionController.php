<?php

namespace App\Http\Controllers;

use App\Models\Competition;
use Illuminate\View\View;

class CompetitionController extends Controller
{
    public function index(): View
    {
        $upcoming = Competition::where('status', 'upcoming')
            ->orderBy('start_date')
            ->get();

        $ended = Competition::where('status', 'ended')
            ->orderByDesc('start_date')
            ->get();

        return view('pages.events', compact('upcoming', 'ended'));
    }

    public function show(Competition $competition): View
    {
        $competitionsPayload = Competition::whereNotNull('detail_payload')
            ->get(['slug', 'detail_payload'])
            ->mapWithKeys(fn (Competition $item) => [$item->slug => $item->detail_payload])
            ->all();

        return view('pages.competition-detail', compact('competition', 'competitionsPayload'));
    }
}
