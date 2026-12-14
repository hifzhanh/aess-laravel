<?php

namespace App\Http\Controllers;

use App\Models\Child;
use App\Models\ScreeningResult;
use App\Services\ParentNotices;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index(Request $request)
    {
        $user = $request->user();
        $greeting = now()->hour < 12 ? 'morning' : (now()->hour < 18 ? 'afternoon' : 'evening');

        return $user->isNgo()
            ? view('dashboard.ngo', $this->ngo($user) + compact('user', 'greeting'))
            : view('dashboard.parent', $this->parent($user) + compact('user', 'greeting'));
    }

    private function parent($user): array
    {
        $kids = $user->children()->with('screeningResults')->get();
        $results = ScreeningResult::with('screeningRecord.child')
            ->whereHas('screeningRecord.child', fn ($q) => $q->where('parent_id', $user->id))
            ->latest('screening_date')->latest('id')->get();
        $latest = $kids->map->latestResult()->filter();

        // Last 6 months: [total, positive]
        $months = [];
        for ($i = 5; $i >= 0; $i--) {
            $month = now()->startOfMonth()->subMonths($i);
            $in = $results->filter(fn ($r) => $r->screening_date->format('Y-m') === $month->format('Y-m'));
            $months[$month->format('M')] = [$in->count(), $in->filter->isPositive()->count()];
        }

        return [
            'cards' => [
                ['👥', 'Children Registered', $kids->count(), 'In your family'],
                ['📋', 'Screenings Done', $results->filter(fn ($r) => $r->screening_date->isSameMonth(now()))->count(), 'This month'],
                ['⚠️', 'High-Risk Cases', $latest->filter(fn ($r) => $r->total_score >= 8)->count(), 'Needs attention'],
                ['📈', 'Follow-ups Due', $latest->filter->isPositive()->count(), 'Latest results'],
            ],
            'months' => $months,
            'due' => ParentNotices::due($user),
            'recent' => $results->take(5),
        ];
    }

    private function ngo($user): array
    {
        $mine = $user->managedChildren()->with('screeningResults')->latest()->get();
        $attention = $mine->filter(fn ($c) => $c->profile_status === 'Pending'
            || in_array($c->bppoku_status, ['Submitted', 'Under Review'], true)
            || $c->latestResult()?->isPositive());

        return [
            'cards' => [
                ['👥', 'My cases', $mine->count(), 'Children you manage', route('ngo.children.index', ['scope' => 'mine'])],
                ['🆕', 'Not managed yet', Child::whereNull('ngo_id')->count(), 'Waiting for an NGO', route('ngo.children.index', ['scope' => 'unassigned'])],
                ['📄', 'BPPOKU in progress', $mine->whereIn('bppoku_status', ['Submitted', 'Under Review'])->count(), 'Submitted or under review', route('ngo.children.index', ['scope' => 'mine'])],
                ['⚠️', 'High risk', $mine->filter(fn ($c) => $c->latestResult()?->total_score >= 8)->count(), 'In your cases, latest screening', route('ngo.children.index', ['scope' => 'mine'])],
            ],
            'mine' => $mine,
            'attention' => $attention->take(6),
            'newRows' => Child::whereNull('ngo_id')->latest()->take(5)->get(),
        ];
    }
}
