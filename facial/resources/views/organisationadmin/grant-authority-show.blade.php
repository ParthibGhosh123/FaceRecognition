<!DOCTYPE html>
<html><body style="font-family:Arial;padding:20px">
<h2>Authority Details</h2>
<p><b>ID:</b> {{ $auth->id }}</p>
<p><b>User:</b> {{ $auth->user->name ?? '-' }}</p>
<p><b>Type:</b> {{ $auth->authority_type }}</p>
<p><b>Description:</b> {{ $auth->description }}</p>
<p><b>Status:</b> {{ $auth->status }}</p>
<a href="{{ route('organisationadmin.grant.index') }}">Back</a>
</body></html>