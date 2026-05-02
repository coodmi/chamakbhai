@extends('backend.master')
@section('content')
<div class="container-fluid overflow-auto py-2">
    <div class="card">
        <div class="card-header">
            <h4>Edit FAQ for: {{ $courseBundle->name }}</h4>
            <div class="float-right">
                <a href="{{ route('admin.course-bundles.faq.index', $courseBundle) }}" class="btn btn-sm btn-secondary">Back to FAQs</a>
            </div>
        </div>
        <div class="card-body">
            <form action="{{ route('admin.course-bundles.faq.update', [$courseBundle, $faq]) }}" method="POST">
                @csrf
                @method('PUT')
                <div class="row">
                    <div class="col-md-8">
                        <div class="form-group">
                            <label for="question">Question <span class="text-danger">*</span></label>
                            <input type="text" 
                                   class="form-control @error('question') is-invalid @enderror" 
                                   name="question" 
                                   id="question" 
                                   value="{{ old('question', $faq->question) }}" 
                                   placeholder="Enter the FAQ question"
                                   maxlength="500">
                            @error('question')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="form-group">
                            <label for="answer">Answer <span class="text-danger">*</span></label>
                            <textarea class="form-control summernote @error('answer') is-invalid @enderror" 
                                      name="answer" 
                                      id="answer" 
                                      rows="8" 
                                      placeholder="Enter the FAQ answer">{{ old('answer', $faq->answer) }}</textarea>
                            @error('answer')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <div class="col-md-4">
                        <div class="card">
                            <div class="card-header">
                                <h5>FAQ Settings</h5>
                            </div>
                            <div class="card-body">
                                <div class="form-group">
                                    <label for="sort_order">Sort Order</label>
                                    <input type="number" 
                                           class="form-control @error('sort_order') is-invalid @enderror" 
                                           name="sort_order" 
                                           id="sort_order" 
                                           value="{{ old('sort_order', $faq->sort_order) }}" 
                                           min="0"
                                           placeholder="0">
                                    <small class="form-text text-muted">Lower numbers appear first</small>
                                    @error('sort_order')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="form-group mb-0">
                                    <button type="submit" class="btn btn-primary btn-block">
                                        <i class="fas fa-save"></i> Update FAQ
                                    </button>
                                </div>
                            </div>
                        </div>

                        <div class="card mt-3">
                            <div class="card-header">
                                <h5>Bundle Information</h5>
                            </div>
                            <div class="card-body">
                                <p><strong>Bundle:</strong> {{ $courseBundle->name }}</p>
                                <p><strong>Courses:</strong> {{ $courseBundle->courses->count() }}</p>
                                <p><strong>Total FAQs:</strong> {{ $courseBundle->faqs->count() }}</p>
                                <p><strong>Created:</strong> {{ $faq->created_at->format('M d, Y') }}</p>
                            </div>
                        </div>
                    </div>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
