@extends('frontend.userPanel.trainer.trainerMaster')

@section('title')
    Edit Course
@endsection

@section('userContent')
    <h1 class="content-dashboard-title">
        Edit Course
    </h1>

    @if (session()->has('success'))
      <div class="alert alert-success alert-dismissible fade show" role="alert">
        <strong>Success!</strong> {{ session()->get('success') }}.
        <button type="button" class="close" data-dismiss="alert" aria-label="Close">
          <span aria-hidden="true">&times;</span>
        </button>
      </div>
    @endif

    <form action="{{ route('trainer.course.update', $course) }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT')

        <!-- Title -->
        <div class="form-group">
            <label for="title">Course Title</label>
            <input type="text" class="form-control" id="title" name="title" value="{{ old('title', $course->title) }}"
                required>
            @error('title')
                <div class="text-danger">{{ $message }}</div>
            @enderror
        </div>

        <!-- Price -->
        <div class="form-group">
            <label for="price">Price</label>
            <input type="number" class="form-control" id="price" name="price" step="0.01"
                value="{{ old('price', $course->price) }}" required>
            @error('price')
                <div class="text-danger">{{ $message }}</div>
            @enderror
        </div>

        <!-- Discount Price -->
        <div class="form-group">
            <label for="discount_price">Discount Price (%)</label>
            <input type="number" class="form-control" id="discount_price" name="discount_price" step="0.01"
                value="{{ old('discount_price', $course->discount_price) }}">
            @error('discount_price')
                <div class="text-danger">{{ $message }}</div>
            @enderror
        </div>

        
        <!-- Description -->
        <div class="form-group">
            <label for="description">Description</label>
            <textarea class="form-control" id="description" name="description" rows="4" required>{{ old('description', $course->description) }}</textarea>
            @error('description')
                <div class="text-danger">{{ $message }}</div>
            @enderror
        </div>

        <div id="forRecordCourse">
            <!-- Start Date -->
            <div class="form-group">
                <label for="start_date">Start Date</label>
                <input type="date" class="form-control" id="start_date" name="start_date"
                    value="{{ old('start_date', $course->start_date) }}" required>
                @error('start_date')
                    <div class="text-danger">{{ $message }}</div>
                @enderror
            </div>

            <!-- Batch Number -->
            <div class="form-group">
                <label for="batch_no">Batch Number</label>
                <input type="number" class="form-control" id="batch_no" name="batch_no"
                    value="{{ old('batch_no', $course->batch_no) }}" required>
                @error('batch_no')
                    <div class="text-danger">{{ $message }}</div>
                @enderror
            </div>

            <!-- Schedule -->
            <div class="form-group">
                <label for="schedule">Schedule</label>
                <input type="text" class="form-control" id="schedule" name="schedule"
                    value="{{ old('schedule', $course->schedule) }}" required>
                @error('schedule')
                    <div class="text-danger">{{ $message }}</div>
                @enderror
            </div>
        </div>

        

        <!-- Duration -->
        <div class="form-group">
            <label for="duration">Duration</label>
            <input type="text" class="form-control" id="duration" name="duration"
                value="{{ old('duration', $course->duration) }}" required>
            @error('duration')
                <div class="text-danger">{{ $message }}</div>
            @enderror
        </div>

        

        <!-- Support Instructor -->
        <div class="form-group">
            <label for="second_instructor">2nd Instructor</label>
            <input type="text" class="form-control" id="second_instructor" name="second_instructor"
                value="{{ old('second_instructor', $course->second_instructor) }}">
            @error('second_instructor')
                <div class="text-danger">{{ $message }}</div>
            @enderror
        </div>

        <!-- Support Instructor Qualification -->
        <div class="form-group">
            <label for="second_instructor_qualification">Second Instructor Qualification</label>
            <input type="text" class="form-control" id="second_instructor_qualification"
                name="second_instructor_qualification"
                value="{{ old('second_instructor_qualification', $course->second_instructor_qualification) }}">
            @error('second_instructor_qualification')
                <div class="text-danger">{{ $message }}</div>
            @enderror
        </div>

        <!-- Image -->
        <div class="form-group">
            <label for="image">Image</label>
            <input type="file" class="form-control mb-1" id="image" name="image">
            @if ($course->image)
                <img src="{{ asset($course->image) }}" alt="Course Image" width="100">
            @endif
            @error('image')
                <div class="text-danger">{{ $message }}</div>
            @enderror
        </div>

        <div class="form-group">
            <label for="second_trainer_image">2nd trainer Image</label>
            <input type="file" class="form-control" id="second_trainer_image" name="second_trainer_image">
            @if ($course->second_trainer_image)
                <img src="{{ asset($course->second_trainer_image) }}" alt="Course Image" width="100">
            @endif
            @error('second_trainer_image')
                <div class="text-danger">{{ $message }}</div>
            @enderror
        </div>

        <!-- Intro Video -->
        <div class="form-group">
            <label for="intro_video">Intro Video (iFrame Link)</label>
            <textarea class="form-control" id="intro_video" name="intro_video" rows="2">{{ old('intro_video', $course->intro_video) }}</textarea>
            @error('intro_video')
                <div class="text-danger">{{ $message }}</div>
            @enderror
        </div>

        <!-- Type -->
        <div class="form-group">
            <label for="type">Course Type</label>
            <select class="form-control" id="type" name="type" required>
                <option value="recorded" {{ old('type', $course->type) == 'recorded' ? 'selected' : '' }}>Recorded
                </option>
                <option value="live" {{ old('type', $course->type) == 'live' ? 'selected' : '' }}>Live</option>
            </select>
            @error('type')
                <div class="text-danger">{{ $message }}</div>
            @enderror
        </div>

        <!-- About -->
        <div class="form-group">
            <label for="about">About Course</label>
            <textarea class="form-control" id="about" name="about" rows="4" required>{{ old('about', $course->about) }}</textarea>
            @error('about')
                <div class="text-danger">{{ $message }}</div>
            @enderror
        </div>

        <!-- Total Modules -->
        <div class="form-group">
            <label for="total_module">Total Modules</label>
            <input type="number" class="form-control" id="total_module" name="total_module"
                value="{{ old('total_module', $course->total_module) }}" required>
            @error('total_module')
                <div class="text-danger">{{ $message }}</div>
            @enderror
        </div>

        <!-- Total Classes -->
        <div class="form-group">
            <label for="total_class">Total Classes</label>
            <input type="number" class="form-control" id="total_class" name="total_class"
                value="{{ old('total_class', $course->total_class) }}" required>
            @error('total_class')
                <div class="text-danger">{{ $message }}</div>
            @enderror
        </div>

        <!-- Requirement -->
        <div class="form-group">
            <label for="requirement">Requirements</label>
            <textarea class="form-control" id="requirement" name="requirement" rows="4" required>{{ old('requirement', $course->requirement) }}</textarea>
            @error('requirement')
                <div class="text-danger">{{ $message }}</div>
            @enderror
        </div>

        <div class="form-group">
            <label for="projects">Project During Course</label>
            <textarea class="summernote" id="projects" name="projects" rows="4" required>{{ old('projects'), $course->projects }}</textarea>
            @error('projects')
                <div class="text-danger">{{ $message }}</div>
            @enderror
        </div>

        <!-- Submit Button -->
        <button type="submit" class="btn btn-primary mb-3">Update Course</button>
    </form>
@endsection

@push('script')
    <script>
        let courseSection = document.getElementById('forRecordCourse'); // Ensure the element exists
        function selectCourse(e) {
            if (e.value === 'recorded') {
                courseSection.style.display = 'none'; // Use strings for CSS values
            } else {
                courseSection.style.display = 'block'; // Use strings for CSS values
            }
        }
    </script>
    <!-- Include jQuery -->
    <script src="https://code.jquery.com/jquery-3.6.4.min.js"></script>
        
    <!-- Include Bootstrap CSS and JS -->
    <link href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css" rel="stylesheet">
    <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.bundle.min.js"></script>

    <!-- Include Summernote CSS and JS -->
    <link href="https://cdn.jsdelivr.net/npm/summernote@0.8.18/dist/summernote-bs4.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/summernote@0.8.18/dist/summernote-bs4.min.js"></script>

    <!-- Initialize Summernote -->
    <script type="text/javascript">
    $(document).ready(function() {
        $('.summernote').summernote({
            height: 300 // Set the height in pixels
        });
    });
    </script>
@endpush
