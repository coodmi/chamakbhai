<div class="for-filter-work">
    @foreach ($jobs as $job)
        <a href="{{ route('job.details', $job) }}" class="job-item-wrap">
            <div class="job-item-top-outer">
                <div class="job-item-top-left">
                    <h5 class="job-item-title">{{ $job->title }}</h5>
                    <div class="job-item-company-info">
                        <span class="job-item-company-name">{{ $job->company->title }}</span>
                        <span class="job-item-ratting-point">
                            <i class="fa-solid fa-star"></i> 3.8
                        </span>
                        <span class="job-item-review">36351 Reviews</span>
                    </div>
                </div>
                <div class="job-item-top-right">
                    <img src="{{ $job->logo }}" class="job-item-company-logo" alt="Logo">
                </div>
            </div>
            <div class="job-item-details-outer">
                <span class="job-experience">
                    <i class="fa-solid fa-bag-shopping"></i> {{ $job->experience }}
                </span>
                <span class="job-salary">{{ $job->salary->salary_range }}</span>
                <span class="job-location">
                    <i class="fa-solid fa-location-dot"></i> {{ $job->location }}
                </span>
            </div>
            <div class="job-item-short-description">
                <i class="fa-solid fa-table-list"></i> {{ $job->descriptions }}
            </div>
            <div class="job-item-bottom-outer">
                <div class="job-item-bottom-left">
                    <span class="job-posting-time">
                        <label>Posted: </label> {{ $job->created_at->diffInDays() }} Days Ago
                    </span>
                </div>
            </div>
        </a>
    @endforeach

    <!-- Pagination Links -->
    <div class="pagination-wrap mb-5">
        {{ $jobs->links('pagination::bootstrap-4') }}
    </div>
</div>
