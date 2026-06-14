<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('items', function (Blueprint $table) {
            // Si tu as déjà "material"
            if (Schema::hasColumn('items', 'material') && !Schema::hasColumn('items', 'category')) {
                $table->renameColumn('material', 'category');
            }
        });
    }

    public function down(): void
    {
        Schema::table('items', function (Blueprint $table) {
            if (Schema::hasColumn('items', 'category') && !Schema::hasColumn('items', 'material')) {
                $table->renameColumn('category', 'material');
            }
        });
    }
};
