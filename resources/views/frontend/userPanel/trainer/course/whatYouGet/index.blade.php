@extends('frontend.userPanel.trainer.trainerMaster')

@section('title')
    Course What You Get Index
@endsection

@section('userContent')
    <div class="container mt-4">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h2>Course What You Get</h2>
            <a href="{{ route('trainer.courses.whatYouGet.create') }}" class="btn btn-primary">Create New</a>
        </div>

        @if ($courses->isEmpty())
            <p>No courses found. Please create a course first.</p>
        @else
            <table class="table table-bordered">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Course Title</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($courses as $course)
                        <tr>
                            <td>{{ $loop->iteration }}</td>
                            <td>{{ $course->title }}</td>
                            <td>
                                <a href="{{ route('trainer.courses.whatYouGet.show', $course->id) }}"
                                    class="btn btn-info btn-sm">
                                    View
                                </a>
                                <a href="{{ route('trainer.courses.whatYouGet.edit', $course->id) }}"
                                    class="btn btn-warning btn-sm">Edit</a>

                                <!-- Destroy Button -->
                                <form action="{{ route('trainer.courses.whatYouGet.destroy', $course->id) }}" method="POST"
                                    class="d-inline-block">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-danger btn-sm"
                                        onclick="return confirm('Are you sure you want to delete this?')">
                                        Delete
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        @endif
    </div>
@endsection
