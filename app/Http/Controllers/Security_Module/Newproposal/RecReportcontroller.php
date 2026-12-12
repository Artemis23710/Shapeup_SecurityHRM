<?php

namespace App\Http\Controllers\Security_Module\Newproposal;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Security_module\Rec_report;
use App\Security_module\Rec_report_clientdetail;
use App\Security_module\Rec_report_rankdetail;
use Illuminate\Support\Str;
use Auth;
use Carbon\Carbon;
use DB;
use PDF;

class RecReportcontroller extends Controller
{
    private const RANK_NAMES = [
        26 => 'OIC',
        28 => 'SSO(Armed)',
        29 => 'SSO(Un Armed)',
        30 => 'JSO',
        31 => 'LSO',
    ];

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

        $this->validate($request, [
            'companyname' => 'required',
            'DataArray1' => 'required|array',
            'DataArray1.*.officer' => 'required',
            'DataArray2' => 'required|array',
            'DataArray2.*.job_title' => 'required|integer',
        ]);

        $requestID = DB::transaction(function () use ($request) {
            $rec_report = new Rec_report();
            foreach ($this->headerData($request) as $column => $value) {
                $rec_report->$column = $value;
            }
            $rec_report->status = '1';
            $rec_report->create_by = Auth::id();
            $rec_report->update_by = '0';
            $rec_report->save();

            $this->saveDetails($request, $rec_report->id);

            return $rec_report->id;
        });

        return response()->json(['success' => 'Rec Report is Successfully Inserted', 'insertID' => $requestID]);
    }

    public function insertattachment(Request $request)
    {
        // Only documents and images. Without this a .php file could be uploaded to public/
        $rules = ['insertID' => 'required|integer'];
        foreach (['attachment1', 'attachment2', 'attachment3'] as $field) {
            if ($request->hasFile($field)) {
                $rules[$field] = 'file|mimes:pdf,jpg,jpeg,png,doc,docx,xls,xlsx|max:10240';
            }
        }
        $this->validate($request, $rules);

        $record = Rec_report::findOrFail($request->input('insertID'));

        $publicPath = public_path('rec_report_attachment');
        if (!file_exists($publicPath)) {
            mkdir($publicPath, 0755, true);
        }

        foreach (['attachment1', 'attachment2', 'attachment3'] as $field) {
            if ($request->hasFile($field)) {
                $attachment = $request->file($field);
                $name = Str::slug(pathinfo($attachment->getClientOriginalName(), PATHINFO_FILENAME));
                // extension comes from the file content, not from the uploaded name
                $filename = time() . '_' . $field . '_' . $name . '.' . $attachment->guessExtension();
                $attachment->move($publicPath, $filename);
                $record->$field = $filename;
            }
        }
        $record->save();

        return response()->json(['success' => true, 'message' => 'Image uploaded successfully']);
    }

    public function edit(Request $request)
    {
        $permission = Auth::user()->can('RecReport-edit');
        if (!$permission) {
            abort(403);
        }

        if (!$request->ajax()) {
            abort(404);
        }

        $id = $request->input('id');

        return response()->json(['result' => [
            'mainData' => $this->reportWithOfficer($id),
            'requestdata1' => $this->reqestcountlist($id),
            'requestdata2' => $this->reqestcountlist2($id),
        ]]);
    }

    private function reqestcountlist($id)
    {
        $htmlTable = '';

        foreach ($this->childRows('rec_report_clientdetails', $id) as $count => $data) {
            $htmlTable .= '<tr>';
            $htmlTable .= '<td><input style="width:100%;border: 1px solid #c5ccd6;" type="text" id="officername' . $count . '" name="officername" value="' . e($data->officer_name) . '" required></td>';
            $htmlTable .= '<td><input style="width:100%;border: 1px solid #c5ccd6;" type="text" id="appointment' . $count . '" name="appointment" value="' . e($data->appointment) . '" required></td>';
            $htmlTable .= '<td><input style="width:100%;border: 1px solid #c5ccd6;" type="text" id="contact' . $count . '" name="contact" value="' . e($data->client_tel_no) . '" required></td>';
            $htmlTable .= '<td><button type="button" onclick= "productDelete(this);" id="btnDeleterow" class=" btn btn-danger btn-sm "><i class="fas fa-trash-alt"></i></button></td>';
            $htmlTable .= '</tr>';
        }

        return $htmlTable;
    }

    private function reqestcountlist2($id)
    {
        $htmlTable = '';

        foreach ($this->childRows('rec_report_rankdetails', $id) as $data) {
            $htmlTable .= '<tr><th>' . $this->rankName($data->job_title_id) . '</th>';
            foreach (['present_rate_rank_wise' => 'presentrate_rank_wise', 'proposed_rate_rank_wise' => 'proposedrate_rank_wise', 'proposed_pay_rank_wise' => 'proposed_pay_rank_wise'] as $column => $name) {
                $htmlTable .= '<td><input type="text" class="form-control form-control-sm input-integer" name="' . $name . '" value="' . number_format((float) $data->$column, 2) . '" required></td>';
            }
            $htmlTable .= '<th id="oic" name="job_title" class="d-none">' . $data->job_title_id . '</th></tr>';
        }

        return $htmlTable;
    }

    public function update(Request $request)
    {
        $permission = Auth::user()->can('RecReport-edit');
        if (!$permission) {
            abort(403);
        }

        $this->validate($request, [
            'hidden_id' => 'required|integer',
            'companyname' => 'required',
            'DataArray1' => 'required|array',
            'DataArray1.*.officer' => 'required',
            'DataArray2' => 'required|array',
            'DataArray2.*.job_title' => 'required|integer',
        ]);

        $record = Rec_report::findOrFail($request->input('hidden_id'));

        // All or nothing: a failed insert must not leave the old rows deleted
        DB::transaction(function () use ($request, $record) {
            $record->update($this->headerData($request) + [
                'update_by' => Auth::id(),
                'updated_at' => Carbon::now()->toDateTimeString(),
            ]);

            DB::table('rec_report_clientdetails')->where('rec_report_id', $record->id)->delete();
            DB::table('rec_report_rankdetails')->where('rec_report_id', $record->id)->delete();

            $this->saveDetails($request, $record->id);
        });

        return response()->json(['success' => 'Rec Report is Successfully Updated', 'insertID' => $record->id]);
    }

    public function delete(Request $request)
    {
        $permission = Auth::user()->can('RecReport-delete');
        if (!$permission) {
            abort(403);
        }

        Rec_report::findOrFail($request->input('id'))->update([
            'status' => '3',
            'update_by' => Auth::id(),
            'updated_at' => Carbon::now()->toDateTimeString(),
        ]);

        return response()->json(['success' => 'Rec Report is Successfully Deleted']);
    }

    public function approvel_details(Request $request)
    {
        if (!$request->ajax()) {
            abort(404);
        }

        $id = $request->input('id');

        return response()->json(['result' => [
            'mainData' => $this->reportWithOfficer($id),
            'requestdata1' => $this->app_reqestcountlist($id),
            'requestdata2' => $this->app_reqestcountlist2($id),
        ]]);
    }

    private function app_reqestcountlist($id)
    {
        $htmlTable = '';

        foreach ($this->childRows('rec_report_clientdetails', $id) as $data) {
            $htmlTable .= '<tr>';
            $htmlTable .= '<td>' . e($data->officer_name) . '</td>';
            $htmlTable .= '<td>' . e($data->appointment) . '</td>';
            $htmlTable .= '<td>' . e($data->client_tel_no) . '</td>';
            $htmlTable .= '</tr>';
        }

        return $htmlTable;
    }

    private function app_reqestcountlist2($id)
    {
        $htmlTable = '';

        foreach ($this->childRows('rec_report_rankdetails', $id) as $data) {
            $htmlTable .= '<tr><th>' . $this->rankName($data->job_title_id) . '</th>';
            foreach (['present_rate_rank_wise', 'proposed_rate_rank_wise', 'proposed_pay_rank_wise'] as $column) {
                $htmlTable .= '<td class="text-right">' . number_format((float) $data->$column, 2) . '</td>';
            }
            $htmlTable .= '<th id="oic" name="job_title" class="d-none">' . $data->job_title_id . '</th></tr>';
        }

        return $htmlTable;
    }

    public function approve(Request $request)
    {
        $level = (int) $request->input('applevel');
        if (!in_array($level, [1, 2, 3], true)) {
            return response()->json(['error' => 'Invalid approval level'], 422);
        }

        $record = Rec_report::findOrFail($request->input('id'));

        if ($level > 1 && $record->{'approve_0' . ($level - 1)} != 1) {
            return response()->json(['error' => 'Previous approval level is pending'], 422);
        }

        $data = [
            "approve_0{$level}" => '1',
            "approve_0{$level}_time" => Carbon::now()->toDateTimeString(),
            "approve_0{$level}_by" => Auth::id(),
        ];
        if ($level === 3) {
            $data['approve_status'] = '1';
        }
        $record->update($data);

        return response()->json(['success' => 'Rec Report is Successfully Approved']);
    }

    public function empdetails(Request $request)
    {
        if (!$request->ajax()) {
            abort(404);
        }

        $data = DB::table('employees')
            ->leftJoin('job_titles', 'employees.emp_job_code', '=', 'job_titles.id')
            ->select('employees.*', 'job_titles.title AS designation')
            ->where('employees.emp_id', $request->input('id'))
            ->first();
        abort_if(!$data, 404, 'Employee not found');

        return response()->json(['result' => $data]);
    }

    public function downloadattachment(Request $request)
    {
        // basename() removes any folder path sent from the browser
        $filename = basename((string) $request->input('filename'));
        $url = url('rec_report_attachment/' . rawurlencode($filename));

        return response()->json(['success' => true, 'url' => $url]);
    }

    public function print(Request $request){
    
        $id = $request->input('id');

        $data = DB::table('rec_reports')
            ->leftJoin('employees as Officer', 'rec_reports.investigationofficername', '=', 'Officer.emp_id')
            ->leftJoin('users as creator', 'rec_reports.create_by', '=', 'creator.id')
            ->leftJoin('employees as create_emp', 'creator.emp_id', '=', 'create_emp.id')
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
            ->first();
        abort_if(!$data, 404, 'Rec Report not found');

        $clientdetails = $this->childRows('rec_report_clientdetails', $id);
        $rec_report_rankdetails = $this->childRows('rec_report_rankdetails', $id);

        $tblclientdetails='';
        $tblrankdetails='';
        $html='';

        $company_name = e($data->company_name);
        $fax_no = e($data->fax_no);
        $address = e($data->address);
        $address_of_site = e($data->address_of_site);
        $tel_no = e($data->tel_no);
        $present_deployment = e($data->present_deployment);
        $threats = e($data->threats);
        $available_fire_resources = e($data->available_fire_resources);
        $accommadation = e($data->accommadation);
        $waterandlight = e($data->waterandlight);
        $toiletfacilities = e($data->toiletfacilities);
        $food = e($data->food);
        $additionaldetails = e($data->additionaldetails);
        $investigationofficername = e($data->officername . ' ' . $data->officername_emp_name_with_initial);
        $investigationofficerdesignation = e($data->investigationofficerdesignation);
        $firstapproval = e($data->first_app_emp);
        $secondapproval = e($data->second_app_emp);
        $thirdapproval = e($data->third_app_emp);
        $firstapprovaldesignation = e($data->approveldesignation1);
        $secondapprovaldesignation = e($data->approveldesignation2);
        $thirdapprovaldesignation = e($data->approveldesignation3);
        $empno = e($data->create_service_no);
        $empname = e($data->create_emp_name_with_initial);
        $department = e($data->create_departmentname);
        $count = 1;
        
        foreach ($clientdetails as $rowlist) {
            $tblclientdetails.='
            <tr>
            <td style="font-size:10px; border:1px solid black; text-align:center;" class="text-center">'. $count.'</td>
            <td style="font-size:10px; border:1px solid black; text-align:center;" class="text-center">'.e($rowlist->officer_name).'</td>
            <td style="font-size:10px; border:1px solid black; text-align:center;" class="text-center">'.e($rowlist->appointment).'</td>
            <td style="font-size:10px; border:1px solid black; text-align:center;" class="text-center">'.e($rowlist->client_tel_no).'</td>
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
            $tblrankdetails .= '<td style="font-size:12px; border:1px solid black; text-align:left;font-weight:bold" class="text-left">' . $this->rankName($data->job_title_id) . '</td>';
            foreach (['present_rate_rank_wise', 'proposed_rate_rank_wise', 'proposed_pay_rank_wise'] as $column) {
                $tblrankdetails .= '<td style="font-size:10px; border:1px solid black; text-align:right;" class="text-right">' . number_format((float) $data->$column, 2) . '</td>';
            }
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
                        <td style="font-size: 12px; padding-top: 5px; padding-right: 10px" colspan="2">

                        </td>
                    </tr>
                    <tr>
                    <td style="font-size: 12px; padding-top: 5px; padding-right: 10px" colspan="2">

                    </td>
                </tr>
                </table>
            </div>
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

    /* ---------------- Helpers ---------------- */

    // Columns shared by insert and update. Any change resets the approvals.
    private function headerData(Request $request)
    {
        return [
            'company_name' => $request->input('companyname'),
            'fax_no' => $request->input('faxno'),
            'address' => $request->input('address'),
            'address_of_site' => $request->input('siteaddress'),
            'tel_no' => $request->input('sitetelno'),
            'present_deployment' => $request->input('presentdeployment'),
            'threats' => $request->input('threats'),
            'available_fire_resources' => $request->input('fire'),
            'accommadation' => $request->input('accommadation'),
            'waterandlight' => $request->input('waterandlight'),
            'toiletfacilities' => $request->input('toiletfacilities'),
            'food' => $request->input('food'),
            'additionaldetails' => $request->input('additionaldetails'),
            'investigationofficername' => $request->input('investigationofficername'),
            'investigationofficerdesignation' => $request->input('investigationofficerdesignation'),
            'approve_status' => '0',
            'approve_01' => '0',
            'approve_02' => '0',
            'approve_03' => '0',
        ];
    }

    private function saveDetails(Request $request, $reportId)
    {
        foreach ($request->input('DataArray1') as $row) {
            $client = new Rec_report_clientdetail();
            $client->rec_report_id = $reportId;
            $client->officer_name = $row['officer'];
            $client->appointment = $row['appoinment'];
            $client->client_tel_no = $row['contact'];
            $client->status = '1';
            $client->create_by = Auth::id();
            $client->update_by = '0';
            $client->save();
        }

        // "1,250.00" -> "1250.00" (the edit form shows rates with commas)
        $number = function ($value) {
            return $value === null ? null : str_replace(',', '', $value);
        };

        foreach ($request->input('DataArray2') as $row) {
            $rank = new Rec_report_rankdetail();
            $rank->rec_report_id = $reportId;
            $rank->job_title_id = $row['job_title'];
            $rank->present_rate_rank_wise = $number($row['presentrate_rank_wise']);
            $rank->proposed_rate_rank_wise = $number($row['proposedrate_rank_wise']);
            $rank->proposed_pay_rank_wise = $number($row['proposed_pay_rank_wise']);
            $rank->status = '1';
            $rank->create_by = Auth::id();
            $rank->update_by = '0';
            $rank->save();
        }
    }

    private function reportWithOfficer($id)
    {
        $data = DB::table('rec_reports')
            ->leftJoin('employees', 'rec_reports.investigationofficername', '=', 'employees.emp_id')
            ->select('rec_reports.*', 'employees.emp_id AS empid', 'employees.service_no', 'employees.emp_name_with_initial')
            ->where('rec_reports.id', $id)
            ->first();
        abort_if(!$data, 404, 'Rec Report not found');

        return $data;
    }

    private function childRows($table, $reportId)
    {
        return DB::table($table)
            ->where('rec_report_id', $reportId)
            ->whereIn('status', [1, 2])
            ->get();
    }

    private function rankName($jobTitleId)
    {
        // always return something, so the table columns never shift
        return isset(self::RANK_NAMES[$jobTitleId]) ? self::RANK_NAMES[$jobTitleId] : '-';
    }
}