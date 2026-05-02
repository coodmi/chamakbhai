@extends('frontend.master')

@section('title')
Student Dashboard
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

    .dashboard-stats {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(180px, 1fr));
        gap: 16px;
        margin-bottom: 24px;
    }

    .stat-card {
        background: rgba(255, 255, 255, 0.9);
        backdrop-filter: blur(10px);
        border: 1px solid rgba(145, 68, 255, 0.1);
        border-radius: 12px;
        padding: 20px 16px;
        text-align: center;
        transition: all 0.3s ease;
        box-shadow: 0 2px 8px rgba(145, 68, 255, 0.08);
        position: relative;
        overflow: hidden;
    }

    .stat-card::before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        height: 3px;
        background: linear-gradient(90deg, var(--primary-color), var(--primary-dark));
        transform: scaleX(0);
        transition: transform 0.3s ease;
    }

    .stat-card:hover {
        transform: translateY(-2px);
        box-shadow: 0 4px 16px rgba(145, 68, 255, 0.15);
        border-color: rgba(145, 68, 255, 0.2);
    }

    .stat-card:hover::before {
        transform: scaleX(1);
    }

    .stat-icon {
        width: 48px;
        height: 48px;
        border-radius: 12px;
        display: flex;
        align-items: center;
        justify-content: center;
        margin: 0 auto 12px;
        font-size: 1.25rem;
        transition: all 0.3s ease;
    }

    .stat-card:hover .stat-icon {
        transform: scale(1.05);
    }

    .stat-number {
        font-size: 1.875rem;
        font-weight: 700;
        color: var(--text-primary);
        margin-bottom: 4px;
        line-height: 1;
    }

    .stat-label {
        font-size: 0.75rem;
        color: var(--text-secondary);
        font-weight: 500;
        line-height: 1.2;
    }

    .subscription-card {
        background: rgba(255, 255, 255, 0.95);
        backdrop-filter: blur(15px);
        border: 1px solid rgba(145, 68, 255, 0.15);
        border-radius: 16px;
        padding: 24px;
        color: var(--text-primary);
        margin-bottom: 24px;
        position: relative;
        overflow: hidden;
        box-shadow: 0 4px 16px rgba(145, 68, 255, 0.1);
    }

    .subscription-card::before {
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

    .subscription-header {
        display: flex;
        align-items: center;
        margin-bottom: 20px;
        position: relative;
        z-index: 2;
    }

    .subscription-header h2 {
        font-size: 1.5rem;
        font-weight: 700;
        margin: 0 0 0 12px;
        color: var(--text-primary);
    }

    .subscription-stats {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(180px, 1fr));
        gap: 16px;
        margin-bottom: 20px;
        position: relative;
        z-index: 2;
    }

    .subscription-stat {
        text-align: center;
        padding: 16px;
        background: rgba(145, 68, 255, 0.08);
        border-radius: 12px;
        backdrop-filter: blur(10px);
        border: 1px solid rgba(145, 68, 255, 0.15);
        transition: all 0.3s ease;
    }

    .subscription-stat:hover {
        background: rgba(145, 68, 255, 0.12);
        border-color: rgba(145, 68, 255, 0.25);
        transform: translateY(-2px);
    }

    .subscription-stat h4 {
        font-size: 1.25rem;
        font-weight: 700;
        margin-bottom: 4px;
        color: var(--text-primary);
    }

    .subscription-stat p {
        font-size: 0.75rem;
        color: var(--text-secondary);
        margin: 0;
        font-weight: 500;
    }

    .subscription-actions {
        display: flex;
        gap: 12px;
        flex-wrap: wrap;
        position: relative;
        z-index: 2;
    }

    .btn-glass {
        background: rgba(145, 68, 255, 0.1);
        border: 1px solid rgba(145, 68, 255, 0.2);
        color: var(--primary-color);
        padding: 10px 20px;
        border-radius: 8px;
        font-weight: 600;
        font-size: 0.875rem;
        text-decoration: none;
        display: inline-flex;
        align-items: center;
        gap: 6px;
        transition: all 0.3s ease;
        backdrop-filter: blur(10px);
    }

    .btn-glass:hover {
        background: rgba(145, 68, 255, 0.15);
        border-color: rgba(145, 68, 255, 0.3);
        transform: translateY(-1px);
        color: var(--primary-color);
        text-decoration: none;
        box-shadow: 0 4px 12px rgba(145, 68, 255, 0.2);
    }

    .section-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 20px;
    }

    .section-title {
        font-size: 1.5rem;
        font-weight: 700;
        color: var(--text-primary);
        margin: 0;
    }

    /* Quiz Dashboard Widget Styling Override */
    .quiz-dashboard-widget {
        width: 100%;
        max-width: none;
    }

    .quiz-dashboard-widget .row {
        margin-left: 0;
        margin-right: 0;
        width: 100%;
    }

    .quiz-dashboard-widget .quiz-glass-card,
    .quiz-dashboard-widget .quiz-glass-card-lg {
        background: rgba(255, 255, 255, 0.95);
        backdrop-filter: blur(15px);
        border: 1px solid rgba(145, 68, 255, 0.15);
        border-radius: 16px;
        box-shadow: 0 4px 16px rgba(145, 68, 255, 0.1);
        padding: 24px;
        margin-bottom: 24px;
        width: 100%;
    }

    .quiz-dashboard-widget .quiz-glass-card::before,
    .quiz-dashboard-widget .quiz-glass-card-lg::before {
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

    .quiz-dashboard-widget .widget-header {
        position: relative;
        z-index: 2;
        margin-bottom: 20px;
    }

    .quiz-dashboard-widget .widget-header h4,
    .quiz-dashboard-widget .widget-header h5 {
        font-size: 1.25rem;
        font-weight: 700;
        color: var(--text-primary);
        margin: 0;
        display: flex;
        align-items: center;
        gap: 8px;
    }

    .quiz-dashboard-widget .widget-header i {
        color: var(--primary-color);
        font-size: 1.1rem;
    }

    /* My Courses Section Styling */
    .my-courses .card {
        background: rgba(255, 255, 255, 0.95);
        backdrop-filter: blur(15px);
        border: 1px solid rgba(145, 68, 255, 0.15);
        border-radius: 16px;
        box-shadow: 0 4px 16px rgba(145, 68, 255, 0.1);
        padding: 24px;
        margin-bottom: 24px;
        position: relative;
        overflow: hidden;
    }

    .my-courses .card::before {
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

    .my-courses .card h2 {
        font-size: 1.25rem;
        font-weight: 700;
        color: var(--text-primary);
        margin: 0 0 20px 0;
        position: relative;
        z-index: 2;
    }

    /* Quiz Performance Summary Styling */
    .quiz-dashboard-widget .quiz-performance-summary {
        background: rgba(145, 68, 255, 0.08);
        border: 1px solid rgba(145, 68, 255, 0.15);
        border-radius: 12px;
        padding: 16px;
        position: relative;
        z-index: 2;
    }

    .quiz-dashboard-widget .performance-value {
        color: var(--primary-color);
        font-weight: 700;
    }

    /* Quiz Stats Grid */
    .quiz-dashboard-widget .quiz-stats-grid {
        position: relative;
        z-index: 2;
        gap: 16px;
        margin-bottom: 20px;
    }

    .quiz-dashboard-widget .quiz-stat-item {
        background: rgba(145, 68, 255, 0.05);
        border: 1px solid rgba(145, 68, 255, 0.1);
        border-radius: 12px;
        padding: 16px;
        transition: all 0.3s ease;
    }

    .quiz-dashboard-widget .quiz-stat-item:hover {
        background: rgba(145, 68, 255, 0.08);
        border-color: rgba(145, 68, 255, 0.2);
        transform: translateY(-2px);
    }

    /* Upcoming Quizzes Styling */
    .quiz-dashboard-widget .upcoming-quiz-item,
    .quiz-dashboard-widget .recent-attempt-item,
    .quiz-dashboard-widget .course-progress-item {
        background: rgba(145, 68, 255, 0.05);
        border: 1px solid rgba(145, 68, 255, 0.1);
        border-radius: 8px;
        padding: 12px;
        margin-bottom: 8px;
        transition: all 0.3s ease;
    }

    .quiz-dashboard-widget .upcoming-quiz-item:hover,
    .quiz-dashboard-widget .recent-attempt-item:hover,
    .quiz-dashboard-widget .course-progress-item:hover {
        background: rgba(145, 68, 255, 0.08);
        border-color: rgba(145, 68, 255, 0.2);
        transform: translateY(-1px);
    }

    /* Quiz Buttons */
    .quiz-dashboard-widget .quiz-btn {
        background: rgba(145, 68, 255, 0.1);
        border: 1px solid rgba(145, 68, 255, 0.2);
        color: var(--primary-color);
        border-radius: 6px;
        padding: 6px 12px;
        font-size: 0.875rem;
        font-weight: 600;
        transition: all 0.3s ease;
    }

    .quiz-dashboard-widget .quiz-btn:hover {
        background: rgba(145, 68, 255, 0.15);
        border-color: rgba(145, 68, 255, 0.3);
        color: var(--primary-color);
        transform: translateY(-1px);
    }

    /* My Courses Card Body Wrapper */
    .my-courses .card-body-wrapper {
        position: relative;
        z-index: 2;
    }

    .my-courses .card-body {
        position: relative;
        z-index: 2;
    }

    /* Sidebar Navigation Styling - Override SCSS styles */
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
        padding-left: 15px !important;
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

    /* My Courses Section Styling - Fixed Cards */
    .my-courses-section {
        margin-bottom: 32px;
    }

    .my-courses-section .section-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 24px;
    }

    .my-courses-section .section-title {
        font-size: 1.5rem;
        font-weight: 700;
        color: var(--text-primary);
        margin: 0;
        display: flex;
        align-items: center;
        gap: 12px;
    }

    .my-courses-section .section-title i {
        color: var(--primary-color);
        font-size: 1.25rem;
    }

    .my-courses-section .course-count {
        background: rgba(145, 68, 255, 0.1);
        color: var(--primary-color);
        padding: 6px 12px;
        border-radius: 20px;
        font-size: 0.875rem;
        font-weight: 600;
        border: 1px solid rgba(145, 68, 255, 0.2);
    }

    .courses-container {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(320px, 1fr));
        gap: 24px;
    }

    .course-card {
        background: #ffffff;
        border-radius: 16px;
        overflow: hidden;
        box-shadow: 0 4px 20px rgba(0, 0, 0, 0.08);
        transition: all 0.3s ease;
        border: 1px solid rgba(145, 68, 255, 0.1);
        display: flex;
        flex-direction: column;
        height: 100%;
    }

    .course-card:hover {
        transform: translateY(-4px);
        box-shadow: 0 12px 30px rgba(145, 68, 255, 0.15);
        border-color: rgba(145, 68, 255, 0.3);
    }

    /* Fixed Image Wrapper */
    .course-image-wrapper {
        position: relative;
        width: 100%;
        padding-top: 56.25%; /* 16:9 Aspect Ratio */
        background: linear-gradient(135deg, #f5f7fa 0%, #e4e8f0 100%);
        overflow: hidden;
    }

    .course-image {
        position: absolute;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
    }

    .course-image img {
        width: 100%;
        height: 100%;
        object-fit: cover;
        object-position: center;
        transition: transform 0.5s ease;
    }

    .course-card:hover .course-image img {
        transform: scale(1.08);
    }

    /* Course Content */
    .course-content {
        padding: 20px;
        flex: 1;
        display: flex;
        flex-direction: column;
    }

    .course-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 12px;
    }

    .course-rating {
        display: flex;
        align-items: center;
        gap: 8px;
    }

    .rating-stars {
        display: flex;
        gap: 2px;
    }

    .rating-stars i {
        font-size: 12px;
        color: #d1d5db;
    }

    .rating-stars i.filled {
        color: #fbbf24;
    }

    .rating-text {
        font-size: 12px;
        color: #6b7280;
        font-weight: 500;
    }

    /* Status Badges */
    .status-badge {
        display: inline-flex;
        align-items: center;
        gap: 4px;
        padding: 4px 10px;
        border-radius: 20px;
        font-size: 11px;
        font-weight: 600;
    }

    .status-badge.completed {
        background: rgba(16, 185, 129, 0.1);
        color: #10b981;
    }

    .status-badge.in-progress {
        background: rgba(145, 68, 255, 0.1);
        color: #9144ff;
    }

    .status-badge.not-started {
        background: rgba(107, 114, 128, 0.1);
        color: #6b7280;
    }

    .course-title {
        font-size: 16px;
        font-weight: 600;
        color: #1f2937;
        margin-bottom: 16px;
        line-height: 1.4;
        display: -webkit-box;
        -webkit-line-clamp: 2;
        -webkit-box-orient: vertical;
        overflow: hidden;
        min-height: 44px;
    }

    /* Progress Section */
    .course-progress {
        margin-bottom: 16px;
    }

    .progress-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 8px;
    }

    .progress-label {
        font-size: 13px;
        color: #6b7280;
        font-weight: 500;
    }

    .progress-percentage {
        font-size: 13px;
        font-weight: 600;
        color: #9144ff;
    }

    .progress-bar-container {
        width: 100%;
        height: 6px;
        background: rgba(145, 68, 255, 0.1);
        border-radius: 3px;
        overflow: hidden;
        margin-bottom: 8px;
    }

    .progress-bar {
        height: 100%;
        background: linear-gradient(90deg, #9144ff, #7c3aed);
        border-radius: 3px;
        transition: width 0.5s ease;
    }

    .progress-details {
        display: flex;
        justify-content: flex-start;
    }

    .lessons-completed {
        font-size: 12px;
        color: #6b7280;
        display: flex;
        align-items: center;
        gap: 4px;
    }

    .lessons-completed i {
        color: #10b981;
        font-size: 12px;
    }

    /* Course Footer */
    .course-footer {
        margin-top: auto;
    }

    .btn-continue {
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 8px;
        width: 100%;
        padding: 12px 16px;
        background: linear-gradient(135deg, #9144ff, #7c3aed);
        color: white;
        border: none;
        border-radius: 8px;
        font-size: 14px;
        font-weight: 600;
        text-decoration: none;
        transition: all 0.3s ease;
    }

    .btn-continue:hover {
        background: linear-gradient(135deg, #7c3aed, #6d28d9);
        transform: translateY(-2px);
        box-shadow: 0 8px 20px rgba(145, 68, 255, 0.3);
        color: white;
        text-decoration: none;
    }

    .btn-continue i {
        font-size: 16px;
    }

    /* My Certificates Section Styling */
    .my-certificates-section {
        margin-bottom: 32px;
    }

    .my-certificates-section .section-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 24px;
    }

    .my-certificates-section .section-title {
        font-size: 1.5rem;
        font-weight: 700;
        color: var(--text-primary);
        margin: 0;
        display: flex;
        align-items: center;
        gap: 12px;
    }

    .my-certificates-section .section-title i {
        color: var(--primary-color);
        font-size: 1.25rem;
    }

    .my-certificates-section .certificate-count {
        background: rgba(145, 68, 255, 0.1);
        color: var(--primary-color);
        padding: 6px 12px;
        border-radius: 20px;
        font-size: 0.875rem;
        font-weight: 600;
        border: 1px solid rgba(145, 68, 255, 0.2);
    }

    .certificates-container {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
        gap: 20px;
        position: relative;
        z-index: 2;
    }

    .certificate-card {
        background: rgba(255, 255, 255, 0.95);
        backdrop-filter: blur(15px);
        border: 1px solid rgba(145, 68, 255, 0.1);
        border-radius: 16px;
        overflow: hidden;
        transition: all 0.3s ease;
        box-shadow: 0 4px 16px rgba(145, 68, 255, 0.08);
        position: relative;
        height: fit-content;
    }

    .certificate-card::before {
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

    .certificate-card:hover {
        transform: translateY(-4px);
        box-shadow: 0 8px 24px rgba(145, 68, 255, 0.15);
        border-color: rgba(145, 68, 255, 0.2);
    }

    .certificate-image {
        position: relative;
        height: 180px;
        overflow: hidden;
    }

    .certificate-image img {
        width: 100%;
        height: 100%;
        object-fit: cover;
        transition: transform 0.3s ease;
    }

    .certificate-card:hover .certificate-image img {
        transform: scale(1.05);
    }

    .certificate-overlay {
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        bottom: 0;
        background: linear-gradient(to bottom, transparent 0%, rgba(0, 0, 0, 0.3) 100%);
        display: flex;
        align-items: center;
        justify-content: center;
    }

    .certificate-badge {
        background: rgba(145, 68, 255, 0.9);
        color: white;
        width: 50px;
        height: 50px;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        backdrop-filter: blur(10px);
        font-size: 1.25rem;
    }

    .certificate-content {
        padding: 20px;
        position: relative;
        z-index: 2;
    }

    .certificate-title {
        font-size: 1rem;
        font-weight: 600;
        color: var(--text-primary);
        margin-bottom: 16px;
        line-height: 1.4;
        display: -webkit-box;
        -webkit-line-clamp: 2;
        -webkit-box-orient: vertical;
        overflow: hidden;
    }

    .certificate-info {
        margin-bottom: 16px;
    }

    .info-item {
        display: flex;
        align-items: center;
        gap: 8px;
        margin-bottom: 8px;
        font-size: 0.875rem;
        color: var(--text-secondary);
    }

    .info-item i {
        color: var(--primary-color);
        font-size: 0.875rem;
        width: 16px;
    }

    .certificate-actions {
        display: flex;
        gap: 8px;
    }

    .btn-download,
    .btn-share {
        flex: 1;
        padding: 10px 12px;
        border-radius: 8px;
        font-weight: 600;
        font-size: 0.875rem;
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 6px;
        transition: all 0.3s ease;
        border: none;
        cursor: pointer;
    }

    .btn-download {
        background: var(--primary-color);
        color: white;
    }

    .btn-download:hover {
        background: var(--primary-dark);
        transform: translateY(-1px);
        box-shadow: 0 4px 12px rgba(145, 68, 255, 0.3);
    }

    .btn-share {
        background: rgba(145, 68, 255, 0.1);
        color: var(--primary-color);
        border: 1px solid rgba(145, 68, 255, 0.2);
    }

    .btn-share:hover {
        background: rgba(145, 68, 255, 0.15);
        border-color: rgba(145, 68, 255, 0.3);
        transform: translateY(-1px);
    }

    .btn-download i,
    .btn-share i {
        font-size: 0.875rem;
    }

    /* Empty State Styling */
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

    .btn-explore {
        background: var(--primary-color);
        color: white;
        padding: 12px 24px;
        border-radius: 8px;
        text-decoration: none;
        font-weight: 600;
        font-size: 0.875rem;
        display: inline-flex;
        align-items: center;
        gap: 8px;
        transition: all 0.3s ease;
    }

    .btn-explore:hover {
        background: var(--primary-dark);
        color: white;
        text-decoration: none;
        transform: translateY(-1px);
        box-shadow: 0 4px 12px rgba(145, 68, 255, 0.3);
    }

    .btn-explore i {
        font-size: 0.875rem;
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

        #sidebar .nav-link {
            padding: 10px 16px;
            font-size: 0.875rem;
        }

        #sidebar .nav-link i {
            margin-right: 10px;
            font-size: 0.9rem;
        }

        .dashboard-stats {
            grid-template-columns: repeat(auto-fit, minmax(140px, 1fr));
            gap: 12px;
            margin-bottom: 20px;
        }

        .stat-card {
            padding: 16px 12px;
        }

        .stat-icon {
            width: 40px;
            height: 40px;
            font-size: 1.1rem;
            margin-bottom: 10px;
        }

        .stat-number {
            font-size: 1.5rem;
        }

        .stat-label {
            font-size: 0.7rem;
        }

        .subscription-card {
            padding: 20px;
            margin-bottom: 20px;
        }

        .subscription-header h2 {
            font-size: 1.25rem;
        }

        .subscription-stats {
            grid-template-columns: 1fr;
            gap: 12px;
        }

        .my-courses-section,
        .my-certificates-section {
            margin-bottom: 24px;
        }

        .my-courses-section .section-header,
        .my-certificates-section .section-header {
            flex-direction: column;
            align-items: flex-start;
            gap: 12px;
            margin-bottom: 20px;
        }

        .my-courses-section .section-title,
        .my-certificates-section .section-title {
            font-size: 1.25rem;
        }

        .my-courses-section .course-count,
        .my-certificates-section .certificate-count {
            align-self: flex-end;
        }

        .courses-container,
        .certificates-container {
            grid-template-columns: 1fr;
            gap: 16px;
        }

        /* Payment Plans Tablet Responsive */
        .payment-plans-section {
            padding: 20px;
        }

        .payment-stats-grid {
            grid-template-columns: repeat(3, 1fr);
            gap: 14px;
        }

        .plans-grid {
            grid-template-columns: repeat(2, 1fr);
            gap: 14px;
        }

        .course-card,
        .certificate-card {
            max-width: none;
        }

        .course-image-wrapper {
            padding-top: 56.25%; /* Keep 16:9 aspect ratio */
        }

        .course-content {
            padding: 16px;
        }

        .course-title {
            font-size: 15px;
            margin-bottom: 12px;
            min-height: 42px;
        }

        .btn-continue {
            padding: 10px 16px;
            font-size: 13px;
        }

        .empty-state {
            padding: 40px 16px;
        }

        .empty-icon {
            width: 60px;
            height: 60px;
            font-size: 1.5rem;
            margin-bottom: 16px;
        }

        .empty-state h3 {
            font-size: 1.125rem;
        }

        .empty-state p {
            font-size: 0.85rem;
            margin-bottom: 20px;
        }
    }

    @media (max-width: 576px) {
        .dashboard-stats {
            grid-template-columns: repeat(2, 1fr);
        }

        .courses-container {
            gap: 12px;
        }

        .course-image-wrapper {
            padding-top: 56.25%; /* Keep 16:9 aspect ratio */
        }

        .course-content {
            padding: 14px;
        }

        .course-title {
            font-size: 14px;
            min-height: 40px;
        }

        .btn-continue {
            padding: 8px 12px;
            font-size: 12px;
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
      <div class="col-md-9 col-lg-10">

        <!-- Dashboard Statistics -->
        <div class="dashboard-stats">
          <div class="stat-card">
            <div class="stat-icon" style="background: rgba(249, 115, 22, 0.1);">
              <i class="fas fa-book" style="color: #f97316;"></i>
            </div>
            <div class="stat-number">{{ count($data['buyCourses']) ?? 0 }}</div>
            <div class="stat-label">Enrolled Courses</div>
          </div>

          <div class="stat-card">
            <div class="stat-icon" style="background: rgba(168, 85, 247, 0.1);">
              <i class="fas fa-play-circle" style="color: #a855f7;"></i>
            </div>
            <div class="stat-number">0</div>
            <div class="stat-label">In Progress</div>
          </div>

          <div class="stat-card">
            <div class="stat-icon" style="background: rgba(59, 130, 246, 0.1);">
              <i class="fas fa-calendar-alt" style="color: #3b82f6;"></i>
            </div>
            <div class="stat-number">{{ Auth::guard('student')->user()->installmentPlans()->count() ?? 0 }}</div>
            <div class="stat-label">Payment Plans</div>
          </div>

          <div class="stat-card">
            <div class="stat-icon" style="background: var(--primary-light);">
              <i class="fas fa-crown" style="color: var(--primary-color);"></i>
            </div>
            <div class="stat-number">{{ Auth::guard('student')->user()->hasActiveSubscription() ? '1' : '0' }}</div>
            <div class="stat-label">Active Subscription</div>
          </div>

          <div class="stat-card">
            <div class="stat-icon" style="background: rgba(34, 197, 94, 0.1);">
              <i class="fas fa-check-circle" style="color: #22c55e;"></i>
            </div>
            <div class="stat-number">0</div>
            <div class="stat-label">Completed</div>
          </div>

          <div class="stat-card">
            <div class="stat-icon" style="background: rgba(16, 185, 129, 0.1);">
              <i class="fas fa-chart-line" style="color: #10b981;"></i>
            </div>
            <div class="stat-number">0</div>
            <div class="stat-label">Performance Score</div>
          </div>
        </div>

        <!-- Subscription Status Card -->
        <div class="subscription-card">
          <div class="subscription-header">
            <i class="fas fa-crown" style="font-size: 1.5rem;"></i>
            <h2>Subscription Status</h2>
          </div>

          @if($subscriptionStatus['has_subscription'])
            <div class="subscription-stats">
              <div class="subscription-stat">
                <h4>{{ $subscriptionStatus['subscription']->subscriptionPlan->name ?? 'Active' }}</h4>
                <p>Current Plan</p>
              </div>
              <div class="subscription-stat">
                <h4>
                  @if($subscriptionStatus['subscription']->is_lifetime)
                    ∞
                  @else
                    {{ $subscriptionStatus['subscription']->days_remaining ?? 0 }} days
                  @endif
                </h4>
                <p>
                  @if($subscriptionStatus['subscription']->is_lifetime)
                    Lifetime Access
                  @else
                    Remaining
                  @endif
                </p>
              </div>
              <div class="subscription-stat">
                <h4>{{ $subscriptionStatus['subscription']->formatted_expiration ?? 'N/A' }}</h4>
                <p>Expires On</p>
              </div>
            </div>

            <div class="subscription-actions">
              <a href="{{ route('subscriptions.plans') }}" class="btn-glass">
                <i class="fas fa-cog"></i>
                View Plans
              </a>
              @if($subscriptionStatus['status'] === 'expiring_soon')
                <a href="{{ route('subscriptions.plans') }}" class="btn-glass" style="background: rgba(245, 158, 11, 0.2); border-color: rgba(245, 158, 11, 0.3);">
                  <i class="fas fa-sync"></i>
                  Renew Now
                </a>
              @endif
            </div>
          @else
            <div class="subscription-stats">
              <div class="subscription-stat" style="grid-column: 1 / -1; text-align: left;">
                <h4>No Active Subscription</h4>
                <p>Get unlimited access to all courses with a subscription plan</p>
              </div>
            </div>

            <div class="subscription-actions">
              <a href="{{ route('subscriptions.plans') }}" class="btn-glass">
                <i class="fas fa-crown"></i>
                Get Subscription
              </a>
            </div>
          @endif
        </div>

        <!-- Subscription History Section -->
        @if($subscriptionStatus['has_subscription'] && isset($student))
          @php
            $subscriptions = $student->subscriptions()->with('subscriptionPlan')->latest()->take(5)->get();
          @endphp
          @if($subscriptions->count() > 0)
            <div style="background: var(--bg-white); border: 1px solid var(--border-light); border-radius: 16px; padding: 32px; margin-bottom: 40px; box-shadow: var(--shadow-md);">
              <div class="section-header">
                <h3 class="section-title">Recent Subscription History</h3>
                <a href="{{ route('subscriptions.plans') }}" style="color: var(--primary-color); text-decoration: none; font-weight: 600;">
                  <i class="fas fa-external-link-alt mr-1"></i>View All Plans
                </a>
              </div>

              <div class="table-responsive">
                <table class="table" style="margin: 0;">
                  <thead>
                    <tr style="border-bottom: 2px solid var(--border-light);">
                      <th style="color: var(--text-primary); font-weight: 600; padding: 16px 0;">Plan</th>
                      <th style="color: var(--text-primary); font-weight: 600; padding: 16px 0;">Duration</th>
                      <th style="color: var(--text-primary); font-weight: 600; padding: 16px 0;">Amount</th>
                      <th style="color: var(--text-primary); font-weight: 600; padding: 16px 0;">Status</th>
                      <th style="color: var(--text-primary); font-weight: 600; padding: 16px 0;">Expiry</th>
                    </tr>
                  </thead>
                  <tbody>
                    @foreach($subscriptions as $subscription)
                      <tr style="border-bottom: 1px solid var(--border-light);">
                        <td style="padding: 16px 0;">
                          <strong style="color: var(--text-primary);">{{ $subscription->subscriptionPlan->name }}</strong>
                        </td>
                        <td style="padding: 16px 0; color: var(--text-secondary);">
                          {{ $subscription->subscriptionPlan->duration_months }} months
                        </td>
                        <td style="padding: 16px 0; color: var(--text-secondary);">
                          ৳{{ number_format($subscription->paid_amount, 0) }}
                        </td>
                        <td style="padding: 16px 0;">
                          @if($subscription->is_active)
                            <span style="background: rgba(16, 185, 129, 0.1); color: #10b981; padding: 4px 12px; border-radius: 20px; font-size: 0.875rem; font-weight: 600;">Active</span>
                          @else
                            <span style="background: rgba(107, 114, 128, 0.1); color: #6b7280; padding: 4px 12px; border-radius: 20px; font-size: 0.875rem; font-weight: 600;">Expired</span>
                          @endif
                        </td>
                        <td style="padding: 16px 0; color: var(--text-secondary);">
                          {{ $subscription->expires_at ? $subscription->expires_at->format('M d, Y') : 'Lifetime' }}
                        </td>
                      </tr>
                    @endforeach
                  </tbody>
                </table>
              </div>
            </div>
          @endif
        @endif

        <!-- Quiz Dashboard Widget -->
        @include('frontend.userPanel.student.partials.quiz-dashboard-widget')

        <!-- My Courses Section - Fixed Version -->
        <div class="dashboard-section my-courses-section">
            <div class="section-header">
                <h2 class="section-title">
                    <i class="fas fa-graduation-cap"></i>
                    My Courses
                </h2>
                <span class="course-count">{{ count($data['buyCourses']) }} {{ count($data['buyCourses']) === 1 ? 'Course' : 'Courses' }}</span>
            </div>

            <div class="courses-container">
                @forelse ($data['buyCourses'] as $buyCourse)
                    @php
                        $reviews = App\Models\Review::where('course_id', $buyCourse->id)->get();
                        $averageRating = number_format(App\Models\Review::where('course_id', $buyCourse->id)->avg('rating') ?? 0, 1);
                        $totalReviews = count($reviews);

                        // Calculate real progress based on lesson completion
                        $course = $buyCourse->course;
                        $student = Auth::guard('student')->user();
                        $progressData = $course ? $course->getProgressForStudent($student) : [
                            'total_lessons' => 0,
                            'completed_lessons' => 0,
                            'progress_percentage' => 0,
                            'completed_lesson_ids' => []
                        ];
                        $progressPercentage = round($progressData['progress_percentage'], 1);
                        
                        // Fix image path - simpler and more reliable
                        $imagePath = '';
                        if ($buyCourse->course && $buyCourse->course->image) {
                            // Try different path formats
                            $image = $buyCourse->course->image;
                            
                            // If it's already a full URL
                            if (filter_var($image, FILTER_VALIDATE_URL)) {
                                $imagePath = $image;
                            }
                            // If it starts with 'uploads/' or similar
                            elseif (strpos($image, 'uploads/') === 0 || strpos($image, 'storage/') === 0) {
                                $imagePath = asset($image);
                            }
                            // If it's just a filename, assume it's in uploads
                            else {
                                $imagePath = asset('uploads/' . ltrim($image, '/'));
                            }
                        }
                        
                        // Fallback to a reliable placeholder if no image or path is invalid
                        if (empty($imagePath)) {
                            $imagePath = 'https://via.placeholder.com/400x200/9144ff/ffffff?text=' . urlencode($buyCourse->course?->title ?? 'Course');
                        }
                    @endphp

                    <div class="course-card">
                        <div class="course-image-wrapper">
                            <div class="course-image">
                                <img src="{{ $imagePath }}" 
                                     alt="{{ $buyCourse->course?->title ?? 'Course' }}"
                                     loading="lazy"
                                     onerror="this.onerror=null; this.src='https://via.placeholder.com/400x200/9144ff/ffffff?text=Course+Image';">
                            </div>
                        </div>

                        <div class="course-content">
                            <div class="course-header">
                                <div class="course-rating">
                                    <div class="rating-stars">
                                        @for ($i = 1; $i <= 5; $i++)
                                            <i class="fas fa-star {{ $i <= floor($averageRating) ? 'filled' : '' }}"></i>
                                        @endfor
                                    </div>
                                    <span class="rating-text">{{ $averageRating }} ({{ $totalReviews }})</span>
                                </div>

                                <div class="course-status">
                                    @if($progressPercentage >= 100)
                                        <span class="status-badge completed">
                                            <i class="fas fa-check-circle"></i> Completed
                                        </span>
                                    @elseif($progressPercentage > 0)
                                        <span class="status-badge in-progress">
                                            <i class="fas fa-play-circle"></i> In Progress
                                        </span>
                                    @else
                                        <span class="status-badge not-started">
                                            <i class="fas fa-clock"></i> Not Started
                                        </span>
                                    @endif
                                </div>
                            </div>

                            <h3 class="course-title">{{ $buyCourse->course?->title ?? 'Course Title' }}</h3>

                            <div class="course-progress">
                                <div class="progress-header">
                                    <span class="progress-label">Course Progress</span>
                                    <span class="progress-percentage">{{ $progressPercentage }}%</span>
                                </div>
                                <div class="progress-bar-container">
                                    <div class="progress-bar" style="width: {{ $progressPercentage }}%"></div>
                                </div>
                                <div class="progress-details">
                                    <span class="lessons-completed">
                                        <i class="fas fa-check-circle"></i>
                                        {{ $progressData['completed_lessons'] }}/{{ $progressData['total_lessons'] }} Lessons
                                    </span>
                                </div>
                            </div>

                            <div class="course-footer">
                                <a href="{{ route('student.course.view', ['courseId' => $buyCourse->course?->id ?? $buyCourse->course_id]) }}" class="btn-continue">
                                    <i class="fas fa-play-circle"></i>
                                    <span>{{ $progressPercentage > 0 ? 'Continue Learning' : 'Start Course' }}</span>
                                </a>
                            </div>
                        </div>
                    </div>
                @empty
                    <div class="empty-state">
                        <div class="empty-icon">
                            <i class="fas fa-graduation-cap"></i>
                        </div>
                        <h3>No Courses Yet</h3>
                        <p>Start your learning journey by enrolling in a course</p>
                        <a href="{{ route('recorded.courses') }}" class="btn-explore">
                            <i class="fas fa-search"></i>
                            Explore Courses
                        </a>
                    </div>
                @endforelse
            </div>
        </div>

        <!-- My Certificates Section -->
        <div class="dashboard-section my-certificates-section">
          <div class="section-header">
            <h2 class="section-title">
              <i class="fas fa-certificate"></i>
              My Certificates
            </h2>
            <span class="certificate-count">{{ count($data['certificate']) }} {{ count($data['certificate']) === 1 ? 'Certificate' : 'Certificates' }}</span>
          </div>

          <div class="certificates-container">
            @forelse ($data['certificate'] as $certificate)
              <div class="certificate-card">
                <div class="certificate-image">
                  <img src="{{ asset($certificate->image) }}" alt="{{ $certificate->course?->title ?? 'Certificate' }}">
                  <div class="certificate-overlay">
                    <div class="certificate-badge">
                      <i class="fas fa-award"></i>
                    </div>
                  </div>
                </div>

                <div class="certificate-content">
                  <h3 class="certificate-title">{{ $certificate->course?->title ?? 'Course Certificate' }}</h3>

                  <div class="certificate-info">
                    <div class="info-item">
                      <i class="fas fa-calendar-alt"></i>
                      <span>Issued: {{ date('M d, Y', strtotime($certificate->created_at)) }}</span>
                    </div>
                    <div class="info-item">
                      <i class="fas fa-check-circle"></i>
                      <span>Verified Certificate</span>
                    </div>
                  </div>

                  <div class="certificate-actions">
                    <button class="btn-download" onclick="downloadCertificate('{{ $certificate->id }}')">
                      <i class="fas fa-download"></i>
                      Download
                    </button>
                    <button class="btn-share" onclick="shareCertificate('{{ $certificate->id }}')">
                      <i class="fas fa-share-alt"></i>
                      Share
                    </button>
                  </div>
                </div>
              </div>
            @empty
              <div class="empty-state">
                <div class="empty-icon">
                  <i class="fas fa-certificate"></i>
                </div>
                <h3>No Certificates Yet</h3>
                <p>Complete courses to earn certificates and showcase your achievements</p>
                <a href="{{ route('recorded.courses') }}" class="btn-explore">
                  <i class="fas fa-graduation-cap"></i>
                  Start Learning
                </a>
              </div>
            @endforelse
          </div>
        </div>

      </div>
    </div>
  </div>
</div>

<script>
// Certificate action functions
function downloadCertificate(certificateId) {
    // Implement certificate download functionality
    console.log('Downloading certificate:', certificateId);
    // You can add actual download logic here
    alert('Certificate download functionality will be implemented');
}

function shareCertificate(certificateId) {
    // Implement certificate sharing functionality
    console.log('Sharing certificate:', certificateId);
    // You can add actual sharing logic here
    if (navigator.share) {
        navigator.share({
            title: 'My Certificate',
            text: 'Check out my certificate!',
            url: window.location.href
        });
    } else {
        // Fallback for browsers that don't support Web Share API
        alert('Certificate sharing functionality will be implemented');
    }
}
</script>

@push('script')
<script>
  function openNav() {
    document.getElementById("sidebar").style.width = "200px";
  }

  function closeNav() {
    document.getElementById("sidebar").style.width = "0";
  }
</script>
@endpush
@endsection