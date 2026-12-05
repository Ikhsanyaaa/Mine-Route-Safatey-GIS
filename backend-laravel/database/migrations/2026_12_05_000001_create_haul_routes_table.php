<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Jalankan migrasi untuk membuat tabel jalur angkut (haul_routes).
     */
    public function up(): void
    {
        // Aktifkan ekstensi PostGIS pada PostgreSQL terlebih dahulu sebelum membuat kolom geometry
        DB::statement('CREATE EXTENSION IF NOT EXISTS postgis');

        Schema::create('haul_routes', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            // Kolom spasial LineString dengan sistem koordinat WGS 84 (SRID 4326)
            $table->geometry('path', subtype: 'linestring', srid: 4326);
            $table->timestamps();
        });
    }

    /**
     * Batalkan migrasi dengan menghapus tabel haul_routes.
     */
    public function down(): void
    {
        Schema::dropIfExists('haul_routes');
    }
};
