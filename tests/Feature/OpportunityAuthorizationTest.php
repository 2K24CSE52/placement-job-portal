<?php

namespace Tests\Feature;

use App\Models\Opportunity;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class OpportunityAuthorizationTest extends TestCase
{
    use RefreshDatabase;

    private function employerWithJob(): array
    {
        $user = User::factory()->create(['role' => 'employer']);
        $company = $user->company()->create(['name' => 'Test Co']);
        $job = $company->opportunities()->create(['title' => 'Original', 'description' => 'Test', 'status' => 'active']);

        return [$user, $job];
    }

    public function test_employer_cannot_update_or_delete_another_employers_opportunity(): void
    {
        [$employerA] = $this->employerWithJob();
        [, $jobB] = $this->employerWithJob();

        $this->actingAs($employerA)->putJson("/opportunities/{$jobB->id}", ['title' => 'Hacked'])->assertForbidden();
        $this->actingAs($employerA)->deleteJson("/opportunities/{$jobB->id}")->assertForbidden();

        $this->assertSame('Original', Opportunity::findOrFail($jobB->id)->title);
    }

    public function test_owner_can_update_and_delete_own_opportunity(): void
    {
        [$owner, $job] = $this->employerWithJob();

        $this->actingAs($owner)->putJson("/opportunities/{$job->id}", ['title' => 'Updated'])->assertOk();
        $this->actingAs($owner)->deleteJson("/opportunities/{$job->id}")->assertNoContent();
    }
}
