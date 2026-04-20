@extends('owner.layouts.owner')

@section('title', 'Ajouter un terrain - Owner')
@section('page-title', 'Ajouter un terrain')

@section('content')
<div style="margin-bottom: 20px;">
    <a href="{{ route('owner.terrains.index') }}" class="btn btn-secondary">← Retour à mes terrains</a>
</div>

<div class="table-container" style="max-width: 600px;">
<form method="POST" action="{{ route('owner.terrains.store') }}" enctype="multipart/form-data">
        @csrf
        <div class="form-group">
            <label for="name">Nom du terrain</label>
            <input type="text" name="name" id="name" class="form-control"
                value="{{ old('name') }}" required>
            @error('name')
            <small style="color: #e74c3c;">{{ $message }}</small>
            @enderror
        </div>

        <div class="form-group">
            <label for="sport_id">Sport</label>
            <select name="sport_id" id="sport_id" class="form-control" required>
                <option value="">Sélectionner un sport</option>
                @foreach($sports as $sport)
                <option value="{{ $sport->id_sport }}" {{ old('sport_id') == $sport->id_sport ? 'selected' : '' }}>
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
                value="{{ old('city') }}" required>
            @error('city')
            <small style="color: #e74c3c;">{{ $message }}</small>
            @enderror
        </div>

        <div class="form-group">
            <label for="address">Adresse complète</label>
            <textarea name="address" id="address" class="form-control" rows="3" required>{{ old('address') }}</textarea>
            @error('address')
            <small style="color: #e74c3c;">{{ $message }}</small>
            @enderror
        </div>

        <div class="form-group">
            <label for="price_per_hour">Prix par heure (DH)</label>
            <input type="number" step="0.01" name="price_per_hour" id="price_per_hour"
                class="form-control" value="{{ old('price_per_hour') }}" required>
            @error('price_per_hour')
            <small style="color: #e74c3c;">{{ $message }}</small>
            @enderror
        </div>
        <div class="form-group">
            <label for="image">Photo du terrain</label>
            <input type="file" name="image" id="image" class="form-control" accept="image/*">
            @error('image')
            <small style="color: #e74c3c;">{{ $message }}</small>
            @enderror
        </div>

        <div class="form-group">
            <button type="submit" class="btn btn-primary">Créer le terrain</button>
        </div>
    </form>
</div>
@endsection