<?php
namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use App\Models\MonthlyAttendance;
use App\Models\Student;
use Illuminate\Http\Request;
use Carbon\Carbon;

class MonthlyRecordController extends Controller
{
    // 1. STUDENT ER NIJER MONTHLY LIST
    public function myList()
    {
        $studentId = auth()->user()->student_id ?? auth()->id();

        // Sudhu id diye khujo - user_id diye na
        $student = Student::where('id', $studentId)->first() ?? auth()->user();
        $realId = $student->id ?? $studentId;

        $records = MonthlyAttendance::with('student')
            ->where('student_id', $realId)
            ->orderBy('year', 'desc')
            ->orderBy('month', 'desc')
            ->get();

        $record = $records->first();

        return view('students.monthly.index', compact('records', 'record', 'student'));
    }

    // 2. SOB STUDENT ER LIST
    public function index()
    {
        $records = MonthlyAttendance::with('student')->orderBy('year', 'desc')->orderBy('month', 'desc')->get();
        $students = Student::all();
        $student = $students->first();
        $record = $records->first();

        return view('students.monthly.index', compact('records', 'students', 'student', 'record'));
    }

    // 3. SAVE - MONTHLY
    public function store(Request $request)
    {
        $request->validate([
            'student_id' => 'required',
            'month' => 'required|numeric',
            'year' => 'required|numeric',
        ]);

        $month = (int) $request->month;
        $year = (int) $request->year;

        // 1. Sothik Student khujo - Absent / Yearly er motoi
        $student = Student::where('id', $request->student_id)->first()
            ?? Student::where('id', auth()->id())->first();

        if (!$student) {
            return back()->with('error', 'Student paoa jay ni. students table e id = '.$request->student_id.' nei. Age Student toiri koro.');
        }

        $studentId = $student->id; // Ebar sothik students.id jabe

        // 2. Hisab - Jemon January 2027
        // Total Days = 31, Sunday = 4, Working = 27, Present theke Absent
        $totalDays = Carbon::create($year, $month, 1)->daysInMonth; // 31

        $sundays = 0;
        for ($d = 1; $d <= $totalDays; $d++) {
            if (Carbon::create($year, $month, $d)->isSunday()) {
                $sundays++;
            }
        }

        $holidayDays = (int) ($request->holiday_days ?? $sundays); // 4 / 5
        $workingDays = (int) ($request->total_working_days ?? ($totalDays - $holidayDays)); // 27
        $presentDays = (int) ($request->total_present_days ?? $workingDays);
        $absentDays = $workingDays - $presentDays;

        MonthlyAttendance::updateOrCreate(
            [
                'student_id' => $studentId,
                'month' => $month,
                'year' => $year,
            ],
            [
                'total_days' => $totalDays, // 31
                'total_working_days' => $workingDays, // 27
                'total_present_days' => $presentDays,
                'holiday_days' => $holidayDays, // 4
                'total_absent_days' => $absentDays,
                'absent_days' => $absentDays,
            ]
        );

        return redirect()->route('student.monthly.myList')->with('success', 'Monthly Record Save Hoye Geche');
    }

    // 4. DELETE
    public function destroy($id)
    {
        MonthlyAttendance::where('id', $id)
            ->orWhere('monthly_id', $id)
            ->delete();

        return back()->with('success', 'Deleted');
    }
}