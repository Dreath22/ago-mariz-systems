<?php

namespace App\Policies;

use App\Models\User;

class ReportPolicy
{
    /**
     * Only admins can view the owner financial analytics page.
     */
    public function viewAnalytics(User $user): bool
    {
        return $user->isAdmin();
    }

    /**
     * Only admins can view the SMA projections page.
     */
    public function viewProjections(User $user): bool
    {
        return $user->isAdmin();
    }
}
