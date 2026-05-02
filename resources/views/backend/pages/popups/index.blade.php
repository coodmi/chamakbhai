@extends('backend.master')
@section('content')
<div class="container-fluid overflow-auto pt-2">
    <div class="card">
        <div class="card-header d-flex justify-content-between align-items-center">
            <h5 class="mb-0">Popup Management</h5>
            <a href="{{ route('admin.popups.create') }}" class="btn btn-primary btn-sm">
                <i class="fas fa-plus"></i> Create New Popup
            </a>
        </div>
        <div class="card-body">
            <!-- Filters Section -->
            <div class="row mb-3">
                <div class="col-12">
                    <form method="GET" action="{{ route('admin.popups.index') }}" class="row g-3">
                        <div class="col-md-3">
                            <label for="search" class="form-label">Search</label>
                            <input type="text" class="form-control form-control-sm" id="search" name="search"
                                   value="{{ request('search') }}" placeholder="Search by title or content...">
                        </div>
                        <div class="col-md-2">
                            <label for="status" class="form-label">Status</label>
                            <select class="form-control form-control-sm" id="status" name="status">
                                <option value="">All Status</option>
                                <option value="active" {{ request('status') == 'active' ? 'selected' : '' }}>Active</option>
                                <option value="inactive" {{ request('status') == 'inactive' ? 'selected' : '' }}>Inactive</option>
                            </select>
                        </div>
                        <div class="col-md-2">
                            <label for="trigger_type" class="form-label">Trigger Type</label>
                            <select class="form-control form-control-sm" id="trigger_type" name="trigger_type">
                                <option value="">All Types</option>
                                <option value="time" {{ request('trigger_type') == 'time' ? 'selected' : '' }}>Time-based</option>
                                <option value="scroll" {{ request('trigger_type') == 'scroll' ? 'selected' : '' }}>Scroll-based</option>
                                <option value="both" {{ request('trigger_type') == 'both' ? 'selected' : '' }}>Both</option>
                            </select>
                        </div>
                        <div class="col-md-1 d-flex align-items-end">
                            <button type="submit" class="btn btn-primary btn-sm me-2">
                                <i class="fas fa-search"></i> Filter
                            </button>
                        </div>
                    </form>
                    @if(request()->hasAny(['search', 'status', 'trigger_type']))
                        <div class="mt-2">
                            <a href="{{ route('admin.popups.index') }}" class="btn btn-secondary btn-sm">
                                <i class="fas fa-times"></i> Clear Filters
                            </a>
                        </div>
                    @endif
                </div>
            </div>

            <!-- Analytics Summary -->
            @php
                $totalViews = $popups->sum('views_count');
                $totalSubmissions = $popups->sum('submissions_count');
                $conversionRate = $totalViews > 0 ? round(($totalSubmissions / $totalViews) * 100, 2) : 0;
            @endphp
            <div class="row mb-4">
                <div class="col-md-3">
                    <div class="card bg-primary text-white">
                        <div class="card-body text-center">
                            <h4 class="mb-1">{{ $popups->count() }}</h4>
                            <small>Total Popups</small>
                        </div>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="card bg-info text-white">
                        <div class="card-body text-center">
                            <h4 class="mb-1">{{ number_format($totalViews) }}</h4>
                            <small>Total Views</small>
                        </div>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="card bg-success text-white">
                        <div class="card-body text-center">
                            <h4 class="mb-1">{{ number_format($totalSubmissions) }}</h4>
                            <small>Total Submissions</small>
                        </div>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="card bg-warning text-white">
                        <div class="card-body text-center">
                            <h4 class="mb-1">{{ $conversionRate }}%</h4>
                            <small>Conversion Rate</small>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Popups Table -->
            <div class="table-responsive">
                <table class="table table-striped table-hover">
                    <thead class="table-dark">
                        <tr>
                            <th>Title</th>
                            <th>Status</th>
                            <th>Trigger</th>
                            <th>Views</th>
                            <th>Submissions</th>
                            <th>Conversion</th>
                            <th>Created</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($popups as $popup)
                            <tr>
                                <td>
                                    <strong>{{ $popup->title }}</strong>
                                    @if($popup->include_lead_form)
                                        <br><small class="text-muted"><i class="fas fa-form"></i> With Lead Form</small>
                                    @endif
                                </td>
                                <td>
                                    <span class="badge badge-{{ $popup->is_active ? 'success' : 'danger' }}">
                                        {{ $popup->is_active ? 'Active' : 'Inactive' }}
                                    </span>
                                </td>
                                <td>
                                    <span class="badge badge-info">{{ ucfirst($popup->trigger_type) }}</span>
                                    @if($popup->trigger_type === 'time' || $popup->trigger_type === 'both')
                                        <br><small class="text-muted">{{ $popup->trigger_time }}s</small>
                                    @endif
                                    @if($popup->trigger_type === 'scroll' || $popup->trigger_type === 'both')
                                        <br><small class="text-muted">{{ $popup->trigger_scroll }}%</small>
                                    @endif
                                </td>
                                <td>{{ number_format($popup->views_count) }}</td>
                                <td>{{ number_format($popup->submissions_count) }}</td>
                                <td>
                                    @php
                                        $popupConversion = $popup->views_count > 0 ? round(($popup->submissions_count / $popup->views_count) * 100, 1) : 0;
                                    @endphp
                                    {{ $popupConversion }}%
                                </td>
                                <td>{{ $popup->created_at->format('M d, Y') }}</td>
                                <td>
                                    <div class="btn-group" role="group">
                                        <a href="{{ route('admin.popups.show', $popup) }}" class="btn btn-sm btn-info" title="View">
                                            <i class="fas fa-eye"></i>
                                        </a>
                                        <a href="{{ route('admin.popups.edit', $popup) }}" class="btn btn-sm btn-warning" title="Edit">
                                            <i class="fas fa-edit"></i>
                                        </a>
                                        <form action="{{ route('admin.popups.toggle', $popup) }}" method="POST" class="d-inline">
                                            @csrf
                                            <button type="submit" class="btn btn-sm btn-{{ $popup->is_active ? 'secondary' : 'success' }}" 
                                                    title="{{ $popup->is_active ? 'Deactivate' : 'Activate' }}">
                                                <i class="fas fa-{{ $popup->is_active ? 'pause' : 'play' }}"></i>
                                            </button>
                                        </form>
                                        <form action="{{ route('admin.popups.destroy', $popup) }}" method="POST" class="d-inline"
                                              onsubmit="return confirm('Are you sure you want to delete this popup?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-sm btn-danger" title="Delete">
                                                <i class="fas fa-trash"></i>
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="8" class="text-center py-4">
                                    <i class="fas fa-inbox fa-3x text-muted mb-3"></i>
                                    <h5 class="text-muted">No popups found</h5>
                                    <p class="text-muted">Create your first popup to start engaging with visitors.</p>
                                    <a href="{{ route('admin.popups.create') }}" class="btn btn-primary">
                                        <i class="fas fa-plus"></i> Create Popup
                                    </a>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <!-- Pagination -->
            @if($popups->hasPages())
                <div class="d-flex justify-content-center">
                    {{ $popups->links() }}
                </div>
            @endif
        </div>
    </div>
</div>
@endsection