@extends('frontend.userPanel.student.studentMaster')

@section('title')
    Assignments
@endsection

@section('userContent')

    <div class="container-fluid">
        <div class="card">
            <div class="card-header">
                <strong>Your Assignments</strong>
                <span class="float-right"><strong>Total : </strong>{{ $assignments->count() < 10 ? '0' . $assignments->count() : $assignments->count() }}</span>
            </div>
            <div class="card-body">
                @if (!$assignments->isEmpty())
                    <table class="table table-striped">
                        <thead>
                            <tr>
                                <th>#</th>
                                <th>Questions</th>
                                <th>Course name</th>
                                <th>Deadline</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($assignments as $assignment)
                                <tr>
                                    <td>{{ $loop->iteration }}</td>
                                    <td>{{ substr($assignment->content, 0, 80).'...' }}</td>
                                    <td>{{ $assignment->course->title }}</td>
                                    <td>{{ Carbon\Carbon::parse($assignment->deadline)->format('d M Y') }}</td>
                                    <td>
                                        <a href="{{ route('assignment.show',[$assignment->id,$assignment->content]) }}" class="btn btn-sm btn-info">Details</a>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                    <div class="pt-1 float-right">
                        {{ $assignments->links('vendor.pagination.bootstrap-4') }}
                    </div>
                @else
                    <p class="text-center text-danger">
                        No assignment uploaded yet!
                    </p>
                @endif
            </div>
        </div>
    </div>
@endsection