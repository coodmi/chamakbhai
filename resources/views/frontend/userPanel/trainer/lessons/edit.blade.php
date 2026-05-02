@extends('frontend.master')

@section('title')
Edit Lesson
@endsection

@push('style')
@include('frontend.userPanel.trainer.includes.dashboard-style')
<style>
    /* Simple form styling */
    .form-card {
        background: white;
        border: 1px solid #e5e7eb;
        border-radius: 12px;
        padding: 30px;
        box-shadow: 0 1px 3px rgba(0, 0, 0, 0.1);
    }

    .form-header {
        background: white;
        border: 1px solid #e5e7eb;
        border-radius: 12px;
        padding: 25px 30px;
        margin-bottom: 25px;
        box-shadow: 0 1px 3px rgba(0, 0, 0, 0.1);
    }

    .form-label {
        color: #374151;
        font-weight: 600;
        margin-bottom: 8px;
        font-size: 14px;
    }

    .form-control, .form-select {
        border: 1px solid #d1d5db;
        border-radius: 8px;
        padding: 12px 16px;
        font-size: 14px;
        transition: all 0.2s ease;
        background: white;
    }

    .form-control:focus, .form-select:focus {
        border-color: #3b82f6;
        box-shadow: 0 0 0 3px rgba(59, 130, 246, 0.1);
        background: white;
    }

    .form-control.is-invalid, .form-select.is-invalid {
        border-color: #dc2626;
        box-shadow: 0 0 0 3px rgba(220, 38, 38, 0.1);
    }

    .invalid-feedback {
        color: #dc2626;
        font-size: 12px;
        font-weight: 500;
        margin-top: 5px;
    }

    .form-text {
        color: #6b7280;
        font-size: 12px;
        margin-top: 5px;
    }

    textarea.form-control {
        resize: vertical;
        min-height: 120px;
    }

    .form-actions {
        background: #f9fafb;
        border-top: 1px solid #e5e7eb;
        margin: 30px -30px -30px -30px;
        padding: 25px 30px;
        border-radius: 0 0 12px 12px;
    }

    .btn-cancel {
        background: #f3f4f6;
        border: 1px solid #d1d5db;
        padding: 12px 24px;
        border-radius: 8px;
        font-weight: 600;
        color: #374151;
        text-decoration: none;
        display: inline-flex;
        align-items: center;
        gap: 8px;
        transition: all 0.2s ease;
    }

    .btn-cancel:hover {
        background: #e5e7eb;
        color: #374151;
        text-decoration: none;
    }

    .required-asterisk {
        color: #dc2626;
        margin-left: 2px;
    }

    .section-title {
        color: #111827;
        font-size: 18px;
        font-weight: 600;
        margin-bottom: 20px;
        padding-bottom: 10px;
        border-bottom: 1px solid #e5e7eb;
    }



    .form-check {
        background: #f9fafb;
        border: 1px solid #e5e7eb;
        border-radius: 8px;
        padding: 15px;
        margin-bottom: 15px;
    }

    .form-check-input:checked {
        background-color: #3b82f6;
        border-color: #3b82f6;
    }

    .form-check-label {
        color: #374151;
        font-weight: 500;
        margin-left: 8px;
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
          <div class="form-header">
              <div class="d-flex justify-content-between align-items-center flex-wrap gap-3">
                  <div>
                      <h1 class="page-title mb-2">Edit Lesson</h1>
                      <p class="text-muted mb-0">Update lesson information and content</p>
                  </div>
                  <a href="{{ route('trainer.lessons.index') }}" class="btn-secondary">
                      <i class="fas fa-arrow-left"></i>
                      Back to Lessons
                  </a>
              </div>
          </div>

          @if(session('error'))
              <div class="alert alert-danger alert-dismissible fade show" role="alert">
                  {{ session('error') }}
                  <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
              </div>
          @endif

          <div class="form-card">
              <form method="POST" action="{{ route('trainer.lessons.update', $lesson) }}">
                  @csrf
                  @method('PUT')

                  <div class="row">
                      <div class="col-md-6">
                          <h5 class="section-title">Lesson Information</h5>

                          <!-- Course Selection -->
                          <div class="mb-4">
                              <label for="course_id" class="form-label">
                                  Course <span class="required-asterisk">*</span>
                              </label>
                              <select name="course_id" id="course_id" class="form-select @error('course_id') is-invalid @enderror" required>
                                  <option value="">Select a course</option>
                                  @foreach($courses as $course)
                                      <option value="{{ $course->id }}" {{ old('course_id', $lesson->course_id) == $course->id ? 'selected' : '' }}>
                                          {{ $course->title }}
                                      </option>
                                  @endforeach
                              </select>
                              @error('course_id')
                                  <div class="invalid-feedback">{{ $message }}</div>
                              @enderror
                          </div>

                          <!-- Module Selection -->
                          <div class="mb-4">
                              <label for="module_number" class="form-label">
                                  Module <span class="required-asterisk">*</span>
                              </label>
                              <select name="module_number" id="module_number" class="form-select @error('module_number') is-invalid @enderror" required>
                                  <option value="">Select a module</option>
                              </select>
                              @error('module_number')
                                  <div class="invalid-feedback">{{ $message }}</div>
                              @enderror
                              <small class="form-text">Module will be loaded based on selected course</small>
                          </div>

                          <!-- Remove the separate title field since lessons use topic names -->

                          <!-- Day Number -->
                          <div class="mb-4">
                              <label for="day_number" class="form-label">
                                  Day Number <span class="required-asterisk">*</span>
                              </label>
                              <input type="number" name="day_number" id="day_number"
                                     class="form-control @error('day_number') is-invalid @enderror"
                                     value="{{ old('day_number', $lesson->day_number) }}"
                                     min="1"
                                     placeholder="e.g., 1" required>
                              @error('day_number')
                                  <div class="invalid-feedback">{{ $message }}</div>
                              @enderror
                              <small class="form-text">The day number within the module</small>
                          </div>

                          <!-- Duration -->
                          <div class="mb-4">
                              <label for="duration_minutes" class="form-label">Duration (minutes)</label>
                              <input type="number" name="duration_minutes" id="duration_minutes"
                                     class="form-control @error('duration_minutes') is-invalid @enderror"
                                     value="{{ old('duration_minutes', $lesson->duration_minutes) }}"
                                     min="1"
                                     placeholder="e.g., 45">
                              @error('duration_minutes')
                                  <div class="invalid-feedback">{{ $message }}</div>
                              @enderror
                          </div>
                      </div>

                      <div class="col-md-6">
                          <h5 class="section-title">Lesson Content</h5>

                          <!-- Lesson Description -->
                          <div class="mb-4">
                              <label for="short_description" class="form-label">
                                  Lesson Description <span class="required-asterisk">*</span>
                              </label>
                              <textarea name="short_description" id="short_description" rows="6"
                                        class="form-control @error('short_description') is-invalid @enderror"
                                        placeholder="Describe what students will learn in this lesson..." required>{{ old('short_description', $lesson->short_description) }}</textarea>
                              @error('short_description')
                                  <div class="invalid-feedback">{{ $message }}</div>
                              @enderror
                          </div>

                          <!-- Video URL -->
                          <div class="mb-4">
                              <label for="video" class="form-label">
                                  Video URL <span class="required-asterisk">*</span>
                              </label>
                              <input type="url" name="video" id="video"
                                     class="form-control @error('video') is-invalid @enderror"
                                     value="{{ old('video', $lesson->video) }}"
                                     placeholder="https://www.youtube.com/embed/..." required>
                              @error('video')
                                  <div class="invalid-feedback">{{ $message }}</div>
                              @enderror
                              <small class="form-text">Enter the embed URL for the lesson video</small>
                          </div>

                          <!-- Access Control -->
                          <div class="form-check">
                              <div class="form-check">
                                  <input class="form-check-input" type="radio" name="is_locked" id="unlocked" value="0" {{ old('is_locked', $lesson->is_locked) == '0' ? 'checked' : '' }}>
                                  <label class="form-check-label" for="unlocked">
                                      <i class="fas fa-unlock text-success"></i> <strong>Unlocked (Preview - Free Access)</strong>
                                      <br>
                                      <small class="text-muted">Anyone can view this lesson as preview content</small>
                                  </label>
                              </div>
                              <div class="form-check mt-2">
                                  <input class="form-check-input" type="radio" name="is_locked" id="locked" value="1" {{ old('is_locked', $lesson->is_locked) == '1' ? 'checked' : '' }}>
                                  <label class="form-check-label" for="locked">
                                      <i class="fas fa-lock text-warning"></i> <strong>Locked (Premium - Requires Purchase)</strong>
                                      <br>
                                      <small class="text-muted">Only enrolled students can access this lesson</small>
                                  </label>
                              </div>
                          </div>
                      </div>
                  </div>

                  <!-- Lesson Topic Section -->
                  <div class="row mt-4">
                      <div class="col-12">
                          <h5 class="section-title">Lesson Topic</h5>

                          <div class="mb-4">
                              <label for="topic_name" class="form-label">
                                  Topic Name <span class="required-asterisk">*</span>
                              </label>
                              <input type="text" name="topic_name" id="topic_name"
                                     class="form-control @error('topic_name') is-invalid @enderror"
                                     value="{{ old('topic_name', $lesson->topics->first()->topic_name ?? '') }}"
                                     placeholder="e.g., Introduction to Variables" required>
                              @error('topic_name')
                                  <div class="invalid-feedback">{{ $message }}</div>
                              @enderror
                              <small class="form-text">Enter the main topic that will be covered in this lesson</small>
                          </div>
                      </div>
                  </div>

                  <div class="form-actions">
                      <div class="d-flex justify-content-end gap-3">
                          <a href="{{ route('trainer.lessons.index') }}" class="btn-cancel">
                              <i class="fas fa-times"></i>
                              Cancel
                          </a>
                          <button type="submit" class="btn-primary">
                              <i class="fas fa-save"></i>
                              Update Lesson
                          </button>
                      </div>
                  </div>
              </form>
          </div>
        </div>
      </div>
    </div>
  </div>
</div>

@include('frontend.userPanel.trainer.includes.dashboard-script')

@push('script')
<script>
// Course and Module Selection
document.getElementById('course_id').addEventListener('change', function() {
    const courseId = this.value;
    const moduleSelect = document.getElementById('module_number');
    const currentModuleNumber = {{ old('module_number', $lesson->module_number) }};

    // Reset module dropdown
    moduleSelect.innerHTML = '<option value="">Select a module</option>';
    moduleSelect.disabled = true;

    if (courseId) {
        // Show loading state
        moduleSelect.innerHTML = '<option value="">Loading modules...</option>';
        
        console.log('Fetching modules for course:', courseId);
        
        // Fetch modules for the selected course
        fetch(`/trainer-lessons/get-modules?course_id=${courseId}`)
            .then(response => {
                console.log('Response status:', response.status);
                
                if (!response.ok) {
                    throw new Error(`HTTP error! status: ${response.status}`);
                }
                return response.json();
            })
            .then(data => {
                console.log('Modules received:', data);
                
                moduleSelect.innerHTML = '<option value="">Select a module</option>';
                
                if (Array.isArray(data) && data.length > 0) {
                    data.forEach(module => {
                        const option = document.createElement('option');
                        option.value = module.sort_order;
                        option.textContent = `Module ${module.sort_order}: ${module.module_title}`;

                        // Select the current lesson's module
                        if (module.sort_order == currentModuleNumber) {
                            option.selected = true;
                        }

                        moduleSelect.appendChild(option);
                    });
                    moduleSelect.disabled = false;
                } else {
                    moduleSelect.innerHTML = '<option value="">No modules found for this course</option>';
                    console.warn('No modules found for course:', courseId);
                }
            })
            .catch(error => {
                console.error('Error fetching modules:', error);
                moduleSelect.innerHTML = '<option value="">Error loading modules</option>';
                
                // Show user-friendly error message
                alert('Error loading modules: ' + error.message + '\n\nPlease check the browser console for more details.');
            });
    }
});

// Load modules on page load if course is selected
document.addEventListener('DOMContentLoaded', function() {
    const courseSelect = document.getElementById('course_id');
    if (courseSelect.value) {
        courseSelect.dispatchEvent(new Event('change'));
    }
});

// No additional JavaScript needed for single topic
</script>
@endpush

@endsection
