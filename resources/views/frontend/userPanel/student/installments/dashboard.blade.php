@extends('frontend.master')

@section('title')
Payment Plans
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

    .installment-management {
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

    .installment-card {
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

    .installment-card::before {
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

    .installment-card > * {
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

    /* Plan Card Hover Effects */
    .plan-card:hover {
        transform: translateY(-4px);
        box-shadow: 0 8px 24px rgba(145, 68, 255, 0.15);
        border-color: rgba(145, 68, 255, 0.2);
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

        .installment-card {
            padding: 24px;
            margin-bottom: 24px;
        }

        .table-responsive {
            font-size: 0.875rem;
        }
    }

    @media (max-width: 576px) {
        .stats-grid {
            grid-template-columns: 1fr;
        }

        .page-header {
            padding: 20px;
        }

        .installment-card {
            padding: 20px;
        }

        .plan-card {
            margin-bottom: 16px;
        }
    }

    /* Tab Navigation Styling */
    .tab-navigation {
        background: rgba(255, 255, 255, 0.05);
        backdrop-filter: blur(10px);
        border-radius: 12px 12px 0 0;
        padding: 4px;
        margin-bottom: 0 !important;
    }

    .tab-button {
        position: relative;
        border-radius: 8px;
        transition: all 0.3s ease;
        font-size: 0.9rem;
        background: transparent !important;
        border: none !important;
    }

    .tab-button:hover {
        background: rgba(145, 68, 255, 0.1) !important;
        color: #9144ff !important;
        transform: translateY(-1px);
    }

    .tab-button.active {
        background: rgba(145, 68, 255, 0.15) !important;
        color: #9144ff !important;
        border-bottom: 2px solid #9144ff !important;
        font-weight: 700;
    }

    .tab-button.active::after {
        content: '';
        position: absolute;
        bottom: -2px;
        left: 50%;
        transform: translateX(-50%);
        width: 30px;
        height: 3px;
        background: linear-gradient(90deg, #9144ff, #7c3aed);
        border-radius: 2px;
        box-shadow: 0 2px 8px rgba(145, 68, 255, 0.3);
    }

    /* Tab Content Styling */
    .tab-content {
        background: rgba(255, 255, 255, 0.02);
        backdrop-filter: blur(10px);
        border-radius: 0 0 12px 12px;
        padding: 24px;
        border: 1px solid rgba(145, 68, 255, 0.1);
        border-top: none;
    }

    .tab-pane {
        animation: fadeIn 0.3s ease-in-out;
    }

    .tab-pane.active {
        display: block !important;
    }

    @keyframes fadeIn {
        from {
            opacity: 0;
            transform: translateY(10px);
        }
        to {
            opacity: 1;
            transform: translateY(0);
        }
    }

    /* Enhanced Table Styling for Tabs */
    .tab-content .table {
        background: rgba(255, 255, 255, 0.02);
        border-radius: 8px;
        overflow: hidden;
        box-shadow: 0 2px 12px rgba(0, 0, 0, 0.1);
    }

    .tab-content .table thead tr {
        background: rgba(145, 68, 255, 0.1);
    }

    .tab-content .table tbody tr:hover {
        background: rgba(145, 68, 255, 0.05);
        transform: translateX(2px);
        transition: all 0.2s ease;
    }

    /* Enhanced Button Styling for Tabs */
    .tab-content .btn-glass {
        backdrop-filter: blur(10px);
        border: 1px solid rgba(145, 68, 255, 0.2);
        transition: all 0.3s ease;
    }

    .tab-content .btn-glass:hover {
        transform: translateY(-2px);
        box-shadow: 0 4px 16px rgba(145, 68, 255, 0.2);
        border-color: rgba(145, 68, 255, 0.3);
    }

    .tab-content .btn-glass.btn-primary {
        background: rgba(145, 68, 255, 0.15);
        color: #9144ff;
        border-color: rgba(145, 68, 255, 0.3);
    }

    .tab-content .btn-glass.btn-primary:hover {
        background: rgba(145, 68, 255, 0.25);
        box-shadow: 0 4px 20px rgba(145, 68, 255, 0.3);
    }

    /* Responsive Design for Tabs */
    @media (max-width: 768px) {
        .tab-navigation {
            flex-direction: column;
            gap: 4px;
        }

        .tab-button {
            text-align: center;
            padding: 12px 8px !important;
            font-size: 0.85rem;
        }

        .tab-content {
            padding: 16px;
        }

        .tab-content .table-responsive {
            font-size: 0.85rem;
        }
    }

    @media (max-width: 480px) {
        .tab-button i {
            display: block;
            margin-bottom: 4px;
            font-size: 1.1rem;
        }

        .tab-button {
            padding: 8px 4px !important;
            font-size: 0.75rem;
            line-height: 1.2;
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
            <div class="col-md-9 col-lg-10 installment-management">
                <!-- Page Header -->
                <div class="page-header">
                    <h1 class="page-title">
                        <i class="fas fa-calendar-alt"></i>
                        Payment Plans
                    </h1>
                    <p class="page-subtitle">Manage your installment payment plans and track payment schedules</p>
                </div>

                <!-- Statistics Cards -->
                <div class="stats-grid">
                    <div class="stat-card">
                        <div class="stat-icon" style="background: rgba(59, 130, 246, 0.1);">
                            <i class="fas fa-calendar-alt" style="color: #3b82f6;"></i>
                        </div>
                        <div class="stat-number">{{ $stats['total_plans'] }}</div>
                        <div class="stat-label">Total Plans</div>
                    </div>

                    <div class="stat-card">
                        <div class="stat-icon" style="background: rgba(16, 185, 129, 0.1);">
                            <i class="fas fa-check-circle" style="color: #10b981;"></i>
                        </div>
                        <div class="stat-number">{{ $stats['active_plans'] }}</div>
                        <div class="stat-label">Active Plans</div>
                    </div>

                    <div class="stat-card">
                        <div class="stat-icon" style="background: rgba(245, 158, 11, 0.1);">
                            <i class="fas fa-money-bill-wave" style="color: #f59e0b;"></i>
                        </div>
                        <div class="stat-number">৳{{ number_format($stats['paid_amount'], 0) }}</div>
                        <div class="stat-label">Total Paid</div>
                    </div>

                    <div class="stat-card">
                        <div class="stat-icon" style="background: rgba(239, 68, 68, 0.1);">
                            <i class="fas fa-clock" style="color: #ef4444;"></i>
                        </div>
                        <div class="stat-number">৳{{ number_format($stats['remaining_amount'], 0) }}</div>
                        <div class="stat-label">Remaining</div>
                    </div>
                </div>

                <!-- Payment Information Tabs -->
                <div class="installment-card">
                    <h2 class="section-title">
                        <i class="fas fa-credit-card"></i>
                        Payment Information
                    </h2>

                    <!-- Tab Navigation -->
                    <div class="tab-navigation" style="display: flex; border-bottom: 2px solid rgba(145, 68, 255, 0.1); margin-bottom: 24px;">
                        <button class="tab-button active" data-tab="all-payments" style="flex: 1; padding: 12px 16px; border: none; background: none; color: var(--text-secondary); font-weight: 600; cursor: pointer; border-bottom: 2px solid transparent; transition: all 0.3s ease;">
                            <i class="fas fa-list"></i>
                            All Payments
                        </button>
                        <button class="tab-button" data-tab="upcoming-payments" style="flex: 1; padding: 12px 16px; border: none; background: none; color: var(--text-secondary); font-weight: 600; cursor: pointer; border-bottom: 2px solid transparent; transition: all 0.3s ease;">
                            <i class="fas fa-calendar-check"></i>
                            Upcoming Payments
                        </button>
                        <button class="tab-button" data-tab="payment-history" style="flex: 1; padding: 12px 16px; border: none; background: none; color: var(--text-secondary); font-weight: 600; cursor: pointer; border-bottom: 2px solid transparent; transition: all 0.3s ease;">
                            <i class="fas fa-history"></i>
                            Payment History
                        </button>
                    </div>

                    <!-- Tab Content -->
                    <div class="tab-content">
                        <!-- All Payments Tab -->
                        <div class="tab-pane active" id="all-payments">
                            @if($allPayments->count() > 0)
                                <div class="table-responsive">
                                    <table class="table" style="margin: 0;">
                                        <thead>
                                            <tr style="border-bottom: 2px solid var(--border-light);">
                                                <th style="color: var(--text-primary); font-weight: 600; padding: 16px 0;">Course</th>
                                                <th style="color: var(--text-primary); font-weight: 600; padding: 16px 0;">Amount</th>
                                                <th style="color: var(--text-primary); font-weight: 600; padding: 16px 0;">Due Date</th>
                                                <th style="color: var(--text-primary); font-weight: 600; padding: 16px 0;">Status</th>
                                                <th style="color: var(--text-primary); font-weight: 600; padding: 16px 0;">Action</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @foreach($allPayments->take(10) as $payment)
                                            <tr style="border-bottom: 1px solid var(--border-light);">
                                                <td style="padding: 16px 0;">
                                                    <strong style="color: var(--text-primary);">{{ $payment->installmentPlan->course->title }}</strong>
                                                </td>
                                                <td style="padding: 16px 0; color: var(--text-secondary);">
                                                    ৳{{ number_format($payment->amount, 0) }}
                                                </td>
                                                <td style="padding: 16px 0; color: var(--text-secondary);">
                                                    {{ $payment->due_date->format('M d, Y') }}
                                                    @if($payment->status === 'pending' && $payment->due_date->isToday())
                                                        <span style="background: rgba(245, 158, 11, 0.1); color: #f59e0b; padding: 2px 8px; border-radius: 12px; font-size: 0.75rem; font-weight: 600; margin-left: 8px;">Due Today</span>
                                                    @elseif($payment->status === 'pending' && $payment->due_date->isPast())
                                                        <span style="background: rgba(239, 68, 68, 0.1); color: #ef4444; padding: 2px 8px; border-radius: 12px; font-size: 0.75rem; font-weight: 600; margin-left: 8px;">Overdue</span>
                                                    @endif
                                                </td>
                                                <td style="padding: 16px 0;">
                                                    @if($payment->status === 'paid')
                                                        <span style="background: rgba(16, 185, 129, 0.1); color: #10b981; padding: 4px 12px; border-radius: 20px; font-size: 0.875rem; font-weight: 600;">Paid</span>
                                                    @elseif($payment->status === 'pending')
                                                        <span style="background: rgba(245, 158, 11, 0.1); color: #f59e0b; padding: 4px 12px; border-radius: 20px; font-size: 0.875rem; font-weight: 600;">Pending</span>
                                                    @else
                                                        <span style="background: rgba(239, 68, 68, 0.1); color: #ef4444; padding: 4px 12px; border-radius: 20px; font-size: 0.875rem; font-weight: 600;">{{ ucfirst($payment->status) }}</span>
                                                    @endif
                                                </td>
                                                <td style="padding: 16px 0;">
                                                    @if($payment->canBePaid())
                                                        <button class="btn-glass btn-primary" style="padding: 8px 16px; font-size: 0.8rem;" onclick="alert('Payment functionality will be implemented')">
                                                            <i class="fas fa-credit-card"></i>
                                                            Pay Now
                                                        </button>
                                                    @elseif($payment->status === 'paid')
                                                        <span style="color: #10b981; font-size: 0.8rem;">
                                                            <i class="fas fa-check-circle"></i>
                                                            Completed
                                                        </span>
                                                    @endif
                                                </td>
                                            </tr>
                                            @endforeach
                                        </tbody>
                                    </table>
                                </div>
                                @if($allPayments->count() > 10)
                                    <div style="text-align: center; margin-top: 20px;">
                                        <small style="color: var(--text-muted);">Showing first 10 payments. Total: {{ $allPayments->count() }} payments</small>
                                    </div>
                                @endif
                            @else
                                <div style="text-align: center; padding: 40px 20px;">
                                    <div style="color: var(--text-muted); font-size: 3rem; margin-bottom: 16px;">
                                        <i class="fas fa-receipt"></i>
                                    </div>
                                    <h4 style="color: var(--text-primary); margin-bottom: 8px;">No Payments Found</h4>
                                    <p style="color: var(--text-secondary); margin: 0;">You don't have any installment payments yet.</p>
                                </div>
                            @endif
                        </div>

                        <!-- Upcoming Payments Tab -->
                        <div class="tab-pane" id="upcoming-payments" style="display: none;">
                            @if($upcomingPayments->count() > 0)
                                <div class="table-responsive">
                                    <table class="table" style="margin: 0;">
                                        <thead>
                                            <tr style="border-bottom: 2px solid var(--border-light);">
                                                <th style="color: var(--text-primary); font-weight: 600; padding: 16px 0;">Course</th>
                                                <th style="color: var(--text-primary); font-weight: 600; padding: 16px 0;">Amount</th>
                                                <th style="color: var(--text-primary); font-weight: 600; padding: 16px 0;">Due Date</th>
                                                <th style="color: var(--text-primary); font-weight: 600; padding: 16px 0;">Status</th>
                                                <th style="color: var(--text-primary); font-weight: 600; padding: 16px 0;">Action</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @foreach($upcomingPayments as $payment)
                                            <tr style="border-bottom: 1px solid var(--border-light);">
                                                <td style="padding: 16px 0;">
                                                    <strong style="color: var(--text-primary);">{{ $payment->installmentPlan->course->title }}</strong>
                                                </td>
                                                <td style="padding: 16px 0; color: var(--text-secondary);">
                                                    ৳{{ number_format($payment->amount, 0) }}
                                                </td>
                                                <td style="padding: 16px 0; color: var(--text-secondary);">
                                                    {{ $payment->due_date->format('M d, Y') }}
                                                    @if($payment->due_date->isToday())
                                                        <span style="background: rgba(245, 158, 11, 0.1); color: #f59e0b; padding: 2px 8px; border-radius: 12px; font-size: 0.75rem; font-weight: 600; margin-left: 8px;">Due Today</span>
                                                    @elseif($payment->due_date->isTomorrow())
                                                        <span style="background: rgba(59, 130, 246, 0.1); color: #3b82f6; padding: 2px 8px; border-radius: 12px; font-size: 0.75rem; font-weight: 600; margin-left: 8px;">Due Tomorrow</span>
                                                    @endif
                                                </td>
                                                <td style="padding: 16px 0;">
                                                    <span style="background: rgba(245, 158, 11, 0.1); color: #f59e0b; padding: 4px 12px; border-radius: 20px; font-size: 0.875rem; font-weight: 600;">Pending</span>
                                                </td>
                                                <td style="padding: 16px 0;">
                                                    @if($payment->canBePaid())
                                                        <button class="btn-glass btn-primary" style="padding: 8px 16px; font-size: 0.8rem;" onclick="alert('Payment functionality will be implemented')">
                                                            <i class="fas fa-credit-card"></i>
                                                            Pay Now
                                                        </button>
                                                    @endif
                                                </td>
                                            </tr>
                                            @endforeach
                                        </tbody>
                                    </table>
                                </div>
                            @else
                                <div style="text-align: center; padding: 40px 20px;">
                                    <div style="color: var(--text-muted); font-size: 3rem; margin-bottom: 16px;">
                                        <i class="fas fa-calendar-check"></i>
                                    </div>
                                    <h4 style="color: var(--text-primary); margin-bottom: 8px;">No Upcoming Payments</h4>
                                    <p style="color: var(--text-secondary); margin: 0;">You don't have any upcoming payments at this time.</p>
                                </div>
                            @endif
                        </div>

                        <!-- Payment History Tab -->
                        <div class="tab-pane" id="payment-history" style="display: none;">
                            @if($paymentHistory->count() > 0)
                                <div class="table-responsive">
                                    <table class="table" style="margin: 0;">
                                        <thead>
                                            <tr style="border-bottom: 2px solid var(--border-light);">
                                                <th style="color: var(--text-primary); font-weight: 600; padding: 16px 0;">Course</th>
                                                <th style="color: var(--text-primary); font-weight: 600; padding: 16px 0;">Amount</th>
                                                <th style="color: var(--text-primary); font-weight: 600; padding: 16px 0;">Due Date</th>
                                                <th style="color: var(--text-primary); font-weight: 600; padding: 16px 0;">Paid Date</th>
                                                <th style="color: var(--text-primary); font-weight: 600; padding: 16px 0;">Status</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @foreach($paymentHistory->take(10) as $payment)
                                            <tr style="border-bottom: 1px solid var(--border-light);">
                                                <td style="padding: 16px 0;">
                                                    <strong style="color: var(--text-primary);">{{ $payment->installmentPlan->course->title }}</strong>
                                                </td>
                                                <td style="padding: 16px 0; color: var(--text-secondary);">
                                                    ৳{{ number_format($payment->amount, 0) }}
                                                </td>
                                                <td style="padding: 16px 0; color: var(--text-secondary);">
                                                    {{ $payment->due_date->format('M d, Y') }}
                                                </td>
                                                <td style="padding: 16px 0; color: var(--text-secondary);">
                                                    {{ $payment->paid_date ? $payment->paid_date->format('M d, Y') : '-' }}
                                                </td>
                                                <td style="padding: 16px 0;">
                                                    <span style="background: rgba(16, 185, 129, 0.1); color: #10b981; padding: 4px 12px; border-radius: 20px; font-size: 0.875rem; font-weight: 600;">
                                                        <i class="fas fa-check-circle"></i>
                                                        Paid
                                                    </span>
                                                </td>
                                            </tr>
                                            @endforeach
                                        </tbody>
                                    </table>
                                </div>
                                @if($paymentHistory->count() > 10)
                                    <div style="text-align: center; margin-top: 20px;">
                                        <small style="color: var(--text-muted);">Showing recent 10 payments. Total: {{ $paymentHistory->count() }} completed payments</small>
                                    </div>
                                @endif
                            @else
                                <div style="text-align: center; padding: 40px 20px;">
                                    <div style="color: var(--text-muted); font-size: 3rem; margin-bottom: 16px;">
                                        <i class="fas fa-history"></i>
                                    </div>
                                    <h4 style="color: var(--text-primary); margin-bottom: 8px;">No Payment History</h4>
                                    <p style="color: var(--text-secondary); margin: 0;">You haven't completed any payments yet.</p>
                                </div>
                            @endif
                        </div>
                    </div>
                </div>



                <!-- My Installment Plans -->
                <div class="installment-card">
                    <h2 class="section-title">
                        <i class="fas fa-list"></i>
                        My Payment Plans
                    </h2>

                    @if($installmentPlans->count() > 0)
                        <div class="row">
                            @foreach($installmentPlans->take(6) as $plan)
                            <div class="col-lg-6 col-xl-4 mb-4">
                                <div class="plan-card" style="background: rgba(145, 68, 255, 0.05); border: 1px solid rgba(145, 68, 255, 0.1); border-radius: 12px; padding: 24px; transition: all 0.3s ease; height: 100%;">
                                    <div style="display: flex; justify-content: space-between; align-items: start; margin-bottom: 16px;">
                                        <h4 style="color: var(--text-primary); margin: 0; font-size: 1rem; font-weight: 600;">{{ $plan->course->title }}</h4>
                                        <span style="background: {{ $plan->status === 'active' ? 'rgba(16, 185, 129, 0.1)' : ($plan->status === 'overdue' ? 'rgba(239, 68, 68, 0.1)' : 'rgba(107, 114, 128, 0.1)') }}; color: {{ $plan->status === 'active' ? '#10b981' : ($plan->status === 'overdue' ? '#ef4444' : '#6b7280') }}; padding: 4px 12px; border-radius: 20px; font-size: 0.75rem; font-weight: 600;">
                                            {{ ucfirst($plan->status) }}
                                        </span>
                                    </div>

                                    <div style="margin-bottom: 16px;">
                                        <div style="display: flex; justify-content: space-between; font-size: 0.875rem; margin-bottom: 8px;">
                                            <span style="color: var(--text-secondary);">Progress</span>
                                            <span style="color: var(--text-secondary);">{{ $plan->paid_installments }}/{{ $plan->total_installments }} payments</span>
                                        </div>
                                        <div style="width: 100%; height: 8px; background: rgba(145, 68, 255, 0.15); border-radius: 4px; overflow: hidden;">
                                            <div style="height: 100%; background: {{ $plan->status === 'completed' ? '#10b981' : 'var(--primary-color)' }}; width: {{ $plan->progress_percentage }}%; transition: width 0.5s ease;"></div>
                                        </div>
                                        <small style="color: var(--text-muted); font-size: 0.75rem;">{{ number_format($plan->progress_percentage, 1) }}% complete</small>
                                    </div>

                                    <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 16px; margin-bottom: 16px; text-align: center;">
                                        <div>
                                            <h6 style="margin: 0; color: #10b981; font-size: 1rem; font-weight: 600;">৳{{ number_format($plan->paid_amount, 0) }}</h6>
                                            <small style="color: var(--text-muted); font-size: 0.75rem;">Paid</small>
                                        </div>
                                        <div>
                                            <h6 style="margin: 0; color: #f59e0b; font-size: 1rem; font-weight: 600;">৳{{ number_format($plan->remaining_amount, 0) }}</h6>
                                            <small style="color: var(--text-muted); font-size: 0.75rem;">Remaining</small>
                                        </div>
                                    </div>

                                    @if($plan->next_payment)
                                    <div style="background: rgba(59, 130, 246, 0.1); border: 1px solid rgba(59, 130, 246, 0.2); border-radius: 8px; padding: 12px; margin-bottom: 16px;">
                                        <small style="color: var(--text-secondary); font-size: 0.75rem;">
                                            <strong>Next Payment:</strong> ৳{{ number_format($plan->next_payment->amount, 0) }}<br>
                                            <strong>Due:</strong> {{ $plan->next_payment->due_date->format('M d, Y') }}
                                            @if($plan->next_payment->due_date->isPast())
                                                <span style="background: rgba(239, 68, 68, 0.2); color: #ef4444; padding: 2px 6px; border-radius: 8px; font-size: 0.7rem; margin-left: 4px;">Overdue</span>
                                            @elseif($plan->next_payment->due_date->isToday())
                                                <span style="background: rgba(245, 158, 11, 0.2); color: #f59e0b; padding: 2px 6px; border-radius: 8px; font-size: 0.7rem; margin-left: 4px;">Due Today</span>
                                            @endif
                                        </small>
                                    </div>
                                    @endif

                                    <div style="display: flex; gap: 8px;">
                                        <button class="btn-glass" style="flex: 1; justify-content: center; padding: 10px 12px; font-size: 0.8rem;" onclick="alert('Plan details functionality will be implemented')">
                                            <i class="fas fa-eye"></i>
                                            View Details
                                        </button>
                                        @if($plan->next_payment && $plan->next_payment->canBePaid())
                                        <button class="btn-glass btn-primary" style="flex: 1; justify-content: center; padding: 10px 12px; font-size: 0.8rem;" onclick="alert('Payment functionality will be implemented')">
                                            <i class="fas fa-credit-card"></i>
                                            Pay Now
                                        </button>
                                        @endif
                                    </div>
                                </div>
                            </div>
                            @endforeach
                        </div>

                        @if($installmentPlans->count() > 6)
                        <div style="text-align: center; margin-top: 20px;">
                            <button class="btn-glass" onclick="alert('View all plans functionality will be implemented')">
                                <i class="fas fa-external-link-alt"></i>
                                View All Plans
                            </button>
                        </div>
                        @endif
                    @else
                        <div style="text-align: center; padding: 60px 20px;">
                            <div style="width: 80px; height: 80px; background: rgba(145, 68, 255, 0.1); border-radius: 50%; display: flex; align-items: center; justify-content: center; margin: 0 auto 20px; color: var(--primary-color); font-size: 2rem;">
                                <i class="fas fa-calendar-alt"></i>
                            </div>
                            <h3 style="font-size: 1.25rem; font-weight: 600; color: var(--text-primary); margin-bottom: 12px;">No Payment Plans Found</h3>
                            <p style="color: var(--text-secondary); margin-bottom: 24px; font-size: 0.9rem;">You don't have any installment payment plans yet.</p>
                            <a href="{{ route('studentDashboard') }}" class="btn-glass btn-primary">
                                <i class="fas fa-arrow-left"></i>
                                Back to Dashboard
                            </a>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('script')
<script>
// Add hover effects to plan cards
document.addEventListener('DOMContentLoaded', function() {
    // Tab functionality
    const tabButtons = document.querySelectorAll('.tab-button');
    const tabPanes = document.querySelectorAll('.tab-pane');

    tabButtons.forEach(button => {
        button.addEventListener('click', function() {
            const targetTab = this.getAttribute('data-tab');

            // Remove active class from all buttons and panes
            tabButtons.forEach(btn => btn.classList.remove('active'));
            tabPanes.forEach(pane => {
                pane.classList.remove('active');
                pane.style.display = 'none';
            });

            // Add active class to clicked button and corresponding pane
            this.classList.add('active');
            const targetPane = document.getElementById(targetTab);
            if (targetPane) {
                targetPane.classList.add('active');
                targetPane.style.display = 'block';
            }

            // Add smooth transition effect
            setTimeout(() => {
                if (targetPane) {
                    targetPane.style.opacity = '1';
                    targetPane.style.transform = 'translateY(0)';
                }
            }, 50);
        });
    });

    // Initialize first tab as active
    if (tabButtons.length > 0) {
        tabButtons[0].click();
    }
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

    // Add smooth scrolling for anchor links
    document.querySelectorAll('a[href^="#"]').forEach(anchor => {
        anchor.addEventListener('click', function (e) {
            e.preventDefault();
            const target = document.querySelector(this.getAttribute('href'));
            if (target) {
                target.scrollIntoView({
                    behavior: 'smooth',
                    block: 'start'
                });
            }
        });
    });

    // Add loading states for payment buttons
    document.querySelectorAll('a[href*="payment"]').forEach(button => {
        button.addEventListener('click', function() {
            const icon = this.querySelector('i');
            const text = this.querySelector('span') || this;

            if (icon) {
                icon.className = 'fas fa-spinner fa-spin';
            }

            // Disable button to prevent double clicks
            this.style.pointerEvents = 'none';
            this.style.opacity = '0.7';

            // Re-enable after 3 seconds (in case of navigation issues)
            setTimeout(() => {
                this.style.pointerEvents = 'auto';
                this.style.opacity = '1';
                if (icon) {
                    icon.className = 'fas fa-credit-card';
                }
            }, 3000);
        });
    });
});
</script>
@endpush
