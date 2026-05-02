@extends('backend.pages.course.wizard.layout')

@section('step-content')
<div class="row">
    <div class="col-12">
        <div class="callout callout-info">
            <h5><i class="fas fa-cogs"></i> Course Configuration</h5>
            Configure the technical details of your course including pricing, delivery format, and structure. These settings will determine how students access and progress through your course.
        </div>
    </div>
</div>

<form method="POST" action="{{ route('admin.course.wizard.process', ['step' => 2]) }}" id="wizard-form">
    @csrf
    
    <!-- Debug information -->
    <input type="hidden" name="debug_info" value="step2_submission_{{ now()->timestamp }}">
    <input type="hidden" name="user_id" value="{{ auth()->id() }}">
    <input type="hidden" name="session_id" value="{{ session()->getId() }}">
    
    <!-- Form Action: {{ route('admin.course.wizard.process', ['step' => 2]) }} -->
    <!-- Current User: {{ auth()->user()->name ?? 'Not authenticated' }} -->
    <!-- Session ID: {{ session()->getId() }} -->
    
    <div class="row">
        <!-- Left Column -->
        <div class="col-lg-8">
            <!-- Course Type Card -->
            <div class="card card-primary">
                <div class="card-header">
                    <h3 class="card-title"><i class="fas fa-video"></i> Course Type</h3>
                </div>
                <div class="card-body">
                    <div class="row g-3">
                        <div class="col-md-6">
                            <div class="card course-type-card {{ old('type', $wizardData['course_data']['step2']['type'] ?? '') == 'recorded' ? 'border-primary bg-primary-subtle' : '' }}" data-type="recorded">
                                <div class="card-body text-center py-4">
                                    <div class="d-flex justify-content-center align-items-center mb-3">
                                        <i class="fas fa-play-circle fa-3x text-primary"></i>
                                    </div>
                                    <h5 class="card-title">Recorded Course</h5>
                                    <p class="card-text small text-muted">
                                        Pre-recorded lessons that students can access anytime. Perfect for self-paced learning.
                                    </p>
                                    <div class="form-check d-flex justify-content-center align-items-center">
                                        <input class="form-check-input me-2" type="radio" name="type" id="type_recorded" value="recorded" 
                                               {{ old('type', $wizardData['course_data']['step2']['type'] ?? '') == 'recorded' ? 'checked' : '' }} required>
                                        <label class="form-check-label fw-bold" for="type_recorded">
                                            Select Recorded
                                        </label>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="card course-type-card {{ old('type', $wizardData['course_data']['step2']['type'] ?? '') == 'live' ? 'border-primary bg-primary-subtle' : '' }}" data-type="live">
                                <div class="card-body text-center py-4">
                                    <div class="d-flex justify-content-center align-items-center mb-3">
                                        <i class="fas fa-video fa-3x text-success"></i>
                                    </div>
                                    <h5 class="card-title">Live Course</h5>
                                    <p class="card-text small text-muted">
                                        Scheduled live sessions with real-time interaction. Great for cohort-based learning.
                                    </p>
                                    <div class="form-check d-flex justify-content-center align-items-center">
                                        <input class="form-check-input me-2" type="radio" name="type" id="type_live" value="live" 
                                               {{ old('type', $wizardData['course_data']['step2']['type'] ?? '') == 'live' ? 'checked' : '' }} required>
                                        <label class="form-check-label fw-bold" for="type_live">
                                            Select Live
                                        </label>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    @error('type')
                        <div class="invalid-feedback d-block">{{ $message }}</div>
                    @enderror
                </div>
            </div>

            <!-- Course Settings (shown for both types) -->
            <div id="course-settings" class="form-group" style="display: none;">
                <div class="card border-info">
                    <div class="card-header bg-info text-white">
                        <h6 class="mb-0">
                            <i class="fas fa-cogs me-2"></i>
                            Course Settings
                        </h6>
                    </div>
                    <div class="card-body">
                        <!-- First Row: Batch Number (always visible) -->
                        <div class="row g-3">
                            <div class="col-md-6">
                                <label for="batch_no" class="form-label">
                                    Batch Number <span class="text-danger">*</span>
                                </label>
                                <input type="number" 
                                       name="batch_no" 
                                       id="batch_no"
                                       class="form-control @error('batch_no') is-invalid @enderror" 
                                       value="{{ old('batch_no', $wizardData['course_data']['step2']['batch_no'] ?? '1') }}"
                                       min="1"
                                       placeholder="1"
                                       required>
                                @error('batch_no')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                                <small class="form-text text-muted">Batch number for this course offering</small>
                            </div>
                        </div>
                        
                        <!-- Live Course Specific Fields -->
                        <div id="live-specific-fields" class="row g-3 mt-3" style="display: none;">
                            <div class="col-md-6">
                                <label for="start_date" class="form-label">
                                    Start Date <span class="text-danger">*</span>
                                </label>
                                <input type="date" 
                                       name="start_date" 
                                       id="start_date"
                                       class="form-control @error('start_date') is-invalid @enderror" 
                                       value="{{ old('start_date', $wizardData['course_data']['step2']['start_date'] ?? '') }}"
                                       min="{{ date('Y-m-d', strtotime('+1 day')) }}">
                                @error('start_date')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                                <small class="form-text text-muted">When the live sessions will begin</small>
                            </div>
                            <div class="col-md-12">
                                <label for="schedule" class="form-label">
                                    Schedule <span class="text-danger">*</span>
                                </label>
                                <input type="text" 
                                       name="schedule" 
                                       id="schedule"
                                       class="form-control @error('schedule') is-invalid @enderror" 
                                       value="{{ old('schedule', $wizardData['course_data']['step2']['schedule'] ?? '') }}"
                                       placeholder="e.g., Mon-Wed-Fri 7:00-9:00 PM">
                                @error('schedule')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                                <small class="form-text text-muted">Weekly schedule for live sessions</small>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Course Structure Card -->
            <div class="card card-secondary mt-3">
                <div class="card-header">
                    <h3 class="card-title"><i class="fas fa-sitemap"></i> Course Structure</h3>
                </div>
                <div class="card-body">
                    <div class="row g-3">
                        <div class="col-md-4">
                            <label for="total_module" class="form-label">
                                Total Modules <span class="text-danger">*</span>
                            </label>
                            <input type="number" 
                                   name="total_module" 
                                   id="total_module"
                                   class="form-control @error('total_module') is-invalid @enderror" 
                                   value="{{ old('total_module', $wizardData['course_data']['step2']['total_module'] ?? '') }}"
                                   min="1"
                                   placeholder="e.g., 8"
                                   required>
                            @error('total_module')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                            <small class="form-text text-muted">Number of modules/sections in your course</small>
                        </div>
                        <div class="col-md-4">
                            <label for="total_class" class="form-label">
                                Total Lessons <span class="text-danger">*</span>
                            </label>
                            <input type="number" 
                                   name="total_class" 
                                   id="total_class"
                                   class="form-control @error('total_class') is-invalid @enderror" 
                                   value="{{ old('total_class', $wizardData['course_data']['step2']['total_class'] ?? '') }}"
                                   min="1"
                                   placeholder="e.g., 24"
                                   required>
                            @error('total_class')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                            <small class="form-text text-muted">Total number of lessons across all modules</small>
                        </div>
                        <div class="col-md-4">
                            <label for="duration" class="form-label">
                                Course Duration <span class="text-danger">*</span>
                            </label>
                            <input type="text" 
                                   name="duration" 
                                   id="duration"
                                   class="form-control @error('duration') is-invalid @enderror" 
                                   value="{{ old('duration', $wizardData['course_data']['step2']['duration'] ?? '') }}"
                                   placeholder="e.g., 12 weeks"
                                   required>
                            @error('duration')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                            <small class="form-text text-muted">Expected time to complete the course</small>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Right Column -->
        <div class="col-lg-4">
            <!-- Pricing Card -->
            <div class="card card-success">
                <div class="card-header">
                    <h3 class="card-title"><i class="fas fa-dollar-sign"></i> Pricing</h3>
                </div>
                <div class="card-body">
                    <div class="form-group">
                        <label for="price" class="form-label">
                            Course Price <span class="text-danger">*</span>
                        </label>
                        <div class="input-group">
                            <span class="input-group-text">৳</span>
                            <input type="number" 
                                   name="price" 
                                   id="price"
                                   class="form-control @error('price') is-invalid @enderror" 
                                   value="{{ old('price', $wizardData['course_data']['step2']['price'] ?? '') }}"
                                   min="0"
                                   step="0.01"
                                   placeholder="15000.00"
                                   required>
                        </div>
                        @error('price')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="form-group">
                        <label for="discount_price" class="form-label">
                            Discount Price
                        </label>
                        <div class="input-group">
                            <span class="input-group-text">৳</span>
                            <input type="number" 
                                   name="discount_price" 
                                   id="discount_price"
                                   class="form-control @error('discount_price') is-invalid @enderror" 
                                   value="{{ old('discount_price', $wizardData['course_data']['step2']['discount_price'] ?? '') }}"
                                   min="0"
                                   step="0.01"
                                   placeholder="10000.00">
                        </div>
                        @error('discount_price')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                        <small class="form-text text-muted">Optional: Set a promotional price</small>
                    </div>

                    <div id="pricing-preview" class="alert alert-light border mt-3" style="display: none;">
                        <h6 class="mb-2">Pricing Preview:</h6>
                        <div id="preview-content"></div>
                    </div>
                </div>
            </div>

            <!-- Course Guidelines -->
            <div class="callout callout-warning mt-3">
                <h5><i class="fas fa-exclamation-triangle"></i> Important Guidelines</h5>
                <ul class="mb-0">
                    <li>Live courses require specific start dates and schedules</li>
                    <li>Plan your modules to be roughly equal in content</li>
                    <li>Consider market rates when setting prices</li>
                    <li>Discount prices should provide significant value</li>
                </ul>
            </div>

            <!-- Structure Calculator -->
            <div class="card card-info mt-3">
                <div class="card-header">
                    <h3 class="card-title"><i class="fas fa-calculator"></i> Structure Calculator</h3>
                </div>
                <div class="card-body">
                    <div id="structure-summary">
                        <p class="text-muted mb-2">Average lessons per module:</p>
                        <div class="h5 text-primary" id="avg-lessons">-</div>
                        <p class="text-muted mb-0">This helps ensure balanced content distribution</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</form>
@endsection

@section('navigation-buttons')
<button type="submit" form="wizard-form" class="btn btn-primary" id="next-btn">
    <i class="fas fa-arrow-right me-1"></i> Next: Media & Resources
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
            if (!field.value.trim()) {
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
    
    // Course type selection
    const typeCards = document.querySelectorAll('.course-type-card');
    const typeRadios = document.querySelectorAll('input[name="type"]');
    const courseSettings = document.getElementById('course-settings');
    const liveSpecificFields = document.getElementById('live-specific-fields');
    
    function updateCourseType() {
        const selectedType = document.querySelector('input[name="type"]:checked')?.value;
        
        // Update card styles
        typeCards.forEach(card => {
            const cardType = card.dataset.type;
            if (cardType === selectedType) {
                card.classList.add('border-primary', 'bg-primary-subtle');
            } else {
                card.classList.remove('border-primary', 'bg-primary-subtle');
            }
        });
        
        // Show course settings for any selected type
        if (selectedType) {
            courseSettings.style.display = 'block';
            document.getElementById('batch_no').required = true;
            
            // Show/hide live-specific fields
            if (selectedType === 'live') {
                if (liveSpecificFields) {
                    liveSpecificFields.style.display = 'flex'; // Use flex to maintain row layout
                }
                document.getElementById('start_date').required = true;
                document.getElementById('schedule').required = true;
            } else {
                if (liveSpecificFields) {
                    liveSpecificFields.style.display = 'none';
                }
                document.getElementById('start_date').required = false;
                document.getElementById('schedule').required = false;
            }
        } else {
            courseSettings.style.display = 'none';
            document.getElementById('batch_no').required = false;
            document.getElementById('start_date').required = false;
            document.getElementById('schedule').required = false;
        }
    }
    
    // Course type card click handlers
    typeCards.forEach(card => {
        card.addEventListener('click', function() {
            const radio = this.querySelector('input[type="radio"]');
            radio.checked = true;
            updateCourseType();
        });
    });
    
    // Radio button change handlers
    typeRadios.forEach(radio => {
        radio.addEventListener('change', updateCourseType);
    });
    
    // Initial update
    updateCourseType();
    
    // Pricing preview
    const priceInput = document.getElementById('price');
    const discountInput = document.getElementById('discount_price');
    const pricingPreview = document.getElementById('pricing-preview');
    const previewContent = document.getElementById('preview-content');
    
    function updatePricingPreview() {
        const price = parseFloat(priceInput.value) || 0;
        const discount = parseFloat(discountInput.value) || 0;
        
        if (price > 0) {
            let content = `<div class="d-flex justify-content-between">`;
            
            if (discount > 0 && discount < price) {
                const savings = price - discount;
                const percentage = Math.round((savings / price) * 100);
                content += `
                    <span>Regular Price:</span>
                    <span class="text-decoration-line-through">৳${price.toFixed(2)}</span>
                </div>
                <div class="d-flex justify-content-between">
                    <span><strong>Sale Price:</strong></span>
                    <span class="text-success"><strong>৳${discount.toFixed(2)}</strong></span>
                </div>
                <div class="d-flex justify-content-between">
                    <span class="small text-success">You Save:</span>
                    <span class="small text-success">৳${savings.toFixed(2)} (${percentage}%)</span>
                `;
            } else {
                content += `
                    <span><strong>Course Price:</strong></span>
                    <span class="text-primary"><strong>৳${price.toFixed(2)}</strong></span>
                `;
            }
            
            content += '</div>';
            previewContent.innerHTML = content;
            pricingPreview.style.display = 'block';
        } else {
            pricingPreview.style.display = 'none';
        }
    }
    
    priceInput.addEventListener('input', updatePricingPreview);
    discountInput.addEventListener('input', updatePricingPreview);
    updatePricingPreview();
    
    // Structure calculator
    const moduleInput = document.getElementById('total_module');
    const lessonInput = document.getElementById('total_class');
    const avgLessonsDisplay = document.getElementById('avg-lessons');
    
    function updateStructureCalculator() {
        const modules = parseInt(moduleInput.value) || 0;
        const lessons = parseInt(lessonInput.value) || 0;
        
        if (modules > 0 && lessons > 0) {
            const avg = (lessons / modules).toFixed(1);
            avgLessonsDisplay.textContent = avg;
            
            if (avg < 2) {
                avgLessonsDisplay.className = 'h5 text-warning';
            } else if (avg > 10) {
                avgLessonsDisplay.className = 'h5 text-danger';
            } else {
                avgLessonsDisplay.className = 'h5 text-success';
            }
        } else {
            avgLessonsDisplay.textContent = '-';
            avgLessonsDisplay.className = 'h5 text-muted';
        }
    }
    
    moduleInput.addEventListener('input', updateStructureCalculator);
    lessonInput.addEventListener('input', updateStructureCalculator);
    updateStructureCalculator();
    
    // Discount validation
    discountInput.addEventListener('blur', function() {
        const price = parseFloat(priceInput.value) || 0;
        const discount = parseFloat(this.value) || 0;
        
        if (discount >= price && price > 0) {
            this.setCustomValidity('Discount price must be less than the regular price');
            this.classList.add('is-invalid');
        } else {
            this.setCustomValidity('');
            this.classList.remove('is-invalid');
        }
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
    
    .card-success .card-header {
        background: linear-gradient(135deg, #28a745 0%, #20c997 100%);
    }
    
    .card-info .card-header {
        background: linear-gradient(135deg, #17a2b8 0%, #138496 100%);
    }
    
    .course-type-card {
        cursor: pointer;
        transition: all 0.3s ease;
        height: 100%;
    }
    
    .course-type-card:hover {
        transform: translateY(-2px);
        box-shadow: 0 4px 12px rgba(0,0,0,0.1);
    }
    
    .bg-primary-subtle {
        background-color: rgba(102, 126, 234, 0.1) !important;
    }
    
    .input-group-text {
        background-color: #f8f9fa;
        border-color: #ced4da;
    }
    
    .form-check-input:checked {
        background-color: #007bff;
        border-color: #007bff;
    }
    
    #structure-summary {
        text-align: center;
    }
    
    #avg-lessons {
        font-size: 2rem;
        font-weight: bold;
    }
    
    .text-danger {
        color: #dc3545 !important;
    }
</style>
@endpush