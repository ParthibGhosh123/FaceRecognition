<table border="1" cellpadding="8">
<tr><th>Date</th><th>Time</th><th>Reason</th><th>Role</th><th>Status</th></tr>
@foreach($requests as $r)
<tr>
    <td>{{ $r->date }}</td>
    <td>{{ $r->departure_time }}</td>
    <td>{{ $r->reason }}</td>
    <td>{{ $r->requester_role }}</td>
    <td>{{ $r->status }}</td>
</tr>
@endforeach
</table>