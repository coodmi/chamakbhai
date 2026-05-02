@extends('frontend.master')

@section('content')
<style>
    .campus-ambassador-section {
        background: #f8f9fa;
        min-height: 100vh;
        padding: 120px 0 80px;
        position: relative;
    }

    .campus-ambassador-section::before {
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
        margin-bottom: 40px;
        font-size: 1.1rem;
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

    .social-media-section {
        background: #f8f9fa;
        border-radius: 15px;
        padding: 25px;
        margin: 30px 0;
        border: 1px solid #e9ecef;
    }

    .section-title {
        color: #495057;
        font-size: 1.2rem;
        font-weight: 600;
        margin-bottom: 20px;
        text-align: center;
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

    /* Glass effect for modern touch */
    .application-card {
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

    @media (max-width: 768px) {
        .application-card {
            margin: 20px;
            padding: 30px 20px;
        }

        .application-title {
            font-size: 2rem;
        }

        .campus-ambassador-section {
            padding: 100px 0 60px;
        }
    }
</style>

<div class="campus-ambassador-section">
    <div class="container">
        <div class="application-container">
            <div class="application-card">
                <h1 class="application-title">Become a Campus Ambassador</h1>
                <p class="application-subtitle">Join our community and represent our platform at your university</p>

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

                <form action="{{ route('campus-ambassador.store') }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    
                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label class="form-label">Full Name *</label>
                                <input type="text" name="name" class="form-control @error('name') is-invalid @enderror" 
                                       value="{{ old('name') }}" placeholder="Enter your full name" required>
                                @error('name')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label class="form-label">Email Address *</label>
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
                                <label class="form-label">Phone Number *</label>
                                <input type="tel" name="phone" class="form-control @error('phone') is-invalid @enderror" 
                                       value="{{ old('phone') }}" placeholder="Enter your phone number" required>
                                @error('phone')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label class="form-label">University *</label>
                                <input type="text" name="university" class="form-control @error('university') is-invalid @enderror" 
                                       value="{{ old('university') }}" placeholder="Enter your university name" required>
                                @error('university')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label class="form-label">Student ID *</label>
                                <input type="text" name="student_id" class="form-control @error('student_id') is-invalid @enderror" 
                                       value="{{ old('student_id') }}" placeholder="Enter your student ID" required>
                                @error('student_id')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label class="form-label">Year of Study *</label>
                                <select name="year_of_study" class="form-control @error('year_of_study') is-invalid @enderror" required>
                                    <option value="">Select your year</option>
                                    <option value="1st Year" {{ old('year_of_study') == '1st Year' ? 'selected' : '' }}>1st Year</option>
                                    <option value="2nd Year" {{ old('year_of_study') == '2nd Year' ? 'selected' : '' }}>2nd Year</option>
                                    <option value="3rd Year" {{ old('year_of_study') == '3rd Year' ? 'selected' : '' }}>3rd Year</option>
                                    <option value="4th Year" {{ old('year_of_study') == '4th Year' ? 'selected' : '' }}>4th Year</option>
                                    <option value="Masters" {{ old('year_of_study') == 'Masters' ? 'selected' : '' }}>Masters</option>
                                    <option value="PhD" {{ old('year_of_study') == 'PhD' ? 'selected' : '' }}>PhD</option>
                                </select>
                                @error('year_of_study')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                    </div>

                    <div class="form-group">
                        <label class="form-label">Course of Study *</label>
                        <input type="text" name="course_of_study" class="form-control @error('course_of_study') is-invalid @enderror" 
                               value="{{ old('course_of_study') }}" placeholder="e.g., Computer Science, Business Administration" required>
                        @error('course_of_study')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="form-group">
                        <label class="form-label">Why do you want to become a Campus Ambassador? *</label>
                        <textarea name="why_join" rows="4" class="form-control @error('why_join') is-invalid @enderror" 
                                  placeholder="Tell us why you're interested in this role (minimum 100 characters)" required>{{ old('why_join') }}</textarea>
                        @error('why_join')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="form-group">
                        <label class="form-label">Previous Experience (Optional)</label>
                        <textarea name="experience" rows="3" class="form-control @error('experience') is-invalid @enderror" 
                                  placeholder="Any relevant experience in marketing, events, or leadership">{{ old('experience') }}</textarea>
                        @error('experience')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="social-media-section">
                        <h3 class="section-title">Social Media Profiles (Optional)</h3>
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label class="form-label">Facebook</label>
                                    <input type="url" name="facebook" class="form-control @error('facebook') is-invalid @enderror" 
                                           value="{{ old('facebook') }}" placeholder="https://facebook.com/yourprofile">
                                    @error('facebook')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label class="form-label">Instagram</label>
                                    <input type="url" name="instagram" class="form-control @error('instagram') is-invalid @enderror" 
                                           value="{{ old('instagram') }}" placeholder="https://instagram.com/yourprofile">
                                    @error('instagram')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label class="form-label">LinkedIn</label>
                                    <input type="url" name="linkedin" class="form-control @error('linkedin') is-invalid @enderror" 
                                           value="{{ old('linkedin') }}" placeholder="https://linkedin.com/in/yourprofile">
                                    @error('linkedin')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label class="form-label">Twitter</label>
                                    <input type="url" name="twitter" class="form-control @error('twitter') is-invalid @enderror" 
                                           value="{{ old('twitter') }}" placeholder="https://twitter.com/yourprofile">
                                    @error('twitter')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="form-group">
                        <label class="form-label">Resume (Optional)</label>
                        <div class="file-upload-wrapper">
                            <input type="file" name="resume" id="resume" class="file-upload-input @error('resume') is-invalid @enderror" accept=".pdf,.doc,.docx">
                            <label for="resume" class="file-upload-label">
                                <i class="fas fa-cloud-upload-alt" style="font-size: 2rem; margin-bottom: 10px; display: block;"></i>
                                Click to upload your resume (PDF, DOC, DOCX - Max 2MB)
                            </label>
                        </div>
                        @error('resume')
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
document.getElementById('resume').addEventListener('change', function(e) {
    const label = document.querySelector('.file-upload-label');
    const fileName = e.target.files[0]?.name;
    if (fileName) {
        label.innerHTML = `<i class="fas fa-file-alt" style="font-size: 2rem; margin-bottom: 10px; display: block;"></i>Selected: ${fileName}`;
    }
});
</script>
@endsection
