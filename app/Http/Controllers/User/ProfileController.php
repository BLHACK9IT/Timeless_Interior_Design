<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ProfileController extends Controller
{
    public function edit()
    {
        $user = Auth::user();

        // ensure profile exists
        if (!$user->profile) {
            $user->profile()->create([]);
            $user->refresh();
        }

        return view('user.profile.edit', compact('user'));
    }

    public function update(Request $request)
    {
        $user = Auth::user();

        $data = $request->validate([
            'name' => 'required|string|max:255',
            'phone' => 'nullable|string|max:30',
            'address' => 'nullable|string|max:500',
            'city' => 'nullable|string|max:100',
            'state' => 'nullable|string|max:100',
            'postal_code' => 'nullable|string|max:20',
            'country' => 'nullable|string|max:100',
            // shipping fields
            'shipping_name' => 'nullable|string|max:255',
            'shipping_address' => 'nullable|string|max:500',
            'shipping_city' => 'nullable|string|max:100',
            'shipping_state' => 'nullable|string|max:100',
            'shipping_postal_code' => 'nullable|string|max:20',
            'shipping_country' => 'nullable|string|max:100',
        ]);

        // Update user name separately
        if (isset($data['name'])) {
            $user->name = $data['name'];
            unset($data['name']);
            $user->save();
        }

        // Update or create profile
        $profileData = array_filter($data, function($k) {
            return $k !== 'name';
        }, ARRAY_FILTER_USE_KEY);

        $user->profile()->update($profileData);

        return back()->with('success', 'Profile updated successfully.');
    }
}
