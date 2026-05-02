@extends('backend.master')
@section('content')
    <div class="container-fluid overflow-auto py-2">
        <div class="card">
            <div class="card-header">
                quiz details information
                <a href="{{ route('admin.quiz.create') }}" class="float-right btn btn-sm btn-primary ml-2">Add new</a>
                <a href="{{ route('admin.quiz.index') }}" class="float-right btn btn-sm btn-warning">quizs</a>
            </div>
            {{-- <div class="p-3">
                <div>
                    <strong>Content : </strong>{{ $quiz->content }}
                </div>
                <div>
                    <strong>Course name :</strong> {{ $lesson->course->title }}
                </div>
                <div>
                    <strong>Batch no :</strong> {{ $lesson->course->batch_no }}
                </div>
                <div>
                    <strong>Created at :</strong> {{ $lesson->created_at }}
                </div>
            </div> --}}
        </div>
    </div>
@endsection