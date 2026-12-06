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
                        <span>Attendance Final Approvel </span>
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
                            <div class="col-md-4">
                                <label class="small font-weight-bold text-dark">Month</label>
                                <div class="input-group input-group-sm mb-3">
                                    <input type="month" id="selected_month" name="selected_month" class="form-control form-control-sm border-right-0" required> 
                                </div>
                            </div>

                                <div class="col-4">
                                    <label class="small font-weight-bold text-dark">Sub Region*</label>
                                    <select name="subregion" id="subregion"
                                        class="form-control form-control-sm attendanceselect2" style="width: 100%;" required>
                                        <option value="">Select Sub Region</option>
                                        @foreach($subregions as $region)
                                            <option value="{{$region->id}}">{{$region->subregion}}</option>
                                        @endforeach
                                    </select>
                                </div>
                               
                                <div class="col-md-4">
                                    <br>
                                    <button type="button" id="serachbtn" class="btn btn-primary btn-sm px-4 fa-pull-right" ><i class="fas fa-search"></i>&nbsp;Filter</button>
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

                           
                            <button name="approve" id="approve" class=" btn btn-info btn-sm px-4" style="padding-right: 30px;"><i class="fas fa-check"></i>&nbsp;Final Approve</button>&nbsp;&nbsp;
                           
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
                                        <th></th>
                                        <th>Employee Name</th>
                                        <th>EPF NO</th>
                                        <th>Service No</th>
                                        <th>Total Work Shifts</th>
                                        <th>Total Leave </th>
                                        <th>Total Absent </th>
                                        <th>Total Extra OT hours </th>
                                        <th>Total Saturday Shifts </th>
                                        <th>Total Special Day Shifts </th>
                                        <th class="d-none">Emp ID</th>
                                        <th class="d-none">totalshifthours</th>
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
                 <h5 class="modal-title" id="staticBackdropLabel">Approve Security Attendance </h5>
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
           $("#attendancefinalapproval").addClass('navbtnactive');


           $('.attendanceselect2').select2();
           
                $('#serachbtn').click(function (e) {
                    e.preventDefault();
                    let subregion = $('#subregion').val();
                    let selected_month = $('#selected_month').val();

                    $('#dataTable').DataTable({
                    "destroy": true,
                    "processing": true,
                    "serverSide": true,
                    ajax: {
                        url: scripturl + '/Security/attendancefinalapprovelist.php',
                        type: "POST",
                        data: {
                            'subregion':subregion, 
                           'selected_month':selected_month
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
                            title: 'Employee Details',
                            text: '<i class="fas fa-file-csv mr-2"></i> CSV',
                        },
                        {
                            extend: 'print',
                            title: 'Employee Attendance',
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
                            "data": "total_leaves",
                            "className": 'text-dark'
                        },
                        {  
                            "data": "total_absent",
                            "className": 'text-dark'
                        },
                        {  
                            "data": "total_extraot_hours",
                            "className": 'text-dark'
                        },
                        {  
                            "data": "total_saturdayshifts",
                            "className": 'text-dark'
                        },
                        {  
                            "data": "total_specialdaysshifts",
                            "className": 'text-dark'
                        },
                        {
                            "data": "empid",
                            "className": 'd-none'
                        },
                        {
                            "data": "total_shift_hours",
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

                        selectedRowIdsapprove.push({
                            empid: rowData.empid,
                            epfno: rowData.epfno,
                            totalworkdays: rowData.total_work_days,
                            totalleaves: rowData.total_leaves,
                            totalabsent: rowData.total_absent,
                            totalextra: rowData.total_extraot_hours,
                            totalsaturdayshifts: rowData.total_saturdayshifts,
                            totalspecialdaysshifts: rowData.total_specialdaysshifts,
                            totalshifthours: rowData.total_shift_hours
                        });
                    });

                    if (selectedRowIdsapprove.length > 0) {
                     console.log(selectedRowIdsapprove);

                        $('#approveconfirmModal').modal('show');
                    } else {
                        
                        alert('Select Rows to Final Approve!!!!');
                    }
                });
        

        $('#approve_button').click(function () {
            $.ajaxSetup({
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                }
            })
            let selected_month = $('#selected_month').val();
            let subregion = $('#subregion').val();
            $.ajax({
                url: '{!! route("finalattendanceapprove") !!}',
                type: 'POST',
                dataType: "json",
                data: {
                    recordID: selectedRowIdsapprove,
                    selectedmonth: selected_month,
                    selectedsubregion:subregion
                },
                success: function (data) { //alert(data);
                    setTimeout(function () {
                        $('#approveconfirmModal').modal('hide');
                        location.reload();
                    }, 500);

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

@endsection