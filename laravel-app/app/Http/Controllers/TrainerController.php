<?php

namespace App\Http\Controllers;

use App\Models\Coach;
use Illuminate\Http\Request;
use Illuminate\View\View;

class TrainerController extends Controller
{
    public function index(Request $request): View
    {
        $coaches = Coach::with('gym')->orderBy('sort_order')->get();
        $spotlightSlug = $request->query('coach');
        $spotlight = $spotlightSlug
            ? $coaches->firstWhere('slug', $spotlightSlug) ?? $coaches->first()
            : $coaches->first();

        return view('pages.trainers', compact('coaches', 'spotlight'));
    }
}
