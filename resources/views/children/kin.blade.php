{{-- Next of kin for one child, on the parent's edit page. Errors use the 'kin' error bag so they don't mix with the child form. --}}
@php $editing = $child->nextOfKin->firstWhere('id', (int) request('kin')); @endphp
<section class="panel table-wrap" id="kin" aria-labelledby="kin-h">
    <div class="panel-head"><h2 id="kin-h">Next of kin</h2></div>
    @if ($child->nextOfKin->isNotEmpty())
        <table class="kid-table">
            <thead><tr><th>Name</th><th>Relationship</th><th>IC / passport</th><th>Phone</th><th>Address</th><th><span class="sr">Actions</span></th></tr></thead>
            <tbody>
            @foreach ($child->nextOfKin as $kin)
                <tr><td><strong>{{ $kin->full_name }}</strong></td><td>{{ $kin->relationship_to_child }}</td><td>{{ $kin->identification_no }}</td><td>{{ $kin->phone }}</td><td>{{ $kin->address }}</td>
                    <td><div class="row-actions">
                        <a class="btn btn-ghost btn-sm" href="{{ route('children.edit', ['child' => $child, 'kin' => $kin->id]) }}#kin-form">Edit</a>
                        <form method="POST" action="{{ route('children.kin.destroy', [$child, $kin]) }}" onsubmit="return confirm('Remove {{ $kin->full_name }}?')">
                            @csrf @method('DELETE')<button class="btn btn-danger btn-sm">Remove</button>
                        </form>
                    </div></td></tr>
            @endforeach
            </tbody>
        </table>
    @else
        <p class="muted">No next of kin added yet. The NGO handling your child's case can see who you add here.</p>
    @endif

    <h3 id="kin-form">{{ $editing ? 'Edit' : 'Add' }} next of kin</h3>
    @if ($errors->kin->any())
        @foreach ($errors->kin->all() as $error)<div class="notice notice-error">{{ $error }}</div>@endforeach
    @endif
    <form method="POST" action="{{ $editing ? route('children.kin.update', [$child, $editing]) : route('children.kin.store', $child) }}" novalidate>
        @csrf
        @if ($editing) @method('PUT') @endif
        <div class="row-2">
            <div class="field"><label for="full_name">Full name</label>
                <input id="full_name" name="full_name" maxlength="100" value="{{ old('full_name', $editing?->full_name) }}" required></div>
            <div class="field"><label for="relationship_to_child">Relationship to child</label>
                <select id="relationship_to_child" name="relationship_to_child" required><option value="">Select</option>
                    @foreach (App\Models\NextOfKin::RELATIONSHIPS as $r)
                        <option @selected(old('relationship_to_child', $editing?->relationship_to_child) === $r)>{{ $r }}</option>
                    @endforeach
                </select></div>
            <div class="field"><label for="identification_no">IC / passport number</label>
                <input id="identification_no" name="identification_no" maxlength="20" value="{{ old('identification_no', $editing?->identification_no) }}" required></div>
            <div class="field"><label for="kin_phone">Phone number</label>
                <input type="tel" id="kin_phone" name="phone" maxlength="20" placeholder="012-3456789" value="{{ old('phone', $editing?->phone) }}" required></div>
        </div>
        <div class="field"><label for="kin_address">Address</label>
            <textarea id="kin_address" name="address" rows="2" maxlength="255" required>{{ old('address', $editing?->address) }}</textarea></div>
        <div class="edit-buttons">
            @if ($editing)<a class="btn btn-ghost" href="{{ route('children.edit', $child) }}#kin">Cancel</a>@endif
            <button class="btn">Save next of kin</button>
        </div>
    </form>
</section>
