@extends('layout.app')

@section('content')
<link rel="stylesheet" href="{{ asset('css/home.css') }}">

<div class="matches-container" style="max-width: 900px;">
    <div class="match-card" style="flex-direction: column; align-items: stretch; gap: 18px;">
        <div>
            <div class="phase-label">PAYMENT (SIMULATION)</div>
            <div style="font-size: 1.2rem; font-weight: 700; margin-top: 6px;">
                {{ ($checkout['match']['team1'] ?? '') }} VS {{ ($checkout['match']['team2'] ?? '') }}
            </div>
            <div class="match-date" style="margin-top: 6px;">{{ $checkout['match']['date'] ?? '' }}</div>
            <div class="match-venue">{{ $checkout['match']['stadium'] ?? '' }}</div>
        </div>

        <div style="border-top: 1px solid #eee; padding-top: 16px;">
            <div style="display:flex; justify-content: space-between; align-items:center; margin-bottom: 10px;">
                <div style="font-weight: 700;">Order summary</div>
                <div style="font-weight: 800;">{{ $checkout['selection']['total'] ?? '' }} MAD</div>
            </div>

            <div style="background:#f9fafb; border:1px solid #e5e7eb; border-radius: 10px; padding: 14px; margin-bottom: 14px;">
                <div><strong>Category:</strong> {{ $checkout['selection']['category'] ?? '' }}</div>
                <div><strong>Quantity:</strong> {{ $checkout['selection']['quantity'] ?? '' }}</div>
                <div><strong>Unit:</strong> {{ $checkout['selection']['unit_price'] ?? '' }} MAD</div>
                <div style="margin-top: 8px;"><strong>Customer:</strong> {{ $checkout['customer']['full_name'] ?? '' }} ({{ $checkout['customer']['email'] ?? '' }})</div>
            </div>

            <form method="POST" action="{{ route('checkout.payment.store') }}" style="display:flex; flex-direction: column; gap: 12px;">
                @csrf

                <div>
                    <label style="font-weight:700;">Card name</label>
                    <input name="card_name" value="{{ old('card_name') }}" style="width:100%; padding: 10px; border:1px solid #ddd; border-radius: 8px;">
                </div>

                <div>
                    <label style="font-weight:700;">Card number</label>
                    <input name="card_number" value="{{ old('card_number') }}" placeholder="4242 4242 4242 4242" style="width:100%; padding: 10px; border:1px solid #ddd; border-radius: 8px;">
                </div>

                <div style="display:flex; gap: 12px;">
                    <div style="flex:1;">
                        <label style="font-weight:700;">Expiry</label>
                        <input name="expiry" value="{{ old('expiry') }}" placeholder="MM/YY" style="width:100%; padding: 10px; border:1px solid #ddd; border-radius: 8px;">
                    </div>
                    <div style="flex:1;">
                        <label style="font-weight:700;">CVV</label>
                        <input name="cvv" value="{{ old('cvv') }}" placeholder="123" style="width:100%; padding: 10px; border:1px solid #ddd; border-radius: 8px;">
                    </div>
                </div>

                @if($errors->any())
                    <div style="margin-top: 6px; color: #b91c1c;">
                        @foreach($errors->all() as $err)
                            <div>{{ $err }}</div>
                        @endforeach
                    </div>
                @endif

                <button type="submit" class="buy-btn" style="margin-top: 6px; width: 100%; justify-content: center;">Simulate payment</button>
            </form>

            <form method="POST" action="{{ route('checkout.confirm') }}" style="margin-top: 12px;">
                @csrf
                <button type="submit" class="buy-btn" style="background:#1e40af; width: 100%; justify-content: center;">Confirm and get my ticket</button>
            </form>
        </div>
    </div>
</div>
@endsection
