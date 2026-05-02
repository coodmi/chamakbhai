@extends('frontend.master')

@section('title', 'Payment History')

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

    .badge-success-glass {
        background: rgba(16, 185, 129, 0.1);
        color: var(--success-color);
        border: 1px solid rgba(16, 185, 129, 0.2);
        border-radius: 6px;
        padding: 4px 8px;
        font-size: 0.75rem;
        font-weight: 500;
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
        background: rgba(145, 68, 255, 0.1);
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        margin: 0 auto 20px;
        color: var(--primary-color);
        font-size: 2rem;
    }

    code {
        font-size: 0.875rem;
        color: var(--primary-color);
        background: rgba(145, 68, 255, 0.1);
        padding: 0.2rem 0.4rem;
        border-radius: 0.25rem;
        border: 1px solid rgba(145, 68, 255, 0.2);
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
    <div class="row mb-4">
        <div class="col-12">
            <div class="d-flex justify-content-between align-items-center">
                <h2 class="mb-0">Payment History</h2>
                <nav aria-label="breadcrumb">
                    <ol class="breadcrumb mb-0">
                        <li class="breadcrumb-item"><a href="{{ route('studentDashboard') }}">Dashboard</a></li>
                        <li class="breadcrumb-item"><a href="{{ route('installments.index') }}">Installments</a></li>
                        <li class="breadcrumb-item active">Payment History</li>
                    </ol>
                </nav>
            </div>
        </div>
    </div>

    <!-- Quick Navigation -->
    <div class="row mb-4">
        <div class="col-12">
            <div class="card">
                <div class="card-body">
                    <div class="btn-group" role="group">
                        <a href="{{ route('installments.index') }}" class="btn btn-outline-secondary">
                            <i class="fas fa-arrow-left"></i> Back to Plans
                        </a>
                        <a href="{{ route('installments.payments') }}" class="btn btn-outline-primary">
                            <i class="fas fa-list"></i> All Payments
                        </a>
                        <a href="{{ route('installments.upcoming') }}" class="btn btn-outline-warning">
                            <i class="fas fa-calendar-check"></i> Upcoming
                        </a>
                        <a href="{{ route('installments.history') }}" class="btn btn-success">
                            <i class="fas fa-history"></i> History
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Payment History -->
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header">
                    <h5 class="card-title mb-0">
                        <i class="fas fa-history text-success"></i> 
                        Payment History ({{ $paidPayments->total() }} total)
                    </h5>
                </div>
                <div class="card-body">
                    @if($paidPayments->count() > 0)
                        <div class="table-responsive">
                            <table class="table table-striped table-hover">
                                <thead class="thead-light">
                                    <tr>
                                        <th>Course</th>
                                        <th>Payment #</th>
                                        <th>Amount</th>
                                        <th>Paid Date</th>
                                        <th>Transaction ID</th>
                                        <th>Payment Method</th>
                                        <th>Status</th>
                                        <th>Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($paidPayments as $payment)
                                    <tr class="table-success">
                                        <td>
                                            <strong>{{ $payment->installmentPlan->course->title }}</strong><br>
                                            <small class="text-muted">Plan #{{ $payment->installmentPlan->id }}</small>
                                        </td>
                                        <td>
                                            <strong>#{{ $payment->installment_number }}</strong>
                                        </td>
                                        <td>
                                            <strong class="text-success">৳{{ number_format($payment->amount, 0) }}</strong>
                                            @if($payment->paid_amount != $payment->amount)
                                                <br><small class="text-info">Paid: ৳{{ number_format($payment->paid_amount, 0) }}</small>
                                            @endif
                                        </td>
                                        <td>
                                            <strong>{{ $payment->paid_date->format('M d, Y') }}</strong><br>
                                            <small class="text-muted">{{ $payment->paid_date->format('h:i A') }}</small>
                                        </td>
                                        <td>
                                            @if($payment->transaction_id)
                                                <code>{{ $payment->transaction_id }}</code>
                                            @else
                                                <span class="text-muted">-</span>
                                            @endif
                                        </td>
                                        <td>
                                            @if($payment->payment_method)
                                                <span class="badge badge-info">{{ ucfirst($payment->payment_method) }}</span>
                                            @else
                                                <span class="text-muted">-</span>
                                            @endif
                                        </td>
                                        <td>
                                            <span class="badge badge-success">
                                                <i class="fas fa-check"></i> Paid
                                            </span>
                                        </td>
                                        <td>
                                            <a href="{{ route('installments.show', $payment->installmentPlan->id) }}" class="btn btn-sm btn-outline-primary">
                                                <i class="fas fa-eye"></i> View Plan
                                            </a>
                                        </td>
                                    </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>

                        <!-- Pagination -->
                        <div class="d-flex justify-content-center mt-4">
                            {{ $paidPayments->links() }}
                        </div>

                        <!-- Payment Summary -->
                        @php
                            $totalPaid = $paidPayments->sum('paid_amount');
                            $totalPayments = $paidPayments->count();
                        @endphp
                        <div class="row mt-4">
                            <div class="col-md-6">
                                <div class="card bg-success text-white">
                                    <div class="card-body text-center">
                                        <h4 class="mb-0">৳{{ number_format($totalPaid, 0) }}</h4>
                                        <p class="mb-0">Total Amount Paid</p>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="card bg-info text-white">
                                    <div class="card-body text-center">
                                        <h4 class="mb-0">{{ $totalPayments }}</h4>
                                        <p class="mb-0">Successful Payments</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    @else
                        <div class="text-center py-5">
                            <i class="fas fa-history fa-3x text-muted mb-3"></i>
                            <h5 class="text-muted">No Payment History</h5>
                            <p class="text-muted">You haven't made any payments yet.</p>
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

    <!-- Download Options -->
    @if($paidPayments->count() > 0)
    <div class="row mt-4">
        <div class="col-12">
            <div class="card bg-light">
                <div class="card-body">
                    <h6 class="card-title"><i class="fas fa-download text-primary"></i> Download Options</h6>
                    <p class="text-muted mb-3">Download your payment history for your records.</p>
                    <div class="btn-group" role="group">
                        <button type="button" class="btn btn-outline-primary" onclick="window.print()">
                            <i class="fas fa-print"></i> Print History
                        </button>
                        <button type="button" class="btn btn-outline-success" disabled>
                            <i class="fas fa-file-excel"></i> Export to Excel
                        </button>
                        <button type="button" class="btn btn-outline-danger" disabled>
                            <i class="fas fa-file-pdf"></i> Export to PDF
                        </button>
                    </div>
                    <small class="text-muted d-block mt-2">
                        <i class="fas fa-info-circle"></i> Export features will be available soon.
                    </small>
                </div>
            </div>
        </div>
    </div>
    @endif
</div>

<style>
.table-success {
    background-color: rgba(40, 167, 69, 0.1);
}
code {
    font-size: 0.875rem;
    color: #e83e8c;
    background-color: #f8f9fa;
    padding: 0.2rem 0.4rem;
    border-radius: 0.25rem;
}
@media print {
    .btn, .card-header, nav, .pagination {
        display: none !important;
    }
    .card {
        border: none !important;
        box-shadow: none !important;
    }
}
</style>
@endsection
