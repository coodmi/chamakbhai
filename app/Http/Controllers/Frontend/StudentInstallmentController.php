<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\InstallmentPlan;
use App\Models\InstallmentPayment;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;

class StudentInstallmentController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth:student');
    }

    public function index()
    {
        $student = Auth::guard('student')->user();
        
        $installmentPlans = $student->installmentPlans()
            ->with(['course', 'order', 'installmentPayments'])
            ->orderBy('created_at', 'desc')
            ->get();

        $stats = [
            'total_plans' => $installmentPlans->count(),
            'active_plans' => $installmentPlans->where('status', 'active')->count(),
            'completed_plans' => $installmentPlans->where('status', 'completed')->count(),
            'overdue_plans' => $installmentPlans->where('status', 'overdue')->count(),
            'total_amount' => $installmentPlans->sum('total_amount'),
            'paid_amount' => $installmentPlans->sum('paid_amount'),
            'remaining_amount' => $installmentPlans->sum('remaining_amount'),
        ];

        return view('frontend.userPanel.student.installments.index', compact('installmentPlans', 'stats'));
    }

    public function dashboardIndex()
    {
        $student = Auth::guard('student')->user();

        $installmentPlans = $student->installmentPlans()
            ->with(['course', 'order', 'installmentPayments'])
            ->orderBy('created_at', 'desc')
            ->get();

        $stats = [
            'total_plans' => $installmentPlans->count(),
            'active_plans' => $installmentPlans->where('status', 'active')->count(),
            'completed_plans' => $installmentPlans->where('status', 'completed')->count(),
            'overdue_plans' => $installmentPlans->where('status', 'overdue')->count(),
            'total_amount' => $installmentPlans->sum('total_amount'),
            'paid_amount' => $installmentPlans->sum('paid_amount'),
            'remaining_amount' => $installmentPlans->sum('remaining_amount'),
        ];

        // Get all payments for "All Payments" tab
        $allPayments = $student->installmentPayments()
            ->with(['installmentPlan.course'])
            ->orderBy('due_date', 'desc')
            ->get();

        // Get upcoming payments for "Upcoming Payments" tab
        $upcomingPayments = $student->installmentPayments()
            ->with(['installmentPlan.course'])
            ->pending()
            ->where('due_date', '>=', Carbon::today())
            ->orderBy('due_date')
            ->get();

        // Get payment history for "Payment History" tab
        $paymentHistory = $student->installmentPayments()
            ->with(['installmentPlan.course'])
            ->paid()
            ->orderBy('paid_date', 'desc')
            ->get();

        // Get overdue payments (still needed for display)
        $overduePayments = $student->installmentPayments()
            ->with(['installmentPlan.course'])
            ->overdue()
            ->orderBy('due_date')
            ->limit(5)
            ->get();

        // Get recent payment history for summary display
        $recentPayments = $student->installmentPayments()
            ->with(['installmentPlan.course'])
            ->paid()
            ->orderBy('paid_date', 'desc')
            ->limit(5)
            ->get();

        return view('frontend.userPanel.student.installments.dashboard', compact(
            'installmentPlans',
            'stats',
            'allPayments',
            'upcomingPayments',
            'paymentHistory',
            'overduePayments',
            'recentPayments'
        ));
    }

    public function show($id)
    {
        $student = Auth::guard('student')->user();
        
        $installmentPlan = $student->installmentPlans()
            ->with(['course', 'order', 'installmentPayments'])
            ->findOrFail($id);

        return view('frontend.userPanel.student.installments.show', compact('installmentPlan'));
    }

    public function payments()
    {
        $student = Auth::guard('student')->user();
        
        $payments = $student->installmentPayments()
            ->with(['installmentPlan.course'])
            ->orderBy('due_date', 'desc')
            ->paginate(20);

        $upcomingPayments = $student->installmentPayments()
            ->with(['installmentPlan.course'])
            ->pending()
            ->where('due_date', '>=', Carbon::today())
            ->orderBy('due_date')
            ->limit(5)
            ->get();

        $overduePayments = $student->installmentPayments()
            ->with(['installmentPlan.course'])
            ->overdue()
            ->orderBy('due_date')
            ->get();

        return view('frontend.userPanel.student.installments.payments', compact('payments', 'upcomingPayments', 'overduePayments'));
    }

    public function paymentHistory()
    {
        $student = Auth::guard('student')->user();
        
        $paidPayments = $student->installmentPayments()
            ->with(['installmentPlan.course'])
            ->paid()
            ->orderBy('paid_date', 'desc')
            ->paginate(20);

        return view('frontend.userPanel.student.installments.history', compact('paidPayments'));
    }

    public function upcoming()
    {
        $student = Auth::guard('student')->user();
        
        $upcomingPayments = $student->installmentPayments()
            ->with(['installmentPlan.course'])
            ->pending()
            ->where('due_date', '>=', Carbon::today())
            ->orderBy('due_date')
            ->paginate(20);

        return view('frontend.userPanel.student.installments.upcoming', compact('upcomingPayments'));
    }

    public function overdue()
    {
        $student = Auth::guard('student')->user();
        
        $overduePayments = $student->installmentPayments()
            ->with(['installmentPlan.course'])
            ->overdue()
            ->orderBy('due_date')
            ->paginate(20);

        return view('frontend.userPanel.student.installments.overdue', compact('overduePayments'));
    }

    public function dashboard()
    {
        $student = Auth::guard('student')->user();
        
        // Get summary statistics
        $stats = [
            'active_plans' => $student->installmentPlans()->active()->count(),
            'total_remaining' => $student->installmentPlans()->sum('remaining_amount'),
            'next_payment_amount' => 0,
            'next_payment_date' => null,
            'overdue_count' => $student->installmentPayments()->overdue()->count(),
            'due_this_month' => $student->installmentPayments()
                ->pending()
                ->whereBetween('due_date', [Carbon::now()->startOfMonth(), Carbon::now()->endOfMonth()])
                ->count(),
        ];

        // Get next payment
        $nextPayment = $student->installmentPayments()
            ->pending()
            ->where('due_date', '>=', Carbon::today())
            ->orderBy('due_date')
            ->first();

        if ($nextPayment) {
            $stats['next_payment_amount'] = $nextPayment->amount;
            $stats['next_payment_date'] = $nextPayment->due_date;
        }

        // Get recent activity
        $recentPayments = $student->installmentPayments()
            ->with(['installmentPlan.course'])
            ->paid()
            ->orderBy('paid_date', 'desc')
            ->limit(5)
            ->get();

        // Get upcoming payments
        $upcomingPayments = $student->installmentPayments()
            ->with(['installmentPlan.course'])
            ->pending()
            ->where('due_date', '>=', Carbon::today())
            ->orderBy('due_date')
            ->limit(5)
            ->get();

        // Get active plans
        $activePlans = $student->installmentPlans()
            ->with(['course'])
            ->active()
            ->orderBy('created_at', 'desc')
            ->limit(3)
            ->get();

        return view('frontend.userPanel.student.installments.dashboard', compact(
            'stats', 
            'nextPayment', 
            'recentPayments', 
            'upcomingPayments', 
            'activePlans'
        ));
    }

    public function makePayment($paymentId)
    {
        $student = Auth::guard('student')->user();
        
        $payment = $student->installmentPayments()
            ->with(['installmentPlan.course'])
            ->findOrFail($paymentId);

        if (!$payment->canBePaid()) {
            return redirect()->back()->with('error', 'This payment cannot be processed.');
        }

        // Here you would integrate with your payment gateway
        // For now, we'll just show the payment page
        return view('frontend.userPanel.student.installments.payment', compact('payment'));
    }

    public function paymentSuccess(Request $request)
    {
        // This would be called after successful payment processing
        // Implementation depends on your payment gateway
        
        return redirect()->route('installments.index')
            ->with('success', 'Payment processed successfully!');
    }
}
