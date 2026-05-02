@extends('frontend.master')

@section('title', 'Quiz Results: ' . $quiz->title)

@push('style')
@include('frontend.userPanel.trainer.includes.dashboard-style')
<style>
    .results-container {
        background: var(--bg-light);
        min-height: 100vh;
        padding: 20px 0;
    }

    .results-header {
        background: rgba(255, 255, 255, 0.95);
        backdrop-filter: blur(15px);
        border: 1px solid rgba(145, 68, 255, 0.1);
        border-radius: 16px;
        padding: 25px 30px;
        margin-bottom: 25px;
        box-shadow: 0 4px 16px rgba(145, 68, 255, 0.08);
    }

    .page-title {
        color: var(--primary-color);
        font-size: 24px;
        font-weight: 600;
        margin: 0;
        display: flex;
        align-items: center;
        gap: 12px;
    }

    .quiz-info-card {
        background: linear-gradient(135deg, rgba(145, 68, 255, 0.1), rgba(145, 68, 255, 0.05));
        border: 1px solid rgba(145, 68, 255, 0.2);
        border-radius: 12px;
        padding: 20px;
        margin-bottom: 25px;
    }

    .quiz-info-title {
        color: var(--primary-color);
        font-weight: 600;
        margin-bottom: 10px;
        display: flex;
        align-items: center;
        gap: 8px;
    }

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
        padding: 20px;
        box-shadow: 0 4px 16px rgba(145, 68, 255, 0.08);
        transition: all 0.3s ease;
        text-align: center;
    }

    .quiz-stat-card:hover {
        transform: translateY(-2px);
        box-shadow: 0 8px 24px rgba(145, 68, 255, 0.12);
    }

    .quiz-stat-icon {
        width: 40px;
        height: 40px;
        border-radius: 10px;
        display: flex;
        align-items: center;
        justify-content: center;
        margin: 0 auto 12px;
        font-size: 18px;
        color: white;
    }

    .quiz-stat-icon.attempts { background: linear-gradient(135deg, var(--primary-color), var(--primary-dark)); }
    .quiz-stat-icon.students { background: linear-gradient(135deg, #3b82f6, #1d4ed8); }
    .quiz-stat-icon.completed { background: linear-gradient(135deg, var(--success-color), #059669); }
    .quiz-stat-icon.average { background: linear-gradient(135deg, var(--warning-color), #d97706); }
    .quiz-stat-icon.highest { background: linear-gradient(135deg, #8b5cf6, #7c3aed); }
    .quiz-stat-icon.lowest { background: linear-gradient(135deg, #ef4444, #dc2626); }
    .quiz-stat-icon.pass-rate { background: linear-gradient(135deg, #10b981, #059669); }
    .quiz-stat-icon.time { background: linear-gradient(135deg, #6b7280, #4b5563); }

    .quiz-stat-number {
        font-size: 20px;
        font-weight: 700;
        color: var(--text-primary);
        margin-bottom: 5px;
    }

    .quiz-stat-label {
        font-size: 12px;
        color: var(--text-secondary);
        font-weight: 500;
    }

    .results-table-card {
        background: rgba(255, 255, 255, 0.95);
        backdrop-filter: blur(15px);
        border: 1px solid rgba(145, 68, 255, 0.1);
        border-radius: 16px;
        box-shadow: 0 4px 16px rgba(145, 68, 255, 0.08);
        overflow: hidden;
    }

    .results-table-header {
        background: linear-gradient(135deg, rgba(145, 68, 255, 0.1), rgba(145, 68, 255, 0.05));
        border-bottom: 1px solid rgba(145, 68, 255, 0.2);
        padding: 20px 25px;
        display: flex;
        justify-content: between;
        align-items: center;
        flex-wrap: wrap;
        gap: 15px;
    }

    .results-table-title {
        color: var(--primary-color);
        font-size: 18px;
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

    .quiz-btn-success {
        background: linear-gradient(135deg, var(--success-color), #059669);
    }

    .results-table {
        width: 100%;
        border-collapse: collapse;
        margin: 0;
    }

    .results-table th {
        background: var(--primary-light);
        color: var(--primary-color);
        font-weight: 600;
        padding: 15px;
        text-align: left;
        border: none;
        font-size: 14px;
    }

    .results-table td {
        padding: 15px;
        border-bottom: 1px solid #f1f5f9;
        vertical-align: middle;
        font-size: 14px;
    }

    .results-table tbody tr:hover {
        background: rgba(145, 68, 255, 0.02);
    }

    .student-info {
        display: flex;
        flex-direction: column;
        gap: 2px;
    }

    .student-name {
        font-weight: 600;
        color: var(--text-primary);
    }

    .student-email {
        font-size: 12px;
        color: var(--text-secondary);
    }

    .score-badge {
        padding: 4px 12px;
        border-radius: 20px;
        font-size: 12px;
        font-weight: 600;
        text-align: center;
        min-width: 60px;
        display: inline-block;
    }

    .score-badge.passed {
        background: rgba(16, 185, 129, 0.1);
        color: var(--success-color);
    }

    .score-badge.failed {
        background: rgba(239, 68, 68, 0.1);
        color: var(--danger-color);
    }

    .attempt-badge {
        background: rgba(145, 68, 255, 0.1);
        color: var(--primary-color);
        padding: 2px 8px;
        border-radius: 12px;
        font-size: 11px;
        font-weight: 500;
    }

    .time-taken {
        color: var(--text-secondary);
        font-size: 12px;
    }

    .no-results {
        text-align: center;
        padding: 60px 20px;
        color: var(--text-secondary);
    }

    .no-results i {
        font-size: 64px;
        color: rgba(145, 68, 255, 0.3);
        margin-bottom: 20px;
    }

    .no-results h4 {
        color: var(--text-primary);
        margin-bottom: 10px;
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

    /* Responsive Design */
    @media (max-width: 768px) {
        .results-header {
            padding: 20px;
        }

        .quiz-stats-grid {
            grid-template-columns: repeat(2, 1fr);
            gap: 15px;
        }

        .results-table-header {
            flex-direction: column;
            align-items: stretch;
            gap: 15px;
        }

        .results-table {
            font-size: 12px;
        }

        .results-table th,
        .results-table td {
            padding: 10px 8px;
        }

        .quiz-btn {
            font-size: 12px;
            padding: 8px 16px;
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
                  <li class="breadcrumb-item active">Results & Analytics</li>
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

          <!-- Results Header -->
          <div class="results-header">
              <div class="d-flex justify-content-between align-items-center">
                  <div>
                      <h1 class="page-title">
                          <i class="fas fa-chart-bar"></i>
                          Quiz Results & Analytics
                      </h1>
                      <p class="text-muted mb-0">{{ $quiz->title }}</p>
                  </div>
                  <div class="d-flex gap-2">
                      @if($stats['total_attempts'] > 0)
                          <a href="{{ route('trainer.quiz.export', $quiz->id) }}" class="quiz-btn quiz-btn-success">
                              <i class="fas fa-download"></i> Export Results
                          </a>
                      @endif
                      <a href="{{ route('trainer.quiz.show', $quiz->id) }}" class="quiz-btn quiz-btn-secondary">
                          <i class="fas fa-arrow-left"></i> Back to Quiz
                      </a>
                  </div>
              </div>
          </div>

          <!-- Quiz Info -->
          <div class="quiz-info-card">
              <div class="quiz-info-title">
                  <i class="fas fa-info-circle"></i>
                  Quiz Information
              </div>
              <div class="row">
                  <div class="col-md-3">
                      <strong>Course:</strong> {{ $quiz->course->title ?? 'N/A' }}
                  </div>
                  <div class="col-md-3">
                      <strong>Lesson:</strong> {{ $quiz->lesson->title ?? 'General Quiz' }}
                  </div>
                  <div class="col-md-3">
                      <strong>Passing Score:</strong> {{ $quiz->passing_score }}%
                  </div>
                  <div class="col-md-3">
                      <strong>Status:</strong>
                      <span class="badge badge-{{ $quiz->is_active ? 'success' : 'secondary' }}">
                          {{ $quiz->is_active ? 'Active' : 'Inactive' }}
                      </span>
                  </div>
              </div>
          </div>

          <!-- Statistics Grid -->
          <div class="quiz-stats-grid">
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
                  <div class="quiz-stat-icon completed">
                      <i class="fas fa-check-circle"></i>
                  </div>
                  <div class="quiz-stat-number">{{ $stats['completed_attempts'] }}</div>
                  <div class="quiz-stat-label">Completed Attempts</div>
              </div>
              <div class="quiz-stat-card">
                  <div class="quiz-stat-icon average">
                      <i class="fas fa-chart-line"></i>
                  </div>
                  <div class="quiz-stat-number">{{ $stats['average_score'] }}%</div>
                  <div class="quiz-stat-label">Average Score</div>
              </div>
              <div class="quiz-stat-card">
                  <div class="quiz-stat-icon highest">
                      <i class="fas fa-trophy"></i>
                  </div>
                  <div class="quiz-stat-number">{{ $stats['highest_score'] }}%</div>
                  <div class="quiz-stat-label">Highest Score</div>
              </div>
              <div class="quiz-stat-card">
                  <div class="quiz-stat-icon lowest">
                      <i class="fas fa-arrow-down"></i>
                  </div>
                  <div class="quiz-stat-number">{{ $stats['lowest_score'] }}%</div>
                  <div class="quiz-stat-label">Lowest Score</div>
              </div>
              <div class="quiz-stat-card">
                  <div class="quiz-stat-icon pass-rate">
                      <i class="fas fa-percentage"></i>
                  </div>
                  <div class="quiz-stat-number">{{ $stats['pass_rate'] }}%</div>
                  <div class="quiz-stat-label">Pass Rate</div>
              </div>
              <div class="quiz-stat-card">
                  <div class="quiz-stat-icon time">
                      <i class="fas fa-clock"></i>
                  </div>
                  <div class="quiz-stat-number">{{ $stats['average_time'] }}</div>
                  <div class="quiz-stat-label">Avg. Time</div>
              </div>
          </div>

          <!-- Results Table -->
          <div class="results-table-card">
              <div class="results-table-header">
                  <h3 class="results-table-title">
                      <i class="fas fa-list mr-2"></i>Student Attempts
                  </h3>
              </div>

              @if($attempts->count() > 0)
                  <div class="table-responsive">
                      <table class="results-table">
                          <thead>
                              <tr>
                                  <th>Student</th>
                                  <th>Attempt</th>
                                  <th>Score</th>
                                  <th>Correct/Total</th>
                                  <th>Status</th>
                                  <th>Time Taken</th>
                                  <th>Started At</th>
                                  <th>Completed At</th>
                              </tr>
                          </thead>
                          <tbody>
                              @foreach($attempts as $attempt)
                                  <tr>
                                      <td>
                                          <div class="student-info">
                                              <div class="student-name">
                                                  {{ $attempt->student->first_name }} {{ $attempt->student->last_name }}
                                              </div>
                                              <div class="student-email">{{ $attempt->student->email }}</div>
                                          </div>
                                      </td>
                                      <td>
                                          <span class="attempt-badge">
                                              Attempt {{ $attempt->attempt_number }}
                                          </span>
                                      </td>
                                      <td>
                                          <span class="score-badge {{ $attempt->is_passed ? 'passed' : 'failed' }}">
                                              {{ $attempt->score ?? 0 }}%
                                          </span>
                                      </td>
                                      <td>
                                          {{ $attempt->correct_answers ?? 0 }}/{{ $attempt->total_questions ?? 0 }}
                                      </td>
                                      <td>
                                          @if($attempt->completed_at)
                                              <span class="badge badge-{{ $attempt->is_passed ? 'success' : 'danger' }}">
                                                  {{ $attempt->is_passed ? 'Passed' : 'Failed' }}
                                              </span>
                                          @else
                                              <span class="badge badge-warning">In Progress</span>
                                          @endif
                                      </td>
                                      <td>
                                          @if($attempt->time_taken_seconds)
                                              <div class="time-taken">
                                                  {{ gmdate('H:i:s', $attempt->time_taken_seconds) }}
                                              </div>
                                          @else
                                              <span class="text-muted">-</span>
                                          @endif
                                      </td>
                                      <td>
                                          @if($attempt->started_at)
                                              <div class="time-taken">
                                                  {{ $attempt->started_at->format('M j, Y') }}<br>
                                                  <small>{{ $attempt->started_at->format('g:i A') }}</small>
                                              </div>
                                          @else
                                              <span class="text-muted">-</span>
                                          @endif
                                      </td>
                                      <td>
                                          @if($attempt->completed_at)
                                              <div class="time-taken">
                                                  {{ $attempt->completed_at->format('M j, Y') }}<br>
                                                  <small>{{ $attempt->completed_at->format('g:i A') }}</small>
                                              </div>
                                          @else
                                              <span class="text-muted">-</span>
                                          @endif
                                      </td>
                                  </tr>
                              @endforeach
                          </tbody>
                      </table>
                  </div>

                  <!-- Pagination -->
                  @if($attempts->hasPages())
                      <div class="d-flex justify-content-center mt-4">
                          {{ $attempts->links() }}
                      </div>
                  @endif
              @else
                  <div class="no-results">
                      <i class="fas fa-chart-bar"></i>
                      <h4>No Quiz Attempts Yet</h4>
                      <p class="text-muted mb-4">Students haven't taken this quiz yet. Once they start taking the quiz, their results will appear here.</p>
                      <a href="{{ route('trainer.quiz.show', $quiz->id) }}" class="quiz-btn quiz-btn-secondary">
                          <i class="fas fa-arrow-left"></i> Back to Quiz Details
                      </a>
                  </div>
              @endif
          </div>
        </div>
      </div>
    </div>
  </div>
</div>
@endsection

@push('script')
<script>
// Auto-refresh results every 30 seconds if there are active attempts
@if($attempts->where('completed_at', null)->count() > 0)
    setInterval(function() {
        location.reload();
    }, 30000);
@endif
</script>
@endpush
