@extends('backend.master')

@section('title', 'Create New Quiz')

@section('styles')
<link rel="stylesheet" href="{{ asset('css/quiz-system.css') }}">
@endsection

@section('content')
<div class="container-fluid overflow-auto pt-2">
    <div class="card">
        <div class="card-header d-flex justify-content-between align-items-center">
            <h4 class="mb-0">Create New Quiz</h4>
            <a href="{{ route('admin.quiz.index') }}" class="quiz-btn quiz-btn-secondary">
                <i class="fas fa-arrow-left"></i> Back to Quizzes
            </a>
        </div>
        
        <div class="card-body">
            <form action="{{ route('admin.quiz.store') }}" method="POST">
                @csrf
                
                <div class="row">
                    <!-- Basic Information -->
                    <div class="col-md-8">
                        <div class="card">
                            <div class="card-header">
                                <h5 class="mb-0">Basic Information</h5>
                            </div>
                            <div class="card-body">
                                <div class="form-group">
                                    <label for="title" class="required">Quiz Title</label>
                                    <input type="text" name="title" id="title" 
                                           class="form-control @error('title') is-invalid @enderror" 
                                           value="{{ old('title') }}" required>
                                    @error('title')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="form-group">
                                    <label for="description">Description</label>
                                    <textarea name="description" id="description" rows="3" 
                                              class="form-control @error('description') is-invalid @enderror">{{ old('description') }}</textarea>
                                    @error('description')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                    <small class="form-text text-muted">Optional description for the quiz</small>
                                </div>

                                <div class="row">
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label for="course_id" class="required">Course</label>
                                            <select name="course_id" id="course_id" 
                                                    class="form-control @error('course_id') is-invalid @enderror" required>
                                                <option value="">Select Course</option>
                                                @foreach($courses as $course)
                                                    <option value="{{ $course->id }}" {{ old('course_id') == $course->id ? 'selected' : '' }}>
                                                        {{ $course->title }}
                                                    </option>
                                                @endforeach
                                            </select>
                                            @error('course_id')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                        </div>
                                    </div>
                                    
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label for="lesson_id">Assign to Lesson (Optional)</label>
                                            <select name="lesson_id" id="lesson_id" 
                                                    class="form-control @error('lesson_id') is-invalid @enderror">
                                                <option value="">Course Level Quiz</option>
                                            </select>
                                            @error('lesson_id')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                            <small class="form-text text-muted">Leave empty for course-level quiz</small>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Quiz Settings -->
                    <div class="col-md-4">
                        <div class="card">
                            <div class="card-header">
                                <h5 class="mb-0">Quiz Settings</h5>
                            </div>
                            <div class="card-body">
                                <div class="form-group">
                                    <label for="time_limit_minutes">Time Limit (Minutes)</label>
                                    <input type="number" name="time_limit_minutes" id="time_limit_minutes" 
                                           class="form-control @error('time_limit_minutes') is-invalid @enderror" 
                                           value="{{ old('time_limit_minutes') }}" min="1" max="300">
                                    @error('time_limit_minutes')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                    <small class="form-text text-muted">Leave empty for no time limit</small>
                                </div>

                                <div class="form-group">
                                    <label for="max_attempts" class="required">Maximum Attempts</label>
                                    <input type="number" name="max_attempts" id="max_attempts" 
                                           class="form-control @error('max_attempts') is-invalid @enderror" 
                                           value="{{ old('max_attempts', 3) }}" min="1" max="10" required>
                                    @error('max_attempts')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="form-group">
                                    <label for="passing_score" class="required">Passing Score (%)</label>
                                    <input type="number" name="passing_score" id="passing_score" 
                                           class="form-control @error('passing_score') is-invalid @enderror" 
                                           value="{{ old('passing_score', 70) }}" min="1" max="100" required>
                                    @error('passing_score')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="form-group">
                                    <label for="sort_order">Sort Order</label>
                                    <input type="number" name="sort_order" id="sort_order" 
                                           class="form-control @error('sort_order') is-invalid @enderror" 
                                           value="{{ old('sort_order', 0) }}" min="0">
                                    @error('sort_order')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <hr>

                                <div class="form-group">
                                    <div class="custom-control custom-checkbox">
                                        <input type="hidden" name="randomize_questions" value="0">
                                        <input type="checkbox" name="randomize_questions" id="randomize_questions"
                                               class="custom-control-input" value="1" {{ old('randomize_questions') ? 'checked' : '' }}>
                                        <label class="custom-control-label" for="randomize_questions">
                                            Randomize Questions
                                        </label>
                                    </div>
                                    <small class="form-text text-muted">Shuffle questions for each attempt</small>
                                </div>

                                <div class="form-group">
                                    <div class="custom-control custom-checkbox">
                                        <input type="hidden" name="show_results_immediately" value="0">
                                        <input type="checkbox" name="show_results_immediately" id="show_results_immediately"
                                               class="custom-control-input" value="1" {{ old('show_results_immediately', true) ? 'checked' : '' }}>
                                        <label class="custom-control-label" for="show_results_immediately">
                                            Show Results Immediately
                                        </label>
                                    </div>
                                    <small class="form-text text-muted">Show results after quiz completion</small>
                                </div>

                                <div class="form-group">
                                    <div class="custom-control custom-checkbox">
                                        <input type="hidden" name="is_active" value="0">
                                        <input type="checkbox" name="is_active" id="is_active"
                                               class="custom-control-input" value="1" {{ old('is_active', true) ? 'checked' : '' }}>
                                        <label class="custom-control-label" for="is_active">
                                            Active
                                        </label>
                                    </div>
                                    <small class="form-text text-muted">Make quiz available to students</small>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="row mt-3">
                    <div class="col-12">
                        <div class="card">
                            <div class="card-body">
                                <div class="d-flex justify-content-between">
                                    <div>
                                        <button type="submit" class="quiz-btn">
                                            <i class="fas fa-save"></i> Create Quiz
                                        </button>
                                        <a href="{{ route('admin.quiz.index') }}" class="quiz-btn quiz-btn-secondary ml-2">
                                            <i class="fas fa-times"></i> Cancel
                                        </a>
                                    </div>
                                    <div>
                                        <small class="text-muted">
                                            <i class="fas fa-info-circle"></i> 
                                            You can add questions after creating the quiz
                                        </small>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    const courseSelect = document.getElementById('course_id');
    const lessonSelect = document.getElementById('lesson_id');

    courseSelect.addEventListener('change', function() {
        const courseId = this.value;
        
        // Clear lesson options
        lessonSelect.innerHTML = '<option value="">Course Level Quiz</option>';
        
        if (courseId) {
            // Fetch lessons for the selected course
            fetch(`/admin/quiz/lessons-for-course?course_id=${courseId}`)
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        data.lessons.forEach(lesson => {
                            const option = document.createElement('option');
                            option.value = lesson.id;
                            option.textContent = lesson.title;
                            lessonSelect.appendChild(option);
                        });
                    }
                })
                .catch(error => {
                    console.error('Error fetching lessons:', error);
                });
        }
    });

    // Trigger change event if course is already selected (for old input)
    if (courseSelect.value) {
        courseSelect.dispatchEvent(new Event('change'));
    }
});
</script>

<style>
.required::after {
    content: " *";
    color: #ef4444;
}

.card {
    border: 1px solid rgba(145, 68, 255, 0.1);
    border-radius: 12px;
    background: rgba(255, 255, 255, 0.95);
    backdrop-filter: blur(5px);
    -webkit-backdrop-filter: blur(5px);
    box-shadow: 0 4px 16px rgba(0, 0, 0, 0.1);
    transition: all 0.3s ease;
}

.card:hover {
    transform: translateY(-2px);
    box-shadow: 0 6px 20px rgba(0, 0, 0, 0.15);
}

.card-header {
    background: linear-gradient(135deg, rgba(145, 68, 255, 0.1), rgba(145, 68, 255, 0.05));
    border-bottom: 1px solid rgba(145, 68, 255, 0.2);
    border-radius: 12px 12px 0 0;
}

.card-header h4, .card-header h5 {
    color: #9144ff;
    font-weight: 600;
}

.form-control:focus {
    border-color: #9144ff;
    box-shadow: 0 0 0 0.2rem rgba(145, 68, 255, 0.25);
}

.custom-control-input:checked ~ .custom-control-label::before {
    background-color: #9144ff;
    border-color: #9144ff;
}

.custom-control-input:focus ~ .custom-control-label::before {
    box-shadow: 0 0 0 0.2rem rgba(145, 68, 255, 0.25);
}
</style>
@endsection

@push('script')
<script>
// Quiz creation form debugging and enhancement
document.addEventListener('DOMContentLoaded', function() {
    console.log('🚀 Quiz creation form initialized');

    const form = document.getElementById('quizForm');
    if (form) {
        form.addEventListener('submit', function(e) {
            console.log('📤 Quiz creation form submitted');

            // Log form data for debugging
            const formData = new FormData(form);
            console.log('Form data:');
            for (let [key, value] of formData.entries()) {
                console.log(`${key}: ${value}`);
            }

            console.log('✅ Quiz creation form validation passed');
        });
    } else {
        console.error('❌ Quiz creation form not found');
    }
});
</script>
@endpush
