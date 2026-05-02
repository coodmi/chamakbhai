@extends('backend.master')

@section('title')
Installment Orders
@endsection

@section('content')
<div class="container-fluid">
    <!-- Page Header -->
    <div class="row mb-4">
        <div class="col-12">
            <div class="d-flex justify-content-between align-items-center">
                <h2 class="mb-0">Installment Payment Orders</h2>
                <div>
                    <a href="{{ route('admin.orders.index') }}" class="btn btn-secondary">
                        <i class="fas fa-arrow-left"></i> All Orders
                    </a>
                    <a href="{{ route('admin.orders.full-payments') }}" class="btn btn-success">
                        <i class="fas fa-money-bill-wave"></i> Full Payment Orders
                    </a>
                    <a href="{{ route('admin.installments.index') }}" class="btn btn-primary">
                        <i class="fas fa-calendar-alt"></i> Manage Installments
                    </a>
                    <a href="{{ route('admin.orders.export', ['type' => 'installment']) }}" class="btn btn-info">
                        <i class="fas fa-download"></i> Export CSV
                    </a>
                </div>
            </div>
        </div>
    </div>

    <!-- Orders Table -->
    <div class="card">
        <div class="card-header">
            <h5 class="card-title mb-0">Installment Orders ({{ $installmentOrders->total() }} total)</h5>
        </div>
        <div class="card-body">
            @if($installmentOrders->count() > 0)
                <div class="table-responsive">
                    <table class="table table-striped table-hover">
                        <thead class="thead-dark">
                            <tr>
                                <th>ID</th>
                                <th>Course</th>
                                <th>Customer</th>
                                <th>Status</th>
                                <th>Amount</th>
                                <th>Installment Plan</th>
                                <th>Progress</th>
                                <th>Created At</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($installmentOrders as $order)
                            <tr>
                                <td>
                                    <strong>#{{ $order->id }}</strong>
                                </td>
                                <td>
                                    <div>
                                        <strong>{{ $order->course->title ?? 'N/A' }}</strong>
                                    </div>
                                </td>
                                <td>
                                    <div>
                                        <strong>{{ $order->name }}</strong><br>
                                        <small class="text-muted">{{ $order->email }}</small><br>
                                        <small class="text-muted">{{ $order->phone }}</small>
                                    </div>
                                </td>
                                <td>
                                    @if($order->status === 'Processing')
                                        <span class="badge badge-success">{{ $order->status }}</span>
                                    @elseif($order->status === 'Pending')
                                        <span class="badge badge-warning">{{ $order->status }}</span>
                                    @else
                                        <span class="badge badge-secondary">{{ $order->status }}</span>
                                    @endif
                                </td>
                                <td>
                                    <div>
                                        <strong>৳{{ number_format($order->amount, 2) }}</strong>
                                        @if($order->ssl_amount > 0)
                                            <br><small class="text-muted">SSL: ৳{{ number_format($order->ssl_amount, 2) }}</small>
                                        @endif
                                    </div>
                                </td>
                                <td>
                                    @if($order->installmentPlan)
                                        <div>
                                            <span class="badge badge-{{ $order->installmentPlan->status === 'active' ? 'success' : ($order->installmentPlan->status === 'overdue' ? 'danger' : 'secondary') }}">
                                                {{ ucfirst($order->installmentPlan->status) }}
                                            </span>
                                            <br>
                                            <small class="text-muted">
                                                {{ $order->installmentPlan->total_installments }} installments<br>
                                                {{ ucfirst($order->installmentPlan->frequency) }} payments
                                            </small>
                                        </div>
                                    @else
                                        <span class="badge badge-warning">Plan Pending</span>
                                    @endif
                                </td>
                                <td>
                                    @if($order->installmentPlan)
                                        <div>
                                            <div class="progress mb-1" style="height: 8px;">
                                                <div class="progress-bar bg-{{ $order->installmentPlan->status === 'completed' ? 'success' : 'primary' }}" 
                                                     style="width: {{ $order->installmentPlan->progress_percentage }}%"></div>
                                            </div>
                                            <small>
                                                {{ $order->installmentPlan->paid_installments }}/{{ $order->installmentPlan->total_installments }} 
                                                ({{ number_format($order->installmentPlan->progress_percentage, 1) }}%)
                                            </small>
                                            <br>
                                            <small class="text-success">Paid: ৳{{ number_format($order->installmentPlan->paid_amount, 0) }}</small><br>
                                            <small class="text-warning">Remaining: ৳{{ number_format($order->installmentPlan->remaining_amount, 0) }}</small>
                                        </div>
                                    @else
                                        <span class="text-muted">-</span>
                                    @endif
                                </td>
                                <td>
                                    <div>
                                        {{ $order->created_at->format('M d, Y') }}<br>
                                        <small class="text-muted">{{ $order->created_at->format('h:i A') }}</small>
                                    </div>
                                </td>
                                <td>
                                    <div class="btn-group-vertical" role="group">
                                        <a href="{{ route('admin.orders.show', $order->id) }}" 
                                           class="btn btn-sm btn-info mb-1" title="View Order">
                                            <i class="fas fa-eye"></i>
                                        </a>
                                        @if($order->installmentPlan)
                                            <a href="{{ route('admin.installments.show', $order->installmentPlan->id) }}" 
                                               class="btn btn-sm btn-warning" title="View Installment Plan">
                                                <i class="fas fa-calendar-alt"></i>
                                            </a>
                                        @else
                                            <button class="btn btn-sm btn-secondary" disabled title="No Plan Created">
                                                <i class="fas fa-calendar-times"></i>
                                            </button>
                                        @endif
                                    </div>
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                <!-- Pagination -->
                <div class="d-flex justify-content-center mt-4">
                    {{ $installmentOrders->links() }}
                </div>
            @else
                <div class="text-center py-5">
                    <i class="fas fa-calendar-alt fa-3x text-muted mb-3"></i>
                    <h5 class="text-muted">No Installment Orders Found</h5>
                    <p class="text-muted">No orders with installment payment plans have been placed yet.</p>
                    <a href="{{ route('admin.orders.index') }}" class="btn btn-primary">
                        <i class="fas fa-arrow-left"></i> Back to All Orders
                    </a>
                </div>
            @endif
        </div>
    </div>
</div>

<style>
.badge-success { background-color: #28a745; }
.badge-warning { background-color: #ffc107; color: #212529; }
.badge-danger { background-color: #dc3545; }
.badge-secondary { background-color: #6c757d; }
.progress {
    background-color: #e9ecef;
}
.table th {
    border-top: none;
    font-weight: 600;
}
.btn-group-vertical .btn {
    margin-bottom: 2px;
}
</style>
@endsection
