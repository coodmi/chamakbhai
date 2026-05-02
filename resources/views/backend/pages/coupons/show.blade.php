@extends('backend.master')
@section('content')
<div class="container-fluid overflow-auto pt-2">
    <div class="card">
        <div class="card-header">
            <div class="d-flex justify-content-between align-items-center">
                <h3 class="card-title">Coupon Details: {{ $coupon->code }}</h3>
                <div>
                    <a href="{{ route('admin.coupons.edit', $coupon) }}" class="btn btn-sm btn-warning mr-2">
                        <i class="fas fa-edit"></i> Edit
                    </a>
                    <a href="{{ route('admin.coupons.index') }}" class="btn btn-sm btn-secondary">
                        <i class="fas fa-arrow-left"></i> Back to Coupons
                    </a>
                </div>
            </div>
        </div>
        <div class="card-body">
            <div class="row">
                <div class="col-md-8">
                    <!-- Coupon Information -->
                    <div class="card">
                        <div class="card-header">
                            <h5 class="card-title">Coupon Information</h5>
                        </div>
                        <div class="card-body">
                            <div class="row">
                                <div class="col-md-6">
                                    <table class="table table-borderless">
                                        <tr>
                                            <td><strong>Code:</strong></td>
                                            <td>
                                                <span class="h5 text-primary">{{ $coupon->code }}</span>
                                                @if(!$coupon->is_active)
                                                    <span class="badge badge-secondary ml-2">Inactive</span>
                                                @elseif($coupon->is_expired)
                                                    <span class="badge badge-danger ml-2">Expired</span>
                                                @elseif($coupon->is_usage_limit_reached)
                                                    <span class="badge badge-warning ml-2">Limit Reached</span>
                                                @else
                                                    <span class="badge badge-success ml-2">Active</span>
                                                @endif
                                            </td>
                                        </tr>
                                        <tr>
                                            <td><strong>Discount Type:</strong></td>
                                            <td>
                                                <span class="badge badge-{{ $coupon->discount_type === 'percentage' ? 'info' : 'warning' }}">
                                                    {{ ucfirst($coupon->discount_type) }}
                                                </span>
                                            </td>
                                        </tr>
                                        <tr>
                                            <td><strong>Discount Value:</strong></td>
                                            <td><span class="h5 text-success">{{ $coupon->formatted_discount }}</span></td>
                                        </tr>
                                        <tr>
                                            <td><strong>Minimum Order:</strong></td>
                                            <td>
                                                @if($coupon->minimum_order_amount > 0)
                                                    ৳{{ number_format($coupon->minimum_order_amount, 0) }}
                                                @else
                                                    <span class="text-muted">No minimum</span>
                                                @endif
                                            </td>
                                        </tr>
                                    </table>
                                </div>
                                <div class="col-md-6">
                                    <table class="table table-borderless">
                                        <tr>
                                            <td><strong>Usage Limit:</strong></td>
                                            <td>
                                                @if($coupon->usage_limit)
                                                    {{ $coupon->usage_limit }} times
                                                @else
                                                    <span class="text-muted">Unlimited</span>
                                                @endif
                                            </td>
                                        </tr>
                                        <tr>
                                            <td><strong>Times Used:</strong></td>
                                            <td><span class="text-primary">{{ $coupon->used_count }}</span></td>
                                        </tr>
                                        <tr>
                                            <td><strong>Remaining Uses:</strong></td>
                                            <td><span class="text-success">{{ $coupon->remaining_usage }}</span></td>
                                        </tr>
                                        <tr>
                                            <td><strong>Expiry Date:</strong></td>
                                            <td>
                                                @if($coupon->expiry_date)
                                                    {{ $coupon->expiry_date->format('M d, Y') }}
                                                    @if($coupon->is_expired)
                                                        <span class="badge badge-danger ml-1">Expired</span>
                                                    @endif
                                                @else
                                                    <span class="text-muted">No expiry</span>
                                                @endif
                                            </td>
                                        </tr>
                                    </table>
                                </div>
                            </div>

                            @if($coupon->description)
                                <div class="mt-3">
                                    <strong>Description:</strong>
                                    <p class="mt-2">{{ $coupon->description }}</p>
                                </div>
                            @endif

                            <div class="mt-3">
                                <strong>Created by:</strong> {{ $coupon->creator->name ?? 'Unknown' }} 
                                on {{ $coupon->created_at->format('M d, Y H:i') }}
                            </div>
                        </div>
                    </div>

                    <!-- Usage History -->
                    @if($coupon->couponUsages->count() > 0)
                        <div class="card mt-3">
                            <div class="card-header">
                                <h5 class="card-title">Usage History</h5>
                            </div>
                            <div class="card-body">
                                <div class="table-responsive">
                                    <table class="table table-striped">
                                        <thead>
                                            <tr>
                                                <th>Date</th>
                                                <th>User</th>
                                                <th>Order Amount</th>
                                                <th>Discount</th>
                                                <th>Final Amount</th>
                                                <th>Order</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @foreach($coupon->couponUsages->sortByDesc('created_at') as $usage)
                                                <tr>
                                                    <td>{{ $usage->created_at->format('M d, Y H:i') }}</td>
                                                    <td>
                                                        @if($usage->user)
                                                            {{ $usage->user->name }}
                                                        @else
                                                            {{ $usage->user_email }}
                                                        @endif
                                                    </td>
                                                    <td>৳{{ number_format($usage->order_amount, 0) }}</td>
                                                    <td class="text-success">-৳{{ number_format($usage->discount_amount, 0) }}</td>
                                                    <td><strong>৳{{ number_format($usage->order_amount - $usage->discount_amount, 0) }}</strong></td>
                                                    <td>
                                                        @if($usage->order)
                                                            <a href="{{ route('admin.orders.show', $usage->order) }}" 
                                                               class="btn btn-sm btn-outline-primary">
                                                                View Order
                                                            </a>
                                                        @else
                                                            <span class="text-muted">N/A</span>
                                                        @endif
                                                    </td>
                                                </tr>
                                            @endforeach
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>
                    @endif
                </div>

                <div class="col-md-4">
                    <!-- Statistics -->
                    <div class="card">
                        <div class="card-header">
                            <h5 class="card-title">Statistics</h5>
                        </div>
                        <div class="card-body">
                            <div class="row text-center">
                                <div class="col-6">
                                    <div class="h3 text-primary">{{ $coupon->used_count }}</div>
                                    <div class="small text-muted">Times Used</div>
                                </div>
                                <div class="col-6">
                                    <div class="h3 text-success">
                                        ৳{{ number_format($coupon->couponUsages->sum('discount_amount'), 0) }}
                                    </div>
                                    <div class="small text-muted">Total Discount</div>
                                </div>
                            </div>
                            <hr>
                            <div class="row text-center">
                                <div class="col-6">
                                    <div class="h4 text-info">{{ $coupon->remaining_usage }}</div>
                                    <div class="small text-muted">Remaining</div>
                                </div>
                                <div class="col-6">
                                    <div class="h4 text-warning">
                                        @if($coupon->expiry_date)
                                            {{ $coupon->expiry_date->diffForHumans() }}
                                        @else
                                            ∞
                                        @endif
                                    </div>
                                    <div class="small text-muted">
                                        @if($coupon->expiry_date)
                                            {{ $coupon->is_expired ? 'Expired' : 'Expires' }}
                                        @else
                                            No Expiry
                                        @endif
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Coupon Preview -->
                    <div class="card mt-3">
                        <div class="card-header">
                            <h5 class="card-title">Coupon Preview</h5>
                        </div>
                        <div class="card-body">
                            <div class="text-center p-3 border rounded" style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); color: white;">
                                <div class="h4 mb-2">{{ $coupon->code }}</div>
                                <div class="h5 mb-2">{{ $coupon->formatted_discount }} OFF</div>
                                <div class="small">
                                    @php
                                        $conditions = [];
                                        if($coupon->minimum_order_amount > 0) $conditions[] = 'Min. order: ৳' . number_format($coupon->minimum_order_amount, 0);
                                        if($coupon->usage_limit) $conditions[] = 'Limited to ' . $coupon->usage_limit . ' uses';
                                        if($coupon->expiry_date) $conditions[] = 'Expires: ' . $coupon->expiry_date->format('M d, Y');
                                    @endphp
                                    {{ count($conditions) ? implode(' • ', $conditions) : 'No restrictions' }}
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Actions -->
                    <div class="card mt-3">
                        <div class="card-header">
                            <h5 class="card-title">Actions</h5>
                        </div>
                        <div class="card-body">
                            <form action="{{ route('admin.coupons.toggle-status', $coupon) }}" method="POST" class="mb-2">
                                @csrf
                                <button type="submit" class="btn btn-{{ $coupon->is_active ? 'warning' : 'success' }} btn-block">
                                    <i class="fas fa-{{ $coupon->is_active ? 'pause' : 'play' }}"></i>
                                    {{ $coupon->is_active ? 'Deactivate' : 'Activate' }} Coupon
                                </button>
                            </form>

                            @if($coupon->used_count == 0)
                                <form action="{{ route('admin.coupons.destroy', $coupon) }}" 
                                      method="POST" 
                                      onsubmit="return confirm('Are you sure you want to delete this coupon? This action cannot be undone.')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-danger btn-block">
                                        <i class="fas fa-trash"></i> Delete Coupon
                                    </button>
                                </form>
                            @else
                                <div class="alert alert-info small mb-0">
                                    <i class="fas fa-info-circle"></i>
                                    Cannot delete coupon that has been used.
                                </div>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
