<?php

namespace App\Http\Controllers;

use App\Models\Gym;
use Illuminate\Http\Request;
use Illuminate\View\View;

class GymController extends Controller
{
    public function index(Request $request): View
    {
        $region = $request->query('region', 'all');

        $gymsQuery = Gym::where('is_active', true)->orderBy('sort_order');
        if ($region !== 'all') {
            $gymsQuery->where('region', $region);
        }

        $gyms = $gymsQuery->get();

        return view('pages.gyms', compact('gyms', 'region'));
    }
}
