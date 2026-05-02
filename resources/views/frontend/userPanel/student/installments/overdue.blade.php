@extends('frontend.master')

@section('title', 'Overdue Payments')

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

    .dashboard-card {
        background: rgba(255, 255, 255, 0.95);
        backdrop-filter: blur(15px);
        border: 1px solid rgba(145, 68, 255, 0.1);
        border-radius: 16px;
        box-shadow: 0 4px 16px rgba(145, 68, 255, 0.08);
        position: relative;
        overflow: hidden;
        margin-bottom: 24px;
    }

    .dashboard-card::before {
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

    .dashboard-card > * {
        position: relative;
        z-index: 2;
    }

    .page-header {
        background: rgba(145, 68, 255, 0.05);
        border-bottom: 1px solid rgba(145, 68, 255, 0.1);
        padding: 24px;
        margin: -1px -1px 0 -1px;
        border-radius: 16px 16px 0 0;
    }

    .page-title {
        font-size: 1.5rem;
        font-weight: 700;
        color: var(--text-primary);
        margin: 0;
        display: flex;
        align-items: center;
        gap: 12px;
    }

    .breadcrumb {
        background: none;
        padding: 0;
        margin: 8px 0 0 0;
        font-size: 0.875rem;
    }

    .breadcrumb-item + .breadcrumb-item::before {
        color: var(--text-muted);
    }

    .breadcrumb-item a {
        color: var(--primary-color);
        text-decoration: none;
    }

    .breadcrumb-item.active {
        color: var(--text-secondary);
    }

    .nav-pills {
        background: rgba(145, 68, 255, 0.05);
        border-radius: 12px;
        padding: 8px;
        gap: 4px;
    }

    .nav-pills .nav-link {
        background: transparent;
        border: none;
        color: var(--text-secondary);
        font-weight: 500;
        padding: 12px 20px;
        border-radius: 8px;
        transition: all 0.3s ease;
        display: flex;
        align-items: center;
        gap: 8px;
    }

    .nav-pills .nav-link:hover {
        background: rgba(145, 68, 255, 0.1);
        color: var(--primary-color);
    }

    .nav-pills .nav-link.active {
        background: var(--primary-color);
        color: white;
        box-shadow: 0 2px 8px rgba(145, 68, 255, 0.3);
    }

    .alert-glass {
        background: rgba(255, 255, 255, 0.9);
        backdrop-filter: blur(10px);
        border: 1px solid rgba(145, 68, 255, 0.1);
        border-radius: 12px;
        box-shadow: 0 2px 8px rgba(145, 68, 255, 0.08);
    }

    .payment-card {
        background: rgba(255, 255, 255, 0.9);
        backdrop-filter: blur(10px);
        border: 1px solid rgba(145, 68, 255, 0.1);
        border-radius: 12px;
        box-shadow: 0 2px 8px rgba(145, 68, 255, 0.08);
        transition: all 0.3s ease;
        height: 100%;
        position: relative;
        overflow: hidden;
    }

    .payment-card::before {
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

    .payment-card > * {
        position: relative;
        z-index: 2;
    }

    .payment-card:hover {
        transform: translateY(-2px);
        box-shadow: 0 8px 24px rgba(145, 68, 255, 0.15);
        border-color: rgba(145, 68, 255, 0.2);
    }

    .payment-card.danger {
        border-left: 4px solid var(--danger-color);
    }

    .btn-glass {
        background: rgba(145, 68, 255, 0.1);
        border: 1px solid rgba(145, 68, 255, 0.2);
        color: var(--primary-color);
        border-radius: 8px;
        padding: 8px 16px;
        font-weight: 500;
        transition: all 0.3s ease;
        text-decoration: none;
        display: inline-flex;
        align-items: center;
        gap: 6px;
    }

    .btn-glass:hover {
        background: rgba(145, 68, 255, 0.15);
        border-color: rgba(145, 68, 255, 0.3);
        color: var(--primary-color);
        transform: translateY(-1px);
    }

    .btn-danger-glass {
        background: rgba(239, 68, 68, 0.1);
        border: 1px solid rgba(239, 68, 68, 0.2);
        color: var(--danger-color);
    }

    .btn-danger-glass:hover {
        background: rgba(239, 68, 68, 0.15);
        border-color: rgba(239, 68, 68, 0.3);
        color: var(--danger-color);
    }

    .badge-danger-glass {
        background: rgba(239, 68, 68, 0.1);
        color: var(--danger-color);
        border: 1px solid rgba(239, 68, 68, 0.2);
        border-radius: 6px;
        padding: 4px 8px;
        font-size: 0.75rem;
        font-weight: 500;
    }

    .badge-warning-glass {
        background: rgba(245, 158, 11, 0.1);
        color: var(--warning-color);
        border: 1px solid rgba(245, 158, 11, 0.2);
        border-radius: 6px;
        padding: 4px 8px;
        font-size: 0.75rem;
        font-weight: 500;
    }

    .progress-glass {
        background: rgba(145, 68, 255, 0.1);
        border-radius: 6px;
        height: 6px;
        overflow: hidden;
    }

    .progress-glass .progress-bar {
        background: var(--danger-color);
        border-radius: 6px;
    }

    .stat-card {
        background: rgba(255, 255, 255, 0.9);
        backdrop-filter: blur(10px);
        border: 1px solid rgba(145, 68, 255, 0.1);
        border-radius: 12px;
        padding: 20px;
        text-align: center;
        transition: all 0.3s ease;
        box-shadow: 0 2px 8px rgba(145, 68, 255, 0.08);
        position: relative;
        overflow: hidden;
    }

    .stat-card::before {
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

    .stat-card > * {
        position: relative;
        z-index: 2;
    }

    .stat-card:hover {
        transform: translateY(-2px);
        box-shadow: 0 8px 24px rgba(145, 68, 255, 0.15);
    }

    .empty-icon {
        width: 80px;
        height: 80px;
        background: rgba(16, 185, 129, 0.1);
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        margin: 0 auto 20px;
        color: var(--success-color);
        font-size: 2rem;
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
        <!-- Page Header -->
        <div class="dashboard-card">
          <div class="page-header">
            <h1 class="page-title">
              <i class="fas fa-exclamation-triangle" style="color: var(--danger-color);"></i>
              Overdue Payments
            </h1>
            <nav aria-label="breadcrumb">
              <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="{{ route('studentDashboard') }}">Dashboard</a></li>
                <li class="breadcrumb-item"><a href="{{ route('installments.index') }}">Installments</a></li>
                <li class="breadcrumb-item active">Overdue Payments</li>
              </ol>
            </nav>
          </div>

          <!-- Quick Navigation -->
          <div class="p-4">
            <ul class="nav nav-pills">
              <li class="nav-item">
                <a href="{{ route('installments.index') }}" class="nav-link">
                  <i class="fas fa-arrow-left"></i> Back to Plans
                </a>
              </li>
              <li class="nav-item">
                <a href="{{ route('installments.payments') }}" class="nav-link">
                  <i class="fas fa-list"></i> All Payments
                </a>
              </li>
              <li class="nav-item">
                <a href="{{ route('installments.upcoming') }}" class="nav-link">
                  <i class="fas fa-calendar-check"></i> Upcoming
                </a>
              </li>
              <li class="nav-item">
                <a href="{{ route('installments.history') }}" class="nav-link">
                  <i class="fas fa-history"></i> History
                </a>
              </li>
              <li class="nav-item">
                <a href="{{ route('installments.overdue') }}" class="nav-link active">
                  <i class="fas fa-exclamation-triangle"></i> Overdue
                </a>
              </li>
            </ul>
          </div>
        </div>

    <!-- Urgent Notice -->
    @if($overduePayments->count() > 0)
    <div class="row mb-4">
        <div class="col-12">
            <div class="alert alert-danger border-danger">
                <div class="d-flex align-items-center">
                    <i class="fas fa-exclamation-triangle fa-2x mr-3"></i>
                    <div>
                        <h5 class="alert-heading mb-1">Immediate Action Required!</h5>
                        <p class="mb-0">
                            You have <strong>{{ $overduePayments->total() }}</strong> overdue payment(s). 
                            Please make these payments as soon as possible to avoid any service interruption.
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </div>
    @endif

    <!-- Overdue Payments -->
    <div class="row">
        <div class="col-12">
            <div class="card border-danger">
                <div class="card-header bg-danger text-white">
                    <h5 class="card-title mb-0">
                        <i class="fas fa-exclamation-triangle"></i> 
                        Overdue Payments ({{ $overduePayments->total() }} total)
                    </h5>
                </div>
                <div class="card-body">
                    @if($overduePayments->count() > 0)
                        <div class="row">
                            @foreach($overduePayments as $payment)
                            <div class="col-lg-6 col-xl-4 mb-4">
                                <div class="card h-100 border-danger">
                                    <div class="card-body">
                                        <div class="d-flex justify-content-between align-items-start mb-3">
                                            <h6 class="card-title mb-0">{{ $payment->installmentPlan->course->title }}</h6>
                                            <span class="badge badge-danger">
                                                Payment #{{ $payment->installment_number }}
                                            </span>
                                        </div>
                                        
                                        <div class="mb-3">
                                            <div class="d-flex justify-content-between align-items-center">
                                                <span class="text-muted">Amount:</span>
                                                <strong class="h5 mb-0 text-danger">৳{{ number_format($payment->amount, 0) }}</strong>
                                            </div>
                                        </div>

                                        <div class="mb-3">
                                            <div class="d-flex justify-content-between align-items-center">
                                                <span class="text-muted">Due Date:</span>
                                                <div class="text-right">
                                                    <strong class="text-danger">{{ $payment->due_date->format('M d, Y') }}</strong>
                                                    <br><span class="badge badge-danger badge-sm">
                                                        {{ $payment->due_date->diffForHumans() }}
                                                    </span>
                                                </div>
                                            </div>
                                        </div>

                                        <div class="mb-3">
                                            <div class="d-flex justify-content-between align-items-center">
                                                <span class="text-muted">Days Overdue:</span>
                                                <strong class="text-danger">{{ $payment->due_date->diffInDays(now()) }} days</strong>
                                            </div>
                                        </div>

                                        <div class="mb-3">
                                            <div class="d-flex justify-content-between align-items-center">
                                                <span class="text-muted">Plan Progress:</span>
                                                <span class="text-sm">{{ $payment->installmentPlan->paid_installments }}/{{ $payment->installmentPlan->total_installments }}</span>
                                            </div>
                                            <div class="progress mt-1" style="height: 6px;">
                                                <div class="progress-bar bg-danger" 
                                                     style="width: {{ $payment->installmentPlan->progress_percentage }}%"></div>
                                            </div>
                                        </div>

                                        <div class="alert alert-warning py-2 mb-3">
                                            <small>
                                                <i class="fas fa-info-circle"></i>
                                                <strong>Late Fee:</strong> Additional charges may apply for overdue payments.
                                            </small>
                                        </div>

                                        <div class="d-flex justify-content-between">
                                            <a href="{{ route('installments.show', $payment->installmentPlan->id) }}" class="btn btn-sm btn-outline-primary">
                                                <i class="fas fa-eye"></i> View Plan
                                            </a>
                                            @if($payment->canBePaid())
                                            <a href="{{ route('installments.payment', $payment->id) }}" class="btn btn-sm btn-danger">
                                                <i class="fas fa-credit-card"></i> Pay Now
                                            </a>
                                            @endif
                                        </div>
                                    </div>
                                </div>
                            </div>
                            @endforeach
                        </div>

                        <!-- Pagination -->
                        <div class="d-flex justify-content-center mt-4">
                            {{ $overduePayments->links() }}
                        </div>

                        <!-- Summary -->
                        @php
                            $totalOverdue = $overduePayments->sum('amount');
                        @endphp
                        <div class="row mt-4">
                            <div class="col-md-6">
                                <div class="card bg-danger text-white">
                                    <div class="card-body text-center">
                                        <h4 class="mb-0">৳{{ number_format($totalOverdue, 0) }}</h4>
                                        <p class="mb-0">Total Overdue Amount</p>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="card bg-warning text-white">
                                    <div class="card-body text-center">
                                        <h4 class="mb-0">{{ $overduePayments->count() }}</h4>
                                        <p class="mb-0">Overdue Payments</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    @else
                        <div class="text-center py-5">
                            <i class="fas fa-check-circle fa-3x text-success mb-3"></i>
                            <h5 class="text-success">No Overdue Payments!</h5>
                            <p class="text-muted">Great job! You're up to date with all your payments.</p>
                            <div class="mt-3">
                                <a href="{{ route('installments.index') }}" class="btn btn-primary mr-2">
                                    <i class="fas fa-arrow-left"></i> Back to Plans
                                </a>
                                <a href="{{ route('installments.upcoming') }}" class="btn btn-outline-warning">
                                    <i class="fas fa-calendar-check"></i> View Upcoming Payments
                                </a>
                            </div>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>

    <!-- Payment Help -->
    @if($overduePayments->count() > 0)
    <div class="row mt-4">
        <div class="col-12">
            <div class="card bg-light">
                <div class="card-body">
                    <h6 class="card-title"><i class="fas fa-question-circle text-info"></i> Need Help with Payments?</h6>
                    <div class="row">
                        <div class="col-md-4">
                            <div class="d-flex align-items-start mb-2">
                                <i class="fas fa-phone text-primary mr-2 mt-1"></i>
                                <div>
                                    <strong>Call Support</strong>
                                    <p class="mb-0 text-sm text-muted">Contact our support team for payment assistance.</p>
                                    <small class="text-primary">+880-XXX-XXXXXX</small>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="d-flex align-items-start mb-2">
                                <i class="fas fa-envelope text-warning mr-2 mt-1"></i>
                                <div>
                                    <strong>Email Us</strong>
                                    <p class="mb-0 text-sm text-muted">Send us an email for payment queries.</p>
                                    <small class="text-primary">support@example.com</small>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="d-flex align-items-start mb-2">
                                <i class="fas fa-comments text-success mr-2 mt-1"></i>
                                <div>
                                    <strong>Live Chat</strong>
                                    <p class="mb-0 text-sm text-muted">Chat with our support team instantly.</p>
                                    <button class="btn btn-sm btn-outline-success mt-1">Start Chat</button>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    @endif
</div>

<style>
.badge-sm {
    font-size: 0.75em;
}
.text-sm {
    font-size: 0.875rem;
}
.border-danger {
    border-color: #dc3545 !important;
}
</style>
@endsection
