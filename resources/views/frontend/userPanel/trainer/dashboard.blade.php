@extends('frontend.master')

@section('title')
Trainer Dashboard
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

    /* Trainer Dashboard Layout - Match student dashboard exactly */
    .trainer-dashboard {
        background: var(--bg-light);
        min-height: 100vh;
        padding: 20px 0;
    }

    .custom-container {
        max-width: 1400px;
        margin: 0 auto;
        padding: 0 20px;
    }

    /* Sidebar styling - Match student dashboard exactly */
    #sidebar {
        background: rgba(255, 255, 255, 0.98);
        backdrop-filter: blur(15px);
        border: 1px solid rgba(145, 68, 255, 0.1);
        border-radius: 16px;
        box-shadow: 0 4px 16px rgba(145, 68, 255, 0.08);
        padding: 20px 0;
        position: sticky;
        top: 20px;
        height: fit-content;
        max-height: calc(100vh - 40px);
        overflow-y: auto;
        border-right: none;
        margin-bottom: 20px;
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
        padding: 0 15px;
        flex-direction: column;
        gap: 5px;
    }

    #sidebar .nav-item {
        margin: 0;
        border-radius: 12px;
        transition: all 0.3s ease;
    }

    #sidebar .nav-link {
        color: var(--text-secondary);
        padding: 12px 16px;
        border-radius: 12px;
        font-weight: 500;
        font-size: 14px;
        display: flex;
        align-items: center;
        gap: 12px;
        transition: all 0.3s ease;
        background: transparent;
        border: 1px solid transparent;
        text-decoration: none;
        position: relative;
        overflow: hidden;
    }

    #sidebar .nav-link:hover {
        color: var(--primary-color);
        background: rgba(145, 68, 255, 0.08);
        border-color: rgba(145, 68, 255, 0.2);
        transform: translateX(2px);
    }

    #sidebar .nav-item.active .nav-link {
        color: var(--primary-color);
        background: rgba(145, 68, 255, 0.1);
        border-color: rgba(145, 68, 255, 0.3);
        font-weight: 600;
        box-shadow: 0 2px 8px rgba(145, 68, 255, 0.2);
    }

    #sidebar .nav-link i {
        font-size: 16px;
        width: 20px;
        text-align: center;
        flex-shrink: 0;
    }

    /* Mobile Navigation */
    .openNav {
        display: none;
        position: fixed;
        top: 20px;
        left: 20px;
        z-index: 1000;
        background: rgba(255, 255, 255, 0.95);
        backdrop-filter: blur(15px);
        border: 1px solid rgba(145, 68, 255, 0.1);
        border-radius: 12px;
        padding: 12px;
        color: var(--primary-color);
        cursor: pointer;
        transition: all 0.3s ease;
        box-shadow: 0 4px 16px rgba(145, 68, 255, 0.08);
    }

    .openNav:hover {
        background: rgba(145, 68, 255, 0.1);
        transform: scale(1.05);
    }

    .closebtn {
        display: none;
        position: absolute;
        top: 15px;
        right: 20px;
        font-size: 24px;
        color: var(--text-secondary);
        cursor: pointer;
        z-index: 3;
        transition: color 0.3s ease;
    }

    .closebtn:hover {
        color: var(--primary-color);
    }

    /* Content Area Styling */
    .content-wrapper {
        padding-left: 0;
        min-height: calc(100vh - 40px);
        margin: 0;
        align-items: flex-start;
    }

    .content-wrapper .col-md-3 {
        padding-right: 15px;
        padding-left: 15px;
    }

    .content-wrapper .col-md-9 {
        padding-left: 20px;
        padding-right: 15px;
        flex: 1;
    }

    /* Main content area */
    .main-content {
        background: transparent;
        padding: 0;
        margin: 0;
    }

    /* Let Bootstrap handle the grid system naturally */

    /* Summary Statistics - Compact design */
    .summary-stats {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
        gap: 20px;
        margin-bottom: 30px;
        max-width: 100%;
    }

    .stat-item {
        background: rgba(255, 255, 255, 0.95);
        backdrop-filter: blur(15px);
        border: 1px solid rgba(145, 68, 255, 0.1);
        border-radius: 16px;
        padding: 20px;
        display: flex;
        align-items: center;
        gap: 15px;
        transition: all 0.3s ease;
        box-shadow: 0 4px 16px rgba(145, 68, 255, 0.08);
        position: relative;
        overflow: hidden;
        min-width: 0;
    }

    .stat-item::before {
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

    .stat-item:hover {
        transform: translateY(-3px);
        box-shadow: 0 8px 25px rgba(145, 68, 255, 0.15);
        border-color: rgba(145, 68, 255, 0.2);
    }

    .stat-item > * {
        position: relative;
        z-index: 2;
    }

    .stat-icon {
        width: 45px;
        height: 45px;
        border-radius: 12px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 20px;
        color: white;
        flex-shrink: 0;
    }

    .stat-icon.courses {
        background: linear-gradient(135deg, #f59e0b 0%, #d97706 100%);
    }

    .stat-icon.students {
        background: linear-gradient(135deg, var(--primary-color) 0%, var(--primary-dark) 100%);
    }

    .stat-icon.lessons {
        background: linear-gradient(135deg, #10b981 0%, #059669 100%);
    }

    .stat-icon.assignments {
        background: linear-gradient(135deg, #3b82f6 0%, #2563eb 100%);
    }

    .stat-icon.earnings {
        background: linear-gradient(135deg, #8b5cf6 0%, #7c3aed 100%);
    }

    .stat-content {
        flex: 1;
    }

    .stat-number {
        font-size: 24px;
        font-weight: 700;
        color: var(--text-primary);
        margin-bottom: 2px;
        line-height: 1;
    }

    .stat-label {
        color: var(--text-secondary);
        font-size: 13px;
        font-weight: 500;
    }

    /* Earnings Section - Separate row styling */
    .earnings-section {
        margin-bottom: 30px;
        display: flex;
        justify-content: flex-start;
    }

    .earnings-card {
        max-width: 300px;
        min-width: 250px;
        background: linear-gradient(135deg, rgba(139, 92, 246, 0.05) 0%, rgba(124, 58, 237, 0.05) 100%);
        border: 1px solid rgba(139, 92, 246, 0.2);
    }

    .earnings-card:hover {
        background: linear-gradient(135deg, rgba(139, 92, 246, 0.08) 0%, rgba(124, 58, 237, 0.08) 100%);
        border-color: rgba(139, 92, 246, 0.3);
        box-shadow: 0 8px 25px rgba(139, 92, 246, 0.15);
    }

    /* Course Section Styling - Match student dashboard cards */
    .courses-section {
        background: rgba(255, 255, 255, 0.95);
        backdrop-filter: blur(15px);
        border: 1px solid rgba(145, 68, 255, 0.1);
        border-radius: 16px;
        padding: 30px;
        margin-bottom: 30px;
        box-shadow: 0 4px 16px rgba(145, 68, 255, 0.08);
        position: relative;
        overflow: hidden;
    }

    .courses-section::before {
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

    .courses-section > * {
        position: relative;
        z-index: 2;
    }

    /* Earnings Table Section */
    .earnings-table-section {
        background: rgba(255, 255, 255, 0.95);
        backdrop-filter: blur(15px);
        border: 1px solid rgba(139, 92, 246, 0.1);
        border-radius: 16px;
        padding: 30px;
        margin-bottom: 30px;
        box-shadow: 0 4px 16px rgba(139, 92, 246, 0.08);
        position: relative;
        overflow: hidden;
    }

    .earnings-table-section::before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        bottom: 0;
        background: linear-gradient(135deg, rgba(139, 92, 246, 0.01) 0%, rgba(139, 92, 246, 0.02) 100%);
        pointer-events: none;
        z-index: 1;
    }

    .earnings-table-section > * {
        position: relative;
        z-index: 2;
    }

    .earnings-table {
        width: 100%;
        border-collapse: collapse;
        background: white;
        border-radius: 12px;
        overflow: hidden;
        box-shadow: 0 2px 8px rgba(139, 92, 246, 0.1);
        margin-bottom: 0;
    }

    .earnings-table thead {
        background: linear-gradient(135deg, var(--primary-color) 0%, var(--primary-dark) 100%);
        color: white;
    }

    .earnings-table th,
    .earnings-table td {
        padding: 15px 12px;
        text-align: left;
        border-bottom: 1px solid rgba(139, 92, 246, 0.1);
        vertical-align: middle;
    }

    .earnings-table th {
        font-weight: 600;
        font-size: 14px;
        text-transform: uppercase;
        letter-spacing: 0.5px;
    }

    .earnings-table tbody tr {
        transition: all 0.3s ease;
    }

    .earnings-table tbody tr:hover {
        background: rgba(139, 92, 246, 0.02);
        transform: scale(1.001);
    }

    .earnings-table .student-name {
        font-weight: 600;
        color: var(--text-primary);
    }

    .earnings-table .student-name i {
        margin-right: 8px;
        font-size: 16px;
    }

    .earnings-table .course-name {
        color: var(--text-secondary);
        font-weight: 500;
        max-width: 200px;
    }

    .earnings-table .payment-date {
        color: var(--text-muted);
        font-size: 13px;
    }

    .earnings-table .payment-date i {
        margin-right: 6px;
    }

    .amount-badge {
        display: inline-block;
        padding: 6px 12px;
        border-radius: 20px;
        font-weight: 600;
        font-size: 13px;
        text-align: center;
        min-width: 80px;
    }

    .amount-badge.gross {
        background: linear-gradient(135deg, #e3f2fd 0%, #bbdefb 100%);
        color: #1976d2;
        border: 1px solid #64b5f6;
    }

    .amount-badge.commission {
        background: linear-gradient(135deg, #ffebee 0%, #ffcdd2 100%);
        color: #d32f2f;
        border: 1px solid #ef5350;
    }

    .amount-badge.net {
        background: linear-gradient(135deg, #f3e5f5 0%, #e1bee7 100%);
        color: #7b1fa2;
        border: 1px solid #ab47bc;
    }

    .amount-badge.earning {
        background: linear-gradient(135deg, #e8f5e8 0%, #c8e6c9 100%);
        color: #388e3c;
        border: 1px solid #66bb6a;
        font-weight: 700;
    }

    .earnings-table tfoot {
        background: #f8f9fa;
        border-top: 2px solid var(--primary-color);
    }

    .earnings-table .total-row td {
        font-weight: 700;
        color: var(--text-primary);
        border-bottom: none;
        padding: 18px 12px;
    }

    /* Earnings Summary Cards */
    .earnings-summary {
        margin-top: 30px;
    }

    .summary-card {
        background: white;
        border-radius: 16px;
        padding: 20px;
        box-shadow: 0 4px 12px rgba(139, 92, 246, 0.08);
        border: 1px solid rgba(139, 92, 246, 0.1);
        transition: all 0.3s ease;
        height: 100%;
        display: flex;
        align-items: center;
    }

    .summary-card:hover {
        transform: translateY(-2px);
        box-shadow: 0 8px 20px rgba(139, 92, 246, 0.15);
        border-color: rgba(139, 92, 246, 0.2);
    }

    .summary-icon {
        width: 50px;
        height: 50px;
        border-radius: 12px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 20px;
        color: white;
        margin-right: 15px;
        flex-shrink: 0;
    }

    .summary-card.total-gross .summary-icon {
        background: linear-gradient(135deg, #2196f3 0%, #1976d2 100%);
    }

    .summary-card.ssl-commission .summary-icon {
        background: linear-gradient(135deg, #f44336 0%, #d32f2f 100%);
    }

    .summary-card.net-amount .summary-icon {
        background: linear-gradient(135deg, #9c27b0 0%, #7b1fa2 100%);
    }

    .summary-card.my-earnings .summary-icon {
        background: linear-gradient(135deg, #4caf50 0%, #388e3c 100%);
    }

    .summary-content {
        flex: 1;
    }

    .summary-amount {
        font-size: 20px;
        font-weight: 700;
        color: var(--text-primary);
        margin-bottom: 4px;
        line-height: 1.2;
    }

    .summary-label {
        color: var(--text-secondary);
        font-size: 13px;
        font-weight: 500;
    }

    .summary-detail {
        color: var(--text-muted);
        font-size: 11px;
        margin-top: 2px;
        display: block;
    }

    /* Pagination Styles */
    .pagination-info {
        background: rgba(139, 92, 246, 0.05);
        border: 1px solid rgba(139, 92, 246, 0.1);
        border-radius: 12px;
        padding: 15px 20px;
    }

    .pagination-info .info-text {
        color: var(--text-primary);
        font-weight: 500;
        font-size: 14px;
    }

    .pagination-info .per-page-info {
        color: var(--text-muted);
    }

    .pagination-wrapper {
        background: white;
        border-radius: 12px;
        padding: 20px;
        border: 1px solid rgba(139, 92, 246, 0.1);
        box-shadow: 0 2px 8px rgba(139, 92, 246, 0.08);
    }

    .pagination-summary {
        color: var(--text-muted);
        font-size: 14px;
    }

    .pagination-links .pagination {
        margin: 0;
    }

    .pagination-links .page-link {
        color: var(--primary-color);
        border: 1px solid rgba(139, 92, 246, 0.2);
        padding: 8px 12px;
        margin: 0 2px;
        border-radius: 8px;
        font-size: 14px;
        font-weight: 500;
        transition: all 0.3s ease;
    }

    .pagination-links .page-link:hover {
        background: rgba(139, 92, 246, 0.1);
        border-color: var(--primary-color);
        color: var(--primary-dark);
        transform: translateY(-1px);
    }

    .pagination-links .page-item.active .page-link {
        background: linear-gradient(135deg, var(--primary-color) 0%, var(--primary-dark) 100%);
        border-color: var(--primary-color);
        color: white;
        box-shadow: 0 4px 12px rgba(139, 92, 246, 0.3);
    }

    .pagination-links .page-item.disabled .page-link {
        color: var(--text-muted);
        background: #f8f9fa;
        border-color: #dee2e6;
    }

    /* Enhanced empty state */
    .earnings-table tbody td[colspan="7"] {
        padding: 40px 20px;
        background: rgba(139, 92, 246, 0.02);
    }

    .earnings-table tbody td[colspan="7"] i {
        font-size: 48px;
        color: rgba(139, 92, 246, 0.3);
        margin-bottom: 15px;
    }

    /* No earnings state */
    .no-earnings {
        text-align: center;
        padding: 60px 20px;
        color: var(--text-muted);
    }

    .no-earnings i {
        font-size: 64px;
        color: rgba(139, 92, 246, 0.3);
        margin-bottom: 20px;
    }

    .no-earnings h4 {
        color: var(--text-secondary);
        margin-bottom: 12px;
    }

    .no-earnings p {
        max-width: 400px;
        margin: 0 auto;
        line-height: 1.6;
    }

    .courses-section h3 {
        color: var(--text-primary);
        font-size: 20px;
        font-weight: 600;
        margin-bottom: 25px;
        display: flex;
        align-items: center;
        gap: 10px;
    }

    .table-responsive {
        overflow-x: auto;
        border-radius: 12px;
        border: 1px solid rgba(145, 68, 255, 0.1);
    }

    .courses-table {
        width: 100%;
        border-collapse: collapse;
        background: white;
    }

    .courses-table th {
        background: linear-gradient(135deg, var(--primary-color) 0%, var(--primary-dark) 100%);
        color: white;
        padding: 15px 12px;
        text-align: center;
        font-weight: 600;
        font-size: 14px;
        border: none;
        position: relative;
        overflow: hidden;
    }

    .courses-table th::before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        bottom: 0;
        background: rgba(255, 255, 255, 0.1);
        opacity: 0;
        transition: opacity 0.3s ease;
    }

    .courses-table th:hover::before {
        opacity: 1;
    }

    .courses-table th:first-child {
        border-top-left-radius: 12px;
    }

    .courses-table th:last-child {
        border-top-right-radius: 12px;
    }

    .courses-table td {
        padding: 15px 12px;
        border-bottom: 1px solid rgba(145, 68, 255, 0.1);
        font-size: 14px;
        color: var(--text-secondary);
    }

    .courses-table tbody tr:hover {
        background: rgba(145, 68, 255, 0.02);
    }

    .courses-table tbody tr:last-child td {
        border-bottom: none;
    }

    .course-title {
        font-weight: 600;
        color: var(--text-primary);
        max-width: 200px;
    }

    .text-center {
        text-align: center;
    }

    .student-count, .lesson-count, .assignment-count {
        background: rgba(145, 68, 255, 0.1);
        color: var(--primary-color);
        padding: 4px 8px;
        border-radius: 6px;
        font-weight: 600;
        font-size: 12px;
    }

    .status-badge {
        padding: 6px 12px;
        border-radius: 20px;
        font-size: 12px;
        font-weight: 600;
        text-transform: uppercase;
        letter-spacing: 0.5px;
    }

    .status-badge.active {
        background: rgba(16, 185, 129, 0.1);
        color: var(--success-color);
        border: 1px solid rgba(16, 185, 129, 0.2);
    }

    .status-badge.inactive {
        background: rgba(107, 114, 128, 0.1);
        color: var(--text-muted);
        border: 1px solid rgba(107, 114, 128, 0.2);
    }

    .no-courses {
        text-align: center;
        padding: 60px 20px;
        color: var(--text-muted);
    }

    .no-courses i {
        font-size: 64px;
        margin-bottom: 20px;
        opacity: 0.5;
        color: var(--primary-color);
    }

    .no-courses h4 {
        font-size: 24px;
        margin-bottom: 10px;
        color: var(--text-secondary);
    }

    .no-courses p {
        font-size: 16px;
        margin-bottom: 0;
    }

    .quick-actions {
        background: rgba(255, 255, 255, 0.95);
        backdrop-filter: blur(15px);
        border: 1px solid rgba(145, 68, 255, 0.1);
        border-radius: 16px;
        padding: 30px;
        box-shadow: 0 4px 16px rgba(145, 68, 255, 0.08);
        position: relative;
        overflow: hidden;
    }

    .quick-actions::before {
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

    .quick-actions > * {
        position: relative;
        z-index: 2;
    }

    .quick-actions h3 {
        color: var(--text-primary);
        font-size: 22px;
        font-weight: 600;
        margin-bottom: 25px;
    }

    .actions-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
        gap: 20px;
    }

    .action-btn {
        background: linear-gradient(135deg, var(--primary-color) 0%, var(--primary-dark) 100%);
        color: white;
        border: none;
        padding: 18px 24px;
        border-radius: 12px;
        font-weight: 600;
        text-decoration: none;
        display: flex;
        align-items: center;
        gap: 12px;
        transition: all 0.3s ease;
        box-shadow: 0 4px 12px rgba(145, 68, 255, 0.3);
        text-align: left;
    }

    .action-btn:hover {
        transform: translateY(-2px);
        box-shadow: 0 6px 20px rgba(145, 68, 255, 0.4);
        color: white;
        text-decoration: none;
    }

    .action-btn i {
        font-size: 20px;
    }

    /* Responsive Design */
    @media (max-width: 768px) {
        .trainer-dashboard {
            padding: 10px 0;
        }

        .custom-container {
            padding: 0 15px;
        }

        .content-wrapper {
            flex-direction: column;
        }

        .col-md-3 {
            display: none;
        }

        .col-md-9 {
            flex: 0 0 100%;
            max-width: 100%;
            padding-left: 15px;
            padding-right: 15px;
        }

        #sidebar {
            position: fixed !important;
            top: 0;
            left: -100%;
            width: 320px !important;
            height: 100vh !important;
            z-index: 1050;
            transition: left 0.3s ease;
            border-radius: 0 !important;
            padding-top: 60px !important;
            margin-bottom: 0 !important;
            min-width: auto !important;
        }

        #sidebar.show {
            left: 0 !important;
        }

        .openNav {
            display: block !important;
        }

        .closebtn {
            display: block !important;
        }

        .summary-stats {
            grid-template-columns: 1fr;
            gap: 15px;
        }

        .stat-item {
            min-width: auto;
            padding: 15px;
        }

        .courses-table {
            font-size: 12px;
        }

        .courses-table th,
        .courses-table td {
            padding: 10px 8px;
        }

        .course-title {
            max-width: 150px;
        }
    }

    @media (min-width: 769px) {
        .col-md-9 {
            padding-left: 20px;
        }

        .openNav {
            display: none;
        }

        .closebtn {
            display: none;
        }
    }

    /* Additional responsive breakpoints */
    @media (max-width: 1200px) {
        .summary-stats {
            grid-template-columns: repeat(auto-fit, minmax(180px, 1fr));
            gap: 15px;
        }

        .stat-item {
            padding: 18px;
        }
    }

    @media (max-width: 992px) {
        .summary-stats {
            grid-template-columns: repeat(2, 1fr);
        }
    }

    @media (max-width: 576px) {
        .summary-stats {
            grid-template-columns: 1fr;
        }

        .stat-item {
            padding: 15px;
        }

        .stat-number {
            font-size: 20px;
        }

        .stat-label {
            font-size: 12px;
        }

        .earnings-section {
            justify-content: center;
        }

        .earnings-card {
            max-width: 100%;
            min-width: auto;
        }

        /* Earnings table mobile responsiveness */
        .earnings-table {
            font-size: 11px;
        }

        .earnings-table th,
        .earnings-table td {
            padding: 8px 4px;
        }

        .amount-badge {
            font-size: 10px;
            padding: 4px 6px;
            min-width: 50px;
        }

        .summary-card {
            padding: 15px;
            margin-bottom: 15px;
        }

        .summary-icon {
            width: 40px;
            height: 40px;
            font-size: 16px;
            margin-right: 12px;
        }

        .summary-amount {
            font-size: 16px;
        }

        .summary-label {
            font-size: 11px;
        }

        .summary-detail {
            font-size: 10px;
        }

        /* Hide some columns on mobile for better readability */
        .earnings-table .payment-date,
        .earnings-table th:nth-child(3),
        .earnings-table td:nth-child(3),
        .earnings-table .ssl-commission,
        .earnings-table th:nth-child(5),
        .earnings-table td:nth-child(5) {
            display: none;
        }

        .earnings-table .total-row td:nth-child(3),
        .earnings-table .total-row td:nth-child(5) {
            display: none;
        }

        /* Pagination mobile styles */
        .pagination-info {
            padding: 12px 15px;
            text-align: center;
        }

        .pagination-info .d-flex {
            flex-direction: column;
            gap: 8px;
        }

        .pagination-wrapper {
            padding: 15px;
        }

        .pagination-wrapper .d-flex {
            flex-direction: column;
            gap: 15px;
            text-align: center;
        }

        .pagination-links .pagination {
            justify-content: center;
            flex-wrap: wrap;
        }

        .pagination-links .page-link {
            padding: 6px 10px;
            font-size: 12px;
            margin: 1px;
        }

        /* Earnings summary responsive */
        .earnings-summary .row {
            margin: 0 -8px;
        }

        .earnings-summary .col-lg-3 {
            padding: 0 8px;
        }
    }

    @media (max-width: 768px) {
        .earnings-table {
            font-size: 12px;
        }

        .earnings-table th,
        .earnings-table td {
            padding: 10px 6px;
        }

        .amount-badge {
            font-size: 11px;
            padding: 4px 8px;
            min-width: 60px;
        }

        /* Pagination tablet styles */
        .pagination-info {
            padding: 12px 18px;
        }

        .pagination-wrapper {
            padding: 18px;
        }

        .pagination-links .page-link {
            padding: 7px 11px;
            font-size: 13px;
        }

        /* Summary cards tablet layout */
        .earnings-summary .col-lg-3 {
            flex: 0 0 50%;
            max-width: 50%;
        }
    }
</style>
@endpush

@section('content')
<div class="trainer-dashboard">
  <div class="container-fluid custom-container">
    <div class="row">
      <!-- Left Sidebar -->
      @include('frontend.userPanel.trainer.trainerNavbar')

      <!-- Right Content -->
      <div class="col-md-9 col-lg-10">

        <div class="main-content">
          <!-- Summary Statistics - Top row with 4 cards -->
          <div class="summary-stats">
        <div class="stat-item">
            <div class="stat-icon courses">
                <i class="fas fa-book"></i>
            </div>
            <div class="stat-content">
                <div class="stat-number">{{ $stats['total_courses'] ?? 0 }}</div>
                <div class="stat-label">Assigned Courses</div>
            </div>
        </div>

        <div class="stat-item">
            <div class="stat-icon students">
                <i class="fas fa-users"></i>
            </div>
            <div class="stat-content">
                <div class="stat-number">{{ $stats['total_students'] ?? 0 }}</div>
                <div class="stat-label">Total Students</div>
            </div>
        </div>

        <div class="stat-item">
            <div class="stat-icon lessons">
                <i class="fas fa-play-circle"></i>
            </div>
            <div class="stat-content">
                <div class="stat-number">{{ $stats['total_lessons'] ?? 0 }}</div>
                <div class="stat-label">Total Lessons</div>
            </div>
        </div>

        <div class="stat-item">
            <div class="stat-icon assignments">
                <i class="fas fa-tasks"></i>
            </div>
            <div class="stat-content">
                <div class="stat-number">{{ $stats['total_assignments'] ?? 0 }}</div>
                <div class="stat-label">Total Assignments</div>
            </div>
        </div>
    </div>

    <!-- Earnings Card - Separate row below -->
    <div class="earnings-section">
        <div class="stat-item earnings-card">
            <div class="stat-icon earnings">
                <i class="fas fa-dollar-sign"></i>
            </div>
            <div class="stat-content">
                <div class="stat-number">৳{{ number_format($stats['total_earnings'] ?? 0, 2) }}</div>
                <div class="stat-label">Total Earnings</div>
            </div>
        </div>
    </div>

<!-- Detailed Earnings Table -->
<div class="earnings-table-section">
    <h3><i class="fas fa-chart-line"></i> Detailed Earnings Breakdown</h3>
    
    @if(isset($earnings_totals) && $earnings_totals['total_students'] > 0)
        <!-- Earnings Summary Cards - Moved to top -->
        <div class="earnings-summary mb-4">
            <div class="row">
                <div class="col-lg-3 col-md-6 mb-3">
                    <div class="summary-card total-gross">
                        <div class="summary-icon">
                            <i class="fas fa-money-bill-wave"></i>
                        </div>
                        <div class="summary-content">
                            <div class="summary-amount">৳{{ number_format($earnings_totals['total_gross'], 2) }}</div>
                            <div class="summary-label">Total Student Payments</div>
                            <small class="summary-detail">{{ $earnings_totals['total_students'] }} students</small>
                        </div>
                    </div>
                </div>
                <div class="col-lg-3 col-md-6 mb-3">
                    <div class="summary-card ssl-commission">
                        <div class="summary-icon">
                            <i class="fas fa-percentage"></i>
                        </div>
                        <div class="summary-content">
                            <div class="summary-amount">৳{{ number_format($earnings_totals['total_ssl_commission'], 2) }}</div>
                            <div class="summary-label">SSL Commission</div>
                            <small class="summary-detail">Deducted fees</small>
                        </div>
                    </div>
                </div>
                <div class="col-lg-3 col-md-6 mb-3">
                    <div class="summary-card net-amount">
                        <div class="summary-icon">
                            <i class="fas fa-calculator"></i>
                        </div>
                        <div class="summary-content">
                            <div class="summary-amount">৳{{ number_format($earnings_totals['total_net_after_ssl'], 2) }}</div>
                            <div class="summary-label">Net After SSL</div>
                            <small class="summary-detail">Available for distribution</small>
                        </div>
                    </div>
                </div>
                <div class="col-lg-3 col-md-6 mb-3">
                    <div class="summary-card my-earnings">
                        <div class="summary-icon">
                            <i class="fas fa-hand-holding-usd"></i>
                        </div>
                        <div class="summary-content">
                            <div class="summary-amount">৳{{ number_format($earnings_totals['total_trainer_earnings'], 2) }}</div>
                            <div class="summary-label">My Total Earnings</div>
                            <small class="summary-detail">All time earnings</small>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        
        <!-- Pagination Info -->
        <div class="pagination-info mb-3">
            <div class="d-flex justify-content-between align-items-center">
                <div class="info-text">
                    <i class="fas fa-info-circle text-primary"></i>
                    Showing {{ $paginated_students->firstItem() ?? 0 }} to {{ $paginated_students->lastItem() ?? 0 }} 
                    of {{ $paginated_students->total() }} student payments
                </div>
                <div class="per-page-info">
                    <small class="text-muted">{{ $paginated_students->perPage() }} entries per page</small>
                </div>
            </div>
        </div>

        <div class="table-responsive">
            <table class="earnings-table">
                <thead>
                    <tr>
                        <th>Student Name</th>
                        <th>Course</th>
                        <th>Payment Date</th>
                        <th>Gross Amount</th>
                        <th>SSL Commission</th>
                        <th>Net After SSL</th>
                        <th>My Earning</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($detailed_earnings as $earning)
                        <tr>
                            <td class="student-name">
                                <i class="fas fa-user-circle text-primary"></i>
                                {{ $earning['student_name'] }}
                            </td>
                            <td class="course-name">{{ $earning['course_name'] }}</td>
                            <td class="payment-date">
                                <i class="fas fa-calendar text-muted"></i>
                                {{ $earning['payment_date'] }}
                            </td>
                            <td class="gross-amount">
                                <span class="amount-badge gross">৳{{ number_format($earning['gross_amount'], 2) }}</span>
                            </td>
                            <td class="ssl-commission">
                                <span class="amount-badge commission">-৳{{ number_format($earning['ssl_commission'], 2) }}</span>
                            </td>
                            <td class="net-after-ssl">
                                <span class="amount-badge net">৳{{ number_format($earning['net_after_ssl'], 2) }}</span>
                            </td>
                            <td class="trainer-earning">
                                <span class="amount-badge earning">৳{{ number_format($earning['trainer_earning'], 2) }}</span>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="text-center py-4">
                                <i class="fas fa-inbox text-muted"></i>
                                <p class="mb-0 mt-2 text-muted">No earnings data available for this page.</p>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        
        <!-- Pagination Links -->
        @if($paginated_students->hasPages())
            <div class="pagination-wrapper mt-4">
                <div class="d-flex justify-content-between align-items-center">
                    <div class="pagination-summary">
                        <small class="text-muted">
                            Showing {{ $paginated_students->firstItem() }} to {{ $paginated_students->lastItem() }} 
                            of {{ $paginated_students->total() }} results
                        </small>
                    </div>
                    <div class="pagination-links">
                        {{ $paginated_students->links() }}
                    </div>
                </div>
            </div>
        @endif
        
    @else
        <div class="no-earnings">
            <i class="fas fa-chart-line"></i>
            <h4>No Earnings Yet</h4>
            <p>You haven't received any earnings yet. Earnings will appear here once students enroll in your courses and make payments.</p>
        </div>
    @endif
</div>

<!-- My Courses Table -->
<div class="courses-section">
    <h3><i class="fas fa-book"></i> My Assigned Courses</h3>
    @if($courses_data && $courses_data->count() > 0)
        <div class="table-responsive">
            <table class="courses-table">
                <thead>
                    <tr>
                        <th>Course Title</th>
                        <th>Batch No.</th>
                        <th>Start Date</th>
                        <th>Schedule</th>
                        <th>Students</th>
                        <th>Lessons</th>
                        <th>Assignments</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($courses_data as $course)
                        <tr>
                            <td class="course-title">{{ $course['title'] }}</td>
                            <td>{{ $course['batch_no'] }}</td>
                            <td>{{ $course['start_date'] }}</td>
                            <td>{{ $course['schedule'] }}</td>
                            <td class="text-center">
                                <span class="student-count">{{ $course['enrolled_students'] }}</span>
                            </td>
                            <td class="text-center">
                                <span class="lesson-count">{{ $course['lessons_count'] }}</span>
                            </td>
                            <td class="text-center">
                                <span class="assignment-count">{{ $course['assignments_count'] }}</span>
                            </td>
                            <td>
                                <span class="status-badge {{ strtolower($course['status']) }}">
                                    {{ $course['status'] }}
                                </span>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    @else
        <div class="no-courses">
            <i class="fas fa-book"></i>
            <h4>No Courses Assigned</h4>
            <p>You haven't been assigned to any courses yet. Contact your administrator for course assignments.</p>
        </div>
    @endif
</div>
        </div>
      </div>
    </div>
  </div>
</div>

@push('script')
<script>
function openNav() {
    document.getElementById("sidebar").classList.add("show");
}

function closeNav() {
    document.getElementById("sidebar").classList.remove("show");
}

// Close sidebar when clicking outside on mobile
document.addEventListener('click', function(event) {
    const sidebar = document.getElementById('sidebar');
    const openBtn = document.querySelector('.openNav');

    if (window.innerWidth <= 768 &&
        !sidebar.contains(event.target) &&
        !openBtn.contains(event.target) &&
        sidebar.classList.contains('show')) {
        closeNav();
    }
});
</script>
@endpush

@endsection
