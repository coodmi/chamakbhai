@extends('backend.master')

@section('content')
    <div class="container-fluid overflow-auto pt-2">
        <div class="card">
            <div class="card-header">
                Recruiters
            </div>
            <div class="card-body">
                <table id="recruiterList" class="table table-bordered table-striped">
                    <thead>
                        <th style="width: 5%;">SL</th>
                        <th style="width: 15%;">Name</th>
                        <th style="width: 20%;">Email</th>
                        <th style="width: 15%;">Phone</th>
                        <th style="width: 10%;">Country</th>
                        <th style="width: 20%;">Qualification</th>
                        <th style="width: 10%;">Avatar</th>
                        <th style="width: 10%;">Status</th>
                        <th style="width: 15%;">Action</th>
                    </thead>
                    <tbody>
                        @foreach ($recruiters as $recruiter)
                            <tr>
                                <td>{{ $loop->index + 1 }}</td>
                                <td>{{ $recruiter->first_name . ' ' . $recruiter->last_name ?? 'N/A' }}</td>
                                <td>{{ $recruiter->email ?? 'N/A' }}</td>
                                <td>{{ $recruiter->phone ?? 'N/A' }}</td>
                                <td>{{ $recruiter->country ?? 'N/A' }}</td>
                                <td>{{ Str::substr($recruiter->qualification, 0, 50) ?? 'N/A' }}</td>
                                <td>
                                    @if ($recruiter->avatar)
                                        <img src="{{ $recruiter->avatar }}" alt="Avatar" class="img-thumbnail"
                                            width="50">
                                    @else
                                    <img src="{{ \App\Constants\Constants::DEFAULT_IMAGE_PATH }}" alt="Avatar" class="img-thumbnail" width="50">
                                    @endif
                                </td>
                                <td>
                                    @if ($recruiter->is_active == 1)
                                        <a href="{{ route('admin.recruiter.inactive', $recruiter->id) }}"
                                            class="badge badge-success">Active</a>
                                    @else
                                        <a href="{{ route('admin.recruiter.active', $recruiter->id) }}"
                                            class="badge badge-danger">Inactive</a>
                                    @endif
                                </td>
                                <td>
                                    <div class="d-flex">
                                        <a href="{{ route('admin.recruiter.edit', $recruiter->id) }}"
                                            class="btn btn-sm btn-primary mr-1"><i class="fa fa-pen text-light"></i></a>
                                        <a href="javascript:void(0);"
                                            onclick="if (confirm('Are you sure you want to delete this recruiter?')) { event.preventDefault(); document.getElementById('delete-recruiter-{{ $recruiter->id }}').submit(); }"
                                            class="btn btn-sm btn-danger"><i class="fa fa-trash text-light"></i></a>
                                    </div>
                                    <form id="delete-recruiter-{{ $recruiter->id }}"
                                        action="{{ route('admin.recruiter.destroy', $recruiter->id) }}" method="POST"
                                        class="d-none">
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

@push('script')
    <script>
        $(document).ready(function() {
            $('#recruiterList').DataTable({
                responsive: true,
                autoWidth: false,
                language: {
                    search: "Filter records:",
                    lengthMenu: "Display _MENU_ records per page",
                    zeroRecords: "No records found",
                    info: "Showing page _PAGE_ of _PAGES_",
                    infoEmpty: "No records available",
                    infoFiltered: "(filtered from _MAX_ total records)"
                }
            });
        });
    </script>
@endpush