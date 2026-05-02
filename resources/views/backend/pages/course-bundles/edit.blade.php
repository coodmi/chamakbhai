@extends('backend.master')
@section('content')
<div class="container-fluid overflow-auto pt-2">
    <div class="card">
        <div class="card-header">
            <h4>Edit Course Bundle: {{ $courseBundle->name }}</h4>
            <a href="{{ route('admin.course-bundles.index') }}" class="float-right btn btn-sm btn-secondary">Back to List</a>
        </div>
        <div class="card-body">
            <form action="{{ route('admin.course-bundles.update', $courseBundle) }}" method="POST">
                @csrf
                @method('PUT')
                
                <div class="row">
                    <div class="col-md-8">
                        <!-- Basic Information -->
                        <div class="card mb-4">
                            <div class="card-header">
                                <h5>Basic Information</h5>
                            </div>
                            <div class="card-body">
                                <div class="form-group">
                                    <label for="name">Bundle Name <span class="text-danger">*</span></label>
                                    <input type="text" class="form-control @error('name') is-invalid @enderror" 
                                           id="name" name="name" value="{{ old('name', $courseBundle->name) }}" required>
                                    @error('name')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="form-group">
                                    <label for="description">Description</label>
                                    <textarea class="form-control @error('description') is-invalid @enderror" 
                                              id="description" name="description" rows="3">{{ old('description', $courseBundle->description) }}</textarea>
                                    @error('description')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        <!-- Course Selection -->
                        <div class="card mb-4">
                            <div class="card-header">
                                <h5>Select Courses <span class="text-danger">*</span></h5>
                                <small class="text-muted">Choose at least 2 courses for this bundle</small>
                            </div>
                            <div class="card-body">
                                <div class="form-group">
                                    <div class="row">
                                        @php
                                            $selectedCourseIds = old('courses', $courseBundle->courses->pluck('id')->toArray());
                                        @endphp
                                        @foreach($courses as $course)
                                            <div class="col-md-6 mb-3">
                                                <div class="custom-control custom-checkbox">
                                                    <input type="checkbox" class="custom-control-input course-checkbox" 
                                                           id="course_{{ $course->id }}" name="courses[]" value="{{ $course->id }}"
                                                           {{ in_array($course->id, $selectedCourseIds) ? 'checked' : '' }}>
                                                    <label class="custom-control-label" for="course_{{ $course->id }}">
                                                        <strong>{{ $course->title }}</strong>
                                                        <br><small class="text-muted">Price: ৳{{ number_format($course->price, 0) }}</small>
                                                        @if($course->category)
                                                            <br><small class="text-info">{{ $course->category->name }}</small>
                                                        @endif
                                                    </label>
                                                </div>
                                            </div>
                                        @endforeach
                                    </div>
                                    @error('courses')
                                        <div class="text-danger">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="alert alert-info">
                                    <strong>Selected Courses:</strong> <span id="selected-count">0</span>
                                    <br><strong>Total Original Price:</strong> ৳<span id="total-price">0</span>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="col-md-4">
                        <!-- Pricing -->
                        <div class="card mb-4">
                            <div class="card-header">
                                <h5>Pricing</h5>
                            </div>
                            <div class="card-body">
                                <div class="form-group">
                                    <label for="price">Bundle Price <span class="text-danger">*</span></label>
                                    <div class="input-group">
                                        <div class="input-group-prepend">
                                            <span class="input-group-text">৳</span>
                                        </div>
                                        <input type="number" class="form-control @error('price') is-invalid @enderror" 
                                               id="price" name="price" value="{{ old('price', $courseBundle->price) }}" min="0" step="0.01" required>
                                    </div>
                                    @error('price')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="form-group">
                                    <label for="discount_price">Discount Price</label>
                                    <div class="input-group">
                                        <div class="input-group-prepend">
                                            <span class="input-group-text">৳</span>
                                        </div>
                                        <input type="number" class="form-control @error('discount_price') is-invalid @enderror" 
                                               id="discount_price" name="discount_price" value="{{ old('discount_price', $courseBundle->discount_price) }}" min="0" step="0.01">
                                    </div>
                                    @error('discount_price')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                    <small class="text-muted">Leave empty if no discount</small>
                                </div>
                            </div>
                        </div>

                        <!-- Settings -->
                        <div class="card mb-4">
                            <div class="card-header">
                                <h5>Settings</h5>
                            </div>
                            <div class="card-body">
                                <div class="form-group">
                                    <div class="custom-control custom-checkbox">
                                        <input type="checkbox" class="custom-control-input" id="is_active" 
                                               name="is_active" value="1" {{ old('is_active', $courseBundle->is_active) ? 'checked' : '' }}>
                                        <label class="custom-control-label" for="is_active">Active</label>
                                    </div>
                                </div>

                                <div class="form-group">
                                    <div class="custom-control custom-checkbox">
                                        <input type="checkbox" class="custom-control-input" id="is_featured" 
                                               name="is_featured" value="1" {{ old('is_featured', $courseBundle->is_featured) ? 'checked' : '' }}>
                                        <label class="custom-control-label" for="is_featured">Featured Bundle</label>
                                    </div>
                                </div>

                                <div class="form-group">
                                    <label for="sort_order">Sort Order</label>
                                    <input type="number" class="form-control @error('sort_order') is-invalid @enderror" 
                                           id="sort_order" name="sort_order" value="{{ old('sort_order', $courseBundle->sort_order) }}" min="0">
                                    @error('sort_order')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                    <small class="text-muted">Lower numbers appear first</small>
                                </div>
                            </div>
                        </div>

                        <!-- Submit -->
                        <div class="card">
                            <div class="card-body">
                                <button type="submit" class="btn btn-primary btn-block">Update Bundle</button>
                                <a href="{{ route('admin.course-bundles.index') }}" class="btn btn-secondary btn-block">Cancel</a>
                            </div>
                        </div>
                    </div>
                </div>
            </form>
        </div>
    </div>
</div>

@push('scripts')
<script>
    $(document).ready(function() {
        const coursePrices = {
            @foreach($courses as $course)
                {{ $course->id }}: {{ $course->price }},
            @endforeach
        };

        function updateSelectedInfo() {
            const selectedCourses = $('.course-checkbox:checked');
            const count = selectedCourses.length;
            let totalPrice = 0;

            selectedCourses.each(function() {
                const courseId = $(this).val();
                totalPrice += coursePrices[courseId] || 0;
            });

            $('#selected-count').text(count);
            $('#total-price').text(totalPrice.toLocaleString());
        }

        $('.course-checkbox').on('change', updateSelectedInfo);
        updateSelectedInfo(); // Initial update
    });
</script>
@endpush
@endsection
