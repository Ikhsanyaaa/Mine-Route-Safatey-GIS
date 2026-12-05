<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Jalankan migrasi untuk membuat tabel titik bahaya (hazard_points).
     */
    public function up(): void
    {
        Schema::create('hazard_points', function (Blueprint $table) {
            $table->id();
            // Relasi ke jalur angkut; jika jalur dihapus, titik bahaya ikut terhapus
            $table->foreignId('haul_route_id')
                ->constrained('haul_routes')
                ->cascadeOnDelete();
            $table->string('type');
            $table->text('description');
            // Kolom spasial Point dengan sistem koordinat WGS 84 (SRID 4326)
            $table->geometry('location', subtype: 'point', srid: 4326);
            // Status penanganan titik bahaya
            $table->enum('status', ['pending', 'in_progress', 'resolved'])->default('pending');
            $table->string('photo_url')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Batalkan migrasi dengan menghapus tabel hazard_points.
     */
    public function down(): void
    {
        Schema::dropIfExists('hazard_points');
    }
};
