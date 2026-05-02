@extends('backend.master')

@section('content')
<div class="container-fluid overflow-auto pt-2">
    <div class="card">
        <div class="card-header">
            Promotional Timers
            <a href="{{ route('admin.promotional-timer.create') }}" class="float-right btn btn-sm btn-primary">Add New Timer</a>
        </div>
        <div class="card-body">
            @if(session('success'))
                <div class="alert alert-success">{{ session('success') }}</div>
            @endif
            
            <table class="table table-bordered table-striped">
                <thead>
                    <tr>
                        <th>SL</th>
                        <th>Title</th>
                        <th>Promo Text</th>
                        <th>Variant</th>
                        <th>Start Time</th>
                        <th>End Time</th>
                        <th>Status</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($timers as $timer)
                        <tr>
                            <td>{{ $loop->iteration }}</td>
                            <td>{{ $timer->title }}</td>
                            <td>{{ Str::limit($timer->promo_text, 50) }}</td>
                            <td>
                                <span class="badge badge-info">{{ $timer->getVariantDisplayName() }}</span>
                            </td>
                            <td>{{ $timer->start_time->format('M d, Y H:i') }}</td>
                            <td>{{ $timer->end_time->format('M d, Y H:i') }}</td>
                            <td>
                                @if($timer->isRunning())
                                    <span class="badge badge-success">Active</span>
                                @elseif($timer->is_active)
                                    <span class="badge badge-warning">Scheduled</span>
                                @else
                                    <span class="badge badge-secondary">Inactive</span>
                                @endif
                            </td>
                            <td>
                                <div class="btn-group" role="group">
                                    <a href="{{ route('admin.promotional-timer.edit', $timer) }}" class="btn btn-sm btn-info">
                                        <i class="fas fa-edit"></i>
                                    </a>
                                    
                                    <form action="{{ route('admin.promotional-timer.toggle', $timer) }}" method="POST" style="display: inline;">
                                        @csrf
                                        <button type="submit" class="btn btn-sm {{ $timer->is_active ? 'btn-warning' : 'btn-success' }}">
                                            <i class="fas {{ $timer->is_active ? 'fa-pause' : 'fa-play' }}"></i>
                                        </button>
                                    </form>
                                    
                                    <form action="{{ route('admin.promotional-timer.destroy', $timer) }}" method="POST" style="display: inline;" onsubmit="return confirm('Are you sure you want to delete this timer?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-danger">
                                            <i class="fas fa-trash"></i>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="text-center">No promotional timers found.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
            
            {{ $timers->links() }}
        </div>
    </div>
</div>
@endsection
