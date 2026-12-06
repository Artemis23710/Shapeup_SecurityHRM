<?php

namespace App\Http\Controllers\Security_Module\Attendance;

use App\Http\Controllers\Controller;
use App\Security_module\Customer;
use App\Security_module\Customerbranch;
use App\Security_module\Customerrequest;
use App\Security_module\empallocation;
use App\Security_module\empallocationdetail;
use App\Security_module\empallocationdetails_duplicate;
use App\Security_module\Empattendances;
use App\Security_module\Employeetransfer;
use App\Security_module\Employeetransfer_detail;
use App\Security_module\Subcustomer;
use App\Security_module\Subregion;
use App\Security_module\empattendances_duplicate;
use Illuminate\Http\Request;
use Yajra\Datatables\Facades\Datatables;
use Carbon\Carbon;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Gate;


class Empattendancescontroller extends Controller
{
    protected $jobtitileArray = [];

    public function index()
    {

        $user = Auth::user();
        $customers = Customer::orderBy('id', 'asc')->whereIn('customers.status', [1])->get();
        $titles = DB::table('job_titles')
        ->select('job_titles.*')
        ->whereIn('job_titles.id', [3,7,9,23,26, 27, 28, 29, 30, 31])
        ->get();
       
        return view('Security.EmployeeAttendance.attendance' ,compact('titles','customers','userPermissions'));
    }

    public function addattendace(){

        $customers = Customer::orderBy('id', 'asc')->whereIn('customers.status', [1])->get();
        $shifttypes = DB::table('shift_types')->select('shift_types.*') ->where('id', '!=', 1)->get();
        $titles = DB::table('job_titles')
        ->select('job_titles.*')
        ->whereIn('job_titles.id', [3,7,9,23,26, 27, 28, 29, 30, 31])
        ->get();

        return view('Security.EmployeeAttendance.addattendance'  ,compact('customers','titles', 'shifttypes','userPermissions'));
    }


    public function allocationdetails(Request $request){


        $customerbranch_id = $request->input('branch');
        $date = $request->input('todate');
        $shift_id = $request->input('shift');

// checking there is a record in customer request to given date shift and customer branch

        $matchingRecord = Customerrequest::where('customerbranch_id', $customerbranch_id)
        ->where('fromdate', '<=', $date) 
        ->where('todate', '>=', $date)   
        ->where('status', 1)
        ->where('approve_status', 1)
        ->latest() 
        ->first();

           $holidaytype ='';
           $recordtype='';

        if ($matchingRecord) {


            $data = DB::table('customerrequests')
            ->leftjoin('customerbranches', 'customerrequests.customerbranch_id', '=', 'customerbranches.id')
            ->select('customerrequests.*', 
               'customerbranches.subregion_id AS subregion')
               ->where('customerbranch_id', $customerbranch_id)
               ->where('fromdate', '<=', $date) 
               ->where('todate', '>=', $date)   
               ->where('customerrequests.status', 1)
               ->where('customerrequests.approve_status', 1)
               ->get(); 
               $subregionid = $data[0]->subregion;
               $recordtype = $data[0]->requeststatus;

               if ($recordtype === 'Normal') {

                $requestid = $matchingRecord->id;
                $Holidaylist = DB::table('holidays')
                    ->select('holidays.*')
                    ->where('date', $date)
                    ->first();
            
                if ($Holidaylist) {

                    $holidaytype = $Holidaylist->holiday_type;
                    $holidaytypelist = DB::table('holiday_types')
                        ->where('id', $holidaytype)
                        ->get();
                    $holidayname = $holidaytypelist[0]->name;
                } else {
                    $carbonDate = Carbon::createFromFormat('Y-m-d', $date);
            
                    if ($carbonDate->isWeekend()) {
                        $weekendType = $carbonDate->format('N');
            
                        if ($weekendType == 6) {
                            $holidaytype = 4;
                        } elseif ($weekendType == 7) {
                            $holidaytype = 5;
                        }
                    } else {
                        $holidaytype = 3;
                    }
                }
            } else {
                
                $holidaytype = 6;
            }
        } else {
            
            return response()->json(['error' => 'No matching record found']);
        }


     
        $detaillist = $this->allocationdetailslist($requestid, $shift_id,$holidaytype, $date,$customerbranch_id); 

        $responseData = array(
            'maindata' => $requestid,
            'subregion' => $subregionid,
            'holidaytype' => $holidaytype,
            'detaildata' => $detaillist
        );

return response() ->json(['result'=>  $responseData]);

}


private function allocationdetailslist($requestid, $shiftid, $holidattype,$reqdate,$customerbranch){

    $recordID =$requestid ;
    $shift =$shiftid ;
    $datetype =$holidattype ;
    $allocationDate = $reqdate;
    $branchID = $customerbranch;

    $data = DB::table('customerrequestdetails')
    ->leftjoin('job_titles', 'customerrequestdetails.job_title_id', '=', 'job_titles.id')
    ->leftjoin('shift_types', 'customerrequestdetails.shift_id', '=', 'shift_types.id')
    ->select('customerrequestdetails.*', 
       'job_titles.title AS jobtitle',
       'shift_types.onduty_time AS ontime',
       'shift_types.offduty_time AS offtime',
       'shift_types.saturday_onduty_time AS saturdayonduty',
       'shift_types.saturday_offduty_time AS saturdayoffduty',
       DB::raw('(SELECT SUM(count) FROM customerrequestdetails 
       WHERE customerrequestdetails.customerrequest_id = ' . $recordID . ' 
       AND customerrequestdetails.shift_id = ' . $shift . ' 
       AND customerrequestdetails.holiday_id = ' . $datetype . ' 
       AND customerrequestdetails.status = 1) AS totalreqcount')
       )
    ->where('customerrequestdetails.customerrequest_id', $recordID)
    ->where('customerrequestdetails.shift_id', $shift)
    ->where('customerrequestdetails.holiday_id', $datetype)
    ->where('customerrequestdetails.status', 1)
    ->get(); 


    $totalCount = $data[0]->totalreqcount;
   
        $shifyontime = $data[0]->ontime; 
        $shifyofftime = $data[0]->offtime; 

    $combinedontime = Carbon::parse("$allocationDate $shifyontime");
    $ontime = $combinedontime->format('Y-m-d H:i:s');

 
    $combinedofftime = Carbon::parse("$allocationDate $shifyofftime");
    $offtime = $combinedofftime->format('Y-m-d H:i:s');


    $html = '';
    foreach ($data as $row) {
        $html .= '<tr>';
        $html .= '<td>' . $row->jobtitle . '</td>'; 
        $html .= '<td>' . $row->count . '</td>'; 
        $html .= '</tr>';
    }
    



foreach ($data as $row) {
    $this->jobtitileArray[]  = [
        'titleid' => $row->job_title_id,
        'jobtitle' => $row->jobtitle,
        'count' => $row->count,
    ];
}


        $data2 = DB::table('empattendances')
                ->select('empattendances.*')
                ->where('empattendances.request_id' , $recordID)
                ->where('empattendances.date' , $allocationDate)
                ->where('empattendances.customerbranch_id' , $branchID)
                ->where('empattendances.shift_id' , $shift)
                ->where('empattendances.status', 1) 
                ->where('empattendances.delete_status', 0)
                ->get(); 

                $insertedcount = $data2->count();

                //dd($insertedcount);
                $restcount = $totalCount - $insertedcount;    
                if($totalCount === $insertedcount  ||  $restcount === 0){

                    $message = 'You Cannot Add Attendance for This Branch , Shift and Date !!';
                }else{
                    $message = 'You Can Add '.$restcount.' Attendance for This Branch , Shift and Date';
                }  

    return [
        'html' => $html,
        'ontime' => $ontime,
        'offtime' => $offtime,
        'totalCount' => $totalCount,
        'jobtitlearray' => $this->jobtitileArray,
        'alertmassage'=> $message,
    ];
    

}





public function insert(Request $request){


        // Remove a specific key from the session
        


        $requestid = $request->input('requestid');
        $customer_id = $request->input('customer');
        $subcustomer_id = $request->input('subcustomer');
        $customerbranch_id = $request->input('branch');
        $date = $request->input('date');
        $holiday_id = $request->input('holidaytype');
        $shift_id = $request->input('shiftid');  
        $totalcount = $request->input('totalcount');
        $tableData = $request->input('tableData');


        $count = 0;

        $data = DB::table('empattendances')
        ->select('empattendances.*')
        ->where('empattendances.request_id' , $requestid)
        ->where('empattendances.date' , $date)
        ->where('empattendances.customerbranch_id' , $customerbranch_id)
        ->where('empattendances.shift_id' , $shift_id)
        ->where('empattendances.status', 1) 
        ->where('empattendances.delete_status', 0)
        ->get(); 

        $insertedcount = $data->count();

        if ($data->count() > 0) {

            $restcount = $totalcount - $insertedcount;

            if($totalcount === $insertedcount  ||  $restcount === 0){
       
              // there are reords  for requirment count and not inserting  records
            //   $message = 'Records Cannot Be Added !!';
            //   $redirectUrl = route('empattendance');
            //   return response()->json(['redirectUrl' => $redirectUrl, 'message' => $message , 'alert-class' => 'alert-danger']);
            $message = 'Records Cannot Be Added !!';
            $redirectUrl = route('empattendance', ['message' => $message, 'alert-class' => 'alert-danger']);
            return response()->json(['redirectUrl' => $redirectUrl]);


           }else{


            $insertedRecords = 0;
            $empserviceArray = [];

            foreach ($tableData as $rowtabledata) {
                $empservice = $rowtabledata['col_2']; 
                $title = $rowtabledata['col_3'];
                $empage= $rowtabledata['col_4'];
                $empontime = $rowtabledata['col_5'];
                $empofftime = $rowtabledata['col_6'];
                $empID = $rowtabledata['col_8'];
               
              if(!empty($rowtabledata['col_1'])){

            $data2 = DB::table('empattendances')
            ->select('empattendances.*')
            ->where('empattendances.date' , $date)
            ->where('empattendances.shift_id' , $shift_id)
            ->where('empattendances.emp_id' , $empID)
            ->where('empattendances.status', 1) 
            ->where('empattendances.delete_status', 0)
            ->get(); 

            if ($data2->count() > 0) {
            
                    $empserviceArray[] =  $empservice;

            } else {
            $attendances = new Empattendances();
            $attendances->request_id = $requestid;
            $attendances->date = $date;
            $attendances->customer_id = $customer_id;
            $attendances->subcustomer_id = $subcustomer_id;
            $attendances->customerbranch_id = $customerbranch_id;
            $attendances->holiday_id =  $holiday_id;
            $attendances->shift_id = $shift_id;
            $attendances->emp_id = $empID;
            $attendances->jobtitle_id = $title;
            $attendances->emp_serviceno = $empservice;
            $attendances->emp_age = $empage;
            $attendances->ontime = $empontime;
            $attendances->outtime = $empofftime;
            $attendances->attendance_status = '1';
            $attendances->status = '1';
            $attendances->approve_status = '0';
            $attendances->approve_01 = '0';
            $attendances->approve_02 = '0';
            $attendances->approve_03 = '0';
            $attendances->delete_status = '0';
            $attendances->create_by = Auth::id();
            $attendances->update_by = '0';
            $attendances->save();

           $insertedRecords++;
        }


                if ($insertedRecords === $restcount) {
                    break;
                }
              }

            }
            $redirectUrl = route('empattendance');
            return response()->json(['redirectUrl' => $redirectUrl,
            'empserviceArray' => $empserviceArray,]);



           }

           
        }else{

            $empserviceArray = [];

            foreach ($tableData as $rowtabledata) {
                $empservice = $rowtabledata['col_2'];
                $title = $rowtabledata['col_3'];
                $empage= $rowtabledata['col_4'];
                $empontime = $rowtabledata['col_5'];
                $empofftime = $rowtabledata['col_6'];
                $empID = $rowtabledata['col_8'];
               
              if(!empty($rowtabledata['col_1'])){
                
            $data2 = DB::table('empattendances')
            ->select('empattendances.*')
            ->where('empattendances.date' , $date)
            ->where('empattendances.shift_id' , $shift_id)
            ->where('empattendances.emp_id' , $empID)
            ->where('empattendances.status', 1) 
            ->where('empattendances.delete_status', 0)
            ->get(); 

            if ($data2->count() > 0) {
            
                    $empserviceArray[] =  $empservice;

            }else{
                $attendances = new Empattendances();
                $attendances->request_id = $requestid;
                $attendances->date = $date;
                $attendances->customer_id = $customer_id;
                $attendances->subcustomer_id = $subcustomer_id;
                $attendances->customerbranch_id = $customerbranch_id;
                $attendances->holiday_id =  $holiday_id;
                $attendances->shift_id = $shift_id;
                $attendances->emp_id = $empID;
                $attendances->jobtitle_id = $title;
                $attendances->emp_serviceno = $empservice;
                $attendances->emp_age = $empage;
                $attendances->ontime = $empontime;
                $attendances->outtime = $empofftime;
                $attendances->attendance_status = '1';
                $attendances->status = '1';
                $attendances->approve_status = '0';
                $attendances->approve_01 = '0';
                $attendances->approve_02 = '0';
                $attendances->approve_03 = '0';
                $attendances->delete_status = '0';
                $attendances->create_by = Auth::id();
                $attendances->update_by = '0';
                $attendances->save();

                $count++;
            }

                if ($count >= $totalcount) {
                    break; 
                }
              }
              
            }
            $redirectUrl = route('empattendance');
            return response()->json(['redirectUrl' => $redirectUrl,
            'empserviceArray' => $empserviceArray,]);
        }
          
   

}

    public function edit(Request $request){

           

            $id = Request('id');

            $data = DB::table('empattendances')
            ->leftjoin('customerbranches','empattendances.customerbranch_id','=','customerbranches.id')
            ->leftjoin('shift_types', 'empattendances.shift_id', '=', 'shift_types.id')
            ->leftjoin('employees','empattendances.emp_id','=','employees.id')
            ->select('empattendances.*', 'shift_types.shift_name AS Shift','customerbranches.branch_name AS branchname','customerbranches.subregion_id AS subregion','employees.emp_fullname AS empfullname')
            ->where('empattendances.id', $id)
            ->where('empattendances.status', 1)
            ->get(); 

            return response() ->json(['result'=> $data[0]]);

    }


    
    public function update(Request $request){

        $commen= new Commen();
        $userPermissions = $commen->Allpermission();
        if (!in_array('empattendance-edit', $userPermissions)) {
            return response()->json(['error' => 'Unauthorized'], 401);
        } 

            $tableData = $request->input('tableData');
            $recordID = $request->input('recordID');
            foreach ($tableData as $rowtabledata) {

                $empID = $rowtabledata['col_1'];
                $empservice = $rowtabledata['col_2'];
                $title = $rowtabledata['col_3'];
                $empage= $rowtabledata['col_4'];
                $empontime = $rowtabledata['col_5'];
                $empofftime = $rowtabledata['col_6'];
    
                $current_date_time = Carbon::now()->toDateTimeString();
    

                        $originalAttendance = Empattendances::find($recordID);
    
                        $attendances = Empattendances::where('id', $recordID)->first();
                        $attendances->emp_id = $empID;
                        $attendances->jobtitle_id = $title;
                        $attendances->emp_serviceno = $empservice;
                        $attendances->emp_age = $empage;
                        $attendances->ontime = $empontime;
                        $attendances->outtime = $empofftime;
                        $attendances->update_by = Auth::id();
                        $attendances->updated_at = $current_date_time;
                        $attendances->approve_status = '0';
                        $attendances->approve_01 = '0';
                        $attendances->approve_02 = '0';
                        $attendances->approve_03 = '0';
                        $attendances->save();

                        // add old record to the duplicate table
                        $originalAttributes = $originalAttendance->toArray();
                        $originalAttributes['attendance_id'] = $recordID;
                        empattendances_duplicate::create($originalAttributes);

            }
           return response()->json(['status' => 1, 'message' => 'Employee Attendance is Successfully Updated']);
    
    } 

    public function employeeselect(Request $request){

        $user = Auth::user();
     
            $employee = $request->input('employeeID');
           
            $data = DB::table('employees')
            ->select('employees.*')
            ->where('employees.id', '=', $employee)
            ->where('employees.deleted', '=', '0')
            ->where('employees.emp_category', '=', '2')
            ->get();


            $serviceno =$data[0]->service_no; 
            $designation = $data[0]->emp_job_code;
            $DOB = $data[0]->emp_birthday;

            $age = Carbon::parse($DOB)->age;

            $responseData = array(
                'serviceno' => $serviceno,
                'designation' => $designation,
                'age' => $age
            );
    return response() ->json(['result'=>  $responseData]);
    }



        public function getlastshift(Request $request){
            
            $customerbranch_id = $request->input('branch');
            $date = $request->input('todate');
            $shift_id = $request->input('shift');
            $shift_option = $request->input('lastshifttype');
            $totalcount = $request->input('totalcount');
            $jobTitleArray = $request->input('jobTitleArray');
            
               $formateddate = Carbon::parse($date);
                $yesterdate = Carbon::parse($date);
                $yesterdate->subDay();

                // set shift value to get data in sql

                $idshift = '';
                if((int)$shift_option === 1){
                    $idshift = 2;
                }else{
                    $idshift = 3;
                }
                
               

                $foundRecords = false;
                $daysToSubtract = 0;
                $data = null;

                while (!$foundRecords) {
                    $searchDate = $yesterdate->copy()->subDays($daysToSubtract);

                    $data = DB::table('empattendances')
                    ->leftjoin('job_titles', 'empattendances.jobtitle_id', '=', 'job_titles.id')
                    ->leftjoin('employees', 'empattendances.emp_id', '=', 'employees.id')
                    ->select('empattendances.*', 'job_titles.title', 'employees.emp_fullname')
                    ->where('empattendances.customerbranch_id', '=', $customerbranch_id)
                    ->where('employees.deleted', '=', '0')
                    ->where('employees.emp_category', '=', '2')
                    ->where('empattendances.date', '=', $searchDate)
                    ->where('empattendances.shift_id', '=', $idshift)
                    ->groupBy('empattendances.emp_id')
                    ->selectRaw('MAX(empattendances.id) as max_id')
                    ->latest('max_id')
                    ->get();
                

                    if ($data->isNotEmpty()) {
                        $foundRecords = true; 
                    } else {
                        $daysToSubtract++; 
                    }
                }



                $titles = DB::table('job_titles')
                ->select('job_titles.*')
                ->whereIn('job_titles.id', [26, 27, 28, 29, 30, 31])
                ->get();

                $shifts = DB::table('shift_types')
                ->select('shift_types.*')
                ->where('shift_types.id','=', $shift_id)
                ->get(); 

                //$ontime = Carbon::parse($shifts[0]->onduty_time); 
                //$todayTime = $ontime->addDay();

                $todayTimedate = Carbon::parse($formateddate)->format('Y-m-d');
                $todayTime = Carbon::parse($shifts[0]->onduty_time)->format('H:i');

                $offtime = Carbon::parse($shifts[0]->offduty_time)->format('H:i');
               

                $rowCount = 1;
                $html = '';

                foreach ($data as $row) {
                    if ($totalcount >= $rowCount) {
    
                        $html .= '<tr>';
                        $html .= '<td><select name="employee" id="employee" class="employee form-control form-control-sm"><option value="' . $row->emp_id . '">'. $row->emp_fullname.'</option></select></td>';  
                        $html .= '<td> <input type="text" id="serviceno" name="serviceno" class="form-control form-control-sm" readonly value="' . $row->emp_serviceno . '"></td>'; 
                        $html .= '<td><select name="title" id="title" class="form-control form-control-sm" required><option value="">Select Job Title</option>';
        
                        foreach ($jobTitleArray as $jobTitle) {
                            $titleId = $jobTitle['titleid'];
                            $jobTitleName = $jobTitle['jobtitle'];
                
                            $selected = (  $titleId  == $row->jobtitle_id) ? 'selected' : '';
                            $html .= '<option value="' . $titleId . '" ' . $selected . '>' . $jobTitleName . '</option>';
                        }
                        $html .= '</select></td>';
                        $html .= '<td> <input type="text" id="empage" name="empage" class="form-control form-control-sm" value="' . $row->emp_age . '" readonly></td>';
                        $html .= '<td> <input type="datetime-local" id="empontime" name="empontime" class="form-control form-control-sm"  value="' .$todayTimedate . 'T' .$todayTime. '" required></td>'; 
                        $html .= '<td><input type="datetime-local" id="empofftime" name="empofftime" class="form-control form-control-sm" value="'  .$todayTimedate . 'T' .$offtime.  '" required></td>';
                        $html .= '<td> <button type="button" onclick="productDelete(this);" class="btn btn-danger btn-sm"><i class="fas fa-trash-alt"></i></button></td>';
                        $html .= '<td class="d-none"><input type="number" id="empID" name="empID" value="' . $row->emp_id . '" ></td>';
                        $html .= '</tr>';

                        $rowCount++;
                    }
                }

            $responseData = [
                'result' => $html,
            ];
            return response() ->json(['result'=>  $responseData]);
        }


        public function getsearchempinfoall(Request $request) {
            $searchTerm = $request->input('search');
        
            // Build the SQL query with placeholders for the search term
            $matchingData = "SELECT *
                FROM employees
                WHERE (emp_national_id LIKE ?
                    OR service_no LIKE ?
                    OR emp_name_with_initial LIKE ?)
                LIMIT 10";
        
            // Execute the query with the provided search term
            $results = DB::select(
                $matchingData, ['%' . $searchTerm . '%', '%' . $searchTerm . '%', '%' . $searchTerm . '%']
            );
        
            if (count($results) > 0) {
                // Results were found, so return them as JSON
                return response()->json($results);
            } else {
                // No results were found, so return the first 5 items from the employees table
                $first5Items = DB::table('employees')->limit(5)->get();
                return response()->json($first5Items);
            }
        }
        

        public function getsearchempinfo(Request $request)
        {
            $searchTerm = $request->input('search');
            $areaId = $request->input('subregion');
            $shiftId = $request->input('shift');
            $today = $request->input('date');
            $addemplist = $request->input('emparray');

          
            

            if(!$request->has('search')){

                if(!$request->has('emparray')){
                    $matchingDataQuery = "
                    SELECT empid, serviceno, empfullname, empnic
                    FROM (
                        SELECT subquery.mainid AS empid, subquery.service_no AS serviceno, subquery.subregion_id AS subregion,
                        subquery.emp_name_with_initial AS empfullname, subquery.emp_national_id AS empnic, subquery.subregion_id_to
                        FROM (
                            SELECT e.*, e.id AS mainid, et.emp_id AS employeeid, et.from_date AS fromdate, et.to_date AS todate, te.subregion_id_to, te.approve_status AS approvaltransfer
                            FROM employees e
                            LEFT JOIN employeetransfer_details et ON e.id = et.emp_id
                            LEFT JOIN employeetransfers te ON et.transfer_id = te.id
                            WHERE (e.deleted = '0' OR et.status = '1')
                        ) AS subquery
                        WHERE subquery.subregion_id = ? OR subquery.subregion_id_to = ?
                          AND subquery.fromdate <= ? AND subquery.todate >= ? AND subquery.approvaltransfer = '1' AND subquery.emp_category = '2' GROUP BY empid
                    ) AS subquery2 
                    LEFT JOIN empattendances AS emt ON subquery2.empid = emt.emp_id AND emt.date = ? AND emt.shift_id = ?
                    WHERE emt.id IS null 
                    LIMIT 10 ";
                }else{

                    if(!empty( $addemplist)){
                        $flattenedArray = array_reduce($addemplist, function ($carry, $item) {
                            $carry[] = $item['emparray'];
                            return $carry;
                        }, []);
    
                        $matchingDataQuery = "
                    SELECT empid, serviceno, empfullname, empnic
                    FROM (
                        SELECT subquery.mainid AS empid, subquery.service_no AS serviceno, subquery.subregion_id AS subregion,
                        subquery.emp_name_with_initial AS empfullname, subquery.emp_national_id AS empnic, subquery.subregion_id_to
                        FROM (
                            SELECT e.*, e.id AS mainid, et.emp_id AS employeeid, et.from_date AS fromdate, et.to_date AS todate, te.subregion_id_to, te.approve_status AS approvaltransfer
                            FROM employees e
                            LEFT JOIN employeetransfer_details et ON e.id = et.emp_id
                            LEFT JOIN employeetransfers te ON et.transfer_id = te.id
                            WHERE (e.deleted = '0' OR et.status = '1')
                        ) AS subquery
                        WHERE subquery.subregion_id = ? OR subquery.subregion_id_to = ?
                          AND subquery.fromdate <= ? AND subquery.todate >= ? AND subquery.approvaltransfer = '1' AND subquery.emp_category = '2' GROUP BY empid
                    ) AS subquery2 
                    LEFT JOIN empattendances AS emt ON subquery2.empid = emt.emp_id AND emt.date = ? AND emt.shift_id = ?
                    WHERE (emt.id IS null OR (emt.delete_status = '1' AND emt.id IS NOT NULL))
                    AND subquery2.empid NOT IN (" . implode(',', $flattenedArray) . ")
                    LIMIT 10 ";
                            
                    }else{

                        $matchingDataQuery = "
                        SELECT empid, serviceno, empfullname, empnic
                        FROM (
                            SELECT subquery.mainid AS empid, subquery.service_no AS serviceno, subquery.subregion_id AS subregion,
                            subquery.emp_name_with_initial AS empfullname, subquery.emp_national_id AS empnic, subquery.subregion_id_to
                            FROM (
                                SELECT e.*, e.id AS mainid, et.emp_id AS employeeid, et.from_date AS fromdate, et.to_date AS todate, te.subregion_id_to, te.approve_status AS approvaltransfer
                                FROM employees e
                                LEFT JOIN employeetransfer_details et ON e.id = et.emp_id
                                LEFT JOIN employeetransfers te ON et.transfer_id = te.id
                                WHERE (e.deleted = '0' OR et.status = '1')
                            ) AS subquery
                            WHERE subquery.subregion_id = ? OR subquery.subregion_id_to = ?
                              AND subquery.fromdate <= ? AND subquery.todate >= ? AND subquery.approvaltransfer = '1' AND subquery.emp_category = '2' GROUP BY empid
                        ) AS subquery2 
                        LEFT JOIN empattendances AS emt ON subquery2.empid = emt.emp_id AND emt.date = ? AND emt.shift_id = ?
                        WHERE (emt.id IS null OR (emt.delete_status = '1' AND emt.id IS NOT NULL))
                        LIMIT 10
                        ";
                    }
                }

                $results = DB::select(
                    $matchingDataQuery,
                    [$areaId, $areaId, $today, $today, $today, $shiftId ]
                );

            }else{


                if(!$request->has('emparray')){
                   
                    if ($request->has('searchname') && !empty($request->input('searchname'))) {
                        $matchingDataQuery = "
                        SELECT empid, serviceno, empfullname, empnic
                        FROM (
                            SELECT subquery.mainid AS empid, subquery.service_no AS serviceno, subquery.subregion_id AS subregion,
                            subquery.emp_name_with_initial AS empfullname, subquery.emp_national_id AS empnic, subquery.subregion_id_to
                            FROM (
                                SELECT e.*, e.id AS mainid, et.emp_id AS employeeid, et.from_date AS fromdate, et.to_date AS todate, te.subregion_id_to, te.approve_status AS approvaltransfer
                                FROM employees e
                                LEFT JOIN employeetransfer_details et ON e.id = et.emp_id
                                LEFT JOIN employeetransfers te ON et.transfer_id = te.id
                                WHERE (e.deleted = '0' OR et.status = '1')
                            ) AS subquery
                            WHERE subquery.subregion_id = ? OR subquery.subregion_id_to = ?
                              AND subquery.fromdate <= ? AND subquery.todate >= ? AND subquery.approvaltransfer = '1' AND subquery.emp_category = '2' GROUP BY empid
                        ) AS subquery2 
                        LEFT JOIN empattendances AS emt ON subquery2.empid = emt.emp_id AND emt.date = ? AND emt.shift_id = ?
                        WHERE (emt.id IS null OR (emt.delete_status = '1' AND emt.id IS NOT NULL))
                          AND subquery2.empfullname LIKE ?
                        ";
        
                        $results = DB::select(
                            $matchingDataQuery,
                            [$areaId, $areaId, $today, $today, $today, $shiftId, '%'. $searchTerm .'%']
                        );
                    
                    }else{
    
                        $matchingDataQuery = "
                        SELECT empid, serviceno, empfullname, empnic
                        FROM (
                        SELECT subquery.mainid AS empid, subquery.service_no AS serviceno, subquery.subregion_id AS subregion,
                               subquery.emp_name_with_initial AS empfullname, subquery.emp_national_id AS empnic, subquery.subregion_id_to
                        FROM (
                            SELECT e.*, e.id AS mainid, et.emp_id AS employeeid, et.from_date AS fromdate, et.to_date AS todate, te.subregion_id_to, te.approve_status AS approvaltransfer,
                                   et.status AS deletestatus, te.status AS maindelete
                            FROM employees e
                            LEFT JOIN employeetransfer_details et ON e.id = et.emp_id
                            LEFT JOIN employeetransfers te ON et.transfer_id = te.id
                            WHERE (e.deleted = '0' OR et.status = '1')
                        ) AS subquery
                        WHERE subquery.subregion_id = ? OR subquery.subregion_id_to = ?
                          AND subquery.fromdate <= ? AND subquery.todate >= ? AND subquery.approvaltransfer = '1'
                          AND subquery.emp_category = '2' GROUP BY empid
                            ) AS subquery2
                            LEFT JOIN empattendances AS emt ON subquery2.empid = emt.emp_id AND emt.date = ? AND emt.shift_id = ?
                        WHERE (emt.id IS null OR (emt.delete_status = '1' AND emt.id IS NOT NULL)) AND subquery2.serviceno LIKE ?
                        ";
        
                        $results = DB::select(
                            $matchingDataQuery,
                            [$areaId, $areaId, $today, $today, $today, $shiftId, '%'. $searchTerm .'%']
                        );
                    
                    }

                }else{
                    
                    $flattenedArray = array_reduce($addemplist, function ($carry, $item) {
                        $carry[] = $item['emparray'];
                        return $carry;
                    }, []);

                    if ($request->has('searchname') && !empty($request->input('searchname'))) {
                        $matchingDataQuery = "
                        SELECT empid, serviceno, empfullname, empnic
                        FROM (
                            SELECT subquery.mainid AS empid, subquery.service_no AS serviceno, subquery.subregion_id AS subregion,
                            subquery.emp_name_with_initial AS empfullname, subquery.emp_national_id AS empnic, subquery.subregion_id_to
                            FROM (
                                SELECT e.*, e.id AS mainid, et.emp_id AS employeeid, et.from_date AS fromdate, et.to_date AS todate, te.subregion_id_to, te.approve_status AS approvaltransfer
                                FROM employees e
                                LEFT JOIN employeetransfer_details et ON e.id = et.emp_id
                                LEFT JOIN employeetransfers te ON et.transfer_id = te.id
                                WHERE (e.deleted = '0' OR et.status = '1')
                            ) AS subquery
                            WHERE subquery.subregion_id = ? OR subquery.subregion_id_to = ?
                              AND subquery.fromdate <= ? AND subquery.todate >= ? AND subquery.approvaltransfer = '1' AND subquery.emp_category = '2' GROUP BY empid
                        ) AS subquery2 
                        LEFT JOIN empattendances AS emt ON subquery2.empid = emt.emp_id AND emt.date = ? AND emt.shift_id = ?
                        WHERE (emt.id IS null OR (emt.delete_status = '1' AND emt.id IS NOT NULL))
                          AND subquery2.empfullname LIKE ?
                          AND subquery2.empid NOT IN (" . implode(',', $flattenedArray) . ")
                        ";
        
                        $results = DB::select(
                            $matchingDataQuery,
                            [$areaId, $areaId, $today, $today, $today, $shiftId, '%'. $searchTerm .'%']
                        );
                    
                    }else{
    
                        $matchingDataQuery = "
                        SELECT empid, serviceno, empfullname, empnic
                        FROM (
                            SELECT subquery.mainid AS empid, subquery.service_no AS serviceno, subquery.subregion_id AS subregion,
                            subquery.emp_name_with_initial AS empfullname, subquery.emp_national_id AS empnic, subquery.subregion_id_to
                            FROM (
                                SELECT e.*, e.id AS mainid, et.emp_id AS employeeid, et.from_date AS fromdate, et.to_date AS todate, te.subregion_id_to, te.approve_status AS approvaltransfer
                                FROM employees e
                                LEFT JOIN employeetransfer_details et ON e.id = et.emp_id
                                LEFT JOIN employeetransfers te ON et.transfer_id = te.id
                                WHERE (e.deleted = '0' OR et.status = '1')
                            ) AS subquery
                            WHERE subquery.subregion_id = ? OR subquery.subregion_id_to = ?
                              AND subquery.fromdate <= ? AND subquery.todate >= ? AND subquery.approvaltransfer = '1'AND subquery.emp_category = '2' GROUP BY empid
                        ) AS subquery2 
                        LEFT JOIN empattendances AS emt ON subquery2.empid = emt.emp_id AND emt.date = ? AND emt.shift_id = ?
                        WHERE (emt.id IS null OR (emt.delete_status = '1' AND emt.id IS NOT NULL))
                          AND subquery2.serviceno LIKE ?
                          AND subquery2.empid NOT IN (" . implode(',', $flattenedArray) . ")
                        ";
        
                        $results = DB::select(
                            $matchingDataQuery,
                            [$areaId, $areaId, $today, $today, $today, $shiftId, '%'. $searchTerm .'%']
                        );
                    
                    }
                }

               

            }
            
            $data=array();
            // Check if results are found and return them as JSON
            if (!empty($results)) {
                foreach ($results as $row) {
                    $data[]=array("id"=>$row->empid, "text"=>$row->serviceno.' - '.$row->empfullname.' - '.$row->empnic);
                }
                
                // echo json_encode($data);
                
                return json_encode($data);
            } else {
                // If no matching data is found, return an empty response or handle as needed
                return json_encode($data);
            }
        }
        
}
