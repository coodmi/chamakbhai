@extends('backend.master')

@section('content')
<div class="container-fluid overflow-auto pt-2">
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h4 class="card-title mb-0">
                        <i class="fas fa-certificate me-2"></i>
                        Certificate Dashboard
                    </h4>
                    <div class="header-actions">
                        <a href="{{ route('admin.course.certificate') }}" class="btn btn-outline-primary btn-sm">
                            <i class="fas fa-list me-1"></i>
                            View All Certificates
                        </a>
                        <a href="{{ route('admin.course.certificate.form') }}" class="btn btn-primary btn-sm">
                            <i class="fas fa-plus me-1"></i>
                            Generate Certificate
                        </a>
                    </div>
                </div>
                <div class="card-body">
                    <!-- Statistics Cards -->
                    <div class="row mb-4">
                        <div class="col-lg-3 col-md-6 mb-3">
                            <div class="stats-card bg-primary">
                                <div class="stats-icon">
                                    <i class="fas fa-certificate"></i>
                                </div>
                                <div class="stats-content">
                                    <h3 class="stats-number">{{ $stats['total_certificates'] }}</h3>
                                    <p class="stats-label">Total Certificates</p>
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-3 col-md-6 mb-3">
                            <div class="stats-card bg-success">
                                <div class="stats-icon">
                                    <i class="fas fa-robot"></i>
                                </div>
                                <div class="stats-content">
                                    <h3 class="stats-number">{{ $stats['auto_generated'] }}</h3>
                                    <p class="stats-label">Auto Generated</p>
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-3 col-md-6 mb-3">
                            <div class="stats-card bg-warning">
                                <div class="stats-icon">
                                    <i class="fas fa-user-cog"></i>
                                </div>
                                <div class="stats-content">
                                    <h3 class="stats-number">{{ $stats['manually_generated'] }}</h3>
                                    <p class="stats-label">Manual Generated</p>
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-3 col-md-6 mb-3">
                            <div class="stats-card bg-info">
                                <div class="stats-icon">
                                    <i class="fas fa-calendar-month"></i>
                                </div>
                                <div class="stats-content">
                                    <h3 class="stats-number">{{ $stats['certificates_this_month'] }}</h3>
                                    <p class="stats-label">This Month</p>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Quick Actions -->
                    <div class="row mb-4">
                        <div class="col-12">
                            <div class="quick-actions-card">
                                <h5 class="card-title">
                                    <i class="fas fa-bolt me-2"></i>
                                    Quick Actions
                                </h5>
                                <div class="action-buttons">
                                    <a href="{{ route('admin.course.certificate.form') }}" class="btn btn-primary">
                                        <i class="fas fa-plus me-1"></i>
                                        Generate New Certificate
                                    </a>
                                    <a href="{{ route('admin.course.certificate.analytics') }}" class="btn btn-info">
                                        <i class="fas fa-chart-bar me-1"></i>
                                        View Analytics
                                    </a>
                                    <a href="{{ route('admin.course.certificate.export') }}" class="btn btn-success">
                                        <i class="fas fa-download me-1"></i>
                                        Export Data
                                    </a>
                                    <a href="{{ route('certificate.verify') }}" class="btn btn-secondary" target="_blank">
                                        <i class="fas fa-shield-check me-1"></i>
                                        Verify Certificate
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Recent Certificates -->
                    <div class="row">
                        <div class="col-12">
                            <div class="recent-certificates-card">
                                <div class="card-header d-flex justify-content-between align-items-center">
                                    <h5 class="card-title mb-0">
                                        <i class="fas fa-clock me-2"></i>
                                        Recent Certificates
                                    </h5>
                                    <a href="{{ route('admin.course.certificate') }}" class="btn btn-outline-primary btn-sm">
                                        View All
                                    </a>
                                </div>
                                <div class="card-body">
                                    @if($recentCertificates->count() > 0)
                                        <div class="table-responsive">
                                            <table class="table table-hover">
                                                <thead>
                                                    <tr>
                                                        <th>Certificate ID</th>
                                                        <th>Student</th>
                                                        <th>Course</th>
                                                        <th>Type</th>
                                                        <th>Issued Date</th>
                                                        <th>Actions</th>
                                                    </tr>
                                                </thead>
                                                <tbody>
                                                    @foreach($recentCertificates as $certificate)
                                                        <tr>
                                                            <td>
                                                                <span class="certificate-id">{{ $certificate->certificate_id }}</span>
                                                            </td>
                                                            <td>
                                                                <div class="student-info">
                                                                    <strong>{{ $certificate->student->name ?? 'N/A' }}</strong>
                                                                </div>
                                                            </td>
                                                            <td>
                                                                <div class="course-info">
                                                                    <span class="course-title">{{ Str::limit($certificate->course->title ?? 'N/A', 40) }}</span>
                                                                </div>
                                                            </td>
                                                            <td>
                                                                @if($certificate->generation_type === 'auto')
                                                                    <span class="badge bg-success">Auto</span>
                                                                @else
                                                                    <span class="badge bg-warning">Manual</span>
                                                                @endif
                                                            </td>
                                                            <td>
                                                                <span class="issued-date">{{ $certificate->issued_at ? $certificate->issued_at->format('M j, Y') : 'Not issued' }}</span>
                                                            </td>
                                                            <td>
                                                                <div class="action-buttons">
                                                                    <a href="{{ route('admin.course.certificate.admin.download', $certificate->id) }}"
                                                                       class="btn btn-sm btn-outline-primary"
                                                                       title="Download">
                                                                        <i class="fas fa-download"></i>
                                                                    </a>
                                                                    <a href="{{ route('certificate.verify', $certificate->certificate_id) }}"
                                                                       class="btn btn-sm btn-outline-secondary"
                                                                       target="_blank"
                                                                       title="Verify">
                                                                        <i class="fas fa-check-circle"></i>
                                                                    </a>
                                                                    <a href="{{ route('admin.course.certificate.edit', $certificate->id) }}"
                                                                       class="btn btn-sm btn-outline-info"
                                                                       title="Edit">
                                                                        <i class="fas fa-edit"></i>
                                                                    </a>
                                                                </div>
                                                            </td>
                                                        </tr>
                                                    @endforeach
                                                </tbody>
                                            </table>
                                        </div>
                                    @else
                                        <div class="empty-state text-center py-4">
                                            <i class="fas fa-certificate fa-3x text-muted mb-3"></i>
                                            <h5 class="text-muted">No certificates issued yet</h5>
                                            <p class="text-muted">Certificates will appear here once students complete courses or you generate them manually.</p>
                                            <a href="{{ route('admin.course.certificate.form') }}" class="btn btn-primary">
                                                <i class="fas fa-plus me-1"></i>
                                                Generate First Certificate
                                            </a>
                                        </div>
                                    @endif
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
.stats-card {
    border-radius: 12px;
    padding: 1.5rem;
    color: white;
    display: flex;
    align-items: center;
    box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
    transition: transform 0.3s ease;
}

.stats-card:hover {
    transform: translateY(-2px);
}

.stats-icon {
    font-size: 2.5rem;
    margin-right: 1rem;
    opacity: 0.8;
}

.stats-content h3 {
    font-size: 2rem;
    font-weight: bold;
    margin-bottom: 0.25rem;
}

.stats-content p {
    margin-bottom: 0;
    opacity: 0.9;
}

.quick-actions-card {
    background: white;
    border-radius: 12px;
    padding: 1.5rem;
    box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
}

.action-buttons {
    display: flex;
    gap: 1rem;
    flex-wrap: wrap;
    margin-top: 1rem;
}

.recent-certificates-card {
    background: white;
    border-radius: 12px;
    box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
    overflow: hidden;
}

.recent-certificates-card .card-header {
    background: #f8f9fa;
    padding: 1rem 1.5rem;
    border-bottom: 1px solid #e9ecef;
}

.recent-certificates-card .card-body {
    padding: 0;
}

.certificate-id {
    font-family: monospace;
    font-weight: bold;
    color: #9144ff;
}

.student-info strong {
    color: #495057;
}

.course-title {
    color: #495057;
    font-weight: 500;
}

.issued-date {
    color: #6c757d;
    font-size: 0.9rem;
}

.action-buttons {
    display: flex;
    gap: 0.25rem;
}

.header-actions {
    display: flex;
    gap: 0.5rem;
}

@media (max-width: 768px) {
    .header-actions {
        flex-direction: column;
    }
    
    .action-buttons {
        flex-direction: column;
    }
    
    .stats-card {
        margin-bottom: 1rem;
    }
}
</style>
@endsection
