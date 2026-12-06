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
        <br>
        <div class="container-fluid">
            <div class="card">
                <div class="card-body p-0 p-2">
                    <div class="row">
                        <div class="col-12">
                           
                                <button type="button" class="btn btn-outline-primary btn-sm fa-pull-right" name="create_record" id="create_record"><i class="fas fa-plus mr-2"></i>Add Rec Report</button>
                        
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
                                    <th>Address of site</th>
                                    <th>Approval Stage</th>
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
                        <h5 class="modal-title" id="staticBackdropLabel">Add Rec Report</h5>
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
                                        <label class="font-weight-bold text-dark">1.Details of client *</label>
                                        <div class="form-row mb-1">
                                            <div class="col-12">
                                                <table class="table table-striped table-bordered table-sm small"
                                                    id="tableorder">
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
                                                                <button id="addRowButton"
                                                                    class="btn btn-outline-secondary btn-sm fa-pull-right px-2">Add
                                                                    New Row</button>
                                                            </td>
                                                        </tr>
                                                    </tfoot>
                                                </table>
                                            </div>
                                        </div>
                                        <div class="form-row mb-1">
                                            <div class="col-6">
                                                <label class="small font-weight-bold text-dark">Company Name*</label>
                                                <input type="text" class="form-control form-control-sm" placeholder=""
                                                    name="companyname" id="companyname" required>
                                            </div>
                                            <div class="col-6">
                                                <label class="small font-weight-bold text-dark">Fax No*</label>
                                                <input type="text" class="form-control form-control-sm" placeholder=""
                                                    name="faxno" id="faxno" required>
                                            </div>
                                        </div>
                                        <div class="form-row mb-1">
                                            <div class="col-12">
                                                <label class="small font-weight-bold text-dark">Address*</label>
                                                <textarea type="text" id="address" name="address"
                                                    class="form-control form-control-sm" required></textarea>
                                            </div>
                                        </div>
                                        <div class="form-row mb-1">
                                            <div class="col-6">
                                            <label class="font-weight-bold text-dark">2.Address of site *</label>
                                            <input type="text" class="form-control form-control-sm" placeholder="" name="siteaddress" id="siteaddress" required>
                                            </div>
                                            <div class="col-6">
                                                <label class="font-weight-bold text-dark">Tele No *</label>
                                                <input type="text" class="form-control form-control-sm" placeholder="" name="sitetelno" id="sitetelno" required>
                                                </div>
                                        </div>
                                        <div class="form-row mb-1">
                                            <div class="col-12">
                                                <label class="font-weight-bold text-dark">3.Details to be provided in a
                                                    sketch map of site (Sketch map to be provided in a
                                                    separate A 4 sheet.) *</label>
                                                <input class="form-control" type="file" id="attachment1"
                                                    name="attachment1" required>
                                            </div>
                                            <div class="col-12 mb-1 mr-4" style="margin-left: 5%">
                                                <label
                                                    class="font-weight-bold text-dark">a.&nbsp;&nbsp;&nbsp;&nbsp;Routes
                                                    to site and within site </label><br>
                                                <label
                                                    class="font-weight-bold text-dark">b.&nbsp;&nbsp;&nbsp;&nbsp;Perimeter
                                                    fence / walls </label><br>
                                                <label
                                                    class="font-weight-bold text-dark">c.&nbsp;&nbsp;&nbsp;&nbsp;Perimeter
                                                    lights </label><br>
                                                <label
                                                    class="font-weight-bold text-dark">d.&nbsp;&nbsp;&nbsp;&nbsp;Landscape
                                                    lights </label><br>
                                                <label
                                                    class="font-weight-bold text-dark">e.&nbsp;&nbsp;&nbsp;&nbsp;Location
                                                    of buildings to be marked and numbered </label><br>
                                                <label
                                                    class="font-weight-bold text-dark">f.&nbsp;&nbsp;&nbsp;&nbsp;Present
                                                    deployment of security officers to be marked in the sketch map
                                                </label><br>
                                                <label class="font-weight-bold text-dark">g.&nbsp;&nbsp;&nbsp;&nbsp;Any
                                                    others </label><br>

                                            </div>
                                        </div>
                                        <div class="form-row mb-1">
                                            <div class="col-12">
                                                <label class="font-weight-bold text-dark">4.Duties/tasks of SOs deployed at various locations: (To be given in point form in
                                                    a separate paper) *</label>
                                                <input class="form-control" type="file" id="attachment2"
                                                    name="attachment2" required>
                                            </div>
                                        </div>
                                        <div class="form-row mb-1">
                                            <div class="col-12">
                                                <label class="font-weight-bold text-dark">5.Whether security & the duties /tasks can be carried out with the present
                                                    deployment *</label>
                                                <select name="presentdeployment" id="presentdeployment" class="form-control form-control-sm" required>
                                                    <option value="">Select</option>
                                                    <option value="Yes">Yes</option>
                                                    <option value="No">No</option>
                                                </select>
                                            </div>
                                        </div>
                                        <div class="form-row mb-1">
                                            <div class="col-12">
                                                <label class="font-weight-bold text-dark">6.If a requirement exists to deploy additional strengths, state number, rank wise.
                                                    (Mark in the sketch map additional strengths required at locations concerned) *</label>
                                                <input class="form-control" type="file" id="attachment3"
                                                    name="attachment3" required>
                                            </div>
                                        </div>
                                        <div class="form-row mb-1">
                                            <div class="col-6">
                                                <label class="font-weight-bold text-dark">7.State any threats
                                                    anticipated *</label>
                                                <select name="threats" id="threats" class="form-control form-control-sm" required>
                                                    <option value="">Select</option>
                                                    <option value="Yes">Yes</option>
                                                    <option value="No">No</option>
                                                </select>
                                            </div>
                                            <div class="col-6">
                                                <label class="font-weight-bold text-dark">8.Whether resources
                                                    available in case of fire *</label>
                                                <select name="fire" id="fire" class="form-control form-control-sm" required>
                                                    <option value="">Select</option>
                                                    <option value="Yes">Yes</option>
                                                    <option value="No">No</option>
                                                </select>
                                            </div>
                                        </div>
                                        <div class="form-row mb-1">
                                            <div class="col-12">
                                                <label class="font-weight-bold text-dark">9.State whether
                                                    basic facilities are available for the security officers *</label>
                                                    <div class="col-12 mb-1 mr-4" style="margin-left: 5%">
                                                        <div class="row">
                                                            <div class="col-2">
                                                                <label class="small font-weight-bold text-dark">a.&nbsp;&nbsp;&nbsp;&nbsp;Accommadation </label>
                                                            </div>
                                                            <div class="col-10">
                                                                <input style="cursor: pointer" class="small" type="checkbox" id="accommadation" name="accommadation" value="1"><br>
                                                            </div>
                                                        </div>
                                                        <div class="row">
                                                            <div class="col-2">
                                                                <label class="small font-weight-bold text-dark">b.&nbsp;&nbsp;&nbsp;&nbsp;Water and lights</label>
                                                            </div>
                                                            <div class="col-10">
                                                                <input style="cursor: pointer" class="small" type="checkbox" id="waterandlight" name="waterandlight" value="1"><br>
                                                            </div>
                                                        </div>
                                                        <div class="row">
                                                            <div class="col-2">
                                                                <label class="small font-weight-bold text-dark">c.&nbsp;&nbsp;&nbsp;&nbsp;Toilet facilities </label>
                                                            </div>
                                                            <div class="col-10">
                                                                <input style="cursor: pointer" class="small" type="checkbox" id="toiletfacilities" name="toiletfacilities" value="1"><br>
                                                            </div>
                                                        </div>
                                                        <div class="row">
                                                            <div class="col-2">
                                                                <label class="small font-weight-bold text-dark">d.&nbsp;&nbsp;&nbsp;&nbsp;Food </label>
                                                            </div>
                                                            <div class="col-10">
                                                                <input style="cursor: pointer" class="small" type="checkbox" id="food" name="food" value="1"><br>  
                                                            </div>
                                                        </div>                
                                                    </div>  
                                            </div>
                                        </div>
                                        <div class="form-row mb-1">
                                            <label class="font-weight-bold text-dark">10.Rank wise *</label>
                                            <table class="table table-striped table-bordered table-sm small"
                                            id="tableorder_rank_wise">
                                            <thead>
                                                <tr>
                                                    <th></th>
                                                    <th>Present rate rank wise</th>
                                                    <th>Proposed rate rank wise</th>
                                                    <th>Proposed pay rank wise</th>
                                                </tr>
                                            </thead>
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
                                                <textarea class="form-control" id="additionaldetails"
                                                    name="additionaldetails" ></textarea>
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
                                                <input type="text" class="form-control form-control-sm" id="investigationofficerdesignation"
                                                    name="investigationofficerdesignation" readonly>
                                            </div>
                                        </div>


                          
                                    <div class="form-group mt-3">
                                        <button type="button" name="action_button" id="action_button" class="btn btn-outline-primary btn-sm fa-pull-right px-4"><i class="fas fa-plus"></i>&nbsp;Create</button>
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
{{-- reject confirm and comment msg --}}
        <div class="modal fade" id="rejectModal" data-backdrop="static" data-keyboard="false" tabindex="-1"
        aria-labelledby="staticBackdropLabel" aria-hidden="true">
       <div class="modal-dialog modal-dialog-centered">
           <div class="modal-content">
               <div class="modal-header p-2">
                   <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                       <span aria-hidden="true">&times;</span>
                   </button>
               </div>
               <div class="modal-body">
                   <div class="row">
                       <div class="col text-center">
                           <h4 class="font-weight-normal">Are you sure you want to Reject this Record?</h4>
                       </div>
                   </div>
                   <div class="row">
                    <div class="col text-center">
                      <textarea class="form-control form-control-sm" id="rejectcomment" name="rejectcomment"></textarea>
                    </div>
                </div>
               </div>
               <div class="modal-footer p-2">
                   <button type="button" name="reject_ok_button" id="reject_ok_button" class="btn btn-danger px-3 btn-sm">OK</button>
                   <button type="button" class="btn btn-dark px-3 btn-sm" data-dismiss="modal">Cancel</button>
               </div>
           </div>
       </div>
   </div>


        <div class="modal fade" id="approveconfirmModal" data-backdrop="static" data-keyboard="false" tabindex="-1"
            aria-labelledby="staticBackdropLabel" aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered modal-xl">
                <div class="modal-content">
                    <div class="modal-header p-2">
                        <h5 class="modal-title" id="staticBackdropLabel">Approve Rec Report</h5>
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
                                    <label class="font-weight-bold text-dark">1.Details of client *</label>
                                    <div class="form-row mb-1">
                                        <div class="col-12">
                                            <table class="table table-striped table-bordered table-sm small"
                                                id="app_tableorder">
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
                                            <input type="text" class="form-control form-control-sm" placeholder=""
                                                name="app_companyname" id="app_companyname" required readonly>
                                        </div>
                                        <div class="col-6">
                                            <label class="small font-weight-bold text-dark">Fax No*</label>
                                            <input type="text" class="form-control form-control-sm" placeholder=""
                                                name="app_faxno" id="app_faxno" required readonly>
                                        </div>
                                    </div>
                                    <div class="form-row mb-1">
                                        <div class="col-12">
                                            <label class="small font-weight-bold text-dark">Address*</label>
                                            <textarea type="text" id="app_address" name="app_address"
                                                class="form-control form-control-sm" required readonly></textarea>
                                        </div>
                                    </div>
                                    <div class="form-row mb-1">
                                        <div class="col-6">
                                            <label class="font-weight-bold text-dark">2.Address of site *</label>
                                            <input type="text" class="form-control form-control-sm" placeholder=""
                                                name="app_siteaddress" id="app_siteaddress" required readonly>
                                        </div>
                                        <div class="col-6">
                                            <label class="font-weight-bold text-dark">Tele No *</label>
                                            <input type="text" class="form-control form-control-sm" placeholder=""
                                                name="app_sitetelno" id="app_sitetelno" required readonly>
                                        </div>
                                    </div>
                                    <div class="form-row mb-1">
                                        <div class="col-12">
                                            <label class="font-weight-bold text-dark">3.Details to be provided in a
                                                sketch map of site (Sketch map to be provided in a
                                                separate A 4 sheet.) *</label>
                                            <button type="button" class="btn btn-info btn-sm viewattachment" id="app_attachment1"
                                                name="app_attachment1"><i style="width: 4em;height: 2em;"
                                                    class="fas fa-file"></i> </button>
                                        </div>
                                        <div class="col-12 mb-1 mr-4" style="margin-left: 5%">
                                            <label class="font-weight-bold text-dark">a.&nbsp;&nbsp;&nbsp;&nbsp;Routes
                                                to site and within site </label><br>
                                            <label
                                                class="font-weight-bold text-dark">b.&nbsp;&nbsp;&nbsp;&nbsp;Perimeter
                                                fence / walls </label><br>
                                            <label
                                                class="font-weight-bold text-dark">c.&nbsp;&nbsp;&nbsp;&nbsp;Perimeter
                                                lights </label><br>
                                            <label
                                                class="font-weight-bold text-dark">d.&nbsp;&nbsp;&nbsp;&nbsp;Landscape
                                                lights </label><br>
                                            <label class="font-weight-bold text-dark">e.&nbsp;&nbsp;&nbsp;&nbsp;Location
                                                of buildings to be marked and numbered </label><br>
                                            <label class="font-weight-bold text-dark">f.&nbsp;&nbsp;&nbsp;&nbsp;Present
                                                deployment of security officers to be marked in the sketch map
                                            </label><br>
                                            <label class="font-weight-bold text-dark">g.&nbsp;&nbsp;&nbsp;&nbsp;Any
                                                others </label><br>

                                        </div>
                                    </div>
                                    <div class="form-row mb-1">
                                        <div class="col-12">
                                            <label class="font-weight-bold text-dark">4.Duties/tasks of SOs deployed at
                                                various locations: (To be given in point form in
                                                a separate paper) *</label>
                                            <button type="button" class="btn btn-info btn-sm viewattachment" id="app_attachment2"
                                                name="app_attachment2"><i style="width: 4em;height: 2em;"
                                                    class="fas fa-file"></i> </button>
                                        </div>
                                    </div>
                                    <div class="form-row mb-1">
                                        <div class="col-12">
                                            <label class="font-weight-bold text-dark">5.Whether security & the duties
                                                /tasks can be carried out with the present
                                                deployment *</label>
                                            <select name="app_presentdeployment" id="app_presentdeployment"
                                                class="form-control form-control-sm" style="pointer-events: none"
                                                required readonly>
                                                <option value="">Select</option>
                                                <option value="Yes">Yes</option>
                                                <option value="No">No</option>
                                            </select>
                                        </div>
                                    </div>
                                    <div class="form-row mb-1">
                                        <div class="col-12">
                                            <label class="font-weight-bold text-dark">6.If a requirement exists to
                                                deploy additional strengths, state number, rank wise.
                                                (Mark in the sketch map additional strengths required at locations
                                                concerned) *</label>
                                            <button type="button" class="btn btn-info btn-sm viewattachment" id="app_attachment3"
                                                name="app_attachment3"><i style="width: 4em;height: 2em;"
                                                    class="fas fa-file"></i> </button>
                                        </div>
                                    </div>
                                    <div class="form-row mb-1">
                                        <div class="col-6">
                                            <label class="font-weight-bold text-dark">7.State any threats
                                                anticipated *</label>
                                            <select name="app_threats" id="app_threats"
                                                class="form-control form-control-sm" style="pointer-events: none"
                                                required readonly>
                                                <option value="">Select</option>
                                                <option value="Yes">Yes</option>
                                                <option value="No">No</option>
                                            </select>
                                        </div>
                                        <div class="col-6">
                                            <label class="font-weight-bold text-dark">8.Whether resources
                                                available in case of fire *</label>
                                            <select name="app_fire" id="app_fire" class="form-control form-control-sm"
                                                style="pointer-events: none" required readonly>
                                                <option value="">Select</option>
                                                <option value="Yes">Yes</option>
                                                <option value="No">No</option>
                                            </select>
                                        </div>
                                    </div>
                                    <div class="form-row mb-1">
                                        <div class="col-12">
                                            <label class="font-weight-bold text-dark">9.State whether
                                                basic facilities are available for the security officers *</label>
                                            <div class="col-12 mb-1 mr-4" style="margin-left: 5%">
                                                <div class="row">
                                                    <div class="col-2">
                                                        <label
                                                    class="small font-weight-bold text-dark">a.&nbsp;&nbsp;&nbsp;&nbsp;Accommadation
                                                </label>
                                                    </div>
                                                    <div class="col-10">
                                                        <input class="small" type="checkbox" id="app_accommadation"
                                                        name="app_accommadation" value="1" style="pointer-events: none"
                                                        readonly><br>
                                                    </div>
                                                </div>
                                                <div class="row">
                                                    <div class="col-2">
                                                        <label
                                                        class="small font-weight-bold text-dark">b.&nbsp;&nbsp;&nbsp;&nbsp;Water
                                                        and lights</label>
                                                    </div>
                                                    <div class="col-10">
                                                        <input class="small" type="checkbox" id="app_waterandlight"
                                                        name="app_waterandlight" value="1" style="pointer-events: none"
                                                        readonly><br>
                                                    </div>
                                                </div>
                                                <div class="row">
                                                    <div class="col-2">
                                                        <label
                                                        class="small font-weight-bold text-dark">c.&nbsp;&nbsp;&nbsp;&nbsp;Toilet
                                                        facilities </label>
                                                    </div>
                                                    <div class="col-10">
                                                        <input class="small" type="checkbox" id="app_toiletfacilities"
                                                        name="app_toiletfacilities" value="1" style="pointer-events: none"
                                                        readonly><br>
                                                    </div>
                                                </div>
                                                <div class="row">
                                                    <div class="col-2">
                                                        <label
                                                        class="small font-weight-bold text-dark">d.&nbsp;&nbsp;&nbsp;&nbsp;Food
                                                    </label>
                                                    </div>
                                                    <div class="col-10">
                                                        <input class="small" type="checkbox" id="app_food" name="app_food"
                                                        value="1" style="pointer-events: none" readonly><br>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="form-row mb-1">
                                        <label class="font-weight-bold text-dark">10.Rank wise *</label>
                                        <table class="table table-striped table-bordered table-sm small"
                                            id="app_tableorder_rank_wise">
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
                                            <label class="font-weight-bold text-dark">11.Any additional information
                                                deemed necessary *</label>
                                            <textarea class="form-control" id="app_additionaldetails"
                                                name="app_additionaldetails" readonly></textarea>
                                        </div>
                                    </div>
                                    <div class="form-row mb-1">
                                        <div class="col-6">
                                            <label class="font-weight-bold text-dark">12.Name of Investigation Officer
                                                *</label>
                                            <select name="app_investigationofficername"
                                                id="app_investigationofficername" class="form-control form-control-sm"
                                                style="pointer-events: none" required readonly>
                                                <option value="">Select Officer</option>

                                            </select>
                                        </div>
                                        <div class="col-6">
                                            <label class="font-weight-bold text-dark">12.Designation *</label>
                                            <input type="text" class="form-control form-control-sm"
                                                id="app_investigationofficerdesignation"
                                                name="app_investigationofficerdesignation" readonly>
                                        </div>
                                    </div>

                                    <input type="hidden" name="app_hidden_id" id="app_hidden_id" />
                                    <input type="hidden" name="app_level" id="app_level" value="1" />

                                </form>
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer p-2">
                        <button type="button" name="approve_button" id="approve_button"
                            class="btn btn-warning px-3 btn-sm">Approve</button>
                        <button type="button" name="reject_button" id="reject_button" class="btn btn-dark px-3 btn-sm"
                            data-dismiss="modal">Reject</button>
                    </div>
                </div>
            </div>
        </div>

        <div class="modal fade" id="viewModal" data-backdrop="static" data-keyboard="false" tabindex="-1"
        aria-labelledby="staticBackdropLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-xl">
            <div class="modal-content">
                <div class="modal-header p-2">
                    <h5 class="modal-title" id="staticBackdropLabel">View Rec Report</h5>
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
                                <label class="font-weight-bold text-dark">1.Details of client *</label>
                                <div class="form-row mb-1">
                                    <div class="col-12">
                                        <table class="table table-striped table-bordered table-sm small"
                                            id="view_tableorder">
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
                                        <input type="text" class="form-control form-control-sm" placeholder=""
                                            name="view_companyname" id="view_companyname" required readonly>
                                    </div>
                                    <div class="col-6">
                                        <label class="small font-weight-bold text-dark">Fax No*</label>
                                        <input type="text" class="form-control form-control-sm" placeholder=""
                                            name="view_faxno" id="view_faxno" required readonly>
                                    </div>
                                </div>
                                <div class="form-row mb-1">
                                    <div class="col-12">
                                        <label class="small font-weight-bold text-dark">Address*</label>
                                        <textarea type="text" id="view_address" name="view_address"
                                            class="form-control form-control-sm" required readonly></textarea>
                                    </div>
                                </div>
                                <div class="form-row mb-1">
                                    <div class="col-6">
                                        <label class="font-weight-bold text-dark">2.Address of site *</label>
                                        <input type="text" class="form-control form-control-sm" placeholder=""
                                            name="view_siteaddress" id="view_siteaddress" required readonly>
                                    </div>
                                    <div class="col-6">
                                        <label class="font-weight-bold text-dark">Tele No *</label>
                                        <input type="text" class="form-control form-control-sm" placeholder=""
                                            name="view_sitetelno" id="view_sitetelno" required readonly>
                                    </div>
                                </div>
                                <div class="form-row mb-1">
                                    <div class="col-12">
                                        <label class="font-weight-bold text-dark">3.Details to be provided in a
                                            sketch map of site (Sketch map to be provided in a
                                            separate A 4 sheet.) *</label>
                                        <button type="button" class="btn btn-info btn-sm viewattachment" id="view_attachment1"
                                            name="view_attachment1"><i style="width: 4em;height: 2em;"
                                                class="fas fa-file"></i> </button>
                                    </div>
                                    <div class="col-12 mb-1 mr-4" style="margin-left: 5%">
                                        <label class="font-weight-bold text-dark">a.&nbsp;&nbsp;&nbsp;&nbsp;Routes
                                            to site and within site </label><br>
                                        <label
                                            class="font-weight-bold text-dark">b.&nbsp;&nbsp;&nbsp;&nbsp;Perimeter
                                            fence / walls </label><br>
                                        <label
                                            class="font-weight-bold text-dark">c.&nbsp;&nbsp;&nbsp;&nbsp;Perimeter
                                            lights </label><br>
                                        <label
                                            class="font-weight-bold text-dark">d.&nbsp;&nbsp;&nbsp;&nbsp;Landscape
                                            lights </label><br>
                                        <label class="font-weight-bold text-dark">e.&nbsp;&nbsp;&nbsp;&nbsp;Location
                                            of buildings to be marked and numbered </label><br>
                                        <label class="font-weight-bold text-dark">f.&nbsp;&nbsp;&nbsp;&nbsp;Present
                                            deployment of security officers to be marked in the sketch map
                                        </label><br>
                                        <label class="font-weight-bold text-dark">g.&nbsp;&nbsp;&nbsp;&nbsp;Any
                                            others </label><br>

                                    </div>
                                </div>
                                <div class="form-row mb-1">
                                    <div class="col-12">
                                        <label class="font-weight-bold text-dark">4.Duties/tasks of SOs deployed at
                                            various locations: (To be given in point form in
                                            a separate paper) *</label>
                                        <button type="button" class="btn btn-info btn-sm viewattachment" id="view_attachment2"
                                            name="view_attachment2"><i style="width: 4em;height: 2em;"
                                                class="fas fa-file"></i> </button>
                                    </div>
                                </div>
                                <div class="form-row mb-1">
                                    <div class="col-12">
                                        <label class="font-weight-bold text-dark">5.Whether security & the duties
                                            /tasks can be carried out with the present
                                            deployment *</label>
                                        <select name="view_presentdeployment" id="view_presentdeployment"
                                            class="form-control form-control-sm" style="pointer-events: none"
                                            required readonly>
                                            <option value="">Select</option>
                                            <option value="Yes">Yes</option>
                                            <option value="No">No</option>
                                        </select>
                                    </div>
                                </div>
                                <div class="form-row mb-1">
                                    <div class="col-12">
                                        <label class="font-weight-bold text-dark">6.If a requirement exists to
                                            deploy additional strengths, state number, rank wise.
                                            (Mark in the sketch map additional strengths required at locations
                                            concerned) *</label>
                                        <button type="button" class="btn btn-info btn-sm viewattachment" id="view_attachment3"
                                            name="view_attachment3"><i style="width: 4em;height: 2em;"
                                                class="fas fa-file"></i> </button>
                                    </div>
                                </div>
                                <div class="form-row mb-1">
                                    <div class="col-6">
                                        <label class="font-weight-bold text-dark">7.State any threats
                                            anticipated *</label>
                                        <select name="view_threats" id="view_threats"
                                            class="form-control form-control-sm" style="pointer-events: none"
                                            required readonly>
                                            <option value="">Select</option>
                                            <option value="Yes">Yes</option>
                                            <option value="No">No</option>
                                        </select>
                                    </div>
                                    <div class="col-6">
                                        <label class="font-weight-bold text-dark">8.Whether resources
                                            available in case of fire *</label>
                                        <select name="view_fire" id="view_fire" class="form-control form-control-sm"
                                            style="pointer-events: none" required readonly>
                                            <option value="">Select</option>
                                            <option value="Yes">Yes</option>
                                            <option value="No">No</option>
                                        </select>
                                    </div>
                                </div>
                                <div class="form-row mb-1">
                                    <div class="col-12">
                                        <label class="font-weight-bold text-dark">9.State whether
                                            basic facilities are available for the security officers *</label>
                                        <div class="col-12 mb-1 mr-4" style="margin-left: 5%">
                                            <div class="row">
                                                <div class="col-2">
                                                    <label
                                                    class="small font-weight-bold text-dark">a.&nbsp;&nbsp;&nbsp;&nbsp;Accommadation
                                                </label>
                                                </div>
                                                <div class="col-10">
                                                    <input class="small" type="checkbox" id="view_accommadation"
                                                name="view_accommadation" value="1" style="pointer-events: none"
                                                readonly><br>
                                                </div>
                                            </div>
                                            <div class="row">
                                                <div class="col-2">
                                                    <label
                                                class="small font-weight-bold text-dark">b.&nbsp;&nbsp;&nbsp;&nbsp;Water
                                                and lights</label>
                                                </div>
                                                <div class="col-10">
                                                    <input class="small" type="checkbox" id="view_waterandlight"
                                                    name="view_waterandlight" value="1" style="pointer-events: none"
                                                    readonly><br>
                                                </div>
                                            </div>
                                            <div class="row">
                                                <div class="col-2">
                                                    <label
                                                class="small font-weight-bold text-dark">c.&nbsp;&nbsp;&nbsp;&nbsp;Toilet
                                                facilities </label>
                                                </div>
                                                <div class="col-10">
                                                    <input class="small" type="checkbox" id="view_toiletfacilities"
                                                    name="view_toiletfacilities" value="1" style="pointer-events: none"
                                                    readonly><br>
                                                </div>
                                            </div>
                                            <div class="row">
                                                <div class="col-2">
                                                    <label
                                                    class="small font-weight-bold text-dark">d.&nbsp;&nbsp;&nbsp;&nbsp;Food
                                                </label>
                                                </div>
                                                <div class="col-10">
                                                    <input class="small" type="checkbox" id="view_food" name="view_food"
                                                    value="1" style="pointer-events: none" readonly><br>
                                                </div>
                                            </div> 
                                        </div>
                                    </div>
                                </div>
                                <div class="form-row mb-1">
                                    <label class="font-weight-bold text-dark">10.Rank wise *</label>
                                    <table class="table table-striped table-bordered table-sm small"
                                        id="view_tableorder_rank_wise">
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
                                        <label class="font-weight-bold text-dark">11.Any additional information
                                            deemed necessary *</label>
                                        <textarea class="form-control" id="view_additionaldetails"
                                            name="view_additionaldetails" readonly></textarea>
                                    </div>
                                </div>
                                <div class="form-row mb-1">
                                    <div class="col-6">
                                        <label class="font-weight-bold text-dark">12.Name of Investigation Officer
                                            *</label>
                                        <select name="view_investigationofficername"
                                            id="view_investigationofficername" class="form-control form-control-sm"
                                            style="pointer-events: none" required readonly>
                                            <option value="">Select Officer</option>

                                        </select>
                                    </div>
                                    <div class="col-6">
                                        <label class="font-weight-bold text-dark">12.Designation *</label>
                                        <input type="text" class="form-control form-control-sm"
                                            id="view_investigationofficerdesignation"
                                            name="view_investigationofficerdesignation" readonly>
                                    </div>
                                </div>

                                <input type="hidden" name="view_hidden_id" id="view_hidden_id" />

                            </form>
                        </div>
                    </div>
                </div>
                <div class="modal-footer p-2">
                    <button type="button" name="print_button" id="print_button"
                        class="btn btn-warning px-3 btn-sm">Print</button>
                </div>
            </div>
        </div>
    </div>

        


        <!-- Modal Area End -->
    </main>

@endsection


@section('script')

    <script>
        $(document).ready(function(){
        

            $("#newbusness_link").addClass('navbtnactive');
            $('#security_menu_link').addClass('active');

        // console.log(scripturl);

            $('#dataTable').DataTable({
                processing: true,
                serverSide: true,
                ajax: {
                url: scripturl + '/Security/recreportlist.php',

                type: "POST", // you can use GET
                // data: {
                //     },

            },
                columns: [
                    { data: 'id', name: 'id' },
                    { data: 'address_of_site', name: 'address_of_site' },
                    {
                    data: 'approve_status',
                    name: 'approve_status',
                    className: 'text-dark',
                    render: function (data, type, row) {
                        if (row.approve_01 == 1 && row.approve_02==0 && data==0) {
                            return '<i style="color:#f4a100" class="fas fa-level-up-alt"></i>&nbsp;&nbsp 2nd Approvel';
                        } else if (row.approve_02 == 1 && data==0) {
                            return '<i style="color:#00cfd5" class="fas fa-level-up-alt"></i>&nbsp;&nbsp 3rd Approvel';
                        } else if(row.approve_03==1 && data==1) {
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

                            if (full['approve_03']==1) {
                                    button += ' <button name="view" id="' + full['id'] + '" class="view btn btn-outline-secondary btn-sm" type="submit"><i class="fas fa-eye"></i></button>';      
                            }

                        if (editcheck) {
                            if (full['approve_status']==0) {
                                    button += ' <button name="edit" id="' + full['id'] + '" class="edit btn btn-outline-primary btn-sm" type="submit"><i class="fas fa-pencil-alt"></i></button>';                      
                        }
                    }
                        if (statuscheck) {
                                if (full['status'] == 1) {
                                    button += ' <a href="recreportstatus/' + full['id'] + '/2 " onclick="return deactive_confirm()" target="_self" class="btn btn-outline-success btn-sm mr-1 "><i class="fas fa-check"></i></a>';
                                } else {
                                    button += '&nbsp;<a href="recreportstatus/' + full['id'] + '/1 "  onclick="return active_confirm()" target="_self" class="btn btn-outline-warning btn-sm mr-1 "><i class="fas fa-times"></i></a>';
                                }
                        }
                        if (deletecheck) {
                            button += ' <button name="delete" id="' + full['id'] + '" class="delete btn btn-outline-danger btn-sm"><i class="far fa-trash-alt"></i></button>';
                        }

                        return button;
                    }
                }
                ],
                "bDestroy": true,
                "order": [
                    [0, "desc"]
                ]
            });
           

            $('#create_record').click(function(){
                $('.modal-title').text('Add New Rec Report');
                $('#action_button').html('Create');
                $('#action').val('Add');
                $('#form_result').html('');
                $('#formTitle')[0].reset();

                $('#attachment1').prop('required', true);
                $('#attachment2').prop('required', true);
                $('#attachment3').prop('required', true);

                $('#formModal').modal('show');
            });

            $("#action_button").click(function () {
                if (!$("#formTitle")[0].checkValidity()) {
                // If the form is invalid, submit it. The form won't actually submit;
                // this will just cause the browser to display the native HTML5 error messages.
                $("#submitBtn").click();
            } else {
                // $('#formsubmit').prop('disabled', true).html(
                    // '<i class="fas fa-circle-notch fa-spin mr-2"></i> Create Order');

                    if ($('#action').val() == 'Add') {
                        action_url = "{{ route('recreportinsert') }}";
                    }
                    if ($('#action').val() == 'Edit') {
                        action_url = "{{ route('recreportupdate') }}";
                    }

                    var rowDataArray1 = [];
                    var rowDataArray2 = [];
                    var error = false;

                    $('#tableorderlist tr').each(function () {

                    var rowData = {
                                officer: $(this).find("[name='officername']").val(),
                                appoinment: $(this).find("[name='appointment']").val(),
                                contact: $(this).find("[name='contact']").val(),            
                            };
                            rowDataArray1.push(rowData);
                        });

                    $('#tableorderlist_rank_wise tr').each(function () {

                    var rowData = {
                        presentrate_rank_wise: $(this).find("[name='presentrate_rank_wise']").val().replace(/,/g, ''),
                        proposedrate_rank_wise: $(this).find("[name='proposedrate_rank_wise']").val().replace(/,/g, ''),
                        proposed_pay_rank_wise: $(this).find("[name='proposed_pay_rank_wise']").val().replace(/,/g, ''),    
                        job_title: $(this).find("[name='job_title']").text(),              
                            };
                            rowDataArray2.push(rowData);
                    });

                            var companyname = $('#companyname').val();
                            var faxno = $('#faxno').val();
                            var address = $('#address').val();
                            var siteaddress = $('#siteaddress').val();
                            var sitetelno = $('#sitetelno').val();
                            var presentdeployment = $('#presentdeployment').val();
                            var threats = $('#threats').val();
                            var fire = $('#fire').val();
                            var accommadation = $('#accommadation').prop('checked') ? 1 : 0;
                            var waterandlight = $('#waterandlight').prop('checked') ? 1 : 0;
                            var toiletfacilities = $('#toiletfacilities').prop('checked') ? 1 : 0;
                            var food = $('#food').prop('checked') ? 1 : 0;

                            var additionaldetails = $('#additionaldetails').val();
                            var investigationofficername = $('#investigationofficername').val();
                            var investigationofficerdesignation = $('#investigationofficerdesignation').val();
                            var hidden_id = $('#hidden_id').val();
                            // console.log(companyname,faxno,address,siteaddress,sitetelno,presentdeployment,threats,fire,accommadation,waterandlight,toiletfacilities,food,additionaldetails,investigationofficername,investigationofficerdesignation,hidden_id);
                            // console.log(rowDataArray1);
                            // console.log(rowDataArray2);
                            $.ajax({
                                method: "POST",
                                dataType: "json",
                                data: {
                                    _token: '{{ csrf_token() }}',
                                    DataArray1: rowDataArray1,
                                    DataArray2: rowDataArray2,
                                    companyname: companyname,
                                    faxno: faxno,
                                    address: address,
                                    siteaddress: siteaddress,
                                    sitetelno: sitetelno,
                                    presentdeployment: presentdeployment,
                                    threats: threats,
                                    fire: fire,
                                    accommadation: accommadation,
                                    waterandlight:waterandlight,
                                    toiletfacilities: toiletfacilities,
                                    food: food,
                                    additionaldetails: additionaldetails,
                                    investigationofficername: investigationofficername,
                                    investigationofficerdesignation:investigationofficerdesignation,
                                    hidden_id:hidden_id,

                                },
                                url: action_url,
                                success: function (data) { //alert(data);
                                    var html = '';
                                    if (data.errors) {
                                        html = '<div class="alert alert-danger">';
                                        for (var count = 0; count < data.errors.length; count++) {
                                            html += '<p>' + data.errors[count] + '</p>';
                                        }
                                        html += '</div>';
                                    }
                                    if (data.success) {
                                        uploadAttachment(data.insertID);
                                        html = '<div class="alert alert-success">' + data.success +
                                            '</div>';
                                        // $('#formTitle')[0].reset();
                                        //$('#titletable').DataTable().ajax.reload();
                                        // window.location.reload(); // Use window.location.reload()
                                    }

                                    $('#form_result').html(html);
                                    // resetfield();

                                }
                            });

                        }
        });

            // edit function
            $(document).on('click', '.edit', function () {
                var id = $(this).attr('id');

                $('#attachment1').prop('required', false);
                $('#attachment2').prop('required', false);
                $('#attachment3').prop('required', false);
               
                $('#form_result').html('');
                $.ajaxSetup({
                        headers: {
                            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                        }
                    })

                $.ajax({
                    url: '{!! route("recreportedit") !!}',
                        type: 'POST',
                        dataType: "json",
                        data: {id: id },
                    success: function (data) {
                        $('#companyname').val(data.result.mainData.company_name);
                        $('#faxno').val(data.result.mainData.fax_no);
                        $('#address').val(data.result.mainData.address);
                        $('#siteaddress').val(data.result.mainData.address_of_site);
                        $('#sitetelno').val(data.result.mainData.tel_no);
                        $('#presentdeployment').val(data.result.mainData.present_deployment);
                        $('#threats').val(data.result.mainData.threats);
                        $('#fire').val(data.result.mainData.available_fire_resources);

                        var accommodation = data.result.mainData.accommadation == 1 ? true : false;
                        var waterandlight = data.result.mainData.waterandlight == 1 ? true : false;
                        var toiletfacilities = data.result.mainData.toiletfacilities == 1 ? true : false;
                        var food = data.result.mainData.food == 1 ? true : false;

                        // Now, you can set the checkboxes based on these values
                        $('#accommadation').prop('checked', accommodation);
                        $('#waterandlight').prop('checked', waterandlight);
                        $('#toiletfacilities').prop('checked', toiletfacilities);
                        $('#food').prop('checked', food);

                        $('#additionaldetails').val(data.result.mainData.additionaldetails);

                        var empid = data.result.mainData.empid;
                        var empname = (data.result.mainData.service_no+"-"+data.result.mainData.emp_name_with_initial);
                        var newOption = new Option(empname, empid, true, true);
                        $('#investigationofficername').append(newOption).trigger('change');
                        $('#investigationofficerdesignation').val(data.result.mainData.investigationofficerdesignation);


                        $('#tableorderlist').html(data.result.requestdata1);
                        $('#tableorderlist_rank_wise').html(data.result.requestdata2);

                        $('#hidden_id').val(id);
                        $('.modal-title').text('Edit Rec Report');
                        $('#action_button').html('Edit');
                        $('#action').val('Edit');
                        $('#formModal').modal('show');
                    }
                })
            });

            var user_id;

            $(document).on('click', '.delete', function () {
                user_id = $(this).attr('id');
                $('#confirmModal').modal('show');
            });
          
            $('#ok_button').click(function () {
                $.ajaxSetup({
                        headers: {
                            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                        }
                    })
                $.ajax({
                    url: '{!! route("recreportdelete") !!}',
                        type: 'POST',
                        dataType: "json",
                        data: {id: user_id },
                    beforeSend: function () {
                        $('#ok_button').text('Deleting...');
                    },
                    success: function (data) {//alert(data);
                        setTimeout(function () {
                            $('#confirmModal').modal('hide');
                            $('#dataTable').DataTable().ajax.reload();
                            alert('Data Deleted');
                        }, 2000);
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
                    url: '{!! route("recreportapprovel_details") !!}',
                        type: 'POST',
                        dataType: "json",
                        data: {id: id_approve },
                    success: function (data) {
                        $('#app_companyname').val(data.result.mainData.company_name);
                        $('#app_faxno').val(data.result.mainData.fax_no);
                        $('#app_address').val(data.result.mainData.address);
                        $('#app_siteaddress').val(data.result.mainData.address_of_site);
                        $('#app_sitetelno').val(data.result.mainData.tel_no);
                        $('#app_presentdeployment').val(data.result.mainData.present_deployment);
                        $('#app_threats').val(data.result.mainData.threats);
                        $('#app_fire').val(data.result.mainData.available_fire_resources);

                        var accommodation = data.result.mainData.accommadation == 1 ? true : false;
                        var waterandlight = data.result.mainData.waterandlight == 1 ? true : false;
                        var toiletfacilities = data.result.mainData.toiletfacilities == 1 ? true : false;
                        var food = data.result.mainData.food == 1 ? true : false;

                        // Now, you can set the checkboxes based on these values
                        $('#app_accommadation').prop('checked', accommodation);
                        $('#app_waterandlight').prop('checked', waterandlight);
                        $('#app_toiletfacilities').prop('checked', toiletfacilities);
                        $('#app_food').prop('checked', food);

                        $('#app_additionaldetails').val(data.result.mainData.additionaldetails);

                        var empid = data.result.mainData.empid;
                        var empname = (data.result.mainData.service_no+"-"+data.result.mainData.emp_name_with_initial);
                        var newOption = new Option(empname, empid, true, true);
                        $('#app_investigationofficername').append(newOption).trigger('change');
                        $('#app_investigationofficerdesignation').val(data.result.mainData.investigationofficerdesignation);

                        $('#app_tableorderlist').html(data.result.requestdata1);
                        $('#app_tableorderlist_rank_wise').html(data.result.requestdata2);

                        $('#app_attachment1').val(data.result.mainData.attachment1);
                        $('#app_attachment2').val(data.result.mainData.attachment2);
                        $('#app_attachment3').val(data.result.mainData.attachment3);

                        $('#app_hidden_id').val(id_approve);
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
                    url: '{!! route("recreportapprovel_details") !!}',
                        type: 'POST',
                        dataType: "json",
                        data: {id: id_approve },
                    success: function (data) {
                        $('#app_companyname').val(data.result.mainData.company_name);
                        $('#app_faxno').val(data.result.mainData.fax_no);
                        $('#app_address').val(data.result.mainData.address);
                        $('#app_siteaddress').val(data.result.mainData.address_of_site);
                        $('#app_sitetelno').val(data.result.mainData.tel_no);
                        $('#app_presentdeployment').val(data.result.mainData.present_deployment);
                        $('#app_threats').val(data.result.mainData.threats);
                        $('#app_fire').val(data.result.mainData.available_fire_resources);

                        var accommodation = data.result.mainData.accommadation == 1 ? true : false;
                        var waterandlight = data.result.mainData.waterandlight == 1 ? true : false;
                        var toiletfacilities = data.result.mainData.toiletfacilities == 1 ? true : false;
                        var food = data.result.mainData.food == 1 ? true : false;

                        // Now, you can set the checkboxes based on these values
                        $('#app_accommadation').prop('checked', accommodation);
                        $('#app_waterandlight').prop('checked', waterandlight);
                        $('#app_toiletfacilities').prop('checked', toiletfacilities);
                        $('#app_food').prop('checked', food);

                        $('#app_additionaldetails').val(data.result.mainData.additionaldetails);

                        var empid = data.result.mainData.empid;
                        var empname = (data.result.mainData.service_no+"-"+data.result.mainData.emp_name_with_initial);
                        var newOption = new Option(empname, empid, true, true);
                        $('#app_investigationofficername').append(newOption).trigger('change');
                        $('#app_investigationofficerdesignation').val(data.result.mainData.investigationofficerdesignation);

                        $('#app_tableorderlist').html(data.result.requestdata1);
                        $('#app_tableorderlist_rank_wise').html(data.result.requestdata2);

                        $('#app_attachment1').val(data.result.mainData.attachment1);
                        $('#app_attachment2').val(data.result.mainData.attachment2);
                        $('#app_attachment3').val(data.result.mainData.attachment3);

                        $('#app_hidden_id').val(id_approve);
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
                    url: '{!! route("recreportapprovel_details") !!}',
                        type: 'POST',
                        dataType: "json",
                        data: {id: id_approve },
                    success: function (data) {
                       $('#app_companyname').val(data.result.mainData.company_name);
                        $('#app_faxno').val(data.result.mainData.fax_no);
                        $('#app_address').val(data.result.mainData.address);
                        $('#app_siteaddress').val(data.result.mainData.address_of_site);
                        $('#app_sitetelno').val(data.result.mainData.tel_no);
                        $('#app_presentdeployment').val(data.result.mainData.present_deployment);
                        $('#app_threats').val(data.result.mainData.threats);
                        $('#app_fire').val(data.result.mainData.available_fire_resources);

                        var accommodation = data.result.mainData.accommadation == 1 ? true : false;
                        var waterandlight = data.result.mainData.waterandlight == 1 ? true : false;
                        var toiletfacilities = data.result.mainData.toiletfacilities == 1 ? true : false;
                        var food = data.result.mainData.food == 1 ? true : false;

                        // Now, you can set the checkboxes based on these values
                        $('#app_accommadation').prop('checked', accommodation);
                        $('#app_waterandlight').prop('checked', waterandlight);
                        $('#app_toiletfacilities').prop('checked', toiletfacilities);
                        $('#app_food').prop('checked', food);

                        $('#app_additionaldetails').val(data.result.mainData.additionaldetails);

                        var empid = data.result.mainData.empid;
                        var empname = (data.result.mainData.service_no+"-"+data.result.mainData.emp_name_with_initial);
                        var newOption = new Option(empname, empid, true, true);
                        $('#app_investigationofficername').append(newOption).trigger('change');
                        $('#app_investigationofficerdesignation').val(data.result.mainData.investigationofficerdesignation);

                        $('#app_tableorderlist').html(data.result.requestdata1);
                        $('#app_tableorderlist_rank_wise').html(data.result.requestdata2);

                        $('#app_attachment1').val(data.result.mainData.attachment1);
                        $('#app_attachment2').val(data.result.mainData.attachment2);
                        $('#app_attachment3').val(data.result.mainData.attachment3);

                        $('#app_hidden_id').val(id_approve);
                        $('#app_level').val('3');
                        $('#approveconfirmModal').modal('show');
                     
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
                    url: '{!! route("recreportapprove") !!}',
                        type: 'POST',
                        dataType: "json",
                        data: {id: id_hidden,
                            applevel: applevel },
                    success: function (data) {//alert(data);
                        setTimeout(function () {
                            $('#approveconfirmModal').modal('hide');
                            $('#dataTable').DataTable().ajax.reload();
                            alert('Data Approved');
                        }, 2000);
                        location.reload()
                    }
                })
            });

            // view
            $(document).on('click', '.view', function () {
                id_approve = $(this).attr('id');
                $.ajaxSetup({
                        headers: {
                            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                        }
                    })

                $.ajax({
                    url: '{!! route("recreportapprovel_details") !!}',
                        type: 'POST',
                        dataType: "json",
                        data: {id: id_approve },
                    success: function (data) {
                       $('#view_companyname').val(data.result.mainData.company_name);
                        $('#view_faxno').val(data.result.mainData.fax_no);
                        $('#view_address').val(data.result.mainData.address);
                        $('#view_siteaddress').val(data.result.mainData.address_of_site);
                        $('#view_sitetelno').val(data.result.mainData.tel_no);
                        $('#view_presentdeployment').val(data.result.mainData.present_deployment);
                        $('#view_threats').val(data.result.mainData.threats);
                        $('#view_fire').val(data.result.mainData.available_fire_resources);

                        var accommodation = data.result.mainData.accommadation == 1 ? true : false;
                        var waterandlight = data.result.mainData.waterandlight == 1 ? true : false;
                        var toiletfacilities = data.result.mainData.toiletfacilities == 1 ? true : false;
                        var food = data.result.mainData.food == 1 ? true : false;

                        // Now, you can set the checkboxes based on these values
                        $('#view_accommadation').prop('checked', accommodation);
                        $('#view_waterandlight').prop('checked', waterandlight);
                        $('#view_toiletfacilities').prop('checked', toiletfacilities);
                        $('#view_food').prop('checked', food);

                        $('#view_additionaldetails').val(data.result.mainData.additionaldetails);

                        var empid = data.result.mainData.empid;
                        var empname = (data.result.mainData.service_no+"-"+data.result.mainData.emp_name_with_initial);
                        var newOption = new Option(empname, empid, true, true);
                        $('#view_investigationofficername').append(newOption).trigger('change');
                        $('#view_investigationofficerdesignation').val(data.result.mainData.investigationofficerdesignation);

                        $('#view_tableorderlist').html(data.result.requestdata1);
                        $('#view_tableorderlist_rank_wise').html(data.result.requestdata2);

                        $('#view_attachment1').val(data.result.mainData.attachment1);
                        $('#view_attachment2').val(data.result.mainData.attachment2);
                        $('#view_attachment3').val(data.result.mainData.attachment3);
                        
                        $('#view_hidden_id').val(id_approve);
                        $('#viewModal').modal('show');
                     
                    }
                })

              
            });
  
        $(document).on('click', '#reject_button', function () {
                $('#rejectModal').modal('show');
            });
          
            $('#reject_ok_button').click(function () {
                var reject_id = $('#hidden_id').val();
                var reject_comment = $('#rejectcomment').val();
                $.ajaxSetup({
                        headers: {
                            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                        }
                    })
                    $.ajax({
               
                type: 'POST',
                dataType: "json",
                data: {
                    id: reject_id,
                    comment: reject_comment,
                },
                success: function (data) { //alert(data);
                    setTimeout(function () {
                        $('#approveconfirmModal').modal('hide');
                        $('#dataTable').DataTable().ajax.reload();
                        // alert('Data Rejected');
                    }, 2000);
                    location.reload()
                }
            })
            });
        });


        $.ajaxSetup({
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            }
        });

        $('#investigationofficername').select2({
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

          // employee other details get
          $('#investigationofficername').change(function () {
            var employee = $(this).val();
           
            $.ajaxSetup({
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                }
            })

            $.ajax({
                url: '{!! route("recreportgetempdetails") !!}',
                type: 'POST',
                dataType: "json",
                data: {
                    id: employee
                },
                success: function (data) {
                    $('#investigationofficerdesignation').val(data.result.designation).prop('disabled', false);
                }
            })
        });

        function deactive_confirm() {
        return confirm("Are you sure you want to deactive this?");
    }

    function active_confirm() {
        return confirm("Are you sure you want to active this?");
    }

    </script>
    <script>
        function productDelete(row) {
           $(row).closest('tr').remove();
       }
   
       $(document).ready(function() {
           var count = 1; 
           function addNewRow() {
               var newRow = '<tr>' +
                    '<td>' +
                   '<input style="width:100%;border: 1px solid #c5ccd6;" type="text" id="officername' + count + '" name="officername" required>' +
                   '</td>' +
                   '<td>' +
                   '<input style="width:100%;border: 1px solid #c5ccd6;" type="text" id="appointment' + count + '" name="appointment" required>' +
                   '</td>' +
                   '<td>' +
                   '<input style="width:100%;border: 1px solid #c5ccd6;" type="text" id="contact' + count + '" name="contact" required>' +
                   '</td>' +
                   '<td class="d-none">New ExistingData</td>' +
                   '<td><button type="button" onclick= "productDelete(this);" id="btnDeleterow" class=" btn btn-danger btn-sm "><i class="fas fa-trash-alt"></i></button></td>' +
                   '</tr>';
   
               $('#tableorder tbody').append(newRow);
               count++;
           }
   
           // Handle click event for the "Add New Row" button
           $('#addRowButton').on('click', function() {
               addNewRow();
               $('.input-integer').inputNumber({
               maxDecimalDigits: 2
           });
           $('.input-integer-decimal').inputNumber({
               maxDecimalDigits: 2,
               thousandSep: ''
           });
           });
       });
   
   // attachment upload
   function uploadAttachment(insertID) {

    var insertID = insertID;
    var formData = new FormData();
    formData.append('attachment1', $('#attachment1')[0].files[0]);
    formData.append('attachment2', $('#attachment2')[0].files[0]);
    formData.append('attachment3', $('#attachment3')[0].files[0]);
    formData.append('insertID', insertID);

    $.ajax({
        type: 'POST',
        url: '{!! route("recreportinsertattachment") !!}',
        data: formData,
        processData: false,
        contentType: false,
        success: function (response) {
            // $('#form_result').html(response.message);
            if (response.success) {
                window.location.reload();
            }
            // location.reload();
        },
    });
    }
   
       // download attachment
       $(document).on('click', '.viewattachment', function () {
            var filename = $(this).val();
            // console.log(filename);
            $.ajaxSetup({
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                }
            })

            $.ajax({
                url: '{!! route("recreportdownloadattachment") !!}',
                type: 'POST',
                dataType: "json",
                data: {
                    filename: filename
                },
                success: function (data) {
                    if (data.success) {
                        // Open the PDF URL in a new tab
                        window.open(data.url, '_blank');
                    } else {
                        console.log('Error opening the PDF.');
                    }
                },
                error: function () {
                    console.log('AJAX request failed.');
                }
            })


        });

        $('#print_button').click(function () {
        var id_hidden = $('#view_hidden_id').val();

        $.ajaxSetup({
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            }
        });

        $.ajax({
            url: '{!! route("recreportprint") !!}',
            type: 'POST',
            dataType: "json", // Set the response type to 'text' as you want to display the PDF in a new tab
            data: {
                id: id_hidden,

            },
            success: function (data) {
                var pdfBlob = base64toBlob(data.pdf, 'application/pdf');

                // Create a URL for the Blob
                var pdfUrl = URL.createObjectURL(pdfBlob);

                // Open a new window or tab and set its content to the PDF data
                var newTab = window.open();
                newTab.document.write('<html><body><embed width="100%" height="100%" type="application/pdf" src="' + pdfUrl + '"></body></html>');
            },
                error: function () {
                    console.log('PDF request failed.');
                }
            });
        });

        function base64toBlob(base64Data, contentType) {
            contentType = contentType || '';
            var sliceSize = 1024;
            var byteCharacters = atob(base64Data);
            var byteArrays = [];

            for (var offset = 0; offset < byteCharacters.length; offset += sliceSize) {
                var slice = byteCharacters.slice(offset, offset + sliceSize);
                var byteNumbers = new Array(slice.length);
                for (var i = 0; i < slice.length; i++) {
                    byteNumbers[i] = slice.charCodeAt(i);
                }
                var byteArray = new Uint8Array(byteNumbers);
                byteArrays.push(byteArray);
            }

            return new Blob(byteArrays, {
                type: contentType
            });
        }

           // Refresh the page
        //    $('#formModal').on('hidden.bs.modal', function () {
        //        location.reload();
        //    });
   
   </script>

@endsection
