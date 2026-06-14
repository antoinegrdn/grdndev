<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    private const SIZES = [
        'campfire' => [1, 1],
        'chest' => [1, 1],
        'tent' => [2, 2],
        'sawmill' => [3, 3],
        'forge' => [3, 3],
        'quarry' => [4, 4],
        'farm' => [4, 4],
        'house' => [2, 2],
        'town_hall' => [5, 5],
        'market' => [4, 4],
        'barracks' => [4, 4],
        'wall' => [1, 1],
        'guard_tower' => [2, 2],
        'warehouse' => [4, 4],
    ];

    public function up(): void
    {
        Schema::table('buildings', function (Blueprint $table) {
            if (! Schema::hasColumn('buildings', 'width_tiles')) {
                $table->unsignedInteger('width_tiles')->default(1)->after('size');
            }

            if (! Schema::hasColumn('buildings', 'height_tiles')) {
                $table->unsignedInteger('height_tiles')->default(1)->after('width_tiles');
            }
        });

        foreach (self::SIZES as $key => [$width, $height]) {
            DB::table('buildings')
                ->where('key', $key)
                ->orWhere('building_type', $key)
                ->update(['width_tiles' => $width, 'height_tiles' => $height]);
        }
    }

    public function down(): void
    {
        Schema::table('buildings', function (Blueprint $table) {
            if (Schema::hasColumn('buildings', 'height_tiles')) {
                $table->dropColumn('height_tiles');
            }

            if (Schema::hasColumn('buildings', 'width_tiles')) {
                $table->dropColumn('width_tiles');
            }
        });
    }
};
