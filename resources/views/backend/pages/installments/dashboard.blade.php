@extends('backend.master')

@section('title', 'Installment Dashboard')

@section('content')
<div class="container-fluid">
    <!-- Page Header -->
    <div class="row mb-4">
        <div class="col-12">
            <div class="d-flex justify-content-between align-items-center">
                <h2 class="mb-0">Installment Management Dashboard</h2>
                <div>
                    <a href="{{ route('admin.installments.index') }}" class="btn btn-primary">
                        <i class="fas fa-list"></i> View All Plans
                    </a>
                    <a href="{{ route('admin.installments.create') }}" class="btn btn-success">
                        <i class="fas fa-plus"></i> Create Plan
                    </a>
                </div>
            </div>
        </div>
    </div>

    <!-- Statistics Cards -->
    <div class="row mb-4">
        <div class="col-lg-3 col-md-6 mb-3">
            <div class="card bg-primary text-white h-100">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <h3 class="mb-0">{{ $stats['total_plans'] }}</h3>
                            <p class="mb-0">Total Plans</p>
                        </div>
                        <div class="icon">
                            <i class="fas fa-calendar-alt fa-2x opacity-75"></i>
                        </div>
                    </div>
                </div>
                <div class="card-footer bg-primary-dark">
                    <a href="{{ route('admin.installments.index') }}" class="text-white text-decoration-none">
                        <small>View Details <i class="fas fa-arrow-right"></i></small>
                    </a>
                </div>
            </div>
        </div>

        <div class="col-lg-3 col-md-6 mb-3">
            <div class="card bg-success text-white h-100">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <h3 class="mb-0">{{ $stats['active_plans'] }}</h3>
                            <p class="mb-0">Active Plans</p>
                        </div>
                        <div class="icon">
                            <i class="fas fa-check-circle fa-2x opacity-75"></i>
                        </div>
                    </div>
                </div>
                <div class="card-footer bg-success-dark">
                    <a href="{{ route('admin.installments.index', ['status' => 'active']) }}" class="text-white text-decoration-none">
                        <small>View Active <i class="fas fa-arrow-right"></i></small>
                    </a>
                </div>
            </div>
        </div>

        <div class="col-lg-3 col-md-6 mb-3">
            <div class="card bg-danger text-white h-100">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <h3 class="mb-0">{{ $stats['overdue_payments'] }}</h3>
                            <p class="mb-0">Overdue Payments</p>
                        </div>
                        <div class="icon">
                            <i class="fas fa-exclamation-triangle fa-2x opacity-75"></i>
                        </div>
                    </div>
                </div>
                <div class="card-footer bg-danger-dark">
                    <a href="{{ route('admin.installments.overdue') }}" class="text-white text-decoration-none">
                        <small>View Overdue <i class="fas fa-arrow-right"></i></small>
                    </a>
                </div>
            </div>
        </div>

        <div class="col-lg-3 col-md-6 mb-3">
            <div class="card bg-info text-white h-100">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <h3 class="mb-0">৳{{ number_format($stats['pending_amount'], 0) }}</h3>
                            <p class="mb-0">Pending Amount</p>
                        </div>
                        <div class="icon">
                            <i class="fas fa-money-bill-wave fa-2x opacity-75"></i>
                        </div>
                    </div>
                </div>
                <div class="card-footer bg-info-dark">
                    <small>Total outstanding payments</small>
                </div>
            </div>
        </div>
    </div>

    <!-- Quick Stats Row -->
    <div class="row mb-4">
        <div class="col-lg-4 col-md-6 mb-3">
            <div class="card border-warning">
                <div class="card-body text-center">
                    <h4 class="text-warning">{{ $stats['due_today'] }}</h4>
                    <p class="mb-0">Payments Due Today</p>
                </div>
            </div>
        </div>
        <div class="col-lg-4 col-md-6 mb-3">
            <div class="card border-primary">
                <div class="card-body text-center">
                    <h4 class="text-primary">{{ $stats['due_this_week'] }}</h4>
                    <p class="mb-0">Due This Week</p>
                </div>
            </div>
        </div>
        <div class="col-lg-4 col-md-6 mb-3">
            <div class="card border-success">
                <div class="card-body text-center">
                    <h4 class="text-success">৳{{ number_format($stats['paid_amount'], 0) }}</h4>
                    <p class="mb-0">Total Collected</p>
                </div>
            </div>
        </div>
    </div>

    <div class="row">
        <!-- Recent Plans -->
        <div class="col-lg-6 mb-4">
            <div class="card h-100">
                <div class="card-header">
                    <h5 class="card-title mb-0">Recent Installment Plans</h5>
                </div>
                <div class="card-body">
                    @if($recentPlans->count() > 0)
                        <div class="list-group list-group-flush">
                            @foreach($recentPlans as $plan)
                            <div class="list-group-item d-flex justify-content-between align-items-center px-0">
                                <div>
                                    <h6 class="mb-1">{{ $plan->student?->name }}</h6>
                                    <p class="mb-1 text-muted">{{ $plan->course?->title }}</p>
                                    <small class="text-muted">{{ $plan->created_at->diffForHumans() }}</small>
                                </div>
                                <div class="text-right">
                                    <span class="badge badge-{{ $plan->status === 'active' ? 'success' : ($plan->status === 'overdue' ? 'danger' : 'secondary') }}">
                                        {{ ucfirst($plan->status) }}
                                    </span>
                                    <br>
                                    <small class="text-muted">৳{{ number_format($plan->total_amount, 0) }}</small>
                                </div>
                            </div>
                            @endforeach
                        </div>
                        <div class="text-center mt-3">
                            <a href="{{ route('admin.installments.index') }}" class="btn btn-outline-primary btn-sm">
                                View All Plans
                            </a>
                        </div>
                    @else
                        <div class="text-center py-4">
                            <i class="fas fa-calendar-alt fa-2x text-muted mb-2"></i>
                            <p class="text-muted">No recent plans</p>
                        </div>
                    @endif
                </div>
            </div>
        </div>

        <!-- Upcoming Payments -->
        <div class="col-lg-6 mb-4">
            <div class="card h-100">
                <div class="card-header">
                    <h5 class="card-title mb-0">Upcoming Payments</h5>
                </div>
                <div class="card-body">
                    @if($upcomingPayments->count() > 0)
                        <div class="list-group list-group-flush">
                            @foreach($upcomingPayments as $payment)
                            <div class="list-group-item d-flex justify-content-between align-items-center px-0">
                                <div>
                                    <h6 class="mb-1">{{ $payment->installmentPlan?->student?->name }}</h6>
                                    <p class="mb-1 text-muted">{{ $payment->installmentPlan->course->title }}</p>
                                    <small class="text-muted">
                                        Due: {{ $payment->due_date->format('M d, Y') }}
                                        @if($payment->due_date->isToday())
                                            <span class="badge badge-warning ml-1">Today</span>
                                        @elseif($payment->due_date->isTomorrow())
                                            <span class="badge badge-info ml-1">Tomorrow</span>
                                        @endif
                                    </small>
                                </div>
                                <div class="text-right">
                                    <strong>৳{{ number_format($payment->amount, 0) }}</strong>
                                    <br>
                                    <small class="text-muted">Installment #{{ $payment->installment_number }}</small>
                                </div>
                            </div>
                            @endforeach
                        </div>
                        <div class="text-center mt-3">
                            <a href="{{ route('admin.installments.upcoming') }}" class="btn btn-outline-primary btn-sm">
                                View All Upcoming
                            </a>
                        </div>
                    @else
                        <div class="text-center py-4">
                            <i class="fas fa-calendar-check fa-2x text-muted mb-2"></i>
                            <p class="text-muted">No upcoming payments</p>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>

<style>
.opacity-75 {
    opacity: 0.75;
}

.bg-primary-dark {
    background-color: rgba(0, 123, 255, 0.8) !important;
}

.bg-success-dark {
    background-color: rgba(40, 167, 69, 0.8) !important;
}

.bg-danger-dark {
    background-color: rgba(220, 53, 69, 0.8) !important;
}

.bg-info-dark {
    background-color: rgba(23, 162, 184, 0.8) !important;
}

.card-footer {
    padding: 0.5rem 1.25rem;
}

.list-group-item {
    border-left: none;
    border-right: none;
}

.list-group-item:first-child {
    border-top: none;
}

.list-group-item:last-child {
    border-bottom: none;
}
</style>
@endsection
