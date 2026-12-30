<?php

namespace Database\Seeders;

use App\Models\Application;
use App\Models\Skill;
use App\Models\User;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /** Synthetic demo data only. */
    public function run(): void
    {
        $employer = User::factory()->create(['name' => 'Demo Employer', 'email' => 'employer@example.test', 'role' => 'employer']);
        $candidate = User::factory()->create(['name' => 'Demo Candidate', 'email' => 'candidate@example.test', 'role' => 'candidate']);

        $skills = collect(['PHP', 'Laravel', 'SQL'])->map(fn ($name) => Skill::create(['name' => $name])->id);

        $profile = $candidate->candidateProfile()->create([
            'headline' => 'Junior Web Developer',
            'education' => ['BS Computer Science (sample)'],
            'experience' => ['Sample internship'],
        ]);
        $profile->skills()->sync($skills);

        $company = $employer->company()->create(['name' => 'Sample Tech']);
        $company->forceFill(['is_verified' => true])->save();

        $job = $company->opportunities()->create(['title' => 'Laravel Intern', 'description' => 'Sample role.', 'status' => 'active']);
        $job->skills()->sync($skills);

        $application = new Application(['cover_letter' => 'Sample cover letter.']);
        $application->forceFill(['opportunity_id' => $job->id, 'candidate_id' => $candidate->id])->save();

        $history = $application->statusHistories()->make(['to_status' => 'submitted']);
        $history->forceFill(['changed_by' => $candidate->id])->save();
    }
}
