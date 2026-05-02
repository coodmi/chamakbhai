@extends('backend.master')
@section('content')
<div class="container-fluid overflow-auto pt-2">
    <div class="card">
        <div class="card-header d-flex justify-content-between align-items-center">
            <div>
                <h5 class="mb-0">Batch #{{ $batch->batch_number }} Details</h5>
                <small class="text-muted">Course: {{ $course->title }}</small>
            </div>
            <div>
                <a href="{{ route('admin.course.batch.index', $course) }}" class="btn btn-sm btn-secondary mr-2">
                    <i class="fas fa-arrow-left"></i> Back to Course Batches
                </a>
                <a href="{{ route('admin.course.batch.edit', [$course, $batch]) }}" class="btn btn-sm btn-warning">
                    <i class="fas fa-edit"></i> Edit Batch
                </a>
            </div>
        </div>
        <div class="card-body">
            <!-- Batch Overview -->
            <div class="row mb-4">
                <div class="col-md-3">
                    <div class="card text-center" style="border-left: 4px solid #9144ff;">
                        <div class="card-body">
                            <h3 class="text-primary">{{ $batch->batch_number }}</h3>
                            <p class="mb-0">Batch Number</p>
                        </div>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="card text-center" style="border-left: 4px solid #28a745;">
                        <div class="card-body">
                            <h3 class="text-success">{{ $batch->enrolled_count }}</h3>
                            <p class="mb-0">Enrolled Students</p>
                        </div>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="card text-center" style="border-left: 4px solid #ffc107;">
                        <div class="card-body">
                            <h3 class="text-warning">{{ $batch->max_students }}</h3>
                            <p class="mb-0">Maximum Capacity</p>
                        </div>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="card text-center" style="border-left: 4px solid #17a2b8;">
                        <div class="card-body">
                            <h3 class="text-info">{{ $batch->remaining_capacity }}</h3>
                            <p class="mb-0">Remaining Spots</p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Batch Information -->
            <div class="row mb-4">
                <div class="col-md-6">
                    <div class="card">
                        <div class="card-header" style="background-color: rgba(145, 68, 255, 0.1);">
                            <h6 class="mb-0"><i class="fas fa-info-circle"></i> Batch Information</h6>
                        </div>
                        <div class="card-body">
                            <table class="table table-borderless">
                                <tr>
                                    <td><strong>Status:</strong></td>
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
                                </tr>
                                <tr>
                                    <td><strong>Start Date:</strong></td>
                                    <td>{{ $batch->start_date ? $batch->start_date->format('F d, Y') : 'Not set' }}</td>
                                </tr>
                                <tr>
                                    <td><strong>End Date:</strong></td>
                                    <td>{{ $batch->end_date ? $batch->end_date->format('F d, Y') : 'Not set' }}</td>
                                </tr>
                                <tr>
                                    <td><strong>Created:</strong></td>
                                    <td>{{ $batch->created_at->format('F d, Y \a\t g:i A') }}</td>
                                </tr>
                            </table>
                        </div>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="card">
                        <div class="card-header" style="background-color: rgba(40, 167, 69, 0.1);">
                            <h6 class="mb-0"><i class="fas fa-chart-pie"></i> Capacity Overview</h6>
                        </div>
                        <div class="card-body">
                            <div class="progress mb-3" style="height: 30px;">
                                @php
                                    $percentage = $batch->max_students > 0 ? ($batch->enrolled_count / $batch->max_students) * 100 : 0;
                                    $progressColor = $percentage >= 90 ? '#dc3545' : ($percentage >= 70 ? '#ffc107' : '#9144ff');
                                @endphp
                                <div class="progress-bar" role="progressbar" 
                                     style="width: {{ $percentage }}%; background-color: {{ $progressColor }};" 
                                     aria-valuenow="{{ $batch->enrolled_count }}" 
                                     aria-valuemin="0" 
                                     aria-valuemax="{{ $batch->max_students }}">
                                    {{ round($percentage, 1) }}%
                                </div>
                            </div>
                            <div class="d-flex justify-content-between">
                                <span><strong>Enrolled:</strong> {{ $batch->enrolled_count }}</span>
                                <span><strong>Available:</strong> {{ $batch->remaining_capacity }}</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Enrolled Students -->
            <div class="card">
                <div class="card-header" style="background-color: rgba(23, 162, 184, 0.1);">
                    <h6 class="mb-0"><i class="fas fa-users"></i> Enrolled Students ({{ $batch->enrolled_count }})</h6>
                </div>
                <div class="card-body">
                    @if($batch->studentCourses->count() > 0)
                        <div class="table-responsive">
                            <table class="table table-striped">
                                <thead>
                                    <tr>
                                        <th>#</th>
                                        <th>Student Name</th>
                                        <th>Email</th>
                                        <th>Phone</th>
                                        <th>Paid Amount</th>
                                        <th>Enrollment Date</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($batch->studentCourses as $enrollment)
                                        <tr>
                                            <td>{{ $loop->iteration }}</td>
                                            <td>
                                                <strong>{{ $enrollment->student->name ?? 'N/A' }}</strong>
                                            </td>
                                            <td>{{ $enrollment->student->email ?? 'N/A' }}</td>
                                            <td>{{ $enrollment->student->phone ?? 'N/A' }}</td>
                                            <td>
                                                <span class="badge badge-success">
                                                    ৳{{ number_format($enrollment->paid_amount, 2) }}
                                                </span>
                                            </td>
                                            <td>{{ $enrollment->created_at->format('M d, Y') }}</td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    @else
                        <div class="text-center text-muted py-4">
                            <i class="fas fa-user-slash fa-3x mb-3"></i>
                            <p>No students enrolled in this batch yet.</p>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>

<style>
.card {
    border-radius: 10px;
    box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
    margin-bottom: 1rem;
}

.progress {
    border-radius: 15px;
}

.table td {
    vertical-align: middle;
}

.badge {
    border-radius: 20px;
}
</style>
@endsection
