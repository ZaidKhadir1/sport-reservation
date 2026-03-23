<?php

namespace App\Http\Controllers;  // Notice: NO 'Admin' in namespace

use App\Models\Reservation;
use App\Models\Terrain;
use App\Models\TimeSlot;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;
use App\Notifications\BookingPendingNotification;
use App\Notifications\BookingConfirmedNotification;
use App\Notifications\BookingCancelledNotification;
use Illuminate\Support\Facades\DB;

class ReservationController extends Controller  // Regular controller
{
    public function store(Request $request)
    {
        // Validate the request
        $request->validate([
            'terrain_id' => 'required|exists:terrains,id_terrain',
            'date' => 'required|date|after_or_equal:today',
            'slot_id' => 'required|exists:time_slots,id_slot',
        ]);

        // Check if user is logged in
        if (!Auth::check()) {
            return redirect()->route('login')->with('error', 'Vous devez être connecté pour réserver.');
        }

        // Check if there's a pending or confirmed reservation
        $activeReservation = Reservation::where('terrain_id', $request->terrain_id)
            ->where('date', $request->date)
            ->where('slot_id', $request->slot_id)
            ->whereIn('status', ['pending', 'confirmed'])
            ->first();

        if ($activeReservation) {
            return back()->with('error', 'Ce créneau est déjà réservé. Veuillez choisir un autre créneau.');
        }

        // If there's a cancelled reservation, DELETE IT to free the slot
        Reservation::where('terrain_id', $request->terrain_id)
            ->where('date', $request->date)
            ->where('slot_id', $request->slot_id)
            ->where('status', 'cancelled')
            ->delete();

        // Create the new reservation
        $reservation = Reservation::create([
            'user_id' => Auth::id(),
            'terrain_id' => $request->terrain_id,
            'slot_id' => $request->slot_id,
            'date' => $request->date,
            'status' => 'pending',
            'payment_status' => 'pending',
        ]);

        // Send pending notification email
        Auth::user()->notify(new BookingPendingNotification($reservation));

        return redirect()->route('payment.form', $reservation->id_reservation)
            ->with('success', 'Réservation créée. Veuillez procéder au paiement.');
    }

    public function myReservations()
    {
        $reservations = Reservation::with(['terrain.sport', 'timeSlot'])
            ->where('user_id', Auth::id())
            ->orderBy('date', 'desc')
            ->paginate(10);

        return view('reservations.my', compact('reservations'));
    }

    public function show($id)
    {
        $reservation = Reservation::with(['terrain.sport', 'timeSlot', 'terrain.reviews'])
            ->where('user_id', Auth::id())
            ->findOrFail($id);

        // Get reviews count for the terrain
        $reviewsCount = $reservation->terrain->reviews()->count();
        $avgRating = $reservation->terrain->reviews()->avg('rating');

        return view('reservations.show', compact('reservation', 'reviewsCount', 'avgRating'));
    }

    public function cancel($id)
    {
        $reservation = Reservation::where('id_reservation', $id)
            ->where('user_id', Auth::id())
            ->firstOrFail();

        $reservationDate = Carbon::parse($reservation->date);
        if ($reservationDate->isPast()) {
            return back()->with('error', 'Impossible d\'annuler une réservation passée.');
        }

        $reservation->update(['status' => 'cancelled']);

        // Send cancellation notification email
        Auth::user()->notify(new BookingCancelledNotification($reservation));

        return back()->with('success', 'Réservation annulée avec succès.');
    }

    public function checkAvailability(Request $request)
    {
        $request->validate([
            'terrain_id' => 'required|exists:terrains,id_terrain',
            'date' => 'required|date',
        ]);

        $bookedSlots = Reservation::where('terrain_id', $request->terrain_id)
            ->where('date', $request->date)
            ->whereIn('status', ['pending', 'confirmed'])
            ->pluck('slot_id')
            ->toArray();

        $allSlots = TimeSlot::where('terrain_id', $request->terrain_id)
            ->get()
            ->map(function ($slot) use ($bookedSlots) {
                return [
                    'id' => $slot->id_slot,
                    'time' => substr($slot->start_time, 0, 5) . ' - ' . substr($slot->end_time, 0, 5),
                    'available' => !in_array($slot->id_slot, $bookedSlots)
                ];
            });

        return response()->json($allSlots);
    }
}
