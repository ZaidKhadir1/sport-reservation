@extends('layouts.app')

@section('title', 'Laisser un avis - SportReserve')

@section('content')
<div class="container" style="max-width: 800px; margin: 0 auto;">
    <div style="margin-bottom: 20px;">
        <a href="{{ route('reservations.my') }}" class="btn btn-secondary">← Retour à mes réservations</a>
    </div>

    <div class="card">
        <h2 style="margin-bottom: 20px;">Laisser un avis</h2>

        <div style="background: #f8f9fa; padding: 15px; border-radius: 10px; margin-bottom: 20px;">
            <h3>{{ $reservation->terrain->name }}</h3>
            <p>
                Réservation du {{ \Carbon\Carbon::parse($reservation->date)->format('d/m/Y') }}<br>
                {{ substr($reservation->timeSlot->start_time, 0, 5) }} - {{ substr($reservation->timeSlot->end_time, 0, 5) }}
            </p>
        </div>

        <form method="POST" action="{{ route('reviews.store', $reservation->id_reservation) }}">
            @csrf

            <div class="form-group">
                <label>Note (1 à 5 étoiles)</label>
                <div style="display: flex; gap: 10px; font-size: 2rem;">
                    @for($i = 1; $i <= 5; $i++)
                        <label style="cursor: pointer;">
                        <input type="radio" name="rating" value="{{ $i }}" style="display: none;"
                            onchange="updateStars({{ $i }})">
                        <span id="star-{{ $i }}" style="color: #ddd;">☆</span>
                        </label>
                        @endfor
                </div>
                @error('rating')
                <small style="color: #e74c3c;">{{ $message }}</small>
                @enderror
            </div>

            <div class="form-group">
                <label for="comment">Votre commentaire</label>
                <textarea name="comment" id="comment" class="form-control" rows="5"
                    placeholder="Partagez votre expérience..." required>{{ old('comment') }}</textarea>
                @error('comment')
                <small style="color: #e74c3c;">{{ $message }}</small>
                @enderror
            </div>

            <button type="submit" class="btn btn-primary">Publier mon avis</button>
        </form>
    </div>
</div>

<script>
    function updateStars(rating) {
        for (let i = 1; i <= 5; i++) {
            const star = document.getElementById('star-' + i);
            if (i <= rating) {
                star.style.color = '#ffc107';
                star.textContent = '★';
            } else {
                star.style.color = '#ddd';
                star.textContent = '☆';
            }
        }
    }
</script>
@endsection