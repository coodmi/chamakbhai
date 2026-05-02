@extends('backend.master')

@section('title')
Upcoming Installment Payments
@endsection

@section('content')
<div class="container-fluid">
    <!-- Page Header -->
    <div class="row mb-4">
        <div class="col-12">
            <div class="d-flex justify-content-between align-items-center">
                <h2 class="mb-0">Upcoming Installment Payments</h2>
                <div>
                    <a href="{{ route('admin.installments.index') }}" class="btn btn-secondary">
                        <i class="fas fa-arrow-left"></i> Back to Plans
                    </a>
                    <a href="{{ route('admin.installments.payments') }}" class="btn btn-primary">
                        <i class="fas fa-list"></i> All Payments
                    </a>
                    <a href="{{ route('admin.installments.overdue') }}" class="btn btn-danger">
                        <i class="fas fa-exclamation-triangle"></i> Overdue Payments
                    </a>
                </div>
            </div>
        </div>
    </div>

    <!-- Stats Cards -->
    <div class="row mb-4">
        <div class="col-md-4">
            <div class="card bg-warning text-white">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <h3 class="mb-0">{{ $upcomingPayments->total() }}</h3>
                            <p class="mb-0">Upcoming Payments</p>
                        </div>
                        <div class="icon">
                            <i class="fas fa-calendar-check fa-2x opacity-75"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card bg-info text-white">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <h3 class="mb-0">৳{{ number_format($upcomingPayments->sum('amount'), 0) }}</h3>
                            <p class="mb-0">Total Amount</p>
                        </div>
                        <div class="icon">
                            <i class="fas fa-money-bill-wave fa-2x opacity-75"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card bg-success text-white">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <h3 class="mb-0">{{ $upcomingPayments->where('due_date', '<=', \Carbon\Carbon::today()->addDays(7))->count() }}</h3>
                            <p class="mb-0">Due This Week</p>
                        </div>
                        <div class="icon">
                            <i class="fas fa-clock fa-2x opacity-75"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Upcoming Payments Table -->
    <div class="card">
        <div class="card-header">
            <h5 class="card-title mb-0">
                <i class="fas fa-calendar-check"></i> 
                Upcoming Payments - Next 30 Days ({{ $upcomingPayments->total() }} total)
            </h5>
        </div>
        <div class="card-body">
            @if($upcomingPayments->count() > 0)
                <div class="table-responsive">
                    <table class="table table-striped table-hover">
                        <thead class="thead-dark">
                            <tr>
                                <th>Payment #</th>
                                <th>Student</th>
                                <th>Course</th>
                                <th>Due Date</th>
                                <th>Amount</th>
                                <th>Days Left</th>
                                <th>Priority</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($upcomingPayments as $payment)
                            <tr class="{{ $payment->due_date->isToday() ? 'table-warning' : ($payment->due_date->diffInDays() <= 3 ? 'table-info' : '') }}">
                                <td>
                                    <strong>#{{ $payment->installment_number }}</strong><br>
                                    <small class="text-muted">Plan #{{ $payment->installmentPlan->id }}</small>
                                </td>
                                <td>
                                    <div>
                                        <strong>{{ $payment->installmentPlan->student->name }}</strong><br>
                                        <small class="text-muted">{{ $payment->installmentPlan->student->email }}</small>
                                    </div>
                                </td>
                                <td>
                                    <strong>{{ $payment->installmentPlan->course->title }}</strong><br>
                                    <small class="text-muted">Total Plan: ৳{{ number_format($payment->installmentPlan->total_amount, 0) }}</small>
                                </td>
                                <td>
                                    <div>
                                        <strong>{{ $payment->due_date->format('M d, Y') }}</strong><br>
                                        <small class="text-muted">{{ $payment->due_date->format('l') }}</small>
                                        @if($payment->due_date->isToday())
                                            <br><span class="badge badge-warning badge-sm">Due Today</span>
                                        @elseif($payment->due_date->isTomorrow())
                                            <br><span class="badge badge-info badge-sm">Due Tomorrow</span>
                                        @endif
                                    </div>
                                </td>
                                <td>
                                    <strong>৳{{ number_format($payment->amount, 2) }}</strong>
                                </td>
                                <td>
                                    @php
                                        $daysLeft = $payment->due_date->diffInDays();
                                    @endphp
                                    @if($payment->due_date->isToday())
                                        <span class="badge badge-warning">Today</span>
                                    @elseif($payment->due_date->isTomorrow())
                                        <span class="badge badge-info">Tomorrow</span>
                                    @else
                                        <span class="badge badge-{{ $daysLeft <= 3 ? 'warning' : ($daysLeft <= 7 ? 'info' : 'secondary') }}">
                                            {{ $daysLeft }} days
                                        </span>
                                    @endif
                                </td>
                                <td>
                                    @if($payment->due_date->isToday())
                                        <span class="badge badge-danger">High</span>
                                    @elseif($payment->due_date->diffInDays() <= 3)
                                        <span class="badge badge-warning">Medium</span>
                                    @else
                                        <span class="badge badge-success">Low</span>
                                    @endif
                                </td>
                                <td>
                                    <div class="btn-group" role="group">
                                        <button type="button" class="btn btn-sm btn-success" 
                                                data-toggle="modal" data-target="#markPaidModal{{ $payment->id }}"
                                                title="Mark as Paid">
                                            <i class="fas fa-check"></i>
                                        </button>
                                        <a href="{{ route('admin.installments.show', $payment->installmentPlan->id) }}" 
                                           class="btn btn-sm btn-info"
                                           title="View Plan Details">
                                            <i class="fas fa-eye"></i>
                                        </a>
                                        <button type="button" class="btn btn-sm btn-warning"
                                                onclick="sendReminder({{ $payment->id }})"
                                                title="Send Reminder">
                                            <i class="fas fa-bell"></i>
                                        </button>
                                    </div>
                                </td>
                            </tr>

                            <!-- Mark as Paid Modal -->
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
                                                <p><strong>Student:</strong> {{ $payment->installmentPlan->student->name }}</p>
                                                <p><strong>Course:</strong> {{ $payment->installmentPlan->course->title }}</p>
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
                            @endforeach
                        </tbody>
                    </table>
                </div>

                <!-- Pagination -->
                <div class="d-flex justify-content-center mt-4">
                    {{ $upcomingPayments->links() }}
                </div>
            @else
                <div class="text-center py-5">
                    <i class="fas fa-calendar-check fa-3x text-muted mb-3"></i>
                    <h5 class="text-muted">No Upcoming Payments</h5>
                    <p class="text-muted">There are no payments due in the next 30 days.</p>
                    <a href="{{ route('admin.installments.index') }}" class="btn btn-primary">
                        <i class="fas fa-arrow-left"></i> Back to Installment Plans
                    </a>
                </div>
            @endif
        </div>
    </div>
</div>

<script>
function sendReminder(paymentId) {
    // Implement reminder functionality
    alert('Reminder functionality would be implemented here for payment #' + paymentId);
}
</script>
@endsection