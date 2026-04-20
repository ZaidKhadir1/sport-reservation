<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Terrain;
use App\Models\Sport;
use App\Models\User;
use App\Models\TimeSlot;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class TerrainController extends Controller
{
    /**
     * Display a listing of terrains.
     */
    public function index(Request $request)
    {
        $query = Terrain::with(['sport', 'owner']);

        // Search functionality
        if ($request->has('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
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

        $terrains = $query->latest()->paginate(15);

        // Get sports for filter dropdown
        $sports = Sport::all();

        // Get cities for filter dropdown
        $cities = Terrain::distinct('city')->pluck('city');

        return view('admin.terrains.index', compact('terrains', 'sports', 'cities'));
    }

    /**
     * Show form for creating new terrain.
     */
    public function create()
    {
        $sports = Sport::all();
        $owners = User::where('role', 'owner')->get();

        return view('admin.terrains.create', compact('sports', 'owners'));
    }

    /**
     * Store a newly created terrain.
     */
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'city' => 'required|string|max:255',
            'address' => 'required|string|max:255',
            'price_per_hour' => 'required|numeric|min:0',
            'owner_id' => 'required|exists:users,id',
            'sport_id' => 'required|exists:sports,id_sport',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);

        $imagePath = null;
        if ($request->hasFile('image')) {
            $imagePath = $request->file('image')->store('terrains', 'public');
        }

        Terrain::create([
            'name' => $request->name,
            'city' => $request->city,
            'address' => $request->address,
            'price_per_hour' => $request->price_per_hour,
            'image' => $imagePath,
            'owner_id' => $request->owner_id,
            'sport_id' => $request->sport_id,
        ]);

        return redirect()->route('admin.terrains.index')
            ->with('success', 'Terrain créé avec succès.');
    }

    /**
     * Show form for editing terrain.
     */
    public function edit($id)
    {
        $terrain = Terrain::findOrFail($id);
        $sports = Sport::all();
        $owners = User::where('role', 'owner')->get();

        return view('admin.terrains.edit', compact('terrain', 'sports', 'owners'));
    }

    /**
     * Update the specified terrain.
     */
    public function update(Request $request, $id)
    {
        $terrain = Terrain::findOrFail($id);

        $request->validate([
            'name' => 'required|string|max:255',
            'city' => 'required|string|max:255',
            'address' => 'required|string|max:255',
            'price_per_hour' => 'required|numeric|min:0',
            'owner_id' => 'required|exists:users,id',
            'sport_id' => 'required|exists:sports,id_sport',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);

        // Mise à jour des champs de base
        $terrain->name = $request->name;
        $terrain->city = $request->city;
        $terrain->address = $request->address;
        $terrain->price_per_hour = $request->price_per_hour;
        $terrain->owner_id = $request->owner_id;
        $terrain->sport_id = $request->sport_id;

        // Gestion de l'image
        if ($request->hasFile('image')) {
            if ($terrain->image && Storage::disk('public')->exists($terrain->image)) {
                Storage::disk('public')->delete($terrain->image);
            }

            $imagePath = $request->file('image')->store('terrains', 'public');
            $terrain->image = $imagePath;
        }

        $terrain->save();

        return redirect()->route('admin.terrains.index')
            ->with('success', 'Terrain mis à jour avec succès.');
    }

    /**
     * Remove the specified terrain.
     */
    public function destroy($id)
    {
        $terrain = Terrain::findOrFail($id);

        // Supprimer l'image
        if ($terrain->image && Storage::disk('public')->exists($terrain->image)) {
            Storage::disk('public')->delete($terrain->image);
        }

        $terrain->delete();

        return redirect()->route('admin.terrains.index')
            ->with('success', 'Terrain supprimé avec succès.');
    }

    /**
     * Manage time slots for a terrain.
     */
    public function timeSlots($id)
    {
        $terrain = Terrain::with('timeSlots')->findOrFail($id);

        return view('admin.terrains.time-slots', compact('terrain'));
    }

    /**
     * Update time slots for a terrain.
     */
    public function updateTimeSlots(Request $request, $id)
    {
        $terrain = Terrain::findOrFail($id);

        $request->validate([
            'time_slots' => 'required|array',
            'time_slots.*.start_time' => 'required|string',
            'time_slots.*.end_time' => 'required|string',
        ]);

        // Begin transaction
        DB::beginTransaction();

        try {
            // Delete existing time slots
            $terrain->timeSlots()->delete();

            // Create new time slots
            foreach ($request->time_slots as $slot) {
                TimeSlot::create([
                    'terrain_id' => $terrain->id_terrain,
                    'start_time' => $slot['start_time'],
                    'end_time' => $slot['end_time'],
                ]);
            }

            DB::commit();

            return redirect()->route('admin.terrains.index')
                ->with('success', 'Créneaux horaires mis à jour avec succès.');
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', 'Une erreur est survenue. Veuillez réessayer.');
        }
    }
    
}
