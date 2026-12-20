<!DOCTYPE html>
<html>
<head><title>Grant Authority - View Only</title></head>
<body style="font-family:Arial;padding:20px">
<h2>Granted Authority - View Only</h2>
<table border="1" cellpadding="8" cellspacing="0" style="width:100%">
<tr><th>ID</th><th>User</th><th>Type</th><th>Description</th><th>Status</th></tr>
@forelse($authorities as $a)
<tr><td>{{ $a->id }}</td><td>{{ $a->user->name ?? '-' }}</td><td>{{ $a->authority_type }}</td><td>{{ $a->description }}</td><td>{{ $a->status }}</td></tr>
@empty
<tr><td colspan="5">No authority granted yet</td></tr>
@endforelse
</table>
<br><a href="{{ route('supervisor.dashboard') }}">Back</a>
</body>
</html>