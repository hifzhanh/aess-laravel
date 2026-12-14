<?php

namespace App\Http\Controllers;

use App\Models\BehaviourRecord;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\Validation\Rule;

/** Behaviour Monitoring (old behaviour.php): a parent logs observations about their children. */
class BehaviourController extends Controller
{
    public const CHART_COLORS = ['Social Interaction' => '#2a7d6f', 'Communication' => '#a17bff', 'Repetitive' => '#f97316', 'Sensory' => '#f43f5e'];

    public function index(Request $request)
    {
        $user = $request->user();
        $kids = $user->children()->orderBy('name')->pluck('name', 'id');
        $logs = BehaviourRecord::with('child')
            ->whereHas('child', fn ($q) => $q->where('parent_id', $user->id))
            ->orderByDesc('observation_date')->orderByDesc('id')->get();

        $monday = now()->startOfWeek();
        $days = collect(range(0, 6))->map(fn ($i) => $monday->copy()->addDays($i)->toDateString());
        $new = $logs->filter(fn ($l) => $l->observation_date->toDateString() >= $days[0]);
        $sev = fn ($rows, $s) => $rows->where('severity', $s)->count();

        $series = [];
        foreach (self::CHART_COLORS as $cat => $col) {
            $series[$cat] = $days->map(fn ($d) => $logs->filter(fn ($l) => $l->behaviour_category === $cat && $l->observation_date->toDateString() === $d)->count())->all();
        }

        $fKid = (int) $request->query('child', 0);
        $fCat = (string) $request->query('cat', '');

        return view('behaviour.index', [
            'kids' => $kids, 'days' => $days, 'series' => $series, 'colors' => self::CHART_COLORS,
            'max' => max(4, ...array_merge(...array_values($series))),
            'byCat' => $logs->countBy('behaviour_category'),
            'shown' => $logs->filter(fn ($l) => (! $fKid || $l->child_id === $fKid) && ($fCat === '' || $l->behaviour_category === $fCat)),
            'fKid' => $fKid, 'fCat' => $fCat,
            'stats' => [
                ['Total Observations', $logs->count(), $new->count()],
                ['Severe Events', $sev($logs, 'Severe'), $sev($new, 'Severe')],
                ['Positive Behaviours', $sev($logs, 'Positive'), $sev($new, 'Positive')],
                ['Children Tracked', $logs->pluck('child_id')->unique()->count(), null],
            ],
        ]);
    }

    public function store(Request $request)
    {
        $data = $request->validateWithBag('log', [
            'child_id' => ['required', Rule::exists('children', 'id')->where('parent_id', $request->user()->id)],
            'category' => ['required', Rule::in(BehaviourRecord::CATEGORIES)],
            'log_date' => ['required', 'date', 'before_or_equal:today'],
            'log_time' => ['required', 'date_format:H:i'],
            'severity' => ['required', Rule::in(BehaviourRecord::SEVERITIES)],
            'note' => ['required', 'string', 'max:500'],
            'trigger_note' => ['nullable', 'string', 'max:150'],
            'duration' => ['nullable', 'string', 'max:30'],
            'observer' => ['nullable', 'string', 'max:100'],
        ], ['child_id.*' => 'Choose one of your children.', 'note.required' => 'Write the observation notes.',
            'log_date.before_or_equal' => 'The date cannot be in the future.']);

        $request->user()->children()->findOrFail($data['child_id'])->behaviourRecords()->create([
            'behaviour_category' => $data['category'], 'severity' => $data['severity'],
            'observation_date' => $data['log_date'], 'observation_time' => $data['log_time'],
            'notes' => $data['note'], 'what_happened_before' => $data['trigger_note'] ?? null,
            'duration' => $data['duration'] ?? null, 'observer' => $data['observer'] ?? null,
        ]);

        return redirect()->route('behaviour.index')->with('success', 'Observation saved.');
    }

    public function destroy(BehaviourRecord $record)
    {
        Gate::authorize('update', $record->child);
        $record->delete();

        return redirect()->route('behaviour.index')->with('success', 'Observation deleted.');
    }
}
