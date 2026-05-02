@extends('frontend.master')

@section('title')
View Lesson
@endsection

@push('style')
@include('frontend.userPanel.trainer.includes.dashboard-style')
<style>
    /* Simple view styling */
    .lesson-card {
        background: white;
        border: 1px solid #e5e7eb;
        border-radius: 12px;
        padding: 30px;
        box-shadow: 0 1px 3px rgba(0, 0, 0, 0.1);
        margin-bottom: 25px;
    }

    .lesson-header {
        background: white;
        border: 1px solid #e5e7eb;
        border-radius: 12px;
        padding: 25px 30px;
        margin-bottom: 25px;
        box-shadow: 0 1px 3px rgba(0, 0, 0, 0.1);
    }

    .lesson-title {
        color: #111827;
        font-size: 2rem;
        font-weight: 700;
        margin-bottom: 10px;
    }

    .lesson-meta {
        display: flex;
        flex-wrap: wrap;
        gap: 15px;
        margin-bottom: 20px;
    }

    .meta-item {
        display: flex;
        align-items: center;
        gap: 8px;
        color: #6b7280;
        font-size: 14px;
    }

    .meta-icon {
        color: #3b82f6;
        font-size: 16px;
    }

    .status-badge {
        padding: 6px 12px;
        border-radius: 6px;
        font-size: 12px;
        font-weight: 600;
        text-transform: uppercase;
        letter-spacing: 0.5px;
    }

    .status-active {
        background: #ecfdf5;
        color: #065f46;
    }

    .status-inactive {
        background: #fef2f2;
        color: #dc2626;
    }

    .status-locked {
        background: #fef3c7;
        color: #d97706;
    }

    .status-free {
        background: #ecfdf5;
        color: #065f46;
    }

    .section-title {
        color: #111827;
        font-size: 18px;
        font-weight: 600;
        margin-bottom: 15px;
        padding-bottom: 8px;
        border-bottom: 1px solid #e5e7eb;
    }

    .lesson-description {
        color: #374151;
        font-size: 16px;
        line-height: 1.6;
        margin-bottom: 20px;
    }

    .video-container {
        position: relative;
        width: 100%;
        height: 0;
        padding-bottom: 56.25%; /* 16:9 aspect ratio */
        margin-bottom: 20px;
        border-radius: 8px;
        overflow: hidden;
        box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
    }

    .video-container iframe {
        position: absolute;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        border: none;
    }

    .topics-list {
        list-style: none;
        padding: 0;
        margin: 0;
    }

    .topic-item {
        background: #f9fafb;
        border: 1px solid #e5e7eb;
        border-radius: 8px;
        padding: 12px 16px;
        margin-bottom: 8px;
        display: flex;
        align-items: center;
        gap: 10px;
    }

    .topic-item:last-child {
        margin-bottom: 0;
    }

    .topic-icon {
        color: #3b82f6;
        font-size: 14px;
    }

    .topic-text {
        color: #374151;
        font-size: 14px;
        font-weight: 500;
    }

    .action-buttons {
        display: flex;
        gap: 12px;
        flex-wrap: wrap;
    }

    .btn-action {
        padding: 10px 20px;
        border-radius: 8px;
        border: 1px solid transparent;
        font-size: 14px;
        font-weight: 600;
        text-decoration: none;
        display: inline-flex;
        align-items: center;
        gap: 8px;
        transition: all 0.2s ease;
    }

    .btn-edit {
        background: #f0f9ff;
        color: #0369a1;
        border-color: #e0f2fe;
    }

    .btn-edit:hover {
        background: #0369a1;
        color: white;
        border-color: #0369a1;
        text-decoration: none;
    }

    .btn-back {
        background: #f3f4f6;
        color: #374151;
        border-color: #d1d5db;
    }

    .btn-back:hover {
        background: #e5e7eb;
        color: #374151;
        text-decoration: none;
    }

    .btn-delete {
        background: #fef2f2;
        color: #dc2626;
        border-color: #fecaca;
    }

    .btn-delete:hover {
        background: #dc2626;
        color: white;
        border-color: #dc2626;
    }

    .course-badge {
        background: #e0e7ff;
        color: #3730a3;
        padding: 6px 12px;
        border-radius: 6px;
        font-size: 14px;
        font-weight: 500;
        display: inline-block;
    }

    .module-badge {
        background: #dbeafe;
        color: #1e40af;
        padding: 6px 12px;
        border-radius: 6px;
        font-size: 14px;
        font-weight: 500;
        display: inline-block;
    }

    .day-badge {
        background: #ecfdf5;
        color: #065f46;
        padding: 6px 12px;
        border-radius: 6px;
        font-size: 14px;
        font-weight: 500;
        display: inline-block;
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
          <div class="lesson-header">
              <div class="d-flex justify-content-between align-items-start flex-wrap gap-3">
                  <div class="flex-grow-1">
                      <h1 class="lesson-title">{{ $lesson->topics->first()->topic_name ?? 'No Topic' }}</h1>
                      <div class="lesson-meta">
                          <div class="meta-item">
                              <i class="fas fa-book meta-icon"></i>
                              <span class="course-badge">{{ $lesson->course->title }}</span>
                          </div>
                          <div class="meta-item">
                              <i class="fas fa-layer-group meta-icon"></i>
                              <span class="module-badge">Module {{ $lesson->module_number }}</span>
                          </div>
                          <div class="meta-item">
                              <i class="fas fa-calendar-day meta-icon"></i>
                              <span class="day-badge">Day {{ $lesson->day_number }}</span>
                          </div>
                          @if($lesson->duration_minutes)
                              <div class="meta-item">
                                  <i class="fas fa-clock meta-icon"></i>
                                  <span>{{ $lesson->duration_minutes }} minutes</span>
                              </div>
                          @endif
                      </div>
                      <div class="d-flex gap-2 mt-3">
                          @if($lesson->is_active)
                              <span class="status-badge status-active">Active</span>
                          @else
                              <span class="status-badge status-inactive">Inactive</span>
                          @endif
                          @if($lesson->is_locked)
                              <span class="status-badge status-locked">Locked</span>
                          @else
                              <span class="status-badge status-free">Free</span>
                          @endif
                      </div>
                  </div>
                  <div class="action-buttons">
                      <a href="{{ route('trainer.lessons.index') }}" class="btn-action btn-back">
                          <i class="fas fa-arrow-left"></i>
                          Back to Lessons
                      </a>
                      <a href="{{ route('trainer.lessons.edit', $lesson) }}" class="btn-action btn-edit">
                          <i class="fas fa-edit"></i>
                          Edit Lesson
                      </a>
                      <button type="button" class="btn-action btn-delete" onclick="deleteLesson({{ $lesson->id }})">
                          <i class="fas fa-trash"></i>
                          Delete
                      </button>
                  </div>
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

          <div class="row">
              <div class="col-md-8">
                  <div class="lesson-card">
                      <h5 class="section-title">Lesson Description</h5>
                      <div class="lesson-description">
                          {!! $lesson->short_description !!}
                      </div>

                      @if($lesson->video)
                          <h5 class="section-title">Lesson Video</h5>
                          <div class="video-container">
                              <iframe src="{{ $lesson->video }}"
                                      title="{{ $lesson->topics->first()->topic_name ?? 'Lesson Video' }}"
                                      allowfullscreen>
                              </iframe>
                          </div>
                      @endif
                  </div>
              </div>

              <div class="col-md-4">
                  <div class="lesson-card">
                      <h5 class="section-title">Lesson Topics</h5>
                      @if($lesson->topics && $lesson->topics->count() > 0)
                          <ul class="topics-list">
                              @foreach($lesson->topics as $topic)
                                  <li class="topic-item">
                                      <i class="fas fa-check-circle topic-icon"></i>
                                      <span class="topic-text">{{ $topic->topic_name }}</span>
                                  </li>
                              @endforeach
                          </ul>
                      @else
                          <p class="text-muted">No topics defined for this lesson.</p>
                      @endif
                  </div>
              </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</div>

<!-- Delete Confirmation Modal -->
<div class="modal fade" id="deleteModal" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">
                    <i class="fas fa-exclamation-triangle text-warning me-2"></i>
                    Confirm Delete
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <p class="mb-0">Are you sure you want to delete this lesson? This action cannot be undone and will permanently remove the lesson and all its topics.</p>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                <form id="deleteForm" method="POST" style="display: inline;">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-danger">
                        <i class="fas fa-trash me-1"></i>
                        Delete Lesson
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>

@include('frontend.userPanel.trainer.includes.dashboard-script')

@push('script')
<script>
function deleteLesson(lessonId) {
    const form = document.getElementById('deleteForm');
    form.action = `/trainer-lessons/${lessonId}`;
    new bootstrap.Modal(document.getElementById('deleteModal')).show();
}
</script>
@endpush

@endsection
