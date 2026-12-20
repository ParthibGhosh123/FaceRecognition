@extends('layouts.app')
@section('content')
<div class="container">
  <h3>Attendance System</h3>
  <h4>Admin Absent Record - {{ $month_year }}</h4>

  @if(session('success'))
    <div class="alert alert-success">{{ session('success') }}</div>
  @endif

  <form method="GET" action="{{ route('admin.absent.myList') }}" class="d-flex gap-2 mb-3">
    <input type="month" name="month_year" value="{{ $month_year }}" class="form-control" style="width:180px">
    <button class="btn btn-primary">Show</button>
    <a href="{{ route('admin.absent.create') }}" class="btn btn-danger">+ Apply Absent</a>
  </form>

  {{-- SUDHU EKTA ROW - NICHE KICHU NEI --}}
  <form action="{{ route('admin.absent.store') }}" method="POST">@csrf
    <input type="hidden" name="admin_id" value="{{ $admin_id }}">
    <input type="hidden" name="month_year" value="{{ $month_year }}">

    <table class="table table-bordered text-center align-middle">
      <tr>
        <th>Admin ID</th>
        <th>Month</th>
        <th>Year</th>
        <th>Month Days</th>
        <th>Working Days</th>
        <th>Present</th>
        <th>Holiday</th>
        <th>Absent</th>
        <th>Action</th>
      </tr>
      <tr>
        <td>{{ $admin_id }}<br><small>{{ $adminName }}</small></td>
        <td>{{ Carbon\Carbon::create($year,$month,1)->format('F') }}</td>
        <td>{{ $year }}</td>
        <td>{{ $month_days }}</td>
        <td>{{ $working_days }}</td>
        {{-- PRESENT CHOOSE KORA JABE --}}
        <td><input type="number" name="present_days" value="{{ $working_days - $records->count() }}" class="form-control text-center" style="width:80px"
          oninput="document.getElementById('absent_input').value = {{ $working_days }} - this.value"></td>
        <td>{{ $holiday }}</td>
        <td><input type="number" id="absent_input" name="absent_days" value="{{ $records->count() }}" class="form-control text-center" style="width:80px;color:red;font-weight:bold"></td>
        <td><button class="btn btn-success btn-sm">Save</button></td>
      </tr>
    </table>
  </form>

  <a href="{{ url('organisationadmin/dashboard') }}" class="d-block mt-3">← Back to Attendance</a>
</div>
@endsection