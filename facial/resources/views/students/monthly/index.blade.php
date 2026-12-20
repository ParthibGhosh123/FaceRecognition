@extends('layouts.app')
@section('content')
@php
    $student = $student ?? (isset($students[0]) ? $students[0] : auth()->user());
    $record = $record ?? (isset($records) ? $records->first() : null);
@endphp
<div class="max-w-6xl mx-auto p-6">
    <h2 class="text-2xl font-bold mb-5">Student Monthly Record</h2>

    @if(session('success'))
        <div class="bg-green-100 text-green-700 px-4 py-3 rounded-lg mb-4">{{ session('success') }}</div>
    @endif

    {{-- FORM TA TABLE ER BAIRE --}}
    <form id="monthlyForm" action="{{ route('student.monthly.store') }}" method="POST">
        @csrf
        <input type="hidden" name="student_id" value="{{ $student->student_id ?? $student->id }}">
    </form>

    <div class="bg-white shadow rounded-xl overflow-hidden overflow-x-auto">
        <table class="w-full text-sm">
            <thead class="bg-gray-100">
                <tr>
                    <th class="p-3 text-left">Student</th>
                    <th class="p-3 text-left">Month</th>
                    <th class="p-3 text-left">Year</th>
                    <th class="p-3 text-left">Month Days</th>
                    <th class="p-3 text-left">Working Days</th>
                    <th class="p-3 text-left">Present</th>
                    <th class="p-3 text-left">Holiday</th>
                    <th class="p-3 text-left">Absent</th>
                    <th class="p-3 text-left">Action</th>
                </tr>
            </thead>
            <tbody>
                <tr class="border-t bg-blue-50">
                    {{-- 1. FIRST E STUDENT --}}
                    <td class="p-3">
                        <div class="font-semibold">{{ $student->name ?? 'Ramesh Das' }}</div>
                        <div class="text-gray-500 text-xs">Roll: {{ $student->roll_no ?? $student->id }}</div>
                    </td>
                    <td class="p-3">
                        <select form="monthlyForm" name="month" id="monthSelect" class="border rounded-lg px-2 py-1" required>
                            <option value="1" {{ ($record->month ?? 1) == 1 ? 'selected' : '' }}>January</option>
                            <option value="2" {{ ($record->month ?? '') == 2 ? 'selected' : '' }}>February</option>
                            <option value="3" {{ ($record->month ?? '') == 3 ? 'selected' : '' }}>March</option>
                            <option value="4" {{ ($record->month ?? '') == 4 ? 'selected' : '' }}>April</option>
                            <option value="5" {{ ($record->month ?? '') == 5 ? 'selected' : '' }}>May</option>
                            <option value="6" {{ ($record->month ?? '') == 6 ? 'selected' : '' }}>June</option>
                            <option value="7" {{ ($record->month ?? '') == 7 ? 'selected' : '' }}>July</option>
                            <option value="8" {{ ($record->month ?? '') == 8 ? 'selected' : '' }}>August</option>
                            <option value="9" {{ ($record->month ?? '') == 9 ? 'selected' : '' }}>September</option>
                            <option value="10" {{ ($record->month ?? '') == 10 ? 'selected' : '' }}>October</option>
                            <option value="11" {{ ($record->month ?? '') == 11 ? 'selected' : '' }}>November</option>
                            <option value="12" {{ ($record->month ?? '') == 12 ? 'selected' : '' }}>December</option>
                        </select>
                    </td>
                    <td class="p-3">
                        <input form="monthlyForm" type="number" name="year" id="yearInput" value="{{ $record->year ?? '2026' }}" class="border rounded-lg px-2 py-1 w-20" required>
                    </td>
                    {{-- 31 --}}
                    <td class="p-3">
                        <input form="monthlyForm" id="totalDaysInput" type="number" name="total_days" value="31" readonly class="border rounded-lg px-2 py-1 w-20 bg-gray-100">
                    </td>
                    {{-- 26 --}}
                    <td class="p-3">
                        <input form="monthlyForm" id="workingInput" type="number" name="total_working_days" value="{{ $record->total_working_days ?? 26 }}" readonly class="border rounded-lg px-2 py-1 w-20 bg-gray-100">
                    </td>
                    {{-- 24 --}}
                    <td class="p-3">
                        <input form="monthlyForm" id="presentInput" type="number" name="total_present_days" value="{{ $record->total_present_days ?? 24 }}" class="border rounded-lg px-2 py-1 w-20" required>
                    </td>
                    {{-- 5 --}}
                    <td class="p-3">
                        <input form="monthlyForm" id="holidayInput" type="number" name="holiday_days" value="5" readonly class="border rounded-lg px-2 py-1 w-20 bg-gray-100">
                    </td>
                    {{-- 2 --}}
                    <td class="p-3">
                        <input form="monthlyForm" id="absentInput" type="number" name="absent_days" value="2" readonly class="border rounded-lg px-2 py-1 w-20 bg-gray-100 text-red-600 font-semibold">
                    </td>
                    {{-- LAST E ACTION --}}
                    <td class="p-3">
                        <button form="monthlyForm" type="submit" style="background:#2563eb;color:#fff;padding:8px 16px;border-radius:8px;white-space:nowrap;font-weight:600;border:none;cursor:pointer;">Save</button>
                    </td>
                </tr>
            </tbody>
        </table>
    </div>

    <a href="{{ route('student.attendance.create') }}" class="text-blue-600 mt-4 inline-block">← Back to Attendance</a>
</div>

<script>
    const monthSelect = document.getElementById('monthSelect');
    const yearInput = document.getElementById('yearInput');
    const totalDaysInput = document.getElementById('totalDaysInput');
    const workingInput = document.getElementById('workingInput');
    const presentInput = document.getElementById('presentInput');
    const holidayInput = document.getElementById('holidayInput');
    const absentInput = document.getElementById('absentInput');

    function calculateAll() {
        let monthNum = parseInt(monthSelect.value); // 1 = January
        let year = parseInt(yearInput.value);
        if(!monthNum || !year) return;

        // 1. Month Days -> January 2026 = 31
        let totalDays = new Date(year, monthNum, 0).getDate();

        // 2. Sunday Holiday guno -> 4 / 5
        let sundays = 0;
        for(let d = 1; d <= totalDays; d++) {
            if(new Date(year, monthNum - 1, d).getDay() === 0) sundays++;
        }

        // 3. Working Days -> 31 - 4 = 27
        let working = totalDays - sundays;

        // 4. Present theke Absent -> 27 - 24 = 3
        let present = parseInt(presentInput.value);
        if(isNaN(present)) present = working;
        let absent = working - present;

        totalDaysInput.value = totalDays;
        holidayInput.value = sundays;
        workingInput.value = working;
        absentInput.value = absent;
    }

    monthSelect.addEventListener('change', calculateAll);
    yearInput.addEventListener('input', calculateAll);
    presentInput.addEventListener('input', calculateAll);
    calculateAll();
</script>
@endsection