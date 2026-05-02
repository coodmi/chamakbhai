@extends('backend.master')

@section('title', 'Installment Plans')

@section('content')
<div class="container-fluid">
    <!-- Page Header -->
    <div class="row mb-4">
        <div class="col-12">
            <div class="d-flex justify-content-between align-items-center">
                <h2 class="mb-0">Installment Plans Management</h2>
                <div>
                    <a href="{{ route('admin.installments.create') }}" class="btn btn-primary">
                        <i class="fas fa-plus"></i> Create New Plan
                    </a>
                    <a href="{{ route('admin.installments.dashboard') }}" class="btn btn-info">
                        <i class="fas fa-chart-bar"></i> Dashboard
                    </a>
                </div>
            </div>
        </div>
    </div>

    <!-- Filter Card -->
    <div class="card mb-4">
        <div class="card-body">
            <form method="GET" class="row">
                <div class="col-md-3">
                    <select name="status" class="form-control">
                        <option value="">All Statuses</option>
                        <option value="active" {{ request('status') == 'active' ? 'selected' : '' }}>Active</option>
                        <option value="completed" {{ request('status') == 'completed' ? 'selected' : '' }}>Completed</option>
                        <option value="overdue" {{ request('status') == 'overdue' ? 'selected' : '' }}>Overdue</option>
                        <option value="cancelled" {{ request('status') == 'cancelled' ? 'selected' : '' }}>Cancelled</option>
                    </select>
                </div>
                <div class="col-md-3">
                    <select name="student_id" class="form-control">
                        <option value="">All Students</option>
                        @foreach($students as $student)
                            <option value="{{ $student->id }}" {{ request('student_id') == $student->id ? 'selected' : '' }}>
                                {{ $student->name }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-3">
                    <select name="course_id" class="form-control">
                        <option value="">All Courses</option>
                        @foreach($courses as $course)
                            <option value="{{ $course->id }}" {{ request('course_id') == $course->id ? 'selected' : '' }}>
                                {{ $course->title }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-3">
                    <button type="submit" class="btn btn-primary">Filter</button>
                    <a href="{{ route('admin.installments.index') }}" class="btn btn-secondary">Reset</a>
                </div>
            </form>
        </div>
    </div>

    <!-- Installment Plans Table -->
    <div class="card">
        <div class="card-header">
            <h5 class="card-title mb-0">Installment Plans ({{ $installmentPlans->total() }} total)</h5>
        </div>
        <div class="card-body">
            @if($installmentPlans->count() > 0)
                <div class="table-responsive">
                    <table class="table table-striped table-hover">
                        <thead class="thead-dark">
                            <tr>
                                <th>ID</th>
                                <th>Student</th>
                                <th>Course</th>
                                <th>Total Amount</th>
                                <th>Progress</th>
                                <th>Status</th>
                                <th>Next Payment</th>
                                <th>Created</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($installmentPlans as $plan)
                            <tr>
                                <td>
                                    <strong>#{{ $plan->id }}</strong>
                                </td>
                                <td>
                                    <div>
                                        <strong>{{ $plan->student?->name }}</strong><br>
                                        <small class="text-muted">{{ $plan->student?->email }}</small>
                                    </div>
                                </td>
                                <td>
                                    <div>
                                        <strong>{{ $plan->course->title }}</strong><br>
                                        <small class="text-muted">{{ ucfirst($plan->frequency) }} payments</small>
                                    </div>
                                </td>
                                <td>
                                    <div>
                                        <strong>৳{{ number_format($plan->total_amount, 0) }}</strong><br>
                                        <small class="text-success">Paid: ৳{{ number_format($plan->paid_amount, 0) }}</small><br>
                                        <small class="text-warning">Remaining: ৳{{ number_format($plan->remaining_amount, 0) }}</small>
                                    </div>
                                </td>
                                <td>
                                    <div>
                                        <div class="progress mb-1" style="height: 8px;">
                                            <div class="progress-bar bg-{{ $plan->status === 'completed' ? 'success' : 'primary' }}" 
                                                 style="width: {{ $plan->progress_percentage }}%"></div>
                                        </div>
                                        <small>{{ $plan->paid_installments }}/{{ $plan->total_installments }} ({{ number_format($plan->progress_percentage, 1) }}%)</small>
                                    </div>
                                </td>
                                <td>
                                    <span class="badge badge-{{ $plan->status === 'active' ? 'success' : ($plan->status === 'overdue' ? 'danger' : ($plan->status === 'completed' ? 'primary' : 'secondary')) }} badge-pill">
                                        {{ ucfirst($plan->status) }}
                                    </span>
                                </td>
                                <td>
                                    @if($plan->next_payment)
                                        <div>
                                            <strong>৳{{ number_format($plan->next_payment->amount, 0) }}</strong><br>
                                            <small class="text-muted">{{ $plan->next_payment->due_date->format('M d, Y') }}</small>
                                            @if($plan->next_payment->due_date->isPast())
                                                <br><span class="badge badge-danger badge-sm">Overdue</span>
                                            @elseif($plan->next_payment->due_date->isToday())
                                                <br><span class="badge badge-warning badge-sm">Due Today</span>
                                            @endif
                                        </div>
                                    @else
                                        <span class="text-muted">-</span>
                                    @endif
                                </td>
                                <td>
                                    <small>{{ $plan->created_at->format('M d, Y') }}</small>
                                </td>
                                <td>
                                    <div class="btn-group" role="group">
                                        <a href="{{ route('admin.installments.show', $plan->id) }}" 
                                           class="btn btn-sm btn-info" title="View Details">
                                            <i class="fas fa-eye"></i>
                                        </a>
                                        @if($plan->status === 'active')
                                        <button type="button" class="btn btn-sm btn-warning" 
                                                data-toggle="modal" data-target="#statusModal{{ $plan->id }}" title="Update Status">
                                            <i class="fas fa-edit"></i>
                                        </button>
                                        @endif
                                    </div>

                                    <!-- Status Update Modal -->
                                    <div class="modal fade" id="statusModal{{ $plan->id }}" tabindex="-1">
                                        <div class="modal-dialog">
                                            <div class="modal-content">
                                                <form method="POST" action="{{ route('admin.installments.update-status', $plan->id) }}">
                                                    @csrf
                                                    <div class="modal-header">
                                                        <h5 class="modal-title">Update Plan Status</h5>
                                                        <button type="button" class="close" data-dismiss="modal">
                                                            <span>&times;</span>
                                                        </button>
                                                    </div>
                                                    <div class="modal-body">
                                                        <div class="form-group">
                                                            <label>Status</label>
                                                            <select name="status" class="form-control" required>
                                                                <option value="active" {{ $plan->status === 'active' ? 'selected' : '' }}>Active</option>
                                                                <option value="completed" {{ $plan->status === 'completed' ? 'selected' : '' }}>Completed</option>
                                                                <option value="overdue" {{ $plan->status === 'overdue' ? 'selected' : '' }}>Overdue</option>
                                                                <option value="cancelled" {{ $plan->status === 'cancelled' ? 'selected' : '' }}>Cancelled</option>
                                                            </select>
                                                        </div>
                                                        <div class="form-group">
                                                            <label>Notes</label>
                                                            <textarea name="notes" class="form-control" rows="3">{{ $plan->notes }}</textarea>
                                                        </div>
                                                    </div>
                                                    <div class="modal-footer">
                                                        <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancel</button>
                                                        <button type="submit" class="btn btn-primary">Update Status</button>
                                                    </div>
                                                </form>
                                            </div>
                                        </div>
                                    </div>
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                <!-- Pagination -->
                <div class="d-flex justify-content-center mt-4">
                    {{ $installmentPlans->appends(request()->query())->links() }}
                </div>
            @else
                <div class="text-center py-5">
                    <i class="fas fa-calendar-alt fa-3x text-muted mb-3"></i>
                    <h5 class="text-muted">No Installment Plans Found</h5>
                    <p class="text-muted">No installment plans match your current filters.</p>
                    <a href="{{ route('admin.installments.create') }}" class="btn btn-primary">
                        <i class="fas fa-plus"></i> Create First Plan
                    </a>
                </div>
            @endif
        </div>
    </div>
</div>

<style>
.badge-pill {
    border-radius: 50px;
}
.progress {
    background-color: #e9ecef;
}
.table th {
    border-top: none;
    font-weight: 600;
}
.btn-group .btn {
    margin-right: 2px;
}
</style>
@endsection
