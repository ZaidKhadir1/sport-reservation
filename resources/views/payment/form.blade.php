@extends('layouts.app')

@section('title', 'Paiement - SportReserve')

@section('content')
    <div style="max-width: 800px; margin: 0 auto;">
        <div style="margin-bottom: 30px;">
            <a href="{{ route('reservations.my') }}" class="btn btn-secondary">← Retour à mes réservations</a>
        </div>

        <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 30px;">
            <!-- Reservation Summary -->
            <div class="card">
                <h2 style="margin-bottom: 20px;">Résumé de la réservation</h2>
                
                <div style="margin-bottom: 20px;">
                    <p><strong>Terrain:</strong> {{ $reservation->terrain->name }}</p>
                    <p><strong>Sport:</strong> {{ $reservation->terrain->sport->name }}</p>
                    <p><strong>Date:</strong> {{ \Carbon\Carbon::parse($reservation->date)->format('d/m/Y') }}</p>
                    <p><strong>Horaire:</strong> {{ substr($reservation->timeSlot->start_time, 0, 5) }} - {{ substr($reservation->timeSlot->end_time, 0, 5) }}</p>
                    <p><strong>Durée:</strong> 1 heure</p>
                </div>
                
                <div style="border-top: 2px solid #eee; padding-top: 20px;">
                    <p style="font-size: 1.5rem; font-weight: bold; color: #27ae60;">
                        Total: {{ number_format($reservation->terrain->price_per_hour, 2) }} DH
                    </p>
                </div>
            </div>

            <!-- Payment Methods -->
            <div class="card">
                <h2 style="margin-bottom: 20px;">Mode de paiement</h2>
                
                @if(session('error'))
                    <div class="alert alert-error">{{ session('error') }}</div>
                @endif
                
                <!-- Stripe Payment -->
                <div style="margin-bottom: 20px; padding: 20px; border: 2px solid #ddd; border-radius: 10px;">
                    <h3 style="display: flex; align-items: center; gap: 10px; margin-bottom: 15px;">
                        <span style="font-size: 1.5rem;">💳</span> Paiement par Carte (Stripe)
                    </h3>
                    <p style="color: #666; margin-bottom: 15px;">Payez sécurisé par carte bancaire (Visa, Mastercard, etc.)</p>
                    
                    <form action="{{ route('payment.stripe', $reservation->id_reservation) }}" method="POST">
                        @csrf
                        <button type="submit" class="btn btn-primary" style="width: 100%;">
                            Payer avec Stripe
                        </button>
                    </form>
                </div>
                
                <!-- PayPal Payment -->
                <div style="margin-bottom: 20px; padding: 20px; border: 2px solid #ddd; border-radius: 10px;">
                    <h3 style="display: flex; align-items: center; gap: 10px; margin-bottom: 15px;">
                        <span style="font-size: 1.5rem;">🅿️</span> PayPal
                    </h3>
                    <p style="color: #666; margin-bottom: 15px;">Payez avec votre compte PayPal</p>
                    
                    <form action="{{ route('payment.paypal', $reservation->id_reservation) }}" method="POST">
                        @csrf
                        <button type="submit" class="btn btn-primary" style="background: #003087; width: 100%;">
                            Payer avec PayPal
                        </button>
                    </form>
                </div>
                
                <!-- Cash Payment (if owner allows) -->
                <div style="padding: 20px; border: 2px solid #ddd; border-radius: 10px; opacity: 0.6;">
                    <h3 style="display: flex; align-items: center; gap: 10px; margin-bottom: 15px;">
                        <span style="font-size: 1.5rem;">💵</span> Paiement sur place
                    </h3>
                    <p style="color: #666; margin-bottom: 15px;">Payez directement au terrain le jour de votre réservation</p>
                    
                    <a href="{{ route('reservations.my') }}" class="btn btn-secondary" style="width: 100%; text-align: center;">
                        Réserver sans paiement en ligne
                    </a>
                    <p style="font-size: 0.8rem; color: #999; margin-top: 10px; text-align: center;">
                        Votre réservation sera en attente jusqu'au paiement sur place
                    </p>
                </div>
            </div>
        </div>
    </div>
@endsection