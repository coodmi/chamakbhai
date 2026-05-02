@extends('backend.master')
@section('content')
<div class="container-fluid overflow-auto py-2">
    <div class="card">
        <div class="card-header">
            Create a new Course
            <a href="{{ route('admin.course.index') }}" class="float-right btn btn-sm btn-primary">Manage Courses</a>
        </div>
        <div class="card-body">
             @if ($errors->any())
                 @foreach ($errors->all() as $error)
                     <div class="text-danger">{{$error}}</div>
                 @endforeach
             @endif
            <form action="{{ route('admin.course.store') }}" method="POST" enctype="multipart/form-data">
                @csrf
                <div class="col-md-12">
                    <div class="row">
                        <div class="col-md-8">
                            <div class="form-group">
                                <label for="trainer_id">Trainer <span class="text-danger">*</span></label>
                                <select class="form-control trainer" name="trainer_id[]" id="trainer_id" multiple>
                                    <option value="" selected>Select Trainer</option>
                                    @foreach ($trainers as $trainer)
                                        <option value="{{ $trainer->id }}">{{ $trainer->full_name }}</option>
                                    @endforeach
                                    
                                </select>
                                @error('title')
                                    <span class="text-danger">
                                        <small>{{ $message }}</small>
                                    </span>
                                @enderror
                            </div>

                            <div class="form-group">
                                <label for="support_trainer_id">Support Trainer <span class="text-danger">*</span></label>
                                <select class="form-control support-trainer" name="support_trainer_id[]" id="support_trainer_id" multiple>
                                    <option value="" selected>Select Support Trainer</option>
                                    @foreach ($support_trainers as $trainer)
                                        <option value="{{ $trainer->id }}">{{ $trainer->full_name }}</option>
                                    @endforeach
                                    
                                </select>
                                @error('title')
                                    <span class="text-danger">
                                        <small>{{ $message }}</small>
                                    </span>
                                @enderror
                            </div>

                            <div class="form-group">
                                <label for="title">Title <span class="text-danger">*</span></label>
                                <input type="text" name="title" value="{{ old('title') }}" placeholder="Enter title"
                                    class="form-control @error('title') is-invalid @enderror" id="title">
                                @error('title')
                                    <span class="text-danger">
                                        <small>{{ $message }}</small>
                                    </span>
                                @enderror
                            </div>

                            <div class="form-group">
                                <label for="category_id">Category</label>
                                <select class="form-control @error('category_id') is-invalid @enderror" name="category_id" id="category_id">
                                    <option value="">Select Category</option>
                                    @foreach ($categories as $category)
                                        <option value="{{ $category->id }}" {{ old('category_id') == $category->id ? 'selected' : '' }}>
                                            {{ $category->name }}
                                        </option>
                                    @endforeach
                                </select>
                                @error('category_id')
                                    <span class="text-danger">
                                        <small>{{ $message }}</small>
                                    </span>
                                @enderror
                            </div>
            
                            <div class="form-group">
                                <label for="image">Image <span class="text-danger">*</span></label>
                                <input type="file" name="image" value="{{ old('image') }}"
                                    placeholder="Enter image..."
                                    class="form-control @error('image') is-invalid @enderror" id="image" accept=".png,.jpg,.jpeg,.webp,.svg">
                                @error('image')
                                    <span class="text-danger">
                                        <small>{{ $message }}</small>
                                    </span>
                                @enderror
                            </div>

                            <div class="form-group">
                                <label for="certificate">Certificate Image <span class="text-danger">*</span></label>
                                <input type="file" name="certificate" value="{{ old('certificate') }}"
                                    placeholder="Enter certificate image..."
                                    class="form-control @error('certificate') is-invalid @enderror" id="certificate" accept=".png,.jpg,.jpeg,.webp,.svg">
                                @error('certificate')
                                    <span class="text-danger">
                                        <small>{{ $message }}</small>
                                    </span>
                                @enderror
                            </div>

                            <div class="form-group">
                                <label for="intro_video">Intro video <span class="text-danger">*</span></label>
                                <input type="url" name="intro_video" value="{{ old('intro_video') }}"
                                    placeholder="Enter intro video link..."
                                    class="form-control @error('intro_video') is-invalid @enderror" id="intro_video">
                                @error('intro_video')
                                    <span class="text-danger">
                                        <small>{{ $message }}</small>
                                    </span>
                                @enderror
                            </div>
            
                            <div class="form-group">
                                <label for="description">Description <span class="text-danger">*</span></label>
                                <textarea name="description" id="description" class="editor form-control @error('description') is-invalid @enderror" id="description" cols="30" rows="6" placeholder="Enter description...">{{ old('description') }}</textarea>
                                @error('description')
                                    <span class="text-danger">
                                        <small>{{ $message }}</small>
                                    </span>
                                @enderror
                            </div>
            
                            <div class="form-group">
                                <label for="total_module">Total module <span class="text-danger">*</span></label>
                                <input type="number" name="total_module" value="{{ old('total_module') }}"
                                    placeholder="Enter total module number..." class="form-control @error('total_module') is-invalid @enderror id="total_module">
                                @error('total_module')
                                    <span class="text-danger">
                                        <small>{{ $message }}</small>
                                    </span>
                                @enderror
                            </div>
            
                            <div class="form-group">
                                <label for="total_class">Total class <span class="text-danger">*</span></label>
                                <input type="number" name="total_class" value="{{ old('total_class') }}"
                                    placeholder="Enter total class number..." class="form-control @error('total_class') is-invalid @enderror id="total_class">
                                @error('total_class')
                                    <span class="text-danger">
                                        <small>{{ $message }}</small>
                                    </span>
                                @enderror
                            </div>
            
                            <div class="form-group">
                                <label for="about">About course <span class="text-danger">*</span></label>
                                <textarea name="about" id="about" class="editor form-control @error('about') is-invalid @enderror" cols="30" rows="6" placeholder="Enter a short description about course...">{{ old('about') }}</textarea>
                                @error('about')
                                    <span class="text-danger">
                                        <small>{{ $message }}</small>
                                    </span>
                                @enderror
                            </div>
                        </div>
        
                        <div class="col-md-4">
                            <div class="form-group">
                                <label for="type">Type <span class="text-danger">*</span></label>
                                <select name="type" id="type" onchange="isRecordedCourse(this.value)" class="form-control @error('type') is-invalid @enderror">
                                    <option value="recorded" selected>Recorded</option>
                                    <option value="live">Live</option>
                                </select>
                                @error('type')
                                    <span class="text-danger">
                                        <small>{{ $message }}</small>
                                    </span>
                                @enderror
                            </div>

                            <div id="isRecorder" style="display: none;">
                                <div class="form-group">
                                    <label for="start_date">Starting date <span class="text-danger">*</span></label>
                                    <input type="date" name="start_date" value="{{ old('start_date') }}"
                                        placeholder="Enter starting date..."
                                        class="form-control @error('start_date') is-invalid @enderror" id="start_date">
                                    @error('start_date')
                                        <span class="text-danger">
                                            <small>{{ $message }}</small>
                                        </span>
                                    @enderror
                                </div>
                
                                <div class="form-group">
                                    <label for="batch_no">Batch no <span class="text-danger">*</span></label>
                                    <input type="number" name="batch_no" value="{{ old('batch_no') }}"
                                        placeholder="Enter batch no..."
                                        class="form-control @error('batch_no') is-invalid @enderror" id="batch_no" min="0">
                                    @error('batch_no')
                                        <span class="text-danger">
                                            <small>{{ $message }}</small>
                                        </span>
                                    @enderror
                                </div>
                                <div class="form-group">
                                    <label for="schedule">Schedule <span class="text-danger">*</span></label>
                                    <input type="text" name="schedule" value="{{ old('schedule') }}"
                                        placeholder="Enter schedule..."
                                        class="form-control @error('schedule') is-invalid @enderror" id="schedule">
                                    @error('schedule')
                                        <span class="text-danger">
                                            <small>{{ $message }}</small>
                                        </span>
                                    @enderror
                                </div>
    
                                <div class="form-group">
                                    <label for="duration">Duration <span class="text-danger">*</span></label>
                                    <input type="text" name="duration" value="{{ old('duration') }}"
                                        placeholder="Enter duration..."
                                        class="form-control @error('duration') is-invalid @enderror" id="duration">
                                    @error('duration')
                                        <span class="text-danger">
                                            <small>{{ $message }}</small>
                                        </span>
                                    @enderror
                                </div>
                            </div>

                            <div class="form-group">
                                <label for="price">Price <span class="text-danger">*</span></label>
                                <input type="text" name="price" value="{{ old('price') }}"
                                    placeholder="Enter price..."
                                    class="form-control @error('price') is-invalid @enderror" id="price">
                                @error('price')
                                    <span class="text-danger">
                                        <small>{{ $message }}</small>
                                    </span>
                                @enderror
                            </div>
            
                            <div class="form-group">
                                <label for="discount_price">Discount percentage <span class="text-secondary">(optional)</span></label>
                                <input type="number" name="discount_price" value="{{ old('discount_price') }}"
                                    placeholder="Enter discount price as percentage %..."
                                    min="0"
                                    max="100"
                                    class="form-control @error('discount_price') is-invalid @enderror" id="discount_price">
                                @error('discount_price')
                                    <span class="text-danger">
                                        <small>{{ $message }}</small>
                                    </span>
                                @enderror
                            </div>

                            <div class="form-group">
                                <label for="project_name">Project <span class="text-danger">*</span></label>
                                <div class="input-group mb-3">
                                    <input type="text" name="project_name[]" id="project_name" class="form-control" placeholder="Project name">
                                    <button
                                        class="btn btn-primary btn-border"
                                        type="button"
                                        id="addProject" onclick="addNewField()">
                                        Add
                                    </button>
                                </div>
                                <span class="text-danger">{{ $errors->has('project_name.0') ? $errors->first('project_name.0') : ' ' }}</span>
                                <div id="addNewInputField"></div>
                                @for ($i = 1; $i < count(old('project_name', [])); $i++)
                                    <div class="input-group mb-3">
                                        <input
                                        type="text"
                                        name="project_name[]"
                                        value="{{ old('project_name.'.$i) }}"
                                        class="form-control"
                                        placeholder="Enter project name"
                                        aria-label=""
                                        aria-describedby="basic-addon1"
                                    />
                                    <button
                                        class="btn btn-danger btn-border"
                                        type="button"
                                        onclick="removeField(this)"
                                    >
                                    Remove
                                    </button>
                                    </div>
                                    <span class="text-danger">{{ $errors->has('project_name.'.$i) ? $errors->first('project_name.'.$i) : ' ' }}</span>
                                @endfor
                            </div>

                            <div class="form-group">
                                <label for="what_you_get">What you get <span class="text-danger">*</span></label>
                                <div class="input-group mb-3">
                                    <input type="text" name="what_you_get[]" id="what_you_get" class="form-control" placeholder="What you get">
                                    <button
                                        class="btn btn-primary btn-border"
                                        type="button"
                                        id="addWhatYouGet" onclick="addWhatYouGetField()">
                                        Add
                                    </button>
                                </div>
                                <span class="text-danger">{{ $errors->has('what_you_get.0') ? $errors->first('what_you_get.0') : ' ' }}</span>
                                <div id="addInputField"></div>
                                @for ($i = 1; $i < count(old('what_you_get', [])); $i++)
                                    <div class="input-group mb-3">
                                        <input
                                        type="text"
                                        name="what_you_get[]"
                                        value="{{ old('what_you_get.'.$i) }}"
                                        class="form-control"
                                        placeholder="What you get"
                                        aria-label=""
                                        aria-describedby="basic-addon1"
                                    />
                                    <button
                                        class="btn btn-danger btn-border"
                                        type="button"
                                        onclick="removeWhatYouGetField(this)"
                                    >
                                    Remove
                                    </button>
                                    </div>
                                    <span class="text-danger">{{ $errors->has('what_you_get.'.$i) ? $errors->first('what_you_get.'.$i) : ' ' }}</span>
                                @endfor
                            </div>

                            <div class="form-group">
                                <label for="whats_app_link">WhatsApp group Link <span class="text-danger"></span></label>
                                <input type="url" name="whats_app_link" value="{{ old('whats_app_link') }}"
                                    placeholder="Enter WhatsApp link..."
                                    class="form-control @error('whats_app_link') is-invalid @enderror" id="whats_app_link">
                                @error('whats_app_link')
                                    <span class="text-danger">
                                        <small>{{ $message }}</small>
                                    </span>
                                @enderror
                            </div>

                            <div class="form-group">
                                <label for="facebook_group_link">Facebook group Link <span class="text-danger"></span></label>
                                <input type="url" name="facebook_group_link" value="{{ old('facebook_group_link') }}"
                                    placeholder="Enter facebook group link..."
                                    class="form-control @error('facebook_group_link') is-invalid @enderror" id="facebook_group_link">
                                @error('facebook_group_link')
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
                    <a href="{{ route('admin.course.index') }}" class="btn btn-sm btn-danger mt-3">Cancel</a>
                </div>
            </form>

            <div class="alert alert-info mt-3">
                <i class="fas fa-info-circle"></i>
                <strong>Note:</strong> After creating the course, you can manage course modules by editing the course and clicking the "Manage Modules" button.
            </div>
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