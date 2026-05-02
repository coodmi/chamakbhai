@extends('backend.master')

@section('content')
<div class="container-fluid overflow-auto py-2">
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header">
                    <h4 class="card-title">Create New Batch for: {{ $course->title }}</h4>
                    <div class="card-tools">
                        <a href="{{ route('admin.course.batch.index', $course) }}" class="btn btn-secondary btn-sm">
                            <i class="fas fa-arrow-left"></i> Back to Batches
                        </a>
                    </div>
                </div>

                <form action="{{ route('admin.course.batch.store', $course) }}" method="POST" id="batchCreateForm">
                    @csrf
                    <div class="card-body">
                        <!-- Step 1: Basic Information -->
                        <div class="step-section" id="step-1">
                            <h5 class="mb-3"><i class="fas fa-info-circle"></i> Step 1: Basic Information</h5>
                            
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label for="name">Batch Name <span class="text-danger">*</span></label>
                                        <input type="text" class="form-control @error('name') is-invalid @enderror" 
                                               id="name" name="name" value="{{ old('name') }}" 
                                               placeholder="e.g., Batch #2 - Advanced Web Development">
                                        @error('name')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label for="max_students">Maximum Students <span class="text-danger">*</span></label>
                                        <input type="number" class="form-control @error('max_students') is-invalid @enderror" 
                                               id="max_students" name="max_students" value="{{ old('max_students', 50) }}" 
                                               min="1" max="1000">
                                        @error('max_students')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>
                            </div>

                            <div class="form-group">
                                <label for="description">Description</label>
                                <textarea class="form-control @error('description') is-invalid @enderror" 
                                          id="description" name="description" rows="3" 
                                          placeholder="Optional description for this batch">{{ old('description') }}</textarea>
                                @error('description')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="row">
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label for="start_date">Start Date</label>
                                        <input type="date" class="form-control @error('start_date') is-invalid @enderror" 
                                               id="start_date" name="start_date" value="{{ old('start_date') }}">
                                        @error('start_date')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label for="end_date">End Date</label>
                                        <input type="date" class="form-control @error('end_date') is-invalid @enderror" 
                                               id="end_date" name="end_date" value="{{ old('end_date') }}">
                                        @error('end_date')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>
                            </div>

                            <div class="row">
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label for="enrollment_starts_at">Enrollment Opens</label>
                                        <input type="datetime-local" class="form-control @error('enrollment_starts_at') is-invalid @enderror" 
                                               id="enrollment_starts_at" name="enrollment_starts_at" value="{{ old('enrollment_starts_at') }}">
                                        @error('enrollment_starts_at')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label for="enrollment_ends_at">Enrollment Closes</label>
                                        <input type="datetime-local" class="form-control @error('enrollment_ends_at') is-invalid @enderror" 
                                               id="enrollment_ends_at" name="enrollment_ends_at" value="{{ old('enrollment_ends_at') }}">
                                        @error('enrollment_ends_at')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>
                            </div>
                        </div>

                        <hr>

                        <!-- Step 2: Content Strategy -->
                        <div class="step-section" id="step-2">
                            <h5 class="mb-3"><i class="fas fa-copy"></i> Step 2: Content Strategy</h5>
                            
                            <div class="form-group">
                                <label>How would you like to set up the content for this batch?</label>
                                
                                <div class="row mt-3">
                                    <!-- Copy from Previous Batch -->
                                    <div class="col-md-6 mb-3">
                                        <div class="card strategy-card" data-strategy="copy_previous">
                                            <div class="card-body text-center">
                                                <input type="radio" name="content_strategy" value="copy_previous" 
                                                       id="strategy_previous" class="strategy-radio" 
                                                       {{ old('content_strategy') == 'copy_previous' ? 'checked' : '' }}
                                                       {{ $previousBatches->count() == 0 ? 'disabled' : '' }}>
                                                <label for="strategy_previous" class="w-100">
                                                    <i class="fas fa-clone fa-2x text-primary mb-2"></i>
                                                    <h6>Copy from Previous Batch</h6>
                                                    <p class="text-muted small">
                                                        Copy content from the most recent batch with option to modify
                                                    </p>
                                                </label>
                                            </div>
                                        </div>
                                    </div>

                                    <!-- Copy from Template -->
                                    <div class="col-md-6 mb-3">
                                        <div class="card strategy-card" data-strategy="copy_template">
                                            <div class="card-body text-center">
                                                <input type="radio" name="content_strategy" value="copy_template" 
                                                       id="strategy_template" class="strategy-radio"
                                                       {{ old('content_strategy') == 'copy_template' ? 'checked' : '' }}
                                                       {{ $templates->count() == 0 ? 'disabled' : '' }}>
                                                <label for="strategy_template" class="w-100">
                                                    <i class="fas fa-file-alt fa-2x text-success mb-2"></i>
                                                    <h6>Use Template</h6>
                                                    <p class="text-muted small">
                                                        Use a saved batch template configuration
                                                    </p>
                                                </label>
                                            </div>
                                        </div>
                                    </div>

                                    <!-- Inherit from Course -->
                                    <div class="col-md-6 mb-3">
                                        <div class="card strategy-card" data-strategy="inherit_course">
                                            <div class="card-body text-center">
                                                <input type="radio" name="content_strategy" value="inherit_course" 
                                                       id="strategy_inherit" class="strategy-radio"
                                                       {{ old('content_strategy', 'inherit_course') == 'inherit_course' ? 'checked' : '' }}>
                                                <label for="strategy_inherit" class="w-100">
                                                    <i class="fas fa-download fa-2x text-info mb-2"></i>
                                                    <h6>Inherit from Course</h6>
                                                    <p class="text-muted small">
                                                        Create fresh content from course materials
                                                    </p>
                                                </label>
                                            </div>
                                        </div>
                                    </div>

                                    <!-- Start Fresh -->
                                    <div class="col-md-6 mb-3">
                                        <div class="card strategy-card" data-strategy="start_fresh">
                                            <div class="card-body text-center">
                                                <input type="radio" name="content_strategy" value="start_fresh" 
                                                       id="strategy_fresh" class="strategy-radio"
                                                       {{ old('content_strategy') == 'start_fresh' ? 'checked' : '' }}>
                                                <label for="strategy_fresh" class="w-100">
                                                    <i class="fas fa-plus-circle fa-2x text-warning mb-2"></i>
                                                    <h6>Start Fresh</h6>
                                                    <p class="text-muted small">
                                                        Empty batch for manual content addition
                                                    </p>
                                                </label>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- Template Selection (shown when copy_template is selected) -->
                            <div id="template-selection" class="form-group" style="display: none;">
                                <label for="template_id">Select Template</label>
                                <select class="form-control" id="template_id" name="template_id">
                                    <option value="">Choose a template...</option>
                                    @foreach($templates as $template)
                                        <option value="{{ $template->id }}" {{ old('template_id') == $template->id ? 'selected' : '' }}>
                                            {{ $template->name }} 
                                            @if($template->is_global)
                                                <span class="badge badge-info">Global</span>
                                            @endif
                                            (Used {{ $template->usage_count }} times)
                                        </option>
                                    @endforeach
                                </select>
                            </div>

                            <!-- Content Options -->
                            <div id="content-options" class="mt-4" style="display: none;">
                                <h6>Content Options</h6>
                                <div class="row">
                                    <div class="col-md-3">
                                        <div class="form-check">
                                            <input class="form-check-input" type="checkbox" name="copy_lessons" 
                                                   id="copy_lessons" value="1" {{ old('copy_lessons', true) ? 'checked' : '' }}>
                                            <label class="form-check-label" for="copy_lessons">
                                                Copy Lessons
                                            </label>
                                        </div>
                                    </div>
                                    <div class="col-md-3">
                                        <div class="form-check">
                                            <input class="form-check-input" type="checkbox" name="copy_modules" 
                                                   id="copy_modules" value="1" {{ old('copy_modules', true) ? 'checked' : '' }}>
                                            <label class="form-check-label" for="copy_modules">
                                                Copy Modules
                                            </label>
                                        </div>
                                    </div>
                                    <div class="col-md-3">
                                        <div class="form-check">
                                            <input class="form-check-input" type="checkbox" name="copy_assignments" 
                                                   id="copy_assignments" value="1" {{ old('copy_assignments', true) ? 'checked' : '' }}>
                                            <label class="form-check-label" for="copy_assignments">
                                                Copy Assignments
                                            </label>
                                        </div>
                                    </div>
                                    <div class="col-md-3">
                                        <div class="form-check">
                                            <input class="form-check-input" type="checkbox" name="copy_quizzes" 
                                                   id="copy_quizzes" value="1" {{ old('copy_quizzes', true) ? 'checked' : '' }}>
                                            <label class="form-check-label" for="copy_quizzes">
                                                Copy Quizzes
                                            </label>
                                        </div>
                                    </div>
                                </div>

                                <div class="form-check mt-3">
                                    <input class="form-check-input" type="checkbox" name="modify_content" 
                                           id="modify_content" value="1" {{ old('modify_content') ? 'checked' : '' }}>
                                    <label class="form-check-label" for="modify_content">
                                        Reset custom titles and descriptions (use original content)
                                    </label>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="card-footer">
                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-save"></i> Create Batch
                        </button>
                        <a href="{{ route('admin.course.batch.index', $course) }}" class="btn btn-secondary">
                            Cancel
                        </a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<style>
.strategy-card {
    cursor: pointer;
    transition: all 0.3s ease;
    border: 2px solid #e9ecef;
}

.strategy-card:hover {
    border-color: #007bff;
    box-shadow: 0 4px 8px rgba(0,123,255,0.1);
}

.strategy-card.selected {
    border-color: #007bff;
    background-color: #f8f9ff;
}

.strategy-radio {
    display: none;
}

.strategy-card label {
    cursor: pointer;
    margin: 0;
}

.strategy-card[data-strategy] input:disabled + label {
    opacity: 0.5;
    cursor: not-allowed;
}
</style>

<script>
<script>
$(document).ready(function() {
    // Handle strategy card selection
    $('.strategy-card').click(function() {
        if ($(this).find('input').is(':disabled')) return;
        
        $('.strategy-card').removeClass('selected');
        $(this).addClass('selected');
        $(this).find('input[type="radio"]').prop('checked', true);
        
        handleStrategyChange();
    });

    // Handle strategy change
    function handleStrategyChange() {
        const strategy = $('input[name="content_strategy"]:checked').val();
        
        // Hide all conditional sections
        $('#template-selection').hide();
        $('#content-options').hide();
        
        // Show relevant sections based on strategy
        if (strategy === 'copy_template') {
            $('#template-selection').show();
            $('#content-options').show();
        } else if (strategy === 'copy_previous') {
            $('#content-options').show();
        }
    }

    // Initialize on page load
    handleStrategyChange();

    // Handle form submission
    $('#batchCreateForm').submit(function(e) {
        const strategy = $('input[name="content_strategy"]:checked').val();
        
        if (!strategy) {
            e.preventDefault();
            alert('Please select a content strategy.');
            return false;
        }
        
        if (strategy === 'copy_template' && !$('#template_id').val()) {
            e.preventDefault();
            alert('Please select a template.');
            return false;
        }
    });

    // Auto-generate batch name if empty
    $('#name').on('blur', function() {
        if (!$(this).val()) {
            const courseTitle = '{{ $course->title }}';
            const batchNumber = {{ ($previousBatches->max('batch_number') ?? 0) + 1 }};
            $(this).val(`Batch #${batchNumber} - ${courseTitle}`);
        }
    });
});
</script>
@endsection
