<?php

namespace App\Policies;

use App\Models\GrantAuthority;
use App\Models\User;

class GrantPolicy
{
    // Admin + Supervisor - Grant Authority dekhte parbe
    public function viewAny(User $user): bool
    {
        return in_array(strtolower($user->role), ['organisation_admin', 'supervisor']);
    }

    public function view(User $user, GrantAuthority $authority): bool
    {
        // Onno organisation er ta dekhte parbe na
        if ($authority->organisation_id != $user->organisation_id) {
            return false;
        }

        return in_array(strtolower($user->role), ['organisation_admin', 'supervisor']);
    }

    // Grant korte parbe - Sudhu Organisation Admin
    public function create(User $user): bool
    {
        return strtolower($user->role) == 'organisation_admin';
    }

    // Revoke korte parbe - Sudhu Organisation Admin
    public function revoke(User $user, GrantAuthority $authority): bool
    {
        if (strtolower($user->role) != 'organisation_admin') {
            return false;
        }

        return $authority->organisation_id == $user->organisation_id;
    }

    // Supervisor - Grant korte parbe na, sudhu dekhbe
    public function cannotGrant(User $user): bool
    {
        return strtolower($user->role) == 'supervisor';
    }
}