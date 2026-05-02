<div id="sidebar" class="col-md-3 col-lg-2 co">
     <ul class="nav">
         <li class="nav-item {{ request()->routeIs('studentDashboard') || request()->is('student-dashboard') ? 'active' : '' }}">
             <a href="{{ url('/student-dashboard') }}" class="nav-link">
                 <i class="fas fa-th-large"></i> Dashboard
             </a>
         </li>
         <li class="nav-item {{ request()->routeIs('courseEnroll.*') ? 'active' : '' }}">
             <a href="{{ route('courseEnroll.index') }}" class="nav-link">
                 <i class="fas fa-book-reader"></i> My Course
             </a>
         </li>
         <li class="nav-item {{ request()->routeIs('student.subscription.*') ? 'active' : '' }}">
             <a href="{{ route('student.subscription.index') }}" class="nav-link">
                 <i class="fas fa-crown"></i> My Subscription
             </a>
         </li>
         <li class="nav-item {{ request()->routeIs('student.certificates.*') ? 'active' : '' }}">
             <a href="{{ route('student.certificates.index') }}" class="nav-link">
                 <i class="fas fa-award"></i> Certificates
             </a>
         </li>
         <li class="nav-item {{ request()->routeIs('student.assignment*') || request()->routeIs('assignment.*') ? 'active' : '' }}">
             <a href="{{ route('student.assignment') }}" class="nav-link">
                 <i class="fas fa-graduation-cap"></i> Assignments
             </a>
         </li>
         <li class="nav-item {{ request()->routeIs('student.installments') ? 'active' : '' }}">
             <a href="{{ route('student.installments') }}" class="nav-link">
                 <i class="fas fa-calendar-alt"></i> Payment Plans
             </a>
         </li>
         <li class="nav-item {{ request()->routeIs('student.profile*') ? 'active' : '' }}">
             <a href="{{ route('student.profile') }}" class="nav-link">
                 <i class="fas fa-user"></i> Profile
             </a>
         </li>
         <li class="nav-item {{ request()->routeIs('student.settings.*') || request()->is('student-settings') ? 'active' : '' }}">
             <a href="{{ route('student.settings.index') }}" class="nav-link">
                 <i class="fas fa-cog"></i> Settings
             </a>
         </li>
     </ul>
 </div>
