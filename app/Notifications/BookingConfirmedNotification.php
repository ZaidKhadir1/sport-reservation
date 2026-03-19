<?php

namespace App\Notifications;

use App\Models\Reservation;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;
use Illuminate\Notifications\Messages\MailMessage;
use Carbon\Carbon;

class BookingConfirmedNotification extends Notification
{
    use Queueable;

    protected $reservation;

    public function __construct(Reservation $reservation)
    {
        $this->reservation = $reservation;
    }

    public function via($notifiable)
    {
        return ['mail', 'database'];
    }

    public function toMail($notifiable)
    {
        $terrain = $this->reservation->terrain;
        $date = Carbon::parse($this->reservation->date)->format('d/m/Y');
        $startTime = substr($this->reservation->timeSlot->start_time, 0, 5);
        $endTime = substr($this->reservation->timeSlot->end_time, 0, 5);
        
        return (new MailMessage)
            ->subject('✅ Réservation confirmée - SportReserve')
            ->greeting('Bonjour ' . $notifiable->name . '!')
            ->line('Votre réservation a été **confirmée** avec succès.')
            ->line('')
            ->line('📋 **Détails de la réservation :**')
            ->line('🏟️ **Terrain:** ' . $terrain->name)
            ->line('📍 **Adresse:** ' . $terrain->address . ', ' . $terrain->city)
            ->line('📅 **Date:** ' . $date)
            ->line('⏰ **Horaire:** ' . $startTime . ' - ' . $endTime)
            ->line('💰 **Prix:** ' . number_format($terrain->price_per_hour, 2) . ' DH')
            ->line('')
            ->line('📌 **Instructions:**')
            ->line('• Veuillez arriver 10 minutes avant l\'heure prévue')
            ->line('• Présentez cette confirmation à votre arrivée')
            ->line('• En cas d\'annulation, veuillez le faire au moins 24h à l\'avance')
            ->action('Voir ma réservation', route('reservations.my'))
            ->line('Merci de votre confiance !')
            ->salutation('L\'équipe SportReserve');
    }

    public function toArray($notifiable)
    {
        return [
            'reservation_id' => $this->reservation->id_reservation,
            'terrain_name' => $this->reservation->terrain->name,
            'date' => $this->reservation->date,
            'message' => 'Votre réservation a été confirmée',
        ];
    }
}