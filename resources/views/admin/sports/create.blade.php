@extends('admin.layouts.admin')

@section('title', 'Ajouter un sport - Admin')
@section('page-title', 'Ajouter un sport')

@section('content')
    <div style="margin-bottom: 20px;">
        <a href="{{ route('admin.sports.index') }}" class="btn btn-secondary">← Retour à la liste</a>
    </div>

    <div class="form-card">
        <form method="POST" action="{{ route('admin.sports.store') }}">
            @csrf

            <div class="form-group">
                <label for="name">Nom du sport</label>
                <input type="text" name="name" id="name" class="form-control" 
                       value="{{ old('name') }}" placeholder="ex: Football, Basketball, Tennis..." required>
                @error('name')
                    <small style="color: #e74c3c;">{{ $message }}</small>
                @enderror
            </div>

            <div class="form-group">
                <button type="submit" class="btn-submit">Créer le sport</button>
            </div>
        </form>
    </div>
@endsection