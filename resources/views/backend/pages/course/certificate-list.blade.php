@extends('backend.master')
@section('content')
<div class="container-fluid overflow-auto pt-2">
    <div class="card">
        <div class="card-header">
            Certificate Management
            <a href="{{ route('admin.course.certificate.form') }}" class="float-right btn btn-sm btn-primary">Generate Certificate</a>
        </div>
        <div class="card-body">
            <table id="certificateList" class="table table-bordered table-striped">
                <thead>
                    <th>SL</th>
                    <th>Certificate ID</th>
                    <th>Student Name</th>
                    <th>Course Title</th>
                    <th>Generation Type</th>
                    <th>Issue Date</th>
                    <th>Verification Status</th>
                    <th>Actions</th>
                </thead>
                <tbody>
                    @foreach ($certificates as $certificate)
                        <tr>
                            <td>{{ $loop->iteration }}</td>
                            <td>
                                <span class="badge badge-secondary">{{ $certificate->certificate_id }}</span>
                            </td>
                            <td>
                                <strong>{{ $certificate->student?->name ?? 'N/A' }}</strong>
                            </td>
                            <td>
                                {{ Str::limit($certificate->course?->title ?? 'N/A', 40) }}
                            </td>
                            <td>
                                @if($certificate->generation_type === 'auto')
                                    <span class="badge badge-success">Auto</span>
                                @else
                                    <span class="badge badge-warning">Manual</span>
                                @endif
                            </td>
                            <td>
                                {{ $certificate->issued_at ? $certificate->issued_at->format('M j, Y') : 'Not issued' }}
                            </td>
                            <td>
                                @if($certificate->is_verified)
                                    <span class="badge badge-success">
                                        <i class="fas fa-check-circle"></i> Verified
                                    </span>
                                @else
                                    <span class="badge badge-secondary">
                                        <i class="fas fa-clock"></i> Pending
                                    </span>
                                @endif
                            </td>
                            <td>
                                <div class="btn-group" role="group">
                                    <a href="{{ route('admin.course.certificate.show', $certificate->id) }}"
                                       class="btn btn-sm btn-outline-primary"
                                       title="View Certificate">
                                        <i class="fas fa-eye"></i>
                                    </a>
                                    <a href="{{ route('admin.course.certificate.admin.download', $certificate->id) }}"
                                       class="btn btn-sm btn-outline-success"
                                       title="Download PDF">
                                        <i class="fas fa-download"></i>
                                    </a>
                                    <a href="{{ route('certificate.verify', $certificate->certificate_id) }}"
                                       class="btn btn-sm btn-outline-secondary"
                                       target="_blank"
                                       title="Verify Certificate">
                                        <i class="fas fa-check-circle"></i>
                                    </a>
                                    <a href="{{ route('admin.course.certificate.edit', $certificate->id) }}"
                                       class="btn btn-sm btn-outline-info"
                                       title="Edit Certificate">
                                        <i class="fas fa-edit"></i>
                                    </a>
                                    <button type="button"
                                            class="btn btn-sm btn-outline-danger"
                                            title="Delete Certificate"
                                            onclick="if (confirm('Are you sure you want to delete this certificate?')) { document.getElementById('delete-certificate-{{ $certificate->id }}').submit(); }">
                                        <i class="fas fa-trash"></i>
                                    </button>
                                </div>
                                <form id="delete-certificate-{{ $certificate->id }}" action="{{ route('admin.course.certificate.destroy', $certificate->id) }}" method="POST" class="d-none">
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
            $('#certificateList').DataTable({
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