@extends('backend.master')

@section('content')
    <div class="container-fluid overflow-auto pt-2">
        <div>
            @if (session('error'))
                <div class="alert alert-danger">
                    {{ session('error') }}
                </div>
            @endif
        </div>
        <div class="card">
            <div class="card-header">
                Create a new slider
                <a href="{{ route('admin.slider.index') }}" class="float-right btn btn-sm btn-primary">Show Data</a>
            </div>
            <div class="card-body">
                <form action="{{ route('admin.slider.store') }}" method="POST" enctype="multipart/form-data">
                    @csrf

                    <div class="d-none">
                        <label for="header">Slider header</label>
                        <input type="text" name="header" value="{{ old('header') }}" class="form-control @error('header') is-invalid @enderror" id="header">
                        <div>
                            @error('header')
                                <span class="text-danger">
                                    <small>{{ $message }}</small>
                                </span>
                            @enderror
                        </div>
                    </div>
                    <div>
                        <label for="image">Slider image</label>
                        <input type="file" name="image" value="{{ old('image') }}" class="form-control @error('image') is-invalid @enderror" id="image" accept=".png,.jpg,.jpeg,.webp,.svg">
                        <div>
                            @error('image')
                                <span class="text-danger">
                                    <small>{{ $message }}</small>
                                </span>
                            @enderror
                        </div>
                    </div>
                    <div class="d-none">
                        <label for="content">Slider content</label>
                        <textarea name="content" class="form-control @error('content') is-invalid @enderror" id="content" cols="30" rows="5">{{ old('content') }}</textarea>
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