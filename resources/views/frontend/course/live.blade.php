@extends('frontend.master')

@section('content')
<!-- Top Courses -->
<div class="top-courses">
    <div class="container-fluid custom-container px-xxl-0">
        <div class="row">
            <div class="col-md-12">
                <div class="section-title text-center mb-5">
                    <h2>Our <span>top live courses</span></h2>
                    <p class="mb-0">Get to know our popular courses</p>
                </div>
            </div>
        </div>

        <!-- Pill-style Filter Design -->
        <div class="container-fluid mb-4 filter-container" id="filterContainer">
            <div class="row">
                <div class="col-12">
                    <ul class="filter-pills">
                        <li class="filter-pill active" data-filter="all">
                            <button>All <span>({{ count($live_course) ?? 0 }})</span></button>
                        </li>
                        @foreach ($categories as $category)
                            <li class="filter-pill" data-filter="{{ $category->slug }}">
                                <button>
                                    @if($category->icon)
                                        <i class="{{ $category->icon }}"></i>
                                    @endif
                                    {{ $category->name }}
                                    <span>({{ $live_course->where('category_id', $category->id)->count() }})</span>
                                </button>
                            </li>
                        @endforeach
                    </ul>
                </div>
            </div>
        </div>

        <!-- Course Cards Container -->
        <div class="container">
            <div class="row px-xxl-0 mb-5" id="courseCards">
                <!-- Card 1 - Business -->
                @foreach ($live_course as $course)
                    <x-course-card :course="$course" :showEnrollment="true" />
                @endforeach
            </div>

        </div>


    </div>
</div>
@endsection
@push('script')
<!-- JavaScript for filtering and sticky behavior -->
<script>
    document.addEventListener('DOMContentLoaded', function() {
        // Get all filter pills
        const filterPills = document.querySelectorAll('.filter-pill');
        const courseCards = document.querySelectorAll('.course-card');
        const noResults = document.getElementById('noResults');
        const showAllBtn = document.getElementById('showAllBtn');

        // Sticky filter functionality
        const filterContainer = document.getElementById('filterContainer');
        const introSection = document.querySelector('.section-title');

        if (filterContainer && introSection) {
            const filterOffset = filterContainer.offsetTop;
            const introHeight = introSection.offsetHeight;
            let isSticky = false;

            function handleScroll() {
                const scrollTop = window.pageYOffset || document.documentElement.scrollTop;

                // Check if user has scrolled past the introduction section
                if (scrollTop > introHeight + 50) { // Adding 50px buffer
                    if (!isSticky) {
                        filterContainer.classList.add('sticky-filters');
                        document.body.classList.add('filters-sticky');
                        isSticky = true;
                    }
                } else {
                    if (isSticky) {
                        filterContainer.classList.remove('sticky-filters');
                        document.body.classList.remove('filters-sticky');
                        isSticky = false;
                    }
                }
            }

            // Add scroll event listener with throttling for better performance
            let ticking = false;
            function requestTick() {
                if (!ticking) {
                    requestAnimationFrame(handleScroll);
                    ticking = true;
                    setTimeout(() => { ticking = false; }, 16); // ~60fps
                }
            }

            window.addEventListener('scroll', requestTick);
        }

        // Function to filter cards
        function filterCards(category) {
            let visibleCount = 0;

            courseCards.forEach(card => {
                // If 'all' is selected or the card's category matches the selected filter
                if (category === 'all' || card.dataset.category === category) {
                    card.style.display = '';
                    visibleCount++;
                } else {
                    card.style.display = 'none';
                }
            });

        }

        // Add click event to each filter pill
        filterPills.forEach(pill => {
            pill.addEventListener('click', function() {
                // Remove active class from all pills
                filterPills.forEach(p => p.classList.remove('active'));

                // Add active class to clicked pill
                this.classList.add('active');

                // Get the filter value from data attribute
                const filterValue = this.dataset.filter;

                // Filter the cards
                filterCards(filterValue);
            });
        });
    });
</script>
@endpush

@push('style')
<!-- Premium Course Cards CSS -->
<link rel="stylesheet" href="{{ asset('css/course-cards.css') }}" />

@endpush
