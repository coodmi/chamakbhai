@extends('backend.master')
@section('content')
<div class="container-fluid overflow-auto pt-2">
    <div class="card">
        <div class="card-header d-flex justify-content-between align-items-center">
            <h5 class="mb-0">Edit Landing Page</h5>
            <div>
                <a href="{{ url('/landing/'.$page->slug) }}" target="_blank" class="btn btn-info btn-sm">
                    <i class="fas fa-eye"></i> Preview
                </a>
                <a href="{{ route('admin.landing-pages.index') }}" class="btn btn-secondary btn-sm">
                    <i class="fas fa-arrow-left"></i> Back
                </a>
            </div>
        </div>
        <div class="card-body">
            <form action="{{ route('admin.landing-pages.update', $page) }}" method="POST" enctype="multipart/form-data">
                @csrf
                @method('POST')

                <!-- Navigation Tabs -->
                <ul class="nav nav-tabs" id="landingPageTabs" role="tablist">
                    <li class="nav-item" role="presentation">
                        <a class="nav-link active" id="basic-tab" data-toggle="tab" href="#basic" role="tab">Basic Settings</a>
                    </li>
                    <li class="nav-item" role="presentation">
                        <a class="nav-link" id="hero-tab" data-toggle="tab" href="#hero" role="tab">Hero Section</a>
                    </li>
                    <li class="nav-item" role="presentation">
                        <a class="nav-link" id="lead-form-tab" data-toggle="tab" href="#lead-form" role="tab">Lead Form</a>
                    </li>
                    <li class="nav-item" role="presentation">
                        <a class="nav-link" id="benefits-tab" data-toggle="tab" href="#benefits" role="tab">Benefits</a>
                    </li>
                    <li class="nav-item" role="presentation">
                        <a class="nav-link" id="testimonials-tab" data-toggle="tab" href="#testimonials" role="tab">Testimonials</a>
                    </li>
                    <li class="nav-item" role="presentation">
                        <a class="nav-link" id="instructor-tab" data-toggle="tab" href="#instructor" role="tab">Instructor</a>
                    </li>
                    <li class="nav-item" role="presentation">
                        <a class="nav-link" id="faq-tab" data-toggle="tab" href="#faq" role="tab">FAQ</a>
                    </li>
                    <li class="nav-item" role="presentation">
                        <a class="nav-link" id="cta-tab" data-toggle="tab" href="#cta" role="tab">Final CTA</a>
                    </li>
                    <li class="nav-item" role="presentation">
                        <a class="nav-link" id="mobile-tab" data-toggle="tab" href="#mobile" role="tab">Mobile Bar</a>
                    </li>
                </ul>

                <div class="tab-content mt-4" id="landingPageTabsContent">
                    <!-- Basic Settings Tab -->
                    <div class="tab-pane fade show active" id="basic" role="tabpanel">
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label>Course <span class="text-danger">*</span></label>
                                    <select name="course_id" class="form-control" required>
                                        @foreach($courses as $course)
                                            <option value="{{ $course->id }}" {{ old('course_id', $page->course_id) == $course->id ? 'selected' : '' }}>{{ $course->title }}</option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label>Page Slug/URL</label>
                                    <input type="text" name="slug" class="form-control" value="{{ old('slug', $page->slug) }}">
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label>Custom Page Title</label>
                                    <input type="text" name="custom_title" class="form-control" value="{{ old('custom_title', $page->custom_title) }}">
                                </div>
                            </div>
                            <div class="col-md-12">
                                <div class="form-group">
                                    <label>Custom Description / Marketing Copy</label>
                                    <textarea name="custom_description" rows="5" class="form-control">{{ old('custom_description', $page->custom_description) }}</textarea>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label>Custom Thumbnail</label>
                                    <input type="file" name="custom_thumbnail" class="form-control" accept="image/*">
                                    <small class="text-muted">Upload a custom thumbnail for this landing page. If not provided, the course image will be used.</small>
                                    @if($page->custom_thumbnail)
                                        <div class="mt-2">
                                            <img src="{{ $page->custom_thumbnail }}" alt="Current thumbnail" style="max-width: 200px; height: auto;" class="img-thumbnail">
                                            <p class="small text-muted mt-1">Current custom thumbnail</p>
                                        </div>
                                    @endif
                                </div>
                            </div>
                            <div class="col-md-12">
                                <label>Key Highlights/Benefits</label>
                                <div id="highlights-wrapper">
                                    @php $highlights = old('highlights', $page->highlights ?? []); @endphp
                                    @if(empty($highlights))
                                        <div class="input-group mb-2">
                                            <input type="text" name="highlights[]" class="form-control" placeholder="Add a highlight" value="">
                                            <div class="input-group-append">
                                                <button type="button" class="btn btn-danger btn-sm" onclick="removeHighlight(this)" style="display:none;">
                                                    <i class="fas fa-trash"></i>
                                                </button>
                                            </div>
                                        </div>
                                    @else
                                        @foreach($highlights as $index => $highlight)
                                            <div class="input-group mb-2">
                                                <input type="text" name="highlights[]" class="form-control" placeholder="Add a highlight" value="{{ $highlight }}">
                                                <div class="input-group-append">
                                                    <button type="button" class="btn btn-danger btn-sm" onclick="removeHighlight(this)" {{ count($highlights) <= 1 ? 'style=display:none;' : '' }}>
                                                        <i class="fas fa-trash"></i>
                                                    </button>
                                                </div>
                                            </div>
                                        @endforeach
                                    @endif
                                </div>
                                <button type="button" class="btn btn-success btn-sm mt-2" onclick="addHighlight()">
                                    <i class="fas fa-plus"></i> Add Highlight
                                </button>
                            </div>
                            <div class="col-md-12">
                                <div class="form-check">
                                    <input class="form-check-input" type="checkbox" name="is_active" id="is_active" value="1" {{ old('is_active', $page->is_active) ? 'checked' : '' }}>
                                    <label class="form-check-label" for="is_active"> Active </label>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Hero Section Tab -->
                    <div class="tab-pane fade" id="hero" role="tabpanel">
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label>Hero Badge Text</label>
                                    <input type="text" name="hero_badge_text" class="form-control" value="{{ old('hero_badge_text', $page->hero_badge_text) }}" placeholder="e.g., Professional Course">
                                </div>
                            </div>
                            <div class="col-md-12">
                                <div class="form-group">
                                    <label>Hero Subtitle</label>
                                    <textarea name="hero_subtitle" rows="3" class="form-control" placeholder="Custom subtitle for hero section (optional - uses main description if empty)">{{ old('hero_subtitle', $page->hero_subtitle) }}</textarea>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Lead Form Tab -->
                    <div class="tab-pane fade" id="lead-form" role="tabpanel">
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label>Lead Form Badge Text</label>
                                    <input type="text" name="lead_form_badge" class="form-control" value="{{ old('lead_form_badge', $page->lead_form_badge) }}" placeholder="e.g., Limited Time Offer">
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label>Lead Form Title</label>
                                    <input type="text" name="lead_form_title" class="form-control" value="{{ old('lead_form_title', $page->lead_form_title) }}">
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label>Lead Form Button Text</label>
                                    <input type="text" name="lead_form_button_text" class="form-control" value="{{ old('lead_form_button_text', $page->lead_form_button_text) }}">
                                </div>
                            </div>
                            <div class="col-md-12">
                                <div class="form-group">
                                    <label>Lead Form Subtitle</label>
                                    <textarea name="lead_form_subtitle" rows="2" class="form-control">{{ old('lead_form_subtitle', $page->lead_form_subtitle) }}</textarea>
                                </div>
                            </div>
                            <div class="col-md-12">
                                <div class="form-group">
                                    <label>Privacy Text</label>
                                    <textarea name="lead_form_privacy_text" rows="2" class="form-control">{{ old('lead_form_privacy_text', $page->lead_form_privacy_text) }}</textarea>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Benefits Tab -->
                    <div class="tab-pane fade" id="benefits" role="tabpanel">
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label>Benefits Section Title</label>
                                    <input type="text" name="benefits_section_title" class="form-control" value="{{ old('benefits_section_title', $page->benefits_section_title) }}">
                                </div>
                            </div>
                            <div class="col-md-12">
                                <div class="form-group">
                                    <label>Benefits Section Subtitle</label>
                                    <textarea name="benefits_section_subtitle" rows="3" class="form-control">{{ old('benefits_section_subtitle', $page->benefits_section_subtitle) }}</textarea>
                                </div>
                            </div>
                            <div class="col-md-12">
                                <label>Custom Benefits</label>
                                <div id="benefits-wrapper">
                                    @php $benefits = old('benefits_content', $page->benefits_content ?? []); @endphp
                                    @if(empty($benefits))
                                        <div class="benefit-item border p-3 mb-3">
                                            <div class="row">
                                                <div class="col-md-3">
                                                    <label class="form-label">Icon</label>
                                                    <div class="icon-picker-container">
                                                        <input type="text" name="benefits_content[0][icon]" class="form-control icon-input" placeholder="Icon class (e.g., fas fa-star)" value="" readonly>
                                                        <button type="button" class="btn btn-outline-secondary btn-sm mt-1 icon-picker-btn" data-target="benefits_content[0][icon]">
                                                            <i class="fas fa-icons"></i> Pick Icon
                                                        </button>
                                                    </div>
                                                </div>
                                                <div class="col-md-3">
                                                    <label class="form-label">Title</label>
                                                    <input type="text" name="benefits_content[0][title]" class="form-control" placeholder="Benefit title" value="">
                                                </div>
                                                <div class="col-md-5">
                                                    <label class="form-label">Description</label>
                                                    <textarea name="benefits_content[0][description]" rows="2" class="form-control" placeholder="Benefit description"></textarea>
                                                </div>
                                                <div class="col-md-1">
                                                    <label class="form-label">&nbsp;</label>
                                                    <button type="button" class="btn btn-danger btn-sm d-block" onclick="removeBenefit(this)" style="display:none;">
                                                        <i class="fas fa-trash"></i>
                                                    </button>
                                                </div>
                                            </div>
                                        </div>
                                    @else
                                        @foreach($benefits as $index => $benefit)
                                            <div class="benefit-item border p-3 mb-3">
                                                <div class="row">
                                                    <div class="col-md-3">
                                                        <label class="form-label">Icon</label>
                                                        <div class="icon-picker-container">
                                                            <input type="text" name="benefits_content[{{ $index }}][icon]" class="form-control icon-input" placeholder="Icon class (e.g., fas fa-star)" value="{{ $benefit['icon'] ?? '' }}" readonly>
                                                            <button type="button" class="btn btn-outline-secondary btn-sm mt-1 icon-picker-btn" data-target="benefits_content[{{ $index }}][icon]">
                                                                <i class="fas fa-icons"></i> Pick Icon
                                                            </button>
                                                        </div>
                                                    </div>
                                                    <div class="col-md-3">
                                                        <label class="form-label">Title</label>
                                                        <input type="text" name="benefits_content[{{ $index }}][title]" class="form-control" placeholder="Benefit title" value="{{ $benefit['title'] ?? '' }}">
                                                    </div>
                                                    <div class="col-md-5">
                                                        <label class="form-label">Description</label>
                                                        <textarea name="benefits_content[{{ $index }}][description]" rows="2" class="form-control" placeholder="Benefit description">{{ $benefit['description'] ?? '' }}</textarea>
                                                    </div>
                                                    <div class="col-md-1">
                                                        <label class="form-label">&nbsp;</label>
                                                        <button type="button" class="btn btn-danger btn-sm d-block" onclick="removeBenefit(this)" {{ count($benefits) <= 1 ? 'style=display:none;' : '' }}>
                                                            <i class="fas fa-trash"></i>
                                                        </button>
                                                    </div>
                                                </div>
                                            </div>
                                        @endforeach
                                    @endif
                                </div>
                                <button type="button" class="btn btn-success btn-sm mt-2" onclick="addBenefit()">
                                    <i class="fas fa-plus"></i> Add Benefit
                                </button>
                            </div>
                        </div>
                    </div>

                    <!-- Testimonials Tab -->
                    <div class="tab-pane fade" id="testimonials" role="tabpanel">
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label>Testimonials Section Title</label>
                                    <input type="text" name="testimonials_section_title" class="form-control" value="{{ old('testimonials_section_title', $page->testimonials_section_title) }}">
                                </div>
                            </div>
                            <div class="col-md-12">
                                <div class="form-group">
                                    <label>Testimonials Section Subtitle</label>
                                    <textarea name="testimonials_section_subtitle" rows="3" class="form-control">{{ old('testimonials_section_subtitle', $page->testimonials_section_subtitle) }}</textarea>
                                </div>
                            </div>
                            <div class="col-md-12">
                                <label>Custom Testimonials (Optional - uses global testimonials if empty)</label>
                                <div id="testimonials-wrapper">
                                    @php $testimonials = old('custom_testimonials', $page->custom_testimonials ?? []); @endphp
                                    @for($i=0; $i<max(3, count($testimonials)); $i++)
                                        <div class="testimonial-item border p-3 mb-3">
                                            <div class="row">
                                                <div class="col-md-3">
                                                    <input type="text" name="custom_testimonials[{{ $i }}][name]" class="form-control" placeholder="Student name" value="{{ $testimonials[$i]['name'] ?? '' }}">
                                                </div>
                                                <div class="col-md-3">
                                                    <input type="text" name="custom_testimonials[{{ $i }}][designation]" class="form-control" placeholder="Job title" value="{{ $testimonials[$i]['designation'] ?? '' }}">
                                                </div>
                                                <div class="col-md-6">
                                                    <textarea name="custom_testimonials[{{ $i }}][message]" rows="3" class="form-control" placeholder="Testimonial message">{{ $testimonials[$i]['message'] ?? '' }}</textarea>
                                                </div>
                                            </div>
                                        </div>
                                    @endfor
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Instructor Tab -->
                    <div class="tab-pane fade" id="instructor" role="tabpanel">
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label>Instructor Section Title</label>
                                    <input type="text" name="instructor_section_title" class="form-control" value="{{ old('instructor_section_title', $page->instructor_section_title) }}">
                                </div>
                            </div>
                            <div class="col-md-12">
                                <div class="form-group">
                                    <label>Instructor Section Subtitle</label>
                                    <textarea name="instructor_section_subtitle" rows="3" class="form-control">{{ old('instructor_section_subtitle', $page->instructor_section_subtitle) }}</textarea>
                                </div>
                            </div>
                            <div class="col-md-12">
                                <div class="alert alert-info">
                                    <i class="fas fa-info-circle"></i> Instructor information is automatically pulled from the course instructors. Use the custom highlights below to add additional information.
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- FAQ Tab -->
                    <div class="tab-pane fade" id="faq" role="tabpanel">
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label>FAQ Section Title</label>
                                    <input type="text" name="faq_section_title" class="form-control" value="{{ old('faq_section_title', $page->faq_section_title) }}">
                                </div>
                            </div>
                            <div class="col-md-12">
                                <div class="form-group">
                                    <label>FAQ Section Subtitle</label>
                                    <textarea name="faq_section_subtitle" rows="3" class="form-control">{{ old('faq_section_subtitle', $page->faq_section_subtitle) }}</textarea>
                                </div>
                            </div>
                            <div class="col-md-12">
                                <label>Custom FAQs (Optional - uses default FAQs if empty)</label>
                                <div id="faqs-wrapper">
                                    @php $faqs = old('custom_faqs', $page->custom_faqs ?? []); @endphp
                                    @for($i=0; $i<max(5, count($faqs)); $i++)
                                        <div class="faq-item border p-3 mb-3">
                                            <div class="row">
                                                <div class="col-md-4">
                                                    <input type="text" name="custom_faqs[{{ $i }}][question]" class="form-control" placeholder="FAQ question" value="{{ $faqs[$i]['question'] ?? '' }}">
                                                </div>
                                                <div class="col-md-8">
                                                    <textarea name="custom_faqs[{{ $i }}][answer]" rows="2" class="form-control" placeholder="FAQ answer">{{ $faqs[$i]['answer'] ?? '' }}</textarea>
                                                </div>
                                            </div>
                                        </div>
                                    @endfor
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Final CTA Tab -->
                    <div class="tab-pane fade" id="cta" role="tabpanel">
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label>Final CTA Title</label>
                                    <input type="text" name="final_cta_title" class="form-control" value="{{ old('final_cta_title', $page->final_cta_title) }}">
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label>Final CTA Button Text</label>
                                    <input type="text" name="final_cta_button_text" class="form-control" value="{{ old('final_cta_button_text', $page->final_cta_button_text) }}" placeholder="Uses main CTA text if empty">
                                </div>
                            </div>
                            <div class="col-md-12">
                                <div class="form-group">
                                    <label>Final CTA Subtitle</label>
                                    <textarea name="final_cta_subtitle" rows="3" class="form-control">{{ old('final_cta_subtitle', $page->final_cta_subtitle) }}</textarea>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label>Main CTA Button Text</label>
                                    <input type="text" name="cta_text" class="form-control" value="{{ old('cta_text', $page->cta_text) }}" placeholder="e.g., Get Started Now">
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label>CTA URL (optional)</label>
                                    <input type="url" name="cta_url" class="form-control" placeholder="https://..." value="{{ old('cta_url', $page->cta_url) }}">
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label>Redirect After Submit (optional)</label>
                                    <input type="url" name="redirect_url" class="form-control" placeholder="Thank you page URL" value="{{ old('redirect_url', $page->redirect_url) }}">
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Mobile Bottom Bar Tab -->
                    <div class="tab-pane fade" id="mobile" role="tabpanel">
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label>Custom Text (replaces course title)</label>
                                    <input type="text" name="mobile_bar_custom_text" class="form-control" value="{{ old('mobile_bar_custom_text', $page->mobile_bar_custom_text) }}" placeholder="e.g. Transform Your Career Today!">
                                    <small class="text-muted">Leave empty to use course title</small>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label>Button Text</label>
                                    <input type="text" name="mobile_bar_button_text" class="form-control" value="{{ old('mobile_bar_button_text', $page->mobile_bar_button_text) }}" placeholder="e.g. Get Started">
                                    <small class="text-muted">Leave empty to use default "Get Started"</small>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-check">
                                    <input class="form-check-input" type="checkbox" name="mobile_bar_show_price" id="mobile_bar_show_price" value="1" {{ old('mobile_bar_show_price', $page->mobile_bar_show_price) ? 'checked' : '' }}>
                                    <label class="form-check-label" for="mobile_bar_show_price">Show Price in Mobile Bar</label>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label>Price Format Text</label>
                                    <input type="text" name="mobile_bar_price_format" class="form-control" value="{{ old('mobile_bar_price_format', $page->mobile_bar_price_format) }}" placeholder="e.g. Starting at ৳{price}">
                                    <small class="text-muted">Use {price} placeholder for the actual price</small>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="mt-4">
                    <button type="submit" class="btn btn-primary">
                        <i class="fas fa-save"></i> Update Landing Page
                    </button>
                    <a href="{{ route('admin.landing-pages.index') }}" class="btn btn-secondary">
                        <i class="fas fa-times"></i> Cancel
                    </a>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Icon Picker Modal -->
<div class="modal fade" id="iconPickerModal" tabindex="-1" role="dialog" aria-labelledby="iconPickerModalLabel">
    <div class="modal-dialog modal-lg" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="iconPickerModalLabel">Select an Icon</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <div class="row">
                    <div class="col-12 mb-3">
                        <input type="text" class="form-control" id="iconSearch" placeholder="Search icons...">
                    </div>
                </div>
                <div class="icon-grid" style="max-height: 400px; overflow-y: auto;">
                    <div class="row" id="iconContainer">
                        <!-- Icons will be populated by JavaScript -->
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

@push('script')
<style>
.icon-picker-container {
    position: relative;
}

.icon-selector:hover {
    background-color: #f8f9fa;
    border-color: #007bff !important;
}

.icon-selector:active,
.icon-selector.selected {
    background-color: #007bff;
    color: white;
}

.icon-grid {
    border: 1px solid #dee2e6;
    border-radius: 0.375rem;
    padding: 15px;
}

.icon-item .icon-selector {
    transition: all 0.2s ease;
    min-height: 70px;
    display: flex;
    flex-direction: column;
    align-items: center;
    justify-content: center;
}

.cursor-pointer {
    cursor: pointer;
}
</style>
<script>
$(document).ready(function() {
    // Bootstrap 4 tabs should work automatically with data-toggle
    // No additional JavaScript needed for basic tab functionality

    // Optional: Add any custom tab switching logic here if needed
    $('#landingPageTabs a[data-toggle="tab"]').on('shown.bs.tab', function (e) {
        console.log('Tab switched to:', e.target.getAttribute('href'));
    });
    
    updateHighlightDeleteButtons();
    updateBenefitDeleteButtons();
    
    // Initialize icon pickers
    initializeIconPickers();
});

// Highlight functions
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
    updateHighlightDeleteButtons();
}

function removeHighlight(button) {
    const container = document.getElementById('highlights-wrapper');
    const items = container.querySelectorAll('.input-group');
    if (items.length > 1) {
        button.closest('.input-group').remove();
        updateHighlightDeleteButtons();
    }
}

function updateHighlightDeleteButtons() {
    const container = document.getElementById('highlights-wrapper');
    const items = container.querySelectorAll('.input-group');
    
    items.forEach((item, index) => {
        const deleteBtn = item.querySelector('.btn-danger');
        if (deleteBtn) {
            deleteBtn.style.display = items.length <= 1 ? 'none' : 'inline-block';
        }
    });
}

// Benefit functions
function addBenefit() {
    const container = document.getElementById('benefits-wrapper');
    const existingItems = container.querySelectorAll('.benefit-item');
    const newIndex = existingItems.length;
    
    const div = document.createElement('div');
    div.className = 'benefit-item border p-3 mb-3';
    div.innerHTML = `
        <div class="row">
            <div class="col-md-3">
                <label class="form-label">Icon</label>
                <div class="icon-picker-container">
                    <input type="text" name="benefits_content[${newIndex}][icon]" class="form-control icon-input" placeholder="Icon class (e.g., fas fa-star)" readonly>
                    <button type="button" class="btn btn-outline-secondary btn-sm mt-1 icon-picker-btn" data-target="benefits_content[${newIndex}][icon]">
                        <i class="fas fa-icons"></i> Pick Icon
                    </button>
                </div>
            </div>
            <div class="col-md-3">
                <label class="form-label">Title</label>
                <input type="text" name="benefits_content[${newIndex}][title]" class="form-control" placeholder="Benefit title">
            </div>
            <div class="col-md-5">
                <label class="form-label">Description</label>
                <textarea name="benefits_content[${newIndex}][description]" rows="2" class="form-control" placeholder="Benefit description"></textarea>
            </div>
            <div class="col-md-1">
                <label class="form-label">&nbsp;</label>
                <button type="button" class="btn btn-danger btn-sm d-block" onclick="removeBenefit(this)">
                    <i class="fas fa-trash"></i>
                </button>
            </div>
        </div>
    `;
    container.appendChild(div);
    updateBenefitDeleteButtons();
    reindexBenefits();
    
    // Reinitialize icon picker for new elements
    initializeIconPickers();
}

function removeBenefit(button) {
    const container = document.getElementById('benefits-wrapper');
    const items = container.querySelectorAll('.benefit-item');
    if (items.length > 1) {
        button.closest('.benefit-item').remove();
        updateBenefitDeleteButtons();
        reindexBenefits();
    }
}

function updateBenefitDeleteButtons() {
    const container = document.getElementById('benefits-wrapper');
    const items = container.querySelectorAll('.benefit-item');
    
    items.forEach((item, index) => {
        const deleteBtn = item.querySelector('.btn-danger');
        if (deleteBtn) {
            deleteBtn.style.display = items.length <= 1 ? 'none' : 'inline-block';
        }
    });
}

function reindexBenefits() {
    const container = document.getElementById('benefits-wrapper');
    const items = container.querySelectorAll('.benefit-item');
    
    items.forEach((item, index) => {
        const inputs = item.querySelectorAll('input, textarea');
        inputs.forEach(input => {
            const name = input.getAttribute('name');
            if (name) {
                const newName = name.replace(/\[\d+\]/, `[${index}]`);
                input.setAttribute('name', newName);
            }
        });
    });
}

// Icon Picker Functions
const fontAwesomeIcons = [
    'fas fa-star', 'fas fa-heart', 'fas fa-check', 'fas fa-times', 'fas fa-plus', 'fas fa-minus',
    'fas fa-search', 'fas fa-user', 'fas fa-users', 'fas fa-home', 'fas fa-cog', 'fas fa-bell',
    'fas fa-envelope', 'fas fa-phone', 'fas fa-map-marker-alt', 'fas fa-calendar', 'fas fa-clock',
    'fas fa-edit', 'fas fa-trash', 'fas fa-download', 'fas fa-upload', 'fas fa-share',
    'fas fa-thumbs-up', 'fas fa-thumbs-down', 'fas fa-comment', 'fas fa-comments',
    'fas fa-bookmark', 'fas fa-tag', 'fas fa-tags', 'fas fa-file', 'fas fa-folder',
    'fas fa-image', 'fas fa-video', 'fas fa-music', 'fas fa-headphones', 'fas fa-microphone',
    'fas fa-camera', 'fas fa-film', 'fas fa-tv', 'fas fa-desktop', 'fas fa-laptop',
    'fas fa-mobile-alt', 'fas fa-tablet-alt', 'fas fa-gamepad', 'fas fa-keyboard',
    'fas fa-mouse', 'fas fa-print', 'fas fa-fax', 'fas fa-phone-alt', 'fas fa-wifi',
    'fas fa-bluetooth', 'fas fa-battery-full', 'fas fa-plug', 'fas fa-power-off',
    'fas fa-signal', 'fas fa-satellite', 'fas fa-globe', 'fas fa-map', 'fas fa-compass',
    'fas fa-rocket', 'fas fa-plane', 'fas fa-car', 'fas fa-bus', 'fas fa-train',
    'fas fa-subway', 'fas fa-taxi', 'fas fa-bicycle', 'fas fa-motorcycle', 'fas fa-ship',
    'fas fa-anchor', 'fas fa-umbrella', 'fas fa-cloud', 'fas fa-sun', 'fas fa-moon',
    'fas fa-snowflake', 'fas fa-bolt', 'fas fa-fire', 'fas fa-water', 'fas fa-leaf',
    'fas fa-tree', 'fas fa-seedling', 'fas fa-apple-alt', 'fas fa-lemon', 'fas fa-carrot',
    'fas fa-pizza-slice', 'fas fa-hamburger', 'fas fa-coffee', 'fas fa-wine-glass',
    'fas fa-glass-martini', 'fas fa-utensils', 'fas fa-birthday-cake', 'fas fa-gift',
    'fas fa-graduation-cap', 'fas fa-book', 'fas fa-bookmark', 'fas fa-pencil-alt',
    'fas fa-pen', 'fas fa-highlighter', 'fas fa-eraser', 'fas fa-calculator',
    'fas fa-briefcase', 'fas fa-chart-bar', 'fas fa-chart-pie', 'fas fa-chart-line',
    'fas fa-dollar-sign', 'fas fa-euro-sign', 'fas fa-pound-sign', 'fas fa-yen-sign',
    'fas fa-credit-card', 'fas fa-wallet', 'fas fa-coins', 'fas fa-piggy-bank',
    'fas fa-shopping-cart', 'fas fa-shopping-bag', 'fas fa-store', 'fas fa-receipt',
    'fas fa-medal', 'fas fa-trophy', 'fas fa-award', 'fas fa-crown', 'fas fa-gem',
    'fas fa-ring', 'fas fa-dice', 'fas fa-chess', 'fas fa-puzzle-piece', 'fas fa-gamepad',
    'fas fa-basketball-ball', 'fas fa-football-ball', 'fas fa-baseball-ball', 'fas fa-tennis-ball',
    'fas fa-volleyball-ball', 'fas fa-golf-ball', 'fas fa-hockey-puck', 'fas fa-bowling-ball',
    'fas fa-dumbbell', 'fas fa-weight', 'fas fa-running', 'fas fa-walking', 'fas fa-biking',
    'fas fa-swimming-pool', 'fas fa-skiing', 'fas fa-snowboarding', 'fas fa-ice-skating',
    'fas fa-hospital', 'fas fa-ambulance', 'fas fa-stethoscope', 'fas fa-heartbeat',
    'fas fa-pills', 'fas fa-syringe', 'fas fa-thermometer', 'fas fa-bandage',
    'fas fa-shield-alt', 'fas fa-lock', 'fas fa-unlock', 'fas fa-key', 'fas fa-fingerprint',
    'fas fa-eye', 'fas fa-eye-slash', 'fas fa-hand-paper', 'fas fa-hand-rock',
    'fas fa-hand-scissors', 'fas fa-hand-lizard', 'fas fa-hand-spock', 'fas fa-handshake',
    'fas fa-praying-hands', 'fas fa-fist-raised', 'fas fa-peace', 'fas fa-yin-yang',
    'fas fa-infinity', 'fas fa-recycle', 'fas fa-wind', 'fas fa-mountain', 'fas fa-volcano'
];

function initializeIconPickers() {
    // Remove existing event listeners to prevent duplicates
    $('.icon-picker-btn').off('click');
    
    // Add event listeners to icon picker buttons
    $('.icon-picker-btn').on('click', function() {
        const targetInput = $(this).data('target');
        currentIconTarget = targetInput;
        loadIcons();
        $('#iconPickerModal').modal('show');
    });
    
    // Add search functionality
    $('#iconSearch').on('input', function() {
        const searchTerm = $(this).val().toLowerCase();
        filterIcons(searchTerm);
    });
}

function loadIcons() {
    const container = $('#iconContainer');
    container.empty();
    
    fontAwesomeIcons.forEach(iconClass => {
        const iconHtml = `
            <div class="col-2 text-center mb-3 icon-item" data-icon="${iconClass}">
                <div class="p-2 border rounded cursor-pointer icon-selector" onclick="selectIcon('${iconClass}')" style="cursor: pointer;">
                    <i class="${iconClass}" style="font-size: 24px;"></i>
                    <br>
                    <small class="text-muted">${iconClass}</small>
                </div>
            </div>
        `;
        container.append(iconHtml);
    });
}

function filterIcons(searchTerm) {
    $('.icon-item').each(function() {
        const iconClass = $(this).data('icon');
        if (iconClass.toLowerCase().includes(searchTerm)) {
            $(this).show();
        } else {
            $(this).hide();
        }
    });
}

let currentIconTarget = null;

function selectIcon(iconClass) {
    if (currentIconTarget) {
        // Find the input with the target name
        const input = $(`input[name="${currentIconTarget}"]`);
        if (input.length) {
            input.val(iconClass);
        }
    }
    $('#iconPickerModal').modal('hide');
}
</script>
@endpush
@endsection

