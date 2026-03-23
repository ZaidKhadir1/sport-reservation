<?php

namespace App\Http\Controllers;

use App\Models\Reservation;
use App\Models\Review;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ReviewController extends Controller
{
    /**
     * Show form to create a review for a completed booking
     */
    public function create($reservationId)
    {
        $reservation = Reservation::with(['terrain', 'timeSlot'])
            ->where('user_id', Auth::id())
            ->findOrFail($reservationId);

        // Check if user can review this booking
        if (!$reservation->canReview()) {
            return redirect()->route('reservations.my')
                ->with('error', 'Vous ne pouvez pas laisser d\'avis pour cette réservation.');
        }

        return view('reviews.create', compact('reservation'));
    }

    /**
     * Store a new review
     */
    public function store(Request $request, $reservationId)
    {
        $reservation = Reservation::where('user_id', Auth::id())
            ->findOrFail($reservationId);

        // Check if user can review
        if (!$reservation->canReview()) {
            return redirect()->route('reservations.my')
                ->with('error', 'Vous ne pouvez pas laisser d\'avis pour cette réservation.');
        }

        $request->validate([
            'rating' => 'required|integer|min:1|max:5',
            'comment' => 'required|string|min:10|max:1000',
        ]);

        Review::create([
            'user_id' => Auth::id(),
            'terrain_id' => $reservation->terrain_id,
            'booking_id' => $reservation->id_reservation,
            'rating' => $request->rating,
            'comment' => $request->comment,
        ]);

        return redirect()->route('reservations.my')
            ->with('success', 'Merci pour votre avis ! Votre commentaire a été publié.');
    }

    /**
     * Show reviews for a specific terrain
     */
    public function showTerrainReviews($terrainId)
    {
        $terrain = \App\Models\Terrain::with(['reviews.user'])->findOrFail($terrainId);

        return view('reviews.terrain', compact('terrain'));
    }

    /**
     * Edit review (user can edit their own review)
     */
    public function edit($id)
    {
        $review = Review::where('user_id', Auth::id())->findOrFail($id);

        return view('reviews.edit', compact('review'));
    }

    /**
     * Update review
     */
    public function update(Request $request, $id)
    {
        $review = Review::where('user_id', Auth::id())->findOrFail($id);

        $request->validate([
            'rating' => 'required|integer|min:1|max:5',
            'comment' => 'required|string|min:10|max:1000',
        ]);

        $review->update([
            'rating' => $request->rating,
            'comment' => $request->comment,
        ]);

        return redirect()->route('terrains.show', $review->terrain_id)
            ->with('success', 'Votre avis a été mis à jour.');
    }

    /**
     * Delete review
     */
    public function destroy($id)
    {
        $review = Review::where('user_id', Auth::id())->findOrFail($id);
        $terrainId = $review->terrain_id;

        $review->delete();

        return redirect()->route('terrains.show', $terrainId)
            ->with('success', 'Votre avis a été supprimé.');
    }
}
