<?php

namespace Database\Seeders;

use App\Models\Application;
use App\Models\Skill;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    /**
     * Synthetic demo data only.
     * Safe to run multiple times.
     */
    public function run(): void
    {
        DB::transaction(function () {
            // Create or reuse demo employer.
            $employer = User::firstOrCreate(
                ['email' => 'employer@example.test'],
                [
                    'name' => 'Demo Employer',
                    'role' => 'employer',
                    'password' => Hash::make('password'),
                ]
            );

            // Create or reuse demo candidate.
            $candidate = User::firstOrCreate(
                ['email' => 'candidate@example.test'],
                [
                    'name' => 'Demo Candidate',
                    'role' => 'candidate',
                    'password' => Hash::make('password'),
                ]
            );

            // Create or reuse skills.
            $skills = collect(['PHP', 'Laravel', 'SQL'])
                ->map(fn ($name) => Skill::firstOrCreate([
                    'name' => $name,
                ])->id);

            // Create or reuse candidate profile.
            $profile = $candidate->candidateProfile()->firstOrCreate(
                [],
                [
                    'headline' => 'Junior Web Developer',
                    'education' => ['BS Computer Science (sample)'],
                    'experience' => ['Sample internship'],
                ]
            );

            $profile->skills()->sync($skills);

            // Create or reuse company.
            $company = $employer->company()->firstOrCreate(
                [],
                ['name' => 'Sample Tech']
            );

            if (! $company->is_verified) {
                $company->forceFill(['is_verified' => true])->save();
            }

            // Create or reuse active opportunity.
            $job = $company->opportunities()->firstOrCreate(
                ['title' => 'Laravel Intern'],
                [
                    'description' => 'Sample role.',
                    'status' => 'active',
                ]
            );

            $job->skills()->sync($skills);

            // Create or reuse application.
            $application = Application::firstOrCreate(
                [
                    'opportunity_id' => $job->id,
                    'candidate_id' => $candidate->id,
                ],
                [
                    'cover_letter' => 'Sample cover letter.',
                ]
            );

            // Create initial history only if it does not exist.
            $application->statusHistories()->firstOrCreate(
                [
                    'to_status' => 'submitted',
                ],
                [
                    'changed_by' => $candidate->id,
                    'from_status' => null,
                ]
            );
        });
    }
}
