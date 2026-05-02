@extends('backend.master')

@section('content')
    <div class="container-fluid overflow-auto pt-2">
        <div class="card">
            <div class="card-header">
                Role Categories
                <a href="{{ route('admin.role.create') }}" class="float-right btn btn-sm btn-primary">Add new</a>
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
                        @foreach ($roles as $role)
                            <tr>
                                <td>{{ $loop->index + 1 }}</td>
                                <td>{{ $role->title ?? 'No title found' }}</td>
                                <td>
                                    @if ($role->is_active == \App\Constants\Constants::ACTIVE)
                                        <a href="{{ route('admin.role.inactive', $role->id) }}"
                                            class="badge badge-danger">Inactive</a>
                                    @else
                                        <a href="{{ route('admin.role.active', $role->id) }}"
                                            class="badge badge-success">Active</a>
                                    @endif
                                </td>
                                <td>
                                    <a href="{{ route('admin.role.edit', $role->id) }}" class="btn btn-sm btn-primary"><i
                                            class="fa fa-pen text-light"></i></a>
                                    <a href="javascript:void(0);"
                                        onclick="if (confirm('Are you sure you want to delete this data?')) { event.preventDefault(); document.getElementById('delete-role-{{ $role->id }}').submit(); }"
                                        class="btn btn-sm btn-danger"><i class="fa fa-trash text-light"></i></a>
                                    <form id="delete-role-{{ $role->id }}"
                                        action="{{ route('admin.role.destroy', $role->id) }}" method="POST" class="d-none">
                                        @csrf
                                        @method('DELETE')
                                    </form>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
                <div class="pt-3 float-right">
                    {{ $roles->links() }}
                </div>
            </div>
        </div>
    </div>
@endsection
