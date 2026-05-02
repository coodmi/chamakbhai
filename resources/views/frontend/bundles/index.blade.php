@extends('frontend.master')

@section('title', 'Course Bundles')

@section('content')
<!-- Hero Section -->
<div class="bundles-hero-section">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-10 text-center">
                <div class="hero-content">
                    <h1 class="hero-title">
                        <i class="fas fa-layer-group hero-icon"></i>
                        Curated Course Bundles
                    </h1>
                    <p class="hero-description">
                        Specially designed course collections for focused learning paths at unbeatable prices. 
                        Master complete skill sets with our expertly curated bundles.
                    </p>
                    <div class="hero-stats">
                        <div class="stat-item">
                            <div class="stat-number">{{ $bundles->count() }}</div>
                            <div class="stat-label">Available Bundles</div>
                        </div>
                        <div class="stat-item">
                            <div class="stat-number">{{ $bundles->sum(function($bundle) { return $bundle->courses->count(); }) }}</div>
                            <div class="stat-label">Total Courses</div>
                        </div>
                        <div class="stat-item">
                            <div class="stat-number">{{ number_format($bundles->sum('savings_amount')) }}৳</div>
                            <div class="stat-label">Total Savings</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Course Bundles Section -->
<div class="course-bundles-section">
    <div class="container">
        @if($bundles->count() > 0)
            <div class="bundles-grid">
                <div class="row justify-content-center">
                    @foreach($bundles as $bundle)
                        <div class="col-xl-4 col-lg-6 col-md-6 mb-4">
                            <div class="course-bundle-card {{ $bundle->is_featured ? 'featured-bundle' : '' }}">
                                @if($bundle->is_featured)
                                    <div class="best-value-badge">
                                        <span>Best Value</span>
                                    </div>
                                @endif

                                <div class="bundle-header">
                                    <div class="bundle-title">{{ $bundle->name }}</div>
                                    <div class="bundle-meta">
                                        <span class="course-count-badge">
                                            <i class="fas fa-play-circle"></i>
                                            {{ $bundle->courses->count() }} Courses
                                        </span>
                                    </div>
                                </div>

                                <div class="bundle-pricing">
                                    <div class="price-container">
                                        <span class="bundle-price">{{ $bundle->formatted_effective_price }}</span>
                                        @if($bundle->has_discount)
                                            <span class="original-price">{{ $bundle->formatted_price }}</span>
                                            <div class="savings-badge">
                                                Save {{ $bundle->discount_percentage }}%
                                            </div>
                                        @endif
                                    </div>
                                    <div class="total-savings">
                                        <i class="fas fa-tags"></i>
                                        Total Value: {{ number_format($bundle->total_original_price) }}৳
                                        <span class="savings-amount">You Save: {{ number_format($bundle->savings_amount) }}৳</span>
                                    </div>
                                </div>

                                <div class="bundle-content">
                                    @if($bundle->description)
                                        <p class="bundle-description">{{ strip_tags($bundle->description) }}</p>
                                    @endif

                                    <div class="courses-preview">
                                        <h5 class="courses-title">What's included:</h5>
                                        <div class="courses-list">
                                            @foreach($bundle->courses->take(3) as $course)
                                                <div class="course-item">
                                                    <i class="fas fa-check-circle"></i>
                                                    <span class="course-name">{{ $course->title }}</span>
                                                </div>
                                            @endforeach
                                            @if($bundle->courses->count() > 3)
                                                <div class="more-courses-item">
                                                    <i class="fas fa-plus-circle"></i>
                                                    <span>{{ $bundle->courses->count() - 3 }} more courses</span>
                                                </div>
                                            @endif
                                        </div>
                                    </div>
                                </div>

                                <div class="bundle-actions">
                                    <a href="{{ route('bundles.show', $bundle) }}" class="btn-secondary">
                                        <i class="fas fa-eye"></i>
                                        View Details
                                    </a>
                                    @auth('student')
                                        @if(auth()->guard('student')->user()->ownsBundle($bundle->id))
                                            <span class="btn-success owned-badge">
                                                <i class="fas fa-check"></i>
                                                Owned
                                            </span>
                                        @else
                                            <a href="{{ route('bundles.checkout', $bundle) }}" class="btn-primary">
                                                <i class="fas fa-shopping-cart"></i>
                                                Get Bundle
                                            </a>
                                        @endif
                                    @else
                                        <a href="{{ route('bundles.checkout', $bundle) }}" class="btn-primary">
                                            <i class="fas fa-shopping-cart"></i>
                                            Get Bundle
                                        </a>
                                    @endauth
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        @else
            <div class="empty-state">
                <div class="row justify-content-center">
                    <div class="col-lg-6 text-center">
                        <div class="empty-content">
                            <i class="fas fa-layer-group empty-icon"></i>
                            <h3 class="empty-title">No Bundles Available</h3>
                            <p class="empty-description">
                                We're working on creating amazing course bundles for you. 
                                Check back soon for exciting learning opportunities!
                            </p>
                            <a href="{{ route('recorded.courses') }}" class="btn-primary">
                                <i class="fas fa-book"></i>
                                Browse Individual Courses
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        @endif
    </div>
</div>

<!-- Benefits Section -->
<div class="benefits-section">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-10">
                <div class="section-header text-center mb-5">
                    <h2 class="section-title">Why Choose Course Bundles?</h2>
                    <p class="section-description">
                        Get more value and accelerate your learning journey with our carefully curated course collections
                    </p>
                </div>
                
                <div class="row">
                    <div class="col-lg-4 col-md-6 mb-4">
                        <div class="benefit-card">
                            <div class="benefit-icon">
                                <i class="fas fa-piggy-bank"></i>
                            </div>
                            <h4 class="benefit-title">Maximum Savings</h4>
                            <p class="benefit-description">
                                Save up to 60% compared to purchasing courses individually. 
                                Get premium education at unbeatable prices.
                            </p>
                        </div>
                    </div>
                    <div class="col-lg-4 col-md-6 mb-4">
                        <div class="benefit-card">
                            <div class="benefit-icon">
                                <i class="fas fa-route"></i>
                            </div>
                            <h4 class="benefit-title">Structured Learning Path</h4>
                            <p class="benefit-description">
                                Follow expertly designed learning sequences that build upon each other 
                                for comprehensive skill development.
                            </p>
                        </div>
                    </div>
                    <div class="col-lg-4 col-md-6 mb-4">
                        <div class="benefit-card">
                            <div class="benefit-icon">
                                <i class="fas fa-certificate"></i>
                            </div>
                            <h4 class="benefit-title">Complete Mastery</h4>
                            <p class="benefit-description">
                                Master entire skill sets with comprehensive coverage from beginner 
                                to advanced levels in your chosen field.
                            </p>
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
        --radius-2xl: 24px;
    }

    /* Global Styles */
    body {
        font-family: 'Inter', -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif;
        line-height: 1.6;
        color: var(--text-primary);
        background: var(--bg-white);
    }

    /* Hero Section */
    .bundles-hero-section {
        background: var(--bg-white);
        padding: 100px 0 80px;
        position: relative;
        overflow: hidden;
    }

    .bundles-hero-section::before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        bottom: 0;
        background: linear-gradient(135deg, rgba(145, 68, 255, 0.02) 0%, rgba(16, 185, 129, 0.02) 100%);
        z-index: 1;
    }

    .hero-content {
        position: relative;
        z-index: 2;
    }

    .hero-title {
        font-size: 3.5rem;
        font-weight: 800;
        color: var(--text-primary);
        margin-bottom: 1.5rem;
        line-height: 1.1;
        letter-spacing: -0.02em;
    }

    .hero-icon {
        color: var(--primary-color);
        margin-right: 1rem;
        font-size: 3rem;
    }

    .hero-description {
        font-size: 1.25rem;
        color: var(--text-secondary);
        line-height: 1.6;
        max-width: 700px;
        margin: 0 auto 3rem;
    }

    .hero-stats {
        display: flex;
        justify-content: center;
        gap: 3rem;
        flex-wrap: wrap;
        margin-top: 2rem;
    }

    .stat-item {
        text-align: center;
        padding: 1.5rem;
        background: var(--glass-bg);
        backdrop-filter: blur(10px);
        -webkit-backdrop-filter: blur(10px);
        border: 1px solid var(--glass-border);
        border-radius: var(--radius-lg);
        box-shadow: var(--shadow-md);
        transition: all 0.3s ease;
    }

    .stat-item:hover {
        transform: translateY(-4px);
        box-shadow: var(--shadow-lg);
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
        color: var(--text-secondary);
        font-weight: 600;
        text-transform: uppercase;
        letter-spacing: 0.5px;
    }

    /* Course Bundles Section */
    .course-bundles-section {
        padding: 80px 0;
        background: var(--bg-light);
    }

    .bundles-grid {
        margin-top: 2rem;
    }

    .course-bundle-card {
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

    .course-bundle-card::before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        height: 4px;
        background: linear-gradient(135deg, #10b981, #059669);
        transform: scaleX(0);
        transition: transform 0.4s ease;
    }

    .course-bundle-card:hover {
        transform: translateY(-12px);
        box-shadow: var(--shadow-xl);
        border-color: var(--success-color);
    }

    .course-bundle-card:hover::before {
        transform: scaleX(1);
    }

    .course-bundle-card.featured-bundle {
        border: 2px solid var(--primary-color);
        transform: scale(1.01);
    }

    .course-bundle-card.featured-bundle:hover {
        transform: scale(1.01) translateY(-8px);
    }

    .best-value-badge {
        position: absolute;
        top: -8px;
        right: -8px;
        background: linear-gradient(135deg, #f59e0b, #d97706);
        color: white;
        padding: 0.5rem 1rem;
        border-radius: 16px;
        font-size: 0.7rem;
        font-weight: 700;
        transform: rotate(12deg);
        z-index: 10;
        box-shadow: 0 4px 15px rgba(245, 158, 11, 0.4);
        text-transform: uppercase;
        letter-spacing: 0.5px;
    }

    .bundle-header {
        padding: 2rem 2rem 1.5rem;
        text-align: center;
        border-bottom: 1px solid var(--border-light);
        background: linear-gradient(135deg, rgba(16, 185, 129, 0.02) 0%, rgba(5, 150, 105, 0.05) 100%);
    }

    .bundle-title {
        font-size: 1.5rem;
        font-weight: 800;
        color: var(--text-primary);
        margin-bottom: 1rem;
        line-height: 1.2;
    }

    .bundle-meta {
        margin-bottom: 0.5rem;
    }

    .course-count-badge {
        background: rgba(16, 185, 129, 0.1);
        color: #047857;
        padding: 0.5rem 1rem;
        border-radius: 20px;
        font-size: 0.75rem;
        font-weight: 600;
        border: 1px solid rgba(16, 185, 129, 0.3);
        display: inline-flex;
        align-items: center;
        gap: 0.5rem;
    }

    .bundle-pricing {
        padding: 1.5rem 2rem;
        text-align: center;
        background: var(--bg-white);
    }

    .bundle-price {
        font-size: 2.5rem;
        font-weight: 800;
        color: var(--success-color);
        line-height: 1;
        display: block;
    }

    .original-price {
        font-size: 1.25rem;
        color: var(--text-muted);
        text-decoration: line-through;
        margin-left: 0.5rem;
    }

    .savings-badge {
        background: linear-gradient(135deg, #ef4444, #dc2626);
        color: white;
        padding: 0.25rem 0.75rem;
        border-radius: 12px;
        font-size: 0.75rem;
        font-weight: 600;
        margin-top: 0.5rem;
        display: inline-block;
    }

    .total-savings {
        margin-top: 1rem;
        padding: 1rem;
        background: rgba(16, 185, 129, 0.05);
        border-radius: var(--radius-md);
        border: 1px solid rgba(16, 185, 129, 0.1);
        font-size: 0.875rem;
        color: var(--text-secondary);
    }

    .savings-amount {
        display: block;
        color: var(--success-color);
        font-weight: 600;
        margin-top: 0.25rem;
    }

    .bundle-content {
        padding: 2rem;
        flex: 1;
    }

    .bundle-description {
        color: var(--text-secondary);
        line-height: 1.6;
        margin-bottom: 1.5rem;
        font-size: 0.95rem;
    }

    .courses-title {
        font-size: 1rem;
        font-weight: 700;
        color: var(--text-primary);
        margin-bottom: 1rem;
    }

    .courses-list {
        space-y: 0.75rem;
    }

    .course-item,
    .more-courses-item {
        display: flex;
        align-items: center;
        gap: 0.75rem;
        padding: 0.5rem 0;
        font-size: 0.875rem;
    }

    .course-item i {
        color: var(--success-color);
        font-size: 0.875rem;
        flex-shrink: 0;
    }

    .more-courses-item i {
        color: var(--primary-color);
        font-size: 0.875rem;
        flex-shrink: 0;
    }

    .course-name {
        color: var(--text-secondary);
        line-height: 1.4;
    }

    .more-courses-item span {
        color: var(--primary-color);
        font-weight: 600;
    }

    .bundle-actions {
        padding: 1.5rem 2rem 2rem;
        display: flex;
        gap: 1rem;
        border-top: 1px solid var(--border-light);
        background: var(--bg-light);
    }

    .btn-primary,
    .btn-secondary,
    .btn-success {
        flex: 1;
        padding: 0.875rem 1.5rem;
        border-radius: var(--radius-md);
        font-weight: 600;
        font-size: 0.875rem;
        text-decoration: none;
        text-align: center;
        transition: all 0.3s ease;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 0.5rem;
        border: none;
        cursor: pointer;
    }

    .btn-primary {
        background: var(--primary-gradient);
        color: white;
        box-shadow: 0 4px 15px rgba(145, 68, 255, 0.3);
    }

    .btn-primary:hover {
        transform: translateY(-2px);
        box-shadow: 0 8px 25px rgba(145, 68, 255, 0.4);
        color: white;
        text-decoration: none;
    }

    .btn-secondary {
        background: var(--bg-white);
        color: var(--text-primary);
        border: 2px solid var(--border-color);
    }

    .btn-secondary:hover {
        background: var(--bg-light);
        transform: translateY(-2px);
        color: var(--text-primary);
        text-decoration: none;
        border-color: var(--primary-color);
    }

    .btn-success,
    .owned-badge {
        background: var(--success-color);
        color: white;
        cursor: default;
    }

    /* Empty State */
    .empty-state {
        padding: 4rem 0;
        text-align: center;
    }

    .empty-content {
        padding: 3rem;
        background: var(--bg-white);
        border-radius: var(--radius-xl);
        box-shadow: var(--shadow-md);
        border: 1px solid var(--border-light);
    }

    .empty-icon {
        font-size: 4rem;
        color: var(--text-muted);
        margin-bottom: 1.5rem;
    }

    .empty-title {
        font-size: 1.5rem;
        font-weight: 700;
        color: var(--text-primary);
        margin-bottom: 1rem;
    }

    .empty-description {
        color: var(--text-secondary);
        margin-bottom: 2rem;
        line-height: 1.6;
    }

    /* Benefits Section */
    .benefits-section {
        padding: 80px 0;
        background: var(--bg-white);
    }

    .section-title {
        font-size: 2.75rem;
        font-weight: 800;
        color: var(--text-primary);
        margin-bottom: 1rem;
        line-height: 1.2;
        letter-spacing: -0.02em;
    }

    .section-description {
        font-size: 1.125rem;
        color: var(--text-secondary);
        line-height: 1.6;
        max-width: 600px;
        margin: 0 auto;
    }

    .benefit-card {
        background: var(--glass-bg);
        backdrop-filter: blur(10px);
        -webkit-backdrop-filter: blur(10px);
        border: 1px solid var(--glass-border);
        border-radius: var(--radius-xl);
        padding: 2.5rem 2rem;
        text-align: center;
        height: 100%;
        transition: all 0.3s ease;
        box-shadow: var(--shadow-md);
    }

    .benefit-card:hover {
        transform: translateY(-8px);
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
        box-shadow: 0 8px 25px rgba(145, 68, 255, 0.3);
    }

    .benefit-icon i {
        font-size: 2rem;
        color: white;
    }

    .benefit-title {
        font-size: 1.25rem;
        font-weight: 700;
        color: var(--text-primary);
        margin-bottom: 1rem;
    }

    .benefit-description {
        color: var(--text-secondary);
        line-height: 1.6;
        font-size: 0.95rem;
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
        .bundles-hero-section {
            padding: 80px 0 60px;
        }

        .course-bundles-section,
        .benefits-section {
            padding: 4rem 0;
        }

        .hero-stats {
            flex-direction: column;
            gap: 1.5rem;
        }

        .bundle-actions {
            flex-direction: column;
        }

        .btn-primary,
        .btn-secondary,
        .btn-success {
            flex: none;
        }
    }

    @media (max-width: 768px) {
        .hero-title {
            font-size: 2.5rem;
        }

        .hero-description {
            font-size: 1.125rem;
        }

        .section-title {
            font-size: 2rem;
        }

        .bundle-header,
        .bundle-content {
            padding: 1.5rem;
        }

        .bundle-pricing {
            padding: 1rem 1.5rem;
        }

        .bundle-actions {
            padding: 1rem 1.5rem 1.5rem;
        }

        .benefit-card {
            padding: 2rem 1.5rem;
        }

        .stat-item {
            padding: 1rem;
        }

        .stat-number {
            font-size: 1.75rem;
        }
    }

    @media (max-width: 576px) {
        .hero-title {
            font-size: 2rem;
        }

        .hero-icon {
            font-size: 2rem;
        }

        .bundle-price {
            font-size: 2rem;
        }

        .benefit-icon {
            width: 60px;
            height: 60px;
        }

        .benefit-icon i {
            font-size: 1.5rem;
        }
    }
</style>
@endpush
