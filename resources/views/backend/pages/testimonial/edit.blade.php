@extends('backend.master')

@section('content')
    <div class="container-fluid overflow-auto pt-2">
        <div class="card">
            <div class="card-header">
                Update Testimonial
                <a href="{{ route('admin.testimonial.index') }}" class="float-right btn btn-sm btn-primary">Manage</a>
            </div>
            <div class="card-body">
                <form action="{{ route('admin.testimonial.update', $testimonial->id) }}" method="POST"
                    enctype="multipart/form-data">
                    @csrf
                    @method('PUT')

                    <!-- Name Field -->
                    <div>
                        <label for="name">Name <span class="text-danger">*</span></label>
                        <input type="text" name="name" value="{{ $testimonial->name ?? old('name') }}"
                            placeholder="Enter name" class="form-control @error('name') is-invalid @enderror"
                            id="name">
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
                        <input type="text" name="designation"
                            value="{{ $testimonial->designation ?? old('designation') }}" placeholder="Enter designation"
                            class="form-control @error('designation') is-invalid @enderror" id="designation">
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
                            id="content">{{ $testimonial->content ?? old('content') }}</textarea>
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
                        <input type="number" name="rating" value="{{ $testimonial->rating ?? old('rating') }}"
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
                        @if (!empty($testimonial) && !empty($testimonial->image))
                            <img src="{{ asset($testimonial->image) }}" class="logo-img mt-2" alt="testimonial image"
                                style="height: 100px; width: 100px; border-radius: 50%;" />
                        @else
                            <img src="{{ asset(\App\Constants\Constants::DEFAULT_IMAGE_PATH) }}" class="logo-img mt-2"
                                style="height: 100px; width: 100px; border-radius: 50%;" />
                        @endif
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
