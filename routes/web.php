<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\RentalListingController;
use Illuminate\Foundation\Application;
use Illuminate\Support\Facades\Route;
use Inertia\Inertia;

Route::get('/', function () {
    return Inertia::render('Welcome', [
        'canLogin' => Route::has('login'),
        'canRegister' => Route::has('register'),
        'laravelVersion' => Application::VERSION,
        'phpVersion' => PHP_VERSION,
    ]);
})->name('welcome');

Route::get('/listings', [RentalListingController::class, 'index'])->name('listings.index');
Route::get('/listings/{rentalListing}', [RentalListingController::class, 'show'])->name('listings.show');

Route::middleware(['auth', 'verified'])->group(function () {
    Route::get('/dashboard', function () {
        $user = auth()->user();
        $listings = $user->rentalListings;

        $stats = [
            'total_listings' => $listings->count(),
            'available_listings' => $listings->where('is_available', true)->count(),
            'total_value' => $listings->sum('rent_price'),
            'total_views' => 0, // Could be implemented later with view tracking
            'recent_listings' => $listings->sortByDesc('created_at')->take(5),
        ];

        return Inertia::render('Dashboard', [
            'stats' => $stats,
        ]);
    })->name('dashboard');

    Route::get('/my-listings', [RentalListingController::class, 'myListings'])->name('my-listings');
    Route::get('/rentals/create', [RentalListingController::class, 'create'])->name('rentals.create');
    Route::post('/rentals', [RentalListingController::class, 'store'])->name('rentals.store');
    Route::delete('/rentals/{rentalListing}', [RentalListingController::class, 'destroy'])->name('rentals.destroy');
});

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';
