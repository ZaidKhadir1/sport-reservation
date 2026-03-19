<?php

namespace App\Notifications;

use App\Models\Payment;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;
use Illuminate\Notifications\Messages\MailMessage;

class PaymentReceivedNotification extends Notification
{
    use Queueable;

    protected $payment;

    public function __construct(Payment $payment)
    {
        $this->payment = $payment;
    }

    public function via($notifiable)
    {
        return ['mail', 'database'];
    }

    public function toMail($notifiable)
    {
        return (new MailMessage)
            ->subject('💰 Paiement reçu - SportReserve')
            ->greeting('Bonjour ' . $notifiable->name . '!')
            ->line('Nous avons bien reçu votre paiement de **' . number_format($this->payment->amount, 2) . ' DH**.')
            ->line('')
            ->line('📋 **Détails du paiement :**')
            ->line('💰 **Montant:** ' . number_format($this->payment->amount, 2) . ' DH')
            ->line('💳 **Méthode:** ' . ($this->payment->payment_method == 'stripe' ? 'Carte bancaire' : 'PayPal'))
            ->line('📝 **Transaction:** ' . $this->payment->transaction_id)
            ->line('📅 **Date:** ' . $this->payment->created_at->format('d/m/Y H:i'))
            ->line('')
            ->line('Votre réservation est maintenant confirmée.')
            ->action('Voir ma réservation', route('reservations.my'))
            ->line('Merci pour votre confiance !')
            ->salutation('L\'équipe SportReserve');
    }

    public function toArray($notifiable)
    {
        return [
            'payment_id' => $this->payment->id_payment,
            'amount' => $this->payment->amount,
            'message' => 'Paiement reçu de ' . number_format($this->payment->amount, 2) . ' DH',
        ];
    }
}