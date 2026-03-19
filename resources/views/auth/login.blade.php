@extends('layouts.app')

@section('title', 'Connexion - SportReserve')

@section('content')
<div style="max-width: 400px; margin: 50px auto;">
    <div class="card" style="padding: 30px;">
        <h2 style="text-align: center; margin-bottom: 30px;">Connexion</h2>
        
        @if($errors->any())
            <div class="alert alert-error">
                {{ $errors->first() }}
            </div>
        @endif

        @if(session('success'))
            <div class="alert alert-success">
                {{ session('success') }}
            </div>
        @endif

        <form method="POST" action="{{ route('login.attempt') }}">
            @csrf
            
            <div class="form-group">
                <label for="email">Email</label>
                <input type="email" name="email" id="email" class="form-control" value="{{ old('email') }}" required autofocus>
            </div>

            <div class="form-group">
                <label for="password">Mot de passe</label>
                <input type="password" name="password" id="password" class="form-control" required>
            </div>

            <div class="form-group">
                <button type="submit" class="btn btn-primary" style="width: 100%;">Se connecter</button>
            </div>

            <p style="text-align: center; margin-top: 20px;">
                Pas encore de compte ? 
                <a href="{{ route('register') }}">S'inscrire</a>
            </p>
        </form>
    </div>
</div>
@endsection