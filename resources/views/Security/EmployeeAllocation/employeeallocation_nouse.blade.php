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
                    <span>Employee Transfer</span>
                </h1>
            </div>
        </div>
    </div>

    {{-- ===================== SELECT SUB CLIENT / BRANCH + REQUEST LIST ===================== --}}
    <div class="container-fluid mt-2 p-0 p-2">
        <div class="card">
            <div class="card-body p-0 p-2">
                <div class="row">
                    <div class="col-4">
                        <label class="small font-weight-bold text-dark" for="subcustomerlist">Sub Client*</label>
                        <select name="subcustomerlist" id="subcustomerlist" class="form-control form-control-sm" required>
                            <option value="">Select Sub Customer</option>
                            @foreach($customers as $customer)
                                <option value="{{ $customer->id }}">{{ $customer->sub_name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-4">
                        <div class="form-group mb-1">
                            <label class="small font-weight-bold text-dark" for="customer">Branch*</label>
                            <select name="customer" id="customer" class="form-control form-control-sm">
                                <option value="">Select Customer Branch</option>
                            </select>
                        </div>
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
                                        <th>CUSTOMER</th>
                                        <th>BRANCH</th>
                                        <th>FROM</th>
                                        <th>TO</th>
                                        <th>SHIFT</th>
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

    {{-- ===================== ALLOCATED LIST ===================== --}}
    <div class="container-fluid mt-2 p-0 p-2">
        <div class="card">
            <div class="card-body p-0 p-2">
                <div class="row">
                    <div class="col-12">
                        <h5 class="font-weight-bold">Allocated List</h5>
                        <hr class="border-dark">
                    </div>
                    <div class="col-12">
                        <div class="center-block fix-width scroll-inner">
                            <table class="table table-striped table-bordered table-sm small nowrap" style="width: 100%" id="dataTable2">
                                <thead>
                                    <tr>
                                        <th>#</th>
                                        <th>CUSTOMER</th>
                                        <th>BRANCH</th>
                                        <th>DATE</th>
                                        <th>SHIFT</th>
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

    {{-- ===================== APPROVE FORM (ids start with app_) ===================== --}}
    <div class="modal fade" id="approveconfirmModal" data-backdrop="static" data-keyboard="false" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-xl">
            <div class="modal-content">
                <div class="modal-header p-2">
                    <h5 class="modal-title">Approve Employee Allocation Details</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body">
                    <div class="row">
                        <div class="col-5">
                            <div class="form-row mb-1">
                                <div class="col">
                                    <label class="small font-weight-bold text-dark">Customer*</label>
                                    <input type="text" id="app_customername" name="app_customername" class="form-control form-control-sm" readonly>
                                </div>
                                <div class="col">
                                    <label class="small font-weight-bold text-dark">Sub Customer*</label>
                                    <input type="text" id="app_subcustomer" name="app_subcustomer" class="form-control form-control-sm" readonly>
                                </div>
                            </div>
                            <div class="form-row mb-1">
                                <div class="col">
                                    <label class="small font-weight-bold text-dark">Branch*</label>
                                    <input type="text" id="app_branch" name="app_branch" class="form-control form-control-sm" readonly>
                                </div>
                                <div class="col">
                                    <label class="small font-weight-bold text-dark">Shift</label>
                                    <input type="text" id="app_shift" name="app_shift" class="form-control form-control-sm" readonly>
                                </div>
                            </div>
                            <div class="form-row mb-1">
                                <div class="col">
                                    <label class="small font-weight-bold text-dark">Date*</label>
                                    <input type="date" class="form-control form-control-sm" name="app_date" id="app_date" readonly>
                                </div>
                                <div class="col">
                                    <label class="small font-weight-bold text-dark">Holiday</label>
                                    <input type="text" id="app_hollyday" name="app_hollyday" class="form-control form-control-sm" readonly>
                                </div>
                            </div>
                            <hr>
                            <table class="table table-striped table-bordered table-sm small" id="app_tableorder">
                                <thead>
                                    <tr>
                                        <th>Job Title</th>
                                        <th>Count</th>
                                    </tr>
                                </thead>
                                <tbody id="app_requestdetaillist"></tbody>
                            </table>
                        </div>
                        <div class="col-7">
                            <table class="table table-striped table-bordered table-sm small" id="app_allocationtbl">
                                <thead>
                                    <tr>
                                        <th>Empolyee Name</th>
                                        <th>Job Title</th>
                                    </tr>
                                </thead>
                                <tbody id="app_Detilslist"></tbody>
                            </table>
                        </div>
                    </div>
                    <input type="hidden" name="app_hidden_id" id="app_hidden_id" />
                    <input type="hidden" name="app_level" id="app_level" value="1" />
                </div>
                <div class="modal-footer p-2">
                    <button type="button" name="approve_button" id="approve_button" class="btn btn-warning px-3 btn-sm">Approve</button>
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
/* ======================================================================
 | 1. SMALL HELPERS
 * ====================================================================== */

// Builds the JSON the toast function action() needs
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

// removes a row that is not saved yet (also used by the rows added in the allocation form)
function productDelete(ctl) {
    $(ctl).parents("tr").remove();
}

// reloads both tables without losing the selected Sub Client / Branch (the old code reloaded the whole page)
function reloadTables() {
    $('#dataTable, #dataTable2').each(function () {
        if ($.fn.DataTable.isDataTable(this)) {
            $(this).DataTable().ajax.reload(null, false);
        }
    });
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


/* ======================================================================
 | 2. TABLES
 * ====================================================================== */

// the action buttons of these 2 tables are built in the controller (outline buttons),
// this makes them solid + spaced like the other pages
function styleButtons(html) {
    return '<div style="text-align: right;">' + String(html).replace(/btn-outline-/g, 'btn-').replace(/btn-sm/g, 'btn-sm mr-1') + '</div>';
}

// the same url is posted with the selected branch id
function branchData(d) {
    return $.extend({}, d, { "cusid": $("#customer").val() });
}

function loadTables() {

    // no branch selected: remove the tables (the old code asked the server for an empty branch)
    if (!$('#customer').val()) {
        $('#dataTable, #dataTable2').each(function () {
            if ($.fn.DataTable.isDataTable(this)) {
                $(this).DataTable().destroy();
                $(this).find('tbody').empty();
            }
        });
        return;
    }

    // request list
    $('#dataTable').DataTable({
        "destroy": true,
        "processing": true,
        "serverSide": true,
        ajax: {
            url: "{!! route('requestlist') !!}",
            type: "POST",
            data: branchData
        },
        "columns": [
            { data: 'id', name: 'id' },
            { data: 'namecustomer', name: 'namecustomer' },
            { data: 'namebranch', name: 'namebranch' },
            { data: 'fromdate', name: 'fromdate' },
            { data: 'todate', name: 'todate' },
            { data: 'nameshift', name: 'nameshift' },
            {
                data: 'action',
                name: 'action',
                orderable: false,
                searchable: false,
                render: function (data, type, row) {
                    return styleButtons(data);
                }
            },
        ],
        "order": [
            [2, "desc"]
        ]
    });

    // allocated list
    $('#dataTable2').DataTable({
        "destroy": true,
        "processing": true,
        "serverSide": true,
        ajax: {
            url: "{!! route('alocationlist') !!}",
            type: "POST",
            data: branchData
        },
        "columns": [
            { data: 'id', name: 'id' },
            { data: 'customername', name: 'customername' },
            { data: 'branchname', name: 'branchname' },
            { data: 'date', name: 'date' },
            { data: 'shiftname', name: 'shiftname' },
            {
                data: 'action',
                name: 'action',
                orderable: false,
                searchable: false,
                render: function (data, type, row) {
                    return styleButtons(data);
                }
            },
        ],
        "order": [
            [2, "desc"]
        ]
    });
}


/* ======================================================================
 | 3. PAGE LOAD
 * ====================================================================== */
$(document).ready(function () {

    $('#attendance_main_nav_link').addClass('active');
    $('#security_attendancelink').addClass('navbtnactive');

    $.ajaxSetup({
        headers: {
            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
        }
    });

    // ---------------- Sub Client -> Branch list ----------------
    $('#subcustomerlist').change(function () {
        var subcustomerId = $(this).val();

        $('#customer').empty().append('<option value="">Select Branch</option>');

        if (subcustomerId === '') {
            loadTables();                       // clears the tables
            return;
        }

        $.ajax({
            url: '{!! route("getbranchallocatoion", ["subcustomerId" => "id_subcustomer"]) !!}'.replace('id_subcustomer', subcustomerId),
            type: 'GET',
            dataType: 'json',
            success: function (data) {
                $.each(data, function (index, branch) {
                    $('#customer').append('<option value="' + branch.id + '">' + branch.branch_name + '</option>');
                });
            },
            error: showError
        });
    });

    // Branch selected -> load both tables
    $(document).on("change", "#customer", loadTables);

    // ---------------- allocate (opens the allocation form for a request) ----------------
    $(document).on('click', '.allocate', function () {
        var id = $(this).attr('id');

        $.ajax({
            url: '{!! route("requestdetails") !!}',
            dataType: "json",
            type: "POST",
            data: { id: id },
            success: function (data) {
                var result = data.result;

                $('#customername').val(result.name);
                $('#cusid').val(result.customer_id);
                $('#branch').val(result.branch_name);
                $('#branchid').val(result.customerbranch_id);
                $('#subcustomer').val(result.sub_name);
                $('#subcustomerid').val(result.subcustomer_id);
                $('#hollyday_id').val(result.holiday_id);
                $('#shift').val(result.shift_name);
                $('#shift_id').val(result.shift_id);
                $('#date').val(result.date);
                $('#year').val(result.year);
                $('#requestid').val(id);

                // an earlier edit can leave its data / button states in the form, so reset them
                $('#hidden_id').val('');
                $('#requestdetaillist').empty();
                $('#Detilslist').empty();
                $('#previouslist').prop('disabled', false);
                $('#Btnupdatelist').hide();
                $('#formsubmit').show();

                $('#formModal .modal-title').text('Allocate Employees');
                $('#btncreateorder').prop('disabled', false).html('Create Allocation');
                $('#action_button').html('Add');
                $('#action').val('Add');
                $('#form_result').html('');
                $('#formModal').modal('show');
            },
            error: showError
        });
    });

    // ---------------- add an employee to the allocation list ----------------
    $(document).on('click', '#formsubmit', function () {
        if (!$("#emplist")[0].checkValidity()) {
            // the form is not valid: this shows the browser's "required" messages
            $("#submitBtn").click();
            return;
        }

        var employeeID = $('#employee').val();
        var titleID = $('#title').val();
        var employee = $("#employee option:selected").text();
        var title = $("#title option:selected").text();

        // the same employee can not be in the list twice
        var alreadyAdded = $('#allocationtbl tbody tr').filter(function () {
            return $(this).find('td').eq(2).text() === String(employeeID);
        }).length;

        if (alreadyAdded > 0) {
            action(buildAction('fas fa-warning', 'This employee is already in the list', 'warning'));
            return;
        }

        $('#allocationtbl > tbody:last').append(
            '<tr class="pointer"><td>' + employee + '</td><td>' + title + '</td>' +
            '<td class="d-none">' + employeeID + '</td><td class="d-none">' + titleID + '</td>' +
            '<td><button type="button" onclick="productDelete(this);" class="btn btn-danger btn-sm"><i class="fas fa-trash-alt"></i></button></td></tr>'
        );

        $('#title').val('');
        $('#employee').val('');
    });

    // ---------------- save the allocation (insert / update) ----------------
    $(document).on('click', '#btncreateorder', function () {
        var button = $('#btncreateorder');
        var rows = $('#allocationtbl tbody tr');

        if (rows.length === 0) {
            action(buildAction('fas fa-warning', 'Add at least one employee', 'warning'));
            return;
        }

        var actionUrl = "{{ route('alloctioninsert') }}";
        if ($('#action').val() == 'Edit') {
            actionUrl = "{{ route('alloctionupdate') }}";
        }

        // every row -> { col_1: employee, col_2: title, col_3: employee id, col_4: title id ... }
        var tableData = [];
        rows.each(function () {
            var item = {};
            $(this).find('td').each(function (colIndex) {
                item["col_" + (colIndex + 1)] = $(this).text();
            });
            tableData.push(item);
        });

        var buttonHtml = button.html();
        button.prop('disabled', true).html('<i class="fas fa-circle-notch fa-spin mr-2"></i> Saving...');

        $.ajax({
            type: "POST",
            dataType: "json",
            url: actionUrl,
            data: {
                tableData: tableData,
                recordID: $('#requestid').val(),
                customer: $('#cusid').val(),
                subcustomer: $('#subcustomerid').val(),
                branch: $('#branchid').val(),
                shift: $('#shift_id').val(),
                hollyday: $('#hollyday_id').val(),
                date: $('#date').val(),
                year: $('#year').val(),
                hidden_id: $('#hidden_id').val()
            },
            success: function (result) {
                if (result.status == 1) {
                    $('#formModal').modal('hide');
                    reloadTables();
                } else {
                    button.prop('disabled', false).html(buttonHtml);
                }

                // the server sends the toast (result.action), if not build one from the message
                if (result.action) {
                    action(result.action);
                } else if (result.message) {
                    action(buildAction('fas fa-save', result.message, result.status == 1 ? 'success' : 'danger'));
                }
            },
            error: function (xhr) {
                button.prop('disabled', false).html(buttonHtml);
                showError(xhr);
            }
        });
    });

    // ---------------- edit an allocation (asks first) ----------------
    $(document).on('click', '.edit', async function () {
        var r = await Otherconfirmation("You want to Edit this ? ");
        if (r == true) {
            var id = $(this).attr('id');

            $.ajax({
                url: '{!! route("alloctionedit") !!}',
                type: 'POST',
                dataType: "json",
                data: { id: id },
                success: function (data) {
                    var main = data.result.mainData;

                    $('#customername').val(main.name);
                    $('#cusid').val(main.customer_id);
                    $('#subcustomer').val(main.sub_name);
                    $('#subcustomerid').val(main.subcustomer_id);
                    $('#branch').val(main.branch_name);
                    $('#branchid').val(main.customerbranch_id);
                    $('#hollyday_id').val(main.holiday);
                    $('#shift').val(main.shift_name);
                    $('#shift_id').val(main.shift_id);
                    $('#date').val(main.date);
                    $('#requestdetaillist').html(data.result.requestdata);
                    $('#Detilslist').html(data.result.detaildata);

                    $('#Btnupdatelist').hide();
                    $('#formsubmit').show();
                    $('#previouslist').prop('disabled', true);

                    $('#formModal .modal-title').text('Edit Employees Allocation');
                    $('#btncreateorder').prop('disabled', false).html('Update Allocation');
                    $('#hidden_id').val(id);
                    $('#action_button').html('Edit');
                    $('#action').val('Edit');
                    $('#form_result').html('');
                    $('#formModal').modal('show');
                },
                error: showError
            });
        }
    });

    // ---------------- edit one employee of the allocation ----------------
    $(document).on('click', '.btnEditlist', function () {
        var id = $(this).attr('id');

        $.ajax({
            url: '{!! route("alloctiondetailedit") !!}',
            type: 'POST',
            dataType: "json",
            data: { id: id },
            success: function (data) {
                $('#employee').val(data.result.emp_id).trigger('change');
                $('#title').val(data.result.assigndesignation_id).trigger('change');
                $('#allocationid').val(data.result.allocation_id);
                $('#allocationdeiailsid').val(data.result.id);
                $('#Btnupdatelist').show();
                $('#formsubmit').hide();
            },
            error: showError
        });
    });

    // ---------------- update that employee in the list ----------------
    $(document).on("click", "#Btnupdatelist", function () {
        var employeeID = $('#employee').val();
        var titleID = $('#title').val();
        var employee = $("#employee option:selected").text();
        var title = $("#title option:selected").text();
        var detailid = $('#allocationdeiailsid').val();
        var allocatioid = $('#allocationid').val();

        // remove the old row of this employee (the row keeps the detail id in a hidden input)
        $("#allocationtbl > tbody").find('input[name="hiddenid"]').each(function () {
            if ($(this).val() == detailid) {
                $(this).parents("tr").remove();
            }
        });

        $('#allocationtbl > tbody:last').append(
            '<tr class="pointer"><td>' + employee + '</td><td>' + title + '</td>' +
            '<td class="d-none">' + employeeID + '</td><td class="d-none">' + titleID + '</td>' +
            '<td class="d-none">' + detailid + '</td><td class="d-none">' + allocatioid + '</td>' +
            '<td><button type="button" onclick="productDelete(this);" class="btn btn-danger btn-sm"><i class="fas fa-trash-alt"></i></button></td></tr>'
        );

        $('#title').val('');
        $('#employee').val('');
        $('#Btnupdatelist').hide();
        $('#formsubmit').show();
    });

    // ---------------- delete one employee of the allocation (asks first) ----------------
    $(document).on("click", ".btnDeletelist", async function () {
        var r = await Otherconfirmation("You want to remove this ? ");
        if (r == true) {
            var button = $(this);

            $.ajax({
                type: 'POST',
                dataType: "json",
                data: { id: button.attr('id') },
                url: '{!! route("alloctiondetailedelete") !!}',
                success: function (result) {
                    // the row is removed from the open form, no page reload
                    button.closest('tr').remove();
                    reloadTables();
                    action(buildAction('fas fa-trash-alt', 'Record Remove Successfully', 'danger'));
                },
                error: showError
            });
        }
    });

    // ---------------- delete an allocation (asks first) ----------------
    $(document).on('click', '.delete', async function () {
        var r = await Otherconfirmation("You want to remove this ? ");
        if (r == true) {
            $.ajax({
                url: '{!! route("alloctiondelete") !!}',
                type: 'POST',
                dataType: "json",
                data: { id: $(this).attr('id') },
                success: function (data) {
                    reloadTables();
                    action(buildAction('fas fa-trash-alt', 'Record Remove Successfully', 'danger'));
                },
                error: showError
            });
        }
    });

    // ---------------- approve (level 1, 2 or 3 depends on the button) ----------------
    $(document).on('click', '.appL1, .appL2, .appL3', function () {
        var id = $(this).attr('id');
        var level = 3;

        if ($(this).hasClass('appL1')) {
            level = 1;
        } else if ($(this).hasClass('appL2')) {
            level = 2;
        }

        $.ajax({
            url: '{!! route("alloctionedit") !!}',
            type: 'POST',
            dataType: "json",
            data: { id: id },
            success: function (data) {
                var main = data.result.mainData;

                $('#app_customername').val(main.name);
                $('#app_subcustomer').val(main.sub_name);
                $('#app_branch').val(main.branch_name);
                $('#app_hollyday').val(main.holiday);
                $('#app_shift').val(main.shift_name);
                $('#app_date').val(main.date);
                $('#app_requestdetaillist').html(data.result.requestdata);
                $('#app_Detilslist').html(data.result.detaildata);

                // this form is read only: hide the edit / delete buttons of the employee rows
                $('#app_Detilslist .btnEditlist, #app_Detilslist .btnDeletelist').hide();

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
                url: '{!! route("alloctionapprove") !!}',
                type: 'POST',
                dataType: "json",
                data: {
                    id: $('#app_hidden_id').val(),
                    applevel: $('#app_level').val()
                },
                success: function (data) {
                    $('#approveconfirmModal').modal('hide');
                    reloadTables();
                    action(buildAction('fas fa-check', 'Record Approved Successfully', 'success'));
                },
                error: showError
            });
        }
    });

    // ---------------- previous allocation list ----------------
    $(document).on('click', '#previouslist', function () {
        $.ajax({
            url: '{!! route("pervoiuslist") !!}',
            type: 'POST',
            dataType: "json",
            data: {
                customer: $('#cusid').val(),
                subcustomer: $('#subcustomerid').val(),
                branch: $('#branchid').val(),
                shift: $('#shift_id').val(),
                date: $('#date').val()
            },
            success: function (data) {
                $('#Detilslist').html(data.result);
            },
            error: showError
        });
    });
});
</script>

@endsection