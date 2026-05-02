@extends('backend.pages.course.wizard.layout')

@section('step-content')
<div class="row">
    <div class="col-12">
        <h3 class="section-title">
            <i class="fas fa-tasks text-primary me-2"></i>
            Assignments Creation
        </h3>
        <p class="text-muted mb-4">
            Create assignments to test student understanding and provide hands-on practice. This step is optional - you can skip it and add assignments later.
        </p>
    </div>
</div>

<div class="row">
    <div class="col-lg-8">
        <div class="card border-warning">
            <div class="card-header bg-warning text-dark">
                <h5 class="mb-0">
                    <i class="fas fa-exclamation-triangle me-2"></i>
                    Assignment Setup
                </h5>
            </div>
            <div class="card-body">
                <p class="mb-4">
                    Assignments are powerful tools for student engagement and assessment. 
                    They can include practical projects, coding challenges, or written submissions.
                </p>
                
                <div class="alert alert-light border">
                    <h6 class="alert-heading">
                        <i class="fas fa-clipboard-list text-primary me-1"></i>
                        Assignment Features Available:
                    </h6>
                    <ul class="mb-0">
                        <li>Create multiple assignment types (practical, theoretical, project-based)</li>
                        <li>Set deadlines and submission requirements</li>
                        <li>Provide assignment instructions and resources</li>
                        <li>Enable peer review and instructor feedback</li>
                        <li>Grade submissions and track student progress</li>
                    </ul>
                </div>
                
                <div class="row mt-4">
                    <div class="col-md-6">
                        <div class="feature-card text-center p-4 bg-light rounded">
                            <i class="fas fa-code fa-3x text-primary mb-3"></i>
                            <h6>Coding Assignments</h6>
                            <p class="small text-muted">Perfect for programming courses</p>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="feature-card text-center p-4 bg-light rounded">
                            <i class="fas fa-project-diagram fa-3x text-success mb-3"></i>
                            <h6>Project Assignments</h6>
                            <p class="small text-muted">Real-world application projects</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <div class="col-lg-4">
        <div class="card border-success">
            <div class="card-header bg-success text-white">
                <h6 class="mb-0">
                    <i class="fas fa-forward me-1"></i>
                    Skip This Step
                </h6>
            </div>
            <div class="card-body">
                <p class="small mb-3">You can always add assignments later through the course management interface.</p>
                
                <form method="POST" action="{{ route('admin.course.wizard.process', ['step' => 6]) }}" id="wizard-form">
                    @csrf
                    
                    <!-- Debug information -->
                    <input type="hidden" name="debug_info" value="step6_submission_{{ now()->timestamp }}">
                    <input type="hidden" name="user_id" value="{{ auth()->id() }}">
                    <input type="hidden" name="session_id" value="{{ session()->getId() }}">
                    
                    <!-- Form Action: {{ route('admin.course.wizard.process', ['step' => 6]) }} -->
                    <!-- Current User: {{ auth()->user()->name ?? 'Not authenticated' }} -->
                    <!-- Session ID: {{ session()->getId() }} -->
                    <input type="hidden" name="action" value="skip">
                    <button type="submit" class="btn btn-success w-100 mb-3">
                        <i class="fas fa-forward me-1"></i>
                        Skip Assignments
                    </button>
                </form>
                
                <div class="alert alert-info">
                    <small>
                        <i class="fas fa-info-circle me-1"></i>
                        <strong>Tip:</strong> Focus on core content first, then enhance with assignments later.
                    </small>
                </div>
            </div>
        </div>
        
        <div class="card mt-3">
            <div class="card-header">
                <h6 class="mb-0">
                    <i class="fas fa-lightbulb text-warning me-1"></i>
                    Assignment Ideas
                </h6>
            </div>
            <div class="card-body">
                <div class="assignment-idea mb-3">
                    <div class="fw-bold small text-primary">Practice Exercises</div>
                    <div class="small text-muted">Quick skill-building tasks</div>
                </div>
                <div class="assignment-idea mb-3">
                    <div class="fw-bold small text-primary">Portfolio Projects</div>
                    <div class="small text-muted">Showcase real-world applications</div>
                </div>
                <div class="assignment-idea mb-3">
                    <div class="fw-bold small text-primary">Case Studies</div>
                    <div class="small text-muted">Analyze real scenarios</div>
                </div>
                <div class="assignment-idea">
                    <div class="fw-bold small text-primary">Peer Reviews</div>
                    <div class="small text-muted">Learn from others' work</div>
                </div>
            </div>
        </div>
    </div>
</div>

<form method="POST" action="{{ route('admin.course.wizard.process', ['step' => 6]) }}" style="display: none;" id="wizard-form">
    @csrf
</form>
@endsection

@section('navigation-buttons')
<button type="submit" form="wizard-form" class="btn btn-primary" id="next-btn">
    <i class="fas fa-arrow-right me-1"></i> Next: Quizzes
</button>
@endsection

@push('style')
<style>
    .feature-card {
        transition: all 0.3s ease;
        border: 1px solid #e9ecef;
    }
    
    .feature-card:hover {
        transform: translateY(-2px);
        box-shadow: 0 4px 8px rgba(0,0,0,0.1);
    }
    
    .assignment-idea {
        padding: 0.5rem 0;
        border-bottom: 1px solid #e9ecef;
    }
    
    .assignment-idea:last-child {
        border-bottom: none;
    }
</style>
@endpush