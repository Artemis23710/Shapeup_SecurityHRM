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
                    <span>Attendance Final Approvel</span>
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
                                <button type="button" id="approve" class="btn btn-primary btn-sm px-3"><i class="fas fa-check mr-2"></i>Final Approve</button>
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
                                        <th>EMPLOYEE</th>
                                        <th>EPF NO</th>
                                        <th>SERVICE NO</th>
                                        <th>TOTAL WORK SHIFTS</th>
                                        <th>TOTAL LEAVE</th>
                                        <th>TOTAL ABSENT</th>
                                        <th>TOTAL EXTRA OT HOURS</th>
                                        <th>TOTAL SATURDAY SHIFTS</th>
                                        <th>TOTAL SPECIAL DAY SHIFTS</th>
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
                                    <label class="small font-weight-bolder text-dark">Month*</label>
                                    <input type="month" class="form-control form-control-sm" name="selected_month" id="selected_month">
                                </div>
                            </li>
                            <li class="mb-2">
                                <div class="col-md-12">
                                    <label class="small font-weight-bolder text-dark">Sub Region*</label>
                                    <select name="subregion" id="subregion" class="form-control form-control-sm attendanceselect2" style="width: 100%;">
                                        <option value="">Select Sub Region</option>
                                        @foreach($subregions as $region)
                                        <option value="{{$region->id}}">{{$region->subregion}}</option>
                                        @endforeach
                                    </select>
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
    $('#attendancefinalapproval').addClass('navbtnactive');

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

    // ---------------- table ----------------
    // month and sub region of the records shown in the table
    var loaded = { month: '', subregion: '' };

    var exportOptions = { columns: ':not(:first-child)' };   // without checkbox

    function textColumn(name) {
        return { data: name, className: 'text-dark' };
    }

    function load_dt(month, subregion) {
        loaded = { month: month, subregion: subregion };
        $('#dataTable tbody').empty();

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
                    title: 'Attendance Final Approvel',
                    text: '<i class="fas fa-file-csv mr-2"></i> CSV',
                    exportOptions: exportOptions
                },
                {
                    extend: 'pdf',
                    className: 'btn btn-danger btn-sm',
                    title: 'Attendance Final Approvel',
                    text: '<i class="fas fa-file-pdf mr-2"></i> PDF',
                    orientation: 'landscape',
                    pageSize: 'legal',
                    exportOptions: exportOptions,
                    customize: function (doc) {
                        doc.content[1].table.widths = Array(doc.content[1].table.body[0].length + 1).join('*').split('');
                    }
                },
                {
                    extend: 'print',
                    className: 'btn btn-primary btn-sm',
                    title: 'Attendance Final Approvel',
                    text: '<i class="fas fa-print mr-2"></i> Print',
                    exportOptions: exportOptions,
                    customize: function (win) {
                        $(win.document.body).find('table').addClass('compact').css('font-size', 'inherit');
                    }
                }
            ],
            ajax: {
                url: scripturl + '/Security/attendancefinalapprovelist.php',
                type: 'POST',
                data: { selected_month: month, subregion: subregion }
            },
            order: [[1, 'asc']],   // Employee name
            columns: [
                {
                    data: null,
                    orderable: false,
                    searchable: false,
                    render: function () {
                        return '<input type="checkbox" class="selectCheck">';
                    }
                },
                textColumn('empname'),
                textColumn('epfno'),
                textColumn('serviceno'),
                textColumn('total_work_days'),
                textColumn('total_leaves'),
                textColumn('total_absent'),
                textColumn('total_extraot_hours'),
                textColumn('total_saturdayshifts'),
                textColumn('total_specialdaysshifts')
            ],
            drawCallback: function () {
                $('#selectAll').prop('checked', false);
                $('[data-toggle="tooltip"]').tooltip();
            }
        });
    }

    // message shown before the first search
    $('#dataTable tbody').html(
        '<tr><td colspan="10" class="text-center py-5">' +
        '<i class="fas fa-filter fa-3x text-muted mb-2"></i>' +
        '<h4 class="text-muted mb-2">No Records Found</h4>' +
        '<p class="text-muted">Use the filter options to get records</p>' +
        '</td></tr>'
    );

    // ---------------- filter panel ----------------
    $('#formFilter').on('submit', function (e) {
        e.preventDefault();
        var month = $('#selected_month').val();
        var subregion = $('#subregion').val();

        if (!month || !subregion) {
            action(buildAction('fas fa-warning', 'Please select Month and Sub Region', 'warning'));
            return;
        }

        load_dt(month, subregion);
        closeOffcanvasSmoothly();
    });

    $('#btn-reset').on('click', function () {
        $('#formFilter')[0].reset();
        $('#subregion').val('').trigger('change');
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
            var row = table.row($(this).closest('tr')).data();

            return {
                empid: row.empid,
                epfno: row.epfno,
                totalworkdays: row.total_work_days,
                totalleaves: row.total_leaves,
                totalabsent: row.total_absent,
                totalextra: row.total_extraot_hours,
                totalsaturdayshifts: row.total_saturdayshifts,
                totalspecialdaysshifts: row.total_specialdaysshifts,
                totalshifthours: row.total_shift_hours
            };
        }).get();
    }

    // ---------------- final approve (asks first) ----------------
    $('#approve').on('click', async function () {
        var button = $(this);
        var records = selectedRows();

        if (!records.length) {
            action(buildAction('fas fa-warning', 'Select rows to Final Approve', 'warning'));
            return;
        }

        var r = await Otherconfirmation("You want to Final Approve this ? ");
        if (r != true) {
            return;
        }

        var buttonHtml = button.html();
        button.prop('disabled', true).html('<i class="fa fa-spinner fa-spin mr-2"></i> Processing');

        $.ajax({
            url: '{!! route("finalattendanceapprove") !!}',
            type: 'POST',
            dataType: 'json',
            data: { recordID: records, selectedmonth: loaded.month, selectedsubregion: loaded.subregion },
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