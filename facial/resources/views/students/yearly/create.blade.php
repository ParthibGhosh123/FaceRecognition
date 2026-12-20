{{-- resources/views/yearly-records/create.blade.php --}}
@extends('layouts.app')

@section('content')
<div class="max-w-3xl mx-auto px-4 py-6">
    <h2 class="text-2xl font-bold mb-5">New Yearly Record Add Korun</h2>

    <form action="{{ route('yearly-records.store') }}" method="POST" class="bg-white shadow rounded-xl p-6 space-y-4">
        @csrf

        {{-- 1. FIRST E STUDENT --}}
        <div>
            <label class="font-semibold">Student Select Korun</label>
            <select name="student_id" class="w-full border rounded-lg px-3 py-2 mt-1" required>
                <option value="">-- Select Student --</option>
                @foreach($students as $student)
                    <option value="{{ $student->id }}">{{ $student->name }} - Roll {{ $student->roll_no ?? $student->roll }} ({{ $student->class ?? '' }})</option>
                @endforeach
            </select>
        </div>

        <div class="grid grid-cols-2 gap-4">
            {{-- 2. ACADEMIC YEAR SELECT --}}
            <div>
                <label class="font-semibold">Academic Year</label>
                <select name="academic_year" id="academic_year" class="w-full border rounded-lg px-3 py-2 mt-1" required>
                    <option value="2025-26">2025-26</option>
                    <option value="2026-27" selected>2026-27</option>
                    <option value="2027-28">2027-28</option>
                </select>
                {{-- Controller er jonno year - 2026-27 mane 2027 --}}
                <input type="hidden" name="year" id="year" value="2027">
            </div>
            <div>
                <label class="font-semibold">Class</label>
                <input type="text" name="class" placeholder="e.g. X" class="w-full border rounded-lg px-3 py-2 mt-1" required>
            </div>
        </div>

        <div class="grid grid-cols-3 gap-4">
            {{-- 3. TOTAL DAYS - 365 --}}
            <div>
                <label class="font-semibold">Total Days</label>
                <input type="number" name="total_days" id="total_days" value="365" readonly class="w-full border rounded-lg px-3 py-2 mt-1 bg-gray-100">
            </div>
            {{-- 4. HOLIDAY - SUNDAY 53 --}}
            <div>
                <label class="font-semibold">Holiday (Sunday)</label>
                <input type="number" name="holiday_days" id="holiday_days" value="53" readonly class="w-full border rounded-lg px-3 py-2 mt-1 bg-gray-100">
            </div>
            {{-- 5. WORKING DAYS - 312 --}}
            <div>
                <label class="font-semibold">Working Days</label>
                <input type="number" name="total_working_days" id="total_working_days" value="312" readonly class="w-full border rounded-lg px-3 py-2 mt-1 bg-gray-100">
            </div>
        </div>

        <div class="grid grid-cols-3 gap-4">
            {{-- 6. ABSENT --}}
            <div>
                <label class="font-semibold">Absent Days</label>
                <input type="number" name="absent_days" id="absent_days" value="0" min="0" class="w-full border rounded-lg px-3 py-2 mt-1" required>
            </div>
            {{-- 7. PRESENT --}}
            <div>
                <label class="font-semibold">Present Days</label>
                <input type="number" name="present_days" id="present_days" value="312" readonly class="w-full border rounded-lg px-3 py-2 mt-1 bg-gray-100">
                <input type="hidden" name="total_present_days" id="total_present_days" value="312">
            </div>
            <div>
                <label class="font-semibold">Result</label>
                <select name="result" class="w-full border rounded-lg px-3 py-2 mt-1">
                    <option value="Pass">Pass</option>
                    <option value="Fail">Fail</option>
                    <option value="Promoted">Promoted</option>
                </select>
            </div>
        </div>

        <div>
            <label class="font-semibold">Remarks</label>
            <textarea name="remarks" rows="2" class="w-full border rounded-lg px-3 py-2 mt-1"></textarea>
        </div>

        <div class="flex gap-2">
            <button class="bg-blue-600 text-white px-5 py-2 rounded-lg">Save</button>
            <a href="{{ route('yearly-records.index') }}" class="bg-gray-200 px-5 py-2 rounded-lg">Cancel</a>
        </div>
    </form>
</div>

<script>
function calculateYearly() {
    let academicYear = document.getElementById('academic_year').value; // 2026-27
    let parts = academicYear.split('-');
    let startYear = parseInt(parts[0]); // 2026
    let endYear = parseInt('20' + parts[1]); // 2027

    // Academic Year = April 2026 to March 2027 = 365 din
    // Sunday guno April 2026 - March 2027
    let totalDays = 0;
    let sundays = 0;

    // April to Dec - startYear
    for(let m = 3; m <= 11; m++) {
        let dim = new Date(startYear, m + 1, 0).getDate();
        totalDays += dim;
        for(let d = 1; d <= dim; d++) {
            if(new Date(startYear, m, d).getDay() === 0) sundays++;
        }
    }
    // Jan to March - endYear
    for(let m = 0; m <= 2; m++) {
        let dim = new Date(endYear, m + 1, 0).getDate();
        totalDays += dim;
        for(let d = 1; d <= dim; d++) {
            if(new Date(endYear, m, d).getDay() === 0) sundays++;
        }
    }

    let working = totalDays - sundays; // 365 - 53 = 312
    let absent = parseInt(document.getElementById('absent_days').value) || 0;
    let present = working - absent;

    document.getElementById('year').value = endYear;
    document.getElementById('total_days').value = totalDays;
    document.getElementById('holiday_days').value = sundays;
    document.getElementById('total_working_days').value = working;
    document.getElementById('present_days').value = present;
    document.getElementById('total_present_days').value = present;
}

document.getElementById('academic_year').addEventListener('change', calculateYearly);
document.getElementById('absent_days').addEventListener('input', calculateYearly);
calculateYearly();
</script>
@endsection