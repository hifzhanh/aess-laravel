{{-- Shared by create and edit. $child is a new or saved Child. --}}
<div class="row-2">
    <x-field name="name" label="Full name" :value="$child->name" placeholder="Child's full name" maxlength="100" required />
    <x-field name="mykid_no" label="MyKid number (optional)" :value="$child->mykid_no" placeholder="240315-14-1234" maxlength="14" inputmode="numeric" />
    <x-field name="date_of_birth" label="Date of birth" type="date" :value="$child->date_of_birth?->toDateString()" :max="now()->toDateString()"
             :hint="$child->exists ? null : 'Screening is for children aged 18 to 24 months.'" required />
    <x-select name="gender" label="Gender" :options="['male' => 'Male', 'female' => 'Female']" :value="$child->gender" placeholder="Select" />
</div>
