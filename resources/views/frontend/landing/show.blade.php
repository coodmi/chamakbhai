@extends('frontend.master')

@section('title', $page->display_title)

@push('style')
<style>
    :root {
        --primary-color: #9144ff;
        --primary-dark: #7c3aed;
        --primary-light: rgba(145, 68, 255, 0.1);
        --secondary-color: #0d1321;
        --success-color: #10b981;
        --warning-color: #f59e0b;
        --danger-color: #ef4444;
        --text-primary: #1f2937;
        --text-secondary: #6b7280;
        --text-muted: #9ca3af;
        --bg-primary: #ffffff;
        --bg-secondary: #f8fafc;
        --bg-accent: #f3f4f6;
        --bg-light: #fafbfc;
        --border-light: #e5e7eb;
        --border-medium: #d1d5db;
        --shadow-sm: 0 1px 2px 0 rgba(0, 0, 0, 0.05);
        --shadow-md: 0 4px 6px -1px rgba(0, 0, 0, 0.1), 0 2px 4px -1px rgba(0, 0, 0, 0.06);
        --shadow-lg: 0 10px 15px -3px rgba(0, 0, 0, 0.1), 0 4px 6px -2px rgba(0, 0, 0, 0.05);
        --shadow-xl: 0 20px 25px -5px rgba(0, 0, 0, 0.1), 0 10px 10px -5px rgba(0, 0, 0, 0.04);
        --gradient-primary: linear-gradient(135deg, #9144ff 0%, #7c3aed 100%);
        --gradient-secondary: linear-gradient(135deg, #0d1321 0%, #1a2332 100%);
        --gradient-success: linear-gradient(135deg, #10b981 0%, #059669 100%);
        --glass-bg: rgba(255, 255, 255, 0.95);
        --glass-border: rgba(255, 255, 255, 0.2);
    }

    * {
        box-sizing: border-box;
    }

    body {
        font-family: 'Inter', 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        line-height: 1.6;
        color: var(--text-primary);
        margin: 0;
        padding: 0;
        background: var(--bg-primary);
        scroll-behavior: smooth;
        overflow-x: hidden;
    }

    /* Professional Landing Page Layout */
    .landing-page {
        background: var(--bg-primary);
        margin-top: 80px;
        position: relative;
    }

    /* Main Layout Container - Following Course Details Pattern */
    .landing-page {
        margin-top: 48px;
        margin-bottom: 0;
    }

    @media(max-width: 991.98px) {
        .landing-page {
            margin: 0;
        }
    }

    .landing-container {
        /* Use Bootstrap container for proper responsive behavior */
        max-width: 1200px;
        margin: 0 auto;
        padding: 0 20px;
    }

    .main-content {
        /* Main content will use Bootstrap grid system */
    }

    .sidebar-card {
        position: sticky;
        top: 120px;
        padding: 0;
        height: fit-content;
    }

    /* Hide mobile lead form by default */
    .mobile-lead-form {
        display: none;
    }

    /* Align sidebar with thumbnail - use column padding for better alignment */
    @media (min-width: 992px) {
        .col-xl-4.col-lg-4 {
            padding-top: 48px; /* Align sidebar column with hero section padding */
        }

        .sidebar-card {
            margin-top: 0; /* Remove margin since we're using column padding */
        }

        /* Hide mobile lead form on desktop */
        .mobile-lead-form {
            display: none !important;
        }

        .hero-content {
            padding-right: 40px; /* Give more breathing room between content and sidebar */
        }
    }

    @media (max-width: 1024px) {
        .sidebar-card {
            position: static;
            margin-top: 40px;
        }

        /* Show mobile lead form on tablets */
        .mobile-lead-form {
            display: block;
        }
    }

    @media (max-width: 768px) {
        .sidebar-card {
            display: none !important;
        }

        /* Mobile lead form - will be shown separately */
        .mobile-lead-form {
            display: block;
            margin: 40px 0;
            padding: 24px;
            background: var(--bg-primary);
            border-radius: 20px;
            box-shadow: var(--shadow-lg);
            border: 1px solid var(--border-light);
        }

        .mobile-lead-form .lead-capture-title {
            font-size: 1.3rem;
        }

        .mobile-lead-form .lead-capture-subtitle {
            font-size: 0.9rem;
        }
    }

    /* Sticky Course Header - Redesigned */
    .sticky-course-header {
        position: fixed;
        top: 80px;
        left: 50%;
        transform: translateX(-50%);
        z-index: 999;
        background: rgba(255, 255, 255, 0.98);
        backdrop-filter: blur(20px);
        border: 1px solid rgba(0, 0, 0, 0.08);
        border-radius: 20px;
        padding: 12px 20px;
        box-shadow: 0 8px 32px rgba(0, 0, 0, 0.12);
        transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        display: none;
        width: 600px;
        max-width: calc(66.666667vw - 60px); /* Match left column width with proper calculation */
    }

    /* Position sticky header relative to container on larger screens */
    @media (min-width: 1200px) {
        .sticky-course-header {
            left: calc(50% - 300px); /* Center on left 2/3 of container */
            transform: translateX(-50%);
            width: 600px;
        }
    }

    @media (min-width: 1400px) {
        .sticky-course-header {
            left: calc(50% - 280px); /* Fine-tune for larger screens */
        }
    }

    .sticky-course-header.show {
        display: flex;
        align-items: center;
        gap: 16px;
        animation: slideDown 0.4s cubic-bezier(0.4, 0, 0.2, 1);
    }

    @keyframes slideDown {
        from {
            opacity: 0;
            transform: translateX(-50%) translateY(-20px);
        }
        to {
            opacity: 1;
            transform: translateX(-50%) translateY(0);
        }
    }

    .sticky-course-header.visible {
        display: flex;
        align-items: center;
        gap: 16px;
    }

    .sticky-course-thumb {
        width: 48px;
        height: 48px;
        border-radius: 16px;
        overflow: hidden;
        flex-shrink: 0;
        box-shadow: 0 4px 12px rgba(0, 0, 0, 0.15);
        border: 2px solid rgba(255, 255, 255, 0.8);
    }

    .sticky-course-thumb img {
        width: 100%;
        height: 100%;
        object-fit: cover;
    }

    .sticky-course-info {
        flex: 1;
        min-width: 0;
    }

    .sticky-course-info h3 {
        font-size: 1rem;
        font-weight: 700;
        color: #1a1a1a;
        margin: 0 0 2px 0;
        line-height: 1.3;
        white-space: nowrap;
        overflow: hidden;
        text-overflow: ellipsis;
    }

    .sticky-course-price {
        font-size: 0.8rem;
        color: #666;
        font-weight: 500;
        margin: 0;
        white-space: nowrap;
        overflow: hidden;
        text-overflow: ellipsis;
    }

    .sticky-cta-btn {
        background: linear-gradient(135deg, #9144ff, #7c3aed);
        color: white;
        border: none;
        border-radius: 16px;
        padding: 10px 18px;
        font-size: 0.85rem;
        font-weight: 600;
        cursor: pointer;
        transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        white-space: nowrap;
        flex-shrink: 0;
        box-shadow: 0 4px 12px rgba(145, 68, 255, 0.25);
    }

    .sticky-cta-btn:hover {
        transform: translateY(-2px);
        box-shadow: 0 8px 25px rgba(145, 68, 255, 0.4);
        background: linear-gradient(135deg, #8b3dff, #7c3aed);
    }

    .sticky-cta-btn:active {
        transform: translateY(0);
    }

    /* Hero Section - Professional Compact Design */
    .hero-section {
        background: var(--bg-primary);
        padding: 28px 0 40px 0;
        position: relative;
    }

    .hero-content {
        position: relative;
        z-index: 2;
        padding: 0 18px;
    }

    .hero-badge {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        background: var(--primary-light);
        color: var(--primary-color);
        padding: 4px 12px;
        border-radius: 50px;
        font-size: 11px;
        font-weight: 600;
        margin-bottom: 16px;
        border: 1px solid rgba(145, 68, 255, 0.2);
        text-transform: uppercase;
        letter-spacing: 0.5px;
    }

    .hero-title {
        font-size: clamp(1.5rem, 3.2vw, 2.2rem) !important;
        font-weight: 600;
        line-height: 1.4;
        margin-bottom: 18px;
        color: var(--text-primary);
        background: linear-gradient(135deg, var(--text-primary) 0%, var(--primary-color) 100%);
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
        background-clip: text;
        word-wrap: break-word;
        overflow-wrap: break-word;
        hyphens: auto;
        max-width: 95%;
    }

    .hero-subtitle {
        font-size: clamp(0.95rem, 2vw, 1.1rem);
        line-height: 1.5;
        margin-bottom: 24px;
        color: var(--text-secondary);
        max-width: 92%;
    }

    .hero-stats {
        display: flex;
        gap: 20px;
        margin: 24px 0;
        flex-wrap: wrap;
        justify-content: flex-start;
    }

    .hero-stat {
        text-align: center;
        padding: 12px 16px;
        background: var(--bg-light);
        border-radius: 10px;
        border: 1px solid var(--border-light);
        min-width: 100px;
        flex: 1;
        max-width: 160px;
    }

    .hero-stat-number {
        font-size: 1.6rem;
        font-weight: 600;
        display: block;
        margin-bottom: 3px;
        color: var(--primary-color);
    }

    .hero-stat-label {
        font-size: 11px;
        color: var(--text-muted);
        font-weight: 500;
    }

    /* Hero Highlights - Professional Compact */
    .hero-highlights {
        margin: 20px 0;
    }

    .highlight-item {
        display: flex;
        align-items: center;
        gap: 10px;
        margin-bottom: 10px;
        color: var(--text-primary);
        padding: 6px 0;
        font-size: 13px;
        line-height: 1.4;
    }

    .highlight-icon {
        width: 20px;
        height: 20px;
        background: var(--primary-color);
        color: white;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 10px;
        flex-shrink: 0;
        margin-top: 0;
    }

    .highlight-item span {
        font-size: 13px;
        line-height: 1.4;
        font-weight: 500;
    }

    /* Course Thumbnail - Professional Compact */
    .hero-image-section {
        position: relative;
        margin-bottom: 24px;
    }

    .course-thumbnail {
        position: relative;
        border-radius: 16px;
        overflow: hidden;
        box-shadow: var(--shadow-md);
        transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
        background: white;
        width: 100%;
        max-width: 100%;
        aspect-ratio: 16/9;
    }

    .course-thumbnail:hover {
        transform: translateY(-4px) scale(1.02);
        box-shadow: 0 25px 50px rgba(145, 68, 255, 0.25);
    }

    .course-thumbnail img {
        width: 100%;
        height: 100%;
        object-fit: cover;
        display: block;
    }

    .course-overlay {
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        bottom: 0;
        background: linear-gradient(135deg, rgba(0, 0, 0, 0.4) 0%, rgba(0, 0, 0, 0.7) 100%);
        display: flex;
        align-items: flex-end;
        padding: 24px;
        opacity: 0;
        transition: all 0.3s ease;
    }

    .course-thumbnail:hover .course-overlay {
        opacity: 1;
    }

    .course-info {
        color: white;
        width: 100%;
    }

    .course-badge {
        background: rgba(255, 255, 255, 0.25);
        backdrop-filter: blur(10px);
        padding: 8px 16px;
        border-radius: 25px;
        font-size: 12px;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 0.5px;
        display: inline-block;
        margin-bottom: 12px;
    }

    /* Instructor Styles */
    .instructor-avatar {
        width: 120px;
        height: 120px;
        margin: 0 auto;
        border-radius: 50%;
        overflow: hidden;
        border: 4px solid var(--primary-color);
        display: flex;
        align-items: center;
        justify-content: center;
    }

    .instructor-image {
        width: 100%;
        height: 100%;
        object-fit: cover;
    }

    .instructor-placeholder {
        width: 100%;
        height: 100%;
        background: var(--gradient-primary);
        color: white;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 2rem;
        font-weight: 700;
    }

    .instructor-designation {
        color: var(--primary-color);
        font-weight: 600;
        margin-bottom: 16px;
        font-size: 1rem;
    }

    /* FAQ Styles */
    .faq-accordion {
        max-width: 800px;
        margin: 0 auto;
    }

    .faq-item {
        background: var(--bg-primary);
        border-radius: 12px;
        margin-bottom: 16px;
        box-shadow: var(--shadow-sm);
        border: 1px solid var(--border-light);
        overflow: hidden;
    }

    .faq-question {
        padding: 20px 24px;
        cursor: pointer;
        transition: all 0.3s ease;
        background: var(--bg-primary);
    }

    .faq-question:hover {
        background: var(--bg-secondary);
    }

    .faq-question h6 {
        margin: 0;
        font-size: 1.1rem;
        font-weight: 600;
        color: var(--text-primary);
    }

    .faq-question i {
        color: var(--primary-color);
        transition: transform 0.3s ease;
        font-size: 14px;
    }

    .faq-question[aria-expanded="true"] i {
        transform: rotate(180deg);
    }

    .faq-answer {
        padding: 0 24px 20px 24px;
        background: var(--bg-secondary);
    }

    .faq-answer p {
        margin: 0;
        color: var(--text-secondary);
        line-height: 1.6;
    }

    /* Trust Indicators */
    .trust-indicators {
        margin-top: 40px;
    }

    .trust-item {
        color: white;
        opacity: 0.9;
        font-size: 14px;
        margin-bottom: 8px;
    }

    .trust-item i {
        font-size: 16px;
    }

    /* Hero Layout Alignment */
    .hero-section .row {
        align-items: flex-start;
    }

    .hero-section .col-lg-4 {
        position: relative;
    }

    /* Ensure parent containers don't interfere with sticky */
    .hero-section,
    .hero-section .container,
    .hero-section .row,
    .hero-section .col-lg-4,
    .hero-image-section {
        overflow: visible;
    }

    /* Additional sticky support */
    .hero-image-section {
        position: relative;
        z-index: 50;
    }

    /* Ensure sticky works on all browsers */
    .course-thumbnail {
        -webkit-position: sticky;
        -moz-position: sticky;
        -ms-position: sticky;
        -o-position: sticky;
    }



    /* Professional Lead Capture Form */
    .lead-capture-sidebar {
        background: var(--glass-bg);
        backdrop-filter: blur(20px);
        border: 1px solid var(--glass-border);
        border-radius: 24px;
        padding: 36px;
        box-shadow: var(--shadow-xl);
        height: fit-content;
        position: relative;
        overflow: hidden;
    }

    .lead-capture-sidebar::before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        height: 4px;
        background: var(--gradient-primary);
    }

    .lead-capture-header {
        text-align: center;
        margin-bottom: 28px;
    }

    .lead-capture-badge {
        background: var(--gradient-primary);
        color: white;
        padding: 8px 16px;
        border-radius: 25px;
        font-size: 12px;
        font-weight: 700;
        display: inline-block;
        margin-bottom: 16px;
        text-transform: uppercase;
        letter-spacing: 0.5px;
        animation: pulse 2s infinite;
    }

    @keyframes pulse {
        0%, 100% { transform: scale(1); }
        50% { transform: scale(1.05); }
    }

    .lead-capture-title {
        font-size: 1.25rem;
        font-weight: 700;
        color: var(--text-primary);
        margin-bottom: 8px;
        line-height: 1.3;
        word-wrap: break-word;
        overflow-wrap: break-word;
    }

    .lead-capture-subtitle {
        color: var(--text-secondary);
        font-size: 15px;
        margin: 0;
        line-height: 1.5;
    }

    /* Form Styling */
    .lead-form {
        margin-top: 24px;
    }

    .lead-form .form-group {
        margin-bottom: 24px;
    }

    .lead-form .form-label {
        font-size: 14px;
        font-weight: 600;
        color: var(--text-primary);
        margin-bottom: 8px;
        display: block;
    }

    .lead-form .form-control {
        width: 100%;
        border: 2px solid var(--border-light);
        border-radius: 16px;
        padding: 18px 20px;
        font-size: 15px;
        transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        background: var(--bg-primary);
        font-family: inherit;
        font-weight: 500;
    }

    .lead-form .form-control:focus {
        outline: none;
        border-color: var(--primary-color);
        background: var(--bg-primary);
        box-shadow: 0 0 0 4px var(--primary-light);
        transform: translateY(-1px);
    }

    .lead-form .form-control::placeholder {
        color: var(--text-muted);
        font-weight: 400;
    }

    .lead-btn {
        width: 100%;
        background: var(--gradient-primary);
        color: white;
        border: none;
        border-radius: 16px;
        padding: 18px 24px;
        font-size: 16px;
        font-weight: 700;
        cursor: pointer;
        transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 10px;
        margin-top: 12px;
        text-transform: none;
        letter-spacing: 0;
        position: relative;
        overflow: hidden;
    }

    .lead-btn::before {
        content: '';
        position: absolute;
        top: 0;
        left: -100%;
        width: 100%;
        height: 100%;
        background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.2), transparent);
        transition: left 0.5s;
    }

    .lead-btn:hover::before {
        left: 100%;
    }

    .lead-btn:hover {
        transform: translateY(-3px);
        box-shadow: 0 12px 35px rgba(145, 68, 255, 0.4);
    }

    .lead-btn:active {
        transform: translateY(-1px);
    }

    .lead-privacy {
        font-size: 13px;
        color: var(--text-muted);
        text-align: center;
        margin-top: 20px;
        line-height: 1.5;
        padding: 12px;
        background: var(--bg-light);
        border-radius: 12px;
        border: 1px solid var(--border-light);
    }

    /* Trust Indicators in Lead Form */
    .lead-trust-indicators {
        margin-top: 20px;
        padding-top: 20px;
        border-top: 1px solid var(--border-light);
    }

    .trust-indicator {
        display: flex;
        align-items: center;
        gap: 8px;
        margin-bottom: 8px;
        font-size: 13px;
        color: var(--text-secondary);
    }

    .trust-indicator i {
        color: var(--success-color);
        font-size: 14px;
    }

    /* Enhanced Form States */
    .form-group.focused .form-control {
        border-color: var(--primary-color);
        box-shadow: 0 0 0 4px var(--primary-light);
    }

    .form-group.filled .form-control {
        border-color: var(--success-color);
        background: rgba(16, 185, 129, 0.05);
    }

    /* Performance Optimizations */
    .course-thumbnail img,
    .instructor-image,
    .testimonial-avatar {
        will-change: transform;
    }

    .feature-card,
    .testimonial-card {
        will-change: transform, opacity;
    }

    /* Smooth transitions for all interactive elements */
    .lead-btn,
    .cta-btn-primary,
    .cta-btn-secondary,
    .feature-card,
    .testimonial-card,
    .faq-question {
        will-change: transform;
    }

    /* Professional Typography - Optimized for Long Titles */
    .hero-title {
        font-size: clamp(1.5rem, 3.2vw, 2.2rem);
        font-weight: 600;
        color: var(--text-primary);
        margin-bottom: 18px;
        line-height: 1.4;
        letter-spacing: -0.005em;
        word-wrap: break-word;
        overflow-wrap: break-word;
        hyphens: auto;
        max-width: 95%;
    }

    .hero-subtitle {
        font-size: clamp(0.95rem, 2vw, 1.1rem);
        color: var(--text-secondary);
        line-height: 1.5;
        margin-bottom: 24px;
        font-weight: 400;
        max-width: 92%;
    }

    .section-title {
        font-size: clamp(1.4rem, 3vw, 2rem);
        font-weight: 600;
        color: var(--text-primary);
        margin-bottom: 14px;
        line-height: 1.35;
        letter-spacing: -0.005em;
        word-wrap: break-word;
        overflow-wrap: break-word;
    }

    .section-subtitle {
        font-size: clamp(0.9rem, 1.8vw, 1rem);
        color: var(--text-secondary);
        line-height: 1.5;
        margin: 0;
        font-weight: 400;
        max-width: 85%;
        margin-left: auto;
        margin-right: auto;
    }

    /* Professional Star Rating System - Refined */
    .hero-rating-section {
        margin-top: 20px;
        margin-bottom: 24px;
    }

    .rating-display {
        display: flex;
        align-items: center;
        gap: 14px;
        flex-wrap: wrap;
    }

    .star-rating {
        display: flex;
        gap: 2px;
        align-items: center;
    }

    .star {
        font-size: 18px;
        line-height: 1;
        transition: all 0.2s ease;
        text-shadow: 0 1px 2px rgba(0, 0, 0, 0.1);
    }

    .star.filled {
        color: #FFD700;
        text-shadow: 0 1px 3px rgba(255, 215, 0, 0.4);
    }

    .star.half-filled {
        background: linear-gradient(90deg, #FFD700 50%, #E5E7EB 50%);
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
        background-clip: text;
    }

    .star.empty {
        color: #E5E7EB;
    }

    .rating-info {
        display: flex;
        align-items: center;
        gap: 8px;
        font-size: 15px;
    }

    .rating-number {
        font-weight: 700;
        color: var(--text-primary);
        font-size: 15px;
    }

    .rating-text {
        color: var(--text-secondary);
        font-weight: 500;
        font-size: 14px;
    }

    /* Course Thumbnail Enhanced */
    .course-thumbnail {
        position: relative;
        border-radius: 20px;
        overflow: hidden;
        box-shadow: var(--shadow-xl);
        margin-bottom: 40px;
        background: var(--bg-secondary);
        aspect-ratio: 16/9;
        min-height: 200px;
    }

    .course-thumbnail img {
        width: 100%;
        height: 100%;
        object-fit: cover;
        transition: transform 0.4s cubic-bezier(0.4, 0, 0.2, 1);
    }

    .course-thumbnail:hover img {
        transform: scale(1.05);
    }

    /* Content sections spacing - Compact */
    .content-section {
        padding: 60px 0;
        position: relative;
    }

    .content-section:nth-child(even) {
        background: var(--bg-light);
    }

    .section-header {
        text-align: center;
        margin-bottom: 48px;
        max-width: 900px;
        margin-left: auto;
        margin-right: auto;
        padding: 0 20px;
    }

    .section-badge {
        display: inline-block;
        background: var(--gradient-primary);
        color: white;
        padding: 10px 20px;
        border-radius: 25px;
        font-size: 13px;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 0.5px;
        margin-bottom: 20px;
        box-shadow: 0 4px 15px rgba(145, 68, 255, 0.3);
    }

    .section-title {
        font-size: 2.8rem;
        font-weight: 800;
        color: var(--text-primary);
        margin-bottom: 20px;
        line-height: 1.2;
    }

    .section-subtitle {
        font-size: 1.2rem;
        color: var(--text-secondary);
        line-height: 1.6;
        margin: 0;
        font-weight: 400;
    }

    /* Professional Feature Cards - Compact */
    .feature-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
        gap: 28px;
        margin-top: 48px;
        padding: 0 20px;
    }

    .feature-card {
        background: var(--bg-primary);
        border-radius: 16px;
        padding: 28px;
        text-align: center;
        box-shadow: var(--shadow-md);
        border: 1px solid var(--border-light);
        transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
        position: relative;
        overflow: hidden;
        height: 100%;
    }

    .feature-card::before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        height: 4px;
        background: var(--gradient-primary);
        transform: scaleX(0);
        transition: transform 0.4s ease;
    }

    .feature-card:hover {
        transform: translateY(-12px);
        box-shadow: 0 25px 50px rgba(145, 68, 255, 0.2);
    }

    .feature-card:hover::before {
        transform: scaleX(1);
    }

    .feature-icon {
        width: 56px;
        height: 56px;
        background: var(--gradient-primary);
        border-radius: 16px;
        display: flex;
        align-items: center;
        justify-content: center;
        margin: 0 auto 20px;
        font-size: 22px;
        color: white;
        transition: all 0.3s ease;
    }

    .feature-card:hover .feature-icon {
        transform: scale(1.1) rotate(5deg);
    }

    .feature-title {
        font-size: 1.15rem;
        font-weight: 700;
        color: var(--text-primary);
        margin-bottom: 12px;
        line-height: 1.3;
    }

    .feature-description {
        color: var(--text-secondary);
        line-height: 1.6;
        margin: 0;
        font-size: 14px;
    }

    /* Professional Testimonial Cards - Compact */
    .testimonial-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(320px, 1fr));
        gap: 24px;
        margin-top: 48px;
    }

    .testimonial-card {
        background: var(--bg-primary);
        border-radius: 16px;
        padding: 28px;
        box-shadow: var(--shadow-md);
        border: 1px solid var(--border-light);
        position: relative;
        transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
        height: 100%;
    }

    .testimonial-card:hover {
        transform: translateY(-8px);
        box-shadow: 0 20px 40px rgba(145, 68, 255, 0.15);
    }

    .testimonial-content {
        font-style: italic;
        color: var(--text-secondary);
        line-height: 1.6;
        margin-bottom: 24px;
        font-size: 1rem;
        position: relative;
    }

    .testimonial-content::before {
        content: '"';
        font-size: 4rem;
        color: var(--primary-light);
        position: absolute;
        top: -20px;
        left: -10px;
        font-family: serif;
    }

    .testimonial-author {
        display: flex;
        align-items: center;
        gap: 16px;
    }

    .testimonial-avatar {
        width: 48px;
        height: 48px;
        border-radius: 50%;
        background: var(--gradient-primary);
        display: flex;
        align-items: center;
        justify-content: center;
        color: white;
        font-weight: 700;
        font-size: 18px;
        border: 3px solid var(--bg-primary);
        box-shadow: var(--shadow-md);
    }

    .testimonial-info h4 {
        font-size: 1rem;
        font-weight: 700;
        color: var(--text-primary);
        margin: 0 0 4px 0;
    }

    .testimonial-info p {
        font-size: 13px;
        color: var(--text-muted);
        margin: 0;
        font-weight: 500;
    }

    .testimonial-rating {
        display: flex;
        gap: 2px;
        margin-bottom: 16px;
        align-items: center;
    }

    .testimonial-rating .star {
        color: #FFD700;
        font-size: 16px;
        text-shadow: 0 1px 2px rgba(255, 215, 0, 0.3);
    }

    /* Professional CTA Section - Compact */
    .cta-section {
        background: var(--gradient-primary);
        color: white;
        padding: 60px 0;
        text-align: center;
        position: relative;
        overflow: hidden;
        margin-top: 60px;
    }

    .cta-section::before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        bottom: 0;
        background: radial-gradient(circle at 30% 20%, rgba(255, 255, 255, 0.1) 0%, transparent 50%),
                    radial-gradient(circle at 70% 80%, rgba(255, 255, 255, 0.1) 0%, transparent 50%);
    }

    .cta-content {
        position: relative;
        z-index: 2;
        max-width: 700px;
        margin: 0 auto;
    }

    .cta-title {
        font-size: 2.4rem;
        font-weight: 700;
        margin-bottom: 16px;
        line-height: 1.2;
    }

    .cta-subtitle {
        font-size: 1.1rem;
        margin-bottom: 32px;
        opacity: 0.95;
        line-height: 1.5;
    }

    .cta-buttons {
        display: flex;
        gap: 16px;
        justify-content: center;
        flex-wrap: wrap;
    }

    .cta-btn-primary {
        background: white;
        color: var(--primary-color);
        padding: 18px 36px;
        border-radius: 16px;
        font-weight: 700;
        text-decoration: none;
        transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        display: inline-flex;
        align-items: center;
        gap: 10px;
        font-size: 16px;
        box-shadow: 0 8px 25px rgba(255, 255, 255, 0.2);
    }

    .cta-btn-primary:hover {
        transform: translateY(-3px);
        box-shadow: 0 12px 35px rgba(255, 255, 255, 0.3);
        text-decoration: none;
        color: var(--primary-color);
    }

    .cta-btn-secondary {
        background: transparent;
        color: white;
        padding: 18px 36px;
        border: 2px solid white;
        border-radius: 16px;
        font-weight: 700;
        text-decoration: none;
        transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        display: inline-flex;
        align-items: center;
        gap: 10px;
        font-size: 16px;
    }

    .cta-btn-secondary:hover {
        background: white;
        color: var(--primary-color);
        text-decoration: none;
        transform: translateY(-2px);
    }

    /* Professional Responsive Design - Compact */
    @media (max-width: 1200px) {
        .hero-title {
            font-size: 2.2rem;
        }

        .section-title {
            font-size: 2.2rem;
        }

        .hero-content {
            padding-right: 20px;
        }
    }

    @media (max-width: 992px) {
        .hero-section {
            padding: 32px 0;
        }

        .hero-title {
            font-size: 2rem;
        }

        .hero-stats {
            gap: 20px;
            justify-content: center;
        }

        .content-section {
            padding: 50px 0;
        }

        .feature-grid,
        .testimonial-grid {
            grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
            gap: 24px;
            padding: 0 16px;
        }

        .cta-section {
            padding: 60px 0;
        }

        .cta-title {
            font-size: 2.2rem;
        }

        .cta-buttons {
            flex-direction: column;
            align-items: center;
            gap: 16px;
        }

        .cta-btn-primary,
        .cta-btn-secondary {
            width: 100%;
            max-width: 300px;
        }
    }

    /* Enhanced Mobile Responsive Design - Professional */
    @media (max-width: 768px) {
        .hero-section {
            padding: 20px 0;
        }

        .hero-content {
            padding: 0 14px;
        }

        .hero-title {
            font-size: 1.4rem;
            line-height: 1.4;
            margin-bottom: 14px;
            word-wrap: break-word;
            overflow-wrap: break-word;
            hyphens: auto;
            max-width: 100%;
        }

        .hero-subtitle {
            font-size: 0.9rem;
            margin-bottom: 20px;
            line-height: 1.4;
            max-width: 100%;
        }

        .section-title {
            font-size: 1.3rem;
            line-height: 1.35;
            margin-bottom: 12px;
            word-wrap: break-word;
            overflow-wrap: break-word;
        }

        .section-subtitle {
            font-size: 0.85rem;
            line-height: 1.4;
        }

        .section-header {
            margin-bottom: 32px;
            padding: 0 14px;
        }

        /* Compact Mobile Thumbnail */
        .course-thumbnail {
            aspect-ratio: 16/10;
            min-height: 220px;
            margin-bottom: 20px;
            border-radius: 14px;
        }

        .hero-rating-section {
            margin: 16px 0 20px 0;
        }

        .rating-display {
            justify-content: center;
            text-align: center;
            gap: 10px;
        }

        .star {
            font-size: 16px;
        }

        .rating-number {
            font-size: 13px;
        }

        .rating-text {
            font-size: 11px;
        }

        .hero-highlights {
            margin: 16px 0;
        }

        .highlight-item {
            font-size: 12px;
            margin-bottom: 8px;
            padding: 4px 0;
        }

        .highlight-icon {
            width: 18px;
            height: 18px;
            font-size: 9px;
        }

        .mobile-lead-form {
            margin: 24px 14px;
            padding: 18px;
            border-radius: 14px;
        }

        .mobile-lead-form .lead-capture-title {
            font-size: 1rem;
            line-height: 1.3;
        }

        .mobile-lead-form .lead-capture-subtitle {
            font-size: 0.8rem;
            line-height: 1.4;
        }

        .content-section {
            padding: 36px 0;
        }

        .feature-grid,
        .testimonial-grid {
            grid-template-columns: 1fr;
            gap: 18px;
            padding: 0 14px;
        }

        .feature-card,
        .testimonial-card {
            padding: 20px;
            border-radius: 14px;
        }

        .feature-icon {
            width: 44px;
            height: 44px;
            font-size: 18px;
            margin-bottom: 14px;
        }

        .feature-title {
            font-size: 0.95rem;
            margin-bottom: 8px;
        }

        .feature-description {
            font-size: 12px;
        }

        .cta-section {
            padding: 40px 0;
        }

        .cta-title {
            font-size: 1.6rem;
            line-height: 1.3;
        }

        .cta-subtitle {
            font-size: 0.9rem;
            line-height: 1.4;
        }

        .hero-stats {
            gap: 14px;
            margin: 20px 0;
            justify-content: center;
        }

        .hero-stat {
            padding: 10px 8px;
            min-width: 90px;
            flex: 1;
            max-width: 120px;
        }

        .hero-stat-number {
            font-size: 1.3rem;
        }

        .hero-stat-label {
            font-size: 10px;
        }

        .hero-badge {
            font-size: 10px;
            padding: 3px 10px;
            margin-bottom: 12px;
        }

        .lead-form .form-control {
            padding: 12px 14px;
            font-size: 16px; /* Prevent zoom on iOS */
        }

        .testimonial-grid {
            gap: 16px;
        }

        .testimonial-content {
            font-size: 0.9rem;
        }
    }

    /* Tablet Optimizations - Compact */
    @media (min-width: 769px) and (max-width: 1024px) {
        .course-thumbnail {
            min-height: 280px;
        }

        .hero-title {
            font-size: 2.2rem;
        }

        .section-title {
            font-size: 2rem;
        }

        .hero-content {
            padding: 0 20px;
        }

        .section-header {
            padding: 0 20px;
        }
    }

    /* Professional Popup System Styles */
    .popup-overlay {
        position: fixed;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        background: rgba(0, 0, 0, 0.7);
        z-index: 9999;
        display: none;
        align-items: center;
        justify-content: center;
        backdrop-filter: blur(4px);
        -webkit-backdrop-filter: blur(4px);
    }

    .popup-overlay.active {
        display: flex;
    }

    .popup-container {
        background: white;
        border-radius: 20px;
        box-shadow: 0 25px 50px rgba(0, 0, 0, 0.3);
        max-width: 90vw;
        max-height: 90vh;
        overflow-y: auto;
        position: relative;
        animation: popupSlideIn 0.4s cubic-bezier(0.4, 0, 0.2, 1);
        transform-origin: center;
    }

    .popup-container.small {
        width: 400px;
        min-height: 300px;
    }

    .popup-container.medium {
        width: 500px;
        min-height: 400px;
    }

    .popup-container.large {
        width: 650px;
        min-height: 500px;
    }

    .popup-container.top {
        align-self: flex-start;
        margin-top: 5vh;
    }

    .popup-container.bottom {
        align-self: flex-end;
        margin-bottom: 5vh;
    }

    .popup-close {
        position: absolute;
        top: 15px;
        right: 20px;
        width: 35px;
        height: 35px;
        border: none;
        background: rgba(255, 255, 255, 0.9);
        border-radius: 50%;
        cursor: pointer;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 18px;
        color: #666;
        transition: all 0.3s ease;
        z-index: 10;
    }

    .popup-close:hover {
        background: #ff4757;
        color: white;
        transform: scale(1.1);
    }

    .popup-content {
        padding: 40px 35px;
        text-align: center;
    }

    .popup-title {
        font-size: 1.8rem;
        font-weight: 800;
        margin-bottom: 15px;
        line-height: 1.2;
    }

    .popup-message {
        font-size: 1.1rem;
        line-height: 1.6;
        margin-bottom: 30px;
        opacity: 0.9;
    }

    .popup-form {
        margin-top: 25px;
    }

    .popup-form-title {
        font-size: 1.4rem;
        font-weight: 700;
        margin-bottom: 10px;
    }

    .popup-form-subtitle {
        font-size: 0.95rem;
        opacity: 0.8;
        margin-bottom: 25px;
    }

    .popup-form .form-group {
        margin-bottom: 20px;
        text-align: left;
    }

    .popup-form .form-label {
        display: block;
        margin-bottom: 6px;
        font-weight: 600;
        font-size: 0.9rem;
    }

    .popup-form .form-control {
        width: 100%;
        padding: 12px 16px;
        border: 2px solid #e5e7eb;
        border-radius: 12px;
        font-size: 15px;
        transition: all 0.3s ease;
        outline: none;
    }

    .popup-form .form-control:focus {
        border-color: var(--primary-color);
        box-shadow: 0 0 0 3px rgba(145, 68, 255, 0.1);
    }

    .popup-submit-btn {
        width: 100%;
        padding: 16px;
        border: none;
        border-radius: 12px;
        font-size: 16px;
        font-weight: 700;
        color: white;
        cursor: pointer;
        transition: all 0.3s ease;
        margin-top: 10px;
    }

    .popup-submit-btn:hover {
        transform: translateY(-2px);
        box-shadow: 0 8px 25px rgba(0, 0, 0, 0.2);
    }

    .popup-success-message {
        background: #10b981;
        color: white;
        padding: 20px;
        border-radius: 12px;
        margin-top: 20px;
        font-weight: 600;
        display: none;
    }

    .popup-error-message {
        background: #ef4444;
        color: white;
        padding: 15px;
        border-radius: 12px;
        margin-top: 15px;
        font-size: 0.9rem;
        display: none;
    }

    @keyframes popupSlideIn {
        from {
            opacity: 0;
            transform: scale(0.8) translateY(-20px);
        }
        to {
            opacity: 1;
            transform: scale(1) translateY(0);
        }
    }

    @keyframes popupSlideOut {
        from {
            opacity: 1;
            transform: scale(1) translateY(0);
        }
        to {
            opacity: 0;
            transform: scale(0.8) translateY(20px);
        }
    }

    .popup-overlay.closing .popup-container {
        animation: popupSlideOut 0.3s cubic-bezier(0.4, 0, 0.2, 1);
    }

    /* Mobile Optimizations */
    @media (max-width: 768px) {
        .popup-container {
            width: 95vw !important;
            max-height: 85vh;
            margin: 0 10px;
        }

        .popup-content {
            padding: 30px 25px;
        }

        .popup-title {
            font-size: 1.5rem;
        }

        .popup-message {
            font-size: 1rem;
        }

        .popup-close {
            top: 10px;
            right: 15px;
        }
    }

    @media (max-width: 768px) {
        .sticky-course-header {
            display: none !important;
        }
    }

    /* Desktop-specific optimizations */
    @media (min-width: 1400px) {
        .hero-title {
            font-size: 3rem;
        }

        .section-title {
            font-size: 3rem;
        }
    }

    /* Utility Classes */
    .glass {
        background: var(--glass-bg);
        border: 1px solid var(--glass-border);
        backdrop-filter: blur(20px);
        -webkit-backdrop-filter: blur(20px);
        box-shadow: 0 8px 32px rgba(145, 68, 255, 0.08);
        border-radius: 20px;
        transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
    }

    .glass:hover {
        transform: translateY(-2px);
        box-shadow: 0 12px 40px rgba(145, 68, 255, 0.12);
    }

    .brand-color {
        color: var(--primary-color);
    }

    .brand-bg {
        background: var(--primary-color);
    }

    .brand-gradient {
        background: linear-gradient(135deg, var(--primary-color) 0%, var(--primary-dark) 100%);
    }



    /* Instructor Styles */
    .instructor-avatar {
        width: 120px;
        height: 120px;
        margin: 0 auto 20px auto;
        border-radius: 50%;
        overflow: hidden;
        border: 4px solid var(--primary-color);
        display: flex;
        align-items: center;
        justify-content: center;
        box-shadow: var(--shadow-lg);
    }

    .instructor-image {
        width: 100%;
        height: 100%;
        object-fit: cover;
    }

    .instructor-placeholder {
        width: 100%;
        height: 100%;
        background: var(--gradient-primary);
        color: white;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 2.5rem;
        font-weight: 800;
    }

    .instructor-designation {
        color: var(--primary-color);
        font-weight: 700;
        margin-bottom: 16px;
        font-size: 1rem;
        text-transform: uppercase;
        letter-spacing: 0.5px;
    }

    /* Professional FAQ Styles */
    .faq-accordion {
        max-width: 800px;
        margin: 0 auto;
    }

    .faq-item {
        background: var(--bg-primary);
        border-radius: 16px;
        margin-bottom: 16px;
        box-shadow: var(--shadow-sm);
        border: 1px solid var(--border-light);
        overflow: hidden;
        transition: all 0.3s ease;
    }

    .faq-item:hover {
        box-shadow: var(--shadow-md);
    }

    .faq-question {
        padding: 24px;
        cursor: pointer;
        transition: all 0.3s ease;
        background: var(--bg-primary);
    }

    .faq-question:hover {
        background: var(--bg-light);
    }

    .faq-question h6 {
        margin: 0;
        font-size: 1.1rem;
        font-weight: 700;
        color: var(--text-primary);
        line-height: 1.4;
    }

    .faq-question i {
        color: var(--primary-color);
        transition: transform 0.3s ease;
        font-size: 16px;
    }

    .faq-question[aria-expanded="true"] i {
        transform: rotate(180deg);
    }

    .faq-answer {
        padding: 0 24px 24px 24px;
        background: var(--bg-light);
    }

    .faq-answer p {
        margin: 0;
        color: var(--text-secondary);
        line-height: 1.7;
        font-size: 15px;
    }

    /* Trust Indicators */
    .trust-indicators {
        margin-top: 40px;
    }

    .trust-item {
        color: white;
        opacity: 0.95;
        font-size: 15px;
        margin-bottom: 8px;
        display: flex;
        align-items: center;
        gap: 8px;
    }

    .trust-item i {
        font-size: 18px;
    }



    /* Professional Mobile Bottom Navigation */
    .mobile-bottom-nav {
        display: none;
        position: fixed;
        bottom: 0;
        left: 0;
        right: 0;
        background: var(--glass-bg);
        backdrop-filter: blur(20px);
        border-top: 1px solid var(--glass-border);
        box-shadow: 0 -8px 32px rgba(0, 0, 0, 0.12);
        z-index: 1001;
        padding: 16px 20px;
        safe-area-inset-bottom: env(safe-area-inset-bottom);
    }

    .mobile-bottom-nav .nav-content {
        display: flex;
        align-items: center;
        justify-content: space-between;
        max-width: 100%;
        gap: 16px;
    }

    .mobile-bottom-nav .course-info {
        flex: 1;
        min-width: 0;
    }

    .mobile-bottom-nav .course-title {
        font-size: 0.95rem;
        font-weight: 700;
        color: var(--text-primary);
        margin: 0;
        line-height: 1.3;
        overflow: hidden;
        text-overflow: ellipsis;
        white-space: nowrap;
    }

    .mobile-bottom-nav .course-price {
        font-size: 0.85rem;
        color: var(--primary-color);
        margin: 2px 0 0 0;
        font-weight: 600;
    }

    .mobile-bottom-nav .cta-button {
        background: var(--gradient-primary);
        color: white;
        border: none;
        padding: 14px 24px;
        border-radius: 30px;
        font-weight: 700;
        font-size: 0.95rem;
        text-decoration: none;
        display: inline-flex;
        align-items: center;
        gap: 8px;
        transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        box-shadow: 0 6px 20px rgba(145, 68, 255, 0.4);
        white-space: nowrap;
        flex-shrink: 0;
    }

    .mobile-bottom-nav .cta-button:hover {
        transform: translateY(-2px);
        box-shadow: 0 8px 25px rgba(145, 68, 255, 0.5);
        color: white;
        text-decoration: none;
    }

    .mobile-bottom-nav .cta-button:active {
        transform: translateY(0);
        box-shadow: 0 6px 20px rgba(145, 68, 255, 0.4);
    }

    @media (max-width: 768px) {
        .mobile-bottom-nav {
            display: block;
        }

        body {
            padding-bottom: 85px;
        }

        .sticky-course-header {
            top: 70px;
            width: calc(100% - 28px);
            max-width: none;
            left: 50%;
            transform: translateX(-50%);
            margin: 0 14px;
            padding: 8px 12px;
        }

        .sticky-course-thumb {
            width: 36px;
            height: 36px;
        }

        .sticky-course-info h3 {
            font-size: 0.85rem;
        }

        .sticky-cta-btn {
            padding: 7px 12px;
            font-size: 0.75rem;
        }

        .hero-title {
            font-size: 1.4rem;
        }

        .section-title {
            font-size: 1.3rem;
        }

        .hero-stats {
            grid-template-columns: repeat(auto-fit, minmax(90px, 1fr));
            gap: 14px;
        }

        .hero-stat {
            padding: 10px;
        }

        .feature-grid,
        .testimonial-grid {
            grid-template-columns: 1fr;
            gap: 18px;
            padding: 0 14px;
        }

        .feature-card,
        .testimonial-card {
            padding: 20px;
        }

        .content-section {
            padding: 36px 0;
        }

        .cta-section {
            padding: 40px 0;
        }

        .cta-title {
            font-size: 1.6rem;
        }

        .lead-form .form-control {
            padding: 12px 14px;
            font-size: 16px; /* Prevent zoom on iOS */
        }

        .testimonial-grid {
            gap: 16px;
        }
    }
</style>
@endpush

@section('content')
<div class="landing-page">
    <!-- Sticky Course Header (appears on scroll) -->
    <div class="sticky-course-header" id="sticky-header">
        <div class="sticky-course-thumb">
            <img src="{{ $page->custom_thumbnail ?? $page->course->image }}" alt="{{ $page->course->title }}" loading="lazy">
        </div>
        <div class="sticky-course-info">
            <h3>{{ $page->display_title ?? $page->course->title }}</h3>
        </div>
    </div>

    <!-- Main Layout Container -->
    <div class="container">
        <div class="row">
            <!-- Main Content Column -->
            <div class="col-xl-8 col-lg-8">
                <!-- Hero Section -->
                <section class="hero-section">
                    <!-- Course Thumbnail -->
                    @if($page->custom_thumbnail || $page->course->image)
                    <div class="hero-image-section">
                        <div class="course-thumbnail">
                            <img src="{{ $page->custom_thumbnail ?? $page->course->image }}" alt="{{ $page->course->title }}" loading="lazy" decoding="async">
                            <div class="course-overlay">
                                <div class="course-info">
                                    <div class="course-badge">{{ $page->course->type ?? 'Professional Course' }}</div>
                                </div>
                            </div>
                        </div>
                    </div>
                    @endif

                    <div class="hero-content">
                        @if($page->hero_badge_text)
                        <div class="hero-badge">
                            <i class="fas fa-graduation-cap"></i>
                            {{ $page->hero_badge_text }}
                        </div>
                        @endif

                        <h1 class="hero-title">{{ $page->display_title ?? $page->course->title }}</h1>

                        @if($page->hero_subtitle)
                        <p class="hero-subtitle">{{ $page->hero_subtitle }}</p>
                        @else
                        <p class="hero-subtitle">{{ $page->display_description ?? strip_tags($page->course->description) }}</p>
                        @endif

                        @if($page->highlights && count($page->highlights) > 0)
                        <div class="hero-highlights">
                            @foreach($page->highlights as $highlight)
                            <div class="highlight-item">
                                <div class="highlight-icon">
                                    <i class="fas fa-check"></i>
                                </div>
                                <span>{{ $highlight }}</span>
                            </div>
                            @endforeach
                        </div>
                        @endif

                        @if($reviewCount > 0)
                        <div class="hero-rating-section">
                            <div class="rating-display">
                                <div class="star-rating">
                                    @for($i = 1; $i <= 5; $i++)
                                        @if($i <= floor($averageRating))
                                            <span class="star filled">★</span>
                                        @elseif($i == ceil($averageRating) && $averageRating - floor($averageRating) >= 0.5)
                                            <span class="star half-filled">★</span>
                                        @else
                                            <span class="star empty">☆</span>
                                        @endif
                                    @endfor
                                </div>
                                <div class="rating-info">
                                    <span class="rating-number">{{ number_format($averageRating, 1) }}</span>
                                    <span class="rating-text">({{ $reviewCount }} {{ $reviewCount == 1 ? 'review' : 'reviews' }})</span>
                                </div>
                            </div>
                        </div>
                        @endif
                    </div>
                </section>

                <!-- Mobile Lead Form (visible only on mobile) -->
                <div class="mobile-lead-form d-lg-none">
                    <div class="lead-capture-header">
                        <div class="lead-capture-badge">{{ $page->lead_form_badge ?? 'Limited Time Offer' }}</div>
                        <h3 class="lead-capture-title">{{ $page->lead_form_title ?? 'Get Course Details' }}</h3>
                        <p class="lead-capture-subtitle">{{ $page->lead_form_subtitle ?? 'Enter your details for personalized guidance' }}</p>
                    </div>

                    <form action="{{ route('landing.lead', $page->slug) }}" method="POST" class="lead-form">
                        @csrf
                        <div class="form-group">
                            <label class="form-label">Full Name *</label>
                            <input type="text" name="name" class="form-control" required value="{{ old('name') }}" placeholder="Enter your full name">
                        </div>

                        <div class="form-group">
                            <label class="form-label">Email Address *</label>
                            <input type="email" name="email" class="form-control" required value="{{ old('email') }}" placeholder="Enter your email address">
                        </div>

                        <div class="form-group">
                            <label class="form-label">WhatsApp Number *</label>
                            <input type="tel" name="whatsapp_number" class="form-control" required value="{{ old('whatsapp_number') }}" placeholder="Enter your WhatsApp number">
                        </div>

                        <button type="submit" class="lead-btn">
                            <i class="fas fa-rocket"></i>
                            {{ $page->lead_form_button_text ?? 'Get Started Now' }}
                        </button>

                        <p class="form-disclaimer">
                            By submitting, you consent to be contacted about this course for guidance.
                        </p>

                        <div class="trust-indicators">
                            <div class="trust-item">
                                <i class="fas fa-shield-alt"></i>
                                <span>100% Secure & Private</span>
                            </div>
                        </div>
                    </form>
                </div>

                <!-- Features Section -->
                <section class="content-section">
                    <div class="section-header">
                        <div class="section-badge">Why Choose Us</div>
                        <h2 class="section-title">
                            {{ $page->benefits_section_title ?? 'Transform Your Career with Expert-Led Training' }}
                        </h2>
                        <p class="section-subtitle">
                            {{ $page->benefits_section_subtitle ?? 'Join thousands of successful professionals who have transformed their careers with our comprehensive courses and expert guidance' }}
                        </p>
                    </div>

            <div class="feature-grid">
                @php
                    // Only use custom benefits from database if available
                    $benefits = [];
                    
                    // Get custom benefits if they exist
                    if ($page->benefits_content && count($page->benefits_content) > 0) {
                        $benefits = $page->benefits_content;
                    }
                @endphp

                @if(count($benefits) > 0)
                    @foreach(array_slice($benefits, 0, 6) as $benefit)
                    <div class="feature-card">
                        <div class="feature-icon">
                            <i class="{{ $benefit['icon'] ?? 'fas fa-star' }}"></i>
                        </div>
                        <h3 class="feature-title">{{ $benefit['title'] ?? 'Feature' }}</h3>
                        <p class="feature-description">{{ $benefit['description'] ?? 'Feature description' }}</p>
                    </div>
                    @endforeach
                @endif
                </div>
                </section>

                <!-- Testimonials Section -->
                <section class="content-section">
                    <div class="section-header">
                        <div class="section-badge">Success Stories</div>
                        <h2 class="section-title">
                            {{ $page->testimonials_section_title ?? 'What Our Students Say' }}
                        </h2>
                        <p class="section-subtitle">
                            {{ $page->testimonials_section_subtitle ?? 'Hear from thousands of successful graduates who have transformed their careers with our expert-led courses' }}
                        </p>
                    </div>

            <div class="testimonial-grid">
                @php
                    // Try to get custom testimonials from the landing page first
                    $testimonials = $page->custom_testimonials;

                    // If no custom testimonials, try to get course reviews
                    if (empty($testimonials) && $page->course->reviews->count() > 0) {
                        $testimonials = $page->course->reviews->take(3)->map(function($review) {
                            return [
                                'name' => $review->student_name ?? 'Student',
                                'designation' => 'Course Graduate',
                                'message' => $review->review_text ?? $review->comment ?? 'Great course!',
                                'rating' => $review->rating ?? 5,
                                'image' => null
                            ];
                        })->toArray();
                    }

                    // If still no testimonials, use defaults
                    if (empty($testimonials)) {
                        $testimonials = [
                            ['name' => 'Sarah Johnson', 'designation' => 'Software Engineer at Google', 'message' => 'This course completely transformed my career. The practical approach and expert guidance helped me land my dream job in just 3 months!', 'rating' => 5, 'image' => null],
                            ['name' => 'Michael Chen', 'designation' => 'Senior Data Analyst', 'message' => 'The instructors are amazing and the content is top-notch. I gained practical skills that I use every day in my job. Highly recommended!', 'rating' => 5, 'image' => null],
                            ['name' => 'Emily Rodriguez', 'designation' => 'Product Manager', 'message' => 'Best investment I made for my career. The course structure and support system are excellent. Worth every penny!', 'rating' => 5, 'image' => null]
                        ];
                    }
                @endphp

                    @foreach(array_slice($testimonials, 0, 3) as $testimonial)
                    <div class="testimonial-card">
                        <div class="testimonial-rating">
                            @for($i = 1; $i <= ($testimonial['rating'] ?? 5); $i++)
                                <span class="star">★</span>
                            @endfor
                        </div>
                        <p class="testimonial-content">
                            {{ $testimonial['message'] ?? 'This course completely transformed my career. The practical approach and expert guidance helped me land my dream job in just 3 months!' }}
                        </p>
                        <div class="testimonial-author">
                            <div class="testimonial-avatar">
                                {{ substr($testimonial['name'] ?? 'S', 0, 1) }}
                            </div>
                            <div class="testimonial-info">
                                <h4>{{ $testimonial['name'] ?? 'Student' }}</h4>
                                <p>{{ $testimonial['designation'] ?? 'Course Graduate' }}</p>
                            </div>
                        </div>
                    </div>
                    @endforeach
                </div>
                </section>

                <!-- Instructor Section -->
                @if($page->course->trainers && $page->course->trainers->count() > 0)
                <section class="content-section">
                    <div class="section-header">
                        <div class="section-badge">Expert Instructors</div>
                        <h2 class="section-title">
                            {{ $page->instructor_section_title ?? 'Meet Your Expert Instructors' }}
                        </h2>
                        <p class="section-subtitle">
                            {{ $page->instructor_section_subtitle ?? 'Learn from industry professionals with years of experience and proven expertise' }}
                        </p>
                    </div>

                    <div class="feature-grid">
                        @foreach($page->course->trainers->take(3) as $courseTrainer)
                        @php $instructor = $courseTrainer->trainer; @endphp
                        <div class="feature-card text-center">
                            <div class="instructor-avatar">
                                @if($instructor->image)
                                <img src="{{ $instructor->image }}" alt="{{ $instructor->name }}" class="instructor-image" loading="lazy" decoding="async">
                                @else
                                <div class="instructor-placeholder">
                                    {{ substr($instructor->name, 0, 1) }}
                                </div>
                                @endif
                            </div>
                            <h3 class="feature-title">{{ $instructor->name }}</h3>
                            <p class="instructor-designation">{{ $instructor->designation ?? 'Senior Instructor' }}</p>
                            <p class="feature-description">{{ $instructor->bio ?? 'Experienced professional with extensive industry knowledge and a passion for teaching.' }}</p>
                        </div>
                        @endforeach
                    </div>
                </section>
                @endif

                <!-- FAQ Section -->
                <section class="content-section">
                    <div class="section-header">
                        <div class="section-badge">FAQ</div>
                        <h2 class="section-title">
                            {{ $page->faq_section_title ?? 'Frequently Asked Questions' }}
                        </h2>
                        <p class="section-subtitle">
                            {{ $page->faq_section_subtitle ?? 'Get answers to the most common questions about our courses and learning platform' }}
                        </p>
                    </div>

                    <div class="row justify-content-center">
                        <div class="col-lg-8">
                            <div class="faq-accordion">
                        @php
                            // Use custom FAQs from database if available
                            $faqs = $page->custom_faqs;

                            // If no custom FAQs, use defaults
                            if (empty($faqs)) {
                                $faqs = [
                                    ['question' => 'How long do I have access to the course?', 'answer' => 'You get lifetime access to all course materials, including any future updates and new content additions.'],
                                    ['question' => 'Are there any prerequisites for this course?', 'answer' => 'No prior experience is required. Our courses are designed for beginners and include all necessary fundamentals.'],
                                    ['question' => 'Will I receive a certificate upon completion?', 'answer' => 'Yes, you will receive an industry-recognized certificate that you can add to your LinkedIn profile and resume.'],
                                    ['question' => 'What if I need help during the course?', 'answer' => 'You can get support through our community forum, direct instructor messaging, and live Q&A sessions.'],
                                    ['question' => 'Can I access the course on mobile devices?', 'answer' => 'Absolutely! Our platform is fully responsive and works seamlessly on all devices including smartphones and tablets.']
                                ];
                            }
                        @endphp

                        @foreach(array_slice($faqs, 0, 5) as $index => $faq)
                        @if(!empty($faq['question']) && !empty($faq['answer']))
                        <div class="faq-item">
                            <div class="faq-question" data-bs-toggle="collapse" data-bs-target="#faq-{{ $index }}" aria-expanded="{{ $index === 0 ? 'true' : 'false' }}">
                                <div class="d-flex justify-content-between align-items-center">
                                    <h6>{{ $faq['question'] }}</h6>
                                    <i class="fas fa-chevron-down"></i>
                                </div>
                            </div>
                            <div class="collapse {{ $index === 0 ? 'show' : '' }}" id="faq-{{ $index }}">
                                <div class="faq-answer">
                                    <p>{{ $faq['answer'] }}</p>
                                </div>
                            </div>
                        </div>
                        @endif
                            @endforeach
                        </div>
                    </div>
                </div>
                </section>
            </div>

            <!-- Sidebar -->
            <div class="col-xl-4 col-lg-4">
                <div class="sidebar-card">
                    <div id="lead-form" class="lead-capture-sidebar">
                        <div class="lead-capture-header">
                            <div class="lead-capture-badge">{{ $page->lead_form_badge ?? 'Limited Time Offer' }}</div>
                            <h3 class="lead-capture-title">{{ $page->lead_form_title ?? 'Get Course Details' }}</h3>
                            <p class="lead-capture-subtitle">{{ $page->lead_form_subtitle ?? 'Enter your details for personalized guidance' }}</p>
                        </div>

                        <form action="{{ route('landing.lead', $page->slug) }}" method="POST" class="lead-form">
                            @csrf
                            <div class="form-group">
                                <label class="form-label">Full Name *</label>
                                <input type="text" name="name" class="form-control" required value="{{ old('name') }}" placeholder="Enter your full name">
                            </div>

                            <div class="form-group">
                                <label class="form-label">Email Address *</label>
                                <input type="email" name="email" class="form-control" required value="{{ old('email') }}" placeholder="Enter your email address">
                            </div>

                            <div class="form-group">
                                <label class="form-label">WhatsApp Number *</label>
                                <input type="tel" name="whatsapp_number" class="form-control" required value="{{ old('whatsapp_number') }}" placeholder="Enter your WhatsApp number">
                            </div>

                            <button type="submit" class="lead-btn">
                                <i class="fas fa-rocket"></i>
                                {{ $page->cta_text ?? 'Get Started Now' }}
                            </button>

                            <div class="lead-privacy">
                                By submitting, you consent to be contacted about this course for guidance.
                            </div>

                            <div class="lead-trust-indicators">
                                <div class="trust-indicator">
                                    <i class="fas fa-shield-alt"></i>
                                    <span>100% Secure & Private</span>
                                </div>
                                <div class="trust-indicator">
                                    <i class="fas fa-clock"></i>
                                    <span>Instant Response Guaranteed</span>
                                </div>
                                <div class="trust-indicator">
                                    <i class="fas fa-users"></i>
                                    <span>Join 10,000+ Successful Students</span>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Full Width CTA Section -->
    <section class="cta-section">
        <div class="container">
            <div class="cta-content">
                <h2 class="cta-title">{{ $page->final_cta_title ?? 'Ready to Transform Your Career?' }}</h2>
                <p class="cta-subtitle">{{ $page->final_cta_subtitle ?? 'Join thousands of successful professionals who have already started their journey with us. Don\'t wait - your future starts today!' }}</p>
                <div class="cta-buttons">
                    <a href="#lead-form" class="cta-btn-primary" onclick="scrollToLeadForm(event);">
                        <i class="fas fa-rocket"></i>
                        {{ $page->final_cta_button_text ?? $page->cta_text ?? 'Get Started Now' }}
                    </a>
                    <a href="#features" class="cta-btn-secondary">
                        <i class="fas fa-info-circle"></i>
                        Learn More
                    </a>
                </div>

                <div class="trust-indicators">
                    <div class="row justify-content-center">
                        <div class="col-auto">
                            <div class="trust-item">
                                <i class="fas fa-shield-alt" style="color: #10b981;"></i>
                                <span>30-Day Money Back Guarantee</span>
                            </div>
                        </div>
                        <div class="col-auto">
                            <div class="trust-item">
                                <i class="fas fa-infinity" style="color: #10b981;"></i>
                                <span>Lifetime Access</span>
                            </div>
                        </div>
                        <div class="col-auto">
                            <div class="trust-item">
                                <i class="fas fa-certificate" style="color: #10b981;"></i>
                                <span>Certificate Included</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>



    <!-- Mobile Bottom Navigation -->
    <div class="mobile-bottom-nav">
        <div class="nav-content">
            <div class="course-info">
                <h6 class="course-title">{{ $page->mobile_bar_custom_text ?? $page->display_title ?? $page->course->title }}</h6>
                @if($page->mobile_bar_show_price && $page->course->price)
                <div class="course-price">
                    @php
                        $finalPrice = $page->course->discount_price
                            ? $page->course->price - ($page->course->price * $page->course->discount_price / 100)
                            : $page->course->price;

                        $priceText = $page->mobile_bar_price_format
                            ? str_replace('{price}', number_format($finalPrice), $page->mobile_bar_price_format)
                            : '৳' . number_format($finalPrice);
                    @endphp

                    @if($page->course->discount_price && !$page->mobile_bar_price_format)
                    <span style="text-decoration: line-through; margin-right: 8px;">৳{{ number_format($page->course->price) }}</span>
                    <span style="color: var(--primary-color); font-weight: 600;">{{ $priceText }}</span>
                    @else
                    <span style="color: var(--primary-color); font-weight: 600;">{{ $priceText }}</span>
                    @endif
                </div>
                @endif
            </div>
            <a href="#lead-form" class="cta-button" onclick="scrollToLeadForm(event)">
                <i class="fas fa-rocket"></i>
                {{ $page->mobile_bar_button_text ?? 'Get Started' }}
            </a>
        </div>
    </div>
</div>
@endsection

@push('script')
<script>
document.addEventListener('DOMContentLoaded', function() {
    // Popup System
    class PopupManager {
        constructor() {
            this.activePopups = [];
            this.shownPopups = JSON.parse(sessionStorage.getItem('shownPopups') || '[]');
            this.userShownPopups = JSON.parse(localStorage.getItem('userShownPopups') || '[]');
            this.scrollPercentage = 0;
            this.timeElapsed = 0;
            this.isInitialized = false;
            
            this.init();
        }

        init() {
            this.loadActivePopups();
            this.setupScrollTracking();
            this.setupTimeTracking();
            this.isInitialized = true;
        }

        async loadActivePopups() {
            try {
                const currentRoute = window.location.pathname;
                const response = await fetch(`/api/popups/active?route=${encodeURIComponent(currentRoute)}`);
                const data = await response.json();
                
                if (data.success && data.popups) {
                    this.activePopups = data.popups;
                    this.checkTriggers();
                }
            } catch (error) {
                console.error('Failed to load popups:', error);
            }
        }

        setupScrollTracking() {
            let ticking = false;
            
            window.addEventListener('scroll', () => {
                if (!ticking) {
                    requestAnimationFrame(() => {
                        this.updateScrollPercentage();
                        this.checkTriggers();
                        ticking = false;
                    });
                    ticking = true;
                }
            });
        }

        setupTimeTracking() {
            setInterval(() => {
                this.timeElapsed += 1000;
                this.checkTriggers();
            }, 1000);
        }

        updateScrollPercentage() {
            const scrollTop = window.pageYOffset;
            const docHeight = document.documentElement.scrollHeight - window.innerHeight;
            this.scrollPercentage = Math.round((scrollTop / docHeight) * 100);
        }

        checkTriggers() {
            if (!this.isInitialized) return;
            
            this.activePopups.forEach(popup => {
                if (this.shouldShowPopup(popup)) {
                    this.showPopup(popup);
                }
            });
        }

        shouldShowPopup(popup) {
            // Check if already shown based on frequency
            if (popup.displayFrequency === 'once_per_session' && this.shownPopups.includes(popup.id)) {
                return false;
            }
            
            if (popup.displayFrequency === 'once_per_user' && this.userShownPopups.includes(popup.id)) {
                return false;
            }

            // Check triggers
            let timeTriggered = false;
            let scrollTriggered = false;

            if (popup.triggerType === 'time' || popup.triggerType === 'both') {
                timeTriggered = this.timeElapsed >= popup.triggerTime;
            }

            if (popup.triggerType === 'scroll' || popup.triggerType === 'both') {
                scrollTriggered = this.scrollPercentage >= popup.scrollPercentage;
            }

            // Determine if should trigger based on type
            if (popup.triggerType === 'time') {
                return timeTriggered;
            } else if (popup.triggerType === 'scroll') {
                return scrollTriggered;
            } else if (popup.triggerType === 'both') {
                return timeTriggered || scrollTriggered; // OR condition
            }

            return false;
        }

        showPopup(popup) {
            if (document.getElementById(`popup-${popup.id}`)) {
                return; // Already showing
            }

            const popupElement = this.createPopupElement(popup);
            document.body.appendChild(popupElement);
            
            // Show with animation
            requestAnimationFrame(() => {
                popupElement.classList.add('active');
            });

            // Track view
            this.trackView(popup.id);
            
            // Mark as shown
            this.markAsShown(popup);
            
            // Auto close if specified
            if (popup.displayDuration) {
                setTimeout(() => {
                    this.closePopup(popup.id);
                }, popup.displayDuration * 1000);
            }
        }

        createPopupElement(popup) {
            const overlay = document.createElement('div');
            overlay.className = 'popup-overlay';
            overlay.id = `popup-${popup.id}`;
            
            if (popup.overlayClickable) {
                overlay.addEventListener('click', (e) => {
                    if (e.target === overlay) {
                        this.closePopup(popup.id);
                    }
                });
            }

            const container = document.createElement('div');
            container.className = `popup-container ${popup.popupSize} ${popup.popupPosition}`;
            container.style.backgroundColor = popup.backgroundColor;
            container.style.color = popup.textColor;

            let html = '';
            
            if (popup.showCloseButton) {
                html += `<button class="popup-close" onclick="popupManager.closePopup(${popup.id})">×</button>`;
            }

            html += '<div class="popup-content">';
            
            if (popup.title) {
                html += `<h3 class="popup-title" style="color: ${popup.textColor}">${popup.title}</h3>`;
            }
            
            if (popup.content) {
                html += `<div class="popup-message" style="color: ${popup.textColor}">${popup.content}</div>`;
            }

            if (popup.includeLeadForm) {
                html += this.createFormHTML(popup);
            }

            html += '</div>';
            
            container.innerHTML = html;
            overlay.appendChild(container);

            // Setup form if included
            if (popup.includeLeadForm) {
                this.setupForm(overlay, popup);
            }

            return overlay;
        }

        createFormHTML(popup) {
            return `
                <div class="popup-form">
                    ${popup.formTitle ? `<h4 class="popup-form-title">${popup.formTitle}</h4>` : ''}
                    ${popup.formSubtitle ? `<p class="popup-form-subtitle">${popup.formSubtitle}</p>` : ''}
                    
                    <form class="popup-lead-form" data-popup-id="${popup.id}">
                        <div class="form-group">
                            <label class="form-label">Full Name *</label>
                            <input type="text" name="name" class="form-control" required placeholder="Enter your full name">
                        </div>
                        
                        <div class="form-group">
                            <label class="form-label">Email Address *</label>
                            <input type="email" name="email" class="form-control" required placeholder="Enter your email">
                        </div>
                        
                        <div class="form-group">
                            <label class="form-label">WhatsApp Number *</label>
                            <input type="tel" name="whatsapp_number" class="form-control" required placeholder="Enter your WhatsApp number">
                        </div>
                        
                        <div class="form-group">
                            <label class="form-label">Message (Optional)</label>
                            <textarea name="message" class="form-control" rows="3" placeholder="Tell us about your goals..."></textarea>
                        </div>
                        
                        <button type="submit" class="popup-submit-btn" style="background-color: ${popup.buttonColor}">
                            ${popup.buttonText || 'Get Started'}
                        </button>
                        
                        <div class="popup-success-message"></div>
                        <div class="popup-error-message"></div>
                    </form>
                </div>
            `;
        }

        setupForm(popupElement, popup) {
            const form = popupElement.querySelector('.popup-lead-form');
            const submitBtn = form.querySelector('.popup-submit-btn');
            const successMsg = form.querySelector('.popup-success-message');
            const errorMsg = form.querySelector('.popup-error-message');

            form.addEventListener('submit', async (e) => {
                e.preventDefault();
                
                const formData = new FormData(form);
                const data = Object.fromEntries(formData);
                
                // Add page context data for GA4 tracking
                data.page_title = document.title;
                data.current_url = window.location.href;
                data.utm_source = new URLSearchParams(window.location.search).get('utm_source');
                data.utm_medium = new URLSearchParams(window.location.search).get('utm_medium');
                data.utm_campaign = new URLSearchParams(window.location.search).get('utm_campaign');
                data.utm_term = new URLSearchParams(window.location.search).get('utm_term');
                data.utm_content = new URLSearchParams(window.location.search).get('utm_content');
                
                // Show loading
                const originalText = submitBtn.textContent;
                submitBtn.innerHTML = 'Submitting...';
                submitBtn.disabled = true;
                
                try {
                    const response = await fetch(`/api/popups/${popup.id}/submit`, {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
                        },
                        body: JSON.stringify(data)
                    });
                    
                    const result = await response.json();
                    
                    if (result.success) {
                        // Send GA4 event to GTM if data is provided
                        if (result.ga4_event && typeof dataLayer !== 'undefined') {
                            dataLayer.push(result.ga4_event);
                            console.log('GA4 popup form submission event sent:', result.ga4_event);
                        }
                        
                        if (result.redirect_url) {
                            // Redirect to thank you page
                            window.location.href = result.redirect_url;
                        } else {
                            // Show success message in popup
                            successMsg.textContent = result.message || popup.successMessage;
                            successMsg.style.display = 'block';
                            form.style.display = 'none';
                            
                            // Auto close after success
                            setTimeout(() => {
                                this.closePopup(popup.id);
                            }, 3000);
                        }
                    } else {
                        errorMsg.textContent = result.message || 'Something went wrong. Please try again.';
                        errorMsg.style.display = 'block';
                    }
                } catch (error) {
                    errorMsg.textContent = 'Network error. Please check your connection and try again.';
                    errorMsg.style.display = 'block';
                } finally {
                    submitBtn.innerHTML = originalText;
                    submitBtn.disabled = false;
                }
            });
        }

        closePopup(popupId) {
            const popup = document.getElementById(`popup-${popupId}`);
            if (popup) {
                popup.classList.add('closing');
                setTimeout(() => {
                    popup.remove();
                }, 300);
            }
        }

        async trackView(popupId) {
            try {
                await fetch(`/api/popups/${popupId}/view`, {
                    method: 'POST',
                    headers: {
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
                    }
                });
            } catch (error) {
                console.error('Failed to track view:', error);
            }
        }

        markAsShown(popup) {
            if (popup.displayFrequency === 'once_per_session') {
                this.shownPopups.push(popup.id);
                sessionStorage.setItem('shownPopups', JSON.stringify(this.shownPopups));
            } else if (popup.displayFrequency === 'once_per_user') {
                this.userShownPopups.push(popup.id);
                localStorage.setItem('userShownPopups', JSON.stringify(this.userShownPopups));
            }
        }
    }

    // Initialize popup manager
    window.popupManager = new PopupManager();

    // Existing landing page JavaScript...
    // Sticky Course Header Functionality
    const stickyHeader = document.getElementById('sticky-header');
    const heroSection = document.querySelector('.hero-section');
    const courseThumbnail = document.querySelector('.course-thumbnail');

    if (stickyHeader && heroSection && courseThumbnail) {
        const observer = new IntersectionObserver((entries) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    stickyHeader.classList.remove('visible');
                } else {
                    stickyHeader.classList.add('visible');
                }
            });
        }, {
            threshold: 0.1,
            rootMargin: '-100px 0px 0px 0px'
        });

        observer.observe(courseThumbnail);
    }

    // Enhanced Form Validation and AJAX Submission
    const leadForms = document.querySelectorAll('.lead-form');
    leadForms.forEach(leadForm => {
        if (leadForm) {
            leadForm.addEventListener('submit', async function(e) {
                e.preventDefault(); // Always prevent default to handle via AJAX
                
                const submitBtn = this.querySelector('.lead-btn');
                const originalText = submitBtn.innerHTML;

                // Show loading state
                submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Submitting...';
                submitBtn.disabled = true;

                try {
                    const formData = new FormData(this);
                    const data = Object.fromEntries(formData);
                    
                    // Add page context data for GA4 tracking
                    data.page_title = document.title;
                    data.current_url = window.location.href;
                    data.utm_source = new URLSearchParams(window.location.search).get('utm_source');
                    data.utm_medium = new URLSearchParams(window.location.search).get('utm_medium');
                    data.utm_campaign = new URLSearchParams(window.location.search).get('utm_campaign');
                    data.utm_term = new URLSearchParams(window.location.search).get('utm_term');
                    data.utm_content = new URLSearchParams(window.location.search).get('utm_content');
                    
                    const response = await fetch(this.action, {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                            'X-Requested-With': 'XMLHttpRequest'
                        },
                        body: JSON.stringify(data)
                    });
                    
                    const result = await response.json();
                    
                    if (result.success) {
                        // Send GA4 event to GTM if data is provided
                        if (result.ga4_event && typeof dataLayer !== 'undefined') {
                            dataLayer.push(result.ga4_event);
                            console.log('GA4 landing lead form submission event sent:', result.ga4_event);
                        }
                        
                        // Fallback client-side tracking if server-side GA4 data not available
                        if (!result.ga4_event && typeof gtag !== 'undefined') {
                            gtag('event', 'landing_lead_form_submission', {
                                'landing_page_slug': window.location.pathname.split('/').pop(),
                                'form_source': 'landing_page',
                                'page_url': window.location.href,
                                'page_title': document.title
                            });
                        }
                        
                        if (result.redirect_url) {
                            // Redirect to thank you page
                            window.location.href = result.redirect_url;
                        } else {
                            // Show success message
                            alert(result.message || 'Thank you! We will contact you shortly.');
                            this.reset(); // Reset form
                        }
                    } else {
                        alert(result.message || 'An error occurred. Please try again.');
                    }
                } catch (error) {
                    console.error('Form submission error:', error);
                    alert('An error occurred. Please try again.');
                } finally {
                    // Re-enable submit button
                    submitBtn.innerHTML = originalText;
                    submitBtn.disabled = false;
                }
            });
        }
    });

    // Real-time validation for all lead forms
    const allFormInputs = document.querySelectorAll('.lead-form input[required]');
    allFormInputs.forEach(input => {
        input.addEventListener('blur', function() {
            if (this.value.trim() === '') {
                this.style.borderColor = 'var(--danger-color)';
            } else {
                this.style.borderColor = 'var(--success-color)';
            }
        });
    });

    // Enhanced Smooth Scrolling
    document.querySelectorAll('a[href^="#"]').forEach(anchor => {
        anchor.addEventListener('click', function (e) {
            e.preventDefault();
            const targetId = this.getAttribute('href').substring(1);
            const targetElement = document.getElementById(targetId);

            if (targetElement) {
                const offset = window.innerWidth <= 768 ? 80 : 120;
                const elementPosition = targetElement.offsetTop - offset;

                window.scrollTo({
                    top: elementPosition,
                    behavior: 'smooth'
                });
            }
        });
    });

    // Enhanced Feature Card Animations
    const observerOptions = {
        threshold: 0.1,
        rootMargin: '0px 0px -50px 0px'
    };

    const cardObserver = new IntersectionObserver((entries) => {
        entries.forEach(entry => {
            if (entry.isIntersecting) {
                entry.target.style.opacity = '1';
                entry.target.style.transform = 'translateY(0)';
            }
        });
    }, observerOptions);

    // Animate cards on scroll
    document.querySelectorAll('.feature-card, .testimonial-card').forEach(card => {
        card.style.opacity = '0';
        card.style.transform = 'translateY(30px)';
        card.style.transition = 'all 0.6s cubic-bezier(0.4, 0, 0.2, 1)';
        cardObserver.observe(card);
    });

    // Enhanced FAQ Accordion
    const faqQuestions = document.querySelectorAll('.faq-question');
    faqQuestions.forEach(question => {
        question.addEventListener('click', function() {
            const icon = this.querySelector('i');
            const targetId = this.getAttribute('data-bs-target');
            const targetElement = document.querySelector(targetId);

            if (targetElement) {
                const isExpanded = targetElement.classList.contains('show');

                // Close all other FAQs
                faqQuestions.forEach(otherQuestion => {
                    if (otherQuestion !== this) {
                        const otherIcon = otherQuestion.querySelector('i');
                        const otherTargetId = otherQuestion.getAttribute('data-bs-target');
                        const otherTargetElement = document.querySelector(otherTargetId);

                        if (otherTargetElement && otherTargetElement.classList.contains('show')) {
                            otherIcon.style.transform = 'rotate(0deg)';
                        }
                    }
                });

                // Toggle current FAQ
                if (isExpanded) {
                    icon.style.transform = 'rotate(0deg)';
                } else {
                    icon.style.transform = 'rotate(180deg)';
                }
            }
        });
    });

    // Performance-optimized Scroll Effects
    let ticking = false;

    function updateScrollEffects() {
        const scrolled = window.pageYOffset;
        const heroSection = document.querySelector('.hero-section');

        // Subtle parallax for desktop only
        if (heroSection && window.innerWidth > 768) {
            heroSection.style.transform = `translateY(${scrolled * 0.05}px)`;
        }

        // Update sticky header visibility
        const courseThumbnail = document.querySelector('.course-thumbnail');
        const stickyHeader = document.getElementById('sticky-header');

        if (courseThumbnail && stickyHeader) {
            const thumbnailRect = courseThumbnail.getBoundingClientRect();
            if (thumbnailRect.bottom < 100) {
                stickyHeader.classList.add('visible');
            } else {
                stickyHeader.classList.remove('visible');
            }
        }

        ticking = false;
    }

    window.addEventListener('scroll', function() {
        if (!ticking) {
            requestAnimationFrame(updateScrollEffects);
            ticking = true;
        }
    });

    // Auto-focus enhancement for mobile
    if (window.innerWidth <= 1024) {
        const firstInput = document.querySelector('.lead-form input[type="text"]');
        if (firstInput) {
            firstInput.addEventListener('focus', function() {
                setTimeout(() => {
                    this.scrollIntoView({ behavior: 'smooth', block: 'center' });
                }, 300);
            });
        }
    }

    // Preload critical images
    const criticalImages = document.querySelectorAll('img[loading="lazy"]');
    if ('IntersectionObserver' in window) {
        const imageObserver = new IntersectionObserver((entries) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    const img = entry.target;
                    img.src = img.dataset.src || img.src;
                    img.classList.remove('lazy');
                    imageObserver.unobserve(img);
                }
            });
        });

        criticalImages.forEach(img => imageObserver.observe(img));
    }

    // Enhanced form UX
    const formInputs = document.querySelectorAll('.lead-form input, .lead-form textarea');
    formInputs.forEach(input => {
        input.addEventListener('focus', function() {
            this.parentElement.classList.add('focused');
        });

        input.addEventListener('blur', function() {
            this.parentElement.classList.remove('focused');
            if (this.value.trim() !== '') {
                this.parentElement.classList.add('filled');
            } else {
                this.parentElement.classList.remove('filled');
            }
        });
    });
});

// Enhanced scroll to lead form function
function scrollToLeadForm(event) {
    event.preventDefault();
    const leadForm = document.querySelector('.lead-capture-sidebar');
    if (leadForm) {
        const offset = window.innerWidth <= 768 ? 100 : 120;
        const elementPosition = leadForm.offsetTop - offset;

        window.scrollTo({
            top: elementPosition,
            behavior: 'smooth'
        });

        // Focus on the first input field after scrolling
        setTimeout(() => {
            const firstInput = leadForm.querySelector('input[type="text"]');
            if (firstInput) {
                firstInput.focus();
                firstInput.style.borderColor = 'var(--primary-color)';
            }
        }, 600);
    }
}
</script>
@endpush