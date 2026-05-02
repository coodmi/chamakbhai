@extends('backend.master')

@section('title')
Create Installment Plan
@endsection

@section('content')
<div class="container-fluid">
    <!-- Page Header -->
    <div class="row mb-4">
        <div class="col-12">
            <div class="d-flex justify-content-between align-items-center">
                <h2 class="mb-0">Create Installment Plan</h2>
                <a href="{{ route('admin.installments.index') }}" class="btn btn-secondary">
                    <i class="fas fa-arrow-left"></i> Back to Plans
                </a>
            </div>
        </div>
    </div>

    <div class="row justify-content-center">
        <div class="col-lg-8">
            <div class="card">
                <div class="card-header">
                    <h5 class="card-title mb-0">Create New Installment Plan</h5>
                </div>
                <div class="card-body">
                    <form method="POST" action="{{ route('admin.installments.store') }}">
                        @csrf
                        
                        <div class="form-group">
                            <label for="order_id">Select Order</label>
                            <select name="order_id" id="order_id" class="form-control" required>
                                <option value="">Choose an order...</option>
                                @foreach($orders as $order)
                                    <option value="{{ $order->id }}" data-amount="{{ $order->amount }}">
                                        Order #{{ $order->id }} - {{ $order->name }} - {{ $order->course->title ?? 'N/A' }} - ৳{{ number_format($order->amount, 2) }}
                                    </option>
                                @endforeach
                            </select>
                            <small class="form-text text-muted">Only orders without existing installment plans are shown.</small>
                        </div>

                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="total_installments">Number of Installments</label>
                                    <select name="total_installments" id="total_installments" class="form-control" required>
                                        <option value="">Select...</option>
                                        <option value="2">2 Installments</option>
                                        <option value="3">3 Installments</option>
                                        <option value="4">4 Installments</option>
                                        <option value="6">6 Installments</option>
                                        <option value="12">12 Installments</option>
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="frequency">Payment Frequency</label>
                                    <select name="frequency" id="frequency" class="form-control" required>
                                        <option value="">Select...</option>
                                        <option value="weekly">Weekly</option>
                                        <option value="bi-weekly">Bi-weekly</option>
                                        <option value="monthly">Monthly</option>
                                    </select>
                                </div>
                            </div>
                        </div>

                        <div class="form-group">
                            <label for="start_date">First Payment Date</label>
                            <input type="date" name="start_date" id="start_date" class="form-control" 
                                   min="{{ date('Y-m-d') }}" value="{{ date('Y-m-d', strtotime('+7 days')) }}" required>
                            <small class="form-text text-muted">The date when the first installment payment is due.</small>
                        </div>

                        <div class="form-group">
                            <label for="notes">Notes (Optional)</label>
                            <textarea name="notes" id="notes" class="form-control" rows="3" 
                                      placeholder="Any additional notes about this installment plan..."></textarea>
                        </div>

                        <!-- Payment Preview -->
                        <div id="payment-preview" class="alert alert-info" style="display: none;">
                            <h6>Payment Preview:</h6>
                            <div id="preview-content"></div>
                        </div>

                        <div class="form-group">
                            <button type="submit" class="btn btn-primary">
                                <i class="fas fa-save"></i> Create Installment Plan
                            </button>
                            <a href="{{ route('admin.installments.index') }}" class="btn btn-secondary">
                                Cancel
                            </a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const orderSelect = document.getElementById('order_id');
    const installmentsSelect = document.getElementById('total_installments');
    const frequencySelect = document.getElementById('frequency');
    const startDateInput = document.getElementById('start_date');
    const previewDiv = document.getElementById('payment-preview');
    const previewContent = document.getElementById('preview-content');

    function updatePreview() {
        const selectedOrder = orderSelect.selectedOptions[0];
        const installments = installmentsSelect.value;
        const frequency = frequencySelect.value;
        const startDate = startDateInput.value;

        if (selectedOrder && installments && frequency && startDate) {
            const amount = parseFloat(selectedOrder.dataset.amount);
            const installmentAmount = (amount / parseInt(installments)).toFixed(2);
            
            let html = `
                <p><strong>Total Amount:</strong> ৳${amount.toLocaleString()}</p>
                <p><strong>Installment Amount:</strong> ৳${parseFloat(installmentAmount).toLocaleString()} each</p>
                <p><strong>Payment Schedule:</strong> ${installments} payments, ${frequency}</p>
                <p><strong>First Payment:</strong> ${new Date(startDate).toLocaleDateString()}</p>
            `;
            
            previewContent.innerHTML = html;
            previewDiv.style.display = 'block';
        } else {
            previewDiv.style.display = 'none';
        }
    }

    orderSelect.addEventListener('change', updatePreview);
    installmentsSelect.addEventListener('change', updatePreview);
    frequencySelect.addEventListener('change', updatePreview);
    startDateInput.addEventListener('change', updatePreview);
});
</script>
@endsection
