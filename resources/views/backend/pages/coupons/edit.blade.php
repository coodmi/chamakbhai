@extends('backend.master')
@section('content')
<div class="container-fluid overflow-auto py-2">
    <div class="card">
        <div class="card-header">
            <div class="d-flex justify-content-between align-items-center">
                <h3 class="card-title">Edit Coupon: {{ $coupon->code }}</h3>
                <div>
                    <a href="{{ route('admin.coupons.show', $coupon) }}" class="btn btn-sm btn-info mr-2">
                        <i class="fas fa-eye"></i> View Details
                    </a>
                    <a href="{{ route('admin.coupons.index') }}" class="btn btn-sm btn-secondary">
                        <i class="fas fa-arrow-left"></i> Back to Coupons
                    </a>
                </div>
            </div>
        </div>
        <div class="card-body">
            @if ($errors->any())
                <div class="alert alert-danger">
                    <ul class="mb-0">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            @if($coupon->used_count > 0)
                <div class="alert alert-warning">
                    <i class="fas fa-exclamation-triangle"></i>
                    <strong>Warning:</strong> This coupon has been used {{ $coupon->used_count }} time(s). 
                    Changing discount values may affect the integrity of past orders.
                </div>
            @endif

            <form action="{{ route('admin.coupons.update', $coupon) }}" method="POST">
                @csrf
                @method('PUT')
                <div class="row">
                    <div class="col-md-8">
                        <div class="card">
                            <div class="card-header">
                                <h5 class="card-title">Coupon Details</h5>
                            </div>
                            <div class="card-body">
                                <div class="row">
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label for="code">Coupon Code <span class="text-danger">*</span></label>
                                            <input type="text" 
                                                   class="form-control @error('code') is-invalid @enderror" 
                                                   id="code" 
                                                   name="code" 
                                                   value="{{ old('code', $coupon->code) }}" 
                                                   placeholder="e.g., SAVE20, WELCOME10"
                                                   style="text-transform: uppercase;"
                                                   required>
                                            @error('code')
                                                <span class="invalid-feedback">{{ $message }}</span>
                                            @enderror
                                            <small class="form-text text-muted">
                                                Use uppercase letters and numbers only. Must be unique.
                                            </small>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label for="discount_type">Discount Type <span class="text-danger">*</span></label>
                                            <select class="form-control @error('discount_type') is-invalid @enderror" 
                                                    id="discount_type" 
                                                    name="discount_type" 
                                                    required>
                                                <option value="">Select Type</option>
                                                <option value="percentage" {{ old('discount_type', $coupon->discount_type) === 'percentage' ? 'selected' : '' }}>
                                                    Percentage (%)
                                                </option>
                                                <option value="fixed" {{ old('discount_type', $coupon->discount_type) === 'fixed' ? 'selected' : '' }}>
                                                    Fixed Amount (৳)
                                                </option>
                                            </select>
                                            @error('discount_type')
                                                <span class="invalid-feedback">{{ $message }}</span>
                                            @enderror
                                        </div>
                                    </div>
                                </div>

                                <div class="row">
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label for="discount_value">Discount Value <span class="text-danger">*</span></label>
                                            <div class="input-group">
                                                <div class="input-group-prepend">
                                                    <span class="input-group-text" id="discount-symbol">
                                                        {{ $coupon->discount_type === 'percentage' ? '%' : '৳' }}
                                                    </span>
                                                </div>
                                                <input type="number" 
                                                       class="form-control @error('discount_value') is-invalid @enderror" 
                                                       id="discount_value" 
                                                       name="discount_value" 
                                                       value="{{ old('discount_value', $coupon->discount_value) }}" 
                                                       step="0.01"
                                                       min="0"
                                                       required>
                                                @error('discount_value')
                                                    <span class="invalid-feedback">{{ $message }}</span>
                                                @enderror
                                            </div>
                                            <small class="form-text text-muted" id="discount-help">
                                                {{ $coupon->discount_type === 'percentage' ? 'Enter percentage value (0-100)' : 'Enter fixed discount amount' }}
                                            </small>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label for="minimum_order_amount">Minimum Order Amount</label>
                                            <div class="input-group">
                                                <div class="input-group-prepend">
                                                    <span class="input-group-text">৳</span>
                                                </div>
                                                <input type="number" 
                                                       class="form-control @error('minimum_order_amount') is-invalid @enderror" 
                                                       id="minimum_order_amount" 
                                                       name="minimum_order_amount" 
                                                       value="{{ old('minimum_order_amount', $coupon->minimum_order_amount) }}" 
                                                       step="0.01"
                                                       min="0">
                                                @error('minimum_order_amount')
                                                    <span class="invalid-feedback">{{ $message }}</span>
                                                @enderror
                                            </div>
                                            <small class="form-text text-muted">
                                                Leave 0 for no minimum requirement
                                            </small>
                                        </div>
                                    </div>
                                </div>

                                <div class="row">
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label for="usage_limit">Usage Limit</label>
                                            <input type="number" 
                                                   class="form-control @error('usage_limit') is-invalid @enderror" 
                                                   id="usage_limit" 
                                                   name="usage_limit" 
                                                   value="{{ old('usage_limit', $coupon->usage_limit) }}" 
                                                   min="{{ $coupon->used_count }}">
                                            @error('usage_limit')
                                                <span class="invalid-feedback">{{ $message }}</span>
                                            @enderror
                                            <small class="form-text text-muted">
                                                Leave empty for unlimited usage. 
                                                @if($coupon->used_count > 0)
                                                    Minimum: {{ $coupon->used_count }} (already used)
                                                @endif
                                            </small>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label for="expiry_date">Expiry Date</label>
                                            <input type="date" 
                                                   class="form-control @error('expiry_date') is-invalid @enderror" 
                                                   id="expiry_date" 
                                                   name="expiry_date" 
                                                   value="{{ old('expiry_date', $coupon->expiry_date?->format('Y-m-d')) }}"
                                                   min="{{ date('Y-m-d') }}">
                                            @error('expiry_date')
                                                <span class="invalid-feedback">{{ $message }}</span>
                                            @enderror
                                            <small class="form-text text-muted">
                                                Leave empty for no expiry
                                            </small>
                                        </div>
                                    </div>
                                </div>

                                <div class="form-group">
                                    <label for="description">Description</label>
                                    <textarea class="form-control @error('description') is-invalid @enderror" 
                                              id="description" 
                                              name="description" 
                                              rows="3"
                                              placeholder="Optional description for internal reference">{{ old('description', $coupon->description) }}</textarea>
                                    @error('description')
                                        <span class="invalid-feedback">{{ $message }}</span>
                                    @enderror
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="col-md-4">
                        <div class="card">
                            <div class="card-header">
                                <h5 class="card-title">Settings</h5>
                            </div>
                            <div class="card-body">
                                <div class="form-group">
                                    <div class="custom-control custom-switch">
                                        <input type="checkbox" 
                                               class="custom-control-input" 
                                               id="is_active" 
                                               name="is_active" 
                                               value="1"
                                               {{ old('is_active', $coupon->is_active) ? 'checked' : '' }}>
                                        <label class="custom-control-label" for="is_active">
                                            Active Status
                                        </label>
                                    </div>
                                    <small class="form-text text-muted">
                                        Only active coupons can be used by customers
                                    </small>
                                </div>

                                <div class="form-group mt-4">
                                    <button type="submit" class="btn btn-primary btn-block">
                                        <i class="fas fa-save"></i> Update Coupon
                                    </button>
                                </div>
                            </div>
                        </div>

                        <div class="card mt-3">
                            <div class="card-header">
                                <h5 class="card-title">Usage Statistics</h5>
                            </div>
                            <div class="card-body">
                                <div class="row text-center">
                                    <div class="col-6">
                                        <div class="h4 text-primary">{{ $coupon->used_count }}</div>
                                        <div class="small text-muted">Times Used</div>
                                    </div>
                                    <div class="col-6">
                                        <div class="h4 text-success">{{ $coupon->remaining_usage }}</div>
                                        <div class="small text-muted">Remaining</div>
                                    </div>
                                </div>
                                @if($coupon->couponUsages->count() > 0)
                                    <hr>
                                    <div class="small">
                                        <strong>Last used:</strong><br>
                                        {{ $coupon->couponUsages->last()->created_at->format('M d, Y H:i') }}
                                    </div>
                                @endif
                            </div>
                        </div>
                    </div>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection

@push('script')
<script>
$(document).ready(function() {
    // Update discount symbol and help text based on type
    $('#discount_type').change(function() {
        const type = $(this).val();
        const symbol = $('#discount-symbol');
        const help = $('#discount-help');
        
        if (type === 'percentage') {
            symbol.text('%');
            help.text('Enter percentage value (0-100)');
        } else if (type === 'fixed') {
            symbol.text('৳');
            help.text('Enter fixed discount amount');
        }
    });

    // Auto-uppercase coupon code
    $('#code').on('input', function() {
        this.value = this.value.toUpperCase().replace(/[^A-Z0-9]/g, '');
    });
});
</script>
@endpush
