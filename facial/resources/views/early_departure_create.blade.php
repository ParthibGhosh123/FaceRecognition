@extends('layouts.app')

@section('content')
<div>
    <h2>Early Departure</h2>
    <a href="{{ route('organisationadmin.dashboard') }}">Back to Dashboard</a><br><br>

    @if(session('success'))
        <div style="background:#d4edda;padding:10px;margin-bottom:10px;">
            {{ session('success') }}
        </div>
    @endif

    @if(request()->is('student/*'))
    <form action="{{ route('student.early-departure.store') }}" method="POST" style="margin-bottom:20px;">
        @csrf
        <label>Date</label>
        <input type="date" name="date" required>
        <label>Departure Time</label>
        <input type="time" name="departure_time" required>
        <label>Reason</label>
        <input type="text" name="reason" placeholder="Reason" required>
        <button type="submit">Submit Request</button>
    </form>
    @endif

    @if(request()->is('organisationadmin/*'))
    <form action="{{ route('organisationadmin.early-departure.store') }}" method="POST" style="margin-bottom:20px;">
        @csrf
        <label>Date</label>
        <input type="date" name="date" required>
        <label>Departure Time</label>
        <input type="time" name="departure_time" required>
        <label>Reason</label>
        <input type="text" name="reason" placeholder="Reason" required>
        <button type="submit">Submit Request</button>
    </form>
    @endif

    <table>
        <thead>
            <tr>
                <th>Date</th>
                <th>Time</th>
                <th>Reason</th>
                <th>Role</th>
                <th>Status</th>
                <th>Action</th>
            </tr>
        </thead>
        <tbody>
            @forelse($requests as $req)
            <tr>
                <td>{{ $req->date }}</td>
                <td>{{ $req->departure_time }}</td>
                <td>{{ $req->reason }}</td>
                <td>{{ $req->requester_role }}</td>
                <td>
                    @if($req->status == 'pending' && $req->requester_role == 'organization admin')
                        Approve by Other Admin
                    @elseif($req->status == 'pending' && $req->requester_role == 'student')
                        Approve by Organization Admin
                    @elseif($req->status == 'approved')
                        Approved by Organization Admin
                    @else
                        {{ $req->status }}
                    @endif
                </td>
                <td>
                    @if($req->status == 'pending' && request()->is('organisationadmin/*') && $req->user_id != auth()->id())
                        <a href="{{ route('admin.early.status', ['id' => $req->id, 'status' => 'approved']) }}">Approve</a> |
                        <a href="{{ route('admin.early.status', ['id' => $req->id, 'status' => 'rejected']) }}">Reject</a>
                    @else
                        -
                    @endif
                </td>
            </tr>
            @empty
            <tr><td colspan="6" style="text-align:center;">No Requests Found</td></tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection