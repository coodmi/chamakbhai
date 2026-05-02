@extends('backend.master')
@section('content')
<div class="container-fluid overflow-auto py-2">
    <div class="card">
        <div class="card-header d-flex justify-content-between align-items-center">
            <h5 class="mb-0">Certificate Details</h5>
            <div>
                <a href="{{ route('admin.course.certificate') }}" class="btn btn-sm btn-secondary mr-2">
                    <i class="fas fa-arrow-left"></i> Back to Certificates
                </a>
                <a href="{{ route('admin.course.certificate.admin.download', $certificate->id) }}" class="btn btn-sm btn-success">
                    <i class="fas fa-download"></i> Download PDF
                </a>
            </div>
        </div>
        <div class="card-body">
            <div class="row">
                <div class="col-md-8">
                    <!-- Certificate Information -->
                    <div class="card mb-4">
                        <div class="card-header">
                            <h6 class="mb-0"><i class="fas fa-certificate"></i> Certificate Information</h6>
                        </div>
                        <div class="card-body">
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label><strong>Certificate ID:</strong></label>
                                        <p class="form-control-plaintext">
                                            <span class="badge badge-secondary">{{ $certificate->certificate_id }}</span>
                                        </p>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label><strong>Generation Type:</strong></label>
                                        <p class="form-control-plaintext">
                                            @if($certificate->generation_type === 'auto')
                                                <span class="badge badge-success">Automatic</span>
                                            @else
                                                <span class="badge badge-warning">Manual</span>
                                            @endif
                                        </p>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label><strong>Issue Date:</strong></label>
                                        <p class="form-control-plaintext">
                                            {{ $certificate->issued_at ? $certificate->issued_at->format('M j, Y g:i A') : 'Not issued' }}
                                        </p>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label><strong>Verification Status:</strong></label>
                                        <p class="form-control-plaintext">
                                            @if($certificate->is_verified)
                                                <span class="badge badge-success">
                                                    <i class="fas fa-check-circle"></i> Verified
                                                </span>
                                                @if($certificate->verified_at)
                                                    <small class="text-muted d-block">
                                                        Last verified: {{ $certificate->verified_at->format('M j, Y g:i A') }}
                                                    </small>
                                                @endif
                                            @else
                                                <span class="badge badge-secondary">
                                                    <i class="fas fa-clock"></i> Pending Verification
                                                </span>
                                            @endif
                                        </p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Student Information -->
                    <div class="card mb-4">
                        <div class="card-header">
                            <h6 class="mb-0"><i class="fas fa-user-graduate"></i> Student Information</h6>
                        </div>
                        <div class="card-body">
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label><strong>Student Name:</strong></label>
                                        <p class="form-control-plaintext">{{ $certificate->student->name ?? 'N/A' }}</p>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label><strong>Student Email:</strong></label>
                                        <p class="form-control-plaintext">{{ $certificate->student->email ?? 'N/A' }}</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Course Information -->
                    <div class="card mb-4">
                        <div class="card-header">
                            <h6 class="mb-0"><i class="fas fa-book"></i> Course Information</h6>
                        </div>
                        <div class="card-body">
                            <div class="row">
                                <div class="col-md-12">
                                    <div class="form-group">
                                        <label><strong>Course Title:</strong></label>
                                        <p class="form-control-plaintext">{{ $certificate->course->title ?? 'N/A' }}</p>
                                    </div>
                                </div>
                                @if($certificate->instructor)
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label><strong>Instructor:</strong></label>
                                        <p class="form-control-plaintext">{{ $certificate->instructor->name }}</p>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label><strong>Instructor Designation:</strong></label>
                                        <p class="form-control-plaintext">{{ $certificate->instructor->designation ?? 'Instructor' }}</p>
                                    </div>
                                </div>
                                @endif
                            </div>
                        </div>
                    </div>

                    <!-- Completion Criteria -->
                    @if($certificate->completion_criteria)
                    <div class="card mb-4">
                        <div class="card-header">
                            <h6 class="mb-0"><i class="fas fa-tasks"></i> Completion Criteria</h6>
                        </div>
                        <div class="card-body">
                            <div class="row">
                                @foreach($certificate->completion_criteria as $key => $value)
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label><strong>{{ ucwords(str_replace('_', ' ', $key)) }}:</strong></label>
                                        <p class="form-control-plaintext">
                                            @if(is_bool($value))
                                                <span class="badge badge-{{ $value ? 'success' : 'danger' }}">
                                                    {{ $value ? 'Yes' : 'No' }}
                                                </span>
                                            @else
                                                {{ $value }}
                                            @endif
                                        </p>
                                    </div>
                                </div>
                                @endforeach
                            </div>
                        </div>
                    </div>
                    @endif
                </div>

                <div class="col-md-4">
                    <!-- Quick Actions -->
                    <div class="card mb-4">
                        <div class="card-header">
                            <h6 class="mb-0"><i class="fas fa-bolt"></i> Quick Actions</h6>
                        </div>
                        <div class="card-body">
                            <div class="d-grid gap-2">
                                <a href="{{ route('admin.course.certificate.admin.download', $certificate->id) }}"
                                   class="btn btn-success btn-sm">
                                    <i class="fas fa-download"></i> Download PDF
                                </a>
                                <button type="button"
                                        class="btn btn-warning btn-sm"
                                        onclick="if (confirm('Are you sure you want to regenerate this certificate? This will create a new PDF.')) { document.getElementById('regenerate-form').submit(); }">
                                    <i class="fas fa-sync-alt"></i> Regenerate PDF
                                </button>
                                <a href="{{ route('certificate.verify', $certificate->certificate_id) }}"
                                   class="btn btn-secondary btn-sm"
                                   target="_blank">
                                    <i class="fas fa-check-circle"></i> Verify Certificate
                                </a>
                                <a href="{{ route('admin.course.certificate.edit', $certificate->id) }}"
                                   class="btn btn-info btn-sm">
                                    <i class="fas fa-edit"></i> Edit Certificate
                                </a>
                                <button type="button"
                                        class="btn btn-danger btn-sm"
                                        onclick="if (confirm('Are you sure you want to delete this certificate?')) { document.getElementById('delete-form').submit(); }">
                                    <i class="fas fa-trash"></i> Delete Certificate
                                </button>
                            </div>
                            <form id="delete-form" action="{{ route('admin.course.certificate.destroy', $certificate->id) }}" method="POST" class="d-none">
                                @csrf
                                @method('DELETE')
                            </form>
                            <form id="regenerate-form" action="{{ route('admin.course.certificate.regenerate.pdf', $certificate->id) }}" method="POST" class="d-none">
                                @csrf
                            </form>
                        </div>
                    </div>

                    <!-- Verification URL -->
                    <div class="card">
                        <div class="card-header">
                            <h6 class="mb-0"><i class="fas fa-link"></i> Verification URL</h6>
                        </div>
                        <div class="card-body">
                            <div class="form-group">
                                <label><strong>Public Verification Link:</strong></label>
                                <div class="input-group">
                                    <input type="text" 
                                           class="form-control form-control-sm" 
                                           value="{{ route('certificate.verify', $certificate->certificate_id) }}" 
                                           readonly 
                                           id="verification-url">
                                    <div class="input-group-append">
                                        <button class="btn btn-outline-secondary btn-sm" 
                                                type="button" 
                                                onclick="copyToClipboard('verification-url')">
                                            <i class="fas fa-copy"></i>
                                        </button>
                                    </div>
                                </div>
                                <small class="text-muted">Share this link to allow public verification of the certificate.</small>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('script')
<script>
function copyToClipboard(elementId) {
    var copyText = document.getElementById(elementId);
    copyText.select();
    copyText.setSelectionRange(0, 99999);
    document.execCommand("copy");
    
    // Show feedback
    var button = event.target.closest('button');
    var originalHtml = button.innerHTML;
    button.innerHTML = '<i class="fas fa-check"></i>';
    button.classList.add('btn-success');
    button.classList.remove('btn-outline-secondary');
    
    setTimeout(function() {
        button.innerHTML = originalHtml;
        button.classList.remove('btn-success');
        button.classList.add('btn-outline-secondary');
    }, 2000);
}
</script>
@endpush
