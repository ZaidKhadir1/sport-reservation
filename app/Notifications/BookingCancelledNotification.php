<?php

namespace App\Notifications;

use App\Models\Reservation;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;
use Illuminate\Notifications\Messages\MailMessage;
use Carbon\Carbon;

class BookingCancelledNotification extends Notification
{
    use Queueable;

    protected $reservation;

    public function __construct(Reservation $reservation)
    {
        $this->reservation = $reservation;
    }

    public function via($notifiable)
    {
        return ['mail'];
    }

    public function toMail($notifiable)
    {
        $terrain = $this->reservation->terrain;
        $date = Carbon::parse($this->reservation->date)->format('d/m/Y');
        
        return (new MailMessage)
            ->subject('❌ Réservation annulée - SportReserve')
            ->greeting('Bonjour ' . $notifiable->name . '!')
            ->line('Votre réservation a été **annulée**.')
            ->line('')
            ->line('📋 **Détails de la réservation annulée :**')
            ->line('🏟️ **Terrain:** ' . $terrain->name)
            ->line('📅 **Date:** ' . $date)
            ->line('')
            ->line('Vous pouvez faire une nouvelle réservation à tout moment.')
            ->action('Réserver à nouveau', route('terrains.index'))
            ->salutation('L\'équipe SportReserve');
    }

    public function toArray($notifiable)
    {
        return [
            'reservation_id' => $this->reservation->id_reservation,
            'terrain_name' => $this->reservation->terrain->name,
            'message' => 'Votre réservation a été annulée',
        ];
    }
}