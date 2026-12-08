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
                    <span>Region Managers</span>
                </h1>
            </div>
        </div>
    </div>

    <div class="container-fluid mt-2 p-0 p-2">
        <input type="hidden" name="regionid" id="regionid" value="{{ $id }}" />
        <div class="card">
            <div class="card-body p-0 p-2">
                <div class="row">
                    <div class="col-12">
                        <button type="button" class="btn btn-primary btn-sm fa-pull-right" name="create_record" id="create_record"><i class="fas fa-plus mr-2"></i>Add Regional Managers</button>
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
                                        <th>NAME</th>
                                        <th>FROM DATE</th>
                                        <th>TO DATE</th>
                                        <th>STATUS</th>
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
    <div class="modal fade" id="formModal" data-backdrop="static" data-keyboard="false" tabindex="-1"
        aria-labelledby="staticBackdropLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header p-2">
                    <h5 class="modal-title" id="staticBackdropLabel">Add Regional Managers</h5>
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
                                    <div class="col-12">
                                        <label class="small font-weight-bold text-dark" for="officer_id">Regional Manager*</label>
                                        <select name="officer_id" id="officer_id" class="form-control form-control-sm" required>
                                        </select>
                                    </div>
                                </div>
                                <div class="form-row mb-1">
                                    <div class="col-12">
                                        <label class="small font-weight-bold text-dark" for="fromdate">From Date*</label>
                                        <input type="date" name="fromdate" id="fromdate" class="form-control form-control-sm" required />
                                    </div>
                                </div>
                                <div class="form-row mb-1">
                                    <div class="col-12">
                                        <label class="small font-weight-bold text-dark" for="todate">To Date</label>
                                        <input type="date" name="todate" id="todate" class="form-control form-control-sm" />
                                    </div>
                                </div>
                                <div class="form-group mt-3">
                                    <button type="submit" name="action_button" id="action_button" class="btn btn-primary btn-sm fa-pull-right px-4"><i class="fas fa-plus"></i>&nbsp;Add</button>
                                </div>
                                <input type="hidden" name="action" id="action" value="Add" />
                                <input type="hidden" name="hidden_id" id="hidden_id" />
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="modal fade" id="approveconfirmModal" data-backdrop="static" data-keyboard="false" tabindex="-1"
        aria-labelledby="approveBackdropLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header p-2">
                    <h5 class="modal-title" id="approveBackdropLabel">Approve Regional Manager Details</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body">
                    <form class="form-horizontal">
                        <div class="form-row mb-1">
                            <div class="col-12">
                                <label class="small font-weight-bold text-dark">Regional Manager</label>
                                <select name="app_officer_id" id="app_officer_id" class="form-control form-control-sm" disabled>
                                    <option value="">Select Regional Manager</option>
                                </select>
                            </div>
                        </div>
                        <div class="form-row mb-1">
                            <div class="col-12">
                                <label class="small font-weight-bold text-dark">From Date</label>
                                <input type="date" name="app_fromdate" id="app_fromdate" class="form-control form-control-sm" readonly />
                            </div>
                        </div>
                        <div class="form-row mb-1">
                            <div class="col-12">
                                <label class="small font-weight-bold text-dark">To Date</label>
                                <input type="date" name="app_todate" id="app_todate" class="form-control form-control-sm" readonly />
                            </div>
                        </div>
                        <input type="hidden" name="approve_hidden_id" id="approve_hidden_id" />
                        <input type="hidden" name="app_level" id="app_level" value="1" />
                    </form>
                </div>
                <div class="modal-footer p-2">
                    <button type="button" name="approve_button" id="approve_button"
                        class="btn btn-warning px-3 btn-sm">Approve</button>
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
$(document).ready(function () {

    $('#securitymaster').addClass('navbtnactive');
    $('#security_menu_link').addClass('active');

    let employee = $('#officer_id');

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

    $.ajaxSetup({
        headers: {
            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
        }
    });

    $('#dataTable').DataTable({
        "destroy": true,
        "processing": true,
        "serverSide": true,
        dom: "<'row'<'col-sm-4 mb-sm-0 mb-2'B><'col-sm-2'l><'col-sm-6'f>>" + "<'row'<'col-sm-12'tr>>" +
            "<'row'<'col-sm-5'i><'col-sm-7'p>>",
        "buttons": [{
                extend: 'csv',
                className: 'btn btn-success btn-sm',
                title: 'Regional Manager Details',
                text: '<i class="fas fa-file-csv mr-2"></i> CSV',
            },
            {
                extend: 'pdf',
                className: 'btn btn-danger btn-sm',
                title: 'Regional Manager Details',
                text: '<i class="fas fa-file-pdf mr-2"></i> PDF',
                orientation: 'portrait',
                pageSize: 'legal',
                exportOptions: {
                    columns: [0, 1, 2, 3, 4]
                },
                customize: function (doc) {
                    doc.content[1].table.widths = Array(doc.content[1].table.body[0].length + 1).join('*').split('');
                }
            },
            {
                extend: 'print',
                title: 'Regional Manager Details',
                className: 'btn btn-primary btn-sm',
                text: '<i class="fas fa-print mr-2"></i> Print',
                exportOptions: {
                    columns: [0, 1, 2, 3, 4]
                },
                customize: function (win) {
                    $(win.document.body).find('table')
                        .addClass('compact')
                        .css('font-size', 'inherit');
                },
            },
        ],
        ajax: {
            "url": "{!! route('regionalmangerlist') !!}",
            "data": {
                "region_id": $('#regionid').val()
            }
        },
        columns: [
            { data: 'id', name: 'id' },
            { data: 'employeename', name: 'employeename' },
            { data: 'fromdate', name: 'fromdate' },
            { data: 'todate', name: 'todate' },
            {
                data: 'assign_status',
                name: 'assign_status',
                render: function (data, type, row) {
                    if (data == 1) {
                        return '<div>Active</div>';
                    } else {
                        return '<div>Inactive</div>';
                    }
                }
            },
            {
                data: 'action',
                name: 'action',
                orderable: false,
                searchable: false,
                render: function (data, type, row) {
                    return '<div style="text-align: right;">' + data + '</div>';
                }
            },
        ],
        "order": [
            [2, "desc"]
        ]
    });

    // Add
    $('#create_record').click(function () {
        $('.modal-title').text('Add Regional Manager');
        $('#action_button').html('<i class="fas fa-plus"></i>&nbsp;Add');
        $('#action').val('Add');
        $('#form_result').html('');
        $('#formTitle')[0].reset();
        $('#formModal').modal('show');
    });

    $('#formTitle').on('submit', function (event) {
        event.preventDefault();
        var action_url = '';

        if ($('#action').val() == 'Add') {
            action_url = "{{ route('regionalmangerinsert') }}";
        }
        if ($('#action').val() == 'Edit') {
            action_url = "{{ route('regionalmangerupdate') }}";
        }

        var region = $('#regionid').val();
        var managerid = $('#officer_id').val();
        var fromdate = $('#fromdate').val();
        var todate = $('#todate').val();
        var hidden_id = $('#hidden_id').val();

        $.ajax({
            url: action_url,
            method: "POST",
            data: {
                manager: managerid,
                fromdate: fromdate,
                todate: todate,
                region: region,
                hidden_id: hidden_id
            },
            dataType: "json",
            success: function (data) {
                if (data.errors) {
                    action(buildAction('fas fa-warning', 'Record Error', 'danger'));
                }
                if (data.success) {
                    $('#formTitle')[0].reset();
                    $('#formModal').modal('hide');
                    actionreload(buildAction('fas fa-save', data.success, 'success'));
                }
            },
            error: function (xhr, status, error) {
                console.log('Error:', error);
                action(buildAction('fas fa-warning', 'Something went wrong!', 'danger'));
            }
        });
    });

    // Edit 
    $(document).on('click', '.edit', async function () {
        var r = await Otherconfirmation("You want to Edit this ? ");
        if (r == true) {
            var id = $(this).attr('id');
            $('#form_result').html('');

            $.ajax({
                url: '{!! route("regionalmangeredit") !!}',
                type: 'POST',
                dataType: "json",
                data: { id: id },
                success: function (data) {

                    let empOption = $("<option selected></option>").val(data.result.emp_id).text(data.result.employeename);
                    $('#officer_id').append(empOption).trigger('change');
                    $('#officer_id').val(data.result.emp_id);

                    $('#fromdate').val(data.result.fromdate);
                    $('#todate').val(data.result.todate);
                    $('#hidden_id').val(id);
                    $('.modal-title').text('Edit Regional Manager');
                    $('#action_button').html('<i class="fas fa-pencil-alt"></i>&nbsp;Edit');
                    $('#action').val('Edit');
                    $('#formModal').modal('show');
                },
                error: function (xhr, status, error) {
                    console.log('Error:', error);
                    action(buildAction('fas fa-warning', 'Something went wrong!', 'danger'));
                }
            });
        }
    });

    // Delete 
    var user_id;

    $(document).on('click', '.delete', async function () {
        var r = await Otherconfirmation("You want to remove this ? ");
        if (r == true) {
            user_id = $(this).attr('id');

            $.ajax({
                url: '{!! route("regionalmangerdelete") !!}',
                type: 'POST',
                dataType: "json",
                data: { id: user_id },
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

    // Approve - open modal for a given level
    function openApproveModal(id, level) {
        $.ajax({
            url: '{!! route("regionalmangeredit") !!}',
            type: 'POST',
            dataType: "json",
            data: { id: id },
            success: function (data) {
                  let empOption = $("<option selected></option>").val(data.result.emp_id).text(data.result.employeename);
                    $('#app_officer_id').append(empOption).trigger('change');
                    $('#app_officer_id').val(data.result.emp_id);

                $('#app_officer_id').val(data.result.emp_id);
                $('#app_fromdate').val(data.result.fromdate);
                $('#app_todate').val(data.result.todate);
                $('#approve_hidden_id').val(id);
                $('#app_level').val(level);
                $('#approveconfirmModal').modal('show');
            },
            error: function (xhr, status, error) {
                console.log('Error:', error);
                action(buildAction('fas fa-warning', 'Something went wrong!', 'danger'));
            }
        });
    }

    $(document).on('click', '.appL1', function () {
        openApproveModal($(this).attr('id'), '1');
    });

    $(document).on('click', '.appL2', function () {
        openApproveModal($(this).attr('id'), '2');
    });

    $(document).on('click', '.appL3', function () {
        openApproveModal($(this).attr('id'), '3');
    });

    // Approve (with confirmation)
    $('#approve_button').click(async function () {
        var r = await Otherconfirmation("You want to Approve this ? ");
        if (r == true) {
            var id_hidden = $('#approve_hidden_id').val();
            var applevel = $('#app_level').val();

            $.ajax({
                url: '{!! route("regionalmangerapprove") !!}',
                type: 'POST',
                dataType: "json",
                data: {
                    id: id_hidden,
                    applevel: applevel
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

});

// Activate / Deactivate with sweet alert (used by inline onclick in the action column)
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
</script>

@endsection