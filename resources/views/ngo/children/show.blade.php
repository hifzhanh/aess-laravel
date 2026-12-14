@extends('layouts.app')
@section('title', $child->name)
@section('content')
    <p><a href="{{ route('ngo.children.index') }}">&larr; All children</a></p>

    <div class="profile-head">
        <div>
            <h1>{{ $child->name }}</h1>
            <p class="muted">{{ $child->formatAge() }} · {{ ucfirst($child->gender) }} · Registered {{ $child->created_at->format('j M Y') }}
                <br><x-status-chips :child="$child" :labels="true" />
                @if ($child->latestResult())<x-risk-chip :result="$child->latestResult()" />@endif
            </p>
        </div>
        <div class="actions">
            @can('takeOn', $child)
                <form method="POST" action="{{ route('ngo.children.take-on', $child) }}">@csrf<button class="btn">Take on this child</button></form>
            @endcan
            @can('manage', $child)
                <form method="POST" action="{{ route('ngo.children.release', $child) }}"
                      onsubmit="return confirm('Stop managing this child? Another NGO admin can then take them on.')">
                    @csrf<button class="btn btn-ghost">Stop managing</button>
                </form>
            @endcan
        </div>
    </div>

    @if ($child->ngo_id === null)
        <div class="notice notice-info">No NGO admin manages this child yet. Take them on to update the profile and BPPOKU registration.</div>
    @elseif (auth()->user()->cannot('manage', $child))
        <div class="notice notice-info">Managed by <strong>{{ $child->ngo?->name ?? 'another NGO admin' }}</strong>@if ($child->ngo?->ngoAdmin) ({{ $child->ngo->ngoAdmin->organisation }})@endif. You can view this profile but not change it.</div>
    @endif

    <div class="split">
    <div>
        <section class="panel" aria-labelledby="prof-h">
            <div class="panel-head"><h2 id="prof-h">Child profile &amp; case</h2></div>
            @can('manage', $child)
                <form method="POST" action="{{ route('ngo.children.update', $child) }}" novalidate>
                    @csrf
                    @method('PUT')
                    <div class="row-2">
                        <x-field name="name" label="Child name" :value="$child->name" maxlength="100" required />
                        <x-field name="mykid_no" label="MyKid number" :value="$child->mykid_no" placeholder="240315-14-1234" maxlength="14" inputmode="numeric" />
                        <x-field name="date_of_birth" label="Date of birth" type="date" :value="$child->date_of_birth->toDateString()" :max="now()->toDateString()" required />
                        <x-select name="gender" label="Gender" :options="['male' => 'Male', 'female' => 'Female']" :value="$child->gender" />
                    </div>
                    <h3>Case status</h3>
                    <div class="row-2">
                        <x-select name="profile_status" label="Profile status" :options="App\Models\Child::PROFILE_STATUSES" :value="$child->profile_status" />
                        <x-select name="bppoku_status" label="BPPOKU status" :options="App\Models\Child::BPPOKU_STATUSES" :value="$child->bppoku_status" />
                        <x-field name="bppoku_ref_no" label="BPPOKU reference number" :value="$child->bppoku_ref_no" maxlength="30" hint="Needed before you mark it approved or rejected." />
                    </div>
                    <div class="field @error('update_comment') has-error @enderror">
                        <label for="update_comment">Comment to the parent <span class="muted">(optional)</span></label>
                        <textarea id="update_comment" name="update_comment" rows="3" maxlength="500" placeholder="e.g. Please bring the medical report to our centre by Friday.">{{ old('update_comment') }}</textarea>
                        <p class="hint">The parent gets a notification listing what you changed, with this comment.</p>
                        @error('update_comment')<p class="field-error" role="alert">{{ $message }}</p>@enderror
                    </div>
                    <button class="btn">Save and notify parent</button>
                </form>
            @else
                <dl class="facts">
                    <dt>MyKid number</dt><dd>{{ $child->mykid_no ?: '-' }}</dd>
                    <dt>Date of birth</dt><dd>{{ $child->date_of_birth->format('j M Y') }}</dd>
                    <dt>Profile status</dt><dd>{{ $child->profile_status }}</dd>
                    <dt>BPPOKU status</dt><dd>{{ $child->bppoku_status }}</dd>
                    <dt>BPPOKU ref. no.</dt><dd>{{ $child->bppoku_ref_no ?: '-' }}</dd>
                </dl>
            @endcan
        </section>

        <section class="panel table-wrap" id="kin" aria-labelledby="kin-h">
            <div class="panel-head"><h2 id="kin-h">Next of kin</h2><span class="muted">Added by the parent</span></div>
            @if ($child->nextOfKin->isNotEmpty())
                <table class="kid-table">
                    <thead><tr><th>Name</th><th>Relationship</th><th>IC / passport</th><th>Phone</th><th>Address</th></tr></thead>
                    <tbody>
                    @foreach ($child->nextOfKin as $kin)
                        <tr><td><strong>{{ $kin->full_name }}</strong></td><td>{{ $kin->relationship_to_child }}</td><td>{{ $kin->identification_no }}</td><td>{{ $kin->phone }}</td><td>{{ $kin->address }}</td></tr>
                    @endforeach
                    </tbody>
                </table>
            @else
                <p class="muted">The parent has not added a next of kin yet.</p>
            @endif
        </section>

        <section class="panel table-wrap" aria-labelledby="scr-h">
            <h2 id="scr-h">Screening results</h2>
            @if ($child->screeningResults->isNotEmpty())
                <table class="kid-table">
                    <thead><tr><th>Date</th><th>Age</th><th>Score</th><th>Risk level</th><th>Recommendation</th></tr></thead>
                    <tbody>
                    @foreach ($child->screeningResults->sortByDesc('screening_date') as $result)
                        <tr><td>{{ $result->screening_date->format('j M Y') }}</td><td>{{ $result->age_months }} mo</td><td>{{ $result->total_score }}/20</td>
                            <td><x-risk-chip :result="$result" /></td><td class="muted">{{ $result->recommendation }}</td></tr>
                    @endforeach
                    </tbody>
                </table>
            @else
                <p class="muted">The parent has not done a screening yet.</p>
            @endif
        </section>

        <section class="panel" aria-labelledby="beh-h">
            <h2 id="beh-h">Recent behaviour records</h2>
            @forelse ($child->behaviourRecords as $record)
                <div class="kid"><div class="kid-info"><strong>{{ $record->behaviour_category }} <span class="chip sev-{{ $record->severity }}">{{ $record->severity }}</span></strong>
                    <span class="muted">{{ $record->observation_date->format('j M Y') }}@if ($record->observation_time) · {{ \Illuminate\Support\Carbon::parse($record->observation_time)->format('g:i A') }}@endif</span>
                    <span>{{ $record->notes }}</span></div></div>
            @empty
                <p class="muted">No behaviour records yet.</p>
            @endforelse
        </section>
    </div>

    <div>
        <section class="panel" aria-labelledby="par-h">
            <h2 id="par-h">Parent</h2>
            <dl class="facts stack">
                <dt>Name</dt><dd>{{ $child->parent->name }}</dd>
                <dt>Email</dt><dd><a href="mailto:{{ $child->parent->email }}">{{ $child->parent->email }}</a></dd>
                <dt>Phone</dt><dd><a href="tel:{{ preg_replace('/[^\d+]/', '', $child->parent->phone) }}">{{ $child->parent->phone }}</a></dd>
                <dt>Address</dt><dd>{{ $child->parent->fullAddress() ?: ($child->details?->address ?: '-') }}</dd>
                @if ($child->details)<dt>Guardian on file</dt><dd>{{ $child->details->guardian_name }} · {{ $child->details->phone }}</dd>@endif
            </dl>
        </section>

        @if ($bppoku)
            <section class="panel" aria-labelledby="bp-h">
                <h2 id="bp-h">BPPOKU form from parent</h2>
                <dl class="facts stack">
                    <dt>Applicant</dt><dd>{{ $bppoku->parent_name }} ({{ $bppoku->relationship }})</dd>
                    <dt>IC number</dt><dd>{{ $bppoku->ic_number }}</dd>
                    <dt>OKU category</dt><dd>{{ $bppoku->oku_category }}</dd>
                    <dt>State</dt><dd>{{ $bppoku->state }}</dd>
                    <dt>Documents ready</dt><dd>{{ $bppoku->documents ?: 'None' }}</dd>
                    <dt>Submitted</dt><dd>{{ $bppoku->created_at->format('j M Y') }}</dd>
                </dl>
            </section>
        @endif

        @include('ngo.children.documents')

        <section class="panel" aria-labelledby="sent-h">
            <h2 id="sent-h">Updates sent to parent</h2>
            @forelse ($child->notifications as $note)
                <div class="update">
                    <strong>{{ $note->notification_title }}</strong>
                    <span class="muted">{{ $note->time_sent->format('j M Y, g:i A') }} · {{ $note->status === 'read' ? 'Read' : 'Not read yet' }}</span>
                    <span>{{ $note->notification_message }}</span>
                    @if ($note->update_comment)<q>{{ $note->update_comment }}</q>@endif
                </div>
            @empty
                <p class="muted">No updates sent yet.</p>
            @endforelse
        </section>
    </div>
    </div>
@endsection
