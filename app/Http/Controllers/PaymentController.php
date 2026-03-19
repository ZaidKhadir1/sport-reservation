<?php

namespace App\Http\Controllers;

use App\Models\Reservation;
use App\Models\Terrain;
use App\Models\TimeSlot;
use App\Models\Payment;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Stripe\Stripe;
use Stripe\Checkout\Session as StripeSession;
use Carbon\Carbon;

class PaymentController extends Controller
{
    /**
     * Show payment page for a reservation
     */
    public function showPaymentForm($reservationId)
    {
        $reservation = Reservation::with(['terrain', 'timeSlot'])
            ->where('user_id', Auth::id())
            ->findOrFail($reservationId);
        
        // Check if already paid
        if ($reservation->status === 'paid') {
            return redirect()->route('reservations.my')
                ->with('error', 'Cette réservation a déjà été payée.');
        }
        
        return view('payment.form', compact('reservation'));
    }

    /**
     * Process Stripe payment
     */
    public function processStripe(Request $request, $reservationId)
    {
        $reservation = Reservation::with('terrain')
            ->where('user_id', Auth::id())
            ->findOrFail($reservationId);
        
        // Set Stripe API key
        Stripe::setApiKey(env('STRIPE_SECRET_KEY'));
        
        try {
            // Create Stripe Checkout Session
            $session = StripeSession::create([
                'payment_method_types' => ['card'],
                'line_items' => [[
                    'price_data' => [
                        'currency' => 'mad',
                        'product_data' => [
                            'name' => $reservation->terrain->name,
                            'description' => 'Réservation du ' . Carbon::parse($reservation->date)->format('d/m/Y') . 
                                           ' de ' . substr($reservation->timeSlot->start_time, 0, 5) . 
                                           ' à ' . substr($reservation->timeSlot->end_time, 0, 5),
                        ],
                        'unit_amount' => $reservation->terrain->price_per_hour * 100, // Stripe uses cents
                    ],
                    'quantity' => 1,
                ]],
                'mode' => 'payment',
                'success_url' => route('payment.success', ['reservationId' => $reservation->id_reservation]) . '?session_id={CHECKOUT_SESSION_ID}',
                'cancel_url' => route('payment.cancel', $reservation->id_reservation),
                'client_reference_id' => $reservation->id_reservation,
                'metadata' => [
                    'user_id' => Auth::id(),
                    'reservation_id' => $reservation->id_reservation,
                ],
            ]);
            
            // Store session ID temporarily (you might want to save in database)
            session(['stripe_session_id' => $session->id]);
            
            return redirect($session->url);
            
        } catch (\Exception $e) {
            return back()->with('error', 'Erreur de paiement: ' . $e->getMessage());
        }
    }

    /**
     * Handle successful payment
     */
    public function paymentSuccess(Request $request, $reservationId)
    {
        $reservation = Reservation::where('user_id', Auth::id())
            ->findOrFail($reservationId);
        
        Stripe::setApiKey(env('STRIPE_SECRET_KEY'));
        
        try {
            $sessionId = $request->get('session_id') ?? session('stripe_session_id');
            $session = StripeSession::retrieve($sessionId);
            
            if ($session->payment_status === 'paid') {
                // Update reservation status
                $reservation->update([
                    'status' => 'confirmed',
                    'payment_status' => 'paid'
                ]);
                
                // Create payment record
                Payment::create([
                    'user_id' => Auth::id(),
                    'reservation_id' => $reservation->id_reservation,
                    'transaction_id' => $session->payment_intent,
                    'amount' => $reservation->terrain->price_per_hour,
                    'currency' => 'MAD',
                    'payment_method' => 'stripe',
                    'status' => 'completed',
                    'payment_details' => json_encode($session)
                ]);
                
                return redirect()->route('reservations.my')
                    ->with('success', 'Paiement réussi ! Votre réservation est confirmée.');
            }
            
        } catch (\Exception $e) {
            return redirect()->route('payment.form', $reservationId)
                ->with('error', 'Erreur lors de la vérification du paiement.');
        }
    }

    /**
     * Handle payment cancellation
     */
    public function paymentCancel($reservationId)
    {
        return redirect()->route('payment.form', $reservationId)
            ->with('error', 'Paiement annulé. Vous pouvez réessayer.');
    }

    /**
     * Process PayPal payment (simplified - you'd need PayPal SDK)
     */
    public function processPayPal(Request $request, $reservationId)
    {
        $reservation = Reservation::with('terrain')
            ->where('user_id', Auth::id())
            ->findOrFail($reservationId);
        
        // For PayPal, you'd integrate PayPal PHP SDK here
        // This is a simplified redirect example
        
        $paypalData = [
            'business' => env('PAYPAL_EMAIL'),
            'cmd' => '_xclick',
            'item_name' => $reservation->terrain->name,
            'item_number' => $reservation->id_reservation,
            'amount' => $reservation->terrain->price_per_hour,
            'currency_code' => 'MAD',
            'return' => route('payment.success', $reservationId),
            'cancel_return' => route('payment.cancel', $reservationId),
            'notify_url' => route('payment.webhook.paypal'),
        ];
        
        $paypalUrl = 'https://www.sandbox.paypal.com/cgi-bin/webscr?' . http_build_query($paypalData);
        
        return redirect($paypalUrl);
    }

    /**
     * Handle PayPal webhook (IPN)
     */
    public function handlePayPalWebhook(Request $request)
    {
        // Verify IPN with PayPal
        // Update payment status
        // This requires more complex implementation
    }
}