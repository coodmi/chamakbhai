@extends('frontend.master')

@section('title')
Edit Profile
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
    .edit-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 30px;
        flex-wrap: wrap;
        gap: 20px;
    }

    .edit-title {
        color: var(--text-primary);
        font-size: 28px;
        font-weight: 700;
        margin: 0;
        background: linear-gradient(135deg, var(--primary-color) 0%, var(--primary-dark) 100%);
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
        background-clip: text;
    }

    .btn-back {
        background: rgba(107, 114, 128, 0.1);
        color: var(--text-secondary);
        border: 1px solid rgba(107, 114, 128, 0.2);
        padding: 10px 20px;
        border-radius: 10px;
        font-weight: 500;
        text-decoration: none;
        display: inline-flex;
        align-items: center;
        gap: 8px;
        transition: all 0.3s ease;
    }

    .btn-back:hover {
        background: var(--text-secondary);
        color: white;
        transform: translateY(-1px);
        text-decoration: none;
    }

    .form-container {
        background: rgba(255, 255, 255, 0.95);
        backdrop-filter: blur(15px);
        border: 1px solid rgba(145, 68, 255, 0.1);
        border-radius: 16px;
        padding: 30px;
        box-shadow: 0 4px 16px rgba(145, 68, 255, 0.08);
        position: relative;
        overflow: hidden;
    }

    .form-container::before {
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

    .form-container > * {
        position: relative;
        z-index: 2;
    }

    .form-section {
        margin-bottom: 30px;
    }

    .section-title {
        color: var(--text-primary);
        font-size: 18px;
        font-weight: 600;
        margin-bottom: 20px;
        display: flex;
        align-items: center;
        gap: 10px;
        padding-bottom: 10px;
        border-bottom: 2px solid rgba(145, 68, 255, 0.1);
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

    .form-control::placeholder {
        color: var(--text-muted);
    }

    textarea.form-control {
        resize: vertical;
        min-height: 100px;
    }

    .file-upload {
        position: relative;
        display: inline-block;
        cursor: pointer;
        width: 100%;
    }

    .file-upload input[type="file"] {
        position: absolute;
        opacity: 0;
        width: 100%;
        height: 100%;
        cursor: pointer;
    }

    .file-upload-label {
        display: flex;
        align-items: center;
        gap: 10px;
        padding: 12px 16px;
        background: rgba(255, 255, 255, 0.8);
        border: 1px solid rgba(145, 68, 255, 0.2);
        border-radius: 10px;
        cursor: pointer;
        transition: all 0.3s ease;
    }

    .file-upload-label:hover {
        border-color: var(--primary-color);
        background: white;
    }

    .current-image {
        width: 80px;
        height: 80px;
        border-radius: 50%;
        object-fit: cover;
        border: 2px solid rgba(145, 68, 255, 0.2);
        margin-bottom: 10px;
    }

    .form-actions {
        display: flex;
        gap: 15px;
        justify-content: flex-end;
        margin-top: 30px;
        padding-top: 20px;
        border-top: 1px solid rgba(145, 68, 255, 0.1);
    }

    .btn-submit {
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

    .btn-submit:hover {
        transform: translateY(-2px);
        box-shadow: 0 6px 20px rgba(145, 68, 255, 0.4);
    }

    .btn-cancel {
        background: rgba(107, 114, 128, 0.1);
        color: var(--text-secondary);
        border: 1px solid rgba(107, 114, 128, 0.2);
        padding: 12px 24px;
        border-radius: 10px;
        font-weight: 500;
        text-decoration: none;
        display: inline-flex;
        align-items: center;
        gap: 8px;
        transition: all 0.3s ease;
    }

    .btn-cancel:hover {
        background: var(--text-secondary);
        color: white;
        transform: translateY(-1px);
        text-decoration: none;
    }

    .invalid-feedback {
        color: var(--danger-color);
        font-size: 12px;
        margin-top: 5px;
        display: block;
    }

    .form-control.is-invalid, .form-select.is-invalid {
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
        .edit-header {
            flex-direction: column;
            align-items: stretch;
        }

        .form-container {
            padding: 20px;
        }

        .form-actions {
            flex-direction: column;
        }

        .btn-submit, .btn-cancel {
            justify-content: center;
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
          <div class="edit-header">
              <h1 class="edit-title">Edit Profile</h1>
              <a href="{{ route('trainer.profile.index') }}" class="btn-back">
                  <i class="fas fa-arrow-left"></i>
                  Back to Profile
              </a>
          </div>

@if(session('error'))
    <div class="alert alert-danger alert-dismissible fade show" role="alert">
        {{ session('error') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
@endif

<div class="form-container">
    <form method="POST" action="{{ route('trainer.profile.update') }}" enctype="multipart/form-data">
        @csrf
        @method('PUT')
        
        <!-- Basic Information -->
        <div class="form-section">
            <h3 class="section-title">
                <i class="fas fa-user"></i>
                Basic Information
            </h3>
            
            <div class="row">
                <div class="col-md-6">
                    <div class="form-group">
                        <label for="name" class="form-label">Full Name *</label>
                        <input type="text" name="name" id="name" 
                               class="form-control @error('name') is-invalid @enderror" 
                               value="{{ old('name', $trainer->name) }}" required>
                        @error('name')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="form-group">
                        <label for="email" class="form-label">Email Address *</label>
                        <input type="email" name="email" id="email" 
                               class="form-control @error('email') is-invalid @enderror" 
                               value="{{ old('email', $trainer->email) }}" required>
                        @error('email')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>
            </div>
            
            <div class="row">
                <div class="col-md-6">
                    <div class="form-group">
                        <label for="phone" class="form-label">Phone Number</label>
                        <input type="text" name="phone" id="phone" 
                               class="form-control @error('phone') is-invalid @enderror" 
                               value="{{ old('phone', $trainer->phone) }}">
                        @error('phone')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="form-group">
                        <label for="experience_years" class="form-label">Years of Experience</label>
                        <input type="number" name="experience_years" id="experience_years" 
                               class="form-control @error('experience_years') is-invalid @enderror" 
                               value="{{ old('experience_years', $trainer->experience_years) }}" min="0" max="50">
                        @error('experience_years')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>
            </div>
        </div>

        <!-- Professional Information -->
        <div class="form-section">
            <h3 class="section-title">
                <i class="fas fa-briefcase"></i>
                Professional Information
            </h3>
            
            <div class="form-group">
                <label for="bio" class="form-label">Bio</label>
                <textarea name="bio" id="bio" 
                          class="form-control @error('bio') is-invalid @enderror" 
                          placeholder="Tell us about yourself...">{{ old('bio', $trainer->bio) }}</textarea>
                @error('bio')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
                <div class="help-text">Brief description about your background and experience</div>
            </div>
            
            <div class="form-group">
                <label for="expertise" class="form-label">Areas of Expertise</label>
                <input type="text" name="expertise" id="expertise" 
                       class="form-control @error('expertise') is-invalid @enderror" 
                       value="{{ old('expertise', $trainer->expertise) }}"
                       placeholder="e.g., Web Development, Data Science, Mobile Apps">
                @error('expertise')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
                <div class="help-text">Comma-separated list of your specializations</div>
            </div>
        </div>

        <!-- Profile Picture -->
        <div class="form-section">
            <h3 class="section-title">
                <i class="fas fa-camera"></i>
                Profile Picture
            </h3>
            
            @if($trainer->avatar)
                <div class="form-group">
                    <label class="form-label">Current Picture</label>
                    <div>
                        <img src="{{ $trainer->avatar }}" alt="Current Profile" class="current-image">
                    </div>
                </div>
            @endif
            
            <div class="form-group">
                <label for="profile_image" class="form-label">Upload New Picture</label>
                <div class="file-upload">
                    <input type="file" name="profile_image" id="profile_image" 
                           class="@error('profile_image') is-invalid @enderror" 
                           accept="image/*">
                    <div class="file-upload-label">
                        <i class="fas fa-upload"></i>
                        <span>Choose image file...</span>
                    </div>
                </div>
                @error('profile_image')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
                <div class="help-text">Supported formats: JPEG, PNG, JPG, GIF. Max size: 2MB</div>
            </div>
        </div>

        <!-- Social Media Links -->
        <div class="form-section">
            <h3 class="section-title">
                <i class="fas fa-share-alt"></i>
                Social Media Links
            </h3>
            
            <div class="form-group">
                <label for="linkedin_url" class="form-label">LinkedIn Profile</label>
                <input type="url" name="linkedin_url" id="linkedin_url" 
                       class="form-control @error('linkedin_url') is-invalid @enderror" 
                       value="{{ old('linkedin_url', $trainer->linkedin_url) }}"
                       placeholder="https://linkedin.com/in/yourprofile">
                @error('linkedin_url')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>
            
            <div class="form-group">
                <label for="twitter_url" class="form-label">Twitter Profile</label>
                <input type="url" name="twitter_url" id="twitter_url" 
                       class="form-control @error('twitter_url') is-invalid @enderror" 
                       value="{{ old('twitter_url', $trainer->twitter_url) }}"
                       placeholder="https://twitter.com/yourusername">
                @error('twitter_url')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>
            
            <div class="form-group">
                <label for="website_url" class="form-label">Personal Website</label>
                <input type="url" name="website_url" id="website_url" 
                       class="form-control @error('website_url') is-invalid @enderror" 
                       value="{{ old('website_url', $trainer->website_url) }}"
                       placeholder="https://yourwebsite.com">
                @error('website_url')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>
        </div>

        <div class="form-actions">
            <a href="{{ route('trainer.profile.index') }}" class="btn-cancel">
                <i class="fas fa-times"></i>
                Cancel
            </a>
            <button type="submit" class="btn-submit">
                <i class="fas fa-save"></i>
                Update Profile
            </button>
        </div>
    </form>
</div>
        </div>
      </div>
    </div>
  </div>
</div>

@push('script')
<script>
document.getElementById('profile_image').addEventListener('change', function(e) {
    const fileName = e.target.files[0]?.name || 'Choose image file...';
    const label = e.target.parentElement.querySelector('span');
    label.textContent = fileName;
});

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
