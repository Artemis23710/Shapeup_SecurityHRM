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
                    <span>Sub Client</span>
                </h1>
            </div>
        </div>
    </div>

    <div class="container-fluid mt-2 p-0 p-2">
        <div class="card">
            <div class="card-body p-0 p-2">
                <div class="row">
                    <div class="col-12">
                        <button type="button" class="btn btn-primary btn-sm fa-pull-right" name="create_record" id="create_record"><i class="fas fa-plus mr-2"></i>Add Sub Clients</button>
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
                                        <th>CLIENT</th>
                                        <th>NAME</th>
                                        <th>PAY BY</th>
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
                    <h5 class="modal-title" id="staticBackdropLabel">Add Sub Clients</h5>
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
                                        <label class="small font-weight-bold text-dark" for="customer_id">Client*</label>
                                        <select name="customer_id" id="customer_id" class="form-control form-control-sm" style="width: 100%;" required>
                                            <option value="">Select Client</option>
                                            @foreach($customers as $customer)
                                                <option value="{{$customer->id}}">{{$customer->name}}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                </div>
                                <div class="form-row mb-1">
                                    <div class="col-12">
                                        <label class="small font-weight-bold text-dark" for="cusname">Name*</label>
                                        <input type="text" name="cusname" id="cusname" class="form-control form-control-sm" required />
                                    </div>
                                </div>
                                <div class="form-row mb-1">
                                    <div class="col-12">
                                        <label class="small font-weight-bold text-dark" for="subregion_id">Area*</label>
                                        <select name="subregion_id" id="subregion_id" class="form-control form-control-sm" style="width: 100%;">
                                            <option value="">Select Area</option>
                                            @foreach($subregions as $region)
                                                <option value="{{$region->id}}">{{$region->subregion}}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                </div>
                                <div class="form-row mb-1">
                                    <div class="col-12">
                                        <label class="small font-weight-bold text-dark">Address</label>
                                        <input type="text" name="line_1" id="line_1" class="form-control form-control-sm mb-2" placeholder="Line 1" />
                                        <input type="text" name="line_2" id="line_2" class="form-control form-control-sm mb-2" placeholder="Line 2" />
                                        <input type="text" name="line_3" id="line_3" class="form-control form-control-sm" placeholder="Line 3" />
                                    </div>
                                </div>
                                <div class="form-row mt-3 mb-1">
                                    <div class="col-12">
                                        <label class="small font-weight-bold text-dark">Pay By*</label>&nbsp;&nbsp;&nbsp;
                                        <input id="company" type="radio" name="payby" class="checkbox" value="1" required>
                                        <label class="small font-weight-bold text-dark" for="company">Company</label>
                                        &nbsp;&nbsp;
                                        <input id="branch" type="radio" name="payby" class="checkbox" value="2" required>
                                        <label class="small font-weight-bold text-dark" for="branch">Branch</label>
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
                    <h5 class="modal-title" id="approveBackdropLabel">Approve Sub Client Details</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body">
                    <form class="form-horizontal">
                        <div class="form-row mb-1">
                            <div class="col-12">
                                <label class="small font-weight-bold text-dark">Client</label>
                                <select name="app_customer_id" id="app_customer_id" class="form-control form-control-sm" disabled>
                                    <option value="">Select Client</option>
                                    @foreach($customers as $customer)
                                        <option value="{{$customer->id}}">{{$customer->name}}</option>
                                    @endforeach
                                </select>
                            </div>
                        </div>
                        <div class="form-row mb-1">
                            <div class="col-12">
                                <label class="small font-weight-bold text-dark">Name</label>
                                <input type="text" name="app_cusname" id="app_cusname" class="form-control form-control-sm" readonly />
                            </div>
                        </div>
                        <div class="form-row mb-1">
                            <div class="col-12">
                                <label class="small font-weight-bold text-dark">Area</label>
                                <select name="app_subregion_id" id="app_subregion_id" class="form-control form-control-sm" disabled>
                                    <option value="">Select Area</option>
                                    @foreach($subregions as $region)
                                        <option value="{{$region->id}}">{{$region->subregion}}</option>
                                    @endforeach
                                </select>
                            </div>
                        </div>
                        <div class="form-row mb-1">
                            <div class="col-12">
                                <label class="small font-weight-bold text-dark">Address</label>
                                <input type="text" name="app_line_1" id="app_line_1" class="form-control form-control-sm mb-2" placeholder="Line 1" readonly />
                                <input type="text" name="app_line_2" id="app_line_2" class="form-control form-control-sm mb-2" placeholder="Line 2" readonly />
                                <input type="text" name="app_line_3" id="app_line_3" class="form-control form-control-sm" placeholder="Line 3" readonly />
                            </div>
                        </div>
                        <div class="form-row mb-1">
                            <div class="col-12">
                                <label class="small font-weight-bold text-dark">Pay By</label>
                                <input type="text" name="app_payby" id="app_payby" class="form-control form-control-sm" readonly />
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

    $.ajaxSetup({
        headers: {
            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
        }
    });

    $('#subregion_id').select2({
        dropdownParent: $('#formModal')
    });
    $('#customer_id').select2({
        dropdownParent: $('#formModal')
    });

    function resetSelects() {
        $('#customer_id').val('').trigger('change');
        $('#subregion_id').val('').trigger('change');
    }

    $('#dataTable').DataTable({
        "destroy": true,
        "processing": true,
        "serverSide": true,
        dom: "<'row'<'col-sm-4 mb-sm-0 mb-2'B><'col-sm-2'l><'col-sm-6'f>>" + "<'row'<'col-sm-12'tr>>" +
            "<'row'<'col-sm-5'i><'col-sm-7'p>>",
        "buttons": [{
                extend: 'csv',
                className: 'btn btn-success btn-sm',
                title: 'Sub Client Details',
                text: '<i class="fas fa-file-csv mr-2"></i> CSV',
            },
            {
                extend: 'pdf',
                className: 'btn btn-danger btn-sm',
                title: 'Sub Client Details',
                text: '<i class="fas fa-file-pdf mr-2"></i> PDF',
                orientation: 'portrait',
                pageSize: 'legal',
                customize: function (doc) {
                    doc.content[1].table.widths = Array(doc.content[1].table.body[0].length + 1).join('*').split('');
                }
            },
            {
                extend: 'print',
                title: 'Sub Client Details',
                className: 'btn btn-primary btn-sm',
                text: '<i class="fas fa-print mr-2"></i> Print',
                customize: function (win) {
                    $(win.document.body).find('table')
                        .addClass('compact')
                        .css('font-size', 'inherit');
                },
            },
        ],
        ajax: {
            "url": "{!! route('subcustomerlist') !!}",
        },
        columns: [
            { data: 'id', name: 'id' },
            { data: 'name', name: 'name' },
            { data: 'sub_name', name: 'sub_name' },
            { data: 'payby', name: 'payby' },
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
            [0, "desc"]
        ]
    });

    // Add
    $('#create_record').click(function () {
        $('.modal-title').text('Add Sub Client');
        $('#action_button').html('<i class="fas fa-plus"></i>&nbsp;Add');
        $('#action').val('Add');
        $('#form_result').html('');
        $('#formTitle')[0].reset();
        resetSelects();
        $('#formModal').modal('show');
    });

    $('#formTitle').on('submit', function (event) {
        event.preventDefault();
        var action_url = '';

        if ($('#action').val() == 'Add') {
            action_url = "{{ route('subcustomerinsert') }}";
        }
        if ($('#action').val() == 'Edit') {
            action_url = "{{ route('subcustomerupdate') }}";
        }

        $.ajax({
            url: action_url,
            method: "POST",
            data: $(this).serialize(),
            dataType: "json",
            success: function (data) {
                if (data.errors) {
                    action(buildAction('fas fa-warning', 'Record Error', 'danger'));
                }
                if (data.success) {
                    $('#formTitle')[0].reset();
                    resetSelects();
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

    // Edit (with confirmation)
    $(document).on('click', '.edit', async function () {
        var r = await Otherconfirmation("You want to Edit this ? ");
        if (r == true) {
            var id = $(this).attr('id');
            $('#form_result').html('');

            $.ajax({
                url: '{!! route("subcustomeredit") !!}',
                type: 'POST',
                dataType: "json",
                data: { id: id },
                success: function (data) {
                    $('#cusname').val(data.result.sub_name);
                    $('#subregion_id').val(data.result.subregion_id).trigger('change');
                    $('#customer_id').val(data.result.customer_id).trigger('change');
                    $('#line_1').val(data.result.address1);
                    $('#line_2').val(data.result.address2);
                    $('#line_3').val(data.result.city);

                    if (data.result.pay_by == 1) {
                        $('#company').prop('checked', true);
                    } else {
                        $('#branch').prop('checked', true);
                    }

                    $('#hidden_id').val(id);
                    $('.modal-title').text('Edit Sub Client');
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

    // Delete (with confirmation)
    var user_id;

    $(document).on('click', '.delete', async function () {
        var r = await Otherconfirmation("You want to remove this ? ");
        if (r == true) {
            user_id = $(this).attr('id');

            $.ajax({
                url: '{!! route("subcustomerdelete") !!}',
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
            url: '{!! route("subcustomeredit") !!}',
            type: 'POST',
            dataType: "json",
            data: { id: id },
            success: function (data) {
                $('#app_cusname').val(data.result.sub_name);
                $('#app_subregion_id').val(data.result.subregion_id);
                $('#app_customer_id').val(data.result.customer_id);
                $('#app_line_1').val(data.result.address1);
                $('#app_line_2').val(data.result.address2);
                $('#app_line_3').val(data.result.city);

                if (data.result.pay_by == 1) {
                    $('#app_payby').val('Company');
                } else {
                    $('#app_payby').val('Branch');
                }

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
                url: '{!! route("subcustomerapprove") !!}',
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