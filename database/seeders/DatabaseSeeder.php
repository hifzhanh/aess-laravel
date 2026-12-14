<?php

namespace Database\Seeders;

use App\Models\Child;
use App\Models\Question;
use App\Models\ScreeningResult;
use App\Models\User;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Demo data. Every account's password is Password123.
     */
    public function run(): void
    {
        $parent = User::create([
            'name' => 'Aisyah Rahman', 'email' => 'parent@aess.test', 'password' => 'Password123',
            'phone' => '012-3456789', 'role' => 'parent',
            'address' => '12 Jalan Mawar', 'city' => 'Johor Bahru', 'postcode' => '81300', 'state' => 'Johor',
        ]);
        $parent->forceFill(['email_verified_at' => now()])->save();

        $ngo = User::create([
            'name' => 'Daniel Lim', 'email' => 'ngo@aess.test', 'password' => 'Password123',
            'phone' => '013-2223344', 'role' => 'ngo',
        ]);
        $ngo->forceFill(['email_verified_at' => now()])->save();
        $ngo->ngoAdmin()->create(['organisation' => 'Harapan Autism Centre', 'position' => 'Case Officer']);

        // A second NGO admin, to check that only the managing admin can change a child.
        $ngo2 = User::create([
            'name' => 'Siti Nor', 'email' => 'ngo2@aess.test', 'password' => 'Password123',
            'phone' => '014-5556677', 'role' => 'ngo',
        ]);
        $ngo2->forceFill(['email_verified_at' => now()])->save();
        $ngo2->ngoAdmin()->create(['organisation' => 'Sinar Early Intervention']);

        // The 20 demo screening questions from the old config/demo_items.php.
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
        foreach ($questions as $number => $text) {
            Question::create([
                'question_number' => $number,
                'question_text' => $text,
                'risk_answer' => in_array($number, [2, 5, 12], true) ? 'Yes' : 'No',
            ]);
        }

        // Three children: one managed by the first NGO admin, two not taken on yet.
        $adam = $parent->children()->create(['name' => 'Adam', 'date_of_birth' => now()->subMonths(20), 'gender' => 'male',
                                             'profile_status' => 'Active', 'bppoku_status' => 'Submitted']);
        $adam->forceFill(['ngo_id' => $ngo->id])->save();
        $parent->children()->create(['name' => 'Hana', 'date_of_birth' => now()->subMonths(22), 'gender' => 'female']);
        $parent->children()->create(['name' => 'Irfan', 'date_of_birth' => now()->subMonths(19), 'gender' => 'male']);

        // One finished screening for Adam, so the lists show a result.
        $record = $adam->screeningRecords()->create(['is_draft' => false]);
        $score = 0;
        foreach (Question::all() as $q) {
            $answer = $q->question_number <= 4 ? ($q->risk_answer === 'Yes' ? 'No' : 'Yes') : $q->risk_answer;
            $record->questions()->attach($q->id, ['answer' => $answer]);
            $score += $answer === $q->risk_answer ? 1 : 0;
        }
        [$level, $advice] = ScreeningResult::riskFor($score, $adam->ageInMonths());
        $record->result()->create(['screening_date' => now()->toDateString(), 'total_score' => $score,
                                   'risk_level' => $level, 'recommendation' => $advice]);
    }
}
