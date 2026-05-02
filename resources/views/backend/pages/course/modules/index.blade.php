@extends('backend.master')
@section('content')
<div class="container-fluid overflow-auto py-2">
    <div class="card">
        <div class="card-header">
            Course Modules - {{ $course->title }}
            <div class="float-right">
                <a href="{{ route('admin.course.modules.create', $course) }}" class="btn btn-sm btn-primary">Add Module</a>
                <a href="{{ route('admin.course.index') }}" class="btn btn-sm btn-secondary">Back to Courses</a>
            </div>
        </div>
        <div class="card-body">
            @if(session('success'))
                <div class="alert alert-success alert-dismissible fade show" role="alert">
                    {{ session('success') }}
                    <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
            @endif

            @if(session('error'))
                <div class="alert alert-danger alert-dismissible fade show" role="alert">
                    {{ session('error') }}
                    <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
            @endif

            @if($modules->count() > 0)
                <table class="table table-bordered table-striped">
                    <thead>
                        <tr>
                            <th>Module #</th>
                            <th>Title</th>
                            <th>Description</th>
                            <th>Lessons Count</th>
                            <th>Status</th>
                            <th>Sort Order</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($modules as $module)
                            <tr>
                                <td>
                                    <span class="badge badge-primary">{{ $module->module_number }}</span>
                                </td>
                                <td>
                                    <strong>{{ $module->module_title }}</strong>
                                </td>
                                <td>
                                    @if($module->module_description)
                                        {{ Str::limit($module->module_description, 100) }}
                                    @else
                                        <span class="text-muted">No description</span>
                                    @endif
                                </td>
                                <td>
                                    @php
                                        $lessonsCount = $course->lessons()->where('module_number', $module->module_number)->count();
                                    @endphp
                                    <span class="badge badge-info">{{ $lessonsCount }} lessons</span>
                                </td>
                                <td>
                                    @if($module->is_active)
                                        <span class="badge badge-success">Active</span>
                                    @else
                                        <span class="badge badge-secondary">Inactive</span>
                                    @endif
                                </td>
                                <td>{{ $module->sort_order }}</td>
                                <td>
                                    <div class="btn-group" role="group">
                                        <a href="{{ route('admin.course.modules.edit', [$course, $module]) }}" 
                                           class="btn btn-sm btn-warning">
                                            <i class="fas fa-edit"></i> Edit
                                        </a>
                                        
                                        <form action="{{ route('admin.course.modules.toggle-status', [$course, $module]) }}" 
                                              method="POST" style="display: inline;">
                                            @csrf
                                            @method('PATCH')
                                            <button type="submit" class="btn btn-sm {{ $module->is_active ? 'btn-secondary' : 'btn-success' }}">
                                                @if($module->is_active)
                                                    <i class="fas fa-eye-slash"></i> Deactivate
                                                @else
                                                    <i class="fas fa-eye"></i> Activate
                                                @endif
                                            </button>
                                        </form>
                                        
                                        <form action="{{ route('admin.course.modules.destroy', [$course, $module]) }}" 
                                              method="POST" style="display: inline;"
                                              onsubmit="return confirm('Are you sure you want to delete this module?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-sm btn-danger">
                                                <i class="fas fa-trash"></i> Delete
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            @else
                <div class="alert alert-info">
                    <h5><i class="fas fa-info-circle"></i> No Modules Found</h5>
                    <p>This course doesn't have any modules yet. <a href="{{ route('admin.course.modules.create', $course) }}">Create the first module</a> to get started.</p>
                </div>
            @endif
        </div>
    </div>
</div>
@endsection
