@extends('backend.master')

@section('content')
    <div class="container-fluid overflow-auto pt-2">
        <div class="card">
            <div class="card-header">
                Edit Counter
                <a href="{{ route('admin.counter.index') }}" class="float-right btn btn-sm btn-primary">Manage</a>
            </div>
            <div class="card-body">
                <form action="{{ route('admin.counter.update', $counter->id) }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    <div>
                        <label for="title">Title <span class="text-danger">*</span></label>
                        <input type="text" name="title" value="{{ $counter->title ?? old('title') }}"
                            class="form-control @error('title') is-invalid @enderror" id="title">
                        <div>
                            @error('title')
                                <span class="text-danger">
                                    <small>{{ $message }}</small>
                                </span>
                            @enderror
                        </div>
                    </div>
                    <div>
                        <label for="value">Value <span class="text-danger">*</span></label>
                        <input type="text" name="value" value="{{ $counter->value ?? old('title') }}"
                            class="form-control @error('value') is-invalid @enderror" id="value">
                        <div>
                            @error('value')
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
