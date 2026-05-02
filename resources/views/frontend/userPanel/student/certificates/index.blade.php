@extends('frontend.master')

@section('title')
My Certificates
@endsection

@push('style')
<style>
    :root {
        --primary-color: #9144ff;
        --primary-light: rgba(145, 68, 255, 0.1);
        --primary-dark: #7c3aed;
        --success-color: #10b981;
        --warning-color: #f59e0b;
        --danger-color: #ef4444;
        --glass-bg: rgba(255, 255, 255, 0.1);
        --glass-border: rgba(255, 255, 255, 0.2);
        --text-primary: #1f2937;
        --text-secondary: #6b7280;
        --text-muted: #9ca3af;
        --bg-light: #f8fafc;
        --bg-white: #ffffff;
        --border-light: #e5e7eb;
        --shadow-sm: 0 1px 2px 0 rgba(0, 0, 0, 0.05);
        --shadow-md: 0 4px 6px -1px rgba(0, 0, 0, 0.1), 0 2px 4px -1px rgba(0, 0, 0, 0.06);
        --shadow-lg: 0 10px 15px -3px rgba(0, 0, 0, 0.1), 0 4px 6px -2px rgba(0, 0, 0, 0.05);
    }

    .student-dashboard {
        background: var(--bg-light);
        min-height: 100vh;
        padding: 20px 0;
    }

    .student-dashboard .row {
        margin: 0;
        display: flex;
        flex-wrap: wrap;
    }

    .student-dashboard .col-md-3,
    .student-dashboard .col-lg-2 {
        padding-right: 15px;
        padding-left: 15px;
    }

    .student-dashboard .col-md-9,
    .student-dashboard .col-lg-10 {
        padding-right: 15px;
        padding-left: 15px;
        flex: 0 0 auto;
    }

    /* Ensure proper Bootstrap grid behavior */
    @media (min-width: 768px) {
        .student-dashboard .col-md-3 {
            flex: 0 0 25%;
            max-width: 25%;
        }

        .student-dashboard .col-md-9 {
            flex: 0 0 75%;
            max-width: 75%;
        }
    }

    @media (min-width: 992px) {
        .student-dashboard .col-lg-2 {
            flex: 0 0 16.666667%;
            max-width: 16.666667%;
        }

        .student-dashboard .col-lg-10 {
            flex: 0 0 83.333333%;
            max-width: 83.333333%;
        }
    }

    .custom-container {
        max-width: 1400px;
        margin: 0 auto;
        padding: 0 20px;
    }

    .my-certificates-page {
        padding: 0;
    }

    .page-header {
        background: var(--bg-white);
        border: 1px solid var(--border-light);
        border-radius: 16px;
        padding: 32px;
        margin-bottom: 32px;
        box-shadow: var(--shadow-md);
        position: relative;
        overflow: hidden;
    }

    .page-header::before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        bottom: 0;
        background: linear-gradient(135deg, rgba(145, 68, 255, 0.02) 0%, rgba(145, 68, 255, 0.01) 100%);
        pointer-events: none;
        z-index: 1;
    }

    .page-header > * {
        position: relative;
        z-index: 2;
    }

    .page-title {
        font-size: 2rem;
        font-weight: 700;
        color: var(--text-primary);
        margin: 0 0 8px 0;
        display: flex;
        align-items: center;
        gap: 16px;
    }

    .page-title i {
        color: var(--primary-color);
        font-size: 1.75rem;
    }

    .page-subtitle {
        color: var(--text-secondary);
        font-size: 1rem;
        margin: 0;
    }

    .certificates-section {
        background: var(--bg-white);
        border: 1px solid var(--border-light);
        border-radius: 16px;
        padding: 32px;
        margin-bottom: 32px;
        box-shadow: var(--shadow-md);
        position: relative;
        overflow: hidden;
    }

    .certificates-section::before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        bottom: 0;
        background: linear-gradient(135deg, rgba(145, 68, 255, 0.02) 0%, rgba(145, 68, 255, 0.01) 100%);
        pointer-events: none;
        z-index: 1;
    }

    .certificates-section > * {
        position: relative;
        z-index: 2;
    }

    .section-title {
        color: var(--text-primary);
        font-size: 1.5rem;
        font-weight: 600;
        margin-bottom: 24px;
        display: flex;
        align-items: center;
        gap: 12px;
    }

    .section-title i {
        color: var(--primary-color);
        font-size: 1.25rem;
    }

    .certificate-card {
        background: rgba(255, 255, 255, 0.95);
        backdrop-filter: blur(15px);
        border: 1px solid rgba(145, 68, 255, 0.1);
        border-radius: 16px;
        padding: 24px;
        margin-bottom: 20px;
        transition: all 0.3s ease;
        box-shadow: 0 4px 16px rgba(145, 68, 255, 0.08);
        position: relative;
        overflow: hidden;
    }

    .certificate-card::before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        bottom: 0;
        background: linear-gradient(135deg, rgba(145, 68, 255, 0.02) 0%, rgba(145, 68, 255, 0.01) 100%);
        pointer-events: none;
        z-index: 1;
    }

    .certificate-card > * {
        position: relative;
        z-index: 2;
    }

    .certificate-card:hover {
        transform: translateY(-4px);
        box-shadow: 0 12px 32px rgba(145, 68, 255, 0.15);
        border-color: rgba(145, 68, 255, 0.2);
    }

    .progress-card {
        background: rgba(255, 255, 255, 0.95);
        backdrop-filter: blur(15px);
        border: 1px solid rgba(145, 68, 255, 0.1);
        border-radius: 16px;
        padding: 20px;
        transition: all 0.3s ease;
        box-shadow: 0 4px 16px rgba(145, 68, 255, 0.08);
        position: relative;
        overflow: hidden;
    }

    .progress-card::before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        bottom: 0;
        background: linear-gradient(135deg, rgba(145, 68, 255, 0.02) 0%, rgba(145, 68, 255, 0.01) 100%);
        pointer-events: none;
        z-index: 1;
    }

    .progress-card > * {
        position: relative;
        z-index: 2;
    }

    .progress-card:hover {
        transform: translateY(-4px);
        box-shadow: 0 12px 32px rgba(145, 68, 255, 0.15);
        border-color: rgba(145, 68, 255, 0.2);
    }

    .empty-state {
        text-align: center;
        padding: 60px 20px;
        color: var(--text-secondary);
    }

    .empty-icon {
        font-size: 4rem;
        color: var(--primary-color);
        margin-bottom: 24px;
        opacity: 0.7;
    }

    .btn-primary {
        background: var(--primary-color);
        border-color: var(--primary-color);
        color: white;
        font-weight: 600;
        padding: 12px 24px;
        border-radius: 8px;
        transition: all 0.3s ease;
    }

    .btn-primary:hover {
        background: var(--primary-dark);
        border-color: var(--primary-dark);
        transform: translateY(-1px);
        box-shadow: 0 4px 12px rgba(145, 68, 255, 0.3);
    }

    .badge-success {
        background: var(--success-color);
        color: white;
        padding: 6px 12px;
        border-radius: 20px;
        font-size: 0.85rem;
        font-weight: 600;
    }

    .badge-secondary {
        background: var(--text-muted);
        color: white;
        padding: 6px 12px;
        border-radius: 20px;
        font-size: 0.85rem;
        font-weight: 600;
    }

    /* Sidebar styling */
    #sidebar {
        background: rgba(255, 255, 255, 0.98) !important;
        backdrop-filter: blur(15px) !important;
        border: 1px solid rgba(145, 68, 255, 0.1) !important;
        border-radius: 16px !important;
        box-shadow: 0 4px 16px rgba(145, 68, 255, 0.08) !important;
        padding: 20px 0 !important;
        position: relative !important;
        overflow: hidden !important;
        height: fit-content !important;
        border-right: none !important;
        width: auto !important;
    }

    #sidebar::before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        bottom: 0;
        background: linear-gradient(180deg, rgba(145, 68, 255, 0.01) 0%, rgba(145, 68, 255, 0.02) 100%);
        pointer-events: none;
        z-index: 1;
    }

    #sidebar .nav {
        position: relative !important;
        z-index: 2 !important;
        padding: 0 !important;
        margin: 0 !important;
        list-style: none !important;
        flex-direction: column !important;
    }

    #sidebar .nav-item {
        margin-bottom: 4px;
        position: relative;
    }

    #sidebar .nav-link {
        display: flex;
        align-items: center;
        padding: 12px 20px;
        color: var(--text-secondary);
        text-decoration: none;
        font-weight: 500;
        font-size: 0.9rem;
        border-radius: 0;
        transition: all 0.3s ease;
        position: relative;
        overflow: hidden;
    }

    #sidebar .nav-link::before {
        content: '';
        position: absolute;
        left: 0;
        top: 0;
        bottom: 0;
        width: 3px;
        background: var(--primary-color);
        transform: scaleY(0);
        transition: transform 0.3s ease;
    }

    #sidebar .nav-link i {
        margin-right: 12px;
        font-size: 1rem;
        width: 20px;
        text-align: center;
        color: var(--text-muted);
        transition: all 0.3s ease;
    }

    #sidebar .nav-link:hover {
        background: rgba(145, 68, 255, 0.08);
        color: var(--primary-color);
        text-decoration: none;
    }

    #sidebar .nav-link:hover i {
        color: var(--primary-color);
        transform: scale(1.1);
    }

    #sidebar .nav-link:hover::before {
        transform: scaleY(1);
    }

    #sidebar .nav-item.active .nav-link {
        background: rgba(145, 68, 255, 0.12);
        color: var(--primary-color);
        font-weight: 600;
    }

    #sidebar .nav-item.active .nav-link i {
        color: var(--primary-color);
    }

    #sidebar .nav-item.active .nav-link::before {
        transform: scaleY(1);
    }

    /* Responsive Design */
    @media (max-width: 767.98px) {
        .student-dashboard .col-md-3,
        .student-dashboard .col-lg-2 {
            flex: 0 0 auto;
            max-width: 100%;
            width: 100%;
        }

        .student-dashboard .col-md-9,
        .student-dashboard .col-lg-10 {
            flex: 0 0 auto;
            max-width: 100%;
            width: 100%;
        }

        #sidebar {
            margin-bottom: 20px !important;
            border-radius: 12px !important;
            padding: 16px 0 !important;
            width: 100% !important;
            position: relative !important;
            height: auto !important;
            overflow: visible !important;
        }

        .page-title {
            font-size: 2rem;
        }

        .section-title {
            font-size: 1.5rem;
        }

        .certificate-header {
            flex-direction: column;
            gap: 12px;
        }

        .certificate-actions {
            justify-content: center;
        }

        .progress-header {
            flex-direction: column;
            gap: 8px;
        }

        .course-title {
            margin-bottom: 0.5rem;
        }
    }
</style>
@endpush

@section('content')
<div class="student-dashboard">
    <div class="container-fluid custom-container">
        <div class="row">
            <!-- Left Sidebar -->
            @include('frontend.userPanel.student.navebar')

            <!-- Right Content -->
            <div class="col-md-9 col-lg-10 my-certificates-page">
                <!-- Page Header -->
                <div class="page-header">
                    <h1 class="page-title">
                        <i class="fas fa-award"></i>
                        My Certificates
                    </h1>
                    <p class="page-subtitle">View and download your course completion certificates</p>
                </div>

                    @if(session('success'))
                        <div class="alert alert-success alert-dismissible fade show" role="alert">
                            <i class="fas fa-check-circle me-2"></i>
                            {{ session('success') }}
                            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                        </div>
                    @endif

                    @if(session('error'))
                        <div class="alert alert-danger alert-dismissible fade show" role="alert">
                            <i class="fas fa-exclamation-triangle me-2"></i>
                            {{ session('error') }}
                            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                        </div>
                    @endif

                    @if(session('info'))
                        <div class="alert alert-info alert-dismissible fade show" role="alert">
                            <i class="fas fa-info-circle me-2"></i>
                            {{ session('info') }}
                            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                        </div>
                    @endif

                <!-- Earned Certificates Section -->
                @if($certificates->count() > 0)
                    <div class="certificates-section">
                        <h2 class="section-title">
                            <i class="fas fa-award"></i>
                            Earned Certificates ({{ $certificates->count() }})
                        </h2>
                            
                            <div class="row">
                                @foreach($certificates as $certificate)
                                    <div class="col-md-6 col-lg-4 mb-4">
                                        <div class="certificate-card glass-card">
                                            <div class="certificate-header">
                                                <div class="certificate-icon">
                                                    <i class="fas fa-certificate"></i>
                                                </div>
                                                <div class="certificate-badge">
                                                    <span class="badge badge-success">Certified</span>
                                                </div>
                                            </div>
                                            
                                            <div class="certificate-body">
                                                <h5 class="certificate-course">{{ $certificate->course->title ?? 'Course Title' }}</h5>
                                                <p class="certificate-id">ID: {{ $certificate->certificate_id }}</p>
                                                <p class="certificate-date">
                                                    <i class="fas fa-calendar me-1"></i>
                                                    Issued: {{ $certificate->issued_at->format('M j, Y') }}
                                                </p>
                                                <p class="certificate-instructor">
                                                    <i class="fas fa-user-tie me-1"></i>
                                                    {{ $certificate->instructor->name ?? 'Course Instructor' }}
                                                </p>
                                            </div>
                                            
                                            <div class="certificate-actions">
                                                <a href="{{ route('student.certificates.download', $certificate->id) }}" 
                                                   class="btn btn-primary btn-sm">
                                                    <i class="fas fa-download me-1"></i>
                                                    Download
                                                </a>
                                                <a href="{{ route('student.certificates.show', $certificate->id) }}" 
                                                   class="btn btn-outline-primary btn-sm">
                                                    <i class="fas fa-eye me-1"></i>
                                                    View
                                                </a>
                                                <a href="{{ route('certificate.verify', $certificate->certificate_id) }}" 
                                                   class="btn btn-outline-secondary btn-sm" target="_blank">
                                                    <i class="fas fa-shield-check me-1"></i>
                                                    Verify
                                                </a>
                                            </div>
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    @endif

                <!-- Course Progress Section -->
                <div class="course-progress-section">
                    <h2 class="section-title">
                        <i class="fas fa-graduation-cap"></i>
                        Course Progress & Certificate Eligibility
                    </h2>
                        
                        @if(count($eligibilityData) > 0)
                            <div class="row">
                                @foreach($eligibilityData as $courseId => $data)
                                    <div class="col-md-6 col-lg-4 mb-4">
                                        <div class="progress-card glass-card">
                                            <div class="progress-header">
                                                <h5 class="course-title">{{ $data['course']->title ?? 'Course Title' }}</h5>
                                                @if($data['has_certificate'])
                                                    <span class="badge badge-success">
                                                        <i class="fas fa-certificate me-1"></i>
                                                        Certified
                                                    </span>
                                                @else
                                                    <span class="badge badge-secondary">
                                                        <i class="fas fa-clock me-1"></i>
                                                        In Progress
                                                    </span>
                                                @endif
                                            </div>
                                            
                                            <div class="progress-body">
                                                @if($data['has_certificate'])
                                                    <p class="text-success">
                                                        <i class="fas fa-trophy me-2"></i>
                                                        Congratulations! You've earned your certificate for this course.
                                                    </p>
                                                @else
                                                    <p class="text-muted">
                                                        Complete all course requirements to earn your certificate.
                                                    </p>
                                                @endif
                                            </div>
                                            
                                            <div class="progress-actions">
                                                @if($data['has_certificate'])
                                                    <a href="{{ route('student.certificates.show', $data['certificate']->id) }}"
                                                       class="btn btn-success btn-sm">
                                                        <i class="fas fa-certificate me-1"></i>
                                                        View Certificate
                                                    </a>
                                                @else
                                                    <button type="button" class="btn btn-outline-secondary btn-sm" disabled>
                                                        <i class="fas fa-lock me-1"></i>
                                                        Complete Course
                                                    </button>
                                                @endif
                                            </div>
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        @else
                            <div class="empty-state">
                                <div class="empty-icon">
                                    <i class="fas fa-graduation-cap"></i>
                                </div>
                                <h4>No Enrolled Courses</h4>
                                <p>You haven't enrolled in any courses yet. Start learning to earn certificates!</p>
                                <a href="{{ route('recorded.courses') }}" class="btn btn-primary">
                                    <i class="fas fa-search me-1"></i>
                                    Browse Courses
                                </a>
                            </div>
                        @endif
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
