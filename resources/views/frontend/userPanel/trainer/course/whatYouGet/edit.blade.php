@extends('frontend.userPanel.trainer.trainerMaster')

@section('title')
    Edit Course What You Get
@endsection

@section('userContent')
    <div class="container mt-4">
        <h2>Edit What You Get - {{ $whatYouGet->course->title }}</h2>

        <!-- Display success or error messages -->
        @if (session('success'))
            <div class="alert alert-success">
                {{ session('success') }}
            </div>
        @elseif(session('error'))
            <div class="alert alert-danger">
                {{ session('error') }}
            </div>
        @endif

        <form action="{{ route('trainer.courses.whatYouGet.update', $whatYouGet->course_id) }}" method="POST">
            @csrf
            @method('PUT')

            <div class="form-group mb-3">
                <label for="line1">Line 1</label>
                <input type="text" name="line1" id="line1" class="form-control"
                    value="{{ old('line1', $whatYouGet->line1) }}">
                @error('line1')
                    <div class="text-danger">{{ $message }}</div>
                @enderror
            </div>

            <div class="form-group mb-3">
                <label for="line2">Line 2</label>
                <input type="text" name="line2" id="line2" class="form-control"
                    value="{{ old('line2', $whatYouGet->line2) }}">
                @error('line2')
                    <div class="text-danger">{{ $message }}</div>
                @enderror
            </div>

            <div class="form-group mb-3">
                <label for="line3">Line 3</label>
                <input type="text" name="line3" id="line3" class="form-control"
                    value="{{ old('line3', $whatYouGet->line3) }}">
                @error('line3')
                    <div class="text-danger">{{ $message }}</div>
                @enderror
            </div>

            <div class="form-group mb-3">
                <label for="line4">Line 4</label>
                <input type="text" name="line4" id="line4" class="form-control"
                    value="{{ old('line4', $whatYouGet->line4) }}">
                @error('line4')
                    <div class="text-danger">{{ $message }}</div>
                @enderror
            </div>

            <div class="form-group mb-3">
                <label for="line5">Line 5</label>
                <input type="text" name="line5" id="line5" class="form-control"
                    value="{{ old('line5', $whatYouGet->line5) }}">
                @error('line5')
                    <div class="text-danger">{{ $message }}</div>
                @enderror
            </div>

            <div class="form-group mb-3">
                <label for="line6">Line 6</label>
                <input type="text" name="line6" id="line6" class="form-control"
                    value="{{ old('line6', $whatYouGet->line6) }}">
                @error('line6')
                    <div class="text-danger">{{ $message }}</div>
                @enderror
            </div>

            <button type="submit" class="btn btn-success">Update What You Get</button>
            <a href="{{ route('trainer.courses.whatYouGet.index') }}" class="btn btn-secondary">Cancel</a>
        </form>
    </div>
@endsection
