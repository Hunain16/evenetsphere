<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Payment - EventSphere</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
</head>
<body>
    <!-- Navigation -->
    <nav class="navbar navbar-expand-lg navbar-dark bg-primary">
        <div class="container">
            <a class="navbar-brand" href="{{ route('home') }}">
                <i class="fas fa-calendar-alt"></i> EventSphere
            </a>
            
            <div class="navbar-nav me-auto">
                <a class="nav-link" href="{{ route('events.index') }}">Events</a>
                <a class="nav-link" href="{{ route('dashboard') }}">Dashboard</a>
                <a class="nav-link" href="{{ route('registrations.my-registrations') }}">My Registrations</a>
            </div>
            
            <div class="navbar-nav">
                <div class="nav-item dropdown">
                    <a class="nav-link dropdown-toggle" href="#" id="navbarDropdown" role="button" data-bs-toggle="dropdown">
                        <i class="fas fa-user"></i> {{ auth()->user()->name }}
                    </a>
                    <ul class="dropdown-menu">
                        <li><a class="dropdown-item" href="{{ route('profile.show') }}">
                            <i class="fas fa-user-circle"></i> Profile
                        </a></li>
                        <li><hr class="dropdown-divider"></li>
                        <li>
                            <form method="POST" action="{{ route('logout') }}" class="d-inline">
                                @csrf
                                <button type="submit" class="dropdown-item">
                                    <i class="fas fa-sign-out-alt"></i> Logout
                                </button>
                            </form>
                        </li>
                    </ul>
                </div>
            </div>
        </div>
    </nav>

    <div class="container mt-4">
        <div class="row justify-content-center">
            <div class="col-md-8">
                <div class="card">
                    <div class="card-header">
                        <h4><i class="fas fa-credit-card"></i> Complete Payment</h4>
                    </div>
                    <div class="card-body">
                        <!-- Event Details -->
                        <div class="row mb-4">
                            <div class="col-md-6">
                                <h5>Event Details</h5>
                                <p><strong>Event:</strong> {{ $registration->event->title }}</p>
                                <p><strong>Date:</strong> {{ $registration->event->formatted_date }}</p>
                                <p><strong>Time:</strong> {{ $registration->event->formatted_time }}</p>
                                <p><strong>Venue:</strong> {{ $registration->event->venue }}</p>
                            </div>
                            <div class="col-md-6">
                                <h5>Payment Details</h5>
                                <p><strong>Registration Fee:</strong> ₹{{ number_format($registration->amount_paid, 2) }}</p>
                                <p><strong>Registration ID:</strong> #{{ $registration->id }}</p>
                                <p><strong>Status:</strong> 
                                    <span class="badge {{ $registration->status_badge }}">{{ ucfirst($registration->status) }}</span>
                                </p>
                            </div>
                        </div>

                        @if ($errors->any())
                            <div class="alert alert-danger">
                                <ul class="mb-0">
                                    @foreach ($errors->all() as $error)
                                        <li>{{ $error }}</li>
                                    @endforeach
                                </ul>
                            </div>
                        @endif

                        <!-- Payment Form -->
                        <form method="POST" action="{{ route('registrations.payment.process', $registration) }}">
                            @csrf
                            
                            <div class="mb-4">
                                <h5>Payment Method</h5>
                                <div class="row">
                                    <div class="col-md-4 mb-2">
                                        <div class="form-check">
                                            <input class="form-check-input" type="radio" name="payment_method" id="card" value="card" checked>
                                            <label class="form-check-label" for="card">
                                                <i class="fas fa-credit-card text-primary"></i> Credit/Debit Card
                                            </label>
                                        </div>
                                    </div>
                                    <div class="col-md-4 mb-2">
                                        <div class="form-check">
                                            <input class="form-check-input" type="radio" name="payment_method" id="upi" value="upi">
                                            <label class="form-check-label" for="upi">
                                                <i class="fas fa-mobile-alt text-success"></i> UPI
                                            </label>
                                        </div>
                                    </div>
                                    <div class="col-md-4 mb-2">
                                        <div class="form-check">
                                            <input class="form-check-input" type="radio" name="payment_method" id="netbanking" value="netbanking">
                                            <label class="form-check-label" for="netbanking">
                                                <i class="fas fa-university text-info"></i> Net Banking
                                            </label>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- Card Payment Details -->
                            <div id="card-details" class="payment-details">
                                <h6>Card Details</h6>
                                <div class="row">
                                    <div class="col-md-8 mb-3">
                                        <label for="card_number" class="form-label">Card Number</label>
                                        <input type="text" class="form-control" id="card_number" placeholder="1234 5678 9012 3456" maxlength="19">
                                    </div>
                                    <div class="col-md-4 mb-3">
                                        <label for="cvv" class="form-label">CVV</label>
                                        <input type="text" class="form-control" id="cvv" placeholder="123" maxlength="3">
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col-md-6 mb-3">
                                        <label for="expiry_month" class="form-label">Expiry Month</label>
                                        <select class="form-control" id="expiry_month">
                                            <option value="">Select Month</option>
                                            @for($i = 1; $i <= 12; $i++)
                                                <option value="{{ sprintf('%02d', $i) }}">{{ sprintf('%02d', $i) }}</option>
                                            @endfor
                                        </select>
                                    </div>
                                    <div class="col-md-6 mb-3">
                                        <label for="expiry_year" class="form-label">Expiry Year</label>
                                        <select class="form-control" id="expiry_year">
                                            <option value="">Select Year</option>
                                            @for($i = date('Y'); $i <= date('Y') + 10; $i++)
                                                <option value="{{ $i }}">{{ $i }}</option>
                                            @endfor
                                        </select>
                                    </div>
                                </div>
                            </div>

                            <!-- UPI Payment Details -->
                            <div id="upi-details" class="payment-details" style="display: none;">
                                <h6>UPI Details</h6>
                                <div class="mb-3">
                                    <label for="upi_id" class="form-label">UPI ID</label>
                                    <input type="text" class="form-control" id="upi_id" placeholder="yourname@upi">
                                </div>
                            </div>

                            <!-- Net Banking Details -->
                            <div id="netbanking-details" class="payment-details" style="display: none;">
                                <h6>Select Your Bank</h6>
                                <div class="mb-3">
                                    <select class="form-control" id="bank">
                                        <option value="">Select Bank</option>
                                        <option value="sbi">State Bank of India</option>
                                        <option value="hdfc">HDFC Bank</option>
                                        <option value="icici">ICICI Bank</option>
                                        <option value="axis">Axis Bank</option>
                                        <option value="pnb">Punjab National Bank</option>
                                    </select>
                                </div>
                            </div>

                            <!-- Transaction ID (for demo purposes) -->
                            <div class="mb-3">
                                <label for="transaction_id" class="form-label">Transaction ID *</label>
                                <input type="text" class="form-control" id="transaction_id" name="transaction_id" 
                                       value="TXN{{ time() }}" required readonly>
                                <small class="text-muted">This is a demo transaction ID</small>
                            </div>

                            <!-- Payment Summary -->
                            <div class="card bg-light mb-4">
                                <div class="card-body">
                                    <h6>Payment Summary</h6>
                                    <div class="d-flex justify-content-between">
                                        <span>Registration Fee:</span>
                                        <span>₹{{ number_format($registration->amount_paid, 2) }}</span>
                                    </div>
                                    <div class="d-flex justify-content-between">
                                        <span>Processing Fee:</span>
                                        <span>₹0.00</span>
                                    </div>
                                    <hr>
                                    <div class="d-flex justify-content-between fw-bold">
                                        <span>Total Amount:</span>
                                        <span>₹{{ number_format($registration->amount_paid, 2) }}</span>
                                    </div>
                                </div>
                            </div>

                            <div class="d-flex justify-content-between">
                                <a href="{{ route('events.show', $registration->event) }}" class="btn btn-secondary">
                                    <i class="fas fa-arrow-left"></i> Back to Event
                                </a>
                                <button type="submit" class="btn btn-success">
                                    <i class="fas fa-credit-card"></i> Pay ₹{{ number_format($registration->amount_paid, 2) }}
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // Show/hide payment details based on selected method
        document.querySelectorAll('input[name="payment_method"]').forEach(radio => {
            radio.addEventListener('change', function() {
                document.querySelectorAll('.payment-details').forEach(detail => {
                    detail.style.display = 'none';
                });
                
                const selectedMethod = this.value;
                const detailsDiv = document.getElementById(selectedMethod + '-details');
                if (detailsDiv) {
                    detailsDiv.style.display = 'block';
                }
            });
        });

        // Format card number input
        document.getElementById('card_number')?.addEventListener('input', function(e) {
            let value = e.target.value.replace(/\s/g, '').replace(/[^0-9]/gi, '');
            let formattedValue = value.match(/.{1,4}/g)?.join(' ') || value;
            e.target.value = formattedValue;
        });
    </script>
</body>
</html>
