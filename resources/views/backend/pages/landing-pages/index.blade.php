@extends('backend.master')
@section('content')
<div class="container-fluid overflow-auto pt-2">
    <div class="card">
        <div class="card-header d-flex justify-content-between align-items-center">
            <h5 class="mb-0">Landing Pages</h5>
            <a href="{{ route('admin.landing-pages.create') }}" class="btn btn-primary btn-sm">
                <i class="fas fa-plus"></i> Create Landing Page
            </a>
        </div>
        <div class="card-body">
            <!-- Filters Section -->
            <div class="row mb-3">
                <div class="col-12">
                    <form method="GET" action="{{ route('admin.landing-pages.index') }}" class="row g-3">
                        <div class="col-md-3">
                            <label for="search" class="form-label">Search</label>
                            <input type="text" class="form-control form-control-sm" id="search" name="search"
                                   value="{{ request('search') }}" placeholder="Search by title, slug, or course...">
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
                            <label for="status" class="form-label">Status</label>
                            <select class="form-control form-control-sm" id="status" name="status">
                                <option value="">All Status</option>
                                <option value="1" {{ request('status') === '1' ? 'selected' : '' }}>Active</option>
                                <option value="0" {{ request('status') === '0' ? 'selected' : '' }}>Inactive</option>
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
                    @if(request()->hasAny(['search', 'course_id', 'status', 'date_from', 'date_to']))
                        <div class="mt-2">
                            <a href="{{ route('admin.landing-pages.index') }}" class="btn btn-secondary btn-sm">
                                <i class="fas fa-times"></i> Clear Filters
                            </a>
                        </div>
                    @endif
                </div>
            </div>
            <hr>
            <table class="table table-bordered table-striped">
                <thead>
                    <tr>
                        <th>SL</th>
                        <th>Course</th>
                        <th>Slug</th>
                        <th>Title</th>
                        <th>Status</th>
                        <th>Leads</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($pages as $page)
                        <tr>
                            <td>{{ $loop->iteration + ($pages->currentPage() - 1) * $pages->perPage() }}</td>
                            <td>{{ $page->course?->title }}</td>
                            <td><a href="{{ url('/landing/'.$page->slug) }}" target="_blank">/{{ $page->slug }}</a></td>
                            <td>{{ $page->display_title }}</td>
                            <td>
                                @if($page->is_active)
                                    <span class="badge badge-success">Active</span>
                                @else
                                    <span class="badge badge-secondary">Inactive</span>
                                @endif
                            </td>
                            <td>{{ $page->leads()->count() }}</td>
                            <td>
                                <a href="{{ route('admin.landing-pages.edit', $page) }}" class="btn btn-sm btn-info">Edit</a>
                                <form action="{{ route('admin.landing-pages.destroy', $page) }}" method="POST" class="d-inline" onsubmit="return confirm('Delete this landing page?')">
                                    @csrf
                                    @method('DELETE')
                                    <button class="btn btn-sm btn-danger">Delete</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="text-center">No landing pages yet.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
            {{ $pages->links() }}
        </div>
    </div>
</div>
@endsection

