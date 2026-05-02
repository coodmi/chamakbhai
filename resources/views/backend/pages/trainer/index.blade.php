@extends('backend.master')

@section('content')
    <div class="container-fluid overflow-auto pt-2">
        <div class="card">
            <div class="card-header">
                Trainers
                <a href="{{ route('admin.trainer.create') }}" class="float-right btn btn-sm btn-success">Create</a>
            </div>
            <div class="card-body">
                <table id="trainersTable" class="table table-bordered table-striped">
                    <thead>
                        <tr>
                            <th style="width: 5%;">SL</th>
                            <th style="width: 15%;">Name</th>
                            <th style="width: 20%;">Email</th>
                            <th style="width: 15%;">Phone</th>
                            <th style="width: 10%;">Country</th>
                            <th style="width: 20%;">Qualification</th>
                            <th style="width: 10%;">Avatar</th>
                            <th style="width: 10%;">Status</th>
                            <th style="width: 10%;">Email verify</th>
                            <th style="width: 15%;">Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($trainers as $trainer)
                            <tr>
                                <td>{{ $loop->index + 1 }}</td>
                                <td>{{ $trainer->first_name . ' ' . $trainer->last_name ?? 'N/A' }}</td>
                                <td>{{ $trainer->email ?? 'N/A' }}</td>
                                <td>{{ $trainer->phone ?? 'N/A' }}</td>
                                <td>{{ $trainer->country ?? 'N/A' }}</td>
                                <td>{{ Str::substr($trainer->qualification, 0, 50) ?? 'N/A' }}</td>
                                <td>
                                    @if ($trainer->avatar)
                                        <img src="{{ $trainer->avatar }}" alt="Avatar" class="img-thumbnail" width="50">
                                    @else
                                        <img src="{{ \App\Constants\Constants::DEFAULT_IMAGE_PATH }}" alt="Avatar" class="img-thumbnail" width="50">
                                    @endif
                                </td>
                                <td>
                                    @if ($trainer->is_active == 1)
                                        <a href="{{ route('admin.trainer.inactive', $trainer->id) }}"
                                            class="badge badge-success">Active</a>
                                    @else
                                        <a href="{{ route('admin.trainer.active', $trainer->id) }}"
                                            class="badge badge-danger">Inactive</a>
                                    @endif
                                </td>
                                <td>
                                    @if ($trainer->verified_at != null)
                                        <a href="#"
                                            class="badge badge-success">Verified</a>
                                    @else
                                        <a href="{{ route('admin.trainer.verify', $trainer->id) }}"
                                            class="badge badge-danger">Verify</a>
                                    @endif
                                </td>
                                <td>
                                    <div class="d-flex">
                                        <a href="{{ route('admin.trainer.edit', $trainer->id) }}"
                                            class="btn btn-sm btn-primary mr-1"><i class="fa fa-pen text-light"></i></a>
                                        <a href="javascript:void(0);"
                                            onclick="if (confirm('Are you sure you want to delete this trainer?')) { event.preventDefault(); document.getElementById('delete-trainer-{{ $trainer->id }}').submit(); }"
                                            class="btn btn-sm btn-danger"><i class="fa fa-trash text-light"></i></a>
                                    </div>
                                    <form id="delete-trainer-{{ $trainer->id }}"
                                        action="{{ route('admin.trainer.destroy', $trainer->id) }}" method="POST" class="d-none">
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
            $('#trainersTable').DataTable({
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
