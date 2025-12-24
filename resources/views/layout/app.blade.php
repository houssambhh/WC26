<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>World Cup 26 Ticketing</title>
    <link rel="stylesheet" href="/style.css">
    <link rel="stylesheet" href="">
    
</head>
<body>

    <!-- MENU -->
    <nav class="navbar">
        <div class="left-section">
            <div class="menu-icon">☰</div>
            
            <div class="logo-section">
                <div class="trophy-logo">
                    <img src="{{ asset('images/fifa-world-cup-2026-logo-vector-55316099.jpg') }}" alt="World Cup 26 Logo" id="trophy-logo">
                </div>
                <div class="caf-text">
                OFFICIEL<br>
                TICKETING<br>
                PLATFORM
            </div>
            </div>
            
            
        </div>

        <ul class="nav-links" >
            <li><a href="{{ route('home') }}">HOME</a></li>
            <li><a href="#" id="groupes-link">GROUPES <span class="dropdown-arrow">▼</span></a></li>
            <li class="nav-select-wrapper">
                <select class="nav-select" id="nav-phase-select">
                    <option value="">PHASES FINALES</option>
                    <option disabled>ROUND OF 16</option>
                    <option value="quarter-finals">QUARTER FINALS</option>
                    <option value="semi-finals">SEMI FINALS</option>
                    <option value="final">FINAL</option>
                </select>
                <span class="nav-select-arrow">▼</span>
            </li>
            <li class="nav-select-wrapper">
                <select class="nav-select" id="nav-country-select">
                    <option value="">PAYS</option>
                    <option value="usa">USA</option>
                    <option value="canada">CANADA</option>
                    <option value="mexico">MEXICO</option>
                </select>
                <span class="nav-select-arrow">▼</span>
            </li>
            <!-- <li><a href="#">ACCESSIBILITÉ</a></li> -->
            <li><a href="{{ route('cart.index') }}">MY TICKETS</a></li>
        </ul>

        <div class="right-section">
            <div class="language">
                Anglais <span class="dropdown-arrow">▼</span>
            </div>
            <button class="user-icon-btn" type="button">
                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="user-icon-svg">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 6a3.75 3.75 0 1 1-7.5 0 3.75 3.75 0 0 1 7.5 0ZM4.501 20.118a7.5 7.5 0 0 1 14.998 0A17.933 17.933 0 0 1 12 21.75c-2.676 0-5.216-.584-7.499-1.632Z" />
                </svg>
            </button>
        </div>
    </nav>
    <!-- CONTENT -->
    <div class="container">
        @yield('content')
    </div>

    <div id="purchaseModal" class="modal" style="display:none;">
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
                    <p>Price per ticket: <span id="pricePerTicket">0</span> MAD</p>
                    <p class="total">Total: <span id="totalPrice">0</span> MAD</p>
                </div>

                <button type="submit" class="btn-purchase">Confirm Purchase</button>
            </form>
        </div>
    </div>

    <!-- FOOTER -->
    <footer class="footer">
        <div class="footer-content">
            <!-- TotalEnergies Logo at Top -->
            <div class="top-sponsor">
                <div class="sponsor-box-large">
                    <img src="{{ asset('images/fifa.png') }}" alt="TotalEnergies">
                </div>
            </div>

            <!-- Main Partners Section -->
            <div class="sponsors-section">
                <h3 class="sponsors-title">FIFA Partners</h3>
                <div class="sponsors-grid-main">
                    <div class="sponsor-logo">
                        <div class="sponsor-box">
                            <img src="{{ asset('images/images.png') }}" alt="1XBET">
                        </div>
                    </div>
                    <div class="sponsor-logo">
                        <div class="sponsor-box">
                            <img src="{{ asset('images/14414677-logo-coca-cola-sur-fond-transparent-gratuit-vectoriel.jpg') }}"alt="CAF">
                        </div>
                    </div>
                    <div class="sponsor-logo">
                        <div class="sponsor-box">
                            <img src="{{ asset('images/VISA-logo.jpg') }}" alt="VISA">
                        </div>
                    </div>
                    <div class="sponsor-logo">
                        <div class="sponsor-box">
                            <img src="{{ asset('images/qatar-airways.png') }}" alt="TECNO">
                        </div>
                    </div>
                    <div class="sponsor-logo">
                        <div class="sponsor-box">
                            <img src="{{ asset('images/Saudi-Aramco-Logo.jpg') }}" alt="Royal Air Maroc">
                        </div>
                    </div>
                    <div class="sponsor-logo">
                        <div class="sponsor-box">
                            <img src="{{ asset('images/lenovo.png') }}" alt="Orange">
                        </div>
                    </div>
                    <div class="sponsor-logo">
                        <div class="sponsor-box">
                            <img src="{{ asset('images/kia.jpg') }}" alt="PUMA">
                        </div>
                    </div>
                    <div class="sponsor-logo">
                        <div class="sponsor-box">
                            <img src="{{ asset('images/Frito-Lay.png') }}" alt="SUZUKI">
                        </div>
                    </div>
                </div>
            </div>

            <!-- Official Sponsors Section -->
            <div class="sponsors-section">
                <h3 class="sponsors-title">SPONSORS OFFICIELS</h3>
                <div class="sponsors-grid-secondary">
                    <div class="sponsor-logo">
                        <div class="sponsor-box">
                            <img src="{{ asset('images/fifa.png') }}" alt="Danone">
                        </div>
                    </div>
                    <div class="sponsor-logo">
                        <div class="sponsor-box">
                            <img src="{{ asset('images/fifa.png') }}" alt="Rexona">
                        </div>
                    </div>
                    <div class="sponsor-logo">
                        <div class="sponsor-box">
                            <img src="{{ asset('images/fifa.png') }}" alt="LONACI">
                        </div>
                    </div>
                    <div class="sponsor-logo">
                        <div class="sponsor-box">
                            <img src="{{ asset('images/fifa.png') }}" alt="Midea">
                        </div>
                    </div>
                    <div class="sponsor-logo">
                        <div class="sponsor-box">
                            <img src="{{ asset('images/fifa.png') }}" alt="APSONIC">
                        </div>
                    </div>
                    <div class="sponsor-logo">
                        <div class="sponsor-box">
                            <img src="{{ asset('images/fifa.png') }}" alt="E-Football">
                        </div>
                    </div>
                    <div class="sponsor-logo">
                        <div class="sponsor-box">
                            <img src="{{ asset('images/fifa.png') }}" alt="Morocco Mall">
                        </div>
                    </div>
                    <div class="sponsor-logo">
                        <div class="sponsor-box">
                            <img src="{{ asset('images/fifa.png') }}" alt="ONCF">
                        </div>
                    </div>
                    <div class="sponsor-logo">
                        <div class="sponsor-box">
                            <img src="{{ asset('images/fifa.png') }}" alt="OCP">
                        </div>
                    </div>
                    <div class="sponsor-logo">
                        <div class="sponsor-box">
                            <img src="{{ asset('images/fifa.png') }}" alt="Morocco Now">
                        </div>
                    </div>
                </div>
            </div>

            <!-- Official Suppliers Section -->
            <div class="sponsors-section">
                <h3 class="sponsors-title">FOURNISSEURS OFFICIELS</h3>
                <div class="sponsors-grid-suppliers">
                    <div class="sponsor-logo">
                        <div class="sponsor-box">
                            <img src="{{ asset('images/fifa.png') }}" alt="AGL">
                        </div>
                    </div>
                    <div class="sponsor-logo">
                        <div class="sponsor-box">
                            <img src="{{ asset('images/fifa.png') }}" alt="Frikom">
                        </div>
                    </div>
                    <div class="sponsor-logo">
                        <div class="sponsor-box">
                            <img src="{{ asset('images/fifa.png') }}" alt="Sidiali">
                        </div>
                    </div>
                    <div class="sponsor-logo">
                        <div class="sponsor-box">
                            <img src="{{ asset('images/fifa.png') }}" alt="Acibadem">
                        </div>
                    </div>
                </div>
            </div>

            <!-- CAF Logo -->
            <div class="caf-logo-section">
                <div class="footer-logo">
                    <img src="{{ asset('images/fifa-world-cup-2026-logo-vector-55316099.jpg') }}" alt="World Cup 26 Logo">
                </div>
                <div class="caf-logo-text">
                    <div class="caf-main">FIFA</div>
                    <div class="caf-subtitle">WORLD CUP</div>
                    <div class="caf-subtitle">OF NATIONS</div>
                    <div class="caf-location">2026 U.C.M</div>
                </div>
            </div>

            <!-- Address -->
            <div class="footer-address">
                <p> FIFA-Strasse 20, 8044 Zürich, Switzerland, with a P.O. Box 8044 for correspondence</p>
            </div>

            <!-- Bottom Links -->
            <div class="footer-bottom">
                <div class="footer-links-bottom">
                    <a href="#">Conditions Générales de Vente</a>
                    <a href="#">Politique de Confidentialité</a>
                    <a href="#">Cookies</a>
                    <a href="#">Contact & FAQ</a>
                </div>
                <p class="copyright">Tous les droits sont réservés 2026</p>
            </div>
        </div>
    </footer>

    <script>
        // Navigation phase selector logic
        document.addEventListener('DOMContentLoaded', function() {
            const navPhaseSelect = document.getElementById('nav-phase-select');
            if (navPhaseSelect) {
                // Set current phase based on URL
                const currentPath = window.location.pathname;
                if (currentPath.includes('quarter-finals')) {
                    navPhaseSelect.value = 'quarter-finals';
                } else if (currentPath.includes('semi-finals')) {
                    navPhaseSelect.value = 'semi-finals';
                } else if (currentPath.includes('final') && !currentPath.includes('semi')) {
                    navPhaseSelect.value = 'final';
                }

                navPhaseSelect.addEventListener('change', function() {
                    const phase = this.value;
                    if (phase) {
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
            }

            // Navigation country selector logic
            const navCountrySelect = document.getElementById('nav-country-select');
            if (navCountrySelect) {
                // Set current country based on URL
                const currentPath = window.location.pathname;
                if (currentPath.includes('/countries/usa')) {
                    navCountrySelect.value = 'usa';
                } else if (currentPath.includes('/countries/canada')) {
                    navCountrySelect.value = 'canada';
                } else if (currentPath.includes('/countries/mexico')) {
                    navCountrySelect.value = 'mexico';
                }

                navCountrySelect.addEventListener('change', function() {
                    const country = this.value;
                    if (country) {
                        const routes = {
                            'usa': '{{ route("countries.usa") }}',
                            'canada': '{{ route("countries.canada") }}',
                            'mexico': '{{ route("countries.mexico") }}'
                        };
                        if (routes[country]) {
                            window.location.href = routes[country];
                        }
                    }
                });
            }
        });
    </script>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const modal = document.getElementById('purchaseModal');
            const closeBtn = modal ? modal.querySelector('.close') : null;
            const quantityInput = document.getElementById('quantity');
            const pricePerTicket = document.getElementById('pricePerTicket');
            const totalPrice = document.getElementById('totalPrice');
            const purchaseForm = document.getElementById('purchaseForm');

            if (!modal || !purchaseForm) return;

            function openPurchaseModalFromButton(btn) {
                const matchCard = btn.closest('.match-card');
                const matchId = btn.dataset.matchId || (matchCard && matchCard.dataset.matchId) || Math.random().toString(36).slice(2, 11);
                const team1 = btn.dataset.team1 || (matchCard ? (matchCard.querySelectorAll('.team-label')[0]?.textContent || '').trim() : '');
                const team2 = btn.dataset.team2 || (matchCard ? (matchCard.querySelectorAll('.team-label')[1]?.textContent || '').trim() : '');
                const date = btn.dataset.date || (matchCard ? (matchCard.querySelector('.match-date')?.textContent || '').trim() : '');
                const stadium = btn.dataset.stadium || (matchCard ? (matchCard.querySelector('.match-venue')?.textContent || '').trim() : '');
                const rawPrice = btn.dataset.price || (matchCard ? (matchCard.querySelector('.price-amount')?.textContent || '') : '');
                const price = parseFloat(String(rawPrice).match(/\d+(?:\.\d+)?/)?.[0] || '0');

                if (matchCard) {
                    matchCard.dataset.matchId = matchId;
                }
                btn.dataset.matchId = matchId;

                document.getElementById('matchId').value = matchId;
                document.getElementById('team1').value = team1;
                document.getElementById('team2').value = team2;
                document.getElementById('matchDate').value = date;
                document.getElementById('stadium').value = stadium;
                document.getElementById('ticketPrice').value = String(price);

                document.getElementById('matchInfo').innerHTML = `
                    <h3>${team1} vs ${team2}</h3>
                    <p>${date} • ${stadium}</p>
                `;

                quantityInput.value = 1;
                pricePerTicket.textContent = price.toFixed(0);
                totalPrice.textContent = price.toFixed(0);

                modal.style.display = 'block';
            }

            document.addEventListener('click', function(e) {
                const btn = e.target.closest('button.buy-btn');
                if (!btn || btn.disabled) return;
                e.preventDefault();
                openPurchaseModalFromButton(btn);
            });

            quantityInput.addEventListener('input', function() {
                const price = parseFloat(document.getElementById('ticketPrice').value || '0');
                const qty = parseInt(this.value || '0', 10);
                totalPrice.textContent = (price * qty).toFixed(0);
            });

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
                        price: parseFloat(document.getElementById('ticketPrice').value || '0'),
                        quantity: parseInt(document.getElementById('quantity').value || '1', 10)
                    })
                })
                .then(async (response) => {
                    const data = await response.json().catch(() => ({}));
                    if (!response.ok) throw data;
                    return data;
                })
                .then(data => {
                    if (!data.success) return;

                    modal.style.display = 'none';

                    const matchId = data.ticket.match_id;
                    const matchCard = document.querySelector(`.match-card[data-match-id="${matchId}"]`);
                    const buyButton = matchCard ? matchCard.querySelector('.buy-btn') : document.querySelector(`.buy-btn[data-match-id="${matchId}"]`);
                    if (buyButton) {
                        buyButton.textContent = 'Purchased';
                        buyButton.disabled = true;
                        buyButton.classList.add('purchased');
                    }

                    window.location.href = '{{ route('cart.index') }}';
                })
                .catch(() => {
                    alert('An error occurred while processing your purchase.');
                });
            });

            if (closeBtn) {
                closeBtn.addEventListener('click', function() {
                    modal.style.display = 'none';
                });
            }

            window.addEventListener('click', function(event) {
                if (event.target === modal) {
                    modal.style.display = 'none';
                }
            });
        });
    </script>

    @stack('scripts')

    <style>
        .modal {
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
        .buy-btn.purchased {
            background-color: #28a745;
            cursor: not-allowed;
        }
        .buy-btn:disabled {
            opacity: 0.7;
            cursor: not-allowed;
        }
    </style>

</body>
</html>
