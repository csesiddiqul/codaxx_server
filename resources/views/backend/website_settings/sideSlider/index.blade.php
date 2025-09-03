@extends('backend.layouts.app')

@section('content')
<div class="aiz-titlebar text-left mt-2 mb-3">
	<div class="row align-items-center">
		<div class="col">
			<h1 class="h3">{{ translate('Website Pages') }}</h1>
		</div>
	</div>
</div>

@if(session('success'))
    <div class="alert alert-success">
        {{ session('success') }}
    </div>
@endif

@if(session('error'))
    <div class="alert alert-danger">
        {{ session('error') }}
    </div>
@endif


<div class="card">
	@can('add_website_page')
		<div class="card-header">
			<h6 class="mb-0 fw-600">{{ translate('All Side Slider') }}</h6>
			<a href="{{ route('side-slider.create') }}" class="btn btn-primary">{{ translate('Add New') }}</a>
		</div>
	@endcan
	<div class="card-body">
		<table class="table aiz-table mb-0">
        <thead>
            <tr>
                <th data-breakpoints="lg">#</th>
                <th>{{translate('photo')}}</th>
                <th data-breakpoints="md">{{translate('link')}}</th>
                <th data-breakpoints="md">{{translate('status')}}</th>
                <th class="text-right">{{translate('Actions')}}</th>
            </tr>
        </thead>
        <tbody>
        	@foreach (\App\Models\SideSlider::all() as $key => $page)
        	<tr>
        		<td>{{ $key+1 }}</td>
                <td><img src="{{ asset('public/'.$page->photo) }}" alt="photo" width="100"></td>
                <td>{{ $page->link }}</td>
                <td>{{ $page->status }}</td>
                <td class="text-right">
                    <a href="{{ route('side-slider.edit', $page->id) }}" class="btn btn-warning btn-sm">{{ translate('Edit') }}</a>
                    <a href="javascript:void(0);" class="btn btn-danger btn-sm" onclick="confirmDelete('{{ route('side-slider.destroy', $page->id) }}')">{{ translate('Delete') }}</a>

                    <form id="delete-form-{{ $page->id }}" action="{{ route('side-slider.destroy', $page->id) }}" method="POST" style="display: none;">
                        @csrf
                        @method('DELETE')
                    </form>

                </td>
        	</tr>
        	@endforeach
        </tbody>
    </table>
	</div>
</div>
@endsection

@section('modal')
    @include('modals.delete_modal')
@endsection

<script>
    function confirmDelete(url) {
        if (confirm('{{ translate('Are you sure you want to delete this item?') }}')) {
            window.location.href = url;
        }
    }
</script>
