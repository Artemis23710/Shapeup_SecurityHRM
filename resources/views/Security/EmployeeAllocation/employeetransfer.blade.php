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

    <div class="container-fluid mt-2 p-0 p-2">
        <div class="card">
            <div class="card-body p-0 p-2">
                <div class="row">
                    <div class="col-12">
                        <button type="button" class="btn btn-primary btn-sm fa-pull-right" name="create_record" id="create_record"><i class="fas fa-plus mr-2"></i>New Transfer</button>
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
                                        <th>TRANSFER SUB REGION</th>
                                        <th>EMPLOYEE COUNT</th>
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

    {{-- ===================== NEW / EDIT TRANSFER ===================== --}}
    <div class="modal fade" id="formModal" data-backdrop="static" data-keyboard="false" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-xl">
            <div class="modal-content">
                <div class="modal-header p-2">
                    <h5 class="modal-title" id="formModalTitle">New Security Guards Transfer</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body">
                    <span id="form_result"></span>

                    {{-- step 1: choose the sub regions and search the employees --}}
                    <form method="post" id="formTitle" class="form-horizontal">
                        {{ csrf_field() }}
                        <div class="row">
                            <div class="col-4" id="fromdrop">
                                <label class="small font-weight-bold text-dark" for="subregion_from">Transfer From *</label>
                                <select name="subregion_from" id="subregion_from" class="form-control form-control-sm emptransferselect" style="width: 100%;" required>
                                    <option value="">Select Sub Region</option>
                                    @foreach($subregion as $subregions)
                                    <option value="{{ $subregions->id }}">{{ $subregions->subregion }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="col-4" id="todrop">
                                <label class="small font-weight-bold text-dark" for="subregion_to">Transfer To *</label>
                                <select name="subregion_to" id="subregion_to" class="form-control form-control-sm emptransferselect" style="width: 100%;" required>
                                    <option value="">Select Sub Region</option>
                                    @foreach($subregion as $subregions)
                                    <option value="{{ $subregions->id }}">{{ $subregions->subregion }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="col" id="serchsection">
                                <div class="container-fluid" style="padding-top: 30px;">
                                    <button type="button" id="serachbtn" class="btn btn-primary btn-sm px-4 fa-pull-right"><i class="fas fa-search"></i>&nbsp;Search</button>
                                </div>
                            </div>
                        </div>
                    </form>

                    <div class="col-12 mt-2">
                        {{-- search result (hidden when a transfer is edited) --}}
                        <div id="searchResultSection">
                            <div class="center-block fix-width scroll-inner">
                                <table class="table table-striped table-bordered table-sm small" id="tableorder" style="width:100%">
                                    <thead>
                                        <tr>
                                            <th></th>
                                            <th>#</th>
                                            <th>Service No</th>
                                            <th>Employee Name</th>
                                            <th>From</th>
                                            <th>To</th>
                                            <th>From Date</th>
                                            <th>To Date</th>
                                            <th>Action</th>
                                        </tr>
                                    </thead>
                                </table>
                            </div>
                        </div>

                        {{-- employees that will be transferred --}}
                        <div class="center-block fix-width scroll-inner mt-3">
                            <table class="table table-striped table-bordered table-sm small nowrap" id="tblcopylist" style="width:100%">
                                <thead>
                                    <tr>
                                        <th>#</th>
                                        <th>Service No</th>
                                        <th>Employee Name</th>
                                        <th>From</th>
                                        <th>To</th>
                                        <th>From Date</th>
                                        <th>To Date</th>
                                        <th>Action</th>
                                    </tr>
                                </thead>
                                <tbody id="transferlist"></tbody>
                            </table>
                        </div>

                        <div class="form-group mt-2">
                            <button type="button" name="btncreateorder" id="btncreateorder" class="btn btn-primary btn-sm fa-pull-right px-4"><i class="fas fa-plus"></i>&nbsp;Create Transfer</button>
                            <input type="hidden" name="hidden_id" id="hidden_id">
                            <input type="hidden" name="action" id="action" value="Add">
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>


    <div class="modal fade" id="approveconfirmModal" data-backdrop="static" data-keyboard="false" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-xl">
            <div class="modal-content">
                <div class="modal-header p-2">
                    <h5 class="modal-title" id="approveModalTitle">Approve Security Guards Transfer Details</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body">
                    <div class="row">
                        <div class="col-4">
                            <label class="small font-weight-bold text-dark" for="app_subregion_to">Transfer To *</label>
                            <select name="app_subregion_to" id="app_subregion_to" class="form-control form-control-sm" disabled>
                                <option value="">Select Sub Region</option>
                                @foreach($subregion as $subregions)
                                <option value="{{ $subregions->id }}">{{ $subregions->subregion }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>
                    <div class="col-12 mt-3">
                        <div class="center-block fix-width scroll-inner">
                            <table class="table table-striped table-bordered table-sm small nowrap" id="app_tblcopylist" style="width:100%">
                                <thead>
                                    <tr>
                                        <th>#</th>
                                        <th>Service No</th>
                                        <th>Employee Name</th>
                                        <th>From</th>
                                        <th>To</th>
                                        <th>From Date</th>
                                        <th>To Date</th>
                                    </tr>
                                </thead>
                                <tbody id="app_transferlist"></tbody>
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

function warn(message) {
    action(buildAction('fas fa-warning', message, 'warning'));
}

// removes a row that is not saved yet (used by the rows added in the form)
function productDelete(ctl) {
    $(ctl).parents("tr").remove();
}

// reloads the main table without going back to page 1 (the old code reloaded the whole page)
function reloadMainTable() {
    $('#dataTable').DataTable().ajax.reload(null, false);
}

// the action buttons are built in the controller (outline buttons),
// this makes them solid + spaced like the other pages
function styleButtons(html) {
    return '<div style="text-align: right;">' + String(html).replace(/btn-outline-/g, 'btn-').replace(/btn-sm/g, 'btn-sm mr-1') + '</div>';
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



// table rows -> array.  col_1 = employee id, col_2 = service no, col_3 = name, col_4 = from, col_5 = to,
// col_6 = from date, col_7 = to date ...
// When a saved transfer is edited the dates are inputs, so their values are read.
function collectRows(isEdit) {
    var rows = [];

    $('#tblcopylist tbody tr').each(function () {
        var item = {};

        $(this).find('td').each(function (colIndex) {
            if (isEdit && colIndex === 5) {
                item["col_6"] = $(this).find('input[name="fromdate"]').val();
            } else if (isEdit && colIndex === 6) {
                item["col_7"] = $(this).find('input[name="todate"]').val();
            } else {
                item["col_" + (colIndex + 1)] = $(this).text();
            }
        });

        rows.push(item);
    });

    return rows;
}

// shows the answer of the server (the server sends the toast in result.action)
function showResult(result) {
    if (result.action) {
        action(result.action);
    } else if (result.message) {
        action(buildAction('fas fa-save', result.message, result.status == 1 ? 'success' : 'danger'));
    }
}

// sends the insert / update, closes the form and reloads the table when it worked
function sendTransfer(url, data, button, buttonHtml) {
    $.ajax({
        method: "POST",
        dataType: "json",
        url: url,
        data: $.extend({ _token: '{{ csrf_token() }}' }, data),
        success: function (result) {
            if (result.status == 1) {
                $('#formModal').modal('hide');
                reloadMainTable();
            } else {
                button.prop('disabled', false).html(buttonHtml);
            }
            showResult(result);
        },
        error: function (xhr) {
            button.prop('disabled', false).html(buttonHtml);
            showError(xhr);
        }
    });
}

function saveTransfer() {
    var button = $('#btncreateorder');
    var isEdit = ($('#action').val() == 'Edit');
    var rows = collectRows(isEdit);
    var subregionTo = $('#subregion_to').val();

    if (rows.length === 0) {
        warn('Add at least one employee to the list');
        return;
    }
    if (!subregionTo) {
        warn('Select the sub region to transfer to');
        return;
    }

    var buttonHtml = button.html();
    button.prop('disabled', true).html('<i class="fas fa-circle-notch fa-spin mr-2"></i> Saving...');   // stops double click

    var data = {
        tableData: rows,
        subregionto: subregionTo,
        hidden_id: $('#hidden_id').val()
    };

    // edit: just update
    if (isEdit) {
        sendTransfer("{{ route('emptransferupdate') }}", data, button, buttonHtml);
        return;
    }

    // new transfer: first check that none of the employees already has a transfer
    $.ajax({
        method: "POST",
        dataType: "json",
        url: '{!! route("emptransfervalidate") !!}',
        data: {
            _token: '{{ csrf_token() }}',
            tableData: rows
        },
        success: function (result) {
            // remove the red color of an earlier check
            $('#tblcopylist tbody tr').css('background-color', '').css('color', '');

            if (result.anyExistingTransfer == 1) {
                // the employees that already have a transfer are shown in red
                $('#tblcopylist tbody tr').each(function () {
                    var empid = $(this).find('td:first').text().trim();

                    var found = $.grep(result.results, function (item) {
                        return String(item.empid) === empid && item.exists === 1;
                    });

                    if (found.length > 0) {
                        $(this).css('background-color', '#C24641').css('color', 'white');
                    }
                });

                button.prop('disabled', false).html(buttonHtml);
                warn('Some employees already have a transfer (shown in red). Remove them from the list.');
                return;
            }

            sendTransfer("{{ route('emptransferinsert') }}", data, button, buttonHtml);
        },
        error: function (xhr) {
            button.prop('disabled', false).html(buttonHtml);
            showError(xhr);
        }
    });
}


$(document).ready(function () {

    $('#security_menu_link').addClass('active');
    $('#security_attendancelink').addClass('navbtnactive');

    $.ajaxSetup({
        headers: {
            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
        }
    });

    $('.emptransferselect').select2({
        dropdownParent: $('#formModal')
    });

    // ---------------- main table ----------------
    $('#dataTable').DataTable({
        "destroy": true,
        "processing": true,
        "serverSide": true,
        dom: "<'row'<'col-sm-4 mb-sm-0 mb-2'B><'col-sm-2'l><'col-sm-6'f>>" + "<'row'<'col-sm-12'tr>>" +
            "<'row'<'col-sm-5'i><'col-sm-7'p>>",
        "buttons": [{
                extend: 'csv',
                className: 'btn btn-success btn-sm',
                title: 'Employee Transfer Details',
                text: '<i class="fas fa-file-csv mr-2"></i> CSV',
                exportOptions: {
                    columns: [0, 1, 2]
                }
            },
            {
                extend: 'pdf',
                className: 'btn btn-danger btn-sm',
                title: 'Employee Transfer Details',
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
                title: 'Employee Transfer Details',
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
            url: "{!! route('emptransferlist') !!}",
        },
        columns: [
            { data: 'id', name: 'transid' },
            { data: 'transferregion', name: 'transferregion' },
            { data: 'details_count', name: 'details_count' },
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
            [0, "desc"]
        ]
    });

    // ---------------- new transfer ----------------
    $('#create_record').click(function () {
        $('#formModalTitle').text('New Security Guards Transfer');
        $('#btncreateorder').prop('disabled', false).html('<i class="fas fa-plus"></i>&nbsp;Create Transfer');
        $('#action').val('Add');
        $('#hidden_id').val('');
        $('#form_result').html('');

        // select2 boxes ('change.select2' only refreshes the box)
        $('#subregion_from, #subregion_to').val('').trigger('change.select2');

        // remove the search result of an earlier search + the employees of the list
        if ($.fn.DataTable.isDataTable('#tableorder')) {
            $('#tableorder').DataTable().destroy();
            $('#tableorder tbody').empty();
        }
        $('#tblcopylist tbody').empty();

        // an edit hides these parts, so show them again
        $('#searchResultSection, #fromdrop, #todrop, #serchsection').show();

        $('#formModal').modal('show');
    });

    // ---------------- search employees ----------------
    var searchTable;

    $('#serachbtn').click(function () {
        var subregionFrom = $('#subregion_from').val();
        var subregionTo = $('#subregion_to').val();

        // the old code checked the text of the options, which is never empty ("Select Sub Region")
        if (!subregionFrom || !subregionTo) {
            warn('Select both sub regions');
            return;
        }
        if (subregionFrom == subregionTo) {
            warn('Transfer From and Transfer To can not be the same');
            return;
        }

        searchTable = $('#tableorder').DataTable({
            "destroy": true,
            processing: true,
            serverSide: true,
            ajax: {
                url: "{!! route('transferemployeedetails') !!}",
                type: "POST",
                dataType: "json",
                data: {
                    _token: '{{ csrf_token() }}',
                    subregion_from: subregionFrom,
                    subregion_to: subregionTo,
                    tosubregion: $("#subregion_to option:selected").text(),
                    fromsubregion: $("#subregion_from option:selected").text()
                },
            },
            columns: [
                {
                    data: null,
                    orderable: false,
                    render: function (data, type, row) {
                        return '<input type="checkbox" class="row-select-checkbox selectCheck removeIt">';
                    }
                },
                { data: 'emp_id', name: 'emp_id' },
                { data: 'service_no', name: 'service_no' },
                { data: 'emp_name_with_initial', name: 'emp_name_with_initial' },
                { data: 'fromsubregion', name: 'fromsubregion' },
                { data: 'tosubregion', name: 'tosubregion' },
                {
                    data: 'from_date',
                    name: 'from_date',
                    render: function (data, type, row) {
                        return '<input type="date" class="form-control form-control-sm" name="fromdate">';
                    }
                },
                {
                    data: 'to_date',
                    name: 'to_date',
                    render: function (data, type, row) {
                        return '<input type="date" class="form-control form-control-sm" name="todate">';
                    }
                },
                {
                    data: 'action',
                    name: 'action',
                    orderable: false,
                    searchable: false,
                    render: function (data, type, row) {
                        return styleButtons(data);
                    }
                }
            ],
            "order": [
                [1, "asc"]
            ],
            lengthMenu: [
                [10, 25, 50, -1],
                [10, 25, 50, 'All'],
            ],
        });
    });

    // ---------------- add an employee of the search result to the transfer list ----------------
    $('#tableorder').on('click', '.add-row', function () {
        var row = $(this).closest('tr');
        var data = searchTable.row(row).data();

        var fromDate = row.find('input[name="fromdate"]').val();
        var toDate = row.find('input[name="todate"]').val();

        if (fromDate && toDate && toDate < fromDate) {
            warn('To Date can not be before From Date');
            return;
        }

        // the same employee can not be in the list twice
        var alreadyAdded = $('#tblcopylist tbody tr').filter(function () {
            return $(this).find('td:first').text().trim() === String(data.id);
        }).length;

        if (alreadyAdded > 0) {
            warn('This employee is already in the list');
            return;
        }

        // tick the checkbox of the row
        row.find('input[type="checkbox"]').prop('checked', true);

        $('#tblcopylist > tbody:last').append(
            '<tr class="pointer">' +
            '<td>' + data.emp_id + '</td>' +
            '<td>' + data.service_no + '</td>' +
            '<td>' + data.emp_name_with_initial + '</td>' +
            '<td>' + data.fromsubregion + '</td>' +
            '<td>' + data.tosubregion + '</td>' +
            '<td>' + fromDate + '</td>' +
            '<td>' + toDate + '</td>' +
            '<td class="d-none">' + $('#subregion_from').val() + '</td>' +
            '<td><button type="button" onclick="productDelete(this);" class="btn btn-danger btn-sm"><i class="fas fa-trash-alt"></i></button></td>' +
            '</tr>'
        );
    });

    // Create Transfer / Update button
    $('#btncreateorder').click(function () {
        saveTransfer();
    });

    // ---------------- edit (asks first) ----------------
    $(document).on('click', '.edit', async function () {
        var r = await Otherconfirmation("You want to Edit this ? ");
        if (r == true) {
            var id = $(this).attr('id');

            $.ajax({
                url: '{!! route("emptransferedit") !!}',
                type: 'POST',
                dataType: "json",
                data: { id: id },
                success: function (data) {
                    $('#subregion_to').val(data.result.mainData.subregion_id_to).trigger('change.select2');
                    $('#transferlist').html(data.result.detaildata);

                    // only the saved employees are edited: no search
                    $('#searchResultSection, #fromdrop, #todrop, #serchsection').hide();

                    $('#hidden_id').val(id);
                    $('#action').val('Edit');
                    $('#formModalTitle').text('Edit Security Guards Transfer');
                    $('#btncreateorder').prop('disabled', false).html('<i class="fas fa-pencil-alt"></i>&nbsp;Update');
                    $('#form_result').html('');
                    $('#formModal').modal('show');
                },
                error: showError
            });
        }
    });

    // ---------------- remove one employee of a saved transfer (asks first) ----------------
    $(document).on('click', '.btnDeletelist', async function () {
        var r = await Otherconfirmation("You want to remove this ? ");
        if (r == true) {
            var row = $(this).closest('tr');

            $.ajax({
                url: '{!! route("transferdetailedelete") !!}',
                type: 'POST',
                dataType: "json",
                data: { id: $(this).attr('id') },
                success: function (data) {
                    // the row is removed only after the server removed it
                    row.remove();
                    reloadMainTable();
                    action(buildAction('fas fa-trash-alt', 'Record Remove Successfully', 'danger'));
                },
                error: showError
            });
        }
    });

    // ---------------- delete a whole transfer (asks first) ----------------
    $(document).on('click', '.delete', async function () {
        var r = await Otherconfirmation("You want to remove this ? ");
        if (r == true) {
            $.ajax({
                url: '{!! route("emptransferdelete") !!}',
                type: 'POST',
                dataType: "json",
                data: { id: $(this).attr('id') },
                success: function (data) {
                    reloadMainTable();
                    action(buildAction('fas fa-trash-alt', 'Record Remove Successfully', 'danger'));
                },
                error: showError
            });
        }
    });

    // ---------------- approve / view (the same form) ----------------
    function openApproveForm(id, level, viewOnly) {
        $.ajax({
            url: '{!! route("transferdetailapprove") !!}',
            type: 'POST',
            dataType: "json",
            data: { id: id },
            success: function (data) {
                $('#app_subregion_to').val(data.result.mainData.subregion_id_to);
                $('#app_transferlist').html(data.result.detaildata);

                $('#app_hidden_id').val(id);
                $('#app_level').val(level);

                // view: no Approve button
                $('#approve_button').toggle(!viewOnly);
                $('#approveModalTitle').text(viewOnly ? 'View Security Guard Transfer' : 'Approve Security Guards Transfer Details');

                $('#approveconfirmModal').modal('show');
            },
            error: showError
        });
    }

    // approve level 1, 2 or 3 depends on the button
    $(document).on('click', '.appL1, .appL2, .appL3', function () {
        var level = 3;

        if ($(this).hasClass('appL1')) {
            level = 1;
        } else if ($(this).hasClass('appL2')) {
            level = 2;
        }

        openApproveForm($(this).attr('id'), level, false);
    });

    $(document).on('click', '.view', function () {
        openApproveForm($(this).attr('id'), 1, true);
    });

    // Approve button (asks first)
    $('#approve_button').click(async function () {
        var r = await Otherconfirmation("You want to Approve this ? ");
        if (r == true) {
            $.ajax({
                url: '{!! route("transferapprove") !!}',
                type: 'POST',
                dataType: "json",
                data: {
                    id: $('#app_hidden_id').val(),
                    applevel: $('#app_level').val()
                },
                success: function (data) {
                    $('#approveconfirmModal').modal('hide');
                    reloadMainTable();
                    action(buildAction('fas fa-check', 'Record Approved Successfully', 'success'));
                },
                error: showError
            });
        }
    });
});
</script>

@endsection