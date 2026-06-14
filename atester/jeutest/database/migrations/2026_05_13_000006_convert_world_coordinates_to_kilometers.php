<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        if (! in_array(DB::getDriverName(), ['mysql', 'mariadb'], true)) {
            return;
        }

        foreach ([
            'characters' => ['x', 'y', 'precise_x', 'precise_y', 'destination_x', 'destination_y'],
            'cities' => ['center_x', 'center_y'],
            'map_tiles' => ['x', 'y'],
            'buildings' => ['x', 'y', 'world_x', 'world_y'],
            'resource_nodes' => ['x', 'y'],
            'territories' => ['x', 'y'],
            'movements' => ['from_x', 'from_y', 'to_x', 'to_y'],
        ] as $table => $columns) {
            foreach ($columns as $column) {
                DB::statement("ALTER TABLE {$table} MODIFY {$column} DECIMAL(10,2) NULL");
            }
        }

        DB::statement('ALTER TABLE characters MODIFY x DECIMAL(10,2) NOT NULL DEFAULT 0');
        DB::statement('ALTER TABLE characters MODIFY y DECIMAL(10,2) NOT NULL DEFAULT 0');
        DB::statement('ALTER TABLE characters MODIFY precise_x DECIMAL(10,2) NOT NULL DEFAULT 0');
        DB::statement('ALTER TABLE characters MODIFY precise_y DECIMAL(10,2) NOT NULL DEFAULT 0');
        DB::statement('ALTER TABLE cities MODIFY center_x DECIMAL(10,2) NOT NULL');
        DB::statement('ALTER TABLE cities MODIFY center_y DECIMAL(10,2) NOT NULL');
        DB::statement('ALTER TABLE map_tiles MODIFY x DECIMAL(10,2) NOT NULL');
        DB::statement('ALTER TABLE map_tiles MODIFY y DECIMAL(10,2) NOT NULL');
        DB::statement('ALTER TABLE buildings MODIFY x DECIMAL(10,2) NOT NULL');
        DB::statement('ALTER TABLE buildings MODIFY y DECIMAL(10,2) NOT NULL');
        DB::statement('ALTER TABLE territories MODIFY x DECIMAL(10,2) NOT NULL');
        DB::statement('ALTER TABLE territories MODIFY y DECIMAL(10,2) NOT NULL');
        DB::statement('ALTER TABLE movements MODIFY from_x DECIMAL(10,2) NOT NULL');
        DB::statement('ALTER TABLE movements MODIFY from_y DECIMAL(10,2) NOT NULL');
        DB::statement('ALTER TABLE movements MODIFY to_x DECIMAL(10,2) NOT NULL');
        DB::statement('ALTER TABLE movements MODIFY to_y DECIMAL(10,2) NOT NULL');
    }

    public function down(): void
    {
        //
    }
};
