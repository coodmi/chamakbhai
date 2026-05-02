@extends('frontend.master')

@section('title')
My Subscription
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

    .subscription-management {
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

    .stats-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
        gap: 20px;
        margin-bottom: 32px;
    }

    .stat-card {
        background: rgba(255, 255, 255, 0.95);
        backdrop-filter: blur(15px);
        border: 1px solid rgba(145, 68, 255, 0.1);
        border-radius: 16px;
        padding: 24px;
        text-align: center;
        transition: all 0.3s ease;
        box-shadow: 0 4px 16px rgba(145, 68, 255, 0.08);
        position: relative;
        overflow: hidden;
    }

    .stat-card::before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        height: 3px;
        background: linear-gradient(90deg, var(--primary-color), var(--primary-dark));
        transform: scaleX(0);
        transition: transform 0.3s ease;
    }

    .stat-card:hover {
        transform: translateY(-4px);
        box-shadow: 0 8px 24px rgba(145, 68, 255, 0.15);
        border-color: rgba(145, 68, 255, 0.2);
    }

    .stat-card:hover::before {
        transform: scaleX(1);
    }

    .stat-icon {
        width: 56px;
        height: 56px;
        border-radius: 16px;
        display: flex;
        align-items: center;
        justify-content: center;
        margin: 0 auto 16px;
        font-size: 1.5rem;
        transition: all 0.3s ease;
    }

    .stat-card:hover .stat-icon {
        transform: scale(1.1);
    }

    .stat-number {
        font-size: 2rem;
        font-weight: 700;
        color: var(--text-primary);
        margin-bottom: 8px;
        line-height: 1;
    }

    .stat-label {
        font-size: 0.875rem;
        color: var(--text-secondary);
        font-weight: 500;
        line-height: 1.2;
    }

    .subscription-card {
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

    .subscription-card::before {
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

    .subscription-card > * {
        position: relative;
        z-index: 2;
    }

    .subscription-header {
        display: flex;
        justify-content: space-between;
        align-items: flex-start;
        margin-bottom: 24px;
        flex-wrap: wrap;
        gap: 16px;
    }

    .subscription-info h2 {
        font-size: 1.5rem;
        font-weight: 700;
        color: var(--text-primary);
        margin: 0 0 8px 0;
        display: flex;
        align-items: center;
        gap: 12px;
    }

    .subscription-info h2 i {
        color: var(--primary-color);
        font-size: 1.25rem;
    }

    .subscription-status {
        padding: 8px 16px;
        border-radius: 20px;
        font-size: 0.875rem;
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
        grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
        gap: 20px;
        margin-bottom: 24px;
    }

    .detail-item {
        text-align: center;
        padding: 20px;
        background: rgba(145, 68, 255, 0.05);
        border-radius: 12px;
        border: 1px solid rgba(145, 68, 255, 0.1);
        transition: all 0.3s ease;
    }

    .detail-item:hover {
        background: rgba(145, 68, 255, 0.08);
        border-color: rgba(145, 68, 255, 0.2);
        transform: translateY(-2px);
    }

    .detail-item h4 {
        font-size: 1.25rem;
        font-weight: 700;
        color: var(--text-primary);
        margin-bottom: 4px;
    }

    .detail-item p {
        font-size: 0.875rem;
        color: var(--text-secondary);
        margin: 0;
        font-weight: 500;
    }

    .subscription-actions {
        display: flex;
        gap: 12px;
        flex-wrap: wrap;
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

    .btn-danger {
        background: rgba(239, 68, 68, 0.1);
        border: 1px solid rgba(239, 68, 68, 0.2);
        color: #ef4444;
    }

    .btn-danger:hover {
        background: rgba(239, 68, 68, 0.15);
        border-color: rgba(239, 68, 68, 0.3);
        color: #ef4444;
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

        .stats-grid {
            grid-template-columns: repeat(2, 1fr);
            gap: 16px;
            margin-bottom: 24px;
        }

        .subscription-card {
            padding: 24px;
            margin-bottom: 24px;
        }

        .subscription-header {
            flex-direction: column;
            align-items: flex-start;
            gap: 12px;
        }

        .subscription-details {
            grid-template-columns: 1fr;
            gap: 16px;
        }

        .subscription-actions {
            flex-direction: column;
            gap: 8px;
        }

        .btn-glass {
            justify-content: center;
        }
    }

    @media (max-width: 576px) {
        .stats-grid {
            grid-template-columns: 1fr;
        }

        .page-header {
            padding: 20px;
        }

        .subscription-card {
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
            <div class="col-md-9 col-lg-10 subscription-management">
                <!-- Page Header -->
                <div class="page-header">
                    <h1 class="page-title">
                        <i class="fas fa-crown"></i>
                        My Subscription
                    </h1>
                    <p class="page-subtitle">Manage your subscription plan, view usage, and upgrade options</p>
                </div>

                <!-- Statistics Cards -->
                <div class="stats-grid">
                    <div class="stat-card">
                        <div class="stat-icon" style="background: rgba(16, 185, 129, 0.1);">
                            <i class="fas fa-check-circle" style="color: #10b981;"></i>
                        </div>
                        <div class="stat-number">{{ $stats['total_subscriptions'] }}</div>
                        <div class="stat-label">Total Subscriptions</div>
                    </div>

                    <div class="stat-card">
                        <div class="stat-icon" style="background: var(--primary-light);">
                            <i class="fas fa-crown" style="color: var(--primary-color);"></i>
                        </div>
                        <div class="stat-number">{{ $stats['active_subscription'] ? '1' : '0' }}</div>
                        <div class="stat-label">Active Subscription</div>
                    </div>

                    <div class="stat-card">
                        <div class="stat-icon" style="background: rgba(59, 130, 246, 0.1);">
                            <i class="fas fa-calendar-alt" style="color: #3b82f6;"></i>
                        </div>
                        <div class="stat-number">{{ $stats['days_remaining'] }}</div>
                        <div class="stat-label">Days Remaining</div>
                    </div>

                    <div class="stat-card">
                        <div class="stat-icon" style="background: rgba(245, 158, 11, 0.1);">
                            <i class="fas fa-dollar-sign" style="color: #f59e0b;"></i>
                        </div>
                        <div class="stat-number">৳{{ number_format($stats['total_spent'], 0) }}</div>
                        <div class="stat-label">Total Spent</div>
                    </div>
                </div>

                <!-- Current Subscription Status -->
                <div class="subscription-card">
                    <div class="subscription-header">
                        <div class="subscription-info">
                            <h2>
                                <i class="fas fa-crown"></i>
                                Current Subscription
                            </h2>
                        </div>
                        <div class="subscription-status {{ $subscriptionStatus['has_subscription'] ? 'status-active' : 'status-expired' }}">
                            {{ $subscriptionStatus['has_subscription'] ? 'Active' : 'No Active Plan' }}
                        </div>
                    </div>

                    @if($subscriptionStatus['has_subscription'])
                        <div class="subscription-details">
                            <div class="detail-item">
                                <h4>{{ $subscriptionStatus['subscription']->subscriptionPlan->name ?? 'Active Plan' }}</h4>
                                <p>Current Plan</p>
                            </div>
                            <div class="detail-item">
                                <h4>
                                    @if($subscriptionStatus['subscription']->is_lifetime)
                                        ∞
                                    @else
                                        {{ $subscriptionStatus['subscription']->days_remaining ?? 0 }} days
                                    @endif
                                </h4>
                                <p>
                                    @if($subscriptionStatus['subscription']->is_lifetime)
                                        Lifetime Access
                                    @else
                                        Remaining
                                    @endif
                                </p>
                            </div>
                            <div class="detail-item">
                                <h4>{{ $subscriptionStatus['subscription']->formatted_expiration ?? 'N/A' }}</h4>
                                <p>Expires On</p>
                            </div>
                            <div class="detail-item">
                                <h4>৳{{ number_format($subscriptionStatus['subscription']->paid_amount ?? 0, 0) }}</h4>
                                <p>Amount Paid</p>
                            </div>
                        </div>

                        <div class="subscription-actions">
                            <a href="{{ route('student.subscription.upgrade') }}" class="btn-glass btn-primary">
                                <i class="fas fa-arrow-up"></i>
                                Upgrade Plan
                            </a>
                            <a href="{{ route('subscriptions.plans') }}" class="btn-glass">
                                <i class="fas fa-eye"></i>
                                View All Plans
                            </a>
                            <a href="{{ route('student.subscription.history') }}" class="btn-glass">
                                <i class="fas fa-history"></i>
                                View History
                            </a>
                            @if(!$subscriptionStatus['subscription']->is_lifetime && $subscriptionStatus['subscription']->status !== 'cancelled')
                                <button type="button" class="btn-glass btn-danger" onclick="showCancelModal()">
                                    <i class="fas fa-times"></i>
                                    Cancel Subscription
                                </button>
                            @endif
                        </div>
                    @else
                        <div class="subscription-details">
                            <div class="detail-item" style="grid-column: 1 / -1; text-align: left;">
                                <h4>No Active Subscription</h4>
                                <p>Get unlimited access to all courses with a subscription plan. Choose from our flexible plans designed to fit your learning needs.</p>
                            </div>
                        </div>

                        <div class="subscription-actions">
                            <a href="{{ route('subscriptions.plans') }}" class="btn-glass btn-primary">
                                <i class="fas fa-crown"></i>
                                Get Subscription
                            </a>
                        </div>
                    @endif
                </div>

                <!-- Available Plans Section -->
                @if($availablePlans->count() > 0)
                <div class="subscription-card">
                    <h2 class="section-title">
                        <i class="fas fa-star"></i>
                        Available Plans
                    </h2>
                    
                    <div class="row">
                        @foreach($availablePlans->take(3) as $plan)
                        <div class="col-md-4 mb-3">
                            <div class="plan-card" style="background: rgba(145, 68, 255, 0.05); border: 1px solid rgba(145, 68, 255, 0.1); border-radius: 12px; padding: 24px; text-align: center; transition: all 0.3s ease;">
                                <h4 style="color: var(--text-primary); margin-bottom: 8px;">{{ $plan->name }}</h4>
                                <div style="font-size: 2rem; font-weight: 700; color: var(--primary-color); margin-bottom: 8px;">
                                    @if($plan->is_lifetime)
                                        ৳{{ number_format($plan->price, 0) }}
                                    @else
                                        ৳{{ number_format($plan->price, 0) }}<span style="font-size: 0.875rem; color: var(--text-secondary);">/{{ $plan->duration_months }}mo</span>
                                    @endif
                                </div>
                                <p style="color: var(--text-secondary); font-size: 0.875rem; margin-bottom: 16px;">
                                    {{ $plan->is_lifetime ? 'Lifetime Access' : $plan->duration_months . ' months access' }}
                                </p>
                                <div style="display: flex; flex-direction: column; gap: 8px;">
                                    <a href="{{ route('subscriptions.checkout', $plan) }}" class="btn-glass btn-primary" style="width: 100%; justify-content: center;">
                                        Choose Plan
                                    </a>
                                    <a href="{{ route('subscriptions.details', $plan) }}" class="btn-glass" style="width: 100%; justify-content: center; font-size: 0.875rem;">
                                        <i class="fas fa-info-circle"></i>
                                        View Details
                                    </a>
                                </div>
                            </div>
                        </div>
                        @endforeach
                    </div>
                    
                    @if($availablePlans->count() > 3)
                    <div style="text-align: center; margin-top: 20px;">
                        <a href="{{ route('subscriptions.plans') }}" class="btn-glass">
                            <i class="fas fa-external-link-alt"></i>
                            View All Plans
                        </a>
                    </div>
                    @endif
                </div>
                @endif

                <!-- Recent Activity -->
                @if($recentActivity->count() > 0)
                <div class="subscription-card">
                    <h2 class="section-title">
                        <i class="fas fa-clock"></i>
                        Recent Activity
                    </h2>
                    
                    <div class="table-responsive">
                        <table class="table" style="margin: 0;">
                            <thead>
                                <tr style="border-bottom: 2px solid var(--border-light);">
                                    <th style="color: var(--text-primary); font-weight: 600; padding: 16px 0;">Plan</th>
                                    <th style="color: var(--text-primary); font-weight: 600; padding: 16px 0;">Duration</th>
                                    <th style="color: var(--text-primary); font-weight: 600; padding: 16px 0;">Amount</th>
                                    <th style="color: var(--text-primary); font-weight: 600; padding: 16px 0;">Status</th>
                                    <th style="color: var(--text-primary); font-weight: 600; padding: 16px 0;">Date</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($recentActivity as $activity)
                                <tr style="border-bottom: 1px solid var(--border-light);">
                                    <td style="padding: 16px 0;">
                                        <strong style="color: var(--text-primary);">{{ $activity->subscriptionPlan->name }}</strong>
                                    </td>
                                    <td style="padding: 16px 0; color: var(--text-secondary);">
                                        {{ $activity->subscriptionPlan->is_lifetime ? 'Lifetime' : $activity->subscriptionPlan->duration_months . ' months' }}
                                    </td>
                                    <td style="padding: 16px 0; color: var(--text-secondary);">
                                        ৳{{ number_format($activity->paid_amount, 0) }}
                                    </td>
                                    <td style="padding: 16px 0;">
                                        @if($activity->is_active)
                                            <span style="background: rgba(16, 185, 129, 0.1); color: #10b981; padding: 4px 12px; border-radius: 20px; font-size: 0.875rem; font-weight: 600;">Active</span>
                                        @else
                                            <span style="background: rgba(107, 114, 128, 0.1); color: #6b7280; padding: 4px 12px; border-radius: 20px; font-size: 0.875rem; font-weight: 600;">Expired</span>
                                        @endif
                                    </td>
                                    <td style="padding: 16px 0; color: var(--text-secondary);">
                                        {{ $activity->created_at->format('M d, Y') }}
                                    </td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                    
                    <div style="text-align: center; margin-top: 20px;">
                        <a href="{{ route('student.subscription.history') }}" class="btn-glass">
                            <i class="fas fa-history"></i>
                            View Full History
                        </a>
                    </div>
                </div>
                @endif
            </div>
        </div>
    </div>
</div>

<!-- Cancel Subscription Modal -->
@if($subscriptionStatus['has_subscription'] && !$subscriptionStatus['subscription']->is_lifetime && $subscriptionStatus['subscription']->status !== 'cancelled')
<div class="modal fade" id="cancelModal" tabindex="-1" aria-labelledby="cancelModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content" style="border-radius: 16px; border: none; box-shadow: 0 10px 40px rgba(0,0,0,0.1);">
            <div class="modal-header" style="border-bottom: 1px solid var(--border-light); padding: 24px;">
                <h5 class="modal-title" id="cancelModalLabel" style="color: var(--text-primary); font-weight: 600;">Cancel Subscription</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form method="POST" action="{{ route('student.subscription.cancel') }}">
                @csrf
                <div class="modal-body" style="padding: 24px;">
                    <p style="color: var(--text-secondary); margin-bottom: 20px;">Are you sure you want to cancel your subscription? You will continue to have access until your current billing period ends.</p>
                    
                    <div class="mb-3">
                        <label for="reason" class="form-label" style="color: var(--text-primary); font-weight: 500;">Reason for cancellation (optional)</label>
                        <select class="form-select" id="reason" name="reason" style="border-radius: 8px; border: 1px solid var(--border-light);">
                            <option value="">Select a reason</option>
                            <option value="too_expensive">Too expensive</option>
                            <option value="not_using">Not using enough</option>
                            <option value="found_alternative">Found alternative</option>
                            <option value="temporary_break">Taking a break</option>
                            <option value="other">Other</option>
                        </select>
                    </div>
                </div>
                <div class="modal-footer" style="border-top: 1px solid var(--border-light); padding: 24px;">
                    <button type="button" class="btn-glass" data-bs-dismiss="modal">Keep Subscription</button>
                    <button type="submit" class="btn-glass btn-danger">Cancel Subscription</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endif
@endsection

@push('script')
<script>
function showCancelModal() {
    const modal = new bootstrap.Modal(document.getElementById('cancelModal'));
    modal.show();
}

// Add hover effects to plan cards
document.addEventListener('DOMContentLoaded', function() {
    const planCards = document.querySelectorAll('.plan-card');
    planCards.forEach(card => {
        card.addEventListener('mouseenter', function() {
            this.style.transform = 'translateY(-4px)';
            this.style.boxShadow = '0 8px 24px rgba(145, 68, 255, 0.15)';
            this.style.borderColor = 'rgba(145, 68, 255, 0.2)';
        });
        
        card.addEventListener('mouseleave', function() {
            this.style.transform = 'translateY(0)';
            this.style.boxShadow = 'none';
            this.style.borderColor = 'rgba(145, 68, 255, 0.1)';
        });
    });
});
</script>
@endpush
