@extends('frontend.master')

@section('title', 'Success Stories')

@push('style')
<style>
    :root {
        --primary-color: #9144ff;
        --primary-light: rgba(145, 68, 255, 0.1);
        --primary-dark: #7c3aed;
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

    .success-stories-page {
        background: var(--bg-white);
        min-height: 100vh;
        padding: 60px 0;
    }

    .page-header {
        text-align: center;
        margin-bottom: 60px;
    }

    .page-title {
        font-size: 2.5rem;
        font-weight: 700;
        color: var(--text-primary);
        margin-bottom: 16px;
    }

    .page-subtitle {
        font-size: 1.125rem;
        color: var(--text-secondary);
        max-width: 600px;
        margin: 0 auto;
    }

    .stories-container {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(380px, 1fr));
        gap: 24px;
        margin-bottom: 60px;
    }

    .story-card {
        background: var(--bg-white);
        border: 1px solid var(--border-light);
        border-radius: 12px;
        overflow: hidden;
        transition: all 0.3s ease;
        box-shadow: var(--shadow-sm);
        position: relative;
        height: fit-content;
    }

    .story-card:hover {
        transform: translateY(-4px);
        box-shadow: var(--shadow-md);
        border-color: var(--primary-color);
    }

    .story-header {
        padding: 20px 20px 0;
        display: flex;
        align-items: center;
        gap: 12px;
    }

    .student-avatar {
        width: 48px;
        height: 48px;
        border-radius: 50%;
        object-fit: cover;
        border: 2px solid var(--border-light);
        flex-shrink: 0;
    }

    .student-info {
        flex: 1;
        min-width: 0;
    }

    .student-info h3 {
        font-size: 1rem;
        font-weight: 600;
        color: var(--text-primary);
        margin-bottom: 2px;
        white-space: nowrap;
        overflow: hidden;
        text-overflow: ellipsis;
    }

    .student-role {
        font-size: 0.8rem;
        color: var(--text-secondary);
        margin-bottom: 1px;
        white-space: nowrap;
        overflow: hidden;
        text-overflow: ellipsis;
    }

    .student-company {
        font-size: 0.75rem;
        color: var(--text-muted);
        white-space: nowrap;
        overflow: hidden;
        text-overflow: ellipsis;
    }

    .rating-section {
        display: flex;
        align-items: center;
        gap: 6px;
        padding: 0 20px;
        margin-top: 12px;
    }

    .stars {
        display: flex;
        gap: 1px;
    }

    .star {
        color: #fbbf24;
        font-size: 14px;
    }

    .star.empty {
        color: #e5e7eb;
    }

    .rating-text {
        font-size: 0.75rem;
        color: var(--text-secondary);
        font-weight: 500;
    }

    .story-content {
        padding: 16px 20px 20px;
    }

    .testimonial-text {
        font-size: 0.875rem;
        line-height: 1.5;
        color: var(--text-secondary);
        margin-bottom: 16px;
        display: -webkit-box;
        -webkit-line-clamp: 3;
        -webkit-box-orient: vertical;
        overflow: hidden;
    }

    .achievement-metrics {
        display: flex;
        gap: 12px;
        margin-bottom: 16px;
        flex-wrap: wrap;
    }

    .metric {
        text-align: center;
        background: var(--bg-light);
        padding: 8px 12px;
        border-radius: 6px;
        min-width: 70px;
        flex: 1;
    }

    .metric-value {
        font-size: 0.875rem;
        font-weight: 700;
        color: var(--primary-color);
        margin-bottom: 2px;
    }

    .metric-label {
        font-size: 0.65rem;
        color: var(--text-muted);
        font-weight: 500;
        line-height: 1.2;
    }

    .story-footer {
        display: flex;
        justify-content: space-between;
        align-items: center;
        padding-top: 12px;
        border-top: 1px solid var(--border-light);
    }

    .course-tag {
        background: var(--primary-light);
        color: var(--primary-color);
        padding: 4px 8px;
        border-radius: 12px;
        font-size: 0.7rem;
        font-weight: 500;
        max-width: 120px;
        white-space: nowrap;
        overflow: hidden;
        text-overflow: ellipsis;
    }

    .read-more-btn {
        background: var(--primary-color);
        color: white;
        border: none;
        padding: 6px 12px;
        border-radius: 6px;
        font-size: 0.75rem;
        font-weight: 500;
        text-decoration: none;
        transition: all 0.3s ease;
        display: inline-flex;
        align-items: center;
        gap: 4px;
    }

    .read-more-btn:hover {
        background: var(--primary-dark);
        color: white;
        text-decoration: none;
        transform: translateY(-1px);
    }

    .featured-badge {
        position: absolute;
        top: 12px;
        right: 12px;
        background: #f59e0b;
        color: white;
        padding: 4px 8px;
        border-radius: 4px;
        font-size: 0.65rem;
        font-weight: 600;
        display: flex;
        align-items: center;
        gap: 3px;
        z-index: 10;
    }

    .video-section {
        position: relative;
        width: 100%;
        height: 180px;
        background: #000;
        overflow: hidden;
    }

    .video-section iframe {
        width: 100%;
        height: 100%;
        border: none;
    }

    .video-section img {
        width: 100%;
        height: 100%;
        object-fit: cover;
    }

    .video-overlay {
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        bottom: 0;
        background: rgba(0, 0, 0, 0.3);
        display: flex;
        align-items: center;
        justify-content: center;
        cursor: pointer;
        transition: all 0.3s ease;
    }

    .video-overlay:hover {
        background: rgba(0, 0, 0, 0.5);
    }

    .play-button {
        width: 48px;
        height: 48px;
        background: var(--primary-color);
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        color: white;
        font-size: 18px;
        transition: all 0.3s ease;
    }

    .play-button:hover {
        transform: scale(1.1);
        background: var(--primary-dark);
    }

    .pagination-wrapper {
        display: flex;
        justify-content: center;
        margin-top: 60px;
    }

    @media (max-width: 768px) {
        .success-stories-page {
            padding: 40px 0;
        }

        .page-title {
            font-size: 2rem;
        }

        .stories-container {
            grid-template-columns: 1fr;
            gap: 20px;
            margin-bottom: 40px;
        }

        .story-header {
            padding: 16px 16px 0;
        }

        .rating-section {
            padding: 0 16px;
        }

        .story-content {
            padding: 12px 16px 16px;
        }

        .achievement-metrics {
            gap: 8px;
        }

        .metric {
            min-width: 60px;
            padding: 6px 8px;
        }

        .metric-value {
            font-size: 0.8rem;
        }

        .metric-label {
            font-size: 0.6rem;
        }

        .video-section {
            height: 200px;
        }
    }
</style>
@endpush

@section('content')
<div class="success-stories-page">
    <div class="container-fluid custom-container px-xxl-0">
        <!-- Page Header -->
        <div class="page-header">
            <h1 class="page-title">Success Stories</h1>
            <p class="page-subtitle">
                Real stories from our students who transformed their careers through our programs
            </p>
        </div>

        <!-- Stories Container -->
        <div class="stories-container">
            @forelse($successStories as $story)
                <div class="story-card">
                    @if($story->is_featured)
                        <div class="featured-badge">
                            <i class="fas fa-star"></i>
                            Featured
                        </div>
                    @endif

                    <!-- Video Section -->
                    @if($story->video_embed_url && ($story->content_type === 'video' || $story->content_type === 'mixed'))
                        <div class="video-section">
                            <iframe src="{{ $story->video_embed_url }}" allowfullscreen></iframe>
                        </div>
                    @elseif($story->video_thumbnail)
                        <div class="video-section">
                            <img src="{{ $story->video_thumbnail }}" alt="Video thumbnail">
                            <div class="video-overlay" onclick="playVideo(this, '{{ $story->video_embed_url }}')">
                                <div class="play-button">
                                    <i class="fas fa-play"></i>
                                </div>
                            </div>
                        </div>
                    @endif

                    <!-- Student Header -->
                    <div class="story-header">
                        @if($story->profile_photo)
                            <img src="{{ $story->profile_photo }}" alt="{{ $story->student_name }}" class="student-avatar">
                        @else
                            <div class="student-avatar" style="background: var(--primary-light); display: flex; align-items: center; justify-content: center; color: var(--primary-color); font-weight: 600; font-size: 1.1rem;">
                                {{ substr($story->student_name, 0, 1) }}
                            </div>
                        @endif

                        <div class="student-info">
                            <h3>{{ $story->student_name }}</h3>
                            @if($story->designation)
                                <div class="student-role">{{ $story->designation }}</div>
                            @endif
                            @if($story->company)
                                <div class="student-company">{{ $story->company }}</div>
                            @endif
                        </div>
                    </div>

                    <!-- Rating -->
                    <div class="rating-section">
                        <div class="stars">
                            @for($i = 1; $i <= 5; $i++)
                                <i class="fas fa-star star {{ $i <= $story->rating ? '' : 'empty' }}"></i>
                            @endfor
                        </div>
                        <span class="rating-text">{{ $story->rating }}/5</span>
                    </div>

                    <div class="story-content">
                        <!-- Testimonial -->
                        <p class="testimonial-text">{{ $story->testimonial_content }}</p>

                        <!-- Achievement Metrics -->
                        @if($story->salary_increase_percentage || $story->career_change_months || $story->completion_date)
                            <div class="achievement-metrics">
                                @if($story->salary_increase_percentage)
                                    <div class="metric">
                                        <div class="metric-value">+{{ $story->salary_increase_percentage }}%</div>
                                        <div class="metric-label">Salary Increase</div>
                                    </div>
                                @endif
                                @if($story->career_change_months)
                                    <div class="metric">
                                        <div class="metric-value">{{ $story->career_change_months }}</div>
                                        <div class="metric-label">Months to Success</div>
                                    </div>
                                @endif
                                @if($story->completion_date)
                                    <div class="metric">
                                        <div class="metric-value">{{ $story->completion_date->format('M Y') }}</div>
                                        <div class="metric-label">Completed</div>
                                    </div>
                                @endif
                            </div>
                        @endif

                        <!-- Footer -->
                        <div class="story-footer">
                            @if($story->course)
                                <span class="course-tag" title="{{ $story->course->title }}">{{ $story->course->title }}</span>
                            @elseif($story->program_completed)
                                <span class="course-tag" title="{{ $story->program_completed }}">{{ $story->program_completed }}</span>
                            @else
                                <span></span>
                            @endif

                            <a href="{{ route('success-stories.show', $story->slug) }}" class="read-more-btn">
                                Read More
                                <i class="fas fa-arrow-right"></i>
                            </a>
                        </div>
                    </div>
                </div>
            @empty
                <div style="grid-column: 1 / -1; text-align: center; padding: 60px 20px; color: var(--text-muted);">
                    <i class="fas fa-users" style="font-size: 4rem; margin-bottom: 24px;"></i>
                    <h3 style="font-size: 1.5rem; font-weight: 600; margin-bottom: 12px; color: var(--text-secondary);">No Success Stories Yet</h3>
                    <p>Check back soon for inspiring stories from our students.</p>
                </div>
            @endforelse
        </div>

        <!-- Pagination -->
        @if($successStories->hasPages())
            <div class="pagination-wrapper">
                {{ $successStories->links() }}
            </div>
        @endif
    </div>
</div>
@endsection

@push('script')
<script>
function playVideo(element, videoUrl) {
    const videoContainer = element.parentElement;
    const iframe = document.createElement('iframe');
    iframe.src = videoUrl + '?autoplay=1';
    iframe.allowFullscreen = true;
    iframe.style.width = '100%';
    iframe.style.height = '100%';
    iframe.style.border = 'none';

    videoContainer.innerHTML = '';
    videoContainer.appendChild(iframe);
}

// Smooth scroll for pagination
document.addEventListener('DOMContentLoaded', function() {
    const paginationLinks = document.querySelectorAll('.pagination a');
    paginationLinks.forEach(link => {
        link.addEventListener('click', function(e) {
            setTimeout(() => {
                window.scrollTo({
                    top: 0,
                    behavior: 'smooth'
                });
            }, 100);
        });
    });
});
</script>
@endpush
