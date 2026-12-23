<?php

namespace App\Policies;

use App\Models\ProductBatch;
use App\Models\User;

class ProductBatchPolicy
{
    /**
     * Staff and admins can view batch stock and expiry statuses.
     */
    public function viewAny(User $user): bool
    {
        return $user->isAdmin() || $user->isStaff();
    }

    /**
     * Determine whether the user can view the model.
     */
    public function view(User $user, ProductBatch $productBatch): bool
    {
        return $user->isAdmin() || $user->isStaff();
    }

    /**
     * Only admins can create batches.
     */
    public function create(User $user): bool
    {
        return $user->isAdmin();
    }

    /**
     * Only admins can edit quantities, dates, or expiration dates.
     */
    public function update(User $user, ProductBatch $productBatch): bool
    {
        return $user->isAdmin();
    }

    /**
     * Only admins can delete batches.
     */
    public function delete(User $user, ProductBatch $productBatch): bool
    {
        return $user->isAdmin();
    }
}
