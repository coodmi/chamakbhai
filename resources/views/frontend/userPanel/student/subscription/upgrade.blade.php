@extends('frontend.master')

@section('title')
Upgrade Subscription
@endsection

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

    .student-dashboard {
        background: var(--bg-light);
        min-height: 100vh;
        padding: 20px 0;
    }

    .student-dashboard .row {
        margin: 0;
        display: flex;
        flex-wrap: wrap;
    }

    .student-dashboard .col-md-3,
    .student-dashboard .col-lg-2 {
        padding-right: 15px;
        padding-left: 15px;
    }

    .student-dashboard .col-md-9,
    .student-dashboard .col-lg-10 {
        padding-right: 15px;
        padding-left: 15px;
        flex: 0 0 auto;
    }

    /* Ensure proper Bootstrap grid behavior */
    @media (min-width: 768px) {
        .student-dashboard .col-md-3 {
            flex: 0 0 25%;
            max-width: 25%;
        }

        .student-dashboard .col-md-9 {
            flex: 0 0 75%;
            max-width: 75%;
        }
    }

    @media (min-width: 992px) {
        .student-dashboard .col-lg-2 {
            flex: 0 0 16.666667%;
            max-width: 16.666667%;
        }

        .student-dashboard .col-lg-10 {
            flex: 0 0 83.333333%;
            max-width: 83.333333%;
        }
    }

    .subscription-upgrade {
        padding: 0;
    }

    .page-header {
        background: var(--bg-white);
        border: 1px solid var(--border-light);
        border-radius: 16px;
        padding: 32px;
        margin-bottom: 32px;
        box-shadow: var(--shadow-md);
        position: relative;
        overflow: hidden;
    }

    .page-header::before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        bottom: 0;
        background: linear-gradient(135deg, rgba(145, 68, 255, 0.02) 0%, rgba(145, 68, 255, 0.01) 100%);
        pointer-events: none;
        z-index: 1;
    }

    .page-header > * {
        position: relative;
        z-index: 2;
    }

    .page-title {
        font-size: 2rem;
        font-weight: 700;
        color: var(--text-primary);
        margin: 0 0 8px 0;
        display: flex;
        align-items: center;
        gap: 16px;
    }

    .page-title i {
        color: var(--primary-color);
        font-size: 1.75rem;
    }

    .page-subtitle {
        color: var(--text-secondary);
        font-size: 1rem;
        margin: 0;
    }

    .breadcrumb-nav {
        display: flex;
        align-items: center;
        gap: 8px;
        margin-top: 16px;
    }

    .breadcrumb-nav a {
        color: var(--primary-color);
        text-decoration: none;
        font-weight: 500;
        transition: all 0.3s ease;
    }

    .breadcrumb-nav a:hover {
        color: var(--primary-dark);
    }

    .breadcrumb-nav span {
        color: var(--text-muted);
    }

    .current-plan-card {
        background: rgba(255, 255, 255, 0.95);
        backdrop-filter: blur(15px);
        border: 1px solid rgba(145, 68, 255, 0.15);
        border-radius: 16px;
        padding: 32px;
        margin-bottom: 32px;
        position: relative;
        overflow: hidden;
        box-shadow: 0 4px 16px rgba(145, 68, 255, 0.1);
    }

    .current-plan-card::before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        bottom: 0;
        background: linear-gradient(135deg, rgba(145, 68, 255, 0.02) 0%, rgba(145, 68, 255, 0.01) 100%);
        border-radius: 16px;
        z-index: 1;
        pointer-events: none;
    }

    .current-plan-card > * {
        position: relative;
        z-index: 2;
    }

    .section-title {
        font-size: 1.5rem;
        font-weight: 700;
        color: var(--text-primary);
        margin: 0 0 24px 0;
        display: flex;
        align-items: center;
        gap: 12px;
    }

    .section-title i {
        color: var(--primary-color);
        font-size: 1.25rem;
    }

    .current-plan-info {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
        gap: 20px;
        margin-bottom: 24px;
    }

    .plan-detail {
        text-align: center;
        padding: 20px;
        background: rgba(145, 68, 255, 0.05);
        border-radius: 12px;
        border: 1px solid rgba(145, 68, 255, 0.1);
        transition: all 0.3s ease;
    }

    .plan-detail:hover {
        background: rgba(145, 68, 255, 0.08);
        border-color: rgba(145, 68, 255, 0.2);
        transform: translateY(-2px);
    }

    .plan-detail h4 {
        font-size: 1.25rem;
        font-weight: 700;
        color: var(--text-primary);
        margin-bottom: 4px;
    }

    .plan-detail p {
        font-size: 0.875rem;
        color: var(--text-secondary);
        margin: 0;
        font-weight: 500;
    }

    .upgrade-plans {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
        gap: 24px;
        margin-top: 32px;
    }

    .plan-card {
        background: rgba(255, 255, 255, 0.95);
        backdrop-filter: blur(15px);
        border: 1px solid rgba(145, 68, 255, 0.1);
        border-radius: 16px;
        padding: 32px;
        text-align: center;
        transition: all 0.3s ease;
        box-shadow: 0 4px 16px rgba(145, 68, 255, 0.08);
        position: relative;
        overflow: hidden;
    }

    .plan-card::before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        bottom: 0;
        background: linear-gradient(135deg, rgba(145, 68, 255, 0.01) 0%, rgba(145, 68, 255, 0.02) 100%);
        pointer-events: none;
        z-index: 1;
    }

    .plan-card > * {
        position: relative;
        z-index: 2;
    }

    .plan-card:hover {
        transform: translateY(-8px);
        box-shadow: 0 12px 32px rgba(145, 68, 255, 0.15);
        border-color: rgba(145, 68, 255, 0.2);
    }

    .plan-card.recommended {
        border-color: var(--primary-color);
        box-shadow: 0 8px 24px rgba(145, 68, 255, 0.2);
    }

    .plan-card.recommended::after {
        content: 'Recommended';
        position: absolute;
        top: 16px;
        right: 16px;
        background: var(--primary-color);
        color: white;
        padding: 4px 12px;
        border-radius: 20px;
        font-size: 0.75rem;
        font-weight: 600;
        text-transform: uppercase;
        letter-spacing: 0.5px;
    }

    .plan-name {
        font-size: 1.5rem;
        font-weight: 700;
        color: var(--text-primary);
        margin-bottom: 8px;
    }

    .plan-price {
        font-size: 2.5rem;
        font-weight: 700;
        color: var(--primary-color);
        margin-bottom: 8px;
        line-height: 1;
    }

    .plan-price .currency {
        font-size: 1.5rem;
        vertical-align: top;
    }

    .plan-price .period {
        font-size: 1rem;
        color: var(--text-secondary);
        font-weight: 500;
    }

    .plan-description {
        color: var(--text-secondary);
        margin-bottom: 24px;
        font-size: 0.9rem;
    }

    .plan-features {
        list-style: none;
        padding: 0;
        margin: 0 0 32px 0;
        text-align: left;
    }

    .plan-features li {
        display: flex;
        align-items: center;
        gap: 12px;
        padding: 8px 0;
        color: var(--text-secondary);
        font-size: 0.9rem;
    }

    .plan-features li i {
        color: var(--success-color);
        font-size: 0.875rem;
        width: 16px;
        flex-shrink: 0;
    }

    .upgrade-savings {
        background: rgba(16, 185, 129, 0.1);
        border: 1px solid rgba(16, 185, 129, 0.2);
        border-radius: 8px;
        padding: 12px;
        margin-bottom: 24px;
        text-align: center;
    }

    .upgrade-savings .savings-text {
        color: var(--success-color);
        font-weight: 600;
        font-size: 0.875rem;
        margin: 0;
    }

    .btn-glass {
        background: rgba(145, 68, 255, 0.1);
        border: 1px solid rgba(145, 68, 255, 0.2);
        color: var(--primary-color);
        padding: 12px 24px;
        border-radius: 8px;
        font-weight: 600;
        font-size: 0.875rem;
        text-decoration: none;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 8px;
        transition: all 0.3s ease;
        backdrop-filter: blur(10px);
        cursor: pointer;
        width: 100%;
    }

    .btn-glass:hover {
        background: rgba(145, 68, 255, 0.15);
        border-color: rgba(145, 68, 255, 0.3);
        transform: translateY(-1px);
        color: var(--primary-color);
        text-decoration: none;
        box-shadow: 0 4px 12px rgba(145, 68, 255, 0.2);
    }

    .btn-primary {
        background: var(--primary-color);
        color: white;
        border: 1px solid var(--primary-color);
    }

    .btn-primary:hover {
        background: var(--primary-dark);
        border-color: var(--primary-dark);
        color: white;
    }

    .empty-state {
        text-align: center;
        padding: 60px 20px;
        background: rgba(255, 255, 255, 0.95);
        backdrop-filter: blur(15px);
        border: 1px solid rgba(145, 68, 255, 0.1);
        border-radius: 16px;
        box-shadow: 0 4px 16px rgba(145, 68, 255, 0.08);
        position: relative;
        overflow: hidden;
    }

    .empty-state::before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        bottom: 0;
        background: linear-gradient(135deg, rgba(145, 68, 255, 0.01) 0%, rgba(145, 68, 255, 0.02) 100%);
        pointer-events: none;
        z-index: 1;
    }

    .empty-state > * {
        position: relative;
        z-index: 2;
    }

    .empty-icon {
        width: 80px;
        height: 80px;
        background: rgba(145, 68, 255, 0.1);
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        margin: 0 auto 20px;
        color: var(--primary-color);
        font-size: 2rem;
    }

    .empty-state h3 {
        font-size: 1.25rem;
        font-weight: 600;
        color: var(--text-primary);
        margin-bottom: 12px;
    }

    .empty-state p {
        color: var(--text-secondary);
        margin-bottom: 24px;
        font-size: 0.9rem;
    }

    /* Include sidebar styling from dashboard */
    #sidebar {
        background: rgba(255, 255, 255, 0.98) !important;
        backdrop-filter: blur(15px) !important;
        border: 1px solid rgba(145, 68, 255, 0.1) !important;
        border-radius: 16px !important;
        box-shadow: 0 4px 16px rgba(145, 68, 255, 0.08) !important;
        padding: 20px 0 !important;
        position: relative !important;
        overflow: hidden !important;
        height: fit-content !important;
        border-right: none !important;
        width: auto !important;
    }

    #sidebar::before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        bottom: 0;
        background: linear-gradient(180deg, rgba(145, 68, 255, 0.01) 0%, rgba(145, 68, 255, 0.02) 100%);
        pointer-events: none;
        z-index: 1;
    }

    #sidebar .nav {
        position: relative !important;
        z-index: 2 !important;
        padding: 0 !important;
        margin: 0 !important;
        list-style: none !important;
        flex-direction: column !important;
    }

    #sidebar .nav-item {
        margin-bottom: 4px;
        position: relative;
    }

    #sidebar .nav-link {
        display: flex;
        align-items: center;
        padding: 12px 20px;
        color: var(--text-secondary);
        text-decoration: none;
        font-weight: 500;
        font-size: 0.9rem;
        border-radius: 0;
        transition: all 0.3s ease;
        position: relative;
        overflow: hidden;
    }

    #sidebar .nav-link::before {
        content: '';
        position: absolute;
        left: 0;
        top: 0;
        bottom: 0;
        width: 3px;
        background: var(--primary-color);
        transform: scaleY(0);
        transition: transform 0.3s ease;
    }

    #sidebar .nav-link i {
        margin-right: 12px;
        font-size: 1rem;
        width: 20px;
        text-align: center;
        color: var(--text-muted);
        transition: all 0.3s ease;
    }

    #sidebar .nav-link:hover {
        background: rgba(145, 68, 255, 0.08);
        color: var(--primary-color);
        text-decoration: none;
    }

    #sidebar .nav-link:hover i {
        color: var(--primary-color);
        transform: scale(1.1);
    }

    #sidebar .nav-link:hover::before {
        transform: scaleY(1);
    }

    #sidebar .nav-item.active .nav-link {
        background: rgba(145, 68, 255, 0.12);
        color: var(--primary-color);
        font-weight: 600;
    }

    #sidebar .nav-item.active .nav-link i {
        color: var(--primary-color);
    }

    #sidebar .nav-item.active .nav-link::before {
        transform: scaleY(1);
    }

    /* Responsive Design */
    @media (max-width: 767.98px) {
        .student-dashboard .row {
            flex-direction: column;
        }

        .student-dashboard .col-md-3,
        .student-dashboard .col-lg-2 {
            flex: 0 0 auto;
            max-width: 100%;
            width: 100%;
        }

        .student-dashboard .col-md-9,
        .student-dashboard .col-lg-10 {
            flex: 0 0 auto;
            max-width: 100%;
            width: 100%;
        }

        #sidebar {
            margin-bottom: 20px !important;
            border-radius: 12px !important;
            padding: 16px 0 !important;
            width: 100% !important;
            position: relative !important;
            height: auto !important;
            overflow: visible !important;
        }

        .page-header {
            padding: 24px;
            margin-bottom: 24px;
        }

        .page-title {
            font-size: 1.5rem;
        }

        .current-plan-card {
            padding: 24px;
            margin-bottom: 24px;
        }

        .current-plan-info {
            grid-template-columns: repeat(2, 1fr);
            gap: 16px;
        }

        .upgrade-plans {
            grid-template-columns: 1fr;
            gap: 20px;
        }

        .plan-card {
            padding: 24px;
        }
    }

    @media (max-width: 576px) {
        .page-header {
            padding: 20px;
        }

        .current-plan-card {
            padding: 20px;
        }

        .current-plan-info {
            grid-template-columns: 1fr;
        }

        .plan-card {
            padding: 20px;
        }
    }
</style>
@endpush

@section('content')
<div class="student-dashboard">
    <div class="container-fluid custom-container">
        <div class="row">
            <!-- Left Sidebar -->
            @include('frontend.userPanel.student.navebar')

            <!-- Right Content -->
            <div class="col-md-9 col-lg-10 subscription-upgrade">
                <!-- Page Header -->
                <div class="page-header">
                    <h1 class="page-title">
                        <i class="fas fa-arrow-up"></i>
                        Upgrade Subscription
                    </h1>
                    <p class="page-subtitle">Upgrade to a higher tier plan for more features and benefits</p>
                    <div class="breadcrumb-nav">
                        <a href="{{ route('student.subscription.index') }}">My Subscription</a>
                        <span>/</span>
                        <span>Upgrade</span>
                    </div>
                </div>

                <!-- Current Plan -->
                <div class="current-plan-card">
                    <h2 class="section-title">
                        <i class="fas fa-star"></i>
                        Current Plan
                    </h2>

                    <div class="current-plan-info">
                        <div class="plan-detail">
                            <h4>{{ $currentPlan->name }}</h4>
                            <p>Plan Name</p>
                        </div>
                        <div class="plan-detail">
                            <h4>৳{{ number_format($currentPlan->price, 0) }}</h4>
                            <p>{{ $currentPlan->is_lifetime ? 'Lifetime' : 'Per ' . $currentPlan->duration_months . ' months' }}</p>
                        </div>
                        <div class="plan-detail">
                            <h4>
                                @if($currentSubscription->is_lifetime)
                                    ∞
                                @else
                                    {{ $currentSubscription->days_remaining }} days
                                @endif
                            </h4>
                            <p>
                                @if($currentSubscription->is_lifetime)
                                    Lifetime Access
                                @else
                                    Remaining
                                @endif
                            </p>
                        </div>
                        <div class="plan-detail">
                            <h4>{{ $currentSubscription->expires_at ? $currentSubscription->expires_at->format('M d, Y') : 'Never' }}</h4>
                            <p>Expires On</p>
                        </div>
                    </div>
                </div>

                <!-- Upgrade Plans -->
                @if($upgradePlans->count() > 0)
                <div class="current-plan-card">
                    <h2 class="section-title">
                        <i class="fas fa-rocket"></i>
                        Available Upgrades
                    </h2>

                    <div class="upgrade-plans">
                        @foreach($upgradePlans as $index => $plan)
                        <div class="plan-card {{ $index === 0 ? 'recommended' : '' }}">
                            <h3 class="plan-name">{{ $plan->name }}</h3>
                            <div class="plan-price">
                                <span class="currency">৳</span>{{ number_format($plan->price, 0) }}
                                @if(!$plan->is_lifetime)
                                <div class="period">/{{ $plan->duration_months }} months</div>
                                @endif
                            </div>
                            <p class="plan-description">
                                {{ $plan->description ?? ($plan->is_lifetime ? 'Lifetime access to all features' : $plan->duration_months . ' months of premium access') }}
                            </p>

                            @if($plan->price > $currentPlan->price)
                            <div class="upgrade-savings">
                                <p class="savings-text">
                                    Upgrade for ৳{{ number_format($plan->price - $currentPlan->price, 0) }} more
                                </p>
                            </div>
                            @endif

                            @if($plan->features && is_array($plan->features))
                            <ul class="plan-features">
                                @foreach($plan->features as $feature)
                                <li>
                                    <i class="fas fa-check"></i>
                                    {{ $feature }}
                                </li>
                                @endforeach
                            </ul>
                            @else
                            <ul class="plan-features">
                                <li>
                                    <i class="fas fa-check"></i>
                                    Access to all courses
                                </li>
                                <li>
                                    <i class="fas fa-check"></i>
                                    Premium support
                                </li>
                                <li>
                                    <i class="fas fa-check"></i>
                                    Certificate of completion
                                </li>
                                @if($plan->is_lifetime)
                                <li>
                                    <i class="fas fa-check"></i>
                                    Lifetime access
                                </li>
                                @endif
                            </ul>
                            @endif

                            <a href="{{ route('subscriptions.checkout', $plan) }}" class="btn-glass btn-primary">
                                <i class="fas fa-arrow-up"></i>
                                Upgrade to {{ $plan->name }}
                            </a>
                        </div>
                        @endforeach
                    </div>
                </div>
                @else
                <div class="empty-state">
                    <div class="empty-icon">
                        <i class="fas fa-crown"></i>
                    </div>
                    <h3>You're on the Highest Plan!</h3>
                    <p>You're already subscribed to our premium plan. There are no higher tier plans available for upgrade at this time.</p>
                    <a href="{{ route('student.subscription.index') }}" class="btn-glass btn-primary">
                        <i class="fas fa-arrow-left"></i>
                        Back to Subscription
                    </a>
                </div>
                @endif

                <!-- Quick Actions -->
                <div class="current-plan-card">
                    <h2 class="section-title">
                        <i class="fas fa-bolt"></i>
                        Quick Actions
                    </h2>
                    
                    <div style="display: flex; gap: 12px; flex-wrap: wrap;">
                        <a href="{{ route('student.subscription.index') }}" class="btn-glass">
                            <i class="fas fa-arrow-left"></i>
                            Back to Subscription
                        </a>
                        <a href="{{ route('subscriptions.plans') }}" class="btn-glass">
                            <i class="fas fa-eye"></i>
                            View All Plans
                        </a>
                        <a href="{{ route('student.subscription.history') }}" class="btn-glass">
                            <i class="fas fa-history"></i>
                            View History
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
