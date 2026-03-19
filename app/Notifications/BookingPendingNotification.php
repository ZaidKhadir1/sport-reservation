<?php

namespace App\Notifications;

use App\Models\Reservation;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;
use Illuminate\Notifications\Messages\MailMessage;
use Carbon\Carbon;

class BookingPendingNotification extends Notification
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
        $startTime = substr($this->reservation->timeSlot->start_time, 0, 5);
        $endTime = substr($this->reservation->timeSlot->end_time, 0, 5);
        
        return (new MailMessage)
            ->subject('⏳ Réservation en attente - SportReserve')
            ->greeting('Bonjour ' . $notifiable->name . '!')
            ->line('Votre réservation a été créée et est actuellement **en attente de paiement**.')
            ->line('')
            ->line('📋 **Détails de la réservation :**')
            ->line('🏟️ **Terrain:** ' . $terrain->name)
            ->line('📍 **Adresse:** ' . $terrain->address . ', ' . $terrain->city)
            ->line('📅 **Date:** ' . $date)
            ->line('⏰ **Horaire:** ' . $startTime . ' - ' . $endTime)
            ->line('💰 **Prix:** ' . number_format($terrain->price_per_hour, 2) . ' DH')
            ->line('')
            ->line('💳 **Pour finaliser votre réservation :**')
            ->line('Veuillez procéder au paiement pour confirmer votre réservation.')
            ->action('Payer maintenant', route('payment.form', $this->reservation->id_reservation))
            ->line('Merci pour votre confiance !')
            ->salutation('L\'équipe SportReserve');
    }

    public function toArray($notifiable)
    {
        return [
            'reservation_id' => $this->reservation->id_reservation,
            'terrain_name' => $this->reservation->terrain->name,
            'date' => $this->reservation->date,
            'message' => 'Votre réservation est en attente de paiement',
        ];
    }
}