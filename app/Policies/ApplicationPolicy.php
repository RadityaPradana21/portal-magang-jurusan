<?php

namespace App\Policies;

use App\Models\Application;
use App\Models\User;

class ApplicationPolicy
{
    private function owns(User $user, Application $application): bool
    {
        return $user->role === 'hr'
            && $user->status === 'active'
            && $application->job()->whereHas('company', function ($query) use ($user) {
                $query->where('user_id', $user->id);
            })->exists();
    }

    public function view(User $user, Application $application): bool
    {
        return $this->owns($user, $application);
    }

    public function updateStatus(User $user, Application $application): bool
    {
        return $this->owns($user, $application)
            && ! in_array($application->status, ['accepted', 'rejected', 'withdrawn'], true);
    }

    public function downloadCv(User $user, Application $application): bool
    {
        return $this->owns($user, $application)
            && $application->status !== 'withdrawn';
    }
}
