<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('market_listings', function (Blueprint $table) {
            $table->id();
            $table->foreignId('building_id')->constrained()->cascadeOnDelete(); // bâtiment marché
            $table->foreignId('seller_id')->constrained('characters')->cascadeOnDelete();
            $table->foreignId('buyer_id')->nullable()->constrained('characters')->nullOnDelete();
            $table->foreignId('item_id')->constrained()->cascadeOnDelete();
            $table->unsignedInteger('quantity');
            $table->unsignedBigInteger('price_copper'); // prix total en cuivre
            $table->string('status')->default('active'); // active | sold | cancelled | expired
            $table->timestamp('expires_at');
            $table->timestamp('sold_at')->nullable();
            $table->timestamps();
            $table->index(['building_id', 'status']);
            $table->index(['seller_id', 'status']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('market_listings');
    }
};
