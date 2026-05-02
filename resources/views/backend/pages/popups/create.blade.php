@extends('backend.master')
@section('content')
<div class="container-fluid overflow-auto pt-2">
    @if(session('error'))
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            {{ session('error') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif
    
    @if($errors->any())
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            <strong>Validation Errors:</strong>
            <ul class="mb-0 mt-2">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif
    <div class="card">
        <div class="card-header d-flex justify-content-between align-items-center">
            <h5 class="mb-0">Create New Popup</h5>
            <a href="{{ route('admin.popups.index') }}" class="btn btn-secondary btn-sm">
                <i class="fas fa-arrow-left"></i> Back to List
            </a>
        </div>
        <div class="card-body">
            <form action="{{ route('admin.popups.store') }}" method="POST">
                @csrf
                
                <!-- Basic Information -->
                <div class="row">
                    <div class="col-md-8">
                        <div class="card mb-4">
                            <div class="card-header">
                                <h6 class="mb-0">Basic Information</h6>
                            </div>
                            <div class="card-body">
                                <div class="form-group mb-3">
                                    <label for="title" class="form-label">Popup Title <span class="text-danger">*</span></label>
                                    <input type="text" class="form-control @error('title') is-invalid @enderror" 
                                           id="title" name="title" value="{{ old('title') }}" required>
                                    @error('title')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="form-group mb-3">
                                    <label for="content" class="form-label">Content/Message</label>
                                    <textarea class="form-control @error('content') is-invalid @enderror" 
                                              id="content" name="content" rows="4" 
                                              placeholder="Enter popup content or message...">{{ old('content') }}</textarea>
                                    @error('content')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="form-check mb-3">
                                    <input class="form-check-input" type="checkbox" id="is_active" name="is_active" 
                                           {{ old('is_active', true) ? 'checked' : '' }}>
                                    <label class="form-check-label" for="is_active">
                                        Activate this popup
                                    </label>
                                </div>
                            </div>
                        </div>

                        <!-- Trigger Settings -->
                        <div class="card mb-4">
                            <div class="card-header">
                                <h6 class="mb-0">Trigger Settings</h6>
                            </div>
                            <div class="card-body">
                                <div class="form-group mb-3">
                                    <label for="trigger_type" class="form-label">Trigger Type <span class="text-danger">*</span></label>
                                    <select class="form-control @error('trigger_type') is-invalid @enderror" 
                                            id="trigger_type" name="trigger_type" required>
                                        <option value="time" {{ old('trigger_type', 'time') == 'time' ? 'selected' : '' }}>
                                            Time-based (Show after X seconds)
                                        </option>
                                        <option value="scroll" {{ old('trigger_type') == 'scroll' ? 'selected' : '' }}>
                                            Scroll-based (Show after X% scroll)
                                        </option>
                                        <option value="both" {{ old('trigger_type') == 'both' ? 'selected' : '' }}>
                                            Both (Time OR Scroll)
                                        </option>
                                    </select>
                                    @error('trigger_type')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="row">
                                    <div class="col-md-6">
                                        <div class="form-group mb-3">
                                            <label for="trigger_time" class="form-label">Delay (seconds)</label>
                                            <input type="number" class="form-control @error('trigger_time') is-invalid @enderror" 
                                                   id="trigger_time" name="trigger_time" value="{{ old('trigger_time', 5) }}" 
                                                   min="1" max="300" required>
                                            <small class="form-text text-muted">Show popup after this many seconds</small>
                                            @error('trigger_time')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="form-group mb-3">
                                            <label for="trigger_scroll" class="form-label">Scroll Percentage (%)</label>
                                            <input type="number" class="form-control @error('trigger_scroll') is-invalid @enderror" 
                                                   id="trigger_scroll" name="trigger_scroll" value="{{ old('trigger_scroll', 50) }}" 
                                                   min="1" max="100" required>
                                            <small class="form-text text-muted">Show popup after scrolling this percentage</small>
                                            @error('trigger_scroll')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                        </div>
                                    </div>
                                </div>

                                <div class="form-group mb-3">
                                    <label for="display_frequency" class="form-label">Display Frequency</label>
                                    <select class="form-control @error('display_frequency') is-invalid @enderror" 
                                            id="display_frequency" name="display_frequency">
                                        <option value="always" {{ old('display_frequency', 'once_per_session') == 'always' ? 'selected' : '' }}>
                                            Always (Show every time)
                                        </option>
                                        <option value="once_per_session" {{ old('display_frequency', 'once_per_session') == 'once_per_session' ? 'selected' : '' }}>
                                            Once per session
                                        </option>
                                        <option value="once_per_user" {{ old('display_frequency') == 'once_per_user' ? 'selected' : '' }}>
                                            Once per user (uses cookies)
                                        </option>
                                    </select>
                                    @error('display_frequency')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        <!-- Lead Form Settings -->
                        <div class="card mb-4">
                            <div class="card-header">
                                <h6 class="mb-0">Lead Form Settings</h6>
                            </div>
                            <div class="card-body">
                                <div class="form-check mb-3">
                                    <input class="form-check-input" type="checkbox" id="include_lead_form" name="include_lead_form" 
                                           {{ old('include_lead_form', true) ? 'checked' : '' }}>
                                    <label class="form-check-label" for="include_lead_form">
                                        Include Lead Capture Form
                                    </label>
                                </div>

                                <div id="lead_form_fields" style="{{ old('include_lead_form', true) ? '' : 'display:none;' }}">
                                    <div class="form-group mb-3">
                                        <label for="form_title" class="form-label">Form Title</label>
                                        <input type="text" class="form-control @error('form_title') is-invalid @enderror" 
                                               id="form_title" name="form_title" value="{{ old('form_title', 'Get Started Today!') }}" 
                                               placeholder="Enter form title...">
                                        @error('form_title')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>

                                    <div class="form-group mb-3">
                                        <label for="form_subtitle" class="form-label">Form Subtitle</label>
                                        <textarea class="form-control @error('form_subtitle') is-invalid @enderror" 
                                                  id="form_subtitle" name="form_subtitle" rows="2" 
                                                  placeholder="Enter form subtitle...">{{ old('form_subtitle', 'Fill out the form below and we\'ll get back to you shortly.') }}</textarea>
                                        @error('form_subtitle')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>

                                    <div class="row">
                                        <div class="col-md-6">
                                            <div class="form-group mb-3">
                                                <label for="button_text" class="form-label">Button Text</label>
                                                <input type="text" class="form-control @error('button_text') is-invalid @enderror" 
                                                       id="button_text" name="button_text" value="{{ old('button_text', 'Get Started') }}" 
                                                       required>
                                                @error('button_text')
                                                    <div class="invalid-feedback">{{ $message }}</div>
                                                @enderror
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <div class="form-group mb-3">
                                                <label for="success_message" class="form-label">Success Message</label>
                                                <input type="text" class="form-control @error('success_message') is-invalid @enderror" 
                                                       id="success_message" name="success_message" 
                                                       value="{{ old('success_message', 'Thank you! We will contact you soon.') }}" 
                                                       required>
                                                @error('success_message')
                                                    <div class="invalid-feedback">{{ $message }}</div>
                                                @enderror
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Thank You Page Settings -->
                        <div class="card mb-4">
                            <div class="card-header">
                                <h6 class="mb-0">Thank You Page Settings</h6>
                            </div>
                            <div class="card-body">
                                <div class="form-check mb-3">
                                    <input class="form-check-input" type="checkbox" id="use_custom_thank_you_page" name="use_custom_thank_you_page" 
                                           {{ old('use_custom_thank_you_page') ? 'checked' : '' }}>
                                    <label class="form-check-label" for="use_custom_thank_you_page">
                                        Use Custom Thank You Page
                                    </label>
                                    <small class="form-text text-muted d-block">If enabled, users will be redirected to a custom thank you page after form submission.</small>
                                </div>

                                <div id="thank_you_page_fields" style="{{ old('use_custom_thank_you_page') ? '' : 'display:none;' }}">
                                    <div class="form-group mb-3">
                                        <label for="thank_you_page_title" class="form-label">Thank You Page Title</label>
                                        <input type="text" class="form-control @error('thank_you_page_title') is-invalid @enderror" 
                                               id="thank_you_page_title" name="thank_you_page_title" 
                                               value="{{ old('thank_you_page_title', 'Thank You!') }}" 
                                               placeholder="Thank You!">
                                        @error('thank_you_page_title')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>

                                    <div class="form-group mb-3">
                                        <label for="thank_you_page_subtitle" class="form-label">Thank You Page Subtitle</label>
                                        <textarea class="form-control @error('thank_you_page_subtitle') is-invalid @enderror" 
                                                  id="thank_you_page_subtitle" name="thank_you_page_subtitle" rows="2" 
                                                  placeholder="We've received your information and will get back to you shortly.">{{ old('thank_you_page_subtitle') }}</textarea>
                                        @error('thank_you_page_subtitle')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>

                                    <div class="form-group mb-3">
                                        <label for="thank_you_page_content" class="form-label">Thank You Page Content</label>
                                        <textarea class="form-control @error('thank_you_page_content') is-invalid @enderror" 
                                                  id="thank_you_page_content" name="thank_you_page_content" rows="4" 
                                                  placeholder="Additional content for the thank you page...">{{ old('thank_you_page_content') }}</textarea>
                                        @error('thank_you_page_content')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>

                                    <div class="row">
                                        <div class="col-md-6">
                                            <div class="form-group mb-3">
                                                <label for="thank_you_page_button_text" class="form-label">Button Text</label>
                                                <input type="text" class="form-control @error('thank_you_page_button_text') is-invalid @enderror" 
                                                       id="thank_you_page_button_text" name="thank_you_page_button_text" 
                                                       value="{{ old('thank_you_page_button_text', 'Continue Browsing') }}" 
                                                       placeholder="Continue Browsing">
                                                @error('thank_you_page_button_text')
                                                    <div class="invalid-feedback">{{ $message }}</div>
                                                @enderror
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <div class="form-group mb-3">
                                                <label for="thank_you_page_button_url" class="form-label">Button URL</label>
                                                <input type="url" class="form-control @error('thank_you_page_button_url') is-invalid @enderror" 
                                                       id="thank_you_page_button_url" name="thank_you_page_button_url" 
                                                       value="{{ old('thank_you_page_button_url') }}" 
                                                       placeholder="https://example.com">
                                                <small class="form-text text-muted">Leave empty to redirect to homepage</small>
                                                @error('thank_you_page_button_url')
                                                    <div class="invalid-feedback">{{ $message }}</div>
                                                @enderror
                                            </div>
                                        </div>
                                    </div>

                                    <div class="row">
                                        <div class="col-md-4">
                                            <div class="form-group mb-3">
                                                <label for="thank_you_page_background_color" class="form-label">Background Color</label>
                                                <input type="color" class="form-control form-control-color @error('thank_you_page_background_color') is-invalid @enderror" 
                                                       id="thank_you_page_background_color" name="thank_you_page_background_color" 
                                                       value="{{ old('thank_you_page_background_color', '#ffffff') }}">
                                                @error('thank_you_page_background_color')
                                                    <div class="invalid-feedback">{{ $message }}</div>
                                                @enderror
                                            </div>
                                        </div>
                                        <div class="col-md-4">
                                            <div class="form-group mb-3">
                                                <label for="thank_you_page_text_color" class="form-label">Text Color</label>
                                                <input type="color" class="form-control form-control-color @error('thank_you_page_text_color') is-invalid @enderror" 
                                                       id="thank_you_page_text_color" name="thank_you_page_text_color" 
                                                       value="{{ old('thank_you_page_text_color', '#1f2937') }}">
                                                @error('thank_you_page_text_color')
                                                    <div class="invalid-feedback">{{ $message }}</div>
                                                @enderror
                                            </div>
                                        </div>
                                        <div class="col-md-4">
                                            <div class="form-group mb-3">
                                                <label for="thank_you_page_button_color" class="form-label">Button Color</label>
                                                <input type="color" class="form-control form-control-color @error('thank_you_page_button_color') is-invalid @enderror" 
                                                       id="thank_you_page_button_color" name="thank_you_page_button_color" 
                                                       value="{{ old('thank_you_page_button_color', '#9144ff') }}">
                                                @error('thank_you_page_button_color')
                                                    <div class="invalid-feedback">{{ $message }}</div>
                                                @enderror
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Sidebar Settings -->
                    <div class="col-md-4">
                        <!-- Display Settings -->
                        <div class="card mb-4">
                            <div class="card-header">
                                <h6 class="mb-0">Display Settings</h6>
                            </div>
                            <div class="card-body">
                                <div class="form-group mb-3">
                                    <label for="popup_size" class="form-label">Popup Size</label>
                                    <select class="form-control @error('popup_size') is-invalid @enderror" 
                                            id="popup_size" name="popup_size">
                                        <option value="small" {{ old('popup_size') == 'small' ? 'selected' : '' }}>Small</option>
                                        <option value="medium" {{ old('popup_size', 'medium') == 'medium' ? 'selected' : '' }}>Medium</option>
                                        <option value="large" {{ old('popup_size') == 'large' ? 'selected' : '' }}>Large</option>
                                    </select>
                                    @error('popup_size')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="form-group mb-3">
                                    <label for="popup_position" class="form-label">Position</label>
                                    <select class="form-control @error('popup_position') is-invalid @enderror" 
                                            id="popup_position" name="popup_position">
                                        <option value="center" {{ old('popup_position', 'center') == 'center' ? 'selected' : '' }}>Center</option>
                                        <option value="top" {{ old('popup_position') == 'top' ? 'selected' : '' }}>Top</option>
                                        <option value="bottom" {{ old('popup_position') == 'bottom' ? 'selected' : '' }}>Bottom</option>
                                    </select>
                                    @error('popup_position')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="form-group mb-3">
                                    <label for="display_duration" class="form-label">Auto-close After (seconds)</label>
                                    <input type="number" class="form-control @error('display_duration') is-invalid @enderror" 
                                           id="display_duration" name="display_duration" value="{{ old('display_duration') }}" 
                                           min="1" max="60" placeholder="Leave empty for manual close">
                                    <small class="form-text text-muted">Leave empty to require manual closing</small>
                                    @error('display_duration')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="form-check mb-3">
                                    <input class="form-check-input" type="checkbox" id="show_close_button" name="show_close_button" 
                                           {{ old('show_close_button', true) ? 'checked' : '' }}>
                                    <label class="form-check-label" for="show_close_button">
                                        Show close button
                                    </label>
                                </div>

                                <div class="form-check mb-3">
                                    <input class="form-check-input" type="checkbox" id="overlay_clickable" name="overlay_clickable" 
                                           {{ old('overlay_clickable', true) ? 'checked' : '' }}>
                                    <label class="form-check-label" for="overlay_clickable">
                                        Close on overlay click
                                    </label>
                                </div>
                            </div>
                        </div>

                        <!-- Styling -->
                        <div class="card mb-4">
                            <div class="card-header">
                                <h6 class="mb-0">Styling</h6>
                            </div>
                            <div class="card-body">
                                <div class="form-group mb-3">
                                    <label for="background_color" class="form-label">Background Color</label>
                                    <input type="color" class="form-control form-control-color @error('background_color') is-invalid @enderror" 
                                           id="background_color" name="background_color" value="{{ old('background_color', '#ffffff') }}">
                                    @error('background_color')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="form-group mb-3">
                                    <label for="text_color" class="form-label">Text Color</label>
                                    <input type="color" class="form-control form-control-color @error('text_color') is-invalid @enderror" 
                                           id="text_color" name="text_color" value="{{ old('text_color', '#333333') }}">
                                    @error('text_color')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="form-group mb-3">
                                    <label for="button_color" class="form-label">Button Color</label>
                                    <input type="color" class="form-control form-control-color @error('button_color') is-invalid @enderror" 
                                           id="button_color" name="button_color" value="{{ old('button_color', '#9144ff') }}">
                                    @error('button_color')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        <!-- Targeting -->
                        <div class="card mb-4">
                            <div class="card-header">
                                <h6 class="mb-0">Page Targeting</h6>
                            </div>
                            <div class="card-body">
                                <div class="form-check mb-3">
                                    <input class="form-check-input" type="checkbox" id="show_on_all_pages" name="show_on_all_pages" 
                                           {{ old('show_on_all_pages', true) ? 'checked' : '' }}>
                                    <label class="form-check-label" for="show_on_all_pages">
                                        Show on all pages
                                    </label>
                                </div>

                                <div id="landing_page_selection" style="{{ old('show_on_all_pages', true) ? 'display:none;' : '' }}">
                                    <div class="form-group mb-3">
                                        <label class="form-label">Target Landing Pages</label>
                                        <select class="form-control" name="target_landing_pages[]" multiple size="8">
                                            @foreach($landingPages as $landingPage)
                                                <option value="{{ $landingPage->slug }}" 
                                                        {{ (old('target_landing_pages') && in_array($landingPage->slug, old('target_landing_pages'))) ? 'selected' : '' }}>
                                                    {{ $landingPage->custom_title ?: $landingPage->slug }} 
                                                    <small>({{ $landingPage->slug }})</small>
                                                </option>
                                            @endforeach
                                        </select>
                                        <small class="form-text text-muted">
                                            Hold Ctrl/Cmd to select multiple pages. Leave empty to show on all pages.
                                        </small>
                                    </div>
                                </div>

                                <div class="alert alert-info">
                                    <small>
                                        <strong>Note:</strong> You can also specify regular pages and exclusions after creating the popup.
                                    </small>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="row">
                    <div class="col-12">
                        <div class="form-group">
                            <button type="submit" class="btn btn-primary">
                                <i class="fas fa-save"></i> Create Popup
                            </button>
                            <a href="{{ route('admin.popups.index') }}" class="btn btn-secondary ms-2">
                                <i class="fas fa-times"></i> Cancel
                            </a>
                        </div>
                    </div>
                </div>
            </form>
        </div>
    </div>
</div>

@push('script')
<script>
document.addEventListener('DOMContentLoaded', function() {
    // Toggle lead form fields based on checkbox
    const includeLeadForm = document.getElementById('include_lead_form');
    const leadFormFields = document.getElementById('lead_form_fields');
    
    includeLeadForm.addEventListener('change', function() {
        if (this.checked) {
            leadFormFields.style.display = 'block';
        } else {
            leadFormFields.style.display = 'none';
        }
    });

    // Toggle thank you page fields based on checkbox
    const useCustomThankYouPage = document.getElementById('use_custom_thank_you_page');
    const thankYouPageFields = document.getElementById('thank_you_page_fields');
    
    useCustomThankYouPage.addEventListener('change', function() {
        if (this.checked) {
            thankYouPageFields.style.display = 'block';
        } else {
            thankYouPageFields.style.display = 'none';
        }
    });

    // Toggle landing page selection based on show on all pages
    const showOnAllPages = document.getElementById('show_on_all_pages');
    const landingPageSelection = document.getElementById('landing_page_selection');
    
    showOnAllPages.addEventListener('change', function() {
        if (this.checked) {
            landingPageSelection.style.display = 'none';
        } else {
            landingPageSelection.style.display = 'block';
        }
    });

    // Trigger type change handlers
    const triggerType = document.getElementById('trigger_type');
    const triggerTime = document.getElementById('trigger_time').closest('.form-group');
    const triggerScroll = document.getElementById('trigger_scroll').closest('.form-group');
    
    function updateTriggerFields() {
        const type = triggerType.value;
        
        if (type === 'time') {
            triggerTime.style.display = 'block';
            triggerScroll.style.display = 'none';
        } else if (type === 'scroll') {
            triggerTime.style.display = 'none';
            triggerScroll.style.display = 'block';
        } else if (type === 'both') {
            triggerTime.style.display = 'block';
            triggerScroll.style.display = 'block';
        }
    }
    
    triggerType.addEventListener('change', updateTriggerFields);
    updateTriggerFields(); // Initial call
});
</script>
@endpush
@endsection