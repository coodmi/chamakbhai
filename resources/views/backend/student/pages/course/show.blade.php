@extends('frontend.userPanel.student.studentMaster')

@section('title')
    Courses details
@endsection

@section('userContent')
<div class="container-fluid">
    <div class="card">
        <div class="card-body">
            Course Overview <span style="float: right"><strong> {{ $course->course->title }}</strong></span>
        </div>
    </div>
    <div>
        <div class="col-md-4" style="padding: 0 10px; float: right;">
            @foreach ($lessons as $lesson)
                <div class="p-1 rounded-lg mb-1" style="background: #e76902bb;">
                    <a href="#" class="text-white lesson-link" data-video="{{ $lesson->video }}" data-title="{{ $lesson->title }}" data-description="{{ $lesson->topic_name }}" data-lesson="{{ $loop->iteration }}">
                        <span style="width: 35px; height: 35px; background: #fff; display: inline-flex; justify-content: center; align-items: center; border-radius: 50%; color: #000; font-size: 1.3rem; font-weight: 800; margin-right: 15px">{{ $loop->iteration }}</span>
                        {{ $lesson->topic_name }}
                    </a>
                </div>
            @endforeach
            <div class="mt-2">
                <div class="card">
                    <div class="card-body">
                        <div id="video_title">
                            
                        </div>
                        <div id="lesson_no" class="mb-2">
                            <strong>Total lessons : </strong> <span>{{ $lessons->count() < 10 ? '0' . $lessons->count() : $lessons->count() }}</span>
                        </div>
                        <div id="video_description">
                            <p><strong>Description : </strong></strong>{{ $course->course->description }}</p>
                        </div>
                    </div>
                </div>
                <div class="card">
                    <div class="card-body">
                        <div class="text-center">
                            <div>
                                <img src="{{ $course->course->trainer->avatar }}" alt="Trainer image" class="rounded-circle border border-1 border-danger mb-2">
                            </div>
                            <strong>Tutor : </strong> {{ $course->course->trainer->first_name }} {{ $course->course->trainer->last_name }}<br/>
                            <strong>E-mail : </strong> {{ $course->course->trainer->email }}<br/>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <aside class="col-md-8" style="overflow: hidden;">
            <iframe width="100%" height="600" src="{{ $course->course->intro_video }}" id="video_frame" 
                title="YouTube video player" frameborder="0" 
                allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share" 
                referrerpolicy="strict-origin-when-cross-origin" class="rounded" allowfullscreen></iframe>
        </aside>
    </div>
</div>
<script>
    document.querySelectorAll('.lesson-link').forEach(link => {
        link.addEventListener('click', function(event) {
            event.preventDefault();
            const videoSrc = this.getAttribute('data-video');
            const videoFrame = document.getElementById('video_frame');
            const videoTitle = this.getAttribute('data-title');
            const titleElement = document.getElementById('video_title');
            const videoDesc = this.getAttribute('data-description');
            const descriptionElement = document.getElementById('video_description');

            const videoLesson = this.getAttribute('data-lesson');
            const lesson_no = document.getElementById('lesson_no');
            let formattedLesson = String(videoLesson).padStart(2, '0');
            
            videoFrame.src = videoSrc;
            titleElement.innerHTML = '<strong>Title : </strong>' + videoTitle;
            descriptionElement.innerHTML = '<strong>Topic : </strong>' + videoDesc;
            lesson_no.innerHTML = '<strong>Lesson no : </strong>' + formattedLesson;
        });
    });
</script>
@endsection