@extends('backend.master')
@section('content')
<div class="container-fluid overflow-auto pt-2">
    <div class="card">
        <div class="card-header d-flex justify-content-between align-items-center">
            <div>
                <h5 class="mb-0">Edit Subscription Plan: {{ $plan->name }}</h5>
                <small class="text-muted">Update plan details and pricing</small>
            </div>
            <a href="{{ route('admin.subscription-plans.index') }}" class="btn btn-sm btn-secondary">
                <i class="fas fa-arrow-left"></i> Back to List
            </a>
        </div>
        <div class="card-body">
            <form action="{{ route('admin.subscription-plans.update', $plan) }}" method="POST">
                @csrf
                @method('PUT')
                
                <div class="row">
                    <div class="col-md-8">
                        <div class="card" style="border-left: 4px solid #9144ff;">
                            <div class="card-header" style="background-color: rgba(145, 68, 255, 0.1);">
                                <h6 class="mb-0">Plan Information</h6>
                            </div>
                            <div class="card-body">
                                <div class="row">
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label for="name">Plan Name <span class="text-danger">*</span></label>
                                            <input type="text" 
                                                   class="form-control @error('name') is-invalid @enderror" 
                                                   id="name" 
                                                   name="name" 
                                                   value="{{ old('name', $plan->name) }}" 
                                                   placeholder="e.g., 3 Month Access"
                                                   required>
                                            @error('name')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                        </div>
                                    </div>
                                    
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label for="sort_order">Sort Order</label>
                                            <input type="number" 
                                                   class="form-control @error('sort_order') is-invalid @enderror" 
                                                   id="sort_order" 
                                                   name="sort_order" 
                                                   value="{{ old('sort_order', $plan->sort_order) }}" 
                                                   min="0">
                                            @error('sort_order')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                        </div>
                                    </div>
                                </div>

                                <div class="form-group">
                                    <label for="description">Description</label>
                                    <textarea class="form-control @error('description') is-invalid @enderror" 
                                              id="description" 
                                              name="description" 
                                              rows="3" 
                                              placeholder="Brief description of the plan">{{ old('description', $plan->description) }}</textarea>
                                    @error('description')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="row">
                                    <div class="col-md-4">
                                        <div class="form-group">
                                            <label for="price">Price (৳) <span class="text-danger">*</span></label>
                                            <input type="number" 
                                                   class="form-control @error('price') is-invalid @enderror" 
                                                   id="price" 
                                                   name="price" 
                                                   value="{{ old('price', $plan->price) }}" 
                                                   step="0.01" 
                                                   min="0"
                                                   required>
                                            @error('price')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                        </div>
                                    </div>
                                    
                                    <div class="col-md-4">
                                        <div class="form-group">
                                            <label for="discount_price">Discount Price (৳)</label>
                                            <input type="number" 
                                                   class="form-control @error('discount_price') is-invalid @enderror" 
                                                   id="discount_price" 
                                                   name="discount_price" 
                                                   value="{{ old('discount_price', $plan->discount_price) }}" 
                                                   step="0.01" 
                                                   min="0">
                                            @error('discount_price')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                        </div>
                                    </div>
                                    
                                    <div class="col-md-4">
                                        <div class="form-group">
                                            <label for="duration_months">Duration (Months)</label>
                                            <input type="number" 
                                                   class="form-control @error('duration_months') is-invalid @enderror" 
                                                   id="duration_months" 
                                                   name="duration_months" 
                                                   value="{{ old('duration_months', $plan->duration_months) }}" 
                                                   min="1"
                                                   placeholder="Leave empty for lifetime">
                                            @error('duration_months')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                        </div>
                                    </div>
                                </div>

                                <div class="form-group">
                                    <label>Plan Features</label>
                                    <div id="features-container">
                                        @php
                                            $features = old('features', $plan->features ?? []);
                                        @endphp
                                        @if(count($features) > 0)
                                            @foreach($features as $index => $feature)
                                                <div class="input-group mb-2 feature-input">
                                                    <input type="text" 
                                                           class="form-control" 
                                                           name="features[]" 
                                                           value="{{ $feature }}" 
                                                           placeholder="Enter feature">
                                                    <div class="input-group-append">
                                                        <button type="button" class="btn btn-danger remove-feature">Remove</button>
                                                    </div>
                                                </div>
                                            @endforeach
                                        @else
                                            <div class="input-group mb-2 feature-input">
                                                <input type="text" 
                                                       class="form-control" 
                                                       name="features[]" 
                                                       placeholder="Enter feature">
                                                <div class="input-group-append">
                                                    <button type="button" class="btn btn-danger remove-feature">Remove</button>
                                                </div>
                                            </div>
                                        @endif
                                    </div>
                                    <button type="button" class="btn btn-sm btn-secondary" id="add-feature">Add Feature</button>
                                </div>

                                <div class="row">
                                    <div class="col-md-4">
                                        <div class="form-group">
                                            <div class="form-check">
                                                <input type="checkbox" 
                                                       class="form-check-input" 
                                                       id="is_lifetime" 
                                                       name="is_lifetime" 
                                                       value="1" 
                                                       {{ old('is_lifetime', $plan->is_lifetime) ? 'checked' : '' }}>
                                                <label class="form-check-label" for="is_lifetime">
                                                    Lifetime Plan
                                                </label>
                                            </div>
                                        </div>
                                    </div>
                                    
                                    <div class="col-md-4">
                                        <div class="form-group">
                                            <div class="form-check">
                                                <input type="checkbox" 
                                                       class="form-check-input" 
                                                       id="is_featured" 
                                                       name="is_featured" 
                                                       value="1" 
                                                       {{ old('is_featured', $plan->is_featured) ? 'checked' : '' }}>
                                                <label class="form-check-label" for="is_featured">
                                                    Featured Plan
                                                </label>
                                            </div>
                                        </div>
                                    </div>
                                    
                                    <div class="col-md-4">
                                        <div class="form-group">
                                            <div class="form-check">
                                                <input type="checkbox" 
                                                       class="form-check-input" 
                                                       id="is_active" 
                                                       name="is_active" 
                                                       value="1" 
                                                       {{ old('is_active', $plan->is_active) ? 'checked' : '' }}>
                                                <label class="form-check-label" for="is_active">
                                                    Active
                                                </label>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <div class="col-md-4">
                        <div class="card" style="border-left: 4px solid #17a2b8;">
                            <div class="card-header" style="background-color: rgba(23, 162, 184, 0.1);">
                                <h6 class="mb-0">Plan Status</h6>
                            </div>
                            <div class="card-body">
                                <div class="mb-3">
                                    @if($plan->is_active)
                                        <span class="badge badge-success badge-lg">
                                            <i class="fas fa-check-circle"></i> Active Plan
                                        </span>
                                    @else
                                        <span class="badge badge-secondary badge-lg">
                                            <i class="fas fa-pause-circle"></i> Inactive Plan
                                        </span>
                                    @endif
                                </div>
                                
                                <div class="alert custom-info-alert">
                                    <h6 class="alert-heading" style="color: #6f42c1; font-weight: 600;">
                                        <i class="fas fa-chart-bar" style="color: #9144ff;"></i> Current Statistics
                                    </h6>
                                    <ul class="mb-0" style="font-size: 0.9rem; color: #495057;">
                                        <li style="margin-bottom: 4px;"><strong style="color: #343a40;">Plan ID:</strong> <span style="color: #9144ff; font-weight: 600;">#{{ $plan->id }}</span></li>
                                        <li style="margin-bottom: 4px;"><strong style="color: #343a40;">Active Subscriptions:</strong> <span style="color: #28a745; font-weight: 600;">{{ $plan->active_subscriptions_count ?? 0 }}</span></li>
                                        <li style="margin-bottom: 4px;"><strong style="color: #343a40;">Created:</strong> <span style="color: #007bff; font-weight: 600;">{{ $plan->created_at->format('M d, Y') }}</span></li>
                                        <li style="margin-bottom: 4px;"><strong style="color: #343a40;">Last Updated:</strong>
                                            <span style="color: #fd7e14; font-weight: 600;">{{ $plan->updated_at->format('M d, Y') }}</span>
                                        </li>
                                    </ul>
                                </div>

                                @if(isset($plan->active_subscriptions_count) && $plan->active_subscriptions_count > 0)
                                <div class="alert custom-warning-alert">
                                    <h6 class="alert-heading" style="color: #856404; font-weight: 600;">
                                        <i class="fas fa-exclamation-triangle" style="color: #ffc107;"></i> Important
                                    </h6>
                                    <p class="mb-0" style="font-size: 0.9rem; color: #495057; line-height: 1.5;">
                                        This plan has active subscriptions. Changes to pricing may not affect existing subscribers depending on your business logic.
                                    </p>
                                </div>
                                @endif
                            </div>
                        </div>
                    </div>
                </div>
                
                <div class="row mt-3">
                    <div class="col-12">
                        <div class="d-flex justify-content-between">
                            <a href="{{ route('admin.subscription-plans.show', $plan) }}" class="btn btn-info">
                                <i class="fas fa-eye"></i> View Details
                            </a>
                            <div>
                                <a href="{{ route('admin.subscription-plans.index') }}" class="btn btn-secondary mr-2">
                                    <i class="fas fa-times"></i> Cancel
                                </a>
                                <button type="submit" class="btn btn-primary" style="background-color: #9144ff; border-color: #9144ff;">
                                    <i class="fas fa-save"></i> Update Plan
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            </form>
        </div>
    </div>
</div>

<style>
.card {
    border-radius: 10px;
    box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
}

.form-control:focus {
    border-color: #9144ff;
    box-shadow: 0 0 0 0.2rem rgba(145, 68, 255, 0.25);
}

.alert {
    border-radius: 8px;
}

.badge-lg {
    font-size: 0.9rem;
    padding: 0.5rem 1rem;
}

.btn-primary:hover {
    background-color: #7c3aed;
    border-color: #7c3aed;
}

/* Custom alert styles with proper contrast */
.custom-info-alert {
    background-color: rgba(145, 68, 255, 0.08);
    border: 1px solid rgba(145, 68, 255, 0.3);
    border-left: 4px solid #9144ff;
    color: #495057;
    backdrop-filter: blur(10px);
}

.custom-warning-alert {
    background-color: rgba(255, 193, 7, 0.1);
    border: 1px solid rgba(255, 193, 7, 0.3);
    border-left: 4px solid #ffc107;
    color: #495057;
    backdrop-filter: blur(10px);
}

/* Ensure text readability */
.custom-info-alert ul li,
.custom-warning-alert ul li,
.custom-info-alert p,
.custom-warning-alert p {
    line-height: 1.5;
    color: #495057 !important;
}

.custom-info-alert .alert-heading,
.custom-warning-alert .alert-heading {
    margin-bottom: 0.75rem;
}
</style>

@push('script')
<script>
$(document).ready(function() {
    // Add feature functionality
    $('#add-feature').click(function() {
        const featureHtml = `
            <div class="input-group mb-2 feature-input">
                <input type="text" class="form-control" name="features[]" placeholder="Enter feature">
                <div class="input-group-append">
                    <button type="button" class="btn btn-danger remove-feature">Remove</button>
                </div>
            </div>
        `;
        $('#features-container').append(featureHtml);
    });

    // Remove feature functionality
    $(document).on('click', '.remove-feature', function() {
        if ($('.feature-input').length > 1) {
            $(this).closest('.feature-input').remove();
        }
    });

    // Lifetime plan toggle
    $('#is_lifetime').change(function() {
        if ($(this).is(':checked')) {
            $('#duration_months').val('').prop('disabled', true);
        } else {
            $('#duration_months').prop('disabled', false);
        }
    });

    // Trigger lifetime check on page load
    if ($('#is_lifetime').is(':checked')) {
        $('#duration_months').prop('disabled', true);
    }
});
</script>
@endpush
@endsection