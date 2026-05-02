@extends('frontend.master')

@section('title')
My Students
@endsection

@push('style')
@include('frontend.userPanel.trainer.includes.dashboard-style')
<style>
    /* Additional styles for students page */
    .students-header {
        background: rgba(255, 255, 255, 0.95);
        backdrop-filter: blur(15px);
        border: 1px solid rgba(145, 68, 255, 0.1);
        border-radius: 16px;
        padding: 25px 30px;
        margin-bottom: 25px;
        box-shadow: 0 4px 16px rgba(145, 68, 255, 0.08);
    }

    .students-table-wrapper {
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

    .student-avatar {
        width: 40px;
        height: 40px;
        border-radius: 50%;
        object-fit: cover;
        border: 2px solid rgba(145, 68, 255, 0.1);
    }

    .student-avatar-placeholder {
        width: 40px;
        height: 40px;
        background: linear-gradient(135deg, var(--primary-color) 0%, var(--primary-dark) 100%);
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        color: white;
        font-weight: 600;
        font-size: 16px;
        border: 2px solid rgba(145, 68, 255, 0.2);
    }

    .student-name {
        font-weight: 600;
        color: #111827;
        margin-bottom: 2px;
        font-size: 15px;
    }

    .student-phone {
        color: #6b7280;
        font-size: 12px;
    }

    .course-badge {
        background: #e0e7ff;
        color: #3730a3;
        padding: 4px 10px;
        border-radius: 6px;
        font-size: 11px;
        font-weight: 500;
        display: inline-block;
        margin: 2px;
    }

    .batch-badge {
        background: #f0f9ff;
        color: #0369a1;
        padding: 4px 10px;
        border-radius: 6px;
        font-size: 11px;
        font-weight: 500;
        display: inline-block;
        margin: 2px;
        border: 1px solid #bae6fd;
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
          <div class="students-header">
              <div class="d-flex justify-content-between align-items-center flex-wrap gap-3">
                  <div>
                      <h1 class="page-title mb-2">My Students</h1>
                      <p class="text-muted mb-0">View and manage students enrolled in your courses</p>
                  </div>
                  <div class="d-flex align-items-center gap-2">
                      <span class="badge bg-light text-dark">{{ $students->total() }} Total Students</span>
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

          @if(session('info'))
              <div class="alert alert-info alert-dismissible fade show" role="alert">
                  {{ session('info') }}
                  <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
              </div>
          @endif

          @if($students->count() > 0)
              <div class="students-table-wrapper">
                  <div class="table-responsive">
                      <table class="table">
                          <thead>
                              <tr>
                                  <th>#</th>
                                  <th>Student</th>
                                  <th>Email</th>
                                  <th>Enrolled Courses</th>
                                  <th>Batch Number</th>
                                  <th>Join Date</th>
                              </tr>
                          </thead>
                          <tbody>
                              @foreach($students as $student)
                                  <tr>
                                      <td>
                                          <span class="text-muted fw-medium">{{ $loop->iteration + ($students->currentPage() - 1) * $students->perPage() }}</span>
                                      </td>
                                      <td>
                                          <div class="d-flex align-items-center gap-3">
                                              @if($student->avatar ?? false)
                                                  <img src="{{ $student->avatar }}"
                                                       alt="{{ $student->name ?? 'Student' }}"
                                                       class="student-avatar">
                                              @else
                                                  <div class="student-avatar-placeholder">
                                                      {{ $student->name ? strtoupper(substr($student->name, 0, 1)) : 'S' }}
                                                  </div>
                                              @endif
                                              <div>
                                                  <h6 class="student-name">{{ $student->name ?? 'Unknown Student' }}</h6>
                                                  @if($student->phone ?? false)
                                                      <div class="student-phone">{{ $student->phone }}</div>
                                                  @endif
                                              </div>
                                          </div>
                                      </td>
                                      <td>{{ $student->email ?? 'No email' }}</td>
                                      <td>
                                          <div class="d-flex flex-wrap gap-1">
                                              @if($student->studentCourses ?? false)
                                                  @foreach($student->studentCourses as $enrollment)
                                                      <span class="course-badge">{{ $enrollment->course->title ?? 'Unknown Course' }}</span>
                                                  @endforeach
                                              @endif
                                          </div>
                                      </td>
                                      <td>
                                          @if($student->studentCourses ?? false)
                                              @php
                                                  $batchNumbers = $student->studentCourses->map(function($enrollment) {
                                                      return $enrollment->batch ? $enrollment->batch->batch_number : 'N/A';
                                                  })->unique()->filter(function($batch) {
                                                      return $batch !== 'N/A';
                                                  });
                                              @endphp
                                              @if($batchNumbers->count() > 0)
                                                  @foreach($batchNumbers as $batchNumber)
                                                      <span class="batch-badge">Batch {{ $batchNumber }}</span>
                                                  @endforeach
                                              @else
                                                  <span class="text-muted">No Batch</span>
                                              @endif
                                          @else
                                              <span class="text-muted">No Batch</span>
                                          @endif
                                      </td>
                                      <td>
                                          <span class="text-muted">{{ $student->created_at ? $student->created_at->format('M d, Y') : 'Unknown' }}</span>
                                      </td>
                                  </tr>
                              @endforeach
                          </tbody>
                      </table>
                  </div>

                  @if($students->hasPages())
                  <!-- Pagination -->
                  <div class="pagination-wrapper">
                      <div class="d-flex justify-content-center">
                          {{ $students->links() }}
                      </div>
                  </div>
                  @endif
              </div>
          @else
              <div class="empty-state-card">
                  <div class="empty-state-icon">
                      <i class="fas fa-users"></i>
                  </div>
                  <h5 class="empty-state-title">No Students Found</h5>
                  <p class="empty-state-text">No students have enrolled in your courses yet. Once students enroll in your courses, they will appear here.</p>
              </div>
          @endif
        </div>
      </div>
    </div>
  </div>
</div>

@push('script')
<script>
function openNav() {
    document.getElementById("sidebar").classList.add("show");
}

function closeNav() {
    document.getElementById("sidebar").classList.remove("show");
}

// Close sidebar when clicking outside on mobile
document.addEventListener('click', function(event) {
    const sidebar = document.getElementById('sidebar');
    const openBtn = document.querySelector('.openNav');

    if (window.innerWidth <= 768 &&
        !sidebar.contains(event.target) &&
        !openBtn.contains(event.target) &&
        sidebar.classList.contains('show')) {
        closeNav();
    }
});
</script>
@endpush

@endsection
