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

    /* Sidebar styling - Match profile page exactly */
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

    .main-content {
        background: transparent;
        padding: 0;
        margin: 0;
    }

    .page-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 30px;
        flex-wrap: wrap;
        gap: 20px;
    }

    .page-title {
        color: var(--text-primary);
        font-size: 28px;
        font-weight: 700;
        margin: 0;
        background: linear-gradient(135deg, var(--primary-color) 0%, var(--primary-dark) 100%);
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
        background-clip: text;
    }

    .profile-card {
        background: rgba(255, 255, 255, 0.95);
        backdrop-filter: blur(15px);
        border: 1px solid rgba(145, 68, 255, 0.1);
        border-radius: 16px;
        padding: 30px;
        box-shadow: 0 4px 16px rgba(145, 68, 255, 0.08);
        position: relative;
        overflow: hidden;
        margin-bottom: 20px;
    }

    .profile-card::before {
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

    .profile-card > * {
        position: relative;
        z-index: 2;
    }

    .btn-primary {
        background: linear-gradient(135deg, var(--primary-color) 0%, var(--primary-dark) 100%);
        border: none;
        padding: 12px 24px;
        border-radius: 10px;
        font-weight: 600;
        color: white;
        text-decoration: none;
        display: inline-flex;
        align-items: center;
        gap: 8px;
        transition: all 0.3s ease;
        box-shadow: 0 4px 12px rgba(145, 68, 255, 0.3);
    }

    .btn-primary:hover {
        transform: translateY(-2px);
        box-shadow: 0 6px 20px rgba(145, 68, 255, 0.4);
        color: white;
        text-decoration: none;
    }

    .btn-secondary {
        background: #6c757d;
        border: none;
        padding: 12px 24px;
        border-radius: 10px;
        font-weight: 600;
        color: white;
        text-decoration: none;
        display: inline-flex;
        align-items: center;
        gap: 8px;
        transition: all 0.3s ease;
    }

    .btn-secondary:hover {
        background: #5a6268;
        color: white;
        text-decoration: none;
    }

    .empty-state {
        text-align: center;
        padding: 60px 20px;
    }

    .empty-state i {
        font-size: 4rem;
        color: var(--text-muted);
        margin-bottom: 20px;
    }

    .empty-state h5 {
        color: var(--text-secondary);
        font-size: 1.5rem;
        margin-bottom: 10px;
    }

    .empty-state p {
        color: var(--text-muted);
        margin-bottom: 30px;
    }

    .table {
        background: white;
        border-radius: 12px;
        overflow: hidden;
        box-shadow: 0 2px 8px rgba(0, 0, 0, 0.05);
    }

    .table th {
        background: var(--primary-light);
        color: var(--primary-color);
        font-weight: 600;
        border: none;
        padding: 15px;
    }

    .table td {
        padding: 15px;
        border-color: #f1f5f9;
        vertical-align: middle;
    }

    .badge {
        padding: 6px 12px;
        border-radius: 6px;
        font-weight: 500;
        font-size: 0.75rem;
    }

    .alert {
        border: none;
        border-radius: 12px;
        padding: 16px 20px;
        margin-bottom: 20px;
    }

    .alert-success {
        background: rgba(16, 185, 129, 0.1);
        color: var(--success-color);
    }

    .alert-danger {
        background: rgba(239, 68, 68, 0.1);
        color: var(--danger-color);
    }

    /* Responsive Design */
    @media (max-width: 768px) {
        .trainer-dashboard {
            padding: 10px 0;
        }

        .custom-container {
            padding: 0 15px;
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
            width: 280px !important;
            height: 100vh !important;
            z-index: 1050;
            transition: left 0.3s ease;
            border-radius: 0 !important;
            padding-top: 60px !important;
            margin-bottom: 0 !important;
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
</style>
