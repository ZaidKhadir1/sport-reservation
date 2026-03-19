<?php

namespace App\Http\Controllers\Owner;

use App\Http\Controllers\Controller;
use App\Models\Reservation;
use App\Models\Terrain;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;
use App\Notifications\BookingConfirmedNotification;
use App\Notifications\BookingCancelledNotification;

class BookingController extends Controller
{
    public function index(Request $request)
    {
        $ownerId = Auth::id();
        $terrainIds = Terrain::where('owner_id', $ownerId)->pluck('id_terrain')->toArray();

        $query = Reservation::with(['user', 'terrain', 'timeSlot'])
            ->whereIn('terrain_id', $terrainIds);

        // Filter by status
        if ($request->has('status') && $request->status != '') {
            $query->where('status', $request->status);
        }

        // Filter by date range
        if ($request->has('from_date') && $request->from_date != '') {
            $query->where('date', '>=', $request->from_date);
        }

        if ($request->has('to_date') && $request->to_date != '') {
            $query->where('date', '<=', $request->to_date);
        }

        // Filter by terrain
        if ($request->has('terrain_id') && $request->terrain_id != '') {
            $query->where('terrain_id', $request->terrain_id);
        }

        $bookings = $query->orderBy('date', 'desc')->paginate(15);

        $terrains = Terrain::where('owner_id', $ownerId)->get();

        return view('owner.bookings.index', compact('bookings', 'terrains'));
    }

    public function show($id)
    {
        $ownerId = Auth::id();
        $terrainIds = Terrain::where('owner_id', $ownerId)->pluck('id_terrain')->toArray();

        $booking = Reservation::with(['user', 'terrain.sport', 'timeSlot'])
            ->whereIn('terrain_id', $terrainIds)
            ->findOrFail($id);

        return view('owner.bookings.show', compact('booking'));
    }

    /**
     * Update booking status (confirm, cancel, etc.)
     */
    public function updateStatus(Request $request, $id)
    {
        $ownerId = Auth::id();
        $terrainIds = Terrain::where('owner_id', $ownerId)->pluck('id_terrain')->toArray();

        $booking = Reservation::whereIn('terrain_id', $terrainIds)->findOrFail($id);

        $request->validate([
            'status' => 'required|in:pending,confirmed,cancelled',
        ]);

        $oldStatus = $booking->status;
        $booking->update(['status' => $request->status]);

        $statusMessages = [
            'pending' => 'en attente',
            'confirmed' => 'confirmée',
            'cancelled' => 'annulée'
        ];

        return redirect()->route('owner.bookings.index')
            ->with('success', "Réservation #{$booking->id_reservation} changée de '" .
                $statusMessages[$oldStatus] . "' à '" . $statusMessages[$request->status] . "'.");
    }

    /**
     * Quick confirm booking
     */
    public function confirm($id)
    {
        $ownerId = Auth::id();
        $terrainIds = Terrain::where('owner_id', $ownerId)->pluck('id_terrain')->toArray();

        $booking = Reservation::whereIn('terrain_id', $terrainIds)->findOrFail($id);

        if ($booking->status === 'confirmed') {
            return back()->with('error', 'Cette réservation est déjà confirmée.');
        }

        $booking->update(['status' => 'confirmed']);

        // Send notification to client
        $booking->user->notify(new BookingConfirmedNotification($booking));

        return redirect()->route('owner.bookings.index')
            ->with('success', "Réservation #{$booking->id_reservation} confirmée. Un email a été envoyé au client.");
    }

    /**
     * Quick cancel booking
     */
    public function cancel($id)
    {
        $ownerId = Auth::id();
        $terrainIds = Terrain::where('owner_id', $ownerId)->pluck('id_terrain')->toArray();

        $booking = Reservation::whereIn('terrain_id', $terrainIds)->findOrFail($id);

        if ($booking->status === 'cancelled') {
            return back()->with('error', 'Cette réservation est déjà annulée.');
        }

        $booking->update(['status' => 'cancelled']);

        // Send notification to client
        $booking->user->notify(new BookingCancelledNotification($booking));

        return redirect()->route('owner.bookings.index')
            ->with('success', "Réservation #{$booking->id_reservation} annulée. Un email a été envoyé au client.");
    }

    /**
     * Mark as pending
     */
    public function markPending($id)
    {
        $ownerId = Auth::id();
        $terrainIds = Terrain::where('owner_id', $ownerId)->pluck('id_terrain')->toArray();

        $booking = Reservation::whereIn('terrain_id', $terrainIds)->findOrFail($id);

        $booking->update(['status' => 'pending']);

        return redirect()->route('owner.bookings.index')
            ->with('success', "Réservation #{$booking->id_reservation} remise en attente.");
    }
}
