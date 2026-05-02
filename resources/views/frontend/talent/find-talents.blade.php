@extends('frontend.master')

@section('title')
Find Talent
@endsection

@push('style')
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


<!-- Meet Our Talents -->
<div class="find-talents mt-5 pt-5">
    <div class="container-fluid custom-container px-xxl-0">
        <div class="row">
            <div class="col-md-12">
                <div class="section-title text-center mb-5">
                    <h2>Meet Our,<span> Fresh Talents</span></h2>
                    <p class="mb-0">Find the best for your company through us</p>
                </div>
            </div>
        </div>
        <div class="row justify-content-center">
            <div class="col-xl-8">
                <div class="filter-bar mb-5">
                    <button class="filter-btn" data-filter="all">All (98)</button>
                    <select id="categoryFilter" class="form-select">
                        <option value="all">Select Category</option>
                        <option value="Project Manager">Project Manager</option>
                        <option value="Marketing Expert">Marketing Expert</option>
                        <option value="Developer">Developer</option>
                    </select>
                    <select id="experienceFilter" class="form-select">
                        <option value="all">Select Experience</option>
                        <option value="Junior">Junior</option>
                        <option value="Mid">Mid</option>
                        <option value="Senior">Senior</option>
                    </select>
                    <select id="verificationFilter" class="form-select">
                        <option value="all">Select Verification</option>
                        <option value="verified">Verified</option>
                        <option value="unverified">Unverified</option>
                    </select>
                    <select id="skillFilter" class="form-select">
                        <option value="all">Select Skill</option>
                        <option value="Copywriting">Copywriting</option>
                        <option value="Creativity">Creativity</option>
                        <option value="Critical thinking">Critical thinking</option>
                    </select>
                </div>
            </div>
        </div>
        <div class="candidates mt-5">
            <div class="container-fluid custom-container px-xxl-0">
                <div class="row px-xxl-0 mb-5 justify-content-center" id="candidateCards">
                    @foreach ($talents as $talent)
                        <div class="col-xl-3 col-lg-4 col-md-6 mb-4 candidate-card" data-category="Project Manager" data-experience="Senior" data-verification="all" data-skills="Critical thinking">
                            <div class="card">
                                <a href="{{ url('/profile/'.$talent->id.'/details') }}" style="text-decoration: none;">
                                <div class="img-details">
                                    <img class="img-fluid" src="{{ asset($talent->avatar) }}" alt="Candidate Image">
                                </div>
                                </a>

                                    <div class="content">
                                        <h3>
                                            {{ $talent->full_name }}
                                            <i class="fa-solid fa-circle-check"></i>
                                        </h3>
                                        <h4>{{ $talent->designation ?? 'No designation' }}</h4>
                                        <ul class="skill-list">
                                            @foreach ($talent->skills->take(4) as $index => $skill)
                                                <li class="{{ $index >= 4 ? 'hidden-skill' : '' }}">{{ $skill->name ?? 'NA' }}</li>
                                            @endforeach
                                        </ul>

                                        @if(count($talent->skills) > 4)
                                            <button class="toggle-skills-btn" onclick="toggleSkills(this)">Read More</button>
                                        @endif

                                        <div class="location">
                                            <span class="icon-img">
                                                <img src="{{ asset('frontend/assets/images/icon/icon-location.png') }}" alt="Location Icon">
                                            </span>
                                            <span>{{ $talent->country ?? 'No country' }}</span>
                                        </div>
                                    </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
        <div class="row d-none">
            <div class="col-md-12 text-center">
                <a class="btn-theme" href="#">Load More</a>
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
                    @foreach ($partners as $partner)
                    <li>
                        <img src="{{ asset($partner->logo) }}" alt="Brand 1">
                    </li>
                    @endforeach
                </ul>
            </div>
        </div>
    </div>
</div>


@endsection

@push('script')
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
    document.addEventListener("DOMContentLoaded", function() {
        const filters = {
            category: "all",
            experience: "all",
            verification: "all",
            skill: "all"
        };

        document.getElementById("categoryFilter").addEventListener("change", function() {
            filters.category = this.value;
            filterCards();
        });

        document.getElementById("experienceFilter").addEventListener("change", function() {
            filters.experience = this.value;
            filterCards();
        });

        document.getElementById("verificationFilter").addEventListener("change", function() {
            filters.verification = this.value;
            filterCards();
        });

        document.getElementById("skillFilter").addEventListener("change", function() {
            filters.skill = this.value;
            filterCards();
        });

        function filterCards() {
            const cards = document.querySelectorAll(".candidate-card");

            cards.forEach(card => {
                const category = card.getAttribute("data-category");
                const experience = card.getAttribute("data-experience");
                const verification = card.getAttribute("data-verification");
                const skills = card.getAttribute("data-skills");

                let isVisible =
                    (filters.category === "all" || filters.category === category) &&
                    (filters.experience === "all" || filters.experience === experience) &&
                    (filters.verification === "all" || filters.verification === verification) &&
                    (filters.skill === "all" || skills.includes(filters.skill));

                card.style.display = isVisible ? "block" : "none";
            });
        }
    });
</script>
@endpush
