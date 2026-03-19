@extends('admin.layouts.admin')

@section('title', 'Ajouter un utilisateur - Admin')
@section('page-title', 'Ajouter un utilisateur')

@section('content')
    <div style="margin-bottom: 20px;">
        <a href="{{ route('admin.users.index') }}" class="btn btn-secondary">← Retour à la liste</a>
    </div>

    <div class="form-card">
        <form method="POST" action="{{ route('admin.users.store') }}">
            @csrf

            <div class="form-group">
                <label for="name">Nom complet</label>
                <input type="text" name="name" id="name" class="form-control" 
                       value="{{ old('name') }}" required>
                @error('name')
                    <small style="color: #e74c3c;">{{ $message }}</small>
                @enderror
            </div>

            <div class="form-group">
                <label for="email">Email</label>
                <input type="email" name="email" id="email" class="form-control" 
                       value="{{ old('email') }}" required>
                @error('email')
                    <small style="color: #e74c3c;">{{ $message }}</small>
                @enderror
            </div>

            <div class="form-group">
                <label for="phone">Téléphone</label>
                <input type="text" name="phone" id="phone" class="form-control" 
                       value="{{ old('phone') }}">
            </div>

            <div class="form-group">
                <label for="password">Mot de passe</label>
                <input type="password" name="password" id="password" class="form-control" required>
                @error('password')
                    <small style="color: #e74c3c;">{{ $message }}</small>
                @enderror
            </div>

            <div class="form-group">
                <label for="password_confirmation">Confirmer le mot de passe</label>
                <input type="password" name="password_confirmation" id="password_confirmation" class="form-control" required>
            </div>

            <div class="form-group">
                <label for="role">Rôle</label>
                <select name="role" id="role" class="form-control" required>
                    <option value="client" {{ old('role') == 'client' ? 'selected' : '' }}>Client</option>
                    <option value="owner" {{ old('role') == 'owner' ? 'selected' : '' }}>Propriétaire</option>
                    <option value="admin" {{ old('role') == 'admin' ? 'selected' : '' }}>Administrateur</option>
                </select>
            </div>

            <div class="form-group">
                <button type="submit" class="btn-submit">Créer l'utilisateur</button>
            </div>
        </form>
    </div>
@endsection