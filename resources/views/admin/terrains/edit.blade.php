@extends('admin.layouts.admin')

@section('title', 'Modifier un terrain - Admin')
@section('page-title', 'Modifier un terrain')

@section('content')
<div style="margin-bottom: 20px;">
    <a href="{{ route('admin.terrains.index') }}" class="btn btn-secondary">← Retour à la liste</a>
</div>

<div class="form-card">
    <form method="POST" action="{{ route('admin.terrains.update', $terrain->id_terrain) }}" enctype="multipart/form-data">
        @csrf
        @method('PUT')

        <div class="form-group">
            <label for="name">Nom du terrain</label>
            <input type="text" name="name" id="name" class="form-control"
                value="{{ old('name', $terrain->name) }}" required>
            @error('name')
            <small style="color: #e74c3c;">{{ $message }}</small>
            @enderror
        </div>

        <div class="row" style="display: grid; grid-template-columns: 1fr 1fr; gap: 20px;">
            <div class="form-group">
                <label for="city">Ville</label>
                <input type="text" name="city" id="city" class="form-control"
                    value="{{ old('city', $terrain->city) }}" required>
            </div>

            <div class="form-group">
                <label for="price_per_hour">Prix par heure (DH)</label>
                <input type="number" step="0.01" name="price_per_hour" id="price_per_hour"
                    class="form-control" value="{{ old('price_per_hour', $terrain->price_per_hour) }}" required>
            </div>
        </div>

        <div class="form-group">
            <label for="image">Photo du terrain</label>

            @if($terrain->image)
            <div style="margin-bottom: 10px;">
                <img src="{{ asset('storage/' . $terrain->image) }}"
                    style="width: 100px; height: 100px; object-fit: cover; border-radius: 10px;">
                <br>
                <small>Image actuelle</small>
            </div>
            @endif

            <input type="file" name="image" id="image" class="form-control" accept="image/*">
            <small>Choisissez une nouvelle image pour la remplacer (laissez vide pour conserver l'actuelle)</small>
        </div>

        <div class="form-group">
            <label for="address">Adresse complète</label>
            <textarea name="address" id="address" class="form-control" rows="3" required>{{ old('address', $terrain->address) }}</textarea>
        </div>

        <div class="row" style="display: grid; grid-template-columns: 1fr 1fr; gap: 20px;">
            <div class="form-group">
                <label for="sport_id">Sport</label>
                <select name="sport_id" id="sport_id" class="form-control" required>
                    <option value="">Sélectionner un sport</option>
                    @foreach($sports as $sport)
                    <option value="{{ $sport->id_sport }}"
                        {{ old('sport_id', $terrain->sport_id) == $sport->id_sport ? 'selected' : '' }}>
                        {{ $sport->name }}
                    </option>
                    @endforeach
                </select>
            </div>

            <div class="form-group">
                <label for="owner_id">Propriétaire</label>
                <select name="owner_id" id="owner_id" class="form-control" required>
                    <option value="">Sélectionner un propriétaire</option>
                    @foreach($owners as $owner)
                    <option value="{{ $owner->id }}"
                        {{ old('owner_id', $terrain->owner_id) == $owner->id ? 'selected' : '' }}>
                        {{ $owner->name }}
                    </option>
                    @endforeach
                </select>
            </div>
        </div>

        <div class="form-group">
            <button type="submit" class="btn-submit">Mettre à jour le terrain</button>
        </div>
    </form>
</div>
@endsection