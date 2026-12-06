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
                        <span>New Bussiness</span>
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
                   
                        <button type="button" class="btn btn-outline-primary btn-sm fa-pull-right" name="create_record"
                            id="create_record" onclick="getdocno();"><i class="fas fa-plus mr-2"></i>Add New Business Proposal</button>
                            
                    </div>
                    <div class="col-12">
                        <hr class="border-dark">
                    </div>
                    <div class="col-12">
                        <div class="center-block fix-width scroll-inner">
                        <table class="table table-striped table-bordered table-sm small nowrap display" style="width: 100%" id="dataTable">
                            <thead>
                                <tr>
                                    <th>ID </th>
                                    <th>Employee</th>
                                    <th>Date</th>
                                    <th>Document No</th>
                                    <th>Client Name</th>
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
    <div class="modal fade" id="formModal" data-backdrop="static" data-keyboard="false" tabindex="-1"
        aria-labelledby="staticBackdropLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-xl">
            <div class="modal-content">
                <div class="modal-header p-2">
                    <h5 class="modal-title" id="staticBackdropLabel">Add New Business Proposal</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body">
                    <div class="row">
                        <div class="col">
                            <span id="form_result"></span>
                            <form method="post" id="formTitle" class="form-horizontal">
                                {{ csrf_field() }}
                                <div class="form-row mb-1">
                                    {{-- <div class="col-3">
                                        <label class="small font-weight-bold text-dark">Quotation*</label><br>
                                        <select name="quotation" id="quotation" class="form-control form-control-sm" required>
                                            <option value="">Select Quotation</option>
                                            @foreach($quotations as $quotation)
                                            <option value="{{$quotation->id}}">{{$quotation->document_no}}</option>
                                            @endforeach
                                        </select>
                                    </div> --}}
                                    <div class="col-3">
                                        <label class="small font-weight-bold text-dark">Employee*</label><br>
                                        <select name="employee" id="employee" class="form-control form-control-sm" required>
                                            <option value="">Select Employee</option>

                                        </select>
                                    </div>
                                    <div class="col-3">
                                        <label class="small font-weight-bold text-dark">Date*</label>
                                        <input type="date" id="date" name="date" class="form-control form-control-sm"
                                        onchange="getVatDateInputChange();" required>
                                    </div>
                                    <div class="col-6">
                                        <label class="small font-weight-bold text-dark">Document No*</label>
                                        <input type="text" id="documentno" name="documentno"
                                            class="form-control form-control-sm" required readonly>
                                    </div>
                                </div>
                                <div class="form-row mb-1">
                                    <div class="col-3">
                                        <label class="small font-weight-bold text-dark">Client Name*</label><br>
                                        <input type="text" id="clientname" name="clientname"
                                            class="form-control form-control-sm" required>
                                    </div>
                                    <div class="col-9">
                                        <label class="small font-weight-bold text-dark">Client Address*</label>
                                        <textarea id="address" name="address" class="form-control form-control-sm" style="height: 30px"
                                            required ></textarea>
                                    </div>
                                </div>
                                <div class="form-row mb-1">
                                    <div class="col-3">
                                        <label class="small font-weight-bold text-dark">From*</label>
                                        <input type="date" id="fromdate" name="fromdate"
                                            class="form-control form-control-sm" required >
                                    </div>
                                    <div class="col-3">
                                        <label class="small font-weight-bold text-dark">To*</label>
                                        <input type="date" id="todate" name="todate"
                                            class="form-control form-control-sm" required >
                                    </div>

                                    <div class="col-2">
                                    </div>
                                    <div class="col-2">
                                        <label class="small font-weight-bold text-dark">Holidays*</label>
                                        <input type="number" id="holidays" name="holidays"
                                            class="form-control form-control-sm" required value="0">
                                    </div>
                                    <div class="col-2">
                                        <label class="small font-weight-bold text-dark">Special Holidays*</label>
                                        <input type="number" id="specialholidays" name="specialholidays"
                                            class="form-control form-control-sm" required value="0">
                                    </div>
                                </div>
                                <hr>
                                <div class="center-block fix-width scroll-inner">
                                    <table class="table table-striped table-bordered table-sm small nowrap display"
                                        id="tableorder">
                                        <thead>
                                            <tr>
                                                <th></th>
                                                <th>Shift Rate</th>
                                                <th>Salary Rate</th>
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
                                                @foreach($holidays as $holiday)
                                                <th class="text-center">D</th>
                                                <th class="text-center">N</th>
                                                @endforeach
                                            </tr>
                                        </thead>
                                        <tbody id="requestdetaillist">
                                            @foreach($titles as $title)
                                            <tr>
                                                <th id="{{$title->id}}">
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
                                            <tr style="font-weight: bold;">
                                                <td class="text-right">Total Shift:</td>
                                                <td></td>
                                                <td></td>
                                                @foreach($holidays as $holiday)
                                                <th style="border-bottom: 1px solid rgb(5, 5, 5);"
                                                    id="{{$holiday->name}}_daytotal" class="text-center requesttotal">0
                                                </th>
                                                <th style="border-bottom: 1px solid rgb(5, 5, 5);"
                                                    id="{{$holiday->name}}_nighttotal" class="text-center requesttotal">
                                                    0
                                                </th>
                                                @endforeach
                                            </tr>
                                            <tr class="line-break">
                                                <td colspan="5">&nbsp;</td>
                                            </tr>
                                            <tr style="font-weight: bold;background-color: darkseagreen;color: black;">
                                                <td class="text-right">Price Per Shift:</td>
                                                <td></td>
                                                <td></td>
                                                @foreach($holidays as $holiday)
                                                <th id="{{$holiday->name}}_daypricepershift"
                                                    class="text-center pricepershift">0</th>
                                                <th id="{{$holiday->name}}_nightpricepershift"
                                                    class="text-center pricepershift">0
                                                </th>
                                                @endforeach
                                            </tr>
                                            <tr style="font-weight: bold;background-color: darkseagreen;color: black;">
                                                <td class="text-right">Price Per Day:</td>
                                                <td></td>
                                                <td></td>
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
                                                <td class="text-right">Cost Per Shift:</td>
                                                <td></td>
                                                <td></td>
                                                @foreach($holidays as $holiday)
                                                <th id="{{$holiday->name}}_daycostshift" class="text-center costshift">0
                                                </th>
                                                <th id="{{$holiday->name}}_nightcostshift"
                                                    class="text-center costshift">0
                                                </th>
                                                @endforeach
                                            </tr>
                                            <tr style="font-weight: bold;background-color: darkseagreen;;color: black;">
                                                <td class="text-right">Cost Per Day:</td>
                                                <td></td>
                                                <td></td>
                                                @foreach($holidays as $holiday)
                                                <th></th>
                                                <th id="{{$holiday->name}}_costperday" class="text-center costperday">0
                                                </th>
                                                @endforeach
                                            </tr>
                                        </tfoot>

                                    </table>
                                    <div class="form-group mt-3">
                                        <button type="button" onclick="calculatPrice()" name="calculatebtn" id="calculatebtn"
                                            class="btn btn-outline-secondary btn-sm fa-pull-right px-4">Calculate</button>
                                    </div>
                                </div>
                                
                                <hr>
                                <div class="form-row mb-1">
                                    <div class="col-6">
                                        <label class="small font-weight-bold text-dark"><b>Summary / Total
                                                Price*</b></label>
                                        <div class="center-block fix-width scroll-inner">
                                            <table
                                                class="table table-striped table-bordered table-sm small nowrap display"
                                                style="width: 100%;color: black;background-color: lightskyblue;" id="price_summary">
                                                <tbody>
                                                    <tr>
                                                        <td></td>
                                                        <td class="text-center">Monthly</td>
                                                        <td class="text-center">Yearly</td>
                                                        <td class="text-center">Period(<span id="monthrange"></span>Month)</td>
                                                    </tr>
                                                    <tr>
                                                        <td>Price</td>
                                                        <td class="text-right" id="monthlyprice"></td>
                                                        <td class="text-right" id="yearlyprice"></td>
                                                        <td class="text-right" id="periodprice"></td>
                                                    </tr>
                                                    <tr>
                                                        <td>SSCL (<input type="text" id="sscl" name="sscl" value="0"
                                                                style="width: 27px;border: none; background-color: transparent" onkeyup="calculatPrice();">%)
                                                        </td>
                                                        <td class="text-right" id="monthlysscl"></td>
                                                        <td class="text-right" id="yearlysscl"></td>
                                                        <td class="text-right" id="periodsscl"></td>
                                                    </tr>
                                                    <tr>
                                                        <td>VAT (<input type="text" id="vat" name="vat" value="0"
                                                                style="width: 27px;border: none; background-color: transparent" onkeyup="calculatPrice();">%)
                                                        </td>
                                                        <td class="text-right" id="monthlyvat"></td>
                                                        <td class="text-right" id="yearlyvat"></td>
                                                        <td class="text-right" id="periodvat"></td>
                                                    </tr>
                                                    <tr>
                                                        <td>Final Price</td>
                                                        <td class="text-right" id="monthlyfinalprice"></td>
                                                        <td class="text-right" id="yearlyfinalprice"></td>
                                                        <td class="text-right" id="periodfinalprice"></td>
                                                    </tr>
                                                </tbody>

                                                <tbody>

                                                </tbody>
                                            </table>
                                        </div>
                                    </div>

                                    <div class="col-6">
                                        <label class="small font-weight-bold text-dark"><b>Summary / Gross
                                                Profit*</b></label>
                                        <div class="center-block fix-width scroll-inner">
                                            <table
                                                class="table table-striped table-bordered table-sm small nowrap display"
                                                style="width: 100%;color: black;background-color: lightskyblue;" id="price_summary">
                                                <tbody>
                                                    <tr>
                                                        <td class="text-center" class="text-center"></td>
                                                        <td class="text-center" class="text-center">Monthly</td>
                                                        <td class="text-center" class="text-center">Yearly</td>
                                                        <td class="text-center" class="text-center">Period(<span id="grossmonthrange"></span>Month)</td>
                                                    </tr>
                                                    <tr>
                                                        <td>Sales</td>
                                                        <td class="text-right" id="monthlysales"></td>
                                                        <td class="text-right" id="yearlysales"></td>
                                                        <td class="text-right" id="periodsales"></td>
                                                    </tr>
                                                    <tr>
                                                        <td>Cost</td>
                                                        <td class="text-right" id="monthlycost"></td>
                                                        <td class="text-right" id="yearlycost"></td>
                                                        <td class="text-right" id="periodcost"></td>
                                                    </tr>
                                                    <tr>
                                                        <td>Gross Profit</td>
                                                        <td class="text-right" id="monthlygrossprofit"></td>
                                                        <td class="text-right" id="yearlygrossprofit"></td>
                                                        <td class="text-right" id="periodgrossprofit"></td>
                                                    </tr>
                                                </tbody>

                                                <tbody>

                                                </tbody>
                                            </table>
                                        </div>
                                    </div>
                                </div>
                                <div class="form-group mt-3">
                                    <button type="button" onclick="assignInputFieldValues()" name="btncreateorder" id="btncreateorder"
                                        class="btn btn-outline-primary btn-sm fa-pull-right px-4"><i
                                            class="fas fa-plus"></i>&nbsp;Add</button>
                                </div>
                                <input name="submitBtn" type="submit" value="Save" id="submitBtn" class="d-none">
                                <input type="hidden" name="action" id="action" value="Add" />
                                <input type="hidden" name="hidden_id" id="hidden_id" />

                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- edit form --}}
<div class="modal fade" id="formModal2" data-backdrop="static" data-keyboard="false" tabindex="-1"
    aria-labelledby="staticBackdropLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-xl">
        <div class="modal-content">
            <div class="modal-header p-2">
                <h5 class="modal-title2" id="staticBackdropLabel">Edit New Business Proposal</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <div class="row">
                    <div class="col">
                        <span id="form_result2"></span>
                        <form method="post" id="formTitle2" class="form-horizontal">
                            {{ csrf_field() }}
                            <div class="form-row mb-1">
                                <div class="col-3">
                                    <label class="small font-weight-bold text-dark">Employee*</label><br>
                                    <select name="employee2" id="employee2" class="form-control form-control-sm" required>
                                        <option value="">Select Employee</option>

                                    </select>
                                </div>
                                <div class="col-3">
                                    <label class="small font-weight-bold text-dark">Date*</label>
                                    <input type="date" id="date2" name="date2" class="form-control form-control-sm"
                                    onchange="editgetVatDateInputChange();" required>
                                </div>
                                <div class="col-6">
                                    <label class="small font-weight-bold text-dark">Document No*</label>
                                    <input type="text" id="documentno2" name="documentno2"
                                        class="form-control form-control-sm" required readonly>
                                </div>
                            </div>
                            <div class="form-row mb-1">
                                <div class="col-3">
                                    <label class="small font-weight-bold text-dark">Client Name*</label><br>
                                    <input type="text" id="clientname2" name="clientname2"
                                        class="form-control form-control-sm" required>
                                </div>
                                <div class="col-9">
                                    <label class="small font-weight-bold text-dark">Client Address*</label>
                                    <textarea id="address2" name="address2" class="form-control form-control-sm" style="height: 30px"
                                        required></textarea>
                                </div>
                            </div>
                            <div class="form-row mb-1">
                                <div class="col-3">
                                    <label class="small font-weight-bold text-dark">From*</label>
                                    <input type="date" id="fromdate2" name="fromdate2"
                                        class="form-control form-control-sm" required>
                                </div>
                                <div class="col-3">
                                    <label class="small font-weight-bold text-dark">To*</label>
                                    <input type="date" id="todate2" name="todate2"
                                        class="form-control form-control-sm" required>
                                </div>

                                <div class="col-2">
                                </div>
                                <div class="col-2">
                                    <label class="small font-weight-bold text-dark">Holidays*</label>
                                    <input type="number" id="holidays2" name="holidays2"
                                        class="form-control form-control-sm" required value="0" onclick="calculateTotal2();">
                                </div>
                                <div class="col-2">
                                    <label class="small font-weight-bold text-dark">Special Holidays*</label>
                                    <input type="number" id="specialholidays2" name="specialholidays2"
                                        class="form-control form-control-sm" required value="0" onclick="calculateTotal2();">
                                </div>
                            </div>
                            <hr>
                            <div class="center-block fix-width scroll-inner">
                                <table class="table table-striped table-bordered table-sm small nowrap display"
                                    id="tableorder2">
                                    <thead>
                                        <tr>
                                            <th></th>
                                            <th>Shift Rate</th>
                                            <th>Salary Rate</th>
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
                                            @foreach($holidays as $holiday)
                                            <th class="text-center">D</th>
                                            <th class="text-center">N</th>
                                            @endforeach
                                        </tr>
                                    </thead>
                                    <tbody id="requestdetaillist2">
                                    </tbody>
                                    <tfoot>
                                        <tr style="font-weight: bold;">
                                            <td class="text-right">Total Shift:</td>
                                            <td></td>
                                            <td></td>
                                            @foreach($holidays as $holiday)
                                            <th style="border-bottom: 1px solid rgb(5, 5, 5);"
                                                id="{{$holiday->name}}_daytotal2" class="text-center requesttotal">0
                                            </th>
                                            <th style="border-bottom: 1px solid rgb(5, 5, 5);"
                                                id="{{$holiday->name}}_nighttotal2" class="text-center requesttotal">
                                                0
                                            </th>
                                            @endforeach
                                        </tr>
                                        <tr class="line-break">
                                            <td colspan="5">&nbsp;</td>
                                        </tr>
                                        <tr style="font-weight: bold;background-color: darkseagreen;color: black;">
                                            <td class="text-right">Price Per Shift:</td>
                                            <td></td>
                                            <td></td>
                                            @foreach($holidays as $holiday)
                                            <th id="{{$holiday->name}}_daypricepershift2"
                                                class="text-center pricepershift">0</th>
                                            <th id="{{$holiday->name}}_nightpricepershift2"
                                                class="text-center pricepershift">0
                                            </th>
                                            @endforeach
                                        </tr>
                                        <tr style="font-weight: bold;background-color: darkseagreen;color: black;">
                                            <td class="text-right">Price Per Day:</td>
                                            <td></td>
                                            <td></td>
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
                                            <td class="text-right">Cost Per Shift:</td>
                                            <td></td>
                                            <td></td>
                                            @foreach($holidays as $holiday)
                                            <th id="{{$holiday->name}}_daycostshift2" class="text-center costshift">0
                                            </th>
                                            <th id="{{$holiday->name}}_nightcostshift2"
                                                class="text-center costshift">0
                                            </th>
                                            @endforeach
                                        </tr>
                                        <tr style="font-weight: bold;background-color: darkseagreen;color: black;">
                                            <td class="text-right">Cost Per Day:</td>
                                            <td></td>
                                            <td></td>
                                            @foreach($holidays as $holiday)
                                            <th></th>
                                            <th id="{{$holiday->name}}_costperday2" class="text-center costperday">0
                                            </th>
                                            @endforeach
                                        </tr>
                                    </tfoot>

                                </table>
                                <div class="form-group mt-3">
                                    <button type="button" onclick="calculatPrice2()" name="calculatebtn2" id="calculatebtn2"
                                        class="btn btn-outline-secondary btn-sm fa-pull-right px-4">Calculate</button>
                                </div>
                            </div>
                            
                            <hr>
                            <div class="form-row mb-1">
                                <div class="col-6">
                                    <label class="small font-weight-bold text-dark"><b>Summary / Total
                                            Price*</b></label>
                                    <div class="center-block fix-width scroll-inner">
                                        <table
                                            class="table table-striped table-bordered table-sm small nowrap display"
                                            style="width: 100%;color: black;background-color: lightskyblue;" id="price_summary">
                                            <tbody>
                                                <tr>
                                                    <td></td>
                                                    <td class="text-center">Monthly</td>
                                                    <td class="text-center">Yearly</td>
                                                    <td class="text-center">Period(<span id="monthrange2"></span>Month)</td>
                                                </tr>
                                                <tr>
                                                    <td>Price</td>
                                                    <td class="text-right" id="monthlyprice2"></td>
                                                    <td class="text-right" id="yearlyprice2"></td>
                                                    <td class="text-right" id="periodprice2"></td>
                                                </tr>
                                                <tr>
                                                    <td>SSCL (<input type="text" id="sscl2" name="sscl2" value="0"
                                                            style="width: 27px;border: none; background-color: transparent" onkeyup="calculatPrice2();">%)
                                                    </td>
                                                    <td class="text-right" id="monthlysscl2"></td>
                                                    <td class="text-right" id="yearlysscl2"></td>
                                                    <td class="text-right" id="periodsscl2"></td>
                                                </tr>
                                                <tr>
                                                    <td>VAT (<input type="text" id="vat2" name="vat2" value="0"
                                                            style="width: 27px;border: none; background-color: transparent" onkeyup="calculatPrice2();">%)
                                                    </td>
                                                    <td class="text-right" id="monthlyvat2"></td>
                                                    <td class="text-right" id="yearlyvat2"></td>
                                                    <td class="text-right" id="periodvat2"></td>
                                                </tr>
                                                <tr>
                                                    <td>Final Price</td>
                                                    <td class="text-right" id="monthlyfinalprice2"></td>
                                                    <td class="text-right" id="yearlyfinalprice2"></td>
                                                    <td class="text-right" id="periodfinalprice2"></td>
                                                </tr>
                                            </tbody>

                                            <tbody>

                                            </tbody>
                                        </table>
                                    </div>
                                </div>

                                <div class="col-6">
                                    <label class="small font-weight-bold text-dark"><b>Summary / Gross
                                            Profit*</b></label>
                                    <div class="center-block fix-width scroll-inner">
                                        <table
                                            class="table table-striped table-bordered table-sm small nowrap display"
                                            style="width: 100%;color: black;background-color: lightskyblue;" id="price_summary">
                                            <tbody>
                                                <tr>
                                                    <td></td>
                                                    <td class="text-center" class="text-center">Monthly</td>
                                                    <td class="text-center" class="text-center">Yearly</td>
                                                    <td class="text-center" class="text-center">Period(<span id="grossmonthrange2"></span>Month)</td>
                                                </tr>
                                                <tr>
                                                    <td>Sales</td>
                                                    <td class="text-right" id="monthlysales2"></td>
                                                    <td class="text-right" id="yearlysales2"></td>
                                                    <td class="text-right" id="periodsales2"></td>
                                                </tr>
                                                <tr>
                                                    <td>Cost</td>
                                                    <td class="text-right" id="monthlycost2"></td>
                                                    <td class="text-right" id="yearlycost2"></td>
                                                    <td class="text-right" id="periodcost2"></td>
                                                </tr>
                                                <tr>
                                                    <td>Gross Profit</td>
                                                    <td class="text-right" id="monthlygrossprofit2"></td>
                                                    <td class="text-right" id="yearlygrossprofit2"></td>
                                                    <td class="text-right" id="periodgrossprofit2"></td>
                                                </tr>
                                            </tbody>

                                            <tbody>

                                            </tbody>
                                        </table>
                                    </div>
                                </div>
                            </div>
                            <div class="form-group mt-3">
                                <button type="button" onclick="assignInputFieldValues2()" name="btncreateorder2" id="btncreateorder2"
                                    class="btn btn-outline-primary btn-sm fa-pull-right px-4"><i
                                        class="fas fa-plus"></i>&nbsp;Add</button>
                            </div>
                            <input name="submitBtn2" type="submit" value="Save" id="submitBtn2" class="d-none">
                            <input type="hidden" name="action" id="action" value="Add" />
                            <input type="hidden" name="hidden_id2" id="hidden_id2" />

                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

{{-- Approvel form --}}
<div class="modal fade" id="approveconfirmModal" data-backdrop="static" data-keyboard="false" tabindex="-1"
aria-labelledby="staticBackdropLabel" aria-hidden="true">
<div class="modal-dialog modal-dialog-centered modal-xl">
    <div class="modal-content">
        <div class="modal-header p-2">
            <h5 class="app_modal-title" id="staticBackdropLabel">Approvel New Business Proposal</h5>
            <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                <span aria-hidden="true">&times;</span>
            </button>
        </div>
        <div class="modal-body">
            <div class="row">
                <div class="col">
                    <span id="app_form_result"></span>
                    <form method="post" id="app_formTitle" class="form-horizontal">
                        {{ csrf_field() }}
                        <div class="form-row mb-1">
                            <div class="col-3">
                                <label class="small font-weight-bold text-dark">Employee*</label><br>
                                <select name="app_employee" id="app_employee" class="form-control form-control-sm" readonly>
                                    <option value="">Select Employee</option>

                                </select>
                            </div>
                            <div class="col-3">
                                <label class="small font-weight-bold text-dark">Date*</label>
                                <input type="date" id="app_date" name="app_date" class="form-control form-control-sm"
                                    required readonly>
                            </div>
                            <div class="col-6">
                                <label class="small font-weight-bold text-dark">Document No*</label>
                                <input type="text" id="app_documentno" name="app_documentno"
                                    class="form-control form-control-sm" required readonly>
                            </div>
                        </div>
                        <div class="form-row mb-1">
                            <div class="col-3">
                                <label class="small font-weight-bold text-dark">Client Name*</label><br>
                                <input type="text" id="app_clientname" name="app_clientname"
                                    class="form-control form-control-sm" required readonly>
                            </div>
                            <div class="col-9">
                                <label class="small font-weight-bold text-dark">Client Address*</label>
                                <textarea id="app_address" name="app_address" class="form-control form-control-sm"  style="height: 30px"
                                    required readonly></textarea>
                            </div>
                        </div>
                        <div class="form-row mb-1">
                            <div class="col-3">
                                <label class="small font-weight-bold text-dark">From*</label>
                                <input type="date" id="app_fromdate" name="app_fromdate"
                                    class="form-control form-control-sm" required readonly>
                            </div>
                            <div class="col-3">
                                <label class="small font-weight-bold text-dark">To*</label>
                                <input type="date" id="app_todate" name="app_todate"
                                    class="form-control form-control-sm" required readonly>
                            </div>

                            <div class="col-2">
                            </div>
                            <div class="col-2">
                                <label class="small font-weight-bold text-dark">Holidays*</label>
                                <input type="number" id="app_holidays" name="app_holidays"
                                    class="form-control form-control-sm" required value="0" readonly>
                            </div>
                            <div class="col-2">
                                <label class="small font-weight-bold text-dark">Special Holidays*</label>
                                <input type="number" id="app_specialholidays" name="app_specialholidays"
                                    class="form-control form-control-sm" required value="0" readonly>
                            </div>
                        </div>
                        <hr>
                        <div class="center-block fix-width scroll-inner">
                            <table class="table table-striped table-bordered table-sm small nowrap display"
                                id="app_tableorder">
                                <thead>
                                    <tr>
                                        <th></th>
                                        <th>Shift Rate</th>
                                        <th>Salary Rate</th>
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
                                        @foreach($holidays as $holiday)
                                        <th class="text-center">D</th>
                                        <th class="text-center">N</th>
                                        @endforeach
                                    </tr>
                                </thead>
                                <tbody id="app_requestdetaillist">
                                </tbody>
                                <tfoot>
                                    <tr style="font-weight: bold;">
                                        <td class="text-right">Total Shift:</td>
                                        <td></td>
                                        <td></td>
                                        @foreach($holidays as $holiday)
                                        <th style="border-bottom: 1px solid rgb(5, 5, 5);"
                                            id="app_{{$holiday->name}}_daytotal" class="text-center requesttotal">0
                                        </th>
                                        <th style="border-bottom: 1px solid rgb(5, 5, 5);"
                                            id="app_{{$holiday->name}}_nighttotal" class="text-center requesttotal">
                                            0
                                        </th>
                                        @endforeach
                                    </tr>
                                    <tr class="line-break">
                                        <td colspan="5">&nbsp;</td>
                                    </tr>
                                    <tr style="font-weight: bold;background-color: darkseagreen;color: black;">
                                        <td class="text-right">Price Per Shift:</td>
                                        <td></td>
                                        <td></td>
                                        @foreach($holidays as $holiday)
                                        <th id="app_{{$holiday->name}}_daypricepershift"
                                            class="text-center pricepershift">0</th>
                                        <th id="app_{{$holiday->name}}_nightpricepershift"
                                            class="text-center pricepershift">0
                                        </th>
                                        @endforeach
                                    </tr>
                                    <tr style="font-weight: bold;background-color: darkseagreen;color: black;">
                                        <td class="text-right">Price Per Day:</td>
                                        <td></td>
                                        <td></td>
                                        @foreach($holidays as $holiday)
                                        <th></th>
                                        <th id="app_{{$holiday->name}}_priceperday" class="text-center priceperday">
                                            0
                                        </th>
                                        @endforeach
                                    </tr>
                                    <tr class="line-break">
                                        <td colspan="5">&nbsp;</td>
                                    </tr>
                                    <tr style="font-weight: bold;background-color: darkseagreen;color: black;">
                                        <td class="text-right">Cost Per Shift:</td>
                                        <td></td>
                                        <td></td>
                                        @foreach($holidays as $holiday)
                                        <th id="app_{{$holiday->name}}_daycostshift" class="text-center costshift">0
                                        </th>
                                        <th id="app_{{$holiday->name}}_nightcostshift"
                                            class="text-center costshift">0
                                        </th>
                                        @endforeach
                                    </tr>
                                    <tr style="font-weight: bold;background-color: darkseagreen;color: black;">
                                        <td class="text-right">Cost Per Day:</td>
                                        <td></td>
                                        <td></td>
                                        @foreach($holidays as $holiday)
                                        <th></th>
                                        <th id="app_{{$holiday->name}}_costperday" class="text-center costperday">0
                                        </th>
                                        @endforeach
                                    </tr>
                                </tfoot>

                            </table>
                        </div>
                        
                        <hr>
                        <div class="form-row mb-1">
                            <div class="col-6">
                                <label class="small font-weight-bold text-dark"><b>Summary / Total
                                        Price*</b></label>
                                <div class="center-block fix-width scroll-inner">
                                    <table
                                        class="table table-striped table-bordered table-sm small nowrap display"
                                        style="width: 100%;color: black;background-color: lightskyblue;" id="price_summary">
                                        <tbody>
                                            <tr>
                                                <td></td>
                                                <td class="text-center">Monthly</td>
                                                <td class="text-center">Yearly</td>
                                                <td class="text-center">Period(<span id="app_monthrange"></span>Month)</td>
                                            </tr>
                                            <tr>
                                                <td>Price</td>
                                                <td class="text-right" id="app_monthlyprice"></td>
                                                <td class="text-right" id="app_yearlyprice"></td>
                                                <td class="text-right" id="app_periodprice"></td>
                                            </tr>
                                            <tr>
                                                <td>SSCL (<input type="text" id="app_sscl" name="app_sscl" readonly value="0"
                                                        style="width: 27px;border: none; background-color: transparent">%)
                                                </td>
                                                <td class="text-right" id="app_monthlysscl"></td>
                                                <td class="text-right" id="app_yearlysscl"></td>
                                                <td class="text-right" id="app_periodsscl"></td>
                                            </tr>
                                            <tr>
                                                <td>VAT (<input type="text" id="app_vat" name="app_vat" readonly value="0"
                                                        style="width: 27px;border: none; background-color: transparent">%)
                                                </td>
                                                <td class="text-right" id="app_monthlyvat"></td>
                                                <td class="text-right" id="app_yearlyvat"></td>
                                                <td class="text-right" id="app_periodvat"></td>
                                            </tr>
                                            <tr>
                                                <td>Final Price</td>
                                                <td class="text-right" id="app_monthlyfinalprice"></td>
                                                <td class="text-right" id="app_yearlyfinalprice"></td>
                                                <td class="text-right" id="app_periodfinalprice"></td>
                                            </tr>
                                        </tbody>

                                        <tbody>

                                        </tbody>
                                    </table>
                                </div>
                            </div>

                            <div class="col-6">
                                <label class="small font-weight-bold text-dark"><b>Summary / Gross
                                        Profit*</b></label>
                                <div class="center-block fix-width scroll-inner">
                                    <table
                                        class="table table-striped table-bordered table-sm small nowrap display"
                                        style="width: 100%;color: black;background-color: lightskyblue;" id="price_summary">
                                        <tbody>
                                            <tr>
                                                <td></td>
                                                <td class="text-center">Monthly</td>
                                                <td class="text-center">Yearly</td>
                                                <td class="text-center" class="text-center">Period(<span id="app_grossmonthrange"></span>Month)</td>
                                            </tr>
                                            <tr>
                                                <td>Sales</td>
                                                <td class="text-right" id="app_monthlysales"></td>
                                                <td class="text-right" id="app_yearlysales"></td>
                                                <td class="text-right" id="app_periodsales"></td>
                                            </tr>
                                            <tr>
                                                <td>Cost</td>
                                                <td class="text-right" id="app_monthlycost"></td>
                                                <td class="text-right" id="app_yearlycost"></td>
                                                <td class="text-right" id="app_periodcost"></td>
                                            </tr>
                                            <tr>
                                                <td>Gross Profit</td>
                                                <td class="text-right" id="app_monthlygrossprofit"></td>
                                                <td class="text-right" id="app_yearlygrossprofit"></td>
                                                <td class="text-right" id="app_periodgrossprofit"></td>
                                            </tr>
                                        </tbody>

                                        <tbody>

                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>
 
                        <input type="hidden" name="app_level" id="app_level" value="1" />
                        <input type="hidden" name="app_hidden_id" id="app_hidden_id" />

                        <div class="modal-footer p-2">
                            <button type="button" name="approve_button" id="approve_button"
                                class="btn btn-warning px-3 btn-sm">Approve</button>
                            <button type="button" class="btn btn-dark px-3 btn-sm" data-dismiss="modal">Cancel</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
</div>

{{-- view form --}}
<div class="modal fade" id="viewModal" data-backdrop="static" data-keyboard="false" tabindex="-1"
aria-labelledby="staticBackdropLabel" aria-hidden="true">
<div class="modal-dialog modal-dialog-centered modal-xl">
    <div class="modal-content">
        <div class="modal-header p-2">
            <h5 class="view_modal-title" id="staticBackdropLabel">View New Business Proposal</h5>
            <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                <span aria-hidden="true">&times;</span>
            </button>
        </div>
        <div class="modal-body" id="modalContent">
            <div class="row">
                <div class="col">
                    <span id="view_form_result"></span>
                    <form method="post" id="app_formTitle" class="form-horizontal">
                        {{ csrf_field() }}
                        <div class="form-row mb-1">
                            <div class="col-3">
                                <label class="small font-weight-bold text-dark">Employee*</label><br>
                                <select name="view_employee" id="view_employee" style="border: none;" class="form-control form-control-sm" readonly>
                                    <option value="">Select Employee</option>

                                </select>
                            </div>
                            <div class="col-3">
                                <label class="small font-weight-bold text-dark">Date*</label>
                                <input type="date" id="view_date" name="view_date" style="border: none;" class="form-control form-control-sm"
                                    required readonly>
                            </div>
                            <div class="col-6">
                                <label class="small font-weight-bold text-dark">Document No*</label>
                                <input type="text" id="view_documentno" name="view_documentno" style="border: none;"
                                    class="form-control form-control-sm" required readonly>
                            </div>
                        </div>
                        <div class="form-row mb-1">
                            <div class="col-3">
                                <label class="small font-weight-bold text-dark">Client Name*</label><br>
                                <input type="text" id="view_clientname" name="view_clientname" style="border: none;"
                                    class="form-control form-control-sm" required readonly>
                            </div>
                            <div class="col-9">
                                <label class="small font-weight-bold text-dark">Client Address*</label>
                                <textarea id="view_address" name="view_address" style="border: none;height: 30px;" class="form-control form-control-sm" required readonly></textarea>
                            </div>
                        </div>
                        <div class="form-row mb-1">
                            <div class="col-3">
                                <label class="small font-weight-bold text-dark">From*</label>
                                <input type="date" id="view_fromdate" name="view_fromdate" style="border: none;"
                                    class="form-control form-control-sm" required readonly>
                            </div>
                            <div class="col-3">
                                <label class="small font-weight-bold text-dark">To*</label>
                                <input type="date" id="view_todate" name="view_todate" style="border: none;"
                                    class="form-control form-control-sm" required readonly>
                            </div>

                            <div class="col-2">
                            </div>
                            <div class="col-2">
                                <label class="small font-weight-bold text-dark">Holidays*</label>
                                <input type="number" id="view_holidays" name="view_holidays" style="border: none;"
                                    class="form-control form-control-sm" required value="0" readonly>
                            </div>
                            <div class="col-2">
                                <label class="small font-weight-bold text-dark">Special Holidays*</label>
                                <input type="number" id="view_specialholidays" name="view_specialholidays" style="border: none;"
                                    class="form-control form-control-sm" required value="0" readonly>
                            </div>
                        </div>
                        <hr>
                        <div class="center-block fix-width scroll-inner">
                            <table class="table table-striped table-bordered table-sm small nowrap display"
                                id="view_tableorder">
                                <thead>
                                    <tr>
                                        <th></th>
                                        <th>Shift Rate</th>
                                        <th>Salary Rate</th>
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
                                        @foreach($holidays as $holiday)
                                        <th class="text-center">D</th>
                                        <th class="text-center">N</th>
                                        @endforeach
                                    </tr>
                                </thead>
                                <tbody id="view_requestdetaillist">
                                </tbody>
                                <tfoot>
                                    <tr style="font-weight: bold;">
                                        <td class="text-right">Total Shift:</td>
                                        <td></td>
                                        <td></td>
                                        @foreach($holidays as $holiday)
                                        <th style="border-bottom: 1px solid rgb(5, 5, 5);"
                                            id="view_{{$holiday->name}}_daytotal" class="text-center requesttotal">0
                                        </th>
                                        <th style="border-bottom: 1px solid rgb(5, 5, 5);"
                                            id="view_{{$holiday->name}}_nighttotal" class="text-center requesttotal">
                                            0
                                        </th>
                                        @endforeach
                                    </tr>
                                    <tr class="line-break">
                                        <td style="padding-top: 5px" colspan="5">&nbsp;</td>
                                    </tr>
                                    <tr style="font-weight: bold;background-color: darkseagreen;color: black;">
                                        <td class="text-right">Price Per Shift:</td>
                                        <td></td>
                                        <td></td>
                                        @foreach($holidays as $holiday)
                                        <th id="view_{{$holiday->name}}_daypricepershift"
                                            class="text-center pricepershift">0</th>
                                        <th id="view_{{$holiday->name}}_nightpricepershift"
                                            class="text-center pricepershift">0
                                        </th>
                                        @endforeach
                                    </tr>
                                    <tr style="font-weight: bold;background-color: darkseagreen;color: black;">
                                        <td class="text-right">Price Per Day:</td>
                                        <td></td>
                                        <td></td>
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
                                        <td class="text-right">Cost Per Shift:</td>
                                        <td></td>
                                        <td></td>
                                        @foreach($holidays as $holiday)
                                        <th id="view_{{$holiday->name}}_daycostshift" class="text-center costshift">0
                                        </th>
                                        <th id="view_{{$holiday->name}}_nightcostshift"
                                            class="text-center costshift">0
                                        </th>
                                        @endforeach
                                    </tr>
                                    <tr style="font-weight: bold;background-color: darkseagreen;color: black;">
                                        <td class="text-right">Cost Per Day:</td>
                                        <td></td>
                                        <td></td>
                                        @foreach($holidays as $holiday)
                                        <th></th>
                                        <th id="view_{{$holiday->name}}_costperday" class="text-center costperday">0
                                        </th>
                                        @endforeach
                                    </tr>
                                </tfoot>

                            </table>
                        </div>
                        
                        <hr>
                        <div class="form-row mb-1">
                            <div class="col-6">
                                <label class="small font-weight-bold text-dark"><b>Summary / Total
                                        Price*</b></label>
                                <div class="center-block fix-width scroll-inner">
                                    <table
                                        class="table table-striped table-bordered table-sm small nowrap display"
                                        style="width: 100%;color: black;background-color: lightskyblue;" id="price_summary">
                                        <tbody>
                                            <tr>
                                                <td></td>
                                                <td class="text-center">Monthly</td>
                                                <td class="text-center">Yearly</td>
                                                <td class="text-center">Period(<span id="view_monthrange"></span>Month)</td>
                                            </tr>
                                            <tr>
                                                <td>Price</td>
                                                <td class="text-right" id="view_monthlyprice"></td>
                                                <td class="text-right" id="view_yearlyprice"></td>
                                                <td class="text-right" id="view_periodprice"></td>
                                            </tr>
                                            <tr>
                                                <td>SSCL (<input type="text" id="view_sscl" name="view_sscl" readonly value="0"
                                                        style="width: 27px;border: none; background-color: transparent">%)
                                                </td>
                                                <td class="text-right" id="view_monthlysscl"></td>
                                                <td class="text-right" id="view_yearlysscl"></td>
                                                <td class="text-right" id="view_periodsscl"></td>
                                            </tr>
                                            <tr>
                                                <td>VAT (<input type="text" id="view_vat" name="view_vat" readonly value="0"
                                                        style="width: 27px;border: none; background-color: transparent">%)
                                                </td>
                                                <td class="text-right" id="view_monthlyvat"></td>
                                                <td class="text-right" id="view_yearlyvat"></td>
                                                <td class="text-right" id="view_periodvat"></td>
                                            </tr>
                                            <tr>
                                                <td>Final Price</td>
                                                <td class="text-right" id="view_monthlyfinalprice"></td>
                                                <td class="text-right" id="view_yearlyfinalprice"></td>
                                                <td class="text-right" id="view_periodfinalprice"></td>
                                            </tr>
                                        </tbody>

                                        <tbody>

                                        </tbody>
                                    </table>
                                </div>
                            </div>

                            <div class="col-6">
                                <label class="small font-weight-bold text-dark"><b>Summary / Gross
                                        Profit*</b></label>
                                <div class="center-block fix-width scroll-inner">
                                    <table
                                        class="table table-striped table-bordered table-sm small nowrap display"
                                        style="width: 100%;color: black;background-color: lightskyblue;" id="price_summary">
                                        <tbody>
                                            <tr>
                                                <td></td>
                                                <td class="text-center">Monthly</td>
                                                <td class="text-center">Yearly</td>
                                                <td class="text-center" class="text-center">Period(<span id="view_grossmonthrange"></span>Month)</td>
                                            </tr>
                                            <tr>
                                                <td>Sales</td>
                                                <td class="text-right" id="view_monthlysales"></td>
                                                <td class="text-right" id="view_yearlysales"></td>
                                                <td class="text-right" id="view_periodsales"></td>
                                            </tr>
                                            <tr>
                                                <td>Cost</td>
                                                <td class="text-right" id="view_monthlycost"></td>
                                                <td class="text-right" id="view_yearlycost"></td>
                                                <td class="text-right" id="view_periodcost"></td>
                                            </tr>
                                            <tr>
                                                <td>Gross Profit</td>
                                                <td class="text-right" id="view_monthlygrossprofit"></td>
                                                <td class="text-right" id="view_yearlygrossprofit"></td>
                                                <td class="text-right" id="view_periodgrossprofit"></td>
                                            </tr>
                                        </tbody>

                                        <tbody>

                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>

                        <hr>
                        <div class="form-row mb-1">
                            <div class="col-12">
                                <label class="small font-weight-bold text-dark"><b>Approved By*</b></label>
                                <div class="center-block fix-width scroll-inner">
                                    <table
                                        class="table table-striped table-sm small nowrap display"
                                        style="width: 100%;color: black;">
                                        <tbody style="background: white">
                                            <tr style="background: white">
                                                <td style="border: none" class="text-center font-weight-bold">1st Approvel</td>
                                                <td style="border: none" class="text-center font-weight-bold">2nd Approvel</td>
                                                <td style="border: none" class="text-center font-weight-bold">3rd Approvel</td>
                                            </tr>
                                            <tr style="background: white">
                                                <td style="border: none" class="text-center" id="firstapprovel"></td>
                                                <td style="border: none" class="text-center" id="secondapprovel"></td>
                                                <td style="border: none" class="text-center" id="thirdapprovel"></td>
                                            </tr>
                                            <tr style="background: white">
                                                <td style="border: none" class="text-center" id="firstapproveldesignation"></td>
                                                <td style="border: none" class="text-center" id="secondapproveldesignation"></td>
                                                <td style="border: none" class="text-center" id="thirdapproveldesignation"></td>
                                            </tr>
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>
 
                        <input type="hidden" name="view_hidden_id" id="view_hidden_id" />
                    </form>
                </div>
            </div>
        </div>
        <div class="modal-footer p-2">
            <button type="button" name="print_button" id="print_button"
                class="btn btn-warning px-3 btn-sm" onclick="printModal()">Print</button>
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

   

    <!-- Modal Area End -->
</main>

@endsection


@section('script')

<script>

// insert array part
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
// console.log(titleArrays);
// console.log(rateArrays);
}

// edit array part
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
// console.log(titleArrays2);
// console.log(rateArrays2);
}
    $(document).ready(function () {
      

         $("#newbusness_link").addClass('navbtnactive');
            $('#security_menu_link').addClass('active');

        $('#dataTable').DataTable({
                "destroy": true,
                "processing": true,
                "serverSide": true,
                ajax: {
                    url: scripturl + '/Security/newbusinesslist.php',

                    type: "POST", // you can use GET
                    data: {
                        },
                    
                },
                dom: "<'row'<'col-sm-5'B><'col-sm-2'l><'col-sm-5'f>>" + "<'row'<'col-sm-12'tr>>" + "<'row'<'col-sm-5'i><'col-sm-7'p>>",
            responsive: true,
            lengthMenu: [
                [10, 25, 50, -1],
                [10, 25, 50, 'All'],
            ],
            "buttons": [
                { extend: 'csv', className: 'btn btn-success btn-sm', title: 'New Business Proposal', text: '<i class="fas fa-file-csv mr-2"></i> CSV', },
                { 
                    extend: 'print', 
                    title: 'New Business Proposal',
                    className: 'btn btn-primary btn-sm', 
                    text: '<i class="fas fa-print mr-2"></i> Print',
                    customize: function ( win ) {
                        $(win.document.body).find( 'table' )
                            .addClass( 'compact' )
                            .css( 'font-size', 'inherit' );
                    }, 
                },
            ],
                "order": [[ 0, "desc" ]],
                "columns": [
                    {
                        "data": "id",
                        "className": 'text-dark'
                    }, 
                    {
                        "data": null,
                        "className": 'text-dark',
                        "render": function (data, type, full, meta) { 
                            if ((data.service_no == '') || (data.service_no== null)) {
                                return '';
                            } else {
                                return data.service_no + '-' + data.emp_name_with_initial;
                            }
                        }
                    },
                    {
                        "data": "date",
                        "className": 'text-dark'
                    },
                    {
                        "data": "document_no",
                        "className": 'text-dark'
                    }, 
                    {
                        "data": "client_name",
                        "className": 'text-dark'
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
                                    button += ' <button name="appL1" id="' + full['id'] + '" class="appL1 btn btn-outline-danger btn-sm" type="submit"><i class="fas fa-level-up-alt"></i></button>';
                            }
                        }
                        if (approvel02) {
                            if (full['approve_01'] == 1 && full['approve_02']==0) {                             
                                    button += ' <button name="appL2" id="' + full['id'] + '" class="appL2 btn btn-outline-warning btn-sm" type="submit"><i class="fas fa-level-up-alt"></i></button>';
                            }
                        }
                        if (approvel03) {
                            if (full['approve_02'] == 1 && full['approve_03']==0) {
                                    button += ' <button name="appL3" id="' + full['id'] + '" class="appL3 btn btn-outline-info btn-sm" type="submit"><i class="fas fa-level-up-alt"></i></button>';
                            }
                        }
                        if (listcheck) {
                            if (full['approve_03']==1) {
                                    button += ' <button name="view" id="' + full['id'] + '" class="view btn btn-outline-secondary btn-sm" type="submit"><i class="fas fa-eye"></i></button>';
                            }
                        }
                        if (editcheck) {
                            if (full['approve_status']==0) {
                                    button += ' <button name="edit" id="' + full['id'] + '" class="edit btn btn-outline-primary btn-sm" type="submit"><i class="fas fa-pencil-alt"></i></button>';
                        }
                    }
                        if (statuscheck) {
                                if (full['status'] == 1) {
                                    button += ' <a href="newbusinessproposalstatus/' + full['id'] + '/2 " onclick="return deactive_confirm()" target="_self" class="btn btn-outline-success btn-sm mr-1 "><i class="fas fa-check"></i></a>';
                                } else {
                                    button += '&nbsp;<a href="newbusinessproposalstatus/' + full['id'] + '/1 "  onclick="return active_confirm()" target="_self" class="btn btn-outline-warning btn-sm mr-1 "><i class="fas fa-times"></i></a>';
                                }
                        }
                        if (deletecheck) {
                            if (full['approve_status']==0) {
                            button += ' <button name="delete" id="' + full['id'] + '" quotation_id="' + full['quotation_id'] + '" class="delete btn btn-outline-danger btn-sm"><i class="far fa-trash-alt"></i></button>';
                        }
                    }

                        return button;
                    }
                }
                ],
                drawCallback: function(settings) {
                    $('[data-toggle="tooltip"]').tooltip();
                }
            });



        $('#create_record').click(function () {
            $('.modal-title').text('Add New Business Proposal');
            $('#action_button').html('Add');
            $('#action').val('Add');
            $('#form_result').html('');
            $('#formTitle')[0].reset();

            $('#formModal').modal('show');
        });


            $('#btncreateorder').click(function () {
            // var quotation = $('#quotation').val();
            var documentno = $('#documentno').val();
            var employee = $('#employee').val();
            var date = $('#date').val();
            var clientname = $('#clientname').val();
            var address = $('#address').val();
            var fromdate = $('#fromdate').val();
            var todate = $('#todate').val();
            var holidays = $('#holidays').val();
            var specialholidays = $('#specialholidays').val();
            var sscl_precentage = $('#sscl').val();
            var vat_precentage = $('#vat').val();

            var monthrange = $('#monthrange').text();
            var monthlyprice = $('#monthlyprice').text().replace(/,/g, '');
            var yearlyprice = $('#yearlyprice').text().replace(/,/g, '');
            var periodprice = $('#periodprice').text().replace(/,/g, '');
            var monthlysscl = $('#monthlysscl').text().replace(/,/g, '');
            var yearlysscl = $('#yearlysscl').text().replace(/,/g, '');
            var periodsscl = $('#periodsscl').text().replace(/,/g, '');
            var monthlyvat = $('#monthlyvat').text().replace(/,/g, '');
            var yearlyvat = $('#yearlyvat').text().replace(/,/g, '');
            var periodvat = $('#periodvat').text().replace(/,/g, '');
            var monthlyfinalprice = $('#monthlyfinalprice').text().replace(/,/g, '');
            var yearlyfinalprice = $('#yearlyfinalprice').text().replace(/,/g, '');
            var periodfinalprice = $('#periodfinalprice').text().replace(/,/g, '');
            var monthlysales = $('#monthlysales').text().replace(/,/g, '');
            var yearlysales = $('#yearlysales').text().replace(/,/g, '');
            var periodsales = $('#periodsales').text().replace(/,/g, '');
            var monthlycost = $('#monthlycost').text().replace(/,/g, '');
            var yearlycost = $('#yearlycost').text().replace(/,/g, '');
            var periodcost = $('#periodcost').text().replace(/,/g, '');
            var monthlygrossprofit = $('#monthlygrossprofit').text().replace(/,/g, '');
            var yearlygrossprofit = $('#yearlygrossprofit').text().replace(/,/g, '');
            var periodgrossprofit = $('#periodgrossprofit').text().replace(/,/g, '');

            if (employee == '' || date == '' || clientname == '' || address == '' || fromdate == '' || todate == '') {

                $("#submitBtn").click();
                titleArrays = {};
                rateArrays = {};
            } else {
            //   console.log(titleArrays);
            // console.log(rateArrays);

                $.ajax({
                    method: "POST",
                    dataType: "json",
                    data: {
                        _token: '{{ csrf_token() }}',
                        DetailsArrays: titleArrays,
                        RateArrays: rateArrays,
                        // quotation:quotation,
                        documentno:documentno,
                        employee: employee,
                        date: date,
                        clientname: clientname,
                        address: address,
                        fromdate: fromdate,
                        todate: todate,
                        holidays: holidays,
                        specialholidays: specialholidays,
                        sscl_precentage:sscl_precentage,
                        vat_precentage:vat_precentage,
                        monthrange: monthrange,
                        monthlyprice:monthlyprice,
                        yearlyprice:yearlyprice,
                        periodprice: periodprice,
                        monthlysscl:monthlysscl,
                        yearlysscl:yearlysscl,
                        periodsscl: periodsscl,
                        monthlyvat:monthlyvat,
                        yearlyvat:yearlyvat,
                        periodvat:periodvat,
                        monthlyfinalprice: monthlyfinalprice,
                        yearlyfinalprice:yearlyfinalprice,
                        periodfinalprice:periodfinalprice,
                        monthlysales: monthlysales,
                        yearlysales:yearlysales,
                        periodsales:periodsales,
                        monthlycost: monthlycost,
                        yearlycost:yearlycost,
                        periodcost:periodcost,
                        monthlygrossprofit: monthlygrossprofit,
                        yearlygrossprofit:yearlygrossprofit,
                        periodgrossprofit:periodgrossprofit,

                    },
                    url: "{{ route('newbusinessproposalinsert') }}",
                    success: function (result) {
                        if (result.status == 1) {
                            location.reload();
                            $('#formModal').modal('hide');
                        }
                        else if(result.status == 2){
                            $('#btncreateorder').prop('disabled', false).html(
                    '<i class="fas fa-plus"></i> Create Order');
                    alert(result.message);
                        }
                        action(result.action);
                    }
                });
            }
            });

              // request edit part
        $(document).on('click', '.edit', function () {
            var id = $(this).attr('id');
            $('#hidden_id2').val(id);

            $('#form_result2').html('');
            $.ajaxSetup({
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                }
            })

            $.ajax({
                url: '{!! route("newbusinessproposaledit") !!}',
                type: 'POST',
                dataType: "json",
                data: {
                    id: id
                },
                success: function (data) {
                    var empid = data.result.mainData.empid;
                    var empname = (data.result.mainData.service_no+"-"+data.result.mainData.emp_name_with_initial);
                    var newOption = new Option(empname, empid, true, true);
                    $('#employee2').append(newOption).trigger('change');

                    $('#date2').val(data.result.mainData.date);
                    $('#documentno2').val(data.result.mainData.document_no);
                    $('#clientname2').val(data.result.mainData.client_name);
                    $('#address2').val(data.result.mainData.client_address);
                    $('#fromdate2').val(data.result.mainData.fromdate);
                    $('#todate2').val(data.result.mainData.todate);
                    $('#holidays2').val(data.result.mainData.holidays);
                    $('#sscl2').val(data.result.mainData.sscl_precentage);
                    $('#vat2').val(data.result.mainData.vat_precentage);
                    $('#specialholidays2').val(data.result.mainData.special_holidays);

                    $('#requestdetaillist2').html(data.result.requestdata);

                    $('#hidden_id2').val(id);
                    $('.modal-title2').text('Edit New Business Proposal');
                    $('#btncreateorder2').html('Update');
                    $('#formModal2').modal('show');
                    // editgetVatDateInputChange();
                    calculateTotal2();
                    

                }
            })


        });

        // update btn
        $('#btncreateorder2').click(function () {
            var documentno = $('#documentno2').val();
            var employee = $('#employee2').val();
            var date = $('#date2').val();
            var clientname = $('#clientname2').val();
            var address = $('#address2').val();
            var fromdate = $('#fromdate2').val();
            var todate = $('#todate2').val();
            var holidays = $('#holidays2').val();
            var specialholidays = $('#specialholidays2').val();
            var sscl_precentage = $('#sscl2').val();
            var vat_precentage = $('#vat2').val();
            var hidden_id = $('#hidden_id2').val();

            var monthrange = $('#monthrange2').text();
            var monthlyprice = $('#monthlyprice2').text().replace(/,/g, '');
            var yearlyprice = $('#yearlyprice2').text().replace(/,/g, '');
            var periodprice = $('#periodprice2').text().replace(/,/g, '');
            var monthlysscl = $('#monthlysscl2').text().replace(/,/g, '');
            var yearlysscl = $('#yearlysscl2').text().replace(/,/g, '');
            var periodsscl = $('#periodsscl2').text().replace(/,/g, '');
            var monthlyvat = $('#monthlyvat2').text().replace(/,/g, '');
            var yearlyvat = $('#yearlyvat2').text().replace(/,/g, '');
            var periodvat = $('#periodvat2').text().replace(/,/g, '');
            var monthlyfinalprice = $('#monthlyfinalprice2').text().replace(/,/g, '');
            var yearlyfinalprice = $('#yearlyfinalprice2').text().replace(/,/g, '');
            var periodfinalprice = $('#periodfinalprice2').text().replace(/,/g, '');
            var monthlysales = $('#monthlysales2').text().replace(/,/g, '');
            var yearlysales = $('#yearlysales2').text().replace(/,/g, '');
            var periodsales = $('#periodsales2').text().replace(/,/g, '');
            var monthlycost = $('#monthlycost2').text().replace(/,/g, '');
            var yearlycost = $('#yearlycost2').text().replace(/,/g, '');
            var periodcost = $('#periodcost2').text().replace(/,/g, '');
            var monthlygrossprofit = $('#monthlygrossprofit2').text().replace(/,/g, '');
            var yearlygrossprofit = $('#yearlygrossprofit2').text().replace(/,/g, '');
            var periodgrossprofit = $('#periodgrossprofit2').text().replace(/,/g, '');

            if (employee == '' || date == '' || clientname == '' || address == '' || fromdate == '' || todate == '') {

                $("#submitBtn2").click();
                titleArrays2 = {};
                rateArrays2 = {};
            } else {
              console.log(titleArrays2);
            console.log(rateArrays2);

                $.ajax({
                    method: "POST",
                    dataType: "json",
                    data: {
                        _token: '{{ csrf_token() }}',
                        DetailsArrays: titleArrays2,
                        RateArrays: rateArrays2,
                        documentno:documentno,
                        employee: employee,
                        date: date,
                        clientname: clientname,
                        address: address,
                        fromdate: fromdate,
                        todate: todate,
                        holidays: holidays,
                        specialholidays: specialholidays,
                        sscl_precentage:sscl_precentage,
                        vat_precentage:vat_precentage,
                        hidden_id: hidden_id,
                        monthrange: monthrange,
                        monthlyprice:monthlyprice,
                        yearlyprice:yearlyprice,
                        periodprice: periodprice,
                        monthlysscl:monthlysscl,
                        yearlysscl:yearlysscl,
                        periodsscl: periodsscl,
                        monthlyvat:monthlyvat,
                        yearlyvat:yearlyvat,
                        periodvat:periodvat,
                        monthlyfinalprice: monthlyfinalprice,
                        yearlyfinalprice:yearlyfinalprice,
                        periodfinalprice:periodfinalprice,
                        monthlysales: monthlysales,
                        yearlysales:yearlysales,
                        periodsales:periodsales,
                        monthlycost: monthlycost,
                        yearlycost:yearlycost,
                        periodcost:periodcost,
                        monthlygrossprofit: monthlygrossprofit,
                        yearlygrossprofit:yearlygrossprofit,
                        periodgrossprofit:periodgrossprofit,

                    },
                    url: "{{ route('newbusinessproposalupdate') }}",
                    success: function (result) {
                        if (result.status == 1) {
                            location.reload();
                            $('#formModal').modal('hide');
                        }
                        else if(result.status == 2){
                            $('#btncreateorder2').prop('disabled', false).html(
                    '<i class="fas fa-plus"></i> Create Order');
                    alert(result.message);
                        }
                        action(result.action);
                    }
                });
            }
            });

        var user_id;
        var quotation_id;

        $(document).on('click', '.delete', function () {
            user_id = $(this).attr('id');
            quotation_id = $(this).attr('quotation_id');
            $('#confirmModal').modal('show');
        });

        $('#ok_button').click(function () {
            $.ajaxSetup({
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                }
            })
            $.ajax({
                url: '{!! route("newbusinessproposaldelete") !!}',
                type: 'POST',
                dataType: "json",
                data: {
                    id: user_id,
                    quotation_id:quotation_id
                },
                beforeSend: function () {
                    $('#ok_button').text('Deleting...');
                },
                success: function (data) { //alert(data);
                    setTimeout(function () {
                        $('#confirmModal').modal('hide');
                        $('#dataTable').DataTable().ajax.reload();
                        // alert('Data Deleted');
                    }, 100);
                    location.reload()
                }
            })
        });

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
                url: '{!! route("newbusinessapprovel_details") !!}',
                type: 'POST',
                dataType: "json",
                data: {
                    id: id_approve
                },
                success: function (data) {
                    var empid = data.result.mainData.empid;
                    var empname = (data.result.mainData.service_no+"-"+data.result.mainData.emp_name_with_initial);
                    var newOption = new Option(empname, empid, true, true);
                    $('#app_employee').append(newOption).trigger('change');

                    $('#app_date').val(data.result.mainData.date);
                    $('#app_documentno').val(data.result.mainData.document_no);
                    $('#app_clientname').val(data.result.mainData.client_name);
                    $('#app_address').val(data.result.mainData.client_address);
                    $('#app_fromdate').val(data.result.mainData.fromdate);
                    $('#app_todate').val(data.result.mainData.todate);
                    $('#app_holidays').val(data.result.mainData.holidays);
                    $('#app_specialholidays').val(data.result.mainData.special_holidays);
                    $('#app_sscl').val(data.result.mainData.sscl_precentage);
                    $('#app_vat').val(data.result.mainData.vat_precentage);

                    $('#app_requestdetaillist').html(data.result.requestdata);

                    $('#app_hidden_id').val(id_approve);
                    $('#app_level').val('1');
                    $('#approveconfirmModal').modal('show');
                    // app_getVatDateInputChange();
                    app_calculateTotal();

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
                url: '{!! route("newbusinessapprovel_details") !!}',
                type: 'POST',
                dataType: "json",
                data: {
                    id: id_approve
                },
                success: function (data) {
                    var empid = data.result.mainData.empid;
                    var empname = (data.result.mainData.service_no+"-"+data.result.mainData.emp_name_with_initial);
                    var newOption = new Option(empname, empid, true, true);
                    $('#app_employee').append(newOption).trigger('change');

                    $('#app_date').val(data.result.mainData.date);
                    $('#app_documentno').val(data.result.mainData.document_no);
                    $('#app_clientname').val(data.result.mainData.client_name);
                    $('#app_address').val(data.result.mainData.client_address);
                    $('#app_fromdate').val(data.result.mainData.fromdate);
                    $('#app_todate').val(data.result.mainData.todate);
                    $('#app_holidays').val(data.result.mainData.holidays);
                    $('#app_specialholidays').val(data.result.mainData.special_holidays);
                    $('#app_sscl').val(data.result.mainData.sscl_precentage);
                    $('#app_vat').val(data.result.mainData.vat_precentage);

                    $('#app_requestdetaillist').html(data.result.requestdata);

                    $('#app_hidden_id').val(id_approve);
                    $('#app_level').val('2');
                    $('#approveconfirmModal').modal('show');
                    // app_getVatDateInputChange();
                    app_calculateTotal();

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
                url: '{!! route("newbusinessapprovel_details") !!}',
                type: 'POST',
                dataType: "json",
                data: {
                    id: id_approve
                },
                success: function (data) {
                    var empid = data.result.mainData.empid;
                    var empname = (data.result.mainData.service_no+"-"+data.result.mainData.emp_name_with_initial);
                    var newOption = new Option(empname, empid, true, true);
                    $('#app_employee').append(newOption).trigger('change');

                    $('#app_date').val(data.result.mainData.date);
                    $('#app_documentno').val(data.result.mainData.document_no);
                    $('#app_clientname').val(data.result.mainData.client_name);
                    $('#app_address').val(data.result.mainData.client_address);
                    $('#app_fromdate').val(data.result.mainData.fromdate);
                    $('#app_todate').val(data.result.mainData.todate);
                    $('#app_holidays').val(data.result.mainData.holidays);
                    $('#app_specialholidays').val(data.result.mainData.special_holidays);
                    $('#app_sscl').val(data.result.mainData.sscl_precentage);
                    $('#app_vat').val(data.result.mainData.vat_precentage);

                    $('#app_requestdetaillist').html(data.result.requestdata);

                    $('#app_hidden_id').val(id_approve);
                    $('#app_level').val('3');
                    $('#approveconfirmModal').modal('show');
                    // app_getVatDateInputChange();
                    app_calculateTotal();

                }
            })


        });



        $('#approve_button').click(function () {
            var id_hidden = $('#app_hidden_id').val();
            var applevel = $('#app_level').val();
            $.ajaxSetup({
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                }
            })
            $.ajax({
                url: '{!! route("newbusinessproposalapprove") !!}',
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
                    }, 200);
                    location.reload()
                }
            })
        });
    });

// view modal
    $(document).on('click', '.view', function () {
            id_approve = $(this).attr('id');
            $.ajaxSetup({
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                }
            })

            $.ajax({
                url: '{!! route("newbusinessview_details") !!}',
                type: 'POST',
                dataType: "json",
                data: {
                    id: id_approve
                },
                success: function (data) {
                    var empid = data.result.mainData.empid;
                    var empname = (data.result.mainData.service_no+"-"+data.result.mainData.emp_name_with_initial);
                    var newOption = new Option(empname, empid, true, true);
                    $('#view_employee').append(newOption).trigger('change');

                    $('#view_date').val(data.result.mainData.date);
                    $('#view_documentno').val(data.result.mainData.document_no);
                    $('#view_clientname').val(data.result.mainData.client_name);
                    $('#view_address').val(data.result.mainData.client_address);
                    $('#view_fromdate').val(data.result.mainData.fromdate);
                    $('#view_todate').val(data.result.mainData.todate);
                    $('#view_holidays').val(data.result.mainData.holidays);
                    $('#view_specialholidays').val(data.result.mainData.special_holidays);
                    $('#view_sscl').val(data.result.mainData.sscl_precentage);
                    $('#view_vat').val(data.result.mainData.vat_precentage);

                    $('#firstapprovel').text(data.result.mainData.first_app_emp);
                    $('#secondapprovel').text(data.result.mainData.second_app_emp);
                    $('#thirdapprovel').text(data.result.mainData.third_app_emp);

                    $('#firstapproveldesignation').text(data.result.mainData.approveldesignation1);
                    $('#secondapproveldesignation').text(data.result.mainData.approveldesignation2);
                    $('#thirdapproveldesignation').text(data.result.mainData.approveldesignation3);

                    $('#view_requestdetaillist').html(data.result.requestdata);

                    $('#view_hidden_id').val(id_approve);
                    $('#view_level').val('3');
                    $('#viewModal').modal('show');
                    // view_getVatDateInputChange();
                    view_calculateTotal();

                }
            })


        });

  

        

    function deactive_confirm() {
        return confirm("Are you sure you want to deactive this?");
    }

    function active_confirm() {
        return confirm("Are you sure you want to active this?");
    }

    
    function getdocno() {
        $.ajaxSetup({
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            }
        })

        $.ajax({
            url: '{!! route("newbusinessdocno") !!}',
            type: 'POST',
            dataType: "json",
            // data: {
            //     id: supplierID
            // },
            success: function (data) {
                $('#documentno').val('NBP-' + data.result);

            }
        })
    }
</script>
<script>
    // get vat for insert model
    function getVatDateInputChange(){
        var value=$('#date').val()
        // console.log(value);
        $.ajaxSetup({
                        headers: {
                            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                        }
                    })

                    var ajaxRequest = $.ajax({
                        url: '{!! route("newbusinessgetvat") !!}',
                        type: 'POST',
                        dataType: "json",
                        data: { date: value },
                    });

                    ajaxRequest.done(function (data) {
                        $('#vat').val(data.vat_result)
                        $('#sscl').val(data.sscl_result)
                    });

                    ajaxRequest.then(function () {
                        // calculate();
                    });

    }

     // get vat for edit model
     function editgetVatDateInputChange(){
        var value=$('#date2').val()
        // console.log(value);
        $.ajaxSetup({
                        headers: {
                            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                        }
                    })

                    var ajaxRequest = $.ajax({
                        url: '{!! route("newbusinessgetvat") !!}',
                        type: 'POST',
                        dataType: "json",
                        data: { date: value },
                    });

                    ajaxRequest.done(function (data) {
                        $('#vat2').val(data.vat_result)
                        $('#sscl2').val(data.sscl_result)
                    });

                    ajaxRequest.then(function () {
                        calculateTotal2();
                    });

    }

    // get vat for approvel model
    function app_getVatDateInputChange(){
        var value=$('#app_date').val()
        // console.log(value);
        $.ajaxSetup({
                        headers: {
                            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                        }
                    })

                    var ajaxRequest = $.ajax({
                        url: '{!! route("newbusinessgetvat") !!}',
                        type: 'POST',
                        dataType: "json",
                        data: { date: value },
                    });

                    ajaxRequest.done(function (data) {
                        $('#app_vat').val(data.vat_result)
                        $('#app_sscl').val(data.sscl_result)
                    });

                    ajaxRequest.then(function () {
                        app_calculateTotal();
                    });

    }

    // get vat for view model
    function view_getVatDateInputChange(){
        var value=$('#view_date').val()
        // console.log(value);
        $.ajaxSetup({
                        headers: {
                            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                        }
                    })

                    var ajaxRequest = $.ajax({
                        url: '{!! route("newbusinessgetvat") !!}',
                        type: 'POST',
                        dataType: "json",
                        data: { date: value },
                    });

                    ajaxRequest.done(function (data) {
                        $('#view_vat').val(data.vat_result)
                        $('#view_sscl').val(data.sscl_result)
                    });

                    ajaxRequest.then(function () {
                        view_calculateTotal();
                    });

    }

    $(document).ready(function () {
        $.ajaxSetup({
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            }
        });

        $('#employee').select2({
            width: '100%',
            minimumInputLength: 1,
            ajax: {
                url: '{!! route("employee_list_sel2") !!}',
                type: 'POST',
                dataType: 'json',
                data: function (params) {
                    return {
                        search: params.term
                    };
                },
                processResults: function (data) {
                    return {
                        results: $.map(data, function (item) {
                            return {
                                text: item.service_no + ' - ' + item.emp_name_with_initial,
                                id: item.id
                            };
                        })
                    };
                }
            }
        });

        // edit model emp select
        $('#employee2').select2({
            width: '100%',
            minimumInputLength: 1,
            ajax: {
                url: '{!! route("employee_list_sel2") !!}',
                type: 'POST',
                dataType: 'json',
                data: function (params) {
                    return {
                        search: params.term
                    };
                },
                processResults: function (data) {
                    return {
                        results: $.map(data, function (item) {
                            return {
                                text: item.service_no + ' - ' + item.emp_name_with_initial,
                                id: item.id
                            };
                        })
                    };
                }
            }
        });

    });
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
           calculateTotal();
       }
       var inputFields1 = document.querySelectorAll('.salaryrate-input');
       inputFields1.forEach(function (inputField) {
           inputField.addEventListener('keyup', checkpricevalidate);
       });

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
                };
            }

            if (time === 'day') {
                holidayTotals[holidayName].dayTotal += inputValue;
            } else if (time === 'night') {
                holidayTotals[holidayName].nightTotal += inputValue;
            }

//------------------------------------------------------------------------------------------------------------------------------------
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

            if (!salaryRateAlertShown && parseFloat(costshiftvalue) > 0.8 * parseFloat(shiftvalue)) {
            $('#' + jobtitle + '_salaryrate').val('');
            salaryRateAlertShown = true;    
        }
         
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
   

        });
        // console.log(holidayTotals);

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


function calculatPrice(){
   // total sales calculation
    var holidays = parseInt($('#holidays').val());
    var specialholidays = parseInt($('#specialholidays').val());

    var totaldays=holidays+specialholidays;
    var monthlyprice=0;

    var holidaytotalprice = 0;
    var specialdaytotalprice = 0;
    var weekdaytotalprice = 0;
    var saturdaytotalprice = 0;
    var sundaytotalprice = 0;
   
    holidaytotalprice = parseFloat(document.getElementById('Holidays_priceperday').textContent);
    specialdaytotalprice = parseFloat(document.getElementById('Special Days_priceperday').textContent);
    weekdaytotalprice = parseFloat(document.getElementById('Normal Week Days_priceperday').textContent);
    saturdaytotalprice = parseFloat(document.getElementById('Saturdays_priceperday').textContent);
    sundaytotalprice = parseFloat(document.getElementById('Sundays_priceperday').textContent);

    // monthly sales calculaton
    var weekdaymonthlyprice=(weekdaytotalprice*(22-totaldays)).toFixed(2);
    var saturdaymonthlyprice=(saturdaytotalprice*(4)).toFixed(2);
    var sundaymonthlyprice=(sundaytotalprice*(4)).toFixed(2);
    var holidaymonthlyprice=(holidaytotalprice*(holidays)).toFixed(2);
    var specialholidaymonthlyprice=(specialdaytotalprice*(specialholidays)).toFixed(2);

    var totalmonthlysale=parseFloat(weekdaymonthlyprice)+parseFloat(saturdaymonthlyprice)+parseFloat(sundaymonthlyprice)+parseFloat(holidaymonthlyprice)+parseFloat(specialholidaymonthlyprice);
    totalmonthlysale.toFixed(2);
    var totalmonthlysale1 = totalmonthlysale.toFixed(2).replace(/\B(?=(\d{3})+(?!\d))/g, ",");
    $('#monthlyprice').text(totalmonthlysale1);

     // yearly sales calculaton
     var totalyearlysale=totalmonthlysale*12;
     var totalyearlysale1 = totalyearlysale.toFixed(2).replace(/\B(?=(\d{3})+(?!\d))/g, ",");
     $('#yearlyprice').text(totalyearlysale1);

      // range sales calculaton
      var fromdate = new Date($('#fromdate').val());
      var todate = new Date($('#todate').val());
      var monthsDifference = (todate.getFullYear() - fromdate.getFullYear()) * 12 + todate.getMonth() - fromdate.getMonth();
      $('#monthrange').text(monthsDifference);

    //   var totalrangesale = totalmonthlysale * monthsDifference;
    //   totalrangesale.toFixed(2);
    //   var totalrangesale1 = totalrangesale.toFixed(2).replace(/\B(?=(\d{3})+(?!\d))/g, ",");
    //   $('#periodprice').text(totalrangesale1);

      var timeDifference = todate - fromdate;
      var yearsDifference = timeDifference / (365 * 24 * 60 * 60 * 1000);
      var totalrangesale = yearsDifference * totalyearlysale;
      var totalrangesale1 = totalrangesale.toFixed(2).replace(/\B(?=(\d{3})+(?!\d))/g, ",");
      $('#periodprice').text(totalrangesale1);

    // sscl calculate
    var sscl = $('#sscl').val();
    var monthlyssl=(totalmonthlysale)*sscl/100;
    var yearlysscl=(totalyearlysale)*sscl/100;
    var rangesscl=(monthlyssl)*24;

    var monthlyssl1 = monthlyssl.toFixed(2).replace(/\B(?=(\d{3})+(?!\d))/g, ",");
    $('#monthlysscl').text(monthlyssl1);
    var yearlysscl1 = yearlysscl.toFixed(2).replace(/\B(?=(\d{3})+(?!\d))/g, ",");
    $('#yearlysscl').text(yearlysscl1);
    var rangesscl1 = rangesscl.toFixed(2).replace(/\B(?=(\d{3})+(?!\d))/g, ",");
    $('#periodsscl').text(rangesscl1);
    
    //vat calculation
    var vat = $('#vat').val();
    var monthlvat=(totalmonthlysale+monthlyssl)*vat/100;
    var yearlyvat=(totalyearlysale+yearlysscl)*vat/100;
    var rangevat=(monthlvat)*24;

    var monthlvat1 = monthlvat.toFixed(2).replace(/\B(?=(\d{3})+(?!\d))/g, ",");
    $('#monthlyvat').text(monthlvat1);
    var yearlyvat1 = yearlyvat.toFixed(2).replace(/\B(?=(\d{3})+(?!\d))/g, ",");
    $('#yearlyvat').text(yearlyvat1);
    var rangevat1 = rangevat.toFixed(2).replace(/\B(?=(\d{3})+(?!\d))/g, ",");
    $('#periodvat').text(rangevat1);

    //final price calculation
    var monthlyfinalprice=totalmonthlysale+monthlyssl+monthlvat;
    var yearlyfinalprice=totalyearlysale+yearlysscl+yearlyvat;
    var periodfinalprice=totalrangesale+rangesscl+rangevat;

    var monthlyfinalprice1 = monthlyfinalprice.toFixed(2).replace(/\B(?=(\d{3})+(?!\d))/g, ",");
    $('#monthlyfinalprice').text(monthlyfinalprice1);
    var yearlyfinalprice1 = yearlyfinalprice.toFixed(2).replace(/\B(?=(\d{3})+(?!\d))/g, ",");
    $('#yearlyfinalprice').text(yearlyfinalprice1);
    var periodfinalprice1 = periodfinalprice.toFixed(2).replace(/\B(?=(\d{3})+(?!\d))/g, ",");
    $('#periodfinalprice').text(periodfinalprice1);

      //-------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------


      // Gross Profit calculation
      var totalmonthlysale1 = totalmonthlysale.toFixed(2).replace(/\B(?=(\d{3})+(?!\d))/g, ",");
      $('#monthlysales').text(totalmonthlysale1);
      var totalyearlysale1 = totalyearlysale.toFixed(2).replace(/\B(?=(\d{3})+(?!\d))/g, ",");
      $('#yearlysales').text(totalyearlysale1);
      var totalrangesale1 = totalrangesale.toFixed(2).replace(/\B(?=(\d{3})+(?!\d))/g, ",");
      $('#periodsales').text(totalrangesale1);

      var holidaycostprice = 0;
      var specialdaycostprice = 0;
      var weekdaycostprice = 0;
      var saturdaycostprice = 0;
      var sundaycostprice = 0;
   
      holidaycostprice = parseFloat(document.getElementById('Holidays_costperday').textContent);
      specialdaycostprice = parseFloat(document.getElementById('Special Days_costperday').textContent);
      weekdaycostprice = parseFloat(document.getElementById('Normal Week Days_costperday').textContent);
      saturdaycostprice = parseFloat(document.getElementById('Saturdays_costperday').textContent);
      sundaycostprice = parseFloat(document.getElementById('Sundays_costperday').textContent);

      // monthly cost calculaton
      var weekdaymonthlycostprice=(weekdaycostprice*(22-totaldays)).toFixed(2);
      var saturdaymonthlcostyprice=(saturdaycostprice*(4)).toFixed(2);
      var sundaymonthlycostprice=(sundaycostprice*(4)).toFixed(2);
      var holidaymonthlycostprice=(holidaycostprice*(holidays)).toFixed(2);
      var specialholidaymonthlycostprice=(specialdaycostprice*(specialholidays)).toFixed(2);

      var totalmonthlycost=parseFloat(weekdaymonthlycostprice)+parseFloat(saturdaymonthlcostyprice)+parseFloat(sundaymonthlycostprice)+parseFloat(holidaymonthlycostprice)+parseFloat(specialholidaymonthlycostprice);
      totalmonthlycost.toFixed(2);
      var totalmonthlycost1 = totalmonthlycost.toFixed(2).replace(/\B(?=(\d{3})+(?!\d))/g, ",");
      $('#monthlycost').text(totalmonthlycost1);

      // yearly cost calculaton
     var totalyearlycost=totalmonthlycost*12;
     totalyearlycost.toFixed(2);
     var totalyearlycost1 = totalyearlycost.toFixed(2).replace(/\B(?=(\d{3})+(?!\d))/g, ",");
     $('#yearlycost').text(totalyearlycost1);

    //  range sales calculaton
     var costfromdate = new Date($('#fromdate').val());
      var costtodate = new Date($('#todate').val());
      // Calculate the difference in months
      var costmonthsDifference = (costtodate.getFullYear() - costfromdate.getFullYear()) * 12 + costtodate.getMonth() - costfromdate.getMonth();
      $('#grossmonthrange').text(costmonthsDifference);

    //   var costtimeDifference = costtodate - costfromdate;
    //   var costyearsDifference = costtimeDifference / (365 * 24 * 60 * 60 * 1000);
    //   console.log(costtimeDifference,costyearsDifference);
    //   var costtotalrangesale = costyearsDifference * totalyearlycost;
    //   $('#periodcost').text(costtotalrangesale.toFixed(2));

    var costtotalrange = totalmonthlycost * costmonthsDifference;
    costtotalrange.toFixed(2);
    var costtotalrange1 = costtotalrange.toFixed(2).replace(/\B(?=(\d{3})+(?!\d))/g, ",");
    $('#periodcost').text(costtotalrange1);


    //   gross profit
    var monthlygrossprofit=totalmonthlysale-totalmonthlycost;
    var yearlygrossprofit=totalyearlysale-totalyearlycost;
    var rangegrossprofit=totalrangesale-costtotalrange;

    var monthlygrossprofit1 = monthlygrossprofit.toFixed(2).replace(/\B(?=(\d{3})+(?!\d))/g, ",");
    $('#monthlygrossprofit').text(monthlygrossprofit1);
    var yearlygrossprofit1 = yearlygrossprofit.toFixed(2).replace(/\B(?=(\d{3})+(?!\d))/g, ",");
    $('#yearlygrossprofit').text(yearlygrossprofit1);
    var rangegrossprofit1 = rangegrossprofit.toFixed(2).replace(/\B(?=(\d{3})+(?!\d))/g, ",");
    $('#periodgrossprofit').text(rangegrossprofit1);
}
</script>

<script>
    // normal update model
    function calculateTotal2() {
        var holidayTotals = {};
        var salaryRateAlertShown = false;

        var inputFields = document.querySelectorAll('.holiday-input2');

        inputFields.forEach(function (inputField) {
            var jobtitle = inputField.getAttribute('jobtitle_id2');
            var holidayName = inputField.getAttribute('data-holiday2');
            var time = inputField.getAttribute('data-time2');
            var inputValue = parseFloat(inputField.value) || 0;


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
                };
            }

            if (time === 'day') {
                holidayTotals[holidayName].dayTotal += inputValue;
            } else if (time === 'night') {
                holidayTotals[holidayName].nightTotal += inputValue;
            }

//------------------------------------------------------------------------------------------------------------------------------------
            // Calculate price_per_shift
            var shiftvalue = $('#' + jobtitle + '_shiftrate2').val();
            var price_per_shift = shiftvalue * inputValue;
            
            // Accumulate price_per_shift for each holiday
            if (time === 'day') {
                holidayTotals[holidayName].daypriceTotal += price_per_shift;
            } else if (time === 'night') {
                holidayTotals[holidayName].nightpriceTotal += price_per_shift;
            }

           // Update day and night price per shift (assuming these are HTML elements)
            $('#' + holidayName + '_daypricepershift2').text(holidayTotals[holidayName].daypriceTotal);
            $('#' + holidayName + '_nightpricepershift2').text(holidayTotals[holidayName].nightpriceTotal);

            // Calculate total shift
            var totalShift = holidayTotals[holidayName].daypriceTotal + holidayTotals[holidayName].nightpriceTotal;
            holidayTotals[holidayName].totalshift = totalShift;

//------------------------------------------------------------------------------------------------------------------------------------
            // Calculate cost_per_shift
            var costshiftvalue = $('#' + jobtitle + '_salaryrate2').val();
            var costprice_per_shift = costshiftvalue * inputValue;

            if (!salaryRateAlertShown && parseFloat(costshiftvalue) > 0.8 * parseFloat(shiftvalue)) {
            $('#' + jobtitle + '_salaryrate2').val('');
            salaryRateAlertShown = true;    
        }
            
            // Accumulate cost_per_shift for each holiday
            if (time === 'day') {
                holidayTotals[holidayName].daycostTotal += costprice_per_shift;
            } else if (time === 'night') {
                holidayTotals[holidayName].nightcostTotal += costprice_per_shift;
            }

           // Update day and night cost per shift (assuming these are HTML elements)
            $('#' + holidayName + '_daycostshift2').text(holidayTotals[holidayName].daycostTotal);
            $('#' + holidayName + '_nightcostshift2').text(holidayTotals[holidayName].nightcostTotal);

            // Calculate total cost shift
            var costtotalShift = holidayTotals[holidayName].daycostTotal + holidayTotals[holidayName].nightcostTotal;
            holidayTotals[holidayName].totalcostshift = costtotalShift;
   

        });
        // console.log(holidayTotals);

        for (var holidayName in holidayTotals) {
            document.getElementById(holidayName + '_daytotal2').textContent = holidayTotals[holidayName].dayTotal;
            document.getElementById(holidayName + '_nighttotal2').textContent = holidayTotals[holidayName].nightTotal;
//----------------------------------------------------------------------------------------------------------------------------------------------------------
            document.getElementById(holidayName + '_daypricepershift2').textContent = holidayTotals[holidayName].daypriceTotal.toFixed(2);
            document.getElementById(holidayName + '_nightpricepershift2').textContent = holidayTotals[holidayName].nightpriceTotal.toFixed(2);

            document.getElementById(holidayName + '_priceperday2').textContent = holidayTotals[holidayName].totalshift.toFixed(2);
//---------------------------------------------------------------------------------------------------------------------------------------------------------

            document.getElementById(holidayName + '_daycostshift2').textContent = holidayTotals[holidayName].daycostTotal.toFixed(2);
            document.getElementById(holidayName + '_nightcostshift2').textContent = holidayTotals[holidayName].nightcostTotal.toFixed(2);

            document.getElementById(holidayName + '_costperday2').textContent = holidayTotals[holidayName].totalcostshift.toFixed(2);

//----------------------------------------------------------------------------------------------------------------------------------------------------------

        }
        calculatPrice2();
    }

  

function calculatPrice2(){
   // total sales calculation
    var holidays = parseInt($('#holidays2').val());
    var specialholidays = parseInt($('#specialholidays2').val());

    var totaldays=holidays+specialholidays;
    var monthlyprice=0;

    var holidaytotalprice = 0;
    var specialdaytotalprice = 0;
    var weekdaytotalprice = 0;
    var saturdaytotalprice = 0;
    var sundaytotalprice = 0;
   
    holidaytotalprice = parseFloat(document.getElementById('Holidays_priceperday2').textContent);
    specialdaytotalprice = parseFloat(document.getElementById('Special Days_priceperday2').textContent);
    weekdaytotalprice = parseFloat(document.getElementById('Normal Week Days_priceperday2').textContent);
    saturdaytotalprice = parseFloat(document.getElementById('Saturdays_priceperday2').textContent);
    sundaytotalprice = parseFloat(document.getElementById('Sundays_priceperday2').textContent);

    // monthly sales calculaton
    var weekdaymonthlyprice=(weekdaytotalprice*(22-totaldays)).toFixed(2);
    var saturdaymonthlyprice=(saturdaytotalprice*(4)).toFixed(2);
    var sundaymonthlyprice=(sundaytotalprice*(4)).toFixed(2);
    var holidaymonthlyprice=(holidaytotalprice*(holidays)).toFixed(2);
    var specialholidaymonthlyprice=(specialdaytotalprice*(specialholidays)).toFixed(2);

    var totalmonthlysale=parseFloat(weekdaymonthlyprice)+parseFloat(saturdaymonthlyprice)+parseFloat(sundaymonthlyprice)+parseFloat(holidaymonthlyprice)+parseFloat(specialholidaymonthlyprice);
    totalmonthlysale.toFixed(2);
    var totalmonthlysale1 = totalmonthlysale.toFixed(2).replace(/\B(?=(\d{3})+(?!\d))/g, ",");
    $('#monthlyprice2').text(totalmonthlysale1);

     // yearly sales calculaton
     var totalyearlysale=totalmonthlysale*12;
     var totalyearlysale1 = totalyearlysale.toFixed(2).replace(/\B(?=(\d{3})+(?!\d))/g, ",");
     $('#yearlyprice2').text(totalyearlysale1);

      // range sales calculaton
      var fromdate = new Date($('#fromdate2').val());
      var todate = new Date($('#todate2').val());
      var monthsDifference = (todate.getFullYear() - fromdate.getFullYear()) * 12 + todate.getMonth() - fromdate.getMonth();
      $('#monthrange2').text(monthsDifference);
      var timeDifference = todate - fromdate;
      var yearsDifference = timeDifference / (365 * 24 * 60 * 60 * 1000);
      var totalrangesale = yearsDifference * totalyearlysale;
      var totalrangesale1 = totalrangesale.toFixed(2).replace(/\B(?=(\d{3})+(?!\d))/g, ",");
      $('#periodprice2').text(totalrangesale1);

    // sscl calculate
    var sscl = $('#sscl2').val();
    var monthlyssl=(totalmonthlysale)*sscl/100;
    var yearlysscl=(totalyearlysale)*sscl/100;
    var rangesscl=(monthlyssl)*24;

    var monthlyssl1 = monthlyssl.toFixed(2).replace(/\B(?=(\d{3})+(?!\d))/g, ",");
    $('#monthlysscl2').text(monthlyssl1);
    var yearlysscl1 = yearlysscl.toFixed(2).replace(/\B(?=(\d{3})+(?!\d))/g, ",");
    $('#yearlysscl2').text(yearlysscl1);
    var rangesscl1 = rangesscl.toFixed(2).replace(/\B(?=(\d{3})+(?!\d))/g, ",");
    $('#periodsscl2').text(rangesscl1);
    
    //vat calculation
    var vat = $('#vat2').val();
    var monthlvat=(totalmonthlysale+monthlyssl)*vat/100;
    var yearlyvat=(totalyearlysale+yearlysscl)*vat/100;
    var rangevat=(monthlvat)*24;

    var monthlvat1 = monthlvat.toFixed(2).replace(/\B(?=(\d{3})+(?!\d))/g, ",");
    $('#monthlyvat2').text(monthlvat1);
    var yearlyvat1 = yearlyvat.toFixed(2).replace(/\B(?=(\d{3})+(?!\d))/g, ",");
    $('#yearlyvat2').text(yearlyvat1);
    var rangevat1 = rangevat.toFixed(2).replace(/\B(?=(\d{3})+(?!\d))/g, ",");
    $('#periodvat2').text(rangevat1);

    //final price calculation
    var monthlyfinalprice=totalmonthlysale+monthlyssl+monthlvat;
    var yearlyfinalprice=totalyearlysale+yearlysscl+yearlyvat;
    var periodfinalprice=totalrangesale+rangesscl+rangevat;

    var monthlyfinalprice1 = monthlyfinalprice.toFixed(2).replace(/\B(?=(\d{3})+(?!\d))/g, ",");
    $('#monthlyfinalprice2').text(monthlyfinalprice1);
    var yearlyfinalprice1 = yearlyfinalprice.toFixed(2).replace(/\B(?=(\d{3})+(?!\d))/g, ",");
    $('#yearlyfinalprice2').text(yearlyfinalprice1);
    var periodfinalprice1 = periodfinalprice.toFixed(2).replace(/\B(?=(\d{3})+(?!\d))/g, ",");
    $('#periodfinalprice2').text(periodfinalprice1);

      //-------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------


      // Gross Profit calculation
      var totalmonthlysale1 = totalmonthlysale.toFixed(2).replace(/\B(?=(\d{3})+(?!\d))/g, ",");
      $('#monthlysales2').text(totalmonthlysale1);
      var totalyearlysale1 = totalyearlysale.toFixed(2).replace(/\B(?=(\d{3})+(?!\d))/g, ",");
      $('#yearlysales2').text(totalyearlysale1);
      var totalrangesale1 = totalrangesale.toFixed(2).replace(/\B(?=(\d{3})+(?!\d))/g, ",");
      $('#periodsales2').text(totalrangesale1);

      var holidaycostprice = 0;
      var specialdaycostprice = 0;
      var weekdaycostprice = 0;
      var saturdaycostprice = 0;
      var sundaycostprice = 0;
   
      holidaycostprice = parseFloat(document.getElementById('Holidays_costperday2').textContent);
      specialdaycostprice = parseFloat(document.getElementById('Special Days_costperday2').textContent);
      weekdaycostprice = parseFloat(document.getElementById('Normal Week Days_costperday2').textContent);
      saturdaycostprice = parseFloat(document.getElementById('Saturdays_costperday2').textContent);
      sundaycostprice = parseFloat(document.getElementById('Sundays_costperday2').textContent);

      // monthly cost calculaton
      var weekdaymonthlycostprice=(weekdaycostprice*(22-totaldays)).toFixed(2);
      var saturdaymonthlcostyprice=(saturdaycostprice*(4)).toFixed(2);
      var sundaymonthlycostprice=(sundaycostprice*(4)).toFixed(2);
      var holidaymonthlycostprice=(holidaycostprice*(holidays)).toFixed(2);
      var specialholidaymonthlycostprice=(specialdaycostprice*(specialholidays)).toFixed(2);

      var totalmonthlycost=parseFloat(weekdaymonthlycostprice)+parseFloat(saturdaymonthlcostyprice)+parseFloat(sundaymonthlycostprice)+parseFloat(holidaymonthlycostprice)+parseFloat(specialholidaymonthlycostprice);
      totalmonthlycost.toFixed(2);
      var totalmonthlycost1 = totalmonthlycost.toFixed(2).replace(/\B(?=(\d{3})+(?!\d))/g, ",");
      $('#monthlycost2').text(totalmonthlycost1);

      // yearly cost calculaton
     var totalyearlycost=totalmonthlycost*12;
     var totalyearlycost1 = totalyearlycost.toFixed(2).replace(/\B(?=(\d{3})+(?!\d))/g, ",");
     $('#yearlycost2').text(totalyearlycost1);

     //  range sales calculaton
     var costfromdate = new Date($('#fromdate2').val());
      var costtodate = new Date($('#todate2').val());
      // Calculate the difference in months
      var costmonthsDifference = (costtodate.getFullYear() - costfromdate.getFullYear()) * 12 + costtodate.getMonth() - costfromdate.getMonth();
      $('#grossmonthrange2').text(costmonthsDifference);

    //   var costtimeDifference = costtodate - costfromdate;
    //   var costyearsDifference = costtimeDifference / (365 * 24 * 60 * 60 * 1000);
    //   console.log(costtimeDifference,costyearsDifference);
    //   var costtotalrangesale = costyearsDifference * totalyearlycost;
    //   $('#periodcost').text(costtotalrangesale.toFixed(2));

    var costtotalrange = totalmonthlycost * costmonthsDifference;
    var costtotalrange1 = costtotalrange.toFixed(2).replace(/\B(?=(\d{3})+(?!\d))/g, ",");
    $('#periodcost2').text(costtotalrange1);


    //   gross profit
    var monthlygrossprofit=totalmonthlysale-totalmonthlycost;
    var yearlygrossprofit=totalyearlysale-totalyearlycost;
    var rangegrossprofit=totalrangesale-costtotalrange;

    var monthlygrossprofit1 = monthlygrossprofit.toFixed(2).replace(/\B(?=(\d{3})+(?!\d))/g, ",");
    $('#monthlygrossprofit2').text(monthlygrossprofit1);
    var yearlygrossprofit1 = yearlygrossprofit.toFixed(2).replace(/\B(?=(\d{3})+(?!\d))/g, ",");
    $('#yearlygrossprofit2').text(yearlygrossprofit1);
    var rangegrossprofit1 = rangegrossprofit.toFixed(2).replace(/\B(?=(\d{3})+(?!\d))/g, ",");
    $('#periodgrossprofit2').text(rangegrossprofit1);
}
</script>

{{-- approvel model calculations --}}
<script>
    function app_calculateTotal() {
        var holidayTotals = {};

        var inputFields = document.querySelectorAll('.app_holiday-input');

        inputFields.forEach(function (inputField) {
            var jobtitle = inputField.getAttribute('app_jobtitle_id');
            var holidayName = inputField.getAttribute('app_data-holiday');
            var time = inputField.getAttribute('app_data-time');
            var inputValue = parseFloat(inputField.value) || 0;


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
                };
            }

            if (time === 'day') {
                holidayTotals[holidayName].dayTotal += inputValue;
            } else if (time === 'night') {
                holidayTotals[holidayName].nightTotal += inputValue;
            }

//------------------------------------------------------------------------------------------------------------------------------------
            // Calculate price_per_shift
            var shiftvalue = $('#app_' + jobtitle + '_shiftrate').val();
            var price_per_shift = shiftvalue * inputValue;
            
            // Accumulate price_per_shift for each holiday
            if (time === 'day') {
                holidayTotals[holidayName].daypriceTotal += price_per_shift;
            } else if (time === 'night') {
                holidayTotals[holidayName].nightpriceTotal += price_per_shift;
            }

           // Update day and night price per shift (assuming these are HTML elements)
            $('#app_' + holidayName + '_daypricepershift').text(holidayTotals[holidayName].daypriceTotal);
            $('#app_' + holidayName + '_nightpricepershift').text(holidayTotals[holidayName].nightpriceTotal);

            // Calculate total shift
            var totalShift = holidayTotals[holidayName].daypriceTotal + holidayTotals[holidayName].nightpriceTotal;
            holidayTotals[holidayName].totalshift = totalShift;

//------------------------------------------------------------------------------------------------------------------------------------
            // Calculate cost_per_shift
            var costshiftvalue = $('#app_' + jobtitle + '_salaryrate').val();
            var costprice_per_shift = costshiftvalue * inputValue;
            
            // Accumulate cost_per_shift for each holiday
            if (time === 'day') {
                holidayTotals[holidayName].daycostTotal += costprice_per_shift;
            } else if (time === 'night') {
                holidayTotals[holidayName].nightcostTotal += costprice_per_shift;
            }

           // Update day and night cost per shift (assuming these are HTML elements)
            $('#app_' + holidayName + '_daycostshift').text(holidayTotals[holidayName].daycostTotal);
            $('#app_' + holidayName + '_nightcostshift').text(holidayTotals[holidayName].nightcostTotal);

            // Calculate total cost shift
            var costtotalShift = holidayTotals[holidayName].daycostTotal + holidayTotals[holidayName].nightcostTotal;
            holidayTotals[holidayName].totalcostshift = costtotalShift;
   

        });
        // console.log(holidayTotals);

        for (var holidayName in holidayTotals) {
            document.getElementById('app_'+holidayName + '_daytotal').textContent = holidayTotals[holidayName].dayTotal;
            document.getElementById('app_'+holidayName + '_nighttotal').textContent = holidayTotals[holidayName].nightTotal;
//----------------------------------------------------------------------------------------------------------------------------------------------------------
            document.getElementById('app_'+holidayName + '_daypricepershift').textContent = holidayTotals[holidayName].daypriceTotal.toFixed(2);
            document.getElementById('app_'+holidayName + '_nightpricepershift').textContent = holidayTotals[holidayName].nightpriceTotal.toFixed(2);

            document.getElementById('app_'+holidayName + '_priceperday').textContent = holidayTotals[holidayName].totalshift.toFixed(2);
//---------------------------------------------------------------------------------------------------------------------------------------------------------

            document.getElementById('app_'+holidayName + '_daycostshift').textContent = holidayTotals[holidayName].daycostTotal.toFixed(2);
            document.getElementById('app_'+holidayName + '_nightcostshift').textContent = holidayTotals[holidayName].nightcostTotal.toFixed(2);

            document.getElementById('app_'+holidayName + '_costperday').textContent = holidayTotals[holidayName].totalcostshift.toFixed(2);

//----------------------------------------------------------------------------------------------------------------------------------------------------------

        }
        app_calculatPrice();
    }

  

function app_calculatPrice(){
   // total sales calculation
    var holidays = parseInt($('#app_holidays').val());
    var specialholidays = parseInt($('#app_specialholidays').val());

    var totaldays=holidays+specialholidays;
    var monthlyprice=0;

    var holidaytotalprice = 0;
    var specialdaytotalprice = 0;
    var weekdaytotalprice = 0;
    var saturdaytotalprice = 0;
    var sundaytotalprice = 0;
   
    holidaytotalprice = parseFloat(document.getElementById('app_Holidays_priceperday').textContent);
    specialdaytotalprice = parseFloat(document.getElementById('app_Special Days_priceperday').textContent);
    weekdaytotalprice = parseFloat(document.getElementById('app_Normal Week Days_priceperday').textContent);
    saturdaytotalprice = parseFloat(document.getElementById('app_Saturdays_priceperday').textContent);
    sundaytotalprice = parseFloat(document.getElementById('app_Sundays_priceperday').textContent);

    // monthly sales calculaton
    var weekdaymonthlyprice=(weekdaytotalprice*(22-totaldays)).toFixed(2);
    var saturdaymonthlyprice=(saturdaytotalprice*(4)).toFixed(2);
    var sundaymonthlyprice=(sundaytotalprice*(4)).toFixed(2);
    var holidaymonthlyprice=(holidaytotalprice*(holidays)).toFixed(2);
    var specialholidaymonthlyprice=(specialdaytotalprice*(specialholidays)).toFixed(2);

    var totalmonthlysale=parseFloat(weekdaymonthlyprice)+parseFloat(saturdaymonthlyprice)+parseFloat(sundaymonthlyprice)+parseFloat(holidaymonthlyprice)+parseFloat(specialholidaymonthlyprice);
    totalmonthlysale.toFixed(2);
    var totalmonthlysale1 = totalmonthlysale.toFixed(2).replace(/\B(?=(\d{3})+(?!\d))/g, ",");
    $('#app_monthlyprice').text(totalmonthlysale1);

     // yearly sales calculaton
     var totalyearlysale=totalmonthlysale*12;
     var totalyearlysale1 = totalyearlysale.toFixed(2).replace(/\B(?=(\d{3})+(?!\d))/g, ",");
     $('#app_yearlyprice').text(totalyearlysale1);

      // range sales calculaton
      var fromdate = new Date($('#app_fromdate').val());
      var todate = new Date($('#app_todate').val());
      var monthsDifference = (todate.getFullYear() - fromdate.getFullYear()) * 12 + todate.getMonth() - fromdate.getMonth();
      $('#app_monthrange').text(monthsDifference);
      var timeDifference = todate - fromdate;
      var yearsDifference = timeDifference / (365 * 24 * 60 * 60 * 1000);
      var totalrangesale = yearsDifference * totalyearlysale;
      var totalrangesale1 = totalrangesale.toFixed(2).replace(/\B(?=(\d{3})+(?!\d))/g, ",");
      $('#app_periodprice').text(totalrangesale1);

    // sscl calculate
    var sscl = $('#app_sscl').val();
    var monthlyssl=(totalmonthlysale)*sscl/100;
    var yearlysscl=(totalyearlysale)*sscl/100;
    var rangesscl=(monthlyssl)*24;

    var monthlyssl1 = monthlyssl.toFixed(2).replace(/\B(?=(\d{3})+(?!\d))/g, ",");
    $('#app_monthlysscl').text(monthlyssl1);
    var yearlysscl1 = yearlysscl.toFixed(2).replace(/\B(?=(\d{3})+(?!\d))/g, ",");
    $('#app_yearlysscl').text(yearlysscl1);
    var rangesscl1 = rangesscl.toFixed(2).replace(/\B(?=(\d{3})+(?!\d))/g, ",");
    $('#app_periodsscl').text(rangesscl1);
    
    //vat calculation
    var vat = $('#app_vat').val();
    var monthlvat=(totalmonthlysale+monthlyssl)*vat/100;
    var yearlyvat=(totalyearlysale+yearlysscl)*vat/100;
    var rangevat=(monthlvat)*24;

    var monthlvat1 = monthlvat.toFixed(2).replace(/\B(?=(\d{3})+(?!\d))/g, ",");
    $('#app_monthlyvat').text(monthlvat1);
    var yearlyvat1 = yearlyvat.toFixed(2).replace(/\B(?=(\d{3})+(?!\d))/g, ",");
    $('#app_yearlyvat').text(yearlyvat1);
    var rangevat1 = rangevat.toFixed(2).replace(/\B(?=(\d{3})+(?!\d))/g, ",");
    $('#app_periodvat').text(rangevat1);

    //final price calculation
    var monthlyfinalprice=totalmonthlysale+monthlyssl+monthlvat;
    var yearlyfinalprice=totalyearlysale+yearlysscl+yearlyvat;
    var periodfinalprice=totalrangesale+rangesscl+rangevat;

    var monthlyfinalprice1 = monthlyfinalprice.toFixed(2).replace(/\B(?=(\d{3})+(?!\d))/g, ",");
    $('#app_monthlyfinalprice').text(monthlyfinalprice1);
    var yearlyfinalprice1 = yearlyfinalprice.toFixed(2).replace(/\B(?=(\d{3})+(?!\d))/g, ",");
    $('#app_yearlyfinalprice').text(yearlyfinalprice1);
    var periodfinalprice1 = periodfinalprice.toFixed(2).replace(/\B(?=(\d{3})+(?!\d))/g, ",");
    $('#app_periodfinalprice').text(periodfinalprice1);

      //-------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------


      // Gross Profit calculation
      var totalmonthlysale1 = totalmonthlysale.toFixed(2).replace(/\B(?=(\d{3})+(?!\d))/g, ",");
      $('#app_monthlysales').text(totalmonthlysale1);
      var totalyearlysale1 = totalyearlysale.toFixed(2).replace(/\B(?=(\d{3})+(?!\d))/g, ",");
      $('#app_yearlysales').text(totalyearlysale1);
      var totalrangesale1 = totalrangesale.toFixed(2).replace(/\B(?=(\d{3})+(?!\d))/g, ",");
      $('#app_periodsales').text(totalrangesale1);

      var holidaycostprice = 0;
      var specialdaycostprice = 0;
      var weekdaycostprice = 0;
      var saturdaycostprice = 0;
      var sundaycostprice = 0;
   
      holidaycostprice = parseFloat(document.getElementById('app_Holidays_costperday').textContent);
      specialdaycostprice = parseFloat(document.getElementById('app_Special Days_costperday').textContent);
      weekdaycostprice = parseFloat(document.getElementById('app_Normal Week Days_costperday').textContent);
      saturdaycostprice = parseFloat(document.getElementById('app_Saturdays_costperday').textContent);
      sundaycostprice = parseFloat(document.getElementById('app_Sundays_costperday').textContent);

      // monthly cost calculaton
      var weekdaymonthlycostprice=(weekdaycostprice*(22-totaldays)).toFixed(2);
      var saturdaymonthlcostyprice=(saturdaycostprice*(4)).toFixed(2);
      var sundaymonthlycostprice=(sundaycostprice*(4)).toFixed(2);
      var holidaymonthlycostprice=(holidaycostprice*(holidays)).toFixed(2);
      var specialholidaymonthlycostprice=(specialdaycostprice*(specialholidays)).toFixed(2);
      

      var totalmonthlycost=parseFloat(weekdaymonthlycostprice)+parseFloat(saturdaymonthlcostyprice)+parseFloat(sundaymonthlycostprice)+parseFloat(holidaymonthlycostprice)+parseFloat(specialholidaymonthlycostprice);
      totalmonthlycost.toFixed(2);
      var totalmonthlycost1 = totalmonthlycost.toFixed(2).replace(/\B(?=(\d{3})+(?!\d))/g, ",");
      $('#app_monthlycost').text(totalmonthlycost1);

      // yearly cost calculaton
     var totalyearlycost=totalmonthlycost*12;
     totalyearlycost.toFixed(2);
     var totalyearlycost1 = totalyearlycost.toFixed(2).replace(/\B(?=(\d{3})+(?!\d))/g, ",");
     $('#app_yearlycost').text(totalyearlycost1);

    //  range sales calculaton
    var costfromdate = new Date($('#app_fromdate').val());
      var costtodate = new Date($('#app_todate').val());
      // Calculate the difference in months
      var costmonthsDifference = (costtodate.getFullYear() - costfromdate.getFullYear()) * 12 + costtodate.getMonth() - costfromdate.getMonth();
      $('#app_grossmonthrange').text(costmonthsDifference);

    //   var costtimeDifference = costtodate - costfromdate;
    //   var costyearsDifference = costtimeDifference / (365 * 24 * 60 * 60 * 1000);
    //   console.log(costtimeDifference,costyearsDifference);
    //   var costtotalrangesale = costyearsDifference * totalyearlycost;
    //   $('#periodcost').text(costtotalrangesale.toFixed(2));

    var costtotalrange = totalmonthlycost * costmonthsDifference;
    costtotalrange.toFixed(2);
    var costtotalrange1 = costtotalrange.toFixed(2).replace(/\B(?=(\d{3})+(?!\d))/g, ",");
    $('#app_periodcost').text(costtotalrange1);


    //   gross profit
    var monthlygrossprofit=totalmonthlysale-totalmonthlycost;
    var yearlygrossprofit=totalyearlysale-totalyearlycost;
    var rangegrossprofit=totalrangesale-costtotalrange;

    var monthlygrossprofit1 = monthlygrossprofit.toFixed(2).replace(/\B(?=(\d{3})+(?!\d))/g, ",");
    $('#app_monthlygrossprofit').text(monthlygrossprofit1);
    var yearlygrossprofit1 = yearlygrossprofit.toFixed(2).replace(/\B(?=(\d{3})+(?!\d))/g, ",");
    $('#app_yearlygrossprofit').text(yearlygrossprofit1);
    var rangegrossprofit1 = rangegrossprofit.toFixed(2).replace(/\B(?=(\d{3})+(?!\d))/g, ",");
    $('#app_periodgrossprofit').text(rangegrossprofit1);
}
</script>

{{-- view model calculations --}}
<script>
    function view_calculateTotal() {
        var holidayTotals = {};

        var inputFields = document.querySelectorAll('.view_holiday-input');

        inputFields.forEach(function (inputField) {
            var jobtitle = inputField.getAttribute('view_jobtitle_id');
            var holidayName = inputField.getAttribute('view_data-holiday');
            var time = inputField.getAttribute('view_data-time');
            var inputValue = parseFloat(inputField.value) || 0;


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
                };
            }

            if (time === 'day') {
                holidayTotals[holidayName].dayTotal += inputValue;
            } else if (time === 'night') {
                holidayTotals[holidayName].nightTotal += inputValue;
            }

//------------------------------------------------------------------------------------------------------------------------------------
            // Calculate price_per_shift
            var shiftvalue = $('#view_' + jobtitle + '_shiftrate').val();
            var price_per_shift = shiftvalue * inputValue;
            
            // Accumulate price_per_shift for each holiday
            if (time === 'day') {
                holidayTotals[holidayName].daypriceTotal += price_per_shift;
            } else if (time === 'night') {
                holidayTotals[holidayName].nightpriceTotal += price_per_shift;
            }

           // Update day and night price per shift (assuming these are HTML elements)
            $('#view_' + holidayName + '_daypricepershift').text(holidayTotals[holidayName].daypriceTotal);
            $('#view_' + holidayName + '_nightpricepershift').text(holidayTotals[holidayName].nightpriceTotal);

            // Calculate total shift
            var totalShift = holidayTotals[holidayName].daypriceTotal + holidayTotals[holidayName].nightpriceTotal;
            holidayTotals[holidayName].totalshift = totalShift;

//------------------------------------------------------------------------------------------------------------------------------------
            // Calculate cost_per_shift
            var costshiftvalue = $('#view_' + jobtitle + '_salaryrate').val();
            var costprice_per_shift = costshiftvalue * inputValue;
            
            // Accumulate cost_per_shift for each holiday
            if (time === 'day') {
                holidayTotals[holidayName].daycostTotal += costprice_per_shift;
            } else if (time === 'night') {
                holidayTotals[holidayName].nightcostTotal += costprice_per_shift;
            }

           // Update day and night cost per shift (assuming these are HTML elements)
            $('#view_' + holidayName + '_daycostshift').text(holidayTotals[holidayName].daycostTotal);
            $('#view_' + holidayName + '_nightcostshift').text(holidayTotals[holidayName].nightcostTotal);

            // Calculate total cost shift
            var costtotalShift = holidayTotals[holidayName].daycostTotal + holidayTotals[holidayName].nightcostTotal;
            holidayTotals[holidayName].totalcostshift = costtotalShift;
   

        });
        // console.log(holidayTotals);

        for (var holidayName in holidayTotals) {
            document.getElementById('view_'+holidayName + '_daytotal').textContent = holidayTotals[holidayName].dayTotal;
            document.getElementById('view_'+holidayName + '_nighttotal').textContent = holidayTotals[holidayName].nightTotal;
//----------------------------------------------------------------------------------------------------------------------------------------------------------
            document.getElementById('view_'+holidayName + '_daypricepershift').textContent = holidayTotals[holidayName].daypriceTotal.toFixed(2);
            document.getElementById('view_'+holidayName + '_nightpricepershift').textContent = holidayTotals[holidayName].nightpriceTotal.toFixed(2);

            document.getElementById('view_'+holidayName + '_priceperday').textContent = holidayTotals[holidayName].totalshift.toFixed(2);
//---------------------------------------------------------------------------------------------------------------------------------------------------------

            document.getElementById('view_'+holidayName + '_daycostshift').textContent = holidayTotals[holidayName].daycostTotal.toFixed(2);
            document.getElementById('view_'+holidayName + '_nightcostshift').textContent = holidayTotals[holidayName].nightcostTotal.toFixed(2);

            document.getElementById('view_'+holidayName + '_costperday').textContent = holidayTotals[holidayName].totalcostshift.toFixed(2);

//----------------------------------------------------------------------------------------------------------------------------------------------------------

        }
        view_calculatPrice();
    }

  

function view_calculatPrice(){
   // total sales calculation
    var holidays = parseInt($('#view_holidays').val());
    var specialholidays = parseInt($('#view_specialholidays').val());

    var totaldays=holidays+specialholidays;
    var monthlyprice=0;

    var holidaytotalprice = 0;
    var specialdaytotalprice = 0;
    var weekdaytotalprice = 0;
    var saturdaytotalprice = 0;
    var sundaytotalprice = 0;
   
    holidaytotalprice = parseFloat(document.getElementById('view_Holidays_priceperday').textContent);
    specialdaytotalprice = parseFloat(document.getElementById('view_Special Days_priceperday').textContent);
    weekdaytotalprice = parseFloat(document.getElementById('view_Normal Week Days_priceperday').textContent);
    saturdaytotalprice = parseFloat(document.getElementById('view_Saturdays_priceperday').textContent);
    sundaytotalprice = parseFloat(document.getElementById('view_Sundays_priceperday').textContent);

    // monthly sales calculaton
    var weekdaymonthlyprice=(weekdaytotalprice*(22-totaldays)).toFixed(2);
    var saturdaymonthlyprice=(saturdaytotalprice*(4)).toFixed(2);
    var sundaymonthlyprice=(sundaytotalprice*(4)).toFixed(2);
    var holidaymonthlyprice=(holidaytotalprice*(holidays)).toFixed(2);
    var specialholidaymonthlyprice=(specialdaytotalprice*(specialholidays)).toFixed(2);

    var totalmonthlysale=parseFloat(weekdaymonthlyprice)+parseFloat(saturdaymonthlyprice)+parseFloat(sundaymonthlyprice)+parseFloat(holidaymonthlyprice)+parseFloat(specialholidaymonthlyprice);
    totalmonthlysale.toFixed(2);
    var totalmonthlysale1 = totalmonthlysale.toFixed(2).replace(/\B(?=(\d{3})+(?!\d))/g, ",");
    $('#view_monthlyprice').text(totalmonthlysale1);

     // yearly sales calculaton
     var totalyearlysale=totalmonthlysale*12;
     var totalyearlysale1 = totalyearlysale.toFixed(2).replace(/\B(?=(\d{3})+(?!\d))/g, ",");
     $('#view_yearlyprice').text(totalyearlysale1);

      // range sales calculaton
      var fromdate = new Date($('#view_fromdate').val());
      var todate = new Date($('#view_todate').val());
      var monthsDifference = (todate.getFullYear() - fromdate.getFullYear()) * 12 + todate.getMonth() - fromdate.getMonth();
      $('#view_monthrange').text(monthsDifference);
      var timeDifference = todate - fromdate;
      var yearsDifference = timeDifference / (365 * 24 * 60 * 60 * 1000);
      var totalrangesale = yearsDifference * totalyearlysale;
      var totalrangesale1 = totalrangesale.toFixed(2).replace(/\B(?=(\d{3})+(?!\d))/g, ",");
      $('#view_periodprice').text(totalrangesale1);

    // sscl calculate
    var sscl = $('#view_sscl').val();
    var monthlyssl=(totalmonthlysale)*sscl/100;
    var yearlysscl=(totalyearlysale)*sscl/100;
    var rangesscl=(monthlyssl)*24;

    var monthlyssl1 = monthlyssl.toFixed(2).replace(/\B(?=(\d{3})+(?!\d))/g, ",");
    $('#view_monthlysscl').text(monthlyssl1);
    var yearlysscl1 = yearlysscl.toFixed(2).replace(/\B(?=(\d{3})+(?!\d))/g, ",");
    $('#view_yearlysscl').text(yearlysscl1);
    var rangesscl1 = rangesscl.toFixed(2).replace(/\B(?=(\d{3})+(?!\d))/g, ",");
    $('#view_periodsscl').text(rangesscl1);
    
    //vat calculation
    var vat = $('#view_vat').val();
    var monthlvat=(totalmonthlysale+monthlyssl)*vat/100;
    var yearlyvat=(totalyearlysale+yearlysscl)*vat/100;
    var rangevat=(monthlvat)*24;

    var monthlvat1 = monthlvat.toFixed(2).replace(/\B(?=(\d{3})+(?!\d))/g, ",");
    $('#view_monthlyvat').text(monthlvat1);
    var yearlyvat1 = yearlyvat.toFixed(2).replace(/\B(?=(\d{3})+(?!\d))/g, ",");
    $('#view_yearlyvat').text(yearlyvat1);
    var rangevat1 = rangevat.toFixed(2).replace(/\B(?=(\d{3})+(?!\d))/g, ",");
    $('#view_periodvat').text(rangevat1);

    //final price calculation
    var monthlyfinalprice=totalmonthlysale+monthlyssl+monthlvat;
    var yearlyfinalprice=totalyearlysale+yearlysscl+yearlyvat;
    var periodfinalprice=totalrangesale+rangesscl+rangevat;

    var monthlyfinalprice1 = monthlyfinalprice.toFixed(2).replace(/\B(?=(\d{3})+(?!\d))/g, ",");
    $('#view_monthlyfinalprice').text(monthlyfinalprice1);
    var yearlyfinalprice1 = yearlyfinalprice.toFixed(2).replace(/\B(?=(\d{3})+(?!\d))/g, ",");
    $('#view_yearlyfinalprice').text(yearlyfinalprice1);
    var periodfinalprice1 = periodfinalprice.toFixed(2).replace(/\B(?=(\d{3})+(?!\d))/g, ",");
    $('#view_periodfinalprice').text(periodfinalprice1);

      //-------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------


      // Gross Profit calculation
      var totalmonthlysale1 = totalmonthlysale.toFixed(2).replace(/\B(?=(\d{3})+(?!\d))/g, ",");
      $('#view_monthlysales').text(totalmonthlysale1);
      var totalyearlysale1 = totalyearlysale.toFixed(2).replace(/\B(?=(\d{3})+(?!\d))/g, ",");
      $('#view_yearlysales').text(totalyearlysale1);
      var totalrangesale1 = totalrangesale.toFixed(2).replace(/\B(?=(\d{3})+(?!\d))/g, ",");
      $('#view_periodsales').text(totalrangesale1);

      var holidaycostprice = 0;
      var specialdaycostprice = 0;
      var weekdaycostprice = 0;
      var saturdaycostprice = 0;
      var sundaycostprice = 0;
   
      holidaycostprice = parseFloat(document.getElementById('view_Holidays_costperday').textContent);
      specialdaycostprice = parseFloat(document.getElementById('view_Special Days_costperday').textContent);
      weekdaycostprice = parseFloat(document.getElementById('view_Normal Week Days_costperday').textContent);
      saturdaycostprice = parseFloat(document.getElementById('view_Saturdays_costperday').textContent);
      sundaycostprice = parseFloat(document.getElementById('view_Sundays_costperday').textContent);

      // monthly cost calculaton
      var weekdaymonthlycostprice=(weekdaycostprice*(22-totaldays)).toFixed(2);
      var saturdaymonthlcostyprice=(saturdaycostprice*(4)).toFixed(2);
      var sundaymonthlycostprice=(sundaycostprice*(4)).toFixed(2);
      var holidaymonthlycostprice=(holidaycostprice*(holidays)).toFixed(2);
      var specialholidaymonthlycostprice=(specialdaycostprice*(specialholidays)).toFixed(2);

      var totalmonthlycost=parseFloat(weekdaymonthlycostprice)+parseFloat(saturdaymonthlcostyprice)+parseFloat(sundaymonthlycostprice)+parseFloat(holidaymonthlycostprice)+parseFloat(specialholidaymonthlycostprice);
      totalmonthlycost.toFixed(2);
      var totalmonthlycost1 = totalmonthlycost.toFixed(2).replace(/\B(?=(\d{3})+(?!\d))/g, ",");
      $('#view_monthlycost').text(totalmonthlycost1);

      // yearly cost calculaton
     var totalyearlycost=totalmonthlycost*12;
     totalyearlycost.toFixed(2);
     var totalyearlycost1 = totalyearlycost.toFixed(2).replace(/\B(?=(\d{3})+(?!\d))/g, ",");
     $('#view_yearlycost').text(totalyearlycost1);

     //  range sales calculaton
     var costfromdate = new Date($('#view_fromdate').val());
      var costtodate = new Date($('#view_todate').val());
      // Calculate the difference in months
      var costmonthsDifference = (costtodate.getFullYear() - costfromdate.getFullYear()) * 12 + costtodate.getMonth() - costfromdate.getMonth();
      $('#view_grossmonthrange').text(costmonthsDifference);

    //   var costtimeDifference = costtodate - costfromdate;
    //   var costyearsDifference = costtimeDifference / (365 * 24 * 60 * 60 * 1000);
    //   console.log(costtimeDifference,costyearsDifference);
    //   var costtotalrangesale = costyearsDifference * totalyearlycost;
    //   $('#periodcost').text(costtotalrangesale.toFixed(2));

    var costtotalrange = totalmonthlycost * costmonthsDifference;
    costtotalrange.toFixed(2);
    var costtotalrange1 = costtotalrange.toFixed(2).replace(/\B(?=(\d{3})+(?!\d))/g, ",");
    $('#view_periodcost').text(costtotalrange1);


    //   gross profit
    var monthlygrossprofit=totalmonthlysale-totalmonthlycost;
    var yearlygrossprofit=totalyearlysale-totalyearlycost;
    var rangegrossprofit=totalrangesale-costtotalrange;

    var monthlygrossprofit1 = monthlygrossprofit.toFixed(2).replace(/\B(?=(\d{3})+(?!\d))/g, ",");
    $('#view_monthlygrossprofit').text(monthlygrossprofit1);
    var yearlygrossprofit1 = yearlygrossprofit.toFixed(2).replace(/\B(?=(\d{3})+(?!\d))/g, ",");
    $('#view_yearlygrossprofit').text(yearlygrossprofit1);
    var rangegrossprofit1 = rangegrossprofit.toFixed(2).replace(/\B(?=(\d{3})+(?!\d))/g, ",");
    $('#view_periodgrossprofit').text(rangegrossprofit1);
}
</script>




<script src="https://cdnjs.cloudflare.com/ajax/libs/html2canvas/0.5.0-beta4/html2canvas.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/html2pdf.js/0.10.1/html2pdf.bundle.min.js"></script>
<script>
    function printModal() {
        var date=$('#view_date').val()

   // Options for html2pdf
  var pdfOptions = {
    filename: 'New Business Proposal('+date+').pdf',
    image:  { type: 'jpeg', quality: 0.98 },
    html2canvas: { scale: 2 },
    jsPDF: { unit: 'mm', format: 'a4', orientation: 'landscape' }
  };

  // Use html2pdf to convert the modal content to PDF
  html2pdf().from(document.getElementById('modalContent')).set(pdfOptions).save();
    }

</script>



@endsection