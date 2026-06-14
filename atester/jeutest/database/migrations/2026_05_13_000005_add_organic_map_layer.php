<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('map_regions', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->json('polygon');
            $table->string('biome')->index();
            $table->foreignId('owner_city_id')->nullable()->constrained('cities')->nullOnDelete();
            $table->integer('quality_modifier')->default(0);
            $table->timestamps();
        });

        Schema::table('resource_nodes', function (Blueprint $table) {
            $table->foreignId('region_id')->nullable()->after('tile_id')->constrained('map_regions')->nullOnDelete();
            $table->string('type')->nullable()->after('region_id')->index();
            $table->decimal('x', 10, 2)->nullable()->after('type');
            $table->decimal('y', 10, 2)->nullable()->after('x');
            $table->decimal('radius', 8, 2)->default(0.45)->after('y');
        });

        Schema::table('buildings', function (Blueprint $table) {
            $table->foreignId('region_id')->nullable()->after('owner_id')->constrained('map_regions')->nullOnDelete();
            $table->decimal('world_x', 10, 2)->nullable()->after('y');
            $table->decimal('world_y', 10, 2)->nullable()->after('world_x');
            $table->decimal('rotation', 8, 2)->default(0)->after('world_y');
            $table->decimal('size', 8, 2)->default(0.8)->after('rotation');
        });

        Schema::table('characters', function (Blueprint $table) {
            $table->decimal('precise_x', 10, 2)->default(0)->after('y');
            $table->decimal('precise_y', 10, 2)->default(0)->after('precise_x');
            $table->decimal('destination_x', 10, 2)->nullable()->after('precise_y');
            $table->decimal('destination_y', 10, 2)->nullable()->after('destination_x');
            $table->timestamp('movement_started_at')->nullable()->after('destination_y');
            $table->timestamp('movement_ends_at')->nullable()->after('movement_started_at');
        });
    }

    public function down(): void
    {
        Schema::table('characters', function (Blueprint $table) {
            $table->dropColumn(['precise_x', 'precise_y', 'destination_x', 'destination_y', 'movement_started_at', 'movement_ends_at']);
        });

        Schema::table('buildings', function (Blueprint $table) {
            $table->dropConstrainedForeignId('region_id');
            $table->dropColumn(['world_x', 'world_y', 'rotation', 'size']);
        });

        Schema::table('resource_nodes', function (Blueprint $table) {
            $table->dropConstrainedForeignId('region_id');
            $table->dropColumn(['type', 'x', 'y', 'radius']);
        });

        Schema::dropIfExists('map_regions');
    }
};
