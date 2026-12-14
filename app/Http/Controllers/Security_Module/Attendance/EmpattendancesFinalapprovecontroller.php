<?php

namespace App\Http\Controllers\Security_Module\Attendance;

use App\Http\Controllers\Controller;
use App\Security_module\Customer;
use App\Security_module\Customerbranch;
use App\Security_module\Empattendances;
use App\Security_module\empattendances_location;
use App\employeeWorkRate;
use App\Security_module\Subregion;
use Illuminate\Http\Request;
use Yajra\Datatables\Facades\Datatables;
use Carbon\Carbon;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

use Illuminate\Support\Facades\Gate;


class EmpattendancesFinalapprovecontroller extends Controller
{
    public function index()
    {
        $subregions = Subregion::orderBy('id', 'asc')
        ->whereIn('subregions.status', [1, 2])
        ->where('subregions.approve_status', 1)
        ->get();


       
        return view('Security.EmployeeAttendance.attendancefinalapprove'  ,compact('subregions','permission_level1','permission_level2','permission_level3','userPermissions'));
    }


    public function approve(Request $request) {

        $selectedRowIds = $request->input('recordID');
        $selectedmonth = $request->input('selectedmonth');

        $carbonDate = Carbon::parse($selectedmonth);
                
        $year = $carbonDate->year;
        $month = $carbonDate->month;

        $current_date_time = Carbon::now()->toDateTimeString();

        foreach ($selectedRowIds as $row) {


                $empid = $row['empid'];
                $epfno = $row['epfno'];
                $totalworkdays = $row['totalworkdays'];
                $totalleaves = $row['totalleaves'];
                $totalabsent = $row['totalabsent'];
                $totalextra = $row['totalextra'];
                $totalshifthours = $row['totalshifthours'];
                $totalsaturdayshifts = $row['totalsaturdayshifts'];
                $totalspecialdaysshifts = $row['totalspecialdaysshifts'];


 
             $normalottotal =  $totalworkdays * 3;
             $saturdayottotal = $totalsaturdayshifts * 3;
             $tribleottotal = $totalspecialdaysshifts * 3;



                $employeeWorkRate = employeeWorkRate::where('emp_id', $empid)
                ->where('work_month', $month)
                ->where('work_year', $year)
                ->first();

                if ($employeeWorkRate) {

                    $recordId = $employeeWorkRate->id;
                    $workDays = $employeeWorkRate->work_days;
                    $leaveDays = $employeeWorkRate->leave_days;
                    $absentDays = $employeeWorkRate->nopay_days;
                    $notmalot = $employeeWorkRate->normal_rate_otwork_hrs;
                    $doubleot = $employeeWorkRate->double_rate_otwork_hrs;
                    $saturdayot = $employeeWorkRate->saturday_ot;
                    $tribleot = $employeeWorkRate->trible_ot;
                    $extraot = $employeeWorkRate->extra_ot;

                    $totalnewworkdays =  $workDays + $totalworkdays;
                    $totalnewleaves =  $leaveDays + $totalleaves;
                    $totalnewabsent =  $absentDays + $totalabsent;
                    $totalnewnormalhours =  $notmalot + $normalottotal;

                    $totalsaturday =  $saturdayot + $saturdayottotal;
                    $totaltriple =  $tribleot + $tribleottotal;
                    $totalextraot =  $extraot + $totalextra;

                    employeeWorkRate::where('id',  $recordId)->update([
                        'work_days' => $totalnewworkdays,
                        'leave_days' => $totalnewleaves,
                        'nopay_days' => $totalnewabsent,
                        // 'special_work_days' => $totalspecialdaysshifts,
                        'normal_rate_otwork_hrs' => $totalnewnormalhours,
                        'double_rate_otwork_hrs' => 0,
                        // 'saturday_ot' => $totalsaturday,
                        // 'trible_ot' => $totaltriple,
                        // 'extra_ot' => $totalextraot,
                        'updated_by' => Auth::id(),
                        'updated_at' => $current_date_time,
                    ]);


                }else{
                    $empworkrate = new employeeWorkRate();
                    $empworkrate->emp_id = $empid;
                    $empworkrate->emp_etfno = $epfno;
                    $empworkrate->work_year = $year;
                    $empworkrate->work_month = $month;
                    $empworkrate->work_days = $totalworkdays;
                    $empworkrate->leave_days = $totalleaves;
                    $empworkrate->nopay_days =  $totalabsent;
                    // $empworkrate->special_work_days =  $totalspecialdaysshifts;
                    $empworkrate->normal_rate_otwork_hrs = $normalottotal;
                    $empworkrate->double_rate_otwork_hrs = 0;
                    // $empworkrate->saturday_ot = $saturdayottotal;
                    // $empworkrate->trible_ot = $tribleottotal;
                    // $empworkrate->extra_ot = $totalextra;
                    $empworkrate->created_by = Auth::id();
                    $empworkrate->updated_by = Auth::id();
                    $empworkrate->created_at = $current_date_time;
                    $empworkrate->save();
                }

        }

        return response()->json(['success' => 'Security Attendance is successfully Approved']);
    }


       

}
