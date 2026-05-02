@extends('frontend.master')

@section('title', $popup->thank_you_page_title ?? 'Thank You!')

@push('style')
<style>
    /* CSS Variables */
    :root {
        --primary-color: {{ $popup->thank_you_page_button_color ?? '#9144ff' }};
        --bg-color: {{ $popup->thank_you_page_background_color ?? '#ffffff' }};
        --text-color: {{ $popup->thank_you_page_text_color ?? '#333333' }};
    }

    /* Base Styles */
    * {
        box-sizing: border-box;
    }

    body {
        margin: 0;
        padding: 0;
        font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, "Helvetica Neue", Arial, sans-serif;
        background: #f8f9fa;
    }

    .thank-you-page {
        min-height: 100vh;
        display: flex;
        align-items: center;
        justify-content: center;
        padding: 20px;
        background: #f8f9fa;
        position: relative;
        overflow: hidden;
    }

    .thank-you-card {
        background: var(--bg-color);
        border-radius: 20px;
        box-shadow: 0 20px 60px rgba(0, 0, 0, 0.1);
        padding: 60px 40px;
        text-align: center;
        max-width: 500px;
        width: 100%;
        position: relative;
        overflow: hidden;
        animation: slideUp 0.8s ease-out;
    }

    .thank-you-card::before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        height: 5px;
        background: var(--primary-color);
    }

    .success-icon {
        width: 80px;
        height: 80px;
        background: var(--primary-color);
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        margin: 0 auto 30px;
        animation: bounceIn 1s ease-out 0.3s both;
    }

    .success-icon svg {
        width: 40px;
        height: 40px;
        color: white;
        stroke-width: 3;
    }

    .thank-you-title {
        font-size: 2.5rem;
        font-weight: 700;
        color: var(--text-color);
        margin: 0 0 15px 0;
        line-height: 1.2;
    }

    .thank-you-subtitle {
        font-size: 1.2rem;
        color: #6c757d;
        margin: 0 0 20px 0;
        font-weight: 400;
    }

    .thank-you-content {
        font-size: 1rem;
        color: var(--text-color);
        line-height: 1.6;
        margin: 0 0 40px 0;
    }

    .thank-you-content p {
        margin: 0 0 10px 0;
    }

    .thank-you-content p:last-child {
        margin-bottom: 0;
    }

    .thank-you-button {
        display: inline-block;
        background: var(--primary-color);
        color: white;
        text-decoration: none;
        padding: 15px 30px;
        border-radius: 50px;
        font-weight: 600;
        font-size: 1rem;
        transition: all 0.3s ease;
        box-shadow: 0 4px 15px rgba(145, 68, 255, 0.3);
        border: none;
        cursor: pointer;
        min-width: 200px;
        position: relative;
        overflow: hidden;
    }

    .thank-you-button::before {
        content: '';
        position: absolute;
        top: -2px;
        left: -2px;
        right: -2px;
        bottom: -2px;
        background: linear-gradient(45deg, #ff6b6b, #4ecdc4, #45b7d1, #96ceb4, #feca57, #ff9ff3, #54a0ff);
        border-radius: 50px;
        z-index: -1;
        animation: pulse-border 2s linear infinite;
        opacity: 0.8;
    }

    .thank-you-button::after {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        bottom: 0;
        background: var(--primary-color);
        border-radius: 50px;
        z-index: -1;
    }

    .thank-you-button:hover {
        transform: translateY(-2px);
        box-shadow: 0 8px 25px rgba(145, 68, 255, 0.4);
        color: white;
        text-decoration: none;
    }

    .thank-you-button:focus {
        outline: none;
        box-shadow: 0 0 0 3px rgba(145, 68, 255, 0.2);
    }

    /* Animations */
    @keyframes slideUp {
        from {
            opacity: 0;
            transform: translateY(50px);
        }
        to {
            opacity: 1;
            transform: translateY(0);
        }
    }

    @keyframes bounceIn {
        0% {
            opacity: 0;
            transform: scale(0.3);
        }
        50% {
            opacity: 1;
            transform: scale(1.05);
        }
        70% {
            transform: scale(0.9);
        }
        100% {
            opacity: 1;
            transform: scale(1);
        }
    }

    /* Pulse Border Animation */
    @keyframes pulse-border {
        0% {
            background-position: 0% 50%;
        }
        50% {
            background-position: 100% 50%;
        }
        100% {
            background-position: 0% 50%;
        }
    }

    /* Confetti Animation */
    @keyframes confetti-fall {
        0% {
            transform: translateY(-100vh) rotate(0deg);
            opacity: 1;
        }
        100% {
            transform: translateY(100vh) rotate(360deg);
            opacity: 0;
        }
    }

    /* Party Popper Throw Animation */
    @keyframes party-throw {
        0% {
            opacity: 0;
            transform: translateY(50px) translateX(-20px) rotate(-45deg) scale(0.5);
        }
        15% {
            opacity: 1;
            transform: translateY(-30px) translateX(10px) rotate(0deg) scale(1.2);
        }
        30% {
            opacity: 1;
            transform: translateY(-50px) translateX(20px) rotate(15deg) scale(1);
        }
        50% {
            opacity: 1;
            transform: translateY(-20px) translateX(30px) rotate(25deg) scale(0.9);
        }
        70% {
            opacity: 0.8;
            transform: translateY(10px) translateX(40px) rotate(30deg) scale(0.7);
        }
        85% {
            opacity: 0.4;
            transform: translateY(30px) translateX(50px) rotate(35deg) scale(0.5);
        }
        100% {
            opacity: 0;
            transform: translateY(80px) translateX(60px) rotate(45deg) scale(0.2);
        }
    }

    /* Party Poppers and Celebration Elements */
    .celebration {
        position: absolute;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        pointer-events: none;
        overflow: hidden;
    }

    .confetti {
        position: absolute;
        width: 10px;
        height: 10px;
        background: #ff6b6b;
        animation: confetti-fall 3s linear infinite;
    }

    .confetti:nth-child(1) { left: 10%; background: #ff6b6b; animation-delay: 0s; }
    .confetti:nth-child(2) { left: 20%; background: #4ecdc4; animation-delay: 0.5s; }
    .confetti:nth-child(3) { left: 30%; background: #45b7d1; animation-delay: 1s; }
    .confetti:nth-child(4) { left: 40%; background: #96ceb4; animation-delay: 1.5s; }
    .confetti:nth-child(5) { left: 50%; background: #feca57; animation-delay: 2s; }
    .confetti:nth-child(6) { left: 60%; background: #ff9ff3; animation-delay: 0.3s; }
    .confetti:nth-child(7) { left: 70%; background: #54a0ff; animation-delay: 0.8s; }
    .confetti:nth-child(8) { left: 80%; background: #5f27cd; animation-delay: 1.3s; }
    .confetti:nth-child(9) { left: 90%; background: #00d2d3; animation-delay: 1.8s; }
    .confetti:nth-child(10) { left: 15%; background: #ff3838; animation-delay: 2.3s; }
    .confetti:nth-child(11) { left: 25%; background: #2ed573; animation-delay: 0.7s; }
    .confetti:nth-child(12) { left: 35%; background: #ffa502; animation-delay: 1.2s; }
    .confetti:nth-child(13) { left: 45%; background: #3742fa; animation-delay: 1.7s; }
    .confetti:nth-child(14) { left: 55%; background: #2f3542; animation-delay: 2.2s; }
    .confetti:nth-child(15) { left: 65%; background: #ff4757; animation-delay: 0.4s; }

    .party-popper {
        position: absolute;
        font-size: 2.5rem;
        animation: party-throw 2.5s ease-out forwards;
        opacity: 0;
    }

    .party-popper:nth-child(16) { 
        top: 20%; 
        left: 10%; 
        animation-delay: 0.3s;
        transform: rotate(-15deg);
    }
    .party-popper:nth-child(17) { 
        top: 25%; 
        right: 10%; 
        animation-delay: 0.6s;
        transform: rotate(15deg);
    }
    .party-popper:nth-child(18) { 
        top: 30%; 
        left: 15%; 
        animation-delay: 0.9s;
        transform: rotate(-10deg);
    }
    .party-popper:nth-child(19) { 
        top: 35%; 
        right: 15%; 
        animation-delay: 1.2s;
        transform: rotate(10deg);
    }

    .floating-emoji {
        position: absolute;
        font-size: 1.5rem;
        animation: float-around 4s ease-in-out infinite;
    }

    .floating-emoji:nth-child(20) { top: 30%; left: 8%; animation-delay: 0s; }
    .floating-emoji:nth-child(21) { top: 40%; right: 8%; animation-delay: 1s; }
    .floating-emoji:nth-child(22) { top: 50%; left: 12%; animation-delay: 2s; }
    .floating-emoji:nth-child(23) { top: 60%; right: 12%; animation-delay: 3s; }
    .floating-emoji:nth-child(24) { top: 70%; left: 6%; animation-delay: 0.5s; }
    .floating-emoji:nth-child(25) { top: 80%; right: 6%; animation-delay: 1.5s; }

    /* Floating Emoji Animation */
    @keyframes float-around {
        0%, 100% {
            transform: translateY(0px) translateX(0px);
        }
        25% {
            transform: translateY(-15px) translateX(5px);
        }
        50% {
            transform: translateY(-10px) translateX(-5px);
        }
        75% {
            transform: translateY(-5px) translateX(3px);
        }
    }

    /* Responsive Design */
    @media (max-width: 768px) {
        .thank-you-page {
            padding: 15px;
        }

        .thank-you-card {
            padding: 40px 30px;
        }

        .thank-you-title {
            font-size: 2rem;
        }

        .thank-you-subtitle {
            font-size: 1.1rem;
        }

        .success-icon {
            width: 70px;
            height: 70px;
        }

        .success-icon svg {
            width: 35px;
            height: 35px;
        }
    }

    @media (max-width: 480px) {
        .thank-you-card {
            padding: 30px 20px;
        }

        .thank-you-title {
            font-size: 1.8rem;
        }

        .thank-you-button {
            width: 100%;
            padding: 12px 20px;
        }
    }

    /* Accessibility */
    @media (prefers-reduced-motion: reduce) {
        .thank-you-card,
        .success-icon {
            animation: none;
        }
    }
</style>
@endpush

@section('content')
<div class="thank-you-page">
    <!-- Celebration Elements -->
    <div class="celebration">
        <!-- Confetti -->
        <div class="confetti"></div>
        <div class="confetti"></div>
        <div class="confetti"></div>
        <div class="confetti"></div>
        <div class="confetti"></div>
        <div class="confetti"></div>
        <div class="confetti"></div>
        <div class="confetti"></div>
        <div class="confetti"></div>
        <div class="confetti"></div>
        <div class="confetti"></div>
        <div class="confetti"></div>
        <div class="confetti"></div>
        <div class="confetti"></div>
        <div class="confetti"></div>
        
        <!-- Party Poppers -->
        <div class="party-popper">🎉</div>
        <div class="party-popper">🎊</div>
        <div class="party-popper">🎉</div>
        <div class="party-popper">🎊</div>
        
        <!-- Floating Emojis -->
        <div class="floating-emoji">✨</div>
        <div class="floating-emoji">🌟</div>
        <div class="floating-emoji">💫</div>
        <div class="floating-emoji">⭐</div>
        <div class="floating-emoji">🎈</div>
        <div class="floating-emoji">🎁</div>
    </div>

    <div class="thank-you-card">
        <!-- Success Icon -->
        <div class="success-icon">
            <svg fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"></path>
            </svg>
        </div>

        <!-- Title -->
        <h1 class="thank-you-title">
            {{ $popup->thank_you_page_title ?? 'Thank You!' }}
        </h1>

        <!-- Subtitle -->
        @if($popup->thank_you_page_subtitle)
        <p class="thank-you-subtitle">
            {{ $popup->thank_you_page_subtitle }}
        </p>
        @endif

        <!-- Content -->
        <div class="thank-you-content">
            @if($popup->thank_you_page_content)
                {!! nl2br(e($popup->thank_you_page_content)) !!}
            @else
                <p>We've received your information and will get back to you shortly.</p>
                <p>Keep an eye on your inbox for updates from our team!</p>
            @endif
        </div>

        <!-- Action Button -->
        @if($popup->thank_you_page_button_text && $popup->thank_you_page_button_url)
        <a href="{{ $popup->thank_you_page_button_url }}" class="thank-you-button">
            {{ $popup->thank_you_page_button_text }}
        </a>
        @else
        <a href="{{ url('/') }}" class="thank-you-button">
            Continue Browsing
        </a>
        @endif
    </div>
</div>
@endsection

@push('script')
<script>
document.addEventListener('DOMContentLoaded', function() {
    // Scroll to top smoothly
    window.scrollTo({ top: 0, behavior: 'smooth' });
    
    // Auto-redirect functionality if enabled
    @if($popup->thank_you_page_button_url && ($popup->auto_redirect ?? false))
    setTimeout(function() {
        window.location.href = '{{ $popup->thank_you_page_button_url }}';
    }, 5000); // Redirect after 5 seconds
    @endif
});
</script>
@endpush