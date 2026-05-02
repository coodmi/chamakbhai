@extends('backend.master')
@section('content')
<div class="container-fluid overflow-auto py-2">
    <div class="card">
        <div class="card-header">
            <h4>Edit Feature Point for: {{ $courseBundle->name }}</h4>
            <div class="float-right">
                <a href="{{ route('admin.course-bundles.feature-points.index', $courseBundle) }}" class="btn btn-sm btn-secondary">Back to Feature Points</a>
            </div>
        </div>
        <div class="card-body">
            <form action="{{ route('admin.course-bundles.feature-points.update', [$courseBundle, $featurePoint]) }}" method="POST">
                @csrf
                @method('PUT')
                <div class="row">
                    <div class="col-md-8">
                        <div class="form-group">
                            <label for="title">Title <span class="text-danger">*</span></label>
                            <input type="text" 
                                   class="form-control @error('title') is-invalid @enderror" 
                                   name="title" 
                                   id="title" 
                                   value="{{ old('title', $featurePoint->title) }}" 
                                   placeholder="Enter the feature point title"
                                   maxlength="255">
                            @error('title')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="form-group">
                            <label for="description">Description</label>
                            <textarea class="form-control @error('description') is-invalid @enderror" 
                                      name="description" 
                                      id="description" 
                                      rows="4" 
                                      placeholder="Enter a brief description (optional)">{{ old('description', $featurePoint->description) }}</textarea>
                            @error('description')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="form-group">
                            <label for="icon">Icon Class</label>
                            <input type="text" 
                                   class="form-control @error('icon') is-invalid @enderror" 
                                   name="icon" 
                                   id="icon" 
                                   value="{{ old('icon', $featurePoint->icon) }}" 
                                   placeholder="e.g., fas fa-check, fas fa-star, fas fa-trophy"
                                   maxlength="100">
                            <small class="form-text text-muted">
                                Use FontAwesome icon classes. Leave empty for default star icon.
                                <a href="https://fontawesome.com/icons" target="_blank">Browse icons</a>
                            </small>
                            @error('icon')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <div class="col-md-4">
                        <div class="card">
                            <div class="card-header">
                                <h5>Feature Point Settings</h5>
                            </div>
                            <div class="card-body">
                                <div class="form-group">
                                    <label for="sort_order">Sort Order</label>
                                    <input type="number" 
                                           class="form-control @error('sort_order') is-invalid @enderror" 
                                           name="sort_order" 
                                           id="sort_order" 
                                           value="{{ old('sort_order', $featurePoint->sort_order) }}" 
                                           min="0"
                                           placeholder="0">
                                    <small class="form-text text-muted">Lower numbers appear first</small>
                                    @error('sort_order')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="form-group">
                                    <label>Icon Preview</label>
                                    <div class="border p-3 text-center bg-light">
                                        <i id="icon-preview" class="{{ $featurePoint->icon ?: 'fas fa-star' }} fa-2x text-primary"></i>
                                        <p class="mt-2 mb-0 small text-muted">Icon preview</p>
                                    </div>
                                </div>

                                <div class="form-group mb-0">
                                    <button type="submit" class="btn btn-primary btn-block">
                                        <i class="fas fa-save"></i> Update Feature Point
                                    </button>
                                </div>
                            </div>
                        </div>

                        <div class="card mt-3">
                            <div class="card-header">
                                <h5>Bundle Information</h5>
                            </div>
                            <div class="card-body">
                                <p><strong>Bundle:</strong> {{ $courseBundle->name }}</p>
                                <p><strong>Courses:</strong> {{ $courseBundle->courses->count() }}</p>
                                <p><strong>Total Feature Points:</strong> {{ $courseBundle->featurePoints->count() }}</p>
                                <p><strong>Created:</strong> {{ $featurePoint->created_at->format('M d, Y') }}</p>
                            </div>
                        </div>
                    </div>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection

@push('script')
<script>
$(document).ready(function() {
    // Icon preview functionality
    $('#icon').on('input', function() {
        var iconClass = $(this).val().trim();
        var preview = $('#icon-preview');
        
        if (iconClass) {
            preview.attr('class', iconClass + ' fa-2x text-primary');
        } else {
            preview.attr('class', 'fas fa-star fa-2x text-primary');
        }
    });
});
</script>
@endpush
