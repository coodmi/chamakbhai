@extends('backend.master')

@section('content')
<div class="container-fluid overflow-auto pt-2">
    <div class="card">
        <div class="card-header d-flex justify-content-between align-items-center">
            <h5 class="mb-0">Edit Success Story</h5>
            <div class="btn-group">
                <a href="{{ route('admin.success-stories.index') }}" class="btn btn-secondary btn-sm">
                    <i class="fas fa-arrow-left"></i> Back to List
                </a>
                <a href="{{ route('admin.success-stories.show', $successStory) }}" class="btn btn-info btn-sm">
                    <i class="fas fa-eye"></i> View
                </a>
            </div>
        </div>
        <div class="card-body">
            <form action="{{ route('admin.success-stories.update', $successStory) }}" method="POST" enctype="multipart/form-data">
                @csrf
                @method('PUT')
                
                <div class="row">
                    <!-- Student Information -->
                    <div class="col-md-6">
                        <div class="form-group">
                            <label for="student_name">Student Name <span class="text-danger">*</span></label>
                            <input type="text" class="form-control @error('student_name') is-invalid @enderror" 
                                   id="student_name" name="student_name" value="{{ old('student_name', $successStory->student_name) }}" required>
                            @error('student_name')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                    
                    <div class="col-md-6">
                        <label for="student_email">Student Email</label>
                        <input type="email" class="form-control @error('student_email') is-invalid @enderror" 
                               id="student_email" name="student_email" value="{{ old('student_email', $successStory->student_email) }}">
                        @error('student_email')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>

                <div class="row">
                    <div class="col-md-4">
                        <div class="form-group">
                            <label for="designation">Current Designation</label>
                            <input type="text" class="form-control @error('designation') is-invalid @enderror" 
                                   id="designation" name="designation" value="{{ old('designation', $successStory->designation) }}">
                            @error('designation')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                    
                    <div class="col-md-4">
                        <div class="form-group">
                            <label for="company">Company</label>
                            <input type="text" class="form-control @error('company') is-invalid @enderror" 
                                   id="company" name="company" value="{{ old('company', $successStory->company) }}">
                            @error('company')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                    
                    <div class="col-md-4">
                        <div class="form-group">
                            <label for="location">Location</label>
                            <input type="text" class="form-control @error('location') is-invalid @enderror" 
                                   id="location" name="location" value="{{ old('location', $successStory->location) }}">
                            @error('location')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                </div>

                <!-- Course Information -->
                <div class="row">
                    <div class="col-md-6">
                        <div class="form-group">
                            <label for="course_id">Course</label>
                            <select class="form-control @error('course_id') is-invalid @enderror" id="course_id" name="course_id">
                                <option value="">Select Course</option>
                                @foreach($courses as $course)
                                    <option value="{{ $course->id }}" 
                                        {{ old('course_id', $successStory->course_id) == $course->id ? 'selected' : '' }}>
                                        {{ $course->title }}
                                    </option>
                                @endforeach
                            </select>
                            @error('course_id')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                    
                    <div class="col-md-6">
                        <div class="form-group">
                            <label for="program_completed">Program Completed (if not course)</label>
                            <input type="text" class="form-control @error('program_completed') is-invalid @enderror" 
                                   id="program_completed" name="program_completed" value="{{ old('program_completed', $successStory->program_completed) }}">
                            @error('program_completed')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                </div>

                <div class="row">
                    <div class="col-md-4">
                        <div class="form-group">
                            <label for="completion_date">Completion Date</label>
                            <input type="date" class="form-control @error('completion_date') is-invalid @enderror" 
                                   id="completion_date" name="completion_date" 
                                   value="{{ old('completion_date', $successStory->completion_date ? $successStory->completion_date->format('Y-m-d') : '') }}">
                            @error('completion_date')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                    
                    <div class="col-md-4">
                        <div class="form-group">
                            <label for="category">Category <span class="text-danger">*</span></label>
                            <select class="form-control @error('category') is-invalid @enderror" id="category" name="category" required>
                                <option value="">Select Category</option>
                                @foreach($categories as $key => $label)
                                    <option value="{{ $key }}" 
                                        {{ old('category', $successStory->category) == $key ? 'selected' : '' }}>
                                        {{ $label }}
                                    </option>
                                @endforeach
                            </select>
                            @error('category')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                    
                    <div class="col-md-4">
                        <div class="form-group">
                            <label for="content_type">Content Type <span class="text-danger">*</span></label>
                            <select class="form-control @error('content_type') is-invalid @enderror" id="content_type" name="content_type" required>
                                @foreach($contentTypes as $key => $label)
                                    <option value="{{ $key }}" 
                                        {{ old('content_type', $successStory->content_type) == $key ? 'selected' : '' }}>
                                        {{ $label }}
                                    </option>
                                @endforeach
                            </select>
                            @error('content_type')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                </div>

                <!-- Testimonial Content -->
                <div class="form-group">
                    <label for="testimonial_content">Testimonial Content <span class="text-danger">*</span></label>
                    <textarea class="form-control @error('testimonial_content') is-invalid @enderror"
                              id="testimonial_content" name="testimonial_content" rows="6" required>{{ old('testimonial_content', $successStory->testimonial_content) }}</textarea>
                    @error('testimonial_content')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <!-- Rating -->
                <div class="form-group">
                    <label for="rating">Rating (1-5) <span class="text-danger">*</span></label>
                    <select class="form-control @error('rating') is-invalid @enderror" id="rating" name="rating" required>
                        <option value="">Select Rating</option>
                        <option value="5.0" {{ old('rating', $successStory->rating) == '5.0' ? 'selected' : '' }}>5.0 - Excellent</option>
                        <option value="4.9" {{ old('rating', $successStory->rating) == '4.9' ? 'selected' : '' }}>4.9 - Outstanding</option>
                        <option value="4.8" {{ old('rating', $successStory->rating) == '4.8' ? 'selected' : '' }}>4.8 - Very Good</option>
                        <option value="4.7" {{ old('rating', $successStory->rating) == '4.7' ? 'selected' : '' }}>4.7 - Very Good</option>
                        <option value="4.6" {{ old('rating', $successStory->rating) == '4.6' ? 'selected' : '' }}>4.6 - Good</option>
                        <option value="4.5" {{ old('rating', $successStory->rating) == '4.5' ? 'selected' : '' }}>4.5 - Good</option>
                        <option value="4.0" {{ old('rating', $successStory->rating) == '4.0' ? 'selected' : '' }}>4.0 - Good</option>
                        <option value="3.5" {{ old('rating', $successStory->rating) == '3.5' ? 'selected' : '' }}>3.5 - Average</option>
                        <option value="3.0" {{ old('rating', $successStory->rating) == '3.0' ? 'selected' : '' }}>3.0 - Average</option>
                    </select>
                    @error('rating')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <!-- Current Media Files Display -->
                <div class="row">
                    <div class="col-md-6">
                        <div class="form-group">
                            <label>Current Profile Photo</label>
                            @if($successStory->profile_photo)
                                <div class="mb-2">
                                    <img src="{{ $successStory->profile_photo }}" alt="Current Photo" 
                                         class="img-thumbnail" style="width: 150px; height: 150px; object-fit: cover;">
                                </div>
                            @else
                                <div class="mb-2 text-muted">No photo uploaded</div>
                            @endif
                            <label for="profile_photo">Update Profile Photo</label>
                            <input type="file" class="form-control-file @error('profile_photo') is-invalid @enderror" 
                                   id="profile_photo" name="profile_photo" accept="image/*">
                            @error('profile_photo')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                    
                    <div class="col-md-12">
                        <div class="form-group">
                            <label>Current Additional Images</label>
                            @if($successStory->images && count($successStory->images) > 0)
                                <div class="current-images-container mb-3">
                                    <div class="row" id="currentImagesGrid">
                                        @foreach($successStory->images as $index => $image)
                                            <div class="col-md-3 mb-3 image-item" data-index="{{ $index }}">
                                                <div class="image-card border rounded p-2">
                                                    <div class="image-preview position-relative">
                                                        <img src="{{ $image }}" alt="Gallery Image {{ $index + 1 }}" 
                                                             class="img-thumbnail w-100" style="height: 150px; object-fit: cover;">
                                                        <button type="button" class="btn btn-danger btn-sm position-absolute" 
                                                                style="top: 5px; right: 5px;" 
                                                                onclick="removeImage({{ $index }})">
                                                            <i class="fas fa-times"></i>
                                                        </button>
                                                    </div>
                                                    <div class="mt-2">
                                                        <input type="text" class="form-control form-control-sm mb-1" 
                                                               name="image_titles[{{ $index }}]" 
                                                               placeholder="Image title"
                                                               value="{{ $successStory->image_metadata[$index]['title'] ?? '' }}">
                                                        <input type="text" class="form-control form-control-sm" 
                                                               name="image_alt_texts[{{ $index }}]" 
                                                               placeholder="Alt text"
                                                               value="{{ $successStory->image_metadata[$index]['alt_text'] ?? '' }}">
                                                        <input type="hidden" name="image_orders[{{ $index }}]" value="{{ $index }}">
                                                    </div>
                                                </div>
                                            </div>
                                        @endforeach
                                    </div>
                                    <small class="text-muted">You can drag images to reorder them</small>
                                </div>
                            @else
                                <div class="mb-2 text-muted">No additional images uploaded</div>
                            @endif
                            
                            <label for="new_images">Add New Images</label>
                            <input type="file" class="form-control-file @error('new_images.*') is-invalid @enderror" 
                                   id="new_images" name="new_images[]" accept="image/*" multiple>
                            <small class="form-text text-muted">Select multiple images to add to existing ones. Supported formats: JPEG, PNG, JPG, GIF (Max 2MB each)</small>
                            @error('new_images.*')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                            
                            <!-- Preview area for new images -->
                            <div id="newImagesPreview" class="mt-3" style="display: none;">
                                <h6>New Images Preview:</h6>
                                <div class="row" id="newImagesGrid"></div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Video Information -->
                <div class="row" id="videoSection">
                    <div class="col-md-8">
                        <div class="form-group">
                            <label for="video_url">Video URL</label>
                            <input type="url" class="form-control @error('video_url') is-invalid @enderror" 
                                   id="video_url" name="video_url" value="{{ old('video_url', $successStory->video_url) }}" 
                                   placeholder="https://www.youtube.com/watch?v=... or https://vimeo.com/...">
                            @error('video_url')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                    
                    <div class="col-md-4">
                        <div class="form-group">
                            <label for="video_platform">Video Platform</label>
                            <select class="form-control @error('video_platform') is-invalid @enderror" id="video_platform" name="video_platform">
                                <option value="">Auto Detect</option>
                                @foreach($videoPlatforms as $key => $label)
                                    <option value="{{ $key }}" 
                                        {{ old('video_platform', $successStory->video_platform) == $key ? 'selected' : '' }}>
                                        {{ $label }}
                                    </option>
                                @endforeach
                            </select>
                            @error('video_platform')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                </div>

                <!-- Career Information -->
                <div class="row">
                    <div class="col-md-6">
                        <div class="form-group">
                            <label for="previous_role">Previous Role</label>
                            <input type="text" class="form-control @error('previous_role') is-invalid @enderror" 
                                   id="previous_role" name="previous_role" value="{{ old('previous_role', $successStory->previous_role) }}">
                            @error('previous_role')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                    
                    <div class="col-md-6">
                        <div class="form-group">
                            <label for="current_role">Current Role</label>
                            <input type="text" class="form-control @error('current_role') is-invalid @enderror" 
                                   id="current_role" name="current_role" value="{{ old('current_role', $successStory->current_role) }}">
                            @error('current_role')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                </div>

                <div class="row">
                    <div class="col-md-6">
                        <div class="form-group">
                            <label for="salary_increase_percentage">Salary Increase (%)</label>
                            <input type="number" step="0.01" class="form-control @error('salary_increase_percentage') is-invalid @enderror" 
                                   id="salary_increase_percentage" name="salary_increase_percentage" 
                                   value="{{ old('salary_increase_percentage', $successStory->salary_increase_percentage) }}">
                            @error('salary_increase_percentage')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                    
                    <div class="col-md-6">
                        <div class="form-group">
                            <label for="career_change_months">Time to Career Change (Months)</label>
                            <input type="number" class="form-control @error('career_change_months') is-invalid @enderror" 
                                   id="career_change_months" name="career_change_months" 
                                   value="{{ old('career_change_months', $successStory->career_change_months) }}">
                            @error('career_change_months')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                </div>

                <!-- Skills and Achievements -->
                <div class="row">
                    <div class="col-md-6">
                        <div class="form-group">
                            <label for="skills_gained">Skills Gained (comma separated)</label>
                            <textarea class="form-control @error('skills_gained') is-invalid @enderror" 
                                      id="skills_gained" name="skills_gained" rows="3" 
                                      placeholder="React, Node.js, MongoDB, Express.js">{{ old('skills_gained', $successStory->skills_gained ? implode(', ', $successStory->skills_gained) : '') }}</textarea>
                            @error('skills_gained')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                    
                    <div class="col-md-6">
                        <div class="form-group">
                            <label for="achievements">Key Achievements (comma separated)</label>
                            <textarea class="form-control @error('achievements') is-invalid @enderror" 
                                      id="achievements" name="achievements" rows="3" 
                                      placeholder="Built 5+ applications, Led team of 3, Increased revenue by 25%">{{ old('achievements', $successStory->achievements ? implode(', ', $successStory->achievements) : '') }}</textarea>
                            @error('achievements')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                </div>

                <!-- Display Settings -->
                <div class="row">
                    <div class="col-md-4">
                        <div class="form-group">
                            <label for="display_order">Display Order</label>
                            <input type="number" class="form-control @error('display_order') is-invalid @enderror" 
                                   id="display_order" name="display_order" value="{{ old('display_order', $successStory->display_order) }}">
                            @error('display_order')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                    
                    <div class="col-md-4">
                        <div class="form-group">
                            <div class="form-check">
                                <input type="checkbox" class="form-check-input" id="is_featured" name="is_featured" value="1" 
                                       {{ old('is_featured', $successStory->is_featured) ? 'checked' : '' }}>
                                <label class="form-check-label" for="is_featured">
                                    Featured Story
                                </label>
                            </div>
                        </div>
                    </div>
                    
                    <div class="col-md-4">
                        <div class="form-group">
                            <div class="form-check">
                                <input type="checkbox" class="form-check-input" id="is_published" name="is_published" value="1" 
                                       {{ old('is_published', $successStory->is_published) ? 'checked' : '' }}>
                                <label class="form-check-label" for="is_published">
                                    Published
                                </label>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- SEO Fields -->
                <div class="row">
                    <div class="col-md-6">
                        <div class="form-group">
                            <label for="slug">Slug</label>
                            <input type="text" class="form-control @error('slug') is-invalid @enderror" 
                                   id="slug" name="slug" value="{{ old('slug', $successStory->slug) }}">
                            @error('slug')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                    
                    <div class="col-md-6">
                        <div class="form-group">
                            <label for="meta_title">Meta Title</label>
                            <input type="text" class="form-control @error('meta_title') is-invalid @enderror" 
                                   id="meta_title" name="meta_title" value="{{ old('meta_title', $successStory->meta_title) }}">
                            @error('meta_title')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                </div>

                <div class="form-group">
                    <label for="meta_description">Meta Description</label>
                    <textarea class="form-control @error('meta_description') is-invalid @enderror" 
                              id="meta_description" name="meta_description" rows="3">{{ old('meta_description', $successStory->meta_description) }}</textarea>
                    @error('meta_description')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="form-group">
                    <button type="submit" class="btn btn-primary">
                        <i class="fas fa-save"></i> Update Success Story
                    </button>
                    <a href="{{ route('admin.success-stories.show', $successStory) }}" class="btn btn-info">
                        <i class="fas fa-eye"></i> View
                    </a>
                    <a href="{{ route('admin.success-stories.index') }}" class="btn btn-secondary">
                        <i class="fas fa-times"></i> Cancel
                    </a>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection

@push('script')
<script src="https://cdn.jsdelivr.net/npm/sortablejs@latest/Sortable.min.js"></script>
<script>
$(document).ready(function() {
    // Show/hide video section based on content type
    function toggleVideoSection() {
        const contentType = $('#content_type').val();
        if (contentType === 'video' || contentType === 'mixed') {
            $('#videoSection').show();
        } else {
            $('#videoSection').hide();
        }
    }

    // Initial call
    toggleVideoSection();

    // On content type change
    $('#content_type').change(function() {
        toggleVideoSection();
    });

    // Auto-generate slug from student name (only if slug is empty)
    $('#student_name').on('input', function() {
        const currentSlug = $('#slug').val();
        if (!currentSlug) {
            const name = $(this).val();
            const slug = name.toLowerCase()
                .replace(/[^a-z0-9\s-]/g, '')
                .replace(/\s+/g, '-')
                .replace(/-+/g, '-')
                .trim('-');
            $('#slug').val(slug);
        }
    });

    // Initialize sortable for existing images
    if (document.getElementById('currentImagesGrid')) {
        new Sortable(document.getElementById('currentImagesGrid'), {
            animation: 150,
            ghostClass: 'sortable-ghost',
            onEnd: function (evt) {
                updateImageOrder();
            }
        });
    }

    // Handle new images preview
    $('#new_images').on('change', function() {
        const files = this.files;
        const preview = $('#newImagesPreview');
        const grid = $('#newImagesGrid');
        
        grid.empty();
        
        if (files.length > 0) {
            preview.show();
            
            Array.from(files).forEach((file, index) => {
                if (file.type.startsWith('image/')) {
                    const reader = new FileReader();
                    reader.onload = function(e) {
                        const imageCard = `
                            <div class="col-md-3 mb-3">
                                <div class="image-card border rounded p-2">
                                    <div class="image-preview">
                                        <img src="${e.target.result}" alt="New Image ${index + 1}" 
                                             class="img-thumbnail w-100" style="height: 150px; object-fit: cover;">
                                    </div>
                                    <div class="mt-2">
                                        <input type="text" class="form-control form-control-sm mb-1" 
                                               name="new_image_titles[${index}]" placeholder="Image title">
                                        <input type="text" class="form-control form-control-sm" 
                                               name="new_image_alt_texts[${index}]" placeholder="Alt text">
                                    </div>
                                </div>
                            </div>
                        `;
                        grid.append(imageCard);
                    };
                    reader.readAsDataURL(file);
                }
            });
        } else {
            preview.hide();
        }
    });
});

// Function to remove existing image
function removeImage(index) {
    if (confirm('Are you sure you want to remove this image?')) {
        // Add hidden input to mark for deletion
        $('<input>').attr({
            type: 'hidden',
            name: 'remove_images[]',
            value: index
        }).appendTo('form');
        
        // Hide the image item
        $(`.image-item[data-index="${index}"]`).fadeOut(300, function() {
            $(this).remove();
        });
    }
}

// Function to update image order
function updateImageOrder() {
    $('#currentImagesGrid .image-item').each(function(newIndex) {
        const oldIndex = $(this).data('index');
        $(this).find('input[name^="image_orders"]').attr('name', `image_orders[${oldIndex}]`).val(newIndex);
    });
}

// Add some CSS for sortable
$('head').append(`
<style>
.sortable-ghost {
    opacity: 0.4;
}
.image-card {
    transition: all 0.3s ease;
}
.image-card:hover {
    box-shadow: 0 4px 8px rgba(0,0,0,0.1);
}
.image-item {
    cursor: move;
}
</style>
`);
</script>
@endpush