@extends('frontend.master')

@section('title', 'Checkout - ' . $bundle->name)

@push('style')
<style>
    :root {
        --primary-color: #9144ff;
        --primary-light: rgba(145, 68, 255, 0.1);
        --primary-dark: #7c3aed;
        --success-color: #10b981;
        --warning-color: #f59e0b;
        --danger-color: #ef4444;
        --text-primary: #1f2937;
        --text-secondary: #6b7280;
        --text-muted: #9ca3af;
        --bg-white: #ffffff;
        --bg-light: #f8fafc;
        --border-light: #e5e7eb;
        --shadow-md: 0 4px 6px -1px rgba(0, 0, 0, 0.1), 0 2px 4px -1px rgba(0, 0, 0, 0.06);
        --shadow-lg: 0 10px 15px -3px rgba(0, 0, 0, 0.1), 0 4px 6px -2px rgba(0, 0, 0, 0.05);
    }

    .bundle-checkout-section {
        background: var(--bg-light);
        min-height: 100vh;
        padding: 80px 0;
    }

    .checkout-header {
        text-align: center;
        margin-bottom: 48px;
    }

    .checkout-header h1 {
        font-size: 2.5rem;
        font-weight: 700;
        color: var(--text-primary);
        margin-bottom: 16px;
    }

    .checkout-header span {
        color: var(--primary-color);
    }

    .checkout-header .lead {
        font-size: 1.25rem;
        color: var(--text-secondary);
    }

    .checkout-card {
        background: var(--bg-white);
        border: 1px solid var(--border-light);
        border-radius: 16px;
        box-shadow: var(--shadow-md);
        overflow: hidden;
        margin-bottom: 32px;
    }

    .card-header {
        background: var(--bg-light);
        border-bottom: 1px solid var(--border-light);
        padding: 24px 32px;
    }

    .card-header h4 {
        margin: 0;
        font-size: 1.5rem;
        font-weight: 600;
        color: var(--text-primary);
    }

    .card-body {
        padding: 32px;
    }

    .bundle-summary-card {
        background: linear-gradient(135deg, var(--primary-light) 0%, rgba(145, 68, 255, 0.05) 100%);
        border: 1px solid rgba(145, 68, 255, 0.2);
    }

    .bundle-summary-card .card-header {
        background: transparent;
        border-bottom: 1px solid rgba(145, 68, 255, 0.2);
    }

    .featured-badge {
        background: linear-gradient(45deg, var(--warning-color), #f59e0b);
        color: white;
        padding: 6px 16px;
        border-radius: 20px;
        font-size: 0.75rem;
        font-weight: 600;
        margin-left: 12px;
    }

    .price-breakdown {
        margin: 24px 0;
    }

    .price-row {
        display: flex;
        justify-content: space-between;
        align-items: center;
        padding: 12px 0;
        border-bottom: 1px solid var(--border-light);
    }

    .price-row:last-child {
        border-bottom: none;
        font-weight: 600;
        font-size: 1.125rem;
        color: var(--primary-color);
    }

    .original-price {
        text-decoration: line-through;
        color: var(--text-muted);
    }

    .discount-amount {
        color: var(--success-color);
        font-weight: 600;
    }

    .savings-highlight {
        background: rgba(16, 185, 129, 0.1);
        color: var(--success-color);
        padding: 16px;
        border-radius: 12px;
        text-align: center;
        font-weight: 600;
        margin: 20px 0;
    }

    .form-group {
        margin-bottom: 24px;
    }

    .form-label {
        font-weight: 600;
        color: var(--text-primary);
        margin-bottom: 8px;
        display: block;
    }

    .form-control {
        width: 100%;
        padding: 12px 16px;
        border: 2px solid var(--border-light);
        border-radius: 8px;
        font-size: 1rem;
        transition: all 0.3s ease;
        background: var(--bg-white);
    }

    .form-control:focus {
        outline: none;
        border-color: var(--primary-color);
        box-shadow: 0 0 0 3px rgba(145, 68, 255, 0.1);
    }

    .form-control.is-invalid {
        border-color: var(--danger-color);
    }

    .invalid-feedback {
        color: var(--danger-color);
        font-size: 0.875rem;
        margin-top: 4px;
    }

    .btn-purchase {
        background: linear-gradient(135deg, var(--primary-color), var(--primary-dark));
        border: none;
        color: white;
        padding: 16px 32px;
        border-radius: 12px;
        font-weight: 600;
        font-size: 1.125rem;
        width: 100%;
        transition: all 0.3s ease;
        box-shadow: 0 4px 12px rgba(145, 68, 255, 0.3);
    }

    .btn-purchase:hover {
        background: linear-gradient(135deg, var(--primary-dark), #6d28d9);
        transform: translateY(-2px);
        box-shadow: 0 6px 16px rgba(145, 68, 255, 0.4);
        color: white;
    }

    .btn-back {
        background: var(--bg-white);
        border: 2px solid var(--border-light);
        color: var(--text-secondary);
        padding: 12px 24px;
        border-radius: 8px;
        font-weight: 500;
        text-decoration: none;
        display: inline-flex;
        align-items: center;
        gap: 8px;
        transition: all 0.3s ease;
    }

    .btn-back:hover {
        border-color: var(--primary-color);
        color: var(--primary-color);
        text-decoration: none;
    }

    .included-courses {
        margin-top: 24px;
    }

    .course-list {
        list-style: none;
        padding: 0;
        margin: 0;
    }

    .course-item {
        display: flex;
        align-items: center;
        padding: 12px 0;
        border-bottom: 1px solid var(--border-light);
    }

    .course-item:last-child {
        border-bottom: none;
    }

    .course-item i {
        color: var(--success-color);
        margin-right: 12px;
        font-size: 1rem;
    }

    .course-name {
        flex: 1;
        font-weight: 500;
        color: var(--text-primary);
    }

    .course-price {
        color: var(--text-muted);
        font-size: 0.9rem;
    }

    /* Coupon Styles */
    .coupon-section {
        background: rgba(145, 68, 255, 0.05);
        backdrop-filter: blur(10px);
        border: 1px solid rgba(145, 68, 255, 0.2);
        border-radius: 12px;
        padding: 20px;
        margin: 24px 0;
    }

    .coupon-header {
        display: flex;
        align-items: center;
        gap: 8px;
        margin-bottom: 16px;
        color: var(--primary-color);
        font-weight: 600;
    }

    .coupon-icon {
        font-size: 1.1rem;
    }

    .coupon-input-group {
        display: flex;
        gap: 8px;
    }

    .coupon-input {
        flex: 1;
        padding: 12px 16px;
        border: 1px solid var(--border-light);
        border-radius: 8px;
        font-size: 0.95rem;
        background: rgba(255, 255, 255, 0.8);
        backdrop-filter: blur(5px);
        transition: all 0.3s ease;
    }

    .coupon-input:focus {
        outline: none;
        border-color: var(--primary-color);
        box-shadow: 0 0 0 3px rgba(145, 68, 255, 0.1);
    }

    .coupon-button {
        padding: 12px 24px;
        background: linear-gradient(135deg, var(--primary-color), var(--primary-dark));
        color: white;
        border: none;
        border-radius: 8px;
        font-weight: 600;
        cursor: pointer;
        transition: all 0.3s ease;
    }

    .coupon-button:hover {
        transform: translateY(-1px);
        box-shadow: 0 4px 12px rgba(145, 68, 255, 0.3);
    }

    .coupon-applied {
        display: none;
        align-items: center;
        gap: 8px;
        margin-top: 12px;
        color: var(--success-color);
        font-weight: 600;
    }

    .coupon-remove-btn {
        background: none;
        border: none;
        color: var(--text-muted);
        cursor: pointer;
        padding: 4px;
        border-radius: 4px;
        margin-left: auto;
        transition: all 0.2s ease;
    }

    .coupon-remove-btn:hover {
        color: var(--danger-color);
        background: rgba(239, 68, 68, 0.1);
    }

    /* Account Options Styles */
    .account-options {
        padding: 16px 0;
        margin-bottom: 24px;
    }

    .form-check {
        display: flex;
        align-items: center;
        gap: 8px;
        margin-bottom: 12px;
    }

    .form-check-input {
        width: 18px;
        height: 18px;
        accent-color: var(--primary-color);
        cursor: pointer;
    }

    .form-check-label {
        font-size: 14px;
        font-weight: 500;
        color: var(--text-primary);
        cursor: pointer;
    }

    .login-text {
        font-size: 14px;
        color: var(--text-secondary);
        margin: 0;
    }

    .login-link {
        color: var(--primary-color);
        text-decoration: none;
        font-weight: 500;
    }

    .login-link:hover {
        color: var(--primary-dark);
        text-decoration: underline;
    }

    .account-info {
        background: rgba(145, 68, 255, 0.05);
        border: 1px solid rgba(145, 68, 255, 0.2);
        border-radius: 12px;
        padding: 20px;
        margin-bottom: 20px;
    }

    .info-header {
        display: flex;
        align-items: center;
        gap: 12px;
        margin-bottom: 12px;
        color: #9144ff;
        font-weight: 600;
        font-size: 16px;
    }

    .info-header i {
        font-size: 18px;
    }

    .info-text {
        color: var(--text-secondary);
        font-size: 14px;
        line-height: 1.5;
        margin: 0;
    }

    .login-prompt {
        margin-top: 16px;
        padding-top: 16px;
        border-top: 1px solid rgba(145, 68, 255, 0.1);
    }

    /* Responsive Design */
    @media (max-width: 768px) {
        .bundle-checkout-section {
            padding: 60px 0;
        }
        
        .checkout-header h1 {
            font-size: 2rem;
        }
        
        .card-body {
            padding: 24px;
        }
        
        .card-header {
            padding: 20px 24px;
        }
    }
</style>
@endpush

@section('content')
<div class="bundle-checkout-section">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-10">
                <div class="checkout-header">
                    <h1>Complete Your <span>Bundle Purchase</span></h1>
                    <p class="lead">You're one step away from accessing all courses in this bundle</p>
                </div>

                <div class="row">
                    <!-- Bundle Summary -->
                    <div class="col-lg-5 mb-4">
                        <div class="checkout-card bundle-summary-card">
                            <div class="card-header">
                                <h4>{{ $bundle->name }}
                                    @if($bundle->is_featured)
                                        <span class="featured-badge">Best Value</span>
                                    @endif
                                </h4>
                            </div>
                            <div class="card-body">
                                @if($bundle->description)
                                    <p class="text-muted mb-3">{{ strip_tags($bundle->description) }}</p>
                                @endif

                                <div class="price-breakdown">
                                    <div class="price-row">
                                        <span>Individual Course Total:</span>
                                        <span class="original-price">৳{{ number_format($bundle->total_original_price, 0) }}</span>
                                    </div>
                                    @if($bundle->has_discount)
                                        <div class="price-row">
                                            <span>Bundle Price:</span>
                                            <span class="original-price">{{ $bundle->formatted_price }}</span>
                                        </div>
                                        <div class="price-row">
                                            <span>Bundle Discount:</span>
                                            <span class="discount-amount">-৳{{ number_format($bundle->price - $bundle->discount_price, 0) }}</span>
                                        </div>
                                    @endif
                                    <div class="price-row">
                                        <span>Bundle Savings:</span>
                                        <span class="discount-amount">-৳{{ number_format($bundle->savings_amount, 0) }}</span>
                                    </div>
                                    <div class="price-row">
                                        <strong>Total Amount:</strong>
                                        <strong>{{ $bundle->formatted_effective_price }}</strong>
                                    </div>
                                </div>

                                <!-- Coupon Section -->
                                <div class="coupon-section">
                                    <div class="coupon-header">
                                        <i class="fas fa-tags coupon-icon"></i>
                                        <span class="coupon-title">Have a Coupon Code?</span>
                                    </div>
                                    <div class="coupon-input-group">
                                        <input type="text" class="coupon-input" id="couponCode" placeholder="Enter coupon code">
                                        <button type="button" class="coupon-button" onclick="applyCoupon()">Apply</button>
                                    </div>
                                    <div class="coupon-applied" id="couponSuccess">
                                        <i class="fas fa-check-circle"></i>
                                        <span id="couponMessage">Coupon applied successfully!</span>
                                        <button type="button" class="coupon-remove-btn" onclick="removeCoupon()" title="Remove coupon">
                                            <i class="fas fa-times"></i>
                                        </button>
                                    </div>
                                </div>

                                <div class="savings-highlight">
                                    <i class="fas fa-piggy-bank"></i>
                                    You save ৳{{ number_format($bundle->savings_amount, 0) }} ({{ $bundle->savings_percentage }}%)
                                </div>

                                <div class="included-courses">
                                    <h6><strong>Included Courses ({{ $bundle->courses->count() }}):</strong></h6>
                                    <ul class="course-list">
                                        @foreach($bundle->courses as $course)
                                            <li class="course-item">
                                                <i class="fas fa-play-circle"></i>
                                                <span class="course-name">{{ $course->title }}</span>
                                                <span class="course-price">৳{{ number_format($course->price, 0) }}</span>
                                            </li>
                                        @endforeach
                                    </ul>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Checkout Form -->
                    <div class="col-lg-7">
                        <div class="checkout-card">
                            <div class="card-header">
                                <h4>Billing Information</h4>
                            </div>
                            <div class="card-body">
                                <form action="{{ route('bundles.purchase.checkout', $bundle) }}" method="POST">
                                    @csrf
                                    
                                    <div class="form-group">
                                        <label for="name" class="form-label">Full Name *</label>
                                        <input type="text" class="form-control @error('name') is-invalid @enderror" 
                                               id="name" name="name" value="{{ old('name') }}" required>
                                        @error('name')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>

                                    <div class="form-group">
                                        <label for="email" class="form-label">Email Address *</label>
                                        <input type="email" class="form-control @error('email') is-invalid @enderror" 
                                               id="email" name="email" value="{{ old('email') }}" required>
                                        @error('email')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>

                                    <div class="form-group">
                                        <label for="phone" class="form-label">Phone Number *</label>
                                        <input type="tel" class="form-control @error('phone') is-invalid @enderror"
                                               id="phone" name="phone" value="{{ old('phone') }}" required>
                                        @error('phone')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>

                                    @guest('student')
                                        <!-- Account Information -->
                                        <div class="account-options">
                                            <div class="account-info">
                                                <div class="info-header">
                                                    <i class="fas fa-user-plus"></i>
                                                    <span>Account Creation</span>
                                                </div>
                                                <p class="info-text">
                                                    An account will be automatically created for you with your email and a secure password will be sent to your email address.
                                                </p>
                                            </div>
                                            <div class="login-prompt">
                                                <p class="login-text">
                                                    Already have an account? <a href="{{ route('student.login') }}" class="login-link">Login</a>
                                                </p>
                                            </div>
                                        </div>
                                    @endguest

                                    <div class="form-group">
                                        <button type="submit" class="btn-purchase">
                                            <i class="fas fa-credit-card mr-2"></i>
                                            Complete Purchase
                                        </button>
                                    </div>

                                    <div class="text-center">
                                        <a href="{{ route('bundles.show', $bundle) }}" class="btn-back">
                                            <i class="fas fa-arrow-left"></i>
                                            Back to Bundle Details
                                        </a>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

@push('script')
<script>
    let appliedCoupon = null;
    let currentDiscount = 0;
    let basePrice = {{ $bundle->effective_price }};

    function applyCoupon() {
        const couponCode = document.getElementById('couponCode').value.trim().toUpperCase();
        const couponSuccess = document.getElementById('couponSuccess');
        const couponMessage = document.getElementById('couponMessage');
        const couponButton = document.querySelector('.coupon-button');

        if (!couponCode) {
            showCouponMessage('Please enter a coupon code', 'error');
            return;
        }

        // Show loading state
        couponButton.disabled = true;
        couponButton.textContent = 'Applying...';

        // Make AJAX request to validate and apply coupon
        fetch('{{ route("coupons.apply") }}', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
            },
            body: JSON.stringify({
                code: couponCode,
                amount: basePrice,
                payment_type: 'full'
            })
        })
        .then(response => {
            // Check if response is ok
            if (!response.ok) {
                if (response.status === 401) {
                    throw new Error('Please login to apply coupons.');
                } else if (response.status === 422) {
                    return response.json().then(data => {
                        throw new Error(data.message || 'Invalid coupon data.');
                    });
                } else if (response.status === 419) {
                    throw new Error('Session expired. Please refresh the page and try again.');
                } else {
                    throw new Error(`Server error (${response.status}). Please try again.`);
                }
            }
            return response.json();
        })
        .then(data => {
            if (data.success && data.data) {
                appliedCoupon = couponCode;
                currentDiscount = data.data.discount_amount || 0;

                const discountText = data.data.formatted_discount || 'Discount';
                showCouponMessage(`${discountText} applied successfully!`, 'success');
                document.getElementById('couponCode').disabled = true;
                couponButton.textContent = 'Applied';
                couponButton.disabled = true;

                updatePriceDisplay();
            } else {
                showCouponMessage(data.message || 'Failed to apply coupon.', 'error');
                couponButton.disabled = false;
                couponButton.textContent = 'Apply';
            }
        })
        .catch(error => {
            console.error('Coupon application error:', error);

            // Show the specific error message or a generic one
            showCouponMessage(error.message || 'Failed to apply coupon. Please try again.', 'error');

            couponButton.disabled = false;
            couponButton.textContent = 'Apply';
        });
    }

    function removeCoupon() {
        appliedCoupon = null;
        currentDiscount = 0;

        document.getElementById('couponCode').disabled = false;
        document.getElementById('couponCode').value = '';
        document.querySelector('.coupon-button').textContent = 'Apply';
        document.querySelector('.coupon-button').disabled = false;
        document.getElementById('couponSuccess').style.display = 'none';

        updatePriceDisplay();
    }

    function showCouponMessage(message, type) {
        const couponSuccess = document.getElementById('couponSuccess');
        const couponMessage = document.getElementById('couponMessage');

        if (!couponSuccess || !couponMessage) {
            console.error('Coupon message elements not found');
            return;
        }

        couponMessage.textContent = message || 'Unknown error';
        couponSuccess.style.display = 'flex';

        // Default to error color if type is undefined
        const messageType = type || 'error';
        couponSuccess.style.color = messageType === 'success' ? 'var(--success-color)' : 'var(--danger-color)';
    }

    function updatePriceDisplay() {
        // This would update the price display if needed
        // For now, we'll just log the discount
        console.log('Current discount:', currentDiscount);
    }

    // Allow Enter key to apply coupon
    document.getElementById('couponCode').addEventListener('keypress', function(e) {
        if (e.key === 'Enter') {
            applyCoupon();
        }
    });
</script>
@endpush

@endsection
