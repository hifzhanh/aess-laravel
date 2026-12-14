<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class ProfileController extends Controller
{
    public function edit()
    {
        return view('profile.edit');
    }

    public function update(Request $request)
    {
        return redirect()->route('profile.edit')->with('success', 'Profile saved (not really yet - Lesson 6).');
    }
}