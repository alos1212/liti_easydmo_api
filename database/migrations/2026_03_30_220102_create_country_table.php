<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('country', function (Blueprint $table) {
            $table->charset = 'utf8mb3';
            $table->collation = 'utf8mb3_unicode_ci';

            $table->integer('id', true);
            $table->integer('continent')->nullable();
            $table->string('name', 255)->nullable();
            $table->string('image', 255)->nullable();
            $table->decimal('trm', 10, 2)->nullable();
            $table->string('code', 20)->nullable();
            $table->string('iso_code', 10)->nullable();

            $table->index('name', 'idx_pais_nombre');
            $table->foreign('continent', 'fk_country_continent')->references('id')->on('continent')->cascadeOnUpdate();
        });
    }

    public function down(): void
    {
        Schema::table('country', function (Blueprint $table) {
            $table->dropForeign('fk_country_continent');
            $table->dropIndex('idx_pais_nombre');
        });

        Schema::dropIfExists('country');
    }
};
