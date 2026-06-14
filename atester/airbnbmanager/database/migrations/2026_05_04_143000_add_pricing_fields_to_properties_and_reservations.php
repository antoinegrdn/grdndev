<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('properties', function (Blueprint $table) {
            $table->decimal('nightly_price', 10, 2)->default(0)->after('checkout_time');
            $table->decimal('platform_fee_percent', 5, 2)->default(0)->after('nightly_price');
            $table->decimal('cleaning_cost', 10, 2)->default(0)->after('platform_fee_percent');
            $table->decimal('supplies_cost', 10, 2)->default(0)->after('cleaning_cost');
        });

        Schema::table('reservations', function (Blueprint $table) {
            $table->decimal('surplus_amount', 10, 2)->default(0)->after('checkout_date');
        });
    }

    public function down(): void
    {
        Schema::table('reservations', function (Blueprint $table) {
            $table->dropColumn('surplus_amount');
        });

        Schema::table('properties', function (Blueprint $table) {
            $table->dropColumn(['nightly_price', 'platform_fee_percent', 'cleaning_cost', 'supplies_cost']);
        });
    }
};
