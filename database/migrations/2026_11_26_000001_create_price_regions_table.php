<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Wilayah harga (subbab 2.3.4): harga wilayah desa untuk Central dan
 * Matsu Printing Sibangkaja, harga wilayah kota untuk Matsu Printing Peguyangan.
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('price_regions', function (Blueprint $table) {
            $table->id();
            $table->string('name', 50)->unique();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('price_regions');
    }
};
