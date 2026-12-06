<?php

namespace App\Http\Controllers\Security_Module\Newproposal;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Security_module\Newbusinessproposal;
use App\Security_module\Quotation;
use App\Security_module\Quotation_ratedetail;
use App\Security_module\Quotation_summarydetails;
use App\Security_module\Quotationdetail;
use Auth;
use Carbon\Carbon;
use Datatables;
use DB;
use PDF;

class QuotationController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }
    public function index()
    {
       
        
        $employees = DB::table('employees')->select('employees.*')->get();

        $shifttypes = DB::table('shift_types')->select('shift_types.*')->get();
        $subcustomer = DB::table('subcustomers')->select('subcustomers.*')->get();

        $titles = DB::table('job_titles')
        ->select('job_titles.*')
        ->whereIn('job_titles.id', [3,7,9,23,26, 27, 28, 29, 30, 31])
        ->get();

        $holidays = DB::table('holiday_types')
        ->select('holiday_types.*')
        ->where('id', '!=', 6)
        ->get();

         $specialholidays = DB::table('holiday_types')
         ->select('holiday_types.*')
         ->where('holiday_types.id', 6)
         ->get();

         $newbusinessproposals = DB::table('newbusinessproposals')
         ->select('newbusinessproposals.*')
         ->whereIn('newbusinessproposals.status', [1, 2])
         ->where('newbusinessproposals.approve_status', 1)
         ->where('newbusinessproposals.quotation_issue_status', 0)
         ->get();

        return view('Security.Quotation.quotation',compact('employees','newbusinessproposals','titles', 'holidays', 'shifttypes','subcustomer','specialholidays','approvel01permission','approvel02permission','approvel03permission','listpermission','editpermission','deletepermission','statuspermission','userPermissions'));
    }
    
    public function insert(Request $request){
       

        $quotation = new Quotation();
        $quotation->newbusiness_id = $request->input('newbusiness');
        $quotation->document_no = $request->input('documentno');
        $quotation->date = $request->input('date'); 
        $quotation->client_name = $request->input('clientname');
        $quotation->client_address = $request->input('address');
        $quotation->fromdate = $request->input('fromdate');
        $quotation->todate = $request->input('todate');
        $quotation->holidays = $request->input('holidays');
        $quotation->special_holidays = $request->input('specialholidays');
        $quotation->sscl_precentage = $request->input('sscl_precentage');
        $quotation->vat_precentage = $request->input('vat_precentage');
        $quotation->status = '1';
        $quotation->approve_status = '0';
        $quotation->approve_01 = '0';
        $quotation->approve_02 = '0';
        $quotation->approve_03 = '0';
        $quotation->create_by = Auth::id();
        $quotation->update_by = '0';
        $quotation->save();

        $requestID = $quotation->id;

        $DetailsArrays = $request->input('DetailsArrays');

        foreach ($DetailsArrays as $title => $dataArray) {
            foreach ($dataArray as $dataObject) {
                $jobtitle = $dataObject['jobtitle'];
                $shift = $dataObject['shift'];
                $holiday = $dataObject['holiday'];
                $value = $dataObject['value'];
                
                $quotationdetail = new Quotationdetail();
                $quotationdetail->quotation_id = $requestID;
                $quotationdetail->job_title_id = $jobtitle;
                $quotationdetail->count = $value;
                $quotationdetail->shift_id = $shift;
                $quotationdetail->holiday_id = $holiday;
                $quotationdetail->status = '1';
                $quotationdetail->create_by = Auth::id();
                $quotationdetail->update_by = '0';
                $quotationdetail->save();
                }
        }
        $RateArrays = $request->input('RateArrays');
        foreach ($RateArrays as $dataArray) {
            foreach ($dataArray as $dataObject) {
                $jobtitle = $dataObject['jobtitle'];
                $rateType = $dataObject['rateType'];
                $value = $dataObject['value'];

                $quotation_ratedetail = new Quotation_ratedetail();
                $quotation_ratedetail->quotation_id = $requestID;
                $quotation_ratedetail->job_title_id = $jobtitle;
                $quotation_ratedetail->rate_type = $rateType;
                $quotation_ratedetail->value = $value;
                $quotation_ratedetail->status = '1';
                $quotation_ratedetail->create_by = Auth::id();
                $quotation_ratedetail->update_by = '0';
                $quotation_ratedetail->save();
            }
        }

        $quotation_summarydetails = new Quotation_summarydetails();
        $quotation_summarydetails->period_month_count = $request->input('monthrange');
        $quotation_summarydetails->monthly_price = $request->input('monthlyprice');
        $quotation_summarydetails->yearly_price = $request->input('yearlyprice'); 
        $quotation_summarydetails->period_price = $request->input('periodprice'); 
        $quotation_summarydetails->monthly_sscl_amount = $request->input('monthlysscl');
        $quotation_summarydetails->yearly_sscl_amount = $request->input('yearlysscl');
        $quotation_summarydetails->period_sscl_amount = $request->input('periodsscl');
        $quotation_summarydetails->monthly_vat_amount = $request->input('monthlyvat');
        $quotation_summarydetails->yearly_vat_amount = $request->input('yearlyvat');
        $quotation_summarydetails->period_vat_amount = $request->input('periodvat');
        $quotation_summarydetails->monthly_final_price = $request->input('monthlyfinalprice');
        $quotation_summarydetails->yearly_final_price = $request->input('yearlyfinalprice');
        $quotation_summarydetails->period_final_price = $request->input('periodfinalprice'); 
        $quotation_summarydetails->quotation_id = $requestID;
        $quotation_summarydetails->status = '1';
        $quotation_summarydetails->create_by = Auth::id();
        $quotation_summarydetails->update_by = '0';
        $quotation_summarydetails->save();

        $newbusiness_id = $request->input('newbusiness');
        $form_data1 = array(
            'quotation_issue_status' =>  '1',
        );
        Newbusinessproposal::findOrFail($newbusiness_id)
        ->update($form_data1);
      
        return response()->json(['status' => 1, 'message' => 'Quotation is successfully Inserted']);

    }

    public function requestlist()
    {
        $types = DB::table('newbusinessproposals')
            ->join('employees', 'newbusinessproposals.employee_id', '=', 'employees.id')
            ->select('newbusinessproposals.*','employees.emp_first_name AS emp_first_name')
            ->whereIn('newbusinessproposals.status', [1, 2])
            ->get();

            return Datatables::of($types)
            ->addIndexColumn()
            ->addColumn('action', function ($row) {
                $btn = '';
                $user = Auth::user();

                       
                            if($row->approve_01 == 0){
                                $btn .= ' <button name="appL1" id="'.$row->id.'" class="appL1 btn btn-outline-danger btn-sm" type="submit"><i class="fas fa-level-up-alt"></i></button>';
                            }
                      
                       
                            if($row->approve_01 == 1 && $row->approve_02 == 0){
                                $btn .= ' <button name="appL2" id="'.$row->id.'" class="appL2 btn btn-outline-warning btn-sm" type="submit"><i class="fas fa-level-up-alt"></i></button>';
                            }
                       
                            if($row->approve_02 == 1 && $row->approve_03 == 0 ){
                                $btn .= ' <button name="appL3" id="'.$row->id.'" class="appL3 btn btn-outline-info btn-sm" type="submit"><i class="fas fa-level-up-alt"></i></button>';
                            }
                       
                            if($row->approve_status == 0){
                            $btn .= ' <button name="edit" id="'.$row->id.'" class="edit btn btn-outline-primary btn-sm" type="submit"><i class="fas fa-pencil-alt"></i></button>';
                        }
                   
                        $btn .= ' <button name="view" id="'.$row->id.'" class="view btn btn-outline-secondary btn-sm" type="submit"><i class="fas fa-eye"></i></button>';
                    
                            if($row->status == 1){
                                $btn .= ' <a href="'.route('newbusinessproposalstatus', ['id' => $row->id, 'stasus' => 2]) .'" onclick="return deactive_confirm()" target="_self" class="btn btn-outline-success btn-sm mr-1 "><i class="fas fa-check"></i></a>';
                            }else{
                                $btn .= '&nbsp;<a href="'.route('newbusinessproposalstatus', ['id' => $row->id, 'stasus' => 1]) .'" onclick="return active_confirm()" target="_self" class="btn btn-outline-warning btn-sm mr-1 "><i class="fas fa-times"></i></a>';
                            }
                       
                            $btn .= ' <button name="delete" id="'.$row->id.'" class="delete btn btn-outline-danger btn-sm"><i class="far fa-trash-alt"></i></button>';
                        
              
                return $btn;
            })
           
            ->rawColumns(['action'])
            ->make(true);
    }

    public function edit(Request $request){

        $id = Request('id');
        if (request()->ajax()){
            $data = DB::table('quotations')
            ->select('quotations.*')
            ->where('quotations.id', $id)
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

        $datadetails = DB::table('quotations')
        ->leftjoin('quotationdetails', 'quotationdetails.quotation_id', '=', 'quotations.id')
        ->leftjoin('job_titles', 'quotationdetails.job_title_id', '=', 'job_titles.id')
        ->leftjoin('holiday_types', 'quotationdetails.holiday_id', '=', 'holiday_types.id')
        ->leftjoin('shift_types', 'quotationdetails.shift_id', '=', 'shift_types.id')
        ->select('quotations.*', 'job_titles.title AS title','job_titles.id AS title_id', 'holiday_types.name', 'shift_types.shift_name AS shift_name','shift_types.id AS shift_id','quotationdetails.count AS count','quotationdetails.holiday_id AS holiday_id','quotationdetails.shift_id AS shift_id','quotationdetails.job_title_id', DB::raw('(quotationdetails.id) AS quotationdetailsID'))
        ->where('quotationdetails.quotation_id', $recordID)
        ->whereIn('quotationdetails.status', [1, 2])
        ->get(); 
       

       $holidays = DB::table('holiday_types')
    ->select('holiday_types.*')
    ->where('id', '!=', 6)
    ->get();

    $titles = DB::table('job_titles')
    ->select('job_titles.*')
    ->whereIn('job_titles.id', [3,7,9,23,26, 27, 28, 29, 30, 31])
    ->get();

    $rates = DB::table('quotation_ratedetails')
    ->select('quotation_ratedetails.*')
    ->where('quotation_ratedetails.quotation_id', $recordID)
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
        else{
            $htmlTable .= '<td class="text-center"><input type="number" class="text-center rate-input2" onkeyup="calculateTotal2()" rate_type2="salaryrate" jobtitle_id2="' . $title->id . '" style="width: 70px;border: none; background-color: transparent" id="' . $title->id . '_salaryrate2" name="' . $title->id. '_salaryrate2" value="'.$rate->value.'" disabled></td>';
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

        $id =  $request->hidden_id ;
        $form_data = array(
                'document_no' => $request->documentno,
                'employee_id' => $request->employee,
                'date' => $request->date,
                'client_name' => $request->clientname,
                'client_address' => $request->address,
                'fromdate' => $request->fromdate,
                'todate' => $request->todate,
                'holidays' => $request->holidays,
                'special_holidays' => $request->specialholidays,
                'sscl_precentage' => $request->sscl_precentage,
                'vat_precentage' => $request->vat_precentage,
                'approve_status' =>  '0',
                'approve_01' =>  '0',
                'approve_02' =>  '0',
                'approve_03' =>  '0',
                'update_by' => Auth::id(),
                'updated_at' => $current_date_time,
            );

            Quotation::findOrFail($id)
        ->update($form_data);

        $hidden_id = $request->input('hidden_id');

        DB::table('quotationdetails')
        ->where('quotation_id', $hidden_id)
        ->delete();
        DB::table('quotation_ratedetails')
        ->where('quotation_id', $hidden_id)
        ->delete();
        DB::table('quotation_summarydetails')
        ->where('quotation_id', $hidden_id)
        ->delete();

        $DetailsArrays = $request->input('DetailsArrays');

        foreach ($DetailsArrays as $title => $dataArray) {
            foreach ($dataArray as $dataObject) {
                $jobtitle = $dataObject['jobtitle'];
                $shift = $dataObject['shift'];
                $holiday = $dataObject['holiday'];
                $value = $dataObject['value'];
                
                $newbusinessproposaldetail = new Quotationdetail();
                $newbusinessproposaldetail->quotation_id = $hidden_id;
                $newbusinessproposaldetail->job_title_id = $jobtitle;
                $newbusinessproposaldetail->count = $value;
                $newbusinessproposaldetail->shift_id = $shift;
                $newbusinessproposaldetail->holiday_id = $holiday;
                $newbusinessproposaldetail->status = '1';
                $newbusinessproposaldetail->create_by = Auth::id();
                $newbusinessproposaldetail->update_by = '0';
                $newbusinessproposaldetail->save();
                }
        }
        $RateArrays = $request->input('RateArrays');
        foreach ($RateArrays as $dataArray) {
            foreach ($dataArray as $dataObject) {
                $jobtitle = $dataObject['jobtitle'];
                $rateType = $dataObject['rateType'];
                $value = $dataObject['value'];

                $newbusinessproposal_ratedetail = new Quotation_ratedetail();
                $newbusinessproposal_ratedetail->quotation_id = $hidden_id;
                $newbusinessproposal_ratedetail->job_title_id = $jobtitle;
                $newbusinessproposal_ratedetail->rate_type = $rateType;
                $newbusinessproposal_ratedetail->value = $value;
                $newbusinessproposal_ratedetail->status = '1';
                $newbusinessproposal_ratedetail->create_by = Auth::id();
                $newbusinessproposal_ratedetail->update_by = '0';
                $newbusinessproposal_ratedetail->save();
            }
        }

        $quotation_summarydetails = new Quotation_summarydetails();
        $quotation_summarydetails->period_month_count = $request->input('monthrange');
        $quotation_summarydetails->monthly_price = $request->input('monthlyprice');
        $quotation_summarydetails->yearly_price = $request->input('yearlyprice'); 
        $quotation_summarydetails->period_price = $request->input('periodprice'); 
        $quotation_summarydetails->monthly_sscl_amount = $request->input('monthlysscl');
        $quotation_summarydetails->yearly_sscl_amount = $request->input('yearlysscl');
        $quotation_summarydetails->period_sscl_amount = $request->input('periodsscl');
        $quotation_summarydetails->monthly_vat_amount = $request->input('monthlyvat');
        $quotation_summarydetails->yearly_vat_amount = $request->input('yearlyvat');
        $quotation_summarydetails->period_vat_amount = $request->input('periodvat');
        $quotation_summarydetails->monthly_final_price = $request->input('monthlyfinalprice');
        $quotation_summarydetails->yearly_final_price = $request->input('yearlyfinalprice');
        $quotation_summarydetails->period_final_price = $request->input('periodfinalprice'); 
        $quotation_summarydetails->quotation_id = $hidden_id;
        $quotation_summarydetails->status = '1';
        $quotation_summarydetails->create_by = Auth::id();
        $quotation_summarydetails->update_by = '0';
        $quotation_summarydetails->save();
      
        
        return response()->json(['status' => 1, 'message' => 'Quotation is Successfully Updated']);
    }

    public function delete(Request $request){

            
        
            $id = Request('id');
        $current_date_time = Carbon::now()->toDateTimeString();
        $form_data = array(
            'status' =>  '3',
            'update_by' => Auth::id(),
            'updated_at' => $current_date_time,
        );
        Quotation::findOrFail($id)
        ->update($form_data);

         $newbusiness_id = Request('newbusiness_id');
         $form_data1 = array(
            'quotation_issue_status' =>  '0',
            'quotation_approvel_status' =>  '0',
        );
        Newbusinessproposal::findOrFail($newbusiness_id)
        ->update($form_data1);

        return response()->json(['success' => 'Quotation is successfully Deleted']);

    }

    public function approvel_details(Request $request){
        

        $id = Request('id');
        if (request()->ajax()){
        $data = DB::table('quotations')
        ->select('quotations.*')
        ->where('quotations.id', $id)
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

       $datadetails = DB::table('quotations')
       ->leftjoin('quotationdetails', 'quotationdetails.quotation_id', '=', 'quotations.id')
       ->leftjoin('job_titles', 'quotationdetails.job_title_id', '=', 'job_titles.id')
       ->leftjoin('holiday_types', 'quotationdetails.holiday_id', '=', 'holiday_types.id')
       ->leftjoin('shift_types', 'quotationdetails.shift_id', '=', 'shift_types.id')
       ->select('quotations.*', 'job_titles.title AS title','job_titles.id AS title_id', 'holiday_types.name', 'shift_types.shift_name AS shift_name','shift_types.id AS shift_id','quotationdetails.count AS count','quotationdetails.holiday_id AS holiday_id','quotationdetails.shift_id AS shift_id','quotationdetails.job_title_id', DB::raw('(quotationdetails.id) AS quotationdetailsID'))
       ->where('quotationdetails.quotation_id', $recordID)
       ->whereIn('quotationdetails.status', [1, 2])
       ->get(); 
       

       $holidays = DB::table('holiday_types')
    ->select('holiday_types.*')
    ->where('id', '!=', 6)
    ->get();

$titles = DB::table('job_titles')
    ->select('job_titles.*')
    ->whereIn('job_titles.id', [3,7,9,23,26, 27, 28, 29, 30, 31])
    ->get();

$rates = DB::table('quotation_ratedetails')
    ->select('quotation_ratedetails.*')
    ->where('quotation_ratedetails.quotation_id', $recordID)
    ->get();

$htmlTable = '';

foreach ($titles as $title) {
    $htmlTable .= '<tr>';
    $htmlTable .= '<th id="' . $title->id . '">' . $title->title . '</th>';
    foreach ($rates as $rate) {
        if($rate->job_title_id==$title->id){
            if($rate->rate_type=='shiftrate'){
            $htmlTable .= '<td class="text-center"><input type="number" class="text-center app_rate-input"  app_rate_type="shiftrate" app_jobtitle_id="' . $title->id . '" style="width: 70px;border: none; background-color: transparent" id="app_' . $title->id .'_shiftrate" name="app_' . $title->id .'_shiftrate" value="'.$rate->value.'" readonly></td>';
        }
        else{
            $htmlTable .= '<td class="text-center"><input type="number" class="text-center app_rate-input" app_rate_type="salaryrate" app_jobtitle_id="' . $title->id . '" style="width: 70px;border: none; background-color: transparent" id="app_' . $title->id . '_salaryrate" name="app_' . $title->id. '_salaryrate" value="'.$rate->value.'" readonly></td>';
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
        $htmlTable .= '<td class="text-center"><input type="number" class="text-center app_holiday-input" app_jobtitle_id="' . $title->id . '" app_shift_id="2" app_holiday_id="' . $holiday->id . '" app_data-holiday="' . $holiday->name . '" app_data-time="day" style="width: 55px; border: none; background-color: transparent" id="app_' . $title->title . $holiday->name . '_day" name="app_' . $title->title . $holiday->name . '_day" value="' . $dayInputValue . '" readonly></td>';
        $htmlTable .= '<td class="text-center"><input type="number" class="text-center app_holiday-input" app_jobtitle_id="' . $title->id . '" app_shift_id="3" app_holiday_id="' . $holiday->id . '" app_data-holiday="' . $holiday->name . '" app_data-time="night" style="width: 55px; border: none; background-color: transparent" id="app_' . $title->title . $holiday->name . '_night" name="app_' . $title->title . $holiday->name . '_night" value="' . $nightInputValue . '" readonly></td>';
    }


    $htmlTable .= '</tr>';
}

return $htmlTable;


   }

   public function view_details(Request $request){
   

    $id = Request('id');
    if (request()->ajax()){
        $data = DB::table('quotations')
        ->leftJoin('users as user1', 'quotations.approve_01_by', '=', 'user1.id')
        ->leftJoin('users as user2', 'quotations.approve_02_by', '=', 'user2.id')
        ->leftJoin('users as user3', 'quotations.approve_03_by', '=', 'user3.id')
        ->leftJoin('employees as emp2', 'user1.emp_id', '=', 'emp2.id')
        ->leftJoin('employees as emp3', 'user2.emp_id', '=', 'emp3.id')
        ->leftJoin('employees as emp4', 'user3.emp_id', '=', 'emp4.id')
        ->leftJoin('job_titles as job_titles1', 'emp2.emp_job_code', '=', 'job_titles1.id')
        ->leftJoin('job_titles as job_titles2', 'emp3.emp_job_code', '=', 'job_titles2.id')
        ->leftJoin('job_titles as job_titles3', 'emp4.emp_job_code', '=', 'job_titles3.id')
        ->select('quotations.*','emp2.emp_name_with_initial AS first_app_emp','emp3.emp_name_with_initial AS second_app_emp','emp4.emp_name_with_initial AS third_app_emp','job_titles1.title AS approveldesignation1','job_titles2.title AS approveldesignation2','job_titles3.title AS approveldesignation3')
        ->where('quotations.id', $id)
        ->get(); 


   $requestlist = $this->view_reqestcountlist($id); 

                    $responseData = array(
                        'mainData' => $data[0],
                        'requestdata' => $requestlist,
                    );

        return response() ->json(['result'=>  $responseData]);
}
}
private function view_reqestcountlist($id){

    $recordID =$id ;

    $datadetails = DB::table('quotations')
       ->leftjoin('quotationdetails', 'quotationdetails.quotation_id', '=', 'quotations.id')
       ->leftjoin('job_titles', 'quotationdetails.job_title_id', '=', 'job_titles.id')
       ->leftjoin('holiday_types', 'quotationdetails.holiday_id', '=', 'holiday_types.id')
       ->leftjoin('shift_types', 'quotationdetails.shift_id', '=', 'shift_types.id')
       ->select('quotations.*', 'job_titles.title AS title','job_titles.id AS title_id', 'holiday_types.name', 'shift_types.shift_name AS shift_name','shift_types.id AS shift_id','quotationdetails.count AS count','quotationdetails.holiday_id AS holiday_id','quotationdetails.shift_id AS shift_id','quotationdetails.job_title_id', DB::raw('(quotationdetails.id) AS quotationdetailsID'))
       ->where('quotationdetails.quotation_id', $recordID)
       ->whereIn('quotationdetails.status', [1, 2])
       ->get(); 
       
   

   $holidays = DB::table('holiday_types')
->select('holiday_types.*')
->where('id', '!=', 6)
->get();

$titles = DB::table('job_titles')
->select('job_titles.*')
->whereIn('job_titles.id', [3,7,9,23,26, 27, 28, 29, 30, 31])
->get();

$rates = DB::table('quotation_ratedetails')
    ->select('quotation_ratedetails.*')
    ->where('quotation_ratedetails.quotation_id', $recordID)
    ->get();

$htmlTable = '';

foreach ($titles as $title) {
$htmlTable .= '<tr>';
$htmlTable .= '<th id="' . $title->id . '">' . $title->title . '</th>';
foreach ($rates as $rate) {
    if($rate->job_title_id==$title->id){
        if($rate->rate_type=='shiftrate'){
        $htmlTable .= '<td class="text-center"><input type="number" class="text-center view_rate-input"  view_rate_type="shiftrate" view_jobtitle_id="' . $title->id . '" style="width: 70px;border: none; background-color: transparent" id="view_' . $title->id .'_shiftrate" name="view_' . $title->id .'_shiftrate" value="'.$rate->value.'" readonly></td>';
    }
    else{
        $htmlTable .= '<td class="text-center"><input type="number" class="text-center view_rate-input" view_rate_type="salaryrate" view_jobtitle_id="' . $title->id . '" style="width: 70px;border: none; background-color: transparent" id="view_' . $title->id . '_salaryrate" name="view_' . $title->id. '_salaryrate" value="'.$rate->value.'" readonly></td>';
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
    $htmlTable .= '<td class="text-center"><input type="number" class="text-center view_holiday-input" view_jobtitle_id="' . $title->id . '" view_shift_id="2" view_holiday_id="' . $holiday->id . '" view_data-holiday="' . $holiday->name . '" view_data-time="day" style="width: 55px; border: none; background-color: transparent" id="view_' . $title->title . $holiday->name . '_day" name="view_' . $title->title . $holiday->name . '_day" value="' . $dayInputValue . '" readonly></td>';
    $htmlTable .= '<td class="text-center"><input type="number" class="text-center view_holiday-input" view_jobtitle_id="' . $title->id . '" view_shift_id="3" view_holiday_id="' . $holiday->id . '" view_data-holiday="' . $holiday->name . '" view_data-time="night" style="width: 55px; border: none; background-color: transparent" id="view_' . $title->title . $holiday->name . '_night" name="view_' . $title->title . $holiday->name . '_night" value="' . $nightInputValue . '" readonly></td>';
}


$htmlTable .= '</tr>';
}

return $htmlTable;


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
            Quotation::findOrFail($id)
            ->update($form_data);

            return response()->json(['success' => 'Quotation is successfully Approved']);

         }elseif($applevel == 2){
            $form_data = array(
                'approve_02' =>  '1',
                'approve_02_time' => $current_date_time,
                'approve_02_by' => Auth::id(),
            );
            Quotation::findOrFail($id)
           ->update($form_data);

            return response()->json(['success' => 'Quotation is successfully Approved']);

         }else{
            $form_data = array(
                'approve_status' =>  '1',
                'approve_03' =>  '1',
                'approve_03_time' => $current_date_time,
                'approve_03_by' => Auth::id(),
            );
            Quotation::findOrFail($id)
            ->update($form_data);

        $newbusiness_id = Request('newbusiness_id');
         $form_data1 = array(
            'quotation_approvel_status' =>  '1',
        );
        Newbusinessproposal::findOrFail($newbusiness_id)
        ->update($form_data1);

           return response()->json(['success' => 'Quotation is successfully Approved']);
          }
    }


    public function status($id,$statusid){
           
        if($statusid == 1){
            $form_data = array(
                'status' =>  '1',
                'update_by' => Auth::id(),
            );
            Quotation::findOrFail($id)
            ->update($form_data);
    
            return redirect()->route('quotation');
        } else{
            $form_data = array(
                'status' =>  '2',
                'update_by' => Auth::id(),
            );
            Quotation::findOrFail($id)
            ->update($form_data);
    
            return redirect()->route('quotation');
        }

    }

    public function newbusinessgetvat(Request $request){

        $date = Request('date');
    
            $data = DB::table('vats')
            ->select('vats.*')
            ->where('vats.approve_status', 1)
            ->whereIn('vats.status', [1, 2])
            ->whereDate('fromdate', '<=', $date)
            ->where(function ($query) use ($date) {
                $query->whereDate('todate', '>=', $date)
                    ->orWhereNull('todate');
            })
            ->get();
    
        if ($data->count() > 0) {
            // Return the vat value of the first matching row
            return response()->json(['vat_result' => $data[0]->vat,'sscl_result' => $data[0]->sscl]);
        } else {
            // No matching row found
            return response()->json(['vat_result' => 0,'sscl_result' => 0]);
        }
    
    }
    public function getdocno(Request $request){
    
        $data1 = DB::table('quotations')
        ->select('quotations.*')
        ->get(); 
        $rowCount = count($data1);
    
        if ($rowCount === 0) {
            $batchno=date('dmY').'001';
        }
        else{
            $count='000'.($rowCount+1);
            $count=substr($count, -3);
            $batchno=date('dmY').$count;
        }
        $data2= $batchno;
    
        return response() ->json(['result'=> $data2]);

    }

    public function print(Request $request)
    {
        $content = $request->input('content');

        $pdf = PDF::loadHTML($content);
        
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

       $holidays = DB::table('holiday_types')
    ->select('holiday_types.*')
    ->where('id', '!=', 6)
    ->get();

    $titles = DB::table('job_titles')
    ->select('job_titles.*')
    ->whereIn('job_titles.id', [3,7,9,23,26, 27, 28, 29, 30, 31])
    ->get();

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
        else{
            $htmlTable .= '<td class="text-center"><input type="number" class="text-center rate-input salaryrate-input"  rate_type="salaryrate" jobtitle_id="' . $title->id . '" style="width: 70px;border: none; background-color: transparent" id="' . $title->id . '_salaryrate" name="' . $title->id. '_salaryrate" value="" disabled></td>';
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

        $htmlTable .= '<td class="text-center"><input type="number" class="text-center holiday-input" jobtitle_id="' . $title->id . '" shift_id="2" holiday_id="' . $holiday->id . '" data-holiday="' . $holiday->name . '" data-time="day" style="width: 55px; border: none; background-color: transparent" id="' . $title->title . $holiday->name . '_day" name="' . $title->title . $holiday->name . '_day" value="' . $dayInputValue . '" readonly></td>';
        $htmlTable .= '<td class="text-center"><input type="number" class="text-center holiday-input" jobtitle_id="' . $title->id . '" shift_id="3" holiday_id="' . $holiday->id . '" data-holiday="' . $holiday->name . '" data-time="night" style="width: 55px; border: none; background-color: transparent" id="' . $title->title . $holiday->name . '_night" name="' . $title->title . $holiday->name . '_night" value="' . $nightInputValue . '" readonly></td>';
    }


    $htmlTable .= '</tr>';
}
return response() ->json(['result'=> $htmlTable,'vat_precentage'=>$vatprecentage,'sscl_precentage'=>$ssclprecentage,'clientname'=>$clientname,'address'=>$address,'fromdate'=>$fromdate,'todate'=>$todate,'holidays'=>$holidaycount,'specialholidays'=>$specialholidays]);


      
    }
}
