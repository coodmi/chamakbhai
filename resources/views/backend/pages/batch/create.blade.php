@extends('backend.master')
@section('content')
<div class="container-fluid overflow-auto py-2">
    <div class="card">
        <div class="card-header d-flex justify-content-between align-items-center">
            <div>
                <h5 class="mb-0">Create New Batch</h5>
                <small class="text-muted">Course: {{ $course->title }}</small>
            </div>
            <a href="{{ route('admin.course.batch.index', $course) }}" class="btn btn-sm btn-secondary">
                <i class="fas fa-arrow-left"></i> Back to Course Batches
            </a>
        </div>
        <div class="card-body">
            <form action="{{ route('admin.course.batch.store', $course) }}" method="POST">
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
                                                   value="{{ old('start_date', $course->start_date) }}">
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
                                                   value="{{ old('end_date') }}">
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
                                           value="{{ old('max_students', 50) }}" 
                                           min="1" 
                                           max="1000" 
                                           required>
                                    @error('max_students')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                    <small class="form-text text-muted">Maximum number of students allowed in this batch</small>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <div class="col-md-4">
                        <div class="card" style="border-left: 4px solid #28a745;">
                            <div class="card-header" style="background-color: rgba(40, 167, 69, 0.1);">
                                <h6 class="mb-0">Important Notes</h6>
                            </div>
                            <div class="card-body">
                                <div class="alert custom-info-alert">
                                    <h6 class="alert-heading" style="color: #6f42c1; font-weight: 600;">
                                        <i class="fas fa-info-circle" style="color: #9144ff;"></i> What happens when you create a new batch?
                                    </h6>
                                    <ul class="mb-0" style="font-size: 0.9rem; color: #495057;">
                                        <li style="margin-bottom: 4px;">The current active batch will be automatically deactivated</li>
                                        <li style="margin-bottom: 4px;">This new batch will become the active batch</li>
                                        <li style="margin-bottom: 4px;">New student enrollments will be assigned to this batch</li>
                                        <li style="margin-bottom: 4px;">You can always reactivate previous batches if needed</li>
                                    </ul>
                                </div>

                                <div class="alert custom-warning-alert">
                                    <h6 class="alert-heading" style="color: #856404; font-weight: 600;">
                                        <i class="fas fa-exclamation-triangle" style="color: #ffc107;"></i> Current Course Info
                                    </h6>
                                    <ul class="mb-0" style="font-size: 0.9rem; color: #495057;">
                                        <li style="margin-bottom: 4px;"><strong style="color: #343a40;">Course:</strong> {{ $course->title }}</li>
                                        <li style="margin-bottom: 4px;"><strong style="color: #343a40;">Current Batch:</strong>
                                            @if($course->activeBatch)
                                                <span style="color: #28a745; font-weight: 600;">#{{ $course->activeBatch->batch_number }}</span>
                                            @else
                                                <span style="color: #6c757d; font-style: italic;">None (This will be the first batch)</span>
                                            @endif
                                        </li>
                                        <li style="margin-bottom: 4px;"><strong style="color: #343a40;">Total Students:</strong> <span style="color: #007bff; font-weight: 600;">{{ $course->total_enrolled_students }}</span></li>
                                    </ul>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                
                <div class="row mt-3">
                    <div class="col-12">
                        <div class="d-flex justify-content-end">
                            <a href="{{ route('admin.course.batch.index', $course) }}" class="btn btn-secondary mr-2">
                                <i class="fas fa-times"></i> Cancel
                            </a>
                            <button type="submit" class="btn btn-primary" style="background-color: #9144ff; border-color: #9144ff;">
                                <i class="fas fa-plus"></i> Create Batch
                            </button>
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
.custom-warning-alert ul li {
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
    // Auto-calculate end date based on course duration if available
    const startDateInput = document.getElementById('start_date');
    const endDateInput = document.getElementById('end_date');
    
    startDateInput.addEventListener('change', function() {
        if (this.value && !endDateInput.value) {
            // Add 3 months to start date as default duration
            const startDate = new Date(this.value);
            const endDate = new Date(startDate);
            endDate.setMonth(endDate.getMonth() + 3);
            
            endDateInput.value = endDate.toISOString().split('T')[0];
        }
    });
});
</script>
@endsection
