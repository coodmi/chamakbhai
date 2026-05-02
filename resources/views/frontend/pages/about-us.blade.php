@extends('frontend.master')

@section('title')
About Us
@endsection

@section('content')
<article class="about-us">
    <section class="about-us-banner mb-5 pb-5">
        <div class="container-xl">
            <div class="row justify-center">
                <div class="col-md-12">
                    <div class="about-us-img">
                        <div class="about-banner-placeholder">
                            <div class="banner-content">
                                <i class="fas fa-graduation-cap"></i>
                                <h3>About Elitepross</h3>
                                <p>Empowering careers through education</p>
                            </div>
                            <div class="play-icon" data-bs-toggle="modal" data-bs-target="#exampleModal">
                                <i class="fas fa-play-circle"></i>
                            </div>
                        </div>
                    </div>
                    <p>
                        At Elitepross Inc., we empower individuals with industry-leading upskilling programs and career-enhancing opportunities to help them succeed in the global job market. As Bangladesh’s top upskilling and job placement platform, we bridge the gap between talent and employers using AI-driven technology.
                    </p>
                </div>
            </div>
        </div>
    </section>

    <section class="what-to-do">
        <div class="container-xl">
            <div class="row">
                <div class="col-md-12">
                    <div class="title">
                        <h2>
                            What <span>Elitepross Does</span>
                        </h2>
                        <p>
                            Elitepross offers a comprehensive ecosystem designed to help individuals
                            develop high-demand skills, verify their expertise, and connect with potential employers.
                        </p>
                    </div>
                </div>
            </div>
            <div class="row">
                <div class="col-md-12">
                    <div class="feature-wrapper">
                        <div class="feature-item">
                            <div class="feature-icon">
                                <i class="fas fa-video"></i>
                            </div>
                            <h3>Live &amp; Recorded Courses</h3>
                            <p>
                                Industry-standard training programs designed by top mentors and experts.
                            </p>
                        </div>
                        <div class="feature-item">
                            <div class="feature-icon">
                                <i class="fas fa-tasks"></i>
                            </div>
                            <h3>Skill-Based Assessments</h3>
                            <p>
                                Validate your skills with AI-powered tests and real-world projects.
                            </p>
                        </div>
                        <div class="feature-item">
                            <div class="feature-icon">
                                <i class="fas fa-chart-line"></i>
                            </div>
                            <h3>Job Market Insights</h3>
                            <p>
                                Get job alerts, market trends, and career guidance to stay ahead.
                            </p>
                        </div>
                        <div class="feature-item">
                            <div class="feature-icon">
                                <i class="fas fa-certificate"></i>
                            </div>
                            <h3>Industry Projects &amp; Certifications</h3>
                            <p>
                                Work on real-world projects and earn certificates that boost your credibility.
                            </p>
                        </div>
                        <div class="feature-item">
                            <div class="feature-icon">
                                <i class="fas fa-robot"></i>
                            </div>
                            <h3>AI-Powered Talent Matching</h3>
                            <p>
                                Helping HR professionals find top-tier, pre-vetted talent for their organizations.
                            </p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="who-we-serve-wrapper">
        <div class="container-xl">
            <div class="row">
                <div class="col-md-12">
                    <div class="who-we-serve">
                        <div class="titles">
                            <h2>
                                Who <span>We Serve</span>
                            </h2>
                            <p>
                                Elitepross offers a comprehensive ecosystem designed to help individuals develop high-demand skills, verify their expertise, and connect with potential employers.
                            </p>
                            <ul>
                                <li>
                                    <div class="user-icon">
                                        <i class="fas fa-user-graduate"></i>
                                    </div>
                                    <div class="content">
                                        <h3>Students & Job Seekers</h3>
                                        <p>
                                            Gain in-demand skills, build a strong portfolio, and stand out in the competitive job market.
                                        </p>
                                    </div>
                                </li>
                                <li>
                                    <div class="user-icon">
                                        <i class="fas fa-laptop-code"></i>
                                    </div>
                                    <div class="content">
                                        <h3>Freelancers</h3>
                                        <p>
                                            Learn marketplace strategies, get expert guidance, and grow your freelance career.
                                        </p>
                                    </div>
                                </li>
                                <li>
                                    <div class="user-icon">
                                        <i class="fas fa-building"></i>
                                    </div>
                                    <div class="content">
                                        <h3>HR & Employers</h3>
                                        <p>
                                            Access a pool of skilled professionals, making recruitment faster and more efficient.
                                        </p>
                                    </div>
                                </li>
                                <li>
                                    <div class="user-icon">
                                        <i class="fas fa-briefcase"></i>
                                    </div>
                                    <div class="content">
                                        <h3>Corporate Professionals</h3>
                                        <p>
                                            Upskill and stay ahead of industry trends with specialized courses.
                                        </p>
                                    </div>
                                </li>
                            </ul>
                        </div>
                        <div class="banner">
                            <div class="banner-placeholder">
                                <div class="banner-icon">
                                    <i class="fas fa-users"></i>
                                </div>
                                <h4>Who We Serve</h4>
                                <p>Connecting talent with opportunities</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Guaranteed Section -->
    <section class="guaranteed mb-5 pb-5">
        <div class="container-xl">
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
    </section>

    <!-- Brand Section -->
    <section class="about-page-brand mb-5 pb-5">
        <div class="container-xl">
            <div class="row">
                <div class="col-md-12">
                    <ul>
                        <li>
                            <img src="{{ asset('frontend/assets/images/brand/brand-1.png') }}" alt="Brand 1">
                        </li>
                        <li>
                            <img src="{{ asset('frontend/assets/images/brand/brand-2.png') }}" alt="Brand 2">
                        </li>
                        <li>
                            <img src="{{ asset('frontend/assets/images/brand/brand-3.png') }}" alt="Brand 3">
                        </li>
                        <li>
                            <img src="{{ asset('frontend/assets/images/brand/brand-4.png') }}" alt="Brand 4">
                        </li>
                        <li>
                            <img src="{{ asset('frontend/assets/images/brand/brand-5.png') }}" alt="Brand 5">
                        </li>
                        <li>
                            <img src="{{ asset('frontend/assets/images/brand/brand-6.png') }}" alt="Brand 6">
                        </li>
                    </ul>
                </div>
            </div>
        </div>
    </section>

    <!-- Social Group Section -->
    <section class="social-group mb-5 pb-5" data-aos="fade-up" data-aos-duration="3000">
        <div class="container-xl">
            <div class="row">
                <div class="col-md-12">
                    <ul>
                        <li data-aos="zoom-in" data-aos-delay="200">
                            <a href="https://www.facebook.com/share/g/iVjuTRwcCKMbQcz5/" target="_blank">
                                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="25" viewBox="0 0 24 25" fill="none">
                                    <path d="M24 12.3335C24 18.3961 19.5074 23.4081 13.6712 24.2214C13.1255 24.2971 12.5671 24.3367 12.0004 24.3367C11.3463 24.3367 10.7039 24.2845 10.0783 24.1836C4.36394 23.2634 0 18.3078 0 12.3335C0 5.70412 5.37295 0.32959 11.9996 0.32959C18.6262 0.32959 24 5.70412 24 12.3335Z" fill="#1877F2" />
                                    <path d="M13.6712 9.96743V12.5824H16.905L16.3929 16.1048H13.6712V24.2204C13.1255 24.2961 12.5671 24.3357 12.0004 24.3357C11.3462 24.3357 10.7038 24.2835 10.0783 24.1826V16.1048H7.09581V12.5824H10.0783V9.38288C10.0783 7.39792 11.6868 5.78809 13.672 5.78809V5.78977C13.6779 5.78977 13.6829 5.78809 13.6888 5.78809H16.9059V8.83449H14.8038C14.179 8.83449 13.672 9.34167 13.672 9.96659L13.6712 9.96743Z" fill="white" />
                                </svg>
                                <span>Join the facebook group</span>
                            </a>
                        </li>
                        <li data-aos="zoom-in" data-aos-delay="400">
                            <a href="https://www.linkedin.com/company/elitepross-inc" target="_blank">
                                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="25" viewBox="0 0 24 25" fill="none">
                                    <path d="M12.0238 0.333008H11.9692C5.35878 0.333008 0 5.69336 0 12.3057V12.3603C0 18.9727 5.35878 24.333 11.9692 24.333H12.0238C18.6342 24.333 23.9929 18.9727 23.9929 12.3603V12.3057C23.9929 5.69336 18.6342 0.333008 12.0238 0.333008Z" fill="#007EBB" />
                                    <path d="M5.72188 8.31096C5.40582 8.01751 5.24864 7.65427 5.24864 7.22208C5.24864 6.78989 5.40666 6.41067 5.72188 6.11638C6.03795 5.82293 6.44479 5.67578 6.94326 5.67578C7.44173 5.67578 7.83261 5.82293 8.14783 6.11638C8.46389 6.40983 8.62107 6.77896 8.62107 7.22208C8.62107 7.6652 8.46305 8.01751 8.14783 8.31096C7.83177 8.60441 7.4308 8.75156 6.94326 8.75156C6.45572 8.75156 6.03795 8.60441 5.72188 8.31096ZM8.35546 9.99432V18.9913H5.51342V9.99432H8.35546Z" fill="#FEFFFC" />
                                    <path d="M17.8163 10.883C18.4358 11.5557 18.7451 12.4789 18.7451 13.6544V18.8323H16.046V14.0193C16.046 13.4266 15.8922 12.9658 15.5854 12.6379C15.2786 12.3099 14.865 12.1451 14.3472 12.1451C13.8294 12.1451 13.4158 12.3091 13.109 12.6379C12.8022 12.9658 12.6483 13.4266 12.6483 14.0193V18.8323H9.93326V9.96904H12.6483V11.1445C12.9232 10.7527 13.2939 10.4433 13.7596 10.2154C14.2253 9.98754 14.749 9.87402 15.3315 9.87402C16.3688 9.87402 17.1976 10.2104 17.8163 10.883Z" fill="#FEFFFC" />
                                </svg>
                                <span>Connect to the Linkedin Group</span>
                            </a>
                        </li>
                    </ul>
                </div>
            </div>
        </div>
    </section>

</article>
<!-- Modal -->
<div class="modal fade" id="exampleModal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content bg-transparent border-0">
            <div class="modal-body bg-transparent border-0">
                <iframe width="100%" height="315" src="https://www.youtube.com/embed/lONZdiuuQAs?si=Wf5YufgFBRNY14GR" title="YouTube video player" frameborder="0" allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share" referrerpolicy="strict-origin-when-cross-origin" allowfullscreen></iframe>
            </div>
        </div>
    </div>
</div>
@endsection
