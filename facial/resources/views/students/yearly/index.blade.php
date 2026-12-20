@extends('layouts.app')
@section('content')
@php
    $student = $student ?? (isset($students[0]) ? $students[0] : auth()->user());
    $record = $record ?? (isset($records) ? $records->first() : null);
@endphp
<div class="max-w-6xl mx-auto p-6">
    <h2 class="text-2xl font-bold mb-5">Student Yearly Record</h2>

    @if(session('success'))
        <div class="bg-green-100 text-green-700 px-4 py-3 rounded-lg mb-4">{{ session('success') }}</div>
    @endif

    {{-- FORM TA TABLE ER BAIRE --}}
    <form id="yearlyForm" action="{{ route('student.yearly.store') }}" method="POST">
        @csrf
        <input type="hidden" name="student_id" value="{{ $student->student_id ?? $student->id }}">
    </form>

    <div class="bg-white shadow rounded-xl overflow-hidden overflow-x-auto">
        <table class="w-full text-sm">
            <thead class="bg-gray-100">
                <tr>
                    <th class="p-3 text-left">Student</th>
                    <th class="p-3 text-left">Year</th>
                    <th class="p-3 text-left">Total Days</th>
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
                        <div class="text-gray-500 text-xs">Roll: {{ $student->roll_no ?? $student->roll ?? $student->id }}</div>
                    </td>

                    {{-- 2. YEAR SELECT --}}
                    <td class="p-3">
                        <select form="yearlyForm" name="year" id="yearSelect" class="border rounded-lg px-2 py-1 w-24" required>
                            <option value="2025" {{ ($record->year ?? '') == '2025' ? 'selected' : '' }}>2025</option>
                            <option value="2026" {{ ($record->year ?? '') == '2026' ? 'selected' : '' }}>2026</option>
                            <option value="2027" {{ ($record->year ?? '2027') == '2027' ? 'selected' : '' }}>2027</option>
                            <option value="2028" {{ ($record->year ?? '') == '2028' ? 'selected' : '' }}>2028</option>
                        </select>
                    </td>

                    {{-- 3. TOTAL DAYS --}}
                    <td class="p-3">
                        <input form="yearlyForm" id="totalDaysInput" type="number" name="total_days" value="365" readonly class="border rounded-lg px-2 py-1 w-20 bg-gray-100">
                    </td>

                    {{-- 4. WORKING DAYS --}}
                    <td class="p-3">
                        <input form="yearlyForm" id="workingInput" type="number" name="total_working_days" value="{{ $record->total_working_days ?? 312 }}" readonly class="border rounded-lg px-2 py-1 w-20 bg-gray-100">
                    </td>

                    {{-- 5. PRESENT --}}
                    <td class="p-3">
                        <input form="yearlyForm" id="presentInput" type="number" name="total_present_days" value="{{ $record->total_present_days ?? 300 }}" class="border rounded-lg px-2 py-1 w-20" required>
                    </td>

                    {{-- 6. HOLIDAY - SUNDAY --}}
                    <td class="p-3">
                        <input form="yearlyForm" id="holidayInput" type="number" name="holiday_days" value="53" readonly class="border rounded-lg px-2 py-1 w-20 bg-gray-100">
                    </td>

                    {{-- 7. ABSENT --}}
                    <td class="p-3">
                        <input form="yearlyForm" id="absentInput" type="number" name="absent_days" value="12" readonly class="border rounded-lg px-2 py-1 w-20 bg-gray-100 text-red-600 font-semibold">
                    </td>

                    {{-- 8. LAST E ACTION --}}
                    <td class="p-3">
                        <button form="yearlyForm" type="submit" style="background:#2563eb;color:#fff;padding:8px 16px;border-radius:8px;white-space:nowrap;font-weight:600;border:none;cursor:pointer;">Save</button>
                    </td>
                </tr>
            </tbody>
        </table>
    </div>

    <a href="{{ route('student.monthly.myList') }}" class="text-blue-600 mt-4 inline-block">← Back to Monthly Record</a>
</div>

<script>
    const yearSelect = document.getElementById('yearSelect');
    const totalDaysInput = document.getElementById('totalDaysInput');
    const workingInput = document.getElementById('workingInput');
    const presentInput = document.getElementById('presentInput');
    const holidayInput = document.getElementById('holidayInput');
    const absentInput = document.getElementById('absentInput');

    function calculateYearly() {
        let year = parseInt(yearSelect.value);
        if(!year) return;
        let isLeap = (year % 4 === 0 && year % 100 !== 0) || (year % 400 === 0);
        let totalDays = isLeap ? 366 : 365;
        let sundays = 0;
        for(let m = 0; m < 12; m++) {
            let dim = new Date(year, m + 1, 0).getDate();
            for(let d = 1; d <= dim; d++) {
                if(new Date(year, m, d).getDay() === 0) sundays++;
            }
        }
        let working = totalDays - sundays;
        let present = parseInt(presentInput.value);
        if(isNaN(present)) present = working;
        let absent = working - present;
        totalDaysInput.value = totalDays;
        holidayInput.value = sundays;
        workingInput.value = working;
        absentInput.value = absent;
    }
    yearSelect.addEventListener('change', calculateYearly);
    presentInput.addEventListener('input', calculateYearly);
    calculateYearly();
</script>
@endsection