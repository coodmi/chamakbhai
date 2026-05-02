@extends('backend.master')
@section('content')
<div class="container-fluid overflow-auto pt-2">
    <div class="card">
        <div class="card-header">
            Subscription Plans
            <div class="float-right">
                <a href="{{ route('admin.subscription-plans.course-analytics') }}" class="btn btn-sm btn-info mr-2">
                    <i class="fas fa-chart-bar"></i> Course Analytics
                </a>
                <a href="{{ route('admin.subscription-plans.create') }}" class="btn btn-sm btn-primary">
                    <i class="fas fa-plus"></i> Add New Plan
                </a>
            </div>
        </div>
        <div class="card-body">
            <table id="subscriptionPlansList" class="table table-bordered table-striped">
                <thead>
                    <tr>
                        <th>SL</th>
                        <th>Name</th>
                        <th>Duration</th>
                        <th>Price</th>
                        <th>Effective Price</th>
                        <th>Course Access</th>
                        <th>Active Subscriptions</th>
                        <th>Status</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($plans as $plan)
                        <tr>
                            <td>{{ $loop->iteration }}</td>
                            <td>
                                <strong>{{ $plan->name }}</strong>
                                @if($plan->is_featured)
                                    <span class="badge badge-warning ml-1">Featured</span>
                                @endif
                            </td>
                            <td>
                                <span class="badge badge-info">{{ $plan->duration_text }}</span>
                            </td>
                            <td>{{ $plan->formatted_price }}</td>
                            <td>
                                {{ $plan->formatted_effective_price }}
                                @if($plan->has_discount)
                                    <small class="text-muted">
                                        <del>{{ $plan->formatted_price }}</del>
                                        <span class="text-success">({{ $plan->discount_percentage }}% off)</span>
                                    </small>
                                @endif
                            </td>
                            <td>
                                @if($plan->includesAllCourses())
                                    <span class="badge badge-info">
                                        <i class="fas fa-infinity"></i> All Courses
                                    </span>
                                @else
                                    <span class="badge badge-primary">
                                        <i class="fas fa-list"></i> {{ $plan->courses->count() }} Selected
                                    </span>
                                @endif
                            </td>
                            <td>
                                <span class="badge badge-success">{{ $plan->active_subscriptions_count ?? 0 }}</span>
                            </td>
                            <td>
                                @if($plan->is_active)
                                    <a href="{{ route('admin.subscription-plans.toggle-status', $plan) }}" 
                                       class="badge badge-success"
                                       onclick="return confirm('Are you sure you want to deactivate this plan?')">Active</a>
                                @else
                                    <a href="{{ route('admin.subscription-plans.toggle-status', $plan) }}" 
                                       class="badge badge-danger"
                                       onclick="return confirm('Are you sure you want to activate this plan?')">Inactive</a>
                                @endif
                            </td>
                            <td>
                                <span class="d-flex justify-content-center align-items-center">
                                    <a href="{{ route('admin.subscription-plans.show', $plan) }}" 
                                       class="btn btn-sm btn-warning mr-2" title="View Details">
                                        <i class="fa fa-eye text-light"></i>
                                    </a>
                                    <a href="{{ route('admin.subscription-plans.edit', $plan) }}" 
                                       class="btn btn-sm btn-info mr-2" title="Edit">
                                        <i class="fa fa-pen text-light"></i>
                                    </a>
                                    <a href="{{ route('admin.subscription-plans.manage-courses', $plan) }}" 
                                       class="btn btn-sm btn-success mr-2" title="Manage Courses">
                                        <i class="fas fa-graduation-cap text-light"></i>
                                    </a>
                                    <form action="{{ route('admin.subscription-plans.destroy', $plan) }}" 
                                          method="POST" 
                                          style="display: inline-block;"
                                          onsubmit="return confirm('Are you sure you want to delete this plan? This action cannot be undone.')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-danger" title="Delete">
                                            <i class="fa fa-trash text-light"></i>
                                        </button>
                                    </form>
                                </span>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
            
            @if($plans->hasPages())
                <div class="d-flex justify-content-center">
                    {{ $plans->links() }}
                </div>
            @endif
        </div>
    </div>
</div>

@push('script')
<script>
    $(document).ready(function() {
        $('#subscriptionPlansList').DataTable({
            "paging": false,
            "searching": true,
            "ordering": true,
            "info": false,
            "responsive": true,
            "order": [[ 0, "asc" ]]
        });
    });
</script>
@endpush
@endsection
