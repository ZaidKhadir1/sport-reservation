<?php

namespace App\Http\Controllers;  // Notice: NO 'Admin' in namespace

use App\Models\Reservation;
use App\Models\Terrain;
use App\Models\TimeSlot;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;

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

        // Check if the slot is already booked for this date
        $existingReservation = Reservation::where('terrain_id', $request->terrain_id)
            ->where('date', $request->date)
            ->where('slot_id', $request->slot_id)
            ->whereIn('status', ['pending', 'confirmed'])
            ->first();

        if ($existingReservation) {
            return back()->with('error', 'Ce créneau est déjà réservé. Veuillez choisir un autre créneau.');
        }


        // Create the reservation
        $reservation = Reservation::create([
            'user_id' => Auth::id(),
            'terrain_id' => $request->terrain_id,
            'slot_id' => $request->slot_id,
            'date' => $request->date,
            'status' => 'pending', // Changed from 'confirmed' to 'pending'
            'payment_status' => 'pending',
        ]);

        // Redirect to payment page instead of directly to my reservations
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
        $reservation = Reservation::with(['terrain.sport', 'timeSlot'])
            ->where('user_id', Auth::id())
            ->findOrFail($id);

        return view('reservations.show', compact('reservation'));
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
