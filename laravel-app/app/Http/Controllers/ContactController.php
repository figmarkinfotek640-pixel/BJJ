<?php

namespace App\Http\Controllers;

use App\Models\Gym;
use App\Models\Inquiry;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ContactController extends Controller
{
    public function index(): View
    {
        $gyms = Gym::where('is_active', true)->orderBy('sort_order')->get();

        return view('pages.contact', compact('gyms'));
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'email' => ['required', 'email', 'max:150'],
            'phone' => ['nullable', 'string', 'max:40'],
            'gym_id' => ['nullable', 'exists:gyms,id'],
            'subject' => ['nullable', 'string', 'max:150'],
            'message' => ['required', 'string', 'max:3000'],
        ]);

        Inquiry::create($validated);

        return redirect()
            ->route('contact')
            ->with('success', 'Thank you! Your inquiry has been received by BJJ India Associates. We will respond shortly.');
    }
}
