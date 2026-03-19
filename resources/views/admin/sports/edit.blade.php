@extends('admin.layouts.admin')

@section('title', 'Modifier un sport - Admin')
@section('page-title', 'Modifier un sport')

@section('content')
    <div style="margin-bottom: 20px;">
        <a href="{{ route('admin.sports.index') }}" class="btn btn-secondary">← Retour à la liste</a>
    </div>

    <div class="form-card">
        <form method="POST" action="{{ route('admin.sports.update', $sport->id_sport) }}">
            @csrf
            @method('PUT')

            <div class="form-group">
                <label for="name">Nom du sport</label>
                <input type="text" name="name" id="name" class="form-control" 
                       value="{{ old('name', $sport->name) }}" required>
                @error('name')
                    <small style="color: #e74c3c;">{{ $message }}</small>
                @enderror
            </div>

            <div class="form-group">
                <button type="submit" class="btn-submit">Mettre à jour</button>
            </div>
        </form>
    </div>
@endsection