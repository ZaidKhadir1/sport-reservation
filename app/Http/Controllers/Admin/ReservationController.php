<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Reservation;
use App\Models\Terrain;
use Illuminate\Http\Request;
use Carbon\Carbon;
use App\Notifications\BookingConfirmedNotification;
use App\Notifications\BookingCancelledNotification;
class ReservationController extends Controller
{
    /**
     * Display a listing of reservations.
     */
    public function index(Request $request)
    {
        $query = Reservation::with(['user', 'terrain', 'timeSlot']);

        // Search by user or terrain
        if ($request->has('search') && $request->search != '') {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->whereHas('user', function($userQuery) use ($search) {
                    $userQuery->where('name', 'like', "%{$search}%")
                              ->orWhere('email', 'like', "%{$search}%");
                })->orWhereHas('terrain', function($terrainQuery) use ($search) {
                    $terrainQuery->where('name', 'like', "%{$search}%");
                });
            });
        }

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

        $reservations = $query->latest()->paginate(15);
        
        // Get all terrains for filter dropdown
        $terrains = Terrain::all();

        return view('admin.reservations.index', compact('reservations', 'terrains'));
    }

    /**
     * Display the specified reservation.
     */
    public function show($id)
    {
        $reservation = Reservation::with(['user', 'terrain.sport', 'terrain.owner', 'timeSlot'])
            ->findOrFail($id);

        return view('admin.reservations.show', compact('reservation'));
    }

    /**
     * Update reservation status.
     */
public function updateStatus(Request $request, $id)
{
    $reservation = Reservation::findOrFail($id);

    $request->validate([
        'status' => 'required|in:pending,confirmed,cancelled',
    ]);

    $oldStatus = $reservation->status;
    $reservation->update(['status' => $request->status]);
    
    // Send notification to client based on new status
    if ($request->status === 'confirmed') {
        $reservation->user->notify(new BookingConfirmedNotification($reservation));
        $message = "confirmée. Un email a été envoyé au client.";
    } elseif ($request->status === 'cancelled') {
        $reservation->user->notify(new BookingCancelledNotification($reservation));
        $message = "annulée. Un email a été envoyé au client.";
    } else {
        $message = "remise en attente.";
    }

    return redirect()->route('admin.reservations.index')
        ->with('success', "Réservation #{$reservation->id_reservation} {$message}");
}

    /**
     * Remove the specified reservation.
     */
    public function destroy($id)
    {
        $reservation = Reservation::findOrFail($id);
        
        $reservation->delete();

        return redirect()->route('admin.reservations.index')
            ->with('success', 'Réservation supprimée avec succès.');
    }

    /**
     * Export reservations report.
     */
    public function export(Request $request)
    {
        $query = Reservation::with(['user', 'terrain', 'timeSlot']);

        // Apply filters
        if ($request->has('from_date') && $request->from_date != '') {
            $query->where('date', '>=', $request->from_date);
        }
        
        if ($request->has('to_date') && $request->to_date != '') {
            $query->where('date', '<=', $request->to_date);
        }

        if ($request->has('status') && $request->status != '') {
            $query->where('status', $request->status);
        }

        $reservations = $query->get();

        // Generate CSV
        $filename = 'reservations_' . Carbon::now()->format('Y-m-d_His') . '.csv';
        $handle = fopen('php://temp', 'w+');
        
        // Add headers
        fputcsv($handle, ['ID', 'Client', 'Email', 'Terrain', 'Date', 'Horaire', 'Statut', 'Prix', 'Réservé le']);
        
        // Add data
        foreach ($reservations as $res) {
            fputcsv($handle, [
                $res->id_reservation,
                $res->user->name,
                $res->user->email,
                $res->terrain->name,
                Carbon::parse($res->date)->format('d/m/Y'),
                substr($res->timeSlot->start_time, 0, 5) . ' - ' . substr($res->timeSlot->end_time, 0, 5),
                $res->status == 'pending' ? 'En attente' : ($res->status == 'confirmed' ? 'Confirmée' : 'Annulée'),
                number_format($res->terrain->price_per_hour, 2) . ' DH',
                $res->created_at->format('d/m/Y H:i'),
            ]);
        }
        
        rewind($handle);
        $content = stream_get_contents($handle);
        fclose($handle);

        return response($content)
            ->header('Content-Type', 'text/csv')
            ->header('Content-Disposition', 'attachment; filename="' . $filename . '"');
    }
}