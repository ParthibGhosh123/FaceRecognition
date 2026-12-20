<?php
namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use App\Models\AbsentRecord;
use App\Models\Student;
use Illuminate\Http\Request;

class AbsentRecordController extends Controller
{
    // 1. STUDENT ER NIJER ABSENT LIST
    public function myList()
    {
        $studentId = auth()->user()->student_id ?? auth()->id();
        $student = Student::where('id', $studentId)->first() ?? auth()->user();
        $realStudentId = $student->id ?? $studentId;

        $records = AbsentRecord::with('student')
            ->where('student_id', $realStudentId)
            ->orderBy('date', 'desc')
            ->get();

        $absentDays = $records->count();
        $record = $records->first();

        return view('students.absent.index', compact('records', 'record', 'student', 'absentDays'));
    }

    // 2. SOB STUDENT ER LIST
    public function index()
    {
        $records = AbsentRecord::with('student')->orderBy('date', 'desc')->get();
        $students = Student::all();
        $absentDays = $records->count();
        $student = $students->first();
        $record = $records->first();

        return view('students.absent.index', compact('records', 'students', 'student', 'record', 'absentDays'));
    }

    // 3. CREATE PAGE
    public function create()
    {
        $students = Student::all();
        return view('absent-records.create', compact('students'));
    }

    // 4. SAVE
    public function store(Request $request)
    {
        $request->validate([
            'student_id' => 'required',
            'date' => 'required|date',
            'reason' => 'nullable|string',
            'type' => 'nullable|string',
        ]);

        $student = Student::where('id', $request->student_id)->first()
            ?? Student::where('id', auth()->id())->first();

        if (!$student) {
            return back()->with('error', 'Student paoa jay ni. students table e id = '.$request->student_id.' nei. Age Student toiri koro.');
        }

        if (date('w', strtotime($request->date)) == 0) {
            return back()->with('error', 'Sunday Holiday! Absent hobe na.');
        }

        AbsentRecord::updateOrCreate(
            [
                'student_id' => $student->id,
                'date' => $request->date,
            ],
            [
                'reason' => $request->reason ?? 'Sick',
                'type' => $request->type ?? 'Full Day',
                'month' => $request->month ?? date('m', strtotime($request->date)),
                'year' => $request->year ?? date('Y', strtotime($request->date)),
                'subject_name' => $request->subject_name ?? null,
                'note' => $request->note ?? null,
            ]
        );

        return redirect()->route('student.absent.myList')->with('success', 'Absent Record Saved');
    }

    // 5. DELETE - id na, absent_id hobe
    public function destroy($id)
    {
        AbsentRecord::where('absent_id', $id)->delete();

        return back()->with('success', 'Delete Hoye Geche');
    }

    // 6. UPDATE / ACTION SAVE
    public function update(Request $request, $id)
    {
        AbsentRecord::where('absent_id', $id)
            ->update([
                'reason' => $request->reason ?? 'Sick',
                'type' => $request->type ?? 'Full Day',
            ]);

        return back()->with('success', 'Save Hoye Geche');
    }
}