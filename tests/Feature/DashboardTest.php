<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Inertia\Testing\AssertableInertia as Assert;
use Tests\TestCase;

class DashboardTest extends TestCase
{
    use RefreshDatabase;

    public function test_guests_are_redirected_to_the_login_page()
    {
        $response = $this->get(route('dashboard'));

        $response->assertRedirect(route('login'));
    }

    public function test_authenticated_users_can_visit_the_dashboard()
    {
        $user = User::factory()->create();

        $response = $this->actingAs($user)->get(route('dashboard'));

        $response->assertOk();
    }

    public function test_candidate_receives_candidate_dashboard_data()
    {
        $user = User::factory()->create([
            'role' => 'candidate',
        ]);

        $response = $this->actingAs($user)->get(route('dashboard'));

        $response->assertInertia(fn (Assert $page) => $page
            ->component('Dashboards/Candidate')
            ->where('profileCompleteness', 0)
            ->where('applicationCounts.submitted', 0)
            ->where('applicationCounts.shortlisted', 0)
            ->where('applicationCounts.hired', 0)
            ->where('applicationCounts.rejected', 0)
            ->where('activeApplications', 0)
            ->has('recentApplications')
        );
    }

    public function test_employer_receives_employer_dashboard_data()
    {
        $user = User::factory()->create([
            'role' => 'employer',
        ]);

        $response = $this->actingAs($user)->get(route('dashboard'));

        $response->assertInertia(fn (Assert $page) => $page
            ->component('Dashboards/Employer')
            ->where('jobCounts.published', 0)
            ->where('jobCounts.pending', 0)
            ->where('jobCounts.closed', 0)
            ->where('applicantCounts.total', 0)
            ->where('applicantCounts.submitted', 0)
            ->where('applicantCounts.shortlisted', 0)
            ->where('applicantCounts.hired', 0)
            ->where('applicantCounts.rejected', 0)
            ->where('hasCompany', false)
        );
    }
}
