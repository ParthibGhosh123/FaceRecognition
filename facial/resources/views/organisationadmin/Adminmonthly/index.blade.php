@extends('layouts.app')
@section('content')
<div class="container">
  <h3>Attendance System</h3>
  <h4>Admin Monthly Record</h4>

  @if(session('success'))
    <div class="alert alert-success">{{ session('success') }}</div>
  @endif

  <form method="GET" action="{{ route('admin.monthly.myList') }}" class="d-flex gap-2 mb-3">
    <select name="month" class="form-control" style="width:150px">
      @for($m=1;$m<=12;$m++)
        <option value="{{ $m }}" {{ $month==$m?'selected':'' }}>{{ Carbon\Carbon::create(2026,$m,1)->format('F') }}</option>
      @endfor
    </select>
    <input type="number" name="year" value="{{ $year }}" class="form-control" style="width:120px">
    <button class="btn btn-primary">Show</button>
    <a href="{{ route('admin.monthly.create') }}" class="btn btn-success">+ Create</a>
  </form>

  <form action="{{ route('admin.monthly.store') }}" method="POST">@csrf
    <input type="hidden" name="admin_id" value="{{ $admin_id }}">
    <input type="hidden" name="month_year" value="{{ $month_year }}">
    <input type="hidden" name="total_days" value="{{ $working_days }}">
    <table class="table table-bordered text-center align-middle">
      <tr>
        <th>Admin</th><th>Month</th><th>Year</th><th>Month Days</th><th>Working Days</th><th>Present</th><th>Holiday</th><th>Absent</th><th>Action</th>
      </tr>
      <tr>
        <td>{{ $adminName }}<br><small>ID: {{ $admin_id }}</small></td>
        <td>{{ Carbon\Carbon::create($year,$month,1)->format('F') }}</td>
        <td>{{ $year }}</td>
        <td>{{ $month_days }}</td>
        <td>{{ $working_days }}</td>
        <td><input type="number" name="present_days" value="24" class="form-control text-center" style="width:80px"></td>
        <td>{{ $holiday }}</td>
        <td><input type="number" name="absent_days" value="2" class="form-control text-center" style="width:80px;color:red;font-weight:bold"></td>
        <td><button class="btn btn-success btn-sm">Save</button></td>
      </tr>
    </table>
  </form>

  <a href="{{ url('organisationadmin/dashboard') }}" class="d-block mt-3">← Back to Attendance</a>
</div>
@endsection