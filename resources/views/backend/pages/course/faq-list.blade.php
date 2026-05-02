@extends('backend.master')
@section('content')
<div class="container-fluid overflow-auto pt-2">
    <div class="card">
        <div class="card-header">
            All FAQ
            <a href="{{ route('admin.course.faq.create') }}" class="float-right btn btn-sm btn-primary">Add Faq</a>
        </div>
        <div class="card-body">
            <table id="faqList" class="table table-bordered table-striped">
                <thead>
                    <th>SL</th>
                    <th>Course</th>
                    <th>Question</th>
                    <th>Answer</th>
                    <th>Action</th>
                </thead>
                <tbody>
                    @foreach ($faqs as $faq)
                        <tr>
                            <td>{{ $loop->iteration }}</td>
                            <td>
                                {{ $faq->course?->title }}
                            </td>
                            <td>
                                {{ $faq->question ?? 'NA' }}
                            </td>
                            <td>
                                {{ $faq->answer ?? 'NA' }}
                                
                            </td>
                            
                            <td>
                                <span class="d-flex justify-content-center align-items-center">
                                    <a href="{{ route('admin.course.faq.edit',[$faq->id]) }}" class="btn btn-sm btn-info mr-2"><i class="fa fa-pen text-light"></i></a>
                                    <a href="javascript:void(0);" class="btn btn-sm btn-danger" 
                                        onclick="if (confirm('Are you sure you want to delete this faq?')) { event.preventDefault(); document.getElementById('delete-faq-{{ $faq->id }}').submit(); }">
                                        <i class="fa fa-trash text-light"></i>
                                    </a>
                                </span>
                                <form id="delete-faq-{{ $faq->id }}" action="{{ route('admin.course.faq.destroy', [$faq->id]) }}" method="POST" class="d-none">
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
            $('#faqList').DataTable({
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