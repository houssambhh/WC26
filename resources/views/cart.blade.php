@extends('layout.app')

@section('content')
    <link rel="stylesheet" href="{{ asset('css/home.css') }}">

    <div class="header" style="margin-top: 20px;">
        <h1>MY TICKETS</h1>
    </div>

    @if(empty($tickets))
        <div class="matches-container" style="max-width: 900px;">
            <div class="match-card" style="justify-content: center; text-align:center;">
                <div>
                    <div style="font-weight:700; font-size: 1.1rem;">No tickets yet</div>
                    <div style="margin-top: 8px; color:#666;">Go back to Home and buy your first ticket.</div>
                    <a class="buy-btn" href="{{ route('home') }}" style="margin-top: 14px; display:inline-flex; text-decoration:none;">Go to Home</a>
                </div>
            </div>
        </div>
    @else
        <div class="matches-container">
            @foreach($tickets as $ticket)
                <div class="match-card">
                    <div class="trophy-icon">
                        <img src="{{ asset('images/fifa-world-cup-2026-logo-vector-55316099.jpg') }}" alt="Logo" class="match-logo">
                    </div>

                    <div class="match-info">
                        <div class="phase-label">TICKET · Category {{ $ticket['category'] ?? '-' }}</div>
                        <div class="match-date">{{ $ticket['date'] ?? '' }}</div>
                        <div class="match-venue">{{ $ticket['stadium'] ?? '' }}</div>
                        <div style="margin-top: 10px; font-weight: 800; font-size: 1.05rem;">{{ $ticket['teams'] ?? '' }}</div>
                    </div>

                    <div class="price-section">
                        <div class="price">Qty <span class="price-amount" style="font-size: 1.1rem;">{{ $ticket['quantity'] ?? 1 }}</span></div>
                        <div class="price">Total <span class="price-amount">{{ $ticket['price'] ?? 0 }} MAD</span></div>
                    </div>
                </div>
            @endforeach
        </div>
    @endif
@endsection


