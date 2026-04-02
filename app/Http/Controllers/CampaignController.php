<?php

namespace App\Http\Controllers;

use App\Models\CampaignSignup;
use Illuminate\Http\Request;

class CampaignController extends Controller
{
    public function store(Request $request)
    {
        $validated = $request->validate([
            'first_name' => 'required|string|max:255',
            'last_name'  => 'required|string|max:255',
            'email'      => 'required|email:rfc|max:255|unique:campaign_signups,email',
            'country'    => 'required|string|max:120',
            'interest'   => 'nullable|string|max:120',
            'newsletter' => 'nullable',
            'terms'      => 'accepted',
        ]);

        CampaignSignup::create([
            'first_name' => $validated['first_name'],
            'last_name'  => $validated['last_name'],
            'email'      => strtolower($validated['email']),
            'country'    => $validated['country'],
            'interest'   => $validated['interest'] ?? null,
            'newsletter' => $request->has('newsletter'),
        ]);

        if ($request->wantsJson()) {
            return response()->json([
                'success' => true,
                'message' => 'Thank you for joining the AU Media Fellowship community!',
            ]);
        }

        return back()->with('campaign_success', 'Thank you for joining the AU Media Fellowship community!');
    }
}
