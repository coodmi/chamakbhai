@extends('frontend.userPanel.student.studentLayout')

@section('title', 'Installment Plan Details')

@section('content')
<div class="container-fluid">
    <!-- Page Header -->
    <div class="row mb-4">
        <div class="col-12">
            <div class="d-flex justify-content-between align-items-center">
                <h2 class="mb-0">Installment Plan Details</h2>
                <nav aria-label="breadcrumb">
                    <ol class="breadcrumb mb-0">
                        <li class="breadcrumb-item"><a href="{{ route('studentDashboard') }}">Dashboard</a></li>
                        <li class="breadcrumb-item"><a href="{{ route('installments.index') }}">Installments</a></li>
                        <li class="breadcrumb-item active">Plan Details</li>
                    </ol>
                </nav>
            </div>
        </div>
    </div>

    <!-- Plan Overview -->
    <div class="row mb-4">
        <div class="col-lg-8">
            <div class="card">
                <div class="card-header">
                    <h5 class="card-title mb-0">{{ $installmentPlan->course->title }}</h5>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-6">
                            <table class="table table-borderless">
                                <tr>
                                    <td><strong>Total Amount:</strong></td>
                                    <td>৳{{ number_format($installmentPlan->total_amount, 2) }}</td>
                                </tr>
                                <tr>
                                    <td><strong>Paid Amount:</strong></td>
                                    <td class="text-success">৳{{ number_format($installmentPlan->paid_amount, 2) }}</td>
                                </tr>
                                <tr>
                                    <td><strong>Remaining:</strong></td>
                                    <td class="text-warning">৳{{ number_format($installmentPlan->remaining_amount, 2) }}</td>
                                </tr>
                                <tr>
                                    <td><strong>Status:</strong></td>
                                    <td>
                                        <span class="badge badge-{{ $installmentPlan->status === 'active' ? 'success' : ($installmentPlan->status === 'overdue' ? 'danger' : ($installmentPlan->status === 'completed' ? 'primary' : 'secondary')) }}">
                                            {{ ucfirst($installmentPlan->status) }}
                                        </span>
                                    </td>
                                </tr>
                            </table>
                        </div>
                        <div class="col-md-6">
                            <table class="table table-borderless">
                                <tr>
                                    <td><strong>Total Installments:</strong></td>
                                    <td>{{ $installmentPlan->total_installments }}</td>
                                </tr>
                                <tr>
                                    <td><strong>Paid Installments:</strong></td>
                                    <td>{{ $installmentPlan->paid_installments }}</td>
                                </tr>
                                <tr>
                                    <td><strong>Installment Amount:</strong></td>
                                    <td>৳{{ number_format($installmentPlan->installment_amount, 2) }}</td>
                                </tr>
                                <tr>
                                    <td><strong>Frequency:</strong></td>
                                    <td>{{ ucfirst($installmentPlan->frequency) }}</td>
                                </tr>
                            </table>
                        </div>
                    </div>

                    <!-- Progress Bar -->
                    <div class="mt-3">
                        <div class="d-flex justify-content-between text-sm mb-1">
                            <span>Payment Progress</span>
                            <span>{{ $installmentPlan->paid_installments }}/{{ $installmentPlan->total_installments }} payments ({{ number_format($installmentPlan->progress_percentage, 1) }}%)</span>
                        </div>
                        <div class="progress" style="height: 12px;">
                            <div class="progress-bar bg-{{ $installmentPlan->status === 'completed' ? 'success' : 'primary' }}" 
                                 style="width: {{ $installmentPlan->progress_percentage }}%"></div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-lg-4">
            @if($installmentPlan->next_payment)
            <div class="card border-warning">
                <div class="card-header bg-warning text-dark">
                    <h6 class="card-title mb-0">
                        <i class="fas fa-calendar-check"></i> Next Payment
                    </h6>
                </div>
                <div class="card-body">
                    <h4 class="text-warning">৳{{ number_format($installmentPlan->next_payment->amount, 2) }}</h4>
                    <p class="mb-2">
                        <strong>Due Date:</strong> {{ $installmentPlan->next_payment->due_date->format('M d, Y') }}
                        @if($installmentPlan->next_payment->due_date->isPast())
                            <span class="badge badge-danger ml-1">Overdue</span>
                        @elseif($installmentPlan->next_payment->due_date->isToday())
                            <span class="badge badge-warning ml-1">Due Today</span>
                        @else
                            <span class="badge badge-info ml-1">{{ $installmentPlan->next_payment->days_until_due }} days left</span>
                        @endif
                    </p>
                    <p class="mb-3">
                        <strong>Installment #:</strong> {{ $installmentPlan->next_payment->installment_number }}
                    </p>
                    @if($installmentPlan->next_payment->canBePaid())
                    <a href="{{ route('installments.payment', $installmentPlan->next_payment->id) }}" class="btn btn-warning btn-block">
                        <i class="fas fa-credit-card"></i> Pay Now
                    </a>
                    @endif
                </div>
            </div>
            @endif

            @if($installmentPlan->overdue_payments->count() > 0)
            <div class="card border-danger mt-3">
                <div class="card-header bg-danger text-white">
                    <h6 class="card-title mb-0">
                        <i class="fas fa-exclamation-triangle"></i> Overdue Payments
                    </h6>
                </div>
                <div class="card-body">
                    <p class="text-danger mb-2">
                        <strong>{{ $installmentPlan->overdue_payments->count() }}</strong> payment(s) overdue
                    </p>
                    <p class="mb-3">
                        Total overdue: <strong>৳{{ number_format($installmentPlan->overdue_payments->sum('amount'), 2) }}</strong>
                    </p>
                    <a href="{{ route('installments.overdue') }}" class="btn btn-danger btn-block">
                        <i class="fas fa-eye"></i> View Overdue
                    </a>
                </div>
            </div>
            @endif
        </div>
    </div>

    <!-- Payment Schedule -->
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header">
                    <h5 class="card-title mb-0">Payment Schedule</h5>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-striped">
                            <thead>
                                <tr>
                                    <th>#</th>
                                    <th>Due Date</th>
                                    <th>Amount</th>
                                    <th>Status</th>
                                    <th>Paid Date</th>
                                    <th>Transaction ID</th>
                                    <th>Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($installmentPlan->installmentPayments as $payment)
                                <tr class="{{ $payment->status === 'overdue' ? 'table-danger' : ($payment->status === 'paid' ? 'table-success' : '') }}">
                                    <td>{{ $payment->installment_number }}</td>
                                    <td>
                                        {{ $payment->due_date->format('M d, Y') }}
                                        @if($payment->status === 'pending' && $payment->due_date->isToday())
                                            <span class="badge badge-warning ml-1">Due Today</span>
                                        @elseif($payment->status === 'pending' && $payment->due_date->isPast())
                                            <span class="badge badge-danger ml-1">{{ $payment->days_overdue }} days overdue</span>
                                        @endif
                                    </td>
                                    <td>৳{{ number_format($payment->amount, 2) }}</td>
                                    <td>
                                        <span class="badge badge-{{ $payment->status_badge['class'] }}">
                                            {{ $payment->status_badge['text'] }}
                                        </span>
                                    </td>
                                    <td>
                                        {{ $payment->paid_date ? $payment->paid_date->format('M d, Y') : '-' }}
                                    </td>
                                    <td>
                                        {{ $payment->transaction_id ?? '-' }}
                                    </td>
                                    <td>
                                        @if($payment->canBePaid())
                                            <a href="{{ route('installments.payment', $payment->id) }}" class="btn btn-sm btn-success">
                                                <i class="fas fa-credit-card"></i> Pay
                                            </a>
                                        @elseif($payment->status === 'paid')
                                            <span class="text-success">
                                                <i class="fas fa-check-circle"></i> Paid
                                            </span>
                                        @else
                                            -
                                        @endif
                                    </td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
.badge-success { background-color: #28a745; }
.badge-warning { background-color: #ffc107; color: #212529; }
.badge-danger { background-color: #dc3545; }
.badge-info { background-color: #17a2b8; }
.badge-secondary { background-color: #6c757d; }
</style>
@endsection
