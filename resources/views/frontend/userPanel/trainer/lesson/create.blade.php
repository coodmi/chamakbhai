@extends('frontend.master')

@section('title')
Lesson Create
@endsection

@section('content')
    <div class="student-wrapper">
        <div class="container-fluid custom-container">
          <div class="row">
            <!-- Left Sidebar -->
            @include('frontend.userPanel.trainer.navebar')
      
            <!-- Right Content -->
            <div class="col-md-9 col-lg-10" style="min-height: 100vh;">
              <span class="openNav" onclick="openNav()">
                <i class="fas fa-bars"></i>
              </span>
              <!-- Course Summary -->
              <div class="card">
                <div class="card-header">
                    <h3>Create Lesson</h3>
                </div>
                <div class="card-body">
                    <div class="row courses-summary">
                        <form action="{{ route('trainer.lesson.store') }}" method="post" class="form-control">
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
                                        <label for="module_number">Module Number <span class="text-danger">*</span></label>
                                        <input type="number" name="module_number" value="{{ old('module_number') }}" placeholder="Enter module number"
                                            class="form-control @error('module_number') is-invalid @enderror" id="module_number" required>
                                        @error('module_number')
                                            <span class="text-danger">
                                                <small>{{ $message }}</small>
                                            </span>
                                        @enderror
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
            
                            <div>
                                <button type="submit" class="btn btn-sm btn-primary mt-3">Submit</button>
                                <button type="button" class="btn btn-sm btn-danger mt-3" onclick="window.location.reload();">Cancel</button>
                            </div>
                        </form>
                      </div>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
@endsection

@push('script')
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
</script>
@endpush
