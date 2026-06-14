<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('movements', function (Blueprint $table) {
            if (! Schema::hasColumn('movements', 'mode')) {
                $table->string('mode')->default('walk')->after('path');
            }

            if (! Schema::hasColumn('movements', 'speed_kmh')) {
                $table->float('speed_kmh')->default(5)->after('mode');
            }
        });
    }

    public function down(): void
    {
        Schema::table('movements', function (Blueprint $table) {
            if (Schema::hasColumn('movements', 'speed_kmh')) {
                $table->dropColumn('speed_kmh');
            }

            if (Schema::hasColumn('movements', 'mode')) {
                $table->dropColumn('mode');
            }
        });
    }
};
