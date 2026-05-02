@extends('backend.master')

@section('content')
    <div class="container-fluid overflow-auto pt-2">
        <div class="card">
            <div class="card-header">
                Edit need something for you
                <a href="{{ route('admin.need.index') }}" class="float-right btn btn-sm btn-primary">Manage</a>
            </div>
            <div class="card-body">
                <form action="{{ route('admin.need.update', $need->id) }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    <div>
                        <label for="title">Title <span class="text-danger">*</span></label>
                        <input type="text" name="title" value="{{ $need->title ?? old('title') }}"
                            class="form-control @error('title') is-invalid @enderror" id="title">
                        <div>
                            @error('title')
                                <span class="text-danger">
                                    <small>{{ $message }}</small>
                                </span>
                            @enderror
                        </div>
                    </div>
                    <div>
                        <label for="logo">Logo <span class="text-danger">*</span></label>
                        <input type="file" name="logo" value="{{ old('logo') }}"
                            class="form-control @error('logo') is-invalid @enderror" id="logo"
                            accept=".png,.jpg,.jpeg,.webp,.svg">
                        <img src="{{ asset($need->logo) }}" style="height: 50px"; width="50px" />
                        <div>
                            @error('logo')
                                <span class="text-danger">
                                    <small>{{ $message }}</small>
                                </span>
                            @enderror
                        </div>
                    </div>
                    <div>
                        <label for="short_description">Short Description <span class="text-danger">*</span></label>
                        <textarea name="short_description" class="form-control @error('short_description') is-invalid @enderror"
                            id="short_description" cols="30" rows="5">{{ $need->short_description ?? old('short_description') }}</textarea>
                        <div>
                            @error('short_description')
                                <span class="text-danger">
                                    <small>{{ $message }}</small>
                                </span>
                            @enderror
                        </div>
                    </div>

                    <div>
                        <button type="submit" class="btn btn-sm btn-primary mt-3">Submit</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection
