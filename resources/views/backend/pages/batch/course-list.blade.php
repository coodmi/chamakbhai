@extends('backend.master')
@section('content')
<div class="container-fluid overflow-auto pt-2">
    <div class="card">
        <div class="card-header">
            <h5 class="mb-0">Batch Management</h5>
            <small class="text-muted">Select a course to manage its batches</small>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-bordered table-striped">
                    <thead style="background-color: #9144ff; color: white;">
                        <tr>
                            <th width="5%">SL</th>
                            <th width="60%">Course Title</th>
                            <th width="15%">Total Batches</th>
                            <th width="20%">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($courses as $course)
                            <tr>
                                <td>{{ $loop->iteration }}</td>
                                <td>
                                    <div>
                                        <strong>{{ $course->title }}</strong>
                                        @if($course->activeBatch)
                                            <br><small class="text-success">
                                                <i class="fas fa-check-circle"></i> 
                                                Active Batch: #{{ $course->activeBatch->batch_number }}
                                            </small>
                                        @else
                                            <br><small class="text-warning">
                                                <i class="fas fa-exclamation-triangle"></i> 
                                                No active batch
                                            </small>
                                        @endif
                                    </div>
                                </td>
                                <td>
                                    <span class="badge badge-info badge-lg">
                                        {{ $course->batches->count() }} 
                                        {{ $course->batches->count() == 1 ? 'Batch' : 'Batches' }}
                                    </span>
                                </td>
                                <td>
                                    <div class="btn-group" role="group">
                                        <a href="{{ route('admin.course.batch.index', $course) }}"
                                           class="btn btn-sm btn-primary"
                                           title="View Batches"
                                           style="background-color: #9144ff; border-color: #9144ff;">
                                            <i class="fas fa-eye"></i> View
                                        </a>
                                        <a href="{{ route('admin.course.edit', [$course->id, $course->slug]) }}"
                                           class="btn btn-sm btn-warning"
                                           title="Edit Course">
                                            <i class="fas fa-edit"></i> Edit
                                        </a>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="text-center text-muted py-4">
                                    <i class="fas fa-inbox fa-3x mb-3"></i>
                                    <p>No courses found. <a href="{{ route('admin.course.create') }}">Create your first course</a></p>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<!-- Delete Confirmation Modal -->
<div class="modal fade" id="deleteModal" tabindex="-1" role="dialog" aria-labelledby="deleteModalLabel" aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="deleteModalLabel">Confirm Delete</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <p>Are you sure you want to delete the course "<span id="courseName"></span>"?</p>
                <p class="text-danger"><strong>Warning:</strong> This action cannot be undone and will also delete all associated batches and enrollments.</p>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancel</button>
                <form id="deleteForm" method="POST" style="display: inline;">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-danger">Delete Course</button>
                </form>
            </div>
        </div>
    </div>
</div>

<style>
.card {
    border-radius: 10px;
    box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
}

.badge-lg {
    font-size: 0.9rem;
    padding: 0.5rem 1rem;
    border-radius: 20px;
}

.btn-group .btn {
    border-radius: 5px;
    margin-right: 2px;
}

.btn-primary:hover {
    background-color: #7c3aed !important;
    border-color: #7c3aed !important;
}

.table td {
    vertical-align: middle;
}
</style>

<script>
function confirmDelete(courseName, deleteUrl) {
    document.getElementById('courseName').textContent = courseName;
    document.getElementById('deleteForm').action = deleteUrl;
    $('#deleteModal').modal('show');
}
</script>
@endsection
