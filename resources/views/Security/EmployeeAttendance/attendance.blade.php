@extends('layouts.app')

@section('content')

<main>
    <div class="page-header shadow">
        <div class="container-fluid d-none d-sm-block shadow">
            @include('layouts.security_nav_bar')
        </div>
        <div class="container-fluid">
            <div class="page-header-content py-3 px-2">
                <h1 class="page-header-title ">
                    <div class="page-header-icon"><i class="fa-light fa-building"></i></div>
                    <span>Security Attendance</span>
                </h1>
            </div>
        </div>
    </div>

    <div class="container-fluid mt-2 p-0 p-2">
        <div class="card">
            <div class="card-body p-0 p-2 main_card">
                <div class="row">
                    <div class="col-md-12">
                        <div class="row align-items-center mb-4">
                            <div class="col-md-12">
                                <button class="btn btn-warning btn-sm filter-btn float-right px-3" type="button" data-toggle="offcanvas" data-target="#offcanvasRight" aria-controls="offcanvasRight"><i class="fas fa-filter mr-1"></i> Filter Records</button>
                            </div>
                            <div class="col-12">
                                <hr class="border-dark">
                            </div>
                            <div class="col-12 text-right">
                                <a href="{{ route('empattendanceadd') }}" class="btn btn-primary btn-sm px-3"><i class="fas fa-plus mr-2"></i>Add Attendance</a>
                            </div>
                        </div>
                        <div class="center-block fix-width scroll-inner">
                            <table class="table table-striped table-bordered table-sm small nowrap w-100" id="dataTable">
                                <thead>
                                    <tr>
                                        <th>ID</th>
                                        <th>BRANCH</th>
                                        <th>EMPLOYEE</th>
                                        <th>SERVICE NO</th>
                                        <th>DATE</th>
                                        <th>SHIFT</th>
                                        <th>HOLIDAY TYPE</th>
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


             <div class="offcanvas offcanvas-end" tabindex="-1" id="offcanvasRight"
                aria-labelledby="offcanvasRightLabel">
                <div class="offcanvas-header">
                    <h2 class="offcanvas-title font-weight-bolder" id="offcanvasRightLabel">Records Filter Options</h2>
                    <button type="button" class="btn-close" data-dismiss="offcanvas" aria-label="Close">
                        <span aria-hidden="true" class="h1 font-weight-bolder">&times;</span>
                    </button>
                </div>
                <div class="offcanvas-body">
                    <ul class="list-unstyled">
                        <form class="form-horizontal" id="formFilter">
                            <li class="mb-2">
                                <div class="col-md-12">
                                    <label class="small font-weight-bolder text-dark">Client*</label>
                                    <select name="customer" id="customer"
                                        class="form-control form-control-sm attendanceselect2" style="width: 100%;" required>
                                        <option value="">Select Client</option>
                                        @foreach($customers as $customer)
                                        <option value="{{$customer->id}}">{{$customer->name}}</option>
                                        @endforeach
                                </select>
                                </div>
                            </li>
                            <li class="mb-2">
                                <div class="col-md-12">
                                      <label class="small font-weight-bolder text-dark">Branch*</label>
                                        <select name="area" id="area" class="form-control form-control-sm attendanceselect2" style="width: 100%;" >
                                            <option value="">Select Branch</option>
                                        </select>
                                </div>
                            </li>
                            <li class="mb-2">
                             <div class="col-md-12">
                                <label class="small font-weight-bolder text-dark">Emp Search Option</label>
                                <select name="search_option" id="search_option" class="form-control form-control-sm">
                                    <option value="serviceno">Service No</option>
                                    <option value="employee_name">Employee Name</option>
                                    <option value="employee_nic">Employee NIC</option>
                                </select>
                            </div>
                            </li>

                            <li class="mb-2">
                            <div class="col-md-12" id="serviceno_div">
                                <label class="small font-weight-bolder text-dark">Service No</label>
                                <select name="serviceno" id="serviceno" class="form-control form-control-sm">
                                    <option value="">Service No</option>
                                </select>
                            </div>
                            </li>
                            
                            <li class="mb-2">
                            <div class="col-md-12" id="employee_name_div">
                                <label class="small font-weight-bolder text-dark">Employee Name</label>
                                <select name="employee_name" id="employee_name" class="form-control form-control-sm">
                                    <option value="">Employee Name</option>
                                </select>
                            </div>
                            </li>
                            
                            <li class="mb-2">
                            <div class="col-md-12" id="employee_nic_div">
                                <label class="small font-weight-bolder text-dark">Employee NIC</label>
                                <select name="employee_nic" id="employee_nic" class="form-control form-control-sm">
                                    <option value="">Employee NIC</option>
                                </select>
                            </div>
                            </li>

                            <li class="mb-2">
                            <div class="col-md-12">
                                <label class="small font-weight-bolder text-dark">From Date*</label>
                                <input type="date" class="form-control form-control-sm" name="fromdate" id="fromdate">
                            </div>
                            </li>

                            <li class="mb-2">
                            <div class="col-md-12">
                                <label class="small font-weight-bolder text-dark">To Date*</label>
                                <input type="date" class="form-control form-control-sm" name="todate" id="todate">
                            </div>
                            </li>
            
                            <li>
                                <div class="col-md-12 d-flex justify-content-between">
                                    
                                    <button type="button" class="btn btn-danger btn-sm filter-btn px-3" id="btn-reset">
                                        <i class="fas fa-redo mr-1"></i> Reset
                                    </button>
                                    <button type="submit" class="btn btn-primary btn-sm filter-btn px-3"
                                        id="btn-filter">
                                        <i class="fas fa-search mr-2"></i>Search
                                    </button>
                                </div>
                            </li>
                        </form>
                    </ul>
                </div>
            </div>

        </div>

        <div class="modal fade" id="formModal" data-backdrop="static" data-keyboard="false" tabindex="-1"
        aria-labelledby="staticBackdropLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-xl">
            <div class="modal-content">
                <div class="modal-header p-2">
                    <h5 class="modal-title" id="staticBackdropLabel">Edit Security Attendance</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body">
                    <div class="col-12">
                        <div class="row">
                            <div class="col-5">
                                <label class="small font-weight-bold text-dark">Branch*</label>
                                <input type="text" id="branch" name="branch" class="form-control form-control-sm" readonly>
                            </div>
                            <div class="col-3">
                                <label class="small font-weight-bold text-dark">Shift</label>
                                <input type="text" id="shift" name="shift" class="form-control form-control-sm" readonly>
                            </div>
                            <div class="col-3">
                                <label class="small font-weight-bold text-dark">Date*</label>
                                <input type="date" class="form-control form-control-sm" name="date" id="date" readonly>
                            </div>
                        </div>
                    </div>
                   
                    <br>
                    <div class="col-12">
                        <table class="table table-striped table-bordered table-sm small" id="allocationtbl"
                        style="width:100%">
                        <thead>
                            <tr>
                                <th>Empolyee Name</th>
                                <th>Service No</th>
                                <th>Job Title</th>
                                <th>Age</th>
                                <th>On Time</th>
                                <th>Off Time</th>
                            </tr>
                        </thead>
                        <tbody id="emplistbody">
                            <tr>
                                <td>
                                    <select name="employeetbl" id="employeetbl"
                                        class="form-control form-control-sm">
                                        <option value="">Select Employees</option>
                                    </select>
                                </td>
                                <td>
                                    <input type="text" id="servicenotbl" name="servicenotbl" class="form-control form-control-sm" readonly>
                                </td>
                                <td>

                                    <select name="title" id="title" class="form-control form-control-sm"
                                        required>
                                        <option value="">Select Job Title</option>
                                        @foreach($titles as $title)
                                        <option value="{{$title->id}}">{{$title->title}}</option>
                                        @endforeach
                                    </select>

                                </td>
                                <td>
                                    <input type="text" id="empage" name="empage" class="form-control form-control-sm" readonly>
                                </td>
                                <td>
                                    <input type="datetime-local" id="empontime" name="empontime"  class="form-control form-control-sm" required>
                                </td>
                                <td>
                                    <input type="datetime-local" id="empofftime" name="empofftime" class="form-control form-control-sm" required>
                                </td>
                            </tr>
                        </tbody>
                    </table>
                    </div>

                    <div class="col-12">
                        <div class="form-group mt-2 fa-pull-right">
                            <button type="button" name="btncreateorder" id="btncreateorder" class="btn btn-primary btn-sm fa-pull-right px-4"><i class="fas fa-pencil-alt"></i>&nbsp;Update Attendance</button>
                            <input type="hidden" name="hidden_id" id="hidden_id" />
                            <input type="hidden" name="subregionid" id="subregionid" />
                        </div>

                    </div>
                </div>
            </div>
        </div>
    </div>
       
    </main>

@endsection


@section('script')

<script>
$(document).ready(function () {

    $('#attendance_main_nav_link').addClass('active');
    $('#security_attendancelink').addClass('navbtnactive');

    $.ajaxSetup({
        headers: { 'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content') }
    });

    // remove the alert message from the url
    if (window.location.href.indexOf('message=') > -1) {
        window.history.replaceState({}, document.title, window.location.href.split('?')[0]);
    }

    $.each(['lockclient', 'lockbranch', 'lockshift', 'branchid', 'clientid', 'shiftid'], function (i, key) {
        localStorage.removeItem(key);
    });

    // ---------------- toast messages ----------------
    function buildAction(icon, message, type) {
        return JSON.stringify({ icon: icon, title: '', message: message, url: '', target: '_blank', type: type }, null, 2);
    }

    function showError(xhr, message) {
        if (xhr && xhr.responseJSON && xhr.responseJSON.message) {
            message = xhr.responseJSON.message;
        }
        action(buildAction('fas fa-warning', message, 'danger'));
    }

    // ---------------- select boxes ----------------
    $('.attendanceselect2').select2();

    // TODO: set the employee search url (the old code had no url)
    var employeeSearchUrl = '';

    $('#serviceno, #employee_name, #employee_nic').select2({
        width: '100%',
        minimumInputLength: 1,
        ajax: {
            url: employeeSearchUrl,
            type: 'POST',
            dataType: 'json',
            data: function (params) {
                return { search: params.term, emp_category: '2' };
            },
            processResults: function (data) {
                return {
                    results: $.map(data, function (item) {
                        return {
                            id: item.id,
                            text: item.service_no + ' - ' + item.emp_name_with_initial + ' - ' + item.emp_national_id
                        };
                    })
                };
            }
        }
    });

    // show only the selected employee search box
    $('#search_option').on('change', function () {
        $('#serviceno_div, #employee_name_div, #employee_nic_div').hide();
        $('#' + $(this).val() + '_div').show();
    }).trigger('change');

    // client -> branches
    $('#customer').on('change', function () {
        var customerId = $(this).val();
        $('#area').empty().append(new Option('Select Branch', ''));

        if (!customerId) {
            return;
        }

        $.ajax({
            url: '{!! route("getbranch", ["customerId" => "id_customer"]) !!}'.replace('id_customer', customerId),
            type: 'GET',
            dataType: 'json',
            success: function (data) {
                $.each(data, function (index, branch) {
                    $('#area').append(new Option(branch.branch_name, branch.id));
                });
            },
            error: function (xhr) {
                showError(xhr, 'Could not load the branches');
            }
        });
    });

    // ---------------- table ----------------
    var exportColumns = { columns: [0, 1, 2, 3, 4, 5, 6] };   // without ACTION

    function load_dt(branch, fromdate, todate, employee) {
        $('#dataTable').DataTable({
            destroy: true,
            processing: true,
            serverSide: true,
            responsive: true,
            dom: "<'row'<'col-sm-4 mb-sm-0 mb-2'B><'col-sm-2'l><'col-sm-6'f>>" + "<'row'<'col-sm-12'tr>>" +
                "<'row'<'col-sm-5'i><'col-sm-7'p>>",
            lengthMenu: [
                [10, 25, 50, -1],
                [10, 25, 50, 'All']
            ],
            buttons: [{
                    extend: 'csv',
                    className: 'btn btn-success btn-sm',
                    title: 'Employee Attendance',
                    text: '<i class="fas fa-file-csv mr-2"></i> CSV',
                    exportOptions: exportColumns
                },
                {
                    extend: 'pdf',
                    className: 'btn btn-danger btn-sm',
                    title: 'Employee Attendance',
                    text: '<i class="fas fa-file-pdf mr-2"></i> PDF',
                    orientation: 'landscape',
                    pageSize: 'legal',
                    exportOptions: exportColumns,
                    customize: function (doc) {
                        doc.content[1].table.widths = Array(doc.content[1].table.body[0].length + 1).join('*').split('');
                    }
                },
                {
                    extend: 'print',
                    className: 'btn btn-primary btn-sm',
                    title: 'Employee Attendance',
                    text: '<i class="fas fa-print mr-2"></i> Print',
                    exportOptions: exportColumns,
                    customize: function (win) {
                        $(win.document.body).find('table').addClass('compact').css('font-size', 'inherit');
                    }
                }
            ],
            ajax: {
                url: scripturl + '/Security/attendancelist.php',
                type: 'POST',
                data: { branch: branch, employee: employee, fromdate: fromdate, todate: todate }
            },
            order: [[0, 'desc']],
            columns: [
                { data: 'id', className: 'text-dark' },
                { data: 'branch_name', className: 'text-dark' },
                { data: 'emp_fullname', className: 'text-dark' },
                { data: 'emp_serviceno', className: 'text-dark' },
                { data: 'date', className: 'text-dark' },
                { data: 'shift_name', className: 'text-dark' },
                { data: 'holidayname', className: 'text-dark' },
                {
                    data: null,
                    className: 'text-right',
                    orderable: false,
                    searchable: false,
                    render: function (data, type, full) {
                        return '<button type="button" class="btn btn-primary btn-sm edit mr-1" id="' + full['id'] + '"><i class="fas fa-pencil-alt"></i></button>';
                    }
                }
            ],
            drawCallback: function () {
                $('[data-toggle="tooltip"]').tooltip();
            }
        });
    }

    load_dt('', '', '', '');

    // ---------------- filter panel ----------------
    $('#formFilter').on('submit', function (e) {
        e.preventDefault();
        var employee = $('#' + $('#search_option').val()).val();   // option value = select id

        load_dt($('#area').val(), $('#fromdate').val(), $('#todate').val(), employee);
        closeOffcanvasSmoothly();
    });

    $('#btn-reset').on('click', function () {
        $('#formFilter')[0].reset();
        $('#customer, #serviceno, #employee_name, #employee_nic').val(null).trigger('change');
        $('#search_option').trigger('change');
    });

    $('[data-toggle="offcanvas"]').on('click', function () {
        $($(this).data('target')).addClass('show');
        $('body').addClass('offcanvas-open');
        $('<div class="offcanvas-backdrop fade show"></div>').appendTo('body');
    });

    $(document).on('click', '.offcanvas-backdrop, [data-dismiss="offcanvas"]', closeOffcanvasSmoothly);

    function closeOffcanvasSmoothly() {
        var offcanvas = $('#offcanvasRight');
        var backdrop = $('.offcanvas-backdrop');

        offcanvas.addClass('hiding');
        backdrop.addClass('fading');

        setTimeout(function () {
            offcanvas.removeClass('show hiding');
            backdrop.remove();
            $('body').removeClass('offcanvas-open');
        }, 900); // same as the CSS transition
    }

    // ---------------- edit (asks first) ----------------
    $(document).on('click', '.edit', async function () {
        var id = $(this).attr('id');

        var r = await Otherconfirmation("You want to Edit this ? ");
        if (r != true) {
            return;
        }

        $.ajax({
            url: '{!! route("attendenceedit") !!}',
            type: 'POST',
            dataType: 'json',
            data: { id: id },
            success: function (data) {
                var row = data.result;

                $('#branch').val(row.branchname);
                $('#shift').val(row.Shift);
                $('#date').val(row.date);
                $('#employeetbl').empty().append(new Option(row.empfullname, row.emp_id));
                $('#servicenotbl').val(row.emp_serviceno);
                $('#title').val(row.jobtitle_id);
                $('#empage').val(row.emp_age);
                $('#empontime').val(row.ontime);
                $('#empofftime').val(row.outtime);
                $('#hidden_id').val(row.id);
                $('#subregionid').val(row.subregion);
                $('#formModal').modal('show');
            },
            error: function (xhr) {
                showError(xhr, 'Something went wrong!');
            }
        });
    });

    $('#employeetbl').on('change', function () {
        var employeeID = $(this).val();
        if (!employeeID) {
            return;
        }

        $.ajax({
            url: "{{ route('attendenceemployeedetails') }}",
            type: 'POST',
            dataType: 'json',
            data: { _token: '{{ csrf_token() }}', employeeID: employeeID },
            success: function (data) {
                $('#servicenotbl').val(data.result.serviceno);
                $('#title').val(data.result.designation);
                $('#empage').val(data.result.age);
            },
            error: function (xhr) {
                showError(xhr, 'Could not load the employee details');
            }
        });
    });

    // ---------------- update (asks first) ----------------
    $('#btncreateorder').on('click', async function () {
        var onTime = $('#empontime').val();
        var offTime = $('#empofftime').val();

        if (!$('#title').val() || !onTime || !offTime) {
            action(buildAction('fas fa-warning', 'Please fill Job Title, On Time and Off Time', 'warning'));
            return;
        }
        if (offTime <= onTime) {
            action(buildAction('fas fa-warning', 'Off Time must be after On Time', 'warning'));
            return;
        }

        var r = await Otherconfirmation("You want to Update this ? ");
        if (r != true) {
            return;
        }

        var button = $(this);
        var buttonHtml = button.html();
        button.prop('disabled', true).html('<i class="fa fa-spinner fa-spin mr-2"></i> Updating');

        $.ajax({
            url: "{{ route('attendenceupdate') }}",
            method: 'POST',
            dataType: 'json',
            data: {
                _token: '{{ csrf_token() }}',
                recordID: $('#hidden_id').val(),
                tableData: [{
                    col_1: $('#employeetbl').val(),
                    col_2: $('#servicenotbl').val(),
                    col_3: $('#title').val(),
                    col_4: $('#empage').val(),
                    col_5: onTime,
                    col_6: offTime
                }]
            },
            success: function (data) {
                if (data.errors) {
                    showError(null, 'Record Error');
                    return;
                }
                $('#formModal').modal('hide');
                actionreload(buildAction('fas fa-save', 'Attendance Successfully Updated', 'success'));
            },
            error: function (xhr) {
                showError(xhr, 'Attendance Update Failed');
            },
            complete: function () {
                button.prop('disabled', false).html(buttonHtml);
            }
        });
    });
});
</script>

@endsection