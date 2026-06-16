<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class ContinentSeeder extends Seeder
{
    public function run(): void
    {
        Schema::disableForeignKeyConstraints();

        try {
            DB::table('continent')->truncate();

            DB::unprepared(<<<'SQL'
INSERT INTO `continent` (`id`, `name`) VALUES
(1, 'Resto del Mundo'),
(2, 'Europa'),
(3, 'Africa'),
(4, 'America del Norte'),
(5, 'Centro America y Caribe'),
(6, 'Sudamerica'),
(7, 'Asia'),
(8, 'Oceania');
SQL);

        } finally {
            Schema::enableForeignKeyConstraints();
        }
    }
}
