@extends('backend.master')


@section('title', 'Analytics Settings')

@section('content')
<!-- Content Header (Page header) -->
<section class="content-header">
    <div class="container-fluid">
        <div class="row mb-2">
            <div class="col-sm-6">
                <h1>Analytics & Tracking Settings</h1>
            </div>
            <div class="col-sm-6">
                <ol class="breadcrumb float-sm-right">
                    <li class="breadcrumb-item"><a href="{{ route('home') }}">Home</a></li>
                    <li class="breadcrumb-item active">Analytics Settings</li>
                </ol>
            </div>
        </div>
    </div>
</section>

<!-- Main content -->
<section class="content">
    <div class="container-fluid">
        @if(session('success'))
            <div class="alert alert-success alert-dismissible">
                <button type="button" class="close" data-dismiss="alert" aria-hidden="true">&times;</button>
                <h5><i class="icon fas fa-check"></i> Success!</h5>
                {{ session('success') }}
            </div>
        @endif

        @if(session('error'))
            <div class="alert alert-danger alert-dismissible">
                <button type="button" class="close" data-dismiss="alert" aria-hidden="true">&times;</button>
                <h5><i class="icon fas fa-ban"></i> Error!</h5>
                {{ session('error') }}
            </div>
        @endif

            <div class="row">
                <div class="col-12">
                    <div class="card card-primary card-outline card-tabs">
                        <div class="card-header p-0 pt-1 border-bottom-0">
                            <ul class="nav nav-tabs" id="analytics-tabs" role="tablist">
                                <li class="nav-item">
                                    <a class="nav-link active" id="config-tab" data-toggle="pill" href="#config" role="tab" aria-controls="config" aria-selected="true">
                                        <i class="fas fa-cog"></i> Configuration
                                    </a>
                                </li>
                                <li class="nav-item">
                                    <a class="nav-link" id="docs-tab" data-toggle="pill" href="#docs" role="tab" aria-controls="docs" aria-selected="false">
                                        <i class="fas fa-book"></i> Implementation Guide
                                    </a>
                                </li>
                                <li class="nav-item">
                                    <a class="nav-link" id="status-tab" data-toggle="pill" href="#status" role="tab" aria-controls="status" aria-selected="false">
                                        <i class="fas fa-chart-bar"></i> Status & Analytics
                                    </a>
                                </li>
                            </ul>
                        </div>
                        <div class="card-body">
                            <div class="tab-content" id="analytics-tabContent">
                                <!-- Configuration Tab -->
                                <div class="tab-pane fade show active" id="config" role="tabpanel" aria-labelledby="config-tab">
                                    <div class="row">
                                        <div class="col-lg-8 mx-auto">
                                            <form action="{{ route('admin.analytics.update') }}" method="POST">
                                                @csrf
                                                @method('PUT')
                                                
                                                <div class="row">
                                                    <div class="col-md-6">
                                                        <div class="form-group">
                                                            <label for="tracking_enabled">
                                                                Enable Tracking
                                                            </label>
                                                            <div class="custom-control custom-switch">
                                                                <input type="checkbox" class="custom-control-input" 
                                                                       id="tracking_enabled" name="tracking_enabled" 
                                                                       value="1" {{ ($config['tracking_enabled'] ?? true) ? 'checked' : '' }}>
                                                                <label class="custom-control-label" for="tracking_enabled">
                                                                    Enable GA4 tracking across the site
                                                                </label>
                                                            </div>
                                                        </div>
                                                    </div>
                                                    
                                                    <div class="col-md-6">
                                                        <div class="form-group">
                                                            <label for="debug_mode">
                                                                <i class="fas fa-bug text-warning"></i>
                                                                Debug Mode
                                                            </label>
                                                            <div class="custom-control custom-switch">
                                                                <input type="checkbox" class="custom-control-input" 
                                                                       id="debug_mode" name="debug_mode" 
                                                                       value="1" {{ ($config['debug_mode'] ?? false) ? 'checked' : '' }}>
                                                                <label class="custom-control-label" for="debug_mode">
                                                                    Enable debug logging
                                                                </label>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>

                                                <div class="form-group">
                                                    <label for="ga4_measurement_id">
                                                        <i class="fab fa-google text-danger"></i>
                                                        GA4 Measurement ID
                                                    </label>
                                                    <input type="text" class="form-control @error('ga4_measurement_id') is-invalid @enderror" 
                                                           id="ga4_measurement_id" name="ga4_measurement_id" 
                                                           value="{{ old('ga4_measurement_id', $config['ga4_measurement_id']) }}"
                                                           placeholder="G-XXXXXXXXXX">
                                                    <small class="form-text text-muted">
                                                        <i class="fas fa-info-circle"></i> Find this in Google Analytics → Admin → Data Streams → Web → Measurement ID
                                                    </small>
                                                    @error('ga4_measurement_id')
                                                        <div class="invalid-feedback">{{ $message }}</div>
                                                    @enderror
                                                </div>

                                                <div class="form-group">
                                                    <label for="gtm_container_id">
                                                        <i class="fas fa-tags text-info"></i>
                                                        Google Tag Manager Container ID
                                                    </label>
                                                    <input type="text" class="form-control @error('gtm_container_id') is-invalid @enderror" 
                                                           id="gtm_container_id" name="gtm_container_id" 
                                                           value="{{ old('gtm_container_id', $config['gtm_container_id']) }}"
                                                           placeholder="GTM-XXXXXXX">
                                                    <small class="form-text text-muted">
                                                        <i class="fas fa-info-circle"></i> Find this in Google Tag Manager → Container settings
                                                    </small>
                                                    @error('gtm_container_id')
                                                        <div class="invalid-feedback">{{ $message }}</div>
                                                    @enderror
                                                </div>

                                                <div class="form-group">
                                                    <label for="ga4_api_secret">
                                                        <i class="fas fa-key text-warning"></i>
                                                        GA4 API Secret <span class="text-muted">(Optional - For Server-side Events)</span>
                                                    </label>
                                                    <input type="text" class="form-control @error('ga4_api_secret') is-invalid @enderror" 
                                                           id="ga4_api_secret" name="ga4_api_secret" 
                                                           value="{{ old('ga4_api_secret', $config['ga4_api_secret']) }}"
                                                           placeholder="Enter API Secret for enhanced server-side tracking">
                                                    <small class="form-text text-muted">
                                                        <i class="fas fa-info-circle"></i> Find this in Google Analytics → Admin → Data Streams → Web → Measurement Protocol API secrets
                                                    </small>
                                                    @error('ga4_api_secret')
                                                        <div class="invalid-feedback">{{ $message }}</div>
                                                    @enderror
                                                </div>

                                                <div class="form-group">
                                                    <label for="ga4_default_currency">
                                                        <i class="fas fa-money-bill text-success"></i>
                                                        Default Currency
                                                    </label>
                                                    <select class="form-control @error('ga4_default_currency') is-invalid @enderror" 
                                                            id="ga4_default_currency" name="ga4_default_currency">
                                                        <option value="BDT" {{ ($config['ga4_default_currency'] ?? 'BDT') === 'BDT' ? 'selected' : '' }}>BDT (Bangladeshi Taka)</option>
                                                        <option value="USD" {{ ($config['ga4_default_currency'] ?? 'BDT') === 'USD' ? 'selected' : '' }}>USD (US Dollar)</option>
                                                        <option value="EUR" {{ ($config['ga4_default_currency'] ?? 'BDT') === 'EUR' ? 'selected' : '' }}>EUR (Euro)</option>
                                                        <option value="GBP" {{ ($config['ga4_default_currency'] ?? 'BDT') === 'GBP' ? 'selected' : '' }}>GBP (British Pound)</option>
                                                        <option value="INR" {{ ($config['ga4_default_currency'] ?? 'BDT') === 'INR' ? 'selected' : '' }}>INR (Indian Rupee)</option>
                                                    </select>
                                                    @error('ga4_default_currency')
                                                        <div class="invalid-feedback">{{ $message }}</div>
                                                    @enderror
                                                </div>

                                                <!-- Sales Tracking Settings -->
                                                <div class="card mt-4">
                                                    <div class="card-header bg-primary">
                                                        <h5 class="mb-0 text-white">
                                                            <i class="fas fa-shopping-cart"></i> Sales Tracking Settings
                                                        </h5>
                                                    </div>
                                                    <div class="card-body">
                                                        <div class="row">
                                                            <div class="col-md-4">
                                                                <div class="form-group">
                                                                    <label for="track_purchases">
                                                                        <i class="fas fa-receipt text-success"></i>
                                                                        Track Purchases
                                                                    </label>
                                                                    <div class="custom-control custom-switch">
                                                                        <input type="checkbox" class="custom-control-input" 
                                                                               id="track_purchases" name="track_purchases" 
                                                                               value="1" {{ ($config['track_purchases'] ?? true) ? 'checked' : '' }}>
                                                                        <label class="custom-control-label" for="track_purchases">
                                                                            Track purchase events
                                                                        </label>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                            <div class="col-md-4">
                                                                <div class="form-group">
                                                                    <label for="track_checkout">
                                                                        <i class="fas fa-credit-card text-info"></i>
                                                                        Track Checkout
                                                                    </label>
                                                                    <div class="custom-control custom-switch">
                                                                        <input type="checkbox" class="custom-control-input" 
                                                                               id="track_checkout" name="track_checkout" 
                                                                               value="1" {{ ($config['track_checkout'] ?? true) ? 'checked' : '' }}>
                                                                        <label class="custom-control-label" for="track_checkout">
                                                                            Track checkout events
                                                                        </label>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                            <div class="col-md-4">
                                                                <div class="form-group">
                                                                    <label for="track_view_item">
                                                                        <i class="fas fa-eye text-warning"></i>
                                                                        Track Item Views
                                                                    </label>
                                                                    <div class="custom-control custom-switch">
                                                                        <input type="checkbox" class="custom-control-input" 
                                                                               id="track_view_item" name="track_view_item" 
                                                                               value="1" {{ ($config['track_view_item'] ?? true) ? 'checked' : '' }}>
                                                                        <label class="custom-control-label" for="track_view_item">
                                                                            Track item view events
                                                                        </label>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>

                                                <!-- Event Tracking Settings -->
                                                <div class="card mt-4">
                                                    <div class="card-header bg-success">
                                                        <h5 class="mb-0 text-white">
                                                            <i class="fas fa-chart-line"></i> Event Tracking Settings
                                                        </h5>
                                                    </div>
                                                    <div class="card-body">
                                                        <div class="row">
                                                            <div class="col-md-6">
                                                                <div class="form-group">
                                                                    <label for="track_course_view">
                                                                        <i class="fas fa-book-open text-primary"></i>
                                                                        Track Course Views
                                                                    </label>
                                                                    <div class="custom-control custom-switch">
                                                                        <input type="checkbox" class="custom-control-input" 
                                                                               id="track_course_view" name="track_course_view" 
                                                                               value="1" {{ ($config['track_course_view'] ?? true) ? 'checked' : '' }}>
                                                                        <label class="custom-control-label" for="track_course_view">
                                                                            Track course page views
                                                                        </label>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                            <div class="col-md-6">
                                                                <div class="form-group">
                                                                    <label for="track_enrollment">
                                                                        <i class="fas fa-user-plus text-success"></i>
                                                                        Track Enrollments
                                                                    </label>
                                                                    <div class="custom-control custom-switch">
                                                                        <input type="checkbox" class="custom-control-input" 
                                                                               id="track_enrollment" name="track_enrollment" 
                                                                               value="1" {{ ($config['track_enrollment'] ?? true) ? 'checked' : '' }}>
                                                                        <label class="custom-control-label" for="track_enrollment">
                                                                            Track course enrollments
                                                                        </label>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                            <div class="col-md-6">
                                                                <div class="form-group">
                                                                    <label for="track_video_play">
                                                                        <i class="fas fa-play text-danger"></i>
                                                                        Track Video Play
                                                                    </label>
                                                                    <div class="custom-control custom-switch">
                                                                        <input type="checkbox" class="custom-control-input" 
                                                                               id="track_video_play" name="track_video_play" 
                                                                               value="1" {{ ($config['track_video_play'] ?? true) ? 'checked' : '' }}>
                                                                        <label class="custom-control-label" for="track_video_play">
                                                                            Track video play events
                                                                        </label>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                            <div class="col-md-6">
                                                                <div class="form-group">
                                                                    <label for="track_quiz">
                                                                        <i class="fas fa-question-circle text-info"></i>
                                                                        Track Quiz Completion
                                                                    </label>
                                                                    <div class="custom-control custom-switch">
                                                                        <input type="checkbox" class="custom-control-input" 
                                                                               id="track_quiz" name="track_quiz" 
                                                                               value="1" {{ ($config['track_quiz'] ?? true) ? 'checked' : '' }}>
                                                                        <label class="custom-control-label" for="track_quiz">
                                                                            Track quiz completions
                                                                        </label>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>

                                                <!-- Custom Events Settings -->
                                                <div class="card mt-4">
                                                    <div class="card-header bg-purple">
                                                        <h5 class="mb-0 text-white">
                                                            <i class="fas fa-fire"></i> Custom Events Settings
                                                        </h5>
                                                    </div>
                                                    <div class="card-body">
                                                        <div class="row">
                                                            <div class="col-md-6">
                                                                <div class="form-group">
                                                                    <label for="track_popup_form_submission">
                                                                        <i class="fas fa-window-maximize text-purple"></i>
                                                                        Track Popup Form Submissions
                                                                    </label>
                                                                    <div class="custom-control custom-switch">
                                                                        <input type="checkbox" class="custom-control-input" 
                                                                               id="track_popup_form_submission" name="track_popup_form_submission" 
                                                                               value="1" {{ ($config['track_popup_form_submission'] ?? true) ? 'checked' : '' }}>
                                                                        <label class="custom-control-label" for="track_popup_form_submission">
                                                                            Track popup lead form submissions
                                                                        </label>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                            <div class="col-md-6">
                                                                <div class="form-group">
                                                                    <label for="track_landing_lead_form_submission">
                                                                        <i class="fas fa-file-alt text-orange"></i>
                                                                        Track Landing Lead Form Submissions
                                                                    </label>
                                                                    <div class="custom-control custom-switch">
                                                                        <input type="checkbox" class="custom-control-input" 
                                                                               id="track_landing_lead_form_submission" name="track_landing_lead_form_submission" 
                                                                               value="1" {{ ($config['track_landing_lead_form_submission'] ?? true) ? 'checked' : '' }}>
                                                                        <label class="custom-control-label" for="track_landing_lead_form_submission">
                                                                            Track landing page lead form submissions
                                                                        </label>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                            <div class="col-md-6">
                                                                <div class="text-muted">
                                                                    <h6><i class="fas fa-chart-bar"></i> Event Data Collected:</h6>
                                                                    <ul class="small">
                                                                        <li><strong>Popup Forms:</strong> Popup ID and title, user contact information</li>
                                                                        <li><strong>Landing Page Forms:</strong> Landing page slug and title, course information</li>
                                                                        <li>Page context (URL, title, type)</li>
                                                                        <li>Course information (if applicable)</li>
                                                                        <li>UTM campaign parameters</li>
                                                                        <li>Referrer and user agent data</li>
                                                                        <li>Form source identification (popup vs landing page)</li>
                                                                    </ul>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>

                                                <div class="form-group text-center">
                                                    <button type="submit" class="btn btn-primary btn-lg mr-3">
                                                        <i class="fas fa-save"></i>
                                                        Save Settings
                                                    </button>
                                                    <button type="button" class="btn btn-info btn-lg" onclick="testConfiguration()">
                                                        <i class="fas fa-vial"></i>
                                                        Test Configuration
                                                    </button>
                                                </div>
                                            </form>
                                        </div>
                                    </div>
                                </div>

                                <!-- Implementation Guide Tab -->
                                <div class="tab-pane fade" id="docs" role="tabpanel" aria-labelledby="docs-tab">
                                    <div class="row">
                                        <div class="col-lg-10 mx-auto">
                                            <h4><i class="fas fa-rocket text-primary"></i> Step-by-Step Implementation Guide</h4>
                                            <p class="text-muted">Follow this comprehensive guide to implement GA4 analytics with server-side tracking in your Laravel application.</p>
                                            
                                            <!-- Step 1 -->
                                            <div class="card mt-3">
                                                <div class="card-header bg-primary">
                                                    <h5 class="mb-0"><i class="fas fa-google"></i> Step 1: Create Google Analytics 4 Property</h5>
                                                </div>
                                                <div class="card-body">
                                                    <ol>
                                                        <li>Go to <a href="https://analytics.google.com" target="_blank">Google Analytics</a></li>
                                                        <li>Click <strong>Admin</strong> (gear icon in bottom left)</li>
                                                        <li>Click <strong>Create Property</strong></li>
                                                        <li>Enter property name and select your country/timezone</li>
                                                        <li>Choose business category and size</li>
                                                        <li>Select <strong>Web</strong> as platform</li>
                                                        <li>Enter your website URL</li>
                                                        <li>Copy the <strong>Measurement ID</strong> (format: G-XXXXXXXXXX)</li>
                                                    </ol>
                                                    <div class="alert alert-info">
                                                        <i class="fas fa-lightbulb"></i> <strong>Important:</strong> Keep your Measurement ID safe - you'll need it for the configuration above.
                                                    </div>
                                                </div>
                                            </div>

                                            <!-- Step 2 -->
                                            <div class="card mt-3">
                                                <div class="card-header bg-info">
                                                    <h5 class="mb-0"><i class="fas fa-tags"></i> Step 2: Create Google Tag Manager Container</h5>
                                                </div>
                                                <div class="card-body">
                                                    <ol>
                                                        <li>Go to <a href="https://tagmanager.google.com" target="_blank">Google Tag Manager</a></li>
                                                        <li>Click <strong>Create Account</strong></li>
                                                        <li>Enter account name and country</li>
                                                        <li>Enter container name (your website name)</li>
                                                        <li>Select <strong>Web</strong> as target platform</li>
                                                        <li>Copy the <strong>Container ID</strong> (format: GTM-XXXXXXX)</li>
                                                    </ol>
                                                </div>
                                            </div>

                                            <!-- Step 3 -->
                                            <div class="card mt-3">
                                                <div class="card-header bg-success">
                                                    <h5 class="mb-0"><i class="fas fa-cogs"></i> Step 3: Configure GTM Variables</h5>
                                                </div>
                                                <div class="card-body">
                                                    <p>Create these variables in Google Tag Manager:</p>
                                                    <div class="table-responsive">
                                                        <table class="table table-striped">
                                                            <thead>
                                                                <tr>
                                                                    <th>Variable Name</th>
                                                                    <th>Type</th>
                                                                    <th>Configuration</th>
                                                                </tr>
                                                            </thead>
                                                            <tbody>
                                                                <tr>
                                                                    <td><strong>GA4 Measurement ID</strong></td>
                                                                    <td>Constant</td>
                                                                    <td>Your G-XXXXXXXXXX ID</td>
                                                                </tr>
                                                                <tr>
                                                                    <td><strong>Ecommerce Items</strong></td>
                                                                    <td>Data Layer Variable</td>
                                                                    <td>ecommerce.items</td>
                                                                </tr>
                                                                <tr>
                                                                    <td><strong>Ecommerce Value</strong></td>
                                                                    <td>Data Layer Variable</td>
                                                                    <td>ecommerce.value</td>
                                                                </tr>
                                                                <tr>
                                                                    <td><strong>Ecommerce Currency</strong></td>
                                                                    <td>Data Layer Variable</td>
                                                                    <td>ecommerce.currency</td>
                                                                </tr>
                                                                <tr>
                                                                    <td><strong>Transaction ID</strong></td>
                                                                    <td>Data Layer Variable</td>
                                                                    <td>ecommerce.transaction_id</td>
                                                                </tr>
                                                                <tr>
                                                                    <td><strong>Payment Type</strong></td>
                                                                    <td>Data Layer Variable</td>
                                                                    <td>ecommerce.payment_type</td>
                                                                </tr>
                                                                <tr>
                                                                    <td><strong>Coupon Code</strong></td>
                                                                    <td>Data Layer Variable</td>
                                                                    <td>ecommerce.coupon</td>
                                                                </tr>
                                                            </tbody>
                                                        </table>
                                                    </div>
                                                </div>
                                            </div>
                                            <!-- Step 4 -->
                                            <div class="card mt-3">
                                                <div class="card-header bg-warning">
                                                    <h5 class="mb-0"><i class="fas fa-crosshairs"></i> Step 4: Create GTM Triggers</h5>
                                                </div>
                                                <div class="card-body">
                                                    <p>Create these triggers to capture ecommerce events:</p>
                                                    <div class="table-responsive">
                                                        <table class="table table-striped">
                                                            <thead>
                                                                <tr>
                                                                    <th>Trigger Name</th>
                                                                    <th>Type</th>
                                                                    <th>Configuration</th>
                                                                </tr>
                                                            </thead>
                                                            <tbody>
                                                                <tr>
                                                                    <td><strong>Begin Checkout</strong></td>
                                                                    <td>Custom Event</td>
                                                                    <td>Event name: <code>begin_checkout</code></td>
                                                                </tr>
                                                                <tr>
                                                                    <td><strong>Add Payment Info</strong></td>
                                                                    <td>Custom Event</td>
                                                                    <td>Event name: <code>add_payment_info</code></td>
                                                                </tr>
                                                                <tr>
                                                                    <td><strong>Purchase</strong></td>
                                                                    <td>Custom Event</td>
                                                                    <td>Event name: <code>purchase</code></td>
                                                                </tr>
                                                                <tr>
                                                                    <td><strong>View Item</strong></td>
                                                                    <td>Custom Event</td>
                                                                    <td>Event name: <code>view_item</code></td>
                                                                </tr>
                                                            </tbody>
                                                        </table>
                                                    </div>
                                                </div>
                                            </div>

                                            <!-- Step 5 -->
                                            <div class="card mt-3">
                                                <div class="card-header bg-danger">
                                                    <h5 class="mb-0"><i class="fas fa-tag"></i> Step 5: Create GA4 Event Tags</h5>
                                                </div>
                                                <div class="card-body">
                                                    <p>For each trigger above, create a GA4 Event tag with these parameters:</p>
                                                    <div class="table-responsive">
                                                        <table class="table table-striped">
                                                            <thead>
                                                                <tr>
                                                                    <th>Parameter Name</th>
                                                                    <th>Value</th>
                                                                    <th>Required</th>
                                                                </tr>
                                                            </thead>
                                                            <tbody>
                                                                <tr>
                                                                    <td><strong>currency</strong></td>
                                                                    <td><code>@{{Ecommerce Currency@}}</code></td>
                                                                    <td>Yes</td>
                                                                </tr>
                                                                <tr>
                                                                    <td><strong>value</strong></td>
                                                                    <td><code>@{{Ecommerce Value@}}</code></td>
                                                                    <td>Yes</td>
                                                                </tr>
                                                                <tr>
                                                                    <td><strong>items</strong></td>
                                                                    <td><code>@{{Ecommerce Items@}}</code></td>
                                                                    <td>Yes</td>
                                                                </tr>
                                                                <tr>
                                                                    <td><strong>transaction_id</strong></td>
                                                                    <td><code>@{{Transaction ID@}}</code></td>
                                                                    <td>Purchase only</td>
                                                                </tr>
                                                                <tr>
                                                                    <td><strong>payment_type</strong></td>
                                                                    <td><code>@{{Payment Type@}}</code></td>
                                                                    <td>Add Payment Info only</td>
                                                                </tr>
                                                                <tr>
                                                                    <td><strong>coupon</strong></td>
                                                                    <td><code>@{{Coupon Code@}}</code></td>
                                                                    <td>When available</td>
                                                                </tr>
                                                            </tbody>
                                                        </table>
                                                    </div>
                                                </div>
                                            </div>

                                            <!-- Step 6 -->
                                            <div class="card mt-3">
                                                <div class="card-header bg-secondary">
                                                    <h5 class="mb-0"><i class="fas fa-server"></i> Step 6: Environment Configuration</h5>
                                                </div>
                                                <div class="card-body">
                                                    <p>Add these variables to your <code>.env</code> file:</p>
                                                    <pre class="bg-dark text-light p-3 rounded"><code># Google Analytics 4 Configuration
GA4_MEASUREMENT_ID=G-XXXXXXXXXX
GTM_CONTAINER_ID=GTM-XXXXXXX
GA4_API_SECRET=your_api_secret_here
GA4_DEBUG_MODE=false
GA4_TRACKING_ENABLED=true
GA4_DEFAULT_CURRENCY=BDT
GA4_TRACK_PURCHASES=true
GA4_TRACK_CHECKOUT=true
GA4_TRACK_VIEW_ITEM=true
GA4_TRACK_COURSE_VIEW=true
GA4_TRACK_ENROLLMENT=true
GA4_TRACK_VIDEO_PLAY=true
GA4_TRACK_QUIZ=true
GA4_TRACK_POPUP_FORM_SUBMISSION=true
GA4_TRACK_LANDING_LEAD_FORM_SUBMISSION=true</code></pre>
                                                    <div class="alert alert-info mt-3">
                                                        <i class="fas fa-info-circle"></i> <strong>Server-side Tracking:</strong> The GA4_API_SECRET enables server-side event sending via Google's Measurement Protocol, providing more reliable analytics data. Get your API secret from GA4 → Admin → Data Streams → Web → Measurement Protocol API secrets.
                                                    </div>
                                                </div>
                                            </div>

                                            <!-- Step 7 -->
                                            <div class="card mt-3">
                                                <div class="card-header bg-dark">
                                                    <h5 class="mb-0 text-white"><i class="fas fa-check-circle"></i> Step 7: Test Implementation</h5>
                                                </div>
                                                <div class="card-body">
                                                    <ol>
                                                        <li>Configure the IDs in the Configuration tab above</li>
                                                        <li>Click "Test Configuration" to verify setup</li>
                                                        <li>Use GTM Preview mode to test events</li>
                                                        <li>Check GA4 Real-time reports to confirm data flow</li>
                                                        <li>Test a complete purchase flow</li>
                                                    </ol>
                                                    <div class="alert alert-success">
                                                        <i class="fas fa-thumbs-up"></i> <strong>Pro Tip:</strong> Enable debug mode during testing to see detailed logs in Laravel logs.
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <!-- Status & Analytics Tab -->
                                <div class="tab-pane fade" id="status" role="tabpanel" aria-labelledby="status-tab">
                                    <div class="row">
                                        <div class="col-lg-6">
                                            <div class="card card-info">
                                                <div class="card-header">
                                                    <h3 class="card-title">
                                                        <i class="fas fa-info-circle"></i>
                                                        Configuration Status
                                                    </h3>
                                                </div>
                                                <div class="card-body">
                                                    <div class="status-indicators">
                                                        <div class="status-item">
                                                            <i class="fas fa-circle {{ $config['ga4_measurement_id'] ? 'text-success' : 'text-danger' }}"></i>
                                                            GA4 ID: {{ $config['ga4_measurement_id'] ? 'Configured' : 'Missing' }}
                                                        </div>
                                                        <div class="status-item">
                                                            <i class="fas fa-circle {{ $config['gtm_container_id'] ? 'text-success' : 'text-danger' }}"></i>
                                                            GTM ID: {{ $config['gtm_container_id'] ? 'Configured' : 'Missing' }}
                                                        </div>
                                                        <div class="status-item">
                                                            <i class="fas fa-circle {{ $config['tracking_enabled'] ? 'text-success' : 'text-warning' }}"></i>
                                                            Tracking: {{ $config['tracking_enabled'] ? 'Enabled' : 'Disabled' }}
                                                        </div>
                                                        <div class="status-item">
                                                            <i class="fas fa-circle {{ $config['debug_mode'] ? 'text-info' : 'text-muted' }}"></i>
                                                            Debug Mode: {{ $config['debug_mode'] ? 'Enabled' : 'Disabled' }}
                                                        </div>
                                                        <div class="status-item">
                                                            <i class="fas fa-circle text-success"></i>
                                                            Currency: {{ $config['ga4_default_currency'] ?? 'BDT' }}
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                            
                                            <div class="card card-primary">
                                                <div class="card-header">
                                                    <h3 class="card-title">
                                                        <i class="fas fa-shopping-cart"></i>
                                                        Sales Tracking Status
                                                    </h3>
                                                </div>
                                                <div class="card-body">
                                                    <div class="status-indicators">
                                                        <div class="status-item">
                                                            <i class="fas fa-circle {{ $config['track_purchases'] ? 'text-success' : 'text-danger' }}"></i>
                                                            Purchase Tracking: {{ $config['track_purchases'] ? 'Enabled' : 'Disabled' }}
                                                        </div>
                                                        <div class="status-item">
                                                            <i class="fas fa-circle {{ $config['track_checkout'] ? 'text-success' : 'text-danger' }}"></i>
                                                            Checkout Tracking: {{ $config['track_checkout'] ? 'Enabled' : 'Disabled' }}
                                                        </div>
                                                        <div class="status-item">
                                                            <i class="fas fa-circle {{ $config['track_view_item'] ? 'text-success' : 'text-danger' }}"></i>
                                                            Item View Tracking: {{ $config['track_view_item'] ? 'Enabled' : 'Disabled' }}
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        
                                        <div class="col-lg-6">
                                            <div class="card card-success">
                                                <div class="card-header">
                                                    <h3 class="card-title">
                                                        <i class="fas fa-chart-line"></i>
                                                        Event Tracking Status
                                                    </h3>
                                                </div>
                                                <div class="card-body">
                                                    <div class="status-indicators">
                                                        <div class="status-item">
                                                            <i class="fas fa-circle {{ $config['track_course_view'] ? 'text-success' : 'text-danger' }}"></i>
                                                            Course View Tracking: {{ $config['track_course_view'] ? 'Enabled' : 'Disabled' }}
                                                        </div>
                                                        <div class="status-item">
                                                            <i class="fas fa-circle {{ $config['track_enrollment'] ? 'text-success' : 'text-danger' }}"></i>
                                                            Enrollment Tracking: {{ $config['track_enrollment'] ? 'Enabled' : 'Disabled' }}
                                                        </div>
                                                        <div class="status-item">
                                                            <i class="fas fa-circle {{ $config['track_video_play'] ? 'text-success' : 'text-danger' }}"></i>
                                                            Video Play Tracking: {{ $config['track_video_play'] ? 'Enabled' : 'Disabled' }}
                                                        </div>
                                                        <div class="status-item">
                                                            <i class="fas fa-circle {{ $config['track_quiz'] ? 'text-success' : 'text-danger' }}"></i>
                                                            Quiz Tracking: {{ $config['track_quiz'] ? 'Enabled' : 'Disabled' }}
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                            
                                            <div class="card card-warning">
                                                <div class="card-header">
                                                    <h3 class="card-title">
                                                        <i class="fas fa-chart-bar"></i>
                                                        Quick Analytics
                                                    </h3>
                                                </div>
                                                <div class="card-body">
                                                    <div class="analytics-widget">
                                                        <div class="metric">
                                                            <span class="metric-label">Orders Today</span>
                                                            <span class="metric-value">{{ \App\Models\Order::whereDate('created_at', today())->count() }}</span>
                                                        </div>
                                                        <div class="metric">
                                                            <span class="metric-label">Revenue Today</span>
                                                            <span class="metric-value">৳{{ number_format(\App\Models\Order::whereDate('created_at', today())->sum('amount')) }}</span>
                                                        </div>
                                                        <div class="metric">
                                                            <span class="metric-label">Active Students</span>
                                                            <span class="metric-value">{{ \App\Models\Student::where('created_at', '>=', now()->subDays(30))->count() }}</span>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

@push('style')
<style>
/* Tab styling */
.nav-tabs .nav-link {
    border-radius: 0.25rem 0.25rem 0 0;
    font-weight: 500;
}

.nav-tabs .nav-link.active {
    background-color: #007bff;
    border-color: #007bff;
    color: white;
}

.card-header.bg-primary,
.card-header.bg-info,
.card-header.bg-success,
.card-header.bg-warning,
.card-header.bg-danger,
.card-header.bg-secondary,
.card-header.bg-dark {
    color: white;
}

/* Status indicators styling */
.status-indicators {
    font-size: 1rem;
}

.status-item {
    margin-bottom: 0.8rem;
    padding: 0.5rem;
    background: rgba(0,0,0,0.03);
    border-radius: 4px;
    display: flex;
    align-items: center;
    transition: all 0.3s ease;
}

.status-item i {
    margin-right: 10px;
}

.status-item:hover {
    background: rgba(0,0,0,0.08);
    transform: translateX(2px);
}

/* Analytics widget styling */
.analytics-widget .metric {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 1rem;
    padding: 0.75rem;
    background: rgba(0,0,0,0.05);
    border-radius: 6px;
    border-left: 4px solid #28a745;
    transition: all 0.3s ease;
}

.analytics-widget .metric:hover {
    background: rgba(0,0,0,0.1);
    transform: translateX(2px);
}

.metric-label {
    font-size: 0.9rem;
    color: #666;
    font-weight: 500;
}

.metric-value {
    font-weight: bold;
    font-size: 1.1rem;
    color: #28a745;
}

/* Test results styling */
.test-results {
    margin-top: 20px;
    margin-bottom: 20px;
}

.test-result-item {
    padding: 12px 16px;
    margin-bottom: 10px;
    border-radius: 6px;
    display: flex;
    align-items: center;
    font-weight: 500;
    transition: all 0.3s ease;
}

.test-result-item.success {
    background-color: #d4edda;
    color: #155724;
    border: 1px solid #c3e6cb;
}

.test-result-item.error {
    background-color: #f8d7da;
    color: #721c24;
    border: 1px solid #f5c6cb;
}

.test-result-item i {
    margin-right: 12px;
    font-size: 1.1rem;
}

.test-result-item:hover {
    transform: translateX(3px);
    box-shadow: 0 2px 5px rgba(0,0,0,0.1);
}

/* Enhanced toggle styling */
.custom-control-switch .custom-control-input:checked ~ .custom-control-label::before {
    background-color: #28a745;
    border-color: #28a745;
    transition: all 0.3s ease;
}

.custom-control-switch .custom-control-input:focus ~ .custom-control-label::before {
    box-shadow: 0 0 0 0.2rem rgba(40, 167, 69, 0.25);
}

.disabled-section {
    opacity: 0.6;
    pointer-events: none;
    background-color: rgba(0,0,0,0.05);
    border-radius: 8px;
    transition: all 0.3s ease;
}

.disabled-section .custom-control-label {
    color: #999;
}

/* Form group enhancements */
.form-group {
    transition: all 0.3s ease;
}

.form-group:hover {
    background-color: rgba(0,0,0,0.02);
    border-radius: 6px;
    padding: 0.5rem;
    margin: -0.5rem;
    margin-bottom: 0.5rem;
}

/* Card enhancements */
.card {
    transition: all 0.3s ease;
    border: 1px solid rgba(0,0,0,0.125);
}

.card:hover {
    box-shadow: 0 4px 8px rgba(0,0,0,0.1);
    transform: translateY(-2px);
}

/* Button enhancements */
.btn {
    transition: all 0.3s ease;
}

.btn:hover {
    transform: translateY(-1px);
    box-shadow: 0 2px 4px rgba(0,0,0,0.2);
}

/* Pre code styling */
pre code {
    font-size: 0.85rem;
    line-height: 1.4;
}

/* Table styling */
.table th {
    border-top: none;
    font-weight: 600;
    background-color: rgba(0,0,0,0.03);
}

.table td {
    vertical-align: middle;
}

.table-hover tbody tr:hover {
    background-color: rgba(0,0,0,0.075);
}

/* Alert styling */
.alert {
    border: none;
    border-left: 4px solid;
    border-radius: 6px;
}

.alert-info {
    border-left-color: #17a2b8;
}

.alert-success {
    border-left-color: #28a745;
}

.alert-warning {
    border-left-color: #ffc107;
}

.alert-danger {
    border-left-color: #dc3545;
}

/* Toggle notification animation */
@keyframes slideInRight {
    from {
        transform: translateX(100%);
        opacity: 0;
    }
    to {
        transform: translateX(0);
        opacity: 1;
    }
}

.toggle-notification {
    animation: slideInRight 0.3s ease-out;
}

/* Loading states */
.btn-loading {
    position: relative;
    pointer-events: none;
}

.btn-loading::after {
    content: '';
    position: absolute;
    top: 50%;
    left: 50%;
    width: 16px;
    height: 16px;
    margin-top: -8px;
    margin-left: -8px;
    border: 2px solid transparent;
    border-top-color: #fff;
    border-radius: 50%;
    animation: spin 0.8s linear infinite;
}

@keyframes spin {
    to {
        transform: rotate(360deg);
    }
}

/* Responsive design */
@media (max-width: 768px) {
    .nav-tabs {
        flex-direction: column;
    }
    
    .nav-tabs .nav-item {
        margin-bottom: 2px;
    }
    
    .metric {
        flex-direction: column;
        text-align: center;
    }
    
    .metric-label {
        margin-bottom: 5px;
    }
    
    .form-group:hover {
        margin: 0;
        padding: 0.5rem;
        margin-bottom: 1rem;
    }
    
    .card:hover {
        transform: none;
    }
}

/* Print styles */
@media print {
    .btn, .nav-tabs, .toggle-notification {
        display: none !important;
    }
    
    .card {
        border: 1px solid #000 !important;
        break-inside: avoid;
    }
}
</style>
@endpush

@push('script')
<script>
function testConfiguration() {
    const btn = event.target;
    const originalText = btn.innerHTML;
    btn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Testing...';
    btn.disabled = true;

    fetch('{{ route("admin.analytics.test") }}')
        .then(response => response.json())
        .then(data => {
            displayTestResults(data);
            // Switch to status tab to show results
            $('#status-tab').tab('show');
        })
        .catch(error => {
            console.error('Error:', error);
            displayTestResults({
                error: {
                    status: 'error',
                    message: 'Failed to test configuration'
                }
            });
        })
        .finally(() => {
            btn.innerHTML = originalText;
            btn.disabled = false;
        });
}

function displayTestResults(results) {
    // Remove existing results
    const existingResults = document.querySelector('.test-results');
    if (existingResults) {
        existingResults.remove();
    }

    // Create new results container
    const resultsContainer = document.createElement('div');
    resultsContainer.className = 'test-results';
    
    let resultsHtml = '<h5><i class="fas fa-clipboard-check"></i> Configuration Test Results</h5>';
    
    resultsHtml += Object.entries(results).map(([key, result]) => {
        const statusClass = result.status === 'success' ? 'success' : 'error';
        const icon = result.status === 'success' ? 'fa-check-circle' : 'fa-times-circle';
        
        return `
            <div class="test-result-item ${statusClass}">
                <i class="fas ${icon}"></i>
                <span><strong>${key.replace('_', ' ').toUpperCase()}:</strong> ${result.message}</span>
            </div>
        `;
    }).join('');
    
    resultsContainer.innerHTML = resultsHtml;
    
    // Insert in the status tab
    const statusTabContent = document.querySelector('#status');
    const firstCard = statusTabContent.querySelector('.row');
    statusTabContent.insertBefore(resultsContainer, firstCard);
}

// Enhanced toggle functionality
function initializeToggleInteractions() {
    // Master tracking toggle behavior
    const masterToggle = document.getElementById('tracking_enabled');
    const allToggles = document.querySelectorAll('input[type="checkbox"]:not(#tracking_enabled):not(#debug_mode)');
    
    if (masterToggle) {
        masterToggle.addEventListener('change', function() {
            const isEnabled = this.checked;
            
            // Enable/disable all other toggles based on master toggle
            allToggles.forEach(toggle => {
                toggle.disabled = !isEnabled;
                if (!isEnabled) {
                    toggle.checked = false;
                }
                
                // Add visual indication
                const cardBody = toggle.closest('.card-body');
                if (cardBody) {
                    if (isEnabled) {
                        cardBody.classList.remove('disabled-section');
                    } else {
                        cardBody.classList.add('disabled-section');
                    }
                }
            });
            
            // Show notification
            showToggleNotification(isEnabled ? 'All tracking enabled' : 'All tracking disabled', isEnabled ? 'success' : 'warning');
        });
        
        // Initialize state on page load
        masterToggle.dispatchEvent(new Event('change'));
    }
    
    // Add change listeners for individual toggles
    allToggles.forEach(toggle => {
        toggle.addEventListener('change', function() {
            const label = this.closest('.form-group').querySelector('label').textContent.trim();
            const status = this.checked ? 'enabled' : 'disabled';
            
            // Show individual toggle notification
            showToggleNotification(`${label} ${status}`, this.checked ? 'info' : 'secondary');
        });
    });
}

// Show toggle notifications
function showToggleNotification(message, type = 'info') {
    // Remove existing notifications
    const existingNotification = document.querySelector('.toggle-notification');
    if (existingNotification) {
        existingNotification.remove();
    }
    
    const notification = document.createElement('div');
    notification.className = `alert alert-${type} alert-dismissible fade show toggle-notification`;
    notification.style.cssText = 'position: fixed; top: 20px; right: 20px; z-index: 9999; min-width: 300px;';
    notification.innerHTML = `
        <button type="button" class="close" data-dismiss="alert" aria-label="Close">
            <span aria-hidden="true">&times;</span>
        </button>
        <i class="fas fa-toggle-on"></i> ${message}
    `;
    
    document.body.appendChild(notification);
    
    // Auto-remove after 3 seconds
    setTimeout(() => {
        if (notification.parentNode) {
            notification.remove();
        }
    }, 3000);
}

// Form validation enhancement
function enhanceFormValidation() {
    const form = document.querySelector('form');
    if (form) {
        form.addEventListener('submit', function(e) {
            const measurementId = document.getElementById('ga4_measurement_id').value;
            const containerId = document.getElementById('gtm_container_id').value;
            
            // Validate GA4 ID format
            if (measurementId && !measurementId.match(/^G-[A-Z0-9]+$/)) {
                e.preventDefault();
                showToggleNotification('Invalid GA4 Measurement ID format. Use G-XXXXXXXXXX', 'danger');
                return false;
            }
            
            // Validate GTM ID format
            if (containerId && !containerId.match(/^GTM-[A-Z0-9]+$/)) {
                e.preventDefault();
                showToggleNotification('Invalid GTM Container ID format. Use GTM-XXXXXXX', 'danger');
                return false;
            }
            
            // Show saving notification
            showToggleNotification('Saving settings...', 'info');
        });
    }
}

// Initialize tooltips and interactive features
$(document).ready(function() {
    $('[data-toggle="tooltip"]').tooltip();
    initializeToggleInteractions();
    enhanceFormValidation();
    
    // Add tooltips to toggle switches
    $('.custom-control-input').each(function() {
        const label = $(this).closest('.form-group').find('label').first().text().trim();
        $(this).attr('title', 'Toggle ' + label);
    });
    
    // Initialize tooltips for new elements
    $('.custom-control-input').tooltip({
        placement: 'top',
        trigger: 'hover'
    });
});
</script>
@endpush

@endsection