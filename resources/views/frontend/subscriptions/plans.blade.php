@extends('frontend.master')

@section('content')
<!-- Full-Width Hero Section -->
<div class="hero-section">
    <div class="hero-background"></div>
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-10 text-center">
                <div class="hero-content">
                    <h1 class="hero-title">
                        Unlock Your <span class="text-primary">Learning Potential</span>
                    </h1>
                    <p class="hero-subtitle">
                        Choose from flexible subscription plans or curated course bundles designed to accelerate your career growth
                    </p>
                    <div class="hero-stats">
                        <div class="stat-item">
                            <div class="stat-number">500+</div>
                            <div class="stat-label">Expert Courses</div>
                        </div>
                        <div class="stat-item">
                            <div class="stat-number">50K+</div>
                            <div class="stat-label">Active Students</div>
                        </div>
                        <div class="stat-item">
                            <div class="stat-number">95%</div>
                            <div class="stat-label">Success Rate</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

@if($subscriptionStatus && $subscriptionStatus['has_subscription'])
<!-- Current Subscription Status - Full Width -->
<div class="current-subscription-alert">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-10">
                <div class="subscription-status-card">
                    <div class="status-content">
                        <div class="status-icon">
                            <i class="fas fa-crown"></i>
                        </div>
                        <div class="status-info">
                            <h4>You're All Set!</h4>
                            <p>{{ $subscriptionStatus['message'] }}</p>
                            @if(isset($subscriptionStatus['subscription']))
                                <span class="current-plan-badge">{{ $subscriptionStatus['subscription']->subscriptionPlan->name }}</span>
                            @endif
                        </div>
                        <div class="status-actions">
                            <a href="{{ route('student.dashboard') }}" class="btn btn-light">
                                <i class="fas fa-tachometer-alt"></i>
                                Go to Dashboard
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endif

<!-- Subscription Plans Section - Full Width -->
<div class="subscription-plans-section" id="subscription-plans">
    <div class="container">
        <div class="section-header">
            <div class="row justify-content-center">
                <div class="col-lg-10 text-center">
                    <h2 class="section-title">
                        <i class="fas fa-crown section-icon"></i>
                        Choose Your Subscription Plan
                    </h2>
                    <p class="section-description">
                        Get unlimited access to our entire course library with flexible plans designed for every learning journey
                    </p>
                </div>
            </div>
        </div>

        <div class="plans-grid">
            <div class="row justify-content-center">
                @foreach($plans as $plan)
                    <div class="col-xl-4 col-lg-6 col-md-6 mb-4">
                        <div class="subscription-plan-card {{ $plan->is_featured ? 'featured-plan' : '' }}">
                                @if($plan->is_featured)
                                    <div class="popular-badge">
                                        <span>Most Popular</span>
                                    </div>
                                @endif

                                <div class="plan-header">
                                    <div class="plan-title">{{ $plan->name }}</div>
                                    <div class="plan-duration-badge {{ $plan->is_lifetime ? 'lifetime' : 'monthly' }}">
                                        {{ $plan->duration_text }}
                                    </div>
                                </div>

                                <div class="plan-pricing">
                                    <div class="price-display">
                                        <span class="current-price">{{ $plan->formatted_effective_price }}</span>
                                        @if($plan->has_discount)
                                            <span class="original-price">{{ $plan->formatted_price }}</span>
                                        @endif
                                    </div>
                                    @if($plan->has_discount)
                                        <div class="discount-label">
                                            Save {{ $plan->discount_percentage }}%
                                        </div>
                                    @endif
                                    @if(!$plan->is_lifetime)
                                        <div class="billing-period">per month</div>
                                    @endif
                                </div>

                                <div class="plan-content">
                                    @if($plan->description)
                                        <p class="plan-description">{{ $plan->description }}</p>
                                    @endif

                                    <!-- Course Access Information -->
                                    <div class="course-access-section">
                                        <h5 class="access-title">
                                            <i class="fas fa-graduation-cap"></i>
                                            Course Access:
                                        </h5>
                                        <div class="access-info">
                                            @if($plan->includesAllCourses())
                                                <div class="access-badge all-courses">
                                                    <i class="fas fa-infinity"></i>
                                                    All Courses (Unlimited)
                                                </div>
                                                <p class="access-description">
                                                    Access to our complete library of courses, including all future additions.
                                                </p>
                                            @else
                                                <div class="access-badge selected-courses">
                                                    <i class="fas fa-list"></i>
                                                    {{ $plan->courses->count() }} Selected Courses
                                                </div>
                                                <p class="access-description">
                                                    Access to {{ $plan->courses->count() }} carefully selected courses in this plan.
                                                </p>
                                            @endif
                                        </div>
                                    </div>

                                    @if($plan->features)
                                        <div class="features-section">
                                            <h5 class="features-title">What's included:</h5>
                                            <ul class="features-list">
                                                @foreach($plan->features as $feature)
                                                    <li class="feature-item">
                                                        <i class="fas fa-check-circle"></i>
                                                        <span>{{ $feature }}</span>
                                                    </li>
                                                @endforeach
                                            </ul>
                                        </div>
                                    @endif
                                </div>

                                <div class="plan-action">
                                    <div class="plan-buttons">
                                        @auth('student')
                                            @if($subscriptionStatus && $subscriptionStatus['has_subscription'] && $subscriptionStatus['status'] !== 'expired')
                                                @php
                                                    $currentPlan = $subscriptionStatus['subscription']->subscriptionPlan;
                                                    $isCurrentPlan = $currentPlan->id === $plan->id;
                                                    $isUpgrade = $plan->isUpgradeFrom($currentPlan);
                                                    $isDowngrade = $plan->isDowngradeFrom($currentPlan);
                                                @endphp

                                                @if($isCurrentPlan)
                                                    <button class="plan-btn current-plan" disabled>
                                                        <i class="fas fa-check"></i>
                                                        Current Plan
                                                    </button>
                                                @elseif($isUpgrade)
                                                    <a href="{{ route('subscriptions.checkout', $plan) }}" class="plan-btn upgrade-btn">
                                                        <i class="fas fa-arrow-up"></i>
                                                        Upgrade Now
                                                    </a>
                                                @elseif($isDowngrade)
                                                    <button class="plan-btn disabled-btn" disabled title="This plan has shorter duration or lower value than your current plan">
                                                        <i class="fas fa-lock"></i>
                                                        Not Available
                                                    </button>
                                                @else
                                                    <a href="{{ route('subscriptions.checkout', $plan) }}" class="plan-btn switch-btn">
                                                        <i class="fas fa-exchange-alt"></i>
                                                        Switch Plan
                                                    </a>
                                                @endif
                                            @else
                                                <a href="{{ route('subscriptions.checkout', $plan) }}" class="plan-btn primary-btn">
                                                    <i class="fas fa-rocket"></i>
                                                    Get Started
                                                </a>
                                            @endif
                                        @else
                                            <a href="{{ route('subscriptions.checkout', $plan) }}" class="plan-btn primary-btn">
                                                <i class="fas fa-rocket"></i>
                                                Get Started
                                            </a>
                                        @endauth

                                        <a href="{{ route('subscriptions.details', $plan) }}" class="plan-btn details-btn">
                                            <i class="fas fa-info-circle"></i>
                                            View Details
                                        </a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
    </div>
</div>



<!-- Benefits & Features Section - Full Width -->
<div class="benefits-section">
    <div class="container">
        <div class="section-header">
            <div class="row justify-content-center">
                <div class="col-lg-10 text-center">
                    <h2 class="section-title">
                        Why Choose Our Platform?
                    </h2>
                    <p class="section-description">
                        Join thousands of successful learners who have transformed their careers with our comprehensive learning platform
                    </p>
                </div>
            </div>
        </div>

        <div class="benefits-grid">
            <div class="row">
                <div class="col-lg-4 col-md-6 mb-4">
                    <div class="benefit-card">
                            <div class="benefit-icon">
                                <i class="fas fa-infinity"></i>
                            </div>
                            <div class="benefit-content">
                                <h4 class="benefit-title">Unlimited Access</h4>
                                <p class="benefit-description">
                                    Access to our entire course library including all future releases and updates
                                </p>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-4 col-md-6 mb-4">
                        <div class="benefit-card">
                            <div class="benefit-icon">
                                <i class="fas fa-download"></i>
                            </div>
                            <div class="benefit-content">
                                <h4 class="benefit-title">Offline Learning</h4>
                                <p class="benefit-description">
                                    Download course materials and resources for learning anywhere, anytime
                                </p>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-4 col-md-6 mb-4">
                        <div class="benefit-card">
                            <div class="benefit-icon">
                                <i class="fas fa-certificate"></i>
                            </div>
                            <div class="benefit-content">
                                <h4 class="benefit-title">Certificates</h4>
                                <p class="benefit-description">
                                    Earn industry-recognized certificates to showcase your achievements
                                </p>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-4 col-md-6 mb-4">
                        <div class="benefit-card">
                            <div class="benefit-icon">
                                <i class="fas fa-users"></i>
                            </div>
                            <div class="benefit-content">
                                <h4 class="benefit-title">Expert Instructors</h4>
                                <p class="benefit-description">
                                    Learn from industry experts and experienced professionals
                                </p>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-4 col-md-6 mb-4">
                        <div class="benefit-card">
                            <div class="benefit-icon">
                                <i class="fas fa-mobile-alt"></i>
                            </div>
                            <div class="benefit-content">
                                <h4 class="benefit-title">Mobile Learning</h4>
                                <p class="benefit-description">
                                    Learn on-the-go with our mobile-optimized platform
                                </p>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-4 col-md-6 mb-4">
                        <div class="benefit-card">
                            <div class="benefit-icon">
                                <i class="fas fa-headset"></i>
                            </div>
                            <div class="benefit-content">
                                <h4 class="benefit-title">24/7 Support</h4>
                                <p class="benefit-description">
                                    Get help whenever you need it with our dedicated support team
                                </p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Call to Action Section - Full Width -->
<div class="cta-section">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-10 text-center">
                <div class="cta-content">
                    <h3 class="cta-title">Ready to Start Your Learning Journey?</h3>
                    <p class="cta-description">
                        Join thousands of students who are already advancing their careers with our courses
                    </p>
                    <div class="cta-actions">
                        <a href="#subscription-plans" class="cta-btn primary">
                            <i class="fas fa-rocket"></i>
                            Choose Your Plan
                        </a>
                        <a href="{{ route('recorded.courses') }}" class="cta-btn secondary">
                            <i class="fas fa-eye"></i>
                            Browse Courses
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

@push('style')
<style>
    :root {
        --primary-color: #9144ff;
        --primary-light: rgba(145, 68, 255, 0.1);
        --primary-dark: #7c3aed;
        --primary-gradient: linear-gradient(135deg, #9144ff 0%, #7c3aed 100%);
        --success-color: #10b981;
        --warning-color: #f59e0b;
        --danger-color: #ef4444;
        --glass-bg: rgba(255, 255, 255, 0.95);
        --glass-border: rgba(145, 68, 255, 0.1);
        --text-primary: #1a202c;
        --text-secondary: #4a5568;
        --text-muted: #718096;
        --bg-white: #ffffff;
        --bg-light: #f7fafc;
        --bg-gradient: linear-gradient(135deg, #f7fafc 0%, #edf2f7 100%);
        --border-light: #e2e8f0;
        --border-color: #cbd5e0;
        --shadow-sm: 0 1px 3px 0 rgba(0, 0, 0, 0.1), 0 1px 2px 0 rgba(0, 0, 0, 0.06);
        --shadow-md: 0 4px 6px -1px rgba(0, 0, 0, 0.1), 0 2px 4px -1px rgba(0, 0, 0, 0.06);
        --shadow-lg: 0 10px 15px -3px rgba(0, 0, 0, 0.1), 0 4px 6px -2px rgba(0, 0, 0, 0.05);
        --shadow-xl: 0 20px 25px -5px rgba(0, 0, 0, 0.1), 0 10px 10px -5px rgba(0, 0, 0, 0.04);
        --radius-sm: 8px;
        --radius-md: 12px;
        --radius-lg: 16px;
        --radius-xl: 20px;
    }

    /* Full-Width Hero Section */
    .hero-section {
        padding: 120px 0 100px;
        background: linear-gradient(135deg, #f8fafc 0%, #e2e8f0 100%);
        position: relative;
        overflow: hidden;
        width: 100vw;
        margin-left: calc(-50vw + 50%);
    }

    .hero-background {
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        bottom: 0;
        background:
            radial-gradient(circle at 20% 80%, rgba(145, 68, 255, 0.1) 0%, transparent 50%),
            radial-gradient(circle at 80% 20%, rgba(124, 58, 237, 0.1) 0%, transparent 50%),
            linear-gradient(135deg, rgba(145, 68, 255, 0.02) 0%, rgba(124, 58, 237, 0.05) 100%);
        z-index: 1;
    }

    .hero-content {
        position: relative;
        z-index: 2;
    }

    .hero-title {
        font-size: 4rem;
        font-weight: 900;
        color: var(--text-primary);
        margin-bottom: 1.5rem;
        line-height: 1.1;
        letter-spacing: -0.02em;
        text-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
    }

    .hero-title .text-primary {
        background: var(--primary-gradient);
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
        background-clip: text;
        position: relative;
    }

    .hero-title .text-primary::after {
        content: '';
        position: absolute;
        bottom: -4px;
        left: 0;
        right: 0;
        height: 4px;
        background: var(--primary-gradient);
        border-radius: 2px;
        opacity: 0.3;
    }

    .hero-subtitle {
        font-size: 1.25rem;
        color: var(--text-secondary);
        margin-bottom: 3rem;
        line-height: 1.6;
        max-width: 600px;
        margin-left: auto;
        margin-right: auto;
    }

    .hero-stats {
        display: flex;
        justify-content: center;
        gap: 3rem;
        margin-top: 2rem;
    }

    .stat-item {
        text-align: center;
    }

    .stat-number {
        font-size: 2.5rem;
        font-weight: 800;
        color: var(--primary-color);
        line-height: 1;
        margin-bottom: 0.5rem;
    }

    .stat-label {
        font-size: 0.875rem;
        color: var(--text-muted);
        font-weight: 500;
        text-transform: uppercase;
        letter-spacing: 0.5px;
    }

    /* Current Subscription Status - Full Width */
    .current-subscription-alert {
        padding: 3rem 0;
        background: linear-gradient(135deg, rgba(16, 185, 129, 0.02) 0%, rgba(5, 150, 105, 0.05) 100%);
        width: 100vw;
        margin-left: calc(-50vw + 50%);
        border-top: 1px solid rgba(16, 185, 129, 0.1);
        border-bottom: 1px solid rgba(16, 185, 129, 0.1);
    }

    .subscription-status-card {
        background: var(--glass-bg);
        border: 1px solid var(--glass-border);
        border-radius: var(--radius-xl);
        padding: 2rem;
        backdrop-filter: blur(20px);
        position: relative;
        overflow: hidden;
        box-shadow: var(--shadow-lg);
    }

    .subscription-status-card::before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        height: 4px;
        background: var(--primary-gradient);
    }

    .status-content {
        display: flex;
        align-items: center;
        gap: 1.5rem;
    }

    .status-icon {
        width: 60px;
        height: 60px;
        background: var(--primary-gradient);
        border-radius: var(--radius-lg);
        display: flex;
        align-items: center;
        justify-content: center;
        color: white;
        font-size: 1.5rem;
        flex-shrink: 0;
        box-shadow: 0 8px 25px rgba(145, 68, 255, 0.3);
    }

    .status-info h4 {
        margin: 0 0 0.5rem 0;
        color: var(--text-primary);
        font-size: 1.5rem;
        font-weight: 700;
    }

    .status-info p {
        margin: 0 0 1rem 0;
        color: var(--text-secondary);
        font-size: 1rem;
        line-height: 1.5;
    }

    .current-plan-badge {
        background: var(--primary-gradient);
        color: white;
        padding: 0.5rem 1rem;
        border-radius: 20px;
        font-size: 0.875rem;
        font-weight: 600;
        display: inline-block;
    }

    .status-actions {
        margin-left: auto;
    }

    .status-actions .btn {
        padding: 0.75rem 1.5rem;
        border-radius: var(--radius-md);
        font-weight: 600;
        text-decoration: none;
        transition: all 0.3s ease;
    }

    .status-actions .btn-light {
        background: rgba(255, 255, 255, 0.9);
        color: var(--text-primary);
        border: 1px solid var(--border-light);
    }

    .status-actions .btn-light:hover {
        background: white;
        transform: translateY(-2px);
        box-shadow: var(--shadow-md);
    }

    /* Full-Width Sections */
    .subscription-plans-section,
    .course-bundles-section,
    .benefits-section {
        padding: 6rem 0;
        position: relative;
        width: 100vw;
        margin-left: calc(-50vw + 50%);
    }

    .subscription-plans-section {
        background: var(--bg-white);
        scroll-margin-top: 100px;
    }

    .course-bundles-section {
        background: linear-gradient(135deg, #f8fafc 0%, #edf2f7 100%);
        border-top: 1px solid var(--border-light);
        border-bottom: 1px solid var(--border-light);
    }

    .benefits-section {
        background: var(--bg-white);
    }

    .section-header {
        margin-bottom: 4rem;
    }

    .section-title {
        font-size: 2.75rem;
        font-weight: 800;
        color: var(--text-primary);
        margin-bottom: 1rem;
        line-height: 1.2;
        letter-spacing: -0.02em;
    }

    .section-icon {
        color: var(--primary-color);
        margin-right: 1rem;
        font-size: 2.5rem;
    }

    .section-description {
        font-size: 1.125rem;
        color: var(--text-secondary);
        line-height: 1.6;
        max-width: 600px;
        margin: 0 auto;
    }

    /* Subscription Plan Cards */
    .plans-grid {
        margin-top: 2rem;
    }

    .subscription-plan-card {
        background: var(--bg-white);
        border: 1px solid var(--border-light);
        border-radius: var(--radius-xl);
        box-shadow: var(--shadow-md);
        transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
        position: relative;
        overflow: hidden;
        height: 100%;
        display: flex;
        flex-direction: column;
    }

    .subscription-plan-card::before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        height: 4px;
        background: var(--primary-gradient);
        transform: scaleX(0);
        transition: transform 0.4s ease;
    }

    .subscription-plan-card:hover {
        transform: translateY(-12px);
        box-shadow: var(--shadow-xl);
        border-color: var(--primary-color);
    }

    .subscription-plan-card:hover::before {
        transform: scaleX(1);
    }

    .subscription-plan-card.featured-plan {
        border: 2px solid var(--primary-color);
        transform: scale(1.02);
        box-shadow: var(--shadow-lg);
    }

    .subscription-plan-card.featured-plan:hover {
        transform: scale(1.02) translateY(-8px);
        box-shadow: var(--shadow-xl);
    }

    .popular-badge {
        position: absolute;
        top: -10px;
        right: -10px;
        background: var(--primary-gradient);
        color: white;
        padding: 0.5rem 1.25rem;
        border-radius: 20px;
        font-size: 0.75rem;
        font-weight: 700;
        transform: rotate(12deg);
        z-index: 10;
        box-shadow: 0 4px 15px rgba(145, 68, 255, 0.4);
        text-transform: uppercase;
        letter-spacing: 0.5px;
    }

    .plan-header {
        padding: 2rem 2rem 1.5rem;
        text-align: center;
        border-bottom: 1px solid var(--border-light);
        background: linear-gradient(135deg, rgba(145, 68, 255, 0.02) 0%, rgba(124, 58, 237, 0.05) 100%);
    }

    .plan-title {
        font-size: 1.75rem;
        font-weight: 800;
        color: var(--text-primary);
        margin-bottom: 1rem;
        line-height: 1.2;
    }

    .plan-duration-badge {
        display: inline-block;
        padding: 0.5rem 1rem;
        border-radius: 20px;
        font-size: 0.75rem;
        font-weight: 600;
        text-transform: uppercase;
        letter-spacing: 0.5px;
    }

    .plan-duration-badge.lifetime {
        background: linear-gradient(135deg, #fbbf24, #f59e0b);
        color: white;
        box-shadow: 0 4px 15px rgba(251, 191, 36, 0.3);
    }

    .plan-duration-badge.monthly {
        background: var(--primary-light);
        color: var(--primary-dark);
        border: 1px solid rgba(145, 68, 255, 0.3);
    }

    .plan-pricing {
        padding: 1.5rem 2rem;
        text-align: center;
        background: var(--bg-white);
    }

    .price-display {
        margin-bottom: 1rem;
    }

    .current-price {
        font-size: 3rem;
        font-weight: 800;
        color: var(--primary-color);
        line-height: 1;
        display: block;
    }

    .original-price {
        font-size: 1.25rem;
        color: var(--text-muted);
        text-decoration: line-through;
        margin-left: 0.5rem;
        display: inline-block;
    }

    .discount-label {
        background: linear-gradient(135deg, #ef4444, #dc2626);
        color: white;
        padding: 0.25rem 0.75rem;
        border-radius: 12px;
        font-size: 0.75rem;
        font-weight: 700;
        display: inline-block;
        margin-bottom: 0.5rem;
    }

    .billing-period {
        color: var(--text-muted);
        font-size: 0.875rem;
        font-weight: 500;
    }

    .plan-content {
        padding: 2rem;
        flex-grow: 1;
    }

    .plan-description {
        color: var(--text-secondary);
        font-size: 1rem;
        line-height: 1.6;
        margin-bottom: 2rem;
        text-align: center;
    }

    .features-section {
        margin-top: 1.5rem;
    }

    .features-title {
        font-size: 1rem;
        font-weight: 700;
        color: var(--text-primary);
        margin-bottom: 1rem;
        text-align: left;
    }

    .features-list {
        list-style: none;
        padding: 0;
        margin: 0;
    }

    .feature-item {
        display: flex;
        align-items: flex-start;
        margin-bottom: 0.75rem;
        font-size: 0.9rem;
        color: var(--text-secondary);
        line-height: 1.5;
    }

    .feature-item i {
        color: var(--success-color);
        margin-right: 0.75rem;
        font-size: 1rem;
        margin-top: 0.125rem;
        flex-shrink: 0;
    }

    .plan-action {
        padding: 2rem;
        border-top: 1px solid var(--border-light);
        background: var(--bg-light);
    }

    .plan-buttons {
        display: flex;
        flex-direction: column;
        gap: 0.75rem;
    }

    .plan-btn {
        width: 100%;
        padding: 1rem 1.5rem;
        font-weight: 700;
        font-size: 1rem;
        border-radius: var(--radius-md);
        transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        text-decoration: none;
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 0.5rem;
        border: none;
        cursor: pointer;
        text-transform: uppercase;
        letter-spacing: 0.5px;
    }

    .plan-btn.primary-btn {
        background: var(--primary-gradient);
        color: white;
        box-shadow: 0 4px 15px rgba(145, 68, 255, 0.3);
    }

    .plan-btn.primary-btn:hover {
        transform: translateY(-2px);
        box-shadow: 0 8px 25px rgba(145, 68, 255, 0.4);
        color: white;
        text-decoration: none;
    }

    .plan-btn.upgrade-btn {
        background: linear-gradient(135deg, #10b981, #059669);
        color: white;
        box-shadow: 0 4px 15px rgba(16, 185, 129, 0.3);
    }

    .plan-btn.upgrade-btn:hover {
        transform: translateY(-2px);
        box-shadow: 0 8px 25px rgba(16, 185, 129, 0.4);
        color: white;
        text-decoration: none;
    }

    .plan-btn.switch-btn {
        background: var(--bg-white);
        color: var(--primary-color);
        border: 2px solid var(--primary-color);
    }

    .plan-btn.switch-btn:hover {
        background: var(--primary-light);
        transform: translateY(-2px);
        color: var(--primary-color);
        text-decoration: none;
    }

    .plan-btn.current-plan {
        background: var(--success-color);
        color: white;
        cursor: default;
    }

    .plan-btn.disabled-btn {
        background: var(--text-muted);
        color: white;
        opacity: 0.6;
        cursor: not-allowed;
    }

    .plan-btn.details-btn {
        background: var(--bg-white);
        color: var(--text-secondary);
        border: 1px solid var(--border-color);
        font-weight: 500;
    }

    .plan-btn.details-btn:hover {
        background: var(--bg-light);
        color: var(--primary-color);
        border-color: var(--primary-color);
        transform: translateY(-1px);
        text-decoration: none;
    }



    /* Benefits Section */
    .benefits-grid {
        margin-top: 2rem;
    }

    .benefit-card {
        background: var(--bg-white);
        border: 1px solid var(--border-light);
        border-radius: var(--radius-lg);
        padding: 2rem;
        text-align: center;
        transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        height: 100%;
        box-shadow: var(--shadow-sm);
    }

    .benefit-card:hover {
        transform: translateY(-4px);
        box-shadow: var(--shadow-lg);
        border-color: var(--primary-color);
    }

    .benefit-icon {
        width: 80px;
        height: 80px;
        background: var(--primary-gradient);
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        margin: 0 auto 1.5rem;
        color: white;
        font-size: 2rem;
        box-shadow: 0 8px 25px rgba(145, 68, 255, 0.3);
    }

    .benefit-title {
        font-size: 1.25rem;
        font-weight: 700;
        color: var(--text-primary);
        margin-bottom: 1rem;
        line-height: 1.3;
    }

    .benefit-description {
        color: var(--text-secondary);
        font-size: 1rem;
        line-height: 1.6;
        margin: 0;
    }

    /* Call to Action Section - Full Width */
    .cta-section {
        padding: 5rem 0;
        background: linear-gradient(135deg, rgba(145, 68, 255, 0.05) 0%, rgba(124, 58, 237, 0.08) 100%);
        width: 100vw;
        margin-left: calc(-50vw + 50%);
        border-top: 1px solid rgba(145, 68, 255, 0.1);
        position: relative;
        overflow: hidden;
    }

    .cta-section::before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        bottom: 0;
        background:
            radial-gradient(circle at 30% 70%, rgba(145, 68, 255, 0.1) 0%, transparent 50%),
            radial-gradient(circle at 70% 30%, rgba(124, 58, 237, 0.1) 0%, transparent 50%);
        z-index: 1;
    }

    .cta-content {
        background: var(--glass-bg);
        border: 1px solid var(--glass-border);
        border-radius: var(--radius-xl);
        padding: 4rem;
        box-shadow: var(--shadow-xl);
        text-align: center;
        backdrop-filter: blur(20px);
        position: relative;
        z-index: 2;
    }

    .cta-title {
        font-size: 2.25rem;
        font-weight: 800;
        color: var(--text-primary);
        margin-bottom: 1rem;
        line-height: 1.2;
    }

    .cta-description {
        font-size: 1.125rem;
        color: var(--text-secondary);
        margin-bottom: 2.5rem;
        line-height: 1.6;
    }

    .cta-actions {
        display: flex;
        justify-content: center;
        gap: 1rem;
        flex-wrap: wrap;
    }

    .cta-btn {
        padding: 1rem 2rem;
        font-weight: 700;
        font-size: 1rem;
        border-radius: var(--radius-md);
        transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        text-decoration: none;
        display: inline-flex;
        align-items: center;
        gap: 0.5rem;
        border: none;
        cursor: pointer;
        min-width: 180px;
        justify-content: center;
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
        .hero-title {
            font-size: 3rem;
        }

        .section-title {
            font-size: 2.5rem;
        }

        .hero-stats {
            gap: 2rem;
        }

        .stat-number {
            font-size: 2rem;
        }
    }

    @media (max-width: 992px) {
        .hero-section {
            padding: 80px 0 60px;
        }

        .subscription-plans-section,
        .course-bundles-section,
        .benefits-section {
            padding: 4rem 0;
        }

        .hero-stats {
            flex-direction: column;
            gap: 1.5rem;
        }

        .status-content {
            flex-direction: column;
            text-align: center;
            gap: 1rem;
        }

        .status-actions {
            margin-left: 0;
            margin-top: 1rem;
        }
    }

    @media (max-width: 768px) {
        .hero-section {
            padding: 60px 0 40px;
        }

        .hero-title {
            font-size: 2.5rem;
        }

        .hero-subtitle {
            font-size: 1.125rem;
            margin-bottom: 2rem;
        }

        .section-title {
            font-size: 2rem;
        }

        .section-header {
            margin-bottom: 3rem;
        }

        .subscription-plan-card.featured-plan,
        .course-bundle-card.featured-bundle {
            transform: none;
        }

        .subscription-plan-card.featured-plan:hover,
        .course-bundle-card.featured-bundle:hover {
            transform: translateY(-8px);
        }

        .plan-header,
        .bundle-header {
            padding: 1.5rem;
        }

        .plan-content,
        .bundle-content {
            padding: 1.5rem;
        }

        .plan-action,
        .bundle-actions {
            padding: 1.5rem;
        }

        .current-price,
        .bundle-price {
            font-size: 2.5rem;
        }

        .cta-content {
            padding: 2rem;
        }

        .cta-title {
            font-size: 1.875rem;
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
        .hero-section {
            padding: 40px 0 30px;
        }

        .hero-title {
            font-size: 2rem;
        }

        .section-title {
            font-size: 1.75rem;
        }

        .current-price,
        .bundle-price {
            font-size: 2rem;
        }

        .plan-title,
        .bundle-title {
            font-size: 1.5rem;
        }

        .plan-header,
        .bundle-header,
        .plan-content,
        .bundle-content,
        .plan-action,
        .bundle-actions {
            padding: 1.25rem;
        }

        .cta-content {
            padding: 1.5rem;
        }

        .cta-title {
            font-size: 1.5rem;
        }

        .benefit-card {
            padding: 1.5rem;
        }

        .benefit-icon {
            width: 60px;
            height: 60px;
            font-size: 1.5rem;
        }

        .subscription-status-card {
            padding: 1.5rem;
        }
    }

    /* Smooth scrolling for anchor links */
    html {
        scroll-behavior: smooth;
    }

    /* Focus states for accessibility */
    .plan-btn:focus,
    .bundle-btn:focus,
    .cta-btn:focus {
        outline: 2px solid var(--primary-color);
        outline-offset: 2px;
    }

    /* Loading animation for cards */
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

    .subscription-plan-card,
    .course-bundle-card,
    .benefit-card {
        animation: fadeInUp 0.6s ease-out;
    }

    /* Stagger animation for multiple cards */
    .subscription-plan-card:nth-child(1) { animation-delay: 0.1s; }
    .subscription-plan-card:nth-child(2) { animation-delay: 0.2s; }
    .subscription-plan-card:nth-child(3) { animation-delay: 0.3s; }
    .subscription-plan-card:nth-child(4) { animation-delay: 0.4s; }

    .course-bundle-card:nth-child(1) { animation-delay: 0.1s; }
    .course-bundle-card:nth-child(2) { animation-delay: 0.2s; }
    .course-bundle-card:nth-child(3) { animation-delay: 0.3s; }

    .benefit-card:nth-child(1) { animation-delay: 0.1s; }
    .benefit-card:nth-child(2) { animation-delay: 0.2s; }
    .benefit-card:nth-child(3) { animation-delay: 0.3s; }
    .benefit-card:nth-child(4) { animation-delay: 0.4s; }
    .benefit-card:nth-child(5) { animation-delay: 0.5s; }
    .benefit-card:nth-child(6) { animation-delay: 0.6s; }

    /* Course Access Section Styles */
    .course-access-section {
        background: rgba(var(--primary-color-rgb), 0.05);
        border-radius: 12px;
        padding: 1.5rem;
        margin-bottom: 1.5rem;
        border: 1px solid rgba(var(--primary-color-rgb), 0.1);
    }

    .access-title {
        color: var(--primary-color);
        font-size: 1rem;
        font-weight: 600;
        margin-bottom: 1rem;
        display: flex;
        align-items: center;
        gap: 0.5rem;
    }

    .access-badge {
        display: inline-flex;
        align-items: center;
        gap: 0.5rem;
        padding: 0.5rem 1rem;
        border-radius: 20px;
        font-weight: 600;
        font-size: 0.875rem;
        margin-bottom: 0.75rem;
    }

    .access-badge.all-courses {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        color: white;
    }

    .access-badge.selected-courses {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        color: white;
    }

    .access-description {
        color: var(--text-color);
        font-size: 0.875rem;
        line-height: 1.5;
        margin: 0;
        opacity: 0.8;
    }

    /* Featured plan course access section */
    .featured-plan .course-access-section {
        background: rgba(255, 255, 255, 0.1);
        border-color: rgba(255, 255, 255, 0.2);
    }

    .featured-plan .access-title {
        color: white;
    }

    .featured-plan .access-description {
        color: rgba(255, 255, 255, 0.9);
    }
</style>
@endpush
@endsection
