<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Terrain;
use App\Models\Reservation;
use App\Models\Sport;
use App\Models\Review;
use Illuminate\Http\Request;
use Carbon\Carbon;

class AdminController extends Controller
{
public function dashboard()
{
    // Get counts
    $totalUsers = User::count();
    $totalTerrains = Terrain::count();
    $totalReservations = Reservation::count();
    $totalSports = Sport::count();
    $totalReviews = Review::count();

    // Get recent users
    $recentUsers = User::latest()->take(5)->get();

    // Get recent reservations
    $recentReservations = Reservation::with(['user', 'terrain'])
        ->latest()
        ->take(5)
        ->get();

    // Get bookings by status
    $confirmedBookings = Reservation::where('status', 'confirmed')->count();
    $pendingBookings = Reservation::where('status', 'pending')->count();
    $cancelledBookings = Reservation::where('status', 'cancelled')->count();

    // Add this line to get today's bookings
    $todayBookings = Reservation::where('date', Carbon::today())
        ->with(['user', 'terrain', 'timeSlot'])
        ->get();

    // Revenue calculation
    $totalRevenue = Reservation::where('status', 'confirmed')
        ->join('terrains', 'reservations.terrain_id', '=', 'terrains.id_terrain')
        ->sum('terrains.price_per_hour');

    return view('admin.dashboard', compact(
        'totalUsers',
        'totalTerrains',
        'totalReservations',
        'totalSports',
        'totalReviews',
        'recentUsers',
        'recentReservations',
        'confirmedBookings',
        'pendingBookings',
        'cancelledBookings',
        'todayBookings', // Add this line
        'totalRevenue'
    ));
}
}