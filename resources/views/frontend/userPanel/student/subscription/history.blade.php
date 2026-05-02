@extends('frontend.master')

@section('title')
Subscription History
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

    .subscription-history {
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

    .breadcrumb-nav {
        display: flex;
        align-items: center;
        gap: 8px;
        margin-top: 16px;
    }

    .breadcrumb-nav a {
        color: var(--primary-color);
        text-decoration: none;
        font-weight: 500;
        transition: all 0.3s ease;
    }

    .breadcrumb-nav a:hover {
        color: var(--primary-dark);
    }

    .breadcrumb-nav span {
        color: var(--text-muted);
    }

    .history-card {
        background: rgba(255, 255, 255, 0.95);
        backdrop-filter: blur(15px);
        border: 1px solid rgba(145, 68, 255, 0.15);
        border-radius: 16px;
        padding: 32px;
        margin-bottom: 32px;
        position: relative;
        overflow: hidden;
        box-shadow: 0 4px 16px rgba(145, 68, 255, 0.1);
    }

    .history-card::before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        bottom: 0;
        background: linear-gradient(135deg, rgba(145, 68, 255, 0.02) 0%, rgba(145, 68, 255, 0.01) 100%);
        border-radius: 16px;
        z-index: 1;
        pointer-events: none;
    }

    .history-card > * {
        position: relative;
        z-index: 2;
    }

    .section-title {
        font-size: 1.5rem;
        font-weight: 700;
        color: var(--text-primary);
        margin: 0 0 24px 0;
        display: flex;
        align-items: center;
        gap: 12px;
    }

    .section-title i {
        color: var(--primary-color);
        font-size: 1.25rem;
    }

    .subscription-item {
        background: rgba(145, 68, 255, 0.05);
        border: 1px solid rgba(145, 68, 255, 0.1);
        border-radius: 12px;
        padding: 24px;
        margin-bottom: 16px;
        transition: all 0.3s ease;
        position: relative;
        overflow: hidden;
    }

    .subscription-item:hover {
        background: rgba(145, 68, 255, 0.08);
        border-color: rgba(145, 68, 255, 0.2);
        transform: translateY(-2px);
        box-shadow: 0 4px 12px rgba(145, 68, 255, 0.1);
    }

    .subscription-item::before {
        content: '';
        position: absolute;
        left: 0;
        top: 0;
        bottom: 0;
        width: 4px;
        background: var(--primary-color);
        opacity: 0;
        transition: opacity 0.3s ease;
    }

    .subscription-item:hover::before {
        opacity: 1;
    }

    .subscription-header {
        display: flex;
        justify-content: space-between;
        align-items: flex-start;
        margin-bottom: 16px;
        flex-wrap: wrap;
        gap: 12px;
    }

    .subscription-name {
        font-size: 1.25rem;
        font-weight: 700;
        color: var(--text-primary);
        margin: 0;
    }

    .subscription-status {
        padding: 6px 12px;
        border-radius: 20px;
        font-size: 0.75rem;
        font-weight: 600;
        text-transform: uppercase;
        letter-spacing: 0.5px;
    }

    .status-active {
        background: rgba(16, 185, 129, 0.1);
        color: #10b981;
        border: 1px solid rgba(16, 185, 129, 0.2);
    }

    .status-expired {
        background: rgba(239, 68, 68, 0.1);
        color: #ef4444;
        border: 1px solid rgba(239, 68, 68, 0.2);
    }

    .status-cancelled {
        background: rgba(107, 114, 128, 0.1);
        color: #6b7280;
        border: 1px solid rgba(107, 114, 128, 0.2);
    }

    .subscription-details {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(150px, 1fr));
        gap: 16px;
        margin-bottom: 16px;
    }

    .detail-item {
        text-align: center;
    }

    .detail-label {
        font-size: 0.75rem;
        color: var(--text-muted);
        font-weight: 500;
        text-transform: uppercase;
        letter-spacing: 0.5px;
        margin-bottom: 4px;
    }

    .detail-value {
        font-size: 1rem;
        font-weight: 600;
        color: var(--text-primary);
    }

    .subscription-dates {
        display: flex;
        justify-content: space-between;
        align-items: center;
        padding-top: 16px;
        border-top: 1px solid rgba(145, 68, 255, 0.1);
        font-size: 0.875rem;
        color: var(--text-secondary);
        flex-wrap: wrap;
        gap: 12px;
    }

    .date-item {
        display: flex;
        align-items: center;
        gap: 6px;
    }

    .date-item i {
        color: var(--primary-color);
        font-size: 0.875rem;
    }

    .empty-state {
        text-align: center;
        padding: 60px 20px;
        background: rgba(255, 255, 255, 0.95);
        backdrop-filter: blur(15px);
        border: 1px solid rgba(145, 68, 255, 0.1);
        border-radius: 16px;
        box-shadow: 0 4px 16px rgba(145, 68, 255, 0.08);
        position: relative;
        overflow: hidden;
    }

    .empty-state::before {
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

    .empty-state > * {
        position: relative;
        z-index: 2;
    }

    .empty-icon {
        width: 80px;
        height: 80px;
        background: rgba(145, 68, 255, 0.1);
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        margin: 0 auto 20px;
        color: var(--primary-color);
        font-size: 2rem;
    }

    .empty-state h3 {
        font-size: 1.25rem;
        font-weight: 600;
        color: var(--text-primary);
        margin-bottom: 12px;
    }

    .empty-state p {
        color: var(--text-secondary);
        margin-bottom: 24px;
        font-size: 0.9rem;
    }

    .btn-glass {
        background: rgba(145, 68, 255, 0.1);
        border: 1px solid rgba(145, 68, 255, 0.2);
        color: var(--primary-color);
        padding: 12px 24px;
        border-radius: 8px;
        font-weight: 600;
        font-size: 0.875rem;
        text-decoration: none;
        display: inline-flex;
        align-items: center;
        gap: 8px;
        transition: all 0.3s ease;
        backdrop-filter: blur(10px);
        cursor: pointer;
    }

    .btn-glass:hover {
        background: rgba(145, 68, 255, 0.15);
        border-color: rgba(145, 68, 255, 0.3);
        transform: translateY(-1px);
        color: var(--primary-color);
        text-decoration: none;
        box-shadow: 0 4px 12px rgba(145, 68, 255, 0.2);
    }

    .btn-primary {
        background: var(--primary-color);
        color: white;
        border: 1px solid var(--primary-color);
    }

    .btn-primary:hover {
        background: var(--primary-dark);
        border-color: var(--primary-dark);
        color: white;
    }

    .pagination-wrapper {
        display: flex;
        justify-content: center;
        margin-top: 32px;
    }

    /* Include sidebar styling from dashboard */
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

        .page-header {
            padding: 24px;
            margin-bottom: 24px;
        }

        .page-title {
            font-size: 1.5rem;
        }

        .history-card {
            padding: 24px;
            margin-bottom: 24px;
        }

        .subscription-header {
            flex-direction: column;
            align-items: flex-start;
            gap: 8px;
        }

        .subscription-details {
            grid-template-columns: repeat(2, 1fr);
            gap: 12px;
        }

        .subscription-dates {
            flex-direction: column;
            align-items: flex-start;
            gap: 8px;
        }
    }

    @media (max-width: 576px) {
        .page-header {
            padding: 20px;
        }

        .history-card {
            padding: 20px;
        }

        .subscription-details {
            grid-template-columns: 1fr;
        }

        .subscription-item {
            padding: 20px;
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
            <div class="col-md-9 col-lg-10 subscription-history">
                <!-- Page Header -->
                <div class="page-header">
                    <h1 class="page-title">
                        <i class="fas fa-history"></i>
                        Subscription History
                    </h1>
                    <p class="page-subtitle">View all your past and current subscription plans</p>
                    <div class="breadcrumb-nav">
                        <a href="{{ route('student.subscription.index') }}">My Subscription</a>
                        <span>/</span>
                        <span>History</span>
                    </div>
                </div>

                <!-- Subscription History -->
                <div class="history-card">
                    <h2 class="section-title">
                        <i class="fas fa-list"></i>
                        All Subscriptions
                    </h2>

                    @forelse($subscriptions as $subscription)
                        <div class="subscription-item">
                            <div class="subscription-header">
                                <h3 class="subscription-name">{{ $subscription->subscriptionPlan->name }}</h3>
                                <div class="subscription-status {{ $subscription->is_active ? 'status-active' : ($subscription->status === 'cancelled' ? 'status-cancelled' : 'status-expired') }}">
                                    @if($subscription->is_active)
                                        Active
                                    @elseif($subscription->status === 'cancelled')
                                        Cancelled
                                    @else
                                        Expired
                                    @endif
                                </div>
                            </div>

                            <div class="subscription-details">
                                <div class="detail-item">
                                    <div class="detail-label">Duration</div>
                                    <div class="detail-value">
                                        {{ $subscription->subscriptionPlan->is_lifetime ? 'Lifetime' : $subscription->subscriptionPlan->duration_months . ' months' }}
                                    </div>
                                </div>
                                <div class="detail-item">
                                    <div class="detail-label">Amount Paid</div>
                                    <div class="detail-value">৳{{ number_format($subscription->paid_amount, 0) }}</div>
                                </div>
                                <div class="detail-item">
                                    <div class="detail-label">Payment Method</div>
                                    <div class="detail-value">{{ ucfirst($subscription->payment_method ?? 'Online') }}</div>
                                </div>
                                @if(!$subscription->subscriptionPlan->is_lifetime)
                                <div class="detail-item">
                                    <div class="detail-label">Days Remaining</div>
                                    <div class="detail-value">
                                        @if($subscription->is_active)
                                            {{ $subscription->days_remaining }} days
                                        @else
                                            -
                                        @endif
                                    </div>
                                </div>
                                @endif
                            </div>

                            <div class="subscription-dates">
                                <div class="date-item">
                                    <i class="fas fa-calendar-plus"></i>
                                    <span>Started: {{ $subscription->created_at->format('M d, Y') }}</span>
                                </div>
                                @if(!$subscription->subscriptionPlan->is_lifetime)
                                <div class="date-item">
                                    <i class="fas fa-calendar-times"></i>
                                    <span>
                                        @if($subscription->expires_at)
                                            Expires: {{ $subscription->expires_at->format('M d, Y') }}
                                        @else
                                            No expiry date
                                        @endif
                                    </span>
                                </div>
                                @endif
                                @if($subscription->cancelled_at)
                                <div class="date-item">
                                    <i class="fas fa-ban"></i>
                                    <span>Cancelled: {{ $subscription->cancelled_at->format('M d, Y') }}</span>
                                </div>
                                @endif
                            </div>
                        </div>
                    @empty
                        <div class="empty-state">
                            <div class="empty-icon">
                                <i class="fas fa-history"></i>
                            </div>
                            <h3>No Subscription History</h3>
                            <p>You haven't subscribed to any plans yet. Start your learning journey with one of our subscription plans.</p>
                            <a href="{{ route('subscriptions.plans') }}" class="btn-glass btn-primary">
                                <i class="fas fa-crown"></i>
                                View Subscription Plans
                            </a>
                        </div>
                    @endforelse

                    <!-- Pagination -->
                    @if($subscriptions->hasPages())
                        <div class="pagination-wrapper">
                            {{ $subscriptions->links() }}
                        </div>
                    @endif
                </div>

                <!-- Quick Actions -->
                <div class="history-card">
                    <h2 class="section-title">
                        <i class="fas fa-bolt"></i>
                        Quick Actions
                    </h2>
                    
                    <div style="display: flex; gap: 12px; flex-wrap: wrap;">
                        <a href="{{ route('student.subscription.index') }}" class="btn-glass">
                            <i class="fas fa-arrow-left"></i>
                            Back to Subscription
                        </a>
                        <a href="{{ route('subscriptions.plans') }}" class="btn-glass">
                            <i class="fas fa-eye"></i>
                            View All Plans
                        </a>
                        @if(Auth::guard('student')->user()->hasActiveSubscription())
                        <a href="{{ route('student.subscription.upgrade') }}" class="btn-glass btn-primary">
                            <i class="fas fa-arrow-up"></i>
                            Upgrade Plan
                        </a>
                        @else
                        <a href="{{ route('subscriptions.plans') }}" class="btn-glass btn-primary">
                            <i class="fas fa-crown"></i>
                            Get Subscription
                        </a>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
