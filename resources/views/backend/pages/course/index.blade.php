@extends('backend.master')
@section('content')
<div class="container-fluid overflow-auto pt-2">
    <div class="card">
        <div class="card-header">
            All Courses
            <div class="float-right">
                <a href="{{ route('admin.course.wizard.start') }}" class="btn btn-sm btn-success me-2">
                    <i class="fas fa-magic me-1"></i> Course Wizard
                </a>
                <a href="{{ route('admin.course.create') }}" class="btn btn-sm btn-primary">
                    <i class="fas fa-plus me-1"></i> Manual Create
                </a>
            </div>
        </div>
        <div class="card-body">
            <table id="courseList" class="table table-bordered table-striped">
                <thead>
                    <th>SL</th>
                    <th>Title</th>
                    <th>Start from</th>
                    <th>Image</th>
                    <th>Status</th>
                    <th>Action</th>
                </thead>
                <tbody>
                    @foreach ($courses as $course)
                        <tr>
                            <td>{{ $loop->iteration }}</td>
                            <td>
                                {{ $course->title }}
                            </td>
                            <td>
                                {{ carbon\Carbon::parse($course->start_date)->format('j M, Y') }}
                            </td>
                            <td>
                                @if($course->image)
                                    <img src="{{ $course->image }}" width="80" alt="image">
                                @else
                                    <img src="{{ \App\Constants\Constants::DEFAULT_IMAGE_PATH }}" alt="Avatar" class="img-thumbnail" width="50">
                                @endif
                                
                            </td>
                            <td>
                                @if($course->is_active == \App\Constants\Constants::ACTIVE)
                                    <a href="{{ route('admin.course.inactive',[$course->id,$course->slug]) }}" class="badge badge-danger">Inactive</a>
                                @else
                                    <a href="{{ route('admin.course.active',[$course->id,$course->slug]) }}" class="badge badge-success">Active</a>
                                @endif
                            </td>
                            <td>
                                <span class="d-flex justify-content-center align-items-center">
                                    <a href="{{ route('admin.course.show',[$course->id,$course->slug]) }}" class="btn btn-sm btn-warning mr-1" title="View Course"><i class="fa fa-eye text-light"></i></a>
                                    <a href="{{ route('admin.course.edit',[$course->id,$course->slug]) }}" class="btn btn-sm btn-info mr-1" title="Edit Course"><i class="fa fa-pen text-light"></i></a>
                                    <a href="{{ route('admin.course.modules.index', $course) }}" class="btn btn-sm btn-primary mr-1" title="Manage Modules"><i class="fa fa-list text-light"></i></a>
                                    <a href="javascript:void(0);" class="btn btn-sm btn-danger" title="Delete Course"
                                        onclick="if (confirm('Are you sure you want to delete this course?')) { event.preventDefault(); document.getElementById('delete-course-{{ $course->id }}-{{ $course->slug }}').submit(); }">
                                        <i class="fa fa-trash text-light"></i>
                                    </a>
                                </span>
                                <form id="delete-course-{{ $course->id }}-{{ $course->slug }}" action="{{ route('admin.course.destroy', [$course->id,$course->slug]) }}" method="POST" class="d-none">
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
            $('#courseList').DataTable({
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
@endpush