<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreChildRequest;
use App\Models\Child;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;

/** A parent's own children. */
class ChildController extends Controller
{
    public function index(Request $request)
    {
        $children = $request->user()->children()->with(['ngo', 'screeningResults'])->latest()->get();

        return view('children.index', compact('children'));
    }

    public function create()
    {
        return view('children.create', ['child' => new Child()]);
    }

    public function store(StoreChildRequest $request)
    {
        $child = $request->user()->children()->create($request->validated());   // parent_id set by the relationship

        return redirect()->route('children.edit', $child)
            ->with('success', "{$child->name} has been added. You can add a next of kin below.");
    }

    public function edit(Child $child)
    {
        Gate::authorize('update', $child);
        $child->load(['nextOfKin', 'documents']);

        return view('children.edit', compact('child'));
    }

    public function update(StoreChildRequest $request, Child $child)
    {
        Gate::authorize('update', $child);
        $child->update($request->validated());

        return redirect()->route('children.index')->with('success', 'Child profile updated.');
    }

    public function destroy(Child $child)
    {
        Gate::authorize('delete', $child);
        $child->delete();

        return redirect()->route('children.index')->with('success', "{$child->name} and all their records were deleted.");
    }
}
