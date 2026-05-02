@extends('backend.master')

@section('content')
    <div class="container-fluid overflow-auto pt-2">
        <div class="card">
            <div class="card-header">
                Testimonials
                <a href="{{ route('admin.testimonial.create') }}" class="float-right btn btn-sm btn-primary">Add New</a>
            </div>
            <div class="card-body">
                <table class="table table-bordered table-striped">
                    <thead>
                        <th>SL</th>
                        <th>Name</th>
                        <th>Designation</th>
                        <th>Rating</th>
                        <th>Image</th>
                        <th>Action</th>
                    </thead>
                    <tbody>
                        @foreach ($testimonials as $testimonial)
                            <tr>
                                <td>{{ $loop->iteration }}</td>
                                <td>{{ $testimonial->name ?? 'No name provided' }}</td>
                                <td>{{ $testimonial->designation ?? 'No designation provided' }}</td>
                                <td>
                                    {{ $testimonial->rating }} Out of 5
                                </td>
                                <td>
                                    @if ($testimonial->image)
                                        <img src="{{ asset($testimonial->image) }}" alt="Testimonial Image"
                                            style="height: 50px; width: 50px; border-radius: 50%;" />
                                    @else
                                        No image
                                    @endif
                                </td>
                                <td>
                                    <a href="{{ route('admin.testimonial.edit', $testimonial->id) }}"
                                        class="btn btn-sm btn-primary">
                                        <i class="fa fa-pen text-light"></i>
                                    </a>
                                    <a href="javascript:void(0);"
                                        onclick="if (confirm('Are you sure you want to delete this testimonial?')) { event.preventDefault(); document.getElementById('delete-testimonial-{{ $testimonial->id }}').submit(); }"
                                        class="btn btn-sm btn-danger">
                                        <i class="fa fa-trash text-light"></i>
                                    </a>
                                    <form id="delete-testimonial-{{ $testimonial->id }}"
                                        action="{{ route('admin.testimonial.destroy', $testimonial->id) }}" method="POST"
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
                    {{ $testimonials->links() }}
                </div>
            </div>
        </div>
    </div>
@endsection
