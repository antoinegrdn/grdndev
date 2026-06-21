<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Merge inventory stacks grouped by (character_id, item_id, durability)
        if (Schema::hasColumn('inventories', 'quality')) {
            DB::statement('
                UPDATE inventories
                SET quantity = (
                    SELECT SUM(i2.quantity)
                    FROM inventories i2
                    WHERE i2.character_id = inventories.character_id
                      AND i2.item_id = inventories.item_id
                      AND (i2.durability IS inventories.durability OR i2.durability = inventories.durability)
                )
                WHERE id IN (
                    SELECT MIN(id) FROM inventories GROUP BY character_id, item_id, durability
                )
            ');
            DB::statement('
                DELETE FROM inventories
                WHERE id NOT IN (
                    SELECT MIN(id) FROM inventories GROUP BY character_id, item_id, durability
                )
            ');

            DB::statement('DROP INDEX IF EXISTS inventories_character_id_item_id_quality_index');
            Schema::table('inventories', function (Blueprint $table) {
                $table->dropColumn('quality');
            });
        }

        // building_inventories
        if (Schema::hasColumn('building_inventories', 'quality')) {
            DB::statement('
                UPDATE building_inventories
                SET quantity = (
                    SELECT SUM(b2.quantity)
                    FROM building_inventories b2
                    WHERE b2.building_id = building_inventories.building_id
                      AND b2.item_id = building_inventories.item_id
                      AND (b2.durability IS building_inventories.durability OR b2.durability = building_inventories.durability)
                )
                WHERE id IN (
                    SELECT MIN(id) FROM building_inventories GROUP BY building_id, item_id, durability
                )
            ');
            DB::statement('
                DELETE FROM building_inventories
                WHERE id NOT IN (
                    SELECT MIN(id) FROM building_inventories GROUP BY building_id, item_id, durability
                )
            ');

            DB::statement('DROP INDEX IF EXISTS building_inventories_building_id_item_id_quality_index');
            Schema::table('building_inventories', function (Blueprint $table) {
                $table->dropColumn('quality');
            });
        }

        // claim_inventories
        if (Schema::hasColumn('claim_inventories', 'quality')) {
            DB::statement('DROP INDEX IF EXISTS claim_inventories_claim_id_item_id_quality_unique');
            Schema::table('claim_inventories', function (Blueprint $table) {
                $table->dropColumn('quality');
            });
        }

        // items
        if (Schema::hasColumn('items', 'base_quality')) {
            Schema::table('items', function (Blueprint $table) {
                $table->dropColumn('base_quality');
            });
        }

        // trade_slots
        if (Schema::hasColumn('trade_slots', 'quality')) {
            Schema::table('trade_slots', function (Blueprint $table) {
                $table->dropColumn('quality');
            });
        }

        // buildings
        if (Schema::hasColumn('buildings', 'quality')) {
            Schema::table('buildings', function (Blueprint $table) {
                $table->dropColumn('quality');
            });
        }
    }

    public function down(): void
    {
        Schema::table('inventories', function (Blueprint $table) {
            $table->unsignedInteger('quality')->default(1);
        });
        Schema::table('building_inventories', function (Blueprint $table) {
            $table->unsignedInteger('quality')->default(1);
        });
        Schema::table('claim_inventories', function (Blueprint $table) {
            $table->integer('quality')->default(1);
        });
        Schema::table('items', function (Blueprint $table) {
            $table->unsignedInteger('base_quality')->default(1);
        });
        Schema::table('trade_slots', function (Blueprint $table) {
            $table->unsignedTinyInteger('quality')->nullable();
        });
        Schema::table('buildings', function (Blueprint $table) {
            $table->unsignedInteger('quality')->nullable();
        });
    }
};
