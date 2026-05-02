@props([
    'course',
    'showEnrollment' => true,
    'cardClass' => '',
    'linkClass' => ''
])

<div class="col-xl-3 col-md-6 col-sm-12 mb-4 course-card {{ $cardClass }}" 
     data-category="{{ $course->category?->slug ?? 'uncategorized' }}">
    <div class="premium-course-card">
        <a href="{{ route('course.details', ['course' => $course->id, 'slug' => $course->slug]) }}" 
           class="course-card-link {{ $linkClass }}">
            
            <!-- Course Image Section -->
            <div class="course-image-wrapper">
                <img src="{{ asset($course->image ?? \App\Constants\Constants::DEFAULT_IMAGE_PATH) }}" 
                     class="course-image" 
                     alt="{{ $course->title ?? 'Course Image' }}">
                
                <!-- Glass Overlay -->
                <div class="image-overlay"></div>
                

                
                <!-- Category Badge -->
                @if($course->category)
                    <div class="course-category-tag">
                        @if($course->category->icon)
                            <i class="{{ $course->category->icon }}"></i>
                        @endif
                        {{ $course->category->name }}
                    </div>
                @endif
            </div>
            
            <!-- Course Content Section -->
            <div class="course-content">
                <!-- Course Title -->
                <h3 class="course-title">{{ $course->title ?? 'Course Title' }}</h3>
                
                <!-- Instructor Info -->
                <div class="instructor-info">
                    <i class="fas fa-user-tie"></i>
                    <span>{{ $course->trainers->first()?->trainer?->first_name ?? 'Expert' }} {{ $course->trainers->first()?->trainer?->last_name ?? 'Instructor' }}</span>
                </div>
                
                <!-- Course Type Badge Text -->
                <div class="course-type-info">
                    @if(($course->type ?? 'recorded') === 'live')
                        <div class="course-badge live-recorded-badge">
                            <i class="fas fa-video"></i>
                            <span>Live + Recorded Included</span>
                        </div>
                    @else
                        <div class="course-badge recorded-badge">
                            <i class="fas fa-play-circle"></i>
                            <span>Recorded</span>
                        </div>
                    @endif
                </div>
                
                <!-- Course Meta Info -->
                <div class="course-meta">
                    <div class="meta-item">
                        <i class="fas fa-clock"></i>
                        <span>{{ $course->total_class ?? 8.5 }}h</span>
                    </div>
                    <div class="meta-item">
                        <i class="fas fa-play"></i>
                        <span>{{ $course->lessons->count() ?: 102 }} lectures</span>
                    </div>
                    <div class="meta-item">
                        <i class="fas fa-signal"></i>
                        <span>{{ $course->level ?? 'Beginner' }}</span>
                    </div>
                    <div class="meta-item">
                        <i class="fas fa-layer-group"></i>
                        <span>Batch {{ $course->activeBatch?->batch_number ?? ($course->batch_no ?? 1) }}</span>
                    </div>
                    <!-- Reviews beside batch -->
                    <div class="meta-item reviews-meta">
                        @php
                            $rating = $course->reviews->avg('rating') ?? 4.3;
                            $reviewCount = count($course->reviews) ?: 39;
                        @endphp
                        <div class="rating-stars-small">
                            @for($i = 1; $i <= 5; $i++)
                                @if($i <= floor($rating))
                                    <i class="fas fa-star"></i>
                                @elseif($i - 0.5 <= $rating)
                                    <i class="fas fa-star-half-alt"></i>
                                @else
                                    <i class="far fa-star"></i>
                                @endif
                            @endfor
                        </div>
                        <span class="rating-text">{{ number_format($rating, 1) }} ({{ $reviewCount }})</span>
                    </div>
                </div>
                
                <!-- Students Enrolled (if enabled) -->
                @if($showEnrollment && isset($course->total_enrolled_students))
                    <div class="enrollment-info">
                        <i class="fas fa-users"></i>
                        <span>{{ $course->total_enrolled_students }} students enrolled</span>
                    </div>
                @endif
                
                <!-- Price Section -->
                <div class="course-price">
                    <div class="price-wrapper">
                        @php
                            $discountedPrice = $course->price - ($course->price * ($course->discount_price ?? 0) / 100);
                        @endphp
                        <span class="current-price">৳{{ number_format($discountedPrice, 0) }}</span>
                        @if(($course->discount_price ?? 0) > 0)
                            <span class="original-price">৳{{ number_format($course->price, 0) }}</span>
                            <span class="discount-badge">{{ $course->discount_price }}% OFF</span>
                        @endif
                    </div>
                </div>
            </div>
        </a>
    </div>
</div>
