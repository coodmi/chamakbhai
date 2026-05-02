<div class="main-menu menu-fixed menu-light menu-accordion menu-shadow" data-scroll-to-active="true">
    <div class="main-menu-content">
        <ul class="navigation navigation-main" id="main-menu-navigation" data-menu="menu-navigation">
            <li class="nav-item">
                <a href="{{ route('recruiterDashboard') }}">
                    <i class="la la-home"></i>
                    <span class="menu-title" data-i18n="Dashboard">Dashboard</span>
                </a>
            </li>
            <li class="navigation-header">
                <span>Pages</span>
                <i class="la la-ellipsis-h" data-toggle="tooltip" data-placement="right" data-original-title="Pages"></i>
            </li>
            <li class="nav-item">
                <a href="#">
                    <i class="la la-briefcase"></i>
                    <span class="menu-title" data-i18n="Layout">Jobs</span>
                </a>
                <ul class="menu-content">
                    <li>
                        <a class="menu-item" href="{{ route('recruiter.job.index') }}">
                            <i class="la la-circle"></i>&ensp;
                            <span data-i18n="Jobs">Jobs</span>
                        </a>
                    </li>
                    <li>
                        <a class="menu-item" href="{{ route('recruiter.job.create') }}">
                            <i class="la la-circle"></i>&ensp;
                            <span data-i18n="Job Create">Create</span>
                        </a>
                    </li>
                </ul>
            </li>
            <li class="nav-item">
                <a href="{{ route('recruiter.job.candidate.index') }}">
                    <i class="la la-users"></i>
                    <span class="menu-title" data-i18n="Candidates">Candidates</span>
                </a>
            </li>
            <li class="nav-item">
                <a href="{{ route('recruiter.job.candidate.shortlisted') }}">
                    <i class="la la-users"></i>
                    <span class="menu-title" data-i18n="Candidates">Shortlisted Candidates</span>
                </a>
            </li>
            {{-- End Layout submenu --}}
        </ul>
    </div>
</div>