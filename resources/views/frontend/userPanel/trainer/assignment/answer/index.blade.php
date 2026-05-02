@extends('frontend.master')

@section('title')
Assignment Answers
@endsection

@push('style')
@include('frontend.userPanel.trainer.includes.dashboard-style')
<style>
    /* Assignment answers-specific styles */
    .answers-header {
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

    .answers-table-wrapper {
        background: rgba(255, 255, 255, 0.98);
        border: 1px solid #e5e7eb;
        border-radius: 12px;
        overflow: hidden;
        box-shadow: 0 1px 3px rgba(0, 0, 0, 0.1);
    }

    .btn-info {
        background: #17a2b8;
        color: white;
        padding: 6px 10px;
        border-radius: 6px;
        border: 1px solid transparent;
        font-size: 11px;
        font-weight: 500;
        transition: all 0.2s ease;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        min-width: 32px;
        height: 32px;
        text-decoration: none;
    }

    .btn-info:hover {
        background: #138496;
        color: white;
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
          <div class="answers-header">
              <div class="d-flex justify-content-between align-items-center flex-wrap gap-3">
                  <div>
                      <h1 class="page-title mb-2">Assignment Answers</h1>
                      <p class="text-muted mb-0">Review and grade student assignment submissions</p>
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

          @if(session('error'))
              <div class="alert alert-danger alert-dismissible fade show" role="alert">
                  {{ session('error') }}
                  <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
              </div>
          @endif

          <!-- Filter Section -->
          <div class="filter-section">
              <form method="GET" action="{{ route('trainer.assignment.answer.index') }}">
                  <div class="row align-items-end">
                      <div class="col-md-4">
                          <label for="course_id" class="form-label">Filter by Course</label>
                          <select name="course_id" id="course_id" class="form-select">
                              <option value="">All Courses</option>
                              @foreach($courses as $course)
                                  <option value="{{ $course->id }}" {{ request('course_id') == $course->id ? 'selected' : '' }}>
                                      {{ $course->title }}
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

          @if($answers->count() > 0)
              <div class="answers-table-wrapper">
                  <div class="table-responsive">
                      <table class="table">
                      <thead>
                          <tr>
                              <th>Student</th>
                              <th>Assignment</th>
                              <th>Course</th>
                              <th>Submitted At</th>
                              <th>Feedback Status</th>
                              <th>Actions</th>
                          </tr>
                      </thead>
                      <tbody>
                          @foreach($answers as $answer)
                              <tr>
                                  <td>
                                      <strong>{{ $answer->student->first_name ?? 'N/A' }} {{ $answer->student->last_name ?? '' }}</strong>
                                      <br><small class="text-muted">{{ $answer->student->email ?? 'N/A' }}</small>
                                  </td>
                                  <td>
                                      <strong>{{ $answer->assignment->title ?? 'Assignment' }}</strong>
                                      @if($answer->assignment->description)
                                          <br><small class="text-muted">{{ Str::limit($answer->assignment->description, 30) }}</small>
                                      @endif
                                  </td>
                                  <td>{{ $answer->assignment->course->title ?? 'N/A' }}</td>
                                  <td>
                                      {{ \Carbon\Carbon::parse($answer->created_at)->format('M d, Y H:i') }}
                                  </td>
                                  <td>
                                      @if(isset($feedbacks[$answer->id]) && $feedbacks[$answer->id])
                                          <span class="badge bg-success">Feedback Given</span>
                                          <br><small class="text-muted">Mark: {{ $feedbacks[$answer->id]->mark ?? 'N/A' }}</small>
                                      @else
                                          <span class="badge bg-warning">Pending Review</span>
                                      @endif
                                  </td>
                                  <td>
                                      <a href="{{ route('trainer.assignment.answer.view', $answer) }}" class="btn btn-info btn-sm">
                                          <i class="fas fa-eye"></i> View
                                      </a>
                                  </td>
                              </tr>
                          @endforeach
                      </tbody>
                      </table>
                  </div>

                  @if($answers->hasPages())
                  <!-- Pagination -->
                  <div class="pagination-wrapper">
                      <div class="d-flex justify-content-center">
                          {{ $answers->links() }}
                      </div>
                  </div>
                  @endif
              </div>
          @else
              <div class="empty-state-card">
                  <div class="empty-state-icon">
                      <i class="fas fa-clipboard-check"></i>
                  </div>
                  <h5 class="empty-state-title">No Assignment Answers Found</h5>
                  <p class="empty-state-text">No students have submitted assignments yet, or no assignments match your filter criteria.</p>
              </div>
          @endif
        </div>
      </div>
    </div>
  </div>
</div>

@include('frontend.userPanel.trainer.includes.dashboard-script')

@endsection
