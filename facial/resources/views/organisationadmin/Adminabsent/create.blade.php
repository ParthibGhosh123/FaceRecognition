@extends('layouts.app')
@section('content')
<div class="container">
<h3>Apply Absent</h3>
<form action="{{ route('admin.absent.store') }}" method="POST">@csrf
  <input name="admin_id" value="{{ auth()->id() }}" placeholder="Admin ID" class="form-control mb-2" required>
  
  <label>Reason Select</label>
  <select name="reason_id" class="form-control mb-2" required>
    <option value="">-- Reason Select --</option>
    @foreach($reasons as $r)
      <option value="{{ $r->id }}">{{ $r->reason_name }}</option>
    @endforeach
  </select>

  <label>Absent Date (From)</label>
  <input type="date" name="absent_date" class="form-control mb-2" required>
  <label>End Date (To)</label>
  <input type="date" name="end_date" class="form-control mb-2">
  <textarea name="reason_text" placeholder="Reason likho..." class="form-control mb-2"></textarea>
  <button class="btn btn-danger">Apply Absent</button>
  <a href="{{ route('admin.absent.myList') }}" class="btn btn-secondary">Back</a>
</form>
</div>
@endsection