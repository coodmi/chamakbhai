@extends('backend.pages.course.wizard.layout')

@section('step-content')
<div class="row">
    <div class="col-12">
        <h3 class="section-title">
            <i class="fas fa-question-circle text-primary me-2"></i>
            Quiz Creation
        </h3>
        <p class="text-muted mb-4">
            Create quizzes to assess student knowledge and reinforce learning. This step is optional - you can skip it and add quizzes later through the course management system.
        </p>
    </div>
</div>

<div class="row">
    <div class="col-lg-8">
        <div class="card border-info">
            <div class="card-header bg-info text-white">
                <h5 class="mb-0">
                    <i class="fas fa-quiz me-2"></i>
                    Quiz Management System
                </h5>
            </div>
            <div class="card-body">
                <p class="mb-4">
                    Our quiz system supports multiple question types and advanced features for comprehensive student assessment.
                </p>
                
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <div class="quiz-feature">
                            <h6 class="text-primary">
                                <i class="fas fa-check-circle me-1"></i>
                                Multiple Choice
                            </h6>
                            <p class="small text-muted">Traditional multiple choice questions with single or multiple correct answers</p>
                        </div>
                    </div>
                    <div class="col-md-6 mb-3">
                        <div class="quiz-feature">
                            <h6 class="text-primary">
                                <i class="fas fa-toggle-on me-1"></i>
                                True/False
                            </h6>
                            <p class="small text-muted">Simple yes/no questions for quick comprehension checks</p>
                        </div>
                    </div>
                    <div class="col-md-6 mb-3">
                        <div class="quiz-feature">
                            <h6 class="text-primary">
                                <i class="fas fa-edit me-1"></i>
                                Short Answer
                            </h6>
                            <p class="small text-muted">Text-based responses for detailed explanations</p>
                        </div>
                    </div>
                    <div class="col-md-6 mb-3">
                        <div class="quiz-feature">
                            <h6 class="text-primary">
                                <i class="fas fa-clock me-1"></i>
                                Timed Quizzes
                            </h6>
                            <p class="small text-muted">Set time limits to create exam-like conditions</p>
                        </div>
                    </div>
                </div>
                
                <div class="alert alert-light border mt-4">
                    <h6 class="alert-heading">
                        <i class="fas fa-star text-warning me-1"></i>
                        Advanced Quiz Features:
                    </h6>
                    <ul class="mb-0">
                        <li>Randomized question order</li>
                        <li>Automatic grading and feedback</li>
                        <li>Multiple attempts with best score tracking</li>
                        <li>Detailed analytics and reporting</li>
                        <li>Question pools for varied quiz versions</li>
                        <li>Integration with course progress tracking</li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
    
    <div class="col-lg-4">
        <div class="card border-success">
            <div class="card-header bg-success text-white">
                <h6 class="mb-0">
                    <i class="fas fa-forward me-1"></i>
                    Skip Quiz Setup
                </h6>
            </div>
            <div class="card-body">
                <p class="small mb-3">Add quizzes later when your course content is complete.</p>
                
                <form method="POST" action="{{ route('admin.course.wizard.process', ['step' => 7]) }}" id="wizard-form">
                    @csrf
                    
                    <!-- Debug information -->
                    <input type="hidden" name="debug_info" value="step7_submission_{{ now()->timestamp }}">
                    <input type="hidden" name="user_id" value="{{ auth()->id() }}">
                    <input type="hidden" name="session_id" value="{{ session()->getId() }}">
                    
                    <!-- Form Action: {{ route('admin.course.wizard.process', ['step' => 7]) }} -->
                    <!-- Current User: {{ auth()->user()->name ?? 'Not authenticated' }} -->
                    <!-- Session ID: {{ session()->getId() }} -->
                    <input type="hidden" name="action" value="skip">
                    <button type="submit" class="btn btn-success w-100 mb-3">
                        <i class="fas fa-forward me-1"></i>
                        Skip Quizzes
                    </button>
                </form>
                
                <div class="alert alert-info">
                    <small>
                        <i class="fas fa-info-circle me-1"></i>
                        <strong>Recommended:</strong> Create course content first, then add quizzes to test specific concepts.
                    </small>
                </div>
            </div>
        </div>
        
        <div class="card mt-3">
            <div class="card-header">
                <h6 class="mb-0">
                    <i class="fas fa-chart-pie me-1"></i>
                    Quiz Best Practices
                </h6>
            </div>
            <div class="card-body">
                <div class="best-practice mb-3">
                    <div class="d-flex align-items-start">
                        <i class="fas fa-lightbulb text-warning me-2 mt-1"></i>
                        <div>
                            <div class="fw-bold small">Module Quizzes</div>
                            <div class="small text-muted">Test understanding after each module</div>
                        </div>
                    </div>
                </div>
                <div class="best-practice mb-3">
                    <div class="d-flex align-items-start">
                        <i class="fas fa-target text-primary me-2 mt-1"></i>
                        <div>
                            <div class="fw-bold small">Progressive Difficulty</div>
                            <div class="small text-muted">Start easy, increase complexity</div>
                        </div>
                    </div>
                </div>
                <div class="best-practice mb-3">
                    <div class="d-flex align-items-start">
                        <i class="fas fa-redo text-success me-2 mt-1"></i>
                        <div>
                            <div class="fw-bold small">Multiple Attempts</div>
                            <div class="small text-muted">Allow practice and improvement</div>
                        </div>
                    </div>
                </div>
                <div class="best-practice">
                    <div class="d-flex align-items-start">
                        <i class="fas fa-comment text-info me-2 mt-1"></i>
                        <div>
                            <div class="fw-bold small">Immediate Feedback</div>
                            <div class="small text-muted">Explain correct answers</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        
        <div class="card mt-3">
            <div class="card-header">
                <h6 class="mb-0">
                    <i class="fas fa-graduation-cap me-1"></i>
                    Course Progress
                </h6>
            </div>
            <div class="card-body text-center">
                <div class="progress mb-3">
                    <div class="progress-bar bg-success" role="progressbar" style="width: 85%"></div>
                </div>
                <p class="small text-muted mb-0">Almost there! One more step to complete your course setup.</p>
            </div>
        </div>
    </div>
</div>

<form method="POST" action="{{ route('admin.course.wizard.process', ['step' => 7]) }}" style="display: none;" id="wizard-form">
    @csrf
</form>
@endsection

@section('navigation-buttons')
<button type="submit" form="wizard-form" class="btn btn-primary" id="next-btn">
    <i class="fas fa-arrow-right me-1"></i> Next: Review & Finalize
</button>
@endsection

@push('style')
<style>
    .quiz-feature {
        padding: 1rem;
        border-left: 3px solid #17a2b8;
        background-color: #f8f9fa;
        border-radius: 0 0.375rem 0.375rem 0;
        margin-bottom: 1rem;
    }
    
    .best-practice {
        padding: 0.75rem 0;
        border-bottom: 1px solid #e9ecef;
    }
    
    .best-practice:last-child {
        border-bottom: none;
    }
    
    .progress {
        height: 8px;
    }
</style>
@endpush