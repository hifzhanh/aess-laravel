<?php

namespace App\Http\Controllers;

use App\Models\Child;
use App\Models\NextOfKin;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\Validation\Rule;

/** A parent adds the next of kin for their own child; the managing NGO admin can read them. */
class NextOfKinController extends Controller
{
    public function store(Request $request, Child $child)
    {
        Gate::authorize('update', $child);
        $child->nextOfKin()->create($this->validated($request));

        return redirect()->to(route('children.edit', $child) . '#kin')->with('success', 'Next of kin saved.');
    }

    public function update(Request $request, Child $child, NextOfKin $kin)
    {
        Gate::authorize('update', $child);
        abort_unless($kin->child_id === $child->id, 404);
        $kin->update($this->validated($request));

        return redirect()->to(route('children.edit', $child) . '#kin')->with('success', 'Next of kin saved.');
    }

    public function destroy(Child $child, NextOfKin $kin)
    {
        Gate::authorize('update', $child);
        abort_unless($kin->child_id === $child->id, 404);
        $kin->delete();

        return redirect()->to(route('children.edit', $child) . '#kin')->with('success', 'Next of kin removed.');
    }

    private function validated(Request $request): array
    {
        return $request->validateWithBag('kin', [
            'full_name' => ['required', 'string', 'max:100'],
            'relationship_to_child' => ['required', Rule::in(NextOfKin::RELATIONSHIPS)],
            'identification_no' => ['required', 'regex:/^[A-Za-z0-9\-]{6,20}$/'],
            'phone' => ['required', 'regex:/^\+?[0-9][0-9\s\-]{7,18}$/'],
            'address' => ['required', 'string', 'max:255'],
        ], ['identification_no.regex' => 'Enter an IC or passport number (6 to 20 letters or digits).']);
    }
}
