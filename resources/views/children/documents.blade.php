{{-- BPPOKU documents for one child, on the parent's edit page (Lesson 10). --}}
<section class="panel table-wrap" id="docs" aria-labelledby="docs-h">
    <div class="panel-head"><h2 id="docs-h">BPPOKU documents</h2><span class="muted">Only you and NGO admins can open these</span></div>
    @if ($child->documents->isNotEmpty())
        <table class="kid-table">
            <thead><tr><th>Document</th><th>File</th><th>Uploaded</th><th><span class="sr">Actions</span></th></tr></thead>
            <tbody>
            @foreach ($child->documents as $doc)
                <tr><td>{{ $doc->document_type }}</td>
                    <td><a href="{{ route('children.documents.download', [$child, $doc]) }}">{{ $doc->original_name }}</a></td>
                    <td>{{ $doc->created_at->format('j M Y') }}</td>
                    <td><form method="POST" action="{{ route('children.documents.destroy', [$child, $doc]) }}" onsubmit="return confirm('Remove this document?')">
                        @csrf @method('DELETE')<button class="btn btn-danger btn-sm">Remove</button></form></td></tr>
            @endforeach
            </tbody>
        </table>
    @else
        <p class="muted">No documents uploaded yet.</p>
    @endif

    <h3>Upload a document</h3>
    <form method="POST" action="{{ route('children.documents.store', $child) }}" enctype="multipart/form-data" novalidate>
        @csrf
        <div class="row-2">
            <x-select name="document_type" label="Document type" :options="App\Models\BppokuDocument::TYPES" placeholder="Select" />
            <div class="field @error('file') has-error @enderror">
                <label for="file">File (PDF, JPG or PNG, up to 5 MB)</label>
                <input type="file" id="file" name="file" accept=".pdf,.jpg,.jpeg,.png" required>
                @error('file')<p class="field-error" role="alert">{{ $message }}</p>@enderror
            </div>
        </div>
        <button class="btn">Upload</button>
    </form>
</section>
