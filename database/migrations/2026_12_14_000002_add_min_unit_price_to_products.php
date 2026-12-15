<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Harga minimum per buah (subbab 2.3.2: ketentuan tambahan ukuran minimum).
     * Bila harga satu buah (luas × harga bahan) di bawah nilai ini, ukuran terlalu
     * kecil untuk dikerjakan sehingga estimasi ditolak. Kosong = tanpa batas.
     * Contoh: cutting stiker Rp5.000, karena stiker yang terlalu kecil tidak terbaca mesin cutting.
     */
    public function up(): void
    {
        Schema::table('products', function (Blueprint $table) {
            $table->decimal('min_unit_price', 12, 2)->nullable()->after('size_rounding');
        });
    }

    public function down(): void
    {
        Schema::table('products', function (Blueprint $table) {
            $table->dropColumn('min_unit_price');
        });
    }
};
