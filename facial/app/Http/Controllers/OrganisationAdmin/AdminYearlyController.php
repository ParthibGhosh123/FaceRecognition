<?php
namespace App\Http\Controllers\OrganisationAdmin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Carbon\Carbon;
use App\Models\AdminMonthlyAttendance;
use App\Models\AdminAbsentRecords;
use App\Models\AdminYearlyAttendance;

class AdminYearlyController extends Controller
{
    public function index(Request $request)
    {
        $year = (int)($request->year ?? Carbon::now()->year);
        $admin_id = auth()->id() ?? $request->admin_id;
        $adminName = auth()->user()->name ?? 'Admin';

        // Year Days - 365 / 366 Leap Year
        $year_days = Carbon::create($year,1,1)->isLeapYear() ? 366 : 365;

        // Holiday = Sara bochorer Sunday - Carbon Calendar diye
        $holiday = 0;
        $start = Carbon::create($year,1,1);
        $end = Carbon::create($year,12,31);
        for($date = $start->copy(); $date->lte($end); $date->addDay()){
            if($date->isSunday()){
                $holiday++;
            }
        }
        $working_days = $year_days - $holiday;

        // Model diye - Yearly te save kora thakle setai age nibe
        $yearlySaved = AdminYearlyAttendance::where('admin_id',$admin_id)->where('year',$year)->first();

        if($yearlySaved && $yearlySaved->present_days > 0){
            $present_days = $yearlySaved->present_days;
        } else {
            // Absent - Sara bochorer AbsentRecords
            $absent_days = AdminAbsentRecords::where('admin_id',$admin_id)
                ->where('absent_date','like',$year.'%')->count();

            // Monthly te save kora thakle sekhan theke total nibe
            $monthly = AdminMonthlyAttendance::where('admin_id',$admin_id)
                ->where('month_year','like',$year.'%')->get();

            if($monthly->count() > 0){
                $absent_days = $monthly->sum('absent_days');
                $present_days = $monthly->sum('present_days');
                if($monthly->count() < 12){
                    $saved_working = $monthly->sum('total_days');
                    $present_days = $present_days + ($working_days - $saved_working - ($absent_days - $monthly->sum('absent_days')));
                    $absent_days = $monthly->sum('absent_days');
                }
            } else {
                $present_days = $working_days - $absent_days;
            }
        }

        // FIX - Present theke Absent - 313 - 311 = 2
        $absent_days = $working_days - $present_days;

        if($present_days < 0) $present_days = 0;
        if($absent_days < 0) $absent_days = 0;

        return view('organisationAdmin.Adminyearly.index', compact(
            'year','admin_id','adminName','year_days','working_days',
            'present_days','holiday','absent_days'
        ));
    }

    public function store(Request $request)
    {
        $request->validate(['admin_id'=>'required','year'=>'required']);
        $data = ['admin_id'=>$request->admin_id,'year'=>$request->year];

        $present = (int)$request->present_days;
        $working = (int)$request->working_days;
        $absent = $working - $present;

        AdminYearlyAttendance::updateOrCreate($data, [
            'total_days' => $request->total_days,
            'working_days' => $working,
            'present_days' => $present,
            'absent_days' => $absent,
            'holiday' => $request->holiday,
        ]);

        return redirect()->route('admin.yearly.myList', ['year'=>$request->year])
            ->with('success','Yearly Record Saved!');
    }

    public function create()
    {
        return view('organisationAdmin.Adminyearly.create');
    }

    public function destroy($id)
    {
        AdminYearlyAttendance::where('admin_id',$id)->delete();
        return back()->with('success','Deleted!');
    }
}