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
                        <span>Client Attendance Approvel</span>
                    </h1>
                </div>
            </div>
        </div>
        <br>
        <div class="container-fluid">
            <div class="card">
                <div class="card-body p-0 p-2">
                    <form method="post" id="formTitle" class="form-horizontal">
                        <div class="row">
                                <div class="col-3">
                                    <label class="small font-weight-bold text-dark">Client*</label>
                                    <select name="customer" id="customer"
                                        class="form-control form-control-sm attendanceselect2" style="width: 100%;" required>
                                        <option value="">Select Client</option>
                                        @foreach($customers as $customer)
                                        <option value="{{$customer->id}}">{{$customer->name}}</option>
                                        @endforeach
                                    </select>
                                </div>
                                <div class="col-3">
                                    <label class="small font-weight-bold text-dark">Branch*</label>
                                    <select name="area" id="area" class="form-control form-control-sm attendanceselect2" style="width: 100%;"
                                        required>
                                        <option value="">Select Branch</option>
                                    </select>
                                </div>
                                <div class="col-3">
                                    <label class="small font-weight-bold text-dark">Month*</label>
                                    <input type="month" class="form-control form-control-sm" id="month" name="month">
                                </div>
                                <div class="col-3" style="padding-top: 30px;">
                                    <button type="button" id="serachbtn" class="btn btn-primary btn-sm px-4 fa-pull-right" ><i class="fas fa-search"></i>&nbsp;Search</button>
                                </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
        <br>
        <div class="container-fluid">
            <div class="card">
                <div class="card-body p-0 p-2">
                    <div class="row">
                        <div class="col-12 d-flex justify-content-end">
                        
                                    <button name="approve" id="approve" class=" btn btn-info btn-sm px-4" style="padding-right: 30px;"><i class="fas fa-check"></i>&nbsp;Approve</button>&nbsp;&nbsp;
          
                        </div>
                        <div class="col-12">
                            <hr class="border-dark">
                        </div>
                        <div class="col-12">
                            <div class="custom-control custom-checkbox ml-2 mb-2">
                                <input type="checkbox" class="custom-control-input checkallocate" id="selectAll">
                                <label class="custom-control-label" for="selectAll">Select All Records</label>
                            </div>
                            <div class="scrollbar pb-3" id="style-2">
                            <table class="table table-striped table-bordered table-sm small nowrap" id="dataTable" style="width:100%">
                                <thead>
                                    <tr>
                                        <th rowspan="2" ></th>
                                        <th rowspan="2" class="text-center">Employee Name</th>
                                        <th rowspan="2" class="text-center">EPF NO</th>
                                        <th rowspan="2" class="text-center">Service No</th>
                                        <th rowspan="2" class="text-center">Total Work Shifts</th>
                                        <th colspan="2" class="text-center">OIC</th>
                                        <th colspan="2" class="text-center">CSO</th>
                                        <th colspan="2" class="text-center">Armed Guard</th>
                                        <th colspan="2" class="text-center">SSO</th>
                                        <th colspan="2" class="text-center">JSO</th>
                                        <th colspan="2" class="text-center">LSO</th>
                                        <th rowspan="2" class="text-center">Client Approve Work Shifts</th>
                                        <th rowspan="2" class="text-center">Total Leave </th>
                                        <th rowspan="2" class="text-center" >Total Absent </th>
                                        <th rowspan="2" class="text-center">Total Special OT Hours</th>
                                        <th rowspan="2" class="text-center">Client Approve Special OT Hours</th>
                                        <th rowspan="2" class="text-center">Penalty Shifts Total</th>
                                        <th rowspan="2" class="text-center">Penalty Shifts Amount</th>
                                        <th class="d-none" rowspan="2" >Emp ID</th>
                                        <th class="d-none" rowspan="2" >Totalshift</th>
                                        <th class="d-none" rowspan="2" >request id</th>
                                    </tr>
                                    <tr>
                                        <th class="text-center">Shift</th>
                                        <th class="text-center">Extra OT</th>
                                        <th class="text-center">Shift</th>
                                        <th class="text-center">Extra OT</th>
                                        <th class="text-center">Shift</th>
                                        <th class="text-center">Extra OT</th>
                                        <th class="text-center">Shift</th>
                                        <th class="text-center">Extra OT</th>
                                        <th class="text-center">Shift</th>
                                        <th class="text-center">Extra OT</th>
                                        <th class="text-center">Shift</th>
                                        <th class="text-center">Extra OT</th>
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


     <div class="modal fade" id="approveconfirmModal" data-backdrop="static" data-keyboard="false" tabindex="-1"
     aria-labelledby="staticBackdropLabel" aria-hidden="true">
     <div class="modal-dialog modal-dialog-centered modal-md">
         <div class="modal-content">
             <div class="modal-header p-2">
                 <h5 class="modal-title" id="staticBackdropLabel">Approve Client Attendance Approvel </h5>
                 <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                     <span aria-hidden="true">&times;</span>
                 </button>
             </div>
             <div class="modal-body">
                <div class="row">
                    <div class="col text-center">
                        <h4 class="font-weight-normal">Are you sure you want to Approve this data?</h4>
                    </div>
                </div>
            </div>
             <div class="modal-footer p-2">
                 <button type="button" name="approve_button" id="approve_button"
                     class="btn btn-warning px-3 btn-sm">Approve</button>
                 <button type="button" class="btn btn-dark px-3 btn-sm" data-dismiss="modal">Cancel</button>
             </div>
         </div>
     </div>
 </div>


    </main>

@endsection


@section('script')

    <script>
        $(document).ready(function(){

          $('#security_menu_link').addClass('active');
           $("#clientattendanceapprovellink").addClass('navbtnactive');

           $('.attendanceselect2').select2();
           
           $('#serachbtn').click(function (e) {
                    e.preventDefault();
                    let branch = $('#area').val();
                    let month = $('#month').val();

                    $('#dataTable').DataTable({
                    "destroy": true,
                    "processing": true,
                    "serverSide": true,
                    ajax: {
                        url: scripturl + '/Security/attendanceclientapprovelist.php',
                        type: "POST",
                        data: {
                            'selectedbranch':branch, 
                           'selectedmonth':month
                        },

                    },
                    dom: "<'row'<'col-sm-5'B><'col-sm-2'l><'col-sm-5'f>>" + "<'row'<'col-sm-12'tr>>" + "<'row'<'col-sm-5'i><'col-sm-7'p>>",
                    responsive: true,
                    lengthMenu: [
                        [10, 25, 50, -1],
                        [10, 25, 50, 'All']
                    ],
                    "buttons": [{
                            extend: 'csv',
                            className: 'btn btn-success btn-sm',
                            title: 'Client Attendance Approvel',
                            text: '<i class="fas fa-file-csv mr-2"></i> CSV',
                        },
                        {
                            extend: 'print',
                            title: 'Client Attendance Approvel',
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
                        [10, "asc"]
                    ],
                    "columns": [
                        {
                        "data": null,
                        "orderable": false, 
                        "render": function (data, type,full) {
                            var checkbox='';
                                checkbox+= '<input type="checkbox" class="row-select-checkbox selectCheck removeIt">';
                            return checkbox;
                        }
                        },
                        {
                            "data": "empname",
                            "className": 'text-dark'
                        },
                        {
                            "data": "epfno",
                            "className": 'text-dark'
                        },
                        {
                            "data": "serviceno",
                            "className": 'text-dark'
                        },
                        {
                            "data": "total_work_days",
                            "className": 'text-dark'
                        },
                        {
                            "width": "70px",
                            "data": null,
                            "render": function (data, type,full) {
                                var inputfeild='';
                                inputfeild+= '<input type="number" step="any" class="form-control form-control-sm" id="oic_total'+data.serviceno+'" name="oic_total" onkeyup="calculateShifts('+data.serviceno+')" value="'+data.OIC_total+'">';
                                return inputfeild;
                            }
                        },
                        {
                            "width": "70px",
                            "data": null,
                            "render": function (data, type,full) {
                                var inputfeild='';
                                inputfeild+= '<input type="number" step="any" class="form-control form-control-sm" id="oic_total_extra_ot'+data.serviceno+'" name="oic_total_extra_ot" onkeyup="calculateextraot('+data.serviceno+')" value="'+data.OIC_special_ot_+'">';
                                return inputfeild;
                            }
                        },
                        {
                            "width": "70px",
                            "data": null,
                            "render": function (data, type,full) {
                                var inputfeild='';
                                inputfeild+= '<input type="number" step="any" class="form-control form-control-sm" id="cso_total'+data.serviceno+'" name="cso_total" onkeyup="calculateShifts('+data.serviceno+')" value="'+data.CSO_total+'">';
                                return inputfeild;
                            }
                        },
                        {
                            "width": "70px",
                            "data": null,
                            "render": function (data, type,full) {
                                var inputfeild='';
                                inputfeild+= '<input type="number" step="any" class="form-control form-control-sm" id="cso_total_extra_ot'+data.serviceno+'" name="cso_total_extra_ot" onkeyup="calculateextraot('+data.serviceno+')" value="'+data.CSO_special_ot_+'">';
                                return inputfeild;
                            }
                        },
                        {
                            "width": "70px",
                            "data": null,
                            "render": function (data, type,full) {
                                var inputfeild='';
                                inputfeild+= '<input type="number" step="any" class="form-control form-control-sm" id="guard_total'+data.serviceno+'" name="guard_total" onkeyup="calculateShifts('+data.serviceno+')" value="'+data.ArmedGuard_total+'">';
                                return inputfeild;
                            }
                        },
                        {
                            "width": "70px",
                            "data": null,
                            "render": function (data, type,full) {
                                var inputfeild='';
                                inputfeild+= '<input type="number" step="any" class="form-control form-control-sm" id="guard_total_extra_ot'+data.serviceno+'" name="guard_total_extra_ot" onkeyup="calculateextraot('+data.serviceno+')" value="'+data.ArmedGuard_special_ot_+'">';
                                return inputfeild;
                            }
                        },
                        {
                            "width": "70px",
                            "data": null,
                            "render": function (data, type,full) {
                                var inputfeild='';
                                inputfeild+= '<input type="number" step="any" class="form-control form-control-sm" id="sso_total'+data.serviceno+'" name="sso_total" onkeyup="calculateShifts('+data.serviceno+')" value="'+data.SSO_total+'">';
                                return inputfeild;
                            }
                        },
                        {
                            "width": "70px",
                            "data": null,
                            "render": function (data, type,full) {
                                var inputfeild='';
                                inputfeild+= '<input type="number" step="any" class="form-control form-control-sm" id="sso_total_extra_ot'+data.serviceno+'" name="sso_total_extra_ot" onkeyup="calculateextraot('+data.serviceno+')" value="'+data.SSO_special_ot_+'">';
                                return inputfeild;
                            }
                        },
                        {
                            "width": "70px",
                            "data": null,
                            "render": function (data, type,full) {
                                var inputfeild='';
                                inputfeild+= '<input type="number" step="any" class="form-control form-control-sm" id="jso_total'+data.serviceno+'" name="jso_total" onkeyup="calculateShifts('+data.serviceno+')" value="'+data.JSO_total+'">';
                                return inputfeild;
                            }
                        },
                        {
                            "width": "70px",
                            "data": null,
                            "render": function (data, type,full) {
                                var inputfeild='';
                                inputfeild+= '<input type="number" step="any" class="form-control form-control-sm" id="jso_total_extra_ot'+data.serviceno+'" name="jso_total_extra_ot" onkeyup="calculateextraot('+data.serviceno+')" value="'+data.JSO_special_ot_+'">';
                                return inputfeild;
                            }
                        },
                        {
                            "width": "70px",
                            "data": null,
                            "render": function (data, type,full) {
                                var inputfeild='';
                                inputfeild+= '<input type="number" step="any" class="form-control form-control-sm" id="lso_total'+data.serviceno+'" name="lso_total" onkeyup="calculateShifts('+data.serviceno+')" value="'+data.LSO_total+'">';
                                return inputfeild;
                            }
                        },
                        {
                            "width": "70px",
                            "data": null,
                            "render": function (data, type,full) {
                                var inputfeild='';
                                inputfeild+= '<input type="number" step="any" class="form-control form-control-sm" id="lso_total_extra_ot'+data.serviceno+'" name="lso_total_extra_ot" onkeyup="calculateextraot('+data.serviceno+')" value="'+data.LSO_special_ot_+'">';
                                return inputfeild;
                            }
                        },
                        {
                        "data": null,
                        "orderable": false, 
                        "render": function (data, type,full) {
                            var inputfeild='';
                            inputfeild+= '<input type="number" step="any" class="form-control form-control-sm" id="shiftcount'+data.serviceno+'" name="shiftcount" value="'+data.total_work_days+'" readonly>';
                            return inputfeild;
                        }
                        },
                        { className: 'text-dark', 
                           defaultContent: 0
                        },
                        { className: 'text-dark', 
                           defaultContent: 0
                        },
                        { 
                            "data": "total_special_ot_hours",
                            "className": 'text-dark'
                        },
                        {
                        "data": null,
                        "orderable": false, 
                        "render": function (data, type,full) {
                            var inputfeild='';
                            inputfeild+= '<input type="number" step="any" class="form-control form-control-sm" id="othours'+data.serviceno+'" name="othours" value="'+data.total_special_ot_hours+'" readonly>';
                            return inputfeild;
                        }
                        },
                        {
                        "data": null,
                        "orderable": false, 
                        "render": function (data, type,full) {
                            var inputfeild='';
                            inputfeild+= '<input type="number" step="any" class="form-control form-control-sm" id="paneltyshifts" name="paneltyshifts">';
                            return inputfeild;
                        }
                        },
                        {
                        "data": null,
                        "orderable": false, 
                        "render": function (data, type,full) {
                            var inputfeild='';
                            inputfeild+= '<input type="number" step="any" class="form-control form-control-sm" id="paneltyamount" name="paneltyamount">';
                            return inputfeild;
                        }
                        },
                        {
                            "data": "empid",
                            "className": 'd-none'
                        },
                        {
                            "data": "total_shift_hours",
                            "className": 'd-none'
                        },
                        {
                            "data": "clientrequestid",
                            "className": 'd-none'
                         
                        }
                    ],
                    drawCallback: function (settings) {
                        $('[data-toggle="tooltip"]').tooltip();
                    }
                });
                  
                });



            var selectedRowIdsapprove = [];

                $('#approve').click(function () {
                    selectedRowIdsapprove = [];

                    $('#dataTable tbody .selectCheck:checked').each(function () {
                        var rowData = $('#dataTable').DataTable().row($(this).closest('tr')).data();

                        var oictotal = $(this).closest('tr').find('input[name="oic_total"]').val();
                        var csototal = $(this).closest('tr').find('input[name="cso_total"]').val();
                        var guardtotal = $(this).closest('tr').find('input[name="guard_total"]').val();
                        var ssototal = $(this).closest('tr').find('input[name="sso_total"]').val();
                        var jsototal = $(this).closest('tr').find('input[name="jso_total"]').val();
                        var lsototal = $(this).closest('tr').find('input[name="lso_total"]').val();

                        var oicextra_ot = $(this).closest('tr').find('input[name="oic_total_extra_ot"]').val();
                        var csoextra_ot = $(this).closest('tr').find('input[name="cso_total_extra_ot"]').val();
                        var guardextra_ot = $(this).closest('tr').find('input[name="guard_total_extra_ot"]').val();
                        var ssoextra_ot = $(this).closest('tr').find('input[name="sso_total_extra_ot"]').val();
                        var jsoextra_ot = $(this).closest('tr').find('input[name="jso_total_extra_ot"]').val();
                        var lsoextra_ot = $(this).closest('tr').find('input[name="lso_total_extra_ot"]').val();



                        var shiftCount = $(this).closest('tr').find('input[name="shiftcount"]').val();
                         var otHours = $(this).closest('tr').find('input[name="othours"]').val();
                         var paneltyshifts = $(this).closest('tr').find('input[name="paneltyshifts"]').val();
                         var paneltyamount = $(this).closest('tr').find('input[name="paneltyamount"]').val();

                        selectedRowIdsapprove.push({
                            epfno: rowData.epfno,
                            serviceno: rowData.serviceno,
                            totalworkdays: rowData.total_work_days,
                            empid: rowData.empid,
                            totalothours: rowData.total_special_ot_hours,
                            totalshift_hours: rowData.total_shift_hours,
                            shiftcount: shiftCount,
                            othours: otHours,
                            oictotal: oictotal,
                            csototal: csototal,
                            guardtotal: guardtotal,
                            ssototal: ssototal,
                            jsototal: jsototal,
                            lsototal: lsototal,
                            paneltyshifts: paneltyshifts,
                            paneltyamount: paneltyamount,
                            oicextra_ot: oicextra_ot,
                            csoextra_ot: csoextra_ot,
                            guardextra_ot: guardextra_ot,
                            ssoextra_ot: ssoextra_ot,
                            jsoextra_ot: jsoextra_ot,
                            lsoextra_ot: lsoextra_ot,
                            clientrequestid: rowData.clientrequestid
                        });
                    });

                    if (selectedRowIdsapprove.length > 0) {
                        //console.log(selectedRowIdsapprove);

                        $('#approveconfirmModal').modal('show');
                    } else {
                        alert('Select Rows to Approve!!!!');
                    }
                });
        

        $('#approve_button').click(function () {
            $.ajaxSetup({
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                }
            })
       
            $.ajax({
                url: '{!! route("clientattendanceapprovel_approve") !!}',
                type: 'POST',
                dataType: "json",
                data: {
                    recordID: selectedRowIdsapprove,
                    branch : $('#area').val(),
                    month : $('#month').val(),
                },
                success: function (data) { //alert(data);
                    location.reload();
                    $('#selectAll').prop('checked', false);
                   
                }
            })
        });


       

        // select all record 
        $('#selectAll').click(function (e) {
            $('#dataTable').closest('table').find('td input:checkbox').prop('checked', this.checked);
        });


        });
       
    </script>

<script>
    var emp_category='2';
    $(document).ready(function () {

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

    });


    function calculateShifts(serviceno){
        var oic_total= parseFloat($("#oic_total"+serviceno).val());
        var cso_total= parseFloat($("#cso_total"+serviceno).val());
        var guard_total= parseFloat($("#guard_total"+serviceno).val());
        var sso_total= parseFloat($("#sso_total"+serviceno).val());
        var jso_total= parseFloat($("#jso_total"+serviceno).val());
        var lso_total= parseFloat($("#lso_total"+serviceno).val());
        var shiftcount= parseFloat($("#shiftcount"+serviceno).val());

        if(isNaN(oic_total) || oic_total==''){
            oic_total=0;
        }
        if(isNaN(cso_total) || cso_total==''){
            cso_total=0;
        }
        if(isNaN(guard_total) || guard_total==''){
            guard_total=0;
        }
        if(isNaN(sso_total) || sso_total==''){
            sso_total=0;
        }
        if(isNaN(jso_total) || jso_total==''){
            jso_total=0;
        }
        if(isNaN(lso_total) || lso_total==''){
            lso_total=0;
        }

        var totalshiftcount=oic_total+cso_total+guard_total+sso_total+jso_total+lso_total;
        $("#shiftcount"+serviceno).val(totalshiftcount);

    }

    function calculateextraot(serviceno){
        var oic_total_extra_ot= parseFloat($("#oic_total_extra_ot"+serviceno).val());
        var cso_total_extra_ot= parseFloat($("#cso_total_extra_ot"+serviceno).val());
        var guard_total_extra_ot= parseFloat($("#guard_total_extra_ot"+serviceno).val());
        var sso_total_extra_ot= parseFloat($("#sso_total_extra_ot"+serviceno).val());
        var jso_total_extra_ot= parseFloat($("#jso_total_extra_ot"+serviceno).val());
        var lso_total_extra_ot= parseFloat($("#lso_total_extra_ot"+serviceno).val());
        var othours= parseFloat($("#othours"+serviceno).val());

        if(isNaN(oic_total_extra_ot) || oic_total_extra_ot==''){
            oic_total_extra_ot=0;
        }
        if(isNaN(cso_total_extra_ot) || cso_total_extra_ot==''){
            cso_total_extra_ot=0;
        }
        if(isNaN(guard_total_extra_ot) || guard_total_extra_ot==''){
            guard_total_extra_ot=0;
        }
        if(isNaN(sso_total_extra_ot) || sso_total_extra_ot==''){
            sso_total_extra_ot=0;
        }
        if(isNaN(jso_total_extra_ot) || jso_total_extra_ot==''){
            jso_total_extra_ot=0;
        }
        if(isNaN(lso_total_extra_ot) || lso_total_extra_ot==''){
            lso_total_extra_ot=0;
        }

        var totalextraot=oic_total_extra_ot+cso_total_extra_ot+guard_total_extra_ot+sso_total_extra_ot+
        jso_total_extra_ot+lso_total_extra_ot;
        $("#othours"+serviceno).val(totalextraot);

    }
</script>

@endsection