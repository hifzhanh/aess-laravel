<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Auth\Events\Registered;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Str;
use Illuminate\Validation\Rules\Password;

class AuthController extends Controller
{
    public function showRegister()
    {
        return view('auth.register');
    }

    public function register(Request $request)
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'min:2', 'max:100'],
            'email' => ['required', 'email', 'max:150', 'unique:users'],
            'phone' => ['required', 'regex:/^\+?[0-9][0-9\s\-]{7,18}$/'],
            'role' => ['required', 'in:parent,ngo'],
            'organisation' => ['required_if:role,ngo', 'nullable', 'max:150'],
            'ngo_code' => ['required_if:role,ngo', 'nullable', 'in:' . config('aess.ngo_signup_code')],
            'password' => ['required', 'confirmed', Password::min(8)->letters()->numbers()],
        ], [
            'ngo_code.in' => 'That NGO access code is not correct.',
            'phone.regex' => 'Please enter a valid phone number, like 012-3456789.',
        ]);

        $user = User::create($data);   // the 'hashed' cast in User hashes the password
        if ($user->isNgo()) {
            $user->ngoAdmin()->create(['organisation' => $data['organisation']]);
        }
        event(new Registered($user));  // sends the "verify your email" link (Step 13)

        return redirect()->route('login')->with('success', 'Account created. We emailed you a link to verify your address. Please log in.');
    }

    public function showLogin()
    {
        return view('auth.login');
    }

    public function login(Request $request)
    {
        $credentials = $request->validate(['email' => ['required', 'email'], 'password' => ['required']]);
        $key = 'login:' . Str::lower($request->email) . '|' . $request->ip();

        if (RateLimiter::tooManyAttempts($key, 5)) {
            $minutes = ceil(RateLimiter::availableIn($key) / 60);
            return back()->withErrors(['email' => "Too many attempts. Try again in {$minutes} minute(s)."])->onlyInput('email');
        }
        if (! Auth::attempt($credentials)) {
            RateLimiter::hit($key, 15 * 60);   // locked for 15 minutes after 5 misses
            return back()->withErrors(['email' => 'Invalid email or password.'])->onlyInput('email');
        }

        RateLimiter::clear($key);
        $request->session()->regenerate();
        return redirect()->intended(route('dashboard'));
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect()->route('login');
    }
}
