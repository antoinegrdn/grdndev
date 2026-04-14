<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('tasks', function (Blueprint $table) {
            // Points & récompenses
            $table->unsignedInteger('points')->default(0)->after('due_date');

            // Checklist journalière
            $table->boolean('is_daily')->default(false)->after('points');
            $table->date('daily_completed_at')->nullable()->after('is_daily');

            // Tâches récurrentes
            $table->boolean('is_recurring')->default(false)->after('daily_completed_at');
            $table->enum('recurring_frequency', ['daily','weekly','monthly'])->nullable()->after('is_recurring');
            $table->json('recurring_days')->nullable()->after('recurring_frequency'); // [1,3,5] = lun,mer,ven
        });

        Schema::table('household_user', function (Blueprint $table) {
            $table->unsignedInteger('points_total')->default(0)->after('color');
        });
    }

    public function down(): void
    {
        Schema::table('tasks', function (Blueprint $table) {
            $table->dropColumn(['points','is_daily','daily_completed_at','is_recurring','recurring_frequency','recurring_days']);
        });
        Schema::table('household_user', function (Blueprint $table) {
            $table->dropColumn('points_total');
        });
    }
};
