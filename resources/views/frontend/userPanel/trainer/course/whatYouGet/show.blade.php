@extends('frontend.userPanel.trainer.trainerMaster')

@section('title')
    What You Get for {{ $course->title }}
@endsection

@section('userContent')
    <div class="container mt-4">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h2>What You Get for {{ $course->title }}</h2>
            <a href="{{ route('trainer.courses.whatYouGet.index') }}" class="btn btn-primary">Back to Courses</a>
        </div>

        @if ($whatYouGets->isEmpty())
            <p class="text-center text-muted">No "What You Get" data available.</p>
        @else
            <ul class="list-group">
                @foreach ($whatYouGets as $whatYouGet)
                    <li class="list-group-item"><strong>Line 1:</strong> {{ $whatYouGet->line1 ?? 'N/A' }}</li>
                    <li class="list-group-item"><strong>Line 2:</strong> {{ $whatYouGet->line2 ?? 'N/A' }}</li>
                    <li class="list-group-item"><strong>Line 3:</strong> {{ $whatYouGet->line3 ?? 'N/A' }}</li>
                    <li class="list-group-item"><strong>Line 4:</strong> {{ $whatYouGet->line4 ?? 'N/A' }}</li>
                    <li class="list-group-item"><strong>Line 5:</strong> {{ $whatYouGet->line5 ?? 'N/A' }}</li>
                    <li class="list-group-item"><strong>Line 6:</strong> {{ $whatYouGet->line6 ?? 'N/A' }}</li>
                @endforeach
            </ul>
        @endif
    </div>
@endsection
