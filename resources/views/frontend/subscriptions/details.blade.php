@extends('frontend.master')

@section('content')
<!-- Subscription Details Hero Section -->
<div class="subscription-details-hero">
    <div class="hero-background"></div>
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-10">
                <div class="hero-content">
                    <div class="breadcrumb-nav">
                        <a href="{{ route('subscriptions.plans') }}" class="breadcrumb-link">
                            <i class="fas fa-arrow-left"></i> Back to Plans
                        </a>
                    </div>
                    <div class="plan-hero-card">
                        <div class="plan-hero-header">
                            <div class="plan-hero-info">
                                <h1 class="plan-hero-title">{{ $plan->name }}</h1>
                                @if($plan->is_featured)
                                    <span class="hero-featured-badge">Most Popular</span>
                                @endif
                                <div class="plan-hero-pricing">
                                    <span class="hero-current-price">{{ $plan->formatted_effective_price }}</span>
                                    @if($plan->has_discount)
                                        <span class="hero-original-price">{{ $plan->formatted_price }}</span>
                                        <span class="hero-discount-badge">Save {{ $plan->discount_percentage }}%</span>
                                    @endif
                                </div>
                                <div class="plan-hero-duration">
                                    <i class="fas fa-clock"></i>
                                    {{ $plan->duration_text }} Access
                                </div>
                            </div>
                            <div class="plan-hero-action">
                                @auth('student')
                                    @if($subscriptionStatus && $subscriptionStatus['has_subscription'] && $subscriptionStatus['status'] !== 'expired')
                                        @php
                                            $currentPlan = $subscriptionStatus['subscription']->subscriptionPlan;
                                            $isCurrentPlan = $currentPlan->id === $plan->id;
                                            $isUpgrade = $plan->isUpgradeFrom($currentPlan);
                                        @endphp

                                        @if($isCurrentPlan)
                                            <button class="hero-btn current-plan" disabled>
                                                <i class="fas fa-check"></i>
                                                Current Plan
                                            </button>
                                        @elseif($isUpgrade)
                                            <a href="{{ route('subscriptions.checkout', $plan) }}" class="hero-btn upgrade-btn">
                                                <i class="fas fa-arrow-up"></i>
                                                Upgrade Now
                                            </a>
                                        @else
                                            <a href="{{ route('subscriptions.checkout', $plan) }}" class="hero-btn switch-btn">
                                                <i class="fas fa-exchange-alt"></i>
                                                Switch Plan
                                            </a>
                                        @endif
                                    @else
                                        <a href="{{ route('subscriptions.checkout', $plan) }}" class="hero-btn primary-btn">
                                            <i class="fas fa-rocket"></i>
                                            Get Started
                                        </a>
                                    @endif
                                @else
                                    <a href="{{ route('subscriptions.checkout', $plan) }}" class="hero-btn primary-btn">
                                        <i class="fas fa-rocket"></i>
                                        Get Started
                                    </a>
                                @endauth
                            </div>
                        </div>
                        @if($plan->description)
                            <p class="plan-hero-description">{{ $plan->description }}</p>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Plan Benefits Section -->
@if($plan->features)
<div class="plan-benefits-section">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-10">
                <div class="benefits-card">
                    <h2 class="benefits-title">
                        <i class="fas fa-star"></i>
                        What's Included in {{ $plan->name }}
                    </h2>
                    <div class="benefits-grid">
                        @foreach($plan->features as $feature)
                            <div class="benefit-item">
                                <div class="benefit-icon">
                                    <i class="fas fa-check-circle"></i>
                                </div>
                                <span class="benefit-text">{{ $feature }}</span>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endif

<!-- Course Statistics Section -->
<div class="course-stats-section">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-10">
                <div class="stats-card">
                    <h2 class="stats-title">
                        <i class="fas fa-chart-bar"></i>
                        Course Library Overview
                    </h2>
                    <div class="stats-grid">
                        <div class="stat-item">
                            <div class="stat-number">{{ $courseStats['total_courses'] }}</div>
                            <div class="stat-label">Total Courses</div>
                        </div>
                        <div class="stat-item">
                            <div class="stat-number">{{ $courseStats['total_lessons'] }}</div>
                            <div class="stat-label">Total Lessons</div>
                        </div>
                        <div class="stat-item">
                            <div class="stat-number">{{ $courseStats['categories'] }}</div>
                            <div class="stat-label">Categories</div>
                        </div>
                        @if($courseStats['total_duration'] > 0)
                        <div class="stat-item">
                            <div class="stat-number">
                                @if($courseStats['total_duration'] >= 60)
                                    {{ number_format($courseStats['total_duration'] / 60, 0) }}h
                                @else
                                    {{ $courseStats['total_duration'] }}m
                                @endif
                            </div>
                            <div class="stat-label">Total Duration</div>
                        </div>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Course Access List Section -->
<div class="course-access-section">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-10">
                <div class="course-access-card">
                    <div class="section-header">
                        <h2 class="section-title">
                            <i class="fas fa-book-open"></i>
                            All Courses Included
                        </h2>
                        <p class="section-description">
                            Get unlimited access to all {{ $courseStats['total_courses'] }} courses in our library with your {{ $plan->name }} subscription
                        </p>
                    </div>

                    <div class="courses-grid">
                        @foreach($courses->take(12) as $course)
                                        <a href="{{ route('course.details', ['course' => $course, 'slug' => $course->slug]) }}"
                                <div class="course-image-wrapper">
                                    <img src="{{ asset($course->image ?? \App\Constants\Constants::DEFAULT_IMAGE_PATH) }}"
                                         class="course-image"
                                         alt="{{ $course->title }}">
                                    <div class="course-overlay">
                                        <div class="course-type-badge {{ strtolower($course->type ?? 'recorded') }}-badge">
                                            @if(($course->type ?? 'recorded') === 'live')
                                                <i class="fas fa-video"></i>
                                                <span>Live</span>
                                            @else
                                                <i class="fas fa-play-circle"></i>
                                                <span>Recorded</span>
                                            @endif
                                        </div>
                                    </div>
                                </div>
                                <div class="course-content">
                                    <h4 class="course-title">{{ $course->title }}</h4>
                                    @if($course->category)
                                        <div class="course-category">{{ $course->category->name }}</div>
                                    @endif
                                    @if($course->trainers->isNotEmpty())
                                        <div class="course-instructor">
                                            <i class="fas fa-user"></i>
                                            {{ $course->trainers->first()->trainer->first_name ?? 'Instructor' }}
                                            {{ $course->trainers->first()->trainer->last_name ?? '' }}
                                        </div>
                                    @endif
                                    @if($course->reviews->isNotEmpty())
                                        <div class="course-rating">
                                            <div class="rating-stars">
                                                @php
                                                    $avgRating = $course->reviews->avg('rating');
                                                    $fullStars = floor($avgRating);
                                                    $hasHalfStar = ($avgRating - $fullStars) >= 0.5;
                                                @endphp
                                                @for($i = 1; $i <= 5; $i++)
                                                    @if($i <= $fullStars)
                                                        <i class="fas fa-star"></i>
                                                    @elseif($i == $fullStars + 1 && $hasHalfStar)
                                                        <i class="fas fa-star-half-alt"></i>
                                                    @else
                                                        <i class="far fa-star"></i>
                                                    @endif
                                                @endfor
                                            </div>
                                            <span class="rating-text">{{ number_format($avgRating, 1) }} ({{ $course->reviews->count() }})</span>
                                        </div>
                                    @endif
                                    @if($course->lessons->isNotEmpty())
                                        <div class="course-lessons">
                                            <i class="fas fa-play-circle"></i>
                                            {{ $course->lessons->count() }} lessons
                                        </div>
                                    @endif
                                </div>
                            </a>
                        @endforeach
                    </div>

                    @if($courses->count() > 12)
                        <div class="show-more-section">
                            <p class="show-more-text">
                                And {{ $courses->count() - 12 }} more courses available with your subscription!
                            </p>
                            <a href="{{ route('subscriptions.checkout', $plan) }}" class="show-more-btn">
                                <i class="fas fa-rocket"></i>
                                Start Learning Now
                            </a>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Call to Action Section -->
<div class="cta-section">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-8">
                <div class="cta-card">
                    <div class="cta-content">
                        <h2 class="cta-title">Ready to Start Learning?</h2>
                        <p class="cta-description">
                            Join thousands of students who are already advancing their careers with {{ $plan->name }}
                        </p>
                        <div class="cta-actions">
                            @auth('student')
                                @if($subscriptionStatus && $subscriptionStatus['has_subscription'] && $subscriptionStatus['status'] !== 'expired')
                                    @php
                                        $currentPlan = $subscriptionStatus['subscription']->subscriptionPlan;
                                        $isCurrentPlan = $currentPlan->id === $plan->id;
                                        $isUpgrade = $plan->isUpgradeFrom($currentPlan);
                                    @endphp

                                    @if(!$isCurrentPlan)
                                        <a href="{{ route('subscriptions.checkout', $plan) }}" class="cta-btn primary">
                                            @if($isUpgrade)
                                                <i class="fas fa-arrow-up"></i>
                                                Upgrade to {{ $plan->name }}
                                            @else
                                                <i class="fas fa-exchange-alt"></i>
                                                Switch to {{ $plan->name }}
                                            @endif
                                        </a>
                                    @endif
                                @else
                                    <a href="{{ route('subscriptions.checkout', $plan) }}" class="cta-btn primary">
                                        <i class="fas fa-rocket"></i>
                                        Get {{ $plan->name }} Now
                                    </a>
                                @endif
                            @else
                                <a href="{{ route('subscriptions.checkout', $plan) }}" class="cta-btn primary">
                                    <i class="fas fa-rocket"></i>
                                    Get {{ $plan->name }} Now
                                </a>
                            @endauth
                            <a href="{{ route('subscriptions.plans') }}" class="cta-btn secondary">
                                <i class="fas fa-list"></i>
                                Compare All Plans
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('style')
<style>
    :root {
        --primary-color: #9144ff;
        --primary-gradient: linear-gradient(135deg, #9144ff 0%, #7c3aed 100%);
        --bg-white: #ffffff;
        --bg-light: #f8fafc;
        --text-primary: #1e293b;
        --text-secondary: #64748b;
        --border-color: #e2e8f0;
        --border-light: #f1f5f9;
        --shadow-sm: 0 1px 2px 0 rgba(0, 0, 0, 0.05);
        --shadow-md: 0 4px 6px -1px rgba(0, 0, 0, 0.1), 0 2px 4px -1px rgba(0, 0, 0, 0.06);
        --shadow-lg: 0 10px 15px -3px rgba(0, 0, 0, 0.1), 0 4px 6px -2px rgba(0, 0, 0, 0.05);
        --shadow-xl: 0 20px 25px -5px rgba(0, 0, 0, 0.1), 0 10px 10px -5px rgba(0, 0, 0, 0.04);
    }

    /* Hero Section */
    .subscription-details-hero {
        background: var(--bg-light);
        padding: 2rem 0 4rem;
        position: relative;
        overflow: hidden;
    }

    .hero-background {
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        bottom: 0;
        background: linear-gradient(135deg, rgba(145, 68, 255, 0.05) 0%, rgba(124, 58, 237, 0.05) 100%);
        z-index: 1;
    }

    .hero-content {
        position: relative;
        z-index: 2;
    }

    .breadcrumb-nav {
        margin-bottom: 2rem;
    }

    .breadcrumb-link {
        color: var(--text-secondary);
        text-decoration: none;
        font-weight: 500;
        transition: all 0.3s ease;
    }

    .breadcrumb-link:hover {
        color: var(--primary-color);
        text-decoration: none;
    }

    .plan-hero-card {
        background: var(--bg-white);
        border-radius: 20px;
        padding: 3rem;
        box-shadow: var(--shadow-xl);
        border: 1px solid var(--border-light);
        backdrop-filter: blur(10px);
        background: rgba(255, 255, 255, 0.95);
    }

    .plan-hero-header {
        display: flex;
        justify-content: space-between;
        align-items: flex-start;
        margin-bottom: 1.5rem;
        gap: 2rem;
    }

    .plan-hero-title {
        font-size: 3rem;
        font-weight: 700;
        color: var(--text-primary);
        margin-bottom: 1rem;
        line-height: 1.2;
    }

    .hero-featured-badge {
        display: inline-block;
        background: var(--primary-gradient);
        color: white;
        padding: 0.5rem 1rem;
        border-radius: 50px;
        font-size: 0.875rem;
        font-weight: 600;
        margin-bottom: 1rem;
    }

    .plan-hero-pricing {
        display: flex;
        align-items: center;
        gap: 1rem;
        margin-bottom: 1rem;
    }

    .hero-current-price {
        font-size: 3rem;
        font-weight: 700;
        color: var(--primary-color);
    }

    .hero-original-price {
        font-size: 1.5rem;
        color: var(--text-secondary);
        text-decoration: line-through;
    }

    .hero-discount-badge {
        background: #10b981;
        color: white;
        padding: 0.25rem 0.75rem;
        border-radius: 50px;
        font-size: 0.875rem;
        font-weight: 600;
    }

    .plan-hero-duration {
        color: var(--text-secondary);
        font-size: 1.125rem;
        font-weight: 500;
    }

    .plan-hero-duration i {
        margin-right: 0.5rem;
        color: var(--primary-color);
    }

    .hero-btn {
        display: inline-flex;
        align-items: center;
        gap: 0.5rem;
        padding: 1rem 2rem;
        border-radius: 12px;
        font-weight: 600;
        font-size: 1.125rem;
        text-decoration: none;
        transition: all 0.3s ease;
        border: none;
        cursor: pointer;
        white-space: nowrap;
    }

    .hero-btn.primary-btn {
        background: var(--primary-gradient);
        color: white;
        box-shadow: 0 4px 15px rgba(145, 68, 255, 0.3);
    }

    .hero-btn.primary-btn:hover {
        transform: translateY(-2px);
        box-shadow: 0 8px 25px rgba(145, 68, 255, 0.4);
        color: white;
        text-decoration: none;
    }

    .hero-btn.upgrade-btn {
        background: #10b981;
        color: white;
        box-shadow: 0 4px 15px rgba(16, 185, 129, 0.3);
    }

    .hero-btn.upgrade-btn:hover {
        transform: translateY(-2px);
        box-shadow: 0 8px 25px rgba(16, 185, 129, 0.4);
        color: white;
        text-decoration: none;
    }

    .hero-btn.switch-btn {
        background: #f59e0b;
        color: white;
        box-shadow: 0 4px 15px rgba(245, 158, 11, 0.3);
    }

    .hero-btn.switch-btn:hover {
        transform: translateY(-2px);
        box-shadow: 0 8px 25px rgba(245, 158, 11, 0.4);
        color: white;
        text-decoration: none;
    }

    .hero-btn.current-plan {
        background: var(--bg-light);
        color: var(--text-secondary);
        cursor: not-allowed;
        border: 2px solid var(--border-color);
    }

    .plan-hero-description {
        font-size: 1.25rem;
        color: var(--text-secondary);
        line-height: 1.6;
        margin: 0;
    }

    /* Benefits Section */
    .plan-benefits-section {
        padding: 4rem 0;
        background: var(--bg-white);
    }

    .benefits-card {
        background: var(--bg-white);
        border-radius: 20px;
        padding: 3rem;
        box-shadow: var(--shadow-lg);
        border: 1px solid var(--border-light);
    }

    .benefits-title {
        font-size: 2.5rem;
        font-weight: 700;
        color: var(--text-primary);
        margin-bottom: 2rem;
        text-align: center;
    }

    .benefits-title i {
        color: var(--primary-color);
        margin-right: 1rem;
    }

    .benefits-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
        gap: 1.5rem;
    }

    .benefit-item {
        display: flex;
        align-items: center;
        gap: 1rem;
        padding: 1rem;
        background: rgba(145, 68, 255, 0.05);
        border-radius: 12px;
        border: 1px solid rgba(145, 68, 255, 0.1);
        transition: all 0.3s ease;
    }

    .benefit-item:hover {
        transform: translateY(-2px);
        box-shadow: var(--shadow-md);
        background: rgba(145, 68, 255, 0.08);
    }

    .benefit-icon {
        color: var(--primary-color);
        font-size: 1.5rem;
        flex-shrink: 0;
    }

    .benefit-text {
        font-size: 1.125rem;
        font-weight: 500;
        color: var(--text-primary);
    }

    /* Course Statistics Section */
    .course-stats-section {
        padding: 4rem 0;
        background: var(--bg-light);
    }

    .stats-card {
        background: var(--bg-white);
        border-radius: 20px;
        padding: 3rem;
        box-shadow: var(--shadow-lg);
        border: 1px solid var(--border-light);
    }

    .stats-title {
        font-size: 2.5rem;
        font-weight: 700;
        color: var(--text-primary);
        margin-bottom: 2rem;
        text-align: center;
    }

    .stats-title i {
        color: var(--primary-color);
        margin-right: 1rem;
    }

    .stats-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
        gap: 2rem;
    }

    .stat-item {
        text-align: center;
        padding: 2rem;
        background: rgba(145, 68, 255, 0.05);
        border-radius: 16px;
        border: 1px solid rgba(145, 68, 255, 0.1);
        transition: all 0.3s ease;
    }

    .stat-item:hover {
        transform: translateY(-4px);
        box-shadow: var(--shadow-md);
        background: rgba(145, 68, 255, 0.08);
    }

    .stat-number {
        font-size: 3rem;
        font-weight: 700;
        color: var(--primary-color);
        margin-bottom: 0.5rem;
        line-height: 1;
    }

    .stat-label {
        font-size: 1.125rem;
        font-weight: 500;
        color: var(--text-secondary);
    }

    /* Course Access Section */
    .course-access-section {
        padding: 4rem 0;
        background: var(--bg-white);
    }

    .course-access-card {
        background: var(--bg-white);
        border-radius: 20px;
        padding: 3rem;
        box-shadow: var(--shadow-lg);
        border: 1px solid var(--border-light);
    }

    .section-header {
        text-align: center;
        margin-bottom: 3rem;
    }

    .section-title {
        font-size: 2.5rem;
        font-weight: 700;
        color: var(--text-primary);
        margin-bottom: 1rem;
    }

    .section-title i {
        color: var(--primary-color);
        margin-right: 1rem;
    }

    .section-description {
        font-size: 1.25rem;
        color: var(--text-secondary);
        line-height: 1.6;
        max-width: 600px;
        margin: 0 auto;
    }

    .courses-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
        gap: 2rem;
        margin-bottom: 3rem;
    }

    .course-item {
        background: var(--bg-white);
        border-radius: 16px;
        overflow: hidden;
        box-shadow: var(--shadow-md);
        border: 1px solid var(--border-light);
        transition: all 0.3s ease;
    }

    .course-item:hover {
        transform: translateY(-4px);
        box-shadow: var(--shadow-xl);
    }

    .course-image-wrapper {
        position: relative;
        height: 200px;
        overflow: hidden;
    }

    .course-image {
        width: 100%;
        height: 100%;
        object-fit: cover;
        transition: transform 0.3s ease;
    }

    .course-item:hover .course-image {
        transform: scale(1.05);
    }

    .course-overlay {
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        bottom: 0;
        background: linear-gradient(to bottom, rgba(0,0,0,0) 0%, rgba(0,0,0,0.3) 100%);
        display: flex;
        align-items: flex-end;
        padding: 1rem;
    }

    .course-type-badge {
        display: flex;
        align-items: center;
        gap: 0.5rem;
        padding: 0.5rem 1rem;
        border-radius: 50px;
        font-size: 0.875rem;
        font-weight: 600;
        backdrop-filter: blur(10px);
    }

    .course-type-badge.live-badge {
        background: rgba(239, 68, 68, 0.9);
        color: white;
    }

    .course-type-badge.recorded-badge {
        background: rgba(16, 185, 129, 0.9);
        color: white;
    }

    .course-content {
        padding: 1.5rem;
    }

    .course-title {
        font-size: 1.25rem;
        font-weight: 600;
        color: var(--text-primary);
        margin-bottom: 0.75rem;
        line-height: 1.4;
        display: -webkit-box;
        -webkit-line-clamp: 2;
        -webkit-box-orient: vertical;
        overflow: hidden;
    }

    .course-category {
        display: inline-block;
        background: rgba(145, 68, 255, 0.1);
        color: var(--primary-color);
        padding: 0.25rem 0.75rem;
        border-radius: 50px;
        font-size: 0.875rem;
        font-weight: 500;
        margin-bottom: 0.75rem;
    }

    .course-instructor {
        color: var(--text-secondary);
        font-size: 0.875rem;
        margin-bottom: 0.5rem;
    }

    .course-instructor i {
        margin-right: 0.5rem;
        color: var(--primary-color);
    }

    .course-rating {
        display: flex;
        align-items: center;
        gap: 0.5rem;
        margin-bottom: 0.5rem;
    }

    .rating-stars {
        display: flex;
        gap: 0.125rem;
    }

    .rating-stars i {
        color: #fbbf24;
        font-size: 0.875rem;
    }

    .rating-text {
        font-size: 0.875rem;
        color: var(--text-secondary);
    }

    .course-lessons {
        color: var(--text-secondary);
        font-size: 0.875rem;
    }

    .course-lessons i {
        margin-right: 0.5rem;
        color: var(--primary-color);
    }

    .show-more-section {
        text-align: center;
        padding: 2rem;
        background: rgba(145, 68, 255, 0.05);
        border-radius: 16px;
        border: 1px solid rgba(145, 68, 255, 0.1);
    }

    .show-more-text {
        font-size: 1.125rem;
        color: var(--text-secondary);
        margin-bottom: 1.5rem;
    }

    .show-more-btn {
        display: inline-flex;
        align-items: center;
        gap: 0.5rem;
        padding: 1rem 2rem;
        background: var(--primary-gradient);
        color: white;
        border-radius: 12px;
        font-weight: 600;
        text-decoration: none;
        transition: all 0.3s ease;
        box-shadow: 0 4px 15px rgba(145, 68, 255, 0.3);
    }

    .show-more-btn:hover {
        transform: translateY(-2px);
        box-shadow: 0 8px 25px rgba(145, 68, 255, 0.4);
        color: white;
        text-decoration: none;
    }

    /* CTA Section */
    .cta-section {
        padding: 4rem 0;
        background: var(--bg-light);
    }

    .cta-card {
        background: var(--bg-white);
        border-radius: 20px;
        padding: 3rem;
        box-shadow: var(--shadow-xl);
        border: 1px solid var(--border-light);
        text-align: center;
    }

    .cta-title {
        font-size: 2.5rem;
        font-weight: 700;
        color: var(--text-primary);
        margin-bottom: 1rem;
    }

    .cta-description {
        font-size: 1.25rem;
        color: var(--text-secondary);
        line-height: 1.6;
        margin-bottom: 2rem;
        max-width: 500px;
        margin-left: auto;
        margin-right: auto;
    }

    .cta-actions {
        display: flex;
        justify-content: center;
        gap: 1rem;
        flex-wrap: wrap;
    }

    .cta-btn {
        display: inline-flex;
        align-items: center;
        gap: 0.5rem;
        padding: 1rem 2rem;
        border-radius: 12px;
        font-weight: 600;
        font-size: 1.125rem;
        text-decoration: none;
        transition: all 0.3s ease;
        border: none;
        cursor: pointer;
    }

    .cta-btn.primary {
        background: var(--primary-gradient);
        color: white;
        box-shadow: 0 4px 15px rgba(145, 68, 255, 0.3);
    }

    .cta-btn.primary:hover {
        transform: translateY(-2px);
        box-shadow: 0 8px 25px rgba(145, 68, 255, 0.4);
        color: white;
        text-decoration: none;
    }

    .cta-btn.secondary {
        background: var(--bg-white);
        color: var(--text-primary);
        border: 2px solid var(--border-color);
    }

    .cta-btn.secondary:hover {
        background: var(--bg-light);
        transform: translateY(-2px);
        color: var(--text-primary);
        text-decoration: none;
        border-color: var(--primary-color);
    }

    /* Responsive Design */
    @media (max-width: 1200px) {
        .plan-hero-title {
            font-size: 2.5rem;
        }

        .hero-current-price {
            font-size: 2.5rem;
        }

        .section-title,
        .benefits-title,
        .stats-title,
        .cta-title {
            font-size: 2rem;
        }
    }

    @media (max-width: 992px) {
        .subscription-details-hero {
            padding: 1.5rem 0 3rem;
        }

        .plan-hero-card {
            padding: 2rem;
        }

        .plan-hero-header {
            flex-direction: column;
            gap: 1.5rem;
        }

        .plan-hero-action {
            align-self: stretch;
        }

        .hero-btn {
            width: 100%;
            justify-content: center;
        }

        .benefits-card,
        .stats-card,
        .course-access-card,
        .cta-card {
            padding: 2rem;
        }

        .benefits-grid {
            grid-template-columns: 1fr;
        }

        .stats-grid {
            grid-template-columns: repeat(auto-fit, minmax(150px, 1fr));
        }

        .courses-grid {
            grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
        }
    }

    @media (max-width: 768px) {
        .subscription-details-hero {
            padding: 1rem 0 2rem;
        }

        .plan-hero-card {
            padding: 1.5rem;
        }

        .plan-hero-title {
            font-size: 2rem;
        }

        .hero-current-price {
            font-size: 2rem;
        }

        .hero-original-price {
            font-size: 1.25rem;
        }

        .section-title,
        .benefits-title,
        .stats-title,
        .cta-title {
            font-size: 1.75rem;
        }

        .benefits-card,
        .stats-card,
        .course-access-card,
        .cta-card {
            padding: 1.5rem;
        }

        .stat-number {
            font-size: 2.5rem;
        }

        .courses-grid {
            grid-template-columns: 1fr;
        }

        .cta-actions {
            flex-direction: column;
            align-items: center;
        }

        .cta-btn {
            width: 100%;
            max-width: 300px;
        }
    }

    @media (max-width: 576px) {
        .plan-hero-title {
            font-size: 1.75rem;
        }

        .hero-current-price {
            font-size: 1.75rem;
        }

        .section-title,
        .benefits-title,
        .stats-title,
        .cta-title {
            font-size: 1.5rem;
        }

        .plan-hero-card,
        .benefits-card,
        .stats-card,
        .course-access-card,
        .cta-card {
            padding: 1.25rem;
        }

        .stat-number {
            font-size: 2rem;
        }

        .course-image-wrapper {
            height: 160px;
        }

        .course-content {
            padding: 1.25rem;
        }
    }

    /* Animation */
    @keyframes fadeInUp {
        from {
            opacity: 0;
            transform: translateY(30px);
        }
        to {
            opacity: 1;
            transform: translateY(0);
        }
    }

    .plan-hero-card,
    .benefits-card,
    .stats-card,
    .course-access-card,
    .cta-card,
    .course-item {
        animation: fadeInUp 0.6s ease-out;
    }

    .course-item:nth-child(1) { animation-delay: 0.1s; }
    .course-item:nth-child(2) { animation-delay: 0.2s; }
    .course-item:nth-child(3) { animation-delay: 0.3s; }
    .course-item:nth-child(4) { animation-delay: 0.4s; }
    .course-item:nth-child(5) { animation-delay: 0.5s; }
    .course-item:nth-child(6) { animation-delay: 0.6s; }
    .course-item:nth-child(7) { animation-delay: 0.7s; }
    .course-item:nth-child(8) { animation-delay: 0.8s; }
    .course-item:nth-child(9) { animation-delay: 0.9s; }
    .course-item:nth-child(10) { animation-delay: 1.0s; }
    .course-item:nth-child(11) { animation-delay: 1.1s; }
    .course-item:nth-child(12) { animation-delay: 1.2s; }

    /* Focus states for accessibility */
    .hero-btn:focus,
    .show-more-btn:focus,
    .cta-btn:focus {
        outline: 2px solid var(--primary-color);
        outline-offset: 2px;
    }

    /* Smooth scrolling */
    html {
        scroll-behavior: smooth;
    }

    .course-item {
        display: block;
        text-decoration: none;
        color: inherit;
    }
</style>
@endpush
