@extends('frontend.master')

@section('title')
Edit Module
@endsection

@push('style')
@include('frontend.userPanel.trainer.includes.dashboard-style')
<style>
    /* Form styling to match dashboard aesthetics */
    .form-card {
        background: rgba(255, 255, 255, 0.95);
        backdrop-filter: blur(15px);
        border: 1px solid rgba(145, 68, 255, 0.1);
        border-radius: 16px;
        padding: 30px;
        box-shadow: 0 4px 16px rgba(145, 68, 255, 0.08);
        position: relative;
        overflow: hidden;
    }

    .form-card::before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        bottom: 0;
        background: linear-gradient(135deg, rgba(145, 68, 255, 0.01) 0%, rgba(145, 68, 255, 0.02) 100%);
        pointer-events: none;
        z-index: 1;
    }

    .form-card > * {
        position: relative;
        z-index: 2;
    }

    .form-header {
        background: rgba(255, 255, 255, 0.95);
        backdrop-filter: blur(15px);
        border: 1px solid rgba(145, 68, 255, 0.1);
        border-radius: 16px;
        padding: 25px 30px;
        margin-bottom: 25px;
        box-shadow: 0 4px 16px rgba(145, 68, 255, 0.08);
    }

    .form-label {
        color: var(--text-primary);
        font-weight: 600;
        margin-bottom: 8px;
        font-size: 14px;
    }

    .form-control, .form-select {
        border: 2px solid rgba(145, 68, 255, 0.1);
        border-radius: 10px;
        padding: 12px 16px;
        font-size: 14px;
        transition: all 0.3s ease;
        background: rgba(255, 255, 255, 0.8);
        backdrop-filter: blur(10px);
    }

    .form-control:focus, .form-select:focus {
        border-color: var(--primary-color);
        box-shadow: 0 0 0 0.2rem rgba(145, 68, 255, 0.15);
        background: rgba(255, 255, 255, 0.95);
    }

    .form-control.is-invalid, .form-select.is-invalid {
        border-color: var(--danger-color);
        box-shadow: 0 0 0 0.2rem rgba(239, 68, 68, 0.15);
    }

    .invalid-feedback {
        color: var(--danger-color);
        font-size: 12px;
        font-weight: 500;
        margin-top: 5px;
    }

    .form-text {
        color: var(--text-muted);
        font-size: 12px;
        margin-top: 5px;
    }

    textarea.form-control {
        resize: vertical;
        min-height: 120px;
    }

    .form-actions {
        background: rgba(255, 255, 255, 0.5);
        border-top: 1px solid rgba(145, 68, 255, 0.1);
        margin: 30px -30px -30px -30px;
        padding: 25px 30px;
        border-radius: 0 0 16px 16px;
    }

    .btn-cancel {
        background: #6c757d;
        border: none;
        padding: 12px 24px;
        border-radius: 10px;
        font-weight: 600;
        color: white;
        text-decoration: none;
        display: inline-flex;
        align-items: center;
        gap: 8px;
        transition: all 0.3s ease;
    }

    .btn-cancel:hover {
        background: #5a6268;
        color: white;
        text-decoration: none;
        transform: translateY(-1px);
    }

    .required-asterisk {
        color: var(--danger-color);
        margin-left: 2px;
    }

    .section-title {
        color: var(--text-primary);
        font-size: 18px;
        font-weight: 600;
        margin-bottom: 20px;
        padding-bottom: 10px;
        border-bottom: 2px solid rgba(145, 68, 255, 0.1);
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
                      <h1 class="page-title mb-2">Edit Module</h1>
                      <p class="text-muted mb-0">Update module information and content</p>
                  </div>
                  <a href="{{ route('trainer.modules.index') }}" class="btn-secondary">
                      <i class="fas fa-arrow-left"></i>
                      Back to Modules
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
              <form method="POST" action="{{ route('trainer.modules.update', $module) }}">
                  @csrf
                  @method('PUT')

                  <div class="row">
                      <div class="col-md-6">
                          <h5 class="section-title">Module Information</h5>

                          <!-- Course Selection -->
                          <div class="mb-4">
                              <label for="course_id" class="form-label">
                                  Course <span class="required-asterisk">*</span>
                              </label>
                              <select name="course_id" id="course_id" class="form-select @error('course_id') is-invalid @enderror" required>
                                  <option value="">Select a course</option>
                                  @foreach($courses as $course)
                                      <option value="{{ $course->id }}" {{ old('course_id', $module->course_id) == $course->id ? 'selected' : '' }}>
                                          {{ $course->title }}
                                      </option>
                                  @endforeach
                              </select>
                              @error('course_id')
                                  <div class="invalid-feedback">{{ $message }}</div>
                              @enderror
                          </div>

                          <!-- Module Name -->
                          <div class="mb-4">
                              <label for="module_title" class="form-label">
                                  Module Name <span class="required-asterisk">*</span>
                              </label>
                              <input type="text" name="module_title" id="module_title"
                                     class="form-control @error('module_title') is-invalid @enderror"
                                     value="{{ old('module_title', $module->module_title) }}"
                                     placeholder="e.g., Introduction to Programming" required>
                              @error('module_title')
                                  <div class="invalid-feedback">{{ $message }}</div>
                              @enderror
                          </div>

                          <!-- Module Number -->
                          <div class="mb-4">
                              <label for="sort_order" class="form-label">Module Number</label>
                              <input type="number" name="sort_order" id="sort_order"
                                     class="form-control @error('sort_order') is-invalid @enderror"
                                     value="{{ old('sort_order', $module->sort_order) }}"
                                     min="1"
                                     placeholder="e.g., 1">
                              @error('sort_order')
                                  <div class="invalid-feedback">{{ $message }}</div>
                              @enderror
                              <small class="form-text">Update the module number to change its order</small>
                          </div>
                      </div>

                      <div class="col-md-6">
                          <h5 class="section-title">Module Details</h5>

                          <!-- Module Description -->
                          <div class="mb-4">
                              <label for="module_description" class="form-label">Description</label>
                              <textarea name="module_description" id="module_description" rows="10"
                                        class="form-control @error('module_description') is-invalid @enderror"
                                        placeholder="Describe what students will learn in this module...">{{ old('module_description', $module->module_description) }}</textarea>
                              @error('module_description')
                                  <div class="invalid-feedback">{{ $message }}</div>
                              @enderror
                              <small class="form-text">Provide a clear description to help students understand the module content</small>
                          </div>
                      </div>
                  </div>

                  <div class="form-actions">
                      <div class="d-flex justify-content-end gap-3">
                          <a href="{{ route('trainer.modules.index') }}" class="btn-cancel">
                              <i class="fas fa-times"></i>
                              Cancel
                          </a>
                          <button type="submit" class="btn-primary">
                              <i class="fas fa-save"></i>
                              Update Module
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
@endsection
