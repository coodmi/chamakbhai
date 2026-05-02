<aside class="main-sidebar sidebar-dark-primary elevation-4">
    <!-- Sidebar -->
    <div class="sidebar">
        <!-- Sidebar user panel (optional) -->
        <div class="user-panel mt-3 pb-3 mb-3 d-flex">
            <div class="info">
                <a href="#"
                    class="d-block">{{ auth()->check() ? auth()->guard('web')->user()->name : 'Please Login First!' }}</a>
            </div>
        </div>

        <!-- Sidebar Menu -->
        <nav class="mt-2">
            <ul class="nav nav-treeview nav-pills nav-sidebar flex-column" data-widget="treeview" role="menu"
                data-accordion="false">
                
                <!-- DASHBOARD -->
                <li class="nav-item">
                    <a href="{{ route('home') }}" class="nav-link">
                        <i class="nav-icon fas fa-tachometer-alt"></i>
                        <p>Dashboard</p>
                    </a>
                </li>

                <!-- DIVIDER -->
                <li class="nav-header">USER MANAGEMENT</li>

                <li class="nav-item has-treeview">
                    <a href="#" class="nav-link">
                        <i class="nav-icon fas fa-users"></i>
                        <p>Users <i class="fas fa-angle-left right"></i></p>
                    </a>
                    <ul class="nav nav-treeview">
                        <li class="nav-item">
                            <a href="{{ route('admin.trainer.index') }}" class="nav-link">
                                <i class="far fa-circle nav-icon"></i>
                                <p>Teachers</p>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a href="{{ route('admin.student.index') }}" class="nav-link">
                                <i class="far fa-circle nav-icon"></i>
                                <p>Students</p>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a href="{{ route('admin.recruiter.index') }}" class="nav-link">
                                <i class="far fa-circle nav-icon"></i>
                                <p>Recruiters</p>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a href="{{ route('admin.jobSeeker.index') }}" class="nav-link">
                                <i class="far fa-circle nav-icon"></i>
                                <p>Job Seekers</p>
                            </a>
                        </li>
                    </ul>
                </li>

                <li class="nav-item">
                    <a href="{{ route('admin.campus-ambassador.index') }}" class="nav-link">
                        <i class="nav-icon fas fa-graduation-cap"></i>
                        <p>Campus Ambassadors</p>
                    </a>
                </li>

                <li class="nav-item">
                    <a href="{{ route('admin.instructor.index') }}" class="nav-link">
                        <i class="nav-icon fas fa-chalkboard-teacher"></i>
                        <p>Instructor Applications</p>
                    </a>
                </li>

                <!-- DIVIDER -->
                <li class="nav-header">COURSE MANAGEMENT</li>

                <li class="nav-item has-treeview">
                    <a href="#" class="nav-link">
                        <i class="nav-icon fa fa-file"></i>
                        <p>Courses <i class="fas fa-angle-left right"></i></p>
                    </a>
                    <ul class="nav nav-treeview">
                        <li class="nav-item">
                            <a href="{{ route('admin.course.index') }}" class="nav-link">
                                <i class="far fa-circle nav-icon"></i>
                                <p>All Courses</p>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a href="{{ route('admin.course.create') }}" class="nav-link">
                                <i class="far fa-circle nav-icon"></i>
                                <p>Create Course</p>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a href="{{ route('admin.course.wizard.start') }}" class="nav-link">
                                <i class="fas fa-magic nav-icon"></i>
                                <p>Course Wizard</p>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a href="{{ route('admin.category.index') }}" class="nav-link">
                                <i class="far fa-circle nav-icon"></i>
                                <p>Categories</p>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a href="{{ route('admin.course.batch.courses') }}" class="nav-link">
                                <i class="far fa-circle nav-icon"></i>
                                <p>Batch Management</p>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a href="{{ route('admin.course.faq.create') }}" class="nav-link">
                                <i class="far fa-circle nav-icon"></i>
                                <p>Course FAQ</p>
                            </a>
                        </li>
                    </ul>
                </li>

                <li class="nav-item has-treeview">
                    <a href="#" class="nav-link">
                        <i class="nav-icon fas fa-list-ol"></i>
                        <p>Lessons <i class="fas fa-angle-left right"></i></p>
                    </a>
                    <ul class="nav nav-treeview">
                        <li class="nav-item">
                            <a href="{{ route('admin.lesson.index') }}" class="nav-link">
                                <i class="far fa-circle nav-icon"></i>
                                <p>All Lessons</p>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a href="{{ route('admin.lesson.create') }}" class="nav-link">
                                <i class="far fa-circle nav-icon"></i>
                                <p>Create Lesson</p>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a href="{{ route('admin.lesson.topic.index') }}" class="nav-link">
                                <i class="far fa-circle nav-icon"></i>
                                <p>Lesson Topics</p>
                            </a>
                        </li>
                    </ul>
                </li>

                <li class="nav-item has-treeview">
                    <a href="#" class="nav-link">
                        <i class="nav-icon fas fa-question-circle"></i>
                        <p>Quizzes <i class="fas fa-angle-left right"></i></p>
                    </a>
                    <ul class="nav nav-treeview">
                        <li class="nav-item">
                            <a href="{{ route('admin.quiz.index') }}" class="nav-link">
                                <i class="far fa-circle nav-icon"></i>
                                <p>All Quizzes</p>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a href="{{ route('admin.quiz.create') }}" class="nav-link">
                                <i class="far fa-circle nav-icon"></i>
                                <p>Create Quiz</p>
                            </a>
                        </li>
                    </ul>
                </li>

                <li class="nav-item has-treeview">
                    <a href="#" class="nav-link">
                        <i class="nav-icon fas fa-certificate"></i>
                        <p>Certificates <i class="fas fa-angle-left right"></i></p>
                    </a>
                    <ul class="nav nav-treeview">
                        <li class="nav-item">
                            <a href="{{ route('admin.course.certificate.dashboard') }}" class="nav-link">
                                <i class="far fa-circle nav-icon"></i>
                                <p>Dashboard</p>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a href="{{ route('admin.course.certificate') }}" class="nav-link">
                                <i class="far fa-circle nav-icon"></i>
                                <p>All Certificates</p>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a href="{{ route('admin.course.certificate.analytics') }}" class="nav-link">
                                <i class="far fa-circle nav-icon"></i>
                                <p>Analytics</p>
                            </a>
                        </li>
                    </ul>
                </li>

                <!-- DIVIDER -->
                <li class="nav-header">SALES</li>

                <li class="nav-item has-treeview">
                    <a href="#" class="nav-link">
                        <i class="fa fa-shopping-cart nav-icon"></i>
                        <p>Orders <i class="fas fa-angle-left right"></i></p>
                    </a>
                    <ul class="nav nav-treeview">
                        <li class="nav-item">
                            <a href="{{ route('admin.orders.index') }}" class="nav-link">
                                <i class="far fa-circle nav-icon"></i>
                                <p>All Orders</p>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a href="{{ route('admin.orders.full-payments') }}" class="nav-link">
                                <i class="far fa-circle nav-icon"></i>
                                <p>Full Payments</p>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a href="{{ route('admin.orders.installments') }}" class="nav-link">
                                <i class="far fa-circle nav-icon"></i>
                                <p>Installments</p>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a href="{{ route('admin.course.buy') }}" class="nav-link">
                                <i class="far fa-circle nav-icon"></i>
                                <p>Buy Course</p>
                            </a>
                        </li>
                    </ul>
                </li>

                <li class="nav-item has-treeview">
                    <a href="#" class="nav-link">
                        <i class="fas fa-tags nav-icon"></i>
                        <p>Coupons <i class="fas fa-angle-left right"></i></p>
                    </a>
                    <ul class="nav nav-treeview">
                        <li class="nav-item">
                            <a href="{{ route('admin.coupons.index') }}" class="nav-link">
                                <i class="far fa-circle nav-icon"></i>
                                <p>All Coupons</p>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a href="{{ route('admin.coupons.create') }}" class="nav-link">
                                <i class="far fa-circle nav-icon"></i>
                                <p>Create Coupon</p>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a href="{{ route('admin.coupons.analytics') }}" class="nav-link">
                                <i class="far fa-circle nav-icon"></i>
                                <p>Analytics</p>
                            </a>
                        </li>
                    </ul>
                </li>

                <li class="nav-item has-treeview">
                    <a href="#" class="nav-link">
                        <i class="fas fa-crown nav-icon"></i>
                        <p>Subscriptions <i class="fas fa-angle-left right"></i></p>
                    </a>
                    <ul class="nav nav-treeview">
                        <li class="nav-item">
                            <a href="{{ route('admin.subscription-plans.index') }}" class="nav-link">
                                <i class="far fa-circle nav-icon"></i>
                                <p>Plans</p>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a href="{{ route('admin.subscriptions.index') }}" class="nav-link">
                                <i class="far fa-circle nav-icon"></i>
                                <p>Active Subscriptions</p>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a href="{{ route('admin.subscriptions.expiring-soon') }}" class="nav-link">
                                <i class="far fa-circle nav-icon"></i>
                                <p>Expiring Soon</p>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a href="{{ route('admin.subscriptions.analytics') }}" class="nav-link">
                                <i class="far fa-circle nav-icon"></i>
                                <p>Analytics</p>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a href="{{ route('admin.course-bundles.index') }}" class="nav-link">
                                <i class="far fa-circle nav-icon"></i>
                                <p>Course Bundles</p>
                            </a>
                        </li>
                    </ul>
                </li>

                <li class="nav-item has-treeview">
                    <a href="#" class="nav-link">
                        <i class="fas fa-calendar-alt nav-icon"></i>
                        <p>Installments <i class="fas fa-angle-left right"></i></p>
                    </a>
                    <ul class="nav nav-treeview">
                        <li class="nav-item">
                            <a href="{{ route('admin.installments.dashboard') }}" class="nav-link">
                                <i class="far fa-circle nav-icon"></i>
                                <p>Dashboard</p>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a href="{{ route('admin.installments.index') }}" class="nav-link">
                                <i class="far fa-circle nav-icon"></i>
                                <p>All Plans</p>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a href="{{ route('admin.installments.create') }}" class="nav-link">
                                <i class="far fa-circle nav-icon"></i>
                                <p>Create Plan</p>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a href="{{ route('admin.installments.payments') }}" class="nav-link">
                                <i class="far fa-circle nav-icon"></i>
                                <p>All Payments</p>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a href="{{ route('admin.installments.upcoming') }}" class="nav-link">
                                <i class="far fa-circle nav-icon"></i>
                                <p>Upcoming</p>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a href="{{ route('admin.installments.overdue') }}" class="nav-link">
                                <i class="far fa-circle nav-icon"></i>
                                <p>Overdue</p>
                            </a>
                        </li>
                    </ul>
                </li>

                <!-- DIVIDER -->
                <li class="nav-header">JOB PLACEMENT</li>

                <li class="nav-item">
                    <a href="{{ route('admin.job.index') }}" class="nav-link">
                        <i class="fa fa-briefcase nav-icon"></i>
                        <p>Jobs</p>
                    </a>
                </li>
                
                <li class="nav-item">
                    <a href="{{ route('admin.job.dream.form') }}" class="nav-link">
                        <i class="fas fa-star nav-icon"></i>
                        <p>Dream Jobs</p>
                    </a>
                </li>
                
                <li class="nav-item">
                    <a href="{{ route('admin.skill.index') }}" class="nav-link">
                        <i class="fa fa-lightbulb nav-icon"></i>
                        <p>Skills</p>
                    </a>
                </li>

                <!-- DIVIDER -->
                <li class="nav-header">MARKETING & CONTENT</li>

                <li class="nav-item has-treeview">
                    <a href="#" class="nav-link">
                        <i class="nav-icon fas fa-bullhorn"></i>
                        <p>Marketing <i class="fas fa-angle-left right"></i></p>
                    </a>
                    <ul class="nav nav-treeview">
                        <li class="nav-item">
                            <a href="{{ route('admin.landing-pages.index') }}" class="nav-link">
                                <i class="far fa-circle nav-icon"></i>
                                <p>Landing Pages</p>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a href="{{ route('admin.landing-leads.index') }}" class="nav-link">
                                <i class="far fa-circle nav-icon"></i>
                                <p>Leads</p>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a href="{{ route('admin.popups.index') }}" class="nav-link">
                                <i class="far fa-circle nav-icon"></i>
                                <p>Popups</p>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a href="{{ route('admin.popups.create') }}" class="nav-link">
                                <i class="far fa-circle nav-icon"></i>
                                <p>Create Popup</p>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a href="{{ route('admin.promotional-timer.index') }}" class="nav-link">
                                <i class="far fa-circle nav-icon"></i>
                                <p>Promotional Timer</p>
                            </a>
                        </li>
                    </ul>
                </li>

                <li class="nav-item has-treeview">
                    <a href="#" class="nav-link">
                        <i class="nav-icon fas fa-star"></i>
                        <p>Testimonials <i class="fas fa-angle-left right"></i></p>
                    </a>
                    <ul class="nav nav-treeview">
                        <li class="nav-item">
                            <a href="{{ route('admin.testimonial.index') }}" class="nav-link">
                                <i class="far fa-circle nav-icon"></i>
                                <p>All Testimonials</p>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a href="{{ route('admin.success-stories.index') }}" class="nav-link">
                                <i class="far fa-circle nav-icon"></i>
                                <p>Success Stories</p>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a href="{{ route('admin.review.create') }}" class="nav-link">
                                <i class="far fa-circle nav-icon"></i>
                                <p>Reviews</p>
                            </a>
                        </li>
                    </ul>
                </li>

                <li class="nav-item">
                    <a href="{{ route('admin.homepage-content.index') }}" class="nav-link">
                        <i class="fas fa-home nav-icon"></i>
                        <p>Homepage Content</p>
                    </a>
                </li>

                <li class="nav-item">
                    <a href="{{ route('admin.solution.index') }}" class="nav-link">
                        <i class="fab fa-yelp nav-icon"></i>
                        <p>Solutions</p>
                    </a>
                </li>

                <li class="nav-item">
                    <a href="{{ route('admin.whatyouget.index') }}" class="nav-link">
                        <i class="fas fa-gift nav-icon"></i>
                        <p>What You Get</p>
                    </a>
                </li>

                <li class="nav-item">
                    <a href="{{ route('admin.need.index') }}" class="nav-link">
                        <i class="fas fa-hand-point-up nav-icon"></i>
                        <p>Need Something</p>
                    </a>
                </li>

                <li class="nav-item">
                    <a href="{{ route('admin.partner.index') }}" class="nav-link">
                        <i class="fas fa-handshake nav-icon"></i>
                        <p>Partners</p>
                    </a>
                </li>

                <!-- DIVIDER -->
                <li class="nav-header">SYSTEM SETTINGS</li>

                <li class="nav-item has-treeview">
                    <a href="#" class="nav-link">
                        <i class="nav-icon fas fa-cog"></i>
                        <p>Website Settings <i class="fas fa-angle-left right"></i></p>
                    </a>
                    <ul class="nav nav-treeview">
                        <li class="nav-item">
                            <a href="{{ route('admin.slider.index') }}" class="nav-link">
                                <i class="far fa-circle nav-icon"></i>
                                <p>Slider</p>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a href="{{ route('admin.logo.change') }}" class="nav-link">
                                <i class="far fa-circle nav-icon"></i>
                                <p>Logo</p>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a href="{{ route('admin.footer.index') }}" class="nav-link">
                                <i class="far fa-circle nav-icon"></i>
                                <p>Footer</p>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a href="{{ route('admin.department.index') }}" class="nav-link">
                                <i class="far fa-circle nav-icon"></i>
                                <p>Departments</p>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a href="{{ route('admin.salary.index') }}" class="nav-link">
                                <i class="far fa-circle nav-icon"></i>
                                <p>Salary Ranges</p>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a href="{{ route('admin.companyType.index') }}" class="nav-link">
                                <i class="far fa-circle nav-icon"></i>
                                <p>Company Types</p>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a href="{{ route('admin.role.index') }}" class="nav-link">
                                <i class="far fa-circle nav-icon"></i>
                                <p>Role Categories</p>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a href="{{ route('admin.guaranteed.create') }}" class="nav-link">
                                <i class="far fa-circle nav-icon"></i>
                                <p>Guarantees</p>
                            </a>
                        </li>
                    </ul>
                </li>

                <li class="nav-item has-treeview">
                    <a href="#" class="nav-link">
                        <i class="nav-icon fas fa-file-alt"></i>
                        <p>Legal Pages <i class="fas fa-angle-left right"></i></p>
                    </a>
                    <ul class="nav nav-treeview">
                        <li class="nav-item">
                            <a href="{{ route('admin.terms.conditions') }}" class="nav-link">
                                <i class="far fa-circle nav-icon"></i>
                                <p>Terms & Conditions</p>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a href="{{ route('admin.privacy.policy') }}" class="nav-link">
                                <i class="far fa-circle nav-icon"></i>
                                <p>Privacy Policy</p>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a href="{{ route('admin.refund.policy') }}" class="nav-link">
                                <i class="far fa-circle nav-icon"></i>
                                <p>Refund Policy</p>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a href="{{ route('admin.about.us') }}" class="nav-link">
                                <i class="far fa-circle nav-icon"></i>
                                <p>About Us</p>
                            </a>
                        </li>
                    </ul>
                </li>

                <li class="nav-item">
                    <a href="{{ route('admin.settings.index') }}" class="nav-link">
                        <i class="nav-icon fas fa-cogs"></i>
                        <p>System Settings</p>
                    </a>
                </li>

                <li class="nav-item">
                    <a href="{{ route('admin.smtp-settings.index') }}" class="nav-link">
                        <i class="nav-icon far fa-envelope"></i>
                        <p>SMTP Settings</p>
                    </a>
                </li>

                <li class="nav-item">
                    <a href="{{ route('admin.analytics.index') }}" class="nav-link">
                        <i class="nav-icon fas fa-chart-line"></i>
                        <p>Analytics Settings</p>
                    </a>
                </li>

                <!-- DIVIDER -->
                <li class="nav-header">ACCOUNT</li>

                <li class="nav-item">
                    <a href="{{ route('admin.password.change') }}" class="nav-link">
                        <i class="nav-icon fas fa-lock"></i>
                        <p>Change Password</p>
                    </a>
                </li>
            </ul>
        </nav>
        <!-- /.sidebar-menu -->
    </div>
    <!-- /.sidebar -->
</aside>
