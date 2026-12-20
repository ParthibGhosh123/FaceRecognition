@extends('layouts.app')

@section('content')
<div style="max-width:800px; margin:20px auto; padding:20px;">

    {{-- ===== OPORE SOB SOMOY LINE ASBE ===== --}}
    <div style="background:#e8f5e9; padding:15px; border-radius:10px; margin-bottom:20px; border:1px solid #4caf50;">
        <h3 style="margin:0 0 10px 0; color:#2e7d32;">✅ Leaves Approved by Organisation Admin</h3>

        @if(isset($approvedLeaves) && $approvedLeaves->count() > 0)
            @foreach($approvedLeaves as $leave)
                <div style="background:white; padding:10px; border-radius:8px; margin-bottom:8px;">
                    <p style="margin:0;">
                        📅 {{ $leave->number_of_days }} Days - {{ $leave->reason }}
                        <b style="color:green;">(Approved)</b>
                    </p>
                    <small style="color:#555;">
                        Granted By: Organisation Admin
                        @if($leave->grantedBy)
                            - {{ $leave->grantedBy->first_name }} {{ $leave->grantedBy->last_name }}
                        @elseif($leave->granted_by)
                            (ID: {{ $leave->granted_by }})
                        @endif
                    </small>
                </div>
            @endforeach
        @else
            <p style="margin:5px 0; color:#555;">Ekhono kono Leave Approved hoyni.</p>
        @endif
    </div>

    {{-- ===== LEAVE APPLICATION FORM ===== --}}
    <div style="background:white; padding:30px; border-radius:12px; box-shadow:0 2px 10px rgba(0,0,0,0.1);">
        <h2 style="text-align:center; margin-bottom:5px;">Leave Application</h2>
        <p style="text-align:center; color:#666; margin-bottom:25px;">Apply for Leave</p>

        @if(session('Success'))
            <div style="background:#d4edda; color:#155724; padding:12px; border-radius:8px; margin-bottom:15px; text-align:center;">
                {{ session('Success') }}
            </div>
        @endif

        <form method="POST" action="{{ route('student.leave.store') }}">
            @csrf

            <label style="font-weight:bold;">Number of Days</label>
            <input type="number" name="number_of_days" placeholder="Enter number of days" required
                style="width:100%; padding:12px; margin:8px 0 20px 0; border:1px solid #ddd; border-radius:8px;">

            <label style="font-weight:bold;">Reason for Leave</label>
            <textarea name="reason" placeholder="Enter reason for leave" required rows="4"
                style="width:100%; padding:12px; margin:8px 0 20px 0; border:1px solid #ddd; border-radius:8px;"></textarea>

            <button type="submit"
                style="width:100%; background:#6a5acd; color:white; padding:14px; border:none; border-radius:8px; font-size:16px; font-weight:bold; cursor:pointer;">
                Submit Leave Request
            </button>
        </form>
    </div>

</div>
@endsection