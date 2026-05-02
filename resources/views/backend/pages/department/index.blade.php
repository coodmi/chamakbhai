@extends('backend.master')

@section('content')
    <div class="container-fluid overflow-auto pt-2">
        <div class="card">
            <div class="card-header">
                Departments
                <a href="{{ route('admin.department.create') }}" class="float-right btn btn-sm btn-primary">Add new</a>
            </div>
            <div class="card-body">
                <table class="table table-bordered table-striped">
                    <thead>
                        <th>SL</th>
                        <th>Title</th>
                        <th>Status</th>
                        <th>Action</th>
                    </thead>
                    <tbody>
                        @foreach ($departments as $department)
                            <tr>
                                <td>{{ $loop->index + 1 }}</td>
                                <td>{{ $department->title ?? 'No title found' }}</td>
                                <td>
                                    @if ($department->is_active == \App\Constants\Constants::ACTIVE)
                                        <a href="{{ route('admin.department.inactive', $department->id) }}"
                                            class="badge badge-danger">Inactive</a>
                                    @else
                                        <a href="{{ route('admin.department.active', $department->id) }}"
                                            class="badge badge-success">Active</a>
                                    @endif
                                </td>
                                <td>
                                    <a href="{{ route('admin.department.edit', $department->id) }}"
                                        class="btn btn-sm btn-primary"><i class="fa fa-pen text-light"></i></a>
                                    <a href="javascript:void(0);"
                                        onclick="if (confirm('Are you sure you want to delete this data?')) { event.preventDefault(); document.getElementById('delete-department-{{ $department->id }}').submit(); }"
                                        class="btn btn-sm btn-danger"><i class="fa fa-trash text-light"></i></a>
                                    <form id="delete-department-{{ $department->id }}"
                                        action="{{ route('admin.department.destroy', $department->id) }}" method="POST"
                                        class="d-none">
                                        @csrf
                                        @method('DELETE')
                                    </form>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
                <div class="pt-3 float-right">
                    {{ $departments->links() }}
                </div>
            </div>
        </div>
    </div>
@endsection
