@extends('backend.master')

@section('content')
<div class="container-fluid overflow-auto pt-2">
    <div class="card">
        <div class="card-header d-flex justify-content-between align-items-center">
            <h5 class="mb-0">Success Stories Management</h5>
            <a href="{{ route('admin.success-stories.create') }}" class="btn btn-primary btn-sm">
                <i class="fas fa-plus"></i> Add New Story
            </a>
        </div>
        <div class="card-body">
            @if(session('success'))
                <div class="alert alert-success alert-dismissible fade show" role="alert">
                    {{ session('success') }}
                    <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
            @endif

            <div class="table-responsive">
                <table class="table table-bordered table-striped">
                    <thead>
                        <tr>
                            <th style="width: 5%;">SL</th>
                            <th style="width: 15%;">Student Name</th>
                            <th style="width: 10%;">Category</th>
                            <th style="width: 15%;">Course</th>
                            <th style="width: 10%;">Content Type</th>
                            <th style="width: 8%;">Featured</th>
                            <th style="width: 8%;">Published</th>
                            <th style="width: 8%;">Order</th>
                            <th style="width: 10%;">Created</th>
                            <th style="width: 15%;">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($successStories as $story)
                            <tr>
                                <td>{{ $loop->iteration + ($successStories->currentPage() - 1) * $successStories->perPage() }}</td>
                                <td>
                                    <div class="d-flex align-items-center">
                                        @if($story->profile_photo)
                                            <img src="{{ $story->profile_photo }}" alt="{{ $story->student_name }}" 
                                                 class="rounded-circle me-2" width="30" height="30">
                                        @endif
                                        <div>
                                            <strong>{{ $story->student_name }}</strong>
                                            @if($story->designation)
                                                <br><small class="text-muted">{{ $story->designation }}</small>
                                            @endif
                                        </div>
                                    </div>
                                </td>
                                <td>
                                    <span class="badge badge-info">{{ $story->formatted_category }}</span>
                                </td>
                                <td>
                                    @if($story->course)
                                        <small>{{ Str::limit($story->course->title, 30) }}</small>
                                    @elseif($story->program_completed)
                                        <small>{{ Str::limit($story->program_completed, 30) }}</small>
                                    @else
                                        <span class="text-muted">-</span>
                                    @endif
                                </td>
                                <td>
                                    <span class="badge badge-secondary">{{ ucfirst($story->content_type) }}</span>
                                </td>
                                <td>
                                    <button class="btn btn-sm toggle-featured" 
                                            data-id="{{ $story->id }}" 
                                            data-featured="{{ $story->is_featured ? 'true' : 'false' }}">
                                        @if($story->is_featured)
                                            <i class="fas fa-star text-warning"></i>
                                        @else
                                            <i class="far fa-star text-muted"></i>
                                        @endif
                                    </button>
                                </td>
                                <td>
                                    <button class="btn btn-sm toggle-published" 
                                            data-id="{{ $story->id }}" 
                                            data-published="{{ $story->is_published ? 'true' : 'false' }}">
                                        @if($story->is_published)
                                            <i class="fas fa-eye text-success"></i>
                                        @else
                                            <i class="fas fa-eye-slash text-danger"></i>
                                        @endif
                                    </button>
                                </td>
                                <td>
                                    <span class="badge badge-light">{{ $story->display_order }}</span>
                                </td>
                                <td>
                                    <small>{{ $story->created_at->format('M d, Y') }}</small>
                                </td>
                                <td>
                                    <div class="btn-group" role="group">
                                        <a href="{{ route('admin.success-stories.show', $story) }}" 
                                           class="btn btn-info btn-sm" title="View">
                                            <i class="fas fa-eye"></i>
                                        </a>
                                        <a href="{{ route('admin.success-stories.edit', $story) }}" 
                                           class="btn btn-warning btn-sm" title="Edit">
                                            <i class="fas fa-edit"></i>
                                        </a>
                                        <form action="{{ route('admin.success-stories.destroy', $story) }}" 
                                              method="POST" class="d-inline" 
                                              onsubmit="return confirm('Are you sure you want to delete this success story?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-danger btn-sm" title="Delete">
                                                <i class="fas fa-trash"></i>
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="10" class="text-center py-4">
                                    <div class="text-muted">
                                        <i class="fas fa-inbox fa-3x mb-3"></i>
                                        <p>No success stories found.</p>
                                        <a href="{{ route('admin.success-stories.create') }}" class="btn btn-primary">
                                            Create First Story
                                        </a>
                                    </div>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            @if($successStories->hasPages())
                <div class="d-flex justify-content-center">
                    {{ $successStories->links() }}
                </div>
            @endif
        </div>
    </div>
</div>
@endsection

@push('script')
<script>
$(document).ready(function() {
    // Toggle featured status
    $('.toggle-featured').click(function() {
        const button = $(this);
        const storyId = button.data('id');
        const isFeatured = button.data('featured') === 'true';
        
        $.ajax({
            url: `/admin/success-stories/${storyId}/toggle-featured`,
            method: 'POST',
            data: {
                _token: '{{ csrf_token() }}'
            },
            success: function(response) {
                if (response.success) {
                    const icon = button.find('i');
                    if (response.is_featured) {
                        icon.removeClass('far text-muted').addClass('fas text-warning');
                        button.data('featured', 'true');
                    } else {
                        icon.removeClass('fas text-warning').addClass('far text-muted');
                        button.data('featured', 'false');
                    }
                    
                    // Show success message
                    showAlert('success', response.message);
                }
            },
            error: function() {
                showAlert('danger', 'Error updating featured status');
            }
        });
    });

    // Toggle published status
    $('.toggle-published').click(function() {
        const button = $(this);
        const storyId = button.data('id');
        const isPublished = button.data('published') === 'true';
        
        $.ajax({
            url: `/admin/success-stories/${storyId}/toggle-published`,
            method: 'POST',
            data: {
                _token: '{{ csrf_token() }}'
            },
            success: function(response) {
                if (response.success) {
                    const icon = button.find('i');
                    if (response.is_published) {
                        icon.removeClass('fa-eye-slash text-danger').addClass('fa-eye text-success');
                        button.data('published', 'true');
                    } else {
                        icon.removeClass('fa-eye text-success').addClass('fa-eye-slash text-danger');
                        button.data('published', 'false');
                    }
                    
                    // Show success message
                    showAlert('success', response.message);
                }
            },
            error: function() {
                showAlert('danger', 'Error updating published status');
            }
        });
    });

    function showAlert(type, message) {
        const alertHtml = `
            <div class="alert alert-${type} alert-dismissible fade show" role="alert">
                ${message}
                <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
        `;
        $('.card-body').prepend(alertHtml);
        
        // Auto dismiss after 3 seconds
        setTimeout(function() {
            $('.alert').alert('close');
        }, 3000);
    }
});
</script>
@endpush
