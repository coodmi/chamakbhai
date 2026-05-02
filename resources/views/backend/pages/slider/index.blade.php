@extends('backend.master')

@section('content')
    <div class="container-fluid overflow-auto pt-2">
        <div class="card">
            <div class="card-header">
                All Sliders
                <a href="{{ route('admin.slider.create') }}" class="float-right btn btn-sm btn-primary">Add new</a>
            </div>
            <div class="card-body">
                <table class="table table-bordered table-striped">
                    <thead>
                        <th>SL</th>
                        <th>Image</th>
                        <th>Action</th>
                    </thead>
                    <tbody>
                        @foreach ($sliders as $slider)
                            <tr>
                                <td>{{ $loop->iteration }}</td>
                                <td>
                                    <img src="{{ $slider->image }}" width="80" alt="image">
                                </td>
                                <td>
                                    <span class="d-flex justify-content-center align-items-center">
                                        <a href="{{ route('admin.slider.edit',$slider->id) }}" class="btn btn-sm btn-info mr-2"><i class="fa fa-pen text-light"></i></a>
                                        <a href="javascript:void(0);" class="btn btn-sm btn-danger" 
                                            onclick="if (confirm('Are you sure you want to delete this slider?')) { event.preventDefault(); document.getElementById('delete-slider-{{ $slider->id }}').submit(); }">
                                            <i class="fa fa-trash text-light"></i>
                                        </a>
                                    </span>
                                    <form id="delete-slider-{{ $slider->id }}" action="{{ route('admin.slider.destroy', $slider->id) }}" method="POST" class="d-none">
                                        @csrf
                                        @method('DELETE')
                                    </form>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
                <div class="pt-3 float-right">
                    {{ $sliders->links() }}
                </div>
            </div>
        </div>
    </div>
@endsection