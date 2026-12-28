<?php

namespace App\Policies;

use App\Enums\SaleStatus;
use App\Models\Sale;
use App\Models\User;

class SalePolicy
{
    /**
     * Admin and staff manage orders in the admin panel.
     */
    public function viewAny(User $user): bool
    {
        return $user->isAdmin() || $user->isStaff();
    }

    /**
     * Admin and staff view any order; customers view only their own orders.
     */
    public function view(User $user, Sale $sale): bool
    {
        if ($user->isAdmin() || $user->isStaff()) {
            return true;
        }

        return $user->isCustomer() && (int) $sale->customer_id === (int) $user->id;
    }

    /**
     * Admin and staff encode orders in the admin panel.
     */
    public function create(User $user): bool
    {
        return $user->isAdmin() || $user->isStaff();
    }

    /**
     * Determine whether the user can update the sale record in the admin panel.
     */
    public function update(User $user, Sale $sale): bool
    {
        return $user->isAdmin() || $user->isStaff();
    }

    /**
     * Staff and admin fulfil pending orders by picking FEFO batches.
     */
    public function fulfill(User $user, Sale $sale): bool
    {
        return ($user->isAdmin() || $user->isStaff()) && $sale->status === SaleStatus::Pending;
    }

    /**
     * Pending orders can be rescheduled by staff, admin, or the owning customer.
     */
    public function reschedule(User $user, Sale $sale): bool
    {
        if ($sale->status !== SaleStatus::Pending) {
            return false;
        }

        if ($user->isAdmin() || $user->isStaff()) {
            return true;
        }

        return $user->isCustomer() && (int) $sale->customer_id === (int) $user->id;
    }

    /**
     * Pending orders can have their items and date edited by staff, admin, or the owning customer.
     */
    public function edit(User $user, Sale $sale): bool
    {
        return $this->reschedule($user, $sale);
    }

    /**
     * Pending orders can be cancelled by staff, admin, or the owning customer.
     * Completed sales can only be voided by an admin.
     */
    public function cancel(User $user, Sale $sale): bool
    {
        if ($user->isAdmin()) {
            return in_array($sale->status, [SaleStatus::Pending, SaleStatus::Completed], true);
        }

        if ($user->isStaff()) {
            return $sale->status === SaleStatus::Pending;
        }

        return $user->isCustomer()
            && (int) $sale->customer_id === (int) $user->id
            && $sale->status === SaleStatus::Pending;
    }

    /**
     * Sales are cancelled or voided, never deleted.
     */
    public function delete(User $user, Sale $sale): bool
    {
        return false;
    }
}
