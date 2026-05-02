@extends('backend.master')

@section('content')
<div class="container-fluid overflow-auto pt-2">
    <div class="card">
        <div class="card-header d-flex justify-content-between align-items-center">
            <h4 class="mb-0">Instructor Applications</h4>
            <div class="d-flex align-items-center">
                <span class="badge badge-info mr-2">Total: {{ $applications->total() }}</span>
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

            @if($applications->count() > 0)
                <div class="table-responsive">
                    <table class="table table-bordered table-striped">
                        <thead class="thead-dark">
                            <tr>
                                <th>SL</th>
                                <th>Name</th>
                                <th>Email</th>
                                <th>Expertise</th>
                                <th>Experience</th>
                                <th>Status</th>
                                <th>Applied Date</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($applications as $application)
                                <tr>
                                    <td>{{ $loop->iteration }}</td>
                                    <td>
                                        <strong>{{ $application->full_name }}</strong>
                                        <br>
                                        <small class="text-muted">{{ $application->phone }}</small>
                                    </td>
                                    <td>{{ $application->email }}</td>
                                    <td>
                                        @php
                                            $expertiseAreas = [
                                                'digital_marketing' => 'Digital Marketing',
                                                'web_development' => 'Web Development',
                                                'graphic_design' => 'Graphic Design',
                                                'freelancing' => 'Freelancing',
                                                'other' => 'Other'
                                            ];
                                        @endphp
                                        <span class="badge badge-primary">{{ $expertiseAreas[$application->expertise_area] ?? $application->expertise_area }}</span>
                                    </td>
                                    <td>
                                        <span class="badge badge-secondary">{{ $application->years_of_experience }}</span>
                                    </td>
                                    <td>
                                        @if($application->status == 'pending')
                                            <span class="badge badge-warning">Pending</span>
                                        @elseif($application->status == 'approved')
                                            <span class="badge badge-success">Approved</span>
                                        @elseif($application->status == 'rejected')
                                            <span class="badge badge-danger">Rejected</span>
                                        @endif
                                    </td>
                                    <td>
                                        {{ $application->created_at->format('M d, Y') }}
                                        <br>
                                        <small class="text-muted">{{ $application->created_at->format('h:i A') }}</small>
                                    </td>
                                    <td>
                                        <div class="btn-group" role="group">
                                            <a href="{{ route('admin.instructor.show', $application->id) }}" 
                                               class="btn btn-sm btn-info" title="View Details">
                                                <i class="fa fa-eye"></i>
                                            </a>
                                            
                                            @if($application->status == 'pending')
                                                <button type="button" class="btn btn-sm btn-success" 
                                                        onclick="updateStatus({{ $application->id }}, 'approved')" 
                                                        title="Approve">
                                                    <i class="fa fa-check"></i>
                                                </button>
                                                <button type="button" class="btn btn-sm btn-danger" 
                                                        onclick="updateStatus({{ $application->id }}, 'rejected')" 
                                                        title="Reject">
                                                    <i class="fa fa-times"></i>
                                                </button>
                                            @endif
                                            
                                            <button type="button" class="btn btn-sm btn-danger" 
                                                    onclick="deleteApplication({{ $application->id }})" 
                                                    title="Delete">
                                                <i class="fa fa-trash"></i>
                                            </button>
                                        </div>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                <!-- Pagination -->
                <div class="d-flex justify-content-center">
                    {{ $applications->links() }}
                </div>
            @else
                <div class="text-center py-5">
                    <i class="fas fa-chalkboard-teacher fa-3x text-muted mb-3"></i>
                    <h5 class="text-muted">No instructor applications found</h5>
                    <p class="text-muted">Instructor applications will appear here when submitted.</p>
                </div>
            @endif
        </div>
    </div>
</div>

<!-- Status Update Modal -->
<div class="modal fade" id="statusModal" tabindex="-1" role="dialog" aria-labelledby="statusModalLabel" aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="statusModalLabel">Update Application Status</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <form id="statusForm" method="POST">
                @csrf
                @method('PATCH')
                <div class="modal-body">
                    <div class="form-group">
                        <label for="status">Status</label>
                        <select name="status" id="status" class="form-control" required>
                            <option value="pending">Pending</option>
                            <option value="approved">Approved</option>
                            <option value="rejected">Rejected</option>
                        </select>
                    </div>
                    <div class="form-group">
                        <label for="admin_notes">Admin Notes (Optional)</label>
                        <textarea name="admin_notes" id="admin_notes" class="form-control" rows="3" 
                                  placeholder="Add any notes about this decision..."></textarea>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-primary">Update Status</button>
                </div>
            </form>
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
                <p>Are you sure you want to delete this application? This action cannot be undone.</p>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancel</button>
                <form id="deleteForm" method="POST" style="display: inline;">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-danger">Delete</button>
                </form>
            </div>
        </div>
    </div>
</div>

<script>
function updateStatus(applicationId, status) {
    const form = document.getElementById('statusForm');
    const statusSelect = document.getElementById('status');
    
    form.action = `/admin/instructor/${applicationId}/status`;
    statusSelect.value = status;
    
    $('#statusModal').modal('show');
}

function deleteApplication(applicationId) {
    const form = document.getElementById('deleteForm');
    form.action = `/admin/instructor/${applicationId}`;
    
    $('#deleteModal').modal('show');
}
</script>

<style>
.badge {
    font-size: 0.75rem;
}

.btn-group .btn {
    margin-right: 2px;
}

.btn-group .btn:last-child {
    margin-right: 0;
}

.table td {
    vertical-align: middle;
}

.alert {
    border-radius: 8px;
}

.card {
    border-radius: 10px;
    box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
}

.card-header {
    background: #343a40;
    color: white;
    border-radius: 10px 10px 0 0 !important;
}

.thead-dark th {
    background-color: #343a40;
    border-color: #454d55;
}

.table-striped tbody tr:nth-of-type(odd) {
    background-color: rgba(0, 0, 0, 0.02);
}

.modal-content {
    border-radius: 10px;
}

.modal-header {
    background: #343a40;
    color: white;
    border-radius: 10px 10px 0 0;
}

.btn {
    border-radius: 6px;
}
</style>
@endsection
