@extends('backend.master')

@section('content')
<div class="container-fluid overflow-auto pt-2">
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h3 class="card-title">Homepage Content Management</h3>
                    <div>
                        <button type="button" class="btn btn-sm btn-info" onclick="clearCache()">
                            <i class="fas fa-sync"></i> Clear Cache
                        </button>
                        <a href="{{ route('admin.homepage-content.initialize-defaults') }}" 
                           class="btn btn-sm btn-warning"
                           onclick="return confirm('This will initialize default content. Are you sure?')">
                            <i class="fas fa-cog"></i> Initialize Defaults
                        </a>
                    </div>
                </div>
                <div class="card-body">
                    <p class="text-muted">
                        Manage all dynamic content sections of your homepage. You can edit titles, descriptions, and manage features for each section.
                    </p>

                    <!-- Sections Overview -->
                    <div class="row">
                        <div class="col-12">
                            <h4>Content Sections</h4>
                            <div class="table-responsive">
                                <table class="table table-bordered table-striped">
                                    <thead>
                                        <tr>
                                            <th width="200">Section Name</th>
                                            <th>Title</th>
                                            <th>Status</th>
                                            <th>Sort Order</th>
                                            <th width="150">Actions</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @forelse($sections as $section)
                                        <tr>
                                            <td>
                                                <span class="badge badge-info">{{ ucwords(str_replace('_', ' ', $section->section_name)) }}</span>
                                            </td>
                                            <td>{{ $section->title ?? 'Not set' }}</td>
                                            <td>
                                                @if($section->is_active)
                                                    <span class="badge badge-success">Active</span>
                                                @else
                                                    <span class="badge badge-secondary">Inactive</span>
                                                @endif
                                            </td>
                                            <td>{{ $section->sort_order }}</td>
                                            <td>
                                                <div class="btn-group">
                                                    <a href="{{ route('admin.homepage-content.edit-section', $section->section_name) }}" 
                                                       class="btn btn-sm btn-primary">
                                                        <i class="fas fa-edit"></i>
                                                    </a>
                                                    @if(in_array($section->section_name, ['why_choose_us']))
                                                    <a href="{{ route('admin.homepage-content.features', $section->section_name) }}" 
                                                       class="btn btn-sm btn-info" title="Manage Features">
                                                        <i class="fas fa-list"></i>
                                                    </a>
                                                    @endif
                                                </div>
                                            </td>
                                        </tr>
                                        @empty
                                        <tr>
                                            <td colspan="5" class="text-center">
                                                No sections found. 
                                                <a href="{{ route('admin.homepage-content.initialize-defaults') }}" class="btn btn-link">
                                                    Initialize default content
                                                </a>
                                            </td>
                                        </tr>
                                        @endforelse
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>

                    <!-- Statistics Overview -->
                    <div class="row mt-4">
                        <div class="col-12">
                            <div class="d-flex justify-content-between align-items-center mb-3">
                                <h4>Statistics</h4>
                                <a href="{{ route('admin.homepage-content.statistics') }}" class="btn btn-sm btn-primary">
                                    <i class="fas fa-chart-bar"></i> Manage Statistics
                                </a>
                            </div>
                            
                            <div class="row">
                                @forelse($statistics->take(4) as $stat)
                                <div class="col-md-3 col-sm-6 mb-3">
                                    <div class="card border-left-primary">
                                        <div class="card-body">
                                            <div class="row no-gutters align-items-center">
                                                <div class="col mr-2">
                                                    <div class="text-xs font-weight-bold text-primary text-uppercase mb-1">
                                                        {{ $stat->title }}
                                                    </div>
                                                    <div class="h5 mb-0 font-weight-bold text-gray-800">
                                                        {{ $stat->number }}
                                                    </div>
                                                    <div class="text-xs text-muted">
                                                        {{ $stat->description }}
                                                    </div>
                                                </div>
                                                <div class="col-auto">
                                                    <i class="{{ $stat->icon ?? 'fas fa-chart-bar' }} fa-2x text-gray-300"></i>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                @empty
                                <div class="col-12">
                                    <div class="alert alert-info">
                                        No statistics configured. 
                                        <a href="{{ route('admin.homepage-content.statistics') }}" class="alert-link">
                                            Add statistics
                                        </a>
                                    </div>
                                </div>
                                @endforelse
                                
                                @if($statistics->count() > 4)
                                <div class="col-12 text-center">
                                    <p class="text-muted">
                                        ... and {{ $statistics->count() - 4 }} more statistics.
                                        <a href="{{ route('admin.homepage-content.statistics') }}" class="btn btn-link btn-sm">
                                            View all
                                        </a>
                                    </p>
                                </div>
                                @endif
                            </div>
                        </div>
                    </div>

                    <!-- Quick Actions -->
                    <div class="row mt-4">
                        <div class="col-12">
                            <h4>Quick Actions</h4>
                            <div class="row">
                                <div class="col-md-4 col-sm-6 mb-3">
                                    <div class="card h-100">
                                        <div class="card-body text-center">
                                            <i class="fas fa-users fa-3x text-primary mb-3"></i>
                                            <h5>Instructors Section</h5>
                                            <p class="text-muted">Manage instructor section title and content</p>
                                            <a href="{{ route('admin.homepage-content.edit-section', 'instructors') }}" 
                                               class="btn btn-primary btn-sm">Edit</a>
                                        </div>
                                    </div>
                                </div>
                                
                                <div class="col-md-4 col-sm-6 mb-3">
                                    <div class="card h-100">
                                        <div class="card-body text-center">
                                            <i class="fas fa-star fa-3x text-warning mb-3"></i>
                                            <h5>Success Stories</h5>
                                            <p class="text-muted">Manage success stories section content</p>
                                            <a href="{{ route('admin.homepage-content.edit-section', 'success_stories') }}" 
                                               class="btn btn-warning btn-sm">Edit</a>
                                        </div>
                                    </div>
                                </div>
                                
                                <div class="col-md-4 col-sm-6 mb-3">
                                    <div class="card h-100">
                                        <div class="card-body text-center">
                                            <i class="fas fa-envelope fa-3x text-info mb-3"></i>
                                            <h5>Newsletter Section</h5>
                                            <p class="text-muted">Manage newsletter signup section</p>
                                            <a href="{{ route('admin.homepage-content.edit-section', 'newsletter') }}" 
                                               class="btn btn-info btn-sm">Edit</a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('script')
<script>
function clearCache() {
    if (confirm('Are you sure you want to clear the homepage cache?')) {
        fetch('{{ route("admin.homepage-content.clear-cache") }}', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
            }
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                Toastify({
                    text: data.message,
                    duration: 3000,
                    gravity: "top",
                    position: "right",
                    style: {
                        background: "linear-gradient(to right, #00b09b, #96c93d)"
                    }
                }).showToast();
            } else {
                Toastify({
                    text: data.message,
                    duration: 3000,
                    gravity: "top",
                    position: "right",
                    style: {
                        background: "linear-gradient(to right, #FF512F, #DD2476, #FF512F)"
                    }
                }).showToast();
            }
        })
        .catch(error => {
            console.error('Error:', error);
            Toastify({
                text: 'An error occurred while clearing cache',
                duration: 3000,
                gravity: "top",
                position: "right",
                style: {
                    background: "linear-gradient(to right, #FF512F, #DD2476, #FF512F)"
                }
            }).showToast();
        });
    }
}
</script>
@endpush