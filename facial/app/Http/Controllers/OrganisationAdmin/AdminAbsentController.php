<?php
namespace App\Http\Controllers\OrganisationAdmin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Carbon\Carbon;
use App\Models\AdminAbsentReason;
use App\Models\AdminAbsentApplication;
use App\Models\AdminAbsentApproval;
use App\Models\AdminAbsentRecords;
use App\Models\AdminAbsentMonthlySummary;
use App\Models\AdminMonthlyAttendance;

class AdminAbsentController extends Controller
{
    public function index(Request $request)
    {
        $month_year = $request->month_year ?? Carbon::now()->format('Y-m');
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

        $reasons = AdminAbsentReason::all();
        $records = AdminAbsentRecords::with('reason')->where('admin_id',$admin_id)->where('absent_date','like',$month_year.'%')->get();
        $applications = AdminAbsentApplication::with('reason','approval')->where('admin_id',$admin_id)->get();
        $summary = AdminAbsentMonthlySummary::where('admin_id',$admin_id)->where('month_year',$month_year)->first();

        // *** FIX - Monthly te save kora thakle setai dekhabe ***
        $saved = AdminMonthlyAttendance::where('admin_id',$admin_id)->where('month_year',$month_year)->first();
        if($saved && ($saved->present_days > 0 || $saved->absent_days > 0)){
            $present_days = $saved->present_days;
            $absent_days = $saved->absent_days;
        } else {
            $absent_days = $records->count();
            $present_days = $working_days - $absent_days;
        }

        // Present theke Absent sob somoy hisab - 27 - 25 = 2
        $absent_days = $working_days - $present_days;

        $events = $records->map(function($r){
            return ['title'=>'Absent - '.($r->reason->reason_name ?? ''), 'date'=>$r->absent_date, 'color'=>'red'];
        });

        return view('organisationAdmin.Adminabsent.index', compact('month_year','month','year','month_days','holiday','working_days','present_days','absent_days','reasons','records','applications','summary','events','admin_id','adminName'));
    }

    public function create()
    {
        $reasons = AdminAbsentReason::all();
        return view('organisationAdmin.Adminabsent.create', compact('reasons'));
    }

    public function store(Request $request)
    {
        // 1. Index theke Present / Absent Save
        if($request->has('present_days')){
            $request->validate(['admin_id'=>'required']);
            $month_year = $request->month_year ?? Carbon::now()->format('Y-m');
            [$year,$month] = explode('-',$month_year);
            $month_days = cal_days_in_month(CAL_GREGORIAN,(int)$month,(int)$year);
            $holiday = 0;
            for($d=1;$d<=$month_days;$d++){
                if(Carbon::create($year,$month,$d)->isSunday()) $holiday++;
            }
            $working = $month_days - $holiday;
            $present = (int)$request->present_days;
            $absent = $working - $present;

            AdminMonthlyAttendance::updateOrCreate(
                ['admin_id'=>$request->admin_id,'month_year'=>$month_year],
                ['total_days'=>$working,'present_days'=>$present,'absent_days'=>$absent]
            );

            AdminAbsentMonthlySummary::updateOrCreate(
                ['admin_id'=>$request->admin_id,'month_year'=>$month_year],
                ['total_absent'=>$absent,'total_approved'=>$absent]
            );

            return redirect()->route('admin.absent.myList', ['month_year'=>$month_year])->with('success','Absent Saved! Present '.$present.' / Absent '.$absent);
        }

        // 2. Create theke Apply Absent
        $request->validate(['admin_id'=>'required','reason_id'=>'required','absent_date'=>'required|date']);
        $app = AdminAbsentApplication::create($request->only(['admin_id','reason_id','absent_date','end_date','reason_text']));
        AdminAbsentApproval::create(['application_id'=>$app->id,'status'=>'Pending']);
        return redirect()->route('admin.absent.myList')->with('success','Absent Application Sent!');
    }

    public function approve(Request $request, $id)
    {
        $app = AdminAbsentApplication::findOrFail($id);
        $app->update(['status'=>$request->status]);
        AdminAbsentApproval::where('application_id',$id)->update([
            'status'=>$request->status,
            'approved_by'=>auth()->id(),
            'remarks'=>$request->remarks,
            'approved_at'=>Carbon::now()
        ]);
        if($request->status=='Approved'){
            AdminAbsentRecords::firstOrCreate([
                'admin_id'=>$app->admin_id,
                'absent_date'=>$app->absent_date,
            ],[
                'application_id'=>$app->id,
                'reason_id'=>$app->reason_id,
                'status'=>'Absent'
            ]);
            $month_year = Carbon::parse($app->absent_date)->format('Y-m');
            $total = AdminAbsentRecords::where('admin_id',$app->admin_id)->where('absent_date','like',$month_year.'%')->count();
            AdminAbsentMonthlySummary::updateOrCreate(
                ['admin_id'=>$app->admin_id,'month_year'=>$month_year],
                ['total_absent'=>$total,'total_approved'=>$total]
            );
        }
        return back()->with('success','Approval Done!');
    }

    public function destroy($id)
    {
        AdminAbsentRecords::where('id',$id)->delete();
        return back()->with('success','Deleted!');
    }
}