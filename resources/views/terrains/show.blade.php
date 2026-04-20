@extends('layouts.app')

@section('title', $terrain->name . ' - SportReserve')

@push('styles')
<style>
    /* Header du terrain */
    .terrain-header {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        color: white;
        padding: 30px;
        border-radius: 15px;
        margin-bottom: 30px;
        box-shadow: 0 10px 30px rgba(0,0,0,0.1);
    }

    .terrain-header h1 {
        font-size: 2.2rem;
        margin-bottom: 10px;
    }

    .terrain-header p {
        opacity: 0.9;
        margin-bottom: 15px;
    }

    .terrain-header .badges {
        display: flex;
        gap: 20px;
        flex-wrap: wrap;
    }

    .terrain-header .badge {
        background: rgba(255,255,255,0.2);
        padding: 5px 15px;
        border-radius: 20px;
        font-size: 0.9rem;
    }

    /* Image du terrain */
    .terrain-image {
        width: 100%;
        height: 400px;
        object-fit: cover;
        border-radius: 15px;
        margin-bottom: 30px;
        box-shadow: 0 5px 20px rgba(0,0,0,0.1);
    }

    /* Sélecteur de dates */
    .date-tabs {
        display: flex;
        gap: 12px;
        overflow-x: auto;
        padding-bottom: 10px;
        margin-bottom: 20px;
        scrollbar-width: thin;
    }

    .date-tab {
        flex: 0 0 auto;
        padding: 12px 20px;
        background: white;
        border: 2px solid #667eea;
        border-radius: 12px;
        cursor: pointer;
        text-align: center;
        transition: all 0.3s ease;
        min-width: 100px;
    }

    .date-tab:hover {
        transform: translateY(-2px);
        box-shadow: 0 5px 15px rgba(102,126,234,0.2);
    }

    .date-tab.active {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        color: white;
        border-color: transparent;
    }

    .date-tab strong {
        font-size: 1rem;
        display: block;
    }

    .date-tab small {
        font-size: 0.8rem;
        opacity: 0.8;
    }

    /* Créneaux horaires */
    .slot-container {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(130px, 1fr));
        gap: 12px;
        margin: 20px 0;
    }

    .slot-item {
        padding: 12px;
        border: 2px solid #667eea;
        border-radius: 10px;
        text-align: center;
        cursor: pointer;
        transition: all 0.3s ease;
        background: white;
        font-weight: 500;
    }

    .slot-item:hover:not(.booked) {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        color: white;
        transform: translateY(-2px);
    }

    .slot-item.booked {
        background: #f8d7da;
        border-color: #dc3545;
        color: #721c24;
        cursor: not-allowed;
        text-decoration: line-through;
        opacity: 0.7;
    }

    .slot-item.selected {
        background: #28a745;
        border-color: #28a745;
        color: white;
    }

    /* Résumé de réservation */
    .booking-summary {
        background: linear-gradient(135deg, #f8f9fa 0%, #e9ecef 100%);
        border-radius: 15px;
        padding: 20px;
        margin-top: 30px;
    }

    .booking-summary h3 {
        color: #333;
        margin-bottom: 15px;
        font-size: 1.3rem;
    }

    .summary-details {
        background: white;
        border-radius: 10px;
        padding: 15px;
        margin: 15px 0;
    }

    .summary-details p {
        margin: 8px 0;
    }

    .price-total {
        font-size: 1.2rem;
        font-weight: bold;
        color: #28a745;
    }

    /* Cartes d'information */
    .info-card {
        background: white;
        border-radius: 15px;
        padding: 20px;
        margin-bottom: 25px;
        box-shadow: 0 5px 15px rgba(0,0,0,0.05);
    }

    .info-card h3 {
        color: #667eea;
        margin-bottom: 15px;
        padding-bottom: 10px;
        border-bottom: 2px solid #eee;
    }

    .info-card p {
        margin: 10px 0;
    }

    /* Avis */
    .review-card {
        background: #f8f9fa;
        border-radius: 10px;
        padding: 15px;
        margin-bottom: 15px;
    }

    .review-rating {
        color: #ffc107;
        margin-bottom: 8px;
    }

    .review-comment {
        font-style: italic;
        margin: 8px 0;
        color: #555;
    }

    .review-meta {
        font-size: 0.8rem;
        color: #888;
    }

    /* Responsive */
    @media (max-width: 768px) {
        .terrain-header h1 {
            font-size: 1.5rem;
        }

        .terrain-image {
            height: 250px;
        }

        .slot-container {
            grid-template-columns: repeat(auto-fill, minmax(100px, 1fr));
        }

        .date-tab {
            min-width: 80px;
            padding: 8px 12px;
        }
    }
</style>
@endpush

@section('content')
<!-- Header du terrain -->
<div class="terrain-header">
    <h1>{{ $terrain->name }}</h1>
    <p><i class="fas fa-futbol"></i> {{ $terrain->sport->name }} • <i class="fas fa-map-marker-alt"></i> {{ $terrain->city }}</p>
    <div class="badges">
        <span class="badge"><i class="fas fa-dollar-sign"></i> {{ number_format($terrain->price_per_hour, 2) }} DH/heure</span>
        <span class="badge"><i class="fas fa-star"></i> {{ number_format($avgRating, 1) }}/5 ({{ $reviewsCount }} avis)</span>
    </div>
</div>

<!-- Image du terrain -->
@if($terrain->image)
    <img src="{{ asset('storage/' . $terrain->image) }}" alt="{{ $terrain->name }}" class="terrain-image">
@endif

<div style="display: grid; grid-template-columns: 2fr 1fr; gap: 30px;">
    <!-- Colonne gauche - Réservation -->
    <div>
        <h2 style="margin-bottom: 20px;"><i class="fas fa-calendar-check"></i> Réserver ce terrain</h2>

        <!-- Sélecteur de dates -->
        <div class="date-tabs" id="dateTabs">
            @foreach($dates as $index => $dateInfo)
                <div class="date-tab {{ $index == 0 ? 'active' : '' }}" data-date="{{ $dateInfo['date'] }}" data-index="{{ $index }}">
                    <strong>{{ ucfirst($dateInfo['day']) }}</strong>
                    <small>{{ $dateInfo['formatted'] }}</small>
                </div>
            @endforeach
        </div>

        <!-- Créneaux horaires -->
        <div id="slotsContainer">
            @foreach($dates as $index => $dateInfo)
                <div class="slots-for-date" id="slots-{{ $index }}" style="display: {{ $index == 0 ? 'block' : 'none' }}">
                    <h3 style="margin: 20px 0 10px 0;"><i class="fas fa-clock"></i> Créneaux disponibles</h3>
                    <div class="slot-container">
                        @foreach($terrain->timeSlots as $slot)
                            @php
                                $isBooked = in_array($slot->id_slot, $dateInfo['booked_slots']);
                                $startTime = substr($slot->start_time, 0, 5);
                                $endTime = substr($slot->end_time, 0, 5);
                            @endphp
                            <div class="slot-item {{ $isBooked ? 'booked' : '' }}" 
                                 data-slot-id="{{ $slot->id_slot }}"
                                 data-slot-time="{{ $startTime }} - {{ $endTime }}"
                                 data-booked="{{ $isBooked ? 'true' : 'false' }}">
                                {{ $startTime }} - {{ $endTime }}
                            </div>
                        @endforeach
                    </div>
                </div>
            @endforeach
        </div>

        <!-- Formulaire de réservation -->
        <div class="booking-summary">
            <h3><i class="fas fa-credit-card"></i> Confirmer la réservation</h3>

            @guest
                <p style="color: #dc3545;"><i class="fas fa-lock"></i> Veuillez vous connecter pour réserver</p>
                <div style="display: flex; gap: 10px;">
                    <a href="{{ route('login') }}" class="btn btn-primary"><i class="fas fa-sign-in-alt"></i> Se connecter</a>
                    <a href="{{ route('register') }}" class="btn btn-secondary"><i class="fas fa-user-plus"></i> S'inscrire</a>
                </div>
            @else
                <form action="{{ route('reservations.store') }}" method="POST" id="bookingForm">
                    @csrf
                    <input type="hidden" name="terrain_id" value="{{ $terrain->id_terrain }}">
                    <input type="hidden" name="date" id="selectedDate" value="{{ $dates[0]['date'] }}">
                    <input type="hidden" name="slot_id" id="selectedSlot" value="">

                    <div class="summary-details">
                        <p><strong><i class="fas fa-map-marker-alt"></i> Terrain :</strong> {{ $terrain->name }}</p>
                        <p><strong><i class="fas fa-calendar-day"></i> Date :</strong> <span id="displayDate">{{ $dates[0]['formatted'] }}</span></p>
                        <p><strong><i class="fas fa-hourglass-half"></i> Créneau :</strong> <span id="displaySlot" style="color: #dc3545;">Non sélectionné</span></p>
                        <p><strong><i class="fas fa-tags"></i> Prix total :</strong> <span id="totalPrice" class="price-total">0</span> DH</p>
                    </div>

                    <button type="submit" class="btn btn-success" id="bookButton" disabled style="width: 100%; padding: 12px; font-size: 1rem;">
                        <i class="fas fa-check-circle"></i> Confirmer la réservation
                    </button>
                </form>
            @endguest
        </div>
    </div>

    <!-- Colonne droite - Informations et avis -->
    <div>
        <!-- Informations du terrain -->
        <div class="info-card">
            <h3><i class="fas fa-info-circle"></i> Informations</h3>
            <p><strong><i class="fas fa-location-dot"></i> Adresse :</strong> {{ $terrain->address }}</p>
            <p><strong><i class="fas fa-city"></i> Ville :</strong> {{ $terrain->city }}</p>
            <p><strong><i class="fas fa-user"></i> Propriétaire :</strong> {{ $terrain->owner->name }}</p>
            <p><strong><i class="fas fa-medal"></i> Sport :</strong> {{ $terrain->sport->name }}</p>
        </div>

        <!-- Avis clients -->
        <div class="info-card">
            <h3><i class="fas fa-comments"></i> Avis clients</h3>
            @forelse($terrain->reviews as $review)
                <div class="review-card">
                    <div class="review-rating">
                        @for($i = 1; $i <= 5; $i++)
                            @if($i <= $review->rating) <i class="fas fa-star"></i> @else <i class="far fa-star"></i> @endif
                        @endfor
                        <span style="margin-left: 8px;">({{ $review->rating }}/5)</span>
                    </div>
                    <div class="review-comment">"{{ $review->comment }}"</div>
                    <div class="review-meta">
                        <i class="fas fa-user-circle"></i> <strong>{{ $review->user->name }}</strong> 
                        <i class="fas fa-calendar-alt"></i> {{ $review->created_at->format('d/m/Y') }}
                    </div>
                </div>
            @empty
                <p style="color: #888; text-align: center;"><i class="fas fa-edit"></i> Aucun avis pour le moment.<br>Soyez le premier à donner votre avis !</p>
            @endforelse
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    let selectedSlot = null;
    let selectedSlotElement = null;
    const pricePerHour = {{ $terrain->price_per_hour }};

    // Sélection de la date
    document.querySelectorAll('.date-tab').forEach(tab => {
        tab.addEventListener('click', function() {
            const date = this.dataset.date;
            const index = this.dataset.index;

            document.querySelectorAll('.date-tab').forEach(t => t.classList.remove('active'));
            this.classList.add('active');

            document.querySelectorAll('.slots-for-date').forEach(div => div.style.display = 'none');
            document.getElementById('slots-' + index).style.display = 'block';

            document.getElementById('selectedDate').value = date;
            document.getElementById('displayDate').innerText = this.querySelector('small').innerText;

            if (selectedSlotElement) {
                selectedSlotElement.classList.remove('selected');
                selectedSlotElement = null;
                selectedSlot = null;
                document.getElementById('selectedSlot').value = '';
                document.getElementById('displaySlot').innerText = 'Non sélectionné';
                document.getElementById('displaySlot').style.color = '#dc3545';
                document.getElementById('totalPrice').innerText = '0';
                document.getElementById('bookButton').disabled = true;
            }
        });
    });

    // Sélection du créneau
    document.querySelectorAll('.slot-item').forEach(slot => {
        slot.addEventListener('click', function() {
            if (this.classList.contains('booked')) return;

            if (selectedSlotElement) {
                selectedSlotElement.classList.remove('selected');
            }

            this.classList.add('selected');
            selectedSlotElement = this;
            selectedSlot = this.dataset.slotId;

            document.getElementById('selectedSlot').value = selectedSlot;
            document.getElementById('displaySlot').innerText = this.dataset.slotTime;
            document.getElementById('displaySlot').style.color = '#28a745';
            document.getElementById('totalPrice').innerText = pricePerHour;
            document.getElementById('bookButton').disabled = false;
        });
    });
</script>
@endpush