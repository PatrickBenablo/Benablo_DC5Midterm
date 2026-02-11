<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Auth;
use App\Models\User;
use App\Models\RentalListing;
use Illuminate\Http\Request;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Inertia\Inertia;

class RentalListingController extends Controller
{
    use AuthorizesRequests;

    /**
     * Display all available rental listings.
     */
    public function index()
    {
        $listings = RentalListing::where('is_available', true)
            ->with('user')
            ->latest()
            ->paginate(12);

        return Inertia::render('Listings', [
            'listings' => $listings,
        ]);
    }

    /**
     * Display listings for the authenticated user.
     */
public function myListings()
{
    $listings = RentalListing::where('user_id', Auth::id()) // Use Auth::id() to get the user ID
        ->with('user')
        ->latest()
        ->paginate(12);

    return Inertia::render('MyListings', [
        'listings' => $listings,
    ]);
}


    /**
     * Show form for creating a rental listing.
     */
    public function create()
    {
        return Inertia::render('RentalCreate');
    }

    /**
     * Store a newly created rental listing.
     */
    public function store(Request $request)
{
    $validated = $request->validate([
        'title' => 'required|string|max:255',
        'description' => 'required|string',
        'property_type' => 'required|in:dormitory,apartment,studio,house,condominium',
        'address' => 'required|string|max:255',
        'city' => 'required|string|max:255',
        'rent_price' => 'required|numeric|min:0',
        'bedrooms' => 'required|integer|min:0',
        'bathrooms' => 'required|numeric|min:0',
        'amenities' => 'nullable|array',
        'contact_email' => 'required|email|max:255',
        'contact_phone' => 'nullable|string|max:20',
        'image_url' => 'nullable|url|max:500',
    ]);

    // Use Auth::id() to get the user ID
    $validated['user_id'] = Auth::id();
    $validated['is_available'] = true;

    RentalListing::create($validated);

    return redirect()->route('dashboard')
        ->with('success', 'Rental listing created successfully!');
}


    /**
     * Display a specific rental listing.
     */
    public function show(RentalListing $rentalListing)
    {
        $rentalListing->load('user');

        return Inertia::render('ListingShow', [
            'listing' => $rentalListing,
        ]);
    }

    /**
     * Delete a rental listing.
     */
    public function destroy(RentalListing $rentalListing)
    {
        $this->authorize('delete', $rentalListing);

        $rentalListing->delete();

        return back()->with('success', 'Rental listing deleted successfully!');
    }
}
