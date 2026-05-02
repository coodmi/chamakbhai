@extends('backend.master')
@section('content')
<div class="container-fluid overflow-auto py-2">
    <div class="card">
        <div class="card-header">
            Edit Certificate
            <a href="{{ route('admin.course.certificate') }}" class="float-right btn btn-sm btn-primary">Manage Certificates</a>
        </div>
        <div class="card-body">
            <form action="{{ route('admin.course.certificate.update', $certificate->id) }}" method="POST">
                @csrf
                <div class="col-md-12">
                    <div class="row">
                        <div class="col-md-8">
                            <div class="form-group">
                                <label for="student_id">Student <span class="text-danger">*</span></label>
                                <select class="form-control" name="student_id" id="student_id">
                                    <option value="" selected>Select A Student</option>
                                    @foreach ($students as $student)
                                        <option value="{{ $student->id }}" {{ $certificate->student_id == $student->id ? 'selected' : '' }}>
                                            {{ $student->name }}
                                        </option>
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
                                        <option value="{{ $course->id }}" {{ $certificate->course_id == $course->id ? 'selected' : '' }}>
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
                                <label for="instructor_id">Instructor</label>
                                <select class="form-control" name="instructor_id" id="instructor_id">
                                    <option value="">Select An Instructor (Optional)</option>
                                    @foreach ($trainers as $trainer)
                                        <option value="{{ $trainer->id }}" {{ $certificate->instructor_id == $trainer->id ? 'selected' : '' }}>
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

                            <div class="alert alert-info">
                                <i class="fas fa-info-circle"></i>
                                <strong>Certificate ID:</strong> {{ $certificate->certificate_id }}<br>
                                <strong>Generation Type:</strong> {{ ucfirst($certificate->generation_type) }}<br>
                                <strong>Issued Date:</strong> {{ $certificate->issued_at ? $certificate->issued_at->format('M j, Y g:i A') : 'Not issued' }}
                            </div>
                        </div>
                    </div>
                </div>

                <div>
                    <button type="submit" class="btn btn-sm btn-primary mt-3">Update Certificate</button>
                    <a href="{{ route('admin.course.certificate') }}" class="btn btn-sm btn-danger mt-3">Cancel</a>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection

