@extends('backend.master')

@section('content')
<div class="container-fluid overflow-auto pt-2">
     <div class="card">
         <div class="card-header">
             Edit a new review for course
             <a href="{{ route('admin.review.index') }}" class="float-right btn btn-sm btn-primary">Manage</a>
         </div>
         <div class="card-body">
             <form action="{{ route('admin.review.update', $review->id) }}" method="POST">
                 @csrf

                <div>
                    <label for="user_id">Student <span class="text-danger">*</span></label>
                    <select class="form-control" name="user_id" id="user_id">
                        <option value="" selected>Select A Student</option>
                        @foreach ($students as $student)
                            <option value="{{ $student->id }}" {{ $review->user_id == $student->id ? 'selected' : '' }}>{{ $student->name }}</option>
                        @endforeach
                    </select>
                    <div>
                        @error('user_id')
                            <span class="text-danger">
                                <small>{{ $message }}</small>
                            </span>
                        @enderror
                    </div>
                </div>

                <div>
                    <label for="course_id">Courses <span class="text-danger">*</span></label>
                    <select class="form-control" name="course_id" id="course_id">
                        <option value="" selected>Select A Course</option>
                        @foreach ($courses as $course)
                            <option value="{{ $course->id }}" {{ $review->course_id == $course->id ? 'selected' : '' }}>{{ $course->title }}</option>
                        @endforeach
                    </select>
                    <div>
                        @error('course_id')
                            <span class="text-danger">
                                <small>{{ $message }}</small>
                            </span>
                        @enderror
                    </div>
                </div>

                 <div>
                     <label for="description">Description <span class="text-danger">*</span></label>
                     <textarea class="form-control @error('description') is-invalid @enderror" name="description" id="description">{{ $review->description ?? old('description') }}</textarea>
                     <div>
                         @error('description')
                             <span class="text-danger">
                                 <small>{{ $message }}</small>
                             </span>
                         @enderror
                     </div>
                 </div>
                 <div>
                     <label for="value">Rating <span class="text-danger">*</span></label>
                     <input type="number" name="rating" value="{{ $review->rating ?? old('rating') }}" class="form-control @error('rating') is-invalid @enderror" id="rating">
                     <div>
                         @error('rating')
                             <span class="text-danger">
                                 <small>{{ $message }}</small>
                             </span>
                         @enderror
                     </div>
                 </div>
                 
                 <div>
                     <label for="value">Url <span class="text-danger">*</span></label>
                     <input type="url" name="url" value="{{ $review->url ?? old('url') }}" class="form-control @error('url') is-invalid @enderror" id="url">
                     <div>
                         @error('url')
                             <span class="text-danger">
                                 <small>{{ $message }}</small>
                             </span>
                         @enderror
                     </div>
                 </div>
                 
                 <div>
                     <button type="submit" class="btn btn-sm btn-primary mt-3">Submit</button>
                 </div>
             </form>
         </div>
     </div>
 </div>
@endsection
