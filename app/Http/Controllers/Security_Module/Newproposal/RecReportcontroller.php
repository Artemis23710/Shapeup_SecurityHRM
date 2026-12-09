<?php

namespace App\Http\Controllers\Security_Module\Newproposal;

use App\Commen;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Security_module\Rec_report;
use App\Security_module\Rec_report_clientdetail;
use App\Security_module\Rec_report_rankdetail;
use Auth;
use Carbon\Carbon;
use Datatables;
use DB;
use PDF;

class RecReportcontroller extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }
    public function index()
    {
      $permission = Auth::user()->can('RecReport-list');
        if (!$permission) {
            abort(403);
        }   
        return view('Security.Rec_Report.recreport');
    }

    public function insert(Request $request)
    {
      $permission = Auth::user()->can('RecReport-create');
        if (!$permission) {
            abort(403);
        }

            $rec_report = new Rec_report();
            $rec_report->company_name = $request->input('companyname');
            $rec_report->fax_no = $request->input('faxno');
            $rec_report->address = $request->input('address'); 
            $rec_report->address_of_site = $request->input('siteaddress'); 
            $rec_report->tel_no = $request->input('sitetelno');
            $rec_report->present_deployment = $request->input('presentdeployment');
            $rec_report->threats = $request->input('threats');
            $rec_report->available_fire_resources = $request->input('fire');
            $rec_report->accommadation = $request->input('accommadation');
            $rec_report->waterandlight = $request->input('waterandlight');
            $rec_report->toiletfacilities = $request->input('toiletfacilities');
            $rec_report->food = $request->input('food');
            $rec_report->additionaldetails = $request->input('additionaldetails');
            $rec_report->investigationofficername = $request->input('investigationofficername');
            $rec_report->investigationofficerdesignation = $request->input('investigationofficerdesignation');
            $rec_report->status = '1';
            $rec_report->approve_status = '0';
            $rec_report->approve_01 = '0';
            $rec_report->approve_02 = '0';
            $rec_report->approve_03 = '0';
            $rec_report->create_by = Auth::id();
            $rec_report->update_by = '0';
            $rec_report->save();
    
            $requestID = $rec_report->id;
    
            $DetailsArrays1 = $request->input('DataArray1');
            foreach ($DetailsArrays1 as $dataArray) {
                    $officer = $dataArray['officer'];
                    $appoinment = $dataArray['appoinment'];
                    $contact = $dataArray['contact'];
                    
                    $rec_report_clientdetail = new Rec_report_clientdetail();
                    $rec_report_clientdetail->officer_name = $officer;
                    $rec_report_clientdetail->appointment = $appoinment;
                    $rec_report_clientdetail->client_tel_no = $contact;
                    $rec_report_clientdetail->rec_report_id = $requestID;
                    $rec_report_clientdetail->status = '1';
                    $rec_report_clientdetail->create_by = Auth::id();
                    $rec_report_clientdetail->update_by = '0';
                    $rec_report_clientdetail->save();
            }

            $DetailsArrays2 = $request->input('DataArray2');
            foreach ($DetailsArrays2 as $dataArray) {
                    $job_title = $dataArray['job_title'];
                    $presentrate_rank_wise = $dataArray['presentrate_rank_wise'];
                    $proposedrate_rank_wise = $dataArray['proposedrate_rank_wise'];
                    $proposed_pay_rank_wise = $dataArray['proposed_pay_rank_wise'];
    
                    $rec_report_rankdetail = new Rec_report_rankdetail();
                    $rec_report_rankdetail->rec_report_id = $requestID;
                    $rec_report_rankdetail->job_title_id = $job_title;
                    $rec_report_rankdetail->present_rate_rank_wise = $presentrate_rank_wise;
                    $rec_report_rankdetail->proposed_rate_rank_wise = $proposedrate_rank_wise;
                    $rec_report_rankdetail->proposed_pay_rank_wise = $proposed_pay_rank_wise;
                    $rec_report_rankdetail->status = '1';
                    $rec_report_rankdetail->create_by = Auth::id();
                    $rec_report_rankdetail->update_by = '0';
                    $rec_report_rankdetail->save();
            }
    

        return response()->json(['success' => 'Rec Report is Successfully Inserted','insertID'=>$requestID]);
    }

    public function insertattachment(Request $request)
    {
        $publicPath = public_path('rec_report_attachment');

        if (!file_exists($publicPath)) {
            mkdir($publicPath, 0777, true);
        }
        $insertID = $request->input('insertID');

        if ($request->hasFile('attachment1')) {
            $attachment = $request->file('attachment1');
            $filename = time() . '_' . $attachment->getClientOriginalName();
            $attachment->move('rec_report_attachment', $filename);

            $record = Rec_report::findOrFail($insertID);
            $record->attachment1 = $filename;
            $record->save();   
        }
        if ($request->hasFile('attachment2')) {
            $attachment = $request->file('attachment2');
            $filename = time() . '_' . $attachment->getClientOriginalName();
            $attachment->move('rec_report_attachment', $filename);

            $record = Rec_report::findOrFail($insertID);
            $record->attachment2 = $filename;
            $record->save();   
        }
        if ($request->hasFile('attachment3')) {
            $attachment = $request->file('attachment3');
            $filename = time() . '_' . $attachment->getClientOriginalName();
            $attachment->move('rec_report_attachment', $filename);

            $record = Rec_report::findOrFail($insertID);
            $record->attachment3 = $filename;
            $record->save();   
        }

        return response()->json(['success' => true, 'message' => 'Image uploaded successfully']);
    }

    public function edit(Request $request){

       $permission = Auth::user()->can('RecReport-edit');
        if (!$permission) {
            abort(403);
        }


        $id = Request('id');
        if (request()->ajax()){
        $data = DB::table('rec_reports')
        ->leftjoin('employees', 'rec_reports.investigationofficername', '=', 'employees.emp_id')
        ->select('rec_reports.*','employees.emp_id AS empid','employees.service_no','employees.emp_name_with_initial')
        ->where('rec_reports.id', $id)
        ->get(); 

        $requestlist1 = $this->reqestcountlist($id); 
        $requestlist2 = $this->reqestcountlist2($id); 
    
        $responseData = array(
            'mainData' => $data[0],
            'requestdata1' => $requestlist1,
            'requestdata2' => $requestlist2,
        );

        return response() ->json(['result'=>  $responseData]);
      }
    }

    private function reqestcountlist($id){

        $recordID =$id ;

       $datadetails = DB::table('rec_reports')
       ->leftjoin('rec_report_clientdetails', 'rec_report_clientdetails.rec_report_id', '=', 'rec_reports.id')   
       ->select('rec_report_clientdetails.*', DB::raw('(rec_report_clientdetails.id) AS rec_report_clientdetailsID'))
       ->where('rec_report_clientdetails.rec_report_id', $recordID)
       ->whereIn('rec_report_clientdetails.status', [1, 2])
       ->get(); 

        $htmlTable = '';
        $count=0;
        foreach ($datadetails as $data) {
                $htmlTable .= '<tr>';
                $htmlTable .= '<td><input style="width:100%;border: 1px solid #c5ccd6;" type="text" id="officername'.$count.'" name="officername" value="'.$data->officer_name.'" required></td>';
                $htmlTable .= '<td><input style="width:100%;border: 1px solid #c5ccd6;" type="text" id="appointment'.$count.'" name="appointment" value="'.$data->appointment.'" required></td>';
                $htmlTable .= '<td><input style="width:100%;border: 1px solid #c5ccd6;" type="text" id="contact'.$count.'" name="contact" value="'.$data->client_tel_no.'" required></td>';
                $htmlTable .= '<td><button type="button" onclick= "productDelete(this);" id="btnDeleterow" class=" btn btn-danger btn-sm "><i class="fas fa-trash-alt"></i></button></td>';

                $count=$count+1;
            }

            $htmlTable .= '</tr>';


        return $htmlTable;


    }

    private function reqestcountlist2($id){

            $recordID =$id ;

            $datadetails = DB::table('rec_reports')
            ->leftjoin('rec_report_rankdetails', 'rec_report_rankdetails.rec_report_id', '=', 'rec_reports.id')   
            ->select('rec_report_rankdetails.*', DB::raw('(rec_report_rankdetails.id) AS rec_report_rankdetailsID'))
            ->where('rec_report_rankdetails.rec_report_id', $recordID)
            ->whereIn('rec_report_rankdetails.status', [1, 2])
            ->get(); 

                $htmlTable = '';
                $count=0;
                foreach ($datadetails as $data) {
                        $htmlTable .= '<tr>';
                        if($data->job_title_id==26){
                            $htmlTable .= '<th>OIC</th>';
                        }else if($data->job_title_id==28){
                            $htmlTable .= '<th>SSO(Armed)</th>';
                        }else if($data->job_title_id==29){
                            $htmlTable .= '<th>SSO(Un Armed)</th>';
                        }else if($data->job_title_id==30){
                            $htmlTable .= '<th>JSO</th>';
                        }else if($data->job_title_id==31){
                            $htmlTable .= '<th>LSO</th>';
                        }
                        $htmlTable .= '<td><input type="text" class="form-control form-control-sm input-integer" name="presentrate_rank_wise" value="'.number_format($data->present_rate_rank_wise, 2).'" required></td>';
                        $htmlTable .= '<td><input type="text" class="form-control form-control-sm input-integer" name="proposedrate_rank_wise" value="'.number_format($data->proposed_rate_rank_wise, 2).'" required></td>';
                        $htmlTable .= '<td><input type="text" class="form-control form-control-sm input-integer" name="proposed_pay_rank_wise" value="'.number_format($data->proposed_pay_rank_wise, 2).'" required></td>';
                        $htmlTable .= '<th id="oic" name="job_title" class="d-none">'.$data->job_title_id.'</th>';

                        $count=$count+1;
                    }

                    $htmlTable .= '</tr>';


            return $htmlTable;

    }


    public function update(Request $request){
       $permission = Auth::user()->can('RecReport-edit');
        if (!$permission) {
            abort(403);
        }
        
            $current_date_time = Carbon::now()->toDateTimeString();

        $id =  $request->hidden_id ;
        $form_data = array(
                'company_name' => $request->companyname,
                'fax_no' => $request->faxno,
                'address' => $request->address,
                'address_of_site' => $request->siteaddress,
                'tel_no' => $request->sitetelno,
                'present_deployment' => $request->presentdeployment,
                'threats' => $request->threats,
                'available_fire_resources' => $request->fire,
                'accommadation' => $request->accommadation,
                'waterandlight' => $request->waterandlight,
                'toiletfacilities' => $request->toiletfacilities,
                'food' => $request->food,
                'additionaldetails' => $request->additionaldetails,
                'investigationofficername' => $request->investigationofficername,
                'investigationofficerdesignation' => $request->investigationofficerdesignation,
                'approve_status' =>  '0',
                'approve_01' =>  '0',
                'approve_02' =>  '0',
                'approve_03' =>  '0',
                'update_by' => Auth::id(),
                'updated_at' => $current_date_time,
            );

            Rec_report::findOrFail($id)
        ->update($form_data);

        DB::table('rec_report_clientdetails')
        ->where('rec_report_id', $id)
        ->delete();
        DB::table('rec_report_rankdetails')
        ->where('rec_report_id', $id)
        ->delete();

        $DetailsArrays1 = $request->input('DataArray1');
        foreach ($DetailsArrays1 as $dataArray) {
                $officer = $dataArray['officer'];
                $appoinment = $dataArray['appoinment'];
                $contact = $dataArray['contact'];
                
                $rec_report_clientdetail = new Rec_report_clientdetail();
                $rec_report_clientdetail->officer_name = $officer;
                $rec_report_clientdetail->appointment = $appoinment;
                $rec_report_clientdetail->client_tel_no = $contact;
                $rec_report_clientdetail->rec_report_id = $id;
                $rec_report_clientdetail->status = '1';
                $rec_report_clientdetail->create_by = Auth::id();
                $rec_report_clientdetail->update_by = '0';
                $rec_report_clientdetail->save();
        }

        $DetailsArrays2 = $request->input('DataArray2');
        foreach ($DetailsArrays2 as $dataArray) {
                $job_title = $dataArray['job_title'];
                $presentrate_rank_wise = $dataArray['presentrate_rank_wise'];
                $proposedrate_rank_wise = $dataArray['proposedrate_rank_wise'];
                $proposed_pay_rank_wise = $dataArray['proposed_pay_rank_wise'];

                $rec_report_rankdetail = new Rec_report_rankdetail();
                $rec_report_rankdetail->rec_report_id = $id;
                $rec_report_rankdetail->job_title_id = $job_title;
                $rec_report_rankdetail->present_rate_rank_wise = $presentrate_rank_wise;
                $rec_report_rankdetail->proposed_rate_rank_wise = $proposedrate_rank_wise;
                $rec_report_rankdetail->proposed_pay_rank_wise = $proposed_pay_rank_wise;
                $rec_report_rankdetail->status = '1';
                $rec_report_rankdetail->create_by = Auth::id();
                $rec_report_rankdetail->update_by = '0';
                $rec_report_rankdetail->save();
        }
        
        return response()->json(['success' => 'Rec Report is Successfully Updated','insertID'=>$id]);
    }

  
    public function delete(Request $request){

    $permission = Auth::user()->can('RecReport-delete');
        if (!$permission) {
            abort(403);
        }
           
        
        $id = Request('id');
        $current_date_time = Carbon::now()->toDateTimeString();
        $form_data = array(
            'status' =>  '3',
            'update_by' => Auth::id(),
            'updated_at' => $current_date_time,
        );
        Rec_report::findOrFail($id)
        ->update($form_data);

        return response()->json(['success' => 'Rec Report is Successfully Deleted']);

    }


    public function approvel_details(Request $request){

        $id = Request('id');
        if (request()->ajax()){
        $data = DB::table('rec_reports')
        ->leftjoin('employees', 'rec_reports.investigationofficername', '=', 'employees.id')
        ->select('rec_reports.*','employees.id AS empid','employees.service_no','employees.emp_name_with_initial')
        ->where('rec_reports.id', $id)
        ->get(); 

        $requestlist1 = $this->app_reqestcountlist($id); 
        $requestlist2 = $this->app_reqestcountlist2($id); 

        $responseData = array(
            'mainData' => $data[0],
            'requestdata1' => $requestlist1,
            'requestdata2' => $requestlist2,
        );

        return response() ->json(['result'=>  $responseData]);
        }
    }

    private function app_reqestcountlist($id){

        $recordID =$id ;

        $datadetails = DB::table('rec_reports')
        ->leftjoin('rec_report_clientdetails', 'rec_report_clientdetails.rec_report_id', '=', 'rec_reports.id')   
        ->select('rec_report_clientdetails.*', DB::raw('(rec_report_clientdetails.id) AS rec_report_clientdetailsID'))
        ->where('rec_report_clientdetails.rec_report_id', $recordID)
        ->whereIn('rec_report_clientdetails.status', [1, 2])
        ->get(); 

        $htmlTable = '';
        $count=0;
        foreach ($datadetails as $data) {
                $htmlTable .= '<tr>';
                $htmlTable .= '<td>'.$data->officer_name.'</td>';
                $htmlTable .= '<td>'.$data->client_tel_no.'</td>';
                $htmlTable .= '<td>'.$data->client_tel_no.'</td>';

                $count=$count+1;
            }

            $htmlTable .= '</tr>';


        return $htmlTable;


    }

    private function app_reqestcountlist2($id){

        $recordID =$id ;

        $datadetails = DB::table('rec_reports')
        ->leftjoin('rec_report_rankdetails', 'rec_report_rankdetails.rec_report_id', '=', 'rec_reports.id')   
        ->select('rec_report_rankdetails.*', DB::raw('(rec_report_rankdetails.id) AS rec_report_rankdetailsID'))
        ->where('rec_report_rankdetails.rec_report_id', $recordID)
        ->whereIn('rec_report_rankdetails.status', [1, 2])
        ->get(); 

        $htmlTable = '';
        $count=0;
        foreach ($datadetails as $data) {
                $htmlTable .= '<tr>';
                if($data->job_title_id==26){
                    $htmlTable .= '<th>OIC</th>';
                }else if($data->job_title_id==28){
                    $htmlTable .= '<th>SSO(Armed)</th>';
                }else if($data->job_title_id==29){
                    $htmlTable .= '<th>SSO(Un Armed)</th>';
                }else if($data->job_title_id==30){
                    $htmlTable .= '<th>JSO</th>';
                }else if($data->job_title_id==31){
                    $htmlTable .= '<th>LSO</th>';
                }
                $htmlTable .= '<td class="text-right">'.number_format($data->present_rate_rank_wise, 2).'</td>';
                $htmlTable .= '<td class="text-right">'.number_format($data->proposed_rate_rank_wise, 2).'</td>';
                $htmlTable .= '<td class="text-right">'.number_format($data->proposed_pay_rank_wise, 2).'</td>';
                $htmlTable .= '<th id="oic" name="job_title" class="d-none">'.$data->job_title_id.'</th>';

                $count=$count+1;
            }

            $htmlTable .= '</tr>';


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
            Rec_report::findOrFail($id)
            ->update($form_data);

            return response()->json(['success' => 'Rec Report is Successfully Approved']);

         }elseif($applevel == 2){
            $form_data = array(
                'approve_02' =>  '1',
                'approve_02_time' => $current_date_time,
                'approve_02_by' => Auth::id(),
            );
            Rec_report::findOrFail($id)
           ->update($form_data);

            return response()->json(['success' => 'Rec Report is Successfully Approved']);

         }else{
            $form_data = array(
                'approve_status' =>  '1',
                'approve_03' =>  '1',
                'approve_03_time' => $current_date_time,
                'approve_03_by' => Auth::id(),
            );
            Rec_report::findOrFail($id)
            ->update($form_data);

           return response()->json(['success' => 'Rec Report is Successfully Approved']);
          }
    }


    public function empdetails(Request $request){

        $id = Request('id');
        if (request()->ajax()){
            $data = DB::table('employees')
            ->leftjoin('job_titles', 'employees.emp_job_code', '=', 'job_titles.id')
            ->select('employees.*','job_titles.title AS designation')
            ->where('employees.emp_id', $id)
            ->get(); 
            return response() ->json(['result'=> $data[0]]);
        }
    }

        
    public function downloadattachment(Request $request)
    {
        $filename = $request->input('filename');
        $filePath = public_path('rec_report_attachment/' . $filename);

        // if (file_exists($filePath)) {
            // Create the full URL for the PDF file
            // $pdfUrl = asset('porder_attachment/' . $filename);
            $pdfUrl = url('rec_report_attachment/' . $filename);

            // Return the URL as a JSON response
            return response()->json(['success' => true, 'url' => $pdfUrl]);
        // } else {
        //     return response()->json(['error' => 'File not found'], 404);
        // }

                
    }

    public function print(Request $request){
    
        $id = $request->input('id');

        $data = DB::table('rec_reports')
            ->leftJoin('employees as Officer', 'rec_reports.investigationofficername', '=', 'Officer.id')
            ->leftJoin('employees as create_emp', 'rec_reports.create_by', '=', 'create_emp.id')
            ->leftJoin('departments', 'create_emp.emp_department', '=', 'departments.id')
            ->leftJoin('users as user1', 'rec_reports.approve_01_by', '=', 'user1.id')
            ->leftJoin('users as user2', 'rec_reports.approve_02_by', '=', 'user2.id')
            ->leftJoin('users as user3', 'rec_reports.approve_03_by', '=', 'user3.id')
            ->leftJoin('employees as emp2', 'user1.emp_id', '=', 'emp2.id')
            ->leftJoin('employees as emp3', 'user2.emp_id', '=', 'emp3.id')
            ->leftJoin('employees as emp4', 'user3.emp_id', '=', 'emp4.id')
            ->leftJoin('job_titles as job_titles1', 'emp2.emp_job_code', '=', 'job_titles1.id')
            ->leftJoin('job_titles as job_titles2', 'emp3.emp_job_code', '=', 'job_titles2.id')
            ->leftJoin('job_titles as job_titles3', 'emp4.emp_job_code', '=', 'job_titles3.id')
            ->select('rec_reports.*','Officer.service_no AS officername','Officer.emp_name_with_initial AS officername_emp_name_with_initial','rec_reports.id as rec_reportsid','create_emp.service_no AS create_service_no','create_emp.emp_name_with_initial AS create_emp_name_with_initial','departments.name as create_departmentname','emp2.emp_name_with_initial AS first_app_emp','emp3.emp_name_with_initial AS second_app_emp','emp4.emp_name_with_initial AS third_app_emp','job_titles1.title AS approveldesignation1','job_titles2.title AS approveldesignation2','job_titles3.title AS approveldesignation3')
            ->where('rec_reports.id', $id)
            ->get();

            $clientdetails = DB::table('rec_report_clientdetails')
            ->select('rec_report_clientdetails.*')
            ->whereIn('rec_report_clientdetails.status', [1, 2])
            ->where('rec_report_clientdetails.rec_report_id', $id)
            ->get();

            $rec_report_rankdetails = DB::table('rec_report_rankdetails')
            ->select('rec_report_rankdetails.*')
            ->whereIn('rec_report_rankdetails.status', [1, 2])
            ->where('rec_report_rankdetails.rec_report_id', $id)
            ->get();
        

        $tblclientdetails='';
        $tblrankdetails='';
        $html='';

        $firstapproval='';
        $secondapproval='';
        $thirdapproval='';
        $firstapprovaldesignation='';
        $secondapprovaldesignation='';
        $thirdapprovaldesignation='';
        $empno='';
        $empname='';
        $department='';
        foreach ($data as $datalist) {
            $company_name=$datalist->company_name;
            $fax_no=$datalist->fax_no;
            $address=$datalist->address;
            $address_of_site=$datalist->address_of_site;
            $tel_no=$datalist->tel_no;
            $present_deployment=$datalist->present_deployment;
            $threats=$datalist->threats;
            $available_fire_resources=$datalist->available_fire_resources;
            $accommadation=$datalist->accommadation;
            $waterandlight=$datalist->waterandlight;
            $toiletfacilities=$datalist->toiletfacilities;
            $food=$datalist->food;
            $additionaldetails=$datalist->additionaldetails;
            $investigationofficername=$datalist->officername." ".$datalist->officername_emp_name_with_initial;
            $investigationofficerdesignation=$datalist->investigationofficerdesignation;
        
            $firstapproval=$datalist->first_app_emp;
            $secondapproval=$datalist->second_app_emp;
            $thirdapproval=$datalist->third_app_emp;
            $firstapprovaldesignation=$datalist->approveldesignation1;
            $secondapprovaldesignation=$datalist->approveldesignation2;
            $thirdapprovaldesignation=$datalist->approveldesignation3;
            $empno=$datalist->create_service_no;
            $empname=$datalist->create_emp_name_with_initial;
            $department=$datalist->create_departmentname;
        }
        $count = 1;
        
        foreach ($clientdetails as $rowlist) {
            $tblclientdetails.='
            <tr>
            <td style="font-size:10px; border:1px solid black; text-align:center;" class="text-center">'. $count.'</td>
            <td style="font-size:10px; border:1px solid black; text-align:center;" class="text-center">'.$rowlist->officer_name.'</td>
            <td style="font-size:10px; border:1px solid black; text-align:center;" class="text-center">'.$rowlist->appointment.'</td>
            <td style="font-size:10px; border:1px solid black; text-align:center;" class="text-center">'.$rowlist->client_tel_no.'</td>
        </tr>
            
            ';
            $count++;
        }

        $line19break='';
        $line9break='';
        $line26break='';
        

        if($count >=4 && $count <=20){
                $line9break='<div style="page-break-before: always;"></div>';
            } 
        else if($count >=21 && $count <=25){
            $line19break='<div style="page-break-before: always;"></div>';
            }
            else if($count >=26){
                $line26break='<div style="page-break-before: always;"></div>';
            }
    

        foreach ($rec_report_rankdetails as $data) {
            $tblrankdetails .= '<tr>';
        
            if ($data->job_title_id == 26) {
                $tblrankdetails .= '<td style="font-size:12px; border:1px solid black; text-align:left;font-weight:bold" class="text-left">OIC</th>';
            } else if ($data->job_title_id == 28) {
                $tblrankdetails .= '<td style="font-size:12px; border:1px solid black; text-align:left;font-weight:bold" class="text-left">SSO(Armed)</th>';
            } else if ($data->job_title_id == 29) {
                $tblrankdetails .= '<td style="font-size:12px; border:1px solid black; text-align:left;font-weight:bold" class="text-left">SSO(Un Armed)</th>';
            } else if ($data->job_title_id == 30) {
                $tblrankdetails .= '<td style="font-size:12px; border:1px solid black; text-align:left;font-weight:bold;" class="text-left">JSO</th>';
            } else if ($data->job_title_id == 31) {
                $tblrankdetails .= '<td style="font-size:12px; border:1px solid black; text-align:left;font-weight:bold" class="text-left">LSO</th>';
            }
        
            $tblrankdetails .= '<td style="font-size:10px; border:1px solid black; text-align:right;" class="text-right">' . number_format($data->present_rate_rank_wise, 2) . '</td>';
            $tblrankdetails .= '<td style="font-size:10px; border:1px solid black; text-align:right;" class="text-right">' . number_format($data->proposed_rate_rank_wise, 2) . '</td>';
            $tblrankdetails .= '<td style="font-size:10px; border:1px solid black; text-align:right;" class="text-right">' . number_format($data->proposed_pay_rank_wise, 2) . '</td>';
            
            $tblrankdetails .= '</tr>';
        }
        



        $html ='

        <!doctype html>
        <html lang="en">

        <head>
            <!-- Required meta tags -->
            <meta charset="utf-8">
            <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
        
        
            <title>Submission of reconnaissance reports of new clients</title>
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
                    size: 80mm 100mm;
                    /* Set the print size width to 80mm and height to 100mm */
                }

                body {
                    width: 80mm;
                    /* Set the body width to 80mm */
                }

                #DivIdToPrint {
                    border: 1px solid black;
                    padding: 10px;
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
                <table style="width:100%;">
                    <tr >
                    
                        <td style="padding-left: 35%; font-size:6px;" colspan="3">
                            <h6 class="font-weight-light" style="margin-top:0;margin-bottom:0;">
                                
                            </h6>
                        </td>
                    </tr>
                    <tr>
                    <td style="text-align: left;width:20px;"><img id="logo" src="./images/logogaja.png" width="50" alt="Logo"></td>
                    <td style="text-align: center; font-size:14px; padding-top: 5px; padding-right: 110px" colspan="2">
                    <h3 style="margin-left:0px;">Gajashakthi Security Service (Pvt) Ltd</h3>
                    <h3 class="font-weight-light">Submission of reconnaissance reports of new clients</h3>
                    </td>
                </tr>
                <tr>
                    <td colspan="3" style="text-align: left; font-size:12px;font-weight:bold">1.Details of client :</td>
                </tr>
                    <tr>
                        <td style="text-align: center; margin-bottom:50px;" colspan="3">
                            <table class="tg" style="table-layout: fixed; width: 100%" cellspacing="0" cellpadding="0">
                                <tr style="text-align:right; font-weight:bold; font-size:5px;">
                                <td style="text-align: center; font-size:12px;border:1px solid black;">#</td>
                                    <td style="text-align: center; font-size:12px;border:1px solid black;">Officer Name</td>
                                    <td style="text-align: center; font-size:12px;border:1px solid black;">Appointment</td>
                                    <td style="text-align: center; font-size:12px;border:1px solid black;">Contact No</td>
                                </tr>
                                <tbody>
                                    '.$tblclientdetails.'
                                </tbody>
                            </table>
                            <table class="tg" style="table-layout: fixed; width: 100%; margin-top: 30px;" cellspacing="0" cellpadding="0">
                            <tbody >
                                <tr>
                                <td style="text-align: left; font-size:12px;border:0px solid black;"><span  style="font-weight:bold">&nbsp;&nbsp;* Company Name: &nbsp;</span>'.$company_name.'</td>
                                <td style="text-align: left; font-size:12px;border:0px solid black;"><span  style="font-weight:bold">* Fax No: &nbsp;</span>'.$fax_no.'</td>
                                </tr>
                            </tbody>
                        </table>
                        <table class="tg" style="table-layout: fixed; width: 100%; margin-top: 30px;" cellspacing="0" cellpadding="0">
                        <tbody >
                            <tr>
                            <td style="text-align: left; font-size:12px;border:0px solid black;"><span  style="font-weight:bold">&nbsp;&nbsp;* Address : &nbsp;</span>'.$address.'</td>
                            </tr>
                        </tbody>
                    </table>
                        <table class="tg" style="table-layout: fixed; width: 100%; margin-top: 30px;" cellspacing="0" cellpadding="0">
                            <tbody >
                                <tr>
                                <td style="text-align: left; font-size:12px;border:0px solid black;"><span  style="font-weight:bold">2.Address of site : &nbsp;</span>'.$address_of_site.'</td>
                                <td style="text-align: left; font-size:12px;border:0px solid black;"><span  style="font-weight:bold">* Tele No: &nbsp;</span>'.$tel_no.'</td>
                                </tr>
                            </tbody>
                        </table>
                        <table class="tg" style="table-layout: fixed; width: 100%; margin-top: 30px;" cellspacing="0" cellpadding="0">
                            <tbody >
                                <tr>
                                <td style="text-align: left; font-size:12px;border:0px solid black;"><span  style="font-weight:bold">3.Whether security & the duties /tasks can be carried out with the present
                                    deployment: &nbsp;</span>'.$present_deployment.'</td>
                                </tr>
                            </tbody>
                        </table>
                        <table class="tg" style="table-layout: fixed; width: 100%; margin-top: 30px;" cellspacing="0" cellpadding="0">
                            <tbody >
                                <tr>
                                <td style="text-align: left; font-size:12px;border:0px solid black;"><span  style="font-weight:bold">4.State any threats
                                    anticipated.: &nbsp;</span>'.$threats.'</td>
                                </tr>
                            </tbody>
                        </table>
                        <table class="tg" style="table-layout: fixed; width: 100%; margin-top: 30px;" cellspacing="0" cellpadding="0">
                            <tbody >
                                <tr>
                                <td style="text-align: left; font-size:12px;border:0px solid black;"><span  style="font-weight:bold">5.Whether resources
                                    available in case of fire: &nbsp;</span>'.$available_fire_resources.'</td>
                                </tr>
                            </tbody>
                        </table>
                        <table class="tg" style="table-layout: fixed; width: 100%; margin-top: 30px;" cellspacing="0" cellpadding="0">
                            <tbody >
                                <tr>
                                <td style="text-align: left; font-size:12px;border:0px solid black;"><span  style="font-weight:bold">6.State whether
                                    basic facilities are available for the security officers:
                                    &nbsp;</span>*Accommadation &nbsp;&nbsp;&nbsp;&nbsp;<input type="checkbox" style="vertical-align: middle;color:green" '.($accommadation==1 ? "checked":"").'></td>
                                </tr>
                                <tr>
                                <td style="text-align: left; font-size:12px;border:0px solid black;">&nbsp;
                                    &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
                                    &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
                                    &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
                                    &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
                                    &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
                                    &nbsp;&nbsp; *Water and lights &nbsp;<input type="checkbox" style="vertical-align: middle;color:green" '.($waterandlight==1 ? "checked":"").'></td>
                                </tr>
                                <tr>
                                    <td style="text-align: left; font-size:12px;border:0px solid black;">&nbsp;
                                        &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
                                        &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
                                        &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
                                        &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
                                        &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
                                        &nbsp;&nbsp; *Toilet facilities <input type="checkbox" style="vertical-align: middle;color:green" '.($toiletfacilities==1 ? "checked":"").'></td>
                                </tr>
                                <tr>
                                    <td style="text-align: left; font-size:12px;border:0px solid black;">&nbsp;
                                        &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
                                        &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
                                        &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
                                        &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
                                        &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
                                        &nbsp;&nbsp; 
                                        *Food 
                                        &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
                                        <input type="checkbox" style="vertical-align: middle;color:green" '.($food==1 ? "checked":"").'></td>
                                </tr>
                            </tbody>
                        </table>
                        
                        <table class="tg" style="table-layout: fixed; width: 100%" cellspacing="0" cellpadding="0">
                        <tr style="text-align:right; font-weight:bold; font-size:5px;">
                            <td colspan="3" style="text-align: left; font-size:12px;border:0px solid black;">7.Rank wise </td>
                            </tr>
                            <tr style="text-align:right; font-weight:bold; font-size:5px;">
                            <td style="text-align: center; font-size:12px;border:1px solid black;"></td>
                                <td style="text-align: center; font-size:12px;border:1px solid black;">Present rate rank wise</td>
                                <td style="text-align: center; font-size:12px;border:1px solid black;">Proposed rate rank wise</td>
                                <td style="text-align: center; font-size:12px;border:1px solid black;">Proposed pay rank wise</td>
                            </tr>
                            <tbody>
                                '.$tblrankdetails.'
                            </tbody>
                        </table>
                        '.$line26break.'
                            <table class="tg" style="table-layout: fixed; width: 100%; margin-top: 30px;" cellspacing="0" cellpadding="0">
                                <tbody >
                                    <tr>
                                    <td style="text-align: left; font-size:12px;border:0px solid black;"><span  style="font-weight:bold">8.Any additional information deemed necessary: &nbsp;</span>'.$additionaldetails.'</td>
                                    </tr>
                                </tbody>
                            </table>           
                            <table class="tg" style="table-layout: fixed; width: 100%; margin-top: 30px;" cellspacing="0" cellpadding="0">
                                <tbody >
                                    <tr>
                                    <td style="text-align: left; font-size:12px;border:0px solid black;"><span  style="font-weight:bold">9.Name of Investigation Officer: &nbsp;</span>'.$investigationofficername.'</td>
                                    </tr>
                                </tbody>
                            </table>
                        
                            <table class="tg" style="table-layout: fixed; width: 100%; margin-top: 30px;" cellspacing="0" cellpadding="0">
                            <tbody >
                                <tr>
                                    <td style="text-align: left; font-size:12px;border:0px solid black;"><span  style="font-weight:bold">&nbsp;&nbsp;Designation: &nbsp;</span>'.$investigationofficerdesignation.'</td>
                                    </tr>
                            </tbody>
                        </table>
                        '.$line19break.'
                            <table class="tg" style="table-layout: fixed; width: 100%; margin-top: 30px;" cellspacing="0" cellpadding="0">
                                <tbody >
                                    <tr>
                                    <td style="text-align: left; font-size:12px;border:0px solid black;"><span  style="font-weight:bold">10.Signature of Chief Operating Officer: &nbsp;</span><span style="text-align: left; font-size:12px;border-bottom:1px solid black;"></span></td>
                                    <td style="text-align: left; font-size:12px;border-bottom:1px dotted black;"></td>
                                    </tr>
                                </tbody>
                            </table>
                            '.$line9break.'
                            <table style="width:100%; margin-top: 50px;">
                            <tr>
                            <th style="text-align: center; font-size:14px;padding-top: 25px;">Prepaired By :-</th>
                            <th style="text-align: center; font-size:14px;">1st Approval</th>
                            <th style="text-align: center; font-size:14px;">2nd Approval</th>
                            <th style="text-align: center; font-size:14px;">3rd Approval</th>
                            </tr>
                            <tr>
                            <td style="text-align: center; font-size:14px;"></td>
                            <td style="text-align: center; font-size:14px;padding-top: 0px;">'.$firstapproval.'</td>
                            <td style="text-align: center; font-size:14px;padding-top: 0px;">'.$secondapproval.'</td>
                            <td style="text-align: center; font-size:14px;padding-top: 0px;">'.$thirdapproval.'</td>
                            </tr>
                            <tr>
                            <td style="text-align: center; font-size:14px;"></td>
                            <td style="text-align: center; font-size:14px;padding-top: 5px;">'.$firstapprovaldesignation.'</td>
                            <td style="text-align: center; font-size:14px;padding-top: 5px;">'.$secondapprovaldesignation.'</td>
                            <td style="text-align: center; font-size:14px;padding-top: 5px;">'.$thirdapprovaldesignation.'</td>
                            </tr>
                            <tr>
                            <td colspan="4" style="text-align: center; font-size:14px;padding-top: 15px;"></td>
                            </tr>
                            <tr>
                            <td colspan="4" style="text-align: left; font-size:14px;"><b>EMP NO. :-</b> '.$empno.'</td>
                            </tr>
                            <tr>
                            <td colspan="4" style="text-align: left; font-size:14px;padding-top: 5px;"><b>Name  :-</b> '.$empname.'</td>
                            </tr>
                            <tr>
                            <td colspan="4" style="text-align: left; font-size:14px;padding-top: 5px;"><b>Dept. :-</b> '.$department.'</td>
                            </tr>
                            </table>
                        </td>
                    </tr>
                    <tr>
                        <td style=font-size: 12px; padding-top: 5px; padding-right: 10px" colspan="2">

                        </td>
                    </tr>
                    <tr>
                    <td style=font-size: 12px; padding-top: 5px; padding-right: 10px" colspan="2">

                    </td>
                </tr>
                </tr>
                </table>
            </div>
            <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.2.1/jquery.min.js"></script>
        </body>

        </html>';


        $pdf = PDF::loadHTML($html)->setPaper('A4', 'portrait');
        $pdfContent = $pdf->output();

        $pdfBase64 = base64_encode($pdfContent);

        $responseData = [
            'pdf' => $pdfBase64,
            'message' => 'PDF generated successfully',
        ];

        // Return the JSON response
        return response()->json($responseData);

    }

}
