@extends('backend.master')

@section('title', 'Quiz Management')

@section('styles')
<link rel="stylesheet" href="{{ asset('css/quiz-system.css') }}">
@endsection

@section('content')
<div class="container-fluid overflow-auto pt-2">
    <div class="card">
        <div class="card-header d-flex justify-content-between align-items-center">
            <h4 class="mb-0">Quiz Management</h4>
            <a href="{{ route('admin.quiz.create') }}" class="quiz-btn">
                <i class="fas fa-plus"></i> Create New Quiz
            </a>
        </div>
        
        <div class="card-body">
            <!-- Filters -->
            <div class="row mb-3">
                <div class="col-md-12">
                    <form method="GET" action="{{ route('admin.quiz.index') }}" class="form-inline">
                        <div class="form-group mr-3">
                            <label for="course_id" class="mr-2">Course:</label>
                            <select name="course_id" id="course_id" class="form-control">
                                <option value="">All Courses</option>
                                @foreach($courses as $course)
                                    <option value="{{ $course->id }}" {{ request('course_id') == $course->id ? 'selected' : '' }}>
                                        {{ $course->title }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                        
                        <div class="form-group mr-3">
                            <label for="status" class="mr-2">Status:</label>
                            <select name="status" id="status" class="form-control">
                                <option value="">All Status</option>
                                <option value="1" {{ request('status') === '1' ? 'selected' : '' }}>Active</option>
                                <option value="0" {{ request('status') === '0' ? 'selected' : '' }}>Inactive</option>
                            </select>
                        </div>
                        
                        <div class="form-group mr-3">
                            <label for="search" class="mr-2">Search:</label>
                            <input type="text" name="search" id="search" class="form-control" 
                                   placeholder="Quiz title..." value="{{ request('search') }}">
                        </div>
                        
                        <button type="submit" class="btn btn-secondary mr-2">
                            <i class="fas fa-search"></i> Filter
                        </button>
                        
                        <a href="{{ route('admin.quiz.index') }}" class="btn btn-outline-secondary">
                            <i class="fas fa-refresh"></i> Reset
                        </a>
                    </form>
                </div>
            </div>

            <!-- Quiz Table -->
            <div class="table-responsive">
                <table class="table table-bordered table-striped">
                    <thead class="thead-dark">
                        <tr>
                            <th width="5%">#</th>
                            <th width="25%">Title</th>
                            <th width="20%">Course</th>
                            <th width="15%">Lesson</th>
                            <th width="10%">Questions</th>
                            <th width="10%">Status</th>
                            <th width="15%">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($quizzes as $quiz)
                            <tr>
                                <td>{{ $loop->iteration + ($quizzes->currentPage() - 1) * $quizzes->perPage() }}</td>
                                <td>
                                    <strong>{{ $quiz->title }}</strong>
                                    @if($quiz->description)
                                        <br><small class="text-muted">{{ Str::limit($quiz->description, 50) }}</small>
                                    @endif
                                    <br>
                                    <small class="text-info">
                                        <i class="fas fa-clock"></i> 
                                        {{ $quiz->time_limit_minutes ? $quiz->time_limit_minutes . ' min' : 'No limit' }}
                                        | 
                                        <i class="fas fa-redo"></i> 
                                        {{ $quiz->max_attempts }} attempts
                                        |
                                        <i class="fas fa-percentage"></i> 
                                        {{ $quiz->passing_score }}% to pass
                                    </small>
                                </td>
                                <td>
                                    <span class="badge badge-info">{{ $quiz->course->title ?? 'N/A' }}</span>
                                </td>
                                <td>
                                    @if($quiz->lesson)
                                        <span class="badge badge-secondary">
                                            {{ $quiz->lesson->topics->first()?->topic_name ?? 'Module ' . $quiz->lesson->module_number . ' - Day ' . $quiz->lesson->day_number }}
                                        </span>
                                    @else
                                        <span class="text-muted">Course Level</span>
                                    @endif
                                </td>
                                <td>
                                    <span class="badge badge-primary">{{ $quiz->questions()->count() }}</span>
                                </td>
                                <td>
                                    @if($quiz->is_active)
                                        <span class="badge badge-success">Active</span>
                                    @else
                                        <span class="badge badge-danger">Inactive</span>
                                    @endif
                                </td>
                                <td>
                                    <div class="btn-group" role="group">
                                        <a href="{{ route('admin.quiz.show', $quiz->id) }}" 
                                           class="btn btn-sm btn-info" title="View Details">
                                            <i class="fas fa-eye"></i>
                                        </a>
                                        
                                        <a href="{{ route('admin.quiz.edit', $quiz->id) }}" 
                                           class="btn btn-sm btn-warning" title="Edit Quiz">
                                            <i class="fas fa-edit"></i>
                                        </a>
                                        
                                        <a href="{{ route('admin.quiz.questions', $quiz->id) }}" 
                                           class="btn btn-sm btn-primary" title="Manage Questions">
                                            <i class="fas fa-question-circle"></i>
                                        </a>
                                        
                                        <button type="button" class="btn btn-sm btn-{{ $quiz->is_active ? 'secondary' : 'success' }}" 
                                                onclick="toggleStatus({{ $quiz->id }})" 
                                                title="{{ $quiz->is_active ? 'Deactivate' : 'Activate' }}">
                                            <i class="fas fa-{{ $quiz->is_active ? 'pause' : 'play' }}"></i>
                                        </button>
                                        
                                        <button type="button" class="btn btn-sm btn-danger" 
                                                onclick="deleteQuiz({{ $quiz->id }})" title="Delete Quiz">
                                            <i class="fas fa-trash"></i>
                                        </button>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="text-center py-4">
                                    <i class="fas fa-clipboard-list fa-3x text-muted mb-3"></i>
                                    <p class="text-muted">No quizzes found. <a href="{{ route('admin.quiz.create') }}">Create your first quiz</a>.</p>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <!-- Pagination -->
            @if($quizzes->hasPages())
                <div class="d-flex justify-content-center">
                    {{ $quizzes->appends(request()->query())->links() }}
                </div>
            @endif
        </div>
    </div>
</div>

<!-- Delete Confirmation Modal -->
<div class="modal fade" id="deleteModal" tabindex="-1" role="dialog">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Confirm Delete</h5>
                <button type="button" class="close" data-dismiss="modal">
                    <span>&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <p>Are you sure you want to delete this quiz? This action cannot be undone and will also delete:</p>
                <ul>
                    <li>All questions and answers</li>
                    <li>All student attempts</li>
                    <li>All progress records</li>
                </ul>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancel</button>
                <form id="deleteForm" method="POST" style="display: inline;">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-danger">Delete Quiz</button>
                </form>
            </div>
        </div>
    </div>
</div>

<!-- Status Toggle Form -->
<form id="statusForm" method="POST" style="display: none;">
    @csrf
    @method('PATCH')
</form>
@endsection

@push('script')
<script>
function deleteQuiz(quizId) {
    const form = document.getElementById('deleteForm');
    form.action = `/admin/quiz/${quizId}`;
    $('#deleteModal').modal('show');
}

function toggleStatus(quizId) {
    const form = document.getElementById('statusForm');
    form.action = `/admin/quiz/${quizId}/toggle-status`;
    form.submit();
}

// Auto-submit form on filter change
document.getElementById('course_id').addEventListener('change', function() {
    this.form.submit();
});

document.getElementById('status').addEventListener('change', function() {
    this.form.submit();
});
</script>
@endpush
