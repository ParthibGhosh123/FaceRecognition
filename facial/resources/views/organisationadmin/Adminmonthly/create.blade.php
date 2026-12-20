@extends('layouts.app')
@section('content')
<div class="container">
<h3>Create Monthly</h3>
<form action="{{ route('admin.monthly.store') }}" method="POST">@csrf
  <div class="row">
    <div class="col-md-6 mb-2"><label>Admin ID</label><input name="admin_id" value="{{ auth()->id() }}" class="form-control" required></div>
    <div class="col-md-6 mb-2"><label>Month Year</label><input type="month" name="month_year" value="{{ date('Y-m') }}" class="form-control" required></div>
    <div class="col-md-4 mb-2"><label>Total Days</label><input name="total_days" placeholder="Total Days" class="form-control"></div>
    <div class="col-md-4 mb-2"><label>Present Days</label><input name="present_days" placeholder="24" class="form-control"></div>
    <div class="col-md-4 mb-2"><label>Absent Days</label><input name="absent_days" placeholder="2" class="form-control"></div>
    <div class="col-md-3 mb-2"><label>Base Salary</label><input name="base_salary" class="form-control"></div>
    <div class="col-md-3 mb-2"><label>Bonus</label><input name="bonus" class="form-control"></div>
    <div class="col-md-3 mb-2"><label>Deduction</label><input name="deduction" class="form-control"></div>
    <div class="col-md-3 mb-2"><label>Net Salary</label><input name="net_salary" class="form-control"></div>
    <div class="col-md-4 mb-2"><label>Casual Leave</label><input name="casual_leave" class="form-control"></div>
    <div class="col-md-4 mb-2"><label>Sick Leave</label><input name="sick_leave" class="form-control"></div>
    <div class="col-md-4 mb-2"><label>Total Leave</label><input name="total_leave" class="form-control"></div>
    <div class="col-md-6 mb-2"><label>Rating</label><input name="rating" class="form-control"></div>
    <div class="col-md-6 mb-2"><label>Remarks</label><input name="remarks" class="form-control"></div>
    <div class="col-md-12 mb-2"><label>Total Salary</label><input name="total_salary" class="form-control"></div>
  </div>
  <button class="btn btn-primary">Save Monthly</button>
  <a href="{{ route('admin.monthly.myList') }}" class="btn btn-secondary">Back</a>
</form>
</div>
@endsection