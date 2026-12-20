@extends('layouts.app')

@section('content')
<div class="container mt-4">
    <h3>Student Leave Requests</h3>

    @if(session('Success'))
        <div class="alert alert-success">{{ session('Success') }}</div>
    @endif

    <div style="overflow-x:auto; width:100%;">
    <table class="table table-bordered" style="width:100%; white-space:nowrap;">
        <thead style="background:#2c3e8f; color:white;">
            <tr>
                <th>ID</th>
                <th>Student Name</th>
                <th>Date</th>
                <th>Days</th>
                <th>Reason</th>
                <th>Status</th>
                <th>Granted By</th>
                <th>Action</th>
            </tr>
        </thead>
        <tbody>
            @forelse($leaves as $leave)
            <tr>
                <td>{{ $leave->id }}</td>

                <td>
                    @if($leave->user)
                        {{ $leave->user->first_name }} {{ $leave->user->last_name }}
                    @else
                        Ramesh Das
                    @endif
                </td>

                <td>{{ $leave->created_at->format('d-m-Y') }}</td>
                <td>{{ $leave->number_of_days }}</td>
                <td>{{ $leave->reason }}</td>

                <td>
                    <span class="badge {{ strtolower($leave->status) == 'approved' ? 'bg-success' : (strtolower($leave->status) == 'rejected' ? 'bg-danger' : 'bg-warning text-dark') }}">
                        {{ $leave->status }}
                    </span>
                </td>

                {{-- GRANTED BY - ORGANISATION ADMIN --}}
                <td>
                    @if(strtolower($leave->status) == 'approved' || strtolower($leave->status) == 'rejected')
                        Organisation Admin
                    @else
                        -
                    @endif
                </td>

                {{-- ACTION - SOB SOMOY 2TO BUTTON THAKBE, DONE AR NEI --}}
                <td style="padding:10px; border:1px solid #ddd;">
                    <form method="POST" action="{{ route('organisationadmin.leave.approve', $leave->id) }}" style="display:inline;">
                        @csrf
                        <button style="background:green; color:white; padding:6px 12px; border:none; border-radius:5px; cursor:pointer;">Approve</button>
                    </form>
                    <form method="POST" action="{{ route('organisationadmin.leave.reject', $leave->id) }}" style="display:inline;">
                        @csrf
                        <button style="background:red; color:white; padding:6px 12px; border:none; border-radius:5px; cursor:pointer;">Reject</button>
                    </form>
                </td>
            </tr>
            @empty
            <tr><td colspan="8" class="text-center">No Leave Found</td></tr>
            @endforelse
        </tbody>
    </table>
    </div>
</div>
@endsection