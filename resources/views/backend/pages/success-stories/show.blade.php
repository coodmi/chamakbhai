@extends('backend.master')

@section('content')
<div class="container-fluid overflow-auto pt-2">
    <div class="card">
        <div class="card-header d-flex justify-content-between align-items-center">
            <h5 class="mb-0">Success Story Details</h5>
            <div class="btn-group">
                <a href="{{ route('admin.success-stories.index') }}" class="btn btn-secondary btn-sm">
                    <i class="fas fa-arrow-left"></i> Back to List
                </a>
                <a href="{{ route('admin.success-stories.edit', $successStory) }}" class="btn btn-warning btn-sm">
                    <i class="fas fa-edit"></i> Edit
                </a>
                <form action="{{ route('admin.success-stories.destroy', $successStory) }}" method="POST" class="d-inline" 
                      onsubmit="return confirm('Are you sure you want to delete this success story?')">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-danger btn-sm">
                        <i class="fas fa-trash"></i> Delete
                    </button>
                </form>
            </div>
        </div>
        <div class="card-body">
            <div class="row">
                <!-- Student Information -->
                <div class="col-lg-8">
                    <div class="card mb-4">
                        <div class="card-header">
                            <h6 class="mb-0">Student Information</h6>
                        </div>
                        <div class="card-body">
                            <div class="row">
                                <div class="col-md-3">
                                    @if($successStory->profile_photo)
                                        <img src="{{ $successStory->profile_photo }}" alt="{{ $successStory->student_name }}" 
                                             class="img-thumbnail mb-3" style="width: 150px; height: 150px; object-fit: cover;">
                                    @else
                                        <div class="bg-light d-flex align-items-center justify-content-center mb-3" 
                                             style="width: 150px; height: 150px; border-radius: 8px;">
                                            <i class="fas fa-user fa-3x text-muted"></i>
                                        </div>
                                    @endif
                                </div>
                                <div class="col-md-9">
                                    <table class="table table-borderless">
                                        <tr>
                                            <td class="font-weight-bold">Name:</td>
                                            <td>{{ $successStory->student_name }}</td>
                                        </tr>
                                        @if($successStory->student_email)
                                        <tr>
                                            <td class="font-weight-bold">Email:</td>
                                            <td>{{ $successStory->student_email }}</td>
                                        </tr>
                                        @endif
                                        @if($successStory->designation)
                                        <tr>
                                            <td class="font-weight-bold">Designation:</td>
                                            <td>{{ $successStory->designation }}</td>
                                        </tr>
                                        @endif
                                        @if($successStory->company)
                                        <tr>
                                            <td class="font-weight-bold">Company:</td>
                                            <td>{{ $successStory->company }}</td>
                                        </tr>
                                        @endif
                                        @if($successStory->location)
                                        <tr>
                                            <td class="font-weight-bold">Location:</td>
                                            <td>{{ $successStory->location }}</td>
                                        </tr>
                                        @endif
                                    </table>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Course Information -->
                    <div class="card mb-4">
                        <div class="card-header">
                            <h6 class="mb-0">Course Information</h6>
                        </div>
                        <div class="card-body">
                            <table class="table table-borderless">
                                @if($successStory->course)
                                <tr>
                                    <td class="font-weight-bold">Course:</td>
                                    <td>{{ $successStory->course->title }}</td>
                                </tr>
                                @elseif($successStory->program_completed)
                                <tr>
                                    <td class="font-weight-bold">Program:</td>
                                    <td>{{ $successStory->program_completed }}</td>
                                </tr>
                                @endif
                                @if($successStory->completion_date)
                                <tr>
                                    <td class="font-weight-bold">Completion Date:</td>
                                    <td>{{ $successStory->completion_date->format('M d, Y') }}</td>
                                </tr>
                                @endif
                                <tr>
                                    <td class="font-weight-bold">Category:</td>
                                    <td>
                                        <span class="badge badge-info">{{ $successStory->formatted_category }}</span>
                                    </td>
                                </tr>
                                <tr>
                                    <td class="font-weight-bold">Content Type:</td>
                                    <td>
                                        <span class="badge badge-secondary">{{ ucwords(str_replace('_', ' ', $successStory->content_type)) }}</span>
                                    </td>
                                </tr>
                                <tr>
                                    <td class="font-weight-bold">Rating:</td>
                                    <td>
                                        <div class="d-flex align-items-center">
                                            <span class="mr-2">{{ $successStory->rating }}</span>
                                            <div>
                                                @for($i = 1; $i <= 5; $i++)
                                                    @if($i <= floor($successStory->rating))
                                                        <i class="fas fa-star text-warning"></i>
                                                    @elseif($i - 0.5 <= $successStory->rating)
                                                        <i class="fas fa-star-half-alt text-warning"></i>
                                                    @else
                                                        <i class="far fa-star text-warning"></i>
                                                    @endif
                                                @endfor
                                            </div>
                                        </div>
                                    </td>
                                </tr>
                            </table>
                        </div>
                    </div>

                    <!-- Testimonial Content -->
                    <div class="card mb-4">
                        <div class="card-header">
                            <h6 class="mb-0">Testimonial</h6>
                        </div>
                        <div class="card-body">
                            <div class="testimonial-content">
                                {!! nl2br(e($successStory->testimonial_content)) !!}
                            </div>
                        </div>
                    </div>

                    <!-- Video Content -->
                    @if($successStory->video_url && ($successStory->content_type === 'video' || $successStory->content_type === 'mixed'))
                    <div class="card mb-4">
                        <div class="card-header">
                            <h6 class="mb-0">Video</h6>
                        </div>
                        <div class="card-body">
                            <div class="embed-responsive embed-responsive-16by9">
                                <iframe class="embed-responsive-item" src="{{ $successStory->video_embed_url }}" allowfullscreen></iframe>
                            </div>
                            <small class="text-muted mt-2 d-block">
                                Platform: {{ ucfirst($successStory->video_platform) }} | 
                                <a href="{{ $successStory->video_url }}" target="_blank">View Original</a>
                            </small>
                        </div>
                    </div>
                    @endif

                    <!-- Additional Images -->
                    @if($successStory->images && count($successStory->images) > 0)
                    <div class="card mb-4">
                        <div class="card-header">
                            <h6 class="mb-0">Gallery</h6>
                        </div>
                        <div class="card-body">
                            <div class="row">
                                @foreach($successStory->images as $image)
                                <div class="col-md-3 mb-3">
                                    <img src="{{ $image }}" alt="Gallery Image" class="img-thumbnail" style="width: 100%; height: 150px; object-fit: cover;">
                                </div>
                                @endforeach
                            </div>
                        </div>
                    </div>
                    @endif
                </div>

                <!-- Sidebar -->
                <div class="col-lg-4">
                    <!-- Status -->
                    <div class="card mb-4">
                        <div class="card-header">
                            <h6 class="mb-0">Status</h6>
                        </div>
                        <div class="card-body">
                            <div class="form-group">
                                <label>Published:</label>
                                <span class="badge {{ $successStory->is_published ? 'badge-success' : 'badge-secondary' }}">
                                    {{ $successStory->is_published ? 'Yes' : 'No' }}
                                </span>
                            </div>
                            <div class="form-group">
                                <label>Featured:</label>
                                <span class="badge {{ $successStory->is_featured ? 'badge-warning' : 'badge-secondary' }}">
                                    {{ $successStory->is_featured ? 'Yes' : 'No' }}
                                </span>
                            </div>
                            <div class="form-group">
                                <label>Display Order:</label>
                                <span class="badge badge-info">{{ $successStory->display_order ?? 0 }}</span>
                            </div>
                            <div class="form-group">
                                <label>Created:</label>
                                <div>{{ $successStory->created_at->format('M d, Y H:i') }}</div>
                            </div>
                            <div class="form-group mb-0">
                                <label>Last Updated:</label>
                                <div>{{ $successStory->updated_at->format('M d, Y H:i') }}</div>
                            </div>
                        </div>
                    </div>

                    <!-- Career Information -->
                    @if($successStory->previous_role || $successStory->current_role || $successStory->salary_increase_percentage || $successStory->career_change_months)
                    <div class="card mb-4">
                        <div class="card-header">
                            <h6 class="mb-0">Career Progress</h6>
                        </div>
                        <div class="card-body">
                            @if($successStory->previous_role)
                            <div class="form-group">
                                <label>Previous Role:</label>
                                <div>{{ $successStory->previous_role }}</div>
                            </div>
                            @endif
                            @if($successStory->current_role)
                            <div class="form-group">
                                <label>Current Role:</label>
                                <div>{{ $successStory->current_role }}</div>
                            </div>
                            @endif
                            @if($successStory->salary_increase_percentage)
                            <div class="form-group">
                                <label>Salary Increase:</label>
                                <div class="text-success font-weight-bold">+{{ $successStory->salary_increase_percentage }}%</div>
                            </div>
                            @endif
                            @if($successStory->career_change_months)
                            <div class="form-group mb-0">
                                <label>Time to Career Change:</label>
                                <div>{{ $successStory->career_change_months }} months</div>
                            </div>
                            @endif
                        </div>
                    </div>
                    @endif

                    <!-- Skills -->
                    @if($successStory->skills_gained && count($successStory->skills_gained) > 0)
                    <div class="card mb-4">
                        <div class="card-header">
                            <h6 class="mb-0">Skills Gained</h6>
                        </div>
                        <div class="card-body">
                            @foreach($successStory->skills_gained as $skill)
                                <span class="badge badge-primary mr-1 mb-1">{{ $skill }}</span>
                            @endforeach
                        </div>
                    </div>
                    @endif

                    <!-- Achievements -->
                    @if($successStory->achievements && count($successStory->achievements) > 0)
                    <div class="card mb-4">
                        <div class="card-header">
                            <h6 class="mb-0">Key Achievements</h6>
                        </div>
                        <div class="card-body">
                            <ul class="list-unstyled">
                                @foreach($successStory->achievements as $achievement)
                                    <li class="mb-2"><i class="fas fa-check-circle text-success mr-2"></i>{{ $achievement }}</li>
                                @endforeach
                            </ul>
                        </div>
                    </div>
                    @endif

                    <!-- SEO Information -->
                    @if($successStory->slug || $successStory->meta_title || $successStory->meta_description)
                    <div class="card mb-4">
                        <div class="card-header">
                            <h6 class="mb-0">SEO Information</h6>
                        </div>
                        <div class="card-body">
                            @if($successStory->slug)
                            <div class="form-group">
                                <label>Slug:</label>
                                <div><code>{{ $successStory->slug }}</code></div>
                            </div>
                            @endif
                            @if($successStory->meta_title)
                            <div class="form-group">
                                <label>Meta Title:</label>
                                <div>{{ $successStory->meta_title }}</div>
                            </div>
                            @endif
                            @if($successStory->meta_description)
                            <div class="form-group mb-0">
                                <label>Meta Description:</label>
                                <div>{{ $successStory->meta_description }}</div>
                            </div>
                            @endif
                        </div>
                    </div>
                    @endif

                    <!-- Frontend Link -->
                    @if($successStory->is_published)
                    <div class="card">
                        <div class="card-header">
                            <h6 class="mb-0">Frontend Link</h6>
                        </div>
                        <div class="card-body">
                            <a href="{{ route('success-stories.show', $successStory->slug) }}" target="_blank" class="btn btn-outline-primary btn-block">
                                <i class="fas fa-external-link-alt"></i> View on Frontend
                            </a>
                        </div>
                    </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>
@endsection