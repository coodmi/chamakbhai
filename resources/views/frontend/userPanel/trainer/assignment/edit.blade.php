@extends('frontend.master')

@section('title')
Edit Assignment
@endsection

@push('style')
@include('frontend.userPanel.trainer.includes.dashboard-style')
<style>
    /* Assignment edit-specific styles */
    .assignment-header {
        background: rgba(255, 255, 255, 0.95);
        backdrop-filter: blur(15px);
        border: 1px solid rgba(145, 68, 255, 0.1);
        border-radius: 16px;
        padding: 25px 30px;
        margin-bottom: 25px;
        box-shadow: 0 4px 16px rgba(145, 68, 255, 0.08);
    }

    .form-section {
        background: rgba(255, 255, 255, 0.9);
        border: 1px solid rgba(145, 68, 255, 0.1);
        border-radius: 12px;
        padding: 30px;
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
          <div class="assignment-header">
              <div class="d-flex justify-content-between align-items-center flex-wrap gap-3">
                  <div>
                      <h1 class="page-title mb-2">Edit Assignment</h1>
                      <p class="text-muted mb-0">Update assignment details and settings</p>
                  </div>
                  <a href="{{ route('trainer.assignment.index') }}" class="btn-secondary">
                      <i class="fas fa-arrow-left"></i>
                      Back to Assignments
                  </a>
              </div>
          </div>

          @if($errors->any())
              <div class="alert alert-danger">
                  <ul class="mb-0">
                      @foreach($errors->all() as $error)
                          <li>{{ $error }}</li>
                      @endforeach
                  </ul>
              </div>
          @endif

          <div class="form-section">
              <form method="POST" action="{{ route('trainer.assignment.update', $assignment) }}" enctype="multipart/form-data">
                  @csrf
                  @method('PUT')

                  <div class="row">
                      <div class="col-md-6 mb-3">
                          <label for="course_id" class="form-label">Course <span class="text-danger">*</span></label>
                          <select name="course_id" id="course_id" class="form-select" required>
                              <option value="">Select Course</option>
                              @foreach($courses as $course)
                                  <option value="{{ $course->id }}" {{ (old('course_id', $assignment->course_id) == $course->id) ? 'selected' : '' }}>
                                      {{ $course->title }}
                                  </option>
                              @endforeach
                          </select>
                      </div>

                      <div class="col-md-6 mb-3">
                          <label for="title" class="form-label">Assignment Title <span class="text-danger">*</span></label>
                          <input type="text" name="title" id="title" class="form-control" value="{{ old('title', $assignment->title) }}" required>
                      </div>
                  </div>

                  <div class="mb-3">
                      <label for="description" class="form-label">Description</label>
                      <textarea name="description" id="description" class="form-control" rows="4">{{ old('description', $assignment->description) }}</textarea>
                  </div>

                  <div class="mb-3">
                      <label for="content" class="form-label">Assignment Content <span class="text-danger">*</span></label>
                      <textarea name="content" id="content" class="form-control" rows="6" required>{{ old('content', $assignment->content) }}</textarea>
                  </div>

                  <div class="row">
                      <div class="col-md-6 mb-3">
                          <label for="deadline" class="form-label">Due Date</label>
                          <input type="datetime-local" name="deadline" id="deadline" class="form-control"
                                 value="{{ old('deadline', $assignment->deadline ? \Carbon\Carbon::parse($assignment->deadline)->format('Y-m-d\TH:i') : '') }}">
                      </div>

                      <div class="col-md-6 mb-3">
                          <label for="mark" class="form-label">Maximum Marks</label>
                          <input type="number" name="mark" id="mark" class="form-control"
                                 value="{{ old('mark', $assignment->mark ?? 100) }}" min="1">
                      </div>
                  </div>

                  <div class="mb-3">
                      <label for="file" class="form-label">Attachment (Optional)</label>
                      @if($assignment->file)
                          <div class="mb-2">
                              <small class="text-muted">Current file:
                                  <a href="{{ asset($assignment->file) }}" target="_blank">{{ basename($assignment->file) }}</a>
                              </small>
                          </div>
                      @endif
                      <input type="file" name="file" id="file" class="form-control" accept=".pdf,.doc,.docx,.ppt,.pptx">
                      <small class="text-muted">Supported formats: PDF, DOC, DOCX, PPT, PPTX. Leave empty to keep current file.</small>
                  </div>

                  <div class="mb-3">
                      <div class="form-check">
                          <input type="checkbox" name="is_active" id="is_active" class="form-check-input" value="1"
                                 {{ old('is_active', $assignment->is_active) ? 'checked' : '' }}>
                          <label for="is_active" class="form-check-label">Active</label>
                      </div>
                  </div>

                  <div class="d-flex gap-2">
                      <button type="submit" class="btn-primary">
                          <i class="fas fa-save"></i> Update Assignment
                      </button>
                      <a href="{{ route('trainer.assignment.index') }}" class="btn-secondary">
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
