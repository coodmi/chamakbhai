@extends('backend.master')
@section('content')
<div class="container-fluid overflow-auto pt-2">
    <div class="card">
        <div class="card-header d-flex justify-content-between align-items-center">
            <h5 class="mb-0">Create Landing Page</h5>
            <a href="{{ route('admin.landing-pages.index') }}" class="btn btn-secondary btn-sm">
                <i class="fas fa-arrow-left"></i> Back
            </a>
        </div>
        <div class="card-body">
            <form action="{{ route('admin.landing-pages.store') }}" method="POST" enctype="multipart/form-data">
                @csrf
                <div class="row">
                    <div class="col-md-6">
                        <div class="form-group">
                            <label>Course <span class="text-danger">*</span></label>
                            <select name="course_id" class="form-control" required>
                                <option value="">Select Course</option>
                                @foreach($courses as $course)
                                    <option value="{{ $course->id }}" {{ old('course_id') == $course->id ? 'selected' : '' }}>{{ $course->title }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="form-group">
                            <label>Page Slug/URL</label>
                            <input type="text" name="slug" class="form-control" placeholder="e.g. course-name" value="{{ old('slug') }}">
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="form-group">
                            <label>Custom Page Title</label>
                            <input type="text" name="custom_title" class="form-control" value="{{ old('custom_title') }}">
                        </div>
                    </div>
                    <div class="col-md-12">
                        <div class="form-group">
                            <label>Custom Description / Marketing Copy</label>
                            <textarea name="custom_description" rows="5" class="form-control">{{ old('custom_description') }}</textarea>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="form-group">
                            <label>Custom Thumbnail</label>
                            <input type="file" name="custom_thumbnail" class="form-control" accept="image/*">
                            <small class="text-muted">Upload a custom thumbnail for this landing page. If not provided, the course image will be used.</small>
                        </div>
                    </div>
                    <div class="col-md-12">
                        <label>Key Highlights/Benefits</label>
                        <div id="highlights-wrapper">
                            @for($i=0; $i<4; $i++)
                                <div class="input-group mb-2">
                                    <input type="text" name="highlights[]" class="form-control" placeholder="Add a highlight" value="{{ old('highlights.'.$i) }}">
                                    <div class="input-group-append">
                                        <button type="button" class="btn btn-danger btn-sm" onclick="removeHighlight(this)" {{ $i < 1 ? 'style=display:none;' : '' }}>
                                            <i class="fas fa-trash"></i>
                                        </button>
                                    </div>
                                </div>
                            @endfor
                        </div>
                        <button type="button" class="btn btn-success btn-sm mt-2" onclick="addHighlight()">
                            <i class="fas fa-plus"></i> Add Highlight
                        </button>
                    </div>
                    <div class="col-md-4">
                        <div class="form-group">
                            <label>CTA Button Text</label>
                            <input type="text" name="cta_text" class="form-control" value="{{ old('cta_text','Get Started Now') }}">
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="form-group">
                            <label>CTA URL (optional)</label>
                            <input type="url" name="cta_url" class="form-control" placeholder="https://..." value="{{ old('cta_url') }}">
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="form-group">
                            <label>Redirect After Submit (optional)</label>
                            <input type="url" name="redirect_url" class="form-control" placeholder="Thank you page URL" value="{{ old('redirect_url') }}">
                        </div>
                    </div>
                    <div class="col-md-12">
                        <div class="alert alert-info">
                            <i class="fas fa-info-circle"></i> <strong>Note:</strong> After creating the landing page, you can edit it to customize all sections including hero content, benefits, testimonials, FAQ, and more.
                        </div>
                    </div>
                    <div class="col-md-12">
                        <div class="form-check">
                            <input class="form-check-input" type="checkbox" name="is_active" id="is_active" value="1" {{ old('is_active', true) ? 'checked' : '' }}>
                            <label class="form-check-label" for="is_active"> Active </label>
                        </div>
                    </div>
                </div>

                <!-- Lead Form Customization -->
                <div class="card mt-4">
                    <div class="card-header">
                        <h6 class="mb-0">Lead Form Customization</h6>
                    </div>
                    <div class="card-body">
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label>Lead Form Badge Text</label>
                                    <input type="text" name="lead_form_badge" class="form-control" value="{{ old('lead_form_badge') }}" placeholder="e.g. Limited Time Offer">
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label>Lead Form Title</label>
                                    <input type="text" name="lead_form_title" class="form-control" value="{{ old('lead_form_title') }}" placeholder="e.g. Get Course Details">
                                </div>
                            </div>
                            <div class="col-md-12">
                                <div class="form-group">
                                    <label>Lead Form Subtitle</label>
                                    <textarea name="lead_form_subtitle" rows="2" class="form-control" placeholder="Enter your details for personalized guidance">{{ old('lead_form_subtitle') }}</textarea>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Mobile Bottom Bar Customization -->
                <div class="card mt-4">
                    <div class="card-header">
                        <h6 class="mb-0">Mobile Bottom Bar Customization</h6>
                    </div>
                    <div class="card-body">
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label>Custom Text (replaces course title)</label>
                                    <input type="text" name="mobile_bar_custom_text" class="form-control" value="{{ old('mobile_bar_custom_text') }}" placeholder="e.g. Transform Your Career Today!">
                                    <small class="text-muted">Leave empty to use course title</small>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label>Button Text</label>
                                    <input type="text" name="mobile_bar_button_text" class="form-control" value="{{ old('mobile_bar_button_text') }}" placeholder="e.g. Get Started">
                                    <small class="text-muted">Leave empty to use default "Get Started"</small>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-check">
                                    <input class="form-check-input" type="checkbox" name="mobile_bar_show_price" id="mobile_bar_show_price" value="1" {{ old('mobile_bar_show_price', true) ? 'checked' : '' }}>
                                    <label class="form-check-label" for="mobile_bar_show_price">Show Price in Mobile Bar</label>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label>Price Format Text</label>
                                    <input type="text" name="mobile_bar_price_format" class="form-control" value="{{ old('mobile_bar_price_format') }}" placeholder="e.g. Starting at ৳{price}">
                                    <small class="text-muted">Use {price} placeholder for the actual price</small>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <button class="btn btn-primary mt-3">Save</button>
            </form>
        </div>
    </div>
</div>
@endsection

@push('script')
<script>
function addHighlight() {
    const container = document.getElementById('highlights-wrapper');
    const div = document.createElement('div');
    div.className = 'input-group mb-2';
    div.innerHTML = `
        <input type="text" name="highlights[]" class="form-control" placeholder="Add a highlight">
        <div class="input-group-append">
            <button type="button" class="btn btn-danger btn-sm" onclick="removeHighlight(this)">
                <i class="fas fa-trash"></i>
            </button>
        </div>
    `;
    container.appendChild(div);
}

function removeHighlight(button) {
    const container = document.getElementById('highlights-wrapper');
    const items = container.querySelectorAll('.input-group');
    if (items.length > 1) {
        button.closest('.input-group').remove();
        
        // Hide delete button for first item if only one remains
        const remainingItems = container.querySelectorAll('.input-group');
        if (remainingItems.length === 1) {
            const firstDeleteBtn = remainingItems[0].querySelector('.btn-danger');
            if (firstDeleteBtn) firstDeleteBtn.style.display = 'none';
        }
    }
}

// Show/hide delete buttons based on item count
document.addEventListener('DOMContentLoaded', function() {
    const container = document.getElementById('highlights-wrapper');
    const items = container.querySelectorAll('.input-group');
    
    if (items.length <= 1) {
        items.forEach(item => {
            const deleteBtn = item.querySelector('.btn-danger');
            if (deleteBtn) deleteBtn.style.display = 'none';
        });
    } else {
        items.forEach(item => {
            const deleteBtn = item.querySelector('.btn-danger');
            if (deleteBtn) deleteBtn.style.display = 'inline-block';
        });
    }
});
</script>
@endpush

