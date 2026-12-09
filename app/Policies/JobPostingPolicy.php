<?php

namespace App\Policies;

use App\Models\JobPosting;
use App\Models\User;

class JobPostingPolicy
{
    public function viewAny(User $user): bool
    {
        return $user->role === 'admin' && $user->status === 'active';
    }

    public function manage(User $user, JobPosting $job): bool
    {
        return $user->role === 'admin'
            && $user->status === 'active';
    }
}
