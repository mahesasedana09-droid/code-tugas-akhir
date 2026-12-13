<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('outlets', function (Blueprint $table) {
            $table->id();
            $table->string('name', 120);
            $table->text('address');
            // Disimpan dengan kode negara, contoh 6281234567890
            $table->string('whatsapp', 20);
            $table->string('maps_url', 500)->nullable();
            $table->string('opening_hours', 100)->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('outlets');
    }
};
