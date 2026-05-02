@extends('frontend.userPanel.jobSeeker.jobSeekerMaster')

@section('title')
    Applied Jobs
@endsection

@section('userContent')
    <style>
        .title {
            font-size: 2.5rem;
            font-weight: bold;
            color: #2c3e50;
            text-transform: uppercase;
            letter-spacing: 1px;
            margin-bottom: 30px;
        }

        .job-item {
            border: 1px solid #e0e0e0;
            border-radius: 15px;
            background-color: #fff;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
            transition: all 0.3s ease;
            margin-bottom: 20px;
            padding: 20px;
            position: relative;
        }

        .job-item:hover {
            box-shadow: 0 12px 30px rgba(0, 0, 0, 0.1);
            transform: translateY(-10px);
        }

        .job-item .job-title h3 {
            font-size: 1.8rem;
            font-weight: bold;
            color: #333;
            margin-bottom: 10px;
        }

        .job-item .job-info {
            font-size: 1rem;
            color: #555;
        }

        .job-item .job-info span {
            display: block;
            margin-bottom: 8px;
        }

        .job-item .job-info .job-location,
        .job-item .job-info .job-experience,
        .job-item .job-info .job-salary {
            color: #888;
        }

        .job-item .btn-apply {
            position: absolute;
            bottom: 20px;
            right: 20px;
            background-color: #3498db;
            color: #fff;
            padding: 12px 25px;
            font-weight: bold;
            text-transform: uppercase;
            letter-spacing: 1px;
            border: none;
            border-radius: 30px;
            transition: background-color 0.3s, transform 0.3s ease;
        }

        .job-item .btn-apply:hover {
            background-color: #2980b9;
            transform: translateY(-5px);
        }

        .pagination {
            margin-top: 40px;
            text-align: center;
        }

        .pagination .page-item {
            display: inline-block;
        }

        .pagination .page-link {
            padding: 12px 18px;
            border-radius: 50px;
            background-color: #f4f4f4;
            color: #3498db;
            font-weight: bold;
            transition: background-color 0.3s ease;
        }

        .pagination .page-link:hover {
            background-color: #3498db;
            color: #fff;
        }

        .pagination .page-item.active .page-link {
            background-color: #3498db;
            color: #fff;
            border: none;
        }

        /* Responsive Design */
        @media (max-width: 768px) {
            .job-item {
                padding: 15px;
            }

            .pagination .page-link {
                padding: 10px 14px;
            }
        }
    </style>

    <h2 class="title text-center text-primary">Applied Jobs</h2>

    <div class="job-listings">
        @foreach ($jobs as $job)
            <div class="job-item">
                <div class="job-info">
                    <div class="job-title">
                        <h3>{{ $job->title }}</h3>
                    </div>
                    <span class="job-location"><strong>Location:</strong> {{ $job->location }}</span>
                    <span class="job-experience"><strong>Experience Required:</strong> {{ $job->experience }}</span>
                    <span class="job-salary"><strong>Salary:</strong> {{ $job->salary->name ?? 'Negotiable' }}</span>
                </div>
                <a href="{{ route('jobSeeker.job.details', $job) }}" class="btn-apply">View Details</a>
            </div>
        @endforeach
    </div>

    <!-- Pagination -->
    <div class="pagination mt-4">
        {{ $jobs->links() }}
    </div>
@endsection
