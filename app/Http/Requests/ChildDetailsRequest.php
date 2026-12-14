<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

/** A parent editing their own child's profile and guardian details. */
class ChildDetailsRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()->can('update', $this->route('child'));
    }

    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:100'],
            'date_of_birth' => ['required', 'date', 'before_or_equal:today', 'after:' . now()->subYears(18)->toDateString()],
            'gender' => ['required', 'in:male,female'],
            'guardian_name' => ['required', 'string', 'max:100'],
            'phone' => ['required', 'regex:/^\+?[\d \-]{9,20}$/'],
            'address' => ['required', 'string', 'max:255'],
        ];
    }

    public function messages(): array
    {
        return [
            'date_of_birth.before_or_equal' => 'Date of birth cannot be in the future.',
            'date_of_birth.after' => 'Child profiles are for children under 18 years old.',
            'guardian_name.required' => 'Please enter the guardian name.',
            'phone.regex' => 'Please enter a valid phone number.',
            'address.required' => 'Please enter the address.',
        ];
    }
}
