<?php

namespace App\Http\Controllers\Owner;

use App\Http\Controllers\Controller;
use App\Models\Terrain;
use App\Models\Sport;
use App\Models\TimeSlot;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class TerrainController extends Controller
{
    public function index()
    {
        $terrains = Terrain::with('sport')
            ->where('owner_id', Auth::id())
            ->latest()
            ->paginate(10);

        return view('owner.terrains.index', compact('terrains'));
    }

    public function create()
    {
        $sports = Sport::all();
        return view('owner.terrains.create', compact('sports'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'city' => 'required|string|max:255',
            'address' => 'required|string|max:255',
            'price_per_hour' => 'required|numeric|min:0',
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
            'owner_id' => Auth::id(),
            'sport_id' => $request->sport_id,
        ]);

        return redirect()->route('owner.terrains.index')
            ->with('success', 'Terrain créé avec succès.');
    }

    public function edit($id)
    {
        $terrain = Terrain::where('owner_id', Auth::id())->findOrFail($id);
        $sports = Sport::all();

        return view('owner.terrains.edit', compact('terrain', 'sports'));
    }

    public function update(Request $request, $id)
    {
        $terrain = Terrain::where('owner_id', Auth::id())->findOrFail($id);

        $request->validate([
            'name' => 'required|string|max:255',
            'city' => 'required|string|max:255',
            'address' => 'required|string|max:255',
            'price_per_hour' => 'required|numeric|min:0',
            'sport_id' => 'required|exists:sports,id_sport',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);

        // Mise à jour des champs de base
        $terrain->name = $request->name;
        $terrain->city = $request->city;
        $terrain->address = $request->address;
        $terrain->price_per_hour = $request->price_per_hour;
        $terrain->sport_id = $request->sport_id;

        // Gestion de l'image
        if ($request->hasFile('image')) {
            // Supprimer l'ancienne image
            if ($terrain->image && Storage::disk('public')->exists($terrain->image)) {
                Storage::disk('public')->delete($terrain->image);
            }
            
            // Sauvegarder la nouvelle image
            $imagePath = $request->file('image')->store('terrains', 'public');
            $terrain->image = $imagePath;
        }

        // Sauvegarde
        $terrain->save();

        return redirect()->route('owner.terrains.index')
            ->with('success', 'Terrain mis à jour avec succès.');
    }

    public function destroy($id)
    {
        $terrain = Terrain::where('owner_id', Auth::id())->findOrFail($id);

        $hasFutureReservations = $terrain->reservations()
            ->where('date', '>=', now())
            ->exists();

        if ($hasFutureReservations) {
            return back()->with('error', 'Impossible de supprimer ce terrain car il a des réservations à venir.');
        }

        // Supprimer aussi l'image si elle existe
        if ($terrain->image && Storage::disk('public')->exists($terrain->image)) {
            Storage::disk('public')->delete($terrain->image);
        }

        $terrain->delete();

        return redirect()->route('owner.terrains.index')
            ->with('success', 'Terrain supprimé avec succès.');
    }

    public function timeSlots($id)
    {
        $terrain = Terrain::where('owner_id', Auth::id())->findOrFail($id);
        return view('owner.terrains.time-slots', compact('terrain'));
    }

    public function updateTimeSlots(Request $request, $id)
    {
        $terrain = Terrain::where('owner_id', Auth::id())->findOrFail($id);

        $request->validate([
            'time_slots' => 'required|array',
            'time_slots.*.start_time' => 'required|string',
            'time_slots.*.end_time' => 'required|string',
        ]);

        DB::beginTransaction();
        try {
            $terrain->timeSlots()->delete();

            foreach ($request->time_slots as $slot) {
                TimeSlot::create([
                    'terrain_id' => $terrain->id_terrain,
                    'start_time' => $slot['start_time'],
                    'end_time' => $slot['end_time'],
                ]);
            }

            DB::commit();
            return redirect()->route('owner.terrains.index')
                ->with('success', 'Créneaux horaires mis à jour avec succès.');
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', 'Une erreur est survenue.');
        }
    }
}