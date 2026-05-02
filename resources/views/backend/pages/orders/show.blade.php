@extends('backend.master')

@section('title')
Order Details
@endsection

@section('content')
<div class="container-fluid">
    <!-- Page Header -->
    <div class="row mb-4">
        <div class="col-12">
            <div class="d-flex justify-content-between align-items-center">
                <h2 class="mb-0">Order #{{ $order->id }} Details</h2>
                <div>
                    <a href="{{ route('admin.orders.index') }}" class="btn btn-secondary">
                        <i class="fas fa-arrow-left"></i> Back to Orders
                    </a>
                    @if($order->installmentPlan)
                        <a href="{{ route('admin.installments.show', $order->installmentPlan->id) }}" class="btn btn-warning">
                            <i class="fas fa-calendar-alt"></i> View Installment Plan
                        </a>
                    @endif
                </div>
            </div>
        </div>
    </div>

    <div class="row">
        <!-- Order Information -->
        <div class="col-lg-8">
            <div class="card">
                <div class="card-header">
                    <h5 class="card-title mb-0">Order Information</h5>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-6">
                            <table class="table table-borderless">
                                <tr>
                                    <td><strong>Order ID:</strong></td>
                                    <td>#{{ $order->id }}</td>
                                </tr>
                                <tr>
                                    <td><strong>Transaction ID:</strong></td>
                                    <td><code>{{ $order->transaction_id }}</code></td>
                                </tr>
                                <tr>
                                    <td><strong>Customer Name:</strong></td>
                                    <td>{{ $order->name }}</td>
                                </tr>
                                <tr>
                                    <td><strong>Email:</strong></td>
                                    <td>{{ $order->email }}</td>
                                </tr>
                                <tr>
                                    <td><strong>Phone:</strong></td>
                                    <td>{{ $order->phone }}</td>
                                </tr>
                                <tr>
                                    <td><strong>Address:</strong></td>
                                    <td>{{ $order->address ?? 'N/A' }}</td>
                                </tr>
                            </table>
                        </div>
                        <div class="col-md-6">
                            <table class="table table-borderless">
                                <tr>
                                    <td><strong>Course:</strong></td>
                                    <td>{{ $order->course->title ?? 'N/A' }}</td>
                                </tr>
                                <tr>
                                    <td><strong>Payment Type:</strong></td>
                                    <td>
                                        @if($order->payment_type === 'installment')
                                            <span class="badge badge-warning">
                                                <i class="fas fa-calendar-alt"></i> Installment Payment
                                            </span>
                                        @else
                                            <span class="badge badge-success">
                                                <i class="fas fa-money-bill-wave"></i> Full Payment
                                            </span>
                                        @endif
                                    </td>
                                </tr>
                                <tr>
                                    <td><strong>Status:</strong></td>
                                    <td>
                                        @if($order->status === 'Processing')
                                            <span class="badge badge-success">{{ $order->status }}</span>
                                        @elseif($order->status === 'Pending')
                                            <span class="badge badge-warning">{{ $order->status }}</span>
                                        @else
                                            <span class="badge badge-secondary">{{ $order->status }}</span>
                                        @endif
                                    </td>
                                </tr>
                                <tr>
                                    <td><strong>Currency:</strong></td>
                                    <td>{{ $order->currency }}</td>
                                </tr>
                                <tr>
                                    <td><strong>Order Date:</strong></td>
                                    <td>{{ $order->created_at->format('M d, Y h:i A') }}</td>
                                </tr>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Payment Summary -->
        <div class="col-lg-4">
            <div class="card">
                <div class="card-header">
                    <h5 class="card-title mb-0">Payment Summary</h5>
                </div>
                <div class="card-body">
                    <table class="table table-borderless">
                        <tr>
                            <td><strong>Course Amount:</strong></td>
                            <td class="text-right">৳{{ number_format($order->amount, 2) }}</td>
                        </tr>
                        @if($order->ssl_amount > 0)
                        <tr>
                            <td><strong>Processing Fee:</strong></td>
                            <td class="text-right">৳{{ number_format($order->ssl_amount, 2) }}</td>
                        </tr>
                        @endif
                        <tr class="border-top">
                            <td><strong>Total Amount:</strong></td>
                            <td class="text-right"><strong>৳{{ number_format($order->amount + $order->ssl_amount, 2) }}</strong></td>
                        </tr>
                    </table>
                </div>
            </div>

            @if($order->installmentPlan)
            <div class="card mt-3">
                <div class="card-header">
                    <h5 class="card-title mb-0">Installment Plan Summary</h5>
                </div>
                <div class="card-body">
                    <div class="mb-3">
                        <div class="d-flex justify-content-between text-sm mb-1">
                            <span>Payment Progress</span>
                            <span>{{ number_format($order->installmentPlan->progress_percentage, 1) }}%</span>
                        </div>
                        <div class="progress" style="height: 10px;">
                            <div class="progress-bar bg-{{ $order->installmentPlan->status === 'completed' ? 'success' : 'primary' }}" 
                                 style="width: {{ $order->installmentPlan->progress_percentage }}%"></div>
                        </div>
                    </div>
                    
                    <table class="table table-borderless table-sm">
                        <tr>
                            <td><strong>Status:</strong></td>
                            <td>
                                <span class="badge badge-{{ $order->installmentPlan->status === 'active' ? 'success' : ($order->installmentPlan->status === 'overdue' ? 'danger' : 'secondary') }}">
                                    {{ ucfirst($order->installmentPlan->status) }}
                                </span>
                            </td>
                        </tr>
                        <tr>
                            <td><strong>Total Installments:</strong></td>
                            <td>{{ $order->installmentPlan->total_installments }}</td>
                        </tr>
                        <tr>
                            <td><strong>Paid Installments:</strong></td>
                            <td>{{ $order->installmentPlan->paid_installments }}</td>
                        </tr>
                        <tr>
                            <td><strong>Frequency:</strong></td>
                            <td>{{ ucfirst($order->installmentPlan->frequency) }}</td>
                        </tr>
                        <tr>
                            <td><strong>Paid Amount:</strong></td>
                            <td class="text-success">৳{{ number_format($order->installmentPlan->paid_amount, 2) }}</td>
                        </tr>
                        <tr>
                            <td><strong>Remaining:</strong></td>
                            <td class="text-warning">৳{{ number_format($order->installmentPlan->remaining_amount, 2) }}</td>
                        </tr>
                    </table>

                    @if($order->installmentPlan->next_payment)
                    <div class="alert alert-info mt-3">
                        <strong>Next Payment:</strong><br>
                        ৳{{ number_format($order->installmentPlan->next_payment->amount, 2) }}<br>
                        <small>Due: {{ $order->installmentPlan->next_payment->due_date->format('M d, Y') }}</small>
                    </div>
                    @endif

                    <div class="mt-3">
                        <a href="{{ route('admin.installments.show', $order->installmentPlan->id) }}" class="btn btn-primary btn-block">
                            <i class="fas fa-calendar-alt"></i> View Full Plan
                        </a>
                    </div>
                </div>
            </div>
            @endif
        </div>
    </div>

    @if($order->installmentPlan && $order->installmentPlan->installmentPayments->count() > 0)
    <!-- Payment Schedule -->
    <div class="row mt-4">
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
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($order->installmentPlan->installmentPayments->take(5) as $payment)
                                <tr class="{{ $payment->status === 'overdue' ? 'table-danger' : ($payment->status === 'paid' ? 'table-success' : '') }}">
                                    <td>{{ $payment->installment_number }}</td>
                                    <td>{{ $payment->due_date->format('M d, Y') }}</td>
                                    <td>৳{{ number_format($payment->amount, 2) }}</td>
                                    <td>
                                        <span class="badge badge-{{ $payment->status_badge['class'] }}">
                                            {{ $payment->status_badge['text'] }}
                                        </span>
                                    </td>
                                    <td>{{ $payment->paid_date ? $payment->paid_date->format('M d, Y') : '-' }}</td>
                                    <td>{{ $payment->transaction_id ?? '-' }}</td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                    @if($order->installmentPlan->installmentPayments->count() > 5)
                    <div class="text-center mt-3">
                        <a href="{{ route('admin.installments.show', $order->installmentPlan->id) }}" class="btn btn-outline-primary">
                            View All {{ $order->installmentPlan->installmentPayments->count() }} Payments
                        </a>
                    </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
    @endif
</div>

<style>
.badge-success { background-color: #28a745; }
.badge-warning { background-color: #ffc107; color: #212529; }
.badge-danger { background-color: #dc3545; }
.badge-secondary { background-color: #6c757d; }
.badge-info { background-color: #17a2b8; }
.progress {
    background-color: #e9ecef;
}
</style>
@endsection
