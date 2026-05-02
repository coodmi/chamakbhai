@extends('frontend.userPanel.student.studentLayout')

@section('title', 'My Installment Plans')

@section('content')
<div class="container-fluid">
    <!-- Page Header -->
    <div class="row mb-4">
        <div class="col-12">
            <div class="d-flex justify-content-between align-items-center">
                <h2 class="mb-0">My Installment Plans</h2>
                <nav aria-label="breadcrumb">
                    <ol class="breadcrumb mb-0">
                        <li class="breadcrumb-item"><a href="{{ route('studentDashboard') }}">Dashboard</a></li>
                        <li class="breadcrumb-item active">Installments</li>
                    </ol>
                </nav>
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
                            <h4 class="mb-0">{{ $stats['total_plans'] }}</h4>
                            <p class="mb-0">Total Plans</p>
                        </div>
                        <div class="icon">
                            <i class="fas fa-calendar-alt fa-2x opacity-75"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-lg-3 col-md-6 mb-3">
            <div class="card bg-success text-white h-100">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <h4 class="mb-0">{{ $stats['active_plans'] }}</h4>
                            <p class="mb-0">Active Plans</p>
                        </div>
                        <div class="icon">
                            <i class="fas fa-check-circle fa-2x opacity-75"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-lg-3 col-md-6 mb-3">
            <div class="card bg-info text-white h-100">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <h4 class="mb-0">৳{{ number_format($stats['paid_amount'], 0) }}</h4>
                            <p class="mb-0">Total Paid</p>
                        </div>
                        <div class="icon">
                            <i class="fas fa-money-bill-wave fa-2x opacity-75"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-lg-3 col-md-6 mb-3">
            <div class="card bg-warning text-white h-100">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <h4 class="mb-0">৳{{ number_format($stats['remaining_amount'], 0) }}</h4>
                            <p class="mb-0">Remaining</p>
                        </div>
                        <div class="icon">
                            <i class="fas fa-clock fa-2x opacity-75"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Quick Actions -->
    <div class="row mb-4">
        <div class="col-12">
            <div class="card">
                <div class="card-body">
                    <h5 class="card-title">Quick Actions</h5>
                    <div class="btn-group" role="group">
                        <a href="{{ route('installments.payments') }}" class="btn btn-outline-primary">
                            <i class="fas fa-list"></i> All Payments
                        </a>
                        <a href="{{ route('installments.upcoming') }}" class="btn btn-outline-warning">
                            <i class="fas fa-calendar-check"></i> Upcoming Payments
                        </a>
                        <a href="{{ route('installments.history') }}" class="btn btn-outline-success">
                            <i class="fas fa-history"></i> Payment History
                        </a>
                        @if($stats['overdue_plans'] > 0)
                        <a href="{{ route('installments.overdue') }}" class="btn btn-outline-danger">
                            <i class="fas fa-exclamation-triangle"></i> Overdue Payments
                        </a>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Installment Plans -->
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header">
                    <h5 class="card-title mb-0">My Installment Plans</h5>
                </div>
                <div class="card-body">
                    @if($installmentPlans->count() > 0)
                        <div class="row">
                            @foreach($installmentPlans as $plan)
                            <div class="col-lg-6 col-xl-4 mb-4">
                                <div class="card h-100 border-left-{{ $plan->status === 'active' ? 'success' : ($plan->status === 'overdue' ? 'danger' : 'secondary') }}">
                                    <div class="card-body">
                                        <div class="d-flex justify-content-between align-items-start mb-3">
                                            <h6 class="card-title mb-0">{{ $plan->course->title }}</h6>
                                            <span class="badge badge-{{ $plan->status === 'active' ? 'success' : ($plan->status === 'overdue' ? 'danger' : ($plan->status === 'completed' ? 'primary' : 'secondary')) }}">
                                                {{ ucfirst($plan->status) }}
                                            </span>
                                        </div>

                                        <div class="mb-3">
                                            <div class="d-flex justify-content-between text-sm">
                                                <span>Progress</span>
                                                <span>{{ $plan->paid_installments }}/{{ $plan->total_installments }} payments</span>
                                            </div>
                                            <div class="progress" style="height: 8px;">
                                                <div class="progress-bar bg-{{ $plan->status === 'completed' ? 'success' : 'primary' }}"
                                                     style="width: {{ $plan->progress_percentage }}%"></div>
                                            </div>
                                            <small class="text-muted">{{ number_format($plan->progress_percentage, 1) }}% complete</small>
                                        </div>

                                        <div class="row text-center mb-3">
                                            <div class="col-6">
                                                <div class="border-right">
                                                    <h6 class="mb-0 text-success">৳{{ number_format($plan->paid_amount, 0) }}</h6>
                                                    <small class="text-muted">Paid</small>
                                                </div>
                                            </div>
                                            <div class="col-6">
                                                <h6 class="mb-0 text-warning">৳{{ number_format($plan->remaining_amount, 0) }}</h6>
                                                <small class="text-muted">Remaining</small>
                                            </div>
                                        </div>

                                        @if($plan->next_payment)
                                        <div class="alert alert-info py-2 mb-3">
                                            <small>
                                                <strong>Next Payment:</strong> ৳{{ number_format($plan->next_payment->amount, 0) }}<br>
                                                <strong>Due:</strong> {{ $plan->next_payment->due_date->format('M d, Y') }}
                                                @if($plan->next_payment->due_date->isPast())
                                                    <span class="badge badge-danger ml-1">Overdue</span>
                                                @elseif($plan->next_payment->due_date->isToday())
                                                    <span class="badge badge-warning ml-1">Due Today</span>
                                                @endif
                                            </small>
                                        </div>
                                        @endif

                                        <div class="d-flex justify-content-between">
                                            <a href="{{ route('installments.show', $plan->id) }}" class="btn btn-sm btn-outline-primary">
                                                <i class="fas fa-eye"></i> View Details
                                            </a>
                                            @if($plan->next_payment && $plan->next_payment->canBePaid())
                                            <a href="{{ route('installments.payment', $plan->next_payment->id) }}" class="btn btn-sm btn-success">
                                                <i class="fas fa-credit-card"></i> Pay Now
                                            </a>
                                            @endif
                                        </div>
                                    </div>
                                </div>
                            </div>
                            @endforeach
                        </div>
                    @else
                        <div class="text-center py-5">
                            <i class="fas fa-calendar-alt fa-3x text-muted mb-3"></i>
                            <h5 class="text-muted">No Installment Plans Found</h5>
                            <p class="text-muted">You don't have any installment payment plans yet.</p>
                            <a href="{{ route('studentDashboard') }}" class="btn btn-primary">
                                <i class="fas fa-arrow-left"></i> Back to Dashboard
                            </a>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>

<style>
.border-left-success {
    border-left: 4px solid #28a745 !important;
}
.border-left-danger {
    border-left: 4px solid #dc3545 !important;
}
.border-left-secondary {
    border-left: 4px solid #6c757d !important;
}
.opacity-75 {
    opacity: 0.75;
}
</style>
@endsection
