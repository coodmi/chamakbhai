@extends('backend.pages.course.wizard.layout')

@section('step-content')
<div class="row">
    <div class="col-12">
        <h3 class="section-title">
            <i class="fas fa-check-circle text-success me-2"></i>
            Review & Finalize
        </h3>
        <p class="text-muted mb-4">
            Review all the information you've entered and finalize your course creation. You can always edit these details later.
        </p>
    </div>
</div>

<div class="row">
    <div class="col-lg-8">
        <!-- Course Summary -->
        <div class="course-summary">
            <!-- Basic Information -->
            <div class="card mb-4">
                <div class="card-header bg-primary text-white">
                    <h5 class="mb-0">
                        <i class="fas fa-info-circle me-2"></i>
                        Course Information
                    </h5>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-6">
                            <div class="summary-item mb-3">
                                <label class="text-muted small">Course Title:</label>
                                <div class="fw-bold">{{ $wizardData['course_data']['step1']['title'] ?? 'Not Set' }}</div>
                            </div>
                            <div class="summary-item mb-3">
                                <label class="text-muted small">Category:</label>
                                <div>
                                    @if(isset($wizardData['course_data']['step1']['category_id']))
                                        @php
                                            $category = \App\Models\Category::find($wizardData['course_data']['step1']['category_id']);
                                        @endphp
                                        {{ $category->name ?? 'Unknown Category' }}
                                    @else
                                        Not Selected
                                    @endif
                                </div>
                            </div>
                            <div class="summary-item mb-3">
                                <label class="text-muted small">Course Type:</label>
                                <div class="text-capitalize">
                                    <span class="badge bg-{{ ($wizardData['course_data']['step2']['type'] ?? '') == 'live' ? 'success' : 'primary' }}">
                                        {{ $wizardData['course_data']['step2']['type'] ?? 'Not Set' }}
                                    </span>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="summary-item mb-3">
                                <label class="text-muted small">Price:</label>
                                <div>
                                    @if(isset($wizardData['course_data']['step2']['discount_price']) && $wizardData['course_data']['step2']['discount_price'])
                                        <span class="text-decoration-line-through text-muted">${{ $wizardData['course_data']['step2']['price'] ?? '0' }}</span>
                                        <span class="fw-bold text-success ms-2">${{ $wizardData['course_data']['step2']['discount_price'] }}</span>
                                    @else
                                        <span class="fw-bold">${{ $wizardData['course_data']['step2']['price'] ?? '0' }}</span>
                                    @endif
                                </div>
                            </div>
                            <div class="summary-item mb-3">
                                <label class="text-muted small">Duration:</label>
                                <div>{{ $wizardData['course_data']['step2']['duration'] ?? 'Not Set' }}</div>
                            </div>
                            <div class="summary-item mb-3">
                                <label class="text-muted small">Structure:</label>
                                <div>
                                    {{ $wizardData['course_data']['step2']['total_module'] ?? '0' }} Modules, 
                                    {{ $wizardData['course_data']['step2']['total_class'] ?? '0' }} Lessons
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Course Description -->
            <div class="card mb-4">
                <div class="card-header">
                    <h6 class="mb-0">Course Description</h6>
                </div>
                <div class="card-body">
                    <div class="description-preview">
                        {!! nl2br(e($wizardData['course_data']['step1']['description'] ?? 'No description provided')) !!}
                    </div>
                </div>
            </div>

            <!-- Modules Summary -->
            @if(isset($wizardData['course_data']['step4']['modules']))
                <div class="card mb-4">
                    <div class="card-header">
                        <h6 class="mb-0">
                            <i class="fas fa-sitemap me-1"></i>
                            Course Modules ({{ count($wizardData['course_data']['step4']['modules']) }})
                        </h6>
                    </div>
                    <div class="card-body">
                        <div class="modules-list">
                            @foreach($wizardData['course_data']['step4']['modules'] as $index => $module)
                                <div class="module-summary-item d-flex align-items-start mb-3 p-3 bg-light rounded">
                                    <div class="module-number me-3">
                                        <span class="badge bg-primary">{{ $index + 1 }}</span>
                                    </div>
                                    <div class="module-content flex-grow-1">
                                        <h6 class="mb-1">{{ $module['module_title'] ?? 'Untitled Module' }}</h6>
                                        @if(!empty($module['module_description']))
                                            <p class="text-muted small mb-0">{{ $module['module_description'] }}</p>
                                        @endif
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </div>
                </div>
            @endif

            <!-- Trainers -->
            <div class="card mb-4">
                <div class="card-header">
                    <h6 class="mb-0">
                        <i class="fas fa-users me-1"></i>
                        Course Team
                    </h6>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-6">
                            <label class="text-muted small">Primary Trainers:</label>
                            <div class="trainers-list">
                                @if(isset($wizardData['course_data']['step1']['trainer_id']))
                                    @foreach($wizardData['course_data']['step1']['trainer_id'] as $trainerId)
                                        @php
                                            $trainer = \App\Models\Trainer::find($trainerId);
                                        @endphp
                                        @if($trainer)
                                            <div class="trainer-item d-flex align-items-center mb-2">
                                                <i class="fas fa-user-tie text-primary me-2"></i>
                                                <span>{{ $trainer->full_name }}</span>
                                            </div>
                                        @endif
                                    @endforeach
                                @else
                                    <div class="text-muted">No trainers assigned</div>
                                @endif
                            </div>
                        </div>
                        <div class="col-md-6">
                            <label class="text-muted small">Support Trainers:</label>
                            <div class="trainers-list">
                                @if(isset($wizardData['course_data']['step1']['support_trainer_id']) && !empty($wizardData['course_data']['step1']['support_trainer_id']))
                                    @foreach($wizardData['course_data']['step1']['support_trainer_id'] as $trainerId)
                                        @php
                                            $trainer = \App\Models\Trainer::find($trainerId);
                                        @endphp
                                        @if($trainer)
                                            <div class="trainer-item d-flex align-items-center mb-2">
                                                <i class="fas fa-user-friends text-success me-2"></i>
                                                <span>{{ $trainer->full_name }}</span>
                                            </div>
                                        @endif
                                    @endforeach
                                @else
                                    <div class="text-muted">No support trainers assigned</div>
                                @endif
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Right Column -->
    <div class="col-lg-4">
        <!-- Action Card -->
        <div class="card border-success mb-4">
            <div class="card-header bg-success text-white">
                <h6 class="mb-0">
                    <i class="fas fa-rocket me-1"></i>
                    Ready to Create?
                </h6>
            </div>
            <div class="card-body">
                <p class="mb-3">Your course is ready to be created! Click the button below to finalize the creation process.</p>
                
                <form method="POST" action="{{ route('admin.course.wizard.complete') }}" id="wizard-form">
                    @csrf
                    
                    <!-- Debug information -->
                    <input type="hidden" name="debug_info" value="step8_submission_{{ now()->timestamp }}">
                    <input type="hidden" name="user_id" value="{{ auth()->id() }}">
                    <input type="hidden" name="session_id" value="{{ session()->getId() }}">
                    
                    <!-- Form Action: {{ route('admin.course.wizard.complete') }} -->
                    <!-- Current User: {{ auth()->user()->name ?? 'Not authenticated' }} -->
                    <!-- Session ID: {{ session()->getId() }} -->
                    <button type="submit" class="btn btn-success w-100 mb-3">
                        <i class="fas fa-check-circle me-1"></i>
                        Create Course
                    </button>
                </form>
                
                <div class="alert alert-info">
                    <small>
                        <i class="fas fa-info-circle me-1"></i>
                        After creation, you can add lessons, assignments, and quizzes to your modules.
                    </small>
                </div>
            </div>
        </div>

        <!-- Next Steps -->
        <div class="card">
            <div class="card-header">
                <h6 class="mb-0">
                    <i class="fas fa-list-check me-1"></i>
                    What's Next?
                </h6>
            </div>
            <div class="card-body">
                <div class="next-step-item mb-3">
                    <div class="d-flex align-items-center">
                        <i class="fas fa-play-circle text-primary me-2"></i>
                        <span class="small">Add lessons to your modules</span>
                    </div>
                </div>
                <div class="next-step-item mb-3">
                    <div class="d-flex align-items-center">
                        <i class="fas fa-tasks text-warning me-2"></i>
                        <span class="small">Create assignments and quizzes</span>
                    </div>
                </div>
                <div class="next-step-item mb-3">
                    <div class="d-flex align-items-center">
                        <i class="fas fa-users text-info me-2"></i>
                        <span class="small">Invite students to enroll</span>
                    </div>
                </div>
                <div class="next-step-item">
                    <div class="d-flex align-items-center">
                        <i class="fas fa-chart-line text-success me-2"></i>
                        <span class="small">Monitor student progress</span>
                    </div>
                </div>
            </div>
        </div>

        <!-- Modification Notice -->
        <div class="alert alert-warning mt-3">
            <small>
                <i class="fas fa-edit me-1"></i>
                <strong>Note:</strong> You can modify all course details after creation through the course management interface.
            </small>
        </div>
    </div>
</div>
@endsection

@section('navigation-buttons')
<button type="submit" form="wizard-form" class="btn btn-success" id="complete-btn">
    <i class="fas fa-check-circle me-1"></i> Create Course
</button>
@endsection

@push('script')
<script>
document.addEventListener('DOMContentLoaded', function() {
    // Confirmation before completing
    document.getElementById('complete-form').addEventListener('submit', function(e) {
        if (!confirm('Are you sure you want to create this course? You can modify it later if needed.')) {
            e.preventDefault();
        }
    });
    
    // Smooth scroll for long content
    const cards = document.querySelectorAll('.card');
    cards.forEach(card => {
        card.addEventListener('click', function() {
            this.scrollIntoView({ behavior: 'smooth', block: 'nearest' });
        });
    });
});
</script>
@endpush

@push('style')
<style>
    .summary-item label {
        font-weight: 600;
        text-transform: uppercase;
        letter-spacing: 0.5px;
    }
    
    .description-preview {
        font-size: 0.95rem;
        line-height: 1.6;
        color: #495057;
    }
    
    .module-summary-item {
        border-left: 4px solid #667eea;
        transition: all 0.3s ease;
    }
    
    .module-summary-item:hover {
        background-color: #f8f9fa !important;
        transform: translateX(5px);
    }
    
    .trainer-item {
        font-size: 0.9rem;
    }
    
    .next-step-item {
        padding: 0.5rem 0;
        border-bottom: 1px solid #e9ecef;
    }
    
    .next-step-item:last-child {
        border-bottom: none;
    }
    
    .modules-list {
        max-height: 400px;
        overflow-y: auto;
    }
    
    .course-summary .card {
        transition: all 0.3s ease;
    }
    
    .course-summary .card:hover {
        box-shadow: 0 4px 12px rgba(0,0,0,0.1);
    }
    
    @media (max-width: 768px) {
        .module-summary-item {
            flex-direction: column;
            text-align: center;
        }
        
        .module-number {
            margin-bottom: 0.5rem;
        }
        
        .d-flex.gap-2 {
            flex-direction: column;
        }
        
        .d-flex.gap-2 .btn {
            margin-bottom: 0.5rem;
        }
    }
</style>
@endpush