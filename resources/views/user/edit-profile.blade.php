@extends('layouts.app')

@section('title', 'Modifier le profil - SportReserve')

@section('content')
    <div style="max-width: 600px; margin: 0 auto;">
        <div style="margin-bottom: 30px;">
            <a href="{{ route('user.dashboard') }}" class="btn btn-secondary">← Retour au tableau de bord</a>
        </div>

        <div class="card" style="padding: 30px;">
            <h1 style="font-size: 2rem; margin-bottom: 30px;">Modifier le profil</h1>

            @if($errors->any())
                <div class="alert alert-error">
                    <ul style="margin-bottom: 0;">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form method="POST" action="{{ route('user.update-profile') }}">
                @csrf
                @method('PUT')

                <div class="form-group">
                    <label for="name">Nom complet</label>
                    <input type="text" name="name" id="name" class="form-control" 
                           value="{{ old('name', $user->name) }}" required>
                </div>

                <div class="form-group">
                    <label for="email">Email</label>
                    <input type="email" name="email" id="email" class="form-control" 
                           value="{{ old('email', $user->email) }}" required>
                </div>

                <div class="form-group">
                    <label for="phone">Téléphone</label>
                    <input type="text" name="phone" id="phone" class="form-control" 
                           value="{{ old('phone', $user->phone) }}">
                </div>

                <div class="form-group">
                    <button type="submit" class="btn btn-primary" style="width: 100%;">
                        Mettre à jour le profil
                    </button>
                </div>
            </form>
        </div>
    </div>
@endsection