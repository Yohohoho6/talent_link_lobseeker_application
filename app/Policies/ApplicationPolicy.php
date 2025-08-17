<?php

namespace App\Policies;

use App\Models\Application;
use App\Models\User;
use App\Models\Company;
use Illuminate\Auth\Access\Response;

class ApplicationPolicy
{
    /**
     * Determine whether the user can view any models.
     */
    public function viewAny($user): bool
    {
        return false;
    }

    

    /**
     * Determine whether the user can view the model.
     */
    public function view($user, Application $application): bool
    {
        if ($user instanceof User) {
            return $user->id === $application->user_id;
        }

        if ($user instanceof Company) {
            return $user->id === $application->jobPost->company_id;
        }

        return false;
    }

    /**
     * Determine whether the company can update the application status.
     */
    public function update($user, Application $application): bool
    {
        return $user instanceof Company &&
            $user->id === $application->jobPost->company_id;
    }

    /**
     * Determine whether the user can create models.
     */
    public function create(User $user): bool
    {
        return false;
    }

    /**
     * Determine whether the user can delete the model.
     */
    public function delete(User $user, Application $application): bool
    {
        return false;
    }

    /**
     * Determine whether the user can restore the model.
     */
    public function restore(User $user, Application $application): bool
    {
        return false;
    }

    /**
     * Determine whether the user can permanently delete the model.
     */
    public function forceDelete(User $user, Application $application): bool
    {
        return false;
    }
}
