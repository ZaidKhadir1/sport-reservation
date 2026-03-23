@extends('layouts.app')

@section('title', 'Mes réservations - SportReserve')

@section('content')
<div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 30px;">
    <h1 style="font-size: 2.5rem;">Mes réservations</h1>
    <a href="{{ route('terrains.index') }}" class="btn btn-primary">+ Nouvelle réservation</a>
</div>

@if(session('success'))
<div class="alert alert-success">{{ session('success') }}</div>
@endif

@if(session('error'))
<div class="alert alert-error">{{ session('error') }}</div>
@endif

@php
$now = \Carbon\Carbon::today();
$upcoming = $reservations->filter(function($r) use ($now) {
return $r->date >= $now && $r->status != 'cancelled';
});
$past = $reservations->filter(function($r) use ($now) {
return $r->date < $now || $r->status == 'cancelled';
    });
    @endphp

    @if($upcoming->isEmpty() && $past->isEmpty())
    <div class="card" style="text-align: center; padding: 50px;">
        <h3>Aucune réservation pour le moment</h3>
        <p style="margin: 20px 0; color: #666;">
            Parcourez nos terrains et faites votre première réservation !
        </p>
        <a href="{{ route('terrains.index') }}" class="btn btn-primary">
            Voir les terrains disponibles
        </a>
    </div>
    @else
    <!-- Upcoming Reservations -->
    @if($upcoming->isNotEmpty())
    <h2 style="margin: 30px 0 20px;">Réservations à venir</h2>
    <div style="display: grid; gap: 20px;">
        @foreach($upcoming as $reservation)
        <div class="card" style="display: grid; grid-template-columns: auto 1fr auto; gap: 20px; align-items: center;">
            <!-- Status Badge and Payment Info -->
            <div style="text-align: center; min-width: 120px;">
                @if($reservation->status == 'confirmed')
                <span style="background: #28a745; color: white; padding: 5px 15px; border-radius: 20px; font-size: 0.9rem; display: inline-block; margin-bottom: 5px;">
                    Confirmée
                </span>
                @elseif($reservation->status == 'pending')
                <span style="background: #ffc107; color: #333; padding: 5px 15px; border-radius: 20px; font-size: 0.9rem; display: inline-block; margin-bottom: 5px;">
                    En attente
                </span>
                @endif

                {{-- Payment Status --}}
                @if(isset($reservation->payment_status) && $reservation->payment_status == 'paid')
                <br>
                <small style="color: #28a745; font-weight: bold; display: block; margin-top: 5px;">
                    ✓ Payé
                </small>
                @elseif(isset($reservation->payment_status) && $reservation->payment_status == 'pending' && $reservation->status == 'pending')
                <br>
                <a href="{{ route('payment.form', $reservation->id_reservation) }}"
                    style="color: #007bff; font-size: 0.8rem; text-decoration: none; display: inline-block; margin-top: 5px; background: #e7f3ff; padding: 3px 12px; border-radius: 15px; border: 1px solid #007bff;">
                    💳 Payer maintenant
                </a>
                @endif
            </div>

            <!-- Reservation Details -->
            <div>
                <h3 style="margin-bottom: 5px; color: #333;">{{ $reservation->terrain->name }}</h3>
                <p style="margin: 5px 0; color: #666;">
                    <strong>Sport:</strong> {{ $reservation->terrain->sport->name }} |
                    <strong>Date:</strong> {{ \Carbon\Carbon::parse($reservation->date)->format('d/m/Y') }} |
                    <strong>Horaire:</strong> {{ substr($reservation->timeSlot->start_time, 0, 5) }} - {{ substr($reservation->timeSlot->end_time, 0, 5) }} |
                    <strong>Prix:</strong> {{ number_format($reservation->terrain->price_per_hour, 2) }} DH
                </p>
            </div>

            <!-- Actions -->
            <div style="display: flex; gap: 10px;">
                <a href="{{ route('reservations.show', $reservation->id_reservation) }}"
                    class="btn btn-secondary" style="padding: 8px 15px;">Détails</a>

                @if($reservation->status != 'cancelled')
                <form action="{{ route('reservations.cancel', $reservation->id_reservation) }}" method="POST"
                    onsubmit="return confirm('Êtes-vous sûr de vouloir annuler cette réservation ?');">
                    @csrf
                    @method('PUT')
                    <button type="submit" class="btn btn-danger" style="padding: 8px 15px;">Annuler</button>
                </form>
                @endif
            </div>
        </div>
        @endforeach
    </div>
    @endif

    <!-- Past Reservations -->
    @if($past->isNotEmpty())
    <h2 style="margin: 40px 0 20px;">Réservations passées</h2>
    <div style="display: grid; gap: 20px;">
        @foreach($past as $reservation)
        <div class="card" style="display: grid; grid-template-columns: auto 1fr auto; gap: 20px; align-items: center; background: #f8f9fa;">
            <!-- Status Badge -->
            <div style="text-align: center; min-width: 100px;">
                @if($reservation->status == 'cancelled')
                <span style="background: #dc3545; color: white; padding: 5px 15px; border-radius: 20px; font-size: 0.9rem; display: inline-block;">
                    Annulée
                </span>
                @else
                <span style="background: #6c757d; color: white; padding: 5px 15px; border-radius: 20px; font-size: 0.9rem; display: inline-block;">
                    Terminée
                </span>
                @endif
            </div>

            <!-- Reservation Details -->
            <div>
                <h3 style="margin-bottom: 5px; color: #666;">{{ $reservation->terrain->name }}</h3>
                <p style="margin: 5px 0; color: #999;">
                    <strong>Sport:</strong> {{ $reservation->terrain->sport->name }} |
                    <strong>Date:</strong> {{ \Carbon\Carbon::parse($reservation->date)->format('d/m/Y') }} |
                    <strong>Horaire:</strong> {{ substr($reservation->timeSlot->start_time, 0, 5) }} - {{ substr($reservation->timeSlot->end_time, 0, 5) }}
                </p>
            </div>

            <!-- Actions -->
            <div style="display: flex; gap: 10px; align-items: center;">
                <a href="{{ route('reservations.show', $reservation->id_reservation) }}"
                    class="btn btn-secondary" style="padding: 8px 15px;">Voir</a>

                <!-- REVIEW BUTTON - ADDED HERE -->
                @if($reservation->status == 'confirmed' && \Carbon\Carbon::parse($reservation->date)->isPast())
                @if(!$reservation->review)
                <a href="{{ route('reviews.create', $reservation->id_reservation) }}"
                    style="background: #f39c12; color: white; padding: 8px 15px; border-radius: 5px; text-decoration: none;">
                    ⭐ Laisser un avis
                </a>
                @else
                <span style="background: #27ae60; color: white; padding: 5px 10px; border-radius: 5px;">
                    ✓ Avis laissé
                </span>
                @endif
                @endif
            </div>
        </div>
        @endforeach
    </div>
    @endif

    <!-- Pagination -->
    <div style="margin-top: 40px;">
        {{ $reservations->links() }}
    </div>
    @endif
    @endsection