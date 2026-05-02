@extends('backend.master')
@section('content')
<div class="container-fluid overflow-auto pt-2">
    <div class="card">
        <div class="card-header">
            Course Categories
            <a href="{{ route('admin.category.create') }}" class="float-right btn btn-sm btn-primary">Add new</a>
        </div>
        <div class="card-body">
            @if(session('success'))
                <div class="alert alert-success alert-dismissible fade show" role="alert">
                    {{ session('success') }}
                    <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
            @endif

            @if(session('error'))
                <div class="alert alert-danger alert-dismissible fade show" role="alert">
                    {{ session('error') }}
                    <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
            @endif

            <table id="categoryList" class="table table-bordered table-striped">
                <thead>
                    <tr>
                        <th>SL</th>
                        <th>Name</th>
                        <th>Description</th>
                        <th>Icon</th>
                        <th>Courses Count</th>
                        <th>Status</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($categories as $category)
                        <tr>
                            <td>{{ $loop->iteration }}</td>
                            <td>
                                <strong>{{ $category->name }}</strong>
                                <br>
                                <small class="text-muted">{{ $category->slug }}</small>
                            </td>
                            <td>
                                {{ Str::limit($category->description, 100) }}
                            </td>
                            <td>
                                @if($category->icon)
                                    <i class="{{ $category->icon }}" style="font-size: 20px;"></i>
                                    <br>
                                    <small class="text-muted">{{ $category->icon }}</small>
                                @else
                                    <span class="text-muted">No icon</span>
                                @endif
                            </td>
                            <td>
                                <span class="badge badge-info">{{ $category->courses->count() }}</span>
                            </td>
                            <td>
                                @if($category->is_active)
                                    <span class="badge badge-success">Active</span>
                                @else
                                    <span class="badge badge-secondary">Inactive</span>
                                @endif
                            </td>
                            <td>
                                <div class="btn-group" role="group">
                                    <a href="{{ route('admin.category.edit', $category) }}" 
                                       class="btn btn-sm btn-warning" title="Edit">
                                        <i class="fas fa-edit"></i>
                                    </a>
                                    
                                    <a href="{{ route('admin.category.toggle-status', $category) }}" 
                                       class="btn btn-sm {{ $category->is_active ? 'btn-secondary' : 'btn-success' }}" 
                                       title="{{ $category->is_active ? 'Deactivate' : 'Activate' }}">
                                        <i class="fas {{ $category->is_active ? 'fa-eye-slash' : 'fa-eye' }}"></i>
                                    </a>
                                    
                                    @if($category->courses->count() == 0)
                                        <form action="{{ route('admin.category.destroy', $category) }}" 
                                              method="POST" 
                                              style="display: inline;"
                                              onsubmit="return confirm('Are you sure you want to delete this category?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-sm btn-danger" title="Delete">
                                                <i class="fas fa-trash"></i>
                                            </button>
                                        </form>
                                    @else
                                        <button class="btn btn-sm btn-danger" disabled title="Cannot delete - has courses">
                                            <i class="fas fa-trash"></i>
                                        </button>
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>

@push('script')
<script>
    $(document).ready(function() {
        $('#categoryList').DataTable({
            "responsive": true,
            "autoWidth": false,
            "order": [[ 1, "asc" ]],
            "columnDefs": [
                { "orderable": false, "targets": [3, 6] }
            ]
        });
    });
</script>
@endpush
@endsection
