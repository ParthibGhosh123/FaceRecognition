@extends('layouts.app')
@section('content')
<div class="container">
  <h3>Attendance System</h3>
  <h4>Admin Yearly Record</h4>

  @if(session('success'))
    <div class="alert alert-success">{{ session('success') }}</div>
  @endif

  <form method="GET" action="{{ route('admin.yearly.myList') }}" class="d-flex gap-2 mb-3">
    <select name="year" class="form-control" style="width:150px">
      @for($y=2024; $y<=2030; $y++)
        <option value="{{ $y }}" {{ $year==$y ? 'selected' : '' }}>{{ $y }}</option>
      @endfor
    </select>
    <button class="btn btn-primary">Show</button>
    <a href="{{ route('admin.yearly.create') }}" class="btn btn-success">+ Create</a>
  </form>

  <form action="{{ route('admin.yearly.store') }}" method="POST">@csrf
    <input type="hidden" name="admin_id" value="{{ $admin_id }}">
    <input type="hidden" name="year" value="{{ $year }}">
    <input type="hidden" name="total_days" value="{{ $year_days }}">
    <input type="hidden" name="working_days" value="{{ $working_days }}">
    <input type="hidden" name="holiday" value="{{ $holiday }}">

    <table class="table table-bordered text-center align-middle">
      <tr>
        <th>Admin ID</th>
        <th>Year</th>
        <th>Year Days</th>
        <th>Working Days</th>
        <th>Present</th>
        <th>Holiday</th>
        <th>Absent</th>
        <th>Action</th>
      </tr>
      <tr>
        {{-- FIRST E ADMIN ID --}}
        <td>{{ $admin_id }}<br><small>{{ $adminName }}</small></td>
        {{-- TARPOR YEAR --}}
        <td>{{ $year }}</td>
        <td>{{ $year_days }}</td>
        <td>{{ $working_days }}</td>
        <td><input type="number" name="present_days" value="{{ $present_days }}" class="form-control text-center" style="width:80px"
          oninput="document.getElementById('absent_input').value = {{ $working_days }} - this.value"></td>
        <td>{{ $holiday }}</td>
        <td><input type="number" id="absent_input" name="absent_days" value="{{ $absent_days }}" class="form-control text-center" style="width:80px;color:red;font-weight:bold"></td>
        <td><button class="btn btn-success btn-sm">Save</button></td>
      </tr>
    </table>
  </form>

  <a href="{{ url('organisationadmin/dashboard') }}" class="d-block mt-3">← Back to Attendance</a>
</div>
@endsection