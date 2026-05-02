@extends('backend.master')
@section('content')
<div class="container-fluid overflow-auto pt-2">
    <div class="card">
        <div class="card-header">
            <h4>Bundle Feature Points: {{ $courseBundle->name }}</h4>
            <div class="float-right">
                <a href="{{ route('admin.course-bundles.feature-points.create', $courseBundle) }}" class="btn btn-sm btn-primary">Add Feature Point</a>
                <a href="{{ route('admin.course-bundles.show', $courseBundle) }}" class="btn btn-sm btn-secondary">Back to Bundle</a>
            </div>
        </div>
        <div class="card-body">
            @if($featurePoints->count() > 0)
                <table id="featurePointsList" class="table table-bordered table-striped">
                    <thead>
                        <tr>
                            <th>SL</th>
                            <th>Icon</th>
                            <th>Title</th>
                            <th>Description</th>
                            <th>Sort Order</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($featurePoints as $featurePoint)
                            <tr>
                                <td>{{ $loop->iteration }}</td>
                                <td>
                                    @if($featurePoint->icon)
                                        <i class="{{ $featurePoint->icon }} fa-lg text-primary"></i>
                                    @else
                                        <i class="fas fa-star fa-lg text-muted"></i>
                                    @endif
                                </td>
                                <td>
                                    <strong>{{ $featurePoint->title }}</strong>
                                </td>
                                <td>
                                    @if($featurePoint->description)
                                        {{ Str::limit($featurePoint->description, 80) }}
                                    @else
                                        <span class="text-muted">No description</span>
                                    @endif
                                </td>
                                <td>
                                    <span class="badge badge-info">{{ $featurePoint->sort_order }}</span>
                                </td>
                                <td>
                                    <div class="btn-group" role="group">
                                        <a href="{{ route('admin.course-bundles.feature-points.edit', [$courseBundle, $featurePoint]) }}" 
                                           class="btn btn-sm btn-warning" title="Edit">
                                            <i class="fas fa-edit"></i>
                                        </a>
                                        <form action="{{ route('admin.course-bundles.feature-points.destroy', [$courseBundle, $featurePoint]) }}" 
                                              method="POST" 
                                              style="display: inline-block;"
                                              onsubmit="return confirm('Are you sure you want to delete this feature point?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-sm btn-danger" title="Delete">
                                                <i class="fas fa-trash"></i>
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            @else
                <div class="text-center py-4">
                    <i class="fas fa-star fa-3x text-muted mb-3"></i>
                    <h5 class="text-muted">No Feature Points found</h5>
                    <p class="text-muted">Start by adding your first feature point for this bundle.</p>
                    <a href="{{ route('admin.course-bundles.feature-points.create', $courseBundle) }}" class="btn btn-primary">
                        <i class="fas fa-plus"></i> Add First Feature Point
                    </a>
                </div>
            @endif
        </div>
    </div>
</div>
@endsection

@push('script')
<script>
$(document).ready(function() {
    $('#featurePointsList').DataTable({
        "responsive": true,
        "autoWidth": false,
        "order": [[ 4, "asc" ]], // Sort by sort_order column
        "columnDefs": [
            { "orderable": false, "targets": [1, 5] } // Disable sorting on icon and action columns
        ]
    });
});
</script>
@endpush
