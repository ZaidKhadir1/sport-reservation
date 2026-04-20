<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\TerrainController;
use App\Http\Controllers\ReservationController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\Admin\AdminController;
use App\Http\Controllers\Admin\UserController as AdminUserController;
use App\Http\Controllers\Admin\TerrainController as AdminTerrainController;
use App\Http\Controllers\Admin\SportController as AdminSportController;
use App\Http\Controllers\Admin\ReservationController as AdminReservationController;
use Illuminate\Support\Facades\Auth;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

// Home route
Route::get('/', function () {
    return view('home');
})->name('home');

// Terrain routes
Route::get('/terrains', [TerrainController::class, 'index'])->name('terrains.index');
Route::get('/terrains/{id}', [TerrainController::class, 'show'])->name('terrains.show');

// ===== SIMPLE AUTH ROUTES =====
// Login routes
Route::get('/login', function () {
    return view('auth.login');
})->name('login');

Route::post('/login', function (Illuminate\Http\Request $request) {
    $credentials = $request->validate([
        'email' => 'required|email',
        'password' => 'required'
    ]);

    if (Auth::attempt($credentials)) {
        $request->session()->regenerate();
        return redirect()->intended('/');
    }

    return back()->withErrors([
        'email' => 'Email ou mot de passe incorrect.',
    ]);
})->name('login.attempt');

// Register routes
Route::get('/register', function () {
    return view('auth.register');
})->name('register');

Route::post('/register', function (Illuminate\Http\Request $request) {
    $request->validate([
        'name' => 'required|string|max:255',
        'email' => 'required|string|email|max:255|unique:users',
        'password' => 'required|string|min:8|confirmed',
        'phone' => 'nullable|string|max:20',
    ]);

    $user = User::create([
        'name' => $request->name,
        'email' => $request->email,
        'password' => Hash::make($request->password),
        'phone' => $request->phone,
        'role' => 'client',
    ]);

    Auth::login($user);

    return redirect('/');
})->name('register.attempt');

// Logout route
Route::post('/logout', function (Illuminate\Http\Request $request) {
    Auth::logout();
    $request->session()->invalidate();
    $request->session()->regenerateToken();
    return redirect('/');
})->name('logout');

// Reservation routes (protected by auth) - USING THE USER ReservationController
Route::middleware(['auth'])->group(function () {
    Route::post('/reservations', [ReservationController::class, 'store'])->name('reservations.store');
    Route::get('/my-reservations', [ReservationController::class, 'myReservations'])->name('reservations.my');
    Route::get('/reservations/{id}', [ReservationController::class, 'show'])->name('reservations.show');
    Route::put('/reservations/{id}/cancel', [ReservationController::class, 'cancel'])->name('reservations.cancel');
});

// AJAX endpoint for checking availability
Route::get('/check-availability', [ReservationController::class, 'checkAvailability'])->name('check.availability');

// User routes
Route::middleware(['auth'])->prefix('user')->name('user.')->group(function () {
    Route::get('/dashboard', [UserController::class, 'dashboard'])->name('dashboard');
    Route::get('/edit-profile', [UserController::class, 'editProfile'])->name('edit-profile');
    Route::put('/update-profile', [UserController::class, 'updateProfile'])->name('update-profile');
    Route::get('/change-password', [UserController::class, 'showChangePassword'])->name('change-password');
    Route::put('/update-password', [UserController::class, 'updatePassword'])->name('update-password');
    Route::get('/booking-history', [UserController::class, 'bookingHistory'])->name('booking-history');
});

// ===== ADMIN ROUTES =====
Route::middleware(['auth', 'admin'])->prefix('admin')->name('admin.')->group(function () {
    // Dashboard
    Route::get('/dashboard', [AdminController::class, 'dashboard'])->name('dashboard');
    
    // User management - USING ADMIN USER CONTROLLER
    Route::resource('users', AdminUserController::class);
    
    // Terrain management
    Route::resource('terrains', AdminTerrainController::class);
    Route::get('/terrains/{id}/time-slots', [AdminTerrainController::class, 'timeSlots'])->name('terrains.time-slots');
    Route::put('/terrains/{id}/time-slots', [AdminTerrainController::class, 'updateTimeSlots'])->name('terrains.time-slots.update');
    
    // Sport management
    Route::resource('sports', AdminSportController::class);
    
    // Reservation management - USING ADMIN RESERVATION CONTROLLER
    Route::resource('reservations', AdminReservationController::class);
    Route::put('/reservations/{id}/status', [AdminReservationController::class, 'updateStatus'])->name('reservations.status');
    Route::get('/reservations/export/csv', [AdminReservationController::class, 'export'])->name('reservations.export');
});

// Owner routes
Route::middleware(['auth', 'owner'])->prefix('owner')->name('owner.')->group(function () {
    // Dashboard
    Route::get('/dashboard', [App\Http\Controllers\Owner\OwnerController::class, 'dashboard'])->name('dashboard');
    
    // Terrain management
    Route::resource('terrains', App\Http\Controllers\Owner\TerrainController::class);
    Route::get('/terrains/{id}/time-slots', [App\Http\Controllers\Owner\TerrainController::class, 'timeSlots'])->name('terrains.time-slots');
    Route::put('/terrains/{id}/time-slots', [App\Http\Controllers\Owner\TerrainController::class, 'updateTimeSlots'])->name('terrains.time-slots.update');
    // Bookings management
    Route::get('/bookings', [App\Http\Controllers\Owner\BookingController::class, 'index'])->name('bookings.index');
    Route::get('/bookings/{id}', [App\Http\Controllers\Owner\BookingController::class, 'show'])->name('bookings.show');
    Route::put('/bookings/{id}/status', [App\Http\Controllers\Owner\BookingController::class, 'updateStatus'])->name('bookings.status');
    Route::put('/bookings/{id}/confirm', [App\Http\Controllers\Owner\BookingController::class, 'confirm'])->name('bookings.confirm');
    Route::put('/bookings/{id}/cancel', [App\Http\Controllers\Owner\BookingController::class, 'cancel'])->name('bookings.cancel');
    Route::put('/bookings/{id}/pending', [App\Http\Controllers\Owner\BookingController::class, 'markPending'])->name('bookings.pending');
});
// Payment routes
Route::middleware(['auth'])->prefix('payment')->name('payment.')->group(function () {
    Route::get('/{reservationId}', [App\Http\Controllers\PaymentController::class, 'showPaymentForm'])->name('form');
    Route::post('/stripe/{reservationId}', [App\Http\Controllers\PaymentController::class, 'processStripe'])->name('stripe');
    Route::post('/paypal/{reservationId}', [App\Http\Controllers\PaymentController::class, 'processPayPal'])->name('paypal');
    Route::get('/success/{reservationId}', [App\Http\Controllers\PaymentController::class, 'paymentSuccess'])->name('success');
    Route::get('/cancel/{reservationId}', [App\Http\Controllers\PaymentController::class, 'paymentCancel'])->name('cancel');
    Route::post('/webhook/paypal', [App\Http\Controllers\PaymentController::class, 'handlePayPalWebhook'])->name('webhook.paypal');
});// Review routes
Route::middleware(['auth'])->prefix('reviews')->name('reviews.')->group(function () {
    Route::get('/create/{reservationId}', [App\Http\Controllers\ReviewController::class, 'create'])->name('create');
    Route::post('/store/{reservationId}', [App\Http\Controllers\ReviewController::class, 'store'])->name('store');
    Route::get('/edit/{id}', [App\Http\Controllers\ReviewController::class, 'edit'])->name('edit');
    Route::put('/update/{id}', [App\Http\Controllers\ReviewController::class, 'update'])->name('update');
    Route::delete('/delete/{id}', [App\Http\Controllers\ReviewController::class, 'destroy'])->name('destroy');
    Route::get('/terrain/{terrainId}', [App\Http\Controllers\ReviewController::class, 'showTerrainReviews'])->name('terrain');
});
// Contact routes
Route::get('/contact', [App\Http\Controllers\ContactController::class, 'index'])->name('contact');
Route::post('/contact', [App\Http\Controllers\ContactController::class, 'send'])->name('contact.send');

// API routes pour la home page
Route::get('/api/stats', function () {
    return response()->json([
        'sports' => App\Models\Sport::count(),
        'terrains' => App\Models\Terrain::count(),
        'users' => App\Models\User::count(),
        'bookings' => App\Models\Reservation::count(),
    ]);
});

Route::get('/api/popular-terrains', function () {
    return response()->json(
        App\Models\Terrain::with('sport')
            ->withCount('reservations')
            ->orderBy('reservations_count', 'desc')
            ->limit(6)
            ->get()
            ->map(function($terrain) {
                return [
                    'id_terrain' => $terrain->id_terrain,
                    'name' => $terrain->name,
                    'city' => $terrain->city,
                    'price_per_hour' => $terrain->price_per_hour,
                    'image' => $terrain->image,
                    'sport_name' => $terrain->sport->name,
                ];
            })
    );
});