@extends('frontend.master')

@push('style')
<style>
    .video-container {
        position: relative;
        padding-bottom: 56.25%; /* 16:9 aspect ratio */
        height: 0;
        overflow: hidden;
        max-width: 100%;
        background: #000;
    }
    .video-container iframe {
        position: absolute;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
    }

    #markComplete{
        background: darkblue;
        padding: 13px;
        border-radius: 5px;
        text-decoration: none;
        color: white;
        margin-left: 36%;
    }
</style>
@endpush

@section('title')
Lesson Videos
@endsection

@section('content')
<!-- Main Content -->
<div class="student-wrapper">
    <div class="container-fluid custom-container">
        <div class="row">
            <!-- Left Sidebar -->
            @include('frontend.userPanel.student.navebar')

            <!-- Right Content -->

            <div class="col-md-9 col-lg-10 single-modules">
                <div class="row">
                    <div class="col-md-12">
                        <div class="title">
                            <button id="moduleButton">Module {{ $lessonVideo->module_number }}</button>
                            <h2 id="topicName">{{ $lessonVideo->topics->first()->topic_name ?? 'No Topic' }}</h2>
                        </div>
                    </div>
                </div>
                <div class="row">
                    <div class="col-md-8">
                        <div class="card">
                            <div class="video-container">
                                <iframe id="lessonVideoFrame" width="100%" height="315" src="{{ $lessonVideo->video }}" frameborder="0" allowfullscreen></iframe>
                            </div>
                            <div class="content">
                                <div class="download-buttons">
                                    {{-- <button><i class="fa-solid fa-arrow-left"></i> Previous</button> --}}
                                    <!-- "Mark as Complete" button is updated dynamically -->
                                    <a href="#" id="markComplete">
                                        <i class="fa-solid fa-check"></i> Mark as Complete
                                    </a>
                                    {{-- <button><i class="fa-solid fa-arrow-right"></i> Next</button> --}}
                                </div>
                                <p>{!! $lessonVideo->short_description ?? 'NA' !!}</p>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <ul class="module-list">
                            <li class="active" data-video="{{ $lessonVideo->video }}" data-lesson-id="{{ $lessonVideo->id }}">
                                <h3>
                                    <i class="fa-solid fa-circle-play"></i>
                                    <span>{{ $lessonVideo->topics->first()->topic_name ?? 'No Topic' }}</span>
                                </h3>
                            </li>
                        
                            @foreach ($lessons as $lesson)
                                <li style="background-color: {{ $lesson->progress ? '#F0E5FF' : '' }};" data-video="{{ $lesson->video }}" data-lesson-id="{{ $lesson->id }}" data-status="{{ $lesson->status }}">
                                    <h3>
                                        <i class="fa-solid fa-circle-play"></i>
                                        <span>{{ $loop->index + 1 }}.{{ $lesson->topics?->first()->topic_name }}</span>
                                    </h3>
                                </li>
                            @endforeach
                        </ul>
                    </div>
                </div>
            </div>

        </div>
    </div>
</div>
@endsection

@push('script')
<script>
    function changeVideo(newVideoUrl) {
        $("#lessonVideoFrame").attr("src", newVideoUrl);
    }

    // Handle Next and Previous Button Clicks
    $(".download-buttons button").click(function() {
        let $activeLesson = $(".module-list li.active");
        let $nextLesson = $(this).text().includes("Next") ? $activeLesson.next() : $activeLesson.prev();

        if ($nextLesson.length > 0) {
            $activeLesson.removeClass("active");
            $nextLesson.addClass("active");
            let newVideo = $nextLesson.attr("data-video");

            if (newVideo) {
                changeVideo(newVideo);
            }
        }
    });


        document.addEventListener("DOMContentLoaded", function () {
            const videoFrame = document.getElementById("lessonVideoFrame");
            const lessonItems = document.querySelectorAll(".module-list li");
            const markCompleteButton = document.getElementById("markComplete");
            const afterCompletedBgColor = document.getElementById("afterComplete");

            lessonItems.forEach(item => {
                console.log('item',item)
                item.addEventListener("click", function () {
                    let videoUrl = this.getAttribute("data-video");
                    let lessonId = this.getAttribute("data-lesson-id");
                    let markCompleteStatus = this.getAttribute("data-status");

                    if (videoUrl) {
                        videoFrame.src = videoUrl;
                    }

                    // Check if the lesson is completed
                    if (markCompleteStatus == 1) {
                        // Update button to show "Completed" and disable it
                        markCompleteButton.innerHTML = '<i class="fa-solid fa-check"></i> Completed';
                        markCompleteButton.disabled = true;
                        markCompleteButton.style.backgroundColor = '#4CAF50';

                    } else {
                        // Enable button and update text for incomplete lessons
                        markCompleteButton.innerHTML = '<i class="fa-solid fa-check"></i> Mark as Complete';
                        markCompleteButton.disabled = false;
                        markCompleteButton.style.backgroundColor = ''; // Optional: reset background color
                    }

                    // Update "Mark as Complete" link dynamically
                    if (lessonId) {
                        markCompleteButton.href = `/mark/complete/${lessonId}`;
                    }

                    // Remove 'active' class from all items and add it to the clicked one
                    lessonItems.forEach(li => li.classList.remove("active"));
                    this.classList.add("active");

                    // Optionally update module and topic name based on clicked item
                    const moduleNumber = this.textContent.split(' ')[0]; // Extract module number
                    const topicTitle = this.textContent.slice(moduleNumber.length + 1); // Extract topic title

                    document.getElementById("moduleButton").textContent = `Module ${moduleNumber}`;
                    document.getElementById("topicName").textContent = topicTitle;
                });
            });

            // Mark as complete button handler
            markCompleteButton.addEventListener('click', function (e) {
                e.preventDefault();
                
                const lessonId = markCompleteButton.getAttribute('href').split('/').pop();

                // Send AJAX request to mark as complete
                fetch(`/mark/complete/${lessonId}`, {
                    method: 'POST',  // Assuming the route expects a POST request
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                    },
                    body: JSON.stringify({ lesson_id: lessonId })
                })
                .then(response => response.json())
                .then(data => {
                    if (data.status === 'completed') {
                        // Update button text to "Completed" and style it accordingly
                        markCompleteButton.innerHTML = '<i class="fa-solid fa-check"></i> Completed';
                        markCompleteButton.style.backgroundColor = '#4CAF50'; // Optional: style the button as completed
                        markCompleteButton.disabled = true; // Optionally disable the button after marking
                    }
                })
                .catch(error => {
                    console.error('Error marking lesson as complete:', error);
                });
            });
        });

</script>

@endpush
