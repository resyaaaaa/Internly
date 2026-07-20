<?php

namespace App\Http\Controllers;

use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Redirect;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;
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
        | VALIDATION
        |-------------------------------------------------
        */
        $validated = $request->validate([
            // USER (Optional if submitted from a separate sub-form)
            'name' => ['sometimes', 'required', 'string', 'max:255'],
            'email' => [
                'sometimes',
                'required',
                'string',
                'email',
                'max:255',
                Rule::unique('users')->ignore($user->id),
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
        | UPDATE USER (Only if user attributes were provided)
        |-------------------------------------------------
        */
        if (isset($validated['name']) || isset($validated['email'])) {
            $user->fill([
                'name' => $validated['name'] ?? $user->name,
                'email' => $validated['email'] ?? $user->email,
            ]);

            if ($user->isDirty('email')) {
                $user->email_verified_at = null;
            }

            $user->save();
        }

        /*
        |-------------------------------------------------
        | FETCH OR CREATE PROFILE
        |-------------------------------------------------
        */
        $profile = $user->profile()->firstOrCreate();

        /*
        |-------------------------------------------------
        | PROFILE PHOTO MANAGEMENT
        |-------------------------------------------------
        */
        if ($request->hasFile('profile_photo')) {
            // Remove old image if one exists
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
            'phone' => $validated['phone'] ?? $profile->phone,
            'address' => $validated['address'] ?? $profile->address,
            'course' => $validated['course'] ?? $profile->course,
            'job_scope' => $validated['job_scope'] ?? $profile->job_scope,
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
