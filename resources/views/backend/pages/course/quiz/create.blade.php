@extends('backend.master')
@section('content')
<div class="container overflow-auto py-2">
    <div class="card">
        <div class="card-header">
            Create a new quiz
            <a href="{{ route('admin.quiz.index') }}" class="float-right btn btn-sm btn-primary">Manage Quizes</a>
        </div>
        <div class="card-body">
            <form action="{{ route('admin.quiz.store') }}" method="POST">
                @csrf

                <div class="form-group">
                    <label for="course_id">Course <span class="text-danger">*</span></label>
                    <select name="course_id" class="form-control @error('course_id') is-invalid @enderror" id="course_id">
                        @foreach ($courses as $course)
                            <option value="{{ $course->id }}">{{ $course->title }}</option>
                        @endforeach
                    </select>
                </div>

                <div class="form-group">
                    <label for="content">Content <span class="text-danger">*</span></label>
                    <textarea name="content" id="content" class="editor form-control @error('content') is-invalid @enderror" id="content" cols="30" rows="6" placeholder="Enter content...">{{ old('content') }}</textarea>
                    @error('content')
                        <span class="text-danger">
                            <small>{{ $message }}</small>
                        </span>
                    @enderror
                </div>

                <div>
                    <button type="submit" class="btn btn-sm btn-primary mt-3">Submit</button>
                    <a href="{{ route('admin.quiz.index') }}" class="btn btn-sm btn-danger mt-3">Cancel</a>
                </div>
            </form>
        </div>
    </div>
</div>
@push('script')
    <x-editor />
@endpush
@endsection