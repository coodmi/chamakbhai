@extends('backend.master')

@section('content')
<div class="container-fluid overflow-auto py-2">
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header">
                    <h4 class="card-title">
                        Manage Content: {{ $batch->name }}
                        <small class="text-muted">({{ $course->title }})</small>
                    </h4>
                    <div class="card-tools">
                        <a href="{{ route('admin.course.batch.index', $course) }}" class="btn btn-secondary btn-sm">
                            <i class="fas fa-arrow-left"></i> Back to Batches
                        </a>
                    </div>
                </div>

                <div class="card-body">
                    <!-- Batch Info -->
                    <div class="row mb-4">
                        <div class="col-md-3">
                            <div class="info-box">
                                <span class="info-box-icon bg-info"><i class="fas fa-book"></i></span>
                                <div class="info-box-content">
                                    <span class="info-box-text">Lessons</span>
                                    <span class="info-box-number">{{ $batch->batchLessons->count() }}</span>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="info-box">
                                <span class="info-box-icon bg-success"><i class="fas fa-layer-group"></i></span>
                                <div class="info-box-content">
                                    <span class="info-box-text">Modules</span>
                                    <span class="info-box-number">{{ $batch->batchModules->count() }}</span>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="info-box">
                                <span class="info-box-icon bg-warning"><i class="fas fa-tasks"></i></span>
                                <div class="info-box-content">
                                    <span class="info-box-text">Assignments</span>
                                    <span class="info-box-number">{{ $batch->batchAssignments->count() }}</span>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="info-box">
                                <span class="info-box-icon bg-danger"><i class="fas fa-question-circle"></i></span>
                                <div class="info-box-content">
                                    <span class="info-box-text">Quizzes</span>
                                    <span class="info-box-number">{{ $batch->batchQuizzes->count() }}</span>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Content Management Tabs -->
                    <ul class="nav nav-tabs" id="contentTabs" role="tablist">
                        <li class="nav-item">
                            <a class="nav-link active" id="lessons-tab" data-toggle="tab" href="#lessons" role="tab">
                                <i class="fas fa-book"></i> Lessons ({{ $batch->batchLessons->count() }})
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" id="modules-tab" data-toggle="tab" href="#modules" role="tab">
                                <i class="fas fa-layer-group"></i> Modules ({{ $batch->batchModules->count() }})
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" id="assignments-tab" data-toggle="tab" href="#assignments" role="tab">
                                <i class="fas fa-tasks"></i> Assignments ({{ $batch->batchAssignments->count() }})
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" id="quizzes-tab" data-toggle="tab" href="#quizzes" role="tab">
                                <i class="fas fa-question-circle"></i> Quizzes ({{ $batch->batchQuizzes->count() }})
                            </a>
                        </li>
                    </ul>

                    <div class="tab-content mt-3" id="contentTabsContent">
                        <!-- Lessons Tab -->
                        <div class="tab-pane fade show active" id="lessons" role="tabpanel">
                            <div class="d-flex justify-content-between mb-3">
                                <h5>Batch Lessons</h5>
                                <button class="btn btn-primary btn-sm" data-toggle="modal" data-target="#addContentModal" 
                                        data-type="lessons" data-title="Add Lessons">
                                    <i class="fas fa-plus"></i> Add Lessons
                                </button>
                            </div>

                            <div class="table-responsive">
                                <table class="table table-striped">
                                    <thead>
                                        <tr>
                                            <th width="50">Order</th>
                                            <th>Title</th>
                                            <th>Module</th>
                                            <th>Duration</th>
                                            <th>Availability</th>
                                            <th>Status</th>
                                            <th width="150">Actions</th>
                                        </tr>
                                    </thead>
                                    <tbody id="lessons-sortable">
                                        @foreach($batch->batchLessons->sortBy('sort_order') as $batchLesson)
                                        <tr data-id="{{ $batchLesson->id }}">
                                            <td>
                                                <span class="sort-handle"><i class="fas fa-grip-vertical"></i></span>
                                                {{ $batchLesson->sort_order }}
                                            </td>
                                            <td>
                                                <strong>{{ $batchLesson->effective_title }}</strong>
                                                @if($batchLesson->custom_title)
                                                    <small class="text-muted d-block">Custom title</small>
                                                @endif
                                            </td>
                                            <td>Module {{ $batchLesson->lesson->module_number }}</td>
                                            <td>{{ $batchLesson->lesson->duration_minutes }} min</td>
                                            <td>
                                                @if($batchLesson->available_from || $batchLesson->available_until)
                                                    <small>
                                                        @if($batchLesson->available_from)
                                                            From: {{ $batchLesson->available_from->format('M d, Y') }}<br>
                                                        @endif
                                                        @if($batchLesson->available_until)
                                                            Until: {{ $batchLesson->available_until->format('M d, Y') }}
                                                        @endif
                                                    </small>
                                                @else
                                                    <span class="text-muted">Always available</span>
                                                @endif
                                            </td>
                                            <td>
                                                <span class="badge badge-{{ $batchLesson->is_active ? 'success' : 'secondary' }}">
                                                    {{ $batchLesson->is_active ? 'Active' : 'Inactive' }}
                                                </span>
                                            </td>
                                            <td>
                                                <button class="btn btn-sm btn-info edit-content-btn" 
                                                        data-type="lessons" data-id="{{ $batchLesson->lesson_id }}"
                                                        data-batch-id="{{ $batchLesson->id }}">
                                                    <i class="fas fa-edit"></i>
                                                </button>
                                                <button class="btn btn-sm btn-danger remove-content-btn" 
                                                        data-type="lessons" data-id="{{ $batchLesson->lesson_id }}">
                                                    <i class="fas fa-trash"></i>
                                                </button>
                                            </td>
                                        </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                        </div>

                        <!-- Modules Tab -->
                        <div class="tab-pane fade" id="modules" role="tabpanel">
                            <div class="d-flex justify-content-between mb-3">
                                <h5>Batch Modules</h5>
                                <button class="btn btn-primary btn-sm" data-toggle="modal" data-target="#addContentModal" 
                                        data-type="modules" data-title="Add Modules">
                                    <i class="fas fa-plus"></i> Add Modules
                                </button>
                            </div>

                            <div class="table-responsive">
                                <table class="table table-striped">
                                    <thead>
                                        <tr>
                                            <th width="50">Order</th>
                                            <th>Title</th>
                                            <th>Module Number</th>
                                            <th>Availability</th>
                                            <th>Status</th>
                                            <th width="150">Actions</th>
                                        </tr>
                                    </thead>
                                    <tbody id="modules-sortable">
                                        @foreach($batch->batchModules->sortBy('sort_order') as $batchModule)
                                        <tr data-id="{{ $batchModule->id }}">
                                            <td>
                                                <span class="sort-handle"><i class="fas fa-grip-vertical"></i></span>
                                                {{ $batchModule->sort_order }}
                                            </td>
                                            <td>
                                                <strong>{{ $batchModule->effective_title }}</strong>
                                                @if($batchModule->custom_title)
                                                    <small class="text-muted d-block">Custom title</small>
                                                @endif
                                            </td>
                                            <td>{{ $batchModule->module->module_number }}</td>
                                            <td>
                                                @if($batchModule->available_from || $batchModule->available_until)
                                                    <small>
                                                        @if($batchModule->available_from)
                                                            From: {{ $batchModule->available_from->format('M d, Y') }}<br>
                                                        @endif
                                                        @if($batchModule->available_until)
                                                            Until: {{ $batchModule->available_until->format('M d, Y') }}
                                                        @endif
                                                    </small>
                                                @else
                                                    <span class="text-muted">Always available</span>
                                                @endif
                                            </td>
                                            <td>
                                                <span class="badge badge-{{ $batchModule->is_active ? 'success' : 'secondary' }}">
                                                    {{ $batchModule->is_active ? 'Active' : 'Inactive' }}
                                                </span>
                                            </td>
                                            <td>
                                                <button class="btn btn-sm btn-info edit-content-btn" 
                                                        data-type="modules" data-id="{{ $batchModule->module_id }}"
                                                        data-batch-id="{{ $batchModule->id }}">
                                                    <i class="fas fa-edit"></i>
                                                </button>
                                                <button class="btn btn-sm btn-danger remove-content-btn" 
                                                        data-type="modules" data-id="{{ $batchModule->module_id }}">
                                                    <i class="fas fa-trash"></i>
                                                </button>
                                            </td>
                                        </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                        </div>

                        <!-- Assignments Tab -->
                        <div class="tab-pane fade" id="assignments" role="tabpanel">
                            <div class="d-flex justify-content-between mb-3">
                                <h5>Batch Assignments</h5>
                                <button class="btn btn-primary btn-sm" data-toggle="modal" data-target="#addContentModal" 
                                        data-type="assignments" data-title="Add Assignments">
                                    <i class="fas fa-plus"></i> Add Assignments
                                </button>
                            </div>

                            <div class="table-responsive">
                                <table class="table table-striped">
                                    <thead>
                                        <tr>
                                            <th width="50">Order</th>
                                            <th>Title</th>
                                            <th>Deadline</th>
                                            <th>Mark</th>
                                            <th>Status</th>
                                            <th width="150">Actions</th>
                                        </tr>
                                    </thead>
                                    <tbody id="assignments-sortable">
                                        @foreach($batch->batchAssignments->sortBy('sort_order') as $batchAssignment)
                                        <tr data-id="{{ $batchAssignment->id }}">
                                            <td>
                                                <span class="sort-handle"><i class="fas fa-grip-vertical"></i></span>
                                                {{ $batchAssignment->sort_order }}
                                            </td>
                                            <td>
                                                <strong>{{ $batchAssignment->effective_title }}</strong>
                                                @if($batchAssignment->custom_title)
                                                    <small class="text-muted d-block">Custom title</small>
                                                @endif
                                            </td>
                                            <td>
                                                {{ $batchAssignment->effective_deadline ? $batchAssignment->effective_deadline->format('M d, Y') : 'No deadline' }}
                                                @if($batchAssignment->custom_deadline)
                                                    <small class="text-muted d-block">Custom deadline</small>
                                                @endif
                                            </td>
                                            <td>{{ $batchAssignment->effective_mark ?? 'N/A' }}</td>
                                            <td>
                                                <span class="badge badge-{{ $batchAssignment->is_active ? 'success' : 'secondary' }}">
                                                    {{ $batchAssignment->is_active ? 'Active' : 'Inactive' }}
                                                </span>
                                            </td>
                                            <td>
                                                <button class="btn btn-sm btn-info edit-content-btn" 
                                                        data-type="assignments" data-id="{{ $batchAssignment->assignment_id }}"
                                                        data-batch-id="{{ $batchAssignment->id }}">
                                                    <i class="fas fa-edit"></i>
                                                </button>
                                                <button class="btn btn-sm btn-danger remove-content-btn" 
                                                        data-type="assignments" data-id="{{ $batchAssignment->assignment_id }}">
                                                    <i class="fas fa-trash"></i>
                                                </button>
                                            </td>
                                        </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                        </div>

                        <!-- Quizzes Tab -->
                        <div class="tab-pane fade" id="quizzes" role="tabpanel">
                            <div class="d-flex justify-content-between mb-3">
                                <h5>Batch Quizzes</h5>
                                <button class="btn btn-primary btn-sm" data-toggle="modal" data-target="#addContentModal" 
                                        data-type="quizzes" data-title="Add Quizzes">
                                    <i class="fas fa-plus"></i> Add Quizzes
                                </button>
                            </div>

                            <div class="table-responsive">
                                <table class="table table-striped">
                                    <thead>
                                        <tr>
                                            <th width="50">Order</th>
                                            <th>Title</th>
                                            <th>Time Limit</th>
                                            <th>Availability</th>
                                            <th>Status</th>
                                            <th width="150">Actions</th>
                                        </tr>
                                    </thead>
                                    <tbody id="quizzes-sortable">
                                        @foreach($batch->batchQuizzes->sortBy('sort_order') as $batchQuiz)
                                        <tr data-id="{{ $batchQuiz->id }}">
                                            <td>
                                                <span class="sort-handle"><i class="fas fa-grip-vertical"></i></span>
                                                {{ $batchQuiz->sort_order }}
                                            </td>
                                            <td>
                                                <strong>{{ $batchQuiz->effective_title }}</strong>
                                                @if($batchQuiz->custom_title)
                                                    <small class="text-muted d-block">Custom title</small>
                                                @endif
                                            </td>
                                            <td>{{ $batchQuiz->quiz->time_limit_minutes ?? 'No limit' }} min</td>
                                            <td>
                                                @if($batchQuiz->available_from || $batchQuiz->available_until)
                                                    <small>
                                                        @if($batchQuiz->available_from)
                                                            From: {{ $batchQuiz->available_from->format('M d, Y') }}<br>
                                                        @endif
                                                        @if($batchQuiz->available_until)
                                                            Until: {{ $batchQuiz->available_until->format('M d, Y') }}
                                                        @endif
                                                    </small>
                                                @else
                                                    <span class="text-muted">Always available</span>
                                                @endif
                                            </td>
                                            <td>
                                                <span class="badge badge-{{ $batchQuiz->is_active ? 'success' : 'secondary' }}">
                                                    {{ $batchQuiz->is_active ? 'Active' : 'Inactive' }}
                                                </span>
                                            </td>
                                            <td>
                                                <button class="btn btn-sm btn-info edit-content-btn" 
                                                        data-type="quizzes" data-id="{{ $batchQuiz->quiz_id }}"
                                                        data-batch-id="{{ $batchQuiz->id }}">
                                                    <i class="fas fa-edit"></i>
                                                </button>
                                                <button class="btn btn-sm btn-danger remove-content-btn" 
                                                        data-type="quizzes" data-id="{{ $batchQuiz->quiz_id }}">
                                                    <i class="fas fa-trash"></i>
                                                </button>
                                            </td>
                                        </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Add Content Modal -->
<div class="modal fade" id="addContentModal" tabindex="-1" role="dialog">
    <div class="modal-dialog modal-lg" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="addContentModalTitle">Add Content</h5>
                <button type="button" class="close" data-dismiss="modal">
                    <span>&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <div id="availableContentList">
                    <!-- Content will be loaded here via AJAX -->
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancel</button>
                <button type="button" class="btn btn-primary" id="addSelectedContent">Add Selected</button>
            </div>
        </div>
    </div>
</div>

<script>
$(document).ready(function() {
    let currentContentType = '';
    
    // Handle add content modal
    $('[data-target="#addContentModal"]').click(function() {
        currentContentType = $(this).data('type');
        $('#addContentModalTitle').text($(this).data('title'));
        loadAvailableContent(currentContentType);
    });
    
    // Load available content
    function loadAvailableContent(type) {
        $('#availableContentList').html('<div class="text-center"><i class="fas fa-spinner fa-spin"></i> Loading...</div>');
        
        // This would be an AJAX call to get available content
        // For now, showing placeholder
        setTimeout(function() {
            $('#availableContentList').html(`
                <div class="alert alert-info">
                    Available ${type} will be loaded here. This requires implementing the AJAX endpoint.
                </div>
            `);
        }, 500);
    }
    
    // Handle content removal
    $('.remove-content-btn').click(function() {
        if (confirm('Are you sure you want to remove this content from the batch?')) {
            const type = $(this).data('type');
            const id = $(this).data('id');
            
            // AJAX call to remove content
            console.log('Remove', type, id);
        }
    });
    
    // Handle content editing
    $('.edit-content-btn').click(function() {
        const type = $(this).data('type');
        const id = $(this).data('id');
        const batchId = $(this).data('batch-id');
        
        // Open edit modal or redirect to edit page
        console.log('Edit', type, id, batchId);
    });
    
    // Make tables sortable
    $('#lessons-sortable, #modules-sortable, #assignments-sortable, #quizzes-sortable').sortable({
        handle: '.sort-handle',
        update: function(event, ui) {
            const type = $(this).attr('id').replace('-sortable', '');
            const order = $(this).sortable('toArray', {attribute: 'data-id'});
            
            // AJAX call to update order
            console.log('Update order for', type, order);
        }
    });
});
</script>
@endsection
