@extends('backend.master')
@section('content')
<div class="container-fluid overflow-auto pt-2">
    <div class="card">
        <div class="card-header">
            Course Bundles
            <a href="{{ route('admin.course-bundles.create') }}" class="float-right btn btn-sm btn-primary">Add New Bundle</a>
        </div>
        <div class="card-body">
            <table id="courseBundlesList" class="table table-bordered table-striped">
                <thead>
                    <tr>
                        <th>SL</th>
                        <th>Name</th>
                        <th>Courses</th>
                        <th>Price</th>
                        <th>Effective Price</th>
                        <th>Savings</th>
                        <th>Status</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($bundles as $bundle)
                        <tr>
                            <td>{{ $loop->iteration }}</td>
                            <td>
                                <strong>{{ $bundle->name }}</strong>
                                @if($bundle->is_featured)
                                    <span class="badge badge-warning ml-1">Featured</span>
                                @endif
                                @if($bundle->description)
                                    <br><small class="text-muted">{{ Str::limit($bundle->description, 50) }}</small>
                                @endif
                            </td>
                            <td>
                                <span class="badge badge-info">{{ $bundle->courses->count() }} Courses</span>
                                <br>
                                <small class="text-muted">
                                    @foreach($bundle->courses->take(2) as $course)
                                        {{ $course->title }}@if(!$loop->last), @endif
                                    @endforeach
                                    @if($bundle->courses->count() > 2)
                                        <br>+{{ $bundle->courses->count() - 2 }} more
                                    @endif
                                </small>
                            </td>
                            <td>{{ $bundle->formatted_price }}</td>
                            <td>
                                {{ $bundle->formatted_effective_price }}
                                @if($bundle->has_discount)
                                    <br><small class="text-muted">
                                        <del>{{ $bundle->formatted_price }}</del>
                                        <span class="text-success">({{ $bundle->discount_percentage }}% off)</span>
                                    </small>
                                @endif
                            </td>
                            <td>
                                <span class="text-success">৳{{ number_format($bundle->savings_amount, 0) }}</span>
                                <br><small class="text-muted">({{ $bundle->savings_percentage }}% vs individual)</small>
                            </td>
                            <td>
                                @if($bundle->is_active)
                                    <span class="badge badge-success">Active</span>
                                @else
                                    <span class="badge badge-danger">Inactive</span>
                                @endif
                            </td>
                            <td>
                                <div class="btn-group" role="group">
                                    <a href="{{ route('admin.course-bundles.show', $bundle) }}" class="btn btn-sm btn-info" title="View">
                                        <i class="fas fa-eye"></i>
                                    </a>
                                    <a href="{{ route('admin.course-bundles.edit', $bundle) }}" class="btn btn-sm btn-warning" title="Edit">
                                        <i class="fas fa-edit"></i>
                                    </a>
                                    <a href="{{ route('admin.course-bundles.toggle-status', $bundle) }}" 
                                       class="btn btn-sm {{ $bundle->is_active ? 'btn-secondary' : 'btn-success' }}" 
                                       title="{{ $bundle->is_active ? 'Deactivate' : 'Activate' }}">
                                        <i class="fas fa-{{ $bundle->is_active ? 'pause' : 'play' }}"></i>
                                    </a>
                                    <form action="{{ route('admin.course-bundles.destroy', $bundle) }}" method="POST" style="display: inline;" 
                                          onsubmit="return confirm('Are you sure you want to delete this bundle?')">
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
            
            @if($bundles->hasPages())
                <div class="d-flex justify-content-center">
                    {{ $bundles->links() }}
                </div>
            @endif
        </div>
    </div>
</div>

@push('scripts')
<script>
    $(document).ready(function() {
        $('#courseBundlesList').DataTable({
            "responsive": true,
            "lengthChange": false,
            "autoWidth": false,
            "ordering": true,
            "info": true,
            "paging": false,
            "searching": true,
            "columnDefs": [
                { "orderable": false, "targets": [7] } // Disable ordering on action column
            ]
        });
    });
</script>
@endpush
@endsection
