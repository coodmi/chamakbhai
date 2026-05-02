@extends('backend.master')
@section('content')
<div class="container overflow-auto py-2">
    <div class="card">
        <div class="card-header">
            Create a new lesson
            <a href="{{ route('admin.lesson.index') }}" class="float-right btn btn-sm btn-primary">Manage lessons</a>
        </div>
        <div class="card-body">
            <form action="{{ route('admin.lesson.store') }}" method="POST">
                @csrf

                <div class="form-group">
                    <label for="course_id">Course <span class="text-danger">*</span></label>
                    <select name="course_id" class="form-control @error('course_id') is-invalid @enderror" id="course_id" required>
                        <option value="">Choose course...</option>
                        @foreach ($courses as $course)
                            <option value="{{ $course->id }}">{{ $course->title }}</option>
                        @endforeach
                    </select>
                    @error('course_id')
                        <span class="text-danger">
                            <small>{{ $message }}</small>
                        </span>
                    @enderror
                </div>

                <div class="row">
                    <div class="col-md-6">
                        <div class="">
                            <label for="module_number">Module <span class="text-danger">*</span></label>
                            <select name="module_number" class="form-control @error('module_number') is-invalid @enderror" id="module_number" required>
                                <option value="">Select a course first...</option>
                            </select>
                            @error('module_number')
                                <span class="text-danger">
                                    <small>{{ $message }}</small>
                                </span>
                            @enderror
                            <small class="form-text text-muted">Select a course above to load available modules</small>
                        </div>
                    </div>
            
                    <div class="col-md-6">
                        <div class="">
                            <label for="day_number">Day Number <span class="text-danger">*</span></label>
                            <input type="number" name="day_number" value="{{ old('day_number') }}" placeholder="Enter day number"
                                class="form-control @error('day_number') is-invalid @enderror" id="day_number" required>
                            @error('day_number')
                                <span class="text-danger">
                                    <small>{{ $message }}</small>
                                </span>
                            @enderror
                        </div>
                    </div>
                </div>

                <div class="form-group">
                    <label for="topic_name">Topic Name <span class="text-danger">*</span></label>
                    <div class="input-group">
                        <input type="text" name="topic_name[]" 
                            value="{{ old('topic_name.0', '') }}" 
                            placeholder="Enter topic name of this module..." 
                            class="form-control @error('topic_name.0') is-invalid @enderror" 
                            id="topic_name" required>
                        <button type="button" class="btn btn-sm btn-primary" id="addTopic" onclick="addNewField()">Add</button>
                    </div>
                
                    <div id="addNewInputField">
                        @for ($i = 1; $i < count(old('topic_name', [])); $i++)
                            <div class="input-group mb-3">
                                <input
                                    type="text"
                                    name="topic_name[]"
                                    value="{{ old('topic_name.'.$i, '') }}"
                                    class="form-control"
                                    placeholder="Enter topic name"
                                />
                                <button
                                    class="btn btn-danger btn-border"
                                    type="button"
                                    onclick="removeField(this)"
                                >
                                    Remove
                                </button>
                            </div>
                            <span class="text-danger">
                                {{ $errors->has('topic_name.'.$i) ? $errors->first('topic_name.'.$i) : '' }}
                            </span>
                        @endfor
                    </div>
                </div>
                
                

                <div class="form-group">
                    <label for="short_description">Short Description <span class="text-danger">*</span></label>
                    <textarea name="short_description" id="short_description" class="editor form-control @error('short_description') is-invalid @enderror" id="short_description" cols="30" rows="6" placeholder="Enter short_description...">{{ old('short_description') }}</textarea>
                    @error('short_description')
                        <span class="text-danger">
                            <small>{{ $message }}</small>
                        </span>
                    @enderror
                </div>

                

                <div class="form-group">
                    <label for="video">video <span class="text-danger"></span></label>
                    <input type="url" name="video" value="{{ old('video') }}" placeholder="Enter video link..." class="form-control @error('video') is-invalid @enderror" id="video">
                    @error('video')
                        <span class="text-danger">
                            <small>{{ $message }}</small>
                        </span>
                    @enderror
                </div>

                <div class="row">
                    <div class="col-md-6">
                        <div class="form-group">
                            <label for="duration_minutes">Duration (Minutes)</label>
                            <input type="number" name="duration_minutes" value="{{ old('duration_minutes') }}" placeholder="Enter lesson duration in minutes..." class="form-control @error('duration_minutes') is-invalid @enderror" id="duration_minutes" min="1">
                            @error('duration_minutes')
                                <span class="text-danger">
                                    <small>{{ $message }}</small>
                                </span>
                            @enderror
                        </div>
                    </div>

                    <div class="col-md-6">
                        <div class="form-group">
                            <label for="is_locked">Access Control</label>
                            <div class="form-check-container mt-2">
                                <div class="form-check">
                                    <input class="form-check-input" type="radio" name="is_locked" id="unlocked" value="0" {{ old('is_locked', '0') == '0' ? 'checked' : '' }}>
                                    <label class="form-check-label text-success" for="unlocked">
                                        <i class="fas fa-unlock"></i> Unlocked (Preview - Free Access)
                                    </label>
                                </div>
                                <div class="form-check">
                                    <input class="form-check-input" type="radio" name="is_locked" id="locked" value="1" {{ old('is_locked') == '1' ? 'checked' : '' }}>
                                    <label class="form-check-label text-warning" for="locked">
                                        <i class="fas fa-lock"></i> Locked (Premium - Requires Purchase)
                                    </label>
                                </div>
                            </div>
                            <small class="form-text text-muted">
                                Unlocked lessons can be viewed by anyone as preview content. Locked lessons require course purchase or subscription.
                            </small>
                        </div>
                    </div>
                </div>

                <div>
                    <button type="submit" class="btn btn-sm btn-primary mt-3">Submit</button>
                    <button type="button" class="btn btn-sm btn-danger mt-3" onclick="window.location.reload();">Cancel</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection

@push('script')
    <x-editor />

    <script>
        document.addEventListener('DOMContentLoaded', function() {
               document.getElementById('addNewInputField').addEventListener('click', function(event) {
               
                    if (event.target && event.target.matches('.btn-danger')) {
                         
                         let inputGroup = event.target.closest('.input-group');
                         
                         inputGroup.remove();
                    }
               });
          });

          function removeField(button){
             button.closest('.input-group').remove();
          }

          function addNewField() {
          let container = document.getElementById('addNewInputField');
          let newFieldId = 'inputField_' + Date.now();
          let newFields = document.createElement('div');
          newFields.innerHTML = `
               <div class="input-group mt-1">
                    <input
                         type="text"
                         name="topic_name[]"
                         id="${newFieldId}"
                         class="form-control"
                         placeholder="Enter topic name"
                         aria-label=""
                         aria-describedby="basic-addon1"
                    />
                    <button
                         class="btn btn-danger btn-border"
                         type="button"
                         data-target="${newFieldId}"
                    >
                         Remove
                    </button>
               </div>
          `;
               container.appendChild(newFields);
          }

          // Handle course selection to load modules
          document.getElementById('course_id').addEventListener('change', function() {
              const courseId = this.value;
              const moduleSelect = document.getElementById('module_number');

              // Clear existing options
              moduleSelect.innerHTML = '<option value="">Loading modules...</option>';
              moduleSelect.disabled = true;

              if (courseId) {
                  console.log('Fetching modules for course:', courseId);
                  
                  fetch(`{{ url('admin/lesson/course') }}/${courseId}/modules`)
                      .then(response => {
                          console.log('Response status:', response.status);
                          
                          if (!response.ok) {
                              throw new Error(`HTTP error! status: ${response.status}`);
                          }
                          return response.json();
                      })
                      .then(modules => {
                          console.log('Modules received:', modules);
                          
                          moduleSelect.innerHTML = '<option value="">Select a module...</option>';
                          
                          if (Array.isArray(modules) && modules.length > 0) {
                              modules.forEach(module => {
                                  const option = document.createElement('option');
                                  option.value = module.module_number;
                                  option.textContent = `Module ${module.module_number}: ${module.module_title}`;
                                  if ({{ old('module_number', 'null') }} == module.module_number) {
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
                          console.error('Error loading modules:', error);
                          moduleSelect.innerHTML = '<option value="">Error loading modules</option>';
                          moduleSelect.disabled = false;
                          
                          // Show user-friendly error message
                          alert('Error loading modules: ' + error.message + '\n\nPlease check the browser console for more details or contact support.');
                      });
              } else {
                  moduleSelect.innerHTML = '<option value="">Select a course first...</option>';
                  moduleSelect.disabled = true;
              }
          });

          // Trigger change event if course is already selected (for edit mode)
          if (document.getElementById('course_id').value) {
              document.getElementById('course_id').dispatchEvent(new Event('change'));
          }
    </script>
@endpush