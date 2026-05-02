@extends('backend.master')
@section('content')
<div class="container-fluid overflow-auto pt-2">
    <div class="card">
        <div class="card-header">
            <div class="row align-items-center">
                <div class="col-md-6">
                    <h4 class="mb-0">User Subscriptions</h4>
                </div>
                <div class="col-md-6 text-right">
                    <a href="{{ route('admin.subscriptions.analytics') }}" class="btn btn-sm btn-info mr-2">
                        <i class="fas fa-chart-bar mr-1"></i>Analytics
                    </a>
                    <a href="{{ route('admin.subscriptions.expiring-soon') }}" class="btn btn-sm btn-warning">
                        <i class="fas fa-exclamation-triangle mr-1"></i>Expiring Soon
                    </a>
                </div>
            </div>
        </div>
        
        <div class="card-body">
            <!-- Filters -->
            <div class="row mb-3">
                <div class="col-md-12">
                    <form method="GET" action="{{ route('admin.subscriptions.index') }}" class="form-inline">
                        <div class="form-group mr-3">
                            <label for="status" class="mr-2">Status:</label>
                            <select name="status" id="status" class="form-control form-control-sm">
                                <option value="">All Statuses</option>
                                <option value="active" {{ request('status') === 'active' ? 'selected' : '' }}>Active</option>
                                <option value="expired" {{ request('status') === 'expired' ? 'selected' : '' }}>Expired</option>
                                <option value="cancelled" {{ request('status') === 'cancelled' ? 'selected' : '' }}>Cancelled</option>
                            </select>
                        </div>
                        
                        <div class="form-group mr-3">
                            <label for="plan_id" class="mr-2">Plan:</label>
                            <select name="plan_id" id="plan_id" class="form-control form-control-sm">
                                <option value="">All Plans</option>
                                @foreach($plans as $plan)
                                    <option value="{{ $plan->id }}" {{ request('plan_id') == $plan->id ? 'selected' : '' }}>
                                        {{ $plan->name }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                        
                        <div class="form-group mr-3">
                            <label for="search" class="mr-2">Search:</label>
                            <input type="text" name="search" id="search" class="form-control form-control-sm" 
                                   placeholder="Student name or email" value="{{ request('search') }}">
                        </div>
                        
                        <button type="submit" class="btn btn-sm btn-primary mr-2">Filter</button>
                        <a href="{{ route('admin.subscriptions.index') }}" class="btn btn-sm btn-secondary">Clear</a>
                    </form>
                </div>
            </div>

            <!-- Subscriptions Table -->
            <div class="table-responsive">
                <table class="table table-bordered table-striped">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Student</th>
                            <th>Plan</th>
                            <th>Amount Paid</th>
                            <th>Start Date</th>
                            <th>Expiry Date</th>
                            <th>Status</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($subscriptions as $subscription)
                            <tr>
                                <td>{{ $subscription->id }}</td>
                                <td>
                                    <div>
                                        <strong>{{ $subscription->student->name ?? 'Unknown' }}</strong>
                                        <br>
                                        <small class="text-muted">{{ $subscription->student->email ?? 'No email' }}</small>
                                    </div>
                                </td>
                                <td>
                                    <div>
                                        <strong>{{ $subscription->subscriptionPlan->name ?? 'Unknown Plan' }}</strong>
                                        @if($subscription->subscriptionPlan && $subscription->subscriptionPlan->is_featured)
                                            <span class="badge badge-warning badge-sm ml-1">Featured</span>
                                        @endif
                                        <br>
                                        <small class="text-muted">
                                            {{ $subscription->subscriptionPlan->duration_text ?? 'Unknown Duration' }}
                                        </small>
                                    </div>
                                </td>
                                <td>৳{{ number_format($subscription->paid_amount, 0) }}</td>
                                <td>{{ $subscription->starts_at->format('M d, Y') }}</td>
                                <td>
                                    @if($subscription->is_lifetime)
                                        <span class="badge badge-success">Lifetime</span>
                                    @else
                                        {{ $subscription->expires_at ? $subscription->expires_at->format('M d, Y') : 'N/A' }}
                                        @if($subscription->expires_at && $subscription->expires_at->isPast() && $subscription->status === 'active')
                                            <br><small class="text-danger">Expired</small>
                                        @elseif($subscription->expires_at && $subscription->expires_at->diffInDays(now()) <= 7 && $subscription->status === 'active')
                                            <br><small class="text-warning">Expires Soon</small>
                                        @endif
                                    @endif
                                </td>
                                <td>
                                    <span class="badge {{ $subscription->status_badge_class }}">
                                        {{ $subscription->status_text }}
                                    </span>
                                </td>
                                <td>
                                    <div class="btn-group" role="group">
                                        <a href="{{ route('admin.subscriptions.show', $subscription) }}" 
                                           class="btn btn-sm btn-info" title="View Details">
                                            <i class="fas fa-eye"></i>
                                        </a>
                                        
                                        @if($subscription->status === 'active' && !$subscription->is_lifetime)
                                            <button type="button" class="btn btn-sm btn-warning" 
                                                    onclick="showExtendModal({{ $subscription->id }})" title="Extend">
                                                <i class="fas fa-clock"></i>
                                            </button>
                                        @endif
                                        
                                        @if($subscription->status === 'active')
                                            <button type="button" class="btn btn-sm btn-danger" 
                                                    onclick="showCancelModal({{ $subscription->id }})" title="Cancel">
                                                <i class="fas fa-times"></i>
                                            </button>
                                        @elseif($subscription->status === 'cancelled' && !$subscription->is_expired)
                                            <form action="{{ route('admin.subscriptions.reactivate', $subscription) }}" 
                                                  method="POST" style="display: inline;">
                                                @csrf
                                                <button type="submit" class="btn btn-sm btn-success" 
                                                        onclick="return confirm('Are you sure you want to reactivate this subscription?')" 
                                                        title="Reactivate">
                                                    <i class="fas fa-play"></i>
                                                </button>
                                            </form>
                                        @endif
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="8" class="text-center py-4">
                                    <i class="fas fa-inbox fa-3x text-muted mb-3"></i>
                                    <h5 class="text-muted">No subscriptions found</h5>
                                    <p class="text-muted">No subscriptions match your current filters.</p>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <!-- Pagination -->
            @if($subscriptions->hasPages())
                <div class="d-flex justify-content-center">
                    {{ $subscriptions->appends(request()->query())->links() }}
                </div>
            @endif
        </div>
    </div>
</div>

<!-- Cancel Modal -->
<div class="modal fade" id="cancelModal" tabindex="-1" role="dialog">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Cancel Subscription</h5>
                <button type="button" class="close" data-dismiss="modal">
                    <span>&times;</span>
                </button>
            </div>
            <form id="cancelForm" method="POST">
                @csrf
                <div class="modal-body">
                    <div class="form-group">
                        <label for="reason">Cancellation Reason (Optional)</label>
                        <textarea name="reason" id="reason" class="form-control" rows="3" 
                                  placeholder="Enter reason for cancellation..."></textarea>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                    <button type="submit" class="btn btn-danger">Cancel Subscription</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Extend Modal -->
<div class="modal fade" id="extendModal" tabindex="-1" role="dialog">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Extend Subscription</h5>
                <button type="button" class="close" data-dismiss="modal">
                    <span>&times;</span>
                </button>
            </div>
            <form id="extendForm" method="POST">
                @csrf
                <div class="modal-body">
                    <div class="form-group">
                        <label for="extend_months">Extend by (months)</label>
                        <select name="extend_months" id="extend_months" class="form-control" required>
                            <option value="1">1 Month</option>
                            <option value="3">3 Months</option>
                            <option value="6">6 Months</option>
                            <option value="12">12 Months</option>
                        </select>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                    <button type="submit" class="btn btn-warning">Extend Subscription</button>
                </div>
            </form>
        </div>
    </div>
</div>

@push('script')
<script>
function showCancelModal(subscriptionId) {
    const form = document.getElementById('cancelForm');
    form.action = `/admin/subscriptions/${subscriptionId}/cancel`;
    $('#cancelModal').modal('show');
}

function showExtendModal(subscriptionId) {
    const form = document.getElementById('extendForm');
    form.action = `/admin/subscriptions/${subscriptionId}/extend`;
    $('#extendModal').modal('show');
}
</script>
@endpush
@endsection
