<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Inertia\Inertia;
use Inertia\Response;

class DashboardController extends Controller
{
    public function index(Request $request): Response
    {
        $user = $request->user();

        // Candidate Dashboard
        if ($user->role === 'candidate') {
            $profile = $user->candidateProfile()
                ->with('skills')
                ->first();

            $completedSections = collect([
                filled($profile?->headline),
                filled($profile?->bio),
                ! empty($profile?->education),
                ! empty($profile?->experience),
                ($profile?->skills->isNotEmpty() ?? false),
            ])->filter()->count();

            $statusCounts = $user->applications()
                ->select('status', DB::raw('COUNT(*) as total'))
                ->groupBy('status')
                ->pluck('total', 'status');

            $applications = $user->applications()
                ->with([
                    'opportunity:id,title',
                    'statusHistories' => fn ($query) =>
                        $query->latest()->limit(5),
                ])
                ->latest()
                ->limit(5)
                ->get();

            return Inertia::render('Dashboards/Candidate', [
                'profileCompleteness' => $completedSections * 20,

                'applicationCounts' => [
                    'submitted' => (int) ($statusCounts['submitted'] ?? 0),
                    'shortlisted' => (int) ($statusCounts['shortlisted'] ?? 0),
                    'hired' => (int) ($statusCounts['hired'] ?? 0),
                    'rejected' => (int) ($statusCounts['rejected'] ?? 0),
                ],

                'activeApplications' =>
                    (int) ($statusCounts['submitted'] ?? 0)
                    + (int) ($statusCounts['shortlisted'] ?? 0),

                'recentApplications' => $applications,
            ]);
        }

        // Employer Dashboard
        if ($user->role === 'employer') {
            $company = $user->company;

            $jobCounts = $company
                ? $company->opportunities()
                    ->select('status', DB::raw('COUNT(*) as total'))
                    ->groupBy('status')
                    ->pluck('total', 'status')
                : collect();

            $totalApplicants = 0;
            $applicationCounts = collect();

            if ($company) {
                $applicationsQuery = DB::table('applications')
                    ->join(
                        'opportunities',
                        'applications.opportunity_id',
                        '=',
                        'opportunities.id'
                    )
                    ->where('opportunities.company_id', $company->id);

                // Count unique candidates across all company jobs.
                $totalApplicants = (clone $applicationsQuery)
                    ->distinct()
                    ->count('applications.candidate_id');

                // Count applications by their current status.
                $applicationCounts = $applicationsQuery
                    ->select(
                        'applications.status',
                        DB::raw('COUNT(*) as total')
                    )
                    ->groupBy('applications.status')
                    ->pluck('total', 'status');
            }

            return Inertia::render('Dashboards/Employer', [
                'jobCounts' => [
                    'published' => (int) ($jobCounts['active'] ?? 0),
                    'pending' => (int) ($jobCounts['draft'] ?? 0),
                    'closed' => (int) ($jobCounts['closed'] ?? 0),
                ],

                'applicantCounts' => [
                    'total' => $totalApplicants,
                    'submitted' => (int) ($applicationCounts['submitted'] ?? 0),
                    'shortlisted' => (int) ($applicationCounts['shortlisted'] ?? 0),
                    'hired' => (int) ($applicationCounts['hired'] ?? 0),
                    'rejected' => (int) ($applicationCounts['rejected'] ?? 0),
                ],

                'hasCompany' => (bool) $company,
            ]);
        }

        abort(403, 'Unsupported account role.');
    }
}
