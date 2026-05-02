@extends('backend.master')
@section('content')
<div class="container-fluid overflow-auto py-2">
    <div class="card">
        <div class="card-header">
            Edit Module: {{ $module->module_title }}
            <a href="{{ route('admin.course.modules.index', $course) }}" class="float-right btn btn-sm btn-primary">Back to Modules</a>
        </div>
        <div class="card-body">
            @if ($errors->any())
                <div class="alert alert-danger">
                    <ul class="mb-0">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            @if(session('error'))
                <div class="alert alert-danger alert-dismissible fade show" role="alert">
                    {{ session('error') }}
                    <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
            @endif

            <form action="{{ route('admin.course.modules.update', [$course, $module]) }}" method="POST">
                @csrf
                @method('PUT')
                
                <div class="row">
                    <div class="col-md-6">
                        <div class="form-group">
                            <label for="module_number">Module Number <span class="text-danger">*</span></label>
                            <input type="number" 
                                   name="module_number" 
                                   value="{{ old('module_number', $module->module_number) }}" 
                                   placeholder="Enter module number"
                                   class="form-control @error('module_number') is-invalid @enderror" 
                                   id="module_number" 
                                   required 
                                   min="1">
                            @error('module_number')
                                <span class="text-danger">
                                    <small>{{ $message }}</small>
                                </span>
                            @enderror
                            @php
                                $lessonsCount = $course->lessons()->where('module_number', $module->module_number)->count();
                            @endphp
                            @if($lessonsCount > 0)
                                <small class="form-text text-warning">
                                    <i class="fas fa-exclamation-triangle"></i> 
                                    Warning: This module has {{ $lessonsCount }} lessons. Changing the module number may affect lesson organization.
                                </small>
                            @endif
                        </div>
                    </div>
                    
                    <div class="col-md-6">
                        <div class="form-group">
                            <label for="sort_order">Sort Order</label>
                            <input type="number" 
                                   name="sort_order" 
                                   value="{{ old('sort_order', $module->sort_order) }}" 
                                   placeholder="Enter sort order"
                                   class="form-control @error('sort_order') is-invalid @enderror" 
                                   id="sort_order" 
                                   min="0">
                            @error('sort_order')
                                <span class="text-danger">
                                    <small>{{ $message }}</small>
                                </span>
                            @enderror
                            <small class="form-text text-muted">Controls the display order of modules</small>
                        </div>
                    </div>
                </div>

                <div class="form-group">
                    <label for="module_title">Module Title <span class="text-danger">*</span></label>
                    <input type="text" 
                           name="module_title" 
                           value="{{ old('module_title', $module->module_title) }}" 
                           placeholder="Enter module title (e.g., Introduction to Programming)"
                           class="form-control @error('module_title') is-invalid @enderror" 
                           id="module_title" 
                           required 
                           maxlength="255">
                    @error('module_title')
                        <span class="text-danger">
                            <small>{{ $message }}</small>
                        </span>
                    @enderror
                </div>

                <div class="form-group">
                    <label for="module_description">Module Description</label>
                    <textarea name="module_description" 
                              class="form-control @error('module_description') is-invalid @enderror" 
                              id="module_description" 
                              rows="4" 
                              placeholder="Enter a brief description of what this module covers...">{{ old('module_description', $module->module_description) }}</textarea>
                    @error('module_description')
                        <span class="text-danger">
                            <small>{{ $message }}</small>
                        </span>
                    @enderror
                </div>

                <div class="form-group">
                    <div class="form-check">
                        <input type="hidden" name="is_active" value="0">
                        <input type="checkbox"
                               name="is_active"
                               value="1"
                               class="form-check-input"
                               id="is_active"
                               {{ old('is_active', $module->is_active) ? 'checked' : '' }}>
                        <label class="form-check-label" for="is_active">
                            Active Module
                        </label>
                    </div>
                    <small class="form-text text-muted">Inactive modules won't be displayed to students</small>
                </div>

                <div class="form-group">
                    <button type="submit" class="btn btn-primary">
                        <i class="fas fa-save"></i> Update Module
                    </button>
                    <a href="{{ route('admin.course.modules.index', $course) }}" class="btn btn-secondary">
                        <i class="fas fa-times"></i> Cancel
                    </a>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
