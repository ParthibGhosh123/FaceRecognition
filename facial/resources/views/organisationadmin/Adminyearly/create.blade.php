@extends('layouts.app')
@section('content')
<div class="container">
  <h3>Add Admin Yearly Record</h3>
  <form action="{{ route('admin.yearly.store') }}" method="POST">@csrf
    <div class="row">
      <div class="col-md-6 mb-2"><label>Admin ID</label><input type="number" name="admin_id" value="{{ auth()->id() }}" class="form-control" required></div>
      <div class="col-md-6 mb-2"><label>Year</label>
        <select name="year" class="form-control" required>
          @for($y=2024; $y<=2030; $y++)
            <option value="{{ $y }}" {{ date('Y')==$y ? 'selected' : '' }}>{{ $y }}</option>
          @endfor
        </select>
      </div>
      <div class="col-md-4 mb-2"><label>Total Days</label><input type="number" name="total_days" value="365" class="form-control"></div>
      <div class="col-md-4 mb-2"><label>Present Days</label><input type="number" name="present_days" class="form-control"></div>
      <div class="col-md-4 mb-2"><label>Absent Days</label><input type="number" name="absent_days" class="form-control"></div>
      <div class="col-md-4 mb-2"><label>Total Salary</label><input type="number" name="total_salary" class="form-control"></div>
      <div class="col-md-4 mb-2"><label>Total Bonus</label><input type="number" name="total_bonus" class="form-control"></div>
      <div class="col-md-4 mb-2"><label>Total Deduction</label><input type="number" name="total_deduction" class="form-control"></div>
      <div class="col-md-4 mb-2"><label>Total Leave</label><input type="number" name="total_leave" class="form-control"></div>
      <div class="col-md-4 mb-2"><label>Casual Leave</label><input type="number" name="casual_leave" class="form-control"></div>
      <div class="col-md-4 mb-2"><label>Sick Leave</label><input type="number" name="sick_leave" class="form-control"></div>
      <div class="col-md-6 mb-2"><label>Avg Rating</label><input type="text" name="avg_rating" class="form-control"></div>
      <div class="col-md-6 mb-2"><label>Remarks</label><input type="text" name="remarks" class="form-control"></div>
    </div>
    <button class="btn btn-success mt-2">Save</button>
    <a href="{{ route('admin.yearly.myList') }}" class="btn btn-secondary mt-2">Back</a>
  </form>
</div>
@endsection