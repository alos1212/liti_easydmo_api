<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('state', function (Blueprint $table) {
            $table->charset = 'latin1';
            $table->collation = 'latin1_swedish_ci';

            $table->integer('id', true);
            $table->string('name', 30);
            $table->integer('country')->nullable();

            $table->foreign('country', 'fk_state_country')->references('id')->on('country')->cascadeOnUpdate();
        });
    }

    public function down(): void
    {
        Schema::table('state', function (Blueprint $table) {
            $table->dropForeign('fk_state_country');
        });

        Schema::dropIfExists('state');
    }
};

