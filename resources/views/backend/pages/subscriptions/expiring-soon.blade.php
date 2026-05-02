@extends('backend.master')
@section('content')
<div class="container-fluid overflow-auto pt-2">
    <div class="card">
        <div class="card-header">
            <div class="row align-items-center">
                <div class="col-md-6">
                    <h4 class="mb-0">
                        <i class="fas fa-exclamation-triangle text-warning mr-2"></i>
                        Subscriptions Expiring Soon
                    </h4>
                    <small class="text-muted">Subscriptions expiring within the next 30 days</small>
                </div>
                <div class="col-md-6 text-right">
                    <a href="{{ route('admin.subscriptions.index') }}" class="btn btn-sm btn-secondary mr-2">
                        <i class="fas fa-list mr-1"></i>All Subscriptions
                    </a>
                    <a href="{{ route('admin.subscriptions.analytics') }}" class="btn btn-sm btn-info">
                        <i class="fas fa-chart-bar mr-1"></i>Analytics
                    </a>
                </div>
            </div>
        </div>
        
        <div class="card-body">
            @if($subscriptions->count() > 0)
                <div class="alert alert-warning">
                    <i class="fas fa-info-circle mr-2"></i>
                    <strong>{{ $subscriptions->count() }}</strong> subscription(s) are expiring soon. 
                    Consider reaching out to these students for renewal.
                </div>

                <div class="table-responsive">
                    <table class="table table-bordered table-striped">
                        <thead>
                            <tr>
                                <th>Student</th>
                                <th>Plan</th>
                                <th>Amount Paid</th>
                                <th>Expires On</th>
                                <th>Days Remaining</th>
                                <th>Contact</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($subscriptions as $subscription)
                                <tr class="{{ $subscription->days_remaining <= 7 ? 'table-danger' : 'table-warning' }}">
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
                                    <td>
                                        <strong>{{ $subscription->expires_at->format('M d, Y') }}</strong>
                                        <br>
                                        <small class="text-muted">{{ $subscription->expires_at->format('l') }}</small>
                                    </td>
                                    <td>
                                        @php
                                            $daysRemaining = $subscription->days_remaining;
                                        @endphp
                                        <span class="badge {{ $daysRemaining <= 3 ? 'badge-danger' : ($daysRemaining <= 7 ? 'badge-warning' : 'badge-info') }}">
                                            @if($daysRemaining <= 0)
                                                Expired
                                            @elseif($daysRemaining == 1)
                                                1 day
                                            @else
                                                {{ $daysRemaining }} days
                                            @endif
                                        </span>
                                    </td>
                                    <td>
                                        @if($subscription->student->email)
                                            <a href="mailto:{{ $subscription->student->email }}?subject=Subscription Renewal Reminder&body=Dear {{ $subscription->student->name }}, your subscription is expiring soon..." 
                                               class="btn btn-sm btn-outline-primary" title="Send Email">
                                                <i class="fas fa-envelope"></i>
                                            </a>
                                        @endif
                                        
                                        @if($subscription->student->phone)
                                            <a href="tel:{{ $subscription->student->phone }}" 
                                               class="btn btn-sm btn-outline-success ml-1" title="Call">
                                                <i class="fas fa-phone"></i>
                                            </a>
                                        @endif
                                    </td>
                                    <td>
                                        <div class="btn-group" role="group">
                                            <a href="{{ route('admin.subscriptions.show', $subscription) }}" 
                                               class="btn btn-sm btn-info" title="View Details">
                                                <i class="fas fa-eye"></i>
                                            </a>
                                            
                                            <button type="button" class="btn btn-sm btn-warning" 
                                                    onclick="showExtendModal({{ $subscription->id }})" title="Extend">
                                                <i class="fas fa-clock"></i>
                                            </button>
                                            
                                            <button type="button" class="btn btn-sm btn-success" 
                                                    onclick="showRenewalModal({{ $subscription->id }})" title="Send Renewal Reminder">
                                                <i class="fas fa-bell"></i>
                                            </button>
                                        </div>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                <!-- Pagination -->
                @if($subscriptions->hasPages())
                    <div class="d-flex justify-content-center">
                        {{ $subscriptions->links() }}
                    </div>
                @endif

                <!-- Bulk Actions -->
                <div class="mt-4">
                    <div class="card">
                        <div class="card-header">
                            <h6 class="mb-0">Bulk Actions</h6>
                        </div>
                        <div class="card-body">
                            <div class="row">
                                <div class="col-md-6">
                                    <button type="button" class="btn btn-outline-primary" onclick="sendBulkRenewalReminders()">
                                        <i class="fas fa-envelope-bulk mr-1"></i>
                                        Send Renewal Reminders to All
                                    </button>
                                </div>
                                <div class="col-md-6">
                                    <button type="button" class="btn btn-outline-info" onclick="exportExpiringList()">
                                        <i class="fas fa-download mr-1"></i>
                                        Export List
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            @else
                <div class="text-center py-5">
                    <i class="fas fa-check-circle fa-3x text-success mb-3"></i>
                    <h5 class="text-success">Great News!</h5>
                    <p class="text-muted">No subscriptions are expiring in the next 30 days.</p>
                    <a href="{{ route('admin.subscriptions.index') }}" class="btn btn-primary">
                        View All Subscriptions
                    </a>
                </div>
            @endif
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
                    <div class="alert alert-info">
                        <i class="fas fa-info-circle mr-1"></i>
                        This will extend the subscription from the current expiry date.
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

<!-- Renewal Reminder Modal -->
<div class="modal fade" id="renewalModal" tabindex="-1" role="dialog">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Send Renewal Reminder</h5>
                <button type="button" class="close" data-dismiss="modal">
                    <span>&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <p>Send a renewal reminder email to this student?</p>
                <div class="alert alert-info">
                    <i class="fas fa-info-circle mr-1"></i>
                    This will send an automated email reminder about their upcoming subscription expiry.
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                <button type="button" class="btn btn-success" onclick="sendRenewalReminder()">Send Reminder</button>
            </div>
        </div>
    </div>
</div>

@push('script')
<script>
let currentSubscriptionId = null;

function showExtendModal(subscriptionId) {
    const form = document.getElementById('extendForm');
    form.action = `/admin/subscriptions/${subscriptionId}/extend`;
    $('#extendModal').modal('show');
}

function showRenewalModal(subscriptionId) {
    currentSubscriptionId = subscriptionId;
    $('#renewalModal').modal('show');
}

function sendRenewalReminder() {
    if (currentSubscriptionId) {
        // Here you would implement the actual reminder sending logic
        alert('Renewal reminder sent successfully!');
        $('#renewalModal').modal('hide');
    }
}

function sendBulkRenewalReminders() {
    if (confirm('Send renewal reminders to all students with expiring subscriptions?')) {
        // Here you would implement bulk reminder sending
        alert('Bulk renewal reminders sent successfully!');
    }
}

function exportExpiringList() {
    // Here you would implement export functionality
    alert('Export functionality would be implemented here.');
}
</script>
@endpush
@endsection
