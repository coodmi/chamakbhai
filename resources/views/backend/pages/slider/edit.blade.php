@extends('backend.master')

@section('content')
    <div class="container-fluid overflow-auto pt-2">
        <div class="card">
            <div class="card-header">
                Update slider info
                <a href="{{ route('admin.slider.index') }}" class="float-right btn btn-sm btn-primary">Show Data</a>
            </div>
            <div class="card-body">
                <form action="{{ route('admin.slider.update',$slider->id) }}" method="POST" enctype="multipart/form-data">
                    @csrf

                    <div class="d-none">
                        <label for="header">Slider header</label>
                        <input type="text" name="header" class="form-control @error('header') is-invalid @enderror" value="{{ old('header', $slider?->header) }}" id="header">
                        <div>
                            @error('header')
                                <span class="text-danger">
                                    <small>{{ $message }}</small>
                                </span>
                            @enderror
                        </div>
                    </div>
                    <div class="mt-2">
                        <label for="image">Slider image</label>
                        <input type="file" name="image" class="form-control @error('image') is-invalid @enderror" value="{{ old('image', $slider?->image) }}" id="image" accept=".png,.jpg,.jpeg,.webp,.svg">
                        <div class="mt-2">
                            <img src="{{ $slider?->image }}" height="120" class="rounded" alt="Slider image">
                        </div>
                        <div>
                            @error('image')
                                <span class="text-danger">
                                    <small>{{ $message }}</small>
                                </span>
                            @enderror
                        </div>
                    </div>
                    <div class="mt-2 d-none">
                        <label for="content">Slider content</label>
                        <textarea name="content" class="form-control @error('content') is-invalid @enderror" id="content" cols="30" rows="5">{{ old('content', $slider?->content) }}</textarea>
                        <div>
                            @error('content')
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