@extends('backend.master')
@section('content')
<div class="container-fluid overflow-auto pt-2">
    <div class="card">
        <div class="card-header">
            <div class="d-flex justify-content-between align-items-center">
                <h3 class="card-title">Coupon Analytics</h3>
                <a href="{{ route('admin.coupons.index') }}" class="btn btn-sm btn-secondary">
                    <i class="fas fa-arrow-left"></i> Back to Coupons
                </a>
            </div>
        </div>
        <div class="card-body">
            <!-- Summary Cards -->
            <div class="row mb-4">
                <div class="col-lg-3 col-md-6">
                    <div class="small-box bg-info">
                        <div class="inner">
                            <h3>{{ $analytics['total_coupons'] }}</h3>
                            <p>Total Coupons</p>
                        </div>
                        <div class="icon">
                            <i class="fas fa-tags"></i>
                        </div>
                    </div>
                </div>
                <div class="col-lg-3 col-md-6">
                    <div class="small-box bg-success">
                        <div class="inner">
                            <h3>{{ $analytics['active_coupons'] }}</h3>
                            <p>Active Coupons</p>
                        </div>
                        <div class="icon">
                            <i class="fas fa-check-circle"></i>
                        </div>
                    </div>
                </div>
                <div class="col-lg-3 col-md-6">
                    <div class="small-box bg-warning">
                        <div class="inner">
                            <h3>{{ $analytics['expired_coupons'] }}</h3>
                            <p>Expired Coupons</p>
                        </div>
                        <div class="icon">
                            <i class="fas fa-clock"></i>
                        </div>
                    </div>
                </div>
                <div class="col-lg-3 col-md-6">
                    <div class="small-box bg-primary">
                        <div class="inner">
                            <h3>{{ $analytics['total_usage'] }}</h3>
                            <p>Total Usage</p>
                        </div>
                        <div class="icon">
                            <i class="fas fa-chart-line"></i>
                        </div>
                    </div>
                </div>
            </div>

            <div class="row">
                <!-- Financial Impact -->
                <div class="col-md-6">
                    <div class="card">
                        <div class="card-header">
                            <h5 class="card-title">Financial Impact</h5>
                        </div>
                        <div class="card-body">
                            <div class="row text-center">
                                <div class="col-12">
                                    <div class="h2 text-danger">৳{{ number_format($analytics['total_discount_given'], 0) }}</div>
                                    <div class="text-muted">Total Discount Given</div>
                                </div>
                            </div>
                            <hr>
                            <div class="row">
                                <div class="col-6 text-center">
                                    <div class="h4 text-success">{{ $analytics['total_usage'] }}</div>
                                    <div class="small text-muted">Times Used</div>
                                </div>
                                <div class="col-6 text-center">
                                    <div class="h4 text-info">
                                        ৳{{ $analytics['total_usage'] > 0 ? number_format($analytics['total_discount_given'] / $analytics['total_usage'], 0) : 0 }}
                                    </div>
                                    <div class="small text-muted">Avg. Discount</div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Top Performing Coupons -->
                <div class="col-md-6">
                    <div class="card">
                        <div class="card-header">
                            <h5 class="card-title">Top Performing Coupons</h5>
                        </div>
                        <div class="card-body">
                            @if($analytics['top_coupons']->count() > 0)
                                <div class="table-responsive">
                                    <table class="table table-sm">
                                        <thead>
                                            <tr>
                                                <th>Code</th>
                                                <th>Usage</th>
                                                <th>Discount</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @foreach($analytics['top_coupons']->take(5) as $coupon)
                                                <tr>
                                                    <td>
                                                        <strong class="text-primary">{{ $coupon->code }}</strong>
                                                    </td>
                                                    <td>
                                                        <span class="badge badge-success">{{ $coupon->coupon_usages_count }}</span>
                                                    </td>
                                                    <td>{{ $coupon->formatted_discount }}</td>
                                                </tr>
                                            @endforeach
                                        </tbody>
                                    </table>
                                </div>
                            @else
                                <p class="text-muted text-center">No coupon usage data available.</p>
                            @endif
                        </div>
                    </div>
                </div>
            </div>

            <!-- Monthly Usage Chart -->
            @if($analytics['monthly_usage']->count() > 0)
                <div class="row mt-4">
                    <div class="col-12">
                        <div class="card">
                            <div class="card-header">
                                <h5 class="card-title">Monthly Usage Trends</h5>
                            </div>
                            <div class="card-body">
                                <canvas id="monthlyUsageChart" height="100"></canvas>
                            </div>
                        </div>
                    </div>
                </div>
            @endif

            <!-- Recent Usage -->
            @if($analytics['recent_usage']->count() > 0)
                <div class="row mt-4">
                    <div class="col-12">
                        <div class="card">
                            <div class="card-header">
                                <h5 class="card-title">Recent Coupon Usage</h5>
                            </div>
                            <div class="card-body">
                                <div class="table-responsive">
                                    <table class="table table-striped">
                                        <thead>
                                            <tr>
                                                <th>Date</th>
                                                <th>Coupon</th>
                                                <th>User</th>
                                                <th>Order Amount</th>
                                                <th>Discount</th>
                                                <th>Final Amount</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @foreach($analytics['recent_usage'] as $usage)
                                                <tr>
                                                    <td>{{ $usage->created_at->format('M d, Y H:i') }}</td>
                                                    <td>
                                                        <span class="badge badge-primary">{{ $usage->coupon->code }}</span>
                                                    </td>
                                                    <td>
                                                        @if($usage->user)
                                                            {{ $usage->user->name }}
                                                        @else
                                                            {{ $usage->user_email }}
                                                        @endif
                                                    </td>
                                                    <td>৳{{ number_format($usage->order_amount, 0) }}</td>
                                                    <td class="text-success">-৳{{ number_format($usage->discount_amount, 0) }}</td>
                                                    <td><strong>৳{{ number_format($usage->order_amount - $usage->discount_amount, 0) }}</strong></td>
                                                </tr>
                                            @endforeach
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            @endif
        </div>
    </div>
</div>
@endsection

@push('script')
@if($analytics['monthly_usage']->count() > 0)
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
document.addEventListener('DOMContentLoaded', function() {
    const ctx = document.getElementById('monthlyUsageChart').getContext('2d');
    
    const monthNames = ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun', 'Jul', 'Aug', 'Sep', 'Oct', 'Nov', 'Dec'];
    const monthlyData = @json($analytics['monthly_usage']);
    
    const labels = monthlyData.map(item => monthNames[item.month - 1]);
    const usageData = monthlyData.map(item => item.count);
    const discountData = monthlyData.map(item => item.total_discount);
    
    new Chart(ctx, {
        type: 'line',
        data: {
            labels: labels,
            datasets: [{
                label: 'Usage Count',
                data: usageData,
                borderColor: '#007bff',
                backgroundColor: 'rgba(0, 123, 255, 0.1)',
                tension: 0.4,
                yAxisID: 'y'
            }, {
                label: 'Total Discount (৳)',
                data: discountData,
                borderColor: '#28a745',
                backgroundColor: 'rgba(40, 167, 69, 0.1)',
                tension: 0.4,
                yAxisID: 'y1'
            }]
        },
        options: {
            responsive: true,
            interaction: {
                mode: 'index',
                intersect: false,
            },
            scales: {
                x: {
                    display: true,
                    title: {
                        display: true,
                        text: 'Month'
                    }
                },
                y: {
                    type: 'linear',
                    display: true,
                    position: 'left',
                    title: {
                        display: true,
                        text: 'Usage Count'
                    }
                },
                y1: {
                    type: 'linear',
                    display: true,
                    position: 'right',
                    title: {
                        display: true,
                        text: 'Discount Amount (৳)'
                    },
                    grid: {
                        drawOnChartArea: false,
                    },
                }
            },
            plugins: {
                legend: {
                    display: true,
                    position: 'top'
                },
                title: {
                    display: true,
                    text: 'Monthly Coupon Usage and Discount Trends'
                }
            }
        }
    });
});
</script>
@endif
@endpush
