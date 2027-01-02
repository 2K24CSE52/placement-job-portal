<?php

namespace App\Services;

use App\Models\CandidateProfile;
use App\Models\User;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\DB;

class CandidateProfileService
{
    public function __construct(private SkillService $skills) {}

    /** @param array<string, mixed> $data */
    public function save(User $user, array $data): CandidateProfile
    {
        return DB::transaction(function () use ($user, $data) {
            $profile = $user->candidateProfile()->firstOrCreate([]);
            $profile->update(Arr::except($data, 'skills'));

            if (array_key_exists('skills', $data)) {
                $profile->skills()->sync($this->skills->ids($data['skills']));
            }

            return $profile->load('skills');
        });
    }
}
