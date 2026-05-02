<div id="sidebar" class="col-md-3 col-lg-2 co">
    <a href="javascript:void(0)" class="closebtn" onclick="closeNav()">&times;</a>
    <span class="openNav" onclick="openNav()">
        <i class="fas fa-bars"></i>
    </span>
    <ul class="nav">
        <li class="nav-item {{ request()->routeIs('trainerDashboard') || request()->is('trainer-dashboard') ? 'active' : '' }}">
            <a href="{{ url('/trainer-dashboard') }}" class="nav-link">
                <i class="fas fa-th-large"></i> Dashboard
            </a>
        </li>
        <li class="nav-item {{ request()->routeIs('trainer.modules.*') ? 'active' : '' }}">
            <a href="{{ route('trainer.modules.index') }}" class="nav-link">
                <i class="fas fa-layer-group"></i> Course Modules
            </a>
        </li>
        <li class="nav-item {{ request()->routeIs('trainer.lessons.*') ? 'active' : '' }}">
            <a href="{{ route('trainer.lessons.index') }}" class="nav-link">
                <i class="fas fa-play-circle"></i> Lessons
            </a>
        </li>
        <li class="nav-item {{ request()->routeIs('trainer.assignment.*') ? 'active' : '' }}">
            <a href="{{ route('trainer.assignment.index') }}" class="nav-link">
                <i class="fas fa-tasks"></i> Assignments
            </a>
        </li>
        <li class="nav-item {{ request()->routeIs('trainer.quiz.*') ? 'active' : '' }}">
            <a href="{{ route('trainer.quiz.index') }}" class="nav-link">
                <i class="fas fa-question-circle"></i> Quiz Management
            </a>
        </li>
        <li class="nav-item {{ request()->routeIs('trainer.students.*') ? 'active' : '' }}">
            <a href="{{ route('trainer.students.index') }}" class="nav-link">
                <i class="fas fa-users"></i> My Students
            </a>
        </li>
        <li class="nav-item {{ request()->routeIs('trainer.analytics.*') ? 'active' : '' }}">
            <a href="{{ route('trainer.analytics.index') }}" class="nav-link">
                <i class="fas fa-chart-bar"></i> Analytics & Reports
            </a>
        </li>
        <li class="nav-item {{ request()->routeIs('trainer.profile.*') ? 'active' : '' }}">
            <a href="{{ route('trainer.profile.index') }}" class="nav-link">
                <i class="fas fa-user"></i> Profile
            </a>
        </li>
        <li class="nav-item {{ request()->routeIs('trainer.settings.*') ? 'active' : '' }}">
            <a href="{{ route('trainer.settings.index') }}" class="nav-link">
                <i class="fas fa-cog"></i> Account Settings
            </a>
        </li>
    </ul>
</div>
