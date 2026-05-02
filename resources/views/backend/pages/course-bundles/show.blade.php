@extends('backend.master')
@section('content')
<div class="container-fluid overflow-auto pt-2">
    <div class="card">
        <div class="card-header">
            <h4>Course Bundle Details: {{ $courseBundle->name }}</h4>
            <div class="float-right">
                <a href="{{ route('admin.course-bundles.edit', $courseBundle) }}" class="btn btn-sm btn-warning">Edit</a>
                <a href="{{ route('admin.course-bundles.index') }}" class="btn btn-sm btn-secondary">Back to List</a>
            </div>
        </div>
        <div class="card-body">
            <div class="row">
                <div class="col-md-8">
                    <!-- Basic Information -->
                    <div class="card mb-4">
                        <div class="card-header">
                            <h5>Basic Information</h5>
                        </div>
                        <div class="card-body">
                            <table class="table table-borderless">
                                <tr>
                                    <th width="200">Bundle Name:</th>
                                    <td>
                                        {{ $courseBundle->name }}
                                        @if($courseBundle->is_featured)
                                            <span class="badge badge-warning ml-2">Featured</span>
                                        @endif
                                    </td>
                                </tr>
                                <tr>
                                    <th>Slug:</th>
                                    <td><code>{{ $courseBundle->slug }}</code></td>
                                </tr>
                                <tr>
                                    <th>Description:</th>
                                    <td>{{ $courseBundle->description ?: 'No description provided' }}</td>
                                </tr>
                                <tr>
                                    <th>Status:</th>
                                    <td>
                                        @if($courseBundle->is_active)
                                            <span class="badge badge-success">Active</span>
                                        @else
                                            <span class="badge badge-danger">Inactive</span>
                                        @endif
                                    </td>
                                </tr>
                                <tr>
                                    <th>Sort Order:</th>
                                    <td>{{ $courseBundle->sort_order }}</td>
                                </tr>
                                <tr>
                                    <th>Created By:</th>
                                    <td>{{ $courseBundle->creator->name ?? 'Unknown' }}</td>
                                </tr>
                                <tr>
                                    <th>Created At:</th>
                                    <td>{{ $courseBundle->created_at->format('M d, Y h:i A') }}</td>
                                </tr>
                                <tr>
                                    <th>Updated At:</th>
                                    <td>{{ $courseBundle->updated_at->format('M d, Y h:i A') }}</td>
                                </tr>
                            </table>
                        </div>
                    </div>

                    <!-- Included Courses -->
                    <div class="card mb-4">
                        <div class="card-header">
                            <h5>Included Courses ({{ $courseBundle->courses->count() }})</h5>
                        </div>
                        <div class="card-body">
                            @if($courseBundle->courses->count() > 0)
                                <div class="table-responsive">
                                    <table class="table table-striped">
                                        <thead>
                                            <tr>
                                                <th>Course Title</th>
                                                <th>Category</th>
                                                <th>Price</th>
                                                <th>Status</th>
                                                <th>Actions</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @foreach($courseBundle->courses as $course)
                                                <tr>
                                                    <td>
                                                        <strong>{{ $course->title }}</strong>
                                                        @if($course->description)
                                                            <br><small class="text-muted">{{ Str::limit($course->description, 80) }}</small>
                                                        @endif
                                                    </td>
                                                    <td>
                                                        @if($course->category)
                                                            <span class="badge badge-info">{{ $course->category->name }}</span>
                                                        @else
                                                            <span class="text-muted">No category</span>
                                                        @endif
                                                    </td>
                                                    <td>৳{{ number_format($course->price, 0) }}</td>
                                                    <td>
                                                        @if($course->status === 'active')
                                                            <span class="badge badge-success">Active</span>
                                                        @else
                                                            <span class="badge badge-secondary">{{ ucfirst($course->status) }}</span>
                                                        @endif
                                                    </td>
                                                    <td>
                                                        <a href="{{ route('admin.course.show', [$course->id, $course->slug]) }}" class="btn btn-sm btn-outline-primary" title="View Course">
                                                            <i class="fas fa-eye"></i>
                                                        </a>
                                                    </td>
                                                </tr>
                                            @endforeach
                                        </tbody>
                                    </table>
                                </div>
                            @else
                                <div class="alert alert-warning">
                                    <i class="fas fa-exclamation-triangle"></i>
                                    No courses are currently included in this bundle.
                                </div>
                            @endif
                        </div>
                    </div>
                </div>

                <div class="col-md-4">
                    <!-- Pricing Information -->
                    <div class="card mb-4">
                        <div class="card-header">
                            <h5>Pricing Information</h5>
                        </div>
                        <div class="card-body">
                            <table class="table table-borderless">
                                <tr>
                                    <th>Bundle Price:</th>
                                    <td class="text-right">{{ $courseBundle->formatted_price }}</td>
                                </tr>
                                @if($courseBundle->discount_price)
                                    <tr>
                                        <th>Discount Price:</th>
                                        <td class="text-right text-success">{{ $courseBundle->formatted_effective_price }}</td>
                                    </tr>
                                    <tr>
                                        <th>Discount:</th>
                                        <td class="text-right">
                                            <span class="badge badge-danger">{{ $courseBundle->discount_percentage }}% OFF</span>
                                        </td>
                                    </tr>
                                @endif
                                <tr>
                                    <th>Effective Price:</th>
                                    <td class="text-right"><strong>{{ $courseBundle->formatted_effective_price }}</strong></td>
                                </tr>
                                <tr class="border-top">
                                    <th>Individual Total:</th>
                                    <td class="text-right">৳{{ number_format($courseBundle->total_original_price, 0) }}</td>
                                </tr>
                                <tr>
                                    <th>Bundle Savings:</th>
                                    <td class="text-right text-success">
                                        <strong>৳{{ number_format($courseBundle->savings_amount, 0) }}</strong>
                                        <br><small>({{ $courseBundle->savings_percentage }}% savings)</small>
                                    </td>
                                </tr>
                            </table>
                        </div>
                    </div>

                    <!-- Quick Actions -->
                    <div class="card mb-4">
                        <div class="card-header">
                            <h5>Quick Actions</h5>
                        </div>
                        <div class="card-body">
                            <a href="{{ route('admin.course-bundles.edit', $courseBundle) }}" class="btn btn-warning btn-block">
                                <i class="fas fa-edit"></i> Edit Bundle
                            </a>
                            
                            <a href="{{ route('admin.course-bundles.toggle-status', $courseBundle) }}" 
                               class="btn {{ $courseBundle->is_active ? 'btn-secondary' : 'btn-success' }} btn-block">
                                <i class="fas fa-{{ $courseBundle->is_active ? 'pause' : 'play' }}"></i>
                                {{ $courseBundle->is_active ? 'Deactivate' : 'Activate' }} Bundle
                            </a>

                            @if($courseBundle->is_active)
                                <a href="{{ route('bundles.show', $courseBundle) }}" target="_blank" class="btn btn-info btn-block">
                                    <i class="fas fa-external-link-alt"></i> View on Frontend
                                </a>
                            @endif

                            <div class="btn-group btn-block mb-2" role="group">
                                <a href="{{ route('admin.course-bundles.faq.index', $courseBundle) }}" class="btn btn-outline-primary">
                                    <i class="fas fa-question-circle"></i> Manage FAQs
                                </a>
                                <a href="{{ route('admin.course-bundles.feature-points.index', $courseBundle) }}" class="btn btn-outline-primary">
                                    <i class="fas fa-star"></i> Feature Points
                                </a>
                            </div>

                            <form action="{{ route('admin.course-bundles.destroy', $courseBundle) }}" method="POST" 
                                  onsubmit="return confirm('Are you sure you want to delete this bundle? This action cannot be undone.')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-danger btn-block">
                                    <i class="fas fa-trash"></i> Delete Bundle
                                </button>
                            </form>
                        </div>
                    </div>

                    <!-- Statistics -->
                    <div class="card">
                        <div class="card-header">
                            <h5>Statistics</h5>
                        </div>
                        <div class="card-body">
                            <div class="row text-center">
                                <div class="col-6 col-md-3">
                                    <h4 class="text-primary">{{ $courseBundle->courses->count() }}</h4>
                                    <small class="text-muted">Courses</small>
                                </div>
                                <div class="col-6 col-md-3">
                                    <h4 class="text-success">{{ $courseBundle->savings_percentage }}%</h4>
                                    <small class="text-muted">Savings</small>
                                </div>
                                <div class="col-6 col-md-3">
                                    <h4 class="text-info">{{ $courseBundle->faqs->count() }}</h4>
                                    <small class="text-muted">FAQs</small>
                                </div>
                                <div class="col-6 col-md-3">
                                    <h4 class="text-warning">{{ $courseBundle->featurePoints->count() }}</h4>
                                    <small class="text-muted">Features</small>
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
