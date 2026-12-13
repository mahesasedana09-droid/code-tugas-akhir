<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

/**
 * Harga satuan bahan dipindah dari tabel materials ke material_prices
 * sehingga setiap bahan dapat memiliki harga berbeda pada setiap wilayah harga.
 * Harga lama (bila ada) disalin ke semua wilayah agar data tidak hilang.
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('material_prices', function (Blueprint $table) {
            $table->id();
            $table->foreignId('material_id')->constrained()->cascadeOnDelete();
            $table->foreignId('price_region_id')->constrained()->cascadeOnDelete();
            // Harga satuan (Rp) per m², per cm², atau per kotak sesuai satuan produk
            $table->decimal('price', 12, 2);
            $table->timestamps();
            $table->unique(['material_id', 'price_region_id']);
        });

        if (Schema::hasColumn('materials', 'price')) {
            $now = now();
            $regions = DB::table('price_regions')->pluck('id');
            if ($regions->isEmpty()) {
                $regions = collect([
                    DB::table('price_regions')->insertGetId(['name' => 'Desa', 'created_at' => $now, 'updated_at' => $now]),
                    DB::table('price_regions')->insertGetId(['name' => 'Kota', 'created_at' => $now, 'updated_at' => $now]),
                ]);
            }
            foreach (DB::table('materials')->get(['id', 'price']) as $material) {
                foreach ($regions as $regionId) {
                    DB::table('material_prices')->insert([
                        'material_id' => $material->id,
                        'price_region_id' => $regionId,
                        'price' => $material->price,
                        'created_at' => $now,
                        'updated_at' => $now,
                    ]);
                }
            }

            Schema::table('materials', function (Blueprint $table) {
                $table->dropColumn('price');
            });
        }
    }

    public function down(): void
    {
        Schema::table('materials', function (Blueprint $table) {
            $table->decimal('price', 12, 2)->default(0);
        });
        Schema::dropIfExists('material_prices');
    }
};
