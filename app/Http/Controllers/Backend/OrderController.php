<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use App\Models\Order;
use Illuminate\Http\Request;

class OrderController extends Controller
{
    public function index(Request $request)
    {
        $query = Order::with(['course', 'user', 'installmentPlan']);

        // Filter by payment type
        if ($request->has('payment_type') && $request->payment_type !== '') {
            $query->where('payment_type', $request->payment_type);
        }

        // Filter by status
        if ($request->has('status') && $request->status !== '') {
            $query->where('status', $request->status);
        }

        // Filter for outstanding orders
        if ($request->has('filter') && $request->filter === 'outstanding') {
            $query->where(function($q) {
                $q->where('payment_type', 'installment')
                  ->whereHas('installmentPlan', function($plan) {
                      $plan->where('status', '!=', 'completed')
                           ->where('remaining_amount', '>', 0);
                  })
                  ->orWhere(function($subQ) {
                      $subQ->where('payment_type', 'full')
                           ->where('status', 'Pending');
                  });
            });
        }

        $orders = $query->latest()->paginate(20);

        // Get statistics
        $stats = [
            'total_orders' => Order::count(),
            'full_payment_orders' => Order::where('payment_type', 'full')->count(),
            'installment_orders' => Order::where('payment_type', 'installment')->count(),
            'processing_orders' => Order::where('status', 'Processing')->count(),
            'pending_orders' => Order::where('status', 'Pending')->count(),
            'outstanding_orders' => Order::where(function($q) {
                $q->where('payment_type', 'installment')
                  ->whereHas('installmentPlan', function($plan) {
                      $plan->where('status', '!=', 'completed')
                           ->where('remaining_amount', '>', 0);
                  })
                  ->orWhere(function($subQ) {
                      $subQ->where('payment_type', 'full')
                           ->where('status', 'Pending');
                  });
            })->count(),
        ];

        return view('backend.pages.orders.index', compact('orders', 'stats'));
    }

    public function show($id)
    {
        $order = Order::with(['course', 'user', 'installmentPlan.installmentPayments'])
            ->findOrFail($id);

        return view('backend.pages.orders.show', compact('order'));
    }

    public function installments()
    {
        $installmentOrders = Order::with(['course', 'user', 'installmentPlan'])
            ->where('payment_type', 'installment')
            ->latest()
            ->paginate(20);

        return view('backend.pages.orders.installments', compact('installmentOrders'));
    }

    public function fullPayments()
    {
        $fullPaymentOrders = Order::with(['course', 'user'])
            ->where('payment_type', 'full')
            ->latest()
            ->paginate(20);

        return view('backend.pages.orders.full-payments', compact('fullPaymentOrders'));
    }

    public function exportCsv(Request $request)
    {
        $type = $request->get('type', 'all');

        // Build the base query
        $query = Order::with(['course', 'user', 'installmentPlan.installmentPayments', 'student', 'coupon']);

        // Apply filters based on export type
        switch ($type) {
            case 'installment':
                $query->where('payment_type', 'installment');
                break;
            case 'paid':
                $query->where('status', 'Processing'); // Assuming 'Processing' means paid
                break;
            case 'outstanding':
                $query->where(function($q) {
                    // Include installment orders with outstanding payments
                    $q->where('payment_type', 'installment')
                      ->whereHas('installmentPlan', function($plan) {
                          $plan->where('status', '!=', 'completed')
                               ->where('remaining_amount', '>', 0);
                      })
                      // Also include pending full payment orders
                      ->orWhere(function($subQ) {
                          $subQ->where('payment_type', 'full')
                               ->where('status', 'Pending');
                      });
                });
                break;
            case 'filtered':
                // Apply the same filters as in index method
                if ($request->has('payment_type') && $request->payment_type !== '') {
                    $query->where('payment_type', $request->payment_type);
                }
                if ($request->has('status') && $request->status !== '') {
                    $query->where('status', $request->status);
                }
                break;
            case 'all':
            default:
                // No additional filters for all orders
                break;
        }

        $orders = $query->latest()->get();

        $filename = 'orders_export_' . $type . '_' . date('Y-m-d_H-i-s') . '.csv';

        $headers = [
            'Content-Type' => 'text/csv',
            'Content-Disposition' => "attachment; filename=\"$filename\"",
        ];

        $callback = function() use ($orders) {
            $file = fopen('php://output', 'w');

            // Add CSV headers
            fputcsv($file, [
                'Order ID',
                'Transaction ID',
                'Customer Name',
                'Customer Email',
                'Customer Phone',
                'Course Title',
                'Payment Type',
                'Order Status',
                'Order Amount',
                'SSL Amount',
                'Total Amount',
                'Discount Amount',
                'Original Amount',
                'Coupon Code',
                'Installment Plan Status',
                'Total Installments',
                'Paid Installments',
                'Remaining Amount',
                'Next Payment Due',
                'Outstanding Amount',
                'Order Date',
                'Last Updated'
            ]);

            // Add data rows
            foreach ($orders as $order) {
                $installmentPlan = $order->installmentPlan;
                $nextPayment = null;
                $outstandingAmount = 0;

                if ($installmentPlan) {
                    $nextPayment = $installmentPlan->installmentPayments()
                        ->where('status', 'pending')
                        ->orderBy('due_date')
                        ->first();

                    $outstandingAmount = $installmentPlan->remaining_amount ?? 0;
                }

                fputcsv($file, [
                    $order->id,
                    $order->transaction_id,
                    $order->name,
                    $order->email,
                    $order->phone ?? '',
                    $order->course?->title ?? 'N/A',
                    ucfirst($order->payment_type ?? 'N/A'),
                    $order->status,
                    number_format($order->amount, 2),
                    number_format($order->ssl_amount, 2),
                    number_format($order->amount + $order->ssl_amount, 2),
                    number_format($order->discount_amount ?? 0, 2),
                    number_format($order->original_amount ?? 0, 2),
                    $order->coupon_code ?? '',
                    $installmentPlan ? ucfirst($installmentPlan->status) : 'N/A',
                    $installmentPlan ? $installmentPlan->total_installments : 'N/A',
                    $installmentPlan ? $installmentPlan->paid_installments : 'N/A',
                    $installmentPlan ? number_format($installmentPlan->remaining_amount, 2) : 'N/A',
                    $nextPayment ? $nextPayment->due_date->format('Y-m-d') : 'N/A',
                    number_format($outstandingAmount, 2),
                    $order->created_at->format('Y-m-d H:i:s'),
                    $order->updated_at->format('Y-m-d H:i:s')
                ]);
            }

            fclose($file);
        };

        return response()->stream($callback, 200, $headers);
    }
}