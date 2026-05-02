@extends('frontend.master')

@section('title')
Course Lessons
@endsection

@push('style')
@include('frontend.userPanel.trainer.includes.dashboard-style')
<style>
    /* Additional styles for lessons page */
    .lessons-header {
        background: rgba(255, 255, 255, 0.95);
        backdrop-filter: blur(15px);
        border: 1px solid rgba(145, 68, 255, 0.1);
        border-radius: 16px;
        padding: 25px 30px;
        margin-bottom: 25px;
        box-shadow: 0 4px 16px rgba(145, 68, 255, 0.08);
    }

    .lessons-table-wrapper {
        background: rgba(255, 255, 255, 0.98);
        border: 1px solid #e5e7eb;
        border-radius: 12px;
        overflow: hidden;
        box-shadow: 0 1px 3px rgba(0, 0, 0, 0.1);
    }

    .table-responsive {
        border-radius: 12px;
        overflow: hidden;
    }

    .table {
        margin-bottom: 0;
        background: transparent;
        border-collapse: separate;
        border-spacing: 0;
    }

    .table thead th {
        background: #f8fafc;
        color: #374151;
        font-weight: 600;
        border: none;
        border-bottom: 1px solid #e5e7eb;
        padding: 16px 15px;
        font-size: 13px;
        text-transform: uppercase;
        letter-spacing: 0.5px;
    }

    .table tbody td {
        padding: 16px 15px;
        border-bottom: 1px solid #f3f4f6;
        vertical-align: middle;
        background: white;
        color: #374151;
    }

    .table tbody tr:hover td {
        background: #f9fafb;
        transition: all 0.2s ease;
    }

    .table tbody tr:last-child td {
        border-bottom: none;
    }

    .lesson-title {
        font-weight: 600;
        color: #111827;
        margin-bottom: 4px;
        font-size: 15px;
    }

    .lesson-description {
        color: #6b7280;
        font-size: 12px;
        line-height: 1.4;
    }

    .course-badge {
        background: #e0e7ff;
        color: #3730a3;
        padding: 4px 10px;
        border-radius: 6px;
        font-size: 11px;
        font-weight: 500;
        display: inline-block;
    }

    .module-badge {
        background: #dbeafe;
        color: #1e40af;
        padding: 4px 10px;
        border-radius: 6px;
        font-size: 11px;
        font-weight: 500;
        display: inline-block;
    }

    .day-badge {
        background: #ecfdf5;
        color: #065f46;
        padding: 4px 10px;
        border-radius: 6px;
        font-size: 11px;
        font-weight: 500;
        display: inline-block;
    }

    .status-badges {
        display: flex;
        flex-direction: column;
        gap: 4px;
    }

    .status-active {
        background: #ecfdf5;
        color: #065f46;
        padding: 3px 8px;
        border-radius: 4px;
        font-size: 10px;
        font-weight: 500;
    }

    .status-inactive {
        background: #fef2f2;
        color: #dc2626;
        padding: 3px 8px;
        border-radius: 4px;
        font-size: 10px;
        font-weight: 500;
    }

    .status-locked {
        background: #fef3c7;
        color: #d97706;
        padding: 3px 8px;
        border-radius: 4px;
        font-size: 10px;
        font-weight: 500;
    }

    .status-free {
        background: #ecfdf5;
        color: #065f46;
        padding: 3px 8px;
        border-radius: 4px;
        font-size: 10px;
        font-weight: 500;
    }

    .duration-text {
        color: #6b7280;
        font-size: 13px;
        font-weight: 500;
    }

    .action-buttons {
        display: flex;
        gap: 6px;
        align-items: center;
    }

    .btn-action {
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

    .btn-view {
        background: #f0f9ff;
        color: #0369a1;
        border-color: #e0f2fe;
    }

    .btn-view:hover {
        background: #0369a1;
        color: white;
        border-color: #0369a1;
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

    .pagination-wrapper {
        padding: 20px 30px;
        background: #f9fafb;
        border-top: 1px solid #e5e7eb;
    }

    .empty-state-card {
        background: white;
        border: 1px solid #e5e7eb;
        border-radius: 12px;
        padding: 60px 30px;
        text-align: center;
        box-shadow: 0 1px 3px rgba(0, 0, 0, 0.1);
    }

    .empty-state-icon {
        font-size: 4rem;
        color: #9ca3af;
        margin-bottom: 20px;
    }

    .empty-state-title {
        color: #111827;
        font-size: 1.5rem;
        font-weight: 600;
        margin-bottom: 10px;
    }

    .empty-state-text {
        color: #6b7280;
        margin-bottom: 30px;
        font-size: 16px;
    }

    /* Modal styling */
    .modal-content {
        border: 1px solid #e5e7eb;
        border-radius: 12px;
        box-shadow: 0 10px 25px rgba(0, 0, 0, 0.15);
        background: white;
    }

    .modal-header {
        border-bottom: 1px solid #e5e7eb;
        padding: 20px 25px;
    }

    .modal-title {
        color: #111827;
        font-weight: 600;
    }

    .modal-body {
        padding: 25px;
        color: #6b7280;
    }

    .modal-footer {
        border-top: 1px solid #e5e7eb;
        padding: 20px 25px;
    }

    .btn-modal-cancel {
        background: #f3f4f6;
        border: 1px solid #d1d5db;
        padding: 10px 20px;
        border-radius: 8px;
        color: #374151;
        font-weight: 500;
    }

    .btn-modal-cancel:hover {
        background: #e5e7eb;
        color: #374151;
    }

    .btn-modal-delete {
        background: #dc2626;
        border: 1px solid #dc2626;
        padding: 10px 20px;
        border-radius: 8px;
        color: white;
        font-weight: 500;
    }

    .btn-modal-delete:hover {
        background: #b91c1c;
        border-color: #b91c1c;
        color: white;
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
          <div class="lessons-header">
              <div class="d-flex justify-content-between align-items-center flex-wrap gap-3">
                  <div>
                      <h1 class="page-title mb-2">Course Lessons</h1>
                      <p class="text-muted mb-0">Manage and organize your course lessons</p>
                  </div>
                  <a href="{{ route('trainer.lessons.create') }}" class="btn-primary">
                      <i class="fas fa-plus"></i>
                      Add New Lesson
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

          @if($lessons->count() > 0)
              <div class="lessons-table-wrapper">
                  <div class="table-responsive">
                      <table class="table">
                                <thead>
                                    <tr>
                                        <th style="width: 60px;">#</th>
                                        <th>Lesson Title</th>
                                        <th style="width: 180px;">Course</th>
                                        <th style="width: 100px;">Module</th>
                                        <th style="width: 80px;">Day</th>
                                        <th style="width: 100px;">Duration</th>
                                        <th style="width: 120px;">Status</th>
                                        <th style="width: 120px;">Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($lessons as $lesson)
                                        <tr>
                                            <td>
                                                <span class="text-muted fw-medium">{{ $loop->iteration + ($lessons->currentPage() - 1) * $lessons->perPage() }}</span>
                                            </td>
                                            <td>
                                                <h6 class="lesson-title">{{ $lesson->topics->first()->topic_name ?? 'No Topic' }}</h6>
                                            </td>
                                            <td>
                                                <span class="course-badge">{{ $lesson->course->title }}</span>
                                            </td>
                                            <td>
                                                <span class="module-badge">Module {{ $lesson->module_number }}</span>
                                            </td>
                                            <td>
                                                <span class="day-badge">Day {{ $lesson->day_number }}</span>
                                            </td>
                                            <td>
                                                <div class="duration-text">
                                                    {{ $lesson->duration_minutes ? $lesson->duration_minutes . ' min' : 'N/A' }}
                                                </div>
                                            </td>
                                            <td>
                                                <div class="status-badges">
                                                    @if($lesson->is_active)
                                                        <span class="status-active">Active</span>
                                                    @else
                                                        <span class="status-inactive">Inactive</span>
                                                    @endif
                                                    @if($lesson->is_locked)
                                                        <span class="status-locked">Locked</span>
                                                    @else
                                                        <span class="status-free">Free</span>
                                                    @endif
                                                </div>
                                            </td>
                                            <td>
                                                <div class="action-buttons">
                                                    <a href="{{ route('trainer.lessons.show', $lesson) }}"
                                                       class="btn-action btn-view" title="View Lesson">
                                                        <i class="fas fa-eye"></i>
                                                    </a>
                                                    <a href="{{ route('trainer.lessons.edit', $lesson) }}"
                                                       class="btn-action btn-edit" title="Edit Lesson">
                                                        <i class="fas fa-edit"></i>
                                                    </a>
                                                    <button type="button"
                                                            class="btn-action btn-delete"
                                                            onclick="deleteLesson({{ $lesson->id }})"
                                                            title="Delete Lesson">
                                                        <i class="fas fa-trash"></i>
                                                    </button>
                                                </div>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                  </div>

                  @if($lessons->hasPages())
                  <!-- Pagination -->
                  <div class="pagination-wrapper">
                      <div class="d-flex justify-content-center">
                          {{ $lessons->links() }}
                      </div>
                  </div>
                  @endif
              </div>
          @else
              <div class="empty-state-card">
                  <div class="empty-state-icon">
                      <i class="fas fa-play-circle"></i>
                  </div>
                  <h5 class="empty-state-title">No Lessons Found</h5>
                  <p class="empty-state-text">You haven't created any lessons yet. Start by creating your first lesson to organize your course content.</p>
                  <a href="{{ route('trainer.lessons.create') }}" class="btn-primary">
                      <i class="fas fa-plus"></i> Create Your First Lesson
                  </a>
              </div>
          @endif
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
                <button type="button" class="btn-modal-cancel" data-bs-dismiss="modal">Cancel</button>
                <form id="deleteForm" method="POST" style="display: inline;">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn-modal-delete">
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
