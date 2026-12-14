<?php

namespace App\Policies;

use App\Models\Child;
use App\Models\User;

/** Who may do what with a child. Laravel finds this policy by its name. */
class ChildPolicy
{
    public function view(User $user, Child $child): bool
    {
        return $child->parent_id === $user->id || $user->isNgo();   // any NGO admin may look
    }

    public function update(User $user, Child $child): bool
    {
        return $child->parent_id === $user->id;                     // parent edits own child
    }

    public function delete(User $user, Child $child): bool
    {
        return $child->parent_id === $user->id;
    }

    public function manage(User $user, Child $child): bool
    {
        return $user->isNgo() && $child->ngo_id === $user->id;      // NGO Admin 1..1 Manages Child
    }

    public function takeOn(User $user, Child $child): bool
    {
        return $user->isNgo() && $child->ngo_id === null;
    }
}
