@extends('frontend.userPanel.trainer.trainerMaster')

@section('title')
    Course What You Get
@endsection

@section('userContent')
    <div class="container mt-4">
        <h2>Manage What You Get</h2>
        <form action="{{ route('trainer.courses.whatYouGet.store') }}" method="POST">
            @csrf

            <!-- Course Selection -->
            <div class="mb-3">
                <label for="course_id" class="form-label">Select Course</label>
                <select class="form-control" id="course_id" name="course_id" required>
                    <option value="">-- Select a Course --</option>
                    @foreach ($courses as $course)
                        <option value="{{ $course->id }}"
                            {{ isset($whatYouGet) && $whatYouGet->course_id == $course->id ? 'selected' : '' }}>
                            {{ $course->title }}
                        </option>
                    @endforeach
                </select>
            </div>

            <!-- What You Get Lines -->
            <h4>What You Get Lines</h4>
            <div class="mb-3">
                <label for="line1" class="form-label">Line 1</label>
                <input type="text" class="form-control" id="line1" name="line1"
                    value="{{ $whatYouGet->line1 ?? '' }}" placeholder="Enter Line 1" required>
            </div>

            <div class="mb-3">
                <label for="line2" class="form-label">Line 2</label>
                <input type="text" class="form-control" id="line2" name="line2"
                    value="{{ $whatYouGet->line2 ?? '' }}" placeholder="Enter Line 2" required>
            </div>

            <div class="mb-3">
                <label for="line3" class="form-label">Line 3</label>
                <input type="text" class="form-control" id="line3" name="line3"
                    value="{{ $whatYouGet->line3 ?? '' }}" placeholder="Enter Line 3" required>
            </div>

            <div class="mb-3">
                <label for="line4" class="form-label">Line 4</label>
                <input type="text" class="form-control" id="line4" name="line4"
                    value="{{ $whatYouGet->line4 ?? '' }}" placeholder="Enter Line 4" required>
            </div>

            <div class="mb-3">
                <label for="line5" class="form-label">Line 5</label>
                <input type="text" class="form-control" id="line5" name="line5"
                    value="{{ $whatYouGet->line5 ?? '' }}" placeholder="Enter Line 5" required>
            </div>

            <div class="mb-3">
                <label for="line6" class="form-label">Line 6</label>
                <input type="text" class="form-control" id="line6" name="line6"
                    value="{{ $whatYouGet->line6 ?? '' }}" placeholder="Enter Line 6" required>
            </div>

            <button type="submit" class="btn btn-primary">Save</button>
        </form>
    </div>
@endsection
