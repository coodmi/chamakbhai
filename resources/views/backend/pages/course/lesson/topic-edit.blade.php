@extends('backend.master')
@section('content')
<div class="container-fluid overflow-auto py-2">
    <div class="card">
        <div class="card-header">
            Edit lesson topic
        </div>
        <div class="card-body">
            <form action="{{ route('admin.lesson.topic.update',$lessionTopic->id) }}" method="POST">
                @csrf

                <label for="topic_name">Topic Name <span class="text-danger">*</span></label>
                    <div class="input-group">
                        <input type="text" name="topic_name" 
                            value="{{ $lessionTopic->topic_name ?? old('topic_name') }}" 
                            placeholder="Enter topic name of this module..." 
                            class="form-control @error('topic_name') is-invalid @enderror" 
                            id="topic_name" required>
                    </div>
                <div>
                    <button type="submit" class="btn btn-sm btn-primary mt-3">Submit</button>
                </div>
            </form>
        </div>
    </div>
</div>
@push('script')
    <x-editor />
@endpush
@endsection