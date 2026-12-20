@extends('layouts.app')
@section('content')
<div class="max-w-xl mx-auto p-6">
    <h2 class="text-2xl font-bold mb-4">Add Monthly Record</h2>

    <form action="{{ route('student.monthly.store') }}" method="POST" class="bg-white shadow rounded-xl p-6 space-y-4">
        @csrf

        {{-- 1. FIRST E STUDENT NAME --}}
        <div>
            <label class="font-semibold">Student</label>
            <select name="student_id" class="w-full border rounded-lg px-3 py-2 mt-1" required>
                @foreach($students as $student)
                    <option value="{{ $student->id }}">{{ $student->name ?? $student->id }}</option>
                @endforeach
            </select>
        </div>

        <div class="grid grid-cols-2 gap-4">
            {{-- 2. MONTH --}}
            <div>
                <label class="font-semibold">Month</label>
                <select name="month" id="month" class="w-full border rounded-lg px-3 py-2 mt-1" required>
                    <option value="January" selected>January</option>
                    <option value="February">February</option>
                    <option value="March">March</option>
                    <option value="April">April</option>
                    <option value="May">May</option>
                    <option value="June">June</option>
                    <option value="July">July</option>
                    <option value="August">August</option>
                    <option value="September">September</option>
                    <option value="October">October</option>
                    <option value="November">November</option>
                    <option value="December">December</option>
                </select>
            </div>

            {{-- 3. YEAR SELECT --}}
            <div>
                <label class="font-semibold">Year</label>
                <select name="year" id="year" class="w-full border rounded-lg px-3 py-2 mt-1" required>
                    <option value="2025">2025</option>
                    <option value="2026">2026</option>
                    <option value="2027" selected>2027</option>
                    <option value="2028">2028</option>
                </select>
            </div>
        </div>

        <div class="grid grid-cols-2 gap-4">
            {{-- 4. MONTH DAYS - 31 --}}
            <div>
                <label class="font-semibold">Month Days</label>
                <input type="number" name="total_days" id="total_days" value="31" readonly class="w-full border rounded-lg px-3 py-2 mt-1 bg-gray-100">
            </div>
            {{-- 7. HOLIDAY - 5 --}}
            <div>
                <label class="font-semibold">Holiday (Sunday)</label>
                <input type="number" name="holiday_days" id="holiday_days" value="5" readonly class="w-full border rounded-lg px-3 py-2 mt-1 bg-gray-100">
            </div>
        </div>

        <div class="grid grid-cols-2 gap-4">
            {{-- 5. WORKING DAYS - 26 --}}
            <div>
                <label class="font-semibold">Working Days</label>
                <input type="number" name="total_working_days" id="total_working_days" value="26" readonly class="w-full border rounded-lg px-3 py-2 mt-1 bg-gray-100">
            </div>
            {{-- 8. ABSENT - 2 --}}
            <div>
                <label class="font-semibold">Absent Days</label>
                <input type="number" name="absent_days" id="absent_days" value="2" min="0" class="w-full border rounded-lg px-3 py-2 mt-1" required>
            </div>
        </div>

        {{-- 6. PRESENT - 24 --}}
        <div>
            <label class="font-semibold">Present Days</label>
            <input type="number" name="total_present_days" id="total_present_days" value="24" readonly class="w-full border rounded-lg px-3 py-2 mt-1 bg-gray-100">
        </div>

        <button class="bg-blue-600 text-white px-5 py-2 rounded-lg">Save</button>
        <a href="{{ route('student.monthly.myList') }}" class="bg-gray-200 px-5 py-2 rounded-lg">Back</a>
    </form>
</div>

<script>
const months = ["January","February","March","April","May","June","July","August","September","October","November","December"];

function calculate() {
    let monthName = document.getElementById('month').value;
    let year = parseInt(document.getElementById('year').value);
    let absent = parseInt(document.getElementById('absent_days').value) || 0;

    if(!monthName || !year) return;

    let monthIndex = months.indexOf(monthName);
    // Month Days -> January 2027 = 31
    let totalDays = new Date(year, monthIndex + 1, 0).getDate();

    // Sunday guno -> January 2027 = 3,10,17,24,31 = 5 ta
    let sundays = 0;
    for(let d = 1; d <= totalDays; d++) {
        if(new Date(year, monthIndex, d).getDay() === 0) sundays++;
    }

    // Working -> 31 - 5 = 26
    let workingDays = totalDays - sundays;
    // Present -> 26 - 2 = 24
    let present = workingDays - absent;

    document.getElementById('total_days').value = totalDays;
    document.getElementById('holiday_days').value = sundays;
    document.getElementById('total_working_days').value = workingDays;
    document.getElementById('total_present_days').value = present;
}

document.getElementById('month').addEventListener('change', calculate);
document.getElementById('year').addEventListener('change', calculate);
document.getElementById('absent_days').addEventListener('input', calculate);
calculate();
</script>
@endsection