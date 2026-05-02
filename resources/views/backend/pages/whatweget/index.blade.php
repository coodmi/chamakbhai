@extends('backend.master')

@section('content')
    <div class="container-fluid overflow-auto pt-2">
        <div class="card">
            <div class="card-header">
                What you get
                <a href="{{ route('admin.whatyouget.create') }}" class="float-right btn btn-sm btn-primary">Add new</a>
            </div>
            <div class="card-body">
                <table class="table table-bordered table-striped">
                    <thead>
                        <th>SL</th>
                        <th>Title</th>
                        <th>Description</th>
                        <th>Image</th>
                        <th>Action</th>
                    </thead>
                    <tbody>
                        @foreach ($whatYouGets as $whatYouGet)
                          <tr>
                              <td>{{ $loop->index + 1 }}</td>
                              <td>{{ $whatYouGet->title ?? 'No title found' }}</td>
                              <td>{{ $whatYouGet->short_description ?? 'Not found' }}</td>
                              <td>
                                   <img src="{{ asset($whatYouGet->logo) }}" class="img" alt="logo" style="height: 50px; width: 50px; border-radius: 50%" />
                              </td>
                              <td>
                                   <a href="{{ route('admin.whatyouget.edit', $whatYouGet->id) }}" class="btn btn-sm btn-primary"><i class="fa fa-pen text-light"></i></a>
                                   <a href="javascript:void(0);" onclick="if (confirm('Are you sure you want to delete this data?')) { event.preventDefault(); document.getElementById('delete-whatyouget-{{ $whatYouGet->id }}').submit(); }" class="btn btn-sm btn-danger"><i class="fa fa-trash text-light"></i></a>
                                   <form id="delete-whatyouget-{{ $whatYouGet->id }}" action="{{ route('admin.whatyouget.destroy', $whatYouGet->id) }}" method="POST" class="d-none">
                                        @csrf
                                        @method('DELETE')
                                    </form>
                              </td>
                          </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
@endsection