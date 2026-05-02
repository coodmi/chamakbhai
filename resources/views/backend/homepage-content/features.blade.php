@extends('backend.master')

@section('content')
<div class="container-fluid overflow-auto pt-2">
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h3 class="card-title">
                        {{ ucwords(str_replace('_', ' ', $sectionName)) }} Features
                    </h3>
                    <div>
                        <button type="button" class="btn btn-sm btn-success" data-toggle="modal" data-target="#featureModal">
                            <i class="fas fa-plus"></i> Add Feature
                        </button>
                        <a href="{{ route('admin.homepage-content.edit-section', $sectionName) }}" class="btn btn-sm btn-info">
                            <i class="fas fa-edit"></i> Edit Section
                        </a>
                        <a href="{{ route('admin.homepage-content.index') }}" class="btn btn-sm btn-secondary">
                            <i class="fas fa-arrow-left"></i> Back
                        </a>
                    </div>
                </div>
                <div class="card-body">
                    <div class="row" id="features-container">
                        @forelse($features as $feature)
                        <div class="col-md-4 col-sm-6 mb-4" data-feature-id="{{ $feature->id }}">
                            <div class="card h-100">
                                <div class="card-body text-center">
                                    @if($feature->image)
                                        <img src="{{ asset($feature->image) }}" alt="{{ $feature->title }}" 
                                             class="img-fluid mb-3" style="max-height: 80px;">
                                    @elseif($feature->icon)
                                        <i class="{{ $feature->icon }} fa-3x text-primary mb-3"></i>
                                    @else
                                        <i class="fas fa-star fa-3x text-muted mb-3"></i>
                                    @endif
                                    
                                    <h5 class="card-title">{{ $feature->title }}</h5>
                                    <p class="card-text text-muted">{{ Str::limit($feature->description, 100) }}</p>
                                    
                                    <div class="mt-auto">
                                        <div class="mb-2">
                                            @if($feature->is_active)
                                                <span class="badge badge-success">Active</span>
                                            @else
                                                <span class="badge badge-secondary">Inactive</span>
                                            @endif
                                            <span class="badge badge-info">Order: {{ $feature->sort_order }}</span>
                                        </div>
                                        
                                        <div class="btn-group btn-group-sm">
                                            <button type="button" 
                                                    class="btn btn-info" 
                                                    onclick="editFeature({{ $feature->id }}, {{ json_encode($feature) }})">
                                                <i class="fas fa-edit"></i>
                                            </button>
                                            <button type="button" 
                                                    class="btn btn-danger" 
                                                    onclick="deleteFeature({{ $feature->id }})">
                                                <i class="fas fa-trash"></i>
                                            </button>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        @empty
                        <div class="col-12">
                            <div class="alert alert-info text-center">
                                <h5>No Features Found</h5>
                                <p>Create your first feature for the {{ ucwords(str_replace('_', ' ', $sectionName)) }} section.</p>
                                <button type="button" class="btn btn-primary" data-toggle="modal" data-target="#featureModal">
                                    <i class="fas fa-plus"></i> Add First Feature
                                </button>
                            </div>
                        </div>
                        @endforelse
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Feature Modal -->
<div class="modal fade" id="featureModal" tabindex="-1" role="dialog" aria-labelledby="featureModalLabel">
    <div class="modal-dialog modal-lg" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h4 class="modal-title" id="featureModalLabel">Add Feature</h4>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <form id="featureForm" enctype="multipart/form-data">
                <div class="modal-body">
                    <input type="hidden" id="feature_id" name="id">
                    <input type="hidden" id="section_name" name="section_name" value="{{ $sectionName }}">
                    
                    <div class="form-group">
                        <label for="feature_title">Title *</label>
                        <input type="text" class="form-control" id="feature_title" name="title" required>
                    </div>

                    <div class="form-group">
                        <label for="feature_description">Description *</label>
                        <textarea class="form-control" id="feature_description" name="description" rows="4" required></textarea>
                    </div>

                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="feature_icon">Icon (Font Awesome class)</label>
                                <input type="text" class="form-control" id="feature_icon" name="icon" 
                                       placeholder="e.g., fas fa-graduation-cap">
                                <small class="text-muted">
                                    Visit <a href="https://fontawesome.com/icons" target="_blank">Font Awesome</a> for icon classes
                                </small>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="feature_image">Or Upload Image</label>
                                <input type="file" class="form-control-file" id="feature_image" name="image" 
                                       accept="image/jpeg,image/png,image/jpg,image/gif">
                                <small class="text-muted">Use either icon or image, not both. Max size: 2MB</small>
                            </div>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="feature_sort_order">Sort Order</label>
                                <input type="number" class="form-control" id="feature_sort_order" name="sort_order" 
                                       min="0" value="{{ $features->count() }}">
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group mt-4">
                                <!-- Hidden input ensures a value is always sent -->
                                <input type="hidden" name="is_active" value="0">
                                <div class="custom-control custom-switch">
                                    <input type="checkbox" class="custom-control-input" id="feature_is_active" name="is_active" value="1" checked>
                                    <label class="custom-control-label" for="feature_is_active">Active</label>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Current image preview for editing -->
                    <div id="current-image-preview" style="display: none;">
                        <div class="form-group">
                            <label>Current Image:</label>
                            <div>
                                <img id="current-image" src="" alt="Current Image" class="img-thumbnail" style="max-height: 100px;">
                            </div>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-primary">
                        <i class="fas fa-save"></i> Save Feature
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection

@push('script')
<script>
let isEditing = false;

document.getElementById('featureForm').addEventListener('submit', function(e) {
    e.preventDefault();
    
    const formData = new FormData(this);
    const submitBtn = this.querySelector('button[type="submit"]');
    const originalText = submitBtn.innerHTML;
    
    submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Saving...';
    submitBtn.disabled = true;

    fetch('{{ route("admin.homepage-content.store-feature") }}', {
        method: 'POST',
        body: formData,
        headers: {
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
        }
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            Toastify({
                text: data.message,
                duration: 3000,
                gravity: "top",
                position: "right",
                style: {
                    background: "linear-gradient(to right, #00b09b, #96c93d)"
                }
            }).showToast();
            
            $('#featureModal').modal('hide');
            location.reload(); // Reload to update the features display
        } else {
            if (data.errors) {
                let errorMessage = '';
                Object.keys(data.errors).forEach(key => {
                    errorMessage += data.errors[key][0] + '\n';
                });
                alert(errorMessage);
            } else {
                alert(data.message || 'An error occurred');
            }
        }
    })
    .catch(error => {
        console.error('Error:', error);
        alert('An error occurred while saving the feature');
    })
    .finally(() => {
        submitBtn.innerHTML = originalText;
        submitBtn.disabled = false;
    });
});

function editFeature(id, feature) {
    isEditing = true;
    
    document.getElementById('featureModalLabel').textContent = 'Edit Feature';
    document.getElementById('feature_id').value = id;
    document.getElementById('feature_title').value = feature.title;
    document.getElementById('feature_description').value = feature.description;
    document.getElementById('feature_icon').value = feature.icon || '';
    document.getElementById('feature_sort_order').value = feature.sort_order;
    document.getElementById('feature_is_active').checked = feature.is_active;
    
    // Show current image if exists
    if (feature.image) {
        document.getElementById('current-image').src = '{{ asset("") }}' + feature.image;
        document.getElementById('current-image-preview').style.display = 'block';
    }
    
    $('#featureModal').modal('show');
}

function deleteFeature(id) {
    if (confirm('Are you sure you want to delete this feature?')) {
        fetch(`{{ route('admin.homepage-content.delete-feature', '') }}/${id}`, {
            method: 'DELETE',
            headers: {
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
            }
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                Toastify({
                    text: data.message,
                    duration: 3000,
                    gravity: "top",
                    position: "right",
                    style: {
                        background: "linear-gradient(to right, #00b09b, #96c93d)"
                    }
                }).showToast();
                
                // Remove the feature card from DOM
                document.querySelector(`[data-feature-id="${id}"]`).remove();
                
                // Check if no features left
                if (document.querySelectorAll('[data-feature-id]').length === 0) {
                    location.reload();
                }
            } else {
                Toastify({
                    text: data.message,
                    duration: 3000,
                    gravity: "top",
                    position: "right",
                    style: {
                        background: "linear-gradient(to right, #FF512F, #DD2476, #FF512F)"
                    }
                }).showToast();
            }
        })
        .catch(error => {
            console.error('Error:', error);
            alert('An error occurred while deleting the feature');
        });
    }
}

// Reset modal when closing
$('#featureModal').on('hidden.bs.modal', function () {
    if (!isEditing) {
        document.getElementById('featureForm').reset();
        document.getElementById('featureModalLabel').textContent = 'Add Feature';
        document.getElementById('feature_id').value = '';
        document.getElementById('feature_is_active').checked = true;
        document.getElementById('current-image-preview').style.display = 'none';
        document.getElementById('feature_sort_order').value = {{ $features->count() + 1 }};
    }
    isEditing = false;
});

// Clear icon field when image is selected and vice versa
document.getElementById('feature_image').addEventListener('change', function() {
    if (this.files.length > 0) {
        document.getElementById('feature_icon').value = '';
    }
});

document.getElementById('feature_icon').addEventListener('input', function() {
    if (this.value.trim() !== '') {
        document.getElementById('feature_image').value = '';
    }
});
</script>
@endpush