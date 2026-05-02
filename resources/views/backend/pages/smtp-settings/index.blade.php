@extends('backend.master')

@section('title')
SMTP Settings
@endsection

@push('style')
<style>
    .smtp-settings-card {
        background: #fff;
        border-radius: 8px;
        box-shadow: 0 2px 4px rgba(0,0,0,0.1);
        padding: 24px;
        margin-bottom: 20px;
    }

    .smtp-settings-header {
        border-bottom: 1px solid #e9ecef;
        padding-bottom: 16px;
        margin-bottom: 24px;
    }

    .smtp-settings-title {
        font-size: 1.5rem;
        font-weight: 600;
        color: #2c3e50;
        margin: 0;
    }

    .smtp-settings-subtitle {
        color: #6c757d;
        font-size: 0.875rem;
        margin-top: 4px;
    }

    .form-group {
        margin-bottom: 20px;
    }

    .form-label {
        font-weight: 600;
        color: #495057;
        margin-bottom: 8px;
        display: block;
    }

    .form-control {
        border: 1px solid #ced4da;
        border-radius: 4px;
        padding: 10px 12px;
        font-size: 0.875rem;
        transition: border-color 0.15s ease-in-out, box-shadow 0.15s ease-in-out;
    }

    .form-control:focus {
        border-color: #9144ff;
        box-shadow: 0 0 0 0.2rem rgba(145, 68, 255, 0.25);
    }

    .btn-primary {
        background-color: #9144ff;
        border-color: #9144ff;
        padding: 10px 20px;
        font-weight: 600;
    }

    .btn-primary:hover {
        background-color: #7c3aed;
        border-color: #7c3aed;
    }

    .btn-secondary {
        background-color: #6c757d;
        border-color: #6c757d;
        padding: 10px 20px;
        font-weight: 600;
    }

    .btn-success {
        background-color: #28a745;
        border-color: #28a745;
        padding: 10px 20px;
        font-weight: 600;
    }

    .btn-success:hover {
        background-color: #218838;
        border-color: #1e7e34;
    }

    .d-flex {
        display: flex;
    }

    .gap-2 {
        gap: 0.5rem;
    }

    .form-control.is-valid {
        border-color: #28a745;
        background-image: url("data:image/svg+xml,%3csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 8 8'%3e%3cpath fill='%2328a745' d='m2.3 6.73.42.26.43-.29V4.75h.32v2.72l.75-.49V4.75h.31v3.36l.59-.41V4.75h.32v3.99l1.86-1.22V5.46h.31v2.43L8 6.97V4.75h.31v2.79l.71-.47V4.75h.32v2.47L10 6.12V4.75h.31v1.27l1.86 1.22V4.75h.32v3.37l.59.42V4.75h.31v3.36l.75.49V4.75h.32v2.2l.43.29.42-.26V4.75h.31v2.47l1.86 1.22V4.75h.32v3.37l.59.42V4.75h.31v3.36l.75.49V4.75h.32v2.2l.43.29.42-.26V4.75h.31v2.47l1.86 1.22V4.75h.32v3.37l.59.42V4.75h.31v3.36l.75.49V4.75h.32v2.2l.43.29z'/%3e%3c/svg%3e");
        background-repeat: no-repeat;
        background-position: right calc(.375em + .1875rem) center;
        background-size: calc(.75em + .375rem) calc(.75em + .375rem);
    }

    .form-control.is-invalid {
        border-color: #dc3545;
        background-image: url("data:image/svg+xml,%3csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 12 12'%3e%3cpath fill='%23dc3545' d='M6 1c2.76 0 5 2.24 5 5s-2.24 5-5 5-5-2.24-5-5 2.24-5 5-5zM6 9c.55 0 1-.45 1-1s-.45-1-1-1-1 .45-1 1 .45 1 1 1zm1-3V4c0-.55-.45-1-1-1s-1 .45-1 1v2c0 .55.45 1 1 1s1-.45 1-1z'/%3e%3c/svg%3e");
        background-repeat: no-repeat;
        background-position: right calc(.375em + .1875rem) center;
        background-size: calc(.75em + .375rem) calc(.75em + .375rem);
    }

    .test-email-section {
        background: #f8f9fa;
        border: 1px solid #e9ecef;
        border-radius: 6px;
        padding: 20px;
        margin-top: 24px;
    }

    .test-email-title {
        font-size: 1.125rem;
        font-weight: 600;
        color: #495057;
        margin-bottom: 12px;
    }

    .alert {
        padding: 12px 16px;
        border-radius: 4px;
        margin-bottom: 20px;
        font-size: 0.875rem;
    }

    .alert-success {
        background-color: #d4edda;
        border-color: #c3e6cb;
        color: #155724;
    }

    .alert-danger {
        background-color: #f8d7da;
        border-color: #f5c6cb;
        color: #721c24;
    }

    .input-group {
        display: flex;
        align-items: stretch;
    }

    .input-group .form-control {
        border-top-right-radius: 0;
        border-bottom-right-radius: 0;
        border-right: 0;
    }

    .input-group .btn {
        border-top-left-radius: 0;
        border-bottom-left-radius: 0;
    }

    .loading {
        opacity: 0.6;
        pointer-events: none;
    }
</style>
@endpush

@section('content')
<div class="content-wrapper">
    <div class="content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                <div class="col-sm-6">
                    <h1 class="m-0">SMTP Settings</h1>
                </div>
            </div>
        </div>
    </div>

    <section class="content">
        <div class="container-fluid">
            <div class="row">
                <div class="col-md-8">
                    <div class="smtp-settings-card">
                        <div class="smtp-settings-header">
                            <h2 class="smtp-settings-title">SMTP Configuration</h2>
                            <p class="smtp-settings-subtitle">Configure your SMTP settings for sending emails from the application</p>
                        </div>

                        @if(session('success'))
                            <div class="alert alert-success">
                                {{ session('success') }}
                            </div>
                        @endif

                        @if($errors->any())
                            <div class="alert alert-danger">
                                <ul class="mb-0">
                                    @foreach($errors->all() as $error)
                                        <li>{{ $error }}</li>
                                    @endforeach
                                </ul>
                            </div>
                        @endif

                        <form action="{{ route('admin.smtp-settings.store') }}" method="POST">
                            @csrf
                            
                            <div class="row">
                                <div class="col-md-8">
                                    <div class="form-group">
                                        <label class="form-label">SMTP Host</label>
                                        <input type="text" name="smtp_host" class="form-control" 
                                               value="{{ old('smtp_host', $smtpSettings->smtp_host ?? '') }}" 
                                               placeholder="e.g., smtp.gmail.com" required>
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <div class="form-group">
                                        <label class="form-label">Port</label>
                                        <input type="number" name="smtp_port" class="form-control" 
                                               value="{{ old('smtp_port', $smtpSettings->smtp_port ?? 587) }}" 
                                               placeholder="587" required>
                                    </div>
                                </div>
                            </div>

                            <div class="form-group">
                                <label class="form-label">Username</label>
                                <input type="text" name="smtp_username" class="form-control" 
                                       value="{{ old('smtp_username', $smtpSettings->smtp_username ?? '') }}" 
                                       placeholder="Your SMTP username" required>
                            </div>

                            <div class="form-group">
                                <label class="form-label">Password</label>
                                <input type="password" name="smtp_password" class="form-control" 
                                       value="{{ old('smtp_password', $smtpSettings->smtp_password ?? '') }}" 
                                       placeholder="Your SMTP password" required>
                            </div>

                            <div class="form-group">
                                <label class="form-label">Encryption</label>
                                <select name="smtp_encryption" class="form-control" required>
                                    <option value="tls" {{ old('smtp_encryption', $smtpSettings->smtp_encryption ?? 'tls') == 'tls' ? 'selected' : '' }}>TLS</option>
                                    <option value="ssl" {{ old('smtp_encryption', $smtpSettings->smtp_encryption ?? '') == 'ssl' ? 'selected' : '' }}>SSL</option>
                                    <option value="none" {{ old('smtp_encryption', $smtpSettings->smtp_encryption ?? '') == 'none' ? 'selected' : '' }}>None</option>
                                </select>
                            </div>

                            <div class="form-group">
                                <label class="form-label">From Email</label>
                                <input type="email" name="from_email" class="form-control" 
                                       value="{{ old('from_email', $smtpSettings->from_email ?? '') }}" 
                                       placeholder="noreply@yoursite.com" required>
                            </div>

                            <div class="form-group">
                                <label class="form-label">From Name</label>
                                <input type="text" name="from_name" class="form-control" 
                                       value="{{ old('from_name', $smtpSettings->from_name ?? '') }}" 
                                       placeholder="Your Site Name" required>
                            </div>

                            <div class="d-flex gap-2">
                                <button type="submit" class="btn btn-primary">
                                    <i class="fas fa-save"></i> Save SMTP Settings
                                </button>
                                <button type="button" class="btn btn-success" id="test-current-settings-btn">
                                    <i class="fas fa-paper-plane"></i> Test Current Settings
                                </button>
                            </div>
                        </form>

                        @if($smtpSettings)
                        <div class="test-email-section">
                            <h3 class="test-email-title">Test Email Configuration</h3>
                            <p class="text-muted mb-3">Send a test email to verify your SMTP settings are working correctly.</p>
                            
                            <div id="test-email-alert" class="alert" style="display: none;"></div>
                            
                            <form id="test-email-form">
                                @csrf
                                <div class="input-group">
                                    <input type="email" name="test_email" class="form-control" 
                                           placeholder="Enter email address to test" required>
                                    <button type="submit" class="btn btn-secondary">
                                        <i class="fas fa-paper-plane"></i> Send Test Email
                                    </button>
                                </div>
                            </form>
                        </div>
                        @else
                        <div class="test-email-section">
                            <h3 class="test-email-title">Test SMTP Configuration</h3>
                            <p class="text-muted mb-3">You can test your SMTP settings before saving using the "Test Current Settings" button above.</p>
                            <div id="test-email-alert" class="alert" style="display: none;"></div>
                        </div>
                        @endif
                    </div>
                </div>

                <div class="col-md-4">
                    <div class="smtp-settings-card">
                        <h3 class="smtp-settings-title">Configuration Help</h3>
                        <div class="mt-3">
                            <h5>Test SMTP Options:</h5>
                            <ul class="list-unstyled mb-3">
                                <li><strong><i class="fas fa-paper-plane text-success"></i> Test Current Settings:</strong><br>
                                    Test your configuration before saving. Useful for validating settings without storing them.
                                </li>
                                <li class="mt-2"><strong><i class="fas fa-paper-plane text-secondary"></i> Send Test Email:</strong><br>
                                    Test saved SMTP settings. Available after saving your configuration.
                                </li>
                            </ul>
                            
                            <h5>Common SMTP Settings:</h5>
                            <ul class="list-unstyled">
                                <li><strong>Gmail:</strong><br>
                                    Host: smtp.gmail.com<br>
                                    Port: 587<br>
                                    Encryption: TLS
                                </li>
                                <li class="mt-2"><strong>Outlook:</strong><br>
                                    Host: smtp-mail.outlook.com<br>
                                    Port: 587<br>
                                    Encryption: TLS
                                </li>
                                <li class="mt-2"><strong>Yahoo:</strong><br>
                                    Host: smtp.mail.yahoo.com<br>
                                    Port: 587<br>
                                    Encryption: TLS
                                </li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
</div>
@endsection

@push('script')
<script>
$(document).ready(function() {
    // Function to show alert messages
    function showAlert(message, type = 'success') {
        const alertDiv = $('#test-email-alert');
        alertDiv.removeClass('alert-success alert-danger')
               .addClass('alert-' + type)
               .html(message)
               .fadeIn();

        // Hide alert after 8 seconds
        setTimeout(function() {
            alertDiv.fadeOut();
        }, 8000);
    }

    // Function to validate email
    function isValidEmail(email) {
        const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
        return emailRegex.test(email);
    }

    // Function to test SMTP settings
    function testSmtpSettings(formData, buttonSelector) {
        const submitBtn = $(buttonSelector);
        const originalText = submitBtn.html();

        // Show loading state
        submitBtn.prop('disabled', true).html('<i class="fas fa-spinner fa-spin"></i> Testing...');

        $.ajax({
            url: '{{ route("admin.smtp-settings.test-email") }}',
            method: 'POST',
            data: formData,
            success: function(response) {
                showAlert('<i class="fas fa-check-circle"></i> ' + response.message, 'success');
            },
            error: function(xhr) {
                const response = xhr.responseJSON;
                const message = response && response.message ? response.message : 'An error occurred while sending the test email.';
                showAlert('<i class="fas fa-exclamation-circle"></i> ' + message, 'danger');
            },
            complete: function() {
                // Reset loading state
                submitBtn.prop('disabled', false).html(originalText);
            }
        });
    }

    // Test current form settings (without saving)
    $('#test-current-settings-btn').click(function() {
        // Get all form values
        const formValues = {
            smtp_host: $('input[name="smtp_host"]').val(),
            smtp_port: $('input[name="smtp_port"]').val(),
            smtp_username: $('input[name="smtp_username"]').val(),
            smtp_password: $('input[name="smtp_password"]').val(),
            smtp_encryption: $('select[name="smtp_encryption"]').val(),
            from_email: $('input[name="from_email"]').val(),
            from_name: $('input[name="from_name"]').val()
        };

        // Validate required fields
        const requiredFields = ['smtp_host', 'smtp_port', 'smtp_username', 'smtp_password', 'smtp_encryption', 'from_email', 'from_name'];
        let isValid = true;
        let firstInvalidField = null;

        for (let field of requiredFields) {
            if (!formValues[field] || formValues[field].trim() === '') {
                isValid = false;
                if (!firstInvalidField) {
                    firstInvalidField = $('input[name="' + field + '"], select[name="' + field + '"]');
                }
            }
        }

        if (!isValid) {
            showAlert('<i class="fas fa-exclamation-triangle"></i> Please fill in all SMTP configuration fields before testing.', 'danger');
            if (firstInvalidField) {
                firstInvalidField.focus();
            }
            return;
        }

        // Validate email format
        if (!isValidEmail(formValues.from_email)) {
            showAlert('<i class="fas fa-exclamation-triangle"></i> Please enter a valid email address in the "From Email" field.', 'danger');
            $('input[name="from_email"]').focus();
            return;
        }

        // Prompt for test email address
        const testEmail = prompt('Enter email address to send test email to:');
        if (!testEmail) {
            return;
        }

        if (!isValidEmail(testEmail)) {
            showAlert('<i class="fas fa-exclamation-triangle"></i> Please enter a valid test email address.', 'danger');
            return;
        }

        // Add test email and CSRF token to form data
        formValues.test_email = testEmail;
        formValues._token = $('meta[name="csrf-token"]').attr('content') || $('input[name="_token"]').val();

        testSmtpSettings(formValues, '#test-current-settings-btn');
    });

    // Test saved settings
    $('#test-email-form').submit(function(e) {
        e.preventDefault();

        const form = $(this);
        const testEmail = form.find('input[name="test_email"]').val();

        if (!testEmail || !isValidEmail(testEmail)) {
            showAlert('<i class="fas fa-exclamation-triangle"></i> Please enter a valid email address.', 'danger');
            return;
        }

        testSmtpSettings(form.serialize(), '#test-email-form button[type="submit"]');

        // Reset form after successful submission attempt
        setTimeout(() => {
            form[0].reset();
        }, 1000);
    });

    // Enhanced form validation feedback
    $('input[required], select[required]').on('blur', function() {
        const field = $(this);
        const value = field.val();
        
        if (!value || value.trim() === '') {
            field.addClass('is-invalid');
        } else {
            field.removeClass('is-invalid');
            if (field.attr('type') === 'email' && !isValidEmail(value)) {
                field.addClass('is-invalid');
            } else {
                field.addClass('is-valid');
            }
        }
    });

    // Remove validation classes on input
    $('input, select').on('input change', function() {
        $(this).removeClass('is-invalid is-valid');
    });
});
</script>
@endpush
