@extends('backend.pages.course.wizard.layout')

@section('step-content')
<div class="row">
    <div class="col-12">
        <div class="callout callout-info">
            <h5><i class="fas fa-photo-video"></i> Media & Resources</h5>
            Upload the visual elements that will represent your course. High-quality images and videos help attract students and communicate professionalism.
        </div>
    </div>
</div>

<form method="POST" action="{{ route('admin.course.wizard.process', ['step' => 3]) }}" enctype="multipart/form-data" id="wizard-form">
    @csrf
    
    <!-- Debug information -->
    <input type="hidden" name="debug_info" value="step3_submission_{{ now()->timestamp }}">
    <input type="hidden" name="user_id" value="{{ auth()->id() }}">
    <input type="hidden" name="session_id" value="{{ session()->getId() }}">
    
    <!-- Form Action: {{ route('admin.course.wizard.process', ['step' => 3]) }} -->
    <!-- Current User: {{ auth()->user()->name ?? 'Not authenticated' }} -->
    <!-- Session ID: {{ session()->getId() }} -->
    
    <div class="row">
        <!-- Left Column -->
        <div class="col-lg-8">
            <!-- Course Image Card -->
            <div class="card card-primary">
                <div class="card-header">
                    <h3 class="card-title"><i class="fas fa-image"></i> Course Thumbnail Image</h3>
                </div>
                <div class="card-body">
                    <div class="upload-area" onclick="document.getElementById('image').click()">
                        <div class="upload-content">
                            <i class="fas fa-cloud-upload-alt fa-3x text-primary mb-3"></i>
                            <h5>Click to upload course image</h5>
                            <p class="text-muted">
                                Recommended: 1200x675px (16:9 ratio)<br>
                                Maximum file size: 2MB<br>
                                Formats: JPG, PNG, WebP
                            </p>
                            <input type="file" 
                                   name="image" 
                                   id="image"
                                   class="d-none @error('image') is-invalid @enderror" 
                                   accept=".jpg,.jpeg,.png,.gif,.webp"
                                   required>
                        </div>
                        <div class="upload-preview" id="image-preview" style="display: none;">
                            <img id="image-preview-img" src="" alt="Course Image Preview" class="img-fluid rounded">
                            <div class="upload-overlay">
                                <i class="fas fa-edit fa-2x text-white"></i>
                                <p class="text-white mb-0">Click to change image</p>
                            </div>
                        </div>
                    </div>
                    @error('image')
                        <div class="invalid-feedback d-block">{{ $message }}</div>
                    @enderror
                </div>
            </div>

            <!-- Certificate Template Card -->
            <div class="card card-success mt-3">
                <div class="card-header">
                    <h3 class="card-title"><i class="fas fa-certificate"></i> Certificate Template</h3>
                </div>
                <div class="card-body">
                    <div class="upload-area" onclick="document.getElementById('certificate').click()">
                        <div class="upload-content">
                            <i class="fas fa-certificate fa-3x text-success mb-3"></i>
                            <h5>Click to upload certificate template</h5>
                            <p class="text-muted">
                                Recommended: 1200x850px (A4 landscape)<br>
                                Maximum file size: 2MB<br>
                                Formats: JPG, PNG, WebP
                            </p>
                            <input type="file" 
                                   name="certificate" 
                                   id="certificate"
                                   class="d-none @error('certificate') is-invalid @enderror" 
                                   accept=".jpg,.jpeg,.png,.gif,.webp"
                                   required>
                        </div>
                        <div class="upload-preview" id="certificate-preview" style="display: none;">
                            <img id="certificate-preview-img" src="" alt="Certificate Preview" class="img-fluid rounded">
                            <div class="upload-overlay">
                                <i class="fas fa-edit fa-2x text-white"></i>
                                <p class="text-white mb-0">Click to change template</p>
                            </div>
                        </div>
                    </div>
                    @error('certificate')
                        <div class="invalid-feedback d-block">{{ $message }}</div>
                    @enderror
                </div>
            </div>
        </div>

        <!-- Right Column -->
        <div class="col-lg-4">
            <!-- Intro Video Card -->
            <div class="card card-secondary">
                <div class="card-header">
                    <h3 class="card-title"><i class="fas fa-video"></i> Course Intro Video</h3>
                </div>
                <div class="card-body">
                    <div class="video-input-container">
                        <div class="input-group">
                            <span class="input-group-text">
                                <i class="fab fa-youtube"></i>
                            </span>
                            <input type="url" 
                                   name="intro_video" 
                                   id="intro_video"
                                   class="form-control @error('intro_video') is-invalid @enderror" 
                                   value="{{ old('intro_video', $wizardData['course_data']['step3']['intro_video'] ?? '') }}"
                                   placeholder="https://youtube.com/watch?v=..."
                                   required>
                        </div>
                        @error('intro_video')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                        <small class="form-text text-muted">
                            Paste a YouTube, Vimeo, or direct video URL. This will be displayed as a course preview to potential students.
                        </small>
                    </div>

                    <!-- Video Preview -->
                    <div class="video-preview mt-3" id="video-preview" style="display: none;">
                        <div class="embed-responsive embed-responsive-16by9">
                            <iframe id="video-iframe" class="embed-responsive-item rounded" src="" allowfullscreen></iframe>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Media Guidelines -->
            <div class="callout callout-info mt-3">
                <h5><i class="fas fa-info-circle"></i> Media Guidelines</h5>
                <ul class="mb-0">
                    <li>Use high-quality, professional-looking images</li>
                    <li>Course image should be visually appealing and relevant</li>
                    <li>Certificate template will be used for student certificates</li>
                    <li>Intro video should be 30-90 seconds long</li>
                    <li>Ensure all content is original or properly licensed</li>
                </ul>
            </div>

            <!-- Quick Tips -->
            <div class="card card-warning">
                <div class="card-header">
                    <h3 class="card-title"><i class="fas fa-lightbulb"></i> Quick Tips</h3>
                </div>
                <div class="card-body">
                    <div class="tip-item mb-3">
                        <strong>Course Image:</strong>
                        <p class="text-muted mb-0">Should clearly represent your course topic and attract your target audience</p>
                    </div>
                    <div class="tip-item mb-3">
                        <strong>Certificate:</strong>
                        <p class="text-muted mb-0">Include your branding and leave space for student name and completion date</p>
                    </div>
                    <div class="tip-item">
                        <strong>Intro Video:</strong>
                        <p class="text-muted mb-0">Briefly explain what students will learn and why they should take your course</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</form>
@endsection

@section('navigation-buttons')
<button type="submit" form="wizard-form" class="btn btn-primary">
    <i class="fas fa-arrow-right me-1"></i> Next: Course Modules
</button>
@endsection

@push('script')
<script>
document.addEventListener('DOMContentLoaded', function() {
    // Set form ID for navigation button
    const form = document.querySelector('form');
    form.id = 'wizard-form';
    
    // Image upload preview
    function setupImagePreview(inputId, previewId, previewImgId) {
        const input = document.getElementById(inputId);
        const preview = document.getElementById(previewId);
        const previewImg = document.getElementById(previewImgId);
        
        input.addEventListener('change', function(e) {
            const file = e.target.files[0];
            if (file) {
                const reader = new FileReader();
                reader.onload = function(e) {
                    previewImg.src = e.target.result;
                    preview.style.display = 'block';
                    preview.previousElementSibling.style.display = 'none';
                };
                reader.readAsDataURL(file);
            }
        });
    }
    
    // Setup image previews
    setupImagePreview('image', 'image-preview', 'image-preview-img');
    setupImagePreview('certificate', 'certificate-preview', 'certificate-preview-img');
    
    // Video URL preview
    const videoInput = document.getElementById('intro_video');
    const videoPreview = document.getElementById('video-preview');
    const videoIframe = document.getElementById('video-iframe');
    
    function updateVideoPreview() {
        const url = videoInput.value.trim();
        if (url) {
            let embedUrl = '';
            
            // YouTube
            if (url.includes('youtube.com/watch?v=') || url.includes('youtu.be/')) {
                const videoId = url.includes('youtu.be/') 
                    ? url.split('youtu.be/')[1].split('?')[0]
                    : url.split('v=')[1].split('&')[0];
                embedUrl = `https://www.youtube.com/embed/${videoId}`;
            }
            // Vimeo
            else if (url.includes('vimeo.com/')) {
                const videoId = url.split('vimeo.com/')[1].split('?')[0];
                embedUrl = `https://player.vimeo.com/video/${videoId}`;
            }
            // Direct video URL
            else if (url.match(/\\.(mp4|webm|ogg)$/)) {
                embedUrl = url;
            }
            
            if (embedUrl) {
                videoIframe.src = embedUrl;
                videoPreview.style.display = 'block';
            } else {
                videoPreview.style.display = 'none';
            }
        } else {
            videoPreview.style.display = 'none';
        }
    }
    
    videoInput.addEventListener('blur', updateVideoPreview);
    videoInput.addEventListener('paste', function() {
        setTimeout(updateVideoPreview, 100);
    });
    
    // Initial video preview if URL exists
    if (videoInput.value) {
        updateVideoPreview();
    }
    
    // Drag and drop functionality
    function setupDragAndDrop(uploadArea, fileInput) {
        uploadArea.addEventListener('dragover', function(e) {
            e.preventDefault();
            uploadArea.classList.add('drag-over');
        });
        
        uploadArea.addEventListener('dragleave', function(e) {
            e.preventDefault();
            uploadArea.classList.remove('drag-over');
        });
        
        uploadArea.addEventListener('drop', function(e) {
            e.preventDefault();
            uploadArea.classList.remove('drag-over');
            
            const files = e.dataTransfer.files;
            if (files.length > 0) {
                fileInput.files = files;
                fileInput.dispatchEvent(new Event('change'));
            }
        });
    }
    
    // Setup drag and drop for upload areas
    const uploadAreas = document.querySelectorAll('.upload-area');
    uploadAreas.forEach((area, index) => {
        const fileInput = area.querySelector('input[type=\"file\"]');
        setupDragAndDrop(area, fileInput);
    });
    
    // File size validation
    function validateFileSize(input, maxSizeMB = 2) {
        input.addEventListener('change', function() {
            const file = this.files[0];
            if (file) {
                const maxSizeBytes = maxSizeMB * 1024 * 1024;
                if (file.size > maxSizeBytes) {
                    alert(`File size must be less than ${maxSizeMB}MB`);
                    this.value = '';
                    return false;
                }
            }
        });
    }
    
    validateFileSize(document.getElementById('image'));
    validateFileSize(document.getElementById('certificate'));
});
</script>
@endpush

@push('style')
<style>
    .callout {
        margin: 20px 0;
        padding: 15px 30px 15px 15px;
        border-left: 5px solid #eee;
    }
    
    .callout-info {
        border-left-color: #5bc0de;
        background-color: #d9edf7;
    }
    
    .card-header {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        color: white;
    }
    
    .card-secondary .card-header {
        background: linear-gradient(135deg, #6c757d 0%, #495057 100%);
    }
    
    .card-success .card-header {
        background: linear-gradient(135deg, #28a745 0%, #20c997 100%);
    }
    
    .card-warning .card-header {
        background: linear-gradient(135deg, #ffc107 0%, #fd7e14 100%);
    }
    
    .upload-area {
        border: 2px dashed #dee2e6;
        border-radius: 10px;
        padding: 2rem;
        text-align: center;
        transition: all 0.3s ease;
        cursor: pointer;
        position: relative;
        min-height: 200px;
        display: flex;
        align-items: center;
        justify-content: center;
    }
    
    .upload-area:hover,
    .upload-area.drag-over {
        border-color: #007bff;
        background-color: rgba(0, 123, 255, 0.05);
    }
    
    .upload-content {
        text-align: center;
    }
    
    .upload-preview {
        position: relative;
        width: 100%;
        height: 100%;
    }
    
    .upload-preview img {
        max-height: 200px;
        object-fit: cover;
        width: 100%;
    }
    
    .upload-overlay {
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        bottom: 0;
        background-color: rgba(0, 0, 0, 0.7);
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: center;
        opacity: 0;
        transition: opacity 0.3s ease;
        border-radius: 10px;
    }
    
    .upload-preview:hover .upload-overlay {
        opacity: 1;
    }
    
    .video-input-container .input-group-text {
        background-color: #ff0000;
        color: white;
        border-color: #ff0000;
    }
    
    .video-preview {
        border-radius: 10px;
        overflow: hidden;
    }
    
    .embed-responsive {
        position: relative;
        display: block;
        width: 100%;
        padding: 0;
        overflow: hidden;
    }
    
    .embed-responsive-16by9 {
        padding-bottom: 56.25%;
    }
    
    .embed-responsive-item {
        position: absolute;
        top: 0;
        bottom: 0;
        left: 0;
        width: 100%;
        height: 100%;
        border: 0;
    }
    
    .tip-item {
        border-left: 3px solid #007bff;
        padding-left: 1rem;
    }
    
    @media (max-width: 768px) {
        .upload-area {
            padding: 1rem;
            min-height: 150px;
        }
        
        .upload-area h5 {
            font-size: 1rem;
        }
        
        .upload-area p {
            font-size: 0.875rem;
        }
    }
</style>
@endpush