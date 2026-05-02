@extends('backend.master')
@section('content')
<div class="container-fluid overflow-auto pt-2">
    <div class="card">
        <div class="card-header d-flex justify-content-between align-items-center">
            <div>
                <h5 class="mb-0">Manage Courses - {{ $plan->name }}</h5>
                <small class="text-muted">Select which courses are included in this subscription plan</small>
            </div>
            <div>
                <a href="{{ route('admin.subscription-plans.show', $plan) }}" class="btn btn-sm btn-secondary">
                    <i class="fas fa-arrow-left"></i> Back to Plan
                </a>
            </div>
        </div>
        <div class="card-body">
            <form method="POST" action="{{ route('admin.subscription-plans.update-courses', $plan) }}" id="courseManagementForm">
                @csrf
                
                <!-- Access Type Selection -->
                <div class="card mb-4">
                    <div class="card-header">
                        <h6 class="mb-0"><i class="fas fa-cog"></i> Course Access Type</h6>
                    </div>
                    <div class="card-body">
                        <div class="form-group">
                            <div class="custom-control custom-radio mb-2">
                                <input type="radio" id="all_courses" name="access_type" value="all_courses" class="custom-control-input" 
                                       {{ $plan->includesAllCourses() ? 'checked' : '' }}>
                                <label class="custom-control-label" for="all_courses">
                                    <strong>All Courses Access</strong>
                                    <br><small class="text-muted">Subscribers get access to all active courses (current and future)</small>
                                </label>
                            </div>
                            <div class="custom-control custom-radio">
                                <input type="radio" id="selected_courses" name="access_type" value="selected_courses" class="custom-control-input"
                                       {{ !$plan->includesAllCourses() ? 'checked' : '' }}>
                                <label class="custom-control-label" for="selected_courses">
                                    <strong>Selected Courses Only</strong>
                                    <br><small class="text-muted">Subscribers get access only to specifically selected courses</small>
                                </label>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Course Selection (shown only when selected_courses is chosen) -->
                <div class="card mb-4" id="courseSelectionCard" style="display: {{ $plan->includesAllCourses() ? 'none' : 'block' }};">
                    <div class="card-header">
                        <div class="d-flex justify-content-between align-items-center">
                            <h6 class="mb-0"><i class="fas fa-graduation-cap"></i> Select Courses</h6>
                            <div>
                                <button type="button" class="btn btn-sm btn-outline-primary" id="selectAllCourses">
                                    <i class="fas fa-check-square"></i> Select All
                                </button>
                                <button type="button" class="btn btn-sm btn-outline-secondary" id="deselectAllCourses">
                                    <i class="fas fa-square"></i> Deselect All
                                </button>
                            </div>
                        </div>
                    </div>
                    <div class="card-body">
                        <!-- Search Box -->
                        <div class="form-group">
                            <div class="input-group">
                                <div class="input-group-prepend">
                                    <span class="input-group-text"><i class="fas fa-search"></i></span>
                                </div>
                                <input type="text" class="form-control" id="courseSearch" placeholder="Search courses by title...">
                            </div>
                        </div>

                        <!-- Course List -->
                        <div class="row" id="courseList">
                            @forelse($allCourses as $course)
                                <div class="col-md-6 mb-3 course-item">
                                    <div class="card course-card h-100">
                                        <div class="card-body">
                                            <div class="custom-control custom-checkbox">
                                                <input type="checkbox" 
                                                       class="custom-control-input course-checkbox" 
                                                       id="course_{{ $course->id }}"
                                                       name="course_ids[]" 
                                                       value="{{ $course->id }}"
                                                       {{ in_array($course->id, $selectedCourseIds) ? 'checked' : '' }}>
                                                <label class="custom-control-label w-100" for="course_{{ $course->id }}">
                                                    <div class="d-flex justify-content-between align-items-start">
                                                        <div class="flex-grow-1">
                                                            <h6 class="font-weight-bold text-primary mb-1 course-name">{{ $course->title }}</h6>
                                                            <p class="text-muted small mb-2">
                                                                <i class="fas fa-tag"></i> {{ $course->category->name ?? 'Uncategorized' }}
                                                            </p>
                                                            <div class="d-flex justify-content-between align-items-center">
                                                                <span class="badge badge-{{ $course->is_active ? 'success' : 'secondary' }}">
                                                                    {{ $course->is_active ? 'Active' : 'Inactive' }}
                                                                </span>
                                                                @if($course->price)
                                                                    <span class="text-success font-weight-bold">
                                                                        ৳{{ number_format($course->price) }}
                                                                    </span>
                                                                @endif
                                                            </div>
                                                        </div>
                                                    </div>
                                                </label>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            @empty
                                <div class="col-12">
                                    <div class="alert alert-info text-center">
                                        <i class="fas fa-info-circle mr-2"></i>
                                        No courses available. Please add courses to the system first.
                                    </div>
                                </div>
                            @endforelse
                        </div>

                        <!-- Selected Count -->
                        <div class="mt-3">
                            <div class="alert alert-light" role="alert">
                                <i class="fas fa-info-circle mr-2"></i>
                                <span id="selectedCount">{{ count($selectedCourseIds) }}</span> course(s) selected
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Submit Buttons -->
                <div class="d-flex justify-content-between">
                    <a href="{{ route('admin.subscription-plans.show', $plan) }}" class="btn btn-secondary">
                        <i class="fas fa-times"></i> Cancel
                    </a>
                    <button type="submit" class="btn btn-primary">
                        <i class="fas fa-save"></i> Save Changes
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<style>
.course-card {
    border: 2px solid #e3e6f0;
    transition: all 0.3s ease;
}

.course-card:hover {
    border-color: #9144ff;
    box-shadow: 0 4px 15px rgba(145, 68, 255, 0.1);
}

.course-checkbox:checked + label .course-card {
    border-color: #28a745;
    background-color: rgba(40, 167, 69, 0.05);
}

.border-left-primary {
    border-left: 4px solid #9144ff !important;
}
</style>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const allCoursesRadio = document.getElementById('all_courses');
    const selectedCoursesRadio = document.getElementById('selected_courses');
    const courseSelectionCard = document.getElementById('courseSelectionCard');
    const courseSearch = document.getElementById('courseSearch');
    const courseCheckboxes = document.querySelectorAll('.course-checkbox');
    const selectAllBtn = document.getElementById('selectAllCourses');
    const deselectAllBtn = document.getElementById('deselectAllCourses');
    const selectedCountSpan = document.getElementById('selectedCount');

    // Toggle course selection card visibility
    function toggleCourseSelection() {
        if (selectedCoursesRadio.checked) {
            courseSelectionCard.style.display = 'block';
        } else {
            courseSelectionCard.style.display = 'none';
        }
    }

    allCoursesRadio.addEventListener('change', toggleCourseSelection);
    selectedCoursesRadio.addEventListener('change', toggleCourseSelection);

    // Update selected count
    function updateSelectedCount() {
        const checkedCount = document.querySelectorAll('.course-checkbox:checked').length;
        selectedCountSpan.textContent = checkedCount;
    }

    // Course search functionality
    courseSearch.addEventListener('input', function() {
        const searchTerm = this.value.toLowerCase();
        const courseItems = document.querySelectorAll('.course-item');
        
        courseItems.forEach(item => {
            const courseName = item.querySelector('.course-name').textContent.toLowerCase();
            if (courseName.includes(searchTerm)) {
                item.style.display = 'block';
            } else {
                item.style.display = 'none';
            }
        });
    });

    // Select/Deselect all functionality
    selectAllBtn.addEventListener('click', function() {
        const visibleCheckboxes = document.querySelectorAll('.course-item:not([style*="display: none"]) .course-checkbox');
        visibleCheckboxes.forEach(checkbox => {
            checkbox.checked = true;
        });
        updateSelectedCount();
    });

    deselectAllBtn.addEventListener('click', function() {
        const visibleCheckboxes = document.querySelectorAll('.course-item:not([style*="display: none"]) .course-checkbox');
        visibleCheckboxes.forEach(checkbox => {
            checkbox.checked = false;
        });
        updateSelectedCount();
    });

    // Update count when checkboxes change
    courseCheckboxes.forEach(checkbox => {
        checkbox.addEventListener('change', updateSelectedCount);
    });

    // Initial count update
    updateSelectedCount();
});
</script>
@endsection