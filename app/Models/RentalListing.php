<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class RentalListing extends Model
{
    /** @use HasFactory<\Database\Factories\RentalListingFactory> */
    use HasFactory;

    protected $fillable = [
        'user_id',
        'title',
        'description',
        'property_type',
        'address',
        'city',
        'rent_price',
        'bedrooms',
        'bathrooms',
        'amenities',
        'contact_email',
        'contact_phone',
        'image_url',
        'is_available',
    ];

    protected $casts = [
        'rent_price' => 'decimal:2',
        'bathrooms' => 'decimal:1',
        'amenities' => 'array',
        'is_available' => 'boolean',
    ];

    /**
     * Get the user that owns the rental listing.
     */
    public function user()
    {
        return $this->belongsTo(User::class);
    }
}

