<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('city', function (Blueprint $table) {
            $table->charset = 'latin1';
            $table->collation = 'latin1_swedish_ci';

            $table->integer('id', true);
            $table->string('name', 30);
            $table->integer('state')->nullable();

            $table->foreign('state', 'fk_city_state')->references('id')->on('state');
        });
    }

    public function down(): void
    {
        Schema::table('city', function (Blueprint $table) {
            $table->dropForeign('fk_city_state');
        });

        Schema::dropIfExists('city');
    }
};

