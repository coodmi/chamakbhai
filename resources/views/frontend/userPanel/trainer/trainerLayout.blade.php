@extends('frontend.master')

@section('title')
    @yield('title', 'Trainer Dashboard')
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

    .trainer-dashboard {
        background: var(--bg-light);
        min-height: 100vh;
        padding: 20px 0;
    }

    .trainer-layout-content {
        padding: 0;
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
        position: relative;
        z-index: 2;
        padding: 0 15px;
        flex-direction: column;
        gap: 8px;
    }

    #sidebar .nav-item {
        margin: 0;
        border-radius: 12px;
        overflow: hidden;
        transition: all 0.3s ease;
    }

    #sidebar .nav-item:hover {
        transform: translateY(-2px);
        box-shadow: 0 4px 12px rgba(145, 68, 255, 0.15);
    }

    #sidebar .nav-link {
        color: var(--text-secondary) !important;
        padding: 12px 16px !important;
        border-radius: 12px !important;
        font-weight: 500 !important;
        font-size: 14px !important;
        display: flex !important;
        align-items: center !important;
        gap: 12px !important;
        transition: all 0.3s ease !important;
        background: transparent !important;
        border: 1px solid transparent !important;
        text-decoration: none !important;
        position: relative;
        overflow: hidden;
    }

    #sidebar .nav-link::before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        bottom: 0;
        background: linear-gradient(135deg, rgba(145, 68, 255, 0.05) 0%, rgba(145, 68, 255, 0.02) 100%);
        opacity: 0;
        transition: opacity 0.3s ease;
        pointer-events: none;
    }

    #sidebar .nav-link:hover::before {
        opacity: 1;
    }

    #sidebar .nav-link:hover {
        color: var(--primary-color) !important;
        background: rgba(145, 68, 255, 0.08) !important;
        border-color: rgba(145, 68, 255, 0.2) !important;
        transform: translateX(4px);
    }

    #sidebar .nav-item.active .nav-link {
        color: var(--primary-color) !important;
        background: rgba(145, 68, 255, 0.1) !important;
        border-color: rgba(145, 68, 255, 0.3) !important;
        font-weight: 600 !important;
        box-shadow: 0 2px 8px rgba(145, 68, 255, 0.2);
    }

    #sidebar .nav-item.active .nav-link::before {
        opacity: 1;
    }

    #sidebar .nav-link i {
        font-size: 16px !important;
        width: 20px !important;
        text-align: center !important;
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

    /* Content Area Styling - Match student dashboard */
    .content-area {
        background: transparent;
        border-radius: 0;
        padding: 0;
        box-shadow: none;
        border: none;
        position: relative;
        overflow: visible;
        min-height: calc(100vh - 40px);
    }

    /* Custom Container - Match student dashboard width */
    .custom-container {
        max-width: 1200px;
        margin: 0 auto;
        padding: 0 20px;
    }

    /* Responsive Design */
    @media (max-width: 768px) {
        .trainer-dashboard {
            padding: 10px 0;
        }

        .custom-container {
            padding: 0 15px;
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

        .trainer-layout-content {
            margin-left: 0 !important;
        }

        .content-area {
            margin-top: 60px;
            padding: 20px;
        }
    }

    @media (min-width: 769px) {
        .trainer-layout-content {
            padding-left: 20px;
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
            <div class="col-md-9 col-lg-10 trainer-layout-content">
                <div class="content-area">
                    @yield('content')
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@stack('script')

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
