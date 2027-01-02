<?php

namespace App\Services;

use App\Models\Company;
use App\Models\Opportunity;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\DB;

class OpportunityService
{
    public function __construct(private SkillService $skills) {}

    /** @param array<string, mixed> $data */
    public function create(Company $company, array $data): Opportunity
    {
        return $this->save($company->opportunities()->make(), $data);
    }

    /** @param array<string, mixed> $data */
    public function update(Opportunity $opportunity, array $data): Opportunity
    {
        return $this->save($opportunity, $data);
    }

    /** @param array<string, mixed> $data */
    private function save(Opportunity $opportunity, array $data): Opportunity
    {
        return DB::transaction(function () use ($opportunity, $data) {
            $opportunity->fill(Arr::except($data, 'skills'))->save();

            if (array_key_exists('skills', $data)) {
                $opportunity->skills()->sync($this->skills->ids($data['skills']));
            }

            return $opportunity->load('skills');
        });
    }
}
