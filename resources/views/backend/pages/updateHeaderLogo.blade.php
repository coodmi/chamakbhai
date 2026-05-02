@extends('backend.master')

@section('content')
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-md-8">
                <div class="card">
                    <!-- Success Message -->
                    @if (session('success'))
                        <div class="alert alert-success alert-dismissible fade show" role="alert">
                            {{ session('success') }}
                            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                        </div>
                    @endif

                    <!-- Error Messages -->
                    @if ($errors->any())
                        <div class="alert alert-danger alert-dismissible fade show" role="alert">
                            <ul>
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                        </div>
                    @endif

                    <div class="card-header">{{ __('Update Logo') }}</div>

                    <div class="card-body">
                        <form method="POST" action="{{ route('admin.logo.update') }}" enctype="multipart/form-data">
                            @csrf

                            <!-- Display Current Logo -->
                            <div class="mb-3">
                                <label for="currentLogo" class="form-label">Current Logo</label>
                                <div>
                                    <img src="{{ asset('frontend/assets/images/logo.png') }}" alt="Current Logo"
                                        style="max-width: 200px; max-height: 100px;">
                                </div>
                            </div>

                            <!-- Logo Upload -->
                            <div class="mb-3">
                                <label for="logo" class="form-label">Upload New Logo</label>
                                <input type="file" class="form-control" id="logo" name="logo" accept="image/*"
                                    required>
                            </div>

                            <div class="text-end">
                                <button type="submit" class="btn btn-primary">Update Logo</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
