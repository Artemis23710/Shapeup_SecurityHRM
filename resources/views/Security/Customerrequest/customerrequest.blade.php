@extends('layouts.app')

@section('content')

<main>
     <div class="page-header page-header-light bg-white shadow">
            <div class="container-fluid d-none d-sm-block shadow">
                @include('layouts.security_nav_bar')
            </div>
            <div class="container-fluid">
                <div class="page-header-content py-3 px-2">
                    <h1 class="page-header-title ">
                        <div class="page-header-icon"><i class="fa-light fa-building"></i></div>
                        <span>Authorized Cadre</span>
                    </h1>
                </div>
            </div>
        </div>
    <br>
    <div class="container-fluid">
        <div class="card">
            <div class="card-body p-0 p-2">
                <div class="row">
                    <div class="col-12">
                       
                        <button type="button" class="btn btn-outline-danger btn-sm fa-pull-right" name="special_request"
                            id="special_request" style="margin-left: 10px;"><i class="fas fa-plus mr-2"></i>Special
                            Request</button>
                        <button type="button" class="btn btn-outline-primary btn-sm fa-pull-right" name="create_record"
                            id="create_record"><i class="fas fa-plus mr-2"></i>New Request</button>
                
                        </div>
                    <div class="col-12" style="margin-bottom: 20px;">
                        <hr class="border-dark">
                        <button type="button" class="btn btn-outline-primary btn-sm fa-pull-right viewDocument"
                            name="viewpdf" id="viewpdf" style="margin-left: 10px;"><i class="fa fa-download"></i>Get
                            Document</button>

                    </div>
                    <div class="col-12">
                        <div class="center-block fix-width scroll-inner">
                            <table class="table table-striped table-bordered table-sm small nowrap display" style="width: 100%"
                                id="dataTable">
                                <thead>
                                    <tr>
                                        <th>#</th>
                                        <th>Client</th>
                                        <th>From Date</th>
                                        <th>To Date</th>
                                        <th>Branch</th>
                                        <th>Request Type</th>
                                        <th>Approvel Stage</th>
                                        <th class="text-right">Action</th>
                                    </tr>
                                </thead>
                                <tbody>
                                </tbody>
                            </table>
                        </div>

                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- normal request model --}}
    <div class="modal fade" id="formModal" data-backdrop="static" data-keyboard="false" tabindex="-1"
        aria-labelledby="staticBackdropLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-xl">
            <div class="modal-content">
                <div class="modal-header p-2">
                    <h5 class="modal-title" id="staticBackdropLabel"></h5>
                    <button type="button"  class="close" id="toggleFullscreen" aria-label="Close"> <i class="far fa-window-maximize"></i></button>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close" style="margin-left: 10px">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body">
                    <div class="row">
                        <div class="col-12">
                            <span id="form_result"></span>
                            <form method="post" id="formTitle" class="form-horizontal">
                                {{ csrf_field() }}
                                <div class="form-row mb-1">
                                    <div class="col-3">
                                        <label class="small font-weight-bold text-dark">Main Client*</label>
                                        <select name="customer" id="customer" class="form-control form-control-sm formtitleselect" style="width: 100%;"
                                            required>
                                            <option value="">Select Client</option>
                                            @foreach($customers as $customer)
                                            <option value="{{$customer->id}}">{{$customer->name}}</option>
                                            @endforeach
                                        </select>
                                    </div>

                                    <select hidden name="subcustomer" id="subcustomer"
                                        class="form-control form-control-sm">
                                        <option value="">Select Sub Client</option>
                                    </select>

                                    <div class="col-3">
                                        <label class="small font-weight-bold text-dark">Branch*</label>
                                        <select name="area" id="area" class="form-control form-control-sm formtitleselect" style="width: 100%;" required>
                                            <option value="">Select Branch</option>
                                        </select>
                                    </div>
                                    <div class="col-3">
                                        <label class="small font-weight-bold text-dark">From Date*</label>
                                        <input type="date" class="form-control form-control-sm" placeholder=""
                                            name="fromdate" id="fromdate" value="<?php echo date('Y-m-d') ?>" required>
                                    </div>
                                    <div class="col-3">
                                        <label class="small font-weight-bold text-dark">To Date*</label>
                                        <input type="date" class="form-control form-control-sm" placeholder=""
                                            name="todate" id="todate" value="<?php echo date('Y-m-d') ?>" required>
                                    </div>
                                    <input type="hidden" name="subregion_id" id="subregion_id">
                                </div>
                                <div class="form-row mb-1">
                                    <div class="col-4">
                                        <label class="small font-weight-bold text-dark">New Business*</label><br>
                                        <select name="newbusiness" id="newbusiness" class="form-control form-control-sm" >
                                            <option value="0">Select New Business</option>
                                            @foreach($newbusinessproposals as $newbusinessproposal)
                                            <option value="{{$newbusinessproposal->id}}">{{$newbusinessproposal->document_no}}</option>
                                            @endforeach
                                        </select>
                                    </div> 
                                    {{-- <div class="col-4">
                                        <label class="small font-weight-bold text-dark">Salary Date*</label>
                                        <input type="date" class="form-control form-control-sm" placeholder=""
                                            name="salarydate" id="salarydate" value="" required>
                                    </div>
                                    <div class="col-4">
                                        <label class="small font-weight-bold text-dark">Invoice  Date*</label>
                                        <input type="date" class="form-control form-control-sm" placeholder=""
                                            name="invoicedate" id="invoicedate" value="" required>
                                    </div> --}}
                                </div>
                                <hr>
                                <table class="table table-striped table-bordered table-sm small" id="tableorder">
                                    <thead>
                                        <tr>
                                            <th></th>
                                            <th>Shift Rate</th>
                                            <th>Salary Rate</th>
                                            <th>Extra OT Rate</th>
                                            @foreach($holidays as $holiday)
                                            <th colspan="2" id="{{$holiday->id}}" class="text-center">
                                                {{$holiday->name}}
                                            </th>
                                            @endforeach
                                        </tr>
                                        <tr>
                                            <th>Rank Assignment</th>
                                            <th></th>
                                            <th></th>
                                            <th></th>
                                            @foreach($holidays as $holiday)
                                            <th class="text-center">D</th>
                                            <th class="text-center">N</th>
                                            @endforeach
                                        </tr>
                                    </thead>
                                    <tbody id="tableorderbody">
                                        @foreach($titles as $title)
                                        <tr>
                                            <th  id="{{$title->id}}">
                                                {{$title->title}}
                                            </th>
                                            <td class="text-center">
                                                <input type="number" class="text-center rate-input"
                                                    jobtitle_id="{{$title->id}}"
                                                    style="width: 70px;border: none; background-color: transparent"
                                                    id="{{$title->id}}_shiftrate" name="{{$title->id}}_shiftrate"
                                                    value="">
                                            </td>
                                            <td>
                                                <input type="number" class="text-center rate-input salaryrate-input"
                                                    jobtitle_id="{{$title->id}}"
                                                    style="width: 70px;border: none; background-color: transparent"
                                                    id="{{$title->id}}_salaryrate" name="{{$title->id}}_salaryrate"
                                                    value="">
                                            </td>
                                            <td>
                                                <input type="number" class="text-center rate-input otrate-input"
                                                    jobtitle_id="{{$title->id}}"
                                                    style="width: 70px;border: none; background-color: transparent"
                                                    id="{{$title->id}}_otrate" name="{{$title->id}}_otrate"
                                                    value="">
                                            </td>
                                            @foreach($holidays as $holiday)
                                            <td class="text-center">
                                                <input type="number" class="text-center holiday-input"
                                                    jobtitle_id="{{$title->id}}" shift_id="2"
                                                    holiday_id="{{$holiday->id}}" data-holiday="{{$holiday->name}}"
                                                    data-time="day"
                                                    style="width: 55px;border: none; background-color: transparent"
                                                    id="{{$title->title}}{{$holiday->name}}_day"
                                                    name="{{$title->title}}{{$holiday->name}}_day" value="">
                                            </td>
                                            <td class="text-center">
                                                <input type="number" class="text-center holiday-input"
                                                    jobtitle_id="{{$title->id}}" shift_id="3"
                                                    holiday_id="{{$holiday->id}}" data-holiday="{{$holiday->name}}"
                                                    data-time="night"
                                                    style="width: 55px;border: none; background-color: transparent"
                                                    id="{{$title->title}}{{$holiday->name}}_night"
                                                    name="{{$title->title}}{{$holiday->name}}_night" value="">
                                            </td>
                                            @endforeach
                                        </tr>
                                        @endforeach
                                    </tbody>
                                    <tfoot>
                                        <tr style="font-weight: bold;font-size: 16px; background-color:#ffffbb">
                                            <td colspan="4">Total:</td>
                                            @foreach($holidays as $holiday)
                                            <th id="{{$holiday->name}}_daytotal" class="text-center requesttotal">0</th>
                                            <th id="{{$holiday->name}}_nighttotal" class="text-center requesttotal">0
                                            </th>
                                            @endforeach
                                        </tr>

                                        <tr class="line-break">
                                            <td colspan="5">&nbsp;</td>
                                        </tr>
                                        <tr style="font-weight: bold;background-color: darkseagreen;color: black;">
                                            <td colspan="4" class="text-left">Price Per Shift:</td>
                                            @foreach($holidays as $holiday)
                                            <th id="{{$holiday->name}}_daypricepershift"
                                                class="text-center pricepershift">0</th>
                                            <th id="{{$holiday->name}}_nightpricepershift"
                                                class="text-center pricepershift">0
                                            </th>
                                            @endforeach
                                        </tr>
                                        <tr style="font-weight: bold;background-color: darkseagreen;color: black;">
                                            <td colspan="4" class="text-left">Price Per Day:</td>
                                            @foreach($holidays as $holiday)
                                            <th></th>
                                            <th id="{{$holiday->name}}_priceperday" class="text-center priceperday">
                                                0
                                            </th>
                                            @endforeach
                                        </tr>
                                        <tr class="line-break">
                                            <td colspan="5">&nbsp;</td>
                                        </tr>
                                        <tr style="font-weight: bold;background-color: darkseagreen;color: black;">
                                            <td colspan="4" class="text-left">Cost Per Shift:</td>
                                            @foreach($holidays as $holiday)
                                            <th id="{{$holiday->name}}_daycostshift" class="text-center costshift">0
                                            </th>
                                            <th id="{{$holiday->name}}_nightcostshift"
                                                class="text-center costshift">0
                                            </th>
                                            @endforeach
                                        </tr>
                                        <tr style="font-weight: bold;background-color: darkseagreen;;color: black;">
                                            <td colspan="4" class="text-left">Cost Per Day:</td>
                                            @foreach($holidays as $holiday)
                                            <th></th>
                                            <th id="{{$holiday->name}}_costperday" class="text-center costperday">0
                                            </th>
                                            @endforeach
                                        </tr>
                                        <tr class="line-break">
                                            <td colspan="5">&nbsp;</td>
                                        </tr>
                                        <tr style="font-weight: bold;background-color: darkseagreen;color: black;">
                                            <td colspan="4" class="text-left">OT Rate Per Shift:</td>
                                            @foreach($holidays as $holiday)
                                            <th id="{{$holiday->name}}_dayotshift" class="text-center otshift">0
                                            </th>
                                            <th id="{{$holiday->name}}_nightotshift"
                                                class="text-center otshift">0
                                            </th>
                                            @endforeach
                                        </tr>
                                        <tr style="font-weight: bold;background-color: darkseagreen;;color: black;">
                                            <td colspan="4" class="text-left">OT Rate Per Day:</td>
                                            @foreach($holidays as $holiday)
                                            <th></th>
                                            <th id="{{$holiday->name}}_otperday" class="text-center otperday">0
                                            </th>
                                            @endforeach
                                        </tr>
                                    </tfoot>
                                </table>
                                <br>
                                <input name="submitBtn" type="submit" value="Save" id="submitBtn" class="d-none">

                                <div class="form-group mt-2">
                                    <button onclick="assignInputFieldValues()" type="button" name="btncreateorder"
                                        id="btncreateorder" class="btn btn-outline-primary btn-sm fa-pull-right px-4"><i
                                            class="fas fa-plus"></i>&nbsp;Create Request</button>

                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- edit normal request model --}}
    <div class="modal fade" id="formModal2" data-backdrop="static" data-keyboard="false" tabindex="-1"
        aria-labelledby="staticBackdropLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-xl">
            <div class="modal-content">
                <div class="modal-header p-2">
                    <h5 class="modal-title2" id="staticBackdropLabel"></h5>
                    <button type="button"  class="close" id="edit_toggleFullscreen" aria-label="Close"> <i class="far fa-window-maximize"></i></button>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close" style="margin-left: 10px">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body">
                    <div class="row">
                        <div class="col-12">
                            <span id="form_result2"></span>
                            <form method="post" id="formTitle2" class="form-horizontal">
                                {{ csrf_field() }}
                                <div class="form-row mb-1">
                                    <div class="col-3">
                                        <label class="small font-weight-bold text-dark">Main Client*</label>
                                        <select name="customer2" id="customer2" class="form-control form-control-sm formtitle2select" style="width: 100%;"
                                            required>
                                            <option value="">Select Client</option>
                                            @foreach($customers as $customer)
                                            <option value="{{$customer->id}}">{{$customer->name}}</option>
                                            @endforeach
                                        </select>
                                    </div>

                                    <select hidden name="subcustomer2" id="subcustomer2"
                                        class="form-control form-control-sm">
                                        <option value="">Select Sub Client</option>
                                    </select>

                                    <div class="col-3">
                                        <label class="small font-weight-bold text-dark">Branch*</label>
                                        <select name="area2" id="area2" class="form-control form-control-sm formtitle2select"  style="width: 100%;" required>
                                            <option value="">Select Branch</option>
                                        </select>
                                    </div>
                                    <div class="col-3">
                                        <label class="small font-weight-bold text-dark">From Date*</label>
                                        <input type="date" class="form-control form-control-sm" placeholder=""
                                            name="fromdate2" id="fromdate2" value="<?php echo date('Y-m-d') ?>"
                                            required>
                                    </div>
                                    <div class="col-3">
                                        <label class="small font-weight-bold text-dark">To Date*</label>
                                        <input type="date" class="form-control form-control-sm" placeholder=""
                                            name="todate2" id="todate2" value="<?php echo date('Y-m-d') ?>" required>
                                    </div>
                                    <input type="hidden" name="subregion_id2" id="subregion_id2">
                                </div>
                                {{-- <div class="form-row mb-1">
                                    <div class="col-3">
                                        <label class="small font-weight-bold text-dark">Salary Date*</label>
                                        <input type="date" class="form-control form-control-sm" placeholder=""
                                            name="salarydate2" id="salarydate2" value="" required>
                                    </div>
                                    <div class="col-3">
                                        <label class="small font-weight-bold text-dark">Invoice  Date*</label>
                                        <input type="date" class="form-control form-control-sm" placeholder=""
                                            name="invoicedate2" id="invoicedate2" value="" required>
                                    </div>
                                </div> --}}

                                <hr>
                                <table class="table table-striped table-bordered table-sm small" id="tableorder2">
                                    <thead>
                                        <tr>
                                            <th></th>
                                            <th>Shift Rate</th>
                                            <th>Salary Rate</th>
                                            <th>Extra OT Rate</th>
                                            @foreach($holidays as $holiday)
                                            <th colspan="2" id="{{$holiday->id}}" class="text-center">
                                                {{$holiday->name}}
                                            </th>
                                            @endforeach
                                        </tr>
                                        <tr>
                                            <th>Rank Assignment</th>
                                            <th></th>
                                            <th></th>
                                            <th></th>
                                            @foreach($holidays as $holiday)
                                            <th class="text-center">D</th>
                                            <th class="text-center">N</th>
                                            @endforeach
                                        </tr>
                                    </thead>
                                    <tbody id="requestdetaillist2">

                                    </tbody>
                                    <tfoot>
                                        <tr style="font-weight: bold;font-size: 16px; background-color:#ffffbb">
                                            <td colspan="4">Total:</td>
                                            @foreach($holidays as $holiday)
                                            <th id="{{$holiday->name}}_daytotal2" class="text-center requesttotal2">0
                                            </th>
                                            <th id="{{$holiday->name}}_nighttotal2" class="text-center requesttotal2">0
                                            </th>
                                            @endforeach
                                        </tr>
                                        <tr class="line-break">
                                            <td colspan="5">&nbsp;</td>
                                        </tr>
                                        <tr style="font-weight: bold;background-color: darkseagreen;color: black;">
                                            <td colspan="4" class="text-left">Price Per Shift:</td>
                                            @foreach($holidays as $holiday)
                                            <th id="{{$holiday->name}}_daypricepershift2"
                                                class="text-center pricepershift">0</th>
                                            <th id="{{$holiday->name}}_nightpricepershift2"
                                                class="text-center pricepershift">0
                                            </th>
                                            @endforeach
                                        </tr>
                                        <tr style="font-weight: bold;background-color: darkseagreen;color: black;">
                                            <td colspan="4" class="text-left">Price Per Day:</td>
                                            @foreach($holidays as $holiday)
                                            <th></th>
                                            <th id="{{$holiday->name}}_priceperday2" class="text-center priceperday">
                                                0
                                            </th>
                                            @endforeach
                                        </tr>
                                        <tr class="line-break">
                                            <td colspan="5">&nbsp;</td>
                                        </tr>
                                        <tr style="font-weight: bold;background-color: darkseagreen;color: black;">
                                            <td colspan="4" class="text-left">Cost Per Shift:</td>
                                            @foreach($holidays as $holiday)
                                            <th id="{{$holiday->name}}_daycostshift2" class="text-center costshift">0
                                            </th>
                                            <th id="{{$holiday->name}}_nightcostshift2"
                                                class="text-center costshift">0
                                            </th>
                                            @endforeach
                                        </tr>
                                        <tr style="font-weight: bold;background-color: darkseagreen;color: black;">
                                            <td colspan="4" class="text-left">Cost Per Day:</td>
                                            @foreach($holidays as $holiday)
                                            <th></th>
                                            <th id="{{$holiday->name}}_costperday2" class="text-center costperday">0
                                            </th>
                                            @endforeach
                                        </tr>
                                        <tr class="line-break">
                                            <td colspan="5">&nbsp;</td>
                                        </tr>
                                        <tr style="font-weight: bold;background-color: darkseagreen;color: black;">
                                            <td colspan="4" class="text-left">OT Rate Per Shift:</td>
                                            @foreach($holidays as $holiday)
                                            <th id="{{$holiday->name}}_dayotshift2" class="text-center otrateshift">0
                                            </th>
                                            <th id="{{$holiday->name}}_nightotshift2"
                                                class="text-center otrateshift">0
                                            </th>
                                            @endforeach
                                        </tr>
                                        <tr style="font-weight: bold;background-color: darkseagreen;color: black;">
                                            <td colspan="4" class="text-left">OT Rate Per Day:</td>
                                            @foreach($holidays as $holiday)
                                            <th></th>
                                            <th id="{{$holiday->name}}_otperday2" class="text-center otrateperday">0
                                            </th>
                                            @endforeach
                                        </tr>
                                    </tfoot>
                                </table>
                                <br>
                                <input name="submitBtn2" type="submit" value="Save" id="submitBtn2" class="d-none">
                                <div class="form-group mt-2">
                                    <button onclick="assignInputFieldValues2()" type="button" name="btncreateorder2"
                                        id="btncreateorder2"
                                        class="btn btn-outline-primary btn-sm fa-pull-right px-4"><i
                                            class="fas fa-plus"></i>&nbsp;Update Request</button>
                                    <input type="hidden" name="hidden_id2" id="hidden_id2">

                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="modal fade" id="confirmModal" data-backdrop="static" data-keyboard="false" tabindex="-1"
        aria-labelledby="staticBackdropLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-sm">
            <div class="modal-content">
                <div class="modal-header p-2">
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body">
                    <div class="row">
                        <div class="col text-center">
                            <h4 class="font-weight-normal">Are you sure you want to remove this data?</h4>
                        </div>
                    </div>
                </div>
                <div class="modal-footer p-2">
                    <button type="button" name="ok_button" id="ok_button" class="btn btn-danger px-3 btn-sm">OK</button>
                    <button type="button" class="btn btn-dark px-3 btn-sm" data-dismiss="modal">Cancel</button>
                </div>
            </div>
        </div>
    </div>

    <div class="modal fade" id="confirmModal2" data-backdrop="static" data-keyboard="false" tabindex="-1"
        aria-labelledby="staticBackdropLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-sm">
            <div class="modal-content">
                <div class="modal-header p-2">
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body">
                    <div class="row">
                        <div class="col text-center">
                            <h4 class="font-weight-normal">Are you sure you want to remove this data?</h4>
                        </div>
                    </div>
                </div>
                <div class="modal-footer p-2">
                    <button type="button" name="ok_button2" id="ok_button2"
                        class="btn btn-danger px-3 btn-sm">OK</button>
                    <button type="button" class="btn btn-dark px-3 btn-sm" data-dismiss="modal">Cancel</button>
                </div>
            </div>
        </div>
    </div>

    {{-- normal request approvel model --}}
    <div class="modal fade" id="approveconfirmModal" data-backdrop="static" data-keyboard="false" tabindex="-1"
        aria-labelledby="staticBackdropLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-xl">
            <div class="modal-content">
                <div class="modal-header p-2">
                    <h5 class="modal-title" id="staticBackdropLabel">Approve Authorized Cadre Details</h5>
                    <button type="button"  class="close" id="approvel_toggleFullscreen" aria-label="Close"> <i class="far fa-window-maximize"></i></button>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close" style="margin-left: 10px">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body">
                    <div class="row">
                        <div class="col-12">
                            <span id="form_result2"></span>
                            <form method="post" id="formTitle3" class="form-horizontal">
                                {{ csrf_field() }}
                                <div class="form-row mb-1">
                                    <div class="col-3">
                                        <label class="small font-weight-bold text-dark">Main Client*</label>
                                        <select name="app_customer" id="app_customer"
                                            class="form-control form-control-sm" required>
                                            <option value="">Select Client</option>
                                            @foreach($customers as $customer)
                                            <option value="{{$customer->id}}">{{$customer->name}}</option>
                                            @endforeach
                                        </select>
                                    </div>

                                    <select hidden name="app_subcustomer" id="app_subcustomer"
                                        class="form-control form-control-sm">
                                        <option value="">Select Sub Client</option>
                                        @foreach($subcustomer as $subcustomers)
                                        <option value="{{$subcustomers->id}}">{{$subcustomers->sub_name}}</option>
                                        @endforeach
                                    </select>

                                    <div class="col-3">
                                        <label class="small font-weight-bold text-dark">Branch*</label>
                                        <select name="app_area" id="app_area" class="form-control form-control-sm"
                                            required>
                                            <option value="">Select Branch</option>
                                            @foreach($areas as $area)
                                            <option value="{{$area->id}}">{{$area->branch_name}}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                    <div class="col-3">
                                        <label class="small font-weight-bold text-dark">From Date*</label>
                                        <input type="date" class="form-control form-control-sm" placeholder=""
                                            name="app_fromdate" id="app_fromdate" value="<?php echo date('Y-m-d') ?>"
                                            required>
                                    </div>
                                    <div class="col-3">
                                        <label class="small font-weight-bold text-dark">To Date*</label>
                                        <input type="date" class="form-control form-control-sm" placeholder=""
                                            name="app_todate" id="app_todate" value="<?php echo date('Y-m-d') ?>"
                                            required>
                                    </div>
                                    <input type="hidden" name="app_subregion_id" id="app_subregion_id">
                                </div>
                                {{-- <div class="form-row mb-1">
                                    <div class="col-3">
                                        <label class="small font-weight-bold text-dark">Salary Date*</label>
                                        <input type="date" class="form-control form-control-sm" placeholder=""
                                            name="app_salarydate" id="app_salarydate" value="" required disabled>
                                    </div>
                                    <div class="col-3">
                                        <label class="small font-weight-bold text-dark">Invoice  Date*</label>
                                        <input type="date" class="form-control form-control-sm" placeholder=""
                                            name="app_invoicedate" id="app_invoicedate" value="" required disabled>
                                    </div>
                                </div> --}}

                                <hr>
                                <table class="table table-striped table-bordered table-sm small" id="app_tableorder">
                                    <thead>
                                        <tr>
                                            <th></th>
                                            <th>Shift Rate</th>
                                            <th>Salary Rate</th>
                                            <th>Extra OT Rate</th>
                                            @foreach($holidays as $holiday)
                                            <th colspan="2" id="{{$holiday->id}}" class="text-center">
                                                {{$holiday->name}}
                                            </th>
                                            @endforeach
                                        </tr>
                                        <tr>
                                            <th>Rank Assignment</th>
                                            <th></th>
                                            <th></th>
                                            <th></th>
                                            @foreach($holidays as $holiday)
                                            <th class="text-center">D</th>
                                            <th class="text-center">N</th>
                                            @endforeach
                                        </tr>
                                    </thead>
                                    <tbody id="app_requestdetaillist">

                                    </tbody>
                                    <tfoot>
                                        <tr style="font-weight: bold;font-size: 16px; background-color:#ffffbb">
                                            <td colspan="4">Total:</td>
                                            @foreach($holidays as $holiday)
                                            <th id="{{$holiday->name}}_daytotal3"
                                                class="text-center approvelrequesttotal">0</th>
                                            <th id="{{$holiday->name}}_nighttotal3"
                                                class="text-center approvelrequesttotal">0</th>
                                            @endforeach
                                        </tr>
                                        <tr class="line-break">
                                            <td colspan="5">&nbsp;</td>
                                        </tr>
                                        <tr style="font-weight: bold;background-color: darkseagreen;color: black;">
                                            <td colspan="4" class="text-left">Price Per Shift:</td>
                                            @foreach($holidays as $holiday)
                                            <th id="{{$holiday->name}}_daypricepershift3"
                                                class="text-center pricepershift">0</th>
                                            <th id="{{$holiday->name}}_nightpricepershift3"
                                                class="text-center pricepershift">0
                                            </th>
                                            @endforeach
                                        </tr>
                                        <tr style="font-weight: bold;background-color: darkseagreen;color: black;">
                                            <td colspan="4" class="text-left">Price Per Day:</td>
                                            @foreach($holidays as $holiday)
                                            <th></th>
                                            <th id="{{$holiday->name}}_priceperday3" class="text-center priceperday">
                                                0
                                            </th>
                                            @endforeach
                                        </tr>
                                        <tr class="line-break">
                                            <td colspan="5">&nbsp;</td>
                                        </tr>
                                        <tr style="font-weight: bold;background-color: darkseagreen;color: black;">
                                            <td colspan="4" class="text-left">Cost Per Shift:</td>
                                            @foreach($holidays as $holiday)
                                            <th id="{{$holiday->name}}_daycostshift3" class="text-center costshift">0
                                            </th>
                                            <th id="{{$holiday->name}}_nightcostshift3"
                                                class="text-center costshift">0
                                            </th>
                                            @endforeach
                                        </tr>
                                        <tr style="font-weight: bold;background-color: darkseagreen;color: black;">
                                            <td colspan="4" class="text-left">Cost Per Day:</td>
                                            @foreach($holidays as $holiday)
                                            <th></th>
                                            <th id="{{$holiday->name}}_costperday3" class="text-center costperday">0
                                            </th>
                                            @endforeach
                                        </tr>
                                        <tr class="line-break">
                                            <td colspan="5">&nbsp;</td>
                                        </tr>
                                        <tr style="font-weight: bold;background-color: darkseagreen;color: black;">
                                            <td colspan="4" class="text-left">OT Per Shift:</td>
                                            @foreach($holidays as $holiday)
                                            <th id="{{$holiday->name}}_dayotshift3" class="text-center otshift">0
                                            </th>
                                            <th id="{{$holiday->name}}_nightotshift3"
                                                class="text-center otshift">0
                                            </th>
                                            @endforeach
                                        </tr>
                                        <tr style="font-weight: bold;background-color: darkseagreen;color: black;">
                                            <td colspan="4" class="text-left">OT Per Day:</td>
                                            @foreach($holidays as $holiday)
                                            <th></th>
                                            <th id="{{$holiday->name}}_otperday3" class="text-center otperday">0
                                            </th>
                                            @endforeach
                                        </tr>
                                    </tfoot>
                                </table>
                                <br>
                                <div class="modal-footer p-2">
                                    <button type="button" name="approve_button" id="approve_button"
                                        class="btn btn-warning px-3 btn-sm">Approve</button>
                                    <button type="button" class="btn btn-dark px-3 btn-sm"
                                        data-dismiss="modal">Cancel</button>
                                </div>
                                <input type="hidden" name="hidden_id" id="hidden_id" />
                                <input type="hidden" name="app_level" id="app_level" value="1" />
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- normal request view model --}}
    <div class="modal fade" id="viewModal" data-backdrop="static" data-keyboard="false" tabindex="-1"
        aria-labelledby="staticBackdropLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-xl">
            <div class="modal-content">
                <div class="modal-header p-2">
                    <h5 class="viewmodal-title" id="staticBackdropLabel">View Authorized Cadre Details</h5>
                    <button type="button"  class="close" id="view_toggleFullscreen" aria-label="Close"> <i class="far fa-window-maximize"></i></button>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close" style="margin-left: 10px">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body">
                    <div class="row">
                        <div class="col-12">
                            <span id="form_result2"></span>
                            <form method="post" id="formTitle3" class="form-horizontal">
                                {{ csrf_field() }}
                                <div class="form-row mb-1">
                                    <div class="col-3">
                                        <label class="small font-weight-bold text-dark">Main Client*</label>
                                        <select name="view_customer" id="view_customer"
                                            class="form-control form-control-sm" required disabled>
                                            <option value="">Select Client</option>
                                            @foreach($customers as $customer)
                                            <option value="{{$customer->id}}">{{$customer->name}}</option>
                                            @endforeach
                                        </select>
                                    </div>

                                    <select hidden name="view_subcustomer" id="view_subcustomer"
                                        class="form-control form-control-sm" disabled>
                                        <option value="">Select Sub Client</option>
                                        @foreach($subcustomer as $subcustomers)
                                        <option value="{{$subcustomers->id}}">{{$subcustomers->sub_name}}</option>
                                        @endforeach
                                    </select>

                                    <div class="col-3">
                                        <label class="small font-weight-bold text-dark">Branch*</label>
                                        <select name="view_area" id="view_area" class="form-control form-control-sm"
                                            required disabled>
                                            <option value="">Select Branch</option>
                                            @foreach($areas as $area)
                                            <option value="{{$area->id}}">{{$area->branch_name}}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                    <div class="col-3">
                                        <label class="small font-weight-bold text-dark">From Date*</label>
                                        <input type="date" class="form-control form-control-sm" placeholder=""
                                            name="view_fromdate" id="view_fromdate" value="<?php echo date('Y-m-d') ?>"
                                            required disabled>
                                    </div>
                                    <div class="col-3">
                                        <label class="small font-weight-bold text-dark">To Date*</label>
                                        <input type="date" class="form-control form-control-sm" placeholder=""
                                            name="view_todate" id="view_todate" value="<?php echo date('Y-m-d') ?>"
                                            required disabled>
                                    </div>
                                    <input type="hidden" name="view_subregion_id" id="view_subregion_id">
                                </div>
                                {{-- <div class="form-row mb-1">
                                    <div class="col-3">
                                        <label class="small font-weight-bold text-dark">Salary Date*</label>
                                        <input type="date" class="form-control form-control-sm" placeholder=""
                                            name="view_salarydate" id="view_salarydate" value="" required disabled>
                                    </div>
                                    <div class="col-3">
                                        <label class="small font-weight-bold text-dark">Invoice  Date*</label>
                                        <input type="date" class="form-control form-control-sm" placeholder=""
                                            name="view_invoicedate" id="view_invoicedate" value="" required disabled>
                                    </div>
                                </div> --}}

                                <hr>
                                <table class="table table-striped table-bordered table-sm small" id="view_tableorder">
                                    <thead>
                                        <tr>
                                            <th></th>
                                            <th>Shift Rate</th>
                                            <th>Salary Rate</th>
                                            <th>Extra OT Rate</th>
                                            @foreach($holidays as $holiday)
                                            <th colspan="2" id="{{$holiday->id}}" class="text-center">
                                                {{$holiday->name}}
                                            </th>
                                            @endforeach
                                        </tr>
                                        <tr>
                                            <th>Rank Assignment</th>
                                            <th></th>
                                            <th></th>
                                            <th></th>
                                            @foreach($holidays as $holiday)
                                            <th class="text-center">D</th>
                                            <th class="text-center">N</th>
                                            @endforeach
                                        </tr>
                                    </thead>
                                    <tbody id="view_requestdetaillist">

                                    </tbody>
                                    <tfoot>
                                        <tr style="font-weight: bold;font-size: 16px; background-color:#ffffbb">
                                            <td colspan="4">Total:</td>
                                            @foreach($holidays as $holiday)
                                            <th id="view_{{$holiday->name}}_daytotal"
                                                class="text-center viewrequesttotal">0</th>
                                            <th id="view_{{$holiday->name}}_nighttotal"
                                                class="text-center viewrequesttotal">0</th>
                                            @endforeach
                                        </tr>
                                        <tr class="line-break">
                                            <td style="padding-top: 5px" colspan="5">&nbsp;</td>
                                        </tr>
                                        <tr style="font-weight: bold;background-color: darkseagreen;color: black;">
                                            <td colspan="4" class="text-left">Price Per Shift:</td>
                                            @foreach($holidays as $holiday)
                                            <th id="view_{{$holiday->name}}_daypricepershift"
                                                class="text-center pricepershift">0</th>
                                            <th id="view_{{$holiday->name}}_nightpricepershift"
                                                class="text-center pricepershift">0
                                            </th>
                                            @endforeach
                                        </tr>
                                        <tr style="font-weight: bold;background-color: darkseagreen;color: black;">
                                            <td colspan="4" class="text-left">Price Per Day:</td>
                                            @foreach($holidays as $holiday)
                                            <th></th>
                                            <th id="view_{{$holiday->name}}_priceperday" class="text-center priceperday">
                                                0
                                            </th>
                                            @endforeach
                                        </tr>
                                        <tr class="line-break">
                                            <td colspan="5">&nbsp;</td>
                                        </tr>
                                        <tr style="font-weight: bold;background-color: darkseagreen;color: black;">
                                            <td colspan="4" class="text-left">Cost Per Shift:</td>
                                            @foreach($holidays as $holiday)
                                            <th id="view_{{$holiday->name}}_daycostshift" class="text-center costshift">0
                                            </th>
                                            <th id="view_{{$holiday->name}}_nightcostshift"
                                                class="text-center costshift">0
                                            </th>
                                            @endforeach
                                        </tr>
                                        <tr style="font-weight: bold;background-color: darkseagreen;color: black;">
                                            <td colspan="4" class="text-left">Cost Per Day:</td>
                                            @foreach($holidays as $holiday)
                                            <th></th>
                                            <th id="view_{{$holiday->name}}_costperday" class="text-center costperday">0
                                            </th>
                                            @endforeach
                                        </tr>
                                        <tr class="line-break">
                                            <td colspan="5">&nbsp;</td>
                                        </tr>
                                        <tr style="font-weight: bold;background-color: darkseagreen;color: black;">
                                            <td colspan="4" class="text-left">OT Rate Per Shift:</td>
                                            @foreach($holidays as $holiday)
                                            <th id="view_{{$holiday->name}}_dayotshift" class="text-center otrateshift">0
                                            </th>
                                            <th id="view_{{$holiday->name}}_nightotshift"
                                                class="text-center otrateshift">0
                                            </th>
                                            @endforeach
                                        </tr>
                                        <tr style="font-weight: bold;background-color: darkseagreen;color: black;">
                                            <td colspan="4" class="text-left">OT Rate Per Day:</td>
                                            @foreach($holidays as $holiday)
                                            <th></th>
                                            <th id="view_{{$holiday->name}}_otperday" class="text-center otrateperday">0
                                            </th>
                                            @endforeach
                                        </tr>
                                    </tfoot>
                                </table>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>



    {{-- special request model --}}
    <div class="modal fade" id="specialrequestformModal" data-backdrop="static" data-keyboard="false" tabindex="-1"
        aria-labelledby="staticBackdropLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-xl">
            <div class="modal-content">
                <div class="modal-header p-2">
                    <h5 class="specialrequestmodal-title" id="staticBackdropLabel">Create Special Authorized Cadre</h5>
                    <button type="button"  class="close" id="special_toggleFullscreen" aria-label="Close"> <i class="far fa-window-maximize"></i></button>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close" style="margin-left: 10px">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body">
                    <div class="row">
                        <div class="col-12">
                            <span id="form_result"></span>
                            <form method="post" id="special_formTitle" class="form-horizontal">
                                {{ csrf_field() }}
                                <div class="form-row mb-1">
                                    <div class="col-3">
                                        <label class="small font-weight-bold text-dark">Main Client*</label>
                                        <select name="speacial_customer" id="speacial_customer"
                                            class="form-control form-control-sm specialreqselect" style="width: 100%;" required>
                                            <option value="">Select Client</option>
                                            @foreach($customers as $customer)
                                            <option value="{{$customer->id}}">{{$customer->name}}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                    
                                    <select hidden name="speacial_subcustomer" id="speacial_subcustomer"
                                        class="form-control form-control-sm ">
                                        <option value="">Select Sub Client</option>
                                    </select>
                                    <div class="col-3">
                                        <label class="small font-weight-bold text-dark">Branch*</label>
                                        <select name="speacial_area" id="speacial_area"
                                            class="form-control form-control-sm specialreqselect" style="width: 100%;" required>
                                            <option value="">Select Branch</option>
                                        </select>
                                    </div>
                                    <div class="col-3">
                                        <label class="small font-weight-bold text-dark">From Date*</label>
                                        <input type="date" class="form-control form-control-sm" placeholder=""
                                            name="speacial_fromdate" id="speacial_fromdate"
                                            value="<?php echo date('Y-m-d') ?>" required>
                                    </div>
                                    <div class="col-3">
                                        <label class="small font-weight-bold text-dark">To Date*</label>
                                        <input type="date" class="form-control form-control-sm" placeholder=""
                                            name="speacial_todate" id="speacial_todate"
                                            value="<?php echo date('Y-m-d') ?>" required>
                                    </div>
                                    <input type="hidden" name="speacial_subregion_id" id="speacial_subregion_id">
                                </div>

                                <hr>
                                <table class="table table-striped table-bordered table-sm small"
                                    id="speacial_tableorder">
                                    <thead>
                                        <tr>
                                            <th></th>
                                            @foreach($specialholidays as $specialholiday)
                                            <th colspan="2" id="speacial_{{$specialholiday->id}}" class="text-center">
                                                {{$specialholiday->name}}
                                            </th>
                                            @endforeach
                                        </tr>
                                        <tr>
                                            <th>Rank Assignment</th>
                                            @foreach($specialholidays as $specialholiday)
                                            <th class="text-center">D</th>
                                            <th class="text-center">N</th>
                                            @endforeach
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach($titles as $title)
                                        <tr>
                                            <th id="speacial_{{$title->id}}">
                                                {{$title->title}}
                                            </th>
                                            @foreach($specialholidays as $specialholiday)
                                            <td class="text-center">
                                                <input type="number" class="text-center speacial_holiday-input"
                                                    speacial_jobtitle_id="{{$title->id}}" speacial_shift_id="2"
                                                    speacial_holiday_id="{{$specialholiday->id}}"
                                                    speacial_data-holiday="{{$specialholiday->name}}"
                                                    speacial_data-time="day"
                                                    style="width: 150px;border: none; background-color: transparent; margin-right:-72px;margin-left: -72px"
                                                    id="speacial_{{$title->title}}{{$specialholiday->name}}_day"
                                                    name="speacial_{{$title->title}}{{$specialholiday->name}}_day"
                                                    value="">
                                            </td>
                                            <td class="text-center">
                                                <input type="number" class="text-center speacial_holiday-input"
                                                    speacial_jobtitle_id="{{$title->id}}" speacial_shift_id="3"
                                                    speacial_holiday_id="{{$specialholiday->id}}"
                                                    speacial_data-holiday="{{$specialholiday->name}}"
                                                    speacial_data-time="night"
                                                    style="width: 150px;border: none; background-color: transparent; margin-right:-72px;margin-left: -72px"
                                                    id="speacial_{{$title->title}}{{$specialholiday->name}}_night"
                                                    name="speacial_{{$title->title}}{{$specialholiday->name}}_night"
                                                    value="">
                                            </td>
                                            @endforeach
                                        </tr>
                                        @endforeach
                                    </tbody>
                                    <tfoot>
                                        <tr style="font-weight: bold;font-size: 16px; background-color:#ffffbb">
                                            <td>Total:</td>
                                            @foreach($specialholidays as $specialholiday)
                                            <th id="speacial_{{$specialholiday->name}}_daytotal"
                                                class="text-center speacial_total">0</th>
                                            <th id="speacial_{{$specialholiday->name}}_nighttotal"
                                                class="text-center speacial_total">0</th>
                                            @endforeach
                                        </tr>
                                    </tfoot>
                                </table>
                                <br>
                                <input name="speacial_submitBtn" type="submit" value="Save" id="speacial_submitBtn"
                                    class="d-none">

                                <div class="form-group mt-2">
                                    <button onclick="speacial_assignInputFieldValues()" type="button"
                                        name="speacial_btncreateorder" id="speacial_btncreateorder"
                                        class="btn btn-outline-primary btn-sm fa-pull-right px-4"><i
                                            class="fas fa-plus"></i>&nbsp;Create Request</button>

                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- edit special model --}}
    <div class="modal fade" id="editspecialrequestformModal" data-backdrop="static" data-keyboard="false" tabindex="-1"
        aria-labelledby="staticBackdropLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-xl">
            <div class="modal-content">
                <div class="modal-header p-2">
                    <h5 class="editspecialrequestmodal-title" id="staticBackdropLabel">Edit Special Authorized Cadre
                    </h5>
                    <button type="button"  class="close" id="editspecial_toggleFullscreen" aria-label="Close"> <i class="far fa-window-maximize"></i></button>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close" style="margin-left: 10px">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body">
                    <div class="row">
                        <div class="col-12">
                            <span id="form_result"></span>
                            <form method="post" id="special_formTitle" class="form-horizontal">
                                {{ csrf_field() }}
                                <div class="form-row mb-1">
                                    <div class="col-3">
                                        <label class="small font-weight-bold text-dark">Main Client*</label>
                                        <select name="speacial_customer2" id="speacial_customer2"
                                            class="form-control form-control-sm editspecialselect" style="width: 100%;"required>
                                            <option value="">Select Client</option>
                                            @foreach($customers as $customer)
                                            <option value="{{$customer->id}}">{{$customer->name}}</option>
                                            @endforeach
                                        </select>
                                    </div>

                                    <select name="speacial_subcustomer2" id="speacial_subcustomer2"
                                        class="form-control form-control-sm">
                                        <option value="">Select Sub Client</option>
                                    </select>

                                    <div class="col-3">
                                        <label class="small font-weight-bold text-dark">Branch*</label>
                                        <select name="speacial_area2" id="speacial_area2"
                                            class="form-control form-control-sm editspecialselect" style="width: 100%;" required>
                                            <option value="">Select Branch</option>
                                        </select>
                                    </div>
                                    <div class="col-3">
                                        <label class="small font-weight-bold text-dark">From Date*</label>
                                        <input type="date" class="form-control form-control-sm" placeholder=""
                                            name="speacial_fromdate2" id="speacial_fromdate2"
                                            value="<?php echo date('Y-m-d') ?>" required>
                                    </div>
                                    <div class="col-3">
                                        <label class="small font-weight-bold text-dark">To Date*</label>
                                        <input type="date" class="form-control form-control-sm" placeholder=""
                                            name="speacial_todate2" id="speacial_todate2"
                                            value="<?php echo date('Y-m-d') ?>" required>
                                    </div>
                                    <input type="hidden" name="speacial_subregion_id2" id="speacial_subregion_id2">
                                </div>

                                <hr>
                                <table class="table table-striped table-bordered table-sm small"
                                    id="speacial_tableorder2">
                                    <thead>
                                        <tr>
                                            <th></th>
                                            @foreach($specialholidays as $specialholiday)
                                            <th colspan="2" id="speacial_{{$specialholiday->id}}2" class="text-center">
                                                {{$specialholiday->name}}
                                            </th>
                                            @endforeach
                                        </tr>
                                        <tr>
                                            <th>Rank Assignment</th>
                                            @foreach($specialholidays as $specialholiday)
                                            <th class="text-center">D</th>
                                            <th class="text-center">N</th>
                                            @endforeach
                                        </tr>
                                    </thead>
                                    <tbody id="speacial_requestdetaillist2">

                                    </tbody>
                                    <tfoot>
                                        <tr style="font-weight: bold;font-size: 16px; background-color:#ffffbb">
                                            <td>Total:</td>
                                            @foreach($specialholidays as $specialholiday)
                                            <th id="speacial_{{$specialholiday->name}}_daytotal2"
                                                class="text-center speacial_total2">0</th>
                                            <th id="speacial_{{$specialholiday->name}}_nighttotal2"
                                                class="text-center speacial_total2">0</th>
                                            @endforeach
                                        </tr>
                                    </tfoot>
                                </table>
                                <br>
                                <input name="speacial_submitBtn2" type="submit" value="Save" id="speacial_submitBtn2"
                                    class="d-none">

                                <div class="form-group mt-2">
                                    <button onclick="speacial_assignInputFieldValues2()" type="button"
                                        name="speacial_btncreateorder2" id="speacial_btncreateorder2"
                                        class="btn btn-outline-primary btn-sm fa-pull-right px-4"><i
                                            class="fas fa-plus"></i>&nbsp;Create Request</button>
                                </div>
                                <input type="hidden" name="speacial_hidden_id2" id="speacial_hidden_id2">
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- special request approvel model --}}
    <div class="modal fade" id="special_approveconfirmModal" data-backdrop="static" data-keyboard="false" tabindex="-1"
        aria-labelledby="staticBackdropLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-xl">
            <div class="modal-content">
                <div class="modal-header p-2">
                    <h5 class="special_modal-title" id="staticBackdropLabel">Approve Authorized Cadre Details</h5>
                    <button type="button"  class="close" id="specialapprovel_toggleFullscreen" aria-label="Close"> <i class="far fa-window-maximize"></i></button>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close" style="margin-left: 10px">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body">
                    <div class="row">
                        <div class="col-12">
                            <span id="form_result2"></span>
                            <form method="post" id="special_formTitle" class="form-horizontal">
                                {{ csrf_field() }}
                                <div class="form-row mb-1">
                                    <div class="col-3">
                                        <label class="small font-weight-bold text-dark">Main Client*</label>
                                        <select name="special_app_customer" id="special_app_customer"
                                            class="form-control form-control-sm" required>
                                            <option value="">Select Client</option>
                                            @foreach($customers as $customer)
                                            <option value="{{$customer->id}}">{{$customer->name}}</option>
                                            @endforeach
                                        </select>
                                    </div>

                                    <select hidden name="special_app_subcustomer" id="special_app_subcustomer"
                                        class="form-control form-control-sm">
                                        <option value="">Select Sub Client</option>
                                        @foreach($subcustomer as $subcustomers)
                                        <option value="{{$subcustomers->id}}">{{$subcustomers->sub_name}}</option>
                                        @endforeach
                                    </select>

                                    <div class="col-3">
                                        <label class="small font-weight-bold text-dark">Branch*</label>
                                        <select name="special_app_area" id="special_app_area"
                                            class="form-control form-control-sm" required>
                                            <option value="">Select Branch</option>
                                            @foreach($areas as $area)
                                            <option value="{{$area->id}}">{{$area->branch_name}}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                    <div class="col-3">
                                        <label class="small font-weight-bold text-dark">From Date*</label>
                                        <input type="date" class="form-control form-control-sm" placeholder=""
                                            name="special_app_fromdate" id="special_app_fromdate"
                                            value="<?php echo date('Y-m-d') ?>" required>
                                    </div>
                                    <div class="col-3">
                                        <label class="small font-weight-bold text-dark">To Date*</label>
                                        <input type="date" class="form-control form-control-sm" placeholder=""
                                            name="special_app_todate" id="special_app_todate"
                                            value="<?php echo date('Y-m-d') ?>" required>
                                    </div>
                                    <input type="hidden" name="special_app_subregion_id" id="special_app_subregion_id">
                                </div>
                                <hr>
                                <table class="table table-striped table-bordered table-sm small"
                                    id="special_app_tableorder">
                                    <thead>
                                        <tr>
                                            <th></th>
                                            @foreach($specialholidays as $holiday)
                                            <th colspan="2" id="{{$holiday->id}}" class="text-center">
                                                {{$holiday->name}}
                                            </th>
                                            @endforeach
                                        </tr>
                                        <tr>
                                            <th>Rank Assignment</th>
                                            @foreach($specialholidays as $holiday)
                                            <th class="text-center">D</th>
                                            <th class="text-center">N</th>
                                            @endforeach
                                        </tr>
                                    </thead>
                                    <tbody id="special_app_requestdetaillist">

                                    </tbody>
                                    <tfoot>
                                        <tr style="font-weight: bold;font-size: 16px; background-color:#ffffbb">
                                            <td>Total:</td>
                                            @foreach($specialholidays as $holiday)
                                            <th id="special_app_{{$holiday->name}}_daytotal"
                                                class="text-center special_approvelrequesttotal">0</th>
                                            <th id="special_app_{{$holiday->name}}_nighttotal"
                                                class="text-center special_approvelrequesttotal">0</th>
                                            @endforeach
                                        </tr>
                                    </tfoot>
                                </table>
                                <br>
                                <div class="modal-footer p-2">
                                    <button type="button" name="special_approve_button" id="special_approve_button"
                                        class="btn btn-warning px-3 btn-sm">Approve</button>
                                    <button type="button" class="btn btn-dark px-3 btn-sm"
                                        data-dismiss="modal">Cancel</button>
                                </div>
                                <input type="hidden" name="special_hidden_id" id="special_hidden_id" />
                                <input type="hidden" name="special_app_level" id="special_app_level" value="1" />
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- special request view model --}}
    <div class="modal fade" id="special_viewModal" data-backdrop="static" data-keyboard="false" tabindex="-1"
        aria-labelledby="staticBackdropLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-xl">
            <div class="modal-content">
                <div class="modal-header p-2">
                    <h5 class="special_viewmodal-title" id="staticBackdropLabel">View Authorized Cadre Details</h5>
                    <button type="button"  class="close" id="special_view_toggleFullscreen" aria-label="Close"> <i class="far fa-window-maximize"></i></button>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close" style="margin-left: 10px">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body">
                    <div class="row">
                        <div class="col-12">
                            <span id="form_result2"></span>
                            <form method="post" id="special_formTitle3" class="form-horizontal">
                                {{ csrf_field() }}
                                <div class="form-row mb-1">
                                    <div class="col-3">
                                        <label class="small font-weight-bold text-dark">Main Client*</label>
                                        <select name="special_view_customer" id="special_view_customer"
                                            class="form-control form-control-sm" required>
                                            <option value="">Select Client</option>
                                            @foreach($customers as $customer)
                                            <option value="{{$customer->id}}">{{$customer->name}}</option>
                                            @endforeach
                                        </select>
                                    </div>

                                    <select hidden name="special_view_subcustomer" id="special_view_subcustomer"
                                        class="form-control form-control-sm">
                                        <option value="">Select Sub Client</option>
                                        @foreach($subcustomer as $subcustomers)
                                        <option value="{{$subcustomers->id}}">{{$subcustomers->sub_name}}</option>
                                        @endforeach
                                    </select>

                                    <div class="col-3">
                                        <label class="small font-weight-bold text-dark">Branch*</label>
                                        <select name="special_view_area" id="special_view_area"
                                            class="form-control form-control-sm" required>
                                            <option value="">Select Branch</option>
                                            @foreach($areas as $area)
                                            <option value="{{$area->id}}">{{$area->branch_name}}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                    <div class="col-3">
                                        <label class="small font-weight-bold text-dark">From Date*</label>
                                        <input type="date" class="form-control form-control-sm" placeholder=""
                                            name="special_view_fromdate" id="special_view_fromdate"
                                            value="<?php echo date('Y-m-d') ?>" required>
                                    </div>
                                    <div class="col-3">
                                        <label class="small font-weight-bold text-dark">To Date*</label>
                                        <input type="date" class="form-control form-control-sm" placeholder=""
                                            name="special_view_todate" id="special_view_todate"
                                            value="<?php echo date('Y-m-d') ?>" required>
                                    </div>
                                    <input type="hidden" name="special_view_subregion_id"
                                        id="special_view_subregion_id">
                                </div>

                                <hr>
                                <table class="table table-striped table-bordered table-sm small"
                                    id="special_view_tableorder">
                                    <thead>
                                        <tr>
                                            <th></th>
                                            @foreach($specialholidays as $holiday)
                                            <th colspan="2" id="{{$holiday->id}}" class="text-center">
                                                {{$holiday->name}}
                                            </th>
                                            @endforeach
                                        </tr>
                                        <tr>
                                            <th>Rank Assignment</th>
                                            @foreach($specialholidays as $holiday)
                                            <th class="text-center">D</th>
                                            <th class="text-center">N</th>
                                            @endforeach
                                        </tr>
                                    </thead>
                                    <tbody id="special_view_requestdetaillist">

                                    </tbody>
                                    <tfoot>
                                        <tr style="font-weight: bold;font-size: 16px; background-color:#ffffbb">
                                            <td>Total:</td>
                                            @foreach($specialholidays as $holiday)
                                            <th id="special_view_{{$holiday->name}}_daytotal"
                                                class="text-center special_viewrequesttotal">0</th>
                                            <th id="special_view_{{$holiday->name}}_nighttotal"
                                                class="text-center special_viewrequesttotal">0</th>
                                            @endforeach
                                        </tr>
                                    </tfoot>
                                </table>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="modal fade" id="confirmModal3" data-backdrop="static" data-keyboard="false" tabindex="-1"
        aria-labelledby="staticBackdropLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-sm">
            <div class="modal-content">
                <div class="modal-header p-2">
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body">
                    <div class="row">
                        <div class="col text-center">
                            <h4 class="font-weight-normal">Are you sure you want to remove this data?</h4>
                        </div>
                    </div>
                </div>
                <div class="modal-footer p-2">
                    <button type="button" name="ok_button3" id="ok_button3"
                        class="btn btn-danger px-3 btn-sm">OK</button>
                    <button type="button" class="btn btn-dark px-3 btn-sm" data-dismiss="modal">Cancel</button>
                </div>
            </div>
        </div>
    </div>


    {{-- document view model --}}
    <div class="modal fade" id="document_viewModal" data-backdrop="static" data-keyboard="false" tabindex="-1"
        aria-labelledby="staticBackdropLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-xl">
            <div class="modal-content">
                <div class="modal-header p-2">
                    <h5 class="document_viewmodal-title" id="staticBackdropLabel">View Authorized Cadre Details</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body">
                    <div class="row">
                        <div class="col-12">
                            <span id="document_form_result2"></span>
                            <table class="table table-striped table-bordered table-sm small nowrap display"
                                id="tbldocument">
                                <thead>

                                    <tr>
                                        <th>#</th>
                                        <th>Client Name</th>
                                        <th>Branch Name</th>
                                        <th>VO Region</th>
                                        <th>Rank </th>
                                        <th>From Date</th>
                                        <th>To Date</th>
                                        <th>Week Days-Day</th>
                                        <th>Week Days-Night</th>
                                        <th>Saturdays-Day</th>
                                        <th>Saturdays-Night</th>
                                        <th>Sundays-Day</th>
                                        <th>Sundays-Night</th>
                                        <th>Holidays-Day</th>
                                        <th>Holidays-Night</th>
                                        <th>Special Days-Day</th>
                                        <th>Special Days-Night</th>
                                        <th>Special Assignment Days-Day</th>
                                        <th>Special Assignment Days-Night</th>
                                    </tr>
                                </thead>
                                <tbody id="tbldocumentbody"></tbody>
                                <tfoot>
                                    <tr>
                                        <th colspan="7"></th>
                                        <th id="weekday_day"></th>
                                        <th id="weekday_night"></th>
                                        <th id="saturday_day"></th>
                                        <th id="saturday_night"></th>
                                        <th id="sunday_day"></th>
                                        <th id="sunday_night"></th>
                                        <th id="holiday_day"></th>
                                        <th id="holiday_night"></th>
                                        <th id="specialday_day"></th>
                                        <th id="specialday_night"></th>
                                        <th id="specialassigmentday_day"></th>
                                        <th id="specialassigmentday_night"></th>
                                        <!-- <th></th> -->
                                    </tr>
                                </tfoot>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- Modal Area End -->
</main>

@endsection


@section('script')


<script>
    $(function () {
        $("#type").change(function () {
            if ($(this).val() == 1) {
                $("#select_date").show();
                $("#select_month").hide();
            } else if ($(this).val() == 2) {
                $("#select_month").show();
                $("#select_date").hide();
            }
        });
    });

    // Normal request Insert part
    var titleArrays = {};
    var rateArrays = {};
    function assignInputFieldValues() {
        $('.holiday-input').each(function () {
            var id = $(this).attr('id');
            var jobtitle_id = $(this).attr('jobtitle_id');
            var shift_id = $(this).attr('shift_id');
            var holiday_id = $(this).attr('holiday_id');
            var value = $(this).val();
            var title = id.split('_')[0];

            if (!titleArrays[title]) {
                titleArrays[title] = [];
            }

            if (value.trim() !== '') {
                var dataObject = {
                    id: id,
                    jobtitle: jobtitle_id,
                    shift: shift_id,
                    holiday: holiday_id,
                    value: value
                };
                titleArrays[title].push(dataObject);
            }
        });

        $('.rate-input').each(function () {
            var id = $(this).attr('id');
            var jobtitle_id = $(this).attr('jobtitle_id');
            var rate_type = id.split('_')[1]; // Extract 'shiftrate' or 'salaryrate'
            var value = $(this).val();
            var title = id.split('_')[0];
            if (!rateArrays[title]) {
                rateArrays[title] = [];
            }

                var dataObject = {
                    id: id,
                    jobtitle: jobtitle_id,
                    rateType: rate_type, // 'shiftrate' or 'salaryrate'
                    value: value
                };
                rateArrays[title].push(dataObject);

    });
    }

    // Normal request Edit part
    var titleArrays2 = {};
    var rateArrays2 = {};

    function assignInputFieldValues2() {
        $('.holiday-input2').each(function () {
            var id = $(this).attr('id');
            var jobtitle_id = $(this).attr('jobtitle_id2');
            var shift_id = $(this).attr('shift_id2');
            var holiday_id = $(this).attr('holiday_id2');
            var value = $(this).val();
            var title = id.split('_')[0];

            if (!titleArrays2[title]) {
                titleArrays2[title] = [];
            }

            if (value.trim() !== '') {
                var dataObject = {
                    id: id,
                    jobtitle: jobtitle_id,
                    shift: shift_id,
                    holiday: holiday_id,
                    value: value
                };
                titleArrays2[title].push(dataObject);
            }
        });

        $('.rate-input2').each(function () {
        var id = $(this).attr('id');
        var jobtitle_id = $(this).attr('jobtitle_id2');
        var rate_type = $(this).attr('rate_type2');
        var value = $(this).val();
        var title = id.split('_')[0];

        if (!rateArrays2[title]) {
            rateArrays2[title] = [];
        }

            var dataObject = {
                id: id,
                jobtitle: jobtitle_id,
                rateType: rate_type, // 'shiftrate' or 'salaryrate'
                value: value
            };
            rateArrays2[title].push(dataObject);

    });
    }

    // Special request Insert part
    var specialtitleArrays = {};

    function speacial_assignInputFieldValues() {
        $('.speacial_holiday-input').each(function () {
            var id = $(this).attr('id');
            var jobtitle_id = $(this).attr('speacial_jobtitle_id');
            var shift_id = $(this).attr('speacial_shift_id');
            var holiday_id = $(this).attr('speacial_holiday_id');
            var value = $(this).val();
            var title = id.split('_')[0];

            if (!specialtitleArrays[title]) {
                specialtitleArrays[title] = [];
            }

            if (value.trim() !== '') {
                var dataObject = {
                    id: id,
                    jobtitle: jobtitle_id,
                    shift: shift_id,
                    holiday: holiday_id,
                    value: value
                };
                specialtitleArrays[title].push(dataObject);
            }
        });
    }

    // Special request edit part
    var specialtitleArrays2 = {};

    function speacial_assignInputFieldValues2() {
        $('.speacial_holiday-input2').each(function () {
            var id = $(this).attr('id');
            var jobtitle_id = $(this).attr('speacial_jobtitle_id2');
            var shift_id = $(this).attr('speacial_shift_id2');
            var holiday_id = $(this).attr('speacial_holiday_id2');
            var value = $(this).val();
            var title = id.split('_')[0];

            if (!specialtitleArrays2[title]) {
                specialtitleArrays2[title] = [];
            }

            if (value.trim() !== '') {
                var dataObject = {
                    id: id,
                    jobtitle: jobtitle_id,
                    shift: shift_id,
                    holiday: holiday_id,
                    value: value
                };
                specialtitleArrays2[title].push(dataObject);
            }
        });
    }

    $(document).ready(function () {

        $("#authorizedcardelink").addClass('navbtnactive');
            $('#security_menu_link').addClass('active');

            $('.specialreqselect').select2({
			dropdownParent: $('#specialrequestformModal')
		      });

              $('.formtitleselect').select2({
			dropdownParent: $('#formModal')
		      });
              $('.formtitle2select').select2({
			dropdownParent: $('#formModal2')
		      });
              $('.editspecialselect').select2({
			dropdownParent: $('#editspecialrequestformModal')
		      });

        // $('#dataTable').DataTable({
        //     processing: true,
        //     serverSide: true,
        //     ajax: {
        //         url: "{!! route('displaycustomerrequest') !!}",
        //     },
        //     columns: [{
        //             data: 'id',
        //             name: 'customerrequests.id'
        //         }, // Assuming the customer request ID column is 'id'
        //         {
        //             data: 'customername',
        //             name: 'customername'
        //         }, // Assuming the customer name column is 'name'
        //         {
        //             data: 'fromdate',
        //             name: 'fromdate'
        //         },
        //         {
        //             data: 'todate',
        //             name: 'todate'
        //         },
        //         {
        //             data: 'branch_name',
        //             name: 'branch_name'
        //         }, // Assuming the subregion name column is 'subregion'
        //         {
        //             data: 'requeststatus',
        //             name: 'requeststatus',
        //             orderable: false,
        //             searchable: false,
        //             render: function (data, type, row) {
        //                 if (data == "Special") {
        //                     return '<div style="color: red;">' + data + '</div>';
        //                 } else {
        //                     return data;
        //                 }

        //             }
        //         },
        //         {
        //             data: 'action',
        //             name: 'action',
        //             orderable: false,
        //             searchable: false,
        //             render: function (data, type, row) {
        //                 return '<div style="text-align: right;">' + data + '</div>';
        //             }
        //         },
        //     ],
        //     "bDestroy": true,
        //     "order": [
        //         [2, "desc"]
        //     ]
        // });

        $('#dataTable').DataTable({
            "destroy": true,
            "processing": true,
            "serverSide": true,
            ajax: {
                url: scripturl + '/Security/authorizedcadrerlist.php',

                type: "POST", // you can use GET
                // data: {
                //     },

            },
            dom: "<'row'<'col-sm-5'B><'col-sm-2'l><'col-sm-5'f>>" + "<'row'<'col-sm-12'tr>>" +
                "<'row'<'col-sm-5'i><'col-sm-7'p>>",
            responsive: true,
            lengthMenu: [
                [10, 25, 50, -1],
                [10, 25, 50, 'All'],
            ],
            "buttons": [{
                    extend: 'csv',
                    className: 'btn btn-success btn-sm',
                    title: 'Authorized Cadre Header Details',
                    text: '<i class="fas fa-file-csv mr-2"></i> CSV',
                },
                {
                    extend: 'print',
                    title: 'Authorized Cadre Header Details',
                    className: 'btn btn-primary btn-sm',
                    text: '<i class="fas fa-print mr-2"></i> Print',
                    customize: function (win) {
                        $(win.document.body).find('table')
                            .addClass('compact')
                            .css('font-size', 'inherit');
                    },
                },
            ],
            "order": [
                [0, "desc"]
            ],
            "columns": [{
                    "data": "id",
                    "className": 'text-dark'
                },
                {
                    "data": "name",
                    "className": 'text-dark'
                },

                {
                    "data": "fromdate",
                    "className": 'text-dark'
                },
                {
                    "data": "todate",
                    "className": 'text-dark'
                },
                {
                    "data": "branch_name",
                    "className": 'text-dark'
                },
                {
                    "data": "requeststatus",
                    "className": 'text-dark',
                    "render": function (data, type, full) {
                        if (data == "Special") {
                            return '<div style="color: red;">' + data + '</div>';
                        } else {
                            return data;
                        }
                    }
                },
                {
                        "className": 'text-dark',
                        "data": null,
                        "render": function (data, type, full) {
                            if (full['approve_01'] == 1 && full['approve_02']==0 && full['approve_status']==0) {
                            return '<i style="color:#f4a100" class="fas fa-level-up-alt"></i>&nbsp;&nbsp 2nd Approvel';
                            } else if (full['approve_02'] == 1 && full['approve_status']==0) {
                                return '<i style="color:#00cfd5" class="fas fa-level-up-alt"></i>&nbsp;&nbsp 3rd Approvel';
                            } else if(full['approve_03']==1 && full['approve_status']==1) {
                                return '<i style="color:green" class="fas fa-check"></i>&nbsp;&nbsp All Approved';
                            }
                            else{
                                return '<i style="color:red" class="fas fa-level-up-alt"></i>&nbsp;&nbsp 1st Approvel';
                            }
                        }
                    },
                {
                    "targets": -1,
                    "className": 'text-right',
                    "data": null,
                    "render": function (data, type, full) {

                        var approvelevel = '';
                        var requesttype = '';
                        var button = '';

                        if (approvel01) {
                            if (full['approve_01'] == 0) {
                                if (full['requeststatus'] == "Normal") {
                                    button += ' <button name="appL1" id="' + full['id'] + '" class="appL1 btn btn-outline-danger btn-sm" type="submit"><i class="fas fa-level-up-alt"></i></button>';
                                } else {
                                    button += ' <button name="special_appL1" id="' + full['id'] + '" class="special_appL1 btn btn-outline-danger btn-sm" type="submit"><i class="fas fa-level-up-alt"></i></button>';
                                }
                            }
                        }
                        if (approvel02) {
                            if (full['approve_01'] == 1 && full['approve_02']==0) {
                                if (full['requeststatus'] == "Normal") {
                                    button += ' <button name="appL2" id="' + full['id'] + '" class="appL2 btn btn-outline-warning btn-sm" type="submit"><i class="fas fa-level-up-alt"></i></button>';
                                } else {
                                    button += ' <button name="special_appL2" id="' + full['id'] + '" class="special_appL2 btn btn-outline-warning btn-sm" type="submit"><i class="fas fa-level-up-alt"></i></button>';
                                }
                            }
                        }
                        if (approvel03) {
                            if (full['approve_02'] == 1 && full['approve_03']==0) {
                                if (full['requeststatus'] == "Normal") {
                                    button += ' <button name="appL3" id="' + full['id'] + '" class="appL3 btn btn-outline-info btn-sm" type="submit"><i class="fas fa-level-up-alt"></i></button>';
                                } else {
                                    button += ' <button name="special_appL3" id="' + full['id'] + '" class="special_appL3 btn btn-outline-info btn-sm" type="submit"><i class="fas fa-level-up-alt"></i></button>';
                                }
                            }
                        }
                        if (editcheck) {
                            if (full['approve_03']==1) {
                                if (full['requeststatus'] == "Normal") {
                                    button += ' <button name="view" id="' + full['id'] + '" class="view btn btn-outline-secondary btn-sm" type="submit"><i class="fas fa-eye"></i></button>';
                                } else {
                                    button += ' <button name="specialview" id="' + full['id'] + '" class="specialview btn btn-outline-secondary btn-sm" type="submit"><i class="fas fa-eye"></i></button>';
                                }
                            }
                        }
                        if (editcheck) {
                                if (full['requeststatus'] == "Normal") {
                                    button += ' <button name="edit" id="' + full['id'] + '" class="edit btn btn-outline-primary btn-sm" type="submit"><i class="fas fa-pencil-alt"></i></button>';
                                } else {
                                    button += ' <button name="specialedit" id="' + full['id'] + '" class="specialedit btn btn-outline-primary btn-sm" type="submit"><i class="fas fa-pencil-alt"></i></button>';
                                }
                        }
                        if (statuscheck) {
                                if (full['status'] == 1) {
                                    button += ' <a href="customerrequeststatus/' + full['id'] + '/2 " onclick="return deactive_confirm()" target="_self" class="btn btn-outline-success btn-sm mr-1 "><i class="fas fa-check"></i></a>';
                                } else {
                                    button += '&nbsp;<a href="customerrequeststatus/' + full['id'] + '/1 "  onclick="return active_confirm()" target="_self" class="btn btn-outline-warning btn-sm mr-1 "><i class="fas fa-times"></i></a>';
                                }
                        }
                        if (deletecheck) {
                            button += ' <button name="delete" id="' + full['id'] + '" newbusiness_id="' + full['newbusiness_id'] + '" class="delete btn btn-outline-danger btn-sm"><i class="far fa-trash-alt"></i></button>';
                        }

                        return button;
                    }
                }
            ],
            drawCallback: function (settings) {
                $('[data-toggle="tooltip"]').tooltip();
            }
        });

        // normal request model popup
        $('#create_record').click(function () {
            $('.modal-title').text('Create Authorized Cadre');
            $('#action_button').html('Add');
            $('#action').val('Add');
            $('#form_result').html('');

            $('#formModal').modal('show');
        });

        // special request model popup
        $('#special_request').click(function () {
            $('#specialrequestformModal').modal('show');
        });


        // normal requset insert
        $('#btncreateorder').click(function () {

            var customer = $('#customer').val();
            var subcustomer = $('#subcustomer').val();
            var area = $('#area').val();
            var fromdate = $('#fromdate').val();
            var todate = $('#todate').val();
            var subregion_id = $('#subregion_id').val();
            var newbusiness = $('#newbusiness').val();
            // var salarydate = $('#salarydate').val();
            // var invoicedate = $('#invoicedate').val();


            if (customer == '' || area == '' || fromdate == '' || todate == '') {

                $("#submitBtn").click();
                titleArrays = {};
                rateArrays={};
            } else {
                $('#btncreateorder').prop('disabled', true).html(
                    '<i class="fas fa-plus"></i> Create Order');
                    // console.log(titleArrays,rateArrays);
                $.ajax({
                    method: "POST",
                    dataType: "json",
                    data: {
                        _token: '{{ csrf_token() }}',
                        DetailsArrays: titleArrays,
                        RateArrays: rateArrays,
                        customer: customer,
                        subcustomer: subcustomer,
                        area: area,
                        fromdate: fromdate,
                        todate: todate,
                        subregion_id: subregion_id,
                        newbusiness:newbusiness
                        // salarydate:salarydate,
                        // invoicedate:invoicedate

                    },
                    url: "{{ route('insert') }}",
                    success: function (result) {
                        if (result.status == 1) {
                            location.reload();
                            $('#formModal').modal('hide');
                        }
                        else if(result.status == 2){
                            $('#btncreateorder').prop('disabled', false).html(
                    '<i class="fas fa-plus"></i> Create Order');
                    alert(result.message);
                    titleArrays = {};
                    rateArrays={};
                        }
                        action(result.action);
                    }
                });
            }
        });

        // request update
        $('#btncreateorder2').click(function () {

            var customer = $('#customer2').val();
            var subcustomer = $('#subcustomer2').val();
            var area = $('#area2').val();
            var fromdate = $('#fromdate2').val();
            var todate = $('#todate2').val();
            var subregion_id = $('#subregion_id2').val();
            var hidden_id = $('#hidden_id2').val();
            // var salarydate = $('#salarydate2').val();
            // var invoicedate = $('#invoicedate2').val();

            if (customer == '' || area == '' || fromdate == '' || todate == '') {

                $("#submitBtn2").click();
                titleArrays2 = {};
                rateArrays2={};
            } else {
                $('#btncreateorder2').prop('disabled', true).html(
                    '<i class="fas fa-circle-notch fa-spin mr-2"></i> Updating');
                    // console.log(rateArrays2);
                $.ajax({
                    method: "POST",
                    dataType: "json",
                    data: {
                        _token: '{{ csrf_token() }}',
                        DetailsArrays: titleArrays2,
                        RateArrays: rateArrays2,
                        customer: customer,
                        subcustomer: subcustomer,
                        area: area,
                        fromdate: fromdate,
                        todate: todate,
                        hidden_id: hidden_id,
                        subregion_id: subregion_id
                        // salarydate:salarydate,
                        // invoicedate:invoicedate

                    },
                    url: "{{ route('customerrequestupdate') }}",
                    success: function (result) {
                        if (result.status == 1) {
                            location.reload();
                            $('#formModal2').modal('hide');
                        }
                    }
                });
            }

        });


        // special request insert
        $('#speacial_btncreateorder').click(function () {

            var customer = $('#speacial_customer').val();
            var subcustomer = $('#speacial_subcustomer').val();
            var area = $('#speacial_area').val();
            var fromdate = $('#speacial_fromdate').val();
            var todate = $('#speacial_todate').val();
            var subregion_id = $('#speacial_subregion_id').val();

            if (customer == '' || area == '' || fromdate == '' || todate == '') {

                $("#speacial_submitBtn").click();
                specialtitleArrays = {};
            } else {
                $('#speacial_btncreateorder').prop('disabled', true).html(
                    '<i class="fas fa-circle-notch fa-spin mr-2"></i> Create special request');


                $.ajax({
                    method: "POST",
                    dataType: "json",
                    data: {
                        _token: '{{ csrf_token() }}',
                        DetailsArrays: specialtitleArrays,
                        customer: customer,
                        subcustomer: subcustomer,
                        area: area,
                        fromdate: fromdate,
                        todate: todate,
                        subregion_id: subregion_id,

                    },
                    url: "{{ route('specialrequestinsert') }}",
                    success: function (result) {
                        if (result.status == 1) {
                            location.reload();
                            $('#specialrequestformModal').modal('hide');
                        }
                        action(result.action);
                    }
                });
            }
        });

        // Special request update
        $('#speacial_btncreateorder2').click(function () {

            var customer = $('#speacial_customer2').val();
            var subcustomer = $('#speacial_subcustomer2').val();
            var area = $('#speacial_area2').val();
            var fromdate = $('#speacial_fromdate2').val();
            var todate = $('#speacial_todate2').val();
            var subregion_id = $('#speacial_subregion_id2').val();
            var hidden_id = $('#speacial_hidden_id2').val();

            if (customer == '' || area == '' || fromdate == '' || todate == '') {

                $("#speacial_submitBtn2").click();
                specialtitleArrays2 = {};
            } else {
                $('#speacial_btncreateorder2').prop('disabled', true).html(
                    '<i class="fas fa-circle-notch fa-spin mr-2"></i> Update Special');


                $.ajax({
                    method: "POST",
                    dataType: "json",
                    data: {
                        _token: '{{ csrf_token() }}',
                        DetailsArrays: specialtitleArrays2,
                        customer: customer,
                        subcustomer: subcustomer,
                        area: area,
                        fromdate: fromdate,
                        todate: todate,
                        hidden_id: hidden_id,
                        subregion_id: subregion_id,
                        // stafflist: stafflist,

                    },
                    url: "{{ route('customerspecialrequestupdate') }}",
                    success: function (result) {
                        if (result.status == 1) {
                            location.reload();
                            $('#editspecialrequestformModal').modal('hide');
                        }
                    }
                });
            }
        });

        // request edit part
        $(document).on('click', '.edit', function () {
            var id = $(this).attr('id');
            $('#hidden_id2').val(id);

            $('#form_result').html('');
            $.ajaxSetup({
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                }
            })

            $.ajax({
                url: '{!! route("customerrequestedit") !!}',
                type: 'POST',
                dataType: "json",
                data: {
                    id: id
                },
                success: function (data) {
                    $('#customer2').val(data.result.mainData.customer_id);
                    getbranchandsubcustomerEdit(data.result.mainData.customer_id, data
                        .result.mainData.subcustomer_id, data.result.mainData
                        .customerbranch_id);
                    $('#fromdate2').val(data.result.mainData.fromdate);
                    $('#todate2').val(data.result.mainData.todate);
                    $('#subregion_id2').val(data.result.mainData.subregion_id);
                    // $('#salarydate2').val(data.result.mainData.salarydate);
                    // $('#invoicedate2').val(data.result.mainData.invoicedate);
                    $('#requestdetaillist2').html(data.result.requestdata);
                    calculateTotal2()

                    $('#hidden_id2').val(id);
                    $('.modal-title2').text('Edit Authorized Cadre');
                    $('#btncreateorder2').html('Update');
                    $('#formModal2').modal('show');


                }
            })


        });

        // special request edit part
        $(document).on('click', '.specialedit', function () {
            var id = $(this).attr('id');
            $('#speacial_hidden_id2').val(id);

            $.ajaxSetup({
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                }
            })

            $.ajax({
                url: '{!! route("specialcustomerrequestedit") !!}',
                type: 'POST',
                dataType: "json",
                data: {
                    id: id
                },
                success: function (data) {
                    $('#speacial_customer2').val(data.result.mainData.customer_id);
                    getbranchandsubcustomerspecialEdit(data.result.mainData.customer_id,
                        data
                        .result.mainData.subcustomer_id, data.result.mainData
                        .customerbranch_id);
                    $('#speacial_fromdate2').val(data.result.mainData.fromdate);
                    $('#speacial_todate2').val(data.result.mainData.todate);
                    $('#speacial_subregion_id2').val(data.result.mainData.subregion_id);
                    $('#speacial_requestdetaillist2').html(data.result.requestdata);
                    speacial_calculateTotal2();

                    $('#speacial_hidden_id2').val(id);
                    $('#speacial_btncreateorder2').html('Update');
                    $('#editspecialrequestformModal').modal('show');

                }
            })


        });


        // Customer Delete 
        var customerrequest_id;
        var newbusiness_id;
        $(document).on('click', '.delete', function () {
            customerrequest_id = $(this).attr('id');
            newbusiness_id = $(this).attr('newbusiness_id');
            $('#confirmModal').modal('show');

        });

        $('#ok_button').click(function () {

            $.ajaxSetup({
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                }
            })
            $.ajax({
                url: '{!! route("delete") !!}',
                type: 'POST',
                data: {
                    id: customerrequest_id,
                    newbusiness_id:newbusiness_id
                },
                success: function (res) {
                    setTimeout(function () {
                        $('#confirmModal').modal('hide');
                        $('#dataTable').DataTable().ajax.reload();
                        // s('Data Deleted');
                    }, 2000);
                    location.reload()
                },
                error: function (res) {
                    // alert(data);
                }
            });
        });


        // normal request approvel part
        // approve model
        var id_approve;
        // approve level 01 
        $(document).on('click', '.appL1', function () {
            id_approve = $(this).attr('id');
            $.ajaxSetup({
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                }
            })

            $.ajax({
                url: '{!! route("customerrequestapprovel_details") !!}',
                type: 'POST',
                dataType: "json",
                data: {
                    id: id_approve
                },
                success: function (data) {
                    $('#app_customer').val(data.result.mainData.customer_id);
                    $('#app_subcustomer').val(data.result.mainData.subcustomer_id);
                    $('#app_area').val(data.result.mainData.customerbranch_id);
                    $('#app_fromdate').val(data.result.mainData.fromdate);
                    $('#app_todate').val(data.result.mainData.todate);
                    $('#app_shift').val(data.result.mainData.shift_id);
                    // $('#app_salarydate').val(data.result.mainData.salarydate);
                    // $('#app_invoicedate').val(data.result.mainData.invoicedate);
                    $('#app_requestdetaillist').html(data.result.requestdata);
                    calculateTotal3()

                    $('#hidden_id').val(id_approve);
                    $('#app_level').val('1');
                    $('#approveconfirmModal').modal('show');

                }
            })


        });

        // approve level 02 
        $(document).on('click', '.appL2', function () {
            id_approve = $(this).attr('id');
            $.ajaxSetup({
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                }
            })

            $.ajax({
                url: '{!! route("customerrequestapprovel_details") !!}',
                type: 'POST',
                dataType: "json",
                data: {
                    id: id_approve
                },
                success: function (data) {
                    $('#app_customer').val(data.result.mainData.customer_id);
                    $('#app_subcustomer').val(data.result.mainData.subcustomer_id);
                    $('#app_area').val(data.result.mainData.customerbranch_id);
                    $('#app_fromdate').val(data.result.mainData.fromdate);
                    $('#app_todate').val(data.result.mainData.todate);
                    $('#app_shift').val(data.result.mainData.shift_id);
                    // $('#app_salarydate').val(data.result.mainData.salarydate);
                    // $('#app_invoicedate').val(data.result.mainData.invoicedate);
                    $('#app_requestdetaillist').html(data.result.requestdata);
                    calculateTotal3();

                    $('#hidden_id').val(id_approve);
                    $('#app_level').val('2');
                    $('#approveconfirmModal').modal('show');

                }
            })


        });

        // approve level 03 
        $(document).on('click', '.appL3', function () {
            id_approve = $(this).attr('id');
            $.ajaxSetup({
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                }
            })

            $.ajax({
                url: '{!! route("customerrequestapprovel_details") !!}',
                type: 'POST',
                dataType: "json",
                data: {
                    id: id_approve
                },
                success: function (data) {
                    $('#app_customer').val(data.result.mainData.customer_id);
                    $('#app_subcustomer').val(data.result.mainData.subcustomer_id);
                    $('#app_area').val(data.result.mainData.customerbranch_id);
                    $('#app_fromdate').val(data.result.mainData.fromdate);
                    $('#app_todate').val(data.result.mainData.todate);
                    $('#app_shift').val(data.result.mainData.shift_id);
                    // $('#app_salarydate').val(data.result.mainData.salarydate);
                    // $('#app_invoicedate').val(data.result.mainData.invoicedate);
                    $('#app_requestdetaillist').html(data.result.requestdata);
                    calculateTotal3();

                    $('#hidden_id').val(id_approve);
                    $('#app_level').val('3');
                    $('#approveconfirmModal').modal('show');

                }
            })

        });


        // special request approvel part
        // approve model
        var id_approve_special;
        // approve level 01 
        $(document).on('click', '.special_appL1', function () {
            id_approve_special = $(this).attr('id');
            $.ajaxSetup({
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                }
            })

            $.ajax({
                url: '{!! route("customersprequestapprovel_details") !!}',
                type: 'POST',
                dataType: "json",
                data: {
                    id: id_approve_special
                },
                success: function (data) {
                    $('#special_app_customer').val(data.result.mainData.customer_id);
                    $('#special_app_subcustomer').val(data.result.mainData.subcustomer_id);
                    $('#special_app_area').val(data.result.mainData.customerbranch_id);
                    $('#special_app_fromdate').val(data.result.mainData.fromdate);
                    $('#special_app_todate').val(data.result.mainData.todate);
                    $('#special_app_shift').val(data.result.mainData.shift_id);
                    $('#special_app_requestdetaillist').html(data.result.requestdata);
                    speacial_calculateTotal3()

                    $('#special_hidden_id').val(id_approve_special);
                    $('#special_app_level').val('1');
                    $('#special_approveconfirmModal').modal('show');

                }
            })


        });

        // approve level 02 
        $(document).on('click', '.special_appL2', function () {
            id_approve_special = $(this).attr('id');
            $.ajaxSetup({
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                }
            })

            $.ajax({
                url: '{!! route("customersprequestapprovel_details") !!}',
                type: 'POST',
                dataType: "json",
                data: {
                    id: id_approve_special
                },
                success: function (data) {
                    $('#special_app_customer').val(data.result.mainData.customer_id);
                    $('#special_app_subcustomer').val(data.result.mainData.subcustomer_id);
                    $('#special_app_area').val(data.result.mainData.customerbranch_id);
                    $('#special_app_fromdate').val(data.result.mainData.fromdate);
                    $('#special_app_todate').val(data.result.mainData.todate);
                    $('#special_app_shift').val(data.result.mainData.shift_id);
                    $('#special_app_requestdetaillist').html(data.result.requestdata);
                    speacial_calculateTotal3();

                    $('#special_hidden_id').val(id_approve_special);
                    $('#special_app_level').val('2');
                    $('#special_approveconfirmModal').modal('show');

                }
            })


        });

        // approve level 03 
        $(document).on('click', '.special_appL3', function () {
            id_approve_special = $(this).attr('id');
            $.ajaxSetup({
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                }
            })

            $.ajax({
                url: '{!! route("customersprequestapprovel_details") !!}',
                type: 'POST',
                dataType: "json",
                data: {
                    id: id_approve_special
                },
                success: function (data) {
                    $('#special_app_customer').val(data.result.mainData.customer_id);
                    $('#special_app_subcustomer').val(data.result.mainData.subcustomer_id);
                    $('#special_app_area').val(data.result.mainData.customerbranch_id);
                    $('#special_app_fromdate').val(data.result.mainData.fromdate);
                    $('#special_app_todate').val(data.result.mainData.todate);
                    $('#special_app_shift').val(data.result.mainData.shift_id);
                    $('#special_app_requestdetaillist').html(data.result.requestdata);
                    speacial_calculateTotal3();

                    $('#special_hidden_id').val(id_approve_special);
                    $('#special_app_level').val('3');
                    $('#special_approveconfirmModal').modal('show');

                }
            })


        });

        // View normal request
        $(document).on('click', '.view', function () {
            id_approve = $(this).attr('id');
            $.ajaxSetup({
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                }
            })

            $.ajax({
                url: '{!! route("customerrequestapprovel_details") !!}',
                type: 'POST',
                dataType: "json",
                data: {
                    id: id_approve
                },
                success: function (data) {
                    $('#view_customer').val(data.result.mainData.customer_id);
                    $('#view_subcustomer').val(data.result.mainData.subcustomer_id);
                    $('#view_area').val(data.result.mainData.customerbranch_id);
                    $('#view_fromdate').val(data.result.mainData.fromdate);
                    $('#view_todate').val(data.result.mainData.todate);
                    $('#view_shift').val(data.result.mainData.shift_id);
                    // $('#view_salarydate').val(data.result.mainData.salarydate);
                    // $('#view_invoicedate').val(data.result.mainData.invoicedate);
                    $('#view_requestdetaillist').html(data.result.requestdata);
                    calculateTotal4();

                    $('#viewModal').modal('show');

                }
            })
        });

        // View special request
        $(document).on('click', '.specialview', function () {
            id_approve_special = $(this).attr('id');
            $.ajaxSetup({
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                }
            })

            $.ajax({
                url: '{!! route("customersprequestapprovel_details") !!}',
                type: 'POST',
                dataType: "json",
                data: {
                    id: id_approve_special
                },
                success: function (data) {
                    $('#special_view_customer').val(data.result.mainData.customer_id);
                    $('#special_view_subcustomer').val(data.result.mainData.subcustomer_id);
                    $('#special_view_area').val(data.result.mainData.customerbranch_id);
                    $('#special_view_fromdate').val(data.result.mainData.fromdate);
                    $('#special_view_todate').val(data.result.mainData.todate);
                    $('#special_view_shift').val(data.result.mainData.shift_id);
                    $('#special_view_requestdetaillist').html(data.result.requestdata);
                    speacial_calculateTotal4();

                    $('#special_viewModal').modal('show');

                }
            })
        });

        //document view
        $(document).on('click', '.viewDocument', function () {
            $('#document_viewModal').modal('show');
            detailstable();

        });




        // normal request approvel
        $('#approve_button').click(function () {
            var id_hidden = $('#hidden_id').val();
            var applevel = $('#app_level').val();
            $.ajaxSetup({
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                }
            })
            $.ajax({
                url: '{!! route("customerrequestapprove") !!}',
                type: 'POST',
                dataType: "json",
                data: {
                    id: id_hidden,
                    applevel: applevel
                },
                success: function (data) { //alert(data);
                    setTimeout(function () {
                        $('#approveconfirmModal').modal('hide');
                        $('#dataTable').DataTable().ajax.reload();
                        // alert('Data Approved');
                    }, 500);
                    location.reload()
                }
            })
        });

        // special request approvel
        $('#special_approve_button').click(function () {
            var id_hidden = $('#special_hidden_id').val();
            var applevel = $('#special_app_level').val();
            $.ajaxSetup({
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                }
            })
            $.ajax({
                url: '{!! route("customerrequestapprove") !!}',
                type: 'POST',
                dataType: "json",
                data: {
                    id: id_hidden,
                    applevel: applevel
                },
                success: function (data) { //alert(data);
                    setTimeout(function () {
                        $('#special_approveconfirmModal').modal('hide');
                        $('#dataTable').DataTable().ajax.reload();
                        // alert('Data Approved');
                    }, 500);
                    location.reload()
                }
            })
        });

    });

       // get newbusiness details
       $('#newbusiness').change(function () {

            newbusinessid = $(this).val();
            $.ajaxSetup({
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                }
            })

            $.ajax({
                url: '{!! route("customersprequestgetnewbusinessdetails") !!}',
                type: 'POST',
                dataType: "json",
                data: {
                    id: newbusinessid
                },
                success: function (data) {

                    $('#fromdate').val(data.fromdate);
                    $('#todate').val(data.todate);
                    $('#tableorderbody').html(data.result);
                    calculateTotal();
                    

                }
            })


        });

    function productDelete(ctl) {
        $(ctl).parents("tr").remove();
    }

    function deactive_confirm() {
        return confirm("Are you sure you want to deactive this?");
    }

    function active_confirm() {
        return confirm("Are you sure you want to active this?");
    }
</script>

{{-- normal request dropdown filtering part --}}
<script>
    $(document).ready(function () {
        //Get Sub Customer
        $('#customer').change(function () {
            var customerId = $(this).val();
            if (customerId !== '') {
                $.ajax({
                    url: '{!! route("getsubcustomers", ["customerId" => "id_customer"]) !!}'
                        .replace('id_customer', customerId),
                    type: 'GET',
                    dataType: 'json',
                    success: function (data) {
                        $('#subcustomer').empty().append(
                            '<option value="">Select Sub Customer</option>');
                        $.each(data, function (index, subCustomer) {
                            $('#subcustomer').append('<option value="' + subCustomer
                                .id + '">' + subCustomer.sub_name + '</option>');
                        });
                    },
                    error: function (xhr, status, error) {
                        console.error(error);
                    }
                });
            } else {
                $('#subcustomer').empty().append('<option value="">Select Sub Customer</option>');
            }

            //Get branch
            if (customerId !== '') {
                $.ajax({
                    url: '{!! route("getbranch", ["customerId" => "id_customer"]) !!}'.replace(
                        'id_customer', customerId),
                    type: 'GET',
                    dataType: 'json',
                    success: function (data) {
                        $('#area').empty().append(
                            '<option value="">Select Branch</option>');
                        $.each(data, function (index, branch) {
                            $('#area').append('<option value="' + branch.id + '">' +
                                branch.branch_name + '</option>');
                        });
                    },
                    error: function (xhr, status, error) {
                        console.error(error);
                    }
                });
            } else {
                $('#area').empty().append('<option value="">Select Branch</option>');
            }
        });

        // edit part insert filtering
        $('#customer2').change(function () {
            var customerId = $(this).val();
            if (customerId !== '') {
                $.ajax({
                    url: '{!! route("getsubcustomers", ["customerId" => "id_customer"]) !!}'
                        .replace('id_customer', customerId),
                    type: 'GET',
                    dataType: 'json',
                    success: function (data) {
                        $('#subcustomer2').empty().append(
                            '<option value="">Select Sub Customer</option>');
                        $.each(data, function (index, subCustomer) {
                            $('#subcustomer2').append('<option value="' +
                                subCustomer
                                .id + '">' + subCustomer.sub_name + '</option>');
                        });
                    },
                    error: function (xhr, status, error) {
                        console.error(error);
                    }
                });
            } else {
                $('#subcustomer2').empty().append('<option value="">Select Sub Customer</option>');
            }

            //Get branch
            if (customerId !== '') {
                $.ajax({
                    url: '{!! route("getbranch", ["customerId" => "id_customer"]) !!}'.replace(
                        'id_customer', customerId),
                    type: 'GET',
                    dataType: 'json',
                    success: function (data) {
                        $('#area2').empty().append(
                            '<option value="">Select Branch</option>');
                        $.each(data, function (index, branch) {
                            $('#area2').append('<option value="' + branch.id +
                                '">' +
                                branch.branch_name + '</option>');
                        });
                    },
                    error: function (xhr, status, error) {
                        console.error(error);
                    }
                });
            } else {
                $('#area2').empty().append('<option value="">Select Branch</option>');
            }
        });


        //Get branch filtering about subcustomer
        $('#subcustomer').change(function () {
            var customerId = $('#customer').val();
            var subcustomerId = $('#subcustomer').val();
            if (subcustomerId !== '') {
                $.ajax({
                    url: '{!! route("getbranchsubcustomerfilter", ["subcustomerId" => "id_subcustomer", "customerId" => "id_customer"]) !!}'
                        .replace('id_subcustomer', subcustomerId).replace('id_customer',
                            customerId),
                    type: 'GET',
                    dataType: 'json',
                    success: function (data) {
                        $('#area').empty().append(
                            '<option value="">Select Branch</option>');
                        $.each(data, function (index, branch) {
                            $('#area').append('<option value="' + branch.id + '">' +
                                branch.branch_name + '</option>');
                        });
                    },
                    error: function (xhr, status, error) {
                        console.error(error);
                    }
                });
            } else {
                $.ajax({
                    url: '{!! route("getbranch", ["customerId" => "id_customer"]) !!}'.replace(
                        'id_customer', customerId),
                    type: 'GET',
                    dataType: 'json',
                    success: function (data) {
                        $('#area').empty().append(
                            '<option value="">Select Branch</option>');
                        $.each(data, function (index, branch) {
                            $('#area').append('<option value="' + branch.id + '">' +
                                branch.branch_name + '</option>');
                        });
                    },
                    error: function (xhr, status, error) {
                        console.error(error);
                    }
                });
            }
        });

        // get subcustomer filtering about branch
        $('#area').change(function () {
            var branch = $('#area').val();
            var subcustomerId = $('#subcustomer').val();
            $.ajax({
                url: '{!! route("getsubcustomerbranchfilter", ["areaId" => "id_branch"]) !!}'
                    .replace('id_branch', branch),
                type: 'GET',
                dataType: 'json',
                success: function (data) {
                    var subcustomer = data.subcustomer_id;
                    $('#subcustomer').val(subcustomer);
                    // getstaff(subregionId);
                },
                error: function (xhr, status, error) {
                    console.error(error);
                    $('#subcustomer').empty().append(
                        '<option value="">Select Sub Customer</option>');
                }
            });
        });


        // edit part filering
        //Get branch filtering about subcustomer
        $('#subcustomer2').change(function () {
            var customerId = $('#customer2').val();
            var subcustomerId = $('#subcustomer2').val();
            if (subcustomerId !== '') {
                $.ajax({
                    url: '{!! route("getbranchsubcustomerfilter", ["subcustomerId" => "id_subcustomer", "customerId" => "id_customer"]) !!}'
                        .replace('id_subcustomer', subcustomerId).replace('id_customer',
                            customerId),
                    type: 'GET',
                    dataType: 'json',
                    success: function (data) {
                        $('#area2').empty().append(
                            '<option value="">Select Branch</option>');
                        $.each(data, function (index, branch) {
                            $('#area2').append('<option value="' + branch.id +
                                '">' +
                                branch.branch_name + '</option>');
                        });
                    },
                    error: function (xhr, status, error) {
                        console.error(error);
                    }
                });
            } else {
                $.ajax({
                    url: '{!! route("getbranch", ["customerId" => "id_customer"]) !!}'.replace(
                        'id_customer', customerId),
                    type: 'GET',
                    dataType: 'json',
                    success: function (data) {
                        $('#area2').empty().append(
                            '<option value="">Select Branch</option>');
                        $.each(data, function (index, branch) {
                            $('#area2').append('<option value="' + branch.id +
                                '">' +
                                branch.branch_name + '</option>');
                        });
                    },
                    error: function (xhr, status, error) {
                        console.error(error);
                    }
                });
            }
        });
        // get subcustomer filtering about branch
        $('#area2').change(function () {
            var branch = $('#area2').val();
            var subcustomerId = $('#subcustomer2').val();
            $.ajax({
                url: '{!! route("getsubcustomerbranchfilter", ["areaId" => "id_branch"]) !!}'
                    .replace('id_branch', branch),
                type: 'GET',
                dataType: 'json',
                success: function (data) {
                    var subcustomer = data.subcustomer_id;
                    $('#subcustomer2').val(subcustomer);
                    // getstaff(subregionId);
                },
                error: function (xhr, status, error) {
                    console.error(error);
                    $('#subcustomer2').empty().append(
                        '<option value="">Select Sub Customer</option>');
                }
            });
        });

        $('#area').change(function () {
            //Get subregion_id
            var areaId = $(this).val();
            if (areaId !== '') {
                $.ajax({
                    url: '{!! route("getsubregion_id", ["areaId" => "id_area"]) !!}'.replace(
                        'id_area', areaId),
                    type: 'GET',
                    dataType: 'json',
                    success: function (data) {
                        var subregionId = data.subregion_id;
                        $('#subregion_id').val(subregionId);
                        // getstaff(subregionId);
                    },
                    error: function (xhr, status, error) {
                        console.error(error);
                    }
                });
            } else {
                // Handle the case when no area is selected
            }

        });


        //Get subregion_id on edit mode
        $('#area2').change(function () {
            var areaId = $(this).val();
            if (areaId !== '') {
                $.ajax({
                    url: '{!! route("getsubregion_id", ["areaId" => "id_area"]) !!}'.replace(
                        'id_area', areaId),
                    type: 'GET',
                    dataType: 'json',
                    success: function (data) {
                        var subregionId = data.subregion_id;
                        $('#subregion_id2').val(subregionId);
                        // getstafftoedit(subregionId)
                    },
                    error: function (xhr, status, error) {
                        console.error(error);
                    }
                });
            } else {
                // Handle the case when no area is selected
            }
        });

    });


    //Get Sub Customer on edit mode
    function getbranchandsubcustomerEdit(customerId, subCustomerId, branchId) {
        if (customerId !== '') {
            $.ajax({
                url: '{!! route("getsubcustomers", ["customerId" => "id_customer"]) !!}'
                    .replace('id_customer', customerId),
                type: 'GET',
                dataType: 'json',
                success: function (data) {
                    $('#subcustomer2').empty().append(
                        '<option value="">Select Sub Customer</option>');
                    $.each(data, function (index, subCustomer) {
                        $('#subcustomer2').append('<option value="' + subCustomer
                            .id + '">' + subCustomer.sub_name + '</option>');
                    });
                    $('#subcustomer2').val(subCustomerId);
                },
                error: function (xhr, status, error) {
                    console.error(error);
                }
            });
        } else {
            $('#subcustomer2').empty().append('<option value="">Select Sub Customer</option>');
        }

        //Get branch on edit mode
        if (customerId !== '') {
            $.ajax({
                url: '{!! route("getbranch", ["customerId" => "id_customer"]) !!}'.replace(
                    'id_customer', customerId),
                type: 'GET',
                dataType: 'json',
                success: function (data) {
                    $('#area2').empty().append(
                        '<option value="">Select Branch</option>');
                    $.each(data, function (index, branch) {
                        $('#area2').append('<option value="' + branch.id + '">' +
                            branch.branch_name + '</option>');
                    });
                    $('#area2').val(branchId);
                },
                error: function (xhr, status, error) {
                    console.error(error);
                }
            });
        } else {
            $('#area2').empty().append('<option value="">Select Branch</option>');
        }

        //Get branch filtering about subcustomer
        if (subCustomerId !== null) {
            $.ajax({
                url: '{!! route("getbranchsubcustomerfilter", ["subcustomerId" => "id_subcustomer", "customerId" => "id_customer"]) !!}'
                    .replace('id_subcustomer', subCustomerId).replace('id_customer', customerId),
                type: 'GET',
                dataType: 'json',
                success: function (data) {
                    $('#area2').empty().append(
                        '<option value="">Select Branch</option>');
                    $.each(data, function (index, branch) {
                        $('#area2').append('<option value="' + branch.id + '">' +
                            branch.branch_name + '</option>');
                    });
                    $('#area2').val(branchId);
                },
                error: function (xhr, status, error) {
                    console.error(error);
                }
            });
        } else {
            $.ajax({
                url: '{!! route("getbranch", ["customerId" => "id_customer"]) !!}'.replace(
                    'id_customer', customerId),
                type: 'GET',
                dataType: 'json',
                success: function (data) {
                    $('#area2').empty().append(
                        '<option value="">Select Branch</option>');
                    $.each(data, function (index, branch) {
                        $('#area2').append('<option value="' + branch.id + '">' +
                            branch.branch_name + '</option>');
                    });
                    $('#area2').val(branchId);
                },
                error: function (xhr, status, error) {
                    console.error(error);
                }
            });
        }
    };
</script>

{{-- special request dropdown filtering part --}}
<script>
    $(document).ready(function () {
        //Get Sub Customer
        $('#speacial_customer').change(function () {
            var customerId = $(this).val();
            if (customerId !== '') {
                $.ajax({
                    url: '{!! route("getsubcustomers", ["customerId" => "id_customer"]) !!}'
                        .replace('id_customer', customerId),
                    type: 'GET',
                    dataType: 'json',
                    success: function (data) {
                        $('#speacial_subcustomer').empty().append(
                            '<option value="">Select Sub Customer</option>');
                        $.each(data, function (index, subCustomer) {
                            $('#speacial_subcustomer').append('<option value="' +
                                subCustomer
                                .id + '">' + subCustomer.sub_name + '</option>');
                        });
                    },
                    error: function (xhr, status, error) {
                        console.error(error);
                    }
                });
            } else {
                $('#speacial_subcustomer').empty().append(
                    '<option value="">Select Sub Customer</option>');
            }

            //Get branch
            if (customerId !== '') {
                $.ajax({
                    url: '{!! route("getbranch", ["customerId" => "id_customer"]) !!}'.replace(
                        'id_customer', customerId),
                    type: 'GET',
                    dataType: 'json',
                    success: function (data) {
                        $('#speacial_area').empty().append(
                            '<option value="">Select Branch</option>');
                        $.each(data, function (index, branch) {
                            $('#speacial_area').append('<option value="' + branch
                                .id + '">' +
                                branch.branch_name + '</option>');
                        });
                    },
                    error: function (xhr, status, error) {
                        console.error(error);
                    }
                });
            } else {
                $('#speacial_area').empty().append('<option value="">Select Branch</option>');
            }
        });

        // get subcustomer filtering about branch
        $('#speacial_area').change(function () {
            var branch = $('#speacial_area').val();
            var subcustomerId = $('#speacial_subcustomer').val();
            $.ajax({
                url: '{!! route("getsubcustomerbranchfilter", ["areaId" => "id_branch"]) !!}'
                    .replace('id_branch', branch),
                type: 'GET',
                dataType: 'json',
                success: function (data) {
                    var subcustomer = data.subcustomer_id;
                    $('#speacial_subcustomer').val(subcustomer);
                    // getstaff(subregionId);
                },
                error: function (xhr, status, error) {
                    console.error(error);
                    $('#speacial_subcustomer').empty().append(
                        '<option value="">Select Sub Customer</option>');
                }
            });
        });


        // edit partget subcustomer filtering about branch
        $('#speacial_area2').change(function () {
            var branch = $('#speacial_area2').val();
            var subcustomerId = $('#speacial_subcustomer2').val();
            $.ajax({
                url: '{!! route("getsubcustomerbranchfilter", ["areaId" => "id_branch"]) !!}'
                    .replace('id_branch', branch),
                type: 'GET',
                dataType: 'json',
                success: function (data) {
                    var subcustomer = data.subcustomer_id;
                    $('#speacial_subcustomer2').val(subcustomer);
                    // getstaff(subregionId);
                },
                error: function (xhr, status, error) {
                    console.error(error);
                    $('#speacial_subcustomer2').empty().append(
                        '<option value="">Select Sub Customer</option>');
                }
            });
        });

        // edit part insert filtering
        $('#speacial_customer2').change(function () {
            var customerId = $(this).val();
            if (customerId !== '') {
                $.ajax({
                    url: '{!! route("getsubcustomers", ["customerId" => "id_customer"]) !!}'
                        .replace('id_customer', customerId),
                    type: 'GET',
                    dataType: 'json',
                    success: function (data) {
                        $('#speacial_subcustomer2').empty().append(
                            '<option value="">Select Sub Customer</option>');
                        $.each(data, function (index, subCustomer) {
                            $('#speacial_subcustomer2').append('<option value="' +
                                subCustomer
                                .id + '">' + subCustomer.sub_name + '</option>');
                        });
                    },
                    error: function (xhr, status, error) {
                        console.error(error);
                    }
                });
            } else {
                $('#speacial_subcustomer2').empty().append(
                    '<option value="">Select Sub Customer</option>');
            }

            //Get branch
            if (customerId !== '') {
                $.ajax({
                    url: '{!! route("getbranch", ["customerId" => "id_customer"]) !!}'.replace(
                        'id_customer', customerId),
                    type: 'GET',
                    dataType: 'json',
                    success: function (data) {
                        $('#speacial_area2').empty().append(
                            '<option value="">Select Branch</option>');
                        $.each(data, function (index, branch) {
                            $('#speacial_area2').append('<option value="' + branch
                                .id +
                                '">' +
                                branch.branch_name + '</option>');
                        });
                    },
                    error: function (xhr, status, error) {
                        console.error(error);
                    }
                });
            } else {
                $('#speacial_area2').empty().append('<option value="">Select Branch</option>');
            }
        });


        //Get branch filtering about subcustomer
        $('#speacial_subcustomer').change(function () {
            var customerId = $('#speacial_customer').val();
            var subcustomerId = $('#speacial_subcustomer').val();
            if (subcustomerId !== '') {
                $.ajax({
                    url: '{!! route("getbranchsubcustomerfilter", ["subcustomerId" => "id_subcustomer", "customerId" => "id_customer"]) !!}'
                        .replace('id_subcustomer', subcustomerId).replace('id_customer',
                            customerId),
                    type: 'GET',
                    dataType: 'json',
                    success: function (data) {
                        $('#speacial_area').empty().append(
                            '<option value="">Select Branch</option>');
                        $.each(data, function (index, branch) {
                            $('#speacial_area').append('<option value="' + branch
                                .id + '">' +
                                branch.branch_name + '</option>');
                        });
                    },
                    error: function (xhr, status, error) {
                        console.error(error);
                    }
                });
            } else {
                $.ajax({
                    url: '{!! route("getbranch", ["customerId" => "id_customer"]) !!}'.replace(
                        'id_customer', customerId),
                    type: 'GET',
                    dataType: 'json',
                    success: function (data) {
                        $('#speacial_area').empty().append(
                            '<option value="">Select Branch</option>');
                        $.each(data, function (index, branch) {
                            $('#speacial_area').append('<option value="' + branch
                                .id + '">' +
                                branch.branch_name + '</option>');
                        });
                    },
                    error: function (xhr, status, error) {
                        console.error(error);
                    }
                });
            }
        });

        // edit part filering
        //Get branch filtering about subcustomer
        $('#speacial_subcustomer2').change(function () {
            var customerId = $('#speacial_customer2').val();
            var subcustomerId = $('#speacial_subcustomer2').val();
            if (subcustomerId !== '') {
                $.ajax({
                    url: '{!! route("getbranchsubcustomerfilter", ["subcustomerId" => "id_subcustomer", "customerId" => "id_customer"]) !!}'
                        .replace('id_subcustomer', subcustomerId).replace('id_customer',
                            customerId),
                    type: 'GET',
                    dataType: 'json',
                    success: function (data) {
                        $('#speacial_area2').empty().append(
                            '<option value="">Select Branch</option>');
                        $.each(data, function (index, branch) {
                            $('#speacial_area2').append('<option value="' + branch
                                .id +
                                '">' +
                                branch.branch_name + '</option>');
                        });
                    },
                    error: function (xhr, status, error) {
                        console.error(error);
                    }
                });
            } else {
                $.ajax({
                    url: '{!! route("getbranch", ["customerId" => "id_customer"]) !!}'.replace(
                        'id_customer', customerId),
                    type: 'GET',
                    dataType: 'json',
                    success: function (data) {
                        $('#speacial_area2').empty().append(
                            '<option value="">Select Branch</option>');
                        $.each(data, function (index, branch) {
                            $('#speacial_area2').append('<option value="' + branch
                                .id +
                                '">' +
                                branch.branch_name + '</option>');
                        });
                    },
                    error: function (xhr, status, error) {
                        console.error(error);
                    }
                });
            }
        });


        $('#speacial_area').change(function () {
            //Get subregion_id
            var areaId = $(this).val();
            if (areaId !== '') {
                $.ajax({
                    url: '{!! route("getsubregion_id", ["areaId" => "id_area"]) !!}'.replace(
                        'id_area', areaId),
                    type: 'GET',
                    dataType: 'json',
                    success: function (data) {
                        var subregionId = data.subregion_id;
                        $('#speacial_subregion_id').val(subregionId);
                        // getstaff(subregionId);
                    },
                    error: function (xhr, status, error) {
                        console.error(error);
                    }
                });
            } else {
                // Handle the case when no area is selected
            }

        });


        //Get subregion_id on edit mode
        $('#speacial_area2').change(function () {
            var areaId = $(this).val();
            if (areaId !== '') {
                $.ajax({
                    url: '{!! route("getsubregion_id", ["areaId" => "id_area"]) !!}'.replace(
                        'id_area', areaId),
                    type: 'GET',
                    dataType: 'json',
                    success: function (data) {
                        var subregionId = data.subregion_id;
                        $('#speacial_subregion_id2').val(subregionId);
                        // getstafftoedit(subregionId)
                    },
                    error: function (xhr, status, error) {
                        console.error(error);
                    }
                });
            } else {
                // Handle the case when no area is selected
            }
        });

    });


    //Get Sub Customer on edit mode
    function getbranchandsubcustomerspecialEdit(customerId, subCustomerId, branchId) {
        if (customerId !== '') {
            $.ajax({
                url: '{!! route("getsubcustomers", ["customerId" => "id_customer"]) !!}'
                    .replace('id_customer', customerId),
                type: 'GET',
                dataType: 'json',
                success: function (data) {
                    $('#speacial_subcustomer2').empty().append(
                        '<option value="">Select Sub Customer</option>');
                    $.each(data, function (index, subCustomer) {
                        $('#speacial_subcustomer2').append('<option value="' + subCustomer
                            .id + '">' + subCustomer.sub_name + '</option>');
                    });
                    $('#speacial_subcustomer2').val(subCustomerId);
                },
                error: function (xhr, status, error) {
                    console.error(error);
                }
            });
        } else {
            $('#speacial_subcustomer2').empty().append('<option value="">Select Sub Customer</option>');
        }

        //Get branch on edit mode
        if (customerId !== '') {
            $.ajax({
                url: '{!! route("getbranch", ["customerId" => "id_customer"]) !!}'.replace(
                    'id_customer', customerId),
                type: 'GET',
                dataType: 'json',
                success: function (data) {
                    $('#speacial_area2').empty().append(
                        '<option value="">Select Branch</option>');
                    $.each(data, function (index, branch) {
                        $('#speacial_area2').append('<option value="' + branch.id + '">' +
                            branch.branch_name + '</option>');
                    });
                    $('#speacial_area2').val(branchId);
                },
                error: function (xhr, status, error) {
                    console.error(error);
                }
            });
        } else {
            $('#speacial_area2').empty().append('<option value="">Select Branch</option>');
        }

        //Get branch filtering about subcustomer
        if (subCustomerId !== null) {
            $.ajax({
                url: '{!! route("getbranchsubcustomerfilter", ["subcustomerId" => "id_subcustomer", "customerId" => "id_customer"]) !!}'
                    .replace('id_subcustomer', subCustomerId).replace('id_customer', customerId),
                type: 'GET',
                dataType: 'json',
                success: function (data) {
                    $('#speacial_area2').empty().append(
                        '<option value="">Select Branch</option>');
                    $.each(data, function (index, branch) {
                        $('#speacial_area2').append('<option value="' + branch.id + '">' +
                            branch.branch_name + '</option>');
                    });
                    $('#speacial_area2').val(branchId);
                },
                error: function (xhr, status, error) {
                    console.error(error);
                }
            });
        } else {
            $.ajax({
                url: '{!! route("getbranch", ["customerId" => "id_customer"]) !!}'.replace(
                    'id_customer', customerId),
                type: 'GET',
                dataType: 'json',
                success: function (data) {
                    $('#speacial_area2').empty().append(
                        '<option value="">Select Branch</option>');
                    $.each(data, function (index, branch) {
                        $('#speacial_area2').append('<option value="' + branch.id + '">' +
                            branch.branch_name + '</option>');
                    });
                    $('#speacial_area2').val(branchId);
                },
                error: function (xhr, status, error) {
                    console.error(error);
                }
            });
        }
    };
</script>
{{-- check shiftrate validate --}}
<script>
    function checkpricevalidate() {
           var holidayTotals = {};
           var salaryRateAlertShown = false;
   
           var inputFields = document.querySelectorAll('.holiday-input');
   
           inputFields.forEach(function (inputField) {
               var jobtitle = inputField.getAttribute('jobtitle_id');
   
   //------------------------------------------------------------------------------------------------------------------------------------
               var shiftvalue = $('#' + jobtitle + '_shiftrate').val();
               var costshiftvalue = $('#' + jobtitle + '_salaryrate').val();
   
               // Check if Salary Rate is less than or equal to 80% of Shift Rate
               if (!salaryRateAlertShown && parseFloat(costshiftvalue) > 0.8 * parseFloat(shiftvalue)) {
               alert("Warning: Salary rate should be less than 80% of shift rate");
               $('#' + jobtitle + '_salaryrate').val('');
               salaryRateAlertShown = true;    
           }
   
           });
           
       }
    //    var inputFields1 = document.querySelectorAll('.salaryrate-input');
    //    inputFields1.forEach(function (inputField) {
    //        inputField.addEventListener('keyup', checkpricevalidate);
    //    });

// edit part
       function checkpricevalidate2() {
           var holidayTotals = {};
           var salaryRateAlertShown = false;
   
           var inputFields = document.querySelectorAll('.holiday-input2');
   
           inputFields.forEach(function (inputField) {
               var jobtitle = inputField.getAttribute('jobtitle_id2');
   
   //------------------------------------------------------------------------------------------------------------------------------------
               var shiftvalue = $('#' + jobtitle + '_shiftrate2').val();
               var costshiftvalue = $('#' + jobtitle + '_salaryrate2').val();
   
               // Check if Salary Rate is less than or equal to 80% of Shift Rate
               if (!salaryRateAlertShown && parseFloat(costshiftvalue) > 0.8 * parseFloat(shiftvalue)) {
               alert("Warning: Salary rate should be less than 80% of shift rate");
               $('#' + jobtitle + '_salaryrate2').val('');
               salaryRateAlertShown = true;    
           }
   
           });
           
       }
   
   </script>

{{-- table footer employee counter part --}}
<script>
    // normal insert model
    function calculateTotal() {
        var holidayTotals = {};
        var salaryRateAlertShown = false;

        var inputFields = document.querySelectorAll('.holiday-input');

        inputFields.forEach(function (inputField) {
            var jobtitle = inputField.getAttribute('jobtitle_id');
            var holidayName = inputField.getAttribute('data-holiday');
            var time = inputField.getAttribute('data-time');
            var inputValue = parseFloat(inputField.value) || 0;
            var otValue = 100;

            if (!holidayTotals[holidayName]) {
                holidayTotals[holidayName] = {
                    dayTotal: 0,
                    nightTotal: 0,
                    daypriceTotal: 0,
                    nightpriceTotal: 0,
                    totalshift:0,
                    daycostTotal: 0,
                    nightcostTotal: 0,
                    totalcostshift:0,
                    dayotTotal: 0,
                    nightotTotal: 0,
                    totalotshift:0,
                };
            }

            if (time === 'day') {
                holidayTotals[holidayName].dayTotal += inputValue;
            } else if (time === 'night') {
                holidayTotals[holidayName].nightTotal += inputValue;
            }
//-------------------------------------------------------------------------------------------------------------------------------------
 // Calculate price_per_shift
            var shiftvalue = $('#' + jobtitle + '_shiftrate').val();
            var price_per_shift = shiftvalue * inputValue;
            
            // Accumulate price_per_shift for each holiday
            if (time === 'day') {
                holidayTotals[holidayName].daypriceTotal += price_per_shift;
            } else if (time === 'night') {
                holidayTotals[holidayName].nightpriceTotal += price_per_shift;
            }

           // Update day and night price per shift (assuming these are HTML elements)
            $('#' + holidayName + '_daypricepershift').text(holidayTotals[holidayName].daypriceTotal);
            $('#' + holidayName + '_nightpricepershift').text(holidayTotals[holidayName].nightpriceTotal);

            // Calculate total shift
            var totalShift = holidayTotals[holidayName].daypriceTotal + holidayTotals[holidayName].nightpriceTotal;
            holidayTotals[holidayName].totalshift = totalShift;

//------------------------------------------------------------------------------------------------------------------------------------
            // Calculate cost_per_shift
            var costshiftvalue = $('#' + jobtitle + '_salaryrate').val();
            var costprice_per_shift = costshiftvalue * inputValue;

            // if (!salaryRateAlertShown && parseFloat(costshiftvalue) > 0.8 * parseFloat(shiftvalue)) {
            // $('#' + jobtitle + '_salaryrate').val('');
            // salaryRateAlertShown = true;    
            // }
         
            // Accumulate cost_per_shift for each holiday
            if (time === 'day') {
                holidayTotals[holidayName].daycostTotal += costprice_per_shift;
            } else if (time === 'night') {
                holidayTotals[holidayName].nightcostTotal += costprice_per_shift;
            }

           // Update day and night cost per shift (assuming these are HTML elements)
            $('#' + holidayName + '_daycostshift').text(holidayTotals[holidayName].daycostTotal);
            $('#' + holidayName + '_nightcostshift').text(holidayTotals[holidayName].nightcostTotal);

            // Calculate total cost shift
            var costtotalShift = holidayTotals[holidayName].daycostTotal + holidayTotals[holidayName].nightcostTotal;
            holidayTotals[holidayName].totalcostshift = costtotalShift;

//------------------------------------------------------------------------------------------------------------------------------------
            // Calculate extra OT_per_shift
            var otshiftvalue = $('#' + jobtitle + '_otrate').val();
            var otprice_per_shift = otshiftvalue * inputValue;
            // console.log(otshiftvalue,inputValue,otprice_per_shift);
         
            // Accumulate  extra OT_per_shift for each holiday
            if (time === 'day') {
                holidayTotals[holidayName].dayotTotal += otprice_per_shift;
            } else if (time === 'night') {
                holidayTotals[holidayName].nightotTotal += otprice_per_shift;
            }

           // Update day and night  extra OT per shift (assuming these are HTML elements)
            $('#' + holidayName + '_dayotshift').text(holidayTotals[holidayName].dayotTotal);
            $('#' + holidayName + '_nightotshift').text(holidayTotals[holidayName].nightotTotal);

            // Calculate total OT shift
            var ottotalShift = holidayTotals[holidayName].dayotTotal + holidayTotals[holidayName].nightotTotal;
            holidayTotals[holidayName].totalotshift = ottotalShift;
   
        });

        for (var holidayName in holidayTotals) {
            document.getElementById(holidayName + '_daytotal').textContent = holidayTotals[holidayName].dayTotal;
            document.getElementById(holidayName + '_nighttotal').textContent = holidayTotals[holidayName].nightTotal;
//----------------------------------------------------------------------------------------------------------------------------------------------------------

            document.getElementById(holidayName + '_daypricepershift').textContent = holidayTotals[holidayName].daypriceTotal.toFixed(2);
            document.getElementById(holidayName + '_nightpricepershift').textContent = holidayTotals[holidayName].nightpriceTotal.toFixed(2);

            document.getElementById(holidayName + '_priceperday').textContent = holidayTotals[holidayName].totalshift.toFixed(2);
//---------------------------------------------------------------------------------------------------------------------------------------------------------

            document.getElementById(holidayName + '_daycostshift').textContent = holidayTotals[holidayName].daycostTotal.toFixed(2);
            document.getElementById(holidayName + '_nightcostshift').textContent = holidayTotals[holidayName].nightcostTotal.toFixed(2);

            document.getElementById(holidayName + '_costperday').textContent = holidayTotals[holidayName].totalcostshift.toFixed(2);
//----------------------------------------------------------------------------------------------------------------------------------------------------------

            document.getElementById(holidayName + '_dayotshift').textContent = holidayTotals[holidayName].dayotTotal.toFixed(2);
            document.getElementById(holidayName + '_nightotshift').textContent = holidayTotals[holidayName].nightotTotal.toFixed(2);

            document.getElementById(holidayName + '_otperday').textContent = holidayTotals[holidayName].totalotshift.toFixed(2);

        }
    }

    var inputFields = document.querySelectorAll('.holiday-input');
    inputFields.forEach(function (inputField) {
        inputField.addEventListener('keyup', calculateTotal);
    });
    var inputFields1 = document.querySelectorAll('.rate-input');
    inputFields1.forEach(function (inputField) {
        inputField.addEventListener('keyup', calculateTotal);
    });



    // normal edit model
    function calculateTotal2() {

        var holidayTotals2 = {};
        var salaryRateAlertShown = false;

        var inputFields2 = document.querySelectorAll('.holiday-input2');

        inputFields2.forEach(function (inputField2) {
            var jobtitle = inputField2.getAttribute('jobtitle_id2');
            var holidayName = inputField2.getAttribute('data-holiday2');
            var time2 = inputField2.getAttribute('data-time2');
            var inputValue2 = parseFloat(inputField2.value) || null;

            if (!holidayTotals2[holidayName]) {
                holidayTotals2[holidayName] = {
                    dayTotal: 0,
                    nightTotal: 0,
                    daypriceTotal: 0,
                    nightpriceTotal: 0,
                    totalshift:0,
                    daycostTotal: 0,
                    nightcostTotal: 0,
                    totalcostshift:0,
                    dayotTotal: 0,
                    nightotTotal: 0,
                    totalotshift:0,
                };
            }

            if (time2 === 'day') {
                holidayTotals2[holidayName].dayTotal += inputValue2;
            } else if (time2 === 'night') {
                holidayTotals2[holidayName].nightTotal += inputValue2;
            }

     //------------------------------------------------------------------------------------------------------------------------------------
            // Calculate price_per_shift
            var shiftvalue = $('#' + jobtitle + '_shiftrate2').val();
            var price_per_shift = shiftvalue * inputValue2;
            
            // Accumulate price_per_shift for each holiday
            if (time2 === 'day') {
                holidayTotals2[holidayName].daypriceTotal += price_per_shift;
            } else if (time2 === 'night') {
                holidayTotals2[holidayName].nightpriceTotal += price_per_shift;
            }

           // Update day and night price per shift (assuming these are HTML elements)
            $('#' + holidayName + '_daypricepershift2').text(holidayTotals2[holidayName].daypriceTotal);
            $('#' + holidayName + '_nightpricepershift2').text(holidayTotals2[holidayName].nightpriceTotal);

            // Calculate total shift
            var totalShift = holidayTotals2[holidayName].daypriceTotal + holidayTotals2[holidayName].nightpriceTotal;
            holidayTotals2[holidayName].totalshift = totalShift;

//------------------------------------------------------------------------------------------------------------------------------------
            // Calculate cost_per_shift
            var costshiftvalue = $('#' + jobtitle + '_salaryrate2').val();
            var costprice_per_shift = costshiftvalue * inputValue2;

        //     if (!salaryRateAlertShown && parseFloat(costshiftvalue) > 0.8 * parseFloat(shiftvalue)) {
        //     $('#' + jobtitle + '_salaryrate2').val('');
        //     salaryRateAlertShown = true;    
        // }
            
            // Accumulate cost_per_shift for each holiday
            if (time2 === 'day') {
                holidayTotals2[holidayName].daycostTotal += costprice_per_shift;
            } else if (time2 === 'night') {
                holidayTotals2[holidayName].nightcostTotal += costprice_per_shift;
            }

           // Update day and night cost per shift (assuming these are HTML elements)
            $('#' + holidayName + '_daycostshift2').text(holidayTotals2[holidayName].daycostTotal);
            $('#' + holidayName + '_nightcostshift2').text(holidayTotals2[holidayName].nightcostTotal);

            // Calculate total cost shift
            var costtotalShift = holidayTotals2[holidayName].daycostTotal + holidayTotals2[holidayName].nightcostTotal;
            holidayTotals2[holidayName].totalcostshift = costtotalShift;
   //------------------------------------------------------------------------------------------------------------------------------------
            // Calculate extra OT_per_shift
            var otshiftvalue = $('#' + jobtitle + '_otrate2').val();
            var otprice_per_shift = otshiftvalue * inputValue2;
            // console.log(otshiftvalue,inputValue,otprice_per_shift);
         
            // Accumulate  extra OT_per_shift for each holiday
            if (time2 === 'day') {
                holidayTotals2[holidayName].dayotTotal += otprice_per_shift;
            } else if (time2 === 'night') {
                holidayTotals2[holidayName].nightotTotal += otprice_per_shift;
            }

           // Update day and night  extra OT per shift (assuming these are HTML elements)
            $('#' + holidayName + '_dayotshift2').text(holidayTotals2[holidayName].dayotTotal);
            $('#' + holidayName + '_nightotshift2').text(holidayTotals2[holidayName].nightotTotal);

            // Calculate total OT shift
            var ottotalShift = holidayTotals2[holidayName].dayotTotal + holidayTotals2[holidayName].nightotTotal;
            holidayTotals2[holidayName].totalotshift = ottotalShift;
   

        });

        for (var holidayName in holidayTotals2) {

            document.getElementById(holidayName + '_daytotal2').textContent = holidayTotals2[holidayName].dayTotal;
            document.getElementById(holidayName + '_nighttotal2').textContent = holidayTotals2[holidayName].nightTotal;

            //----------------------------------------------------------------------------------------------------------------------------------------------------------
            document.getElementById(holidayName + '_daypricepershift2').textContent = holidayTotals2[holidayName].daypriceTotal.toFixed(2);
            document.getElementById(holidayName + '_nightpricepershift2').textContent = holidayTotals2[holidayName].nightpriceTotal.toFixed(2);

            document.getElementById(holidayName + '_priceperday2').textContent = holidayTotals2[holidayName].totalshift.toFixed(2);
//---------------------------------------------------------------------------------------------------------------------------------------------------------

            document.getElementById(holidayName + '_daycostshift2').textContent = holidayTotals2[holidayName].daycostTotal.toFixed(2);
            document.getElementById(holidayName + '_nightcostshift2').textContent = holidayTotals2[holidayName].nightcostTotal.toFixed(2);

            document.getElementById(holidayName + '_costperday2').textContent = holidayTotals2[holidayName].totalcostshift.toFixed(2);

//----------------------------------------------------------------------------------------------------------------------------------------------------------
            document.getElementById(holidayName + '_dayotshift2').textContent = holidayTotals2[holidayName].dayotTotal.toFixed(2);
            document.getElementById(holidayName + '_nightotshift2').textContent = holidayTotals2[holidayName].nightotTotal.toFixed(2);

            document.getElementById(holidayName + '_otperday2').textContent = holidayTotals2[holidayName].totalotshift.toFixed(2);
        }
    }

    // special insert model
    function speacial_calculateTotal() {
        var holidayTotals = {};

        var inputFields = document.querySelectorAll('.speacial_holiday-input');

        inputFields.forEach(function (inputField) {
            var holidayName = inputField.getAttribute('speacial_data-holiday');
            var time = inputField.getAttribute('speacial_data-time');
            var inputValue = parseFloat(inputField.value) || 0;

            if (!holidayTotals[holidayName]) {
                holidayTotals[holidayName] = {
                    dayTotal: 0,
                    nightTotal: 0
                };
            }

            if (time === 'day') {
                holidayTotals[holidayName].dayTotal += inputValue;
            } else if (time === 'night') {
                holidayTotals[holidayName].nightTotal += inputValue;
            }
        });

        for (var holidayName in holidayTotals) {
            document.getElementById('speacial_' + holidayName + '_daytotal').textContent = holidayTotals[holidayName]
                .dayTotal;
            document.getElementById('speacial_' + holidayName + '_nighttotal').textContent = holidayTotals[holidayName]
                .nightTotal;
        }
    }

    var speacial_inputFields = document.querySelectorAll('.speacial_holiday-input');
    speacial_inputFields.forEach(function (speacial_inputField) {
        speacial_inputField.addEventListener('keyup', speacial_calculateTotal);
    });


    // special edit model
    function speacial_calculateTotal2() {
        var holidayTotals = {};

        var inputFields = document.querySelectorAll('.speacial_holiday-input2');

        inputFields.forEach(function (inputField) {
            var holidayName = inputField.getAttribute('speacial_data-holiday2');
            var time = inputField.getAttribute('speacial_data-time2');
            var inputValue = parseFloat(inputField.value) || 0;

            if (!holidayTotals[holidayName]) {
                holidayTotals[holidayName] = {
                    dayTotal: 0,
                    nightTotal: 0
                };
            }

            if (time === 'day') {
                holidayTotals[holidayName].dayTotal += inputValue;
            } else if (time === 'night') {
                holidayTotals[holidayName].nightTotal += inputValue;
            }
        });

        for (var holidayName in holidayTotals) {
            document.getElementById('speacial_' + holidayName + '_daytotal2').textContent = holidayTotals[holidayName]
                .dayTotal;
            document.getElementById('speacial_' + holidayName + '_nighttotal2').textContent = holidayTotals[holidayName]
                .nightTotal;
        }
    }


    // normal request approvel view model
    function calculateTotal3() {
        var holidayTotals3 = {};

        var inputFields3 = document.querySelectorAll('.holiday-input3');

        inputFields3.forEach(function (inputField3) {
            var jobtitle = inputField3.getAttribute('jobtitle_id3');
            var holidayName = inputField3.getAttribute('data-holiday3');
            var time3 = inputField3.getAttribute('data-time3');
            var inputValue3 = parseFloat(inputField3.value) || null;

            if (!holidayTotals3[holidayName]) {
                holidayTotals3[holidayName] = {
                    dayTotal: 0,
                    nightTotal: 0,
                    daypriceTotal: 0,
                    nightpriceTotal: 0,
                    totalshift:0,
                    daycostTotal: 0,
                    nightcostTotal: 0,
                    totalcostshift:0,
                    dayotTotal: 0,
                    nightotTotal: 0,
                    totalotshift:0,
                };
            }

            if (time3 === 'day') {
                holidayTotals3[holidayName].dayTotal += inputValue3;
            } else if (time3 === 'night') {
                holidayTotals3[holidayName].nightTotal += inputValue3;
            }

        //------------------------------------------------------------------------------------------------------------------------------------
            // Calculate price_per_shift
            var shiftvalue = $('#' + jobtitle + '_shiftrate3').val();
            var price_per_shift = shiftvalue * inputValue3;
            
            // Accumulate price_per_shift for each holiday
            if (time3 === 'day') {
                holidayTotals3[holidayName].daypriceTotal += price_per_shift;
            } else if (time3 === 'night') {
                holidayTotals3[holidayName].nightpriceTotal += price_per_shift;
            }

           // Update day and night price per shift (assuming these are HTML elements)
            $('#' + holidayName + '_daypricepershift3').text(holidayTotals3[holidayName].daypriceTotal);
            $('#' + holidayName + '_nightpricepershift3').text(holidayTotals3[holidayName].nightpriceTotal);

            // Calculate total shift
            var totalShift = holidayTotals3[holidayName].daypriceTotal + holidayTotals3[holidayName].nightpriceTotal;
            holidayTotals3[holidayName].totalshift = totalShift;

        //------------------------------------------------------------------------------------------------------------------------------------
            // Calculate cost_per_shift
            var costshiftvalue = $('#' + jobtitle + '_salaryrate3').val();
            var costprice_per_shift = costshiftvalue * inputValue3;
            
            // Accumulate cost_per_shift for each holiday
            if (time3 === 'day') {
                holidayTotals3[holidayName].daycostTotal += costprice_per_shift;
            } else if (time3 === 'night') {
                holidayTotals3[holidayName].nightcostTotal += costprice_per_shift;
            }

           // Update day and night cost per shift (assuming these are HTML elements)
            $('#' + holidayName + '_daycostshift3').text(holidayTotals3[holidayName].daycostTotal);
            $('#' + holidayName + '_nightcostshift3').text(holidayTotals3[holidayName].nightcostTotal);

            // Calculate total cost shift
            var costtotalShift = holidayTotals3[holidayName].daycostTotal + holidayTotals3[holidayName].nightcostTotal;
            holidayTotals3[holidayName].totalcostshift = costtotalShift;

        //------------------------------------------------------------------------------------------------------------------------------------
            // Calculate extra OT_per_shift
            var otshiftvalue = $('#' + jobtitle + '_otrate3').val();
            var otprice_per_shift = otshiftvalue * inputValue3;
            // console.log(otshiftvalue,inputValue,otprice_per_shift);
         
            // Accumulate  extra OT_per_shift for each holiday
            if (time3 === 'day') {
                holidayTotals3[holidayName].dayotTotal += otprice_per_shift;
            } else if (time3 === 'night') {
                holidayTotals3[holidayName].nightotTotal += otprice_per_shift;
            }

           // Update day and night  extra OT per shift (assuming these are HTML elements)
            $('#' + holidayName + '_dayotshift3').text(holidayTotals3[holidayName].dayotTotal);
            $('#' + holidayName + '_nightotshift3').text(holidayTotals3[holidayName].nightotTotal);

            // Calculate total OT shift
            var ottotalShift = holidayTotals3[holidayName].dayotTotal + holidayTotals3[holidayName].nightotTotal;
            holidayTotals3[holidayName].totalotshift = ottotalShift;
   
        });

        for (var holidayName in holidayTotals3) {
            document.getElementById(holidayName + '_daytotal3').textContent = holidayTotals3[holidayName].dayTotal;
            document.getElementById(holidayName + '_nighttotal3').textContent = holidayTotals3[holidayName].nightTotal;
                
            //----------------------------------------------------------------------------------------------------------------------------------------------------------
            document.getElementById(holidayName + '_daypricepershift3').textContent = holidayTotals3[holidayName].daypriceTotal.toFixed(2).replace(/\B(?=(\d{3})+(?!\d))/g, ",");
            document.getElementById(holidayName + '_nightpricepershift3').textContent = holidayTotals3[holidayName].nightpriceTotal.toFixed(2).replace(/\B(?=(\d{3})+(?!\d))/g, ",");

            document.getElementById(holidayName + '_priceperday3').textContent = holidayTotals3[holidayName].totalshift.toFixed(2).replace(/\B(?=(\d{3})+(?!\d))/g, ",");
//---------------------------------------------------------------------------------------------------------------------------------------------------------

            document.getElementById(holidayName + '_daycostshift3').textContent = holidayTotals3[holidayName].daycostTotal.toFixed(2).replace(/\B(?=(\d{3})+(?!\d))/g, ",");
            document.getElementById(holidayName + '_nightcostshift3').textContent = holidayTotals3[holidayName].nightcostTotal.toFixed(2).replace(/\B(?=(\d{3})+(?!\d))/g, ",");

            document.getElementById(holidayName + '_costperday3').textContent = holidayTotals3[holidayName].totalcostshift.toFixed(2).replace(/\B(?=(\d{3})+(?!\d))/g, ",");

//----------------------------------------------------------------------------------------------------------------------------------------------------------
            document.getElementById(holidayName + '_dayotshift3').textContent = holidayTotals3[holidayName].dayotTotal.toFixed(2).replace(/\B(?=(\d{3})+(?!\d))/g, ",");
            document.getElementById(holidayName + '_nightotshift3').textContent = holidayTotals3[holidayName].nightotTotal.toFixed(2).replace(/\B(?=(\d{3})+(?!\d))/g, ",");

            document.getElementById(holidayName + '_otperday3').textContent = holidayTotals3[holidayName].totalotshift.toFixed(2).replace(/\B(?=(\d{3})+(?!\d))/g, ",");
        }
    }

    // special request approvel view model
    function speacial_calculateTotal3() {
        var holidayTotals3 = {};

        var inputFields3 = document.querySelectorAll('.speacial_holiday-input3');

        inputFields3.forEach(function (inputField3) {
            var holidayName = inputField3.getAttribute('speacial_data-holiday3');
            var time3 = inputField3.getAttribute('speacial_data-time3');
            var inputValue3 = parseFloat(inputField3.value) || null;

            if (!holidayTotals3[holidayName]) {
                holidayTotals3[holidayName] = {
                    dayTotal: 0,
                    nightTotal: 0
                };
            }

            if (time3 === 'day') {
                holidayTotals3[holidayName].dayTotal += inputValue3;
            } else if (time3 === 'night') {
                holidayTotals3[holidayName].nightTotal += inputValue3;
            }
        });

        for (var holidayName in holidayTotals3) {
            document.getElementById('special_app_' + holidayName + '_daytotal').textContent = holidayTotals3[
                    holidayName]
                .dayTotal;
            document.getElementById('special_app_' + holidayName + '_nighttotal').textContent = holidayTotals3[
                    holidayName]
                .nightTotal;
        }
    }

    // normal rewuest view model
    function calculateTotal4() {
        var holidayTotals3 = {};

        var inputFields3 = document.querySelectorAll('.holiday-input3');

        inputFields3.forEach(function (inputField3) {
            var jobtitle = inputField3.getAttribute('jobtitle_id3');
            var holidayName = inputField3.getAttribute('data-holiday3');
            var time3 = inputField3.getAttribute('data-time3');
            var inputValue3 = parseFloat(inputField3.value) || null;

            if (!holidayTotals3[holidayName]) {
                holidayTotals3[holidayName] = {
                    dayTotal: 0,
                    nightTotal: 0,
                    daypriceTotal: 0,
                    nightpriceTotal: 0,
                    totalshift:0,
                    daycostTotal: 0,
                    nightcostTotal: 0,
                    totalcostshift:0,
                    dayotTotal: 0,
                    nightotTotal: 0,
                    totalotshift:0,
                };
            }

            if (time3 === 'day') {
                holidayTotals3[holidayName].dayTotal += inputValue3;
            } else if (time3 === 'night') {
                holidayTotals3[holidayName].nightTotal += inputValue3;
            }

            //------------------------------------------------------------------------------------------------------------------------------------
            // Calculate price_per_shift
            var shiftvalue = $('#' + jobtitle + '_shiftrate3').val();
            var price_per_shift = shiftvalue * inputValue3;
            
            // Accumulate price_per_shift for each holiday
            if (time3 === 'day') {
                holidayTotals3[holidayName].daypriceTotal += price_per_shift;
            } else if (time3 === 'night') {
                holidayTotals3[holidayName].nightpriceTotal += price_per_shift;
            }

           // Update day and night price per shift (assuming these are HTML elements)
            $('#view_' + holidayName + '_daypricepershift').text(holidayTotals3[holidayName].daypriceTotal);
            $('#view_' + holidayName + '_nightpricepershift').text(holidayTotals3[holidayName].nightpriceTotal);

            // Calculate total shift
            var totalShift = holidayTotals3[holidayName].daypriceTotal + holidayTotals3[holidayName].nightpriceTotal;
            holidayTotals3[holidayName].totalshift = totalShift;

        //------------------------------------------------------------------------------------------------------------------------------------
            // Calculate cost_per_shift
            var costshiftvalue = $('#' + jobtitle + '_salaryrate3').val();
            var costprice_per_shift = costshiftvalue * inputValue3;
            
            // Accumulate cost_per_shift for each holiday
            if (time3 === 'day') {
                holidayTotals3[holidayName].daycostTotal += costprice_per_shift;
            } else if (time3 === 'night') {
                holidayTotals3[holidayName].nightcostTotal += costprice_per_shift;
            }

           // Update day and night cost per shift (assuming these are HTML elements)
            $('#view_' + holidayName + '_daycostshift').text(holidayTotals3[holidayName].daycostTotal);
            $('#view_' + holidayName + '_nightcostshift').text(holidayTotals3[holidayName].nightcostTotal);

            // Calculate total cost shift
            var costtotalShift = holidayTotals3[holidayName].daycostTotal + holidayTotals3[holidayName].nightcostTotal;
            holidayTotals3[holidayName].totalcostshift = costtotalShift;

        //------------------------------------------------------------------------------------------------------------------------------------
            // Calculate extra OT_per_shift
            var otshiftvalue = $('#' + jobtitle + '_otrate3').val();
            var otprice_per_shift = otshiftvalue * inputValue3;
            // console.log(time3,otshiftvalue,inputValue3,otprice_per_shift);
         
            // Accumulate  extra OT_per_shift for each holiday
            if (time3 === 'day') {
                holidayTotals3[holidayName].dayotTotal += otprice_per_shift;
                // console.log(time3,inputValue3,otshiftvalue,otprice_per_shift,holidayTotals3[holidayName]);
            } else if (time3 === 'night') {
                holidayTotals3[holidayName].nightotTotal += otprice_per_shift;
            }

           // Update day and night  extra OT per shift (assuming these are HTML elements)
            $('#view_' + holidayName + '_dayotshift').text(holidayTotals3[holidayName].dayotTotal);
            $('#view_' + holidayName + '_nightotshift').text(holidayTotals3[holidayName].nightotTotal);

            // Calculate total OT shift
            var ottotalShift = holidayTotals3[holidayName].dayotTotal + holidayTotals3[holidayName].nightotTotal;
            holidayTotals3[holidayName].totalotshift = ottotalShift;
        });
        // console.log(holidayTotals3);

        for (var holidayName in holidayTotals3) {
            document.getElementById('view_' + holidayName + '_daytotal').textContent = holidayTotals3[holidayName].dayTotal;
            document.getElementById('view_' + holidayName + '_nighttotal').textContent = holidayTotals3[holidayName].nightTotal;

//----------------------------------------------------------------------------------------------------------------------------------------------------------
            document.getElementById('view_' + holidayName + '_daypricepershift').textContent = holidayTotals3[holidayName].daypriceTotal.toFixed(2).replace(/\B(?=(\d{3})+(?!\d))/g, ",");
            document.getElementById('view_' + holidayName + '_nightpricepershift').textContent = holidayTotals3[holidayName].nightpriceTotal.toFixed(2).replace(/\B(?=(\d{3})+(?!\d))/g, ",");

            document.getElementById('view_' + holidayName + '_priceperday').textContent = holidayTotals3[holidayName].totalshift.toFixed(2).replace(/\B(?=(\d{3})+(?!\d))/g, ",");
//---------------------------------------------------------------------------------------------------------------------------------------------------------

            document.getElementById('view_' + holidayName + '_daycostshift').textContent = holidayTotals3[holidayName].daycostTotal.toFixed(2).replace(/\B(?=(\d{3})+(?!\d))/g, ",");
            document.getElementById('view_' + holidayName + '_nightcostshift').textContent = holidayTotals3[holidayName].nightcostTotal.toFixed(2).replace(/\B(?=(\d{3})+(?!\d))/g, ",");

            document.getElementById('view_' + holidayName + '_costperday').textContent = holidayTotals3[holidayName].totalcostshift.toFixed(2).replace(/\B(?=(\d{3})+(?!\d))/g, ",");

//----------------------------------------------------------------------------------------------------------------------------------------------------------
            document.getElementById('view_' + holidayName + '_dayotshift').textContent = holidayTotals3[holidayName].dayotTotal.toFixed(2).replace(/\B(?=(\d{3})+(?!\d))/g, ",");
            document.getElementById('view_' + holidayName + '_nightotshift').textContent = holidayTotals3[holidayName].nightotTotal.toFixed(2).replace(/\B(?=(\d{3})+(?!\d))/g, ",");

            document.getElementById('view_' + holidayName + '_otperday').textContent = holidayTotals3[holidayName].totalotshift.toFixed(2).replace(/\B(?=(\d{3})+(?!\d))/g, ",");
        }
    }

    // spectial rewuest view model
    function speacial_calculateTotal4() {
        var holidayTotals3 = {};

        var inputFields3 = document.querySelectorAll('.speacial_holiday-input3');

        inputFields3.forEach(function (inputField3) {
            var holidayName = inputField3.getAttribute('speacial_data-holiday3');
            var time3 = inputField3.getAttribute('speacial_data-time3');
            var inputValue3 = parseFloat(inputField3.value) || null;

            if (!holidayTotals3[holidayName]) {
                holidayTotals3[holidayName] = {
                    dayTotal: 0,
                    nightTotal: 0
                };
            }

            if (time3 === 'day') {
                holidayTotals3[holidayName].dayTotal += inputValue3;
            } else if (time3 === 'night') {
                holidayTotals3[holidayName].nightTotal += inputValue3;
            }
        });

        for (var holidayName in holidayTotals3) {
            document.getElementById('special_view_' + holidayName + '_daytotal').textContent = holidayTotals3[
                    holidayName]
                .dayTotal;
            document.getElementById('special_view_' + holidayName + '_nighttotal').textContent = holidayTotals3[
                    holidayName]
                .nightTotal;
        }
    }
    // var inputFields2 = document.querySelectorAll('.holiday-input2');
    // inputFields2.forEach(function(inputField2) {
    //     inputField2.addEventListener('keyup', calculateTotal2);
    // });
</script>


<script>
    // normal request form reset
    $('#formModal').on('hidden.bs.modal', function () {
        // Reset the form
        $('#formTitle')[0].reset();

        // Reset the select options
        $('#customer, #subcustomer, #area').val('').trigger('change');
        $('#subregion_id').val('');
        //reset table field
        $('.holiday-input').val('');
        //reset table footercount
        $('.requesttotal').text('0');
        // Clear the result message
        $('#form_result').html('');
    });

    // normal request edit form reset
    $('#formModal2').on('hidden.bs.modal', function () {
        // Reset the form
        $('#formTitle2')[0].reset();

        // Reset the select options
        $('#customer2, #subcustomer2, #area2').val('').trigger('change');
        $('#subregion_id2').val('');
        //reset table field
        $('.holiday-input2').val('');
        //reset table footercount
        $('.requesttotal2').text('0');

        // Clear the result message
        $('#form_result2').html('');
    });

    // normal request approvel form reset
    $('#approveconfirmModal').on('hidden.bs.modal', function () {
        // Reset the select options
        $('#app_customer, #app_subcustomer, #app_area').val('').trigger('change');
        $('#app_subregion_id').val('');
        //reset table field
        $('.holiday-input3').val('');
        //reset table footercount
        $('.approvelrequesttotal').text('0');
    });

    // normal request view form reset
    $('#viewModal').on('hidden.bs.modal', function () {
        // Reset the select options
        $('#view_customer, #view_subcustomer, #view_area').val('').trigger('change');
        $('#view_subregion_id').val('');
        //reset table field
        $('.holiday-input3').val('');
        //reset table footercount
        $('.viewrequesttotal').text('0');
    });

    // Special request form reset
    $('#specialrequestformModal').on('hidden.bs.modal', function () {
        // Reset the form
        $('#special_formTitle')[0].reset();

        // Reset the select options
        $('#speacial_customer, #speacial_subcustomer, #speacial_area').val('').trigger('change');
        $('#speacial_subregion_id').val('');
        //reset table field
        $('.speacial_holiday-input').val('');
        //reset table footercount
        $('.speacial_total').text('0');

    });

    // Special request edit form reset
    $('#editspecialrequestformModal').on('hidden.bs.modal', function () {
        // Reset the form
        $('#special_formTitle2')[0].reset();

        // Reset the select options
        $('#speacial_customer2, #speacial_subcustomer2, #speacial_area2')
            .val('').trigger('change');
        $('#speacial_subregion_id2').val('');
        //reset table field
        $('.speacial_holiday-input2').val('');
        //reset table footercount
        $('.speacial_total2').text('0');
    });

    // special request approvel form reset
    $('#special_approveconfirmModal').on('hidden.bs.modal', function () {
        // Reset the select options
        $('#special_app_customer, #special_app_subcustomer, #special_app_area').val('').trigger('change');
        $('#special_app_subregion_id').val('');
        //reset table field
        $('.speacial_holiday-input3').val('');
        //reset table footercount
        $('.special_approvelrequesttotal').text('0');
    });

    // special request view form reset
    $('#special_viewModal').on('hidden.bs.modal', function () {
        // Reset the select options
        $('#special_view_customer, #special_view_subcustomer, #special_view_area').val('').trigger('change');
        $('#special_view_subregion_id').val('');
        //reset table field
        $('.speacial_holiday-input3').val('');
        //reset table footercount
        $('.special_viewrequesttotal').text('0');
    });

     // document view form reset
     $('#document_viewModal').on('hidden.bs.modal', function () {
    $('#tbldocument').DataTable().destroy();
    $('#tbldocumentbody').empty();
    });
</script>

<script>
     function detailstable(){
        
        var clientname = '';
        var branchname = '';
        var branchname2 = '';

        var weekday_day = 0;
        var weekday_night = 0;
        var saturday_day = 0;
        var saturday_night = 0;
        var sunday_day = 0;
        var sunday_night = 0;
        var holiday_day = 0;
        var holiday_night = 0;
        var specialday_day = 0;
        var specialday_night = 0;
        var specialassigmentday_day = 0;
        var specialassigmentday_night = 0;
   
            $('#tbldocument').DataTable({
            "destroy": true,
            "processing": true,
            "serverSide": true,
            paging: false,
            "scrollY": 500,
            "scrollX": true,
            "responsive": true,
            ajax: {
                url: scripturl + '/cadrerdetailslist.php',

                type: "POST", // you can use GET


            },
            dom: "<'row'<'col-sm-7'B><'col-sm-5'f>>" + "<'row'<'col-sm-12'tr>>" +
                "<'row'<'col-sm-5'i>>",

            "buttons": [{
                    extend: 'csv',
                    className: 'btn btn-success btn-sm',
                    title: 'Authorized Cadre Details - Gajashakthi Security Service (PVT) LTD',
                    text: '<i class="fas fa-file-csv mr-2"></i> CSV',
                },
                // { 
                //     extend: 'print', 
                //     title: 'Authorized Cadre Details',
                //     className: 'btn btn-primary btn-sm', 
                //     text: '<i class="fas fa-print mr-2"></i> Print',
                //     customize: function ( win ) {
                //         $(win.document.body).find( 'table' )
                //             .addClass( 'compact' )
                //             .css( 'font-size', 'inherit' );
                //     }, 
                // },
                {
                    extend: 'excel',
                    title: 'Authorized Cadre Details - Gajashakthi Security Service (PVT) LTD',
                    className: 'btn btn-success btn-sm',
                    text: '<i class="fas fa-file-excel mr-2"></i> Excel',
                },

            ],
            "order": [
                [0, "desc"]
            ],
            "columns": [{
                    "data": "id"
                },
                {
                    "data": "name"
                },
                {
                    "data": "branch_name"
                },
                {
                    "data": "subregion"
                },
                {
                    "data": "title"
                },
                {
                    "data": "fromdate"
                },
                {
                    "data": "todate"
                },
                {
                    "targets": -1,
                    "className": 'text-center',
                    "data": null,
                    "render": function (data, type, full) {
                        if (full['holiday_id'] == 3) {
                            if (full['shift_id'] == 2) {
                                weekday_day=weekday_day+parseInt(full['count']);
                                $('#weekday_day').text(weekday_day);
                                return full['count'];
                            } else {
                                return '';
                            }
                        } else {
                            return '';
                        }
                    }

                }, {
                    "targets": -1,
                    "className": 'text-center',
                    "data": null,
                    "render": function (data, type, full) {
                        if (full['holiday_id'] == 3) {
                            if (full['shift_id'] == 3) {
                                weekday_night=weekday_night+parseInt(full['count']);
                                $('#weekday_night').text(weekday_night);
                                return full['count'];
                            } else {
                                return '';
                            }
                        } else {
                            return '';
                        }
                    }
                },
                {
                    "targets": -1,
                    "className": 'text-center',
                    "data": null,
                    "render": function (data, type, full) {
                        if (full['holiday_id'] == 4) {
                            if (full['shift_id'] == 2) {
                                saturday_day=saturday_day+parseInt(full['count']);
                                $('#saturday_day').text(saturday_day);
                                return full['count'];
                            } else {
                                return '';
                            }
                        } else {
                            return '';
                        }
                    }

                }, {
                    "targets": -1,
                    "className": 'text-center',
                    "data": null,
                    "render": function (data, type, full) {
                        if (full['holiday_id'] == 4) {
                            if (full['shift_id'] == 3) {
                                saturday_night=saturday_night+parseInt(full['count']);
                                $('#saturday_night').text(saturday_night);
                                return full['count'];
                            } else {
                                return '';
                            }
                        } else {
                            return '';
                        }
                    }
                },
                {
                    "targets": -1,
                    "className": 'text-center',
                    "data": null,
                    "render": function (data, type, full) {
                        if (full['holiday_id'] == 5) {
                            if (full['shift_id'] == 2) {
                                sunday_day=sunday_day+parseInt(full['count']);
                                $('#sunday_day').text(sunday_day);
                                return full['count'];
                            } else {
                                return '';
                            }
                        } else {
                            return '';
                        }
                    }

                }, {
                    "targets": -1,
                    "className": 'text-center',
                    "data": null,
                    "render": function (data, type, full) {
                        if (full['holiday_id'] == 5) {
                            if (full['shift_id'] == 3) {
                                sunday_night=sunday_night+parseInt(full['count']);
                                $('#sunday_night').text(sunday_night);
                                return full['count'];
                            } else {
                                return '';
                            }
                        } else {
                            return '';
                        }
                    }
                },
                {
                    "targets": -1,
                    "className": 'text-center',
                    "data": null,
                    "render": function (data, type, full) {
                        if (full['holiday_id'] == 1) {
                            if (full['shift_id'] == 2) {
                                holiday_day=holiday_day+parseInt(full['count']);
                                $('#holiday_day').text(holiday_day);
                                return full['count'];
                            } else {
                                return '';
                            }
                        } else {
                            return '';
                        }
                    }

                }, {
                    "targets": -1,
                    "className": 'text-center',
                    "data": null,
                    "render": function (data, type, full) {
                        if (full['holiday_id'] == 1) {
                            if (full['shift_id'] == 3) {
                                holiday_night=holiday_night+parseInt(full['count']);
                                $('#holiday_night').text(holiday_night);
                                return full['count'];
                            } else {
                                return '';
                            }
                        } else {
                            return '';
                        }
                    }
                },
                {
                    "targets": -1,
                    "className": 'text-center',
                    "data": null,
                    "render": function (data, type, full) {
                        if (full['holiday_id'] == 2) {
                            if (full['shift_id'] == 2) {
                                specialday_day=specialday_day+parseInt(full['count']);
                                $('#specialday_day').text(specialday_day);
                                return full['count'];
                            } else {
                                return '';
                            }
                        } else {
                            return '';
                        }
                    }

                }, {
                    "targets": -1,
                    "className": 'text-center',
                    "data": null,
                    "render": function (data, type, full) {
                        if (full['holiday_id'] == 2) {
                            if (full['shift_id'] == 3) {
                                specialday_night=specialday_night+parseInt(full['count']);
                                $('#specialday_night').text(specialday_night);
                                return full['count'];
                            } else {
                                return '';
                            }
                        } else {
                            return '';
                        }
                    }
                },
                {
                    "targets": -1,
                    "className": 'text-center',
                    "data": null,
                    "render": function (data, type, full) {
                        if (full['holiday_id'] == 6) {
                            if (full['shift_id'] == 2) {
                                specialassigmentday_day=specialassigmentday_day+parseInt(full['count']);
                                $('#specialassigmentday_day').text(specialassigmentday_day);
                                return full['count'];
                            } else {
                                return '';
                            }
                        } else {
                            return '';
                        }
                    }

                }, {
                    "targets": -1,
                    "className": 'text-center',
                    "data": null,
                    "render": function (data, type, full) {
                        if (full['holiday_id'] == 6) {
                            if (full['shift_id'] == 3) {
                                specialassigmentday_night=specialassigmentday_night+parseInt(full['count']);
                                $('#specialassigmentday_night').text(specialassigmentday_night);
                                return full['count'];
                            } else {
                                return '';
                            }
                        } else {
                            return '';
                        }
                    }
                },

            ],

            drawCallback: function (settings) {
                $('[data-toggle="tooltip"]').tooltip();
            }
        });
        
        }
      
</script>
<script>
    // Disable the select element when the document is ready
    document.addEventListener('DOMContentLoaded', function () {
        document.getElementById('app_customer').disabled = true;
        document.getElementById('app_subcustomer').disabled = true;
        document.getElementById('app_area').disabled = true;
        document.getElementById('app_fromdate').disabled = true;
        document.getElementById('app_todate').disabled = true;
        document.getElementById('app_shift').disabled = true;
    });



    function toggleFullscreen() {
        $('#formModal .modal-dialog').toggleClass('modal-fullscreen');
        $('#formModal .modal-dialog').toggleClass('modal-xl');
    }
    $('#toggleFullscreen').on('click', toggleFullscreen);

    function edit_toggleFullscreen() {
        $('#formModal2 .modal-dialog').toggleClass('modal-fullscreen');
        $('#formModal2 .modal-dialog').toggleClass('modal-xl');
    }
    $('#edit_toggleFullscreen').on('click', edit_toggleFullscreen);


    function app_toggleFullscreen() {
        $('#approveconfirmModal .modal-dialog').toggleClass('modal-fullscreen');
        $('#approveconfirmModal .modal-dialog').toggleClass('modal-xl');
    }
    $('#approvel_toggleFullscreen').on('click', app_toggleFullscreen);


    function view_toggleFullscreen() {
        $('#viewModal .modal-dialog').toggleClass('modal-fullscreen');
        $('#viewModal .modal-dialog').toggleClass('modal-xl');
    }
    $('#view_toggleFullscreen').on('click', view_toggleFullscreen);


    // -----------------------------------------------------------------------
    // special part
    function special_toggleFullscreen() {
        $('#specialrequestformModal .modal-dialog').toggleClass('modal-fullscreen');
        $('#specialrequestformModal .modal-dialog').toggleClass('modal-xl');
    }
    $('#special_toggleFullscreen').on('click', special_toggleFullscreen);

    function editspecial_toggleFullscreen() {
        $('#editspecialrequestformModal .modal-dialog').toggleClass('modal-fullscreen');
        $('#editspecialrequestformModal .modal-dialog').toggleClass('modal-xl');
    }
    $('#editspecial_toggleFullscreen').on('click', editspecial_toggleFullscreen);


    function special_app_toggleFullscreen() {
        $('#special_approveconfirmModal .modal-dialog').toggleClass('modal-fullscreen');
        $('#special_approveconfirmModal .modal-dialog').toggleClass('modal-xl');
    }
    $('#special_approvel_toggleFullscreen').on('click', special_app_toggleFullscreen);


    function special_view_toggleFullscreen() {
        $('#special_viewModal .modal-dialog').toggleClass('modal-fullscreen');
        $('#special_viewModal .modal-dialog').toggleClass('modal-xl');
    }
    $('#special_view_toggleFullscreen').on('click', special_view_toggleFullscreen);
</script>


@endsection