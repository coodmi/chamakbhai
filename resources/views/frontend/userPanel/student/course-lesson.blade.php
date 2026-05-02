@extends('frontend.master')

@section('title')
Student Dashboard
@endsection

@section('content')
<!-- Main Content -->
<div class="student-wrapper">
  <div class="container-fluid custom-container">
    <div class="row">
      <!-- Left Sidebar -->
      @include('frontend.userPanel.student.navebar')

      <!-- Right Content -->
      <div class="col-md-9 col-lg-10">
        <span class="openNav" onclick="openNav()">
          <i class="fas fa-bars"></i>
        </span>

        <!-- My Course -->
        <div class="row my-course-single">
          <div class="col-md-8">
            <div class="title">
              <h3>Study Plan</h3>
              <ul>
                <li>
                  <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 20 20" fill="none">
                    <g clip-path="url(#clip0_400_933)">
                      <path d="M18.5 1.80251C18.0315 1.41078 17.4826 1.127 16.8921 0.971311C16.3016 0.815624 15.684 0.791848 15.0833 0.901674L11.8983 1.48001C11.163 1.61504 10.4944 1.99336 10 2.55417C9.5043 1.99239 8.8338 1.61399 8.09667 1.48001L4.91667 0.901674C4.31597 0.791752 3.69844 0.815216 3.10781 0.970404C2.51718 1.12559 1.96789 1.40871 1.4988 1.79972C1.02972 2.19073 0.652322 2.68007 0.393318 3.2331C0.134315 3.78613 4.0677e-05 4.38933 0 5.00001L0 13.9942C4.78799e-05 14.9698 0.342481 15.9146 0.967611 16.6636C1.59274 17.4127 2.46092 17.9187 3.42083 18.0933L8.65917 19.0458C9.5458 19.2069 10.4542 19.2069 11.3408 19.0458L16.5833 18.0933C17.5425 17.9178 18.4097 17.4115 19.034 16.6625C19.6583 15.9135 20.0001 14.9692 20 13.9942V5.00001C20.0004 4.38954 19.8662 3.78651 19.6069 3.23383C19.3476 2.68116 18.9697 2.19245 18.5 1.80251ZM9.16667 17.44C9.09667 17.43 9.02667 17.4183 8.95667 17.4058L3.71917 16.4542C3.14314 16.3494 2.62216 16.0457 2.24707 15.5962C1.87198 15.1466 1.66658 14.5797 1.66667 13.9942V5.00001C1.66667 4.33697 1.93006 3.70108 2.3989 3.23224C2.86774 2.7634 3.50363 2.50001 4.16667 2.50001C4.31758 2.50037 4.46816 2.51403 4.61667 2.54084L7.8 3.12417C8.18301 3.19426 8.52939 3.39623 8.77904 3.69504C9.02868 3.99385 9.16582 4.37064 9.16667 4.76001V17.44ZM18.3333 13.9942C18.3334 14.5797 18.128 15.1466 17.7529 15.5962C17.3778 16.0457 16.8569 16.3494 16.2808 16.4542L11.0433 17.4058C10.9733 17.4183 10.9033 17.43 10.8333 17.44V4.76001C10.8333 4.36968 10.9702 3.99172 11.2203 3.69201C11.4703 3.39231 11.8176 3.18988 12.2017 3.12001L15.3858 2.53667C15.7464 2.47107 16.117 2.48555 16.4714 2.5791C16.8258 2.67265 17.1553 2.84297 17.4365 3.07801C17.7178 3.31305 17.9439 3.60705 18.0988 3.93919C18.2538 4.27133 18.3339 4.63349 18.3333 5.00001V13.9942Z" fill="#6B7280"></path>
                    </g>
                    <defs>
                      <clipPath id="clip0_400_933">
                        <rect width="20" height="20" fill="white"></rect>
                      </clipPath>
                    </defs>
                  </svg>
                  <span>{{ $course->course?->total_module }} Modules</span>
                </li>
                <li>
                  <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 20 20" fill="none">
                    <g clip-path="url(#clip0_400_937)">
                      <path d="M3.75 15C2.59917 15 1.66667 14.0675 1.66667 12.9167C1.66667 11.7658 2.59917 10.8333 3.75 10.8333C4.90083 10.8333 5.83333 11.7658 5.83333 12.9167C5.83333 14.0675 4.90083 15 3.75 15ZM16.25 15.8333C15.0233 15.8333 13.9192 16.4458 13.23 17.3867C12.4575 16.4325 11.29 15.8333 10 15.8333C8.71 15.8333 7.5425 16.4325 6.77 17.3867C6.08083 16.4458 4.97667 15.8333 3.75 15.8333C1.89583 15.8333 0.3 17.2158 0.0383333 19.0483C-0.0275 19.5042 0.289167 19.9267 0.745 19.9917C1.19583 20.0525 1.6225 19.74 1.6875 19.2842C1.83333 18.2667 2.72 17.4992 3.75 17.4992C4.78 17.4992 5.66667 18.2667 5.8125 19.2842C5.87167 19.7 6.25917 19.9992 6.66667 19.9992C7.03833 19.9992 7.4825 19.7492 7.57833 19.3733C7.8625 18.27 8.85833 17.4992 10 17.4992C11.1417 17.4992 12.1367 18.27 12.4217 19.3733C12.5183 19.7483 12.9633 19.9975 13.3333 19.9992C13.7825 20.06 14.1225 19.7392 14.1875 19.2842C14.3333 18.2667 15.22 17.4992 16.25 17.4992C17.28 17.4992 18.1667 18.2667 18.3125 19.2842C18.3717 19.7 18.7592 19.9992 19.1667 19.9992C19.6225 19.9342 20.0275 19.5033 19.9617 19.0475C19.7 17.215 18.1042 15.8333 16.25 15.8333ZM18.3333 12.9167C18.3333 11.7658 17.4008 10.8333 16.25 10.8333C15.0992 10.8333 14.1667 11.7658 14.1667 12.9167C14.1667 14.0675 15.0992 15 16.25 15C17.4008 15 18.3333 14.0675 18.3333 12.9167ZM12.0833 12.9167C12.0833 11.7658 11.1508 10.8333 10 10.8333C8.84917 10.8333 7.91667 11.7658 7.91667 12.9167C7.91667 14.0675 8.84917 15 10 15C11.1508 15 12.0833 14.0675 12.0833 12.9167ZM15.8333 0H4.16667C1.86917 0 0 1.86917 0 4.16667V9.16667C0 9.6275 0.373333 10 0.833333 10C1.29333 10 1.66667 9.6275 1.66667 9.16667V4.16667C1.66667 2.78833 2.78833 1.66667 4.16667 1.66667H15.8333C17.2117 1.66667 18.3333 2.78833 18.3333 4.16667V9.16667C18.3333 9.6275 18.7067 10 19.1667 10C19.6267 10 20 9.6275 20 9.16667V4.16667C20 1.86917 18.1308 0 15.8333 0Z" fill="#6B7280"></path>
                    </g>
                    <defs>
                      <clipPath id="clip0_400_937">
                        <rect width="20" height="20" fill="white"></rect>
                      </clipPath>
                    </defs>
                  </svg>
                  <span>{{ $course->course?->total_class }} Classes</span>
                </li>
              </ul>
            </div>
            <div class="card module-card">
              <ul>
                @foreach ($lessons as $lesson)
                  <li class="{{ $loop->first ? 'active' : '' }}">
                    <div class="content">
                      @php
                        $module = $modules->get($lesson->module_number);
                      @endphp
                      @if($module)
                        <span>{{ $module->full_title }}</span>
                      @else
                        <span>Module {{ $lesson->module_number }}</span>
                      @endif
                      <h3>{{ $lesson->topics->first()->topic_name ?? 'No Topic' }}</h3>
                    </div>
                    <div class="links">
                      <a href="{{ url('student/lesson/'.$lesson->id.'/'.$course->course?->id.'/videos') }}">
                        <i class="fa-solid fa-angle-right"></i>
                      </a>
                    </div>
                  </li>
                @endforeach
              </ul>
            </div>
            <div class="title mt-4">
              <h3>Instructor</h3>
            </div>
            <div class="card instructor-card">
              <ul>
                @foreach($course->course?->trainers as $trainer)
                <li>
                  @if($course->course?->trainers)
                  <img src="{{ asset($trainer->trainer?->avatar) }}" alt="Lead Instructor">
                  @else
                  <img src="{{ \App\Constants\Constants::DEFAULT_IMAGE_PATH }}" alt="Lead Instructor">
                  @endif
                  <h3>{{ $trainer->trainer?->full_name }}</h3>
                  <span>Lead Instructor</span>
                </li>
                @endforeach
              </ul>
            </div>
            <div class="title mt-4">
              <h3>Help & Support</h3>
            </div>
            <div class="card help-card">
              <ul>
                <li>For any query, <span>call +8801332444554</span></li>
              </ul>
            </div>
          </div>
          <div class="col-md-4">
            <div class="title">
              <h3>Progress</h3>
            </div>
            <div class="card progress-card">
              <ul>
                <li>
                  <span class="text-green-50">52%</span>
                  <span>overall</span>
                </li>
               
                <li>
                  <span class="text-orange-50">100%</span>
                  <span>assignment</span>
                </li>
                
                <li>
                  <span class="text-blue-50">85%</span>
                  <span>exams</span>
                </li>
              </ul>
            </div>
            <div class="contact-instructor">
              <a href="https://wa.me/8801332444554" target="_blank">Contact HR Admin</a>
            </div>
            <div class="title mb-0">
              <h3>Notice Board</h3>
            </div>
            <div class="card notice-card">
              <ul>
                <li class="active">Class rescheduled on 20 Jan 2025</li>
                <li>Class rescheduled on 20 Jan 2025</li>
                <li>Class rescheduled on 20 Jan 2025</li>
                <li>Class rescheduled on 20 Jan 2025</li>
              </ul>
            </div>
            <div class="title">
              <h3>Leader Board</h3>
            </div>
            <div class="leader-board-card-wrapper">
              <div class="card leader-board">
                <ul>
                  <li><span class="ranking-number">125</span></li>
                  <li>
                    <img src="{{ asset('frontend/assets/images/rank/rank-1.png') }}" class="img-fluid" alt="Rank 1">
                  </li>
                  <li class="user-info">
                    <span class="user-name">james smith</span>
                    <span class="text-purple-50">85%</span>
                  </li>
                  <li>
                    <span class="intro">you</span>
                  </li>
                </ul>
              </div>
              <div class="card leader-board">
                <ul>
                  <li><span class="ranking-number bg-green-50">01</span></li>
                  <li>
                    <img src="{{ asset('frontend/assets/images/rank/rank-2.png') }}" class="img-fluid" alt="Rank 1">
                  </li>
                  <li class="user-info">
                    <span class="user-name">Devon Lane</span>
                    <span class="text-green-50">85%</span>
                  </li>
                </ul>
              </div>
              <div class="card leader-board">
                <ul>
                  <li><span class="ranking-number bg-orange-50">02</span></li>
                  <li>
                    <img src="{{ asset('frontend/assets/images/rank/rank-3.png') }}" class="img-fluid" alt="Rank 3">
                  </li>
                  <li class="user-info">
                    <span class="user-name">Bessie Cooper</span>
                    <span class="text-orange-50">85%</span>
                  </li>
                </ul>
              </div>
              <div class="card leader-board">
                <ul>
                  <li><span class="ranking-number bg-purple-50">03</span></li>
                  <li>
                    <img src="{{ asset('frontend/assets/images/rank/rank-4.png') }}" class="img-fluid" alt="Rank 4">
                  </li>
                  <li class="user-info">
                    <span class="user-name">Kristin Watson</span>
                    <span class="text-purple-50">85%</span>
                  </li>
                </ul>
              </div>
              <div class="card leader-board">
                <ul>
                  <li><span class="ranking-number bg-indigo-50">04</span></li>
                  <li>
                    <img src="{{ asset('frontend/assets/images/rank/rank-5.png') }}" class="img-fluid" alt="Rank 5">
                  </li>
                  <li class="user-info">
                    <span class="user-name">Cameron Williamson</span>
                    <span class="text-indigo-50">85%</span>
                  </li>
                </ul>
              </div>
            </div>
            <div class="title">
              <h3>Join Secret Groups</h3>
            </div>
            <div class="card secret-card">
              <a href="{{ $course->course?->whats_app_link }}" class="bg-green-50">join whatsapp</a>
              <a href="{{ $course->course?->facebook_group_link }}" class="bg-indigo-50">join facebook</a>
            </div>
          </div>
        </div>

      </div>
    </div>
  </div>
</div>

<!-- Top Courses -->
<div class="top-courses">
  <div class="container-fluid custom-container px-xxl-0">
    <div class="row">
      <div class="col-md-12">
        <div class="section-title">
          <h2>Our <span>top courses</span></h2>
          <p class="mb-0">Get to know our popular courses</p>
        </div>
      </div>
    </div>
    <div class="row px-xxl-0">
      <div class="owl-carousel custom-owl-carousel">
          @foreach ($data['courses'] as $key => $course)
          <a href="{{ route('course.details', ['course' => $course->id, 'slug' => $course->slug]) }}">
              <div class="card">
                  @if($course->image)
                  <img src="{{ $course->image }}" class="card-img-top" alt="{{ $course->title ?? 'course image' }}">
                  @else
                  <img src="{{ \App\Constants\Constants::DEFAULT_IMAGE_PATH }}" alt="Default image" class="card-img-top">
                  @endif
                  <div class="card-body">
                      <h3>{{ $course->title ?? 'No name found' }}</h3>
                      <ul class="review">
                          <li><img src="{{ asset('frontend/assets/images/icon/icon-star.png') }}" alt="Star Icon"></li>
                          <li><strong>4.5</strong></li>
                          <li><span>(350 Reviews)</span></li>
                      </ul>
                      <div class="user-name d-none">
                          <span>
                              <img src="{{ $course->trainer?->avatar }}" alt="User Icon">
                          </span>
                          <h4>{{ $course->trainer?->full_name }}</h4>
                      </div>
                      <div class="amount">
                          <p><strong>BDT {{ $course['price'] - ($course['price'] * $course['discount_price'] / 100) }}
                              </strong><span>BDT {{ $course['price'] }}</span></p>
                      </div>
                  </div>
              </div>
          </a>
          @endforeach
      </div>

  </div>
    {{-- <div class="row">
      <div class="col-md-12">
        <div class="view-details-btn text-center">
          <a href="#">view all courses</a>
        </div>
      </div>
    </div> --}}
  </div>
</div>


@push('script')
<script>
  function openNav() {
    document.getElementById("sidebar").style.width = "200px";
  }

  function closeNav() {
    document.getElementById("sidebar").style.width = "0";
  }
</script>

@endpush
@endsection