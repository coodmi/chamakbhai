@extends('backend.master')
@section('content')
<div class="container-fluid overflow-auto py-2">
    <div class="card">
        <div class="card-header">
            All Lessons
            <div>
                <form action="{{ route('admin.lesson.index') }}" method="GET" class="form-inline">
                    <select name="course_id" class="form-control form-control-sm mr-2">
                        <option value="">-- Filter by Course --</option>
                        @foreach ($courses as $course)
                        <option value="{{ $course->id }}" {{ request('course_id') == $course->id ? 'selected' : '' }}>
                            {{ $course->title ?? 'not found' }}
                        </option>
                        @endforeach
                    </select>
                    <button type="submit" class="btn btn-sm btn-success">Filter</button>
                    <a href="{{ route('admin.lesson.index') }}" class="float-right btn btn-sm btn-primary" style="margin-left: 10px;">Refresh</a>
                </form>
            </div>
            <a href="{{ route('admin.lesson.create') }}" class="float-right btn btn-sm btn-primary">Add new</a>
        </div>
        <div class="card-body">
            <table class="table table-bordered table-striped">
                <thead>
                    <th>SL</th>
                    <th>Title</th>
                    <th>Course</th>
                    <th>Duration</th>
                    <th>Access Control</th>
                    <th>Created at</th>
                    <th>Status</th>
                    <th>Action</th>
                </thead>
                <tbody>
                    @php $serialNumber = 1; @endphp
                    @forelse ($lessons as $lesson)
                        @foreach ($lesson->topics as $topic)
                            <tr>
                                <td>{{ $serialNumber++ }}</td>
                                <td>
                                    {{ $topic->topic_name ?? 'NA' }}
                                </td>
                                <td>
                                    {{ $lesson->course?->title }}
                                </td>
                                <td>
                                    @if($lesson->duration_minutes)
                                        <span class="badge badge-info">{{ $lesson->duration_minutes }} min</span>
                                    @else
                                        <span class="text-muted">Not set</span>
                                    @endif
                                </td>
                                <td>
                                    @if($lesson->is_locked)
                                        <span class="badge badge-warning">
                                            <i class="fas fa-lock"></i> Locked
                                        </span>
                                    @else
                                        <span class="badge badge-success">
                                            <i class="fas fa-unlock"></i> Unlocked
                                        </span>
                                    @endif
                                </td>
                                <td>
                                    {{ $lesson->created_at->diffForHumans() }}
                                </td>
                                <td>
                                    @if($lesson->is_active == \App\Constants\Constants::ACTIVE)
                                        <a href="{{ route('admin.lesson.inactive',$lesson->id) }}" class="badge badge-danger">Inactive</a>
                                    @else
                                        <a href="{{ route('admin.lesson.active',$lesson->id) }}" class="badge badge-success">Active</a>
                                    @endif
                                </td>
                                <td>
                                    <span class="d-flex justify-content-center align-items-center">
                                        <a href="{{ route('admin.lesson.show',$lesson->id) }}" class="btn btn-sm btn-warning mr-2"><i class="fa fa-eye text-light"></i></a>
                                        <a href="{{ route('admin.lesson.edit',$lesson->id) }}" class="btn btn-sm btn-info mr-2"><i class="fa fa-pen text-light"></i></a>
                                        <a href="javascript:void(0);" class="btn btn-sm btn-danger" 
                                            onclick="if (confirm('Are you sure you want to delete this course lesson?')) { event.preventDefault(); document.getElementById('delete-lesson-{{ $lesson->id }}').submit(); }">
                                            <i class="fa fa-trash text-light"></i>
                                        </a>
                                    </span>
                                    <form id="delete-lesson-{{ $lesson->id }}" action="{{ route('admin.lesson.destroy',$lesson->id) }}" method="POST" class="d-none">
                                        @csrf
                                        @method('DELETE') 
                                    </form>
                                </td>
                            </tr>
                        @endforeach
                    @empty
                        <tr>
                            <td colspan="8" class="text-center text-danger">No records!</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
            <div class="pt-3 float-right">
                {{ $lessons->links() }}
            </div>
        </div>
    </div>
</div>
@endsection