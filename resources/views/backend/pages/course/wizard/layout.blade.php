@extends('backend.master')

@section('content')
<!-- Content Header (Page header) -->
<div class="content-header">
    <div class="container-fluid">
        <div class="row mb-2">
            <div class="col-sm-6">
                <h1 class="m-0">
                    <i class="fas fa-magic text-primary"></i>
                    Course Creation Wizard
                </h1>
            </div>
            <div class="col-sm-6">
                <ol class="breadcrumb float-sm-right">
                    <li class="breadcrumb-item"><a href="{{ route('admin.course.index') }}">Courses</a></li>
                    <li class="breadcrumb-item active">Create Course Wizard</li>
                </ol>
            </div>
        </div>
    </div>
</div>

<!-- Main content -->
<section class="content">
    <div class="container-fluid">
        
        <!-- Wizard Progress Steps -->
        <div class="row mb-4">
            <div class="col-12">
                <div class="card card-outline card-primary">
                    <div class="card-header">
                        <h3 class="card-title">
                            <i class="fas fa-route"></i>
                            Progress: Step {{ $currentStep ?? 1 }} of {{ count($steps ?? []) }}
                        </h3>
                        <div class="card-tools">
                            <span class="badge badge-primary">{{ $progressPercentage ?? 0 }}% Complete</span>
                        </div>
                    </div>
                    <div class="card-body p-3">
                        <!-- Progress Bar -->
                        <div class="progress progress-sm mb-3">
                            <div class="progress-bar bg-primary progress-bar-striped" 
                                 role="progressbar" 
                                 style="width: {{ $progressPercentage ?? 0 }}%"
                                 aria-valuenow="{{ $progressPercentage ?? 0 }}" 
                                 aria-valuemin="0" 
                                 aria-valuemax="100">
                            </div>
                        </div>
                        
                        <!-- Step Navigation Pills -->
                        <div class="wizard-steps">
                            @php
                                $stepTitles = [
                                    1 => ['title' => 'Basic Info', 'icon' => 'fas fa-info-circle'],
                                    2 => ['title' => 'Configuration', 'icon' => 'fas fa-cogs'], 
                                    3 => ['title' => 'Media', 'icon' => 'fas fa-photo-video'],
                                    4 => ['title' => 'Modules', 'icon' => 'fas fa-sitemap'],
                                    5 => ['title' => 'Lessons', 'icon' => 'fas fa-play-circle'],
                                    6 => ['title' => 'Assignments', 'icon' => 'fas fa-tasks'],
                                    7 => ['title' => 'Quizzes', 'icon' => 'fas fa-question-circle'],
                                    8 => ['title' => 'Review', 'icon' => 'fas fa-check-circle']
                                ];
                                $currentStepNum = $currentStep ?? 1;
                                $completedSteps = $wizardData['completed_steps'] ?? [];
                            @endphp
                            
                            <div class="d-flex flex-wrap justify-content-between">
                                @foreach($stepTitles as $stepNum => $stepInfo)
                                    <div class="step-item text-center mb-2">
                                        <div class="step-circle mx-auto mb-1 
                                            @if($stepNum == $currentStepNum) 
                                                bg-primary text-white
                                            @elseif(in_array($stepNum, $completedSteps)) 
                                                bg-success text-white
                                            @else 
                                                bg-light text-muted
                                            @endif
                                        ">
                                            @if(in_array($stepNum, $completedSteps) && $stepNum != $currentStepNum)
                                                <i class="fas fa-check"></i>
                                            @else
                                                <i class="{{ $stepInfo['icon'] }}"></i>
                                            @endif
                                        </div>
                                        <div class="step-title small 
                                            @if($stepNum == $currentStepNum) 
                                                text-primary font-weight-bold
                                            @elseif(in_array($stepNum, $completedSteps)) 
                                                text-success
                                            @else 
                                                text-muted
                                            @endif
                                        ">
                                            {{ $stepInfo['title'] }}
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        
        <!-- Main Wizard Content -->
        <div class="row">
            <div class="col-12">
                <div class="card card-outline card-info">
                    <div class="card-body">
                        @yield('step-content')
                    </div>
                    
                    <!-- Navigation Footer -->
                    <div class="card-footer bg-light">
                        <div class="row">
                            <div class="col-6">
                                @if(($currentStep ?? 1) > 1)
                                    <form method="POST" action="{{ route('admin.course.wizard.process', ['step' => $currentStep]) }}" style="display: inline;">
                                        @csrf
                                        <input type="hidden" name="action" value="back">
                                        <button type="submit" class="btn btn-default">
                                            <i class="fas fa-arrow-left me-1"></i> Back
                                        </button>
                                    </form>
                                @endif
                            </div>
                            <div class="col-6 text-right">
                                @yield('navigation-buttons')
                            </div>
                        </div>
                        
                        <!-- Quick Actions -->
                        <div class="row mt-3">
                            <div class="col-12 text-center">
                                <small class="text-muted">
                                    <a href="{{ route('admin.course.wizard.cancel') }}" 
                                       class="text-danger"
                                       onclick="return confirm('Are you sure you want to cancel? All progress will be lost.')">
                                        <i class="fas fa-times"></i> Cancel Wizard
                                    </a>
                                    <span class="mx-2">|</span>
                                    <a href="{{ route('admin.course.wizard.test') }}" class="text-info">
                                        <i class="fas fa-bug"></i> Debug Info
                                    </a>
                                </small>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        
    </div>
</section>
@endsection

@push('style')
<style>
/* Course Wizard AdminLTE Styles */
.wizard-steps .step-item {
    flex: 1;
    max-width: 120px;
}

.step-circle {
    width: 40px;
    height: 40px;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 16px;
    transition: all 0.3s ease;
    border: 2px solid #dee2e6;
}

.step-circle.bg-primary {
    border-color: #007bff;
    animation: pulse 2s infinite;
}

.step-circle.bg-success {
    border-color: #28a745;
}

@keyframes pulse {
    0% { box-shadow: 0 0 0 0 rgba(0, 123, 255, 0.7); }
    70% { box-shadow: 0 0 0 10px rgba(0, 123, 255, 0); }
    100% { box-shadow: 0 0 0 0 rgba(0, 123, 255, 0); }
}

.step-title {
    font-size: 0.8rem;
    line-height: 1.2;
    font-weight: 500;
}

/* Form Styles */
.form-group {
    margin-bottom: 1.5rem;
}

.form-label {
    font-weight: 600;
    color: #495057;
    margin-bottom: 0.5rem;
}

.required-asterisk {
    color: #dc3545;
}

.form-control, .form-select {
    border: 1px solid #ced4da;
    border-radius: 0.375rem;
    transition: border-color 0.15s ease-in-out, box-shadow 0.15s ease-in-out;
}

.form-control:focus, .form-select:focus {
    border-color: #80bdff;
    outline: 0;
    box-shadow: 0 0 0 0.2rem rgba(0, 123, 255, 0.25);
}

.is-valid {
    border-color: #28a745;
}

.is-invalid {
    border-color: #dc3545;
}

.section-title {
    color: #343a40;
    font-weight: 700;
    margin-bottom: 1rem;
    padding-bottom: 0.5rem;
    border-bottom: 2px solid #e9ecef;
}

/* Upload Areas */
.upload-area {
    border: 2px dashed #ced4da;
    border-radius: 0.375rem;
    padding: 2rem;
    text-align: center;
    cursor: pointer;
    transition: all 0.3s ease;
    background: #f8f9fa;
}

.upload-area:hover {
    border-color: #007bff;
    background: #e3f2fd;
}

.upload-preview {
    position: relative;
    border: 2px solid #28a745;
    border-radius: 0.375rem;
    overflow: hidden;
}

.upload-overlay {
    position: absolute;
    top: 0;
    left: 0;
    right: 0;
    bottom: 0;
    background: rgba(0, 0, 0, 0.7);
    display: flex;
    flex-direction: column;
    justify-content: center;
    align-items: center;
    opacity: 0;
    transition: opacity 0.3s ease;
}

.upload-preview:hover .upload-overlay {
    opacity: 1;
}

/* Course Type Cards */
.course-type-card {
    cursor: pointer;
    transition: all 0.3s ease;
    border: 2px solid #dee2e6;
}

.course-type-card:hover {
    border-color: #007bff;
    transform: translateY(-2px);
    box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
}

.course-type-card.border-primary {
    border-color: #007bff !important;
    background-color: rgba(0, 123, 255, 0.1) !important;
}

/* Module Cards */
.module-card .card {
    border: 1px solid #dee2e6;
    transition: all 0.3s ease;
}

.module-card .card:hover {
    box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
}

.module-preview {
    background: #f8f9fa;
    border: 1px solid #e9ecef;
    border-radius: 0.375rem;
}

/* Responsive Design */
@media (max-width: 768px) {
    .wizard-steps .step-item {
        margin-bottom: 0.5rem;
    }
    
    .step-circle {
        width: 35px;
        height: 35px;
        font-size: 14px;
    }
    
    .step-title {
        font-size: 0.75rem;
    }
    
    .upload-area {
        padding: 1.5rem 1rem;
    }
}

/* Animation for form validation */
.shake {
    animation: shake 0.82s cubic-bezier(.36,.07,.19,.97) both;
}

@keyframes shake {
    10%, 90% { transform: translate3d(-1px, 0, 0); }
    20%, 80% { transform: translate3d(2px, 0, 0); }
    30%, 50%, 70% { transform: translate3d(-4px, 0, 0); }
    40%, 60% { transform: translate3d(4px, 0, 0); }
}
</style>
@endpush

@push('script')
<script>
document.addEventListener('DOMContentLoaded', function() {
    // Enhanced error handling
    const firstError = document.querySelector('.is-invalid');
    if (firstError) {
        firstError.scrollIntoView({ behavior: 'smooth', block: 'center' });
        firstError.focus();
        firstError.closest('.form-group')?.classList.add('shake');
        setTimeout(() => {
            firstError.closest('.form-group')?.classList.remove('shake');
        }, 820);
    }
    
    // Form auto-save with enhanced feedback
    const form = document.querySelector('form[id="wizard-form"]');
    if (form) {
        const inputs = form.querySelectorAll('input, select, textarea');
        let saveTimeout;
        
        inputs.forEach(input => {
            input.addEventListener('change', function() {
                // Clear previous timeout
                clearTimeout(saveTimeout);
                
                // Save to localStorage with delay
                saveTimeout = setTimeout(() => {
                    localStorage.setItem('wizard_' + this.name, this.value);
                    
                    // Show save indicator
                    showSaveIndicator();
                }, 500);
            });
            
            // Load saved data
            const savedValue = localStorage.getItem('wizard_' + input.name);
            if (savedValue && !input.value) {
                input.value = savedValue;
            }
        });
    }
    
    // Enhanced beforeunload handling
    let formChanged = false;
    let isSubmitting = false;
    
    const formInputs = document.querySelectorAll('input, select, textarea');
    formInputs.forEach(input => {
        input.addEventListener('change', () => {
            if (!isSubmitting) {
                formChanged = true;
            }
        });
    });
    
    window.addEventListener('beforeunload', function(e) {
        if (formChanged && !isSubmitting) {
            e.preventDefault();
            e.returnValue = 'You have unsaved changes. Are you sure you want to leave?';
        }
    });
    
    // Form submission handlers
    const forms = document.querySelectorAll('form');
    forms.forEach(form => {
        form.addEventListener('submit', function() {
            isSubmitting = true;
            formChanged = false;
            
            // Add loading state to submit buttons
            const submitBtn = this.querySelector('button[type="submit"]');
            if (submitBtn && !submitBtn.disabled) {
                const originalText = submitBtn.innerHTML;
                submitBtn.disabled = true;
                submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Processing...';
                
                // Fallback to re-enable button after 10 seconds
                setTimeout(() => {
                    if (submitBtn.disabled) {
                        submitBtn.disabled = false;
                        submitBtn.innerHTML = originalText;
                        isSubmitting = false;
                    }
                }, 10000);
            }
        });
    });
    
    // Save indicator function
    function showSaveIndicator() {
        // Remove existing indicator
        const existingIndicator = document.querySelector('.save-indicator');
        if (existingIndicator) {
            existingIndicator.remove();
        }
        
        // Create new indicator
        const indicator = document.createElement('div');
        indicator.className = 'alert alert-success alert-dismissible fade show save-indicator';
        indicator.style.cssText = 'position: fixed; top: 20px; right: 20px; z-index: 9999; min-width: 200px;';
        indicator.innerHTML = `
            <i class="fas fa-check-circle"></i> 
            <small>Progress saved automatically</small>
            <button type="button" class="close" data-dismiss="alert">
                <span>&times;</span>
            </button>
        `;
        
        document.body.appendChild(indicator);
        
        // Auto-remove after 3 seconds
        setTimeout(() => {
            if (indicator && indicator.parentNode) {
                indicator.remove();
            }
        }, 3000);
    }
    
    // Keyboard shortcuts
    document.addEventListener('keydown', function(e) {
        // Ctrl+Enter or Cmd+Enter to submit form
        if ((e.ctrlKey || e.metaKey) && e.key === 'Enter') {
            const activeForm = document.querySelector('form[id="wizard-form"]');
            if (activeForm) {
                activeForm.submit();
            }
        }
        
        // Escape to cancel
        if (e.key === 'Escape') {
            const cancelBtn = document.querySelector('a[href*="cancel"]');
            if (cancelBtn && confirm('Cancel wizard? All progress will be lost.')) {
                window.location.href = cancelBtn.href;
            }
        }
    });
    
    // Enhanced form validation visual feedback
    const validateField = (field) => {
        const value = field.value.trim();
        const isRequired = field.hasAttribute('required');
        const fieldGroup = field.closest('.form-group');
        
        if (isRequired && !value) {
            field.classList.add('is-invalid');
            field.classList.remove('is-valid');
            fieldGroup?.classList.add('shake');
            setTimeout(() => fieldGroup?.classList.remove('shake'), 820);
        } else if (value) {
            field.classList.add('is-valid');
            field.classList.remove('is-invalid');
        } else {
            field.classList.remove('is-valid', 'is-invalid');
        }
    };
    
    // Apply validation to all form fields
    formInputs.forEach(input => {
        input.addEventListener('blur', () => validateField(input));
        input.addEventListener('input', () => {
            // Clear invalid state on input
            if (input.classList.contains('is-invalid')) {
                validateField(input);
            }
        });
    });
});
</script>
@endpush