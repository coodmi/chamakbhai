@extends('backend.master')

@section('content')
    <div class="container overflow-auto pt-2">
        <div class="card">
            <div class="card-header">
                Dream Job
            </div>
            <div class="card-body">
                <form action="{{ route('admin.job.dream.store') }}" method="POST" enctype="multipart/form-data">
                    @csrf

                    <div class="form-group">
                        <label for="title">Title <span class="text-danger">*</span></label>
                        <input type="text" name="title" value="{{ $dreamJob->title ?? old('title') }}" placeholder="Enter title"
                            class="form-control @error('title') is-invalid @enderror" id="title">
                        @error('title')
                            <span class="text-danger">
                                <small>{{ $message }}</small>
                            </span>
                        @enderror
                    </div>

                    <div class="form-group">
                        <label for="description">Descriptions</label>
                        <textarea name="description" rows="8"
                            placeholder="Enter job descriptions"
                            class="summernote form-control @error('description') is-invalid @enderror" id="description">{{ $dreamJob->description ?? old('description') }}</textarea>
                        @error('description')
                            <span class="text-danger">
                                <small>{{ $message }}</small>
                            </span>
                        @enderror
                    </div>

                    <div class="form-group">
                        <label for="image">Image <span class="text-danger">*</span></label>
                        <input type="file" name="image"
                            class="form-control @error('image') is-invalid @enderror" id="image">
                            @if($dreamJob)
                            <img src="{{ asset($dreamJob->image) }}" height="100" width="100"/> 
                            @endif
                        @error('image')
                            <span class="text-danger">
                                <small>{{ $message }}</small>
                            </span>
                        @enderror
                    </div>

                    <div>
                        <button type="submit" class="btn btn-sm btn-primary mt-3">Submit</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection
