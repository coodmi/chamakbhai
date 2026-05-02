@extends('backend.master')

@section('content')
    <div class="container-fluid overflow-auto pt-2">
        <div class="card">
            <div class="card-header">
                Jobs
                <a href="{{ route('admin.job.create') }}" class="float-right btn btn-sm btn-primary">Add new</a>
            </div>
            <div class="card-body">
                <table id="jobTable" class="table table-bordered table-striped">
                    <thead>
                        <th>SL</th>
                        <th>Added By</th>
                        <th>Title</th>
                        <th>Experience</th>
                        <th>Salary Range(BDT)</th>
                        <th>Logo</th>
                        <th>Status</th>
                        <th>Action</th>
                    </thead>
                    <tbody>
                        @foreach ($jobs as $job)
                            <tr>
                                <td>{{ $loop->index + 1 }}</td>
                                <td>{{ $job->user?->name }}</td>
                                <td>{{ $job->title ?? 'No title found' }}</td>
                                <td>{{ $job->experience ?? 'No experience found' }}</td>
                                <td>{{ $job->salary->salary_range ?? 'No salary range found' }}</td>
                                <td>
                                    <img src="{{ asset($job->logo) }}" class="img" alt="logo"
                                        style="height: 50px; width: 50px; border-radius: 50%" />
                                </td>
                                <td>
                                    @if ($job->is_active == \App\Constants\Constants::ACTIVE)
                                        <a href="{{ route('admin.job.inactive', $job->id) }}"
                                            class="badge badge-danger">Inactive</a>
                                    @else
                                        <a href="{{ route('admin.job.active', $job->id) }}"
                                            class="badge badge-success">Active</a>
                                    @endif
                                </td>
                                <td>
                                    <a href="{{ route('admin.job.edit', $job->id) }}" class="btn btn-sm btn-primary"><i
                                            class="fa fa-pen text-light"></i></a>
                                    <a href="javascript:void(0);"
                                        onclick="if (confirm('Are you sure you want to delete this data?')) { event.preventDefault(); document.getElementById('delete-job-{{ $job->id }}').submit(); }"
                                        class="btn btn-sm btn-danger"><i class="fa fa-trash text-light"></i></a>
                                    <form id="delete-job-{{ $job->id }}"
                                        action="{{ route('admin.job.destroy', $job->id) }}" method="POST" class="d-none">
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
            $('#jobTable').DataTable({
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