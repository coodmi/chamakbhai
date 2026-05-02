@extends('frontend.userPanel.student.studentMaster')

@section('title')
    Courses
@endsection

@section('userContent')

    <div class="container-fluid">
        <div class="card">
            <div class="card-header">
                Your Enrolled Courses
                <span class="float-right"><strong>Total : </strong>{{ $courses->count() < 10 ? '0' . $courses->count() : $courses->count() }}</span>
            </div>
            <div class="card-body">
                @if (!$courses->isEmpty())
                    <table class="table table-striped">
                        <thead>
                            <tr>
                                <th class="col-md-1">#</th>
                                <th>Course name</th>
                                <th>Paid amount</th>
                                <th>Unpaid amount</th>
                                <th>Purchase date</th>
                                <th class="col-md-1">Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($courses as $course)
                                <tr>
                                    <td>{{ $loop->iteration }}</td>
                                    <td>{{ $course->course->title }}</td>
                                    <td>৳ {{ number_format($course->paid_amount, 2) }}</td>
                                    <td>৳ {{ number_format($course->course->price - ($course->course->price * $course->course->discount_price / 100) - $course->paid_amount, 2) }}</td>
                                    <td>{{ $course->created_at->diffForHumans() }}</td>
                                    <td><a href="{{ route('student.course.view', ['courseId' => $course->course->id]) }}" class="btn btn-sm btn-info">View Course</a></td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                    <div class="pt-1 float-right">
                        {{ $courses->links('vendor.pagination.bootstrap-4') }}
                    </div>
                @else
                    <p class="text-center text-danger">
                        Not enrolled any course yet!
                    </p>
                @endif
            </div>
        </div>
    </div>
@endsection