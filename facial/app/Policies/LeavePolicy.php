<?php

namespace App\Policies;

use App\Models\Leave;
use App\Models\User;

class LeavePolicy
{
    // Student - Nijer Leave dekhte parbe
    // Admin + Supervisor - Nijer organisation er Leave dekhte parbe
    public function view(User $user, Leave $leave): bool
    {
        // Nijer ta hole dekhte parbe
        if ($leave->user_id == $user->id) {
            return true;
        }

        // Onno organisation er ta dekhte parbe na
        if ($leave->user->organisation_id != $user->organisation_id) {
            return false;
        }

        // Admin + Supervisor dekhte parbe
        return in_array(strtolower($user->role), ['organisation_admin', 'supervisor']);
    }

    // Student - Chuti chaite parbe
    public function create(User $user): bool
    {
        return strtolower($user->role) == 'student';
    }

    // Supervisor - Recommend korte parbe
    public function recommend(User $user, Leave $leave): bool
    {
        if (strtolower($user->role) != 'supervisor') {
            return false;
        }

        // Onno organisation er ta parbe na
        if ($leave->user->organisation_id != $user->organisation_id) {
            return false;
        }

        // Sudhu Pending ta recommend korte parbe
        return $leave->status == 'Pending';
    }

    // Admin - Final Grant / Reject korte parbe
    public function approve(User $user, Leave $leave): bool
    {
        if (strtolower($user->role) != 'organisation_admin') {
            return false;
        }

        if ($leave->user->organisation_id != $user->organisation_id) {
            return false;
        }

        // Pending ba Recommended - 2 toi Admin grant korte parbe
        return in_array($leave->status, ['Pending', 'Recommended']);
    }

    // Super Admin - Leave e hat dite parbe na
    public function superAdmin(User $user): bool
    {
        return false;
    }
}