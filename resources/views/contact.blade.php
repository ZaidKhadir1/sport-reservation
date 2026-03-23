@extends('layouts.app')

@section('title', 'Contact - SportReserve')

@section('content')
<div style="max-width: 800px; margin: 0 auto;">
    <div style="text-align: center; margin-bottom: 40px;">
        <h1 style="font-size: 2.5rem; margin-bottom: 10px;">Contactez-nous</h1>
        <p style="color: #666;">Une question ? Un problème ? Nous sommes là pour vous aider !</p>
    </div>

    <div style="display: grid; grid-template-columns: 1fr 1.5fr; gap: 40px;">
        <!-- Left Column - Info -->
        <div>
            <div class="card" style="padding: 30px;">
                <h3 style="margin-bottom: 20px;">Informations de contact</h3>
                
                <div style="margin-bottom: 25px;">
                    <div style="display: flex; align-items: center; gap: 15px; margin-bottom: 15px;">
                        <div style="background: #f0f0f0; width: 45px; height: 45px; border-radius: 50%; display: flex; align-items: center; justify-content: center;">
                            <i class="fas fa-map-marker-alt" style="color: #667eea; font-size: 1.2rem;"></i>
                        </div>
                        <div>
                            <strong>Adresse</strong><br>
                            <small style="color: #666;">123 Avenue Mohammed V, Casablanca, Maroc</small>
                        </div>
                    </div>
                    
                    <div style="display: flex; align-items: center; gap: 15px; margin-bottom: 15px;">
                        <div style="background: #f0f0f0; width: 45px; height: 45px; border-radius: 50%; display: flex; align-items: center; justify-content: center;">
                            <i class="fas fa-envelope" style="color: #667eea; font-size: 1.2rem;"></i>
                        </div>
                        <div>
                            <strong>Email</strong><br>
                            <small style="color: #666;">support@sportreserve.com</small>
                        </div>
                    </div>
                    
                    <div style="display: flex; align-items: center; gap: 15px; margin-bottom: 15px;">
                        <div style="background: #f0f0f0; width: 45px; height: 45px; border-radius: 50%; display: flex; align-items: center; justify-content: center;">
                            <i class="fas fa-phone-alt" style="color: #667eea; font-size: 1.2rem;"></i>
                        </div>
                        <div>
                            <strong>Téléphone</strong><br>
                            <small style="color: #666;">+212 5 22 12 34 56</small>
                        </div>
                    </div>
                    
                    <div style="display: flex; align-items: center; gap: 15px;">
                        <div style="background: #f0f0f0; width: 45px; height: 45px; border-radius: 50%; display: flex; align-items: center; justify-content: center;">
                            <i class="fas fa-clock" style="color: #667eea; font-size: 1.2rem;"></i>
                        </div>
                        <div>
                            <strong>Horaires</strong><br>
                            <small style="color: #666;">Lun - Ven: 9h00 - 18h00</small>
                        </div>
                    </div>
                </div>
                
                <div style="border-top: 1px solid #eee; padding-top: 20px;">
                    <h4 style="margin-bottom: 10px;">Suivez-nous</h4>
                    <div style="display: flex; gap: 20px;">
                        <a href="#" style="color: #667eea; text-decoration: none; display: flex; align-items: center; gap: 8px;">
                            <i class="fab fa-facebook-f"></i> Facebook
                        </a>
                        <a href="#" style="color: #667eea; text-decoration: none; display: flex; align-items: center; gap: 8px;">
                            <i class="fab fa-twitter"></i> Twitter
                        </a>
                        <a href="#" style="color: #667eea; text-decoration: none; display: flex; align-items: center; gap: 8px;">
                            <i class="fab fa-instagram"></i> Instagram
                        </a>
                    </div>
                </div>
            </div>
        </div>

        <!-- Right Column - Contact Form -->
        <div>
            <div class="card" style="padding: 30px;">
                <h3 style="margin-bottom: 20px;">Envoyez-nous un message</h3>
                
                @if(session('success'))
                    <div class="alert alert-success" style="margin-bottom: 20px;">
                        <i class="fas fa-check-circle"></i> {{ session('success') }}
                    </div>
                @endif

                @if($errors->any())
                    <div class="alert alert-error" style="margin-bottom: 20px;">
                        <ul style="margin-bottom: 0;">
                            @foreach($errors->all() as $error)
                                <li><i class="fas fa-exclamation-circle"></i> {{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <form method="POST" action="{{ route('contact.send') }}">
                    @csrf
                    
                    <div class="form-group">
                        <label for="name"><i class="fas fa-user"></i> Nom complet *</label>
                        <input type="text" name="name" id="name" class="form-control" 
                               value="{{ old('name') }}" placeholder="Votre nom et prénom" required>
                    </div>
                    
                    <div class="form-group">
                        <label for="email"><i class="fas fa-envelope"></i> Email *</label>
                        <input type="email" name="email" id="email" class="form-control" 
                               value="{{ old('email') }}" placeholder="votre@email.com" required>
                    </div>
                    
                    <div class="form-group">
                        <label for="subject"><i class="fas fa-tag"></i> Sujet *</label>
                        <input type="text" name="subject" id="subject" class="form-control" 
                               value="{{ old('subject') }}" placeholder="Sujet de votre message" required>
                    </div>
                    
                    <div class="form-group">
                        <label for="message"><i class="fas fa-comment"></i> Message *</label>
                        <textarea name="message" id="message" class="form-control" rows="5" 
                                  placeholder="Décrivez votre demande..." required>{{ old('message') }}</textarea>
                        <small style="color: #666;"><i class="fas fa-info-circle"></i> Minimum 10 caractères</small>
                    </div>
                    
                    <button type="submit" class="btn btn-primary" style="width: 100%;">
                        <i class="fas fa-paper-plane"></i> Envoyer le message
                    </button>
                </form>
            </div>
        </div>
    </div>

    <!-- FAQ Section -->
    <div class="card" style="margin-top: 40px; padding: 30px;">
        <h3 style="text-align: center; margin-bottom: 30px;">
            <i class="fas fa-question-circle"></i> Questions fréquentes
        </h3>
        
        <div style="display: grid; gap: 20px;">
            <div>
                <h4><i class="fas fa-calendar-check" style="color: #667eea;"></i> Comment puis-je réserver un terrain ?</h4>
                <p style="color: #666;">Connectez-vous à votre compte, recherchez un terrain, choisissez une date et un créneau, puis procédez au paiement.</p>
            </div>
            
            <div>
                <h4><i class="fas fa-times-circle" style="color: #667eea;"></i> Comment annuler une réservation ?</h4>
                <p style="color: #666;">Rendez-vous dans "Mes réservations", trouvez la réservation concernée et cliquez sur "Annuler".</p>
            </div>
            
            <div>
                <h4><i class="fas fa-headset" style="color: #667eea;"></i> Que faire en cas de problème avec une réservation ?</h4>
                <p style="color: #666;">Contactez-nous via ce formulaire ou par email à support@sportreserve.com.</p>
            </div>
        </div>
    </div>
</div>
@endsection