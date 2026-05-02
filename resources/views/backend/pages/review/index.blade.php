@extends('backend.master')

@section('content')
    <div class="container-fluid overflow-auto pt-2">
        <div class="card">
            <div class="card-header">
                Counters
                <a href="{{ route('admin.review.create') }}" class="float-right btn btn-sm btn-primary">Add new</a>
            </div>
            <div class="card-body">
                <table class="table table-bordered table-striped">
                    <thead>
                        <th>SL</th>
                        <th>Student</th>
                        <th>Course</th>
                        <th>Video</th>
                        <th>Message</th>
                        <th>Rating</th>
                        <th>Actions</th>
                    </thead>
                    <tbody>
                        @foreach ($reviews as $review)
                            <tr>
                                <td>{{ $loop->index + 1 }}</td>
                                <td>{{ $review->student?->name ?? 'No name found' }}</td>
                                <td>{{ $review->course?->title ?? 'No title found' }}</td>
                                <td>{{ $review->course?->url ?? 'No video found' }}</td>
                                <td>
                                    {{ $review->description ?? 'No description found' }}
                                </td>
                                <td>
                                    {{ $review->rating ?? 'No rating found' }}
                                </td>
                                <td>
                                    <a href="{{ route('admin.review.edit', $review->id) }}"
                                        class="btn btn-sm btn-primary"><i class="fa fa-pen text-light"></i></a>
                                    <a href="javascript:void(0);"
                                        onclick="if (confirm('Are you sure you want to delete this review?')) { event.preventDefault(); document.getElementById('delete-review-{{ $review->id }}').submit(); }"
                                        class="btn btn-sm btn-danger"><i class="fa fa-trash text-light"></i></a>
                                    <form id="delete-review-{{ $review->id }}"
                                        action="{{ route('admin.review.destroy', $review->id) }}" method="POST"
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
                    {{ $reviews->links() }}
                </div>
            </div>
        </div>
    </div>
@endsection
