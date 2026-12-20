<p>Total Requests: {{ count($requests) }}</p>

<table border="1" cellpadding="8" cellspacing="0" style="border-collapse: collapse; width: 100%;">
    <tr>
        <th>Name</th>
        <th>Role</th>
        <th>Date</th>
        <th>Time</th>
        <th>Reason</th>
        <th>Status</th>
        <th>Action</th>
    </tr>

    @foreach($requests as $r)
    <tr>
        <td>{{ trim(($r->user->first_name ?? '') . ' ' . ($r->user->last_name ?? '')) }}</td>
        <td>{{ $r->requester_role }}</td>
        <td>{{ $r->date }}</td>
        <td>{{ $r->departure_time }}</td>
        <td>{{ $r->reason }}</td>
        <td>{{ $r->status }}</td>
        <td>
            @if($r->status == 'pending')
                <a href="{{ route('admin.early.status', [$r->id, 'approved']) }}">Approve</a> |
                <a href="{{ route('admin.early.status', [$r->id, 'rejected']) }}">Reject</a>
            @else
                {{ $r->status }}
            @endif
        </td>
    </tr>
    @endforeach
</table>