<?php

namespace App\Policies;

use App\Models\JobPosting;
use App\Models\Company;
use App\Models\User;

class JobPostingPolicy
{
    public function viewAny(User $user): bool
    {
        return $this->isActiveHr($user);
    }

    public function create(User $user): bool
    {
        return $this->isActiveHr($user)
            && Company::where('user_id', $user->id)->exists();
    }

    public function view(User $user, JobPosting $job): bool
    {
        return $this->owns($user, $job);
    }

    public function update(User $user, JobPosting $job): bool
    {
        return $this->owns($user, $job)
            && in_array($job->status, ['draft', 'rejected'], true)
            && ! $job->applications()->exists();
    }

    public function delete(User $user, JobPosting $job): bool
    {
        return $this->owns($user, $job)
            && $job->status === 'draft'
            && ! $job->applications()->exists();
    }

    public function submit(User $user, JobPosting $job): bool
    {
        return $this->owns($user, $job)
            && in_array($job->status, ['draft', 'rejected'], true)
            && $job->company->verification_status === 'verified'
            && ! $job->applications()->exists();
    }

    public function close(User $user, JobPosting $job): bool
    {
        return $this->owns($user, $job) && $job->status === 'published';
    }

    private function owns(User $user, JobPosting $job): bool
    {
        return $this->isActiveHr($user)
            && $job->company()->where('user_id', $user->id)->exists();
    }

    private function isActiveHr(User $user): bool
    {
        return $user->role === 'hr' && $user->status === 'active';
    }
}
