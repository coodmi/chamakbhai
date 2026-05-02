@extends('frontend.master')

@section('title', 'Quiz Details: ' . $quiz->title)

@push('style')
@include('frontend.userPanel.trainer.includes.dashboard-style')
<style>
    .quiz-details-container {
        background: var(--bg-light);
        min-height: 100vh;
        padding: 20px 0;
    }

    .quiz-header-card {
        background: rgba(255, 255, 255, 0.95);
        backdrop-filter: blur(15px);
        border: 1px solid rgba(145, 68, 255, 0.1);
        border-radius: 16px;
        padding: 30px;
        margin-bottom: 25px;
        box-shadow: 0 4px 16px rgba(145, 68, 255, 0.08);
    }

    .quiz-title {
        color: var(--primary-color);
        font-size: 28px;
        font-weight: 600;
        margin-bottom: 15px;
        display: flex;
        align-items: center;
        gap: 12px;
    }

    .quiz-meta {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
        gap: 20px;
        margin-top: 20px;
    }

    .quiz-meta-item {
        display: flex;
        align-items: center;
        gap: 10px;
        color: var(--text-secondary);
        font-size: 14px;
    }

    .quiz-meta-icon {
        width: 32px;
        height: 32px;
        border-radius: 8px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 14px;
        color: white;
    }

    .quiz-meta-icon.course { background: linear-gradient(135deg, var(--primary-color), var(--primary-dark)); }
    .quiz-meta-icon.lesson { background: linear-gradient(135deg, #3b82f6, #1d4ed8); }
    .quiz-meta-icon.score { background: linear-gradient(135deg, var(--warning-color), #d97706); }
    .quiz-meta-icon.time { background: linear-gradient(135deg, var(--success-color), #059669); }
    .quiz-meta-icon.attempts { background: linear-gradient(135deg, #8b5cf6, #7c3aed); }

    .quiz-stats-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
        gap: 20px;
        margin-bottom: 25px;
    }

    .quiz-stat-card {
        background: rgba(255, 255, 255, 0.95);
        backdrop-filter: blur(15px);
        border: 1px solid rgba(145, 68, 255, 0.1);
        border-radius: 16px;
        padding: 25px;
        box-shadow: 0 4px 16px rgba(145, 68, 255, 0.08);
        transition: all 0.3s ease;
        text-align: center;
    }

    .quiz-stat-card:hover {
        transform: translateY(-2px);
        box-shadow: 0 8px 24px rgba(145, 68, 255, 0.12);
    }

    .quiz-stat-icon {
        width: 50px;
        height: 50px;
        border-radius: 12px;
        display: flex;
        align-items: center;
        justify-content: center;
        margin: 0 auto 15px;
        font-size: 24px;
        color: white;
    }

    .quiz-stat-icon.questions { background: linear-gradient(135deg, var(--primary-color), var(--primary-dark)); }
    .quiz-stat-icon.attempts { background: linear-gradient(135deg, #3b82f6, #1d4ed8); }
    .quiz-stat-icon.students { background: linear-gradient(135deg, var(--success-color), #059669); }
    .quiz-stat-icon.average { background: linear-gradient(135deg, var(--warning-color), #d97706); }
    .quiz-stat-icon.pass-rate { background: linear-gradient(135deg, #8b5cf6, #7c3aed); }

    .quiz-stat-number {
        font-size: 24px;
        font-weight: 700;
        color: var(--text-primary);
        margin-bottom: 5px;
    }

    .quiz-stat-label {
        font-size: 12px;
        color: var(--text-secondary);
        font-weight: 500;
    }

    .quiz-actions-card {
        background: rgba(255, 255, 255, 0.95);
        backdrop-filter: blur(15px);
        border: 1px solid rgba(145, 68, 255, 0.1);
        border-radius: 16px;
        padding: 25px;
        margin-bottom: 25px;
        box-shadow: 0 4px 16px rgba(145, 68, 255, 0.08);
    }

    .quiz-actions-title {
        color: var(--primary-color);
        font-size: 18px;
        font-weight: 600;
        margin-bottom: 20px;
        display: flex;
        align-items: center;
        gap: 10px;
    }

    .quiz-actions-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
        gap: 15px;
    }

    .quiz-btn {
        background: linear-gradient(135deg, var(--primary-color), var(--primary-dark));
        color: white;
        border: none;
        padding: 12px 20px;
        border-radius: 8px;
        font-weight: 500;
        text-decoration: none;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 8px;
        transition: all 0.3s ease;
        font-size: 14px;
        cursor: pointer;
        text-align: center;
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

    .quiz-btn-warning {
        background: linear-gradient(135deg, var(--warning-color), #d97706);
    }

    .quiz-btn-success {
        background: linear-gradient(135deg, var(--success-color), #059669);
    }

    .quiz-btn-info {
        background: linear-gradient(135deg, #3b82f6, #1d4ed8);
    }

    .quiz-btn-danger {
        background: linear-gradient(135deg, var(--danger-color), #dc2626);
    }

    .quiz-description-card {
        background: rgba(255, 255, 255, 0.95);
        backdrop-filter: blur(15px);
        border: 1px solid rgba(145, 68, 255, 0.1);
        border-radius: 16px;
        padding: 25px;
        margin-bottom: 25px;
        box-shadow: 0 4px 16px rgba(145, 68, 255, 0.08);
    }

    .quiz-description-title {
        color: var(--primary-color);
        font-size: 18px;
        font-weight: 600;
        margin-bottom: 15px;
        display: flex;
        align-items: center;
        gap: 10px;
    }

    .quiz-description-text {
        color: var(--text-secondary);
        line-height: 1.6;
        font-size: 14px;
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

    .status-badge {
        padding: 6px 12px;
        border-radius: 20px;
        font-size: 12px;
        font-weight: 500;
        display: inline-flex;
        align-items: center;
        gap: 5px;
    }

    .status-badge.active {
        background: rgba(16, 185, 129, 0.1);
        color: var(--success-color);
    }

    .status-badge.inactive {
        background: rgba(107, 114, 128, 0.1);
        color: #6b7280;
    }

    /* Responsive Design */
    @media (max-width: 768px) {
        .quiz-header-card {
            padding: 20px;
        }

        .quiz-title {
            font-size: 24px;
        }

        .quiz-meta {
            grid-template-columns: 1fr;
            gap: 15px;
        }

        .quiz-stats-grid {
            grid-template-columns: repeat(2, 1fr);
            gap: 15px;
        }

        .quiz-actions-grid {
            grid-template-columns: 1fr;
        }

        .quiz-btn {
            font-size: 12px;
            padding: 10px 16px;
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
                  <li class="breadcrumb-item active">{{ $quiz->title }}</li>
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

          <!-- Quiz Header -->
          <div class="quiz-header-card">
              <div class="d-flex justify-content-between align-items-start">
                  <div class="flex-grow-1">
                      <h1 class="quiz-title">
                          <i class="fas fa-question-circle"></i>
                          {{ $quiz->title }}
                      </h1>
                      <div class="d-flex align-items-center gap-3 mb-3">
                          <span class="status-badge {{ $quiz->is_active ? 'active' : 'inactive' }}">
                              <i class="fas fa-{{ $quiz->is_active ? 'check-circle' : 'pause-circle' }}"></i>
                              {{ $quiz->is_active ? 'Active' : 'Inactive' }}
                          </span>
                          <small class="text-muted">Created {{ $quiz->created_at->diffForHumans() }}</small>
                      </div>
                  </div>
                  <div class="d-flex gap-2">
                      <a href="{{ route('trainer.quiz.edit', $quiz->id) }}" class="quiz-btn quiz-btn-warning">
                          <i class="fas fa-edit"></i> Edit Quiz
                      </a>
                      <button type="button" class="quiz-btn {{ $quiz->is_active ? 'quiz-btn-secondary' : 'quiz-btn-success' }}"
                              onclick="toggleQuizStatus({{ $quiz->id }})">
                          <i class="fas fa-{{ $quiz->is_active ? 'pause' : 'play' }}"></i>
                          {{ $quiz->is_active ? 'Deactivate' : 'Activate' }}
                      </button>
                  </div>
              </div>

              <div class="quiz-meta">
                  <div class="quiz-meta-item">
                      <div class="quiz-meta-icon course">
                          <i class="fas fa-book"></i>
                      </div>
                      <div>
                          <strong>Course:</strong><br>
                          {{ $quiz->course->title ?? 'N/A' }}
                      </div>
                  </div>
                  <div class="quiz-meta-item">
                      <div class="quiz-meta-icon lesson">
                          <i class="fas fa-play-circle"></i>
                      </div>
                      <div>
                          <strong>Lesson:</strong><br>
                          {{ $quiz->lesson->title ?? 'General Quiz' }}
                      </div>
                  </div>
                  <div class="quiz-meta-item">
                      <div class="quiz-meta-icon score">
                          <i class="fas fa-target"></i>
                      </div>
                      <div>
                          <strong>Passing Score:</strong><br>
                          {{ $quiz->passing_score }}%
                      </div>
                  </div>
                  <div class="quiz-meta-item">
                      <div class="quiz-meta-icon time">
                          <i class="fas fa-clock"></i>
                      </div>
                      <div>
                          <strong>Time Limit:</strong><br>
                          {{ $quiz->time_limit_minutes ? $quiz->time_limit_minutes . ' minutes' : 'No limit' }}
                      </div>
                  </div>
                  <div class="quiz-meta-item">
                      <div class="quiz-meta-icon attempts">
                          <i class="fas fa-redo"></i>
                      </div>
                      <div>
                          <strong>Max Attempts:</strong><br>
                          {{ $quiz->max_attempts }} attempts
                      </div>
                  </div>
              </div>
          </div>

          <!-- Quiz Statistics -->
          <div class="quiz-stats-grid">
              <div class="quiz-stat-card">
                  <div class="quiz-stat-icon questions">
                      <i class="fas fa-question-circle"></i>
                  </div>
                  <div class="quiz-stat-number">{{ $stats['total_questions'] }}</div>
                  <div class="quiz-stat-label">Total Questions</div>
              </div>
              <div class="quiz-stat-card">
                  <div class="quiz-stat-icon attempts">
                      <i class="fas fa-users"></i>
                  </div>
                  <div class="quiz-stat-number">{{ $stats['total_attempts'] }}</div>
                  <div class="quiz-stat-label">Total Attempts</div>
              </div>
              <div class="quiz-stat-card">
                  <div class="quiz-stat-icon students">
                      <i class="fas fa-user-graduate"></i>
                  </div>
                  <div class="quiz-stat-number">{{ $stats['unique_students'] }}</div>
                  <div class="quiz-stat-label">Unique Students</div>
              </div>
              <div class="quiz-stat-card">
                  <div class="quiz-stat-icon average">
                      <i class="fas fa-chart-line"></i>
                  </div>
                  <div class="quiz-stat-number">{{ number_format($stats['average_score'], 1) }}%</div>
                  <div class="quiz-stat-label">Average Score</div>
              </div>
              <div class="quiz-stat-card">
                  <div class="quiz-stat-icon pass-rate">
                      <i class="fas fa-trophy"></i>
                  </div>
                  <div class="quiz-stat-number">{{ number_format($stats['pass_rate'], 1) }}%</div>
                  <div class="quiz-stat-label">Pass Rate</div>
              </div>
          </div>

          <!-- Quiz Description -->
          @if($quiz->description)
              <div class="quiz-description-card">
                  <h3 class="quiz-description-title">
                      <i class="fas fa-info-circle"></i>
                      Description
                  </h3>
                  <div class="quiz-description-text">
                      {{ $quiz->description }}
                  </div>
              </div>
          @endif

          <!-- Quick Actions -->
          <div class="quiz-actions-card">
              <h3 class="quiz-actions-title">
                  <i class="fas fa-bolt"></i>
                  Quick Actions
              </h3>
              <div class="quiz-actions-grid">
                  <a href="{{ route('trainer.quiz.questions', $quiz->id) }}" class="quiz-btn">
                      <i class="fas fa-question-circle"></i>
                      Manage Questions ({{ $quiz->questions->count() }})
                  </a>
                  <a href="{{ route('trainer.quiz.results', $quiz->id) }}" class="quiz-btn quiz-btn-info">
                      <i class="fas fa-chart-bar"></i>
                      View Results ({{ $stats['total_attempts'] }})
                  </a>
                  <a href="{{ route('trainer.quiz.edit', $quiz->id) }}" class="quiz-btn quiz-btn-warning">
                      <i class="fas fa-edit"></i>
                      Edit Quiz Settings
                  </a>
                  @if($stats['total_attempts'] > 0)
                      <a href="{{ route('trainer.quiz.export', $quiz->id) }}" class="quiz-btn quiz-btn-success">
                          <i class="fas fa-download"></i>
                          Export Results
                      </a>
                  @endif
                  <a href="{{ route('trainer.quiz.index') }}" class="quiz-btn quiz-btn-secondary">
                      <i class="fas fa-arrow-left"></i>
                      Back to Quiz List
                  </a>
                  @if($quiz->attempts->count() == 0)
                      <button type="button" class="quiz-btn quiz-btn-danger" onclick="deleteQuiz({{ $quiz->id }})">
                          <i class="fas fa-trash"></i>
                          Delete Quiz
                      </button>
                  @endif
              </div>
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

function toggleQuizStatus(quizId) {
    if (confirm('Are you sure you want to change the quiz status?')) {
        fetch(`/trainer-quiz-management/${quizId}/toggle-status`, {
            method: 'PATCH',
            headers: {
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
                'Content-Type': 'application/json',
            }
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                location.reload();
            } else {
                alert('Error: ' + data.message);
            }
        })
        .catch(error => {
            console.error('Error:', error);
            alert('An error occurred. Please try again.');
        });
    }
}
</script>
@endpush
