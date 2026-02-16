@extends('layout.app')

@section('title', 'Payment - World Cup 2026')

@section('content')
<div class="container mt-5">
    <div class="row">
        <div class="col-12">
            <h2>Payment Information</h2>
            <p class="text-muted">Complete your ticket purchase</p>
        </div>
    </div>
    
    <!-- Progress Bar -->
    <div class="row mb-4">
        <div class="col-12">
            <div class="progress">
                <div class="progress-bar" role="progressbar" style="width: 66%" aria-valuenow="66" aria-valuemin="0" aria-valuemax="100">66%</div>
            </div>
            <div class="d-flex justify-content-between mt-2">
                <small class="text-success">✓ Category Selected</small>
                <small class="text-success">✓ Personal Information</small>
                <small class="text-primary">Payment</small>
            </div>
        </div>
    </div>
    
    <div class="row">
        <div class="col-md-8">
            <form method="POST" action="{{ route('checkout.payment.store') }}">
                @csrf
                
                <div class="card">
                    <div class="card-header">
                        <h5>Payment Method</h5>
                    </div>
                    <div class="card-body">
                        <div class="mb-3">
                            <div class="form-check">
                                <input class="form-check-input" type="radio" name="payment_method" 
                                       id="credit_card" value="credit_card" checked>
                                <label class="form-check-label" for="credit_card">
                                    Credit/Debit Card
                                </label>
                            </div>
                            <div class="form-check">
                                <input class="form-check-input" type="radio" name="payment_method" 
                                       id="paypal" value="paypal">
                                <label class="form-check-label" for="paypal">
                                    PayPal
                                </label>
                            </div>
                        </div>
                        
                        <!-- Credit Card Form -->
                        <div id="credit_card_form">
                            <div class="mb-3">
                                <label for="card_number" class="form-label">Card Number *</label>
                                <input type="text" class="form-control @error('card_number') is-invalid @enderror" 
                                       id="card_number" name="card_number" placeholder="1234 5678 9012 3456" required>
                                @error('card_number')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            
                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label for="card_expiry" class="form-label">Expiry Date *</label>
                                    <input type="text" class="form-control @error('card_expiry') is-invalid @enderror" 
                                           id="card_expiry" name="card_expiry" placeholder="MM/YY" required>
                                    @error('card_expiry')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label for="card_cvv" class="form-label">CVV *</label>
                                    <input type="text" class="form-control @error('card_cvv') is-invalid @enderror" 
                                           id="card_cvv" name="card_cvv" placeholder="123" required>
                                    @error('card_cvv')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                            
                            <div class="mb-3">
                                <label for="cardholder_name" class="form-label">Cardholder Name *</label>
                                <input type="text" class="form-control @error('cardholder_name') is-invalid @enderror" 
                                       id="cardholder_name" name="cardholder_name" required>
                                @error('cardholder_name')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                        
                        <!-- Billing Address -->
                        <hr>
                        <h6>Billing Address</h6>
                        <div class="mb-3">
                            <div class="form-check">
                                <input class="form-check-input" type="checkbox" id="same_as_shipping" checked>
                                <label class="form-check-label" for="same_as_shipping">
                                    Same as personal information
                                </label>
                            </div>
                        </div>
                        
                        <div id="billing_address" style="display: none;">
                            <div class="mb-3">
                                <label for="billing_address" class="form-label">Billing Address</label>
                                <input type="text" class="form-control" id="billing_address" name="billing_address">
                            </div>
                        </div>
                    </div>
                </div>
                
                <div class="card mt-3">
                    <div class="card-header">
                        <h5>Terms and Conditions</h5>
                    </div>
                    <div class="card-body">
                        <div class="form-check mb-3">
                            <input class="form-check-input" type="checkbox" id="terms" name="terms" required>
                            <label class="form-check-label" for="terms">
                                I agree to the <a href="#" data-bs-toggle="modal" data-bs-target="#termsModal">Terms and Conditions</a> *
                            </label>
                        </div>
                        <div class="form-check">
                            <input class="form-check-input" type="checkbox" id="privacy" name="privacy" required>
                            <label class="form-check-label" for="privacy">
                                I agree to the <a href="#" data-bs-toggle="modal" data-bs-target="#privacyModal">Privacy Policy</a> *
                            </label>
                        </div>
                    </div>
                </div>
                
                <div class="d-flex justify-content-between mt-4">
                    <a href="{{ route('checkout.personal') }}" class="btn btn-secondary">Back</a>
                    <button type="submit" class="btn btn-success">Complete Purchase</button>
                </div>
            </form>
        </div>
        
        <div class="col-md-4">
            <div class="card">
                <div class="card-header">
                    <h5>Order Summary</h5>
                </div>
                <div class="card-body">
                    <p><strong>Category:</strong> Category {{ session('selected_category', '2') }}</p>
                    <p><strong>Name:</strong> {{ session('first_name', '') }} {{ session('last_name', '') }}</p>
                    <p><strong>Email:</strong> {{ session('email', '') }}</p>
                    <hr>
                    <div class="d-flex justify-content-between">
                        <span>Subtotal:</span>
                        <span>${{ session('subtotal', '250.00') }}</span>
                    </div>
                    <div class="d-flex justify-content-between">
                        <span>Service Fee:</span>
                        <span>${{ session('service_fee', '25.00') }}</span>
                    </div>
                    <div class="d-flex justify-content-between">
                        <span>Tax:</span>
                        <span>${{ session('tax', '20.00') }}</span>
                    </div>
                    <hr>
                    <div class="d-flex justify-content-between">
                        <strong>Total:</strong>
                        <strong>${{ session('total', '295.00') }}</strong>
                    </div>
                </div>
            </div>
            
            <div class="card mt-3">
                <div class="card-body">
                    <h6>Security Information</h6>
                    <p class="small text-muted">
                        <i class="fas fa-lock"></i> Your payment information is encrypted and secure.
                        We use industry-standard SSL technology to protect your data.
                    </p>
                    <div class="d-flex justify-content-center">
                        <img src="/images/visa-logo.jpg" alt="Visa" height="30" class="mx-1">
                        <img src="/images/bank-of-ame.png" alt="Mastercard" height="30" class="mx-1">
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Terms Modal -->
<div class="modal fade" id="termsModal" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Terms and Conditions</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <h6>Ticket Terms</h6>
                <ul>
                    <li>All tickets are non-refundable and non-transferable</li>
                    <li>Valid ID required for entry</li>
                    <li>Children under 2 years old enter free</li>
                    <li>Prohibited items: weapons, glass containers, professional cameras</li>
                </ul>
                <h6>Payment Terms</h6>
                <ul>
                    <li>Payment must be completed at time of purchase</li>
                    <li>All prices are in USD</li>
                    <li>Additional fees may apply for international transactions</li>
                </ul>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
            </div>
        </div>
    </div>
</div>

<!-- Privacy Modal -->
<div class="modal fade" id="privacyModal" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Privacy Policy</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <h6>Data Collection</h6>
                <p>We collect personal information necessary for ticket purchase and stadium entry.</p>
                <h6>Data Usage</h6>
                <p>Your information is used solely for ticket processing, event access, and communication regarding your purchase.</p>
                <h6>Data Protection</h6>
                <p>We implement appropriate security measures to protect your personal data.</p>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
            </div>
        </div>
    </div>
</div>

<script>
document.getElementById('same_as_shipping').addEventListener('change', function() {
    const billingAddress = document.getElementById('billing_address');
    billingAddress.style.display = this.checked ? 'none' : 'block';
});
</script>
@endsection
