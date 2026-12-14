<?php

namespace App\Http\Controllers;

use App\Http\Requests\ChildDetailsRequest;
use App\Models\Child;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Storage;

/** A parent's own child (old child-form.php and child-delete.php). Adding a child is the BPPOKU registration. */
class ChildController extends Controller
{
    public function edit(Child $child)
    {
        Gate::authorize('update', $child);
        $child->load(['nextOfKin', 'documents', 'details', 'parent']);

        return view('children.edit', compact('child'));
    }

    public function update(ChildDetailsRequest $request, Child $child)   // the request checked 'update'
    {
        $data = $request->validated();
        $child->update(collect($data)->only(['name', 'date_of_birth', 'gender'])->all());
        $child->details()->updateOrCreate([], collect($data)->only(['guardian_name', 'phone', 'address'])->all());

        return redirect()->route('profile.edit')->with('success', 'Child profile updated.');
    }

    public function destroy(Child $child)
    {
        Gate::authorize('delete', $child);
        Storage::disk('local')->deleteDirectory("bppoku/{$child->id}");   // their uploaded documents too
        $child->delete();

        return redirect()->to(route('profile.edit') . '#children')->with('success', 'Child profile deleted.');
    }
}
