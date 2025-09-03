@extends('backend.layouts.app')

@section('content')
<div class="card">
    <div class="card-header">
        <h6 class="fw-600 mb-0">{{ translate('Edit Side Slider') }}</h6>
    </div>
    <div class="card-body">
        <form action="{{ route('side-slider.update', $slider->id) }}" method="POST" enctype="multipart/form-data">
            @csrf
            @method('PUT')

            <div class="form-group row">
                <label class="col-sm-2 col-from-label" for="photo">{{translate('Photo')}}</label>
                <div class="col-sm-10">
                    <input type="file" class="form-control" name="photo">
                    <small>{{translate('Leave empty if you don\'t want to change the photo')}}</small>
                </div>
            </div>

            <div class="form-group row">
                <label class="col-sm-2 col-from-label" for="slug">{{translate('Link')}}</label>
                <div class="col-sm-10">
                    <input type="text" class="form-control" name="link" value="{{ $slider->link }}" required>
                </div>
            </div>

            <div class="form-group row">
                <label class="col-sm-2 col-from-label" for="status">{{translate('Status')}}</label>
                <div class="col-sm-10">
                    <select class="form-control" name="status">
                        <option value="active" {{ $slider->status == 'active' ? 'selected' : '' }}>{{translate('Active')}}</option>
                        <option value="inactive" {{ $slider->status == 'inactive' ? 'selected' : '' }}>{{translate('Inactive')}}</option>
                    </select>
                </div>
            </div>

            <div class="text-right">
                <button type="submit" class="btn btn-primary">{{ translate('Update') }}</button>
            </div>
        </form>
    </div>
</div>
@endsection
