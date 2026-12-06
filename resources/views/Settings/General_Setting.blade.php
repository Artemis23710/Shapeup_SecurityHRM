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
					<span>General Settings</span>
				</h1>
			</div>
		</div>
	</div>    
	<div class="container-fluid mt-2 p-0 p-2">
		<div class="card">
			<div class="card-body p-2">
				<div class="row">
					<div class="col-lg-12 col-md-12">
                            {{ csrf_field() }}
                            <div class="form-row mb-1">
                                <div class="col-sm-6 col-md-3">
                                     <label class="small font-weight-bolder text-dark">Company*</label>
                                    <select name="company" id="company" class="form-control form-control-sm" required>
                                    </select>
                                </div>
								 <div class="col-sm-6 col-md-3">
                                    <label class="small font-weight-bolder">Location/Branch</label>
                                    <select name="location" id="location" class="form-control form-control-sm">
                                    </select>
                                </div>
                            </div>
                    </div>
				</div>

				<br>
				<div class="row">
					<div class="col-lg-12 col-md-12">
						<form id="PdetailsForm" class="form-horizontal" method="POST" action="" enctype="multipart/form-data">
							{{ csrf_field() }}

							<!-- Leave Configuration -->
							<div class="card shadow-none mb-3">
								<div class="card-body bg-light">
									<h6 class="title-style my-3"><span>Leave Configuration</span></h6>
									<div class="form-row mb-1">
										<div class="col-md-12 col-sm-12 col-12 mb-2">
											<label class="small font-weight-bold text-dark">Leaves Policy</label><br>
											<div class="custom-control custom-radio custom-control-inline">
												<input type="radio" id="leave_config1" name="leave_config" class="custom-control-input" value="1">
												<label class="custom-control-label" for="leave_config1">Calculate Leaves Based on Joining Date</label>
											</div>
											<div class="custom-control custom-radio custom-control-inline">
												<input type="radio" id="leave_config2" name="leave_config" class="custom-control-input" value="2">
												<label class="custom-control-label" for="leave_config2">Calculate Leaves Based on Job Category (Ignoring Join Date)</label>
											</div>
											<div class="custom-control custom-radio custom-control-inline">
												<input type="radio" id="leave_config3" name="leave_config" class="custom-control-input" value="3">
												<label class="custom-control-label" for="leave_config3">Calculate Leaves Based onbased on Job Category (Join Date Include)  </label>
											</div>
										</div>
									</div>
								</div>
							</div>

					    	<!-- Leave Configuration -->
							<div class="card shadow-none mb-3">
								<div class="card-body bg-light">
									<h6 class="title-style my-3"><span>Salary Adjustment Configuration</span></h6>
									<div class="form-row mb-1">
										<div class="col-md-12 col-sm-12 col-12 mb-2">
											<label class="small font-weight-bold text-dark">Salary Adjustment Calculation</label><br>
											<div class="custom-control custom-radio custom-control-inline">
												<input type="radio" id="salary_adj2" name="salary_adj" class="custom-control-input" value="0">
												<label class="custom-control-label" for="salary_adj2">Calculate With Standard Method</label>
											</div>
											<div class="custom-control custom-radio custom-control-inline">
												<input type="radio" id="salary_adj1" name="salary_adj" class="custom-control-input" value="1">
												<label class="custom-control-label" for="salary_adj1">Calculate With Custom Amounts</label>
											</div>
										</div>
									</div>
								</div>
							</div>

							<!-- Audit Attendance Configuration -->
							<div class="card shadow-none mb-3">
								<div class="card-body bg-light">
									<h6 class="title-style my-3"><span>Audit Attendance Configuration</span></h6>
									<div class="form-row mb-1">
										<div class="col-md-12 col-sm-12 col-12 mb-2">
											<label class="small font-weight-bold text-dark">Audit Attendance Process</label><br>
											<div class="custom-control custom-radio custom-control-inline">
												<input type="radio" id="audit_att1" name="audit_att" class="custom-control-input" value="1">
												<label class="custom-control-label" for="audit_att1">Apply</label>
											</div>
											<div class="custom-control custom-radio custom-control-inline">
												<input type="radio" id="audit_att2" name="audit_att" class="custom-control-input" value="2">
												<label class="custom-control-label" for="audit_att2">Not Apply</label>
											</div>
										</div>
									</div>
								</div>
							</div>

							<div class="form-group mt-3 text-right">
									<button type="submit" class="btn btn-primary btn-sm px-4"><i class="far fa-edit"></i>&nbsp;Apply</button>
							</div>
						</form>
					</div>
				</div>
			</div>
		</div>
	</div>
</main>

@endsection

@section('script')
<script>
    $(document).ready(function() {
        $('#general_link').addClass('navbtnactive');

        let company = $('#company');
        let location = $('#location');

		company.select2({
			placeholder: 'Select...',
			width: '100%',
			allowClear: true,
			ajax: {
				url: '{{url("company_list_sel2")}}',
				dataType: 'json',
				data: function(params) {
					return {
						term: params.term || '',
						page: params.page || 1
					}
				},
				cache: true
			}
		});

        location.select2({
            placeholder: 'Select Location',
            width: '100%',
            allowClear: true,
            ajax: {
                url: '{{url("location_list_sel2")}}',
                dataType: 'json',
                data: function(params) {
                    return {
                        term: params.term || '',
                        page: params.page || 1,
                        company: company.val()
                    }
                },
                cache: true
            }
        });


		$('#PdetailsForm').on('submit', function (e) {
			e.preventDefault();

			let formData = new FormData(this);

			formData.append('company', $('#company').val());
             formData.append('location', $('#location').val());

			$.ajax({
				url: '{{ route("general_setting_save") }}',
				type: 'POST',
				data: formData,
				processData: false,
				contentType: false,
				beforeSend: function () {
					$('#PdetailsForm button[type="submit"]').prop('disabled', true).text('Saving...');
				},
				success: function (res) {
					if (res.errors) {
						const actionObj = {
							icon: 'fas fa-warning',
							title: '',
							message: 'Record Error',
							url: '',
							target: '_blank',
							type: 'danger'
						};
						const actionJSON = JSON.stringify(actionObj, null, 2);
						action(actionJSON);
					}
					if (res.success) {
						const actionObj = {
							icon: 'fas fa-save',
							title: '',
							message: res.success,
							url: '',
							target: '_blank',
							type: 'success'
						};
						const actionJSON = JSON.stringify(actionObj, null, 2);
						actionreload(actionJSON);
					}
				},
				complete: function () {
					$('#PdetailsForm button[type="submit"]').prop('disabled', false).html('<i class="far fa-edit"></i>&nbsp;Save');
				}
			});
		});

		// DB config_key => radio name
		let settingMap = {
			'LEAVE': 'leave_config',
			'SAL_ADJ': 'salary_adj',
			'AUDIT_ATT': 'audit_att'
		};

		function resetSettings() {
			$.each(settingMap, function (key, name) {
				$('input[name="' + name + '"]').prop('checked', false);
			});
		}

		function loadSettings() {
			resetSettings();

			let companyId = company.val();
			if (!companyId) {
				return;
			}

			$.ajax({
				url: '{{ route("general_setting_get") }}',
				type: 'GET',
				dataType: 'json',
				data: {
					company: companyId,
					location: location.val() || ''
				},
				success: function (res) {
					if (!res.settings) {
						return;
					}
					$.each(settingMap, function (key, name) {
						if (res.settings[key] !== undefined && res.settings[key] !== null) {
							$('input[name="' + name + '"][value="' + res.settings[key] + '"]').prop('checked', true);
						}
					});
				}
			});
		}

		// Company wenas unama location eka clear karala settings reload
		company.on('change', function () {
			location.empty().trigger('change');   // meken location change handler eka run wenawa
		});

		// Location wenas unama (or clear unama) settings reload
		location.on('change', function () {
			loadSettings();
		});


    });
</script>
@endsection