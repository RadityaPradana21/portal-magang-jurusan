<?php

namespace App\Policies;

use App\Models\Application;
use App\Models\User;

class ApplicationPolicy
{
    public function view(User $user, Application $application): bool
    {
        return $user->role === 'mahasiswa'
            && $application->user_id === $user->id;
    }

    public function withdraw(User $user, Application $application): bool
    {
        return $this->view($user, $application)
            && ! in_array($application->status, ['accepted', 'rejected', 'withdrawn'], true);
    }

    public function viewForHr(User $user, Application $application): bool
    {
        return $user->role === 'hr'
            && $user->status === 'active'
            && $application->user_id !== null
            && $application->job()
                ->whereHas('company', fn ($query) => $query->where('user_id', $user->id))
                ->exists();
    }

    public function updateStatusForHr(User $user, Application $application): bool
    {
        return $this->viewForHr($user, $application)
            && in_array($application->status, ['submitted', 'reviewed', 'shortlisted', 'interview'], true);
    }

    public function downloadCvForHr(User $user, Application $application): bool
    {
        return $this->viewForHr($user, $application)
            && $application->cv !== null
            && $application->cv->user_id === $application->user_id
            && $application->cv->scan_status === 'clean'
            && $application->cv->deleted_at === null
            && $application->status !== 'withdrawn';
    }
}
