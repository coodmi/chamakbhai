@extends('backend.master')
@section('content')
<div class="container-fluid overflow-auto pt-2">
    <div class="card">
        <div class="card-header d-flex justify-content-between align-items-center">
            <div>
                <h5 class="mb-0">{{ $plan->name }}</h5>
                <small class="text-muted">Subscription Plan Details</small>
            </div>
            <div>
                <a href="{{ route('admin.subscription-plans.index') }}" class="btn btn-sm btn-secondary mr-2">
                    <i class="fas fa-arrow-left"></i> Back to Plans
                </a>
                <a href="{{ route('admin.subscription-plans.manage-courses', $plan) }}" class="btn btn-sm btn-info mr-2">
                    <i class="fas fa-graduation-cap"></i> Manage Courses
                </a>
                <a href="{{ route('admin.subscription-plans.edit', $plan) }}" class="btn btn-sm btn-warning">
                    <i class="fas fa-edit"></i> Edit Plan
                </a>
            </div>
        </div>
        <div class="card-body">
            <!-- Plan Overview -->
            <div class="row mb-4">
                <div class="col-md-3">
                    <div class="card text-center" style="border-left: 4px solid #9144ff;">
                        <div class="card-body">
                            <h3 class="text-primary">{{ $plan->formatted_effective_price }}</h3>
                            <p class="mb-0">Effective Price</p>
                        </div>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="card text-center" style="border-left: 4px solid #28a745;">
                        <div class="card-body">
                            <h3 class="text-success">{{ $plan->active_subscriptions_count ?? 0 }}</h3>
                            <p class="mb-0">Active Subscriptions</p>
                        </div>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="card text-center" style="border-left: 4px solid #ffc107;">
                        <div class="card-body">
                            <h3 class="text-warning">{{ $plan->duration_text }}</h3>
                            <p class="mb-0">Duration</p>
                        </div>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="card text-center" style="border-left: 4px solid #17a2b8;">
                        <div class="card-body">
                            <h3 class="text-info">{{ $plan->sort_order }}</h3>
                            <p class="mb-0">Sort Order</p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Plan Information -->
            <div class="row mb-4">
                <div class="col-md-6">
                    <div class="card">
                        <div class="card-header" style="background-color: rgba(145, 68, 255, 0.1);">
                            <h6 class="mb-0"><i class="fas fa-info-circle"></i> Plan Information</h6>
                        </div>
                        <div class="card-body">
                            <table class="table table-borderless">
                                <tr>
                                    <td><strong>Name:</strong></td>
                                    <td>{{ $plan->name }}</td>
                                </tr>
                                <tr>
                                    <td><strong>Description:</strong></td>
                                    <td>{{ $plan->description ?? 'No description available' }}</td>
                                </tr>
                                <tr>
                                    <td><strong>Status:</strong></td>
                                    <td>
                                        @if($plan->is_active)
                                            <span class="badge badge-success">
                                                <i class="fas fa-check-circle"></i> Active
                                            </span>
                                        @else
                                            <span class="badge badge-secondary">
                                                <i class="fas fa-pause-circle"></i> Inactive
                                            </span>
                                        @endif
                                    </td>
                                </tr>
                                <tr>
                                    <td><strong>Featured:</strong></td>
                                    <td>
                                        @if($plan->is_featured)
                                            <span class="badge badge-warning">
                                                <i class="fas fa-star"></i> Featured
                                            </span>
                                        @else
                                            <span class="badge badge-light">
                                                <i class="fas fa-star-o"></i> Not Featured
                                            </span>
                                        @endif
                                    </td>
                                </tr>
                                <tr>
                                    <td><strong>Type:</strong></td>
                                    <td>
                                        @if($plan->is_lifetime)
                                            <span class="badge badge-info">
                                                <i class="fas fa-infinity"></i> Lifetime
                                            </span>
                                        @else
                                            <span class="badge badge-primary">
                                                <i class="fas fa-calendar"></i> {{ $plan->duration_text }}
                                            </span>
                                        @endif
                                    </td>
                                </tr>
                                <tr>
                                    <td><strong>Created:</strong></td>
                                    <td>{{ $plan->created_at->format('F d, Y \a\t g:i A') }}</td>
                                </tr>
                            </table>
                        </div>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="card">
                        <div class="card-header" style="background-color: rgba(40, 167, 69, 0.1);">
                            <h6 class="mb-0"><i class="fas fa-dollar-sign"></i> Pricing Details</h6>
                        </div>
                        <div class="card-body">
                            <table class="table table-borderless">
                                <tr>
                                    <td><strong>Original Price:</strong></td>
                                    <td>{{ $plan->formatted_price }}</td>
                                </tr>
                                @if($plan->discount_price)
                                <tr>
                                    <td><strong>Discount Price:</strong></td>
                                    <td>{{ $plan->formatted_discount_price }}</td>
                                </tr>
                                <tr>
                                    <td><strong>Discount:</strong></td>
                                    <td>
                                        <span class="badge badge-success">
                                            {{ $plan->discount_percentage }}% OFF
                                        </span>
                                    </td>
                                </tr>
                                @endif
                                <tr>
                                    <td><strong>Effective Price:</strong></td>
                                    <td>
                                        <h5 class="text-primary mb-0">{{ $plan->formatted_effective_price }}</h5>
                                    </td>
                                </tr>
                                @if($plan->duration_months)
                                <tr>
                                    <td><strong>Duration:</strong></td>
                                    <td>{{ $plan->duration_months }} months</td>
                                </tr>
                                @endif
                            </table>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Plan Features -->
            @if($plan->features && count($plan->features) > 0)
            <div class="card mb-4">
                <div class="card-header" style="background-color: rgba(23, 162, 184, 0.1);">
                    <h6 class="mb-0"><i class="fas fa-list"></i> Plan Features</h6>
                </div>
                <div class="card-body">
                    <div class="row">
                        @foreach($plan->features as $feature)
                        <div class="col-md-6 mb-2">
                            <div class="d-flex align-items-center">
                                <i class="fas fa-check text-success mr-2"></i>
                                <span>{{ $feature }}</span>
                            </div>
                        </div>
                        @endforeach
                    </div>
                </div>
            </div>
            @endif

            <!-- Course Access Information -->
            <div class="card mb-4">
                <div class="card-header" style="background-color: rgba(145, 68, 255, 0.1);">
                    <div class="d-flex justify-content-between align-items-center">
                        <h6 class="mb-0"><i class="fas fa-graduation-cap"></i> Course Access</h6>
                        <a href="{{ route('admin.subscription-plans.manage-courses', $plan) }}" class="btn btn-sm btn-outline-primary">
                            <i class="fas fa-cog"></i> Manage Courses
                        </a>
                    </div>
                </div>
                <div class="card-body">
                    @if($accessType === 'all')
                        <div class="alert alert-info d-flex align-items-center" role="alert">
                            <i class="fas fa-infinity fa-2x mr-3"></i>
                            <div>
                                <h5 class="mb-1">All Courses Access</h5>
                                <p class="mb-0">This subscription plan provides access to all active courses ({{ $totalActiveCourses }} courses).</p>
                            </div>
                        </div>
                    @else
                        <div class="alert alert-primary d-flex align-items-center" role="alert">
                            <i class="fas fa-list fa-2x mr-3"></i>
                            <div>
                                <h5 class="mb-1">Selected Courses ({{ $includedCourses->count() }})</h5>
                                <p class="mb-0">This subscription plan provides access to {{ $includedCourses->count() }} specifically selected courses.</p>
                            </div>
                        </div>
                        
                        @if($includedCourses->count() > 0)
                            <div class="row">
                                @foreach($includedCourses as $course)
                                    <div class="col-md-6 mb-3">
                                        <div class="card border-left-primary h-100">
                                            <div class="card-body">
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
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        @else
                            <div class="alert alert-warning mt-3" role="alert">
                                <i class="fas fa-exclamation-triangle mr-2"></i>
                                No courses have been specifically selected for this plan. Consider adding courses or changing to "All Courses" access.
                            </div>
                        @endif
                    @endif
                </div>
            </div>

            <!-- Active Subscriptions -->
            @if(isset($activeSubscriptions) && $activeSubscriptions->count() > 0)
            <div class="card">
                <div class="card-header" style="background-color: rgba(255, 193, 7, 0.1);">
                    <h6 class="mb-0"><i class="fas fa-users"></i> Active Subscriptions ({{ $activeSubscriptions->count() }})</h6>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-striped">
                            <thead>
                                <tr>
                                    <th>#</th>
                                    <th>User Name</th>
                                    <th>Email</th>
                                    <th>Start Date</th>
                                    <th>End Date</th>
                                    <th>Amount Paid</th>
                                    <th>Status</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($activeSubscriptions as $subscription)
                                    <tr>
                                        <td>{{ $loop->iteration }}</td>
                                        <td>
                                            <strong>{{ $subscription->user->name ?? 'N/A' }}</strong>
                                        </td>
                                        <td>{{ $subscription->user->email ?? 'N/A' }}</td>
                                        <td>{{ $subscription->start_date ? $subscription->start_date->format('M d, Y') : 'N/A' }}</td>
                                        <td>{{ $subscription->end_date ? $subscription->end_date->format('M d, Y') : 'Lifetime' }}</td>
                                        <td>
                                            <span class="badge badge-success">
                                                ৳{{ number_format($subscription->amount_paid, 2) }}
                                            </span>
                                        </td>
                                        <td>
                                            <span class="badge badge-primary">{{ ucfirst($subscription->status) }}</span>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
            @else
            <div class="card">
                <div class="card-body text-center text-muted py-4">
                    <i class="fas fa-users-slash fa-3x mb-3"></i>
                    <p>No active subscriptions for this plan yet.</p>
                </div>
            </div>
            @endif
        </div>
    </div>
</div>

<style>
.card {
    border-radius: 10px;
    box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
    margin-bottom: 1rem;
}

.table td {
    vertical-align: middle;
}

.badge {
    border-radius: 20px;
}
</style>
@endsection