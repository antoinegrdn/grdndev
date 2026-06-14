<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('incident_tasks', function (Blueprint $table) {
            $table->string('status', 30)->default('en_attente')->after('text');
            $table->string('company_name', 140)->nullable()->after('status');
            $table->index(['incident_id', 'status']);
        });
    }

    public function down(): void
    {
        Schema::table('incident_tasks', function (Blueprint $table) {
            $table->dropIndex(['incident_id', 'status']);
            $table->dropColumn(['status', 'company_name']);
        });
    }
};
