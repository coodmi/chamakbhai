@extends('backend.master')

@section('content')
<div class="container-fluid overflow-auto pt-2">
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h3 class="card-title">Homepage Statistics Management</h3>
                    <div>
                        <button type="button" class="btn btn-sm btn-success" data-toggle="modal" data-target="#statisticModal">
                            <i class="fas fa-plus"></i> Add Statistic
                        </button>
                        <a href="{{ route('admin.homepage-content.index') }}" class="btn btn-sm btn-secondary">
                            <i class="fas fa-arrow-left"></i> Back
                        </a>
                    </div>
                </div>
                <div class="card-body">
                    <div class="row" id="statistics-container">
                        @forelse($statistics as $statistic)
                        <div class="col-md-3 col-sm-6 mb-4" data-statistic-id="{{ $statistic->id }}">
                            <div class="card border-left-primary h-100">
                                <div class="card-body">
                                    <div class="row no-gutters align-items-center">
                                        <div class="col mr-2">
                                            <div class="text-xs font-weight-bold text-primary text-uppercase mb-1">
                                                {{ $statistic->label }}
                                            </div>
                                            <div class="h5 mb-0 font-weight-bold text-gray-800">
                                                {{ $statistic->number }}
                                            </div>
                                            <div class="text-xs text-muted">
                                                {{ $statistic->description }}
                                            </div>
                                        </div>
                                        <div class="col-auto">
                                            <i class="{{ $statistic->icon ?? 'fas fa-chart-bar' }} fa-2x text-gray-300"></i>
                                        </div>
                                    </div>
                                    <div class="mt-3">
                                        <div class="btn-group btn-group-sm w-100">
                                            <button type="button" 
                                                    class="btn btn-info" 
                                                    onclick="editStatistic({{ $statistic->id }}, {{ json_encode($statistic) }})">
                                                <i class="fas fa-edit"></i>
                                            </button>
                                            <button type="button" 
                                                    class="btn btn-danger" 
                                                    onclick="deleteStatistic({{ $statistic->id }})">
                                                <i class="fas fa-trash"></i>
                                            </button>
                                            @if($statistic->is_active)
                                            <button type="button" 
                                                    class="btn btn-success" 
                                                    title="Active">
                                                <i class="fas fa-eye"></i>
                                            </button>
                                            @else
                                            <button type="button" 
                                                    class="btn btn-secondary" 
                                                    title="Inactive">
                                                <i class="fas fa-eye-slash"></i>
                                            </button>
                                            @endif
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        @empty
                        <div class="col-12">
                            <div class="alert alert-info text-center">
                                <h5>No Statistics Found</h5>
                                <p>Create your first statistic to display on the homepage.</p>
                                <button type="button" class="btn btn-primary" data-toggle="modal" data-target="#statisticModal">
                                    <i class="fas fa-plus"></i> Add First Statistic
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

<!-- Statistic Modal -->
<div class="modal fade" id="statisticModal" tabindex="-1" role="dialog" aria-labelledby="statisticModalLabel">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h4 class="modal-title" id="statisticModalLabel">Add Statistic</h4>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <form id="statisticForm">
                <div class="modal-body">
                    <input type="hidden" id="statistic_id" name="id">
                    
                    <div class="form-group">
                        <label for="statistic_title">Title *</label>
                        <input type="text" class="form-control" id="statistic_title" name="title" required>
                    </div>

                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="statistic_number">Number *</label>
                                <input type="text" class="form-control" id="statistic_number" name="number" required 
                                       placeholder="e.g., 50K+, 95%, 100+">
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="statistic_label">Label *</label>
                                <input type="text" class="form-control" id="statistic_label" name="label" required 
                                       placeholder="e.g., Happy Students">
                            </div>
                        </div>
                    </div>

                    <div class="form-group">
                        <label for="statistic_description">Description</label>
                        <input type="text" class="form-control" id="statistic_description" name="description" 
                               placeholder="e.g., Across Bangladesh">
                    </div>

                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="statistic_icon">Icon (Font Awesome class)</label>
                                <input type="text" class="form-control" id="statistic_icon" name="icon" 
                                       placeholder="e.g., fas fa-users">
                                <small class="text-muted">
                                    Visit <a href="https://fontawesome.com/icons" target="_blank">Font Awesome</a> for icon classes
                                </small>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="statistic_color">Color</label>
                                <input type="text" class="form-control" id="statistic_color" name="color" 
                                       placeholder="e.g., #007bff">
                            </div>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="statistic_sort_order">Sort Order</label>
                                <input type="number" class="form-control" id="statistic_sort_order" name="sort_order" 
                                       min="0" value="0">
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group mt-4">
                                <div class="custom-control custom-switch">
                                    <input type="checkbox" class="custom-control-input" id="statistic_is_active" name="is_active" checked>
                                    <label class="custom-control-label" for="statistic_is_active">Active</label>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-primary">
                        <i class="fas fa-save"></i> Save Statistic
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

document.getElementById('statisticForm').addEventListener('submit', function(e) {
    e.preventDefault();
    
    const formData = new FormData(this);
    
    // Ensure is_active is properly handled
    const isActiveCheckbox = document.getElementById('statistic_is_active');
    if (isActiveCheckbox.checked) {
        formData.set('is_active', '1');
    } else {
        formData.delete('is_active');
    }
    
    const submitBtn = this.querySelector('button[type="submit"]');
    const originalText = submitBtn.innerHTML;
    
    submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Saving...';
    submitBtn.disabled = true;

    fetch('{{ route("admin.homepage-content.store-statistic") }}', {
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
            
            $('#statisticModal').modal('hide');
            location.reload(); // Reload to update the statistics display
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
        alert('An error occurred while saving the statistic');
    })
    .finally(() => {
        submitBtn.innerHTML = originalText;
        submitBtn.disabled = false;
    });
});

function editStatistic(id, statistic) {
    isEditing = true;
    
    document.getElementById('statisticModalLabel').textContent = 'Edit Statistic';
    document.getElementById('statistic_id').value = id;
    document.getElementById('statistic_title').value = statistic.title;
    document.getElementById('statistic_number').value = statistic.number;
    document.getElementById('statistic_label').value = statistic.label;
    document.getElementById('statistic_description').value = statistic.description || '';
    document.getElementById('statistic_icon').value = statistic.icon || '';
    document.getElementById('statistic_color').value = statistic.color || '';
    document.getElementById('statistic_sort_order').value = statistic.sort_order;
    document.getElementById('statistic_is_active').checked = statistic.is_active;
    
    $('#statisticModal').modal('show');
}

function deleteStatistic(id) {
    if (confirm('Are you sure you want to delete this statistic?')) {
        fetch(`{{ route('admin.homepage-content.delete-statistic', '') }}/${id}`, {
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
                
                // Remove the statistic card from DOM
                document.querySelector(`[data-statistic-id="${id}"]`).remove();
                
                // Check if no statistics left
                if (document.querySelectorAll('[data-statistic-id]').length === 0) {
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
            alert('An error occurred while deleting the statistic');
        });
    }
}

// Reset modal when closing
$('#statisticModal').on('hidden.bs.modal', function () {
    if (!isEditing) {
        document.getElementById('statisticForm').reset();
        document.getElementById('statisticModalLabel').textContent = 'Add Statistic';
        document.getElementById('statistic_id').value = '';
        document.getElementById('statistic_is_active').checked = true;
    }
    isEditing = false;
});
</script>
@endpush