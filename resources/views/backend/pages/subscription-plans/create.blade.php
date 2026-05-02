@extends('backend.master')
@section('content')
<div class="container-fluid overflow-auto pt-2">
    <div class="card">
        <div class="card-header">
            Create Subscription Plan
            <a href="{{ route('admin.subscription-plans.index') }}" class="float-right btn btn-sm btn-secondary">Back to List</a>
        </div>
        <div class="card-body">
            <form action="{{ route('admin.subscription-plans.store') }}" method="POST">
                @csrf
                
                <div class="row">
                    <div class="col-md-6">
                        <div class="form-group">
                            <label for="name">Plan Name <span class="text-danger">*</span></label>
                            <input type="text" 
                                   class="form-control @error('name') is-invalid @enderror" 
                                   id="name" 
                                   name="name" 
                                   value="{{ old('name') }}" 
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
                                   value="{{ old('sort_order', 0) }}" 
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
                              placeholder="Brief description of the plan">{{ old('description') }}</textarea>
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
                                   value="{{ old('price') }}" 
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
                                   value="{{ old('discount_price') }}" 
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
                                   value="{{ old('duration_months') }}" 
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
                        @if(old('features'))
                            @foreach(old('features') as $index => $feature)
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
                                       {{ old('is_lifetime') ? 'checked' : '' }}>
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
                                       {{ old('is_featured') ? 'checked' : '' }}>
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
                                       {{ old('is_active', true) ? 'checked' : '' }}>
                                <label class="form-check-label" for="is_active">
                                    Active
                                </label>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="form-group">
                    <button type="submit" class="btn btn-primary">Create Plan</button>
                    <a href="{{ route('admin.subscription-plans.index') }}" class="btn btn-secondary">Cancel</a>
                </div>
            </form>
        </div>
    </div>
</div>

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
