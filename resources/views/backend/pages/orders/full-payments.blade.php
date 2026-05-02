@extends('backend.master')

@section('title')
Full Payment Orders
@endsection

@section('content')
<div class="container-fluid">
    <!-- Page Header -->
    <div class="row mb-4">
        <div class="col-12">
            <div class="d-flex justify-content-between align-items-center">
                <h2 class="mb-0">Full Payment Orders</h2>
                <div>
                    <a href="{{ route('admin.orders.index') }}" class="btn btn-secondary">
                        <i class="fas fa-arrow-left"></i> All Orders
                    </a>
                    <a href="{{ route('admin.orders.installments') }}" class="btn btn-warning">
                        <i class="fas fa-calendar-alt"></i> Installment Orders
                    </a>
                    <a href="{{ route('admin.orders.export', ['type' => 'paid']) }}" class="btn btn-success">
                        <i class="fas fa-download"></i> Export CSV
                    </a>
                </div>
            </div>
        </div>
    </div>

    <!-- Orders Table -->
    <div class="card">
        <div class="card-header">
            <h5 class="card-title mb-0">Full Payment Orders ({{ $fullPaymentOrders->total() }} total)</h5>
        </div>
        <div class="card-body">
            @if($fullPaymentOrders->count() > 0)
                <div class="table-responsive">
                    <table class="table table-striped table-hover">
                        <thead class="thead-dark">
                            <tr>
                                <th>ID</th>
                                <th>Course</th>
                                <th>Customer</th>
                                <th>Status</th>
                                <th>Amount</th>
                                <th>Transaction ID</th>
                                <th>Created At</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($fullPaymentOrders as $order)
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
                                        <br><small class="text-success">Total: ৳{{ number_format($order->amount + $order->ssl_amount, 2) }}</small>
                                    </div>
                                </td>
                                <td>
                                    <code>{{ $order->transaction_id }}</code>
                                </td>
                                <td>
                                    <div>
                                        {{ $order->created_at->format('M d, Y') }}<br>
                                        <small class="text-muted">{{ $order->created_at->format('h:i A') }}</small>
                                    </div>
                                </td>
                                <td>
                                    <a href="{{ route('admin.orders.show', $order->id) }}" class="btn btn-sm btn-info" title="View Details">
                                        <i class="fas fa-eye"></i>
                                    </a>
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                <!-- Pagination -->
                <div class="d-flex justify-content-center mt-4">
                    {{ $fullPaymentOrders->links() }}
                </div>
            @else
                <div class="text-center py-5">
                    <i class="fas fa-money-bill-wave fa-3x text-muted mb-3"></i>
                    <h5 class="text-muted">No Full Payment Orders Found</h5>
                    <p class="text-muted">No orders with full payment have been placed yet.</p>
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
.badge-secondary { background-color: #6c757d; }
.table th {
    border-top: none;
    font-weight: 600;
}
</style>
@endsection
