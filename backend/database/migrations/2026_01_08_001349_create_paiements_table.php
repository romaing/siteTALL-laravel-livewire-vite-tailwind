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
        Schema::create('paiements', function (Blueprint $table) {
            $table->id();
            $table->foreignId('inscription_id')->constrained('inscriptions');
            $table->decimal('montant', 8, 2);
            $table->dateTime('date_paiement');
            $table->enum('methode', ['stripe', 'paypal', 'virement', 'espece', 'cheque']);
            $table->string('stripe_payment_intent_id')->nullable();
            $table->enum('statut', ['en_attente', 'succes', 'echec', 'rembourse'])->default('en_attente');
            $table->text('notes')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('paiements');
    }
};
