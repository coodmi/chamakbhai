@extends('backend.master')

@section('content')
    <div class="container-fluid overflow-auto pt-2">
        <div class="card">
            <div class="card-header">
                Update info
                <a href="{{ route('admin.companyType.index') }}" class="float-right btn btn-sm btn-primary">Manage</a>
            </div>
            <div class="card-body">
                <form action="{{ route('admin.companyType.update', $companyType->id) }}" method="POST"
                    enctype="multipart/form-data">
                    @csrf

                    <div>
                        <label for="title">Title <span class="text-danger">*</span></label>
                        <input type="text" name="title" value="{{ $companyType->title ?? old('title') }}"
                            placeholder="Enter title" class="form-control @error('title') is-invalid @enderror"
                            id="title">
                        <div>
                            @error('title')
                                <span class="text-danger">
                                    <small>{{ $message }}</small>
                                </span>
                            @enderror
                        </div>
                    </div>
                    <div>
                        <button type="submit" class="btn btn-sm btn-primary mt-3">Submit</button>
                        <a href="{{ route('admin.companyType.index') }}" class="btn btn-sm btn-danger mt-3">Cancel</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection
