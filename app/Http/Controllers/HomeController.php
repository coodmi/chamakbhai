<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Student;
use App\Models\Course;
use App\Models\Trainer;
use App\Models\JobSeeker;
use App\Models\Order;
use App\Models\SystemSetting;
use App\Models\Assignment;
use App\Models\Quiz;
use App\Models\Lesson;
use App\Models\CourseProgress;
use App\Models\Certificate;
use App\Models\Blog;
use App\Models\Review;
use Carbon\Carbon;
use DB;

class HomeController extends Controller
{
    /**
     * Create a new controller instance.
     *
     * @return void
     */
    public function __construct()
    {
        $this->middleware('auth');
    }

    /**
     * Show the application dashboard.
     *
     * @return \Illuminate\Contracts\Support\Renderable
     */
    public function index()
    {
        // Get basic counts
        $studentCount = Student::where('is_active', 1)->count();
        $courseCount = Course::where('is_active', 1)->count();
        $trainerCount = Trainer::where('is_active', 1)->count();
        $jobSeekerCount = JobSeeker::where('is_active', 1)->count();
        
        // Get all orders
        $orders = Order::orderBy('id', 'desc')->get();
        $totalOrdersCount = $orders->count();
        
        // Calculate financial stats
        $totalGrossAmount = Order::where('status', 'Processing')->sum('amount');
        $totalSslAmount = $orders->sum('ssl_amount');
        
        // Get SSL commission percentage from settings
        $sslCommissionPercentage = SystemSetting::get('ssl_commission_percentage', 2.5);
        $showCommissionInStats = SystemSetting::get('show_commission_in_stats', true);
        $currencySymbol = SystemSetting::get('currency_symbol', '৳');
        $dashboardTheme = SystemSetting::get('admin_dashboard_theme', 'modern');
        
        // Calculate commission and net earnings
        $sslCommissionAmount = ($totalGrossAmount * $sslCommissionPercentage) / 100;
        $netEarnings = $totalGrossAmount - $sslCommissionAmount;
        
        // Today's stats
        $today = Carbon::today();
        $todayOrders = Order::whereDate('created_at', $today)->get();
        $todayOrdersCount = $todayOrders->count();
        $todayGrossEarnings = $todayOrders->sum('amount');
        $todayCommission = ($todayGrossEarnings * $sslCommissionPercentage) / 100;
        $todayNetEarnings = $todayGrossEarnings - $todayCommission;
        
        // This month's stats
        $thisMonth = Carbon::now()->startOfMonth();
        $monthlyOrders = Order::where('created_at', '>=', $thisMonth)->get();
        $monthlyOrdersCount = $monthlyOrders->count();
        $monthlyGrossEarnings = $monthlyOrders->sum('amount');
        $monthlyCommission = ($monthlyGrossEarnings * $sslCommissionPercentage) / 100;
        $monthlyNetEarnings = $monthlyGrossEarnings - $monthlyCommission;
        
        // Recent orders (last 7 days)
        $recentOrders = Order::where('created_at', '>=', Carbon::now()->subDays(7))
            ->with(['course', 'student'])
            ->orderBy('created_at', 'desc')
            ->limit(10)
            ->get();
            
        // Additional stats
        $totalLessons = Lesson::count();
        $totalAssignments = Assignment::count();
        $totalQuizzes = Quiz::count();
        $totalCertificates = Certificate::count();
        $totalBlogs = Blog::where('is_active', 1)->count();
        $totalReviews = Review::count(); // Removed is_active filter as reviews table doesn't have this column
        
        // Active students (students who have enrolled in courses)
        $activeStudentsCount = Student::whereHas('orders')->count();
        
        // Course completion rate - calculate based on students who have completed at least one lesson
        $studentsWithProgress = \App\Models\CourseProgress::where('is_completed', true)
            ->distinct('student_id')
            ->count('student_id');
        
        $courseCompletionRate = $activeStudentsCount > 0 ? round(($studentsWithProgress / $activeStudentsCount) * 100, 2) : 0;
        
        // Revenue trend (last 12 months)
        $year = now()->year;
        $ordersCharts = Order::selectRaw('COUNT(*) as count, SUM(amount) as revenue, MONTH(created_at) as month_number, MONTHNAME(created_at) as month_name')
            ->whereYear('created_at', $year)
            ->groupByRaw('MONTH(created_at), MONTHNAME(created_at)')
            ->orderByRaw('MONTH(created_at)')
            ->get()
            ->keyBy('month_number');

        // Ensure all months are included
        $months = collect([
            1 => 'January', 2 => 'February', 3 => 'March', 4 => 'April', 5 => 'May', 6 => 'June',
            7 => 'July', 8 => 'August', 9 => 'September', 10 => 'October', 11 => 'November', 12 => 'December'
        ]);

        $chartData = $months->mapWithKeys(function ($monthName, $monthNumber) use ($ordersCharts, $sslCommissionPercentage) {
            $monthData = $ordersCharts->get($monthNumber);
            $grossRevenue = $monthData ? $monthData->revenue : 0;
            $commission = ($grossRevenue * $sslCommissionPercentage) / 100;
            $netRevenue = $grossRevenue - $commission;
            
            return [
                $monthName => [
                    'orders' => $monthData ? $monthData->count : 0,
                    'gross_revenue' => $grossRevenue,
                    'net_revenue' => $netRevenue,
                    'commission' => $commission
                ]
            ];
        });

        $labels = $chartData->keys();
        $ordersData = $chartData->pluck('orders')->values();
        $revenueData = $chartData->pluck('net_revenue')->values();
        $grossRevenueData = $chartData->pluck('gross_revenue')->values();
        
        // Top performing courses - using subquery instead of relationship
        $topCourses = Course::select('courses.*')
            ->selectSub(
                Order::selectRaw('COUNT(*)')
                    ->whereColumn('orders.course_id', 'courses.id'),
                'orders_count'
            )
            ->havingRaw('orders_count > 0')
            ->orderBy('orders_count', 'desc')
            ->limit(5)
            ->get();
            
        // Recent students
        $recentStudents = Student::with('orders')
            ->orderBy('created_at', 'desc')
            ->limit(5)
            ->get();
            
        // Payment status distribution
        $paymentStats = Order::selectRaw('status, COUNT(*) as count, SUM(amount) as total_amount')
            ->groupBy('status')
            ->get()
            ->keyBy('status');
            
        $stats = [
            'basic' => [
                'total_students' => $studentCount,
                'active_students' => $activeStudentsCount,
                'total_courses' => $courseCount,
                'total_trainers' => $trainerCount,
                'total_job_seekers' => $jobSeekerCount,
                'total_orders' => $totalOrdersCount,
                'total_lessons' => $totalLessons,
                'total_assignments' => $totalAssignments,
                'total_quizzes' => $totalQuizzes,
                'total_certificates' => $totalCertificates,
                'total_blogs' => $totalBlogs,
                'total_reviews' => $totalReviews,
                'course_completion_rate' => $courseCompletionRate,
            ],
            'financial' => [
                'total_gross_earnings' => $totalGrossAmount,
                'ssl_commission_amount' => $sslCommissionAmount,
                'total_net_earnings' => $netEarnings,
                'ssl_commission_percentage' => $sslCommissionPercentage,
                'today_orders_count' => $todayOrdersCount,
                'today_gross_earnings' => $todayGrossEarnings,
                'today_net_earnings' => $todayNetEarnings,
                'today_commission' => $todayCommission,
                'monthly_orders_count' => $monthlyOrdersCount,
                'monthly_gross_earnings' => $monthlyGrossEarnings,
                'monthly_net_earnings' => $monthlyNetEarnings,
                'monthly_commission' => $monthlyCommission,
            ],
            'settings' => [
                'show_commission_in_stats' => $showCommissionInStats,
                'currency_symbol' => $currencySymbol,
                'dashboard_theme' => $dashboardTheme,
            ]
        ];
        
        return view('backend.home.index', compact(
            'stats',
            'labels',
            'ordersData',
            'revenueData', 
            'grossRevenueData',
            'orders',
            'recentOrders',
            'topCourses',
            'recentStudents',
            'paymentStats',
            'chartData'
        ));
    }
}
