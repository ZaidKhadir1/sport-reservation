@extends('layouts.app')

@section('title', 'Changer le mot de passe - SportReserve')

@section('content')
    <div style="max-width: 600px; margin: 0 auto;">
        <div style="margin-bottom: 30px;">
            <a href="{{ route('user.dashboard') }}" class="btn btn-secondary">← Retour au tableau de bord</a>
        </div>

        <div class="card" style="padding: 30px;">
            <h1 style="font-size: 2rem; margin-bottom: 30px;">Changer le mot de passe</h1>

            @if($errors->any())
                <div class="alert alert-error">
                    <ul style="margin-bottom: 0;">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form method="POST" action="{{ route('user.update-password') }}">
                @csrf
                @method('PUT')

                <div class="form-group">
                    <label for="current_password">Mot de passe actuel</label>
                    <input type="password" name="current_password" id="current_password" 
                           class="form-control" required>
                </div>

                <div class="form-group">
                    <label for="new_password">Nouveau mot de passe</label>
                    <input type="password" name="new_password" id="new_password" 
                           class="form-control" required>
                    <small style="color: #666;">Minimum 8 caractères</small>
                </div>

                <div class="form-group">
                    <label for="new_password_confirmation">Confirmer le nouveau mot de passe</label>
                    <input type="password" name="new_password_confirmation" id="new_password_confirmation" 
                           class="form-control" required>
                </div>

                <div class="form-group">
                    <button type="submit" class="btn btn-primary" style="width: 100%;">
                        Changer le mot de passe
                    </button>
                </div>
            </form>
        </div>
    </div>
@endsection