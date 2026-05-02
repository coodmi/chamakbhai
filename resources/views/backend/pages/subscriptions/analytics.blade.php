@extends('backend.master')
@section('content')
<div class="container-fluid overflow-auto pt-2">
    <!-- Analytics Cards -->
    <div class="row mb-4">
        <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
            <div class="small-box bg-info">
                <div class="inner">
                    <h3>{{ $totalSubscriptions }}</h3>
                    <p>Total Subscriptions</p>
                </div>
                <div class="icon">
                    <i class="fas fa-crown"></i>
                </div>
                <a href="{{ route('admin.subscriptions.index') }}" class="small-box-footer">
                    More info <i class="fas fa-arrow-circle-right"></i>
                </a>
            </div>
        </div>

        <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
            <div class="small-box bg-success">
                <div class="inner">
                    <h3>{{ $activeSubscriptions }}</h3>
                    <p>Active Subscriptions</p>
                </div>
                <div class="icon">
                    <i class="fas fa-check-circle"></i>
                </div>
                <a href="{{ route('admin.subscriptions.index', ['status' => 'active']) }}" class="small-box-footer">
                    More info <i class="fas fa-arrow-circle-right"></i>
                </a>
            </div>
        </div>

        <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
            <div class="small-box bg-warning">
                <div class="inner">
                    <h3>{{ $expiringSoon }}</h3>
                    <p>Expiring Soon</p>
                </div>
                <div class="icon">
                    <i class="fas fa-exclamation-triangle"></i>
                </div>
                <a href="{{ route('admin.subscriptions.expiring-soon') }}" class="small-box-footer">
                    More info <i class="fas fa-arrow-circle-right"></i>
                </a>
            </div>
        </div>

        <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
            <div class="small-box bg-danger">
                <div class="inner">
                    <h3>৳{{ number_format($totalRevenue, 0) }}</h3>
                    <p>Total Revenue</p>
                </div>
                <div class="icon">
                    <i class="fas fa-money-bill-wave"></i>
                </div>
                <a href="#" class="small-box-footer">
                    More info <i class="fas fa-arrow-circle-right"></i>
                </a>
            </div>
        </div>
    </div>

    <div class="row">
        <!-- Monthly Revenue Chart -->
        <div class="col-md-8">
            <div class="card">
                <div class="card-header">
                    <h3 class="card-title">Monthly Revenue (Last 12 Months)</h3>
                </div>
                <div class="card-body">
                    <canvas id="revenueChart" style="height: 300px;"></canvas>
                </div>
            </div>
        </div>

        <!-- Subscriptions by Plan -->
        <div class="col-md-4">
            <div class="card">
                <div class="card-header">
                    <h3 class="card-title">Subscriptions by Plan</h3>
                </div>
                <div class="card-body">
                    <canvas id="planChart" style="height: 300px;"></canvas>
                </div>
            </div>
        </div>
    </div>

    <div class="row mt-4">
        <!-- Plan Performance Table -->
        <div class="col-md-12">
            <div class="card">
                <div class="card-header">
                    <h3 class="card-title">Plan Performance</h3>
                </div>
                <div class="card-body">
                    <table class="table table-bordered table-striped">
                        <thead>
                            <tr>
                                <th>Plan Name</th>
                                <th>Total Subscriptions</th>
                                <th>Total Revenue</th>
                                <th>Average Revenue</th>
                                <th>Conversion Rate</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($subscriptionsByPlan as $planData)
                                <tr>
                                    <td>
                                        <strong>{{ $planData->subscriptionPlan->name ?? 'Unknown Plan' }}</strong>
                                        @if($planData->subscriptionPlan && $planData->subscriptionPlan->is_featured)
                                            <span class="badge badge-warning ml-1">Featured</span>
                                        @endif
                                    </td>
                                    <td>{{ $planData->count }}</td>
                                    <td>৳{{ number_format($planData->revenue, 0) }}</td>
                                    <td>৳{{ number_format($planData->revenue / $planData->count, 0) }}</td>
                                    <td>
                                        @php
                                            $conversionRate = $totalSubscriptions > 0 ? ($planData->count / $totalSubscriptions) * 100 : 0;
                                        @endphp
                                        {{ number_format($conversionRate, 1) }}%
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <!-- Recent Subscriptions -->
    <div class="row mt-4">
        <div class="col-md-12">
            <div class="card">
                <div class="card-header">
                    <h3 class="card-title">Recent Subscriptions</h3>
                    <div class="card-tools">
                        <a href="{{ route('admin.subscriptions.index') }}" class="btn btn-sm btn-primary">View All</a>
                    </div>
                </div>
                <div class="card-body">
                    @php
                        $recentSubscriptions = \App\Models\UserSubscription::with(['student', 'subscriptionPlan'])
                            ->latest()
                            ->limit(10)
                            ->get();
                    @endphp
                    
                    <table class="table table-sm">
                        <thead>
                            <tr>
                                <th>Student</th>
                                <th>Plan</th>
                                <th>Amount</th>
                                <th>Date</th>
                                <th>Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($recentSubscriptions as $subscription)
                                <tr>
                                    <td>{{ $subscription->student->name ?? 'Unknown' }}</td>
                                    <td>{{ $subscription->subscriptionPlan->name ?? 'Unknown Plan' }}</td>
                                    <td>৳{{ number_format($subscription->paid_amount, 0) }}</td>
                                    <td>{{ $subscription->created_at->format('M d, Y') }}</td>
                                    <td>
                                        <span class="badge {{ $subscription->status_badge_class }}">
                                            {{ $subscription->status_text }}
                                        </span>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

@push('script')
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
// Monthly Revenue Chart
const revenueCtx = document.getElementById('revenueChart').getContext('2d');
const revenueData = {
    labels: [
        @foreach($monthlyRevenue as $data)
            '{{ date("M Y", mktime(0, 0, 0, $data->month, 1, $data->year)) }}',
        @endforeach
    ],
    datasets: [{
        label: 'Revenue (৳)',
        data: [
            @foreach($monthlyRevenue as $data)
                {{ $data->revenue }},
            @endforeach
        ],
        backgroundColor: 'rgba(54, 162, 235, 0.2)',
        borderColor: 'rgba(54, 162, 235, 1)',
        borderWidth: 2,
        fill: true
    }]
};

new Chart(revenueCtx, {
    type: 'line',
    data: revenueData,
    options: {
        responsive: true,
        maintainAspectRatio: false,
        scales: {
            y: {
                beginAtZero: true,
                ticks: {
                    callback: function(value) {
                        return '৳' + value.toLocaleString();
                    }
                }
            }
        },
        plugins: {
            tooltip: {
                callbacks: {
                    label: function(context) {
                        return 'Revenue: ৳' + context.parsed.y.toLocaleString();
                    }
                }
            }
        }
    }
});

// Plan Distribution Chart
const planCtx = document.getElementById('planChart').getContext('2d');
const planData = {
    labels: [
        @foreach($subscriptionsByPlan as $planData)
            '{{ $planData->subscriptionPlan->name ?? "Unknown" }}',
        @endforeach
    ],
    datasets: [{
        data: [
            @foreach($subscriptionsByPlan as $planData)
                {{ $planData->count }},
            @endforeach
        ],
        backgroundColor: [
            '#FF6384',
            '#36A2EB',
            '#FFCE56',
            '#4BC0C0',
            '#9966FF',
            '#FF9F40'
        ]
    }]
};

new Chart(planCtx, {
    type: 'doughnut',
    data: planData,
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
</script>
@endpush
@endsection
