<link rel="stylesheet" href="{{ asset('css/home.css') }}">
@extends('layout.app')

@section('content')

<!-- Purchase Modal -->
<div id="purchaseModal" class="modal">
    <div class="modal-content">
        <span class="close">&times;</span>
        <h2>Purchase Tickets</h2>
        <div id="matchInfo"></div>
        <form id="purchaseForm">
            @csrf
            <input type="hidden" id="matchId" name="match_id">
            <input type="hidden" id="team1" name="team1">
            <input type="hidden" id="team2" name="team2">
            <input type="hidden" id="matchDate" name="date">
            <input type="hidden" id="stadium" name="stadium">
            <input type="hidden" id="ticketPrice" name="price">
            
            <div class="form-group">
                <label for="quantity">Number of Tickets:</label>
                <input type="number" id="quantity" name="quantity" min="1" value="1" class="form-control">
            </div>
            
            <div class="price-summary">
                <p>Price per ticket: <span id="pricePerTicket">150</span> MAD</p>
                <p class="total">Total: <span id="totalPrice">150</span> MAD</p>
            </div>
            
            <button type="submit" class="btn-purchase">Confirm Purchase</button>
        </form>
    </div>
</div>

<img src="{{ asset('images/wl26.PNG') }}" alt="wc 2026 Logo" id="trophy-banner">
<div class="header">
        <h1>ALL MATCHES</h1>
        <div class="filters">
            <select class="filter-select">
                <option>All Stadiums</option>
                <option>Boston Stadium</option>
                <option>Los Angeles Stadium</option>
                <option>Miami Stadium</option>
                <option>Kansas City Stadium</option>
                <option>Dallas Stadium</option>
                <option>New York New Jersey Stadium</option>
            </select>
            <select class="filter-select">
                <option>Final Phases</option>
                <option disabled>Round of 16</option>
                <option>Quarter Finals</option>
                <option>Semi Finals</option>
                <option>Final</option>
            </select>
            <select class="filter-select">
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
        <div class="match-card">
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
                <button class="buy-btn"> Buy</button>
            </div>
        </div>

        <!-- Match 2 -->
        <div class="match-card">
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
                <button class="buy-btn"> Buy</button>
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
        <div class="match-card">
            <div class="stage-badge">Quarter Finals</div>
            <div class="trophy-icon">
                <img src="{{ asset('images/fifa-world-cup-2026-logo-vector-55316099.jpg') }}" alt="FIFA World Cup 2026 Logo" class="match-logo">
            </div>
            <div class="match-info">
                <div class="phase-label">FINAL PHASES · Quarter Finals</div>
                <div class="match-date">Sunday 4 January 2026 - 17:00</div>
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
                <button class="buy-btn"> Buy</button>
            </div>
        </div>
    </div>

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    // Get the modal
    const modal = document.getElementById('purchaseModal');
    const span = document.getElementsByClassName('close')[0];
    const quantityInput = document.getElementById('quantity');
    const pricePerTicket = document.getElementById('pricePerTicket');
    const totalPrice = document.getElementById('totalPrice');
    const purchaseForm = document.getElementById('purchaseForm');
    
    // When user clicks on a Buy button
    document.querySelectorAll('.buy-btn').forEach(button => {
        button.addEventListener('click', function() {
            const matchCard = this.closest('.match-card');
            const teams = matchCard.querySelectorAll('.team-label');
            const date = matchCard.querySelector('.match-date').textContent;
            const stadium = matchCard.querySelector('.match-venue').textContent;
            const price = matchCard.querySelector('.price-amount').textContent.match(/\d+/)[0];
            const matchId = matchCard.dataset.matchId || Math.random().toString(36).substr(2, 9);
            
            // Set modal content
            document.getElementById('matchId').value = matchId;
            document.getElementById('team1').value = teams[0].textContent.trim();
            document.getElementById('team2').value = teams[1].textContent.trim();
            document.getElementById('matchDate').value = date;
            document.getElementById('stadium').value = stadium;
            document.getElementById('ticketPrice').value = price;
            
            // Update match info in modal
            document.getElementById('matchInfo').innerHTML = `
                <h3>${teams[0].textContent} vs ${teams[1].textContent}</h3>
                <p>${date} • ${stadium}</p>
            `;
            
            // Update price display
            pricePerTicket.textContent = price;
            totalPrice.textContent = price;
            
            // Show modal
            modal.style.display = 'block';
        });
    });
    
    // When user changes quantity
    quantityInput.addEventListener('input', function() {
        const price = parseFloat(document.getElementById('ticketPrice').value);
        const quantity = parseInt(this.value) || 0;
        totalPrice.textContent = (price * quantity).toFixed(2);
    });
    
    // When user submits the form
    purchaseForm.addEventListener('submit', function(e) {
        e.preventDefault();
        
        fetch('{{ route('tickets.purchase') }}', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
                'Accept': 'application/json'
            },
            body: JSON.stringify({
                match_id: document.getElementById('matchId').value,
                team1: document.getElementById('team1').value,
                team2: document.getElementById('team2').value,
                date: document.getElementById('matchDate').value,
                stadium: document.getElementById('stadium').value,
                price: parseFloat(document.getElementById('ticketPrice').value),
                quantity: parseInt(document.getElementById('quantity').value)
            })
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                alert('Ticket purchased successfully!');
                modal.style.display = 'none';
                // Update the UI to show the ticket was purchased
                const buyButton = document.querySelector(`[data-match-id="${data.ticket.match_id}"] .buy-btn`);
                if (buyButton) {
                    buyButton.textContent = 'Purchased';
                    buyButton.disabled = true;
                    buyButton.classList.add('purchased');
                }
            }
        })
        .catch(error => {
            console.error('Error:', error);
            alert('An error occurred while processing your purchase.');
        });
    });
    
    // When user clicks on <span> (x), close the modal
    span.onclick = function() {
        modal.style.display = 'none';
    }
    
    // When user clicks anywhere outside of the modal, close it
    window.onclick = function(event) {
        if (event.target == modal) {
            modal.style.display = 'none';
        }
    }
});
</script>
@endpush

<style>
/* Modal Styles */
.modal {
    display: none;
    position: fixed;
    z-index: 1000;
    left: 0;
    top: 0;
    width: 100%;
    height: 100%;
    background-color: rgba(0,0,0,0.7);
}

.modal-content {
    background-color: #fff;
    margin: 10% auto;
    padding: 25px;
    border-radius: 8px;
    width: 90%;
    max-width: 500px;
    position: relative;
    color: #333;
}

.close {
    position: absolute;
    right: 20px;
    top: 10px;
    font-size: 28px;
    font-weight: bold;
    cursor: pointer;
}

.form-group {
    margin: 20px 0;
}

.form-group label {
    display: block;
    margin-bottom: 8px;
    font-weight: bold;
}

.form-control {
    width: 100%;
    padding: 10px;
    border: 1px solid #ddd;
    border-radius: 4px;
    font-size: 16px;
}

.price-summary {
    margin: 20px 0;
    padding: 15px;
    background-color: #f9f9f9;
    border-radius: 4px;
}

.price-summary .total {
    font-size: 1.2em;
    font-weight: bold;
    margin-top: 10px;
    padding-top: 10px;
    border-top: 1px solid #eee;
}

.btn-purchase {
    background-color: #007bff;
    color: white;
    border: none;
    padding: 12px 20px;
    border-radius: 4px;
    cursor: pointer;
    font-size: 16px;
    width: 100%;
    transition: background-color 0.3s;
}

.btn-purchase:hover {
    background-color: #0056b3;
}

/* Update buy button style */
.buy-btn.purchased {
    background-color: #28a745;
    cursor: not-allowed;
}

.buy-btn:disabled {
    opacity: 0.7;
    cursor: not-allowed;
}
</style>

@endsection
