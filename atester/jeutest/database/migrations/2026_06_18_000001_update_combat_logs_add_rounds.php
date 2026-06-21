<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('combat_logs', function (Blueprint $table) {
            $table->string('status')->default('active')->after('action_type');
            $table->integer('round_count')->default(0)->after('status');
            $table->timestamp('next_round_at')->nullable()->after('round_count');
        });
    }

    public function down(): void
    {
        Schema::table('combat_logs', function (Blueprint $table) {
            $table->dropColumn(['status', 'round_count', 'next_round_at']);
        });
    }
};
