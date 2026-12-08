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
                    <span>Client Branch Contacts</span>
                </h1>
            </div>
        </div>
    </div>

    <div class="container-fluid mt-2 p-0 p-2">
        <input type="hidden" name="customerid" id="customerid" value="{{ $id ?? '' }}" />
        <div class="card">
            <div class="card-body p-0 p-2">
                <div class="row">
                    <div class="col-12">
                        <button type="button" class="btn btn-primary btn-sm fa-pull-right" name="create_record" id="create_record"><i class="fas fa-plus mr-2"></i>Add Contact</button>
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
                                        <th>CONTACT</th>
                                        <th>DESIGNATION</th>
                                        <th>EMAIL</th>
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
                    <h5 class="modal-title" id="staticBackdropLabel">Add Contact</h5>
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
                                        <label class="small font-weight-bold text-dark" for="conname">Name*</label>
                                        <input type="text" name="conname" id="conname" class="form-control form-control-sm" required />
                                    </div>
                                </div>
                                <div class="form-row mb-1">
                                    <div class="col-12">
                                        <label class="small font-weight-bold text-dark" for="contact">Contact*</label>
                                        <input type="text" name="contact" id="contact" class="form-control form-control-sm" required />
                                    </div>
                                </div>
                                <div class="form-row mb-1">
                                    <div class="col-12">
                                        <label class="small font-weight-bold text-dark" for="designation">Designation*</label>
                                        <input type="text" name="designation" id="designation" class="form-control form-control-sm" required />
                                    </div>
                                </div>
                                <div class="form-row mb-1">
                                    <div class="col-12">
                                        <label class="small font-weight-bold text-dark" for="email">Email*</label>
                                        <input type="text" name="email" id="email" class="form-control form-control-sm" required />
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

    $('#dataTable').DataTable({
        "destroy": true,
        "processing": true,
        "serverSide": true,
        dom: "<'row'<'col-sm-4 mb-sm-0 mb-2'B><'col-sm-2'l><'col-sm-6'f>>" + "<'row'<'col-sm-12'tr>>" +
            "<'row'<'col-sm-5'i><'col-sm-7'p>>",
        "buttons": [{
                extend: 'csv',
                className: 'btn btn-success btn-sm',
                title: 'Client Branch Contact Details',
                text: '<i class="fas fa-file-csv mr-2"></i> CSV',
                exportOptions: {
                    columns: [0, 1, 2, 3, 4]
                }
            },
            {
                extend: 'pdf',
                className: 'btn btn-danger btn-sm',
                title: 'Client Branch Contact Details',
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
                title: 'Client Branch Contact Details',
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
            "url": "{!! route('branchcontactlist') !!}",
            "data": {
                "cus_id": $('#customerid').val()
            }
        },
        columns: [
            { data: 'id', name: 'id' },
            { data: 'name', name: 'name' },
            { data: 'contact', name: 'contact' },
            { data: 'designation', name: 'designation' },
            { data: 'email', name: 'email' },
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
        $('.modal-title').text('Add Contact');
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
            action_url = "{{ route('branchcontactinsert') }}";
        }
        if ($('#action').val() == 'Edit') {
            action_url = "{{ route('branchcontactupdate') }}";
        }

        var cusid = $('#customerid').val();
        var conname = $('#conname').val();
        var contact = $('#contact').val();
        var designation = $('#designation').val();
        var email = $('#email').val();
        var hidden_id = $('#hidden_id').val();

        $.ajax({
            url: action_url,
            method: "POST",
            data: {
                conname: conname,
                contact: contact,
                designation: designation,
                email: email,
                cusid: cusid,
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

    // Edit (with confirmation)
    $(document).on('click', '.edit', async function () {
        var r = await Otherconfirmation("You want to Edit this ? ");
        if (r == true) {
            var id = $(this).attr('id');
            $('#form_result').html('');

            $.ajax({
                url: '{!! route("branchcontactedit") !!}',
                type: 'POST',
                dataType: "json",
                data: { id: id },
                success: function (data) {
                    $('#conname').val(data.result.name);
                    $('#contact').val(data.result.contact);
                    $('#designation').val(data.result.designation);
                    $('#email').val(data.result.email);
                    $('#hidden_id').val(id);
                    $('.modal-title').text('Edit Contact');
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
                url: '{!! route("branchcontactdelete") !!}',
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