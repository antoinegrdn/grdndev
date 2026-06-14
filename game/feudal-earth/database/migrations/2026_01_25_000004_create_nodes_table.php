<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('nodes', function (Blueprint $table) {
            $table->id();
            $table->string('key')->unique(); // slug
            $table->enum('type', ['FOREST','MINE','HUNT','FIELD']);

            $table->decimal('lat', 10, 7);
            $table->decimal('lng', 10, 7);
            $table->unsignedSmallInteger('radius_m')->default(50);

            $table->unsignedSmallInteger('cooldown_seconds')->default(10);

            // Loot table JSON (config DB, modifiable sans code)
            $table->json('loot_table_json');

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('nodes');
    }
};
