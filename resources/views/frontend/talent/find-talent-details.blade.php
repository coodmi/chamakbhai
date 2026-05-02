@extends('frontend.master')

@section('title')
Talent Details
@endsection

@section('content')
<!-- Carousel Slider -->
<div class="slider-section">
    <div class="container-fluid custom-container px-xxl-0">
        <div class="row g-xxl-0">
            <div class="col-md-12">
                <div id="carouselExampleControls" class="carousel slide" data-bs-ride="carousel">
                    <div class="carousel-inner">
                        @foreach ($sliders as $key => $slider)
                        <div class="carousel-item {{ $key == 0 ? 'active' : '' }}">
                            <img src="{{ $slider->image }}" class="d-block w-100" alt="Slider {{ $key + 1 }}">
                        </div>
                        @endforeach
                    </div>
                    <button class="carousel-control-prev" type="button" data-bs-target="#carouselExampleControls" data-bs-slide="prev">
                        <span class="carousel-control-prev-icon" aria-hidden="true"></span>
                        <span class="visually-hidden">Previous</span>
                    </button>
                    <button class="carousel-control-next" type="button" data-bs-target="#carouselExampleControls" data-bs-slide="next">
                        <span class="carousel-control-next-icon" aria-hidden="true"></span>
                        <span class="visually-hidden">Next</span>
                    </button>
                </div>
            </div>
        </div>
    </div>
</div>
<div class="course-details">
    <div class="container-fluid custom-container px-xxl-0">
        <div class="row">
            <div class="col-xxl-12">
                <div class="candidate-info">
                    <div class="title">
                        <h3>Candidate Info</h3>
                    </div>
                    <div class="card">
                        <div class="profile-img">
                            <img src="{{ asset('public/frontend/assets/images/instructor-2.png') }}" alt="Candidate">
                            <h3>Bessie Cooper <i class="fa-solid fa-circle-check"></i></h3>
                            <p>Software Developer</p>
                        </div>
                        <div class="about">
                            <h3>About</h3>
                            <p>An innovative and detail-oriented software developer with a passion for creating efficient, scalable, and user-friendly applications. Adept at solving complex technical challenges and collaborating within cross-functional teams. Committed to continuous learning and staying up-to-date with the latest technologies to deliver top-tier solutions.</p>
                            <a href="#">Hire Now</a>
                        </div>
                    </div>
                </div>
                <div class="work-history">
                    <div class="title">
                        <h3>Work History</h3>
                    </div>
                    <div class="card">
                        <h3>Software Developer</h3>
                        <p>TechWave Solutions | Jan 2022 – Present</p>
                        <ul>
                            <li>Developed and maintained web applications using modern frameworks such as React, Node.js, and Python/Django.</li>
                            <li>Designed and implemented RESTful APIs to enhance interoperability across platforms.</li>
                            <li>Improved application performance by optimizing SQL queries and implementing caching mechanisms, reducing load times by 30%.</li>
                            <li>Collaborated with UI/UX teams to create responsive and intuitive user interfaces.</li>
                            <li>Mentored junior developers and conducted code reviews to ensure adherence to coding standards.</li>
                        </ul>
                    </div>
                </div>
                <div class="courses-certificates">
                    <div class="title">
                        <h3>Courses</h3>
                    </div>
                    <div class="row">
                        <div class="col-xl-4 col-lg-6 text-center text-md-start col-sm-6 col-md-6 mb-4">
                            <img class="img-fluid" src="{{ asset('public/frontend/assets/images/certificates.png') }}" alt="Certificates">
                            <div class="progress-wrapper">
                                <div class="circular-progress" data-percentage="85">
                                    <svg>
                                        <circle class="background" cx="20" cy="20" r="18"></circle>
                                        <circle class="progress" cx="20" cy="20" r="18"></circle>
                                    </svg>
                                    <span class="percentage">85%</span>
                                </div>
                                <div class="course-title">Full-Stack Web Development with React JS</div>
                            </div>
                        </div>
                        <div class="col-xl-4 col-lg-6 text-center text-md-start col-sm-6 col-md-6 mb-4">
                            <img class="img-fluid" src="{{ asset('public/frontend/assets/images/certificates.png') }}" alt="Certificates">
                            <div class="progress-wrapper">
                                <div class="circular-progress" data-percentage="75">
                                    <svg>
                                        <circle class="background" cx="20" cy="20" r="18"></circle>
                                        <circle class="progress" cx="20" cy="20" r="18"></circle>
                                    </svg>
                                    <span class="percentage">75%</span>
                                </div>
                                <span class="course-title">Data Structures and Algorithms Specialization</span>
                            </div>
                        </div>
                        <div class="col-xl-4 col-lg-6 text-center text-md-start col-sm-6 col-md-6 mb-4">
                            <img class="img-fluid" src="{{ asset('public/frontend/assets/images/certificates.png') }}" alt="Certificates">
                            <div class="progress-wrapper">
                                <div class="circular-progress" data-percentage="15">
                                    <svg>
                                        <circle class="background" cx="20" cy="20" r="18"></circle>
                                        <circle class="progress" cx="20" cy="20" r="18"></circle>
                                    </svg>
                                    <span class="percentage">15%</span>
                                </div>
                                <span class="course-title">AWS Fundamentals: Going Cloud-Native</span>
                            </div>
                        </div>
                        <div class="col-xl-4 col-lg-6 text-center text-md-start col-sm-6 col-md-6 mb-4">
                            <img class="img-fluid" src="{{ asset('public/frontend/assets/images/certificates.png') }}" alt="Certificates">
                            <div class="progress-wrapper">
                                <div class="circular-progress" data-percentage="85">
                                    <svg>
                                        <circle class="background" cx="20" cy="20" r="18"></circle>
                                        <circle class="progress" cx="20" cy="20" r="18"></circle>
                                    </svg>
                                    <span class="percentage">85%</span>
                                </div>
                                <span class="course-title">Google Cloud Platform Fundamentals: Core Infrastructure</span>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="work-history">
                    <div class="title">
                        <h3>Major Projects</h3>
                    </div>
                    <div class="card">
                        <h3>Ecommerce Project & Management System</h3>

                        <ul>
                            <li>Supported the development of a CRM application, writing reusable components in Angular.</li>
                            <li>Gained hands-on experience in cloud technologies like AWS for deploying and scaling applications.</li>
                            <li>Conducted unit testing and debugging to maintain high-quality code standards.</li>

                        </ul>
                    </div>
                </div>
                <div class="work-history">
                    <div class="title">
                        <h3>Education</h3>
                    </div>
                    <div class="card">
                        <h3>Bachelor of Science in Computer Science</h3>
                        <p>University of Technology | 2015 – 2019</p>

                        <ul>
                            <li>Focused on software development, algorithms, and database systems.</li>
                            <li>Completed a capstone project on "Optimizing Data Retrieval in Distributed Databases," achieving a 15% performance increase..</li>
                            <li>Member of the Coding Club and Hackathon Team, earning top placements in intercollegiate competitions.</li>

                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<!-- Guaranteed Section -->
<div class="guaranteed mb-5 pb-5">
    <div class="container-fluid custom-container px-xxl-0">
        <div class="row">
            <div class="col-md-12">
                <div class="card">
                    <h3>Always a quality, reliable, professional service. Guaranteed.</h3>
                    <p>Effortless Customization for Unforgettable Special Occasions</p>
                    <a class="btn-default" href="#">Request A Quote</a>
                    <ul>
                        <li>
                            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="25" viewBox="0 0 24 25" fill="none">
                                <path fill-rule="evenodd" clip-rule="evenodd" d="M16.6795 6.59937C17.0847 6.97467 17.1089 7.60738 16.7336 8.01255L7.72736 17.7359C6.98988 18.5321 5.76013 18.5321 5.02265 17.7359L1.26636 13.6805C0.891066 13.2753 0.915288 12.6426 1.32047 12.2673C1.72564 11.892 2.35835 11.9163 2.73364 12.3214L6.375 16.2527L15.2664 6.65348C15.6417 6.2483 16.2744 6.22408 16.6795 6.59937ZM21.68 6.59937C22.0851 6.97467 22.1094 7.60737 21.7341 8.01255L12.7278 17.7359C12.3525 18.141 11.7198 18.1653 11.3146 17.79C10.9094 17.4147 10.8852 16.782 11.2605 16.3768L20.2668 6.65348C20.6421 6.2483 21.2748 6.22408 21.68 6.59937Z" fill="white" />
                            </svg>
                            <span>Job Guarantee</span>
                        </li>
                        <li>
                            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="25" viewBox="0 0 24 25" fill="none">
                                <path fill-rule="evenodd" clip-rule="evenodd" d="M16.6795 6.59937C17.0847 6.97467 17.1089 7.60738 16.7336 8.01255L7.72736 17.7359C6.98988 18.5321 5.76013 18.5321 5.02265 17.7359L1.26636 13.6805C0.891066 13.2753 0.915288 12.6426 1.32047 12.2673C1.72564 11.892 2.35835 11.9163 2.73364 12.3214L6.375 16.2527L15.2664 6.65348C15.6417 6.2483 16.2744 6.22408 16.6795 6.59937ZM21.68 6.59937C22.0851 6.97467 22.1094 7.60737 21.7341 8.01255L12.7278 17.7359C12.3525 18.141 11.7198 18.1653 11.3146 17.79C10.9094 17.4147 10.8852 16.782 11.2605 16.3768L20.2668 6.65348C20.6421 6.2483 21.2748 6.22408 21.68 6.59937Z" fill="white" />
                            </svg>
                            <span>Worldwide Network</span>
                        </li>
                        <li>
                            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="25" viewBox="0 0 24 25" fill="none">
                                <path fill-rule="evenodd" clip-rule="evenodd" d="M16.6795 6.59937C17.0847 6.97467 17.1089 7.60738 16.7336 8.01255L7.72736 17.7359C6.98988 18.5321 5.76013 18.5321 5.02265 17.7359L1.26636 13.6805C0.891066 13.2753 0.915288 12.6426 1.32047 12.2673C1.72564 11.892 2.35835 11.9163 2.73364 12.3214L6.375 16.2527L15.2664 6.65348C15.6417 6.2483 16.2744 6.22408 16.6795 6.59937ZM21.68 6.59937C22.0851 6.97467 22.1094 7.60737 21.7341 8.01255L12.7278 17.7359C12.3525 18.141 11.7198 18.1653 11.3146 17.79C10.9094 17.4147 10.8852 16.782 11.2605 16.3768L20.2668 6.65348C20.6421 6.2483 21.2748 6.22408 21.68 6.59937Z" fill="white" />
                            </svg>
                            <span>Professional Instructors</span>
                        </li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Brand Section -->
<div class="brand mb-5 pb-5">
    <div class="container-fluid custom-container px-xxl-0">
        <div class="row">
            <div class="col-md-12">
                <ul>
                    <li>
                        <img src="{{ asset('public/frontend/assets/images/brand/brand-1.png') }}" alt="Brand 1">
                    </li>
                    <li>
                        <img src="{{ asset('public/frontend/assets/images/brand/brand-2.png') }}" alt="Brand 2">
                    </li>
                    <li>
                        <img src="{{ asset('public/frontend/assets/images/brand/brand-3.png') }}" alt="Brand 3">
                    </li>
                    <li>
                        <img src="{{ asset('public/frontend/assets/images/brand/brand-4.png') }}" alt="Brand 4">
                    </li>
                    <li>
                        <img src="{{ asset('public/frontend/assets/images/brand/brand-5.png') }}" alt="Brand 5">
                    </li>
                    <li>
                        <img src="{{ asset('public/frontend/assets/images/brand/brand-6.png') }}" alt="Brand 6">
                    </li>
                    <li>
                        <img src="{{ asset('public/frontend/assets/images/brand/brand-7.png') }}" alt="Brand 7">
                    </li>
                    <li>
                        <img src="{{ asset('public/frontend/assets/images/brand/brand-8.png') }}" alt="Brand 8">
                    </li>
                    <li>
                        <img src="{{ asset('public/frontend/assets/images/brand/brand-9.png') }}" alt="Brand 9">
                    </li>
                </ul>
            </div>
        </div>
    </div>
</div>

@endsection

@push('script')
<script>
    document.addEventListener("DOMContentLoaded", function() {
        document.querySelectorAll(".circular-progress").forEach(function(progressBar) {
            let percentage = progressBar.getAttribute("data-percentage");
            let circle = progressBar.querySelector(".progress");
            let circumference = 2 * Math.PI * 18; // 2πr (where r=18)
            let offset = circumference - (percentage / 100) * circumference;

            circle.style.strokeDasharray = circumference;
            circle.style.strokeDashoffset = offset;
        });
    });
</script>
@endpush
