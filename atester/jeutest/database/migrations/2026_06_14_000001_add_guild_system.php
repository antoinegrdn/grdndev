<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('characters', function (Blueprint $table) {
            $table->integer('charisma')->default(5)->after('carry_capacity');
        });

        Schema::create('guilds', function (Blueprint $table) {
            $table->id();
            $table->foreignId('city_id')->constrained()->onDelete('cascade');
            $table->string('name');
            $table->string('banner_color')->default('#6b7280');
            $table->foreignId('guild_master_character_id')->constrained('characters')->onDelete('cascade');
            $table->timestamps();
        });

        Schema::create('guild_groups', function (Blueprint $table) {
            $table->id();
            $table->foreignId('guild_id')->constrained()->onDelete('cascade');
            $table->string('name');
            $table->foreignId('leader_character_id')->nullable()->constrained('characters')->onDelete('set null');
            $table->integer('max_size')->default(5);
            $table->timestamps();
        });

        Schema::create('guild_members', function (Blueprint $table) {
            $table->id();
            $table->foreignId('guild_id')->constrained()->onDelete('cascade');
            $table->foreignId('character_id')->constrained('characters')->onDelete('cascade');
            $table->foreignId('group_id')->nullable()->constrained('guild_groups')->onDelete('set null');
            $table->string('rank')->default('member'); // guild_master | group_leader | member
            $table->timestamps();
            $table->unique(['guild_id', 'character_id']);
        });

        Schema::create('guild_join_requests', function (Blueprint $table) {
            $table->id();
            $table->foreignId('guild_id')->constrained()->onDelete('cascade');
            $table->foreignId('character_id')->constrained('characters')->onDelete('cascade');
            $table->string('status')->default('pending'); // pending | accepted | refused
            $table->text('message')->nullable();
            $table->timestamps();
            $table->unique(['guild_id', 'character_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('guild_join_requests');
        Schema::dropIfExists('guild_members');
        Schema::dropIfExists('guild_groups');
        Schema::dropIfExists('guilds');
        Schema::table('characters', function (Blueprint $table) {
            $table->dropColumn('charisma');
        });
    }
};
