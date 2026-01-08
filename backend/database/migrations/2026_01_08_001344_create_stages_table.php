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
        Schema::create('stages', function (Blueprint $table) {
            $table->id();
            $table->string('titre');
            $table->text('description');
            $table->text('programme')->nullable();
            $table->dateTime('date_debut');
            $table->dateTime('date_fin');
            $table->string('lieu');
            $table->string('adresse');
            $table->string('ville');
            $table->string('code_postal');
            $table->integer('capacite');
            $table->integer('places_disponibles');
            $table->decimal('prix', 8, 2);
            $table->enum('niveau', ['debutant', 'intermediaire', 'avance', 'tous_niveaux']);
            $table->json('types_danse');
            $table->string('photo_url')->nullable();
            $table->enum('statut', ['a_venir', 'ouvert', 'complet', 'annule'])->default('a_venir');
            $table->boolean('hebergement_disponible')->default(false);
            $table->text('infos_hebergement')->nullable();
            $table->boolean('repas_inclus')->default(false);
            $table->text('infos_repas')->nullable();
            $table->foreignId('professeur_id')->nullable()->constrained('professeurs');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('stages');
    }
};
