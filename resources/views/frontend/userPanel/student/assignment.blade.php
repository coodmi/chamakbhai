@extends('frontend.master')

@section('title')
Assignments & Quizzes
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



    .assignments-page {
        padding: 0;
        max-width: 80%;
        margin: 0 auto;
    }

    @media (max-width: 1200px) {
        .assignments-page {
            max-width: 85%;
        }
    }

    @media (max-width: 992px) {
        .assignments-page {
            max-width: 90%;
        }
    }

    @media (max-width: 768px) {
        .assignments-page {
            max-width: 100%;
        }
    }

    .page-header {
        background: rgba(255, 255, 255, 0.95);
        backdrop-filter: blur(15px);
        border: 1px solid rgba(145, 68, 255, 0.1);
        border-radius: 16px;
        padding: 24px 28px;
        margin-bottom: 24px;
        box-shadow: 0 4px 16px rgba(145, 68, 255, 0.08);
        position: relative;
        overflow: hidden;
        transition: all 0.3s ease;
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

    .page-header:hover {
        transform: translateY(-1px);
        box-shadow: 0 6px 24px rgba(145, 68, 255, 0.12);
    }

    .page-title {
        font-size: 1.75rem;
        font-weight: 700;
        color: var(--text-primary);
        margin: 0 0 8px 0;
        display: flex;
        align-items: center;
        gap: 12px;
        line-height: 1.2;
        letter-spacing: -0.01em;
    }

    .page-title i {
        color: var(--primary-color);
        font-size: 1.5rem;
        background: rgba(145, 68, 255, 0.1);
        padding: 8px;
        border-radius: 12px;
        transition: all 0.3s ease;
    }

    .page-header:hover .page-title i {
        background: rgba(145, 68, 255, 0.15);
        transform: scale(1.03);
    }

    .page-subtitle {
        color: var(--text-secondary);
        font-size: 0.95rem;
        margin: 0;
        font-weight: 400;
        line-height: 1.4;
    }

    .stats-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(180px, 1fr));
        gap: 16px;
        margin-bottom: 24px;
    }

    @media (min-width: 1400px) {
        .stats-grid {
            grid-template-columns: repeat(6, 1fr);
            gap: 18px;
        }
    }

    @media (min-width: 1200px) and (max-width: 1399px) {
        .stats-grid {
            grid-template-columns: repeat(3, 1fr);
            gap: 16px;
        }
    }

    @media (min-width: 768px) and (max-width: 1199px) {
        .stats-grid {
            grid-template-columns: repeat(2, 1fr);
            gap: 16px;
        }
    }

    .stat-card {
        background: rgba(255, 255, 255, 0.95);
        backdrop-filter: blur(15px);
        border: 1px solid rgba(145, 68, 255, 0.1);
        border-radius: 14px;
        padding: 16px 12px;
        text-align: center;
        transition: all 0.3s ease;
        box-shadow: 0 4px 16px rgba(145, 68, 255, 0.06);
        position: relative;
        overflow: hidden;
        cursor: pointer;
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
        border-radius: 14px 14px 0 0;
    }

    .stat-card:hover {
        transform: translateY(-4px);
        box-shadow: 0 8px 24px rgba(145, 68, 255, 0.12);
        border-color: rgba(145, 68, 255, 0.2);
    }

    .stat-card:hover::before {
        transform: scaleX(1);
    }

    .stat-icon {
        width: 40px;
        height: 40px;
        border-radius: 12px;
        display: flex;
        align-items: center;
        justify-content: center;
        margin: 0 auto 12px;
        font-size: 1.25rem;
        transition: all 0.3s ease;
        position: relative;
        overflow: hidden;
    }

    .stat-icon i {
        position: relative;
        z-index: 2;
        transition: all 0.3s ease;
    }

    .stat-card:hover .stat-icon {
        transform: scale(1.1);
    }

    .stat-card:hover .stat-icon i {
        transform: scale(1.05);
    }

    .stat-number {
        font-size: 1.75rem;
        font-weight: 700;
        color: var(--text-primary);
        margin-bottom: 6px;
        line-height: 1;
        letter-spacing: -0.01em;
        transition: all 0.3s ease;
    }

    .stat-card:hover .stat-number {
        color: var(--primary-color);
    }

    .stat-label {
        font-size: 0.8rem;
        color: var(--text-secondary);
        font-weight: 600;
        line-height: 1.2;
        margin-bottom: 4px;
        transition: all 0.3s ease;
    }

    .stat-card:hover .stat-label {
        color: var(--text-primary);
    }

    .stat-detail {
        color: var(--text-muted);
        font-size: 0.7rem;
        margin-top: 2px;
        line-height: 1.2;
        font-weight: 500;
        transition: all 0.3s ease;
    }

    .stat-card:hover .stat-detail {
        color: var(--text-secondary);
    }

    .assignments-section {
        background: rgba(255, 255, 255, 0.95);
        backdrop-filter: blur(15px);
        border: 1px solid rgba(145, 68, 255, 0.1);
        border-radius: 16px;
        padding: 24px;
        margin-bottom: 24px;
        position: relative;
        overflow: hidden;
        box-shadow: 0 4px 16px rgba(145, 68, 255, 0.08);
        transition: all 0.3s ease;
    }

    .assignments-section::before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        bottom: 0;
        background: linear-gradient(135deg, rgba(145, 68, 255, 0.01) 0%, rgba(145, 68, 255, 0.02) 100%);
        border-radius: 16px;
        z-index: 1;
        pointer-events: none;
    }

    .assignments-section > * {
        position: relative;
        z-index: 2;
    }

    .assignments-section:hover {
        transform: translateY(-1px);
        box-shadow: 0 6px 24px rgba(145, 68, 255, 0.12);
    }

    .section-title {
        font-size: 1.4rem;
        font-weight: 700;
        color: var(--text-primary);
        margin: 0 0 20px 0;
        display: flex;
        align-items: center;
        gap: 12px;
        line-height: 1.2;
        letter-spacing: -0.01em;
    }

    .section-title i {
        color: var(--primary-color);
        font-size: 1.2rem;
        background: rgba(145, 68, 255, 0.1);
        padding: 6px;
        border-radius: 10px;
        transition: all 0.3s ease;
    }

    .assignments-section:hover .section-title i {
        background: rgba(145, 68, 255, 0.15);
        transform: scale(1.03);
    }

    .assignments-grid {
        display: grid;
        grid-template-columns: repeat(3, 1fr);
        gap: 20px;
        align-items: stretch;
    }

    @media (max-width: 1200px) {
        .assignments-grid {
            grid-template-columns: repeat(2, 1fr);
            gap: 18px;
        }
    }

    @media (max-width: 768px) {
        .assignments-grid {
            grid-template-columns: 1fr;
            gap: 16px;
        }

        .assignment-card {
            min-height: 280px;
        }

        .assignment-header-top {
            flex-direction: column;
            align-items: flex-start;
            gap: 8px;
        }

        .assignment-stats {
            grid-template-columns: 1fr;
            gap: 8px;
        }

        .btn-action {
            padding: 8px 12px;
            font-size: 0.8rem;
        }
    }

    .assignment-card {
        background: #ffffff;
        border: 1px solid #e5e7eb;
        border-radius: 12px;
        overflow: hidden;
        transition: all 0.3s ease;
        box-shadow: 0 1px 3px rgba(0, 0, 0, 0.1);
        position: relative;
        display: flex;
        flex-direction: column;
        height: 100%;
        min-height: 320px;
    }

    .assignment-card:hover {
        transform: translateY(-2px);
        box-shadow: 0 8px 25px rgba(145, 68, 255, 0.15);
        border-color: rgba(145, 68, 255, 0.3);
    }

    .assignment-card-header {
        padding: 20px 20px 16px 20px;
        border-bottom: 1px solid #f3f4f6;
        position: relative;
        flex-shrink: 0;
    }

    .assignment-header-top {
        display: flex;
        justify-content: space-between;
        align-items: flex-start;
        margin-bottom: 16px;
        gap: 12px;
    }

    .assignment-type-badge {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        padding: 4px 12px;
        border-radius: 20px;
        font-size: 0.75rem;
        font-weight: 600;
        text-transform: uppercase;
        letter-spacing: 0.5px;
    }

    .assignment-type-badge.quiz {
        background: #dbeafe;
        color: #1d4ed8;
    }

    .assignment-type-badge.assignment {
        background: #dcfce7;
        color: #166534;
    }

    .assignment-status-badge {
        display: inline-flex;
        align-items: center;
        gap: 4px;
        padding: 6px 10px;
        border-radius: 20px;
        font-size: 0.75rem;
        font-weight: 600;
        text-transform: uppercase;
        letter-spacing: 0.5px;
        flex-shrink: 0;
        white-space: nowrap;
    }

    .assignment-status-badge.passed {
        background: #dcfce7;
        color: #166534;
        border: 1px solid #bbf7d0;
    }

    .assignment-status-badge.pending {
        background: #fef3c7;
        color: #92400e;
        border: 1px solid #fde68a;
    }

    .assignment-status-badge.overdue {
        background: #fee2e2;
        color: #991b1b;
        border: 1px solid #fecaca;
    }

    .assignment-title {
        font-size: 1.125rem;
        font-weight: 600;
        color: #111827;
        margin: 0 0 8px 0;
        line-height: 1.4;
        display: -webkit-box;
        -webkit-line-clamp: 2;
        -webkit-box-orient: vertical;
        overflow: hidden;
        text-overflow: ellipsis;
    }

    .assignment-course {
        font-size: 0.75rem;
        color: #9ca3af;
        margin: 0 0 8px 0;
        line-height: 1.4;
        text-transform: uppercase;
        letter-spacing: 0.5px;
        font-weight: 500;
        display: -webkit-box;
        -webkit-line-clamp: 1;
        -webkit-box-orient: vertical;
        overflow: hidden;
        text-overflow: ellipsis;
    }

    .assignment-description {
        font-size: 0.875rem;
        color: #6b7280;
        margin: 0;
        line-height: 1.5;
        display: -webkit-box;
        -webkit-line-clamp: 2;
        -webkit-box-orient: vertical;
        overflow: hidden;
        text-overflow: ellipsis;
    }

    .assignment-stat-label {
        font-size: 0.75rem;
        color: #9ca3af;
        text-transform: uppercase;
        letter-spacing: 0.5px;
        font-weight: 500;
        margin-bottom: 2px;
        line-height: 1.2;
    }

    .assignment-stat-value {
        font-size: 1rem;
        font-weight: 600;
        color: #111827;
        line-height: 1.2;
    }

    .assignment-card-body {
        padding: 16px 20px 20px 20px;
        flex: 1;
        display: flex;
        flex-direction: column;
        justify-content: space-between;
    }

    .assignment-stats {
        display: grid;
        grid-template-columns: repeat(2, 1fr);
        gap: 12px;
        margin-bottom: 20px;
    }

    .assignment-stat {
        text-align: left;
        padding: 8px 0;
    }

    .assignment-actions {
        display: flex;
        gap: 8px;
        flex-wrap: wrap;
        margin-top: auto;
    }

    .btn-action {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 6px;
        padding: 10px 16px;
        border-radius: 8px;
        font-size: 0.875rem;
        font-weight: 500;
        text-decoration: none;
        transition: all 0.2s ease;
        border: none;
        cursor: pointer;
        flex: 1;
        min-height: 40px;
        text-align: center;
    }

    .btn-action.btn-primary {
        background: var(--primary-color);
        color: white;
        border: 1px solid var(--primary-color);
    }

    .btn-action.btn-primary:hover {
        background: var(--primary-dark);
        border-color: var(--primary-dark);
        transform: translateY(-1px);
        color: white;
        text-decoration: none;
    }

    .btn-action.btn-secondary {
        background: #f8f9fa;
        color: #6b7280;
        border: 1px solid #e5e7eb;
    }

    .btn-action.btn-secondary:hover {
        background: #e5e7eb;
        color: #374151;
        transform: translateY(-1px);
        text-decoration: none;
    }

    /* Simplified title styles - already defined above */

    /* Card body styles already defined above */

    /* Old complex styles removed - using simplified styles defined above */

    /* Old status styles removed - using simplified styles defined above */

    /* Old complex status styles removed */

    /* Old detail styles removed - using assignment-stats instead */

    .detail-label {
        font-size: 0.75rem;
        color: var(--text-muted);
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 0.8px;
        margin-bottom: 8px;
        transition: all 0.4s ease;
        opacity: 0.8;
    }

    .detail-item:hover .detail-label {
        color: var(--text-secondary);
        opacity: 1;
    }

    .detail-value {
        font-size: 1rem;
        font-weight: 800;
        color: var(--text-primary);
        line-height: 1.2;
        transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
        letter-spacing: -0.01em;
    }

    .detail-item:hover .detail-value {
        color: var(--primary-color);
        transform: scale(1.05);
        text-shadow: 0 1px 2px rgba(145, 68, 255, 0.1);
    }

    .assignment-actions {
        display: flex;
        gap: 12px;
        flex-wrap: wrap;
        align-items: center;
        margin-top: auto;
        padding-top: 16px;
        border-top: 1px solid rgba(145, 68, 255, 0.08);
    }

    .btn-action {
        background: linear-gradient(135deg, var(--primary-color), var(--primary-dark));
        color: white;
        border: 1px solid var(--primary-color);
        padding: 12px 24px;
        border-radius: 14px;
        font-weight: 700;
        font-size: 0.85rem;
        text-decoration: none;
        display: inline-flex;
        align-items: center;
        gap: 8px;
        transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
        cursor: pointer;
        flex: 1;
        justify-content: center;
        min-width: 140px;
        position: relative;
        overflow: hidden;
        backdrop-filter: blur(15px);
        letter-spacing: 0.02em;
        box-shadow: 0 4px 16px rgba(145, 68, 255, 0.2);
    }

    .btn-action::before {
        content: '';
        position: absolute;
        top: 0;
        left: -100%;
        width: 100%;
        height: 100%;
        background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.2), transparent);
        transition: left 0.6s ease;
    }

    .btn-action::after {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        bottom: 0;
        background: linear-gradient(135deg, rgba(255, 255, 255, 0.1), transparent);
        opacity: 0;
        transition: opacity 0.4s ease;
    }

    .btn-action:hover::before {
        left: 100%;
    }

    .btn-action:hover::after {
        opacity: 1;
    }

    .btn-action:hover {
        background: linear-gradient(135deg, var(--primary-dark), #6d28d9);
        border-color: var(--primary-dark);
        color: white;
        text-decoration: none;
        transform: translateY(-3px) scale(1.02);
        box-shadow: 0 8px 32px rgba(145, 68, 255, 0.4);
    }

    .btn-action i {
        font-size: 1rem;
        transition: all 0.4s ease;
        filter: drop-shadow(0 1px 2px rgba(0, 0, 0, 0.1));
    }

    .btn-action:hover i {
        transform: scale(1.1) rotate(5deg);
    }

    .btn-action.btn-sm {
        padding: 10px 16px;
        font-size: 0.75rem;
        margin: 2px;
        min-width: auto;
        border-radius: 12px;
        box-shadow: 0 2px 8px rgba(145, 68, 255, 0.15);
    }

    .file-download-group {
        display: flex;
        flex-wrap: wrap;
        gap: 10px;
        align-items: center;
    }

    .btn-secondary {
        background: linear-gradient(135deg, rgba(107, 114, 128, 0.12), rgba(107, 114, 128, 0.06));
        color: #6b7280;
        border: 1px solid rgba(107, 114, 128, 0.15);
        backdrop-filter: blur(15px);
        box-shadow: 0 4px 16px rgba(107, 114, 128, 0.1);
    }

    .btn-secondary::before {
        background: linear-gradient(90deg, transparent, rgba(107, 114, 128, 0.1), transparent);
    }

    .btn-secondary::after {
        background: linear-gradient(135deg, rgba(255, 255, 255, 0.05), transparent);
    }

    .btn-secondary:hover {
        background: linear-gradient(135deg, rgba(107, 114, 128, 0.18), rgba(107, 114, 128, 0.1));
        border-color: rgba(107, 114, 128, 0.25);
        color: #4b5563;
        transform: translateY(-3px) scale(1.02);
        box-shadow: 0 8px 24px rgba(107, 114, 128, 0.2);
    }

    .empty-state {
        text-align: center;
        padding: 80px 40px;
        background: rgba(255, 255, 255, 0.98);
        backdrop-filter: blur(20px);
        border: 1px solid rgba(145, 68, 255, 0.12);
        border-radius: 24px;
        box-shadow: 0 8px 32px rgba(145, 68, 255, 0.1);
        position: relative;
        overflow: hidden;
        transition: all 0.3s ease;
    }

    .empty-state::before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        bottom: 0;
        background: linear-gradient(135deg, rgba(145, 68, 255, 0.015) 0%, rgba(145, 68, 255, 0.025) 100%);
        pointer-events: none;
        z-index: 1;
    }

    .empty-state > * {
        position: relative;
        z-index: 2;
    }

    .empty-state:hover {
        transform: translateY(-4px);
        box-shadow: 0 12px 40px rgba(145, 68, 255, 0.15);
    }

    .empty-icon {
        width: 100px;
        height: 100px;
        background: rgba(145, 68, 255, 0.12);
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        margin: 0 auto 32px;
        color: var(--primary-color);
        font-size: 2.5rem;
        transition: all 0.4s ease;
        position: relative;
        overflow: hidden;
    }

    .empty-icon::before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        bottom: 0;
        background: linear-gradient(135deg, var(--primary-color), var(--primary-dark));
        opacity: 0.1;
        transition: all 0.4s ease;
    }

    .empty-state:hover .empty-icon {
        transform: scale(1.1) rotate(5deg);
        background: rgba(145, 68, 255, 0.15);
    }

    .empty-state:hover .empty-icon::before {
        opacity: 0.15;
    }

    .empty-state h3 {
        font-size: 1.5rem;
        font-weight: 800;
        color: var(--text-primary);
        margin-bottom: 16px;
        letter-spacing: -0.01em;
    }

    .empty-state p {
        color: var(--text-secondary);
        margin-bottom: 32px;
        font-size: 1rem;
        line-height: 1.6;
        max-width: 400px;
        margin-left: auto;
        margin-right: auto;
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
        gap: 8px;
        transition: all 0.3s ease;
        backdrop-filter: blur(10px);
        cursor: pointer;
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

    /* Sidebar styling */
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

    .empty-state {
        text-align: center;
        padding: 60px 20px;
        background: rgba(255, 255, 255, 0.95);
        border-radius: 16px;
        border: 1px solid rgba(145, 68, 255, 0.1);
    }

    .empty-state-icon {
        width: 80px;
        height: 80px;
        background: rgba(145, 68, 255, 0.1);
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        margin: 0 auto 20px;
    }

    .empty-state-icon i {
        font-size: 32px;
        color: var(--primary-color);
    }

    .empty-state-title {
        color: #1f2937;
        font-size: 24px;
        font-weight: 600;
        margin-bottom: 12px;
    }

    .empty-state-description {
        color: #6b7280;
        font-size: 16px;
        line-height: 1.6;
        max-width: 500px;
        margin: 0 auto;
    }

    .dropdown-menu {
        border: 1px solid rgba(145, 68, 255, 0.1);
        border-radius: 8px;
        box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1);
    }

    .dropdown-item {
        padding: 8px 16px;
        color: #374151;
        transition: all 0.2s ease;
    }

    .dropdown-item:hover {
        background: rgba(145, 68, 255, 0.1);
        color: var(--primary-color);
    }

    .alert {
        border-radius: 12px;
        border: none;
        padding: 16px 20px;
        margin-bottom: 20px;
        font-weight: 500;
    }

    .alert-success {
        background: rgba(16, 185, 129, 0.1);
        color: #065f46;
        border-left: 4px solid #10b981;
    }

    .alert-danger {
        background: rgba(239, 68, 68, 0.1);
        color: #991b1b;
        border-left: 4px solid #ef4444;
    }

    .alert-info {
        background: rgba(59, 130, 246, 0.1);
        color: #1e40af;
        border-left: 4px solid #3b82f6;
    }

    .btn-close {
        background: none;
        border: none;
        font-size: 18px;
        opacity: 0.6;
    }

    .btn-close:hover {
        opacity: 1;
    }

    /* Responsive Design */
    @media (max-width: 1024px) {
        .assignments-page {
            max-width: 95%;
        }

        .page-header {
            padding: 20px 24px;
        }

        .page-title {
            font-size: 1.6rem;
        }

        .assignments-section {
            padding: 20px;
        }
    }

    @media (max-width: 768px) {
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
            padding: 20px;
            margin-bottom: 20px;
        }

        .page-title {
            font-size: 1.5rem;
            gap: 12px;
        }

        .page-title i {
            font-size: 1.25rem;
            padding: 6px;
        }

        .stats-grid {
            grid-template-columns: repeat(2, 1fr);
            gap: 14px;
            margin-bottom: 20px;
        }

        .assignments-section {
            padding: 20px;
            margin-bottom: 20px;
        }

        .section-title {
            font-size: 1.25rem;
            margin-bottom: 16px;
        }

        .assignments-grid {
            grid-template-columns: 1fr;
            gap: 16px;
        }

        .assignment-card-header {
            padding: 20px 16px 0 16px;
        }

        .assignment-card-body {
            padding: 0 16px 20px 16px;
        }

        .assignment-header-top {
            flex-direction: column;
            align-items: center;
            gap: 12px;
        }

        .assignment-meta-badges {
            align-items: center;
        }

        .assignment-meta {
            flex-direction: column;
            align-items: flex-start;
            gap: 8px;
        }

        .assignment-details {
            grid-template-columns: repeat(2, 1fr);
            gap: 10px;
        }

        .assignment-actions {
            flex-direction: column;
            gap: 8px;
        }

        .btn-action {
            min-width: auto;
            width: 100%;
        }

        .file-download-group {
            flex-direction: column;
            gap: 6px;
        }

        .empty-state {
            padding: 40px 20px;
        }
    }

    @media (max-width: 576px) {
        .assignments-page {
            max-width: 100%;
        }

        .stats-grid {
            grid-template-columns: 1fr;
            gap: 12px;
        }

        .page-header {
            padding: 16px;
            border-radius: 14px;
        }

        .page-title {
            font-size: 1.3rem;
            gap: 10px;
        }

        .page-title i {
            font-size: 1.1rem;
            padding: 6px;
        }

        .assignments-section {
            padding: 16px;
            border-radius: 14px;
        }

        .section-title {
            font-size: 1.1rem;
            gap: 10px;
        }

        .assignment-card-header {
            padding: 16px 12px 0 12px;
        }

        .assignment-card-body {
            padding: 0 12px 16px 12px;
        }

        .assignment-course-name {
            font-size: 0.7rem;
            padding: 3px 8px;
        }

        .assignment-icon {
            width: 50px;
            height: 50px;
            font-size: 1.4rem;
            margin-bottom: 12px;
        }

        .assignment-title {
            font-size: 1rem;
        }

        .assignment-details {
            grid-template-columns: 1fr;
            gap: 8px;
        }

        .detail-item {
            padding: 10px 8px;
        }

        .empty-state {
            padding: 30px 16px;
        }

        .empty-icon {
            width: 60px;
            height: 60px;
            font-size: 1.5rem;
            margin-bottom: 16px;
        }

        .empty-state h3 {
            font-size: 1.1rem;
        }

        .empty-state p {
            font-size: 0.85rem;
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
            <div class="col-md-9 col-lg-10 assignments-page">
                <!-- Page Header -->
                <div class="page-header">
                    <h1 class="page-title">
                        <i class="fas fa-graduation-cap"></i>
                        Assignments & Quizzes
                    </h1>
                    <p class="page-subtitle">Complete assignments and participate in quizzes to track your progress</p>
                </div>

                <!-- Success/Error Messages -->
                @if(session('success'))
                    <div class="alert alert-success alert-dismissible fade show" role="alert">
                        <i class="fas fa-check-circle"></i> {{ session('success') }}
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                @endif

                @if(session('error'))
                    <div class="alert alert-danger alert-dismissible fade show" role="alert">
                        <i class="fas fa-exclamation-triangle"></i> {{ session('error') }}
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                @endif

                @if(session('submit'))
                    <div class="alert alert-info alert-dismissible fade show" role="alert">
                        <i class="fas fa-info-circle"></i> {{ session('submit') }}
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                @endif

                <!-- Statistics Cards -->
                <div class="stats-grid">
                    <!-- Assignment Stats -->
                    <div class="stat-card">
                        <div class="stat-icon" style="background: var(--primary-light);">
                            <i class="fas fa-file-alt" style="color: var(--primary-color);"></i>
                        </div>
                        <div class="stat-number">{{ $assignmentStats['total_assignments'] }}</div>
                        <div class="stat-label">Total Assignments</div>
                        <div class="stat-detail">{{ $assignmentStats['submitted_assignments'] }} submitted</div>
                    </div>

                    <div class="stat-card">
                        <div class="stat-icon" style="background: rgba(16, 185, 129, 0.1);">
                            <i class="fas fa-check-circle" style="color: #10b981;"></i>
                        </div>
                        <div class="stat-number">{{ $assignmentStats['graded_assignments'] }}</div>
                        <div class="stat-label">Graded Assignments</div>
                        <div class="stat-detail">{{ $assignmentStats['average_score'] }}% avg score</div>
                    </div>

                    <div class="stat-card">
                        <div class="stat-icon" style="background: rgba(245, 158, 11, 0.1);">
                            <i class="fas fa-clock" style="color: #f59e0b;"></i>
                        </div>
                        <div class="stat-number">{{ $assignmentStats['pending_assignments'] }}</div>
                        <div class="stat-label">Pending Assignments</div>
                        <div class="stat-detail">{{ $assignmentStats['overdue_assignments'] }} overdue</div>
                    </div>

                    <!-- Quiz Stats -->
                    <div class="stat-card">
                        <div class="stat-icon" style="background: rgba(139, 69, 19, 0.1);">
                            <i class="fas fa-brain" style="color: #8b4513;"></i>
                        </div>
                        <div class="stat-number">{{ $quizStats['total_quizzes'] }}</div>
                        <div class="stat-label">Total Quizzes</div>
                        <div class="stat-detail">{{ $quizStats['completed_quizzes'] }} completed</div>
                    </div>

                    <div class="stat-card">
                        <div class="stat-icon" style="background: rgba(34, 197, 94, 0.1);">
                            <i class="fas fa-trophy" style="color: #22c55e;"></i>
                        </div>
                        <div class="stat-number">{{ $quizStats['passed_quizzes'] }}</div>
                        <div class="stat-label">Passed Quizzes</div>
                        <div class="stat-detail">{{ $quizStats['average_score'] }}% avg score</div>
                    </div>

                    <div class="stat-card">
                        <div class="stat-icon" style="background: rgba(168, 85, 247, 0.1);">
                            <i class="fas fa-redo" style="color: #a855f7;"></i>
                        </div>
                        <div class="stat-number">{{ $quizStats['pending_quizzes'] }}</div>
                        <div class="stat-label">Available Quizzes</div>
                        <div class="stat-detail">Ready to attempt</div>
                    </div>
                </div>

                <!-- Assignments Section -->
                <div class="assignments-section">
                    <h2 class="section-title">
                        <i class="fas fa-clipboard-list"></i>
                        Available Assignments & Quizzes
                    </h2>

                    @if($allItems->count() > 0)
                    <div class="assignments-grid">
                        @foreach($allItems as $item)
                            @if($item['type'] === 'quiz')
                                <!-- Quiz Card -->
                                <div class="assignment-card">
                                    <div class="assignment-card-header">
                                        <div class="assignment-header-top">
                                            <div class="assignment-type-badge quiz">
                                                <i class="fas fa-brain"></i>
                                                Quiz
                                            </div>
                                            @if($item['is_completed'] && $item['is_passed'])
                                                <div class="assignment-status-badge passed">
                                                    <i class="fas fa-check"></i>
                                                    Passed
                                                </div>
                                            @elseif($item['is_completed'] && !$item['is_passed'])
                                                <div class="assignment-status-badge pending">
                                                    <i class="fas fa-times"></i>
                                                    Failed
                                                </div>
                                            @elseif(!$item['can_attempt'])
                                                <div class="assignment-status-badge overdue">
                                                    <i class="fas fa-lock"></i>
                                                    Locked
                                                </div>
                                            @endif
                                        </div>
                                        <h3 class="assignment-title">{{ $item['title'] }}</h3>
                                        <p class="assignment-course">{{ $item['course_name'] ?? 'Course Name' }}</p>
                                        @if($item['description'])
                                            <p class="assignment-description">{{ $item['description'] }}</p>
                                        @endif
                                    </div>

                                    <div class="assignment-card-body">
                                        <div class="assignment-stats">
                                            <div class="assignment-stat">
                                                <div class="assignment-stat-label">Questions</div>
                                                <div class="assignment-stat-value">{{ $item['questions_count'] }}</div>
                                            </div>
                                            <div class="assignment-stat">
                                                <div class="assignment-stat-label">Duration</div>
                                                <div class="assignment-stat-value">{{ $item['time_limit_minutes'] ? $item['time_limit_minutes'] . ' min' : 'No limit' }}</div>
                                            </div>
                                            <div class="assignment-stat">
                                                <div class="assignment-stat-label">Attempts</div>
                                                <div class="assignment-stat-value">{{ $item['attempts_count'] }}/{{ $item['max_attempts'] }}</div>
                                            </div>
                                            @if($item['is_completed'])
                                            <div class="assignment-stat">
                                                <div class="assignment-stat-label">Best Score</div>
                                                <div class="assignment-stat-value">{{ $item['best_score'] }}%</div>
                                            </div>
                                            @endif
                                        </div>

                                        <div class="assignment-actions">
                                            @if($item['can_attempt'] && !$item['is_passed'])
                                                <a href="{{ route('quiz.show', $item['id']) }}" class="btn-action btn-primary">
                                                    {{ $item['attempts_count'] > 0 ? 'Retake Quiz' : 'Start Quiz' }}
                                                </a>
                                            @endif
                                            @if($item['attempts_count'] > 0)
                                                @php $latestAttempt = $item['attempts']->last(); @endphp
                                                <a href="{{ route('quiz.result', [$item['id'], $latestAttempt->id]) }}" class="btn-action btn-secondary">
                                                    View Results
                                                </a>
                                            @endif
                                        </div>
                                    </div>
                                </div>
                            @endif
                        @endforeach

                        @foreach($allItems as $item)
                            @if($item['type'] === 'assignment')
                                <!-- Assignment Card -->
                                <div class="assignment-card">
                                    <div class="assignment-card-header">
                                        <div class="assignment-header-top">
                                            <div class="assignment-type-badge assignment">
                                                <i class="fas fa-file-alt"></i>
                                                Assignment
                                            </div>
                                            @if($item['is_submitted'])
                                                <div class="assignment-status-badge passed">
                                                    <i class="fas fa-check"></i>
                                                    {{ $item['is_graded'] ? 'Graded' : 'Submitted' }}
                                                </div>
                                            @elseif($item['is_overdue'])
                                                <div class="assignment-status-badge overdue">
                                                    <i class="fas fa-exclamation-triangle"></i>
                                                    Overdue
                                                </div>
                                            @else
                                                <div class="assignment-status-badge pending">
                                                    <i class="fas fa-clock"></i>
                                                    @if($item['days_until_due'] !== null)
                                                        {{ $item['days_until_due'] > 0 ? $item['days_until_due'] . ' days left' : 'Due today' }}
                                                    @else
                                                        No deadline
                                                    @endif
                                                </div>
                                            @endif
                                        </div>
                                        <h3 class="assignment-title">{{ $item['title'] }}</h3>
                                        <p class="assignment-course">{{ $item['course']->title ?? 'Course Name' }}</p>
                                        @if($item['description'])
                                            <p class="assignment-description">{{ $item['description'] }}</p>
                                        @endif
                                    </div>

                                    <div class="assignment-card-body">
                                        <div class="assignment-stats">
                                            @if($item['deadline'])
                                            <div class="assignment-stat">
                                                <div class="assignment-stat-label">Due Date</div>
                                                <div class="assignment-stat-value">{{ \Carbon\Carbon::parse($item['deadline'])->format('M d, Y') }}</div>
                                            </div>
                                            @endif
                                            <div class="assignment-stat">
                                                <div class="assignment-stat-label">Max Marks</div>
                                                <div class="assignment-stat-value">{{ $item['mark'] }}</div>
                                            </div>
                                            <div class="assignment-stat">
                                                <div class="assignment-stat-label">Score</div>
                                                <div class="assignment-stat-value">
                                                    @if($item['is_graded'] && $item['feedback'] && $item['feedback']->mark !== null)
                                                        {{ $item['feedback']->mark }}/{{ $item['mark'] }}
                                                    @elseif($item['is_submitted'])
                                                        Not Graded
                                                    @else
                                                        Not Submitted
                                                    @endif
                                                </div>
                                            </div>
                                        </div>

                                        <div class="assignment-actions">
                                            @if(!$item['is_submitted'] && !$item['is_overdue'])
                                                <a href="{{ route('assignment.show', $item['id']) }}" class="btn-action btn-primary">
                                                    Submit Assignment
                                                </a>
                                            @endif

                                            @if($item['file'] || $item['file_1'] || $item['file_2'])
                                                @if($item['file'])
                                                    <a href="{{ route('assignment.download', [$item['id'], 'file']) }}" class="btn-action btn-secondary">
                                                        Download File
                                                    </a>
                                                @endif
                                                @if($item['file_1'])
                                                    <a href="{{ route('assignment.download', [$item['id'], 'file_1']) }}" class="btn-action btn-secondary">
                                                        Download File 1
                                                    </a>
                                                @endif
                                                @if($item['file_2'])
                                                    <a href="{{ route('assignment.download', [$item['id'], 'file_2']) }}" class="btn-action btn-secondary">
                                                        Download File 2
                                                    </a>
                                                @endif
                                            @endif

                                            @if($item['is_submitted'])
                                                <a href="{{ route('assignment.show', $item['id']) }}" class="btn-action btn-secondary">
                                                    View Submission
                                                </a>
                                            @endif
                                        </div>
                                    </div>
                                </div>
                            @endif
                        @endforeach

                    </div>
                    @else
                        <!-- Empty State -->
                        <div class="empty-state">
                            <div class="empty-state-icon">
                                <i class="fas fa-clipboard-list"></i>
                            </div>
                            <h3 class="empty-state-title">No Assignments or Quizzes Available</h3>
                            <p class="empty-state-description">
                                You don't have any assignments or quizzes available at the moment.
                                Check back later or contact your instructor for more information.
                            </p>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
