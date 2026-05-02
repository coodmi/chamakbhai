@extends('backend.master')

@section('content')
    <div class="container-fluid overflow-auto pt-2">
        <div class="card">
            <div class="card-header">
                Skills
                <a href="{{ route('admin.skill.create') }}" class="float-right btn btn-sm btn-primary">Add new</a>
            </div>
            <div class="card-body">
                <table class="table table-bordered table-striped">
                    <thead>
                        <th>SL</th>
                        <th>Name</th>
                        <th>Status</th>
                        <th>Actions</th>
                    </thead>
                    <tbody>
                        @foreach ($skills as $skill)
                            <tr>
                                <td>{{ $loop->index + 1 }}</td>
                                <td>{{ $skill->name ?? 'No title found' }}</td>
                                <td>
                                    @if ($skill->is_active == \App\Constants\Constants::ACTIVE)
                                        <a href="{{ route('admin.skill.inactive', $skill->id) }}"
                                            class="badge badge-danger">Inactive</a>
                                    @else
                                        <a href="{{ route('admin.skill.active', $skill->id) }}"
                                            class="badge badge-success">Active</a>
                                    @endif
                                </td>
                                <td>
                                    <a href="{{ route('admin.skill.edit', $skill->id) }}" class="btn btn-sm btn-primary"><i
                                            class="fa fa-pen text-light"></i></a>
                                    <a href="javascript:void(0);"
                                        onclick="if (confirm('Are you sure you want to delete this skill?')) { event.preventDefault(); document.getElementById('delete-skill-{{ $skill->id }}').submit(); }"
                                        class="btn btn-sm btn-danger"><i class="fa fa-trash text-light"></i></a>
                                    <form id="delete-skill-{{ $skill->id }}"
                                        action="{{ route('admin.skill.destroy', $skill->id) }}" method="POST"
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
                    {{ $skills->links() }}
                </div>
            </div>
        </div>
    </div>
@endsection
