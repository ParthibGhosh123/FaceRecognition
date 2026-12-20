<?php
namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use App\Models\YearlyAttendance;
use App\Models\MonthlyAttendance;
use App\Models\Student;
use Illuminate\Http\Request;
use Carbon\Carbon;

class YearlyRecordController extends Controller
{
    // 1. STUDENT ER NIJER YEARLY LIST
    public function myList(Request $request)
    {
        $studentId = auth()->user()->student_id ?? auth()->id();
        $year = (int)($request->year ?? Carbon::now()->year);

        $student = Student::where('id', $studentId)->first() ?? auth()->user();
        $realId = $student->id ?? $studentId;

        $records = YearlyAttendance::with('student')
            ->where('student_id', $realId)
            ->orderBy('year', 'desc')
            ->get();

        $record = $records->first();

        // Carbon Calendar diye Year hisab
        $year_days = Carbon::create($year,1,1)->isLeapYear() ? 366 : 365;

        $holiday = 0;
        $start = Carbon::create($year,1,1);
        $end = Carbon::create($year,12,31);
        for($date = $start->copy(); $date->lte($end); $date->addDay()){
            if($date->isSunday()){
                $holiday++;
            }
        }
        $working_days = $year_days - $holiday;

        // Monthly theke Present / Absent jog
        $monthly = MonthlyAttendance::where('student_id',$realId)
            ->where('year',$year)->get();

        if($monthly->count() > 0){
            $present_days = $monthly->sum('total_present_days');
            $absent_days = $monthly->sum('total_absent_days');
            // Jodi sob mas save na thake, baki ta auto
            if($monthly->count() < 12){
                $present_days = $present_days + ($working_days - $monthly->sum('total_working_days') - $absent_days + $monthly->sum('total_absent_days'));
                // Present theke Absent abar hisab
                $absent_days = $working_days - $present_days;
            }
        } elseif($record){
            $present_days = $record->total_present_days ?? $record->present_days ?? 0;
            $absent_days = $working_days - $present_days;
        } else {
            $present_days = $working_days;
            $absent_days = 0;
        }

        // FIX - 313 - 311 = 2
        $absent_days = $working_days - $present_days;
        if($present_days < 0) $present_days = 0;
        if($absent_days < 0) $absent_days = 0;

        return view('students.yearly.index', compact(
            'records','record','student','year','year_days','working_days',
            'present_days','holiday','absent_days'
        ));
    }

    // 2. SOB STUDENT ER LIST
    public function index(Request $request)
    {
        $year = (int)($request->year ?? Carbon::now()->year);
        $records = YearlyAttendance::with('student')->orderBy('year','desc')->get();
        $students = Student::all();
        $student = $students->first();
        $record = $records->first();

        $year_days = Carbon::create($year,1,1)->isLeapYear() ? 366 : 365;
        $holiday = 0;
        for($m=1;$m<=12;$m++){
            $md = cal_days_in_month(CAL_GREGORIAN,$m,$year);
            for($d=1;$d<=$md;$d++){
                if(Carbon::create($year,$m,$d)->isSunday()) $holiday++;
            }
        }
        $working_days = $year_days - $holiday;
        $present_days = $record->total_present_days ?? $working_days;
        $absent_days = $working_days - $present_days;

        return view('students.yearly.index', compact(
            'records','students','student','record','year','year_days',
            'working_days','present_days','holiday','absent_days'
        ));
    }

    // 3. SAVE - YEARLY
    public function store(Request $request)
    {
        $request->validate([
            'student_id' => 'required',
            'year' => 'required|numeric',
        ]);

        $year = (int)$request->year;

        $student = Student::where('id', $request->student_id)->first()
            ?? Student::where('id', auth()->id())->first();

        if(!$student){
            return back()->with('error','Student paoa jay ni. students table e id = '.$request->student_id.' nei.');
        }
        $studentId = $student->id;

        // Hisab - 2027 er moto
        // Year Days = 365, Sunday = 52, Working = 313, Present theke Absent
        $year_days = Carbon::create($year,1,1)->isLeapYear() ? 366 : 365;

        $holiday = 0;
        $start = Carbon::create($year,1,1);
        $end = Carbon::create($year,12,31);
        for($date = $start->copy(); $date->lte($end); $date->addDay()){
            if($date->isSunday()) $holiday++;
        }

        $working_days = (int)($request->total_working_days ?? ($year_days - $holiday)); // 313
        $present_days = (int)($request->total_present_days ?? $request->present_days ?? $working_days); // 311
        $absent_days = $working_days - $present_days; // 2

        YearlyAttendance::updateOrCreate(
            [
                'student_id' => $studentId,
                'year' => $year,
            ],
            [
                'total_days' => $year_days, // 365
                'total_working_days' => $working_days, // 313
                'total_present_days' => $present_days, // 311
                'holiday_days' => $holiday, // 52
                'total_absent_days' => $absent_days, // 2
                'absent_days' => $absent_days,
            ]
        );

        return redirect()->route('student.yearly.myList', ['year'=>$year])->with('success','Yearly Record Save Hoye Geche');
    }

    // 4. DELETE
    public function destroy($id)
    {
        YearlyAttendance::where('id', $id)
            ->orWhere('yearly_id', $id)
            ->delete();

        return back()->with('success','Deleted');
    }
}