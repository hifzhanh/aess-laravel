<?php

namespace Tests\Feature;

use App\Models\Child;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class NgoChildTest extends TestCase
{
    use RefreshDatabase;

    public function test_parent_cannot_open_ngo_pages(): void
    {
        $parent = User::factory()->create();
        $this->actingAs($parent)->get('/ngo/children')->assertForbidden();
    }

    public function test_only_the_managing_ngo_can_update_a_child(): void
    {
        $mine = User::factory()->create(['role' => 'ngo']);
        $other = User::factory()->create(['role' => 'ngo']);
        $child = Child::factory()->create();
        $child->forceFill(['ngo_id' => $mine->id])->save();   // ngo_id is not fillable on purpose
        $form = ['name' => 'Changed', 'date_of_birth' => $child->date_of_birth->toDateString(), 'gender' => $child->gender,
                 'profile_status' => 'Active', 'bppoku_status' => 'Submitted'];

        $this->actingAs($other)->put("/ngo/children/{$child->id}", $form)->assertForbidden();
        $this->assertSame($child->name, $child->fresh()->name);

        $this->actingAs($mine)->put("/ngo/children/{$child->id}", $form)->assertRedirect();
        $this->assertSame('Changed', $child->fresh()->name);
        $this->assertDatabaseHas('notifications', ['user_id' => $child->parent_id, 'child_id' => $child->id]);
    }

    public function test_approved_without_reference_number_is_rejected(): void
    {
        $ngo = User::factory()->create(['role' => 'ngo']);
        $child = Child::factory()->create();
        $child->forceFill(['ngo_id' => $ngo->id])->save();

        $this->actingAs($ngo)->put("/ngo/children/{$child->id}", [
            'name' => $child->name, 'date_of_birth' => $child->date_of_birth->toDateString(), 'gender' => $child->gender,
            'profile_status' => 'Active', 'bppoku_status' => 'Approved', 'bppoku_ref_no' => '',
        ])->assertSessionHasErrors('bppoku_ref_no');

        $this->assertSame('Not Submitted', $child->fresh()->bppoku_status);
    }
}
