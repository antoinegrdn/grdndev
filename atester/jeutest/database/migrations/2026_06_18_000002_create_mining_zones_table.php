<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('mining_zones', function (Blueprint $table) {
            $table->id();
            $table->string('resource_type'); // stone, copper, coal, iron, silver, gold
            $table->float('x');
            $table->float('y');
            $table->integer('radius')->default(4); // en tuiles
            $table->integer('quantite_totale');
            $table->integer('quantite_restante');
            $table->boolean('is_exhausted')->default(false);
            $table->timestamps();
        });

        Schema::table('mining_actions', function (Blueprint $table) {
            $table->string('type')->default('mine')->after('id'); // mine ou search
            $table->foreignId('zone_id')->nullable()->after('node_id')->constrained('mining_zones')->nullOnDelete();
            $table->string('search_resource_type')->nullable()->after('zone_id');
            $table->text('result_message')->nullable()->after('search_resource_type');
        });
    }

    public function down(): void
    {
        Schema::table('mining_actions', function (Blueprint $table) {
            $table->dropConstrainedForeignId('zone_id');
            $table->dropColumn(['type', 'search_resource_type', 'result_message']);
        });
        Schema::dropIfExists('mining_zones');
    }
};
