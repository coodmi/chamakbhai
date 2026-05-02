@extends('backend.master')
@section('content')
<div class="container-fluid overflow-auto pt-2">
    <div class="card">
        <div class="card-header">
            <div class="d-flex justify-content-between align-items-center">
                <h3 class="card-title">All Coupons</h3>
                <div>
                    <a href="{{ route('admin.coupons.analytics') }}" class="btn btn-sm btn-info mr-2">
                        <i class="fas fa-chart-bar"></i> Analytics
                    </a>
                    <a href="{{ route('admin.coupons.create') }}" class="btn btn-sm btn-primary">
                        <i class="fas fa-plus"></i> Add New Coupon
                    </a>
                </div>
            </div>
        </div>
        <div class="card-body">
            <table id="couponList" class="table table-bordered table-striped">
                <thead>
                    <tr>
                        <th>SL</th>
                        <th>Code</th>
                        <th>Type</th>
                        <th>Discount</th>
                        <th>Min. Order</th>
                        <th>Usage</th>
                        <th>Expiry</th>
                        <th>Status</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($coupons as $coupon)
                        <tr>
                            <td>{{ $loop->iteration + ($coupons->currentPage() - 1) * $coupons->perPage() }}</td>
                            <td>
                                <strong class="text-primary">{{ $coupon->code }}</strong>
                                @if($coupon->description)
                                    <br><small class="text-muted">{{ Str::limit($coupon->description, 30) }}</small>
                                @endif
                            </td>
                            <td>
                                <span class="badge badge-{{ $coupon->discount_type === 'percentage' ? 'info' : 'warning' }}">
                                    {{ ucfirst($coupon->discount_type) }}
                                </span>
                            </td>
                            <td>
                                <strong>{{ $coupon->formatted_discount }}</strong>
                            </td>
                            <td>
                                @if($coupon->minimum_order_amount > 0)
                                    ৳{{ number_format($coupon->minimum_order_amount, 0) }}
                                @else
                                    <span class="text-muted">No minimum</span>
                                @endif
                            </td>
                            <td>
                                <span class="text-primary">{{ $coupon->used_count }}</span>
                                @if($coupon->usage_limit)
                                    / {{ $coupon->usage_limit }}
                                    @if($coupon->is_usage_limit_reached)
                                        <span class="badge badge-danger ml-1">Limit Reached</span>
                                    @endif
                                @else
                                    / ∞
                                @endif
                            </td>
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
                            <td>
                                @if($coupon->is_active)
                                    <span class="badge badge-success">Active</span>
                                @else
                                    <span class="badge badge-secondary">Inactive</span>
                                @endif
                            </td>
                            <td>
                                <div class="btn-group" role="group">
                                    <a href="{{ route('admin.coupons.show', $coupon) }}" 
                                       class="btn btn-sm btn-info" title="View Details">
                                        <i class="fas fa-eye"></i>
                                    </a>
                                    <a href="{{ route('admin.coupons.edit', $coupon) }}" 
                                       class="btn btn-sm btn-warning" title="Edit">
                                        <i class="fas fa-edit"></i>
                                    </a>
                                    <form action="{{ route('admin.coupons.toggle-status', $coupon) }}" 
                                          method="POST" class="d-inline">
                                        @csrf
                                        <button type="submit" 
                                                class="btn btn-sm btn-{{ $coupon->is_active ? 'secondary' : 'success' }}" 
                                                title="{{ $coupon->is_active ? 'Deactivate' : 'Activate' }}">
                                            <i class="fas fa-{{ $coupon->is_active ? 'pause' : 'play' }}"></i>
                                        </button>
                                    </form>
                                    @if($coupon->used_count == 0)
                                        <form action="{{ route('admin.coupons.destroy', $coupon) }}" 
                                              method="POST" class="d-inline"
                                              onsubmit="return confirm('Are you sure you want to delete this coupon?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-sm btn-danger" title="Delete">
                                                <i class="fas fa-trash"></i>
                                            </button>
                                        </form>
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
            
            <div class="d-flex justify-content-center mt-3">
                {{ $coupons->links() }}
            </div>
        </div>
    </div>
</div>
@endsection

@push('script')
    <script>
        $(document).ready(function() {
            $('#couponList').DataTable({
                responsive: true,
                autoWidth: false,
                paging: false,
                info: false,
                searching: true,
                language: {
                    search: "Filter coupons:",
                    zeroRecords: "No coupons found",
                }
            });
        });
    </script>
@endpush
