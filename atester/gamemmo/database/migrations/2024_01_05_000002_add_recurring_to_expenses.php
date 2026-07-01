<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('expenses', function (Blueprint $table) {
            $table->boolean('is_recurring')->default(false)->after('notes');
            $table->enum('recurring_frequency', ['weekly','monthly','yearly'])->nullable()->after('is_recurring');
            $table->integer('recurring_day')->nullable()->after('recurring_frequency'); // jour du mois (1-31)
            $table->date('recurring_end_date')->nullable()->after('recurring_day');
        });
    }

    public function down(): void
    {
        Schema::table('expenses', function (Blueprint $table) {
            $table->dropColumn(['is_recurring','recurring_frequency','recurring_day','recurring_end_date']);
        });
    }
};
