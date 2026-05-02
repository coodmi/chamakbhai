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
            <div id="sidebar" class="col-md-3 col-lg-2 co">
                <a href="javascript:void(0)" class="closebtn" onclick="closeNav()">&times;</a>
                <ul class="nav">
                    <li class="nav-item active"><a href="{{ url('/student-dashboard') }}" class="nav-link"><i class="fas fa-th-large"></i> Dashboard</a></li>
                    <li class="nav-item"><a href="{{ route('courseEnroll.index') }}" class="nav-link"><i class="fas fa-book-reader"></i> My Course</a></li>
                    <li class="nav-item"><a href="{{ route('student.course.certificate') }}" class="nav-link"><i class="fas fa-award"></i> Certificates</a></li>
                    <li class="nav-item"><a href="#" class="nav-link"><i class="fas fa-money-check-alt"></i> Payment</a></li>
                    <li class="nav-item"><a href="{{ route('student.profile') }}" class="nav-link"><i class="fas fa-graduation-cap"></i> Profile</a></li>
                    <li class="nav-item"><a href="#" class="nav-link"><i class="fas fa-cog"></i> Setting</a></li>
                </ul>
            </div>

            <!-- Right Content -->

            <div class="col-md-9 col-lg-10 single-modules">
                <div class="row">
                    <div class="col-md-12">
                        <div class="title">
                            <button>Module 01</button>
                            <h2>Introduction to the Time Management</h2>
                        </div>
                    </div>
                </div>
                <div class="row">
                    <div class="col-md-8">
                        <div class="card exam-cards">

                            <div class="overflow-wrapper">
                                <div class="exam-button">
                                <button>
                                    <svg xmlns="http://www.w3.org/2000/svg" width="20" height="21" viewBox="0 0 20 21" fill="none">
                                        <g clip-path="url(#clip0_1316_583)">
                                            <path d="M12.5 0.5H10.8333V2.16667H9.16667V0.5H7.5V2.16667H5.83333V0.5H4.16667V2.16667H2.5V0.5H0.833333V2.16667H0V18C0 19.3783 1.12167 20.5 2.5 20.5H10.8333C12.2117 20.5 13.3333 19.3783 13.3333 18V2.16667H12.5V0.5ZM11.6667 18C11.6667 18.46 11.2925 18.8333 10.8333 18.8333H2.5C2.04083 18.8333 1.66667 18.46 1.66667 18V3.83333H11.6667V18ZM10 8H3.33333V6.33333H10V8ZM10 11.3333H3.33333V9.66667H10V11.3333ZM7.5 14.6667H3.33333V13H7.5V14.6667ZM17.5 0.5C16.1217 0.5 15 1.62167 15 3V17.9283L17.5 20.4283L20 17.9283V3C20 1.62167 18.8783 0.5 17.5 0.5ZM18.3333 17.2383L17.5 18.0717L16.6667 17.2383V3C16.6667 2.54 17.0408 2.16667 17.5 2.16667C17.9592 2.16667 18.3333 2.54 18.3333 3V17.2383Z" fill="white" />
                                        </g>
                                        <defs>
                                            <clipPath id="clip0_1316_583">
                                                <rect width="20" height="20" fill="white" transform="translate(0 0.5)" />
                                            </clipPath>
                                        </defs>
                                    </svg>
                                    <span>Participate in the exam</span>
                                </button>
                                </div>
                                <video width="100%" controls muted>

                                    <source src="{{ asset('frontend/assets/images/video.mp4') }}" type="video/mp4">
                                    <source src="{{ asset('frontend/assets/images/video.ogg') }}" type="video/ogg">
                                    Your browser does not support HTML video.
                                </video>
                            </div>
                            <div class="content">
                                <div class="download-buttons">
                                    <button><i class="fa-solid fa-download"></i> Download Resources</button>
                                    <button><i class="fa-solid fa-download"></i> Studyplan</button>
                                </div>
                                <p>This course is designed to help you take control of your time and achieve your personal and professional goals. Whether you're a student, working professional, or entrepreneur, this course will equip you with proven strategies to manage your time effectively, eliminate procrastination, and maximize productivity.</p>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <ul class="module-list">
                            <li class="active">

                                <h3>
                                    <i class="fa-solid fa-circle-play"></i>
                                    <span>Welcome to the Introduction to the Time Management</span>
                                </h3>
                                <p>
                                    <i class="fa-regular fa-clock"></i>
                                    <span>45 min</span>
                                </p>
                            </li>
                            <li>

                                <h3>
                                    <i class="fa-solid fa-circle-play"></i>
                                    <span>Welcome to the Introduction to the Time Management</span>
                                </h3>
                                <p>
                                    <i class="fa-regular fa-clock"></i>
                                    <span>45 min</span>
                                </p>
                            </li>
                            <li>

                                <h3>
                                    <i class="fa-solid fa-circle-play"></i>
                                    <span>Welcome to the Introduction to the Time Management</span>
                                </h3>
                                <p>
                                    <i class="fa-regular fa-clock"></i>
                                    <span>45 min</span>
                                </p>
                            </li>
                            <li>

                                <h3>
                                    <i class="fa-solid fa-circle-play"></i>
                                    <span>Welcome to the Introduction to the Time Management</span>
                                </h3>
                                <p>
                                    <i class="fa-regular fa-clock"></i>
                                    <span>45 min</span>
                                </p>
                            </li>
                            <li>

                                <h3>
                                    <i class="fa-solid fa-circle-play"></i>
                                    <span>Welcome to the Introduction to the Time Management</span>
                                </h3>
                                <p>
                                    <i class="fa-regular fa-clock"></i>
                                    <span>45 min</span>
                                </p>
                            </li>
                            <li>

                                <h3>
                                    <i class="fa-solid fa-circle-play"></i>
                                    <span>Welcome to the Introduction to the Time Management</span>
                                </h3>
                                <p>
                                    <i class="fa-regular fa-clock"></i>
                                    <span>45 min</span>
                                </p>
                            </li>
                            <li>

                                <h3>
                                    <i class="fa-solid fa-circle-play"></i>
                                    <span>Welcome to the Introduction to the Time Management</span>
                                </h3>
                                <p>
                                    <i class="fa-regular fa-clock"></i>
                                    <span>45 min</span>
                                </p>
                            </li>
                            <li>

                                <h3>
                                    <i class="fa-solid fa-circle-play"></i>
                                    <span>Welcome to the Introduction to the Time Management</span>
                                </h3>
                                <p>
                                    <i class="fa-regular fa-clock"></i>
                                    <span>45 min</span>
                                </p>
                            </li>
                            <li>

                                <h3>
                                    <i class="fa-solid fa-circle-play"></i>
                                    <span>Welcome to the Introduction to the Time Management</span>
                                </h3>
                                <p>
                                    <i class="fa-regular fa-clock"></i>
                                    <span>45 min</span>
                                </p>
                            </li>
                            <li>

                                <h3>
                                    <i class="fa-solid fa-circle-play"></i>
                                    <span>Welcome to the Introduction to the Time Management</span>
                                </h3>
                                <p>
                                    <i class="fa-regular fa-clock"></i>
                                    <span>45 min</span>
                                </p>
                            </li>
                            <li>

                                <h3>
                                    <i class="fa-solid fa-circle-play"></i>
                                    <span>Welcome to the Introduction to the Time Management</span>
                                </h3>
                                <p>
                                    <i class="fa-regular fa-clock"></i>
                                    <span>45 min</span>
                                </p>
                            </li>
                            <li>

                                <h3>
                                    <i class="fa-solid fa-circle-play"></i>
                                    <span>Welcome to the Introduction to the Time Management</span>
                                </h3>
                                <p>
                                    <i class="fa-regular fa-clock"></i>
                                    <span>45 min</span>
                                </p>
                            </li>
                        </ul>
                    </div>
                </div>
            </div>

        </div>
    </div>
</div>




@push('script')


@endpush
@endsection
