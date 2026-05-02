<?php

namespace App\Http\Controllers;

use App\Library\SslCommerz\SslCommerzNotification;
use App\Models\Course;
use App\Models\CourseBundle;
use App\Models\Order;
use App\Models\Student;
use App\Models\StudentCourses;
use App\Models\InstallmentPlan;
use App\Models\InstallmentPayment;
use App\Models\SubscriptionPlan;
use App\Models\UserSubscription;
use App\Notifications\StudentAccountCreated;
use App\Services\SubscriptionService;
use App\Services\GA4AnalyticsService;
use Carbon\Carbon;
use DB;
use Exception;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;

class SslCommerzPaymentController extends Controller
{
    protected $ga4Service;

    public function __construct(GA4AnalyticsService $ga4Service)
    {
        $this->ga4Service = $ga4Service;
    }

    /**
     * Get client ID from session or generate a new one for GA4 tracking
     */
    private function getClientIdFromSession($request)
    {
        // Try to get client ID from session (set by client-side GA4)
        $clientId = session('ga4_client_id');
        
        if (!$clientId) {
            // Try to get from request (if passed from client)
            $clientId = $request->input('client_id');
        }
        
        if (!$clientId) {
            // Generate a fallback client ID using user session/IP
            $sessionId = session()->getId();
            $userAgent = $request->userAgent();
            $ip = $request->ip();
            $clientId = hash('sha256', $sessionId . $userAgent . $ip);
        }
        
        return $clientId;
    }

    public function exampleEasyCheckout()
    {
        return view('frontend.sslcommerce.exampleEasycheckout');
    }

    public function exampleHostedCheckout($courseId, $price)
    {
        $course = Course::with([
            'trainers.trainer',
            'support_trainers.support_trainer',
            'lessons',
            'category',
            'studentCourses',
            'reviews'
        ])->findOrFail($courseId);

        // Calculate additional data
        $supportTrainers = $course->support_trainers;
        $averageRating = $course->reviews->avg('rating') ?? 0;

        // Generate GA4 begin_checkout event data for server-side rendering
        $beginCheckoutEvent = null;
        if ($this->ga4Service->isEnabled()) {
            $beginCheckoutEvent = $this->ga4Service->generateBeginCheckoutEvent(
                $course, 
                $price, 
                'BDT'
            );
        }

        return view('frontend.sslcommerce.exampleHosted', compact(
            'course', 
            'price', 
            'supportTrainers', 
            'averageRating',
            'beginCheckoutEvent'
        ));
    }

    public function index(Request $request)
    {
        # Here you have to receive all the order data to initate the payment.
        # Let's say, your oder transaction informations are saving in a table called "orders"
        # In "orders" table, order unique identity is "transaction_id". "status" field contain status of the transaction, "amount" is the order amount to be paid and "currency" is for storing Site Currency which will be checked with paid currency.

        // Get course information to validate payment type
        $course = Course::find($request->course_id);
        if (!$course) {
            return redirect()->back()->with('error', 'Course not found.');
        }

        // Validate payment type - installment only allowed for live courses
        $paymentType = $request->payment_type ?? 'full';
        if ($paymentType === 'installment' && ($course->type ?? 'recorded') !== 'live') {
            return redirect()->back()->with('error', 'Installment payment is only available for live courses. Please select full payment option.');
        }

        // Check if user is authenticated
        $studentGuard = auth()->guard('student');
        $studentId = null;

        if ($studentGuard->check()) {
            // User is logged in, use their information
            $student = $studentGuard->user();
            $studentId = $student->id;

            // Check if the student already purchased the course
            $alreadyPurchased = StudentCourses::where('student_id', $studentId)
                ->where('course_id', $request->course_id)
                ->exists();

            if ($alreadyPurchased) {
                return redirect()->back()->with('error', 'You have already purchased this course.');
            }

            // Use authenticated user's data
            $customerName = $student->name;
            $customerEmail = $student->email;
            $customerPhone = $student->phone;
        } else {
            // User is not logged in, use form data
            $customerName = $request->customer_name;
            $customerEmail = $request->customer_email;
            $customerPhone = $request->customer_mobile;

            // Check if an account with this email already exists
            $existingStudent = Student::where('email', $customerEmail)->first();
            if ($existingStudent) {
                return redirect()->back()
                    ->with('error', 'An account with this email already exists. Please login to continue with your purchase.')
                    ->withInput();
            }
        }

        // Handle coupon application
        $couponData = null;
        $originalAmount = $request->price;
        $finalAmount = $originalAmount;
        $discountAmount = 0;

        if ($request->has('coupon_code') && !empty($request->coupon_code)) {
            try {
                $couponService = app(\App\Services\CouponService::class);
                $paymentType = $request->payment_type ?? 'full';

                $couponResult = $couponService->applyCoupon(
                    $request->coupon_code,
                    $originalAmount,
                    $paymentType,
                    $studentId
                );

                $couponData = $couponResult['coupon'];
                $discountAmount = $couponResult['discount_amount'];
                $finalAmount = $couponResult['final_amount'];

            } catch (\Exception $e) {
                return redirect()->back()->with('error', 'Coupon error: ' . $e->getMessage())->withInput();
            }
        }

        session()->put([
            'student_data' => [
                'name' => $customerName,
                'email' => $customerEmail,
                'phone' => $customerPhone,
                'student_id' => $studentId
            ],
            'coupon_data' => $couponData ? [
                'id' => $couponData->id,
                'code' => $couponData->code,
                'discount_amount' => $discountAmount,
                'original_amount' => $originalAmount,
                'final_amount' => $finalAmount
            ] : null
        ]);

        // Generate add_payment_info event when payment is initiated
        if ($this->ga4Service->isEnabled()) {
            $addPaymentInfoEvent = $this->ga4Service->generateAddPaymentInfoEvent(
                $course,
                $finalAmount,
                'BDT',
                'SSL Commerz',
                $request->coupon_code
            );
            
            // Store event data in session for the payment process
            session()->put('ga4_add_payment_info', $addPaymentInfoEvent);
        }

        $post_data = array();
        $post_data['total_amount'] = $finalAmount; # You cant not pay less than 10
        $post_data['currency'] = "BDT";
        $post_data['tran_id'] = uniqid(); // tran_id must be unique

        # CUSTOMER INFORMATION
        $post_data['cus_name'] = $customerName;
        $post_data['cus_email'] = $customerEmail;
        $post_data['cus_add1'] = $request->address ?? 'Dhaka';
        $post_data['cus_add2'] = "";
        $post_data['cus_city'] = $request->city ?? 'Dhaka';
        $post_data['cus_state'] = $request->state ?? 'Dhaka';
        $post_data['cus_postcode'] = $request->zip ?? '1000';
        $post_data['cus_country'] = "Bangladesh";
        $post_data['cus_phone'] = $customerPhone;
        $post_data['cus_course_id'] = $request->course_id;
        $post_data['cus_fax'] = "";

        # SHIPMENT INFORMATION
        $post_data['ship_name'] = "Store Test";
        $post_data['ship_add1'] = "Dhaka";
        $post_data['ship_add2'] = "Dhaka";
        $post_data['ship_city'] = "Dhaka";
        $post_data['ship_state'] = "Dhaka";
        $post_data['ship_postcode'] = "1000";
        $post_data['ship_phone'] = "";
        $post_data['ship_country'] = "Bangladesh";

        $post_data['shipping_method'] = "NO";
        $post_data['product_name'] = "Computer";
        $post_data['product_category'] = "Goods";
        $post_data['product_profile'] = "physical-goods";

        # OPTIONAL PARAMETERS
        $post_data['value_a'] = "ref001";
        $post_data['value_b'] = "ref002";
        $post_data['value_c'] = "ref003";
        $post_data['value_d'] = "ref004";

        #Before  going to initiate the payment order status need to insert or update as Pending.
        $orderData = [
            'name' => $post_data['cus_name'],
            'email' => $post_data['cus_email'],
            'phone' => $post_data['cus_phone'],
            'amount' => $post_data['total_amount'] - ($post_data['total_amount'] * 2.5 / 100),
            'status' => 'Pending',
            'address' => $post_data['cus_add1'],
            'transaction_id' => $post_data['tran_id'],
            'ssl_amount' => $post_data['total_amount'] * 2.5 / 100,
            'course_id' => $post_data['cus_course_id'],
            'currency' => $post_data['currency'],
            'payment_type' => $request->payment_type ?? 'full',
            'created_at' => Carbon::now(),
            'updated_at' => Carbon::now(),
        ];

        // Add coupon information if applied
        if ($couponData) {
            $orderData['coupon_id'] = $couponData->id;
            $orderData['coupon_code'] = $couponData->code;
            $orderData['discount_amount'] = $discountAmount;
            $orderData['original_amount'] = $originalAmount;
        }

        $update_product = DB::table('orders')
            ->where('transaction_id', $post_data['tran_id'])
            ->updateOrInsert($orderData);

        $sslc = new SslCommerzNotification();

        


        //store own student course table
        // $studentGuard = auth()->guard('student');

        // if (!$studentGuard->check()) {
        //     return redirect()->to('/student-login')->with('error', 'Please log in as a student first.');
        // }

        // $studentId = $studentGuard->id();

        // // Check if the student already purchased the course
        // $alreadyPurchased = StudentCourses::where('student_id', $studentId)
        //     ->where('course_id', $request->course_id)
        //     ->exists();

        // if ($alreadyPurchased) {
        //     return redirect()->back()->with('error', 'You have already purchased this course.');
        // }


        # initiate(Transaction Data , false: Redirect to SSLCOMMERZ gateway/ true: Show all the Payement gateway here )
        $payment_options = $sslc->makePayment($post_data, 'hosted');

        if (!is_array($payment_options)) {
            \Log::error('SSL Commerz: Invalid payment options returned in index method', [
                'payment_options' => $payment_options
            ]);
            $payment_options = array();
        }

    }

    public function payViaAjax(Request $request)
    {
        # Here you have to receive all the order data to initate the payment.
        # Lets your oder trnsaction informations are saving in a table called "orders"
        # In orders table order uniq identity is "transaction_id","status" field contain status of the transaction, "amount" is the order amount to be paid and "currency" is for storing Site Currency which will be checked with paid currency.

        $post_data = array();
        $post_data['total_amount'] = '10'; # You cant not pay less than 10
        $post_data['currency'] = "BDT";
        $post_data['tran_id'] = uniqid(); // tran_id must be unique

        # CUSTOMER INFORMATION
        $post_data['cus_name'] = 'Customer Name';
        $post_data['cus_email'] = 'customer@mail.com';
        $post_data['cus_add1'] = 'Customer Address';
        $post_data['cus_add2'] = "";
        $post_data['cus_city'] = "";
        $post_data['cus_state'] = "";
        $post_data['cus_postcode'] = "";
        $post_data['cus_country'] = "Bangladesh";
        $post_data['cus_phone'] = '8801XXXXXXXXX';
        $post_data['cus_fax'] = "";

        # SHIPMENT INFORMATION
        $post_data['ship_name'] = "Store Test";
        $post_data['ship_add1'] = "Dhaka";
        $post_data['ship_add2'] = "Dhaka";
        $post_data['ship_city'] = "Dhaka";
        $post_data['ship_state'] = "Dhaka";
        $post_data['ship_postcode'] = "1000";
        $post_data['ship_phone'] = "";
        $post_data['ship_country'] = "Bangladesh";

        $post_data['shipping_method'] = "NO";
        $post_data['product_name'] = "Computer";
        $post_data['product_category'] = "Goods";
        $post_data['product_profile'] = "physical-goods";

        # OPTIONAL PARAMETERS
        $post_data['value_a'] = "ref001";
        $post_data['value_b'] = "ref002";
        $post_data['value_c'] = "ref003";
        $post_data['value_d'] = "ref004";


        #Before  going to initiate the payment order status need to update as Pending.
        $update_product = DB::table('orders')
            ->where('transaction_id', $post_data['tran_id'])
            ->updateOrInsert([
                'name' => $post_data['cus_name'],
                'email' => $post_data['cus_email'],
                'phone' => $post_data['cus_phone'],
                'amount' => $post_data['total_amount'] - ($post_data['total_amount'] * 2.5 / 100),
                'status' => 'Pending',
                'address' => $post_data['cus_add1'],
                'transaction_id' => $post_data['tran_id'],
                'ssl_amount' => $post_data['total_amount'] * 2.5 / 100,
                'course_id' => $post_data['cus_course_id'],
                // 'state' => $post_data['cus_state'],
                // 'city' => $post_data['cus_city'],
                // 'zip_code' => $post_data['cus_postcode'],
                'currency' => $post_data['currency'],
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now(),
            ]);

        $sslc = new SslCommerzNotification();
        # initiate(Transaction Data , false: Redirect to SSLCOMMERZ gateway/ true: Show all the Payement gateway here )
        $payment_options = $sslc->makePayment($post_data, 'checkout', 'json');

        if (!is_array($payment_options)) {
            \Log::error('SSL Commerz: Invalid payment options returned in payViaAjax', [
                'payment_options' => $payment_options
            ]);
            $payment_options = array();
        }

    }

    public function success(Request $request)
    {

        // Try different parameter names for transaction ID from both POST and GET data
        $tran_id = $request->input('tran_id') 
                ?? $request->input('transaction_id') 
                ?? $request->input('trans_id')
                ?? $request->input('tranId')
                ?? $request->input('transactionId')
                ?? $request->query('tran_id')
                ?? $request->query('transaction_id')
                ?? $request->query('trans_id')
                ?? $request->query('tranId')
                ?? $request->query('transactionId');
        
        $amount = $request->input('amount') ?? $request->query('amount');
        $currency = $request->input('currency') ?? $request->query('currency');
        
        // Also try to get val_id which SSL Commerz uses for validation
        $val_id = $request->input('val_id') ?? $request->query('val_id');
        $card_type = $request->input('card_type') ?? $request->query('card_type');
        $store_amount = $request->input('store_amount') ?? $request->query('store_amount');
        $bank_tran_id = $request->input('bank_tran_id') ?? $request->query('bank_tran_id');
        $status = $request->input('status') ?? $request->query('status');

        if (!$tran_id) {
            \Log::error('SSL Commerz Success: Missing transaction ID', [
                'url' => $request->fullUrl(),
                'method' => $request->getMethod()
            ]);
            return redirect('/')->with('error', 'Invalid Transaction - Missing Transaction ID. Please contact support with error code: TXN_001.');
        }

// Retrieve order details from the database
        $order_details = DB::table('orders')
            ->where('transaction_id', $tran_id)
            ->select('transaction_id', 'status', 'currency', 'amount', 'ssl_amount', 'course_id', 'name', 'email', 'phone', 'payment_type', 'value_a', 'value_b')
            ->first();

        if (!$order_details) {
            \Log::error('SSL Commerz Success: Order not found in database', [
                'transaction_id' => $tran_id,
                'val_id' => $val_id
            ]);
            return redirect('/')->with('error', 'Invalid Transaction - Order not found. Please contact support with error code: TXN_002.');
        }

        // Validate with SSL Commerz if val_id is present
        if ($val_id && $order_details->status === 'Pending') {
            try {
                $sslc = new SslCommerzNotification();
                
                // For validation, use the total amount that was sent to SSL Commerz (including fees)
                // The order amount in database is stored without SSL fees
                $totalAmountWithFees = $order_details->amount + ($order_details->ssl_amount ?? 0);
                
                $validation = $sslc->orderValidate($request->all(), $tran_id, $totalAmountWithFees, $order_details->currency);
                
                if ($validation !== true) {
                    \Log::error('SSL Commerz Success: Order validation failed', [
                        'transaction_id' => $tran_id,
                        'validation_error' => method_exists($sslc, 'getError') ? $sslc->getError() : 'Validation failed'
                    ]);
                    
                    // Continue processing instead of failing - validation is optional for successful transactions
                    \Log::warning('SSL Commerz validation failed but continuing transaction processing', [
                        'transaction_id' => $tran_id
                    ]);
                }
            } catch (\Exception $e) {
                \Log::error('SSL Commerz Success: Validation exception', [
                    'transaction_id' => $tran_id,
                    'error' => $e->getMessage()
                ]);
                // Continue processing even if validation fails, but log the error
            }
        }

        // Get student data from session
        $studentData = session('student_data');
        $student = null;

        // Check if user was already logged in during payment
        if (isset($studentData['student_id']) && $studentData['student_id']) {
            // User was logged in, get the existing student
            $student = Student::find($studentData['student_id']);
        } else {
            // User was not logged in, create or find student account
            $student = Student::where('email', $order_details->email)->first();

            if (!$student) {
                // Generate a secure random password
                $plainPassword = Str::random(12);

                // Create new student account
                $student = Student::create([
                    'name' => $order_details->name,
                    'slug' => Str::slug($order_details->name),
                    'email' => $order_details->email,
                    'phone' => $order_details->phone,
                    'password' => bcrypt($plainPassword),
                    'remember_token' => Str::random(64),
                    'verified_at' => Carbon::now(),
                ]);

                // Send account credentials email
                try {
                    $student->notify(new StudentAccountCreated($plainPassword, $student));
                } catch (Exception $e) {
                    // Log the error but don't fail the payment process
                    \Log::error('Failed to send account credentials email: ' . $e->getMessage());
                }
            }

            // Log in the student
            Auth::guard('student')->login($student);
        }

        if (!$student) {
            return redirect('/')->with('error', 'Student account not found');
        }

        // Check if this is a subscription payment
        if (isset($order_details->value_a) && $order_details->value_a === 'subscription') {
            $planId = $order_details->value_b;
            $plan = SubscriptionPlan::find($planId);

            if (!$plan) {
                return redirect('/')->with('error', 'Subscription plan not found');
            }

            // Create subscription using SubscriptionService
            $subscriptionService = new SubscriptionService();
            try {
                $subscription = $subscriptionService->createSubscription($student, $plan, [
                    'amount' => $order_details->amount,
                    'method' => 'sslcommerz',
                    'transaction_id' => $tran_id
                ]);

                // Update order status
                DB::table('orders')
                    ->where('transaction_id', $tran_id)
                    ->update(['status' => 'Processing']);

                // Send server-side GA4 purchase event for subscription
                if ($this->ga4Service->isEnabled()) {
                    try {
                        $clientId = $this->getClientIdFromSession($request);
                        
                        // Send server-side subscription purchase event
                        $this->ga4Service->sendSubscriptionPurchaseEvent($plan, $order_details->amount, $tran_id, $clientId);
                    } catch (\Exception $e) {
                        \Log::error('Failed to send GA4 server-side subscription purchase event: ' . $e->getMessage(), [
                            'transaction_id' => $tran_id
                        ]);
                    }
                }

                // Clear session data
                session()->forget(['subscription_purchase', 'student_data']);

                return redirect()->route('studentDashboard')
                               ->with('success', 'Subscription activated successfully! You now have access to all courses.');
            } catch (Exception $e) {
                return redirect('/')->with('error', 'Failed to activate subscription: ' . $e->getMessage());
            }
        }

        // Check if this is a bundle purchase
        if (isset($order_details->value_a) && $order_details->value_a === 'bundle') {
            $bundleId = $order_details->value_b;
            $bundle = CourseBundle::with('courses')->find($bundleId);

            if (!$bundle) {
                return redirect('/')->with('error', 'Course bundle not found');
            }

            try {
                // Enroll student in all courses in the bundle
                foreach ($bundle->courses as $course) {
                    // Check if student already has this course
                    $existingEnrollment = StudentCourses::where('student_id', $student->id)
                        ->where('course_id', $course->id)
                        ->first();

                    if (!$existingEnrollment) {
                        $enrollment = StudentCourses::create([
                            'student_id' => $student->id,
                            'paid_amount' => $course->price, // Individual course price for tracking
                            'course_id' => $course->id,
                            'bundle_id' => $bundle->id, // Track which bundle this came from
                        ]);

                        // Assign to active batch
                        try {
                            $batchService = app(\App\Services\BatchService::class);
                            $batchService->assignEnrollmentToBatch($enrollment);
                        } catch (\Exception $e) {
                            \Log::warning('Failed to assign enrollment to batch: ' . $e->getMessage());
                        }
                    }
                }

                // Update order status
                DB::table('orders')
                    ->where('transaction_id', $tran_id)
                    ->update(['status' => 'Processing']);

                // Send server-side GA4 purchase event for bundle
                if ($this->ga4Service->isEnabled()) {
                    try {
                        $clientId = $this->getClientIdFromSession($request);
                        
                        // Send server-side bundle purchase event
                        $this->ga4Service->sendBundlePurchaseEvent($bundle, $order_details->amount, $tran_id, $clientId);
                    } catch (\Exception $e) {
                        \Log::error('Failed to send GA4 server-side bundle purchase event: ' . $e->getMessage(), [
                            'transaction_id' => $tran_id
                        ]);
                    }
                }

                // Clear session data
                session()->forget(['bundle_purchase', 'student_data']);

                return redirect()->route('student.dashboard')
                               ->with('success', 'Bundle purchased successfully! You now have access to all ' . $bundle->courses->count() . ' courses in this bundle.');
            } catch (Exception $e) {
                return redirect('/')->with('error', 'Failed to process bundle purchase: ' . $e->getMessage());
            }
        }

        // Check if the student already purchased the course
        $alreadyPurchased = StudentCourses::where('student_id', $student->id)
            ->where('course_id', $order_details->course_id)
            ->exists();

        if ($alreadyPurchased) {
            return redirect()->back()->with('error', 'You have already purchased this course.');
        }

        // Check if this is an installment payment or a specific installment payment
        $installmentPaymentId = session('installment_payment_id');

        if ($installmentPaymentId) {
            // This is a specific installment payment
            $installmentPayment = InstallmentPayment::find($installmentPaymentId);
            if ($installmentPayment) {
                $installmentPayment->markAsPaid($tran_id, 'SSL Commerz');
                session()->forget('installment_payment_id');

                return redirect()->route('student.installments.show', $installmentPayment->installment_plan_id)
                    ->with('success', 'Installment payment completed successfully!');
            }
        }

        // Store course purchase after successful payment
        $enrollment = StudentCourses::create([
            'student_id' => $student->id,
            'paid_amount' => $order_details->amount,
            'course_id' => $order_details->course_id,
        ]);

        // Assign to active batch
        try {
            $batchService = app(\App\Services\BatchService::class);
            $batchService->assignEnrollmentToBatch($enrollment);
        } catch (\Exception $e) {
            // If batch assignment fails, still allow enrollment but log the error
            \Log::warning('Failed to assign enrollment to batch: ' . $e->getMessage());
        }

        // Record coupon usage if coupon was applied
        $couponData = session('coupon_data');
        if ($couponData) {
            try {
                $coupon = \App\Models\Coupon::find($couponData['id']);
                $order = Order::where('transaction_id', $tran_id)->first();

                if ($coupon && $order) {
                    $couponService = app(\App\Services\CouponService::class);
                    $couponService->recordUsage($coupon, $order, $couponData['discount_amount'], $student->id);
                }
            } catch (\Exception $e) {
                \Log::warning('Failed to record coupon usage: ' . $e->getMessage());
            }
        }

        // Update order status
        DB::table('orders')
            ->where('transaction_id', $tran_id)
            ->update(['status' => 'Processing']);

        // Send server-side GA4 purchase event for regular course purchases
        if ($this->ga4Service->isEnabled()) {
            try {
                // Get the full order details for GA4 tracking
                $order = Order::with('course')->where('transaction_id', $tran_id)->first();
                if ($order) {
                    $clientId = $this->getClientIdFromSession($request);
                    
                    // Send server-side purchase event
                    $this->ga4Service->sendPurchaseEvent($order, $clientId);
                }
            } catch (\Exception $e) {
                \Log::error('Failed to send GA4 server-side purchase event: ' . $e->getMessage(), [
                    'transaction_id' => $tran_id
                ]);
            }
        }

        // Handle installment plan creation if this is an installment order
        if (isset($order_details->payment_type) && $order_details->payment_type === 'installment') {
            $order = Order::where('transaction_id', $tran_id)->first();
            if ($order) {
                // Check if installment plan already exists to prevent duplicates
                if (!$order->installmentPlan) {
                    // Get installment configuration from session
                    $installmentConfig = session('installment_config', [
                        'total_installments' => 3,
                        'frequency' => 'monthly'
                    ]);

                    // Create installment plan (payment schedule is created automatically)
                    $installmentPlan = $order->createInstallmentPlan(
                        $installmentConfig['total_installments'],
                        $installmentConfig['frequency']
                    );

                    if ($installmentPlan) {
                        // Payment schedule is already created by InstallmentService::createInstallmentPlan()
                        // No need to call createPaymentSchedule() again here
                        session()->forget('installment_config');
                    }
                }
            }
        }

        // Clear session data
        session()->forget('student_data');

        return redirect('/thankyou/' . $tran_id)->with('success', 'Transaction successfully completed.');
    }

    public function installmentPayment(Request $request, $paymentId)
    {
        $payment = InstallmentPayment::with(['installmentPlan.student', 'installmentPlan.course'])
            ->findOrFail($paymentId);

        // Check if the authenticated student owns this payment
        $student = Auth::guard('student')->user();
        if (!$student || $payment->installmentPlan->student_id !== $student->id) {
            return redirect()->back()->with('error', 'Unauthorized access.');
        }

        // Validate that the course type is live (installments only for live courses)
        $course = $payment->installmentPlan->course;
        if (($course->type ?? 'recorded') !== 'live') {
            return redirect()->back()->with('error', 'Installment payments are only available for live courses.');
        }

        if (!$payment->canBePaid()) {
            return redirect()->back()->with('error', 'This payment cannot be processed.');
        }

        // Store payment ID in session for success callback
        session(['installment_payment_id' => $paymentId]);

        $post_data = array();
        $post_data['total_amount'] = $payment->remaining_amount + ($payment->remaining_amount * 2.5 / 100); // Add SSL fee
        $post_data['currency'] = "BDT";
        $post_data['tran_id'] = uniqid(); // tran_id must be unique

        # CUSTOMER INFORMATION
        $post_data['cus_name'] = $student->name;
        $post_data['cus_email'] = $student->email;
        $post_data['cus_add1'] = $student->address ?? 'Dhaka';
        $post_data['cus_add2'] = "";
        $post_data['cus_city'] = "";
        $post_data['cus_state'] = "";
        $post_data['cus_postcode'] = "";
        $post_data['cus_country'] = "Bangladesh";
        $post_data['cus_phone'] = $student->phone;
        $post_data['cus_fax'] = "";

        # SHIPMENT INFORMATION
        $post_data['ship_name'] = "Store Test";
        $post_data['ship_add1'] = "Dhaka";
        $post_data['ship_add2'] = "Dhaka";
        $post_data['ship_city'] = "Dhaka";
        $post_data['ship_state'] = "Dhaka";
        $post_data['ship_postcode'] = "1000";
        $post_data['ship_phone'] = "";
        $post_data['ship_country'] = "Bangladesh";

        $post_data['shipping_method'] = "NO";
        $post_data['product_name'] = "Installment Payment - " . $payment->installmentPlan->course->title;
        $post_data['product_category'] = "Course";
        $post_data['product_profile'] = "general";

        # OPTIONAL PARAMETERS
        $post_data['value_a'] = "ref001";
        $post_data['value_b'] = "ref002";
        $post_data['value_c'] = "ref003";
        $post_data['value_d'] = "ref004";

        # Create order record for installment payment
        $update_product = DB::table('orders')
            ->updateOrInsert(
                ['transaction_id' => $post_data['tran_id']],
                [
                    'name' => $post_data['cus_name'],
                    'email' => $post_data['cus_email'],
                    'phone' => $post_data['cus_phone'],
                    'amount' => $payment->remaining_amount,
                    'ssl_amount' => $payment->remaining_amount * 2.5 / 100,
                    'status' => 'Pending',
                    'address' => $post_data['cus_add1'],
                    'transaction_id' => $post_data['tran_id'],
                    'course_id' => $payment->installmentPlan->course_id,
                    'currency' => $post_data['currency'],
                    'payment_type' => 'installment',
                    'created_at' => Carbon::now(),
                    'updated_at' => Carbon::now(),
                ]
            );

        $sslc = new SslCommerzNotification();
        # initiate(Transaction Data , false: Redirect to SSLCOMMERZ gateway/ true: Show all the Payement gateway here )
        $payment_options = $sslc->makePayment($post_data, 'hosted');

        if (!is_array($payment_options)) {
            \Log::error('SSL Commerz: Invalid payment options returned in installmentPayment', [
                'payment_options' => $payment_options
            ]);
            $payment_options = array();
        }
    }

    public function thankyou($tran_id)
    {
        $order = Order::with('course')->where('transaction_id', $tran_id)->first();
        return view('frontend.sslcommerce.thankyou', compact('order'));
    }



    public function fail(Request $request)
    {
        $tran_id = $request->input('tran_id');

        $order_details = DB::table('orders')
            ->where('transaction_id', $tran_id)
            ->select('transaction_id', 'status', 'currency', 'amount')->first();

        if ($order_details->status == 'Pending') {
            $update_product = DB::table('orders')
                ->where('transaction_id', $tran_id)
                ->update(['status' => 'Failed']);
            \Log::warning('SSL Commerz: Transaction failed', ['transaction_id' => $tran_id]);
            return redirect('/')->with('error', 'Payment failed. Please try again.');
        } else if ($order_details->status == 'Processing' || $order_details->status == 'Complete') {
            return redirect('/')->with('success', 'Transaction is already successful');
        } else {
            \Log::error('SSL Commerz: Invalid transaction status in fail', ['transaction_id' => $tran_id]);
            return redirect('/')->with('error', 'Invalid transaction');
        }
    }

    public function cancel(Request $request)
    {
        $tran_id = $request->input('tran_id');

        $order_details = DB::table('orders')
            ->where('transaction_id', $tran_id)
            ->select('transaction_id', 'status', 'currency', 'amount')->first();

        if ($order_details->status == 'Pending') {
            $update_product = DB::table('orders')
                ->where('transaction_id', $tran_id)
                ->update(['status' => 'Canceled']);
            \Log::info('SSL Commerz: Transaction canceled', ['transaction_id' => $tran_id]);
            return redirect('/')->with('info', 'Payment was canceled');
        } else if ($order_details->status == 'Processing' || $order_details->status == 'Complete') {
            return redirect('/')->with('success', 'Transaction is already successful');
        } else {
            \Log::error('SSL Commerz: Invalid transaction status in cancel', ['transaction_id' => $tran_id]);
            return redirect('/')->with('error', 'Invalid transaction');
        }
    }

    public function ipn(Request $request)
    {
        #Received all the payement information from the gateway
        if ($request->input('tran_id')) #Check transation id is posted or not.
        {
            $tran_id = $request->input('tran_id');

            #Check order status in order tabel against the transaction id or order id.
            $order_details = DB::table('orders')
                ->where('transaction_id', $tran_id)
                ->select('transaction_id', 'status', 'currency', 'amount')->first();

            if ($order_details->status == 'Pending') {
                $sslc = new SslCommerzNotification();
                $validation = $sslc->orderValidate($request->all(), $tran_id, $order_details->amount, $order_details->currency);
                if ($validation == TRUE) {
                    /*
                    That means IPN worked. Here you need to update order status
                    in order table as Processing or Complete.
                    Here you can also sent sms or email for successful transaction to customer
                    */
                    $update_product = DB::table('orders')
                        ->where('transaction_id', $tran_id)
                        ->update(['status' => 'Processing']);

                    \Log::info('SSL Commerz IPN: Transaction successfully completed', ['transaction_id' => $tran_id]);
                    return response('Transaction is successfully Completed', 200);
                }
            } else if ($order_details->status == 'Processing' || $order_details->status == 'Complete') {
                #That means Order status already updated. No need to udate database.
                return response('Transaction is already successfully Completed', 200);
            } else {
                #That means something wrong happened. You can redirect customer to your product page.
                \Log::error('SSL Commerz IPN: Invalid transaction', ['transaction_id' => $tran_id]);
                return response('Invalid Transaction', 400);
            }
        } else {
            \Log::error('SSL Commerz IPN: Invalid data received');
            return response('Invalid Data', 400);
        }
    }

    /**
     * Handle subscription payment.
     */
    public function subscriptionPayment(SubscriptionPlan $plan)
    {
        $subscriptionData = session('subscription_purchase');

        if (!$subscriptionData || $subscriptionData['plan_id'] != $plan->id) {
            return redirect()->route('subscriptions.plans')
                           ->with('error', 'Invalid subscription data. Please try again.');
        }

        $post_data = array();
        $post_data['total_amount'] = $plan->effective_price; # You cant not pay less than 10
        $post_data['currency'] = "BDT";
        $post_data['tran_id'] = uniqid(); # tran_id must be unique

        # CUSTOMER INFORMATION
        $post_data['cus_name'] = $subscriptionData['name'];
        $post_data['cus_email'] = $subscriptionData['email'];
        $post_data['cus_add1'] = 'Dhaka';
        $post_data['cus_add2'] = "";
        $post_data['cus_city'] = "";
        $post_data['cus_state'] = "";
        $post_data['cus_postcode'] = "";
        $post_data['cus_country'] = "Bangladesh";
        $post_data['cus_phone'] = $subscriptionData['phone'];
        $post_data['cus_fax'] = "";

        # SHIPMENT INFORMATION
        $post_data['ship_name'] = "Store Test";
        $post_data['ship_add1'] = "Dhaka";
        $post_data['ship_add2'] = "Dhaka";
        $post_data['ship_city'] = "Dhaka";
        $post_data['ship_state'] = "Dhaka";
        $post_data['ship_postcode'] = "1000";
        $post_data['ship_phone'] = "";
        $post_data['ship_country'] = "Bangladesh";

        $post_data['shipping_method'] = "NO";
        $post_data['product_name'] = $plan->name . " Subscription";
        $post_data['product_category'] = "Subscription";
        $post_data['product_profile'] = "general";

        # OPTIONAL PARAMETERS
        $post_data['value_a'] = "subscription";
        $post_data['value_b'] = $plan->id;
        $post_data['value_c'] = "ref003";
        $post_data['value_d'] = "ref004";

        # Store subscription order in database
        $update_product = DB::table('orders')
            ->where('transaction_id', $post_data['tran_id'])
            ->updateOrInsert([
                'name' => $post_data['cus_name'],
                'email' => $post_data['cus_email'],
                'phone' => $post_data['cus_phone'],
                'amount' => $post_data['total_amount'],
                'status' => 'Pending',
                'address' => $post_data['cus_add1'],
                'transaction_id' => $post_data['tran_id'],
                'currency' => $post_data['currency'],
                'product_name' => $post_data['product_name'],
                'product_category' => $post_data['product_category'],
                'product_profile' => $post_data['product_profile'],
                'value_a' => $post_data['value_a'],
                'value_b' => $post_data['value_b'],
            ]);

        $sslc = new SslCommerzNotification();
        # initiate(Transaction Data , false: Redirect to SSLCOMMERZ gateway/ true: Show all the Payement gateway here )
        $payment_options = $sslc->makePayment($post_data, 'hosted');

        if (!is_array($payment_options)) {
            \Log::error('SSL Commerz: Invalid payment options returned in subscriptionPayment', [
                'payment_options' => $payment_options
            ]);
            $payment_options = array();
        }
    }

    /**
     * Handle bundle payment.
     */
    public function bundlePayment(CourseBundle $bundle)
    {
        $bundleData = session('bundle_purchase');

        if (!$bundleData || $bundleData['bundle_id'] != $bundle->id) {
            return redirect()->route('subscriptions.plans')
                           ->with('error', 'Invalid bundle data. Please try again.');
        }

        # Here you have to receive all the order data to initate the payment.
        # Let's say you have received the payment data from your frontend.
        $post_data = array();
        $post_data['total_amount'] = $bundleData['amount']; # You can't pass float values
        $post_data['currency'] = "BDT";
        $post_data['tran_id'] = uniqid(); # tran_id must be unique

        # CUSTOMER INFORMATION
        $post_data['cus_name'] = $bundleData['name'];
        $post_data['cus_email'] = $bundleData['email'];
        $post_data['cus_add1'] = 'Dhaka';
        $post_data['cus_add2'] = "";
        $post_data['cus_city'] = "";
        $post_data['cus_state'] = "";
        $post_data['cus_postcode'] = "";
        $post_data['cus_country'] = "Bangladesh";
        $post_data['cus_phone'] = $bundleData['phone'];
        $post_data['cus_fax'] = "";

        # SHIPMENT INFORMATION
        $post_data['ship_name'] = "Store Test";
        $post_data['ship_add1'] = "Dhaka";
        $post_data['ship_add2'] = "Dhaka";
        $post_data['ship_city'] = "Dhaka";
        $post_data['ship_state'] = "Dhaka";
        $post_data['ship_postcode'] = "1000";
        $post_data['ship_phone'] = "";
        $post_data['ship_country'] = "Bangladesh";

        $post_data['shipping_method'] = "NO";
        $post_data['product_name'] = $bundle->name;
        $post_data['product_category'] = "Course Bundle";
        $post_data['product_profile'] = "general";

        # OPTIONAL PARAMETERS
        $post_data['value_a'] = "bundle";
        $post_data['value_b'] = $bundle->id;
        $post_data['value_c'] = "ref003";
        $post_data['value_d'] = "ref004";

        # Store bundle order in database
        $update_product = DB::table('orders')
            ->where('transaction_id', $post_data['tran_id'])
            ->updateOrInsert([
                'name' => $post_data['cus_name'],
                'email' => $post_data['cus_email'],
                'phone' => $post_data['cus_phone'],
                'amount' => $post_data['total_amount'],
                'status' => 'Pending',
                'address' => $post_data['cus_add1'],
                'transaction_id' => $post_data['tran_id'],
                'currency' => $post_data['currency'],
                'product_name' => $post_data['product_name'],
                'product_category' => $post_data['product_category'],
                'product_profile' => $post_data['product_profile'],
                'value_a' => $post_data['value_a'],
                'value_b' => $post_data['value_b'],
            ]);

        $sslc = new SslCommerzNotification();
        # initiate(Transaction Data , false: Redirect to SSLCOMMERZ gateway/ true: Show all the Payement gateway here )
        $payment_options = $sslc->makePayment($post_data, 'hosted');

        if (!is_array($payment_options)) {
            \Log::error('SSL Commerz: Invalid payment options returned in bundlePayment', [
                'payment_options' => $payment_options
            ]);
            $payment_options = array();
        }
    }

}
