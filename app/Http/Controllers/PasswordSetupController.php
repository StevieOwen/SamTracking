<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Password;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Illuminate\Auth\Events\PasswordReset;

class PasswordSetupController extends Controller
{
    /**
     * Display the password setup form.
     */
    public function show(Request $request, string $token)
    {
        return view('auth.password-setup', [
            'token' => $token,
            'email' => $request->query('email'),
        ]);
    }

    /**
     * Validate the token and save the user's new password.
     */
    public function update(Request $request)
    {
        $credentials = $request->validate([
            'token' => ['required', 'string'],
            'email' => ['required', 'email'],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
        ]);

        $status = Password::broker()->reset(
            $credentials,
            function ($user, string $password) {
                $user->forceFill([
                    'password' => $password,
                    'must_change_password' => false,
                    'email_verified_at' => $user->email_verified_at ?? now(),
                    'remember_token' => Str::random(60),
                ])->save();

                event(new PasswordReset($user));
            }
        );

        if ($status === Password::PASSWORD_RESET) {
            return redirect()
                ->route('login')
                ->with('success', 'Your password has been updated. You can now sign in.');
        }

        return back()
            ->withInput($request->only('email'))
            ->withErrors([
                'email' => $this->passwordStatusMessage($status),
            ]);
    }

    private function passwordStatusMessage(string $status): string
    {
        return match ($status) {
            Password::INVALID_TOKEN =>
                'This password setup link is invalid or has expired. Please ask your administrator to send a new invitation.',

            Password::INVALID_USER =>
                'We could not find an account with that email address.',

            default =>
                'We could not update your password. Please try again.',
        };
    }
}
