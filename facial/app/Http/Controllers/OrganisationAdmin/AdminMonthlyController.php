<?php
namespace App\Http\Controllers\OrganisationAdmin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Carbon\Carbon;
use App\Models\AdminMonthlyAttendance;
use App\Models\AdminMonthlySalary;
use App\Models\AdminMonthlyLeave;
use App\Models\AdminMonthlyPerformance;
use App\Models\AdminMonthlySummary;
use App\Models\AdminAbsentRecords;

class AdminMonthlyController extends Controller
{
    public function index(Request $request)
    {
        if($request->month && $request->year){
            $month_year = $request->year.'-'.str_pad($request->month,2,'0',STR_PAD_LEFT);
        } else {
            $month_year = $request->month_year ?? Carbon::now()->format('Y-m');
        }

        [$year, $month] = explode('-', $month_year);
        $month = (int)$month;
        $year = (int)$year;

        $admin_id = auth()->id() ?? $request->admin_id;
        $adminName = auth()->user()->name ?? 'Admin';

        $month_days = cal_days_in_month(CAL_GREGORIAN, $month, $year);
        $holiday = 0;
        for($d=1; $d<=$month_days; $d++){
            if(Carbon::create($year,$month,$d)->isSunday()){
                $holiday++;
            }
        }
        $working_days = $month_days - $holiday;

        $attendance = AdminMonthlyAttendance::where('admin_id',$admin_id)->where('month_year',$month_year)->first();
        $salary = AdminMonthlySalary::where('admin_id',$admin_id)->where('month_year',$month_year)->first();
        $leave = AdminMonthlyLeave::where('admin_id',$admin_id)->where('month_year',$month_year)->first();
        $performance = AdminMonthlyPerformance::where('admin_id',$admin_id)->where('month_year',$month_year)->first();
        $summary = AdminMonthlySummary::where('admin_id',$admin_id)->where('month_year',$month_year)->first();

        // Absent 2 / Present 24 Hisab
        $absent_days = AdminAbsentRecords::where('admin_id',$admin_id)
            ->where('absent_date','like',$month_year.'%')->count();

        if($attendance && $attendance->absent_days > 0){
            $absent_days = $attendance->absent_days;
        }

        $present_days = $working_days - $absent_days;

        if($attendance && $attendance->present_days > 0){
            $present_days = $attendance->present_days;
            $absent_days = $working_days - $present_days;
        }

        $calendar = [];
        for($d=1; $d<=$month_days; $d++){
            $date = Carbon::create($year,$month,$d);
            $calendar[] = ['date'=>$date->toDateString(),'day'=>$date->format('D')];
        }

        return view('organisationAdmin.Adminmonthly.index', compact('month_year','month','year','month_days','holiday','working_days','present_days','absent_days','attendance','salary','leave','performance','summary','calendar','admin_id','adminName'));
    }

    public function create()
    {
        return view('organisationAdmin.Adminmonthly.create');
    }

    public function store(Request $request)
    {
        $request->validate(['admin_id'=>'required','month_year'=>'required']);
        $data = $request->only(['admin_id','month_year']);

        AdminMonthlyAttendance::updateOrCreate($data, $request->only(['total_days','present_days','absent_days']));
        AdminMonthlySalary::updateOrCreate($data, $request->only(['base_salary','bonus','deduction','net_salary']));
        AdminMonthlyLeave::updateOrCreate($data, $request->only(['casual_leave','sick_leave','total_leave']));
        AdminMonthlyPerformance::updateOrCreate($data, $request->only(['rating','remarks']));
        AdminMonthlySummary::updateOrCreate($data, $request->only(['present_days','absent_days','total_salary']));

        return redirect()->route('admin.monthly.myList')->with('success','Monthly Record Saved!');
    }

    public function destroy($id)
    {
        AdminMonthlyAttendance::where('admin_id',$id)->delete();
        AdminMonthlySalary::where('admin_id',$id)->delete();
        AdminMonthlyLeave::where('admin_id',$id)->delete();
        AdminMonthlyPerformance::where('admin_id',$id)->delete();
        AdminMonthlySummary::where('admin_id',$id)->delete();
        return back()->with('success','Deleted!');
    }
}