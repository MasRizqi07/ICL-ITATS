<?php

namespace App\Policies;

use App\Models\Career;
use App\Models\User;

class CareerPolicy
{
    public function view(?User $user, Career $career): bool
    {
        if ($career->status === 'published') {
            return true;
        }

        return $user !== null && $user->isAdmin();
    }

    public function select(User $user, Career $career): bool
    {
        return $user->isStudent() && $career->status === 'published';
    }

    public function manage(User $user): bool
    {
        return $user->isAdmin();
    }
}
