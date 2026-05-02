@extends('backend.master')

@section('title', 'Quiz Details: ' . $quiz->title)

@section('styles')
<link rel="stylesheet" href="{{ asset('css/quiz-system.css') }}">
@endsection

@section('content')
<div class="container-fluid overflow-auto pt-2">
    <div class="card">
        <div class="card-header d-flex justify-content-between align-items-center">
            <h4 class="mb-0">Quiz Details</h4>
            <div>
                <a href="{{ route('admin.quiz.questions', $quiz->id) }}" class="btn btn-info">
                    <i class="fas fa-question-circle"></i> Manage Questions
                </a>
                <a href="{{ route('admin.quiz.edit', $quiz->id) }}" class="btn btn-primary">
                    <i class="fas fa-edit"></i> Edit Quiz
                </a>
                <a href="{{ route('admin.quiz.index') }}" class="btn btn-secondary">
                    <i class="fas fa-arrow-left"></i> Back to Quizzes
                </a>
            </div>
        </div>
        
        <div class="card-body">
            <div class="row">
                <!-- Quiz Information -->
                <div class="col-md-8">
                    <div class="card">
                        <div class="card-header">
                            <h5 class="mb-0">Quiz Information</h5>
                        </div>
                        <div class="card-body">
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label><strong>Title:</strong></label>
                                        <p class="form-control-plaintext">{{ $quiz->title }}</p>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label><strong>Status:</strong></label>
                                        <p class="form-control-plaintext">
                                            <span class="badge badge-{{ $quiz->is_active ? 'success' : 'danger' }}">
                                                {{ $quiz->is_active ? 'Active' : 'Inactive' }}
                                            </span>
                                        </p>
                                    </div>
                                </div>
                            </div>

                            @if($quiz->description)
                            <div class="form-group">
                                <label><strong>Description:</strong></label>
                                <p class="form-control-plaintext">{{ $quiz->description }}</p>
                            </div>
                            @endif

                            <div class="row">
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label><strong>Course:</strong></label>
                                        <p class="form-control-plaintext">
                                            @if($quiz->course)
                                                <a href="{{ route('admin.course.show', [$quiz->course->id, $quiz->course->slug]) }}">
                                                    {{ $quiz->course->title }}
                                                </a>
                                            @else
                                                <span class="text-muted">No course assigned</span>
                                            @endif
                                        </p>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label><strong>Lesson:</strong></label>
                                        <p class="form-control-plaintext">
                                            @if($quiz->lesson)
                                                {{ $quiz->lesson->topics->first()?->topic_name ?? $quiz->lesson->title ?? \Illuminate\Support\Str::limit($quiz->lesson->short_description, 60) }}
                                            @else
                                                <span class="text-muted">Course-wide quiz</span>
                                            @endif
                                        </p>
                                    </div>
                                </div>
                            </div>

                            <div class="row">
                                <div class="col-md-4">
                                    <div class="form-group">
                                        <label><strong>Time Limit:</strong></label>
                                        <p class="form-control-plaintext">
                                            @if($quiz->time_limit_minutes)
                                                {{ $quiz->time_limit_minutes }} minutes
                                            @else
                                                <span class="text-muted">No time limit</span>
                                            @endif
                                        </p>
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <div class="form-group">
                                        <label><strong>Max Attempts:</strong></label>
                                        <p class="form-control-plaintext">
                                            @if($quiz->max_attempts)
                                                {{ $quiz->max_attempts }}
                                            @else
                                                <span class="text-muted">Unlimited</span>
                                            @endif
                                        </p>
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <div class="form-group">
                                        <label><strong>Passing Score:</strong></label>
                                        <p class="form-control-plaintext">{{ $quiz->passing_score }}%</p>
                                    </div>
                                </div>
                            </div>

                            <div class="row">
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label><strong>Randomize Questions:</strong></label>
                                        <p class="form-control-plaintext">
                                            <span class="badge badge-{{ $quiz->randomize_questions ? 'success' : 'secondary' }}">
                                                {{ $quiz->randomize_questions ? 'Yes' : 'No' }}
                                            </span>
                                        </p>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label><strong>Show Results Immediately:</strong></label>
                                        <p class="form-control-plaintext">
                                            <span class="badge badge-{{ $quiz->show_results_immediately ? 'success' : 'secondary' }}">
                                                {{ $quiz->show_results_immediately ? 'Yes' : 'No' }}
                                            </span>
                                        </p>
                                    </div>
                                </div>
                            </div>

                            <div class="form-group">
                                <label><strong>Total Questions:</strong></label>
                                <p class="form-control-plaintext">{{ $quiz->questions->count() }} questions</p>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Statistics -->
                <div class="col-md-4">
                    <div class="card">
                        <div class="card-header">
                            <h5 class="mb-0">Quiz Statistics</h5>
                        </div>
                        <div class="card-body">
                            <div class="text-center mb-3">
                                <h3 class="text-primary">{{ $statistics['total_attempts'] }}</h3>
                                <p class="text-muted mb-0">Total Attempts</p>
                            </div>
                            
                            <div class="text-center mb-3">
                                <h3 class="text-success">{{ $statistics['passed_attempts'] }}</h3>
                                <p class="text-muted mb-0">Passed Attempts</p>
                            </div>
                            
                            <div class="text-center mb-3">
                                <h3 class="text-info">{{ $statistics['pass_rate'] }}%</h3>
                                <p class="text-muted mb-0">Pass Rate</p>
                            </div>
                            
                            <div class="text-center">
                                <h3 class="text-warning">{{ $statistics['average_score'] }}%</h3>
                                <p class="text-muted mb-0">Average Score</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
