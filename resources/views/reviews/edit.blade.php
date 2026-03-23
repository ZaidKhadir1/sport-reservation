@extends('layouts.app')

@section('title', 'Modifier mon avis - SportReserve')

@section('content')
<div class="container" style="max-width: 800px; margin: 0 auto;">
    <div style="margin-bottom: 20px;">
        <a href="{{ route('terrains.show', $review->terrain_id) }}" class="btn btn-secondary">← Retour au terrain</a>
    </div>

    <div class="card">
        <h2 style="margin-bottom: 20px;">Modifier mon avis</h2>

        <form method="POST" action="{{ route('reviews.update', $review->id_review) }}">
            @csrf
            @method('PUT')

            <div class="form-group">
                <label>Note (1 à 5 étoiles)</label>
                <div style="display: flex; gap: 10px; font-size: 2rem;">
                    @for($i = 1; $i <= 5; $i++)
                        <label style="cursor: pointer;">
                        <input type="radio" name="rating" value="{{ $i }}" style="display: none;"
                            onchange="updateStars({{ $i }})"
                            {{ $review->rating == $i ? 'checked' : '' }}>
                        <span id="star-{{ $i }}" style="color: {{ $review->rating >= $i ? '#ffc107' : '#ddd' }};">
                            {{ $review->rating >= $i ? '★' : '☆' }}
                        </span>
                        </label>
                        @endfor
                </div>
            </div>

            <div class="form-group">
                <label for="comment">Votre commentaire</label>
                <textarea name="comment" id="comment" class="form-control" rows="5" required>{{ old('comment', $review->comment) }}</textarea>
            </div>

            <button type="submit" class="btn btn-primary">Mettre à jour</button>
        </form>

        <div style="margin-top: 20px; border-top: 1px solid #eee; padding-top: 20px;">
            <form action="{{ route('reviews.destroy', $review->id_review) }}" method="POST"
                onsubmit="return confirm('Êtes-vous sûr de vouloir supprimer votre avis ?');">
                @csrf
                @method('DELETE')
                <button type="submit" class="btn btn-danger">Supprimer mon avis</button>
            </form>
        </div>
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