@extends('layouts.app')

@section('title', $terrain->name . ' - SportReserve')

@push('styles')
<style>
    .terrain-header {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        color: white;
        padding: 40px;
        border-radius: 10px;
        margin-bottom: 30px;
    }
    
    .date-tabs {
        display: flex;
        gap: 10px;
        margin-bottom: 20px;
        overflow-x: auto;
        padding-bottom: 10px;
    }
    
    .date-tab {
        padding: 10px 20px;
        background: white;
        border: 2px solid #667eea;
        border-radius: 5px;
        cursor: pointer;
        min-width: 120px;
        text-align: center;
        transition: all 0.3s;
    }
    
    .date-tab:hover {
        background: #667eea;
        color: white;
    }
    
    .date-tab.active {
        background: #667eea;
        color: white;
    }
    
    .slot-container {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(150px, 1fr));
        gap: 10px;
        margin-top: 20px;
    }
    
    .slot-item {
        padding: 15px;
        border: 2px solid #667eea;
        border-radius: 5px;
        text-align: center;
        cursor: pointer;
        transition: all 0.3s;
    }
    
    .slot-item:hover:not(.booked):not(.selected) {
        background: #667eea;
        color: white;
    }
    
    .slot-item.booked {
        background: #dc3545;
        color: white;
        border-color: #dc3545;
        cursor: not-allowed;
        opacity: 0.6;
    }
    
    .slot-item.selected {
        background: #28a745;
        color: white;
        border-color: #28a745;
    }
    
    .review-card {
        background: #f8f9fa;
        padding: 15px;
        border-radius: 5px;
        margin-bottom: 10px;
    }
    
    .rating {
        color: #ffc107;
        font-size: 1.2rem;
    }

    .info-card {
        background: white;
        padding: 20px;
        border-radius: 10px;
        box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        margin-bottom: 20px;
    }

    .info-card h3 {
        margin-bottom: 15px;
        color: #333;
        border-bottom: 2px solid #667eea;
        padding-bottom: 10px;
    }
</style>
@endpush

@section('content')
    <!-- Terrain Header -->
    <div class="terrain-header">
        <h1 style="font-size: 2.5rem; margin-bottom: 10px;">{{ $terrain->name }}</h1>
        <p style="font-size: 1.2rem; opacity: 0.9;">
            {{ $terrain->sport->name }} • {{ $terrain->city }}
        </p>
        <div style="display: flex; gap: 20px; margin-top: 20px;">
            <span><i class="fas fa-dollar-sign" style="color: #667eea; width: 20px;"></i> {{ number_format($terrain->price_per_hour, 2) }} DH/heure</span>
            <span> <i class="fas fa-star" style="color: #667eea; width: 20px;"></i> {{ number_format($avgRating, 1) }}/5 ({{ $reviewsCount }} avis)</span>
        </div>
    </div>

    <div style="display: grid; grid-template-columns: 2fr 1fr; gap: 30px;">
        <!-- Left Column - Reservation -->
        <div>
            <h2 style="margin-bottom: 20px;">Réserver ce terrain</h2>
            
            <!-- Date Selection -->
            <div class="date-tabs" id="dateTabs">
                @foreach($dates as $index => $dateInfo)
                    <div class="date-tab {{ $index == 0 ? 'active' : '' }}" 
                         onclick="selectDate('{{ $dateInfo['date'] }}', {{ $index }}, this)">
                        <strong>{{ ucfirst($dateInfo['day']) }}</strong><br>
                        {{ $dateInfo['formatted'] }}
                    </div>
                @endforeach
            </div>

            <!-- Time Slots Container -->
            <div id="slotsContainer">
                @foreach($dates as $index => $dateInfo)
                    <div class="slots-for-date" id="slots-{{ $index }}" 
                         style="display: {{ $index == 0 ? 'block' : 'none' }};">
                        <h3 style="margin: 20px 0 10px 0;">Créneaux disponibles pour le {{ $dateInfo['formatted'] }}</h3>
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
                                     data-slot-start="{{ $startTime }}"
                                     data-slot-end="{{ $endTime }}"
                                     onclick="{{ $isBooked ? '' : 'selectSlot(' . $slot->id_slot . ', this)' }}">
                                    {{ $startTime }} - {{ $endTime }}
                                </div>
                            @endforeach
                        </div>
                    </div>
                @endforeach
            </div>

            <!-- Booking Form -->
            <div style="margin-top: 30px; padding: 20px; background: #f8f9fa; border-radius: 10px;">
                <h3 style="margin-bottom: 20px;">Confirmer la réservation</h3>
                
                @guest
                    <p style="color: #dc3545; margin-bottom: 15px;">Veuillez vous connecter pour réserver</p>
                    <div style="display: flex; gap: 10px;">
                        <a href="{{ route('login') }}" class="btn btn-primary">Se connecter</a>
                        <a href="{{ route('register') }}" class="btn btn-secondary">S'inscrire</a>
                    </div>
                @else
                    <form action="{{ route('reservations.store') }}" method="POST" id="bookingForm">
                        @csrf
                        <input type="hidden" name="terrain_id" value="{{ $terrain->id_terrain }}">
                        <input type="hidden" name="date" id="selectedDate" value="{{ $dates[0]['date'] }}">
                        <input type="hidden" name="slot_id" id="selectedSlot" value="">
                        
                        <div class="form-group">
                            <label style="font-weight: bold; margin-bottom: 10px; display: block;">Résumé de la réservation:</label>
                            <div style="background: white; padding: 15px; border-radius: 5px; margin-top: 10px;">
                                <p style="margin: 5px 0;"><strong>Terrain:</strong> {{ $terrain->name }}</p>
                                <p style="margin: 5px 0;"><strong>Date:</strong> <span id="displayDate">{{ $dates[0]['formatted'] }}</span></p>
                                <p style="margin: 5px 0;"><strong>Créneau:</strong> <span id="displaySlot" style="color: #dc3545; font-weight: bold;">Non sélectionné</span></p>
                                <p style="margin: 5px 0;"><strong>Prix:</strong> <span id="totalPrice">0</span> DH</p>
                            </div>
                        </div>
                        
                        <button type="submit" class="btn btn-success" id="bookButton" disabled style="width: 100%; padding: 15px; font-size: 1.1rem; margin-top: 20px;">
                            Confirmer la réservation
                        </button>
                    </form>
                @endguest
            </div>
        </div>

<!-- Right Column - Info & Reviews -->
<div>
    <!-- Terrain Info -->
    <div class="info-card">
        <h3><i class="fas fa-info-circle"></i> Informations</h3>
        <p style="margin: 10px 0;">
            <i class="fas fa-map-marker-alt" style="color: #667eea; width: 20px;"></i> 
            <strong>Adresse:</strong> {{ $terrain->address }}
        </p>
        <p style="margin: 10px 0;">
            <i class="fas fa-city" style="color: #667eea; width: 20px;"></i> 
            <strong>Ville:</strong> {{ $terrain->city }}
        </p>
        <p style="margin: 10px 0;">
            <i class="fas fa-user" style="color: #667eea; width: 20px;"></i> 
            <strong>Propriétaire:</strong> {{ $terrain->owner->name }}
        </p>
        <p style="margin: 10px 0;">
            <i class="fas fa-futbol" style="color: #667eea; width: 20px;"></i> 
            <strong>Sport:</strong> {{ $terrain->sport->name }}
        </p>
    </div>
</div>

            <!-- Reviews -->
            <div class="info-card">
                <h3>Avis ({{ $reviewsCount }})</h3>
                @forelse($terrain->reviews as $review)
                    <div class="review-card">
                        <div class="rating">
                            @for($i = 1; $i <= 5; $i++)
                                @if($i <= $review->rating)
                                    ★
                                @else
                                    ☆
                                @endif
                            @endfor
                            <span style="color: #333; margin-left: 10px;">{{ $review->rating }}/5</span>
                        </div>
                        <p style="margin: 10px 0; font-style: italic;">"{{ $review->comment }}"</p>
                        <small style="color: #666;">
                            Par {{ $review->user->name }} le {{ \Carbon\Carbon::parse($review->created_at)->format('d/m/Y') }}
                        </small>
                    </div>
                @empty
                    <p style="color: #666; text-align: center; padding: 20px;">Aucun avis pour le moment. Soyez le premier à donner votre avis !</p>
                @endforelse
            </div>
        </div>
    </div>
@endsection

@push('scripts')
<script>
    let selectedSlot = null;
    let selectedSlotElement = null;
    let selectedDateElement = null;
    const pricePerHour = {{ $terrain->price_per_hour }};
    
    // Initialize first date as selected
    document.addEventListener('DOMContentLoaded', function() {
        // Set first date tab as active
        const firstDateTab = document.querySelector('.date-tab');
        if (firstDateTab) {
            firstDateTab.classList.add('active');
        }
    });
    
    function selectDate(date, index, element) {
        // Update date tabs
        document.querySelectorAll('.date-tab').forEach(tab => tab.classList.remove('active'));
        element.classList.add('active');
        selectedDateElement = element;
        
        // Show selected date slots
        document.querySelectorAll('.slots-for-date').forEach(div => div.style.display = 'none');
        document.getElementById('slots-' + index).style.display = 'block';
        
        // Update hidden date input
        document.getElementById('selectedDate').value = date;
        
        // Update display date
        let dateText = element.innerText.replace(/\n/g, ' ').trim();
        document.getElementById('displayDate').textContent = dateText;
        
        // Clear selected slot when changing date
        if (selectedSlotElement) {
            selectedSlotElement.classList.remove('selected');
            selectedSlotElement = null;
            selectedSlot = null;
            document.getElementById('selectedSlot').value = '';
            document.getElementById('displaySlot').textContent = 'Non sélectionné';
            document.getElementById('displaySlot').style.color = '#dc3545';
            document.getElementById('totalPrice').textContent = '0';
            document.getElementById('bookButton').disabled = true;
        }
    }
    
    function selectSlot(slotId, element) {
        // Don't allow selecting booked slots
     if (element.classList.contains('booked')) {
        alert('Ce créneau est déjà réservé. Veuillez choisir un autre créneau.');
        return;
    }
        // Deselect previous slot
        if (selectedSlotElement) {
            selectedSlotElement.classList.remove('selected');
        }
        
        // Select new slot
        element.classList.add('selected');
        selectedSlotElement = element;
        selectedSlot = slotId;
        
        // Get the time text from the element
        let timeText = element.innerText.trim();
        
        // Update hidden inputs
        document.getElementById('selectedSlot').value = slotId;
        document.getElementById('displaySlot').textContent = timeText;
        document.getElementById('displaySlot').style.color = '#28a745';
        document.getElementById('totalPrice').textContent = pricePerHour;
        document.getElementById('bookButton').disabled = false;
    }

    // Add confirmation before form submission
    document.getElementById('bookingForm')?.addEventListener('submit', function(e) {
        if (!confirm('Confirmez-vous cette réservation ?')) {
            e.preventDefault();
        }
    });
</script>
@endpush