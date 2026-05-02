@extends('backend.master')
@section('content')
<div class="container-fluid overflow-auto py-2">
    <div class="card">
        <div class="card-header">
            Admin can buy course
            {{-- <a href="{{ route('admin.course.index') }}" class="float-right btn btn-sm btn-primary">Manage Courses</a> --}}
        </div>
        <div class="card-body">
            <form action="{{ route('admin.course.buy') }}" method="POST">
                @csrf
                <div class="col-md-12">
                    <div class="row">
                        <div class="col-md-8">
                            <div class="form-group">
                                <label for="student_id">Student <span class="text-danger">*</span></label>
                                <select class="form-control" name="student_id" id="student_id">
                                    <option value="" selected>Select A Student</option>
                                    @foreach ($students as $student)
                                        <option value="{{ $student->id }}">{{ $student->name }}</option>
                                    @endforeach
                                    
                                </select>
                                @error('student_id')
                                    <span class="text-danger">
                                        <small>{{ $message }}</small>
                                    </span>
                                @enderror
                            </div>

                            <div class="form-group">
                                <label for="course_id">Course <span class="text-danger">*</span></label>
                                <select class="form-control" name="course_id" id="course_id">
                                    <option value="" selected>Select A Course</option>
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

                            <div class="form-group">
                                <label for="paid_amount">Course Fee <span class="text-danger">*</span></label>
                                <input type="text" name="paid_amount" value="{{ old('paid_amount') }}" placeholder="Enter paid amount"
                                    class="form-control @error('paid_amount') is-invalid @enderror" id="paid_amount">
                                @error('paid_amount')
                                    <span class="text-danger">
                                        <small>{{ $message }}</small>
                                    </span>
                                @enderror
                            </div>
                        </div>
                    </div>
                </div>
                
                <div>
                    <button type="submit" class="btn btn-sm btn-primary mt-3">Submit</button>
                    {{-- <a href="{{ route('admin.course.index') }}" class="btn btn-sm btn-danger mt-3">Cancel</a> --}}
                </div>
            </form>
        </div>
    </div>
</div>
@endsection

@push('script')
    <x-editor />

    <script type="text/javascript">
        function isRecordedCourse(value){
            if(value == 'live'){
                let recorded = document.getElementById('isRecorder');
                recorded.style.display = 'block';
            }else{
                let recorded = document.getElementById('isRecorder');
                recorded.style.display = 'none';
            }
            
        }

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
                         name="project_name[]"
                         id="${newFieldId}"
                         class="form-control"
                         placeholder="Enter project name"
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


          //What you get
          document.addEventListener('DOMContentLoaded', function() {
               document.getElementById('addInputField').addEventListener('click', function(event) {
               
                    if (event.target && event.target.matches('.btn-danger')) {
                         
                         let inputGroup = event.target.closest('.input-group');
                         
                         inputGroup.remove();
                    }
               });
          });

          function removeWhatYouGetField(button){
             button.closest('.input-group').remove();
          }

          function addWhatYouGetField() {
          let container = document.getElementById('addInputField');
          let newWhatYougetFieldId = 'inputField_' + Date.now();
          let newWhatYougetFields = document.createElement('div');
          newWhatYougetFields.innerHTML = `
               <div class="input-group mt-1">
                    <input
                         type="text"
                         name="what_you_get[]"
                         id="${newWhatYougetFieldId}"
                         class="form-control"
                         placeholder="What you get"
                         aria-label=""
                         aria-describedby="basic-addon1"
                    />
                    <button
                         class="btn btn-danger btn-border"
                         type="button"
                         data-target="${newWhatYougetFieldId}"
                    >
                         Remove
                    </button>
               </div>
          `;
               container.appendChild(newWhatYougetFields);
          }

    </script>
@endpush