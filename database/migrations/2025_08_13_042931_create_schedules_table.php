<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    // database/migrations/2025_08_13_000003_create_schedules_table.php
public function up(): void
{
    Schema::create('schedules', function (Blueprint $table) {
        $table->id();
        $table->foreignId('bus_id')->constrained('buses')->cascadeOnDelete();
        $table->foreignId('route_trip_id')->constrained('route_trips')->cascadeOnDelete();
        $table->date('tanggal');
        $table->time('jam_berangkat');
        $table->time('jam_tiba');
        $table->integer('kursi_tersedia');
        $table->timestamps();
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('schedules');
    }
};
