@extends('frontend.master')

@section('title')
    Assignment Details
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

    /* Sidebar Navigation Styling */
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
        padding-left: 15px !important;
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
        padding: 0 15px;
        flex-direction: column;
        gap: 5px;
        position: relative;
        z-index: 2;
    }

    #sidebar .nav-item {
        margin: 0;
        border-radius: 12px;
        transition: all 0.3s ease;
    }

    #sidebar .nav-item.active {
        background: linear-gradient(135deg, var(--primary-color), var(--primary-dark));
        box-shadow: 0 4px 12px rgba(145, 68, 255, 0.3);
        transform: translateY(-1px);
    }

    #sidebar .nav-item.active .nav-link {
        color: white !important;
        font-weight: 600;
    }

    #sidebar .nav-item.active .nav-link i {
        color: white !important;
    }

    #sidebar .nav-item:hover:not(.active) {
        background: var(--primary-light);
        transform: translateY(-1px);
        box-shadow: 0 2px 8px rgba(145, 68, 255, 0.15);
    }

    #sidebar .nav-link {
        color: var(--text-primary) !important;
        padding: 12px 16px !important;
        border-radius: 12px !important;
        font-weight: 500 !important;
        font-size: 0.9rem !important;
        display: flex !important;
        align-items: center !important;
        gap: 12px !important;
        transition: all 0.3s ease !important;
        text-decoration: none !important;
        border: none !important;
        background: none !important;
    }

    #sidebar .nav-link:hover {
        color: var(--primary-color) !important;
        text-decoration: none !important;
    }

    #sidebar .nav-link i {
        color: var(--primary-color) !important;
        font-size: 1.1rem !important;
        width: 20px !important;
        text-align: center !important;
        transition: all 0.3s ease !important;
    }

    .assignment-container {
        padding: 20px;
    }

    .assignment-card {
        background: var(--bg-white);
        border: 1px solid var(--border-light);
        border-radius: 12px;
        box-shadow: var(--shadow-md);
        margin-bottom: 20px;
        overflow: hidden;
    }

    .assignment-header {
        background: linear-gradient(135deg, var(--primary-color), var(--primary-light));
        color: white;
        padding: 20px;
        border-bottom: none;
    }

    .assignment-header h4 {
        margin: 0;
        font-weight: 600;
        font-size: 1.25rem;
    }

    .deadline-badge {
        background: rgba(255, 255, 255, 0.2);
        padding: 8px 16px;
        border-radius: 20px;
        font-size: 0.9rem;
        font-weight: 500;
    }

    .assignment-content {
        padding: 24px;
    }

    .assignment-description {
        font-size: 1rem;
        line-height: 1.6;
        color: var(--text-primary);
        margin-bottom: 20px;
    }

    .file-attachments {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
        gap: 12px;
        margin: 20px 0;
    }

    .file-item {
        background: #f8f9fa;
        border: 2px dashed var(--border-light);
        border-radius: 8px;
        padding: 16px;
        text-align: center;
        transition: all 0.3s ease;
    }

    .file-item:hover {
        border-color: var(--primary-color);
        background: var(--primary-light);
    }

    .file-item a {
        color: var(--primary-color);
        text-decoration: none;
        font-weight: 500;
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 8px;
    }

    .file-item a:hover {
        color: var(--primary-color);
        text-decoration: none;
    }

    .feedback-section {
        border-top: 1px solid var(--border-light);
        padding-top: 24px;
        margin-top: 24px;
    }

    .feedback-header {
        display: flex;
        align-items: center;
        gap: 10px;
        margin-bottom: 20px;
        color: var(--text-primary);
    }

    .feedback-header h5 {
        margin: 0;
        font-weight: 600;
    }

    .feedback-item {
        background: #f8f9fa;
        border-radius: 8px;
        padding: 16px;
        margin-bottom: 12px;
        border-left: 4px solid var(--primary-color);
    }

    .feedback-author {
        display: flex;
        align-items: center;
        gap: 12px;
        margin-bottom: 8px;
    }

    .feedback-avatar {
        width: 40px;
        height: 40px;
        border-radius: 50%;
        border: 2px solid var(--border-light);
        background: #f0f0f0;
    }

    .feedback-meta {
        flex: 1;
    }

    .feedback-name {
        font-weight: 600;
        color: var(--text-primary);
        margin: 0;
    }

    .feedback-time {
        font-size: 0.85rem;
        color: var(--text-secondary);
    }

    .feedback-text {
        color: var(--text-primary);
        line-height: 1.5;
    }

    .feedback-form {
        background: #f8f9fa;
        border-radius: 8px;
        padding: 20px;
        margin-top: 20px;
    }

    .submission-sidebar {
        background: var(--bg-white);
        border: 1px solid var(--border-light);
        border-radius: 12px;
        box-shadow: var(--shadow-md);
        padding: 24px;
        position: sticky;
        top: 20px;
    }

    .submission-header {
        border-bottom: 2px solid var(--border-light);
        padding-bottom: 12px;
        margin-bottom: 20px;
    }

    .submission-header h5 {
        margin: 0;
        color: var(--text-primary);
        font-weight: 600;
    }

    .file-upload-area {
        background: #f8f9fa;
        border: 2px dashed var(--border-light);
        border-radius: 8px;
        padding: 20px;
        text-align: center;
        margin: 16px 0;
        transition: all 0.3s ease;
    }

    .file-upload-area:hover {
        border-color: var(--primary-color);
        background: var(--primary-light);
    }

    .submitted-file {
        background: var(--primary-light);
        border: 2px solid var(--primary-color);
        border-radius: 8px;
        padding: 16px;
        margin: 16px 0;
        text-align: center;
    }

    .submitted-file a {
        color: var(--primary-color);
        text-decoration: none;
        font-weight: 500;
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 8px;
    }

    .btn-submit {
        background: linear-gradient(135deg, var(--success-color), #059669);
        border: none;
        color: white;
        padding: 12px 24px;
        border-radius: 12px;
        font-weight: 600;
        width: 100%;
        transition: all 0.3s ease;
        box-shadow: 0 4px 12px rgba(16, 185, 129, 0.3);
        font-size: 0.9rem;
    }

    .btn-submit:hover {
        background: linear-gradient(135deg, #059669, var(--success-color));
        color: white;
        transform: translateY(-2px);
        box-shadow: 0 6px 16px rgba(16, 185, 129, 0.4);
    }

    .btn-unsubmit {
        background: linear-gradient(135deg, var(--danger-color), #dc2626);
        border: none;
        color: white;
        padding: 12px 24px;
        border-radius: 12px;
        font-weight: 600;
        width: 100%;
        transition: all 0.3s ease;
        box-shadow: 0 4px 12px rgba(239, 68, 68, 0.3);
        font-size: 0.9rem;
    }

    .btn-unsubmit:hover {
        background: linear-gradient(135deg, #dc2626, var(--danger-color));
        color: white;
        transform: translateY(-2px);
        box-shadow: 0 6px 16px rgba(239, 68, 68, 0.4);
    }

    .btn-primary {
        background: linear-gradient(135deg, var(--primary-color), var(--primary-dark)) !important;
        border: none !important;
        color: white !important;
        padding: 8px 16px !important;
        border-radius: 8px !important;
        font-weight: 600 !important;
        transition: all 0.3s ease !important;
        box-shadow: 0 2px 8px rgba(145, 68, 255, 0.3) !important;
    }

    .btn-primary:hover {
        background: linear-gradient(135deg, var(--primary-dark), var(--primary-color)) !important;
        color: white !important;
        transform: translateY(-1px) !important;
        box-shadow: 0 4px 12px rgba(145, 68, 255, 0.4) !important;
    }

    .alert-message {
        padding: 12px 16px;
        border-radius: 8px;
        margin-bottom: 16px;
        font-weight: 500;
    }

    .alert-success {
        background: rgba(16, 185, 129, 0.1);
        color: var(--success-color);
        border: 1px solid rgba(16, 185, 129, 0.2);
    }

    .alert-error {
        background: rgba(239, 68, 68, 0.1);
        color: var(--danger-color);
        border: 1px solid rgba(239, 68, 68, 0.2);
    }

    /* Responsive Design */
    @media (max-width: 767.98px) {
        .student-dashboard .row {
            flex-direction: column;
        }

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

        .assignment-container {
            padding: 10px;
        }

        .file-attachments {
            grid-template-columns: 1fr;
        }

        .submission-sidebar {
            margin-top: 20px;
            position: static;
        }

        .assignment-card {
            margin-bottom: 20px;
        }
    }

    @media (max-width: 576px) {
        .assignment-container {
            padding: 5px;
        }

        .assignment-card,
        .submission-sidebar {
            padding: 16px;
        }

        .assignment-header {
            padding: 16px;
        }

        .assignment-header h4 {
            font-size: 1.1rem;
        }

        .deadline-badge {
            font-size: 0.8rem;
            padding: 6px 12px;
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
            <div class="col-md-9 col-lg-10">
                <div class="assignment-container">
                    <div class="row">
                        <div class="col-lg-8 col-md-7">
            <div class="assignment-card">
                <div class="assignment-header">
                    <div class="d-flex justify-content-between align-items-center">
                        <h4>Assignment Details</h4>
                        <div class="deadline-badge">
                            <i class="fas fa-clock mr-1"></i>
                            Deadline: {{ Carbon\Carbon::parse($assignment->deadline)->format('d M Y') }}
                        </div>
                    </div>
                </div>

                <div class="assignment-content">
                    <div class="assignment-description">
                        {{ $assignment->content }}
                    </div>

                    @if($assignment->file || $assignment->file_1 || $assignment->file_2)
                        <h6 class="mb-3"><i class="fas fa-paperclip mr-2"></i>Attachments</h6>
                        <div class="file-attachments">
                            @isset($assignment->file)
                            <div class="file-item">
                                @php
                                    $file_0 = $assignment->file;
                                    $fileName_0 = basename($file_0);
                                @endphp
                                <a href="{{ $file_0 }}" download>
                                    <i class="fas fa-download"></i>
                                    {{ $fileName_0 }}
                                </a>
                            </div>
                            @endisset
                            @isset($assignment->file_1)
                            <div class="file-item">
                                @php
                                    $file_1 = $assignment->file_1;
                                    $fileName_1 = basename($file_1);
                                @endphp
                                <a href="{{ $file_1 }}" download>
                                    <i class="fas fa-download"></i>
                                    {{ $fileName_1 }}
                                </a>
                            </div>
                            @endisset
                            @isset($assignment->file_2)
                            <div class="file-item">
                                @php
                                    $file_2 = $assignment->file_2;
                                    $fileName_2 = basename($file_2);
                                @endphp
                                <a href="{{ $file_2 }}" download>
                                    <i class="fas fa-download"></i>
                                    {{ $fileName_2 }}
                                </a>
                            </div>
                            @endisset
                        </div>
                    @endif

                    <div class="feedback-section">
                        <div class="feedback-header">
                            <i class="fas fa-comments"></i>
                            <h5>Class Discussions</h5>
                        </div>

                        <div class="feedback-list">
                            @if (!$feedbacks->isEmpty())
                                @foreach ($feedbacks as $feedback)
                                    <div class="feedback-item">
                                        <div class="feedback-author">
                                            <img src="{{ $feedback->student?->avatar }}" class="feedback-avatar" alt="Student Avatar">
                                            <div class="feedback-meta">
                                                <div class="feedback-name">{{ $feedback->student?->first_name }} {{ $feedback->student?->last_name }}</div>
                                                <div class="feedback-time">{{ $feedback->created_at->diffForHumans() }}</div>
                                            </div>
                                        </div>
                                        <div class="feedback-text">{{ $feedback->feedback }}</div>
                                    </div>
                                @endforeach
                                <div class="d-flex justify-content-end mt-3">
                                    {{ $feedbacks->links('vendor.pagination.bootstrap-4') }}
                                </div>
                            @else
                                <div class="text-center py-4">
                                    <i class="fas fa-comments" style="font-size: 3rem; color: var(--text-secondary); opacity: 0.5;"></i>
                                    <p class="text-muted mt-2">No discussions yet! Be the first to comment.</p>
                                </div>
                            @endif
                        </div>

                        <div class="feedback-form">
                            <form action="{{ route('assignment.feedback.store',$assignment->id) }}" method="POST">
                                @csrf
                                <div class="error-message mb-3">
                                    @if (session('feedback'))
                                        <div class="alert-message alert-success">
                                            <i class="fas fa-check-circle mr-2"></i>{{ session('feedback') }}
                                        </div>
                                    @endif
                                </div>
                                <div class="input-group">
                                    <input type="text" class="form-control @error('feedback') is-invalid @enderror"
                                           id="feedback" name="feedback" value="{{ old('feedback') }}"
                                           placeholder="Share your thoughts or ask a question..." autocomplete="off">
                                    <div class="input-group-append">
                                        <button class="btn btn-primary" type="submit">
                                            <i class="fas fa-paper-plane mr-1"></i>Send
                                        </button>
                                    </div>
                                </div>
                                @error('feedback')
                                    <div class="alert-message alert-error mt-2">
                                        <i class="fas fa-exclamation-circle mr-2"></i>{{ $message }}
                                    </div>
                                @enderror
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-lg-4 col-md-5">
            <div class="submission-sidebar">
                <div class="submission-header">
                    <h5><i class="fas fa-upload mr-2"></i>Your Submission</h5>
                </div>

                <!-- Error/Success Messages -->
                <div class="error-message">
                    @error('answer')
                        <div class="alert-message alert-error">
                            <i class="fas fa-exclamation-circle mr-2"></i>{{ $message }}
                        </div>
                    @enderror
                    @if (session('submit'))
                        <div class="alert-message alert-success">
                            <i class="fas fa-check-circle mr-2"></i>{{ session('submit') }}
                        </div>
                    @endif
                    @if (session('unsubmit'))
                        <div class="alert-message alert-success">
                            <i class="fas fa-check-circle mr-2"></i>{{ session('unsubmit') }}
                        </div>
                    @endif
                </div>

                @if($answer->isEmpty())
                    <!-- Upload Form -->
                    <form action="{{ route('assignment.submit',$assignment->id) }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        <div class="file-upload-area">
                            <i class="fas fa-cloud-upload-alt" style="font-size: 2rem; color: var(--text-secondary); margin-bottom: 8px;"></i>
                            <p class="mb-2">Choose your assignment file</p>
                            <input type="file" name="answer" value="{{ old('answer') }}"
                                   class="form-control-file @error('answer') is-invalid @enderror"
                                   id="answer" accept=".pdf,.doc,.docx,.txt,.zip,.rar">
                            <small class="text-muted">Supported formats: PDF, DOC, DOCX, TXT, ZIP, RAR</small>
                        </div>
                        <button class="btn-submit" type="submit">
                            <i class="fas fa-upload mr-2"></i>Submit Assignment
                        </button>
                    </form>
                @else
                    <!-- Submitted File Display -->
                    <div class="submitted-file">
                        @php
                            $filePath = $answer->first()->answer;
                            $fileName = basename($filePath);
                        @endphp
                        <i class="fas fa-file-alt" style="font-size: 2rem; margin-bottom: 8px;"></i>
                        <p class="mb-2"><strong>Submitted File:</strong></p>
                        <a href="{{ $filePath }}" download>
                            <i class="fas fa-download"></i>
                            {{ $fileName }}
                        </a>
                    </div>

                    <form action="{{ route('assignment.unsubmit',$assignment->id) }}" method="POST">
                        @csrf
                        <button class="btn-unsubmit" type="submit"
                                onclick="return confirm('Are you sure you want to unsubmit this assignment?')">
                            <i class="fas fa-times mr-2"></i>Unsubmit Assignment
                        </button>
                    </form>
                @endif

                <!-- Assignment Info -->
                <div class="mt-4 pt-3" style="border-top: 1px solid var(--border-light);">
                    <h6 class="mb-3">Assignment Information</h6>
                    <div class="d-flex justify-content-between mb-2">
                        <span class="text-muted">Course:</span>
                        <span class="font-weight-bold">{{ $assignment->course->title }}</span>
                    </div>
                    <div class="d-flex justify-content-between mb-2">
                        <span class="text-muted">Status:</span>
                        <span class="badge {{ $answer->isEmpty() ? 'badge-warning' : 'badge-success' }}">
                            {{ $answer->isEmpty() ? 'Not Submitted' : 'Submitted' }}
                        </span>
                    </div>
                    <div class="d-flex justify-content-between">
                        <span class="text-muted">Deadline:</span>
                        <span class="font-weight-bold text-danger">
                            {{ Carbon\Carbon::parse($assignment->deadline)->format('M d, Y') }}
                        </span>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
    // Auto-hide success/error messages after 5 seconds
    function hideErrorsAfterDelay() {
        const errorElements = document.querySelectorAll('.error-message .alert-message');
        errorElements.forEach(errorElement => {
            setTimeout(() => {
                errorElement.style.opacity = '0';
                errorElement.style.transition = 'opacity 0.5s ease';
                setTimeout(() => {
                    errorElement.style.display = 'none';
                }, 500);
            }, 5000);
        });
    }

    // File input enhancement
    const fileInput = document.getElementById('answer');
    if (fileInput) {
        fileInput.addEventListener('change', function(e) {
            const file = e.target.files[0];
            if (file) {
                const uploadArea = fileInput.closest('.file-upload-area');
                const fileName = file.name;
                const fileSize = (file.size / 1024 / 1024).toFixed(2); // Convert to MB

                // Update upload area to show selected file
                uploadArea.innerHTML = `
                    <i class="la la-file-text" style="font-size: 2rem; color: var(--success-color); margin-bottom: 8px;"></i>
                    <p class="mb-1"><strong>Selected File:</strong></p>
                    <p class="mb-1">${fileName}</p>
                    <small class="text-muted">Size: ${fileSize} MB</small>
                    <input type="file" name="answer" class="form-control-file d-none" id="answer" value="${file}">
                `;
            }
        });
    }

    hideErrorsAfterDelay();
});
</script>
@endsection
