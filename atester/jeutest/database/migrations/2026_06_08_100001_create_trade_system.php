<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('claim_buildings', function (Blueprint $table) {
            $table->foreignId('owner_id')->nullable()->after('claim_id')->constrained('users')->nullOnDelete();
        });

        Schema::create('trades', function (Blueprint $table) {
            $table->id();
            $table->foreignId('initiator_id')->constrained('characters')->cascadeOnDelete();
            $table->foreignId('receiver_id')->constrained('characters')->cascadeOnDelete();
            $table->string('status')->default('pending'); // pending | confirmed | cancelled
            $table->boolean('confirmed_by_initiator')->default(false);
            $table->boolean('confirmed_by_receiver')->default(false);
            $table->timestamp('expires_at')->nullable();
            $table->timestamps();
            $table->index(['initiator_id', 'status']);
            $table->index(['receiver_id', 'status']);
        });

        Schema::create('trade_slots', function (Blueprint $table) {
            $table->id();
            $table->foreignId('trade_id')->constrained()->cascadeOnDelete();
            $table->string('side'); // initiator | receiver
            $table->string('type'); // item | parcelle
            $table->foreignId('item_id')->nullable()->constrained()->nullOnDelete();
            $table->unsignedInteger('quantity')->default(1);
            $table->unsignedTinyInteger('quality')->nullable();
            $table->foreignId('claim_building_id')->nullable()->constrained('claim_buildings')->nullOnDelete();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('trade_slots');
        Schema::dropIfExists('trades');

        Schema::table('claim_buildings', function (Blueprint $table) {
            $table->dropForeign(['owner_id']);
            $table->dropColumn('owner_id');
        });
    }
};
