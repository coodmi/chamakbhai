@extends('backend.master')

@section('content')
    <div class="container-fluid overflow-auto pt-2">
        <div class="card">
            <div class="card-header">
                Students
            </div>
            <div class="card-body">
                <table id="studentList" class="table table-bordered table-striped">
                    <thead>
                        <th style="width: 5%;">SL</th>
                        <th style="width: 15%;">Name</th>
                        <th style="width: 20%;">Email</th>
                        <th style="width: 15%;">Phone</th>
                        <th style="width: 20%;">Qualification</th>
                        <th style="width: 20%;">Price</th>
                        <th style="width: 20%;">Course</th>
                        <th style="width: 10%;">Status</th>
                        <th style="width: 15%;">Action</th>
                    </thead>
                    <tbody>
                        @foreach ($students as $student)
                            <tr>
                                <td>{{ $loop->index + 1 }}</td>
                                <td>
                                    @if ($student->avatar)
                                        <img src="{{ $student->avatar }}" alt="Avatar" class="img-thumbnail"
                                            width="50">
                                    @else
                                    <img src="{{ \App\Constants\Constants::DEFAULT_IMAGE_PATH }}" alt="Avatar" class="img-thumbnail" width="50">
                                    @endif
                                    {{ $student->name ?? 'NA' }}
                                </td>
                                <td>{{ $student->email ?? 'N/A' }}</td>
                                <td>{{ $student->phone ?? 'N/A' }}</td>
                                <td>{{ Str::substr($student->qualification, 0, 50) ?? 'N/A' }}</td>
                                <td>
                                    {{ $student->studentCourse?->paid_amount > 0 ? number_format($student->studentCourse?->paid_amount, 2) : 'N/A' }}
                                </td>
                                
                                <td>{{ $student->studentCourse?->course?->title ?? 'N/A' }}</td>
                               
                                <td>
                                    @if ($student->is_active == 1)
                                        <a href="{{ route('admin.student.inactive', $student->id) }}"
                                            class="badge badge-success">Active</a>
                                    @else
                                        <a href="{{ route('admin.student.active', $student->id) }}"
                                            class="badge badge-danger">Inactive</a>
                                    @endif
                                </td>
                                <td>
                                    <div class="d-flex">
                                        <a href="{{ route('admin.student.edit', $student->id) }}"
                                            class="btn btn-sm btn-primary mr-1"><i class="fa fa-pen text-light"></i></a>
                                        <a href="javascript:void(0);"
                                            onclick="if (confirm('Are you sure you want to delete this student?')) { event.preventDefault(); document.getElementById('delete-student-{{ $student->id }}').submit(); }"
                                            class="btn btn-sm btn-danger"><i class="fa fa-trash text-light"></i></a>
                                    </div>
                                    <form id="delete-student-{{ $student->id }}"
                                        action="{{ route('admin.student.destroy', $student->id) }}" method="POST"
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
            $('#studentList').DataTable({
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