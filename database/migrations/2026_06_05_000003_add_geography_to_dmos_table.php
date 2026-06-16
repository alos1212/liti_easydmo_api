<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('dmos', function (Blueprint $table) {
            $table->integer('continent_id')->nullable()->after('destination_name');
            $table->integer('country_id')->nullable()->after('continent_id');
            $table->integer('state_id')->nullable()->after('country_id');
            $table->integer('city_id')->nullable()->after('state_id');

            $table->foreign('continent_id', 'fk_dmos_continent')
                ->references('id')
                ->on('continent')
                ->nullOnDelete()
                ->cascadeOnUpdate();

            $table->foreign('country_id', 'fk_dmos_country')
                ->references('id')
                ->on('country')
                ->nullOnDelete()
                ->cascadeOnUpdate();

            $table->foreign('state_id', 'fk_dmos_state')
                ->references('id')
                ->on('state')
                ->nullOnDelete()
                ->cascadeOnUpdate();

            $table->foreign('city_id', 'fk_dmos_city')
                ->references('id')
                ->on('city')
                ->nullOnDelete()
                ->cascadeOnUpdate();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('dmos', function (Blueprint $table) {
            $table->dropForeign('fk_dmos_continent');
            $table->dropForeign('fk_dmos_country');
            $table->dropForeign('fk_dmos_state');
            $table->dropForeign('fk_dmos_city');

            $table->dropColumn([
                'continent_id',
                'country_id',
                'state_id',
                'city_id',
            ]);
        });
    }
};
