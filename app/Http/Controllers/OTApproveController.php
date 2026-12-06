<?php

namespace App\Http\Controllers;

use App\Helpers\EmployeeHelper;
use App\Helpers\UserHelper;
use App\OtApproved;
use App\Services\Opma_Daily_approvePolicy_Service;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Yajra\Datatables\Datatables;
use Carbon\Carbon;
use DateInterval;
use DateTime;

class OTApproveController extends Controller
{

     public function ot_approve(Request $request)
    {
        $permission = Auth::user()->can('ot-approve');
        if(!$permission){
            abort(403);
        }

        $appName = config('app.name');
        if($appName == 'Kaosis'){
            return view('Kosis_OTapproval.ot_approve');
        }else{
            return view('Attendent.ot_approve');
        }
        
    }

    public function get_ot_details(Request $request)
    {
        $permission = Auth::user()->can('ot-approve');
        if(!$permission){
            return response()->json(['error' => 'UnAuthorized'], 401);
        }

        $company = $request->input('company');
        $department = $request->input('department');
        $employee = $request->input('employee');
        $location = $request->input('location');
        $from_date = $request->input('from_date');
        $to_date = $request->input('to_date');


        // Get accessible employee IDs based on user access rights
        $userId = Auth::id();
        $accessibleEmployeeIds = UserHelper::getAccessibleEmployeeIds($userId);
        

        // Return empty data if no accessible employees
        if (empty($accessibleEmployeeIds)) {
            return response()->json(['ot_data' => []]);
        }

         $userCompanyIds = DB::table('user_has_companies')
            ->where('user_id', $userId)
            ->pluck('company_id')
            ->toArray();

        $userBranchIds = DB::table('user_has_companies')
            ->where('user_id', $userId)
            ->pluck('branch_id')
            ->toArray();
        
             $empQuery = DB::table('employees')
                ->select(
                    'employees.emp_id',
                    'employees.id as emp_auto_id',
                    'employees.emp_name_with_initial',
                    'employees.calling_name',
                    'employees.emp_department',
                    'employees.emp_company'
                )
                ->where('employees.ot_applicable', 1)
                ->whereIn('employees.emp_id', $accessibleEmployeeIds);

          if (!empty($department)) {
                $empQuery->where('employees.emp_department', $department);
            }

            if ($company) {
                $empQuery->where('employees.emp_company', $company);
            } elseif ($userCompanyIds) {
                $empQuery->whereIn('employees.emp_company', $userCompanyIds);
            }

            if (!empty($employee)) {
                $empQuery->where('employees.emp_id', $employee);
            }

            $employees = $empQuery->orderBy('employees.emp_id')->get();

        $ot_data = array();

        foreach ($employees as $emp) {
             $emp_id = $emp->emp_id;

             $sumQuery = DB::table('attendance_summaries')
                ->where('emp_id', $emp_id)
                ->whereNotNull('actual_in')
                ->whereNotNull('actual_out')
                ->where('status', 1)
                ->whereNull('deleted_at');

                if (!empty($location)) {
                    $sumQuery->where('location', $location);
                }
                if (!empty($userBranchIds)) {
                    $sumQuery->whereIn('location', $userBranchIds);
                }
                if (!empty($from_date)) {
                    $sumQuery->whereDate('work_date', '>=', $from_date);
                }
                if (!empty($to_date)) {
                    $sumQuery->whereDate('work_date', '<=', $to_date);
                }

                $summaries = $sumQuery->orderBy('work_date')->orderBy('actual_in')->get();
           
            foreach ($summaries as $sum) {
              
                    $date_only = Carbon::parse($sum->work_date)->format('Y-m-d');
                     $date      = $date_only . ' 00:00:00';

                     $emp_shift_id = $sum->shift_id;
                    if (empty($emp_shift_id)) {
                        continue;
                    }

                    $shiftType = DB::table('shift_types')
                        ->select('onduty_time', 'offduty_time')
                        ->where('id', $emp_shift_id)
                        ->first();

                    if (!$shiftType || empty($shiftType->onduty_time) || empty($shiftType->offduty_time)) {
                            continue;
                        }

                    $on_duty_time  = $shiftType->onduty_time;
                    $off_duty_time = $shiftType->offduty_time;

                            // get until_time if there is
                    $shift_assign = DB::table('employeeshiftdetails')
                            ->leftJoin('employeeshifts', 'employeeshiftdetails.employeeshift_id', '=', 'employeeshifts.id')
                            ->select('employeeshiftdetails.until_time')
                            ->where('employeeshiftdetails.emp_id', $emp_id)
                            ->where('employeeshiftdetails.shift_id', $emp_shift_id)
                            ->whereDate('employeeshiftdetails.date_from', '<=', $date_only)
                            ->whereDate('employeeshiftdetails.until_time', '>=', $date_only)
                            ->where('employeeshiftdetails.status', 1)
                            ->where('employeeshifts.approval_status', 1)
                            ->first();

                     $shift_until_time = $shift_assign ? $shift_assign->until_time : null;

                     $first_checkin = $sum->actual_in;
                     $lasttimestamp = $sum->actual_out;


                $ot_hours = (new \App\Attendance)->get_ot_hours_by_date(
                    $emp_id, 
                    $lasttimestamp,
                    $first_checkin,
                    $date,  
                    $on_duty_time, 
                    $off_duty_time, 
                    $emp->emp_department,
                    $emp_shift_id ,
                    $shift_until_time);
            

                if(empty(!is_array($ot_hours) || $ot_hours['ot_breakdown'])) {
                    continue;
                }

                foreach ($ot_hours['ot_breakdown'] as $breakdown) {
                    $otFrom      = Carbon::parse($breakdown['from_24']);
                    $is_approved = (new \App\OtApproved)->is_exists_in_ot_approved($emp_id, $date, $otFrom);

                    $ot_data[] = array(
                        'ot_breakdown' => $breakdown,
                        'is_approved'  => $is_approved,
                    );
                }
                
            }
        }
        return response()->json(['ot_data' => $ot_data]);
    }
	
    public function ot_approve_post(Request $request)
    {
        $permission = Auth::user()->can('ot-approve');
        if(!$permission){
            return response()->json(['error' => 'UnAuthorized'], 401);
        }

        $checked = $request->ot_data;

        foreach ($checked as $ch) {
            $data = array(
                'emp_id' => $ch['emp_id'],
                'date' => $ch['date'],
                'from' => $ch['from'],
                'to' => $ch['to'],
                'hours' => $ch['hours'],
                'double_hours' => $ch['double_hours'],
                'triple_hours' => $ch['triple_hours'],
                'is_holiday' => $ch['is_holiday'],
                'status' => 1,
                'created_at' => date('Y-m-d H:i:s'),
                'updated_at' => date('Y-m-d H:i:s')
            );
            OtApproved::query()->insert($data);

            $emp_id = $ch['emp_id'];
            $date = $ch['date'];
            $hours = $ch['hours'];
            $double_hours = $ch['double_hours'];
            $triple_hours = $ch['triple_hours'];

            // $this->Opma_Daily_approvePolicy_Service->OT_LatestoreDailyApprove($emp_id, $date, $hours, $double_hours, $triple_hours);

        }

        return response()->json(['success' => 'OT Approved']);

    }

    public function ot_approved()
    {
        $permission = Auth::user()->can('ot-list');
        if(!$permission){
            abort(403);
        }
        return view('Attendent.ot_approved');
    }

    public function ot_approved_list(Request $request)
    {
        $permission = Auth::user()->can('ot-list');
        if(!$permission){
            return response()->json(['error' => 'UnAuthorized'], 401);
        }
        $department = $request->get('department');
        $employee = $request->get('employee');
        $location = $request->get('location');
        $from_date = $request->get('from_date');
        $to_date = $request->get('to_date');
        $type = $request->get('type');

           // Get accessible employee IDs based on user access rights
        $userId = Auth::id();
        $accessibleEmployeeIds = UserHelper::getAccessibleEmployeeIds($userId);
        
        // Return empty HTML if no accessible employees
        if (empty($accessibleEmployeeIds)) {
            return response()->json(['html' => '']);
        }

        $att_query = 'SELECT ot_approved.*,  
                employees.emp_shift,  
                employees.id as emp_auto_id,
                employees.emp_name_with_initial,
                employees.calling_name,
                employees.emp_department, 
                branches.location as b_location,
                departments.name as dept_name 
                FROM ot_approved
                left join `employees` on `employees`.`emp_id` = ot_approved.emp_id
                left join shift_types ON employees.emp_shift = shift_types.id  
                left join departments ON employees.emp_department = departments.id 
                left join branches ON employees.emp_location = branches.id 
                WHERE employees.deleted = 0 AND employees.is_resigned = 0 AND ot_approved.status != 3
                ';

        if (!empty($accessibleEmployeeIds)) {
            $ids = implode('","', $accessibleEmployeeIds);
            $att_query .= 'AND employees.emp_id IN ("' . $ids . '") ';
        }

        if ($department != '') {
            $att_query .= ' AND employees.emp_department = ' . $department;
        }

        if ($employee != '') {
            $att_query .= ' AND employees.emp_id = ' . $employee;
        }

        if ($location != '') {
            $att_query .= ' AND employees.emp_location = ' . $location;
        }

        if ($from_date != '' && $to_date != '') {
           $att_query .= ' AND ot_approved.date BETWEEN "' . $from_date . '" AND "' . $to_date . '"';
        }

        $data = DB::select($att_query);

        return Datatables::of($data)
            ->addIndexColumn()
            ->addColumn('action', function ($row) {
                $btn = '';
                $permission = Auth::user()->can('ot-delete');
                if($permission){
                    $btn = '<a href="javascript:void(0)" data-toggle="tooltip" data-id="' . $row->id . '" data-original-title="Delete" class="delete_btn btn btn-danger btn-sm"><i class="fa fa-trash"></i> </a>';
                }
                return $btn;
            })
            //is_holiday
            ->addColumn('is_holiday', function ($row) {
                if ($row->is_holiday == 1) {
                    return 'Yes';
                } else {
                    return 'No';
                }
            })
            //form
            ->addColumn('from', function ($row) {
                return date('Y-m-d H:i', strtotime($row->from));
            })
            //to
            ->addColumn('to', function ($row) {
                return date('Y-m-d H:i', strtotime($row->to));
            })
             ->addColumn('employee_display', function ($row) {
                   return EmployeeHelper::getDisplayName($row);
                   
            })
            ->filterColumn('employee_display', function($query, $keyword) {
                $query->where(function($q) use ($keyword) {
                    $q->where('employees.emp_name_with_initial', 'like', "%{$keyword}%")
                    ->orWhere('employees.calling_name', 'like', "%{$keyword}%")
                    ->orWhere('employees.emp_id', 'like', "%{$keyword}%");
                });
            })
            ->rawColumns(['action'])
            ->make(true);
    }

    public function ot_approved_list_monthly(Request $request)
    {
        $permission = Auth::user()->can('ot-list');
        if(!$permission){
            return response()->json(['error' => 'UnAuthorized'], 401);
        }
        $department = $request->get('department');
        $employee = $request->get('employee');
        $location = $request->get('location');
        $from_date = $request->get('from_date');
        $to_date = $request->get('to_date');
        $type = $request->get('type');

        $att_query = 'SELECT ot_approved.*,  
                employees.emp_shift,  
                employees.id as emp_auto_id,
                employees.emp_name_with_initial,
                employees.emp_department, 
                branches.location as b_location,
                departments.name as dept_name 
                FROM ot_approved
                join `employees` on `employees`.`emp_id` = ot_approved.emp_id
                left join shift_types ON employees.emp_shift = shift_types.id  
                left join departments ON employees.emp_department = departments.id 
                left join branches ON employees.emp_location = branches.id 
                WHERE 1 = 1
                ';

        if ($department != '') {
            $att_query .= ' AND employees.emp_department = ' . $department;
        }

        if ($employee != '') {
            $att_query .= ' AND employees.emp_id = ' . $employee;
        }

        if ($location != '') {
            $att_query .= ' AND employees.emp_location = ' . $location;
        }

        if ($from_date != '' && $to_date != '') {
            $att_query .= ' AND ot_approved.date BETWEEN "' . $from_date . '" AND "' . $to_date . '"';
        }

        $data = DB::select($att_query);

        return Datatables::of($data)
            ->addIndexColumn()
            ->addColumn('action', function ($row) {
                $btn = '';
                $permission = Auth::user()->can('ot-delete');
                if($permission){
                    $btn = '<a href="javascript:void(0)" data-toggle="tooltip" data-id="' . $row->id . '" data-original-title="Delete" class="delete_btn btn btn-danger btn-sm"><i class="fa fa-trash"></i> </a>';
                }
                return $btn;
            })
            //is_holiday
            ->addColumn('is_holiday', function ($row) {
                if ($row->is_holiday == 1) {
                    return 'Yes';
                } else {
                    return 'No';
                }
            })
            //form
            ->addColumn('from', function ($row) {
                return date('Y-m-d h:i A', strtotime($row->from));
            })
            //to
            ->addColumn('to', function ($row) {
                return date('Y-m-d h:i A', strtotime($row->to));
            })
            ->rawColumns(['action'])
            ->make(true);
    }

    public function ot_approved_delete(Request $request)
    {
        $permission = Auth::user()->can('ot-delete');
        if(!$permission){
            return response()->json(['error' => 'UnAuthorized'], 401);
        }

        $id = $request->get('id');

         $otRecord = DB::table('ot_approved')
            ->where('id', $id)
            ->first();

        OtApproved::query()->where('id', $id)->update(['status' => 3]);

        $response = [
            'success' => true,
            'msg' => 'Deleted'
        ];

        return response()->json($response);
    }

    // private function sendOtDeleteSms($otRecord)
    // {
    //     $employee = DB::table('employees')
    //         ->where('emp_id', $otRecord->emp_id)
    //         ->first();

    //     if (!$employee) {
    //         \Log::warning('OT delete SMS not sent: employee not found', ['emp_id' => $otRecord->emp_id]);
    //         return ['success' => false, 'message' => 'Employee not found'];
    //     }

    //     $mobile = '777474169';

    //     $mobile = preg_replace('/[^0-9]/', '', $mobile);
    //     if (strlen($mobile) == 10 && $mobile[0] == '0') {
    //         $mobile = substr($mobile, 1);
    //     } elseif (strlen($mobile) == 11 && substr($mobile, 0, 2) == '94') {
    //         $mobile = substr($mobile, 2);
    //     }

    //     $message = "Dear " . $employee->emp_name_with_initial . ",Empoloyee OT record for "
    //         . $otRecord->date . " has been deleted.";

    //     $smsService = new \App\Services\Opma_Sms_policyService();
    //     $result = $smsService->sendSms($mobile, $message);

    //     \Log::info('eSMS OT delete result', [
    //         'emp_id' => $otRecord->emp_id,
    //         'mobile' => $mobile,
    //         'result' => $result,
    //     ]);

    //     return $result;
    // }

}
