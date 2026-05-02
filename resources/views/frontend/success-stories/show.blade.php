@extends('frontend.master')

@section('title', $successStory->student_name . ' - Success Story')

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

    .story-detail-page {
        background: var(--bg-light);
        min-height: 100vh;
        padding: 40px 0;
    }

    .story-hero {
        background: var(--bg-white);
        border: 1px solid var(--border-light);
        border-radius: 16px;
        padding: 48px;
        margin-bottom: 40px;
        box-shadow: var(--shadow-md);
    }

    .story-header {
        display: flex;
        align-items: center;
        gap: 24px;
        margin-bottom: 32px;
    }

    .story-avatar {
        width: 100px;
        height: 100px;
        border-radius: 50%;
        object-fit: cover;
        border: 3px solid var(--border-light);
    }

    .story-info h1 {
        font-size: 2rem;
        font-weight: 700;
        color: var(--text-primary);
        margin-bottom: 8px;
    }

    .story-role {
        font-size: 1.125rem;
        color: var(--text-secondary);
        margin-bottom: 4px;
    }

    .story-company {
        font-size: 1rem;
        color: var(--text-muted);
    }

    .story-badges {
        display: flex;
        flex-wrap: wrap;
        gap: 12px;
        margin-top: 16px;
    }

    .story-badge {
        background: var(--primary-light);
        color: var(--primary-color);
        padding: 8px 16px;
        border-radius: 20px;
        font-size: 0.875rem;
        font-weight: 500;
    }

    .story-badge.featured {
        background: var(--warning-color);
        color: white;
    }

    .story-content {
        background: var(--bg-white);
        border: 1px solid var(--border-light);
        border-radius: 16px;
        padding: 48px;
        margin-bottom: 40px;
        box-shadow: var(--shadow-sm);
    }

    .content-section {
        margin-bottom: 40px;
    }

    .content-section:last-child {
        margin-bottom: 0;
    }

    .section-title {
        font-size: 1.5rem;
        font-weight: 600;
        color: var(--text-primary);
        margin-bottom: 24px;
        display: flex;
        align-items: center;
        gap: 12px;
    }

    .section-title i {
        color: var(--primary-color);
    }

    .testimonial-text {
        font-size: 1.125rem;
        line-height: 1.7;
        color: var(--text-secondary);
        margin-bottom: 24px;
    }

    .video-container {
        position: relative;
        width: 100%;
        height: 0;
        padding-bottom: 56.25%; /* 16:9 aspect ratio */
        margin-bottom: 24px;
        border-radius: 12px;
        overflow: hidden;
        box-shadow: var(--shadow-md);
    }

    .video-container iframe {
        position: absolute;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        border: none;
    }

    .achievements-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
        gap: 24px;
        margin-bottom: 32px;
    }

    .achievement-card {
        background: var(--glass-bg);
        backdrop-filter: blur(10px);
        border: 1px solid var(--glass-border);
        border-radius: 12px;
        padding: 24px;
        text-align: center;
        transition: all 0.3s ease;
    }

    .achievement-card:hover {
        transform: translateY(-2px);
        box-shadow: var(--shadow-md);
        border-color: var(--primary-color);
    }

    .achievement-icon {
        font-size: 2rem;
        color: var(--primary-color);
        margin-bottom: 12px;
    }

    .achievement-value {
        font-size: 1.5rem;
        font-weight: 700;
        color: var(--text-primary);
        margin-bottom: 8px;
    }

    .achievement-label {
        font-size: 0.875rem;
        color: var(--text-secondary);
    }

    .skills-list {
        display: flex;
        flex-wrap: wrap;
        gap: 12px;
    }

    .skill-tag {
        background: var(--primary-light);
        color: var(--primary-color);
        padding: 8px 16px;
        border-radius: 20px;
        font-size: 0.875rem;
        font-weight: 500;
    }

    .related-stories {
        background: var(--bg-white);
        border: 1px solid var(--border-light);
        border-radius: 16px;
        padding: 48px;
        box-shadow: var(--shadow-sm);
    }

    .related-title {
        font-size: 1.5rem;
        font-weight: 600;
        color: var(--text-primary);
        margin-bottom: 32px;
        text-align: center;
    }

    .related-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
        gap: 24px;
    }

    .related-card {
        background: var(--bg-light);
        border: 1px solid var(--border-light);
        border-radius: 12px;
        padding: 24px;
        transition: all 0.3s ease;
    }

    .related-card:hover {
        transform: translateY(-2px);
        box-shadow: var(--shadow-md);
        border-color: var(--primary-color);
    }

    .related-card h4 {
        font-size: 1.125rem;
        font-weight: 600;
        color: var(--text-primary);
        margin-bottom: 8px;
    }

    .related-card p {
        font-size: 0.875rem;
        color: var(--text-secondary);
        margin-bottom: 16px;
    }

    .related-link {
        color: var(--primary-color);
        text-decoration: none;
        font-weight: 500;
        font-size: 0.875rem;
        display: inline-flex;
        align-items: center;
        gap: 6px;
        transition: all 0.3s ease;
    }

    .related-link:hover {
        color: var(--primary-dark);
        text-decoration: none;
    }

    /* Image Gallery Styles */
    .image-gallery {
        margin: 32px 0;
    }

    .gallery-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
        gap: 16px;
        margin-top: 20px;
    }

    .gallery-item {
        position: relative;
        border-radius: 12px;
        overflow: hidden;
        box-shadow: var(--shadow-sm);
        transition: all 0.3s ease;
        cursor: pointer;
    }

    .gallery-item:hover {
        transform: translateY(-4px);
        box-shadow: var(--shadow-lg);
    }

    .gallery-item img {
        width: 100%;
        height: 200px;
        object-fit: cover;
        display: block;
    }

    .gallery-item-overlay {
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        bottom: 0;
        background: rgba(0, 0, 0, 0.7);
        display: flex;
        align-items: center;
        justify-content: center;
        opacity: 0;
        transition: opacity 0.3s ease;
    }

    .gallery-item:hover .gallery-item-overlay {
        opacity: 1;
    }

    .gallery-item-overlay i {
        color: white;
        font-size: 2rem;
    }

    /* Lightbox Styles */
    .lightbox {
        display: none;
        position: fixed;
        z-index: 9999;
        left: 0;
        top: 0;
        width: 100%;
        height: 100%;
        background-color: rgba(0, 0, 0, 0.9);
    }

    .lightbox-content {
        position: relative;
        margin: auto;
        padding: 20px;
        width: 90%;
        max-width: 1200px;
        height: 100%;
        display: flex;
        align-items: center;
        justify-content: center;
    }

    .lightbox-image {
        max-width: 100%;
        max-height: 90%;
        object-fit: contain;
        border-radius: 8px;
    }

    .lightbox-close {
        position: absolute;
        top: 20px;
        right: 35px;
        color: white;
        font-size: 40px;
        font-weight: bold;
        cursor: pointer;
        z-index: 10000;
    }

    .lightbox-close:hover {
        color: var(--primary-color);
    }

    .lightbox-nav {
        position: absolute;
        top: 50%;
        transform: translateY(-50%);
        color: white;
        font-size: 24px;
        font-weight: bold;
        cursor: pointer;
        background: rgba(0, 0, 0, 0.5);
        padding: 10px 15px;
        border-radius: 5px;
        user-select: none;
    }

    .lightbox-nav:hover {
        background: rgba(0, 0, 0, 0.8);
        color: var(--primary-color);
    }

    .lightbox-prev {
        left: 20px;
    }

    .lightbox-next {
        right: 20px;
    }

    .lightbox-caption {
        position: absolute;
        bottom: 20px;
        left: 50%;
        transform: translateX(-50%);
        color: white;
        text-align: center;
        background: rgba(0, 0, 0, 0.7);
        padding: 10px 20px;
        border-radius: 5px;
        max-width: 80%;
    }

    .back-button {
        background: var(--glass-bg);
        backdrop-filter: blur(10px);
        border: 1px solid var(--glass-border);
        color: var(--text-secondary);
        padding: 12px 24px;
        border-radius: 8px;
        text-decoration: none;
        font-weight: 500;
        display: inline-flex;
        align-items: center;
        gap: 8px;
        transition: all 0.3s ease;
        margin-bottom: 24px;
    }

    .back-button:hover {
        background: var(--primary-color);
        color: white;
        text-decoration: none;
        transform: translateY(-1px);
        box-shadow: var(--shadow-md);
    }

    @media (max-width: 768px) {
        .story-hero {
            padding: 32px 24px;
        }

        .story-header {
            flex-direction: column;
            text-align: center;
            gap: 16px;
        }

        .story-content {
            padding: 32px 24px;
        }

        .related-stories {
            padding: 32px 24px;
        }

        .achievements-grid {
            grid-template-columns: 1fr;
        }

        .related-grid {
            grid-template-columns: 1fr;
        }
    }
</style>
@endpush

@section('content')
<div class="story-detail-page">
    <div class="container-fluid custom-container px-xxl-0">
        <a href="{{ route('success-stories') }}" class="back-button">
            <i class="fas fa-arrow-left"></i>
            Back to Success Stories
        </a>

        <!-- Story Hero -->
        <div class="story-hero">
            <div class="story-header">
                @if($successStory->profile_photo)
                    <img src="{{ $successStory->profile_photo }}" alt="{{ $successStory->student_name }}" class="story-avatar">
                @else
                    <div class="story-avatar" style="background: var(--primary-light); display: flex; align-items: center; justify-content: center; color: var(--primary-color); font-weight: 600; font-size: 2rem;">
                        {{ substr($successStory->student_name, 0, 1) }}
                    </div>
                @endif
                
                <div class="story-info">
                    <h1>{{ $successStory->student_name }}</h1>
                    @if($successStory->designation)
                        <div class="story-role">{{ $successStory->designation }}</div>
                    @endif
                    @if($successStory->company)
                        <div class="story-company">{{ $successStory->company }}</div>
                    @endif
                    @if($successStory->location)
                        <div class="story-company">{{ $successStory->location }}</div>
                    @endif
                    
                    <div class="story-badges">
                        @if($successStory->is_featured)
                            <span class="story-badge featured">
                                <i class="fas fa-star"></i>
                                Featured Story
                            </span>
                        @endif
                        <span class="story-badge">{{ $successStory->formatted_category }}</span>
                        @if($successStory->course)
                            <span class="story-badge">{{ $successStory->course->title }}</span>
                        @elseif($successStory->program_completed)
                            <span class="story-badge">{{ $successStory->program_completed }}</span>
                        @endif
                    </div>
                </div>
            </div>

            <!-- Achievements Overview -->
            @if($successStory->salary_increase_percentage || $successStory->career_change_months || $successStory->previous_role || $successStory->current_role)
                <div class="achievements-grid">
                    @if($successStory->previous_role && $successStory->current_role)
                        <div class="achievement-card">
                            <div class="achievement-icon">
                                <i class="fas fa-briefcase"></i>
                            </div>
                            <div class="achievement-value">Career Change</div>
                            <div class="achievement-label">{{ $successStory->previous_role }} → {{ $successStory->current_role }}</div>
                        </div>
                    @endif
                    
                    @if($successStory->salary_increase_percentage)
                        <div class="achievement-card">
                            <div class="achievement-icon">
                                <i class="fas fa-arrow-up"></i>
                            </div>
                            <div class="achievement-value">+{{ $successStory->salary_increase_percentage }}%</div>
                            <div class="achievement-label">Salary Increase</div>
                        </div>
                    @endif
                    
                    @if($successStory->career_change_months)
                        <div class="achievement-card">
                            <div class="achievement-icon">
                                <i class="fas fa-clock"></i>
                            </div>
                            <div class="achievement-value">{{ $successStory->career_change_months }} Months</div>
                            <div class="achievement-label">Time to Success</div>
                        </div>
                    @endif
                    
                    @if($successStory->completion_date)
                        <div class="achievement-card">
                            <div class="achievement-icon">
                                <i class="fas fa-graduation-cap"></i>
                            </div>
                            <div class="achievement-value">{{ $successStory->completion_date->format('M Y') }}</div>
                            <div class="achievement-label">Completed</div>
                        </div>
                    @endif
                </div>
            @endif
        </div>

        <!-- Story Content -->
        <div class="story-content">
            <!-- Video Section -->
            @if($successStory->video_embed_url && ($successStory->content_type === 'video' || $successStory->content_type === 'mixed'))
                <div class="content-section">
                    <h2 class="section-title">
                        <i class="fas fa-play"></i>
                        Video Testimonial
                    </h2>
                    <div class="video-container">
                        <iframe src="{{ $successStory->video_embed_url }}" 
                                allowfullscreen>
                        </iframe>
                    </div>
                </div>
            @endif

            <!-- Testimonial Text -->
            <div class="content-section">
                <h2 class="section-title">
                    <i class="fas fa-quote-left"></i>
                    Success Story
                </h2>
                <div class="testimonial-text">
                    {!! nl2br(e($successStory->testimonial_content)) !!}
                </div>
            </div>

            <!-- Image Gallery -->
            @if($successStory->images && count($successStory->images) > 0)
                <div class="content-section">
                    <h2 class="section-title">
                        <i class="fas fa-images"></i>
                        Gallery
                    </h2>
                    <div class="image-gallery">
                        <div class="gallery-grid">
                            @foreach($successStory->images as $index => $image)
                                @php
                                    $metadata = $successStory->image_metadata[$index] ?? [];
                                    $title = $metadata['title'] ?? "Gallery Image " . ($index + 1);
                                    $altText = $metadata['alt_text'] ?? $title;
                                @endphp
                                <div class="gallery-item" onclick="openLightbox({{ $index }})">
                                    <img src="{{ $image }}" alt="{{ $altText }}" loading="lazy">
                                    <div class="gallery-item-overlay">
                                        <i class="fas fa-expand"></i>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </div>
                </div>
            @endif

            <!-- Skills Gained -->
            @if($successStory->skills_gained && count($successStory->skills_gained) > 0)
                <div class="content-section">
                    <h2 class="section-title">
                        <i class="fas fa-tools"></i>
                        Skills Gained
                    </h2>
                    <div class="skills-list">
                        @foreach($successStory->skills_gained as $skill)
                            <span class="skill-tag">{{ $skill }}</span>
                        @endforeach
                    </div>
                </div>
            @endif

            <!-- Key Achievements -->
            @if($successStory->achievements && count($successStory->achievements) > 0)
                <div class="content-section">
                    <h2 class="section-title">
                        <i class="fas fa-trophy"></i>
                        Key Achievements
                    </h2>
                    <ul style="font-size: 1.125rem; line-height: 1.7; color: var(--text-secondary);">
                        @foreach($successStory->achievements as $achievement)
                            <li style="margin-bottom: 8px;">{{ $achievement }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif
        </div>

        <!-- Related Stories -->
        @if($relatedStories->count() > 0)
            <div class="related-stories">
                <h2 class="related-title">More Success Stories</h2>
                <div class="related-grid">
                    @foreach($relatedStories as $related)
                        <div class="related-card">
                            <h4>{{ $related->student_name }}</h4>
                            <p>{{ $related->excerpt }}</p>
                            <a href="{{ route('success-stories.show', $related->slug) }}" class="related-link">
                                Read Story
                                <i class="fas fa-arrow-right"></i>
                            </a>
                        </div>
                    @endforeach
                </div>
            </div>
        @endif
    </div>
</div>

<!-- Lightbox -->
@if($successStory->images && count($successStory->images) > 0)
<div id="lightbox" class="lightbox">
    <div class="lightbox-content">
        <span class="lightbox-close" onclick="closeLightbox()">&times;</span>
        <span class="lightbox-nav lightbox-prev" onclick="changeImage(-1)">&#10094;</span>
        <span class="lightbox-nav lightbox-next" onclick="changeImage(1)">&#10095;</span>
        <img id="lightbox-image" class="lightbox-image" src="" alt="">
        <div id="lightbox-caption" class="lightbox-caption"></div>
    </div>
</div>

<script>
let currentImageIndex = 0;
const images = @json($successStory->images ?? []);
const imageMetadata = @json($successStory->image_metadata ?? []);

function openLightbox(index) {
    currentImageIndex = index;
    const lightbox = document.getElementById('lightbox');
    const lightboxImage = document.getElementById('lightbox-image');
    const lightboxCaption = document.getElementById('lightbox-caption');
    
    lightboxImage.src = images[index];
    lightboxImage.alt = imageMetadata[index]?.alt_text || `Gallery Image ${index + 1}`;
    
    const title = imageMetadata[index]?.title;
    if (title) {
        lightboxCaption.textContent = title;
        lightboxCaption.style.display = 'block';
    } else {
        lightboxCaption.style.display = 'none';
    }
    
    lightbox.style.display = 'block';
    document.body.style.overflow = 'hidden';
}

function closeLightbox() {
    const lightbox = document.getElementById('lightbox');
    lightbox.style.display = 'none';
    document.body.style.overflow = 'auto';
}

function changeImage(direction) {
    currentImageIndex += direction;
    
    if (currentImageIndex >= images.length) {
        currentImageIndex = 0;
    } else if (currentImageIndex < 0) {
        currentImageIndex = images.length - 1;
    }
    
    const lightboxImage = document.getElementById('lightbox-image');
    const lightboxCaption = document.getElementById('lightbox-caption');
    
    lightboxImage.src = images[currentImageIndex];
    lightboxImage.alt = imageMetadata[currentImageIndex]?.alt_text || `Gallery Image ${currentImageIndex + 1}`;
    
    const title = imageMetadata[currentImageIndex]?.title;
    if (title) {
        lightboxCaption.textContent = title;
        lightboxCaption.style.display = 'block';
    } else {
        lightboxCaption.style.display = 'none';
    }
}

// Close lightbox when clicking outside the image
document.getElementById('lightbox').addEventListener('click', function(e) {
    if (e.target === this) {
        closeLightbox();
    }
});

// Keyboard navigation
document.addEventListener('keydown', function(e) {
    const lightbox = document.getElementById('lightbox');
    if (lightbox.style.display === 'block') {
        switch(e.key) {
            case 'Escape':
                closeLightbox();
                break;
            case 'ArrowLeft':
                changeImage(-1);
                break;
            case 'ArrowRight':
                changeImage(1);
                break;
        }
    }
});
</script>
@endif
@endsection
