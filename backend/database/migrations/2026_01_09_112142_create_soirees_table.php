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
        Schema::create('soirees', function (Blueprint $table) {
            $table->id();
            $table->string('titre');
            $table->text('description');
            $table->date('date');
            $table->datetime('heure_debut');
            $table->datetime('heure_fin');
            $table->string('lieu');
            $table->text('adresse')->nullable();
            $table->string('ville')->nullable();
            $table->string('code_postal', 10)->nullable();
            $table->integer('capacite')->nullable();
            $table->integer('places_disponibles')->nullable();
            $table->decimal('prix', 8, 2)->nullable();
            $table->string('theme')->nullable();
            $table->string('dj_invite')->nullable();
            $table->text('programme')->nullable();
            $table->string('photo_url')->nullable();
            $table->enum('statut', ['brouillon', 'ouvert', 'complet', 'annule', 'termine'])->default('brouillon');
            $table->json('types_danse')->nullable();
            $table->json('professeurs_ids')->nullable();
            $table->boolean('covoiturage_organise')->default(false);
            $table->text('infos_covoiturage')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('soirees');
    }
};
