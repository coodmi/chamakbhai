@extends('frontend.master')

@section('title', 'All Payments')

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

    .table-glass {
        background: rgba(255, 255, 255, 0.95);
        backdrop-filter: blur(10px);
        border-radius: 12px;
        overflow: hidden;
        box-shadow: 0 2px 8px rgba(145, 68, 255, 0.08);
    }

    .table-glass .table {
        margin: 0;
        background: transparent;
    }

    .table-glass .table th {
        background: rgba(145, 68, 255, 0.05);
        border: none;
        font-weight: 600;
        color: var(--text-primary);
        padding: 16px;
    }

    .table-glass .table td {
        border: none;
        padding: 16px;
        border-bottom: 1px solid rgba(145, 68, 255, 0.05);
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

    .badge-success-glass {
        background: rgba(16, 185, 129, 0.1);
        color: var(--success-color);
        border: 1px solid rgba(16, 185, 129, 0.2);
    }

    .badge-warning-glass {
        background: rgba(245, 158, 11, 0.1);
        color: var(--warning-color);
        border: 1px solid rgba(245, 158, 11, 0.2);
    }

    .badge-danger-glass {
        background: rgba(239, 68, 68, 0.1);
        color: var(--danger-color);
        border: 1px solid rgba(239, 68, 68, 0.2);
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
              <i class="fas fa-list"></i>
              All Payments
            </h1>
            <nav aria-label="breadcrumb">
              <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="{{ route('studentDashboard') }}">Dashboard</a></li>
                <li class="breadcrumb-item"><a href="{{ route('installments.index') }}">Installments</a></li>
                <li class="breadcrumb-item active">All Payments</li>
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
                <a href="{{ route('installments.payments') }}" class="nav-link active">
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
              @if($overduePayments->count() > 0)
              <li class="nav-item">
                <a href="{{ route('installments.overdue') }}" class="nav-link">
                  <i class="fas fa-exclamation-triangle"></i> Overdue ({{ $overduePayments->count() }})
                </a>
              </li>
              @endif
            </ul>
          </div>
        </div>

        <!-- Upcoming Payments Alert -->
        @if($upcomingPayments->count() > 0)
        <div class="dashboard-card alert-glass" style="border-left: 4px solid var(--warning-color);">
          <div class="p-4">
            <h5 class="mb-3" style="color: var(--warning-color);">
              <i class="fas fa-calendar-check"></i> Upcoming Payments
            </h5>
            <p class="mb-3 text-muted">You have {{ $upcomingPayments->count() }} upcoming payments:</p>
            <div class="row">
              @foreach($upcomingPayments as $payment)
              <div class="col-md-6 col-lg-4 mb-3">
                <div class="p-3 rounded" style="background: rgba(255, 255, 255, 0.8); border: 1px solid rgba(145, 68, 255, 0.1);">
                  <div class="d-flex justify-content-between align-items-center">
                    <div>
                      <strong style="color: var(--text-primary);">{{ $payment->installmentPlan->course->title }}</strong><br>
                      <small class="text-muted">Due: {{ $payment->due_date->format('M d, Y') }}</small>
                    </div>
                    <div class="text-right">
                      <strong style="color: var(--primary-color);">৳{{ number_format($payment->amount, 0) }}</strong>
                      @if($payment->due_date->isToday())
                        <br><span class="badge-warning-glass">Due Today</span>
                      @endif
                    </div>
                  </div>
                </div>
              </div>
              @endforeach
            </div>
          </div>
        </div>
        @endif

        <!-- Overdue Payments Alert -->
        @if($overduePayments->count() > 0)
        <div class="dashboard-card alert-glass" style="border-left: 4px solid var(--danger-color);">
          <div class="p-4">
            <h5 class="mb-3" style="color: var(--danger-color);">
              <i class="fas fa-exclamation-triangle"></i> Overdue Payments
            </h5>
            <p class="mb-3 text-muted">You have {{ $overduePayments->count() }} overdue payments that need immediate attention:</p>
            <div class="row">
              @foreach($overduePayments->take(3) as $payment)
              <div class="col-md-6 col-lg-4 mb-3">
                <div class="p-3 rounded" style="background: rgba(255, 255, 255, 0.8); border: 1px solid rgba(239, 68, 68, 0.2);">
                  <div class="d-flex justify-content-between align-items-center">
                    <div>
                      <strong style="color: var(--text-primary);">{{ $payment->installmentPlan->course->title }}</strong><br>
                      <small class="text-muted">Due: {{ $payment->due_date->format('M d, Y') }}</small>
                    </div>
                    <div class="text-right">
                      <strong style="color: var(--danger-color);">৳{{ number_format($payment->amount, 0) }}</strong><br>
                      <span class="badge-danger-glass">{{ $payment->due_date->diffForHumans() }}</span>
                    </div>
                  </div>
                </div>
              </div>
              @endforeach
            </div>
            @if($overduePayments->count() > 3)
            <div class="mt-3">
              <a href="{{ route('installments.overdue') }}" class="btn-glass" style="background: rgba(239, 68, 68, 0.1); border-color: rgba(239, 68, 68, 0.2); color: var(--danger-color);">
                View All {{ $overduePayments->count() }} Overdue Payments
              </a>
            </div>
            @endif
          </div>
        </div>
        @endif

        <!-- All Payments Table -->
        <div class="dashboard-card">
          <div class="page-header">
            <h2 class="page-title" style="font-size: 1.25rem;">
              <i class="fas fa-table"></i>
              All Payments ({{ $payments->total() }} total)
            </h2>
          </div>
          <div class="p-0">
            @if($payments->count() > 0)
            <div class="table-glass">
              <table class="table">
                <thead>
                  <tr>
                    <th>Course</th>
                    <th>Payment #</th>
                    <th>Amount</th>
                    <th>Due Date</th>
                    <th>Status</th>
                    <th>Paid Date</th>
                    <th>Actions</th>
                  </tr>
                </thead>
                <tbody>
                  @foreach($payments as $payment)
                  <tr>
                    <td>
                      <strong style="color: var(--text-primary);">{{ $payment->installmentPlan->course->title }}</strong><br>
                      <small class="text-muted">Plan #{{ $payment->installmentPlan->id }}</small>
                    </td>
                    <td>
                      <strong style="color: var(--primary-color);">#{{ $payment->installment_number }}</strong>
                    </td>
                    <td>
                      <strong style="color: var(--text-primary);">৳{{ number_format($payment->amount, 0) }}</strong>
                      @if($payment->paid_amount > 0 && $payment->status === 'partial')
                        <br><small style="color: var(--primary-color);">Paid: ৳{{ number_format($payment->paid_amount, 0) }}</small>
                      @endif
                    </td>
                    <td>
                      <strong>{{ $payment->due_date->format('M d, Y') }}</strong>
                      @if($payment->status === 'pending' && $payment->due_date->isToday())
                        <br><span class="badge-warning-glass">Due Today</span>
                      @elseif($payment->status === 'pending' && $payment->due_date->isPast())
                        <br><span class="badge-danger-glass">{{ $payment->due_date->diffForHumans() }}</span>
                      @endif
                    </td>
                    <td>
                      @if($payment->status === 'paid')
                        <span class="badge-success-glass">
                          <i class="fas fa-check"></i> Paid
                        </span>
                      @elseif($payment->status === 'overdue')
                        <span class="badge-danger-glass">
                          <i class="fas fa-exclamation-triangle"></i> Overdue
                        </span>
                      @elseif($payment->status === 'pending')
                        <span class="badge-warning-glass">
                          <i class="fas fa-clock"></i> Pending
                        </span>
                      @else
                        <span class="badge-glass">{{ ucfirst($payment->status) }}</span>
                      @endif
                    </td>
                    <td>
                      {{ $payment->paid_date ? $payment->paid_date->format('M d, Y') : '-' }}
                    </td>
                    <td>
                      @if($payment->canBePaid())
                        <a href="{{ route('installments.payment', $payment->id) }}" class="btn-success-glass">
                          <i class="fas fa-credit-card"></i> Pay Now
                        </a>
                      @else
                        <a href="{{ route('installments.show', $payment->installmentPlan->id) }}" class="btn-glass">
                          <i class="fas fa-eye"></i> View Plan
                        </a>
                      @endif
                    </td>
                  </tr>
                  @endforeach
                </tbody>
              </table>
            </div>

            <!-- Pagination -->
            <div class="p-4 text-center">
              {{ $payments->links() }}
            </div>
            @else
            <div class="p-5 text-center">
              <div class="empty-icon">
                <i class="fas fa-receipt"></i>
              </div>
              <h3>No Payments Found</h3>
              <p>You don't have any installment payments yet.</p>
              <a href="{{ route('installments.index') }}" class="btn-glass">
                <i class="fas fa-arrow-left"></i> Back to Plans
              </a>
            </div>
            @endif
          </div>
        </div>
      </div>
    </div>
  </div>
</div>
@endsection
