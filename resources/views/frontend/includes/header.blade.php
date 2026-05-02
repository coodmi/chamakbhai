<!-- Promotional Countdown Timer -->
@php
    use Illuminate\Support\Facades\Cache;

    // Cache active timers for 30 seconds to improve performance
    $activeTimers = Cache::remember('promotional_timers_active', 30, function () {
        return \App\Models\PromotionalTimer::getActiveTimers();
    });
    $hasActiveTimers = $activeTimers->isNotEmpty();
    $firstTimer = $hasActiveTimers ? $activeTimers->first() : null;

    // Format timers data consistently with API controller
    $formattedTimers = $hasActiveTimers ? $activeTimers->map(function ($timer) {
        return [
            'id' => $timer->id,
            'title' => $timer->title,
            'promoText' => $timer->promo_text,
            'endTime' => $timer->end_time->toISOString(),
            'variant' => $timer->variant,
            'backgroundColor' => $timer->background_color,
            'textColor' => $timer->text_color
        ];
    }) : collect();
@endphp

@if($hasActiveTimers)
<!-- Preload timer data for instant access -->
<script>
    // Preload timer data immediately when HTML is parsed
    window.promoTimerData = {!! $formattedTimers->toJson() !!};
    window.promoTimerEnabled = true;

    // Apply initial styling to prevent any flash
    document.addEventListener('DOMContentLoaded', function() {
        const timerBar = document.getElementById('promoCountdownBar');
        if (timerBar && window.promoTimerEnabled) {
            timerBar.style.display = 'block';
            timerBar.style.visibility = 'visible';
            timerBar.style.opacity = '1';
        }
    });
</script>
<div class="promo-countdown-bar variant-{{ str_replace('_', '-', $firstTimer->variant) }}" id="promoCountdownBar"
     data-timers="{{ $formattedTimers->toJson() }}"
     data-current-index="0"
     style="display: block;">
  <div class="container-fluid custom-container">
    <div class="row align-items-center">
      <div class="col-lg-8">
        <div class="promo-content">
          <span class="promo-icon">🔥</span>
          <span class="promo-text" id="promoText">{{ $firstTimer->promo_text }}</span>
        </div>
      </div>
      <div class="col-lg-4">
        <div class="countdown-timer">
          <span class="timer-label">Ends in:</span>
          <div class="timer-display">
            <div class="time-unit">
              <span class="time-value" id="days">00</span>
              <span class="time-label">Days</span>
            </div>
            <div class="time-separator">:</div>
            <div class="time-unit">
              <span class="time-value" id="hours">00</span>
              <span class="time-label">Hours</span>
            </div>
            <div class="time-separator">:</div>
            <div class="time-unit">
              <span class="time-value" id="minutes">00</span>
              <span class="time-label">Min</span>
            </div>
            <div class="time-separator">:</div>
            <div class="time-unit">
              <span class="time-value" id="seconds">00</span>
              <span class="time-label">Sec</span>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</div>
@else
<!-- No active timers -->
<script>
    window.promoTimerData = [];
    window.promoTimerEnabled = false;
</script>
<div class="promo-countdown-bar" id="promoCountdownBar" style="display: none;">
  <div class="container-fluid custom-container">
    <div class="row align-items-center">
      <div class="col-lg-8">
        <div class="promo-content">
          <span class="promo-icon">🔥</span>
          <span class="promo-text" id="promoText"></span>
        </div>
      </div>
      <div class="col-lg-4">
        <div class="countdown-timer">
          <span class="timer-label">Ends in:</span>
          <div class="timer-display">
            <div class="time-unit">
              <span class="time-value" id="days">00</span>
              <span class="time-label">Days</span>
            </div>
            <div class="time-separator">:</div>
            <div class="time-unit">
              <span class="time-value" id="hours">00</span>
              <span class="time-label">Hours</span>
            </div>
            <div class="time-separator">:</div>
            <div class="time-unit">
              <span class="time-value" id="minutes">00</span>
              <span class="time-label">Min</span>
            </div>
            <div class="time-separator">:</div>
            <div class="time-unit">
              <span class="time-value" id="seconds">00</span>
              <span class="time-label">Sec</span>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</div>
@endif

<!-- Topbar -->
<div class="topbar">
  <div class="container-fluid custom-container">
    <div class="row">
      <div class="col-lg-6">
        <div class="welcome-text">
          <img src="{{ asset('frontend/assets/images/flag-bd.png') }}" alt="BD Flag" />
          <p class="mb-0"><span>Welcome to</span> the best learning platform in bangladesh !</p>
        </div>
      </div>
      <div class="col-lg-6">
        <div class="top-links">
          <!-- Links moved to footer -->
        </div>
      </div>
    </div>
  </div>
</div>

<!-- Sticky Navbar -->
<nav class="navbar custom-navbar navbar-expand-lg sticky-top">
  <div class="container-fluid custom-container sticky-container">
    <a class="navbar-brand" href="{{ url('/') }}">
      <img src="{{ asset('frontend/assets/images/logo.png') }}" alt="Logo">
    </a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
      <span class="navbar-toggler-icon">
        <span class="line"></span>
        <span class="line"></span>
        <span class="line"></span>
      </span>
    </button>
    <div class="collapse navbar-collapse custom-navbar-collapse" id="navbarNav">
      <ul class="navbar-nav me-auto mb-2 mb-lg-0">
        <li class="nav-item">
          <a class="nav-link" href="{{ url('/') }}">Home</a>
        </li>
        <li class="nav-item dropdown">
          <a class="nav-link dropdown-toggle" href="#" id="coursesDropdown" role="button" data-bs-toggle="dropdown" aria-expanded="false">
            Courses
            <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 20 20" fill="none">
              <path d="M10 13.75C9.84017 13.75 9.68017 13.6889 9.55813 13.5669L3.30813 7.31691C3.06391 7.0727 3.06391 6.67723 3.30813 6.43316C3.55235 6.1891 3.94782 6.18895 4.19188 6.43316L10 12.2413L15.8081 6.43316C16.0524 6.18895 16.4478 6.18895 16.6919 6.43316C16.9359 6.67738 16.9361 7.07285 16.6919 7.31691L10.4419 13.5669C10.3199 13.6889 10.1599 13.75 10 13.75Z" fill="white" />
            </svg>
          </a>
          <ul class="dropdown-menu" aria-labelledby="coursesDropdown">
            <li><a class="dropdown-item" href="{{ route('live.courses') }}">Live Course</a></li>
            <li><a class="dropdown-item" href="{{ route('recorded.courses') }}">Recorded Course</a></li>
          </ul>
        </li>
        <li class="nav-item">
          <a class="nav-link" href="{{ route('success-stories') }}">Success</a>
        </li>
        <li class="nav-item">
          <a class="nav-link" href="{{ route('bundles.index') }}">Bundles</a>
        </li>
        <li class="nav-item">
          <a class="nav-link" href="{{ route('subscriptions.plans') }}">Subscriptions</a>
        </li>
        <li class="nav-item">
          <a class="nav-link" href="{{ url('business') }}">Business</a>
        </li>
      </ul>
      <form class="d-flex" role="search">
        <input class="form-control form-control-sm" type="search" placeholder="Search" aria-label="Search" />
        <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 20 20" fill="none">
          <g clip-path="url(#clip0_39_4033)">
            <path d="M19.7558 18.5776L14.7817 13.6034C16.1372 11.9456 16.8037 9.83014 16.6432 7.6947C16.4828 5.55926 15.5077 3.56717 13.9197 2.1305C12.3316 0.693821 10.2522 -0.0775273 8.11137 -0.0240008C5.97058 0.0295257 3.93225 0.903832 2.41801 2.41807C0.903771 3.93232 0.0294646 5.97064 -0.0240619 8.11143C-0.0775884 10.2522 0.69376 12.3317 2.13044 13.9197C3.56711 15.5077 5.55919 16.4828 7.69464 16.6433C9.83008 16.8037 11.9455 16.1372 13.6033 14.7817L18.5775 19.7559C18.7347 19.9077 18.9452 19.9917 19.1637 19.9898C19.3822 19.9879 19.5912 19.9003 19.7457 19.7457C19.9002 19.5912 19.9878 19.3822 19.9897 19.1637C19.9916 18.9452 19.9076 18.7347 19.7558 18.5776ZM8.33333 15.0001C7.01479 15.0001 5.72586 14.6091 4.62953 13.8765C3.53321 13.144 2.67872 12.1028 2.17414 10.8846C1.66955 9.66644 1.53753 8.326 1.79477 7.03279C2.052 5.73959 2.68694 4.5517 3.61929 3.61935C4.55164 2.687 5.73953 2.05206 7.03273 1.79483C8.32594 1.53759 9.66638 1.66961 10.8846 2.1742C12.1027 2.67878 13.1439 3.53327 13.8765 4.62959C14.609 5.72592 15 7.01485 15 8.3334C14.998 10.1009 14.295 11.7954 13.0452 13.0452C11.7954 14.2951 10.1008 14.9981 8.33333 15.0001Z" fill="#E1CCFF" />
          </g>
          <defs>
            <clipPath id="clip0_39_4033">
              <rect width="20" height="20" fill="white" />
            </clipPath>
          </defs>
        </svg>
      </form>
      
      @if(auth()->guard('student')->check())
      <div class="dropdown custom-dropdown">
        <button class="dropdown-toggle" type="button" data-bs-toggle="dropdown" aria-expanded="false">
        <img src="{{ asset(auth()->guard('student')->user()->avatar) }}" alt="User" style="height: 25px; width:25px; border-radius: 50%;">
          <span>{{ auth()->guard('student')->user()->name ?? 'NA' }}</span>
          <svg xmlns="http://www.w3.org/2000/svg" width="12" height="8" viewBox="0 0 12 8" fill="none">
            <path d="M6.22623 7.14923C6.36047 7.14923 6.49484 7.09793 6.59733 6.99544L11.8462 1.7466C12.0513 1.5415 12.0513 1.20938 11.8462 1.00441C11.6411 0.799442 11.309 0.799311 11.104 1.00441L6.22623 5.88216L1.34848 1.00441C1.14338 0.79931 0.811258 0.79931 0.606291 1.00441C0.401323 1.20951 0.401192 1.54163 0.606291 1.7466L5.85514 6.99544C5.95762 7.09793 6.09199 7.14923 6.22623 7.14923Z" fill="white" />
          </svg>
        </button>
        <ul class="dropdown-menu">
          <li><a href="{{ route('studentDashboard') }}" class="dropdown-item">Dashboard</a></li>
          <li>
            <a href="{{ route('student.logout') }}" onclick="event.preventDefault();
              document.getElementById('logout-form').submit();" class="dropdown-item">
              Logout
            </a>
            <form id="logout-form" action="{{ route('student.logout') }}" method="POST" class="d-none">
              @csrf
            </form>
          </li>
        </ul>
      </div>
      @elseif(auth()->guard('trainer')->check())
      <div class="dropdown custom-dropdown">
        <button class="dropdown-toggle" type="button" data-bs-toggle="dropdown" aria-expanded="false">
          <img src="{{ asset(auth()->guard('trainer')->user()->avatar) }}" alt="User" style="height: 25px; width:25px; border-radius: 50%;">
          <span>{{ auth()->guard('trainer')->user()->full_name ?? 'NA' }}</span>
          <svg xmlns="http://www.w3.org/2000/svg" width="12" height="8" viewBox="0 0 12 8" fill="none">
            <path d="M6.22623 7.14923C6.36047 7.14923 6.49484 7.09793 6.59733 6.99544L11.8462 1.7466C12.0513 1.5415 12.0513 1.20938 11.8462 1.00441C11.6411 0.799442 11.309 0.799311 11.104 1.00441L6.22623 5.88216L1.34848 1.00441C1.14338 0.79931 0.811258 0.79931 0.606291 1.00441C0.401323 1.20951 0.401192 1.54163 0.606291 1.7466L5.85514 6.99544C5.95762 7.09793 6.09199 7.14923 6.22623 7.14923Z" fill="white" />
          </svg>
        </button>
        <ul class="dropdown-menu">
          <li><a href="{{ route('trainerDashboard') }}" class="dropdown-item">Dashboard</a></li>
          <li>
            <a href="{{ route('trainer.logout') }}" onclick="event.preventDefault();
              document.getElementById('logout-form').submit();" class="dropdown-item">
              Logout
            </a>
            <form id="logout-form" action="{{ route('trainer.logout') }}" method="POST" class="d-none">
              @csrf
            </form>
          </li>
        </ul>
      </div>
      @elseif(auth()->guard('recruiter')->check())
      <div class="dropdown custom-dropdown">
        <button class="dropdown-toggle" type="button" data-bs-toggle="dropdown" aria-expanded="false">
          <img src="{{ asset(auth()->guard('recruiter')->user()->avatar) }}" alt="User" style="height: 25px; width:25px; border-radius: 50%;">
          <span>{{ auth()->guard('recruiter')->user()->full_name ?? 'NA' }}</span>
          <svg xmlns="http://www.w3.org/2000/svg" width="12" height="8" viewBox="0 0 12 8" fill="none">
            <path d="M6.22623 7.14923C6.36047 7.14923 6.49484 7.09793 6.59733 6.99544L11.8462 1.7466C12.0513 1.5415 12.0513 1.20938 11.8462 1.00441C11.6411 0.799442 11.309 0.799311 11.104 1.00441L6.22623 5.88216L1.34848 1.00441C1.14338 0.79931 0.811258 0.79931 0.606291 1.00441C0.401323 1.20951 0.401192 1.54163 0.606291 1.7466L5.85514 6.99544C5.95762 7.09793 6.09199 7.14923 6.22623 7.14923Z" fill="white" />
          </svg>
        </button>
        <ul class="dropdown-menu">
          <li><a href="{{ route('recruiterDashboard') }}" class="dropdown-item">Dashboard</a></li>
          <li>
            <a href="{{ route('recruiter.logout') }}" onclick="event.preventDefault();
              document.getElementById('logout-form').submit();" class="dropdown-item">
              Logout
            </a>
            <form id="logout-form" action="{{ route('recruiter.logout') }}" method="POST" class="d-none">
              @csrf
            </form>
          </li>
        </ul>
      </div>
      @elseif(auth()->guard('jobSeeker')->check())
      <div class="dropdown custom-dropdown">
        <button class="dropdown-toggle" type="button" data-bs-toggle="dropdown" aria-expanded="false">
          <img src="{{ asset(auth()->guard('jobSeeker')->user()->avatar) }}" alt="User" style="height: 25px; width:25px; border-radius: 50%;">
          <span>{{ auth()->guard('jobSeeker')->user()->full_name ?? 'NA' }}</span>
          <svg xmlns="http://www.w3.org/2000/svg" width="12" height="8" viewBox="0 0 12 8" fill="none">
            <path d="M6.22623 7.14923C6.36047 7.14923 6.49484 7.09793 6.59733 6.99544L11.8462 1.7466C12.0513 1.5415 12.0513 1.20938 11.8462 1.00441C11.6411 0.799442 11.309 0.799311 11.104 1.00441L6.22623 5.88216L1.34848 1.00441C1.14338 0.79931 0.811258 0.79931 0.606291 1.00441C0.401323 1.20951 0.401192 1.54163 0.606291 1.7466L5.85514 6.99544C5.95762 7.09793 6.09199 7.14923 6.22623 7.14923Z" fill="white" />
          </svg>
        </button>
        <ul class="dropdown-menu">
          <li><a href="{{ route('jobSeekerDashboard') }}" class="dropdown-item">Dashboard</a></li>
          <li>
            <a href="{{ route('jobSeeker.logout') }}" onclick="event.preventDefault();
              document.getElementById('logout-form').submit();" class="dropdown-item">
              Logout
            </a>
            <form id="logout-form" action="{{ route('jobSeeker.logout') }}" method="POST" class="d-none">
              @csrf
            </form>
          </li>
        </ul>
      </div>
      @else
      <a href="{{ route('student.login') }}" class="btn btn-custom btn-sm">Sign Up/Log In</a>
      @endif
    </div>

  </div>
</nav>