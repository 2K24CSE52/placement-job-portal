
<?php

namespace App\Policies;

use App\Models\Application;
use App\Models\Opportunity;
use App\Models\User;

class ApplicationPolicy
{
    /**
     * Determine whether the user can view the application.
     */
    public function view(User $user, Application $application): bool
    {
        return $application->candidate_id === $user->id
            || $this->ownsJob($user, $application);
    }

    /**
     * Determine whether the user can create applications.
     */
    public function create(User $user): bool
    {
        return $user->role === 'candidate';
    }

    /**
     * Determine whether the user can update the application.
     */
    public function update(User $user, Application $application): bool
    {
        return $this->ownsJob($user, $application);
    }

    /**
     * Determine whether the user can delete the application.
     */
    public function delete(User $user, Application $application): bool
    {
        return $application->candidate_id === $user->id;
    }

    /**
     * Determine whether the employer owns the related opportunity.
     */
    private function ownsJob(User $user, Application $application): bool
    {
        return $user->role === 'employer'
            && Opportunity::query()
                ->whereKey($application->opportunity_id)
                ->whereHas(
                    'company',
                    fn ($query) => $query->where('user_id', $user->id)
                )
                ->exists();
    }
}
