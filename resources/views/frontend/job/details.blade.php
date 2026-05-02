@extends('frontend.master')

@section('content')
    <section class="job-details-section">
        <div class="container">
            <div class="row">
                <div class="col-lg-7 col-md-12">
                    <div class="job-details-wrapper">
                        <div class="job-item-wrap">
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
                                Ensure projects are delivered on time, within budget, and to the required quality stand dfgt
                                fdged
                            </div>
                            <ul class="job-tag-list">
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
                            </ul>
                            <div class="job-item-bottom-outer">
                                <div class="job-item-bottom-left">
                                    <span class="job-posting-time">
                                        <label>Posted: </label>
                                        {{ $job->created_at->diffInDays() }} Days Ago
                                    </span>
                                    <span class="job-posting-time">
                                        <label>Openings: </label>
                                        1
                                    </span>
                                    <span class="job-posting-time">
                                        <label>Applicants: </label>
                                        119
                                    </span>
                                </div>
                                <a href="{{ route('jobSeeker.apply.job', $job) }}" class="job-item-login-btn">
                                    Apply now
                                </a>
                            </div>
                        </div>
                        <div class="job-details-outer">
                            <h2 class="job-details-title">
                                Job Description
                            </h2>
                            <div class="job-details-inner">
                                <p>
                                    {{ $job->descriptions }}
                                </p>
                                <p><strong>Job Full Description:</strong></p>
                                <p>{{ $job->job_descriptions }}</p>
                                <br>
                                <br>
                                <p><strong>Eligibility: </strong></p>
                                <ul>
                                    <li> Post Graduate / Graduate having exposure in Digital Marketing </li>
                                    <li> 0-2 year experience in Digital Marketing.</li>
                                    <li> Knowledge in different type of testing w.r.t. campaigns, website and landing pages.
                                    </li>
                                    <li> Knowledge in tag manager and analytical tools preferred.</li>
                                    <li> Thorough knowledge in Microsoft Excel.</li>
                                    <li> Exposure in Real Estate domain is an added advantage.</li>
                                    <li> Should be a team player.</li>
                                    <li> Possess good communication and inter-personal skills.</li>
                                </ul>
                            </div>
                            <div class="job-other-details-inner">
                                <div class="job-other-details-item">
                                    <label>Role: </label>
                                    <span>
                                        {{ $job->role->title }}
                                    </span>
                                </div>
                                <div class="job-other-details-item">
                                    <label>Industry Type: </label>
                                    <span>
                                        {{ $job->company->title }}
                                    </span>
                                </div>
                                <div class="job-other-details-item">
                                    <label>Department: </label>
                                    <span>
                                        {{ $job->department->title }}
                                    </span>
                                </div>
                                <div class="job-other-details-item">
                                    <label>Employment Type: </label>
                                    <span>
                                        Full Time, Permanent
                                    </span>
                                </div>
                                <div class="job-other-details-item">
                                    <label>Role Category: </label>
                                    <span>
                                        Digital Marketing
                                    </span>
                                </div>
                            </div>
                            <div class="job-education-details-inner">
                                <div class="job-details-title">Education</div>
                                <div class="job-other-details-item">
                                    <label>UG: </label>
                                    <span>
                                        Any Graduate
                                    </span>
                                </div>
                            </div>
                            <div class="job-skills-details-inner">
                                <div class="job-details-title">Skills</div>
                                <ul class="jd-skill-list">
                                    <li class="jd-skill-list-item">
                                        Digital Marketing
                                    </li>
                                    <li class="jd-skill-list-item">
                                        Web design
                                    </li>
                                    <li class="jd-skill-list-item">
                                        Web Development
                                    </li>
                                    <li class="jd-skill-list-item">
                                        SEO Marketing
                                    </li>
                                </ul>
                            </div>
                            <div class="jd-share-icon-outer">
                                <a href="#" class="jd-share-icon">
                                    <i class="fa-brands fa-facebook-f"></i>
                                </a>
                                <a href="#" class="jd-share-icon">
                                    <i class="fa-brands fa-twitter"></i>
                                </a>
                                <a href="#" class="jd-share-icon">
                                    <i class="fa-brands fa-linkedin-in"></i>
                                </a>
                            </div>
                        </div>
                        <div class="jd-about-company-outer">
                            <h2 class="jd-about-company-title">
                                About Company
                            </h2>
                            <div class="jd-about-company">
                                <p>
                                    Eden Realty Group is a leading Real Estate company based out of Kolkata.
                                </p>
                            </div>
                            <h2 class="jd-company-info-title">
                                Company Info
                            </h2>
                            <div class="jd-company-info">
                                <label>Address: </label>
                                <span>
                                    {{ $job->location }}
                                </span>
                            </div>
                        </div>
                        <div class="jd-fraud-outer">
                            <h2 class="job-details-title">
                                Beware of imposters!
                            </h2>
                            <div class="jd-fraud-info">
                                <p>
                                    {{ $job->company->title }} does not promise a job or an interview in exchange of money.
                                    Fraudsters may
                                    ask you to pay in the pretext of registration fee, Refundable Fee
                                </p>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-lg-5 col-md-12">
                    <div class="similar-job-wrapper">
                        <h2 class="similar-job-title">
                            Similar jobs
                        </h2>
                        @foreach ($similarJobs as $job)
                            <a href="{{ route('job.details', $job) }}" class="job-item-wrap">
                                <div class="job-item-top-outer">
                                    <div class="job-item-top-left">
                                        <h5 class="job-item-title">
                                            {{ $job->title }}
                                        </h5>
                                        <div class="job-item-company-info">
                                            <span class="job-item-company-name">
                                                Capgemini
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
                                    <span class="job-location">
                                        <i class="fa-solid fa-location-dot"></i>
                                        {{ $job->location }}
                                    </span>
                                </div>
                                <ul class="job-tag-list">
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
                                </ul>
                            </a>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection
