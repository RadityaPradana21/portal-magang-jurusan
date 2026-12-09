<?php

namespace App\Policies;

use App\Models\User as Account;

class UserPolicy
{
    public function viewAny(Account $user): bool
    {
        return $user->role === 'admin' && $user->status === 'active';
    }

    public function suspend(Account $user, Account $target): bool
    {
        return $user->role === 'admin'
            && $user->status === 'active'
            && $user->id !== $target->id;
    }

    public function activate(Account $user, Account $target): bool
    {
        return $user->role === 'admin'
            && $user->status === 'active';
    }
}
