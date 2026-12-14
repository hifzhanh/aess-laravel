<?php

namespace App\Http\Controllers;

use App\Models\BppokuRegistration;
use App\Models\Child;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

/**
 * BPPOKU registration (old child-register.php): 1 Personal Info, 2 Documents, 3 Review, 4 Status.
 * The answers are kept in the session until the parent saves on step 3, which adds the child,
 * the BPPOKU form and the next of kin together. Prototype only: nothing is sent to JKM.
 */
class BppokuController extends Controller
{
    public const STEPS = ['Personal Info', 'Documents', 'Review', 'Status'];

    public const LABELS = [
        'parent_name' => 'Full name (as per IC)', 'ic_number' => 'IC number', 'relationship' => 'Relationship to child',
        'phone' => 'Phone number', 'email' => 'Email address', 'state' => 'State',
        'name' => 'Child full name', 'date_of_birth' => 'Date of birth', 'gender' => 'Gender', 'oku_category' => 'OKU category',
    ];

    public const KIN_LABELS = [
        'kin_name' => 'Full name (as per IC)', 'kin_relationship' => 'Relationship to child', 'kin_ic' => 'IC / passport number',
        'kin_phone' => 'Phone number', 'kin_address' => 'Address',
    ];

    public function create(Request $request)
    {
        $user = $request->user();
        $data = session('bppoku', ['parent_name' => $user->name, 'phone' => $user->phone, 'email' => $user->email, 'state' => $user->state]);
        $step = max(1, min(4, (int) $request->query('step', 1)));

        // Never skip ahead of a step that has not been filled in
        if (($step === 2 && ! isset($data['name'])) || ($step === 3 && ! isset($data['documents']))) {
            return redirect()->route('bppoku.create');
        }

        return view('bppoku.create', ['step' => $step, 'data' => $data, 'steps' => self::STEPS,
                                      'labels' => self::LABELS, 'kinLabels' => self::KIN_LABELS]);
    }

    public function store(Request $request)
    {
        $step = max(1, min(3, (int) $request->query('step', 1)));
        $data = session('bppoku', []);

        if ($step === 1) {
            $valid = $request->validate([
                'parent_name' => ['required', 'string', 'max:100'],
                'ic_number' => ['required', 'regex:/^\d{6}-?\d{2}-?\d{4}$/'],
                'relationship' => ['required', Rule::in(BppokuRegistration::RELATIONSHIPS)],
                'phone' => ['required', 'regex:/^\+?[\d \-]{9,20}$/'],
                'email' => ['required', 'email', 'max:150'],
                'state' => ['required', Rule::in(User::STATES)],
                'name' => ['required', 'string', 'max:100'],
                'date_of_birth' => ['required', 'date',
                    'before_or_equal:' . now()->subMonths(Child::MCHAT_MIN_MONTHS)->toDateString(),
                    'after_or_equal:' . now()->subMonths(Child::MCHAT_MAX_MONTHS + 1)->addDay()->toDateString()],
                'gender' => ['required', 'in:male,female'],
                'oku_category' => ['required', Rule::in(BppokuRegistration::OKU_CATEGORIES)],
            ] + NextOfKinController::rules(), [
                'ic_number.regex' => 'IC number must have 12 digits.',
                'phone.regex' => 'Enter a valid phone number.',
                'date_of_birth.before_or_equal' => 'The child must be 18 to 24 months old.',
                'date_of_birth.after_or_equal' => 'The child must be 18 to 24 months old.',
            ] + NextOfKinController::messages());
            session(['bppoku' => array_merge($data, $valid)]);
            return redirect()->route('bppoku.create', ['step' => 2]);
        }

        if (! isset($data['name'])) {
            return redirect()->route('bppoku.create');
        }

        if ($step === 2) {
            $data['documents'] = array_values(array_intersect(BppokuRegistration::DOCUMENTS, (array) $request->input('documents', [])));
            session(['bppoku' => $data]);
            return redirect()->route('bppoku.create', ['step' => 3]);
        }

        // Step 3: save everything in one transaction
        DB::transaction(function () use ($request, $data) {
            $child = $request->user()->children()->create([
                'name' => $data['name'], 'date_of_birth' => $data['date_of_birth'], 'gender' => $data['gender'],
                'bppoku_status' => 'Submitted',
            ]);
            $child->bppokuRegistrations()->create([
                'parent_name' => $data['parent_name'], 'ic_number' => $data['ic_number'], 'relationship' => $data['relationship'],
                'phone' => $data['phone'], 'email' => $data['email'], 'state' => $data['state'],
                'oku_category' => $data['oku_category'], 'documents' => implode(', ', $data['documents'] ?? []),
            ]);
            $child->details()->create([
                'guardian_name' => $data['parent_name'], 'phone' => $data['phone'],
                'address' => $request->user()->fullAddress() ?: $data['state'],
            ]);
            $child->nextOfKin()->create(NextOfKinController::toColumns($data));
        });
        session()->forget('bppoku');

        return redirect()->route('bppoku.create', ['step' => 4]);
    }
}
