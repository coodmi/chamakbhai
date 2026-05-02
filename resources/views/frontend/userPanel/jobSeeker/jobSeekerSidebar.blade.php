<div class="main-menu menu-fixed menu-light menu-accordion menu-shadow" data-scroll-to-active="true">
    <div class="main-menu-content">
        <ul class="navigation navigation-main" id="main-menu-navigation" data-menu="menu-navigation">
            <li class="nav-item">
                <a href="{{ url('/job-seeker-dashboard') }}">
                    <i class="la la-home"></i>
                    <span class="menu-title" data-i18n="Dashboard">Dashboard</span>
                </a>
            </li>
            <li class="navigation-header">
                <span>Pages</span>
                <i class="la la-ellipsis-h" data-toggle="tooltip" data-placement="right"
                    data-original-title="Pages"></i>
            </li>
            <li class="nav-item">
                <a href="{{ route('jobSeeker.find.jobs') }}">
                    <i class="la la-search"></i>
                    <span class="menu-title" data-i18n="Find Jobs">Find Jobs</span>
                </a>
            </li>
            <li class="nav-item">
                <a href="{{ route('jobSeeker.applied.jobs') }}">
                    <i class="la la-briefcase"></i>
                    <span class="menu-title" data-i18n="Applied Jobs">Applied Jobs</span>
                </a>
            </li>

            <!-- New List Item for Failed Jobs -->
            <li class="nav-item">
                <a href="{{ route('jobSeeker.failed.jobs') }}">
                    <i class="la la-times-circle"></i> <!-- You can change the icon if needed -->
                    <span class="menu-title" data-i18n="Failed Jobs">Failed Jobs</span>
                </a>
            </li>
            <li class="nav-item">
                <a href="{{ route('jobSeeker.create.resume') }}">
                    <i class="la la-file-text"></i> <!-- You can change the icon if needed -->
                    <span class="menu-title" data-i18n="Create Resume">Create Resume</span>
                </a>
            </li>
            @if ($resume)
                <li class="nav-item">
                    <a href="{{ route('jobSeeker.view.resume') }}">
                        <i class="la la-eye"></i> <!-- Eye icon for viewing the resume -->
                        <span class="menu-title" data-i18n="View Resume">View Resume</span>
                    </a>
                </li>
            @endif
           

        </ul>
    </div>
</div>
