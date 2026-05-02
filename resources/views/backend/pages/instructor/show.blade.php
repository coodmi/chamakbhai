@extends('backend.master')

@section('content')
<div class="container-fluid overflow-auto pt-2">
    <div class="row">
        <div class="col-md-8">
            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h4 class="mb-0">Instructor Application Details</h4>
                    <a href="{{ route('admin.instructor.index') }}" class="btn btn-sm btn-secondary">
                        <i class="fa fa-arrow-left"></i> Back to List
                    </a>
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

                    <div class="row">
                        <div class="col-md-6">
                            <div class="info-group">
                                <label class="info-label">Full Name</label>
                                <p class="info-value">{{ $application->full_name }}</p>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="info-group">
                                <label class="info-label">Email Address</label>
                                <p class="info-value">
                                    <a href="mailto:{{ $application->email }}">{{ $application->email }}</a>
                                </p>
                            </div>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-6">
                            <div class="info-group">
                                <label class="info-label">Phone Number</label>
                                <p class="info-value">
                                    <a href="tel:{{ $application->phone }}">{{ $application->phone }}</a>
                                </p>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="info-group">
                                <label class="info-label">LinkedIn Profile</label>
                                <p class="info-value">
                                    @if($application->linkedin_profile)
                                        <a href="{{ $application->linkedin_profile }}" target="_blank">View LinkedIn Profile</a>
                                    @else
                                        <span class="text-muted">Not provided</span>
                                    @endif
                                </p>
                            </div>
                        </div>
                    </div>

                    @if($application->address)
                        <div class="info-group">
                            <label class="info-label">Address</label>
                            <div class="info-value-text">
                                {{ $application->address }}
                            </div>
                        </div>
                    @endif

                    <div class="row">
                        <div class="col-md-6">
                            <div class="info-group">
                                <label class="info-label">Expertise Area</label>
                                <p class="info-value">
                                    @php
                                        $expertiseAreas = [
                                            'digital_marketing' => 'Digital Marketing',
                                            'web_development' => 'Web Development',
                                            'graphic_design' => 'Graphic Design',
                                            'freelancing' => 'Freelancing',
                                            'other' => 'Other'
                                        ];
                                    @endphp
                                    <span class="badge badge-primary badge-lg">{{ $expertiseAreas[$application->expertise_area] ?? $application->expertise_area }}</span>
                                </p>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="info-group">
                                <label class="info-label">Years of Experience</label>
                                <p class="info-value">
                                    <span class="badge badge-secondary badge-lg">{{ $application->years_of_experience }}</span>
                                </p>
                            </div>
                        </div>
                    </div>

                    <div class="info-group">
                        <label class="info-label">Fiverr & Upwork Profile</label>
                        <p class="info-value">
                            <a href="{{ $application->fiverr_upwork_profile }}" target="_blank" class="btn btn-sm btn-outline-success">
                                <i class="fa fa-external-link-alt"></i> View Profile
                            </a>
                        </p>
                    </div>

                    <div class="info-group">
                        <label class="info-label">Why do you want to join as an instructor?</label>
                        <div class="info-value-text">
                            {{ $application->why_join }}
                        </div>
                    </div>

                    @if($application->portfolio)
                        <div class="info-group">
                            <label class="info-label">Portfolio</label>
                            <p class="info-value">
                                <a href="{{ Storage::url($application->portfolio) }}" target="_blank" class="btn btn-sm btn-outline-primary">
                                    <i class="fa fa-download"></i> Download Portfolio
                                </a>
                            </p>
                        </div>
                    @endif

                    <div class="row">
                        <div class="col-md-6">
                            <div class="info-group">
                                <label class="info-label">Application Date</label>
                                <p class="info-value">{{ $application->created_at->format('F d, Y \a\t h:i A') }}</p>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="info-group">
                                <label class="info-label">Last Updated</label>
                                <p class="info-value">{{ $application->updated_at->format('F d, Y \a\t h:i A') }}</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card">
                <div class="card-header">
                    <h5 class="mb-0">Application Status</h5>
                </div>
                <div class="card-body">
                    <div class="status-section">
                        <div class="current-status">
                            <label class="info-label">Current Status</label>
                            <div class="status-badge-large">
                                @if($application->status == 'pending')
                                    <span class="badge badge-warning badge-lg">
                                        <i class="fa fa-clock"></i> Pending Review
                                    </span>
                                @elseif($application->status == 'approved')
                                    <span class="badge badge-success badge-lg">
                                        <i class="fa fa-check"></i> Approved
                                    </span>
                                @elseif($application->status == 'rejected')
                                    <span class="badge badge-danger badge-lg">
                                        <i class="fa fa-times"></i> Rejected
                                    </span>
                                @endif
                            </div>
                        </div>

                        @if($application->admin_notes)
                            <div class="admin-notes">
                                <label class="info-label">Admin Notes</label>
                                <div class="notes-content">
                                    {{ $application->admin_notes }}
                                </div>
                            </div>
                        @endif

                        <div class="action-buttons">
                            <button type="button" class="btn btn-primary btn-block" onclick="showStatusModal()">
                                <i class="fa fa-edit"></i> Update Status
                            </button>
                            
                            <button type="button" class="btn btn-danger btn-block mt-2" onclick="showDeleteModal()">
                                <i class="fa fa-trash"></i> Delete Application
                            </button>
                        </div>
                    </div>
                </div>
            </div>

            <div class="card mt-3">
                <div class="card-header">
                    <h5 class="mb-0">Quick Actions</h5>
                </div>
                <div class="card-body">
                    <a href="mailto:{{ $application->email }}" class="btn btn-outline-primary btn-block">
                        <i class="fa fa-envelope"></i> Send Email
                    </a>
                    <a href="tel:{{ $application->phone }}" class="btn btn-outline-success btn-block mt-2">
                        <i class="fa fa-phone"></i> Call Applicant
                    </a>
                    @if($application->linkedin_profile)
                        <a href="{{ $application->linkedin_profile }}" target="_blank" class="btn btn-outline-info btn-block mt-2">
                            <i class="fab fa-linkedin"></i> View LinkedIn
                        </a>
                    @endif
                    <a href="{{ $application->fiverr_upwork_profile }}" target="_blank" class="btn btn-outline-warning btn-block mt-2">
                        <i class="fa fa-briefcase"></i> View Freelance Profile
                    </a>
                    @if($application->portfolio)
                        <a href="{{ Storage::url($application->portfolio) }}" target="_blank" class="btn btn-outline-secondary btn-block mt-2">
                            <i class="fa fa-file-pdf"></i> View Portfolio
                        </a>
                    @endif
                </div>
            </div>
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
            <form action="{{ route('admin.instructor.update-status', $application->id) }}" method="POST">
                @csrf
                @method('PATCH')
                <div class="modal-body">
                    <div class="form-group">
                        <label for="status">Status</label>
                        <select name="status" id="status" class="form-control" required>
                            <option value="pending" {{ $application->status == 'pending' ? 'selected' : '' }}>Pending</option>
                            <option value="approved" {{ $application->status == 'approved' ? 'selected' : '' }}>Approved</option>
                            <option value="rejected" {{ $application->status == 'rejected' ? 'selected' : '' }}>Rejected</option>
                        </select>
                    </div>
                    <div class="form-group">
                        <label for="admin_notes">Admin Notes</label>
                        <textarea name="admin_notes" id="admin_notes" class="form-control" rows="3" 
                                  placeholder="Add any notes about this decision...">{{ $application->admin_notes }}</textarea>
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
                <p>Are you sure you want to delete this application from <strong>{{ $application->full_name }}</strong>?</p>
                <p class="text-danger"><small>This action cannot be undone.</small></p>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancel</button>
                <form action="{{ route('admin.instructor.destroy', $application->id) }}" method="POST" style="display: inline;">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-danger">Delete Application</button>
                </form>
            </div>
        </div>
    </div>
</div>

<script>
function showStatusModal() {
    $('#statusModal').modal('show');
}

function showDeleteModal() {
    $('#deleteModal').modal('show');
}
</script>

<style>
.info-group {
    margin-bottom: 20px;
}

.info-label {
    font-weight: 600;
    color: #495057;
    font-size: 0.9rem;
    margin-bottom: 5px;
    display: block;
}

.info-value {
    color: #212529;
    margin-bottom: 0;
    font-size: 1rem;
}

.info-value-text {
    background: #f8f9fa;
    padding: 15px;
    border-radius: 8px;
    border-left: 4px solid #007bff;
    color: #495057;
    line-height: 1.6;
}

.status-section {
    text-align: center;
}

.current-status {
    margin-bottom: 20px;
}

.status-badge-large .badge {
    font-size: 1rem;
    padding: 10px 15px;
}

.badge-lg {
    font-size: 1rem !important;
    padding: 10px 15px !important;
}

.admin-notes {
    margin-bottom: 20px;
    text-align: left;
}

.notes-content {
    background: #f8f9fa;
    padding: 12px;
    border-radius: 6px;
    border-left: 4px solid #6c757d;
    font-style: italic;
}

.action-buttons {
    margin-top: 20px;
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

.alert {
    border-radius: 8px;
}
</style>
@endsection
