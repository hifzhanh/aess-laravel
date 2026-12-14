<?php

namespace App\Http\Controllers;

use App\Models\Child;
use App\Models\NextOfKin;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\Validation\Rule;

/** A parent keeps the next of kin list for their own child; NGO admins can read it. */
class NextOfKinController extends Controller
{
    public function store(Request $request, Child $child)
    {
        Gate::authorize('update', $child);
        $child->nextOfKin()->create(self::validateKin($request));

        return redirect()->to(route('children.edit', $child) . '#kin')->with('success', 'Next of kin saved.');
    }

    public function update(Request $request, Child $child, NextOfKin $kin)
    {
        Gate::authorize('update', $child);
        abort_unless($kin->child_id === $child->id, 404);
        $kin->update(self::validateKin($request));

        return redirect()->to(route('children.edit', $child) . '#kin')->with('success', 'Next of kin saved.');
    }

    public function destroy(Child $child, NextOfKin $kin)
    {
        Gate::authorize('update', $child);
        abort_unless($kin->child_id === $child->id, 404);
        $kin->delete();

        return redirect()->to(route('children.edit', $child) . '#kin')->with('success', 'Next of kin removed.');
    }

    /** Form fields kin_* to next_of_kin columns. Also used by the BPPOKU registration. */
    public static function rules(): array
    {
        return [
            'kin_name' => ['required', 'string', 'max:100'],
            'kin_relationship' => ['required', Rule::in(NextOfKin::RELATIONSHIPS)],
            'kin_ic' => ['required', 'regex:/^[A-Za-z0-9\-]{6,20}$/'],
            'kin_phone' => ['required', 'regex:/^\+?[\d \-]{9,20}$/'],
            'kin_address' => ['required', 'string', 'max:255'],
        ];
    }

    public static function messages(): array
    {
        return [
            'kin_name.required' => 'Please enter the next of kin\'s full name.',
            'kin_relationship.*' => 'Please choose the relationship.',
            'kin_ic.*' => 'Enter an IC or passport number (6 to 20 letters or digits).',
            'kin_phone.*' => 'Please enter a valid phone number.',
            'kin_address.*' => 'Please enter the address.',
        ];
    }

    public static function toColumns(array $data): array
    {
        return ['full_name' => $data['kin_name'], 'relationship_to_child' => $data['kin_relationship'],
                'identification_no' => $data['kin_ic'], 'phone' => $data['kin_phone'], 'address' => $data['kin_address']];
    }

    private static function validateKin(Request $request): array
    {
        return self::toColumns($request->validateWithBag('kin', self::rules(), self::messages()));
    }
}
