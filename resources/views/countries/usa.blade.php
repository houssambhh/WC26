<link rel="stylesheet" href="{{ asset('css/home.css') }}">
<style>
    .country-header {
        text-align: center;
        padding: 40px 20px;
        background: linear-gradient(135deg, #1e40af 0%, #3b82f6 100%);
        color: white;
        margin-bottom: 40px;
    }
    .country-header h1 {
        color: white;
        font-size: 3rem;
        margin-bottom: 10px;
    }
    .country-header .subtitle {
        font-size: 1.2rem;
        opacity: 0.9;
    }
    .country-info {
        max-width: 1200px;
        margin: 0 auto;
        padding: 0 24px;
    }
    .info-section {
        background: white;
        border-radius: 14px;
        padding: 32px;
        margin-bottom: 30px;
        box-shadow: 0 3px 10px rgba(0, 0, 0, 0.12);
    }
    .info-section h2 {
        color: #1e40af;
        font-size: 2rem;
        margin-bottom: 20px;
        border-bottom: 3px solid #22d3ee;
        padding-bottom: 10px;
    }
    .info-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
        gap: 20px;
        margin-top: 20px;
    }
    .info-item {
        padding: 15px;
        background: #f8f9fa;
        border-radius: 8px;
    }
    .info-item strong {
        color: #1e40af;
        display: block;
        margin-bottom: 5px;
    }
    .stadium-card {
        background: #f8f9fa;
        border-radius: 12px;
        padding: 24px;
        margin-bottom: 20px;
        border-left: 4px solid #1e40af;
    }
    .stadium-card h3 {
        color: #1e40af;
        font-size: 1.5rem;
        margin-bottom: 10px;
    }
    .stadium-card .location {
        color: #666;
        font-size: 1rem;
        margin-bottom: 8px;
    }
    .stadium-card .capacity {
        color: #22d3ee;
        font-weight: bold;
        margin-bottom: 10px;
    }
    .stadium-card .description {
        color: #555;
        line-height: 1.6;
    }
</style>
@extends('layout.app')

@section('content')

<div class="country-header">
    <h1>{{ $data['name'] }}</h1>
    <div class="subtitle">FIFA World Cup 2026 Host Country</div>
</div>

<div class="country-info">
    <!-- General Information -->
    <div class="info-section">
        <h2>About {{ $data['name'] }}</h2>
        <div class="info-grid">
            <div class="info-item">
                <strong>Capital:</strong>
                <span>{{ $data['capital'] }}</span>
            </div>
            <div class="info-item">
                <strong>Population:</strong>
                <span>{{ $data['population'] }}</span>
            </div>
            <div class="info-item">
                <strong>Stadiums:</strong>
                <span>{{ count($data['stadiums']) }} venues</span>
            </div>
        </div>
        <p style="margin-top: 20px; line-height: 1.8; color: #555; font-size: 1.1rem;">
            {{ $data['description'] }}
        </p>
    </div>

    <!-- Stadiums -->
    <div class="info-section">
        <h2>World Cup Stadiums</h2>
        @foreach($data['stadiums'] as $stadium)
        <div class="stadium-card">
            <h3>{{ $stadium['name'] }}</h3>
            <div class="location">📍 {{ $stadium['location'] }}</div>
            <div class="capacity">Capacity: {{ $stadium['capacity'] }} seats</div>
            <div class="description">{{ $stadium['description'] }}</div>
        </div>
        @endforeach
    </div>

    <!-- Culture -->
    <div class="info-section">
        <h2>Culture & Experience</h2>
        <p style="line-height: 1.8; color: #555; font-size: 1.1rem;">
            {{ $data['culture'] }}
        </p>
    </div>

    <!-- Transportation -->
    <div class="info-section">
        <h2>Transportation</h2>
        <p style="line-height: 1.8; color: #555; font-size: 1.1rem;">
            {{ $data['transportation'] }}
        </p>
    </div>
</div>

@endsection

