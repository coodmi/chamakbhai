@extends('backend.master')

@section('content')
    <div class="container-fluid overflow-auto pt-2">
        <div class="card">
            <div class="card-header">
                Create Privacy & Policy
            </div>
            <div class="card-body">
                <form action="{{ route('admin.privacy.policy.update') }}" method="POST">
                    @csrf

                    <!-- Content Field -->
                    <div>
                        <label for="content">Content <span class="text-danger">*</span></label>
                        <textarea name="content" placeholder="Enter content" class="summernote form-control @error('content') is-invalid @enderror"
                            id="content">{{ $privacyPolicy->content ?? old('content') }}</textarea>
                        <div>
                            @error('content')
                                <span class="text-danger">
                                    <small>{{ $message }}</small>
                                </span>
                            @enderror
                        </div>
                    </div>
                    <!-- Buttons -->
                    <div>
                        <button type="submit" class="btn btn-sm btn-primary mt-3">Submit</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection
