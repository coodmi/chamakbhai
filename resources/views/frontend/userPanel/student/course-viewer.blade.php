@extends('frontend.master')

@push('style')
<style>
    :root {
        --primary-color: #9144ff;
        --primary-light: rgba(145, 68, 255, 0.1);
        --primary-dark: #7c3aed;
        --success-color: #10b981;
        --warning-color: #f59e0b;
        --danger-color: #ef4444;
        --text-primary: #1a202c;
        --text-secondary: #4a5568;
        --text-muted: #718096;
        --border-color: #e2e8f0;
        --bg-light: #f7fafc;
        --bg-white: #ffffff;
        --shadow-sm: 0 1px 3px 0 rgba(0, 0, 0, 0.1), 0 1px 2px 0 rgba(0, 0, 0, 0.06);
        --shadow-md: 0 4px 6px -1px rgba(0, 0, 0, 0.1), 0 2px 4px -1px rgba(0, 0, 0, 0.06);
        --shadow-lg: 0 10px 15px -3px rgba(0, 0, 0, 0.1), 0 4px 6px -2px rgba(0, 0, 0, 0.05);
        --glass-bg: rgba(255, 255, 255, 0.95);
        --glass-border: rgba(145, 68, 255, 0.1);
    }

    body {
        font-family: 'Inter', -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif;
        background-color: var(--bg-light);
        color: var(--text-primary);
        line-height: 1.6;
    }

    .course-viewer {
        background-color: var(--bg-light);
        min-height: 100vh;
        padding: 24px 0;
    }

    .course-viewer-container {
        max-width: 1400px;
        margin: 0 auto;
        padding: 0 24px;
    }

    .course-header {
        background: var(--bg-white);
        border: 1px solid var(--border-color);
        border-radius: 16px;
        padding: 32px;
        margin-bottom: 24px;
        box-shadow: var(--shadow-sm);
        position: relative;
        overflow: hidden;
    }

    .course-header::before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        height: 4px;
        background: linear-gradient(90deg, var(--primary-color), var(--primary-dark));
    }

    .course-title {
        font-size: 2.25rem;
        font-weight: 700;
        margin-bottom: 16px;
        color: var(--text-primary);
        line-height: 1.2;
    }

    .course-meta {
        display: flex;
        gap: 32px;
        align-items: center;
        flex-wrap: wrap;
    }

    .meta-item {
        display: flex;
        align-items: center;
        gap: 8px;
        font-size: 0.95rem;
        color: var(--text-secondary);
        font-weight: 500;
    }

    .meta-item i {
        color: var(--primary-color);
        font-size: 1rem;
    }

    .progress-container {
        background: var(--bg-white);
        border: 1px solid var(--border-color);
        border-radius: 16px;
        padding: 24px;
        margin-bottom: 24px;
        box-shadow: var(--shadow-sm);
    }

    .progress-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 16px;
    }

    .progress-header h3 {
        color: var(--text-primary);
        font-size: 1.25rem;
        font-weight: 600;
        margin: 0;
    }

    .progress-stats {
        text-align: right;
        color: var(--text-secondary);
    }

    .progress-percentage {
        font-weight: 700;
        font-size: 1.125rem;
        color: var(--primary-color);
    }

    .progress-bar-container {
        background: var(--bg-light);
        border-radius: 8px;
        height: 8px;
        overflow: hidden;
        position: relative;
    }

    .progress-bar {
        background: var(--primary-color);
        height: 100%;
        border-radius: 8px;
        transition: width 0.3s ease;
        position: relative;
    }

    .progress-bar::after {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        bottom: 0;
        background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.3), transparent);
        animation: shimmer 2s infinite;
    }

    @keyframes shimmer {
        0% { transform: translateX(-100%); }
        100% { transform: translateX(100%); }
    }

    .completion-badge {
        background: var(--success-color);
        color: white;
        padding: 8px 16px;
        border-radius: 20px;
        font-weight: 600;
        font-size: 0.875rem;
        display: inline-flex;
        align-items: center;
        gap: 6px;
        margin-top: 16px;
    }

    .certificate-link {
        background: var(--primary-color);
        color: white;
        padding: 8px 16px;
        border-radius: 20px;
        font-weight: 600;
        font-size: 0.875rem;
        text-decoration: none;
        display: inline-flex;
        align-items: center;
        gap: 6px;
        margin-left: 12px;
        transition: all 0.3s ease;
    }

    .certificate-link:hover {
        background: var(--primary-dark);
        transform: translateY(-1px);
        box-shadow: var(--shadow-md);
    }

    .main-content {
        display: grid;
        grid-template-columns: 1fr 400px;
        gap: 24px;
        align-items: start;
    }

    .video-section {
        background: var(--bg-white);
        border: 1px solid var(--border-color);
        border-radius: 16px;
        overflow: hidden;
        box-shadow: var(--shadow-sm);
    }

    .video-container {
        position: relative;
        padding-bottom: 56.25%;
        height: 0;
        overflow: hidden;
        background: #000;
        border-radius: 16px 16px 0 0;
    }

    .video-container iframe {
        position: absolute;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        border: none;
    }

    .video-controls {
        padding: 24px;
        background: var(--bg-white);
    }

    .lesson-title {
        font-size: 1.5rem;
        font-weight: 700;
        margin-bottom: 12px;
        color: var(--text-primary);
        line-height: 1.3;
    }

    .lesson-description {
        color: var(--text-secondary);
        line-height: 1.6;
        margin-bottom: 20px;
        font-size: 0.95rem;
    }

    .control-buttons {
        display: flex;
        gap: 16px;
        align-items: center;
        flex-wrap: wrap;
    }

    .btn-complete {
        background: var(--success-color);
        color: white;
        border: none;
        padding: 12px 24px;
        border-radius: 8px;
        font-weight: 600;
        cursor: pointer;
        transition: all 0.3s ease;
        display: flex;
        align-items: center;
        gap: 8px;
        font-size: 0.95rem;
        box-shadow: var(--shadow-sm);
    }

    .btn-complete:hover {
        background: #059669;
        transform: translateY(-1px);
        box-shadow: var(--shadow-md);
    }

    .btn-complete.completed {
        background: var(--text-muted);
        cursor: not-allowed;
        opacity: 0.8;
    }

    .btn-complete.completed:hover {
        transform: none;
        box-shadow: var(--shadow-sm);
    }

    .lesson-duration {
        color: var(--text-muted);
        font-size: 0.875rem;
        display: flex;
        align-items: center;
        gap: 6px;
    }

    .no-lesson-content {
        padding: 64px 32px;
        text-align: center;
        color: var(--text-secondary);
        background: var(--bg-white);
    }

    .no-lesson-content i {
        font-size: 3rem;
        margin-bottom: 16px;
        color: var(--text-muted);
    }

    .no-lesson-content h3 {
        color: var(--text-primary);
        margin-bottom: 8px;
        font-weight: 600;
    }

    .sidebar {
        background: var(--bg-white);
        border: 1px solid var(--border-color);
        border-radius: 16px;
        padding: 24px;
        max-height: 80vh;
        overflow-y: auto;
        box-shadow: var(--shadow-sm);
        position: sticky;
        top: 24px;
    }

    .sidebar-title {
        color: var(--text-primary);
        font-size: 1.25rem;
        font-weight: 700;
        margin-bottom: 20px;
        display: flex;
        align-items: center;
        gap: 10px;
        padding-bottom: 16px;
        border-bottom: 2px solid var(--bg-light);
    }

    .sidebar-title i {
        color: var(--primary-color);
    }

    .lesson-list {
        list-style: none;
        padding: 0;
        margin: 0;
    }

    .lesson-item {
        background: var(--bg-light);
        border: 1px solid var(--border-color);
        border-radius: 12px;
        margin-bottom: 8px;
        padding: 16px;
        cursor: pointer;
        transition: all 0.3s ease;
        position: relative;
        overflow: hidden;
    }

    .lesson-item::before {
        content: '';
        position: absolute;
        left: 0;
        top: 0;
        bottom: 0;
        width: 4px;
        background: transparent;
        transition: background 0.3s ease;
    }

    .lesson-item:hover {
        background: var(--bg-white);
        border-color: var(--primary-light);
        transform: translateY(-1px);
        box-shadow: var(--shadow-sm);
    }

    .lesson-item:hover::before {
        background: var(--primary-color);
    }

    .lesson-item.active {
        background: var(--primary-light);
        border-color: var(--primary-color);
        box-shadow: var(--shadow-md);
    }

    .lesson-item.active::before {
        background: var(--primary-color);
    }

    .lesson-item.completed {
        background: rgba(16, 185, 129, 0.05);
        border-color: rgba(16, 185, 129, 0.2);
    }

    .lesson-item.completed::before {
        background: var(--success-color);
    }

    .lesson-item.locked {
        background: rgba(239, 68, 68, 0.05);
        border-color: rgba(239, 68, 68, 0.2);
        cursor: not-allowed;
        opacity: 0.7;
    }

    /* Access Required Modal Styles */
    .access-modal {
        backdrop-filter: blur(10px);
        -webkit-backdrop-filter: blur(10px);
    }

    .access-modal .modal-content {
        background: var(--glass-bg);
        backdrop-filter: blur(20px);
        -webkit-backdrop-filter: blur(20px);
        border: 1px solid var(--glass-border);
        border-radius: 20px;
        box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.25);
        overflow: hidden;
        position: relative;
    }

    .access-modal .modal-content::before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        height: 4px;
        background: linear-gradient(90deg, var(--primary-color), var(--primary-dark));
    }

    .access-modal .modal-header {
        background: transparent;
        border: none;
        padding: 32px 32px 0;
        position: relative;
    }

    .access-modal .modal-title {
        color: var(--text-primary);
        font-size: 24px;
        font-weight: 700;
        margin: 0;
        display: flex;
        align-items: center;
        gap: 12px;
    }

    .access-modal .modal-title i {
        color: var(--primary-color);
        font-size: 28px;
    }

    .access-modal .btn-close {
        background: rgba(239, 68, 68, 0.1);
        border: 1px solid rgba(239, 68, 68, 0.2);
        border-radius: 50%;
        width: 40px;
        height: 40px;
        display: flex;
        align-items: center;
        justify-content: center;
        opacity: 1;
        transition: all 0.3s ease;
        position: absolute;
        top: 20px;
        right: 20px;
    }

    .access-modal .btn-close:hover {
        background: rgba(239, 68, 68, 0.2);
        transform: scale(1.1);
    }

    .access-modal .modal-body {
        padding: 24px 32px 32px;
    }

    .access-modal .access-message {
        color: var(--text-secondary);
        font-size: 16px;
        line-height: 1.6;
        margin-bottom: 24px;
        text-align: center;
    }

    .access-modal .access-actions {
        display: flex;
        gap: 16px;
        justify-content: center;
        flex-wrap: wrap;
    }

    .access-modal .btn-upgrade {
        background: linear-gradient(135deg, var(--primary-color), var(--primary-dark));
        color: white;
        border: none;
        border-radius: 12px;
        padding: 14px 28px;
        font-size: 16px;
        font-weight: 600;
        display: flex;
        align-items: center;
        gap: 8px;
        transition: all 0.3s ease;
        text-decoration: none;
        min-width: 160px;
        justify-content: center;
    }

    .access-modal .btn-upgrade:hover {
        transform: translateY(-2px);
        box-shadow: 0 10px 25px rgba(145, 68, 255, 0.3);
        color: white;
        text-decoration: none;
    }

    .access-modal .btn-subscribe {
        background: rgba(145, 68, 255, 0.1);
        color: var(--primary-color);
        border: 2px solid var(--primary-color);
        border-radius: 12px;
        padding: 12px 28px;
        font-size: 16px;
        font-weight: 600;
        display: flex;
        align-items: center;
        gap: 8px;
        transition: all 0.3s ease;
        text-decoration: none;
        min-width: 160px;
        justify-content: center;
    }

    .access-modal .btn-subscribe:hover {
        background: var(--primary-color);
        color: white;
        transform: translateY(-2px);
        box-shadow: 0 10px 25px rgba(145, 68, 255, 0.2);
        text-decoration: none;
    }

    .access-modal .lesson-info {
        background: rgba(145, 68, 255, 0.05);
        border: 1px solid rgba(145, 68, 255, 0.1);
        border-radius: 12px;
        padding: 20px;
        margin-bottom: 24px;
        text-align: center;
    }

    .access-modal .lesson-title {
        color: var(--text-primary);
        font-size: 18px;
        font-weight: 600;
        margin-bottom: 8px;
    }

    .access-modal .lesson-course {
        color: var(--text-muted);
        font-size: 14px;
    }

    /* Responsive adjustments */
    @media (max-width: 768px) {
        .access-modal .modal-content {
            margin: 20px;
            border-radius: 16px;
        }

        .access-modal .modal-header,
        .access-modal .modal-body {
            padding-left: 24px;
            padding-right: 24px;
        }

        .access-modal .access-actions {
            flex-direction: column;
        }

        .access-modal .btn-upgrade,
        .access-modal .btn-subscribe {
            width: 100%;
        }
    }

    .lesson-item.locked::before {
        background: var(--danger-color);
    }

    .lesson-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 8px;
    }

    .lesson-number {
        font-weight: 600;
        font-size: 0.875rem;
        color: var(--primary-color);
        background: var(--primary-light);
        padding: 4px 8px;
        border-radius: 6px;
    }

    .lesson-status {
        display: flex;
        align-items: center;
        gap: 4px;
        font-size: 0.875rem;
    }

    .lesson-name {
        font-weight: 600;
        margin-bottom: 8px;
        color: var(--text-primary);
        font-size: 0.95rem;
        line-height: 1.4;
    }

    .lesson-item.active .lesson-name {
        color: var(--primary-dark);
    }

    .lesson-item.completed .lesson-name {
        color: var(--success-color);
    }

    .lesson-item.locked .lesson-name {
        color: var(--text-muted);
    }

    .lesson-duration {
        font-size: 0.8rem;
        color: var(--text-muted);
        display: flex;
        align-items: center;
        gap: 4px;
    }

    .lesson-progress-bar {
        margin-top: 8px;
        background: var(--border-color);
        height: 3px;
        border-radius: 2px;
        overflow: hidden;
    }

    .lesson-progress-fill {
        background: var(--primary-color);
        height: 100%;
        transition: width 0.3s ease;
        border-radius: 2px;
    }

    /* Quiz Item Styles */
    .quiz-item {
        background: rgba(145, 68, 255, 0.05);
        border: 1px solid rgba(145, 68, 255, 0.2);
        border-radius: 12px;
        padding: 16px;
        margin: 8px 0;
        cursor: pointer;
        transition: all 0.3s ease;
        position: relative;
        overflow: hidden;
    }

    .quiz-item::before {
        content: '';
        position: absolute;
        left: 0;
        top: 0;
        bottom: 0;
        width: 4px;
        background: var(--primary-color);
        transition: all 0.3s ease;
    }

    .quiz-item.quiz-passed::before {
        background: var(--success-color);
    }

    .quiz-item.quiz-failed::before {
        background: var(--danger-color);
    }

    .quiz-item:hover {
        background: rgba(145, 68, 255, 0.1);
        border-color: rgba(145, 68, 255, 0.4);
        transform: translateX(4px);
    }

    .quiz-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 8px;
    }

    .quiz-icon {
        width: 32px;
        height: 32px;
        background: rgba(145, 68, 255, 0.1);
        border-radius: 8px;
        display: flex;
        align-items: center;
        justify-content: center;
        color: var(--primary-color);
        font-size: 0.9rem;
    }

    .quiz-item.quiz-passed .quiz-icon {
        background: rgba(16, 185, 129, 0.1);
        color: var(--success-color);
    }

    .quiz-item.quiz-failed .quiz-icon {
        background: rgba(239, 68, 68, 0.1);
        color: var(--danger-color);
    }

    .quiz-name {
        font-weight: 600;
        color: var(--text-primary);
        font-size: 0.9rem;
        margin-bottom: 6px;
        line-height: 1.3;
    }

    .quiz-meta {
        font-size: 0.8rem;
        color: var(--text-secondary);
        margin-bottom: 12px;
    }

    .quiz-score.passed {
        color: var(--success-color);
        font-weight: 600;
    }

    .quiz-score.failed {
        color: var(--danger-color);
        font-weight: 600;
    }

    .quiz-info {
        color: var(--text-muted);
    }

    .quiz-action {
        display: flex;
        justify-content: flex-end;
    }

    .quiz-btn {
        background: var(--primary-color);
        color: white;
        border: none;
        border-radius: 8px;
        padding: 8px 12px;
        font-size: 0.8rem;
        font-weight: 600;
        cursor: pointer;
        transition: all 0.3s ease;
        display: flex;
        align-items: center;
        gap: 6px;
    }

    .quiz-btn:hover {
        background: var(--primary-dark);
        transform: translateY(-1px);
        box-shadow: 0 4px 12px rgba(145, 68, 255, 0.3);
    }

    .quiz-btn:disabled {
        background: var(--text-muted);
        cursor: not-allowed;
        transform: none;
        box-shadow: none;
    }

    .quiz-btn i {
        font-size: 0.75rem;
    }

    /* Lesson Quiz Prompt Styles */
    .lesson-quiz-prompt {
        background: rgba(145, 68, 255, 0.05);
        border: 1px solid rgba(145, 68, 255, 0.2);
        border-radius: 16px;
        padding: 24px;
        margin-top: 24px;
        backdrop-filter: blur(10px);
        box-shadow: var(--shadow-sm);
    }

    .quiz-prompt-header {
        display: flex;
        align-items: flex-start;
        gap: 16px;
        margin-bottom: 20px;
    }

    .quiz-prompt-icon {
        width: 48px;
        height: 48px;
        background: rgba(145, 68, 255, 0.1);
        border-radius: 12px;
        display: flex;
        align-items: center;
        justify-content: center;
        color: var(--primary-color);
        font-size: 1.25rem;
        flex-shrink: 0;
    }

    .quiz-prompt-content h4 {
        margin: 0 0 8px 0;
        color: var(--text-primary);
        font-weight: 700;
        font-size: 1.25rem;
    }

    .quiz-status {
        margin: 0;
        font-size: 0.95rem;
        font-weight: 500;
    }

    .quiz-status.passed {
        color: var(--success-color);
    }

    .quiz-status.failed {
        color: var(--danger-color);
    }

    .quiz-status.pending {
        color: var(--text-secondary);
    }

    .quiz-prompt-actions {
        display: flex;
        justify-content: flex-end;
    }

    .btn-quiz-start {
        background: var(--primary-color);
        color: white;
        border: none;
        border-radius: 12px;
        padding: 12px 24px;
        font-size: 0.95rem;
        font-weight: 600;
        cursor: pointer;
        transition: all 0.3s ease;
        display: flex;
        align-items: center;
        gap: 8px;
        box-shadow: 0 4px 16px rgba(145, 68, 255, 0.2);
    }

    .btn-quiz-start:hover {
        background: var(--primary-dark);
        transform: translateY(-2px);
        box-shadow: 0 6px 20px rgba(145, 68, 255, 0.3);
    }

    .btn-quiz-start i {
        font-size: 0.9rem;
    }

    /* Responsive Design */
    @media (max-width: 1200px) {
        .main-content {
            grid-template-columns: 1fr 350px;
            gap: 20px;
        }
    }

    @media (max-width: 1024px) {
        .main-content {
            grid-template-columns: 1fr;
            gap: 20px;
        }

        .sidebar {
            max-height: 400px;
            position: static;
        }
    }

    @media (max-width: 768px) {
        .course-viewer-container {
            padding: 0 16px;
        }

        .course-header {
            padding: 24px 20px;
        }

        .course-title {
            font-size: 1.875rem;
        }

        .course-meta {
            gap: 20px;
        }

        .meta-item {
            font-size: 0.875rem;
        }

        .progress-container {
            padding: 20px;
        }

        .video-controls {
            padding: 20px;
        }

        .lesson-title {
            font-size: 1.25rem;
        }

        .sidebar {
            padding: 20px;
        }

        .lesson-item {
            padding: 12px;
        }
    }

    @media (max-width: 480px) {
        .course-viewer-container {
            padding: 0 12px;
        }

        .course-header {
            padding: 20px 16px;
        }

        .course-title {
            font-size: 1.5rem;
        }

        .course-meta {
            flex-direction: column;
            align-items: flex-start;
            gap: 12px;
        }

        .control-buttons {
            flex-direction: column;
            align-items: stretch;
        }

        .btn-complete {
            justify-content: center;
        }
    }

    /* Custom Scrollbar */
    .sidebar::-webkit-scrollbar {
        width: 6px;
    }

    .sidebar::-webkit-scrollbar-track {
        background: var(--bg-light);
        border-radius: 3px;
    }

    .sidebar::-webkit-scrollbar-thumb {
        background: var(--primary-color);
        border-radius: 3px;
    }

    .sidebar::-webkit-scrollbar-thumb:hover {
        background: var(--primary-dark);
    }

    /* Focus States for Accessibility */
    .lesson-item:focus {
        outline: 2px solid var(--primary-color);
        outline-offset: 2px;
    }

    .btn-complete:focus {
        outline: 2px solid var(--primary-color);
        outline-offset: 2px;
    }

    /* Loading States */
    .btn-complete.loading {
        position: relative;
        color: transparent;
    }

    .btn-complete.loading::after {
        content: '';
        position: absolute;
        width: 16px;
        height: 16px;
        top: 50%;
        left: 50%;
        margin-left: -8px;
        margin-top: -8px;
        border: 2px solid transparent;
        border-top-color: #ffffff;
        border-radius: 50%;
        animation: spin 1s linear infinite;
    }

    @keyframes spin {
        0% { transform: rotate(0deg); }
        100% { transform: rotate(360deg); }
    }

    /* Notification Styles */
    .notification {
        position: fixed;
        top: 24px;
        right: 24px;
        background: var(--bg-white);
        border: 1px solid var(--border-color);
        border-radius: 12px;
        padding: 16px 20px;
        box-shadow: var(--shadow-lg);
        z-index: 9000;
        transform: translateX(100%);
        transition: transform 0.3s ease;
        max-width: 400px;
    }

    .notification.show {
        transform: translateX(0);
    }

    .notification.success {
        border-left: 4px solid var(--success-color);
    }

    .notification.error {
        border-left: 4px solid var(--danger-color);
    }

    .notification.info {
        border-left: 4px solid var(--primary-color);
    }
</style>
@endpush

@section('title', 'Course Viewer - ' . $course->title)

@section('content')
<div class="course-viewer">
    <div class="course-viewer-container">
        <!-- Course Header -->
        <div class="course-header">
            <h1 class="course-title">{{ $course->title }}</h1>
            <div class="course-meta">
                <div class="meta-item">
                    <i class="fas fa-user"></i>
                    <span>{{ $course->trainers->first()->trainer->name ?? 'Instructor' }}</span>
                </div>
                <div class="meta-item">
                    <i class="fas fa-play-circle"></i>
                    <span>{{ $course->lessons->count() }} Lessons</span>
                </div>
                <div class="meta-item">
                    <i class="fas fa-clock"></i>
                    <span>{{ $course->duration ?? 'Self-paced' }}</span>
                </div>
                @if($accessType === 'subscription')
                <div class="meta-item">
                    <i class="fas fa-crown" style="color: #fbbf24;"></i>
                    <span>Subscription Access</span>
                </div>
                @endif
            </div>
        </div>

        <!-- Progress Section -->
        <div class="progress-container">
            <div class="progress-header">
                <h3>
                    <i class="fas fa-chart-line"></i>
                    Course Progress
                </h3>
                <div class="progress-stats">
                    <div class="progress-percentage">{{ $progressData['progress_percentage'] }}% Complete</div>
                    <div style="font-size: 0.875rem; margin-top: 2px;">
                        {{ $progressData['completed_lessons'] }} of {{ $progressData['total_lessons'] }} lessons
                    </div>
                    @if($progressData['total_watch_time_formatted'])
                        <div style="font-size: 0.8rem; margin-top: 4px; color: var(--text-muted);">
                            <i class="fas fa-clock"></i> {{ $progressData['total_watch_time_formatted'] }} watched
                        </div>
                    @endif
                </div>
            </div>
            <div class="progress-bar-container">
                <div class="progress-bar" style="width: {{ $progressData['progress_percentage'] }}%;"></div>
            </div>

            @if($progressData['is_course_completed'])
                <div style="margin-top: 16px; text-align: center;">
                    <span class="completion-badge">
                        <i class="fas fa-trophy"></i> Course Completed!
                    </span>
                    @if($progressData['certificate_eligible'])
                        <a href="#" class="certificate-link">
                            <i class="fas fa-certificate"></i> Get Certificate
                        </a>
                    @endif
                </div>
            @endif
        </div>

        <!-- Main Content -->
        <div class="main-content">
            <!-- Video Section -->
            <div class="video-section">
                @if($currentLesson)
                <div class="video-container">
                    <iframe 
                        id="lessonVideo" 
                        src="{{ $currentLesson->video }}" 
                        allowfullscreen>
                    </iframe>
                </div>
                <div class="video-controls">
                    <h2 class="lesson-title">
                        @php
                            $currentModule = $course->modules->where('module_number', $currentLesson->module_number)->first();
                        @endphp
                        @if($currentModule)
                            {{ $currentModule->full_title }} - {{ $currentLesson->topics->first()->topic_name ?? 'Lesson' }}
                        @else
                            Module {{ $currentLesson->module_number }} - {{ $currentLesson->topics->first()->topic_name ?? 'Lesson' }}
                        @endif
                    </h2>
                    <div class="lesson-description">
                        {!! $currentLesson->short_description !!}
                    </div>
                    <div class="control-buttons">
                        <button
                            class="btn-complete {{ in_array($currentLesson->id, $completedLessons) ? 'completed' : '' }}"
                            data-lesson-id="{{ $currentLesson->id }}"
                            {{ in_array($currentLesson->id, $completedLessons) ? 'disabled' : '' }}>
                            <i class="fas fa-check"></i>
                            {{ in_array($currentLesson->id, $completedLessons) ? 'Completed' : 'Mark as Complete' }}
                        </button>
                        @if($currentLesson->duration_minutes)
                        <span class="lesson-duration">
                            <i class="fas fa-clock"></i> {{ $currentLesson->duration_minutes }} minutes
                        </span>
                        @endif
                    </div>

                    {{-- Quiz prompt for current lesson --}}
                    @php
                        $currentLessonQuiz = collect($quizProgressData)->firstWhere('lesson_id', $currentLesson->id);
                    @endphp
                    @if($currentLessonQuiz && in_array($currentLesson->id, $completedLessons))
                        <div class="lesson-quiz-prompt">
                            <div class="quiz-prompt-header">
                                <div class="quiz-prompt-icon">
                                    @if($currentLessonQuiz['is_passed'])
                                        <i class="fas fa-trophy"></i>
                                    @elseif($currentLessonQuiz['is_completed'])
                                        <i class="fas fa-redo"></i>
                                    @else
                                        <i class="fas fa-question-circle"></i>
                                    @endif
                                </div>
                                <div class="quiz-prompt-content">
                                    <h4>{{ $currentLessonQuiz['quiz_title'] }}</h4>
                                    @if($currentLessonQuiz['is_passed'])
                                        <p class="quiz-status passed">✓ Quiz completed with {{ $currentLessonQuiz['best_score'] }}%</p>
                                    @elseif($currentLessonQuiz['is_completed'])
                                        <p class="quiz-status failed">Score: {{ $currentLessonQuiz['best_score'] }}% ({{ $currentLessonQuiz['attempts_count'] }}/{{ $currentLessonQuiz['max_attempts'] }} attempts)</p>
                                    @else
                                        <p class="quiz-status pending">Test your knowledge with {{ $currentLessonQuiz['questions_count'] }} questions</p>
                                    @endif
                                </div>
                            </div>
                            @if($currentLessonQuiz['can_take_quiz'])
                                <div class="quiz-prompt-actions">
                                    <button class="btn-quiz-start" onclick="openQuiz({{ $currentLessonQuiz['quiz_id'] }})">
                                        @if($currentLessonQuiz['is_passed'])
                                            <i class="fas fa-eye"></i> Review Quiz
                                        @elseif($currentLessonQuiz['is_completed'])
                                            <i class="fas fa-redo"></i> Retake Quiz
                                        @else
                                            <i class="fas fa-play"></i> Start Quiz
                                        @endif
                                    </button>
                                </div>
                            @endif
                        </div>
                    @endif
                </div>
                @else
                <div class="no-lesson-content">
                    <i class="fas fa-lock"></i>
                    <h3>No accessible lessons found</h3>
                    <p>Please purchase the course to access the lessons.</p>
                </div>
                @endif
            </div>

            <!-- Lesson Sidebar -->
            <div class="sidebar">
                <h3 class="sidebar-title">
                    <i class="fas fa-list"></i>
                    Course Content
                </h3>
                <ul class="lesson-list">
                    @foreach($progressData['lesson_progress'] as $lessonProgress)
                        @php
                            $lesson = $course->lessons->where('id', $lessonProgress['lesson_id'])->first();
                        @endphp
                        @if($lesson)
                        <li class="lesson-item
                            {{ $currentLesson && $currentLesson->id === $lesson->id ? 'active' : '' }}
                            {{ $lessonProgress['is_completed'] ? 'completed' : '' }}
                            {{ !$lessonProgress['is_accessible'] ? 'locked' : '' }}"
                            data-lesson-id="{{ $lesson->id }}"
                            data-accessible="{{ $lessonProgress['is_accessible'] ? 'true' : 'false' }}">

                            <div class="lesson-header">
                                <span class="lesson-number">{{ $lessonProgress['module_number'] }}.{{ $lessonProgress['day_number'] }}</span>
                                <div class="lesson-status">
                                    @if($lessonProgress['is_completed'])
                                        <i class="fas fa-check-circle" style="color: var(--success-color);"></i>
                                    @elseif(!$lessonProgress['is_accessible'])
                                        <i class="fas fa-lock" style="color: var(--danger-color);"></i>
                                    @else
                                        <i class="fas fa-play-circle" style="color: var(--primary-color);"></i>
                                    @endif
                                </div>
                            </div>

                            <div class="lesson-name">{{ $lessonProgress['lesson_title'] }}</div>

                            @if($lessonProgress['duration_minutes'])
                            <div class="lesson-duration">
                                <i class="fas fa-clock"></i> {{ $lessonProgress['duration_minutes'] }} min
                                @if($lessonProgress['watch_time_seconds'] > 0)
                                    <span style="margin-left: 8px;">
                                        ({{ floor($lessonProgress['watch_time_seconds'] / 60) }}m watched)
                                    </span>
                                @endif
                            </div>
                            @endif

                            @if($lessonProgress['progress_percentage'] > 0 && $lessonProgress['progress_percentage'] < 100)
                            <div class="lesson-progress-bar">
                                <div class="lesson-progress-fill" style="width: {{ $lessonProgress['progress_percentage'] }}%;"></div>
                            </div>
                            @endif
                        </li>

                        {{-- Check if this lesson has a quiz --}}
                        @php
                            $lessonQuiz = collect($quizProgressData)->firstWhere('lesson_id', $lessonProgress['lesson_id']);
                        @endphp
                        @if($lessonQuiz)
                            <li class="quiz-item {{ $lessonQuiz['is_passed'] ? 'quiz-passed' : ($lessonQuiz['is_completed'] ? 'quiz-failed' : 'quiz-pending') }}"
                                data-quiz-id="{{ $lessonQuiz['quiz_id'] }}">
                                <div class="quiz-header">
                                    <div class="quiz-icon">
                                        @if($lessonQuiz['is_passed'])
                                            <i class="fas fa-trophy"></i>
                                        @elseif($lessonQuiz['is_completed'])
                                            <i class="fas fa-redo"></i>
                                        @else
                                            <i class="fas fa-question-circle"></i>
                                        @endif
                                    </div>
                                    <div class="quiz-status-indicator">
                                        @if($lessonQuiz['is_passed'])
                                            <i class="fas fa-check-circle" style="color: var(--success-color);"></i>
                                        @elseif($lessonQuiz['is_completed'])
                                            <i class="fas fa-times-circle" style="color: var(--danger-color);"></i>
                                        @else
                                            <i class="fas fa-clock" style="color: var(--warning-color);"></i>
                                        @endif
                                    </div>
                                </div>

                                <div class="quiz-name">{{ $lessonQuiz['quiz_title'] }}</div>

                                <div class="quiz-meta">
                                    @if($lessonQuiz['is_passed'])
                                        <span class="quiz-score passed">✓ {{ $lessonQuiz['best_score'] }}%</span>
                                    @elseif($lessonQuiz['is_completed'])
                                        <span class="quiz-score failed">{{ $lessonQuiz['best_score'] }}% ({{ $lessonQuiz['attempts_count'] }}/{{ $lessonQuiz['max_attempts'] }})</span>
                                    @else
                                        <span class="quiz-info">{{ $lessonQuiz['questions_count'] }} questions • {{ $lessonQuiz['passing_score'] }}% to pass</span>
                                    @endif
                                </div>

                                @if($lessonQuiz['can_take_quiz'])
                                    <div class="quiz-action">
                                        <button class="quiz-btn" onclick="openQuiz({{ $lessonQuiz['quiz_id'] }})">
                                            @if($lessonQuiz['is_passed'])
                                                <i class="fas fa-eye"></i>
                                            @elseif($lessonQuiz['is_completed'])
                                                <i class="fas fa-redo"></i>
                                            @else
                                                <i class="fas fa-play"></i>
                                            @endif
                                        </button>
                                    </div>
                                @endif
                            </li>
                        @endif
                        @endif
                    @endforeach
                </ul>
            </div>
        </div>
    </div>
</div>

<!-- Access Required Modal -->
<div class="modal fade access-modal" id="accessRequiredModal" tabindex="-1" aria-labelledby="accessRequiredModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="accessRequiredModalLabel">
                    <i class="fas fa-lock"></i>
                    Premium Content
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close">
                    <i class="fas fa-times"></i>
                </button>
            </div>
            <div class="modal-body">
                <div class="lesson-info">
                    <div class="lesson-title" id="modalLessonTitle">Lesson Title</div>
                    <div class="lesson-course" id="modalCourseTitle">{{ $course->title }}</div>
                </div>

                <div class="access-message">
                    <p>This lesson is part of our premium content. To access this lesson and unlock your full learning potential, you'll need to:</p>
                </div>

                <div class="access-actions">
                    <a href="{{ route('subscriptions.plans') }}" class="btn-subscribe">
                        <i class="fas fa-crown"></i>
                        Get Subscription
                    </a>
                    <a href="{{ route('course.details', ['course' => $course->id, 'slug' => $course->slug]) }}" class="btn-upgrade">
                        <i class="fas fa-shopping-cart"></i>
                        Purchase Course
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('script')
<script>
// Function to show access required modal
function showAccessRequiredModal(lessonTitle = 'This Lesson') {
    // Update modal content
    document.getElementById('modalLessonTitle').textContent = lessonTitle;

    // Show the modal
    const modal = new bootstrap.Modal(document.getElementById('accessRequiredModal'));
    modal.show();
}

document.addEventListener('DOMContentLoaded', function() {
    // Lesson navigation
    const lessonItems = document.querySelectorAll('.lesson-item');
    const videoFrame = document.getElementById('lessonVideo');
    const completeButton = document.querySelector('.btn-complete');
    
    lessonItems.forEach(item => {
        item.addEventListener('click', function() {
            const lessonId = this.dataset.lessonId;
            const isAccessible = this.dataset.accessible === 'true';

            if (!isAccessible) {
                // Get lesson title from the clicked item
                const lessonTitle = this.querySelector('.lesson-title')?.textContent ||
                                  this.querySelector('h5')?.textContent ||
                                  'This Lesson';

                // Show the styled modal instead of alert
                showAccessRequiredModal(lessonTitle);
                return;
            }

            // Navigate to lesson
            window.location.href = `{{ route('student.course.view', $course->id) }}/${lessonId}`;
        });
    });
    
    // Mark as complete functionality
    if (completeButton && !completeButton.disabled) {
        completeButton.addEventListener('click', function() {
            const lessonId = this.dataset.lessonId;

            // Show loading state
            const originalText = this.innerHTML;
            this.classList.add('loading');
            this.disabled = true;

            fetch(`/mark/complete/${lessonId}`, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                },
                body: JSON.stringify({ lesson_id: lessonId })
            })
            .then(response => response.json())
            .then(data => {
                if (data.status === 'completed') {
                    this.classList.remove('loading');
                    this.innerHTML = '<i class="fas fa-check"></i> Completed';
                    this.classList.add('completed');

                    // Update lesson item in sidebar
                    const lessonItem = document.querySelector(`[data-lesson-id="${lessonId}"]`);
                    if (lessonItem) {
                        lessonItem.classList.add('completed');
                        const statusIcon = lessonItem.querySelector('.lesson-status i');
                        if (statusIcon) {
                            statusIcon.className = 'fas fa-check-circle';
                            statusIcon.style.color = 'var(--success-color)';
                        }

                        // Remove any progress bar for completed lesson
                        const progressBar = lessonItem.querySelector('[style*="background: var(--primary-color)"]');
                        if (progressBar && progressBar.parentElement) {
                            progressBar.parentElement.style.display = 'none';
                        }
                    }

                    // Show success message
                    showNotification('Lesson marked as complete!', 'success');

                    // Refresh page to update progress after a short delay
                    setTimeout(() => {
                        window.location.reload();
                    }, 1500);
                } else {
                    throw new Error('Failed to mark lesson as complete');
                }
            })
            .catch(error => {
                console.error('Error marking lesson as complete:', error);
                this.classList.remove('loading');
                this.innerHTML = originalText;
                this.disabled = false;
                showNotification('Failed to mark lesson as complete. Please try again.', 'error');
            });
        });
    }

    // Notification function
    function showNotification(message, type = 'info') {
        const notification = document.createElement('div');
        notification.className = `notification ${type}`;

        const icon = type === 'success' ? 'fas fa-check-circle' :
                    type === 'error' ? 'fas fa-exclamation-circle' :
                    'fas fa-info-circle';

        notification.innerHTML = `
            <div style="display: flex; align-items: center; gap: 12px;">
                <i class="${icon}" style="color: var(--${type === 'success' ? 'success' : type === 'error' ? 'danger' : 'primary'}-color); font-size: 1.25rem;"></i>
                <div>
                    <div style="font-weight: 600; color: var(--text-primary); margin-bottom: 2px;">
                        ${type === 'success' ? 'Success' : type === 'error' ? 'Error' : 'Info'}
                    </div>
                    <div style="color: var(--text-secondary); font-size: 0.875rem;">
                        ${message}
                    </div>
                </div>
            </div>
        `;

        document.body.appendChild(notification);

        // Animate in
        setTimeout(() => {
            notification.classList.add('show');
        }, 100);

        // Remove after 4 seconds
        setTimeout(() => {
            notification.classList.remove('show');
            setTimeout(() => {
                if (notification.parentElement) {
                    document.body.removeChild(notification);
                }
            }, 300);
        }, 4000);
    }

    // Quiz functionality
    window.openQuiz = function(quizId) {
        // Show loading state
        const quizItem = document.querySelector(`[data-quiz-id="${quizId}"]`);
        if (quizItem) {
            const btn = quizItem.querySelector('.quiz-btn');
            if (btn) {
                btn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Loading...';
                btn.disabled = true;
            }
        }

        // Navigate to quiz
        window.location.href = `{{ route('quiz.show', ':quizId') }}`.replace(':quizId', quizId);
    };
});
</script>
@endpush
