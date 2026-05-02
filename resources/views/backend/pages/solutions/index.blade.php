@extends('backend.master')

@section('content')
    <div class="container-fluid overflow-auto pt-2">
        <div class="card">
            <div class="card-header">
                Solutions
                <a href="{{ route('admin.solution.create') }}" class="float-right btn btn-sm btn-primary">Add new</a>
            </div>
            <div class="card-body">
                <table class="table table-bordered table-striped">
                    <thead>
                        <th>SL</th>
                        <th>Title</th>
                        <th>Image</th>
                        <th>Description</th>
                        <th>Status</th>
                        <th>Action</th>
                    </thead>
                    <tbody>
                        @foreach ($solutions as $solution)
                          <tr>
                              <td>{{ $loop->index + 1 }}</td>
                              <td>{{ $solution->title ?? 'No title found' }}</td>
                              <td>
                                   <img src="{{ asset($solution->logo) }}" class="img" alt="logo" style="height: 50px; width: 50px; border-radius: 50%" />
                              </td>
                              <td>{{ $solution->short_description ?? 'No descripton found' }}</td>
                              <td>
                                   @if($solution->is_active == \App\Constants\Constants::ACTIVE)
                                   <a href="{{ route('admin.solution.inactive', $solution->id) }}" class="badge badge-danger">Inactive</a>
                                   @else
                                   <a href="{{ route('admin.solution.active', $solution->id) }}" class="badge badge-success">Active</a>
                                   @endif
                              </td>
                              <td>
                                   <a href="{{ route('admin.solution.edit', $solution->id) }}" class="btn btn-sm btn-primary"><i class="fa fa-pen text-light"></i></a>
                                   <a href="javascript:void(0);" onclick="if (confirm('Are you sure you want to delete this solution?')) { event.preventDefault(); document.getElementById('delete-solution-{{ $solution->id }}').submit(); }" class="btn btn-sm btn-danger"><i class="fa fa-trash text-light"></i></a>
                                   <form id="delete-solution-{{ $solution->id }}" action="{{ route('admin.solution.destroy', $solution->id) }}" method="POST" class="d-none">
                                        @csrf
                                        @method('DELETE')
                                    </form>
                              </td>
                          </tr>
                        @endforeach
                    </tbody>
                </table>
                <div class="pt-3 float-right">
                    {{ $solutions->links() }}
                </div>
            </div>
        </div>
    </div>
@endsection