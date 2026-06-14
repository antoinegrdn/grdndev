<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('reservations', function (Blueprint $table) {
            $table->decimal('total_amount', 10, 2)->default(0)->after('checkout_date');
            $table->decimal('cleaning_fee', 10, 2)->default(0)->after('total_amount');
            $table->decimal('platform_fee', 10, 2)->default(0)->after('cleaning_fee');
            $table->decimal('net_amount', 10, 2)->default(0)->after('platform_fee');
        });
    }

    public function down(): void
    {
        Schema::table('reservations', function (Blueprint $table) {
            $table->dropColumn(['total_amount', 'cleaning_fee', 'platform_fee', 'net_amount']);
        });
    }
};
