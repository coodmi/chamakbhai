@extends('backend.master')

@section('title', 'Installment Plan Details')

@section('content')
<div class="container-fluid">
    <!-- Page Header -->
    <div class="row mb-4">
        <div class="col-12">
            <div class="d-flex justify-content-between align-items-center">
                <h2 class="mb-0">Installment Plan #{{ $installmentPlan->id }}</h2>
                <div>
                    <a href="{{ route('admin.installments.index') }}" class="btn btn-secondary">
                        <i class="fas fa-arrow-left"></i> Back to List
                    </a>
                    <button type="button" class="btn btn-warning" data-toggle="modal" data-target="#statusModal">
                        <i class="fas fa-edit"></i> Update Status
                    </button>
                </div>
            </div>
        </div>
    </div>

    <!-- Plan Overview -->
    <div class="row mb-4">
        <div class="col-lg-8">
            <div class="card">
                <div class="card-header">
                    <h5 class="card-title mb-0">Plan Overview</h5>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-6">
                            <table class="table table-borderless">
                                <tr>
                                    <td><strong>Student:</strong></td>
                                    <td>{{ $installmentPlan->student->name }}</td>
                                </tr>
                                <tr>
                                    <td><strong>Email:</strong></td>
                                    <td>{{ $installmentPlan->student->email }}</td>
                                </tr>
                                <tr>
                                    <td><strong>Phone:</strong></td>
                                    <td>{{ $installmentPlan->student->phone }}</td>
                                </tr>
                                <tr>
                                    <td><strong>Course:</strong></td>
                                    <td>{{ $installmentPlan->course->title }}</td>
                                </tr>
                                <tr>
                                    <td><strong>Order ID:</strong></td>
                                    <td>
                                        <a href="{{ route('admin.orders.show', $installmentPlan->order_id) }}" class="text-primary">
                                            #{{ $installmentPlan->order_id }}
                                        </a>
                                    </td>
                                </tr>
                            </table>
                        </div>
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
                                    <td><strong>Installments:</strong></td>
                                    <td>{{ $installmentPlan->paid_installments }}/{{ $installmentPlan->total_installments }}</td>
                                </tr>
                                <tr>
                                    <td><strong>Status:</strong></td>
                                    <td>
                                        <span class="badge badge-{{ $installmentPlan->status === 'active' ? 'success' : ($installmentPlan->status === 'overdue' ? 'danger' : ($installmentPlan->status === 'completed' ? 'primary' : 'secondary')) }} badge-lg">
                                            {{ ucfirst($installmentPlan->status) }}
                                        </span>
                                    </td>
                                </tr>
                            </table>
                        </div>
                    </div>

                    <!-- Progress Bar -->
                    <div class="mt-3">
                        <div class="d-flex justify-content-between text-sm mb-1">
                            <span>Payment Progress</span>
                            <span>{{ number_format($installmentPlan->progress_percentage, 1) }}% Complete</span>
                        </div>
                        <div class="progress" style="height: 15px;">
                            <div class="progress-bar bg-{{ $installmentPlan->status === 'completed' ? 'success' : 'primary' }}" 
                                 style="width: {{ $installmentPlan->progress_percentage }}%"></div>
                        </div>
                    </div>

                    @if($installmentPlan->notes)
                    <div class="mt-3">
                        <strong>Notes:</strong>
                        <p class="text-muted">{{ $installmentPlan->notes }}</p>
                    </div>
                    @endif
                </div>
            </div>
        </div>

        <div class="col-lg-4">
            @if($installmentPlan->next_payment)
            <div class="card border-warning mb-3">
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
                        @endif
                    </p>
                    <p class="mb-3">
                        <strong>Installment #:</strong> {{ $installmentPlan->next_payment->installment_number }}
                    </p>
                    <button type="button" class="btn btn-success btn-block" 
                            data-toggle="modal" data-target="#markPaidModal{{ $installmentPlan->next_payment->id }}">
                        <i class="fas fa-check"></i> Mark as Paid
                    </button>
                </div>
            </div>
            @endif

            @if($installmentPlan->overdue_payments->count() > 0)
            <div class="card border-danger">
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
                    <a href="{{ route('admin.installments.overdue') }}" class="btn btn-danger btn-block">
                        <i class="fas fa-eye"></i> View All Overdue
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
                        <table class="table table-striped table-hover">
                            <thead class="thead-dark">
                                <tr>
                                    <th>#</th>
                                    <th>Due Date</th>
                                    <th>Amount</th>
                                    <th>Status</th>
                                    <th>Paid Date</th>
                                    <th>Transaction ID</th>
                                    <th>Actions</th>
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
                                            <button type="button" class="btn btn-sm btn-success" 
                                                    data-toggle="modal" data-target="#markPaidModal{{ $payment->id }}">
                                                <i class="fas fa-check"></i> Mark Paid
                                            </button>
                                        @elseif($payment->status === 'paid')
                                            <span class="text-success">
                                                <i class="fas fa-check-circle"></i> Paid
                                            </span>
                                        @else
                                            -
                                        @endif
                                    </td>
                                </tr>

                                <!-- Mark as Paid Modal -->
                                @if($payment->canBePaid())
                                <div class="modal fade" id="markPaidModal{{ $payment->id }}" tabindex="-1">
                                    <div class="modal-dialog">
                                        <div class="modal-content">
                                            <form method="POST" action="{{ route('admin.installments.payments.mark-paid', $payment->id) }}">
                                                @csrf
                                                <div class="modal-header">
                                                    <h5 class="modal-title">Mark Payment as Paid</h5>
                                                    <button type="button" class="close" data-dismiss="modal">
                                                        <span>&times;</span>
                                                    </button>
                                                </div>
                                                <div class="modal-body">
                                                    <p><strong>Amount:</strong> ৳{{ number_format($payment->amount, 2) }}</p>
                                                    <p><strong>Due Date:</strong> {{ $payment->due_date->format('M d, Y') }}</p>
                                                    
                                                    <div class="form-group">
                                                        <label>Transaction ID</label>
                                                        <input type="text" name="transaction_id" class="form-control" placeholder="Enter transaction ID">
                                                    </div>
                                                    <div class="form-group">
                                                        <label>Payment Method</label>
                                                        <select name="payment_method" class="form-control">
                                                            <option value="">Select method</option>
                                                            <option value="SSL Commerz">SSL Commerz</option>
                                                            <option value="Bank Transfer">Bank Transfer</option>
                                                            <option value="Cash">Cash</option>
                                                            <option value="Mobile Banking">Mobile Banking</option>
                                                            <option value="Other">Other</option>
                                                        </select>
                                                    </div>
                                                    <div class="form-group">
                                                        <label>Notes</label>
                                                        <textarea name="notes" class="form-control" rows="3" placeholder="Optional notes"></textarea>
                                                    </div>
                                                </div>
                                                <div class="modal-footer">
                                                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancel</button>
                                                    <button type="submit" class="btn btn-success">Mark as Paid</button>
                                                </div>
                                            </form>
                                        </div>
                                    </div>
                                </div>
                                @endif
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Status Update Modal -->
<div class="modal fade" id="statusModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <form method="POST" action="{{ route('admin.installments.update-status', $installmentPlan->id) }}">
                @csrf
                <div class="modal-header">
                    <h5 class="modal-title">Update Plan Status</h5>
                    <button type="button" class="close" data-dismiss="modal">
                        <span>&times;</span>
                    </button>
                </div>
                <div class="modal-body">
                    <div class="form-group">
                        <label>Status</label>
                        <select name="status" class="form-control" required>
                            <option value="active" {{ $installmentPlan->status === 'active' ? 'selected' : '' }}>Active</option>
                            <option value="completed" {{ $installmentPlan->status === 'completed' ? 'selected' : '' }}>Completed</option>
                            <option value="overdue" {{ $installmentPlan->status === 'overdue' ? 'selected' : '' }}>Overdue</option>
                            <option value="cancelled" {{ $installmentPlan->status === 'cancelled' ? 'selected' : '' }}>Cancelled</option>
                        </select>
                    </div>
                    <div class="form-group">
                        <label>Notes</label>
                        <textarea name="notes" class="form-control" rows="3">{{ $installmentPlan->notes }}</textarea>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-primary">Update Status</button>
                </div>
            </form>
        </div>
    </div>
</div>

<style>
.badge-lg {
    font-size: 0.9em;
    padding: 0.5em 0.75em;
}

.badge-success { background-color: #28a745; }
.badge-warning { background-color: #ffc107; color: #212529; }
.badge-danger { background-color: #dc3545; }
.badge-info { background-color: #17a2b8; }
.badge-secondary { background-color: #6c757d; }
.badge-primary { background-color: #007bff; }
</style>
@endsection
