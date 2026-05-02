@extends('frontend.master')

@section('title', $course->title ?? 'Course Details')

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

    .course-details {
        background: var(--bg-light);
        min-height: 100vh;
        padding: 40px 0;
    }

    .course-hero {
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

    .hero-top-section {
        display: flex;
        justify-content: space-between;
        align-items: flex-start;
        margin-bottom: 24px;
        gap: 20px;
    }

    .hero-left-content {
        flex: 1;
        min-width: 0;
    }

    .hero-right-actions {
        display: flex;
        align-items: flex-start;
        gap: 16px;
        flex-shrink: 0;
    }

    .batch-indicator {
        background: rgba(16, 185, 129, 0.08);
        border: 1px solid rgba(16, 185, 129, 0.15);
        padding: 8px 16px;
        border-radius: 24px;
        font-size: 0.875rem;
        font-weight: 600;
        color: #10b981;
        box-shadow: 0 2px 8px rgba(16, 185, 129, 0.1);
        display: inline-flex;
        align-items: center;
        gap: 8px;
        margin-bottom: 16px;
        margin-right: 12px;
        transition: all 0.2s ease;
        text-transform: uppercase;
        letter-spacing: 0.5px;
    }

    .batch-indicator:hover {
        background: rgba(16, 185, 129, 0.12);
        border-color: rgba(16, 185, 129, 0.25);
        transform: translateY(-1px);
        box-shadow: 0 4px 12px rgba(16, 185, 129, 0.15);
    }

    .batch-indicator i {
        font-size: 0.75rem;
        opacity: 0.9;
    }

    /* Badge Container for proper alignment */
    .course-badges-container {
        display: flex;
        align-items: center;
        gap: 12px;
        margin-bottom: 24px;
        flex-wrap: wrap;
    }

    .course-badges-container .course-badge,
    .course-badges-container .batch-indicator {
        margin-bottom: 0;
        margin-right: 0;
    }

    .batch-indicator i {
        font-size: 0.8rem;
        opacity: 0.8;
    }

    .enrollment-stats {
        display: flex;
        gap: 12px;
        margin-bottom: 16px;
        flex-wrap: wrap;
    }

    .enrollment-stat {
        background: var(--glass-bg);
        backdrop-filter: blur(10px);
        border: 1px solid var(--glass-border);
        padding: 8px 14px;
        border-radius: 10px;
        font-size: 0.8rem;
        font-weight: 500;
        color: var(--text-secondary);
        box-shadow: var(--shadow-sm);
        display: inline-flex;
        align-items: center;
        gap: 6px;
        transition: all 0.3s ease;
        white-space: nowrap;
    }

    .enrollment-stat:hover {
        transform: translateY(-1px);
        box-shadow: var(--shadow-md);
        border-color: var(--primary-color);
    }

    .enrollment-stat i {
        font-size: 0.75rem;
        color: var(--primary-color);
        opacity: 0.8;
    }

    .enrollment-stat .stat-number {
        font-weight: 700;
        color: var(--primary-color);
    }

    .enrollment-stat.current-batch {
        background: linear-gradient(135deg, var(--primary-light), rgba(145, 68, 255, 0.05));
        border-color: var(--primary-color);
    }

    .enrollment-stat.current-batch .stat-number {
        color: var(--primary-dark);
    }

    .bookmark-button {
        background: var(--glass-bg);
        backdrop-filter: blur(10px);
        border: 1px solid var(--glass-border);
        width: 48px;
        height: 48px;
        border-radius: 12px;
        display: flex;
        align-items: center;
        justify-content: center;
        cursor: pointer;
        transition: all 0.3s ease;
        color: var(--text-secondary);
        box-shadow: var(--shadow-sm);
        position: relative;
        overflow: hidden;
    }

    .bookmark-button::before {
        content: '';
        position: absolute;
        top: 0;
        left: -100%;
        width: 100%;
        height: 100%;
        background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.4), transparent);
        transition: left 0.5s ease;
    }

    .bookmark-button:hover {
        transform: translateY(-2px);
        box-shadow: var(--shadow-md);
        border-color: var(--primary-color);
        color: var(--primary-color);
    }

    .bookmark-button:hover::before {
        left: 100%;
    }

    .bookmark-button.bookmarked {
        background: var(--primary-light);
        border-color: var(--primary-color);
        color: var(--primary-color);
    }

    .bookmark-button.bookmarked i {
        animation: bookmarkPulse 0.6s ease-out;
    }

    @keyframes bookmarkPulse {
        0% { transform: scale(1); }
        50% { transform: scale(1.2); }
        100% { transform: scale(1); }
    }

    .bookmark-tooltip {
        position: absolute;
        top: calc(100% + 8px);
        left: 50%;
        transform: translateX(-50%);
        background: var(--text-primary);
        color: white;
        padding: 8px 12px;
        border-radius: 8px;
        font-size: 0.75rem;
        font-weight: 500;
        white-space: nowrap;
        opacity: 0;
        visibility: hidden;
        transition: all 0.3s ease;
        z-index: 9999;
        pointer-events: none;
        box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1);
    }

    .bookmark-tooltip::before {
        content: '';
        position: absolute;
        bottom: 100%;
        left: 50%;
        transform: translateX(-50%);
        border: 4px solid transparent;
        border-bottom-color: var(--text-primary);
    }

    .bookmark-tooltip::before {
        content: '';
        position: absolute;
        bottom: 100%;
        left: 50%;
        transform: translateX(-50%);
        border: 4px solid transparent;
        border-bottom-color: var(--text-primary);
    }

    .bookmark-button:hover .bookmark-tooltip {
        opacity: 1;
        visibility: visible;
        transform: translateX(-50%) translateY(0);
    }

    .share-button {
        background: var(--glass-bg);
        backdrop-filter: blur(10px);
        border: 1px solid var(--glass-border);
        width: 48px;
        height: 48px;
        border-radius: 12px;
        display: flex;
        align-items: center;
        justify-content: center;
        cursor: pointer;
        transition: all 0.3s ease;
        color: var(--text-secondary);
        box-shadow: var(--shadow-sm);
        position: relative;
        overflow: visible;
    }

    .share-button::before {
        content: '';
        position: absolute;
        top: 0;
        left: -100%;
        width: 100%;
        height: 100%;
        background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.4), transparent);
        transition: left 0.5s ease;
    }

    .share-button:hover {
        transform: translateY(-2px);
        box-shadow: var(--shadow-md);
        border-color: var(--primary-color);
        color: var(--primary-color);
    }

    .share-button:hover::before {
        left: 100%;
    }

    .share-button.active {
        background: var(--primary-light);
        border-color: var(--primary-color);
        color: var(--primary-color);
    }

    .share-tooltip {
        position: absolute;
        top: 100%;
        left: 50%;
        transform: translateX(-50%);
        background: var(--text-primary);
        color: white;
        padding: 6px 12px;
        border-radius: 6px;
        font-size: 0.75rem;
        font-weight: 500;
        white-space: nowrap;
        opacity: 0;
        visibility: hidden;
        transition: all 0.3s ease;
        margin-top: 8px;
        z-index: 10;
    }

    .share-tooltip::before {
        content: '';
        position: absolute;
        bottom: 100%;
        left: 50%;
        transform: translateX(-50%);
        border: 4px solid transparent;
        border-bottom-color: var(--text-primary);
    }

    .share-button:hover .share-tooltip {
        opacity: 1;
        visibility: visible;
        transform: translateX(-50%) translateY(4px);
    }

    .share-dropdown {
        position: absolute;
        top: calc(100% + 8px);
        right: 0;
        background: var(--bg-white);
        border: 1px solid var(--border-color);
        border-radius: 12px;
        box-shadow: 0 20px 25px -5px rgba(0, 0, 0, 0.1), 0 10px 10px -5px rgba(0, 0, 0, 0.04);
        padding: 16px;
        min-width: 280px;
        opacity: 0;
        visibility: hidden;
        transform: translateY(-10px);
        transition: all 0.3s ease;
        z-index: 9999;
        max-height: 400px;
        overflow-y: auto;
    }

    .share-dropdown.show {
        opacity: 1;
        visibility: visible;
        transform: translateY(0);
    }

    .share-dropdown-header {
        font-size: 0.9rem;
        font-weight: 600;
        color: var(--text-primary);
        margin-bottom: 12px;
        padding-bottom: 8px;
        border-bottom: 1px solid var(--border-color);
    }

    .share-options {
        display: flex;
        flex-direction: column;
        gap: 8px;
    }

    .share-option {
        display: flex;
        align-items: center;
        gap: 12px;
        padding: 10px 12px;
        border-radius: 8px;
        cursor: pointer;
        transition: all 0.3s ease;
        text-decoration: none;
        color: var(--text-secondary);
        font-size: 0.875rem;
        font-weight: 500;
    }

    .share-option:hover {
        background: var(--bg-light);
        color: var(--text-primary);
        transform: translateX(4px);
    }

    .share-option i {
        width: 20px;
        text-align: center;
        font-size: 1rem;
    }

    .share-option.copy-link i {
        color: var(--primary-color);
    }

    .share-option.facebook i {
        color: #1877f2;
    }

    .share-option.twitter i {
        color: #1da1f2;
    }

    .share-option.linkedin i {
        color: #0077b5;
    }

    .share-option.whatsapp i {
        color: #25d366;
    }

    .share-option.email i {
        color: #ea4335;
    }

    .share-option:active {
        transform: translateX(2px) scale(0.98);
    }

    .course-badge {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        background: rgba(145, 68, 255, 0.08);
        border: 1px solid rgba(145, 68, 255, 0.15);
        padding: 8px 16px;
        border-radius: 24px;
        font-size: 0.875rem;
        font-weight: 600;
        margin-bottom: 16px;
        margin-right: 12px;
        color: #9144ff;
        box-shadow: 0 2px 8px rgba(145, 68, 255, 0.1);
        transition: all 0.2s ease;
        text-transform: uppercase;
        letter-spacing: 0.5px;
    }

    .course-badge:hover {
        background: rgba(145, 68, 255, 0.12);
        border-color: rgba(145, 68, 255, 0.25);
        transform: translateY(-1px);
        box-shadow: 0 4px 12px rgba(145, 68, 255, 0.15);
    }

    .course-badge i {
        font-size: 0.75rem;
        opacity: 0.9;
    }

    .course-title {
        font-size: 2.75rem;
        font-weight: 800;
        line-height: 1.1;
        margin-bottom: 24px;
        color: var(--text-primary);
        letter-spacing: -0.025em;
    }

    .course-rating {
        display: flex;
        align-items: center;
        gap: 15px;
        margin-bottom: 32px;
        color: var(--text-secondary);
        font-size: 1rem;
    }

    .rating-stars {
        display: flex;
        gap: 4px;
        color: #fbbf24;
    }

    .course-meta {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
        gap: 24px;
        margin-bottom: 32px;
    }

    .meta-item {
        display: flex;
        align-items: center;
        gap: 16px;
        color: var(--text-secondary);
        padding: 20px;
        background: var(--bg-light);
        border-radius: 12px;
        border: 1px solid var(--border-light);
        box-shadow: var(--shadow-sm);
    }

    .meta-item i { 
        font-size: 1.2rem;
    }

    .meta-icon {
        width: 48px;
        height: 48px;
        background: var(--primary-light);
        border-radius: 12px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 2rem;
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
        font-size: 1.875rem;
        font-weight: 700;
        margin-bottom: 28px;
        color: var(--text-primary);
    }

    .section-icon {
        width: 52px;
        height: 52px;
        background: var(--primary-light);
        border-radius: 12px;
        display: flex;
        align-items: center;
        justify-content: center;
        color: var(--primary-color);
        font-size: 1.375rem;
        flex-shrink: 0;
    }

    .learning-item {
        display: flex;
        align-items: center;
        gap: 12px;
        padding: 12px 0;
        color: var(--text-secondary);
        border-bottom: 1px solid var(--border-light);
    }

    .learning-item:last-child {
        border-bottom: none;
    }

    .feature-icon {
        color: var(--success-color);
        font-size: 1.125rem;
        flex-shrink: 0;
    }

    .curriculum-summary {
        background: var(--bg-light);
        border-radius: 12px;
        padding: 24px;
        margin-bottom: 24px;
    }

    .curriculum-stat {
        display: flex;
        align-items: center;
        gap: 12px;
        color: var(--text-secondary);
        font-weight: 500;
    }

    .curriculum-stat i {
        color: var(--primary-color);
        font-size: 1.125rem;
    }

    .curriculum-module {
        border: 1px solid var(--border-light);
        border-radius: 12px;
        margin-bottom: 16px;
        overflow: hidden;
        background: var(--bg-white);
        box-shadow: var(--shadow-sm);
        transition: all 0.3s ease;
    }

    .curriculum-module:hover {
        border-color: var(--primary-color);
        box-shadow: var(--shadow-md);
    }

    .module-header {
        background: linear-gradient(135deg, var(--bg-light) 0%, rgba(145, 68, 255, 0.05) 100%);
        padding: 16px 20px;
        display: flex;
        justify-content: space-between;
        align-items: flex-start;
        cursor: pointer;
        transition: all 0.3s ease;
        position: relative;
        overflow: hidden;
    }

    .module-header::before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        width: 4px;
        height: 100%;
        background: var(--primary-color);
        opacity: 0;
        transition: opacity 0.3s ease;
    }

    .module-header:hover::before {
        opacity: 1;
    }

    .module-header:hover {
        background: linear-gradient(135deg, rgba(145, 68, 255, 0.08) 0%, rgba(145, 68, 255, 0.12) 100%);
    }

    .module-title-wrapper {
        display: flex;
        align-items: flex-start;
        gap: 12px;
        flex: 1;
        min-width: 0;
        padding-right: 16px;
    }

    .module-icon {
        color: var(--primary-color);
        font-size: 1.125rem;
        margin-top: 2px;
        flex-shrink: 0;
    }

    .module-title-content {
        flex: 1;
        min-width: 0;
    }

    .module-header h4 {
        margin: 0 0 4px 0;
        color: var(--text-primary);
        font-weight: 600;
        font-size: 1rem;
        line-height: 1.4;
        word-wrap: break-word;
        overflow-wrap: break-word;
        hyphens: auto;
    }

    .module-number {
        color: var(--primary-color);
        font-weight: 700;
        font-size: 0.9rem;
        text-transform: uppercase;
        letter-spacing: 0.5px;
    }

    .module-title-text {
        color: var(--text-primary);
        font-weight: 500;
        margin-left: 8px;
    }

    .lesson-count {
        color: var(--text-muted);
        font-weight: 400;
        font-size: 0.8rem;
        margin-top: 2px;
        display: block;
    }

    .module-toggle {
        background: rgba(145, 68, 255, 0.1);
        border: 1px solid rgba(145, 68, 255, 0.2);
        color: var(--primary-color);
        font-size: 1rem;
        cursor: pointer;
        transition: all 0.3s ease;
        border-radius: 8px;
        width: 36px;
        height: 36px;
        display: flex;
        align-items: center;
        justify-content: center;
        flex-shrink: 0;
        backdrop-filter: blur(10px);
    }

    .module-toggle:hover {
        background: rgba(145, 68, 255, 0.15);
        border-color: var(--primary-color);
        transform: scale(1.05);
    }

    .module-toggle:focus {
        outline: 2px solid var(--primary-color);
        outline-offset: 2px;
    }

    /* Responsive Design for Module Headers */
    @media (max-width: 768px) {
        .module-header {
            padding: 12px 16px;
            /* Keep horizontal layout on mobile but adjust spacing */
            flex-direction: row;
            justify-content: space-between;
            align-items: flex-start;
            gap: 12px;
        }

        .module-title-wrapper {
            padding-right: 8px;
            align-items: flex-start;
            flex: 1;
            min-width: 0;
        }

        .module-header h4 {
            font-size: 0.95rem;
            line-height: 1.3;
        }

        .module-title-text {
            margin-left: 6px;
        }

        .lesson-count {
            font-size: 0.75rem;
            margin-top: 4px;
        }

        .module-toggle {
            /* Position toggle button on the right side */
            align-self: flex-start;
            flex-shrink: 0;
            width: 32px;
            height: 32px;
            font-size: 0.9rem;
            margin-top: 2px; /* Slight adjustment for visual alignment */
        }

        .curriculum-module {
            margin-bottom: 12px;
        }
    }

    @media (max-width: 480px) {
        .module-header {
            padding: 10px 12px;
        }

        .module-title-wrapper {
            gap: 8px;
            padding-right: 6px;
        }

        .module-icon {
            font-size: 1rem;
        }

        .module-header h4 {
            font-size: 0.9rem;
        }

        .module-number {
            font-size: 0.85rem;
        }

        .module-title-text {
            font-size: 0.9rem;
            margin-left: 4px;
        }

        .lesson-count {
            font-size: 0.7rem;
        }

        .module-toggle {
            width: 28px;
            height: 28px;
            font-size: 0.8rem;
            /* Ensure toggle stays on the right for very small screens */
            align-self: flex-start;
            flex-shrink: 0;
            margin-top: 1px;
        }
    }

    /* Enhanced Glass Effects for Module Headers */
    @@supports (backdrop-filter: blur(10px)) {
        .module-header {
            backdrop-filter: blur(10px);
            -webkit-backdrop-filter: blur(10px);
        }

        .module-toggle {
            backdrop-filter: blur(15px);
            -webkit-backdrop-filter: blur(15px);
        }
    }

    /* Improved Text Wrapping and Overflow Handling */
    .module-title-content {
        overflow: hidden;
    }

    .module-header h4 {
        display: block;
        white-space: normal;
        text-overflow: ellipsis;
        overflow: hidden;
        display: -webkit-box;
        -webkit-line-clamp: 2;
        -webkit-box-orient: vertical;
        max-height: 2.8em;
    }

    /* Accessibility Improvements */
    .module-header:focus-within {
        outline: 2px solid var(--primary-color);
        outline-offset: 2px;
    }

    .module-header[aria-expanded="true"] .module-toggle i,
    .module-header.expanded .module-toggle i {
        transform: rotate(180deg);
    }

    .module-header.expanded {
        background: linear-gradient(135deg, rgba(145, 68, 255, 0.12) 0%, rgba(145, 68, 255, 0.18) 100%);
    }

    .module-header.expanded::before {
        opacity: 1;
    }

    /* Smooth transitions for all interactive elements */
    .module-toggle i {
        transition: transform 0.3s ease;
    }

    .module-header {
        transition: all 0.3s ease, background 0.3s ease;
    }

    /* Focus and hover states for better UX */
    .module-header:focus,
    .module-header:focus-visible {
        outline: 2px solid var(--primary-color);
        outline-offset: 2px;
        border-radius: 8px;
    }

    .module-toggle:focus,
    .module-toggle:focus-visible {
        outline: 2px solid var(--primary-color);
        outline-offset: 2px;
    }

    /* Focus and hover states for better UX */
    .module-header:focus,
    .module-header:focus-visible {
        outline: 2px solid var(--primary-color);
        outline-offset: 2px;
        border-radius: 8px;
    }

    .module-toggle:focus,
    .module-toggle:focus-visible {
        outline: 2px solid var(--primary-color);
        outline-offset: 2px;
    }

    /* Cross-browser text handling improvements */
    .module-header h4 {
        /* Fallback for browsers that don't support -webkit-line-clamp */
        overflow: hidden;
        text-overflow: ellipsis;
        white-space: nowrap;
    }

    /* Modern browsers with line-clamp support */
    @@supports (-webkit-line-clamp: 2) {
        .module-header h4 {
            white-space: normal;
            display: -webkit-box;
            -webkit-line-clamp: 2;
            -webkit-box-orient: vertical;
            overflow: hidden;
            text-overflow: ellipsis;
            max-height: 2.8em;
        }
    }

    /* Enhanced module content styling */
    .module-content {
        padding: 0 20px 20px;
        transition: all 0.3s ease;
    }

    .module-description {
        background: linear-gradient(135deg, rgba(145, 68, 255, 0.03) 0%, rgba(145, 68, 255, 0.06) 100%);
        border-left: 3px solid var(--primary-color);
    }

    /* Loading state for dynamic content */
    .module-loading {
        opacity: 0.6;
        pointer-events: none;
    }

    .module-loading .module-toggle {
        animation: pulse 1.5s ease-in-out infinite;
    }

    @keyframes pulse {
        0% { opacity: 1; }
        50% { opacity: 0.5; }
        100% { opacity: 1; }
    }

    /* High contrast mode support */
    @media (prefers-contrast: high) {
        .module-header {
            border: 2px solid;
        }

        .module-toggle {
            border: 2px solid;
        }
    }

    /* Reduced motion support */
    @media (prefers-reduced-motion: reduce) {
        .module-header,
        .module-toggle,
        .module-toggle i,
        .module-content {
            transition: none;
        }

        .module-toggle {
            animation: none;
        }
    }

    /* Print Styles */
    @media print {
        .curriculum-module {
            break-inside: avoid;
            box-shadow: none;
            border: 1px solid #ccc;
        }

        .module-header {
            background: #f8f9fa !important;
        }

        .module-toggle {
            display: none;
        }

        .module-header h4 {
            white-space: normal;
            overflow: visible;
            text-overflow: unset;
            max-height: none;
            -webkit-line-clamp: unset;
        }
    }



    .module-description {
        padding: 16px 20px;
        background: var(--bg-light);
        border-bottom: 1px solid var(--border-light);
        margin: 0 -20px 16px -20px;
    }

    .module-description p {
        margin: 0;
        color: var(--text-secondary);
        font-size: 0.9rem;
        line-height: 1.5;
        font-style: italic;
    }

    .lesson-item {
        display: flex;
        justify-content: space-between;
        align-items: center;
        padding: 16px 0;
        border-bottom: 1px solid var(--border-light);
        min-height: 60px;
        gap: 16px;
    }

    .lesson-item:last-child {
        border-bottom: none;
    }

    .lesson-info {
        display: flex;
        align-items: center;
        gap: 16px;
        flex: 1;
        min-width: 0; /* Allow flex item to shrink */
    }

    .lesson-icon {
        width: 40px;
        height: 40px;
        background: var(--bg-light);
        border-radius: 8px;
        display: flex;
        align-items: center;
        justify-content: center;
        color: var(--text-muted);
        flex-shrink: 0;
    }

    .lesson-details {
        flex: 1;
        min-width: 0; /* Allow flex item to shrink */
    }

    .lesson-details h5 {
        margin: 0 0 4px 0;
        color: var(--text-primary);
        font-weight: 500;
        font-size: 1rem;
        line-height: 1.4;
        overflow: hidden;
        text-overflow: ellipsis;
        display: -webkit-box;
        -webkit-line-clamp: 2;
        -webkit-box-orient: vertical;
        word-break: break-word;
    }

    .lesson-duration {
        color: var(--text-muted);
        font-size: 0.875rem;
        white-space: nowrap;
    }

    .lesson-quiz-indicator {
        color: #9144ff;
        font-size: 0.8rem;
        font-weight: 600;
        display: flex;
        align-items: center;
        gap: 4px;
        margin-top: 4px;
        background: rgba(145, 68, 255, 0.1);
        padding: 2px 8px;
        border-radius: 12px;
        width: fit-content;
    }

    .lesson-quiz-indicator i {
        font-size: 0.75rem;
    }

    .lesson-actions {
        display: flex;
        align-items: center;
        gap: 12px;
        flex-shrink: 0;
        flex-wrap: wrap;
    }

    .status-badge {
        padding: 6px 12px;
        border-radius: 20px;
        font-size: 0.75rem;
        font-weight: 600;
        border: 1px solid transparent;
        white-space: nowrap;
        display: inline-flex;
        align-items: center;
        gap: 4px;
        min-width: fit-content;
    }

    .status-free {
        background: var(--success-color);
        color: white;
    }

    .status-premium {
        background: var(--warning-color);
        color: white;
    }

    .preview-btn {
        background: var(--glass-bg);
        backdrop-filter: blur(10px);
        border: 1px solid var(--glass-border);
        color: var(--primary-color);
        padding: 6px 12px;
        border-radius: 8px;
        text-decoration: none;
        font-size: 0.8rem;
        font-weight: 500;
        transition: all 0.3s ease;
        white-space: nowrap;
        display: inline-flex;
        align-items: center;
        gap: 6px;
        min-width: fit-content;
    }

    .preview-btn:hover {
        background: var(--primary-light);
        color: var(--primary-color);
        text-decoration: none;
        transform: translateY(-1px);
    }

    .view-btn {
        background: var(--primary-color);
        border: 1px solid var(--primary-color);
        color: white;
        padding: 8px 16px;
        border-radius: 8px;
        text-decoration: none;
        font-size: 0.8rem;
        font-weight: 600;
        transition: all 0.3s ease;
        white-space: nowrap;
        display: inline-flex;
        align-items: center;
        gap: 6px;
        min-width: fit-content;
        cursor: pointer;
        box-shadow: 0 2px 8px rgba(145, 68, 255, 0.3);
    }

    .view-btn:hover {
        background: var(--primary-dark);
        border-color: var(--primary-dark);
        color: white;
        text-decoration: none;
        transform: translateY(-1px);
        box-shadow: 0 4px 12px rgba(145, 68, 255, 0.4);
    }

    .view-btn:active {
        transform: translateY(0);
        box-shadow: 0 2px 6px rgba(145, 68, 255, 0.3);
    }

    .view-btn.free {
        background: var(--success-color);
        border-color: var(--success-color);
        box-shadow: 0 2px 8px rgba(16, 185, 129, 0.3);
    }

    .view-btn.free:hover {
        background: #059669;
        border-color: #059669;
        box-shadow: 0 4px 12px rgba(16, 185, 129, 0.4);
    }

    .upgrade-btn {
        background: var(--glass-bg);
        backdrop-filter: blur(10px);
        border: 1px solid var(--warning-color);
        color: var(--warning-color);
        padding: 6px 12px;
        border-radius: 8px;
        text-decoration: none;
        font-size: 0.8rem;
        font-weight: 500;
        transition: all 0.3s ease;
        white-space: nowrap;
        display: inline-flex;
        align-items: center;
        gap: 6px;
        min-width: fit-content;
        cursor: pointer;
    }

    .upgrade-btn:hover {
        background: rgba(245, 158, 11, 0.1);
        color: var(--warning-color);
        text-decoration: none;
        transform: translateY(-1px);
        border-color: var(--warning-color);
    }

    /* Button loading state */
    .view-btn.loading,
    .upgrade-btn.loading {
        opacity: 0.7;
        pointer-events: none;
        position: relative;
    }

    .view-btn.loading::after,
    .upgrade-btn.loading::after {
        content: '';
        position: absolute;
        top: 50%;
        left: 50%;
        transform: translate(-50%, -50%);
        width: 16px;
        height: 16px;
        border: 2px solid transparent;
        border-top: 2px solid currentColor;
        border-radius: 50%;
        animation: spin 1s linear infinite;
    }

    @keyframes spin {
        0% { transform: translate(-50%, -50%) rotate(0deg); }
        100% { transform: translate(-50%, -50%) rotate(360deg); }
    }

    /* Focus states for accessibility */
    .view-btn:focus,
    .upgrade-btn:focus {
        outline: 2px solid var(--primary-color);
        outline-offset: 2px;
    }

    .view-btn:focus-visible,
    .upgrade-btn:focus-visible {
        outline: 2px solid var(--primary-color);
        outline-offset: 2px;
    }

    .empty-curriculum {
        text-align: center;
        padding: 48px;
        color: var(--text-muted);
    }

    .empty-curriculum i {
        font-size: 3rem;
        margin-bottom: 24px;
        opacity: 0.5;
        color: var(--text-muted);
    }

    .empty-curriculum h3 {
        color: var(--text-primary);
        margin-bottom: 12px;
    }

    .empty-curriculum p {
        color: var(--text-secondary);
    }

    .instructors-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
        gap: 24px;
    }

    .instructor-card {
        display: flex;
        gap: 20px;
        padding: 24px;
        background: var(--bg-light);
        border-radius: 12px;
        border: 1px solid var(--border-light);
    }

    .instructor-avatar {
        width: 80px;
        height: 80px;
        border-radius: 50%;
        overflow: hidden;
        flex-shrink: 0;
    }

    .instructor-avatar img {
        width: 100%;
        height: 100%;
        object-fit: cover;
    }

    .instructor-info h4 {
        margin: 0 0 8px 0;
        color: var(--text-primary);
        font-size: 1.375rem;
        font-weight: 600;
    }

    .instructor-title {
        color: var(--primary-color);
        font-weight: 500;
        margin: 0 0 8px 0;
    }

    .instructor-bio {
        color: var(--text-secondary);
        line-height: 1.5;
        margin: 0;
    }

    .reviews-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
        gap: 24px;
    }

    .review-card {
        padding: 24px;
        background: var(--bg-light);
        border-radius: 12px;
        border: 1px solid var(--border-light);
    }

    .review-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 16px;
    }

    .reviewer-info h5 {
        margin: 0 0 8px 0;
        color: var(--text-primary);
        font-weight: 600;
    }

    .review-rating {
        display: flex;
        gap: 4px;
        color: #fbbf24;
    }

    .review-text {
        color: var(--text-secondary);
        line-height: 1.5;
        margin: 0;
    }

    .review-summary {
        color: var(--text-muted);
        font-weight: 400;
        font-size: 1rem;
    }

    .faq-accordion {
        border: 1px solid var(--border-light);
        border-radius: 12px;
        overflow: hidden;
    }

    .faq-item {
        border-bottom: 1px solid var(--border-light);
    }

    .faq-item:last-child {
        border-bottom: none;
    }

    .faq-question {
        width: 100%;
        background: none;
        border: none;
        padding: 20px;
        text-align: left;
        color: var(--text-primary);
        font-weight: 600;
        font-size: 1.125rem;
        cursor: pointer;
        display: flex;
        justify-content: space-between;
        align-items: center;
        transition: background-color 0.3s ease;
    }

    .faq-question:hover {
        background: var(--bg-light);
    }

    .faq-question i {
        color: var(--primary-color);
        transition: transform 0.3s ease;
    }

    .faq-answer {
        padding: 0 20px 20px;
        color: var(--text-secondary);
        line-height: 1.6;
    }

    .faq-answer p {
        margin: 0;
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

    .course-preview {
        position: relative;
        cursor: pointer;
        overflow: hidden;
    }

    .course-preview img {
        width: 100%;
        height: 250px;
        object-fit: cover;
        transition: transform 0.3s ease;
    }

    .course-preview:hover img {
        transform: scale(1.05);
    }

    .play-overlay {
        position: absolute;
        top: 50%;
        left: 50%;
        transform: translate(-50%, -50%);
        width: 60px;
        height: 60px;
        background: rgba(145, 68, 255, 0.9);
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        color: white;
        font-size: 1.5rem;
        transition: all 0.3s ease;
    }

    .course-preview:hover .play-overlay {
        background: var(--primary-color);
        transform: translate(-50%, -50%) scale(1.1);
    }

    .pricing-section {
        padding: 32px;
        color: var(--text-primary);
    }

    .price-display {
        text-align: center;
        margin-bottom: 28px;
    }

    .current-price {
        font-size: 2rem;
        font-weight: 800;
        color: var(--success-color);
        margin-bottom: 12px;
    }

    .original-price {
        font-size: 1rem;
        color: var(--text-muted);
        text-decoration: line-through;
        margin-right: 12px;
    }

    .discount-badge {
        background: var(--danger-color);
        color: white;
        padding: 6px 16px;
        border-radius: 20px;
        font-size: 0.75rem;
        font-weight: 600;
    }

    .purchase-buttons {
        display: flex;
        flex-direction: column;
        gap: 16px;
    }

    .btn-primary-custom {
        background: var(--primary-color);
        border: none;
        color: white;
        padding: 14px 24px;
        border-radius: 12px;
        font-weight: 600;
        font-size: 0.95rem;
        transition: all 0.3s ease;
        text-decoration: none;
        text-align: center;
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 8px;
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
        padding: 12px 20px;
        border-radius: 12px;
        font-weight: 500;
        font-size: 0.9rem;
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

    .features-list {
        list-style: none;
        padding: 0;
        margin: 28px 0;
    }

    .features-list li {
        display: flex;
        align-items: center;
        gap: 14px;
        padding: 12px 0;
        color: var(--text-secondary);
        border-bottom: 1px solid var(--border-light);
        font-size: 0.95rem;
    }

    .features-list li:last-child {
        border-bottom: none;
    }

    .feature-icon {
        color: var(--success-color);
        font-size: 1.125rem;
        flex-shrink: 0;
    }

    .subscription-marketing {
        margin-top: 32px;
        padding-top: 24px;
        border-top: 1px solid var(--border-light);
    }

    .subscription-card {
        background: linear-gradient(135deg, var(--primary-light) 0%, rgba(145, 68, 255, 0.05) 100%);
        border: 1px solid var(--glass-border);
        border-radius: 16px;
        padding: 24px;
        backdrop-filter: blur(10px);
        position: relative;
        overflow: hidden;
    }

    .subscription-card::before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        height: 3px;
        background: linear-gradient(90deg, var(--primary-color), var(--primary-dark));
    }

    .subscription-header {
        display: flex;
        align-items: center;
        gap: 12px;
        margin-bottom: 16px;
    }

    .subscription-icon {
        color: var(--primary-color);
        font-size: 1.5rem;
    }

    .subscription-header h4 {
        margin: 0;
        color: var(--text-primary);
        font-size: 1.125rem;
        font-weight: 700;
    }

    .subscription-content p {
        color: var(--text-secondary);
        margin: 0 0 16px 0;
        line-height: 1.5;
    }

    .subscription-benefits {
        list-style: none;
        padding: 0;
        margin: 0 0 20px 0;
    }

    .subscription-benefits li {
        display: flex;
        align-items: center;
        gap: 10px;
        padding: 6px 0;
        color: var(--text-secondary);
        font-size: 0.9rem;
    }

    .subscription-benefits i {
        color: var(--success-color);
        font-size: 0.875rem;
        flex-shrink: 0;
    }

    .subscription-btn {
        background: var(--primary-color);
        border: none;
        color: white;
        padding: 12px 20px;
        border-radius: 10px;
        font-weight: 600;
        font-size: 0.95rem;
        transition: all 0.3s ease;
        text-decoration: none;
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 8px;
        width: 100%;
        box-shadow: 0 4px 12px rgba(145, 68, 255, 0.3);
    }

    .subscription-btn:hover {
        background: var(--primary-dark);
        transform: translateY(-1px);
        box-shadow: 0 6px 16px rgba(145, 68, 255, 0.4);
        color: white;
        text-decoration: none;
    }

    /* Certificate Showcase Styles */
    .certificate-showcase-redesigned {
        background: var(--bg-white);
        border: 1px solid var(--border-light);
        border-radius: 20px;
        overflow: hidden;
        box-shadow: var(--shadow-lg);
        position: relative;
    }

    .certificate-showcase-redesigned::before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        height: 5px;
        background: linear-gradient(90deg, var(--primary-color), #fbbf24, var(--success-color), var(--primary-color));
    }

    .certificate-header {
        display: flex;
        align-items: center;
        gap: 24px;
        padding: 48px 48px 32px;
        background: linear-gradient(135deg, var(--bg-white) 0%, var(--primary-light) 100%);
        border-bottom: 1px solid var(--border-light);
    }

    .certificate-badge {
        width: 80px;
        height: 80px;
        background: linear-gradient(135deg, var(--primary-color), var(--primary-dark));
        border-radius: 20px;
        display: flex;
        align-items: center;
        justify-content: center;
        position: relative;
        flex-shrink: 0;
        box-shadow: 0 12px 32px rgba(145, 68, 255, 0.3);
    }

    .certificate-badge::before {
        content: '';
        position: absolute;
        inset: -3px;
        background: linear-gradient(45deg, var(--primary-color), #fbbf24, var(--success-color), var(--primary-color));
        border-radius: 23px;
        z-index: -1;
        opacity: 0.6;
    }

    .certificate-badge-inner {
        color: white;
        font-size: 2rem;
    }

    .certificate-header-content {
        flex: 1;
    }

    .certificate-main-title {
        font-size: 2.25rem;
        font-weight: 800;
        color: var(--text-primary);
        margin: 0 0 12px 0;
        line-height: 1.2;
        letter-spacing: -0.025em;
    }

    .certificate-subtitle {
        font-size: 1.125rem;
        color: var(--text-secondary);
        margin: 0;
        line-height: 1.5;
        font-weight: 400;
    }

    .certificate-content-grid {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 48px;
        padding: 48px;
    }

    .certificate-preview {
        display: flex;
        align-items: center;
        justify-content: center;
    }

    .certificate-mockup {
        width: 100%;
        max-width: 320px;
        background: var(--bg-white);
        border: 2px solid var(--border-light);
        border-radius: 16px;
        padding: 24px;
        box-shadow: 0 16px 48px rgba(0, 0, 0, 0.1);
        position: relative;
        transform: rotate(-2deg);
        transition: transform 0.3s ease;
    }

    .certificate-mockup:hover {
        transform: rotate(0deg) scale(1.02);
    }

    .certificate-mockup-header {
        text-align: center;
        margin-bottom: 20px;
        padding-bottom: 16px;
        border-bottom: 2px solid var(--primary-color);
    }

    .certificate-logo {
        width: 40px;
        height: 40px;
        background: var(--primary-color);
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        margin: 0 auto 12px;
        color: white;
        font-size: 1.25rem;
    }

    .certificate-title-text {
        font-size: 1rem;
        font-weight: 700;
        color: var(--text-primary);
        text-transform: uppercase;
        letter-spacing: 1px;
    }

    .certificate-mockup-body {
        text-align: center;
        margin-bottom: 20px;
    }

    .certificate-course-title {
        font-size: 0.9rem;
        font-weight: 600;
        color: var(--primary-color);
        margin-bottom: 12px;
        line-height: 1.3;
    }

    .certificate-student-name {
        font-size: 1.1rem;
        font-weight: 700;
        color: var(--text-primary);
        margin-bottom: 8px;
        border-bottom: 1px solid var(--border-light);
        padding-bottom: 4px;
    }

    .certificate-completion-text {
        font-size: 0.8rem;
        color: var(--text-secondary);
        margin-bottom: 8px;
    }

    .certificate-date {
        font-size: 0.85rem;
        font-weight: 600;
        color: var(--text-primary);
    }

    .certificate-mockup-footer {
        display: flex;
        justify-content: space-between;
        align-items: end;
        margin-top: 16px;
    }

    .certificate-signature {
        text-align: center;
    }

    .signature-line {
        width: 80px;
        height: 1px;
        background: var(--border-light);
        margin-bottom: 4px;
    }

    .signature-text {
        font-size: 0.7rem;
        color: var(--text-muted);
    }

    .certificate-seal {
        color: var(--primary-color);
        font-size: 1.5rem;
        opacity: 0.7;
    }

    .certificate-benefits {
        padding: 8px 0;
    }

    .certificate-benefits-title {
        font-size: 1.5rem;
        font-weight: 700;
        color: var(--text-primary);
        margin: 0 0 32px 0;
    }

    .certificate-benefits-list {
        display: flex;
        flex-direction: column;
        gap: 24px;
    }

    .certificate-benefit-item {
        display: flex;
        gap: 16px;
        align-items: flex-start;
    }

    .benefit-icon {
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
        box-shadow: var(--shadow-sm);
    }

    .benefit-content h4 {
        font-size: 1.125rem;
        font-weight: 600;
        color: var(--text-primary);
        margin: 0 0 8px 0;
    }

    .benefit-content p {
        font-size: 0.95rem;
        color: var(--text-secondary);
        margin: 0;
        line-height: 1.5;
    }

    .certificate-cta {
        background: linear-gradient(135deg, var(--primary-light) 0%, rgba(145, 68, 255, 0.05) 100%);
        padding: 32px 48px;
        text-align: center;
        border-top: 1px solid var(--border-light);
    }

    .certificate-cta-content h4 {
        font-size: 1.375rem;
        font-weight: 700;
        color: var(--text-primary);
        margin: 0 0 12px 0;
    }

    .certificate-cta-content p {
        font-size: 1rem;
        color: var(--text-secondary);
        margin: 0;
        line-height: 1.5;
    }

    /* Video Testimonial Section */
    .video-testimonial-section {
        margin-top: 32px;
        padding-top: 32px;
        border-top: 1px solid var(--border-light);
    }

    .video-testimonial-header {
        text-align: center;
        margin-bottom: 32px;
    }

    .video-testimonial-header h3 {
        font-size: 1.75rem;
        font-weight: 700;
        color: var(--text-primary);
        margin-bottom: 12px;
    }

    .video-testimonial-header p {
        color: var(--text-secondary);
        font-size: 1.125rem;
        max-width: 600px;
        margin: 0 auto;
    }

    .video-testimonial-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
        gap: 24px;
        margin-bottom: 32px;
    }

    .video-testimonial-card {
        background: var(--bg-white);
        border: 1px solid var(--border-light);
        border-radius: 16px;
        overflow: hidden;
        transition: all 0.3s ease;
        box-shadow: var(--shadow-sm);
    }

    .video-testimonial-card:hover {
        transform: translateY(-4px);
        box-shadow: var(--shadow-lg);
        border-color: var(--primary-color);
    }

    .video-testimonial-player {
        position: relative;
        width: 100%;
        height: 200px;
        overflow: hidden;
        background: linear-gradient(135deg, var(--primary-light), rgba(145, 68, 255, 0.05));
        cursor: pointer;
    }

    .video-testimonial-player::before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        bottom: 0;
        background: rgba(0, 0, 0, 0.3);
        opacity: 0;
        transition: opacity 0.3s ease;
        z-index: 1;
    }

    .video-testimonial-card:hover .video-testimonial-player::before {
        opacity: 1;
    }

    .video-testimonial-player img {
        width: 100%;
        height: 100%;
        object-fit: cover;
        transition: transform 0.4s ease;
    }

    .video-testimonial-card:hover .video-testimonial-player img {
        transform: scale(1.05);
    }

    .video-play-button {
        position: absolute;
        top: 50%;
        left: 50%;
        transform: translate(-50%, -50%);
        width: 60px;
        height: 60px;
        background: rgba(145, 68, 255, 0.9);
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        color: white;
        font-size: 1.5rem;
        transition: all 0.3s ease;
        z-index: 2;
        box-shadow: 0 8px 32px rgba(145, 68, 255, 0.3);
    }

    .video-testimonial-card:hover .video-play-button {
        background: var(--primary-color);
        transform: translate(-50%, -50%) scale(1.1);
        box-shadow: 0 12px 40px rgba(145, 68, 255, 0.5);
    }

    .video-testimonial-content {
        padding: 24px;
    }

    .video-testimonial-info {
        display: flex;
        align-items: center;
        gap: 16px;
        margin-bottom: 16px;
    }

    .video-testimonial-avatar {
        width: 50px;
        height: 50px;
        border-radius: 50%;
        overflow: hidden;
        flex-shrink: 0;
        border: 3px solid var(--primary-light);
    }

    .video-testimonial-avatar img {
        width: 100%;
        height: 100%;
        object-fit: cover;
    }

    .video-testimonial-person h4 {
        margin: 0 0 4px 0;
        color: var(--text-primary);
        font-size: 1.125rem;
        font-weight: 600;
    }

    .video-testimonial-person p {
        margin: 0;
        color: var(--text-secondary);
        font-size: 0.875rem;
    }

    .video-testimonial-quote {
        color: var(--text-secondary);
        line-height: 1.6;
        font-style: italic;
        position: relative;
        padding-left: 20px;
    }

    .video-testimonial-quote::before {
        content: '"';
        position: absolute;
        left: 0;
        top: -5px;
        color: var(--primary-color);
        font-size: 2rem;
        font-weight: bold;
        font-family: Georgia, serif;
    }

    .video-testimonial-stats {
        display: flex;
        align-items: center;
        gap: 12px;
        margin-top: 16px;
        padding-top: 16px;
        border-top: 1px solid var(--border-light);
    }

    .video-testimonial-rating {
        display: flex;
        align-items: center;
        gap: 4px;
        color: #fbbf24;
    }

    .video-testimonial-duration {
        color: var(--text-muted);
        font-size: 0.875rem;
    }

    .video-testimonial-cta {
        text-align: center;
        margin-top: 32px;
    }

    .video-testimonial-cta .btn-primary-custom {
        display: inline-flex;
        width: auto;
        padding: 12px 24px;
        font-size: 1rem;
    }

    .video-testimonial-modal .modal-content {
        background: transparent;
        border: none;
    }

    .video-testimonial-modal .modal-body {
        padding: 0;
        border-radius: 12px;
        overflow: hidden;
    }

    .video-testimonial-modal .btn-close {
        position: absolute;
        top: 10px;
        right: 10px;
        background: white;
        border-radius: 50%;
        width: 40px;
        height: 40px;
        display: flex;
        align-items: center;
        justify-content: center;
        opacity: 0.8;
        transition: opacity 0.3s ease;
        z-index: 1050;
    }

    .video-testimonial-modal .btn-close:hover {
        opacity: 1;
    }

    .quick-nav {
        position: fixed;
        left: 20px;
        top: 50%;
        transform: translateY(-50%);
        z-index: 1000;
        background: var(--glass-bg);
        backdrop-filter: blur(15px);
        border: 1px solid var(--glass-border);
        border-radius: 50px;
        padding: 16px 8px;
        box-shadow: var(--shadow-lg);
        transition: all 0.3s ease;
        opacity: 0;
        visibility: hidden;
    }

    .quick-nav.visible {
        opacity: 1;
        visibility: visible;
    }

    .quick-nav-list {
        list-style: none;
        padding: 0;
        margin: 0;
        display: flex;
        flex-direction: column;
        gap: 8px;
    }

    .quick-nav-item {
        position: relative;
    }

    .quick-nav-link {
        display: flex;
        align-items: center;
        justify-content: center;
        width: 40px;
        height: 40px;
        border-radius: 50%;
        color: var(--text-muted);
        text-decoration: none;
        font-size: 1rem;
        transition: all 0.3s ease;
        position: relative;
    }

    .quick-nav-link:hover,
    .quick-nav-link.active {
        background: var(--primary-color);
        color: white;
        transform: scale(1.1);
        text-decoration: none;
    }

    .quick-nav-tooltip {
        position: absolute;
        left: 60px;
        top: 50%;
        transform: translateY(-50%);
        background: var(--text-primary);
        color: white;
        padding: 8px 12px;
        border-radius: 8px;
        font-size: 0.875rem;
        font-weight: 500;
        white-space: nowrap;
        opacity: 0;
        visibility: hidden;
        transition: all 0.3s ease;
        pointer-events: none;
    }

    .quick-nav-tooltip::before {
        content: '';
        position: absolute;
        right: 100%;
        top: 50%;
        transform: translateY(-50%);
        border: 6px solid transparent;
        border-right-color: var(--text-primary);
    }

    .quick-nav-link:hover .quick-nav-tooltip {
        opacity: 1;
        visibility: visible;
        left: 55px;
    }

    .quick-nav-mobile {
        display: none;
        position: fixed;
        bottom: 20px;
        left: 50%;
        transform: translateX(-50%);
        z-index: 1000;
        background: var(--glass-bg);
        backdrop-filter: blur(15px);
        border: 1px solid var(--glass-border);
        border-radius: 50px;
        padding: 12px 20px;
        box-shadow: var(--shadow-lg);
    }

    .quick-nav-mobile-list {
        list-style: none;
        padding: 0;
        margin: 0;
        display: flex;
        gap: 16px;
        align-items: center;
    }

    .quick-nav-mobile-link {
        display: flex;
        align-items: center;
        justify-content: center;
        width: 36px;
        height: 36px;
        border-radius: 50%;
        color: var(--text-muted);
        text-decoration: none;
        font-size: 0.9rem;
        transition: all 0.3s ease;
    }

    .quick-nav-mobile-link:hover,
    .quick-nav-mobile-link.active {
        background: var(--primary-color);
        color: white;
        transform: scale(1.1);
        text-decoration: none;
    }

    /* Course Projects Styles */
    .projects-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(350px, 1fr));
        gap: 24px;
        margin-bottom: 32px;
    }

    .project-card {
        background: var(--bg-light);
        border: 1px solid var(--border-light);
        border-radius: 16px;
        overflow: hidden;
        transition: all 0.3s ease;
        box-shadow: var(--shadow-sm);
    }

    .project-card:hover {
        transform: translateY(-4px);
        box-shadow: var(--shadow-lg);
        border-color: var(--primary-color);
    }

    .project-header {
        display: flex;
        align-items: center;
        gap: 20px;
        padding: 24px;
        background: var(--bg-white);
        border-bottom: 1px solid var(--border-light);
    }

    .project-number {
        width: 60px;
        height: 60px;
        background: linear-gradient(135deg, var(--primary-color), var(--primary-dark));
        border-radius: 12px;
        display: flex;
        align-items: center;
        justify-content: center;
        color: white;
        font-size: 1.25rem;
        font-weight: 700;
        flex-shrink: 0;
        box-shadow: 0 8px 20px rgba(145, 68, 255, 0.3);
    }

    .project-info {
        flex: 1;
    }

    .project-title {
        margin: 0 0 8px 0;
        color: var(--text-primary);
        font-size: 1.375rem;
        font-weight: 600;
        line-height: 1.3;
    }

    .project-type {
        margin: 0;
        color: var(--primary-color);
        font-size: 0.875rem;
        font-weight: 500;
        text-transform: uppercase;
        letter-spacing: 0.5px;
    }

    .project-content {
        padding: 24px;
    }

    .project-features {
        display: flex;
        flex-wrap: wrap;
        gap: 16px;
        margin-bottom: 20px;
    }

    .feature-item {
        display: flex;
        align-items: center;
        gap: 8px;
        color: var(--text-secondary);
        font-size: 0.875rem;
        font-weight: 500;
    }

    .feature-item i {
        color: var(--success-color);
        font-size: 1rem;
    }

    .project-description {
        color: var(--text-secondary);
        line-height: 1.6;
    }

    .project-description p {
        margin: 0;
    }

    .project-footer {
        padding: 20px 24px;
        background: var(--bg-light);
        border-top: 1px solid var(--border-light);
    }

    .project-status {
        display: flex;
        align-items: center;
        gap: 10px;
        color: var(--primary-color);
        font-weight: 500;
        font-size: 0.9rem;
    }

    .project-status i {
        font-size: 1.125rem;
    }

    .projects-summary {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
        gap: 24px;
        margin-top: 32px;
    }

    .summary-card {
        display: flex;
        gap: 20px;
        padding: 24px;
        background: var(--bg-white);
        border: 1px solid var(--border-light);
        border-radius: 12px;
        box-shadow: var(--shadow-sm);
    }

    .summary-icon {
        width: 60px;
        height: 60px;
        background: var(--primary-light);
        border-radius: 12px;
        display: flex;
        align-items: center;
        justify-content: center;
        color: var(--primary-color);
        font-size: 1.5rem;
        flex-shrink: 0;
    }

    .summary-content h4 {
        margin: 0 0 8px 0;
        color: var(--text-primary);
        font-size: 1.125rem;
        font-weight: 600;
    }

    .summary-content p {
        margin: 0;
        color: var(--text-secondary);
        line-height: 1.5;
        font-size: 0.95rem;
    }

    .empty-projects {
        text-align: center;
        padding: 48px;
        color: var(--text-muted);
    }

    .empty-projects i {
        font-size: 3rem;
        margin-bottom: 24px;
        opacity: 0.5;
        color: var(--text-muted);
    }

    .empty-projects h3 {
        color: var(--text-primary);
        margin-bottom: 12px;
    }

    .empty-projects p {
        color: var(--text-secondary);
    }

    /* Modern Instructor Styles */
    .instructor-category {
        margin-bottom: 48px;
    }

    .instructor-category:last-child {
        margin-bottom: 0;
    }

    .category-header {
        display: flex;
        align-items: center;
        gap: 20px;
        margin-bottom: 32px;
        padding: 24px;
        background: var(--bg-light);
        border-radius: 16px;
        border: 1px solid var(--border-light);
    }

    .category-badge {
        width: 60px;
        height: 60px;
        border-radius: 16px;
        display: flex;
        align-items: center;
        justify-content: center;
        color: white;
        font-size: 1.5rem;
        flex-shrink: 0;
        box-shadow: var(--shadow-md);
    }

    .lead-badge {
        background: linear-gradient(135deg, var(--primary-color), var(--primary-dark));
    }

    .support-badge {
        background: linear-gradient(135deg, var(--success-color), #059669);
    }

    .category-info h3 {
        margin: 0 0 8px 0;
        color: var(--text-primary);
        font-size: 1.5rem;
        font-weight: 700;
    }

    .category-info p {
        margin: 0;
        color: var(--text-secondary);
        font-size: 1rem;
        line-height: 1.5;
    }

    .modern-instructors-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(350px, 1fr));
        gap: 24px;
    }

    .support-grid {
        grid-template-columns: repeat(auto-fit, minmax(320px, 1fr));
    }

    .modern-instructor-card {
        background: var(--bg-white);
        border: 1px solid var(--border-light);
        border-radius: 16px;
        padding: 24px;
        transition: all 0.3s ease;
        box-shadow: var(--shadow-sm);
        position: relative;
        overflow: hidden;
    }

    .modern-instructor-card::before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        height: 4px;
        background: linear-gradient(90deg, var(--primary-color), var(--primary-dark));
        opacity: 0;
        transition: opacity 0.3s ease;
    }

    .modern-instructor-card:hover::before {
        opacity: 1;
    }

    .support-instructor::before {
        background: linear-gradient(90deg, var(--success-color), #059669);
    }

    .modern-instructor-card:hover {
        transform: translateY(-4px);
        box-shadow: var(--shadow-lg);
        border-color: var(--primary-color);
    }

    .support-instructor:hover {
        border-color: var(--success-color);
    }

    .instructor-header {
        display: flex;
        align-items: flex-start;
        gap: 16px;
        margin-bottom: 16px;
    }

    .instructor-avatar-wrapper {
        position: relative;
        flex-shrink: 0;
    }

    .instructor-avatar-modern {
        width: 64px;
        height: 64px;
        border-radius: 50%;
        object-fit: cover;
        border: 3px solid var(--border-light);
        transition: all 0.3s ease;
    }

    .lead-instructor .instructor-avatar-modern {
        border-color: var(--primary-color);
    }

    .support-instructor .instructor-avatar-modern {
        border-color: var(--success-color);
    }

    .instructor-status-badge {
        position: absolute;
        bottom: -2px;
        right: -2px;
        width: 24px;
        height: 24px;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        color: white;
        font-size: 0.75rem;
        border: 2px solid var(--bg-white);
    }

    .lead-status {
        background: linear-gradient(135deg, var(--primary-color), var(--primary-dark));
    }

    .support-status {
        background: linear-gradient(135deg, var(--success-color), #059669);
    }

    .instructor-basic-info {
        flex: 1;
        min-width: 0;
    }

    .instructor-name {
        margin: 0 0 4px 0;
        color: var(--text-primary);
        font-size: 1.25rem;
        font-weight: 600;
        line-height: 1.3;
    }

    .instructor-role {
        display: inline-block;
        padding: 4px 12px;
        border-radius: 20px;
        font-size: 0.75rem;
        font-weight: 600;
        text-transform: uppercase;
        letter-spacing: 0.5px;
        margin-bottom: 8px;
    }

    .lead-role {
        background: var(--primary-light);
        color: var(--primary-color);
    }

    .support-role {
        background: rgba(16, 185, 129, 0.1);
        color: var(--success-color);
    }

    .instructor-title {
        margin: 0;
        color: var(--text-secondary);
        font-size: 0.9rem;
        font-weight: 500;
    }

    .instructor-details {
        padding-top: 16px;
        border-top: 1px solid var(--border-light);
    }

    .instructor-bio {
        margin: 0 0 12px 0;
        color: var(--text-secondary);
        font-size: 0.9rem;
        line-height: 1.5;
    }

    .instructor-qualification {
        margin: 0;
        color: var(--text-muted);
        font-size: 0.85rem;
        line-height: 1.4;
        font-style: italic;
    }

    /* Mobile Sticky Bottom Bar */
    .mobile-sticky-bar {
        display: none;
        position: fixed;
        bottom: 0;
        left: 0;
        right: 0;
        z-index: 1000;
        background: rgba(255, 255, 255, 0.95);
        backdrop-filter: blur(20px);
        border-top: 1px solid var(--glass-border);
        padding: 16px 20px;
        box-shadow: 0 -8px 32px rgba(0, 0, 0, 0.1);
        transform: translateY(0);
        transition: transform 0.3s ease;
    }

    .mobile-sticky-bar.hidden {
        transform: translateY(100%);
    }

    .sticky-bar-content {
        display: flex;
        align-items: center;
        gap: 16px;
        max-width: 100%;
    }

    .sticky-course-info {
        flex: 1;
        min-width: 0;
    }

    .sticky-course-title {
        font-size: 0.9rem;
        font-weight: 600;
        color: var(--text-primary);
        margin: 0 0 4px 0;
        line-height: 1.3;
        overflow: hidden;
        text-overflow: ellipsis;
        white-space: nowrap;
    }

    .sticky-price-info {
        display: flex;
        align-items: center;
        gap: 8px;
        flex-wrap: wrap;
    }

    .sticky-current-price {
        font-size: 1.1rem;
        font-weight: 700;
        color: var(--success-color);
        margin: 0;
    }

    .sticky-original-price {
        font-size: 0.85rem;
        color: var(--text-muted);
        text-decoration: line-through;
        margin: 0;
    }

    .sticky-discount-badge {
        background: var(--danger-color);
        color: white;
        padding: 2px 6px;
        border-radius: 8px;
        font-size: 0.7rem;
        font-weight: 600;
    }

    .sticky-free-price {
        color: var(--success-color);
        font-weight: 700;
        font-size: 1.1rem;
    }

    .sticky-actions {
        display: flex;
        gap: 8px;
        flex-shrink: 0;
    }

    .sticky-btn-primary {
        background: var(--primary-color);
        border: none;
        color: white;
        padding: 12px 20px;
        border-radius: 12px;
        font-weight: 600;
        font-size: 0.9rem;
        text-decoration: none;
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 6px;
        min-width: 120px;
        transition: all 0.3s ease;
        box-shadow: 0 4px 12px rgba(145, 68, 255, 0.3);
        white-space: nowrap;
    }

    .sticky-btn-primary:hover {
        background: var(--primary-dark);
        transform: translateY(-1px);
        box-shadow: 0 6px 16px rgba(145, 68, 255, 0.4);
        color: white;
        text-decoration: none;
    }

    .sticky-btn-secondary {
        background: var(--bg-white);
        border: 2px solid var(--primary-color);
        color: var(--primary-color);
        padding: 10px 16px;
        border-radius: 12px;
        font-weight: 500;
        font-size: 0.85rem;
        text-decoration: none;
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 6px;
        transition: all 0.3s ease;
        white-space: nowrap;
    }

    .sticky-btn-secondary:hover {
        background: var(--primary-light);
        color: var(--primary-color);
        text-decoration: none;
        transform: translateY(-1px);
    }

    .sticky-subscription-btn {
        background: linear-gradient(135deg, #fbbf24, #f59e0b);
        border: none;
        color: white;
        padding: 12px 20px;
        border-radius: 12px;
        font-weight: 600;
        font-size: 0.9rem;
        text-decoration: none;
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 6px;
        min-width: 120px;
        transition: all 0.3s ease;
        box-shadow: 0 4px 12px rgba(251, 191, 36, 0.3);
        white-space: nowrap;
    }

    .sticky-subscription-btn:hover {
        background: linear-gradient(135deg, #f59e0b, #d97706);
        transform: translateY(-1px);
        box-shadow: 0 6px 16px rgba(251, 191, 36, 0.4);
        color: white;
        text-decoration: none;
    }

    /* Add bottom padding to prevent content overlap */
    .mobile-content-padding {
        padding-bottom: 100px;
    }

    /* Mobile Featured Section - Hidden by default, shown only on mobile */
    .mobile-featured-section {
        display: none;
        background: var(--bg-white);
        border: 1px solid var(--border-light);
        border-radius: 20px;
        overflow: hidden;
        margin: 24px 0;
        box-shadow: 0 8px 32px rgba(145, 68, 255, 0.12);
        position: relative;
    }

    .mobile-featured-section::before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        height: 4px;
        background: linear-gradient(90deg, var(--primary-color), var(--primary-dark), #f59e0b);
        border-radius: 20px 20px 0 0;
    }

    .mobile-course-preview {
        position: relative;
        width: 100%;
        height: 220px;
        overflow: hidden;
        cursor: pointer;
        background: linear-gradient(135deg, var(--primary-light), rgba(145, 68, 255, 0.05));
    }

    .mobile-course-preview::after {
        content: '';
        position: absolute;
        bottom: 0;
        left: 0;
        right: 0;
        height: 60px;
        background: linear-gradient(to top, rgba(0,0,0,0.3), transparent);
        pointer-events: none;
    }

    .mobile-course-preview img {
        width: 100%;
        height: 100%;
        object-fit: cover;
        transition: transform 0.4s ease;
        filter: brightness(0.95);
    }

    .mobile-course-preview:hover img {
        transform: scale(1.05);
        filter: brightness(1);
    }

    .mobile-play-overlay {
        position: absolute;
        top: 50%;
        left: 50%;
        transform: translate(-50%, -50%);
        width: 70px;
        height: 70px;
        background: rgba(145, 68, 255, 0.95);
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        color: white;
        font-size: 1.75rem;
        transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
        backdrop-filter: blur(15px);
        border: 3px solid rgba(255, 255, 255, 0.4);
        box-shadow: 0 8px 32px rgba(145, 68, 255, 0.3);
    }

    .mobile-course-preview:hover .mobile-play-overlay {
        background: var(--primary-color);
        transform: translate(-50%, -50%) scale(1.15);
        box-shadow: 0 12px 40px rgba(145, 68, 255, 0.5);
        border-color: rgba(255, 255, 255, 0.6);
    }

    .mobile-course-preview:active .mobile-play-overlay {
        transform: translate(-50%, -50%) scale(1.05);
    }

    .mobile-pricing-section {
        padding: 28px 24px 24px;
        background: linear-gradient(135deg, rgba(145, 68, 255, 0.02), rgba(145, 68, 255, 0.01));
    }

    .mobile-price-display {
        text-align: center;
        margin-bottom: 28px;
        position: relative;
    }

    .mobile-price-display::before {
        content: '';
        position: absolute;
        top: -15px;
        left: 50%;
        transform: translateX(-50%);
        width: 60px;
        height: 3px;
        background: linear-gradient(90deg, var(--primary-color), var(--primary-dark));
        border-radius: 2px;
    }

    .mobile-current-price {
        font-size: 2.25rem;
        font-weight: 800;
        background: linear-gradient(135deg, var(--primary-color), var(--primary-dark));
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
        background-clip: text;
        margin-bottom: 8px;
        text-shadow: 0 2px 4px rgba(145, 68, 255, 0.1);
    }

    .mobile-original-price {
        font-size: 1.125rem;
        color: var(--text-muted);
        text-decoration: line-through;
        margin-right: 12px;
        opacity: 0.8;
    }

    .mobile-discount-badge {
        background: linear-gradient(135deg, var(--success-color), #059669);
        color: white;
        padding: 6px 16px;
        border-radius: 25px;
        font-size: 0.875rem;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 0.5px;
        box-shadow: 0 4px 12px rgba(16, 185, 129, 0.3);
        animation: pulse-glow 2s infinite;
    }

    @keyframes pulse-glow {
        0%, 100% {
            box-shadow: 0 4px 12px rgba(16, 185, 129, 0.3);
        }
        50% {
            box-shadow: 0 6px 20px rgba(16, 185, 129, 0.5);
        }
    }

    .mobile-purchase-buttons {
        display: flex;
        flex-direction: column;
        gap: 16px;
        margin-bottom: 28px;
    }

    .mobile-btn-primary-custom,
    .mobile-btn-secondary-custom {
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 10px;
        padding: 16px 28px;
        border-radius: 16px;
        font-weight: 700;
        font-size: 1.05rem;
        text-decoration: none;
        transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
        border: none;
        cursor: pointer;
        text-align: center;
        position: relative;
        overflow: hidden;
    }

    .mobile-btn-primary-custom {
        background: linear-gradient(135deg, var(--primary-color), var(--primary-dark));
        color: white;
        box-shadow: 0 6px 20px rgba(145, 68, 255, 0.3);
    }

    .mobile-btn-primary-custom::before {
        content: '';
        position: absolute;
        top: 0;
        left: -100%;
        width: 100%;
        height: 100%;
        background: linear-gradient(90deg, transparent, rgba(255,255,255,0.2), transparent);
        transition: left 0.6s;
    }

    .mobile-btn-primary-custom:hover::before {
        left: 100%;
    }

    .mobile-btn-primary-custom:hover {
        background: linear-gradient(135deg, var(--primary-dark), #6d28d9);
        transform: translateY(-3px);
        box-shadow: 0 12px 35px rgba(145, 68, 255, 0.5);
        color: white;
    }

    .mobile-btn-primary-custom:active {
        transform: translateY(-1px);
        box-shadow: 0 6px 20px rgba(145, 68, 255, 0.4);
    }

    .mobile-btn-secondary-custom {
        background: var(--bg-white);
        color: var(--primary-color);
        border: 2px solid var(--primary-color);
        box-shadow: 0 4px 12px rgba(145, 68, 255, 0.1);
    }

    .mobile-btn-secondary-custom:hover {
        background: var(--primary-light);
        transform: translateY(-3px);
        color: var(--primary-color);
        box-shadow: 0 8px 25px rgba(145, 68, 255, 0.2);
        border-color: var(--primary-dark);
    }

    .mobile-btn-secondary-custom:active {
        transform: translateY(-1px);
    }

    .mobile-subscription-marketing {
        border-top: 1px solid var(--border-light);
        padding-top: 28px;
        position: relative;
    }

    .mobile-subscription-marketing::before {
        content: '';
        position: absolute;
        top: 0;
        left: 50%;
        transform: translateX(-50%);
        width: 80px;
        height: 1px;
        background: linear-gradient(90deg, transparent, var(--primary-color), transparent);
    }

    .mobile-subscription-card {
        background: linear-gradient(135deg, var(--primary-light), rgba(145, 68, 255, 0.08));
        border: 2px solid rgba(145, 68, 255, 0.15);
        border-radius: 16px;
        padding: 24px;
        position: relative;
        overflow: hidden;
    }

    .mobile-subscription-card::before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        height: 3px;
        background: linear-gradient(90deg, var(--primary-color), #f59e0b, var(--success-color));
    }

    .mobile-subscription-header {
        display: flex;
        align-items: center;
        gap: 12px;
        margin-bottom: 16px;
    }

    .mobile-subscription-icon {
        color: var(--primary-color);
        font-size: 1.25rem;
    }

    .mobile-subscription-header h4 {
        color: var(--text-primary);
        font-size: 1.125rem;
        font-weight: 600;
        margin: 0;
    }

    .mobile-subscription-content p {
        color: var(--text-secondary);
        margin-bottom: 16px;
        line-height: 1.5;
    }

    .mobile-subscription-benefits {
        list-style: none;
        padding: 0;
        margin: 0 0 20px 0;
    }

    .mobile-subscription-benefits li {
        display: flex;
        align-items: center;
        gap: 8px;
        color: var(--text-secondary);
        margin-bottom: 8px;
        font-size: 0.9rem;
    }

    .mobile-subscription-benefits li i {
        color: var(--success-color);
        font-size: 0.875rem;
    }

    .mobile-subscription-btn {
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 10px;
        width: 100%;
        padding: 14px 24px;
        background: linear-gradient(135deg, var(--primary-color), var(--primary-dark));
        color: white;
        text-decoration: none;
        border-radius: 14px;
        font-weight: 700;
        font-size: 1rem;
        transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
        position: relative;
        overflow: hidden;
        box-shadow: 0 6px 20px rgba(145, 68, 255, 0.3);
    }

    .mobile-subscription-btn::before {
        content: '';
        position: absolute;
        top: 0;
        left: -100%;
        width: 100%;
        height: 100%;
        background: linear-gradient(90deg, transparent, rgba(255,255,255,0.2), transparent);
        transition: left 0.6s;
    }

    .mobile-subscription-btn:hover::before {
        left: 100%;
    }

    .mobile-subscription-btn:hover {
        background: linear-gradient(135deg, var(--primary-dark), #6d28d9);
        transform: translateY(-3px);
        color: white;
        box-shadow: 0 12px 35px rgba(145, 68, 255, 0.5);
    }

    .mobile-subscription-btn:active {
        transform: translateY(-1px);
        box-shadow: 0 6px 20px rgba(145, 68, 255, 0.4);
    }

    @media (max-width: 1024px) {
        .sidebar-card {
            position: static;
            margin-top: 32px;
        }
        .course-title {
            font-size: 2.25rem;
        }

        .course-meta {
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
        }
    }

    @media (max-width: 768px) {
        .course-details {
            padding: 24px 0;
        }

        .course-hero {
            padding: 28px;
        }

        .hero-top-section {
            flex-direction: column;
            align-items: stretch;
            gap: 16px;
        }

        .hero-right-actions {
            justify-content: space-between;
            align-items: center;
        }

        /* Show mobile featured section only on mobile */
        .mobile-featured-section {
            display: block;
        }

        /* Hide original sidebar on mobile */
        .sidebar-card {
            display: none !important;
        }

        .course-badges-container {
            gap: 8px;
            margin-bottom: 16px;
        }

        .course-badge {
            padding: 6px 14px;
            font-size: 0.8rem;
            letter-spacing: 0.3px;
        }

        .batch-indicator {
            padding: 6px 14px;
            font-size: 0.8rem;
            letter-spacing: 0.2px;
        }

        .enrollment-stats {
            gap: 8px;
            margin-bottom: 12px;
        }

        .enrollment-stat {
            font-size: 0.75rem;
            padding: 6px 12px;
        }

        .course-title {
            font-size: 2rem;
        }

        .course-meta {
            grid-template-columns: 1fr;
            gap: 16px;
        }

        .instructor-card {
            flex-direction: column;
            text-align: center;
            gap: 16px;
        }

        .section-title {
            font-size: 1.5rem;
        }

        .content-section {
            padding: 24px;
        }

        .lesson-item {
            flex-direction: column;
            align-items: flex-start;
            gap: 12px;
            padding: 16px 0;
        }

        .lesson-info {
            width: 100%;
        }

        .lesson-actions {
            width: 100%;
            justify-content: flex-end;
            flex-wrap: nowrap;
        }

        .view-btn,
        .upgrade-btn {
            font-size: 0.75rem;
            padding: 6px 12px;
        }

        .view-btn i,
        .upgrade-btn i {
            font-size: 0.7rem;
        }

        .lesson-details h5 {
            -webkit-line-clamp: 3;
        }

        .curriculum-summary {
            padding: 20px;
        }

        .curriculum-stat {
            font-size: 0.9rem;
        }

        .subscription-card {
            padding: 20px;
        }

        .subscription-header h4 {
            font-size: 1rem;
        }

        .subscription-benefits li {
            font-size: 0.85rem;
        }

        .subscription-btn {
            padding: 10px 16px;
            font-size: 0.9rem;
        }

        .certificate-header {
            flex-direction: column;
            text-align: center;
            padding: 32px 24px 24px;
            gap: 20px;
        }

        .certificate-main-title {
            font-size: 1.75rem;
        }

        .certificate-subtitle {
            font-size: 1rem;
        }

        .certificate-content-grid {
            grid-template-columns: 1fr;
            gap: 32px;
            padding: 32px 24px;
        }

        .certificate-mockup {
            max-width: 280px;
            padding: 20px;
        }

        .certificate-benefits-list {
            gap: 20px;
        }

        .certificate-benefit-item {
            gap: 12px;
        }

        .benefit-icon {
            width: 40px;
            height: 40px;
            font-size: 1.125rem;
        }

        .benefit-content h4 {
            font-size: 1rem;
        }

        .benefit-content p {
            font-size: 0.9rem;
        }

        .certificate-cta {
            padding: 24px;
        }

        .certificate-cta-content h4 {
            font-size: 1.25rem;
        }

        .certificate-cta-content p {
            font-size: 0.95rem;
        }

        /* Video Testimonial Responsive */
        .video-testimonial-grid {
            grid-template-columns: 1fr;
            gap: 20px;
        }

        .video-testimonial-player {
            height: 180px;
        }

        .video-testimonial-header h3 {
            font-size: 1.5rem;
        }

        .video-testimonial-header p {
            font-size: 1rem;
        }

        .quick-nav {
            display: none !important;
        }

        .quick-nav-mobile {
            display: block;
        }

        .projects-grid {
            grid-template-columns: 1fr;
            gap: 20px;
        }

        .project-header {
            flex-direction: column;
            text-align: center;
            gap: 16px;
            padding: 20px;
        }

        .project-features {
            flex-direction: column;
            gap: 12px;
        }

        .projects-summary {
            grid-template-columns: 1fr;
            gap: 20px;
        }

        .summary-card {
            flex-direction: column;
            text-align: center;
            gap: 16px;
            padding: 20px;
        }

        .category-header {
            flex-direction: column;
            text-align: center;
            gap: 16px;
            padding: 20px;
        }

        .category-info h3 {
            font-size: 1.25rem;
        }

        .modern-instructors-grid {
            grid-template-columns: 1fr;
            gap: 20px;
        }

        .support-grid {
            grid-template-columns: 1fr;
        }

        .instructor-header {
            flex-direction: column;
            text-align: center;
            gap: 12px;
        }

        .instructor-avatar-modern {
            width: 56px;
            height: 56px;
        }

        .instructor-name {
            font-size: 1.125rem;
        }

        /* Show mobile sticky bar only on mobile */
        .mobile-sticky-bar {
            display: block;
        }

        /* Add padding to prevent overlap */
        .course-details {
            padding-bottom: 100px;
        }

        /* Adjust sticky bar for smaller screens */
        .sticky-bar-content {
            gap: 12px;
        }

        .sticky-course-title {
            font-size: 0.85rem;
        }

        .sticky-current-price {
            font-size: 1rem;
        }

        .sticky-btn-primary {
            padding: 10px 16px;
            font-size: 0.85rem;
            min-width: 100px;
        }

        .sticky-btn-secondary {
            padding: 8px 12px;
            font-size: 0.8rem;
        }
    }

    @media (max-width: 480px) {
        .course-hero {
            padding: 20px;
        }

        .hero-top-section {
            gap: 12px;
        }

        .hero-right-actions {
            flex-direction: row;
            justify-content: space-between;
        }

        .course-badges-container {
            gap: 6px;
            margin-bottom: 12px;
        }

        .course-badge {
            padding: 6px 12px;
            font-size: 0.75rem;
            letter-spacing: 0.2px;
        }

        .batch-indicator {
            font-size: 0.75rem;
            padding: 6px 12px;
            letter-spacing: 0.1px;
        }

        .enrollment-stats {
            gap: 6px;
            margin-bottom: 10px;
        }

        .enrollment-stat {
            font-size: 0.7rem;
            padding: 5px 10px;
        }

        .enrollment-stat i {
            font-size: 0.65rem;
        }

        .bookmark-button {
            width: 40px;
            height: 40px;
        }

        .share-button {
            width: 40px;
            height: 40px;
        }

        .share-dropdown {
            min-width: 260px;
            right: -20px;
        }

        .course-title {
            font-size: 1.75rem;
        }

        .meta-item {
            padding: 16px;
        }

        /* Video Testimonial Mobile */
        .video-testimonial-player {
            height: 160px;
        }

        .video-play-button {
            width: 50px;
            height: 50px;
            font-size: 1.25rem;
        }

        .video-testimonial-content {
            padding: 20px;
        }

        .video-testimonial-info {
            flex-direction: column;
            text-align: center;
            gap: 12px;
        }

        .video-testimonial-avatar {
            width: 60px;
            height: 60px;
        }

        /* Extra small screens - optimize sticky bar */
        .mobile-sticky-bar {
            padding: 12px 16px;
        }

        .sticky-bar-content {
            gap: 8px;
        }

        .sticky-course-title {
            font-size: 0.8rem;
            line-height: 1.2;
        }

        .sticky-current-price {
            font-size: 0.9rem;
        }

        .sticky-btn-primary {
            padding: 8px 12px;
            font-size: 0.8rem;
            min-width: 80px;
        }

        .sticky-btn-secondary {
            padding: 6px 10px;
            font-size: 0.75rem;
        }

        .sticky-subscription-btn {
            padding: 8px 12px;
            font-size: 0.8rem;
            min-width: 80px;
        }

        /* Stack buttons vertically on very small screens if needed */
        .sticky-actions {
            flex-direction: column;
            gap: 6px;
            min-width: 100px;
        }
    }
    
    
    .video-testimonial-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
        gap: 20px;
        margin: 30px 0;
    }
    
    .video-testimonial-card {
        background: #000;
        border-radius: 10px;
        overflow: hidden;
        box-shadow: 0 4px 15px rgba(0,0,0,0.2);
    }
    
    .video-testimonial-player {
        position: relative;
        width: 100%;
        padding-bottom: 56.25%; /* 16:9 Aspect Ratio */
        height: 0;
        overflow: hidden;
        background: #000;
    }
    
    .video-testimonial-player iframe {
        position: absolute;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        border: none;
        z-index: 1;
    }
</style>
@endpush

@section('content')
<!-- Quick Navigation -->
<nav class="quick-nav" id="quickNav">
    <ul class="quick-nav-list">
        <li class="quick-nav-item">
            <a href="#course-overview" class="quick-nav-link" data-section="course-overview">
                <i class="fas fa-home"></i>
                <span class="quick-nav-tooltip">Course Overview</span>
            </a>
        </li>
        <li class="quick-nav-item">
            <a href="#what-youll-learn" class="quick-nav-link" data-section="what-youll-learn">
                <i class="fas fa-graduation-cap"></i>
                <span class="quick-nav-tooltip">What You'll Learn</span>
            </a>
        </li>
        <li class="quick-nav-item">
            <a href="#curriculum" class="quick-nav-link" data-section="curriculum">
                <i class="fas fa-list-alt"></i>
                <span class="quick-nav-tooltip">Curriculum</span>
            </a>
        </li>
        <li class="quick-nav-item">
            <a href="#projects" class="quick-nav-link" data-section="projects">
                <i class="fas fa-project-diagram"></i>
                <span class="quick-nav-tooltip">Projects</span>
            </a>
        </li>
        <li class="quick-nav-item">
            <a href="#instructors" class="quick-nav-link" data-section="instructors">
                <i class="fas fa-chalkboard-teacher"></i>
                <span class="quick-nav-tooltip">Instructors</span>
            </a>
        </li>
        <li class="quick-nav-item">
            <a href="#certificate" class="quick-nav-link" data-section="certificate">
                <i class="fas fa-certificate"></i>
                <span class="quick-nav-tooltip">Certificate</span>
            </a>
        </li>
        <li class="quick-nav-item">
            <a href="#video-testimonials" class="quick-nav-link" data-section="video-testimonials">
                <i class="fas fa-video"></i>
                <span class="quick-nav-tooltip">Video Testimonials</span>
            </a>
        </li>
        <li class="quick-nav-item">
            <a href="#reviews" class="quick-nav-link" data-section="reviews">
                <i class="fas fa-star"></i>
                <span class="quick-nav-tooltip">Reviews</span>
            </a>
        </li>
        <li class="quick-nav-item">
            <a href="#faq" class="quick-nav-link" data-section="faq">
                <i class="fas fa-question-circle"></i>
                <span class="quick-nav-tooltip">FAQ</span>
            </a>
        </li>
    </ul>
</nav>

<!-- Mobile Quick Navigation -->
<nav class="quick-nav-mobile" id="quickNavMobile">
    <ul class="quick-nav-mobile-list">
        <li><a href="#course-overview" class="quick-nav-mobile-link" data-section="course-overview"><i class="fas fa-home"></i></a></li>
        <li><a href="#what-youll-learn" class="quick-nav-mobile-link" data-section="what-youll-learn"><i class="fas fa-graduation-cap"></i></a></li>
        <li><a href="#curriculum" class="quick-nav-mobile-link" data-section="curriculum"><i class="fas fa-list-alt"></i></a></li>
        <li><a href="#projects" class="quick-nav-mobile-link" data-section="projects"><i class="fas fa-project-diagram"></i></a></li>
        <li><a href="#instructors" class="quick-nav-mobile-link" data-section="instructors"><i class="fas fa-chalkboard-teacher"></i></a></li>
        <li><a href="#certificate" class="quick-nav-mobile-link" data-section="certificate"><i class="fas fa-certificate"></i></a></li>
        <li><a href="#video-testimonials" class="quick-nav-mobile-link" data-section="video-testimonials"><i class="fas fa-video"></i></a></li>
        <li><a href="#reviews" class="quick-nav-mobile-link" data-section="reviews"><i class="fas fa-star"></i></a></li>
        <li><a href="#faq" class="quick-nav-mobile-link" data-section="faq"><i class="fas fa-question-circle"></i></a></li>
    </ul>
</nav>

<div class="course-details">
    <div class="container">
        <!-- Course Hero Section -->
        <div class="course-hero" id="course-overview">
            <div class="hero-top-section">
                <div class="hero-left-content">
                    <div class="course-badges-container">
                        <div class="course-badge">
                            <i class="fas fa-graduation-cap"></i>
                            {{ ucfirst($course->type ?? 'Course') }}
                        </div>

                        @if($course->activeBatch)
                            <div class="batch-indicator">
                                <i class="fas fa-users"></i>
                                Batch #{{ $course->activeBatch->batch_number }}
                            </div>
                        @endif
                    </div>

                    @if($course->activeBatch)
                        <!-- Enrollment Statistics -->
                        <div class="enrollment-stats">
                            <div class="enrollment-stat current-batch">
                                <i class="fas fa-user-graduate"></i>
                                <span class="stat-number">{{ $course->current_batch_enrolled_students }}</span>
                                <span>students in current batch</span>
                            </div>
                        </div>
                    @endif

                    <h1 class="course-title">{{ $course->title }}</h1>
                </div>

                <!-- Mobile Featured Video and Subscription Section (Mobile Only) -->
                <div class="mobile-featured-section">
                    <!-- Course Preview for Mobile -->
                    <div class="mobile-course-preview" data-bs-toggle="modal" data-bs-target="#ShowCourseIntro">
                        @if($course->image)
                            <img src="{{ asset($course->image) }}" alt="{{ $course->title }}" style="object-fit: cover;">
                        @else
                            <img src="{{ \App\Constants\Constants::DEFAULT_IMAGE_PATH }}" alt="{{ $course->title }}">
                        @endif
                        @if($course->intro_video)
                        <div class="mobile-play-overlay">
                            <i class="fas fa-play"></i>
                        </div>
                        @endif
                    </div>

                    <!-- Mobile Pricing Section -->
                    <div class="mobile-pricing-section">
                        <div class="mobile-price-display">
                            @if($course->price != null)
                                @if($course->discount_price)
                                    <div class="mobile-current-price">
                                        BDT {{ number_format($course->price - ($course->price * $course->discount_price / 100)) }}
                                    </div>
                                    <div style="text-align: center; margin-bottom: 15px;">
                                        <span class="mobile-original-price">BDT {{ number_format($course->price) }}</span>
                                        <span class="mobile-discount-badge">{{ $course->discount_price }}% OFF</span>
                                    </div>
                                @else
                                    <div class="mobile-current-price">BDT {{ number_format($course->price) }}</div>
                                @endif
                            @else
                                <div class="mobile-current-price" style="color: var(--success-color);">Free</div>
                            @endif
                        </div>

                        <!-- Mobile Purchase Buttons -->
                        <div class="mobile-purchase-buttons">
                            @if(auth()->guard('student')->check())
                                @php
                                    $student = auth()->guard('student')->user();
                                    $hasSubscription = $student->hasActiveSubscription();
                                    $hasPurchased = $purchaseStudent ? true : false;
                                @endphp

                                @if($hasSubscription)
                                    <a href="{{ route('student.course.view', $course->id) }}" class="mobile-btn-primary-custom">
                                        <i class="fas fa-crown"></i>
                                        সাবস্ক্রিপশন দিয়ে অ্যাক্সেস করুন
                                    </a>
                                @elseif($hasPurchased)
                                    <a href="{{ route('student.course.view', $course->id) }}" class="mobile-btn-primary-custom">
                                        <i class="fas fa-play-circle"></i>
                                        শেখা চালিয়ে যান
                                    </a>
                                @else
                                    <a href="{{ url('own/'.$course->id.'/'.$course->price.'/checkout') }}" class="mobile-btn-primary-custom">
                                        <i class="fas fa-shopping-cart"></i>
                                        এই কোর্সে ভর্তি হন
                                    </a>
                                    <a href="{{ route('subscriptions.plans') }}" class="mobile-btn-secondary-custom">
                                        <i class="fas fa-crown"></i>
                                        সব কোর্সের জন্য সাবস্ক্রিপশন নিন
                                    </a>
                                @endif
                            @else
                                <a href="{{ url('own/'.$course->id.'/'.$course->price.'/checkout') }}" class="mobile-btn-primary-custom">
                                    <i class="fas fa-shopping-cart"></i>
                                    এই কোর্সে ভর্তি হন
                                </a>
                            @endif
                        </div>

                        <!-- Mobile Subscription Marketing for Non-Authenticated Users -->
                        @if(!auth()->guard('student')->check())
                        <div class="mobile-subscription-marketing">
                            <div class="mobile-subscription-card">
                                <div class="mobile-subscription-header">
                                    <i class="fas fa-crown mobile-subscription-icon"></i>
                                    <h4>সাবস্ক্রিপশন দিয়ে সব কোর্স পান</h4>
                                </div>
                                <div class="mobile-subscription-content">
                                    <p>এই কোর্স এবং <strong>অন্য সব কোর্স</strong> একটি সাবস্ক্রিপশন দিয়ে অ্যাক্সেস করুন।</p>
                                    <ul class="mobile-subscription-benefits">
                                        <li><i class="fas fa-check"></i> সব কোর্সে সীমাহীন অ্যাক্সেস</li>
                                        <li><i class="fas fa-check"></i> নিয়মিত নতুন কোর্স যোগ হয়</li>
                                        <li><i class="fas fa-check"></i> আলাদা কেনার চেয়ে টাকা সাশ্রয়</li>
                                    </ul>
                                    <a href="{{ route('subscriptions.plans') }}" class="mobile-subscription-btn">
                                        <i class="fas fa-crown"></i>
                                        সাবস্ক্রিপশন প্ল্যান দেখুন
                                    </a>
                                </div>
                            </div>
                        </div>
                        @endif
                    </div>
                </div>

                <div class="hero-right-actions">
                    <div class="share-button" onclick="toggleShareDropdown({{ $course->id }})" data-course-id="{{ $course->id }}">
                        <i class="fas fa-share-alt"></i>
                        <div class="share-tooltip">Share Course</div>

                        <!-- Share Dropdown -->
                        <div class="share-dropdown" id="share-dropdown-{{ $course->id }}">
                            <div class="share-dropdown-header">Share this course</div>
                            <div class="share-options">
                                <div class="share-option copy-link" onclick="copyToClipboard('{{ url()->current() }}')">
                                    <i class="fas fa-link"></i>
                                    <span>Copy course link</span>
                                </div>
                                <a href="#" class="share-option facebook" onclick="shareOnFacebook('{{ url()->current() }}', '{{ addslashes($course->title) }}')">
                                    <i class="fab fa-facebook-f"></i>
                                    <span>Share on Facebook</span>
                                </a>
                                <a href="#" class="share-option twitter" onclick="shareOnTwitter('{{ url()->current() }}', '{{ addslashes($course->title) }}')">
                                    <i class="fab fa-twitter"></i>
                                    <span>Share on Twitter</span>
                                </a>
                                <a href="#" class="share-option linkedin" onclick="shareOnLinkedIn('{{ url()->current() }}', '{{ addslashes($course->title) }}')">
                                    <i class="fab fa-linkedin-in"></i>
                                    <span>Share on LinkedIn</span>
                                </a>
                                <a href="#" class="share-option whatsapp" onclick="shareOnWhatsApp('{{ url()->current() }}', '{{ addslashes($course->title) }}')">
                                    <i class="fab fa-whatsapp"></i>
                                    <span>Share on WhatsApp</span>
                                </a>
                                <a href="mailto:?subject={{ urlencode($course->title) }}&body={{ urlencode('Check out this course: ' . url()->current()) }}" class="share-option email">
                                    <i class="fas fa-envelope"></i>
                                    <span>Share via Email</span>
                                </a>
                            </div>
                        </div>
                    </div>

                    <div class="bookmark-button" onclick="toggleBookmark({{ $course->id }})" data-course-id="{{ $course->id }}">
                        <i class="far fa-bookmark" id="bookmark-icon-{{ $course->id }}"></i>
                        <div class="bookmark-tooltip">Add to Bookmark</div>
                    </div>
                </div>
            </div>

            <div class="course-rating">
                <div class="rating-stars">
                    @for($i = 1; $i <= 5; $i++)
                        @if($i <= ($averageRating ?? 0))
                            <i class="fas fa-star"></i>
                        @else
                            <i class="far fa-star"></i>
                        @endif
                    @endfor
                </div>
                <span>{{ $averageRating ?? 0 }} ({{ count($reviews) }} reviews)</span>
            </div>

            <div class="course-meta">
                <div class="meta-item">
                    <div class="meta-icon">
                        <i class="fas fa-users"></i>
                    </div>
                    <div>
                        <div style="font-weight: 600; color: var(--text-primary);">Students Enrolled</div>
                        <div style="color: var(--text-secondary);">{{ $course->total_enrolled_students ?? 0 }}</div>
                    </div>
                </div>

                <div class="meta-item">
                    <div class="meta-icon">
                        <i class="fas fa-clock"></i>
                    </div>
                    <div>
                        <div style="font-weight: 600; color: var(--text-primary);">Duration</div>
                        <div style="color: var(--text-secondary);">{{ $course->duration ?? 'Self-paced' }}</div>
                    </div>
                </div>

                <div class="meta-item">
                    <div class="meta-icon">
                        <i class="fas fa-play-circle"></i>
                    </div>
                    <div>
                        <div style="font-weight: 600; color: var(--text-primary);">Lessons</div>
                        <div style="color: var(--text-secondary);">{{ count($lessons) }} Lessons</div>
                    </div>
                </div>

                @if($course->schedule)
                <div class="meta-item">
                    <div class="meta-icon">
                        <i class="fas fa-calendar"></i>
                    </div>
                    <div>
                        <div style="font-weight: 600; color: var(--text-primary);">Schedule</div>
                        <div style="color: var(--text-secondary);">{{ $course->schedule }}</div>
                    </div>
                </div>
                @endif
            </div>

            <div style="color: var(--text-secondary); line-height: 1.6; font-size: 1.125rem; margin-top: 8px;">
                {!! $course->description !!}
            </div>
        </div>

        <div class="row">
            <div class="col-xl-8 col-lg-8">
                <!-- What You'll Learn Section -->
                @if(count($whatYouGets) > 0)
                <div class="content-section" id="what-youll-learn">
                    <h2 class="section-title">
                        <div class="section-icon">
                            <i class="fas fa-graduation-cap"></i>
                        </div>
                        What You'll Learn
                    </h2>

                    <div class="row">
                        @foreach($whatYouGets as $whatYouGet)
                        <div class="col-md-6 mb-3">
                            <div class="learning-item">
                                <i class="fas fa-check-circle feature-icon"></i>
                                <span>{{ $whatYouGet->what_you_get }}</span>
                            </div>
                        </div>
                        @endforeach
                    </div>
                </div>
                @endif

                <!-- Course Curriculum Section -->
                <div class="content-section" id="curriculum">
                    <h2 class="section-title">
                        <div class="section-icon">
                            <i class="fas fa-list-alt"></i>
                        </div>
                        Course Curriculum
                    </h2>

                    @if(count($lessons) > 0)
                        <div class="curriculum-summary">
                            <div class="row">
                                <div class="col-md-4">
                                    <div class="curriculum-stat">
                                        <i class="fas fa-book"></i>
                                        <span>{{ $course->total_module ?? count($lessons->groupBy('module_number')) }} Modules</span>
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <div class="curriculum-stat">
                                        <i class="fas fa-play-circle"></i>
                                        <span>{{ count($lessons) }} Lessons</span>
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <div class="curriculum-stat">
                                        <i class="fas fa-clock"></i>
                                        <span>{{ $course->duration ?? 'Self-paced' }}</span>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="curriculum-content" id="curriculum-accordion">
                            @if(isset($modulesWithLessons) && $modulesWithLessons->count() > 0)
                                @foreach($modulesWithLessons as $moduleData)
                                <div class="curriculum-module">
                                    <div class="module-header"
                                         data-bs-toggle="collapse"
                                         data-bs-target="#module-{{ $moduleData['module_number'] }}"
                                         data-bs-parent="#curriculum-accordion"
                                         aria-expanded="false"
                                         aria-controls="module-{{ $moduleData['module_number'] }}"
                                         role="button"
                                         tabindex="0">
                                        <div class="module-title-wrapper">
                                            <div class="module-title-content">
                                                <h4>
                                                    @if(isset($moduleData['module_title']) && $moduleData['module_title'])
                                                        <span class="module-number">Module {{ $moduleData['module_number'] }}:</span>
                                                        <span class="module-title-text">{{ $moduleData['module_title'] }}</span>
                                                    @else
                                                        <span class="module-number">Module {{ $moduleData['module_number'] }}</span>
                                                    @endif
                                                </h4>
                                                <span class="lesson-count">{{ count($moduleData['lessons']) }} lessons</span>
                                            </div>
                                        </div>
                                        <button class="module-toggle" type="button" tabindex="-1">
                                            <i class="fas fa-chevron-down" aria-hidden="true"></i>
                                        </button>
                                    </div>

                                    <div class="collapse" id="module-{{ $moduleData['module_number'] }}">
                                        <div class="module-content">
                                            @if(isset($moduleData['module_description']) && $moduleData['module_description'])
                                                <div class="module-description">
                                                    <p>{{ $moduleData['module_description'] }}</p>
                                                </div>
                                            @endif
                                            @foreach($moduleData['lessons'] as $lesson)
                                            <div class="lesson-item">
                                                <div class="lesson-info">
                                                    <div class="lesson-icon">
                                                        @if($lesson->is_locked ?? true)
                                                            <i class="fas fa-lock"></i>
                                                        @else
                                                            <i class="fas fa-play-circle"></i>
                                                        @endif
                                                    </div>
                                                    <div class="lesson-details">
                                                        <h5>{{ $lesson->topics->first()->topic_name ?? 'Lesson ' . $lesson->day_number }}</h5>
                                                        @if($lesson->duration_minutes)
                                                            <span class="lesson-duration">{{ $lesson->duration_minutes }} min</span>
                                                        @endif
                                                        @if($lesson->quiz)
                                                            <span class="lesson-quiz-indicator">
                                                                <i class="fas fa-question-circle"></i> Quiz included
                                                            </span>
                                                        @endif
                                                    </div>
                                                </div>
                                                <div class="lesson-actions">
                                                    @if($lesson->is_locked ?? true)
                                                        <span class="status-badge status-premium">
                                                            <i class="fas fa-crown"></i> Premium
                                                        </span>
                                                        <button class="upgrade-btn"
                                                                onclick="handleLessonAccess({{ $lesson->id }}, {{ $course->id }}, true)"
                                                                data-lesson-id="{{ $lesson->id }}"
                                                                data-course-id="{{ $course->id }}"
                                                                data-is-locked="true">
                                                            <i class="fas fa-lock"></i> Upgrade
                                                        </button>
                                                    @else
                                                        <span class="status-badge status-free">
                                                            <i class="fas fa-unlock"></i> Free
                                                        </span>
                                                        <button class="view-btn free"
                                                                onclick="handleLessonAccess({{ $lesson->id }}, {{ $course->id }}, false)"
                                                                data-lesson-id="{{ $lesson->id }}"
                                                                data-course-id="{{ $course->id }}"
                                                                data-is-locked="false">
                                                            <i class="fas fa-play"></i> View
                                                        </button>
                                                    @endif
                                                </div>
                                            </div>
                                            @endforeach
                                        </div>
                                    </div>
                                </div>
                                @endforeach
                            @else
                                {{-- Fallback to old grouping method if modules data is not available --}}
                                @php
                                    $groupedLessons = $lessons->groupBy('module_number');
                                @endphp
                                @foreach($groupedLessons as $moduleNumber => $moduleLessons)
                                <div class="curriculum-module">
                                    <div class="module-header"
                                         data-bs-toggle="collapse"
                                         data-bs-target="#module-{{ $moduleNumber }}"
                                         data-bs-parent="#curriculum-accordion"
                                         aria-expanded="false"
                                         aria-controls="module-{{ $moduleNumber }}"
                                         role="button"
                                         tabindex="0">
                                        <div class="module-title-wrapper">
                                            <i class="fas fa-folder-open module-icon" aria-hidden="true"></i>
                                            <div class="module-title-content">
                                                <h4>
                                                    <span class="module-number">Module {{ $moduleNumber }}</span>
                                                </h4>
                                                <span class="lesson-count">{{ count($moduleLessons) }} lessons</span>
                                            </div>
                                        </div>
                                        <button class="module-toggle" type="button" tabindex="-1">
                                            <i class="fas fa-chevron-down" aria-hidden="true"></i>
                                        </button>
                                    </div>

                                    <div class="collapse" id="module-{{ $moduleNumber }}">
                                        <div class="module-content">
                                            @foreach($moduleLessons as $lesson)
                                            <div class="lesson-item">
                                                <div class="lesson-info">
                                                    <div class="lesson-icon">
                                                        @if($lesson->is_locked ?? true)
                                                            <i class="fas fa-lock"></i>
                                                        @else
                                                            <i class="fas fa-play-circle"></i>
                                                        @endif
                                                    </div>
                                                    <div class="lesson-details">
                                                        <h5>{{ $lesson->topics->first()->topic_name ?? 'Lesson ' . $lesson->day_number }}</h5>
                                                        @if($lesson->duration_minutes)
                                                            <span class="lesson-duration">{{ $lesson->duration_minutes }} min</span>
                                                        @endif
                                                        @if($lesson->quiz)
                                                            <span class="lesson-quiz-indicator">
                                                                <i class="fas fa-question-circle"></i> Quiz included
                                                            </span>
                                                        @endif
                                                    </div>
                                                </div>
                                                <div class="lesson-actions">
                                                    @if($lesson->is_locked ?? true)
                                                        <span class="status-badge status-premium">
                                                            <i class="fas fa-crown"></i> Premium
                                                        </span>
                                                        <button class="upgrade-btn"
                                                                onclick="handleLessonAccess({{ $lesson->id }}, {{ $course->id }}, true)"
                                                                data-lesson-id="{{ $lesson->id }}"
                                                                data-course-id="{{ $course->id }}"
                                                                data-is-locked="true">
                                                            <i class="fas fa-lock"></i> Upgrade
                                                        </button>
                                                    @else
                                                        <span class="status-badge status-free">
                                                            <i class="fas fa-unlock"></i> Free
                                                        </span>
                                                        <button class="view-btn free"
                                                                onclick="handleLessonAccess({{ $lesson->id }}, {{ $course->id }}, false)"
                                                                data-lesson-id="{{ $lesson->id }}"
                                                                data-course-id="{{ $course->id }}"
                                                                data-is-locked="false">
                                                            <i class="fas fa-play"></i> View
                                                        </button>
                                                    @endif
                                                </div>
                                            </div>
                                            @endforeach
                                        </div>
                                    </div>
                                </div>
                                @endforeach
                            @endif
                        </div>
                    @else
                        <div class="empty-curriculum">
                            <i class="fas fa-book-open"></i>
                            <h3>Curriculum Coming Soon</h3>
                            <p>The course curriculum will be available shortly.</p>
                        </div>
                    @endif
                </div>

                <!-- Course Projects Section -->
                @if(count($courseProjects) > 0)
                <div class="content-section" id="projects">
                    <h2 class="section-title">
                        <div class="section-icon">
                            <i class="fas fa-project-diagram"></i>
                        </div>
                        Course Projects
                    </h2>

                    <div class="projects-grid">
                        @foreach($courseProjects as $index => $project)
                        <div class="project-card">
                            <div class="project-header">
                                <div class="project-number">
                                    <span>{{ str_pad($index + 1, 2, '0', STR_PAD_LEFT) }}</span>
                                </div>
                                <div class="project-info">
                                    <h4 class="project-title">{{ $project->project_name }}</h4>
                                    <p class="project-type">Hands-on Project</p>
                                </div>
                            </div>
                            <div class="project-content">
                                <div class="project-features">
                                    <div class="feature-item">
                                        <i class="fas fa-code"></i>
                                        <span>Practical Implementation</span>
                                    </div>
                                    <div class="feature-item">
                                        <i class="fas fa-lightbulb"></i>
                                        <span>Real-world Application</span>
                                    </div>
                                    <div class="feature-item">
                                        <i class="fas fa-trophy"></i>
                                        <span>Portfolio Ready</span>
                                    </div>
                                </div>
                                <div class="project-description">
                                    <p>Build and implement {{ $project->project_name }} using the skills and techniques learned throughout the course. This project will help you apply theoretical knowledge to practical scenarios.</p>
                                </div>
                            </div>
                            <div class="project-footer">
                                <div class="project-status">
                                    <i class="fas fa-play-circle"></i>
                                    <span>Available in Course</span>
                                </div>
                            </div>
                        </div>
                        @endforeach
                    </div>

                    <div class="projects-summary">
                        <div class="summary-card">
                            <div class="summary-icon">
                                <i class="fas fa-tasks"></i>
                            </div>
                            <div class="summary-content">
                                <h4>{{ count($courseProjects) }} Practical Projects</h4>
                                <p>Build real-world projects that you can add to your portfolio and showcase to potential employers.</p>
                            </div>
                        </div>
                        <div class="summary-card">
                            <div class="summary-icon">
                                <i class="fas fa-certificate"></i>
                            </div>
                            <div class="summary-content">
                                <h4>Project Certificates</h4>
                                <p>Receive individual certificates for each completed project to validate your practical skills.</p>
                            </div>
                        </div>
                    </div>
                </div>
                @else
                <div class="content-section" id="projects">
                    <h2 class="section-title">
                        <div class="section-icon">
                            <i class="fas fa-project-diagram"></i>
                        </div>
                        Course Projects
                    </h2>

                    <div class="empty-projects">
                        <i class="fas fa-project-diagram"></i>
                        <h3>Projects Coming Soon</h3>
                        <p>Exciting hands-on projects will be added to enhance your learning experience.</p>
                    </div>
                </div>
                @endif

                <!-- Instructor Section -->
                @if($course->trainers->count() > 0 || $supportTrainers->count() > 0)
                <div class="content-section" id="instructors">
                    <h2 class="section-title">
                        <div class="section-icon">
                            <i class="fas fa-chalkboard-teacher"></i>
                        </div>
                        Meet Your Instructors
                    </h2>

                    @if($course->trainers->count() > 0)
                    <!-- Lead Instructors -->
                    <div class="instructor-category">
                        <div class="category-header">
                            <div class="category-badge lead-badge">
                                <i class="fas fa-star"></i>
                            </div>
                            <div class="category-info">
                                <h3>Lead Instructors</h3>
                                <p>Expert instructors who will guide you through your learning journey</p>
                            </div>
                        </div>

                        <div class="modern-instructors-grid">
                            @foreach($course->trainers as $trainer)
                            <div class="modern-instructor-card lead-instructor">
                                <div class="instructor-header">
                                    <div class="instructor-avatar-wrapper">
                                        <img src="{{ $trainer->trainer?->avatar ?? asset('frontend/assets/images/default-avatar.png') }}"
                                             alt="{{ $trainer->trainer?->full_name }}" class="instructor-avatar-modern">
                                        <div class="instructor-status-badge lead-status">
                                            <i class="fas fa-crown"></i>
                                        </div>
                                    </div>
                                    <div class="instructor-basic-info">
                                        <h4 class="instructor-name">{{ $trainer->trainer?->full_name }}</h4>
                                        <span class="instructor-role lead-role">Expert Instructor</span>
                                        <p class="instructor-title">{{ $trainer->trainer?->designation ?? 'Course Expert' }}</p>
                                    </div>
                                </div>
                                @if($trainer->trainer?->bio || $trainer->trainer?->qualification)
                                <div class="instructor-details">
                                    @if($trainer->trainer?->bio)
                                        <p class="instructor-bio">{{ Str::limit($trainer->trainer->bio, 120) }}</p>
                                    @endif
                                    @if($trainer->trainer?->qualification)
                                        <p class="instructor-qualification">{{ $trainer->trainer->qualification }}</p>
                                    @endif
                                </div>
                                @endif
                            </div>
                            @endforeach
                        </div>
                    </div>
                    @endif

                    @if($supportTrainers->count() > 0)
                    <!-- Support Instructors -->
                    <div class="instructor-category support-category">
                        <div class="category-header">
                            <div class="category-badge support-badge">
                                <i class="fas fa-hands-helping"></i>
                            </div>
                            <div class="category-info">
                                <h3>Support Instructors</h3>
                                <p>Dedicated support team to help you succeed throughout the course</p>
                            </div>
                        </div>

                        <div class="modern-instructors-grid support-grid">
                            @foreach($supportTrainers as $supportTrainer)
                            <div class="modern-instructor-card support-instructor">
                                <div class="instructor-header">
                                    <div class="instructor-avatar-wrapper">
                                        <img src="{{ $supportTrainer->support_trainer?->avatar ?? asset('frontend/assets/images/default-avatar.png') }}"
                                             alt="{{ $supportTrainer->support_trainer?->full_name }}" class="instructor-avatar-modern">
                                        <div class="instructor-status-badge support-status">
                                            <i class="fas fa-headset"></i>
                                        </div>
                                    </div>
                                    <div class="instructor-basic-info">
                                        <h4 class="instructor-name">{{ $supportTrainer->support_trainer?->full_name }}</h4>
                                        <span class="instructor-role support-role">Support Instructor</span>
                                        <p class="instructor-title">{{ $supportTrainer->support_trainer?->designation ?? 'Course Support' }}</p>
                                    </div>
                                </div>
                                @if($supportTrainer->support_trainer?->bio || $supportTrainer->support_trainer?->qualification)
                                <div class="instructor-details">
                                    @if($supportTrainer->support_trainer?->bio)
                                        <p class="instructor-bio">{{ Str::limit($supportTrainer->support_trainer->bio, 120) }}</p>
                                    @endif
                                    @if($supportTrainer->support_trainer?->qualification)
                                        <p class="instructor-qualification">{{ $supportTrainer->support_trainer->qualification }}</p>
                                    @endif
                                </div>
                                @endif
                            </div>
                            @endforeach
                        </div>
                    </div>
                    @endif
                </div>
                @endif

                <!-- Certificate Showcase Section -->
                <div class="content-section" id="certificate">
                    <div class="certificate-showcase-redesigned">
                        <div class="certificate-header">
                            <div class="certificate-badge">
                                <div class="certificate-badge-inner">
                                    <i class="fas fa-award"></i>
                                </div>
                            </div>
                            <div class="certificate-header-content">
                                <h2 class="certificate-main-title">Earn Your Professional Certificate</h2>
                                <p class="certificate-subtitle">Validate your expertise and advance your career with an industry-recognized certificate</p>
                            </div>
                        </div>

                        <div class="certificate-content-grid">
                            <div class="certificate-preview">
                                <div class="certificate-mockup">
                                    <div class="certificate-mockup-header">
                                        <div class="certificate-logo">
                                            <i class="fas fa-graduation-cap"></i>
                                        </div>
                                        <div class="certificate-title-text">Certificate of Completion</div>
                                    </div>
                                    <div class="certificate-mockup-body">
                                        <div class="certificate-course-title">{{ $course->title }}</div>
                                        <div class="certificate-student-name">[Your Name]</div>
                                        <div class="certificate-completion-text">has successfully completed</div>
                                        <div class="certificate-date">{{ date('F Y') }}</div>
                                    </div>
                                    <div class="certificate-mockup-footer">
                                        <div class="certificate-signature">
                                            <div class="signature-line"></div>
                                            <div class="signature-text">Instructor Signature</div>
                                        </div>
                                        <div class="certificate-seal">
                                            <i class="fas fa-certificate"></i>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="certificate-benefits">
                                <h3 class="certificate-benefits-title">What You'll Receive</h3>
                                <div class="certificate-benefits-list">
                                    <div class="certificate-benefit-item">
                                        <div class="benefit-icon">
                                            <i class="fas fa-medal"></i>
                                        </div>
                                        <div class="benefit-content">
                                            <h4>Industry Recognition</h4>
                                            <p>Professionally designed certificate recognized by employers worldwide</p>
                                        </div>
                                    </div>
                                    <div class="certificate-benefit-item">
                                        <div class="benefit-icon">
                                            <i class="fas fa-download"></i>
                                        </div>
                                        <div class="benefit-content">
                                            <h4>High-Quality PDF</h4>
                                            <p>Download and print your certificate in professional PDF format</p>
                                        </div>
                                    </div>
                                    <div class="certificate-benefit-item">
                                        <div class="benefit-icon">
                                            <i class="fas fa-share-alt"></i>
                                        </div>
                                        <div class="benefit-content">
                                            <h4>Social Sharing</h4>
                                            <p>Share your achievement on LinkedIn, resume, and social platforms</p>
                                        </div>
                                    </div>
                                    <div class="certificate-benefit-item">
                                        <div class="benefit-icon">
                                            <i class="fas fa-infinity"></i>
                                        </div>
                                        <div class="benefit-content">
                                            <h4>Lifetime Access</h4>
                                            <p>Your certificate remains valid and accessible forever</p>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="certificate-cta">
                            <div class="certificate-cta-content">
                                <h4>Ready to earn your certificate?</h4>
                                <p>Join thousands of professionals who have advanced their careers with our certificates</p>
                            </div>
                        </div>
                    </div>
                </div>

                @php
                    $hasVideos = false;
                    foreach($course->reviews as $review) {
                        if(!empty($review->url)) {
                            $hasVideos = true;
                            break;
                        }
                    }
                @endphp
                <!-- Video Testimonial Section -->
                @if($hasVideos)
                <div class="content-section" id="video-testimonials">
                    <div class="video-testimonial-section">
                        <div class="video-testimonial-header">
                            <h3>What Our Students Say</h3>
                            <p>Watch real students share their experiences and success stories from completing this course</p>
                        </div>
                
                        <div class="video-testimonial-grid">
                            @foreach($course->reviews as $review)
                                <div class="video-testimonial-card">
                                    <div class="video-testimonial-player">
                                        @if(!empty($review->url))
                                            <iframe src="{{ $review->url }}?autoplay=0&rel=0" 
                                                    title="Student testimonial"
                                                    allowfullscreen
                                                    frameborder="0"
                                                    style="width:100%; height:100%; position:absolute; top:0; left:0;">
                                            </iframe>
                                        @else
                                            <div style="position:absolute; top:0; left:0; width:100%; height:100%; background:#e0e0e0; display:flex; align-items:center; justify-content:center;">
                                                <p style="color:#666;">Video coming soon</p>
                                            </div>
                                        @endif
                                    </div>
                                </div>
                            @endforeach
                        </div>
                
                        <div class="video-testimonial-cta">
                            <a href="#course-overview" class="btn-primary-custom">
                                <i class="fas fa-play-circle"></i>
                                Start Your Success Story Today
                            </a>
                        </div>
                    </div>
                </div>
                @endif

                <!-- Reviews Section -->
                @if(count($reviews) > 0)
                <div class="content-section" id="reviews">
                    <h2 class="section-title">
                        <div class="section-icon">
                            <i class="fas fa-star"></i>
                        </div>
                        Student Reviews
                        <span class="review-summary">({{ count($reviews) }} reviews, {{ $averageRating }} average)</span>
                    </h2>

                    <div class="reviews-grid">
                        @foreach($reviews->take(6) as $review)
                        <div class="review-card">
                            <div class="review-header">
                                <div class="reviewer-info">
                                    <h5>{{ $review->student?->name ?? 'Anonymous' }}</h5>
                                    <div class="review-rating">
                                        @for($i = 1; $i <= 5; $i++)
                                            @if($i <= ($review->rating ?? 0))
                                                <i class="fas fa-star"></i>
                                            @else
                                                <i class="far fa-star"></i>
                                            @endif
                                        @endfor
                                    </div>
                                </div>
                            </div>
                            <p class="review-text">{{ $review->description ?? 'Great course!' }}</p>
                        </div>
                        @endforeach
                    </div>
                </div>
                @endif

                <!-- FAQ Section -->
                @if($faqs && count($faqs) > 0)
                <div class="content-section" id="faq">
                    <h2 class="section-title">
                        <div class="section-icon">
                            <i class="fas fa-question-circle"></i>
                        </div>
                        Frequently Asked Questions
                    </h2>

                    <div class="faq-accordion">
                        @foreach($faqs as $index => $faq)
                        <div class="faq-item">
                            <button class="faq-question" type="button" data-bs-toggle="collapse" data-bs-target="#faq-{{ $index }}" aria-expanded="{{ $index === 0 ? 'true' : 'false' }}">
                                {{ $faq->question ?? 'Question not available' }}
                                <i class="fas fa-chevron-down"></i>
                            </button>
                            <div class="collapse {{ $index === 0 ? 'show' : '' }}" id="faq-{{ $index }}">
                                <div class="faq-answer">
                                    <p>{{ $faq->answer ?? 'Answer not available' }}</p>
                                </div>
                            </div>
                        </div>
                        @endforeach
                    </div>
                </div>
                @endif
            </div>

            <!-- Sidebar -->
            <div class="col-xl-4 col-lg-4">
                <div class="sidebar-card">
                    <!-- Course Preview -->
                    <div class="course-preview" data-bs-toggle="modal" data-bs-target="#ShowCourseIntro">
                        @if($course->image)
                            <img src="{{ asset($course->image) }}" alt="{{ $course->title }}" style="object-fit: cover;">
                        @else
                            <img src="{{ \App\Constants\Constants::DEFAULT_IMAGE_PATH }}" alt="{{ $course->title }}">
                        @endif
                        @if($course->intro_video)
                        <div class="play-overlay">
                            <i class="fas fa-play"></i>
                        </div>
                        @endif
                    </div>

                    <!-- Pricing Section -->
                    <div class="pricing-section">
                        <div class="price-display">
                            @if($course->price != null)
                                @if($course->discount_price)
                                    <div class="current-price">
                                        BDT {{ number_format($course->price - ($course->price * $course->discount_price / 100)) }}
                                    </div>
                                    <div style="text-align: center; margin-bottom: 15px;">
                                        <span class="original-price">BDT {{ number_format($course->price) }}</span>
                                        <span class="discount-badge">{{ $course->discount_price }}% OFF</span>
                                    </div>
                                @else
                                    <div class="current-price">BDT {{ number_format($course->price) }}</div>
                                @endif
                            @else
                                <div class="current-price" style="color: var(--success-color);">Free</div>
                            @endif
                        </div>

                        <!-- Purchase Buttons -->
                        <div class="purchase-buttons">
                            @if(auth()->guard('student')->check())
                                @php
                                    $student = auth()->guard('student')->user();
                                    $hasSubscription = $student->hasActiveSubscription();
                                    $hasPurchased = $purchaseStudent ? true : false;
                                @endphp

                                @if($hasSubscription)
                                    <a href="{{ route('student.course.view', $course->id) }}" class="btn-primary-custom">
                                        <i class="fas fa-crown"></i>
                                        সাবস্ক্রিপশন দিয়ে অ্যাক্সেস করুন
                                    </a>
                                @elseif($hasPurchased)
                                    <a href="{{ route('student.course.view', $course->id) }}" class="btn-primary-custom">
                                        <i class="fas fa-play-circle"></i>
                                        শেখা চালিয়ে যান
                                    </a>
                                @else
                                    <a href="{{ url('own/'.$course->id.'/'.$course->price.'/checkout') }}" class="btn-primary-custom">
                                        <i class="fas fa-shopping-cart"></i>
                                        এই কোর্সে ভর্তি হন
                                    </a>
                                    <a href="{{ route('subscriptions.plans') }}" class="btn-secondary-custom">
                                        <i class="fas fa-crown"></i>
                                        সব কোর্সের জন্য সাবস্ক্রিপশন নিন
                                    </a>
                                @endif
                            @else
                                <a href="{{ url('own/'.$course->id.'/'.$course->price.'/checkout') }}" class="btn-primary-custom">
                                    <i class="fas fa-shopping-cart"></i>
                                    এই কোর্সে ভর্তি হন
                                </a>
                            @endif
                        </div>

                        <!-- Subscription Marketing for Non-Authenticated Users -->
                        @if(!auth()->guard('student')->check())
                        <div class="subscription-marketing">
                            <div class="subscription-card">
                                <div class="subscription-header">
                                    <i class="fas fa-crown subscription-icon"></i>
                                    <h4>সাবস্ক্রিপশন দিয়ে সব কোর্স পান</h4>
                                </div>
                                <div class="subscription-content">
                                    <p>এই কোর্স এবং <strong>অন্য সব কোর্স</strong> একটি সাবস্ক্রিপশন দিয়ে অ্যাক্সেস করুন।</p>
                                    <ul class="subscription-benefits">
                                        <li><i class="fas fa-check"></i> সব কোর্সে সীমাহীন অ্যাক্সেস</li>
                                        <li><i class="fas fa-check"></i> নিয়মিত নতুন কোর্স যোগ হয়</li>
                                        <li><i class="fas fa-check"></i> আলাদা কেনার চেয়ে টাকা সাশ্রয়</li>
                                    </ul>
                                    <a href="{{ route('subscriptions.plans') }}" class="subscription-btn">
                                        <i class="fas fa-crown"></i>
                                        সাবস্ক্রিপশন প্ল্যান দেখুন
                                    </a>
                                </div>
                            </div>
                        </div>
                        @endif

                        <!-- Course Features -->
                        @if(count($course->whatYouGets) > 0)
                        <div style="margin-top: 32px;">
                            <h4 style="color: var(--text-primary); margin-bottom: 24px; font-size: 1.25rem; font-weight: 600;">
                                <i class="fas fa-gift" style="color: var(--primary-color); margin-right: 12px;"></i>
                                What's Included
                            </h4>
                            <ul class="features-list">
                                @foreach($course->whatYouGets as $whatYouGet)
                                <li>
                                    <i class="fas fa-check-circle feature-icon"></i>
                                    <span>{{ $whatYouGet->what_you_get }}</span>
                                </li>
                                @endforeach
                            </ul>
                        </div>
                        @endif

                        <!-- Additional Features -->
                        <div style="margin-top: 24px;">
                            <ul class="features-list">
                                <li>
                                    <i class="fas fa-mobile-alt feature-icon"></i>
                                    <span>Access on mobile and desktop</span>
                                </li>
                                <li>
                                    <i class="fas fa-certificate feature-icon"></i>
                                    <span>Certificate of completion</span>
                                </li>
                                @if($course->type == \App\Constants\Constants::LIVE_COURSE)
                                <li>
                                    <i class="fas fa-users feature-icon"></i>
                                    <span>Live interactive sessions</span>
                                </li>
                                @endif
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Show Course Intro Modal -->
<div class="modal fade" id="ShowCourseIntro" tabindex="-1" aria-labelledby="ShowCourseIntroLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content bg-transparent border-0">
            <div class="modal-body bg-transparent p-0">
                <button type="button" class="btn-close btn-close-white position-absolute top-0 end-0 m-3" data-bs-dismiss="modal" aria-label="Close" style="z-index: 1051;"></button>
                <iframe width="100%" height="400" src="{{ $course->intro_video ?? '#' }}" title="Course Preview" frameborder="0" allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share" referrerpolicy="strict-origin-when-cross-origin" allowfullscreen class="rounded"></iframe>
            </div>
        </div>
    </div>
</div>

<!-- Video Testimonial Modals -->
<div class="modal fade video-testimonial-modal" id="videoTestimonialModal1" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content">
            <div class="modal-body p-0">
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                <div class="ratio ratio-16x9">
                    <iframe src="{{ $course->intro_video ?? '#' }}" title="Sarah Johnson Testimonial" frameborder="0" allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture" allowfullscreen></iframe>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="modal fade video-testimonial-modal" id="videoTestimonialModal2" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content">
            <div class="modal-body p-0">
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                <div class="ratio ratio-16x9">
                    <iframe src="{{ $course->intro_video ?? '#' }}" title="Michael Chen Testimonial" frameborder="0" allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture" allowfullscreen></iframe>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="modal fade video-testimonial-modal" id="videoTestimonialModal3" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content">
            <div class="modal-body p-0">
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                <div class="ratio ratio-16x9">
                    <iframe src="{{ $course->intro_video ?? '#' }}" title="Priya Sharma Testimonial" frameborder="0" allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture" allowfullscreen></iframe>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Mobile Sticky Bottom Bar -->
<div class="mobile-sticky-bar" id="mobileStickyBar">
    <div class="sticky-bar-content">
        <div class="sticky-course-info">
            <h6 class="sticky-course-title">{{ $course->title }}</h6>
            <div class="sticky-price-info">
                @if($course->price != null)
                    @if($course->discount_price)
                        <span class="sticky-current-price">BDT {{ number_format($course->price - ($course->price * $course->discount_price / 100)) }}</span>
                        <span class="sticky-original-price">BDT {{ number_format($course->price) }}</span>
                        <span class="sticky-discount-badge">{{ $course->discount_price }}% OFF</span>
                    @else
                        <span class="sticky-current-price">BDT {{ number_format($course->price) }}</span>
                    @endif
                @else
                    <span class="sticky-free-price">Free</span>
                @endif
            </div>
        </div>

        <div class="sticky-actions">
            @if(auth()->guard('student')->check())
                @if($purchaseStudent)
                    <a href="{{ route('student.course.view', $course->id) }}" class="sticky-btn-primary">
                        <i class="fas fa-play"></i>
                        চালিয়ে যান
                    </a>
                @else
                    @if(auth()->guard('student')->user()->hasActiveSubscription())
                        <a href="{{ route('student.course.view', $course->id) }}" class="sticky-btn-primary">
                            <i class="fas fa-play"></i>
                            কোর্স শুরু করুন
                        </a>
                    @else
                        <a href="{{ url('own/'.$course->id.'/'.$course->price.'/checkout') }}" class="sticky-btn-primary">
                            <i class="fas fa-shopping-cart"></i>
                            ভর্তি হন
                        </a>
                        <a href="{{ route('subscriptions.plans') }}" class="sticky-btn-secondary">
                            <i class="fas fa-crown"></i>
                            সাবস্ক্রিপশন
                        </a>
                    @endif
                @endif
            @else
                <a href="{{ url('own/'.$course->id.'/'.$course->price.'/checkout') }}" class="sticky-btn-primary">
                    <i class="fas fa-shopping-cart"></i>
                    ভর্তি হন
                </a>
                <a href="{{ route('subscriptions.plans') }}" class="sticky-subscription-btn">
                    <i class="fas fa-crown"></i>
                    সাবস্ক্রিপশন
                </a>
            @endif
        </div>
    </div>
</div>
@endsection

@push('script')
<script>
// Existing functions remain the same, just adding video testimonial functionality

// Video Testimonial functionality
document.addEventListener('DOMContentLoaded', function() {
    // Video testimonial click handlers
    const videoPlayers = document.querySelectorAll('.video-testimonial-player');
    
    videoPlayers.forEach(player => {
        player.addEventListener('click', function() {
            const targetModal = this.getAttribute('data-bs-target');
            const modal = new bootstrap.Modal(document.querySelector(targetModal));
            modal.show();
        });
        
        // Keyboard accessibility
        player.addEventListener('keydown', function(e) {
            if (e.key === 'Enter' || e.key === ' ') {
                e.preventDefault();
                const targetModal = this.getAttribute('data-bs-target');
                const modal = new bootstrap.Modal(document.querySelector(targetModal));
                modal.show();
            }
        });
        
        // Add tabindex for keyboard navigation
        player.setAttribute('tabindex', '0');
        player.setAttribute('role', 'button');
        player.setAttribute('aria-label', 'Play video testimonial');
    });

    // Update quick nav to include video testimonials section
    const quickNavLinks = document.querySelectorAll('.quick-nav-link, .quick-nav-mobile-link');
    
    function updateActiveSection() {
        let currentSection = '';
        const scrollPosition = window.pageYOffset + 150;

        document.querySelectorAll('[id]').forEach(section => {
            const sectionTop = section.offsetTop;
            const sectionHeight = section.offsetHeight;

            if (scrollPosition >= sectionTop && scrollPosition < sectionTop + sectionHeight) {
                currentSection = section.getAttribute('id');
            }
        });

        // Update active states
        quickNavLinks.forEach(link => {
            link.classList.remove('active');
            if (link.getAttribute('data-section') === currentSection) {
                link.classList.add('active');
            }
        });
    }

    // Rest of the existing JavaScript functions remain the same...
});

// The rest of your existing JavaScript functions (toggleBookmark, toggleShareDropdown, etc.) remain unchanged
</script>
@endpush