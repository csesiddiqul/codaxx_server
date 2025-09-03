@extends('backend.layouts.app')

@section('content')
<div class="aiz-titlebar text-left mt-2 mb-3">
	<div class="row align-items-center">
		<div class="col">
			<h1 class="h3">{{ translate('Add New Side Slider') }}</h1>
		</div>
	</div>
</div>

<div class="card">
	<form action="{{ route('side-slider.store') }}" method="POST" enctype="multipart/form-data">
		@csrf
		<div class="card-header">
			<h6 class="fw-600 mb-0">{{ translate('Side Slider Content') }}</h6>
		</div>

		<div class="card-body">
			<!-- File Upload -->
			<div class="form-group row">
				<label class="col-sm-2 col-from-label" for="photo">{{translate('File')}} <span class="text-danger">*</span></label>
				<div class="col-sm-10">
					<input type="file" class="form-control" placeholder="{{translate('File')}}" name="photo" required>
				</div>
			</div>

			<!-- Link -->
			<div class="form-group row">
				<label class="col-sm-2 col-from-label" for="slug">{{translate('Link')}} <span class="text-danger">*</span></label>
				<div class="col-sm-10">
					<div class="input-group d-block d-md-flex">
						<div class="input-group-prepend "><span class="input-group-text flex-grow-1">{{ route('home') }}/</span></div>
						<input type="text" class="form-control w-100 w-md-auto" placeholder="{{ translate('Link') }}" name="link" required>
					</div>
					<small class="form-text text-muted">{{ translate('Use characters, numbers, and hyphens only') }}</small>
				</div>
			</div>

			<!-- Status -->
			<div class="form-group row">
				<label class="col-sm-2 col-from-label" for="status">{{translate('Status')}} <span class="text-danger">*</span></label>
				<div class="col-sm-10">
					<select class="form-control" name="status" required>
						<option value="active" selected>{{translate('active')}}</option>
						<option value="inactive">{{translate('inactive')}}</option>
					</select>
				</div>
			</div>
		</div>



		<div class="text-right p-4">
			<button type="submit" class="btn btn-primary">{{ translate('Save Page') }}</button>
		</div>
	</form>
</div>
@endsection
