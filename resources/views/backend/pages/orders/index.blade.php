@extends('backend.master')

@section('title')
Orders
@endsection

@section('content')
<div class="container-fluid">
    <!-- Statistics Cards -->
    <div class="row mb-4">
        <div class="col-lg-3 col-6">
            <div class="small-box bg-info">
                <div class="inner">
                    <h3>{{ $stats['total_orders'] }}</h3>
                    <p>Total Orders</p>
                </div>
                <div class="icon">
                    <i class="fas fa-shopping-cart"></i>
                </div>
            </div>
        </div>
        <div class="col-lg-3 col-6">
            <div class="small-box bg-success">
                <div class="inner">
                    <h3>{{ $stats['full_payment_orders'] }}</h3>
                    <p>Full Payments</p>
                </div>
                <div class="icon">
                    <i class="fas fa-money-bill-wave"></i>
                </div>
            </div>
        </div>
        <div class="col-lg-3 col-6">
            <div class="small-box bg-warning">
                <div class="inner">
                    <h3>{{ $stats['installment_orders'] }}</h3>
                    <p>Installment Plans</p>
                </div>
                <div class="icon">
                    <i class="fas fa-calendar-alt"></i>
                </div>
            </div>
        </div>
        <div class="col-lg-3 col-6">
            <div class="small-box bg-danger">
                <div class="inner">
                    <h3>{{ $stats['pending_orders'] }}</h3>
                    <p>Pending Orders</p>
                </div>
                <div class="icon">
                    <i class="fas fa-clock"></i>
                </div>
            </div>
        </div>
    </div>

    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header">
                    <h3 class="card-title">Orders List</h3>
                    <div class="card-tools">
                        <a href="{{ route('admin.installments.index') }}" class="btn btn-primary btn-sm">
                            <i class="fas fa-calendar-alt"></i> Manage Installments
                        </a>
                    </div>
                </div>
                <div class="card-body">
                    <!-- Filter and Export Section -->
                    <div class="row mb-3">
                        <div class="col-md-8">
                            <form method="GET" class="form-inline">
                                <div class="form-group mr-3">
                                    <label for="payment_type" class="mr-2">Payment Type:</label>
                                    <select name="payment_type" id="payment_type" class="form-control">
                                        <option value="">All Payment Types</option>
                                        <option value="full" {{ request('payment_type') == 'full' ? 'selected' : '' }}>Full Payment</option>
                                        <option value="installment" {{ request('payment_type') == 'installment' ? 'selected' : '' }}>Installment</option>
                                    </select>
                                </div>
                                <div class="form-group mr-3">
                                    <label for="status" class="mr-2">Status:</label>
                                    <select name="status" id="status" class="form-control">
                                        <option value="">All Statuses</option>
                                        <option value="Pending" {{ request('status') == 'Pending' ? 'selected' : '' }}>Pending</option>
                                        <option value="Processing" {{ request('status') == 'Processing' ? 'selected' : '' }}>Processing</option>
                                    </select>
                                </div>
                                <div class="form-group mr-3">
                                    <button type="submit" class="btn btn-primary">
                                        <i class="fas fa-filter"></i> Filter
                                    </button>
                                    <a href="{{ route('admin.orders.index') }}" class="btn btn-secondary ml-2">
                                        <i class="fas fa-times"></i> Reset
                                    </a>
                                </div>
                            </form>
                        </div>
                        <div class="col-md-4 text-right">
                            <!-- CSV Export Dropdown -->
                            <div class="dropdown">
                                <button class="btn btn-success dropdown-toggle" type="button" id="csvExportDropdown" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                    <i class="fas fa-download"></i> Export CSV
                                </button>
                                <div class="dropdown-menu dropdown-menu-right" aria-labelledby="csvExportDropdown">
                                    <a class="dropdown-item" href="{{ route('admin.orders.export', ['type' => 'all']) }}">
                                        <i class="fas fa-list"></i> All Orders
                                    </a>
                                    <a class="dropdown-item" href="{{ route('admin.orders.export', ['type' => 'installment']) }}">
                                        <i class="fas fa-calendar-alt"></i> Installment Orders Only
                                    </a>
                                    <a class="dropdown-item" href="{{ route('admin.orders.export', ['type' => 'paid']) }}">
                                        <i class="fas fa-check-circle"></i> Paid Orders Only
                                    </a>
                                    <a class="dropdown-item" href="{{ route('admin.orders.export', ['type' => 'outstanding']) }}">
                                        <i class="fas fa-exclamation-triangle"></i> Orders with Outstanding Dues
                                    </a>
                                    <div class="dropdown-divider"></div>
                                    <a class="dropdown-item" href="{{ route('admin.orders.export', array_merge(request()->all(), ['type' => 'filtered'])) }}">
                                        <i class="fas fa-filter"></i> Export Current Filter Results
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Quick Filter Tabs -->
                    <ul class="nav nav-pills mb-3">
                        <li class="nav-item">
                            <a class="nav-link {{ !request('payment_type') && !request('status') ? 'active' : '' }}"
                               href="{{ route('admin.orders.index') }}">
                                All Orders ({{ $stats['total_orders'] }})
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link {{ request('payment_type') == 'full' ? 'active' : '' }}"
                               href="{{ route('admin.orders.index', ['payment_type' => 'full']) }}">
                                Full Payments ({{ $stats['full_payment_orders'] }})
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link {{ request('payment_type') == 'installment' ? 'active' : '' }}"
                               href="{{ route('admin.orders.index', ['payment_type' => 'installment']) }}">
                                Installment Plans ({{ $stats['installment_orders'] }})
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link {{ request('status') == 'Processing' ? 'active' : '' }}"
                               href="{{ route('admin.orders.index', ['status' => 'Processing']) }}">
                                Processing ({{ $stats['processing_orders'] }})
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link {{ request('status') == 'Pending' ? 'active' : '' }}"
                               href="{{ route('admin.orders.index', ['status' => 'Pending']) }}">
                                Pending ({{ $stats['pending_orders'] }})
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link {{ request('filter') == 'outstanding' ? 'active' : '' }}"
                               href="{{ route('admin.orders.index', ['filter' => 'outstanding']) }}">
                                Outstanding Dues ({{ $stats['outstanding_orders'] ?? 0 }})
                            </a>
                        </li>
                    </ul>

                    <div class="table-responsive">
                        <table class="table table-bordered table-striped">
                            <thead>
                                <tr>
                                    <th>ID</th>
                                    <th>Course</th>
                                    <th>Customer</th>
                                    <th>Payment Type</th>
                                    <th>Status</th>
                                    <th>Amount</th>
                                    <th>Installment Info</th>
                                    <th>Created At</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                            @foreach($orders as $order)
                                <tr>
                                    <td>{{ $order->id }}</td>
                                    <td>{{ $order->course->title ?? 'N/A' }}</td>
                                    <td>
                                        <strong>{{ $order->name }}</strong><br>
                                        <small class="text-muted">{{ $order->email }}</small><br>
                                        <small class="text-muted">{{ $order->phone ?? 'N/A' }}</small>
                                    </td>
                                    <td>
                                        @if($order->payment_type === 'installment')
                                            <span class="badge badge-warning">
                                                <i class="fas fa-calendar-alt"></i> Installment
                                            </span>
                                        @else
                                            <span class="badge badge-success">
                                                <i class="fas fa-money-bill-wave"></i> Full Payment
                                            </span>
                                        @endif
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
                                        <strong>৳{{ number_format($order->amount, 2) }}</strong>
                                        @if($order->ssl_amount > 0)
                                            <br><small class="text-muted">SSL: ৳{{ number_format($order->ssl_amount, 2) }}</small>
                                        @endif
                                    </td>
                                    <td>
                                        @if($order->installmentPlan)
                                            <div class="installment-info">
                                                <small>
                                                    <strong>{{ $order->installmentPlan->paid_installments }}/{{ $order->installmentPlan->total_installments }}</strong> paid<br>
                                                    <span class="text-muted">৳{{ number_format($order->installmentPlan->remaining_amount, 2) }} remaining</span><br>
                                                    <span class="badge badge-{{ $order->installmentPlan->status === 'active' ? 'success' : ($order->installmentPlan->status === 'overdue' ? 'danger' : 'secondary') }}">
                                                        {{ ucfirst($order->installmentPlan->status) }}
                                                    </span>
                                                </small>
                                            </div>
                                        @else
                                            <span class="text-muted">-</span>
                                        @endif
                                    </td>
                                    <td>{{ $order->created_at->format('M d, Y') }}</td>
                                    <td>
                                        <a href="{{ route('admin.orders.show', $order->id) }}" class="btn btn-sm btn-info">
                                            <i class="fas fa-eye"></i>
                                        </a>
                                        @if($order->installmentPlan)
                                            <a href="{{ route('admin.installments.show', $order->installmentPlan->id) }}" class="btn btn-sm btn-warning">
                                                <i class="fas fa-calendar-alt"></i>
                                            </a>
                                        @endif
                                    </td>
                                </tr>
                            @endforeach
                            </tbody>
                        </table>
                    </div>

                    <!-- Pagination -->
                    <div class="d-flex justify-content-center">
                        {{ $orders->appends(request()->query())->links() }}
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@section('styles')
<style>
.form-inline .form-group {
    margin-bottom: 10px;
}
.dropdown-menu {
    min-width: 250px;
}
.dropdown-item {
    padding: 8px 16px;
}
.dropdown-item i {
    width: 20px;
    text-align: center;
    margin-right: 8px;
}
.nav-pills .nav-link {
    border-radius: 20px;
    margin-right: 5px;
    margin-bottom: 5px;
}
.nav-pills .nav-link.active {
    background-color: #007bff;
}
.badge-success { background-color: #28a745; }
.badge-warning { background-color: #ffc107; color: #212529; }
.badge-danger { background-color: #dc3545; }
.badge-secondary { background-color: #6c757d; }
.table th {
    border-top: none;
    font-weight: 600;
}
@media (max-width: 768px) {
    .form-inline .form-group {
        display: block;
        width: 100%;
        margin-bottom: 15px;
    }
    .form-inline .form-group label {
        display: block;
        margin-bottom: 5px;
    }
    .form-inline .form-control {
        width: 100%;
    }
}
</style>
@endsection