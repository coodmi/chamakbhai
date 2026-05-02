@extends('frontend.master')

@section('content')
<style>
    .instructor-section {
        background: #f8f9fa;
        min-height: 100vh;
        padding: 120px 0 80px;
        position: relative;
    }

    .instructor-section::before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        bottom: 0;
        background: linear-gradient(135deg, rgba(145, 68, 255, 0.03) 0%, rgba(145, 68, 255, 0.01) 100%);
        z-index: 1;
    }

    .application-container {
        position: relative;
        z-index: 2;
        max-width: 800px;
        margin: 0 auto;
    }

    .application-card {
        background: #ffffff;
        border: 1px solid #e9ecef;
        border-radius: 20px;
        padding: 40px;
        box-shadow: 0 10px 30px rgba(145, 68, 255, 0.1);
        position: relative;
        backdrop-filter: blur(10px);
        -webkit-backdrop-filter: blur(10px);
    }

    .application-card::before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        bottom: 0;
        background: linear-gradient(135deg,
            rgba(145, 68, 255, 0.02) 0%,
            rgba(145, 68, 255, 0.01) 50%,
            rgba(255, 255, 255, 0.02) 100%);
        border-radius: inherit;
        z-index: -1;
    }

    .application-title {
        color: #2c3e50;
        font-size: 2.5rem;
        font-weight: 700;
        text-align: center;
        margin-bottom: 10px;
        position: relative;
    }

    .application-title::after {
        content: '';
        position: absolute;
        bottom: -10px;
        left: 50%;
        transform: translateX(-50%);
        width: 80px;
        height: 3px;
        background: linear-gradient(90deg, #9144ff, #7c3aed);
        border-radius: 2px;
    }

    .application-subtitle {
        color: #6c757d;
        text-align: center;
        margin-bottom: 30px;
        font-size: 1.1rem;
        line-height: 1.6;
    }

    .intro-text {
        background: #f8f9fa;
        border-left: 4px solid #9144ff;
        padding: 20px;
        margin-bottom: 30px;
        border-radius: 8px;
        color: #495057;
        line-height: 1.6;
    }

    .benefits-list {
        list-style: none;
        padding: 0;
        margin: 15px 0;
    }

    .benefits-list li {
        padding: 5px 0;
        color: #495057;
    }

    .benefits-list li::before {
        content: '✅';
        margin-right: 10px;
    }

    .form-group {
        margin-bottom: 25px;
    }

    .form-label {
        color: #495057;
        font-weight: 600;
        margin-bottom: 8px;
        display: block;
        font-size: 0.95rem;
    }

    .required::after {
        content: ' *';
        color: #dc3545;
    }

    .form-control {
        background: #ffffff;
        border: 2px solid #e9ecef;
        border-radius: 12px;
        padding: 12px 16px;
        color: #495057;
        font-size: 0.95rem;
        transition: all 0.3s ease;
    }

    .form-control:focus {
        background: #ffffff;
        border-color: #9144ff;
        box-shadow: 0 0 0 3px rgba(145, 68, 255, 0.1);
        color: #495057;
        outline: none;
    }

    .form-control::placeholder {
        color: #adb5bd;
    }

    .form-control.is-invalid {
        border-color: #dc3545;
        box-shadow: 0 0 0 3px rgba(220, 53, 69, 0.1);
    }

    .invalid-feedback {
        color: #dc3545;
        font-size: 0.875rem;
        margin-top: 5px;
    }

    .btn-submit {
        background: linear-gradient(135deg, #9144ff 0%, #7c3aed 100%);
        border: none;
        border-radius: 12px;
        padding: 15px 40px;
        color: #fff;
        font-weight: 600;
        font-size: 1.1rem;
        transition: all 0.3s ease;
        box-shadow: 0 4px 15px rgba(145, 68, 255, 0.2);
        position: relative;
        overflow: hidden;
    }

    .btn-submit:hover {
        transform: translateY(-2px);
        box-shadow: 0 6px 20px rgba(145, 68, 255, 0.3);
        color: #fff;
    }

    .btn-submit:active {
        transform: translateY(0);
    }

    .alert {
        border-radius: 12px;
        border: none;
        padding: 15px 20px;
        margin-bottom: 25px;
    }

    .alert-success {
        background: #d4edda;
        color: #155724;
        border: 1px solid #c3e6cb;
    }

    .alert-danger {
        background: #f8d7da;
        color: #721c24;
        border: 1px solid #f5c6cb;
    }

    .file-upload-wrapper {
        position: relative;
        overflow: hidden;
        display: inline-block;
        width: 100%;
    }

    .file-upload-input {
        position: absolute;
        left: -9999px;
    }

    .file-upload-label {
        background: #f8f9fa;
        border: 2px dashed #dee2e6;
        border-radius: 12px;
        padding: 20px;
        text-align: center;
        cursor: pointer;
        transition: all 0.3s ease;
        display: block;
        color: #6c757d;
    }

    .file-upload-label:hover {
        background: #e9ecef;
        border-color: #9144ff;
        color: #495057;
    }

    .row {
        margin-left: -10px;
        margin-right: -10px;
    }

    .col-md-6 {
        padding-left: 10px;
        padding-right: 10px;
    }

    @media (max-width: 768px) {
        .application-card {
            margin: 20px;
            padding: 30px 20px;
        }
        
        .application-title {
            font-size: 2rem;
        }
        
        .instructor-section {
            padding: 100px 0 60px;
        }
    }
</style>

<div class="instructor-section">
    <div class="container">
        <div class="application-container">
            <div class="application-card">
                <h1 class="application-title">Become an Instructor at Elitepross</h1>
                <p class="application-subtitle">🚀 Inspire. Educate. Empower.</p>

                <div class="intro-text">
                    <p><strong>Do you have expertise in Digital Marketing, Web Development, Graphic Design, or Freelancing?</strong></p>
                    <p>Join Elitepross Inc, Bangladesh's leading upskilling and job-placement platform, and share your knowledge with thousands of eager learners.</p>
                    
                    <ul class="benefits-list">
                        <li><strong>Teach & Earn</strong> – Get rewarded for your expertise.</li>
                        <li><strong>Expand Your Reach</strong> – Connect with a growing community of learners.</li>
                        <li><strong>Flexible Teaching</strong> – Create courses on your schedule.</li>
                    </ul>
                    
                    <p>If you're passionate about teaching and want to help shape the future of digital skills, apply today! Fill out the form below and become a part of the Elitepross Instructor Community.</p>
                </div>

                @if(session('success'))
                    <div class="alert alert-success">
                        {{ session('success') }}
                    </div>
                @endif

                @if(session('error'))
                    <div class="alert alert-danger">
                        {{ session('error') }}
                    </div>
                @endif

                <form action="{{ route('instructor.store') }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    
                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label class="form-label required">Full Name</label>
                                <input type="text" name="full_name" class="form-control @error('full_name') is-invalid @enderror" 
                                       value="{{ old('full_name') }}" placeholder="Enter your full name" required>
                                @error('full_name')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label class="form-label required">Email</label>
                                <input type="email" name="email" class="form-control @error('email') is-invalid @enderror" 
                                       value="{{ old('email') }}" placeholder="Enter your email address" required>
                                @error('email')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label class="form-label required">Phone Number (WhatsApp Prefer)</label>
                                <input type="tel" name="phone" class="form-control @error('phone') is-invalid @enderror" 
                                       value="{{ old('phone') }}" placeholder="Enter your phone number" required>
                                @error('phone')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label class="form-label">LinkedIn Profile</label>
                                <input type="url" name="linkedin_profile" class="form-control @error('linkedin_profile') is-invalid @enderror" 
                                       value="{{ old('linkedin_profile') }}" placeholder="https://linkedin.com/in/yourprofile">
                                @error('linkedin_profile')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                    </div>

                    <div class="form-group">
                        <label class="form-label">Address</label>
                        <textarea name="address" rows="2" class="form-control @error('address') is-invalid @enderror" 
                                  placeholder="Enter your address">{{ old('address') }}</textarea>
                        @error('address')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label class="form-label required">Expertise Area</label>
                                <select name="expertise_area" class="form-control @error('expertise_area') is-invalid @enderror" required>
                                    <option value="">Select your expertise area</option>
                                    <option value="digital_marketing" {{ old('expertise_area') == 'digital_marketing' ? 'selected' : '' }}>Digital Marketing</option>
                                    <option value="web_development" {{ old('expertise_area') == 'web_development' ? 'selected' : '' }}>Web Development</option>
                                    <option value="graphic_design" {{ old('expertise_area') == 'graphic_design' ? 'selected' : '' }}>Graphic Design</option>
                                    <option value="freelancing" {{ old('expertise_area') == 'freelancing' ? 'selected' : '' }}>Freelancing</option>
                                    <option value="other" {{ old('expertise_area') == 'other' ? 'selected' : '' }}>Other</option>
                                </select>
                                @error('expertise_area')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label class="form-label required">Years of Experience</label>
                                <select name="years_of_experience" class="form-control @error('years_of_experience') is-invalid @enderror" required>
                                    <option value="">Select years of experience</option>
                                    <option value="1-2 years" {{ old('years_of_experience') == '1-2 years' ? 'selected' : '' }}>1-2 years</option>
                                    <option value="3-5 years" {{ old('years_of_experience') == '3-5 years' ? 'selected' : '' }}>3-5 years</option>
                                    <option value="5-10 years" {{ old('years_of_experience') == '5-10 years' ? 'selected' : '' }}>5-10 years</option>
                                    <option value="10+ years" {{ old('years_of_experience') == '10+ years' ? 'selected' : '' }}>10+ years</option>
                                </select>
                                @error('years_of_experience')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                    </div>

                    <div class="form-group">
                        <label class="form-label required">Fiverr & Upwork Profile Link</label>
                        <input type="url" name="fiverr_upwork_profile" class="form-control @error('fiverr_upwork_profile') is-invalid @enderror" 
                               value="{{ old('fiverr_upwork_profile') }}" placeholder="https://fiverr.com/yourprofile or https://upwork.com/yourprofile" required>
                        @error('fiverr_upwork_profile')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="form-group">
                        <label class="form-label required">Why do you want to join as an instructor?</label>
                        <textarea name="why_join" rows="4" class="form-control @error('why_join') is-invalid @enderror" 
                                  placeholder="Tell us why you're interested in becoming an instructor (minimum 100 characters)" required>{{ old('why_join') }}</textarea>
                        @error('why_join')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="form-group">
                        <label class="form-label">Portfolio (Optional)</label>
                        <div class="file-upload-wrapper">
                            <input type="file" name="portfolio" id="portfolio" class="file-upload-input @error('portfolio') is-invalid @enderror" accept=".pdf,.doc,.docx">
                            <label for="portfolio" class="file-upload-label">
                                <i class="fas fa-cloud-upload-alt" style="font-size: 2rem; margin-bottom: 10px; display: block;"></i>
                                Click to upload your portfolio (PDF, DOC, DOCX - Max 5MB)
                            </label>
                        </div>
                        @error('portfolio')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="text-center">
                        <button type="submit" class="btn btn-submit">
                            <i class="fas fa-paper-plane me-2"></i>
                            Submit Application
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<script>
document.getElementById('portfolio').addEventListener('change', function(e) {
    const label = document.querySelector('.file-upload-label');
    const fileName = e.target.files[0]?.name;
    if (fileName) {
        label.innerHTML = `<i class="fas fa-file-alt" style="font-size: 2rem; margin-bottom: 10px; display: block;"></i>Selected: ${fileName}`;
    }
});
</script>
@endsection
