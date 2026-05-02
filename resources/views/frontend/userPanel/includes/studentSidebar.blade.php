<div class="main-menu menu-fixed menu-light menu-accordion menu-shadow" data-scroll-to-active="true">
    <div class="main-menu-content">
        <ul class="navigation navigation-main" id="main-menu-navigation" data-menu="menu-navigation">
            <li class="nav-item">
                <a href="{{ route('studentDashboard') }}">
                    <i class="la la-home"></i>
                    <span class="menu-title" data-i18n="Dashboard">Dashboard</span>
                </a>
            </li>
            <li class="navigation-header">
                <span>Pages</span>
                <i class="la la-ellipsis-h" data-toggle="tooltip" data-placement="right" data-original-title="Pages"></i>
            </li>
            <li class="nav-item">
                <a href="{{ route('student.tutor.index') }}" class="{{ request()->routeIs('student.tutor.*') ? 'active' : '' }}">
                    <i class="la la-users"></i>
                    <span class="menu-title" data-i18n="Tutors">Tutors</span>
                </a>
            </li>
            <li class="nav-item">
                <a href="{{ route('courseEnroll.index') }}" class="{{ request()->routeIs('courseEnroll.*') ? 'active' : '' }}">
                    <i class="la la-book"></i>
                    <span class="menu-title" data-i18n="Courses">Courses</span>
                </a>
            </li>
            <li class="nav-item">
                <a href="{{ route('studentDashboard') }}" class="{{ request()->routeIs('studentDashboard') ? 'active' : '' }}">
                    <i class="la la-star"></i>
                    <span class="menu-title" data-i18n="Subscriptions">My Subscription</span>
                </a>
            </li>
            <li class="nav-item">
                <a href="{{ route('student.assignment') }}" class="{{ request()->routeIs('student.assignment') ? 'active' : '' }}">
                    <i class="la la-file-text"></i>
                    <span class="menu-title" data-i18n="Assignments">Assignments</span>
                </a>
            </li>
            <li class="nav-item">
                <a href="{{ route('installments.index') }}" class="{{ request()->routeIs('installments.*') ? 'active' : '' }}">
                    <i class="la la-calendar"></i>
                    <span class="menu-title" data-i18n="Installments">Payment Plans</span>
                </a>
            </li>
            <li class="nav-item">
                <a href="#">
                    <i class="la la-pencil-square"></i>
                    <span class="menu-title" data-i18n="Exams">Exams</span>
                </a>
            </li>
            <li class="nav-item">
                <a href="#">
                    <i class="la la-graduation-cap"></i>
                    <span class="menu-title" data-i18n="Result">Result</span>
                </a>
            </li>
            <li class="nav-item">
                <a href="#">
                    <i class="la la-certificate"></i>
                    <span class="menu-title" data-i18n="Result">Certificate</span>
                </a>
            </li>
        </ul>
    </div>
</div>
