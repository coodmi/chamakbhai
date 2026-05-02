@extends('backend.master')

@section('title', 'Edit Quiz: ' . $quiz->title)

@section('styles')
<link rel="stylesheet" href="{{ asset('css/quiz-system.css') }}">
@endsection

@section('content')
<div class="container-fluid overflow-auto pt-2">
    <div class="card">
        <div class="card-header d-flex justify-content-between align-items-center">
            <h4 class="mb-0">Edit Quiz</h4>
            <div>
                <a href="{{ route('admin.quiz.questions', $quiz->id) }}" class="btn btn-info">
                    <i class="fas fa-question-circle"></i> Manage Questions
                </a>
                <a href="{{ route('admin.quiz.show', $quiz->id) }}" class="btn btn-success">
                    <i class="fas fa-eye"></i> View Quiz
                </a>
                <a href="{{ route('admin.quiz.index') }}" class="btn btn-secondary">
                    <i class="fas fa-arrow-left"></i> Back to Quizzes
                </a>
            </div>
        </div>
        
        <div class="card-body">
            <form action="{{ route('admin.quiz.update', $quiz->id) }}" method="POST">
                @csrf
                @method('PUT')
                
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
                                           value="{{ old('title', $quiz->title) }}" required>
                                    @error('title')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="form-group">
                                    <label for="description">Description</label>
                                    <textarea name="description" id="description" rows="3" 
                                              class="form-control @error('description') is-invalid @enderror">{{ old('description', $quiz->description) }}</textarea>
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
                                                    <option value="{{ $course->id }}" 
                                                            {{ old('course_id', $quiz->course_id) == $course->id ? 'selected' : '' }}>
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
                                                @foreach($lessons as $lesson)
                                                    <option value="{{ $lesson->id }}"
                                                            {{ old('lesson_id', $quiz->lesson_id) == $lesson->id ? 'selected' : '' }}>
                                                        {{ $lesson->topics->first()?->topic_name ?? $lesson->title ?? \Illuminate\Support\Str::limit($lesson->short_description, 60) }}
                                                    </option>
                                                @endforeach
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
                                           value="{{ old('time_limit_minutes', $quiz->time_limit_minutes) }}" min="1" max="300">
                                    @error('time_limit_minutes')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                    <small class="form-text text-muted">Leave empty for no time limit</small>
                                </div>

                                <div class="form-group">
                                    <label for="max_attempts">Maximum Attempts</label>
                                    <input type="number" name="max_attempts" id="max_attempts" 
                                           class="form-control @error('max_attempts') is-invalid @enderror" 
                                           value="{{ old('max_attempts', $quiz->max_attempts) }}" min="1" max="10">
                                    @error('max_attempts')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                    <small class="form-text text-muted">Leave empty for unlimited attempts</small>
                                </div>

                                <div class="form-group">
                                    <label for="passing_score" class="required">Passing Score (%)</label>
                                    <input type="number" name="passing_score" id="passing_score" 
                                           class="form-control @error('passing_score') is-invalid @enderror" 
                                           value="{{ old('passing_score', $quiz->passing_score) }}" min="1" max="100" required>
                                    @error('passing_score')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="form-group">
                                    <div class="form-check">
                                        <input type="checkbox" name="randomize_questions" id="randomize_questions" 
                                               class="form-check-input @error('randomize_questions') is-invalid @enderror" 
                                               value="1" {{ old('randomize_questions', $quiz->randomize_questions) ? 'checked' : '' }}>
                                        <label class="form-check-label" for="randomize_questions">
                                            Randomize Questions
                                        </label>
                                        @error('randomize_questions')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                    <small class="form-text text-muted">Questions will appear in random order</small>
                                </div>

                                <div class="form-group">
                                    <div class="form-check">
                                        <input type="checkbox" name="show_results_immediately" id="show_results_immediately" 
                                               class="form-check-input @error('show_results_immediately') is-invalid @enderror" 
                                               value="1" {{ old('show_results_immediately', $quiz->show_results_immediately) ? 'checked' : '' }}>
                                        <label class="form-check-label" for="show_results_immediately">
                                            Show Results Immediately
                                        </label>
                                        @error('show_results_immediately')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                    <small class="form-text text-muted">Students see results right after submission</small>
                                </div>

                                <div class="form-group">
                                    <div class="form-check">
                                        <input type="checkbox" name="is_active" id="is_active" 
                                               class="form-check-input @error('is_active') is-invalid @enderror" 
                                               value="1" {{ old('is_active', $quiz->is_active) ? 'checked' : '' }}>
                                        <label class="form-check-label" for="is_active">
                                            Active
                                        </label>
                                        @error('is_active')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                    <small class="form-text text-muted">Only active quizzes are visible to students</small>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="row mt-3">
                    <div class="col-12">
                        <div class="text-right">
                            <button type="submit" class="btn btn-primary">
                                <i class="fas fa-save"></i> Update Quiz
                            </button>
                            <a href="{{ route('admin.quiz.show', $quiz->id) }}" class="btn btn-secondary">
                                Cancel
                            </a>
                        </div>
                    </div>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection

@push('script')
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
            fetch(`{{ route('admin.quiz.lessons-for-course') }}?course_id=${courseId}`)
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
});
</script>
@endpush
