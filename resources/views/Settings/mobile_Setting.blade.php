@extends('layouts.app')

@section('content')

<main>
    <div class="page-header shadow">
        <div class="container-fluid d-none d-sm-block shadow">
            @include('layouts.settings_nav_bar')
        </div>
        <div class="container-fluid">
            <div class="page-header-content py-3 px-2">
                <h1 class="page-header-title ">
                    <div class="page-header-icon"><i class="fa-light fa-users-gear"></i></div>
                    <span>Mobile Settings</span>
                </h1>
            </div>
        </div>
    </div>
    <div class="container-fluid mt-2 p-0 p-2">
        <div class="card">
            <div class="card-body p-0 p-2">
                <div class="row">
                    <div class="col-sm-6 col-md-3">
                        <label class="small font-weight-bolder text-dark">Company*</label>
                        <select name="company" id="company" class="form-control form-control-sm" required></select>
                    </div>
                    <div class="col-sm-6 col-md-3 d-flex align-items-end">
                        <button type="button" class="btn btn-primary btn-sm fa-pull-right" name="create_record" id="create_record">
                            <i class="fas fa-plus mr-2"></i>Add Menu
                        </button>
                    </div>
                </div>
                <div class="col-12">
                    <hr class="border-dark">
                </div>
                <div class="row">
                    <div class="col-12">
                        <div class="center-block fix-width scroll-inner">
                            <table class="table table-striped table-bordered table-sm small nowrap" style="width: 100%" id="dataTable">
                                <thead>
                                    <tr>
                                        <th>ID</th>
                                        <th>MENU TITLE</th>
                                        <th>ROLE ID</th>
                                        <th>STATUS</th>
                                        <th class="text-right">ACTION</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($config ?? [] as $row)
                                    <tr>
                                        <td>{{ $row->id }}</td>
                                        <td>{{ $row->menu_title }}</td>
                                        <td>{{ $row->role_id }}</td>
                                        <td>
                                            @if($row->permission_status == 1)
                                                <span class="badge badge-success">Active</span>
                                            @else
                                                <span class="badge badge-secondary">Inactive</span>
                                            @endif
                                        </td>
										<td class="text-right">
											<button name="edit" id="{{ $row->id }}" class="edit btn btn-primary btn-sm" type="button"><i class="fas fa-pencil-alt"></i></button>
											<button type="button" name="status" id="{{ $row->id }}" class="status-change btn {{ $row->permission_status == 1 ? 'btn-danger' : 'btn-success' }} btn-sm">
												<i class="fas {{ $row->permission_status == 1 ? 'fa-toggle-off' : 'fa-toggle-on' }}"></i>
											</button>
										</td>
                                    </tr>
                                    @endforeach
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
                    <h5 class="modal-title" id="staticBackdropLabel">Add Menu</h5>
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
                                <div class="form-group mb-1">
									<label class="small font-weight-bold text-dark">Menu Title</label>
									<select name="menu_title" id="menu_title" class="form-control form-control-sm" required>
										<option value="">Select Menu</option>
										@foreach($menus as $menu)
											<option value="{{ $menu }}">{{ $menu }}</option>
										@endforeach
									</select>
								</div>
                               <div class="form-group mb-1">
									<label class="small font-weight-bold text-dark">Role</label>
									<select name="role_id" id="role_id" class="form-control form-control-sm" required>
										<option value="">Select Role</option>
										@foreach($roles as $role)
											<option value="{{ $role->id }}">{{ $role->name }}</option>
										@endforeach
									</select>
								</div>
                                <div class="form-group mt-3">
                                    <button type="submit" name="action_button" id="action_button" class="btn btn-primary btn-sm fa-pull-right px-4"><i class="fas fa-plus"></i>&nbsp;Add</button>
                                </div>
                                <input type="hidden" name="company_id" id="company_id" />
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
     $('#mobile_link').addClass('navbtnactive');

		let company = $('#company');
		let location = $('#location');
		var table;

		company.select2({
			placeholder: 'Select...',
			width: '100%',
			allowClear: true,
			ajax: {
				url: '{{ url("company_list_sel2") }}',
				dataType: 'json',
				data: function (params) {
					return { term: params.term || '', page: params.page || 1 };
				},
				cache: true
			}
		});

		location.select2({
			placeholder: 'Select Location',
			width: '100%',
			allowClear: true,
			ajax: {
				url: '{{ url("location_list_sel2") }}',
				dataType: 'json',
				data: function (params) {
					return { term: params.term || '', page: params.page || 1, company: company.val() };
				},
				cache: true
			}
		});
	

		function renderStatusButtons(data) {
			let statusBtnClass = data.permission_status == 1 ? 'btn-danger' : 'btn-success';
			let statusIcon = data.permission_status == 1 ? 'fa-toggle-off' : 'fa-toggle-on';

			return '<button name="edit" id="' + data.id + '" class="edit btn btn-primary btn-sm" type="button"><i class="fas fa-pencil-alt"></i></button> ' +
				'<button type="button" name="status" id="' + data.id + '" class="status-change btn ' + statusBtnClass + ' btn-sm"><i class="fas ' + statusIcon + '"></i></button>';
		}

		function initTable() {
			table = $('#dataTable').DataTable({
				"destroy": true,
				"processing": true,
				"serverSide": false,
				"ajax": {
					url: '{{ route("mobile_settings.list") }}',
					data: function (d) {
						d.company = company.val();
					},
					dataSrc: 'data'
				},
				"columns": [
					{ data: 'id' },
					{ data: 'menu_title' },
					{ data: 'role_name', defaultContent: '-' },
					{
						data: 'permission_status',
						render: function (data) {
							return data == 1
								? '<span class="badge badge-success">Active</span>'
								: '<span class="badge badge-secondary">Inactive</span>';
						}
					},
					{
						data: null,
						orderable: false,
						className: 'text-right',
						render: function (data) {
							return renderStatusButtons(data);
						}
					}
				],
				dom: "<'row'<'col-sm-4 mb-sm-0 mb-2'B><'col-sm-2'l><'col-sm-6'f>>" + "<'row'<'col-sm-12'tr>>" +
					"<'row'<'col-sm-5'i><'col-sm-7'p>>",
				"buttons": [{
						extend: 'csv',
						className: 'btn btn-success btn-sm',
						title: 'Mobile Settings',
						text: '<i class="fas fa-file-csv mr-2"></i> CSV',
					},
					{
						extend: 'pdf',
						className: 'btn btn-danger btn-sm',
						title: 'Mobile Settings',
						text: '<i class="fas fa-file-pdf mr-2"></i> PDF',
						orientation: 'portrait',
						pageSize: 'legal',
						customize: function (doc) {
							doc.content[1].table.widths = Array(doc.content[1].table.body[0].length + 1).join('*').split('');
						}
					},
					{
						extend: 'print',
						title: 'Mobile Settings',
						className: 'btn btn-primary btn-sm',
						text: '<i class="fas fa-print mr-2"></i> Print',
						customize: function (win) {
							$(win.document.body).find('table')
								.addClass('compact')
								.css('font-size', 'inherit');
						},
					},
				],
				"order": [[0, "desc"]],
			});
		}

		initTable();

		// Company wenas unama location clear karala table filter karanawa (destroy karanne na, reload witharai)
		company.on('change', function () {
			location.empty().trigger('change');
			$('#company_id').val(company.val());
			table.ajax.reload();
		});

		$('#create_record').click(function () {
			$('.modal-title').text('Add Menu');
			$('#action_button').text('Add');
			$('#action').val('Add');
			$('#form_result').html('');
			$('#formTitle')[0].reset();
			$('#company_id').val(company.val());
			$('#formModal').modal('show');
		});

		$('#formTitle').on('submit', function (event) {
			event.preventDefault();
			var action_url = '';

			if ($('#action').val() == 'Add') {
				action_url = "{{ route('addMobileSetting') }}";
			}

			if ($('#action').val() == 'Edit') {
				action_url = "{{ route('MobileSetting.update') }}";
			}

			$.ajax({
				url: action_url,
				method: "POST",
				data: $(this).serialize(),
				dataType: "json",
				success: function (data) {
					if (data.errors) {
						const actionObj = {
							icon: 'fas fa-warning',
							title: '',
							message: 'Record Error',
							url: '',
							target: '_blank',
							type: 'danger'
						};
						action(JSON.stringify(actionObj, null, 2));
					}
					if (data.success) {
						const actionObj = {
							icon: 'fas fa-save',
							title: '',
							message: data.success,
							url: '',
							target: '_blank',
							type: 'success'
						};
						$('#formTitle')[0].reset();
						$('#formModal').modal('hide');
						actionreload(JSON.stringify(actionObj, null, 2));
					}
				},
				error: function (xhr, status, error) {
					console.log('Error:', error);
					const actionObj = {
						icon: 'fas fa-warning',
						title: '',
						message: 'Something went wrong!',
						url: '',
						target: '_blank',
						type: 'danger'
					};
					action(JSON.stringify(actionObj, null, 2));
				}
			});
		});

		$(document).on('click', '.edit', async function () {
			var r = await Otherconfirmation("You want to Edit this ? ");
			if (r == true) {
				var id = $(this).attr('id');
				$('#form_result').html('');
				$.ajax({
					url: "mobile_settings/" + id + "/edit",
					dataType: "json",
					success: function (data) {
						$('#menu_title').val(data.result.menu_title);
						$('#hidden_id').val(id);
						$('#company_id').val(company.val());
						$('#role_id').val(data.result.role_id);
						$('.modal-title').text('Edit Menu');
						$('#action_button').text('Edit');
						$('#action').val('Edit');
						$('#formModal').modal('show');
					},
					error: function (xhr, status, error) {
						console.log('Error:', error);
					}
				});
			}
		});

		$(document).on('click', '.status-change', async function () {
			var r = await Otherconfirmation("You want to change status of this ? ");
			if (r == true) {
				var id = $(this).attr('id');

				$.ajax({
					url: "mobile_settings/status/" + id,
					success: function (data) {
						const actionObj = {
							icon: 'fas fa-toggle-on',
							title: '',
							message: data.success,
							url: '',
							target: '_blank',
							type: 'success'
						};
						actionreload(JSON.stringify(actionObj, null, 2));
					},
					error: function (xhr, status, error) {
						console.log('Error:', error);
					}
				});
			}
		});

	});
</script>
@endsection