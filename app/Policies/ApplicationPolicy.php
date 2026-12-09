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
}
