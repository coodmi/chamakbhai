@extends('frontend.master')

@section('title', $bundle->name . ' - Course Bundle')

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
        --bg-white: #ffffff;
        --bg-light: #f8fafc;
        --border-light: #e5e7eb;
        --border-color: #d1d5db;
        --shadow-sm: 0 1px 2px 0 rgba(0, 0, 0, 0.05);
        --shadow-md: 0 4px 6px -1px rgba(0, 0, 0, 0.1), 0 2px 4px -1px rgba(0, 0, 0, 0.06);
        --shadow-lg: 0 10px 15px -3px rgba(0, 0, 0, 0.1), 0 4px 6px -2px rgba(0, 0, 0, 0.05);
    }

    .bundle-details {
        background: var(--bg-light);
        min-height: 100vh;
        padding: 40px 0;
    }

    .bundle-hero {
        background: var(--bg-white);
        border: 1px solid var(--border-light);
        border-radius: 16px;
        padding: 48px;
        margin-bottom: 40px;
        color: var(--text-primary);
        position: relative;
        overflow: hidden;
        box-shadow: var(--shadow-md);
    }

    .bundle-hero::before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        height: 4px;
        background: linear-gradient(90deg, var(--primary-color), var(--primary-dark));
    }

    .bundle-badge {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        background: var(--glass-bg);
        backdrop-filter: blur(10px);
        border: 1px solid var(--glass-border);
        padding: 10px 20px;
        border-radius: 50px;
        font-size: 0.875rem;
        font-weight: 600;
        margin-bottom: 24px;
        color: var(--primary-color);
        box-shadow: var(--shadow-sm);
    }

    .bundle-title {
        font-size: 3rem;
        font-weight: 800;
        color: var(--text-primary);
        margin-bottom: 16px;
        line-height: 1.2;
    }

    .bundle-description {
        font-size: 1.25rem;
        color: var(--text-secondary);
        line-height: 1.6;
        margin-bottom: 32px;
    }

    .bundle-meta {
        display: flex;
        align-items: center;
        gap: 24px;
        flex-wrap: wrap;
    }

    .meta-item {
        display: flex;
        align-items: center;
        gap: 12px;
        color: var(--text-secondary);
        padding: 16px 20px;
        background: var(--bg-light);
        border-radius: 12px;
        border: 1px solid var(--border-light);
        box-shadow: var(--shadow-sm);
    }

    .meta-item i { 
        font-size: 1.2rem;
    }

    .meta-icon {
        width: 40px;
        height: 40px;
        background: var(--primary-light);
        border-radius: 10px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 1.125rem;
        color: var(--primary-color);
        flex-shrink: 0;
    }

    .content-section {
        background: var(--bg-white);
        border: 1px solid var(--border-light);
        border-radius: 16px;
        padding: 32px;
        margin-bottom: 32px;
        color: var(--text-primary);
        box-shadow: var(--shadow-md);
    }

    .section-title {
        display: flex;
        align-items: center;
        gap: 16px;
        margin-bottom: 32px;
        padding-bottom: 20px;
        border-bottom: 2px solid var(--bg-light);
    }

    .section-icon {
        width: 48px;
        height: 48px;
        background: var(--primary-light);
        border-radius: 12px;
        display: flex;
        align-items: center;
        justify-content: center;
        color: var(--primary-color);
        font-size: 1.25rem;
        flex-shrink: 0;
    }

    .section-title h2 {
        margin: 0 0 4px 0;
        font-size: 1.5rem;
        font-weight: 700;
        color: var(--text-primary);
    }

    .section-title p {
        margin: 0;
        color: var(--text-secondary);
        font-size: 0.9rem;
    }

    /* Fixed Course Cards - Compact and Professional */
    .course-list {
        display: flex;
        flex-direction: column;
        gap: 16px;
    }

    .course-card-link {
        text-decoration: none;
        color: inherit;
        display: block;
        transition: all 0.3s ease;
    }

    .course-card-link:hover {
        text-decoration: none;
        color: inherit;
    }

    .course-card {
        background: var(--bg-white);
        border: 1px solid var(--border-light);
        border-radius: 12px;
        overflow: hidden;
        transition: all 0.3s ease;
        box-shadow: var(--shadow-sm);
        display: flex;
        align-items: stretch;
        min-height: 140px;
        position: relative;
    }

    .course-card:hover,
    .course-card-link:hover .course-card {
        transform: translateY(-2px);
        box-shadow: var(--shadow-lg);
        border-color: var(--primary-color);
    }

    .course-image-container {
        position: relative;
        width: 200px;
        height: 140px;
        flex-shrink: 0;
        overflow: hidden;
        border-radius: 8px 0 0 8px;
    }

    .course-image {
        width: 100%;
        height: 100%;
        object-fit: cover;
        object-position: center;
        transition: transform 0.3s ease;
        display: block;
    }

    .course-card:hover .course-image,
    .course-card-link:hover .course-image {
        transform: scale(1.05);
    }

    .course-category-badge {
        position: absolute;
        top: 8px;
        left: 8px;
        background: var(--primary-color);
        color: white;
        padding: 4px 8px;
        border-radius: 6px;
        font-size: 0.7rem;
        font-weight: 600;
        z-index: 2;
    }

    .course-content {
        flex: 1;
        padding: 16px;
        display: flex;
        flex-direction: column;
        justify-content: space-between;
        min-width: 0;
    }

    .course-header {
        flex: 1;
    }

    .course-title {
        font-size: 1rem;
        font-weight: 700;
        color: var(--text-primary);
        margin: 0 0 4px 0;
        line-height: 1.3;
        display: -webkit-box;
        -webkit-line-clamp: 2;
        -webkit-box-orient: vertical;
        overflow: hidden;
    }

    .course-instructor {
        display: flex;
        align-items: center;
        gap: 6px;
        color: var(--text-secondary);
        font-size: 0.8rem;
        margin-bottom: 6px;
    }

    .course-instructor i {
        color: var(--primary-color);
        font-size: 0.8rem;
    }

    .course-rating {
        display: flex;
        align-items: center;
        gap: 6px;
        margin-bottom: 6px;
    }

    .rating-stars {
        display: flex;
        gap: 2px;
    }

    .rating-stars i {
        color: #ffc107;
        font-size: 0.8rem;
    }

    .rating-info {
        display: flex;
        align-items: center;
        gap: 4px;
        font-size: 0.8rem;
    }

    .rating-number {
        font-weight: 600;
        color: var(--text-primary);
    }

    .rating-count {
        color: var(--text-muted);
    }

    .course-footer {
        display: flex;
        justify-content: space-between;
        align-items: center;
        flex-wrap: wrap;
        gap: 8px;
        margin-top: auto;
        padding-top: 6px;
        border-top: 1px solid var(--border-light);
    }

    .course-meta {
        display: flex;
        gap: 12px;
        flex-wrap: wrap;
    }

    .course-meta .meta-item {
        display: flex;
        align-items: center;
        gap: 3px;
        color: var(--text-secondary);
        font-size: 0.75rem;
        padding: 0;
        background: none;
        border: none;
        box-shadow: none;
        border-radius: 0;
    }

    .course-meta .meta-item i {
        color: var(--primary-color);
        font-size: 0.75rem;
        width: 12px;
        text-align: center;
    }

    .course-price-section {
        display: flex;
        align-items: center;
        gap: 8px;
        flex-shrink: 0;
    }

    .course-price {
        font-size: 1rem;
        font-weight: 700;
        color: var(--primary-color);
        margin: 0;
    }

    .included-badge {
        background: rgba(16, 185, 129, 0.1);
        color: var(--success-color);
        padding: 3px 8px;
        border-radius: 12px;
        font-size: 0.7rem;
        font-weight: 600;
        display: flex;
        align-items: center;
        gap: 3px;
        white-space: nowrap;
    }

    .sidebar-card {
        background: var(--bg-white);
        border: 1px solid var(--border-light);
        border-radius: 16px;
        overflow: hidden;
        position: sticky;
        top: 100px;
        box-shadow: var(--shadow-lg);
    }

    .pricing-section {
        padding: 32px;
        color: var(--text-primary);
    }

    .price-display {
        text-align: center;
        margin-bottom: 32px;
    }

    .current-price {
        font-size: 3rem;
        font-weight: 800;
        color: var(--primary-color);
        line-height: 1;
        margin-bottom: 8px;
    }

    .original-price {
        font-size: 1.25rem;
        color: var(--text-muted);
        text-decoration: line-through;
        margin-bottom: 8px;
    }

    .discount-badge {
        background: var(--danger-color);
        color: white;
        padding: 6px 16px;
        border-radius: 20px;
        font-size: 0.875rem;
        font-weight: 600;
        margin-bottom: 16px;
    }

    .savings-info {
        background: rgba(16, 185, 129, 0.1);
        color: var(--success-color);
        padding: 16px;
        border-radius: 12px;
        text-align: center;
        font-weight: 600;
        margin-bottom: 24px;
    }

    .purchase-buttons {
        display: flex;
        flex-direction: column;
        gap: 12px;
    }

    .btn-primary-custom {
        background: var(--primary-color);
        border: none;
        color: white;
        padding: 16px 28px;
        border-radius: 12px;
        font-weight: 600;
        font-size: 1.125rem;
        transition: all 0.3s ease;
        text-decoration: none;
        text-align: center;
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 10px;
        box-shadow: var(--shadow-md);
    }

    .btn-primary-custom:hover {
        background: var(--primary-dark);
        transform: translateY(-2px);
        box-shadow: var(--shadow-lg);
        color: white;
        text-decoration: none;
    }

    .btn-secondary-custom {
        background: var(--bg-white);
        border: 2px solid var(--primary-color);
        color: var(--primary-color);
        padding: 14px 24px;
        border-radius: 12px;
        font-weight: 500;
        font-size: 1rem;
        transition: all 0.3s ease;
        text-decoration: none;
        text-align: center;
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 8px;
    }

    .btn-secondary-custom:hover {
        background: var(--primary-light);
        border-color: var(--primary-color);
        color: var(--primary-color);
        text-decoration: none;
        transform: translateY(-1px);
    }

    /* Responsive Design */
    @media (max-width: 768px) {
        .bundle-title {
            font-size: 2rem;
        }
        
        .bundle-hero {
            padding: 32px 24px;
        }
        
        .content-section {
            padding: 24px;
        }
        
        .current-price {
            font-size: 2.5rem;
        }
        
        .bundle-meta {
            flex-direction: column;
            align-items: stretch;
        }

        .course-card {
            flex-direction: column;
            height: auto;
        }

        .course-image-container {
            width: 100%;
            height: 180px;
            border-radius: 8px 8px 0 0;
        }

        .course-content {
            padding: 16px;
        }

        .course-footer {
            flex-direction: column;
            align-items: stretch;
            gap: 12px;
        }

        .course-meta {
            justify-content: space-between;
        }

        .course-price-section {
            justify-content: space-between;
        }

        .section-title {
            flex-direction: column;
            align-items: flex-start;
            text-align: left;
            gap: 12px;
        }
    }

    @media (max-width: 480px) {
        .course-meta {
            gap: 12px;
            flex-wrap: wrap;
        }

        .course-meta .meta-item {
            font-size: 0.75rem;
        }
    }

    /* FAQ Styles */
    .faq-accordion {
        margin-top: 24px;
    }

    .faq-item {
        background: var(--bg-white);
        border: 1px solid var(--border-light);
        border-radius: 12px;
        margin-bottom: 16px;
        overflow: hidden;
        box-shadow: var(--shadow-sm);
        transition: all 0.3s ease;
    }

    .faq-item:hover {
        box-shadow: var(--shadow-md);
        border-color: var(--primary-color);
    }

    .faq-question {
        padding: 24px;
        cursor: pointer;
        display: flex;
        justify-content: space-between;
        align-items: center;
        background: var(--bg-white);
        transition: all 0.3s ease;
        user-select: none;
    }

    .faq-question:hover {
        background: var(--primary-light);
    }

    .faq-question h5 {
        margin: 0;
        font-size: 1.1rem;
        font-weight: 600;
        color: var(--text-primary);
        flex: 1;
        padding-right: 16px;
    }

    .faq-question i {
        color: var(--primary-color);
        transition: transform 0.3s ease;
        font-size: 1rem;
    }

    .faq-question[aria-expanded="true"] i {
        transform: rotate(180deg);
    }

    .faq-answer {
        border-top: 1px solid var(--border-light);
    }

    .faq-answer-content {
        padding: 24px;
        color: var(--text-secondary);
        line-height: 1.6;
        font-size: 0.95rem;
    }

    @media (max-width: 768px) {
        .faq-question {
            padding: 16px;
        }

        .faq-question h5 {
            font-size: 1rem;
        }

        .faq-answer-content {
            padding: 16px;
        }
    }

    /* Feature Points Styles */
    .feature-points-section {
        padding: 24px 32px 32px 32px;
        border-top: 1px solid var(--border-light);
        margin-top: 24px;
    }

    .feature-points-title {
        font-size: 1.25rem;
        font-weight: 700;
        color: var(--text-primary);
        margin-bottom: 20px;
        display: flex;
        align-items: center;
        gap: 8px;
    }

    .feature-points-title i {
        color: var(--primary-color);
        font-size: 1.1rem;
    }

    .feature-points-list {
        display: flex;
        flex-direction: column;
        gap: 16px;
    }

    .feature-point-item {
        display: flex;
        align-items: flex-start;
        gap: 12px;
        padding: 16px;
        background: var(--primary-light);
        border-radius: 8px;
        border: 1px solid rgba(145, 68, 255, 0.2);
        transition: all 0.3s ease;
    }

    .feature-point-item:hover {
        background: rgba(145, 68, 255, 0.15);
        border-color: var(--primary-color);
        transform: translateY(-1px);
    }

    .feature-point-icon {
        flex-shrink: 0;
        width: 24px;
        height: 24px;
        display: flex;
        align-items: center;
        justify-content: center;
        background: var(--primary-color);
        color: white;
        border-radius: 50%;
        font-size: 0.75rem;
    }

    .feature-point-content {
        flex: 1;
    }

    .feature-point-title {
        font-size: 0.95rem;
        font-weight: 600;
        color: var(--text-primary);
        margin: 0 0 4px 0;
        line-height: 1.3;
    }

    .feature-point-description {
        font-size: 0.85rem;
        color: var(--text-secondary);
        margin: 0;
        line-height: 1.4;
    }

    @media (max-width: 768px) {
        .feature-points-section {
            padding: 16px 20px 20px 20px;
            margin-top: 16px;
        }

        .feature-point-item {
            padding: 12px;
        }

        .feature-point-title {
            font-size: 0.9rem;
        }

        .feature-point-description {
            font-size: 0.8rem;
        }
    }
</style>
@endpush

@section('content')
<div class="bundle-details">
    <div class="container">
        <div class="row">
            <div class="col-lg-8">
                <!-- Bundle Hero -->
                <div class="bundle-hero">
                    <div class="bundle-badge">
                        <i class="fas fa-layer-group"></i>
                        Course Bundle
                        @if($bundle->is_featured)
                            <span class="badge badge-warning ml-2">Featured</span>
                        @endif
                    </div>
                    
                    <h1 class="bundle-title">{{ $bundle->name }}</h1>
                    
                    @if($bundle->description)
                        <p class="bundle-description">{{ strip_tags($bundle->description) }}</p>
                    @endif
                    
                    <div class="bundle-meta">
                        <div class="meta-item">
                            <div class="meta-icon">
                                <i class="fas fa-play-circle"></i>
                            </div>
                            <div>
                                <div class="meta-label">Courses Included</div>
                                <div class="meta-value">{{ $bundle->courses->count() }} Courses</div>
                            </div>
                        </div>
                        
                        <div class="meta-item">
                            <div class="meta-icon">
                                <i class="fas fa-tag"></i>
                            </div>
                            <div>
                                <div class="meta-label">You Save</div>
                                <div class="meta-value">৳{{ number_format($bundle->savings_amount, 0) }} ({{ $bundle->savings_percentage }}%)</div>
                            </div>
                        </div>
                        
                        <div class="meta-item">
                            <div class="meta-icon">
                                <i class="fas fa-certificate"></i>
                            </div>
                            <div>
                                <div class="meta-label">Certificates</div>
                                <div class="meta-value">{{ $bundle->courses->count() }} Certificates</div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Included Courses -->
                <div class="content-section">
                    <div class="section-title">
                        <div class="section-icon">
                            <i class="fas fa-list"></i>
                        </div>
                        <div>
                            <h2>Included Courses ({{ $bundle->courses->count() }})</h2>
                            <p>All courses included in this bundle package</p>
                        </div>
                    </div>
                    
                    <div class="course-list">
                        @foreach($bundle->courses as $course)
                            <a href="{{ route('course.details', [$course, $course->slug]) }}" class="course-card-link">
                                <div class="course-card">
                                <!-- Course Image -->
                                <div class="course-image-container">
                                    <img src="{{ asset($course->image ?? \App\Constants\Constants::DEFAULT_IMAGE_PATH) }}"
                                         alt="{{ $course->title }}"
                                         class="course-image">
                                    @if($course->category)
                                        <div class="course-category-badge">
                                            {{ $course->category->name }}
                                        </div>
                                    @endif
                                </div>

                                <div class="course-content">
                                    <div class="course-header">
                                        <h3 class="course-title">{{ $course->title }}</h3>
                                        <div class="course-instructor">
                                            <i class="fas fa-user-tie"></i>
                                            <span>{{ $course->primary_instructor }}</span>
                                        </div>
                                        
                                        <div class="course-rating">
                                            <div class="rating-stars">
                                                @php
                                                    $rating = $course->reviews->avg('rating') ?? 4.3;
                                                @endphp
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
                                            <div class="rating-info">
                                                <span class="rating-number">{{ number_format($rating, 1) }}</span>
                                                <span class="rating-count">({{ count($course->reviews) ?: 39 }})</span>
                                            </div>
                                        </div>
                                    </div>
                                    
                                    <div class="course-footer">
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
                                                <span>{{ $course->course_level }}</span>
                                            </div>
                                        </div>
                                        
                                        <div class="course-price-section">
                                            <div class="course-price">৳{{ number_format($course->price, 0) }}</div>
                                            <div class="included-badge">
                                                <i class="fas fa-check-circle"></i>
                                                <span>Included</span>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            </a>
                        @endforeach
                    </div>
                </div>

                <!-- FAQ Section -->
                @if($bundle->faqs && count($bundle->faqs) > 0)
                <div class="content-section" id="faq">
                    <div class="section-title">
                        <div class="section-icon">
                            <i class="fas fa-question-circle"></i>
                        </div>
                        <div>
                            <h2>Frequently Asked Questions</h2>
                            <p>Common questions about this bundle</p>
                        </div>
                    </div>

                    <div class="faq-accordion">
                        @foreach($bundle->faqs as $faq)
                            <div class="faq-item">
                                <div class="faq-question" data-bs-toggle="collapse" data-bs-target="#faq-{{ $faq->id }}" aria-expanded="false">
                                    <h5>{{ $faq->question }}</h5>
                                    <i class="fas fa-chevron-down"></i>
                                </div>
                                <div id="faq-{{ $faq->id }}" class="collapse faq-answer">
                                    <div class="faq-answer-content">
                                        {!! $faq->answer !!}
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
                @endif
            </div>

            <div class="col-lg-4">
                <!-- Pricing Sidebar -->
                <div class="sidebar-card">
                    <div class="pricing-section">
                        <div class="price-display">
                            <div class="current-price">{{ $bundle->formatted_effective_price }}</div>
                            @if($bundle->has_discount)
                                <div class="original-price">{{ $bundle->formatted_price }}</div>
                                <div class="discount-badge">{{ $bundle->discount_percentage }}% OFF</div>
                            @endif
                        </div>

                        <div class="savings-info">
                            <i class="fas fa-piggy-bank"></i>
                            Save ৳{{ number_format($bundle->savings_amount, 0) }} vs buying individually
                        </div>

                        <div class="purchase-buttons">
                            <a href="{{ route('bundles.checkout', $bundle) }}" class="btn-primary-custom">
                                <i class="fas fa-shopping-cart"></i>
                                Purchase Bundle
                            </a>
                            <a href="{{ route('subscriptions.plans') }}" class="btn-secondary-custom">
                                <i class="fas fa-crown"></i>
                                Or Get Subscription
                            </a>
                        </div>

                        <!-- Feature Points Section -->
                        @if($bundle->featurePoints && count($bundle->featurePoints) > 0)
                        <div class="feature-points-section">
                            <h4 class="feature-points-title">
                                <i class="fas fa-star"></i>
                                What You Get
                            </h4>
                            <div class="feature-points-list">
                                @foreach($bundle->featurePoints as $featurePoint)
                                    <div class="feature-point-item">
                                        <div class="feature-point-icon">
                                            <i class="{{ $featurePoint->icon ?: 'fas fa-check' }}"></i>
                                        </div>
                                        <div class="feature-point-content">
                                            <h5 class="feature-point-title">{{ $featurePoint->title }}</h5>
                                            @if($featurePoint->description)
                                                <p class="feature-point-description">{{ $featurePoint->description }}</p>
                                            @endif
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        </div>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection