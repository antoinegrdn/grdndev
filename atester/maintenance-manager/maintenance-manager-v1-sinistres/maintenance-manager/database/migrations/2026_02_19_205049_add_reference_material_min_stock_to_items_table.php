<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('items', function (Blueprint $table) {
            $table->string('reference', 80)->nullable()->index();
            $table->string('material', 80)->nullable()->index();
            $table->unsignedInteger('min_stock')->default(0);
        });
    }

    public function down(): void
    {
        Schema::table('items', function (Blueprint $table) {
            $table->dropColumn(['reference', 'material', 'min_stock']);
        });
    }
};
