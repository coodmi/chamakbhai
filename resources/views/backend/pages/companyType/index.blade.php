@extends('backend.master')

@section('content')
    <div class="container-fluid overflow-auto pt-2">
        <div class="card">
            <div class="card-header">
                Company Type
                <a href="{{ route('admin.companyType.create') }}" class="float-right btn btn-sm btn-primary">Add new</a>
            </div>
            <div class="card-body">
                <table class="table table-bordered table-striped">
                    <thead>
                        <th>SL</th>
                        <th>Title</th>
                        <th>Status</th>
                        <th>Action</th>
                    </thead>
                    <tbody>
                        @foreach ($companyTypes as $companyType)
                            <tr>
                                <td>{{ $loop->index + 1 }}</td>
                                <td>{{ $companyType->title ?? 'No title found' }}</td>
                                <td>
                                    @if ($companyType->is_active == \App\Constants\Constants::ACTIVE)
                                        <a href="{{ route('admin.companyType.inactive', $companyType->id) }}"
                                            class="badge badge-danger">Inactive</a>
                                    @else
                                        <a href="{{ route('admin.companyType.active', $companyType->id) }}"
                                            class="badge badge-success">Active</a>
                                    @endif
                                </td>
                                <td>
                                    <a href="{{ route('admin.companyType.edit', $companyType->id) }}"
                                        class="btn btn-sm btn-primary"><i class="fa fa-pen text-light"></i></a>
                                    <a href="javascript:void(0);"
                                        onclick="if (confirm('Are you sure you want to delete this data?')) { event.preventDefault(); document.getElementById('delete-company-{{ $companyType->id }}').submit(); }"
                                        class="btn btn-sm btn-danger"><i class="fa fa-trash text-light"></i></a>
                                    <form id="delete-company-{{ $companyType->id }}"
                                        action="{{ route('admin.companyType.destroy', $companyType->id) }}" method="POST"
                                        class="d-none">
                                        @csrf
                                        @method('DELETE')
                                    </form>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
                <div class="pt-3 float-right">
                    {{ $companyTypes->links() }}
                </div>
            </div>
        </div>
    </div>
@endsection
