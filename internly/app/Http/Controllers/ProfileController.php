<?php

namespace App\Http\Controllers;

use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Redirect;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class ProfileController extends Controller
{
    /**
     * Show profile page
     */
    public function edit(Request $request): View
    {
        $user = Auth::user()->load('profile');

        return view('profile.edit', compact('user'));
    }

    /**
     * Update user + profile
     */
    public function update(Request $request): RedirectResponse
    {
        $user = $request->user();

        /*
        |-------------------------------------------------
        | VALIDATION (COMBINED)
        |-------------------------------------------------
        */
        $validated = $request->validate([
            // USER
            'name' => ['required', 'string', 'max:255'],
            'email' => [
                'required',
                'string',
                'email',
                'max:255',
                'unique:users,email,' . $user->id
            ],

            // PROFILE
            'phone' => ['nullable', 'string', 'max:20'],
            'address' => ['nullable', 'string', 'max:255'],
            'course' => ['nullable', 'string', 'max:100'],
            'job_scope' => ['nullable', 'string', 'max:255'],
            'profile_photo' => ['nullable', 'image', 'max:2048'],
        ]);

        /*
        |-------------------------------------------------
        | UPDATE USER
        |-------------------------------------------------
        */
        $user->fill([
            'name' => $validated['name'],
            'email' => $validated['email'],
        ]);

        if ($user->isDirty('email')) {
            $user->email_verified_at = null;
        }

        $user->save();

        /*
        |-------------------------------------------------
        | PROFILE (AUTO CREATE SAFE)
        |-------------------------------------------------
        */
        $profile = $user->profile()->firstOrCreate([
            'user_id' => $user->id
        ]);

        /*
        |-------------------------------------------------
        | PROFILE PHOTO
        |-------------------------------------------------
        */
        if ($request->hasFile('profile_photo')) {

            if ($profile->profile_photo) {
                Storage::disk('public')->delete($profile->profile_photo);
            }

            $validated['profile_photo'] = $request->file('profile_photo')
                ->store('profile-photos', 'public');
        }

        /*
        |-------------------------------------------------
        | UPDATE PROFILE
        |-------------------------------------------------
        */
        $profile->update([
            'phone' => $validated['phone'] ?? null,
            'address' => $validated['address'] ?? null,
            'course' => $validated['course'] ?? null,
            'job_scope' => $validated['job_scope'] ?? null,
            'profile_photo' => $validated['profile_photo'] ?? $profile->profile_photo,
        ]);

        return Redirect::route('profile.edit')
            ->with('status', 'profile-updated');
    }

    /**
     * Delete account
     */
    public function destroy(Request $request): RedirectResponse
    {
        $request->validateWithBag('userDeletion', [
            'password' => ['required', 'current_password'],
        ]);

        $user = $request->user();

        Auth::logout();

        $user->delete();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return Redirect::to('/');
    }
}
