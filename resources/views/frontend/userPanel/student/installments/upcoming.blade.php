@extends('frontend.master')

@section('title', 'Upcoming Payments')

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

    .payment-card.warning {
        border-left: 4px solid var(--warning-color);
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

    .btn-success-glass {
        background: rgba(16, 185, 129, 0.1);
        border: 1px solid rgba(16, 185, 129, 0.2);
        color: var(--success-color);
    }

    .btn-success-glass:hover {
        background: rgba(16, 185, 129, 0.15);
        border-color: rgba(16, 185, 129, 0.3);
        color: var(--success-color);
    }

    .badge-glass {
        background: rgba(145, 68, 255, 0.1);
        color: var(--primary-color);
        border: 1px solid rgba(145, 68, 255, 0.2);
        border-radius: 6px;
        padding: 4px 8px;
        font-size: 0.75rem;
        font-weight: 500;
    }

    .badge-warning-glass {
        background: rgba(245, 158, 11, 0.1);
        color: var(--warning-color);
        border: 1px solid rgba(245, 158, 11, 0.2);
    }

    .badge-info-glass {
        background: rgba(59, 130, 246, 0.1);
        color: #3b82f6;
        border: 1px solid rgba(59, 130, 246, 0.2);
    }

    .progress-glass {
        background: rgba(145, 68, 255, 0.1);
        border-radius: 6px;
        height: 6px;
        overflow: hidden;
    }

    .progress-glass .progress-bar {
        background: var(--primary-color);
        border-radius: 6px;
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
              <i class="fas fa-calendar-check" style="color: var(--warning-color);"></i>
              Upcoming Payments
            </h1>
            <nav aria-label="breadcrumb">
              <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="{{ route('studentDashboard') }}">Dashboard</a></li>
                <li class="breadcrumb-item"><a href="{{ route('installments.index') }}">Installments</a></li>
                <li class="breadcrumb-item active">Upcoming Payments</li>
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
                <a href="{{ route('installments.upcoming') }}" class="nav-link active">
                  <i class="fas fa-calendar-check"></i> Upcoming
                </a>
              </li>
              <li class="nav-item">
                <a href="{{ route('installments.history') }}" class="nav-link">
                  <i class="fas fa-history"></i> History
                </a>
              </li>
            </ul>
          </div>
        </div>

        <!-- Upcoming Payments -->
        <div class="dashboard-card">
          <div class="page-header">
            <h2 class="page-title" style="font-size: 1.25rem;">
              <i class="fas fa-calendar-check" style="color: var(--warning-color);"></i>
              Upcoming Payments ({{ $upcomingPayments->total() }} total)
            </h2>
          </div>
          <div class="p-4">
            @if($upcomingPayments->count() > 0)
            <div class="row">
              @foreach($upcomingPayments as $payment)
              <div class="col-lg-6 col-xl-4 mb-4">
                <div class="payment-card warning">
                  <div class="p-4">
                    <div class="d-flex justify-content-between align-items-start mb-3">
                      <h6 class="mb-0" style="color: var(--text-primary); font-weight: 600;">
                        {{ $payment->installmentPlan->course->title }}
                      </h6>
                      <span class="badge-warning-glass">
                        Payment #{{ $payment->installment_number }}
                      </span>
                    </div>

                    <div class="mb-3">
                      <div class="d-flex justify-content-between align-items-center">
                        <span class="text-muted">Amount:</span>
                        <strong class="h5 mb-0" style="color: var(--primary-color);">৳{{ number_format($payment->amount, 0) }}</strong>
                      </div>
                    </div>

                    <div class="mb-3">
                      <div class="d-flex justify-content-between align-items-center">
                        <span class="text-muted">Due Date:</span>
                        <div class="text-right">
                          <strong style="color: var(--text-primary);">{{ $payment->due_date->format('M d, Y') }}</strong>
                          @if($payment->due_date->isToday())
                            <br><span class="badge-warning-glass">Due Today</span>
                          @elseif($payment->due_date->isTomorrow())
                            <br><span class="badge-info-glass">Due Tomorrow</span>
                          @else
                            <br><small class="text-muted">{{ $payment->due_date->diffForHumans() }}</small>
                          @endif
                        </div>
                      </div>
                    </div>

                    <div class="mb-3">
                      <div class="d-flex justify-content-between align-items-center mb-1">
                        <span class="text-muted">Plan Progress:</span>
                        <span style="font-size: 0.875rem; color: var(--text-secondary);">
                          {{ $payment->installmentPlan->paid_installments }}/{{ $payment->installmentPlan->total_installments }}
                        </span>
                      </div>
                      <div class="progress-glass">
                        <div class="progress-bar" style="width: {{ $payment->installmentPlan->progress_percentage }}%"></div>
                      </div>
                    </div>

                    <div class="d-flex justify-content-between gap-2">
                      <a href="{{ route('installments.show', $payment->installmentPlan->id) }}" class="btn-glass">
                        <i class="fas fa-eye"></i> View Plan
                      </a>
                      @if($payment->canBePaid())
                      <a href="{{ route('installments.payment', $payment->id) }}" class="btn-success-glass">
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
            <div class="text-center mt-4">
              {{ $upcomingPayments->links() }}
            </div>
            @else
            <div class="text-center py-5">
              <div class="empty-icon">
                <i class="fas fa-calendar-check"></i>
              </div>
              <h3 style="color: var(--text-primary);">No Upcoming Payments</h3>
              <p class="text-muted">You don't have any upcoming payments at the moment.</p>
              <div class="mt-3 d-flex gap-3 justify-content-center">
                <a href="{{ route('installments.index') }}" class="btn-glass">
                  <i class="fas fa-arrow-left"></i> Back to Plans
                </a>
                <a href="{{ route('installments.history') }}" class="btn-success-glass">
                  <i class="fas fa-history"></i> View Payment History
                </a>
              </div>
            </div>
            @endif
          </div>
        </div>

        <!-- Payment Tips -->
        @if($upcomingPayments->count() > 0)
        <div class="dashboard-card">
          <div class="p-4">
            <h6 class="mb-4" style="color: var(--text-primary); font-weight: 600;">
              <i class="fas fa-lightbulb" style="color: var(--warning-color);"></i> Payment Tips
            </h6>
            <div class="row">
              <div class="col-md-4 mb-3">
                <div class="d-flex align-items-start">
                  <div class="p-2 rounded me-3" style="background: rgba(145, 68, 255, 0.1);">
                    <i class="fas fa-clock" style="color: var(--primary-color);"></i>
                  </div>
                  <div>
                    <strong style="color: var(--text-primary);">Pay Early</strong>
                    <p class="mb-0 text-muted" style="font-size: 0.875rem;">
                      Make payments a few days before the due date to avoid any delays.
                    </p>
                  </div>
                </div>
              </div>
              <div class="col-md-4 mb-3">
                <div class="d-flex align-items-start">
                  <div class="p-2 rounded me-3" style="background: rgba(245, 158, 11, 0.1);">
                    <i class="fas fa-bell" style="color: var(--warning-color);"></i>
                  </div>
                  <div>
                    <strong style="color: var(--text-primary);">Set Reminders</strong>
                    <p class="mb-0 text-muted" style="font-size: 0.875rem;">
                      Set calendar reminders for your upcoming payment due dates.
                    </p>
                  </div>
                </div>
              </div>
              <div class="col-md-4 mb-3">
                <div class="d-flex align-items-start">
                  <div class="p-2 rounded me-3" style="background: rgba(16, 185, 129, 0.1);">
                    <i class="fas fa-shield-alt" style="color: var(--success-color);"></i>
                  </div>
                  <div>
                    <strong style="color: var(--text-primary);">Secure Payments</strong>
                    <p class="mb-0 text-muted" style="font-size: 0.875rem;">
                      All payments are processed securely through our payment gateway.
                    </p>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>
        @endif
      </div>
    </div>
  </div>
</div>
@endsection
