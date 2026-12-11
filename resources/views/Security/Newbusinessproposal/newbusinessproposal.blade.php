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
                    <span>New Business</span>
                </h1>
            </div>
        </div>
    </div>

    <div class="container-fluid mt-2 p-0 p-2">
        <div class="card">
            <div class="card-body p-0 p-2">
                <div class="row">
                    <div class="col-12">
                        <button type="button" class="btn btn-primary btn-sm fa-pull-right" name="create_record" id="create_record"><i class="fas fa-plus mr-2"></i>Add New Business Proposal</button>
                    </div>
                    <div class="col-12">
                        <hr class="border-dark">
                    </div>
                    <div class="col-12">
                        <div class="center-block fix-width scroll-inner">
                            <table class="table table-striped table-bordered table-sm small nowrap" style="width: 100%" id="dataTable">
                                <thead>
                                    <tr>
                                        <th>ID</th>
                                        <th>EMPLOYEE</th>
                                        <th>DATE</th>
                                        <th>DOCUMENT NO</th>
                                        <th>CLIENT NAME</th>
                                        <th>APPROVEL STAGE</th>
                                        <th class="text-right">ACTION</th>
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

    {{-- ===================== ADD FORM ===================== --}}
    <div class="modal fade" id="formModal" data-backdrop="static" data-keyboard="false" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-xl">
            <div class="modal-content">
                <div class="modal-header p-2">
                    <h5 class="modal-title">Add New Business Proposal</h5>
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
                                    <div class="col-3">
                                        <label class="small font-weight-bold text-dark">Employee*</label><br>
                                        <select name="employee" id="employee" class="form-control form-control-sm" required>
                                            <option value="">Select Employee</option>
                                        </select>
                                    </div>
                                    <div class="col-3">
                                        <label class="small font-weight-bold text-dark">Date*</label>
                                        <input type="date" id="date" name="date" class="form-control form-control-sm" required>
                                    </div>
                                    <div class="col-6">
                                        <label class="small font-weight-bold text-dark">Document No*</label>
                                        <input type="text" id="documentno" name="documentno" class="form-control form-control-sm" required readonly>
                                    </div>
                                </div>
                                <div class="form-row mb-1">
                                    <div class="col-3">
                                        <label class="small font-weight-bold text-dark">Client Name*</label><br>
                                        <input type="text" id="clientname" name="clientname" class="form-control form-control-sm" required>
                                    </div>
                                    <div class="col-9">
                                        <label class="small font-weight-bold text-dark">Client Address*</label>
                                        <textarea id="address" name="address" class="form-control form-control-sm" style="height: 30px" required></textarea>
                                    </div>
                                </div>
                                <div class="form-row mb-1">
                                    <div class="col-3">
                                        <label class="small font-weight-bold text-dark">From*</label>
                                        <input type="date" id="fromdate" name="fromdate" class="form-control form-control-sm" required>
                                    </div>
                                    <div class="col-3">
                                        <label class="small font-weight-bold text-dark">To*</label>
                                        <input type="date" id="todate" name="todate" class="form-control form-control-sm" required>
                                    </div>
                                    <div class="col-2"></div>
                                    <div class="col-2">
                                        <label class="small font-weight-bold text-dark">Holidays*</label>
                                        <input type="number" id="holidays" name="holidays" class="form-control form-control-sm" required value="0">
                                    </div>
                                    <div class="col-2">
                                        <label class="small font-weight-bold text-dark">Special Holidays*</label>
                                        <input type="number" id="specialholidays" name="specialholidays" class="form-control form-control-sm" required value="0">
                                    </div>
                                </div>
                                <hr>

                                {{-- rate table --}}
                                <div class="center-block fix-width scroll-inner">
                                    <table class="table table-striped table-bordered table-sm small nowrap" id="tableorder">
                                        <thead>
                                            <tr>
                                                <th></th>
                                                <th>Shift Rate</th>
                                                <th>Salary Rate</th>
                                                @foreach($holidays as $holiday)
                                                <th colspan="2" class="text-center">{{ $holiday->name }}</th>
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
                                                <th>{{ $title->title }}</th>
                                                <td class="text-center">
                                                    <input type="number" class="text-center rate-input"
                                                        jobtitle_id="{{ $title->id }}"
                                                        style="width: 70px;border: none; background-color: transparent"
                                                        id="{{ $title->id }}_shiftrate" name="{{ $title->id }}_shiftrate" value="">
                                                </td>
                                                <td>
                                                    <input type="number" class="text-center rate-input salaryrate-input"
                                                        jobtitle_id="{{ $title->id }}"
                                                        style="width: 70px;border: none; background-color: transparent"
                                                        id="{{ $title->id }}_salaryrate" name="{{ $title->id }}_salaryrate" value="">
                                                </td>
                                                @foreach($holidays as $holiday)
                                                <td class="text-center">
                                                    <input type="number" class="text-center holiday-input"
                                                        jobtitle_id="{{ $title->id }}" shift_id="2"
                                                        holiday_id="{{ $holiday->id }}" data-holiday="{{ $holiday->name }}" data-time="day"
                                                        style="width: 55px;border: none; background-color: transparent"
                                                        id="{{ $title->title }}{{ $holiday->name }}_day"
                                                        name="{{ $title->title }}{{ $holiday->name }}_day" value="">
                                                </td>
                                                <td class="text-center">
                                                    <input type="number" class="text-center holiday-input"
                                                        jobtitle_id="{{ $title->id }}" shift_id="3"
                                                        holiday_id="{{ $holiday->id }}" data-holiday="{{ $holiday->name }}" data-time="night"
                                                        style="width: 55px;border: none; background-color: transparent"
                                                        id="{{ $title->title }}{{ $holiday->name }}_night"
                                                        name="{{ $title->title }}{{ $holiday->name }}_night" value="">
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
                                                <th style="border-bottom: 1px solid rgb(5, 5, 5);" id="{{ $holiday->name }}_daytotal" class="text-center">0</th>
                                                <th style="border-bottom: 1px solid rgb(5, 5, 5);" id="{{ $holiday->name }}_nighttotal" class="text-center">0</th>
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
                                                <th id="{{ $holiday->name }}_daypricepershift" class="text-center">0</th>
                                                <th id="{{ $holiday->name }}_nightpricepershift" class="text-center">0</th>
                                                @endforeach
                                            </tr>
                                            <tr style="font-weight: bold;background-color: darkseagreen;color: black;">
                                                <td class="text-right">Price Per Day:</td>
                                                <td></td>
                                                <td></td>
                                                @foreach($holidays as $holiday)
                                                <th></th>
                                                <th id="{{ $holiday->name }}_priceperday" class="text-center">0</th>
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
                                                <th id="{{ $holiday->name }}_daycostshift" class="text-center">0</th>
                                                <th id="{{ $holiday->name }}_nightcostshift" class="text-center">0</th>
                                                @endforeach
                                            </tr>
                                            <tr style="font-weight: bold;background-color: darkseagreen;color: black;">
                                                <td class="text-right">Cost Per Day:</td>
                                                <td></td>
                                                <td></td>
                                                @foreach($holidays as $holiday)
                                                <th></th>
                                                <th id="{{ $holiday->name }}_costperday" class="text-center">0</th>
                                                @endforeach
                                            </tr>
                                        </tfoot>
                                    </table>
                                    <div class="form-group mt-3">
                                        <button type="button" onclick="calculatPrice()" id="calculatebtn" class="btn btn-secondary btn-sm fa-pull-right px-4">Calculate</button>
                                    </div>
                                </div>
                                <hr>

                                {{-- summaries --}}
                                <div class="form-row mb-1">
                                    <div class="col-6">
                                        <label class="small font-weight-bold text-dark"><b>Summary / Total Price*</b></label>
                                        <div class="center-block fix-width scroll-inner">
                                            <table class="table table-striped table-bordered table-sm small nowrap" style="width: 100%;color: black;background-color: lightskyblue;">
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
                                                        <td>SSCL (<input type="text" id="sscl" name="sscl" value="0" style="width: 27px;border: none; background-color: transparent" onkeyup="calculatPrice();">%)</td>
                                                        <td class="text-right" id="monthlysscl"></td>
                                                        <td class="text-right" id="yearlysscl"></td>
                                                        <td class="text-right" id="periodsscl"></td>
                                                    </tr>
                                                    <tr>
                                                        <td>VAT (<input type="text" id="vat" name="vat" value="0" style="width: 27px;border: none; background-color: transparent" onkeyup="calculatPrice();">%)</td>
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
                                            </table>
                                        </div>
                                    </div>
                                    <div class="col-6">
                                        <label class="small font-weight-bold text-dark"><b>Summary / Gross Profit*</b></label>
                                        <div class="center-block fix-width scroll-inner">
                                            <table class="table table-striped table-bordered table-sm small nowrap" style="width: 100%;color: black;background-color: lightskyblue;">
                                                <tbody>
                                                    <tr>
                                                        <td></td>
                                                        <td class="text-center">Monthly</td>
                                                        <td class="text-center">Yearly</td>
                                                        <td class="text-center">Period(<span id="grossmonthrange"></span>Month)</td>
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
                                            </table>
                                        </div>
                                    </div>
                                </div>

                                <div class="form-group mt-3">
                                    <button type="button" id="btncreateorder" class="btn btn-primary btn-sm fa-pull-right px-4"><i class="fas fa-plus"></i>&nbsp;Add</button>
                                </div>
                                {{-- hidden submit button: only used to show the browser's "required" messages --}}
                                <input name="submitBtn" type="submit" value="Save" id="submitBtn" class="d-none">
                                <input type="hidden" name="hidden_id" id="hidden_id" />
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- ===================== EDIT FORM (ids end with 2) ===================== --}}
    <div class="modal fade" id="formModal2" data-backdrop="static" data-keyboard="false" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-xl">
            <div class="modal-content">
                <div class="modal-header p-2">
                    <h5 class="modal-title2">Edit New Business Proposal</h5>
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
                                        <input type="date" id="date2" name="date2" class="form-control form-control-sm" required>
                                    </div>
                                    <div class="col-6">
                                        <label class="small font-weight-bold text-dark">Document No*</label>
                                        <input type="text" id="documentno2" name="documentno2" class="form-control form-control-sm" required readonly>
                                    </div>
                                </div>
                                <div class="form-row mb-1">
                                    <div class="col-3">
                                        <label class="small font-weight-bold text-dark">Client Name*</label><br>
                                        <input type="text" id="clientname2" name="clientname2" class="form-control form-control-sm" required>
                                    </div>
                                    <div class="col-9">
                                        <label class="small font-weight-bold text-dark">Client Address*</label>
                                        <textarea id="address2" name="address2" class="form-control form-control-sm" style="height: 30px" required></textarea>
                                    </div>
                                </div>
                                <div class="form-row mb-1">
                                    <div class="col-3">
                                        <label class="small font-weight-bold text-dark">From*</label>
                                        <input type="date" id="fromdate2" name="fromdate2" class="form-control form-control-sm" required>
                                    </div>
                                    <div class="col-3">
                                        <label class="small font-weight-bold text-dark">To*</label>
                                        <input type="date" id="todate2" name="todate2" class="form-control form-control-sm" required>
                                    </div>
                                    <div class="col-2"></div>
                                    <div class="col-2">
                                        <label class="small font-weight-bold text-dark">Holidays*</label>
                                        <input type="number" id="holidays2" name="holidays2" class="form-control form-control-sm" required value="0">
                                    </div>
                                    <div class="col-2">
                                        <label class="small font-weight-bold text-dark">Special Holidays*</label>
                                        <input type="number" id="specialholidays2" name="specialholidays2" class="form-control form-control-sm" required value="0">
                                    </div>
                                </div>
                                <hr>

                                <div class="center-block fix-width scroll-inner">
                                    <table class="table table-striped table-bordered table-sm small nowrap" id="tableorder2">
                                        <thead>
                                            <tr>
                                                <th></th>
                                                <th>Shift Rate</th>
                                                <th>Salary Rate</th>
                                                @foreach($holidays as $holiday)
                                                <th colspan="2" class="text-center">{{ $holiday->name }}</th>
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
                                        {{-- rows are loaded from the server when the edit button is clicked --}}
                                        <tbody id="requestdetaillist2">
                                        </tbody>
                                        <tfoot>
                                            <tr style="font-weight: bold;">
                                                <td class="text-right">Total Shift:</td>
                                                <td></td>
                                                <td></td>
                                                @foreach($holidays as $holiday)
                                                <th style="border-bottom: 1px solid rgb(5, 5, 5);" id="{{ $holiday->name }}_daytotal2" class="text-center">0</th>
                                                <th style="border-bottom: 1px solid rgb(5, 5, 5);" id="{{ $holiday->name }}_nighttotal2" class="text-center">0</th>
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
                                                <th id="{{ $holiday->name }}_daypricepershift2" class="text-center">0</th>
                                                <th id="{{ $holiday->name }}_nightpricepershift2" class="text-center">0</th>
                                                @endforeach
                                            </tr>
                                            <tr style="font-weight: bold;background-color: darkseagreen;color: black;">
                                                <td class="text-right">Price Per Day:</td>
                                                <td></td>
                                                <td></td>
                                                @foreach($holidays as $holiday)
                                                <th></th>
                                                <th id="{{ $holiday->name }}_priceperday2" class="text-center">0</th>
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
                                                <th id="{{ $holiday->name }}_daycostshift2" class="text-center">0</th>
                                                <th id="{{ $holiday->name }}_nightcostshift2" class="text-center">0</th>
                                                @endforeach
                                            </tr>
                                            <tr style="font-weight: bold;background-color: darkseagreen;color: black;">
                                                <td class="text-right">Cost Per Day:</td>
                                                <td></td>
                                                <td></td>
                                                @foreach($holidays as $holiday)
                                                <th></th>
                                                <th id="{{ $holiday->name }}_costperday2" class="text-center">0</th>
                                                @endforeach
                                            </tr>
                                        </tfoot>
                                    </table>
                                    <div class="form-group mt-3">
                                        <button type="button" onclick="calculatPrice2()" id="calculatebtn2" class="btn btn-secondary btn-sm fa-pull-right px-4">Calculate</button>
                                    </div>
                                </div>
                                <hr>

                                <div class="form-row mb-1">
                                    <div class="col-6">
                                        <label class="small font-weight-bold text-dark"><b>Summary / Total Price*</b></label>
                                        <div class="center-block fix-width scroll-inner">
                                            <table class="table table-striped table-bordered table-sm small nowrap" style="width: 100%;color: black;background-color: lightskyblue;">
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
                                                        <td>SSCL (<input type="text" id="sscl2" name="sscl2" value="0" style="width: 27px;border: none; background-color: transparent" onkeyup="calculatPrice2();">%)</td>
                                                        <td class="text-right" id="monthlysscl2"></td>
                                                        <td class="text-right" id="yearlysscl2"></td>
                                                        <td class="text-right" id="periodsscl2"></td>
                                                    </tr>
                                                    <tr>
                                                        <td>VAT (<input type="text" id="vat2" name="vat2" value="0" style="width: 27px;border: none; background-color: transparent" onkeyup="calculatPrice2();">%)</td>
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
                                            </table>
                                        </div>
                                    </div>
                                    <div class="col-6">
                                        <label class="small font-weight-bold text-dark"><b>Summary / Gross Profit*</b></label>
                                        <div class="center-block fix-width scroll-inner">
                                            <table class="table table-striped table-bordered table-sm small nowrap" style="width: 100%;color: black;background-color: lightskyblue;">
                                                <tbody>
                                                    <tr>
                                                        <td></td>
                                                        <td class="text-center">Monthly</td>
                                                        <td class="text-center">Yearly</td>
                                                        <td class="text-center">Period(<span id="grossmonthrange2"></span>Month)</td>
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
                                            </table>
                                        </div>
                                    </div>
                                </div>

                                <div class="form-group mt-3">
                                    <button type="button" id="btncreateorder2" class="btn btn-primary btn-sm fa-pull-right px-4"><i class="fas fa-pencil-alt"></i>&nbsp;Update</button>
                                </div>
                                <input name="submitBtn2" type="submit" value="Save" id="submitBtn2" class="d-none">
                                <input type="hidden" name="hidden_id2" id="hidden_id2" />
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- ===================== APPROVE FORM (ids start with app_) ===================== --}}
    <div class="modal fade" id="approveconfirmModal" data-backdrop="static" data-keyboard="false" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-xl">
            <div class="modal-content">
                <div class="modal-header p-2">
                    <h5 class="app_modal-title">Approvel New Business Proposal</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body">
                    <div class="row">
                        <div class="col">
                            <form method="post" id="app_formTitle" class="form-horizontal">
                                {{ csrf_field() }}
                                <div class="form-row mb-1">
                                    <div class="col-3">
                                        <label class="small font-weight-bold text-dark">Employee*</label><br>
                                        <select name="app_employee" id="app_employee" class="form-control form-control-sm" disabled>
                                            <option value="">Select Employee</option>
                                        </select>
                                    </div>
                                    <div class="col-3">
                                        <label class="small font-weight-bold text-dark">Date*</label>
                                        <input type="date" id="app_date" name="app_date" class="form-control form-control-sm" readonly>
                                    </div>
                                    <div class="col-6">
                                        <label class="small font-weight-bold text-dark">Document No*</label>
                                        <input type="text" id="app_documentno" name="app_documentno" class="form-control form-control-sm" readonly>
                                    </div>
                                </div>
                                <div class="form-row mb-1">
                                    <div class="col-3">
                                        <label class="small font-weight-bold text-dark">Client Name*</label><br>
                                        <input type="text" id="app_clientname" name="app_clientname" class="form-control form-control-sm" readonly>
                                    </div>
                                    <div class="col-9">
                                        <label class="small font-weight-bold text-dark">Client Address*</label>
                                        <textarea id="app_address" name="app_address" class="form-control form-control-sm" style="height: 30px" readonly></textarea>
                                    </div>
                                </div>
                                <div class="form-row mb-1">
                                    <div class="col-3">
                                        <label class="small font-weight-bold text-dark">From*</label>
                                        <input type="date" id="app_fromdate" name="app_fromdate" class="form-control form-control-sm" readonly>
                                    </div>
                                    <div class="col-3">
                                        <label class="small font-weight-bold text-dark">To*</label>
                                        <input type="date" id="app_todate" name="app_todate" class="form-control form-control-sm" readonly>
                                    </div>
                                    <div class="col-2"></div>
                                    <div class="col-2">
                                        <label class="small font-weight-bold text-dark">Holidays*</label>
                                        <input type="number" id="app_holidays" name="app_holidays" class="form-control form-control-sm" value="0" readonly>
                                    </div>
                                    <div class="col-2">
                                        <label class="small font-weight-bold text-dark">Special Holidays*</label>
                                        <input type="number" id="app_specialholidays" name="app_specialholidays" class="form-control form-control-sm" value="0" readonly>
                                    </div>
                                </div>
                                <hr>

                                <div class="center-block fix-width scroll-inner">
                                    <table class="table table-striped table-bordered table-sm small nowrap" id="app_tableorder">
                                        <thead>
                                            <tr>
                                                <th></th>
                                                <th>Shift Rate</th>
                                                <th>Salary Rate</th>
                                                @foreach($holidays as $holiday)
                                                <th colspan="2" class="text-center">{{ $holiday->name }}</th>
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
                                                <th style="border-bottom: 1px solid rgb(5, 5, 5);" id="app_{{ $holiday->name }}_daytotal" class="text-center">0</th>
                                                <th style="border-bottom: 1px solid rgb(5, 5, 5);" id="app_{{ $holiday->name }}_nighttotal" class="text-center">0</th>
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
                                                <th id="app_{{ $holiday->name }}_daypricepershift" class="text-center">0</th>
                                                <th id="app_{{ $holiday->name }}_nightpricepershift" class="text-center">0</th>
                                                @endforeach
                                            </tr>
                                            <tr style="font-weight: bold;background-color: darkseagreen;color: black;">
                                                <td class="text-right">Price Per Day:</td>
                                                <td></td>
                                                <td></td>
                                                @foreach($holidays as $holiday)
                                                <th></th>
                                                <th id="app_{{ $holiday->name }}_priceperday" class="text-center">0</th>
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
                                                <th id="app_{{ $holiday->name }}_daycostshift" class="text-center">0</th>
                                                <th id="app_{{ $holiday->name }}_nightcostshift" class="text-center">0</th>
                                                @endforeach
                                            </tr>
                                            <tr style="font-weight: bold;background-color: darkseagreen;color: black;">
                                                <td class="text-right">Cost Per Day:</td>
                                                <td></td>
                                                <td></td>
                                                @foreach($holidays as $holiday)
                                                <th></th>
                                                <th id="app_{{ $holiday->name }}_costperday" class="text-center">0</th>
                                                @endforeach
                                            </tr>
                                        </tfoot>
                                    </table>
                                </div>
                                <hr>

                                <div class="form-row mb-1">
                                    <div class="col-6">
                                        <label class="small font-weight-bold text-dark"><b>Summary / Total Price*</b></label>
                                        <div class="center-block fix-width scroll-inner">
                                            <table class="table table-striped table-bordered table-sm small nowrap" style="width: 100%;color: black;background-color: lightskyblue;">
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
                                                        <td>SSCL (<input type="text" id="app_sscl" name="app_sscl" readonly value="0" style="width: 27px;border: none; background-color: transparent">%)</td>
                                                        <td class="text-right" id="app_monthlysscl"></td>
                                                        <td class="text-right" id="app_yearlysscl"></td>
                                                        <td class="text-right" id="app_periodsscl"></td>
                                                    </tr>
                                                    <tr>
                                                        <td>VAT (<input type="text" id="app_vat" name="app_vat" readonly value="0" style="width: 27px;border: none; background-color: transparent">%)</td>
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
                                            </table>
                                        </div>
                                    </div>
                                    <div class="col-6">
                                        <label class="small font-weight-bold text-dark"><b>Summary / Gross Profit*</b></label>
                                        <div class="center-block fix-width scroll-inner">
                                            <table class="table table-striped table-bordered table-sm small nowrap" style="width: 100%;color: black;background-color: lightskyblue;">
                                                <tbody>
                                                    <tr>
                                                        <td></td>
                                                        <td class="text-center">Monthly</td>
                                                        <td class="text-center">Yearly</td>
                                                        <td class="text-center">Period(<span id="app_grossmonthrange"></span>Month)</td>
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
                                            </table>
                                        </div>
                                    </div>
                                </div>

                                <input type="hidden" name="app_level" id="app_level" value="1" />
                                <input type="hidden" name="app_hidden_id" id="app_hidden_id" />
                            </form>
                        </div>
                    </div>
                </div>
                <div class="modal-footer p-2">
                    <button type="button" name="approve_button" id="approve_button" class="btn btn-warning px-3 btn-sm">Approve</button>
                    <button type="button" class="btn btn-dark px-3 btn-sm" data-dismiss="modal">Cancel</button>
                </div>
            </div>
        </div>
    </div>

    {{-- ===================== VIEW FORM (ids start with view_) ===================== --}}
    <div class="modal fade" id="viewModal" data-backdrop="static" data-keyboard="false" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-xl">
            <div class="modal-content">
                <div class="modal-header p-2">
                    <h5 class="view_modal-title">View New Business Proposal</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body" id="modalContent">
                    <div class="row">
                        <div class="col">
                            <form method="post" id="view_formTitle" class="form-horizontal">
                                {{ csrf_field() }}
                                <div class="form-row mb-1">
                                    <div class="col-3">
                                        <label class="small font-weight-bold text-dark">Employee*</label><br>
                                        <select name="view_employee" id="view_employee" style="border: none;" class="form-control form-control-sm" disabled>
                                            <option value="">Select Employee</option>
                                        </select>
                                    </div>
                                    <div class="col-3">
                                        <label class="small font-weight-bold text-dark">Date*</label>
                                        <input type="date" id="view_date" name="view_date" style="border: none;" class="form-control form-control-sm" readonly>
                                    </div>
                                    <div class="col-6">
                                        <label class="small font-weight-bold text-dark">Document No*</label>
                                        <input type="text" id="view_documentno" name="view_documentno" style="border: none;" class="form-control form-control-sm" readonly>
                                    </div>
                                </div>
                                <div class="form-row mb-1">
                                    <div class="col-3">
                                        <label class="small font-weight-bold text-dark">Client Name*</label><br>
                                        <input type="text" id="view_clientname" name="view_clientname" style="border: none;" class="form-control form-control-sm" readonly>
                                    </div>
                                    <div class="col-9">
                                        <label class="small font-weight-bold text-dark">Client Address*</label>
                                        <textarea id="view_address" name="view_address" style="border: none;height: 30px;" class="form-control form-control-sm" readonly></textarea>
                                    </div>
                                </div>
                                <div class="form-row mb-1">
                                    <div class="col-3">
                                        <label class="small font-weight-bold text-dark">From*</label>
                                        <input type="date" id="view_fromdate" name="view_fromdate" style="border: none;" class="form-control form-control-sm" readonly>
                                    </div>
                                    <div class="col-3">
                                        <label class="small font-weight-bold text-dark">To*</label>
                                        <input type="date" id="view_todate" name="view_todate" style="border: none;" class="form-control form-control-sm" readonly>
                                    </div>
                                    <div class="col-2"></div>
                                    <div class="col-2">
                                        <label class="small font-weight-bold text-dark">Holidays*</label>
                                        <input type="number" id="view_holidays" name="view_holidays" style="border: none;" class="form-control form-control-sm" value="0" readonly>
                                    </div>
                                    <div class="col-2">
                                        <label class="small font-weight-bold text-dark">Special Holidays*</label>
                                        <input type="number" id="view_specialholidays" name="view_specialholidays" style="border: none;" class="form-control form-control-sm" value="0" readonly>
                                    </div>
                                </div>
                                <hr>

                                <div class="center-block fix-width scroll-inner">
                                    <table class="table table-striped table-bordered table-sm small nowrap" id="view_tableorder">
                                        <thead>
                                            <tr>
                                                <th></th>
                                                <th>Shift Rate</th>
                                                <th>Salary Rate</th>
                                                @foreach($holidays as $holiday)
                                                <th colspan="2" class="text-center">{{ $holiday->name }}</th>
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
                                                <th style="border-bottom: 1px solid rgb(5, 5, 5);" id="view_{{ $holiday->name }}_daytotal" class="text-center">0</th>
                                                <th style="border-bottom: 1px solid rgb(5, 5, 5);" id="view_{{ $holiday->name }}_nighttotal" class="text-center">0</th>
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
                                                <th id="view_{{ $holiday->name }}_daypricepershift" class="text-center">0</th>
                                                <th id="view_{{ $holiday->name }}_nightpricepershift" class="text-center">0</th>
                                                @endforeach
                                            </tr>
                                            <tr style="font-weight: bold;background-color: darkseagreen;color: black;">
                                                <td class="text-right">Price Per Day:</td>
                                                <td></td>
                                                <td></td>
                                                @foreach($holidays as $holiday)
                                                <th></th>
                                                <th id="view_{{ $holiday->name }}_priceperday" class="text-center">0</th>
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
                                                <th id="view_{{ $holiday->name }}_daycostshift" class="text-center">0</th>
                                                <th id="view_{{ $holiday->name }}_nightcostshift" class="text-center">0</th>
                                                @endforeach
                                            </tr>
                                            <tr style="font-weight: bold;background-color: darkseagreen;color: black;">
                                                <td class="text-right">Cost Per Day:</td>
                                                <td></td>
                                                <td></td>
                                                @foreach($holidays as $holiday)
                                                <th></th>
                                                <th id="view_{{ $holiday->name }}_costperday" class="text-center">0</th>
                                                @endforeach
                                            </tr>
                                        </tfoot>
                                    </table>
                                </div>
                                <hr>

                                <div class="form-row mb-1">
                                    <div class="col-6">
                                        <label class="small font-weight-bold text-dark"><b>Summary / Total Price*</b></label>
                                        <div class="center-block fix-width scroll-inner">
                                            <table class="table table-striped table-bordered table-sm small nowrap" style="width: 100%;color: black;background-color: lightskyblue;">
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
                                                        <td>SSCL (<input type="text" id="view_sscl" name="view_sscl" readonly value="0" style="width: 27px;border: none; background-color: transparent">%)</td>
                                                        <td class="text-right" id="view_monthlysscl"></td>
                                                        <td class="text-right" id="view_yearlysscl"></td>
                                                        <td class="text-right" id="view_periodsscl"></td>
                                                    </tr>
                                                    <tr>
                                                        <td>VAT (<input type="text" id="view_vat" name="view_vat" readonly value="0" style="width: 27px;border: none; background-color: transparent">%)</td>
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
                                            </table>
                                        </div>
                                    </div>
                                    <div class="col-6">
                                        <label class="small font-weight-bold text-dark"><b>Summary / Gross Profit*</b></label>
                                        <div class="center-block fix-width scroll-inner">
                                            <table class="table table-striped table-bordered table-sm small nowrap" style="width: 100%;color: black;background-color: lightskyblue;">
                                                <tbody>
                                                    <tr>
                                                        <td></td>
                                                        <td class="text-center">Monthly</td>
                                                        <td class="text-center">Yearly</td>
                                                        <td class="text-center">Period(<span id="view_grossmonthrange"></span>Month)</td>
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
                                            </table>
                                        </div>
                                    </div>
                                </div>
                                <hr>

                                <div class="form-row mb-1">
                                    <div class="col-12">
                                        <label class="small font-weight-bold text-dark"><b>Approved By*</b></label>
                                        <div class="center-block fix-width scroll-inner">
                                            <table class="table table-striped table-sm small nowrap" style="width: 100%;color: black;">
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
                    <button type="button" name="print_button" id="print_button" class="btn btn-warning px-3 btn-sm">Print</button>
                </div>
            </div>
        </div>
    </div>

    <!-- Modal Area End -->
</main>

@endsection

@section('script')

<script>

// Builds the JSON the toast function action() / actionreload() needs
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

// 1234.5 -> "1,234.50"
function formatNumber(n) {
    return n.toFixed(2).replace(/\B(?=(\d{3})+(?!\d))/g, ',');
}

// Put a value in an element (by id) - ids contain spaces, so we avoid $('#id')
function setText(id, value) {
    var el = document.getElementById(id);
    if (el) {
        el.textContent = value;
    }
}

// Read a value from an input (by id)
function getValue(id) {
    var el = document.getElementById(id);
    return el ? el.value : '';
}


/* ======================================================================
 | 2. SHIFT TOTALS  (Total Shift / Price Per Shift / Cost Per Shift ...)
 |
 | The same steps are used by all 4 forms, only the ids / attribute names differ:
 |
 |            input class       job attr          holiday attr        time attr         prefix   suffix
 |   add      .holiday-input    jobtitle_id       data-holiday        data-time         ''       ''
 |   edit     .holiday-input2   jobtitle_id2      data-holiday2       data-time2        ''       '2'
 |   approve  .app_holiday-input app_jobtitle_id  app_data-holiday     app_data-time     'app_'   ''
 |   view     .view_holiday-input view_jobtitle_id view_data-holiday   view_data-time    'view_'  ''
 * ====================================================================== */
function calculateShiftTotals(inputClass, jobAttr, holidayAttr, timeAttr, prefix, suffix) {

    // totals[holidayName] = { day, night, dayPrice, nightPrice, dayCost, nightCost }
    var totals = {};

    // go through every day / night box in the table
    $(inputClass).each(function () {
        var jobId = $(this).attr(jobAttr);
        var holidayName = $(this).attr(holidayAttr);
        var time = $(this).attr(timeAttr);                  // 'day' or 'night'
        var shifts = parseFloat($(this).val()) || 0;        // number of shifts typed

        var shiftRate = parseFloat(getValue(prefix + jobId + '_shiftrate' + suffix)) || 0;
        var salaryRate = parseFloat(getValue(prefix + jobId + '_salaryrate' + suffix)) || 0;

        if (!totals[holidayName]) {
            totals[holidayName] = { day: 0, night: 0, dayPrice: 0, nightPrice: 0, dayCost: 0, nightCost: 0 };
        }
        var t = totals[holidayName];

        if (time === 'day') {
            t.day += shifts;
            t.dayPrice += shiftRate * shifts;
            t.dayCost += salaryRate * shifts;
        } else if (time === 'night') {
            t.night += shifts;
            t.nightPrice += shiftRate * shifts;
            t.nightCost += salaryRate * shifts;
        }
    });

    // show the totals in the table footer
    $.each(totals, function (holidayName, t) {
        var id = prefix + holidayName;

        setText(id + '_daytotal' + suffix, t.day);
        setText(id + '_nighttotal' + suffix, t.night);

        setText(id + '_daypricepershift' + suffix, t.dayPrice.toFixed(2));
        setText(id + '_nightpricepershift' + suffix, t.nightPrice.toFixed(2));
        setText(id + '_priceperday' + suffix, (t.dayPrice + t.nightPrice).toFixed(2));

        setText(id + '_daycostshift' + suffix, t.dayCost.toFixed(2));
        setText(id + '_nightcostshift' + suffix, t.nightCost.toFixed(2));
        setText(id + '_costperday' + suffix, (t.dayCost + t.nightCost).toFixed(2));
    });
}

// Salary rate can not be more than 80% of the shift rate.
// If it is, the salary rate box is cleared. Returns true when something was cleared.
function clearInvalidSalaryRates(inputClass, jobAttr, suffix) {
    var cleared = false;
    var checkedJobs = {};

    $(inputClass).each(function () {
        var jobId = $(this).attr(jobAttr);

        if (checkedJobs[jobId]) {
            return;                                     // this job title is already checked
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


/* ======================================================================
 | 3. PRICE SUMMARY  (Total Price + Gross Profit tables)
 |    prefix / suffix are the same as above ('' + '' = add, '' + '2' = edit ...)
 * ====================================================================== */
function calculatePrice(prefix, suffix) {

    // id of an element in the summary area, e.g. '#monthlyprice2'
    function box(name) {
        return '#' + prefix + name + suffix;
    }

    // "Price Per Day" or "Cost Per Day" of one day type, from the table footer
   // "Price Per Day" or "Cost Per Day" of one day type, from the table footer
    function perDay(dayType, kind) {
        var id = prefix + dayType + '_' + kind + suffix;
        var el = document.getElementById(id);

        if (!el) {
            console.warn('Missing element: ' + id + ' - check the names in the holidays table');
            return 0;
        }

        return parseFloat(el.textContent) || 0;
    }

    // Monthly amount = every day type x number of days of that type in a month
    function monthlyAmount(kind) {
        var weekdays = parseFloat((perDay('Normal Week Days', kind) * (22 - totalDays)).toFixed(2));
        var saturdays = parseFloat((perDay('Saturdays', kind) * 4).toFixed(2));
        var sundays = parseFloat((perDay('Sundays', kind) * 4).toFixed(2));
        var holidayDays = parseFloat((perDay('Holidays', kind) * holidays).toFixed(2));
        var specialDays = parseFloat((perDay('Special Days', kind) * specialHolidays).toFixed(2));

        return weekdays + saturdays + sundays + holidayDays + specialDays;
    }

    var holidays = parseInt($(box('holidays')).val());
    var specialHolidays = parseInt($(box('specialholidays')).val());
    var totalDays = holidays + specialHolidays;

    // ---- Sales ----
    var monthlySales = monthlyAmount('priceperday');
    var yearlySales = monthlySales * 12;

    // ---- Period (from date -> to date) ----
    var fromDate = new Date($(box('fromdate')).val());
    var toDate = new Date($(box('todate')).val());
    var months = (toDate.getFullYear() - fromDate.getFullYear()) * 12 + toDate.getMonth() - fromDate.getMonth();
    var years = (toDate - fromDate) / (365 * 24 * 60 * 60 * 1000);
    var periodSales = years * yearlySales;

    $(box('monthrange')).text(months);
    $(box('grossmonthrange')).text(months);

    // ---- SSCL ----
    var ssclPercentage = $(box('sscl')).val();
    var monthlySscl = monthlySales * ssclPercentage / 100;
    var yearlySscl = yearlySales * ssclPercentage / 100;
    var periodSscl = monthlySscl * 24;

    // ---- VAT ----
    var vatPercentage = $(box('vat')).val();
    var monthlyVat = (monthlySales + monthlySscl) * vatPercentage / 100;
    var yearlyVat = (yearlySales + yearlySscl) * vatPercentage / 100;
    var periodVat = monthlyVat * 24;

    // ---- Cost ----
    var monthlyCost = monthlyAmount('costperday');
    var yearlyCost = monthlyCost * 12;
    var periodCost = monthlyCost * months;

    // ---- show everything ----
    var results = {
        monthlyprice: monthlySales,
        yearlyprice: yearlySales,
        periodprice: periodSales,

        monthlysscl: monthlySscl,
        yearlysscl: yearlySscl,
        periodsscl: periodSscl,

        monthlyvat: monthlyVat,
        yearlyvat: yearlyVat,
        periodvat: periodVat,

        monthlyfinalprice: monthlySales + monthlySscl + monthlyVat,
        yearlyfinalprice: yearlySales + yearlySscl + yearlyVat,
        periodfinalprice: periodSales + periodSscl + periodVat,

        monthlysales: monthlySales,
        yearlysales: yearlySales,
        periodsales: periodSales,

        monthlycost: monthlyCost,
        yearlycost: yearlyCost,
        periodcost: periodCost,

        monthlygrossprofit: monthlySales - monthlyCost,
        yearlygrossprofit: yearlySales - yearlyCost,
        periodgrossprofit: periodSales - periodCost
    };

    $.each(results, function (name, value) {
        $(box(name)).text(formatNumber(value));
    });
}


/* ======================================================================
 | 4. FUNCTIONS CALLED FROM THE HTML  (names are kept as they were)
 * ====================================================================== */

// ----- add form -----
function calculateTotal() {
    clearInvalidSalaryRates('.holiday-input', 'jobtitle_id', '');
    calculateShiftTotals('.holiday-input', 'jobtitle_id', 'data-holiday', 'data-time', '', '');
}
function calculatPrice() {
    calculatePrice('', '');
}
function checkpricevalidate() {
    if (clearInvalidSalaryRates('.holiday-input', 'jobtitle_id', '')) {
        showSalaryWarning();
    }
    calculateTotal();
}

// ----- edit form -----
function calculateTotal2() {
    clearInvalidSalaryRates('.holiday-input2', 'jobtitle_id2', '2');
    calculateShiftTotals('.holiday-input2', 'jobtitle_id2', 'data-holiday2', 'data-time2', '', '2');
    calculatePrice('', '2');
}
function calculatPrice2() {
    calculatePrice('', '2');
}
function checkpricevalidate2() {
    if (clearInvalidSalaryRates('.holiday-input2', 'jobtitle_id2', '2')) {
        showSalaryWarning();
    }
}

// ----- approve form -----
function app_calculateTotal() {
    calculateShiftTotals('.app_holiday-input', 'app_jobtitle_id', 'app_data-holiday', 'app_data-time', 'app_', '');
    calculatePrice('app_', '');
}

// ----- view form -----
function view_calculateTotal() {
    calculateShiftTotals('.view_holiday-input', 'view_jobtitle_id', 'view_data-holiday', 'view_data-time', 'view_', '');
    calculatePrice('view_', '');
}


/* ======================================================================
 | 5. SAVE (insert / update)
 * ====================================================================== */

// Reads the typed shifts and rates of the rate table.
// suffix = '' for the add form, '2' for the edit form
function collectRateTable(suffix) {
    var details = {};     // shifts typed in the day / night boxes
    var rates = {};       // shift rate + salary rate of every job title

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
            // 'shiftrate' or 'salaryrate'
            rateType: suffix === '' ? id.split('_')[1] : $(this).attr('rate_type2'),
            value: $(this).val()
        });
    });

    return { details: details, rates: rates };
}

// Reads the values of the summary tables (commas removed)
function collectSummary(suffix) {
    var names = [
        'monthlyprice', 'yearlyprice', 'periodprice',
        'monthlysscl', 'yearlysscl', 'periodsscl',
        'monthlyvat', 'yearlyvat', 'periodvat',
        'monthlyfinalprice', 'yearlyfinalprice', 'periodfinalprice',
        'monthlysales', 'yearlysales', 'periodsales',
        'monthlycost', 'yearlycost', 'periodcost',
        'monthlygrossprofit', 'yearlygrossprofit', 'periodgrossprofit'
    ];

    var data = { monthrange: $('#monthrange' + suffix).text() };

    $.each(names, function (i, name) {
        data[name] = $('#' + name + suffix).text().replace(/,/g, '');
    });

    return data;
}

// suffix = '' -> insert,  suffix = '2' -> update
function saveProposal(suffix) {

    var form = {
        documentno: $('#documentno' + suffix).val(),
        employee: $('#employee' + suffix).val(),
        date: $('#date' + suffix).val(),
        clientname: $('#clientname' + suffix).val(),
        address: $('#address' + suffix).val(),
        fromdate: $('#fromdate' + suffix).val(),
        todate: $('#todate' + suffix).val(),
        holidays: $('#holidays' + suffix).val(),
        specialholidays: $('#specialholidays' + suffix).val(),
        sscl_precentage: $('#sscl' + suffix).val(),
        vat_precentage: $('#vat' + suffix).val()
    };

    // required fields empty -> let the browser show the "required" messages
    if (!form.employee || !form.date || !form.clientname || !form.address || !form.fromdate || !form.todate) {
        $('#submitBtn' + suffix).click();
        return;
    }

    var table = collectRateTable(suffix);

    var data = $.extend({ _token: '{{ csrf_token() }}' }, form, collectSummary(suffix), {
        DetailsArrays: table.details,
        RateArrays: table.rates
    });

    var url = "{{ route('newbusinessproposalinsert') }}";
    if (suffix === '2') {
        url = "{{ route('newbusinessproposalupdate') }}";
        data.hidden_id = $('#hidden_id2').val();
    }

    // disable the button while saving (stops double click)
    var button = $('#btncreateorder' + suffix);
    var buttonHtml = button.html();
    button.prop('disabled', true);

    $.ajax({
        method: "POST",
        dataType: "json",
        data: data,
        url: url,
        success: function (result) {
            if (result.status == 1) {
                $('#formModal' + suffix).modal('hide');
                if (result.action) {
                    actionreload(result.action);        // toast + reload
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

// Fills the edit ('' + '2'), approve ('app_' + '') and view ('view_' + '') forms
function fillForm(prefix, suffix, result) {
    var main = result.mainData;

    function box(name) {
        return '#' + prefix + name + suffix;
    }

    // employee select: just one option, already selected
    var option = new Option(main.service_no + '-' + main.emp_name_with_initial, main.empid, true, true);
    $(box('employee')).empty().append(option).trigger('change');

    $(box('date')).val(main.date);
    $(box('documentno')).val(main.document_no);
    $(box('clientname')).val(main.client_name);
    $(box('address')).val(main.client_address);
    $(box('fromdate')).val(main.fromdate);
    $(box('todate')).val(main.todate);
    $(box('holidays')).val(main.holidays);
    $(box('specialholidays')).val(main.special_holidays);
    $(box('sscl')).val(main.sscl_precentage);
    $(box('vat')).val(main.vat_precentage);

    // the rate table rows come ready-made from the server
    $(box('requestdetaillist')).html(result.requestdata);
}

// Get the VAT and SSCL percentage of the selected date
function loadVat(dateBox, vatBox, ssclBox, afterLoad) {
    $.ajax({
        url: '{!! route("newbusinessgetvat") !!}',
        type: 'POST',
        dataType: "json",
        data: { date: $(dateBox).val() },
        success: function (data) {
            $(vatBox).val(data.vat_result);
            $(ssclBox).val(data.sscl_result);

            if (afterLoad) {
                afterLoad();
            }
        }
    });
}

// Next document number for the add form
function getdocno() {
    $.ajax({
        url: '{!! route("newbusinessdocno") !!}',
        type: 'POST',
        dataType: "json",
        success: function (data) {
            $('#documentno').val('NBP-' + data.result);
        }
    });
}

// View form -> PDF
function printModal() {
    var date = $('#view_date').val();

    var pdfOptions = {
        filename: 'New Business Proposal(' + date + ').pdf',
        image: { type: 'jpeg', quality: 0.98 },
        html2canvas: { scale: 2 },
        jsPDF: { unit: 'mm', format: 'a4', orientation: 'landscape' }
    };

    html2pdf().from(document.getElementById('modalContent')).set(pdfOptions).save();
}

// Activate / Deactivate with sweet alert (used by onclick in the action column)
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

$(document).ready(function () {

    $('#newbusness_link').addClass('navbtnactive');
    $('#security_menu_link').addClass('active');

    $.ajaxSetup({
        headers: {
            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
        }
    });

    let employee = $('#employee');

    employee.select2({
            placeholder: 'Select...',
            width: '100%',
            allowClear: true,
            ajax: {
                url: '{{url("employee_list_sel2")}}',
                dataType: 'json',
                data: function(params) {
                    return {
                        term: params.term || '',
                        page: params.page || 1,
                    }
                },
                cache: true
            }
        });


    let employee2 = $('#employee2');

    employee2.select2({
            placeholder: 'Select...',
            width: '100%',
            allowClear: true,
            ajax: {
                url: '{{url("employee_list_sel2")}}',
                dataType: 'json',
                data: function(params) {
                    return {
                        term: params.term || '',
                        page: params.page || 1,
                    }
                },
                cache: true
            }
        });

    // ---------------- table ----------------
    $('#dataTable').DataTable({
        "destroy": true,
        "processing": true,
        "serverSide": true,
        responsive: true,
        dom: "<'row'<'col-sm-4 mb-sm-0 mb-2'B><'col-sm-2'l><'col-sm-6'f>>" + "<'row'<'col-sm-12'tr>>" +
            "<'row'<'col-sm-5'i><'col-sm-7'p>>",
        lengthMenu: [
            [10, 25, 50, -1],
            [10, 25, 50, 'All'],
        ],
        "buttons": [{
                extend: 'csv',
                className: 'btn btn-success btn-sm',
                title: 'New Business Proposal',
                text: '<i class="fas fa-file-csv mr-2"></i> CSV',
                exportOptions: {
                    columns: [0, 1, 2, 3, 4, 5]
                }
            },
            {
                extend: 'pdf',
                className: 'btn btn-danger btn-sm',
                title: 'New Business Proposal',
                text: '<i class="fas fa-file-pdf mr-2"></i> PDF',
                orientation: 'landscape',
                pageSize: 'legal',
                exportOptions: {
                    columns: [0, 1, 2, 3, 4, 5]
                },
                customize: function (doc) {
                    doc.content[1].table.widths = Array(doc.content[1].table.body[0].length + 1).join('*').split('');
                }
            },
            {
                extend: 'print',
                title: 'New Business Proposal',
                className: 'btn btn-primary btn-sm',
                text: '<i class="fas fa-print mr-2"></i> Print',
                exportOptions: {
                    columns: [0, 1, 2, 3, 4, 5]
                },
                customize: function (win) {
                    $(win.document.body).find('table')
                        .addClass('compact')
                        .css('font-size', 'inherit');
                },
            },
        ],
        ajax: {
            url: scripturl + '/Security/newbusinesslist.php',
            type: "POST",
            data: {},
        },
        "order": [
            [0, "desc"]
        ],
        "columns": [
            {
                "data": "id",
                "className": 'text-dark'
            },
            {
                "data": null,
                "className": 'text-dark',
                "render": function (data, type, full, meta) {
                    if ((data.emp_id == '') || (data.emp_id == null)) {
                        return '';
                    }
                    return data.emp_id + '-' + data.emp_name_with_initial;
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
                // approval stage
                "className": 'text-dark',
                "data": null,
                "orderable": false,
                "searchable": false,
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
                // action buttons
                "targets": -1,
                "className": 'text-right',
                "data": null,
                "orderable": false,
                "searchable": false,
                "render": function (data, type, full) {
                    var button = '';
                    var id = full['id'];

                    if (full['approve_01'] == 0) {
                        button += '<button name="appL1" id="' + id + '" class="appL1 btn btn-danger btn-sm mr-1" type="button"><i class="fas fa-level-up-alt"></i></button>';
                    }
                    if (full['approve_01'] == 1 && full['approve_02'] == 0) {
                        button += '<button name="appL2" id="' + id + '" class="appL2 btn btn-warning btn-sm mr-1" type="button"><i class="fas fa-level-up-alt"></i></button>';
                    }
                    if (full['approve_02'] == 1 && full['approve_03'] == 0) {
                        button += '<button name="appL3" id="' + id + '" class="appL3 btn btn-info btn-sm mr-1" type="button"><i class="fas fa-level-up-alt"></i></button>';
                    }
                    if (full['approve_03'] == 1) {
                        button += '<button name="view" id="' + id + '" class="view btn btn-secondary btn-sm mr-1" type="button"><i class="fas fa-eye"></i></button>';
                    }
                    if (full['approve_status'] == 0) {
                        button += '<button name="edit" id="' + id + '" class="edit btn btn-primary btn-sm mr-1" type="button"><i class="fas fa-pencil-alt"></i></button>';
                    }
                    
                        if (full['status'] == 1) {
                            button += '<a href="newbusinessproposalstatus/' + id + '/2" onclick="return deactive_confirm()" target="_self" class="btn btn-success btn-sm mr-1"><i class="fas fa-check"></i></a>';
                        } else {
                            button += '<a href="newbusinessproposalstatus/' + id + '/1" onclick="return active_confirm()" target="_self" class="btn btn-warning btn-sm mr-1"><i class="fas fa-times"></i></a>';
                        }
                   
                    if (full['approve_status'] == 0) {
                        button += '<button name="delete" id="' + id + '" quotation_id="' + full['quotation_id'] + '" class="delete btn btn-danger btn-sm" type="button"><i class="far fa-trash-alt"></i></button>';
                    }

                    return button;
                }
            }
        ],
        drawCallback: function (settings) {
            $('[data-toggle="tooltip"]').tooltip();
        }
    });


    $('#formTitle, #formTitle2').on('submit', function (event) {
        event.preventDefault();
    });

    // add form: typing in a shift box / shift rate -> recalculate
    $(document).on('keyup', '.holiday-input, .rate-input:not(.salaryrate-input)', calculateTotal);
    // add form: typing in the salary rate -> check the 80% rule, then recalculate
    $(document).on('keyup', '.salaryrate-input', checkpricevalidate);
    // edit form: Holidays / Special Holidays changed -> recalculate
    $('#holidays2, #specialholidays2').on('input', calculateTotal2);

    // date changed -> get the VAT / SSCL of that date
    $('#date').on('change', function () {
        loadVat('#date', '#vat', '#sscl');
    });
    $('#date2').on('change', function () {
        loadVat('#date2', '#vat2', '#sscl2', calculateTotal2);
    });

    // ---------------- add ----------------
    $('#create_record').click(function () {
        $('#formTitle')[0].reset();
        $('#form_result').html('');
        $('#employee').val(null).trigger('change');

        // clear the numbers of the last calculation
        $('#formModal tfoot th[id]').text('0');
        $('#formModal td[id]').text('');
        $('#monthrange, #grossmonthrange').text('');

        getdocno();
        $('#formModal').modal('show');
    });

    $('#btncreateorder').click(function () {
        saveProposal('');
    });

    // ---------------- edit (asks first) ----------------
    $(document).on('click', '.edit', async function () {
        var r = await Otherconfirmation("You want to Edit this ? ");
        if (r == true) {
            var id = $(this).attr('id');

            $.ajax({
                url: '{!! route("newbusinessproposaledit") !!}',
                type: 'POST',
                dataType: "json",
                data: { id: id },
                success: function (data) {
                    fillForm('', '2', data.result);
                    $('#hidden_id2').val(id);
                    $('#formModal2').modal('show');
                    calculateTotal2();
                },
                error: function (xhr, status, error) {
                    console.log('Error:', error);
                    action(buildAction('fas fa-warning', 'Something went wrong!', 'danger'));
                }
            });
        }
    });

    $('#btncreateorder2').click(function () {
        saveProposal('2');
    });

    // ---------------- delete (asks first) ----------------
    $(document).on('click', '.delete', async function () {
        var r = await Otherconfirmation("You want to remove this ? ");
        if (r == true) {
            $.ajax({
                url: '{!! route("newbusinessproposaldelete") !!}',
                type: 'POST',
                dataType: "json",
                data: {
                    id: $(this).attr('id'),
                    quotation_id: $(this).attr('quotation_id')
                },
                success: function (data) {
                    actionreload(buildAction('fas fa-trash-alt', 'Record Remove Successfully', 'danger'));
                },
                error: function (xhr, status, error) {
                    console.log('Error:', error);
                    action(buildAction('fas fa-warning', 'Something went wrong!', 'danger'));
                }
            });
        }
    });

    // ---------------- approve ----------------
    // open the approve form (level 1, 2 or 3 depends on the button)
    $(document).on('click', '.appL1, .appL2, .appL3', function () {
        var id = $(this).attr('id');
        var level = 3;

        if ($(this).hasClass('appL1')) {
            level = 1;
        } else if ($(this).hasClass('appL2')) {
            level = 2;
        }

        $.ajax({
            url: '{!! route("newbusinessapprovel_details") !!}',
            type: 'POST',
            dataType: "json",
            data: { id: id },
            success: function (data) {
                fillForm('app_', '', data.result);
                $('#app_hidden_id').val(id);
                $('#app_level').val(level);
                $('#approveconfirmModal').modal('show');
                app_calculateTotal();
            },
            error: function (xhr, status, error) {
                console.log('Error:', error);
                action(buildAction('fas fa-warning', 'Something went wrong!', 'danger'));
            }
        });
    });

    // Approve button (asks first)
    $('#approve_button').click(async function () {
        var r = await Otherconfirmation("You want to Approve this ? ");
        if (r == true) {
            $.ajax({
                url: '{!! route("newbusinessproposalapprove") !!}',
                type: 'POST',
                dataType: "json",
                data: {
                    id: $('#app_hidden_id').val(),
                    applevel: $('#app_level').val()
                },
                success: function (data) {
                    $('#approveconfirmModal').modal('hide');
                    actionreload(buildAction('fas fa-check', 'Record Approved Successfully', 'success'));
                },
                error: function (xhr, status, error) {
                    console.log('Error:', error);
                    action(buildAction('fas fa-warning', 'Something went wrong!', 'danger'));
                }
            });
        }
    });

    
    $(document).on('click', '.view', function () {
        var id = $(this).attr('id');

        $.ajax({
            url: '{!! route("newbusinessview_details") !!}',
            type: 'POST',
            dataType: "json",
            data: { id: id },
            success: function (data) {
                var main = data.result.mainData;

                fillForm('view_', '', data.result);

                // who approved
                $('#firstapprovel').text(main.first_app_emp);
                $('#secondapprovel').text(main.second_app_emp);
                $('#thirdapprovel').text(main.third_app_emp);

                $('#firstapproveldesignation').text(main.approveldesignation1);
                $('#secondapproveldesignation').text(main.approveldesignation2);
                $('#thirdapproveldesignation').text(main.approveldesignation3);

                $('#view_hidden_id').val(id);
                $('#viewModal').modal('show');
                view_calculateTotal();
            },
            error: function (xhr, status, error) {
                console.log('Error:', error);
                action(buildAction('fas fa-warning', 'Something went wrong!', 'danger'));
            }
        });
    });

    $('#print_button').click(printModal);
});
</script>

@endsection