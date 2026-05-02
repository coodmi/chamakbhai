@extends('frontend.master')

@section('title', 'Assignment Details')

@push('style')
    <style>
        :root {
            --primary: #9144ff;
            --primary-color: #9144ff;
            --primary-dark: #7c3aed;
            --primary-light: #a78bfa;
            --primary-bg: rgba(145, 68, 255, 0.05);
            --success: #10b981;
            --warning: #f59e0b;
            --danger: #ef4444;
            --info: #06b6d4;
            --text-primary: #1f2937;
            --text-secondary: #6b7280;
            --text-muted: #9ca3af;
            --bg-white: #ffffff;
            --bg-gray-50: #f9fafb;
            --bg-gray-100: #f3f4f6;
            --border: #e5e7eb;
            --border-light: #f3f4f6;
            --shadow-sm: 0 1px 2px 0 rgba(0, 0, 0, 0.05);
            --shadow: 0 1px 3px 0 rgba(0, 0, 0, 0.1), 0 1px 2px 0 rgba(0, 0, 0, 0.06);
            --shadow-md: 0 4px 6px -1px rgba(0, 0, 0, 0.1), 0 2px 4px -1px rgba(0, 0, 0, 0.06);
            --radius: 8px;
            --radius-lg: 12px;
        }

        * {
            box-sizing: border-box;
        }

        body {
            background: var(--bg-gray-50);
            font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, 'Helvetica Neue', Arial, sans-serif;
            line-height: 1.6;
            color: var(--text-primary);
        }

        .student-dashboard {
            background: var(--bg-gray-50);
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

        .custom-container {
            max-width: 1400px;
            margin: 0 auto;
            padding: 0 20px;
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

        /* Header - Match overall page design */
        .page-header {
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(15px);
            border: 1px solid rgba(145, 68, 255, 0.1);
            border-radius: var(--radius-lg);
            padding: 1.5rem;
            margin-bottom: 1.5rem;
            box-shadow: 0 4px 16px rgba(145, 68, 255, 0.08);
            position: relative;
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
        }

        .page-header > * {
            position: relative;
            z-index: 2;
        }

        .breadcrumb-nav {
            display: flex;
            align-items: center;
            gap: 0.5rem;
            font-size: 0.875rem;
            color: var(--primary-color);
            margin-bottom: 1rem;
        }

        .breadcrumb-nav a {
            color: var(--primary-color);
            text-decoration: none;
            font-weight: 500;
        }

        .breadcrumb-nav a:hover {
            color: #7c3aed;
            text-decoration: underline;
        }

        .breadcrumb-nav span {
            color: var(--primary-color);
            font-weight: 400;
        }

        .page-title {
            font-size: 1.875rem;
            font-weight: 700;
            color: var(--text-primary);
            margin: 0 0 0.5rem 0;
            line-height: 1.2;
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .page-title i {
            color: var(--primary-color);
            font-size: 1.5rem;
        }

        .page-meta {
            display: flex;
            align-items: center;
            gap: 1.5rem;
            flex-wrap: wrap;
        }

        .meta-item {
            display: flex;
            align-items: center;
            gap: 0.5rem;
            font-size: 0.875rem;
            color: var(--text-secondary);
        }

        .meta-item i {
            color: var(--primary-color);
            width: 16px;
            text-align: center;
        }

        .status-badge {
            padding: 0.25rem 0.75rem;
            border-radius: 9999px;
            font-size: 0.75rem;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 0.025em;
        }

        .status-submitted {
            background: rgba(16, 185, 129, 0.1);
            color: var(--success);
        }

        .status-pending {
            background: rgba(245, 158, 11, 0.1);
            color: var(--warning);
        }



        /* Layout */
        .main-content {
            display: grid;
            grid-template-columns: 1fr 320px;
            gap: 2rem;
            padding: 0;
        }

        @media (max-width: 992px) {
            .main-content {
                grid-template-columns: 1fr;
                gap: 1.5rem;
            }
        }

        /* Content Cards */
        .content-card {
            background: var(--bg-white);
            border: 1px solid var(--border);
            border-radius: var(--radius-lg);
            overflow: hidden;
            margin-bottom: 1.5rem;
        }

        .card-header {
            padding: 1.25rem 1.5rem;
            border-bottom: 1px solid var(--border-light);
            background: var(--bg-gray-50);
        }

        .card-title {
            font-size: 1.125rem;
            font-weight: 600;
            color: var(--text-primary);
            margin: 0;
            display: flex;
            align-items: center;
            gap: 0.75rem;
        }

        .card-title i {
            color: var(--primary-color);
            font-size: 1rem;
        }

        .card-content {
            padding: 1.5rem;
        }

        /* Assignment Content */
        .assignment-text {
            font-size: 1rem;
            line-height: 1.7;
            color: var(--text-secondary);
        }

        .assignment-text p {
            margin-bottom: 1rem;
        }

        .assignment-text p:last-child {
            margin-bottom: 0;
        }

        /* File Downloads */
        .file-list {
            display: grid;
            gap: 0.75rem;
        }

        .file-item {
            display: flex;
            align-items: center;
            gap: 1rem;
            padding: 1rem;
            background: var(--bg-gray-50);
            border: 1px solid var(--border-light);
            border-radius: var(--radius);
            text-decoration: none;
            color: var(--text-primary);
        }

        .file-item:hover {
            background: var(--primary-bg);
            border-color: var(--primary-color);
            text-decoration: none;
            color: var(--text-primary);
        }

        .file-icon {
            width: 40px;
            height: 40px;
            background: var(--primary-color);
            color: white;
            border-radius: var(--radius);
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.125rem;
            flex-shrink: 0;
        }

        .file-info h4 {
            font-size: 0.875rem;
            font-weight: 600;
            margin: 0 0 0.25rem 0;
            color: var(--text-primary);
        }

        .file-info p {
            font-size: 0.75rem;
            color: var(--text-muted);
            margin: 0;
        }

        /* Assignment Details - Horizontal Layout */
        .assignment-details-horizontal {
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(15px);
            border: 1px solid rgba(145, 68, 255, 0.1);
            border-radius: 16px;
            padding: 24px;
            margin-bottom: 24px;
            box-shadow: 0 4px 16px rgba(145, 68, 255, 0.08);
        }

        .details-grid-horizontal {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 20px;
            align-items: center;
        }

        .detail-item-horizontal {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 12px 16px;
            background: rgba(145, 68, 255, 0.05);
            border-radius: 12px;
            border: 1px solid rgba(145, 68, 255, 0.1);
        }

        .detail-icon-horizontal {
            width: 40px;
            height: 40px;
            border-radius: 10px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.1rem;
            color: white;
            flex-shrink: 0;
        }

        .detail-content-horizontal {
            flex: 1;
        }

        .detail-label-horizontal {
            font-size: 0.75rem;
            font-weight: 500;
            color: var(--text-muted);
            text-transform: uppercase;
            letter-spacing: 0.025em;
            margin-bottom: 2px;
        }

        .detail-value-horizontal {
            font-size: 0.875rem;
            font-weight: 600;
            color: var(--text-primary);
        }

        /* Discussion Card - Match Assignment Overview Style */
        .messenger-container {
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(15px);
            border: 1px solid rgba(145, 68, 255, 0.1);
            border-radius: var(--radius-lg);
            overflow: hidden;
            margin-bottom: 1.5rem;
            box-shadow: 0 4px 16px rgba(145, 68, 255, 0.08);
            position: relative;
        }

        .messenger-container::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: linear-gradient(135deg, rgba(145, 68, 255, 0.01) 0%, rgba(145, 68, 255, 0.02) 100%);
            pointer-events: none;
        }

        .messenger-container > * {
            position: relative;
            z-index: 2;
        }

        .messenger-header {
            padding: 1.25rem 1.5rem;
            border-bottom: 1px solid rgba(0, 0, 0, 0.08);
            background: rgba(255, 255, 255, 0.98);
            backdrop-filter: blur(15px);
            border-top: 3px solid var(--primary-color);
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.04);
        }

        .messenger-header h3 {
            font-size: 1.125rem;
            font-weight: 600;
            color: var(--text-primary);
            margin: 0;
            display: flex;
            align-items: center;
            gap: 0.75rem;
        }

        .messenger-header h3 i {
            color: var(--primary-color);
            font-size: 1rem;
        }

        .messenger-body {
            height: 400px;
            overflow-y: auto;
            padding: 16px;
            background: #f8f9fa;
        }

        .message-group {
            margin-bottom: 16px;
        }

        .message-item {
            display: flex;
            margin-bottom: 4px;
            align-items: flex-end;
        }

        .message-item.my-message {
            justify-content: flex-end;
        }

        .message-item.other-message {
            justify-content: flex-start;
        }

        .message-avatar {
            width: 28px;
            height: 28px;
            border-radius: 50%;
            object-fit: cover;
            margin: 0 8px;
            flex-shrink: 0;
        }

        .message-bubble {
            max-width: 60%;
            padding: 8px 12px;
            border-radius: 18px;
            font-size: 0.875rem;
            line-height: 1.4;
            position: relative;
            word-wrap: break-word;
        }

        .message-item.my-message .message-bubble {
            background: linear-gradient(135deg, var(--primary-color) 0%, var(--primary-dark) 100%);
            color: white;
            border-radius: 18px 18px 4px 18px;
            box-shadow: 0 1px 2px rgba(145, 68, 255, 0.3);
        }

        .message-item.other-message .message-bubble {
            background: #f1f1f1;
            color: #333;
            border-radius: 18px 18px 18px 4px;
            box-shadow: 0 1px 2px rgba(0, 0, 0, 0.1);
        }

        .message-item.trainer-message .message-bubble,
        .trainer-bubble {
            background: #f1f1f1;
            color: #333;
            border-radius: 18px 18px 18px 4px;
            box-shadow: 0 1px 2px rgba(0, 0, 0, 0.1);
        }

        .trainer-badge {
            background: #10b981;
            color: white;
            padding: 2px 8px;
            border-radius: 12px;
            font-size: 0.75rem;
            font-weight: 500;
            margin-left: 8px;
        }

        .message-time {
            font-size: 11px;
            color: #999;
            margin-top: 2px;
            opacity: 0.8;
        }

        .message-sender {
            font-size: 0.8rem;
            font-weight: 600;
            margin-bottom: 4px;
            color: var(--text-secondary);
            display: flex;
            align-items: center;
        }

        .message-sender {
            font-size: 0.75rem;
            color: var(--text-muted);
            margin-bottom: 4px;
            padding: 0 12px;
        }

        .message-item.my-message .message-sender {
            text-align: right;
        }



        .messenger-footer {
            padding: 16px;
            border-top: 1px solid var(--border-light);
            background: var(--bg-white);
        }

        .messenger-input {
            display: flex;
            align-items: center;
            gap: 12px;
            background: #f0f2f5;
            border-radius: 20px;
            padding: 8px 16px;
        }

        .messenger-input input {
            flex: 1;
            border: none;
            background: transparent;
            padding: 8px 0;
            font-size: 0.875rem;
            outline: none;
        }

        .messenger-input input::placeholder {
            color: #65676b;
        }

        .messenger-send-btn {
            width: 32px;
            height: 32px;
            border-radius: 50%;
            background: #9144ff;
            border: none;
            color: white;
            display: flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            transition: all 0.2s ease;
        }

        .messenger-send-btn:hover {
            background: #7c3aed;
            transform: scale(1.05);
        }

        .messenger-send-btn:disabled {
            background: #bbb;
            cursor: not-allowed;
            transform: none;
        }

        .discussion-form {
            border-top: 1px solid var(--border-light);
            padding-top: 1.5rem;
            margin-top: 2rem;
            background: var(--bg-white);
            border-radius: var(--radius);
            padding: 1.5rem;
            box-shadow: var(--shadow-sm);
        }

        .discussion-input {
            display: flex;
            gap: 0.75rem;
            align-items: flex-end;
        }

        .discussion-input input {
            flex: 1;
            padding: 0.75rem 1rem;
            border: 1px solid var(--border-light);
            border-radius: var(--radius);
            font-size: 0.875rem;
            background: var(--bg-white);
            transition: all 0.3s ease;
        }

        .discussion-input input:focus {
            outline: none;
            border-color: #9144ff;
            box-shadow: 0 0 0 3px rgba(145, 68, 255, 0.1);
        }

        .discussion-input .btn {
            padding: 0.75rem 1.5rem;
            background: linear-gradient(135deg, #9144ff, #7c3aed);
            border: none;
            color: white;
            border-radius: var(--radius);
            font-weight: 500;
            transition: all 0.3s ease;
        }

        .discussion-input .btn:hover {
            transform: translateY(-1px);
            box-shadow: 0 4px 12px rgba(145, 68, 255, 0.3);
        }

        .empty-state {
            text-align: center;
            padding: 3rem 1rem;
            color: var(--text-muted);
        }

        .empty-state i {
            font-size: 3rem;
            margin-bottom: 1rem;
            opacity: 0.5;
        }

        /* Sidebar */
        .sidebar {
            position: sticky;
            top: 2rem;
            height: fit-content;
        }

        .submission-card {
            background: var(--bg-white);
            border: 1px solid var(--border);
            border-radius: var(--radius-lg);
            overflow: hidden;
        }

        .submission-header {
            padding: 1.5rem;
            background: var(--bg-gray-50);
            border-bottom: 1px solid var(--border-light);
            text-align: center;
        }

        .submission-header h3 {
            font-size: 1.125rem;
            font-weight: 600;
            color: var(--text-primary);
            margin: 0 0 0.5rem 0;
        }

        .submission-header p {
            font-size: 0.875rem;
            color: var(--text-secondary);
            margin: 0;
            line-height: 1.5;
        }

        .submission-status-pending {
            background: rgba(245, 158, 11, 0.1);
            border-left: 4px solid var(--warning);
            padding: 1rem 1.25rem;
            margin: 1.5rem;
            border-radius: var(--radius);
        }

        .submission-status-submitted {
            background: rgba(16, 185, 129, 0.1);
            border-left: 4px solid var(--success);
            padding: 1rem 1.25rem;
            margin: 1.5rem;
            border-radius: var(--radius);
        }

        .status-content {
            display: flex;
            align-items: center;
            gap: 0.75rem;
        }

        .status-content i {
            font-size: 1.25rem;
        }

        .status-pending .status-content i {
            color: var(--warning);
        }

        .status-submitted .status-content i {
            color: var(--success);
        }



        .status-info h4 {
            font-size: 0.875rem;
            font-weight: 600;
            margin: 0 0 0.25rem 0;
        }

        .status-pending .status-info h4 {
            color: var(--warning);
        }

        .status-submitted .status-info h4 {
            color: var(--success);
        }



        .status-info p {
            font-size: 0.75rem;
            margin: 0;
            line-height: 1.4;
        }

        .status-pending .status-info p {
            color: #92400e;
        }

        .status-submitted .status-info p {
            color: #065f46;
        }



        .submission-status-graded {
            background: linear-gradient(135deg, rgba(145, 68, 255, 0.05), rgba(145, 68, 255, 0.02));
            border: 1px solid rgba(145, 68, 255, 0.2);
            border-radius: var(--radius-lg);
            padding: 1.5rem;
            margin-bottom: 1.5rem;
        }

        .submission-status-graded .status-content {
            display: flex;
            align-items: center;
            gap: 1rem;
        }

        .submission-status-graded i {
            font-size: 2rem;
            color: #9144ff;
        }

        .submission-content {
            padding: 1.5rem;
        }

        /* Upload Area */
        .upload-zone {
            border: 2px dashed var(--border);
            border-radius: var(--radius);
            padding: 2rem 1rem;
            text-align: center;
            background: var(--bg-gray-50);
            margin-bottom: 1rem;
            cursor: pointer;
            transition: all 0.3s ease;
        }

        .upload-zone.dragover {
            border-color: var(--primary-color);
            background: var(--primary-bg);
        }

        .upload-icon {
            font-size: 2.5rem;
            color: var(--primary-color);
            margin-bottom: 1rem;
        }

        .upload-title {
            font-size: 1rem;
            font-weight: 600;
            color: var(--text-primary);
            margin: 0 0 0.5rem 0;
        }

        .upload-text {
            font-size: 0.875rem;
            color: var(--text-secondary);
            margin: 0 0 1rem 0;
        }

        .file-input {
            margin-bottom: 0.5rem;
        }

        .upload-note {
            font-size: 0.75rem;
            color: var(--text-muted);
        }

        /* Submitted File */
        .submitted-file {
            background: rgba(16, 185, 129, 0.05);
            border: 1px solid rgba(16, 185, 129, 0.2);
            border-radius: var(--radius);
            padding: 1.5rem;
            text-align: center;
            margin-bottom: 1rem;
        }

        .submitted-icon {
            font-size: 2.5rem;
            color: var(--success);
            margin-bottom: 1rem;
        }

        .submitted-title {
            font-size: 1rem;
            font-weight: 600;
            color: var(--success);
            margin: 0 0 0.5rem 0;
        }

        .submitted-filename {
            font-size: 0.875rem;
            color: var(--text-secondary);
            margin: 0 0 1rem 0;
            word-break: break-word;
        }

        /* Grade Display Section */
        .grade-display-section {
            background: linear-gradient(135deg, rgba(145, 68, 255, 0.05), rgba(145, 68, 255, 0.02));
            border: 1px solid rgba(145, 68, 255, 0.2);
            border-radius: var(--radius-lg);
            padding: 1.5rem;
            margin-bottom: 1.5rem;
            backdrop-filter: blur(10px);
        }

        .grade-header {
            display: flex;
            align-items: center;
            gap: 0.75rem;
            margin-bottom: 1rem;
            padding-bottom: 0.75rem;
            border-bottom: 1px solid rgba(145, 68, 255, 0.1);
        }

        .grade-header i {
            font-size: 1.25rem;
            color: #9144ff;
        }

        .grade-header h4 {
            margin: 0;
            color: #9144ff;
            font-weight: 600;
        }

        .grade-content {
            display: flex;
            flex-direction: column;
            gap: 1rem;
        }

        .grade-score {
            display: flex;
            align-items: center;
            justify-content: space-between;
            background: rgba(255, 255, 255, 0.8);
            padding: 1rem;
            border-radius: 8px;
            border: 1px solid rgba(145, 68, 255, 0.1);
        }

        .score-display {
            display: flex;
            align-items: baseline;
            gap: 0.25rem;
        }

        .score-value {
            font-size: 2rem;
            font-weight: 700;
            color: #9144ff;
        }

        .score-total {
            font-size: 1.25rem;
            font-weight: 500;
            color: #6b7280;
        }

        .score-percentage {
            font-size: 1.125rem;
            font-weight: 600;
            color: #16a34a;
            background: rgba(34, 197, 94, 0.1);
            padding: 0.5rem 0.75rem;
            border-radius: 20px;
            border: 1px solid rgba(34, 197, 94, 0.2);
        }

        .grade-feedback {
            background: rgba(255, 255, 255, 0.8);
            padding: 1rem;
            border-radius: 8px;
            border: 1px solid rgba(145, 68, 255, 0.1);
        }

        .grade-feedback h5 {
            margin: 0 0 0.75rem 0;
            color: #374151;
            font-weight: 600;
            font-size: 0.875rem;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        .feedback-content {
            color: #4b5563;
            line-height: 1.6;
            font-size: 0.875rem;
        }

        .grade-meta {
            text-align: center;
            padding-top: 0.75rem;
            border-top: 1px solid rgba(145, 68, 255, 0.1);
        }

        .grade-meta i {
            margin-right: 0.25rem;
            color: #9144ff;
        }

        /* Graded Notice */
        .graded-notice {
            background: linear-gradient(135deg, rgba(107, 114, 128, 0.05), rgba(107, 114, 128, 0.02));
            border: 1px solid rgba(107, 114, 128, 0.2);
            border-radius: var(--radius-lg);
            padding: 1rem;
            margin-top: 1rem;
        }

        .notice-content {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 0.5rem;
            color: #6b7280;
            font-weight: 500;
            font-size: 0.875rem;
        }

        .notice-content i {
            color: #9ca3af;
            font-size: 1rem;
        }

        /* Assignment Details Section */
        .assignment-details-section {
            margin-top: 1.5rem;
            padding: 1.5rem;
            background: var(--bg-gray-50);
            border-radius: var(--radius-lg);
            border: 1px solid var(--border-light);
        }

        .details-title {
            font-size: 1.125rem;
            font-weight: 600;
            color: var(--text-primary);
            margin: 0 0 1.5rem 0;
            display: flex;
            align-items: center;
            gap: 0.75rem;
        }

        .details-title i {
            color: var(--primary-color);
            font-size: 1rem;
        }

        .details-grid {
            display: grid;
            gap: 1rem;
        }

        .detail-card {
            background: var(--bg-white);
            border: 1px solid var(--border);
            border-radius: var(--radius);
            padding: 1rem;
            display: flex;
            align-items: center;
            gap: 1rem;
            transition: all 0.2s ease;
        }

        .detail-card:hover {
            border-color: var(--primary-color);
            box-shadow: var(--shadow-sm);
        }

        .detail-icon {
            width: 40px;
            height: 40px;
            border-radius: var(--radius);
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.125rem;
            flex-shrink: 0;
            color: white;
        }

        .course-icon {
            background: linear-gradient(135deg, var(--primary-color), var(--primary-dark));
        }

        .status-icon {
            background: linear-gradient(135deg, var(--success), #059669);
        }

        .deadline-icon {
            background: linear-gradient(135deg, var(--danger), #dc2626);
        }

        .created-icon {
            background: linear-gradient(135deg, var(--info), #0891b2);
        }

        .detail-content {
            flex: 1;
            display: flex;
            flex-direction: column;
            gap: 0.25rem;
        }

        .detail-label {
            font-size: 0.75rem;
            font-weight: 500;
            color: var(--text-muted);
            text-transform: uppercase;
            letter-spacing: 0.025em;
        }

        .detail-value {
            font-size: 0.875rem;
            font-weight: 600;
            color: var(--text-primary);
        }

        .detail-card .status-badge {
            font-size: 0.75rem;
            padding: 0.25rem 0.5rem;
            border-radius: 4px;
            width: fit-content;
        }

        .detail-card .deadline-value {
            color: var(--danger);
        }

        /* Buttons */
        .btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 0.5rem;
            padding: 0.75rem 1.5rem;
            font-size: 0.875rem;
            font-weight: 500;
            border-radius: var(--radius);
            border: 1px solid transparent;
            text-decoration: none;
            cursor: pointer;
            transition: all 0.15s ease;
        }

        .btn-primary {
            background: var(--primary-color);
            color: white;
            border-color: var(--primary-color);
        }

        .btn-primary:hover {
            background: var(--primary-dark);
            border-color: var(--primary-dark);
            color: white;
            text-decoration: none;
        }

        .btn-outline {
            background: transparent;
            color: var(--primary-color);
            border-color: var(--primary-color);
        }

        .btn-outline:hover {
            background: var(--primary-color);
            color: white;
            text-decoration: none;
        }

        .btn-success {
            background: var(--success);
            color: white;
            border-color: var(--success);
            width: 100%;
        }

        .btn-success:hover {
            background: #059669;
            border-color: #059669;
            color: white;
        }

        .btn-danger {
            background: var(--danger);
            color: white;
            border-color: var(--danger);
            width: 100%;
        }

        .btn-danger:hover {
            background: #dc2626;
            border-color: #dc2626;
            color: white;
        }

        /* Alerts */
        .alert {
            padding: 1rem 1.25rem;
            border-radius: var(--radius);
            border: 1px solid transparent;
            margin-bottom: 1rem;
            display: flex;
            align-items: center;
            gap: 0.75rem;
            font-size: 0.875rem;
            transition: opacity 0.3s ease;
        }

        .alert-success {
            background: rgba(16, 185, 129, 0.1);
            border-color: rgba(16, 185, 129, 0.2);
            color: #065f46;
        }

        .alert-danger {
            background: rgba(239, 68, 68, 0.1);
            border-color: rgba(239, 68, 68, 0.2);
            color: #991b1b;
        }

        .alert-info {
            background: rgba(139, 92, 246, 0.1);
            border-color: rgba(139, 92, 246, 0.2);
            color: #5b21b6;
        }

        .alert-warning {
            background: rgba(245, 158, 11, 0.1);
            border-color: rgba(245, 158, 11, 0.2);
            color: #92400e;
        }

        .alert .btn-close {
            margin-left: auto;
            background: none;
            border: none;
            font-size: 1.125rem;
            cursor: pointer;
            opacity: 0.7;
            padding: 0;
            width: 20px;
            height: 20px;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .alert .btn-close:hover {
            opacity: 1;
        }

        /* Include sidebar styling from dashboard */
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
            background: #9144ff;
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
            color: #9144ff;
            text-decoration: none;
        }

        #sidebar .nav-link:hover i {
            color: #9144ff;
            transform: scale(1.1);
        }

        #sidebar .nav-link:hover::before {
            transform: scaleY(1);
        }

        #sidebar .nav-item.active .nav-link {
            background: rgba(145, 68, 255, 0.12);
            color: #9144ff;
            font-weight: 600;
        }

        #sidebar .nav-item.active .nav-link i {
            color: #9144ff;
        }

        #sidebar .nav-item.active .nav-link::before {
            transform: scaleY(1);
        }

        /* Responsive */
        @media (max-width: 992px) {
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

            .main-content {
                grid-template-columns: 1fr;
                gap: 1.5rem;
            }
        }

        @media (max-width: 768px) {
            .custom-container {
                padding: 0 15px;
            }

            .page-header {
                padding: 1rem 0;
            }

            .page-title {
                font-size: 1.5rem;
            }

            .page-meta {
                flex-direction: column;
                align-items: flex-start;
                gap: 0.75rem;
            }

            .card-content,
            .submission-content {
                padding: 1rem;
            }

            .sidebar {
                position: static;
                top: auto;
                margin-top: 1rem;
            }

            .details-grid {
                grid-template-columns: 1fr;
            }

            /* Mobile styles for new layout */
            .details-grid-horizontal {
                grid-template-columns: 1fr;
                gap: 12px;
            }

            .detail-item-horizontal {
                padding: 10px 12px;
            }

            .detail-icon-horizontal {
                width: 32px;
                height: 32px;
                font-size: 0.9rem;
            }

            .messenger-body {
                height: 300px;
            }

            .message-bubble {
                max-width: 75%;
                font-size: 0.8rem;
                padding: 6px 10px;
            }

            .message-avatar {
                width: 24px;
                height: 24px;
                margin: 0 6px;
            }

            .grade-score {
                flex-direction: column;
                align-items: center;
                gap: 0.75rem;
                text-align: center;
            }

            .score-display {
                justify-content: center;
            }

            .score-value {
                font-size: 1.5rem;
            }

            .score-total {
                font-size: 1rem;
            }

            .score-percentage {
                font-size: 1rem;
            }
        }

        @media (max-width: 576px) {
            .card-header,
            .card-content,
            .submission-content {
                padding: 1rem;
            }

            .detail-card {
                padding: 0.75rem;
            }

            .detail-icon {
                width: 32px;
                height: 32px;
                font-size: 1rem;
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
                    <!-- Alerts Section -->
                    @if(session('success'))
                        <div class="alert alert-success">
                            <i class="fas fa-check-circle"></i>
                            <span>{{ session('success') }}</span>
                            <button type="button" class="btn-close" data-bs-dismiss="alert">&times;</button>
                        </div>
                    @endif

                    @if(session('error'))
                        <div class="alert alert-danger">
                            <i class="fas fa-exclamation-triangle"></i>
                            <span>{{ session('error') }}</span>
                            <button type="button" class="btn-close" data-bs-dismiss="alert">&times;</button>
                        </div>
                    @endif

                    @if(session('submit'))
                        <div class="alert alert-info">
                            <i class="fas fa-info-circle"></i>
                            <span>{{ session('submit') }}</span>
                            <button type="button" class="btn-close" data-bs-dismiss="alert">&times;</button>
                        </div>
                    @endif

                    @if(session('feedback'))
                        <div class="alert alert-success">
                            <i class="fas fa-check-circle"></i>
                            <span>{{ session('feedback') }}</span>
                            <button type="button" class="btn-close" data-bs-dismiss="alert">&times;</button>
                        </div>
                    @endif

                    @if(session('unsubmit'))
                        <div class="alert alert-warning">
                            <i class="fas fa-exclamation-triangle"></i>
                            <span>{{ session('unsubmit') }}</span>
                            <button type="button" class="btn-close" data-bs-dismiss="alert">&times;</button>
                        </div>
                    @endif

                    <!-- Page Header -->
                    <div class="page-header">
                        <div class="breadcrumb-nav">
                            <a href="{{ route('studentDashboard') }}">Dashboard</a>
                            <span>/</span>
                            <a href="{{ route('student.assignment') }}">Assignments</a>
                            <span>/</span>
                            <span>{{ $assignment->title }}</span>
                        </div>
                        <h1 class="page-title">
                            <i class="fas fa-file-alt"></i>
                            {{ $assignment->title }}
                        </h1>
                        <div class="page-meta">
                            <div class="meta-item">
                                <i class="fas fa-book"></i>
                                <span><strong>Course:</strong> {{ $assignment->course->title ?? 'N/A' }}</span>
                            </div>
                        </div>
                    </div>

                    <!-- Assignment Details - Horizontal Layout -->
                    <div class="assignment-details-horizontal">
                        <div class="details-grid-horizontal">
                            <div class="detail-item-horizontal">
                                @php
                                    $isGraded = $gradeFeedback && $gradeFeedback->mark !== null;
                                    $isSubmitted = $answer->count();

                                    if ($isGraded) {
                                        $statusText = 'Graded';
                                        $statusIcon = 'star';
                                        $statusColor1 = '#9144ff';
                                        $statusColor2 = '#7c3aed';
                                    } elseif ($isSubmitted) {
                                        $statusText = 'Submitted';
                                        $statusIcon = 'check-circle';
                                        $statusColor1 = '#10b981';
                                        $statusColor2 = '#059669';
                                    } else {
                                        $statusText = 'Not Submitted';
                                        $statusIcon = 'clock';
                                        $statusColor1 = '#9144ff';
                                        $statusColor2 = '#7c3aed';
                                    }
                                @endphp
                                <div class="detail-icon-horizontal" style="background: linear-gradient(135deg, {{ $statusColor1 }}, {{ $statusColor2 }});">
                                    <i class="fas fa-{{ $statusIcon }}"></i>
                                </div>
                                <div class="detail-content-horizontal">
                                    <div class="detail-label-horizontal">Status</div>
                                    <div class="detail-value-horizontal">{{ $statusText }}</div>
                                </div>
                            </div>

                            <div class="detail-item-horizontal">
                                <div class="detail-icon-horizontal" style="background: linear-gradient(135deg, #ef4444, #dc2626);">
                                    <i class="fas fa-calendar-alt"></i>
                                </div>
                                <div class="detail-content-horizontal">
                                    <div class="detail-label-horizontal">Deadline</div>
                                    <div class="detail-value-horizontal">{{ \Carbon\Carbon::parse($assignment->deadline)->format('M d, Y') }}</div>
                                </div>
                            </div>

                            @if($assignment->created_at)
                            <div class="detail-item-horizontal">
                                <div class="detail-icon-horizontal" style="background: linear-gradient(135deg, #3b82f6, #2563eb);">
                                    <i class="fas fa-plus-circle"></i>
                                </div>
                                <div class="detail-content-horizontal">
                                    <div class="detail-label-horizontal">Created</div>
                                    <div class="detail-value-horizontal">{{ \Carbon\Carbon::parse($assignment->created_at)->format('M d, Y') }}</div>
                                </div>
                            </div>
                            @endif
                        </div>
                    </div>

                    <div class="main-content">
                        <!-- Content Section -->
                        <div class="content-section">
                            <!-- Assignment Overview -->
                            @if($assignment->description)
                                <div class="content-card">
                                    <div class="card-header">
                                        <h2 class="card-title">
                                            <i class="fas fa-info-circle"></i>
                                            Assignment Overview
                                        </h2>
                                    </div>
                                    <div class="card-content">
                                        <div class="assignment-text">
                                            {{ $assignment->description }}
                                        </div>
                                    </div>
                                </div>
                            @endif

                            <!-- Instructions -->
                            <div class="content-card">
                                <div class="card-header">
                                    <h2 class="card-title">
                                        <i class="fas fa-tasks"></i>
                                        Instructions
                                    </h2>
                                </div>
                                <div class="card-content">
                                    <div class="assignment-text">
                                        {!! nl2br(e($assignment->content)) !!}
                                    </div>
                                </div>
                            </div>

                            <!-- Resources -->
                            @if($assignment->file || $assignment->file_1 || $assignment->file_2)
                                <div class="content-card">
                                    <div class="card-header">
                                        <h2 class="card-title">
                                            <i class="fas fa-download"></i>
                                            Resources
                                        </h2>
                                    </div>
                                    <div class="card-content">
                                        <div class="file-list">
                                            @if($assignment->file)
                                                @php $fileName_0 = basename($assignment->file); @endphp
                                                <a href="{{ $assignment->file }}" download class="file-item">
                                                    <div class="file-icon">
                                                        <i class="fas fa-file-alt"></i>
                                                    </div>
                                                    <div class="file-info">
                                                        <h4>{{ $fileName_0 }}</h4>
                                                        <p>Click to download</p>
                                                    </div>
                                                </a>
                                            @endif
                                            @if($assignment->file_1)
                                                @php $fileName_1 = basename($assignment->file_1); @endphp
                                                <a href="{{ $assignment->file_1 }}" download class="file-item">
                                                    <div class="file-icon">
                                                        <i class="fas fa-file-alt"></i>
                                                    </div>
                                                    <div class="file-info">
                                                        <h4>{{ $fileName_1 }}</h4>
                                                        <p>Click to download</p>
                                                    </div>
                                                </a>
                                            @endif
                                            @if($assignment->file_2)
                                                @php $fileName_2 = basename($assignment->file_2); @endphp
                                                <a href="{{ $assignment->file_2 }}" download class="file-item">
                                                    <div class="file-icon">
                                                        <i class="fas fa-file-alt"></i>
                                                    </div>
                                                    <div class="file-info">
                                                        <h4>{{ $fileName_2 }}</h4>
                                                        <p>Click to download</p>
                                                    </div>
                                                </a>
                                            @endif
                                        </div>
                                    </div>
                                </div>
                            @endif

                            <!-- Discussion - Facebook Messenger Style -->
                            <div class="messenger-container">
                                <div class="messenger-header">
                                    <h3 class="card-title">
                                        <i class="fas fa-comments"></i>
                                        Discussion
                                    </h3>
                                </div>

                                <div class="messenger-body" id="messagesContainer">
                                    @if(isset($feedbacks) && $feedbacks->count())
                                        @foreach($feedbacks->where('message_type', 'discussion') as $feedback)
                                            @php
                                                $isMyMessage = $feedback->sender_type === 'student' && $feedback->student_id == Auth::guard('student')->id();
                                                $isTrainerMessage = $feedback->sender_type === 'trainer';
                                                $senderName = $isMyMessage ? 'You' : $feedback->sender_name;
                                                $senderAvatar = $isMyMessage ? (Auth::guard('student')->user()->avatar ?? asset('frontend/assets/images/default-avatar.png')) : $feedback->sender_avatar;
                                            @endphp

                                            <div class="message-item {{ $isMyMessage ? 'my-message' : ($isTrainerMessage ? 'trainer-message' : 'other-message') }}" data-message-id="{{ $feedback->id }}">
                                                @if(!$isMyMessage)
                                                    <img src="{{ $senderAvatar }}" class="message-avatar" alt="{{ $senderName }}">
                                                @endif
                                                <div class="message-bubble {{ $isTrainerMessage ? 'trainer-bubble' : '' }}">
                                                    {{ $feedback->feedback }}
                                                    <div class="message-time">
                                                        {{ $feedback->created_at->format('M j, Y g:i A') }}
                                                    </div>
                                                </div>
                                                @if($isMyMessage)
                                                    <img src="{{ $senderAvatar }}" class="message-avatar" alt="You">
                                                @endif
                                            </div>
                                        @endforeach
                                    @else
                                        <div class="empty-state" style="padding: 40px 20px; text-align: center;">
                                            <i class="fas fa-comments" style="font-size: 2rem; color: #9144ff; margin-bottom: 12px;"></i>
                                            <p style="color: var(--text-muted); margin: 0;">No messages yet. Start the conversation!</p>
                                        </div>
                                    @endif
                                </div>

                                <div class="messenger-footer">
                                    <form id="messageForm" data-assignment-id="{{ $assignment->id }}">
                                        @csrf
                                        <div class="messenger-input">
                                            <input type="text"
                                                   name="feedback"
                                                   placeholder="Type a message..."
                                                   id="messageInput"
                                                   autocomplete="off">

                                            <button type="button" class="messenger-send-btn" id="sendBtn">
                                                <i class="fas fa-paper-plane"></i>
                                            </button>
                                        </div>
                                        <div id="messageError" class="alert alert-danger mt-2" style="display: none; margin-top: 8px; padding: 8px 12px; font-size: 0.75rem;">
                                            <i class="fas fa-exclamation-circle"></i> <span id="errorText"></span>
                                        </div>
                                    </form>
                                </div>
                            </div>
                        </div>

                        <!-- Sidebar -->
                        <div class="sidebar">
                            <div class="submission-card">
                                <div class="submission-header">
                                    <h3>Assignment Submission</h3>
                                    <p>Submit your completed assignment here</p>
                                </div>

                                @if($answer->count())
                                    @if(!$gradeFeedback || $gradeFeedback->mark === null)
                                        <div class="status-submitted">
                                            <div class="status-content">
                                                <i class="fas fa-check-circle"></i>
                                                <div class="status-info">
                                                    <h4>Successfully Submitted</h4>
                                                    <p>Your assignment has been submitted and is being reviewed</p>
                                                </div>
                                            </div>
                                        </div>
                                    @endif
                                @else
                                    <div class="submission-status-pending">
                                        <div class="status-content">
                                            <i class="fas fa-clock"></i>
                                            <div class="status-info">
                                                <h4>Submission Required</h4>
                                                <p>Please submit your assignment before the deadline</p>
                                            </div>
                                        </div>
                                    </div>
                                @endif

                                <div class="submission-content">
                                    @error('answer')
                                    <div class="alert alert-danger">
                                        <i class="fas fa-exclamation-circle"></i>{{ $message }}
                                    </div>
                                    @enderror

                                    @if(!$answer->count())
                                        <!-- Upload Form -->
                                        <form action="{{ route('assignment.submit', $assignment->id) }}" method="POST" enctype="multipart/form-data">
                                            @csrf
                                            <div class="upload-zone" id="uploadArea">
                                                <div class="upload-icon">
                                                    <i class="fas fa-cloud-upload-alt"></i>
                                                </div>
                                                <h4 class="upload-title">Upload Assignment</h4>
                                                <p class="upload-text">Drag and drop your file here or click to browse</p>
                                                <input type="file" name="answer" value="{{ old('answer') }}"
                                                       class="file-input @error('answer') is-invalid @enderror"
                                                       id="answer" accept=".pdf,.doc,.docx,.txt,.zip,.rar" style="display: none;">
                                                <p class="upload-note">Supported: PDF, DOC, DOCX, TXT, ZIP, RAR (Max: 10MB)</p>
                                            </div>
                                            <button type="submit" class="btn btn-success">
                                                <i class="fas fa-upload"></i>
                                                Submit Assignment
                                            </button>
                                        </form>
                                    @else
                                        <!-- Submitted File -->
                                        <div class="submitted-file">
                                            @php
                                                $filePath = $answer->first()->answer;

                                                // Handle both full URLs and filenames
                                                if (filter_var($filePath, FILTER_VALIDATE_URL)) {
                                                    // It's a full URL, extract filename
                                                    $fileName = basename(parse_url($filePath, PHP_URL_PATH));
                                                    $fileUrl = $filePath;
                                                } else {
                                                    // It's just a filename
                                                    $fileName = $filePath;
                                                    $fileUrl = asset('images/assignment/submits/' . $fileName);
                                                }

                                                $fileExtension = strtolower(pathinfo($fileName, PATHINFO_EXTENSION));
                                                $fileNameWithoutExt = pathinfo($fileName, PATHINFO_FILENAME);

                                                // Determine file type and icon
                                                $fileIcon = 'fas fa-file-check';
                                                $fileTypeLabel = 'File';

                                                switch($fileExtension) {
                                                    case 'pdf':
                                                        $fileIcon = 'fas fa-file-pdf';
                                                        $fileTypeLabel = 'PDF Document';
                                                        break;
                                                    case 'doc':
                                                    case 'docx':
                                                        $fileIcon = 'fas fa-file-word';
                                                        $fileTypeLabel = 'Word Document';
                                                        break;
                                                    case 'xls':
                                                    case 'xlsx':
                                                        $fileIcon = 'fas fa-file-excel';
                                                        $fileTypeLabel = 'Excel Spreadsheet';
                                                        break;
                                                    case 'ppt':
                                                    case 'pptx':
                                                        $fileIcon = 'fas fa-file-powerpoint';
                                                        $fileTypeLabel = 'PowerPoint Presentation';
                                                        break;
                                                    case 'txt':
                                                        $fileIcon = 'fas fa-file-alt';
                                                        $fileTypeLabel = 'Text File';
                                                        break;
                                                    case 'jpg':
                                                    case 'jpeg':
                                                    case 'png':
                                                    case 'gif':
                                                    case 'bmp':
                                                        $fileIcon = 'fas fa-file-image';
                                                        $fileTypeLabel = 'Image File';
                                                        break;
                                                    case 'zip':
                                                    case 'rar':
                                                    case '7z':
                                                        $fileIcon = 'fas fa-file-archive';
                                                        $fileTypeLabel = 'Archive File';
                                                        break;
                                                    default:
                                                        $fileIcon = 'fas fa-file-check';
                                                        $fileTypeLabel = strtoupper($fileExtension) . ' File';
                                                }
                                            @endphp
                                            <div class="submitted-icon">
                                                <i class="{{ $fileIcon }}"></i>
                                            </div>
                                            <h4 class="submitted-title">{{ $fileTypeLabel }} Submitted</h4>
                                            <p class="submitted-filename">{{ $fileNameWithoutExt }}.{{ $fileExtension }}</p>
                                            <a href="{{ $fileUrl }}" download class="btn btn-outline">
                                                <i class="fas fa-download"></i>
                                                Download File
                                            </a>
                                        </div>

                                        <!-- Grade Display Section -->
                                        @if($gradeFeedback && $gradeFeedback->mark !== null)
                                            <div class="grade-display-section">
                                                <div class="grade-header">
                                                    <i class="fas fa-star"></i>
                                                    <h4>Assignment Grade</h4>
                                                </div>
                                                <div class="grade-content">
                                                    <div class="grade-score">
                                                        <div class="score-display">
                                                            <span class="score-value">{{ $gradeFeedback->mark }}</span>
                                                            <span class="score-total">/ {{ $assignment->mark }}</span>
                                                        </div>
                                                        <div class="score-percentage">
                                                            {{ round(($gradeFeedback->mark / $assignment->mark) * 100, 1) }}%
                                                        </div>
                                                    </div>
                                                    @if($gradeFeedback->feedback)
                                                        <div class="grade-feedback">
                                                            <h5>Trainer Feedback:</h5>
                                                            <div class="feedback-content">
                                                                {!! nl2br(e($gradeFeedback->feedback)) !!}
                                                            </div>
                                                        </div>
                                                    @endif
                                                    <div class="grade-meta">
                                                        <small class="text-muted">
                                                            <i class="fas fa-clock"></i>
                                                            Graded on {{ $gradeFeedback->created_at->format('M j, Y g:i A') }}
                                                        </small>
                                                    </div>
                                                </div>
                                            </div>
                                        @endif

                                        @if(!$gradeFeedback || $gradeFeedback->mark === null)
                                            <form action="{{ route('assignment.unsubmit', $assignment->id) }}" method="POST">
                                                @csrf
                                                <button type="submit" class="btn btn-danger"
                                                        onclick="return confirm('Are you sure you want to unsubmit this assignment?')">
                                                    <i class="fas fa-times"></i>
                                                    Unsubmit Assignment
                                                </button>
                                            </form>
                                        @else
                                            <div class="graded-notice">
                                                <div class="notice-content">
                                                    <i class="fas fa-lock"></i>
                                                    <span>This assignment has been graded and cannot be unsubmitted.</span>
                                                </div>
                                            </div>
                                        @endif
                                    @endif
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
        document.addEventListener('DOMContentLoaded', function() {
            // Auto-hide alerts
            const alerts = document.querySelectorAll('.alert');
            alerts.forEach(alert => {
                setTimeout(() => {
                    if (alert.querySelector('.btn-close')) {
                        alert.style.opacity = '0';
                        setTimeout(() => alert.remove(), 300);
                    }
                }, 5000);
            });

            // Alert close buttons
            document.querySelectorAll('.btn-close').forEach(button => {
                button.addEventListener('click', function() {
                    const alert = this.closest('.alert');
                    alert.style.opacity = '0';
                    setTimeout(() => alert.remove(), 300);
                });
            });

            // File upload drag and drop
            const uploadArea = document.getElementById('uploadArea');
            const fileInput = document.getElementById('answer');

            if (uploadArea && fileInput) {
                uploadArea.addEventListener('dragover', function(e) {
                    e.preventDefault();
                    uploadArea.classList.add('dragover');
                });

                uploadArea.addEventListener('dragleave', function(e) {
                    e.preventDefault();
                    uploadArea.classList.remove('dragover');
                });

                uploadArea.addEventListener('drop', function(e) {
                    e.preventDefault();
                    uploadArea.classList.remove('dragover');

                    const files = e.dataTransfer.files;
                    if (files.length > 0) {
                        fileInput.files = files;
                        updateUploadArea(files[0]);
                    }
                });

                uploadArea.addEventListener('click', function() {
                    fileInput.click();
                });

                fileInput.addEventListener('change', function(e) {
                    const file = e.target.files[0];
                    if (file) {
                        updateUploadArea(file);
                    }
                });

                function updateUploadArea(file) {
                    const fileName = file.name;
                    const fileSize = (file.size / 1024 / 1024).toFixed(2);

                    uploadArea.style.borderColor = 'var(--success)';
                    uploadArea.style.background = 'rgba(16, 185, 129, 0.05)';

                    uploadArea.innerHTML = `
                <div class="upload-icon" style="color: var(--success);">
                    <i class="fas fa-file-check"></i>
                </div>
                <h4 class="upload-title" style="color: var(--success);">File Selected</h4>
                <p class="upload-text" style="color: var(--text-primary); font-weight: 500;">${fileName}</p>
                <p class="upload-note">Size: ${fileSize} MB</p>
                <input type="file" name="answer" class="file-input d-none" id="answer">
            `;

                    const newFileInput = uploadArea.querySelector('input[type="file"]');
                    const dataTransfer = new DataTransfer();
                    dataTransfer.items.add(file);
                    newFileInput.files = dataTransfer.files;
                }
            }




        });

        // Initialize messaging system
        document.addEventListener('DOMContentLoaded', function() {
            // Initialize variables
            let lastMessageId = 0;

            // Get elements
            const form = document.getElementById('messageForm');
            const input = document.getElementById('messageInput');
            const button = document.getElementById('sendBtn');
            const container = document.getElementById('messagesContainer');

            if (!form || !input || !button || !container) {
                return;
            }

            const assignmentId = form.getAttribute('data-assignment-id');

            // Simple helper functions
            function showSuccess(message) {
                const alert = document.createElement('div');
                alert.style.cssText = 'position: fixed; top: 20px; right: 20px; background: #28a745; color: white; padding: 15px; border-radius: 5px; z-index: 9999;';
                alert.innerHTML = `✅ ${message}`;
                document.body.appendChild(alert);
                setTimeout(() => alert.remove(), 3000);
            }

            function showError(message) {
                const alert = document.createElement('div');
                alert.style.cssText = 'position: fixed; top: 20px; right: 20px; background: #dc3545; color: white; padding: 15px; border-radius: 5px; z-index: 9999;';
                alert.innerHTML = `❌ ${message}`;
                document.body.appendChild(alert);
                setTimeout(() => alert.remove(), 5000);
            }

            function scrollToBottom() {
                container.scrollTop = container.scrollHeight;
            }

            function addMessageToUI(messageData) {
                // Check if message already exists to avoid duplicates
                const existingMessage = container.querySelector(`[data-message-id="${messageData.id}"]`);
                if (existingMessage) {
                    return;
                }

                const isMyMessage = messageData.sender_type === 'student';

                const messageHtml = `
                    <div class="message-item ${isMyMessage ? 'my-message' : 'trainer-message'}" data-message-id="${messageData.id}">
                        ${!isMyMessage ? `<img src="${messageData.sender_avatar}" class="message-avatar" alt="${messageData.sender_name}">` : ''}
                        <div class="message-bubble ${!isMyMessage ? 'trainer-bubble' : ''}">
                            ${messageData.message}
                            <div class="message-time">${messageData.formatted_time}</div>
                        </div>
                        ${isMyMessage ? `<img src="${messageData.sender_avatar}" class="message-avatar" alt="You">` : ''}
                    </div>
                `;
                container.insertAdjacentHTML('beforeend', messageHtml);
                updateLastMessageTimestamp();
            }

            function updateLastMessageTimestamp() {
                // Remove existing timestamp if it exists
                const existingTimestamp = container.querySelector('.last-message-timestamp');
                if (existingTimestamp) {
                    existingTimestamp.remove();
                }

                // Find the last message and get its timestamp
                const messages = container.querySelectorAll('.message-item');

                // Only show timestamp if there are messages
                if (messages.length > 0) {
                    const lastMessage = messages[messages.length - 1];
                    const messageTimeElement = lastMessage.querySelector('.message-time');

                    if (messageTimeElement) {
                        let lastMessageTime = null;

                        // Get the actual message time text
                        const timestampText = `Last message ${messageTimeElement.textContent}`;

                        // Try to parse the date for relative time calculation
                        const timeText = messageTimeElement.textContent;
                        try {
                            // Parse the date format "M j, Y g:i A" (e.g., "Jul 29, 2025 2:30 PM")
                            const messageDate = new Date(timeText);
                            if (!isNaN(messageDate.getTime())) {
                                lastMessageTime = messageDate.getTime();
                            }
                        } catch (e) {
                            // If parsing fails, use current time as fallback
                            lastMessageTime = Date.now();
                        }

                        // Add new timestamp at the bottom of messages container
                        const timestampHtml = `
                            <div class="last-message-timestamp" style="text-align: center; color: #666; font-size: 0.8rem; margin-top: 10px; padding: 5px;" data-last-updated="${lastMessageTime || Date.now()}">
                                ${timestampText}
                            </div>
                        `;
                        container.insertAdjacentHTML('beforeend', timestampHtml);
                    }
                }
                // If no messages, don't show any timestamp
            }

            function updateRelativeTimestamps() {
                const timestampElement = container.querySelector('.last-message-timestamp');

                if (timestampElement && timestampElement.hasAttribute('data-last-updated')) {
                    const lastUpdated = parseInt(timestampElement.getAttribute('data-last-updated'));
                    const now = Date.now();
                    const diffInSeconds = Math.floor((now - lastUpdated) / 1000);

                    // Only update to relative time if the message was sent recently (within last hour)
                    // Otherwise keep the original formatted timestamp
                    if (diffInSeconds < 3600) { // Less than 1 hour
                        let timeText = 'just now';
                        if (diffInSeconds >= 60) {
                            const minutes = Math.floor(diffInSeconds / 60);
                            timeText = `${minutes} minute${minutes > 1 ? 's' : ''} ago`;
                        } else if (diffInSeconds >= 10) {
                            timeText = `${diffInSeconds} seconds ago`;
                        }

                        timestampElement.textContent = `Last message ${timeText}`;
                    }
                    // For older messages, keep the original formatted timestamp
                }
            }



        // Debug function to test basic connectivity
        async function testDebugRoute() {
            console.log('Testing debug route...');
            try {
                const csrfToken = document.querySelector('meta[name="csrf-token"]');
                const response = await fetch(`/debug-send-message/${assignmentId}`, {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': csrfToken.getAttribute('content'),
                        'Accept': 'application/json'
                    },
                    body: JSON.stringify({
                        feedback: 'Debug test message'
                    })
                });

                const data = await response.json();
                console.log('Debug route response:', data);
                showSuccess('Debug route working! Check console for details.');
            } catch (error) {
                console.error('Debug route error:', error);
                showError('Debug route failed: ' + error.message);
            }
        }

        // Handle form submission
        form.onsubmit = async function(e) {
            e.preventDefault();

            const message = input.value.trim();
            if (!message) {
                input.focus();
                return;
            }

            // Disable form while sending
            button.disabled = true;
            button.innerHTML = '<i class="fas fa-spinner fa-spin"></i>';
            input.disabled = true;

            try {
                const csrfToken = document.querySelector('meta[name="csrf-token"]');
                if (!csrfToken) {
                    throw new Error('CSRF token not found');
                }

                const response = await fetch(`/student-assignments-send-message/${assignmentId}`, {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': csrfToken.getAttribute('content'),
                        'Accept': 'application/json'
                    },
                    body: JSON.stringify({ feedback: message })
                });

                if (!response.ok) {
                    const errorText = await response.text();
                    throw new Error(`HTTP ${response.status}: ${errorText}`);
                }

                const data = await response.json();

                if (data.success) {
                    // Clear input
                    input.value = '';

                    // Add message to UI immediately
                    addMessageToUI(data.data);

                    // Update lastMessageId to prevent duplicate from loadNewMessages
                    lastMessageId = Math.max(lastMessageId, data.data.id);

                    // Show success notification
                    showSuccess('Message sent successfully!');

                    // Scroll to bottom
                    scrollToBottom();
                } else {
                    showError(data.message || 'Failed to send message');
                }
            } catch (error) {
                showError('Failed to send message: ' + error.message);
            } finally {
                // Re-enable form
                button.disabled = false;
                button.innerHTML = '<i class="fas fa-paper-plane"></i>';
                input.disabled = false;
                input.focus();
            }

            return false; // Prevent default form submission
        };

        // Handle Enter key press
        input.addEventListener('keypress', function(e) {
            if (e.key === 'Enter' && !e.shiftKey) {
                e.preventDefault();
                form.dispatchEvent(new Event('submit'));
            }
        });

        // Enable/disable send button based on input
        input.addEventListener('input', function() {
            button.disabled = this.value.trim() === '';
        });

        // Set initial button state
        button.disabled = input.value.trim() === '';

        // Handle send button click
        button.addEventListener('click', function(e) {
            e.preventDefault();
            form.dispatchEvent(new Event('submit'));
        });

            // Initialize message IDs from existing messages
            function initializeMessageIds() {
                const existingMessages = document.querySelectorAll('[data-message-id]');
                existingMessages.forEach(msg => {
                    const messageId = parseInt(msg.dataset.messageId);
                    if (messageId > lastMessageId) {
                        lastMessageId = messageId;
                    }
                });
            }

            // Message refresh functionality
            let refreshInterval = null;

            function startMessageRefresh() {
                if (refreshInterval) {
                    clearInterval(refreshInterval);
                }
                refreshInterval = setInterval(() => {
                    loadNewMessages();
                    updateRelativeTimestamps();
                }, 3000);
            }

            function stopMessageRefresh() {
                if (refreshInterval) {
                    clearInterval(refreshInterval);
                    refreshInterval = null;
                }
            }

            async function loadNewMessages() {
                try {
                    const response = await fetch(`/student-assignments-get-messages/${assignmentId}?last_id=${lastMessageId}`);
                    const data = await response.json();

                    if (data.success && data.messages && data.messages.length > 0) {
                        const wasAtBottom = container.scrollTop + container.clientHeight >= container.scrollHeight - 10;

                        data.messages.forEach(message => {
                            addMessageToUI(message);
                            lastMessageId = Math.max(lastMessageId, message.id);
                        });

                        // Auto-scroll to bottom if user was already at bottom
                        if (wasAtBottom) {
                            scrollToBottom();
                        } else {
                            // Show new message indicator
                            showNewMessageIndicator();
                        }
                    }
                } catch (error) {
                    // Silently handle errors to avoid console spam
                }
            }

            function showNewMessageIndicator() {
                // Remove existing indicator
                const existingIndicator = container.parentElement.querySelector('.new-message-indicator');
                if (existingIndicator) {
                    existingIndicator.remove();
                }

                const indicator = document.createElement('div');
                indicator.className = 'new-message-indicator';
                indicator.innerHTML = '<i class="fas fa-arrow-down"></i> New messages';
                indicator.style.cssText = `
                    position: absolute;
                    bottom: 80px;
                    right: 24px;
                    background: #9144ff;
                    color: white;
                    padding: 8px 16px;
                    border-radius: 20px;
                    cursor: pointer;
                    z-index: 10;
                    animation: fadeInUp 0.3s ease;
                    font-size: 0.85rem;
                    box-shadow: 0 4px 12px rgba(145, 68, 255, 0.3);
                `;

                indicator.addEventListener('click', function() {
                    scrollToBottom();
                    this.remove();
                });

                container.parentElement.style.position = 'relative';
                container.parentElement.appendChild(indicator);

                // Auto-remove after 5 seconds
                setTimeout(() => {
                    if (indicator.parentElement) {
                        indicator.remove();
                    }
                }, 5000);
            }

            // Initialize the system
            function initializeMessaging() {
                initializeMessageIds();
                updateLastMessageTimestamp(); // Add initial timestamp
                scrollToBottom();
                startMessageRefresh();

                // Focus on input removed to prevent auto-scroll to discussion section

                // Stop refreshing when page is hidden
                document.addEventListener('visibilitychange', function() {
                    if (document.hidden) {
                        stopMessageRefresh();
                    } else {
                        startMessageRefresh();
                    }
                });
            }

            // Initialize immediately since we're already in DOMContentLoaded
            initializeMessaging();
        });
    </script>
@endsection
