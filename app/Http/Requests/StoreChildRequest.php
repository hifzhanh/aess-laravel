<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

/** A parent adding or editing their own child. */
class StoreChildRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true; // who may edit which child is checked by ChildPolicy in the controller (Lesson 9)
    }

    public function rules(): array
    {
        // Screening is for children aged 18 to 24 months (rule from the old project). Only checked when adding,
        // because a child already registered keeps growing older.
        $dob = ['required', 'date', 'before_or_equal:today'];
        if ($this->isMethod('post')) {
            $dob = ['required', 'date',
                'before_or_equal:' . now()->subMonths(18)->toDateString(),
                'after_or_equal:' . now()->subMonths(24)->toDateString()];
        }

        return [
            'name' => ['required', 'string', 'max:100'],
            'date_of_birth' => $dob,
            'gender' => ['required', 'in:male,female'],
            'mykid_no' => ['nullable', 'regex:/^\d{6}-?\d{2}-?\d{4}$/'],
        ];
    }

    public function messages(): array
    {
        return [
            'date_of_birth.before_or_equal' => 'The child must be at least 18 months old for screening.',
            'date_of_birth.after_or_equal' => 'The child must be 24 months old or younger for screening.',
            'mykid_no.regex' => 'Enter the MyKid number like 240315-14-1234.',
        ];
    }
}
