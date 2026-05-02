@extends('backend.master')

@section('title')
Overdue Installment Payments
@endsection

@section('content')
<div class="container-fluid">
    <!-- Page Header -->
    <div class="row mb-4">
        <div class="col-12">
            <div class="d-flex justify-content-between align-items-center">
                <h2 class="mb-0">Overdue Installment Payments</h2>
                <div>
                    <a href="{{ route('admin.installments.index') }}" class="btn btn-secondary">
                        <i class="fas fa-arrow-left"></i> Back to Plans
                    </a>
                    <a href="{{ route('admin.installments.payments') }}" class="btn btn-primary">
                        <i class="fas fa-list"></i> All Payments
                    </a>
                    <a href="{{ route('admin.installments.upcoming') }}" class="btn btn-warning">
                        <i class="fas fa-calendar-check"></i> Upcoming Payments
                    </a>
                </div>
            </div>
        </div>
    </div>

    <!-- Alert Banner -->
    @if($overduePayments->count() > 0)
    <div class="alert alert-danger mb-4" role="alert">
        <div class="d-flex align-items-center">
            <i class="fas fa-exclamation-triangle fa-2x mr-3"></i>
            <div>
                <h5 class="alert-heading mb-1">Attention Required!</h5>
                <p class="mb-0">
                    There are <strong>{{ $overduePayments->total() }}</strong> overdue payments 
                    totaling <strong>৳{{ number_format($overduePayments->sum('amount'), 2) }}</strong> 
                    that need immediate attention.
                </p>
            </div>
        </div>
    </div>
    @endif

    <!-- Stats Cards -->
    <div class="row mb-4">
        <div class="col-md-3">
            <div class="card bg-danger text-white">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <h3 class="mb-0">{{ $overduePayments->total() }}</h3>
                            <p class="mb-0">Overdue Payments</p>
                        </div>
                        <div class="icon">
                            <i class="fas fa-exclamation-triangle fa-2x opacity-75"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card bg-dark text-white">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <h3 class="mb-0">৳{{ number_format($overduePayments->sum('amount'), 0) }}</h3>
                            <p class="mb-0">Total Overdue</p>
                        </div>
                        <div class="icon">
                            <i class="fas fa-money-bill-wave fa-2x opacity-75"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card bg-warning text-white">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <h3 class="mb-0">{{ $overduePayments->where('due_date', '>=', \Carbon\Carbon::today()->subDays(30))->count() }}</h3>
                            <p class="mb-0">1-30 Days Overdue</p>
                        </div>
                        <div class="icon">
                            <i class="fas fa-clock fa-2x opacity-75"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card bg-secondary text-white">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <h3 class="mb-0">{{ $overduePayments->where('due_date', '<', \Carbon\Carbon::today()->subDays(30))->count() }}</h3>
                            <p class="mb-0">30+ Days Overdue</p>
                        </div>
                        <div class="icon">
                            <i class="fas fa-ban fa-2x opacity-75"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Overdue Payments Table -->
    <div class="card">
        <div class="card-header bg-danger text-white">
            <h5 class="card-title mb-0">
                <i class="fas fa-exclamation-triangle"></i> 
                Overdue Payments ({{ $overduePayments->total() }} total)
            </h5>
        </div>
        <div class="card-body">
            @if($overduePayments->count() > 0)
                <div class="table-responsive">
                    <table class="table table-striped table-hover">
                        <thead class="thead-dark">
                            <tr>
                                <th>Payment #</th>
                                <th>Student</th>
                                <th>Course</th>
                                <th>Due Date</th>
                                <th>Amount</th>
                                <th>Days Overdue</th>
                                <th>Severity</th>
                                <th>Last Contact</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($overduePayments as $payment)
                            @php
                                $daysOverdue = $payment->due_date->diffInDays(\Carbon\Carbon::today());
                                $severityClass = $daysOverdue <= 7 ? 'warning' : ($daysOverdue <= 30 ? 'danger' : 'dark');
                                $severityText = $daysOverdue <= 7 ? 'Low' : ($daysOverdue <= 30 ? 'High' : 'Critical');
                            @endphp
                            <tr class="table-danger">
                                <td>
                                    <strong>#{{ $payment->installment_number }}</strong><br>
                                    <small class="text-muted">Plan #{{ $payment->installmentPlan->id }}</small>
                                </td>
                                <td>
                                    <div>
                                        <strong>{{ $payment->installmentPlan->student->name }}</strong><br>
                                        <small class="text-muted">{{ $payment->installmentPlan->student->email }}</small><br>
                                        <small class="text-muted">{{ $payment->installmentPlan->student->phone ?? 'No phone' }}</small>
                                    </div>
                                </td>
                                <td>
                                    <strong>{{ $payment->installmentPlan->course->title }}</strong><br>
                                    <small class="text-muted">
                                        Progress: {{ $payment->installmentPlan->paid_installments }}/{{ $payment->installmentPlan->total_installments }}
                                    </small>
                                </td>
                                <td>
                                    <div>
                                        <strong class="text-danger">{{ $payment->due_date->format('M d, Y') }}</strong><br>
                                        <small class="text-muted">{{ $payment->due_date->format('l') }}</small>
                                    </div>
                                </td>
                                <td>
                                    <strong>৳{{ number_format($payment->amount, 2) }}</strong>
                                    @if($payment->paid_amount > 0)
                                        <br><small class="text-success">Partial: ৳{{ number_format($payment->paid_amount, 2) }}</small>
                                    @endif
                                </td>
                                <td>
                                    <span class="badge badge-{{ $severityClass }} badge-lg">
                                        {{ $daysOverdue }} days
                                    </span>
                                </td>
                                <td>
                                    <span class="badge badge-{{ $severityClass }}">
                                        {{ $severityText }}
                                    </span>
                                    @if($daysOverdue > 60)
                                        <br><small class="text-danger"><i class="fas fa-skull"></i> Action Required</small>
                                    @endif
                                </td>
                                <td>
                                    <small class="text-muted">
                                        @if($payment->last_reminder_sent)
                                            {{ $payment->last_reminder_sent->diffForHumans() }}
                                        @else
                                            Never contacted
                                        @endif
                                    </small>
                                </td>
                                <td>
                                    <div class="btn-group-vertical" role="group">
                                        <button type="button" class="btn btn-sm btn-success mb-1" 
                                                data-toggle="modal" data-target="#markPaidModal{{ $payment->id }}"
                                                title="Mark as Paid">
                                            <i class="fas fa-check"></i> Pay
                                        </button>
                                        <a href="{{ route('admin.installments.show', $payment->installmentPlan->id) }}" 
                                           class="btn btn-sm btn-info mb-1"
                                           title="View Plan">
                                            <i class="fas fa-eye"></i> View
                                        </a>
                                        <button type="button" class="btn btn-sm btn-warning mb-1"
                                                onclick="sendReminder({{ $payment->id }})"
                                                title="Send Reminder">
                                            <i class="fas fa-bell"></i> Remind
                                        </button>
                                        @if($daysOverdue > 30)
                                        <button type="button" class="btn btn-sm btn-danger"
                                                onclick="escalatePayment({{ $payment->id }})"
                                                title="Escalate">
                                            <i class="fas fa-exclamation-triangle"></i> Escalate
                                        </button>
                                        @endif
                                    </div>
                                </td>
                            </tr>

                            <!-- Mark as Paid Modal -->
                            <div class="modal fade" id="markPaidModal{{ $payment->id }}" tabindex="-1">
                                <div class="modal-dialog">
                                    <div class="modal-content">
                                        <form method="POST" action="{{ route('admin.installments.payments.mark-paid', $payment->id) }}">
                                            @csrf
                                            <div class="modal-header bg-danger text-white">
                                                <h5 class="modal-title">Mark Overdue Payment as Paid</h5>
                                                <button type="button" class="close text-white" data-dismiss="modal">
                                                    <span>&times;</span>
                                                </button>
                                            </div>
                                            <div class="modal-body">
                                                <div class="alert alert-warning">
                                                    <i class="fas fa-exclamation-triangle"></i>
                                                    This payment is <strong>{{ $daysOverdue }} days overdue</strong>
                                                </div>
                                                
                                                <p><strong>Student:</strong> {{ $payment->installmentPlan->student->name }}</p>
                                                <p><strong>Course:</strong> {{ $payment->installmentPlan->course->title }}</p>
                                                <p><strong>Amount:</strong> ৳{{ number_format($payment->amount, 2) }}</p>
                                                <p><strong>Original Due Date:</strong> {{ $payment->due_date->format('M d, Y') }}</p>
                                                
                                                <div class="form-group">
                                                    <label>Transaction ID <span class="text-danger">*</span></label>
                                                    <input type="text" name="transaction_id" class="form-control" 
                                                           placeholder="Enter transaction ID" required>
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
                                                    <label>Late Fee Applied</label>
                                                    <input type="number" name="late_fee" class="form-control" 
                                                           placeholder="0.00" step="0.01" min="0">
                                                    <small class="form-text text-muted">Additional fee for late payment</small>
                                                </div>
                                                <div class="form-group">
                                                    <label>Notes</label>
                                                    <textarea name="notes" class="form-control" rows="3" 
                                                              placeholder="Required: Reason for late payment, resolution details, etc." required></textarea>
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
                    {{ $overduePayments->links() }}
                </div>

                <!-- Bulk Actions -->
                <div class="mt-4 p-3 bg-light rounded">
                    <h6>Bulk Actions</h6>
                    <div class="btn-group" role="group">
                        <button type="button" class="btn btn-warning" onclick="sendBulkReminders()">
                            <i class="fas fa-bell"></i> Send Reminders to All
                        </button>
                        <button type="button" class="btn btn-info" onclick="exportOverdueList()">
                            <i class="fas fa-download"></i> Export List
                        </button>
                        <button type="button" class="btn btn-danger" onclick="escalateAll()">
                            <i class="fas fa-exclamation-triangle"></i> Escalate All Critical
                        </button>
                    </div>
                </div>
            @else
                <div class="text-center py-5">
                    <i class="fas fa-check-circle fa-3x text-success mb-3"></i>
                    <h5 class="text-success">No Overdue Payments!</h5>
                    <p class="text-muted">Excellent! All payments are up to date.</p>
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
    if(confirm('Send payment reminder to the student?')) {
        // Implement reminder functionality
        alert('Reminder sent for payment #' + paymentId);
    }
}

function escalatePayment(paymentId) {
    if(confirm('Escalate this overdue payment to management?')) {
        // Implement escalation functionality
        alert('Payment #' + paymentId + ' has been escalated');
    }
}

function sendBulkReminders() {
    if(confirm('Send reminders to all students with overdue payments?')) {
        // Implement bulk reminder functionality
        alert('Bulk reminders sent');
    }
}

function exportOverdueList() {
    // Implement export functionality
    alert('Export functionality would be implemented here');
}

function escalateAll() {
    if(confirm('Escalate all critical overdue payments (60+ days)?')) {
        // Implement bulk escalation functionality
        alert('All critical payments escalated');
    }
}
</script>
@endsection