<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use App\Models\InstallmentPlan;
use App\Models\InstallmentPayment;
use App\Models\Order;
use App\Models\Student;
use App\Models\Course;
use Illuminate\Http\Request;
use Carbon\Carbon;

class InstallmentController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    public function index(Request $request)
    {
        $query = InstallmentPlan::with(['student', 'course', 'order']);

        // Filter by status
        if ($request->has('status') && $request->status !== '') {
            $query->where('status', $request->status);
        }

        // Filter by student
        if ($request->has('student_id') && $request->student_id !== '') {
            $query->where('student_id', $request->student_id);
        }

        // Filter by course
        if ($request->has('course_id') && $request->course_id !== '') {
            $query->where('course_id', $request->course_id);
        }

        $installmentPlans = $query->orderBy('created_at', 'desc')->paginate(20);
        
        $students = Student::orderBy('name')->get();
        $courses = Course::orderBy('title')->get();

        return view('backend.pages.installments.index', compact('installmentPlans', 'students', 'courses'));
    }

    public function show($id)
    {
        $installmentPlan = InstallmentPlan::with(['student', 'course', 'order', 'installmentPayments'])
            ->findOrFail($id);

        return view('backend.pages.installments.show', compact('installmentPlan'));
    }

    public function payments(Request $request)
    {
        $query = InstallmentPayment::with(['installmentPlan.student', 'installmentPlan.course']);

        // Filter by status
        if ($request->has('status') && $request->status !== '') {
            $query->where('status', $request->status);
        }

        // Filter by due date range
        if ($request->has('due_date_from') && $request->due_date_from !== '') {
            $query->where('due_date', '>=', $request->due_date_from);
        }

        if ($request->has('due_date_to') && $request->due_date_to !== '') {
            $query->where('due_date', '<=', $request->due_date_to);
        }

        $payments = $query->orderBy('due_date', 'desc')->paginate(20);

        return view('backend.pages.installments.payments', compact('payments'));
    }

    public function markAsPaid(Request $request, $paymentId)
    {
        $payment = InstallmentPayment::findOrFail($paymentId);
        
        $request->validate([
            'transaction_id' => 'nullable|string|max:255',
            'payment_method' => 'nullable|string|max:255',
            'notes' => 'nullable|string',
        ]);

        if ($payment->markAsPaid($request->transaction_id, $request->payment_method)) {
            if ($request->notes) {
                $payment->update(['notes' => $request->notes]);
            }
            
            return redirect()->back()->with('success', 'Payment marked as paid successfully.');
        }

        return redirect()->back()->with('error', 'Unable to mark payment as paid.');
    }

    public function overduePayments()
    {
        $overduePayments = InstallmentPayment::with(['installmentPlan.student', 'installmentPlan.course'])
            ->where('status', 'pending')
            ->where('due_date', '<', Carbon::today())
            ->orderBy('due_date')
            ->paginate(20);

        // Update status to overdue
        InstallmentPayment::where('status', 'pending')
            ->where('due_date', '<', Carbon::today())
            ->update(['status' => 'overdue']);

        return view('backend.pages.installments.overdue', compact('overduePayments'));
    }

    public function upcomingPayments()
    {
        $upcomingPayments = InstallmentPayment::with(['installmentPlan.student', 'installmentPlan.course'])
            ->where('status', 'pending')
            ->where('due_date', '>=', Carbon::today())
            ->where('due_date', '<=', Carbon::today()->addDays(30))
            ->orderBy('due_date')
            ->paginate(20);

        return view('backend.pages.installments.upcoming', compact('upcomingPayments'));
    }

    public function create()
    {
        $students = Student::orderBy('name')->get();
        $courses = Course::orderBy('title')->get();
        $orders = Order::where('payment_type', 'full')
            ->whereDoesntHave('installmentPlan')
            ->with(['course'])
            ->orderBy('created_at', 'desc')
            ->get();

        return view('backend.pages.installments.create', compact('students', 'courses', 'orders'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'order_id' => 'required|exists:orders,id',
            'total_installments' => 'required|integer|min:2|max:12',
            'frequency' => 'required|in:weekly,bi-weekly,monthly',
            'start_date' => 'required|date|after_or_equal:today',
            'notes' => 'nullable|string',
        ]);

        $order = Order::findOrFail($request->order_id);

        // Check if order already has an installment plan
        if ($order->installmentPlan) {
            return redirect()->back()->with('error', 'This order already has an installment plan.');
        }

        // Update order to installment type
        $order->update(['payment_type' => 'installment']);
        
        // Create installment plan
        $installmentPlan = $order->createInstallmentPlan(
            $request->total_installments,
            $request->frequency,
            $request->start_date
        );

        if ($installmentPlan) {
            if ($request->notes) {
                $installmentPlan->update(['notes' => $request->notes]);
            }

            // Payment schedule is already created by InstallmentService::createInstallmentPlan()
            // No need to call createPaymentSchedule() again here

            return redirect()->route('admin.installments.show', $installmentPlan->id)
                ->with('success', 'Installment plan created successfully.');
        }

        return redirect()->back()->with('error', 'Unable to create installment plan.');
    }

    public function updateStatus(Request $request, $id)
    {
        $request->validate([
            'status' => 'required|in:active,completed,overdue,cancelled',
            'notes' => 'nullable|string',
        ]);

        $installmentPlan = InstallmentPlan::findOrFail($id);
        $installmentPlan->update([
            'status' => $request->status,
            'notes' => $request->notes ?? $installmentPlan->notes,
        ]);

        return redirect()->back()->with('success', 'Installment plan status updated successfully.');
    }

    public function dashboard()
    {
        $stats = [
            'total_plans' => InstallmentPlan::count(),
            'active_plans' => InstallmentPlan::where('status', 'active')->count(),
            'overdue_plans' => InstallmentPlan::where('status', 'overdue')->count(),
            'completed_plans' => InstallmentPlan::where('status', 'completed')->count(),
            'total_amount' => InstallmentPlan::sum('total_amount'),
            'paid_amount' => InstallmentPlan::sum('paid_amount'),
            'pending_amount' => InstallmentPlan::sum('remaining_amount'),
            'overdue_payments' => InstallmentPayment::where('status', 'overdue')->count(),
            'due_today' => InstallmentPayment::where('status', 'pending')
                ->where('due_date', Carbon::today())->count(),
            'due_this_week' => InstallmentPayment::where('status', 'pending')
                ->whereBetween('due_date', [Carbon::now()->startOfWeek(), Carbon::now()->endOfWeek()])
                ->count(),
        ];

        $recentPlans = InstallmentPlan::with(['student', 'course'])
            ->orderBy('created_at', 'desc')
            ->limit(10)
            ->get();

        $upcomingPayments = InstallmentPayment::with(['installmentPlan.student', 'installmentPlan.course'])
            ->where('status', 'pending')
            ->where('due_date', '>=', Carbon::today())
            ->orderBy('due_date')
            ->limit(10)
            ->get();

        return view('backend.pages.installments.dashboard', compact('stats', 'recentPlans', 'upcomingPayments'));
    }
}
