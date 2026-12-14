<?php

namespace App\Http\Controllers\Ngo;

use App\Http\Controllers\Controller;
use App\Http\Requests\Ngo\UpdateChildRequest;
use App\Models\Child;
use App\Models\Notification;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;

/**
 * NGO admin use cases (old ngo-children.php, ngo-child.php, NgoController): browse children, take on a child,
 * update the profile, case status and BPPOKU details. Every change is sent to the parent as a Notification.
 * Rule from the ERD (NGO Admin 1..1 Manages 0..* Child): only the managing admin can change a child.
 */
class ChildController extends Controller
{
    public const SCOPES = ['mine' => 'My cases', 'unassigned' => 'Not managed yet', 'all' => 'All children'];

    public function index(Request $request)
    {
        $scope = array_key_exists($request->query('scope'), self::SCOPES) ? $request->query('scope') : 'mine';
        $q = mb_substr(trim((string) $request->query('q')), 0, 60);
        $status = in_array($request->query('status'), Child::PROFILE_STATUSES, true) ? $request->query('status') : '';
        $me = $request->user()->id;

        $children = Child::with(['parent', 'ngo', 'screeningResults'])   // eager loading: 4 queries, not 1 per child
            ->when($scope === 'mine', fn ($query) => $query->where('ngo_id', $me))
            ->when($scope === 'unassigned', fn ($query) => $query->whereNull('ngo_id'))
            ->when($q !== '', fn ($query) => $query->where(fn ($w) => $w
                ->where('name', 'like', "%{$q}%")->orWhere('mykid_no', 'like', "%{$q}%")->orWhere('bppoku_ref_no', 'like', "%{$q}%")
                ->orWhereHas('parent', fn ($p) => $p->where('name', 'like', "%{$q}%"))))
            ->when($status !== '', fn ($query) => $query->where('profile_status', $status))
            ->latest()
            ->paginate(15)
            ->withQueryString();

        $counts = ['mine' => Child::where('ngo_id', $me)->count(), 'unassigned' => Child::whereNull('ngo_id')->count(), 'all' => Child::count()];

        return view('ngo.children.index', ['children' => $children, 'scope' => $scope, 'scopes' => self::SCOPES,
                                           'counts' => $counts, 'q' => $q, 'status' => $status]);
    }

    public function show(Child $child)
    {
        Gate::authorize('view', $child);
        $child->load(['parent', 'ngo.ngoAdmin', 'nextOfKin', 'screeningResults', 'documents', 'details',
                      'behaviourRecords' => fn ($q) => $q->orderByDesc('observation_date')->orderByDesc('id')->limit(8),
                      'notifications' => fn ($q) => $q->latest('time_sent')->limit(50),
                      'bppokuRegistrations' => fn ($q) => $q->latest('id')]);

        return view('ngo.children.show', ['child' => $child, 'bppoku' => $child->bppokuRegistrations->first()]);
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
            "This NGO admin will now handle {$child->name}'s profile and BPPOKU registration.");

        return back()->with('success', "You now manage {$child->name}. The parent has been notified.");
    }

    public function update(UpdateChildRequest $request, Child $child)   // the request already checked 'manage'
    {
        $before = $child->replicate();
        $child->fill($request->safe()->except('update_comment'));
        $comment = trim((string) $request->input('update_comment'));

        $labels = ['name' => 'Name', 'date_of_birth' => 'Date of birth', 'gender' => 'Gender', 'mykid_no' => 'MyKid number',
                   'profile_status' => 'Profile status', 'bppoku_ref_no' => 'BPPOKU reference number', 'bppoku_status' => 'BPPOKU status'];
        $changes = [];
        foreach (array_keys($child->getDirty()) as $field) {
            $changes[] = in_array($field, ['profile_status', 'bppoku_status'], true)
                ? "{$labels[$field]}: {$before->$field} → {$child->$field}" : "{$labels[$field]} updated";
        }
        if (! $changes && $comment === '') {
            return back()->with('success', 'Nothing changed.');
        }
        $child->save();

        $bppokuChanged = $before->bppoku_status !== $child->bppoku_status;
        $title = $bppokuChanged ? "BPPOKU status: {$child->bppoku_status}"
            : ($before->profile_status !== $child->profile_status ? "Profile status: {$child->profile_status}" : 'Child profile updated');
        $this->notifyParent($child, $bppokuChanged ? 'BPPOKU' : 'Profile update', "{$child->name}: {$title}",
            $changes ? implode('; ', $changes) . '.' : 'Comment from the NGO.', $comment);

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
        $ngo = auth()->user();
        Notification::create([
            'user_id' => $child->parent_id, 'child_id' => $child->id,
            'notification_type' => $type, 'notification_title' => mb_substr($title, 0, 120),
            'notification_message' => mb_substr($message . ' (by ' . $ngo->name . ($ngo->ngoAdmin ? ', ' . $ngo->ngoAdmin->organisation : '') . ')', 0, 500),
            'update_comment' => $comment !== '' ? $comment : null,
        ]);
    }
}
