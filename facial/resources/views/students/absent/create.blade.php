{{-- resources/views/absent-records/create.blade.php --}}
@extends('layouts.app')

@section('content')
<div class="max-w-3xl mx-auto px-4 py-6">
    <h2 class="text-2xl font-bold mb-5">Absent Entry Korun</h2>

    @if(session('success'))
        <div class="bg-green-100 text-green-700 px-4 py-3 rounded-lg mb-4">{{ session('success') }}</div>
    @endif

    <form action="{{ route('absent-records.store') }}" method="POST" class="bg-white shadow rounded-xl p-6 space-y-4">
        @csrf

        {{-- 1. FIRST E STUDENT --}}
        <div>
            <label class="font-semibold">Student Select Korun</label>
            <select name="student_id" class="w-full border rounded-lg px-3 py-2 mt-1" required>
                <option value="">-- Select Student --</option>
                @foreach($students as $student)
                    <option value="{{ $student->id }}">{{ $student->name }} - Roll {{ $student->roll_no }} ({{ $student->class }})</option>
                @endforeach
            </select>
        </div>

        <div class="grid grid-cols-2 gap-4">
            {{-- 2. ABSENT DATE --}}
            <div>
                <label class="font-semibold">Absent Date</label>
                <input type="date" name="date" id="absent_date" value="{{ date('Y-m-d') }}" class="w-full border rounded-lg px-3 py-2 mt-1" required>
                <p id="month_text" class="text-xs text-gray-500 mt-1">Month: December, Year: 2026</p>
                <p id="sunday_warning" class="text-xs text-red-600 font-semibold mt-1 hidden">⚠️ Ei din ta Sunday - Holiday! Absent hobe na.</p>
                <input type="hidden" name="month" id="month_input">
                <input type="hidden" name="year" id="year_input">
            </div>

            {{-- 3. TYPE --}}
            <div>
                <label class="font-semibold">Type</label>
                <select name="type" class="w-full border rounded-lg px-3 py-2 mt-1">
                    <option value="Full Day">Full Day</option>
                    <option value="Half Day">Half Day</option>
                    <option value="Late">Late</option>
                </select>
            </div>
        </div>

        {{-- 4. REASON --}}
        <div>
            <label class="font-semibold">Reason</label>
            <select name="reason" class="w-full border rounded-lg px-3 py-2 mt-1">
                <option value="Sick">Sick / Fever</option>
                <option value="Family Issue">Family Issue</option>
                <option value="Personal">Personal</option>
                <option value="Without Information">Without Information</option>
                <option value="Other">Other</option>
            </select>
        </div>

        {{-- 5. NOTE --}}
        <div>
            <label class="font-semibold">Note / Details</label>
            <textarea name="note" rows="2" placeholder="Jodi kono extra kichu thake..." class="w-full border rounded-lg px-3 py-2 mt-1"></textarea>
        </div>

        <div class="flex gap-2">
            <button id="saveBtn" class="bg-red-600 text-white px-5 py-2 rounded-lg">Save Absent</button>
            <a href="{{ route('absent-records.index') }}" class="bg-gray-200 px-5 py-2 rounded-lg">Cancel</a>
        </div>
    </form>
</div>

<script>
    const dateInput = document.getElementById('absent_date');
    const monthText = document.getElementById('month_text');
    const warning = document.getElementById('sunday_warning');
    const saveBtn = document.getElementById('saveBtn');

    function checkDate() {
        let val = dateInput.value;
        if(!val) return;
        let d = new Date(val + 'T00:00:00');
        let monthName = d.toLocaleString('en-US', { month: 'long' });
        let year = d.getFullYear();
        let monthNum = d.getMonth() + 1;

        monthText.innerText = 'Month: ' + monthName + ', Year: ' + year;
        document.getElementById('month_input').value = monthNum;
        document.getElementById('year_input').value = year;

        // Sunday = 0
        if(d.getDay() === 0) {
            warning.classList.remove('hidden');
            saveBtn.disabled = true;
            saveBtn.classList.add('opacity-50');
            saveBtn.innerText = 'Sunday - Save Hobe Na';
        } else {
            warning.classList.add('hidden');
            saveBtn.disabled = false;
            saveBtn.classList.remove('opacity-50');
            saveBtn.innerText = 'Save Absent';
        }
    }
    dateInput.addEventListener('change', checkDate);
    checkDate();
</script>
@endsection