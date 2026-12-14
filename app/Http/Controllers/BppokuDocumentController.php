<?php

namespace App\Http\Controllers;

use App\Models\BppokuDocument;
use App\Models\Child;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;

/**
 * BPPOKU documents (IC copies, medical reports...). They are stored on the PRIVATE 'local' disk
 * (storage/app/private), so they never have a public link: the browser only gets them through download().
 */
class BppokuDocumentController extends Controller
{
    public function store(Request $request, Child $child)
    {
        Gate::authorize('update', $child);   // only the child's parent uploads
        $request->validate([
            'document_type' => ['required', Rule::in(BppokuDocument::TYPES)],
            'file' => ['required', 'file', 'mimes:pdf,jpg,jpeg,png', 'max:5120'],   // 5 MB
        ], ['file.max' => 'The file must be 5 MB or smaller.', 'file.mimes' => 'Upload a PDF, JPG or PNG file.']);

        $path = $request->file('file')->store("bppoku/{$child->id}", 'local');   // private, NOT public
        $child->documents()->create([
            'document_type' => $request->document_type,
            'path' => $path,
            'original_name' => $request->file('file')->getClientOriginalName(),
        ]);

        return redirect()->to(route('children.edit', $child) . '#docs')->with('success', 'Document uploaded.');
    }

    public function download(Child $child, BppokuDocument $document)
    {
        Gate::authorize('view', $child);   // the parent, or an NGO admin
        abort_unless($document->child_id === $child->id, 404);

        return Storage::disk('local')->download($document->path, $document->original_name);
    }

    public function destroy(Child $child, BppokuDocument $document)
    {
        Gate::authorize('update', $child);
        abort_unless($document->child_id === $child->id, 404);
        Storage::disk('local')->delete($document->path);
        $document->delete();

        return redirect()->to(route('children.edit', $child) . '#docs')->with('success', 'Document removed.');
    }
}
