<link rel="stylesheet" href="{{ asset('css/home.css') }}">
@extends('layout.app')

@section('content')

@php
    $purchasedMatchIds = collect(session('purchased_tickets', []))->pluck('match_id')->toArray();
@endphp

<img src="{{ asset('images/wl26.PNG') }}" alt="wc 2026 Logo" id="trophy-banner">
<div class="header">
        <h1>ALL MATCHES</h1>
        <div class="filters">
            <select class="filter-select" id="stadium-filter">
                <option>All Stadiums</option>
                <option>Boston Stadium</option>
                <option>Los Angeles Stadium</option>
                <option>Miami Stadium</option>
                <option>Kansas City Stadium</option>
                <option>Dallas Stadium</option>
                <option>New York New Jersey Stadium</option>
            </select>
            <select class="filter-select" id="phase-filter">
                <option>Final Phases</option>
                <option disabled>Round of 16</option>
                <option value="quarter-finals">Quarter Finals</option>
                <option value="semi-finals">Semi Finals</option>
                <option value="final" selected>Final</option>
            </select>
            <select class="filter-select" id="matchday-filter">
                <option>All Matchdays</option>
                <option>Matchday 1</option>
                <option>Matchday 2</option>
                <option>Matchday 3</option>
                <option>Matchday 4</option>
                <option>Matchday 5</option>
            </select>
        </div>
    </div>

    <div class="matches-container">
        <!-- Final Match -->
        <div class="match-card" data-match-id="f-1">
            <div class="stage-badge">Final</div>
            <div class="trophy-icon">
                <img src="{{ asset('images/fifa-world-cup-2026-logo-vector-55316099.jpg') }}" alt="FIFA World Cup 2026 Logo" class="match-logo">
            </div>
            <div class="match-info">
                <div class="phase-label">FINAL PHASES · Final</div>
                <div class="match-date">Sunday 12 January 2026 - 20:00</div>
                <div class="match-venue">New York New Jersey Stadium</div>
            </div>
            <div class="teams-section">
                <div class="team">
                    <div class="team-placeholder">
                        <img src="{{ asset('images/morocco.svg') }}" alt="Team 1" class="team-logo">
                    </div>
                    <div class="team-label">MOROCCO</div>
                </div>
                <div class="vs">VS</div>
                <div class="team">
                    <div class="team-placeholder">
                        <img src="{{ asset('images/illustration-du-drapeau-argentin_53876-27120.avif') }}" alt="Team 2" class="team-logo">
                    </div>
                    <div class="team-label">ARGENTIN</div>
                </div>
            </div>
            <div class="price-section">
                <div class="price">from <span class="price-amount">300 MAD</span></div>
                @if(in_array('f-1', $purchasedMatchIds))
                    <span class="buy-btn purchased" style="pointer-events:none; opacity:0.7;">Purchased</span>
                @else
                    <a class="buy-btn" href="{{ route('checkout.start', ['match_id' => 'f-1', 'team1' => 'MOROCCO', 'team2' => 'ARGENTIN', 'date' => 'Sunday 12 January 2026 - 20:00', 'stadium' => 'New York New Jersey Stadium', 'price' => 300, 'phase' => 'final']) }}" style="text-decoration:none;">Buy</a>
                @endif
            </div>
        </div>
    </div>

<script>
    // Phase navigation logic
    document.getElementById('phase-filter').addEventListener('change', function() {
        const phase = this.value;
        if (phase && phase !== 'Final Phases') {
            const routes = {
                'quarter-finals': '{{ route("phases.quarter-finals") }}',
                'semi-finals': '{{ route("phases.semi-finals") }}',
                'final': '{{ route("phases.final") }}'
            };
            if (routes[phase]) {
                window.location.href = routes[phase];
            }
        }
    });
</script>

@endsection

