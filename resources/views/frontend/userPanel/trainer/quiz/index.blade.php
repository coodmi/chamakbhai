@extends('frontend.master')

@section('title', 'Quiz Management')

@push('style')
@include('frontend.userPanel.trainer.includes.dashboard-style')
<style>
    .quiz-management-container {
        background: var(--bg-light);
        min-height: 100vh;
        padding: 20px 0;
    }

    .quiz-stats-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
        gap: 20px;
        margin-bottom: 30px;
    }

    .quiz-stat-card {
        background: rgba(255, 255, 255, 0.95);
        backdrop-filter: blur(15px);
        border: 1px solid rgba(145, 68, 255, 0.1);
        border-radius: 16px;
        padding: 25px;
        box-shadow: 0 4px 16px rgba(145, 68, 255, 0.08);
        transition: all 0.3s ease;
        position: relative;
        overflow: hidden;
    }

    .quiz-stat-card:hover {
        transform: translateY(-2px);
        box-shadow: 0 8px 24px rgba(145, 68, 255, 0.12);
    }

    .quiz-stat-card::before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        height: 4px;
        background: linear-gradient(90deg, var(--primary-color), var(--primary-dark));
    }

    .quiz-stat-icon {
        width: 50px;
        height: 50px;
        border-radius: 12px;
        display: flex;
        align-items: center;
        justify-content: center;
        margin-bottom: 15px;
        font-size: 24px;
        color: white;
    }

    .quiz-stat-icon.total { background: linear-gradient(135deg, var(--primary-color), var(--primary-dark)); }
    .quiz-stat-icon.active { background: linear-gradient(135deg, var(--success-color), #059669); }
    .quiz-stat-icon.attempts { background: linear-gradient(135deg, var(--warning-color), #d97706); }
    .quiz-stat-icon.score { background: linear-gradient(135deg, #3b82f6, #1d4ed8); }

    .quiz-stat-number {
        font-size: 28px;
        font-weight: 700;
        color: var(--text-primary);
        margin-bottom: 5px;
    }

    .quiz-stat-label {
        font-size: 14px;
        color: var(--text-secondary);
        font-weight: 500;
    }

    .quiz-filters-card {
        background: rgba(255, 255, 255, 0.95);
        backdrop-filter: blur(15px);
        border: 1px solid rgba(145, 68, 255, 0.1);
        border-radius: 16px;
        padding: 25px;
        box-shadow: 0 4px 16px rgba(145, 68, 255, 0.08);
        margin-bottom: 25px;
    }

    .quiz-table-card {
        background: rgba(255, 255, 255, 0.95);
        backdrop-filter: blur(15px);
        border: 1px solid rgba(145, 68, 255, 0.1);
        border-radius: 16px;
        box-shadow: 0 4px 16px rgba(145, 68, 255, 0.08);
        overflow: hidden;
    }

    .quiz-table-header {
        background: linear-gradient(135deg, rgba(145, 68, 255, 0.1), rgba(145, 68, 255, 0.05));
        border-bottom: 1px solid rgba(145, 68, 255, 0.2);
        padding: 20px 25px;
        display: flex;
        justify-content: between;
        align-items: center;
        flex-wrap: wrap;
        gap: 15px;
    }

    .quiz-table-title {
        color: var(--primary-color);
        font-size: 20px;
        font-weight: 600;
        margin: 0;
    }

    .quiz-btn {
        background: linear-gradient(135deg, var(--primary-color), var(--primary-dark));
        color: white;
        border: none;
        padding: 10px 20px;
        border-radius: 8px;
        font-weight: 500;
        text-decoration: none;
        display: inline-flex;
        align-items: center;
        gap: 8px;
        transition: all 0.3s ease;
        font-size: 14px;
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

    .quiz-btn-danger {
        background: linear-gradient(135deg, var(--danger-color), #dc2626);
    }

    .quiz-btn-success {
        background: linear-gradient(135deg, var(--success-color), #059669);
    }

    .quiz-table {
        width: 100%;
        border-collapse: collapse;
        margin: 0;
    }

    .quiz-table th {
        background: var(--primary-light);
        color: var(--primary-color);
        font-weight: 600;
        padding: 15px;
        text-align: left;
        border: none;
        font-size: 14px;
    }

    .quiz-table td {
        padding: 15px;
        border-bottom: 1px solid #f1f5f9;
        vertical-align: middle;
        font-size: 14px;
    }

    .quiz-table tbody tr:hover {
        background: rgba(145, 68, 255, 0.02);
    }

    .quiz-title {
        font-weight: 600;
        color: var(--text-primary);
        margin-bottom: 4px;
    }

    .quiz-course {
        font-size: 12px;
        color: var(--text-secondary);
    }

    .quiz-status-badge {
        padding: 4px 12px;
        border-radius: 20px;
        font-size: 12px;
        font-weight: 500;
        border: none;
    }

    .quiz-status-badge.active {
        background: rgba(16, 185, 129, 0.1);
        color: var(--success-color);
    }

    .quiz-status-badge.inactive {
        background: rgba(107, 114, 128, 0.1);
        color: #6b7280;
    }

    .quiz-actions {
        display: flex;
        gap: 5px;
        align-items: center;
    }

    .quiz-action-btn {
        width: 32px;
        height: 32px;
        border-radius: 6px;
        border: none;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 12px;
        transition: all 0.2s ease;
        text-decoration: none;
    }

    .quiz-action-btn:hover {
        transform: translateY(-1px);
        text-decoration: none;
    }

    .quiz-action-btn.view { background: rgba(59, 130, 246, 0.1); color: #3b82f6; }
    .quiz-action-btn.edit { background: rgba(245, 158, 11, 0.1); color: #f59e0b; }
    .quiz-action-btn.questions { background: rgba(145, 68, 255, 0.1); color: var(--primary-color); }
    .quiz-action-btn.results { background: rgba(16, 185, 129, 0.1); color: var(--success-color); }
    .quiz-action-btn.delete { background: rgba(239, 68, 68, 0.1); color: var(--danger-color); }

    .quiz-action-btn:hover.view { background: rgba(59, 130, 246, 0.2); color: #2563eb; }
    .quiz-action-btn:hover.edit { background: rgba(245, 158, 11, 0.2); color: #d97706; }
    .quiz-action-btn:hover.questions { background: rgba(145, 68, 255, 0.2); color: var(--primary-dark); }
    .quiz-action-btn:hover.results { background: rgba(16, 185, 129, 0.2); color: #059669; }
    .quiz-action-btn:hover.delete { background: rgba(239, 68, 68, 0.2); color: #dc2626; }

    .no-quizzes {
        text-align: center;
        padding: 60px 20px;
        color: var(--text-secondary);
    }

    .no-quizzes i {
        font-size: 64px;
        color: rgba(145, 68, 255, 0.3);
        margin-bottom: 20px;
    }

    .no-quizzes h4 {
        color: var(--text-primary);
        margin-bottom: 10px;
    }

    .filter-form {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
        gap: 15px;
        align-items: end;
    }

    .form-group {
        margin-bottom: 0;
    }

    .form-control {
        border: 1px solid rgba(145, 68, 255, 0.2);
        border-radius: 8px;
        padding: 10px 12px;
        font-size: 14px;
        transition: all 0.3s ease;
    }

    .form-control:focus {
        border-color: var(--primary-color);
        box-shadow: 0 0 0 3px rgba(145, 68, 255, 0.1);
        outline: none;
    }

    .form-label {
        font-weight: 500;
        color: var(--text-primary);
        margin-bottom: 6px;
        font-size: 14px;
    }

    /* Responsive Design */
    @media (max-width: 768px) {
        .quiz-stats-grid {
            grid-template-columns: 1fr;
            gap: 15px;
        }

        .quiz-table-header {
            flex-direction: column;
            align-items: stretch;
            gap: 15px;
        }

        .quiz-table {
            font-size: 12px;
        }

        .quiz-table th,
        .quiz-table td {
            padding: 10px 8px;
        }

        .quiz-actions {
            flex-wrap: wrap;
        }

        .filter-form {
            grid-template-columns: 1fr;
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
                    <!-- Page Header -->
                    <div class="page-header">
                        <h1 class="page-title">
                            <i class="fas fa-question-circle mr-2"></i>Quiz Management
                        </h1>
                        <a href="{{ route('trainer.quiz.create') }}" class="quiz-btn">
                            <i class="fas fa-plus"></i> Create New Quiz
                        </a>
                    </div>

                    <!-- Statistics Cards -->
                    <div class="quiz-stats-grid">
                        <div class="quiz-stat-card">
                            <div class="quiz-stat-icon total">
                                <i class="fas fa-question-circle"></i>
                            </div>
                            <div class="quiz-stat-number">{{ $stats['total_quizzes'] }}</div>
                            <div class="quiz-stat-label">Total Quizzes</div>
                        </div>
                        <div class="quiz-stat-card">
                            <div class="quiz-stat-icon active">
                                <i class="fas fa-check-circle"></i>
                            </div>
                            <div class="quiz-stat-number">{{ $stats['active_quizzes'] }}</div>
                            <div class="quiz-stat-label">Active Quizzes</div>
                        </div>
                        <div class="quiz-stat-card">
                            <div class="quiz-stat-icon attempts">
                                <i class="fas fa-users"></i>
                            </div>
                            <div class="quiz-stat-number">{{ $stats['total_attempts'] }}</div>
                            <div class="quiz-stat-label">Total Attempts</div>
                        </div>
                        <div class="quiz-stat-card">
                            <div class="quiz-stat-icon score">
                                <i class="fas fa-chart-line"></i>
                            </div>
                            <div class="quiz-stat-number">{{ number_format($stats['average_score'], 1) }}%</div>
                            <div class="quiz-stat-label">Average Score</div>
                        </div>
                    </div>

                    <!-- Filters -->
                    <div class="quiz-filters-card">
                        <form method="GET" action="{{ route('trainer.quiz.index') }}" class="filter-form">
                            <div class="form-group">
                                <label for="search" class="form-label">Search Quizzes</label>
                                <input type="text" name="search" id="search" class="form-control"
                                       placeholder="Search by quiz title..." value="{{ request('search') }}">
                            </div>
                            <div class="form-group">
                                <label for="course_id" class="form-label">Filter by Course</label>
                                <select name="course_id" id="course_id" class="form-control">
                                    <option value="">All Courses</option>
                                    @foreach($courses as $course)
                                        <option value="{{ $course->id }}" {{ request('course_id') == $course->id ? 'selected' : '' }}>
                                            {{ $course->title }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="form-group">
                                <label for="status" class="form-label">Filter by Status</label>
                                <select name="status" id="status" class="form-control">
                                    <option value="">All Status</option>
                                    <option value="1" {{ request('status') === '1' ? 'selected' : '' }}>Active</option>
                                    <option value="0" {{ request('status') === '0' ? 'selected' : '' }}>Inactive</option>
                                </select>
                            </div>
                            <div class="form-group">
                                <button type="submit" class="quiz-btn">
                                    <i class="fas fa-search"></i> Filter
                                </button>
                                <a href="{{ route('trainer.quiz.index') }}" class="quiz-btn quiz-btn-secondary ml-2">
                                    <i class="fas fa-times"></i> Clear
                                </a>
                            </div>
                        </form>
                    </div>

                    <!-- Quiz Table -->
                    <div class="quiz-table-card">
                        <div class="quiz-table-header">
                            <h3 class="quiz-table-title">
                                <i class="fas fa-list mr-2"></i>My Quizzes
                            </h3>
                        </div>

                        @if($quizzes->count() > 0)
                            <div class="table-responsive">
                                <table class="quiz-table">
                                    <thead>
                                        <tr>
                                            <th>Quiz Details</th>
                                            <th>Course</th>
                                            <th>Lesson</th>
                                            <th>Questions</th>
                                            <th>Attempts</th>
                                            <th>Passing Score</th>
                                            <th>Status</th>
                                            <th>Actions</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach($quizzes as $quiz)
                                            <tr>
                                                <td>
                                                    <div class="quiz-title">{{ $quiz->title }}</div>
                                                    @if($quiz->description)
                                                        <div class="quiz-course">{{ Str::limit($quiz->description, 50) }}</div>
                                                    @endif
                                                    <small class="text-muted">Created {{ $quiz->created_at->diffForHumans() }}</small>
                                                </td>
                                                <td>
                                                    <div class="quiz-course">{{ $quiz->course->title ?? 'N/A' }}</div>
                                                </td>
                                                <td>
                                                    @if($quiz->lesson)
                                                        <div class="quiz-course">{{ $quiz->lesson->title }}</div>
                                                    @else
                                                        <span class="text-muted">General Quiz</span>
                                                    @endif
                                                </td>
                                                <td>
                                                    <span class="badge badge-primary">{{ $quiz->questions->count() }}</span>
                                                </td>
                                                <td>
                                                    <span class="badge badge-info">{{ $quiz->attempts->count() }}</span>
                                                </td>
                                                <td>
                                                    <span class="badge badge-warning">{{ $quiz->passing_score }}%</span>
                                                </td>
                                                <td>
                                                    <span class="quiz-status-badge {{ $quiz->is_active ? 'active' : 'inactive' }}">
                                                        {{ $quiz->is_active ? 'Active' : 'Inactive' }}
                                                    </span>
                                                </td>
                                                <td>
                                                    <div class="quiz-actions">
                                                        <a href="{{ route('trainer.quiz.show', $quiz->id) }}"
                                                           class="quiz-action-btn view" title="View Details">
                                                            <i class="fas fa-eye"></i>
                                                        </a>
                                                        <a href="{{ route('trainer.quiz.edit', $quiz->id) }}"
                                                           class="quiz-action-btn edit" title="Edit Quiz">
                                                            <i class="fas fa-edit"></i>
                                                        </a>
                                                        <a href="{{ route('trainer.quiz.questions', $quiz->id) }}"
                                                           class="quiz-action-btn questions" title="Manage Questions">
                                                            <i class="fas fa-question-circle"></i>
                                                        </a>
                                                        <a href="{{ route('trainer.quiz.results', $quiz->id) }}"
                                                           class="quiz-action-btn results" title="View Results">
                                                            <i class="fas fa-chart-bar"></i>
                                                        </a>
                                                        @if($quiz->attempts->count() == 0)
                                                            <button type="button" class="quiz-action-btn delete"
                                                                    onclick="deleteQuiz({{ $quiz->id }})" title="Delete Quiz">
                                                                <i class="fas fa-trash"></i>
                                                            </button>
                                                        @endif
                                                    </div>
                                                </td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>

                            <!-- Pagination -->
                            @if($quizzes->hasPages())
                                <div class="d-flex justify-content-center mt-4">
                                    {{ $quizzes->appends(request()->query())->links() }}
                                </div>
                            @endif
                        @else
                            <div class="no-quizzes">
                                <i class="fas fa-question-circle"></i>
                                <h4>No Quizzes Found</h4>
                                @if(request()->hasAny(['search', 'course_id', 'status']))
                                    <p>No quizzes match your current filters. Try adjusting your search criteria.</p>
                                    <a href="{{ route('trainer.quiz.index') }}" class="quiz-btn quiz-btn-secondary">
                                        <i class="fas fa-times"></i> Clear Filters
                                    </a>
                                @else
                                    <p>You haven't created any quizzes yet. Create your first quiz to get started!</p>
                                    <a href="{{ route('trainer.quiz.create') }}" class="quiz-btn">
                                        <i class="fas fa-plus"></i> Create Your First Quiz
                                    </a>
                                @endif
                            </div>
                        @endif
                    </div>
        </div>
      </div>
    </div>
  </div>
</div>

<!-- Delete Quiz Modal -->
<div class="modal fade" id="deleteQuizModal" tabindex="-1" role="dialog" aria-labelledby="deleteQuizModalLabel" aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="deleteQuizModalLabel">Delete Quiz</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <p>Are you sure you want to delete this quiz? This action cannot be undone.</p>
                <p class="text-warning"><strong>Note:</strong> You can only delete quizzes that have no student attempts.</p>
            </div>
            <div class="modal-footer">
                <button type="button" class="quiz-btn quiz-btn-secondary" data-dismiss="modal">Cancel</button>
                <form id="deleteQuizForm" method="POST" style="display: inline;">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="quiz-btn quiz-btn-danger">
                        <i class="fas fa-trash"></i> Delete Quiz
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection

@push('script')
<script>
function deleteQuiz(quizId) {
    document.getElementById('deleteQuizForm').action = `/trainer-quiz-management/${quizId}`;
    $('#deleteQuizModal').modal('show');
}

// Auto-submit form on filter change
document.addEventListener('DOMContentLoaded', function() {
    const courseFilter = document.getElementById('course_id');
    const statusFilter = document.getElementById('status');

    if (courseFilter) {
        courseFilter.addEventListener('change', function() {
            this.form.submit();
        });
    }

    if (statusFilter) {
        statusFilter.addEventListener('change', function() {
            this.form.submit();
        });
    }
});
</script>
@endpush
