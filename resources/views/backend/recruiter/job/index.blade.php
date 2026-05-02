@extends('frontend.userPanel.recruiter.recruiterMaster')

@section('title')
    Jobs
@endsection

@section('userContent')
    @push('userStyle')
    <style>
        .toast-container {
            position: fixed;
            bottom: 20px;
            right: 20px;
            z-index: 1050;
        }
        .toast {
            border-radius: 5px;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.2);
            animation: slideIn 0.3s forwards, slideOut 0.5s forwards 3s;
        }
        @keyframes slideIn {
            from {
                opacity: 0;
                transform: translateY(20px);
                display: none;
                visibility: none;
            }
            to {
                opacity: 1;
                transform: translateY(0);
                display: block;
                visibility: visible;
            }
        }
        @keyframes slideOut {
            from {
                opacity: 1;
                transform: translateX(0);
                display: block;
                visibility: visible;
            }
            to {
                opacity: 0;
                transform: translateX(100px);
                display: none;
                visibility: none;
            }
        }
    </style>
    @endpush
    @if (session('success'))
        <div class="toast-container">
            <div class="toast alert alert-success">
                {{ session('success') }}
            </div>
        </div>
    @endif
    <div class="container-fluid">
        <div class="card">
            <div class="card-header">
                <strong>Job list</strong>
                <span class="float-right"><a href="{{ route('recruiter.job.create') }}" class="btn btn-sm btn-info ml-1">Add data</a></span>
            </div>
            <div class="card-body">
                @if (!$jobs->isEmpty())
                    <table class="table table-striped">
                        <thead>
                            <tr>
                                <th class="col-md-1">#</th>
                                <th>Job name</th>
                                <th>Experience</th>
                                <th>Salary</th>
                                <th>Created_at</th>
                                <th class="col-md-1">Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($jobs as $job)
                                <tr>
                                    <td>{{ $loop->iteration }}</td>
                                    <td>{{ $job->title }}</td>
                                    <td>{{ $job->experience }}</td>
                                    <td>{{ $job->salary->salary_range }}</td>
                                    <td>{{ $job->created_at->diffForHumans() }}</td>
                                    <td class="text-nowrap">
                                        <a href="{{ route('recruiter.job.show',[$job->id,$job->title]) }}" class="btn btn-sm btn-success"><i class="la la-eye"></i></a>
                                        <a href="{{ route('recruiter.job.edit',[$job->id,$job->title]) }}" class="btn btn-sm btn-info"><i class="la la-pencil"></i></a>
                                        <a href="javascript:void(0);" class="btn btn-sm btn-danger" onclick="if (confirm('Are you sure you want to delete this job?')) { event.preventDefault(); document.getElementById('delete-job-{{ $job->id }}').submit(); }"><i class="la la-trash"></i></a>

                                        <form id="delete-job-{{ $job->id }}" action="{{ route('recruiter.job.destroy', [$job->id,$job->title]) }}" method="POST" class="d-none">
                                            @csrf
                                            @method('DELETE')
                                        </form>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                    <div class="pt-1 float-right">
                        {{ $jobs->links('vendor.pagination.bootstrap-4') }}
                    </div>
                @else
                    <p class="text-center text-danger">
                        Not enrolled any course yet!
                    </p>
                @endif
            </div>
        </div>
    </div>
@endsection