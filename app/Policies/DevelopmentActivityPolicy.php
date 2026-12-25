<?php

namespace App\Policies;

use App\Models\DevelopmentActivity;
use App\Models\User;

class DevelopmentActivityPolicy
{
    public function update(User $user, DevelopmentActivity $activity): bool
    {
        return $user->isStudent() && $activity->plan?->user_id === $user->id;
    }

    public function delete(User $user, DevelopmentActivity $activity): bool
    {
        return $user->isStudent() && $activity->plan?->user_id === $user->id;
    }
}
