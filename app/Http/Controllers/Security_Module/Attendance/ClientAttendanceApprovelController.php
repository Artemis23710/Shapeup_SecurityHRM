<?php

namespace App\Http\Controllers\Security_Module\Attendance;

use App\Http\Controllers\Controller;

use App\Security_module\ClientAttendanceapprove;
use App\Security_module\ClientAttendanceapprove_details;
use App\Security_module\Customer;
use Illuminate\Http\Request;
use Auth;
use Carbon\Carbon;

class ClientAttendanceApprovelController extends Controller
{
    public function index()
    {
            $customers = Customer::orderBy('id', 'asc')->whereIn('customers.status', [1,2])->where('customers.approve_status', 1)->get();
       
        return view('Security.ClientAttendanceApprovel.clientattendanceapprove'  ,compact('customers','permission_level1','permission_level2','permission_level3','userPermissions'));
    }


        public function approve(Request $request) {
            $selectedRowIds = $request->input('recordID');
            $branchID = $request->input('branch');
            $selectedmonth = $request->input('month');
            
            $carbonDate = Carbon::parse($selectedmonth);
                
            $year = $carbonDate->year;
            $month = $carbonDate->month;
    
            $current_date_time = Carbon::now()->toDateTimeString();
    
            foreach ($selectedRowIds as $row) {
    
                    $epfno = $row['epfno'];
                    $serviceno = $row['serviceno'];
                    $empid = $row['empid'];
                    $totalothours = $row['totalothours'];
                    $totalshift_hours = $row['totalshift_hours'];
                    $shiftcount = $row['shiftcount'];
                    $othours = $row['othours'];
                    $totalworkdays = $row['totalworkdays'];

                    $oictotal = $row['oictotal'];
                    $csototal = $row['csototal'];
                    $guardtotal = $row['guardtotal'];
                    $ssototal = $row['ssototal'];
                    $jsototal = $row['jsototal'];
                    $lsototal = $row['lsototal'];
                    $paneltyshifts = $row['paneltyshifts'];
                    $paneltyamount = $row['paneltyamount'];

                    $oicextra_ot = $row['oicextra_ot'];
                    $csoextra_ot = $row['csoextra_ot'];
                    $guardextra_ot = $row['guardextra_ot'];
                    $ssoextra_ot = $row['ssoextra_ot'];
                    $jsoextra_ot = $row['jsoextra_ot'];
                    $lsoextra_ot = $row['lsoextra_ot'];

                    $clientrequestid = $row['clientrequestid'];
    
                    $rankTotals = [
                        26 => [
                            'total' => $oictotal,
                            'extra_ot' => $oicextra_ot
                        ],
                        27 => [
                            'total' => $csototal,
                            'extra_ot' => $csoextra_ot
                        ],
                        28 => [
                            'total' => $guardtotal,
                            'extra_ot' => $guardextra_ot
                        ],
                        29 => [
                            'total' => $ssototal,
                            'extra_ot' => $ssoextra_ot
                        ],
                        30 => [
                            'total' => $jsototal,
                            'extra_ot' => $jsoextra_ot
                        ],
                        31 => [
                            'total' => $lsototal,
                            'extra_ot' => $lsoextra_ot
                        ]
                    ];

                    $clientapprove = ClientAttendanceapprove::where('employee_id', $empid)
                    ->where('attenance_month', $month)
                    ->where('attenance_year', $year)
                    ->where('clientbranchid', $branchID)
                    ->where('status', 1)
                    ->first();
    
                    if ($clientapprove) {
                      
                        $recordId = $clientapprove->id;

                        $clientapprove->client_approve_workshift = $shiftcount;
                        $clientapprove->client_approve_othours = $othours;
                        $clientapprove->penalty_shifts = $paneltyshifts;
                        $clientapprove->penalti_shift_amount = $paneltyamount;
                        $clientapprove->approved_by = Auth::id();
                        $clientapprove->updated_at = $current_date_time;
                        $clientapprove->save();

                       

                        foreach ($rankTotals as $rankId => $values) {
                            $total = $values['total'];
                            $extra_ot = $values['extra_ot'];
                            
                            $clientsatendancedetails = ClientAttendanceapprove_details::where('cilentapproveattenadnceID', $recordId)
                                                                                       ->where('rank_id', $rankId)
                                                                                       ->first();
                            
                            if ($clientsatendancedetails) {
                                $clientsatendancedetails->attendance_count = $total; 
                                $clientsatendancedetails->extra_ot = $extra_ot;
                                $clientsatendancedetails->updated_at = $current_date_time;
                                $clientsatendancedetails->save();
                            } else {
                                if (!empty($total) || $total != 0) {
                                    $clientsatendancedetails = new ClientAttendanceapprove_details();
                                    $clientsatendancedetails->cilentapproveattenadnceID = $recordId;
                                    $clientsatendancedetails->rank_id = $rankId;
                                    $clientsatendancedetails->attendance_count = $total; 
                                    $clientsatendancedetails->extra_ot = $extra_ot;
                                    $clientsatendancedetails->status = 1;
                                    $clientsatendancedetails->created_at = $current_date_time;
                                    $clientsatendancedetails->save();
                                }
                            }
                        }
                        
                        

                    }else{
                        $clientsatendance = new ClientAttendanceapprove();
                        $clientsatendance->clientbranchid = $branchID;
                        $clientsatendance->clientrequest_id = $clientrequestid;
                        $clientsatendance->attenance_year = $year;
                        $clientsatendance->attenance_month = $month;
                        $clientsatendance->employee_id = $empid;
                        $clientsatendance->epf_no = $epfno;
                        $clientsatendance->serviceno = $serviceno;
                        $clientsatendance->total_work_shift = $totalworkdays;
                        $clientsatendance->client_approve_workshift =  $shiftcount;
                        $clientsatendance->total_leave = 0;
                        $clientsatendance->total_absent = 0;
                        $clientsatendance->total_ot_hours = $totalothours;
                        $clientsatendance->client_approve_othours = $othours;
                        $clientsatendance->total_shift_hours = $totalshift_hours;
                        $clientsatendance->penalty_shifts = $paneltyshifts;
                        $clientsatendance->penalti_shift_amount = $paneltyamount;
                        $clientsatendance->status = 1;
                        $clientsatendance->approved_by = Auth::id();
                        $clientsatendance->created_at = $current_date_time;
                        $clientsatendance->save();

                        $insertedId = $clientsatendance->id;

                        foreach ($rankTotals as $rankId => $values) {
                            $total = $values['total'];
                            $extra_ot = $values['extra_ot'];

                            if (!empty($total) || $total != 0) {
                                $clientsatendancedetails = new ClientAttendanceapprove_details();
                                $clientsatendancedetails->cilentapproveattenadnceID = $insertedId;
                                $clientsatendancedetails->rank_id = $rankId;
                                $clientsatendancedetails->attendance_count = $total; 
                                $clientsatendancedetails->extra_ot = $extra_ot; 
                                $clientsatendancedetails->status = 1;
                                $clientsatendancedetails->created_at = $current_date_time;
                                $clientsatendancedetails->save();
                            }
                        }
    
                    }
            }
    
            return response()->json(['success' => 'Client Attendance  Approval is successfull']);
          
        }
        

}
