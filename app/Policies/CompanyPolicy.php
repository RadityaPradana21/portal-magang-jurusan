<?php

namespace App\Policies;

use App\Models\Company;
use App\Models\User;

class CompanyPolicy
{
    public function create(User $user): bool
    {
        return $user->role === 'hr'
            && $user->status === 'active'
            && ! Company::where('user_id', $user->id)->exists();
    }

    public function view(User $user, Company $company): bool
    {
        return $user->role === 'hr'
            && $user->status === 'active'
            && $company->user_id === $user->id;
    }

    public function update(User $user, Company $company): bool
    {
        return $this->view($user, $company);
    }
}
