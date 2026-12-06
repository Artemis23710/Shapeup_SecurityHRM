<?php

namespace App\Http\Controllers\Security_Module\Attendance;

use App\Http\Controllers\Controller;
use App\Security_module\Customer;
use App\Security_module\Customerbranch;
use App\Security_module\Empattendances;
use App\Security_module\empattendances_location;
use Illuminate\Http\Request;
use Yajra\Datatables\Facades\Datatables;
use Carbon\Carbon;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

use Illuminate\Support\Facades\Gate;


class Empattendancesapprovecontroller extends Controller
{
    public function index()
    {
            $customers = Customer::orderBy('id', 'asc')->whereIn('customers.status', [1,2])->where('customers.approve_status', 1)->get();
       
        return view('Security.EmployeeAttendance.attendanceapprove'  ,compact('customers','permission_level1','permission_level2','permission_level3','userPermissions'));
    }


        public function approve(Request $request) {
            

           

   
            
            $selectedRowIds = $request->input('recordID');
            $current_date_time = Carbon::now()->toDateTimeString();
        
            $apppermission = 0;
        
           

            //dd($apppermission);
        
            foreach ($selectedRowIds as $row) {
                $id = $row['id'];
                $applevel = $row['applevel'];
                $date = $row['date'];
                $empid = $row['empid'];
                $shiftid = $row['shiftid'];
                $branchid = $row['branchid'];
                $ontime = Carbon::parse($row['ontime']);
                $offtime = Carbon::parse($row['offtime']);
        
                $shifthours = $ontime->diffInHours($offtime);

                $shifthours = max(0, $shifthours);
                $specialot = max(0, $shifthours - 12); 
                $normalot = $shifthours - $specialot;
                $specialot = max(0, $specialot);
                $normalot = max(0, $normalot);
        
                if ($apppermission == 1 && $applevel == 1) {
                    Empattendances::where('id', $id)->update([
                        'approve_01' => 1,
                        'approve_01_time' => $current_date_time,
                        'approve_01_by' => Auth::id(),
                    ]);
                } elseif ($apppermission == 2 && $applevel == 2) {
                    Empattendances::where('id', $id)->update([
                        'approve_02' => 1,
                        'approve_02_time' => $current_date_time,
                        'approve_02_by' => Auth::id(),
                    ]);
                } elseif ($apppermission == 3 && $applevel == 3) {
                    Empattendances::where('id', $id)->update([
                        'approve_status' => 1,
                        'approve_03' => 1,
                        'approve_03_time' => $current_date_time,
                        'approve_03_by' => Auth::id(),
                ]);

                $emplocation = new empattendances_location();
                $emplocation->empattendances_id = $id;
                $emplocation->emp_id = $empid;
                $emplocation->shift_id = $shiftid;
                $emplocation->customerbranch_id = $branchid;
                $emplocation->attendance_date = $date;
                $emplocation->shift_hours = $shifthours;
                $emplocation->special_ot_hours = $specialot;
                $emplocation->save();

                } elseif ($apppermission == 4) {
                    if ($applevel == 1) {
                        Empattendances::where('id', $id)->update([
                            'approve_01' => 1,
                            'approve_01_time' => $current_date_time,
                            'approve_01_by' => Auth::id(),
                        ]);
                    } elseif ($applevel == 2) {
                        Empattendances::where('id', $id)->update([
                            'approve_02' => 1,
                            'approve_02_time' => $current_date_time,
                            'approve_02_by' => Auth::id(),
                        ]);
                    } else {
                        Empattendances::where('id', $id)->update([
                            'approve_status' => 1,
                            'approve_03' => 1,
                            'approve_03_time' => $current_date_time,
                            'approve_03_by' => Auth::id(),
                        ]);

                $emplocation = new empattendances_location();
                $emplocation->empattendances_id = $id;
                $emplocation->emp_id = $empid;
                $emplocation->shift_id = $shiftid;
                $emplocation->customerbranch_id = $branchid;
                $emplocation->attendance_date = $date;
                $emplocation->shift_hours = $shifthours;
                $emplocation->special_ot_hours = $specialot;
                $emplocation->save();
                    }
                }
            }
            return response()->json(['success' => 'Security Attendance is successfully Approved']);
        }
        
        
        
        public function delete(Request $request){
         
                $selectedRowIds = $request->input('recordID');

            $current_date_time = Carbon::now()->toDateTimeString();

            foreach ($selectedRowIds as $id) {
                Empattendances::where('id', $id)
                ->update([
                    'status' =>  '3',
                    'delete_status' =>  '1',
                    'update_by' => Auth::id(),
                    'updated_at' => $current_date_time,
                ]);
                
            }
            return response()->json(['success' => 'Security Attendance is successfully Deleted']);
        
        }

        public function singledelete(Request $request){
            
                $id = Request('id');
                $current_date_time = Carbon::now()->toDateTimeString();

                Empattendances::where('id', $id)
                ->update([
                    'status' =>  '3',
                    'delete_status' =>  '1',
                    'update_by' => Auth::id(),
                    'updated_at' => $current_date_time,
                ]);

                return response()->json(['success' => 'Security Attendance is successfully Deleted']);
        }

}
