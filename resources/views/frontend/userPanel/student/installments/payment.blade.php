@extends('frontend.userPanel.student.studentLayout')

@section('title', 'Make Payment')

@section('content')
<div class="container-fluid">
    <!-- Page Header -->
    <div class="row mb-4">
        <div class="col-12">
            <div class="d-flex justify-content-between align-items-center">
                <h2 class="mb-0">Make Payment</h2>
                <nav aria-label="breadcrumb">
                    <ol class="breadcrumb mb-0">
                        <li class="breadcrumb-item"><a href="{{ route('studentDashboard') }}">Dashboard</a></li>
                        <li class="breadcrumb-item"><a href="{{ route('installments.index') }}">Installments</a></li>
                        <li class="breadcrumb-item active">Make Payment</li>
                    </ol>
                </nav>
            </div>
        </div>
    </div>

    <div class="row justify-content-center">
        <div class="col-lg-8">
            <!-- Payment Summary Card -->
            <div class="card border-primary mb-4">
                <div class="card-header bg-primary text-white">
                    <h5 class="card-title mb-0">
                        <i class="fas fa-credit-card"></i> Payment Summary
                    </h5>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-6">
                            <h6 class="text-muted">Course Information</h6>
                            <p class="mb-1"><strong>Course:</strong> {{ $payment->installmentPlan->course->title }}</p>
                            <p class="mb-1"><strong>Installment #:</strong> {{ $payment->installment_number }} of {{ $payment->installmentPlan->total_installments }}</p>
                            <p class="mb-3"><strong>Due Date:</strong> 
                                {{ $payment->due_date->format('M d, Y') }}
                                @if($payment->due_date->isPast())
                                    <span class="badge badge-danger ml-1">Overdue</span>
                                @elseif($payment->due_date->isToday())
                                    <span class="badge badge-warning ml-1">Due Today</span>
                                @endif
                            </p>
                        </div>
                        <div class="col-md-6">
                            <h6 class="text-muted">Payment Details</h6>
                            <div class="payment-breakdown">
                                <div class="d-flex justify-content-between mb-2">
                                    <span>Installment Amount:</span>
                                    <span>৳{{ number_format($payment->amount, 2) }}</span>
                                </div>
                                @if($payment->paid_amount > 0)
                                <div class="d-flex justify-content-between mb-2 text-success">
                                    <span>Already Paid:</span>
                                    <span>৳{{ number_format($payment->paid_amount, 2) }}</span>
                                </div>
                                @endif
                                <div class="d-flex justify-content-between mb-2">
                                    <span>Remaining Amount:</span>
                                    <span class="font-weight-bold">৳{{ number_format($payment->remaining_amount, 2) }}</span>
                                </div>
                                <div class="d-flex justify-content-between mb-2 text-muted">
                                    <span>Processing Fee (2.5%):</span>
                                    <span>৳{{ number_format($payment->remaining_amount * 0.025, 2) }}</span>
                                </div>
                                <hr>
                                <div class="d-flex justify-content-between">
                                    <span class="font-weight-bold">Total Payable:</span>
                                    <span class="font-weight-bold text-primary">৳{{ number_format($payment->remaining_amount * 1.025, 2) }}</span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Payment Method Card -->
            <div class="card">
                <div class="card-header">
                    <h5 class="card-title mb-0">
                        <i class="fas fa-payment"></i> Payment Method
                    </h5>
                </div>
                <div class="card-body">
                    <div class="payment-methods mb-4">
                        <div class="row">
                            <div class="col-md-4 mb-3">
                                <div class="payment-option text-center p-3 border rounded">
                                    <i class="fas fa-credit-card fa-2x text-primary mb-2"></i>
                                    <h6>Credit/Debit Card</h6>
                                    <small class="text-muted">Visa, MasterCard, American Express</small>
                                </div>
                            </div>
                            <div class="col-md-4 mb-3">
                                <div class="payment-option text-center p-3 border rounded">
                                    <i class="fas fa-mobile-alt fa-2x text-success mb-2"></i>
                                    <h6>Mobile Banking</h6>
                                    <small class="text-muted">bKash, Rocket, Nagad</small>
                                </div>
                            </div>
                            <div class="col-md-4 mb-3">
                                <div class="payment-option text-center p-3 border rounded">
                                    <i class="fas fa-university fa-2x text-info mb-2"></i>
                                    <h6>Internet Banking</h6>
                                    <small class="text-muted">All major banks</small>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Payment Form -->
                    <form action="{{ route('installment.payment.process', $payment->id) }}" method="POST">
                        @csrf
                        <div class="row">
                            <div class="col-12">
                                <div class="alert alert-info">
                                    <i class="fas fa-info-circle"></i>
                                    <strong>Secure Payment:</strong> Your payment is processed through SSL Commerz, a secure payment gateway. Your financial information is encrypted and protected.
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="customer_name">Full Name</label>
                                    <input type="text" class="form-control" id="customer_name" 
                                           value="{{ $payment->installmentPlan->student->name }}" readonly>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="customer_email">Email Address</label>
                                    <input type="email" class="form-control" id="customer_email" 
                                           value="{{ $payment->installmentPlan->student->email }}" readonly>
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="customer_phone">Phone Number</label>
                                    <input type="text" class="form-control" id="customer_phone" 
                                           value="{{ $payment->installmentPlan->student->phone }}" readonly>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="amount">Amount to Pay</label>
                                    <input type="text" class="form-control" id="amount" 
                                           value="৳{{ number_format($payment->remaining_amount * 1.025, 2) }}" readonly>
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-12">
                                <div class="form-check mb-3">
                                    <input class="form-check-input" type="checkbox" id="terms_agree" required>
                                    <label class="form-check-label" for="terms_agree">
                                        I agree to the <a href="#" target="_blank">Terms and Conditions</a> and <a href="#" target="_blank">Privacy Policy</a>
                                    </label>
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-12">
                                <div class="d-flex justify-content-between">
                                    <a href="{{ route('student.installments.show', $payment->installment_plan_id) }}" class="btn btn-secondary">
                                        <i class="fas fa-arrow-left"></i> Back to Plan
                                    </a>
                                    <button type="submit" class="btn btn-primary btn-lg">
                                        <i class="fas fa-lock"></i> Proceed to Payment
                                    </button>
                                </div>
                            </div>
                        </div>
                    </form>
                </div>
            </div>

            <!-- Security Notice -->
            <div class="card mt-4 border-success">
                <div class="card-body">
                    <div class="row align-items-center">
                        <div class="col-md-2 text-center">
                            <i class="fas fa-shield-alt fa-3x text-success"></i>
                        </div>
                        <div class="col-md-10">
                            <h6 class="text-success mb-1">Secure & Protected</h6>
                            <p class="mb-0 text-muted">
                                Your payment information is encrypted using 256-bit SSL encryption. 
                                We do not store your credit card details on our servers.
                            </p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
.payment-option {
    transition: all 0.3s ease;
    cursor: pointer;
}

.payment-option:hover {
    border-color: #007bff !important;
    box-shadow: 0 4px 8px rgba(0,123,255,0.1);
    transform: translateY(-2px);
}

.payment-breakdown {
    background-color: #f8f9fa;
    padding: 15px;
    border-radius: 5px;
}

.badge-success { background-color: #28a745; }
.badge-warning { background-color: #ffc107; color: #212529; }
.badge-danger { background-color: #dc3545; }
.badge-info { background-color: #17a2b8; }
</style>
@endsection
