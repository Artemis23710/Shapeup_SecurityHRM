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

    <div class="container-fluid mt-2 p-0 p-2">
        <div class="card">
            <div class="card-body p-0 p-2">
                <div class="row">
                    <div class="col-12">
                        <button type="button" class="btn btn-danger btn-sm fa-pull-right ml-2" name="special_request" id="special_request"><i class="fas fa-plus mr-2"></i>Special Request</button>
                        <button type="button" class="btn btn-primary btn-sm fa-pull-right" name="create_record" id="create_record"><i class="fas fa-plus mr-2"></i>New Request</button>
                    </div>
                    <div class="col-12">
                        <hr class="border-dark">
                    </div>
                    <div class="col-12">
                        <div class="center-block fix-width scroll-inner">
                            <table class="table table-striped table-bordered table-sm small nowrap" style="width: 100%" id="dataTable">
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

    <!-- Modal Area Start -->

    {{-- ===================== NORMAL REQUEST: ADD & EDIT ===================== --}}
    <div class="modal fade" id="formModal" data-backdrop="static" data-keyboard="false" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-xl">
            <div class="modal-content">
                <div class="modal-header p-2">
                    <h5 class="modal-title" id="normal_modal_title">Create Authorized Cadre</h5>
                    <button type="button" class="close" id="toggleFullscreen" aria-label="Fullscreen"><i class="far fa-window-maximize"></i></button>
                    <button type="button" class="close ml-2" data-dismiss="modal" aria-label="Close">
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
                                        <select name="customer" id="customer" class="form-control form-control-sm formtitleselect" style="width: 100%;" required>
                                            <option value="">Select Client</option>
                                            @foreach($customers as $customer)
                                            <option value="{{$customer->id}}">{{$customer->name}}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                    <select hidden name="subcustomer" id="subcustomer" class="form-control form-control-sm">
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
                                        <input type="date" class="form-control form-control-sm" name="fromdate" id="fromdate" value="<?php echo date('Y-m-d') ?>" required>
                                    </div>
                                    <div class="col-3">
                                        <label class="small font-weight-bold text-dark">To Date*</label>
                                        <input type="date" class="form-control form-control-sm" name="todate" id="todate" value="<?php echo date('Y-m-d') ?>" required>
                                    </div>
                                    <input type="hidden" name="subregion_id" id="subregion_id">
                                </div>
                                <div class="form-row mb-1" id="newbusiness_wrap">
                                    <div class="col-4">
                                        <label class="small font-weight-bold text-dark">New Business*</label><br>
                                        <select name="newbusiness" id="newbusiness" class="form-control form-control-sm">
                                            <option value="0">Select New Business</option>
                                            @foreach($newbusinessproposals as $newbusinessproposal)
                                            <option value="{{$newbusinessproposal->id}}">{{$newbusinessproposal->document_no}}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                </div>
                                <hr>

                                <div class="center-block fix-width scroll-inner">
                                    <table class="table table-striped table-bordered table-sm small nowrap" id="tableorder">
                                        <thead>
                                            <tr>
                                                <th></th>
                                                <th>Shift Rate</th>
                                                <th>Salary Rate</th>
                                                <th>Extra OT Rate</th>
                                                @foreach($holidays as $holiday)
                                                <th colspan="2" id="{{$holiday->id}}" class="text-center">{{$holiday->name}}</th>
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
                                                <th id="{{$title->id}}">{{$title->title}}</th>
                                                <td class="text-center">
                                                    <input type="number" class="text-center rate-input"
                                                        jobtitle_id="{{$title->id}}"
                                                        style="width: 70px;border: none; background-color: transparent"
                                                        id="{{$title->id}}_shiftrate" name="{{$title->id}}_shiftrate" value="">
                                                </td>
                                                <td>
                                                    <input type="number" class="text-center rate-input salaryrate-input"
                                                        jobtitle_id="{{$title->id}}"
                                                        style="width: 70px;border: none; background-color: transparent"
                                                        id="{{$title->id}}_salaryrate" name="{{$title->id}}_salaryrate" value="">
                                                </td>
                                                <td>
                                                    <input type="number" class="text-center rate-input otrate-input"
                                                        jobtitle_id="{{$title->id}}"
                                                        style="width: 70px;border: none; background-color: transparent"
                                                        id="{{$title->id}}_otrate" name="{{$title->id}}_otrate" value="">
                                                </td>
                                                @foreach($holidays as $holiday)
                                                <td class="text-center">
                                                    <input type="number" class="text-center holiday-input"
                                                        jobtitle_id="{{$title->id}}" shift_id="2"
                                                        holiday_id="{{$holiday->id}}" data-holiday="{{$holiday->name}}" data-time="day"
                                                        style="width: 55px;border: none; background-color: transparent"
                                                        id="{{$title->title}}{{$holiday->name}}_day"
                                                        name="{{$title->title}}{{$holiday->name}}_day" value="">
                                                </td>
                                                <td class="text-center">
                                                    <input type="number" class="text-center holiday-input"
                                                        jobtitle_id="{{$title->id}}" shift_id="3"
                                                        holiday_id="{{$holiday->id}}" data-holiday="{{$holiday->name}}" data-time="night"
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
                                                <th id="{{$holiday->name}}_nighttotal" class="text-center requesttotal">0</th>
                                                @endforeach
                                            </tr>
                                            <tr class="line-break">
                                                <td colspan="5">&nbsp;</td>
                                            </tr>
                                            <tr style="font-weight: bold;background-color: darkseagreen;color: black;">
                                                <td colspan="4" class="text-left">Price Per Shift:</td>
                                                @foreach($holidays as $holiday)
                                                <th id="{{$holiday->name}}_daypricepershift" class="text-center pricepershift">0</th>
                                                <th id="{{$holiday->name}}_nightpricepershift" class="text-center pricepershift">0</th>
                                                @endforeach
                                            </tr>
                                            <tr style="font-weight: bold;background-color: darkseagreen;color: black;">
                                                <td colspan="4" class="text-left">Price Per Day:</td>
                                                @foreach($holidays as $holiday)
                                                <th></th>
                                                <th id="{{$holiday->name}}_priceperday" class="text-center priceperday">0</th>
                                                @endforeach
                                            </tr>
                                            <tr class="line-break">
                                                <td colspan="5">&nbsp;</td>
                                            </tr>
                                            <tr style="font-weight: bold;background-color: darkseagreen;color: black;">
                                                <td colspan="4" class="text-left">Cost Per Shift:</td>
                                                @foreach($holidays as $holiday)
                                                <th id="{{$holiday->name}}_daycostshift" class="text-center costshift">0</th>
                                                <th id="{{$holiday->name}}_nightcostshift" class="text-center costshift">0</th>
                                                @endforeach
                                            </tr>
                                            <tr style="font-weight: bold;background-color: darkseagreen;color: black;">
                                                <td colspan="4" class="text-left">Cost Per Day:</td>
                                                @foreach($holidays as $holiday)
                                                <th></th>
                                                <th id="{{$holiday->name}}_costperday" class="text-center costperday">0</th>
                                                @endforeach
                                            </tr>
                                            <tr class="line-break">
                                                <td colspan="5">&nbsp;</td>
                                            </tr>
                                            <tr style="font-weight: bold;background-color: darkseagreen;color: black;">
                                                <td colspan="4" class="text-left">OT Rate Per Shift:</td>
                                                @foreach($holidays as $holiday)
                                                <th id="{{$holiday->name}}_dayotshift" class="text-center otshift">0</th>
                                                <th id="{{$holiday->name}}_nightotshift" class="text-center otshift">0</th>
                                                @endforeach
                                            </tr>
                                            <tr style="font-weight: bold;background-color: darkseagreen;color: black;">
                                                <td colspan="4" class="text-left">OT Rate Per Day:</td>
                                                @foreach($holidays as $holiday)
                                                <th></th>
                                                <th id="{{$holiday->name}}_otperday" class="text-center otperday">0</th>
                                                @endforeach
                                            </tr>
                                        </tfoot>
                                    </table>
                                </div>

                                <div class="form-group mt-3">
                                    <button type="button" name="btncreateorder" id="btncreateorder" class="btn btn-primary btn-sm fa-pull-right px-4"><i class="fas fa-plus"></i>&nbsp;Create Request</button>
                                </div>
                                <input name="submitBtn" type="submit" value="Save" id="submitBtn" class="d-none">
                                <input type="hidden" name="hidden_id" id="normal_hidden_id">
                                <input type="hidden" id="normal_form_mode" value="add">
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- ===================== NORMAL REQUEST: APPROVE & VIEW ===================== --}}
    <div class="modal fade" id="approveconfirmModal" data-backdrop="static" data-keyboard="false" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-xl">
            <div class="modal-content">
                <div class="modal-header p-2">
                    <h5 class="modal-title" id="app_modal_title">Approve Authorized Cadre Details</h5>
                    <button type="button" class="close" id="approvel_toggleFullscreen" aria-label="Fullscreen"><i class="far fa-window-maximize"></i></button>
                    <button type="button" class="close ml-2" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body">
                    <div class="row">
                        <div class="col-12">
                            <form method="post" id="formTitle3" class="form-horizontal">
                                {{ csrf_field() }}
                                <div class="form-row mb-1">
                                    <div class="col-3">
                                        <label class="small font-weight-bold text-dark">Main Client*</label>
                                        <select name="app_customer" id="app_customer" class="form-control form-control-sm" disabled>
                                            <option value="">Select Client</option>
                                            @foreach($customers as $customer)
                                            <option value="{{$customer->id}}">{{$customer->name}}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                    <select hidden name="app_subcustomer" id="app_subcustomer" class="form-control form-control-sm" disabled>
                                        <option value="">Select Sub Client</option>
                                        @foreach($subcustomer as $subcustomers)
                                        <option value="{{$subcustomers->id}}">{{$subcustomers->sub_name}}</option>
                                        @endforeach
                                    </select>
                                    <div class="col-3">
                                        <label class="small font-weight-bold text-dark">Branch*</label>
                                        <select name="app_area" id="app_area" class="form-control form-control-sm" disabled>
                                            <option value="">Select Branch</option>
                                            @foreach($areas as $area)
                                            <option value="{{$area->id}}">{{$area->branch_name}}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                    <div class="col-3">
                                        <label class="small font-weight-bold text-dark">From Date*</label>
                                        <input type="date" class="form-control form-control-sm" name="app_fromdate" id="app_fromdate" value="<?php echo date('Y-m-d') ?>" disabled>
                                    </div>
                                    <div class="col-3">
                                        <label class="small font-weight-bold text-dark">To Date*</label>
                                        <input type="date" class="form-control form-control-sm" name="app_todate" id="app_todate" value="<?php echo date('Y-m-d') ?>" disabled>
                                    </div>
                                    <input type="hidden" name="app_subregion_id" id="app_subregion_id">
                                </div>
                                <hr>

                                <div class="center-block fix-width scroll-inner">
                                    <table class="table table-striped table-bordered table-sm small nowrap" id="app_tableorder">
                                        <thead>
                                            <tr>
                                                <th></th>
                                                <th>Shift Rate</th>
                                                <th>Salary Rate</th>
                                                <th>Extra OT Rate</th>
                                                @foreach($holidays as $holiday)
                                                <th colspan="2" id="{{$holiday->id}}" class="text-center">{{$holiday->name}}</th>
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
                                                <th id="{{$holiday->name}}_daytotal3" class="text-center approvelrequesttotal">0</th>
                                                <th id="{{$holiday->name}}_nighttotal3" class="text-center approvelrequesttotal">0</th>
                                                @endforeach
                                            </tr>
                                            <tr class="line-break">
                                                <td colspan="5">&nbsp;</td>
                                            </tr>
                                            <tr style="font-weight: bold;background-color: darkseagreen;color: black;">
                                                <td colspan="4" class="text-left">Price Per Shift:</td>
                                                @foreach($holidays as $holiday)
                                                <th id="{{$holiday->name}}_daypricepershift3" class="text-center pricepershift">0</th>
                                                <th id="{{$holiday->name}}_nightpricepershift3" class="text-center pricepershift">0</th>
                                                @endforeach
                                            </tr>
                                            <tr style="font-weight: bold;background-color: darkseagreen;color: black;">
                                                <td colspan="4" class="text-left">Price Per Day:</td>
                                                @foreach($holidays as $holiday)
                                                <th></th>
                                                <th id="{{$holiday->name}}_priceperday3" class="text-center priceperday">0</th>
                                                @endforeach
                                            </tr>
                                            <tr class="line-break">
                                                <td colspan="5">&nbsp;</td>
                                            </tr>
                                            <tr style="font-weight: bold;background-color: darkseagreen;color: black;">
                                                <td colspan="4" class="text-left">Cost Per Shift:</td>
                                                @foreach($holidays as $holiday)
                                                <th id="{{$holiday->name}}_daycostshift3" class="text-center costshift">0</th>
                                                <th id="{{$holiday->name}}_nightcostshift3" class="text-center costshift">0</th>
                                                @endforeach
                                            </tr>
                                            <tr style="font-weight: bold;background-color: darkseagreen;color: black;">
                                                <td colspan="4" class="text-left">Cost Per Day:</td>
                                                @foreach($holidays as $holiday)
                                                <th></th>
                                                <th id="{{$holiday->name}}_costperday3" class="text-center costperday">0</th>
                                                @endforeach
                                            </tr>
                                            <tr class="line-break">
                                                <td colspan="5">&nbsp;</td>
                                            </tr>
                                            <tr style="font-weight: bold;background-color: darkseagreen;color: black;">
                                                <td colspan="4" class="text-left">OT Per Shift:</td>
                                                @foreach($holidays as $holiday)
                                                <th id="{{$holiday->name}}_dayotshift3" class="text-center otshift">0</th>
                                                <th id="{{$holiday->name}}_nightotshift3" class="text-center otshift">0</th>
                                                @endforeach
                                            </tr>
                                            <tr style="font-weight: bold;background-color: darkseagreen;color: black;">
                                                <td colspan="4" class="text-left">OT Per Day:</td>
                                                @foreach($holidays as $holiday)
                                                <th></th>
                                                <th id="{{$holiday->name}}_otperday3" class="text-center otperday">0</th>
                                                @endforeach
                                            </tr>
                                        </tfoot>
                                    </table>
                                </div>

                                <input type="hidden" name="hidden_id" id="hidden_id" />
                                <input type="hidden" name="app_level" id="app_level" value="1" />
                            </form>
                        </div>
                    </div>
                </div>
                <div class="modal-footer p-2" id="approve_footer">
                    <button type="button" name="approve_button" id="approve_button" class="btn btn-warning px-3 btn-sm">Approve</button>
                    <button type="button" class="btn btn-dark px-3 btn-sm" data-dismiss="modal">Cancel</button>
                </div>
            </div>
        </div>
    </div>

    {{-- ===================== SPECIAL REQUEST: ADD & EDIT ===================== --}}
    <div class="modal fade" id="specialrequestformModal" data-backdrop="static" data-keyboard="false" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-xl">
            <div class="modal-content">
                <div class="modal-header p-2">
                    <h5 class="specialrequestmodal-title" id="special_modal_title">Create Special Authorized Cadre</h5>
                    <button type="button" class="close" id="special_toggleFullscreen" aria-label="Fullscreen"><i class="far fa-window-maximize"></i></button>
                    <button type="button" class="close ml-2" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body">
                    <div class="row">
                        <div class="col-12">
                            <span id="special_form_result"></span>
                            <form method="post" id="special_formTitle" class="form-horizontal">
                                {{ csrf_field() }}
                                <div class="form-row mb-1">
                                    <div class="col-3">
                                        <label class="small font-weight-bold text-dark">Main Client*</label>
                                        <select name="speacial_customer" id="speacial_customer" class="form-control form-control-sm specialreqselect" style="width: 100%;" required>
                                            <option value="">Select Client</option>
                                            @foreach($customers as $customer)
                                            <option value="{{$customer->id}}">{{$customer->name}}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                    <select hidden name="speacial_subcustomer" id="speacial_subcustomer" class="form-control form-control-sm">
                                        <option value="">Select Sub Client</option>
                                    </select>
                                    <div class="col-3">
                                        <label class="small font-weight-bold text-dark">Branch*</label>
                                        <select name="speacial_area" id="speacial_area" class="form-control form-control-sm specialreqselect" style="width: 100%;" required>
                                            <option value="">Select Branch</option>
                                        </select>
                                    </div>
                                    <div class="col-3">
                                        <label class="small font-weight-bold text-dark">From Date*</label>
                                        <input type="date" class="form-control form-control-sm" name="speacial_fromdate" id="speacial_fromdate" value="<?php echo date('Y-m-d') ?>" required>
                                    </div>
                                    <div class="col-3">
                                        <label class="small font-weight-bold text-dark">To Date*</label>
                                        <input type="date" class="form-control form-control-sm" name="speacial_todate" id="speacial_todate" value="<?php echo date('Y-m-d') ?>" required>
                                    </div>
                                    <input type="hidden" name="speacial_subregion_id" id="speacial_subregion_id">
                                </div>
                                <hr>

                                <div class="center-block fix-width scroll-inner">
                                    <table class="table table-striped table-bordered table-sm small nowrap" id="speacial_tableorder">
                                        <thead>
                                            <tr>
                                                <th></th>
                                                @foreach($specialholidays as $specialholiday)
                                                <th colspan="2" id="speacial_{{$specialholiday->id}}" class="text-center">{{$specialholiday->name}}</th>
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
                                        <tbody id="speacial_tableorderbody">
                                            @foreach($titles as $title)
                                            <tr>
                                                <th id="speacial_{{$title->id}}">{{$title->title}}</th>
                                                @foreach($specialholidays as $specialholiday)
                                                <td class="text-center">
                                                    <input type="number" class="text-center speacial_holiday-input"
                                                        speacial_jobtitle_id="{{$title->id}}" speacial_shift_id="2"
                                                        speacial_holiday_id="{{$specialholiday->id}}"
                                                        speacial_data-holiday="{{$specialholiday->name}}"
                                                        speacial_data-time="day"
                                                        style="width: 150px;border: none; background-color: transparent; margin-right:-72px;margin-left: -72px"
                                                        id="speacial_{{$title->title}}{{$specialholiday->name}}_day"
                                                        name="speacial_{{$title->title}}{{$specialholiday->name}}_day" value="">
                                                </td>
                                                <td class="text-center">
                                                    <input type="number" class="text-center speacial_holiday-input"
                                                        speacial_jobtitle_id="{{$title->id}}" speacial_shift_id="3"
                                                        speacial_holiday_id="{{$specialholiday->id}}"
                                                        speacial_data-holiday="{{$specialholiday->name}}"
                                                        speacial_data-time="night"
                                                        style="width: 150px;border: none; background-color: transparent; margin-right:-72px;margin-left: -72px"
                                                        id="speacial_{{$title->title}}{{$specialholiday->name}}_night"
                                                        name="speacial_{{$title->title}}{{$specialholiday->name}}_night" value="">
                                                </td>
                                                @endforeach
                                            </tr>
                                            @endforeach
                                        </tbody>
                                        <tfoot>
                                            <tr style="font-weight: bold;font-size: 16px; background-color:#ffffbb">
                                                <td>Total:</td>
                                                @foreach($specialholidays as $specialholiday)
                                                <th id="speacial_{{$specialholiday->name}}_daytotal" class="text-center speacial_total">0</th>
                                                <th id="speacial_{{$specialholiday->name}}_nighttotal" class="text-center speacial_total">0</th>
                                                @endforeach
                                            </tr>
                                        </tfoot>
                                    </table>
                                </div>

                                <div class="form-group mt-3">
                                    <button type="button" name="speacial_btncreateorder" id="speacial_btncreateorder" class="btn btn-primary btn-sm fa-pull-right px-4"><i class="fas fa-plus"></i>&nbsp;Create Request</button>
                                </div>
                                <input name="speacial_submitBtn" type="submit" value="Save" id="speacial_submitBtn" class="d-none">
                                <input type="hidden" name="speacial_hidden_id" id="speacial_hidden_id">
                                <input type="hidden" id="special_form_mode" value="add">
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- ===================== SPECIAL REQUEST: APPROVE & VIEW ===================== --}}
    <div class="modal fade" id="special_approveconfirmModal" data-backdrop="static" data-keyboard="false" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-xl">
            <div class="modal-content">
                <div class="modal-header p-2">
                    <h5 class="special_modal-title" id="special_app_modal_title">Approve Authorized Cadre Details</h5>
                    <button type="button" class="close" id="special_approvel_toggleFullscreen" aria-label="Fullscreen"><i class="far fa-window-maximize"></i></button>
                    <button type="button" class="close ml-2" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body">
                    <div class="row">
                        <div class="col-12">
                            <form method="post" id="special_app_formTitle" class="form-horizontal">
                                {{ csrf_field() }}
                                <div class="form-row mb-1">
                                    <div class="col-3">
                                        <label class="small font-weight-bold text-dark">Main Client*</label>
                                        <select name="special_app_customer" id="special_app_customer" class="form-control form-control-sm" disabled>
                                            <option value="">Select Client</option>
                                            @foreach($customers as $customer)
                                            <option value="{{$customer->id}}">{{$customer->name}}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                    <select hidden name="special_app_subcustomer" id="special_app_subcustomer" class="form-control form-control-sm" disabled>
                                        <option value="">Select Sub Client</option>
                                        @foreach($subcustomer as $subcustomers)
                                        <option value="{{$subcustomers->id}}">{{$subcustomers->sub_name}}</option>
                                        @endforeach
                                    </select>
                                    <div class="col-3">
                                        <label class="small font-weight-bold text-dark">Branch*</label>
                                        <select name="special_app_area" id="special_app_area" class="form-control form-control-sm" disabled>
                                            <option value="">Select Branch</option>
                                            @foreach($areas as $area)
                                            <option value="{{$area->id}}">{{$area->branch_name}}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                    <div class="col-3">
                                        <label class="small font-weight-bold text-dark">From Date*</label>
                                        <input type="date" class="form-control form-control-sm" name="special_app_fromdate" id="special_app_fromdate" value="<?php echo date('Y-m-d') ?>" disabled>
                                    </div>
                                    <div class="col-3">
                                        <label class="small font-weight-bold text-dark">To Date*</label>
                                        <input type="date" class="form-control form-control-sm" name="special_app_todate" id="special_app_todate" value="<?php echo date('Y-m-d') ?>" disabled>
                                    </div>
                                    <input type="hidden" name="special_app_subregion_id" id="special_app_subregion_id">
                                </div>
                                <hr>

                                <div class="center-block fix-width scroll-inner">
                                    <table class="table table-striped table-bordered table-sm small nowrap" id="special_app_tableorder">
                                        <thead>
                                            <tr>
                                                <th></th>
                                                @foreach($specialholidays as $holiday)
                                                <th colspan="2" id="{{$holiday->id}}" class="text-center">{{$holiday->name}}</th>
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
                                                <th id="special_app_{{$holiday->name}}_daytotal" class="text-center special_approvelrequesttotal">0</th>
                                                <th id="special_app_{{$holiday->name}}_nighttotal" class="text-center special_approvelrequesttotal">0</th>
                                                @endforeach
                                            </tr>
                                        </tfoot>
                                    </table>
                                </div>

                                <input type="hidden" name="special_hidden_id" id="special_hidden_id" />
                                <input type="hidden" name="special_app_level" id="special_app_level" value="1" />
                            </form>
                        </div>
                    </div>
                </div>
                <div class="modal-footer p-2" id="special_approve_footer">
                    <button type="button" name="special_approve_button" id="special_approve_button" class="btn btn-warning px-3 btn-sm">Approve</button>
                    <button type="button" class="btn btn-dark px-3 btn-sm" data-dismiss="modal">Cancel</button>
                </div>
            </div>
        </div>
    </div>

    {{-- ===================== DOCUMENT VIEW =====================
    <div class="modal fade" id="document_viewModal" data-backdrop="static" data-keyboard="false" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-xl">
            <div class="modal-content">
                <div class="modal-header p-2">
                    <h5 class="document_viewmodal-title">View Authorized Cadre Details</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body">
                    <div class="row">
                        <div class="col-12">
                            <span id="document_form_result2"></span>
                            <div class="center-block fix-width scroll-inner">
                                <table class="table table-striped table-bordered table-sm small nowrap" style="width: 100%" id="tbldocument">
                                    <thead>
                                        <tr>
                                            <th>#</th>
                                            <th>Client Name</th>
                                            <th>Branch Name</th>
                                            <th>VO Region</th>
                                            <th>Rank</th>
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
                                        </tr>
                                    </tfoot>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div> --}}

    <!-- Modal Area End -->
</main>

@endsection

@section('script')

<script>

/* ======================================================================
 | 1. SMALL HELPERS
 * ====================================================================== */

function buildAction(icon, message, type) {
    return JSON.stringify({
        icon: icon,
        title: '',
        message: message,
        url: '',
        target: '_blank',
        type: type
    }, null, 2);
}

function formatNumber(n) {
    return n.toFixed(2).replace(/\B(?=(\d{3})+(?!\d))/g, ',');
}

function setText(id, value) {
    var el = document.getElementById(id);
    if (el) {
        el.textContent = value;
    }
}

function getValue(id) {
    var el = document.getElementById(id);
    return el ? el.value : '';
}


/* ======================================================================
 | 2. SHIFT & RATE TOTALS
 * ====================================================================== */

function calculateShiftTotals(inputClass, jobAttr, holidayAttr, timeAttr, rateSuffix, outPrefix, outSuffix, useCommas) {
    var totals = {};

    $(inputClass).each(function () {
        var jobId = $(this).attr(jobAttr);
        var holidayName = $(this).attr(holidayAttr);
        var time = $(this).attr(timeAttr);
        var shifts = parseFloat($(this).val()) || 0;

        var shiftRate = parseFloat(getValue(jobId + '_shiftrate' + rateSuffix)) || 0;
        var salaryRate = parseFloat(getValue(jobId + '_salaryrate' + rateSuffix)) || 0;
        var otRate = parseFloat(getValue(jobId + '_otrate' + rateSuffix)) || 0;

        if (!totals[holidayName]) {
            totals[holidayName] = {
                day: 0, night: 0,
                dayPrice: 0, nightPrice: 0,
                dayCost: 0, nightCost: 0,
                dayOt: 0, nightOt: 0
            };
        }
        var t = totals[holidayName];

        if (time === 'day') {
            t.day += shifts;
            t.dayPrice += shiftRate * shifts;
            t.dayCost += salaryRate * shifts;
            t.dayOt += otRate * shifts;
        } else if (time === 'night') {
            t.night += shifts;
            t.nightPrice += shiftRate * shifts;
            t.nightCost += salaryRate * shifts;
            t.nightOt += otRate * shifts;
        }
    });

    var fmt = useCommas ? formatNumber : function (n) { return n.toFixed(2); };

    $.each(totals, function (holidayName, t) {
        var id = outPrefix + holidayName;

        setText(id + '_daytotal' + outSuffix, t.day);
        setText(id + '_nighttotal' + outSuffix, t.night);

        setText(id + '_daypricepershift' + outSuffix, fmt(t.dayPrice));
        setText(id + '_nightpricepershift' + outSuffix, fmt(t.nightPrice));
        setText(id + '_priceperday' + outSuffix, fmt(t.dayPrice + t.nightPrice));

        setText(id + '_daycostshift' + outSuffix, fmt(t.dayCost));
        setText(id + '_nightcostshift' + outSuffix, fmt(t.nightCost));
        setText(id + '_costperday' + outSuffix, fmt(t.dayCost + t.nightCost));

        setText(id + '_dayotshift' + outSuffix, fmt(t.dayOt));
        setText(id + '_nightotshift' + outSuffix, fmt(t.nightOt));
        setText(id + '_otperday' + outSuffix, fmt(t.dayOt + t.nightOt));
    });
}

function calculateSpecialShiftTotals(inputClass, holidayAttr, timeAttr, outPrefix, outSuffix) {
    var totals = {};

    $(inputClass).each(function () {
        var holidayName = $(this).attr(holidayAttr);
        var time = $(this).attr(timeAttr);
        var shifts = parseFloat($(this).val()) || 0;

        if (!totals[holidayName]) {
            totals[holidayName] = { day: 0, night: 0 };
        }
        if (time === 'day') {
            totals[holidayName].day += shifts;
        } else if (time === 'night') {
            totals[holidayName].night += shifts;
        }
    });

    $.each(totals, function (holidayName, t) {
        setText(outPrefix + holidayName + '_daytotal' + outSuffix, t.day);
        setText(outPrefix + holidayName + '_nighttotal' + outSuffix, t.night);
    });
}

function clearInvalidSalaryRates(inputClass, jobAttr, suffix) {
    var cleared = false;
    var checkedJobs = {};

    $(inputClass).each(function () {
        var jobId = $(this).attr(jobAttr);
        if (checkedJobs[jobId]) {
            return;
        }
        checkedJobs[jobId] = true;

        var shiftRate = parseFloat(getValue(jobId + '_shiftrate' + suffix));
        var salaryBox = document.getElementById(jobId + '_salaryrate' + suffix);

        if (salaryBox && parseFloat(salaryBox.value) > 0.8 * shiftRate) {
            salaryBox.value = '';
            cleared = true;
        }
    });

    return cleared;
}

function showSalaryWarning() {
    action(buildAction('fas fa-warning', 'Salary rate should be less than 80% of shift rate', 'warning'));
}

// ----- Normal form calculations (add, edit, approve/view) -----
function calculateTotal() {
    calculateShiftTotals('.holiday-input', 'jobtitle_id', 'data-holiday', 'data-time', '', '', '', false);
}
function checkpricevalidate() {
    if (clearInvalidSalaryRates('.holiday-input', 'jobtitle_id', '')) {
        showSalaryWarning();
    }
    calculateTotal();
}
// Called by server-rendered edit rows (onkeyup="calculateTotal2()")
function calculateTotal2() {
    calculateShiftTotals('.holiday-input2', 'jobtitle_id2', 'data-holiday2', 'data-time2', '2', '', '', false);
}
function checkpricevalidate2() {
    if (clearInvalidSalaryRates('.holiday-input2', 'jobtitle_id2', '2')) {
        showSalaryWarning();
    }
    calculateTotal2();
}
function calculateTotal3() {
    calculateShiftTotals('.holiday-input3', 'jobtitle_id3', 'data-holiday3', 'data-time3', '3', '', '3', true);
}

// ----- Special form calculations (add, edit, approve/view) -----
function speacial_calculateTotal() {
    calculateSpecialShiftTotals('.speacial_holiday-input', 'speacial_data-holiday', 'speacial_data-time', 'speacial_', '');
}
// Called by server-rendered special edit rows (onkeyup="speacial_calculateTotal2()")
function speacial_calculateTotal2() {
    calculateSpecialShiftTotals('.speacial_holiday-input2', 'speacial_data-holiday2', 'speacial_data-time2', 'speacial_', '');
}
function speacial_calculateTotal3() {
    calculateSpecialShiftTotals('.speacial_holiday-input3', 'speacial_data-holiday3', 'speacial_data-time3', 'special_app_', '');
}


/* ======================================================================
 | 3. SAVE (Normal & Special Insert / Update)
 * ====================================================================== */

function collectNormalTable(suffix) {
    var details = {};
    var rates = {};

    $('.holiday-input' + suffix).each(function () {
        var id = this.id;
        var title = id.split('_')[0];
        var value = $(this).val();

        if (!details[title]) {
            details[title] = [];
        }
        if ($.trim(value) !== '') {
            details[title].push({
                id: id,
                jobtitle: $(this).attr('jobtitle_id' + suffix),
                shift: $(this).attr('shift_id' + suffix),
                holiday: $(this).attr('holiday_id' + suffix),
                value: value
            });
        }
    });

    $('.rate-input' + suffix).each(function () {
        var id = this.id;
        var title = id.split('_')[0];

        if (!rates[title]) {
            rates[title] = [];
        }
        rates[title].push({
            id: id,
            jobtitle: $(this).attr('jobtitle_id' + suffix),
            rateType: suffix === '' ? id.split('_')[1] : $(this).attr('rate_type2'),
            value: $(this).val()
        });
    });

    return { details: details, rates: rates };
}

function collectSpecialTable(suffix) {
    var details = {};

    $('.speacial_holiday-input' + suffix).each(function () {
        var id = this.id;
        var title = id.split('_')[0];
        var value = $(this).val();

        if (!details[title]) {
            details[title] = [];
        }
        if ($.trim(value) !== '') {
            details[title].push({
                id: id,
                jobtitle: $(this).attr('speacial_jobtitle_id' + suffix),
                shift: $(this).attr('speacial_shift_id' + suffix),
                holiday: $(this).attr('speacial_holiday_id' + suffix),
                value: value
            });
        }
    });

    return details;
}

function submitAjaxForm(url, data, modalId, buttonId) {
    var button = $(buttonId);
    var buttonHtml = button.html();
    button.prop('disabled', true).html('<i class="fas fa-circle-notch fa-spin mr-2"></i> Saving...');

    $.ajax({
        method: "POST",
        dataType: "json",
        data: data,
        url: url,
        success: function (result) {
            if (result.status == 1) {
                $(modalId).modal('hide');
                if (result.action) {
                    actionreload(result.action);
                } else {
                    location.reload();
                }
                return;
            }

            button.prop('disabled', false).html(buttonHtml);

            if (result.status == 2 && result.message) {
                action(buildAction('fas fa-warning', result.message, 'danger'));
            } else if (result.action) {
                action(result.action);
            }
        },
        error: function (xhr, status, error) {
            console.log('Error:', error);
            button.prop('disabled', false).html(buttonHtml);
            action(buildAction('fas fa-warning', 'Something went wrong!', 'danger'));
        }
    });
}

function saveNormalRequest() {
    var customer = $('#customer').val();
    var subcustomer = $('#subcustomer').val();
    var area = $('#area').val();
    var fromdate = $('#fromdate').val();
    var todate = $('#todate').val();
    var subregion_id = $('#subregion_id').val();

    if (!customer || !area || !fromdate || !todate) {
        $('#submitBtn').click();
        return;
    }

    var isEdit = $('#normal_form_mode').val() === 'edit';
    var table = collectNormalTable(isEdit ? '2' : '');

    var data = {
        _token: '{{ csrf_token() }}',
        DetailsArrays: table.details,
        RateArrays: table.rates,
        customer: customer,
        subcustomer: subcustomer,
        area: area,
        fromdate: fromdate,
        todate: todate,
        subregion_id: subregion_id
    };

    var url = "{{ route('insert') }}";
    if (isEdit) {
        url = "{{ route('customerrequestupdate') }}";
        data.hidden_id = $('#normal_hidden_id').val();
    } else {
        data.newbusiness = $('#newbusiness').val();
    }

    submitAjaxForm(url, data, '#formModal', '#btncreateorder');
}

function saveSpecialRequest() {
    var customer = $('#speacial_customer').val();
    var subcustomer = $('#speacial_subcustomer').val();
    var area = $('#speacial_area').val();
    var fromdate = $('#speacial_fromdate').val();
    var todate = $('#speacial_todate').val();
    var subregion_id = $('#speacial_subregion_id').val();

    if (!customer || !area || !fromdate || !todate) {
        $('#speacial_submitBtn').click();
        return;
    }

    var isEdit = $('#special_form_mode').val() === 'edit';

    var data = {
        _token: '{{ csrf_token() }}',
        DetailsArrays: collectSpecialTable(isEdit ? '2' : ''),
        customer: customer,
        subcustomer: subcustomer,
        area: area,
        fromdate: fromdate,
        todate: todate,
        subregion_id: subregion_id
    };

    var url = "{{ route('specialrequestinsert') }}";
    if (isEdit) {
        url = "{{ route('customerspecialrequestupdate') }}";
        data.hidden_id = $('#speacial_hidden_id').val();
    }

    submitAjaxForm(url, data, '#specialrequestformModal', '#speacial_btncreateorder');
}


/* ======================================================================
 | 4. DROPDOWN CASCADE HELPERS
 * ====================================================================== */

function populateOptions(selectEl, items, placeholder, valueKey, textKey, selectedVal) {
    var $el = $(selectEl).empty().append('<option value="">' + placeholder + '</option>');
    $.each(items, function (index, item) {
        $el.append('<option value="' + item[valueKey] + '">' + item[textKey] + '</option>');
    });
    if (selectedVal !== undefined && selectedVal !== null) {
        $el.val(selectedVal).trigger('change.select2');
    }
}

function bindCustomerBranchCascade(customerSel, subcustomerSel, areaSel, subregionSel) {
    $(customerSel).change(function () {
        var customerId = $(this).val();
        if (customerId !== '') {
            $.getJSON('{!! route("getsubcustomers", ["customerId" => "id_customer"]) !!}'.replace('id_customer', customerId), function (data) {
                populateOptions(subcustomerSel, data, 'Select Sub Customer', 'id', 'sub_name');
            });
            $.getJSON('{!! route("getbranch", ["customerId" => "id_customer"]) !!}'.replace('id_customer', customerId), function (data) {
                populateOptions(areaSel, data, 'Select Branch', 'id', 'branch_name');
            });
        } else {
            $(subcustomerSel).empty().append('<option value="">Select Sub Customer</option>');
            $(areaSel).empty().append('<option value="">Select Branch</option>');
        }
    });

    $(subcustomerSel).change(function () {
        var customerId = $(customerSel).val();
        var subcustomerId = $(this).val();
        var url = subcustomerId !== ''
            ? '{!! route("getbranchsubcustomerfilter", ["subcustomerId" => "id_subcustomer", "customerId" => "id_customer"]) !!}'.replace('id_subcustomer', subcustomerId).replace('id_customer', customerId)
            : '{!! route("getbranch", ["customerId" => "id_customer"]) !!}'.replace('id_customer', customerId);

        $.getJSON(url, function (data) {
            populateOptions(areaSel, data, 'Select Branch', 'id', 'branch_name');
        });
    });

    $(areaSel).change(function () {
        var areaId = $(this).val();
        if (!areaId) { return; }

        $.ajax({
            url: '{!! route("getsubcustomerbranchfilter", ["areaId" => "id_branch"]) !!}'.replace('id_branch', areaId),
            type: 'GET',
            dataType: 'json',
            success: function (data) {
                $(subcustomerSel).val(data.subcustomer_id);
            },
            error: function () {
                $(subcustomerSel).empty().append('<option value="">Select Sub Customer</option>');
            }
        });

        $.getJSON('{!! route("getsubregion_id", ["areaId" => "id_area"]) !!}'.replace('id_area', areaId), function (data) {
            $(subregionSel).val(data.subregion_id);
        });
    });
}

function loadCustomerBranchEdit(subcustomerSel, areaSel, customerId, subCustomerId, branchId) {
    if (customerId === '') {
        $(subcustomerSel).empty().append('<option value="">Select Sub Customer</option>');
        $(areaSel).empty().append('<option value="">Select Branch</option>');
        return;
    }

    $.getJSON('{!! route("getsubcustomers", ["customerId" => "id_customer"]) !!}'.replace('id_customer', customerId), function (data) {
        populateOptions(subcustomerSel, data, 'Select Sub Customer', 'id', 'sub_name', subCustomerId);
    });

    var branchUrl = subCustomerId !== null
        ? '{!! route("getbranchsubcustomerfilter", ["subcustomerId" => "id_subcustomer", "customerId" => "id_customer"]) !!}'.replace('id_subcustomer', subCustomerId).replace('id_customer', customerId)
        : '{!! route("getbranch", ["customerId" => "id_customer"]) !!}'.replace('id_customer', customerId);

    $.getJSON(branchUrl, function (data) {
        populateOptions(areaSel, data, 'Select Branch', 'id', 'branch_name', branchId);
    });
}


/* ======================================================================
 | 5. SWEET ALERT CONFIRMATIONS (Activate / Deactivate)
 * ====================================================================== */

async function statusConfirm(message, el) {
    var r = await Otherconfirmation(message);
    if (r != true || !el) { return; }

    var $el = $(el);
    var form = $el.closest('form');

    if ($el.is('a') && $el.attr('href')) {
        window.location.href = $el.attr('href');
    } else if (form.length) {
        form[0].submit();
    }
}

function active_confirm() {
    var evt = window.event;
    var el = evt ? (evt.currentTarget || $(evt.target).closest('a, button')[0]) : null;
    statusConfirm("You want to Activate this ? ", el);
    return false;
}

function deactive_confirm() {
    var evt = window.event;
    var el = evt ? (evt.currentTarget || $(evt.target).closest('a, button')[0]) : null;
    statusConfirm("You want to Deactivate this ? ", el);
    return false;
}


/* ======================================================================
 | 6. DOCUMENT VIEW TABLE
 * ====================================================================== */

function detailstable() {
    var totals = {
        weekday_day: 0, weekday_night: 0,
        saturday_day: 0, saturday_night: 0,
        sunday_day: 0, sunday_night: 0,
        holiday_day: 0, holiday_night: 0,
        specialday_day: 0, specialday_night: 0,
        specialassigmentday_day: 0, specialassigmentday_night: 0
    };

    function shiftCol(holidayId, shiftId, totalKey) {
        return {
            "targets": -1,
            "className": 'text-center',
            "data": null,
            "render": function (data, type, full) {
                if (full['holiday_id'] == holidayId && full['shift_id'] == shiftId) {
                    totals[totalKey] += parseInt(full['count']) || 0;
                    $('#' + totalKey).text(totals[totalKey]);
                    return full['count'];
                }
                return '';
            }
        };
    }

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
            type: "POST"
        },
        dom: "<'row'<'col-sm-7'B><'col-sm-5'f>>" + "<'row'<'col-sm-12'tr>>" + "<'row'<'col-sm-5'i>>",
        "buttons": [
            {
                extend: 'csv',
                className: 'btn btn-success btn-sm',
                title: 'Authorized Cadre Details - Gajashakthi Security Service (PVT) LTD',
                text: '<i class="fas fa-file-csv mr-2"></i> CSV'
            },
            {
                extend: 'excel',
                title: 'Authorized Cadre Details - Gajashakthi Security Service (PVT) LTD',
                className: 'btn btn-success btn-sm',
                text: '<i class="fas fa-file-excel mr-2"></i> Excel'
            }
        ],
        "order": [[0, "desc"]],
        "columns": [
            { "data": "id" },
            { "data": "name" },
            { "data": "branch_name" },
            { "data": "subregion" },
            { "data": "title" },
            { "data": "fromdate" },
            { "data": "todate" },
            shiftCol(3, 2, 'weekday_day'),
            shiftCol(3, 3, 'weekday_night'),
            shiftCol(4, 2, 'saturday_day'),
            shiftCol(4, 3, 'saturday_night'),
            shiftCol(5, 2, 'sunday_day'),
            shiftCol(5, 3, 'sunday_night'),
            shiftCol(1, 2, 'holiday_day'),
            shiftCol(1, 3, 'holiday_night'),
            shiftCol(2, 2, 'specialday_day'),
            shiftCol(2, 3, 'specialday_night'),
            shiftCol(6, 2, 'specialassigmentday_day'),
            shiftCol(6, 3, 'specialassigmentday_night')
        ],
        drawCallback: function () {
            $('[data-toggle="tooltip"]').tooltip();
        }
    });
}


/* ======================================================================
 | 7. INITIALIZATION & EVENTS
 * ====================================================================== */

$(document).ready(function () {

    $("#authorizedcardelink").addClass('navbtnactive');
    $('#security_menu_link').addClass('active');

    $.ajaxSetup({
        headers: {
            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
        }
    });

    // Save initial Blade-rendered Add table bodies so switching between Add & Edit stays clean
    var defaultNormalBody = $('#tableorderbody').html();
    var defaultSpecialBody = $('#speacial_tableorderbody').html();

    $('.formtitleselect').select2({ dropdownParent: $('#formModal') });
    $('.specialreqselect').select2({ dropdownParent: $('#specialrequestformModal') });

    bindCustomerBranchCascade('#customer', '#subcustomer', '#area', '#subregion_id');
    bindCustomerBranchCascade('#speacial_customer', '#speacial_subcustomer', '#speacial_area', '#speacial_subregion_id');

    // ---------------- main table ----------------
    $('#dataTable').DataTable({
        "destroy": true,
        "processing": true,
        "serverSide": true,
        responsive: true,
        dom: "<'row'<'col-sm-4 mb-sm-0 mb-2'B><'col-sm-2'l><'col-sm-6'f>>" + "<'row'<'col-sm-12'tr>>" +
            "<'row'<'col-sm-5'i><'col-sm-7'p>>",
        lengthMenu: [
            [10, 25, 50, -1],
            [10, 25, 50, 'All']
        ],
        "buttons": [
            {
                extend: 'csv',
                className: 'btn btn-success btn-sm',
                title: 'Authorized Cadre Header Details',
                text: '<i class="fas fa-file-csv mr-2"></i> CSV',
                exportOptions: { columns: [0, 1, 2, 3, 4, 5, 6] }
            },
            {
                extend: 'pdf',
                className: 'btn btn-danger btn-sm',
                title: 'Authorized Cadre Header Details',
                text: '<i class="fas fa-file-pdf mr-2"></i> PDF',
                orientation: 'landscape',
                pageSize: 'legal',
                exportOptions: { columns: [0, 1, 2, 3, 4, 5, 6] },
                customize: function (doc) {
                    doc.content[1].table.widths = Array(doc.content[1].table.body[0].length + 1).join('*').split('');
                }
            },
            {
                extend: 'print',
                title: 'Authorized Cadre Header Details',
                className: 'btn btn-primary btn-sm',
                text: '<i class="fas fa-print mr-2"></i> Print',
                exportOptions: { columns: [0, 1, 2, 3, 4, 5, 6] },
                customize: function (win) {
                    $(win.document.body).find('table')
                        .addClass('compact')
                        .css('font-size', 'inherit');
                }
            }
        ],
        ajax: {
            url: scripturl + '/Security/authorizedcadrerlist.php',
            type: "POST"
        },
        "order": [[0, "desc"]],
        "columns": [
            { "data": "id", "className": 'text-dark' },
            { "data": "name", "className": 'text-dark' },
            { "data": "fromdate", "className": 'text-dark' },
            { "data": "todate", "className": 'text-dark' },
            { "data": "branch_name", "className": 'text-dark' },
            {
                "data": "requeststatus",
                "className": 'text-dark',
                "render": function (data) {
                    return data == "Special" ? '<div style="color: red;">' + data + '</div>' : data;
                }
            },
            {
                "className": 'text-dark',
                "data": null,
                "render": function (data, type, full) {
                    if (full['approve_01'] == 1 && full['approve_02'] == 0 && full['approve_status'] == 0) {
                        return '<i style="color:#f4a100" class="fas fa-level-up-alt"></i>&nbsp;&nbsp;2nd Approvel';
                    } else if (full['approve_02'] == 1 && full['approve_status'] == 0) {
                        return '<i style="color:#00cfd5" class="fas fa-level-up-alt"></i>&nbsp;&nbsp;3rd Approvel';
                    } else if (full['approve_03'] == 1 && full['approve_status'] == 1) {
                        return '<i style="color:green" class="fas fa-check"></i>&nbsp;&nbsp;All Approved';
                    }
                    return '<i style="color:red" class="fas fa-level-up-alt"></i>&nbsp;&nbsp;1st Approvel';
                }
            },
            {
                "targets": -1,
                "className": 'text-right',
                "data": null,
                "orderable": false,
                "searchable": false,
                "render": function (data, type, full) {
                    var button = '';
                    var id = full['id'];
                    var isNormal = full['requeststatus'] == "Normal";

                    if (full['approve_01'] == 0) {
                        var cls1 = isNormal ? 'appL1' : 'special_appL1';
                        button += '<button name="' + cls1 + '" id="' + id + '" class="' + cls1 + ' btn btn-danger btn-sm mr-1" type="button"><i class="fas fa-level-up-alt"></i></button>';
                    }
                    if (full['approve_01'] == 1 && full['approve_02'] == 0) {
                        var cls2 = isNormal ? 'appL2' : 'special_appL2';
                        button += '<button name="' + cls2 + '" id="' + id + '" class="' + cls2 + ' btn btn-warning btn-sm mr-1" type="button"><i class="fas fa-level-up-alt"></i></button>';
                    }
                    if (full['approve_02'] == 1 && full['approve_03'] == 0) {
                        var cls3 = isNormal ? 'appL3' : 'special_appL3';
                        button += '<button name="' + cls3 + '" id="' + id + '" class="' + cls3 + ' btn btn-info btn-sm mr-1" type="button"><i class="fas fa-level-up-alt"></i></button>';
                    }
                    if (full['approve_03'] == 1) {
                        var clsV = isNormal ? 'view' : 'specialview';
                        button += '<button name="' + clsV + '" id="' + id + '" class="' + clsV + ' btn btn-secondary btn-sm mr-1" type="button"><i class="fas fa-eye"></i></button>';
                    }

                    var clsE = isNormal ? 'edit' : 'specialedit';
                    button += '<button name="' + clsE + '" id="' + id + '" class="' + clsE + ' btn btn-primary btn-sm mr-1" type="button"><i class="fas fa-pencil-alt"></i></button>';

                    if (full['status'] == 1) {
                        button += '<a href="customerrequeststatus/' + id + '/2" onclick="return deactive_confirm()" target="_self" class="btn btn-success btn-sm mr-1"><i class="fas fa-check"></i></a>';
                    } else {
                        button += '<a href="customerrequeststatus/' + id + '/1" onclick="return active_confirm()" target="_self" class="btn btn-warning btn-sm mr-1"><i class="fas fa-times"></i></a>';
                    }

                    button += '<button name="delete" id="' + id + '" newbusiness_id="' + full['newbusiness_id'] + '" class="delete btn btn-danger btn-sm" type="button"><i class="far fa-trash-alt"></i></button>';

                    return button;
                }
            }
        ],
        drawCallback: function () {
            $('[data-toggle="tooltip"]').tooltip();
        }
    });

    $('#formTitle, #special_formTitle').on('submit', function (event) {
        event.preventDefault();
    });

    // Live calculation listeners
    $(document).on('keyup', '.holiday-input, .rate-input:not(.salaryrate-input)', calculateTotal);
    $(document).on('keyup', '.salaryrate-input', checkpricevalidate);
    $(document).on('keyup', '.holiday-input2, .rate-input2:not(.salaryrate-input2)', calculateTotal2);
    $(document).on('keyup', '.salaryrate-input2', checkpricevalidate2);
    $(document).on('keyup', '.speacial_holiday-input', speacial_calculateTotal);
    $(document).on('keyup', '.speacial_holiday-input2', speacial_calculateTotal2);

    // ---------------- normal add popup ----------------
    $('#create_record').click(function () {
        $('#normal_form_mode').val('add');
        $('#normal_hidden_id').val('');
        $('#normal_modal_title').text('Create Authorized Cadre');
        $('#newbusiness_wrap').show();
        $('#tableorderbody').html(defaultNormalBody);
        $('#btncreateorder').html('<i class="fas fa-plus"></i>&nbsp;Create Request');
        $('#form_result').html('');
        $('#formModal').modal('show');
    });

    // ---------------- special add popup ----------------
    $('#special_request').click(function () {
        $('#special_form_mode').val('add');
        $('#speacial_hidden_id').val('');
        $('#special_modal_title').text('Create Special Authorized Cadre');
        $('#speacial_tableorderbody').html(defaultSpecialBody);
        $('#speacial_btncreateorder').html('<i class="fas fa-plus"></i>&nbsp;Create Request');
        $('#special_form_result').html('');
        $('#specialrequestformModal').modal('show');
    });

    // ---------------- save buttons (add & edit) ----------------
    $('#btncreateorder').click(saveNormalRequest);
    $('#speacial_btncreateorder').click(saveSpecialRequest);

    // ---------------- normal edit (asks first) ----------------
    $(document).on('click', '.edit', async function () {
        var r = await Otherconfirmation("You want to Edit this ? ");
        if (r != true) { return; }

        var id = $(this).attr('id');
        $('#form_result').html('');

        $.ajax({
            url: '{!! route("customerrequestedit") !!}',
            type: 'POST',
            dataType: "json",
            data: { id: id },
            success: function (data) {
                var main = data.result.mainData;
                $('#normal_form_mode').val('edit');
                $('#normal_hidden_id').val(id);
                $('#normal_modal_title').text('Edit Authorized Cadre');
                $('#newbusiness_wrap').hide();
                $('#btncreateorder').html('<i class="fas fa-pencil-alt"></i>&nbsp;Update');

                $('#customer').val(main.customer_id).trigger('change.select2');
                loadCustomerBranchEdit('#subcustomer', '#area', main.customer_id, main.subcustomer_id, main.customerbranch_id);
                $('#fromdate').val(main.fromdate);
                $('#todate').val(main.todate);
                $('#subregion_id').val(main.subregion_id);
                $('#tableorderbody').html(data.result.requestdata);
                calculateTotal2();

                $('#formModal').modal('show');
            },
            error: function (xhr, status, error) {
                console.log('Error:', error);
                action(buildAction('fas fa-warning', 'Something went wrong!', 'danger'));
            }
        });
    });

    // ---------------- special edit (asks first) ----------------
    $(document).on('click', '.specialedit', async function () {
        var r = await Otherconfirmation("You want to Edit this ? ");
        if (r != true) { return; }

        var id = $(this).attr('id');
        $('#special_form_result').html('');

        $.ajax({
            url: '{!! route("specialcustomerrequestedit") !!}',
            type: 'POST',
            dataType: "json",
            data: { id: id },
            success: function (data) {
                var main = data.result.mainData;
                $('#special_form_mode').val('edit');
                $('#speacial_hidden_id').val(id);
                $('#special_modal_title').text('Edit Special Authorized Cadre');
                $('#speacial_btncreateorder').html('<i class="fas fa-pencil-alt"></i>&nbsp;Update');

                $('#speacial_customer').val(main.customer_id).trigger('change.select2');
                loadCustomerBranchEdit('#speacial_subcustomer', '#speacial_area', main.customer_id, main.subcustomer_id, main.customerbranch_id);
                $('#speacial_fromdate').val(main.fromdate);
                $('#speacial_todate').val(main.todate);
                $('#speacial_subregion_id').val(main.subregion_id);
                $('#speacial_tableorderbody').html(data.result.requestdata);
                speacial_calculateTotal2();

                $('#specialrequestformModal').modal('show');
            },
            error: function (xhr, status, error) {
                console.log('Error:', error);
                action(buildAction('fas fa-warning', 'Something went wrong!', 'danger'));
            }
        });
    });

    // ---------------- delete (asks first) ----------------
    $(document).on('click', '.delete', async function () {
        var r = await Otherconfirmation("You want to remove this ? ");
        if (r != true) { return; }

        $.ajax({
            url: '{!! route("delete") !!}',
            type: 'POST',
            dataType: "json",
            data: {
                id: $(this).attr('id'),
                newbusiness_id: $(this).attr('newbusiness_id')
            },
            success: function () {
                actionreload(buildAction('fas fa-trash-alt', 'Record Remove Successfully', 'danger'));
            },
            error: function (xhr, status, error) {
                console.log('Error:', error);
                action(buildAction('fas fa-warning', 'Something went wrong!', 'danger'));
            }
        });
    });

    // ---------------- normal approve & view (shared modal) ----------------
    $(document).on('click', '.appL1, .appL2, .appL3, .view', function () {
        var id = $(this).attr('id');
        var isView = $(this).hasClass('view');
        var level = $(this).hasClass('appL1') ? 1 : ($(this).hasClass('appL2') ? 2 : 3);

        $.ajax({
            url: '{!! route("customerrequestapprovel_details") !!}',
            type: 'POST',
            dataType: "json",
            data: { id: id },
            success: function (data) {
                var main = data.result.mainData;
                $('#app_customer').val(main.customer_id);
                $('#app_subcustomer').val(main.subcustomer_id);
                $('#app_area').val(main.customerbranch_id);
                $('#app_fromdate').val(main.fromdate);
                $('#app_todate').val(main.todate);
                $('#app_requestdetaillist').html(data.result.requestdata);
                calculateTotal3();

                $('#hidden_id').val(id);
                $('#app_level').val(level);
                $('#app_modal_title').text(isView ? 'View Authorized Cadre Details' : 'Approve Authorized Cadre Details');
                $('#approve_footer').toggle(!isView);
                $('#approveconfirmModal').modal('show');
            },
            error: function (xhr, status, error) {
                console.log('Error:', error);
                action(buildAction('fas fa-warning', 'Something went wrong!', 'danger'));
            }
        });
    });

    // ---------------- special approve & view (shared modal) ----------------
    $(document).on('click', '.special_appL1, .special_appL2, .special_appL3, .specialview', function () {
        var id = $(this).attr('id');
        var isView = $(this).hasClass('specialview');
        var level = $(this).hasClass('special_appL1') ? 1 : ($(this).hasClass('special_appL2') ? 2 : 3);

        $.ajax({
            url: '{!! route("customersprequestapprovel_details") !!}',
            type: 'POST',
            dataType: "json",
            data: { id: id },
            success: function (data) {
                var main = data.result.mainData;
                $('#special_app_customer').val(main.customer_id);
                $('#special_app_subcustomer').val(main.subcustomer_id);
                $('#special_app_area').val(main.customerbranch_id);
                $('#special_app_fromdate').val(main.fromdate);
                $('#special_app_todate').val(main.todate);
                $('#special_app_requestdetaillist').html(data.result.requestdata);
                speacial_calculateTotal3();

                $('#special_hidden_id').val(id);
                $('#special_app_level').val(level);
                $('#special_app_modal_title').text(isView ? 'View Authorized Cadre Details' : 'Approve Authorized Cadre Details');
                $('#special_approve_footer').toggle(!isView);
                $('#special_approveconfirmModal').modal('show');
            },
            error: function (xhr, status, error) {
                console.log('Error:', error);
                action(buildAction('fas fa-warning', 'Something went wrong!', 'danger'));
            }
        });
    });

    // ---------------- approve actions (ask first) ----------------
    $('#approve_button').click(async function () {
        var r = await Otherconfirmation("You want to Approve this ? ");
        if (r != true) { return; }

        $.ajax({
            url: '{!! route("customerrequestapprove") !!}',
            type: 'POST',
            dataType: "json",
            data: {
                id: $('#hidden_id').val(),
                applevel: $('#app_level').val()
            },
            success: function () {
                $('#approveconfirmModal').modal('hide');
                actionreload(buildAction('fas fa-check', 'Record Approved Successfully', 'success'));
            },
            error: function (xhr, status, error) {
                console.log('Error:', error);
                action(buildAction('fas fa-warning', 'Something went wrong!', 'danger'));
            }
        });
    });

    $('#special_approve_button').click(async function () {
        var r = await Otherconfirmation("You want to Approve this ? ");
        if (r != true) { return; }

        $.ajax({
            url: '{!! route("customerrequestapprove") !!}',
            type: 'POST',
            dataType: "json",
            data: {
                id: $('#special_hidden_id').val(),
                applevel: $('#special_app_level').val()
            },
            success: function () {
                $('#special_approveconfirmModal').modal('hide');
                actionreload(buildAction('fas fa-check', 'Record Approved Successfully', 'success'));
            },
            error: function (xhr, status, error) {
                console.log('Error:', error);
                action(buildAction('fas fa-warning', 'Something went wrong!', 'danger'));
            }
        });
    });

    $(document).on('click', '.viewDocument', function () {
        $('#document_viewModal').modal('show');
        detailstable();
    });

    // ---------------- load new business proposal details ----------------
    $('#newbusiness').change(function () {
        $.ajax({
            url: '{!! route("customersprequestgetnewbusinessdetails") !!}',
            type: 'POST',
            dataType: "json",
            data: { id: $(this).val() },
            success: function (data) {
                $('#fromdate').val(data.fromdate);
                $('#todate').val(data.todate);
                $('#tableorderbody').html(data.result);
                calculateTotal();
            }
        });
    });

    // ---------------- modal resets ----------------
    $('#formModal').on('hidden.bs.modal', function () {
        $('#formTitle')[0].reset();
        $('#customer, #subcustomer, #area').val('').trigger('change');
        $('#subregion_id, #normal_hidden_id').val('');
        $('#normal_form_mode').val('add');
        $('#tableorderbody').html(defaultNormalBody);
        $('#formModal tfoot th[id]').text('0');
        $('#form_result').html('');
    });

    $('#approveconfirmModal').on('hidden.bs.modal', function () {
        $('#app_customer, #app_subcustomer, #app_area').val('').trigger('change');
        $('#app_subregion_id').val('');
        $('.holiday-input3').val('');
        $('#approveconfirmModal tfoot th[id]').text('0');
    });

    $('#specialrequestformModal').on('hidden.bs.modal', function () {
        $('#special_formTitle')[0].reset();
        $('#speacial_customer, #speacial_subcustomer, #speacial_area').val('').trigger('change');
        $('#speacial_subregion_id, #speacial_hidden_id').val('');
        $('#special_form_mode').val('add');
        $('#speacial_tableorderbody').html(defaultSpecialBody);
        $('#specialrequestformModal tfoot th[id]').text('0');
        $('#special_form_result').html('');
    });

    $('#special_approveconfirmModal').on('hidden.bs.modal', function () {
        $('#special_app_customer, #special_app_subcustomer, #special_app_area').val('').trigger('change');
        $('#special_app_subregion_id').val('');
        $('.speacial_holiday-input3').val('');
        $('#special_approveconfirmModal tfoot th[id]').text('0');
    });

    $('#document_viewModal').on('hidden.bs.modal', function () {
        $('#tbldocument').DataTable().destroy();
        $('#tbldocumentbody').empty();
    });

    // ---------------- fullscreen toggles ----------------
    var fullscreenButtons = {
        '#toggleFullscreen': '#formModal',
        '#approvel_toggleFullscreen': '#approveconfirmModal',
        '#special_toggleFullscreen': '#specialrequestformModal',
        '#special_approvel_toggleFullscreen': '#special_approveconfirmModal'
    };
    $.each(fullscreenButtons, function (btnId, modalId) {
        $(btnId).on('click', function () {
            $(modalId + ' .modal-dialog').toggleClass('modal-fullscreen modal-xl');
        });
    });
});
</script>

@endsection
