@extends('backend.master')
@section('content')
<div class="container-fluid overflow-auto pt-2">
    <div class="card">
        <div class="card-header d-flex justify-content-between align-items-center">
            <h5 class="mb-0">Popup Details: {{ $popup->title }}</h5>
            <div>
                <a href="{{ route('admin.popups.edit', $popup) }}" class="btn btn-warning btn-sm">
                    <i class="fas fa-edit"></i> Edit
                </a>
                <a href="{{ route('admin.popups.index') }}" class="btn btn-secondary btn-sm">
                    <i class="fas fa-arrow-left"></i> Back to List
                </a>
            </div>
        </div>
        <div class="card-body">
            <div class="row">
                <!-- Basic Info -->
                <div class="col-md-8">
                    <div class="card mb-4">
                        <div class="card-header">
                            <h6 class="mb-0">Basic Information</h6>
                        </div>
                        <div class="card-body">
                            <table class="table table-borderless">
                                <tr>
                                    <th width="200">Title:</th>
                                    <td>{{ $popup->title }}</td>
                                </tr>
                                <tr>
                                    <th>Status:</th>
                                    <td>
                                        <span class="badge badge-{{ $popup->is_active ? 'success' : 'danger' }}">
                                            {{ $popup->is_active ? 'Active' : 'Inactive' }}
                                        </span>
                                    </td>
                                </tr>
                                <tr>
                                    <th>Content:</th>
                                    <td>{{ $popup->content ?: 'No content' }}</td>
                                </tr>
                                <tr>
                                    <th>Created:</th>
                                    <td>{{ $popup->created_at->format('F j, Y g:i A') }}</td>
                                </tr>
                                <tr>
                                    <th>Last Updated:</th>
                                    <td>{{ $popup->updated_at->format('F j, Y g:i A') }}</td>
                                </tr>
                            </table>
                        </div>
                    </div>

                    <!-- Trigger Settings -->
                    <div class="card mb-4">
                        <div class="card-header">
                            <h6 class="mb-0">Trigger Settings</h6>
                        </div>
                        <div class="card-body">
                            <table class="table table-borderless">
                                <tr>
                                    <th width="200">Trigger Type:</th>
                                    <td>
                                        <span class="badge badge-info">{{ ucfirst($popup->trigger_type) }}</span>
                                    </td>
                                </tr>
                                @if($popup->trigger_type === 'time' || $popup->trigger_type === 'both')
                                <tr>
                                    <th>Time Delay:</th>
                                    <td>{{ $popup->trigger_time }} seconds</td>
                                </tr>
                                @endif
                                @if($popup->trigger_type === 'scroll' || $popup->trigger_type === 'both')
                                <tr>
                                    <th>Scroll Threshold:</th>
                                    <td>{{ $popup->trigger_scroll }}%</td>
                                </tr>
                                @endif
                                <tr>
                                    <th>Display Frequency:</th>
                                    <td>{{ ucfirst(str_replace('_', ' ', $popup->display_frequency)) }}</td>
                                </tr>
                                @if($popup->display_duration)
                                <tr>
                                    <th>Auto-close After:</th>
                                    <td>{{ $popup->display_duration }} seconds</td>
                                </tr>
                                @endif
                            </table>
                        </div>
                    </div>

                    <!-- Lead Form Settings -->
                    @if($popup->include_lead_form)
                    <div class="card mb-4">
                        <div class="card-header">
                            <h6 class="mb-0">Lead Form Settings</h6>
                        </div>
                        <div class="card-body">
                            <table class="table table-borderless">
                                <tr>
                                    <th width="200">Form Title:</th>
                                    <td>{{ $popup->form_title ?: 'Default title' }}</td>
                                </tr>
                                <tr>
                                    <th>Form Subtitle:</th>
                                    <td>{{ $popup->form_subtitle ?: 'Default subtitle' }}</td>
                                </tr>
                                <tr>
                                    <th>Button Text:</th>
                                    <td>{{ $popup->button_text }}</td>
                                </tr>
                                <tr>
                                    <th>Success Message:</th>
                                    <td>{{ $popup->success_message }}</td>
                                </tr>
                            </table>
                        </div>
                    </div>
                    @endif
                </div>

                <!-- Sidebar -->
                <div class="col-md-4">
                    <!-- Analytics -->
                    <div class="card mb-4">
                        <div class="card-header">
                            <h6 class="mb-0">Analytics</h6>
                        </div>
                        <div class="card-body">
                            <div class="row text-center">
                                <div class="col-6">
                                    <div class="border-end">
                                        <h4 class="text-primary">{{ number_format($popup->views_count) }}</h4>
                                        <small class="text-muted">Views</small>
                                    </div>
                                </div>
                                <div class="col-6">
                                    <h4 class="text-success">{{ number_format($popup->submissions_count) }}</h4>
                                    <small class="text-muted">Submissions</small>
                                </div>
                            </div>
                            <hr>
                            <div class="text-center">
                                @php
                                    $conversionRate = $popup->views_count > 0 ? round(($popup->submissions_count / $popup->views_count) * 100, 2) : 0;
                                @endphp
                                <h5 class="text-warning">{{ $conversionRate }}%</h5>
                                <small class="text-muted">Conversion Rate</small>
                            </div>
                        </div>
                    </div>

                    <!-- Display Settings -->
                    <div class="card mb-4">
                        <div class="card-header">
                            <h6 class="mb-0">Display Settings</h6>
                        </div>
                        <div class="card-body">
                            <table class="table table-borderless table-sm">
                                <tr>
                                    <th>Size:</th>
                                    <td>{{ ucfirst($popup->popup_size) }}</td>
                                </tr>
                                <tr>
                                    <th>Position:</th>
                                    <td>{{ ucfirst($popup->popup_position) }}</td>
                                </tr>
                                <tr>
                                    <th>Close Button:</th>
                                    <td>
                                        <span class="badge badge-{{ $popup->show_close_button ? 'success' : 'danger' }}">
                                            {{ $popup->show_close_button ? 'Yes' : 'No' }}
                                        </span>
                                    </td>
                                </tr>
                                <tr>
                                    <th>Overlay Clickable:</th>
                                    <td>
                                        <span class="badge badge-{{ $popup->overlay_clickable ? 'success' : 'danger' }}">
                                            {{ $popup->overlay_clickable ? 'Yes' : 'No' }}
                                        </span>
                                    </td>
                                </tr>
                            </table>
                        </div>
                    </div>

                    <!-- Colors -->
                    <div class="card mb-4">
                        <div class="card-header">
                            <h6 class="mb-0">Colors</h6>
                        </div>
                        <div class="card-body">
                            <div class="d-flex align-items-center mb-2">
                                <div class="color-preview me-2" style="width: 30px; height: 30px; background-color: {{ $popup->background_color }}; border: 1px solid #ddd; border-radius: 4px;"></div>
                                <span>Background: {{ $popup->background_color }}</span>
                            </div>
                            <div class="d-flex align-items-center mb-2">
                                <div class="color-preview me-2" style="width: 30px; height: 30px; background-color: {{ $popup->text_color }}; border: 1px solid #ddd; border-radius: 4px;"></div>
                                <span>Text: {{ $popup->text_color }}</span>
                            </div>
                            <div class="d-flex align-items-center">
                                <div class="color-preview me-2" style="width: 30px; height: 30px; background-color: {{ $popup->button_color }}; border: 1px solid #ddd; border-radius: 4px;"></div>
                                <span>Button: {{ $popup->button_color }}</span>
                            </div>
                        </div>
                    </div>

                    <!-- Targeting -->
                    <div class="card mb-4">
                        <div class="card-header">
                            <h6 class="mb-0">Page Targeting</h6>
                        </div>
                        <div class="card-body">
                            @if($popup->show_on_all_pages)
                                <p class="mb-0">
                                    <span class="badge badge-info">All Pages</span>
                                </p>
                            @else
                                @if($popup->target_pages && count($popup->target_pages) > 0)
                                    <strong>Target Pages:</strong>
                                    <ul class="list-unstyled mt-1">
                                        @foreach($popup->target_pages as $page)
                                            <li><small class="badge badge-success">{{ $page }}</small></li>
                                        @endforeach
                                    </ul>
                                @endif
                            @endif
                            
                            @if($popup->exclude_pages && count($popup->exclude_pages) > 0)
                                <strong>Excluded Pages:</strong>
                                <ul class="list-unstyled mt-1">
                                    @foreach($popup->exclude_pages as $page)
                                        <li><small class="badge badge-warning">{{ $page }}</small></li>
                                    @endforeach
                                </ul>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection