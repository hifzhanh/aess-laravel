{{-- Next of kin for one child, in a pop-up like the old child-form.php. Errors use the 'kin' error bag. --}}
@php
    $editing = $child->nextOfKin->firstWhere('id', (int) (request('kin') ?: old('kin_id')));
    $open = $editing || request('kin') === 'new' || $errors->kin->any();
@endphp
<section class="panel table-wrap" id="kin" aria-labelledby="kin-h">
    <div class="panel-head"><h2 id="kin-h">Next of kin</h2>
        <a class="btn btn-sm" href="{{ route('children.edit', ['child' => $child, 'kin' => 'new']) }}#kin">+ Add next of kin</a></div>
    @if ($child->nextOfKin->isNotEmpty())
        <table class="kid-table">
            <thead><tr><th>Name</th><th>Relationship</th><th>IC / passport</th><th>Phone</th><th>Address</th><th><span class="sr">Actions</span></th></tr></thead>
            <tbody>
            @foreach ($child->nextOfKin as $kin)
                <tr><td><strong>{{ $kin->full_name }}</strong></td><td>{{ $kin->relationship_to_child }}</td><td>{{ $kin->identification_no }}</td><td>{{ $kin->phone }}</td><td>{{ $kin->address }}</td>
                    <td><div class="row-actions">
                        <a class="btn btn-ghost btn-sm" href="{{ route('children.edit', ['child' => $child, 'kin' => $kin->id]) }}#kin">Edit</a>
                        <form method="POST" action="{{ route('children.kin.destroy', [$child, $kin]) }}" onsubmit="return confirm('Remove {{ addslashes($kin->full_name) }}?')">
                            @csrf @method('DELETE')<button class="btn btn-danger btn-sm">Remove</button>
                        </form>
                    </div></td></tr>
            @endforeach
            </tbody>
        </table>
    @else
        <p class="muted">No next of kin added yet. The NGO handling your child's case can see who you add here.</p>
    @endif
</section>

<dialog class="pop wide" id="kin-box" aria-labelledby="kin-box-h">
    <div class="pop-head"><h2 id="kin-box-h">{{ $editing ? 'Edit' : 'Add' }} next of kin</h2><a class="pop-x" href="{{ route('children.edit', $child) }}#kin" aria-label="Close">&times;</a></div>
    <form method="POST" action="{{ $editing ? route('children.kin.update', [$child, $editing]) : route('children.kin.store', $child) }}" novalidate>
        @csrf
        @if ($editing) @method('PUT')<input type="hidden" name="kin_id" value="{{ $editing->id }}"> @endif
        @foreach ($errors->kin->all() as $error)<div class="notice notice-error">{{ $error }}</div>@endforeach
        <label>Full name<input name="kin_name" maxlength="100" value="{{ old('kin_name', $editing?->full_name) }}" required></label>
        <div class="two">
            <label>Relationship to child<select name="kin_relationship" required><option value="">Select</option>
                @foreach (App\Models\NextOfKin::RELATIONSHIPS as $r)
                    <option @selected(old('kin_relationship', $editing?->relationship_to_child) === $r)>{{ $r }}</option>
                @endforeach</select></label>
            <label>IC / passport number<input name="kin_ic" maxlength="20" value="{{ old('kin_ic', $editing?->identification_no) }}" required></label>
        </div>
        <label>Phone number<input type="tel" name="kin_phone" maxlength="20" placeholder="012-3456789" value="{{ old('kin_phone', $editing?->phone) }}" required></label>
        <label>Address<textarea name="kin_address" rows="2" maxlength="255" required>{{ old('kin_address', $editing?->address) }}</textarea></label>
        <div class="edit-buttons"><a class="btn btn-ghost" href="{{ route('children.edit', $child) }}#kin">Cancel</a><button class="btn">Save</button></div>
    </form>
</dialog>
@if ($open)<script>document.getElementById('kin-box').showModal();</script>@endif
