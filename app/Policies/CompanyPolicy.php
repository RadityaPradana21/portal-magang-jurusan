<?php

namespace App\Policies;

use App\Models\Company;
use App\Models\User;

class CompanyPolicy
{
    public function viewAny(User $user): bool
    {
        return $user->role === 'admin' && $user->status === 'active';
    }

    public function manage(User $user, Company $company): bool
    {
        return $user->role === 'admin'
            && $user->status === 'active'
            && $company->verification_status === 'pending';
    }
}
