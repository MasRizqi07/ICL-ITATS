<?php

namespace App\Policies;

use App\Models\Evidence;
use App\Models\User;

class EvidencePolicy
{
    public function view(User $user, Evidence $evidence): bool
    {
        return $user->isAdmin() || $user->isReviewer() || $evidence->user_id === $user->id;
    }

    public function update(User $user, Evidence $evidence): bool
    {
        return $user->isStudent()
            && $evidence->user_id === $user->id
            && in_array($evidence->validation_status, ['draft', 'pending', 'needs_revision'], true);
    }

    public function delete(User $user, Evidence $evidence): bool
    {
        return $user->isStudent()
            && $evidence->user_id === $user->id
            && $evidence->validation_status !== 'verified';
    }

    public function review(User $user, Evidence $evidence): bool
    {
        return $user->isReviewer() && $evidence->user_id !== $user->id;
    }
}
