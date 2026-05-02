@extends('backend.master')

@section('content')
    <div class="container-fluid overflow-auto pt-2">
        <div class="card">
            <div class="card-header">
                Create a New Testimonial
                <a href="{{ route('admin.testimonial.index') }}" class="float-right btn btn-sm btn-primary">Manage</a>
            </div>
            <div class="card-body">
                <form action="{{ route('admin.testimonial.store') }}" method="POST" enctype="multipart/form-data">
                    @csrf

                    <!-- Name Field -->
                    <div>
                        <label for="name">Name <span class="text-danger">*</span></label>
                        <input type="text" name="name" value="{{ old('name') }}" placeholder="Enter name"
                            class="form-control @error('name') is-invalid @enderror" id="name">
                        <div>
                            @error('name')
                                <span class="text-danger">
                                    <small>{{ $message }}</small>
                                </span>
                            @enderror
                        </div>
                    </div>

                    <!-- Designation Field -->
                    <div>
                        <label for="designation">Designation <span class="text-danger">*</span></label>
                        <input type="text" name="designation" value="{{ old('designation') }}"
                            placeholder="Enter designation" class="form-control @error('designation') is-invalid @enderror"
                            id="designation">
                        <div>
                            @error('designation')
                                <span class="text-danger">
                                    <small>{{ $message }}</small>
                                </span>
                            @enderror
                        </div>
                    </div>

                    <!-- Content Field -->
                    <div>
                        <label for="content">Content <span class="text-danger">*</span></label>
                        <textarea name="content" placeholder="Enter content" class="form-control @error('content') is-invalid @enderror"
                            id="content">{{ old('content') }}</textarea>
                        <div>
                            @error('content')
                                <span class="text-danger">
                                    <small>{{ $message }}</small>
                                </span>
                            @enderror
                        </div>
                    </div>

                    <!-- Rating Field -->
                    <div>
                        <label for="rating">Rating <span class="text-danger">*</span></label>
                        <input type="number" name="rating" value="{{ old('rating') }}"
                            placeholder="Enter rating (e.g., 4.5)" step="0.1" min="0" max="5"
                            class="form-control @error('rating') is-invalid @enderror" id="rating">
                        <div>
                            @error('rating')
                                <span class="text-danger">
                                    <small>{{ $message }}</small>
                                </span>
                            @enderror
                        </div>
                    </div>

                    <!-- Image Field -->
                    <div>
                        <label for="image">Image <span class="text-danger">*</span></label>
                        <input type="file" name="image" value="{{ old('image') }}"
                            class="form-control @error('image') is-invalid @enderror" id="image"
                            accept=".png,.jpg,.jpeg,.webp">
                        <div>
                            @error('image')
                                <span class="text-danger">
                                    <small>{{ $message }}</small>
                                </span>
                            @enderror
                        </div>
                    </div>

                    <!-- Buttons -->
                    <div>
                        <button type="submit" class="btn btn-sm btn-primary mt-3">Submit</button>
                        <a href="{{ route('admin.testimonial.index') }}" class="btn btn-sm btn-danger mt-3">Cancel</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection
