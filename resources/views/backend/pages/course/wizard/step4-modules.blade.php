@extends('backend.pages.course.wizard.layout')

@section('step-content')
<div class="row">
    <div class="col-12">
        <div class="callout callout-info">
            <h5><i class="fas fa-sitemap"></i> Course Modules</h5>
            Structure your course by creating modules. Based on your configuration, you need <strong>{{ $totalModules }}</strong> modules. 
            Each module should represent a major topic or learning objective.
        </div>
    </div>
</div>

<form method="POST" action="{{ route('admin.course.wizard.process', ['step' => 4]) }}" id="wizard-form">
    @csrf
    
    <!-- Debug information -->
    <input type="hidden" name="debug_info" value="step4_submission_{{ now()->timestamp }}">
    <input type="hidden" name="user_id" value="{{ auth()->id() }}">
    <input type="hidden" name="session_id" value="{{ session()->getId() }}">
    
    <!-- Form Action: {{ route('admin.course.wizard.process', ['step' => 4]) }} -->
    <!-- Current User: {{ auth()->user()->name ?? 'Not authenticated' }} -->
    <!-- Session ID: {{ session()->getId() }} -->
    
    <div class="row">
        <div class="col-lg-8">
            <!-- Modules Container -->
            <div id="modules-container">
                @for($i = 1; $i <= $totalModules; $i++)
                    @php
                        $moduleData = $existingModules[$i-1] ?? [];
                    @endphp
                    <div class="module-card mb-4" data-module="{{ $i }}">
                        <div class="card card-primary">
                            <div class="card-header">
                                <div class="d-flex justify-content-between align-items-center">
                                    <h3 class="card-title">
                                        <i class="fas fa-layer-group"></i>
                                        Module {{ $i }}
                                    </h3>
                                    <div class="module-status">
                                        <span class="badge bg-{{ empty($moduleData) ? 'secondary' : 'success' }}">
                                            {{ empty($moduleData) ? 'Not Configured' : 'Configured' }}
                                        </span>
                                    </div>
                                </div>
                            </div>
                            <div class="card-body">
                                <div class="row">
                                    <div class="col-md-8">
                                        <!-- Module Title -->
                                        <div class="form-group">
                                            <label for="modules_{{ $i }}_title" class="form-label">
                                                Module Title <span class="text-danger">*</span>
                                            </label>
                                            <input type="text" 
                                                   name="modules[{{ $i-1 }}][module_title]" 
                                                   id="modules_{{ $i }}_title"
                                                   class="form-control module-title-input @error('modules.'.($i-1).'.module_title') is-invalid @enderror" 
                                                   value="{{ old('modules.'.($i-1).'.module_title', $moduleData['module_title'] ?? '') }}"
                                                   placeholder="e.g., Introduction to Web Development"
                                                   required>
                                            @error('modules.'.($i-1).'.module_title')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                        </div>

                                        <!-- Module Description -->
                                        <div class="form-group">
                                            <label for="modules_{{ $i }}_description" class="form-label">
                                                Module Description
                                            </label>
                                            <textarea name="modules[{{ $i-1 }}][module_description]" 
                                                      id="modules_{{ $i }}_description"
                                                      class="form-control @error('modules.'.($i-1).'.module_description') is-invalid @enderror" 
                                                      rows="3"
                                                      placeholder="Describe what students will learn in this module...">{{ old('modules.'.($i-1).'.module_description', $moduleData['module_description'] ?? '') }}</textarea>
                                            @error('modules.'.($i-1).'.module_description')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                        </div>
                                    </div>
                                    <div class="col-md-4">
                                        <!-- Sort Order -->
                                        <div class="form-group">
                                            <label for="modules_{{ $i }}_sort" class="form-label">
                                                Module Order
                                            </label>
                                            <input type="number" 
                                                   name="modules[{{ $i-1 }}][sort_order]" 
                                                   id="modules_{{ $i }}_sort"
                                                   class="form-control @error('modules.'.($i-1).'.sort_order') is-invalid @enderror" 
                                                   value="{{ old('modules.'.($i-1).'.sort_order', $moduleData['sort_order'] ?? $i) }}"
                                                   min="1"
                                                   readonly>
                                            @error('modules.'.($i-1).'.sort_order')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                        </div>

                                        <!-- Module Preview -->
                                        <div class="module-preview mt-3 p-3 bg-light rounded">
                                            <h6 class="text-muted mb-2">Preview:</h6>
                                            <div class="preview-title fw-bold text-primary" id="preview_{{ $i }}">
                                                {{ $moduleData['module_title'] ?? 'Module Title' }}
                                            </div>
                                            <div class="preview-order small text-muted">
                                                Order: {{ $i }}
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                @endfor
            </div>

            <!-- Bulk Actions -->
            <div class="card card-info">
                <div class="card-header">
                    <h3 class="card-title">
                        <i class="fas fa-magic"></i>
                        Quick Setup Tools
                    </h3>
                </div>
                <div class="card-body">
                    <div class="row g-3">
                        <div class="col-md-6">
                            <button type="button" class="btn btn-outline-primary btn-sm w-100" id="auto-fill-modules">
                                <i class="fas fa-wand-magic me-1"></i>
                                Auto-Generate Module Names
                            </button>
                        </div>
                        <div class="col-md-6">
                            <button type="button" class="btn btn-outline-success btn-sm w-100" id="clear-all-modules">
                                <i class="fas fa-eraser me-1"></i>
                                Clear All Modules
                            </button>
                        </div>
                    </div>
                    <small class="form-text text-muted mt-2">
                        Use these tools to quickly set up your modules or start fresh.
                    </small>
                </div>
            </div>
        </div>

        <!-- Right Column - Guidelines and Progress -->
        <div class="col-lg-4">
            <!-- Progress Tracker -->
            <div class="card card-success">
                <div class="card-header">
                    <h3 class="card-title">
                        <i class="fas fa-chart-line"></i>
                        Module Progress
                    </h3>
                </div>
                <div class="card-body">
                    <div class="progress mb-3">
                        <div class="progress-bar bg-success" id="module-progress-bar" role="progressbar" style="width: 0%"></div>
                    </div>
                    <div class="d-flex justify-content-between">
                        <span class="small">Completed:</span>
                        <span class="small fw-bold" id="module-progress-text">0 / {{ $totalModules }}</span>
                    </div>
                </div>
            </div>

            <!-- Module Guidelines -->
            <div class="callout callout-info">
                <h5><i class="fas fa-info-circle"></i> Module Guidelines</h5>
                <ul class="mb-0">
                    <li>Each module should cover a specific topic or skill</li>
                    <li>Use clear, descriptive titles that explain the learning objective</li>
                    <li>Arrange modules in logical learning progression</li>
                    <li>Consider prerequisites and difficulty levels</li>
                    <li>Each module will contain multiple lessons</li>
                </ul>
            </div>

            <!-- Example Module Structure -->
            <div class="card card-warning">
                <div class="card-header">
                    <h3 class="card-title">
                        <i class="fas fa-lightbulb"></i>
                        Example Structure
                    </h3>
                </div>
                <div class="card-body">
                    <div class="example-module mb-3">
                        <div class="fw-bold text-primary">Module 1: Fundamentals</div>
                        <div class="small text-muted">Core concepts and basic principles</div>
                    </div>
                    <div class="example-module mb-3">
                        <div class="fw-bold text-primary">Module 2: Practical Application</div>
                        <div class="small text-muted">Hands-on exercises and real-world examples</div>
                    </div>
                    <div class="example-module">
                        <div class="fw-bold text-primary">Module 3: Advanced Techniques</div>
                        <div class="small text-muted">Complex topics and best practices</div>
                    </div>
                </div>
            </div>

            <!-- Module Templates -->
            <div class="card">
                <div class="card-header">
                    <h6 class="mb-0">
                        <i class="fas fa-template me-1"></i>
                        Quick Templates
                    </h6>
                </div>
                <div class="card-body">
                    <div class="template-buttons">
                        <button type="button" class="btn btn-outline-secondary btn-sm w-100 mb-2" data-template="beginner">
                            Beginner Course Template
                        </button>
                        <button type="button" class="btn btn-outline-secondary btn-sm w-100 mb-2" data-template="intermediate">
                            Intermediate Course Template
                        </button>
                        <button type="button" class="btn btn-outline-secondary btn-sm w-100" data-template="advanced">
                            Advanced Course Template
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>
</form>
@endsection

@section('navigation-buttons')
<button type="submit" form="wizard-form" class="btn btn-primary">
    <i class="fas fa-arrow-right me-1"></i> Next: Lessons Management
</button>
@endsection

@push('script')
<script>
document.addEventListener('DOMContentLoaded', function() {
    // Set form ID for navigation button
    const form = document.querySelector('form');
    form.id = 'wizard-form';
    
    const totalModules = {{ $totalModules }};
    
    // Update progress tracking
    function updateProgress() {
        let completedModules = 0;
        const titleInputs = document.querySelectorAll('.module-title-input');
        
        titleInputs.forEach(input => {
            if (input.value.trim()) {
                completedModules++;
            }
        });
        
        const progressPercentage = (completedModules / totalModules) * 100;
        const progressBar = document.getElementById('module-progress-bar');
        const progressText = document.getElementById('module-progress-text');
        
        progressBar.style.width = progressPercentage + '%';
        progressText.textContent = `${completedModules} / ${totalModules}`;
        
        // Update module status badges
        titleInputs.forEach((input, index) => {
            const moduleCard = input.closest('.module-card');
            const statusBadge = moduleCard.querySelector('.badge');
            
            if (input.value.trim()) {
                statusBadge.className = 'badge bg-success';
                statusBadge.textContent = 'Configured';
            } else {
                statusBadge.className = 'badge bg-secondary';
                statusBadge.textContent = 'Not Configured';
            }
        });
    }
    
    // Real-time preview updates
    function setupModulePreview(moduleIndex) {
        const titleInput = document.getElementById(`modules_${moduleIndex}_title`);
        const preview = document.getElementById(`preview_${moduleIndex}`);
        
        if (titleInput && preview) {
            titleInput.addEventListener('input', function() {
                preview.textContent = this.value || 'Module Title';
                updateProgress();
            });
        }
    }
    
    // Setup previews for all modules
    for (let i = 1; i <= totalModules; i++) {
        setupModulePreview(i);
    }
    
    // Auto-fill modules functionality
    document.getElementById('auto-fill-modules').addEventListener('click', function() {
        if (confirm('This will auto-generate module names. Continue?')) {
            const courseTitle = '{{ $wizardData["course_data"]["step1"]["title"] ?? "Course" }}';
            const templates = [
                'Introduction to ' + courseTitle,
                'Fundamentals and Basics',
                'Core Concepts',
                'Practical Applications',
                'Advanced Techniques',
                'Best Practices',
                'Real-world Projects',
                'Final Implementation'
            ];
            
            for (let i = 1; i <= totalModules; i++) {
                const titleInput = document.getElementById(`modules_${i}_title`);
                if (titleInput && !titleInput.value.trim()) {
                    const templateIndex = (i - 1) % templates.length;
                    titleInput.value = `Module ${i}: ${templates[templateIndex]}`;
                    titleInput.dispatchEvent(new Event('input'));
                }
            }
        }
    });
    
    // Clear all modules functionality
    document.getElementById('clear-all-modules').addEventListener('click', function() {
        if (confirm('This will clear all module data. Continue?')) {
            for (let i = 1; i <= totalModules; i++) {
                const titleInput = document.getElementById(`modules_${i}_title`);
                const descInput = document.getElementById(`modules_${i}_description`);
                
                if (titleInput) {
                    titleInput.value = '';
                    titleInput.dispatchEvent(new Event('input'));
                }
                if (descInput) {
                    descInput.value = '';
                }
            }
        }
    });
    
    // Template functionality
    const templateButtons = document.querySelectorAll('[data-template]');
    templateButtons.forEach(button => {
        button.addEventListener('click', function() {
            const template = this.dataset.template;
            if (confirm(`Apply ${template} template? This will overwrite existing module names.`)) {
                applyTemplate(template);
            }
        });
    });
    
    function applyTemplate(template) {
        let templates = [];
        
        switch(template) {
            case 'beginner':
                templates = [
                    'Getting Started',
                    'Basic Concepts',
                    'First Steps',
                    'Building Foundation',
                    'Practice Exercises',
                    'Common Patterns',
                    'Putting It Together',
                    'Next Steps'
                ];
                break;
            case 'intermediate':
                templates = [
                    'Core Fundamentals',
                    'Advanced Concepts',
                    'Practical Implementation',
                    'Problem Solving',
                    'Best Practices',
                    'Optimization Techniques',
                    'Real-world Scenarios',
                    'Mastery Projects'
                ];
                break;
            case 'advanced':
                templates = [
                    'Expert Foundations',
                    'Advanced Architecture',
                    'Performance Optimization',
                    'Complex Problem Solving',
                    'Industry Best Practices',
                    'Cutting-edge Techniques',
                    'Leadership Skills',
                    'Innovation & Research'
                ];
                break;
        }
        
        for (let i = 1; i <= Math.min(totalModules, templates.length); i++) {
            const titleInput = document.getElementById(`modules_${i}_title`);
            if (titleInput) {
                titleInput.value = `${templates[i-1]}`;
                titleInput.dispatchEvent(new Event('input'));
            }
        }
    }
    
    // Form validation
    form.addEventListener('submit', function(e) {
        let hasError = false;
        const titleInputs = document.querySelectorAll('.module-title-input');
        
        titleInputs.forEach(input => {
            if (!input.value.trim()) {
                input.classList.add('is-invalid');
                hasError = true;
            } else {
                input.classList.remove('is-invalid');
            }
        });
        
        if (hasError) {
            e.preventDefault();
            alert('Please fill in all module titles before proceeding.');
            document.querySelector('.is-invalid').scrollIntoView({ behavior: 'smooth' });
        }
    });
    
    // Initial progress update
    updateProgress();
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
    
    .card-header {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        color: white;
    }
    
    .card-success .card-header {
        background: linear-gradient(135deg, #28a745 0%, #20c997 100%);
    }
    
    .card-info .card-header {
        background: linear-gradient(135deg, #17a2b8 0%, #138496 100%);
    }
    
    .card-warning .card-header {
        background: linear-gradient(135deg, #ffc107 0%, #fd7e14 100%);
    }
    
    .module-card {
        transition: all 0.3s ease;
    }
    
    .module-card:hover {
        transform: translateY(-2px);
        box-shadow: 0 4px 12px rgba(0,0,0,0.1);
    }
    
    .module-preview {
        border-left: 4px solid #007bff;
    }
    
    .preview-title {
        font-size: 0.9rem;
        line-height: 1.3;
    }
    
    .example-module {
        border-left: 3px solid #28a745;
        padding-left: 0.75rem;
    }
    
    .template-buttons .btn {
        font-size: 0.875rem;
    }
    
    .progress {
        height: 10px;
    }
    
    .module-status .badge {
        font-size: 0.75rem;
    }
    
    .text-danger {
        color: #dc3545 !important;
    }
    
    @media (max-width: 768px) {
        .module-card .row {
            flex-direction: column;
        }
        
        .module-preview {
            margin-top: 1rem;
        }
        
        .template-buttons .btn {
            margin-bottom: 0.5rem;
        }
    }
</style>
@endpush