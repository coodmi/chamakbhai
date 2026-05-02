<?php

namespace App\Http\Controllers\Frontend;

use App\Constants\Constants;
use App\Http\Controllers\Controller;
use App\Models\About;
use App\Models\Partner;
use App\Models\Slider;
use App\Models\Need;
use App\Models\Course;
use App\Models\Testimonial;
use App\Models\Skill;
use App\Models\Job\Salary;
use App\Models\Job\Department;
use App\Models\Job\Job;
use App\Models\Job\CompanyType;
use App\Models\Job\RoleCategory;
use App\Models\Lesson;
use App\Models\Solution;
use App\Models\JobSeeker;
use App\Models\PrivacyPolicy;
use App\Models\RefundPolicy;
use App\Models\Resume;
use App\Models\TermsOfCondition;
use Illuminate\Support\Facades\Notification;
use App\Models\Subscribers;
use App\Notifications\ThankYouForSubscribing;
use Illuminate\Http\Request;
use App\Models\WhatYouGetCourse;
use App\Models\StudentCourses;
use App\Models\Assignment;
use App\Models\AssignmentAnswer;
use App\Models\Trainer;
use App\Models\CourseTrainer;
use App\Models\AppliedJob;
use App\Models\Certificate;
use App\Models\Contact;
use App\Models\Faq;
use App\Models\Review;
use App\Models\Student;
use App\Services\HomePageService;
use App\Services\SubscriptionService;

class FrontendController extends Controller
{
    public function index(HomePageService $homePageService)
    {
        $data = [
            'sliders' => $homePageService->sldiers(),
            'partners' => $homePageService->partners(),
            'needs' => $homePageService->needs(),
            'solutions' => $homePageService->solutions(),
            'recentJobs' => $homePageService->recentJobs(),
            'courses' => $homePageService->courses(),
            'testimonials' => $homePageService->testimonials(),
            'talents' => $homePageService->talents(),
            'whatyougets' => $homePageService->whatyouget(),
            'dreamjob' => $homePageService->dreamJob(),
            'jobSeekers' => $homePageService->candidates(),
            'guranteed' => $homePageService->guranteed(),
            // New data for redesigned home page
            'featuredInstructors' => $homePageService->featuredInstructors(),
            'statistics' => $homePageService->enhancedStatistics(),
            'enhancedTestimonials' => $homePageService->enhancedTestimonials(),
            'whyChooseUsFeatures' => $homePageService->whyChooseUsFeatures()
        ];



        return view('frontend.home.index', compact('data'));
    }

    public function jobs()
    {
        $departments = Department::where('is_active', Constants::ISACTIVE)
                                    ->withCount('jobs')
                                    ->take(3)
                                    ->get();
        $companyTypes = CompanyType::where('is_active', Constants::ISACTIVE)
                                    ->take(3)
                                    ->get();
        $salaries = Salary::where('is_active', Constants::ISACTIVE)
                                ->withCount('jobs')
                                ->take(3)
                                ->get();
        $roleCategories = RoleCategory::where('is_active', Constants::ISACTIVE)
                                        ->take(3)
                                        ->get();
        $jobs = Job::where('is_active', Constants::ISACTIVE)
                    ->latest()
                    ->paginate(3);

        return view('frontend.job.job', compact('departments','companyTypes','salaries','roleCategories','companyTypes','jobs'));
    }

    public function jobDetails(Job $job)
    {
        $similarJobs = Job::where('role_id',$job->role_id)
                            ->take(4)
                            ->get();
        return view('frontend.job.details', compact('job','similarJobs'));
    }

    public function recordedCourse()
    {
        $recorded_course = Course::with(['category', 'activeBatch'])
                                    ->where('type', 'recorded')
                                    ->where('is_active', Constants::ISACTIVE)
                                    ->get();
        $categories = \App\Models\Category::where('is_active', true)->orderBy('name')->get();
        return view('frontend.course.recorded', compact('recorded_course', 'categories'));
    }

    public function liveCourse()
    {
        $live_course = Course::with(['category', 'activeBatch'])
                                    ->where('type', 'live')
                                    ->where('is_active', Constants::ISACTIVE)
                                    ->get();
        $categories = \App\Models\Category::where('is_active', true)->orderBy('name')->get();
        return view('frontend.course.live', compact('live_course', 'categories'));
    }

    public function courseDetails(Course $course)
    {
        $lessons = Lesson::with(['course', 'topics', 'quiz' => function($query) {
            $query->where('is_active', true);
        }])
        ->where('course_id', $course->id)
        ->orderBy('module_number', 'asc')
        ->where('is_active', Constants::ISACTIVE)
        ->get();

        // Get lessons grouped by modules with titles (with quiz data)
        $modulesWithLessons = $course->getLessonsGroupedByModulesWithTitles();

        $whatYouGets = WhatYouGetCourse::where('course_id',$course->id)->get();
        $faqs = Faq::with('course')->where('course_id', $course->id)->orderBy('id', 'desc')->get();
        $reviews = Review::where('course_id', $course->id)->get();
        $averageRating = number_format(Review::where('course_id', $course->id)->avg('rating') ?? 0, 1);

        // Load course projects and support trainers
        $courseProjects = $course->projects;
        $supportTrainers = $course->support_trainers;

        // Load active batch information with enrollment count
        $course->load(['activeBatch.studentCourses']);

        session()->put('previous', url()->full());
        $purchaseStudent = StudentCourses::where('student_id', auth()->guard('student')->user()?->id)->where('course_id', $course->id)->first();
        return view('frontend.course.details', compact('purchaseStudent','course','lessons','modulesWithLessons','whatYouGets', 'faqs', 'reviews', 'averageRating', 'courseProjects', 'supportTrainers'));

    }



    // Student Panel
    public function studentLogin()
    {
        return view('frontend.auth.student.login');
    }

    public function studentSignup()
    {
        return view('frontend.auth.student.signup');
    }
    
    public function forgotPassword()
    {
        return view('auth.studentForgotPassword');
    }
    
    public function setPasswordForm()
    {
        return view('frontend.auth.student.studentResetPassword');
    }
    
    public function studentCheck(Request $request)
    {
        $studentExsist = Student::where('email', $request->email)->first();
        
        if($studentExsist){
            session()->put('studentId', $studentExsist->id);
            return redirect('/student/set-password-form');
        }else{
            return redirect()->back()->with('error', 'This provided email do not match out system.');
        }
    }
    
    public function resetPassword(Request $request)
    {
        $request->validate([
            'password' => [
                'required',
                'string',
                'min:8',
                'regex:/[0-9]/', // Ensure at least one number is included
                'confirmed', // Ensure the retype password matches the original password
            ],
            'password_confirmation' => [
                'required',
                'string',
                'min:8',
                'regex:/[0-9]/', // Ensure at least one number is included
            ],
        ], [
            'password.required' => 'The password is required.',
            'password.string' => 'The password must be a valid string.',
            'password.min' => 'The password must be at least 8 characters long.',
            'password.regex' => 'The password must include at least one number.',
            'password.confirmed' => 'The password confirmation does not match.',
        
            'password_confirmation.required' => 'Please confirm your password.',
            'password_confirmation.string' => 'The password confirmation must be a valid string.',
            'password_confirmation.min' => 'The password confirmation must be at least 8 characters long.',
            'password_confirmation.regex' => 'The password confirmation must include at least one number.',
        ]);


        $student = Student::where('id',session()->get('studentId'))->first();
        

        //dd($student);
        if($student){
            $student->password = bcrypt($request->password);
            $student->save();
            return redirect('/student-login')->with('success', 'Your password has been updated successfully. You can now log in.');
        }else{
            return redirect()->back()->with('error', 'Invalid account.');
        }
    }

    public function studentDashboard(HomePageService $homePageService, SubscriptionService $subscriptionService)
    {
        $student = auth()->user(); // This is already a Student model from the student guard
        $student_id = $student->id;
        $enroll_count = StudentCourses::whereIn('course_id', function ($query) use ($student_id) {
            $query->select('id')
                ->from('courses')
                ->where('student_id', $student_id);
        })->count();

        $assignment_count = Assignment::whereIn('course_id', function ($query) use ($student_id) {
            $query->select('course_id')
                ->from('student_courses')
                ->where('student_id', $student_id);
        })->count();

        $assignmentAns_count = AssignmentAnswer::whereIn('assignment_id', function ($query) use ($student_id) {
        $query->select('id')
                ->from('assignments')
                ->whereIn('course_id', function ($subQuery) use ($student_id) {
                    $subQuery->select('course_id')
                            ->from('student_courses')
                            ->where('student_id', $student_id);
                });
        })->count();

        $instructor_count = Trainer::where('is_active', 1)->count();
        // Get subscription status
        $subscriptionStatus = $subscriptionService->getSubscriptionStatus($student);

        $data = [
            'courses' => $homePageService->courses(),
            'buyCourses' => StudentCourses::with('course', 'student')
                            ->where('student_id', $student_id)
                            ->orderBy('id', 'desc')
                            ->get(),
            'certificate' => Certificate::where('student_id', $student_id)->get()
        ];

        // Get quiz dashboard data
        $courseController = app(\App\Http\Controllers\Student\CourseController::class);
        $quizDashboardData = $courseController->getQuizDashboardData($student->id);

        return view('frontend.userPanel.student.dashboard', compact('data','enroll_count','assignment_count','assignmentAns_count','instructor_count','subscriptionStatus','quizDashboardData','student'));
    }

    // Trainer Panel
    public function trainerLogin()
    {
        return view('frontend.auth.trainer.login');
    }

    public function trainerDashboard()
    {
        $trainer_id = auth()->guard('trainer')->user()->id;

        $trainer = CourseTrainer::with('course', 'trainer')->where('trainer_id',$trainer_id)->first();

        // Get trainer courses with detailed information for table display
        $trainer_courses = CourseTrainer::with([
            'course.lessons',
            'course.assignments',
            'course.studentCourses.student'
        ])->where('trainer_id', $trainer_id)->get();

        // Get all students from all trainer's courses
        $courseIds = $trainer_courses->pluck('course_id')->filter();
        $course_students = $courseIds->isNotEmpty() ? StudentCourses::whereIn('course_id', $courseIds)->get() : collect();

        // Get system settings for commission calculation
        $trainerCommissionPercentage = \App\Models\SystemSetting::get('trainer_commission_percentage', 30) / 100;
        $sslCommissionPercentage = \App\Models\SystemSetting::get('ssl_commission_percentage', 2.5) / 100;

        // Calculate total earnings (configurable % of total student payments after SSL commission)
        $totalStudentPayments = $course_students->sum('paid_amount');
        $totalAfterSslCommission = $totalStudentPayments * (1 - $sslCommissionPercentage);
        $total_earnings = $totalAfterSslCommission * $trainerCommissionPercentage;

        // Calculate overall totals for summary (before pagination)
        $earnings_totals = [
            'total_gross' => $totalStudentPayments,
            'total_ssl_commission' => $totalStudentPayments * $sslCommissionPercentage,
            'total_net_after_ssl' => $totalAfterSslCommission,
            'total_trainer_earnings' => $total_earnings,
            'total_students' => $course_students->count()
        ];

        // Get paginated student courses for the table (10 per page)
        $paginated_students = $courseIds->isNotEmpty() 
            ? StudentCourses::with(['student', 'course'])
                ->whereIn('course_id', $courseIds)
                ->orderBy('created_at', 'desc')
                ->paginate(10)
            : new \Illuminate\Pagination\LengthAwarePaginator([], 0, 10);

        // Prepare detailed earnings data for current page only
        $detailed_earnings = $paginated_students->map(function($studentCourse) use ($trainerCommissionPercentage, $sslCommissionPercentage) {
            $grossAmount = $studentCourse->paid_amount;
            $sslCommission = $grossAmount * $sslCommissionPercentage;
            $netAmountAfterSsl = $grossAmount - $sslCommission;
            $trainerEarning = $netAmountAfterSsl * $trainerCommissionPercentage;
            
            return [
                'student_name' => $studentCourse->student ? $studentCourse->student->name : 'N/A',
                'course_name' => $studentCourse->course ? $studentCourse->course->title : 'N/A',
                'gross_amount' => $grossAmount,
                'ssl_commission' => $sslCommission,
                'net_after_ssl' => $netAmountAfterSsl,
                'trainer_earning' => $trainerEarning,
                'payment_date' => $studentCourse->created_at ? $studentCourse->created_at->format('M d, Y') : 'N/A'
            ];
        });

        // Prepare course data for table display
        $courses_data = $trainer_courses->map(function($courseTrainer) {
            $course = $courseTrainer->course;
            $enrolled_students = $course ? $course->studentCourses->count() : 0;

            return [
                'id' => $course ? $course->id : null,
                'title' => $course ? $course->title : 'N/A',
                'batch_no' => $course ? $course->batch_no : 'N/A',
                'start_date' => $course && $course->start_date ? \Carbon\Carbon::parse($course->start_date)->format('M d, Y') : 'N/A',
                'schedule' => $course ? $course->schedule : 'N/A',
                'enrolled_students' => $enrolled_students,
                'status' => $course ? ($course->is_active ? 'Active' : 'Inactive') : 'N/A',
                'lessons_count' => $course && $course->lessons ? $course->lessons->count() : 0,
                'assignments_count' => $course && $course->assignments ? $course->assignments->count() : 0,
            ];
        });

        // Calculate summary statistics
        $stats = [
            'total_courses' => $trainer_courses->count(),
            'total_students' => $course_students->count(),
            'total_lessons' => $courses_data->sum('lessons_count'),
            'total_assignments' => $courses_data->sum('assignments_count'),
            'total_earnings' => $total_earnings,
        ];

        // Get the number of courses that the trainer has created
        //$course_count = Course::with('trainers')->whereIn('trainer_id', $trainer_id)->count();

        // Get the number of enrollments for the trainer's courses
        // $enroll_count = StudentCourses::whereIn('course_id', function ($query) use ($trainer_id) {
        //     $query->select('id')
        //         ->from('courses')
        //         ->where('trainer_id', $trainer_id);
        // })->count();

        // $lesson_count = Lesson::whereIn('course_id', function ($query) use ($trainer_id){
        //     $query->select('id')
        //     ->from('courses')
        //     ->where('trainer_id',$trainer_id);
        // })->count();
        // $assignment_count = Assignment::whereIn('course_id', function ($query) use ($trainer_id){
        //     $query->select('id')
        //     ->from('courses')
        //     ->where('trainer_id',$trainer_id);
        // })->count();

        return view('frontend.userPanel.trainer.dashboard', compact(
            'trainer_courses',
            'course_students',
            'courses_data',
            'stats',
            'total_earnings',
            'detailed_earnings',
            'earnings_totals',
            'paginated_students'
        ));
    }

    // Job Seeker Panel
    public function jobSeekerLogin()
    {
        return view('frontend.auth.job-seeker');
    }

    public function jobSeekerDashboard()
    {
        $jobSeeker = JobSeeker::where('id', auth()->id())->first();
        $resume = Resume::where('job_seeker_id',$jobSeeker->id)->first();
        $jobs_count = Job::where('is_active',1)->count();
        $applied_count = AppliedJob::where('job_seeker_id', $jobSeeker->id)->count();
        $failed_count = AppliedJob::where('job_seeker_id', $jobSeeker->id)
                                    ->where('is_eligible',0)
                                    ->count();

        return view('frontend.userPanel.jobSeeker.dashboard',compact('resume','jobs_count','applied_count','failed_count'));
    }

    // Recruiter Panel
    public function recruiterLogin()
    {
        return view('frontend.auth.recruiter');
    }

    public function recruiterDashboard()
    {
        $jobs_count = Job::where('is_active',1)->count();
        $candidates_count = JobSeeker::where('is_active',1)->count();
        return view('frontend.userPanel.recruiter.dashboard',compact('jobs_count','candidates_count'));
    }

    public function privacyPolicy()
    {
        $privacyPolicy = PrivacyPolicy::first();
        return view('frontend.pages.privacyPolicy', compact('privacyPolicy'));
    }

    public function termsCondition()
    {
        $termConditions = TermsOfCondition::first();
        return view('frontend.pages.termsCondition', compact('termConditions'));
    }

    public function refundPolicy()
    {
        $refundPolicy = RefundPolicy::first();
        return view('frontend.pages.refundPolicy', compact('refundPolicy'));
    }

    public function aboutUs()
    {
        $about = About::first();
        return view('frontend.pages.about-us', compact('about'));
    }

    public function studentCompleteProfile()
    {
        return view('frontend.auth.studentCompleteProfile');
    }

    public function trainerCompleteProfile()
    {
        return view('frontend.auth.trainerCompleteProfile');
    }

    public function jobSeekerCompleteProfile()
    {
        $skills = Skill::all();
        return view('frontend.auth.jobSeekerCompleteProfile', compact('skills'));
    }

    public function recruiterCompleteProfile()
    {
        return view('frontend.auth.recruiterCompleteProfile');
    }

    public function contactUs()
    {
        return view('frontend.pages.contact-us');
    }

    public function contactUsStore(Request $request)
    {
        $this->validate($request, [
            'first_name' => 'required|string',
            'last_name' => 'required|string',
            'email' => 'required|email',
            'phone' => 'required',
            'message' => 'required',
        ]);

        Contact::create([
            'first_name' => $request->first_name,
            'last_name' => $request->last_name,
            'email' => $request->email,
            'phone' => $request->phone,
            'message' => $request->message,
        ]);

        return redirect()->back()->with('success', 'Contact has been submitted');
    }

    public function jobSearch(Request $request)
    {
        $query = Job::where('is_active', Constants::ISACTIVE);

        if ($request->filled('designation')) {
            $query->where('title', 'LIKE', '%' . $request->designation . '%')
                ->orWhereHas('company', function ($q) use ($request) {
                    $q->where('title', 'LIKE', '%' . $request->designation . '%');
                });
        }

        if ($request->filled('experience')) {
            $query->where('experience', $request->experience);
        }

        if ($request->filled('location')) {
            $query->where('location', 'LIKE', '%' . $request->location . '%');
        }

        $jobs = $query->latest()->paginate(3);

        $departments = Department::where('is_active', Constants::ISACTIVE)
                                    ->withCount('jobs')
                                    ->take(3)
                                    ->get();
        $companyTypes = CompanyType::where('is_active', Constants::ISACTIVE)
                                    ->take(3)
                                    ->get();
        $salaries = Salary::where('is_active', Constants::ISACTIVE)
                                ->withCount('jobs')
                                ->take(3)
                                ->get();
        $roleCategories = RoleCategory::where('is_active', Constants::ISACTIVE)
                                        ->take(3)
                                        ->get();

        return view('frontend.job.job', compact('departments', 'companyTypes', 'salaries', 'roleCategories', 'jobs'));
    }

    public function jobFilter(Request $request)
    {
            $query = Job::where('is_active', Constants::ISACTIVE);

            if ($request->has('departments') && count($request->departments) > 0) {
                $query->whereIn('dept_id', $request->departments);
            }

            if ($request->has('salaries') && count($request->salaries) > 0) {
                $query->whereIn('salary_id', $request->salaries);
            }

            if ($request->has('company_types') && count($request->company_types) > 0) {
                $query->whereIn('company_id', $request->company_types);
            }
            if ($request->has('role_categories') && count($request->role_categories) > 0) {
                $query->whereIn('role_id', $request->role_categories);
            }

            $jobs = $query->latest()->paginate(3);

            return view('frontend.job.partial', compact('jobs'))->render();
    }

    public function subscribe(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
        ]);

        $subscriber = Subscribers::create([
            'email' => $request->email,
        ]);

        Notification::route('mail', $subscriber->email)
            ->notify(new ThankYouForSubscribing());

        return redirect()->back();
    }
}
