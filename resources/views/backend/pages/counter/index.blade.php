@extends('backend.master')

@section('content')
    <div class="container-fluid overflow-auto pt-2">
        <div class="card">
            <div class="card-header">
                Counters
                <a href="{{ route('admin.counter.create') }}" class="float-right btn btn-sm btn-primary">Add new</a>
            </div>
            <div class="card-body">
                <table class="table table-bordered table-striped">
                    <thead>
                        <th>SL</th>
                        <th>Title</th>
                        <th>Value</th>
                        <th>Status</th>
                        <th>Actions</th>
                    </thead>
                    <tbody>
                        @foreach ($counters as $counter)
                            <tr>
                                <td>{{ $loop->index + 1 }}</td>
                                <td>{{ $counter->title ?? 'No title found' }}</td>
                                <td>{{ $counter->value ?? 'No value found' }}</td>
                                <td>
                                    @if ($counter->is_active == \App\Constants\Constants::ACTIVE)
                                        <a href="{{ route('admin.counter.inactive', $counter->id) }}"
                                            class="badge badge-danger">Inactive</a>
                                    @else
                                        <a href="{{ route('admin.counter.active', $counter->id) }}"
                                            class="badge badge-success">Active</a>
                                    @endif
                                </td>
                                <td>
                                    <a href="{{ route('admin.counter.edit', $counter->id) }}"
                                        class="btn btn-sm btn-primary"><i class="fa fa-pen text-light"></i></a>
                                    <a href="javascript:void(0);"
                                        onclick="if (confirm('Are you sure you want to delete this counter?')) { event.preventDefault(); document.getElementById('delete-counter-{{ $counter->id }}').submit(); }"
                                        class="btn btn-sm btn-danger"><i class="fa fa-trash text-light"></i></a>
                                    <form id="delete-counter-{{ $counter->id }}"
                                        action="{{ route('admin.counter.destroy', $counter->id) }}" method="POST"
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
                    {{ $counters->links() }}
                </div>
            </div>
        </div>
    </div>
@endsection
