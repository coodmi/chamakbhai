@extends('frontend.userPanel.trainer.trainerMaster')

@section('title')
    Lesson Show
@endsection

@section('userContent')
    <div class="container-fluid overflow-auto py-2">
        <div class="card">
            <div class="card-header">
                Lesson details information
                <a href="{{ route('trainer.lesson.create') }}" class="float-right btn btn-sm btn-primary ml-2">Add new</a>
                <a href="{{ route('trainer.lesson.index', $lesson->id) }}"
                    class="float-right btn btn-sm btn-warning">Lessons</a>
            </div>
            <div class="p-3">
                <div>
                    <strong>Title : </strong>{{ $lesson->title }}
                </div>
                <div>
                    <strong>Topic name : </strong>{{ $lesson->topic_name }}
                </div>
                <div>
                    <strong>Short Description :</strong> {{ $lesson->short_description }}
                </div>
                <div>
                    <p><strong>Video :</strong></p>
                    <iframe width="100%" height="550" src="{{ $lesson->video }}" title="YouTube video player"
                        frameborder="0"
                        allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share"
                        referrerpolicy="strict-origin-when-cross-origin" allowfullscreen></iframe>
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
            </div>
        </div>
    @endsection
