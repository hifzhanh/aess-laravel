<?php

namespace App\Http\Controllers\Ngo;

use App\Http\Controllers\Controller;
use App\Http\Requests\Ngo\UpdateChildRequest;
use App\Models\Child;
use App\Models\Notification;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;

class ChildController extends Controller
{
    public const SCOPES = ['mine' => 'My cases', 'unassigned' => 'Not managed yet', 'all' => 'All children'];

    public function index(Request $request)
    {
        $scope = array_key_exists($request->query('scope'), self::SCOPES) ? $request->query('scope') : 'mine';
        $me = $request->user()->id;

        $children = Child::with(['parent', 'ngo', 'screeningResults'])   // eager loading: 4 queries, not 1 per child
            ->when($scope === 'mine', fn ($q) => $q->where('ngo_id', $me))
            ->when($scope === 'unassigned', fn ($q) => $q->whereNull('ngo_id'))
            ->when($request->query('q'), fn ($q, $search) => $q->where('name', 'like', "%{$search}%"))
            ->latest()
            ->paginate(15)
            ->withQueryString();

        $counts = [
            'mine' => Child::where('ngo_id', $me)->count(),
            'unassigned' => Child::whereNull('ngo_id')->count(),
            'all' => Child::count(),
        ];

        return view('ngo.children.index', ['children' => $children, 'scope' => $scope,
                                           'scopes' => self::SCOPES, 'counts' => $counts]);
    }

    public function show(Child $child)
    {
        Gate::authorize('view', $child);
        $child->load(['parent', 'ngo.ngoAdmin', 'nextOfKin', 'behaviourRecords', 'screeningResults', 'notifications', 'documents']);

        return view('ngo.children.show', compact('child'));
    }

    public function takeOn(Request $request, Child $child)
    {
        Gate::authorize('takeOn', $child);
        // whereNull in the query: if two NGO admins click at the same moment, only one wins
        $taken = Child::whereKey($child->id)->whereNull('ngo_id')->update(['ngo_id' => $request->user()->id]);
        if (! $taken) {
            return back()->with('error', 'Another NGO admin took on this child first.');
        }
        $this->notifyParent($child, 'Case update', "{$child->name}'s profile is now managed by an NGO",
            'An NGO admin will now handle the profile and BPPOKU registration.');

        return back()->with('success', "You now manage {$child->name}. The parent has been notified.");
    }

    public function update(UpdateChildRequest $request, Child $child)   // the request already checked 'manage'
    {
        $child->fill($request->safe()->except('update_comment'));
        $changes = collect($child->getDirty())->keys()
            ->map(fn ($field) => str_replace('_', ' ', $field) . ' updated')->implode('; ');
        $comment = (string) $request->input('update_comment');

        if ($changes === '' && $comment === '') {
            return back()->with('success', 'Nothing changed.');
        }
        $child->save();
        $this->notifyParent($child, 'Profile update',
            "{$child->name}: profile {$child->profile_status}, BPPOKU {$child->bppoku_status}",
            $changes ?: 'Comment from the NGO.', $comment);

        return back()->with('success', 'Saved. The parent can see the update in their notifications.');
    }

    public function release(Request $request, Child $child)
    {
        Gate::authorize('manage', $child);
        $child->forceFill(['ngo_id' => null])->save();

        return redirect()->route('ngo.children.index')
            ->with('success', "You no longer manage {$child->name}. Another NGO admin can take them on.");
    }

    private function notifyParent(Child $child, string $type, string $title, string $message, string $comment = ''): void
    {
        Notification::create([
            'user_id' => $child->parent_id, 'child_id' => $child->id,
            'notification_type' => $type, 'notification_title' => $title,
            'notification_message' => $message . ' (by ' . auth()->user()->name . ')',
            'update_comment' => $comment ?: null,
        ]);
    }
}
