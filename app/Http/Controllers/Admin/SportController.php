<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Sport;
use Illuminate\Http\Request;

class SportController extends Controller
{
    /**
     * Display a listing of sports.
     */
    public function index(Request $request)
    {
        $query = Sport::query();

        // Search functionality
        if ($request->has('search')) {
            $search = $request->search;
            $query->where('name', 'like', "%{$search}%");
        }

        $sports = $query->orderBy('name')->paginate(15);

        return view('admin.sports.index', compact('sports'));
    }

    /**
     * Show form for creating new sport.
     */
    public function create()
    {
        return view('admin.sports.create');
    }

    /**
     * Store a newly created sport.
     */
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255|unique:sports,name',
        ]);

        Sport::create([
            'name' => $request->name,
        ]);

        return redirect()->route('admin.sports.index')
            ->with('success', 'Sport créé avec succès.');
    }

    /**
     * Show form for editing sport.
     */
    public function edit($id)
    {
        $sport = Sport::findOrFail($id);
        return view('admin.sports.edit', compact('sport'));
    }

    /**
     * Update the specified sport.
     */
    public function update(Request $request, $id)
    {
        $sport = Sport::findOrFail($id);

        $request->validate([
            'name' => 'required|string|max:255|unique:sports,name,' . $id . ',id_sport',
        ]);

        $sport->update([
            'name' => $request->name,
        ]);

        return redirect()->route('admin.sports.index')
            ->with('success', 'Sport mis à jour avec succès.');
    }

    /**
     * Remove the specified sport.
     */
    public function destroy($id)
    {
        $sport = Sport::findOrFail($id);
        
        // Check if sport has terrains
        if ($sport->terrains()->count() > 0) {
            return back()->with('error', 'Impossible de supprimer ce sport car il est utilisé par des terrains.');
        }

        $sport->delete();

        return redirect()->route('admin.sports.index')
            ->with('success', 'Sport supprimé avec succès.');
    }
}