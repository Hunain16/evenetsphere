@extends('layouts.public')

@section('title', 'Payment - ' . $event->title)

@push('styles')
<style>
    .payment-card {
        background: white;
        border-radius: 15px;
        box-shadow: 0 5px 20px rgba(0,0,0,0.1);
        overflow: hidden;
    }
    
    .payment-header {
        background: linear-gradient(135deg, #007bff, #0056b3);
        color: white;
        padding: 30px;
        text-align: center;
    }
    
    .payment-amount {
        font-size: 3rem;
        font-weight: bold;
        margin: 10px 0;
    }
    
    .form-group {
        margin-bottom: 20px;
    }
    
    .form-control {
        border-radius: 8px;
        border: 2px solid #e9ecef;
        padding: 12px 15px;
        transition: border-color 0.3s ease;
    }
    
    .form-control:focus {
        border-color: #007bff;
        box-shadow: 0 0 0 0.2rem rgba(0,123,255,0.25);
    }
    
    .payment-method-card {
        border: 2px solid #e9ecef;
        border-radius: 10px;
        padding: 15px;
        margin-bottom: 15px;
        cursor: pointer;
        transition: all 0.3s ease;
    }
    
    .payment-method-card:hover {
        border-color: #007bff;
        background-color: #f8f9fa;
    }
    
    .payment-method-card.selected {
        border-color: #007bff;
        background-color: #e3f2fd;
    }
    
    .payment-method-icon {
        font-size: 24px;
        margin-right: 10px;
    }
    
    .card-input-group {
        display: flex;
        gap: 15px;
    }
    
    .security-badge {
        display: flex;
        align-items: center;
        background: #e8f5e8;
        color: #2e7d32;
        padding: 10px 15px;
        border-radius: 8px;
        margin-top: 20px;
    }
    
    .btn-pay {
        background: linear-gradient(135deg, #28a745, #20c997);
        border: none;
        border-radius: 25px;
        padding: 15px 40px;
        font-size: 18px;
        font-weight: 600;
        color: white;
        transition: transform 0.3s ease;
    }
    
    .btn-pay:hover {
        transform: translateY(-2px);
        color: white;
    }
</style>
@endpush

@section('content')
<div class="container mt-4">
    <!-- Header -->
    <div class="row mb-4">
        <div class="col-12">
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="{{ route('home') }}">Home</a></li>
                    <li class="breadcrumb-item"><a href="{{ route('events.index') }}">Events</a></li>
                    <li class="breadcrumb-item"><a href="{{ route('events.show', $event) }}">{{ $event->title }}</a></li>
                    <li class="breadcrumb-item active">Payment</li>
                </ol>
            </nav>
        </div>
    </div>

    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="payment-card">
                <!-- Payment Header -->
                <div class="payment-header">
                    <h2>Complete Your Registration</h2>
                    <div class="payment-amount">${{ number_format($paymentDetails['amount'], 2) }}</div>
                    <p class="mb-0">{{ $paymentDetails['description'] }}</p>
                </div>

                <!-- Payment Form -->
                <div class="p-4">
                    <form action="{{ route('payments.process') }}" method="POST" id="paymentForm">
                        @csrf
                        <input type="hidden" name="item_type" value="{{ $paymentDetails['item_type'] }}">
                        <input type="hidden" name="item_id" value="{{ $paymentDetails['item_id'] }}">
                        <input type="hidden" name="amount" value="{{ $paymentDetails['amount'] }}">

                        <!-- Payment Method Selection -->
                        <div class="form-group">
                            <label class="form-label"><strong>Payment Method</strong></label>
                            
                            <div class="payment-method-card" onclick="selectPaymentMethod('credit_card')">
                                <input type="radio" name="payment_method" value="credit_card" id="credit_card" checked>
                                <label for="credit_card" class="d-flex align-items-center mb-0">
                                    <i class="fas fa-credit-card payment-method-icon text-primary"></i>
                                    <div>
                                        <strong>Credit Card</strong>
                                        <div class="text-muted small">Visa, MasterCard, American Express</div>
                                    </div>
                                </label>
                            </div>

                            <div class="payment-method-card" onclick="selectPaymentMethod('debit_card')">
                                <input type="radio" name="payment_method" value="debit_card" id="debit_card">
                                <label for="debit_card" class="d-flex align-items-center mb-0">
                                    <i class="fas fa-credit-card payment-method-icon text-success"></i>
                                    <div>
                                        <strong>Debit Card</strong>
                                        <div class="text-muted small">Direct payment from your bank account</div>
                                    </div>
                                </label>
                            </div>

                            <div class="payment-method-card" onclick="selectPaymentMethod('paypal')">
                                <input type="radio" name="payment_method" value="paypal" id="paypal">
                                <label for="paypal" class="d-flex align-items-center mb-0">
                                    <i class="fab fa-paypal payment-method-icon text-info"></i>
                                    <div>
                                        <strong>PayPal</strong>
                                        <div class="text-muted small">Pay with your PayPal account</div>
                                    </div>
                                </label>
                            </div>
                        </div>

                        <!-- Card Details (shown for card payments) -->
                        <div id="cardDetails">
                            <div class="form-group">
                                <label for="cardholder_name" class="form-label">Cardholder Name</label>
                                <input type="text" class="form-control" id="cardholder_name" name="cardholder_name" 
                                       placeholder="John Doe" required>
                                @error('cardholder_name')
                                    <div class="text-danger small">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="form-group">
                                <label for="card_number" class="form-label">Card Number</label>
                                <input type="text" class="form-control" id="card_number" name="card_number" 
                                       placeholder="1234 5678 9012 3456" maxlength="19" required>
                                @error('card_number')
                                    <div class="text-danger small">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="card-input-group">
                                <div class="form-group flex-fill">
                                    <label for="expiry_month" class="form-label">Expiry Month</label>
                                    <select class="form-control" id="expiry_month" name="expiry_month" required>
                                        <option value="">Month</option>
                                        @for($i = 1; $i <= 12; $i++)
                                            <option value="{{ $i }}">{{ str_pad($i, 2, '0', STR_PAD_LEFT) }}</option>
                                        @endfor
                                    </select>
                                </div>
                                <div class="form-group flex-fill">
                                    <label for="expiry_year" class="form-label">Expiry Year</label>
                                    <select class="form-control" id="expiry_year" name="expiry_year" required>
                                        <option value="">Year</option>
                                        @for($i = date('Y'); $i <= date('Y') + 10; $i++)
                                            <option value="{{ $i }}">{{ $i }}</option>
                                        @endfor
                                    </select>
                                </div>
                                <div class="form-group" style="width: 100px;">
                                    <label for="cvv" class="form-label">CVV</label>
                                    <input type="text" class="form-control" id="cvv" name="cvv" 
                                           placeholder="123" maxlength="3" required>
                                </div>
                            </div>
                        </div>

                        <!-- Billing Address -->
                        <div class="form-group">
                            <label class="form-label"><strong>Billing Address</strong></label>
                            
                            <div class="form-group">
                                <input type="text" class="form-control" name="billing_address" 
                                       placeholder="Street Address" required>
                            </div>
                            
                            <div class="row">
                                <div class="col-md-6">
                                    <input type="text" class="form-control" name="billing_city" 
                                           placeholder="City" required>
                                </div>
                                <div class="col-md-6">
                                    <input type="text" class="form-control" name="billing_state" 
                                           placeholder="State/Province" required>
                                </div>
                            </div>
                            
                            <div class="row mt-3">
                                <div class="col-md-6">
                                    <input type="text" class="form-control" name="billing_zip" 
                                           placeholder="ZIP/Postal Code" required>
                                </div>
                                <div class="col-md-6">
                                    <input type="text" class="form-control" name="billing_country" 
                                           placeholder="Country" required>
                                </div>
                            </div>
                        </div>

                        <!-- Security Notice -->
                        <div class="security-badge">
                            <i class="fas fa-shield-alt me-2"></i>
                            <div>
                                <strong>Secure Payment</strong><br>
                                <small>Your payment information is encrypted and secure. We do not store your card details.</small>
                            </div>
                        </div>

                        <!-- Submit Button -->
                        <div class="text-center mt-4">
                            <button type="submit" class="btn btn-pay">
                                <i class="fas fa-lock me-2"></i>
                                Complete Payment - ${{ number_format($paymentDetails['amount'], 2) }}
                            </button>
                        </div>

                        <div class="text-center mt-3">
                            <small class="text-muted">
                                By clicking "Complete Payment", you agree to our 
                                <a href="#">Terms of Service</a> and <a href="#">Privacy Policy</a>
                            </small>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script>
function selectPaymentMethod(method) {
    // Update radio button
    document.querySelectorAll('input[name="payment_method"]').forEach(radio => {
        radio.checked = radio.value === method;
    });
    
    // Update visual selection
    document.querySelectorAll('.payment-method-card').forEach(card => {
        card.classList.remove('selected');
    });
    event.currentTarget.classList.add('selected');
    
    // Show/hide card details
    const cardDetails = document.getElementById('cardDetails');
    if (method === 'credit_card' || method === 'debit_card') {
        cardDetails.style.display = 'block';
        cardDetails.querySelectorAll('input, select').forEach(input => {
            input.required = true;
        });
    } else {
        cardDetails.style.display = 'none';
        cardDetails.querySelectorAll('input, select').forEach(input => {
            input.required = false;
        });
    }
}

// Format card number input
document.getElementById('card_number').addEventListener('input', function(e) {
    let value = e.target.value.replace(/\s/g, '').replace(/[^0-9]/gi, '');
    let formattedValue = value.match(/.{1,4}/g)?.join(' ') || value;
    e.target.value = formattedValue;
});

// Initialize default selection
document.addEventListener('DOMContentLoaded', function() {
    selectPaymentMethod('credit_card');
});
</script>
@endpush
@endsection
