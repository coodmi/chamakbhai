@extends('backend.master')
@section('content')
<div class="container-fluid overflow-auto py-2">
    <div class="card">
        <div class="card-header">
            Generate Certificate
            <a href="{{ route('admin.course.certificate') }}" class="float-right btn btn-sm btn-primary">Manage Certificates</a>
        </div>
        <div class="card-body">
            <form action="{{ route('admin.course.certificate.store') }}" method="POST">
                @csrf
                <div class="col-md-12">
                    <div class="row">
                        <div class="col-md-8">
                            <div class="form-group">
                                <label for="course_id">Course <span class="text-danger">*</span></label>
                                <select class="form-control" name="course_id" id="course_id">
                                    <option value="" selected>Select A Course</option>
                                    @foreach ($courses as $course)
                                        <option value="{{ $course->id }}" {{ old('course_id') == $course->id ? 'selected' : '' }}>
                                            {{ $course->title }}
                                        </option>
                                    @endforeach
                                </select>
                                @error('course_id')
                                    <span class="text-danger">
                                        <small>{{ $message }}</small>
                                    </span>
                                @enderror
                            </div>

                            <div class="form-group">
                                <label for="batch_id">Batch</label>
                                <select class="form-control" name="batch_id" id="batch_id">
                                    <option value="">Select A Batch (Optional)</option>
                                </select>
                                @error('batch_id')
                                    <span class="text-danger">
                                        <small>{{ $message }}</small>
                                    </span>
                                @enderror
                            </div>

                            <div class="form-group">
                                <label for="student_id">Student <span class="text-danger">*</span></label>
                                <select class="form-control" name="student_id" id="student_id">
                                    <option value="" selected>Select A Student</option>
                                </select>
                                @error('student_id')
                                    <span class="text-danger">
                                        <small>{{ $message }}</small>
                                    </span>
                                @enderror
                            </div>

                            <div class="form-group">
                                <label for="instructor_id">Instructor</label>
                                <select class="form-control" name="instructor_id" id="instructor_id">
                                    <option value="">Select An Instructor (Optional)</option>
                                    @foreach ($trainers as $trainer)
                                        <option value="{{ $trainer->id }}" {{ old('instructor_id') == $trainer->id ? 'selected' : '' }}>
                                            {{ $trainer->name }}
                                        </option>
                                    @endforeach
                                </select>
                                @error('instructor_id')
                                    <span class="text-danger">
                                        <small>{{ $message }}</small>
                                    </span>
                                @enderror
                            </div>
                        </div>
                    </div>
                </div>

                <div>
                    <button type="submit" class="btn btn-sm btn-primary mt-3">Generate Certificate</button>
                    <a href="{{ route('admin.course.certificate') }}" class="btn btn-sm btn-danger mt-3">Cancel</a>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection

@push('script')
<script>
$(document).ready(function() {
    // When course is selected, load batches and students
    $('#course_id').change(function() {
        var courseId = $(this).val();

        // Clear batch and student dropdowns
        $('#batch_id').html('<option value="">Select A Batch (Optional)</option>');
        $('#student_id').html('<option value="">Select A Student</option>');

        if (courseId) {
            // Load batches for the selected course
            $.ajax({
                url: '{{ route("admin.course.certificate.get-batches") }}',
                type: 'GET',
                data: { course_id: courseId },
                success: function(data) {
                    $.each(data, function(key, batch) {
                        $('#batch_id').append('<option value="' + batch.id + '">' + batch.name + '</option>');
                    });
                }
            });

            // Load all students for the selected course
            loadStudents(courseId, null);
        }
    });

    // When batch is selected, filter students
    $('#batch_id').change(function() {
        var courseId = $('#course_id').val();
        var batchId = $(this).val();

        if (courseId) {
            loadStudents(courseId, batchId);
        }
    });

    function loadStudents(courseId, batchId) {
        $.ajax({
            url: '{{ route("admin.course.certificate.get-students") }}',
            type: 'GET',
            data: {
                course_id: courseId,
                batch_id: batchId
            },
            success: function(data) {
                $('#student_id').html('<option value="">Select A Student</option>');
                $.each(data, function(key, student) {
                    $('#student_id').append('<option value="' + student.id + '">' + student.name + '</option>');
                });
            }
        });
    }
});
</script>
@endpush