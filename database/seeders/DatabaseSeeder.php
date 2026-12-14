<?php

namespace Database\Seeders;

use App\Models\Child;
use App\Models\Notification;
use App\Models\Question;
use App\Models\ScreeningResult;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Carbon;

class DatabaseSeeder extends Seeder
{
    /**
     * Demo data for every module. Every account's password is Password123.
     */
    public function run(): void
    {
        $this->questions();

        $ngo = $this->user('Daniel Lim', 'ngo@aess.test', '013-2223344', 'ngo');
        $ngo->ngoAdmin()->create(['organisation' => 'Harapan Autism Centre', 'position' => 'Case Officer',
                                  'department' => 'Early Intervention', 'ngo_email' => 'office@harapan.org.my', 'ngo_phone' => '03-1234 5678']);
        $ngo2 = $this->user('Siti Nor', 'ngo2@aess.test', '014-5556677', 'ngo');
        $ngo2->ngoAdmin()->create(['organisation' => 'Sinar Early Intervention']);   // position missing: dashboard asks to complete it

        $aisyah = $this->user('Aisyah Rahman', 'parent@aess.test', '012-3456789', 'parent',
            ['address' => '12 Jalan Mawar', 'city' => 'Johor Bahru', 'postcode' => '81300', 'state' => 'Johor']);
        $farid = $this->user('Farid Hassan', 'parent2@aess.test', '017-8889990', 'parent',
            ['address' => '8 Lorong Cempaka', 'city' => 'Shah Alam', 'postcode' => '40000', 'state' => 'Selangor']);

        // Aisyah's children
        $adam = $this->child($aisyah, 'Adam', 20, 'male', ['profile_status' => 'Active', 'bppoku_status' => 'Submitted', 'mykid_no' => '250415-01-1234']);
        $adam->forceFill(['ngo_id' => $ngo->id])->save();
        $hana = $this->child($aisyah, 'Hana', 22, 'female');
        $irfan = $this->child($aisyah, 'Irfan', 19, 'male');
        // Farid's child
        $mei = $this->child($farid, 'Mei Ling', 23, 'female', ['bppoku_status' => 'Submitted']);

        // BPPOKU form and next of kin for Adam, as the registration wizard saves them
        $adam->bppokuRegistrations()->create([
            'parent_name' => 'Aisyah Rahman', 'ic_number' => '900101-01-5678', 'relationship' => 'Mother', 'phone' => '012-3456789',
            'email' => 'parent@aess.test', 'state' => 'Johor', 'oku_category' => 'Learning Disability',
            'documents' => 'Parent IC copy, Child birth certificate or MyKid',
        ]);
        $adam->nextOfKin()->create(['full_name' => 'Ahmad Rahman', 'relationship_to_child' => 'Father',
                                    'identification_no' => '880202-01-4321', 'phone' => '012-9998888', 'address' => '12 Jalan Mawar, 81300 Johor Bahru']);
        $mei->bppokuRegistrations()->create([
            'parent_name' => 'Farid Hassan', 'ic_number' => '870303-10-1111', 'relationship' => 'Father', 'phone' => '017-8889990',
            'email' => 'parent2@aess.test', 'state' => 'Selangor', 'oku_category' => 'Speech', 'documents' => 'Parent IC copy',
        ]);

        // Screenings over the last few months (score = number of answers that count)
        $this->screening($adam, 2, 5);    // 2 months ago, Medium
        $this->screening($adam, 0, 9);    // this month, High
        $this->screening($hana, 3, 1);    // Low
        $this->screening($mei, 4, 4);     // Medium

        // Behaviour records this week
        foreach ([
            [$adam, 0, '09:30', 'Social Interaction', 'Mild', 'Played next to another child for a few minutes without joining in.', 'Playground visit', '10 min'],
            [$adam, 1, '14:10', 'Repetitive', 'Moderate', 'Lined up toy cars repeatedly and became upset when one was moved.', 'Free play', '15 min'],
            [$adam, 2, '19:45', 'Sensory', 'Severe', 'Covered ears and cried when the blender was turned on.', 'Kitchen noise', '5 min'],
            [$hana, 1, '10:00', 'Communication', 'Positive', 'Pointed at the cat and said "cat" for the first time.', 'Reading a picture book', '2 min'],
            [$hana, 3, '16:20', 'Emotional', 'Mild', 'Short tantrum when bath time started.', 'Change of routine', '3 min'],
        ] as [$child, $daysAgo, $time, $cat, $sev, $note, $trigger, $duration]) {
            $child->behaviourRecords()->create([
                'behaviour_category' => $cat, 'severity' => $sev, 'observation_date' => now()->subDays($daysAgo)->toDateString(),
                'observation_time' => $time, 'notes' => $note, 'what_happened_before' => $trigger, 'duration' => $duration, 'observer' => 'Aisyah (mother)',
            ]);
        }

        // Reminders: one due now, one next week
        $adam->reminders()->create(['type' => 'Therapy Session', 'remind_date' => now()->toDateString(), 'remind_time' => now()->addMinutes(20)->format('H:i'),
                                    'alert_before' => 30, 'repeat_count' => 1, 'repeat_every' => 10]);
        $hana->reminders()->create(['type' => 'Follow-up Screening', 'remind_date' => now()->addWeek()->toDateString(), 'remind_time' => '10:00',
                                    'alert_before' => 1440, 'repeat_count' => 2, 'repeat_every' => 15]);

        // The NGO took on Adam and sent an update
        Notification::create(['user_id' => $aisyah->id, 'child_id' => $adam->id, 'notification_type' => 'Case update',
            'notification_title' => "Adam's profile is now managed by an NGO",
            'notification_message' => "This NGO admin will now handle Adam's profile and BPPOKU registration. (by Daniel Lim, Harapan Autism Centre)"]);
        Notification::create(['user_id' => $aisyah->id, 'child_id' => $adam->id, 'notification_type' => 'Profile update',
            'notification_title' => 'Adam: Profile status: Active',
            'notification_message' => 'Profile status: Pending → Active. (by Daniel Lim, Harapan Autism Centre)',
            'update_comment' => 'Please bring the medical report to our centre by Friday.']);
    }

    private function user(string $name, string $email, string $phone, string $role, array $extra = []): User
    {
        $user = User::create(['name' => $name, 'email' => $email, 'password' => 'Password123', 'phone' => $phone, 'role' => $role] + $extra);
        $user->forceFill(['email_verified_at' => now()])->save();
        return $user;
    }

    private function child(User $parent, string $name, int $months, string $gender, array $extra = []): Child
    {
        $child = $parent->children()->create(['name' => $name, 'date_of_birth' => now()->subMonths($months)->subDays(3)->toDateString(),
                                              'gender' => $gender] + $extra);
        $child->details()->create(['guardian_name' => $parent->name, 'phone' => $parent->phone, 'address' => $parent->fullAddress()]);
        return $child;
    }

    /** A finished screening $monthsAgo months ago where the first $score questions got the answer that counts. */
    private function screening(Child $child, int $monthsAgo, int $score): void
    {
        $date = Carbon::now()->subMonths($monthsAgo)->startOfDay();
        $record = $child->screeningRecords()->create(['is_draft' => false]);
        $record->forceFill(['created_at' => $date, 'updated_at' => $date])->save();
        foreach (Question::orderBy('question_number')->get() as $q) {
            $risky = $q->question_number <= $score;
            $answer = $risky ? $q->risk_answer : ($q->risk_answer === 'Yes' ? 'No' : 'Yes');
            $record->questions()->attach($q->id, ['answer' => $answer]);
        }
        $age = (int) $child->date_of_birth->diffInMonths($date);
        [$level, $advice] = ScreeningResult::riskFor($score, $age);
        $record->result()->create(['screening_date' => $date->toDateString(), 'age_months' => $age,
                                   'total_score' => $score, 'risk_level' => $level, 'recommendation' => $advice]);
    }

    /** The 20 demo questions from the old config/demo_items.php, with the old domain labels. */
    private function questions(): void
    {
        // NOT the M-CHAT-R and not clinically validated. For items 2, 5 and 12 a "Yes" is the concern; for the rest a "No" is.
        $questions = [
            1 => 'Does your child turn to you when you call their name?',
            2 => 'Does your child often seem to be in their own world, even when you try to join in?',
            3 => 'Does your child look at your face while you play together?',
            4 => 'Does your child smile back when you smile at them?',
            5 => 'Has your child stopped using words or skills they had before?',
            6 => 'Does your child wave or use other gestures to communicate?',
            7 => 'Does your child try to copy sounds you make?',
            8 => 'Does your child come to you for comfort when upset?',
            9 => 'Does your child use toys in different ways during play?',
            10 => 'Does your child enjoy simple games with you, such as peek-a-boo?',
            11 => 'Does your child follow a simple request, such as "come here"?',
            12 => 'Does your child become extremely distressed by small changes in routine?',
            13 => 'Does your child try to get you to watch what they are doing?',
            14 => 'Does your child use sounds or words to tell you what they want?',
            15 => 'Does your child notice when someone in the family is upset?',
            16 => 'Does your child join in with everyday routines, such as dressing?',
            17 => 'Does your child watch what you do and then try it?',
            18 => 'Does your child show interest when another child starts playing nearby?',
            19 => 'Does your child take turns with you, such as rolling a ball back and forth?',
            20 => 'Does your child look to you to check your reaction to something new?',
        ];
        $domains = array_fill(1, 20, 'Social');
        foreach ([1, 5, 6, 11, 14] as $n) { $domains[$n] = 'Communication'; }
        foreach ([7, 9, 16, 17] as $n) { $domains[$n] = 'Imitation'; }
        foreach ([2, 12] as $n) { $domains[$n] = 'Sensory'; }

        foreach ($questions as $number => $text) {
            Question::create([
                'question_number' => $number, 'question_text' => $text, 'domain' => $domains[$number],
                'risk_answer' => in_array($number, [2, 5, 12], true) ? 'Yes' : 'No',
            ]);
        }
    }
}
