<?php

namespace App\Http\Controllers;

use App\Models\Leave;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class LeaveController extends Controller
{
    // ===== STUDENT - Leave Apply Form =====
    public function create()
    {
        return view('students.leave-apply');
    }

    // ===== STUDENT - Leave Save =====
    public function store(Request $request)
    {
        $request->validate([
            'number_of_days' => 'required|integer|min:1',
            'reason' => 'required|string',
        ]);

        Leave::create([
            'user_id' => auth()->id(),
            'number_of_days' => $request->number_of_days,
            'reason' => $request->reason,
            'status' => 'Pending',
            'granted_by' => null,
        ]);

        return back()->with('Success', 'Leave Applied Successfully!');
    }

    // ===== STUDENT - My Leaves =====
    public function myList()
    {
        $leaves = Leave::where('user_id', auth()->id())
            ->orderBy('id', 'desc')
            ->get();

        return view('students.my-leaves', compact('leaves'));
    }

    // ===== ORGANISATION ADMIN - All Leaves =====
    public function adminIndex()
    {
        $leaves = Leave::with('user')
            ->orderBy('id', 'desc')
            ->get();

        return view('organisationadmin.leaves', compact('leaves'));
    }

    // ===== SUPERVISOR - All Leaves =====
    public function supervisorIndex()
    {
        $leaves = Leave::with('user')
            ->orderBy('id', 'desc')
            ->get();

        return view('supervisor.leaves', compact('leaves'));
    }

    // ===== SUPERVISOR - Recommend / Reject =====
    public function recommend($id, $status)
    {
        $leave = Leave::findOrFail($id);

        if ($status == 'recommended') {
            $leave->update(['status' => 'Recommended']);
        } else {
            $leave->update(['status' => 'Rejected']);
        }

        return back()->with('Success', 'Leave Updated by Supervisor!');
    }

    // ===== ORGANISATION ADMIN - APPROVE =====
    public function updateStatusApprove($id)
    {
        $leave = Leave::findOrFail($id);

        $leave->update([
            'status' => 'Approved',
            'granted_by' => auth()->id(), // <-- EKHANE CHANGE, age null chilo
        ]);

        return back()->with('Success', 'Leave Approved by Organisation Admin!');
    }

    // ===== ORGANISATION ADMIN - REJECT =====
    public function updateStatusReject($id)
    {
        $leave = Leave::findOrFail($id);

        $leave->update([
            'status' => 'Rejected',
            'granted_by' => null,
        ]);

        return back()->with('Success', 'Leave Rejected by Organisation Admin!');
    }
}