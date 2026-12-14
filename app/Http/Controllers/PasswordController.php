<?php

namespace App\Http\Controllers;

use Illuminate\Auth\Events\PasswordReset;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Password;
use Illuminate\Support\Str;
use Illuminate\Validation\Rules\Password as PasswordRule;

/** A password can only be changed through a one-time link sent to the user's email. */
class PasswordController extends Controller
{
    public function showForgot()
    {
        return view('auth.forgot-password');
    }

    // Forgot password (logged out). Same message whether or not the email exists.
    public function sendLink(Request $request)
    {
        $request->validate(['email' => ['required', 'email']]);
        Password::sendResetLink($request->only('email'));
        return back()->with('success', 'If that email is registered, we sent a link to it.');
    }

    // Profile > "Email me a password change link" (logged in)
    public function sendLinkToMe(Request $request)
    {
        $status = Password::sendResetLink(['email' => $request->user()->email]);
        return redirect()->to(route('profile.edit', ['tab' => 'account']) . '#pw-h')
            ->with($status === Password::RESET_LINK_SENT ? 'success' : 'error', __($status));
    }

    public function showReset(Request $request, string $token)
    {
        return view('auth.reset-password', ['token' => $token, 'email' => $request->query('email')]);
    }

    public function reset(Request $request)
    {
        $request->validate([
            'token' => ['required'],
            'email' => ['required', 'email'],
            'password' => ['required', 'confirmed', PasswordRule::min(8)->letters()->numbers()],
        ]);

        $status = Password::reset($request->only('email', 'password', 'password_confirmation', 'token'),
            function ($user, string $password) {
                $user->forceFill(['password' => $password, 'remember_token' => Str::random(60)]);
                $user->email_verified_at ??= now();   // they opened a link from their inbox
                $user->save();
                event(new PasswordReset($user));
            });

        if ($status !== Password::PASSWORD_RESET) {
            return back()->withErrors(['email' => __($status)]);
        }
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect()->route('login')->with('success', 'Password changed. Please log in with the new password.');
    }
}
