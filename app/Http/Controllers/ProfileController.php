<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class ProfileController extends Controller
{
    public function edit(Request $request)
    {
        $user = $request->user()->load('ngoAdmin');
        // Parents start on My Children; NGO admins only have My Account.
        $tab = $user->isParent() && $request->query('tab') !== 'account' && ! session()->has('errors') ? 'children' : 'account';
        $children = $user->isParent() ? $user->children()->with(['screeningResults', 'details'])->latest()->get() : collect();

        return view('profile.edit', compact('user', 'tab', 'children'));
    }

    public function update(Request $request)
    {
        $user = $request->user();
        $rules = [
            'name' => ['required', 'string', 'min:2', 'max:100'],
            'phone' => ['required', 'regex:/^\+?[0-9][0-9\s\-]{7,18}$/'],
        ];
        if ($user->isNgo()) {
            $rules += [
                'organisation' => ['required', 'string', 'max:150'],
                'position' => ['nullable', 'string', 'max:80'],
                'department' => ['nullable', 'string', 'max:80'],
                'ngo_email' => ['nullable', 'email', 'max:150'],
                'ngo_phone' => ['nullable', 'regex:/^\+?[0-9][0-9\s\-]{7,18}$/'],
            ];
        } else {
            $rules += [
                'address' => ['nullable', 'string', 'max:255'],
                'city' => ['nullable', 'string', 'max:60'],
                'postcode' => ['nullable', 'digits:5'],
                'state' => ['nullable', Rule::in(User::STATES)],
            ];
        }
        $data = $request->validate($rules, ['phone.regex' => 'Please enter a valid phone number, like 012-3456789.',
                                            'ngo_phone.regex' => 'Please enter a valid phone number.']);

        // Only these fields are saved: role and email can never be changed from this form.
        $user->update(collect($data)->only(['name', 'phone', 'address', 'city', 'postcode', 'state'])->all());
        if ($user->isNgo()) {
            $user->ngoAdmin()->updateOrCreate([], collect($data)->only(['organisation', 'position', 'department', 'ngo_email', 'ngo_phone'])->all());
        }

        return redirect()->route('profile.edit', ['tab' => 'account'])->with('success', 'Your profile has been updated.');
    }
}
