<?php

namespace App\Services;

use App\Models\Company;
use App\Models\User;

class CompanyService
{
    /** @param array<string, mixed> $data */
    public function create(User $user, array $data): Company
    {
        return $user->company()->create($data);
    }

    /** @param array<string, mixed> $data */
    public function update(Company $company, array $data): Company
    {
        $company->update($data);

        return $company;
    }
}
