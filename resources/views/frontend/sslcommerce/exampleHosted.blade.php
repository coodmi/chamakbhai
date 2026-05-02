@extends('frontend.master')

@section('title', 'Checkout - ' . $course->title)

@push('style')
<style>
    :root {
        --primary-color: #9144ff;
        --primary-light: rgba(145, 68, 255, 0.1);
        --primary-dark: #7c3aed;
        --success-color: #10b981;
        --warning-color: #f59e0b;
        --danger-color: #ef4444;
        --glass-bg: rgba(255, 255, 255, 0.1);
        --glass-border: rgba(255, 255, 255, 0.2);
        --text-primary: #1f2937;
        --text-secondary: #6b7280;
        --text-muted: #9ca3af;
        --bg-light: #f8fafc;
        --bg-white: #ffffff;
        --border-light: #e5e7eb;
        --shadow-sm: 0 1px 2px 0 rgba(0, 0, 0, 0.05);
        --shadow-md: 0 4px 6px -1px rgba(0, 0, 0, 0.1), 0 2px 4px -1px rgba(0, 0, 0, 0.06);
        --shadow-lg: 0 10px 15px -3px rgba(0, 0, 0, 0.1), 0 4px 6px -2px rgba(0, 0, 0, 0.05);
    }

    .required-indicator {
        color: var(--danger-color);
        font-weight: bold;
        margin-left: 2px;
    }

    .checkout-page {
        background: var(--bg-light);
        min-height: 100vh;
        padding: 0;
    }

    .checkout-hero {
        background: var(--bg-white);
        border-bottom: 1px solid var(--border-light);
        padding: 40px 0;
        position: relative;
        overflow: hidden;
    }

    .checkout-hero::before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        height: 4px;
        background: linear-gradient(90deg, var(--primary-color), var(--primary-dark));
    }

    .checkout-header {
        text-align: center;
        margin-bottom: 32px;
    }

    .checkout-title {
        font-size: 2.5rem;
        font-weight: 800;
        color: var(--text-primary);
        margin-bottom: 12px;
        line-height: 1.2;
    }

    .checkout-subtitle {
        font-size: 1.125rem;
        color: var(--text-secondary);
        font-weight: 400;
    }

    .checkout-content {
        padding: 48px 0;
    }

    .checkout-grid {
        display: grid;
        grid-template-columns: 1fr 400px;
        gap: 48px;
        max-width: 1200px;
        margin: 0 auto;
        padding: 0 24px;
    }

    /* Course Summary Card Styles */
    .course-summary-card {
        background: var(--bg-white);
        border-radius: 20px;
        padding: 0;
        box-shadow: var(--shadow-lg);
        border: 1px solid var(--border-light);
        overflow: hidden;
        margin-bottom: 32px;
    }

    .course-header {
        display: flex;
        gap: 24px;
        padding: 32px;
    }

    .course-image {
        position: relative;
        flex-shrink: 0;
        width: 200px;
        height: 140px;
        border-radius: 16px;
        overflow: hidden;
        box-shadow: var(--shadow-md);
    }

    .course-thumbnail {
        width: 100%;
        height: 100%;
        object-fit: cover;
        transition: transform 0.3s ease;
    }

    .course-overlay {
        position: absolute;
        top: 50%;
        left: 50%;
        transform: translate(-50%, -50%);
        background: rgba(0, 0, 0, 0.7);
        border-radius: 50%;
        width: 48px;
        height: 48px;
        display: flex;
        align-items: center;
        justify-content: center;
        opacity: 0;
        transition: opacity 0.3s ease;
    }

    .course-image:hover .course-overlay {
        opacity: 1;
    }

    .course-overlay i {
        color: white;
        font-size: 20px;
    }

    .course-info {
        flex: 1;
        min-width: 0;
    }

    .course-title {
        font-size: 1.75rem;
        font-weight: 700;
        color: var(--text-primary);
        margin-bottom: 16px;
        line-height: 1.3;
    }

    .course-rating {
        display: flex;
        align-items: center;
        gap: 12px;
        margin-bottom: 20px;
    }

    .rating-stars {
        display: flex;
        gap: 2px;
    }

    .rating-stars i {
        color: #fbbf24;
        font-size: 14px;
    }

    .rating-text {
        font-size: 14px;
        color: var(--text-secondary);
        font-weight: 500;
    }

    .course-meta-grid {
        display: grid;
        grid-template-columns: repeat(2, 1fr);
        gap: 16px;
        margin-bottom: 20px;
    }

    .meta-item {
        display: flex;
        align-items: flex-start;
        gap: 12px;
    }

    .meta-icon {
        width: 20px;
        height: 20px;
        display: flex;
        align-items: center;
        justify-content: center;
        background: var(--primary-light);
        border-radius: 6px;
        flex-shrink: 0;
        margin-top: 2px;
    }

    .meta-icon i {
        color: var(--primary-color);
        font-size: 12px;
    }

    .meta-content {
        flex: 1;
        min-width: 0;
    }

    .meta-label {
        font-size: 12px;
        color: var(--text-muted);
        font-weight: 500;
        text-transform: uppercase;
        letter-spacing: 0.5px;
        margin-bottom: 2px;
    }

    .meta-value {
        font-size: 14px;
        color: var(--text-primary);
        font-weight: 600;
    }



    /* Payment Options Card */
    .payment-options-card,
    .coupon-card,
    .price-summary-card,
    .customer-info-card,
    .checkout-form-card {
        background: var(--bg-white);
        border-radius: 20px;
        padding: 24px;
        box-shadow: var(--shadow-lg);
        border: 1px solid var(--border-light);
        margin-bottom: 24px;
    }

    .card-title {
        font-size: 1.25rem;
        font-weight: 700;
        color: var(--text-primary);
        margin-bottom: 20px;
        display: flex;
        align-items: center;
        gap: 12px;
    }

    .card-title i {
        color: var(--primary-color);
        font-size: 1.1rem;
    }

    /* Payment Methods */
    .payment-methods {
        display: flex;
        flex-direction: column;
        gap: 16px;
    }

    .payment-method {
        border: 2px solid var(--border-light);
        border-radius: 16px;
        padding: 20px;
        padding-right: 60px; /* Add extra padding to prevent overlap with radio button */
        cursor: pointer;
        transition: all 0.3s ease;
        position: relative;
    }

    .payment-method:hover {
        border-color: var(--primary-color);
        background: var(--primary-light);
    }

    .payment-method.selected {
        border-color: var(--primary-color);
        background: var(--primary-light);
    }

    .payment-method input[type="radio"] {
        position: absolute;
        top: 20px;
        right: 20px;
        width: 20px;
        height: 20px;
        accent-color: var(--primary-color);
        cursor: pointer;
        z-index: 2; /* Ensure radio button is above other content */
    }

    .payment-content {
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 16px;
        margin-right: 0; /* Remove any margin that might cause overlap */
    }

    .payment-header {
        display: flex;
        align-items: center;
        gap: 16px;
        flex: 1;
    }

    .payment-icon {
        width: 40px;
        height: 40px;
        background: var(--primary-color);
        border-radius: 12px;
        display: flex;
        align-items: center;
        justify-content: center;
        flex-shrink: 0;
    }

    .payment-icon i {
        color: white;
        font-size: 18px;
    }

    .payment-info {
        flex: 1;
    }

    .payment-title {
        font-size: 1.1rem;
        font-weight: 600;
        color: var(--text-primary);
        margin-bottom: 4px;
    }

    .payment-description {
        font-size: 14px;
        color: var(--text-secondary);
    }

    .payment-amount {
        font-size: 1.25rem;
        font-weight: 700;
        color: var(--primary-color);
        flex-shrink: 0;
        max-width: calc(100% - 40px); /* Ensure it doesn't overlap with radio button */
        text-align: right;
    }

    /* Installment Details */
    .installment-details {
        margin-top: 20px;
        padding: 24px;
        background: linear-gradient(135deg, #f8f4ff 0%, #f0f9ff 100%);
        border: 1px solid rgba(145, 68, 255, 0.2);
        border-radius: 16px;
        display: none;
    }

    .installment-details.show {
        display: block;
        animation: slideDown 0.3s ease-out;
    }

    @keyframes slideDown {
        from {
            opacity: 0;
            transform: translateY(-10px);
        }
        to {
            opacity: 1;
            transform: translateY(0);
        }
    }

    .schedule-header {
        display: flex;
        align-items: center;
        gap: 12px;
        margin-bottom: 20px;
        color: var(--primary-color);
        font-weight: 600;
        font-size: 1.1rem;
    }

    .schedule-header i {
        font-size: 1.2rem;
    }

    .schedule-items {
        display: flex;
        flex-direction: column;
        gap: 16px;
        margin-bottom: 20px;
    }

    .schedule-item {
        display: flex;
        justify-content: space-between;
        align-items: flex-start;
        padding: 16px;
        background: rgba(255, 255, 255, 0.8);
        border-radius: 12px;
        border: 1px solid rgba(145, 68, 255, 0.1);
        transition: all 0.3s ease;
    }

    .schedule-item:hover {
        background: rgba(255, 255, 255, 0.95);
        border-color: rgba(145, 68, 255, 0.2);
        transform: translateY(-2px);
        box-shadow: 0 4px 12px rgba(145, 68, 255, 0.1);
    }

    .schedule-item.current-payment {
        border-color: var(--success-color);
        background: rgba(16, 185, 129, 0.05);
    }

    .schedule-item.upcoming-payment {
        border-color: var(--primary-color);
        background: rgba(145, 68, 255, 0.05);
    }

    .schedule-info {
        display: flex;
        flex-direction: column;
        gap: 4px;
        flex: 1;
    }

    .schedule-label {
        font-weight: 600;
        color: var(--text-primary);
        display: flex;
        align-items: center;
        gap: 8px;
        font-size: 1rem;
    }

    .schedule-label i {
        font-size: 0.9rem;
    }

    .current-payment .schedule-label {
        color: var(--success-color);
    }

    .upcoming-payment .schedule-label {
        color: var(--primary-color);
    }

    .schedule-date {
        font-size: 0.9rem;
        color: var(--text-secondary);
        font-weight: 500;
    }

    .schedule-description {
        font-size: 0.85rem;
        color: var(--text-muted);
        font-style: italic;
    }

    .schedule-amount {
        font-size: 1.25rem;
        font-weight: 700;
        color: var(--primary-color);
        flex-shrink: 0;
    }

    .installment-note {
        display: flex;
        align-items: center;
        gap: 8px;
        padding: 12px 16px;
        background: rgba(145, 68, 255, 0.1);
        border-radius: 8px;
        font-size: 0.9rem;
        color: var(--primary-color);
        border: 1px solid rgba(145, 68, 255, 0.2);
    }

    .installment-note i {
        font-size: 1rem;
        flex-shrink: 0;
    }

    /* Installment Summary */
    .installment-summary {
        background: rgba(145, 68, 255, 0.05);
        border-radius: 12px;
        padding: 16px;
        margin-bottom: 20px;
        border: 1px solid rgba(145, 68, 255, 0.1);
    }

    .summary-row {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 8px;
    }

    .summary-row:last-child {
        margin-bottom: 0;
    }

    .summary-label {
        font-size: 14px;
        color: var(--text-secondary);
    }

    .summary-value {
        font-weight: 600;
        color: var(--text-primary);
    }

    /* Installment Benefits */
    .installment-benefits {
        margin: 20px 0;
        padding: 16px;
        background: rgba(16, 185, 129, 0.05);
        border-radius: 12px;
        border: 1px solid rgba(16, 185, 129, 0.1);
    }

    .benefit-item {
        display: flex;
        align-items: center;
        gap: 12px;
        margin-bottom: 12px;
        font-size: 14px;
        color: var(--text-primary);
    }

    .benefit-item:last-child {
        margin-bottom: 0;
    }

    .benefit-item i {
        color: #10b981;
        font-size: 16px;
        flex-shrink: 0;
    }

    .discount-applied {
        color: #059669;
        font-weight: 600;
    }
        background: var(--primary-light);
        border-radius: 16px;
        border: 1px solid rgba(145, 68, 255, 0.2);
        display: none;
    }

    .installment-schedule {
        display: flex;
        flex-direction: column;
        gap: 16px;
    }

    .schedule-header {
        display: flex;
        align-items: center;
        gap: 12px;
        font-weight: 600;
        color: var(--text-primary);
        margin-bottom: 8px;
    }

    .schedule-header i {
        color: var(--primary-color);
    }

    .schedule-items {
        display: flex;
        flex-direction: column;
        gap: 12px;
    }

    .schedule-item {
        display: flex;
        justify-content: space-between;
        align-items: center;
        padding: 12px 16px;
        background: var(--bg-white);
        border-radius: 12px;
        border: 1px solid rgba(145, 68, 255, 0.1);
    }

    .schedule-info {
        display: flex;
        flex-direction: column;
        gap: 2px;
    }

    .schedule-label {
        font-weight: 600;
        color: var(--text-primary);
        font-size: 14px;
    }

    .schedule-date {
        font-size: 12px;
        color: var(--text-secondary);
    }

    .schedule-amount {
        font-weight: 700;
        color: var(--primary-color);
        font-size: 16px;
    }

    /* Coupon Section */
    .coupon-header {
        display: flex;
        align-items: flex-start;
        gap: 16px;
        margin-bottom: 20px;
    }

    .coupon-icon {
        width: 40px;
        height: 40px;
        background: var(--primary-light);
        border-radius: 12px;
        display: flex;
        align-items: center;
        justify-content: center;
        flex-shrink: 0;
    }

    .coupon-icon i {
        color: var(--primary-color);
        font-size: 18px;
    }

    .coupon-info {
        flex: 1;
    }

    .coupon-title {
        font-size: 1.1rem;
        font-weight: 600;
        color: var(--text-primary);
        margin-bottom: 4px;
    }

    .coupon-description {
        font-size: 14px;
        color: var(--text-secondary);
    }

    .coupon-input-group {
        display: flex;
        gap: 12px;
        margin-bottom: 16px;
    }

    .coupon-input {
        flex: 1;
        padding: 14px 16px;
        border: 2px solid var(--border-light);
        border-radius: 12px;
        font-size: 16px;
        background: var(--bg-white);
        transition: all 0.3s ease;
    }

    .coupon-input:focus {
        outline: none;
        border-color: var(--primary-color);
        box-shadow: 0 0 0 3px var(--primary-light);
    }

    .coupon-button {
        padding: 14px 24px;
        background: linear-gradient(135deg, var(--primary-color), var(--primary-dark));
        color: white;
        border: none;
        border-radius: 12px;
        font-weight: 600;
        cursor: pointer;
        transition: all 0.3s ease;
        display: flex;
        align-items: center;
        gap: 8px;
        box-shadow: var(--shadow-md);
    }

    .coupon-button:hover {
        transform: translateY(-2px);
        box-shadow: var(--shadow-lg);
    }

    .coupon-applied {
        display: none;
        padding: 16px;
        background: rgba(16, 185, 129, 0.1);
        border: 1px solid rgba(16, 185, 129, 0.2);
        border-radius: 12px;
        color: var(--success-color);
    }

    .coupon-success-content {
        display: flex;
        align-items: center;
        gap: 12px;
        flex: 1;
    }

    .coupon-remove-btn {
        background: none;
        border: none;
        color: var(--success-color);
        cursor: pointer;
        padding: 4px;
        border-radius: 6px;
        transition: background-color 0.3s ease;
    }

    .coupon-remove-btn:hover {
        background: rgba(16, 185, 129, 0.1);
    }

    /* Price Summary */
    .price-breakdown {
        display: flex;
        flex-direction: column;
        gap: 16px;
    }

    .price-item {
        display: flex;
        justify-content: space-between;
        align-items: center;
        font-size: 15px;
    }

    .price-label {
        color: var(--text-secondary);
        display: flex;
        align-items: center;
        gap: 8px;
    }

    .price-label i {
        font-size: 14px;
    }

    .price-value {
        font-weight: 600;
        color: var(--text-primary);
    }

    .discount-item .price-label,
    .discount-item .price-value {
        color: var(--success-color);
    }

    .discount-value {
        color: var(--success-color) !important;
    }

    .coupon-discount {
        display: none;
    }

    .price-divider {
        height: 1px;
        background: var(--border-light);
        margin: 8px 0;
    }

    .total-item {
        padding-top: 16px;
        border-top: 2px solid var(--border-light);
        font-size: 18px;
    }

    .total-item .price-label {
        color: var(--text-primary);
        font-weight: 600;
    }

    .total-value {
        color: var(--primary-color) !important;
        font-size: 20px !important;
        font-weight: 700 !important;
    }

    /* Customer Info */
    .customer-info-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
        gap: 20px;
    }

    .info-item {
        display: flex;
        flex-direction: column;
        gap: 6px;
    }

    .info-label {
        font-size: 12px;
        color: var(--text-muted);
        font-weight: 500;
        text-transform: uppercase;
        letter-spacing: 0.5px;
    }

    .info-value {
        font-size: 15px;
        color: var(--text-primary);
        font-weight: 600;
    }

    /* Forms */
    .form-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
        gap: 20px;
        margin-bottom: 24px;
    }

    .form-group {
        display: flex;
        flex-direction: column;
        gap: 8px;
    }

    .form-label {
        font-size: 14px;
        font-weight: 600;
        color: var(--text-primary);
        display: flex;
        align-items: center;
        gap: 8px;
    }

    .form-label i {
        color: var(--primary-color);
        font-size: 14px;
        width: 16px;
    }

    .form-input {
        padding: 14px 16px;
        border: 2px solid var(--border-light);
        border-radius: 12px;
        font-size: 16px;
        background: var(--bg-white);
        transition: all 0.3s ease;
    }

    .form-input:focus {
        outline: none;
        border-color: var(--primary-color);
        box-shadow: 0 0 0 3px var(--primary-light);
    }

    .form-input:read-only {
        background: var(--bg-light);
        color: var(--text-secondary);
    }

    /* Account Options */
    .account-options {
        margin: 24px 0;
        padding: 24px;
        background: rgba(255, 255, 255, 0.95);
        backdrop-filter: blur(10px);
        border-radius: 20px;
        border: 1px solid rgba(145, 68, 255, 0.1);
        box-shadow: 0 8px 32px rgba(145, 68, 255, 0.1);
    }

    .form-check {
        display: flex;
        align-items: flex-start;
        gap: 16px;
        margin-bottom: 20px;
    }

    .form-check-input {
        width: 20px;
        height: 20px;
        accent-color: #9144ff;
        border: 2px solid #9144ff;
        border-radius: 4px;
        margin-top: 2px;
        flex-shrink: 0;
    }

    .form-check-label {
        font-size: 16px;
        color: var(--text-primary);
        font-weight: 600;
        display: flex;
        align-items: center;
        gap: 12px;
        cursor: pointer;
        line-height: 1.5;
    }

    .form-check-label i {
        color: #9144ff;
        font-size: 18px;
        flex-shrink: 0;
    }

    .account-info {
        background: rgba(145, 68, 255, 0.05);
        border: 1px solid rgba(145, 68, 255, 0.2);
        border-radius: 12px;
        padding: 20px;
        margin-bottom: 20px;
    }

    .info-header {
        display: flex;
        align-items: center;
        gap: 12px;
        margin-bottom: 12px;
        color: #9144ff;
        font-weight: 600;
        font-size: 16px;
    }

    .info-header i {
        font-size: 18px;
    }

    .info-text {
        color: var(--text-secondary);
        font-size: 14px;
        line-height: 1.5;
        margin: 0;
    }

    .login-prompt {
        text-align: center;
        margin-top: 16px;
        padding-top: 16px;
        border-top: 1px solid rgba(145, 68, 255, 0.1);
    }

    .login-text {
        font-size: 14px;
        color: var(--text-secondary);
        margin: 0 0 8px 0;
    }

    .login-link {
        color: #9144ff;
        text-decoration: none;
        font-weight: 600;
        display: inline-flex;
        align-items: center;
        gap: 8px;
        padding: 8px 16px;
        border-radius: 8px;
        background: rgba(145, 68, 255, 0.1);
        transition: all 0.3s ease;
        transition: color 0.3s ease;
    }

    .login-link:hover {
        background: rgba(145, 68, 255, 0.2);
        transform: translateY(-1px);
        color: #9144ff;
    }

    .required-indicator {
        color: #ef4444;
        font-weight: 700;
        margin-left: 4px;
    }

    /* Buttons */
    .checkout-button {
        width: 100%;
        padding: 18px 24px;
        background: linear-gradient(135deg, var(--primary-color), var(--primary-dark));
        color: white;
        border: none;
        border-radius: 16px;
        font-size: 18px;
        font-weight: 700;
        cursor: pointer;
        transition: all 0.3s ease;
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 12px;
        box-shadow: var(--shadow-lg);
        margin-bottom: 16px;
        position: relative;
        z-index: 10;
        min-height: 60px;
        /* Ensure button is always visible and accessible */
        visibility: visible !important;
        opacity: 1 !important;
    }

    .checkout-button:hover {
        transform: translateY(-2px);
        box-shadow: 0 12px 32px rgba(145, 68, 255, 0.4);
    }

    .checkout-button:disabled {
        cursor: not-allowed;
        opacity: 0.8;
        transform: none;
    }

    .checkout-button:focus {
        outline: 2px solid var(--primary-color);
        outline-offset: 2px;
    }

    .security-note {
        text-align: center;
        font-size: 14px;
        color: #6b7280;
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 10px;
        margin-top: 16px;
        padding: 12px 16px;
        background: rgba(34, 197, 94, 0.1);
        border-radius: 12px;
        border: 1px solid rgba(34, 197, 94, 0.2);
    }

    .security-note i {
        color: #22c55e;
        font-size: 16px;
    }

    /* Responsive Design */
    @media (max-width: 1024px) {
        .checkout-grid {
            grid-template-columns: 1fr;
            gap: 32px;
            padding: 0 16px;
        }

        .checkout-hero {
            padding: 32px 0;
        }

        .checkout-title {
            font-size: 2rem;
        }

        .course-header {
            flex-direction: column;
            gap: 20px;
            padding: 24px;
        }

        .course-image {
            width: 100%;
            height: 200px;
        }

        .course-meta-grid {
            grid-template-columns: 1fr;
            gap: 12px;
        }

        .form-grid {
            grid-template-columns: 1fr;
        }

        .customer-info-grid {
            grid-template-columns: 1fr;
        }
    }

    @media (max-width: 768px) {
        .checkout-content {
            padding: 32px 0;
        }

        .checkout-grid {
            padding: 0 12px;
            gap: 24px;
        }

        .checkout-title {
            font-size: 1.75rem;
        }

        .checkout-subtitle {
            font-size: 1rem;
        }

        .course-header {
            padding: 20px;
        }

        .course-image {
            height: 160px;
        }

        .course-title {
            font-size: 1.5rem;
        }

        .payment-options-card,
        .coupon-card,
        .price-summary-card,
        .customer-info-card,
        .checkout-form-card {
            padding: 20px;
        }

        .payment-method {
            padding: 16px;
        }

        .payment-content {
            flex-direction: column;
            align-items: flex-start;
            gap: 12px;
        }

        .payment-header {
            width: 100%;
        }

        .payment-amount {
            align-self: flex-end;
        }

        .coupon-input-group {
            flex-direction: column;
            gap: 12px;
        }

        .checkout-button {
            font-size: 16px;
            padding: 16px 20px;
            min-height: 56px;
            position: relative;
            z-index: 10;
            /* Ensure button is always accessible on mobile */
            margin-bottom: 20px;
            margin-top: 16px;
        }
    }

    @media (max-width: 480px) {
        .checkout-hero {
            padding: 24px 0;
        }

        .checkout-title {
            font-size: 1.5rem;
        }

        .course-header {
            padding: 16px;
        }

        .course-image {
            height: 140px;
        }

        .payment-options-card,
        .coupon-card,
        .price-summary-card,
        .customer-info-card,
        .checkout-form-card {
            padding: 16px;
        }

        .card-title {
            font-size: 1.1rem;
        }

        .payment-icon {
            width: 36px;
            height: 36px;
        }

        .payment-icon i {
            font-size: 16px;
        }
    }
</style>
@endpush

@section('content')
<div class="checkout-page">

    <!-- Main Content -->
    <div class="checkout-content">
        <div class="checkout-grid">
            <!-- Left Column: Course Information & Payment Options -->
            <div class="checkout-left">
                <!-- Course Summary Card -->
                <div class="course-summary-card">
                    <div class="course-header">
                        @if($course->image)
                        <div class="course-image">
                            <img src="{{ asset($course->image) }}" alt="{{ $course->title }}" class="course-thumbnail">
                            <div class="course-overlay">
                                <i class="fas fa-play-circle"></i>
                            </div>
                        </div>
                        @endif

                        <div class="course-info">
                            <h2 class="course-title">{{ $course->title }}</h2>

                            <!-- Course Rating -->
                            @if($averageRating > 0)
                            <div class="course-rating">
                                <div class="rating-stars">
                                    @for($i = 1; $i <= 5; $i++)
                                        @if($i <= $averageRating)
                                            <i class="fas fa-star"></i>
                                        @else
                                            <i class="far fa-star"></i>
                                        @endif
                                    @endfor
                                </div>
                                <span class="rating-text">{{ number_format($averageRating, 1) }} ({{ $course->reviews->count() }} reviews)</span>
                            </div>
                            @endif

                            <!-- Course Meta -->
                            <div class="course-meta-grid">
                                @if($course->trainers && $course->trainers->count() > 0)
                                <div class="meta-item">
                                    <div class="meta-icon">
                                        <i class="fas fa-chalkboard-teacher"></i>
                                    </div>
                                    <div class="meta-content">
                                        <div class="meta-label">Instructor</div>
                                        <div class="meta-value">{{ $course->trainers->first()->trainer->full_name ?? 'Expert Instructor' }}</div>
                                    </div>
                                </div>
                                @endif

                                <div class="meta-item">
                                    <div class="meta-icon">
                                        <i class="fas fa-{{ ($course->type ?? 'recorded') === 'live' ? 'video' : 'play-circle' }}"></i>
                                    </div>
                                    <div class="meta-content">
                                        <div class="meta-label">Course Type</div>
                                        <div class="meta-value">
                                            <span class="badge" style="background: {{ ($course->type ?? 'recorded') === 'live' ? '#ef4444' : '#10b981' }}; color: white; padding: 4px 8px; border-radius: 12px; font-size: 12px;">
                                                {{ ucfirst($course->type ?? 'Recorded') }}
                                            </span>
                                        </div>
                                    </div>
                                </div>

                                @if($course->lessons && $course->lessons->count() > 0)
                                <div class="meta-item">
                                    <div class="meta-icon">
                                        <i class="fas fa-play-circle"></i>
                                    </div>
                                    <div class="meta-content">
                                        <div class="meta-label">Lessons</div>
                                        <div class="meta-value">{{ $course->lessons->count() }} lessons</div>
                                    </div>
                                </div>
                                @endif

                                @if($course->duration)
                                <div class="meta-item">
                                    <div class="meta-icon">
                                        <i class="fas fa-clock"></i>
                                    </div>
                                    <div class="meta-content">
                                        <div class="meta-label">Duration</div>
                                        <div class="meta-value">{{ $course->duration }}</div>
                                    </div>
                                </div>
                                @endif

                                @if($course->total_enrolled_students > 0)
                                <div class="meta-item">
                                    <div class="meta-icon">
                                        <i class="fas fa-users"></i>
                                    </div>
                                    <div class="meta-content">
                                        <div class="meta-label">Students</div>
                                        <div class="meta-value">{{ $course->total_enrolled_students }} enrolled</div>
                                    </div>
                                </div>
                                @endif
                            </div>


                        </div>
                    </div>
                </div>
                <!-- Payment Options -->
                <div class="payment-options-card">
                    <h3 class="card-title">
                        <i class="fas fa-credit-card"></i>
                        Payment Method
                    </h3>

                    @php
                        $originalPrice = $course->price;
                        $discountPercentage = $course->discount_price ?? 0;
                        $discountedPrice = $discountPercentage > 0 ?
                            $originalPrice - ($originalPrice * $discountPercentage / 100) :
                            $originalPrice;
                        $hasDiscount = $discountPercentage > 0;
                        $totalAmount = $discountedPrice;
                        $baseInstallment = floor(($totalAmount / 2) * 100) / 100;
                        $finalInstallment = $totalAmount - $baseInstallment;
                    @endphp

                    <div class="payment-methods">
                        <div class="payment-method selected" data-method="full">
                            <input type="radio" name="paymentMethod" value="full" checked>
                            <div class="payment-content">
                                <div class="payment-header">
                                    <div class="payment-icon">
                                        <i class="fas fa-bolt"></i>
                                    </div>
                                    <div class="payment-info">
                                        <div class="payment-title">Pay Full Amount</div>
                                        <div class="payment-description">Complete payment now and get instant access</div>
                                    </div>
                                </div>
                                <div class="payment-amount" id="fullAmount">৳{{ number_format($discountedPrice, 0) }}</div>
                            </div>
                        </div>

                        @if($course->is_installment == 'yes' )
                        <div class="payment-method" data-method="installment">
                            <input type="radio" name="paymentMethod" value="installment">
                            <div class="payment-content">
                                <div class="payment-header">
                                    <div class="payment-icon">
                                        <i class="fas fa-calendar-alt"></i>
                                    </div>
                                    <div class="payment-info">
                                        <div class="payment-title">2 Installments</div>
                                        <div class="payment-description">Pay in 2 easy installments over 2 months</div>
                                    </div>
                                </div>
                                <div class="payment-amount" id="installmentAmount">
                                    ৳{{ number_format($baseInstallment, 0) }} + ৳{{ number_format($finalInstallment, 0) }}
                                </div>
                            </div>
                        </div>
                        @else
                        <div class="payment-method disabled" style="opacity: 0.6; cursor: not-allowed;">
                            <div class="payment-content">
                                <div class="payment-header">
                                    <div class="payment-icon" style="background: #9ca3af;">
                                        <i class="fas fa-calendar-alt"></i>
                                    </div>
                                    <div class="payment-info">
                                        <div class="payment-title">Installment Payment</div>
                                        <div class="payment-description">Available only for live courses</div>
                                    </div>
                                </div>
                                <div class="payment-amount" style="color: #9ca3af;">
                                    Not Available
                                </div>
                            </div>
                        </div>
                        @endif
                    </div>

                    @if(($course->type ?? 'recorded') === 'live')
                    <div class="installment-details" id="installmentDetails">
                        <div class="installment-schedule">
                            <div class="schedule-header">
                                <i class="fas fa-calendar-check"></i>
                                <strong>Payment Schedule Details</strong>
                            </div>

                            <!-- Payment Summary -->
                            <div class="installment-summary">
                                <div class="summary-row">
                                    <span class="summary-label">Total Course Price:</span>
                                    <span class="summary-value" id="installmentTotalPrice">৳{{ number_format($discountedPrice, 0) }}</span>
                                </div>
                                <div class="summary-row">
                                    <span class="summary-label">Number of Installments:</span>
                                    <span class="summary-value">2 payments</span>
                                </div>
                                <div class="summary-row">
                                    <span class="summary-label">Payment Frequency:</span>
                                    <span class="summary-value">Monthly</span>
                                </div>
                            </div>

                            <div class="schedule-items">
                                <div class="schedule-item current-payment">
                                    <div class="schedule-info">
                                        <span class="schedule-label">
                                            <i class="fas fa-circle-check"></i>
                                            1st Payment (Today)
                                        </span>
                                        <span class="schedule-date">{{ date('M d, Y') }}</span>
                                        <span class="schedule-description">Pay now to start your course immediately</span>
                                    </div>
                                    <span class="schedule-amount" id="firstInstallment">৳{{ number_format($baseInstallment, 0) }}</span>
                                </div>
                                <div class="schedule-item upcoming-payment">
                                    <div class="schedule-info">
                                        <span class="schedule-label">
                                            <i class="fas fa-clock"></i>
                                            2nd Payment (Final)
                                        </span>
                                        <span class="schedule-date" id="nextPaymentDate">{{ date('M d, Y', strtotime('+30 days')) }}</span>
                                        <span class="schedule-description">Automatic payment in 30 days</span>
                                    </div>
                                    <span class="schedule-amount" id="secondInstallment">৳{{ number_format($finalInstallment, 0) }}</span>
                                </div>
                            </div>

                            <div class="installment-benefits">

                                <div class="benefit-item">
                                    <i class="fas fa-bell"></i>
                                    <span>Email reminders 3 days before each payment</span>
                                </div>

                            </div>


                        </div>
                    </div>
                    @endif
                </div>
                <!-- Coupon Section -->
                <div class="coupon-card">
                    <div class="coupon-header">
                        <div class="coupon-icon">
                            <i class="fas fa-ticket-alt"></i>
                        </div>
                        <div class="coupon-info">
                            <h4 class="coupon-title">Have a Coupon Code?</h4>
                            <p class="coupon-description">Apply your coupon code to get additional discount</p>
                        </div>
                    </div>

                    <div class="coupon-input-group">
                        <input type="text" class="coupon-input" id="couponCode" placeholder="Enter coupon code">
                        <button type="button" class="coupon-button" onclick="applyCoupon()">
                            <i class="fas fa-tag"></i>
                            Apply
                        </button>
                    </div>

                    <div class="coupon-applied" id="couponSuccess">
                        <div class="coupon-success-content">
                            <i class="fas fa-check-circle"></i>
                            <span id="couponMessage">Coupon applied successfully!</span>
                        </div>
                        <button type="button" class="coupon-remove-btn" onclick="removeCoupon()" title="Remove coupon">
                            <i class="fas fa-times"></i>
                        </button>
                    </div>
                </div>
            </div>

            <!-- Right Column: Pricing & Checkout -->
            <div class="checkout-right">
                <!-- Price Summary Card -->
                <div class="price-summary-card">
                    <h3 class="card-title">
                        <i class="fas fa-receipt"></i>
                        Order Summary
                    </h3>

                    <div class="price-breakdown">
                        <div class="price-item">
                            <span class="price-label">Course Price</span>
                            <span class="price-value" id="basePrice">৳{{ number_format($originalPrice, 0) }}</span>
                        </div>

                        @if($hasDiscount)
                        <div class="price-item discount-item">
                            <span class="price-label">
                                <i class="fas fa-tag"></i>
                                Course Discount ({{ $discountPercentage }}% OFF)
                            </span>
                            <span class="price-value discount-value">-৳{{ number_format($originalPrice - $discountedPrice, 0) }}</span>
                        </div>
                        @endif

                        <div class="price-item coupon-discount" id="discountRow" style="display: none;">
                            <span class="price-label">
                                <i class="fas fa-ticket-alt"></i>
                                Coupon Discount
                            </span>
                            <span class="price-value discount-value" id="discountAmount">-৳0</span>
                        </div>

                        <div class="price-divider"></div>

                        <div class="price-item total-item">
                            <span class="price-label">Total Amount</span>
                            <span class="price-value total-value" id="totalAmount">৳{{ number_format($discountedPrice, 0) }}</span>
                        </div>
                    </div>
                </div>

                <!-- Checkout Form -->
                @if(auth()->guard('student')->check())
                <div class="customer-info-card">
                    <h3 class="card-title">
                        <i class="fas fa-user-check"></i>
                        Welcome back, {{ auth()->guard('student')->user()->name }}!
                    </h3>
                    <div class="customer-info-grid">
                        <div class="info-item">
                            <div class="info-label">Name</div>
                            <div class="info-value">{{ auth()->guard('student')->user()->name }}</div>
                        </div>
                        <div class="info-item">
                            <div class="info-label">Email</div>
                            <div class="info-value">{{ auth()->guard('student')->user()->email }}</div>
                        </div>
                        <div class="info-item">
                            <div class="info-label">Phone</div>
                            <div class="info-value">{{ auth()->guard('student')->user()->phone ?? 'Not provided' }}</div>
                        </div>
                    </div>
                </div>

                <div class="checkout-form-card">
                    <h3 class="card-title">
                        <i class="fas fa-credit-card"></i>
                        Billing Information
                    </h3>

                    <form action="{{ url('/pay') }}" method="POST" id="authenticatedPaymentForm">
                        @csrf
                        <input type="hidden" name="price" value="{{ $discountedPrice }}" />
                        <input type="hidden" name="course_id" value="{{ $course->id }}" />
                        <input type="hidden" name="coupon_code" id="authenticatedCouponCode" />
                        <input type="hidden" name="payment_type" id="authenticatedPaymentType" value="full" />

                        <div class="form-grid">
                            <div class="form-group">
                                <label for="fullName" class="form-label">
                                    <i class="fas fa-user"></i>
                                    Full Name
                                </label>
                                <input type="text" id="fullName" name="customer_name" class="form-input" placeholder="Enter your full name" value="{{ auth()->guard('student')->user()->name }}" required>
                            </div>

                            <div class="form-group">
                                <label for="mobile" class="form-label">
                                    <i class="fas fa-phone"></i>
                                    Mobile Number
                                </label>
                                <input type="tel" id="mobile" name="customer_mobile" class="form-input" placeholder="+880 1XXX-XXXXXX" value="{{ auth()->guard('student')->user()->phone }}" required>
                            </div>

                            <div class="form-group">
                                <label for="email" class="form-label">
                                    <i class="fas fa-envelope"></i>
                                    Email Address
                                </label>
                                <input type="email" id="email" name="customer_email" class="form-input" placeholder="your.email@example.com" value="{{ auth()->guard('student')->user()->email }}" required readonly>
                            </div>
                        </div>

                        <button type="submit" class="checkout-button" id="authenticatedPaymentBtn">
                            <i class="fas fa-lock"></i>
                            Complete Purchase
                        </button>

                        <div class="security-note">
                            <i class="fas fa-shield-alt"></i>
                            Your payment is secured with 256-bit SSL encryption
                        </div>
                    </form>
                </div>
                @else
                <!-- Guest Checkout Form -->
                <div class="checkout-form-card">
                    <h3 class="card-title">
                        <i class="fas fa-user-plus"></i>
                        Customer Information
                    </h3>

                    <div class="form-grid">
                        <div class="form-group">
                            <label class="form-label" for="customerName">
                                <i class="fas fa-user"></i>
                                Full Name <span class="required-indicator">*</span>
                            </label>
                            <input type="text" id="customerName" name="cus_name" class="form-input" placeholder="Enter your full name" required>
                        </div>

                        <div class="form-group">
                            <label class="form-label" for="customerEmail">
                                <i class="fas fa-envelope"></i>
                                Email Address <span class="required-indicator">*</span>
                            </label>
                            <input type="email" id="customerEmail" name="cus_email" class="form-input" placeholder="Enter your email address" required>
                        </div>

                        <div class="form-group">
                            <label class="form-label" for="customerPhone">
                                <i class="fas fa-phone"></i>
                                Phone Number <span class="required-indicator">*</span>
                            </label>
                            <input type="tel" id="customerPhone" name="cus_phone" class="form-input" placeholder="+880 1XXX-XXXXXX" required>
                        </div>
                    </div>

                    <!-- Account Information -->
                    <div class="account-options">
                        <div class="account-info">
                            <div class="info-header">
                                <i class="fas fa-user-plus"></i>
                                <span>Account Creation</span>
                            </div>
                            <p class="info-text">
                                An account will be automatically created for you with your email and a secure password will be sent to your email address.
                            </p>
                        </div>

                        <div class="login-prompt">
                            <p class="login-text">
                                Already have an account?
                                <a href="{{ route('student.login') }}" class="login-link">
                                    <i class="fas fa-sign-in-alt"></i>
                                    Login here
                                </a>
                            </p>
                        </div>
                    </div>

                    <!-- Payment Form for Non-authenticated Users -->
                    <form action="{{ url('/pay') }}" method="POST" id="paymentForm">
                        @csrf
                        <input type="hidden" name="price" value="{{ $discountedPrice }}" />
                        <input type="hidden" name="course_id" value="{{ $course->id }}" />
                        <input type="hidden" name="customer_name" id="hiddenCustomerName" />
                        <input type="hidden" name="customer_email" id="hiddenCustomerEmail" />
                        <input type="hidden" name="customer_mobile" id="hiddenCustomerPhone" />
                        <input type="hidden" name="coupon_code" id="guestCouponCode" />
                        <input type="hidden" name="payment_type" id="guestPaymentType" value="full" />

                        <button type="submit" class="checkout-button" id="paymentBtn">
                            <i class="fas fa-lock"></i>
                            Complete Purchase
                        </button>

                        <div class="security-note">
                            <i class="fas fa-shield-alt"></i>
                            Your payment is secured with 256-bit SSL encryption
                        </div>
                    </form>
                </div>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection


@push('script')
<script>
// Clear previous ecommerce data
window.dataLayer = window.dataLayer || [];
dataLayer.push({ ecommerce: null });

// Server-side generated begin_checkout event
@if(isset($beginCheckoutEvent))
dataLayer.push(@json($beginCheckoutEvent));
@endif

// Course pricing configuration
const courseData = {
    originalPrice: {{ $course->price }},
    discountPercentage: {{ $course->discount_price ?? 0 }},
    discountedPrice: {{ $discountedPrice }},
    hasDiscount: {{ $hasDiscount ? 'true' : 'false' }}
};

let basePrice = courseData.discountedPrice;
let currentDiscount = 0;
let appliedCoupon = null;

// Initialize when DOM is loaded
document.addEventListener('DOMContentLoaded', function() {
    initializePaymentMethods();
    initializeCouponHandlers();
    initializeFormHandlers();
    updatePriceDisplay();
    ensureButtonVisibility();
    
    // Track view_item event when page loads
    trackViewItemEvent();
});

// Track view_item event
function trackViewItemEvent() {
    if (typeof dataLayer === 'undefined') return;
    
    dataLayer.push({ ecommerce: null });
    dataLayer.push({
        event: "view_item",
        ecommerce: {
            currency: "BDT",
            value: courseData.discountedPrice,
            items: [
                {
                    item_id: "{{ $course->id }}",
                    item_name: "{{ $course->title }}",
                    affiliation: "E-Learning Platform",
                    item_brand: "Course Provider",
                    item_category: "{{ $course->category->name ?? 'Online Courses' }}",
                    item_category2: "{{ $course->type ?? 'recorded' }}",
                    price: courseData.discountedPrice,
                    quantity: 1
                }
            ]
        }
    });
}

// Track add_payment_info when payment method is selected
function trackAddPaymentInfo(paymentType) {
    if (typeof dataLayer === 'undefined') return;
    
    dataLayer.push({ ecommerce: null });
    dataLayer.push({
        event: "add_payment_info",
        ecommerce: {
            currency: "BDT",
            value: calculateTotal(),
            payment_type: paymentType,
            coupon: appliedCoupon || "NO_COUPON",
            items: [
                {
                    item_id: "{{ $course->id }}",
                    item_name: "{{ $course->title }}",
                    affiliation: "E-Learning Platform",
                    item_brand: "Course Provider",
                    item_category: "{{ $course->category->name ?? 'Online Courses' }}",
                    item_category2: "{{ $course->type ?? 'recorded' }}",
                    price: calculateTotal(),
                    quantity: 1,
                    coupon: appliedCoupon || "NO_COUPON"
                }
            ]
        }
    });
}

// Ensure checkout buttons remain visible and accessible
function ensureButtonVisibility() {
    const paymentBtn = document.getElementById('paymentBtn');
    const authenticatedPaymentBtn = document.getElementById('authenticatedPaymentBtn');

    // Function to make button visible and accessible
    function makeButtonVisible(button) {
        if (button) {
            button.style.visibility = 'visible';
            button.style.opacity = '1';
            button.style.display = 'flex';
            button.style.position = 'relative';
            button.style.zIndex = '10';
        }
    }

    // Ensure buttons are visible
    makeButtonVisible(paymentBtn);
    makeButtonVisible(authenticatedPaymentBtn);

    // Monitor for any changes that might hide the buttons
    const observer = new MutationObserver(function(mutations) {
        mutations.forEach(function(mutation) {
            if (mutation.type === 'attributes' &&
                (mutation.attributeName === 'style' || mutation.attributeName === 'class')) {
                makeButtonVisible(paymentBtn);
                makeButtonVisible(authenticatedPaymentBtn);
            }
        });
    });

    // Start observing
    if (paymentBtn) {
        observer.observe(paymentBtn, { attributes: true, attributeFilter: ['style', 'class'] });
    }
    if (authenticatedPaymentBtn) {
        observer.observe(authenticatedPaymentBtn, { attributes: true, attributeFilter: ['style', 'class'] });
    }
}

// Initialize payment method selection
function initializePaymentMethods() {
    const paymentMethods = document.querySelectorAll('.payment-method');
    
    paymentMethods.forEach(method => {
        // Skip if this is a disabled method
        if (method.classList.contains('disabled')) {
            return;
        }
        
        // Make entire card clickable
        method.addEventListener('click', function(e) {
            // Don't interfere if clicking radio button directly
            if (e.target.type === 'radio') {
                return;
            }
            
            // Remove selected class from all methods
            paymentMethods.forEach(m => m.classList.remove('selected'));
            
            // Add selected class to clicked method
            this.classList.add('selected');
            
            // Check the radio button
            const radioButton = this.querySelector('input[type="radio"]');
            if (radioButton) {
                radioButton.checked = true;
                handlePaymentMethodChange(radioButton.value);
            }
        });
        
        // Handle radio button changes directly
        const radioButton = method.querySelector('input[type="radio"]');
        if (radioButton) {
            radioButton.addEventListener('change', function() {
                if (this.checked) {
                    // Remove selected class from all methods
                    paymentMethods.forEach(m => m.classList.remove('selected'));
                    // Add selected class to parent method
                    this.closest('.payment-method').classList.add('selected');
                    handlePaymentMethodChange(this.value);
                }
            });
        }
        
        // Add hover effects (only for non-disabled methods)
        method.addEventListener('mouseenter', function() {
            if (!this.classList.contains('selected') && !this.classList.contains('disabled')) {
                this.style.borderColor = 'var(--primary-color)';
                this.style.backgroundColor = 'var(--primary-light)';
            }
        });
        
        method.addEventListener('mouseleave', function() {
            if (!this.classList.contains('selected') && !this.classList.contains('disabled')) {
                this.style.borderColor = 'var(--border-light)';
                this.style.backgroundColor = '';
            }
        });
    });
}

// Handle payment method changes
function handlePaymentMethodChange(methodType) {
    const installmentDetails = document.getElementById('installmentDetails');
    const couponSection = document.querySelector('.coupon-card');
    const couponInput = document.getElementById('couponCode');
    const couponButton = document.querySelector('.coupon-button');
    
    console.log('Payment method changed to:', methodType);
    
    if (methodType === 'installment') {
        // Show installment details
        if (installmentDetails) {
            installmentDetails.classList.add('show');
        }
        
        // Disable coupon section for installments
        if (couponSection) couponSection.style.opacity = '0.5';
        if (couponInput) couponInput.disabled = true;
        if (couponButton) couponButton.disabled = true;
        
        // Remove any applied coupon
        if (appliedCoupon) {
            removeCoupon();
            showCouponMessage('Coupon removed - not available for installment payments', 'error');
        }
    } else {
        // Hide installment details
        if (installmentDetails) {
            installmentDetails.classList.remove('show');
        }
        
        // Enable coupon section for full payment
        if (couponSection) couponSection.style.opacity = '1';
        if (couponInput && !appliedCoupon) couponInput.disabled = false;
        if (couponButton && !appliedCoupon) couponButton.disabled = false;
    }
    
    updatePriceDisplay();
}

// Initialize coupon handlers
function initializeCouponHandlers() {
    const couponInput = document.getElementById('couponCode');
    const couponButton = document.querySelector('.coupon-button');
    
    // Apply coupon on button click
    if (couponButton) {
        couponButton.addEventListener('click', applyCoupon);
    }
    
    // Apply coupon on Enter key
    if (couponInput) {
        couponInput.addEventListener('keypress', function(e) {
            if (e.key === 'Enter') {
                e.preventDefault();
                applyCoupon();
            }
        });
        
        // Format coupon code input
        couponInput.addEventListener('input', function() {
            this.value = this.value.toUpperCase().replace(/\s/g, '');
            
            // Hide error messages when typing
            const couponSuccess = document.getElementById('couponSuccess');
            if (couponSuccess && couponSuccess.style.color === 'rgb(220, 38, 38)') {
                couponSuccess.style.display = 'none';
            }
        });
        
        // Handle paste events
        couponInput.addEventListener('paste', function(e) {
            setTimeout(() => {
                this.value = this.value.toUpperCase().replace(/\s/g, '');
            }, 0);
        });
    }
}

// Initialize form handlers
function initializeFormHandlers() {
    // Handle guest form validation
    const paymentForm = document.getElementById('paymentForm');
    const paymentBtn = document.getElementById('paymentBtn');
    
    if (paymentForm && paymentBtn) {
        paymentForm.addEventListener('submit', function(e) {
            console.log('Guest form submitted');

            if (!validateGuestForm()) {
                console.log('Validation failed - preventing form submission');
                e.preventDefault();
                e.stopPropagation();
                return false;
            }

            console.log('Validation passed - proceeding with form submission');

            // Track add_payment_info event before form submission
            const paymentMethod = document.querySelector('input[name="paymentMethod"]:checked');
            const paymentType = paymentMethod ? paymentMethod.value : 'full';
            trackAddPaymentInfo('SSL Commerz');

            // Set form submission in progress to prevent beforeunload warning
            formSubmissionInProgress = true;

            // Show loading state
            const originalText = paymentBtn.innerHTML;
            paymentBtn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Processing...';
            paymentBtn.disabled = true;

            // Update price field
            const priceInput = this.querySelector('input[name="price"]');
            if (priceInput) {
                priceInput.value = calculateTotal();
            }

            // Reset button after 30 seconds (fallback)
            setTimeout(() => {
                if (paymentBtn.disabled) {
                    paymentBtn.innerHTML = originalText;
                    paymentBtn.disabled = false;
                    formSubmissionInProgress = false;
                }
            }, 30000);
        });
    }
    
    // Handle authenticated form
    const authenticatedForm = document.getElementById('authenticatedPaymentForm');
    const authenticatedBtn = document.getElementById('authenticatedPaymentBtn');
    
    if (authenticatedForm && authenticatedBtn) {
        authenticatedForm.addEventListener('submit', function(e) {
            console.log('Authenticated form submitted');

            // Track add_payment_info event before form submission
            const paymentMethod = document.querySelector('input[name="paymentMethod"]:checked');
            const paymentType = paymentMethod ? paymentMethod.value : 'full';
            trackAddPaymentInfo('SSL Commerz');

            // Set form submission in progress to prevent beforeunload warning
            formSubmissionInProgress = true;

            // Show loading state
            const originalText = authenticatedBtn.innerHTML;
            authenticatedBtn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Processing...';
            authenticatedBtn.disabled = true;

            // Update price field
            const priceInput = this.querySelector('input[name="price"]');
            if (priceInput) {
                priceInput.value = calculateTotal();
            }

            // Reset button after 30 seconds (fallback)
            setTimeout(() => {
                if (authenticatedBtn.disabled) {
                    authenticatedBtn.innerHTML = originalText;
                    authenticatedBtn.disabled = false;
                    formSubmissionInProgress = false;
                }
            }, 30000);
        });
    }
    
    // Add input listeners for customer fields
    const customerFields = ['customerName', 'customerEmail', 'customerPhone'];
    customerFields.forEach(fieldId => {
        const field = document.getElementById(fieldId);
        if (field) {
            field.addEventListener('input', function() {
                // Clear previous error styling
                this.style.borderColor = '#e5e7eb';
                const errorDiv = this.parentNode.querySelector('.error-message');
                if (errorDiv) errorDiv.remove();

                // Real-time validation styling
                if (this.value.trim()) {
                    let isValid = true;
                    if (fieldId === 'customerEmail' && !isValidEmail(this.value)) {
                        isValid = false;
                    }
                    this.style.borderColor = isValid ? '#10b981' : '#dc2626';
                }

                // Update hidden fields
                updateHiddenFields();
            });

            field.addEventListener('blur', function() {
                validateField.call(this);
                // Check for existing account if this is the email field
                if (fieldId === 'customerEmail') {
                    checkExistingAccount(this.value);
                }
            });
        }
    });
    
    // Phone number formatting and validation
    const phoneInputs = document.querySelectorAll('#mobile, #customerPhone');
    phoneInputs.forEach(input => {
        if (input) {
            input.addEventListener('input', function() {
                let value = this.value.replace(/\D/g, '');

                // Format the number
                if (value.startsWith('880')) {
                    value = '+' + value;
                } else if (value.startsWith('01')) {
                    value = '+880' + value.substring(1);
                } else if (value.startsWith('1') && value.length <= 10) {
                    value = '+880' + value;
                } else if (!value.startsWith('880') && value.length > 0) {
                    // If user starts typing without country code, assume Bangladesh
                    if (value.length <= 10) {
                        value = '+880' + value;
                    }
                }

                this.value = value;

                // Validate Bangladesh phone number format: +880 followed by exactly 10 digits
                const isValidBangladeshPhone = /^\+880\d{10}$/.test(value);

                if (isValidBangladeshPhone) {
                    this.style.borderColor = '#10b981'; // Green for valid
                    this.style.boxShadow = '0 0 0 3px rgba(16, 185, 129, 0.1)';
                } else if (value.length > 0) {
                    this.style.borderColor = '#dc2626'; // Red for invalid
                    this.style.boxShadow = '0 0 0 3px rgba(220, 38, 38, 0.1)';
                } else {
                    this.style.borderColor = '#e5e7eb'; // Default for empty
                    this.style.boxShadow = 'none';
                }
            });
        }
    });
    
    // Add real-time validation feedback for all form inputs (except phone inputs which have custom validation)
    document.querySelectorAll('.form-input:not(#customerPhone):not(#mobile)').forEach(input => {
        input.addEventListener('input', function() {
            if (this.value.trim() && this.checkValidity()) {
                this.style.borderColor = '#10b981';
                this.style.boxShadow = '0 0 0 3px rgba(16, 185, 129, 0.1)';
            } else if (this.value.trim()) {
                this.style.borderColor = '#dc2626';
                this.style.boxShadow = '0 0 0 3px rgba(220, 38, 38, 0.1)';
            } else {
                this.style.borderColor = '#e5e7eb';
                this.style.boxShadow = 'none';
            }
        });
    });
}

// Check if account exists with given email
function checkExistingAccount(email) {
    if (!email || !isValidEmail(email)) {
        return;
    }

    // Create a simple visual indicator
    const emailInput = document.getElementById('customerEmail');
    if (!emailInput) return;

    // Remove any existing warning
    const existingWarning = document.querySelector('.existing-account-warning');
    if (existingWarning) {
        existingWarning.remove();
    }

    // For now, we'll rely on server-side validation
    // But we can add a visual hint about the login option
    const loginPrompt = document.querySelector('.login-prompt');
    if (loginPrompt) {
        loginPrompt.style.display = 'block';
        loginPrompt.style.background = 'rgba(145, 68, 255, 0.05)';
        loginPrompt.style.padding = '12px';
        loginPrompt.style.borderRadius = '8px';
        loginPrompt.style.border = '1px solid rgba(145, 68, 255, 0.2)';
    }
}

// Calculate total price
function calculateTotal() {
    let total = basePrice;
    
    // Apply coupon discount if available
    if (appliedCoupon && currentDiscount > 0) {
        total = basePrice - currentDiscount;
    }
    
    return Math.max(total, 0);
}

// Calculate installment amounts
function calculateInstallmentAmounts(totalAmount) {
    const baseInstallmentAmount = Math.floor((totalAmount / 2) * 100) / 100;
    const finalInstallmentAmount = totalAmount - baseInstallmentAmount;
    
    return {
        firstInstallment: baseInstallmentAmount,
        secondInstallment: finalInstallmentAmount
    };
}

// Update price display
function updatePriceDisplay() {
    const total = calculateTotal();
    const paymentMethod = document.querySelector('input[name="paymentMethod"]:checked');
    const isInstallment = paymentMethod ? paymentMethod.value === 'installment' : false;
    
    console.log('Updating price display:', { total, isInstallment });
    
    // Update total amount
    const totalAmountEl = document.getElementById('totalAmount');
    const fullAmountEl = document.getElementById('fullAmount');
    
    if (totalAmountEl) totalAmountEl.textContent = '৳' + Math.round(total).toLocaleString();
    if (fullAmountEl) fullAmountEl.textContent = '৳' + Math.round(total).toLocaleString();
    
    // Update installment amounts if needed
    if (isInstallment) {
        const { firstInstallment, secondInstallment } = calculateInstallmentAmounts(total);
        
        const installmentAmountEl = document.getElementById('installmentAmount');
        const firstInstallmentEl = document.getElementById('firstInstallment');
        const secondInstallmentEl = document.getElementById('secondInstallment');
        const installmentTotalPriceEl = document.getElementById('installmentTotalPrice');
        
        if (installmentAmountEl) {
            installmentAmountEl.textContent = '৳' + Math.round(firstInstallment).toLocaleString() + ' + ৳' + Math.round(secondInstallment).toLocaleString();
        }
        if (firstInstallmentEl) firstInstallmentEl.textContent = '৳' + Math.round(firstInstallment).toLocaleString();
        if (secondInstallmentEl) secondInstallmentEl.textContent = '৳' + Math.round(secondInstallment).toLocaleString();
        if (installmentTotalPriceEl) installmentTotalPriceEl.textContent = '৳' + Math.round(total).toLocaleString();
        
        // Update next payment date
        const nextPaymentDateEl = document.getElementById('nextPaymentDate');
        if (nextPaymentDateEl) {
            const nextDate = new Date();
            nextDate.setDate(nextDate.getDate() + 30);
            nextPaymentDateEl.textContent = nextDate.toLocaleDateString('en-US', {
                year: 'numeric',
                month: 'short',
                day: 'numeric'
            });
        }
    }
    
    // Update coupon discount display
    const discountRowEl = document.getElementById('discountRow');
    const discountAmountEl = document.getElementById('discountAmount');
    
    if (currentDiscount > 0) {
        if (discountRowEl) discountRowEl.style.display = 'flex';
        if (discountAmountEl) discountAmountEl.textContent = '-৳' + Math.round(currentDiscount).toLocaleString();
    } else {
        if (discountRowEl) discountRowEl.style.display = 'none';
    }
    
    updatePaymentButton();
    updateFormFields();
}

// Update payment button text
function updatePaymentButton() {
    const paymentMethod = document.querySelector('input[name="paymentMethod"]:checked');
    const isInstallment = paymentMethod ? paymentMethod.value === 'installment' : false;

    const paymentBtn = document.getElementById('paymentBtn');
    const authenticatedPaymentBtn = document.getElementById('authenticatedPaymentBtn');

    let buttonText;

    if (isInstallment) {
        buttonText = 'Pay Installment';
    } else {
        buttonText = 'Complete Purchase';
    }

    const buttonHTML = `<i class="fas fa-lock"></i> ${buttonText}`;

    if (paymentBtn) paymentBtn.innerHTML = buttonHTML;
    if (authenticatedPaymentBtn) authenticatedPaymentBtn.innerHTML = buttonHTML;
}

// Update form fields
function updateFormFields() {
    const paymentMethod = document.querySelector('input[name="paymentMethod"]:checked');
    const paymentType = paymentMethod ? paymentMethod.value : 'full';
    const couponCode = appliedCoupon || '';
    const finalAmount = calculateTotal();
    
    console.log('Updating form fields:', { paymentType, couponCode, finalAmount });
    
    // Update authenticated form fields
    const authenticatedPaymentType = document.getElementById('authenticatedPaymentType');
    const authenticatedCouponCode = document.getElementById('authenticatedCouponCode');
    
    if (authenticatedPaymentType) authenticatedPaymentType.value = paymentType;
    if (authenticatedCouponCode) authenticatedCouponCode.value = couponCode;
    
    // Update guest form fields
    const guestPaymentType = document.getElementById('guestPaymentType');
    const guestCouponCode = document.getElementById('guestCouponCode');
    
    if (guestPaymentType) guestPaymentType.value = paymentType;
    if (guestCouponCode) guestCouponCode.value = couponCode;
    
    // Update all price fields
    const priceInputs = document.querySelectorAll('input[name="price"]');
    priceInputs.forEach(input => {
        input.value = finalAmount;
    });
}

// Apply coupon function
function applyCoupon() {
    const couponInput = document.getElementById('couponCode');
    const couponCode = couponInput ? couponInput.value.trim().toUpperCase() : '';
    const couponButton = document.querySelector('.coupon-button');
    const paymentMethod = document.querySelector('input[name="paymentMethod"]:checked');
    const isInstallment = paymentMethod ? paymentMethod.value === 'installment' : false;
    
    console.log('Applying coupon:', { couponCode, basePrice, isInstallment });
    
    if (!couponCode) {
        showCouponMessage('Please enter a coupon code', 'error');
        return;
    }
    
    if (isInstallment) {
        showCouponMessage('Coupons are not available for installment payments', 'error');
        return;
    }
    
    // Check for CSRF token
    const csrfToken = document.querySelector('meta[name="csrf-token"]');
    if (!csrfToken) {
        showCouponMessage('Security token missing. Please refresh the page.', 'error');
        return;
    }
    
    // Show loading state
    if (couponButton) {
        couponButton.disabled = true;
        couponButton.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Applying...';
    }
    
    // Make API request
    fetch('{{ route("coupons.apply") }}', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': csrfToken.getAttribute('content'),
            'Accept': 'application/json'
        },
        body: JSON.stringify({
            code: couponCode,
            amount: basePrice,
            payment_type: isInstallment ? 'installment' : 'full'
        })
    })
    .then(response => {
        console.log('Coupon API response status:', response.status);
        
        if (!response.ok) {
            if (response.status === 401) {
                throw new Error('Please login to apply coupons.');
            } else if (response.status === 422) {
                return response.json().then(data => {
                    console.log('422 Error data:', data);
                    throw new Error(data.message || 'Invalid coupon data.');
                });
            } else if (response.status === 419) {
                throw new Error('Session expired. Please refresh the page.');
            } else {
                throw new Error(`Server error (${response.status}). Please try again.`);
            }
        }
        return response.json();
    })
    .then(data => {
        console.log('Coupon response:', data);
        
        if (data.success && data.data) {
            appliedCoupon = couponCode;
            currentDiscount = parseFloat(data.data.discount_amount) || 0;
            
            const discountText = data.data.formatted_discount || 'Discount';
            showCouponMessage(`${discountText} applied successfully!`, 'success');
            
            // Update UI
            if (couponInput) couponInput.disabled = true;
            if (couponButton) {
                couponButton.innerHTML = '<i class="fas fa-check"></i> Applied';
                couponButton.disabled = true;
                couponButton.style.background = '#10b981';
            }
            
            updatePriceDisplay();
        } else {
            throw new Error(data.message || 'Failed to apply coupon.');
        }
    })
    .catch(error => {
        console.error('Coupon error:', error);
        showCouponMessage(error.message || 'Failed to apply coupon. Please try again.', 'error');
        
        // Reset button
        if (couponButton) {
            couponButton.disabled = false;
            couponButton.innerHTML = '<i class="fas fa-tag"></i> Apply';
            couponButton.style.background = '';
        }
    });
}

// Remove coupon function
function removeCoupon() {
    console.log('Removing coupon');
    
    appliedCoupon = null;
    currentDiscount = 0;
    
    const couponInput = document.getElementById('couponCode');
    const couponButton = document.querySelector('.coupon-button');
    const couponSuccess = document.getElementById('couponSuccess');
    
    if (couponInput) {
        couponInput.disabled = false;
        couponInput.value = '';
        couponInput.focus();
    }
    
    if (couponButton) {
        couponButton.innerHTML = '<i class="fas fa-tag"></i> Apply';
        couponButton.disabled = false;
        couponButton.style.background = '';
    }
    
    if (couponSuccess) {
        couponSuccess.style.display = 'none';
    }
    
    updatePriceDisplay();
}

// Show coupon message
function showCouponMessage(message, type = 'error') {
    const couponSuccess = document.getElementById('couponSuccess');
    const couponMessage = document.getElementById('couponMessage');
    
    if (!couponSuccess || !couponMessage) {
        console.error('Coupon message elements not found');
        return;
    }
    
    couponMessage.textContent = message;
    couponSuccess.style.display = 'flex';
    
    if (type === 'success') {
        couponSuccess.style.color = '#15803d';
        couponSuccess.style.background = 'rgba(16, 185, 129, 0.1)';
        couponSuccess.style.border = '1px solid rgba(16, 185, 129, 0.2)';
        const icon = couponSuccess.querySelector('i');
        if (icon) icon.className = 'fas fa-check-circle';
    } else {
        couponSuccess.style.color = '#dc2626';
        couponSuccess.style.background = 'rgba(220, 38, 38, 0.1)';
        couponSuccess.style.border = '1px solid rgba(220, 38, 38, 0.2)';
        const icon = couponSuccess.querySelector('i');
        if (icon) icon.className = 'fas fa-exclamation-circle';
    }
    
    // Auto-hide error messages
    if (type === 'error') {
        setTimeout(() => {
            if (couponSuccess) couponSuccess.style.display = 'none';
        }, 5000);
    }
}

// Validate guest form
function validateGuestForm() {
    console.log('validateGuestForm called');
    const customerName = document.getElementById('customerName');
    const customerEmail = document.getElementById('customerEmail');
    const customerPhone = document.getElementById('customerPhone');

    let isValid = true;
    let firstErrorField = null;

    console.log('Field values:', {
        name: customerName?.value,
        email: customerEmail?.value,
        phone: customerPhone?.value
    });

    // Clear previous errors
    [customerName, customerEmail, customerPhone].forEach(input => {
        if (input) {
            input.style.borderColor = '#e5e7eb';
            const errorDiv = input.parentNode.querySelector('.error-message');
            if (errorDiv) errorDiv.remove();
        }
    });

    // Clear account creation error
    const accountError = document.querySelector('.account-error-message');
    if (accountError) accountError.remove();

    // Remove any existing main error message
    const existingMainError = document.querySelector('.main-error-message');
    if (existingMainError) existingMainError.remove();

    // Validate name
    if (!customerName || !customerName.value.trim()) {
        showFieldError(customerName, 'Full name is required');
        if (!firstErrorField) firstErrorField = customerName;
        isValid = false;
    }

    // Validate email
    if (!customerEmail || !customerEmail.value.trim()) {
        showFieldError(customerEmail, 'Email address is required');
        if (!firstErrorField) firstErrorField = customerEmail;
        isValid = false;
    } else if (!isValidEmail(customerEmail.value)) {
        showFieldError(customerEmail, 'Please enter a valid email address');
        if (!firstErrorField) firstErrorField = customerEmail;
        isValid = false;
    }

    // Validate phone
    if (!customerPhone || !customerPhone.value.trim()) {
        showFieldError(customerPhone, 'Phone number is required');
        if (!firstErrorField) firstErrorField = customerPhone;
        isValid = false;
    } else if (!isValidBangladeshPhone(customerPhone.value)) {
        showFieldError(customerPhone, 'Please enter a valid Bangladesh phone number (+880 followed by 10 digits)');
        if (!firstErrorField) firstErrorField = customerPhone;
        isValid = false;
    }

    // Show main error message and focus first error field
    if (!isValid) {
        console.log('Validation failed, showing error message');
        showMainError('Please fill in all required fields correctly.');
        if (firstErrorField) {
            firstErrorField.focus();
            firstErrorField.scrollIntoView({ behavior: 'smooth', block: 'center' });
        }
    }

    console.log('Validation result:', isValid);
    return isValid;
}

// Validate individual field
function validateField() {
    const fieldId = this.id;
    let isValid = true;
    let errorMessage = '';
    
    // Clear previous error
    const errorDiv = this.parentNode.querySelector('.error-message');
    if (errorDiv) errorDiv.remove();
    
    if (this.value.trim()) {
        if (fieldId === 'customerName' && !this.value.trim()) {
            errorMessage = 'Full name is required';
            isValid = false;
        } else if (fieldId === 'customerEmail') {
            if (!this.value.trim()) {
                errorMessage = 'Email address is required';
                isValid = false;
            } else if (!isValidEmail(this.value)) {
                errorMessage = 'Please enter a valid email address';
                isValid = false;
            }
        } else if (fieldId === 'customerPhone') {
            if (!this.value.trim()) {
                errorMessage = 'Phone number is required';
                isValid = false;
            } else if (!isValidBangladeshPhone(this.value)) {
                errorMessage = 'Please enter a valid Bangladesh phone number (+880 followed by 10 digits)';
                isValid = false;
            }
        }
        
        if (!isValid) {
            this.style.borderColor = '#dc2626';
            showFieldError(this, errorMessage);
        } else {
            this.style.borderColor = '#10b981';
        }
    } else {
        this.style.borderColor = '#e5e7eb';
    }
}

// Update hidden fields when form data changes
function updateHiddenFields() {
    const customerName = document.getElementById('customerName');
    const customerEmail = document.getElementById('customerEmail');
    const customerPhone = document.getElementById('customerPhone');

    // Update hidden fields
    const hiddenName = document.getElementById('hiddenCustomerName');
    const hiddenEmail = document.getElementById('hiddenCustomerEmail');
    const hiddenPhone = document.getElementById('hiddenCustomerPhone');

    if (hiddenName && customerName) hiddenName.value = customerName.value;
    if (hiddenEmail && customerEmail) hiddenEmail.value = customerEmail.value;
    if (hiddenPhone && customerPhone) hiddenPhone.value = customerPhone.value;
}

// Helper functions
function isValidEmail(email) {
    const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
    return emailRegex.test(email);
}

function isValidBangladeshPhone(phone) {
    // Check for +880 followed by exactly 10 digits
    const phoneRegex = /^\+880\d{10}$/;
    return phoneRegex.test(phone);
}

function showFieldError(inputElement, message) {
    if (!inputElement) return;
    
    inputElement.style.borderColor = '#dc2626';
    
    // Remove existing error message
    const existingError = inputElement.parentNode.querySelector('.error-message');
    if (existingError) existingError.remove();
    
    const errorDiv = document.createElement('div');
    errorDiv.className = 'error-message';
    errorDiv.style.cssText = `
        color: #dc2626;
        font-size: 14px;
        margin-top: 4px;
        display: flex;
        align-items: center;
        gap: 4px;
    `;
    errorDiv.innerHTML = `
        <svg width="14" height="14" viewBox="0 0 24 24" fill="currentColor">
            <path d="M12 2C6.48 2 2 6.48 2 12s4.48 10 10 10 10-4.48 10-10S17.52 2 12 2zm-2 15l-5-5 1.41-1.41L10 14.17l7.59-7.59L19 8l-9 9z"/>
        </svg>
        ${message}
    `;
    
    inputElement.parentNode.appendChild(errorDiv);
}

function showMainError(message) {
    // Remove existing error message
    const existingError = document.querySelector('.main-error-message');
    if (existingError) existingError.remove();
    
    // Create new error message
    const errorDiv = document.createElement('div');
    errorDiv.className = 'main-error-message';
    errorDiv.style.cssText = `
        background: #fef2f2;
        border: 1px solid #fecaca;
        color: #dc2626;
        padding: 12px 16px;
        border-radius: 8px;
        margin-bottom: 20px;
        font-size: 14px;
        display: flex;
        align-items: center;
        gap: 8px;
        animation: slideDown 0.3s ease-out;
    `;
    errorDiv.innerHTML = `
        <svg width="16" height="16" viewBox="0 0 24 24" fill="currentColor">
            <path d="M12 2C6.48 2 2 6.48 2 12s4.48 10 10 10 10-4.48 10-10S17.52 2 12 2zm-2 15l-5-5 1.41-1.41L10 14.17l7.59-7.59L19 8l-9 9z"/>
        </svg>
        ${message}
    `;
    
    // Insert before checkout form
    const checkoutFormCard = document.querySelector('.checkout-form-card');
    if (checkoutFormCard) {
        checkoutFormCard.insertBefore(errorDiv, checkoutFormCard.firstChild);
    }
    
    // Auto-remove after 10 seconds
    setTimeout(() => {
        if (errorDiv.parentNode) {
            errorDiv.remove();
        }
    }, 10000);
}

function showAccountError(message) {
    // Remove existing error message
    const existingError = document.querySelector('.account-error-message');
    if (existingError) existingError.remove();

    // Create new error message
    const errorDiv = document.createElement('div');
    errorDiv.className = 'account-error-message';
    errorDiv.style.cssText = `
        background: #fef2f2;
        border: 1px solid #fecaca;
        color: #dc2626;
        padding: 12px 16px;
        border-radius: 12px;
        margin-top: 12px;
        font-size: 14px;
        display: flex;
        align-items: center;
        gap: 8px;
        animation: slideDown 0.3s ease-out;
    `;
    errorDiv.innerHTML = `
        <i class="fas fa-exclamation-triangle"></i>
        ${message}
    `;

    // Insert after account options
    const accountOptions = document.querySelector('.account-options');
    if (accountOptions) {
        accountOptions.appendChild(errorDiv);
    }

    // Auto-remove after 8 seconds
    setTimeout(() => {
        if (errorDiv.parentNode) {
            errorDiv.remove();
        }
    }, 8000);
}

// Add animation keyframes for error message
const style = document.createElement('style');
style.textContent = `
    @keyframes slideDown {
        from {
            opacity: 0;
            transform: translateY(-10px);
        }
        to {
            opacity: 1;
            transform: translateY(0);
        }
    }
    
    .error-message {
        animation: fadeIn 0.3s ease-out;
    }
    
    @keyframes fadeIn {
        from { opacity: 0; }
        to { opacity: 1; }
    }
`;
document.head.appendChild(style);

// Make functions globally available for onclick handlers
window.applyCoupon = applyCoupon;
window.removeCoupon = removeCoupon;

// Global error handler for better debugging
window.addEventListener('error', function(e) {
    console.error('JavaScript Error:', e.error);
});

// Console log for debugging
console.log('Checkout page JavaScript initialized', {
    courseData,
    basePrice,
    currentDiscount,
    appliedCoupon
});

// Add a small delay to ensure all elements are rendered
setTimeout(function() {
    // Trigger initial payment method selection if none selected
    const selectedMethod = document.querySelector('input[name="paymentMethod"]:checked');
    if (selectedMethod) {
        handlePaymentMethodChange(selectedMethod.value);
    }
    
    // Check if we're on mobile and adjust accordingly
    if (window.innerWidth <= 768) {
        console.log('Mobile view detected');
        // Add any mobile-specific adjustments here
        const paymentMethods = document.querySelectorAll('.payment-method');
        paymentMethods.forEach(method => {
            method.style.paddingRight = '50px'; // Ensure space for radio button on mobile
        });
    }
}, 500);

// Handle page visibility change (for better UX when user returns to tab)
document.addEventListener('visibilitychange', function() {
    if (!document.hidden) {
        // Refresh price display when user returns to tab
        updatePriceDisplay();
    }
});

// Handle browser back button (prevent accidental navigation during payment)
let isPaymentProcessing = false;
let formSubmissionInProgress = false;

window.addEventListener('beforeunload', function(e) {
    // Only show warning if payment is actually being processed (not during form submission/redirect)
    if (isPaymentProcessing && !formSubmissionInProgress) {
        e.preventDefault();
        e.returnValue = 'Payment is in progress. Are you sure you want to leave?';
        return e.returnValue;
    }
});

// Add keyboard shortcuts for better accessibility
document.addEventListener('keydown', function(e) {
    // Alt + C to focus coupon input
    if (e.altKey && e.key === 'c') {
        e.preventDefault();
        const couponInput = document.getElementById('couponCode');
        if (couponInput && !couponInput.disabled) {
            couponInput.focus();
        }
    }
    
    // Alt + P to focus payment button
    if (e.altKey && e.key === 'p') {
        e.preventDefault();
        const paymentBtn = document.getElementById('paymentBtn');
        const authenticatedPaymentBtn = document.getElementById('authenticatedPaymentBtn');
        
        if (paymentBtn && paymentBtn.style.display !== 'none') {
            paymentBtn.focus();
        } else if (authenticatedPaymentBtn) {
            authenticatedPaymentBtn.focus();
        }
    }
    
    // Escape key to close error messages
    if (e.key === 'Escape') {
        const couponSuccess = document.getElementById('couponSuccess');
        if (couponSuccess && couponSuccess.style.display === 'flex') {
            couponSuccess.style.display = 'none';
        }
        
        const mainError = document.querySelector('.main-error-message');
        if (mainError) {
            mainError.remove();
        }
    }
});

// Smooth scroll to error fields
function scrollToError(element) {
    if (element) {
        element.scrollIntoView({
            behavior: 'smooth',
            block: 'center',
            inline: 'nearest'
        });
    }
}

// Add loading overlay functionality
function showLoadingOverlay(message = 'Processing...') {
    let overlay = document.getElementById('loadingOverlay');
    if (!overlay) {
        overlay = document.createElement('div');
        overlay.id = 'loadingOverlay';
        overlay.style.cssText = `
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(0, 0, 0, 0.7);
            display: flex;
            align-items: center;
            justify-content: center;
            z-index: 9999;
            backdrop-filter: blur(5px);
        `;
        
        overlay.innerHTML = `
            <div style="
                background: white;
                padding: 30px;
                border-radius: 15px;
                text-align: center;
                box-shadow: 0 10px 30px rgba(0, 0, 0, 0.3);
                max-width: 300px;
                width: 90%;
            ">
                <div style="
                    width: 40px;
                    height: 40px;
                    border: 4px solid #f3f3f3;
                    border-top: 4px solid #9144ff;
                    border-radius: 50%;
                    animation: spin 1s linear infinite;
                    margin: 0 auto 15px;
                "></div>
                <p style="
                    margin: 0;
                    color: #333;
                    font-size: 16px;
                    font-weight: 500;
                ">${message}</p>
            </div>
        `;
        
        document.body.appendChild(overlay);
        
        // Add spin animation
        const spinStyle = document.createElement('style');
        spinStyle.textContent = `
            @keyframes spin {
                0% { transform: rotate(0deg); }
                100% { transform: rotate(360deg); }
            }
        `;
        document.head.appendChild(spinStyle);
    } else {
        overlay.style.display = 'flex';
        overlay.querySelector('p').textContent = message;
    }
}

function hideLoadingOverlay() {
    const overlay = document.getElementById('loadingOverlay');
    if (overlay) {
        overlay.style.display = 'none';
    }
}

// Enhanced form submission with loading overlay - removed to prevent conflicts with validation

// Add price animation
function animatePrice(element) {
    if (element) {
        element.style.transform = 'scale(1.05)';
        element.style.transition = 'transform 0.2s ease';
        setTimeout(() => {
            element.style.transform = 'scale(1)';
        }, 200);
    }
}

// Enhanced price update with animation
const originalUpdatePriceDisplay = updatePriceDisplay;
updatePriceDisplay = function() {
    originalUpdatePriceDisplay();
    
    // Animate total amount
    const totalAmountEl = document.getElementById('totalAmount');
    if (totalAmountEl) {
        animatePrice(totalAmountEl);
    }
};

// Add tooltip functionality for better UX
function addTooltips() {
    const tooltipElements = [
        {
            selector: '.payment-method[data-method="installment"]',
            text: 'Pay in 2 installments over 2 months with no extra fees'
        },
        {
            selector: '#couponCode',
            text: 'Enter your coupon code here to get additional discount'
        },
        {
            selector: '.checkout-button',
            text: 'Secure payment powered by SSL Commerce'
        }
    ];
    
    tooltipElements.forEach(({ selector, text }) => {
        const element = document.querySelector(selector);
        if (element) {
            element.setAttribute('title', text);
            element.setAttribute('data-tooltip', text);
        }
    });
}

// Initialize tooltips
addTooltips();

// Handle network connectivity
function handleNetworkStatus() {
    function updateOnlineStatus() {
        const isOnline = navigator.onLine;
        const forms = document.querySelectorAll('#paymentForm, #authenticatedPaymentForm');
        const buttons = document.querySelectorAll('#paymentBtn, #authenticatedPaymentBtn');
        
        if (!isOnline) {
            forms.forEach(form => {
                const offlineMessage = document.createElement('div');
                offlineMessage.className = 'offline-message';
                offlineMessage.style.cssText = `
                    background: #fef2f2;
                    border: 1px solid #fecaca;
                    color: #dc2626;
                    padding: 12px 16px;
                    border-radius: 8px;
                    margin-bottom: 15px;
                    font-size: 14px;
                    display: flex;
                    align-items: center;
                    gap: 8px;
                `;
                offlineMessage.innerHTML = `
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="currentColor">
                        <path d="M12 2C6.48 2 2 6.48 2 12s4.48 10 10 10 10-4.48 10-10S17.52 2 12 2zm-2 15l-5-5 1.41-1.41L10 14.17l7.59-7.59L19 8l-9 9z"/>
                    </svg>
                    No internet connection. Please check your connection and try again.
                `;
                
                if (!form.querySelector('.offline-message')) {
                    form.insertBefore(offlineMessage, form.firstChild);
                }
            });
            
            buttons.forEach(button => {
                button.disabled = true;
                button.style.opacity = '0.5';
            });
        } else {
            // Remove offline messages
            document.querySelectorAll('.offline-message').forEach(msg => msg.remove());
            
            buttons.forEach(button => {
                if (!button.innerHTML.includes('Processing')) {
                    button.disabled = false;
                    button.style.opacity = '1';
                }
            });
        }
    }
    
    window.addEventListener('online', updateOnlineStatus);
    window.addEventListener('offline', updateOnlineStatus);
    
    // Initial check
    updateOnlineStatus();
}

// Initialize network status handling
handleNetworkStatus();

// Performance monitoring
const performanceMonitor = {
    startTime: performance.now(),
    
    logEvent: function(eventName) {
        const currentTime = performance.now();
        const timeSinceStart = currentTime - this.startTime;
        console.log(`Performance: ${eventName} at ${timeSinceStart.toFixed(2)}ms`);
    },
    
    measureFunction: function(fn, name) {
        return function(...args) {
            const start = performance.now();
            const result = fn.apply(this, args);
            const end = performance.now();
            console.log(`Performance: ${name} took ${(end - start).toFixed(2)}ms`);
            return result;
        };
    }
};

// Wrap key functions with performance monitoring (only if console exists)
if (typeof console !== 'undefined' && console.log) {
    // Store original functions to avoid infinite recursion
    const originalUpdatePriceDisplay = updatePriceDisplay;
    const originalApplyCoupon = applyCoupon;
    
    updatePriceDisplay = performanceMonitor.measureFunction(originalUpdatePriceDisplay, 'updatePriceDisplay');
    applyCoupon = performanceMonitor.measureFunction(originalApplyCoupon, 'applyCoupon');
}

// Log initialization complete
performanceMonitor.logEvent('JavaScript initialization complete');

// Final initialization check
setTimeout(() => {
    console.log('Final status check:', {
        paymentMethodsInitialized: document.querySelectorAll('.payment-method').length > 0,
        couponHandlersInitialized: document.getElementById('couponCode') !== null,
        formsInitialized: document.querySelectorAll('#paymentForm, #authenticatedPaymentForm').length > 0,
        priceDisplayWorking: document.getElementById('totalAmount') !== null
    });
}, 1000);
</script>
@endpush
