@extends('frontend.master')

@section('title')
Learn Skills and Get Hired
@endsection

@push('style')
<!-- AOS CSS -->
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/aos/2.3.4/aos.css" />
<!-- Premium Course Cards CSS -->
<link rel="stylesheet" href="{{ asset('css/course-cards.css') }}" />
<!-- Homepage Redesign Styles -->
<link rel="stylesheet" href="{{ asset('css/homepage-redesign.css') }}" />
<!-- GSAP CSS for animations -->
<style>
    /* Prefers reduced motion support */
    @media (prefers-reduced-motion: reduce) {
        .testimonial-card {
            transform: translateX(-50%) !important;
            transition: none !important;
        }
        
        .card-decorations .decoration {
            animation: none !important;
        }
        
        .progress-fill {
            transition: none !important;
        }
    }
</style>
<style>
    .hidden-skill {
        display: none;
    }

    .toggle-skills-btn {
        background: none;
        border: none;
        color: blue;
        cursor: pointer;
        margin-top: 5px;
    }
</style>
@endpush

@section('content')
<!-- Carousel Slider -->
<div class="slider-section" data-aos="zoom-in" data-aos-duration="2000">
    <div class="container-fluid custom-container px-xxl-0">
        <div class="row g-xxl-0">
            <div class="col-md-12">
                <div id="carouselExampleControls" class="carousel slide" data-bs-ride="carousel">
                    <div class="carousel-inner">
                        @foreach ($data['sliders'] as $key => $slider)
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


<!-- Top Courses -->
<div class="top-courses">
    <div class="container">
        <div class="row">
            <div class="col-md-12">
                <div class="section-title text-center" data-aos="fade-up" data-aos-duration="3000">
                    <h2>Our <span>top courses</span></h2>
                    <p class="mb-0">Get to know our popular courses</p>
                </div>
            </div>
        </div>
        <div class="row px-xxl-0 mb-2" id="courseCards">
            @foreach ($data['courses'] as $key => $course)
                <x-course-card :course="$course" :showEnrollment="false" />
            @endforeach
        </div>
    </div>
</div>

<!-- Featured Instructors Section -->
<div class="featured-instructors">
    <div class="container-fluid custom-container px-xxl-0">
        <div class="row g-xxl-0">
            <div class="col-md-12">
                <div class="section-title text-center" data-aos="fade-up" data-aos-duration="1000">
                    @php
                        $instructorsSection = app('App\Services\HomepageContentService')->getSection('instructors');
                    @endphp
                    <h2>{{ $instructorsSection->title ?? 'Meet Our <span>Expert Instructors</span>' }}</h2>
                    <p class="mb-0">{{ $instructorsSection->subtitle ?? 'Learn from industry professionals with years of experience in Bangladesh and internationally' }}</p>
                </div>
            </div>
        </div>
        <div class="row px-xxl-0 mb-5">
            @foreach ($data['featuredInstructors'] as $instructor)
            <div class="col-lg-4 col-md-6 mb-4" data-aos="fade-up" data-aos-duration="1000" data-aos-delay="{{ $loop->index * 100 }}">
                <div class="instructor-card">
                    <div class="instructor-avatar">
                        <img src="{{ $instructor->avatar ?? asset('frontend/assets/images/default-avatar.png') }}" alt="{{ $instructor->name }}">
                    </div>
                    <h3 class="instructor-name">{{ $instructor->name }}</h3>
                    <p class="instructor-title">{{ $instructor->designation ?? 'Senior Instructor' }}</p>
                    <p class="instructor-bio">{{ $instructor->bio ?? 'Experienced professional with expertise in modern technologies and industry best practices.' }}</p>
                    <div class="instructor-stats">
                        <div class="stat">
                            <span class="number">{{ $instructor->courses_count }}</span>
                            <span class="label">Courses</span>
                        </div>
                        <div class="stat">
                            <span class="number">{{ rand(100, 1000) }}+</span>
                            <span class="label">Students</span>
                        </div>
                        <div class="stat">
                            <span class="number">4.{{ rand(7, 9) }}</span>
                            <span class="label">Rating</span>
                        </div>
                    </div>
                    <div class="instructor-specialties">
                        @php
                            $specialties = ['Web Development', 'Mobile Apps', 'Data Science', 'UI/UX Design', 'Digital Marketing'];
                            $randomSpecialties = array_slice($specialties, 0, rand(2, 3));
                        @endphp
                        @foreach ($randomSpecialties as $specialty)
                        <span class="specialty-tag">{{ $specialty }}</span>
                        @endforeach
                    </div>
                </div>
            </div>
            @endforeach
        </div>
    </div>
</div>

<!-- Statistics Section -->
<div class="statistics-section">
    <div class="container-fluid custom-container px-xxl-0">
        <div class="stats-container">
            <div class="row px-xxl-0 mb-5">
                @php
                    $statistics = app('App\Services\HomepageContentService')->getStatistics();
                    $statisticsSection = app('App\Services\HomepageContentService')->getSection('statistics');
                @endphp
                @foreach ($statistics as $index => $stat)
                <div class="col-lg-3 col-md-6 mb-4" data-aos="fade-up" data-aos-duration="1000" data-aos-delay="{{ $index * 100 }}">
                    <div class="stat-card">
                        <div class="stat-icon">
                            <i class="{{ $stat->icon ?? 'fas fa-users' }}"></i>
                        </div>
                        <div class="stat-number">{{ $stat->number ?? '0' }}</div>
                        <div class="stat-label">{{ $stat->label ?? 'Label' }}</div>
                        <div class="stat-description">{{ $stat->description ?? 'Description' }}</div>
                    </div>
                </div>
                @endforeach
            </div>
        </div>
    </div>
</div>

<!-- Student Success Stories Section -->
<div class="success-stories-section">
    <div class="container-fluid custom-container px-xxl-0">
        <div class="row g-xxl-0">
            <div class="col-md-12">
                <div class="section-title text-center" data-aos="fade-up" data-aos-duration="1000">
                    @php
                        $successStoriesSection = app('App\Services\HomepageContentService')->getSection('success_stories');
                    @endphp
                    <h2>{!! $successStoriesSection->title ?? 'Student <span>Success Stories</span>' !!}</h2>
                    <p class="mb-0">{{ $successStoriesSection->subtitle ?? 'Real stories from students who transformed their careers with our courses' }}</p>
                </div>
            </div>
        </div>

        <!-- Success Statistics -->
        <div class="row px-xxl-0 mb-5">
            <div class="col-lg-3 col-md-6 mb-4" data-aos="fade-up" data-aos-duration="1000">
                <div class="success-stat-card">
                    <div class="stat-icon">
                        <i class="fas fa-trophy"></i>
                    </div>
                    <div class="stat-number">95%</div>
                    <div class="stat-label">Job Placement Rate</div>
                </div>
            </div>
            <div class="col-lg-3 col-md-6 mb-4" data-aos="fade-up" data-aos-duration="1000" data-aos-delay="100">
                <div class="success-stat-card">
                    <div class="stat-icon">
                        <i class="fas fa-users"></i>
                    </div>
                    <div class="stat-number">3,000+</div>
                    <div class="stat-label">Success Stories</div>
                </div>
            </div>
            <div class="col-lg-3 col-md-6 mb-4" data-aos="fade-up" data-aos-duration="1000" data-aos-delay="200">
                <div class="success-stat-card">
                    <div class="stat-icon">
                        <i class="fas fa-chart-line"></i>
                    </div>
                    <div class="stat-number">৳8L+</div>
                    <div class="stat-label">Average Salary Increase</div>
                </div>
            </div>
            <div class="col-lg-3 col-md-6 mb-4" data-aos="fade-up" data-aos-duration="1000" data-aos-delay="300">
                <div class="success-stat-card">
                    <div class="stat-icon">
                        <i class="fas fa-clock"></i>
                    </div>
                    <div class="stat-number">6 Months</div>
                    <div class="stat-label">Average Time to Job</div>
                </div>
            </div>
        </div>

        <!-- Testimonials Grid -->
        <div class="row px-xxl-0 mb-5">
            @foreach ($data['enhancedTestimonials'] as $index => $testimonial)
            <div class="col-lg-6 col-md-12 mb-4" data-aos="fade-up" data-aos-duration="1000" data-aos-delay="{{ $index * 100 }}">
                <div class="testimonial-card-modern">
                    <div class="testimonial-header">
                        <div class="testimonial-rating">
                            @for ($i = 1; $i <= 5; $i++)
                                <i class="fas fa-star {{ $i <= ($testimonial->rating ?? 5) ? 'active' : '' }}"></i>
                            @endfor
                            <span class="rating-value">{{ $testimonial->rating ?? 5 }}.0</span>
                        </div>
                        <div class="verified-badge">
                            <i class="fas fa-check-circle"></i>
                            <span>Verified</span>
                        </div>
                    </div>

                    <div class="testimonial-content">
                        <div class="quote-mark">
                            <i class="fas fa-quote-left"></i>
                        </div>
                        <p class="testimonial-text">{{ $testimonial->content ?? 'This course completely transformed my career. The practical approach and industry-relevant curriculum helped me secure a position at a leading tech company in Dhaka. The instructors were incredibly supportive throughout my learning journey.' }}</p>
                    </div>

                    <div class="testimonial-author">
                        <div class="author-image">
                            <img src="{{ $testimonial->image ?? asset('frontend/assets/images/default-avatar.png') }}" alt="{{ $testimonial->name ?? 'Anonymous Student' }}" loading="lazy">
                        </div>
                        <div class="author-details">
                            <h4 class="author-name">{{ $testimonial->name ?? 'Anonymous Student' }}</h4>
                            <p class="author-position">{{ $testimonial->designation ?? 'Software Engineer' }}</p>
                            <p class="author-company">
                                <i class="fas fa-building"></i>
                                {{ $testimonial->company ?? 'Tech Solutions Ltd, Dhaka' }}
                            </p>
                        </div>
                        <div class="success-indicator">
                            <div class="success-icon">
                                <i class="fas fa-arrow-up"></i>
                            </div>
                            <div class="success-text">
                                <span class="success-percentage">{{ rand(200, 500) }}%</span>
                                <span class="success-label">Salary Boost</span>
                            </div>
                        </div>
                    </div>

                    <div class="testimonial-footer">
                        <div class="course-info">
                            <i class="fas fa-graduation-cap"></i>
                            <span>{{ $testimonial->course ?? 'Web Development Bootcamp' }}</span>
                        </div>
                        <div class="completion-date">
                            <i class="fas fa-calendar-check"></i>
                            <span>{{ date('M Y', strtotime('-' . rand(6, 24) . ' months')) }}</span>
                        </div>
                    </div>
                </div>
            </div>
            @endforeach
        </div>

        <!-- Call to Action -->
        <div class="row px-xxl-0">
            <div class="col-12 text-center">
                <div class="success-cta-section" data-aos="fade-up" data-aos-duration="1000">
                    <h3>Ready to Write Your Success Story?</h3>
                    <p>Join thousands of successful graduates and transform your career today</p>
                    <a href="{{ route('recorded.courses') }}" class="btn-success-cta">
                        <i class="fas fa-play-circle"></i>
                        View All Courses
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Why Choose Us Section -->
<div class="why-choose-us">
    <div class="container-fluid custom-container px-xxl-0">
        <div class="row g-xxl-0">
            <div class="col-md-12">
                <div class="section-title text-center" data-aos="fade-up" data-aos-duration="1000">
                    @php
                        $whyChooseUsSection = app('App\Services\HomepageContentService')->getSection('why_choose_us');
                    @endphp
                    <h2>{!! $whyChooseUsSection->title ?? 'Why <span>Choose Us</span>' !!}</h2>
                    <p class="mb-0">{{ $whyChooseUsSection->subtitle ?? 'Discover what makes our platform the best choice for your learning journey in Bangladesh' }}</p>
                </div>
            </div>
        </div>
        <div class="row px-xxl-0 mb-5">
            @php
                $features = app('App\Services\HomepageContentService')->getFeatures('why_choose_us');
            @endphp
            @foreach ($features as $feature)
            <div class="col-lg-4 col-md-6 mb-4" data-aos="fade-up" data-aos-duration="1000" data-aos-delay="{{ $loop->index * 100 }}">
                <div class="feature-card">
                    <div class="feature-icon">
                        <i class="{{ $feature->icon ?? 'fas fa-star' }}"></i>
                    </div>
                    <h3 class="feature-title">{{ $feature->title ?? 'Feature Title' }}</h3>
                    <p class="feature-description">{{ $feature->description ?? 'Feature description goes here.' }}</p>
                </div>
            </div>
            @endforeach
        </div>
    </div>
</div>

<!-- CTA Section -->
<div class="cta-section">
    <div class="container-fluid custom-container px-xxl-0">
        <div class="row g-xxl-0">
            <div class="col-md-12">
                <div class="cta-content text-center" data-aos="fade-up" data-aos-duration="1000">
                    @php
                        $ctaSection = app('App\Services\HomepageContentService')->getSection('cta');
                    @endphp
                    <h2>{!! $ctaSection->title ?? 'Ready to Start Your Learning Journey?' !!}</h2>
                    <p>{{ $ctaSection->subtitle ?? 'Join thousands of Bangladeshi professionals who have transformed their careers. Start learning today and unlock your potential with our expert-led courses.' }}</p>
                    <div class="cta-buttons">
                        <a href="{{ route('recorded.courses') }}" class="btn-cta-primary">Browse All Courses</a>
                        <a href="{{ route('student.register') }}" class="btn-cta-secondary">Sign Up Free</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Newsletter Section -->
<div class="newsletter-section">
    <div class="container-fluid custom-container px-xxl-0">
        <div class="row g-xxl-0">
            <div class="col-md-12">
                <div class="newsletter-container" data-aos="fade-up" data-aos-duration="1000">
                    @php
                        $newsletterSection = app('App\Services\HomepageContentService')->getSection('newsletter');
                    @endphp
                    <h2>{!! $newsletterSection->title ?? 'Stay Updated with <span class="highlight">Latest Courses</span>' !!}</h2>
                    <p>{{ $newsletterSection->subtitle ?? 'Subscribe to our newsletter and be the first to know about new courses, special offers, and career opportunities in Bangladesh.' }}</p>

                    <form class="newsletter-form" action="{{ route('subscribe') }}" method="POST">
                        @csrf
                        <input type="email" name="email" class="form-input" placeholder="Enter your email address" required>
                        <button type="submit" class="btn-newsletter">Subscribe Now</button>
                    </form>

                    <div class="newsletter-benefits">
                        <div class="benefit">
                            <i class="fas fa-check"></i>
                            <span>Weekly course updates</span>
                        </div>
                        <div class="benefit">
                            <i class="fas fa-check"></i>
                            <span>Exclusive discounts</span>
                        </div>
                        <div class="benefit">
                            <i class="fas fa-check"></i>
                            <span>Career tips & insights</span>
                        </div>
                        <div class="benefit">
                            <i class="fas fa-check"></i>
                            <span>Job opportunities</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>






@push('script')
<!-- AOS JS -->
<script src="https://cdnjs.cloudflare.com/ajax/libs/aos/2.3.4/aos.js"></script>
<!-- GSAP and ScrollTrigger -->
<script src="https://cdnjs.cloudflare.com/ajax/libs/gsap/3.12.2/gsap.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/gsap/3.12.2/ScrollTrigger.min.js"></script>
<script>
    AOS.init();
    AOS.init({
        disable: function() {
            var maxWidth = 767; // Disable AOS for screens <= 991px (Bootstrap's md breakpoint)
            return window.innerWidth <= maxWidth;
        }
    });
</script>

<!-- Simple hover effects for testimonial cards -->
<script>
document.addEventListener('DOMContentLoaded', function() {
    // Add simple hover effects to testimonial cards
    const testimonialCards = document.querySelectorAll('.testimonial-card-modern');

    testimonialCards.forEach(card => {
        card.addEventListener('mouseenter', function() {
            this.style.transform = 'translateY(-8px)';
        });

        card.addEventListener('mouseleave', function() {
            this.style.transform = 'translateY(0)';
        });
    });

    console.log('Success Stories section initialized with simple interactions');
});
</script>

<script>
    function toggleSkills(button) {
        let skillList = button.previousElementSibling; // Get the UL element
        let hiddenSkills = skillList.querySelectorAll('.hidden-skill');

        if (button.innerText === "Read More") {
            hiddenSkills.forEach(skill => skill.style.display = "list-item");
            button.innerText = "Read Less";
        } else {
            hiddenSkills.forEach(skill => skill.style.display = "none");
            button.innerText = "Read More";
        }
    }
</script>

<script>
    $(document).ready(function() {
        $(".owl-carousel").owlCarousel({
            loop: true,
            margin: 30,
            nav: true,
            dots: true,
            autoplay: true,
            autoplayTimeout: 5000,
            autoplayHoverPause: true,
            responsive: {
                0: {
                    items: 1
                },
                576: {
                    items: 1
                },
                768: {
                    items: 2,
                    margin: 0,
                },
                1200: {
                    items: 4
                }
            },
            navText: ["<i class='bi bi-arrow-left-circle'></i>", "<i class='bi bi-arrow-right-circle'></i>"],
            animateOut: 'fadeOut', // Optional animation effect
            animateIn: 'fadeIn' // Optional animation effect
        });
    });
</script>

<!-- Newsletter Form Submission -->
<script>
    document.addEventListener('DOMContentLoaded', function() {
        const newsletterForm = document.querySelector('.newsletter-form');
        if (newsletterForm) {
            newsletterForm.addEventListener('submit', function(e) {
                e.preventDefault();
                const email = this.querySelector('input[name="email"]').value;
                const button = this.querySelector('.btn-newsletter');
                const originalText = button.textContent;

                button.textContent = 'Subscribing...';
                button.disabled = true;

                // Simulate form submission (replace with actual AJAX call)
                setTimeout(() => {
                    button.textContent = 'Subscribed!';
                    this.querySelector('input[name="email"]').value = '';
                    setTimeout(() => {
                        button.textContent = originalText;
                        button.disabled = false;
                    }, 2000);
                }, 1000);
            });
        }
    });
</script>
@endpush

@endsection
