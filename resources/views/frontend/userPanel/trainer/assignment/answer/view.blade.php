@extends('frontend.master')

@section('title')
View Assignment Answer
@endsection

@push('style')
@include('frontend.userPanel.trainer.includes.dashboard-style')
<style>
    /* Assignment answer view-specific styles */
    .answer-header {
        background: rgba(255, 255, 255, 0.95);
        backdrop-filter: blur(15px);
        border: 1px solid rgba(145, 68, 255, 0.1);
        border-radius: 16px;
        padding: 25px 30px;
        margin-bottom: 25px;
        box-shadow: 0 4px 16px rgba(145, 68, 255, 0.08);
    }

    .info-card {
        background: rgba(255, 255, 255, 0.9);
        border: 1px solid rgba(145, 68, 255, 0.1);
        border-radius: 12px;
        padding: 25px;
        margin-bottom: 25px;
        box-shadow: 0 2px 8px rgba(145, 68, 255, 0.1);
    }

    .info-card h5 {
        color: var(--text-primary);
        font-weight: 600;
        margin-bottom: 15px;
        border-bottom: 2px solid var(--primary-light);
        padding-bottom: 10px;
    }

    .answer-content {
        background: #f8f9fa;
        border: 1px solid #e9ecef;
        border-radius: 8px;
        padding: 20px;
        margin: 15px 0;
        white-space: pre-wrap;
        word-wrap: break-word;
    }

    .form-section {
        background: rgba(255, 255, 255, 0.9);
        border: 1px solid rgba(145, 68, 255, 0.1);
        border-radius: 12px;
        padding: 25px;
        box-shadow: 0 2px 8px rgba(145, 68, 255, 0.1);
    }

    .form-label {
        color: var(--text-primary);
        font-weight: 600;
        margin-bottom: 8px;
    }

    .form-control, .form-select {
        border: 2px solid rgba(145, 68, 255, 0.2);
        border-radius: 8px;
        padding: 12px 16px;
        transition: all 0.3s ease;
    }

    .form-control:focus, .form-select:focus {
        border-color: var(--primary-color);
        box-shadow: 0 0 0 0.2rem rgba(145, 68, 255, 0.25);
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
          <div class="answer-header">
              <div class="d-flex justify-content-between align-items-center flex-wrap gap-3">
                  <div>
                      <h1 class="page-title mb-2">View Assignment Answer</h1>
                      <p class="text-muted mb-0">Review student submission and provide feedback</p>
                  </div>
                  <a href="{{ route('trainer.assignment.answer.index') }}" class="btn-secondary">
                      <i class="fas fa-arrow-left"></i>
                      Back to Answers
                  </a>
              </div>
          </div>

          @if(session('success'))
              <div class="alert alert-success alert-dismissible fade show" role="alert">
                  {{ session('success') }}
                  <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
              </div>
          @endif

          <!-- Assignment Information -->
          <div class="info-card">
              <h5><i class="fas fa-clipboard-list"></i> Assignment Information</h5>
              <div class="row">
                  <div class="col-md-6">
                      <p><strong>Title:</strong> {{ $answer->assignment->title ?? 'N/A' }}</p>
                      <p><strong>Course:</strong> {{ $answer->assignment->course->title ?? 'N/A' }}</p>
                      <p><strong>Due Date:</strong>
                          @if($answer->assignment->due_date)
                              {{ \Carbon\Carbon::parse($answer->assignment->due_date)->format('M d, Y H:i') }}
                          @else
                              No due date
                          @endif
                      </p>
                  </div>
                  <div class="col-md-6">
                      <p><strong>Max Marks:</strong> {{ $answer->assignment->max_marks ?? 'N/A' }}</p>
                      <p><strong>Assignment Content:</strong></p>
                      <div class="answer-content">{{ $answer->assignment->content ?? 'No content available' }}</div>
                  </div>
              </div>
          </div>

          <!-- Student Information -->
          <div class="info-card">
              <h5><i class="fas fa-user-graduate"></i> Student Information</h5>
              <div class="row">
                  <div class="col-md-6">
                      <p><strong>Name:</strong> {{ $answer->student->first_name ?? 'N/A' }} {{ $answer->student->last_name ?? '' }}</p>
                      <p><strong>Email:</strong> {{ $answer->student->email ?? 'N/A' }}</p>
                  </div>
                  <div class="col-md-6">
                      <p><strong>Submitted At:</strong> {{ \Carbon\Carbon::parse($answer->created_at)->format('M d, Y H:i') }}</p>
                      <p><strong>Status:</strong>
                          @if($feedback)
                              <span class="badge bg-success">Feedback Given</span>
                          @else
                              <span class="badge bg-warning">Pending Review</span>
                          @endif
                      </p>
                  </div>
              </div>
          </div>

          <!-- Student Answer -->
          <div class="info-card">
              <h5><i class="fas fa-file-alt"></i> Student Answer</h5>
              <div class="answer-content">{{ $answer->answer ?? 'No answer provided' }}</div>

              @if($answer->attachment)
                  <div class="mt-3">
                      <strong>Attachment:</strong>
                      <a href="{{ asset($answer->attachment) }}" target="_blank" class="btn btn-outline-primary btn-sm ms-2">
                          <i class="fas fa-download"></i> Download Attachment
                      </a>
                  </div>
              @endif
          </div>

          <!-- Feedback Section -->
          <div class="form-section">
              <h5><i class="fas fa-comment-alt"></i> Provide Feedback</h5>

              @if($feedback)
                  <div class="alert alert-info">
                      <strong>Existing Feedback:</strong><br>
                      <strong>Mark:</strong> {{ $feedback->mark }}<br>
                      <strong>Feedback:</strong> {{ $feedback->feedback }}
                  </div>
              @endif

              <form method="POST" action="{{ route('trainer.assignment.answer.feedback') }}">
                  @csrf
                  <input type="hidden" name="assignment_id" value="{{ $answer->assignment_id }}">
                  <input type="hidden" name="student_id" value="{{ $answer->student_id }}">

                  <div class="row">
                      <div class="col-md-3 mb-3">
                          <label for="mark" class="form-label">Mark <span class="text-danger">*</span></label>
                          <input type="number" name="mark" id="mark" class="form-control"
                                 value="{{ $feedback->mark ?? '' }}"
                                 max="{{ $answer->assignment->max_marks ?? 100 }}"
                                 min="0" required>
                          <small class="text-muted">Max: {{ $answer->assignment->max_marks ?? 100 }}</small>
                      </div>
                  </div>

                  <div class="mb-3">
                      <label for="feedback" class="form-label">Feedback <span class="text-danger">*</span></label>
                      <textarea name="feedback" id="feedback" class="form-control" rows="5" required>{{ $feedback->feedback ?? '' }}</textarea>
                  </div>

                  <div class="d-flex gap-2">
                      <button type="submit" class="btn-primary">
                          <i class="fas fa-save"></i> {{ $feedback ? 'Update Feedback' : 'Save Feedback' }}
                      </button>
                      <a href="{{ route('trainer.assignment.answer.index') }}" class="btn-secondary">
                          <i class="fas fa-times"></i> Cancel
                      </a>
                  </div>
              </form>
          </div>
        </div>
      </div>
    </div>
  </div>
</div>

@include('frontend.userPanel.trainer.includes.dashboard-script')

@endsection
