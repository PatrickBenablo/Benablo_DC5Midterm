<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('rental_listings', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            $table->string('title');
            $table->text('description');
            $table->enum('property_type', ['dormitory', 'apartment', 'studio', 'house', 'condominium']);
            $table->string('address');
            $table->string('city');
            $table->decimal('rent_price', 10, 2);
            $table->integer('bedrooms')->default(1);
            $table->decimal('bathrooms', 3, 1)->default(1);
            $table->json('amenities')->nullable();
            $table->string('contact_email');
            $table->string('contact_phone')->nullable();
            $table->string('image_url')->nullable();
            $table->boolean('is_available')->default(true);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('rental_listings');
    }
};

