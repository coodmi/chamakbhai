@extends('backend.master')

@section('content')
<div class="container-fluid overflow-auto pt-2">
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h3 class="card-title">
                        Edit Section: {{ ucwords(str_replace('_', ' ', $sectionName)) }}
                    </h3>
                    <a href="{{ route('admin.homepage-content.index') }}" class="btn btn-sm btn-secondary">
                        <i class="fas fa-arrow-left"></i> Back to Overview
                    </a>
                </div>
                <div class="card-body">
                    <form action="{{ route('admin.homepage-content.update-section', $sectionName) }}" method="POST">
                        @csrf
                        @method('PUT')
                        
                        <div class="row">
                            <div class="col-md-8">
                                <!-- Basic Information -->
                                <div class="card">
                                    <div class="card-header">
                                        <h5 class="card-title mb-0">Basic Information</h5>
                                    </div>
                                    <div class="card-body">
                                        <div class="form-group">
                                            <label for="title">Section Title *</label>
                                            <input type="text" 
                                                   class="form-control @error('title') is-invalid @enderror" 
                                                   id="title" 
                                                   name="title" 
                                                   value="{{ old('title', $section->title) }}" 
                                                   required>
                                            @error('title')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                        </div>

                                        <div class="form-group">
                                            <label for="subtitle">Section Subtitle</label>
                                            <textarea class="form-control @error('subtitle') is-invalid @enderror" 
                                                      id="subtitle" 
                                                      name="subtitle" 
                                                      rows="3">{{ old('subtitle', $section->subtitle) }}</textarea>
                                            @error('subtitle')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                        </div>

                                        @if(in_array($sectionName, ['cta', 'newsletter']))
                                        <div class="form-group">
                                            <label for="description">Description</label>
                                            <textarea class="form-control @error('description') is-invalid @enderror" 
                                                      id="description" 
                                                      name="description" 
                                                      rows="4">{{ old('description', $section->description) }}</textarea>
                                            @error('description')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                        </div>
                                        @endif
                                    </div>
                                </div>

                                <!-- Section-Specific Settings -->
                                @if($sectionName === 'newsletter')
                                <div class="card">
                                    <div class="card-header">
                                        <h5 class="card-title mb-0">Newsletter Settings</h5>
                                    </div>
                                    <div class="card-body">
                                        <div class="form-group">
                                            <label>Newsletter Benefits</label>
                                            <div id="benefits-container">
                                                @php
                                                    $benefits = $section->content['benefits'] ?? [
                                                        'Weekly course updates',
                                                        'Exclusive discounts',
                                                        'Career tips & insights',
                                                        'Job opportunities'
                                                    ];
                                                @endphp
                                                @foreach($benefits as $index => $benefit)
                                                <div class="input-group mb-2">
                                                    <input type="text" 
                                                           class="form-control" 
                                                           name="benefits[]" 
                                                           value="{{ $benefit }}" 
                                                           placeholder="Benefit description">
                                                    <div class="input-group-append">
                                                        <button type="button" class="btn btn-danger btn-sm" onclick="removeBenefit(this)">
                                                            <i class="fas fa-trash"></i>
                                                        </button>
                                                    </div>
                                                </div>
                                                @endforeach
                                            </div>
                                            <button type="button" class="btn btn-sm btn-success" onclick="addBenefit()">
                                                <i class="fas fa-plus"></i> Add Benefit
                                            </button>
                                        </div>
                                    </div>
                                </div>
                                @endif

                                @if($sectionName === 'cta')
                                <div class="card">
                                    <div class="card-header">
                                        <h5 class="card-title mb-0">Call-to-Action Buttons</h5>
                                    </div>
                                    <div class="card-body">
                                        <div class="row">
                                            <div class="col-md-6">
                                                <div class="form-group">
                                                    <label>Primary Button Text</label>
                                                    <input type="text" 
                                                           class="form-control" 
                                                           name="primary_button_text" 
                                                           value="{{ old('primary_button_text', $section->content['primary_button_text'] ?? 'Browse All Courses') }}">
                                                </div>
                                            </div>
                                            <div class="col-md-6">
                                                <div class="form-group">
                                                    <label>Secondary Button Text</label>
                                                    <input type="text" 
                                                           class="form-control" 
                                                           name="secondary_button_text" 
                                                           value="{{ old('secondary_button_text', $section->content['secondary_button_text'] ?? 'Sign Up Free') }}">
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                @endif

                                <!-- Instructor Selection for Instructors Section -->
                                @if($sectionName === 'instructors')
                                <div class="card">
                                    <div class="card-header">
                                        <h5 class="card-title mb-0">Featured Instructors</h5>
                                    </div>
                                    <div class="card-body">
                                        <!-- Hidden input for content - always present -->
                                        <input type="hidden" id="instructor-content" name="content" value="{{ json_encode($section->content ?? []) }}">
                                        
                                        <div class="form-group">
                                            <label>Select Featured Instructors</label>
                                            <div class="row">
                                                @php
                                                    $allInstructors = \App\Models\Trainer::where('is_active', 1)->get();
                                                    $selectedInstructors = $section->content['featured_instructors'] ?? [];
                                                    // Ensure selected instructors are integers for comparison
                                                    $selectedInstructors = array_map('intval', $selectedInstructors);
                                                    
                                                    // Handle old input (after validation errors)
                                                    $oldInstructors = old('featured_instructors', []);
                                                    if (!empty($oldInstructors)) {
                                                        $selectedInstructors = array_map('intval', $oldInstructors);
                                                    }
                                                @endphp
                                                @foreach($allInstructors as $instructor)
                                                <div class="col-md-6 mb-2">
                                                    <div class="form-check">
                                                        <input type="checkbox" 
                                                               class="form-check-input instructor-checkbox" 
                                                               id="instructor_{{ $instructor->id }}" 
                                                               name="featured_instructors[]" 
                                                               value="{{ $instructor->id }}"
                                                               onchange="updateInstructorContent()"
                                                               {{ in_array((int)$instructor->id, $selectedInstructors) ? 'checked' : '' }}>
                                                        <label class="form-check-label" for="instructor_{{ $instructor->id }}">
                                                            {{ $instructor->name ?? $instructor->first_name . ' ' . $instructor->last_name }}
                                                        </label>
                                                    </div>
                                                </div>
                                                @endforeach
                                            </div>
                                        </div>
                                        <small class="text-muted">Select which instructors to feature on the homepage. If none are selected, the top 3 instructors by course count will be shown.</small>
                                    </div>
                                </div>
                                @endif
                            </div>
                            
                            <div class="col-md-4">
                                <!-- Status and Settings -->
                                <div class="card">
                                    <div class="card-header">
                                        <h5 class="card-title mb-0">Section Settings</h5>
                                    </div>
                                    <div class="card-body">
                                        <div class="form-group">
                                            <!-- Hidden input ensures a value is always sent -->
                                            <input type="hidden" name="is_active" value="0">
                                            <div class="custom-control custom-switch">
                                                <input type="checkbox" 
                                                       class="custom-control-input" 
                                                       id="is_active" 
                                                       name="is_active"
                                                       value="1"
                                                       {{ old('is_active', $section->is_active) ? 'checked' : '' }}>
                                                <label class="custom-control-label" for="is_active">
                                                    Active Section
                                                </label>
                                            </div>
                                            <small class="text-muted">Toggle to show/hide this section on the homepage</small>
                                        </div>

                                        <div class="form-group">
                                            <label>Sort Order</label>
                                            <input type="number" 
                                                   class="form-control" 
                                                   name="sort_order" 
                                                   value="{{ old('sort_order', $section->sort_order) }}" 
                                                   min="0">
                                            <small class="text-muted">Lower numbers appear first</small>
                                        </div>
                                    </div>
                                </div>

                                <!-- Quick Links -->
                                <div class="card">
                                    <div class="card-header">
                                        <h5 class="card-title mb-0">Quick Links</h5>
                                    </div>
                                    <div class="card-body">
                                        @if($sectionName === 'why_choose_us')
                                        <a href="{{ route('admin.homepage-content.features', $sectionName) }}" 
                                           class="btn btn-info btn-block mb-2">
                                            <i class="fas fa-list"></i> Manage Features
                                        </a>
                                        @endif
                                        
                                        <a href="{{ route('admin.homepage-content.statistics') }}" 
                                           class="btn btn-primary btn-block mb-2">
                                            <i class="fas fa-chart-bar"></i> Manage Statistics
                                        </a>
                                        
                                        <button type="button" class="btn btn-warning btn-block" onclick="clearCache()">
                                            <i class="fas fa-sync"></i> Clear Cache
                                        </button>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="row mt-3">
                            <div class="col-12">
                                <div class="form-group">
                                    <button type="submit" class="btn btn-primary">
                                        <i class="fas fa-save"></i> Save Changes
                                    </button>
                                    <a href="{{ route('admin.homepage-content.index') }}" class="btn btn-secondary">
                                        Cancel
                                    </a>
                                </div>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('script')
<script>
function addBenefit() {
    const container = document.getElementById('benefits-container');
    const div = document.createElement('div');
    div.className = 'input-group mb-2';
    div.innerHTML = `
        <input type="text" class="form-control" name="benefits[]" placeholder="Benefit description">
        <div class="input-group-append">
            <button type="button" class="btn btn-danger btn-sm" onclick="removeBenefit(this)">
                <i class="fas fa-trash"></i>
            </button>
        </div>
    `;
    container.appendChild(div);
}

function removeBenefit(button) {
    button.closest('.input-group').remove();
}

function clearCache() {
    fetch('{{ route("admin.homepage-content.clear-cache") }}', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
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
        }
    })
    .catch(error => console.error('Error:', error));
}

// Function to update instructor content whenever checkboxes change
function updateInstructorContent() {
    const selectedInstructors = [];
    const checkboxes = document.querySelectorAll('.instructor-checkbox:checked');
    
    checkboxes.forEach(checkbox => {
        const instructorId = parseInt(checkbox.value);
        selectedInstructors.push(instructorId);
    });
    
    // Update the hidden content input
    const contentInput = document.getElementById('instructor-content');
    if (contentInput) {
        const contentData = {
            featured_instructors: selectedInstructors
        };
        contentInput.value = JSON.stringify(contentData);
    }
}

// Initialize on page load
document.addEventListener('DOMContentLoaded', function() {
    if (document.querySelector('.instructor-checkbox')) {
        updateInstructorContent();
    }
});

// Handle form submission to build content JSON
document.querySelector('form').addEventListener('submit', function(e) {
    const sectionName = '{{ $sectionName }}';
    
    @if($sectionName === 'newsletter')
    const benefits = [];
    document.querySelectorAll('input[name="benefits[]"]').forEach(input => {
        if (input.value.trim()) {
            benefits.push(input.value.trim());
        }
    });
    
    const contentInput = document.createElement('input');
    contentInput.type = 'hidden';
    contentInput.name = 'content';
    contentInput.value = JSON.stringify({ benefits: benefits });
    this.appendChild(contentInput);
    @endif

    @if($sectionName === 'cta')
    const primaryBtnText = document.querySelector('input[name="primary_button_text"]').value;
    const secondaryBtnText = document.querySelector('input[name="secondary_button_text"]').value;
    
    const contentInput = document.createElement('input');
    contentInput.type = 'hidden';
    contentInput.name = 'content';
    contentInput.value = JSON.stringify({
        primary_button_text: primaryBtnText,
        secondary_button_text: secondaryBtnText
    });
    this.appendChild(contentInput);
    @endif

    @if($sectionName === 'instructors')
    // For instructors, ensure content is up to date
    updateInstructorContent();
    @endif
});
</script>
@endpush