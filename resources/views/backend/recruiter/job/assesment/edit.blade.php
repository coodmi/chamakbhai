@extends('frontend.userPanel.recruiter.recruiterMaster')

@section('title')
    Asessment edit
@endsection

@section('userContent')
    <div class="container-fluid">
        <div class="card">
            <div class="card-header pb-0">
                <strong>Edit Asessment of {{ $assesment->job?->title }}</strong>
            </div>
            <form action="{{ route('recruiter.job.assesment.update',[$assesment->id,$assesment->question]) }}" method="POST">
                @csrf
                <div class="card-body">
                    <div>
                        <span><strong>Qustion:</strong></span>
                        <input type="text" name="question" value="{{ old('question',$assesment->question) }}" class="form-control">
                    </div>
                    <div class="mt-2">
                        <span><strong>Answer:</strong></span>
                        <input type="text" name="answer" value="{{ old('answer',$assesment->answer) }}" class="form-control">
                    </div>
                    <div class="mt-2">
                        <button type="submit" class="btn btn-sm btn-success">Update</button>
                    </div>
                </div>
            </form>
        </div>
    </div>
@endsection