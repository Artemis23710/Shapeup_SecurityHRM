<?php

namespace App\Http\Controllers\Security_Module\Carder;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Security_module\Customer;
use App\Security_module\Customerrequest;
use App\Security_module\Customerbranch;
use App\Security_module\Customerrequest_ratedetail;
use App\Security_module\Customerrequestdetail;
use App\Security_module\empallocation;
use App\Security_module\empallocationdetail;
use App\Security_module\Newbusinessproposal;
use Carbon\Carbon;
use DateInterval;
use DatePeriod;
use DateTime;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Yajra\Datatables\Datatables;
use \PDF;
use Dompdf\Dompdf; 


class CustomerrequestController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    public function index()
    {
        $customers = Customer::orderBy('id', 'asc')->whereIn('customers.status', [1])->get();
        $areas = Customerbranch::orderBy('id', 'asc')->whereIn('customerbranches.status', [1])->get();
         $holidays = DB::table('holiday_types')->whereBetween('id', [4, 9])->get();
        
        $shifttypes = DB::table('shift_types')->select('shift_types.*')->where('deleted', 0)->get();
        $subcustomer = DB::table('subcustomers')->select('subcustomers.*')->get();

         $titles = DB::table('job_titles')->where('occupation_group_id', 100)->get();

         $specialholidays = DB::table('holiday_types')->where('id', 8)->get();

         $newbusinessproposals = DB::table('newbusinessproposals')
         ->select('newbusinessproposals.*')
         ->whereIn('newbusinessproposals.status', [1, 2])
         ->where('newbusinessproposals.approve_status', 1)
         ->where('newbusinessproposals.quotation_issue_status', 1)
         ->where('newbusinessproposals.quotation_approvel_status', 1)
         ->where('newbusinessproposals.cadre_issue_status', 0)
         ->get();

        return view('Security.Customerrequest.customerrequest', compact('newbusinessproposals','customers', 'areas', 'titles', 'holidays', 'shifttypes','subcustomer','specialholidays','approvel01permission','approvel02permission','approvel03permission','listpermission','editpermission','deletepermission','statuspermission','userPermissions'));
    }

    public function insert(Request $request)
    {
        

        $this->validate($request, [
            'customer' => 'required',
            'area' => 'required',
            'fromdate' => 'required',
            'todate' => 'required',
            'DetailsArrays' => 'required',
        ]);

            $checkcustomer=$request->input('customer');
            $checkcustomerbranch=$request->input('area');
            $checkfromdate=$request->input('fromdate');
            $checktodate=$request->input('todate');

            $overlapRecords = Customerrequest::where('customer_id', $checkcustomer)
            ->where('customerbranch_id', $checkcustomerbranch)
            ->whereIn('status', [1, 2])
                ->where(function ($query) use ($checkfromdate, $checktodate) {
                    $query->where(function ($query) use ($checkfromdate, $checktodate) {
                        $query->whereBetween('fromdate', [$checkfromdate, $checktodate])
                            ->orWhereBetween('todate', [$checkfromdate, $checktodate]);
                    })->orWhere(function ($query) use ($checkfromdate, $checktodate) {
                        $query->where('fromdate', '<', $checkfromdate)
                            ->where('todate', '>', $checktodate);
                    });
                })
                ->exists();

            if ($overlapRecords) {
                return response()->json(['status' => 2, 'message' => 'This Range allready allocated']);
            } else {
                $customerrequest = new Customerrequest();
                $customerrequest->customer_id = $request->input('customer');
                $customerrequest->subcustomer_id = $request->input('subcustomer');
                $customerrequest->customerbranch_id = $request->input('area');
                $customerrequest->fromdate = $request->input('fromdate');
                $customerrequest->todate = $request->input('todate');
                // $customerrequest->holiday_id = $request->input('holiday');
                $customerrequest->subregion_id = $request->input('subregion_id');
                // $customerrequest->shift_id = $request->input('shift');
                $customerrequest->requeststatus = 'Normal';
                $customerrequest->newbusiness_id = $request->input('newbusiness');
                // $customerrequest->salarydate = $request->input('salarydate');
                // $customerrequest->invoicedate = $request->input('invoicedate');
                $customerrequest->status = '1';
                $customerrequest->approve_status = '0';
                $customerrequest->approve_01 = '0';
                $customerrequest->approve_02 = '0';
                $customerrequest->approve_03 = '0';
                $customerrequest->status = '1';
                $customerrequest->create_by = Auth::id();
                $customerrequest->update_by = '0';
                $customerrequest->save();

                $requestID = $customerrequest->id;

                $DetailsArrays = $request->input('DetailsArrays');

                foreach ($DetailsArrays as $title => $dataArray) {
                    foreach ($dataArray as $dataObject) {
                        $jobtitle = $dataObject['jobtitle'];
                        $shift = $dataObject['shift'];
                        $holiday = $dataObject['holiday'];
                        $value = $dataObject['value'];
                        
                    $customerrequestdetail = new Customerrequestdetail();
                    $customerrequestdetail->customerrequest_id = $requestID;
                    $customerrequestdetail->job_title_id = $jobtitle;
                    $customerrequestdetail->count = $value;
                    $customerrequestdetail->shift_id = $shift;
                    $customerrequestdetail->holiday_id = $holiday;
                    $customerrequestdetail->status = '1';
                    $customerrequestdetail->create_by = Auth::id();
                    $customerrequestdetail->update_by = '0';
                    $customerrequestdetail->save();
                    }
                }

                $RateArrays = $request->input('RateArrays');
                    foreach ($RateArrays as $dataArray) {
                        foreach ($dataArray as $dataObject) {
                            $jobtitle = $dataObject['jobtitle'];
                            $rateType = $dataObject['rateType'];
                            $value = $dataObject['value'];

                            $newbusinessproposal_ratedetail = new Customerrequest_ratedetail();
                            $newbusinessproposal_ratedetail->customerrequest_id = $requestID;
                            $newbusinessproposal_ratedetail->job_title_id = $jobtitle;
                            $newbusinessproposal_ratedetail->rate_type = $rateType;
                            $newbusinessproposal_ratedetail->value = $value;
                            $newbusinessproposal_ratedetail->status = '1';
                            $newbusinessproposal_ratedetail->create_by = Auth::id();
                            $newbusinessproposal_ratedetail->update_by = '0';
                            $newbusinessproposal_ratedetail->save();
                        }
                    }

                    $newbusiness_id = $request->input('newbusiness');
                    if($newbusiness_id){
                        $form_data1 = array(
                            'cadre_issue_status' =>  '1',
                        );
                        Newbusinessproposal::findOrFail($newbusiness_id)
                        ->update($form_data1);
                    }
            
                    
                return response()->json(['status' => 1, 'message' => 'Customer Request is Successfully Created']);
            }

    }
 

    public function displaycustomerrequest(Request $request)
    {

        $requests = DB::table('customerrequests')               
                    ->leftjoin('customers', 'customerrequests.customer_id', '=', 'customers.id')
                    ->leftjoin('subcustomers', 'customerrequests.subcustomer_id', '=', 'subcustomers.id')
                    ->leftjoin('shift_types', 'customerrequests.shift_id', '=', 'shift_types.id')
                    ->leftjoin('customerbranches', 'customerrequests.customerbranch_id', '=', 'customerbranches.id')
                    ->select('customerrequests.*','customers.name AS customername','customerbranches.branch_name AS branch_name','subcustomers.sub_name AS sub_name','shift_types.shift_name AS shift_name')
                    ->whereIn('customerrequests.status', [1, 2])
                    ->get();

        return Datatables::of($requests)
            ->addIndexColumn()
            ->addColumn('action', function ($row) {
                $user = Auth::user();

                $btn='';

                $requestype=$row->requeststatus;

              
                    if($row->approve_01 == 0){
                        if($requestype=="Normal"){
                            $btn .= ' <button name="appL1" id="'.$row->id.'" class="appL1 btn btn-outline-danger btn-sm" type="submit"><i class="fas fa-level-up-alt"></i></button>';
                        }else{
                            $btn .= ' <button name="special_appL1" id="'.$row->id.'" class="special_appL1 btn btn-outline-danger btn-sm" type="submit"><i class="fas fa-level-up-alt"></i></button>';
                        }
                       
                    }
               
                    if($row->approve_01 == 1 && $row->approve_02 == 0){
                        if($requestype=="Normal"){
                            $btn .= ' <button name="appL2" id="'.$row->id.'" class="appL2 btn btn-outline-warning btn-sm" type="submit"><i class="fas fa-level-up-alt"></i></button>';
                        }else{
                            $btn .= ' <button name="special_appL2" id="'.$row->id.'" class="special_appL2 btn btn-outline-warning btn-sm" type="submit"><i class="fas fa-level-up-alt"></i></button>';
                        }
                    }
               
                    if($row->approve_02 == 1 && $row->approve_03 == 0 ){
                        if($requestype=="Normal"){
                            $btn .= ' <button name="appL3" id="'.$row->id.'" class="appL3 btn btn-outline-info btn-sm" type="submit"><i class="fas fa-level-up-alt"></i></button>';
                        }else{
                            $btn .= ' <button name="special_appL3" id="'.$row->id.'" class="special_appL3 btn btn-outline-info btn-sm" type="submit"><i class="fas fa-level-up-alt"></i></button>';  
                        }
                    }
                
                    if($row->approve_03 == 1 ){
                        if($requestype=="Normal"){
                            $btn .= ' <button name="view" id="'.$row->id.'" class="view btn btn-outline-secondary btn-sm"
                           role="button"><i class="fa fa-eye"></i></button>';
                        }else{
                            $btn .= ' <button name="specialview" id="'.$row->id.'" class="specialview btn btn-outline-secondary btn-sm"
                           role="button"><i class="fa fa-eye"></i></button>';
                        }
                   }
                

                // $btn .= ' <button name="viewpdf" id="'.$row->id.'" class="viewDocument btn btn-outline-primary btn-sm"
                //    role="button"><i class="fa fa-download"></i></button>';

                       
                            if($requestype=="Normal"){
                                $btn .= ' <button name="edit" id="'.$row->id.'" class="edit btn btn-outline-primary btn-sm" type="submit"><i class="fas fa-pencil-alt"></i></button>';
                            }else{
                                $btn .= ' <button name="specialedit" id="'.$row->id.'" class="specialedit btn btn-outline-primary btn-sm" type="submit"><i class="fas fa-pencil-alt"></i></button>'; 
                            }
                          
                       
                            if($row->status == 1){
                                $btn .= ' <a href="'.route('customerrequeststatus', ['id' => $row->id, 'stasus' => 2]) .'" onclick="return deactive_confirm()" target="_self" class="btn btn-outline-success btn-sm mr-1 "><i class="fas fa-check"></i></a>';
                            }else{
                                $btn .= '&nbsp;<a href="'.route('customerrequeststatus', ['id' => $row->id, 'stasus' => 1]) .'" onclick="return active_confirm()" target="_self" class="btn btn-outline-warning btn-sm mr-1 "><i class="fas fa-times"></i></a>';
                            }
                        

               
                    $btn .= ' <button name="delete" id="'.$row->id.'" class="delete btn btn-outline-danger btn-sm"><i class="far fa-trash-alt"></i></button>';  
                
                 return $btn;
            })
            ->rawColumns(['action'])
            ->make(true);
    }

    public function delete(Request $request){
        
      
   
        
        $id = Request('id');
        $current_date_time = Carbon::now()->toDateTimeString();
        $form_data = array(
            'status' =>  '3',
            'update_by' => Auth::id(),
            'updated_at' => $current_date_time,
        );
        Customerrequest::findOrFail($id)
        ->update($form_data);

        empallocation::where('request_id', $id)
        ->update([
            'status' =>  '3',
            'update_by' => Auth::id(),
            'updated_at' => $current_date_time,
        ]);

        $newbusiness_id = Request('newbusiness_id');
        $form_data1 = array(
           'cadre_issue_status' =>  '0',
       );
       Newbusinessproposal::findOrFail($newbusiness_id)
       ->update($form_data1);

        return response()->json(['success' => 'Customer Request is successfully Deleted']);

    }

    // normal request approvel
    public function approvel_details(Request $request){
        

            $id = Request('id');
            if (request()->ajax()){
            $data = DB::table('customerrequests')
                        ->leftjoin('customerrequestdetails', 'customerrequestdetails.customerrequest_id', '=', 'customerrequests.id')
                        ->leftjoin('customers', 'customerrequests.customer_id', '=', 'customers.id')
                        ->leftjoin('subcustomers', 'customerrequests.subcustomer_id', '=', 'subcustomers.customer_id')
                        ->leftjoin('customerbranches', 'customerrequests.customerbranch_id', '=', 'customerbranches.id')
                        ->leftjoin('job_titles', 'customerrequestdetails.job_title_id', '=', 'job_titles.id')
                        ->select('customerrequests.*', 'customers.name', 'customerbranches.branch_name', 'customerrequestdetails.job_title_id', 'customerrequestdetails.count','subcustomers.sub_name')
                        ->where('customerrequests.id', $id)
                        ->get(); 

                        $requestlist = $this->app_reqestcountlist($id); 

                        $responseData = array(
                            'mainData' => $data[0],
                            'requestdata' => $requestlist,
                        );

            return response() ->json(['result'=>  $responseData]);
        }
    }

    private function app_reqestcountlist($id){
        $recordID =$id ;

        $datadetails = DB::table('customerrequests')
        ->leftjoin('customerrequestdetails', 'customerrequestdetails.customerrequest_id', '=', 'customerrequests.id')
        ->leftjoin('job_titles', 'customerrequestdetails.job_title_id', '=', 'job_titles.id')
        ->leftjoin('holiday_types', 'customerrequestdetails.holiday_id', '=', 'holiday_types.id')
        ->leftjoin('shift_types', 'customerrequestdetails.shift_id', '=', 'shift_types.id')
        ->select('customerrequests.*', 'job_titles.title AS title','job_titles.id AS title_id', 'holiday_types.name', 'shift_types.shift_name AS shift_name','shift_types.id AS shift_id','customerrequestdetails.count AS count','customerrequestdetails.holiday_id AS holiday_id','customerrequestdetails.shift_id AS shift_id','customerrequestdetails.job_title_id', DB::raw('(customerrequestdetails.id) AS customerrequestdetailsID'))
        ->where('customerrequestdetails.customerrequest_id', $recordID)
        ->whereIn('customerrequestdetails.status', [1, 2])
        ->get(); 
        

        $titles = DB::table('job_titles')->where('occupation_group_id', 100)->get();
        $holidays = DB::table('holiday_types')->whereBetween('id', [4, 9])->get();

            $rates = DB::table('customerrequest_ratedetails')
            ->select('customerrequest_ratedetails.*')
            ->where('customerrequest_ratedetails.customerrequest_id', $recordID)
            ->get();

    

            $htmlTable = '';

            foreach ($titles as $title) {
            $htmlTable .= '<tr>';
            $htmlTable .= '<th id="' . $title->id . '">' . $title->title . '</th>';
            
            foreach ($rates as $rate) {
                if($rate->job_title_id==$title->id){
                    if($rate->rate_type=='shiftrate'){
                    $htmlTable .= '<td class="text-center"><input type="number" class="text-center rate-input3"  arate_type3="shiftrate" jobtitle_id3="' . $title->id . '" style="width: 70px;border: none; background-color: transparent" id="' . $title->id .'_shiftrate3" name="' . $title->id .'_shiftrate3" value="'.$rate->value.'" readonly></td>';
                }
                else if($rate->rate_type=='salaryrate'){
                    $htmlTable .= '<td class="text-center"><input type="number" class="text-center rate-input3" rate_type3="salaryrate" jobtitle_id3="' . $title->id . '" style="width: 70px;border: none; background-color: transparent" id="' . $title->id . '_salaryrate3" name="' . $title->id. '_salaryrate3" value="'.$rate->value.'" readonly></td>';
                }else if($rate->rate_type=='otrate'){
                    $htmlTable .= '<td class="text-center"><input type="number" class="text-center rate-input3" rate_type3="otrate" jobtitle_id3="' . $title->id . '" style="width: 70px;border: none; background-color: transparent" id="' . $title->id . '_otrate3" name="' . $title->id. '_otrate3" value="'.$rate->value.'" readonly></td>';
                }
                
            }
            }

            foreach ($holidays as $holiday) {
                $dayInputValue = '';
                $nightInputValue = '';

                foreach ($datadetails as $rowlist) {
                    if ($rowlist->title_id == $title->id && $rowlist->holiday_id == $holiday->id) {
                        if ($rowlist->shift_id == 2) {
                            $dayInputValue = $rowlist->count;
                        } elseif ($rowlist->shift_id == 3) {
                            $nightInputValue = $rowlist->count;
                        }
                    }
                }

                $htmlTable .= '<td class="text-center"><input type="number" class="text-center holiday-input3" jobtitle_id3="' . $title->id . '" shift_id3="2" holiday_id2="' . $holiday->id . '" data-holiday3="' . $holiday->name . '" data-time3="day" style="width: 55px; border: none; background-color: transparent" id="' . $title->title . $holiday->name . '_day2" name="' . $title->title . $holiday->name . '_day2" value="' . $dayInputValue . '" readonly></td>';
                $htmlTable .= '<td class="text-center"><input type="number" class="text-center holiday-input3" jobtitle_id3="' . $title->id . '" shift_id3="3" holiday_id2="' . $holiday->id . '" data-holiday3="' . $holiday->name . '" data-time3="night" style="width: 55px; border: none; background-color: transparent" id="' . $title->title . $holiday->name . '_night2" name="' . $title->title . $holiday->name . '_night2" value="' . $nightInputValue . '" readonly></td>';
            }

            $htmlTable .= '</tr>';
            }

            return $htmlTable;

    }


    public function edit(Request $request){
           
       
   
            $id = Request('id');
            if (request()->ajax()){
            $data = DB::table('customerrequests')
                        ->leftjoin('customerrequestdetails', 'customerrequestdetails.customerrequest_id', '=', 'customerrequests.id')
                        ->leftjoin('customers', 'customerrequests.customer_id', '=', 'customers.id')
                        ->leftjoin('subcustomers', 'customerrequests.subcustomer_id', '=', 'subcustomers.customer_id')
                        ->leftjoin('customerbranches', 'customerrequests.customerbranch_id', '=', 'customerbranches.id')
                        ->leftjoin('job_titles', 'customerrequestdetails.job_title_id', '=', 'job_titles.id')
                        ->select('customerrequests.*', 'customers.name', 'customerbranches.branch_name', 'customerrequestdetails.job_title_id', 'customerrequestdetails.count','subcustomers.sub_name')
                        ->where('customerrequests.id', $id)
                        ->get(); 

                        $requestlist = $this->reqestcountlist($id); 
    
                        $responseData = array(
                            'mainData' => $data[0],
                            'requestdata' => $requestlist,
                        );
    
            return response() ->json(['result'=>  $responseData]);
        }
    }

    private function reqestcountlist($id){

        $recordID =$id ;

       $datadetails = DB::table('customerrequests')
       ->leftjoin('customerrequestdetails', 'customerrequestdetails.customerrequest_id', '=', 'customerrequests.id')
       ->leftjoin('job_titles', 'customerrequestdetails.job_title_id', '=', 'job_titles.id')
       ->leftjoin('holiday_types', 'customerrequestdetails.holiday_id', '=', 'holiday_types.id')
       ->leftjoin('shift_types', 'customerrequestdetails.shift_id', '=', 'shift_types.id')
       ->select('customerrequests.*', 'job_titles.title AS title','job_titles.id AS title_id', 'holiday_types.name', 'shift_types.shift_name AS shift_name','shift_types.id AS shift_id','customerrequestdetails.count AS count','customerrequestdetails.holiday_id AS holiday_id','customerrequestdetails.shift_id AS shift_id','customerrequestdetails.job_title_id', DB::raw('(customerrequestdetails.id) AS customerrequestdetailsID'))
       ->where('customerrequestdetails.customerrequest_id', $recordID)
       ->whereIn('customerrequestdetails.status', [1, 2])
       ->get(); 
       

        $titles = DB::table('job_titles')->where('occupation_group_id', 100)->get();
        $holidays = DB::table('holiday_types')->whereBetween('id', [4, 9])->get();

                $rates = DB::table('customerrequest_ratedetails')
                ->select('customerrequest_ratedetails.*')
                ->where('customerrequest_ratedetails.customerrequest_id', $recordID)
                ->get();

            $htmlTable = '';

            foreach ($titles as $title) {
                $htmlTable .= '<tr>';
                $htmlTable .= '<th id="' . $title->id . '">' . $title->title . '</th>';

                foreach ($rates as $rate) {
                    if($rate->job_title_id==$title->id){
                        if($rate->rate_type=='shiftrate'){
                        $htmlTable .= '<td class="text-center"><input type="number" class="text-center rate-input2" onkeyup="calculateTotal2()" rate_type2="shiftrate" jobtitle_id2="' . $title->id . '" style="width: 70px;border: none; background-color: transparent" id="' . $title->id .'_shiftrate2" name="' . $title->id .'_shiftrate2" value="'.$rate->value.'"></td>';
                    }
                    else if($rate->rate_type=='salaryrate'){
                        $htmlTable .= '<td class="text-center"><input type="number" class="text-center rate-input2" onkeyup="calculateTotal2();" rate_type2="salaryrate" jobtitle_id2="' . $title->id . '" style="width: 70px;border: none; background-color: transparent" id="' . $title->id . '_salaryrate2" name="' . $title->id. '_salaryrate2" value="'.$rate->value.'"></td>';
                    }else if($rate->rate_type=='otrate'){
                        $htmlTable .= '<td class="text-center"><input type="number" class="text-center rate-input2" onkeyup="calculateTotal2();" rate_type2="otrate" jobtitle_id2="' . $title->id . '" style="width: 70px;border: none; background-color: transparent" id="' . $title->id . '_otrate2" name="' . $title->id. '_otrate2" value="'.$rate->value.'"></td>';
                    }
                }
                }

                foreach ($holidays as $holiday) {
                    $dayInputValue = '';
                    $nightInputValue = '';

                    foreach ($datadetails as $rowlist) {
                        if ($rowlist->title_id == $title->id && $rowlist->holiday_id == $holiday->id) {
                            if ($rowlist->shift_id == 2) {
                                $dayInputValue = $rowlist->count;
                            } elseif ($rowlist->shift_id == 3) {
                                $nightInputValue = $rowlist->count;
                            }
                        }
                    }

                    $htmlTable .= '<td class="text-center"><input type="number" class="text-center holiday-input2" onkeyup="calculateTotal2()" jobtitle_id2="' . $title->id . '" shift_id2="2" holiday_id2="' . $holiday->id . '" data-holiday2="' . $holiday->name . '" data-time2="day" style="width: 55px; border: none; background-color: transparent" id="' . $title->title . $holiday->name . '_day2" name="' . $title->title . $holiday->name . '_day2" value="' . $dayInputValue . '"></td>';
                    $htmlTable .= '<td class="text-center"><input type="number" class="text-center holiday-input2" onkeyup="calculateTotal2()" jobtitle_id2="' . $title->id . '" shift_id2="3" holiday_id2="' . $holiday->id . '" data-holiday2="' . $holiday->name . '" data-time2="night" style="width: 55px; border: none; background-color: transparent" id="' . $title->title . $holiday->name . '_night2" name="' . $title->title . $holiday->name . '_night2" value="' . $nightInputValue . '"></td>';
                }

                $htmlTable .= '</tr>';
            }

            return $htmlTable;


    }
  

    public function update(Request $request){
        
            $current_date_time = Carbon::now()->toDateTimeString();

        $this->validate($request, [
            'customer' => 'required',
            'area' => 'required',
            'fromdate' => 'required',
            'todate' => 'required',
            'DetailsArrays' => 'required',
        ]);

        $hidden_id = $request->input('hidden_id');

        $customerrequest = Customerrequest::where('id', $hidden_id)->first();
        $customerrequest->customer_id = $request->input('customer');
        $customerrequest->subcustomer_id = $request->input('subcustomer');
        $customerrequest->customerbranch_id = $request->input('area');
        $customerrequest->fromdate = $request->input('fromdate');
        $customerrequest->todate = $request->input('todate');
        $customerrequest->subregion_id = $request->input('subregion_id');
        // $customerrequest->salarydate = $request->input('salarydate');
        // $customerrequest->invoicedate = $request->input('invoicedate');
        $customerrequest->allocationstatus = '0';
        $customerrequest->approve_status = '0';
        $customerrequest->approve_01 = '0';
        $customerrequest->approve_02 = '0';
        $customerrequest->approve_03 = '0';
        $customerrequest->update_by = Auth::id();
        $customerrequest->save();

        DB::table('customerrequestdetails')
        ->where('customerrequest_id', $hidden_id)
        ->delete();
        DB::table('customerrequest_ratedetails')
        ->where('customerrequest_id', $hidden_id)
        ->delete();
    
        $DetailsArrays = $request->input('DetailsArrays');

        foreach ($DetailsArrays as $title => $dataArray) {
            foreach ($dataArray as $dataObject) {
                $jobtitle = $dataObject['jobtitle'];
                $shift = $dataObject['shift'];
                $holiday = $dataObject['holiday'];
                $value = $dataObject['value'];
                
            $customerrequestdetail = new Customerrequestdetail();
            $customerrequestdetail->customerrequest_id = $hidden_id;
            $customerrequestdetail->job_title_id = $jobtitle;
            $customerrequestdetail->count = $value;
            $customerrequestdetail->shift_id = $shift;
            $customerrequestdetail->holiday_id = $holiday;
            $customerrequestdetail->status = '1';
            $customerrequestdetail->create_by = Auth::id();
            $customerrequestdetail->update_by = '0';
            $customerrequestdetail->save();
            }
        }
        $RateArrays = $request->input('RateArrays');
        foreach ($RateArrays as $dataArray) {
            foreach ($dataArray as $dataObject) {
                $jobtitle = $dataObject['jobtitle'];
                $rateType = $dataObject['rateType'];
                $value = $dataObject['value'];

                $newbusinessproposal_ratedetail = new Customerrequest_ratedetail();
                $newbusinessproposal_ratedetail->customerrequest_id = $hidden_id;
                $newbusinessproposal_ratedetail->job_title_id = $jobtitle;
                $newbusinessproposal_ratedetail->rate_type = $rateType;
                $newbusinessproposal_ratedetail->value = $value;
                $newbusinessproposal_ratedetail->status = '1';
                $newbusinessproposal_ratedetail->create_by = Auth::id();
                $newbusinessproposal_ratedetail->update_by = '0';
                $newbusinessproposal_ratedetail->save();
            }
        }
      

        return response()->json(['status' => 1, 'message' => 'Customer Request is Successfully Updated']);

    }

    public function approve(Request $request){

       
        $id = Request('id');
        $applevel = Request('applevel');
        $current_date_time = Carbon::now()->toDateTimeString();

        if($applevel == 1){
            
            $form_data = array(
                'approve_01' =>  '1',
                'approve_01_time' => $current_date_time,
                'approve_01_by' => Auth::id(),
            );
            Customerrequest::findOrFail($id)
            ->update($form_data);

            return response()->json(['success' => 'Customer Request is successfully Approved']);

         }elseif($applevel == 2){
            $form_data = array(
                'approve_02' =>  '1',
                'approve_02_time' => $current_date_time,
                'approve_02_by' => Auth::id(),
            );
            Customerrequest::findOrFail($id)
           ->update($form_data);
  
            return response()->json(['success' => 'Customer Request is successfully Approved']);

         }else{
            $form_data = array(
                'approve_status' =>  '1',
                'approve_03' =>  '1',
                'approve_03_time' => $current_date_time,
                'approve_03_by' => Auth::id(),
            );
            Customerrequest::findOrFail($id)
            ->update($form_data);
   
           return response()->json(['success' => 'Customer Request is successfully Approved']);
          }
    }

    public function status($id,$statusid){


        if($statusid == 1){
            $form_data = array(
                'status' =>  '1',
                'update_by' => Auth::id(),
            );
            Customerrequest::findOrFail($id)
            ->update($form_data);
    
            return redirect()->route('customerrequest');
        } else{
            $form_data = array(
                'status' =>  '2',
                'update_by' => Auth::id(),
            );
            Customerrequest::findOrFail($id)
            ->update($form_data);
    
            return redirect()->route('customerrequest');
        }

    }



    // spectial request part
    public function specialrequestinsert(Request $request)
    {
      

        $this->validate($request, [
            'customer' => 'required',
            'area' => 'required',
            'fromdate' => 'required',
            'todate' => 'required',
            'DetailsArrays' => 'required',
        ]);

        $customerrequest = new Customerrequest();
        $customerrequest->customer_id = $request->input('customer');
        $customerrequest->subcustomer_id = $request->input('subcustomer');
        $customerrequest->customerbranch_id = $request->input('area');
        $customerrequest->fromdate = $request->input('fromdate');
        $customerrequest->todate = $request->input('todate');
        // $customerrequest->holiday_id = $request->input('holiday');
        $customerrequest->subregion_id = $request->input('subregion_id');
        // $customerrequest->shift_id = $request->input('shift');
        $customerrequest->requeststatus = 'Special';
        $customerrequest->status = '1';
        $customerrequest->approve_status = '0';
        $customerrequest->approve_01 = '0';
        $customerrequest->approve_02 = '0';
        $customerrequest->approve_03 = '0';
        $customerrequest->status = '1';
        $customerrequest->create_by = Auth::id();
        $customerrequest->update_by = '0';
        $customerrequest->save();

        $requestID = $customerrequest->id;

        $DetailsArrays = $request->input('DetailsArrays');

        foreach ($DetailsArrays as $title => $dataArray) {
            foreach ($dataArray as $dataObject) {
                $jobtitle = $dataObject['jobtitle'];
                $shift = $dataObject['shift'];
                $holiday = $dataObject['holiday'];
                $value = $dataObject['value'];
                
            $customerrequestdetail = new Customerrequestdetail();
            $customerrequestdetail->customerrequest_id = $requestID;
            $customerrequestdetail->job_title_id = $jobtitle;
            $customerrequestdetail->count = $value;
            $customerrequestdetail->shift_id = $shift;
            $customerrequestdetail->holiday_id = $holiday;
            $customerrequestdetail->status = '1';
            $customerrequestdetail->create_by = Auth::id();
            $customerrequestdetail->update_by = '0';
            $customerrequestdetail->save();
            }
        }


        return response()->json(['status' => 1, 'message' => 'Cadre Special Request is Successfully Created']);
    }

    // special request approvel
public function specialapprovel_details(Request $request){
    


    $id = Request('id');
    if (request()->ajax()){
        $data = DB::table('customerrequests')
        ->leftjoin('customerrequestdetails', 'customerrequestdetails.customerrequest_id', '=', 'customerrequests.id')
        ->leftjoin('customers', 'customerrequests.customer_id', '=', 'customers.id')
        ->leftjoin('subcustomers', 'customerrequests.subcustomer_id', '=', 'subcustomers.customer_id')
        ->leftjoin('customerbranches', 'customerrequests.customerbranch_id', '=', 'customerbranches.id')
        ->leftjoin('job_titles', 'customerrequestdetails.job_title_id', '=', 'job_titles.id')
        ->select('customerrequests.*', 'customers.name', 'customerbranches.branch_name', 'customerrequestdetails.job_title_id', 'customerrequestdetails.count','subcustomers.sub_name')
        ->where('customerrequests.id', $id)
        ->get(); 

        $requestlist = $this->specialapp_reqestcountlist($id); 
       
        $responseData = array(
            'mainData' => $data[0],
            'requestdata' => $requestlist,
        );

return response() ->json(['result'=>  $responseData]);
}
}

    private function specialapp_reqestcountlist($id){
                $recordID =$id ;

                $datadetails = DB::table('customerrequests')
                ->leftjoin('customerrequestdetails', 'customerrequestdetails.customerrequest_id', '=', 'customerrequests.id')
                ->leftjoin('job_titles', 'customerrequestdetails.job_title_id', '=', 'job_titles.id')
                ->leftjoin('holiday_types', 'customerrequestdetails.holiday_id', '=', 'holiday_types.id')
                ->leftjoin('shift_types', 'customerrequestdetails.shift_id', '=', 'shift_types.id')
                ->select('customerrequests.*', 'job_titles.title AS title','job_titles.id AS title_id', 'holiday_types.name', 'shift_types.shift_name AS shift_name','shift_types.id AS shift_id','customerrequestdetails.count AS count','customerrequestdetails.holiday_id AS holiday_id','customerrequestdetails.shift_id AS shift_id','customerrequestdetails.job_title_id', DB::raw('(customerrequestdetails.id) AS customerrequestdetailsID'))
                ->where('customerrequestdetails.customerrequest_id', $recordID)
                ->whereIn('customerrequestdetails.status', [1, 2])
                ->get(); 


                    $specialholidays = DB::table('holiday_types')->where('id', 8)->get();


                    $titles = DB::table('job_titles')->where('occupation_group_id', 100)->get();
                    

                $htmlTable = '';

                foreach ($titles as $title) {
                $htmlTable .= '<tr>';
                $htmlTable .= '<th id="' . $title->id . '">' . $title->title . '</th>';

                foreach ($specialholidays as $holiday) {
                $dayInputValue = '';
                $nightInputValue = '';

                foreach ($datadetails as $rowlist) {
                    if ($rowlist->title_id == $title->id && $rowlist->holiday_id == $holiday->id) {
                        if ($rowlist->shift_id == 2) {
                            $dayInputValue = $rowlist->count;
                        } elseif ($rowlist->shift_id == 3) {
                            $nightInputValue = $rowlist->count;
                        }
                    }
                }

                $htmlTable .= '<td class="text-center"><input type="number" class="text-center speacial_holiday-input3" speacial_jobtitle_id3="' . $title->id . '" speacial_shift_id3="2" speacial_holiday_id3="' . $holiday->id . '" speacial_data-holiday3="' . $holiday->name . '" speacial_data-time3="day" style="width: 150px; border: none; background-color: transparent; margin-right:-72px;margin-left: -72px" id="' . $title->title . $holiday->name . '_day3" name="' . $title->title . $holiday->name . '_day3" value="' . $dayInputValue . '"readonly></td>';
                $htmlTable .= '<td class="text-center"><input type="number" class="text-center speacial_holiday-input3" speacial_jobtitle_id3="' . $title->id . '" speacial_shift_id3="3" speacial_holiday_id3="' . $holiday->id . '" speacial_data-holiday3="' . $holiday->name . '" speacial_data-time3="night" style="width: 150px; border: none; background-color: transparent; margin-right:-72px;margin-left: -72px" id="' . $title->title . $holiday->name . '_night3" name="' . $title->title . $holiday->name . '_night3" value="' . $nightInputValue . '"readonly></td>';
                }

                $htmlTable .= '</tr>';
                }

                return $htmlTable;

    }


    public function specialcustomerrequestedit(Request $request){
        

            $id = Request('id');
            if (request()->ajax()){
            $data = DB::table('customerrequests')
                        ->leftjoin('customerrequestdetails', 'customerrequestdetails.customerrequest_id', '=', 'customerrequests.id')
                        ->leftjoin('customers', 'customerrequests.customer_id', '=', 'customers.id')
                        ->leftjoin('subcustomers', 'customerrequests.subcustomer_id', '=', 'subcustomers.customer_id')
                        ->leftjoin('customerbranches', 'customerrequests.customerbranch_id', '=', 'customerbranches.id')
                        ->leftjoin('job_titles', 'customerrequestdetails.job_title_id', '=', 'job_titles.id')
                        ->select('customerrequests.*', 'customers.name', 'customerbranches.branch_name', 'customerrequestdetails.job_title_id', 'customerrequestdetails.count','subcustomers.sub_name')
                        ->where('customerrequests.id', $id)
                        ->get(); 

                        $requestlist = $this->specialreqestcountlist($id); 
                    
                        $responseData = array(
                            'mainData' => $data[0],
                            'requestdata' => $requestlist,
                        );

            return response() ->json(['result'=>  $responseData]);
        }
    }

    private function specialreqestcountlist($id){

            $recordID =$id ;
            $datadetails = DB::table('customerrequests')
            ->leftjoin('customerrequestdetails', 'customerrequestdetails.customerrequest_id', '=', 'customerrequests.id')
            ->leftjoin('job_titles', 'customerrequestdetails.job_title_id', '=', 'job_titles.id')
            ->leftjoin('holiday_types', 'customerrequestdetails.holiday_id', '=', 'holiday_types.id')
            ->leftjoin('shift_types', 'customerrequestdetails.shift_id', '=', 'shift_types.id')
            ->select('customerrequests.*', 'job_titles.title AS title','job_titles.id AS title_id', 'holiday_types.name', 'shift_types.shift_name AS shift_name','shift_types.id AS shift_id','customerrequestdetails.count AS count','customerrequestdetails.holiday_id AS holiday_id','customerrequestdetails.shift_id AS shift_id','customerrequestdetails.job_title_id', DB::raw('(customerrequestdetails.id) AS customerrequestdetailsID'))
            ->where('customerrequestdetails.customerrequest_id', $recordID)
            ->whereIn('customerrequestdetails.status', [1, 2])
            ->get(); 
            

            $specialholidays = DB::table('holiday_types')->where('id', 8)->get();

            $titles = DB::table('job_titles')->where('occupation_group_id', 100)->get();

        $htmlTable = '';

        foreach ($titles as $title) {
        $htmlTable .= '<tr>';
        $htmlTable .= '<th id="' . $title->id . '">' . $title->title . '</th>';

        foreach ($specialholidays as $holiday) {
            $dayInputValue = '';
            $nightInputValue = '';

            foreach ($datadetails as $rowlist) {
                if ($rowlist->title_id == $title->id && $rowlist->holiday_id == $holiday->id) {
                    if ($rowlist->shift_id == 2) {
                        $dayInputValue = $rowlist->count;
                    } elseif ($rowlist->shift_id == 3) {
                        $nightInputValue = $rowlist->count;
                    }
                }
            }

            $htmlTable .= '<td class="text-center"><input type="number" class="text-center speacial_holiday-input2" onkeyup="speacial_calculateTotal2()" speacial_jobtitle_id2="' . $title->id . '" speacial_shift_id2="2" speacial_holiday_id2="' . $holiday->id . '" speacial_data-holiday2="' . $holiday->name . '" speacial_data-time2="day" style="width: 150px; border: none; background-color: transparent; margin-right:-72px;margin-left: -72px" id="' . $title->title . $holiday->name . '_day2" name="' . $title->title . $holiday->name . '_day2" value="' . $dayInputValue . '"></td>';
            $htmlTable .= '<td class="text-center"><input type="number" class="text-center speacial_holiday-input2" onkeyup="speacial_calculateTotal2()" speacial_jobtitle_id2="' . $title->id . '" speacial_shift_id2="3" speacial_holiday_id2="' . $holiday->id . '" speacial_data-holiday2="' . $holiday->name . '" speacial_data-time2="night" style="width: 150px; border: none; background-color: transparent; margin-right:-72px;margin-left: -72px" id="' . $title->title . $holiday->name . '_night2" name="' . $title->title . $holiday->name . '_night2" value="' . $nightInputValue . '"></td>';
        }

        $htmlTable .= '</tr>';
        }

        return $htmlTable;

    }

public function specialupdate(Request $request){
   
   
        $current_date_time = Carbon::now()->toDateTimeString();

    $this->validate($request, [
        'customer' => 'required',
        'area' => 'required',
        'fromdate' => 'required',
        'todate' => 'required',
        'DetailsArrays' => 'required',
    ]);

    $hidden_id = $request->input('hidden_id');

    $customerrequest = Customerrequest::where('id', $hidden_id)->first();
    $customerrequest->customer_id = $request->input('customer');
    $customerrequest->subcustomer_id = $request->input('subcustomer');
    $customerrequest->customerbranch_id = $request->input('area');
    $customerrequest->fromdate = $request->input('fromdate');
    $customerrequest->todate = $request->input('todate');
    // $customerrequest->holiday_id = $request->input('holiday');
    $customerrequest->subregion_id = $request->input('subregion_id');
    // $customerrequest->shift_id = $request->input('shift');
    $customerrequest->allocationstatus = '0';
    $customerrequest->approve_status = '0';
    $customerrequest->approve_01 = '0';
    $customerrequest->approve_02 = '0';
    $customerrequest->approve_03 = '0';
    $customerrequest->update_by = Auth::id();
    $customerrequest->save();

    DB::table('customerrequestdetails')
    ->where('customerrequest_id', $hidden_id)
    ->delete();

    $DetailsArrays = $request->input('DetailsArrays');

    foreach ($DetailsArrays as $title => $dataArray) {
        foreach ($dataArray as $dataObject) {
            $jobtitle = $dataObject['jobtitle'];
            $shift = $dataObject['shift'];
            $holiday = $dataObject['holiday'];
            $value = $dataObject['value'];
            
        $customerrequestdetail = new Customerrequestdetail();
        $customerrequestdetail->customerrequest_id = $hidden_id;
        $customerrequestdetail->job_title_id = $jobtitle;
        $customerrequestdetail->count = $value;
        $customerrequestdetail->shift_id = $shift;
        $customerrequestdetail->holiday_id = $holiday;
        $customerrequestdetail->status = '1';
        $customerrequestdetail->create_by = Auth::id();
        $customerrequestdetail->update_by = '0';
        $customerrequestdetail->save();
        }
    }

    return response()->json(['status' => 1, 'message' => 'Special Customer Request is Successfully Updated']);

}

    // data get & filtering part
    public function getSubCustomers($customerId)
{
    $subCustomers = DB::table('subcustomers')->select('subcustomers.*')->where('customer_id', '=', $customerId)->get();

    return response()->json($subCustomers);
}

public function getbranch($customerId)
{
    $branch = DB::table('customerbranches')->select('customerbranches.*')->where('customer_id', '=', $customerId)->get();

    return response()->json($branch);
}

public function getbranchsubcustomerfilter($subcustomerId,$customerId)
{
    $branch = DB::table('customerbranches')->select('customerbranches.*')
    ->where('subcustomer_id', '=', $subcustomerId)
    ->where('customer_id', '=', $customerId)
    ->get();

    return response()->json($branch);
}

public function getSubregionId($areaId)
{
    $subregionId = DB::table('customerbranches')
        ->where('id', '=', $areaId)
        ->value('subregion_id');

    return response()->json(['subregion_id' => $subregionId]);
}

public function getsubcustomerbranchfilter($areaId)
{
    $subcustomer_id = DB::table('customerbranches')
        ->where('id', '=', $areaId)
        ->value('subcustomer_id');

    return response()->json(['subcustomer_id' => $subcustomer_id]);
}

public function getsearchempinfo(Request $request) {
    $searchTerm = $request->input('search');

    $matchingData = DB::table('employees')
    ->where(function ($query) use ($searchTerm) {
        $query->where('emp_national_id', 'like', '%' . $searchTerm . '%')
            ->orWhere('service_no', 'like', '%' . $searchTerm . '%')
            ->orWhere('emp_name_with_initial', 'like', '%' . $searchTerm . '%');
    })
    ->limit(1)
    ->get();

    if ($matchingData->count() > 0) {
        return response()->json($matchingData);
    } else {
        $first5Items = DB::table('employees')
        ->limit(5)->get();
        return response()->json($first5Items);
    }
}



public function customerrequestdocument(Request $request){
    $id = $request->input('id');

    $headerdata = DB::table('customerrequests')
    ->leftjoin('customerrequestdetails', 'customerrequestdetails.customerrequest_id', '=', 'customerrequests.id')
    ->leftjoin('customers', 'customerrequests.customer_id', '=', 'customers.id')
    ->leftjoin('subcustomers', 'customerrequests.subcustomer_id', '=', 'subcustomers.customer_id')
    ->leftjoin('customerbranches', 'customerrequests.customerbranch_id', '=', 'customerbranches.id')
    ->leftjoin('job_titles', 'customerrequestdetails.job_title_id', '=', 'job_titles.id')
    ->select('customerrequests.id AS requestid','customerrequests.fromdate AS fromdate','customerrequests.todate AS todate', 'customers.name AS clientname', 'customerbranches.branch_name AS branchname')
    // ->where('customerrequests.id',$id)
    ->groupBy('customerrequests.id')
    ->get(); 


    
    $table='';


    foreach ($headerdata as $datalist) {
        $requestid='';
        $fromdate='none';
        $todate='none';
        $clientname='';
        $branchname='';
        $tbldocument='';
        $count = 1;
        
        $fromdate = $datalist->fromdate;
        $todate = $datalist->todate;
        $clientname = $datalist->clientname;
        $branchname = $datalist->branchname;
        $requestid = $datalist->requestid;

        $datadetails = DB::table('customerrequests')
        ->leftjoin('customerrequestdetails', 'customerrequestdetails.customerrequest_id', '=', 'customerrequests.id')
        ->leftjoin('job_titles', 'customerrequestdetails.job_title_id', '=', 'job_titles.id')
        ->leftjoin('holiday_types', 'customerrequestdetails.holiday_id', '=', 'holiday_types.id')
        ->leftjoin('shift_types', 'customerrequestdetails.shift_id', '=', 'shift_types.id')
        ->select('customerrequests.*', 'job_titles.title AS title', 'holiday_types.name', 'shift_types.shift_name','customerrequestdetails.count AS count','customerrequestdetails.holiday_id AS holiday_id','customerrequestdetails.shift_id AS shift_id','customerrequestdetails.job_title_id', DB::raw('(customerrequestdetails.id) AS customerrequestdetailsID'))
        ->where('customerrequestdetails.customerrequest_id',$requestid)
        ->whereIn('customerrequestdetails.status', [1, 2])
        ->groupBy('customerrequestdetails.id')
        ->groupBy('customerrequestdetails.customerrequest_id')
        ->get(); 
        
        foreach ($datadetails as $rowlist) {
            $weekday_day='';
            $weekday_night='';
            $saturday_day='';
            $saturday_night='';
            $sunday_day='';
            $sunday_night='';
            $holiday_day='';
            $holiday_night='';
            $specialday_day='';
            $specialday_night='';
            $specialassesmentday_day='';
            $specialassesmentday_night='';
    
            // normalweekdays
            if($rowlist->holiday_id==3){
                if($rowlist->shift_id==2){
                    $weekday_day=$rowlist->count;
                }
                else if($rowlist->shift_id==3){
                    $weekday_night=$rowlist->count;
                }
            }
            // saturday
            if($rowlist->holiday_id==4){
                if($rowlist->shift_id==2){
                    $saturday_day=$rowlist->count;
                }
                else if($rowlist->shift_id==3){
                    $saturday_night=$rowlist->count;
                }
            }
            // sunday
            if($rowlist->holiday_id==5){
                if($rowlist->shift_id==2){
                    $sunday_day=$rowlist->count;
                }
                else if($rowlist->shift_id==3){
                    $sunday_night=$rowlist->count;
                }
            }
            // holiday
            if($rowlist->holiday_id==1){
                if($rowlist->shift_id==2){
                    $holiday_day=$rowlist->count;
                }
                else if($rowlist->shift_id==3){
                    $holiday_night=$rowlist->count;
                }
            }
            // special holiday
            if($rowlist->holiday_id==2){
                if($rowlist->shift_id==2){
                    $specialday_day=$rowlist->count;
                }
                else if($rowlist->shift_id==3){
                    $specialday_night=$rowlist->count;
                }
            }
            // special assement day
            if($rowlist->holiday_id==6){
                if($rowlist->shift_id==2){
                    $specialassesmentday_day=$rowlist->count;
                }
                else if($rowlist->shift_id==3){
                    $specialassesmentday_night=$rowlist->count;
                }
            }
          
            $tbldocument.='
            <tr>
                <td style="font-size:9px; border:1px solid black; text-align:center;" class="text-center">'. $count.'</td>
                <td colspan="3" style="font-size:9px; border:1px solid black; text-align:center;" class="text-center">'.$clientname.'</td>
                <td colspan="4" style="font-size:9px; border:1px solid black; text-align:center;" class="text-center">'.$branchname.'</td>
                <td colspan="2" style="font-size:9px; border:1px solid black; text-align:center;" class="text-center">'.$rowlist->title.'</td>
                <td style="font-size:9px; border:1px solid black; text-align:center;" class="text-center">'.$weekday_day.'</td>
                <td style="font-size:9px; border:1px solid black; text-align:center;" class="text-center">'.$weekday_night.'</td>
                <td style="font-size:9px; border:1px solid black; text-align:center;" class="text-center">'.$saturday_day.'</td>
                <td style="font-size:9px; border:1px solid black; text-align:center;" class="text-center">'.$saturday_night.'</td>
                <td style="font-size:9px; border:1px solid black; text-align:center;" class="text-center">'.$sunday_day.'</td>
                <td style="font-size:9px; border:1px solid black; text-align:center;" class="text-center">'.$sunday_night.'</td>
                <td style="font-size:9px; border:1px solid black; text-align:center;" class="text-center">'.$holiday_day.'</td>
                <td style="font-size:9px; border:1px solid black; text-align:center;" class="text-center">'.$holiday_night.'</td>
                <td style="font-size:9px; border:1px solid black; text-align:center;" class="text-center">'.$specialday_day.'</td>
                <td style="font-size:9px; border:1px solid black; text-align:center;" class="text-center">'.$specialday_night.'</td>
                <td style="font-size:9px; border:1px solid black; text-align:center;" class="text-center">'.$specialassesmentday_day.'</td>
                <td style="font-size:9px; border:1px solid black; text-align:center;" class="text-center">'.$specialassesmentday_night.'</td>
            </tr>
            ';
            $count++;
        }

        $table.='
        <tr><td></td></tr>
        <table class="tg" style="table-layout: fixed; width: 100%" cellspacing="0" cellpadding="0">
                        <thead style="margin: 50px;">
                        <tr style="text-align: center; font-size:7px; padding-top: 5px; padding-right: 30px" colspan="2">
                        <td colspan="22"><h3 class="font-weight-light">Fom:'.$fromdate.'  To:'.$todate.'</h3></td>
                    </tr> 
                        <tr style="text-align:center; font-weight:bold; font-size:5px;">
                        <th rowspan="2"style="text-align: center; font-size:10px;border: 1px solid black;border-collapse: collapse;">#</th>
                        <th rowspan="2" colspan="3"style="text-align: center; font-size:10px;border: 1px solid black; border-collapse: collapse;">Client Name</th>
                        <th rowspan="2" colspan="4"style="text-align: center; font-size:10px;border: 1px solid black; border-collapse: collapse;">Branch Name</th>
                        <th rowspan="2" colspan="2"style="text-align: center; font-size:10px;border: 1px solid black; border-collapse: collapse;">Rank </th>
                        <th colspan="2"style="text-align: center; font-size:10px;border: 1px solid black; border-collapse: collapse;">Normal Week Days</th>
                        <th colspan="2"style="text-align: center; font-size:10px;border: 1px solid black; border-collapse: collapse;">Saturdays</th>
                        <th colspan="2"style="text-align: center; font-size:10px;border: 1px solid black; border-collapse: collapse;">Sundays</th>
                        <th colspan="2"style="text-align: center; font-size:10px;border: 1px solid black; border-collapse: collapse;">Holidays</th>
                        <th colspan="2"style="text-align: center; font-size:10px;border: 1px solid black; border-collapse: collapse;">Special Days</th>
                        <th colspan="2"style="text-align: center; font-size:10px;border: 1px solid black; border-collapse: collapse;">Special Assignment Days *</th>
                    </tr>
                    <tr style="text-align:center; font-weight:bold; font-size:5px;">
                        <th style="text-align: center; font-size:10px;border: 1px solid black; border-collapse: collapse;">D</th>
                        <th style="text-align: center; font-size:10px;border: 1px solid black; border-collapse: collapse;">N</th>
                        <th style="text-align: center; font-size:10px;border: 1px solid black; border-collapse: collapse;">D</th>
                        <th style="text-align: center; font-size:10px;border: 1px solid black; border-collapse: collapse;">N</th>
                        <th style="text-align: center; font-size:10px;border: 1px solid black; border-collapse: collapse;">D</th>
                        <th style="text-align: center; font-size:10px;border: 1px solid black; border-collapse: collapse;">N</th>
                        <th style="text-align: center; font-size:10px;border: 1px solid black; border-collapse: collapse;">D</th>
                        <th style="text-align: center; font-size:10px;border: 1px solid black; border-collapse: collapse;">N</th>
                        <th style="text-align: center; font-size:10px;border: 1px solid black; border-collapse: collapse;">D</th>
                        <th style="text-align: center; font-size:10px;border: 1px solid black; border-collapse: collapse;">N</th>
                        <th style="text-align: center; font-size:10px;border: 1px solid black; border-collapse: collapse;">D</th>
                        <th style="text-align: center; font-size:10px;border: 1px solid black; border-collapse: collapse;">N</th>
                    </tr>
                            </thead>
                            <br>
                            <tbody>
                                <tr>
                                    <td></td>
                                    <td></td>
                                    <td></td>
                                    <td style="text-align: right;text-align:right;" class="text-right"></td>
                                </tr>
                                '.$tbldocument.'
        ';

        $table .= '
        </tbody>
        </table>
        ';   
    }
    $html='';

    $html ='
    <!doctype html>
    <html lang="en">
    <head>
        <!-- Required meta tags -->
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    
    
        <title>Authorized Cadre</title>
        <style media="print">
            * {
                font-family: "Fira Mono", monospace;
            }

            table,
            tr,
            th,
            td {
                font-family: "Fira Mono", monospace;
            }

            img {
                width: 200px;
                height: 100px;
            }

            @page {
                size: 210mm 297mm;
                /* Set the print size width to 80mm and height to 100mm */
            }

            body {
                width: 210mm;
                /* Set the body width to 80mm */
            }

            #DivIdToPrint {
                border: 1px solid black;
                
                width: 100%;
                /* Set the div width to 100% */
            }
        </style>
        <style>
            * {
                font-family: "Fira Mono", monospace;
            }

            table,
            tr,
            th,
            td {
                font-family: "Fira Mono", monospace;
            }

            img {
                width: 100px;
                height: 100px;
            }

            #DivIdToPrint {
                width: 100%;
                /* Set the div width to 100% */
            }
        </style>
        <style>
            * {
                font-family: "Cutive Mono", monospace;
            }

            table,
            tr,
            th,
            td {
                font-family: "Cutive Mono", monospace;
            }

            img {
                width: 100px;
                height: 100px;
            }
        </style>

        
    </head>
    <body>
        <div id="DivIdToPrint">
            <table style="width:100%;" cellspacing="0" cellpadding="0">
                <tr >
                    <td style="padding-left: 35%; font-size:6px;" colspan="2">
                        <h6 class="font-weight-light" style="margin-top:0;margin-bottom:0;">
                            
                        </h6>
                    </td>
                </tr>
                <tr>
                    <td style="text-align: center; font-size:7px; padding-top: 5px; padding-right: 10px" colspan="2">
                    <h2 class="font-weight-light">Gajashakthi Security Service (PVT) LTD</h2>
                    <h1 class="font-weight-light">Authorized Cadre</h1>
                </tr>        
                <tr>
                    <td style="text-align: center; margin-bottom:50px" colspan="2">
                    '.$table.'  
                    </td>
                </tr>
                <tr>
                    <td style=font-size: 12px; padding-top: 5px; padding-right: 10px" colspan="2">
                    </td>
                </tr>
                <tr>
                    <td style=font-size: 12px; padding-top: 5px; padding-right: 10px" colspan="2"></td>
                </tr>
            </table>
        </div>
        <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.2.1/jquery.min.js"></script>
    </body>
    </html>';

    // $pdf = PDF::loadHTML($html)->setPaper('legal', 'portrait');
    // return $pdf->download('AuthorizedCadre.pdf');

    // $pdf = new Dompdf();
    // $pdf->loadHTML($html);
    // $pdf->setPaper('legal', 'landscape');
    // $pdf->render();
    // $pdf->stream("AuthorizedCadre.pdf");


    $pdf = PDF::loadHTML($html)->setPaper('legal', 'portrait');
    $pdfContent = $pdf->output();

    $pdfBase64 = base64_encode($pdfContent);

    $responseData = [
        'pdf' => $pdfBase64,
        'message' => 'PDF generated successfully',
    ];
    
    // Return the JSON response
    return response()->json($responseData);
}

public function getnewbusinessdetails(Request $request){
      
        $recordID = Request('id');

        $datadetails = DB::table('newbusinessproposals')
        ->leftjoin('newbusinessproposaldetails', 'newbusinessproposaldetails.newbusinessproposals_id', '=', 'newbusinessproposals.id')
        ->leftjoin('job_titles', 'newbusinessproposaldetails.job_title_id', '=', 'job_titles.id')
        ->leftjoin('holiday_types', 'newbusinessproposaldetails.holiday_id', '=', 'holiday_types.id')
        ->leftjoin('shift_types', 'newbusinessproposaldetails.shift_id', '=', 'shift_types.id')
        ->select('newbusinessproposals.*', 'job_titles.title AS title','job_titles.id AS title_id', 'holiday_types.name', 'shift_types.shift_name AS shift_name','shift_types.id AS shift_id','newbusinessproposaldetails.count AS count','newbusinessproposaldetails.holiday_id AS holiday_id','newbusinessproposaldetails.shift_id AS shift_id','newbusinessproposaldetails.job_title_id', DB::raw('(newbusinessproposaldetails.id) AS newbusinessproposaldetailsID'))
        ->where('newbusinessproposaldetails.newbusinessproposals_id', $recordID)
        ->whereIn('newbusinessproposaldetails.status', [1, 2])
        ->get(); 
    

        foreach ($datadetails as $datadetail) {
        $vatprecentage=$datadetail->vat_precentage;
        $ssclprecentage=$datadetail->sscl_precentage;
        $clientname=$datadetail->client_name;
        $address=$datadetail->client_address;
        $fromdate=$datadetail->fromdate;
        $todate=$datadetail->todate;
        $holidaycount=$datadetail->holidays;
        $specialholidays=$datadetail->special_holidays;
        }

        $titles = DB::table('job_titles')->where('occupation_group_id', 100)->get();
            $holidays = DB::table('holiday_types')->whereBetween('id', [4, 9])->get();

    $rates = DB::table('newbusinessproposal_ratedetails')
    ->select('newbusinessproposal_ratedetails.*')
    ->where('newbusinessproposal_ratedetails.newbusinessproposals_id', $recordID)
    ->get();

    $htmlTable = '';

    foreach ($titles as $title) {
    $htmlTable .= '<tr>';
    $htmlTable .= '<th id="' . $title->id . '">' . $title->title . '</th>';
    foreach ($rates as $rate) {
        if($rate->job_title_id==$title->id){
            if($rate->rate_type=='shiftrate'){
            $htmlTable .= '<td class="text-center"><input type="number" class="text-center rate-input" rate_type="shiftrate" jobtitle_id="' . $title->id . '" style="width: 70px;border: none; background-color: transparent" id="' . $title->id .'_shiftrate" name="' . $title->id .'_shiftrate" value="'.$rate->value.'" readonly></td>';
        }
        else if($rate->rate_type=='salaryrate'){
            $htmlTable .= '<td class="text-center"><input type="number" class="text-center rate-input salaryrate-input"  rate_type="salaryrate" jobtitle_id="' . $title->id . '" style="width: 70px;border: none; background-color: transparent" id="' . $title->id . '_salaryrate" name="' . $title->id. '_salaryrate" value="'.$rate->value.'" readonly></td>';
        }
    }
    }
    $htmlTable .= '<td class="text-center"><input type="number" class="text-center rate-input otrate-input"  rate_type="otrate" jobtitle_id="' . $title->id . '" style="width: 70px;border: none; background-color: transparent" id="' . $title->id . '_otrate" name="' . $title->id. '_otrate" value="" onkeyup="calculateTotal();"></td>';
    foreach ($holidays as $holiday) {
        $dayInputValue = '';
        $nightInputValue = '';

        foreach ($datadetails as $rowlist) {
            if ($rowlist->title_id == $title->id && $rowlist->holiday_id == $holiday->id) {
                if ($rowlist->shift_id == 2) {
                    $dayInputValue = $rowlist->count;
                } elseif ($rowlist->shift_id == 3) {
                    $nightInputValue = $rowlist->count;
                }
            }
        }

        $htmlTable .= '<td class="text-center"><input type="number" class="text-center holiday-input" jobtitle_id="' . $title->id . '" shift_id="2" holiday_id="' . $holiday->id . '" data-holiday="' . $holiday->name . '" data-time="day" style="width: 55px; border: none; background-color: transparent" id="' . $title->title . $holiday->name . '_day" name="' . $title->title . $holiday->name . '_day" value="' . $dayInputValue . '" readonly></td>';
        $htmlTable .= '<td class="text-center"><input type="number" class="text-center holiday-input" jobtitle_id="' . $title->id . '" shift_id="3" holiday_id="' . $holiday->id . '" data-holiday="' . $holiday->name . '" data-time="night" style="width: 55px; border: none; background-color: transparent" id="' . $title->title . $holiday->name . '_night" name="' . $title->title . $holiday->name . '_night" value="' . $nightInputValue . '" readonly></td>';
    }


    $htmlTable .= '</tr>';
    }
    return response() ->json(['result'=> $htmlTable,'vat_precentage'=>$vatprecentage,'sscl_precentage'=>$ssclprecentage,'clientname'=>$clientname,'address'=>$address,'fromdate'=>$fromdate,'todate'=>$todate,'holidays'=>$holidaycount,'specialholidays'=>$specialholidays]);


  
}
}