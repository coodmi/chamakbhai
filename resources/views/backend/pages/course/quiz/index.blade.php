@extends('backend.master')
@section('content')
<div class="container overflow-auto py-2">
    <div class="card">
        <div class="card-header">
            All Quizes
            <a href="{{ route('admin.quiz.create',$course->id) }}" class="float-right btn btn-sm btn-primary">Add new</a>
        </div>
        <div class="card-body">
            <div class="mb-3 d-flex justify-content-between align-items-center">
                <div class="form-inline">
                    <select id="courseFilter" class="form-control form-control-sm mr-2">
                        <option value="">-- Filter by Course --</option>
                        @foreach($courses as $course)
                            <option value="{{ $course->title }}">{{ $course->title }}</option>
                        @endforeach
                    </select>
                    <button id="filterBtn" class="btn btn-sm btn-success mr-2">Filter</button>
                    <button id="refreshBtn" class="btn btn-sm btn-outline-danger">Refresh</button>
                </div>
            </div>
            <table id="quizTable" class="table table-bordered table-striped">
                <thead>
                    <tr>
                        <th>SL</th>
                        <th>Content</th>
                        <th>Course</th>
                        <th>Created at</th>
                        <th>Status</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($quizes as $quiz)
                        <tr>
                            <td>{{ $loop->iteration }}</td>
                            <td>{{ $quiz->title ?? 'N/A' }}</td>
                            <td>{{ $quiz->course->title ?? 'N/A' }}</td>
                            <td>{{ $quiz->created_at->diffForHumans() }}</td>
                            <td>
                                @if($quiz->is_active == \App\Constants\Constants::ACTIVE)
                                    <a href="{{ route('admin.quiz.inactive',$quiz->id) }}" class="badge badge-danger">Inactive</a>
                                @else
                                    <a href="{{ route('admin.quiz.active',$quiz->id) }}" class="badge badge-success">Active</a>
                                @endif
                            </td>
                            <td>
                                <span class="d-flex justify-content-center align-items-center">
                                    <a href="{{ route('admin.quiz.show',$quiz->id) }}" class="btn btn-sm btn-warning mr-2"><i class="fa fa-eye text-light"></i></a>
                                    <a href="{{ route('admin.quiz.edit',$quiz->id) }}" class="btn btn-sm btn-info mr-2"><i class="fa fa-pen text-light"></i></a>
                                    <a href="javascript:void(0);" class="btn btn-sm btn-danger" 
                                        onclick="if (confirm('Are you sure you want to delete this course quiz?')) { event.preventDefault(); document.getElementById('delete-quiz-{{ $quiz->id }}').submit(); }">
                                        <i class="fa fa-trash text-light"></i>
                                    </a>
                                </span>
                                <form id="delete-quiz-{{ $quiz->id }}" action="{{ route('admin.quiz.destroy',$quiz->id) }}" method="POST" class="d-none">
                                    @csrf
                                    @method('DELETE') 
                                </form>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection

@push('script')
    <script>
        $(document).ready(function() {
            $('#quizTable').DataTable({
                responsive: true,
                autoWidth: false,
                language: {
                    search: "Filter records:",
                    lengthMenu: "Display _MENU_ records per page",
                    zeroRecords: "No records found",
                    info: "Showing page _PAGE_ of _PAGES_",
                    infoEmpty: "No records available",
                    infoFiltered: "(filtered from _MAX_ total records)"
                }
            });
        });
    </script>

    <script>
        $(document).ready(function() {
            var table = $('#quizTable').DataTable();

            $('#filterBtn').on('click', function () {
                var selectedCourse = $('#courseFilter').val();
                table.column(2).search(selectedCourse).draw();
            });

            $('#refreshBtn').on('click', function () {
                $('#courseFilter').val('');
                table.column(2).search('').draw();
            });
        });
    </script>
@endpush