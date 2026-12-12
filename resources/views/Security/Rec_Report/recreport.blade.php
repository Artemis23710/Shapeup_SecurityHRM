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
                    <span>Rec Report</span>
                </h1>
            </div>
        </div>
    </div>

    <div class="container-fluid mt-2 p-0 p-2">
        <div class="card">
            <div class="card-body p-0 p-2">
                <div class="row">
                    <div class="col-12">
                        <button type="button" class="btn btn-primary btn-sm fa-pull-right" name="create_record" id="create_record"><i class="fas fa-plus mr-2"></i>Add Rec Report</button>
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
                                        <th>ADDRESS OF SITE</th>
                                        <th>APPROVAL STAGE</th>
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

    {{-- ===================== ADD / EDIT FORM ===================== --}}
    <div class="modal fade" id="formModal" data-backdrop="static" data-keyboard="false" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-xl">
            <div class="modal-content">
                <div class="modal-header p-2">
                    <h5 class="modal-title" id="formModalTitle">Add Rec Report</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body">
                    <div class="row">
                        <div class="col">
                            <span id="form_result"></span>
                            <form method="post" id="formTitle" class="form-horizontal" enctype="multipart/form-data">
                                {{ csrf_field() }}

                                <label class="font-weight-bold text-dark">1.Details of client *</label>
                                <div class="form-row mb-1">
                                    <div class="col-12">
                                        <table class="table table-striped table-bordered table-sm small" id="tableorder">
                                            <thead>
                                                <tr>
                                                    <th>Officers’ Names</th>
                                                    <th>Appointment</th>
                                                    <th>Tele No</th>
                                                    <th>Action</th>
                                                </tr>
                                            </thead>
                                            <tbody id="tableorderlist"></tbody>
                                            <tfoot>
                                                <tr>
                                                    <td colspan="4">
                                                        <button type="button" id="addRowButton" class="btn btn-secondary btn-sm fa-pull-right px-2">Add New Row</button>
                                                    </td>
                                                </tr>
                                            </tfoot>
                                        </table>
                                    </div>
                                </div>
                                <div class="form-row mb-1">
                                    <div class="col-6">
                                        <label class="small font-weight-bold text-dark">Company Name*</label>
                                        <input type="text" class="form-control form-control-sm" name="companyname" id="companyname" required>
                                    </div>
                                    <div class="col-6">
                                        <label class="small font-weight-bold text-dark">Fax No*</label>
                                        <input type="text" class="form-control form-control-sm" name="faxno" id="faxno" required>
                                    </div>
                                </div>
                                <div class="form-row mb-1">
                                    <div class="col-12">
                                        <label class="small font-weight-bold text-dark">Address*</label>
                                        <textarea id="address" name="address" class="form-control form-control-sm" required></textarea>
                                    </div>
                                </div>
                                <div class="form-row mb-1">
                                    <div class="col-6">
                                        <label class="font-weight-bold text-dark">2.Address of site *</label>
                                        <input type="text" class="form-control form-control-sm" name="siteaddress" id="siteaddress" required>
                                    </div>
                                    <div class="col-6">
                                        <label class="font-weight-bold text-dark">Tele No *</label>
                                        <input type="text" class="form-control form-control-sm" name="sitetelno" id="sitetelno" required>
                                    </div>
                                </div>
                                <div class="form-row mb-1">
                                    <div class="col-12">
                                        <label class="font-weight-bold text-dark">3.Details to be provided in a sketch map of site (Sketch map to be provided in a separate A 4 sheet.)*</label>
                                        <input class="form-control" type="file" id="attachment1" name="attachment1">
                                    </div>
                                    <div class="col-12 mb-1 mr-4" style="margin-left: 5%">
                                        <label class="font-weight-bold text-dark">a.&nbsp;&nbsp;&nbsp;&nbsp;Routes to site and within site </label><br>
                                        <label class="font-weight-bold text-dark">b.&nbsp;&nbsp;&nbsp;&nbsp;Perimeter fence / walls </label><br>
                                        <label class="font-weight-bold text-dark">c.&nbsp;&nbsp;&nbsp;&nbsp;Perimeter lights </label><br>
                                        <label class="font-weight-bold text-dark">d.&nbsp;&nbsp;&nbsp;&nbsp;Landscape lights </label><br>
                                        <label class="font-weight-bold text-dark">e.&nbsp;&nbsp;&nbsp;&nbsp;Location of buildings to be marked and numbered </label><br>
                                        <label class="font-weight-bold text-dark">f.&nbsp;&nbsp;&nbsp;&nbsp;Present deployment of security officers to be marked in the sketch map </label><br>
                                        <label class="font-weight-bold text-dark">g.&nbsp;&nbsp;&nbsp;&nbsp;Any others </label><br>
                                    </div>
                                </div>
                                <div class="form-row mb-1">
                                    <div class="col-12">
                                        <label class="font-weight-bold text-dark">4.Duties/tasks of SOs deployed at various locations: (To be given in point form in a separate paper)*</label>
                                        <input class="form-control" type="file" id="attachment2" name="attachment2">
                                    </div>
                                </div>
                                <div class="form-row mb-1">
                                    <div class="col-12">
                                        <label class="font-weight-bold text-dark">5.Whether security & the duties /tasks can be carried out with the present deployment *</label>
                                        <select name="presentdeployment" id="presentdeployment" class="form-control form-control-sm" required>
                                            <option value="">Select</option>
                                            <option value="Yes">Yes</option>
                                            <option value="No">No</option>
                                        </select>
                                    </div>
                                </div>
                                <div class="form-row mb-1">
                                    <div class="col-12">
                                        <label class="font-weight-bold text-dark">6.If a requirement exists to deploy additional strengths, state number, rank wise. (Mark in the sketch map additional strengths required at locations concerned)*</label>
                                        <input class="form-control" type="file" id="attachment3" name="attachment3">
                                    </div>
                                </div>
                                <div class="form-row mb-1">
                                    <div class="col-6">
                                        <label class="font-weight-bold text-dark">7.State any threats anticipated *</label>
                                        <select name="threats" id="threats" class="form-control form-control-sm" required>
                                            <option value="">Select</option>
                                            <option value="Yes">Yes</option>
                                            <option value="No">No</option>
                                        </select>
                                    </div>
                                    <div class="col-6">
                                        <label class="font-weight-bold text-dark">8.Whether resources available in case of fire *</label>
                                        <select name="fire" id="fire" class="form-control form-control-sm" required>
                                            <option value="">Select</option>
                                            <option value="Yes">Yes</option>
                                            <option value="No">No</option>
                                        </select>
                                    </div>
                                </div>
                                <div class="form-row mb-1">
                                    <div class="col-12">
                                        <label class="font-weight-bold text-dark">9.State whether basic facilities are available for the security officers *</label>
                                        <div class="col-12 mb-1 mr-4" style="margin-left: 5%">
                                            <div class="row">
                                                <div class="col-2"><label class="small font-weight-bold text-dark" for="accommadation">a.&nbsp;&nbsp;&nbsp;&nbsp;Accommadation </label></div>
                                                <div class="col-10"><input style="cursor: pointer" class="small" type="checkbox" id="accommadation" name="accommadation" value="1"></div>
                                            </div>
                                            <div class="row">
                                                <div class="col-2"><label class="small font-weight-bold text-dark" for="waterandlight">b.&nbsp;&nbsp;&nbsp;&nbsp;Water and lights</label></div>
                                                <div class="col-10"><input style="cursor: pointer" class="small" type="checkbox" id="waterandlight" name="waterandlight" value="1"></div>
                                            </div>
                                            <div class="row">
                                                <div class="col-2"><label class="small font-weight-bold text-dark" for="toiletfacilities">c.&nbsp;&nbsp;&nbsp;&nbsp;Toilet facilities </label></div>
                                                <div class="col-10"><input style="cursor: pointer" class="small" type="checkbox" id="toiletfacilities" name="toiletfacilities" value="1"></div>
                                            </div>
                                            <div class="row">
                                                <div class="col-2"><label class="small font-weight-bold text-dark" for="food">d.&nbsp;&nbsp;&nbsp;&nbsp;Food </label></div>
                                                <div class="col-10"><input style="cursor: pointer" class="small" type="checkbox" id="food" name="food" value="1"></div>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <div class="form-row mb-1">
                                    <label class="font-weight-bold text-dark">10.Rank wise *</label>
                                    <table class="table table-striped table-bordered table-sm small" id="tableorder_rank_wise">
                                        <thead>
                                            <tr>
                                                <th></th>
                                                <th>Present rate rank wise</th>
                                                <th>Proposed rate rank wise</th>
                                                <th>Proposed pay rank wise</th>
                                            </tr>
                                        </thead>
                                        {{-- the rows of this body are saved in the script (rankRowsTemplate) and put back when a new record is started --}}
                                        <tbody id="tableorderlist_rank_wise">
                                            <tr>
                                                <th>OIC</th>
                                                <td><input type="text" class="form-control form-control-sm input-integer" name="presentrate_rank_wise" id="oic_presentrate_rank_wise" required></td>
                                                <td><input type="text" class="form-control form-control-sm input-integer" name="proposedrate_rank_wise" id="oic_proposedrate_rank_wise" required></td>
                                                <td><input type="text" class="form-control form-control-sm input-integer" name="proposed_pay_rank_wise" id="oic_proposed_pay_rank_wise" required></td>
                                                <th id="oic" name="job_title" class="d-none">26</th>
                                            </tr>
                                            <tr>
                                                <th>SSO(Armed)</th>
                                                <td><input type="text" class="form-control form-control-sm input-integer" name="presentrate_rank_wise" id="sso_armed_presentrate_rank_wise" required></td>
                                                <td><input type="text" class="form-control form-control-sm input-integer" name="proposedrate_rank_wise" id="sso_armed_proposedrate_rank_wise" required></td>
                                                <td><input type="text" class="form-control form-control-sm input-integer" name="proposed_pay_rank_wise" id="sso_armed_proposed_pay_rank_wise" required></td>
                                                <th id="armend" name="job_title" class="d-none">28</th>
                                            </tr>
                                            <tr>
                                                <th>SSO(Un Armed)</th>
                                                <td><input type="text" class="form-control form-control-sm input-integer" name="presentrate_rank_wise" id="ssp_unarmend_presentrate_rank_wise" required></td>
                                                <td><input type="text" class="form-control form-control-sm input-integer" name="proposedrate_rank_wise" id="ssp_unarmend_proposedrate_rank_wise" required></td>
                                                <td><input type="text" class="form-control form-control-sm input-integer" name="proposed_pay_rank_wise" id="ssp_unarmend_proposed_pay_rank_wise" required></td>
                                                <th id="unarmend" name="job_title" class="d-none">29</th>
                                            </tr>
                                            <tr>
                                                <th>JSO </th>
                                                <td><input type="text" class="form-control form-control-sm input-integer" name="presentrate_rank_wise" id="jso_presentrate_rank_wise" required></td>
                                                <td><input type="text" class="form-control form-control-sm input-integer" name="proposedrate_rank_wise" id="jso_proposedrate_rank_wise" required></td>
                                                <td><input type="text" class="form-control form-control-sm input-integer" name="proposed_pay_rank_wise" id="jso_proposed_pay_rank_wise" required></td>
                                                <th id="jso" name="job_title" class="d-none">30</th>
                                            </tr>
                                            <tr>
                                                <th>LSO </th>
                                                <td><input type="text" class="form-control form-control-sm input-integer" name="presentrate_rank_wise" id="lso_presentrate_rank_wise" required></td>
                                                <td><input type="text" class="form-control form-control-sm input-integer" name="proposedrate_rank_wise" id="lso_proposedrate_rank_wise" required></td>
                                                <td><input type="text" class="form-control form-control-sm input-integer" name="proposed_pay_rank_wise" id="lso_proposed_pay_rank_wise" required></td>
                                                <th id="lso" name="job_title" class="d-none">31</th>
                                            </tr>
                                        </tbody>
                                    </table>
                                </div>

                                <div class="form-row mb-1">
                                    <div class="col-12">
                                        <label class="font-weight-bold text-dark">11.Any additional information deemed necessary *</label>
                                        <textarea class="form-control" id="additionaldetails" name="additionaldetails"></textarea>
                                    </div>
                                </div>
                                <div class="form-row mb-1">
                                    <div class="col-6">
                                        <label class="font-weight-bold text-dark">12.Name of Investigation Officer *</label>
                                        <select name="investigationofficername" id="investigationofficername" class="form-control form-control-sm" required>
                                            <option value="">Select Officer</option>
                                        </select>
                                    </div>
                                    <div class="col-6">
                                        <label class="font-weight-bold text-dark">12.Designation *</label>
                                        <input type="text" class="form-control form-control-sm" id="investigationofficerdesignation" name="investigationofficerdesignation" readonly>
                                    </div>
                                </div>

                                <div class="form-group mt-3">
                                    <button type="button" name="action_button" id="action_button" class="btn btn-primary btn-sm fa-pull-right px-4"><i class="fas fa-plus"></i>&nbsp;Create</button>
                                </div>
                                {{-- hidden submit button: only used to show the browser's "required" messages --}}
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

    {{-- ===================== REJECT (needs a comment, so it stays a modal) ===================== --}}
    <div class="modal fade" id="rejectModal" data-backdrop="static" data-keyboard="false" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header p-2">
                    <h5 class="modal-title">Reject Rec Report</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body">
                    <div class="row">
                        <div class="col text-center">
                            <h5 class="font-weight-normal">Are you sure you want to Reject this Record?</h5>
                        </div>
                    </div>
                    <div class="row mt-2">
                        <div class="col">
                            <label class="small font-weight-bold text-dark" for="rejectcomment">Comment*</label>
                            <textarea class="form-control form-control-sm" id="rejectcomment" name="rejectcomment"></textarea>
                        </div>
                    </div>
                </div>
                <div class="modal-footer p-2">
                    <button type="button" name="reject_ok_button" id="reject_ok_button" class="btn btn-danger px-3 btn-sm">Reject</button>
                    <button type="button" class="btn btn-dark px-3 btn-sm" data-dismiss="modal">Cancel</button>
                </div>
            </div>
        </div>
    </div>

    {{-- ===================== APPROVE FORM (ids start with app_) ===================== --}}
    <div class="modal fade" id="approveconfirmModal" data-backdrop="static" data-keyboard="false" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-xl">
            <div class="modal-content">
                <div class="modal-header p-2">
                    <h5 class="modal-title">Approve Rec Report</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body">
                    <div class="row">
                        <div class="col">
                            <form method="post" id="app_formTitle" class="form-horizontal">
                                {{ csrf_field() }}

                                <label class="font-weight-bold text-dark">1.Details of client *</label>
                                <div class="form-row mb-1">
                                    <div class="col-12">
                                        <table class="table table-striped table-bordered table-sm small" id="app_tableorder">
                                            <thead>
                                                <tr>
                                                    <th>Officers’ Names</th>
                                                    <th>Appointment</th>
                                                    <th>Tele No</th>
                                                </tr>
                                            </thead>
                                            <tbody id="app_tableorderlist"></tbody>
                                        </table>
                                    </div>
                                </div>
                                <div class="form-row mb-1">
                                    <div class="col-6">
                                        <label class="small font-weight-bold text-dark">Company Name*</label>
                                        <input type="text" class="form-control form-control-sm" name="app_companyname" id="app_companyname" readonly>
                                    </div>
                                    <div class="col-6">
                                        <label class="small font-weight-bold text-dark">Fax No*</label>
                                        <input type="text" class="form-control form-control-sm" name="app_faxno" id="app_faxno" readonly>
                                    </div>
                                </div>
                                <div class="form-row mb-1">
                                    <div class="col-12">
                                        <label class="small font-weight-bold text-dark">Address*</label>
                                        <textarea id="app_address" name="app_address" class="form-control form-control-sm" readonly></textarea>
                                    </div>
                                </div>
                                <div class="form-row mb-1">
                                    <div class="col-6">
                                        <label class="font-weight-bold text-dark">2.Address of site *</label>
                                        <input type="text" class="form-control form-control-sm" name="app_siteaddress" id="app_siteaddress" readonly>
                                    </div>
                                    <div class="col-6">
                                        <label class="font-weight-bold text-dark">Tele No *</label>
                                        <input type="text" class="form-control form-control-sm" name="app_sitetelno" id="app_sitetelno" readonly>
                                    </div>
                                </div>
                                <div class="form-row mb-1">
                                    <div class="col-12">
                                        <label class="font-weight-bold text-dark">3.Details to be provided in a sketch map of site (Sketch map to be provided in a separate A 4 sheet.) *</label>
                                        <button type="button" class="btn btn-info btn-sm viewattachment" id="app_attachment1" name="app_attachment1"><i style="width: 4em;height: 2em;" class="fas fa-file"></i> </button>
                                    </div>
                                    <div class="col-12 mb-1 mr-4" style="margin-left: 5%">
                                        <label class="font-weight-bold text-dark">a.&nbsp;&nbsp;&nbsp;&nbsp;Routes to site and within site </label><br>
                                        <label class="font-weight-bold text-dark">b.&nbsp;&nbsp;&nbsp;&nbsp;Perimeter fence / walls </label><br>
                                        <label class="font-weight-bold text-dark">c.&nbsp;&nbsp;&nbsp;&nbsp;Perimeter lights </label><br>
                                        <label class="font-weight-bold text-dark">d.&nbsp;&nbsp;&nbsp;&nbsp;Landscape lights </label><br>
                                        <label class="font-weight-bold text-dark">e.&nbsp;&nbsp;&nbsp;&nbsp;Location of buildings to be marked and numbered </label><br>
                                        <label class="font-weight-bold text-dark">f.&nbsp;&nbsp;&nbsp;&nbsp;Present deployment of security officers to be marked in the sketch map </label><br>
                                        <label class="font-weight-bold text-dark">g.&nbsp;&nbsp;&nbsp;&nbsp;Any others </label><br>
                                    </div>
                                </div>
                                <div class="form-row mb-1">
                                    <div class="col-12">
                                        <label class="font-weight-bold text-dark">4.Duties/tasks of SOs deployed at various locations: (To be given in point form in a separate paper) *</label>
                                        <button type="button" class="btn btn-info btn-sm viewattachment" id="app_attachment2" name="app_attachment2"><i style="width: 4em;height: 2em;" class="fas fa-file"></i> </button>
                                    </div>
                                </div>
                                <div class="form-row mb-1">
                                    <div class="col-12">
                                        <label class="font-weight-bold text-dark">5.Whether security & the duties /tasks can be carried out with the present deployment *</label>
                                        <select name="app_presentdeployment" id="app_presentdeployment" class="form-control form-control-sm" style="pointer-events: none" readonly>
                                            <option value="">Select</option>
                                            <option value="Yes">Yes</option>
                                            <option value="No">No</option>
                                        </select>
                                    </div>
                                </div>
                                <div class="form-row mb-1">
                                    <div class="col-12">
                                        <label class="font-weight-bold text-dark">6.If a requirement exists to deploy additional strengths, state number, rank wise. (Mark in the sketch map additional strengths required at locations concerned) *</label>
                                        <button type="button" class="btn btn-info btn-sm viewattachment" id="app_attachment3" name="app_attachment3"><i style="width: 4em;height: 2em;" class="fas fa-file"></i> </button>
                                    </div>
                                </div>
                                <div class="form-row mb-1">
                                    <div class="col-6">
                                        <label class="font-weight-bold text-dark">7.State any threats anticipated *</label>
                                        <select name="app_threats" id="app_threats" class="form-control form-control-sm" style="pointer-events: none" readonly>
                                            <option value="">Select</option>
                                            <option value="Yes">Yes</option>
                                            <option value="No">No</option>
                                        </select>
                                    </div>
                                    <div class="col-6">
                                        <label class="font-weight-bold text-dark">8.Whether resources available in case of fire *</label>
                                        <select name="app_fire" id="app_fire" class="form-control form-control-sm" style="pointer-events: none" readonly>
                                            <option value="">Select</option>
                                            <option value="Yes">Yes</option>
                                            <option value="No">No</option>
                                        </select>
                                    </div>
                                </div>
                                <div class="form-row mb-1">
                                    <div class="col-12">
                                        <label class="font-weight-bold text-dark">9.State whether basic facilities are available for the security officers *</label>
                                        <div class="col-12 mb-1 mr-4" style="margin-left: 5%">
                                            <div class="row">
                                                <div class="col-2"><label class="small font-weight-bold text-dark">a.&nbsp;&nbsp;&nbsp;&nbsp;Accommadation </label></div>
                                                <div class="col-10"><input class="small" type="checkbox" id="app_accommadation" name="app_accommadation" value="1" style="pointer-events: none" readonly></div>
                                            </div>
                                            <div class="row">
                                                <div class="col-2"><label class="small font-weight-bold text-dark">b.&nbsp;&nbsp;&nbsp;&nbsp;Water and lights</label></div>
                                                <div class="col-10"><input class="small" type="checkbox" id="app_waterandlight" name="app_waterandlight" value="1" style="pointer-events: none" readonly></div>
                                            </div>
                                            <div class="row">
                                                <div class="col-2"><label class="small font-weight-bold text-dark">c.&nbsp;&nbsp;&nbsp;&nbsp;Toilet facilities </label></div>
                                                <div class="col-10"><input class="small" type="checkbox" id="app_toiletfacilities" name="app_toiletfacilities" value="1" style="pointer-events: none" readonly></div>
                                            </div>
                                            <div class="row">
                                                <div class="col-2"><label class="small font-weight-bold text-dark">d.&nbsp;&nbsp;&nbsp;&nbsp;Food </label></div>
                                                <div class="col-10"><input class="small" type="checkbox" id="app_food" name="app_food" value="1" style="pointer-events: none" readonly></div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="form-row mb-1">
                                    <label class="font-weight-bold text-dark">10.Rank wise *</label>
                                    <table class="table table-striped table-bordered table-sm small" id="app_tableorder_rank_wise">
                                        <thead>
                                            <tr>
                                                <th></th>
                                                <th class="text-right">Present rate rank wise</th>
                                                <th class="text-right">Proposed rate rank wise</th>
                                                <th class="text-right">Proposed pay rank wise</th>
                                            </tr>
                                        </thead>
                                        <tbody id="app_tableorderlist_rank_wise">
                                        </tbody>
                                    </table>
                                </div>
                                <div class="form-row mb-1">
                                    <div class="col-12">
                                        <label class="font-weight-bold text-dark">11.Any additional information deemed necessary *</label>
                                        <textarea class="form-control" id="app_additionaldetails" name="app_additionaldetails" readonly></textarea>
                                    </div>
                                </div>
                                <div class="form-row mb-1">
                                    <div class="col-6">
                                        <label class="font-weight-bold text-dark">12.Name of Investigation Officer *</label>
                                        <select name="app_investigationofficername" id="app_investigationofficername" class="form-control form-control-sm" style="pointer-events: none" readonly>
                                            <option value="">Select Officer</option>
                                        </select>
                                    </div>
                                    <div class="col-6">
                                        <label class="font-weight-bold text-dark">12.Designation *</label>
                                        <input type="text" class="form-control form-control-sm" id="app_investigationofficerdesignation" name="app_investigationofficerdesignation" readonly>
                                    </div>
                                </div>

                                <input type="hidden" name="app_hidden_id" id="app_hidden_id" />
                                <input type="hidden" name="app_level" id="app_level" value="1" />
                            </form>
                        </div>
                    </div>
                </div>
                <div class="modal-footer p-2">
                    <button type="button" name="approve_button" id="approve_button" class="btn btn-warning px-3 btn-sm">Approve</button>
                </div>
            </div>
        </div>
    </div>

    {{-- ===================== VIEW FORM (ids start with view_) ===================== --}}
    <div class="modal fade" id="viewModal" data-backdrop="static" data-keyboard="false" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-xl">
            <div class="modal-content">
                <div class="modal-header p-2">
                    <h5 class="modal-title">View Rec Report</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body">
                    <div class="row">
                        <div class="col">
                            <form method="post" id="view_formTitle" class="form-horizontal">
                                {{ csrf_field() }}

                                <label class="font-weight-bold text-dark">1.Details of client *</label>
                                <div class="form-row mb-1">
                                    <div class="col-12">
                                        <table class="table table-striped table-bordered table-sm small" id="view_tableorder">
                                            <thead>
                                                <tr>
                                                    <th>Officers’ Names</th>
                                                    <th>Appointment</th>
                                                    <th>Tele No</th>
                                                </tr>
                                            </thead>
                                            <tbody id="view_tableorderlist"></tbody>
                                        </table>
                                    </div>
                                </div>
                                <div class="form-row mb-1">
                                    <div class="col-6">
                                        <label class="small font-weight-bold text-dark">Company Name*</label>
                                        <input type="text" class="form-control form-control-sm" name="view_companyname" id="view_companyname" readonly>
                                    </div>
                                    <div class="col-6">
                                        <label class="small font-weight-bold text-dark">Fax No*</label>
                                        <input type="text" class="form-control form-control-sm" name="view_faxno" id="view_faxno" readonly>
                                    </div>
                                </div>
                                <div class="form-row mb-1">
                                    <div class="col-12">
                                        <label class="small font-weight-bold text-dark">Address*</label>
                                        <textarea id="view_address" name="view_address" class="form-control form-control-sm" readonly></textarea>
                                    </div>
                                </div>
                                <div class="form-row mb-1">
                                    <div class="col-6">
                                        <label class="font-weight-bold text-dark">2.Address of site *</label>
                                        <input type="text" class="form-control form-control-sm" name="view_siteaddress" id="view_siteaddress" readonly>
                                    </div>
                                    <div class="col-6">
                                        <label class="font-weight-bold text-dark">Tele No *</label>
                                        <input type="text" class="form-control form-control-sm" name="view_sitetelno" id="view_sitetelno" readonly>
                                    </div>
                                </div>
                                <div class="form-row mb-1">
                                    <div class="col-12">
                                        <label class="font-weight-bold text-dark">3.Details to be provided in a sketch map of site (Sketch map to be provided in a separate A 4 sheet.) *</label>
                                        <button type="button" class="btn btn-info btn-sm viewattachment" id="view_attachment1" name="view_attachment1"><i style="width: 4em;height: 2em;" class="fas fa-file"></i> </button>
                                    </div>
                                    <div class="col-12 mb-1 mr-4" style="margin-left: 5%">
                                        <label class="font-weight-bold text-dark">a.&nbsp;&nbsp;&nbsp;&nbsp;Routes to site and within site </label><br>
                                        <label class="font-weight-bold text-dark">b.&nbsp;&nbsp;&nbsp;&nbsp;Perimeter fence / walls </label><br>
                                        <label class="font-weight-bold text-dark">c.&nbsp;&nbsp;&nbsp;&nbsp;Perimeter lights </label><br>
                                        <label class="font-weight-bold text-dark">d.&nbsp;&nbsp;&nbsp;&nbsp;Landscape lights </label><br>
                                        <label class="font-weight-bold text-dark">e.&nbsp;&nbsp;&nbsp;&nbsp;Location of buildings to be marked and numbered </label><br>
                                        <label class="font-weight-bold text-dark">f.&nbsp;&nbsp;&nbsp;&nbsp;Present deployment of security officers to be marked in the sketch map </label><br>
                                        <label class="font-weight-bold text-dark">g.&nbsp;&nbsp;&nbsp;&nbsp;Any others </label><br>
                                    </div>
                                </div>
                                <div class="form-row mb-1">
                                    <div class="col-12">
                                        <label class="font-weight-bold text-dark">4.Duties/tasks of SOs deployed at various locations: (To be given in point form in a separate paper) *</label>
                                        <button type="button" class="btn btn-info btn-sm viewattachment" id="view_attachment2" name="view_attachment2"><i style="width: 4em;height: 2em;" class="fas fa-file"></i> </button>
                                    </div>
                                </div>
                                <div class="form-row mb-1">
                                    <div class="col-12">
                                        <label class="font-weight-bold text-dark">5.Whether security & the duties /tasks can be carried out with the present deployment *</label>
                                        <select name="view_presentdeployment" id="view_presentdeployment" class="form-control form-control-sm" style="pointer-events: none" readonly>
                                            <option value="">Select</option>
                                            <option value="Yes">Yes</option>
                                            <option value="No">No</option>
                                        </select>
                                    </div>
                                </div>
                                <div class="form-row mb-1">
                                    <div class="col-12">
                                        <label class="font-weight-bold text-dark">6.If a requirement exists to deploy additional strengths, state number, rank wise. (Mark in the sketch map additional strengths required at locations concerned) *</label>
                                        <button type="button" class="btn btn-info btn-sm viewattachment" id="view_attachment3" name="view_attachment3"><i style="width: 4em;height: 2em;" class="fas fa-file"></i> </button>
                                    </div>
                                </div>
                                <div class="form-row mb-1">
                                    <div class="col-6">
                                        <label class="font-weight-bold text-dark">7.State any threats anticipated *</label>
                                        <select name="view_threats" id="view_threats" class="form-control form-control-sm" style="pointer-events: none" readonly>
                                            <option value="">Select</option>
                                            <option value="Yes">Yes</option>
                                            <option value="No">No</option>
                                        </select>
                                    </div>
                                    <div class="col-6">
                                        <label class="font-weight-bold text-dark">8.Whether resources available in case of fire *</label>
                                        <select name="view_fire" id="view_fire" class="form-control form-control-sm" style="pointer-events: none" readonly>
                                            <option value="">Select</option>
                                            <option value="Yes">Yes</option>
                                            <option value="No">No</option>
                                        </select>
                                    </div>
                                </div>
                                <div class="form-row mb-1">
                                    <div class="col-12">
                                        <label class="font-weight-bold text-dark">9.State whether basic facilities are available for the security officers *</label>
                                        <div class="col-12 mb-1 mr-4" style="margin-left: 5%">
                                            <div class="row">
                                                <div class="col-2"><label class="small font-weight-bold text-dark">a.&nbsp;&nbsp;&nbsp;&nbsp;Accommadation </label></div>
                                                <div class="col-10"><input class="small" type="checkbox" id="view_accommadation" name="view_accommadation" value="1" style="pointer-events: none" readonly></div>
                                            </div>
                                            <div class="row">
                                                <div class="col-2"><label class="small font-weight-bold text-dark">b.&nbsp;&nbsp;&nbsp;&nbsp;Water and lights</label></div>
                                                <div class="col-10"><input class="small" type="checkbox" id="view_waterandlight" name="view_waterandlight" value="1" style="pointer-events: none" readonly></div>
                                            </div>
                                            <div class="row">
                                                <div class="col-2"><label class="small font-weight-bold text-dark">c.&nbsp;&nbsp;&nbsp;&nbsp;Toilet facilities </label></div>
                                                <div class="col-10"><input class="small" type="checkbox" id="view_toiletfacilities" name="view_toiletfacilities" value="1" style="pointer-events: none" readonly></div>
                                            </div>
                                            <div class="row">
                                                <div class="col-2"><label class="small font-weight-bold text-dark">d.&nbsp;&nbsp;&nbsp;&nbsp;Food </label></div>
                                                <div class="col-10"><input class="small" type="checkbox" id="view_food" name="view_food" value="1" style="pointer-events: none" readonly></div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="form-row mb-1">
                                    <label class="font-weight-bold text-dark">10.Rank wise *</label>
                                    <table class="table table-striped table-bordered table-sm small" id="view_tableorder_rank_wise">
                                        <thead>
                                            <tr>
                                                <th></th>
                                                <th class="text-right">Present rate rank wise</th>
                                                <th class="text-right">Proposed rate rank wise</th>
                                                <th class="text-right">Proposed pay rank wise</th>
                                            </tr>
                                        </thead>
                                        <tbody id="view_tableorderlist_rank_wise">
                                        </tbody>
                                    </table>
                                </div>
                                <div class="form-row mb-1">
                                    <div class="col-12">
                                        <label class="font-weight-bold text-dark">11.Any additional information deemed necessary *</label>
                                        <textarea class="form-control" id="view_additionaldetails" name="view_additionaldetails" readonly></textarea>
                                    </div>
                                </div>
                                <div class="form-row mb-1">
                                    <div class="col-6">
                                        <label class="font-weight-bold text-dark">12.Name of Investigation Officer *</label>
                                        <select name="view_investigationofficername" id="view_investigationofficername" class="form-control form-control-sm" style="pointer-events: none" readonly>
                                            <option value="">Select Officer</option>
                                        </select>
                                    </div>
                                    <div class="col-6">
                                        <label class="font-weight-bold text-dark">12.Designation *</label>
                                        <input type="text" class="form-control form-control-sm" id="view_investigationofficerdesignation" name="view_investigationofficerdesignation" readonly>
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
/* ======================================================================
 | 1. SMALL HELPERS
 * ====================================================================== */

// (the old code sent the reject request without any url, so it never reached the server)
var rejectUrl = '';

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

// Error toast for every failed ajax call (shows the first Laravel validation message if there is one)
function showError(xhr) {
    var message = 'Something went wrong!';

    if (xhr && xhr.status == 422 && xhr.responseJSON) {
        var firstField = Object.keys(xhr.responseJSON)[0];
        if (firstField && xhr.responseJSON[firstField][0]) {
            message = xhr.responseJSON[firstField][0];
        }
    }

    action(buildAction('fas fa-warning', message, 'danger'));
}

// base64 text -> pdf blob
function base64toBlob(base64Data, contentType) {
    var byteCharacters = atob(base64Data);
    var byteArrays = [];

    for (var offset = 0; offset < byteCharacters.length; offset += 1024) {
        var slice = byteCharacters.slice(offset, offset + 1024);
        var byteNumbers = new Array(slice.length);
        for (var i = 0; i < slice.length; i++) {
            byteNumbers[i] = slice.charCodeAt(i);
        }
        byteArrays.push(new Uint8Array(byteNumbers));
    }

    return new Blob(byteArrays, { type: contentType || '' });
}

// "Add New Row" / delete row of the officers table (productDelete is also used by the rows from the server)
function productDelete(row) {
    $(row).closest('tr').remove();
}


/* ======================================================================
 | 2. FILL FORMS
 |    One function fills the edit form (prefix ''), the approve form ('app_')
 |    and the view form ('view_'), the ids are the same apart from the prefix.
 * ====================================================================== */
function fillRecForm(prefix, result, isEditForm) {
    var main = result.mainData;

    function box(name) {
        return '#' + prefix + name;
    }

    $(box('companyname')).val(main.company_name);
    $(box('faxno')).val(main.fax_no);
    $(box('address')).val(main.address);
    $(box('siteaddress')).val(main.address_of_site);
    $(box('sitetelno')).val(main.tel_no);
    $(box('presentdeployment')).val(main.present_deployment);
    $(box('threats')).val(main.threats);
    $(box('fire')).val(main.available_fire_resources);

    $(box('accommadation')).prop('checked', main.accommadation == 1);
    $(box('waterandlight')).prop('checked', main.waterandlight == 1);
    $(box('toiletfacilities')).prop('checked', main.toiletfacilities == 1);
    $(box('food')).prop('checked', main.food == 1);

    $(box('additionaldetails')).val(main.additionaldetails);

    // investigation officer: one option, already selected
    // ('change.select2' only refreshes the select2 box, it does not run the designation ajax)
    var option = new Option(main.service_no + '-' + main.emp_name_with_initial, main.empid, true, true);
    $(box('investigationofficername')).empty().append(option).trigger('change.select2');
    $(box('investigationofficerdesignation')).val(main.investigationofficerdesignation);

    // the rows come ready-made from the server
    $(box('tableorderlist')).html(result.requestdata1);
    $(box('tableorderlist_rank_wise')).html(result.requestdata2);

    // approve / view forms: the attachment buttons keep the file name in their value
    // (the edit form has file inputs, a value can not be set on those)
    if (!isEditForm) {
        $(box('attachment1')).val(main.attachment1);
        $(box('attachment2')).val(main.attachment2);
        $(box('attachment3')).val(main.attachment3);
    }
}


/* ======================================================================
 | 3. SAVE (insert / update) + attachments
 * ====================================================================== */

// officers table -> array
function collectOfficers() {
    var rows = [];

    $('#tableorderlist tr').each(function () {
        rows.push({
            officer: $(this).find("[name='officername']").val(),
            appoinment: $(this).find("[name='appointment']").val(),
            contact: $(this).find("[name='contact']").val()
        });
    });

    return rows;
}

// rank wise table -> array (commas removed from the numbers)
function collectRanks() {
    var rows = [];

    function number(row, name) {
        return ($(row).find("[name='" + name + "']").val() || '').replace(/,/g, '');
    }

    $('#tableorderlist_rank_wise tr').each(function () {
        rows.push({
            presentrate_rank_wise: number(this, 'presentrate_rank_wise'),
            proposedrate_rank_wise: number(this, 'proposedrate_rank_wise'),
            proposed_pay_rank_wise: number(this, 'proposed_pay_rank_wise'),
            job_title: $(this).find("[name='job_title']").text()
        });
    });

    return rows;
}

// sends the 3 attachments (only the files that were chosen), then shows the message and reloads
function uploadAttachment(recordId, message) {
    var formData = new FormData();
    var hasFile = false;

    $.each([1, 2, 3], function (i, number) {
        var file = $('#attachment' + number)[0].files[0];
        if (file) {
            formData.append('attachment' + number, file);
            hasFile = true;
        }
    });

    // editing without choosing new files: nothing to upload
    if (!hasFile) {
        actionreload(buildAction('fas fa-save', message, 'success'));
        return;
    }

    formData.append('insertID', recordId);

    $.ajax({
        type: 'POST',
        url: '{!! route("recreportinsertattachment") !!}',
        data: formData,
        processData: false,
        contentType: false,
        success: function (response) {
            if (response.success) {
                actionreload(buildAction('fas fa-save', message, 'success'));
            } else {
                $('#action_button').prop('disabled', false);
                action(buildAction('fas fa-warning', 'The record is saved but the attachments could not be uploaded', 'danger'));
            }
        },
        error: function (xhr) {
            $('#action_button').prop('disabled', false);
            showError(xhr);
        }
    });
}

function saveRecReport() {
    var actionUrl = "{{ route('recreportinsert') }}";
    if ($('#action').val() == 'Edit') {
        actionUrl = "{{ route('recreportupdate') }}";
    }

    var button = $('#action_button');
    button.prop('disabled', true);              // stops double click

    $.ajax({
        method: "POST",
        dataType: "json",
        url: actionUrl,
        data: {
            _token: '{{ csrf_token() }}',
            DataArray1: collectOfficers(),
            DataArray2: collectRanks(),
            companyname: $('#companyname').val(),
            faxno: $('#faxno').val(),
            address: $('#address').val(),
            siteaddress: $('#siteaddress').val(),
            sitetelno: $('#sitetelno').val(),
            presentdeployment: $('#presentdeployment').val(),
            threats: $('#threats').val(),
            fire: $('#fire').val(),
            accommadation: $('#accommadation').prop('checked') ? 1 : 0,
            waterandlight: $('#waterandlight').prop('checked') ? 1 : 0,
            toiletfacilities: $('#toiletfacilities').prop('checked') ? 1 : 0,
            food: $('#food').prop('checked') ? 1 : 0,
            additionaldetails: $('#additionaldetails').val(),
            investigationofficername: $('#investigationofficername').val(),
            investigationofficerdesignation: $('#investigationofficerdesignation').val(),
            hidden_id: $('#hidden_id').val()
        },
        success: function (data) {
            if (data.errors) {
                button.prop('disabled', false);
                action(buildAction('fas fa-warning', data.errors.join(', '), 'danger'));
                return;
            }

            if (data.success) {
                $('#formModal').modal('hide');
                // insertID is only sent when a new record is created, for an edit use the record id
                uploadAttachment(data.insertID || $('#hidden_id').val(), data.success);
            } else {
                button.prop('disabled', false);
            }
        },
        error: function (xhr) {
            button.prop('disabled', false);
            showError(xhr);
        }
    });
}


/* ======================================================================
 | 4. PAGE LOAD
 * ====================================================================== */
$(document).ready(function () {

    $('#newbusness_link').addClass('navbtnactive');
    $('#security_menu_link').addClass('active');

    $.ajaxSetup({
        headers: {
            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
        }
    });

    // the 5 rank rows of the add form, used to start a new record after an edit
    // (an edit replaces these rows with the saved ones)
    var rankRowsTemplate = $('#tableorderlist_rank_wise').html();

    // ---------------- investigation officer select2 ----------------
    $('#investigationofficername').select2({
        placeholder: 'Select...',
        width: '100%',
        allowClear: true,
        dropdownParent: $('#formModal'),
        ajax: {
            url: '{{ url("employee_list_sel2") }}',
            dataType: 'json',
            data: function (params) {
                return {
                    term: params.term || '',
                    page: params.page || 1,
                };
            },
            cache: true
        }
    });

    // officer chosen -> get the designation
    $('#investigationofficername').change(function () {
        $.ajax({
            url: '{!! route("recreportgetempdetails") !!}',
            type: 'POST',
            dataType: "json",
            data: { id: $(this).val() },
            success: function (data) {
                $('#investigationofficerdesignation').val(data.result ? data.result.designation : '');
            },
            error: showError
        });
    });

    // ---------------- table ----------------
    $('#dataTable').DataTable({
        "destroy": true,
        "processing": true,
        "serverSide": true,
        dom: "<'row'<'col-sm-4 mb-sm-0 mb-2'B><'col-sm-2'l><'col-sm-6'f>>" + "<'row'<'col-sm-12'tr>>" +
            "<'row'<'col-sm-5'i><'col-sm-7'p>>",
        "buttons": [{
                extend: 'csv',
                className: 'btn btn-success btn-sm',
                title: 'Rec Report Details',
                text: '<i class="fas fa-file-csv mr-2"></i> CSV',
                exportOptions: {
                    columns: [0, 1, 2]
                }
            },
            {
                extend: 'pdf',
                className: 'btn btn-danger btn-sm',
                title: 'Rec Report Details',
                text: '<i class="fas fa-file-pdf mr-2"></i> PDF',
                orientation: 'portrait',
                pageSize: 'legal',
                exportOptions: {
                    columns: [0, 1, 2]
                },
                customize: function (doc) {
                    doc.content[1].table.widths = Array(doc.content[1].table.body[0].length + 1).join('*').split('');
                }
            },
            {
                extend: 'print',
                title: 'Rec Report Details',
                className: 'btn btn-primary btn-sm',
                text: '<i class="fas fa-print mr-2"></i> Print',
                exportOptions: {
                    columns: [0, 1, 2]
                },
                customize: function (win) {
                    $(win.document.body).find('table')
                        .addClass('compact')
                        .css('font-size', 'inherit');
                },
            },
        ],
        ajax: {
            url: scripturl + '/Security/recreportlist.php',
            type: "POST",
        },
        columns: [
            { data: 'id', name: 'id' },
            { data: 'address_of_site', name: 'address_of_site' },
            {
                // approval stage
                data: 'approve_status',
                name: 'approve_status',
                className: 'text-dark',
                render: function (data, type, row) {
                    if (row.approve_01 == 1 && row.approve_02 == 0 && data == 0) {
                        return '<i style="color:#f4a100" class="fas fa-level-up-alt"></i>&nbsp;&nbsp;2nd Approvel';
                    } else if (row.approve_02 == 1 && data == 0) {
                        return '<i style="color:#00cfd5" class="fas fa-level-up-alt"></i>&nbsp;&nbsp;3rd Approvel';
                    } else if (row.approve_03 == 1 && data == 1) {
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
                    button += '<button name="delete" id="' + id + '" class="delete btn btn-danger btn-sm" type="button"><i class="far fa-trash-alt"></i></button>';

                    return button;
                }
            }
        ],
        "order": [
            [0, "desc"]
        ]
    });

    // The hidden submit button is only used to show the browser's "required" messages,
    // so the real form submit is stopped.
    $('#formTitle').on('submit', function (event) {
        event.preventDefault();
    });

    // ---------------- officers table: add a row ----------------
    var rowCount = 1;

    $('#addRowButton').on('click', function () {
        var newRow = '<tr>' +
            '<td><input style="width:100%;border: 1px solid #c5ccd6;" type="text" id="officername' + rowCount + '" name="officername" required></td>' +
            '<td><input style="width:100%;border: 1px solid #c5ccd6;" type="text" id="appointment' + rowCount + '" name="appointment" required></td>' +
            '<td><input style="width:100%;border: 1px solid #c5ccd6;" type="text" id="contact' + rowCount + '" name="contact" required></td>' +
            '<td class="d-none">New ExistingData</td>' +
            '<td><button type="button" onclick="productDelete(this);" class="btn btn-danger btn-sm"><i class="fas fa-trash-alt"></i></button></td>' +
            '</tr>';

        $('#tableorderlist').append(newRow);
        rowCount++;

        if ($.fn.inputNumber) {
            $('.input-integer').inputNumber({ maxDecimalDigits: 2 });
            $('.input-integer-decimal').inputNumber({ maxDecimalDigits: 2, thousandSep: '' });
        }
    });

    // ---------------- add ----------------
    $('#create_record').click(function () {
        $('#formModalTitle').text('Add New Rec Report');
        $('#action_button').html('<i class="fas fa-plus"></i>&nbsp;Create').prop('disabled', false);
        $('#action').val('Add');
        $('#hidden_id').val('');
        $('#form_result').html('');
        $('#formTitle')[0].reset();

        // an edit leaves its rows / officer in the form, so clear them
        $('#tableorderlist').empty();
        $('#tableorderlist_rank_wise').html(rankRowsTemplate);
        $('#investigationofficername').val(null).trigger('change.select2');
        $('#investigationofficerdesignation').val('');

        // attachments are needed for a new record
        $('#attachment1, #attachment2, #attachment3').prop('required', true);

        $('#formModal').modal('show');
    });

    // Create / Update button
    $('#action_button').click(function () {
        if (!$('#formTitle')[0].checkValidity()) {
            // the form is not valid: this shows the browser's "required" messages
            $('#submitBtn').click();
            return;
        }
        saveRecReport();
    });

    // ---------------- edit (asks first) ----------------
    $(document).on('click', '.edit', async function () {
        var r = await Otherconfirmation("You want to Edit this ? ");
        if (r == true) {
            var id = $(this).attr('id');

            $.ajax({
                url: '{!! route("recreportedit") !!}',
                type: 'POST',
                dataType: "json",
                data: { id: id },
                success: function (data) {
                    fillRecForm('', data.result, true);

                    // new files are only needed if the old ones are replaced
                    $('#attachment1, #attachment2, #attachment3').prop('required', false).val('');

                    $('#hidden_id').val(id);
                    $('#formModalTitle').text('Edit Rec Report');
                    $('#action_button').html('<i class="fas fa-pencil-alt"></i>&nbsp;Edit').prop('disabled', false);
                    $('#action').val('Edit');
                    $('#form_result').html('');
                    $('#formModal').modal('show');
                },
                error: showError
            });
        }
    });

    // ---------------- delete (asks first) ----------------
    $(document).on('click', '.delete', async function () {
        var r = await Otherconfirmation("You want to remove this ? ");
        if (r == true) {
            $.ajax({
                url: '{!! route("recreportdelete") !!}',
                type: 'POST',
                dataType: "json",
                data: { id: $(this).attr('id') },
                success: function (data) {
                    actionreload(buildAction('fas fa-trash-alt', 'Record Remove Successfully', 'danger'));
                },
                error: showError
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
            url: '{!! route("recreportapprovel_details") !!}',
            type: 'POST',
            dataType: "json",
            data: { id: id },
            success: function (data) {
                fillRecForm('app_', data.result, false);
                $('#app_hidden_id').val(id);
                $('#app_level').val(level);
                $('#approveconfirmModal').modal('show');
            },
            error: showError
        });
    });

    // Approve button (asks first)
    $('#approve_button').click(async function () {
        var r = await Otherconfirmation("You want to Approve this ? ");
        if (r == true) {
            $.ajax({
                url: '{!! route("recreportapprove") !!}',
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
                error: showError
            });
        }
    });

    // ---------------- reject (the modal is the confirmation, it also needs a comment) ----------------
    $('#reject_button').click(function () {
        // close the approve form first, then open the reject box
        $('#approveconfirmModal').one('hidden.bs.modal', function () {
            $('#rejectcomment').val('');
            $('#rejectModal').modal('show');
        });
        $('#approveconfirmModal').modal('hide');
    });

    $('#reject_ok_button').click(function () {
        var comment = $.trim($('#rejectcomment').val());

        if (comment === '') {
            action(buildAction('fas fa-warning', 'Please enter a comment', 'warning'));
            return;
        }
        if (rejectUrl === '') {
            action(buildAction('fas fa-warning', 'The reject route is not set in the script yet', 'danger'));
            return;
        }

        $.ajax({
            url: rejectUrl,
            type: 'POST',
            dataType: "json",
            data: {
                id: $('#app_hidden_id').val(),
                comment: comment
            },
            success: function (data) {
                $('#rejectModal').modal('hide');
                actionreload(buildAction('fas fa-times', 'Record Rejected', 'danger'));
            },
            error: showError
        });
    });

    // ---------------- view ----------------
    $(document).on('click', '.view', function () {
        var id = $(this).attr('id');

        $.ajax({
            url: '{!! route("recreportapprovel_details") !!}',
            type: 'POST',
            dataType: "json",
            data: { id: id },
            success: function (data) {
                fillRecForm('view_', data.result, false);
                $('#view_hidden_id').val(id);
                $('#viewModal').modal('show');
            },
            error: showError
        });
    });

    // ---------------- attachments (approve / view forms) ----------------
    $(document).on('click', '.viewattachment', function () {
        var filename = $(this).val();

        if (!filename) {
            action(buildAction('fas fa-warning', 'There is no attachment', 'warning'));
            return;
        }

        // open the tab first (inside the click), otherwise the browser blocks the pop-up
        var tab = window.open('', '_blank');

        $.ajax({
            url: '{!! route("recreportdownloadattachment") !!}',
            type: 'POST',
            dataType: "json",
            data: { filename: filename },
            success: function (data) {
                if (data.success) {
                    tab.location.href = data.url;
                } else {
                    tab.close();
                    action(buildAction('fas fa-warning', 'Error opening the file', 'danger'));
                }
            },
            error: function (xhr) {
                tab.close();
                showError(xhr);
            }
        });
    });

    // ---------------- print (view form) ----------------
    $('#print_button').click(function () {
        var tab = window.open('', '_blank');

        $.ajax({
            url: '{!! route("recreportprint") !!}',
            type: 'POST',
            dataType: "json",
            data: { id: $('#view_hidden_id').val() },
            success: function (data) {
                var pdfBlob = base64toBlob(data.pdf, 'application/pdf');
                tab.location.href = URL.createObjectURL(pdfBlob);
            },
            error: function (xhr) {
                tab.close();
                showError(xhr);
            }
        });
    });
});
</script>

@endsection