<?php

namespace App\Http\Controllers\Owner;

use App\Http\Controllers\Controller;
use App\Models\Terrain;
use App\Models\Reservation;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;

class OwnerController extends Controller
{
    public function dashboard()
    {
        $ownerId = Auth::id();
        
        // Get owner's terrains
        $terrains = Terrain::where('owner_id', $ownerId)->get();
        $terrainIds = $terrains->pluck('id_terrain')->toArray();
        
        // Stats
        $totalTerrains = count($terrains);
        $totalBookings = Reservation::whereIn('terrain_id', $terrainIds)->count();
        
        // UPCOMING BOOKINGS - FIX THIS
        $upcomingBookings = Reservation::with(['terrain', 'user', 'timeSlot'])
            ->whereIn('terrain_id', $terrainIds)
            ->where('date', '>=', Carbon::today())
            ->whereIn('status', ['confirmed', 'pending']) // Show both confirmed and pending
            ->orderBy('date')
            ->orderBy('slot_id')
            ->take(10)
            ->get();
        
        // Recent bookings (last 5)
        $recentBookings = Reservation::with(['terrain', 'user', 'timeSlot'])
            ->whereIn('terrain_id', $terrainIds)
            ->orderBy('created_at', 'desc')
            ->take(5)
            ->get();
        
        // Revenue
        $totalRevenue = Reservation::whereIn('terrain_id', $terrainIds)
            ->where('status', 'confirmed')
            ->join('terrains', 'reservations.terrain_id', '=', 'terrains.id_terrain')
            ->sum('terrains.price_per_hour');
        
        // Bookings by status
        $confirmedBookings = Reservation::whereIn('terrain_id', $terrainIds)->where('status', 'confirmed')->count();
        $pendingBookings = Reservation::whereIn('terrain_id', $terrainIds)->where('status', 'pending')->count();
        $cancelledBookings = Reservation::whereIn('terrain_id', $terrainIds)->where('status', 'cancelled')->count();
        
        return view('owner.dashboard', compact(
            'terrains',
            'totalTerrains',
            'totalBookings',
            'upcomingBookings',
            'recentBookings',
            'totalRevenue',
            'confirmedBookings',
            'pendingBookings',
            'cancelledBookings'
        ));
    }
}