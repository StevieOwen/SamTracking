<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AuthController extends Controller
{
    public function login()
    {
        if (Auth::check()) {
            $user = Auth::user();

            if (!$user->is_active) {
                return $this->rejectAuthenticatedUser(
                    request(),
                    'Your account is not active. Please contact the administrator.'
                );
            }

            if ($user->must_change_password) {
                return $this->rejectAuthenticatedUser(
                    request(),
                    'You must complete your password setup using the invitation link sent to your email.'
                );
            }

            return $this->redirectByRole($user->role);
        }

        return view('auth.login');
    }

    public function handleLogin(Request $request)
    {
        $credentials = $request->validate([
            'email' => ['required', 'string', 'email', 'max:255'],
            'password' => ['required', 'string', 'max:255'],
        ]);

        // Only active accounts can authenticate.
        $credentials['is_active'] = true;

        if (!Auth::attempt($credentials)) {
            return back()
                ->withErrors([
                    'email' => 'The provided credentials do not match our records.',
                ])
                ->onlyInput('email');
        }

        $request->session()->regenerate();

        $user = Auth::user();

        // Prevent users from signing in before setting their own password.
        if ($user->must_change_password) {
            return $this->rejectAuthenticatedUser(
                $request,
                'Your account is not activated yet. Please use the password setup link sent to your email.'
            );
        }

        return $this->redirectByRole($user->role);
    }

    private function redirectByRole(string $role)
    {
        return match ($role) {
            'admin' => redirect()->intended(route('admin.dashboard')),
            'agent' => redirect()->intended(route('agent.dashboard')),
            'manager' => redirect()->intended(route('manager.dashboard')),
            'receiver' => redirect()->intended(route('receiver.dashboard')),
            default => $this->rejectAuthenticatedUser(
                request(),
                'You are not authorized to access this application.'
            ),
        };
    }

    private function rejectAuthenticatedUser(Request $request, string $message)
    {
        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login')->withErrors([
            'email' => $message,
        ]);
    }

    public function logout(Request $request)
    {
        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login');
    }
}