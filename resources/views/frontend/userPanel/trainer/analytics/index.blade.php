@extends('frontend.master')

@section('title')
Analytics & Reports - Trainer Dashboard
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

    /* Trainer Analytics Layout - Match dashboard exactly */
    .trainer-analytics {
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

    /* Page Header */
    .page-header {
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

    .page-header::before {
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

    .page-header > * {
        position: relative;
        z-index: 2;
    }

    .page-header h1 {
        color: var(--text-primary);
        font-size: 28px;
        font-weight: 700;
        margin-bottom: 8px;
        display: flex;
        align-items: center;
        gap: 15px;
    }

    .page-header p {
        color: var(--text-secondary);
        font-size: 16px;
        margin-bottom: 0;
    }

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

    /* Analytics Cards */
    .analytics-card {
        background: rgba(255, 255, 255, 0.95);
        backdrop-filter: blur(15px);
        border: 1px solid rgba(145, 68, 255, 0.1);
        border-radius: 16px;
        box-shadow: 0 4px 16px rgba(145, 68, 255, 0.08);
        position: relative;
        overflow: hidden;
        margin-bottom: 30px;
    }

    .analytics-card::before {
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

    .analytics-card > * {
        position: relative;
        z-index: 2;
    }

    .card-header {
        padding: 25px 30px 20px;
        border-bottom: 1px solid rgba(145, 68, 255, 0.1);
    }

    .card-header h3 {
        color: var(--text-primary);
        font-size: 20px;
        font-weight: 600;
        margin-bottom: 0;
        display: flex;
        align-items: center;
        gap: 12px;
    }

    .card-header h3 i {
        color: var(--primary-color);
    }

    .card-body {
        padding: 30px;
    }

    /* Chart Containers */
    .chart-container {
        position: relative;
        height: 300px;
        width: 100%;
    }

    /* No Data State */
    .no-data {
        text-align: center;
        padding: 60px 20px;
        color: var(--text-muted);
    }

    .no-data i {
        font-size: 48px;
        margin-bottom: 15px;
        opacity: 0.5;
        color: var(--primary-color);
    }

    .no-data p {
        font-size: 16px;
        margin-bottom: 0;
    }

    /* Performance Table */
    .table-responsive {
        overflow-x: auto;
        border-radius: 12px;
        border: 1px solid rgba(145, 68, 255, 0.1);
    }

    .performance-table,
    .assignment-stats-table {
        width: 100%;
        border-collapse: collapse;
        background: white;
    }

    .performance-table th,
    .assignment-stats-table th {
        background: linear-gradient(135deg, var(--primary-color) 0%, var(--primary-dark) 100%);
        color: white;
        padding: 15px 12px;
        text-align: center;
        font-weight: 600;
        font-size: 14px;
        border: none;
    }

    .performance-table th:first-child,
    .assignment-stats-table th:first-child {
        border-top-left-radius: 12px;
    }

    .performance-table th:last-child,
    .assignment-stats-table th:last-child {
        border-top-right-radius: 12px;
    }

    .performance-table td,
    .assignment-stats-table td {
        padding: 15px 12px;
        border-bottom: 1px solid rgba(145, 68, 255, 0.1);
        font-size: 14px;
        color: var(--text-secondary);
    }

    .performance-table tbody tr:hover,
    .assignment-stats-table tbody tr:hover {
        background: rgba(145, 68, 255, 0.02);
    }

    .performance-table tbody tr:last-child td,
    .assignment-stats-table tbody tr:last-child td {
        border-bottom: none;
    }

    .course-title,
    .course-name {
        font-weight: 600;
        color: var(--text-primary);
        max-width: 200px;
    }

    .assignment-content {
        max-width: 250px;
        font-size: 13px;
    }

    /* Badges */
    .badge {
        padding: 4px 8px;
        border-radius: 6px;
        font-weight: 600;
        font-size: 12px;
    }

    .badge-students {
        background: rgba(145, 68, 255, 0.1);
        color: var(--primary-color);
    }

    .badge-lessons {
        background: rgba(16, 185, 129, 0.1);
        color: var(--success-color);
    }

    .badge-assignments {
        background: rgba(59, 130, 246, 0.1);
        color: #3b82f6;
    }

    /* Progress Bars */
    .progress-wrapper {
        display: flex;
        align-items: center;
        gap: 10px;
    }

    .progress {
        flex: 1;
        height: 8px;
        background: rgba(145, 68, 255, 0.1);
        border-radius: 4px;
        overflow: hidden;
    }

    .progress-bar {
        height: 100%;
        background: linear-gradient(90deg, var(--primary-color) 0%, var(--primary-dark) 100%);
        border-radius: 4px;
        transition: width 0.3s ease;
    }

    .progress-text {
        font-size: 12px;
        font-weight: 600;
        color: var(--primary-color);
        min-width: 35px;
    }

    /* Performance Badges */
    .performance-badge {
        padding: 6px 12px;
        border-radius: 20px;
        font-size: 11px;
        font-weight: 600;
        text-transform: uppercase;
        letter-spacing: 0.5px;
    }

    .performance-badge.excellent {
        background: rgba(16, 185, 129, 0.1);
        color: var(--success-color);
        border: 1px solid rgba(16, 185, 129, 0.2);
    }

    .performance-badge.good {
        background: rgba(59, 130, 246, 0.1);
        color: #3b82f6;
        border: 1px solid rgba(59, 130, 246, 0.2);
    }

    .performance-badge.average {
        background: rgba(245, 158, 11, 0.1);
        color: var(--warning-color);
        border: 1px solid rgba(245, 158, 11, 0.2);
    }

    .performance-badge.poor {
        background: rgba(239, 68, 68, 0.1);
        color: var(--danger-color);
        border: 1px solid rgba(239, 68, 68, 0.2);
    }

    /* Submission Rates */
    .submission-count {
        background: rgba(145, 68, 255, 0.1);
        color: var(--primary-color);
        padding: 4px 8px;
        border-radius: 6px;
        font-weight: 600;
        font-size: 12px;
    }

    .submission-rate {
        display: flex;
        align-items: center;
        gap: 8px;
    }

    .rate-bar {
        flex: 1;
        height: 6px;
        background: rgba(145, 68, 255, 0.1);
        border-radius: 3px;
        overflow: hidden;
    }

    .rate-fill {
        height: 100%;
        background: linear-gradient(90deg, var(--primary-color) 0%, var(--primary-dark) 100%);
        border-radius: 3px;
        transition: width 0.3s ease;
    }

    .rate-text {
        font-size: 11px;
        font-weight: 600;
        color: var(--primary-color);
        min-width: 30px;
    }

    /* Status Badges */
    .status-badge {
        padding: 4px 10px;
        border-radius: 12px;
        font-size: 11px;
        font-weight: 600;
        text-transform: uppercase;
        letter-spacing: 0.3px;
    }

    .status-badge.high {
        background: rgba(16, 185, 129, 0.1);
        color: var(--success-color);
        border: 1px solid rgba(16, 185, 129, 0.2);
    }

    .status-badge.medium {
        background: rgba(245, 158, 11, 0.1);
        color: var(--warning-color);
        border: 1px solid rgba(245, 158, 11, 0.2);
    }

    .status-badge.low {
        background: rgba(239, 68, 68, 0.1);
        color: var(--danger-color);
        border: 1px solid rgba(239, 68, 68, 0.2);
    }

    /* Activity List */
    .activity-list {
        max-height: 400px;
        overflow-y: auto;
    }

    .activity-item {
        display: flex;
        align-items: flex-start;
        gap: 15px;
        padding: 15px 0;
        border-bottom: 1px solid rgba(145, 68, 255, 0.1);
        transition: all 0.3s ease;
    }

    .activity-item:last-child {
        border-bottom: none;
    }

    .activity-item:hover {
        background: rgba(145, 68, 255, 0.02);
        border-radius: 8px;
        padding-left: 10px;
        padding-right: 10px;
    }

    .activity-icon {
        width: 40px;
        height: 40px;
        border-radius: 10px;
        background: linear-gradient(135deg, var(--primary-color) 0%, var(--primary-dark) 100%);
        display: flex;
        align-items: center;
        justify-content: center;
        color: white;
        font-size: 16px;
        flex-shrink: 0;
    }

    .activity-content {
        flex: 1;
    }

    .activity-title {
        font-size: 14px;
        color: var(--text-primary);
        margin-bottom: 4px;
    }

    .activity-details {
        font-size: 13px;
        color: var(--text-secondary);
        margin-bottom: 4px;
    }

    .activity-details .course-name {
        color: var(--primary-color);
        font-weight: 600;
    }

    .activity-time {
        font-size: 12px;
        color: var(--text-muted);
    }

    /* Responsive Design */
    @media (max-width: 768px) {
        .trainer-analytics {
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

        .page-header {
            padding: 20px;
        }

        .page-header h1 {
            font-size: 24px;
        }

        .card-header {
            padding: 20px 20px 15px;
        }

        .card-body {
            padding: 20px;
        }

        .chart-container {
            height: 250px;
        }

        .performance-table,
        .assignment-stats-table {
            font-size: 12px;
        }

        .performance-table th,
        .performance-table td,
        .assignment-stats-table th,
        .assignment-stats-table td {
            padding: 10px 8px;
        }

        .course-title,
        .course-name {
            max-width: 150px;
        }

        .assignment-content {
            max-width: 120px;
        }

        .activity-item {
            padding: 12px 0;
        }

        .activity-icon {
            width: 35px;
            height: 35px;
            font-size: 14px;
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
    }
</style>
@endpush

@section('content')
<div class="trainer-analytics">
  <div class="container-fluid custom-container">
    <div class="row">
      <!-- Left Sidebar -->
      @include('frontend.userPanel.trainer.trainerNavbar')

      <!-- Right Content -->
      <div class="col-md-9 col-lg-10">
        <div class="main-content">
          <!-- Page Header -->
          <div class="page-header">
            <h1><i class="fas fa-chart-bar"></i> Analytics & Reports</h1>
            <p>Comprehensive insights into your course performance, student engagement, and teaching effectiveness.</p>
          </div>

          <!-- Summary Statistics -->
          <div class="summary-stats">
            <div class="stat-item">
                <div class="stat-icon courses">
                    <i class="fas fa-book"></i>
                </div>
                <div class="stat-content">
                    <div class="stat-number">{{ $stats['total_courses'] ?? 0 }}</div>
                    <div class="stat-label">Total Courses</div>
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

          <!-- Analytics Sections Row -->
          <div class="row">
            <!-- Student Enrollment Chart -->
            <div class="col-lg-6 mb-4">
              <div class="analytics-card">
                <div class="card-header">
                  <h3><i class="fas fa-chart-pie"></i> Student Enrollment by Course</h3>
                </div>
                <div class="card-body">
                  @if($enrollmentData && $enrollmentData->count() > 0)
                    <div class="chart-container">
                      <canvas id="enrollmentChart"></canvas>
                    </div>
                  @else
                    <div class="no-data">
                      <i class="fas fa-chart-pie"></i>
                      <p>No enrollment data available</p>
                    </div>
                  @endif
                </div>
              </div>
            </div>

            <!-- Monthly Enrollment Trend -->
            <div class="col-lg-6 mb-4">
              <div class="analytics-card">
                <div class="card-header">
                  <h3><i class="fas fa-chart-line"></i> Monthly Enrollment Trend</h3>
                </div>
                <div class="card-body">
                  @if($monthlyEnrollments && $monthlyEnrollments->count() > 0)
                    <div class="chart-container">
                      <canvas id="trendChart"></canvas>
                    </div>
                  @else
                    <div class="no-data">
                      <i class="fas fa-chart-line"></i>
                      <p>No trend data available</p>
                    </div>
                  @endif
                </div>
              </div>
            </div>
          </div>

          <!-- Course Performance Table -->
          <div class="analytics-card mb-4">
            <div class="card-header">
              <h3><i class="fas fa-trophy"></i> Course Performance Overview</h3>
            </div>
            <div class="card-body">
              @if($coursePerformance && $coursePerformance->count() > 0)
                <div class="table-responsive">
                  <table class="performance-table">
                    <thead>
                      <tr>
                        <th>Course Title</th>
                        <th>Students</th>
                        <th>Lessons</th>
                        <th>Assignments</th>
                        <th>Completion Rate</th>
                        <th>Performance</th>
                      </tr>
                    </thead>
                    <tbody>
                      @foreach($coursePerformance as $course)
                        <tr>
                          <td class="course-title">{{ $course['title'] }}</td>
                          <td class="text-center">
                            <span class="badge badge-students">{{ $course['students'] }}</span>
                          </td>
                          <td class="text-center">
                            <span class="badge badge-lessons">{{ $course['lessons'] }}</span>
                          </td>
                          <td class="text-center">
                            <span class="badge badge-assignments">{{ $course['assignments'] }}</span>
                          </td>
                          <td class="text-center">
                            <div class="progress-wrapper">
                              <div class="progress">
                                <div class="progress-bar" style="width: {{ $course['completion_rate'] }}%"></div>
                              </div>
                              <span class="progress-text">{{ $course['completion_rate'] }}%</span>
                            </div>
                          </td>
                          <td class="text-center">
                            @if($course['completion_rate'] >= 80)
                              <span class="performance-badge excellent">Excellent</span>
                            @elseif($course['completion_rate'] >= 60)
                              <span class="performance-badge good">Good</span>
                            @elseif($course['completion_rate'] >= 40)
                              <span class="performance-badge average">Average</span>
                            @else
                              <span class="performance-badge poor">Needs Improvement</span>
                            @endif
                          </td>
                        </tr>
                      @endforeach
                    </tbody>
                  </table>
                </div>
              @else
                <div class="no-data">
                  <i class="fas fa-trophy"></i>
                  <p>No course performance data available</p>
                </div>
              @endif
            </div>
          </div>

          <!-- Assignment Statistics -->
          <div class="analytics-card mb-4">
            <div class="card-header">
              <h3><i class="fas fa-tasks"></i> Assignment Submission Statistics</h3>
            </div>
            <div class="card-body">
              @if($assignmentStats && $assignmentStats->count() > 0)
                <div class="table-responsive">
                  <table class="assignment-stats-table">
                    <thead>
                      <tr>
                        <th>Course</th>
                        <th>Assignment</th>
                        <th>Total Students</th>
                        <th>Submissions</th>
                        <th>Submission Rate</th>
                        <th>Status</th>
                      </tr>
                    </thead>
                    <tbody>
                      @foreach($assignmentStats as $assignment)
                        <tr>
                          <td class="course-name">{{ $assignment['course_title'] }}</td>
                          <td class="assignment-content">{{ $assignment['content'] }}</td>
                          <td class="text-center">{{ $assignment['total_students'] }}</td>
                          <td class="text-center">
                            <span class="submission-count">{{ $assignment['submissions'] }}</span>
                          </td>
                          <td class="text-center">
                            <div class="submission-rate">
                              <div class="rate-bar">
                                <div class="rate-fill" style="width: {{ $assignment['submission_rate'] }}%"></div>
                              </div>
                              <span class="rate-text">{{ $assignment['submission_rate'] }}%</span>
                            </div>
                          </td>
                          <td class="text-center">
                            @if($assignment['submission_rate'] >= 80)
                              <span class="status-badge high">High</span>
                            @elseif($assignment['submission_rate'] >= 50)
                              <span class="status-badge medium">Medium</span>
                            @else
                              <span class="status-badge low">Low</span>
                            @endif
                          </td>
                        </tr>
                      @endforeach
                    </tbody>
                  </table>
                </div>
              @else
                <div class="no-data">
                  <i class="fas fa-tasks"></i>
                  <p>No assignment statistics available</p>
                </div>
              @endif
            </div>
          </div>

          <!-- Recent Activity -->
          <div class="analytics-card">
            <div class="card-header">
              <h3><i class="fas fa-clock"></i> Recent Student Activity</h3>
            </div>
            <div class="card-body">
              @if($recentSubmissions && $recentSubmissions->count() > 0)
                <div class="activity-list">
                  @foreach($recentSubmissions as $submission)
                    <div class="activity-item">
                      <div class="activity-icon">
                        <i class="fas fa-file-alt"></i>
                      </div>
                      <div class="activity-content">
                        <div class="activity-title">
                          <strong>{{ $submission->student->name }}</strong> submitted an assignment
                        </div>
                        <div class="activity-details">
                          Course: <span class="course-name">{{ $submission->assignment->course->title }}</span>
                        </div>
                        <div class="activity-time">
                          {{ $submission->created_at->diffForHumans() }}
                        </div>
                      </div>
                    </div>
                  @endforeach
                </div>
              @else
                <div class="no-data">
                  <i class="fas fa-clock"></i>
                  <p>No recent activity available</p>
                </div>
              @endif
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</div>

@push('script')
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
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

// Initialize Charts
document.addEventListener('DOMContentLoaded', function() {
    // Enrollment Chart
    @if($enrollmentData && $enrollmentData->count() > 0)
    const enrollmentCtx = document.getElementById('enrollmentChart');
    if (enrollmentCtx) {
        new Chart(enrollmentCtx, {
            type: 'doughnut',
            data: {
                labels: {!! json_encode($enrollmentData->pluck('title')) !!},
                datasets: [{
                    data: {!! json_encode($enrollmentData->pluck('student_count')) !!},
                    backgroundColor: [
                        '#9144ff',
                        '#7c3aed',
                        '#10b981',
                        '#f59e0b',
                        '#ef4444',
                        '#3b82f6'
                    ],
                    borderWidth: 2,
                    borderColor: '#ffffff'
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: {
                        position: 'bottom',
                        labels: {
                            padding: 20,
                            usePointStyle: true
                        }
                    }
                }
            }
        });
    }
    @endif

    // Trend Chart
    @if($monthlyEnrollments && $monthlyEnrollments->count() > 0)
    const trendCtx = document.getElementById('trendChart');
    if (trendCtx) {
        new Chart(trendCtx, {
            type: 'line',
            data: {
                labels: {!! json_encode($monthlyEnrollments->pluck('month')) !!},
                datasets: [{
                    label: 'Enrollments',
                    data: {!! json_encode($monthlyEnrollments->pluck('enrollments')) !!},
                    borderColor: '#9144ff',
                    backgroundColor: 'rgba(145, 68, 255, 0.1)',
                    borderWidth: 3,
                    fill: true,
                    tension: 0.4
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: {
                        display: false
                    }
                },
                scales: {
                    y: {
                        beginAtZero: true,
                        grid: {
                            color: 'rgba(145, 68, 255, 0.1)'
                        }
                    },
                    x: {
                        grid: {
                            color: 'rgba(145, 68, 255, 0.1)'
                        }
                    }
                }
            }
        });
    }
    @endif
});
</script>
@endpush

@endsection
