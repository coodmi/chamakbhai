@extends('frontend.master')

@section('title')
Assignment Submissions
@endsection

@push('style')
@include('frontend.userPanel.trainer.includes.dashboard-style')
<style>
    .submissions-header {
        background: rgba(255, 255, 255, 0.95);
        backdrop-filter: blur(15px);
        border: 1px solid rgba(145, 68, 255, 0.1);
        border-radius: 16px;
        padding: 25px 30px;
        margin-bottom: 25px;
        box-shadow: 0 4px 16px rgba(145, 68, 255, 0.08);
    }

    .page-header {
        display: flex;
        justify-content: between;
        align-items: center;
        margin-bottom: 30px;
        padding-bottom: 20px;
        border-bottom: 2px solid rgba(145, 68, 255, 0.1);
    }

    .page-title {
        color: #2d3748;
        font-size: 28px;
        font-weight: 700;
        margin: 0;
    }

    .assignment-info {
        background: linear-gradient(135deg, rgba(145, 68, 255, 0.1), rgba(145, 68, 255, 0.05));
        border-radius: 15px;
        padding: 20px;
        margin-bottom: 25px;
        border: 1px solid rgba(145, 68, 255, 0.2);
    }

    .assignment-title {
        color: #9144ff;
        font-size: 20px;
        font-weight: 600;
        margin-bottom: 10px;
    }

    .assignment-details {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
        gap: 15px;
        margin-top: 15px;
    }

    .detail-item {
        display: flex;
        flex-direction: column;
    }

    .detail-label {
        font-size: 12px;
        font-weight: 600;
        color: #718096;
        text-transform: uppercase;
        letter-spacing: 0.5px;
        margin-bottom: 5px;
    }

    .detail-value {
        font-size: 14px;
        font-weight: 500;
        color: #2d3748;
    }

    .submission-count, .graded-count {
        font-weight: 700;
        color: #9144ff;
    }

    .submission-percentage, .grading-percentage {
        font-size: 12px;
        font-weight: 500;
        color: #6b7280;
        margin-left: 8px;
    }

    .detail-item:nth-child(5) .detail-value {
        color: #16a34a;
    }

    .detail-item:nth-child(6) .detail-value {
        color: #9144ff;
    }

    .submissions-table-wrapper {
        background: rgba(255, 255, 255, 0.95);
        backdrop-filter: blur(20px);
        border-radius: 16px;
        border: 1px solid rgba(145, 68, 255, 0.15);
        overflow: hidden;
        box-shadow: 0 8px 32px rgba(145, 68, 255, 0.1);
    }

    .table {
        margin: 0;
        background: transparent;
        border-collapse: separate;
        border-spacing: 0;
    }

    .table thead th {
        background: linear-gradient(135deg, #9144ff, #7c3aed);
        color: white;
        font-weight: 600;
        font-size: 12px;
        text-transform: uppercase;
        letter-spacing: 0.8px;
        padding: 20px 18px;
        border: none;
        position: relative;
        text-align: center;
    }

    .table thead th:first-child {
        text-align: center;
        width: 60px;
    }

    .table thead th:nth-child(2) {
        text-align: left;
        min-width: 250px;
    }

    .table tbody td {
        padding: 20px 18px;
        border-bottom: 1px solid rgba(145, 68, 255, 0.08);
        vertical-align: middle;
        background: rgba(255, 255, 255, 0.7);
        transition: all 0.2s ease;
    }

    .table tbody tr {
        transition: all 0.2s ease;
    }

    .table tbody tr:hover {
        transform: translateY(-1px);
        box-shadow: 0 4px 12px rgba(145, 68, 255, 0.1);
    }

    .table tbody tr:hover td {
        background: rgba(145, 68, 255, 0.03);
        border-color: rgba(145, 68, 255, 0.15);
    }

    .table tbody tr:last-child td {
        border-bottom: none;
    }

    .student-info {
        display: flex;
        align-items: center;
        gap: 15px;
        padding: 5px 0;
    }

    .student-avatar {
        width: 45px;
        height: 45px;
        border-radius: 12px;
        object-fit: cover;
        border: 2px solid rgba(145, 68, 255, 0.15);
        box-shadow: 0 2px 8px rgba(145, 68, 255, 0.1);
        transition: all 0.2s ease;
    }

    .student-info:hover .student-avatar {
        border-color: rgba(145, 68, 255, 0.3);
        transform: scale(1.05);
    }

    .student-name {
        font-weight: 600;
        color: #1f2937;
        margin: 0 0 4px 0;
        font-size: 15px;
        line-height: 1.2;
    }

    .student-email {
        color: #6b7280;
        margin: 0;
        font-size: 13px;
        line-height: 1.2;
    }

    .status-badge {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        padding: 8px 16px;
        border-radius: 25px;
        font-size: 11px;
        font-weight: 600;
        text-transform: uppercase;
        letter-spacing: 0.5px;
        transition: all 0.2s ease;
        border: 1px solid transparent;
        position: relative;
        overflow: hidden;
        white-space: nowrap;
        min-width: 100px;
        text-align: center;
    }

    .status-badge::before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        bottom: 0;
        background: inherit;
        opacity: 0.1;
        transition: opacity 0.2s ease;
    }

    .status-badge:hover::before {
        opacity: 0.2;
    }

    .status-submitted {
        background: linear-gradient(135deg, rgba(34, 197, 94, 0.15), rgba(34, 197, 94, 0.1));
        color: #16a34a;
        border-color: rgba(34, 197, 94, 0.25);
        box-shadow: 0 2px 8px rgba(34, 197, 94, 0.15);
    }

    .status-graded {
        background: linear-gradient(135deg, rgba(145, 68, 255, 0.15), rgba(145, 68, 255, 0.1));
        color: #9144ff;
        border-color: rgba(145, 68, 255, 0.25);
        box-shadow: 0 2px 8px rgba(145, 68, 255, 0.15);
    }

    .status-not-submitted {
        background: linear-gradient(135deg, rgba(239, 68, 68, 0.15), rgba(239, 68, 68, 0.1));
        color: #dc2626;
        border-color: rgba(239, 68, 68, 0.25);
        box-shadow: 0 2px 8px rgba(239, 68, 68, 0.15);
    }

    .score-display {
        font-weight: 600;
        color: #2d3748;
    }

    .score-graded {
        color: #9144ff;
    }

    .score-pending {
        color: #f59e0b;
        font-style: italic;
    }

    .action-buttons {
        display: flex;
        gap: 8px;
        align-items: center;
    }

    .btn-action {
        padding: 8px 12px;
        border-radius: 8px;
        border: 1px solid transparent;
        font-size: 12px;
        font-weight: 500;
        text-decoration: none;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        min-width: 36px;
        height: 36px;
        transition: all 0.2s ease;
    }

    .btn-grade {
        background: rgba(145, 68, 255, 0.1);
        color: #9144ff;
        border-color: rgba(145, 68, 255, 0.2);
    }

    .btn-grade:hover {
        background: #9144ff;
        color: white;
        border-color: #9144ff;
    }

    .btn-view {
        background: rgba(59, 130, 246, 0.1);
        color: #3b82f6;
        border-color: rgba(59, 130, 246, 0.2);
    }

    .btn-view:hover {
        background: #3b82f6;
        color: white;
        border-color: #3b82f6;
    }

    .no-submissions {
        text-align: center;
        padding: 60px 20px;
        color: #718096;
    }

    .no-submissions i {
        font-size: 48px;
        color: rgba(145, 68, 255, 0.3);
        margin-bottom: 20px;
    }

    .no-submissions h4 {
        color: #2d3748;
        margin-bottom: 10px;
    }

    .btn-back {
        background: rgba(107, 114, 128, 0.1);
        color: #6b7280;
        border: 1px solid rgba(107, 114, 128, 0.2);
        padding: 10px 20px;
        border-radius: 10px;
        text-decoration: none;
        font-weight: 500;
        display: inline-flex;
        align-items: center;
        gap: 8px;
        transition: all 0.2s ease;
    }

    .btn-back:hover {
        background: #6b7280;
        color: white;
        border-color: #6b7280;
    }

    @media (max-width: 768px) {
        .submissions-container {
            padding: 20px;
            margin: 15px;
        }
        
        .page-header {
            flex-direction: column;
            align-items: flex-start;
            gap: 15px;
        }
        
        .assignment-details {
            grid-template-columns: 1fr;
        }
        
        .table-responsive {
            font-size: 14px;
        }
        
        .student-info {
            flex-direction: column;
            text-align: center;
            gap: 8px;
        }

        .action-buttons {
            flex-direction: column;
            gap: 5px;
        }

        .status-badge {
            font-size: 9px;
            padding: 6px 10px;
            min-width: 80px;
            letter-spacing: 0.3px;
        }

        .table tbody td {
            padding: 12px 8px;
        }

        .table thead th {
            padding: 15px 8px;
            font-size: 10px;
        }
    }

    @media (max-width: 480px) {
        .status-badge {
            font-size: 8px;
            padding: 4px 8px;
            min-width: 70px;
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
          <div class="submissions-header">
            <div class="d-flex justify-content-between align-items-center">
              <div>
                <h1 class="page-title mb-2">Assignment Submissions</h1>
                <p class="text-muted mb-0">Review and grade student submissions</p>
              </div>
              <a href="{{ route('trainer.assignment.index') }}" class="btn-back">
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

          @if(session('error'))
              <div class="alert alert-danger alert-dismissible fade show" role="alert">
                  {{ session('error') }}
                  <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
              </div>
          @endif

          <!-- Assignment Information -->
          <div class="assignment-info">
              <h2 class="assignment-title">{{ $assignment->title ?? 'Untitled Assignment' }}</h2>
              @if($assignment->description)
                  <p class="text-muted mb-3">{{ $assignment->description }}</p>
              @endif

              <div class="assignment-details">
                  <div class="detail-item">
                      <div class="detail-label">Course</div>
                      <div class="detail-value">{{ $assignment->course->title ?? 'N/A' }}</div>
                  </div>
                  <div class="detail-item">
                      <div class="detail-label">Due Date</div>
                      <div class="detail-value">{{ $assignment->deadline ? \Carbon\Carbon::parse($assignment->deadline)->format('M j, Y') : 'No deadline' }}</div>
                  </div>
                  <div class="detail-item">
                      <div class="detail-label">Total Points</div>
                      <div class="detail-value">{{ $assignment->mark }} points</div>
                  </div>
                  <div class="detail-item">
                      <div class="detail-label">Total Students</div>
                      <div class="detail-value">{{ $students->count() }} enrolled</div>
                  </div>
                  @php
                      $submittedCount = $students->filter(function($student) {
                          return $student->assignmentAnswers->isNotEmpty();
                      })->count();
                      $submissionPercentage = $students->count() > 0 ? round(($submittedCount / $students->count()) * 100) : 0;
                  @endphp
                  <div class="detail-item">
                      <div class="detail-label">Submissions</div>
                      <div class="detail-value">
                          <span class="submission-count">{{ $submittedCount }}/{{ $students->count() }}</span>
                          <span class="submission-percentage">({{ $submissionPercentage }}%)</span>
                      </div>
                  </div>
                  @php
                      $gradedCount = $grades->count();
                      $gradingPercentage = $submittedCount > 0 ? round(($gradedCount / $submittedCount) * 100) : 0;
                  @endphp
                  <div class="detail-item">
                      <div class="detail-label">Graded</div>
                      <div class="detail-value">
                          <span class="graded-count">{{ $gradedCount }}/{{ $submittedCount }}</span>
                          <span class="grading-percentage">({{ $gradingPercentage }}%)</span>
                      </div>
                  </div>
              </div>
          </div>

          <!-- Submissions Table -->
          @if($students->count() > 0)
              <div class="submissions-table-wrapper">
                  <div class="table-responsive">
                      <table class="table">
                        <thead>
                            <tr>
                                <th style="width: 60px;">#</th>
                                <th>Student</th>
                                <th style="width: 150px;">Submission Date</th>
                                <th style="width: 140px;">Status</th>
                                <th style="width: 100px;">Score</th>
                                <th style="width: 120px;">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($students as $student)
                                @if($student && $student->id)
                                    @php
                                        $submission = $student->assignmentAnswers->first();
                                        $grade = $grades->get($student->id);
                                    @endphp
                                    <tr>
                                    <td>
                                        <span class="text-muted fw-medium">{{ $loop->iteration }}</span>
                                    </td>
                                    <td>
                                        <div class="student-info">
                                            <img src="{{ $student->avatar ?? asset('frontend/assets/images/default-avatar.png') }}" 
                                                 alt="{{ $student->name }}" class="student-avatar">
                                            <div>
                                                <p class="student-name">{{ $student->name }}</p>
                                                <p class="student-email">{{ $student->email }}</p>
                                            </div>
                                        </div>
                                    </td>
                                    <td>
                                        @if($submission)
                                            <div class="text-muted">{{ $submission->created_at->format('M j, Y') }}</div>
                                            <div style="font-size: 11px; color: #9ca3af;">{{ $submission->created_at->format('g:i A') }}</div>
                                        @else
                                            <span class="text-muted">-</span>
                                        @endif
                                    </td>
                                    <td>
                                        @if($grade)
                                            <span class="status-badge status-graded">Graded</span>
                                        @elseif($submission)
                                            <span class="status-badge status-submitted">Submitted</span>
                                        @else
                                            <span class="status-badge status-not-submitted">Not Submitted</span>
                                        @endif
                                    </td>
                                    <td>
                                        <div class="score-display">
                                            @if($grade)
                                                <span class="score-graded">{{ $grade->mark }}/{{ $assignment->mark }}</span>
                                            @elseif($submission)
                                                <span class="score-pending">Pending</span>
                                            @else
                                                <span class="text-muted">-</span>
                                            @endif
                                        </div>
                                    </td>
                                    <td>
                                        <div class="action-buttons">
                                            @if($submission && $student && $student->id && isset($assignment))
                                                <a href="{{ route('trainer.assignment.grade', [$assignment->id, $student->id]) }}"
                                                   class="btn-action btn-grade" title="Grade Submission">
                                                    <i class="fas fa-star"></i>
                                                </a>
                                            @endif
                                        </div>
                                    </td>
                                    </tr>
                                @endif
                            @endforeach
                        </tbody>
                    </table>
                  </div>
              </div>
          @else
              <div class="no-submissions">
                  <i class="fas fa-users"></i>
                  <h4>No Students Enrolled</h4>
                  <p>There are no students enrolled in this course yet.</p>
              </div>
          @endif
        </div>
      </div>
    </div>
  </div>
</div>

@push('script')
@include('frontend.userPanel.trainer.includes.dashboard-script')
@endpush
@endsection
