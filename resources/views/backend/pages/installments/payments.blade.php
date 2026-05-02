@extends('backend.master')

@section('title')
All Installment Payments
@endsection

@section('content')
<div class="container-fluid">
    <!-- Page Header -->
    <div class="row mb-4">
        <div class="col-12">
            <div class="d-flex justify-content-between align-items-center">
                <h2 class="mb-0">All Installment Payments</h2>
                <div>
                    <a href="{{ route('admin.installments.index') }}" class="btn btn-secondary">
                        <i class="fas fa-arrow-left"></i> Back to Plans
                    </a>
                    <a href="{{ route('admin.installments.overdue') }}" class="btn btn-danger">
                        <i class="fas fa-exclamation-triangle"></i> Overdue Payments
                    </a>
                    <a href="{{ route('admin.installments.upcoming') }}" class="btn btn-warning">
                        <i class="fas fa-calendar-check"></i> Upcoming Payments
                    </a>
                </div>
            </div>
        </div>
    </div>

    <!-- Filter Card -->
    <div class="card mb-4">
        <div class="card-body">
            <form method="GET" class="row">
                <div class="col-md-3">
                    <select name="status" class="form-control">
                        <option value="">All Statuses</option>
                        <option value="pending" {{ request('status') == 'pending' ? 'selected' : '' }}>Pending</option>
                        <option value="paid" {{ request('status') == 'paid' ? 'selected' : '' }}>Paid</option>
                        <option value="overdue" {{ request('status') == 'overdue' ? 'selected' : '' }}>Overdue</option>
                        <option value="partial" {{ request('status') == 'partial' ? 'selected' : '' }}>Partial</option>
                    </select>
                </div>
                <div class="col-md-3">
                    <input type="date" name="due_date_from" class="form-control" 
                           placeholder="Due Date From" value="{{ request('due_date_from') }}">
                </div>
                <div class="col-md-3">
                    <input type="date" name="due_date_to" class="form-control" 
                           placeholder="Due Date To" value="{{ request('due_date_to') }}">
                </div>
                <div class="col-md-3">
                    <button type="submit" class="btn btn-primary">Filter</button>
                    <a href="{{ route('admin.installments.payments') }}" class="btn btn-secondary">Reset</a>
                </div>
            </form>
        </div>
    </div>

    <!-- Payments Table -->
    <div class="card">
        <div class="card-header">
            <h5 class="card-title mb-0">Installment Payments ({{ $payments->total() }} total)</h5>
        </div>
        <div class="card-body">
            @if($payments->count() > 0)
                <div class="table-responsive">
                    <table class="table table-striped table-hover">
                        <thead class="thead-dark">
                            <tr>
                                <th>Payment #</th>
                                <th>Student</th>
                                <th>Course</th>
                                <th>Due Date</th>
                                <th>Amount</th>
                                <th>Status</th>
                                <th>Paid Date</th>
                                <th>Transaction ID</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($payments as $payment)
                            <tr class="{{ $payment->status === 'overdue' ? 'table-danger' : ($payment->status === 'paid' ? 'table-success' : '') }}">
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
                                    <strong>{{ $payment->installmentPlan->course->title }}</strong>
                                </td>
                                <td>
                                    <div>
                                        {{ $payment->due_date->format('M d, Y') }}
                                        @if($payment->status === 'pending' && $payment->due_date->isToday())
                                            <br><span class="badge badge-warning badge-sm">Due Today</span>
                                        @elseif($payment->status === 'pending' && $payment->due_date->isPast())
                                            <br><span class="badge badge-danger badge-sm">{{ $payment->days_overdue }} days overdue</span>
                                        @elseif($payment->status === 'pending')
                                            <br><span class="badge badge-info badge-sm">{{ $payment->days_until_due }} days left</span>
                                        @endif
                                    </div>
                                </td>
                                <td>
                                    <strong>৳{{ number_format($payment->amount, 2) }}</strong>
                                    @if($payment->paid_amount > 0 && $payment->paid_amount < $payment->amount)
                                        <br><small class="text-success">Paid: ৳{{ number_format($payment->paid_amount, 2) }}</small>
                                    @endif
                                </td>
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
                                            <i class="fas fa-check"></i>
                                        </button>
                                    @endif
                                    <a href="{{ route('admin.installments.show', $payment->installmentPlan->id) }}" 
                                       class="btn btn-sm btn-info">
                                        <i class="fas fa-eye"></i>
                                    </a>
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
                            @endif
                            @endforeach
                        </tbody>
                    </table>
                </div>

                <!-- Pagination -->
                <div class="d-flex justify-content-center mt-4">
                    {{ $payments->appends(request()->query())->links() }}
                </div>
            @else
                <div class="text-center py-5">
                    <i class="fas fa-calendar-alt fa-3x text-muted mb-3"></i>
                    <h5 class="text-muted">No Payments Found</h5>
                    <p class="text-muted">No installment payments match your current filters.</p>
                </div>
            @endif
        </div>
    </div>
</div>

<style>
.badge-success { background-color: #28a745; }
.badge-warning { background-color: #ffc107; color: #212529; }
.badge-danger { background-color: #dc3545; }
.badge-info { background-color: #17a2b8; }
.badge-secondary { background-color: #6c757d; }
.table th {
    border-top: none;
    font-weight: 600;
}
</style>
@endsection
