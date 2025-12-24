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
                <option value="quarter-finals" selected>Quarter Finals</option>
                <option value="semi-finals">Semi Finals</option>
                <option value="final">Final</option>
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
        <!-- Match 1 -->
        <div class="match-card" data-match-id="qf-1">
            <div class="stage-badge">Quarter Finals</div>
            <div class="trophy-icon">
                <img src="{{ asset('images/fifa-world-cup-2026-logo-vector-55316099.jpg') }}" alt="FIFA World Cup 2026 Logo" class="match-logo">
            </div>
            <div class="match-info">
                <div class="phase-label">FINAL PHASES · Quarter Finals</div>
                <div class="match-date">Saturday 3 January 2026 - 17:00</div>
                <div class="match-venue">Miami Stadium</div>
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
                        <img src="{{ asset('images/Flag_of_France.svg.webp') }}" alt="Team 2" class="team-logo">
                    </div>
                    <div class="team-label">FRANCE</div>
                </div>
            </div>
            <div class="price-section">
                <div class="price">from <span class="price-amount">150 MAD</span></div>
                @if(in_array('qf-1', $purchasedMatchIds))
                    <span class="buy-btn purchased" style="pointer-events:none; opacity:0.7;">Purchased</span>
                @else
                    <a class="buy-btn" href="{{ route('checkout.start', ['match_id' => 'qf-1', 'team1' => 'MOROCCO', 'team2' => 'FRANCE', 'date' => 'Saturday 3 January 2026 - 17:00', 'stadium' => 'Miami Stadium', 'price' => 150, 'phase' => 'quarter-finals']) }}" style="text-decoration:none;">Buy</a>
                @endif
            </div>
        </div>

        <!-- Match 2 -->
        <div class="match-card" data-match-id="qf-2">
            <div class="stage-badge">Quarter Finals</div>
            <div class="trophy-icon">
                <img src="{{ asset('images/fifa-world-cup-2026-logo-vector-55316099.jpg') }}" alt="FIFA World Cup 2026 Logo" class="match-logo">
            </div>
            <div class="match-info">
                <div class="phase-label">FINAL PHASES · Quarter Finals</div>
                <div class="match-date">Saturday 3 January 2026 - 20:00</div>
                <div class="match-venue">Los Angeles Stadium</div>
            </div>
            <div class="teams-section">
                <div class="team">
                    <div class="team-placeholder">
                        <img src="{{ asset('images/Flag_of_Brazil.svg.png') }}" alt="Team 3" class="team-logo">
                    </div>
                    <div class="team-label">BRAZIL</div>
                </div>
                <div class="vs">VS</div>
                <div class="team">
                    <div class="team-placeholder">
                        <img src="{{ asset('images/1009665-Drapeau_de_lEspagne.jpg') }}" alt="Team 4" class="team-logo">
                    </div>
                    <div class="team-label">ESPAGNE</div>
                </div>
            </div>
            <div class="price-section">
                <div class="price">from <span class="price-amount">150 MAD</span></div>
                @if(in_array('qf-2', $purchasedMatchIds))
                    <span class="buy-btn purchased" style="pointer-events:none; opacity:0.7;">Purchased</span>
                @else
                    <a class="buy-btn" href="{{ route('checkout.start', ['match_id' => 'qf-2', 'team1' => 'BRAZIL', 'team2' => 'ESPAGNE', 'date' => 'Saturday 3 January 2026 - 20:00', 'stadium' => 'Los Angeles Stadium', 'price' => 150, 'phase' => 'quarter-finals']) }}" style="text-decoration:none;">Buy</a>
                @endif
            </div>
        </div>

        <!-- Match 3 -->
        <div class="match-card">
            <div class="stage-badge">Quarter Finals</div>
            <div class="trophy-icon">
                <img src="{{ asset('images/fifa-world-cup-2026-logo-vector-55316099.jpg') }}" alt="FIFA World Cup 2026 Logo" class="match-logo">
            </div>
            <div class="match-info">
                <div class="phase-label">FINAL PHASES · Quarter Finals</div>
                <div class="match-date">Sunday 4 January 2026 - 17:00</div>
                <div class="match-venue">Boston Stadium</div>
            </div>
            <div class="teams-section">
                <div class="team">
                    <div class="team-placeholder">
                        <img src="{{ asset('images/illustration-du-drapeau-argentin_53876-27120.avif') }}" alt="Team 5" class="team-logo">
                    </div>
                    <div class="team-label">ARGENTIN</div>
                </div>
                <div class="vs">VS</div>
                <div class="team">
                    <div class="team-placeholder">
                        <img src="{{ asset('images/port.png') }}" alt="Team 6" class="team-logo">
                    </div>
                    <div class="team-label">PORTOGAL</div>
                </div>
            </div>
            <div class="price-section">
                <div class="price">from <span class="price-amount">150 MAD</span></div>
                <button class="sold-out-btn"> Phase 3 Sold Out</button>
            </div>
        </div>
        <!-- Match 4 -->
        <div class="match-card" data-match-id="qf-4">
            <div class="stage-badge">Quarter Finals</div>
            <div class="trophy-icon">
                <img src="{{ asset('images/fifa-world-cup-2026-logo-vector-55316099.jpg') }}" alt="FIFA World Cup 2026 Logo" class="match-logo">
            </div>
            <div class="match-info">
                <div class="phase-label">FINAL PHASES · Quarter Finals</div>
                <div class="match-date">Sunday 4 January 2026 - 20:00</div>
                <div class="match-venue">Kansas City Stadium</div>
            </div>
            <div class="teams-section">
                <div class="team">
                    <div class="team-placeholder">
                        <img src="{{ asset('images/Flag_of_Japan.svg.png') }}" alt="Team 5" class="team-logo">
                    </div>
                    <div class="team-label">JAPAN</div>
                </div>
                <div class="vs">VS</div>
                <div class="team">
                    <div class="team-placeholder">
                        <img src="{{ asset('images/seni.jpg') }}" alt="Team 6" class="team-logo">
                    </div>
                    <div class="team-label">SENIGAL</div>
                </div>
            </div>
            <div class="price-section">
                <div class="price">from <span class="price-amount">150 MAD</span></div>
                @if(in_array('qf-4', $purchasedMatchIds))
                    <span class="buy-btn purchased" style="pointer-events:none; opacity:0.7;">Purchased</span>
                @else
                    <a class="buy-btn" href="{{ route('checkout.start', ['match_id' => 'qf-4', 'team1' => 'JAPAN', 'team2' => 'SENIGAL', 'date' => 'Sunday 4 January 2026 - 20:00', 'stadium' => 'Kansas City Stadium', 'price' => 150, 'phase' => 'quarter-finals']) }}" style="text-decoration:none;">Buy</a>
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

