@extends('backend.master')
@section('content')
<div class="container-fluid overflow-auto pt-2">
    <div class="card">
        <div class="card-header d-flex justify-content-between align-items-center">
            <div>
                <h5 class="mb-0">Course Access Analytics</h5>
                <small class="text-muted">Overview of course inclusion in subscription plans</small>
            </div>
            <div>
                <a href="{{ route('admin.subscription-plans.index') }}" class="btn btn-sm btn-secondary">
                    <i class="fas fa-arrow-left"></i> Back to Plans
                </a>
            </div>
        </div>
        <div class="card-body">
            <!-- Summary Cards -->
            <div class="row mb-4">
                <div class="col-md-3">
                    <div class="card text-center" style="border-left: 4px solid #9144ff;">
                        <div class="card-body">
                            <h3 class="text-primary">{{ $analytics['all_courses_plans_count'] }}</h3>
                            <p class="mb-0">All Courses Plans</p>
                        </div>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="card text-center" style="border-left: 4px solid #28a745;">
                        <div class="card-body">
                            <h3 class="text-success">{{ $analytics['specific_courses_plans_count'] }}</h3>
                            <p class="mb-0">Specific Course Plans</p>
                        </div>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="card text-center" style="border-left: 4px solid #ffc107;">
                        <div class="card-body">
                            <h3 class="text-warning">{{ $analytics['total_active_courses'] }}</h3>
                            <p class="mb-0">Total Active Courses</p>
                        </div>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="card text-center" style="border-left: 4px solid #dc3545;">
                        <div class="card-body">
                            <h3 class="text-danger">{{ $analytics['unassigned_courses_count'] }}</h3>
                            <p class="mb-0">Unassigned Courses</p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Plans with Specific Course Selection -->
            @if($analytics['specific_courses_plans']->count() > 0)
            <div class="card mb-4">
                <div class="card-header">
                    <h6 class="mb-0"><i class="fas fa-list"></i> Plans with Specific Course Selection</h6>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-striped">
                            <thead>
                                <tr>
                                    <th>Plan Name</th>
                                    <th>Status</th>
                                    <th>Price</th>
                                    <th>Included Courses</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($analytics['specific_courses_plans'] as $plan)
                                <tr>
                                    <td>
                                        <strong>{{ $plan->name }}</strong>
                                        @if($plan->is_featured)
                                            <span class="badge badge-warning ml-2">Featured</span>
                                        @endif
                                    </td>
                                    <td>
                                        <span class="badge badge-{{ $plan->is_active ? 'success' : 'secondary' }}">
                                            {{ $plan->is_active ? 'Active' : 'Inactive' }}
                                        </span>
                                    </td>
                                    <td>{{ $plan->formatted_effective_price }}</td>
                                    <td>
                                        <span class="badge badge-info">{{ $plan->courses->count() }} courses</span>
                                    </td>
                                    <td>
                                        <a href="{{ route('admin.subscription-plans.show', $plan) }}" class="btn btn-sm btn-outline-primary">
                                            <i class="fas fa-eye"></i> View
                                        </a>
                                        <a href="{{ route('admin.subscription-plans.manage-courses', $plan) }}" class="btn btn-sm btn-outline-info">
                                            <i class="fas fa-cog"></i> Manage
                                        </a>
                                    </td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
            @endif

            <!-- Most Popular Courses in Subscription Plans -->
            @if($analytics['popular_courses']->count() > 0)
            <div class="card mb-4">
                <div class="card-header">
                    <h6 class="mb-0"><i class="fas fa-star"></i> Most Popular Courses in Subscription Plans</h6>
                </div>
                <div class="card-body">
                    <div class="row">
                        @foreach($analytics['popular_courses'] as $course)
                        <div class="col-md-6 mb-3">
                            <div class="card border-left-primary h-100">
                                <div class="card-body">
                                    <div class="d-flex justify-content-between align-items-start">
                                        <div class="flex-grow-1">
                                            <h6 class="font-weight-bold text-primary mb-1">{{ $course->title }}</h6>
                                            <p class="text-muted small mb-2">
                                                <i class="fas fa-tag"></i> {{ $course->category->name ?? 'Uncategorized' }}
                                            </p>
                                            <div class="d-flex justify-content-between align-items-center">
                                                <span class="badge badge-{{ $course->is_active ? 'success' : 'secondary' }}">
                                                    {{ $course->is_active ? 'Active' : 'Inactive' }}
                                                </span>
                                                @if($course->price)
                                                    <span class="text-success font-weight-bold">
                                                        ৳{{ number_format($course->price) }}
                                                    </span>
                                                @endif
                                            </div>
                                        </div>
                                        <div class="ml-3 text-center">
                                            <span class="badge badge-primary badge-pill">{{ $course->subscription_plans_count }}</span>
                                            <br><small class="text-muted">plans</small>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        @endforeach
                    </div>
                </div>
            </div>
            @endif

            <!-- Recommendations -->
            <div class="card">
                <div class="card-header">
                    <h6 class="mb-0"><i class="fas fa-lightbulb"></i> Recommendations</h6>
                </div>
                <div class="card-body">
                    @if($analytics['unassigned_courses_count'] > 0)
                        <div class="alert alert-warning" role="alert">
                            <i class="fas fa-exclamation-triangle mr-2"></i>
                            <strong>{{ $analytics['unassigned_courses_count'] }} courses</strong> are not included in any specific subscription plan. 
                            Consider adding them to existing plans or creating new plans that include these courses.
                        </div>
                    @endif

                    @if($analytics['all_courses_plans_count'] === 0 && $analytics['specific_courses_plans_count'] === 0)
                        <div class="alert alert-info" role="alert">
                            <i class="fas fa-info-circle mr-2"></i>
                            No subscription plans found. Create your first subscription plan to start offering course access to students.
                        </div>
                    @endif

                    @if($analytics['all_courses_plans_count'] > 0 && $analytics['specific_courses_plans_count'] > 0)
                        <div class="alert alert-success" role="alert">
                            <i class="fas fa-check-circle mr-2"></i>
                            Great! You have both "All Courses" and "Specific Courses" plans, providing flexible options for your students.
                        </div>
                    @endif

                    @if($analytics['specific_courses_plans_count'] > 0 && $analytics['popular_courses']->where('subscription_plans_count', 1)->count() > 0)
                        <div class="alert alert-info" role="alert">
                            <i class="fas fa-lightbulb mr-2"></i>
                            Some courses are only included in one subscription plan. Consider adding popular courses to multiple plans to increase their accessibility.
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>

<style>
.border-left-primary {
    border-left: 4px solid #9144ff !important;
}

.card {
    border-radius: 10px;
    box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
    margin-bottom: 1rem;
}

.badge-pill {
    font-size: 1.2em;
    padding: 0.5em 0.8em;
}
</style>
@endsection