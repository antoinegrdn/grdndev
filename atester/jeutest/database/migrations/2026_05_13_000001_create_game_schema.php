<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('resources', function (Blueprint $table) {
            $table->id();
            $table->string('key')->unique();
            $table->string('name');
            $table->string('category')->index();
            $table->float('base_weight')->default(1);
            $table->timestamps();
        });

        Schema::create('professions', function (Blueprint $table) {
            $table->id();
            $table->string('key')->unique();
            $table->string('name');
            $table->string('tree')->index();
            $table->json('bonuses')->nullable();
            $table->timestamps();
        });

        Schema::create('items', function (Blueprint $table) {
            $table->id();
            $table->string('key')->unique();
            $table->string('name');
            $table->string('type')->index();
            $table->foreignId('resource_id')->nullable()->constrained('resources')->nullOnDelete();
            $table->float('weight')->default(1);
            $table->unsignedInteger('base_quality')->default(1);
            $table->unsignedInteger('durability')->nullable();
            $table->unsignedInteger('efficiency')->default(1);
            $table->json('meta')->nullable();
            $table->timestamps();
        });

        Schema::create('recipes', function (Blueprint $table) {
            $table->id();
            $table->string('key')->unique();
            $table->string('name');
            $table->string('type')->index();
            $table->foreignId('profession_id')->nullable()->constrained()->nullOnDelete();
            $table->foreignId('result_item_id')->nullable()->constrained('items')->nullOnDelete();
            $table->string('result_building_key')->nullable();
            $table->unsignedInteger('result_quantity')->default(1);
            $table->unsignedInteger('craft_seconds')->default(10);
            $table->unsignedInteger('required_level')->default(1);
            $table->string('station_key')->nullable();
            $table->json('meta')->nullable();
            $table->timestamps();
        });

        Schema::create('recipe_ingredients', function (Blueprint $table) {
            $table->id();
            $table->foreignId('recipe_id')->constrained()->cascadeOnDelete();
            $table->foreignId('item_id')->constrained()->cascadeOnDelete();
            $table->unsignedInteger('quantity');
            $table->timestamps();
            $table->unique(['recipe_id', 'item_id']);
        });

        Schema::create('cities', function (Blueprint $table) {
            $table->id();
            $table->foreignId('mayor_user_id')->nullable()->constrained('users')->nullOnDelete();
            $table->string('name');
            $table->string('level')->default('Camp')->index();
            $table->decimal('center_x', 10, 2);
            $table->decimal('center_y', 10, 2);
            $table->unsignedInteger('territory_radius')->default(4);
            $table->decimal('tax_rate', 5, 2)->default(0);
            $table->json('permissions')->nullable();
            $table->json('stats')->nullable();
            $table->timestamps();
            $table->index(['center_x', 'center_y']);
        });

        Schema::create('characters', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->foreignId('city_id')->nullable()->constrained()->nullOnDelete();
            $table->string('name');
            $table->decimal('x', 10, 2)->default(0)->index();
            $table->decimal('y', 10, 2)->default(0)->index();
            $table->unsignedInteger('hunger')->default(0);
            $table->unsignedInteger('endurance')->default(100);
            $table->unsignedInteger('health')->default(100);
            $table->float('carry_weight')->default(0);
            $table->float('carry_capacity')->default(60);
            $table->json('meta')->nullable();
            $table->timestamps();
            $table->unique('user_id');
        });

        Schema::create('skills', function (Blueprint $table) {
            $table->id();
            $table->foreignId('character_id')->constrained()->cascadeOnDelete();
            $table->foreignId('profession_id')->constrained()->cascadeOnDelete();
            $table->unsignedInteger('level')->default(1);
            $table->unsignedInteger('xp')->default(0);
            $table->boolean('specialized')->default(false);
            $table->timestamps();
            $table->unique(['character_id', 'profession_id']);
        });

        Schema::create('item_qualities', function (Blueprint $table) {
            $table->id();
            $table->foreignId('item_id')->constrained()->cascadeOnDelete();
            $table->unsignedInteger('quality');
            $table->json('modifiers')->nullable();
            $table->timestamps();
            $table->unique(['item_id', 'quality']);
        });

        Schema::create('inventories', function (Blueprint $table) {
            $table->id();
            $table->foreignId('character_id')->nullable()->constrained()->cascadeOnDelete();
            $table->foreignId('building_id')->nullable();
            $table->foreignId('item_id')->constrained()->cascadeOnDelete();
            $table->unsignedInteger('quantity')->default(0);
            $table->unsignedInteger('quality')->default(1);
            $table->unsignedInteger('durability')->nullable();
            $table->timestamps();
            $table->index(['character_id', 'item_id', 'quality']);
        });

        Schema::create('map_tiles', function (Blueprint $table) {
            $table->id();
            $table->decimal('x', 10, 2);
            $table->decimal('y', 10, 2);
            $table->string('terrain')->index();
            $table->unsignedInteger('resource_quality')->default(1);
            $table->unsignedInteger('difficulty')->default(1);
            $table->foreignId('owner_city_id')->nullable()->constrained('cities')->nullOnDelete();
            $table->json('resources')->nullable();
            $table->boolean('has_road')->default(false);
            $table->timestamps();
            $table->unique(['x', 'y']);
            $table->index(['x', 'y', 'terrain']);
        });

        Schema::create('nodes', function (Blueprint $table) {
            $table->id();
            $table->foreignId('map_tile_id')->constrained()->cascadeOnDelete();
            $table->foreignId('resource_id')->constrained()->cascadeOnDelete();
            $table->string('type')->index();
            $table->unsignedInteger('quantity')->default(100);
            $table->unsignedInteger('quality')->default(1);
            $table->timestamp('depleted_until')->nullable();
            $table->timestamps();
        });

        Schema::create('buildings', function (Blueprint $table) {
            $table->id();
            $table->foreignId('city_id')->nullable()->constrained()->nullOnDelete();
            $table->foreignId('owner_user_id')->nullable()->constrained('users')->nullOnDelete();
            $table->string('key')->index();
            $table->string('name');
            $table->string('category')->index();
            $table->decimal('x', 10, 2);
            $table->decimal('y', 10, 2);
            $table->unsignedInteger('level')->default(1);
            $table->unsignedInteger('storage_capacity')->default(0);
            $table->unsignedInteger('durability')->default(100);
            $table->unsignedInteger('upkeep_due_at')->nullable();
            $table->json('bonuses')->nullable();
            $table->timestamps();
            $table->index(['x', 'y']);
        });

        Schema::table('inventories', function (Blueprint $table) {
            $table->foreign('building_id')->references('id')->on('buildings')->cascadeOnDelete();
        });

        Schema::create('movements', function (Blueprint $table) {
            $table->id();
            $table->foreignId('character_id')->constrained()->cascadeOnDelete();
            $table->decimal('from_x', 10, 2);
            $table->decimal('from_y', 10, 2);
            $table->decimal('to_x', 10, 2);
            $table->decimal('to_y', 10, 2);
            $table->json('path');
            $table->timestamp('started_at');
            $table->timestamp('arrives_at');
            $table->timestamp('completed_at')->nullable();
            $table->timestamps();
            $table->index(['character_id', 'completed_at']);
        });

        Schema::create('territories', function (Blueprint $table) {
            $table->id();
            $table->foreignId('city_id')->constrained()->cascadeOnDelete();
            $table->decimal('x', 10, 2);
            $table->decimal('y', 10, 2);
            $table->string('claim_type')->default('city');
            $table->timestamps();
            $table->unique(['x', 'y']);
            $table->index(['city_id', 'x', 'y']);
        });

        Schema::create('city_members', function (Blueprint $table) {
            $table->id();
            $table->foreignId('city_id')->constrained()->cascadeOnDelete();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->string('role')->default('citizen');
            $table->json('permissions')->nullable();
            $table->timestamps();
            $table->unique(['city_id', 'user_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('city_members');
        Schema::dropIfExists('territories');
        Schema::dropIfExists('movements');
        Schema::dropIfExists('inventories');
        Schema::dropIfExists('buildings');
        Schema::dropIfExists('nodes');
        Schema::dropIfExists('map_tiles');
        Schema::dropIfExists('item_qualities');
        Schema::dropIfExists('skills');
        Schema::dropIfExists('characters');
        Schema::dropIfExists('cities');
        Schema::dropIfExists('recipe_ingredients');
        Schema::dropIfExists('recipes');
        Schema::dropIfExists('items');
        Schema::dropIfExists('professions');
        Schema::dropIfExists('resources');
    }
};
