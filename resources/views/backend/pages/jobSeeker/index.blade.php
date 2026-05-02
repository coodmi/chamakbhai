@extends('backend.master')

@section('content')
    <div class="container-fluid overflow-auto pt-2">
        <div class="card">
            <div class="card-header">
                Job Seekers
                <a href="{{ route('admin.jobSeeker.create') }}" class="float-right btn btn-sm btn-primary">Create</a>
            </div>
            <div class="card-body">
                <table id="jobSeeker" class="table table-bordered table-striped">
                    <thead>
                        <th style="width: 5%;">SL</th>
                        <th style="width: 15%;">Name</th>
                        <th style="width: 20%;">Email</th>
                        <th style="width: 15%;">Phone</th>
                        <th style="width: 10%;">Country</th>
                        <th style="width: 20%;">Skills</th>
                        <th style="width: 10%;">Avatar</th>
                        <th style="width: 10%;">Status</th>
                        <th style="width: 15%;">Action</th>
                    </thead>
                    <tbody>
                        @foreach ($jobSeekers as $jobSeeker)
                            <tr>
                                <td>{{ $loop->index + 1 }}</td>
                                <td>{{ $jobSeeker->first_name . ' ' . $jobSeeker->last_name ?? 'N/A' }}</td>
                                <td>{{ $jobSeeker->email ?? 'N/A' }}</td>
                                <td>{{ $jobSeeker->phone ?? 'N/A' }}</td>
                                <td>{{ $jobSeeker->country ?? 'N/A' }}</td>
                                <td>
                                    @foreach ($jobSeeker->skills as $skill)
                                        <span class="badge badge-success">{{ $skill->name ?? 'NA' }}</span>
                                    @endforeach
                                </td>
                                <td>
                                    @if ($jobSeeker->avatar)
                                        <img src="{{ $jobSeeker->avatar }}" alt="Avatar" class="img-thumbnail"
                                            width="50">
                                    @else
                                    <img src="{{ \App\Constants\Constants::DEFAULT_IMAGE_PATH }}" alt="Avatar" class="img-thumbnail" width="50">
                                    @endif
                                </td>
                                <td>
                                    @if ($jobSeeker->is_active == 1)
                                        <a href="{{ route('admin.jobSeeker.inactive', $jobSeeker->id) }}"
                                            class="badge badge-success">Active</a>
                                    @else
                                        <a href="{{ route('admin.jobSeeker.active', $jobSeeker->id) }}"
                                            class="badge badge-danger">Inactive</a>
                                    @endif
                                </td>
                                <td>
                                    <div class="d-flex">
                                        <a href="{{ route('admin.jobSeeker.edit', $jobSeeker->id) }}"
                                            class="btn btn-sm btn-primary mr-1"><i class="fa fa-pen text-light"></i></a>
                                        <a href="javascript:void(0);"
                                            onclick="if (confirm('Are you sure you want to delete this job seeker?')) { event.preventDefault(); document.getElementById('delete-jobSeeker-{{ $jobSeeker->id }}').submit(); }"
                                            class="btn btn-sm btn-danger"><i class="fa fa-trash text-light"></i></a>
                                    </div>
                                    <form id="delete-jobSeeker-{{ $jobSeeker->id }}"
                                        action="{{ route('admin.jobSeeker.destroy', $jobSeeker->id) }}" method="POST"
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
            $('#jobSeeker').DataTable({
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
