@extends('backend.master')
@section('content')
<div class="container-fluid overflow-auto py-2">
    <div class="card">
        <div class="card-header">
            <div class="d-flex justify-content-between align-items-center">
                <h3 class="card-title">Create New Coupon</h3>
                <a href="{{ route('admin.coupons.index') }}" class="btn btn-sm btn-secondary">
                    <i class="fas fa-arrow-left"></i> Back to Coupons
                </a>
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

            <form action="{{ route('admin.coupons.store') }}" method="POST">
                @csrf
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
                                                   value="{{ old('code') }}" 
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
                                                <option value="percentage" {{ old('discount_type') === 'percentage' ? 'selected' : '' }}>
                                                    Percentage (%)
                                                </option>
                                                <option value="fixed" {{ old('discount_type') === 'fixed' ? 'selected' : '' }}>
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
                                                    <span class="input-group-text" id="discount-symbol">%</span>
                                                </div>
                                                <input type="number" 
                                                       class="form-control @error('discount_value') is-invalid @enderror" 
                                                       id="discount_value" 
                                                       name="discount_value" 
                                                       value="{{ old('discount_value') }}" 
                                                       step="0.01"
                                                       min="0"
                                                       required>
                                                @error('discount_value')
                                                    <span class="invalid-feedback">{{ $message }}</span>
                                                @enderror
                                            </div>
                                            <small class="form-text text-muted" id="discount-help">
                                                Enter percentage value (0-100)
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
                                                       value="{{ old('minimum_order_amount', 0) }}" 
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
                                                   value="{{ old('usage_limit') }}" 
                                                   min="1">
                                            @error('usage_limit')
                                                <span class="invalid-feedback">{{ $message }}</span>
                                            @enderror
                                            <small class="form-text text-muted">
                                                Leave empty for unlimited usage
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
                                                   value="{{ old('expiry_date') }}"
                                                   min="{{ date('Y-m-d', strtotime('+1 day')) }}">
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
                                              placeholder="Optional description for internal reference">{{ old('description') }}</textarea>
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
                                               {{ old('is_active', true) ? 'checked' : '' }}>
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
                                        <i class="fas fa-save"></i> Create Coupon
                                    </button>
                                </div>
                            </div>
                        </div>

                        <div class="card mt-3">
                            <div class="card-header">
                                <h5 class="card-title">Preview</h5>
                            </div>
                            <div class="card-body">
                                <div id="coupon-preview" class="text-center p-3 border rounded">
                                    <div class="coupon-code h4 text-primary mb-2">-</div>
                                    <div class="coupon-discount h5 text-success mb-2">-</div>
                                    <div class="coupon-conditions small text-muted">-</div>
                                </div>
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
        updatePreview();
    });

    // Auto-uppercase coupon code
    $('#code').on('input', function() {
        this.value = this.value.toUpperCase().replace(/[^A-Z0-9]/g, '');
        updatePreview();
    });

    // Update preview on input changes
    $('#discount_value, #minimum_order_amount, #usage_limit, #expiry_date').on('input change', updatePreview);

    function updatePreview() {
        const code = $('#code').val() || '-';
        const type = $('#discount_type').val();
        const value = $('#discount_value').val();
        const minOrder = $('#minimum_order_amount').val();
        const usageLimit = $('#usage_limit').val();
        const expiry = $('#expiry_date').val();

        $('.coupon-code').text(code);

        let discount = '-';
        if (type && value) {
            if (type === 'percentage') {
                discount = value + '% OFF';
            } else {
                discount = '৳' + value + ' OFF';
            }
        }
        $('.coupon-discount').text(discount);

        let conditions = [];
        if (minOrder && minOrder > 0) {
            conditions.push('Min. order: ৳' + minOrder);
        }
        if (usageLimit) {
            conditions.push('Limited to ' + usageLimit + ' uses');
        }
        if (expiry) {
            conditions.push('Expires: ' + new Date(expiry).toLocaleDateString());
        }
        
        $('.coupon-conditions').text(conditions.length ? conditions.join(' • ') : 'No restrictions');
    }

    // Initial preview update
    updatePreview();
});
</script>
@endpush
