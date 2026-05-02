@extends('frontend.master')

@section('title')
Grade Assignment
@endsection

@push('style')
@include('frontend.userPanel.trainer.includes.dashboard-style')
<style>
    .grading-header {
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
        justify-content: space-between;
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

    .student-info {
        background: rgba(59, 130, 246, 0.1);
        border-radius: 15px;
        padding: 20px;
        margin-bottom: 25px;
        border: 1px solid rgba(59, 130, 246, 0.2);
    }

    .info-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
        gap: 15px;
        margin-top: 15px;
    }

    .info-item {
        display: flex;
        flex-direction: column;
    }

    .info-label {
        font-size: 12px;
        font-weight: 600;
        color: #718096;
        text-transform: uppercase;
        letter-spacing: 0.5px;
        margin-bottom: 5px;
    }

    .info-value {
        font-size: 14px;
        font-weight: 500;
        color: #2d3748;
    }

    .submission-content {
        background: rgba(255, 255, 255, 0.8);
        backdrop-filter: blur(10px);
        border-radius: 15px;
        border: 1px solid rgba(145, 68, 255, 0.1);
        padding: 25px;
        margin-bottom: 25px;
    }

    .section-title {
        color: #9144ff;
        font-size: 18px;
        font-weight: 600;
        margin-bottom: 15px;
        display: flex;
        align-items: center;
        gap: 10px;
    }

    .submission-text {
        background: #f8fafc;
        border-radius: 10px;
        padding: 20px;
        border: 1px solid #e2e8f0;
        margin-bottom: 15px;
        line-height: 1.6;
        color: #2d3748;
    }

    .file-info-container {
        background: rgba(248, 250, 252, 0.8);
        border: 1px solid rgba(226, 232, 240, 0.8);
        border-radius: 12px;
        padding: 20px;
    }

    .file-display {
        display: flex;
        align-items: center;
        gap: 15px;
        padding: 15px;
        background: rgba(255, 255, 255, 0.9);
        border-radius: 10px;
        border: 1px solid rgba(226, 232, 240, 0.5);
        transition: all 0.2s ease;
    }

    .file-display:hover {
        box-shadow: 0 2px 8px rgba(145, 68, 255, 0.1);
        border-color: rgba(145, 68, 255, 0.2);
    }

    .file-icon {
        width: 48px;
        height: 48px;
        display: flex;
        align-items: center;
        justify-content: center;
        border-radius: 8px;
        font-size: 20px;
    }

    .file-pdf .file-icon {
        background: rgba(220, 38, 38, 0.1);
        color: #dc2626;
    }

    .file-word .file-icon {
        background: rgba(37, 99, 235, 0.1);
        color: #2563eb;
    }

    .file-excel .file-icon {
        background: rgba(34, 197, 94, 0.1);
        color: #22c55e;
    }

    .file-powerpoint .file-icon {
        background: rgba(249, 115, 22, 0.1);
        color: #f97316;
    }

    .file-image .file-icon {
        background: rgba(168, 85, 247, 0.1);
        color: #a855f7;
    }

    .file-archive .file-icon {
        background: rgba(107, 114, 128, 0.1);
        color: #6b7280;
    }

    .file-video .file-icon {
        background: rgba(239, 68, 68, 0.1);
        color: #ef4444;
    }

    .file-text .file-icon {
        background: rgba(75, 85, 99, 0.1);
        color: #4b5563;
    }

    .file-generic .file-icon {
        background: rgba(145, 68, 255, 0.1);
        color: #9144ff;
    }

    .file-details {
        flex: 1;
        min-width: 0;
    }

    .file-name {
        font-weight: 600;
        color: #1f2937;
        font-size: 16px;
        margin-bottom: 4px;
        word-break: break-word;
    }

    .file-meta {
        display: flex;
        align-items: center;
        gap: 8px;
        font-size: 13px;
        color: #6b7280;
    }

    .file-type {
        font-weight: 500;
    }

    .file-extension {
        background: rgba(145, 68, 255, 0.1);
        color: #9144ff;
        padding: 2px 6px;
        border-radius: 4px;
        font-weight: 500;
        text-transform: uppercase;
    }

    .file-size {
        color: #9ca3af;
    }

    .file-actions {
        display: flex;
        gap: 8px;
        align-items: center;
    }

    .btn-download, .btn-preview {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        padding: 8px 12px;
        border-radius: 6px;
        text-decoration: none;
        font-size: 13px;
        font-weight: 500;
        transition: all 0.2s ease;
        border: 1px solid transparent;
    }

    .btn-download {
        background: rgba(145, 68, 255, 0.1);
        color: #9144ff;
        border-color: rgba(145, 68, 255, 0.2);
    }

    .btn-download:hover {
        background: #9144ff;
        color: white;
        border-color: #9144ff;
    }

    .btn-preview {
        background: rgba(59, 130, 246, 0.1);
        color: #3b82f6;
        border-color: rgba(59, 130, 246, 0.2);
    }

    .btn-preview:hover {
        background: #3b82f6;
        color: white;
        border-color: #3b82f6;
    }

    .grading-form {
        background: rgba(255, 255, 255, 0.8);
        backdrop-filter: blur(10px);
        border-radius: 15px;
        border: 1px solid rgba(145, 68, 255, 0.1);
        padding: 25px;
    }

    .form-group {
        margin-bottom: 20px;
    }

    .form-label {
        font-weight: 600;
        color: #2d3748;
        margin-bottom: 8px;
        display: block;
    }

    .form-control {
        width: 100%;
        padding: 12px 15px;
        border: 2px solid #e2e8f0;
        border-radius: 10px;
        font-size: 14px;
        transition: all 0.2s ease;
        background: rgba(255, 255, 255, 0.9);
    }

    .form-control:focus {
        outline: none;
        border-color: #9144ff;
        box-shadow: 0 0 0 3px rgba(145, 68, 255, 0.1);
    }

    .score-input-wrapper {
        position: relative;
        display: inline-block;
        width: 150px;
    }

    .score-input {
        text-align: center;
        font-weight: 600;
        font-size: 16px;
    }

    .max-score {
        position: absolute;
        right: 15px;
        top: 50%;
        transform: translateY(-50%);
        color: #718096;
        font-weight: 500;
        pointer-events: none;
    }

    .btn-primary {
        background: linear-gradient(135deg, #9144ff, #7c3aed);
        border: none;
        color: white;
        padding: 12px 30px;
        border-radius: 10px;
        font-weight: 600;
        font-size: 14px;
        transition: all 0.2s ease;
        display: inline-flex;
        align-items: center;
        gap: 8px;
    }

    .btn-primary:hover {
        background: linear-gradient(135deg, #7c3aed, #6d28d9);
        transform: translateY(-1px);
        box-shadow: 0 4px 12px rgba(145, 68, 255, 0.3);
    }

    .btn-secondary {
        background: rgba(107, 114, 128, 0.1);
        color: #6b7280;
        border: 1px solid rgba(107, 114, 128, 0.2);
        padding: 12px 30px;
        border-radius: 10px;
        text-decoration: none;
        font-weight: 500;
        display: inline-flex;
        align-items: center;
        gap: 8px;
        transition: all 0.2s ease;
    }

    .btn-secondary:hover {
        background: #6b7280;
        color: white;
        border-color: #6b7280;
    }

    .existing-grade {
        background: rgba(34, 197, 94, 0.1);
        border: 1px solid rgba(34, 197, 94, 0.2);
        border-radius: 10px;
        padding: 15px;
        margin-bottom: 20px;
    }

    .existing-grade-title {
        color: #16a34a;
        font-weight: 600;
        margin-bottom: 10px;
        display: flex;
        align-items: center;
        gap: 8px;
    }

    .existing-score {
        font-size: 18px;
        font-weight: 700;
        color: #16a34a;
    }

    .existing-feedback {
        background: rgba(255, 255, 255, 0.7);
        border-radius: 8px;
        padding: 12px;
        margin-top: 10px;
        color: #2d3748;
        line-height: 1.5;
    }

    .form-actions {
        display: flex;
        gap: 15px;
        justify-content: flex-end;
        margin-top: 25px;
        padding-top: 20px;
        border-top: 1px solid rgba(145, 68, 255, 0.1);
    }

    @media (max-width: 768px) {
        .grading-container {
            padding: 20px;
            margin: 15px;
        }
        
        .page-header {
            flex-direction: column;
            align-items: flex-start;
            gap: 15px;
        }
        
        .info-grid {
            grid-template-columns: 1fr;
        }
        
        .form-actions {
            flex-direction: column;
        }
        
        .btn-primary, .btn-secondary {
            justify-content: center;
        }

        .file-display {
            flex-direction: column;
            align-items: flex-start;
            gap: 12px;
        }

        .file-icon {
            width: 40px;
            height: 40px;
            font-size: 18px;
        }

        .file-meta {
            flex-wrap: wrap;
        }

        .file-actions {
            width: 100%;
            justify-content: space-between;
        }

        .btn-download, .btn-preview {
            flex: 1;
            justify-content: center;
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


          <div class="grading-header">
            <div class="d-flex justify-content-between align-items-center">
              <div>
                <h1 class="page-title mb-2">Grade Assignment</h1>
                <p class="text-muted mb-0">Review submission and assign grade</p>
              </div>
              <a href="{{ route('trainer.assignment.submissions', $assignment->id) }}" class="btn-secondary">
                <i class="fas fa-arrow-left"></i>
                Back to Submissions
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
              <h2 class="section-title">
                  <i class="fas fa-file-alt"></i>
                  Assignment Details
              </h2>
              <div class="info-grid">
                  <div class="info-item">
                      <div class="info-label">Assignment Title</div>
                      <div class="info-value">{{ $assignment->title ?? 'Untitled Assignment' }}</div>
                  </div>
                  <div class="info-item">
                      <div class="info-label">Course</div>
                      <div class="info-value">{{ $assignment->course->title ?? 'N/A' }}</div>
                  </div>
                  <div class="info-item">
                      <div class="info-label">Due Date</div>
                      <div class="info-value">{{ $assignment->deadline ? \Carbon\Carbon::parse($assignment->deadline)->format('M j, Y') : 'No deadline' }}</div>
                  </div>
                  <div class="info-item">
                      <div class="info-label">Total Points</div>
                      <div class="info-value">{{ $assignment->mark }} points</div>
                  </div>
              </div>
          </div>

          <!-- Student Information -->
          <div class="student-info">
              <h2 class="section-title">
                  <i class="fas fa-user"></i>
                  Student Information
              </h2>
              <div class="info-grid">
                  <div class="info-item">
                      <div class="info-label">Student Name</div>
                      <div class="info-value">
                          @if($student && $student->name)
                              {{ $student->name }}
                          @elseif($submission && $submission->student && $submission->student->name)
                              {{ $submission->student->name }}
                          @else
                              Student Information Unavailable
                          @endif
                      </div>
                  </div>
                  <div class="info-item">
                      <div class="info-label">Email</div>
                      <div class="info-value">
                          @if($student && $student->email)
                              {{ $student->email }}
                          @elseif($submission && $submission->student && $submission->student->email)
                              {{ $submission->student->email }}
                          @else
                              Email Unavailable
                          @endif
                      </div>
                  </div>
                  <div class="info-item">
                      <div class="info-label">Submission Date</div>
                      <div class="info-value">{{ $submission->created_at->format('M j, Y g:i A') }}</div>
                  </div>
              </div>
          </div>

          <!-- Submission Content -->
          <div class="submission-content">
              <h2 class="section-title">
                  <i class="fas fa-file-text"></i>
                  Student Submission
              </h2>

              @php
                  // Check if the answer field contains a file URL or text
                  $isFileSubmission = $submission->answer && (
                      filter_var($submission->answer, FILTER_VALIDATE_URL) ||
                      preg_match('/\.(pdf|doc|docx|txt|zip|rar|jpg|jpeg|png|gif|bmp|xls|xlsx|ppt|pptx)$/i', $submission->answer)
                  );
              @endphp

              @if($submission->answer && !$isFileSubmission)
                  <div class="submission-text">
                      {!! nl2br(e($submission->answer)) !!}
                  </div>
              @endif

              @if($isFileSubmission)
                  <div class="mb-3">
                      <strong>Attached File:</strong>
                      <div class="file-info-container mt-2">
                          @php
                              // Handle both full URLs and filenames - use answer field
                              $fileUrl = $submission->answer;
                              if (filter_var($fileUrl, FILTER_VALIDATE_URL)) {
                                  // It's a full URL, extract filename
                                  $fileName = basename(parse_url($fileUrl, PHP_URL_PATH));
                                  $actualFilePath = public_path('images/assignment/submits/' . $fileName);
                              } else {
                                  // It's just a filename
                                  $fileName = $submission->answer;
                                  $actualFilePath = public_path('images/assignment/submits/' . $fileName);
                                  $fileUrl = asset('images/assignment/submits/' . $fileName);
                              }

                              $fileExtension = strtolower(pathinfo($fileName, PATHINFO_EXTENSION));
                              $fileNameWithoutExt = pathinfo($fileName, PATHINFO_FILENAME);
                              $fileSize = '';

                              if (file_exists($actualFilePath)) {
                                  $fileSize = ' (' . number_format(filesize($actualFilePath) / 1024, 1) . ' KB)';
                              }

                              // Determine file type and icon
                              $fileIcon = 'fas fa-file';
                              $fileTypeLabel = 'File';
                              $fileTypeClass = 'file-generic';

                              switch($fileExtension) {
                                  case 'pdf':
                                      $fileIcon = 'fas fa-file-pdf';
                                      $fileTypeLabel = 'PDF Document';
                                      $fileTypeClass = 'file-pdf';
                                      break;
                                  case 'doc':
                                  case 'docx':
                                      $fileIcon = 'fas fa-file-word';
                                      $fileTypeLabel = 'Word Document';
                                      $fileTypeClass = 'file-word';
                                      break;
                                  case 'xls':
                                  case 'xlsx':
                                      $fileIcon = 'fas fa-file-excel';
                                      $fileTypeLabel = 'Excel Spreadsheet';
                                      $fileTypeClass = 'file-excel';
                                      break;
                                  case 'ppt':
                                  case 'pptx':
                                      $fileIcon = 'fas fa-file-powerpoint';
                                      $fileTypeLabel = 'PowerPoint Presentation';
                                      $fileTypeClass = 'file-powerpoint';
                                      break;
                                  case 'txt':
                                      $fileIcon = 'fas fa-file-alt';
                                      $fileTypeLabel = 'Text File';
                                      $fileTypeClass = 'file-text';
                                      break;
                                  case 'jpg':
                                  case 'jpeg':
                                  case 'png':
                                  case 'gif':
                                  case 'bmp':
                                      $fileIcon = 'fas fa-file-image';
                                      $fileTypeLabel = 'Image File';
                                      $fileTypeClass = 'file-image';
                                      break;
                                  case 'zip':
                                  case 'rar':
                                  case '7z':
                                      $fileIcon = 'fas fa-file-archive';
                                      $fileTypeLabel = 'Archive File';
                                      $fileTypeClass = 'file-archive';
                                      break;
                                  case 'mp4':
                                  case 'avi':
                                  case 'mov':
                                  case 'wmv':
                                      $fileIcon = 'fas fa-file-video';
                                      $fileTypeLabel = 'Video File';
                                      $fileTypeClass = 'file-video';
                                      break;
                                  default:
                                      $fileIcon = 'fas fa-file';
                                      $fileTypeLabel = strtoupper($fileExtension) . ' File';
                                      $fileTypeClass = 'file-generic';
                              }
                          @endphp

                          <div class="file-display {{ $fileTypeClass }}">
                              <div class="file-icon">
                                  <i class="{{ $fileIcon }}"></i>
                              </div>
                              <div class="file-details">
                                  <div class="file-name">{{ $fileNameWithoutExt }}</div>
                                  <div class="file-meta">
                                      <span class="file-type">{{ $fileTypeLabel }}</span>
                                      <span class="file-extension">.{{ $fileExtension }}</span>
                                      @if($fileSize)
                                          <span class="file-size">{{ $fileSize }}</span>
                                      @endif
                                  </div>
                              </div>
                              <div class="file-actions">
                                  <a href="{{ $fileUrl }}"
                                     target="_blank" class="btn-download" title="Download File">
                                      <i class="fas fa-download"></i>
                                      Download
                                  </a>
                                  @if(in_array($fileExtension, ['jpg', 'jpeg', 'png', 'gif', 'bmp', 'pdf']))
                                      <a href="{{ $fileUrl }}"
                                         target="_blank" class="btn-preview" title="Preview File">
                                          <i class="fas fa-eye"></i>
                                          Preview
                                      </a>
                                  @endif
                              </div>
                          </div>
                      </div>
                  </div>
              @endif
          </div>

          <!-- Existing Grade (if any) -->
          @if($existingGrade)
              <div class="existing-grade">
                  <div class="existing-grade-title">
                      <i class="fas fa-check-circle"></i>
                      Current Grade
                  </div>
                  <div class="existing-score">{{ $existingGrade->mark }}/{{ $assignment->mark }} points</div>
                  @if($existingGrade->feedback)
                      <div class="existing-feedback">
                          <strong>Feedback:</strong><br>
                          {!! nl2br(e($existingGrade->feedback)) !!}
                      </div>
                  @endif
                  <small class="text-muted">
                      Graded on {{ $existingGrade->created_at->format('M j, Y g:i A') }}
                  </small>
              </div>
          @endif

          <!-- Grading Form -->
          <div class="grading-form">
              <h2 class="section-title">
                  <i class="fas fa-star"></i>
                  {{ $existingGrade ? 'Update Grade' : 'Assign Grade' }}
              </h2>

              <form method="POST" action="{{ route('trainer.assignment.store-grade', [$assignment->id ?? 0, ($student && $student->id) ? $student->id : ($submission && $submission->student ? $submission->student->id : 0)]) }}">
                  @csrf

                  <div class="form-group">
                      <label for="mark" class="form-label">Score *</label>
                      <div class="score-input-wrapper">
                          <input type="number"
                                 id="mark"
                                 name="mark"
                                 class="form-control score-input"
                                 min="0"
                                 max="{{ $assignment->mark }}"
                                 step="0.1"
                                 value="{{ old('mark', $existingGrade->mark ?? '') }}"
                                 required>
                          <span class="max-score">/ {{ $assignment->mark }}</span>
                      </div>
                      @error('mark')
                          <div class="text-danger mt-1">{{ $message }}</div>
                      @enderror
                  </div>

                  <div class="form-group">
                      <label for="feedback" class="form-label">Feedback (Optional)</label>
                      <textarea id="feedback"
                                name="feedback"
                                class="form-control"
                                rows="4"
                                placeholder="Provide constructive feedback to help the student improve...">{{ old('feedback', $existingGrade->feedback ?? '') }}</textarea>
                      @error('feedback')
                          <div class="text-danger mt-1">{{ $message }}</div>
                      @enderror
                  </div>

                  <div class="form-actions">
                      <a href="{{ route('trainer.assignment.submissions', $assignment->id) }}" class="btn-secondary">
                          <i class="fas fa-times"></i>
                          Cancel
                      </a>
                      <button type="submit" class="btn-primary">
                          <i class="fas fa-save"></i>
                          {{ $existingGrade ? 'Update Grade' : 'Save Grade' }}
                      </button>
                  </div>
              </form>
          </div>
        </div>
      </div>
    </div>
  </div>
</div>

@push('script')
@include('frontend.userPanel.trainer.includes.dashboard-script')
@endpush
@endsection
