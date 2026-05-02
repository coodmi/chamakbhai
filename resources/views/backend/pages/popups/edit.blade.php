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
            <h5 class="mb-0">Edit Popup: {{ $popup->title }}</h5>
            <div>
                <a href="{{ route('admin.popups.show', $popup) }}" class="btn btn-info btn-sm">
                    <i class="fas fa-eye"></i> View
                </a>
                <a href="{{ route('admin.popups.index') }}" class="btn btn-secondary btn-sm">
                    <i class="fas fa-arrow-left"></i> Back to List
                </a>
            </div>
        </div>
        <div class="card-body">
            <form action="{{ route('admin.popups.update', $popup) }}" method="POST">
                @csrf
                @method('PUT')
                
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
                                           id="title" name="title" value="{{ old('title', $popup->title) }}" required>
                                    @error('title')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="form-group mb-3">
                                    <label for="content" class="form-label">Content/Message</label>
                                    <textarea class="form-control @error('content') is-invalid @enderror" 
                                              id="content" name="content" rows="4">{{ old('content', $popup->content) }}</textarea>
                                    @error('content')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="form-check mb-3">
                                    <input class="form-check-input" type="checkbox" id="is_active" name="is_active" 
                                           {{ old('is_active', $popup->is_active) ? 'checked' : '' }}>
                                    <label class="form-check-label" for="is_active">
                                        Activate this popup
                                    </label>
                                </div>
                            </div>
                        </div>

                        <!-- Quick Settings (simplified for brevity) -->
                        <div class="card mb-4">
                            <div class="card-header">
                                <h6 class="mb-0">Settings</h6>
                            </div>
                            <div class="card-body">
                                <div class="row">
                                    <div class="col-md-4">
                                        <label for="trigger_type">Trigger Type</label>
                                        <select name="trigger_type" class="form-control" required>
                                            <option value="time" {{ $popup->trigger_type == 'time' ? 'selected' : '' }}>Time</option>
                                            <option value="scroll" {{ $popup->trigger_type == 'scroll' ? 'selected' : '' }}>Scroll</option>
                                            <option value="both" {{ $popup->trigger_type == 'both' ? 'selected' : '' }}>Both</option>
                                        </select>
                                    </div>
                                    <div class="col-md-4">
                                        <label for="trigger_time">Time (seconds)</label>
                                        <input type="number" name="trigger_time" class="form-control" 
                                               value="{{ old('trigger_time', $popup->trigger_time) }}" min="1" max="300" required>
                                    </div>
                                    <div class="col-md-4">
                                        <label for="trigger_scroll">Scroll (%)</label>
                                        <input type="number" name="trigger_scroll" class="form-control" 
                                               value="{{ old('trigger_scroll', $popup->trigger_scroll) }}" min="1" max="100" required>
                                    </div>
                                </div>

                                <div class="row mt-3">
                                    <div class="col-md-4">
                                        <label for="popup_size">Size</label>
                                        <select name="popup_size" class="form-control">
                                            <option value="small" {{ $popup->popup_size == 'small' ? 'selected' : '' }}>Small</option>
                                            <option value="medium" {{ $popup->popup_size == 'medium' ? 'selected' : '' }}>Medium</option>
                                            <option value="large" {{ $popup->popup_size == 'large' ? 'selected' : '' }}>Large</option>
                                        </select>
                                    </div>
                                    <div class="col-md-4">
                                        <label for="popup_position">Position</label>
                                        <select name="popup_position" class="form-control">
                                            <option value="center" {{ $popup->popup_position == 'center' ? 'selected' : '' }}>Center</option>
                                            <option value="top" {{ $popup->popup_position == 'top' ? 'selected' : '' }}>Top</option>
                                            <option value="bottom" {{ $popup->popup_position == 'bottom' ? 'selected' : '' }}>Bottom</option>
                                        </select>
                                    </div>
                                    <div class="col-md-4">
                                        <label for="display_frequency">Frequency</label>
                                        <select name="display_frequency" class="form-control">
                                            <option value="always" {{ $popup->display_frequency == 'always' ? 'selected' : '' }}>Always</option>
                                            <option value="once_per_session" {{ $popup->display_frequency == 'once_per_session' ? 'selected' : '' }}>Once per session</option>
                                            <option value="once_per_user" {{ $popup->display_frequency == 'once_per_user' ? 'selected' : '' }}>Once per user</option>
                                        </select>
                                    </div>
                                </div>

                                <div class="row mt-3">
                                    <div class="col-md-12">
                                        <div class="form-check">
                                            <input class="form-check-input" type="checkbox" id="include_lead_form" name="include_lead_form" 
                                                   {{ old('include_lead_form', $popup->include_lead_form) ? 'checked' : '' }}>
                                            <label class="form-check-label" for="include_lead_form">
                                                Include Lead Form
                                            </label>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Lead Form (when checked) -->
                        <div class="card mb-4" id="lead_form_section" style="{{ $popup->include_lead_form ? '' : 'display:none;' }}">
                            <div class="card-header">
                                <h6 class="mb-0">Lead Form Content</h6>
                            </div>
                            <div class="card-body">
                                <div class="row">
                                    <div class="col-md-6">
                                        <label for="form_title">Form Title</label>
                                        <input type="text" name="form_title" class="form-control" 
                                               value="{{ old('form_title', $popup->form_title) }}">
                                    </div>
                                    <div class="col-md-6">
                                        <label for="button_text">Button Text</label>
                                        <input type="text" name="button_text" class="form-control" 
                                               value="{{ old('button_text', $popup->button_text) }}" required>
                                    </div>
                                </div>
                                <div class="mt-3">
                                    <label for="form_subtitle">Form Subtitle</label>
                                    <textarea name="form_subtitle" class="form-control" rows="2">{{ old('form_subtitle', $popup->form_subtitle) }}</textarea>
                                </div>
                                <div class="mt-3">
                                    <label for="success_message">Success Message</label>
                                    <input type="text" name="success_message" class="form-control" 
                                           value="{{ old('success_message', $popup->success_message) }}" required>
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
                                           {{ old('use_custom_thank_you_page', $popup->use_custom_thank_you_page) ? 'checked' : '' }}>
                                    <label class="form-check-label" for="use_custom_thank_you_page">
                                        Use Custom Thank You Page
                                    </label>
                                    <small class="form-text text-muted d-block">If enabled, users will be redirected to a custom thank you page after form submission.</small>
                                </div>

                                <div id="thank_you_page_fields" style="{{ old('use_custom_thank_you_page', $popup->use_custom_thank_you_page) ? '' : 'display:none;' }}">
                                    <div class="row">
                                        <div class="col-md-6">
                                            <div class="form-group mb-3">
                                                <label for="thank_you_page_title" class="form-label">Thank You Page Title</label>
                                                <input type="text" class="form-control @error('thank_you_page_title') is-invalid @enderror" 
                                                       id="thank_you_page_title" name="thank_you_page_title" 
                                                       value="{{ old('thank_you_page_title', $popup->thank_you_page_title ?: 'Thank You!') }}" 
                                                       placeholder="Thank You!">
                                                @error('thank_you_page_title')
                                                    <div class="invalid-feedback">{{ $message }}</div>
                                                @enderror
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <div class="form-group mb-3">
                                                <label for="thank_you_page_button_text" class="form-label">Button Text</label>
                                                <input type="text" class="form-control @error('thank_you_page_button_text') is-invalid @enderror" 
                                                       id="thank_you_page_button_text" name="thank_you_page_button_text" 
                                                       value="{{ old('thank_you_page_button_text', $popup->thank_you_page_button_text ?: 'Continue Browsing') }}" 
                                                       placeholder="Continue Browsing">
                                                @error('thank_you_page_button_text')
                                                    <div class="invalid-feedback">{{ $message }}</div>
                                                @enderror
                                            </div>
                                        </div>
                                    </div>

                                    <div class="form-group mb-3">
                                        <label for="thank_you_page_subtitle" class="form-label">Thank You Page Subtitle</label>
                                        <textarea class="form-control @error('thank_you_page_subtitle') is-invalid @enderror" 
                                                  id="thank_you_page_subtitle" name="thank_you_page_subtitle" rows="2" 
                                                  placeholder="We've received your information and will get back to you shortly.">{{ old('thank_you_page_subtitle', $popup->thank_you_page_subtitle) }}</textarea>
                                        @error('thank_you_page_subtitle')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>

                                    <div class="form-group mb-3">
                                        <label for="thank_you_page_content" class="form-label">Thank You Page Content</label>
                                        <textarea class="form-control @error('thank_you_page_content') is-invalid @enderror" 
                                                  id="thank_you_page_content" name="thank_you_page_content" rows="3" 
                                                  placeholder="Additional content for the thank you page...">{{ old('thank_you_page_content', $popup->thank_you_page_content) }}</textarea>
                                        @error('thank_you_page_content')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>

                                    <div class="form-group mb-3">
                                        <label for="thank_you_page_button_url" class="form-label">Button URL</label>
                                        <input type="url" class="form-control @error('thank_you_page_button_url') is-invalid @enderror" 
                                               id="thank_you_page_button_url" name="thank_you_page_button_url" 
                                               value="{{ old('thank_you_page_button_url', $popup->thank_you_page_button_url) }}" 
                                               placeholder="https://example.com">
                                        <small class="form-text text-muted">Leave empty to redirect to homepage</small>
                                        @error('thank_you_page_button_url')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>

                                    <div class="row">
                                        <div class="col-md-4">
                                            <div class="form-group mb-3">
                                                <label for="thank_you_page_background_color" class="form-label">Background Color</label>
                                                <input type="color" class="form-control form-control-color @error('thank_you_page_background_color') is-invalid @enderror" 
                                                       id="thank_you_page_background_color" name="thank_you_page_background_color" 
                                                       value="{{ old('thank_you_page_background_color', $popup->thank_you_page_background_color ?: '#ffffff') }}">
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
                                                       value="{{ old('thank_you_page_text_color', $popup->thank_you_page_text_color ?: '#1f2937') }}">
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
                                                       value="{{ old('thank_you_page_button_color', $popup->thank_you_page_button_color ?: '#9144ff') }}">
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

                    <!-- Sidebar with colors and options -->
                    <div class="col-md-4">
                        <div class="card mb-4">
                            <div class="card-header">
                                <h6 class="mb-0">Appearance</h6>
                            </div>
                            <div class="card-body">
                                <div class="form-group mb-3">
                                    <label for="background_color">Background Color</label>
                                    <input type="color" name="background_color" class="form-control form-control-color" 
                                           value="{{ old('background_color', $popup->background_color) }}">
                                </div>
                                <div class="form-group mb-3">
                                    <label for="text_color">Text Color</label>
                                    <input type="color" name="text_color" class="form-control form-control-color" 
                                           value="{{ old('text_color', $popup->text_color) }}">
                                </div>
                                <div class="form-group mb-3">
                                    <label for="button_color">Button Color</label>
                                    <input type="color" name="button_color" class="form-control form-control-color" 
                                           value="{{ old('button_color', $popup->button_color) }}">
                                </div>
                                
                                <div class="form-check mb-2">
                                    <input class="form-check-input" type="checkbox" id="show_close_button" name="show_close_button" 
                                           {{ old('show_close_button', $popup->show_close_button) ? 'checked' : '' }}>
                                    <label class="form-check-label" for="show_close_button">Show close button</label>
                                </div>
                                
                                <div class="form-check mb-2">
                                    <input class="form-check-input" type="checkbox" id="overlay_clickable" name="overlay_clickable" 
                                           {{ old('overlay_clickable', $popup->overlay_clickable) ? 'checked' : '' }}>
                                    <label class="form-check-label" for="overlay_clickable">Close on overlay click</label>
                                </div>

                                <div class="form-check mb-3">
                                    <input class="form-check-input" type="checkbox" id="show_on_all_pages" name="show_on_all_pages" 
                                           {{ old('show_on_all_pages', $popup->show_on_all_pages) ? 'checked' : '' }}>
                                    <label class="form-check-label" for="show_on_all_pages">Show on all pages</label>
                                </div>

                                <div id="landing_page_selection" style="{{ old('show_on_all_pages', $popup->show_on_all_pages) ? 'display:none;' : '' }}">
                                    <div class="form-group mb-3">
                                        <label class="form-label">Target Landing Pages</label>
                                        <select class="form-control" name="target_landing_pages[]" multiple size="6">
                                            @foreach($landingPages as $landingPage)
                                                @php
                                                    $isSelected = old('target_landing_pages') 
                                                        ? in_array($landingPage->slug, old('target_landing_pages')) 
                                                        : ($popup->target_landing_pages && in_array($landingPage->slug, $popup->target_landing_pages));
                                                @endphp
                                                <option value="{{ $landingPage->slug }}" {{ $isSelected ? 'selected' : '' }}>
                                                    {{ $landingPage->custom_title ?: $landingPage->slug }} 
                                                    <small>({{ $landingPage->slug }})</small>
                                                </option>
                                            @endforeach
                                        </select>
                                        <small class="form-text text-muted">
                                            Hold Ctrl/Cmd to select multiple pages.
                                        </small>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Analytics -->
                        <div class="card">
                            <div class="card-header">
                                <h6 class="mb-0">Analytics</h6>
                            </div>
                            <div class="card-body text-center">
                                <div class="row">
                                    <div class="col-6">
                                        <h4 class="text-primary">{{ number_format($popup->views_count) }}</h4>
                                        <small>Views</small>
                                    </div>
                                    <div class="col-6">
                                        <h4 class="text-success">{{ number_format($popup->submissions_count) }}</h4>
                                        <small>Conversions</small>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="form-group">
                    <button type="submit" class="btn btn-primary">
                        <i class="fas fa-save"></i> Update Popup
                    </button>
                    <a href="{{ route('admin.popups.show', $popup) }}" class="btn btn-secondary">
                        <i class="fas fa-times"></i> Cancel
                    </a>
                </div>
            </form>
        </div>
    </div>
</div>

@push('script')
<script>
document.addEventListener('DOMContentLoaded', function() {
    const includeLeadForm = document.getElementById('include_lead_form');
    const leadFormSection = document.getElementById('lead_form_section');
    
    includeLeadForm.addEventListener('change', function() {
        leadFormSection.style.display = this.checked ? 'block' : 'none';
    });

    // Toggle thank you page fields based on checkbox
    const useCustomThankYouPage = document.getElementById('use_custom_thank_you_page');
    const thankYouPageFields = document.getElementById('thank_you_page_fields');
    
    if (useCustomThankYouPage && thankYouPageFields) {
        useCustomThankYouPage.addEventListener('change', function() {
            thankYouPageFields.style.display = this.checked ? 'block' : 'none';
        });
    }

    // Toggle landing page selection based on show on all pages
    const showOnAllPages = document.getElementById('show_on_all_pages');
    const landingPageSelection = document.getElementById('landing_page_selection');
    
    if (showOnAllPages && landingPageSelection) {
        showOnAllPages.addEventListener('change', function() {
            if (this.checked) {
                landingPageSelection.style.display = 'none';
            } else {
                landingPageSelection.style.display = 'block';
            }
        });
    }
});
</script>
@endpush
@endsection