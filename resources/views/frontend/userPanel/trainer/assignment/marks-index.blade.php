@extends('frontend.master')

@section('title')
Assignment Marks
@endsection

@push('style')
@include('frontend.userPanel.trainer.includes.dashboard-style')
<style>
    /* Assignment marks-specific styles */
    .marks-header {
        background: rgba(255, 255, 255, 0.95);
        backdrop-filter: blur(15px);
        border: 1px solid rgba(145, 68, 255, 0.1);
        border-radius: 16px;
        padding: 25px 30px;
        margin-bottom: 25px;
        box-shadow: 0 4px 16px rgba(145, 68, 255, 0.08);
    }

    .filter-section {
        background: rgba(255, 255, 255, 0.8);
        border: 1px solid rgba(145, 68, 255, 0.1);
        border-radius: 12px;
        padding: 20px;
        margin-bottom: 30px;
    }

    .marks-table-wrapper {
        background: rgba(255, 255, 255, 0.98);
        border: 1px solid #e5e7eb;
        border-radius: 12px;
        overflow: hidden;
        box-shadow: 0 1px 3px rgba(0, 0, 0, 0.1);
    }

    .mark-badge {
        padding: 6px 12px;
        border-radius: 20px;
        font-weight: 600;
        font-size: 0.875rem;
    }

    .mark-excellent {
        background: var(--success-color);
        color: white;
    }

    .mark-good {
        background: #3b82f6;
        color: white;
    }

    .mark-average {
        background: var(--warning-color);
        color: white;
    }

    .mark-poor {
        background: var(--danger-color);
        color: white;
    }

    .empty-state {
        text-align: center;
        padding: 60px 20px;
    }

    .empty-state i {
        font-size: 4rem;
        color: var(--text-muted);
        margin-bottom: 20px;
    }

    .empty-state h5 {
        color: var(--text-secondary);
        font-size: 1.5rem;
        margin-bottom: 10px;
    }

    .empty-state p {
        color: var(--text-muted);
        margin-bottom: 30px;
    }

    @media (max-width: 768px) {
        .col-md-3 { display: none; }
        .col-md-9 { flex: 0 0 100%; max-width: 100%; }
        #sidebar { position: fixed !important; top: 0; left: -100%; width: 280px !important; height: 100vh !important; z-index: 1050; transition: left 0.3s ease; border-radius: 0 !important; padding-top: 60px !important; }
        #sidebar.show { left: 0 !important; }
        .openNav { display: block !important; }
        .closebtn { display: block !important; }
    }
</style>
@endpush

@section('content')
<div class="trainer-dashboard">
  <div class="container-fluid custom-container">
    <div class="row">
      <!-- Left Sidebar -->
      @include('frontend.userPanel.trainer.trainerNavbar')

      <!-- Right Content -->
      <div class="col-md-9 col-lg-10">
        <span class="openNav" onclick="openNav()">
          <i class="fas fa-bars"></i>
        </span>
        <div class="main-content">
          <div class="marks-header">
              <div class="d-flex justify-content-between align-items-center flex-wrap gap-3">
                  <div>
                      <h1 class="page-title mb-2">Assignment Marks</h1>
                      <p class="text-muted mb-0">View and analyze assignment grades and performance</p>
                  </div>
                  <a href="{{ route('trainer.assignment.index') }}" class="btn-secondary">
                      <i class="fas fa-arrow-left"></i>
                      Back to Assignments
                  </a>
              </div>
          </div>

          @if(session('success'))
              <div class="alert alert-success alert-dismissible fade show" role="alert">
                  {{ session('success') }}
                  <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
              </div>
          @endif

          <!-- Filter Section -->
          <div class="filter-section">
              <form method="GET" action="{{ route('trainer.assignment.marks') }}">
                  <div class="row align-items-end">
                      <div class="col-md-4">
                          <label for="assignment_content" class="form-label">Filter by Assignment Content</label>
                          <select name="assignment_content" id="assignment_content" class="form-select">
                              <option value="">All Assignments</option>
                              @foreach($assignmentContents as $content)
                                  <option value="{{ $content }}" {{ request('assignment_content') == $content ? 'selected' : '' }}>
                                      {{ Str::limit($content, 50) }}
                                  </option>
                              @endforeach
                          </select>
                      </div>
                      <div class="col-md-2">
                          <button type="submit" class="btn btn-primary">
                              <i class="fas fa-filter"></i> Filter
                          </button>
                      </div>
                  </div>
              </form>
          </div>

          @if($feedbacks->count() > 0)
              <div class="marks-table-wrapper">
                  <div class="table-responsive">
                      <table class="table">
                      <thead>
                          <tr>
                              <th>Student</th>
                              <th>Assignment</th>
                              <th>Mark</th>
                              <th>Feedback</th>
                              <th>Date Given</th>
                          </tr>
                      </thead>
                      <tbody>
                          @foreach($feedbacks as $feedback)
                              <tr>
                                  <td>
                                      <strong>{{ $feedback->student->first_name ?? 'N/A' }} {{ $feedback->student->last_name ?? '' }}</strong>
                                      <br><small class="text-muted">{{ $feedback->student->email ?? 'N/A' }}</small>
                                  </td>
                                  <td>
                                      <strong>{{ $feedback->assignment->title ?? 'Assignment' }}</strong>
                                      @if($feedback->assignment->content)
                                          <br><small class="text-muted">{{ Str::limit($feedback->assignment->content, 40) }}</small>
                                      @endif
                                  </td>
                                  <td>
                                      @php
                                          $maxMarks = $feedback->assignment->max_marks ?? 100;
                                          $percentage = ($feedback->mark / $maxMarks) * 100;
                                          $badgeClass = 'mark-poor';
                                          if ($percentage >= 90) $badgeClass = 'mark-excellent';
                                          elseif ($percentage >= 75) $badgeClass = 'mark-good';
                                          elseif ($percentage >= 60) $badgeClass = 'mark-average';
                                      @endphp
                                      <span class="mark-badge {{ $badgeClass }}">
                                          {{ $feedback->mark }}/{{ $maxMarks }}
                                      </span>
                                      <br><small class="text-muted">{{ number_format($percentage, 1) }}%</small>
                                  </td>
                                  <td>
                                      @if($feedback->feedback)
                                          <div style="max-width: 200px;">
                                              {{ Str::limit($feedback->feedback, 100) }}
                                          </div>
                                      @else
                                          <span class="text-muted">No feedback</span>
                                      @endif
                                  </td>
                                  <td>
                                      {{ \Carbon\Carbon::parse($feedback->created_at)->format('M d, Y') }}
                                      <br><small class="text-muted">{{ \Carbon\Carbon::parse($feedback->created_at)->format('H:i') }}</small>
                                  </td>
                              </tr>
                          @endforeach
                      </tbody>
                      </table>
                  </div>

                  @if($feedbacks->hasPages())
                  <!-- Pagination -->
                  <div class="pagination-wrapper">
                      <div class="d-flex justify-content-center">
                          {{ $feedbacks->links() }}
                      </div>
                  </div>
                  @endif
              </div>

              <!-- Statistics -->
              <div class="row mt-4">
                  <div class="col-md-12">
                      <div class="filter-section">
                          <h6><i class="fas fa-chart-bar"></i> Statistics</h6>
                          @php
                              $totalFeedbacks = $feedbacks->total();
                              $avgMark = $feedbacks->avg('mark');
                              $highestMark = $feedbacks->max('mark');
                              $lowestMark = $feedbacks->min('mark');
                          @endphp
                          <div class="row text-center">
                              <div class="col-md-3">
                                  <strong>{{ $totalFeedbacks }}</strong><br>
                                  <small class="text-muted">Total Graded</small>
                              </div>
                              <div class="col-md-3">
                                  <strong>{{ number_format($avgMark, 1) }}</strong><br>
                                  <small class="text-muted">Average Mark</small>
                              </div>
                              <div class="col-md-3">
                                  <strong>{{ $highestMark }}</strong><br>
                                  <small class="text-muted">Highest Mark</small>
                              </div>
                              <div class="col-md-3">
                                  <strong>{{ $lowestMark }}</strong><br>
                                  <small class="text-muted">Lowest Mark</small>
                              </div>
                          </div>
                      </div>
                  </div>
              </div>
          @else
              <div class="empty-state-card">
                  <div class="empty-state-icon">
                      <i class="fas fa-chart-line"></i>
                  </div>
                  <h5 class="empty-state-title">No Marks Found</h5>
                  <p class="empty-state-text">No assignment marks have been given yet, or no marks match your filter criteria.</p>
              </div>
          @endif
        </div>
      </div>
    </div>
  </div>
</div>

@include('frontend.userPanel.trainer.includes.dashboard-script')

@endsection
