<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('terrains', function (Blueprint $table) {
            $table->id('id_terrain');
            $table->string('name');
            $table->string('city');
            $table->string('address');
            $table->decimal('price_per_hour', 8, 2);
            $table->foreignId('owner_id')->constrained('users', 'id')->onDelete('cascade');
            $table->foreignId('sport_id')->constrained('sports', 'id_sport')->onDelete('cascade');
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('terrains');
    }
};