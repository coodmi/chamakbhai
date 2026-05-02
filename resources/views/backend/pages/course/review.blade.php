@extends('backend.master')
@section('content')
<div class="container-fluid overflow-auto py-2">
    <div class="card">
        <div class="card-header">
            Create a new Course Review
            <a href="{{ route('course.review.list') }}" class="float-right btn btn-sm btn-primary">Manage Review</a>
        </div>
        <div class="card-body">
             @if ($errors->any())
                 @foreach ($errors->all() as $error)
                     <div class="text-danger">{{$error}}</div>
                 @endforeach
             @endif
            <form action="{{ route('course.review.store') }}" method="POST">
                @csrf
                <div class="col-md-12">
                    <div class="row">
                        <div class="col-md-8">

                            <div class="form-group">
                                <label for="course_id">Course</label>
                                <select class="form-control @error('course_id') is-invalid @enderror" name="course_id" id="course_id">
                                    <option value="">Select Course</option>
                                    @foreach ($courses as $course)
                                        <option value="{{ $course->id }}" {{ old('course_id') == $course->id ? 'selected' : '' }}>
                                            {{ $course->title }}
                                        </option>
                                    @endforeach
                                </select>
                                @error('course_id')
                                    <span class="text-danger">
                                        <small>{{ $message }}</small>
                                    </span>
                                @enderror
                            </div>

                            <div class="form-group">
                                <label for="url">Review video <span class="text-danger">*</span></label>
                                <input type="url" name="url" value="{{ old('url') }}"
                                    placeholder="Enter intro video link..."
                                    class="form-control @error('url') is-invalid @enderror" id="url">
                                @error('url')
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
                    <a href="{{ route('course.review.list') }}" class="btn btn-sm btn-danger mt-3">Cancel</a>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection

@push('script')
@endpush