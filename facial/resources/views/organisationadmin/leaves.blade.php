@extends('layouts.app')

@section('content')
<div style="max-width:1100px; margin:20px auto; padding:20px;">
    <h2 style="text-align:center;">All Leaves</h2>

    @if(session('Success'))
        <div style="background:#d4edda; color:#155724; padding:12px; border-radius:8px; margin-bottom:15px; text-align:center;">
            {{ session('Success') }}
        </div>
    @endif

    <table style="width:100%; background:white; border-collapse:collapse; box-shadow:0 2px 10px rgba(0,0,0,0.1);">
        <thead>
            <tr style="background:#f2f2f2;">
                <th style="padding:12px; border:1px solid #ddd;">ID</th>
                <th style="padding:12px; border:1px solid #ddd;">Student Name</th>
                <th style="padding:12px; border:1px solid #ddd;">Date</th>
                <th style="padding:12px; border:1px solid #ddd;">Days</th>
                <th style="padding:12px; border:1px solid #ddd;">Reason</th>
                <th style="padding:12px; border:1px solid #ddd;">Status</th>
                <th style="padding:12px; border:1px solid #ddd;">Granted By</th>
                <th style="padding:12px; border:1px solid #ddd;">Action</th>
            </tr>
        </thead>
        <tbody>
            @foreach($leaves as $leave)
            <tr style="text-align:center;">
                <td style="padding:10px; border:1px solid #ddd;">{{ $leave->id }}</td>

                {{-- STUDENT NAME - First + Last --}}
                <td style="padding:10px; border:1px solid #ddd;">
                    {{ ($leave->user->first_name ?? '') . ' ' . ($leave->user->last_name ?? '') }}
                </td>

                <td style="padding:10px; border:1px solid #ddd;">{{ $leave->created_at->format('d-m-Y') }}</td>
                <td style="padding:10px; border:1px solid #ddd;">{{ $leave->number_of_days }}</td>
                <td style="padding:10px; border:1px solid #ddd;">{{ $leave->reason }}</td>
                <td style="padding:10px; border:1px solid #ddd;">
                    <b style="color:{{ $leave->status == 'Approved' ? 'green' : ($leave->status == 'Rejected' ? 'red' : 'orange') }};">
                        {{ $leave->status }}
                    </b>
                </td>

                {{-- GRANTED BY - Organisation Admin --}}
                <td style="padding:10px; border:1px solid #ddd;">
                    @if($leave->status == 'Approved' || $leave->status == 'Rejected')
                        @if($leave->grantedBy)
                            Organisation Admin - {{ $leave->grantedBy->first_name }} {{ $leave->grantedBy->last_name }}
                        @elseif($leave->granted_by)
                            Organisation Admin (ID: {{ $leave->granted_by }})
                        @else
                            Organisation Admin
                        @endif
                    @else
                        -
                    @endif
                </td>

                <td style="padding:10px; border:1px solid #ddd;">
                    @if($leave->status == 'Pending')
                        <form method="POST" action="{{ route('organisationadmin.leave.approve', $leave->id) }}" style="display:inline;">
                            @csrf
                            <button style="background:green; color:white; padding:6px 12px; border:none; border-radius:5px; cursor:pointer;">Approve</button>
                        </form>
                        <form method="POST" action="{{ route('organisationadmin.leave.reject', $leave->id) }}" style="display:inline;">
                            @csrf
                            <button style="background:red; color:white; padding:6px 12px; border:none; border-radius:5px; cursor:pointer;">Reject</button>
                        </form>
                    @else
                        Done
                    @endif
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
</div>
@endsection