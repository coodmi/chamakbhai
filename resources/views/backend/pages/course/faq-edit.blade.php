@extends('backend.master')
@section('content')
<div class="container-fluid overflow-auto py-2">
    <div class="card">
        <div class="card-header">
            Update FAQ
            <a href="{{ route('admin.course.faq.list') }}" class="float-right btn btn-sm btn-primary">Manage Faq</a>
        </div>
        <div class="card-body">
            <form action="{{ route('admin.course.faq.update', ['id' => $faq->id]) }}" method="POST">
                @csrf
                <div class="col-md-12">
                    <div class="row">
                        <div class="col-md-8">
                            <div class="form-group">
                                <label for="course_id">Course <span class="text-danger">*</span></label>
                                <select class="form-control" name="course_id" id="course_id">
                                    <option value="" selected>Select Course</option>
                                    @foreach ($courses as $course)
                                        <option value="{{ $course->id }}" {{ $faq->course_id == $course->id ? 'selected' : '' }}>{{ $course->title }}</option>
                                    @endforeach
                                </select>
                                @error('course_id')
                                    <span class="text-danger">
                                        <small>{{ $message }}</small>
                                    </span>
                                @enderror
                            </div>

                            <div class="form-group">
                                <label for="question">Question <span class="text-danger">*</span></label>
                                <input type="text" name="question" value="{{ $faq->question ?? old('question') }}" placeholder="Enter question"
                                    class="form-control @error('question') is-invalid @enderror" id="question">
                                @error('question')
                                    <span class="text-danger">
                                        <small>{{ $message }}</small>
                                    </span>
                                @enderror
                            </div>
            
                            <div class="form-group">
                                <label for="answer">Answer <span class="text-danger">*</span></label>
                                <textarea name="answer" id="answer" class="form-control @error('answer') is-invalid @enderror" id="answer" cols="30" rows="6" placeholder="Enter answer...">{{ $faq->answer ?? old('answer') }}</textarea>
                                @error('answer')
                                    <span class="text-danger">
                                        <small>{{ $message }}</small>
                                    </span>
                                @enderror
                            </div>
                        </div>
                    </div>
                </div>
                
                <div>
                    <button type="submit" class="btn btn-sm btn-primary mt-3">Submit</button>
                    <a href="{{ route('admin.course.faq.list') }}" class="btn btn-sm btn-danger mt-3">Cancel</a>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection

@push('script')
    
@endpush