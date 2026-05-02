@extends('frontend.master')

@section('content')
    <section class="job-section">
        <div class="container">
            <div class="job-section-outer">
                <div class="job-filter-wrapper">
                    <div class="job-filter-top-outer">
                        <h4 class="job-filter-top-title">
                            All Filters
                        </h4>
                        <div class="res-job-filter-close-btn">
                            <i class="fa-solid fa-xmark"></i>
                        </div>
                    </div>
                    <div class="job-filter-items-outer">
                        <div class="job-filter-items-top">
                            <span>Department</span>
                            <i class="fas fa-angle-down"></i>
                        </div>
                        <form class="job-filter-items-form" id="departmentFilterForm">
                            @foreach ($departments as $department)
                                <div class="job-filter-item">
                                    <label>
                                        <input type="checkbox" class="checkbox" name="departments[]"
                                            value="{{ $department->id }}" />
                                        <span class="job-item-name">{{ $department->title }}</span>
                                        <span class="job-number">({{ $department->jobs_count }})</span>
                                    </label>
                                </div>
                            @endforeach
                        </form>
                    </div>
                    <div class="job-filter-items-outer">
                        <div class="job-filter-items-top">
                            <span>Salary</span>
                            <i class="fas fa-angle-down"></i>
                        </div>
                        <form class="job-filter-items-form" id="salaryFilterForm">
                            @foreach ($salaries as $salary)
                                <div class="job-filter-item">
                                    <label>
                                        <input type="checkbox" class="checkbox" name="salaries[]"
                                            value="{{ $salary->id }}" />
                                        <span class="job-item-name">{{ $salary->salary_range }}</span>
                                        <span class="job-number">({{ $salary->jobs_count }})</span>
                                    </label>
                                </div>
                            @endforeach
                        </form>
                    </div>
                    <div class="job-filter-items-outer">
                        <div class="job-filter-items-top">
                            <span>Company type</span>
                            <i class="fas fa-angle-down"></i>
                        </div>
                        <form class="job-filter-items-form" id="companyTypeFilterForm">
                            @foreach ($companyTypes as $companyType)
                                <div class="job-filter-item">
                                    <label>
                                        <input type="checkbox" class="checkbox" name="company_types[]"
                                            value="{{ $companyType->id }}" />
                                        <span class="job-item-name">{{ $companyType->title }}</span>
                                        <span class="job-number">(12)</span>
                                    </label>
                                </div>
                            @endforeach
                        </form>
                    </div>

                    <div class="job-filter-items-outer">
                        <div class="job-filter-items-top">
                            <span>Role category</span>
                            <i class="fas fa-angle-down"></i>
                        </div>
                        <form class="job-filter-items-form" id="roleCategoryFilterForm">
                            @foreach ($roleCategories as $roleCategory)
                                <div class="job-filter-item">
                                    <label>
                                        <input type="checkbox" class="checkbox" name="role_categories[]"
                                            value="{{ $roleCategory->id }}" />
                                        <span class="job-item-name">{{ $roleCategory->title }}</span>
                                        <span class="job-number">(12)</span>
                                    </label>
                                </div>
                            @endforeach
                        </form>
                    </div>
                </div>
                <div class="job-items-wrapper">
                    <div class="res-job-filter-btn">
                        All Filter
                        <i class="fa-solid fa-filter"></i>
                    </div>
                    <form class="job-search-form" action="{{ route('frontend.jobs.search') }}" method="GET">
                        <div class="job-search-item">
                            <input type="text" name="designation" placeholder="Enter designations / companies">
                        </div>
                        <div class="job-search-item">
                            <select name="experience">
                                <option selected disabled value="">Select experience</option>
                                <option value="1 Years">1 Years</option>
                                <option value="2 Years">2 Years</option>
                                <option value="3 Years">3 Years</option>
                                <option value="4 Years">4 Years</option>
                                <option value="5 Years">5 Years</option>
                            </select>
                        </div>
                        <div class="job-search-item">
                            <input type="text" name="location" placeholder="Enter Location">
                        </div>
                        <div class="job-search-item">
                            <button type="submit" class="job-search-btn">Search</button>
                        </div>
                    </form>
                    <div class="for-filter-work">
                        @foreach ($jobs as $job)
                            <a href="{{ route('job.details', $job) }}" class="job-item-wrap">
                                <div class="job-item-top-outer">
                                    <div class="job-item-top-left">
                                        <h5 class="job-item-title">
                                            {{ $job->title }}
                                        </h5>
                                        <div class="job-item-company-info">
                                            <span class="job-item-company-name">
                                                {{ $job->company->title }}
                                            </span>
                                            <span class="job-item-ratting-point">
                                                <i class="fa-solid fa-star"></i>
                                                3.8
                                            </span>
                                            <span class="job-item-review">
                                                36351 Reviews
                                            </span>
                                        </div>
                                    </div>
                                    <div class="job-item-top-right">
                                        <img src="{{ $job->logo }}" class="job-item-company-logo" alt="Logo">
                                    </div>
                                </div>
                                <div class="job-item-details-outer">
                                    <span class="job-experience">
                                        <i class="fa-solid fa-bag-shopping"></i>
                                        {{ $job->experience }}
                                    </span>
                                    <span class="job-salary">
                                        {{ $job->salary->salary_range }}
                                    </span>
                                    <span class="job-location">
                                        <i class="fa-solid fa-location-dot"></i>
                                        {{ $job->location }}
                                    </span>
                                </div>
                                <div class="job-item-short-description">
                                    <i class="fa-solid fa-table-list"></i>
                                    {{ $job->descriptions }}
                                </div>
                                {{-- <ul class="job-tag-list">
                                <li class="job-tag-list-item">
                                    Decision Making
                                </li>
                                <li class="job-tag-list-item">
                                    Interpersonal Communication
                                </li>
                                <li class="job-tag-list-item">
                                    Iso Standards
                                </li>
                                <li class="job-tag-list-item">
                                    Project Management Process
                                </li>
                                <li class="job-tag-list-item">
                                    Leadership Skills
                                </li>
                            </ul> --}}
                                <div class="job-item-bottom-outer">
                                    <div class="job-item-bottom-left">
                                        <span class="job-posting-time">
                                            <label>Posted: </label>
                                            {{ $job->created_at->diffInDays() }} Days Ago
                                        </span>
                                    </div>
                                </div>
                            </a>
                        @endforeach

                        <div class="pagination-wrap mb-5">
                            {{ $jobs->links('pagination::bootstrap-4') }}
                        </div>
                    </div>
                </div>
                <div class="job-sec-right-wrapper">
                    <div class="feature-company-wrap">
                        <h6 class="feature-company-title">
                            See 1 job in Featured Company
                        </h6>
                        <div class="feature-company-items-outer">
                            <a href="#" class="feature-company-logo">
                                <img src="https://img.naukimg.com/fc_images/v2/24468.gif">
                            </a>
                            <a href="#" class="feature-company-logo">
                                <img src="https://img.naukimg.com/fc_images/v2/30210.gif">
                            </a>
                            <a href="#" class="feature-company-logo">
                                <img src="https://img.naukimg.com/fc_images/v2/719011.gif">
                            </a>
                            <a href="#" class="feature-company-logo">
                                <img src="https://img.naukimg.com/fc_images/v2/30210.gif">
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection

@push('script')
    <script type="text/javascript">
        //Responsive Filter wrapper show
        $(document).on('click', '.res-job-filter-btn', function() {
            var eleParent = $(this).closest('.job-section-outer');
            eleParent.find('.job-filter-wrapper').addClass('show');
        });

        //Responsive Filter wrapper hide
        $(document).on('click', '.res-job-filter-close-btn', function() {
            var eleParent = $(this).closest('.job-section-outer');
            eleParent.find('.job-filter-wrapper').removeClass('show');
        });

        // Filter item show hide
        $(document).on('click', '.job-filter-items-top', function() {
            var eleParent = $(this).closest('.job-filter-items-outer');

            eleParent.find('.job-filter-items-form').slideToggle();
        });
    </script>
@endpush
