<?php

namespace App\Http\Requests\Ngo;

use App\Models\Child;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

/** An NGO admin updating a child's profile and BPPOKU case. */
class UpdateChildRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()->can('manage', $this->route('child'));
    }

    /** Reference numbers are stored in capitals, as in the old project. */
    protected function prepareForValidation(): void
    {
        $this->merge(['bppoku_ref_no' => strtoupper(trim((string) $this->input('bppoku_ref_no'))) ?: null]);
    }

    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:100'],
            'date_of_birth' => ['required', 'date', 'before_or_equal:today', 'after:' . now()->subYears(18)->toDateString()],
            'gender' => ['required', 'in:male,female'],
            'mykid_no' => ['nullable', 'regex:/^\d{6}-?\d{2}-?\d{4}$/'],
            'profile_status' => ['required', Rule::in(Child::PROFILE_STATUSES)],
            'bppoku_status' => ['required', Rule::in(Child::BPPOKU_STATUSES)],
            'bppoku_ref_no' => ['nullable', 'regex:/^[A-Za-z0-9\/\-]{3,30}$/', 'required_if:bppoku_status,Approved,Rejected'],
            'update_comment' => ['nullable', 'string', 'max:500'],
        ];
    }

    public function messages(): array
    {
        return [
            'mykid_no.regex' => 'Enter the MyKid number like 240315-14-1234.',
            'bppoku_ref_no.regex' => 'Reference number: 3 to 30 letters, digits, / or -.',
            'date_of_birth.after' => 'Child profiles are for children under 18 years old.',
            'bppoku_ref_no.required_if' => 'Enter the BPPOKU reference number before marking it approved or rejected.',
        ];
    }
}
