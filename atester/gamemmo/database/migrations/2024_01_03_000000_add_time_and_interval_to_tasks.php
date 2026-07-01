<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('tasks', function (Blueprint $table) {
            // Heure de la tâche (ex: 20:00)
            $table->time('due_time')->nullable()->after('due_date');

            // Intervalle de récurrence (ex: 2 = tous les 2 jours/semaines/mois)
            $table->unsignedTinyInteger('recurring_interval')->default(1)->after('recurring_frequency');
        });
    }

    public function down(): void
    {
        Schema::table('tasks', function (Blueprint $table) {
            $table->dropColumn(['due_time', 'recurring_interval']);
        });
    }
};
