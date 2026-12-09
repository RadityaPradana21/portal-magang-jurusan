<?php

namespace App\Policies;

use App\Models\Cv;
use App\Models\User;

class CvPolicy
{
    public function view(User $user, Cv $cv): bool
    {
        return $user->role === 'mahasiswa' && $cv->user_id === $user->id;
    }
}
