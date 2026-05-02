@extends('backend.master')
@section('content')
<div class="container-fluid overflow-auto pt-2">
    <div class="card">
        <div class="card-header">
            <h4>Bundle FAQs: {{ $courseBundle->name }}</h4>
            <div class="float-right">
                <a href="{{ route('admin.course-bundles.faq.create', $courseBundle) }}" class="btn btn-sm btn-primary">Add FAQ</a>
                <a href="{{ route('admin.course-bundles.show', $courseBundle) }}" class="btn btn-sm btn-secondary">Back to Bundle</a>
            </div>
        </div>
        <div class="card-body">
            @if($faqs->count() > 0)
                <table id="faqList" class="table table-bordered table-striped">
                    <thead>
                        <tr>
                            <th>SL</th>
                            <th>Question</th>
                            <th>Answer</th>
                            <th>Sort Order</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($faqs as $faq)
                            <tr>
                                <td>{{ $loop->iteration }}</td>
                                <td>
                                    <strong>{{ Str::limit($faq->question, 80) }}</strong>
                                </td>
                                <td>
                                    {{ Str::limit(strip_tags($faq->answer), 100) }}
                                </td>
                                <td>
                                    <span class="badge badge-info">{{ $faq->sort_order }}</span>
                                </td>
                                <td>
                                    <div class="btn-group" role="group">
                                        <a href="{{ route('admin.course-bundles.faq.edit', [$courseBundle, $faq]) }}" 
                                           class="btn btn-sm btn-warning" title="Edit">
                                            <i class="fas fa-edit"></i>
                                        </a>
                                        <form action="{{ route('admin.course-bundles.faq.destroy', [$courseBundle, $faq]) }}" 
                                              method="POST" 
                                              style="display: inline-block;"
                                              onsubmit="return confirm('Are you sure you want to delete this FAQ?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-sm btn-danger" title="Delete">
                                                <i class="fas fa-trash"></i>
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            @else
                <div class="text-center py-4">
                    <i class="fas fa-question-circle fa-3x text-muted mb-3"></i>
                    <h5 class="text-muted">No FAQs found</h5>
                    <p class="text-muted">Start by adding your first FAQ for this bundle.</p>
                    <a href="{{ route('admin.course-bundles.faq.create', $courseBundle) }}" class="btn btn-primary">
                        <i class="fas fa-plus"></i> Add First FAQ
                    </a>
                </div>
            @endif
        </div>
    </div>
</div>
@endsection

@push('script')
<script>
$(document).ready(function() {
    $('#faqList').DataTable({
        "responsive": true,
        "autoWidth": false,
        "order": [[ 3, "asc" ]], // Sort by sort_order column
        "columnDefs": [
            { "orderable": false, "targets": 4 } // Disable sorting on action column
        ]
    });
});
</script>
@endpush
