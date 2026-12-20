<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\EarlyDeparture;

class EarlyDepartureController extends Controller
{
    // LIST DEKHANO
    public function create()
    {
        $user = auth()->user();

        // Jodi URL ta organisationadmin er hoy -> Sudhu organization admin er row
        if (request()->is('organisationadmin/*')) {
            $requests = EarlyDeparture::with('user')
                ->where('organisation_id', $user->organisation_id)
                ->where('requester_role', 'organization admin')
                ->latest()->get();
        }
        // Jodi URL ta student er hoy -> Sudhu student er row
        else {
            $requests = EarlyDeparture::with('user')
                ->where('organisation_id', $user->organisation_id)
                ->where('requester_role', 'student')
                ->latest()->get();
        }

        return view('early_departure_create', compact('requests'));
    }

    // SUBMIT KORA - LINK DIYE ROLE
    public function store(Request $request)
    {
        $request->validate([
            'date' => 'required|date',
            'departure_time' => 'required',
            'reason' => 'required|string',
        ]);

        $user = auth()->user();

        // LINK DIYE ROLE THIK KORA - Eitai Main Fix
        if (request()->is('organisationadmin/*')) {
            $role = 'organization admin';
        } else {
            $role = 'student';
        }

        EarlyDeparture::create([
            'user_id' => $user->id,
            'organisation_id' => $user->organisation_id,
            'date' => $request->date,
            'departure_time' => $request->departure_time,
            'reason' => $request->reason,
            'requester_role' => $role,
            'status' => 'pending',
        ]);

        return back()->with('success', 'Early Departure Request Saved');
    }

    // APPROVE / REJECT
    public function updateStatus($id, $status)
    {
        $req = EarlyDeparture::findOrFail($id);
        $req->status = $status;
        $req->save();

        return back()->with('success', 'Status Updated');
    }
}