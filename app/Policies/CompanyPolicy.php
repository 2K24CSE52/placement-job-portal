<?php

namespace App\Policies;

use App\Models\Company;
use App\Models\User;

class CompanyPolicy
{
    public function create(User $user): bool
    {
        return $user->role === 'employer' && ! $user->company()->exists();
    }

    public function view(User $user, Company $company): bool
    {
        return $this->owns($user, $company);
    }

    public function update(User $user, Company $company): bool
    {
        return $this->owns($user, $company);
    }

    public function delete(User $user, Company $company): bool
    {
        return $this->owns($user, $company);
    }

    private function owns(User $user, Company $company): bool
    {
        return $user->role === 'employer' && $company->user_id === $user->id;
    }
}
