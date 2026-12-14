<?php

namespace App\Http\Controllers;

use App\Models\Question;
use App\Models\ScreeningResult;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;

/**
 * Reporting & Analysis (old report.php). Parents see their own children's screenings;
 * NGO admins see anonymous totals across all families (no names).
 */
class ReportController extends Controller
{
    public const RANGES = [1 => '1M', 3 => '3M', 6 => '6M', 12 => '1Y'];

    public function index(Request $request)
    {
        $user = $request->user();
        $parent = $user->isParent();
        $range = array_key_exists((int) $request->query('range'), self::RANGES) ? (int) $request->query('range') : 6;

        // month key => [label, screenings, positive, follow-up (score 3-7)]
        $months = [];
        for ($i = $range - 1; $i >= 0; $i--) {
            $m = now()->startOfMonth()->subMonths($i);
            $months[$m->format('Y-m')] = [$m->format('M'), 0, 0, 0];
        }

        $rows = ScreeningResult::with(['screeningRecord.questions', 'screeningRecord.child'])
            ->when($parent, fn ($q) => $q->whereHas('screeningRecord.child', fn ($c) => $c->where('parent_id', $user->id)))
            ->where('screening_date', '>=', array_key_first($months) . '-01')
            ->latest('screening_date')->latest('id')->get();

        $risk = ['High Risk' => 0, 'Medium Risk' => 0, 'Low Risk' => 0];
        $ages = ['18-20m' => [0, 0], '21-22m' => [0, 0], '23-24m' => [0, 0]];
        foreach ($rows as $r) {
            $m = $r->screening_date->format('Y-m');
            if (! isset($months[$m])) { continue; }
            $months[$m][1]++;
            $months[$m][2] += (int) $r->isPositive();
            $months[$m][3] += (int) ($r->total_score >= 3 && $r->total_score <= 7);
            $risk[$r->label()]++;
            $a = $r->age_months;
            if ($a < 18 || $a > 24) { continue; }   // the chart covers 18-24 months only
            $g = $a <= 20 ? '18-20m' : ($a <= 22 ? '21-22m' : '23-24m');
            $ages[$g][0]++;
            $ages[$g][1] += (int) $r->isPositive();
        }

        // Share of screenings with at least one counted answer in each domain
        $total = $rows->count();
        $domainRates = [];
        foreach (Question::whereNotNull('domain')->get()->groupBy('domain') as $domain => $qs) {
            $ids = $qs->pluck('risk_answer', 'id');
            $failed = $rows->filter(fn ($r) => $r->screeningRecord->questions->contains(fn ($q) => ($ids[$q->id] ?? null) === $q->pivot->answer))->count();
            $domainRates[$domain] = $total ? (int) round($failed / $total * 100) : 0;
        }

        $positive = $risk['High Risk'] + $risk['Medium Risk'];
        $filter = $parent ? (string) $request->query('risk', '') : '';

        return view('report.index', [
            'parent' => $parent, 'range' => $range, 'ranges' => self::RANGES, 'months' => $months, 'rows' => $rows,
            'risk' => $risk, 'ages' => $ages, 'domainRates' => $domainRates, 'filter' => $filter,
            'stats' => [
                ['Total Screened', $total, 'Selected period'],
                ['Positive Screens', $positive, ($total ? round($positive / $total * 100, 1) : 0) . '% rate'],
                ['Confirmed ASD', '-', 'No diagnosis recorded'],
                ['Avg. Age at Screen', $total ? round($rows->avg('age_months'), 1) . 'm' : '-', 'Months'],
            ],
        ]);
    }

    /** One screening as a CSV file (parents only, own children). */
    public function download(ScreeningResult $result)
    {
        $child = $result->screeningRecord->child;
        Gate::authorize('update', $child);
        $name = preg_match('/^[=+\-@]/', $child->name) ? "'" . $child->name : $child->name;   // no spreadsheet formulas

        return response()->streamDownload(function () use ($result, $name) {
            $out = fopen('php://output', 'w');
            fputcsv($out, ['Child', 'Date', 'Age (months)', 'Score', 'Risk', 'Note'], ',', '"', '');
            fputcsv($out, [$name, $result->screening_date->toDateString(), $result->age_months, $result->total_score,
                           $result->label(), 'Demo questions: testing only'], ',', '"', '');
            fclose($out);
        }, "screening-{$result->id}.csv", ['Content-Type' => 'text/csv; charset=utf-8']);
    }
}
