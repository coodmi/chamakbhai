@extends('backend.master')
@section('content')
<div class="container-fluid overflow-auto pt-2">
    <div class="card">
        <div class="card-header d-flex justify-content-between align-items-center">
            <h5 class="mb-0">Landing Leads</h5>
            <div>
                <a href="{{ route('admin.landing-leads.export', request()->query()) }}" class="btn btn-success btn-sm">
                    <i class="fas fa-download"></i> Export CSV
                </a>
            </div>
        </div>
        <div class="card-body">
            <!-- Filters Section -->
            <div class="row mb-3">
                <div class="col-12">
                    <form method="GET" action="{{ route('admin.landing-leads.index') }}" class="row g-3">
                        <div class="col-md-3">
                            <label for="search" class="form-label">Search</label>
                            <input type="text" class="form-control form-control-sm" id="search" name="search"
                                   value="{{ request('search') }}" placeholder="Search by name, email, or WhatsApp...">
                        </div>
                        <div class="col-md-2">
                            <label for="course_id" class="form-label">Course</label>
                            <select class="form-control form-control-sm" id="course_id" name="course_id">
                                <option value="">All Courses</option>
                                @foreach($courses as $course)
                                    <option value="{{ $course->id }}" {{ request('course_id') == $course->id ? 'selected' : '' }}>
                                        {{ $course->title }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-2">
                            <label for="landing_page_id" class="form-label">Landing Page</label>
                            <select class="form-control form-control-sm" id="landing_page_id" name="landing_page_id">
                                <option value="">All Pages</option>
                                @foreach($landingPages as $page)
                                    <option value="{{ $page->id }}" {{ request('landing_page_id') == $page->id ? 'selected' : '' }}>
                                        {{ $page->display_title }} ({{ $page->course?->title }})
                                    </option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-2">
                            <label for="utm_source" class="form-label">Lead Source</label>
                            <select class="form-control form-control-sm" id="utm_source" name="utm_source">
                                <option value="">All Sources</option>
                                @foreach($utmSources as $source)
                                    <option value="{{ $source }}" {{ request('utm_source') == $source ? 'selected' : '' }}>
                                        {{ ucfirst($source) }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-2">
                            <label for="date_from" class="form-label">From Date</label>
                            <input type="date" class="form-control form-control-sm" id="date_from" name="date_from"
                                   value="{{ request('date_from') }}">
                        </div>
                        <div class="col-md-2">
                            <label for="date_to" class="form-label">To Date</label>
                            <input type="date" class="form-control form-control-sm" id="date_to" name="date_to"
                                   value="{{ request('date_to') }}">
                        </div>
                        <div class="col-md-1 d-flex align-items-end">
                            <button type="submit" class="btn btn-primary btn-sm me-2">
                                <i class="fas fa-search"></i> Filter
                            </button>
                        </div>
                    </form>
                    @if(request()->hasAny(['search', 'course_id', 'landing_page_id', 'utm_source', 'date_from', 'date_to']))
                        <div class="mt-2 d-flex justify-content-between align-items-center">
                            <a href="{{ route('admin.landing-leads.index') }}" class="btn btn-secondary btn-sm">
                                <i class="fas fa-times"></i> Clear Filters
                            </a>
                            <small class="text-muted">
                                <i class="fas fa-info-circle"></i> CSV export will include only filtered results
                            </small>
                        </div>
                    @endif
                </div>
            </div>
            <hr>
            <table class="table table-bordered table-striped">
                <thead>
                    <tr>
                        <th>SL</th>
                        <th>Created</th>
                        <th>Course</th>
                        <th>Landing</th>
                        <th>Name</th>
                        <th>Email</th>
                        <th>WhatsApp</th>
                        <th>Source</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($leads as $lead)
                        <tr>
                            <td>{{ $loop->iteration + ($leads->currentPage() - 1) * $leads->perPage() }}</td>
                            <td>{{ $lead->created_at->format('d M Y, H:i') }}</td>
                            <td>{{ $lead->course?->title }}</td>
                            <td><a href="{{ url('/landing/'.$lead->landingPage?->slug) }}" target="_blank">/{{ $lead->landingPage?->slug }}</a></td>
                            <td>{{ $lead->name }}</td>
                            <td>{{ $lead->email }}</td>
                            <td>{{ $lead->whatsapp_number ?: '-' }}</td>
                            <td>{{ $lead->utm_source ?: '-' }}</td>
                            <td>
                                <form action="{{ route('admin.landing-leads.destroy', $lead) }}" method="POST" class="d-inline" onsubmit="return confirm('Delete this lead?')">
                                    @csrf
                                    @method('DELETE')
                                    <button class="btn btn-sm btn-danger">Delete</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="10" class="text-center">No leads captured yet.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
            {{ $leads->links() }}
        </div>
    </div>
</div>
@endsection

