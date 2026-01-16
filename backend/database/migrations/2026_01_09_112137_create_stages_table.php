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
            $table->datetime('date_debut');
            $table->datetime('date_fin');
            $table->string('lieu');
            $table->text('adresse')->nullable();
            $table->string('ville')->nullable();
            $table->string('code_postal', 10)->nullable();
            $table->integer('capacite')->nullable();
            $table->integer('places_disponibles')->nullable();
            $table->decimal('prix', 8, 2)->nullable();
            $table->string('niveau')->nullable();
            $table->json('types_danse')->nullable();
            $table->string('photo_url')->nullable();
            $table->enum('statut', ['brouillon', 'ouvert', 'complet', 'annule', 'termine'])->default('brouillon');
            $table->boolean('hebergement_disponible')->default(false);
            $table->text('infos_hebergement')->nullable();
            $table->boolean('repas_inclus')->default(false);
            $table->text('infos_repas')->nullable();
            $table->foreignId('professeur_id')->nullable()->constrained('professeurs')->onDelete('set null');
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
