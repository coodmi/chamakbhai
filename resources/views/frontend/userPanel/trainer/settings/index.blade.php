@extends('frontend.master')

@section('title')
Account Settings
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
        --text-primary: #1f2937;
        --text-secondary: #6b7280;
        --text-muted: #9ca3af;
        --bg-light: #f8fafc;
        --bg-white: #ffffff;
    }

    .trainer-dashboard {
        background: var(--bg-light);
        min-height: 100vh;
        padding: 20px 0;
    }

    .custom-container {
        max-width: 1400px;
        margin: 0 auto;
        padding: 0 20px;
    }

    #sidebar {
        background: rgba(255, 255, 255, 0.98);
        backdrop-filter: blur(15px);
        border: 1px solid rgba(145, 68, 255, 0.1);
        border-radius: 16px;
        box-shadow: 0 4px 16px rgba(145, 68, 255, 0.08);
        padding: 20px 0;
        position: sticky;
        top: 20px;
        height: fit-content;
        max-height: calc(100vh - 40px);
        overflow-y: auto;
        border-right: none;
        margin-bottom: 20px;
    }

    #sidebar .nav {
        padding: 0 15px;
        flex-direction: column;
        gap: 5px;
    }

    #sidebar .nav-item {
        margin: 0;
        border-radius: 12px;
        transition: all 0.3s ease;
    }

    #sidebar .nav-link {
        color: var(--text-secondary);
        padding: 12px 16px;
        border-radius: 12px;
        font-weight: 500;
        font-size: 14px;
        display: flex;
        align-items: center;
        gap: 12px;
        transition: all 0.3s ease;
        background: transparent;
        border: 1px solid transparent;
        text-decoration: none;
    }

    #sidebar .nav-link:hover {
        color: var(--primary-color);
        background: rgba(145, 68, 255, 0.08);
        border-color: rgba(145, 68, 255, 0.2);
        transform: translateX(2px);
    }

    #sidebar .nav-item.active .nav-link {
        color: var(--primary-color);
        background: rgba(145, 68, 255, 0.1);
        border-color: rgba(145, 68, 255, 0.3);
        font-weight: 600;
        box-shadow: 0 2px 8px rgba(145, 68, 255, 0.2);
    }

    .openNav {
        display: none;
        position: fixed;
        top: 20px;
        left: 20px;
        z-index: 1000;
        background: rgba(255, 255, 255, 0.95);
        backdrop-filter: blur(15px);
        border: 1px solid rgba(145, 68, 255, 0.1);
        border-radius: 12px;
        padding: 12px;
        color: var(--primary-color);
        cursor: pointer;
    }

    .closebtn {
        display: none;
        position: absolute;
        top: 15px;
        right: 20px;
        font-size: 24px;
        color: var(--text-secondary);
        cursor: pointer;
        z-index: 3;
    }

    @media (max-width: 768px) {
        .col-md-3 { display: none; }
        .col-md-9 { flex: 0 0 100%; max-width: 100%; }
        #sidebar { position: fixed !important; top: 0; left: -100%; width: 280px !important; height: 100vh !important; z-index: 1050; transition: left 0.3s ease; border-radius: 0 !important; padding-top: 60px !important; }
        #sidebar.show { left: 0 !important; }
        .openNav { display: block !important; }
        .closebtn { display: block !important; }
    }
    .settings-header {
        margin-bottom: 30px;
    }

    .settings-title {
        color: var(--text-primary);
        font-size: 28px;
        font-weight: 700;
        margin: 0;
        background: linear-gradient(135deg, var(--primary-color) 0%, var(--primary-dark) 100%);
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
        background-clip: text;
    }

    .settings-tabs {
        display: flex;
        gap: 20px;
        margin-bottom: 30px;
        border-bottom: 2px solid rgba(145, 68, 255, 0.1);
    }

    .tab-btn {
        background: none;
        border: none;
        padding: 15px 20px;
        font-weight: 600;
        color: var(--text-secondary);
        cursor: pointer;
        border-bottom: 3px solid transparent;
        transition: all 0.3s ease;
        display: flex;
        align-items: center;
        gap: 8px;
    }

    .tab-btn.active {
        color: var(--primary-color);
        border-bottom-color: var(--primary-color);
    }

    .tab-btn:hover {
        color: var(--primary-color);
    }

    .tab-content {
        display: none;
    }

    .tab-content.active {
        display: block;
    }

    .settings-card {
        background: rgba(255, 255, 255, 0.95);
        backdrop-filter: blur(15px);
        border: 1px solid rgba(145, 68, 255, 0.1);
        border-radius: 16px;
        padding: 30px;
        margin-bottom: 30px;
        box-shadow: 0 4px 16px rgba(145, 68, 255, 0.08);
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
        background: linear-gradient(135deg, rgba(145, 68, 255, 0.01) 0%, rgba(145, 68, 255, 0.02) 100%);
        pointer-events: none;
        z-index: 1;
    }

    .settings-card > * {
        position: relative;
        z-index: 2;
    }

    .card-title {
        color: var(--text-primary);
        font-size: 20px;
        font-weight: 600;
        margin-bottom: 20px;
        display: flex;
        align-items: center;
        gap: 10px;
    }

    .form-group {
        margin-bottom: 20px;
    }

    .form-label {
        color: var(--text-primary);
        font-weight: 600;
        margin-bottom: 8px;
        display: block;
        font-size: 14px;
    }

    .form-control, .form-select {
        background: rgba(255, 255, 255, 0.8);
        border: 1px solid rgba(145, 68, 255, 0.2);
        border-radius: 10px;
        padding: 12px 16px;
        font-size: 14px;
        transition: all 0.3s ease;
        width: 100%;
    }

    .form-control:focus, .form-select:focus {
        outline: none;
        border-color: var(--primary-color);
        box-shadow: 0 0 0 3px rgba(145, 68, 255, 0.1);
        background: white;
    }

    .form-check {
        display: flex;
        align-items: center;
        gap: 12px;
        margin-bottom: 15px;
        padding: 15px;
        background: rgba(145, 68, 255, 0.02);
        border-radius: 10px;
        border: 1px solid rgba(145, 68, 255, 0.1);
    }

    .form-check-input {
        width: 20px;
        height: 20px;
        border: 2px solid rgba(145, 68, 255, 0.3);
        border-radius: 4px;
        background: transparent;
        cursor: pointer;
        transition: all 0.3s ease;
    }

    .form-check-input:checked {
        background: var(--primary-color);
        border-color: var(--primary-color);
    }

    .form-check-label {
        color: var(--text-primary);
        font-size: 14px;
        cursor: pointer;
        user-select: none;
        flex: 1;
    }

    .form-check-description {
        color: var(--text-secondary);
        font-size: 12px;
        margin-top: 2px;
    }

    .btn-save {
        background: linear-gradient(135deg, var(--primary-color) 0%, var(--primary-dark) 100%);
        color: white;
        border: none;
        padding: 12px 30px;
        border-radius: 10px;
        font-weight: 600;
        cursor: pointer;
        transition: all 0.3s ease;
        box-shadow: 0 4px 12px rgba(145, 68, 255, 0.3);
        display: inline-flex;
        align-items: center;
        gap: 8px;
    }

    .btn-save:hover {
        transform: translateY(-2px);
        box-shadow: 0 6px 20px rgba(145, 68, 255, 0.4);
    }

    .password-form {
        max-width: 500px;
    }

    .invalid-feedback {
        color: var(--danger-color);
        font-size: 12px;
        margin-top: 5px;
        display: block;
    }

    .form-control.is-invalid {
        border-color: var(--danger-color);
        box-shadow: 0 0 0 3px rgba(239, 68, 68, 0.1);
    }

    .help-text {
        color: var(--text-muted);
        font-size: 12px;
        margin-top: 5px;
        line-height: 1.4;
    }

    @media (max-width: 768px) {
        .settings-tabs {
            flex-direction: column;
            gap: 0;
        }

        .tab-btn {
            border-bottom: 1px solid rgba(145, 68, 255, 0.1);
            border-right: none;
        }

        .tab-btn.active {
            border-bottom-color: rgba(145, 68, 255, 0.1);
            background: rgba(145, 68, 255, 0.05);
        }

        .settings-card {
            padding: 20px;
        }
    }
</style>
@endpush

@section('content')
<div class="trainer-dashboard">
  <div class="container-fluid custom-container">
    <div class="row">
      @include('frontend.userPanel.trainer.trainerNavbar')
      <div class="col-md-9 col-lg-10">
        <span class="openNav" onclick="openNav()"><i class="fas fa-bars"></i></span>
        <div class="main-content">
          <div class="settings-header">
              <h1 class="settings-title">Account Settings</h1>
          </div>

@if(session('success'))
    <div class="alert alert-success alert-dismissible fade show" role="alert">
        {{ session('success') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
@endif

@if(session('error'))
    <div class="alert alert-danger alert-dismissible fade show" role="alert">
        {{ session('error') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
@endif

<!-- Settings Tabs -->
<div class="settings-tabs">
    <button class="tab-btn active" onclick="showTab('notifications')">
        <i class="fas fa-bell"></i>
        Notifications
    </button>
    <button class="tab-btn" onclick="showTab('preferences')">
        <i class="fas fa-cog"></i>
        Preferences
    </button>
    <button class="tab-btn" onclick="showTab('security')">
        <i class="fas fa-shield-alt"></i>
        Security
    </button>
</div>

<!-- Notifications Tab -->
<div id="notifications" class="tab-content active">
    <div class="settings-card">
        <h3 class="card-title">
            <i class="fas fa-bell"></i>
            Notification Preferences
        </h3>
        
        <form method="POST" action="{{ route('trainer.settings.update') }}">
            @csrf
            @method('PUT')
            
            <div class="form-check">
                <input type="checkbox" name="notification_email" id="notification_email" 
                       class="form-check-input" value="1" 
                       {{ old('notification_email', $trainer->notification_email ?? true) ? 'checked' : '' }}>
                <div>
                    <label for="notification_email" class="form-check-label">
                        Email Notifications
                    </label>
                    <div class="form-check-description">
                        Receive email notifications for important updates and announcements
                    </div>
                </div>
            </div>
            
            <div class="form-check">
                <input type="checkbox" name="notification_assignment" id="notification_assignment" 
                       class="form-check-input" value="1" 
                       {{ old('notification_assignment', $trainer->notification_assignment ?? true) ? 'checked' : '' }}>
                <div>
                    <label for="notification_assignment" class="form-check-label">
                        Assignment Submissions
                    </label>
                    <div class="form-check-description">
                        Get notified when students submit assignments
                    </div>
                </div>
            </div>
            
            <div class="form-check">
                <input type="checkbox" name="notification_enrollment" id="notification_enrollment" 
                       class="form-check-input" value="1" 
                       {{ old('notification_enrollment', $trainer->notification_enrollment ?? true) ? 'checked' : '' }}>
                <div>
                    <label for="notification_enrollment" class="form-check-label">
                        New Enrollments
                    </label>
                    <div class="form-check-description">
                        Receive notifications when new students enroll in your courses
                    </div>
                </div>
            </div>
            
            <div class="form-check">
                <input type="checkbox" name="notification_message" id="notification_message" 
                       class="form-check-input" value="1" 
                       {{ old('notification_message', $trainer->notification_message ?? true) ? 'checked' : '' }}>
                <div>
                    <label for="notification_message" class="form-check-label">
                        Messages & Communications
                    </label>
                    <div class="form-check-description">
                        Get notified about messages from students and administrators
                    </div>
                </div>
            </div>
            
            <button type="submit" class="btn-save">
                <i class="fas fa-save"></i>
                Save Notification Settings
            </button>
        </form>
    </div>
</div>

<!-- Preferences Tab -->
<div id="preferences" class="tab-content">
    <div class="settings-card">
        <h3 class="card-title">
            <i class="fas fa-cog"></i>
            General Preferences
        </h3>
        
        <form method="POST" action="{{ route('trainer.settings.update') }}">
            @csrf
            @method('PUT')
            
            <div class="row">
                <div class="col-md-6">
                    <div class="form-group">
                        <label for="timezone" class="form-label">Timezone</label>
                        <select name="timezone" id="timezone" class="form-select">
                            <option value="">Select Timezone</option>
                            <option value="Asia/Dhaka" {{ old('timezone', $trainer->timezone) == 'Asia/Dhaka' ? 'selected' : '' }}>Asia/Dhaka (GMT+6)</option>
                            <option value="UTC" {{ old('timezone', $trainer->timezone) == 'UTC' ? 'selected' : '' }}>UTC (GMT+0)</option>
                            <option value="America/New_York" {{ old('timezone', $trainer->timezone) == 'America/New_York' ? 'selected' : '' }}>America/New_York (GMT-5)</option>
                            <option value="Europe/London" {{ old('timezone', $trainer->timezone) == 'Europe/London' ? 'selected' : '' }}>Europe/London (GMT+0)</option>
                        </select>
                        <div class="help-text">Choose your preferred timezone for scheduling and notifications</div>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="form-group">
                        <label for="language" class="form-label">Language</label>
                        <select name="language" id="language" class="form-select">
                            <option value="">Select Language</option>
                            <option value="en" {{ old('language', $trainer->language) == 'en' ? 'selected' : '' }}>English</option>
                            <option value="bn" {{ old('language', $trainer->language) == 'bn' ? 'selected' : '' }}>বাংলা</option>
                        </select>
                        <div class="help-text">Choose your preferred interface language</div>
                    </div>
                </div>
            </div>
            
            <button type="submit" class="btn-save">
                <i class="fas fa-save"></i>
                Save Preferences
            </button>
        </form>
    </div>
</div>

<!-- Security Tab -->
<div id="security" class="tab-content">
    <div class="settings-card">
        <h3 class="card-title">
            <i class="fas fa-shield-alt"></i>
            Change Password
        </h3>
        
        <form method="POST" action="{{ route('trainer.settings.password') }}" class="password-form">
            @csrf
            @method('PUT')
            
            <div class="form-group">
                <label for="current_password" class="form-label">Current Password *</label>
                <input type="password" name="current_password" id="current_password" 
                       class="form-control @error('current_password') is-invalid @enderror" required>
                @error('current_password')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>
            
            <div class="form-group">
                <label for="new_password" class="form-label">New Password *</label>
                <input type="password" name="new_password" id="new_password" 
                       class="form-control @error('new_password') is-invalid @enderror" required>
                @error('new_password')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
                <div class="help-text">Password must be at least 8 characters long</div>
            </div>
            
            <div class="form-group">
                <label for="new_password_confirmation" class="form-label">Confirm New Password *</label>
                <input type="password" name="new_password_confirmation" id="new_password_confirmation" 
                       class="form-control" required>
                <div class="help-text">Re-enter your new password to confirm</div>
            </div>
            
            <button type="submit" class="btn-save">
                <i class="fas fa-key"></i>
                Update Password
            </button>
        </form>
    </div>
</div>
        </div>
      </div>
    </div>
  </div>
</div>

@push('script')
<script>
function showTab(tabName) {
    // Hide all tab contents
    document.querySelectorAll('.tab-content').forEach(content => {
        content.classList.remove('active');
    });

    // Remove active class from all tab buttons
    document.querySelectorAll('.tab-btn').forEach(btn => {
        btn.classList.remove('active');
    });

    // Show selected tab content
    document.getElementById(tabName).classList.add('active');

    // Add active class to clicked tab button
    event.target.classList.add('active');
}

function openNav() { document.getElementById("sidebar").classList.add("show"); }
function closeNav() { document.getElementById("sidebar").classList.remove("show"); }
document.addEventListener('click', function(event) {
    const sidebar = document.getElementById('sidebar');
    const openBtn = document.querySelector('.openNav');
    if (window.innerWidth <= 768 && !sidebar.contains(event.target) && !openBtn.contains(event.target) && sidebar.classList.contains('show')) {
        closeNav();
    }
});
</script>
@endpush

@endsection
