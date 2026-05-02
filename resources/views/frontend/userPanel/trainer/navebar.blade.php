<div id="sidebar" class="col-md-3 col-lg-2 co">
     <a href="javascript:void(0)" class="closebtn" onclick="closeNav()">&times;</a>
     <ul class="nav">
         <li class="nav-item active"><a href="{{ url('/trainer-dashboard') }}" class="nav-link"><i class="fas fa-th-large"></i> Dashboard</a></li>
         <li class="nav-item"><a href="{{ route('trainer.course.create') }}" class="nav-link"><i class="fas fa-book-reader"></i> Create Lesson</a></li>
         <li class="nav-item"><a href="{{ route('trainer.lesson.index') }}" class="nav-link"><i class="fas fa-book-reader"></i> Lesson list</a></li>
         
         <li class="nav-item"><a href="#" class="nav-link"><i class="fas fa-graduation-cap"></i> Assignments</a></li>
         <li class="nav-item"><a href="#" class="nav-link"><i class="fas fa-graduation-cap"></i> Profile Settings</a></li>
         <li class="nav-item"><a href="#" class="nav-link"><i class="fas fa-cog"></i> Password</a></li>
     </ul>
 </div>