@extends('layouts.app')

@section('content')
<div class="container mt-4">
    <h3>My Leaves</h3>

    <table class="table table-bordered">
        <thead class="table-dark">
            <tr>
                <th>Date</th>
                <th>Days</th>
                <th>Reason</th>
                <th>Status</th>
                <th>Granted By</th>
            </tr>
        </thead>
        <tbody>
            @forelse($leaves as $leave)
            <tr>
                <td>{{ $leave->created_at->format('d-m-Y') }}</td>
                <td>{{ $leave->number_of_days }}</td>
                <td>{{ $leave->reason }}</td>
                <td>
                    @if($leave->status == 'Approved')
                        <span class="badge bg-success">Approved</span>
                    @elseif($leave->status == 'Rejected')
                        <span class="badge bg-danger">Rejected</span>
                    @else
                        <span class="badge bg-warning text-dark">{{ $leave->status }}</span>
                    @endif
                </td>
                <td>
                    @if($leave->status == 'Approved')
                        {{ $leave->grantedBy->name ?? 'Organisation Admin' }}
                    @else
                        -
                    @endif
                </td>
            </tr>
            @empty
            <tr><td colspan="5" class="text-center">No Leave Found</td></tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection