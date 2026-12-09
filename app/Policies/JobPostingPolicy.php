<?php

namespace App\Policies;

use App\Models\JobPosting;
use App\Models\User;

class JobPostingPolicy
{
    private function owns(User $user, JobPosting $job): bool
    {
        return $user->role === 'hr'
            && $user->status === 'active'
            && $job->company()->where('user_id', $user->id)->exists();
    }

    public function view(User $user, JobPosting $job): bool
    {
        return $this->owns($user, $job);
    }

    public function update(User $user, JobPosting $job): bool
    {
        return $this->owns($user, $job)
            && $job->applications()->doesntExist();
    }

    public function delete(User $user, JobPosting $job): bool
    {
        return $this->owns($user, $job)
            && $job->applications()->doesntExist()
            && $job->status === 'draft';
    }

    public function submit(User $user, JobPosting $job): bool
    {
        return $this->owns($user, $job)
            && $job->applications()->doesntExist()
            && in_array($job->status, ['draft', 'rejected'], true);
    }

    public function close(User $user, JobPosting $job): bool
    {
        return $this->owns($user, $job)
            && $job->status !== 'closed';
    }
}
