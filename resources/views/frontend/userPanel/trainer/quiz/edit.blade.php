@extends('frontend.master')

@section('title', 'Edit Quiz: ' . $quiz->title)

@push('style')
@include('frontend.userPanel.trainer.includes.dashboard-style')
<style>
    .quiz-form-container {
        background: var(--bg-light);
        min-height: 100vh;
        padding: 20px 0;
    }

    .quiz-form-card {
        background: rgba(255, 255, 255, 0.95);
        backdrop-filter: blur(15px);
        border: 1px solid rgba(145, 68, 255, 0.1);
        border-radius: 16px;
        box-shadow: 0 4px 16px rgba(145, 68, 255, 0.08);
        overflow: hidden;
    }

    .quiz-form-header {
        background: linear-gradient(135deg, rgba(145, 68, 255, 0.1), rgba(145, 68, 255, 0.05));
        border-bottom: 1px solid rgba(145, 68, 255, 0.2);
        padding: 25px 30px;
    }

    .quiz-form-title {
        color: var(--primary-color);
        font-size: 24px;
        font-weight: 600;
        margin: 0;
        display: flex;
        align-items: center;
        gap: 12px;
    }

    .quiz-form-body {
        padding: 30px;
    }

    .form-section {
        margin-bottom: 30px;
    }

    .form-section-title {
        color: var(--text-primary);
        font-size: 18px;
        font-weight: 600;
        margin-bottom: 20px;
        padding-bottom: 10px;
        border-bottom: 2px solid rgba(145, 68, 255, 0.1);
        display: flex;
        align-items: center;
        gap: 10px;
    }

    .form-group {
        margin-bottom: 20px;
    }

    .form-label {
        font-weight: 600;
        color: var(--text-primary);
        margin-bottom: 8px;
        font-size: 14px;
        display: flex;
        align-items: center;
        gap: 5px;
    }

    .form-label.required::after {
        content: "*";
        color: var(--danger-color);
        font-weight: bold;
    }

    .form-control {
        border: 2px solid rgba(145, 68, 255, 0.1);
        border-radius: 8px;
        padding: 12px 15px;
        font-size: 14px;
        transition: all 0.3s ease;
        background: rgba(255, 255, 255, 0.8);
    }

    .form-control:focus {
        border-color: var(--primary-color);
        box-shadow: 0 0 0 3px rgba(145, 68, 255, 0.1);
        outline: none;
        background: white;
    }

    .form-control.is-invalid {
        border-color: var(--danger-color);
        box-shadow: 0 0 0 3px rgba(239, 68, 68, 0.1);
    }

    .invalid-feedback {
        color: var(--danger-color);
        font-size: 12px;
        margin-top: 5px;
        display: block;
    }

    .form-text {
        color: var(--text-secondary);
        font-size: 12px;
        margin-top: 5px;
    }

    .form-check {
        margin-bottom: 15px;
    }

    .form-check-input {
        margin-top: 0.25rem;
    }

    .form-check-input:checked {
        background-color: var(--primary-color);
        border-color: var(--primary-color);
    }

    .form-check-input:focus {
        box-shadow: 0 0 0 0.2rem rgba(145, 68, 255, 0.25);
    }

    .form-check-label {
        color: var(--text-primary);
        font-weight: 500;
        margin-left: 8px;
    }

    .input-group {
        position: relative;
    }

    .input-group-text {
        background: rgba(145, 68, 255, 0.1);
        border: 2px solid rgba(145, 68, 255, 0.1);
        color: var(--primary-color);
        font-weight: 500;
        border-radius: 8px 0 0 8px;
    }

    .input-group .form-control {
        border-left: none;
        border-radius: 0 8px 8px 0;
    }

    .quiz-btn {
        background: linear-gradient(135deg, var(--primary-color), var(--primary-dark));
        color: white;
        border: none;
        padding: 12px 24px;
        border-radius: 8px;
        font-weight: 600;
        text-decoration: none;
        display: inline-flex;
        align-items: center;
        gap: 8px;
        transition: all 0.3s ease;
        font-size: 14px;
        cursor: pointer;
    }

    .quiz-btn:hover {
        transform: translateY(-1px);
        box-shadow: 0 4px 12px rgba(145, 68, 255, 0.3);
        color: white;
        text-decoration: none;
    }

    .quiz-btn-secondary {
        background: linear-gradient(135deg, #6b7280, #4b5563);
    }

    .quiz-btn-secondary:hover {
        box-shadow: 0 4px 12px rgba(107, 114, 128, 0.3);
    }

    .quiz-btn-warning {
        background: linear-gradient(135deg, var(--warning-color), #d97706);
    }

    .quiz-btn-warning:hover {
        box-shadow: 0 4px 12px rgba(245, 158, 11, 0.3);
    }

    .form-actions {
        display: flex;
        gap: 15px;
        justify-content: flex-end;
        padding-top: 20px;
        border-top: 1px solid rgba(145, 68, 255, 0.1);
        margin-top: 30px;
    }

    .form-row {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
        gap: 20px;
    }

    .alert {
        border: none;
        border-radius: 12px;
        padding: 16px 20px;
        margin-bottom: 20px;
        border-left: 4px solid;
    }

    .alert-success {
        background: rgba(16, 185, 129, 0.1);
        color: var(--success-color);
        border-left-color: var(--success-color);
    }

    .alert-danger {
        background: rgba(239, 68, 68, 0.1);
        color: var(--danger-color);
        border-left-color: var(--danger-color);
    }

    .alert-warning {
        background: rgba(245, 158, 11, 0.1);
        color: var(--warning-color);
        border-left-color: var(--warning-color);
    }

    .breadcrumb-nav {
        background: rgba(255, 255, 255, 0.8);
        backdrop-filter: blur(10px);
        border: 1px solid rgba(145, 68, 255, 0.1);
        border-radius: 12px;
        padding: 15px 20px;
        margin-bottom: 20px;
    }

    .breadcrumb {
        margin: 0;
        background: none;
        padding: 0;
    }

    .breadcrumb-item {
        color: var(--text-secondary);
        font-size: 14px;
    }

    .breadcrumb-item.active {
        color: var(--primary-color);
        font-weight: 500;
    }

    .breadcrumb-item + .breadcrumb-item::before {
        content: ">";
        color: var(--text-muted);
    }

    .quiz-info-card {
        background: rgba(245, 158, 11, 0.1);
        border: 1px solid rgba(245, 158, 11, 0.2);
        border-radius: 12px;
        padding: 20px;
        margin-bottom: 25px;
    }

    .quiz-info-title {
        color: var(--warning-color);
        font-weight: 600;
        margin-bottom: 10px;
        display: flex;
        align-items: center;
        gap: 8px;
    }

    .quiz-info-text {
        color: var(--text-secondary);
        font-size: 14px;
        margin: 0;
    }

    /* Responsive Design */
    @media (max-width: 768px) {
        .quiz-form-body {
            padding: 20px;
        }

        .quiz-form-header {
            padding: 20px;
        }

        .form-row {
            grid-template-columns: 1fr;
        }

        .form-actions {
            flex-direction: column;
        }

        .quiz-btn {
            justify-content: center;
        }
    }
</style>
@endpush

@section('content')
<div class="trainer-dashboard">
  <div class="container-fluid custom-container">
    <div class="row">
      @include('frontend.userPanel.trainer.trainerNavbar')
      <div class="col-md-9 col-lg-10">
        <span class="openNav" onclick="openNav()"><i class="fas fa-bars"></i></span>
        <div class="main-content">
                    <!-- Breadcrumb -->
                    <nav class="breadcrumb-nav">
                        <ol class="breadcrumb">
                            <li class="breadcrumb-item">
                                <a href="{{ route('trainer.quiz.index') }}">Quiz Management</a>
                            </li>
                            <li class="breadcrumb-item">
                                <a href="{{ route('trainer.quiz.show', $quiz->id) }}">{{ $quiz->title }}</a>
                            </li>
                            <li class="breadcrumb-item active">Edit Quiz</li>
                        </ol>
                    </nav>

                    <!-- Success/Error Messages -->
                    @if(session('success'))
                        <div class="alert alert-success">
                            <i class="fas fa-check-circle mr-2"></i>{{ session('success') }}
                        </div>
                    @endif

                    @if(session('error'))
                        <div class="alert alert-danger">
                            <i class="fas fa-exclamation-circle mr-2"></i>{{ session('error') }}
                        </div>
                    @endif

                    <!-- Quiz Info Card -->
                    @if($quiz->attempts->count() > 0)
                        <div class="quiz-info-card">
                            <div class="quiz-info-title">
                                <i class="fas fa-exclamation-triangle"></i>
                                Important Notice
                            </div>
                            <p class="quiz-info-text">
                                This quiz has {{ $quiz->attempts->count() }} student attempt(s). 
                                Changing quiz settings may affect existing results and student progress.
                            </p>
                        </div>
                    @endif

                    <!-- Quiz Edit Form -->
                    <div class="quiz-form-card">
                        <div class="quiz-form-header">
                            <h1 class="quiz-form-title">
                                <i class="fas fa-edit"></i>
                                Edit Quiz: {{ $quiz->title }}
                            </h1>
                        </div>

                        <div class="quiz-form-body">
                            <form action="{{ route('trainer.quiz.update', $quiz->id) }}" method="POST" id="quizForm">
                                @csrf
                                @method('PUT')

                                <!-- Basic Information Section -->
                                <div class="form-section">
                                    <h3 class="form-section-title">
                                        <i class="fas fa-info-circle"></i>
                                        Basic Information
                                    </h3>

                                    <div class="form-group">
                                        <label for="title" class="form-label required">Quiz Title</label>
                                        <input type="text" name="title" id="title"
                                               class="form-control @error('title') is-invalid @enderror"
                                               value="{{ old('title', $quiz->title) }}"
                                               placeholder="Enter quiz title..."
                                               maxlength="255" required>
                                        @error('title')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                        <div class="form-text">Choose a clear, descriptive title for your quiz</div>
                                    </div>

                                    <div class="form-group">
                                        <label for="description" class="form-label">Description</label>
                                        <textarea name="description" id="description" rows="4"
                                                  class="form-control @error('description') is-invalid @enderror"
                                                  placeholder="Enter quiz description (optional)...">{{ old('description', $quiz->description) }}</textarea>
                                        @error('description')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                        <div class="form-text">Provide instructions or context for students</div>
                                    </div>
                                </div>

                                <!-- Course and Lesson Assignment Section -->
                                <div class="form-section">
                                    <h3 class="form-section-title">
                                        <i class="fas fa-book"></i>
                                        Course Assignment
                                    </h3>

                                    <div class="form-row">
                                        <div class="form-group">
                                            <label for="course_id" class="form-label required">Select Course</label>
                                            <select name="course_id" id="course_id"
                                                    class="form-control @error('course_id') is-invalid @enderror" required>
                                                <option value="">Choose a course...</option>
                                                @foreach($courses as $course)
                                                    <option value="{{ $course->id }}"
                                                            {{ old('course_id', $quiz->course_id) == $course->id ? 'selected' : '' }}>
                                                        {{ $course->title }}
                                                    </option>
                                                @endforeach
                                            </select>
                                            @error('course_id')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                            <div class="form-text">Select the course this quiz belongs to</div>
                                        </div>

                                        <div class="form-group">
                                            <label for="lesson_id" class="form-label">Assign to Lesson (Optional)</label>
                                            <select name="lesson_id" id="lesson_id"
                                                    class="form-control @error('lesson_id') is-invalid @enderror">
                                                <option value="">General Quiz (Not lesson-specific)</option>
                                                @foreach($lessons as $lesson)
                                                    <option value="{{ $lesson->id }}"
                                                            {{ old('lesson_id', $quiz->lesson_id) == $lesson->id ? 'selected' : '' }}>
                                                        Module {{ $lesson->module_number }} - {{ $lesson->title }}
                                                    </option>
                                                @endforeach
                                            </select>
                                            @error('lesson_id')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                            <div class="form-text">Optionally assign quiz to a specific lesson</div>
                                        </div>
                                    </div>
                                </div>

                                <!-- Quiz Settings Section -->
                                <div class="form-section">
                                    <h3 class="form-section-title">
                                        <i class="fas fa-cogs"></i>
                                        Quiz Settings
                                    </h3>

                                    <div class="form-row">
                                        <div class="form-group">
                                            <label for="passing_score" class="form-label required">Passing Score (%)</label>
                                            <div class="input-group">
                                                <input type="number" name="passing_score" id="passing_score"
                                                       class="form-control @error('passing_score') is-invalid @enderror"
                                                       value="{{ old('passing_score', $quiz->passing_score) }}"
                                                       min="1" max="100" required>
                                                <div class="input-group-append">
                                                    <span class="input-group-text">%</span>
                                                </div>
                                            </div>
                                            @error('passing_score')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                            <div class="form-text">Minimum score required to pass the quiz</div>
                                        </div>

                                        <div class="form-group">
                                            <label for="time_limit_minutes" class="form-label">Time Limit (Minutes)</label>
                                            <div class="input-group">
                                                <input type="number" name="time_limit_minutes" id="time_limit_minutes"
                                                       class="form-control @error('time_limit_minutes') is-invalid @enderror"
                                                       value="{{ old('time_limit_minutes', $quiz->time_limit_minutes) }}"
                                                       min="1" max="300" placeholder="No limit">
                                                <div class="input-group-append">
                                                    <span class="input-group-text">min</span>
                                                </div>
                                            </div>
                                            @error('time_limit_minutes')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                            <div class="form-text">Leave empty for no time limit</div>
                                        </div>
                                    </div>

                                    <div class="form-row">
                                        <div class="form-group">
                                            <label for="max_attempts" class="form-label">Maximum Attempts</label>
                                            <select name="max_attempts" id="max_attempts"
                                                    class="form-control @error('max_attempts') is-invalid @enderror">
                                                <option value="1" {{ old('max_attempts', $quiz->max_attempts) == 1 ? 'selected' : '' }}>1 Attempt</option>
                                                <option value="2" {{ old('max_attempts', $quiz->max_attempts) == 2 ? 'selected' : '' }}>2 Attempts</option>
                                                <option value="3" {{ old('max_attempts', $quiz->max_attempts) == 3 ? 'selected' : '' }}>3 Attempts</option>
                                                <option value="5" {{ old('max_attempts', $quiz->max_attempts) == 5 ? 'selected' : '' }}>5 Attempts</option>
                                                <option value="10" {{ old('max_attempts', $quiz->max_attempts) == 10 ? 'selected' : '' }}>10 Attempts</option>
                                            </select>
                                            @error('max_attempts')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                            <div class="form-text">Number of times students can attempt the quiz</div>
                                        </div>
                                    </div>
                                </div>

                                <!-- Quiz Options Section -->
                                <div class="form-section">
                                    <h3 class="form-section-title">
                                        <i class="fas fa-sliders-h"></i>
                                        Quiz Options
                                    </h3>

                                    <div class="form-check">
                                        <input type="checkbox" name="randomize_questions" id="randomize_questions"
                                               class="form-check-input" value="1"
                                               {{ old('randomize_questions', $quiz->randomize_questions) ? 'checked' : '' }}>
                                        <label for="randomize_questions" class="form-check-label">
                                            Randomize Question Order
                                        </label>
                                        <div class="form-text">Questions will appear in random order for each student</div>
                                    </div>

                                    <div class="form-check">
                                        <input type="checkbox" name="show_results_immediately" id="show_results_immediately"
                                               class="form-check-input" value="1"
                                               {{ old('show_results_immediately', $quiz->show_results_immediately) ? 'checked' : '' }}>
                                        <label for="show_results_immediately" class="form-check-label">
                                            Show Results Immediately
                                        </label>
                                        <div class="form-text">Students will see their results right after completing the quiz</div>
                                    </div>

                                    <div class="form-check">
                                        <input type="checkbox" name="is_active" id="is_active"
                                               class="form-check-input" value="1"
                                               {{ old('is_active', $quiz->is_active) ? 'checked' : '' }}>
                                        <label for="is_active" class="form-check-label">
                                            Activate Quiz
                                        </label>
                                        <div class="form-text">Students can only take active quizzes</div>
                                    </div>
                                </div>

                                <!-- Form Actions -->
                                <div class="form-actions">
                                    <a href="{{ route('trainer.quiz.show', $quiz->id) }}" class="quiz-btn quiz-btn-secondary">
                                        <i class="fas fa-times"></i> Cancel
                                    </a>
                                    <a href="{{ route('trainer.quiz.questions', $quiz->id) }}" class="quiz-btn quiz-btn-warning">
                                        <i class="fas fa-question-circle"></i> Manage Questions
                                    </a>
                                    <button type="submit" class="quiz-btn">
                                        <i class="fas fa-save"></i> Update Quiz
                                    </button>
                                </div>
                            </form>
                        </div>
                    </div>
        </div>
      </div>
    </div>
  </div>
</div>
@endsection

@push('script')
<script>
document.addEventListener('DOMContentLoaded', function() {
    const courseSelect = document.getElementById('course_id');
    const lessonSelect = document.getElementById('lesson_id');

    // Load lessons when course is selected
    courseSelect.addEventListener('change', function() {
        const courseId = this.value;
        const currentLessonId = '{{ old("lesson_id", $quiz->lesson_id) }}';

        // Clear lesson options
        lessonSelect.innerHTML = '<option value="">General Quiz (Not lesson-specific)</option>';

        if (courseId) {
            // Show loading state
            lessonSelect.innerHTML = '<option value="">Loading lessons...</option>';
            lessonSelect.disabled = true;

            // Fetch lessons for selected course
            fetch(`/trainer-quiz-management/get-lessons?course_id=${courseId}`)
                .then(response => response.json())
                .then(lessons => {
                    lessonSelect.innerHTML = '<option value="">General Quiz (Not lesson-specific)</option>';

                    lessons.forEach(lesson => {
                        const option = document.createElement('option');
                        option.value = lesson.id;
                        option.textContent = `Module ${lesson.module_number} - ${lesson.title}`;
                        if (lesson.id == currentLessonId) {
                            option.selected = true;
                        }
                        lessonSelect.appendChild(option);
                    });

                    lessonSelect.disabled = false;
                })
                .catch(error => {
                    console.error('Error fetching lessons:', error);
                    lessonSelect.innerHTML = '<option value="">Error loading lessons</option>';
                    lessonSelect.disabled = false;
                });
        }
    });

    // Form validation
    document.getElementById('quizForm').addEventListener('submit', function(e) {
        const title = document.getElementById('title').value.trim();
        const courseId = document.getElementById('course_id').value;
        const passingScore = document.getElementById('passing_score').value;

        if (!title) {
            e.preventDefault();
            alert('Please enter a quiz title.');
            document.getElementById('title').focus();
            return;
        }

        if (!courseId) {
            e.preventDefault();
            alert('Please select a course.');
            document.getElementById('course_id').focus();
            return;
        }

        if (!passingScore || passingScore < 1 || passingScore > 100) {
            e.preventDefault();
            alert('Please enter a valid passing score between 1 and 100.');
            document.getElementById('passing_score').focus();
            return;
        }
    });
});
</script>
@endpush
