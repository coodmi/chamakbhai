@extends('frontend.master')

@section('title')
Settings
@endsection

@push('style')
<style>
    :root {
        --primary-color: #9144ff;
        --primary-light: rgba(145, 68, 255, 0.1);
        --primary-dark: #7c3aed;
        --success-color: #10b981;
        --warning-color: #f59e0b;
        --danger-color: #ef4444;
        --glass-bg: rgba(255, 255, 255, 0.1);
        --glass-border: rgba(255, 255, 255, 0.2);
        --text-primary: #1f2937;
        --text-secondary: #6b7280;
        --text-muted: #9ca3af;
        --bg-light: #f8fafc;
        --bg-white: #ffffff;
        --border-light: #e5e7eb;
        --shadow-sm: 0 1px 2px 0 rgba(0, 0, 0, 0.05);
        --shadow-md: 0 4px 6px -1px rgba(0, 0, 0, 0.1), 0 2px 4px -1px rgba(0, 0, 0, 0.06);
        --shadow-lg: 0 10px 15px -3px rgba(0, 0, 0, 0.1), 0 4px 6px -2px rgba(0, 0, 0, 0.05);
    }

    .student-dashboard {
        background: var(--bg-light);
        min-height: 100vh;
        padding: 20px 0;
    }

    .student-dashboard .row {
        margin: 0;
        display: flex;
        flex-wrap: wrap;
    }

    .student-dashboard .col-md-3,
    .student-dashboard .col-lg-2 {
        padding-right: 15px;
        padding-left: 15px;
    }

    .student-dashboard .col-md-9,
    .student-dashboard .col-lg-10 {
        padding-right: 15px;
        padding-left: 15px;
        flex: 0 0 auto;
    }

    /* Ensure proper Bootstrap grid behavior */
    @media (min-width: 768px) {
        .student-dashboard .col-md-3 {
            flex: 0 0 25%;
            max-width: 25%;
        }

        .student-dashboard .col-md-9 {
            flex: 0 0 75%;
            max-width: 75%;
        }
    }

    @media (min-width: 992px) {
        .student-dashboard .col-lg-2 {
            flex: 0 0 16.666667%;
            max-width: 16.666667%;
        }

        .student-dashboard .col-lg-10 {
            flex: 0 0 83.333333%;
            max-width: 83.333333%;
        }
    }

    /* Include sidebar styling from dashboard */
    #sidebar {
        background: rgba(255, 255, 255, 0.98) !important;
        backdrop-filter: blur(15px) !important;
        border: 1px solid rgba(145, 68, 255, 0.1) !important;
        border-radius: 16px !important;
        box-shadow: 0 4px 16px rgba(145, 68, 255, 0.08) !important;
        padding: 20px 0 !important;
        position: relative !important;
        overflow: hidden !important;
        height: fit-content !important;
        border-right: none !important;
        width: auto !important;
    }

    #sidebar::before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        bottom: 0;
        background: linear-gradient(180deg, rgba(145, 68, 255, 0.01) 0%, rgba(145, 68, 255, 0.02) 100%);
        pointer-events: none;
        z-index: 1;
    }

    #sidebar .nav {
        position: relative !important;
        z-index: 2 !important;
        padding: 0 !important;
        margin: 0 !important;
        list-style: none !important;
        flex-direction: column !important;
    }

    #sidebar .nav-item {
        margin-bottom: 4px;
        position: relative;
    }

    #sidebar .nav-link {
        display: flex;
        align-items: center;
        padding: 12px 20px;
        color: var(--text-secondary);
        text-decoration: none;
        font-weight: 500;
        font-size: 0.875rem;
        border-radius: 0;
        transition: all 0.3s ease;
        position: relative;
        overflow: hidden;
    }

    #sidebar .nav-link::before {
        content: '';
        position: absolute;
        left: 0;
        top: 0;
        bottom: 0;
        width: 3px;
        background: var(--primary-color);
        transform: scaleY(0);
        transition: transform 0.3s ease;
    }

    #sidebar .nav-link i {
        margin-right: 12px;
        font-size: 1rem;
        width: 20px;
        text-align: center;
        color: var(--text-muted);
        transition: all 0.3s ease;
    }

    #sidebar .nav-link:hover {
        background: rgba(145, 68, 255, 0.08);
        color: var(--primary-color);
        text-decoration: none;
    }

    #sidebar .nav-link:hover i {
        color: var(--primary-color);
        transform: scale(1.1);
    }

    #sidebar .nav-link:hover::before {
        transform: scaleY(1);
    }

    #sidebar .nav-item.active .nav-link {
        background: rgba(145, 68, 255, 0.12);
        color: var(--primary-color);
        font-weight: 600;
    }

    #sidebar .nav-item.active .nav-link i {
        color: var(--primary-color);
    }

    #sidebar .nav-item.active .nav-link::before {
        transform: scaleY(1);
    }

    /* Responsive Design */
    @media (max-width: 767.98px) {
        .student-dashboard .col-md-3,
        .student-dashboard .col-lg-2 {
            flex: 0 0 auto;
            max-width: 100%;
            width: 100%;
        }

        #sidebar {
            margin-bottom: 20px !important;
            border-radius: 12px !important;
            padding: 16px 0 !important;
            width: 100% !important;
            position: relative !important;
        }

        .student-dashboard .col-md-9,
        .student-dashboard .col-lg-10 {
            flex: 0 0 auto;
            max-width: 100%;
            width: 100%;
        }
    }

    .page-header {
        margin-bottom: 32px;
        padding-bottom: 20px;
        border-bottom: 1px solid var(--border-light);
    }

    .page-title {
        font-size: 2rem;
        font-weight: 700;
        color: var(--text-primary);
        margin-bottom: 8px;
        display: flex;
        align-items: center;
        gap: 12px;
    }

    .page-title i {
        color: var(--primary-color);
        font-size: 1.75rem;
    }

    .page-subtitle {
        color: var(--text-secondary);
        font-size: 1rem;
        margin: 0;
    }

    .settings-card {
        background: rgba(255, 255, 255, 0.95);
        backdrop-filter: blur(15px);
        border: 1px solid rgba(145, 68, 255, 0.15);
        border-radius: 16px;
        padding: 32px;
        margin-bottom: 24px;
        box-shadow: 0 4px 16px rgba(145, 68, 255, 0.1);
        position: relative;
        overflow: hidden;
    }

    .settings-card::before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        bottom: 0;
        background: linear-gradient(135deg, rgba(145, 68, 255, 0.02) 0%, rgba(145, 68, 255, 0.01) 100%);
        border-radius: 16px;
        z-index: 1;
        pointer-events: none;
    }

    .settings-card-content {
        position: relative;
        z-index: 2;
    }

    .settings-section-title {
        font-size: 1.25rem;
        font-weight: 600;
        color: var(--text-primary);
        margin-bottom: 16px;
        display: flex;
        align-items: center;
        gap: 8px;
    }

    .settings-section-title i {
        color: var(--primary-color);
        font-size: 1.125rem;
    }

    .notification-item {
        display: flex;
        justify-content: space-between;
        align-items: center;
        padding: 16px 0;
        border-bottom: 1px solid var(--border-light);
    }

    .notification-item:last-child {
        border-bottom: none;
    }

    .notification-info h4 {
        font-size: 1rem;
        font-weight: 600;
        color: var(--text-primary);
        margin-bottom: 4px;
    }

    .notification-info p {
        font-size: 0.875rem;
        color: var(--text-secondary);
        margin: 0;
    }

    /* Toggle Switch Styling */
    .toggle-switch {
        position: relative;
        display: inline-block;
        width: 50px;
        height: 24px;
    }

    .toggle-switch input {
        opacity: 0;
        width: 0;
        height: 0;
    }

    .toggle-slider {
        position: absolute;
        cursor: pointer;
        top: 0;
        left: 0;
        right: 0;
        bottom: 0;
        background-color: #ccc;
        transition: .4s;
        border-radius: 24px;
    }

    .toggle-slider:before {
        position: absolute;
        content: "";
        height: 18px;
        width: 18px;
        left: 3px;
        bottom: 3px;
        background-color: white;
        transition: .4s;
        border-radius: 50%;
    }

    input:checked + .toggle-slider {
        background-color: var(--primary-color);
    }

    input:checked + .toggle-slider:before {
        transform: translateX(26px);
    }

    .form-group {
        margin-bottom: 20px;
    }

    .form-label {
        font-weight: 600;
        color: var(--text-primary);
        margin-bottom: 8px;
        display: block;
    }

    .form-control {
        width: 100%;
        padding: 12px 16px;
        border: 1px solid var(--border-light);
        border-radius: 8px;
        font-size: 0.875rem;
        transition: all 0.3s ease;
        background: var(--bg-white);
    }

    .form-control:focus {
        outline: none;
        border-color: var(--primary-color);
        box-shadow: 0 0 0 3px rgba(145, 68, 255, 0.1);
    }

    .btn-primary {
        background: var(--primary-color);
        border: 1px solid var(--primary-color);
        color: white;
        padding: 12px 24px;
        border-radius: 8px;
        font-weight: 600;
        font-size: 0.875rem;
        cursor: pointer;
        transition: all 0.3s ease;
        display: inline-flex;
        align-items: center;
        gap: 8px;
    }

    .btn-primary:hover {
        background: var(--primary-dark);
        border-color: var(--primary-dark);
        transform: translateY(-1px);
        box-shadow: 0 4px 12px rgba(145, 68, 255, 0.3);
    }

    .btn-secondary {
        background: rgba(145, 68, 255, 0.1);
        border: 1px solid rgba(145, 68, 255, 0.2);
        color: var(--primary-color);
        padding: 12px 24px;
        border-radius: 8px;
        font-weight: 600;
        font-size: 0.875rem;
        cursor: pointer;
        transition: all 0.3s ease;
        display: inline-flex;
        align-items: center;
        gap: 8px;
    }

    .btn-secondary:hover {
        background: rgba(145, 68, 255, 0.15);
        border-color: rgba(145, 68, 255, 0.3);
        transform: translateY(-1px);
    }

    .checkbox-wrapper {
        display: flex;
        align-items: center;
        gap: 8px;
        margin-top: 12px;
    }

    .checkbox-wrapper input[type="checkbox"] {
        width: 16px;
        height: 16px;
        accent-color: var(--primary-color);
    }

    .checkbox-wrapper label {
        font-size: 0.875rem;
        color: var(--text-secondary);
        margin: 0;
    }

    .alert {
        padding: 12px 16px;
        border-radius: 8px;
        margin-bottom: 20px;
        font-size: 0.875rem;
        display: none;
    }

    .alert-success {
        background: rgba(16, 185, 129, 0.1);
        border: 1px solid rgba(16, 185, 129, 0.2);
        color: var(--success-color);
    }

    .alert-danger {
        background: rgba(239, 68, 68, 0.1);
        border: 1px solid rgba(239, 68, 68, 0.2);
        color: var(--danger-color);
    }

    @media (max-width: 768px) {
        .settings-card {
            padding: 20px;
        }
        
        .notification-item {
            flex-direction: column;
            align-items: flex-start;
            gap: 12px;
        }

        .password-change-form .row {
            flex-direction: column;
        }

        .password-requirements {
            margin-top: 20px;
        }
    }

    /* Password Change Specific Styles */
    .password-input-wrapper {
        position: relative;
        display: flex;
        align-items: center;
    }

    .password-input-wrapper .form-control {
        padding-right: 45px;
    }

    .password-toggle {
        position: absolute;
        right: 12px;
        background: none;
        border: none;
        color: var(--text-muted);
        cursor: pointer;
        padding: 4px;
        border-radius: 4px;
        transition: all 0.3s ease;
    }

    .password-toggle:hover {
        color: var(--primary-color);
        background: rgba(145, 68, 255, 0.1);
    }

    .password-toggle i {
        font-size: 0.875rem;
    }

    .password-requirements {
        background: rgba(145, 68, 255, 0.05);
        border: 1px solid rgba(145, 68, 255, 0.1);
        border-radius: 12px;
        padding: 20px;
        margin-top: 8px;
    }

    .password-requirements h4 {
        font-size: 1rem;
        font-weight: 600;
        color: var(--text-primary);
        margin-bottom: 12px;
        display: flex;
        align-items: center;
        gap: 8px;
    }

    .password-requirements ul {
        list-style: none;
        padding: 0;
        margin: 0 0 16px 0;
    }

    .password-requirements li {
        display: flex;
        align-items: center;
        gap: 8px;
        margin-bottom: 8px;
        font-size: 0.875rem;
        color: var(--text-secondary);
    }

    .password-requirements li i {
        color: var(--success-color);
        font-size: 0.75rem;
    }

    .security-tip {
        background: rgba(16, 185, 129, 0.1);
        border: 1px solid rgba(16, 185, 129, 0.2);
        border-radius: 8px;
        padding: 12px;
        font-size: 0.875rem;
        color: var(--success-color);
        display: flex;
        align-items: flex-start;
        gap: 8px;
    }

    .security-tip i {
        margin-top: 2px;
        flex-shrink: 0;
    }

    .security-tip strong {
        font-weight: 600;
    }

    /* Form Validation States */
    .form-control.is-invalid {
        border-color: var(--danger-color);
        box-shadow: 0 0 0 3px rgba(239, 68, 68, 0.1);
    }

    .form-control.is-valid {
        border-color: var(--success-color);
        box-shadow: 0 0 0 3px rgba(16, 185, 129, 0.1);
    }

    .invalid-feedback {
        display: block;
        color: var(--danger-color);
        font-size: 0.875rem;
        margin-top: 4px;
    }
</style>
@endpush

@section('content')
<div class="student-dashboard">
    <div class="container-fluid custom-container">
        <div class="row">
            <!-- Left Sidebar -->
            @include('frontend.userPanel.student.navebar')

            <!-- Right Content -->
            <div class="col-md-9 col-lg-10 settings-page">
                <!-- Page Header -->
                <div class="page-header">
                    <h1 class="page-title">
                        <i class="fas fa-cog"></i>
                        Settings
                    </h1>
                    <p class="page-subtitle">Manage your account preferences and billing information</p>
                </div>

    <!-- Email Notifications Section -->
    <div class="settings-card">
        <div class="settings-card-content">
            <h2 class="settings-section-title">
                <i class="fas fa-bell"></i>
                Email Notifications
            </h2>
            
            <div id="notification-alert" class="alert"></div>
            
            <form id="notification-settings-form">
                @csrf
                <div class="notification-item">
                    <div class="notification-info">
                        <h4>Course Announcements</h4>
                        <p>Get notified about new course releases and important announcements</p>
                    </div>
                    <label class="toggle-switch">
                        <input type="checkbox" name="course_announcements" 
                               {{ $notificationSettings->course_announcements ? 'checked' : '' }}>
                        <span class="toggle-slider"></span>
                    </label>
                </div>

                <div class="notification-item">
                    <div class="notification-info">
                        <h4>Assignment Deadlines</h4>
                        <p>Receive reminders about assignment deadlines and quiz notifications</p>
                    </div>
                    <label class="toggle-switch">
                        <input type="checkbox" name="assignment_deadlines" 
                               {{ $notificationSettings->assignment_deadlines ? 'checked' : '' }}>
                        <span class="toggle-slider"></span>
                    </label>
                </div>

                <div class="notification-item">
                    <div class="notification-info">
                        <h4>Payment Reminders</h4>
                        <p>Get reminders 3 days before installment due dates and billing notifications</p>
                    </div>
                    <label class="toggle-switch">
                        <input type="checkbox" name="payment_reminders" 
                               {{ $notificationSettings->payment_reminders ? 'checked' : '' }}>
                        <span class="toggle-slider"></span>
                    </label>
                </div>
            </form>
        </div>
    </div>

    <!-- Billing Information Section -->
    <div class="settings-card">
        <div class="settings-card-content">
            <h2 class="settings-section-title">
                <i class="fas fa-credit-card"></i>
                Billing Information
            </h2>
            
            <div id="billing-alert" class="alert"></div>
            
            <form id="billing-information-form">
                @csrf
                <div class="row">
                    <div class="col-md-6">
                        <div class="form-group">
                            <label class="form-label">Full Name</label>
                            <input type="text" name="billing_name" class="form-control" 
                                   value="{{ $billingInformation->billing_name ?? '' }}" 
                                   placeholder="Enter your full name">
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="form-group">
                            <label class="form-label">Country</label>
                            <input type="text" name="billing_country" class="form-control" 
                                   value="{{ $billingInformation->billing_country ?? '' }}" 
                                   placeholder="Enter your country">
                        </div>
                    </div>
                </div>

                <div class="form-group">
                    <label class="form-label">Address</label>
                    <textarea name="billing_address" class="form-control" rows="3" 
                              placeholder="Enter your complete address">{{ $billingInformation->billing_address ?? '' }}</textarea>
                </div>

                <div class="row">
                    <div class="col-md-4">
                        <div class="form-group">
                            <label class="form-label">City</label>
                            <input type="text" name="billing_city" class="form-control" 
                                   value="{{ $billingInformation->billing_city ?? '' }}" 
                                   placeholder="Enter your city">
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="form-group">
                            <label class="form-label">State/Province</label>
                            <input type="text" name="billing_state" class="form-control" 
                                   value="{{ $billingInformation->billing_state ?? '' }}" 
                                   placeholder="Enter your state/province">
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="form-group">
                            <label class="form-label">Postal Code</label>
                            <input type="text" name="billing_postal_code" class="form-control" 
                                   value="{{ $billingInformation->billing_postal_code ?? '' }}" 
                                   placeholder="Enter postal code">
                        </div>
                    </div>
                </div>

                <div class="checkbox-wrapper">
                    <input type="checkbox" name="auto_populate_checkout" id="auto_populate" 
                           {{ ($billingInformation->auto_populate_checkout ?? true) ? 'checked' : '' }}>
                    <label for="auto_populate">Automatically use this information during checkout</label>
                </div>

                <div style="margin-top: 24px;">
                    <button type="submit" class="btn-primary">
                        <i class="fas fa-save"></i>
                        Save Billing Information
                    </button>
                </div>
            </form>
        </div>
    </div>

    <!-- Password Change Section -->
    <div class="settings-card">
        <div class="settings-card-content">
            <h2 class="settings-section-title">
                <i class="fas fa-lock"></i>
                Change Password
            </h2>
            
            <div id="password-alert" class="alert"></div>
            
            <form id="password-change-form">
                @csrf
                <div class="row">
                    <div class="col-md-6">
                        <div class="form-group">
                            <label class="form-label">Current Password</label>
                            <div class="password-input-wrapper">
                                <input type="password" name="current_password" id="current_password" class="form-control" 
                                       placeholder="Enter your current password" required>
                                <button type="button" class="password-toggle" data-target="current_password">
                                    <i class="fas fa-eye"></i>
                                </button>
                            </div>
                        </div>
                        
                        <div class="form-group">
                            <label class="form-label">New Password</label>
                            <div class="password-input-wrapper">
                                <input type="password" name="password" id="new_password" class="form-control" 
                                       placeholder="Enter new password (min. 8 characters with at least 1 number)" required>
                                <button type="button" class="password-toggle" data-target="new_password">
                                    <i class="fas fa-eye"></i>
                                </button>
                            </div>
                        </div>
                        
                        <div class="form-group">
                            <label class="form-label">Confirm New Password</label>
                            <div class="password-input-wrapper">
                                <input type="password" name="retype_password" id="confirm_password" class="form-control" 
                                       placeholder="Confirm your new password" required>
                                <button type="button" class="password-toggle" data-target="confirm_password">
                                    <i class="fas fa-eye"></i>
                                </button>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="password-requirements">
                            <h4>Password Requirements:</h4>
                            <ul>
                                <li><i class="fas fa-check-circle"></i> Minimum 8 characters</li>
                                <li><i class="fas fa-check-circle"></i> At least 1 number</li>
                                <li><i class="fas fa-check-circle"></i> Must match confirmation</li>
                            </ul>
                            <div class="security-tip">
                                <i class="fas fa-shield-alt"></i>
                                <strong>Security Tip:</strong> Use a strong password that includes letters, numbers, and special characters for better security.
                            </div>
                        </div>
                    </div>
                </div>

                <div style="margin-top: 24px;">
                    <button type="submit" class="btn-primary">
                        <i class="fas fa-lock"></i>
                        Update Password
                    </button>
                    <button type="button" class="btn-secondary" onclick="document.getElementById('password-change-form').reset(); clearPasswordErrors();">
                        <i class="fas fa-times"></i>
                        Cancel
                    </button>
                </div>
            </form>
        </div>
    </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('script')
<script>
$(document).ready(function() {
    // Handle notification settings toggle changes
    $('#notification-settings-form input[type="checkbox"]').change(function() {
        updateNotificationSettings();
    });

    // Handle billing information form submission
    $('#billing-information-form').submit(function(e) {
        e.preventDefault();
        updateBillingInformation();
    });

    // Handle password change form submission
    $('#password-change-form').submit(function(e) {
        e.preventDefault();
        updatePassword();
    });

    // Password visibility toggle
    $('.password-toggle').click(function() {
        const targetId = $(this).data('target');
        const passwordField = $('#' + targetId);
        const icon = $(this).find('i');
        
        if (passwordField.attr('type') === 'password') {
            passwordField.attr('type', 'text');
            icon.removeClass('fa-eye').addClass('fa-eye-slash');
        } else {
            passwordField.attr('type', 'password');
            icon.removeClass('fa-eye-slash').addClass('fa-eye');
        }
    });

    // Real-time password validation
    $('#new_password, #confirm_password').on('input', function() {
        validatePasswordFields();
    });

    function updateNotificationSettings() {
        const formData = {
            course_announcements: $('input[name="course_announcements"]').is(':checked') ? '1' : '0',
            assignment_deadlines: $('input[name="assignment_deadlines"]').is(':checked') ? '1' : '0',
            payment_reminders: $('input[name="payment_reminders"]').is(':checked') ? '1' : '0',
            _token: $('#notification-settings-form input[name="_token"]').val()
        };

        $.ajax({
            url: '{{ route("student.settings.notifications.update") }}',
            method: 'POST',
            data: formData,
            success: function(response) {
                showAlert('notification-alert', 'success', response.message);
            },
            error: function(xhr) {
                const response = xhr.responseJSON;
                let errorMessage = response.message || 'An error occurred while updating notification settings.';

                if (response.errors) {
                    const errors = Object.values(response.errors).flat();
                    errorMessage = errors.join('<br>');
                }

                showAlert('notification-alert', 'danger', errorMessage);
            }
        });
    }

    function updateBillingInformation() {
        const formData = new FormData($('#billing-information-form')[0]);

        $.ajax({
            url: '{{ route("student.settings.billing.update") }}',
            method: 'POST',
            data: formData,
            processData: false,
            contentType: false,
            success: function(response) {
                showAlert('billing-alert', 'success', response.message);
            },
            error: function(xhr) {
                const response = xhr.responseJSON;
                let errorMessage = response.message || 'An error occurred while updating billing information.';

                if (response.errors) {
                    const errors = Object.values(response.errors).flat();
                    errorMessage = errors.join('<br>');
                }

                showAlert('billing-alert', 'danger', errorMessage);
            }
        });
    }

    function updatePassword() {
        // Clear previous validation states
        clearPasswordErrors();
        
        // Validate form before submission
        if (!validatePasswordForm()) {
            return;
        }

        const formData = {
            current_password: $('#current_password').val(),
            password: $('#new_password').val(),
            retype_password: $('#confirm_password').val(),
            _token: $('#password-change-form input[name="_token"]').val()
        };

        $.ajax({
            url: '{{ route("student.settings.password.update") }}',
            method: 'POST',
            data: formData,
            success: function(response) {
                showAlert('password-alert', 'success', response.message);
                $('#password-change-form')[0].reset();
                clearPasswordErrors();
            },
            error: function(xhr) {
                const response = xhr.responseJSON;
                let errorMessage = response.message || 'An error occurred while updating password.';

                if (response.errors) {
                    // Display specific field errors
                    Object.keys(response.errors).forEach(field => {
                        const fieldElement = $(`[name="${field}"]`);
                        const errorMessages = response.errors[field];
                        
                        fieldElement.addClass('is-invalid');
                        fieldElement.after(`<div class="invalid-feedback">${errorMessages.join('<br>')}</div>`);
                    });
                    
                    const errors = Object.values(response.errors).flat();
                    errorMessage = errors.join('<br>');
                }

                showAlert('password-alert', 'danger', errorMessage);
            }
        });
    }

    function validatePasswordForm() {
        let isValid = true;
        const currentPassword = $('#current_password').val();
        const newPassword = $('#new_password').val();
        const confirmPassword = $('#confirm_password').val();

        // Validate current password
        if (!currentPassword) {
            $('#current_password').addClass('is-invalid').after('<div class="invalid-feedback">Current password is required.</div>');
            isValid = false;
        }

        // Validate new password
        if (!newPassword) {
            $('#new_password').addClass('is-invalid').after('<div class="invalid-feedback">New password is required.</div>');
            isValid = false;
        } else if (newPassword.length < 8) {
            $('#new_password').addClass('is-invalid').after('<div class="invalid-feedback">Password must be at least 8 characters long.</div>');
            isValid = false;
        } else if (!/\d/.test(newPassword)) {
            $('#new_password').addClass('is-invalid').after('<div class="invalid-feedback">Password must contain at least one number.</div>');
            isValid = false;
        }

        // Validate password confirmation
        if (!confirmPassword) {
            $('#confirm_password').addClass('is-invalid').after('<div class="invalid-feedback">Please confirm your password.</div>');
            isValid = false;
        } else if (newPassword !== confirmPassword) {
            $('#confirm_password').addClass('is-invalid').after('<div class="invalid-feedback">Passwords do not match.</div>');
            isValid = false;
        }

        return isValid;
    }

    function validatePasswordFields() {
        const newPassword = $('#new_password').val();
        const confirmPassword = $('#confirm_password').val();
        
        // Clear previous validation
        $('#new_password, #confirm_password').removeClass('is-invalid is-valid');
        $('.invalid-feedback').remove();
        
        // Validate new password
        if (newPassword) {
            if (newPassword.length >= 8 && /\d/.test(newPassword)) {
                $('#new_password').addClass('is-valid');
            } else {
                $('#new_password').addClass('is-invalid');
            }
        }
        
        // Validate password confirmation
        if (confirmPassword && newPassword) {
            if (newPassword === confirmPassword) {
                $('#confirm_password').addClass('is-valid');
            } else {
                $('#confirm_password').addClass('is-invalid');
            }
        }
    }

    function clearPasswordErrors() {
        $('#password-change-form .form-control').removeClass('is-invalid is-valid');
        $('#password-change-form .invalid-feedback').remove();
    }

    function showAlert(alertId, type, message) {
        const alertElement = $('#' + alertId);
        alertElement.removeClass('alert-success alert-danger')
                   .addClass('alert-' + type)
                   .html(message)
                   .fadeIn();

        setTimeout(function() {
            alertElement.fadeOut();
        }, 5000);
    }
});
</script>
@endpush
