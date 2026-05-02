@extends('backend.master')

@section('title', 'ElitePross Dashboard')

@push('style')
<style>
    /* Dashboard Theme-Based Styles */
    :root {
        @if(isset($stats['settings']['dashboard_theme']))
            @if($stats['settings']['dashboard_theme'] === 'dark')
                --primary-color: #6f42c1;
                --success-color: #198754;
                --warning-color: #fd7e14;
                --danger-color: #dc3545;
                --info-color: #0dcaf0;
                --dark-color: #212529;
                --light-bg: #2d3748;
                --card-bg: #1a202c;
                --text-color: #e2e8f0;
                --border-color: #4a5568;
            @elseif($stats['settings']['dashboard_theme'] === 'classic')
                --primary-color: #17a2b8;
                --success-color: #28a745;
                --warning-color: #ffc107;
                --danger-color: #dc3545;
                --info-color: #6f42c1;
                --dark-color: #343a40;
                --light-bg: #f8f9fa;
                --card-bg: #ffffff;
                --text-color: #495057;
                --border-color: #dee2e6;
            @else
                --primary-color: #007bff;
                --success-color: #28a745;
                --warning-color: #ffc107;
                --danger-color: #dc3545;
                --info-color: #17a2b8;
                --dark-color: #343a40;
                --light-bg: #f8f9fa;
                --card-bg: #ffffff;
                --text-color: #495057;
                --border-color: #dee2e6;
            @endif
        @else
            --primary-color: #007bff;
            --success-color: #28a745;
            --warning-color: #ffc107;
            --danger-color: #dc3545;
            --info-color: #17a2b8;
            --dark-color: #343a40;
            --light-bg: #f8f9fa;
            --card-bg: #ffffff;
            --text-color: #495057;
            --border-color: #dee2e6;
        @endif
        --card-shadow: 0 0 1px rgba(0,0,0,.125), 0 1px 3px rgba(0,0,0,.2);
        --border-radius: 0.25rem;
    }

    /* Override AdminLTE styles to prevent height issues */
    .content-wrapper {
        min-height: auto !important;
        @if(isset($stats['settings']['dashboard_theme']) && $stats['settings']['dashboard_theme'] === 'dark')
            background-color: var(--light-bg) !important;
        @else
            background-color: #f4f4f4 !important;
        @endif
    }

    @if(isset($stats['settings']['dashboard_theme']) && $stats['settings']['dashboard_theme'] === 'dark')
        body {
            background-color: var(--light-bg) !important;
            color: var(--text-color) !important;
        }
    @endif

    .dashboard-container {
        padding: 15px;
    }

    .dashboard-header {
        background: linear-gradient(135deg, var(--primary-color) 0%, #0056b3 100%);
        color: white;
        padding: 1.5rem;
        margin-bottom: 1.5rem;
        border-radius: var(--border-radius);
        position: relative;
    }

    .stat-card {
        background: var(--card-bg, white);
        border-radius: var(--border-radius);
        padding: 1.25rem;
        box-shadow: var(--card-shadow);
        border: 1px solid var(--border-color, rgba(0,0,0,.125));
        transition: all 0.3s ease;
        height: auto;
        min-height: 120px;
        margin-bottom: 1rem;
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
        background: linear-gradient(90deg, var(--primary-color), #0056b3);
    }

    .stat-card:hover {
        transform: translateY(-2px);
        box-shadow: 0 4px 8px rgba(0,0,0,.2);
    }

    .stat-icon {
        width: 50px;
        height: 50px;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 20px;
        color: white;
        margin-bottom: 0.75rem;
        float: left;
        margin-right: 1rem;
    }

    .stat-content {
        overflow: hidden;
    }

    .stat-number {
        font-size: 1.75rem;
        font-weight: 700;
        color: var(--text-color, var(--dark-color));
        margin-bottom: 0.25rem;
        line-height: 1;
    }

    .stat-label {
        font-size: 0.875rem;
        color: #6c757d;
        font-weight: 500;
        text-transform: uppercase;
        letter-spacing: 0.5px;
        margin-bottom: 0.25rem;
    }

    .stat-subtitle {
        font-size: 0.75rem;
        color: #adb5bd;
    }

    .chart-container {
        background: var(--card-bg, white);
        border-radius: var(--border-radius);
        padding: 1.25rem;
        box-shadow: var(--card-shadow);
        border: 1px solid var(--border-color, rgba(0,0,0,.125));
        margin-bottom: 1.5rem;
        height: auto;
    }

    .chart-container canvas {
        max-height: 300px !important;
    }

    .recent-orders {
        background: var(--card-bg, white);
        border-radius: var(--border-radius);
        box-shadow: var(--card-shadow);
        border: 1px solid var(--border-color, rgba(0,0,0,.125));
        margin-bottom: 1.5rem;
    }

    .recent-orders-header {
        background: var(--light-bg);
        padding: 1rem 1.25rem;
        border-radius: var(--border-radius) var(--border-radius) 0 0;
        border-bottom: 1px solid var(--border-color, #dee2e6);
        color: var(--text-color, inherit);
    }

    .order-item {
        padding: 1rem 1.25rem;
        border-bottom: 1px solid #f8f9fa;
        transition: background 0.2s ease;
    }

    .order-item:hover {
        background: var(--light-bg);
    }

    .order-item:last-child {
        border-bottom: none;
    }

    .badge-status {
        padding: 0.25rem 0.5rem;
        border-radius: 0.25rem;
        font-size: 0.75rem;
        font-weight: 600;
        text-transform: uppercase;
    }

    .badge-success { background-color: var(--success-color); color: white; }
    .badge-warning { background-color: var(--warning-color); color: #212529; }
    .badge-danger { background-color: var(--danger-color); color: white; }

    .commission-info {
        @if(isset($stats['settings']['dashboard_theme']) && $stats['settings']['dashboard_theme'] === 'dark')
            background: linear-gradient(135deg, #4a5568 0%, #2d3748 100%);
            border: 1px solid var(--warning-color);
            color: var(--text-color);
        @else
            background: linear-gradient(135deg, #fff3cd 0%, #ffeaa7 100%);
            border: 1px solid var(--warning-color);
            color: #856404;
        @endif
        border-radius: var(--border-radius);
        padding: 1rem;
        margin-bottom: 1rem;
    }

    @if(isset($stats['settings']['dashboard_theme']) && $stats['settings']['dashboard_theme'] === 'dark')
        .commission-info h6 {
            color: var(--text-color) !important;
        }
        .commission-info p {
            color: #cbd5e0 !important;
        }
        .commission-info strong {
            color: var(--warning-color) !important;
        }
    @endif

    .settings-link {
        position: absolute;
        top: 1rem;
        right: 1rem;
        background: rgba(255, 255, 255, 0.2);
        color: white;
        border: 1px solid rgba(255, 255, 255, 0.3);
        border-radius: var(--border-radius);
        padding: 0.375rem 0.75rem;
        text-decoration: none;
        font-size: 0.875rem;
        transition: all 0.3s ease;
    }

    .settings-link:hover {
        background: rgba(255, 255, 255, 0.3);
        color: white;
        text-decoration: none;
    }

    /* Responsive adjustments */
    @media (max-width: 768px) {
        .dashboard-container {
            padding: 10px;
        }
        
        .stat-number {
            font-size: 1.5rem;
        }
        
        .stat-icon {
            width: 40px;
            height: 40px;
            font-size: 16px;
        }
        
        .dashboard-header {
            padding: 1rem;
        }
        
        .chart-container {
            padding: 1rem;
        }
    }

    /* Color variations for stat cards */
    .stat-primary { background: linear-gradient(135deg, var(--primary-color), #0056b3); }
    .stat-success { background: linear-gradient(135deg, var(--success-color), #1e7e34); }
    .stat-warning { background: linear-gradient(135deg, var(--warning-color), #e0a800); }
    .stat-danger { background: linear-gradient(135deg, var(--danger-color), #bd2130); }
    .stat-info { background: linear-gradient(135deg, var(--info-color), #117a8b); }
    .stat-dark { background: linear-gradient(135deg, var(--dark-color), #23272b); }
    
    /* Clear floats */
    .clearfix::after {
        content: "";
        display: table;
        clear: both;
    }
</style>
@endpush

@section('content')
<div class="dashboard-container">
    <!-- Dashboard Header -->
    <div class="dashboard-header position-relative">
        <div class="container-fluid">
            <div class="row align-items-center">
                <div class="col-md-8">
                    <h1 class="h2 mb-1">Welcome to ElitePross Dashboard</h1>
                    <p class="mb-0 opacity-75">Monitor your platform performance and manage settings</p>
                    @if(isset($stats['settings']['dashboard_theme']))
                    <span class="badge badge-light mt-2">
                        <i class="fas fa-palette"></i> Theme: {{ ucfirst($stats['settings']['dashboard_theme']) }}
                    </span>
                    @endif
                </div>
                <div class="col-md-4 text-md-right">
                    <div class="text-white">
                        <small>Today: {{ now()->format('M d, Y') }}</small><br>
                        <small>{{ now()->format('l, g:i A') }}</small>
                    </div>
                </div>
            </div>
        </div>
        <a href="{{ route('admin.settings.index') }}" class="settings-link">
            <i class="fas fa-cog"></i> Settings
        </a>
    </div>

    @if($stats['settings']['show_commission_in_stats'])
    <!-- Commission Information -->
    <div class="commission-info">
        <div class="row align-items-center">
            <div class="col-md-8">
                <h6 class="mb-1"><i class="fas fa-info-circle"></i> SSL Commerce Commission</h6>
                <p class="mb-0 small">Current commission rate: <strong>{{ $stats['financial']['ssl_commission_percentage'] }}%</strong> | Total commission deducted: <strong>{{ $stats['settings']['currency_symbol'] }}{{ number_format($stats['financial']['ssl_commission_amount'], 2) }}</strong></p>
            </div>
            <div class="col-md-4 text-md-right">
                <a href="{{ route('admin.settings.index') }}" class="btn btn-sm btn-warning">
                    <i class="fas fa-edit"></i> Update Commission
                </a>
            </div>
        </div>
    </div>
    @endif

    <!-- Main Statistics Cards -->
    <div class="row mb-4">
        <!-- Total Orders -->
        <div class="col-lg-3 col-md-6 mb-4">
            <div class="stat-card clearfix">
                <div class="stat-icon stat-primary">
                    <i class="fas fa-shopping-cart"></i>
                </div>
                <div class="stat-content">
                    <div class="stat-number">{{ number_format($stats['basic']['total_orders']) }}</div>
                    <div class="stat-label">Total Orders</div>
                    <div class="stat-subtitle">Today: {{ number_format($stats['financial']['today_orders_count']) }}</div>
                </div>
            </div>
        </div>

        <!-- Net Earnings -->
        <div class="col-lg-3 col-md-6 mb-4">
            <div class="stat-card clearfix">
                <div class="stat-icon stat-success">
                    <i class="fas fa-money-bill-wave"></i>
                </div>
                <div class="stat-content">
                    <div class="stat-number">{{ $stats['settings']['currency_symbol'] }}{{ number_format($stats['financial']['total_net_earnings'], 0) }}</div>
                    <div class="stat-label">Net Earnings</div>
                    <div class="stat-subtitle">After {{ $stats['financial']['ssl_commission_percentage'] }}% commission</div>
                </div>
            </div>
        </div>

        <!-- Total Students -->
        <div class="col-lg-3 col-md-6 mb-4">
            <div class="stat-card clearfix">
                <div class="stat-icon stat-info">
                    <i class="fas fa-users"></i>
                </div>
                <div class="stat-content">
                    <div class="stat-number">{{ number_format($stats['basic']['total_students']) }}</div>
                    <div class="stat-label">Total Students</div>
                    <div class="stat-subtitle">Active: {{ number_format($stats['basic']['active_students']) }}</div>
                </div>
            </div>
        </div>

        <!-- Total Courses -->
        <div class="col-lg-3 col-md-6 mb-4">
            <div class="stat-card clearfix">
                <div class="stat-icon stat-warning">
                    <i class="fas fa-book"></i>
                </div>
                <div class="stat-content">
                    <div class="stat-number">{{ number_format($stats['basic']['total_courses']) }}</div>
                    <div class="stat-label">Total Courses</div>
                    <div class="stat-subtitle">{{ $stats['basic']['course_completion_rate'] }}% completion rate</div>
                </div>
            </div>
        </div>
    </div>

    <!-- Secondary Statistics -->
    <div class="row mb-4">
        <!-- Monthly Earnings -->
        <div class="col-lg-3 col-md-6 mb-4">
            <div class="stat-card clearfix">
                <div class="stat-icon stat-primary">
                    <i class="fas fa-calendar-month"></i>
                </div>
                <div class="stat-content">
                    <div class="stat-number">{{ $stats['settings']['currency_symbol'] }}{{ number_format($stats['financial']['monthly_net_earnings'], 0) }}</div>
                    <div class="stat-label">This Month</div>
                    <div class="stat-subtitle">{{ number_format($stats['financial']['monthly_orders_count']) }} orders</div>
                </div>
            </div>
        </div>

        <!-- Today's Earnings -->
        <div class="col-lg-3 col-md-6 mb-4">
            <div class="stat-card clearfix">
                <div class="stat-icon stat-success">
                    <i class="fas fa-calendar-day"></i>
                </div>
                <div class="stat-content">
                    <div class="stat-number">{{ $stats['settings']['currency_symbol'] }}{{ number_format($stats['financial']['today_net_earnings'], 0) }}</div>
                    <div class="stat-label">Today's Earnings</div>
                    <div class="stat-subtitle">{{ number_format($stats['financial']['today_orders_count']) }} orders</div>
                </div>
            </div>
        </div>

        <!-- Total Trainers -->
        <div class="col-lg-3 col-md-6 mb-4">
            <div class="stat-card clearfix">
                <div class="stat-icon stat-info">
                    <i class="fas fa-chalkboard-teacher"></i>
                </div>
                <div class="stat-content">
                    <div class="stat-number">{{ number_format($stats['basic']['total_trainers']) }}</div>
                    <div class="stat-label">Total Trainers</div>
                    <div class="stat-subtitle">Teaching courses</div>
                </div>
            </div>
        </div>

        <!-- Content Stats -->
        <div class="col-lg-3 col-md-6 mb-4">
            <div class="stat-card clearfix">
                <div class="stat-icon stat-dark">
                    <i class="fas fa-layer-group"></i>
                </div>
                <div class="stat-content">
                    <div class="stat-number">{{ number_format($stats['basic']['total_lessons']) }}</div>
                    <div class="stat-label">Total Lessons</div>
                    <div class="stat-subtitle">{{ number_format($stats['basic']['total_quizzes']) }} quizzes</div>
                </div>
            </div>
        </div>
    </div>

    <!-- Charts Row -->
    <div class="row mb-4">
        <!-- Revenue Chart -->
        <div class="col-lg-8 mb-4">
            <div class="chart-container">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <h5 class="mb-0"><i class="fas fa-chart-line"></i> Revenue Trends ({{ now()->year }})</h5>
                    <div class="btn-group" role="group">
                        <button type="button" class="btn btn-sm btn-outline-primary active" data-chart="net">Net Revenue</button>
                        <button type="button" class="btn btn-sm btn-outline-secondary" data-chart="gross">Gross Revenue</button>
                    </div>
                </div>
                <canvas id="revenueChart" height="100"></canvas>
            </div>
        </div>

        <!-- Payment Status Distribution -->
        <div class="col-lg-4 mb-4">
            <div class="chart-container">
                <h5 class="mb-3"><i class="fas fa-chart-pie"></i> Payment Status</h5>
                <canvas id="paymentStatusChart" height="200"></canvas>
                <div class="mt-3">
                    @foreach($paymentStats as $status => $data)
                    <div class="d-flex justify-content-between align-items-center py-1">
                        <span class="badge badge-{{ $status === 'Completed' ? 'success' : ($status === 'Pending' ? 'warning' : 'danger') }}">{{ $status }}</span>
                        <span class="font-weight-bold">{{ $data->count }}</span>
                    </div>
                    @endforeach
                </div>
            </div>
        </div>
    </div>

    <!-- Recent Orders and Top Courses -->
    <div class="row">
        <!-- Recent Orders -->
        <div class="col-lg-8 mb-4">
            <div class="recent-orders">
                <div class="recent-orders-header">
                    <div class="d-flex justify-content-between align-items-center">
                        <h5 class="mb-0"><i class="fas fa-clock"></i> Recent Orders</h5>
                        <a href="{{ route('admin.orders.index') }}" class="btn btn-sm btn-primary">
                            View All <i class="fas fa-arrow-right"></i>
                        </a>
                    </div>
                </div>
                <div class="order-list">
                    @forelse($recentOrders as $order)
                    <div class="order-item">
                        <div class="row align-items-center">
                            <div class="col-md-3">
                                <strong>#{{ $order->id }}</strong><br>
                                <small class="text-muted">{{ $order->created_at->format('M d, g:i A') }}</small>
                            </div>
                            <div class="col-md-4">
                                <div>{{ $order->course->title ?? 'Course not found' }}</div>
                                <small class="text-muted">{{ $order->student->name ?? $order->email }}</small>
                            </div>
                            <div class="col-md-3 text-center">
                                @php
                                    $netAmount = $order->amount - (($order->amount * $stats['financial']['ssl_commission_percentage']) / 100);
                                @endphp
                                <strong>{{ $stats['settings']['currency_symbol'] }}{{ number_format($netAmount, 0) }}</strong><br>
                                <small class="text-muted">Net amount</small>
                            </div>
                            <div class="col-md-2 text-center">
                                <span class="badge-status badge-{{ $order->status === 'Completed' ? 'success' : ($order->status === 'Pending' ? 'warning' : 'danger') }}">
                                    {{ $order->status }}
                                </span>
                            </div>
                        </div>
                    </div>
                    @empty
                    <div class="order-item text-center py-4">
                        <i class="fas fa-inbox fa-2x text-muted mb-2"></i>
                        <p class="text-muted mb-0">No recent orders found</p>
                    </div>
                    @endforelse
                </div>
            </div>
        </div>

        <!-- Top Performing Courses -->
        <div class="col-lg-4 mb-4">
            <div class="recent-orders">
                <div class="recent-orders-header">
                    <h5 class="mb-0"><i class="fas fa-trophy"></i> Top Courses</h5>
                </div>
                <div class="order-list">
                    @forelse($topCourses as $course)
                    <div class="order-item">
                        <div class="d-flex justify-content-between align-items-center">
                            <div class="flex-grow-1">
                                <div class="font-weight-bold">{{ Str::limit($course->title, 30) }}</div>
                                <small class="text-muted">{{ $course->orders_count }} {{ Str::plural('sale', $course->orders_count) }}</small>
                            </div>
                            <div class="ml-2">
                                <span class="badge badge-primary">{{ $course->orders_count }}</span>
                            </div>
                        </div>
                    </div>
                    @empty
                    <div class="order-item text-center py-4">
                        <i class="fas fa-chart-bar fa-2x text-muted mb-2"></i>
                        <p class="text-muted mb-0">No course data available</p>
                    </div>
                    @endforelse
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('script')
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<script>
$(document).ready(function() {
    // Revenue Chart
    const revenueCtx = document.getElementById('revenueChart').getContext('2d');
    const labels = @json($labels);
    const netRevenueData = @json($revenueData);
    const grossRevenueData = @json($grossRevenueData);
    
    const revenueChart = new Chart(revenueCtx, {
        type: 'line',
        data: {
            labels: labels,
            datasets: [
                {
                    label: 'Net Revenue',
                    data: netRevenueData,
                    borderColor: '#007bff',
                    backgroundColor: 'rgba(0, 123, 255, 0.1)',
                    borderWidth: 3,
                    fill: true,
                    tension: 0.4,
                    pointBackgroundColor: '#007bff',
                    pointBorderColor: '#ffffff',
                    pointBorderWidth: 2,
                    pointRadius: 6,
                    pointHoverRadius: 8
                },
                {
                    label: 'Gross Revenue',
                    data: grossRevenueData,
                    borderColor: '#28a745',
                    backgroundColor: 'rgba(40, 167, 69, 0.1)',
                    borderWidth: 3,
                    fill: false,
                    tension: 0.4,
                    pointBackgroundColor: '#28a745',
                    pointBorderColor: '#ffffff',
                    pointBorderWidth: 2,
                    pointRadius: 6,
                    pointHoverRadius: 8,
                    hidden: true
                }
            ]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: {
                    display: false
                },
                tooltip: {
                    backgroundColor: 'rgba(0, 0, 0, 0.8)',
                    titleColor: '#ffffff',
                    bodyColor: '#ffffff',
                    borderColor: '#007bff',
                    borderWidth: 1,
                    cornerRadius: 8,
                    callbacks: {
                        label: function(context) {
                            return context.dataset.label + ': {{ $stats["settings"]["currency_symbol"] }}' + 
                                   context.parsed.y.toLocaleString();
                        }
                    }
                }
            },
            scales: {
                y: {
                    beginAtZero: true,
                    grid: {
                        color: 'rgba(0, 0, 0, 0.1)'
                    },
                    ticks: {
                        callback: function(value) {
                            return '{{ $stats["settings"]["currency_symbol"] }}' + value.toLocaleString();
                        }
                    }
                },
                x: {
                    grid: {
                        display: false
                    }
                }
            },
            interaction: {
                intersect: false,
                mode: 'index'
            }
        }
    });

    // Chart type toggle buttons
    $('[data-chart]').on('click', function() {
        const chartType = $(this).data('chart');
        $('[data-chart]').removeClass('btn-primary active').addClass('btn-outline-secondary');
        $(this).removeClass('btn-outline-secondary').addClass('btn-primary active');
        
        if (chartType === 'net') {
            revenueChart.data.datasets[0].hidden = false;
            revenueChart.data.datasets[1].hidden = true;
        } else {
            revenueChart.data.datasets[0].hidden = true;
            revenueChart.data.datasets[1].hidden = false;
        }
        revenueChart.update();
    });

    // Payment Status Chart
    const paymentCtx = document.getElementById('paymentStatusChart').getContext('2d');
    const paymentStats = @json($paymentStats);
    
    const statusLabels = [];
    const statusData = [];
    const statusColors = [];
    
    Object.keys(paymentStats).forEach(status => {
        statusLabels.push(status);
        statusData.push(paymentStats[status].count);
        
        switch(status) {
            case 'Completed':
                statusColors.push('#28a745');
                break;
            case 'Pending':
                statusColors.push('#ffc107');
                break;
            default:
                statusColors.push('#dc3545');
        }
    });
    
    new Chart(paymentCtx, {
        type: 'doughnut',
        data: {
            labels: statusLabels,
            datasets: [{
                data: statusData,
                backgroundColor: statusColors,
                borderWidth: 0,
                hoverBorderWidth: 2,
                hoverBorderColor: '#ffffff'
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: {
                    display: false
                },
                tooltip: {
                    backgroundColor: 'rgba(0, 0, 0, 0.8)',
                    titleColor: '#ffffff',
                    bodyColor: '#ffffff',
                    cornerRadius: 8,
                    callbacks: {
                        label: function(context) {
                            const total = context.dataset.data.reduce((a, b) => a + b, 0);
                            const percentage = ((context.parsed / total) * 100).toFixed(1);
                            return context.label + ': ' + context.parsed + ' (' + percentage + '%)';
                        }
                    }
                }
            },
            cutout: '60%'
        }
    });

    // Auto-refresh dashboard every 5 minutes
    setInterval(function() {
        // Add a subtle indicator that data is being refreshed
        $('.dashboard-header').append('<div class="refresh-indicator"><i class="fas fa-sync fa-spin"></i></div>');
        
        setTimeout(function() {
            location.reload();
        }, 1000);
    }, 300000); // 5 minutes

    // Add some interactive animations
    $('.stat-card').on('mouseenter', function() {
        $(this).find('.stat-icon').addClass('pulse');
    }).on('mouseleave', function() {
        $(this).find('.stat-icon').removeClass('pulse');
    });
});

// Add pulse animation class
const style = document.createElement('style');
style.textContent = `
    @keyframes pulse {
        0% { transform: scale(1); }
        50% { transform: scale(1.05); }
        100% { transform: scale(1); }
    }
    .pulse {
        animation: pulse 0.6s ease-in-out;
    }
    .refresh-indicator {
        position: absolute;
        top: 1rem;
        left: 50%;
        transform: translateX(-50%);
        background: rgba(255, 255, 255, 0.2);
        padding: 0.5rem;
        border-radius: 50%;
        color: white;
    }
`;
document.head.appendChild(style);
</script>
@endpush
