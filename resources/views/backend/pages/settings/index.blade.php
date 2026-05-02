@extends('backend.master')

@section('title', 'System Settings')

@push('style')
<style>
    /* AdminLTE Compatible Settings Styles */
    .content-wrapper {
        background-color: #f4f4f4;
    }
    
    .settings-container {
        padding: 15px;
    }
    
    .settings-card {
        background: white;
        border: 1px solid #dee2e6;
        border-radius: 0.25rem;
        box-shadow: 0 0 1px rgba(0,0,0,.125), 0 1px 3px rgba(0,0,0,.2);
        margin-bottom: 1.5rem;
    }
    
    .settings-header {
        background: #007bff;
        color: white;
        padding: 0.75rem 1rem;
        border-bottom: 1px solid #dee2e6;
        border-radius: 0.25rem 0.25rem 0 0;
    }
    
    .settings-header h5 {
        margin: 0;
        font-weight: 500;
        font-size: 1.1rem;
    }
    
    .settings-body {
        padding: 1.5rem;
    }
    
    .form-group label {
        font-weight: 500;
        color: #495057;
        margin-bottom: 0.5rem;
    }
    
    .form-control {
        border: 1px solid #ced4da;
        border-radius: 0.25rem;
        padding: 0.375rem 0.75rem;
        transition: border-color 0.15s ease-in-out, box-shadow 0.15s ease-in-out;
    }
    
    .form-control:focus {
        border-color: #80bdff;
        box-shadow: 0 0 0 0.2rem rgba(0, 123, 255, 0.25);
    }
    
    .input-group-text {
        background: #e9ecef;
        border: 1px solid #ced4da;
        color: #495057;
        font-weight: 400;
    }
    
    .commission-calculator {
        background: #fff3cd;
        border: 1px solid #ffeaa7;
        border-radius: 0.25rem;
        padding: 1rem;
        margin-top: 1rem;
    }
    
    .calculator-input {
        border: 1px solid #ffc107;
        border-radius: 0.25rem;
        background: white;
    }
    
    .calculator-result {
        background: white;
        border-radius: 0.25rem;
        padding: 1rem;
        border: 1px solid #ffc107;
    }
    
    .btn-save {
        background-color: #28a745;
        border-color: #28a745;
        color: white;
        padding: 0.375rem 1.5rem;
        border-radius: 0.25rem;
        font-weight: 400;
    }
    
    .btn-save:hover {
        background-color: #218838;
        border-color: #1e7e34;
        color: white;
    }
    
    .btn-reset {
        background-color: #dc3545;
        border-color: #dc3545;
        color: white;
        padding: 0.375rem 1.5rem;
        border-radius: 0.25rem;
        font-weight: 400;
    }
    
    .btn-reset:hover {
        background-color: #c82333;
        border-color: #bd2130;
        color: white;
    }
    
    .alert {
        border: 1px solid transparent;
        border-radius: 0.25rem;
        padding: 0.75rem 1.25rem;
    }
    
    .section-divider {
        height: 1px;
        background: #dee2e6;
        margin: 1.5rem 0;
        border: none;
    }
    
    .page-header {
        background: white;
        padding: 1rem;
        margin-bottom: 1.5rem;
        border: 1px solid #dee2e6;
        border-radius: 0.25rem;
        box-shadow: 0 0 1px rgba(0,0,0,.125), 0 1px 3px rgba(0,0,0,.2);
    }
    
    .page-header h2 {
        color: #495057;
        font-size: 1.5rem;
        font-weight: 500;
        margin-bottom: 0.25rem;
    }
    
    .btn-outline-primary {
        color: #007bff;
        border-color: #007bff;
    }
    
    .btn-outline-primary:hover {
        color: white;
        background-color: #007bff;
        border-color: #007bff;
    }
    
    /* Custom switches - AdminLTE style */
    .custom-switch .custom-control-label::before {
        left: -2.25rem;
        width: 1.75rem;
        height: 1rem;
        background-color: #adb5bd;
        border-radius: 0.5rem;
        border: none;
    }
    
    .custom-switch .custom-control-input:checked ~ .custom-control-label::before {
        background-color: #007bff;
    }
    
    .custom-switch .custom-control-label::after {
        top: calc(0.25rem + 2px);
        left: calc(-2.25rem + 2px);
        width: calc(1rem - 4px);
        height: calc(1rem - 4px);
        background-color: white;
        border-radius: 0.5rem;
    }
    
    .text-muted {
        color: #6c757d !important;
    }
    
    .small {
        font-size: 0.875rem;
    }
</style>
@endpush

@section('content')
<div class="settings-container">
    <!-- Page Header -->
    <div class="page-header">
        <div class="d-flex justify-content-between align-items-center">
            <div>
                <h2 class="mb-1">System Settings</h2>
                <p class="text-muted mb-0 small">Configure your platform settings and commission rates</p>
            </div>
            <a href="{{ route('home') }}" class="btn btn-outline-primary">
                <i class="fas fa-arrow-left"></i> Back to Dashboard
            </a>
        </div>
    </div>

    @if(session('success'))
    <div class="alert alert-success alert-dismissible fade show" role="alert">
        <i class="fas fa-check-circle"></i> {{ session('success') }}
        <button type="button" class="close" data-dismiss="alert">
            <span>&times;</span>
        </button>
    </div>
    @endif

    @if(session('error'))
    <div class="alert alert-danger alert-dismissible fade show" role="alert">
        <i class="fas fa-exclamation-circle"></i> {{ session('error') }}
        <button type="button" class="close" data-dismiss="alert">
            <span>&times;</span>
        </button>
    </div>
    @endif

    <form action="{{ route('admin.settings.update') }}" method="POST" id="settingsForm">
        @csrf
        
        <div class="row">
            <!-- Payment Settings -->
            <div class="col-lg-8 col-xl-9">
                <div class="settings-card">
                    <div class="settings-header">
                        <h5><i class="fas fa-credit-card"></i> Payment & Commission Settings</h5>
                    </div>
                    <div class="settings-body">
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="ssl_commission_percentage">
                                        SSL Commerce Commission Percentage
                                        <i class="fas fa-info-circle text-info" data-toggle="tooltip" 
                                           title="Percentage of commission deducted by SSL Commerce from total earnings"></i>
                                    </label>
                                    <div class="input-group">
                                        <input type="number" 
                                               class="form-control @error('ssl_commission_percentage') is-invalid @enderror" 
                                               id="ssl_commission_percentage" 
                                               name="ssl_commission_percentage" 
                                               value="{{ old('ssl_commission_percentage', $paymentSettings['ssl_commission_percentage']->value ?? '2.5') }}"
                                               min="0" 
                                               max="100" 
                                               step="0.1"
                                               required>
                                        <div class="input-group-append">
                                            <span class="input-group-text">%</span>
                                        </div>
                                    </div>
                                    @error('ssl_commission_percentage')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                    <small class="form-text text-muted">
                                        Current commission rate applied to all earnings
                                    </small>
                                </div>
                            </div>
                            
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="site_currency">Site Currency</label>
                                    <select class="form-control @error('site_currency') is-invalid @enderror" 
                                            id="site_currency" 
                                            name="site_currency">
                                        <option value="BDT" {{ (old('site_currency', $generalSettings['site_currency']->value ?? 'BDT') === 'BDT') ? 'selected' : '' }}>BDT - Bangladeshi Taka</option>
                                        <option value="USD" {{ (old('site_currency', $generalSettings['site_currency']->value ?? 'BDT') === 'USD') ? 'selected' : '' }}>USD - US Dollar</option>
                                        <option value="EUR" {{ (old('site_currency', $generalSettings['site_currency']->value ?? 'BDT') === 'EUR') ? 'selected' : '' }}>EUR - Euro</option>
                                        <option value="GBP" {{ (old('site_currency', $generalSettings['site_currency']->value ?? 'BDT') === 'GBP') ? 'selected' : '' }}>GBP - British Pound</option>
                                    </select>
                                    @error('site_currency')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                        </div>
                        
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="currency_symbol">Currency Symbol</label>
                                    <input type="text" 
                                           class="form-control @error('currency_symbol') is-invalid @enderror" 
                                           id="currency_symbol" 
                                           name="currency_symbol" 
                                           value="{{ old('currency_symbol', $generalSettings['currency_symbol']->value ?? '৳') }}"
                                           maxlength="5"
                                           required>
                                    @error('currency_symbol')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                    <small class="form-text text-muted">
                                        Symbol displayed with monetary values
                                    </small>
                                </div>
                            </div>
                            
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="trainer_commission_percentage">
                                        Trainer Commission Percentage
                                        <i class="fas fa-info-circle text-info" data-toggle="tooltip" 
                                           title="Percentage of student payments that trainers receive as commission"></i>
                                    </label>
                                    <div class="input-group">
                                        <input type="number" 
                                               class="form-control @error('trainer_commission_percentage') is-invalid @enderror" 
                                               id="trainer_commission_percentage" 
                                               name="trainer_commission_percentage" 
                                               value="{{ old('trainer_commission_percentage', $paymentSettings['trainer_commission_percentage']->value ?? '30') }}"
                                               min="0" 
                                               max="100" 
                                               step="0.1"
                                               required>
                                        <div class="input-group-append">
                                            <span class="input-group-text">%</span>
                                        </div>
                                    </div>
                                    @error('trainer_commission_percentage')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                    <small class="form-text text-muted">
                                        Commission trainers earn from student payments (calculated after SSL fees)
                                    </small>
                                </div>
                            </div>
                        </div>
                        
                        <!-- Commission Calculator -->
                        <div class="commission-calculator">
                            <h6 class="mb-3"><i class="fas fa-calculator"></i> Commission Calculator</h6>
                            <div class="row">
                                <div class="col-md-6">
                                    <label for="calc_amount">Test Amount</label>
                                    <div class="input-group">
                                        <div class="input-group-prepend">
                                            <span class="input-group-text" id="currency-symbol-display">৳</span>
                                        </div>
                                        <input type="number" class="calculator-input form-control" id="calc_amount" placeholder="Enter amount" value="1000">
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <label>Commission Breakdown</label>
                                    <div class="calculator-result">
                                        <div class="d-flex justify-content-between mb-1">
                                            <span>Gross Amount:</span>
                                            <span id="gross-amount">৳1,000</span>
                                        </div>
                                        <div class="d-flex justify-content-between mb-1">
                                            <span>Commission:</span>
                                            <span id="commission-amount">৳25</span>
                                        </div>
                                        <hr class="my-2">
                                        <div class="d-flex justify-content-between font-weight-bold">
                                            <span>Net Amount:</span>
                                            <span id="net-amount">৳975</span>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Dashboard Settings -->
                <div class="settings-card">
                    <div class="settings-header">
                        <h5><i class="fas fa-tachometer-alt"></i> Dashboard Settings</h5>
                    </div>
                    <div class="settings-body">
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="admin_dashboard_theme">Dashboard Theme</label>
                                    <select class="form-control @error('admin_dashboard_theme') is-invalid @enderror" 
                                            id="admin_dashboard_theme" 
                                            name="admin_dashboard_theme">
                                        <option value="modern" {{ (old('admin_dashboard_theme', $dashboardSettings['admin_dashboard_theme']->value ?? 'modern') === 'modern') ? 'selected' : '' }}>Modern</option>
                                        <option value="classic" {{ (old('admin_dashboard_theme', $dashboardSettings['admin_dashboard_theme']->value ?? 'modern') === 'classic') ? 'selected' : '' }}>Classic</option>
                                        <option value="dark" {{ (old('admin_dashboard_theme', $dashboardSettings['admin_dashboard_theme']->value ?? 'modern') === 'dark') ? 'selected' : '' }}>Dark</option>
                                    </select>
                                    @error('admin_dashboard_theme')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                            
                            <div class="col-md-6">
                                <div class="form-group">
                                    <div class="custom-control custom-switch mt-4">
                                        <input type="checkbox" 
                                               class="custom-control-input" 
                                               id="show_commission_in_stats" 
                                               name="show_commission_in_stats" 
                                               {{ old('show_commission_in_stats', $dashboardSettings['show_commission_in_stats']->value ?? true) ? 'checked' : '' }}>
                                        <label class="custom-control-label" for="show_commission_in_stats">
                                            Show Commission Details in Dashboard
                                        </label>
                                    </div>
                                    <small class="form-text text-muted">
                                        Display commission information and calculations in dashboard statistics
                                    </small>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Settings Summary -->
            <div class="col-lg-4 col-xl-3">
                <div class="settings-card">
                    <div class="settings-header">
                        <h5><i class="fas fa-chart-line"></i> Current Settings</h5>
                    </div>
                    <div class="settings-body">
                        <div class="mb-3">
                            <h6 class="text-muted">SSL Commission Rate</h6>
                            <h4 class="text-primary">{{ $paymentSettings['ssl_commission_percentage']->value ?? '2.5' }}%</h4>
                        </div>
                        
                        <div class="mb-3">
                            <h6 class="text-muted">Trainer Commission Rate</h6>
                            <h4 class="text-success">{{ $paymentSettings['trainer_commission_percentage']->value ?? '30' }}%</h4>
                        </div>
                        
                        <div class="mb-3">
                            <h6 class="text-muted">Currency</h6>
                            <h5>{{ $generalSettings['currency_symbol']->value ?? '৳' }} {{ $generalSettings['site_currency']->value ?? 'BDT' }}</h5>
                        </div>
                        
                        <div class="mb-3">
                            <h6 class="text-muted">Dashboard Theme</h6>
                            <span class="badge badge-info">{{ ucfirst($dashboardSettings['admin_dashboard_theme']->value ?? 'modern') }}</span>
                        </div>
                        
                        <div class="section-divider"></div>
                        
                        <div class="text-center">
                            <button type="submit" class="btn btn-save btn-block mb-2">
                                <i class="fas fa-save"></i> Save Settings
                            </button>
                            
                            <button type="button" class="btn btn-reset btn-block" onclick="resetToDefault()">
                                <i class="fas fa-undo"></i> Reset to Default
                            </button>
                        </div>
                        
                        <div class="mt-3">
                            <small class="text-muted">
                                <i class="fas fa-info-circle"></i> Changes will be applied immediately across the platform.
                            </small>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </form>
</div>
@endsection

@push('script')
<script>
$(document).ready(function() {
    // Initialize tooltips
    $('[data-toggle="tooltip"]').tooltip();
    
    // Commission calculator
    function calculateCommission() {
        const amount = parseFloat($('#calc_amount').val()) || 0;
        const commissionRate = parseFloat($('#ssl_commission_percentage').val()) || 0;
        const currencySymbol = $('#currency_symbol').val() || '৳';
        
        const commission = (amount * commissionRate) / 100;
        const netAmount = amount - commission;
        
        $('#currency-symbol-display').text(currencySymbol);
        $('#gross-amount').text(currencySymbol + amount.toLocaleString());
        $('#commission-amount').text(currencySymbol + commission.toLocaleString());
        $('#net-amount').text(currencySymbol + netAmount.toLocaleString());
    }
    
    // Update calculator when inputs change
    $('#calc_amount, #ssl_commission_percentage, #currency_symbol').on('input', calculateCommission);
    
    // Initial calculation
    calculateCommission();
    
    // Form validation
    $('#settingsForm').on('submit', function(e) {
        const commissionRate = parseFloat($('#ssl_commission_percentage').val());
        
        if (commissionRate < 0 || commissionRate > 100) {
            e.preventDefault();
            alert('Commission percentage must be between 0 and 100');
            $('#ssl_commission_percentage').focus();
            return false;
        }
        
        // Show loading state
        $('button[type="submit"]').html('<i class="fas fa-spinner fa-spin"></i> Saving...').prop('disabled', true);
    });
    
    // Auto-save draft (save to localStorage)
    $('#settingsForm input, #settingsForm select').on('change', function() {
        const formData = $('#settingsForm').serialize();
        localStorage.setItem('settings_draft', formData);
    });
    
    // Load draft if exists
    const draft = localStorage.getItem('settings_draft');
    if (draft && !$('.alert-success').length) {
        // Show draft indicator
        $('.settings-container').prepend(`
            <div class="alert alert-info alert-dismissible fade show" role="alert">
                <i class="fas fa-edit"></i> You have unsaved changes. 
                <button type="button" class="btn btn-sm btn-outline-info ml-2" onclick="loadDraft()">Load Draft</button>
                <button type="button" class="close" data-dismiss="alert">
                    <span>&times;</span>
                </button>
            </div>
        `);
    }
});

// Reset to default function
function resetToDefault() {
    if (confirm('Are you sure you want to reset all settings to default values? This cannot be undone.')) {
        $.post('{{ route('admin.settings.reset-default') }}', {
            _token: '{{ csrf_token() }}'
        }, function(response) {
            location.reload();
        }).fail(function() {
            alert('Failed to reset settings. Please try again.');
        });
    }
}

// Load draft function
function loadDraft() {
    const draft = localStorage.getItem('settings_draft');
    if (draft) {
        const params = new URLSearchParams(draft);
        params.forEach((value, key) => {
            const element = $(`[name="${key}"]`);
            if (element.attr('type') === 'checkbox') {
                element.prop('checked', value === 'on');
            } else {
                element.val(value);
            }
        });
        
        // Recalculate commission
        $('#calc_amount, #ssl_commission_percentage, #currency_symbol').trigger('input');
        
        // Remove draft alert
        $('.alert-info').fadeOut();
    }
}

// Clear draft on successful save
@if(session('success'))
localStorage.removeItem('settings_draft');
@endif
</script>
@endpush