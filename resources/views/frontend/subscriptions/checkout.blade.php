@extends('frontend.master')

@section('content')
<div class="subscription-checkout-section">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-10">
                <div class="checkout-header text-center mb-5">
                    <h1>Complete Your <span>Subscription</span></h1>
                    <p class="lead">You're one step away from unlimited access to all courses</p>
                </div>

                <div class="row">
                    <!-- Plan Summary -->
                    <div class="col-lg-4 mb-4">
                        <div class="plan-summary-card">
                            <div class="card-header">
                                <h4>{{ $plan->name }}</h4>
                                @if($plan->is_featured)
                                    <span class="featured-badge">Most Popular</span>
                                @endif
                            </div>
                            
                            <div class="card-body">
                                <div class="pricing-display">
                                    <div class="current-price">{{ $plan->formatted_effective_price }}</div>
                                    @if($plan->has_discount)
                                        <div class="original-price">{{ $plan->formatted_price }}</div>
                                        <div class="savings">Save {{ $plan->discount_percentage }}%</div>
                                    @endif
                                </div>

                                <div class="plan-duration">
                                    <i class="fas fa-clock mr-2"></i>
                                    {{ $plan->duration_text }} Access
                                </div>

                                @if($plan->description)
                                    <p class="plan-description">{{ $plan->description }}</p>
                                @endif

                                @if($plan->features)
                                    <div class="features-included">
                                        <h6>What's Included:</h6>
                                        <ul class="features-list">
                                            @foreach($plan->features as $feature)
                                                <li>
                                                    <i class="fas fa-check"></i>
                                                    {{ $feature }}
                                                </li>
                                            @endforeach
                                        </ul>
                                    </div>
                                @endif
                            </div>
                        </div>
                    </div>

                    <!-- Checkout Form -->
                    <div class="col-lg-8">
                        <div class="checkout-form-card">
                            <div class="card-header">
                                <h4>Billing Information</h4>
                                <p class="mb-0">Please provide your details to complete the purchase</p>
                            </div>

                            <div class="card-body">
                                <form action="{{ route('subscriptions.purchase', $plan) }}" method="POST" id="checkoutForm">
                                    @csrf
                                    
                                    <div class="row">
                                        <div class="col-md-12 mb-3">
                                            <label for="name" class="form-label">Full Name <span class="required">*</span></label>
                                            <input type="text" 
                                                   class="form-control @error('name') is-invalid @enderror" 
                                                   id="name" 
                                                   name="name" 
                                                   value="{{ old('name', auth('student')->user()->name ?? '') }}" 
                                                   required>
                                            @error('name')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                        </div>
                                    </div>

                                    <div class="row">
                                        <div class="col-md-6 mb-3">
                                            <label for="email" class="form-label">Email Address <span class="required">*</span></label>
                                            <input type="email" 
                                                   class="form-control @error('email') is-invalid @enderror" 
                                                   id="email" 
                                                   name="email" 
                                                   value="{{ old('email', auth('student')->user()->email ?? '') }}" 
                                                   required>
                                            @error('email')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                        </div>
                                        
                                        <div class="col-md-6 mb-3">
                                            <label for="phone" class="form-label">Phone Number <span class="required">*</span></label>
                                            <input type="tel" 
                                                   class="form-control @error('phone') is-invalid @enderror" 
                                                   id="phone" 
                                                   name="phone" 
                                                   value="{{ old('phone', auth('student')->user()->phone ?? '') }}" 
                                                   required>
                                            @error('phone')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                        </div>
                                    </div>

                                    @guest('student')
                                        <!-- Account Information -->
                                        <div class="account-options mb-4">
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

                                    <div class="payment-summary">
                                        <h5>Payment Summary</h5>
                                        <div class="summary-row">
                                            <span>{{ $plan->name }}</span>
                                            <span>{{ $plan->formatted_price }}</span>
                                        </div>
                                        @if($plan->has_discount)
                                            <div class="summary-row discount">
                                                <span>Discount ({{ $plan->discount_percentage }}%)</span>
                                                <span>-৳{{ number_format($plan->price - $plan->effective_price, 0) }}</span>
                                            </div>
                                        @endif
                                        <div class="summary-row total">
                                            <span><strong>Total Amount</strong></span>
                                            <span><strong>{{ $plan->formatted_effective_price }}</strong></span>
                                        </div>
                                    </div>

                                    <div class="payment-methods">
                                        <h6>Payment Method</h6>
                                        <div class="payment-option selected">
                                            <i class="fas fa-credit-card mr-2"></i>
                                            <span>Secure Online Payment (SSL Commerz)</span>
                                        </div>
                                    </div>



                                    <button type="submit" class="btn btn-primary btn-lg btn-block checkout-btn">
                                        <i class="fas fa-lock mr-2"></i>
                                        Complete Purchase
                                    </button>

                                    <div class="security-note text-center mt-3">
                                        <i class="fas fa-shield-alt mr-1"></i>
                                        <small>Your payment is secured with 256-bit SSL encryption</small>
                                    </div>

                                    <div class="terms-note text-center mt-2">
                                        <small class="text-muted">
                                            By proceeding with payment, you agree to our
                                            <a href="{{ route('termsCondition') }}" target="_blank">Terms & Conditions</a>
                                            and <a href="{{ route('privacyPolicy') }}" target="_blank">Privacy Policy</a>
                                        </small>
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

@push('style')
<style>
.subscription-checkout-section {
    padding: 80px 0;
    background: linear-gradient(135deg, #f5f7fa 0%, #c3cfe2 100%);
    min-height: 100vh;
}

.checkout-header h1 {
    font-size: 2.5rem;
    font-weight: 700;
    color: #1c1d1f;
    margin-bottom: 1rem;
}

.checkout-header span {
    color: #9144ff;
}

.plan-summary-card, .checkout-form-card {
    background: rgba(255, 255, 255, 0.95);
    backdrop-filter: blur(10px);
    border: 1px solid rgba(255, 255, 255, 0.2);
    border-radius: 20px;
    box-shadow: 0 8px 32px rgba(0, 0, 0, 0.1);
    overflow: hidden;
}

.plan-summary-card .card-header {
    background: linear-gradient(45deg, #9144ff, #7c3aed);
    color: white;
    padding: 1.5rem;
    position: relative;
}

.featured-badge {
    position: absolute;
    top: 10px;
    right: 10px;
    background: rgba(255, 255, 255, 0.2);
    color: white;
    padding: 4px 12px;
    border-radius: 15px;
    font-size: 0.8rem;
    font-weight: 600;
}

.pricing-display {
    text-align: center;
    margin: 1.5rem 0;
}

.current-price {
    font-size: 2.5rem;
    font-weight: 700;
    color: #9144ff;
    line-height: 1;
}

.original-price {
    font-size: 1.2rem;
    color: #6c757d;
    text-decoration: line-through;
    margin-top: 5px;
}

.savings {
    background: rgba(220, 53, 69, 0.1);
    color: #dc3545;
    padding: 4px 12px;
    border-radius: 15px;
    font-size: 0.9rem;
    font-weight: 600;
    display: inline-block;
    margin-top: 8px;
}

.plan-duration {
    text-align: center;
    color: #6c757d;
    font-weight: 600;
    margin-bottom: 1rem;
}

.plan-description {
    color: #6c757d;
    font-size: 0.9rem;
    line-height: 1.5;
    margin-bottom: 1.5rem;
}

.features-included h6 {
    font-weight: 600;
    color: #495057;
    margin-bottom: 1rem;
}

.features-list {
    list-style: none;
    padding: 0;
    margin: 0;
}

.features-list li {
    display: flex;
    align-items: center;
    margin-bottom: 0.75rem;
    font-size: 0.9rem;
    color: #495057;
}

.features-list i {
    color: #28a745;
    margin-right: 12px;
    font-size: 0.8rem;
}

.checkout-form-card .card-header {
    background: #f8f9fa;
    border-bottom: 1px solid #dee2e6;
    padding: 1.5rem;
}

.form-label {
    font-weight: 600;
    color: #495057;
    margin-bottom: 0.5rem;
}

.required {
    color: #dc3545;
}

.form-control {
    border-radius: 10px;
    border: 1px solid #ced4da;
    padding: 0.75rem 1rem;
    transition: all 0.3s ease;
}

.form-control:focus {
    border-color: #9144ff;
    box-shadow: 0 0 0 0.2rem rgba(145, 68, 255, 0.25);
}

.payment-summary {
    background: #f8f9fa;
    border-radius: 15px;
    padding: 1.5rem;
    margin: 2rem 0;
}

.payment-summary h5 {
    font-weight: 600;
    color: #495057;
    margin-bottom: 1rem;
}

.summary-row {
    display: flex;
    justify-content: space-between;
    margin-bottom: 0.75rem;
    color: #6c757d;
}

.summary-row.discount {
    color: #28a745;
}

.summary-row.total {
    border-top: 1px solid #dee2e6;
    padding-top: 0.75rem;
    margin-top: 1rem;
    color: #495057;
    font-size: 1.1rem;
}

.payment-methods h6 {
    font-weight: 600;
    color: #495057;
    margin-bottom: 1rem;
}

.payment-option {
    border: 2px solid #e9ecef;
    border-radius: 10px;
    padding: 1rem;
    margin-bottom: 1rem;
    cursor: pointer;
    transition: all 0.3s ease;
}

.payment-option.selected {
    border-color: #9144ff;
    background: rgba(145, 68, 255, 0.05);
}

.payment-logos {
    margin-top: 0.5rem;
}

.payment-logo {
    height: 25px;
    margin-right: 10px;
    opacity: 0.7;
}

.checkout-btn {
    background: linear-gradient(45deg, #9144ff, #7c3aed);
    border: none;
    border-radius: 10px;
    padding: 1rem;
    font-weight: 600;
    transition: all 0.3s ease;
}

.checkout-btn:hover {
    background: linear-gradient(45deg, #7c3aed, #6d28d9);
    transform: translateY(-2px);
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
    color: #6b7280;
    font-size: 14px;
    line-height: 1.5;
    margin: 0;
}

.login-prompt {
    margin-top: 16px;
    padding-top: 16px;
    border-top: 1px solid rgba(145, 68, 255, 0.1);
}

.security-note {
    color: #6c757d;
    font-size: 0.9rem;
}

.account-options h6 {
    font-weight: 600;
    color: #495057;
    margin-bottom: 1rem;
}

.account-options .form-check {
    border: 2px solid #e9ecef;
    border-radius: 10px;
    padding: 1rem;
    margin-bottom: 1rem;
    transition: all 0.3s ease;
}

.account-options .form-check:hover {
    border-color: #9144ff;
    background: rgba(145, 68, 255, 0.02);
}

.account-options .form-check-input:checked + .form-check-label {
    color: #9144ff;
}

.account-options .form-check-input:checked {
    background-color: #9144ff;
    border-color: #9144ff;
}

.login-section {
    border: 2px solid #ffc107;
    border-radius: 10px;
    padding: 1rem;
    background: rgba(255, 193, 7, 0.05);
}

.terms-note {
    font-size: 0.8rem;
}

.terms-note a {
    color: #9144ff;
    text-decoration: none;
}

.terms-note a:hover {
    text-decoration: underline;
}

/* Account Options Styles */
.account-options {
    padding: 16px 0;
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
    accent-color: #9144ff;
    cursor: pointer;
}

.form-check-label {
    font-size: 14px;
    font-weight: 500;
    color: #374151;
    cursor: pointer;
}

.login-text {
    font-size: 14px;
    color: #6b7280;
    margin: 0;
}

.login-link {
    color: #9144ff;
    text-decoration: none;
    font-weight: 500;
}

.login-link:hover {
    color: #7c3aed;
    text-decoration: underline;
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
    color: #9144ff;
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
    border: 1px solid #e5e7eb;
    border-radius: 8px;
    font-size: 0.95rem;
    background: rgba(255, 255, 255, 0.8);
    backdrop-filter: blur(5px);
    transition: all 0.3s ease;
}

.coupon-input:focus {
    outline: none;
    border-color: #9144ff;
    box-shadow: 0 0 0 3px rgba(145, 68, 255, 0.1);
}

.coupon-button {
    padding: 12px 24px;
    background: linear-gradient(135deg, #9144ff, #7c3aed);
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
    color: #10b981;
    font-weight: 600;
}

.coupon-remove-btn {
    background: none;
    border: none;
    color: #6b7280;
    cursor: pointer;
    padding: 4px;
    border-radius: 4px;
    margin-left: auto;
    transition: all 0.2s ease;
}

.coupon-remove-btn:hover {
    color: #ef4444;
    background: rgba(239, 68, 68, 0.1);
}

@media (max-width: 768px) {
    .checkout-header h1 {
        font-size: 2rem;
    }

    .current-price {
        font-size: 2rem;
    }

    .plan-summary-card {
        margin-bottom: 2rem;
    }
}
</style>
@endpush

@push('script')
<script>
// Handle authentication tab switching
document.addEventListener('DOMContentLoaded', function() {
    const authTabs = document.querySelectorAll('.auth-tab');
    const signupForm = document.getElementById('signupForm');
    const loginForm = document.getElementById('loginForm');
    const checkoutForm = document.getElementById('checkoutForm');
    const submitBtn = checkoutForm ? checkoutForm.querySelector('.checkout-btn') : null;

    // Authentication tab switching
    authTabs.forEach(tab => {
        tab.addEventListener('click', function() {
            const targetTab = this.dataset.tab;

            // Update active tab
            authTabs.forEach(t => t.classList.remove('active'));
            this.classList.add('active');

            // Show/hide forms and submit button
            if (targetTab === 'login') {
                if (loginForm) loginForm.style.display = 'block';
                if (signupForm) signupForm.style.display = 'none';
                if (submitBtn) submitBtn.style.display = 'none';
            } else if (targetTab === 'signup') {
                if (signupForm) signupForm.style.display = 'block';
                if (loginForm) loginForm.style.display = 'none';
                if (submitBtn) submitBtn.style.display = 'block';
            }
        });
    });

    // Initial setup - show login form by default
    if (loginForm && signupForm && submitBtn) {
        loginForm.style.display = 'block';
        signupForm.style.display = 'none';
        submitBtn.style.display = 'none';
    }
});

document.getElementById('checkoutForm').addEventListener('submit', function(e) {
    // Show loading state
    const submitBtn = this.querySelector('.checkout-btn');
    const originalText = submitBtn.innerHTML;
    submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin mr-2"></i>Processing...';
    submitBtn.disabled = true;

    // Re-enable button after 10 seconds as fallback
    setTimeout(() => {
        submitBtn.innerHTML = originalText;
        submitBtn.disabled = false;
    }, 10000);
});

// Coupon functionality
let appliedCoupon = null;
let currentDiscount = 0;
let basePrice = {{ $plan->effective_price }};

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
    couponSuccess.style.color = messageType === 'success' ? '#10b981' : '#ef4444';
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
