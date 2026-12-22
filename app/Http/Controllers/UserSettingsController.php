<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Password;

class UserSettingsController extends Controller
{
    /**
     * Display settings for the authenticated user.
     */
    public function index()
    {
        $user = auth()->user();

        $preferences = $user->getOrCreatePreferences();

        return view('settings.index', compact(
            'user',
            'preferences'
        ));
    }

    /**
     * Update personal information and regional preferences.
     */
    public function updateProfile(Request $request)
    {
        $user = auth()->user();

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],

            'email' => [
                'required',
                'email',
                'max:255',
                Rule::unique('users', 'email')
                    ->ignore($user->user_id, 'user_id'),
            ],

            'timezone' => [
                'required',
                'timezone',
            ],

            'date_format' => [
                'required',
                Rule::in([
                    'd/m/Y',
                    'm/d/Y',
                    'Y-m-d',
                    'd-m-Y',
                ]),
            ],
        ]);

        $emailChanged = $user->email !== $validated['email'];

        $user->name = $validated['name'];
        $user->email = $validated['email'];
        $user->timezone = $validated['timezone'];
        $user->date_format = $validated['date_format'];

        if ($emailChanged) {
            $user->email_verified_at = null;
        }

        $user->save();

        if ($emailChanged && method_exists(
            $user,
            'sendEmailVerificationNotification'
        )) {
            $user->sendEmailVerificationNotification();
        }

        return redirect()
            ->route('settings.index')
            ->with(
                'success',
                $emailChanged
                    ? 'Profile updated. Please verify your new email address.'
                    : 'Profile settings updated successfully.'
            );
    }

    /**
     * Update the authenticated user's password.
     */
    public function updatePassword(Request $request)
    {
        $validated = $request->validate([
            'current_password' => [
                'required',
                'current_password',
            ],

            'password' => [
                'required',
                'confirmed',
                Password::min(8),
            ],
        ]);

        $user = auth()->user();

        // The User model's hashed password cast handles hashing.
        $user->password = $validated['password'];
        $user->save();

        return redirect()
            ->route('settings.index')
            ->with('success', 'Password changed successfully.');
    }

    /**
     * Update notification preferences.
     */
    public function updatePreferences(Request $request)
    {
        $validated = $request->validate([
            'notifications' => [
                'required',
                'array',
            ],

            'notifications.new_orders' => [
                'required',
                'boolean',
            ],

            'notifications.shipments' => [
                'required',
                'boolean',
            ],

            'notifications.discrepancies' => [
                'required',
                'boolean',
            ],

            'notifications.handover' => [
                'required',
                'boolean',
            ],
        ]);

        $preferences = auth()->user()
            ->getOrCreatePreferences();

        $preferences->notifications = $validated['notifications'];
        $preferences->save();

        return redirect()
            ->route('settings.index')
            ->with(
                'success',
                'Notification preferences updated successfully.'
            );
    }
}
