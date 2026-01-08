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
        Schema::create('inscriptions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('stage_id')->nullable()->constrained('stages');
            $table->foreignId('cours_id')->nullable()->constrained('cours');
            $table->foreignId('user_id')->constrained('users');
            $table->string('nom');
            $table->string('prenom');
            $table->string('email');
            $table->string('telephone');
            $table->date('date_naissance');
            $table->string('adresse');
            $table->string('ville');
            $table->string('code_postal');
            $table->enum('statut', ['en_attente', 'confirme', 'annule'])->default('en_attente');
            $table->decimal('montant_total', 8, 2);
            $table->decimal('montant_paye', 8, 2)->default(0);
            $table->boolean('hebergement_souhaite')->default(false);
            $table->boolean('repas_souhaite')->default(false);
            $table->text('informations_medicales')->nullable();
            $table->text('remarques')->nullable();
            $table->dateTime('date_inscription');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('inscriptions');
    }
};
