{{-- BPPOKU documents uploaded by the parent (Lesson 10). Downloads go through the policy check. --}}
<section class="panel" aria-labelledby="docs-h">
    <h2 id="docs-h">BPPOKU documents</h2>
    @forelse ($child->documents as $doc)
        <p><strong>{{ $doc->document_type }}</strong><br>
            <a href="{{ route('children.documents.download', [$child, $doc]) }}">{{ $doc->original_name }}</a>
            <span class="muted">· {{ $doc->created_at->format('j M Y') }}</span></p>
    @empty
        <p class="muted">The parent has not uploaded any documents yet.</p>
    @endforelse
</section>
