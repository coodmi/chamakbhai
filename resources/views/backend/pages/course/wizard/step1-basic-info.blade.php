@extends('backend.pages.course.wizard.layout')

@section('step-content')
<div class="row">
    <div class="col-12">
        <div class="callout callout-info">
            <h5><i class="fas fa-info-circle"></i> Basic Course Information</h5>
            Let's start by setting up the fundamental details of your course. This information will be displayed to students and help them understand what your course offers.
        </div>
    </div>
</div>

<form method="POST" action="{{ route('admin.course.wizard.process', ['step' => 1]) }}" id="wizard-form">
    @csrf
    
    <!-- Debug information -->
    <input type="hidden" name="debug_info" value="step1_submission_{{ now()->timestamp }}">
    <input type="hidden" name="user_id" value="{{ auth()->id() }}">
    <input type="hidden" name="session_id" value="{{ session()->getId() }}">
    
    <!-- Add debug comments -->
    <!-- Form Action: {{ route('admin.course.wizard.process', ['step' => 1]) }} -->
    <!-- Current User: {{ auth()->user()->name ?? 'Not authenticated' }} -->
    <!-- Session ID: {{ session()->getId() }} -->
    
    <div class="row">
        <!-- Left Column -->
        <div class="col-lg-8">
            <!-- Course Details Card -->
            <div class="card card-primary">
                <div class="card-header">
                    <h3 class="card-title"><i class="fas fa-graduation-cap"></i> Course Details</h3>
                </div>
                <div class="card-body">
                    <!-- Course Title -->
                    <div class="form-group">
                        <label for="title" class="form-label">
                            Course Title <span class="text-danger">*</span>
                        </label>
                        <input type="text" 
                               name="title" 
                               id="title"
                               class="form-control @error('title') is-invalid @enderror" 
                               value="{{ old('title', $wizardData['course_data']['step1']['title'] ?? '') }}"
                               placeholder="e.g., Complete Web Development Bootcamp"
                               required>
                        @error('title')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                        <small class="form-text text-muted">Choose a clear, descriptive title that explains what students will learn</small>
                    </div>

                    <!-- Course Description -->
                    <div class="form-group">
                        <label for="description" class="form-label">
                            Course Description <span class="text-danger">*</span>
                        </label>
                        <textarea name="description" 
                                  id="description" 
                                  class="form-control @error('description') is-invalid @enderror" 
                                  rows="6"
                                  placeholder="Provide a comprehensive description of your course..."
                                  required>{{ old('description', $wizardData['course_data']['step1']['description'] ?? '') }}</textarea>
                        @error('description')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                        <small class="form-text text-muted">Describe what students will learn, prerequisites, and course outcomes</small>
                    </div>

                    <!-- About Course -->
                    <div class="form-group">
                        <label for="about" class="form-label">
                            About This Course <span class="text-danger">*</span>
                        </label>
                        <textarea name="about" 
                                  id="about" 
                                  class="form-control @error('about') is-invalid @enderror" 
                                  rows="4"
                                  placeholder="Share what makes this course unique and valuable..."
                                  required>{{ old('about', $wizardData['course_data']['step1']['about'] ?? '') }}</textarea>
                        @error('about')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                        <small class="form-text text-muted">Highlight key benefits and what sets this course apart</small>
                    </div>
                </div>
            </div>
        </div>

        <!-- Right Column -->
        <div class="col-lg-4">
            <!-- Course Settings Card -->
            <div class="card card-secondary">
                <div class="card-header">
                    <h3 class="card-title"><i class="fas fa-cogs"></i> Course Settings</h3>
                </div>
                <div class="card-body">
                    <!-- Course Category -->
                    <div class="form-group">
                        <label for="category_id" class="form-label">
                            Course Category
                        </label>
                        <select name="category_id" 
                                id="category_id" 
                                class="form-control @error('category_id') is-invalid @enderror">
                            <option value="">Select Category</option>
                            @foreach($categories as $category)
                                <option value="{{ $category->id }}" 
                                        {{ old('category_id', $wizardData['course_data']['step1']['category_id'] ?? '') == $category->id ? 'selected' : '' }}>
                                    {{ $category->name }}
                                </option>
                            @endforeach
                        </select>
                        @error('category_id')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                        <small class="form-text text-muted">Help students find your course by selecting the most relevant category</small>
                    </div>

                    <!-- Primary Trainers -->
                    <div class="form-group">
                        <label for="trainer_id" class="form-label">
                            Primary Trainers <span class="text-danger">*</span>
                        </label>
                        <select name="trainer_id[]" 
                                id="trainer_id" 
                                class="form-control @error('trainer_id') is-invalid @enderror" 
                                multiple 
                                required>
                            @foreach($trainers as $trainer)
                                <option value="{{ $trainer->id }}" 
                                        {{ in_array($trainer->id, old('trainer_id', $wizardData['course_data']['step1']['trainer_id'] ?? [])) ? 'selected' : '' }}>
                                    {{ $trainer->full_name }}
                                </option>
                            @endforeach
                        </select>
                        @error('trainer_id')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                        <small class="form-text text-muted">Select one or more trainers who will lead this course</small>
                    </div>

                    <!-- Support Trainers -->
                    <div class="form-group">
                        <label for="support_trainer_id" class="form-label">
                            Support Trainers
                        </label>
                        <select name="support_trainer_id[]" 
                                id="support_trainer_id" 
                                class="form-control @error('support_trainer_id') is-invalid @enderror" 
                                multiple>
                            @foreach($supportTrainers as $trainer)
                                <option value="{{ $trainer->id }}" 
                                        {{ in_array($trainer->id, old('support_trainer_id', $wizardData['course_data']['step1']['support_trainer_id'] ?? [])) ? 'selected' : '' }}>
                                    {{ $trainer->full_name }}
                                </option>
                            @endforeach
                        </select>
                        @error('support_trainer_id')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                        <small class="form-text text-muted">Optional: Add support trainers for assistance and Q&A</small>
                    </div>
                </div>
            </div>

            <!-- Help Box -->
            <div class="callout callout-warning">
                <h5><i class="fas fa-lightbulb"></i> Pro Tips</h5>
                <ul class="mb-0">
                    <li>Use keywords students might search for in your title</li>
                    <li>Write descriptions from the student's perspective</li>
                    <li>Include learning outcomes and career benefits</li>
                    <li>Choose trainers with relevant expertise</li>
                </ul>
            </div>
        </div>
    </div>
</form>
@endsection

@section('navigation-buttons')
<button type="submit" form="wizard-form" class="btn btn-primary" id="next-btn">
    <i class="fas fa-arrow-right me-1"></i> Next: Configuration
</button>
@endsection

@push('script')
<script>
document.addEventListener('DOMContentLoaded', function() {
    const form = document.getElementById('wizard-form');
    const nextBtn = document.getElementById('next-btn');
    
    if (!form) {
        console.error('Wizard form not found');
        return;
    }
    
    console.log('Wizard form initialized:', form.action);
    
    // Simple form validation
    form.addEventListener('submit', function(e) {
        console.log('Form submission started');
        
        // Check required fields
        const requiredFields = form.querySelectorAll('[required]');
        let hasErrors = false;
        
        requiredFields.forEach(field => {
            const isEmpty = !field.value || (field.type === 'select-multiple' && field.selectedOptions.length === 0);
            
            if (isEmpty) {
                field.classList.add('is-invalid');
                hasErrors = true;
            } else {
                field.classList.remove('is-invalid');
                field.classList.add('is-valid');
            }
        });
        
        if (hasErrors) {
            e.preventDefault();
            alert('Please fill in all required fields');
            return false;
        }
        
        // Disable button to prevent double submission
        if (nextBtn) {
            nextBtn.disabled = true;
            nextBtn.innerHTML = '<i class="fas fa-spinner fa-spin me-1"></i> Processing...';
        }
        
        // Disable beforeunload for this submission
        window.onbeforeunload = null;
        
        console.log('Form submission proceeding...');
        return true;
    });
    
    // Real-time validation
    const inputs = form.querySelectorAll('input, textarea, select');
    inputs.forEach(input => {
        input.addEventListener('blur', function() {
            if (this.hasAttribute('required') && this.value.trim()) {
                this.classList.remove('is-invalid');
                this.classList.add('is-valid');
            }
        });
    });
    
    // Initialize Select2 if available
    if (typeof $ !== 'undefined' && $.fn.select2) {
        $('#trainer_id, #support_trainer_id').select2({
            placeholder: 'Select trainers...',
            allowClear: true,
            width: '100%'
        });
    }
    
    // Override the layout's beforeunload handler for the wizard
    window.addEventListener('beforeunload', function(e) {
        // Allow form submission in wizard without confirmation
        if (form.getAttribute('data-submitting') === 'true') {
            return undefined;
        }
    });
    
    // Mark form as submitting when it's being submitted
    form.addEventListener('submit', function() {
        form.setAttribute('data-submitting', 'true');
    });
});
</script>
@endpush

@push('style')
<style>
    .callout {
        margin: 20px 0;
        padding: 15px 30px 15px 15px;
        border-left: 5px solid #eee;
    }
    
    .callout-info {
        border-left-color: #5bc0de;
        background-color: #d9edf7;
    }
    
    .callout-warning {
        border-left-color: #f0ad4e;
        background-color: #fcf8e3;
    }
    
    .card-header {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        color: white;
    }
    
    .card-secondary .card-header {
        background: linear-gradient(135deg, #6c757d 0%, #495057 100%);
    }
    
    .select2-container--default .select2-selection--multiple {
        border: 1px solid #ced4da;
        border-radius: 0.25rem;
        min-height: 38px;
    }
    
    .select2-container--default.select2-container--focus .select2-selection--multiple {
        border-color: #80bdff;
        box-shadow: 0 0 0 0.2rem rgba(0, 123, 255, 0.25);
    }
    
    .form-control:focus {
        border-color: #80bdff;
        box-shadow: 0 0 0 0.2rem rgba(0, 123, 255, 0.25);
    }
    
    .is-valid {
        border-color: #28a745;
    }
    
    .is-valid:focus {
        border-color: #28a745;
        box-shadow: 0 0 0 0.2rem rgba(40, 167, 69, 0.25);
    }
    
    .text-danger {
        color: #dc3545 !important;
    }
</style>
@endpush