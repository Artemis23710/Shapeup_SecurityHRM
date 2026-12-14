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
                    <span>Attendance Approve</span>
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
                                <button type="button" id="approve" class="btn btn-primary btn-sm px-3"><i class="fas fa-check mr-2"></i>Approve</button>
                                <button type="button" id="delete" class="btn btn-danger btn-sm px-3 ml-1"><i class="far fa-trash-alt mr-2"></i>Delete</button>
                            </div>
                        </div>

                        <div class="custom-control custom-checkbox ml-2 mb-2">
                            <input type="checkbox" class="custom-control-input" id="selectAll">
                            <label class="custom-control-label" for="selectAll">Select All Records</label>
                        </div>

                        <div class="center-block fix-width scroll-inner">
                            <table class="table table-striped table-bordered table-sm small nowrap w-100" id="dataTable">
                                <thead>
                                    <tr>
                                        <th></th>
                                        <th>ID</th>
                                        <th>BRANCH</th>
                                        <th>EMPLOYEE</th>
                                        <th>SERVICE NO</th>
                                        <th>DATE</th>
                                        <th>SHIFT</th>
                                        <th>HOLIDAY TYPE</th>
                                        <th>ON TIME</th>
                                        <th>OFF TIME</th>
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
                                        class="form-control form-control-sm attendanceselect2" style="width: 100%;">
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
                                        <select name="area" id="area" class="form-control form-control-sm attendanceselect2" style="width: 100%;">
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
    var exportColumns = { columns: [1, 2, 3, 4, 5, 6, 7, 8, 9, 10] };   // without checkbox and ACTION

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
                url: scripturl + '/Security/attendanceapprovelist.php',
                type: 'POST',
                data: { branch: branch, employee: employee, fromdate: fromdate, todate: todate }
            },
            order: [[1, 'desc']],
            columns: [
                {
                    data: null,
                    orderable: false,
                    searchable: false,
                    render: function (data, type, full) {
                        return full['approve_status'] == 0 ? '<input type="checkbox" class="selectCheck">' : '';
                    }
                },
                { data: 'id', className: 'text-dark' },
                { data: 'branch_name', className: 'text-dark' },
                { data: 'emp_name_with_initial', className: 'text-dark' },
                { data: 'emp_serviceno', className: 'text-dark' },
                { data: 'date', className: 'text-dark' },
                { data: 'shift_name', className: 'text-dark' },
                { data: 'holidayname', className: 'text-dark' },
                { data: 'ontime', className: 'text-dark' },
                { data: 'outtime', className: 'text-dark' },
                {
                    data: null,
                    className: 'text-dark',
                    orderable: false,
                    searchable: false,
                    render: function (data, type, full) {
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
                    data: null,
                    className: 'text-right',
                    orderable: false,
                    searchable: false,
                    render: function (data, type, full) {
                        if (full['approve_status'] != 1) {
                            return '';
                        }
                        return '<button type="button" class="btn btn-danger btn-sm deletebyone" id="' + full['id'] + '"><i class="far fa-trash-alt"></i></button>';
                    }
                }
            ],
            drawCallback: function () {
                $('#selectAll').prop('checked', false);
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

    // ---------------- select rows ----------------
    $('#selectAll').on('click', function () {
        $('#dataTable tbody .selectCheck').prop('checked', this.checked);
    });

    // data of the ticked rows
    function selectedRows() {
        var table = $('#dataTable').DataTable();

        return $('#dataTable tbody .selectCheck:checked').map(function () {
            return table.row($(this).closest('tr')).data();
        }).get();
    }

    // level that is waiting for approval (0 = nothing)
    function nextLevel(row) {
        if (row.approve_status != 0) return 0;
        if (row.approve_01 == 0) return 1;
        if (row.approve_02 == 0) return 2;
        if (row.approve_03 == 0) return 3;
        return 0;
    }

    // asks first, sends the request, shows the toast and reloads the table
    async function confirmAndSend(question, url, data, successAction, button) {
        var r = await Otherconfirmation(question);
        if (r != true) {
            return;
        }

        var buttonHtml = button.html();
        button.prop('disabled', true).html('<i class="fa fa-spinner fa-spin"></i>');

        $.ajax({
            url: url,
            type: 'POST',
            dataType: 'json',
            data: data,
            success: function (result) {
                if (result.errors) {
                    showError(null, 'Record Error');
                    return;
                }
                action(successAction);
                $('#dataTable').DataTable().ajax.reload(null, false);   // stay on the same page
            },
            error: function (xhr) {
                showError(xhr, 'Something went wrong!');
            },
            complete: function () {
                button.prop('disabled', false).html(buttonHtml);
            }
        });
    }

    // ---------------- approve ----------------
    $('#approve').on('click', function () {
        var records = $.map(selectedRows(), function (row) {
            return {
                id: row.id,
                date: row.date,
                empid: row.emp_id,
                shiftid: row.shift_id,
                branchid: row.customerbranch_id,
                ontime: row.ontime,
                offtime: row.outtime,
                applevel: nextLevel(row)
            };
        });

        if (!records.length) {
            action(buildAction('fas fa-warning', 'Select rows to Approve', 'warning'));
            return;
        }

        confirmAndSend("You want to Approve this ? ", '{!! route("attendanceapprove") !!}', { recordID: records },
            buildAction('fas fa-check', 'Record Approved Successfully', 'success'), $(this));
    });

   
    $('#delete').on('click', function () {
        var ids = $.map(selectedRows(), function (row) {
            return row.id;
        });

        if (!ids.length) {
            action(buildAction('fas fa-warning', 'Select rows to Delete', 'warning'));
            return;
        }

        confirmAndSend("You want to remove this ? ", '{!! route("attendencedelete") !!}', { recordID: ids },
            buildAction('fas fa-trash-alt', 'Record Remove Successfully', 'danger'), $(this));
    });

    
    $(document).on('click', '.deletebyone', function () {
        confirmAndSend("You want to remove this ? ", '{!! route("attendencesingledelete") !!}', { id: $(this).attr('id') },
            buildAction('fas fa-trash-alt', 'Record Remove Successfully', 'danger'), $(this));
    });
});
</script>

@endsection