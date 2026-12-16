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
                    <span>Client Attendance Approvel</span>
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
                                <tbody></tbody>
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
                                    <label class="small font-weight-bolder text-dark">Month*</label>
                                    <input type="month" class="form-control form-control-sm" name="month" id="month">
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

    $('#security_menu_link').addClass('active');
    $('#clientattendanceapprovellink').addClass('navbtnactive');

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

    $('.attendanceselect2').select2();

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
    // one entry per rank: server field name, input name, export title
    var ranks = [
        { field: 'OIC', key: 'oic', title: 'OIC' },
        { field: 'CSO', key: 'cso', title: 'CSO' },
        { field: 'ArmedGuard', key: 'guard', title: 'Armed Guard' },
        { field: 'SSO', key: 'sso', title: 'SSO' },
        { field: 'JSO', key: 'jso', title: 'JSO' },
        { field: 'LSO', key: 'lso', title: 'LSO' }
    ];

    // branch and month of the records shown in the table
    var loaded = { branch: '', month: '' };

    function numberInput(name, value, cssClass, readonly) {
        if (value === null || value === undefined) value = '';

        return '<input type="number" step="any" class="form-control form-control-sm ' + (cssClass || '') + '"' +
            ' name="' + name + '" value="' + value + '"' + (readonly ? ' readonly' : '') + '>';
    }

    // column with an input box; getValue picks the value from the row
    function inputColumn(name, getValue, cssClass, readonly) {
        return {
            data: null,
            width: '70px',
            orderable: false,
            searchable: false,
            render: function (data, type, full) {
                return numberInput(name, getValue ? getValue(full) : '', cssClass, readonly);
            }
        };
    }

    var columns = [
        {
            data: null,
            orderable: false,
            searchable: false,
            render: function () {
                return '<input type="checkbox" class="selectCheck">';
            }
        },
        { data: 'empname', className: 'text-dark' },
        { data: 'epfno', className: 'text-dark' },
        { data: 'serviceno', className: 'text-dark' },
        { data: 'total_work_days', className: 'text-dark' }
    ];

    $.each(ranks, function (i, rank) {
        columns.push(inputColumn(rank.key + '_total', function (row) { return row[rank.field + '_total']; }, 'shift-input'));
        columns.push(inputColumn(rank.key + '_total_extra_ot', function (row) { return row[rank.field + '_special_ot_']; }, 'ot-input'));
    });

    columns.push(
        inputColumn('shiftcount', function (row) { return row.total_work_days; }, '', true),
        { className: 'text-dark', defaultContent: 0 },      // Total Leave
        { className: 'text-dark', defaultContent: 0 },      // Total Absent
        { data: 'total_special_ot_hours', className: 'text-dark' },
        inputColumn('othours', function (row) { return row.total_special_ot_hours; }, '', true),
        inputColumn('paneltyshifts'),
        inputColumn('paneltyamount')
    );

    // CSV / PDF / Print: use the value typed in the input boxes
    var exportOptions = {
        columns: ':not(:first-child)',
        format: {
            header: function (data, index) {
                if (index < 5 || index > 16) return data;
                return ranks[Math.floor((index - 5) / 2)].title + ((index - 5) % 2 ? ' Extra OT' : ' Shift');
            },
            body: function (data, row, column, node) {
                var input = $(node).find('input');
                return input.length ? input.val() : $(node).text();
            }
        }
    };

    function load_dt(branch, month) {
        loaded = { branch: branch, month: month };
        $('#dataTable tbody').empty();

        // "responsive" is off: it hides columns, and their inputs could not be read
        $('#dataTable').DataTable({
            destroy: true,
            processing: true,
            serverSide: true,
            dom: "<'row'<'col-sm-4 mb-sm-0 mb-2'B><'col-sm-2'l><'col-sm-6'f>>" + "<'row'<'col-sm-12'tr>>" +
                "<'row'<'col-sm-5'i><'col-sm-7'p>>",
            lengthMenu: [
                [10, 25, 50, -1],
                [10, 25, 50, 'All']
            ],
            buttons: [{
                    extend: 'csv',
                    className: 'btn btn-success btn-sm',
                    title: 'Client Attendance Approvel',
                    text: '<i class="fas fa-file-csv mr-2"></i> CSV',
                    exportOptions: exportOptions
                },
                {
                    extend: 'pdf',
                    className: 'btn btn-danger btn-sm',
                    title: 'Client Attendance Approvel',
                    text: '<i class="fas fa-file-pdf mr-2"></i> PDF',
                    orientation: 'landscape',
                    pageSize: 'A3',
                    exportOptions: exportOptions,
                    customize: function (doc) {
                        doc.defaultStyle.fontSize = 7;
                        doc.styles.tableHeader.fontSize = 7;
                    }
                },
                {
                    extend: 'print',
                    className: 'btn btn-primary btn-sm',
                    title: 'Client Attendance Approvel',
                    text: '<i class="fas fa-print mr-2"></i> Print',
                    exportOptions: exportOptions,
                    customize: function (win) {
                        $(win.document.body).find('table').addClass('compact').css('font-size', 'inherit');
                    }
                }
            ],
            ajax: {
                url: scripturl + '/Security/attendanceclientapprovelist.php',
                type: 'POST',
                data: { selectedbranch: branch, selectedmonth: month }
            },
            order: [[1, 'asc']],
            columns: columns,
            drawCallback: function () {
                $('#selectAll').prop('checked', false);
                $('[data-toggle="tooltip"]').tooltip();
            }
        });
    }

    // message shown before the first search
    $('#dataTable tbody').html(
        '<tr><td colspan="24" class="text-center py-5">' +
        '<i class="fas fa-filter fa-3x text-muted mb-2"></i>' +
        '<h4 class="text-muted mb-2">No Records Found</h4>' +
        '<p class="text-muted">Use the filter options to get records</p>' +
        '</td></tr>'
    );

    // ---------------- row totals ----------------
    function updateRowTotal(input, sourceClass, totalName) {
        var row = $(input).closest('tr');
        var total = 0;

        row.find(sourceClass).each(function () {
            total += parseFloat(this.value) || 0;
        });
        row.find('input[name="' + totalName + '"]').val(Math.round(total * 100) / 100);
    }

    $('#dataTable').on('input', '.shift-input', function () {
        updateRowTotal(this, '.shift-input', 'shiftcount');
    });
    $('#dataTable').on('input', '.ot-input', function () {
        updateRowTotal(this, '.ot-input', 'othours');
    });

    // ---------------- filter panel ----------------
    $('#formFilter').on('submit', function (e) {
        e.preventDefault();
        var branch = $('#area').val();
        var month = $('#month').val();

        if (!branch || !month) {
            action(buildAction('fas fa-warning', 'Please select Branch and Month', 'warning'));
            return;
        }

        load_dt(branch, month);
        closeOffcanvasSmoothly();
    });

    $('#btn-reset').on('click', function () {
        $('#formFilter')[0].reset();
        $('#customer').val(null).trigger('change');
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

    function selectedRows() {
        var table = $('#dataTable').DataTable();

        return $('#dataTable tbody .selectCheck:checked').map(function () {
            var tr = $(this).closest('tr');
            var row = table.row(tr).data();

            function typed(name) {
                return tr.find('input[name="' + name + '"]').val();
            }

            var record = {
                epfno: row.epfno,
                serviceno: row.serviceno,
                totalworkdays: row.total_work_days,
                empid: row.empid,
                totalothours: row.total_special_ot_hours,
                totalshift_hours: row.total_shift_hours,
                clientrequestid: row.clientrequestid,
                shiftcount: typed('shiftcount'),
                othours: typed('othours'),
                paneltyshifts: typed('paneltyshifts'),
                paneltyamount: typed('paneltyamount')
            };

            $.each(ranks, function (i, rank) {
                record[rank.key + 'total'] = typed(rank.key + '_total');
                record[rank.key + 'extra_ot'] = typed(rank.key + '_total_extra_ot');
            });

            return record;
        }).get();
    }

    // ---------------- approve (asks first) ----------------
    $('#approve').on('click', async function () {
        var button = $(this);
        var records = selectedRows();

        if (!records.length) {
            action(buildAction('fas fa-warning', 'Select rows to Approve', 'warning'));
            return;
        }

        var r = await Otherconfirmation("You want to Approve this ? ");
        if (r != true) {
            return;
        }

        var buttonHtml = button.html();
        button.prop('disabled', true).html('<i class="fa fa-spinner fa-spin mr-2"></i> Processing');

        $.ajax({
            url: '{!! route("clientattendanceapprovel_approve") !!}',
            type: 'POST',
            dataType: 'json',
            data: { recordID: records, branch: loaded.branch, month: loaded.month },
            success: function (result) {
                if (result.errors) {
                    showError(null, 'Record Error');
                    return;
                }
                action(buildAction('fas fa-check', 'Record Approved Successfully', 'success'));
                $('#dataTable').DataTable().ajax.reload(null, false);
            },
            error: function (xhr) {
                showError(xhr, 'Attendance Approval Failed');
            },
            complete: function () {
                button.prop('disabled', false).html(buttonHtml);
            }
        });
    });
});
</script>

@endsection