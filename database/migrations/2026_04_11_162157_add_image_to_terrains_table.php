<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{

    public function up()
    {
        Schema::table('terrains', function (Blueprint $table) {
            $table->string('image')->nullable()->after('price_per_hour');
        });
    }

    public function down()
    {
        Schema::table('terrains', function (Blueprint $table) {
            $table->dropColumn('image');
        });
    }
};
