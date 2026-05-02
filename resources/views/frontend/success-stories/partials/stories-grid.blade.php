<div class="stories-grid">
    @forelse($successStories as $story)
        <div class="story-card">
            @if($story->is_featured)
                <div class="featured-badge">
                    <i class="fas fa-star"></i>
                    Featured
                </div>
            @endif
            
            @if($story->content_type === 'video' || $story->content_type === 'mixed')
                <div class="video-indicator">
                    <i class="fas fa-play"></i>
                    Video
                </div>
            @endif
            
            <div class="story-header">
                @if($story->profile_photo)
                    <img src="{{ $story->profile_photo }}" alt="{{ $story->student_name }}" class="story-avatar">
                @else
                    <div class="story-avatar" style="background: var(--primary-light); display: flex; align-items: center; justify-content: center; color: var(--primary-color); font-weight: 600; font-size: 1.25rem;">
                        {{ substr($story->student_name, 0, 1) }}
                    </div>
                @endif
                
                <div class="story-info">
                    <h3>{{ $story->student_name }}</h3>
                    @if($story->designation)
                        <div class="story-role">{{ $story->designation }}</div>
                    @endif
                    @if($story->company)
                        <div class="story-company">{{ $story->company }}</div>
                    @endif
                </div>
            </div>
            
            <div class="story-content">
                <p class="story-excerpt">{{ $story->excerpt }}</p>
                
                <div class="story-tags">
                    <span class="story-tag">{{ $story->formatted_category }}</span>
                    @if($story->course)
                        <span class="story-tag">{{ $story->course->title }}</span>
                    @elseif($story->program_completed)
                        <span class="story-tag">{{ $story->program_completed }}</span>
                    @endif
                    @if($story->content_type === 'video')
                        <span class="story-tag">Video Story</span>
                    @endif
                </div>
            </div>
            
            <div class="story-footer">
                <div class="story-meta">
                    @if($story->completion_date)
                        <span>
                            <i class="fas fa-calendar"></i>
                            {{ $story->completion_date->format('M Y') }}
                        </span>
                    @endif
                    @if($story->career_change_months)
                        <span>
                            <i class="fas fa-clock"></i>
                            {{ $story->career_change_months }} months
                        </span>
                    @endif
                    @if($story->salary_increase_percentage)
                        <span>
                            <i class="fas fa-arrow-up"></i>
                            +{{ $story->salary_increase_percentage }}% salary
                        </span>
                    @endif
                </div>
                
                <a href="{{ route('success-stories.show', $story->slug) }}" class="read-more-btn">
                    Read Story
                    <i class="fas fa-arrow-right"></i>
                </a>
            </div>
        </div>
    @empty
        <div class="empty-state" style="grid-column: 1 / -1;">
            <i class="fas fa-search"></i>
            <h3>No Success Stories Found</h3>
            <p>Try adjusting your filters or search terms to find more stories.</p>
        </div>
    @endforelse
</div>
