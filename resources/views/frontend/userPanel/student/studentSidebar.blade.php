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
                <a href="{{ route('student.assignment') }}" class="{{ request()->routeIs('student.assignment') ? 'active' : '' }}">
                    <i class="la la-file-text"></i>
                    <span class="menu-title" data-i18n="Assignments">Assignments</span>
                </a>
            </li>
            <li class="nav-item">
                <a href="{{ route('student.installments') }}" class="{{ request()->routeIs('student.installments') ? 'active' : '' }}">
                    <i class="la la-calendar"></i>
                    <span class="menu-title" data-i18n="Installments">Payment Plans</span>
                </a>
            </li>
            <li class="nav-item">
                <a href="{{ route('student.certificates.index') }}" class="{{ request()->routeIs('student.certificates.*') ? 'active' : '' }}">
                    <i class="la la-certificate"></i>
                    <span class="menu-title" data-i18n="Certificates">My Certificates</span>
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
            {{-- <li class="nav-item">
                <a href="#">
                    <i class="la la-bank"></i>
                    <span class="menu-title" data-i18n="Payments">Payments info</span>
                </a>
            </li>
            <li class="nav-item">
                <a href="#">
                    <i class="la la-warning"></i>
                    <span class="menu-title" data-i18n="Reports">Reports</span>
                </a>
            </li> --}}

            {{-- Start Layout submenu --}}
            {{-- <li class="navigation-header">
                <span>Layouts</span>
                <i class="la la-ellipsis-h" data-toggle="tooltip" data-placement="right" data-original-title="Layout"></i>
            </li>
            <li class="nav-item">
                <a href="#">
                    <i class="la la-list"></i>
                    <span class="menu-title" data-i18n="Layout">Layout</span>
                </a>
                <ul class="menu-content">
                    <li>
                        <a class="menu-item" href="#">
                            <i class="la la-circle"></i>&ensp;
                            <span data-i18n="Vertical">Vertical</span>
                        </a>
                    </li>
                    <li>
                        <a class="menu-item" href="#">
                            <i class="la la-circle"></i>&ensp;
                            <span data-i18n="Horizontal">Horizontal</span>
                        </a>
                    </li>
                </ul>
            </li> --}}
            {{-- End Layout submenu --}}

        </ul>
    </div>
</div>