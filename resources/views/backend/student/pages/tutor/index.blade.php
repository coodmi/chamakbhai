@extends('frontend.userPanel.student.studentMaster')

@section('title')
    Tutors
@endsection

@section('userContent')

    <div class="container-fluid">
        <div class="card">
            <div class="card-header">
                <strong>Your Tutors</strong>
                <span class="float-right"><strong>Total : </strong>{{ $tutors->count() < 10 ? '0' . $tutors->count() : $tutors->count() }}</span>
            </div>
            <div class="card-body">
                @if (!$tutors->isEmpty())
                    <table class="table table-striped">
                        <thead>
                            <tr>
                                <th>#</th>
                                <th>Name</th>
                                <th>Qualifications</th>
                                <th>Course name</th>
                                <th>Support tutor</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($tutors as $tutor)
                                <tr>
                                    <td>{{ $loop->iteration }}</td>
                                    <td>{{ $tutor->course->trainer->first_name }} {{ $tutor->course->trainer->last_name }}</td>
                                    <td>{{ $tutor->course->trainer->qualification }}</td>
                                    <td>{{ $tutor->course->title }}</td>
                                    <td>{{ $tutor->course->support_instructor }}</td>
                                    <td>
                                        <a href="{{ route('student.tutor.show',[$tutor->course->id,$tutor->course->title]) }}" class="btn btn-sm btn-info">Details</a>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                    <div class="pt-1 float-right">
                        {{ $tutors->links('vendor.pagination.bootstrap-4') }}
                    </div>
                @else
                    <p class="text-center text-danger">
                        Not enrolled any courses yet!
                    </p>
                @endif
            </div>
        </div>
    </div>
@endsection