@extends('layouts.app')

@section('title', $terrain->name . ' - SportReserve')

@push('styles')
<style>
    .hero-terrain {
        background: var(--navy);
        border-radius: var(--radius-2xl);
        padding: 32px 36px;
        margin-bottom: 32px;
        position: relative;
        overflow: hidden;
    }

    .hero-terrain::before {
        content: "";
        position: absolute;
        inset: 0;
        background: radial-gradient(ellipse 60% 50% at 15% 60%, rgba(0,102,255,0.18) 0%, transparent 70%),
                    radial-gradient(ellipse 50% 40% at 85% 30%, rgba(0,102,255,0.12) 0%, transparent 60%);
        pointer-events: none;
    }

    .hero-terrain h1 {
        font-size: 2rem;
        font-weight: 700;
        color: #fff;
        margin-bottom: 8px;
        position: relative;
        z-index: 1;
    }

    .hero-terrain .meta {
        font-size: 14px;
        color: var(--navy-200);
        margin-bottom: 12px;
        display: flex;
        flex-wrap: wrap;
        gap: 16px;
    }

    .hero-terrain .badges {
        display: flex;
        flex-wrap: wrap;
        gap: 12px;
        margin-top: 6px;
    }

    .badge {
        background: rgba(255,255,255,0.12);
        border-radius: 40px;
        padding: 5px 14px;
        font-size: 13px;
        font-weight: 500;
        color: #fff;
    }

    .terrain-image {
        width: 100%;
        height: 380px;
        object-fit: cover;
        border-radius: var(--radius-xl);
        margin-bottom: 32px;
        box-shadow: var(--shadow-sm);
    }

    .img-placeholder {
        width: 100%;
        height: 380px;
        background: var(--navy);
        border-radius: var(--radius-xl);
        display: flex;
        align-items: center;
        justify-content: center;
        margin-bottom: 32px;
    }

    .img-placeholder i {
        font-size: 80px;
        color: rgba(255,255,255,0.1);
    }

    .date-tabs {
        display: flex;
        gap: 12px;
        overflow-x: auto;
        padding-bottom: 8px;
        margin-bottom: 24px;
    }

    .date-tab {
        background: var(--white);
        border: 1.5px solid var(--gray-200);
        border-radius: var(--radius-lg);
        padding: 10px 16px;
        min-width: 90px;
        text-align: center;
        cursor: pointer;
        transition: all 0.15s;
    }

    .date-tab.active {
        background: var(--blue);
        border-color: var(--blue);
        color: #fff;
    }

    .date-tab strong {
        display: block;
        font-size: 15px;
    }

    .date-tab small {
        font-size: 12px;
        opacity: 0.8;
    }

    .slot-container {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(120px, 1fr));
        gap: 12px;
        margin: 20px 0;
    }

    .slot-item {
        background: var(--white);
        border: 1.5px solid var(--gray-200);
        border-radius: var(--radius-md);
        padding: 10px 8px;
        text-align: center;
        font-size: 14px;
        font-weight: 500;
        cursor: pointer;
        transition: all 0.15s;
    }

    .slot-item:hover:not(.booked) {
        border-color: var(--blue);
        background: var(--blue-light);
        color: var(--blue);
    }

    .slot-item.selected {
        background: var(--green);
        border-color: var(--green);
        color: #fff;
    }

    .slot-item.booked {
        background: var(--gray-100);
        border-color: var(--gray-200);
        color: var(--gray-300);
        text-decoration: line-through;
        cursor: not-allowed;
    }

    .booking-summary {
        background: var(--white);
        border: 1px solid var(--gray-200);
        border-radius: var(--radius-xl);
        padding: 20px;
        margin-top: 28px;
    }

    .summary-details {
        background: var(--gray-100);
        border-radius: var(--radius-lg);
        padding: 14px 16px;
        margin: 16px 0;
    }

    .price-total {
        font-size: 1.3rem;
        font-weight: 700;
        color: var(--green);
    }

    .info-card {
        background: var(--white);
        border: 1px solid var(--gray-200);
        border-radius: var(--radius-xl);
        padding: 20px;
        margin-bottom: 24px;
    }

    .info-card h3 {
        font-size: 18px;
        font-weight: 600;
        color: var(--gray-900);
        margin-bottom: 14px;
        padding-bottom: 8px;
        border-bottom: 2px solid var(--blue-light);
    }

    .info-card p {
        margin: 10px 0;
        font-size: 14px;
        color: var(--gray-600);
    }

    .review-card {
        background: var(--gray-100);
        border-radius: var(--radius-lg);
        padding: 14px;
        margin-bottom: 14px;
    }

    .review-rating {
        color: #f59e0b;
        margin-bottom: 6px;
    }

    .review-comment {
        font-size: 14px;
        font-style: italic;
        color: var(--gray-700);
        margin: 6px 0;
    }

    .review-meta {
        font-size: 12px;
        color: var(--gray-400);
    }

    @media (max-width: 768px) {
        .hero-terrain {
            padding: 24px 20px;
        }
        .hero-terrain h1 {
            font-size: 1.6rem;
        }
        .terrain-image, .img-placeholder {
            height: 220px;
        }
        [style*="grid-template-columns: 2fr 1fr"] {
            grid-template-columns: 1fr !important;
        }
    }
</style>
@endpush

@section('content')
<div class="hero-terrain">
    <h1>{{ $terrain->name }}</h1>
    <div class="meta">
        <span><i class="fas fa-futbol"></i> {{ $terrain->sport->name }}</span>
        <span><i class="fas fa-map-marker-alt"></i> {{ $terrain->city }}</span>
    </div>
    <div class="badges">
        <span class="badge"><i class="fas fa-dollar-sign"></i> {{ number_format($terrain->price_per_hour, 2) }} DH/heure</span>
        <span class="badge"><i class="fas fa-star"></i> {{ number_format($avgRating, 1) }}/5 ({{ $reviewsCount }} avis)</span>
    </div>
</div>

@if($terrain->image)
    <img src="{{ asset('storage/' . $terrain->image) }}" class="terrain-image" alt="{{ $terrain->name }}">
@else
    <div class="img-placeholder">
        <i class="fas fa-futbol"></i>
    </div>
@endif

<div style="display: grid; grid-template-columns: 2fr 1fr; gap: 32px;">
    <div>
        <h2 style="margin-bottom: 18px;"><i class="fas fa-calendar-check"></i> Réserver ce terrain</h2>

        <div class="date-tabs" id="dateTabs">
            @foreach($dates as $index => $dateInfo)
                <div class="date-tab {{ $index == 0 ? 'active' : '' }}"
                     data-date="{{ $dateInfo['date'] }}"
                     data-index="{{ $index }}">
                    <strong>{{ ucfirst($dateInfo['day']) }}</strong>
                    <small>{{ $dateInfo['formatted'] }}</small>
                </div>
            @endforeach
        </div>

        <div id="slotsContainer">
            @foreach($dates as $index => $dateInfo)
                <div class="slots-for-date" id="slots-{{ $index }}" style="display: {{ $index == 0 ? 'block' : 'none' }}">
                    <h3 style="margin: 16px 0 10px;"><i class="fas fa-clock"></i> Créneaux disponibles</h3>
                    <div class="slot-container">
                        @foreach($terrain->timeSlots as $slot)
                            @php
                                $isBooked = in_array($slot->id_slot, $dateInfo['booked_slots']);
                                $start = substr($slot->start_time, 0, 5);
                                $end = substr($slot->end_time, 0, 5);
                            @endphp
                            <div class="slot-item {{ $isBooked ? 'booked' : '' }}"
                                 data-slot-id="{{ $slot->id_slot }}"
                                 data-slot-time="{{ $start }} - {{ $end }}"
                                 data-booked="{{ $isBooked ? 'true' : 'false' }}">
                                {{ $start }} - {{ $end }}
                            </div>
                        @endforeach
                    </div>
                </div>
            @endforeach
        </div>

        <div class="booking-summary">
            <h3><i class="fas fa-credit-card"></i> Confirmer la réservation</h3>

            @guest
                <p style="color: #dc2626;"><i class="fas fa-lock"></i> Veuillez vous connecter pour réserver</p>
                <div style="display: flex; gap: 12px; margin-top: 12px;">
                    <a href="{{ route('login') }}" class="btn btn-primary">Connexion</a>
                    <a href="{{ route('register') }}" class="btn btn-outline">Inscription</a>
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
                        <p><strong><i class="fas fa-hourglass-half"></i> Créneau :</strong> <span id="displaySlot">Non sélectionné</span></p>
                        <p><strong><i class="fas fa-tags"></i> Prix total :</strong> <span id="totalPrice" class="price-total">0 DH</span></p>
                    </div>

                    <button type="submit" class="btn btn-primary" id="bookButton" disabled style="width:100%; justify-content:center;">
                        <i class="fas fa-check-circle"></i> Confirmer la réservation
                    </button>
                </form>
            @endguest
        </div>
    </div>

    <div>
        <div class="info-card">
            <h3><i class="fas fa-info-circle"></i> Informations</h3>
            <p><strong><i class="fas fa-location-dot"></i> Adresse :</strong> {{ $terrain->address }}</p>
            <p><strong><i class="fas fa-city"></i> Ville :</strong> {{ $terrain->city }}</p>
            <p><strong><i class="fas fa-user"></i> Propriétaire :</strong> {{ $terrain->owner->name }}</p>
            <p><strong><i class="fas fa-medal"></i> Sport :</strong> {{ $terrain->sport->name }}</p>
        </div>

        <div class="info-card">
            <h3><i class="fas fa-comments"></i> Avis clients</h3>
            @forelse($terrain->reviews as $review)
                <div class="review-card">
                    <div class="review-rating">
                        @for($i = 1; $i <= 5; $i++)
                            @if($i <= $review->rating)
                                <i class="fas fa-star"></i>
                            @else
                                <i class="far fa-star"></i>
                            @endif
                        @endfor
                        <span style="margin-left: 6px;">({{ $review->rating }}/5)</span>
                    </div>
                    <div class="review-comment">"{{ $review->comment }}"</div>
                    <div class="review-meta">
                        <i class="fas fa-user-circle"></i> {{ $review->user->name }}
                        <i class="fas fa-calendar-alt"></i> {{ $review->created_at->format('d/m/Y') }}
                    </div>
                </div>
            @empty
                <p style="text-align:center; color:var(--gray-400);">
                    <i class="fas fa-edit"></i> Aucun avis pour le moment. Soyez le premier !
                </p>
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

    document.querySelectorAll('.date-tab').forEach(tab => {
        tab.addEventListener('click', function() {
            const date = this.dataset.date;
            const index = this.dataset.index;

            document.querySelectorAll('.date-tab').forEach(t => t.classList.remove('active'));
            this.classList.add('active');

            document.querySelectorAll('.slots-for-date').forEach(div => div.style.display = 'none');
            document.getElementById(`slots-${index}`).style.display = 'block';

            document.getElementById('selectedDate').value = date;
            document.getElementById('displayDate').innerText = this.querySelector('small').innerText;

            if (selectedSlotElement) {
                selectedSlotElement.classList.remove('selected');
                selectedSlotElement = null;
                selectedSlot = null;
                document.getElementById('selectedSlot').value = '';
                document.getElementById('displaySlot').innerText = 'Non sélectionné';
                document.getElementById('totalPrice').innerHTML = '0 DH';
                document.getElementById('bookButton').disabled = true;
            }
        });
    });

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
            document.getElementById('totalPrice').innerHTML = pricePerHour + ' DH';
            document.getElementById('bookButton').disabled = false;
        });
    });
</script>
@endpush