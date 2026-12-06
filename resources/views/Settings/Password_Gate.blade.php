@extends('layouts.app')

@section('content')

<main>
	<div class="page-header shadow">
		<div class="container-fluid">
			<div class="page-header-content py-3 px-2">
				<h1 class="page-header-title">
					<div class="page-header-icon"><i class="fa-light fa-users-gear"></i></div>
					<span>General Settings</span>
				</h1>
			</div>
		</div>
	</div>

	<div class="container-fluid mt-2 p-0 p-2">
		<div class="card">
			<div class="card-body p-2">
				<p class="text-muted small mb-0">Please verify your password to access the settings.</p>
			</div>
		</div>
	</div>
</main>

<!-- Password Modal -->
<div class="modal fade" id="settingsPasswordModal" tabindex="-1" role="dialog"
	 data-backdrop="static" data-keyboard="false" aria-hidden="true">
	<div class="modal-dialog modal-dialog-centered modal-sm" role="document">
		<form method="POST" action="{{ route('settings.verify') }}" class="modal-content">
			{{ csrf_field() }}
			<div class="modal-header">
				<h6 class="modal-title font-weight-bolder">
					<i class="fa-light fa-lock mr-1"></i> Enter Password
				</h6>
			</div>
			<div class="modal-body">
				<label class="small font-weight-bolder text-dark" for="settingsPassword">Password*</label>
				<input type="password" name="password" id="settingsPassword"
					   class="form-control form-control-sm" placeholder="Enter settings password"
					   autocomplete="off" required>
			</div>
			<div class="modal-footer">
				<a href="{{ route('home') }}" class="btn btn-danger btn-sm px-3">Cancel</a>
				<button type="submit" class="btn btn-primary btn-sm px-4">
					<i class="far fa-check"></i>&nbsp;Continue
				</button>
			</div>
		</form>
	</div>
</div>

@endsection

@section('script')
<script>
	$(document).ready(function () {
		$('#settingsPasswordModal')
			.on('shown.bs.modal', function () {
				$('#settingsPassword').focus();
			})
			.modal('show');
	});
</script>
@endsection