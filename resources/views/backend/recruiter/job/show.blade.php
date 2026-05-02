@extends('frontend.userPanel.recruiter.recruiterMaster')

@section('title')
    Job details
@endsection

@section('userContent')
<div class="container-fluid">
    <div class="card">
        <div class="card-body">
            Job Overview <span style="float: right"><strong>Posted by {{ $job->user->first_name }} {{ $job->user->last_name }}</strong><a href="{{ route('recruiter.job.edit',[$job->id,$job->title]) }}" class="btn btn-sm btn-info ml-1">Edit data</a></span>
        </div>
    </div>
    <div>
        <div class="mt-2">
            <div class="card">
                <div class="card-header pb-0">
                    General details
                </div>
                <div class="card-body">
                    <div class="pb-2"><img src="{{ $job->logo }}" alt="{{ $job->title }}" height="80"></div>
                    <p><strong>Title : </strong> {{ $job->title }}</p>
                    <p><strong>Role : </strong> {{ $job->role->title }}</p>
                    <p><strong>Experience : </strong> {{ $job->experience }}</p>
                    <p><strong>Salary : </strong> {{ $job->salary->salary_range }}</p>
                    <p><strong>Department : </strong> {{ $job->department->title }}</p>
                    <p><strong>Company : </strong> {{ $job->company->title }}</p>
                    <p><strong>Location : </strong> {{ $job->location }}</p>
                    <p><strong>Description : </strong> {{ $job->descriptions }}</p>
                    <p><strong>Job Description : </strong> {{ $job->job_descriptions }}</p>
                </div>
            </div>

            <div class="card">
                <div class="card-header pb-0">
                    Required Assesments
                </div>
                <div class="card-body">
                    <div>
                        @if (!$assesments->isEmpty())
                        <table class="table table-striped">
                            <thead>
                                <tr>
                                    <th class="col-md-1">#</th>
                                    <th>Question</th>
                                    <th>Answer</th>
                                    <th class="col-md-2">Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($assesments as $assesment)
                                    <tr>
                                        <td>{{ $loop->iteration }}</td>
                                        <td>{{ $assesment->question }}</td>
                                        <td>{{ $assesment->answer }}</td>
                                        <td>
                                            <a href="{{ route('recruiter.job.assesment.edit',[$assesment->id,$assesment->question]) }}" class="btn btn-sm btn-success"><i class="la la-pencil"></i></a>
                                            <a href="javascript:void(0);" class="btn btn-sm btn-danger" onclick="if (confirm('Are you sure you want to delete this assesment?')) { event.preventDefault(); document.getElementById('delete-assesment-{{ $assesment->id }}').submit(); }"><i class="la la-trash"></i></a>
                                            
                                            <form id="delete-assesment-{{ $assesment->id }}" action="{{ route('recruiter.job.assesment.destroy',[$assesment->id,$assesment->question]) }}" method="POST" class="d-none">
                                                @csrf
                                                @method('DELETE')
                                            </form>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                        @else
                            <p class="text-center text-danger">
                                No assesments required or not uploaded yet!
                            </p>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection