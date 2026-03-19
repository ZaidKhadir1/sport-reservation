<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('reservations', function (Blueprint $table) {
            $table->id('id_reservation');
            $table->date('date');
            $table->enum('status', ['pending', 'confirmed', 'cancelled'])->default('pending');
            $table->foreignId('user_id')->constrained('users', 'id')->onDelete('cascade');
            $table->foreignId('terrain_id')->constrained('terrains', 'id_terrain')->onDelete('cascade');
            $table->foreignId('slot_id')->constrained('time_slots', 'id_slot')->onDelete('cascade');
            $table->timestamps();
            
            // Prevent double booking
            $table->unique(['date', 'terrain_id', 'slot_id'], 'unique_booking');
        });
    }

    public function down()
    {
        Schema::dropIfExists('reservations');
    }
};