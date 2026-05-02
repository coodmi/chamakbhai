@extends('frontend.master')

@section('title')
Profile Settings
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

    /* Sidebar styling - Match dashboard exactly */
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
        position: relative;
        overflow: hidden;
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

    #sidebar .nav-link i {
        font-size: 16px;
        width: 20px;
        text-align: center;
        flex-shrink: 0;
    }

    /* Mobile Navigation */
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
        transition: all 0.3s ease;
        box-shadow: 0 4px 16px rgba(145, 68, 255, 0.08);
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
        transition: color 0.3s ease;
    }

    .main-content {
        background: transparent;
        padding: 0;
        margin: 0;
    }

    /* Responsive Design */
    @media (max-width: 768px) {
        .trainer-dashboard {
            padding: 10px 0;
        }

        .custom-container {
            padding: 0 15px;
        }

        .col-md-3 {
            display: none;
        }

        .col-md-9 {
            flex: 0 0 100%;
            max-width: 100%;
            padding-left: 15px;
            padding-right: 15px;
        }

        #sidebar {
            position: fixed !important;
            top: 0;
            left: -100%;
            width: 280px !important;
            height: 100vh !important;
            z-index: 1050;
            transition: left 0.3s ease;
            border-radius: 0 !important;
            padding-top: 60px !important;
            margin-bottom: 0 !important;
        }

        #sidebar.show {
            left: 0 !important;
        }

        .openNav {
            display: block !important;
        }

        .closebtn {
            display: block !important;
        }
    }

    @media (min-width: 769px) {
        .col-md-9 {
            padding-left: 20px;
        }

        .openNav {
            display: none;
        }

        .closebtn {
            display: none;
        }
    }
    .profile-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 30px;
        flex-wrap: wrap;
        gap: 20px;
    }

    .profile-title {
        color: var(--text-primary);
        font-size: 28px;
        font-weight: 700;
        margin: 0;
        background: linear-gradient(135deg, var(--primary-color) 0%, var(--primary-dark) 100%);
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
        background-clip: text;
    }

    .btn-edit {
        background: linear-gradient(135deg, var(--primary-color) 0%, var(--primary-dark) 100%);
        color: white;
        border: none;
        padding: 12px 24px;
        border-radius: 12px;
        font-weight: 600;
        text-decoration: none;
        display: inline-flex;
        align-items: center;
        gap: 8px;
        transition: all 0.3s ease;
        box-shadow: 0 4px 12px rgba(145, 68, 255, 0.3);
    }

    .btn-edit:hover {
        transform: translateY(-2px);
        box-shadow: 0 6px 20px rgba(145, 68, 255, 0.4);
        color: white;
        text-decoration: none;
    }

    .profile-content {
        display: grid;
        grid-template-columns: 1fr 2fr;
        gap: 30px;
        margin-bottom: 30px;
    }

    .profile-card {
        background: rgba(255, 255, 255, 0.95);
        backdrop-filter: blur(15px);
        border: 1px solid rgba(145, 68, 255, 0.1);
        border-radius: 16px;
        padding: 30px;
        box-shadow: 0 4px 16px rgba(145, 68, 255, 0.08);
        position: relative;
        overflow: hidden;
    }

    .profile-card::before {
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

    .profile-card > * {
        position: relative;
        z-index: 2;
    }

    .profile-avatar {
        text-align: center;
        margin-bottom: 25px;
    }

    .avatar-img {
        width: 120px;
        height: 120px;
        border-radius: 50%;
        object-fit: cover;
        border: 4px solid rgba(145, 68, 255, 0.2);
        margin-bottom: 15px;
    }

    .avatar-placeholder {
        width: 120px;
        height: 120px;
        border-radius: 50%;
        background: linear-gradient(135deg, var(--primary-color) 0%, var(--primary-dark) 100%);
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 48px;
        color: white;
        margin: 0 auto 15px;
    }

    .trainer-name {
        font-size: 24px;
        font-weight: 700;
        color: var(--text-primary);
        margin-bottom: 8px;
    }

    .trainer-email {
        color: var(--text-secondary);
        font-size: 16px;
        margin-bottom: 20px;
    }

    .stats-grid {
        display: grid;
        grid-template-columns: repeat(2, 1fr);
        gap: 15px;
    }

    .stat-item {
        text-align: center;
        padding: 15px;
        background: rgba(145, 68, 255, 0.05);
        border-radius: 12px;
        border: 1px solid rgba(145, 68, 255, 0.1);
    }

    .stat-number {
        font-size: 24px;
        font-weight: 700;
        color: var(--primary-color);
        margin-bottom: 5px;
    }

    .stat-label {
        font-size: 12px;
        color: var(--text-secondary);
        text-transform: uppercase;
        letter-spacing: 0.5px;
    }

    .profile-details h3 {
        color: var(--text-primary);
        font-size: 20px;
        font-weight: 600;
        margin-bottom: 20px;
        display: flex;
        align-items: center;
        gap: 10px;
    }

    .detail-row {
        display: flex;
        justify-content: space-between;
        align-items: center;
        padding: 15px 0;
        border-bottom: 1px solid rgba(145, 68, 255, 0.1);
    }

    .detail-row:last-child {
        border-bottom: none;
    }

    .detail-label {
        font-weight: 600;
        color: var(--text-secondary);
        font-size: 14px;
    }

    .detail-value {
        color: var(--text-primary);
        font-size: 14px;
        text-align: right;
        max-width: 60%;
    }

    .social-links {
        display: flex;
        gap: 10px;
        margin-top: 20px;
        justify-content: center;
    }

    .social-link {
        width: 40px;
        height: 40px;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        color: white;
        text-decoration: none;
        transition: all 0.3s ease;
    }

    .social-link.linkedin {
        background: #0077b5;
    }

    .social-link.twitter {
        background: #1da1f2;
    }

    .social-link.website {
        background: var(--primary-color);
    }

    .social-link:hover {
        transform: translateY(-2px);
        box-shadow: 0 4px 12px rgba(0, 0, 0, 0.2);
    }

    @media (max-width: 768px) {
        .profile-content {
            grid-template-columns: 1fr;
        }

        .profile-header {
            flex-direction: column;
            align-items: stretch;
        }

        .stats-grid {
            grid-template-columns: repeat(4, 1fr);
        }

        .detail-row {
            flex-direction: column;
            align-items: flex-start;
            gap: 5px;
        }

        .detail-value {
            max-width: 100%;
            text-align: left;
        }
    }
</style>
@endpush

@section('content')
<div class="trainer-dashboard">
  <div class="container-fluid custom-container">
    <div class="row">
      <!-- Left Sidebar -->
      @include('frontend.userPanel.trainer.trainerNavbar')

      <!-- Right Content -->
      <div class="col-md-9 col-lg-10">
        <span class="openNav" onclick="openNav()">
          <i class="fas fa-bars"></i>
        </span>

        <div class="main-content">
          <div class="profile-header">
              <h1 class="profile-title">Profile Settings</h1>
              <a href="{{ route('trainer.profile.edit') }}" class="btn-edit">
                  <i class="fas fa-edit"></i>
                  Edit Profile
              </a>
          </div>

@if(session('success'))
    <div class="alert alert-success alert-dismissible fade show" role="alert">
        {{ session('success') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
@endif

<div class="profile-content">
    <!-- Left Column - Avatar and Stats -->
    <div class="profile-card">
        <div class="profile-avatar">
            @if($trainer->avatar)
                <img src="{{ $trainer->avatar }}" alt="{{ $trainer->name }}" class="avatar-img">
            @else
                <div class="avatar-placeholder">
                    {{ strtoupper(substr($trainer->name, 0, 1)) }}
                </div>
            @endif
            
            <div class="trainer-name">{{ $trainer->name }}</div>
            <div class="trainer-email">{{ $trainer->email }}</div>
        </div>

        <div class="stats-grid">
            <div class="stat-item">
                <div class="stat-number">{{ $stats['courses_count'] }}</div>
                <div class="stat-label">Courses</div>
            </div>
            <div class="stat-item">
                <div class="stat-number">{{ $stats['students_count'] }}</div>
                <div class="stat-label">Students</div>
            </div>
            <div class="stat-item">
                <div class="stat-number">{{ $stats['lessons_count'] }}</div>
                <div class="stat-label">Lessons</div>
            </div>
            <div class="stat-item">
                <div class="stat-number">{{ $stats['assignments_count'] }}</div>
                <div class="stat-label">Assignments</div>
            </div>
        </div>

        @if($trainer->linkedin_url || $trainer->twitter_url || $trainer->website_url)
            <div class="social-links">
                @if($trainer->linkedin_url)
                    <a href="{{ $trainer->linkedin_url }}" target="_blank" class="social-link linkedin">
                        <i class="fab fa-linkedin-in"></i>
                    </a>
                @endif
                @if($trainer->twitter_url)
                    <a href="{{ $trainer->twitter_url }}" target="_blank" class="social-link twitter">
                        <i class="fab fa-twitter"></i>
                    </a>
                @endif
                @if($trainer->website_url)
                    <a href="{{ $trainer->website_url }}" target="_blank" class="social-link website">
                        <i class="fas fa-globe"></i>
                    </a>
                @endif
            </div>
        @endif
    </div>

    <!-- Right Column - Profile Details -->
    <div class="profile-card">
        <div class="profile-details">
            <h3><i class="fas fa-user"></i> Personal Information</h3>
            
            <div class="detail-row">
                <span class="detail-label">Full Name</span>
                <span class="detail-value">{{ $trainer->name }}</span>
            </div>
            
            <div class="detail-row">
                <span class="detail-label">Email Address</span>
                <span class="detail-value">{{ $trainer->email }}</span>
            </div>
            
            <div class="detail-row">
                <span class="detail-label">Phone Number</span>
                <span class="detail-value">{{ $trainer->phone ?? 'Not provided' }}</span>
            </div>
            
            <div class="detail-row">
                <span class="detail-label">Experience Years</span>
                <span class="detail-value">{{ $trainer->experience_years ? $trainer->experience_years . ' years' : 'Not specified' }}</span>
            </div>
            
            @if($trainer->bio)
                <div class="detail-row">
                    <span class="detail-label">Bio</span>
                    <span class="detail-value">{{ $trainer->bio }}</span>
                </div>
            @endif
            
            @if($trainer->expertise)
                <div class="detail-row">
                    <span class="detail-label">Expertise</span>
                    <span class="detail-value">{{ $trainer->expertise }}</span>
                </div>
            @endif
            
            <div class="detail-row">
                <span class="detail-label">Member Since</span>
                <span class="detail-value">{{ $trainer->created_at->format('M d, Y') }}</span>
            </div>
        </div>
    </div>
</div>
        </div>
      </div>
    </div>
  </div>
</div>

@push('script')
<script>
function openNav() {
    document.getElementById("sidebar").classList.add("show");
}

function closeNav() {
    document.getElementById("sidebar").classList.remove("show");
}

// Close sidebar when clicking outside on mobile
document.addEventListener('click', function(event) {
    const sidebar = document.getElementById('sidebar');
    const openBtn = document.querySelector('.openNav');

    if (window.innerWidth <= 768 &&
        !sidebar.contains(event.target) &&
        !openBtn.contains(event.target) &&
        sidebar.classList.contains('show')) {
        closeNav();
    }
});
</script>
@endpush

@endsection
