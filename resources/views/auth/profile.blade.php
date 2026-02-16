@extends('layout.app')

@section('title', 'My Profile - World Cup 2026')

@section('content')
<div class="container mt-5">
    <div class="row">
        <div class="col-md-3">
            <div class="card">
                <div class="card-header">
                    <h5>Profile Menu</h5>
                </div>
                <div class="list-group list-group-flush">
                    <a href="#" class="list-group-item list-group-item-action active">
                        <i class="fas fa-user"></i> Personal Information
                    </a>
                    <a href="{{ route('fanid.index') }}" class="list-group-item list-group-item-action">
                        <i class="fas fa-id-card"></i> Fan ID
                    </a>
                    <a href="{{ route('cart.index') }}" class="list-group-item list-group-item-action">
                        <i class="fas fa-shopping-cart"></i> My Cart
                    </a>
                    <a href="#" class="list-group-item list-group-item-action">
                        <i class="fas fa-ticket-alt"></i> My Tickets
                    </a>
                    <a href="#" class="list-group-item list-group-item-action">
                        <i class="fas fa-cog"></i> Settings
                    </a>
                </div>
            </div>
        </div>
        <div class="col-md-9">
            <div class="card">
                <div class="card-header">
                    <h4>Personal Information</h4>
                </div>
                <div class="card-body">
                    <form method="POST" action="{{ route('profile.update') }}">
                        @csrf
                        @method('PUT')
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="name" class="form-label">Full Name</label>
                                <input type="text" class="form-control" id="name" name="name" 
                                       value="{{ auth()->user()->name ?? '' }}" required>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label for="email" class="form-label">Email Address</label>
                                <input type="email" class="form-control" id="email" name="email" 
                                       value="{{ auth()->user()->email ?? '' }}" required>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="phone" class="form-label">Phone Number</label>
                                <input type="tel" class="form-control" id="phone" name="phone" 
                                       value="{{ auth()->user()->phone ?? '' }}">
                            </div>
                            <div class="col-md-6 mb-3">
                                <label for="nationality" class="form-label">Nationality</label>
                                <select class="form-select" id="nationality" name="nationality">
                                    <option value="">Select Nationality</option>
                                    <option value="usa" {{ (auth()->user()->nationality ?? '') == 'usa' ? 'selected' : '' }}>USA</option>
                                    <option value="canada" {{ (auth()->user()->nationality ?? '') == 'canada' ? 'selected' : '' }}>Canada</option>
                                    <option value="mexico" {{ (auth()->user()->nationality ?? '') == 'mexico' ? 'selected' : '' }}>Mexico</option>
                                </select>
                            </div>
                        </div>
                        <div class="mb-3">
                            <label for="address" class="form-label">Address</label>
                            <textarea class="form-control" id="address" name="address" rows="3">{{ auth()->user()->address ?? '' }}</textarea>
                        </div>
                        <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                            <button type="submit" class="btn btn-primary">Update Profile</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
