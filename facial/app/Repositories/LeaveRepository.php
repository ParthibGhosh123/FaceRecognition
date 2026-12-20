<?php

namespace App\Repositories;

use App\Models\Leave;

class LeaveRepository
{
    // Student er nijer sob Leave
    public function getByUser($userId)
    {
        return Leave::where('user_id', $userId)
            ->with(['recommendedBy', 'approvedBy'])
            ->latest()
            ->get();
    }

    // Supervisor er jonno - Pending Leave gulo
    public function getPendingForSupervisor($organisationId)
    {
        return Leave::where('status', 'Pending')
            ->whereHas('user', function ($q) use ($organisationId) {
                $q->where('organisation_id', $organisationId);
            })
            ->with(['user', 'recommendedBy'])
            ->latest()
            ->get();
    }

    // Admin er jonno - Pending + Recommended Leave gulo
    public function getForAdmin($organisationId)
    {
        return Leave::whereIn('status', ['Pending', 'Recommended'])
            ->whereHas('user', function ($q) use ($organisationId) {
                $q->where('organisation_id', $organisationId);
            })
            ->with(['user', 'recommendedBy', 'approvedBy'])
            ->latest()
            ->get();
    }

    // Ekta Leave khujo
    public function findById($id)
    {
        return Leave::with(['user', 'recommendedBy', 'approvedBy'])->findOrFail($id);
    }

    // Notun Leave Apply - Student korbe
    public function create(array $data)
    {
        return Leave::create([
            'user_id' => $data['user_id'],
            'leave_date' => $data['leave_date'],
            'reason' => $data['reason'],
            'status' => 'Pending',
        ]);
    }

    // Supervisor Recommend / Reject korbe
    public function recommend($id, $supervisorId, $status)
    {
        $leave = Leave::findOrFail($id);

        // Recommend korle -> Recommended, Reject korle -> Rejected
        $leave->update([
            'status' => $status, // Recommended / Rejected
            'recommended_by' => $supervisorId,
        ]);

        return $leave;
    }

    // Admin Final Grant / Reject korbe
    public function approve($id, $adminId, $status)
    {
        $leave = Leave::findOrFail($id);

        $leave->update([
            'status' => $status, // Approved / Rejected
            'approved_by' => $adminId,
        ]);

        return $leave;
    }

    // Status onujayi Leave
    public function getByStatus($organisationId, $status)
    {
        return Leave::where('status', $status)
            ->whereHas('user', function ($q) use ($organisationId) {
                $q->where('organisation_id', $organisationId);
            })
            ->with(['user'])
            ->latest()
            ->get();
    }

    // Total Leave Count - Dashboard er jonno
    public function countPending($organisationId)
    {
        return Leave::where('status', 'Pending')
            ->whereHas('user', function ($q) use ($organisationId) {
                $q->where('organisation_id', $organisationId);
            })
            ->count();
    }
}