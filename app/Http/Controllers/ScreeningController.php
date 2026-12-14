<?php

namespace App\Http\Controllers;

use App\Models\Question;
use App\Models\ScreeningRecord;
use App\Models\ScreeningResult;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;

/**
 * Autism screening (old screening.php, screening-test.php, screening-result.php).
 * Answers are saved one question at a time on a draft ScreeningRecord; after question 20
 * the record is finished and produces a ScreeningResult.
 */
class ScreeningController extends Controller
{
    public function index(Request $request)
    {
        $children = $request->user()->children()->orderBy('name')->get();
        $history = ScreeningResult::with('screeningRecord.child')
            ->whereHas('screeningRecord.child', fn ($q) => $q->where('parent_id', $request->user()->id))
            ->latest('screening_date')->latest('id')->get();
        $domains = Question::whereNotNull('domain')->get()->countBy('domain');

        return view('screening.index', compact('children', 'history', 'domains'));
    }

    public function start(Request $request)
    {
        $child = $request->user()->children()->find($request->input('child_id'));
        if (! $child || ! $child->isMchatEligible()) {
            return redirect()->route('screening.index')->with('error', 'Screening cannot be started for this child.');
        }
        $child->screeningRecords()->where('is_draft', true)->delete();   // an unfinished screening starts again
        $record = $child->screeningRecords()->create(['is_draft' => true]);

        return redirect()->route('screening.question', [$record, 1]);
    }

    public function question(ScreeningRecord $record, int $number)
    {
        $this->authorizeDraft($record);
        $answers = $record->load('questions')->answers();
        $max = min(count($answers) + 1, Question::TOTAL);   // never skip ahead of the first unanswered question
        if ($number < 1 || $number > $max) {
            return redirect()->route('screening.question', [$record, $max]);
        }

        return view('screening.question', [
            'record' => $record, 'child' => $record->child, 'number' => $number, 'answered' => count($answers),
            'question' => Question::where('question_number', $number)->firstOrFail(),
            'previous' => $answers[$number] ?? null,
        ]);
    }

    public function answer(Request $request, ScreeningRecord $record, int $number)
    {
        $this->authorizeDraft($record);
        if ($number > count($record->load('questions')->answers()) + 1 || $number > Question::TOTAL) {
            return redirect()->route('screening.question', [$record, 1]);
        }
        if (! in_array($request->input('answer'), ['Yes', 'No'], true)) {
            return back()->with('error', 'Please choose Yes or No.');
        }

        $question = Question::where('question_number', $number)->firstOrFail();
        $record->questions()->syncWithoutDetaching([$question->id => ['answer' => $request->input('answer')]]);

        if ($number < Question::TOTAL) {
            return redirect()->route('screening.question', [$record, $number + 1]);
        }

        // Last question: work out the score and the result
        $record->load('questions');
        abort_unless($record->questions->count() === Question::TOTAL, 422);
        $score = $record->questions->filter(fn ($q) => $q->isRisk($q->pivot->answer))->count();
        $age = $record->child->ageInMonths();
        [$level, $advice] = ScreeningResult::riskFor($score, $age);
        $record->result()->create(['screening_date' => now()->toDateString(), 'age_months' => $age,
                                   'total_score' => $score, 'risk_level' => $level, 'recommendation' => $advice]);
        $record->update(['is_draft' => false]);

        return redirect()->route('screening.result', $record);
    }

    public function result(Request $request, ScreeningRecord $record)
    {
        Gate::authorize('update', $record->child);
        abort_if($record->is_draft, 404);
        $record->load(['questions', 'result', 'child']);

        $questions = Question::orderBy('question_number')->get();
        $answers = $record->answers();
        // Domain => [counted, total]
        $domains = [];
        foreach ($questions->whereNotNull('domain') as $q) {
            $domains[$q->domain] ??= [0, 0];
            $domains[$q->domain][1]++;
            $domains[$q->domain][0] += (int) $q->isRisk($answers[$q->question_number] ?? '');
        }

        return view('screening.result', ['record' => $record, 'result' => $record->result, 'questions' => $questions,
                                         'answers' => $answers, 'domains' => $domains, 'details' => $request->boolean('details')]);
    }

    private function authorizeDraft(ScreeningRecord $record): void
    {
        Gate::authorize('update', $record->child);   // only the child's parent
        abort_unless($record->is_draft, 404);
    }
}
