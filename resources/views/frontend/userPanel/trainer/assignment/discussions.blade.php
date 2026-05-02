@extends('frontend.master')

@section('title')
Assignment Discussions
@endsection

@push('style')
@include('frontend.userPanel.trainer.includes.dashboard-style')
<style>
    /* Assignment Discussions Page Specific Styles */
    .discussion-card {
        background: rgba(255, 255, 255, 0.98);
        backdrop-filter: blur(15px);
        border: 1px solid rgba(145, 68, 255, 0.1);
        border-radius: 16px;
        box-shadow: 0 4px 16px rgba(145, 68, 255, 0.08);
        padding: 24px;
        margin-bottom: 20px;
        transition: all 0.3s ease;
        position: relative;
        overflow: hidden;
    }

    .discussion-card::before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        bottom: 0;
        background: linear-gradient(135deg, rgba(145, 68, 255, 0.01) 0%, rgba(145, 68, 255, 0.02) 100%);
        pointer-events: none;
        z-index: 1;
    }

    .discussion-card > * {
        position: relative;
        z-index: 2;
    }



    .discussion-header {
        display: flex;
        justify-content: space-between;
        align-items: flex-start;
        margin-bottom: 16px;
        gap: 15px;
    }

    .discussion-content {
        display: flex;
        align-items: center;
        gap: 20px;
    }

    .discussion-info {
        flex: 1;
    }

    .assignment-title {
        font-size: 1.25rem;
        font-weight: 600;
        color: var(--text-primary);
        margin: 0 0 8px 0;
        line-height: 1.4;
    }

    .course-badge {
        background: rgba(145, 68, 255, 0.1);
        color: var(--primary-color);
        padding: 6px 12px;
        border-radius: 20px;
        font-size: 0.875rem;
        font-weight: 500;
        border: 1px solid rgba(145, 68, 255, 0.2);
        backdrop-filter: blur(10px);
        white-space: nowrap;
        flex-shrink: 0;
    }

    .discussion-stats {
        display: flex;
        flex-wrap: wrap;
        gap: 20px;
        margin: 16px 0;
    }

    .stat-item {
        display: flex;
        align-items: center;
        gap: 8px;
        color: var(--text-secondary);
        font-size: 0.875rem;
        font-weight: 500;
    }

    .stat-item i {
        color: var(--primary-color);
        width: 16px;
        text-align: center;
    }

    .unread-badge {
        background: linear-gradient(135deg, var(--danger-color) 0%, #dc2626 100%);
        color: white;
        padding: 4px 10px;
        border-radius: 12px;
        font-size: 0.75rem;
        font-weight: 600;
        margin-left: 8px;
        box-shadow: 0 2px 8px rgba(239, 68, 68, 0.3);
        animation: pulse 2s infinite;
    }

    @keyframes pulse {
        0%, 100% { opacity: 1; }
        50% { opacity: 0.8; }
    }

    .discussion-actions {
        display: flex;
        justify-content: flex-end;
        align-items: center;
        gap: 12px;
        flex-shrink: 0;
    }

    .btn-view-discussion {
        background: linear-gradient(135deg, #9144ff 0%, #7c3aed 100%);
        color: white;
        padding: 12px 24px;
        border-radius: 12px;
        text-decoration: none;
        font-size: 0.95rem;
        font-weight: 600;
        transition: all 0.3s ease;
        border: none;
        cursor: pointer;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 10px;
        box-shadow: 0 4px 16px rgba(145, 68, 255, 0.25);
        backdrop-filter: blur(10px);
        position: relative;
        overflow: hidden;
        min-width: 180px;
    }

    .btn-view-discussion::before {
        content: '';
        position: absolute;
        top: 0;
        left: -100%;
        width: 100%;
        height: 100%;
        background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.2), transparent);
        transition: left 0.5s ease;
    }

    .btn-view-discussion:hover::before {
        left: 100%;
    }

    .btn-view-discussion:hover {
        transform: translateY(-2px);
        box-shadow: 0 8px 25px rgba(145, 68, 255, 0.35);
        color: white;
        text-decoration: none;
        background: linear-gradient(135deg, #a855f7 0%, #8b5cf6 100%);
    }

    .btn-view-discussion:active {
        transform: translateY(0);
        box-shadow: 0 4px 16px rgba(145, 68, 255, 0.25);
    }

    .btn-view-discussion i {
        font-size: 1rem;
        transition: transform 0.3s ease;
    }

    .btn-view-discussion:hover i {
        transform: scale(1.1);
    }

    .btn-back {
        background: rgba(255, 255, 255, 0.9);
        color: var(--text-secondary);
        padding: 10px 20px;
        border-radius: 10px;
        text-decoration: none;
        font-size: 0.875rem;
        font-weight: 600;
        transition: all 0.3s ease;
        border: 1px solid rgba(145, 68, 255, 0.1);
        display: inline-flex;
        align-items: center;
        gap: 8px;
        backdrop-filter: blur(10px);
    }

    .btn-back:hover {
        background: rgba(145, 68, 255, 0.1);
        color: var(--primary-color);
        border-color: rgba(145, 68, 255, 0.2);
        text-decoration: none;
        transform: translateY(-1px);
    }

    .page-header-card {
        background: rgba(255, 255, 255, 0.98);
        backdrop-filter: blur(15px);
        border: 1px solid rgba(145, 68, 255, 0.1);
        border-radius: 16px;
        box-shadow: 0 4px 16px rgba(145, 68, 255, 0.08);
        padding: 30px;
        margin-bottom: 30px;
        position: relative;
        overflow: hidden;
    }

    .page-header-card::before {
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

    .page-header-card > * {
        position: relative;
        z-index: 2;
    }

    .page-header-content {
        display: flex;
        justify-content: space-between;
        align-items: flex-start;
        gap: 20px;
        flex-wrap: wrap;
    }

    .page-title {
        color: var(--text-primary);
        font-size: 28px;
        font-weight: 700;
        margin: 0 0 8px 0;
        background: linear-gradient(135deg, var(--primary-color) 0%, var(--primary-dark) 100%);
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
        background-clip: text;
    }

    .page-subtitle {
        color: var(--text-secondary);
        margin: 0;
        font-size: 16px;
        font-weight: 500;
    }

    /* Responsive Design */
    @media (max-width: 768px) {
        .page-header-card {
            padding: 20px;
            margin-bottom: 20px;
        }

        .page-header-content {
            flex-direction: column;
            align-items: flex-start;
            gap: 15px;
        }

        .page-title {
            font-size: 24px;
        }

        .page-subtitle {
            font-size: 14px;
        }

        .discussion-card {
            padding: 20px;
            margin-bottom: 15px;
        }

        .discussion-header {
            flex-direction: column;
            align-items: flex-start;
            gap: 10px;
        }

        .assignment-title {
            font-size: 1.1rem;
        }

        .discussion-content {
            flex-direction: column;
            align-items: flex-start;
            gap: 15px;
        }

        .discussion-stats {
            flex-direction: column;
            gap: 10px;
        }

        .discussion-actions {
            align-self: flex-end;
            width: 100%;
            justify-content: center;
        }

        .btn-view-discussion,
        .btn-back {
            padding: 10px 20px;
            font-size: 0.85rem;
            min-width: 160px;
        }

        .btn-view-discussion {
            width: 100%;
            max-width: 200px;
        }
    }

    @media (max-width: 576px) {
        .page-header-card {
            padding: 16px;
        }

        .discussion-card {
            padding: 16px;
        }

        .assignment-title {
            font-size: 1rem;
        }

        .course-badge {
            font-size: 0.8rem;
            padding: 4px 8px;
        }

        .stat-item {
            font-size: 0.8rem;
        }

        .unread-badge {
            font-size: 0.7rem;
            padding: 3px 8px;
        }
    }
</style>
@endpush

@section('content')
<div class="trainer-dashboard">
    <div class="container-fluid custom-container">
        <div class="row">
            <!-- Left Sidebar -->
            @include('frontend.userPanel.trainer.trainerNavbar')

            <!-- Right Content -->
            <div class="col-md-9 col-lg-10">
                <span class="openNav" onclick="openNav()">
                    <i class="fas fa-bars"></i>
                </span>

                <div class="main-content">
                    <!-- Page Header -->
                    <div class="page-header-card">
                        <div class="page-header-content">
                            <div>
                                <h1 class="page-title">Assignment Discussions</h1>
                                <p class="page-subtitle">Manage student discussions and provide real-time support</p>
                            </div>
                            <a href="{{ route('trainer.assignment.index') }}" class="btn-back">
                                <i class="fas fa-arrow-left"></i> Back to Assignments
                            </a>
                        </div>
                    </div>

                    <!-- Success Alert -->
                    @if(session('success'))
                        <div class="alert alert-success alert-dismissible fade show" role="alert">
                            {{ session('success') }}
                            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                        </div>
                    @endif

                    <!-- Discussions Content -->
                    @if($assignmentsWithDiscussions->count() > 0)
                        <div class="discussions-container">
                            @foreach($assignmentsWithDiscussions as $assignment)
                                <div class="discussion-card">
                                    <div class="discussion-header">
                                        <div class="flex-grow-1">
                                            <h3 class="assignment-title">{{ $assignment->title }}</h3>
                                            <span class="course-badge">{{ $assignment->course->title ?? 'Course' }}</span>
                                        </div>
                                        @if($assignment->unread_count > 0)
                                            <span class="unread-badge">{{ $assignment->unread_count }} new</span>
                                        @endif
                                    </div>

                                    <div class="discussion-content">
                                        <div class="discussion-info">
                                            @if($assignment->description)
                                                <p class="text-muted mb-3" style="color: var(--text-secondary) !important;">{{ Str::limit($assignment->description, 120) }}</p>
                                            @endif

                                            <div class="discussion-stats">
                                                <div class="stat-item">
                                                    <i class="fas fa-comments"></i>
                                                    <span>{{ $assignment->discussion_count }} messages</span>
                                                </div>
                                                <div class="stat-item">
                                                    <i class="fas fa-calendar"></i>
                                                    <span>Due: {{ $assignment->deadline ? \Carbon\Carbon::parse($assignment->deadline)->format('M j, Y') : 'No due date' }}</span>
                                                </div>
                                                @if($assignment->unread_count > 0)
                                                    <div class="stat-item">
                                                        <i class="fas fa-bell" style="color: var(--danger-color) !important;"></i>
                                                        <span style="color: var(--danger-color) !important; font-weight: 600;">{{ $assignment->unread_count }} unread</span>
                                                    </div>
                                                @endif
                                            </div>
                                        </div>

                                        <div class="discussion-actions">
                                            <a href="{{ route('trainer.assignment.discussion.detail', $assignment->id) }}"
                                               class="btn-view-discussion">
                                                <i class="fas fa-eye"></i> View Discussion
                                            </a>
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        </div>

                        <!-- Pagination -->
                        @if($assignmentsWithDiscussions->hasPages())
                            <div class="d-flex justify-content-center mt-4">
                                {{ $assignmentsWithDiscussions->links() }}
                            </div>
                        @endif
                    @else
                        <!-- Empty State -->
                        <div class="discussion-card">
                            <div class="empty-state">
                                <i class="fas fa-comments"></i>
                                <h5>No Active Discussions</h5>
                                <p>There are no assignment discussions yet. Students will appear here when they start asking questions about assignments.</p>
                                <a href="{{ route('trainer.assignment.index') }}" class="btn-view-discussion">
                                    </i> View All Assignments
                                </a>
                            </div>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('script')
@include('frontend.userPanel.trainer.includes.dashboard-script')

<script>
    // Auto-refresh page every 30 seconds to show new discussions
    setInterval(function() {
        // Only refresh if there are no unread messages being viewed
        if (!document.hidden) {
            location.reload();
        }
    }, 30000);
</script>
@endpush
