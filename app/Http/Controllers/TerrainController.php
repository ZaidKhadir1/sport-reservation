<?php

namespace App\Http\Controllers;

use App\Models\Terrain;
use App\Models\Sport;
use App\Models\TimeSlot;
use App\Models\Reservation;
use Illuminate\Http\Request;
use Carbon\Carbon;

class TerrainController extends Controller
{
    /**
     * Display a listing of terrains.
     */
    public function index(Request $request)
    {
        $query = Terrain::with(['sport', 'reviews']);

        // Search by name or city
        if ($request->has('search') && $request->search != '') {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('city', 'like', "%{$search}%")
                  ->orWhere('address', 'like', "%{$search}%");
            });
        }

        // Filter by sport
        if ($request->has('sport') && $request->sport != '') {
            $query->where('sport_id', $request->sport);
        }

        // Filter by city
        if ($request->has('city') && $request->city != '') {
            $query->where('city', $request->city);
        }

        // Sort by price or name
        if ($request->has('sort')) {
            switch ($request->sort) {
                case 'price_asc':
                    $query->orderBy('price_per_hour', 'asc');
                    break;
                case 'price_desc':
                    $query->orderBy('price_per_hour', 'desc');
                    break;
                case 'name_asc':
                    $query->orderBy('name', 'asc');
                    break;
                default:
                    $query->latest();
            }
        } else {
            $query->latest();
        }

        $terrains = $query->paginate(9)->withQueryString();
        
        // Get all sports for filter dropdown
        $sports = Sport::all();
        
        // Get all cities for filter dropdown
        $cities = Terrain::distinct('city')->pluck('city');

        return view('terrains.index', compact('terrains', 'sports', 'cities'));
    }

    /**
     * Display the specified terrain.
     */
    public function show($id)
    {
        $terrain = Terrain::with(['sport', 'owner', 'reviews.user', 'timeSlots'])
                         ->findOrFail($id);
        
        // Get available time slots for today and next 7 days
        $dates = [];
        for ($i = 0; $i < 7; $i++) {
            $date = Carbon::now()->addDays($i)->toDateString();
            $bookedSlots = Reservation::where('terrain_id', $id)
                                      ->where('date', $date)
                                      ->where('status', '!=', 'cancelled')
                                      ->pluck('slot_id')
                                      ->toArray();
            
            $dates[] = [
                'date' => $date,
                'formatted' => Carbon::parse($date)->format('d/m/Y'),
                'day' => Carbon::parse($date)->locale('fr')->dayName,
                'booked_slots' => $bookedSlots
            ];
        }
        
        // Calculate average rating
        $avgRating = $terrain->reviews()->avg('rating');
        $reviewsCount = $terrain->reviews()->count();
        
        return view('terrains.show', compact('terrain', 'dates', 'avgRating', 'reviewsCount'));
    }
}