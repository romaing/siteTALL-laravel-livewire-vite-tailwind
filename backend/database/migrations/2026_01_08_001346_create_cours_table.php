<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('cours', function (Blueprint $table) {
            $table->id();
            $table->string('titre');
            $table->text('description');
            $table->enum('type_danse', ['rock', 'salsa', 'tango', 'valse', 'chachacha', 'rumba', 'autre']);
            $table->enum('niveau', ['debutant', 'intermediaire', 'avance', 'tous_niveaux']);
            $table->string('jour_semaine');
            $table->time('heure_debut');
            $table->time('heure_fin');
            $table->string('lieu');
            $table->string('adresse');
            $table->string('ville');
            $table->string('code_postal');
            $table->decimal('prix_mensuel', 8, 2);
            $table->decimal('prix_essai', 8, 2)->nullable();
            $table->boolean('actif')->default(true);
            $table->foreignId('professeur_id')->constrained('professeurs');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('cours');
    }
};
