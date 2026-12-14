<?php

namespace Tests\Feature;

use App\Models\Child;
use App\Models\Question;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ModulesTest extends TestCase
{
    use RefreshDatabase;

    private function makeQuestions(): void
    {
        foreach (range(1, Question::TOTAL) as $n) {
            Question::create(['question_number' => $n, 'question_text' => "Question $n", 'domain' => 'Social',
                              'risk_answer' => in_array($n, [2, 5, 12], true) ? 'Yes' : 'No']);
        }
    }

    public function test_screening_scores_risk_answers_and_saves_a_result(): void
    {
        $this->makeQuestions();
        $parent = User::factory()->create();
        $child = Child::factory()->create(['parent_id' => $parent->id]);

        $this->actingAs($parent)->post('/screening', ['child_id' => $child->id])->assertRedirect();
        $record = $child->screeningRecords()->firstOrFail();

        // Questions 1-4 answered "No" (risk for 1, 3, 4) and the rest with their safe answer => score 3 (Medium)
        foreach (range(1, Question::TOTAL) as $n) {
            $safe = in_array($n, [2, 5, 12], true) ? 'No' : 'Yes';
            $answer = $n <= 4 ? 'No' : $safe;
            $this->post("/screening/{$record->id}/question/$n", ['answer' => $answer])->assertRedirect();
        }

        $result = $record->fresh()->result;
        $this->assertFalse($record->fresh()->is_draft);
        $this->assertSame(3, (int) $result->total_score);
        $this->assertSame('Medium', $result->risk_level);
        $this->get("/screening/{$record->id}/result")->assertOk();

        // Another parent cannot see it
        $this->actingAs(User::factory()->create())->get("/screening/{$record->id}/result")->assertForbidden();
    }

    public function test_screening_needs_an_answer_and_cannot_skip_ahead(): void
    {
        $this->makeQuestions();
        $parent = User::factory()->create();
        $child = Child::factory()->create(['parent_id' => $parent->id]);
        $this->actingAs($parent)->post('/screening', ['child_id' => $child->id]);
        $record = $child->screeningRecords()->firstOrFail();

        $this->post("/screening/{$record->id}/question/1", [])->assertSessionHas('error');
        $this->get("/screening/{$record->id}/question/5")->assertRedirect("/screening/{$record->id}/question/1");
    }

    public function test_child_outside_mchat_age_cannot_be_screened(): void
    {
        $parent = User::factory()->create();
        $child = Child::factory()->create(['parent_id' => $parent->id, 'date_of_birth' => now()->subYears(4)->toDateString()]);

        $this->actingAs($parent)->post('/screening', ['child_id' => $child->id])->assertSessionHas('error');
        $this->assertSame(0, $child->screeningRecords()->count());
    }

    public function test_behaviour_log_belongs_to_the_parent(): void
    {
        $parent = User::factory()->create();
        $child = Child::factory()->create(['parent_id' => $parent->id]);
        $form = ['child_id' => $child->id, 'category' => 'Communication', 'log_date' => now()->toDateString(),
                 'log_time' => '09:30', 'severity' => 'Mild', 'note' => 'Pointed at the ball.'];

        // Another parent cannot log for this child
        $this->actingAs(User::factory()->create())->post('/behaviour', $form)->assertSessionHasErrorsIn('log', 'child_id');
        $this->assertSame(0, $child->behaviourRecords()->count());

        $this->actingAs($parent)->post('/behaviour', $form)->assertRedirect('/behaviour')->assertSessionHasNoErrors();
        $log = $child->behaviourRecords()->firstOrFail();

        $this->actingAs(User::factory()->create())->delete("/behaviour/{$log->id}")->assertForbidden();
        $this->actingAs($parent)->delete("/behaviour/{$log->id}")->assertRedirect();
        $this->assertSame(0, $child->behaviourRecords()->count());
    }

    public function test_future_behaviour_date_is_rejected(): void
    {
        $parent = User::factory()->create();
        $child = Child::factory()->create(['parent_id' => $parent->id]);

        $this->actingAs($parent)->post('/behaviour', ['child_id' => $child->id, 'category' => 'Sensory',
            'log_date' => now()->addDay()->toDateString(), 'log_time' => '10:00', 'severity' => 'Mild', 'note' => 'x'])
            ->assertSessionHasErrorsIn('log', 'log_date');
    }
}
