@extends('backend.master')

@section('content')
<div class="container-fluid overflow-auto pt-2">
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h4 class="card-title mb-0">
                        <i class="fas fa-chart-bar me-2"></i>
                        Certificate Analytics
                    </h4>
                    <div class="header-actions">
                        <a href="{{ route('admin.course.certificate') }}" class="btn btn-outline-primary btn-sm">
                            <i class="fas fa-list me-1"></i>
                            View All Certificates
                        </a>
                        <a href="{{ route('admin.course.certificate.export') }}" class="btn btn-success btn-sm">
                            <i class="fas fa-download me-1"></i>
                            Export Data
                        </a>
                    </div>
                </div>
                <div class="card-body">
                    <!-- Statistics Cards -->
                    <div class="row mb-4">
                        <div class="col-lg-3 col-md-6 mb-3">
                            <div class="stats-card bg-primary">
                                <div class="stats-icon">
                                    <i class="fas fa-certificate"></i>
                                </div>
                                <div class="stats-content">
                                    <h3 class="stats-number">{{ $stats['total_certificates'] }}</h3>
                                    <p class="stats-label">Total Certificates</p>
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-3 col-md-6 mb-3">
                            <div class="stats-card bg-success">
                                <div class="stats-icon">
                                    <i class="fas fa-robot"></i>
                                </div>
                                <div class="stats-content">
                                    <h3 class="stats-number">{{ $stats['auto_generated'] }}</h3>
                                    <p class="stats-label">Auto Generated</p>
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-3 col-md-6 mb-3">
                            <div class="stats-card bg-warning">
                                <div class="stats-icon">
                                    <i class="fas fa-user-cog"></i>
                                </div>
                                <div class="stats-content">
                                    <h3 class="stats-number">{{ $stats['manually_generated'] }}</h3>
                                    <p class="stats-label">Manual Generated</p>
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-3 col-md-6 mb-3">
                            <div class="stats-card bg-info">
                                <div class="stats-icon">
                                    <i class="fas fa-calendar-month"></i>
                                </div>
                                <div class="stats-content">
                                    <h3 class="stats-number">{{ $stats['certificates_this_month'] }}</h3>
                                    <p class="stats-label">This Month</p>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Charts Row -->
                    <div class="row mb-4">
                        <!-- Monthly Trend Chart -->
                        <div class="col-lg-8 mb-4">
                            <div class="chart-card">
                                <div class="chart-header">
                                    <h5 class="chart-title">
                                        <i class="fas fa-line-chart me-2"></i>
                                        Monthly Certificate Trend
                                    </h5>
                                </div>
                                <div class="chart-body">
                                    <canvas id="monthlyTrendChart" height="100"></canvas>
                                </div>
                            </div>
                        </div>

                        <!-- Generation Type Chart -->
                        <div class="col-lg-4 mb-4">
                            <div class="chart-card">
                                <div class="chart-header">
                                    <h5 class="chart-title">
                                        <i class="fas fa-pie-chart me-2"></i>
                                        Generation Type
                                    </h5>
                                </div>
                                <div class="chart-body">
                                    <canvas id="generationTypeChart" height="200"></canvas>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Top Courses Table -->
                    <div class="row">
                        <div class="col-12">
                            <div class="table-card">
                                <div class="table-header">
                                    <h5 class="table-title">
                                        <i class="fas fa-trophy me-2"></i>
                                        Top Courses by Certificates Issued
                                    </h5>
                                </div>
                                <div class="table-body">
                                    <div class="table-responsive">
                                        <table class="table table-hover">
                                            <thead>
                                                <tr>
                                                    <th>Rank</th>
                                                    <th>Course Title</th>
                                                    <th>Certificates Issued</th>
                                                    <th>Percentage</th>
                                                    <th>Actions</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                @forelse($courseStats as $index => $course)
                                                    <tr>
                                                        <td>
                                                            <span class="rank-badge rank-{{ $index + 1 }}">
                                                                #{{ $index + 1 }}
                                                            </span>
                                                        </td>
                                                        <td>
                                                            <div class="course-info">
                                                                <h6 class="course-title mb-0">{{ $course->course->title ?? 'Unknown Course' }}</h6>
                                                            </div>
                                                        </td>
                                                        <td>
                                                            <span class="certificate-count">{{ $course->count }}</span>
                                                        </td>
                                                        <td>
                                                            @php
                                                                $percentage = $stats['total_certificates'] > 0 ? round(($course->count / $stats['total_certificates']) * 100, 1) : 0;
                                                            @endphp
                                                            <div class="progress-container">
                                                                <div class="progress">
                                                                    <div class="progress-bar bg-primary" 
                                                                         style="width: {{ $percentage }}%">
                                                                    </div>
                                                                </div>
                                                                <span class="percentage-text">{{ $percentage }}%</span>
                                                            </div>
                                                        </td>
                                                        <td>
                                                            <a href="{{ route('admin.course.certificate') }}?course_id={{ $course->course_id }}"
                                                               class="btn btn-sm btn-outline-primary">
                                                                <i class="fas fa-eye me-1"></i>
                                                                View Certificates
                                                            </a>
                                                        </td>
                                                    </tr>
                                                @empty
                                                    <tr>
                                                        <td colspan="5" class="text-center py-4">
                                                            <div class="empty-state">
                                                                <i class="fas fa-certificate fa-3x text-muted mb-3"></i>
                                                                <h5 class="text-muted">No certificates issued yet</h5>
                                                                <p class="text-muted">Certificates will appear here once students complete courses.</p>
                                                            </div>
                                                        </td>
                                                    </tr>
                                                @endforelse
                                            </tbody>
                                        </table>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
.stats-card {
    border-radius: 12px;
    padding: 1.5rem;
    color: white;
    display: flex;
    align-items: center;
    box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
    transition: transform 0.3s ease;
}

.stats-card:hover {
    transform: translateY(-2px);
}

.stats-icon {
    font-size: 2.5rem;
    margin-right: 1rem;
    opacity: 0.8;
}

.stats-content h3 {
    font-size: 2rem;
    font-weight: bold;
    margin-bottom: 0.25rem;
}

.stats-content p {
    margin-bottom: 0;
    opacity: 0.9;
}

.chart-card, .table-card {
    background: white;
    border-radius: 12px;
    box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
    overflow: hidden;
}

.chart-header, .table-header {
    background: #f8f9fa;
    padding: 1rem 1.5rem;
    border-bottom: 1px solid #e9ecef;
}

.chart-title, .table-title {
    margin-bottom: 0;
    color: #495057;
    font-weight: 600;
}

.chart-body, .table-body {
    padding: 1.5rem;
}

.rank-badge {
    display: inline-block;
    padding: 0.25rem 0.5rem;
    border-radius: 20px;
    font-size: 0.875rem;
    font-weight: bold;
    color: white;
}

.rank-1 { background: #ffd700; color: #333; }
.rank-2 { background: #c0c0c0; color: #333; }
.rank-3 { background: #cd7f32; color: white; }
.rank-badge:not(.rank-1):not(.rank-2):not(.rank-3) { 
    background: #6c757d; 
}

.course-info .course-title {
    color: #495057;
    font-weight: 600;
}

.certificate-count {
    font-size: 1.25rem;
    font-weight: bold;
    color: #9144ff;
}

.progress-container {
    display: flex;
    align-items: center;
    gap: 0.5rem;
}

.progress {
    flex: 1;
    height: 8px;
    border-radius: 4px;
    background: #e9ecef;
}

.progress-bar {
    border-radius: 4px;
}

.percentage-text {
    font-size: 0.875rem;
    font-weight: 600;
    color: #495057;
    min-width: 40px;
}

.empty-state {
    padding: 2rem;
}

.header-actions {
    display: flex;
    gap: 0.5rem;
}

@media (max-width: 768px) {
    .header-actions {
        flex-direction: column;
    }
    
    .stats-card {
        margin-bottom: 1rem;
    }
}
</style>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
document.addEventListener('DOMContentLoaded', function() {
    // Monthly Trend Chart
    const monthlyData = @json($monthlyData);
    const monthlyLabels = monthlyData.map(item => {
        const date = new Date(item.year, item.month - 1);
        return date.toLocaleDateString('en-US', { month: 'short', year: 'numeric' });
    });
    const monthlyCounts = monthlyData.map(item => item.count);

    new Chart(document.getElementById('monthlyTrendChart'), {
        type: 'line',
        data: {
            labels: monthlyLabels,
            datasets: [{
                label: 'Certificates Issued',
                data: monthlyCounts,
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
                    ticks: {
                        stepSize: 1
                    }
                }
            }
        }
    });

    // Generation Type Chart
    const autoGenerated = {{ $stats['auto_generated'] }};
    const manualGenerated = {{ $stats['manually_generated'] }};

    new Chart(document.getElementById('generationTypeChart'), {
        type: 'doughnut',
        data: {
            labels: ['Auto Generated', 'Manual Generated'],
            datasets: [{
                data: [autoGenerated, manualGenerated],
                backgroundColor: ['#10b981', '#f59e0b'],
                borderWidth: 0
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: {
                    position: 'bottom'
                }
            }
        }
    });
});
</script>
@endsection
