@extends('backend.master')

@section('content')
    <div class="container-fluid overflow-auto pt-2">
        <div class="card">
            <div class="card-header">
                Salaries
                <a href="{{ route('admin.salary.create') }}" class="float-right btn btn-sm btn-primary">Add new</a>
            </div>
            <div class="card-body">
                <table class="table table-bordered table-striped">
                    <thead>
                        <th>SL</th>
                        <th>From</th>
                        <th>To</th>
                        <th>Frequency</th>
                        <th>Status</th>
                        <th>Actions</th>
                    </thead>
                    <tbody>
                        @foreach ($salaries as $salary)
                            @php
                                $parts = explode(' ', $salary->salary_range);
                                $from = $parts[0];
                                $to = $parts[2];
                                $frequency = $parts[3];
                            @endphp
                            <tr>
                                <td>{{ $loop->index + 1 }}</td>
                                <td>{{ $from }}</td>
                                <td>{{ $to }}</td>
                                <td>{{ $frequency }}</td>
                                <td>
                                    @if ($salary->is_active == \App\Constants\Constants::ACTIVE)
                                        <a href="{{ route('admin.salary.inactive', $salary->id) }}"
                                            class="badge badge-danger">Inactive</a>
                                    @else
                                        <a href="{{ route('admin.salary.active', $salary->id) }}"
                                            class="badge badge-success">Active</a>
                                    @endif
                                </td>
                                <td>
                                    <a href="{{ route('admin.salary.edit', $salary->id) }}"
                                        class="btn btn-sm btn-primary"><i class="fa fa-pen text-light"></i></a>
                                    <a href="javascript:void(0);"
                                        onclick="if (confirm('Are you sure you want to delete this counter?')) { event.preventDefault(); document.getElementById('delete-counter-{{ $salary->id }}').submit(); }"
                                        class="btn btn-sm btn-danger"><i class="fa fa-trash text-light"></i></a>
                                    <form id="delete-counter-{{ $salary->id }}"
                                        action="{{ route('admin.salary.destroy', $salary->id) }}" method="POST"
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
                    {{ $salaries->links() }}
                </div>
            </div>
        </div>
    </div>
@endsection
