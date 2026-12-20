<!DOCTYPE html>
<html>
<head>
<title>Grant Authority</title>
<style>
body{font-family:Arial;padding:20px;background:#f5f5f5}
.box{background:white;padding:20px;border-radius:8px;max-width:900px;margin:auto}
input,select{width:100%;padding:10px;margin:5px 0 15px;border:1px solid #ccc;border-radius:5px}
button{padding:10px 20px;background:#6c5ce7;color:white;border:none;border-radius:5px;cursor:pointer}
table{width:100%;border-collapse:collapse;margin-top:10px;background:white}
th,td{border:1px solid #ddd;padding:8px;text-align:left}
th{background:#6c5ce7;color:white}
.success{color:green;background:#d4edda;padding:10px;border-radius:5px}
a{color:#6c5ce7}
</style>
</head>
<body>
<div class="box">
<h2>Grant Authority</h2>

@if(session('success'))
<div class="success">{{ session('success') }}</div><br>
@endif

<form action="{{ route('organisationadmin.grant.store') }}" method="POST">
@csrf
<label>Select Student / Supervisor</label>
<select name="user_id" required>
<option value="">-- Select --</option>
<optgroup label="Supervisors">
@foreach($supervisors as $s)
<option value="{{ $s->id }}">{{ $s->name }} - Supervisor</option>
@endforeach
</optgroup>
<optgroup label="Students">
@foreach($students as $st)
<option value="{{ $st->id }}">{{ $st->name }} - Student</option>
@endforeach
</optgroup>
</select>

<label>Authority Type</label>
<input type="text" name="authority_type" value="Leave Approve" required>

<label>Description</label>
<input type="text" name="description" value="Ramesh can approve leaves for 1 week">

<button type="submit">Grant Authority</button>
</form>

<hr>
<h3>Leaves - ID Table</h3>
<table>
<tr><th>ID</th><th>User</th><th>Type</th><th>From</th><th>To</th><th>Date</th><th>Reason</th><th>Status</th></tr>
@forelse($leaves as $leave)
<tr>
<td>{{ $leave->id }}</td>
<td>{{ $leave->user->name ?? '-' }}</td>
<td>{{ $leave->type ?? '-' }}</td>
<td>{{ $leave->from_date ?? '-' }}</td>
<td>{{ $leave->to_date ?? '-' }}</td>
<td>{{ $leave->created_at->format('d M Y') }}</td>
<td>{{ $leave->reason ?? '-' }}</td>
<td>{{ $leave->status }}</td>
</tr>
@empty
<tr><td colspan="8">No leaves yet</td></tr>
@endforelse
</table>

<hr>
<h3>Granted Authority List</h3>
<table>
<tr><th>ID</th><th>User</th><th>Type</th><th>Description</th><th>Status</th><th>Action</th></tr>
@forelse($authorities as $a)
<tr>
<td>{{ $a->id }}</td>
<td>{{ $a->user->name ?? '-' }}</td>
<td>{{ $a->authority_type }}</td>
<td>{{ $a->description }}</td>
<td>{{ $a->status }}</td>
<td><a href="{{ route('organisationadmin.grant.revoke', $a->id) }}">Revoke</a></td>
</tr>
@empty
<tr><td colspan="6">No authority granted yet</td></tr>
@endforelse
</table>

<br><a href="{{ route('organisationadmin.dashboard') }}">Back to Dashboard</a>
</div>
</body>
</html>