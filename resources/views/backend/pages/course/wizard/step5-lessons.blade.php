@extends('backend.pages.course.wizard.layout')

@section('step-content')
<div class="row">
    <div class="col-12">
        <h3 class="section-title">
            <i class="fas fa-play-circle text-primary me-2"></i>
            Lessons Management
        </h3>
        <p class="text-muted mb-4">
            Add lessons to your course modules. This step is optional in the wizard - you can skip it and add lessons later through the course management interface.
        </p>
    </div>
</div>

<div class="row">
    <div class="col-lg-8">
        <div class="card border-info">
            <div class="card-header bg-info text-white">
                <h5 class="mb-0">
                    <i class="fas fa-info-circle me-2"></i>
                    Lessons Setup
                </h5>
            </div>
            <div class="card-body">
                <p class="mb-4">
                    The lessons management feature allows you to create detailed lesson plans for each module. 
                    Since this requires more detailed planning, we recommend completing the basic course setup first.
                </p>
                
                <div class="alert alert-light border">
                    <h6 class="alert-heading">
                        <i class="fas fa-lightbulb text-warning me-1"></i>
                        What you can do after course creation:
                    </h6>
                    <ul class="mb-0">
                        <li>Add individual lessons to each module</li>
                        <li>Upload video content for each lesson</li>
                        <li>Set lesson prerequisites and access controls</li>
                        <li>Create lesson topics and learning objectives</li>
                        <li>Schedule lessons for live courses</li>
                    </ul>
                </div>
                
                <div class="text-center py-4">
                    <i class="fas fa-construction fa-4x text-muted mb-3"></i>
                    <h5 class="text-muted">Enhanced Lesson Management Coming Soon</h5>
                    <p class="text-muted">Advanced lesson creation tools will be available in the next update.</p>
                </div>
            </div>
        </div>
    </div>
    
    <div class="col-lg-4">
        <div class="card">
            <div class="card-header">
                <h6 class="mb-0">
                    <i class="fas fa-question-circle me-1"></i>
                    Quick Options
                </h6>
            </div>
            <div class="card-body">
                <p class="small text-muted mb-3">Choose how you'd like to proceed:</p>
                
                <div class="d-grid gap-2">
                    <form method="POST" action="{{ route('admin.course.wizard.process', ['step' => 5]) }}" id="wizard-form">
                        @csrf
                        
                        <!-- Debug information -->
                        <input type="hidden" name="debug_info" value="step5_submission_{{ now()->timestamp }}">
                        <input type="hidden" name="user_id" value="{{ auth()->id() }}">
                        <input type="hidden" name="session_id" value="{{ session()->getId() }}">
                        
                        <!-- Form Action: {{ route('admin.course.wizard.process', ['step' => 5]) }} -->
                        <!-- Current User: {{ auth()->user()->name ?? 'Not authenticated' }} -->
                        <!-- Session ID: {{ session()->getId() }} -->
                        <input type="hidden" name="action" value="skip">
                        <button type="submit" class="btn btn-outline-primary w-100">
                            <i class="fas fa-forward me-1"></i>
                            Skip & Add Lessons Later
                        </button>
                    </form>
                </div>
                
                <div class="alert alert-info mt-3">
                    <small>
                        <i class="fas fa-info-circle me-1"></i>
                        <strong>Recommended:</strong> Skip this step and use the dedicated lesson management interface after course creation.
                    </small>
                </div>
            </div>
        </div>
        
        <div class="card mt-3">
            <div class="card-header">
                <h6 class="mb-0">
                    <i class="fas fa-chart-bar me-1"></i>
                    Module Summary
                </h6>
            </div>
            <div class="card-body">
                @if(isset($wizardData['course_data']['step4']['modules']))
                    <p class="small text-muted mb-2">Your course modules:</p>
                    @foreach($wizardData['course_data']['step4']['modules'] as $index => $module)
                        <div class="module-item mb-2 p-2 bg-light rounded">
                            <div class="fw-bold small">{{ $index + 1 }}. {{ $module['module_title'] ?? 'Untitled' }}</div>
                        </div>
                    @endforeach
                @else
                    <p class="text-muted small">No modules configured yet.</p>
                @endif
            </div>
        </div>
    </div>
</div>


@endsection

@section('navigation-buttons')
<button type="submit" form="wizard-form" class="btn btn-primary">
    <i class="fas fa-arrow-right me-1"></i> Continue to Assignments
</button>
@endsection