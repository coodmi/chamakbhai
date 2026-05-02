@extends('backend.master')
@section('content')
<div class="container-fluid overflow-auto py-2">
    <div class="card">
        <div class="card-header">
            All Lessons topic
        </div>
        <div class="card-body">
            <table class="table table-bordered table-striped">
                <thead>
                    <th>SL</th>
                    <th>Title</th>
                    <th>Action</th>
                </thead>
                <tbody>
                    @forelse ($lessonTopics as $topic)
                        <tr>
                            <td>{{ $loop->index + 1 }}</td>
                            <td>
                                {{ $topic->topic_name ?? 'NA' }}
                            </td>
                            
                            <td>
                                <span class="d-flex justify-content-center align-items-center">
                                    <a href="{{ route('admin.lesson.topic.edit',$topic->id) }}" class="btn btn-sm btn-info mr-2"><i class="fa fa-pen text-light"></i></a>
                                    <a href="javascript:void(0);" class="btn btn-sm btn-danger" 
                                        onclick="if (confirm('Are you sure you want to delete this course lesson topic?')) { event.preventDefault(); document.getElementById('delete-topic-{{ $topic->id }}').submit(); }">
                                        <i class="fa fa-trash text-light"></i>
                                    </a>
                                </span>
                                <form id="delete-topic-{{ $topic->id }}" action="{{ route('admin.lesson.topic.destroy',$topic->id) }}" method="POST" class="d-none">
                                    @csrf
                                    @method('DELETE') 
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="text-center text-danger">No records!</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection