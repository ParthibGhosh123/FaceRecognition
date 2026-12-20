@extends('layouts.app')
@section('content')
@php
    $student = $student ?? (isset($students[0]) ? $students[0] : auth()->user());
    $absentDays = $absentDays ?? (isset($records) ? $records->count() : 0);
@endphp
<div class="max-w-6xl mx-auto p-6">
    <h2 class="text-2xl font-bold mb-5">Student Absent Record</h2>

    @if(session('success'))
        <div class="bg-green-100 text-green-700 px-4 py-3 rounded-lg mb-4">{{ session('success') }}</div>
    @endif
    @if(session('error'))
        <div class="bg-red-100 text-red-700 px-4 py-3 rounded-lg mb-4">{{ session('error') }}</div>
    @endif

    <div class="bg-red-50 border border-red-200 rounded-xl p-4 mb-4 flex justify-between">
        <div>
            <div class="font-semibold">{{ $student->name ?? 'Ramesh Das' }}</div>
            <div class="text-gray-500 text-xs">Roll: {{ $student->roll_no ?? $student->roll ?? $student->id }}</div>
        </div>
        <div class="text-right">
            <div class="text-xs text-gray-500">Total Absent</div>
            <div class="text-2xl font-bold text-red-600">{{ $absentDays }} days</div>
        </div>
    </div>

    <form id="absentForm" action="{{ route('student.absent.store') }}" method="POST">
        @csrf
        <input type="hidden" name="student_id" value="{{ $student->student_id ?? $student->id }}">
        <input type="hidden" name="month" id="monthInput" value="12">
        <input type="hidden" name="year" id="yearInput" value="2026">
    </form>

    <div class="bg-white shadow rounded-xl overflow-hidden overflow-x-auto">
        <table class="w-full text-sm">
            <thead class="bg-gray-100">
                <tr>
                    <th class="p-3 text-left">Student</th>
                    <th class="p-3 text-left">Date</th>
                    <th class="p-3 text-left">Month</th>
                    <th class="p-3 text-left">Reason</th>
                    <th class="p-3 text-left">Type</th>
                    <th class="p-3 text-left">Action</th>
                </tr>
            </thead>
            <tbody>
                <tr class="border-t bg-blue-50">
                    <td class="p-3">
                        <div class="font-semibold">{{ $student->name ?? 'Ramesh Das' }}</div>
                        <div class="text-gray-500 text-xs">Roll: {{ $student->roll_no ?? $student->id }}</div>
                    </td>
                    <td class="p-3">
                        <input form="absentForm" type="date" name="date" id="absentDate" value="{{ date('Y-m-d') }}" class="border rounded-lg px-2 py-1" required>
                    </td>
                    <td class="p-3">
                        <input type="text" id="monthText" readonly class="border rounded-lg px-2 py-1 w-28 bg-gray-100" value="December">
                    </td>
                    <td class="p-3">
                        <select form="absentForm" name="reason" class="border rounded-lg px-2 py-1 w-36">
                            <option value="Sick">Sick / Fever</option>
                            <option value="Family Issue">Family Issue</option>
                            <option value="Personal">Personal</option>
                            <option value="Without Information">Without Info</option>
                            <option value="Other">Other</option>
                        </select>
                    </td>
                    <td class="p-3">
                        <select form="absentForm" name="type" class="border rounded-lg px-2 py-1 w-28">
                            <option value="Full Day">Full Day</option>
                            <option value="Half Day">Half Day</option>
                            <option value="Late">Late</option>
                        </select>
                    </td>
                    <td class="p-3">
                        <button form="absentForm" type="submit" id="saveBtn" style="background:#dc2626;color:#fff;padding:8px 16px;border-radius:8px;white-space:nowrap;font-weight:600;border:none;cursor:pointer;">Save</button>
                    </td>
                </tr>

                @if(isset($records) && $records->count() > 0)
                    @foreach($records as $r)
                    <form id="updateForm{{ $r->absent_id }}" action="{{ route('student.absent.update', $r->absent_id) }}" method="POST">
                        @csrf @method('PUT')
                    </form>
                    <tr class="border-t">
                        <td class="p-3">
                            <div class="font-semibold">{{ $r->student->name ?? $student->name }}</div>
                            <div class="text-gray-500 text-xs">Roll: {{ $r->student->roll_no ?? '' }}</div>
                        </td>
                        <td class="p-3">{{ \Carbon\Carbon::parse($r->date)->format('d-m-Y') }}</td>
                        <td class="p-3">{{ \Carbon\Carbon::parse($r->date)->format('F Y') }}</td>
                        <td class="p-3">
                            <select form="updateForm{{ $r->absent_id }}" name="reason" class="border rounded-lg px-2 py-1 w-36">
                                <option value="Sick" {{ $r->reason == 'Sick' ? 'selected' : '' }}>Sick / Fever</option>
                                <option value="Family Issue" {{ $r->reason == 'Family Issue' ? 'selected' : '' }}>Family Issue</option>
                                <option value="Personal" {{ $r->reason == 'Personal' ? 'selected' : '' }}>Personal</option>
                                <option value="Without Information" {{ $r->reason == 'Without Information' ? 'selected' : '' }}>Without Info</option>
                                <option value="Other" {{ $r->reason == 'Other' ? 'selected' : '' }}>Other</option>
                            </select>
                        </td>
                        <td class="p-3">
                            <select form="updateForm{{ $r->absent_id }}" name="type" class="border rounded-lg px-2 py-1 w-28">
                                <option value="Full Day" {{ $r->type == 'Full Day' ? 'selected' : '' }}>Full Day</option>
                                <option value="Half Day" {{ $r->type == 'Half Day' ? 'selected' : '' }}>Half Day</option>
                                <option value="Late" {{ $r->type == 'Late' ? 'selected' : '' }}>Late</option>
                            </select>
                        </td>
                        <td class="p-3">
                            <button form="updateForm{{ $r->absent_id }}" type="submit" style="background:#16a34a;color:#fff;padding:6px 14px;border-radius:8px;font-size:12px;font-weight:600;border:none;cursor:pointer;">Save</button>
                        </td>
                    </tr>
                    @endforeach
                @else
                    <tr class="border-t">
                        <td colspan="6" class="p-3 text-center text-gray-500">Ekhono kono Absent nei. Upor e Date diye Save koro.</td>
                    </tr>
                @endif
            </tbody>
        </table>
    </div>

    <a href="{{ route('student.monthly.myList') }}" class="text-blue-600 mt-4 inline-block">← Back to Monthly Record</a>
</div>

<script>
    const dateInput = document.getElementById('absentDate');
    const monthText = document.getElementById('monthText');
    const monthInput = document.getElementById('monthInput');
    const yearInput = document.getElementById('yearInput');
    const saveBtn = document.getElementById('saveBtn');
    function updateMonth() {
        if(!dateInput.value) return;
        let d = new Date(dateInput.value + 'T00:00:00');
        monthText.value = d.toLocaleString('en-US', { month: 'long' });
        monthInput.value = d.getMonth() + 1;
        yearInput.value = d.getFullYear();
        if(d.getDay() === 0) {
            saveBtn.disabled = true;
            saveBtn.style.opacity = '0.5';
            saveBtn.innerText = 'Sunday';
        } else {
            saveBtn.disabled = false;
            saveBtn.style.opacity = '1';
            saveBtn.innerText = 'Save';
        }
    }
    dateInput.addEventListener('change', updateMonth);
    updateMonth();
</script>
@endsection