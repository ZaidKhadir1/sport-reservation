<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Reservation;
use App\Models\Review;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class UserController extends Controller
{
    /**
     * Show user dashboard.
     */
    public function dashboard()
    {
        $user = Auth::user();
        
        // Get user stats
        $totalBookings = Reservation::where('user_id', $user->id)->count();
        $upcomingBookings = Reservation::where('user_id', $user->id)
            ->where('date', '>=', now()->toDateString())
            ->where('status', 'confirmed')
            ->count();
        $totalReviews = Review::where('user_id', $user->id)->count();
        
        // Get next booking
        $nextBooking = Reservation::with(['terrain', 'timeSlot'])
            ->where('user_id', $user->id)
            ->where('date', '>=', now()->toDateString())
            ->where('status', 'confirmed')
            ->orderBy('date', 'asc')
            ->orderBy('slot_id', 'asc')
            ->first();
        
        // Get recent bookings
        $recentBookings = Reservation::with(['terrain', 'timeSlot'])
            ->where('user_id', $user->id)
            ->orderBy('created_at', 'desc')
            ->limit(5)
            ->get();
        
        return view('user.dashboard', compact(
            'user', 
            'totalBookings', 
            'upcomingBookings', 
            'totalReviews', 
            'nextBooking', 
            'recentBookings'
        ));
    }

    /**
     * Show edit profile form.
     */
    public function editProfile()
    {
        $user = Auth::user();
        return view('user.edit-profile', compact('user'));
    }

    /**
     * Update user profile.
     */
    public function updateProfile(Request $request)
    {
        $user = User::find(Auth::id());
        
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users,email,' . $user->id,
            'phone' => 'nullable|string|max:20',
        ]);

        $user->name = $request->name;
        $user->email = $request->email;
        $user->phone = $request->phone;
        $user->save();

        return redirect()->route('user.dashboard')->with('success', 'Profil mis à jour avec succès!');
    }

    /**
     * Show change password form.
     */
    public function showChangePassword()
    {
        return view('user.change-password');
    }

    /**
     * Update user password.
     */
    public function updatePassword(Request $request)
    {
        $request->validate([
            'current_password' => 'required|current_password',
            'new_password' => 'required|string|min:8|confirmed',
        ]);

        $user = User::find(Auth::id());
        $user->password = Hash::make($request->new_password);
        $user->save();

        return redirect()->route('user.dashboard')->with('success', 'Mot de passe modifié avec succès!');
    }

    /**
     * Show user's booking history with filters.
     */
    public function bookingHistory(Request $request)
    {
        $query = Reservation::with(['terrain', 'timeSlot'])
            ->where('user_id', Auth::id());

        // Filter by date range
        if ($request->filled('from_date')) {
            $query->where('date', '>=', $request->from_date);
        }
        if ($request->filled('to_date')) {
            $query->where('date', '<=', $request->to_date);
        }

        // Filter by status
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        // Search by terrain name
        if ($request->filled('search')) {
            $query->whereHas('terrain', function($q) use ($request) {
                $q->where('name', 'like', '%' . $request->search . '%');
            });
        }

        $bookings = $query->orderBy('date', 'desc')->paginate(10);

        return view('user.booking-history', compact('bookings'));
    }
}