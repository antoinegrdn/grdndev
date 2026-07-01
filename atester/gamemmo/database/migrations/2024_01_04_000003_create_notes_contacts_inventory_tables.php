<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Notes partagées
        Schema::create('notes', function (Blueprint $table) {
            $table->id();
            $table->foreignId('household_id')->constrained()->cascadeOnDelete();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->string('title');
            $table->longText('content')->nullable();
            $table->string('color', 7)->default('#fef9c3'); // couleur fond (jaune par défaut)
            $table->boolean('is_pinned')->default(false);
            $table->timestamps();
        });

        // Contacts d'urgence
        Schema::create('emergency_contacts', function (Blueprint $table) {
            $table->id();
            $table->foreignId('household_id')->constrained()->cascadeOnDelete();
            $table->string('name');
            $table->string('phone');
            $table->string('relationship')->nullable(); // médecin, voisin, pompiers...
            $table->string('email')->nullable();
            $table->string('address')->nullable();
            $table->text('notes')->nullable();
            $table->boolean('is_emergency')->default(false); // affiché en priorité
            $table->unsignedTinyInteger('order')->default(0);
            $table->timestamps();
        });

        // Inventaire maison
        Schema::create('inventory_items', function (Blueprint $table) {
            $table->id();
            $table->foreignId('household_id')->constrained()->cascadeOnDelete();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->string('name');
            $table->enum('category', ['pharmacie','frigo','congelateur','placard','cave','garage','autre'])->default('autre');
            $table->string('location')->nullable(); // emplacement précis
            $table->decimal('quantity', 8, 2)->default(1);
            $table->string('unit')->nullable();
            $table->date('expiry_date')->nullable();
            $table->decimal('price', 8, 2)->nullable();
            $table->string('brand')->nullable();
            $table->string('serial_number')->nullable(); // pour les appareils
            $table->date('warranty_expiry')->nullable(); // garantie
            $table->text('notes')->nullable();
            $table->timestamps();
        });

        // Suivi scolaire
        Schema::create('school_profiles', function (Blueprint $table) {
            $table->id();
            $table->foreignId('household_id')->constrained()->cascadeOnDelete();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete(); // l'enfant
            $table->string('school_name')->nullable();
            $table->string('class')->nullable();       // "CM2", "6ème A"
            $table->string('class_teacher')->nullable();
            $table->text('notes')->nullable();
            $table->timestamps();
            $table->unique(['household_id', 'user_id']);
        });

        Schema::create('school_grades', function (Blueprint $table) {
            $table->id();
            $table->foreignId('school_profile_id')->constrained()->cascadeOnDelete();
            $table->string('subject');
            $table->decimal('grade', 5, 2);
            $table->decimal('max_grade', 5, 2)->default(20);
            $table->enum('trimester', ['1','2','3'])->default('1');
            $table->date('date');
            $table->string('title')->nullable(); // "Contrôle chapitre 3"
            $table->text('notes')->nullable();
            $table->timestamps();
        });

        Schema::create('school_teachers', function (Blueprint $table) {
            $table->id();
            $table->foreignId('school_profile_id')->constrained()->cascadeOnDelete();
            $table->string('name');
            $table->string('subject');
            $table->string('email')->nullable();
            $table->string('phone')->nullable();
            $table->text('notes')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('school_teachers');
        Schema::dropIfExists('school_grades');
        Schema::dropIfExists('school_profiles');
        Schema::dropIfExists('inventory_items');
        Schema::dropIfExists('emergency_contacts');
        Schema::dropIfExists('notes');
    }
};
