@extends('owner.layouts.owner')

@section('title', 'Modifier un terrain - Owner')
@section('page-title', 'Modifier un terrain')

@section('content')
<div style="margin-bottom: 20px;">
    <a href="{{ route('owner.terrains.index') }}" class="btn btn-secondary">← Retour à mes terrains</a>
</div>

<div class="table-container" style="max-width: 600px;">
    <form method="POST" action="{{ route('owner.terrains.update', $terrain->id_terrain) }}" enctype="multipart/form-data">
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
            @error('sport_id')
            <small style="color: #e74c3c;">{{ $message }}</small>
            @enderror
        </div>

        <div class="form-group">
            <label for="city">Ville</label>
            <input type="text" name="city" id="city" class="form-control"
                value="{{ old('city', $terrain->city) }}" required>
            @error('city')
            <small style="color: #e74c3c;">{{ $message }}</small>
            @enderror
        </div>

        <div class="form-group">
            <label for="address">Adresse complète</label>
            <textarea name="address" id="address" class="form-control" rows="3" required>{{ old('address', $terrain->address) }}</textarea>
            @error('address')
            <small style="color: #e74c3c;">{{ $message }}</small>
            @enderror
        </div>

        <div class="form-group">
            <label for="price_per_hour">Prix par heure (DH)</label>
            <input type="number" step="0.01" name="price_per_hour" id="price_per_hour"
                class="form-control" value="{{ old('price_per_hour', $terrain->price_per_hour) }}" required>
            @error('price_per_hour')
            <small style="color: #e74c3c;">{{ $message }}</small>
            @enderror
        </div>

        <div class="form-group">
            <label for="image">Photo du terrain</label>

            @if($terrain->image && file_exists(storage_path('app/public/' . $terrain->image)))
            <div style="margin-bottom: 10px;">
                <img src="{{ asset('storage/' . $terrain->image) }}"
                    style="width: 100px; height: 100px; object-fit: cover; border-radius: 10px;">
                <br>
                <small>Image actuelle</small>
            </div>
            @elseif($terrain->image)
            <div style="margin-bottom: 10px;">
                <img src="{{ asset('storage/' . $terrain->image) }}"
                    style="width: 100px; height: 100px; object-fit: cover; border-radius: 10px;">
                <br>
                <small>Image actuelle (chemin : {{ $terrain->image }})</small>
            </div>
            @endif

            <input type="file" name="image" id="image" class="form-control" accept="image/*">
            <small>Choisissez une nouvelle image pour la remplacer (laissez vide pour conserver l'actuelle)</small>
        </div>
        <!-- ⬆️⬆️⬆️ FIN SECTION IMAGE ⬆️⬆️⬆️ -->

        <div class="form-group">
            <button type="submit" class="btn btn-primary">Mettre à jour</button>
        </div>
    </form>
</div>
@endsection