@extends('layout.app')

@section('title', 'Select Category - World Cup 2026')

@section('content')
<div class="container mt-5">
    <div class="row">
        <div class="col-12">
            <h2>Select Ticket Category</h2>
            <p class="text-muted">Choose your preferred ticket category for World Cup 2026 matches</p>
        </div>
    </div>
    
    <div class="row mt-4">
        <div class="col-md-4 mb-4">
            <div class="card h-100">
                <div class="card-body">
                    <h5 class="card-title">Category 1 - Premium</h5>
                    <h6 class="card-subtitle mb-2 text-muted">$500 - $1,200</h6>
                    <ul class="card-text">
                        <li>Best seats in the stadium</li>
                        <li>VIP access</li>
                        <li>Complimentary food and beverages</li>
                        <li>Dedicated entrance</li>
                    </ul>
                </div>
                <div class="card-footer">
                    <form method="POST" action="{{ route('checkout.category.store') }}">
                        @csrf
                        <input type="hidden" name="category" value="1">
                        <button type="submit" class="btn btn-primary w-100">Select Category 1</button>
                    </form>
                </div>
            </div>
        </div>
        
        <div class="col-md-4 mb-4">
            <div class="card h-100">
                <div class="card-body">
                    <h5 class="card-title">Category 2 - Standard</h5>
                    <h6 class="card-subtitle mb-2 text-muted">$250 - $600</h6>
                    <ul class="card-text">
                        <li>Good seats with clear view</li>
                        <li>Standard stadium access</li>
                        <li>Food and beverage available</li>
                        <li>Regular entrance</li>
                    </ul>
                </div>
                <div class="card-footer">
                    <form method="POST" action="{{ route('checkout.category.store') }}">
                        @csrf
                        <input type="hidden" name="category" value="2">
                        <button type="submit" class="btn btn-primary w-100">Select Category 2</button>
                    </form>
                </div>
            </div>
        </div>
        
        <div class="col-md-4 mb-4">
            <div class="card h-100">
                <div class="card-body">
                    <h5 class="card-title">Category 3 - Economy</h5>
                    <h6 class="card-subtitle mb-2 text-muted">$100 - $250</h6>
                    <ul class="card-text">
                        <li>Budget-friendly option</li>
                        <li>Standard stadium access</li>
                        <li>Food and beverage available</li>
                        <li>Regular entrance</li>
                    </ul>
                </div>
                <div class="card-footer">
                    <form method="POST" action="{{ route('checkout.category.store') }}">
                        @csrf
                        <input type="hidden" name="category" value="3">
                        <button type="submit" class="btn btn-primary w-100">Select Category 3</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
