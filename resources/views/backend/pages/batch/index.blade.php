@extends('backend.master')
@section('content')
<div class="container-fluid overflow-auto pt-2">
    <div class="card">
        <div class="card-header d-flex justify-content-between align-items-center">
            <div>
                <h5 class="mb-0">Batch Management - {{ $course->title }}</h5>
                <small class="text-muted">Manage batches for this course</small>
            </div>
            <div>
                <a href="{{ route('admin.course.batch.courses') }}" class="btn btn-sm btn-secondary mr-2">
                    <i class="fas fa-arrow-left"></i> Back to Batch Management
                </a>
                <a href="{{ route('admin.course.batch.create', $course) }}" class="btn btn-sm btn-primary">
                    <i class="fas fa-plus"></i> Create New Batch
                </a>
            </div>
        </div>
        <div class="card-body">
            <!-- Course Statistics -->
            <div class="row mb-4">
                <div class="col-md-3">
                    <div class="card bg-primary text-white">
                        <div class="card-body">
                            <div class="d-flex justify-content-between">
                                <div>
                                    <h4>{{ $statistics['total_batches'] }}</h4>
                                    <p class="mb-0">Total Batches</p>
                                </div>
                                <div class="align-self-center">
                                    <i class="fas fa-layer-group fa-2x"></i>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="card bg-success text-white">
                        <div class="card-body">
                            <div class="d-flex justify-content-between">
                                <div>
                                    <h4>{{ $statistics['total_enrollments'] }}</h4>
                                    <p class="mb-0">Total Students</p>
                                </div>
                                <div class="align-self-center">
                                    <i class="fas fa-users fa-2x"></i>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="card bg-info text-white">
                        <div class="card-body">
                            <div class="d-flex justify-content-between">
                                <div>
                                    <h4>{{ $statistics['active_batch'] ? $statistics['active_batch']->batch_number : 'None' }}</h4>
                                    <p class="mb-0">Active Batch</p>
                                </div>
                                <div class="align-self-center">
                                    <i class="fas fa-star fa-2x"></i>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="card bg-warning text-white">
                        <div class="card-body">
                            <div class="d-flex justify-content-between">
                                <div>
                                    <h4>{{ $statistics['current_batch_enrollments'] }}</h4>
                                    <p class="mb-0">Current Batch Students</p>
                                </div>
                                <div class="align-self-center">
                                    <i class="fas fa-user-graduate fa-2x"></i>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- All Batches Table -->
            <div class="card">
                <div class="card-header" style="background-color: rgba(145, 68, 255, 0.1);">
                    <h6 class="mb-0"><i class="fas fa-layer-group"></i> All Batches for this Course</h6>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-bordered table-striped">
                            <thead style="background-color: #9144ff; color: white;">
                                <tr>
                                    <th>Batch #</th>
                                    <th>Status</th>
                                    <th>Students</th>
                                    <th>Capacity</th>
                                    <th>Start Date</th>
                                    <th>End Date</th>
                                    <th>Created</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse ($statistics['batches'] as $batch)
                            <tr class="{{ $batch->is_active ? 'table-success' : '' }}">
                                <td>
                                    <strong>Batch {{ $batch->batch_number }}</strong>
                                    @if($batch->is_active)
                                        <span class="badge badge-success ml-2">Active</span>
                                    @endif
                                </td>
                                <td>
                                    @if($batch->is_active)
                                        <span class="badge badge-success">
                                            <i class="fas fa-check-circle"></i> Active
                                        </span>
                                    @else
                                        <span class="badge badge-secondary">
                                            <i class="fas fa-pause-circle"></i> Inactive
                                        </span>
                                    @endif
                                </td>
                                <td>
                                    <span class="badge badge-info">{{ $batch->student_courses_count ?? 0 }}</span>
                                </td>
                                <td>
                                    <div class="progress" style="height: 20px;">
                                        @php
                                            $percentage = $batch->max_students > 0 ? (($batch->student_courses_count ?? 0) / $batch->max_students) * 100 : 0;
                                        @endphp
                                        <div class="progress-bar" role="progressbar" 
                                             style="width: {{ $percentage }}%; background-color: #9144ff;" 
                                             aria-valuenow="{{ $batch->student_courses_count ?? 0 }}" 
                                             aria-valuemin="0" 
                                             aria-valuemax="{{ $batch->max_students }}">
                                            {{ $batch->student_courses_count ?? 0 }}/{{ $batch->max_students }}
                                        </div>
                                    </div>
                                </td>
                                <td>{{ $batch->start_date ? $batch->start_date->format('M d, Y') : 'Not set' }}</td>
                                <td>{{ $batch->end_date ? $batch->end_date->format('M d, Y') : 'Not set' }}</td>
                                <td>{{ $batch->created_at->format('M d, Y') }}</td>
                                <td>
                                    <div class="btn-group" role="group">
                                        <a href="{{ route('admin.course.batch.content.edit', [$course, $batch]) }}"
                                           class="btn btn-sm btn-primary" title="Manage Content">
                                            <i class="fas fa-cogs"></i>
                                        </a>
                                        <a href="{{ route('admin.course.batch.show', [$course, $batch]) }}"
                                           class="btn btn-sm btn-info" title="View Details">
                                            <i class="fas fa-eye"></i>
                                        </a>
                                        <a href="{{ route('admin.course.batch.edit', [$course, $batch]) }}"
                                           class="btn btn-sm btn-warning" title="Edit">
                                            <i class="fas fa-edit"></i>
                                        </a>
                                        @if(!$batch->is_active)
                                            <form action="{{ route('admin.course.batch.activate', [$course, $batch]) }}"
                                                  method="POST" style="display: inline;">
                                                @csrf
                                                <button type="submit" class="btn btn-sm btn-success"
                                                        title="Activate Batch"
                                                        onclick="return confirm('This will deactivate the current active batch. Continue?')">
                                                    <i class="fas fa-play"></i>
                                                </button>
                                            </form>
                                        @endif
                                        @if($batch->student_courses_count == 0)
                                            <form action="{{ route('admin.course.batch.destroy', [$course, $batch]) }}"
                                                  method="POST" style="display: inline;">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-sm btn-danger"
                                                        title="Delete Batch"
                                                        onclick="return confirm('Are you sure you want to delete this batch? This action cannot be undone.')">
                                                    <i class="fas fa-trash"></i>
                                                </button>
                                            </form>
                                        @endif
                                    </div>
                                </td>
                            </tr>
                                @empty
                                    <tr>
                                        <td colspan="8" class="text-center text-muted">
                                            <i class="fas fa-inbox fa-3x mb-3"></i>
                                            <p>No batches created yet. <a href="{{ route('admin.course.batch.create', $course) }}">Create the first batch</a></p>
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

            <!-- Quick Actions -->
            @if($statistics['active_batch'])
            <div class="mt-4">
                <div class="card" style="border-left: 4px solid #9144ff;">
                    <div class="card-body">
                        <h6 class="card-title">Quick Actions</h6>
                        <form action="{{ route('admin.course.batch.deactivate', $course) }}" method="POST" style="display: inline;">
                            @csrf
                            <button type="submit" class="btn btn-sm btn-outline-danger"
                                    onclick="return confirm('Are you sure you want to deactivate the current active batch?')">
                                <i class="fas fa-stop"></i> Deactivate Current Batch
                            </button>
                        </form>
                    </div>
                </div>
            </div>
            @endif
        </div>
    </div>
</div>

<style>
.card {
    border-radius: 10px;
    box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
}

.badge {
    border-radius: 20px;
}

.progress {
    border-radius: 10px;
}

.btn-group .btn {
    border-radius: 5px;
    margin-right: 2px;
}
</style>
@endsection
