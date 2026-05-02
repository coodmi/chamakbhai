@extends('backend.master')
@section('content')
<div class="container-fluid overflow-auto py-2">
    <div class="card">
        <div class="card-header">
            Edit Category: {{ $category->name }}
            <a href="{{ route('admin.category.index') }}" class="float-right btn btn-sm btn-primary">Manage Categories</a>
        </div>
        <div class="card-body">
            @if ($errors->any())
                <div class="alert alert-danger">
                    <ul class="mb-0">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            @if(session('error'))
                <div class="alert alert-danger alert-dismissible fade show" role="alert">
                    {{ session('error') }}
                    <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
            @endif

            <form action="{{ route('admin.category.update', $category) }}" method="POST">
                @csrf
                @method('PUT')
                <div class="row">
                    <div class="col-md-8">
                        <div class="form-group">
                            <label for="name">Category Name <span class="text-danger">*</span></label>
                            <input type="text" 
                                   class="form-control @error('name') is-invalid @enderror" 
                                   id="name" 
                                   name="name" 
                                   value="{{ old('name', $category->name) }}" 
                                   required>
                            @error('name')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="form-group">
                            <label for="description">Description</label>
                            <textarea class="form-control @error('description') is-invalid @enderror" 
                                      id="description" 
                                      name="description" 
                                      rows="4" 
                                      placeholder="Enter category description...">{{ old('description', $category->description) }}</textarea>
                            @error('description')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="form-group">
                            <label for="icon">Icon Class</label>
                            <input type="text" 
                                   class="form-control @error('icon') is-invalid @enderror" 
                                   id="icon" 
                                   name="icon" 
                                   value="{{ old('icon', $category->icon) }}" 
                                   placeholder="e.g., fas fa-briefcase">
                            <small class="form-text text-muted">
                                Use FontAwesome icon classes. Examples: fas fa-briefcase, fas fa-laptop-code, fas fa-palette
                            </small>
                            @error('icon')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="form-group">
                            <div class="custom-control custom-checkbox">
                                <input type="checkbox" 
                                       class="custom-control-input" 
                                       id="is_active" 
                                       name="is_active" 
                                       {{ old('is_active', $category->is_active) ? 'checked' : '' }}>
                                <label class="custom-control-label" for="is_active">Active</label>
                            </div>
                        </div>

                        @if($category->courses->count() > 0)
                            <div class="alert alert-info">
                                <i class="fas fa-info-circle"></i>
                                This category is currently assigned to <strong>{{ $category->courses->count() }}</strong> course(s).
                            </div>
                        @endif
                    </div>

                    <div class="col-md-4">
                        <div class="card">
                            <div class="card-header">
                                <h5>Icon Preview</h5>
                            </div>
                            <div class="card-body text-center">
                                <div id="icon-preview" style="font-size: 48px; color: #6c757d;">
                                    @if($category->icon)
                                        <i class="{{ $category->icon }}"></i>
                                    @else
                                        <i class="fas fa-question-circle"></i>
                                    @endif
                                </div>
                                <p class="mt-2 text-muted">Enter an icon class to see preview</p>
                            </div>
                        </div>

                        <div class="card mt-3">
                            <div class="card-header">
                                <h5>Common Icons</h5>
                            </div>
                            <div class="card-body">
                                <div class="row text-center">
                                    <div class="col-4 mb-2">
                                        <i class="fas fa-briefcase" style="font-size: 24px;" data-icon="fas fa-briefcase"></i>
                                        <br><small>Business</small>
                                    </div>
                                    <div class="col-4 mb-2">
                                        <i class="fas fa-laptop-code" style="font-size: 24px;" data-icon="fas fa-laptop-code"></i>
                                        <br><small>Tech</small>
                                    </div>
                                    <div class="col-4 mb-2">
                                        <i class="fas fa-palette" style="font-size: 24px;" data-icon="fas fa-palette"></i>
                                        <br><small>Design</small>
                                    </div>
                                    <div class="col-4 mb-2">
                                        <i class="fas fa-comments" style="font-size: 24px;" data-icon="fas fa-comments"></i>
                                        <br><small>Language</small>
                                    </div>
                                    <div class="col-4 mb-2">
                                        <i class="fas fa-user-graduate" style="font-size: 24px;" data-icon="fas fa-user-graduate"></i>
                                        <br><small>Personal</small>
                                    </div>
                                    <div class="col-4 mb-2">
                                        <i class="fas fa-book" style="font-size: 24px;" data-icon="fas fa-book"></i>
                                        <br><small>Education</small>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="form-group mt-3">
                    <button type="submit" class="btn btn-success">Update Category</button>
                    <a href="{{ route('admin.category.index') }}" class="btn btn-secondary">Cancel</a>
                </div>
            </form>
        </div>
    </div>
</div>

@push('script')
<script>
$(document).ready(function() {
    // Icon preview functionality
    $('#icon').on('input', function() {
        var iconClass = $(this).val();
        if (iconClass) {
            $('#icon-preview').html('<i class="' + iconClass + '"></i>');
        } else {
            $('#icon-preview').html('<i class="fas fa-question-circle"></i>');
        }
    });

    // Click to select common icons
    $('[data-icon]').click(function() {
        var iconClass = $(this).data('icon');
        $('#icon').val(iconClass);
        $('#icon-preview').html('<i class="' + iconClass + '"></i>');
    });
});
</script>
@endpush
@endsection
