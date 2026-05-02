@extends('frontend.master')

@section('title')
    Lessons
@endsection

@section('content')
    <div class="student-wrapper">
        <div class="container-fluid custom-container">
        <div class="row">
            <!-- Left Sidebar -->
            @include('frontend.userPanel.trainer.navebar')
    
            <!-- Right Content -->
            <div class="col-md-9 col-lg-10" style="min-height: 100vh;">
            <span class="openNav" onclick="openNav()">
                <i class="fas fa-bars"></i>
            </span>
            <!-- Course Summary -->
            <div class="card">
                <div class="card-header">
                    <h3>Lesson List</h3>
                </div>
                <div class="card-body">
                    <div class="row courses-summary">
                        <table class="table table-bordered table-striped">
                            <thead>
                                <th>SL</th>
                                <th>Title</th>
                                <th>Course</th>
                                <th>Action</th>
                            </thead>
                            <tbody>
                                @forelse ($lessons as $lesson)
                                    @foreach ($lesson->topics as $topic)
                                        <tr>
                                            <td>{{ $loop->iteration }}</td>
                                            <td>
                                                {{ $topic->topic_name ?? 'NA' }}
                                            </td>
                                            <td>
                                                {{ $lesson->course->title }}
                                            </td>
                                            <td>
                                                <span class="d-flex justify-content-center align-items-center">
                                                    <a href="{{ route('trainer.lesson.edit', $topic->id) }}"
                                                        class="btn btn-sm btn-info mr-2">&#9998</a>
                                                </span>
                                            </td>
                                        </tr>
                                    @endforeach
                                @empty
                                    <tr>
                                        <td colspan="6" class="text-center text-danger">No records!</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                        <div class="pt-3 float-right">
                            {{ $lessons->links() }}
                        </div>
                    </div>
                </div>
            </div>
            </div>
        </div>
        </div>
    </div>
@endsection
