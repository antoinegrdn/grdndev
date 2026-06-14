<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('settlements', function (Blueprint $table) {
            $table->id();
            $table->string('name', 100)->unique();
            $table->unsignedBigInteger('mayor_id'); // character_id
            $table->decimal('pos_x', 10, 2);
            $table->decimal('pos_y', 10, 2);
            $table->unsignedSmallInteger('radius')->default(100); // zone d'influence
            // level: 1=camp, 2=hameau, 3=village, 4=bourg, 5=ville
            $table->unsignedTinyInteger('level')->default(1);
            $table->unsignedSmallInteger('player_count')->default(1);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('settlements');
    }
};
