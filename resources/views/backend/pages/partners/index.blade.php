@extends('backend.master')

@section('content')
    <div class="container-fluid overflow-auto pt-2">
        <div class="card">
            <div class="card-header">
                All partners
                <a href="{{ route('admin.partner.create') }}" class="float-right btn btn-sm btn-primary">Add new</a>
            </div>
            <div class="card-body">
                <table class="table table-bordered table-striped">
                    <thead>
                        <th class="col-md-1">SL</th>
                        <th>Image</th>
                        <th class="col-md-2">Status</th>
                        <th class="col-md-2">Action</th>
                    </thead>
                    <tbody>
                        @foreach ($partners as $partner)
                            <tr>
                                <td>{{ $loop->iteration }}</td>
                                <td>
                                    <img src="{{ $partner->logo }}" alt="image" height="40" onerror="this.onerror=null; this.src='{{ asset(\App\Constants\Constants::DEFAULT_IMAGE_PATH) }}';">
                                </td>
                                <td>
                                    @if($partner->is_active == \App\Constants\Constants::ACTIVE)
                                        <a href="{{ route('admin.partner.inactive',$partner->id) }}" class="badge badge-danger">Inactive</a>
                                    @else
                                        <a href="{{ route('admin.partner.active',$partner->id) }}" class="badge badge-success">Active</a>
                                    @endif
                                </td>
                                <td>
                                    <span class="d-flex justify-content-center align-items-center">
                                        <a href="{{ route('admin.partner.edit',$partner->id) }}" class="btn btn-sm btn-info mr-2"><i class="fa fa-pen text-light"></i></a>
                                        <a href="javascript:void(0);" class="btn btn-sm btn-danger" 
                                            onclick="if (confirm('Are you sure you want to delete this partner?')) { event.preventDefault(); document.getElementById('delete-partner-{{ $partner->id }}').submit(); }">
                                            <i class="fa fa-trash text-light"></i>
                                        </a>
                                    </span>
                                    <form id="delete-partner-{{ $partner->id }}" action="{{ route('admin.partner.destroy', $partner->id) }}" method="POST" class="d-none">
                                        @csrf
                                        @method('DELETE')
                                    </form>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
                <div class="pt-3 float-right">
                    {{ $partners->links() }}
                </div>
            </div>
        </div>
    </div>
@endsection