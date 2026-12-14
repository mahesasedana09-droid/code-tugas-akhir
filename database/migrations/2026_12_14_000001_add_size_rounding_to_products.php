<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Pembulatan ukuran (subbab 2.3.2: ketentuan tambahan pembulatan ukuran).
     * Panjang dan lebar dibulatkan ke atas ke kelipatan nilai ini sebelum dihitung,
     * dalam satuan ukuran produk (m untuk per m², cm untuk per cm²). Kosong = tanpa pembulatan.
     * Contoh: 0,5 pada spanduk → 2,3 m × 0,8 m dihitung 2,5 m × 1 m.
     */
    public function up(): void
    {
        Schema::table('products', function (Blueprint $table) {
            $table->decimal('size_rounding', 8, 2)->nullable()->after('price_unit');
        });
    }

    public function down(): void
    {
        Schema::table('products', function (Blueprint $table) {
            $table->dropColumn('size_rounding');
        });
    }
};
