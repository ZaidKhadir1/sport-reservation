@extends('layouts.app')

@section('title', 'Inscription - SportReserve')

@section('content')
<div style="max-width: 500px; margin: 50px auto;">
    <div class="card" style="padding: 30px;">
        <h2 style="text-align: center; margin-bottom: 30px;">Inscription</h2>
        
        @if($errors->any())
            <div class="alert alert-error">
                <ul style="margin-bottom: 0;">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form method="POST" action="{{ route('register.attempt') }}">
            @csrf
            
            <div class="form-group">
                <label for="name">Nom complet</label>
                <input type="text" name="name" id="name" class="form-control" value="{{ old('name') }}" required autofocus>
            </div>

            <div class="form-group">
                <label for="email">Email</label>
                <input type="email" name="email" id="email" class="form-control" value="{{ old('email') }}" required>
            </div>

            <div class="form-group">
                <label for="phone">Téléphone (optionnel)</label>
                <input type="text" name="phone" id="phone" class="form-control" value="{{ old('phone') }}">
            </div>

            <div class="form-group">
                <label for="password">Mot de passe</label>
                <input type="password" name="password" id="password" class="form-control" required>
                <small style="color: #666;">Minimum 8 caractères</small>
            </div>

            <div class="form-group">
                <label for="password_confirmation">Confirmer le mot de passe</label>
                <input type="password" name="password_confirmation" id="password_confirmation" class="form-control" required>
            </div>

            <div class="form-group">
                <button type="submit" class="btn btn-primary" style="width: 100%;">S'inscrire</button>
            </div>

            <p style="text-align: center; margin-top: 20px;">
                Déjà inscrit ? 
                <a href="{{ route('login') }}">Se connecter</a>
            </p>
        </form>
    </div>
</div>
@endsection