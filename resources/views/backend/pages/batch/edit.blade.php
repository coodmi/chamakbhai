@extends('backend.master')
@section('content')
<div class="container-fluid overflow-auto py-2">
    <div class="card">
        <div class="card-header d-flex justify-content-between align-items-center">
            <div>
                <h5 class="mb-0">Edit Batch #{{ $batch->batch_number }}</h5>
                <small class="text-muted">Course: {{ $course->title }}</small>
            </div>
            <a href="{{ route('admin.course.batch.index', $course) }}" class="btn btn-sm btn-secondary">
                <i class="fas fa-arrow-left"></i> Back to Course Batches
            </a>
        </div>
        <div class="card-body">
            <form action="{{ route('admin.course.batch.update', [$course, $batch]) }}" method="POST">
                @csrf
                <div class="row">
                    <div class="col-md-8">
                        <div class="card" style="border-left: 4px solid #9144ff;">
                            <div class="card-header" style="background-color: rgba(145, 68, 255, 0.1);">
                                <h6 class="mb-0">Batch Information</h6>
                            </div>
                            <div class="card-body">
                                <div class="row">
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label for="start_date">Start Date</label>
                                            <input type="date" 
                                                   class="form-control @error('start_date') is-invalid @enderror" 
                                                   id="start_date" 
                                                   name="start_date" 
                                                   value="{{ old('start_date', $batch->start_date?->format('Y-m-d')) }}">
                                            @error('start_date')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                            <small class="form-text text-muted">When does this batch start?</small>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label for="end_date">End Date</label>
                                            <input type="date" 
                                                   class="form-control @error('end_date') is-invalid @enderror" 
                                                   id="end_date" 
                                                   name="end_date" 
                                                   value="{{ old('end_date', $batch->end_date?->format('Y-m-d')) }}">
                                            @error('end_date')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                            <small class="form-text text-muted">When does this batch end? (Optional)</small>
                                        </div>
                                    </div>
                                </div>
                                
                                <div class="form-group">
                                    <label for="max_students">Maximum Students <span class="text-danger">*</span></label>
                                    <input type="number" 
                                           class="form-control @error('max_students') is-invalid @enderror" 
                                           id="max_students" 
                                           name="max_students" 
                                           value="{{ old('max_students', $batch->max_students) }}" 
                                           min="1" 
                                           max="1000" 
                                           required>
                                    @error('max_students')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                    <small class="form-text text-muted">
                                        Maximum number of students allowed in this batch
                                        @if($batch->enrolled_count > 0)
                                            <br><strong>Note:</strong> Currently {{ $batch->enrolled_count }} students are enrolled
                                        @endif
                                    </small>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <div class="col-md-4">
                        <div class="card" style="border-left: 4px solid #17a2b8;">
                            <div class="card-header" style="background-color: rgba(23, 162, 184, 0.1);">
                                <h6 class="mb-0">Batch Status</h6>
                            </div>
                            <div class="card-body">
                                <div class="mb-3">
                                    @if($batch->is_active)
                                        <span class="badge badge-success badge-lg">
                                            <i class="fas fa-check-circle"></i> Active Batch
                                        </span>
                                    @else
                                        <span class="badge badge-secondary badge-lg">
                                            <i class="fas fa-pause-circle"></i> Inactive Batch
                                        </span>
                                    @endif
                                </div>
                                
                                <div class="alert custom-info-alert">
                                    <h6 class="alert-heading" style="color: #6f42c1; font-weight: 600;">
                                        <i class="fas fa-chart-bar" style="color: #9144ff;"></i> Current Statistics
                                    </h6>
                                    <ul class="mb-0" style="font-size: 0.9rem; color: #495057;">
                                        <li style="margin-bottom: 4px;"><strong style="color: #343a40;">Batch Number:</strong> <span style="color: #9144ff; font-weight: 600;">#{{ $batch->batch_number }}</span></li>
                                        <li style="margin-bottom: 4px;"><strong style="color: #343a40;">Enrolled Students:</strong> <span style="color: #28a745; font-weight: 600;">{{ $batch->enrolled_count }}</span></li>
                                        <li style="margin-bottom: 4px;"><strong style="color: #343a40;">Remaining Capacity:</strong> <span style="color: #007bff; font-weight: 600;">{{ $batch->remaining_capacity }}</span></li>
                                        <li style="margin-bottom: 4px;"><strong style="color: #343a40;">Capacity Usage:</strong>
                                            <span style="color: #fd7e14; font-weight: 600;">{{ $batch->max_students > 0 ? round(($batch->enrolled_count / $batch->max_students) * 100, 1) : 0 }}%</span>
                                        </li>
                                    </ul>
                                </div>

                                @if($batch->enrolled_count > 0)
                                <div class="alert custom-warning-alert">
                                    <h6 class="alert-heading" style="color: #856404; font-weight: 600;">
                                        <i class="fas fa-exclamation-triangle" style="color: #ffc107;"></i> Important
                                    </h6>
                                    <p class="mb-0" style="font-size: 0.9rem; color: #495057; line-height: 1.5;">
                                        This batch has enrolled students. Be careful when reducing the maximum capacity below the current enrollment count.
                                    </p>
                                </div>
                                @endif
                            </div>
                        </div>
                    </div>
                </div>
                
                <div class="row mt-3">
                    <div class="col-12">
                        <div class="d-flex justify-content-between">
                            <a href="{{ route('admin.course.batch.content.edit', [$course, $batch]) }}" class="btn btn-info">
                                <i class="fas fa-cogs"></i> Manage Content
                            </a>
                            <div>
                                <a href="{{ route('admin.course.batch.index', $course) }}" class="btn btn-secondary mr-2">
                                    <i class="fas fa-times"></i> Cancel
                                </a>
                                <button type="submit" class="btn btn-primary" style="background-color: #9144ff; border-color: #9144ff;">
                                    <i class="fas fa-save"></i> Update Batch
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            </form>
        </div>
    </div>
</div>

<style>
.card {
    border-radius: 10px;
    box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
}

.form-control:focus {
    border-color: #9144ff;
    box-shadow: 0 0 0 0.2rem rgba(145, 68, 255, 0.25);
}

.alert {
    border-radius: 8px;
}

.badge-lg {
    font-size: 0.9rem;
    padding: 0.5rem 1rem;
}

.btn-primary:hover {
    background-color: #7c3aed;
    border-color: #7c3aed;
}

/* Custom alert styles with proper contrast */
.custom-info-alert {
    background-color: rgba(145, 68, 255, 0.08);
    border: 1px solid rgba(145, 68, 255, 0.3);
    border-left: 4px solid #9144ff;
    color: #495057;
    backdrop-filter: blur(10px);
}

.custom-warning-alert {
    background-color: rgba(255, 193, 7, 0.1);
    border: 1px solid rgba(255, 193, 7, 0.3);
    border-left: 4px solid #ffc107;
    color: #495057;
    backdrop-filter: blur(10px);
}

/* Ensure text readability */
.custom-info-alert ul li,
.custom-warning-alert ul li,
.custom-info-alert p,
.custom-warning-alert p {
    line-height: 1.5;
    color: #495057 !important;
}

.custom-info-alert .alert-heading,
.custom-warning-alert .alert-heading {
    margin-bottom: 0.75rem;
}

/* High contrast for important elements */
.custom-info-alert strong,
.custom-warning-alert strong {
    color: #212529 !important;
    font-weight: 600;
}
</style>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const maxStudentsInput = document.getElementById('max_students');
    const currentEnrollment = {{ $batch->enrolled_count }};
    
    maxStudentsInput.addEventListener('input', function() {
        const newMax = parseInt(this.value);
        
        if (newMax < currentEnrollment) {
            this.setCustomValidity(`Maximum students cannot be less than current enrollment (${currentEnrollment})`);
        } else {
            this.setCustomValidity('');
        }
    });
});
</script>
@endsection
