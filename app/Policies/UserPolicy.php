<?php

namespace App\Policies;

use App\Models\User;
use Illuminate\Auth\Access\Response;

class UserPolicy
{


    public function viewAny(User $user): bool
    {
        return in_array($user->role, ['owner', 'admin']);
    }



    public function create(User $user): response|bool
    {
         return $user->role === 'owner';
    }

    /**
     * Determine whether the user can update the model.
     */
    public function update(User $user): Response|bool
    {
        return $user->role === 'owner';
    }

    /**
     * Determine whether the user can delete the model.
     */
    public function delete(User $user): response|bool
    {
         return $user->role === 'owner';
    }

    /**
     * Determine whether the user can restore the model.
     */
    public function restore(User $user): bool
    {
        return $user->role === 'owner';
    }

    /**
     * Determine whether the user can permanently delete the model.
     */
    public function forceDelete(User $user): bool
    {
         return $user->role === 'owner';
    }


}
