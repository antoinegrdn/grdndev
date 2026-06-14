<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('buildings', function (Blueprint $table) {
            $table->foreignId('owner_id')->nullable()->after('id')->constrained('users')->nullOnDelete();
            $table->string('building_type')->nullable()->after('owner_id')->index();
            $table->unsignedInteger('quality')->default(1)->after('building_type');
            $table->unsignedInteger('storage_slots')->default(0)->after('storage_capacity');
        });

        Schema::create('building_inventories', function (Blueprint $table) {
            $table->id();
            $table->foreignId('building_id')->constrained()->cascadeOnDelete();
            $table->foreignId('item_id')->constrained()->cascadeOnDelete();
            $table->unsignedInteger('quantity')->default(0);
            $table->unsignedInteger('quality')->default(1);
            $table->unsignedInteger('durability')->nullable();
            $table->timestamps();
            $table->index(['building_id', 'item_id', 'quality']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('building_inventories');
        Schema::table('buildings', function (Blueprint $table) {
            $table->dropConstrainedForeignId('owner_id');
            $table->dropColumn(['building_type', 'quality', 'storage_slots']);
        });
    }
};
